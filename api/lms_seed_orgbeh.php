<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Hành vi tổ chức (078216)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/organizationalBehaviorLmsSeed.ts (14 modules, 74 published items).
 */

function ensureOrganizationalBehaviorFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_orgbeh_078216';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['obeh_i13_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'OBEH_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_orgbeh_078216",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "078216",
    "title": "Hành vi tổ chức (078216) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 078216 (3 tín chỉ, 9 tuần). Gồm 41 bài giảng ngắn, 41 video, 78 flashcard, 98 câu trắc nghiệm, 3 bài tập và 2 tệp dữ liệu. Bạn theo Hà, nhân viên nhân sự mới của xưởng nội thất hư cấu Mộc Lan, để hiểu vì sao người ta nghỉ việc, cãi nhau, im lặng hay làm hết mình, rồi dùng số liệu tìm cách sửa. Mỗi bài mở bằng một câu hỏi đời thường, có tình huống và phép tính làm lại được.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "OBEH01",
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
        "CLO1 (K3): Phân tích các yếu tố nền tảng của hành vi cá nhân (giá trị, thái độ, sự thỏa mãn công việc, nhận thức, ra quyết định, động lực) và hành vi nhóm (giao tiếp, xung đột) trong tổ chức.",
        "CLO2 (K3): Đánh giá tác động của văn hóa tổ chức, quá trình đổi mới và phát triển tổ chức đến hiệu quả hoạt động quản trị nguồn nhân lực.",
        "CLO3 (S2): Xây dựng và triển khai kế hoạch làm việc nhóm khoa học, hiệu quả.",
        "CLO4 (S3): Vận dụng tư duy phản biện để phân tích, biện luận các vấn đề về động lực, xung đột và văn hóa doanh nghiệp.",
        "CLO5 (S3): Vận dụng kỹ năng giải quyết vấn đề để đề xuất giải pháp xử lý tình huống thực tiễn.",
        "CLO6 (A2): Xác định năng lực, thái độ và giá trị bản thân nhằm định hướng thích ứng và phát triển nghề nghiệp."
      ],
      "gradingWeights": {
        "quizPercent": 20,
        "assignmentPercent": 60,
        "completionPercent": 20
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (15g)",
          "topic": "Chương 1: Giới thiệu lĩnh vực hành vi tổ chức",
          "activity": "Trên lớp. Bài 1.1 đến 1.3. Quiz, lập nhóm."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2 và 3: Khác biệt cá nhân: tính cách và giá trị; Nhận thức về bản thân và người khác",
          "activity": "Trên lớp. Bài 2.1 đến 2.3, 3.1 đến 3.3. Hai quiz, viết kế hoạch nhóm lần đầu."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 4: Cảm xúc, thái độ và căng thẳng",
          "activity": "Trên lớp. Bài 4.1 đến 4.3. Quiz và đọc tệp khảo sát."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 5 và 6: Động lực làm việc; Quá trình ra quyết định",
          "activity": "Trên lớp. Bài 5.1 đến 5.3, 6.1 đến 6.3. Hai quiz, chọn đề tài thuyết trình."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 7 và 8: Động lực nhóm; Giao tiếp trong tổ chức",
          "activity": "Trên lớp. Bài 7.1 đến 7.3, 8.1 đến 8.3. Hai quiz và thuyết trình ở Bài tập 2 (20%)."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 9 và 10: Quyền lực và ảnh hưởng; Xung đột và đàm phán",
          "activity": "Trên lớp. Bài 9.1 đến 9.3, 10.1 đến 10.3. Hai quiz và đóng vai hòa giải."
        },
        {
          "week": "Tuần 7 (20g)",
          "topic": "Chương 11: Lãnh đạo trong tổ chức",
          "activity": "Trên lớp. Bài 11.1 đến 11.3. Quiz và tình huống nhóm."
        },
        {
          "week": "Tuần 8 (20g)",
          "topic": "Chương 12: Thiết kế cơ cấu và văn hóa tổ chức",
          "activity": "Trên lớp. Bài 12.1 đến 12.4. Quiz và chấm cơ cấu một công ty thật."
        },
        {
          "week": "Tuần 9 (20g)",
          "topic": "Chương 13: Thay đổi tổ chức",
          "activity": "Trên lớp. Bài 13.1 đến 13.4. Quiz, nộp Bài tập 1 (30%) và Bài tập 3 (50%), làm đề tổng hợp."
        }
      ],
      "capstoneScenario": {
        "title": "Một vấn đề con người thật, từ câu hỏi tới thay đổi",
        "description": "Bạn đi cùng con đường của Hà ở Mộc Lan: nhìn ra vấn đề, giải thích bằng khái niệm và số liệu, đề xuất một thay đổi vừa túi tiền, rồi nhìn lại chính mình.",
        "deliverables": [
          "Hồ sơ tình huống của nhóm (Tuần 2 đến 9)",
          "Bài thuyết trình 15 phút (Tuần 5)",
          "Bài tự luận cá nhân 1.500 đến 2.000 từ (Tuần 9)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Khảo sát 240 nhân viên Mộc Lan (CSV)",
          "url": "https://staging-store.vneconomics.com/assets/obeh01/staff_survey.csv",
          "category": "Dữ liệu thực hành"
        },
        {
          "name": "Mạng lưới hỏi việc của Mộc Lan (CSV)",
          "url": "https://staging-store.vneconomics.com/assets/obeh01/advice_network.csv",
          "category": "Dữ liệu thực hành"
        },
        {
          "name": "Gallup: nơi làm việc ở Việt Nam (tiếng Anh)",
          "url": "https://www.gallup.com/workplace/707642/state-global-workplace-vietnam-country-level-data.aspx",
          "category": "Nghiên cứu và số liệu"
        },
        {
          "name": "Cục Thống kê: lao động, việc làm quý III năm 2026",
          "url": "https://www.nso.gov.vn/tin-tuc-thong-ke/2026/10/thong-cao-bao-chi-ve-tinh-hinh-lao-dong-viec-lam-quy-iii-va-9-thang-nam-2026/",
          "category": "Nghiên cứu và số liệu"
        },
        {
          "name": "Bộ luật Lao động, văn bản hợp nhất năm 2026",
          "url": "https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/12/221-vbhn-vpqh.signed.pdf",
          "category": "Luật và chính sách"
        },
        {
          "name": "Google re:Work: thế nào là một nhóm hiệu quả (tiếng Anh)",
          "url": "https://rework.withgoogle.com/intl/en/guides/understand-team-effectiveness",
          "category": "Học liệu mở"
        },
        {
          "name": "Thử nghiệm làm việc kết hợp trên tạp chí Nature 2024 (tiếng Anh)",
          "url": "https://pmc.ncbi.nlm.nih.gov/articles/PMC11208135/",
          "category": "Nghiên cứu và số liệu"
        }
      ]
    },
    "createdAt": "2026-12-28T12:00:00Z",
    "updatedAt": "2026-12-28T12:00:00Z"
  },
  "modules": [
    {
      "id": "obeh_m00",
      "classId": "public_lms_orgbeh_078216",
      "title": "Tổng quan & Định hướng học tập (078216)",
      "description": "Lộ trình 9 tuần (150 giờ), giáo trình, dữ liệu Mộc Lan và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m01",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 1: Giới thiệu lĩnh vực hành vi tổ chức",
      "description": "Tuần 1 • CLO1, CLO2, CLO4 • Vì sao học, thế nào là hiệu quả, bốn xu hướng ở nơi làm việc",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m02",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 2: Khác biệt cá nhân: tính cách và giá trị",
      "description": "Tuần 2 • CLO1, CLO4, CLO6 • Mô hình MARS, năm nét tính cách, MBTI, giá trị và đạo đức",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m03",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 3: Nhận thức về bản thân và người khác",
      "description": "Tuần 2 • CLO1, CLO4, CLO6 • Hình ảnh bản thân, quy kết, các cái bẫy khi đánh giá người",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m04",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 4: Cảm xúc, thái độ và căng thẳng",
      "description": "Tuần 3 • CLO1, CLO4, CLO5 • Cảm xúc, hài lòng, cam kết, căng thẳng và quyền tự chủ",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m05",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 5: Động lực làm việc",
      "description": "Tuần 4 • CLO1, CLO3, CLO4 • Bốn động lực, kỳ vọng, mục tiêu, công bằng và thiết kế công việc",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m06",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 6: Quá trình ra quyết định",
      "description": "Tuần 4 • CLO1, CLO5 • Bảng điểm có trọng số, thiên kiến, chi phí chìm và sáng tạo",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m07",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 7: Động lực nhóm",
      "description": "Tuần 5 • CLO1, CLO3 • Hao hụt, thiết kế nhóm, chuẩn mực, kế hoạch nhóm và Bài tập 1",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m08",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 8: Giao tiếp trong tổ chức",
      "description": "Tuần 5 • CLO1, CLO4, CLO5 • Chọn kênh, rào cản, văn hóa, tin đồn và Bài tập 2",
      "sortOrder": 8,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m09",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 9: Quyền lực và ảnh hưởng",
      "description": "Tuần 6 • CLO1, CLO4, CLO5 • Sự phụ thuộc, mạng lưới quan hệ và chính trị công sở",
      "sortOrder": 9,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m10",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 10: Xung đột và đàm phán",
      "description": "Tuần 6 • CLO1, CLO4, CLO5 • Hai loại xung đột, nguồn gốc cơ cấu, hòa giải và đàm phán",
      "sortOrder": 10,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m11",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 11: Lãnh đạo trong tổ chức",
      "description": "Tuần 7 • CLO1, CLO4, CLO5 • Lãnh đạo chuyển đổi, yếu tố thay thế và lãnh đạo ngầm định",
      "sortOrder": 11,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m12",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 12: Thiết kế cơ cấu và văn hóa tổ chức",
      "description": "Tuần 8 • CLO1, CLO2, CLO5 • Tầm quản lý, kiểu bộ phận, yếu tố hoàn cảnh và văn hóa tổ chức",
      "sortOrder": 12,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "obeh_m13",
      "classId": "public_lms_orgbeh_078216",
      "title": "Chương 13: Thay đổi tổ chức",
      "description": "Tuần 9 • CLO2, CLO5, CLO6 • Trường lực, ba giai đoạn, bốn con đường, đổi mới nhân sự, Bài tập 3 và đề tổng hợp",
      "sortOrder": 13,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i00_guide",
      "moduleId": "obeh_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 9 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 078216, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **giải thích được vì sao người ta làm như vậy ở nơi làm việc, dùng số liệu để kiểm tra lời giải thích ấy, đề xuất một thay đổi có tính toán, làm việc nhóm có kế hoạch và hiểu rõ hơn chính mình**.\n\nKhóa học bám theo đề cương **Hành vi tổ chức (078216)** của ngành Quản trị nhân lực, 3 tín chỉ, **150 giờ**: 45 giờ lý thuyết trên lớp và 105 giờ tự học, trong 9 tuần. Môn học trước là Quản trị học.\n\n**Tài liệu theo đề cương:**\n\n- Đỗ Xuân Trường, Đặng Thị Hương (chủ biên), Đinh Phương Hoa (2025), *Giáo trình Hành vi tổ chức*, Đại học Quốc gia Hà Nội (giáo trình chính).\n- DuBrin, A. J. (2019), *Fundamentals of Organizational Behavior*, Academic Media Solutions.\n- Robbins, S. P. và Judge, T. A. (2019), *Organizational Behavior*, Pearson.\n- McShane, S. và Von Glinow, M. A. (2024), *Organizational Behavior*, McGraw-Hill.\n\nBài giảng, ví dụ và câu hỏi ở đây do ban biên tập **tự soạn** từ kiến thức chung và nguồn công khai ghi ở từng bài, không chép từ sách. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Phần được thêm so với đề cương:** chuẩn đầu ra 2 và 4 đòi đánh giá văn hóa tổ chức, nhưng kế hoạch tuần không có bài về văn hóa, nên có Bài 12.4. Chuẩn đầu ra 2 và 6 cần thêm Bài 13.4 về đổi mới nhân sự và thích ứng nghề nghiệp. Khóa cũng thêm hai tệp dữ liệu để thực hành và rubric cho bài tự luận. Về kỹ năng của riêng người lãnh đạo, hãy học tiếp khóa Nghệ thuật lãnh đạo (079769).\n\n## 2. Học mỗi bài thế nào?\n\n1. **Trả lời câu hỏi đầu bài** trong một phút, trước khi xem gì khác.\n2. **Xem video**, ghi một điều mới và một điều muốn kiểm tra. Video do các kênh bên ngoài thực hiện, phần lớn bằng tiếng Anh.\n3. **Đọc bài và làm lại ít nhất một phép tính** bằng giấy hoặc bảng tính.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 9 tuần:** Chương 1 tuần 1; Chương 2 và 3 tuần 2; Chương 4 tuần 3; Chương 5 và 6 tuần 4; Chương 7 và 8 tuần 5, kèm thuyết trình; Chương 9 và 10 tuần 6; Chương 11, 12, 13 lần lượt tuần 7, 8, 9. Sáu tuần đầu mỗi tuần 15 giờ, ba tuần cuối mỗi tuần 20 giờ, đúng như đề cương. Tuần 2, 4, 5 và 6 có hai chương, nên hãy đọc trước một chương.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Chuyên cần | 10% | Mức hoàn thành bài học |\n| Làm việc nhóm | 10% | Bài tập 1 |\n| Thuyết trình (tuần 5) | 20% | Bài tập 2 |\n| Tự luận cuối kỳ | 60% | Bài tập 3 và đề tổng hợp |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: bài tập 60%, quiz 20% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Theo đề cương, vắng **quá 20%** số buổi thì không được dự thi cuối kỳ, và môn học đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc khi thực hành\n\n- **Mô hình là kính, không phải cái khuôn.** Dùng nó để nhìn, đừng ép người khác vào cho vừa.\n- **Đi cùng nhau chưa phải là gây ra nhau.** Dữ liệu một thời điểm chỉ gợi ý; muốn biết nguyên nhân thì phải thử có nhóm so sánh.\n- **Giữ kín điều người khác tin kể.** Ví dụ mang ra lớp phải đổi tên và được đồng ý.\n- **Khóa học không thay cho tư vấn tâm lý.** Nếu bạn đang căng thẳng kéo dài hoặc nghĩ tới việc làm hại bản thân, hãy tìm người thân, phòng tư vấn của trường hoặc cơ sở y tế ngay.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i00_tools",
      "moduleId": "obeh_m00",
      "itemType": "ARTICLE",
      "title": "Dữ liệu Mộc Lan và sổ số chuẩn",
      "summary": "Hai tệp dữ liệu tải về được, từ điển dữ liệu, các con số để đối chiếu và bảng công thức.",
      "externalUrl": "",
      "contentText": "**Mộc Lan** là công ty hư cấu dùng cho cả khóa: xưởng nội thất gỗ có 240 nhân viên. Hai tệp dữ liệu do máy tính mô phỏng để luyện tập, không phải của doanh nghiệp hay con người nào.\n\n**Nhân vật:** Tường (giám đốc), Hà (nhân viên nhân sự mới), Bảo (quản đốc xưởng), Ngân (trưởng nhóm thiết kế, vừa được đề bạt), Quân (trưởng nhóm bán hàng), Lụa (thủ kho, người ai cũng hỏi).\n\n## 1. Tệp dữ liệu\n\n- [staff_survey.csv](https://staging-store.vneconomics.com/assets/obeh01/staff_survey.csv): 240 dòng, mỗi dòng là một nhân viên. Dùng ở Bài 4.2, 4.3, 11.2, 12.3, 12.4 và Bài tập 3.\n- [advice_network.csv](https://staging-store.vneconomics.com/assets/obeh01/advice_network.csv): 22 dòng, mỗi dòng nói ai hỏi việc ai. Dùng ở Bài 8.3 và 9.2.\n\n## 2. Từ điển dữ liệu\n\n| Cột | Nghĩa |\n| :--- | :--- |\n| staff_id | Mã nhân viên, không phải tên thật |\n| department | Bộ phận: workshop (xưởng), design (thiết kế), sales (bán hàng), delivery (giao lắp), office (văn phòng) |\n| tenure_years | Số năm đã làm |\n| conscientiousness, extraversion | Điểm tận tâm và hướng ngoại, 1 đến 5 |\n| workload, autonomy, stress | Khối lượng việc, quyền tự chủ, căng thẳng, 1 đến 5 |\n| satisfaction, affective_commitment | Hài lòng và gắn bó tình cảm, 1 đến 5 |\n| absence_days_half_year | Số ngày nghỉ trong nửa năm |\n| performance_rating | Điểm hiệu suất do quản lý chấm, 1 đến 5 |\n| left_within_year | Có nghỉ việc trong năm sau đó không: 1 là có, 0 là không |\n| asks, is_asked | Người hỏi và người được hỏi; W là thợ, D là thiết kế viên, S là người bán hàng, DL là người giao lắp |\n\n## 3. Sổ số chuẩn\n\nĐối chiếu mọi bài làm và mọi câu trả lời của AI với các bảng này.\n\n| Bộ phận | Số người | Khối lượng việc | Tự chủ | Căng thẳng | Hài lòng | Gắn bó | Đã nghỉ |\n| :--- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |\n| workshop | 110 | 3,64 | 2,44 | 3,55 | 2,83 | 2,95 | 24 |\n| design | 24 | 3,18 | 3,97 | 2,30 | 3,80 | 3,77 | 3 |\n| sales | 46 | 3,39 | 3,33 | 2,85 | 3,30 | 3,27 | 9 |\n| delivery | 30 | 3,72 | 2,59 | 3,49 | 2,81 | 2,97 | 8 |\n| office | 30 | 2,90 | 3,25 | 2,62 | 3,50 | 3,61 | 3 |\n| **Cả công ty** | **240** | **3,47** | **2,88** | **3,17** | **3,10** | **3,18** | **47** |\n\nĐiểm hiệu suất: workshop 3,24, design 3,41, sales 3,25, delivery 2,98, office 3,29, cả công ty 3,23. Số ngày nghỉ nửa năm: 2,20, 1,67, 1,70, 2,17, 1,57 và 1,97.\n\n| Cặp biến | Tương quan |\n| :--- | ---: |\n| Tận tâm và hiệu suất | 0,35 |\n| Hướng ngoại và hiệu suất (riêng bán hàng) | 0,54 |\n| Hài lòng và hiệu suất | 0,18 |\n| Tự chủ và hài lòng | 0,65 |\n| Khối lượng việc và căng thẳng | 0,73 |\n| Căng thẳng và ngày nghỉ | 0,46 |\n| Gắn bó và nghỉ việc | -0,30 |\n\n**Các con số khác:** quý trước có 600 đơn, 132 đơn trễ (22%); thay một người tốn 18 triệu đồng; 47 người nghỉ tốn 846 triệu đồng một năm; mạng lưới hỏi việc có mật độ 0,12, Lụa được 8 người hỏi.\n\n## 4. Bảng công thức\n\n| Tên | Công thức | Bài |\n| :--- | :--- | :---: |\n| Động lực kỳ vọng | Làm được × được nhận × đáng | 5.1 |\n| Điểm có trọng số | Tổng của trọng số × điểm từng tiêu chí | 6.1 |\n| Quyết định làm tiếp | Lợi ích tương lai - chi phí tương lai; bỏ khoản đã chi | 6.2 |\n| Số mối liên lạc | n × (n - 1) / 2 | 7.1 |\n| Mật độ mạng lưới | Số mũi tên / (n × (n - 1)) | 9.2 |\n| Số quản lý trực tiếp | Số nhân viên / tầm quản lý | 12.1 |\n| Tác dụng ròng của thay đổi | Mức giảm của nhóm thử - mức giảm của nhóm so sánh | 13.2 |\n| Lợi ích giữ người | Số người giữ được × chi phí thay một người - chi phí chương trình | 13.4 |",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i00_gallup",
      "moduleId": "obeh_m00",
      "itemType": "DOCUMENT",
      "title": "Bài đọc: nhân viên Việt Nam cảm thấy thế nào ở nơi làm việc",
      "summary": "Trang số liệu của Gallup về Việt Nam, dùng cho Chương 4 và Bài 13.4.",
      "externalUrl": "https://www.gallup.com/workplace/707642/state-global-workplace-vietnam-country-level-data.aspx",
      "contentText": "Trang [Gallup về Việt Nam](https://www.gallup.com/workplace/707642/state-global-workplace-vietnam-country-level-data.aspx) cho thấy 9% nhân viên gắn kết với công việc và 78% ở mức không gắn kết nhưng không chống đối. Khi đọc, hãy tìm ba điều: câu hỏi khảo sát là gì, Việt Nam đứng ở đâu trong khu vực, và con số nào về cảm xúc hằng ngày trái với hình dung của bạn. Rồi tự hỏi: ở nơi bạn học hoặc làm, tỷ lệ ấy có lẽ là bao nhiêu, và bạn đo bằng cách nào?",
      "config": {},
      "estimatedMinutes": 15,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i01_what",
      "moduleId": "obeh_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Hành vi tổ chức là gì và vì sao nên học?",
      "summary": "Gặp xưởng nội thất Mộc Lan, ba cấp độ phân tích và bốn điểm tựa giúp phân biệt nghiên cứu với lẽ thường.",
      "externalUrl": "https://www.youtube.com/watch?v=rqbiJtMXisQ",
      "contentText": "> Câu hỏi của bài: **gỗ tốt, thợ giỏi, máy mới, vậy sao đơn hàng vẫn trễ?**\n\nHọc xong bài này, bạn nêu được định nghĩa hành vi tổ chức, phân tích một vấn đề ở ba cấp độ và nói được vì sao lẽ thường chưa đủ *(CLO1)*.\n\n## 1. Người đi cùng bạn suốt khóa học\n\n**Mộc Lan** là công ty nội thất gỗ hư cấu với 240 nhân viên: 110 người ở xưởng, 24 thiết kế, 46 bán hàng, 30 giao lắp và 30 văn phòng. Quý vừa rồi công ty nhận 600 đơn, 132 đơn giao trễ. Trong năm qua 47 người nghỉ việc.\n\nGiám đốc **Tường** nghĩ cần mua thêm máy. **Hà**, chuyên viên nhân sự mới, thì muốn hỏi chuyện mọi người trước. Bạn sẽ còn gặp **Bảo** (quản đốc xưởng), **Ngân** (trưởng nhóm thiết kế), **Quân** (trưởng nhóm bán hàng) và **Lụa** (thủ kho, không có chức vụ gì cao, nhưng ai cũng tìm đến).\n\n## 2. Định nghĩa và ba cấp độ\n\n**Hành vi tổ chức** là ngành nghiên cứu điều con người nghĩ, cảm thấy và làm ở trong và quanh các tổ chức. Cùng một chuyện \"giao trễ\", ta có thể nhìn ở ba cấp độ:\n\n| Cấp độ | Câu hỏi về đơn trễ | Chương liên quan |\n| :--- | :--- | :--- |\n| **Cá nhân** | Người thợ có đủ kỹ năng, động lực và hiểu đúng việc cần làm không? | 2, 3, 4, 5, 6 |\n| **Nhóm** | Thiết kế và xưởng có báo cho nhau khi bản vẽ thay đổi không? | 7, 8, 9, 10, 11 |\n| **Tổ chức** | Ai có quyền quyết định đơn nào làm trước, và thưởng theo tiêu chí gì? | 12, 13 |\n\n> [!EXAMPLE] Ví dụ 1: Ba lời giải thích cho một chiếc tủ trễ\n> **Tình huống:** tủ áo của khách bị giao chậm 9 ngày. Tường nói thợ lười. Hà tìm hiểu và thấy Ngân đã sửa bản vẽ hai lần mà xưởng chỉ nhận được một lần.\n>\n> **Rút ra:** lời giải thích đầu tiên hay dừng ở cấp cá nhân. Người học hành vi tổ chức luôn hỏi thêm: nhóm và tổ chức đã góp phần thế nào?\n\n## 3. Bốn điểm tựa thay cho cảm tính\n\nĐề cương gọi đây là các \"neo kiến thức\", tức là những nguyên tắc giữ cho ta khỏi trôi theo cảm tính:\n\n1. **Dựa trên nghiên cứu có hệ thống:** so nhiều trường hợp thay vì nhớ một chuyện đáng nhớ.\n2. **Đa ngành:** mượn từ tâm lý học, xã hội học, kinh tế học, và gần đây là khoa học dữ liệu.\n3. **Tùy tình huống:** hiếm có cách làm nào tốt cho mọi nơi; hãy hỏi \"tốt khi nào?\".\n4. **Nhiều cấp độ:** xem cả cá nhân, nhóm và tổ chức trước khi kết luận.\n\n> [!EXAMPLE] Ví dụ 2: Người vui thì làm giỏi, có chắc không?\n> **Tình huống:** lẽ thường nói nhân viên hài lòng sẽ làm việc tốt. Hà lấy khảo sát 240 người của Mộc Lan để kiểm tra: hệ số tương quan giữa mức hài lòng và điểm hiệu suất là 0,18.\n>\n> **Rút ra:** câu nói ấy đúng một phần, nhưng yếu hơn ta tưởng. Có người hài lòng vì việc nhàn, có người giỏi mà đang chán. Bài 4.2 sẽ quay lại chuyện này.\n\n> [!TIP] Ba câu hỏi trước khi kết luận về một người\n> Người này có biết rõ việc cần làm không? Có đủ công cụ và thời gian không? Nếu thay người khác vào đúng chỗ đó, chuyện có khác đi không? Câu thứ ba thường làm ta đổi ý.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Theo báo cáo của Gallup, chỉ 9% người lao động Việt Nam được khảo sát thấy gắn kết với công việc, trong khi 78% cho rằng đang là thời điểm tốt để tìm việc. Hai con số đứng cạnh nhau cho thấy vì sao hiểu hành vi con người là chuyện sống còn với doanh nghiệp.\n\n> [!WARNING] Lỗi hay gặp\n> Đọc một thuyết rồi dán nhãn cho đồng nghiệp: \"chị ấy hướng nội nên không bán hàng được\". Môn học này đưa ra xu hướng trung bình của nhiều người, không phải lời phán về một người.\n\n> Nguồn: [Gallup, Vietnam](https://www.gallup.com/workplace/707642/state-global-workplace-vietnam-country-level-data.aspx); cấu trúc theo Chương 1 của đề cương 078216. Mộc Lan và mọi con số của công ty do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i01_effective",
      "moduleId": "obeh_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Thế nào là một tổ chức hiệu quả?",
      "summary": "Bốn góc nhìn: hệ thống mở, học tập, thực hành hiệu suất cao và các bên liên quan; tính chi phí của 47 người nghỉ việc.",
      "externalUrl": "https://www.youtube.com/watch?v=jk8013gR_rE",
      "contentText": "> Câu hỏi của bài: **lãi cao một năm đã đủ để gọi là công ty tốt chưa?**\n\nHọc xong bài này, bạn dùng bốn góc nhìn để đánh giá hiệu quả của một tổ chức và tính chi phí nghỉ việc *(CLO1, CLO2)*.\n\n## 1. Bốn góc nhìn, một công ty\n\nĐạt mục tiêu là chưa đủ, vì mục tiêu có thể quá dễ hoặc sai. Các giáo trình thường kết hợp bốn góc nhìn:\n\n| Góc nhìn | Ý chính | Hỏi ở Mộc Lan |\n| :--- | :--- | :--- |\n| **Hệ thống mở** | Tổ chức lấy đầu vào từ môi trường, biến đổi, trả lại sản phẩm và phải thích nghi | Khi giá gỗ tăng hay khách chuộng màu mới, bao lâu ta đổi được? |\n| **Tổ chức học tập** | Thu nhận, chia sẻ, sử dụng và lưu giữ tri thức | Khi thợ cả nghỉ, bí quyết ghép mộng có đi theo không? |\n| **Thực hành hiệu suất cao** | Trao quyền, đào tạo, thưởng theo kết quả, được dùng cùng nhau | Thợ có được tự dừng máy khi thấy lỗi không? |\n| **Các bên liên quan** | Đáp ứng nhu cầu của khách, nhân viên, nhà cung cấp, cộng đồng, theo giá trị và đạo đức | Lãi có đến từ việc ép thợ tăng ca không? |\n\nBốn góc nhìn này bổ sung cho nhau. Một công ty có thể lãi năm nay nhờ cắt đào tạo, rồi trả giá ở hai góc nhìn \"học tập\" và \"các bên liên quan\" vào năm sau.\n\n## 2. Đổi chuyện con người ra tiền\n\nGiám đốc nghe tiền rõ hơn nghe lý thuyết. Hà cộng chi phí thay một người: tuyển 4 triệu, kèm việc 6 triệu, sản lượng hụt trong ba tháng đầu 8 triệu.\n\n$$\\text{chi phí nghỉ việc} = 47 \\times (4 + 6 + 8) = 846$$\n\n\n> [!EXAMPLE] Ví dụ 3: Mua máy hay giữ người?\n> **Dữ liệu:** 47 người nghỉ mỗi năm, mỗi người tốn 18 triệu đồng để thay. Chiếc máy Tường muốn mua giá 800 triệu đồng.\n>\n> **Tính:** 47 × 18 = 846 triệu đồng mỗi năm, tức 70,5 triệu mỗi tháng. Riêng xưởng có 24 người nghỉ, tốn 432 triệu.\n>\n> **Rút ra:** mỗi năm công ty mất hơn giá một chiếc máy mà không ghi vào sổ nào cả. Con số này khiến Tường đồng ý cho Hà ba tháng để tìm hiểu.\n\n> [!EXAMPLE] Ví dụ 4: Tri thức rời đi lúc năm giờ chiều\n> **Tình huống:** một thợ cả nghỉ hưu, sau đó tỷ lệ tủ bị vênh cửa tăng gấp đôi. Không ai ghi lại cách người ấy chọn thớ gỗ theo mùa mưa.\n>\n> **Rút ra:** theo góc nhìn học tập, tài sản quý nhất nằm trong đầu người. Hãy ghi hình, kèm cặp và luân chuyển trước khi cần đến.\n\n> [!TIP] Bảng điểm một trang\n> Với tổ chức bạn đang học hoặc làm, cho mỗi góc nhìn một điểm từ 1 đến 5 kèm đúng một bằng chứng. Góc nhìn nào không có bằng chứng thì đó là chỗ cần hỏi thêm.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Nhiều doanh nghiệp gia đình ở Việt Nam tính rất kỹ tiền gỗ, tiền điện nhưng không theo dõi số người nghỉ. Chỉ cần một bảng tính ghi ngày vào, ngày nghỉ và lý do, bạn đã có dữ liệu mà nhiều nơi không có.\n\n> [!WARNING] Lỗi hay gặp\n> Dùng một con số duy nhất cho hiệu quả. Doanh thu tăng mà 47 người nghỉ, hoặc không ai nghỉ mà khách bỏ đi, đều là bức tranh thiếu một nửa.\n\n> Nguồn: bốn góc nhìn là cách trình bày thường gặp trong giáo trình hành vi tổ chức nêu ở đề cương 078216. Mọi chi phí của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i01_trends",
      "moduleId": "obeh_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Bốn xu hướng đang đổi nơi làm việc",
      "summary": "Đa dạng và hòa nhập, cân bằng công việc và cuộc sống, làm việc từ xa, và quan hệ việc làm mới, cùng bằng chứng cho từng xu hướng.",
      "externalUrl": "https://www.youtube.com/watch?v=LTJ_r_-WhKc",
      "contentText": "> Câu hỏi của bài: **cho nhân viên thiết kế làm ở nhà hai ngày mỗi tuần, công ty được gì và mất gì?**\n\nHọc xong bài này, bạn giải thích được bốn xu hướng, phân biệt đa dạng bề mặt với đa dạng chiều sâu và dùng bằng chứng để bàn về làm việc từ xa *(CLO1, CLO4)*.\n\n## 1. Đa dạng và hòa nhập\n\n**Đa dạng bề mặt** là những khác biệt nhìn thấy được: tuổi, giới tính, vùng miền. **Đa dạng chiều sâu** là khác biệt về giá trị, niềm tin, cách làm việc. Có đủ người khác nhau trong phòng mới chỉ là đa dạng; **hòa nhập** là khi người ấy được hỏi ý kiến và ý kiến ấy có cơ hội thay đổi quyết định.\n\n> [!EXAMPLE] Ví dụ 5: Có mặt nhưng không được hỏi\n> **Tình huống:** xưởng có 19 thợ nữ trên 110 người. Trong buổi họp chọn máy chà nhám, không ai hỏi họ, và chiếc máy mua về có tay cầm quá cao với phần lớn trong số đó.\n>\n> **Rút ra:** thiếu hòa nhập không chỉ là chuyện công bằng, nó làm hỏng cả một quyết định kỹ thuật.\n\n## 2. Cân bằng và làm việc từ xa\n\nGajendran và Harrison (2007) tổng hợp 46 nghiên cứu với 12.883 nhân viên. Làm việc từ xa có tác động nhỏ nhưng phần lớn có lợi: thêm tự chủ, bớt xung đột giữa công việc và gia đình, hài lòng hơn. Nhìn chung nó không làm hỏng quan hệ nơi làm việc, **trừ khi** ở mức cao, trên 2,5 ngày mỗi tuần: lúc đó quan hệ với đồng nghiệp xấu đi.\n\n> [!EXAMPLE] Ví dụ 6: Hai ngày, đúng hai ngày\n> **Tình huống:** nhóm thiết kế 24 người xin làm ở nhà. Hà đề xuất hai ngày một tuần, thứ ba và thứ năm; ba ngày còn lại cả nhóm cùng có mặt để ra xưởng xem mẫu.\n>\n> **Rút ra:** con số hai ngày nằm dưới ngưỡng 2,5, và chọn cùng ngày giúp giữ được những cuộc gặp tình cờ. Người thợ xưởng không thể làm ở nhà, nên Hà chuẩn bị luôn một quyền lợi khác cho họ: được chọn ca.\n\n\n## 3. Quan hệ việc làm mới\n\nBên cạnh hợp đồng dài hạn, tổ chức ngày càng dùng người làm theo dự án, làm bán thời gian, làm qua nền tảng. Ai cũng linh hoạt hơn, nhưng ai lo đào tạo, bảo hiểm và cảm giác thuộc về? Khi mở rộng sang dùng trí tuệ nhân tạo, câu hỏi còn thêm: việc nào giao cho máy, và người bị ảnh hưởng có được báo trước không?\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chọn một xu hướng trong bài và viết hai câu: lợi cho ai, thiệt cho ai ở Mộc Lan.\n2. Nếu giảm được số người nghỉ từ 47 xuống 30, công ty tiết kiệm bao nhiêu?\n3. Một nhóm có đủ ba miền nhưng ai cũng nghĩ giống trưởng nhóm. Nhóm này đa dạng kiểu nào và thiếu kiểu nào?\n\n\n> [!NOTE] Đáp án\n> Câu 1: bài tốt nêu được người thiệt, ví dụ thợ xưởng khi chỉ khối văn phòng được làm ở nhà. Câu 2: 17 × 18 = 306 triệu đồng mỗi năm. Câu 3: có đa dạng bề mặt, thiếu đa dạng chiều sâu, hoặc có mà không dám nói ra.\n\n> [!TIP] Thử nghiệm nhỏ trước khi ban hành\n> Muốn đổi cách làm việc, hãy thử với một nhóm trong tám tuần, đo cùng một chỉ số trước và sau, rồi mới viết thành quy định.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Ở Việt Nam nhiều lao động chuyển thẳng từ nông thôn vào xưởng, chênh nhau hai ba thế hệ trong cùng một chuyền. Khác biệt về tuổi và vùng miền là loại đa dạng gặp hằng ngày, nên bắt đầu từ đó.\n\n> [!WARNING] Lỗi hay gặp\n> Chép nguyên chính sách của công ty nước ngoài. Con số 2,5 ngày là kết quả trung bình của nhiều nơi, không phải luật; hãy đo lại ở chỗ mình.\n\n> Nguồn: tóm tắt nghiên cứu Gajendran & Harrison (2007), The Good, the Bad, and the Unknown about Telecommuting, Journal of Applied Psychology, đọc qua Consensus; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i01_fc",
      "moduleId": "obeh_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Giới thiệu hành vi tổ chức (6 thẻ)",
      "summary": "Khái niệm chính của Chương 1.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc01_1",
            "front": "Hành vi tổ chức",
            "back": "Nghiên cứu điều con người nghĩ, cảm thấy và làm ở trong và quanh các tổ chức."
          },
          {
            "id": "obeh_fc01_2",
            "front": "Ba cấp độ phân tích",
            "back": "Cá nhân, nhóm và tổ chức."
          },
          {
            "id": "obeh_fc01_3",
            "front": "Điểm tựa \"tùy tình huống\"",
            "back": "Hiếm có cách làm tốt cho mọi nơi; phải hỏi nó tốt khi nào."
          },
          {
            "id": "obeh_fc01_4",
            "front": "Góc nhìn hệ thống mở",
            "back": "Tổ chức nhận đầu vào, biến đổi, trả đầu ra và phải thích nghi với môi trường."
          },
          {
            "id": "obeh_fc01_5",
            "front": "Đa dạng chiều sâu",
            "back": "Khác biệt về giá trị, niềm tin và cách làm việc, không nhìn thấy ngay."
          },
          {
            "id": "obeh_fc01_6",
            "front": "Hòa nhập",
            "back": "Người khác biệt được hỏi ý kiến và ý kiến ấy có thể thay đổi quyết định."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i01_quiz",
      "moduleId": "obeh_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Giới thiệu hành vi tổ chức (6 câu • 10 phút)",
      "summary": "Sáu câu về định nghĩa, cấp độ, hiệu quả tổ chức và xu hướng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi tổ chức nghiên cứu điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Cách tính lương và thuế cho nhân viên"
              },
              {
                "id": "b",
                "text": "Quy trình kỹ thuật để sản xuất hàng loạt"
              },
              {
                "id": "c",
                "text": "Điều con người nghĩ, cảm thấy và làm ở trong và quanh tổ chức"
              },
              {
                "id": "d",
                "text": "Các điều luật về hợp đồng lao động"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trọng tâm là suy nghĩ, cảm xúc và hành động của con người ở cấp cá nhân, nhóm và tổ chức.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "obeh_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Xưởng và thiết kế không báo cho nhau khi bản vẽ đổi. Đây là vấn đề ở cấp độ nào trước hết?",
            "options": [
              {
                "id": "a",
                "text": "Nhóm và quan hệ giữa các nhóm"
              },
              {
                "id": "b",
                "text": "Tính cách của từng người thợ"
              },
              {
                "id": "c",
                "text": "Môi trường kinh tế bên ngoài"
              },
              {
                "id": "d",
                "text": "Kỹ năng cá nhân của giám đốc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thông tin đứt ở chỗ hai nhóm gặp nhau, nên bắt đầu từ cấp nhóm trước khi xét từng cá nhân.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "obeh_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi năm 20 người nghỉ, chi phí thay một người là 18 triệu đồng. Nếu giảm số người nghỉ đi một nửa, công ty tiết kiệm bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "360 triệu đồng"
              },
              {
                "id": "b",
                "text": "180 triệu đồng"
              },
              {
                "id": "c",
                "text": "90 triệu đồng"
              },
              {
                "id": "d",
                "text": "36 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giảm một nửa là bớt 10 người: 10 × 18 = 180 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "obeh_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Thợ cả nghỉ hưu và bí quyết biến mất theo. Góc nhìn nào về hiệu quả tổ chức giải thích rõ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Hệ thống mở"
              },
              {
                "id": "b",
                "text": "Các bên liên quan"
              },
              {
                "id": "c",
                "text": "Thực hành hiệu suất cao"
              },
              {
                "id": "d",
                "text": "Tổ chức học tập"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Góc nhìn học tập chú ý tới việc thu nhận, chia sẻ, sử dụng và lưu giữ tri thức; ở đây khâu lưu giữ đã hỏng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "obeh_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Công ty muốn cho làm việc từ xa bốn ngày mỗi tuần. Theo tổng hợp của Gajendran và Harrison, rủi ro nào cần theo dõi nhất?",
            "options": [
              {
                "id": "a",
                "text": "Xung đột công việc và gia đình tăng lên"
              },
              {
                "id": "b",
                "text": "Nhân viên mất cảm giác tự chủ"
              },
              {
                "id": "c",
                "text": "Mức hài lòng giảm mạnh"
              },
              {
                "id": "d",
                "text": "Quan hệ với đồng nghiệp xấu đi"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trên 2,5 ngày mỗi tuần, lợi ích về gia đình rõ hơn nhưng quan hệ với đồng nghiệp bị tổn hại.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "obeh_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Tình huống nào cho thấy đa dạng nhưng chưa hòa nhập?",
            "options": [
              {
                "id": "a",
                "text": "Nhóm toàn người cùng tuổi, cùng quê"
              },
              {
                "id": "b",
                "text": "Nhóm khác nhau và ý kiến của ai cũng được bàn tới"
              },
              {
                "id": "c",
                "text": "Nhóm có nhiều lứa tuổi nhưng quyết định chỉ do một người đưa ra mà không hỏi ai"
              },
              {
                "id": "d",
                "text": "Nhóm nhỏ chỉ có hai người bạn thân"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đa dạng là có mặt người khác nhau; hòa nhập là tiếng nói của họ có thể ảnh hưởng tới quyết định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i02_bigfive",
      "moduleId": "obeh_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Bốn yếu tố của hành vi và năm nét tính cách",
      "summary": "Mô hình MARS để chẩn đoán hiệu suất, năm nét tính cách lớn, và tính cách dự báo được bao nhiêu trên dữ liệu Mộc Lan.",
      "externalUrl": "https://www.youtube.com/watch?v=rN_3VHwrL8s",
      "contentText": "> Câu hỏi của bài: **muốn tuyển người bán hàng giỏi, nên tìm người hướng ngoại hay người cẩn thận?**\n\nHọc xong bài này, bạn dùng mô hình MARS để chẩn đoán hiệu suất, mô tả năm nét tính cách và đọc đúng độ mạnh của một hệ số tương quan *(CLO1)*.\n\n## 1. Trước khi nói về tính cách\n\nMột người làm chưa tốt vì bốn lý do có thể có, viết tắt là **MARS**: động lực (Motivation), khả năng (Ability), hiểu vai trò (Role perceptions) và hoàn cảnh (Situational factors). Chỉ cần thiếu một, hiệu suất sẽ giảm.\n\n| Yếu tố | Dấu hiệu ở xưởng | Cách xử lý phù hợp |\n| :--- | :--- | :--- |\n| **Động lực** | Làm được nhưng không muốn làm | Mục tiêu, công nhận, công việc có ý nghĩa |\n| **Khả năng** | Muốn làm mà ghép mộng vẫn hở | Đào tạo, đổi việc cho hợp |\n| **Hiểu vai trò** | Làm rất kỹ nhưng sai thứ tự ưu tiên | Nói rõ kết quả cần có và việc nào trước |\n| **Hoàn cảnh** | Thiếu gỗ, máy hỏng, bản vẽ đến muộn | Sửa hệ thống, đừng nhắc nhở người |\n\n## 2. Năm nét tính cách lớn\n\n**Tính cách** là khuôn mẫu tương đối bền về cách nghĩ, cảm và làm. Mô hình được kiểm chứng nhiều nhất gồm năm nét: **tận tâm**, **ổn định cảm xúc**, **hướng ngoại**, **dễ hòa hợp** và **cởi mở với cái mới**. Mỗi nét là một thang liên tục, ai cũng nằm đâu đó ở giữa.\n\nZell và Lesch (2021) gộp 54 phân tích tổng hợp, hơn 550.000 người. Tận tâm liên hệ mạnh nhất với kết quả, ở mức 0,19; bốn nét kia quanh mức 0,10 đến 0,13 về độ lớn. Đó là mối liên hệ có thật nhưng khiêm tốn.\n\n> [!EXAMPLE] Ví dụ 1: Hướng ngoại giúp ai?\n> **Dữ liệu:** trong tệp khảo sát của Mộc Lan, tương quan giữa hướng ngoại và hiệu suất ở nhóm bán hàng là 0,54, còn ở 194 người còn lại là 0,01.\n>\n> **Tính:** bình phương 0,54 được khoảng 0,29, tức chừng 29% khác biệt về hiệu suất bán hàng đi cùng với khác biệt về hướng ngoại.\n>\n> **Rút ra:** một nét tính cách chỉ có ích khi công việc cần đến nó. Lọc thợ mộc theo độ hướng ngoại là vô nghĩa. Con số 0,54 ở đây cao hơn thực tế thường gặp vì dữ liệu được mô phỏng để dễ thấy.\n\n> [!EXAMPLE] Ví dụ 2: Người ít tận tâm có luôn làm kém?\n> **Dữ liệu:** 73 người có điểm tận tâm từ 4 trở lên đạt hiệu suất trung bình 3,42; 45 người dưới 3 điểm đạt 2,91. Nhưng 22 người trong nhóm cao có hiệu suất dưới 3, và 7 người trong nhóm thấp đạt từ 3,5 trở lên.\n>\n> **Rút ra:** trung bình khác nhau, từng người thì không đoán chắc được. Nếu chỉ tuyển theo bài đo tính cách, công ty sẽ loại nhầm 7 người giỏi.\n\n\n> [!TIP] Phỏng vấn bằng việc đã làm\n> Thay vì hỏi \"bạn có cẩn thận không?\", hãy hỏi \"kể một lần bạn phát hiện lỗi trước khi giao hàng; bạn đã làm gì?\". Hành vi cụ thể đáng tin hơn lời tự nhận xét.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Nhiều tin tuyển dụng ở ta ghi \"năng động, chịu được áp lực\" cho mọi vị trí, từ kế toán tới tài xế. Hãy thử viết lại một tin như vậy bằng ba hành vi cụ thể mà công việc thực sự cần.\n\n> [!WARNING] Lỗi hay gặp\n> Đổ lỗi cho tính cách khi nguyên nhân là hoàn cảnh. Bảo từng chê một thợ \"cẩu thả\", trong khi chiếc máy bào bị lệch 2 mm suốt cả tháng.\n\n> Nguồn: tóm tắt nghiên cứu Zell & Lesch (2021), Big Five Personality Traits and Performance, Journal of Personality, đọc qua Consensus; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i02_darkmbti",
      "moduleId": "obeh_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Bộ ba đen tối và chuyện bốn chữ cái MBTI",
      "summary": "Ba nét tính cách gây hại ở nơi làm việc, vì sao MBTI được yêu thích và vì sao không nên dùng nó để tuyển người.",
      "externalUrl": "https://www.youtube.com/watch?v=HfHN1xdiOjA",
      "contentText": "> Câu hỏi của bài: **bạn là INFP hay ESTJ, và điều đó nói được gì về công việc của bạn?**\n\nHọc xong bài này, bạn nhận ra ba nét của bộ ba đen tối, giải thích độ tin cậy và độ giá trị của một bài đo, rồi quyết định khi nào dùng MBTI *(CLO1, CLO4, CLO6)*.\n\n## 1. Bộ ba đen tối\n\n- **Xảo quyệt kiểu Machiavelli:** coi người khác là công cụ, tin rằng mục đích biện minh cho phương tiện.\n- **Ái kỷ:** thấy mình đặc biệt, cần được ngưỡng mộ, khó nhận lỗi.\n- **Thái nhân cách (mức dưới lâm sàng):** thiếu đồng cảm, bốc đồng, không áy náy.\n\nO'Boyle và cộng sự (2012) tổng hợp 245 mẫu với 43.907 người: cả ba nét đều đi cùng **hành vi phản tác dụng** như gian lận, phá hoại, bắt nạt; còn hiệu suất chỉ giảm nhẹ. Nghĩa là nhìn vào doanh số bạn có thể không thấy vấn đề.\n\n> [!EXAMPLE] Ví dụ 3: Người bán giỏi nhất và 4 đồng nghiệp ra đi\n> **Tình huống:** một nhân viên bán hàng của Mộc Lan mang về 90 triệu đồng lợi nhuận mỗi năm nhờ hứa ngày giao không thể thực hiện, rồi đổ lỗi cho xưởng. Bốn đồng nghiệp đã nghỉ vì người này.\n>\n> **Tính:** 4 × 18 = 72 triệu đồng để thay bốn người. Phần lãi thật chỉ còn 90 − 72 = 18 triệu, chưa tính khách giận vì giao trễ.\n>\n> **Rút ra:** hãy đánh giá cả kết quả lẫn cách đạt kết quả, và hỏi đồng nghiệp chứ đừng chỉ hỏi sếp.\n\n\n## 2. MBTI: vui thì được, tuyển người thì không\n\nMBTI dựa trên ý tưởng của Carl Jung, chia người ta thành 16 kiểu qua bốn cặp chữ cái. Để tin một bài đo, cần hai điều: **độ tin cậy** (đo lại ra kết quả gần giống) và **độ giá trị** (đo đúng điều cần đo và dự báo được việc cần dự báo).\n\nBằng chứng về MBTI không một chiều. Erford và cộng sự (2025) xem 193 nghiên cứu và thấy các câu hỏi trong từng thang khớp nhau tốt, từ 0,845 đến 0,921; nhưng trong 25 năm ấy họ không tìm thấy nghiên cứu nào về đo lại sau một thời gian hay về cấu trúc của thang đo. Khoảng trống đó đủ lớn để không dùng MBTI cho quyết định tuyển, sa thải hay thăng chức.\n\n> [!EXAMPLE] Ví dụ 4: Một điểm thay đổi, cả bốn chữ cái đổi theo\n> **Tình huống:** Quân được 51 trên 100 ở thang hướng ngoại nên mang chữ E; tháng sau được 49 nên thành chữ I. Ngân được 95, cũng mang chữ E.\n>\n> **Rút ra:** chia hai nhóm làm mất thông tin: Quân gần như không đổi mà nhãn đổi hẳn, trong khi hai người mang chung chữ E lại rất khác nhau. Năm nét tính cách lớn giữ điểm số liên tục nên tránh được lỗi này.\n\n\n> [!TIP] Dùng MBTI đúng chỗ\n> Trong buổi làm quen, hãy dùng nó để mở câu chuyện: \"bạn thích làm việc nhóm hay làm một mình trước rồi mới bàn?\". Hỏi xong thì cất nhãn đi, giữ lại câu trả lời.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Sinh viên Việt Nam hay ghi bốn chữ cái vào hồ sơ xin việc. Người tuyển dụng hiểu đo lường sẽ quan tâm hơn tới một dòng như \"điều phối 12 tình nguyện viên trong 3 tháng\".\n\n> [!WARNING] Lỗi hay gặp\n> Tự chẩn đoán đồng nghiệp là \"thái nhân cách\" sau một lần cãi nhau. Các nét này là thang liên tục và cần công cụ đo cùng người có chuyên môn; việc của bạn là mô tả hành vi gây hại, không phải chẩn đoán.\n\n> Nguồn: tóm tắt nghiên cứu O'Boyle, Forsyth, Banks & McDaniel (2012), A Meta-Analysis of the Dark Triad and Work Behavior, Journal of Applied Psychology; Erford et al. (2025), A 25-Year Review of the MBTI Form M, Journal of Counseling & Development, đọc qua Consensus; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i02_values",
      "moduleId": "obeh_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Giá trị, đạo đức và văn hóa",
      "summary": "Giá trị dẫn đường cho lựa chọn thế nào, bốn nguyên tắc để xử lý chuyện khó xử, và giá trị khác nhau giữa các nền văn hóa.",
      "externalUrl": "https://www.youtube.com/watch?v=bac1wWSgQMs",
      "contentText": "> Câu hỏi của bài: **khách chưa hỏi, bạn có nói tủ dùng gỗ ép chứ không phải gỗ nguyên khối không?**\n\nHọc xong bài này, bạn giải thích giá trị ảnh hưởng tới hành vi ra sao, dùng bốn nguyên tắc đạo đức và so sánh giá trị giữa các nền văn hóa mà không rập khuôn *(CLO1, CLO4, CLO6)*.\n\n## 1. Giá trị là la bàn, không phải động cơ\n\n**Giá trị** là niềm tin bền vững về điều gì đáng quý và nên làm. Tính cách mô tả bạn **thường** làm gì; giá trị nói bạn cho rằng mình **nên** làm gì. Hai thứ có thể lệch nhau. Giá trị chỉ dẫn được hành vi khi ta nhớ tới nó, có lý do để làm theo và hoàn cảnh cho phép.\n\nKhi giá trị của bạn khớp với giá trị của nơi làm việc, bạn dễ gắn bó hơn. Vì thế hãy hỏi về giá trị ngay trong buổi phỏng vấn, và hỏi bằng chuyện thật.\n\n## 2. Bốn nguyên tắc cho chuyện khó xử\n\n| Nguyên tắc | Câu hỏi | Điểm yếu |\n| :--- | :--- | :--- |\n| **Lợi ích lớn nhất** | Cách nào có lợi nhất cho nhiều người nhất? | Có thể hy sinh một nhóm nhỏ |\n| **Quyền cá nhân** | Có quyền cơ bản của ai bị xâm phạm không? | Các quyền có thể xung đột nhau |\n| **Công bằng phân phối** | Người đóng góp như nhau có được như nhau không? | Khó thống nhất cách đo đóng góp |\n| **Đạo đức quan tâm** | Ta đã giúp người ở thế yếu chưa? | Dễ thiên vị người thân quen |\n\n> [!EXAMPLE] Ví dụ 5: Chiếc tủ gỗ ép\n> **Tình huống:** khách tưởng tủ là gỗ nguyên khối và sắp ký. Quân biết sự thật. Nói ra có thể mất đơn 40 triệu đồng.\n>\n> **Rút ra:** xét theo quyền, khách có quyền biết mình mua gì; xét theo lợi ích lớn nhất, một khách bị lừa kể cho nhiều người. Hai nguyên tắc cùng chỉ một hướng: nói ra. Khi các nguyên tắc mâu thuẫn, hãy viết lý do ra giấy và hỏi người không có lợi ích trong chuyện đó.\n\n## 3. Giá trị giữa các nền văn hóa\n\nHofstede mô tả các nền văn hóa bằng vài chiều. Hay dùng nhất là **khoảng cách quyền lực** (chấp nhận chênh lệch cấp bậc tới đâu), **cá nhân và tập thể**, và **tránh né bất định** (khó chịu với điều chưa rõ tới đâu). Đây là điểm trung bình của quốc gia, không phải của người đang ngồi trước mặt bạn.\n\n> [!EXAMPLE] Ví dụ 6: Đối tác im lặng\n> **Tình huống:** Ngân gửi mẫu cho hai khách nước ngoài. Người thứ nhất viết: \"Sai kích thước, làm lại\". Người thứ hai viết: \"Mẫu rất đẹp, chúng tôi sẽ xem thêm\" rồi im. Ngân mừng với người thứ hai và buồn vì người thứ nhất.\n>\n> **Rút ra:** có thể ngược lại: người thứ nhất vẫn muốn mua, người thứ hai đang từ chối lịch sự. Khi chưa chắc, hãy hỏi câu cụ thể: \"anh muốn đổi điểm nào trước ngày 15?\".\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết ba giá trị quan trọng nhất của bạn, mỗi giá trị kèm một việc bạn đã làm trong tháng này vì nó.\n2. Áp dụng bốn nguyên tắc cho tình huống: bạn cùng nhóm nhờ ghi tên vào bài dù không làm gì.\n3. Với MARS, chẩn đoán: thợ giỏi, muốn làm tốt, có đủ gỗ, nhưng luôn làm đơn dễ trước đơn gấp.\n\n> [!NOTE] Đáp án\n> Câu 1: giá trị nào không gắn được với việc làm cụ thể thì mới là lời nói. Câu 2: ghi tên là không công bằng với người đã làm và xâm phạm quyền được đánh giá đúng của các nhóm khác; đạo đức quan tâm gợi ý hỏi xem bạn ấy đang gặp khó gì và chia lại việc. Câu 3: vướng ở hiểu vai trò, nên cần nói rõ thứ tự ưu tiên, không cần đào tạo hay thưởng thêm.\n\n> [!TIP] Phép thử trang nhất\n> Trước một quyết định khó, hãy tưởng tượng nó được đăng lên mạng kèm tên bạn. Nếu bạn muốn giải thích thêm ba đoạn, có lẽ nên chọn cách khác.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Tôn trọng người lớn tuổi là điều đẹp, nhưng khi thợ trẻ thấy thợ cả làm sai mà không dám nói, khoảng cách quyền lực biến thành hàng lỗi. Một phiếu góp ý không ghi tên có thể giải quyết được cả hai.\n\n> [!WARNING] Lỗi hay gặp\n> Nói \"người miền này thế này, người nước kia thế kia\" rồi đối xử theo nhãn. Khác biệt trong một nước thường lớn hơn khác biệt trung bình giữa hai nước.\n\n> Nguồn: bốn nguyên tắc đạo đức và các chiều văn hóa của Hofstede là kiến thức chung trong giáo trình hành vi tổ chức; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i02_fc",
      "moduleId": "obeh_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Tính cách và giá trị (6 thẻ)",
      "summary": "Khái niệm chính của Chương 2.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc02_1",
            "front": "MARS",
            "back": "Động lực, khả năng, hiểu vai trò và hoàn cảnh cùng quyết định hành vi và hiệu suất."
          },
          {
            "id": "obeh_fc02_2",
            "front": "Tận tâm",
            "back": "Ngăn nắp, có kỷ luật, theo đến cùng; nét liên hệ mạnh nhất với kết quả công việc, khoảng 0,19."
          },
          {
            "id": "obeh_fc02_3",
            "front": "Bộ ba đen tối",
            "back": "Xảo quyệt kiểu Machiavelli, ái kỷ và thái nhân cách; đi cùng hành vi phản tác dụng."
          },
          {
            "id": "obeh_fc02_4",
            "front": "Độ tin cậy",
            "back": "Đo lại trong điều kiện như cũ thì ra kết quả gần giống."
          },
          {
            "id": "obeh_fc02_5",
            "front": "Độ giá trị",
            "back": "Đo đúng điều cần đo và dự báo được điều cần dự báo."
          },
          {
            "id": "obeh_fc02_6",
            "front": "Khoảng cách quyền lực",
            "back": "Mức độ một nền văn hóa chấp nhận chênh lệch cấp bậc và quyền lực."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i02_quiz",
      "moduleId": "obeh_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Tính cách và giá trị (6 câu • 10 phút)",
      "summary": "Sáu câu về MARS, năm nét tính cách, MBTI, đạo đức và văn hóa.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Một thợ có kỹ năng, muốn làm tốt, biết rõ ưu tiên, nhưng gỗ luôn về trễ ba ngày. Theo MARS nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Sửa khâu cung ứng gỗ, vì đây là yếu tố hoàn cảnh"
              },
              {
                "id": "b",
                "text": "Cho thợ học thêm một khóa kỹ thuật"
              },
              {
                "id": "c",
                "text": "Tăng thưởng để thợ cố gắng hơn"
              },
              {
                "id": "d",
                "text": "Viết lại bản mô tả công việc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Động lực, khả năng và hiểu vai trò đều ổn; thứ đang thiếu nằm ngoài tầm kiểm soát của người thợ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "obeh_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Nét tính cách nào liên hệ mạnh nhất với kết quả công việc trong tổng hợp của Zell và Lesch?",
            "options": [
              {
                "id": "a",
                "text": "Hướng ngoại"
              },
              {
                "id": "b",
                "text": "Tận tâm"
              },
              {
                "id": "c",
                "text": "Dễ hòa hợp"
              },
              {
                "id": "d",
                "text": "Cởi mở với cái mới"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tận tâm đạt khoảng 0,19, bốn nét còn lại quanh mức 0,10 đến 0,13 về độ lớn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "obeh_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Ở nhóm bán hàng, tương quan giữa hướng ngoại và hiệu suất là 0,54; ở các nhóm khác là 0,01. Kết luận nào hợp lý?",
            "options": [
              {
                "id": "a",
                "text": "Nên ưu tiên người hướng ngoại cho mọi vị trí"
              },
              {
                "id": "b",
                "text": "Tính cách không liên quan gì tới công việc"
              },
              {
                "id": "c",
                "text": "Nét tính cách có ích hay không tùy vào yêu cầu của công việc"
              },
              {
                "id": "d",
                "text": "Mọi người bán hàng hướng nội đều làm kém"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cùng một nét mà ở nhóm này có liên hệ rõ, nhóm kia gần như không; tương quan cũng không nói điều gì chắc chắn về từng cá nhân.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "obeh_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Lý do nào vững nhất để không dùng MBTI khi tuyển người?",
            "options": [
              {
                "id": "a",
                "text": "Bài đo có quá ít người biết tới"
              },
              {
                "id": "b",
                "text": "Bài đo do Carl Jung nghĩ ra nên đã cũ"
              },
              {
                "id": "c",
                "text": "Các câu hỏi trong mỗi thang không khớp nhau"
              },
              {
                "id": "d",
                "text": "Thiếu nghiên cứu đo lại, và việc chia hai nhóm làm mất thông tin"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tổng hợp năm 2025 cho thấy câu hỏi trong từng thang khớp nhau tốt; điểm yếu là thiếu bằng chứng đo lại và việc cắt thang liên tục thành hai nhóm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "obeh_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu \"Có quyền cơ bản của ai bị xâm phạm không?\" thuộc nguyên tắc đạo đức nào?",
            "options": [
              {
                "id": "a",
                "text": "Lợi ích lớn nhất"
              },
              {
                "id": "b",
                "text": "Quyền cá nhân"
              },
              {
                "id": "c",
                "text": "Công bằng phân phối"
              },
              {
                "id": "d",
                "text": "Đạo đức quan tâm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nguyên tắc này bảo vệ những quyền mà số đông không được phép bỏ qua, chẳng hạn quyền được biết sự thật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "obeh_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Bạn coi trọng sự trung thực. Nơi thực tập khuyến khích giấu lỗi với khách. Bước đầu tiên nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Nêu một trường hợp cụ thể với người hướng dẫn, đề nghị cách nói thật mà vẫn giữ được khách"
              },
              {
                "id": "b",
                "text": "Làm theo cho quen, vì ai cũng làm vậy"
              },
              {
                "id": "c",
                "text": "Nghỉ ngay mà không nói lý do với ai"
              },
              {
                "id": "d",
                "text": "Đăng tên công ty lên mạng xã hội trước rồi mới hỏi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nói ra bằng chuyện cụ thể cho bạn biết giá trị của nơi này có thật sự khác mình không, trước khi quyết định ở hay đi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i03_self",
      "moduleId": "obeh_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Ta nhìn chính mình thế nào?",
      "summary": "Khái niệm bản thân, bốn nhu cầu quanh nó, niềm tin vào năng lực và ai đang cầm lái cuộc đời bạn.",
      "externalUrl": "https://www.youtube.com/watch?v=WOYkGWUJF4M",
      "contentText": "> Câu hỏi của bài: **vì sao Ngân vẽ rất đẹp mà vừa lên trưởng nhóm lại thấy mình kém cỏi?**\n\nHọc xong bài này, bạn mô tả khái niệm bản thân, phân biệt lòng tự trọng, niềm tin vào năng lực và tâm điểm kiểm soát, rồi dùng chúng để hiểu mình *(CLO1, CLO6)*.\n\n## 1. Khái niệm bản thân\n\n**Khái niệm bản thân** là những điều ta tin và đánh giá về chính mình. Mỗi người có nhiều cái tôi: Ngân là nhà thiết kế, là chị cả trong nhà, là người chạy bộ mỗi sáng. Ba đặc điểm của khái niệm bản thân ảnh hưởng tới sức bền tinh thần:\n\n- **Độ phức tạp:** có nhiều cái tôi thì khi một cái bị tổn thương, những cái khác vẫn đỡ được.\n- **Độ nhất quán:** các cái tôi đòi hỏi những phẩm chất gần nhau thì đỡ giằng xé.\n- **Độ rõ ràng:** biết mình là ai một cách ổn định, không đổi theo người đối diện.\n\n## 2. Ba cách tự đánh giá\n\n| Khái niệm | Câu hỏi trong đầu | Ở Ngân |\n| :--- | :--- | :--- |\n| **Lòng tự trọng** | Tôi có quý và chấp nhận mình không? | Vẫn ổn: Ngân biết mình là người tử tế |\n| **Niềm tin vào năng lực** | Tôi có làm nổi việc này không? | Cao với bản vẽ, thấp với việc phê bình đồng nghiệp |\n| **Tâm điểm kiểm soát** | Kết quả do tôi hay do may rủi và người khác? | Bên trong khi thành công, bên ngoài khi họp với Tường |\n\n> [!EXAMPLE] Ví dụ 1: Lên chức rồi thấy mình giả\n> **Tình huống:** tuần đầu làm trưởng nhóm, Ngân phải nói với một đồng nghiệp lớn tuổi rằng bản vẽ sai tỷ lệ. Ngân im lặng, tối về tự sửa đến 11 giờ đêm.\n>\n> **Rút ra:** vấn đề không nằm ở lòng tự trọng mà ở niềm tin vào năng lực với **một việc cụ thể**. Lời khuyên \"hãy tự tin lên\" không giúp được. Cần bốn nguồn: làm thử việc nhỏ và thành công, xem người giống mình làm, được người đáng tin động viên, và giữ cơ thể bình tĩnh.\n\n## 3. Ta muốn tốt đẹp, và muốn đúng là mình\n\nNgười ta có hai mong muốn đôi khi kéo ngược nhau. **Tự nâng mình**: thấy mình trên mức trung bình. **Tự xác nhận**: muốn người khác nhìn mình đúng như mình nghĩ, kể cả điểm yếu. Vì thế lời khen quá đà với người đang nghi ngờ bản thân có thể bị từ chối.\n\n> [!EXAMPLE] Ví dụ 2: Ai cũng trên trung bình\n> **Dữ liệu:** Hà hỏi 46 người bán hàng: \"Bạn bán giỏi hơn mức trung bình của nhóm không?\". 38 người trả lời có.\n>\n> **Tính:** 38 trên 46 là khoảng 83%. Nếu lấy người đứng giữa làm mốc thì chỉ 23 người có thể ở nửa trên.\n>\n> **Rút ra:** ít nhất 15 người đang đánh giá mình cao hơn thực tế. Đưa số liệu riêng cho từng người, kín đáo, sẽ tốt hơn công bố bảng xếp hạng.\n\n\n> [!TIP] Chia việc lớn thành thử thách vừa sức\n> Muốn tự tin hơn khi thuyết trình, hãy nói trước 2 người, rồi 5 người, rồi cả lớp. Mỗi lần xong, ghi lại một điều đã làm được. Niềm tin vào năng lực lớn lên từ bằng chứng.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Nhiều người Việt được dạy phải khiêm tốn, nên trong phỏng vấn hay nói \"em cũng bình thường thôi\". Hãy nêu việc đã làm và con số, vừa trung thực vừa không khoe.\n\n> [!WARNING] Lỗi hay gặp\n> Gộp ba khái niệm làm một. Người có lòng tự trọng cao vẫn có thể nghi ngờ mình trước một việc mới, và như thế là bình thường.\n\n> Nguồn: các khái niệm về bản thân và bốn nguồn niềm tin của Bandura là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i03_process",
      "moduleId": "obeh_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Ta nhìn người khác qua những bước nào?",
      "summary": "Chọn lọc, sắp xếp, diễn giải; mô hình trong đầu; và ba câu hỏi để quy nguyên nhân cho đúng.",
      "externalUrl": "https://www.youtube.com/watch?v=se_cPGADeIE",
      "contentText": "> Câu hỏi của bài: **một người đi trễ ba hôm liền: người đó lười, hay có chuyện gì?**\n\nHọc xong bài này, bạn mô tả ba bước của quá trình nhận thức và dùng quy tắc ba câu hỏi để quy nguyên nhân cho hành vi của người khác *(CLO1, CLO4)*.\n\n## 1. Chọn lọc, sắp xếp, diễn giải\n\n1. **Chọn lọc:** giác quan nhận quá nhiều thứ, bộ não chỉ giữ một phần: cái to, cái lạ, cái ta đang mong hoặc đang sợ.\n2. **Sắp xếp:** ta gom người và việc vào nhóm có sẵn, và lấp chỗ trống bằng suy đoán.\n3. **Diễn giải:** ta gán ý nghĩa: \"im lặng tức là không đồng ý\".\n\nBa bước này chạy trong chớp mắt và dựa vào **mô hình trong đầu**, tức bức tranh có sẵn về cách thế giới vận hành. Mô hình ấy giúp ta nhanh, nhưng cũng làm ta không thấy điều nằm ngoài nó. **Thiên kiến xác nhận** là thói quen chỉ nhặt những gì khớp với điều đã tin.\n\n> [!EXAMPLE] Ví dụ 3: Cùng một xưởng, ba bức tranh\n> **Tình huống:** Tường, Bảo và Hà cùng đi qua xưởng lúc 10 giờ. Tường thấy hai người đang nói chuyện. Bảo thấy đống phôi gỗ xếp sai lối. Hà thấy một thợ trẻ đeo găng rách.\n>\n> **Rút ra:** không ai nói dối. Mỗi người chọn lọc theo việc mình lo. Vì thế quan sát nên có hai người khác vai trò và ghi điều nhìn thấy trước khi ghi điều suy ra.\n\n## 2. Quy nguyên nhân: ba câu hỏi\n\nKhi giải thích hành vi, ta quyết định nó do **bên trong** (tính cách, nỗ lực) hay **bên ngoài** (hoàn cảnh). Hãy hỏi đủ ba câu trước:\n\n| Câu hỏi | Nghiêng về bên trong | Nghiêng về bên ngoài |\n| :--- | :--- | :--- |\n| **Nhất quán: trước đây có hay thế không?** | Có, thường xuyên | Không, lần đầu |\n| **Khác biệt: việc khác có thế không?** | Có, việc gì cũng thế | Không, chỉ việc này |\n| **Đồng thuận: người khác có thế không?** | Không, chỉ người này | Có, nhiều người bị |\n\n> [!EXAMPLE] Ví dụ 4: Ba buổi trễ của một người giao hàng\n> **Dữ liệu:** người này đi trễ 3 lần trong tuần, năm trước không trễ lần nào. Các việc khác đều đúng giờ. Trong 30 người giao lắp, 11 người khác cũng trễ tuần đó.\n>\n> **Tính:** 11 trên 29 người còn lại, tức 38%, cũng trễ.\n>\n> **Rút ra:** nhất quán thấp, khác biệt cao, đồng thuận cao: nguyên nhân ở bên ngoài. Hà hỏi ra thì cây cầu trên đường vào kho đang sửa. Lời khiển trách được thay bằng giờ xuất phát mới.\n\n\n## 3. Hai lỗi khi quy nguyên nhân\n\n- **Lỗi quy gán cơ bản:** với người khác, ta phóng đại tính cách và xem nhẹ hoàn cảnh.\n- **Thiên kiến tự bênh:** thành công là nhờ mình, thất bại là do hoàn cảnh.\n\n> [!TIP] Nói bằng điều nhìn thấy\n> Thay \"em vô trách nhiệm\" bằng \"tuần này em đến sau 8 giờ ba lần; có chuyện gì vậy?\". Câu thứ hai cho người kia cơ hội kể về hoàn cảnh.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Kẹt xe, ngập nước mùa mưa, trường con nghỉ đột xuất là những nguyên nhân bên ngoài rất thật ở các thành phố lớn. Hỏi câu \"người khác có bị không?\" mất năm phút và tránh được nhiều lần oan.\n\n> [!WARNING] Lỗi hay gặp\n> Dừng ở câu hỏi đầu tiên. \"Hay trễ\" chỉ cho biết tính nhất quán; thiếu hai câu còn lại thì vẫn chưa kết luận được.\n\n> Nguồn: quy tắc ba câu hỏi dựa trên mô hình quy gán của Kelley, kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i03_fix",
      "moduleId": "obeh_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Những cái bẫy khi đánh giá người và cách gỡ",
      "summary": "Rập khuôn, hào quang, ấn tượng đầu, việc gần nhất, lời tiên tri tự ứng nghiệm; và cửa sổ Johari.",
      "externalUrl": "https://www.youtube.com/watch?v=VsAKRBYRp4o",
      "contentText": "> Câu hỏi của bài: **sếp tin bạn giỏi thì bạn có giỏi lên thật không?**\n\nHọc xong bài này, bạn nhận ra năm cái bẫy trong đánh giá người và dùng ba cách để nhìn người công bằng hơn *(CLO1, CLO4, CLO6)*.\n\n## 1. Năm cái bẫy\n\n| Cái bẫy | Nó hoạt động thế nào | Ở Mộc Lan |\n| :--- | :--- | :--- |\n| **Rập khuôn** | Gán đặc điểm của nhóm cho một người | \"Nữ không đứng được máy cưa\" |\n| **Hiệu ứng hào quang** | Một điểm nổi bật che các điểm khác | Đi sớm nên được chấm tốt cả chất lượng |\n| **Ấn tượng đầu** | Điều biết đầu tiên bám rất lâu | Ngày đầu làm hỏng một tấm ván, bị nhớ cả năm |\n| **Hiệu ứng gần nhất** | Việc mới xảy ra lấn át cả kỳ | Tháng cuối quý tốt nên được xếp loại tốt |\n| **Tưởng ai cũng như mình** | Nghĩ người khác tin và muốn giống ta | Tường thích tăng ca nên nghĩ thợ cũng thích |\n\n> [!EXAMPLE] Ví dụ 5: Điểm 4,5 cho người có 9 lỗi\n> **Dữ liệu:** Bảo chấm một thợ luôn đến sớm 4,5 trên 5 ở cả năm tiêu chí, gồm chất lượng. Sổ kiểm hàng ghi thợ này có 9 lỗi trong quý, trung bình xưởng là 4.\n>\n> **Tính:** 9 gấp 2,25 lần mức trung bình.\n>\n> **Rút ra:** năm điểm giống hệt nhau là dấu hiệu của hào quang. Cách sửa: chấm từng tiêu chí cho tất cả mọi người rồi mới sang tiêu chí sau, và mở sổ số liệu trước khi chấm.\n\n\n## 2. Lời tiên tri tự ứng nghiệm\n\nBốn bước: người quản lý hình thành kỳ vọng; đối xử khác đi, chẳng hạn giao việc khó và góp ý nhiều hơn; người kia học được nhiều hơn và tự tin hơn; kết quả khớp với kỳ vọng ban đầu. Vòng này chạy theo cả hai chiều, tốt lẫn xấu.\n\n> [!EXAMPLE] Ví dụ 6: Hai thợ học việc\n> **Tình huống:** hai người vào cùng ngày, tay nghề như nhau. Bảo nghe kể người thứ nhất \"sáng dạ\" nên cho đứng cạnh thợ cả. Người thứ hai được giao quét xưởng. Sau sáu tháng, người thứ nhất giỏi hơn hẳn, và Bảo nói: \"Tôi nhìn người không sai\".\n>\n> **Rút ra:** cơ hội học đã tạo ra khác biệt, không phải con mắt nhìn người. Hãy kiểm tra: ai đang được giao việc khó, ai không, và vì sao?\n\n## 3. Ba cách nhìn người công bằng hơn\n\n1. **Biết mình có thiên kiến**, rồi thay đổi quy trình: tiêu chí viết trước, hồ sơ che tên, hai người cùng chấm. Chỉ biết thôi thì chưa đủ.\n2. **Mở rộng cửa sổ Johari:** chia sẻ điều người khác chưa biết về mình và xin nghe điều mình chưa tự thấy.\n3. **Làm việc chung có ý nghĩa:** cùng mục tiêu, ngang hàng, phải dựa vào nhau. Ăn tiệc chung một buổi không thay thế được.\n\n| Cửa sổ Johari | Mình biết | Mình không biết |\n| :--- | :--- | :--- |\n| **Người khác biết** | Ô mở | Ô mù |\n| **Người khác không biết** | Ô ẩn | Ô chưa ai biết |\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một thợ hay cãi khi họp với Bảo, nhưng với người khác thì không; những thợ khác họp với Bảo cũng hay cãi. Nguyên nhân nghiêng về đâu?\n2. Hỏi hai người bạn tin: \"Có điều gì mình hay làm mà mình không nhận ra?\". Ghi lại và chọn một điều để thử đổi trong hai tuần.\n3. Viết lại câu \"Quân thiếu trách nhiệm\" thành một câu mô tả điều nhìn thấy.\n\n> [!NOTE] Đáp án\n> Câu 1: khác biệt cao và đồng thuận cao, nên nguyên nhân nghiêng về bên ngoài, có thể ở cách Bảo điều hành cuộc họp. Câu 2: bạn đang thu nhỏ ô mù. Câu 3: ví dụ \"Trong tháng này Quân hẹn ngày giao với 6 khách mà chưa hỏi xưởng\".\n\n> [!TIP] Ghi sổ ngay khi việc xảy ra\n> Mỗi tuần ghi hai dòng về mỗi người bạn phải đánh giá: một việc tốt, một việc cần sửa. Cuối kỳ mở sổ ra, ấn tượng đầu và hiệu ứng gần nhất sẽ bớt chi phối bạn.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Tin tuyển dụng ghi \"nam, dưới 30 tuổi, ngoại hình khá\" cho việc không cần điều đó là rập khuôn viết thành chữ, và có thể vướng quy định cấm phân biệt đối xử trong lao động.\n\n> [!WARNING] Lỗi hay gặp\n> Tổ chức một buổi học về thiên kiến rồi coi như xong. Nếu quy trình tuyển và chấm điểm vẫn như cũ, kết quả cũng sẽ như cũ.\n\n> Nguồn: các thiên kiến nhận thức, cửa sổ Johari của Luft và Ingham là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i03_fc",
      "moduleId": "obeh_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Nhận thức về mình và người khác (6 thẻ)",
      "summary": "Khái niệm chính của Chương 3.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc03_1",
            "front": "Niềm tin vào năng lực",
            "back": "Tin rằng mình làm được một việc cụ thể; khác với lòng tự trọng nói chung."
          },
          {
            "id": "obeh_fc03_2",
            "front": "Tâm điểm kiểm soát",
            "back": "Niềm tin kết quả do mình (bên trong) hay do hoàn cảnh (bên ngoài) quyết định."
          },
          {
            "id": "obeh_fc03_3",
            "front": "Lỗi quy gán cơ bản",
            "back": "Giải thích hành vi của người khác bằng tính cách và xem nhẹ hoàn cảnh."
          },
          {
            "id": "obeh_fc03_4",
            "front": "Hiệu ứng hào quang",
            "back": "Một ấn tượng nổi bật lan sang mọi đánh giá khác."
          },
          {
            "id": "obeh_fc03_5",
            "front": "Lời tiên tri tự ứng nghiệm",
            "back": "Kỳ vọng làm ta đối xử khác đi, và người kia trở thành đúng như kỳ vọng."
          },
          {
            "id": "obeh_fc03_6",
            "front": "Ô mù trong cửa sổ Johari",
            "back": "Điều người khác thấy ở ta mà ta không tự thấy; thu nhỏ bằng cách xin góp ý."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i03_quiz",
      "moduleId": "obeh_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Nhận thức về mình và người khác (6 câu • 10 phút)",
      "summary": "Sáu câu về khái niệm bản thân, quy gán và các thiên kiến.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Một nhà thiết kế quý trọng bản thân nhưng tin mình không thể chủ trì cuộc họp. Người này thiếu điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Lòng tự trọng nói chung"
              },
              {
                "id": "b",
                "text": "Độ rõ ràng của khái niệm bản thân"
              },
              {
                "id": "c",
                "text": "Niềm tin vào năng lực với việc chủ trì họp"
              },
              {
                "id": "d",
                "text": "Nét tính cách tận tâm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Niềm tin vào năng lực gắn với từng việc cụ thể, nên một người có thể tự trọng cao mà vẫn thiếu nó ở một việc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "obeh_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Một nhân viên trễ hạn lần đầu tiên, chỉ ở dự án này, và 5 trên 8 người trong dự án cũng trễ. Nguyên nhân nên nghiêng về đâu?",
            "options": [
              {
                "id": "a",
                "text": "Hoàn cảnh của dự án"
              },
              {
                "id": "b",
                "text": "Tính cách của nhân viên ấy"
              },
              {
                "id": "c",
                "text": "Nỗ lực của nhân viên ấy"
              },
              {
                "id": "d",
                "text": "Trí thông minh của nhân viên ấy"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhất quán thấp, khác biệt cao, đồng thuận cao cùng chỉ ra nguyên nhân bên ngoài.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "obeh_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Ba bước của quá trình nhận thức theo đúng thứ tự là gì?",
            "options": [
              {
                "id": "a",
                "text": "Diễn giải, chọn lọc, sắp xếp"
              },
              {
                "id": "b",
                "text": "Chọn lọc, sắp xếp, diễn giải"
              },
              {
                "id": "c",
                "text": "Sắp xếp, diễn giải, chọn lọc"
              },
              {
                "id": "d",
                "text": "Quan sát, ghi nhớ, quên"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bộ não lọc bớt tín hiệu, gom vào nhóm quen thuộc, rồi mới gán ý nghĩa.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "obeh_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Quản lý chỉ nhớ tháng cuối khi đánh giá cả năm. Đây là cái bẫy nào?",
            "options": [
              {
                "id": "a",
                "text": "Ấn tượng đầu"
              },
              {
                "id": "b",
                "text": "Hiệu ứng hào quang"
              },
              {
                "id": "c",
                "text": "Rập khuôn"
              },
              {
                "id": "d",
                "text": "Hiệu ứng gần nhất"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thông tin mới nhất chiếm quá nhiều trọng lượng; ghi sổ hằng tuần là cách sửa đơn giản.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "obeh_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghi điểm đánh giá trong nhóm bị hào quang chi phối. Cách sửa quy trình nào nhắm đúng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chấm hết mọi tiêu chí của từng người trong một lượt"
              },
              {
                "id": "b",
                "text": "Chỉ dùng một điểm chung cho mỗi người"
              },
              {
                "id": "c",
                "text": "Để mỗi người tự chấm và lấy điểm đó"
              },
              {
                "id": "d",
                "text": "Chấm xong một tiêu chí cho mọi người rồi mới sang tiêu chí tiếp theo"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chấm theo tiêu chí buộc ta so từng mặt riêng, nên một ưu điểm khó lan sang các mặt khác.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "obeh_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Xin bạn bè góp ý về thói quen mình không nhận ra sẽ thu nhỏ ô nào của cửa sổ Johari?",
            "options": [
              {
                "id": "a",
                "text": "Ô mở"
              },
              {
                "id": "b",
                "text": "Ô ẩn"
              },
              {
                "id": "c",
                "text": "Ô mù"
              },
              {
                "id": "d",
                "text": "Không ô nào"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ô mù chứa điều người khác biết mà mình không biết; góp ý chuyển chúng sang ô mở.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i04_emotion",
      "moduleId": "obeh_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Cảm xúc ở nơi làm việc",
      "summary": "Cảm xúc khác thái độ ra sao, cái giá của nụ cười gượng và bốn khả năng của trí tuệ cảm xúc.",
      "externalUrl": "https://www.youtube.com/watch?v=rFWF3ew2Q04",
      "contentText": "> Câu hỏi của bài: **cười với khách khó tính cả ngày, tối về kiệt sức; mệt vì đâu?**\n\nHọc xong bài này, bạn phân biệt cảm xúc với thái độ, so sánh hai cách kiểm soát cảm xúc và áp dụng bốn khả năng của trí tuệ cảm xúc *(CLO1, CLO5)*.\n\n## 1. Cảm xúc và thái độ\n\n**Cảm xúc** là phản ứng ngắn của cả cơ thể lẫn tâm trí trước một sự việc: tim đập nhanh, mặt nóng, muốn bỏ đi. **Thái độ** bền hơn, gồm ba phần: niềm tin về một đối tượng, cảm giác tốt hay xấu với nó, và ý định hành động. Cảm xúc lặp lại mỗi ngày sẽ bồi đắp thành thái độ.\n\n> [!EXAMPLE] Ví dụ 1: Từ một cái cau mày tới ý định nghỉ việc\n> **Tình huống:** mỗi lần thợ hỏi bản vẽ, một nhân viên thiết kế thở dài. Người thợ thấy ngượng, rồi thấy bực. Sau hai tháng, người ấy nói: \"Khối văn phòng coi thường xưởng\", và thôi không hỏi nữa.\n>\n> **Rút ra:** một thái độ xấu và nhiều đơn sai kích thước đã bắt đầu từ những tiếng thở dài. Muốn đổi thái độ, hãy đổi những sự việc nhỏ hằng ngày gây ra cảm xúc.\n\n## 2. Lao động cảm xúc\n\nNhiều công việc đòi ta thể hiện cảm xúc đúng quy định. Có hai cách. **Diễn bề mặt**: đeo nụ cười bên ngoài trong khi bên trong khó chịu. **Diễn chiều sâu**: thay đổi cách nhìn để cảm xúc thật thay đổi theo, ví dụ nghĩ \"khách gắt vì sợ mất tiền\".\n\n| Điều được đo | Diễn bề mặt | Diễn chiều sâu |\n| :--- | :--- | :--- |\n| **Sức khỏe tinh thần** | Liên hệ rõ với kiệt sức, tới 0,48 | Liên hệ yếu |\n| **Khách hàng hài lòng** | Không giúp hoặc hại nhẹ | Có lợi, tới 0,37 |\n\nHai con số lấy từ tổng hợp 95 nghiên cứu của Hulsheger và Schewe (2011). Chúng cho thấy \"cứ cười đi\" là chỉ dẫn vừa hại nhân viên vừa ít có lợi cho khách.\n\n> [!EXAMPLE] Ví dụ 2: Cuộc gọi thứ mười trong ngày\n> **Tình huống:** khách thứ mười gọi mắng vì tủ trễ. Quân đang muốn mắng lại.\n>\n> **Rút ra:** diễn bề mặt là nói giọng ngọt mà siết chặt điện thoại. Diễn chiều sâu là hình dung mình đang chuyển nhà mà chưa có chỗ treo quần áo, rồi trả lời từ chỗ đó. Còn cách thứ ba thuộc về công ty: cho nghỉ năm phút sau mỗi cuộc gọi căng và giảm số đơn trễ.\n\n## 3. Trí tuệ cảm xúc: bốn khả năng\n\nBốn khả năng xếp từ dễ tới khó: nhận ra cảm xúc của **mình**, quản lý cảm xúc của **mình**, nhận ra cảm xúc của **người khác**, và tác động tới cảm xúc của **người khác**. Khả năng sau cần khả năng trước.\n\n> [!TIP] Gọi tên trong sáu giây\n> Khi nóng lên, thầm gọi tên cảm xúc: \"mình đang bực vì bị ngắt lời\". Gọi được tên tạo ra một khoảng nghỉ nhỏ để chọn cách trả lời.\n\n> [!NOTE] Góc nhìn Việt Nam\n> \"Khách hàng là thượng đế\" thường được hiểu là nhân viên phải chịu mọi thứ. Công ty tốt đặt giới hạn: khách lăng mạ thì nhân viên được phép dừng cuộc gọi và chuyển cho quản lý.\n\n> [!WARNING] Lỗi hay gặp\n> Hiểu trí tuệ cảm xúc là luôn vui vẻ. Người có trí tuệ cảm xúc vẫn biết giận, chỉ là giận đúng chuyện, đúng người và đúng lúc.\n\n> Nguồn: tóm tắt nghiên cứu Hulsheger & Schewe (2011), On the Costs and Benefits of Emotional Labor, Journal of Occupational Health Psychology, đọc qua Consensus; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i04_satisfy",
      "moduleId": "obeh_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Hài lòng và cam kết",
      "summary": "Bốn phản ứng khi bất mãn, ba loại cam kết, và vì sao người ở lại chưa chắc là người gắn bó.",
      "externalUrl": "https://www.youtube.com/watch?v=gsNCYs3xVtI",
      "contentText": "> Câu hỏi của bài: **nhân viên không nghỉ việc có phải là nhân viên trung thành?**\n\nHọc xong bài này, bạn dự đoán bốn phản ứng khi nhân viên bất mãn, phân biệt ba loại cam kết và đọc bảng cam kết với nghỉ việc *(CLO1, CLO4)*.\n\n## 1. Khi bất mãn, người ta làm gì?\n\n| Phản ứng | Biểu hiện | Hay gặp khi |\n| :--- | :--- | :--- |\n| **Rời đi** | Tìm việc khác, xin chuyển bộ phận | Có nhiều lựa chọn bên ngoài |\n| **Lên tiếng** | Góp ý, đề xuất, khiếu nại | Tin rằng nói ra sẽ có người nghe |\n| **Kiên nhẫn chờ** | Im lặng hy vọng chuyện sẽ khá hơn | Gắn bó lâu, tin lãnh đạo |\n| **Buông xuôi** | Làm chậm, hay nghỉ, kệ lỗi | Không đi được mà nói cũng vô ích |\n\nCột cuối cho thấy điều quản lý có thể làm: nếu biến việc lên tiếng thành có ích, bạn chuyển người khỏi \"rời đi\" và \"buông xuôi\".\n\n> [!EXAMPLE] Ví dụ 3: Hòm thư góp ý trống rỗng\n> **Tình huống:** hòm thư ở xưởng nhận 14 góp ý trong tháng đầu, 3 góp ý tháng thứ hai và không có gì từ tháng thứ ba. Tường kết luận mọi người đã hài lòng.\n>\n> **Rút ra:** không ai trả lời 14 góp ý đầu tiên, nên mọi người học được rằng nói vô ích. Hà trả lời từng góp ý trên bảng tin trong 7 ngày, kể cả câu \"chưa làm được, vì…\". Tháng sau hòm thư có lại 11 góp ý.\n\n## 2. Ba loại cam kết\n\n- **Cam kết tình cảm:** ở lại vì **muốn**; thấy mình thuộc về nơi này.\n- **Cam kết tính toán:** ở lại vì **cần**; đi thì mất tiền thưởng, mất thâm niên.\n- **Cam kết nghĩa vụ:** ở lại vì thấy **phải** ở; công ty đã giúp lúc khó.\n\nTổng hợp của Meyer và cộng sự (2002): cả ba loại đều làm giảm ý định nghỉ, nhưng chỉ cam kết tình cảm liên hệ tốt nhất với hiệu suất, chuyên cần và việc giúp đỡ đồng nghiệp. Cam kết tính toán thì không liên quan, hoặc liên quan ngược chiều.\n\n> [!EXAMPLE] Ví dụ 4: Cam kết tình cảm và người nghỉ việc\n> **Dữ liệu:** chia 240 người theo điểm cam kết tình cảm: dưới 2,5 có 30 người, 12 người nghỉ trong năm; từ 2,5 tới dưới 3,5 có 132 người, 32 người nghỉ; từ 3,5 trở lên có 78 người, 3 người nghỉ.\n>\n> **Tính:** 12/30 = 40%; 32/132 = 24%; 3/78 = 4%.\n>\n> **Rút ra:** nhóm thấp nghỉ gấp mười lần nhóm cao, nhưng nhóm giữa mới là nơi có nhiều người đi nhất. Chỉ chăm 30 người \"có nguy cơ\" thì bỏ sót 32 người.\n\n\n> [!TIP] Phỏng vấn người ở lại\n> Đừng đợi tới buổi phỏng vấn nghỉ việc. Mỗi quý hỏi năm người: \"Điều gì giữ bạn ở lại?\" và \"Tháng qua có lần nào bạn nghĩ tới chuyện nghỉ không?\".\n\n> [!NOTE] Góc nhìn Việt Nam\n> Giữ thưởng Tết tới tháng Ba để không ai nghỉ là mua cam kết tính toán. Người ta ở lại tới ngày nhận tiền, rồi đi cùng một lúc.\n\n> [!WARNING] Lỗi hay gặp\n> Nghĩ rằng tăng hài lòng thì hiệu suất tự tăng. Trong tệp của Mộc Lan, tương quan giữa hai thứ chỉ là 0,18. Hài lòng giúp giữ người rõ hơn là giúp làm nhanh.\n\n> Nguồn: tóm tắt nghiên cứu Meyer, Stanley, Herscovitch & Topolnytsky (2002), Affective, Continuance, and Normative Commitment, Journal of Vocational Behavior, đọc qua Consensus; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i04_stress",
      "moduleId": "obeh_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Căng thẳng: yêu cầu, nguồn lực và quyền tự chủ",
      "summary": "Căng thẳng tốt và xấu, mô hình yêu cầu và nguồn lực, và một phép so sánh cho thấy tự chủ đỡ đần khối lượng việc.",
      "externalUrl": "https://www.youtube.com/watch?v=6FeMVrtSYwg",
      "contentText": "> Câu hỏi của bài: **hai người cùng bận như nhau, sao một người kiệt sức còn người kia thì không?**\n\nHọc xong bài này, bạn giải thích ba giai đoạn của căng thẳng, dùng mô hình yêu cầu và nguồn lực để phân tích dữ liệu và chọn cách xử lý tận gốc *(CLO1, CLO5, CLO6)*.\n\n## 1. Căng thẳng là gì?\n\n**Căng thẳng** là phản ứng thích nghi khi ta thấy một tình huống đe dọa hoặc quá sức. Cơ thể đi qua ba giai đoạn: **báo động**, **chống đỡ**, **kiệt sức**. Một chút căng thẳng trước buổi thuyết trình giúp ta tập trung. Vấn đề nằm ở việc kéo dài mà không có lúc hồi phục.\n\n## 2. Yêu cầu và nguồn lực\n\n**Yêu cầu** là những gì tiêu hao sức: khối lượng việc, hạn gấp, khách giận, vai trò mập mờ. **Nguồn lực** là những gì nạp lại sức hoặc giúp làm được việc: quyền tự chủ, đồng nghiệp hỗ trợ, phản hồi rõ, công cụ tốt. Kiệt sức hay đến khi yêu cầu cao **và** nguồn lực thấp.\n\n> [!EXAMPLE] Ví dụ 5: Tự chủ đỡ được bao nhiêu?\n> **Dữ liệu:** chia 240 người theo khối lượng việc (cao là từ 3,5) và tự chủ (cao là từ 3). Bảng dưới là điểm căng thẳng trung bình.\n>\n> **Rút ra:** việc nhiều mà tự chủ cao thì căng thẳng 2,98, gần như bằng nhóm việc ít mà không có quyền gì, 2,97. Trao quyền có tác dụng ngang với giảm việc.\n\n| Khối lượng việc | Tự chủ thấp | Tự chủ cao |\n| :--- | :---: | :---: |\n| **Thấp** | 2,97 (58 người) | 2,34 (62 người) |\n| **Cao** | 4,07 (78 người) | 2,98 (42 người) |\n\n> [!EXAMPLE] Ví dụ 6: Căng thẳng tính bằng ngày nghỉ\n> **Dữ liệu:** nhóm việc nhiều, tự chủ thấp nghỉ trung bình 2,69 ngày trong nửa năm; nhóm việc nhiều, tự chủ cao nghỉ 2,02 ngày.\n>\n> **Tính:** (2,69 − 2,02) × 78 người là khoảng 52 ngày công mỗi nửa năm.\n>\n> **Rút ra:** đó là mức có thể thu lại **nếu** sự khác nhau thật sự do tự chủ. Khảo sát một lần chưa chứng minh được, nên Hà đề nghị thử ở một tổ trước.\n\n\n## 3. Xử lý tận gốc trước, chữa ngọn sau\n\nTheo thứ tự ưu tiên: **bỏ nguồn gây căng thẳng** (chia lại việc, làm rõ vai trò), **tạm rời khỏi nó** (nghỉ giữa ca, ngày nghỉ thật sự), **đổi cách nhìn**, **rèn sức khỏe**, **tìm người hỗ trợ**. Công ty chỉ mời giáo viên yoga mà giữ nguyên lịch tăng ca là đang chữa ngọn.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Liệt kê ba yêu cầu và ba nguồn lực trong việc học của bạn học kỳ này. Nguồn lực nào bạn có thể tự tăng?\n2. Tính lại: nếu nhóm 78 người giảm nghỉ từ 2,69 còn 2,40 ngày, thu lại bao nhiêu ngày công?\n3. Một nhân viên nói ổn nhưng hay cáu và bỏ bữa. Bạn nói câu đầu tiên thế nào?\n\n\n> [!NOTE] Đáp án\n> Câu 1: tự chủ hay tăng được bằng cách tự chọn thứ tự làm bài; hỗ trợ tăng được bằng nhóm học. Câu 2: 0,29 × 78 là khoảng 22,6 ngày công. Câu 3: nêu điều bạn thấy và mở cửa, ví dụ \"mấy hôm nay mình thấy bạn bỏ bữa trưa, bạn có muốn nói chuyện không?\", rồi nghe; nếu nghiêm trọng, giúp bạn ấy gặp người có chuyên môn.\n\n> [!TIP] Kết thúc ngày bằng ba dòng\n> Trước khi rời chỗ làm, viết: việc đã xong, việc đầu tiên ngày mai, điều đang lo. Đầu óc dễ nghỉ hơn khi biết mọi thứ đã nằm trên giấy.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Ở nhiều nơi, về đúng giờ bị xem là thiếu nhiệt tình. Khi trưởng nhóm tự về đúng giờ hai ngày mỗi tuần, cả nhóm mới dám làm theo.\n\n> [!WARNING] Lỗi hay gặp\n> Xem kiệt sức là yếu đuối. Khi 78 người ở cùng một góc của bảng có điểm 4,07, nguyên nhân nằm ở cách tổ chức công việc.\n\n> Nguồn: ba giai đoạn của Selye và mô hình yêu cầu, nguồn lực là kiến thức chung trong giáo trình; số liệu của Mộc Lan là dữ liệu mô phỏng, tính trực tiếp từ tệp.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i04_fc",
      "moduleId": "obeh_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Cảm xúc, thái độ và căng thẳng (6 thẻ)",
      "summary": "Khái niệm chính của Chương 4.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc04_1",
            "front": "Diễn bề mặt",
            "back": "Thể hiện cảm xúc bên ngoài trái với cảm giác bên trong; gắn với kiệt sức."
          },
          {
            "id": "obeh_fc04_2",
            "front": "Diễn chiều sâu",
            "back": "Đổi cách nhìn sự việc để cảm xúc thật thay đổi theo."
          },
          {
            "id": "obeh_fc04_3",
            "front": "Lên tiếng",
            "back": "Phản ứng tích cực khi bất mãn: góp ý, đề xuất thay đổi."
          },
          {
            "id": "obeh_fc04_4",
            "front": "Cam kết tình cảm",
            "back": "Ở lại vì muốn và thấy mình thuộc về; liên hệ tốt nhất với hiệu suất."
          },
          {
            "id": "obeh_fc04_5",
            "front": "Cam kết tính toán",
            "back": "Ở lại vì chi phí rời đi quá cao."
          },
          {
            "id": "obeh_fc04_6",
            "front": "Mô hình yêu cầu và nguồn lực",
            "back": "Kiệt sức hay đến khi yêu cầu cao mà nguồn lực, như quyền tự chủ, lại thấp."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i04_quiz",
      "moduleId": "obeh_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Cảm xúc, thái độ và căng thẳng (6 câu • 10 phút)",
      "summary": "Sáu câu về lao động cảm xúc, bất mãn, cam kết và căng thẳng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên tưởng tượng nỗi lo của khách để thật sự thấy cảm thông. Đây là gì?",
            "options": [
              {
                "id": "a",
                "text": "Diễn chiều sâu"
              },
              {
                "id": "b",
                "text": "Diễn bề mặt"
              },
              {
                "id": "c",
                "text": "Buông xuôi"
              },
              {
                "id": "d",
                "text": "Cam kết tính toán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cảm xúc thật đã đổi nhờ đổi cách nhìn, nên đây là diễn chiều sâu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "obeh_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Ở lại công ty vì sợ mất tiền thưởng thâm niên là loại cam kết nào?",
            "options": [
              {
                "id": "a",
                "text": "Cam kết tình cảm"
              },
              {
                "id": "b",
                "text": "Cam kết tính toán"
              },
              {
                "id": "c",
                "text": "Cam kết nghĩa vụ"
              },
              {
                "id": "d",
                "text": "Không phải cam kết"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lý do ở lại là chi phí của việc rời đi, nên đây là cam kết tính toán.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "obeh_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm A có 20 người, 8 người nghỉ. Nhóm B có 100 người, 20 người nghỉ. Nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Nhóm B có tỷ lệ nghỉ cao hơn nhóm A"
              },
              {
                "id": "b",
                "text": "Hai nhóm có tỷ lệ nghỉ bằng nhau"
              },
              {
                "id": "c",
                "text": "Tỷ lệ nghỉ ở nhóm A cao gấp đôi, nhưng nhóm B mất nhiều người hơn"
              },
              {
                "id": "d",
                "text": "Nhóm A mất nhiều người hơn nhóm B"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "8/20 = 40% và 20/100 = 20%; về số người thì 20 lớn hơn 8. Cần nhìn cả hai con số.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "obeh_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Theo dữ liệu Mộc Lan, tổ có việc nhiều và tự chủ thấp căng thẳng nhất. Công ty chưa thể giảm đơn hàng. Bước nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Yêu cầu mọi người suy nghĩ tích cực hơn"
              },
              {
                "id": "b",
                "text": "Tăng giám sát để việc trôi chảy hơn"
              },
              {
                "id": "c",
                "text": "Chuyển hết người căng thẳng sang bộ phận khác"
              },
              {
                "id": "d",
                "text": "Cho tổ tự xếp thứ tự đơn trong ngày, thử tám tuần rồi đo lại"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tăng nguồn lực, ở đây là quyền tự chủ, giúp chịu được yêu cầu cao; thử và đo giúp biết có đúng là nguyên nhân không.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "obeh_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Tương quan giữa hài lòng và hiệu suất trong tệp là 0,18. Cách nói nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Hài lòng quyết định 18% số người làm giỏi"
              },
              {
                "id": "b",
                "text": "Có liên hệ cùng chiều nhưng yếu"
              },
              {
                "id": "c",
                "text": "Người hài lòng luôn làm giỏi hơn"
              },
              {
                "id": "d",
                "text": "Hai thứ không liên quan gì"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "0,18 là dương và nhỏ; nó không phải tỷ lệ phần trăm người và cũng không nói gì chắc chắn về từng người.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "obeh_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Bạn thấy mình hay cáu trước kỳ thi. Theo trí tuệ cảm xúc, khả năng nào cần luyện trước tiên?",
            "options": [
              {
                "id": "a",
                "text": "Nhận ra và gọi tên cảm xúc của chính mình"
              },
              {
                "id": "b",
                "text": "Làm người khác bình tĩnh lại"
              },
              {
                "id": "c",
                "text": "Đoán cảm xúc của bạn cùng lớp"
              },
              {
                "id": "d",
                "text": "Giấu cảm xúc để không ai biết"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bốn khả năng xếp theo thứ tự; nhận ra cảm xúc của mình là nền cho ba khả năng còn lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i05_drives",
      "moduleId": "obeh_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Bốn động lực bẩm sinh và phép nhân kỳ vọng",
      "summary": "Bốn thứ ai cũng tìm kiếm, vì sao thưởng tiền chỉ chạm một trong bốn, và phép nhân giải thích tại sao thưởng cao vẫn không ai cố.",
      "externalUrl": "https://www.youtube.com/watch?v=F_5VlJsZpk8",
      "contentText": "> Câu hỏi của bài: **thưởng gấp đôi mà thợ vẫn không nhanh hơn, vì sao?**\n\nHọc xong bài này, bạn kiểm tra một chính sách bằng bốn động lực và dùng phép nhân kỳ vọng để tìm mắt xích yếu nhất *(CLO1, CLO4)*.\n\n## 1. Động lực gồm ba phần\n\n**Động lực** là lực bên trong quyết định **hướng** (làm việc gì), **cường độ** (gắng sức tới đâu) và **độ bền** (theo bao lâu). Người thợ chăm chỉ với đơn dễ mà né đơn khó không thiếu cường độ; cái lệch là hướng.\n\nThuyết **bốn động lực** cho rằng con người sinh ra đã có bốn nguồn thúc đẩy độc lập với nhau:\n\n| Động lực | Ta tìm kiếm | Cách công ty đáp ứng |\n| :--- | :--- | :--- |\n| **Đạt được** | Tiền, vị thế, thành tích | Lương thưởng gắn với kết quả, công nhận |\n| **Gắn bó** | Bạn bè, sự thuộc về | Tổ nhóm ổn định, bữa trưa chung |\n| **Hiểu biết** | Học hỏi, thấy ý nghĩa | Việc đa dạng, biết sản phẩm đi về đâu |\n| **Tự vệ** | An toàn, công bằng | Quy trình minh bạch, tiêu chí rõ |\n\nĐộng lực tự vệ khác ba cái kia: nó chỉ bật lên khi thấy bị đe dọa. Một chính sách mập mờ đánh thức nó và làm mọi người cố thủ.\n\n> [!EXAMPLE] Ví dụ 1: Bảng thưởng cá nhân của Tường\n> **Tình huống:** Tường treo bảng thưởng cho 5 thợ nhanh nhất tháng. Tháng đầu sản lượng tăng 6%. Tháng thứ hai thợ thôi chỉ nhau mẹo hay, và lỗi tăng.\n>\n> **Rút ra:** bảng thưởng chạm vào \"đạt được\" nhưng làm hại \"gắn bó\" và đánh thức \"tự vệ\". Đổi sang thưởng theo tổ, kèm chỉ tiêu lỗi, thì ba động lực cùng kéo một hướng.\n\n## 2. Phép nhân kỳ vọng\n\nTrước khi gắng sức, người ta ngầm hỏi ba câu. **E**: cố thì có làm được không? **P**: làm được thì có được thưởng không? **V**: phần thưởng ấy có đáng không? Vì là phép nhân, một yếu tố gần 0 kéo cả tích về gần 0.\n\n$$M = E \\times P \\times V$$\n\n> [!EXAMPLE] Ví dụ 2: Tìm mắt xích yếu\n> **Dữ liệu:** thợ chấm: khả năng làm được 0,8, tin rằng sẽ được thưởng 0,3 (vì quý trước hứa mà không trả), phần thưởng đáng giá 0,9.\n>\n> **Tính:** 0,8 × 0,3 × 0,9 = 0,22. Tăng thưởng để V lên 1,0 chỉ được 0,24. Trả đủ khoản đã hứa để P lên 0,9 thì được 0,65.\n>\n> **Rút ra:** giữ lời hứa cũ rẻ hơn và mạnh hơn hứa thêm. Các con số chỉ để so sánh, đừng coi chúng như phép đo chính xác.\n\n\n> [!TIP] Hỏi ba câu trong một cuộc trò chuyện\n> \"Việc này có gì làm bạn khó hoàn thành?\", \"Nếu xong tốt, bạn nghĩ chuyện gì sẽ xảy ra?\", \"Điều gì với bạn là đáng công nhất?\". Câu trả lời ngập ngừng nhất chỉ ra chỗ cần sửa.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Lương thưởng ở nhiều xưởng tính theo sản phẩm nên \"đạt được\" luôn được chăm. Ba động lực còn lại thường rẻ hơn: một bức ảnh khách gửi về chiếc tủ trong nhà mới có thể chạm vào \"hiểu biết\".\n\n> [!WARNING] Lỗi hay gặp\n> Hỏi \"nhân viên này có động lực không?\". Ai cũng có động lực, chỉ là đang hướng vào chuyện khác. Hãy hỏi \"đang hướng vào đâu, và vì sao?\".\n\n> Nguồn: thuyết bốn động lực của Lawrence và Nohria, thuyết kỳ vọng của Vroom là kiến thức chung trong giáo trình; khóa Nghệ thuật lãnh đạo bàn kỹ hơn về nhu cầu của Maslow và Herzberg; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i05_learn",
      "moduleId": "obeh_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Điều chỉnh hành vi, học từ người khác và mục tiêu",
      "summary": "Chuỗi trước, trong, sau của hành vi; học bằng quan sát; và vì sao mục tiêu cá nhân có thể phá hỏng cả nhóm.",
      "externalUrl": "https://www.youtube.com/watch?v=dmyiRYHCUq4",
      "contentText": "> Câu hỏi của bài: **muốn thợ đeo kính bảo hộ, nên phạt người không đeo hay khen người đeo?**\n\nHọc xong bài này, bạn phân tích một hành vi bằng chuỗi A-B-C, chọn cách củng cố phù hợp và đặt mục tiêu cho nhóm phụ thuộc lẫn nhau *(CLO1, CLO3, CLO5)*.\n\n## 1. Chuỗi A-B-C\n\n**Điều chỉnh hành vi trong tổ chức** nhìn vào điều quan sát được. **A** là tín hiệu đi trước, **B** là hành vi, **C** là hệ quả. Muốn B lặp lại, hãy sửa A và C trước khi khuyên nhủ.\n\n| Hệ quả | Nghĩa | Ví dụ kính bảo hộ |\n| :--- | :--- | :--- |\n| **Củng cố tích cực** | Thêm điều dễ chịu, hành vi tăng | Tổ đeo đủ cả tuần được chọn nhạc |\n| **Củng cố tiêu cực** | Bớt điều khó chịu, hành vi tăng | Đeo đủ thì thôi bị nhắc qua loa |\n| **Phạt** | Hệ quả khó chịu, hành vi giảm | Không đeo thì không được đứng máy |\n| **Dập tắt** | Không có hệ quả gì, hành vi mất dần | Đeo đúng mà chẳng ai nói gì |\n\n> [!EXAMPLE] Ví dụ 3: Vì sao chẳng ai đeo kính?\n> **Tình huống:** kính để trong tủ khóa ở phòng khác (A yếu). Đeo thì mờ và nóng (C xấu, đến ngay). Tai nạn thì hiếm và xa (C tốt của việc đeo gần như không thấy).\n>\n> **Rút ra:** Bảo treo kính ngay cạnh máy, mua loại chống mờ, và mỗi sáng khen một tổ cụ thể. Tỷ lệ đeo từ 35 lên 97 trên 110 người, chưa cần tới tờ phạt nào.\n\n\n## 2. Học bằng cách nhìn người khác\n\nCon người không chỉ phản ứng với hệ quả của riêng mình. Theo **thuyết nhận thức xã hội**, ta học từ hệ quả người khác nhận được, bắt chước hình mẫu, và **tự điều chỉnh**: đặt mục tiêu, tự thưởng, tự nhắc. Vì vậy một quản đốc không đeo kính sẽ xóa sạch mọi khẩu hiệu.\n\n## 3. Mục tiêu và phản hồi cho nhóm\n\nKleingeld và cộng sự (2011) gộp các nghiên cứu về mục tiêu nhóm. Mục tiêu nhóm cụ thể và khó cho kết quả cao hơn hẳn mục tiêu chung chung, với mức chênh d = 0,80. Điều bất ngờ nằm ở mục tiêu **cá nhân** trong nhóm phụ thuộc lẫn nhau: nếu nhằm làm lợi cho riêng mình, nó kéo hiệu suất nhóm xuống mạnh (d = −1,75); nếu nhằm đóng góp nhiều nhất cho nhóm, nó đẩy lên (d = 1,20).\n\n> [!EXAMPLE] Ví dụ 4: Hai cách viết mục tiêu cho Quân\n> **Tình huống:** mục tiêu cũ: \"ký 30 đơn mỗi tháng\". Quân ký 34 đơn nhờ hứa giao sớm, xưởng trễ 9 đơn.\n>\n> **Tính:** 34 − 9 = 25 đơn giao đúng hẹn, thấp hơn cả chỉ tiêu 30.\n>\n> **Rút ra:** mục tiêu mới: \"góp 28 đơn được giao đúng hẹn mỗi tháng, ngày giao do xưởng xác nhận\". Câu chữ thay đổi, và Quân bắt đầu gọi cho Bảo trước khi hứa.\n\n\n> [!TIP] Phản hồi tốt có năm nét\n> Cụ thể, đúng việc quan trọng, kịp thời, đáng tin và vừa đủ thường xuyên. Một bảng ở cửa xưởng ghi số đơn đúng hẹn hôm qua đạt cả năm nét mà không tốn lời.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Khen trước tập thể làm nhiều người ngại, chê trước tập thể thì nhớ lâu. Hãy khen cả tổ ở chỗ đông và góp ý riêng từng người.\n\n> [!WARNING] Lỗi hay gặp\n> Gọi \"củng cố tiêu cực\" là phạt. Củng cố, dù tích cực hay tiêu cực, đều làm hành vi **tăng**; phạt làm hành vi giảm.\n\n> Nguồn: tóm tắt nghiên cứu Kleingeld, van Mierlo & Arends (2011), The Effect of Goal Setting on Group Performance, Journal of Applied Psychology, đọc qua Consensus; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i05_justice",
      "moduleId": "obeh_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Công bằng và thiết kế công việc",
      "summary": "Hai câu hỏi về công bằng, năm đặc điểm làm công việc có ý nghĩa, và điểm số động lực của một chỗ làm.",
      "externalUrl": "https://www.youtube.com/watch?v=g-uZzajnR1c",
      "contentText": "> Câu hỏi của bài: **lương không đổi, có cách nào làm công việc đứng máy bớt chán không?**\n\nHọc xong bài này, bạn phân biệt công bằng phân phối với công bằng thủ tục, tính điểm động lực của một công việc và đề xuất cách thiết kế lại *(CLO1, CLO5)*.\n\n## 1. Công bằng: chia gì và chia thế nào\n\n**Công bằng phân phối** hỏi: tôi nhận được có xứng với công sức, so với người khác không? **Công bằng thủ tục** hỏi: cách quyết định có nhất quán, có nghe tôi, có sửa được khi sai không? Ta so sánh tỷ lệ \"nhận trên bỏ ra\" của mình với một người nào đó, và người được chọn để so thường làm ta bất ngờ.\n\nCohen-Charash và Spector (2001) tổng hợp 190 mẫu với 64.757 người: hiệu suất và hành vi phản tác dụng gắn chủ yếu với công bằng **thủ tục**. Người ta chấp nhận được một kết quả không vui, nếu cách đi tới nó đàng hoàng.\n\n> [!EXAMPLE] Ví dụ 5: Hai cách báo tin không tăng lương\n> **Tình huống:** năm nay cả hai xưởng đều không tăng lương. Xưởng một dán thông báo ba dòng. Xưởng hai mở sổ cho mọi người xem giá gỗ tăng 18%, trả lời câu hỏi một giờ và hẹn ngày xem lại.\n>\n> **Rút ra:** công bằng phân phối như nhau, công bằng thủ tục khác hẳn. Xưởng một dễ gặp người buông xuôi và mất cắp vặt hơn.\n\n## 2. Thiết kế công việc: năm đặc điểm\n\nChia việc thật nhỏ giúp học nhanh nhưng dễ chán, dễ nghỉ. Mô hình **đặc điểm công việc** gợi ý năm điều cần có: **đa dạng kỹ năng** (S), **làm trọn sản phẩm** (I), **ý nghĩa với người khác** (T), **tự chủ** (A) và **phản hồi từ chính công việc** (F). Chấm mỗi điều từ 1 đến 5 rồi tính điểm động lực:\n\n$$MPS = \\frac{S + I + T}{3} \\times A \\times F$$\n\n> [!EXAMPLE] Ví dụ 6: Từ một công đoạn tới một chiếc tủ trọn vẹn\n> **Dữ liệu:** người chỉ chà nhám: S = 2, I = 1, T = 3, A = 2, F = 2. Tổ bốn người làm trọn một chiếc tủ: S = 4, I = 5, T = 3, A = 4, F = 4.\n>\n> **Tính:** công việc cũ: (2 + 1 + 3)/3 × 2 × 2 = 8. Công việc mới: (4 + 5 + 3)/3 × 4 × 4 = 64, trên mức tối đa 125.\n>\n> **Rút ra:** tự chủ và phản hồi được nhân, nên thiếu một trong hai thì việc đa dạng tới đâu cũng không cứu nổi. Mô hình giả định người làm có đủ kỹ năng, vì vậy phải đào tạo chéo trước.\n\n\nBằng chứng lớn: Humphrey và cộng sự (2007) gộp 259 nghiên cứu với 219.625 người. Nhóm đặc điểm tạo động lực giải thích khoảng 34% khác biệt về hài lòng và 25% về hiệu suất tự đánh giá hoặc do người khác đánh giá. Trong tệp Mộc Lan, tương quan giữa tự chủ và hài lòng là 0,65.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Tính MPS cho công việc: S = 3, I = 4, T = 5, A = 1, F = 5. Muốn tăng nhanh nhất nên đổi yếu tố nào?\n2. Với E = 0,2, P = 0,9, V = 0,9, động lực là bao nhiêu và nên làm gì?\n3. Viết lại mục tiêu \"mỗi bạn tìm 5 nguồn tài liệu\" thành mục tiêu hướng về nhóm.\n\n\n> [!NOTE] Đáp án\n> Câu 1: 4 × 1 × 5 = 20. Tự chủ là yếu tố yếu nhất trong phép nhân; chỉ cần lên 2, điểm đã thành 40. Câu 2: 0,16; mắt xích yếu là E, nên cần đào tạo, công cụ hoặc chia nhỏ việc, thưởng thêm không ích gì. Câu 3: ví dụ \"nhóm có một bảng 20 nguồn không trùng nhau, mỗi bạn lo một phần và giúp bạn bên cạnh kiểm tra\".\n\n> [!TIP] Bắt đầu từ phản hồi\n> Không cần đổi cả dây chuyền. Cho người chà nhám thấy tấm ván của mình trong chiếc tủ hoàn thiện mỗi tuần một lần, bạn đã tăng cả ý nghĩa lẫn phản hồi.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Tin đồn \"người nhà sếp lương cao hơn\" làm hỏng cả công bằng phân phối lẫn thủ tục. Công bố khung lương theo bậc nghề, không cần công bố lương từng người, là bước nhỏ có tác dụng lớn.\n\n> [!WARNING] Lỗi hay gặp\n> Gọi việc giao thêm nhiệm vụ là \"làm giàu công việc\". Thêm ba việc chán không thành một việc hay; làm giàu là giao thêm **quyền quyết định**.\n\n> Nguồn: tóm tắt nghiên cứu Cohen-Charash & Spector (2001), The Role of Justice in Organizations, Organizational Behavior and Human Decision Processes; Humphrey, Nahrgang & Morgeson (2007), Integrating Motivational, Social, and Contextual Work Design Features, Journal of Applied Psychology, đọc qua Consensus; số liệu của Mộc Lan là dữ liệu mô phỏng, tính trực tiếp từ tệp.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i05_fc",
      "moduleId": "obeh_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Động lực làm việc (6 thẻ)",
      "summary": "Khái niệm chính của Chương 5.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc05_1",
            "front": "Bốn động lực",
            "back": "Đạt được, gắn bó, hiểu biết và tự vệ."
          },
          {
            "id": "obeh_fc05_2",
            "front": "Phép nhân kỳ vọng",
            "back": "Động lực bằng khả năng làm được nhân niềm tin được thưởng nhân giá trị phần thưởng."
          },
          {
            "id": "obeh_fc05_3",
            "front": "Chuỗi A-B-C",
            "back": "Tín hiệu đi trước, hành vi, hệ quả; muốn đổi hành vi hãy đổi hai đầu."
          },
          {
            "id": "obeh_fc05_4",
            "front": "Mục tiêu hướng về nhóm",
            "back": "Mục tiêu cá nhân nhằm đóng góp nhiều nhất cho nhóm; giúp nhóm tốt lên."
          },
          {
            "id": "obeh_fc05_5",
            "front": "Công bằng thủ tục",
            "back": "Cách ra quyết định nhất quán, biết lắng nghe và sửa được khi sai."
          },
          {
            "id": "obeh_fc05_6",
            "front": "Điểm động lực MPS",
            "back": "Trung bình của đa dạng, trọn vẹn, ý nghĩa, nhân với tự chủ và phản hồi."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i05_quiz",
      "moduleId": "obeh_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Động lực làm việc (6 câu • 10 phút)",
      "summary": "Sáu câu về bốn động lực, kỳ vọng, củng cố, mục tiêu, công bằng và thiết kế công việc.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "E = 0,9, P = 0,2, V = 0,9. Biện pháp nào tăng động lực nhiều nhất?",
            "options": [
              {
                "id": "a",
                "text": "Tổ chức thêm lớp nâng cao tay nghề"
              },
              {
                "id": "b",
                "text": "Tăng mức thưởng thêm 10%"
              },
              {
                "id": "c",
                "text": "Trả đúng khoản thưởng đã hứa và công bố tiêu chí"
              },
              {
                "id": "d",
                "text": "Mua máy hiện đại hơn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "P là mắt xích yếu nhất: thợ làm được và thích phần thưởng, nhưng không tin sẽ nhận được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "obeh_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Khi mọi người nộp báo cáo đúng hạn, quản lý thôi gửi thư nhắc hằng ngày, và họ nộp đúng hạn thường xuyên hơn. Đây là gì?",
            "options": [
              {
                "id": "a",
                "text": "Củng cố tiêu cực"
              },
              {
                "id": "b",
                "text": "Phạt"
              },
              {
                "id": "c",
                "text": "Dập tắt"
              },
              {
                "id": "d",
                "text": "Củng cố tích cực"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Một điều khó chịu được bỏ đi và hành vi tăng lên, đúng với định nghĩa củng cố tiêu cực.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "obeh_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bốn bạn làm một báo cáo chung. Theo Kleingeld và cộng sự, cách đặt mục tiêu nào có lợi nhất cho kết quả nhóm?",
            "options": [
              {
                "id": "a",
                "text": "Mỗi người cố đạt điểm cá nhân cao nhất"
              },
              {
                "id": "b",
                "text": "Mục tiêu nhóm cụ thể và khó, kèm phần đóng góp của từng người cho mục tiêu đó"
              },
              {
                "id": "c",
                "text": "Một mục tiêu chung chung là cố hết sức"
              },
              {
                "id": "d",
                "text": "Không đặt mục tiêu để tránh áp lực"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mục tiêu nhóm cụ thể, khó cho kết quả tốt hơn; mục tiêu cá nhân chỉ giúp khi hướng về đóng góp cho nhóm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "obeh_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "\"Cách quyết định có nhất quán và có cho tôi lên tiếng không?\" là câu hỏi về điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Công bằng về phân phối"
              },
              {
                "id": "b",
                "text": "Đa dạng kỹ năng"
              },
              {
                "id": "c",
                "text": "Cam kết tính toán"
              },
              {
                "id": "d",
                "text": "Công bằng thủ tục"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu hỏi nói về cách ra quyết định, không phải về phần nhận được.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "obeh_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Công việc có S = 3, I = 3, T = 3, A = 2, F = 1. Thay đổi nào làm điểm MPS tăng nhiều nhất?",
            "options": [
              {
                "id": "a",
                "text": "Tăng S lên 5 bằng cách giao thêm việc khác"
              },
              {
                "id": "b",
                "text": "Tăng A lên 3 bằng cách cho chọn ca"
              },
              {
                "id": "c",
                "text": "Tăng T lên 5 bằng cách kể chuyện khách hàng"
              },
              {
                "id": "d",
                "text": "Tăng F lên 3 bằng cách cho thấy kết quả mỗi ngày"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hiện tại 3 × 2 × 1 = 6. F lên 3 cho 18; A lên 3 cho 9; S hoặc T lên 5 chỉ cho khoảng 7,3.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "obeh_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Thưởng cá nhân làm thợ thôi chỉ mẹo cho nhau. Theo thuyết bốn động lực, chính sách này làm hại động lực nào rõ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đạt được"
              },
              {
                "id": "b",
                "text": "Hiểu biết"
              },
              {
                "id": "c",
                "text": "Gắn bó"
              },
              {
                "id": "d",
                "text": "Không động lực nào"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cạnh tranh trực tiếp với đồng nghiệp phá vỡ quan hệ; \"đạt được\" thì lại được kích thích.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i06_rational",
      "moduleId": "obeh_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Lựa chọn hợp lý và giới hạn của nó",
      "summary": "Sáu bước lựa chọn hợp lý, bảng điểm có trọng số, và vì sao việc khó nhất là nhìn ra đúng vấn đề.",
      "externalUrl": "https://www.youtube.com/watch?v=iEiPgIoz1Rw",
      "contentText": "> Câu hỏi của bài: **đã có bảng tính đầy đủ, sao ta vẫn chọn sai?**\n\nHọc xong bài này, bạn áp dụng sáu bước lựa chọn hợp lý, lập bảng điểm có trọng số và nhận ra năm lỗi khi xác định vấn đề *(CLO1, CLO5)*.\n\n## 1. Sáu bước trên giấy\n\n1. Nhận ra vấn đề hoặc cơ hội.\n2. Chọn cách quyết định: theo lệ có sẵn hay phải nghĩ mới.\n3. Tìm hoặc tạo ra các phương án.\n4. Chọn phương án có giá trị cao nhất.\n5. Triển khai.\n6. Đánh giá kết quả và học lại.\n\n> [!EXAMPLE] Ví dụ 1: Chọn nhà cung cấp gỗ\n> **Dữ liệu:** ba tiêu chí: giá (trọng số 0,4), đúng hẹn (0,4), mẫu đẹp (0,2). Điểm trên 10: nhà A được 8, 5, 7; nhà B được 6, 9, 6; nhà C được 9, 4, 5.\n>\n> **Tính:** A = 3,2 + 2,0 + 1,4 = 6,6; B = 2,4 + 3,6 + 1,2 = 7,2; C = 3,6 + 1,6 + 1,0 = 6,2.\n>\n> **Rút ra:** nhà rẻ nhất, C, lại đứng cuối. Hãy đặt trọng số **trước** khi xem điểm, nếu không ta sẽ chỉnh trọng số cho hợp với nhà mình thích.\n\n\n## 2. Bộ não thật làm gì?\n\nMô hình hợp lý giả định ta biết hết mọi phương án và tính được hết hệ quả. Herbert Simon chỉ ra rằng con người chỉ **hợp lý trong giới hạn**: thông tin thiếu, thời gian ít, trí nhớ ngắn. Vì thế ta thường **chọn cái đủ tốt** đầu tiên thay vì tìm cái tốt nhất. Với việc nhỏ, đó là khôn ngoan; với việc lớn, đó là rủi ro.\n\n## 3. Năm lỗi khi xác định vấn đề\n\n| Lỗi | Nghe giống như |\n| :--- | :--- |\n| **Bị người khác đóng khung** | \"Vấn đề là thợ lười\", và ta bàn cách trị lười |\n| **Kết luận quá nhanh** | Chốt trong năm phút để tỏ ra quyết đoán |\n| **Nhìn vấn đề bằng giải pháp** | \"Vấn đề là ta chưa có phần mềm\" |\n| **Tự vệ trước tin xấu** | \"Chắc quý này khách khó tính thôi\" |\n| **Mắc trong lối nghĩ cũ** | \"Xưởng nào chẳng trễ\" |\n\n> [!EXAMPLE] Ví dụ 2: Đổi câu, đổi cả giải pháp\n> **Tình huống:** Tường nói: \"Vấn đề là thiếu máy\". Hà viết lại: \"132 trên 600 đơn quý trước tới sau ngày hẹn; trong đó 74 đơn có bản vẽ đổi sau khi đã xuống xưởng\".\n>\n> **Tính:** 74/132 = 56% số đơn trễ dính tới bản vẽ bị sửa.\n>\n> **Rút ra:** câu thứ hai không chứa giải pháp nào, nên mở ra nhiều hướng: khóa bản vẽ, báo thay đổi, hẹn ngày thực tế hơn. Máy mới không sửa được 56% ấy.\n\n\n> [!TIP] Phép thử một câu\n> Viết vấn đề thành một câu có con số, có thời gian và không có tên giải pháp. Đưa cho người ngoài đọc; nếu họ hỏi \"thế thì sao?\", bạn chưa nói hệ quả.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Trong nhiều cuộc họp, người lớn tuổi hoặc cấp cao nói trước, rồi mọi người bàn quanh khung ấy. Hãy để mỗi người viết ra giấy \"vấn đề là gì\" trong ba phút trước khi ai đó lên tiếng.\n\n> [!WARNING] Lỗi hay gặp\n> Đánh giá quyết định chỉ bằng kết quả. Quyết định tốt vẫn có thể gặp xui, quyết định ẩu vẫn có thể gặp may. Hãy xem lại cả cách đã quyết định.\n\n> Nguồn: các bước lựa chọn hợp lý và tính hợp lý có giới hạn của Simon là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i06_bias",
      "moduleId": "obeh_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Thiên kiến, trực giác và cái bẫy leo thang",
      "summary": "Ba lối tắt của bộ não, khi nào nên tin trực giác, và vì sao ta đổ thêm tiền vào dự án hỏng.",
      "externalUrl": "https://www.youtube.com/watch?v=WSo1ogQElVQ",
      "contentText": "> Câu hỏi của bài: **đã chi 120 triệu cho phần mềm mà chưa xong, nên chi tiếp hay bỏ?**\n\nHọc xong bài này, bạn nhận ra ba lối tắt gây sai lệch, nêu điều kiện để tin trực giác và tính quyết định tiếp tục hay dừng một dự án *(CLO1, CLO4, CLO5)*.\n\n## 1. Ba lối tắt\n\n- **Mỏ neo:** con số nghe đầu tiên kéo mọi ước lượng về phía nó. Khách nói \"tủ này chắc 10 triệu\", và Quân báo 11 triệu dù giá thành đã là 12 triệu.\n- **Dễ nhớ:** việc gây sốc và mới xảy ra được xem là hay xảy ra. Một vụ tủ đổ khiến cả công ty bàn về đổ tủ, quên 132 đơn trễ.\n- **Điển hình:** đoán theo vẻ giống, bỏ qua tỷ lệ nền. Ứng viên nói năng lưu loát được cho là bán giỏi, dù phần lớn người bán giỏi ở công ty lại ít nói.\n\n## 2. Cảm xúc và trực giác\n\nCảm xúc không phải kẻ thù: nó báo cho ta điều gì quan trọng. **Trực giác** là sự nhận ra nhanh các mẫu quen thuộc. Nó đáng tin khi có đủ hai điều: môi trường **có quy luật** và người ta đã được **phản hồi nhanh nhiều lần**. Thợ cả nghe tiếng cưa biết lưỡi cùn thì nên tin. Giám đốc \"linh cảm\" về một thị trường mới thì nên thử nhỏ trước.\n\n> [!EXAMPLE] Ví dụ 3: Hai linh cảm trong một buổi sáng\n> **Tình huống:** thợ cả bảo: \"Lô gỗ này còn ẩm, tôi thấy thế\". Tường bảo: \"Năm sau người ta sẽ chuộng tủ kính, tôi thấy thế\".\n>\n> **Rút ra:** cả hai dùng cùng chữ \"thấy\". Người thợ đã chạm hàng nghìn tấm gỗ và biết ngay đúng sai; Tường mới đoán thị hiếu vài lần và câu trả lời đến sau một năm. Đo độ ẩm mất một phút, còn tủ kính thì đóng 5 chiếc bán thử.\n\n## 3. Leo thang cam kết\n\n**Leo thang cam kết** là tiếp tục đổ nguồn lực vào một quyết định đang thua. Lý do: muốn chứng minh mình đúng, tiếc khoản đã chi, và tin rằng \"sắp được rồi\". Khoản đã chi không lấy lại được gọi là **chi phí chìm**; nó không được phép có mặt trong phép tính tiếp theo.\n\n> [!EXAMPLE] Ví dụ 4: Phần mềm theo dõi đơn\n> **Dữ liệu:** đã chi 120 triệu đồng. Làm xong cần thêm 90 triệu và đem lại lợi ích 60 triệu. Mua gói có sẵn tốn 40 triệu, lợi ích cũng 60 triệu.\n>\n> **Tính:** làm tiếp: 60 − 90 = −30 triệu. Mua gói: 60 − 40 = +20 triệu. Khoản 120 triệu giống nhau ở cả hai nên bỏ ra ngoài.\n>\n> **Rút ra:** mua gói có lợi hơn 50 triệu. Tường khó nói \"dừng\" vì chính ông đã duyệt; vì thế người quyết định tiếp nên khác người đã khởi xướng.\n\n\n> [!TIP] Đặt điểm dừng từ ngày đầu\n> Trước khi bắt đầu, viết: \"Nếu đến ngày … mà chưa đạt …, ta dừng\". Ký tên cả nhóm. Lúc nóng ruột, tờ giấy ấy sẽ nói hộ.\n\n> [!NOTE] Góc nhìn Việt Nam\n> \"Đâm lao phải theo lao\" nghe như lòng kiên trì, nhưng trong kinh doanh nó thường là chi phí chìm. Kiên trì với mục tiêu, linh hoạt với cách làm.\n\n> [!WARNING] Lỗi hay gặp\n> Cho rằng biết tên thiên kiến là miễn nhiễm. Hãy thay đổi cách làm: hỏi giá thành trước khi nghe giá khách, viết tỷ lệ nền ra giấy, mời một người đóng vai phản biện.\n\n> Nguồn: các lối tắt của Tversky và Kahneman, leo thang cam kết của Staw là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i06_creative",
      "moduleId": "obeh_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Sáng tạo và sự tham gia của nhân viên",
      "summary": "Bốn giai đoạn của sáng tạo, vì sao động não theo nhóm kém hơn ta tưởng, và khi nào nên để nhân viên cùng quyết định.",
      "externalUrl": "https://www.youtube.com/watch?v=Zl0R1uJ62xo",
      "contentText": "> Câu hỏi của bài: **cả nhóm ngồi động não có ra nhiều ý hơn từng người nghĩ riêng không?**\n\nHọc xong bài này, bạn mô tả bốn giai đoạn sáng tạo, tổ chức một buổi tìm ý tưởng hiệu quả và chọn mức độ tham gia của nhân viên cho một quyết định *(CLO1, CLO3, CLO5)*.\n\n## 1. Ý tưởng đến theo bốn chặng\n\n**Chuẩn bị**: đào sâu vấn đề, thu nhặt dữ liệu. **Ủ**: tạm rời bàn, để đầu óc làm việc ngầm. **Lóe sáng**: ý tưởng hiện ra, thường mơ hồ. **Kiểm chứng**: gọt giũa và thử. Nhiều công ty chỉ chờ chặng ba mà không trả tiền cho ba chặng kia.\n\n## 2. Sự thật về động não nhóm\n\nMullen và cộng sự (1991) gộp nhiều thí nghiệm: nhóm ngồi động não chung cho **ít ý tưởng hơn và kém hơn** so với cùng số người nghĩ riêng rồi gộp lại. Nhóm càng đông, hao hụt càng lớn; viết ý ra thì đỡ hao hụt hơn là nói. Theo các tác giả, dữ liệu khớp nhất với lý do xã hội như ngại bị nhìn và bị đánh giá; việc phải chờ tới lượt nói chỉ giải thích được một phần nhỏ.\n\n> [!EXAMPLE] Ví dụ 5: Hai cách tìm ý giảm đơn trễ\n> **Dữ liệu:** tuần một, 8 người ngồi nói chung 40 phút được 14 ý. Tuần hai, 8 người viết riêng 10 phút, mỗi người trung bình 5 ý; gộp lại và bỏ trùng còn 26 ý.\n>\n> **Tính:** 8 × 5 = 40 ý, trùng 14, còn 26. Số ý trên mỗi phút họp là 14/40 = 0,35 so với 26/10 = 2,6.\n>\n> **Rút ra:** viết riêng trước, bàn chung sau. Nhóm vẫn rất cần ở bước ghép ý và chọn ý.\n\n\n## 3. Khi nào nên để nhân viên cùng quyết định?\n\n**Sự tham gia của nhân viên** có nhiều mức: cung cấp thông tin, được hỏi về cả vấn đề, cùng đề xuất, tự quyết. Hãy hỏi bốn câu để chọn mức:\n\n1. Việc này mới hay đã có lệ? Có lệ rồi thì không cần họp.\n2. Ai có thông tin tốt nhất? Nếu là thợ, hãy hỏi thợ.\n3. Nếu quyết một mình, mọi người có làm theo không?\n4. Mục tiêu của họ có khớp với công ty, và họ có đang mâu thuẫn với nhau không?\n\n> [!EXAMPLE] Ví dụ 6: Ngày khóa bản vẽ\n> **Tình huống:** Hà cần chọn mốc sau đó bản vẽ không được sửa. Thiết kế muốn càng muộn càng tốt, xưởng muốn càng sớm càng tốt.\n>\n> **Rút ra:** cả hai bên có thông tin và phải làm theo, nhưng mục tiêu trái nhau. Vì vậy Hà để hai nhóm đề xuất, còn Tường chốt: 5 ngày trước khi cắt gỗ. Để họ tự quyết hoàn toàn có thể bế tắc.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Tính lại điểm ba nhà cung cấp ở Bài 6.1 nếu trọng số là giá 0,6, đúng hẹn 0,2, mẫu 0,2. Ai thắng, và điều đó nói gì?\n2. Viết lại câu \"Lớp mình cần một ứng dụng quản lý bài tập\" thành một câu nêu vấn đề.\n3. Bạn đã xem 40 phút một bộ phim dở dài 2 giờ. Dùng ý chi phí chìm để quyết định.\n\n\n> [!NOTE] Đáp án\n> Câu 1: A = 7,2, B = 6,6, C = 7,2; nhà B từ đứng đầu xuống cuối, nên phải thống nhất trọng số trước khi chấm. Câu 2: ví dụ \"Trong tháng này 9 trên 40 bạn nộp trễ ít nhất một bài vì không biết hạn đã đổi\". Câu 3: 40 phút đã mất dù ở lại hay đi; chỉ so 80 phút còn lại với việc khác bạn có thể làm.\n\n> [!TIP] Tách người nghĩ ý khỏi người chọn ý\n> Đặt đồng hồ: 10 phút chỉ thêm ý, không ai được nói \"nhưng\". Sau đó mới tới phần chọn, với tiêu chí viết sẵn.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Người trẻ thường đợi được hỏi đích danh mới nói. Vòng viết ẩn danh giúp ý tưởng của thực tập sinh đứng ngang với ý của trưởng phòng.\n\n> [!WARNING] Lỗi hay gặp\n> Hỏi ý kiến cho có rồi làm theo ý đã định. Tham gia giả làm mất lòng tin nhanh hơn là không hỏi.\n\n> Nguồn: tóm tắt nghiên cứu Mullen, Johnson & Salas (1991), Productivity Loss in Brainstorming Groups, Basic and Applied Social Psychology, đọc qua Consensus; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i06_fc",
      "moduleId": "obeh_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Ra quyết định và sáng tạo (6 thẻ)",
      "summary": "Khái niệm chính của Chương 6.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc06_1",
            "front": "Hợp lý có giới hạn",
            "back": "Con người quyết định với thông tin, thời gian và trí nhớ có hạn."
          },
          {
            "id": "obeh_fc06_2",
            "front": "Chọn cái đủ tốt",
            "back": "Lấy phương án đầu tiên đạt yêu cầu thay vì tìm phương án tốt nhất."
          },
          {
            "id": "obeh_fc06_3",
            "front": "Mỏ neo",
            "back": "Con số nghe đầu tiên kéo các ước lượng sau về phía nó."
          },
          {
            "id": "obeh_fc06_4",
            "front": "Chi phí chìm",
            "back": "Khoản đã chi không lấy lại được; không đưa vào quyết định tiếp theo."
          },
          {
            "id": "obeh_fc06_5",
            "front": "Leo thang cam kết",
            "back": "Tiếp tục đổ nguồn lực vào một quyết định đang thua."
          },
          {
            "id": "obeh_fc06_6",
            "front": "Bốn giai đoạn sáng tạo",
            "back": "Chuẩn bị, ủ, lóe sáng, kiểm chứng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i06_quiz",
      "moduleId": "obeh_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Ra quyết định và sáng tạo (6 câu • 10 phút)",
      "summary": "Sáu câu về lựa chọn hợp lý, thiên kiến, chi phí chìm, sáng tạo và sự tham gia.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Dự án đã chi 200 triệu đồng. Làm tiếp cần 80 triệu và thu về 100 triệu. Dừng thì không thu được gì. Nên làm gì nếu chỉ xét tiền?",
            "options": [
              {
                "id": "a",
                "text": "Làm tiếp, vì phần còn lại lãi 20 triệu đồng"
              },
              {
                "id": "b",
                "text": "Dừng, vì tổng cộng lỗ 180 triệu đồng"
              },
              {
                "id": "c",
                "text": "Dừng, vì đã chi quá nhiều"
              },
              {
                "id": "d",
                "text": "Làm tiếp, vì phải lấy lại 200 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khoản 200 triệu là chi phí chìm. Chỉ so 100 với 80: lợi thêm 20 triệu, nên làm tiếp vì tương lai chứ không phải để gỡ quá khứ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "obeh_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào nêu vấn đề tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chúng ta cần mua phần mềm quản lý kho"
              },
              {
                "id": "b",
                "text": "Tháng này 18 trên 90 khách gọi lại vì thiếu ốc vít khi lắp"
              },
              {
                "id": "c",
                "text": "Tổ đóng gói quá cẩu thả"
              },
              {
                "id": "d",
                "text": "Khách hàng dạo này khó tính"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu này có con số, thời gian, và không cài sẵn giải pháp hay đổ lỗi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "obeh_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Người bán nghe khách đoán giá rồi báo giá gần với con số ấy. Đây là thiên kiến nào?",
            "options": [
              {
                "id": "a",
                "text": "Dễ nhớ"
              },
              {
                "id": "b",
                "text": "Điển hình"
              },
              {
                "id": "c",
                "text": "Mỏ neo"
              },
              {
                "id": "d",
                "text": "Leo thang cam kết"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Con số đầu tiên trở thành điểm tựa và kéo ước lượng về phía nó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "obeh_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Trực giác của ai đáng tin nhất?",
            "options": [
              {
                "id": "a",
                "text": "Giám đốc đoán xu hướng của năm sau"
              },
              {
                "id": "b",
                "text": "Nhân viên mới đoán khách nào sẽ mua"
              },
              {
                "id": "c",
                "text": "Nhà đầu tư đoán giá gỗ tháng tới"
              },
              {
                "id": "d",
                "text": "Thợ cả đoán lưỡi cưa cùn, sau hàng nghìn lần nghe và kiểm tra ngay"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trực giác tốt cần môi trường có quy luật và phản hồi nhanh, lặp lại nhiều lần.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "obeh_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn 7 người cần ý tưởng cho bài thuyết trình trong 30 phút. Cách nào phù hợp nhất với nghiên cứu của Mullen?",
            "options": [
              {
                "id": "a",
                "text": "Cả nhóm lần lượt nói trong 30 phút"
              },
              {
                "id": "b",
                "text": "Viết riêng 10 phút, gộp lại, rồi cùng bàn và chọn"
              },
              {
                "id": "c",
                "text": "Trưởng nhóm nói trước rồi mọi người bổ sung"
              },
              {
                "id": "d",
                "text": "Mời thêm 5 người để có nhiều ý hơn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nghĩ riêng rồi gộp cho nhiều ý hơn; nhóm phát huy ở bước ghép và chọn, còn đông thêm thì hao hụt tăng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "obeh_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Quyết định đổi ca ảnh hưởng tới thợ, họ biết rõ thực tế và sẽ phản đối nếu không được hỏi. Mức tham gia nào hợp lý?",
            "options": [
              {
                "id": "a",
                "text": "Mời họ cùng phân tích và đề xuất phương án"
              },
              {
                "id": "b",
                "text": "Giám đốc tự quyết rồi thông báo"
              },
              {
                "id": "c",
                "text": "Chỉ xin họ số liệu mà không nói lý do"
              },
              {
                "id": "d",
                "text": "Bỏ phiếu kín ngay không cần bàn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Họ có thông tin và sự chấp thuận của họ là điều kiện để làm được, nên cần mức tham gia cao.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i07_groups",
      "moduleId": "obeh_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Nhóm: lúc nào có lợi, lúc nào hao hụt?",
      "summary": "Nhóm chính thức và không chính thức, ba loại hao hụt, và vì sao thêm người có thể làm chậm hơn.",
      "externalUrl": "https://www.youtube.com/watch?v=V_v6l96mIsk",
      "contentText": "> Câu hỏi của bài: **một việc trễ hạn, thêm người vào có nhanh hơn không?**\n\nHọc xong bài này, bạn phân biệt nhóm chính thức với nhóm không chính thức, tính số mối liên lạc trong nhóm và nêu cách giảm ỷ lại *(CLO1, CLO3)*.\n\n## 1. Nhóm chính thức và nhóm không chính thức\n\n**Nhóm làm việc** gồm từ hai người trở lên, phụ thuộc lẫn nhau, cùng chịu trách nhiệm về một mục tiêu và tự thấy mình là một nhóm. **Nhóm không chính thức** hình thành vì con người cần nhau: hội uống trà của xưởng, nhóm nhắn tin của những người cùng quê. Chúng không có trong sơ đồ, nhưng là nơi người ta an ủi nhau, dạy nhau mẹo nghề và truyền tin.\n\n> [!EXAMPLE] Ví dụ 1: Hội trà ba giờ chiều\n> **Tình huống:** Tường định cấm hội trà để tiết kiệm 15 phút mỗi ngày của 12 người. Hà ngồi cùng một tuần và đếm được 6 lỗi bản vẽ được phát hiện ngay tại bàn trà, trước khi cắt gỗ.\n>\n> **Tính:** 15 × 12 = 180 phút, tức 3 giờ công mỗi ngày, 18 giờ một tuần sáu ngày. Mỗi lỗi cắt sai tốn khoảng 5 giờ làm lại: 6 × 5 = 30 giờ.\n>\n> **Rút ra:** hội trà đang lãi 12 giờ mỗi tuần. Trước khi cấm một nhóm không chính thức, hãy xem nó đang làm việc gì giúp bạn.\n\n\n## 2. Ba loại hao hụt\n\n**Hao hụt quá trình** là công sức dành cho việc hiểu nhau thay vì cho công việc. Số mối liên lạc giữa n người là:\n\n$$L = \\frac{n(n-1)}{2}$$\n\n**Luật Brooks** nói rằng thêm người vào một dự án đang trễ làm nó trễ thêm, vì người mới cần được hướng dẫn và số mối liên lạc tăng nhanh.\n\n> [!EXAMPLE] Ví dụ 2: Từ 4 lên 8 người\n> **Dữ liệu:** tổ lắp ráp 4 người đang trễ, Bảo muốn thêm 4 người.\n>\n> **Tính:** 4 người có 4 × 3/2 = 6 mối liên lạc; 8 người có 8 × 7/2 = 28 mối.\n>\n> **Rút ra:** số người gấp đôi, số mối liên lạc gấp hơn bốn lần. Hai tổ 4 người làm hai chiếc tủ riêng tốt hơn một tổ 8 người.\n\n\n**Ỷ lại trong nhóm** là xu hướng ít gắng sức hơn khi làm chung. Karau và Williams (1993) gộp 78 nghiên cứu và thấy nó xuất hiện rất phổ biến. Nó giảm khi: đóng góp của từng người **được nhìn thấy**, công việc **có ý nghĩa**, và mỗi người thấy phần mình **không ai thay được**.\n\n> [!TIP] Bảng đóng góp cho bài tập nhóm\n> Lập một bảng bốn cột: việc, người làm chính, người kiểm tra, hạn. Cả nhóm cùng nhìn thấy mỗi ngày. Bảng này giảm ỷ lại hơn mọi lời nhắc.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Nhóm cùng quê trong xưởng giúp người mới có chỗ ở, nhưng cũng có thể gạt người nơi khác ra ngoài. Xếp tổ xen kẽ, và giữ cho nhóm bạn có chỗ gặp nhau ngoài giờ.\n\n> [!WARNING] Lỗi hay gặp\n> Lập nhóm cho mọi việc. Việc đơn giản, một người làm được, thì giao cho một người và để họ tự hào về nó.\n\n> Nguồn: tóm tắt nghiên cứu Karau & Williams (1993), Social Loafing: A Meta-Analytic Review, Journal of Personality and Social Psychology, đọc qua Consensus; luật Brooks là kiến thức chung; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i07_model",
      "moduleId": "obeh_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Thiết kế một nhóm hiệu quả",
      "summary": "Mô hình hiệu quả nhóm: môi trường, công việc, quy mô, thành phần; ba kiểu phụ thuộc và năm năng lực làm việc nhóm.",
      "externalUrl": "https://www.youtube.com/watch?v=_km55n2cxjQ",
      "contentText": "> Câu hỏi của bài: **gom bốn người giỏi nhất vào một nhóm, đó có phải nhóm giỏi nhất?**\n\nHọc xong bài này, bạn dùng mô hình hiệu quả nhóm để thiết kế nhóm, nhận ra ba kiểu phụ thuộc và chọn quy mô, thành phần phù hợp *(CLO1, CLO3, CLO5)*.\n\n## 1. Nhóm hiệu quả nghĩa là gì?\n\nMột nhóm hiệu quả khi đạt ba điều: hoàn thành mục tiêu, thành viên thấy thỏa mãn, và nhóm **còn muốn làm việc với nhau** lần sau. Đạt mục tiêu mà cả nhóm không nhìn mặt nhau nữa là thất bại một nửa.\n\nMô hình có ba lớp: **môi trường** (thưởng, thông tin, chỗ làm việc), **thiết kế** (công việc, quy mô, thành phần) và **quá trình** (phát triển, chuẩn mực, gắn kết, lòng tin). Bài này nói về hai lớp đầu.\n\n## 2. Công việc phụ thuộc nhau kiểu nào?\n\n| Kiểu | Mô tả | Ở Mộc Lan | Cần gì |\n| :--- | :--- | :--- | :--- |\n| **Dùng chung** | Chung nguồn lực, làm riêng | Các tổ dùng chung máy cưa | Quy định và lịch |\n| **Nối tiếp** | Người này xong người kia mới làm | Cắt, ghép, sơn, giao | Kế hoạch và bàn giao rõ |\n| **Qua lại** | Trao đổi liên tục hai chiều | Thiết kế và xưởng với mẫu mới | Ngồi gần nhau, cùng một nhóm |\n\n> [!EXAMPLE] Ví dụ 3: Phụ thuộc qua lại mà ngồi cách hai tầng\n> **Tình huống:** mẫu tủ mới cần 23 lần hỏi đáp giữa Ngân và xưởng, đều qua tin nhắn, mỗi lần chờ trung bình 3 giờ.\n>\n> **Tính:** 23 × 3 = 69 giờ chờ cho một mẫu.\n>\n> **Rút ra:** phụ thuộc càng cao càng phải gần. Hà kê một bàn vẽ ngay cạnh máy mẫu, Ngân ngồi đó hai buổi mỗi tuần.\n\n\n## 3. Quy mô và thành phần\n\n**Quy mô:** đủ lớn để có đủ kỹ năng, đủ nhỏ để ai cũng phải góp phần. Với bài tập nhóm, 4 đến 5 người thường vừa.\n\n**Thành phần:** ngoài chuyên môn, thành viên cần năm năng lực: **hợp tác**, **phối hợp**, **giao tiếp**, **an ủi và khích lệ**, **xử lý xung đột**. Nhóm toàn ngôi sao mà không ai chịu phối hợp sẽ thua nhóm vừa phải biết chuyền bóng.\n\nĐa dạng trong nhóm có hai mặt: nhiều góc nhìn hơn cho việc phức tạp, nhưng cần nhiều thời gian hơn để hiểu nhau và dễ nứt thành hai phe nếu các khác biệt trùng khít, chẳng hạn mọi thiết kế viên đều trẻ và mọi thợ đều lớn tuổi.\n\n> [!EXAMPLE] Ví dụ 4: Chọn ai cho nhóm giảm đơn trễ?\n> **Tình huống:** Hà cần 5 người. Danh sách đầu gồm năm trưởng bộ phận. Danh sách mới là: một thợ sơn trẻ, Lụa, Ngân, Quân và một người giao lắp.\n>\n> **Rút ra:** nhóm mới chạm tay vào mọi công đoạn, có tuổi và vai trò đan xen, và có Lụa, người ai cũng nói chuyện được. Trưởng bộ phận duyệt kết quả, không cần ngồi trong mọi buổi họp.\n\n> [!TIP] Hỏi về nhóm cũ khi mời người mới\n> \"Kể về một nhóm bạn từng làm mà gặp trục trặc. Bạn đã làm gì?\" Câu trả lời cho thấy năm năng lực trên rõ hơn mọi bảng điểm.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Sinh viên hay lập nhóm theo bạn thân. Ấm áp, nhưng dễ thiếu kỹ năng và khó góp ý. Hãy thử nhóm có hai người quen và hai, ba người mới.\n\n> [!WARNING] Lỗi hay gặp\n> Giao mục tiêu nhóm mà thưởng cá nhân. Môi trường nói một đằng, thiết kế nói một nẻo, và người ta nghe theo tiền.\n\n> Nguồn: mô hình hiệu quả nhóm và ba kiểu phụ thuộc của Thompson là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i07_process",
      "moduleId": "obeh_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Chuẩn mực, gắn kết, lòng tin và kế hoạch nhóm",
      "summary": "Nhóm lớn lên ra sao, vì sao gắn kết có thể gây hại, ba nền của lòng tin, và mẫu kế hoạch làm việc nhóm dùng được ngay.",
      "externalUrl": "https://www.youtube.com/watch?v=pNYXQmhkfkg",
      "contentText": "> Câu hỏi của bài: **nhóm rất thân nhau mà bài vẫn dở, có lạ không?**\n\nHọc xong bài này, bạn giải thích chuẩn mực và gắn kết cùng tác động tới hiệu suất ra sao, xây lòng tin và lập kế hoạch làm việc nhóm *(CLO1, CLO3)*.\n\n## 1. Từ người lạ thành nhóm\n\nNhiều nhóm đi qua các giai đoạn: hình thành, sóng gió, ổn định, hiệu quả, rồi giải tán. Hai việc âm thầm diễn ra cùng lúc: **xây bản sắc nhóm** (từ \"tôi\" sang \"chúng ta\") và **học cách phối hợp** (ai làm gì, ai giỏi gì). Nhóm mới đổi người liên tục thì cứ phải làm lại hai việc này.\n\n## 2. Chuẩn mực và gắn kết\n\n**Chuẩn mực** là quy tắc ngầm về điều nên làm: có ai trả lời tin nhắn sau 9 giờ tối không, đi trễ 10 phút có sao không. **Gắn kết** là mức độ thành viên muốn ở lại với nhóm. Gắn kết khuếch đại chuẩn mực, dù tốt hay xấu:\n\n| Kết quả làm việc | Gắn kết thấp | Gắn kết cao |\n| :--- | :--- | :--- |\n| **Chuẩn mực ủng hộ mục tiêu** | Khá | Cao nhất |\n| **Chuẩn mực chống lại mục tiêu** | Hơi thấp | Thấp nhất |\n\n> [!EXAMPLE] Ví dụ 5: Tổ sơn rất thân và rất chậm\n> **Tình huống:** tổ sơn 9 người chơi thân, và ngầm quy ước \"mỗi ngày 6 cánh tủ là đủ\". Người mới sơn 9 cánh bị cả tổ trêu cho tới khi quay về 6.\n>\n> **Rút ra:** phá nhóm sẽ mất luôn sự gắn kết. Hà tìm lý do của chuẩn mực: thợ sợ định mức bị nâng nếu làm nhanh. Khi Tường viết cam kết không nâng định mức trong sáu tháng, con số tự lên 8.\n\n## 3. Ba nền của lòng tin\n\n**Tính toán**: tin vì phá lời hứa sẽ bị thiệt. **Hiểu biết**: tin vì đã thấy người kia nhiều lần giữ lời. **Đồng nhất**: tin vì chung giá trị. Nền đầu yếu nhất, và nền thứ hai được xây bằng những lời hứa nhỏ được giữ đúng.\n\n> [!EXAMPLE] Ví dụ 6: Kế hoạch nhóm một trang\n> **Tình huống:** nhóm của Hà viết trong buổi đầu: mục tiêu (giảm đơn trễ từ 22% xuống 12% trong một quý), vai trò từng người, họp thứ hai 30 phút, cách quyết định (bàn, rồi Lụa chốt nếu hòa), cách báo khi trễ hạn (trước 24 giờ), và ngày nhìn lại.\n>\n> **Tính:** 12% của 600 đơn là 72 đơn, tức giảm 60 đơn trễ so với 132.\n>\n> **Rút ra:** kế hoạch tốt nói trước chuyện khó: hòa phiếu, trễ hạn, vắng mặt.\n\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Tính số mối liên lạc của nhóm 5 người và nhóm 10 người.\n2. Viết ba chuẩn mực ngầm của nhóm bạn đang tham gia. Chuẩn mực nào đang chống lại mục tiêu?\n3. Soạn kế hoạch nhóm một trang theo sáu mục ở ví dụ 6. Bạn sẽ dùng nó cho Bài tập 1.\n\n\n> [!NOTE] Đáp án\n> Câu 1: 5 người có 10 mối; 10 người có 45 mối, gấp 4,5 lần. Câu 2: ví dụ \"không ai nhắc người chưa làm phần mình\"; hãy hỏi vì sao chuẩn mực ấy tồn tại trước khi đòi bỏ. Câu 3: kế hoạch đạt khi người ngoài nhóm đọc xong biết ai làm gì, khi nào, và chuyện gì xảy ra nếu trễ.\n\n> [!TIP] Nói chuẩn mực thành lời\n> Buổi đầu, mỗi người hoàn thành câu: \"Điều làm tôi khó chịu nhất khi làm nhóm là…\". Năm câu trả lời ấy chính là bản nháp chuẩn mực của nhóm.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Người Việt ngại nói thẳng \"bạn chưa làm phần của mình\". Ghi sẵn trong kế hoạch rằng ai trễ sẽ được nhắc bằng một câu mẫu, việc nhắc trở thành quy định chung chứ không còn là chê trách riêng.\n\n> [!WARNING] Lỗi hay gặp\n> Tổ chức đi chơi để \"tăng gắn kết\" khi chuẩn mực đang xấu. Bạn chỉ làm nhóm thân hơn trong việc làm ít đi.\n\n> Nguồn: các giai đoạn phát triển của Tuckman, chuẩn mực, gắn kết và ba nền lòng tin là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i07_fc",
      "moduleId": "obeh_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Động lực nhóm (6 thẻ)",
      "summary": "Khái niệm chính của Chương 7.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc07_1",
            "front": "Hao hụt quá trình",
            "back": "Công sức dành cho phối hợp thay vì cho chính công việc."
          },
          {
            "id": "obeh_fc07_2",
            "front": "Ỷ lại trong nhóm",
            "back": "Gắng sức ít hơn khi làm chung; giảm khi đóng góp được nhìn thấy."
          },
          {
            "id": "obeh_fc07_3",
            "front": "Luật Brooks",
            "back": "Thêm người vào dự án đang trễ làm nó trễ thêm."
          },
          {
            "id": "obeh_fc07_4",
            "front": "Phụ thuộc qua lại",
            "back": "Trao đổi hai chiều liên tục; nên ngồi gần và thuộc cùng một nhóm."
          },
          {
            "id": "obeh_fc07_5",
            "front": "Gắn kết",
            "back": "Mức độ muốn ở lại với nhóm; khuếch đại chuẩn mực tốt lẫn xấu."
          },
          {
            "id": "obeh_fc07_6",
            "front": "Lòng tin từ hiểu biết",
            "back": "Tin vì đã nhiều lần thấy người kia giữ lời."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i07_quiz",
      "moduleId": "obeh_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Động lực nhóm (6 câu • 10 phút)",
      "summary": "Sáu câu về hao hụt, thiết kế nhóm, chuẩn mực và kế hoạch nhóm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm tăng từ 3 lên 6 người. Số mối liên lạc tăng từ bao nhiêu lên bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Từ 3 lên 6"
              },
              {
                "id": "b",
                "text": "Từ 6 lên 30"
              },
              {
                "id": "c",
                "text": "Từ 3 lên 15"
              },
              {
                "id": "d",
                "text": "Từ 9 lên 36"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "3 × 2/2 = 3 và 6 × 5/2 = 15: số người gấp đôi, số mối liên lạc gấp năm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "obeh_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Cách nào giảm ỷ lại trong nhóm rõ nhất theo Karau và Williams?",
            "options": [
              {
                "id": "a",
                "text": "Làm cho đóng góp của từng người có thể nhìn thấy và đánh giá được"
              },
              {
                "id": "b",
                "text": "Tăng số thành viên để chia nhỏ việc"
              },
              {
                "id": "c",
                "text": "Chỉ chấm một điểm chung và không hỏi ai làm gì"
              },
              {
                "id": "d",
                "text": "Để mọi người làm ẩn danh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khả năng bị đánh giá là một trong những yếu tố ảnh hưởng mạnh nhất tới mức ỷ lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "obeh_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Cắt xong mới ghép, ghép xong mới sơn. Đây là kiểu phụ thuộc nào?",
            "options": [
              {
                "id": "a",
                "text": "Dùng chung"
              },
              {
                "id": "b",
                "text": "Nối tiếp"
              },
              {
                "id": "c",
                "text": "Qua lại"
              },
              {
                "id": "d",
                "text": "Không phụ thuộc"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đầu ra của người trước là đầu vào của người sau, theo một chiều.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "obeh_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Một nhóm rất gắn kết nhưng ngầm quy ước làm ít. Nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Tổ chức du lịch để nhóm thân hơn"
              },
              {
                "id": "b",
                "text": "Tách nhóm ngay lập tức"
              },
              {
                "id": "c",
                "text": "Tăng số người trong nhóm"
              },
              {
                "id": "d",
                "text": "Tìm lý do của chuẩn mực ấy và gỡ lý do đó"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Gắn kết khuếch đại chuẩn mực; đổi được chuẩn mực thì chính sự gắn kết sẽ giúp nhóm làm tốt hơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "obeh_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Phần nào còn thiếu trong kế hoạch nhóm: mục tiêu, vai trò, lịch họp, cách quyết định?",
            "options": [
              {
                "id": "a",
                "text": "Danh sách phim nhóm thích"
              },
              {
                "id": "b",
                "text": "Lời hứa ai cũng sẽ cố hết sức"
              },
              {
                "id": "c",
                "text": "Điểm số mong muốn của từng người"
              },
              {
                "id": "d",
                "text": "Cách báo khi trễ hạn và ngày nhìn lại"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Kế hoạch tốt nói trước điều sẽ làm khi có trục trặc; lời hứa chung chung không giúp được lúc ấy.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "obeh_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Một nhóm đạt mục tiêu nhưng không ai muốn làm cùng nhau nữa. Theo mô hình hiệu quả nhóm, nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Nhóm hoàn toàn hiệu quả vì đã đạt mục tiêu"
              },
              {
                "id": "b",
                "text": "Mô hình không xét tới điều này"
              },
              {
                "id": "c",
                "text": "Nhóm chưa hiệu quả trọn vẹn vì không duy trì được"
              },
              {
                "id": "d",
                "text": "Nhóm thất bại hoàn toàn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hiệu quả gồm ba mặt: đạt mục tiêu, thành viên hài lòng và nhóm còn khả năng làm việc cùng nhau.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i07_casefile",
      "moduleId": "obeh_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Hồ sơ tình huống",
      "summary": "Tuần 2 đến 9: kế hoạch nhóm, tám trang tình huống, biên bản và bảng đóng góp, chấm theo rubric làm việc nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để hỏi lại khái niệm, gợi ý câu hỏi phỏng vấn và kiểm tra chính tả. Biên bản họp, nhận xét về nhau và bài học rút ra phải do chính nhóm viết từ việc đã xảy ra. Không đưa tên hay chuyện riêng của người khác vào công cụ AI. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 5 người làm một **hồ sơ tình huống** từ tuần 2 đến tuần 9 *(CLO1, CLO3, CLO5)*. Mỗi chương nhóm nhận một tình huống của giảng viên hoặc chọn trong danh sách dưới đây, bàn, rồi ghi lại kết luận trên một trang.\n\n1. **Kế hoạch nhóm một trang** theo sáu mục ở Bài 7.3, viết lần đầu ở tuần 2 và sửa ở tuần 5.\n2. **Tám trang tình huống:** vấn đề trong một câu có con số, khái niệm dùng để giải thích, hai phương án, lựa chọn và lý do.\n3. **Biên bản mỗi buổi họp:** ai dự, bất đồng ở đâu, đã quyết gì, ai làm, hạn nào.\n4. **Bảng đóng góp** cả nhóm cùng ký, và nửa trang nhìn lại: chuẩn mực nào đã giúp, chuẩn mực nào cản nhóm.\n\n## Tình huống gợi ý\n\n- Một nhân viên giỏi nhất tổ luôn đi trễ 15 phút. Trưởng nhóm nên làm gì? (Chương 3, 5)\n- Nhóm chat công việc có 200 tin mỗi ngày và ai cũng bỏ lỡ tin quan trọng. (Chương 8)\n- Hai bộ phận đổ lỗi cho nhau mỗi khi khách phàn nàn. (Chương 10)\n- Người mới lên quản lý phải lãnh đạo bạn thân của mình. (Chương 9, 11)\n\n> [!TIP] Đổi người viết biên bản\n> Mỗi tuần một người khác viết biên bản. Ai cũng sẽ học được cách nghe và tóm lại.\n\n> [!WARNING] Chia tám tình huống cho bốn người\n> Nhóm chia việc rồi ghép lại không học được cách làm việc nhóm. Hãy cùng bàn, rồi mới phân người viết.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Tham gia họp đầy đủ (CLO3)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Biên bản cho thấy mọi người dự đều; ai vắng đã báo trước."
          },
          {
            "criterion": "Thái độ làm việc (CLO3)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Giữ thỏa thuận nhóm, tranh luận về việc chứ không về người."
          },
          {
            "criterion": "Ý kiến hữu ích (CLO1, CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Khái niệm dùng đúng, có phương án khác được cân nhắc thật."
          },
          {
            "criterion": "Đúng hạn (CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tám trang nộp theo lịch của kế hoạch nhóm; việc trễ được báo và xử lý."
          },
          {
            "criterion": "Chất lượng sản phẩm (CLO1, CLO5)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Vấn đề nêu bằng một câu có con số, lựa chọn có lý do, phần nhìn lại thẳng thắn."
          }
        ]
      },
      "estimatedMinutes": 480,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i08_channels",
      "moduleId": "obeh_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: Mô hình giao tiếp và chọn kênh",
      "summary": "Tin đi từ đầu người này sang đầu người kia ra sao, và khi nào nên gặp mặt, gọi điện hay nhắn tin.",
      "externalUrl": "https://www.youtube.com/watch?v=pdonXnPqad8",
      "contentText": "> Câu hỏi của bài: **tôi đã gửi thư rồi, sao họ vẫn làm sai?**\n\nHọc xong bài này, bạn mô tả mô hình giao tiếp, giải thích độ phong phú của kênh và chọn kênh hợp với tình huống *(CLO1, CLO5)*.\n\n## 1. Một tin nhắn đi qua mấy cửa?\n\nNgười gửi **mã hóa** ý nghĩ thành chữ, tin đi qua một **kênh**, người nhận **giải mã** theo hiểu biết của mình, rồi **phản hồi**. Trên đường có **nhiễu**: tiếng ồn, từ khó, bận, giận. Giao tiếp chỉ thành công khi ý ở hai đầu giống nhau, không phải khi tin đã được gửi đi.\n\nHai bên hiểu nhau dễ hơn khi có chung từ ngữ, chung kinh nghiệm về việc đang nói, và khi người gửi đã quen nói về nó.\n\n> [!EXAMPLE] Ví dụ 1: \"Làm bóng một chút\"\n> **Tình huống:** khách nói \"làm bóng một chút\". Quân ghi \"bóng\". Thợ sơn hiểu là bóng 90%, trong khi khách muốn mờ có ánh nhẹ, khoảng 30%.\n>\n> **Tính:** từ 30% lên 90% là lệch 60 điểm, chỉ vì mất ba chữ \"một chút thôi\".\n>\n> **Rút ra:** với điều khó tả, đừng dùng tính từ. Quân mang theo ba miếng gỗ mẫu và xin khách ký lên một miếng.\n\n\n## 2. Độ phong phú của kênh\n\n**Kênh phong phú** chở được nhiều dấu hiệu cùng lúc (lời, giọng, nét mặt), cho phản hồi ngay và điều chỉnh theo từng người. Gặp mặt giàu nhất, rồi tới gọi hình, điện thoại, tin nhắn, thư điện tử, thông báo dán tường.\n\n| Tình huống | Kênh nên dùng | Vì sao |\n| :--- | :--- | :--- |\n| Quen thuộc và rõ ràng | Tin nhắn, bảng | Nhanh, có thể xem lại |\n| Mới và mơ hồ | Gặp mặt, gọi hình | Cần hỏi đi hỏi lại |\n| Tin xấu, chuyện riêng | Gặp riêng | Cần sự hiện diện |\n| Cam kết, số liệu | Nói rồi viết lại | Tránh nhớ nhầm |\n\n> [!EXAMPLE] Ví dụ 2: Tổng công của một cuộc họp\n> **Dữ liệu:** Bảo định gọi 20 thợ dừng việc 30 phút để báo lịch nghỉ Tết. Cách khác là dán giấy và nhắn tin, mỗi người đọc 2 phút.\n>\n> **Tính:** họp: 20 × 30/60 = 10 giờ công. Giấy và tin: 20 × 2/60 = 0,67 giờ.\n>\n> **Rút ra:** lịch nghỉ là tin rõ ràng, nên kênh nghèo là đúng. Nhưng thông báo cắt giảm ca thì 10 giờ công lại rất đáng, vì mọi người cần được hỏi.\n\n\n> [!TIP] Đổi kênh sau ba lượt\n> Nếu một chuỗi tin nhắn đã qua ba lượt mà vẫn chưa rõ, hãy gọi. Gọi xong, gửi một dòng tóm tắt điều đã chốt.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Nhiều công ty Việt Nam bàn việc trong nhóm chat chung với hình vui và tin gia đình. Hãy tách một nhóm chỉ để chốt việc, và nói rõ ngoài giờ không cần trả lời.\n\n> [!WARNING] Lỗi hay gặp\n> Tưởng \"đã xem\" là \"đã hiểu\". Hãy xin phản hồi bằng nội dung: \"Bạn nói lại giúp mình ba việc cần làm nhé\".\n\n> Nguồn: mô hình giao tiếp và lý thuyết độ phong phú của kênh (Daft và Lengel) là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i08_barriers",
      "moduleId": "obeh_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Rào cản, văn hóa và giới trong giao tiếp",
      "summary": "Quá tải, lọc tin, biệt ngữ; vì sao \"để em xem lại\" có thể là \"không\"; và cách lắng nghe chủ động.",
      "externalUrl": "https://www.youtube.com/watch?v=5gn6ydjpR-0",
      "contentText": "> Câu hỏi của bài: **khi nhân viên nói \"dạ để em xem lại\", họ đang nói có hay nói không?**\n\nHọc xong bài này, bạn nhận ra các rào cản giao tiếp, đọc được ngữ cảnh văn hóa và dùng lắng nghe chủ động *(CLO1, CLO4, CLO6)*.\n\n## 1. Bốn rào cản hay gặp\n\n- **Lọc tin:** người dưới làm đẹp tin xấu trước khi báo lên. Mỗi tầng lọc một ít, đến giám đốc thì chỉ còn tin vui.\n- **Biệt ngữ:** từ nghề giúp đồng nghiệp nói nhanh, nhưng làm người ngoài lạc đường.\n- **Quá tải thông tin:** lượng tin vượt sức xử lý; việc quan trọng chìm giữa việc vặt.\n- **Khác biệt về nhận thức:** hai người nghe cùng câu nhưng dựa vào kinh nghiệm khác nhau (Chương 3).\n\n> [!EXAMPLE] Ví dụ 3: Tin xấu qua ba tầng\n> **Tình huống:** thợ nói: \"Chắc trễ 9 ngày\". Tổ trưởng báo: \"Có thể trễ khoảng một tuần\". Bảo báo: \"Hơi căng, bọn em đang cố\". Tường nghe: \"Ổn\".\n>\n> **Rút ra:** không ai nói dối. Tường thêm một câu hỏi cố định vào buổi họp sáng thứ hai: \"Đơn nào sẽ trễ, trễ mấy ngày?\" và cảm ơn người báo đầu tiên.\n\nTính quá tải cũng đơn giản như tính hàng tồn: nếu tin đến nhanh hơn tin được xử lý, chồng tin cứ cao lên.\n\n> [!EXAMPLE] Ví dụ 4: Hộp thư của Lụa\n> **Dữ liệu:** mỗi ngày Lụa nhận 60 tin, xử lý được 45. Trong đó 25 tin chỉ hỏi \"còn bao nhiêu ván?\".\n>\n> **Tính:** tồn đọng mỗi ngày 60 − 45 = 15 tin, sáu ngày là 90 tin. Dán bảng tồn kho ngay cửa thì còn 60 − 25 = 35 tin, dưới mức 45.\n>\n> **Rút ra:** giảm lượng tin đến thường rẻ hơn tăng tốc người đọc.\n\n\n## 2. Khi cùng một câu có hai nghĩa\n\nỞ văn hóa **ngữ cảnh cao** như Việt Nam, Nhật Bản, phần lớn ý nghĩa nằm ngoài lời: ai nói, nói lúc nào, im lặng bao lâu. Ở văn hóa **ngữ cảnh thấp** như Đức, Mỹ, ý nằm trong lời: \"không\" là \"không\". Đây là xu hướng của số đông, không phải nhãn dán cho từng người.\n\n| Câu nói | Có thể mang nghĩa | Cách hỏi lại nhẹ nhàng |\n| :--- | :--- | :--- |\n| \"Dạ để em xem lại\" | Khó làm được | \"Phần nào làm em lo nhất?\" |\n| \"Cũng được\" | Không thích lắm | \"Nếu được đổi một chỗ, bạn đổi gì?\" |\n| Im lặng | Không đồng ý hoặc đang nghĩ | \"Mình viết ra giấy hai phút nhé\" |\n\nVề giới: có ý kiến cho rằng nam hay nói để báo việc, nữ hay nói để giữ quan hệ. Khác biệt trung bình như vậy thường nhỏ hơn khác biệt giữa từng cá nhân, nên hãy hỏi chính người đó thích cách trao đổi nào. Điều đáng để ý hơn là ai bị ngắt lời và ý của ai bị bỏ qua trong cuộc họp.\n\n## 3. Nói cho rõ, nghe cho kỹ\n\nNgười nói: nghĩ từ chỗ đứng của người nghe, nhắc lại ý chính, chọn lúc họ rảnh, mô tả việc chứ không phán xét người. Người nghe đi qua ba bước **cảm nhận, đánh giá, đáp lại**: đừng ngắt lời, hoãn kết luận, rồi tóm lại bằng lời của mình.\n\n> [!TIP] Câu tóm lại\n> \"Nếu mình hiểu đúng thì bạn lo … vì …, đúng không?\" Chỉ một câu này đã sửa được phần lớn hiểu lầm.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Cách xưng hô anh, chị, em, chú vừa ấm áp vừa dựng bậc cao thấp. Khi cần ý kiến thẳng, có thể nói: \"Phần này mình xin mọi người góp ý như đồng nghiệp, không theo tuổi\".\n\n> [!WARNING] Lỗi hay gặp\n> Dùng \"ngữ cảnh cao\" làm cớ để không nói rõ việc quan trọng. Hạn, tiền và an toàn luôn cần nói thẳng và viết lại.\n\n> Nguồn: các rào cản giao tiếp, văn hóa ngữ cảnh cao và thấp của Hall là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i08_grapevine",
      "moduleId": "obeh_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.3: Giao tiếp toàn công ty và tin truyền miệng",
      "summary": "Không gian, trang nội bộ, lãnh đạo gặp trực tiếp; và cách tin đồn đi qua mạng lưới hỏi việc của Mộc Lan.",
      "externalUrl": "https://www.youtube.com/watch?v=zrjlutXNWq8",
      "contentText": "> Câu hỏi của bài: **tin đồn chạy nhanh hơn thông báo của giám đốc, vì sao?**\n\nHọc xong bài này, bạn thiết kế cách truyền tin cho cả công ty, đọc một mạng lưới trao đổi và phản ứng đúng với tin đồn *(CLO1, CLO4, CLO5)*.\n\n## 1. Ba con đường chính thức\n\n- **Không gian:** bàn trà chung, xưởng mẫu nhìn được từ phòng thiết kế. Không gian mở tăng trò chuyện nhưng cũng tăng ồn, nên cần cả góc yên tĩnh.\n- **Trang và nhóm nội bộ:** ai cũng tìm lại được, kể cả người làm ca tối.\n- **Lãnh đạo gặp trực tiếp:** đi một vòng xưởng, hỏi và nghe. Lợi lớn nhất là tin không bị lọc.\n\n## 2. Tin truyền miệng\n\n**Tin truyền miệng** là mạng trao đổi không chính thức. Nó nhanh, đi theo người quen nhau, thường đúng một phần, nhưng rơi rụng chi tiết và phóng đại phần giật gân. Nó mạnh nhất khi người ta **lo lắng** và **thiếu tin chính thức**.\n\n> [!EXAMPLE] Ví dụ 5: Tin đồn \"sắp bỏ xưởng\"\n> **Dữ liệu:** trong tệp advice_network.csv có 14 người. Tám người trong số đó hỏi việc Lụa; người thủ kho chỉ cần nói với tám người ấy là tin đã đi hơn nửa mạng.\n>\n> **Tính:** 8/13 = 62% số người còn lại nghe được chỉ sau một bước. Tường được 4 người hỏi, tức 4/13 = 31%.\n>\n> **Rút ra:** khi có tin quan trọng, hãy nói với Lụa sớm và nói đủ. Người nối mạng cần sự thật trước mọi người, để truyền cái đúng.\n\n\n## 3. Phản ứng với tin đồn\n\n> [!EXAMPLE] Ví dụ 6: Ba câu trong 24 giờ\n> **Tình huống:** Tường đang tìm hiểu máy 800 triệu đồng; tin đồn thành \"mua máy là đuổi 40 thợ\".\n>\n> **Rút ra:** Tường nói tại xưởng: \"Điều đã biết: công ty đang xem giá máy. Điều chưa biết: có mua không, sẽ quyết trước ngày 30. Điều tôi hứa: có kết quả thì xưởng nghe trước tiên, và hôm nay không ai bị cho nghỉ\".\n\nCấu trúc **đã biết, chưa biết, sẽ làm** giữ được lòng tin mà không phải hứa điều mình không chắc.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Mở advice_network.csv, đếm số người hỏi Bảo. Nếu chỉ báo tin cho Tường và Bảo thì tối đa bao nhiêu người nghe được sau một bước?\n2. Chọn kênh cho ba việc: báo đổi giờ ăn trưa; nói với một bạn rằng hồ sơ thăng chức chưa đạt; chốt màu sơn với khách. Giải thích.\n3. Viết thông báo ba câu \"đã biết, chưa biết, sẽ làm\" cho tin đồn \"lớp mình sẽ đổi lịch thi\".\n\n> [!NOTE] Đáp án\n> Câu 1: 4 người hỏi Bảo (W1, W2, W3, DL1) và 4 người khác hỏi Tường (Bảo, Quân, Ngân, Hà); trừ Bảo đã được báo, còn 3 + 4 = 7 người. Câu 2: tin nhắn hoặc bảng; gặp riêng; đưa mẫu cho xem rồi ký xác nhận. Câu 3: phải có điều chưa biết và thời điểm sẽ có câu trả lời.\n\n\n> [!TIP] Nói với người lo nhất trước\n> Trước khi đăng thông báo, hãy hỏi: \"Ai sẽ đọc câu này và mất ngủ?\" Gặp họ trước mười phút.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Ở xưởng, tin quan trọng thường ra từ bàn trà và bữa cơm. Một giám đốc ăn trưa cùng thợ mỗi tuần một lần nghe được nhiều hơn mười hộp thư góp ý.\n\n> [!WARNING] Lỗi hay gặp\n> Cấm bàn tán hoặc truy tìm người tung tin. Tin đồn chỉ chuyển sang chỗ bạn không nghe thấy.\n\n> Nguồn: đặc điểm của tin truyền miệng là kiến thức chung trong giáo trình; số liệu của Mộc Lan là dữ liệu mô phỏng, tính trực tiếp từ tệp.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i08_fc",
      "moduleId": "obeh_m08",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 8: Giao tiếp (6 thẻ)",
      "summary": "Khái niệm chính của Chương 8.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc08_1",
            "front": "Mã hóa và giải mã",
            "back": "Đổi ý nghĩ thành lời, và đổi lời thành ý nghĩ."
          },
          {
            "id": "obeh_fc08_2",
            "front": "Độ phong phú của kênh",
            "back": "Khả năng chở nhiều dấu hiệu và cho phản hồi ngay; gặp mặt là cao nhất."
          },
          {
            "id": "obeh_fc08_3",
            "front": "Lọc tin",
            "back": "Làm đẹp hoặc bỏ bớt tin xấu khi báo lên."
          },
          {
            "id": "obeh_fc08_4",
            "front": "Quá tải thông tin",
            "back": "Lượng tin đến vượt sức xử lý."
          },
          {
            "id": "obeh_fc08_5",
            "front": "Văn hóa ngữ cảnh cao",
            "back": "Nhiều ý nghĩa nằm ngoài lời nói."
          },
          {
            "id": "obeh_fc08_6",
            "front": "Tin truyền miệng",
            "back": "Mạng trao đổi không chính thức, mạnh khi lo lắng và thiếu tin."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i08_quiz",
      "moduleId": "obeh_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 8: Giao tiếp (6 câu • 10 phút)",
      "summary": "Sáu câu về kênh, rào cản, văn hóa và tin đồn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q08_1",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi ngày 80 tin đến, xử lý được 65. Cách nào làm hết tồn đọng tăng thêm?",
            "options": [
              {
                "id": "a",
                "text": "Công khai thông tin hay được hỏi, bớt 20 tin mỗi ngày"
              },
              {
                "id": "b",
                "text": "Nhắc mọi người đọc nhanh hơn 10%"
              },
              {
                "id": "c",
                "text": "Bớt 10 tin mỗi ngày"
              },
              {
                "id": "d",
                "text": "Đánh dấu mọi tin là khẩn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "80 − 20 = 60, dưới mức 65. Đọc nhanh hơn 10% chỉ xử lý được 71,5, bớt 10 tin vẫn còn 70: cả hai đều chưa đủ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "obeh_q08_2",
            "type": "SINGLE_CHOICE",
            "content": "Báo cho một nhân viên rằng họ bị chuyển bộ phận, việc này khá nhạy cảm. Chọn kênh nào?",
            "options": [
              {
                "id": "a",
                "text": "Nhóm chat của cả phòng"
              },
              {
                "id": "b",
                "text": "Gặp riêng, rồi gửi văn bản xác nhận"
              },
              {
                "id": "c",
                "text": "Thông báo dán ở cửa"
              },
              {
                "id": "d",
                "text": "Thư điện tử gửi cuối ngày thứ sáu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tin mới, nặng cảm xúc cần kênh phong phú để hỏi đáp; văn bản sau đó giữ lại chi tiết.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "obeh_q08_3",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên báo \"cũng tạm ổn\" trong khi dự án đang trễ hai tuần. Đây là rào cản nào?",
            "options": [
              {
                "id": "a",
                "text": "Biệt ngữ"
              },
              {
                "id": "b",
                "text": "Quá tải thông tin"
              },
              {
                "id": "c",
                "text": "Lọc tin"
              },
              {
                "id": "d",
                "text": "Tiếng ồn trong xưởng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Người báo làm nhẹ tin xấu khi gửi lên cấp trên.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "obeh_q08_4",
            "type": "SINGLE_CHOICE",
            "content": "Đối tác Đức viết: \"Đề xuất này không dùng được\". Nhóm Việt Nam thấy bị xúc phạm. Phân tích nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Người Đức nào cũng thô lỗ, nên đổi đối tác"
              },
              {
                "id": "b",
                "text": "Đối tác muốn hủy hợp đồng"
              },
              {
                "id": "c",
                "text": "Nhóm Việt Nam nên trả lời gay gắt tương tự"
              },
              {
                "id": "d",
                "text": "Có thể đó là cách nói thẳng về việc; hãy hỏi phần nào không dùng được và vì sao"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ngữ cảnh thấp đặt ý trong lời và tách việc khỏi người; hỏi thêm vừa kiểm tra giả thuyết ấy vừa tiến việc lên.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "obeh_q08_5",
            "type": "SINGLE_CHOICE",
            "content": "Tin truyền miệng mạnh nhất khi nào?",
            "options": [
              {
                "id": "a",
                "text": "Khi công ty thông báo đều mỗi tuần"
              },
              {
                "id": "b",
                "text": "Khi mọi người lo lắng và thiếu tin chính thức"
              },
              {
                "id": "c",
                "text": "Khi công việc quen thuộc và yên ổn"
              },
              {
                "id": "d",
                "text": "Khi ai cũng được trả lương cao"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tin đồn lấp khoảng trống thông tin về điều khiến người ta bất an.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "obeh_q08_6",
            "type": "SINGLE_CHOICE",
            "content": "Bạn hay ngắt lời khi nghe bạn cùng nhóm. Bước tự sửa nào cụ thể nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đợi họ dứt lời, tóm lại một câu rồi mới nêu ý mình, và nhờ một bạn đếm giúp trong hai tuần"
              },
              {
                "id": "b",
                "text": "Tự nhủ sẽ nghe tốt hơn"
              },
              {
                "id": "c",
                "text": "Im lặng trong mọi cuộc họp"
              },
              {
                "id": "d",
                "text": "Giải thích rằng tính mình vốn vậy"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Có hành vi thay thế, có thước đo và có thời hạn thì mới biết mình đang tiến bộ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i08_talk",
      "moduleId": "obeh_m08",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Thuyết trình về một vấn đề hành vi",
      "summary": "Tuần 5: trình bày 15 phút về một vấn đề thật ở một tổ chức nhóm tiếp cận được, có bằng chứng và đề xuất 30 ngày.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Khi chuẩn bị, nhóm được dùng AI để kiểm tra chính tả và gợi ý bố cục, nhưng mọi con số và trích dẫn phải do nhóm tự tra lại. Trang chiếu cuối ghi rõ AI đã giúp việc gì.\n\n## Yêu cầu\n\nNhóm trình bày **15 phút** ở tuần 5, thêm 5 phút hỏi đáp, về **một vấn đề hành vi trong một tổ chức thật** mà nhóm tiếp cận được: câu lạc bộ, quán cà phê, công ty của người quen *(CLO1, CLO2, CLO4)*. Dùng kiến thức của Chương 1 đến 8. Nếu vấn đề chạm tới văn hóa hoặc xung đột, đọc trước Bài 12.4 và 10.1.\n\n1. **Vấn đề (3 phút):** một câu có con số, và một người thật bị ảnh hưởng (đã đổi tên).\n2. **Giải thích (5 phút):** hai khái niệm của khóa học, và một cách giải thích khác mà nhóm đã loại bỏ.\n3. **Bằng chứng (4 phút):** ít nhất 5 cuộc trò chuyện hoặc một khảo sát nhỏ, nói rõ giới hạn.\n4. **Đề xuất (3 phút):** một việc làm được trong 30 ngày, và cách biết nó có tác dụng.\n\nXin phép tổ chức trước khi hỏi người của họ, và không nêu tên ai trên trang chiếu.\n\n> [!TIP] Mở bằng một cảnh\n> \"Bảy giờ tối, quán đông, và bạn nhân viên mới đứng khóc trong bếp.\" Một cảnh thật kéo người nghe vào nhanh hơn trang mục lục.\n\n> [!WARNING] Kết luận về cả công ty từ hai người quen\n> Nói \"hai người chúng tôi gặp cho biết\", đừng nói \"nhân viên ở đây đều\".",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức (CLO4)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Mỗi trang một ý, chữ đủ to, không nêu tên người thật."
          },
          {
            "criterion": "Nội dung (CLO1, CLO2, CLO4)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Vấn đề có con số, hai khái niệm giải thích đúng, một cách giải thích khác bị loại có lý do, đề xuất làm được."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật (CLO4)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Hình, bảng hoặc đoạn đóng vai ngắn giúp người nghe hiểu nhanh hơn."
          },
          {
            "criterion": "Kỹ năng trình bày (CLO4)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Mở bằng một cảnh thật, nhìn người nghe, trả lời thẳng câu hỏi."
          },
          {
            "criterion": "Thời gian (CLO3)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đúng 15 phút, chênh lệch không quá 1 phút; mọi thành viên đều nói."
          }
        ]
      },
      "estimatedMinutes": 300,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i09_power",
      "moduleId": "obeh_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.1: Quyền lực sinh ra từ sự phụ thuộc",
      "summary": "Vì sao một người thủ kho có thể mạnh hơn trưởng phòng, và bốn điều kiện biến nguồn lực thành quyền lực.",
      "externalUrl": "https://www.youtube.com/watch?v=uXwUMcPHcXA",
      "contentText": "> Câu hỏi của bài: **ở nơi bạn làm hoặc học, ai không có chức vụ mà mọi việc đều phải qua người đó?**\n\nHọc xong bài này, bạn giải thích quyền lực dưới góc nhìn phụ thuộc, dùng bốn điều kiện để so quyền lực của hai người và phân biệt quyền lực với ảnh hưởng *(CLO1, CLO4)*.\n\n## 1. Quyền lực là khả năng, chưa phải hành động\n\n**Quyền lực** là khả năng ảnh hưởng tới người khác. Nó tồn tại khi bên kia **tin rằng mình phụ thuộc** vào bạn để có một thứ họ cần. **Ảnh hưởng** là lúc khả năng ấy được dùng. Quyền lực thường đến từ chức vụ, khả năng thưởng, khả năng phạt, chuyên môn và sự quý mến (khóa Nghệ thuật lãnh đạo bàn kỹ năm nguồn này). Ở đây ta hỏi câu khác: vì sao cùng một nguồn mà người này mạnh, người kia yếu?\n\nBên yếu hơn vẫn có **quyền lực đối trọng**: thợ giỏi có thể nghỉ việc, khách có thể đổi chỗ mua. Quan hệ kéo dài được là nhờ cả hai bên đều cần nhau.\n\n## 2. Bốn điều kiện nhân quyền lực lên\n\n| Điều kiện | Câu hỏi | Làm sao tăng một cách chính đáng |\n| :--- | :--- | :--- |\n| **Khó thay thế** | Có ai khác làm được không? | Học kỹ năng hiếm mà công ty cần |\n| **Trung tâm** | Nghỉ một ngày thì bao nhiêu người kẹt, nhanh cỡ nào? | Nhận việc nối nhiều bộ phận |\n| **Được nhìn thấy** | Người khác có biết bạn làm được gì không? | Trình bày kết quả, chia sẻ cách làm |\n| **Quyền tự quyết** | Được quyết đến đâu mà không phải xin? | Xin một phạm vi rõ và làm tốt trong đó |\n\n> [!EXAMPLE] Ví dụ 1: Lụa nghỉ ốm ba ngày\n> **Tình huống:** khi Lụa nghỉ, 8 người hay hỏi việc không biết ván nằm ở đâu. Xưởng đứng 5 giờ trong ngày đầu, với một tổ 6 người chờ. Tường đi công tác một tuần thì không ai phải chờ.\n>\n> **Tính:** 6 × 5 = 30 giờ công mất trong một ngày.\n>\n> **Rút ra:** Lụa khó thay và rất trung tâm nên có quyền lực thật dù không có chức. Với công ty đây cũng là rủi ro: hãy vẽ sơ đồ kho và tập cho người thứ hai, đồng thời ghi nhận công của Lụa bằng chức danh và lương.\n\n\n> [!EXAMPLE] Ví dụ 2: Cùng giỏi phần mềm, hai số phận\n> **Tình huống:** hai người đều vẽ 3D giỏi. Người thứ nhất làm âm thầm, ai hỏi mới nói. Người thứ hai mỗi tháng trình bày 10 phút một mẫu đã giúp giảm lỗi.\n>\n> **Rút ra:** năng lực bằng nhau, nhưng quyền lực chuyên môn chỉ hiện ra khi người khác biết đến nó. Trình bày kết quả không phải là khoe khoang khi nó giúp người nghe làm tốt hơn.\n\n## 3. Quyền lực làm gì với người có nó?\n\nNgười thấy mình có quyền thường chủ động hơn, nhưng cũng dễ bớt để ý tới người khác, tin vào khuôn mẫu và quá tự tin. Vì thế nơi có quyền lực cần có người được phép nói \"không\": một phó giám đốc, một hội đồng, một kênh góp ý thật.\n\n> [!TIP] Bài kiểm tra ngày vắng mặt\n> Hỏi: \"Nếu tôi nghỉ một tuần, ai sẽ gọi tôi, về chuyện gì?\" Danh sách ấy cho bạn biết quyền lực của mình nằm ở đâu, và chỗ nào nên dạy lại cho người khác.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Trong công ty gia đình, người có quyền thật có khi là vợ hoặc mẹ của giám đốc, dù không có tên trong sơ đồ. Người mới nên quan sát ai được hỏi trước khi việc được chốt.\n\n> [!WARNING] Lỗi hay gặp\n> Giữ kín kiến thức để thành người không thể thiếu. Cách này cho quyền lực ngắn hạn, nhưng bạn cũng không thể được thăng chức vì không ai thay được bạn.\n\n> Nguồn: mô hình quyền lực dựa trên phụ thuộc và các điều kiện đi kèm là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i09_networks",
      "moduleId": "obeh_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.2: Quyền lực của mạng lưới quan hệ",
      "summary": "Bậc vào, cầu nối và lỗ hổng cấu trúc, đo trên mạng lưới hỏi việc 14 người của Mộc Lan.",
      "externalUrl": "https://www.youtube.com/watch?v=zRS0mCPlcwA",
      "contentText": "> Câu hỏi của bài: **quen 200 người trong cùng một nhóm hay quen 20 người ở 10 nhóm khác nhau, bên nào có lợi hơn?**\n\nHọc xong bài này, bạn đọc sơ đồ mạng lưới, tính bậc vào và mật độ, nhận ra người cầu nối và dùng kết quả để đề xuất việc quản lý *(CLO1, CLO4, CLO5)*.\n\n## 1. Vì sao quan hệ là nguồn lực?\n\nĐề cương gọi phần này là \"sức mạnh của mạng xã hội\". Ở đây đó là **mạng lưới quan hệ** giữa người với người, không phải ứng dụng trên điện thoại. Mạng lưới đem lại ba thứ: **thông tin** sớm hơn, **sự nhìn thấy** nhiều hơn, và **uy tín** mượn từ người quen.\n\n**Quan hệ mạnh** (bạn thân) cho sự giúp đỡ nhiệt tình nhưng thường biết những điều bạn đã biết. **Quan hệ yếu** (quen sơ) hay mang tới tin mới, vì họ sống ở vòng khác. **Lỗ hổng cấu trúc** là khoảng trống giữa hai nhóm không nói chuyện với nhau; người đứng giữa có lợi thế.\n\n## 2. Đo mạng lưới của Mộc Lan\n\nHà hỏi 14 người: \"Khi gặp vướng mắc, bạn thường hỏi ai?\" Kết quả là 22 mũi tên trong [advice_network.csv](https://staging-store.vneconomics.com/assets/obeh01/advice_network.csv).\n\n| Người | Chức vụ | Số người hỏi | Chỉ số cầu nối |\n| :--- | :--- | ---: | ---: |\n| Lụa | Thủ kho | 8 | 34,0 |\n| Tường | Giám đốc | 4 | 16,7 |\n| Bảo | Quản đốc xưởng | 4 | 13,8 |\n| Quân | Trưởng nhóm bán hàng | 3 | 5,8 |\n| Ngân | Trưởng nhóm thiết kế | 2 | 15,3 |\n\n**Số người hỏi** là bậc vào: bao nhiêu mũi tên chỉ tới. **Chỉ số cầu nối** đếm số lần một người nằm trên đường ngắn nhất giữa hai người khác. **Mật độ** là tỷ lệ mối quan hệ có thật trên tổng số có thể có.\n\n> [!EXAMPLE] Ví dụ 3: Người quan trọng nhất không có chức\n> **Dữ liệu:** 14 người, 22 mũi tên; số mũi tên có thể có là 14 × 13 = 182.\n>\n> **Tính:** mật độ 22/182 = 0,12. Lụa được 8 trong 13 người còn lại hỏi, gấp đôi Tường; chỉ số cầu nối 34,0 cũng gấp đôi 16,7.\n>\n> **Rút ra:** bỏ Lụa ra, mạng vẫn chưa đứt, nhưng nhiều người phải đi vòng xa hơn. Công ty đang dựa vào một người mà sơ đồ tổ chức không hề nhắc tới.\n\n\n> [!EXAMPLE] Ví dụ 4: Ngân: ít người hỏi mà vẫn mạnh\n> **Dữ liệu:** chỉ 2 người hỏi Ngân, ít hơn Quân (3), nhưng chỉ số cầu nối 15,3 cao hơn hẳn 5,8.\n>\n> **Rút ra:** hai thiết kế viên chỉ có đường ra ngoài qua Ngân. Đứng ở lỗ hổng cấu trúc cho Ngân quyền lực, và cũng đặt lên Ngân gánh nặng: mọi hiểu lầm giữa thiết kế và xưởng đều dồn về đây.\n\n## 3. Ba việc Hà đề xuất\n\n1. Mời Lụa vào nhóm giảm đơn trễ và trả phụ cấp cho việc hướng dẫn.\n2. Cho một thợ và một thiết kế viên đổi chỗ hai buổi mỗi tháng để có thêm đường nối thứ hai.\n3. Hỏi lại câu hỏi ấy sau sáu tháng, và chỉ công bố kết quả gộp.\n\n> [!TIP] Bữa trà với người lạ\n> Mỗi tháng gặp một người ở bộ phận hoặc ngành khác trong 20 phút, hỏi họ đang lo điều gì. Sau một năm bạn có 12 quan hệ yếu đáng giá.\n\n> [!NOTE] Góc nhìn Việt Nam\n> \"Nhất thân, nhì quen\" thường bị hiểu là chạy chọt. Mạng lưới chính đáng khác ở chỗ: bạn đem lại giá trị cho cả hai bên, và người ngoài biết cũng không phải giấu.\n\n> [!WARNING] Lỗi hay gặp\n> Đăng sơ đồ mạng lưới có tên từng người lên bảng tin. Người ít được hỏi sẽ xấu hổ, và lần sau không ai trả lời thật.\n\n> Nguồn: quan hệ mạnh và yếu (Granovetter), lỗ hổng cấu trúc (Burt) là kiến thức chung; số liệu của Mộc Lan là dữ liệu mô phỏng, tính trực tiếp từ tệp.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i09_politics",
      "moduleId": "obeh_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.3: Ảnh hưởng và chính trị công sở",
      "summary": "Phản ứng của người bị ảnh hưởng, khi nào thành chính trị công sở, bốn câu hỏi thử và cách quản lý giảm nó.",
      "externalUrl": "https://www.youtube.com/watch?v=1Bm8NssPBmM",
      "contentText": "> Câu hỏi của bài: **vận động ủng hộ cho ý tưởng của mình là bình thường hay là \"chơi chính trị\"?**\n\nHọc xong bài này, bạn dự đoán ba phản ứng trước một cách ảnh hưởng, phân biệt ảnh hưởng chính đáng với chính trị công sở và đề xuất cách giảm chính trị *(CLO1, CLO4, CLO5)*.\n\n## 1. Người ta phản ứng thế nào?\n\nKhi bạn tìm cách ảnh hưởng, người kia có thể **kháng cự**, **làm theo cho xong**, hoặc **cam kết**. Cách cứng (ra lệnh, gây sức ép, lập phe) thường cho hai kết quả đầu; cách mềm (thuyết phục bằng lý lẽ, hỏi ý kiến, làm gương) dễ đưa tới kết quả thứ ba. Danh sách đầy đủ các cách ảnh hưởng có trong khóa Nghệ thuật lãnh đạo; ở đây ta quan tâm điều kiện dùng.\n\n> [!EXAMPLE] Ví dụ 5: Ba cách để xưởng đeo kính\n> **Dữ liệu:** tháng đầu Bảo ra lệnh: 110 thợ, 35 người đeo. Tháng sau Bảo mời thợ cả chọn mẫu kính không mờ và tự mình đeo suốt ca: 97 người đeo.\n>\n> **Tính:** 35/110 = 32% lên 97/110 = 88%.\n>\n> **Rút ra:** ra lệnh nhận được sự đối phó; được chọn và được thấy sếp làm gương thì có cam kết. Với việc nguy hiểm tức thời, Bảo vẫn phải ra lệnh ngay.\n\n\n## 2. Khi nào thành chính trị công sở?\n\n**Chính trị công sở** là hành vi mà người khác thấy là vụ lợi, hại người khác hoặc hại công ty. Nó nằm ở cách nhìn, nên hãy thử bằng bốn câu:\n\n1. Việc này có lợi cho công ty không, hay chỉ lợi cho tôi?\n2. Tôi có dám kể công khai cách mình làm không?\n3. Có ai bị tước quyền được biết hoặc được nói không?\n4. Nếu ai cũng làm như tôi thì nơi này sẽ ra sao?\n\n> [!EXAMPLE] Ví dụ 6: Cùng là vận động, khác nhau ở đâu?\n> **Tình huống:** Ngân gặp từng trưởng nhóm trước cuộc họp để nghe lo ngại và sửa đề xuất. Một người khác nhắn riêng: \"Đừng cho Quân biết, chiều nay mình cứ thống nhất với nhau trước\".\n>\n> **Rút ra:** cách của Ngân qua cả bốn câu. Cách kia rớt câu 2 và câu 3: phải giấu và loại người liên quan ra ngoài.\n\n## 3. Quản lý giảm chính trị ra sao?\n\nChính trị nở rộ khi **nguồn lực khan hiếm**, **tiêu chí mơ hồ** và **thay đổi mà không có thông tin**. Vì vậy: viết rõ cách chia thưởng và thăng chức, báo tin sớm, đừng thưởng cho người kể xấu, và làm gương.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. So quyền lực của Lụa và Quân theo bốn điều kiện ở Bài 9.1. Ai mạnh hơn ở điều kiện nào?\n2. Vẽ mạng \"hỏi bài\" của nhóm bạn 6 đến 8 người, tính bậc vào và mật độ. Ai là cầu nối?\n3. Nhớ lại một lần bạn vận động người khác. Thử bằng bốn câu hỏi ở trên.\n\n> [!NOTE] Đáp án\n> Câu 1: Lụa mạnh ở \"khó thay\" và \"trung tâm\"; Quân mạnh ở \"được nhìn thấy\" (gặp khách, doanh số ai cũng biết) và \"tự quyết\" (được báo giá). Câu 2: với 7 người, số mũi tên có thể có là 7 × 6 = 42; nếu có 10 mũi tên thì mật độ là 0,24. Câu 3: điểm mấu chốt là bạn có dám kể công khai không.\n\n\n> [!TIP] Báo trước cho người sẽ phản đối\n> Đem đề xuất tới người khó tính nhất trước cuộc họp và hỏi \"Điều gì sẽ làm việc này hỏng?\". Bạn sửa được lỗi, và họ ít có lý do phản đối vì bị bất ngờ.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Biếu quà dịp Tết là phong tục, nhưng quà lớn cho người đang chấm thầu hoặc xét thăng chức là chuyện khác. Đặt sẵn mức giá trị tối đa để ai cũng dễ từ chối.\n\n> [!WARNING] Lỗi hay gặp\n> Tuyên bố \"tôi không quan tâm chính trị\" rồi thôi tìm hiểu ai cần được nghe. Ý tưởng tốt vẫn cần người ủng hộ.\n\n> Nguồn: các phản ứng trước ảnh hưởng và nguyên nhân của chính trị công sở là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i09_fc",
      "moduleId": "obeh_m09",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 9: Quyền lực và ảnh hưởng (6 thẻ)",
      "summary": "Khái niệm chính của Chương 9.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc09_1",
            "front": "Quyền lực",
            "back": "Khả năng ảnh hưởng, có từ việc người khác tin rằng họ phụ thuộc vào bạn."
          },
          {
            "id": "obeh_fc09_2",
            "front": "Quyền lực đối trọng",
            "back": "Quyền lực của bên yếu hơn, giữ cho quan hệ tiếp tục."
          },
          {
            "id": "obeh_fc09_3",
            "front": "Trung tâm",
            "back": "Số người bị ảnh hưởng và tốc độ bị ảnh hưởng khi bạn vắng mặt."
          },
          {
            "id": "obeh_fc09_4",
            "front": "Quan hệ yếu",
            "back": "Người quen sơ, hay đem tới thông tin mới."
          },
          {
            "id": "obeh_fc09_5",
            "front": "Lỗ hổng cấu trúc",
            "back": "Khoảng trống giữa hai nhóm không trao đổi; người nối có lợi thế."
          },
          {
            "id": "obeh_fc09_6",
            "front": "Chính trị công sở",
            "back": "Hành vi bị xem là vụ lợi, gây hại cho người khác hoặc cho công ty."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i09_quiz",
      "moduleId": "obeh_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 9: Quyền lực và ảnh hưởng (6 câu • 10 phút)",
      "summary": "Sáu câu về nguồn gốc quyền lực, mạng lưới và chính trị công sở.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q09_1",
            "type": "SINGLE_CHOICE",
            "content": "Một mạng 10 người có 27 mũi tên hỏi việc. Mật độ là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,27"
              },
              {
                "id": "b",
                "text": "0,60"
              },
              {
                "id": "c",
                "text": "0,30"
              },
              {
                "id": "d",
                "text": "2,70"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Số mũi tên có thể có là 10 × 9 = 90; 27/90 = 0,30.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "obeh_q09_2",
            "type": "SINGLE_CHOICE",
            "content": "Chỉ một nhân viên biết sửa phần mềm đơn hàng, và cả công ty kẹt sau 10 phút nếu phần mềm hỏng. Người này mạnh ở hai điều kiện nào?",
            "options": [
              {
                "id": "a",
                "text": "Khó thay thế và trung tâm"
              },
              {
                "id": "b",
                "text": "Được nhìn thấy và quyền tự quyết"
              },
              {
                "id": "c",
                "text": "Quyền tự quyết và tuổi tác"
              },
              {
                "id": "d",
                "text": "Chức vụ và lương"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không ai khác làm được là khó thay; nhiều người kẹt rất nhanh là trung tâm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "obeh_q09_3",
            "type": "SINGLE_CHOICE",
            "content": "Người X được 9 người hỏi nhưng tất cả ở cùng một tổ. Người Y được 3 người hỏi, thuộc 3 bộ phận không nói chuyện với nhau. Nhận xét nào hợp lý?",
            "options": [
              {
                "id": "a",
                "text": "X chắc chắn mạnh hơn ở mọi mặt vì 9 lớn hơn 3"
              },
              {
                "id": "b",
                "text": "Y có thể có lợi thế thông tin mới nhờ đứng ở lỗ hổng cấu trúc"
              },
              {
                "id": "c",
                "text": "Hai người như nhau vì đều được hỏi"
              },
              {
                "id": "d",
                "text": "Y không có quyền lực vì ít người hỏi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bậc vào chỉ là một thước đo; vị trí cầu nối giữa các nhóm tách rời đem lại thông tin mà người khác không có.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "obeh_q09_4",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi nào dễ là chính trị công sở nhất?",
            "options": [
              {
                "id": "a",
                "text": "Gặp từng người để nghe lo ngại rồi sửa đề xuất"
              },
              {
                "id": "b",
                "text": "Trình bày số liệu cho cả phòng"
              },
              {
                "id": "c",
                "text": "Hỏi sếp về tiêu chí thăng chức"
              },
              {
                "id": "d",
                "text": "Rủ vài người thống nhất trước và dặn đừng cho người liên quan biết"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phải giấu và loại người liên quan ra ngoài là hai dấu hiệu rõ nhất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "obeh_q09_5",
            "type": "SINGLE_CHOICE",
            "content": "Muốn giảm chính trị quanh việc chia thưởng, bước nào nên làm trước?",
            "options": [
              {
                "id": "a",
                "text": "Giữ kín mức thưởng của mọi người"
              },
              {
                "id": "b",
                "text": "Thưởng cho ai báo cáo người vận động"
              },
              {
                "id": "c",
                "text": "Bỏ thưởng cho năm nay"
              },
              {
                "id": "d",
                "text": "Công bố tiêu chí và cách tính trước khi bắt đầu quý"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tiêu chí mơ hồ là đất cho chính trị; nói rõ từ đầu làm vận động ngầm mất tác dụng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "obeh_q09_6",
            "type": "SINGLE_CHOICE",
            "content": "Bên yếu hơn vẫn giữ được gì trong quan hệ quyền lực?",
            "options": [
              {
                "id": "a",
                "text": "Quyền ra lệnh"
              },
              {
                "id": "b",
                "text": "Không có gì cả"
              },
              {
                "id": "c",
                "text": "Quyền lực đối trọng"
              },
              {
                "id": "d",
                "text": "Quyền sở hữu công ty"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bên mạnh cũng cần bên yếu ở mức nào đó, nên quan hệ mới tiếp tục.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i10_types",
      "moduleId": "obeh_m10",
      "itemType": "ARTICLE",
      "title": "Bài 10.1: Cãi về việc và cãi về người",
      "summary": "Xung đột nhiệm vụ, xung đột quan hệ, và những nghiên cứu không hẳn đồng ý với nhau về lợi ích của tranh luận.",
      "externalUrl": "https://www.youtube.com/watch?v=XYKPoK017EM",
      "contentText": "> Câu hỏi của bài: **nhóm không bao giờ cãi nhau là nhóm tốt hay là nhóm sợ nói?**\n\nHọc xong bài này, bạn phân biệt xung đột nhiệm vụ với xung đột quan hệ, đọc nghiên cứu một cách thận trọng và giữ cho tranh luận không biến thành hằn học *(CLO1, CLO4)*.\n\n## 1. Xung đột là gì?\n\n**Xung đột** là quá trình trong đó một bên thấy lợi ích của mình đang bị bên kia cản trở hoặc làm hại. Chữ quan trọng là \"thấy\": chưa ai làm gì sai, xung đột đã có thể bắt đầu trong đầu.\n\n| | Xung đột nhiệm vụ | Xung đột quan hệ |\n| :--- | :--- | :--- |\n| Nói về | Ý tưởng, cách làm | Tính cách, động cơ |\n| Câu tiêu biểu | \"Khóa bản vẽ trước 5 ngày có đủ không?\" | \"Bên thiết kế lúc nào chẳng ẩu\" |\n| Cảm giác sau đó | Mệt nhưng rõ hơn | Mệt và muốn tránh mặt |\n\n> [!EXAMPLE] Ví dụ 1: Một câu nói lật cuộc họp\n> **Tình huống:** Bảo nói: \"Bản vẽ này không đóng được với ván 17 mm\". Ngân đang trả lời về độ dày thì Bảo thêm: \"Mà em mới lên chức, biết gì về xưởng\". Từ đó không ai còn bàn về ván.\n>\n> **Rút ra:** câu đầu là xung đột nhiệm vụ và rất quý: nó chặn được một mẻ gỗ hỏng. Câu thứ hai biến nó thành xung đột quan hệ. Hà kéo lại: \"Quay về ván 17 mm nhé, sai ở khớp nào?\"\n\n## 2. Nghiên cứu nói gì, và nói tới đâu?\n\nNhiều sách dạy rằng xung đột nhiệm vụ tốt, xung đột quan hệ xấu. Các tổng hợp nghiên cứu thận trọng hơn:\n\n- De Dreu và Weingart (2003): **cả hai loại** đều đi kèm kết quả nhóm kém hơn.\n- De Wit và cộng sự (2012), 116 nghiên cứu với 8.880 nhóm: xung đột quan hệ đi kèm kết quả xấu; xung đột nhiệm vụ thì không rõ như vậy, và khá hơn khi nó **không dính** với xung đột quan hệ.\n- Yuan và cộng sự (2026): cả bốn loại (nhiệm vụ, quan hệ, quy trình, địa vị) đều liên hệ ngược với hiệu quả nhóm, nhưng dao động rất lớn giữa các nghiên cứu.\n\nVậy đừng cố tạo thêm cãi vã. Điều cần giữ là **quyền được nói khác** và **cách nói không chạm tới người**.\n\n> [!EXAMPLE] Ví dụ 2: Đếm câu trong biên bản\n> **Dữ liệu:** Hà nghe lại cuộc họp 40 phút và đếm 50 câu bất đồng: 30 câu về việc, 20 câu về người. Sau khi thống nhất quy tắc \"nói về tủ, không nói về nhau\", cuộc họp sau có 36 câu bất đồng, 4 câu về người.\n>\n> **Tính:** tỷ lệ câu về người: 20/50 = 40% còn 4/36 = 11%. Số câu về việc: 30 và 32.\n>\n> **Rút ra:** bất đồng về việc không giảm, chỉ có phần đau lòng giảm.\n\n\n> [!TIP] Đổi \"bạn\" thành \"bản vẽ\"\n> Trước khi nói, đổi chủ ngữ: từ \"Bạn vẽ sai\" sang \"Bản vẽ này lệch ở khớp trái\". Nội dung giữ nguyên, sức nóng giảm hẳn.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Nhiều người coi góp ý trước đám đông là làm mất mặt. Hãy thử vòng góp ý bằng giấy, hoặc nói riêng trước rồi mới đưa ra họp với lời cảm ơn người đã phát hiện.\n\n> [!WARNING] Lỗi hay gặp\n> Mừng vì nhóm im lặng. Im lặng có thể là đồng thuận, cũng có thể là mọi người đã thôi hy vọng được nghe.\n\n> Nguồn: tóm tắt nghiên cứu De Dreu & Weingart (2003), Task versus Relationship Conflict, Team Performance, and Team Member Satisfaction, Journal of Applied Psychology; de Wit, Greer & Jehn (2012), The Paradox of Intragroup Conflict, Journal of Applied Psychology; Yuan et al. (2026), The Paradox of Team Conflict Revisited, Journal of Applied Psychology, đọc qua Consensus; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i10_sources",
      "moduleId": "obeh_m10",
      "itemType": "ARTICLE",
      "title": "Bài 10.2: Tìm nguyên nhân nằm trong cách tổ chức",
      "summary": "Sáu nguồn xung đột, chọn cách ứng xử theo tình huống, và sửa cơ cấu thay vì chỉ khuyên người ta hòa nhã.",
      "externalUrl": "https://www.youtube.com/watch?v=SO2yYy9ODv4",
      "contentText": "> Câu hỏi của bài: **thay cả hai trưởng nhóm mà bán hàng và xưởng vẫn cãi nhau, vậy lỗi ở đâu?**\n\nHọc xong bài này, bạn chẩn đoán sáu nguồn xung đột trong cơ cấu, chọn cách ứng xử hợp tình huống và đề xuất cách sửa cơ cấu *(CLO1, CLO4, CLO5)*.\n\n## 1. Quá trình xung đột\n\nXung đột đi theo vòng: **nguồn gốc** → **cảm nhận và cảm xúc** → **hành vi thấy được** → **kết quả**, và kết quả lại thành nguồn gốc mới. Chuyện cãi nhau bạn thấy chỉ là phần thứ ba.\n\n| Nguồn | Ở Mộc Lan | Cách sửa cơ cấu |\n| :--- | :--- | :--- |\n| **Mục tiêu trái nhau** | Bán hàng thưởng theo số đơn, xưởng thưởng theo đơn đúng hẹn | Đặt mục tiêu chung: đơn đúng hẹn |\n| **Khác biệt nền tảng** | Thiết kế viên trẻ, thợ lớn tuổi | Đổi chỗ làm vài buổi, làm mẫu chung |\n| **Phụ thuộc nhau** | Mọi bản sửa đều chặn xưởng | Có kho đệm, khóa bản vẽ |\n| **Nguồn lực khan hiếm** | Hai tổ dùng một máy cưa | Xếp lịch hoặc mua thêm |\n| **Quy định mơ hồ** | Không rõ ai được nhận đơn gấp | Viết quy định một trang |\n| **Giao tiếp kém** | Chỉ nói chuyện khi có lỗi | Họp 15 phút mỗi thứ hai |\n\n> [!EXAMPLE] Ví dụ 3: Đổi mục tiêu, bớt cãi nhau\n> **Dữ liệu:** quý trước nhóm bán hàng được thưởng theo số đơn, 600 đơn; 132 đơn trễ. Quân và Bảo cãi nhau 11 lần được ghi lại. Quý này cả hai bên cùng thưởng theo số đơn đúng hẹn: 570 đơn, 63 đơn trễ, 3 lần cãi nhau.\n>\n> **Tính:** đơn đúng hẹn: 600 − 132 = 468 và 570 − 63 = 507. Tỷ lệ trễ: 22% và 63/570 = 11%.\n>\n> **Rút ra:** nhận ít hơn 30 đơn nhưng giao đúng hẹn nhiều hơn 39 đơn. Không ai trong hai người phải thay đổi tính cách.\n\n\n## 2. Ứng xử thế nào cho hợp?\n\nCó năm kiểu ứng xử, được tập kỹ trong khóa Nghệ thuật lãnh đạo: hợp tác, cạnh tranh, nhường, né tránh, thỏa hiệp. Ở đây ta chỉ cần ba câu hỏi để chọn:\n\n1. Lợi ích có thật sự trái ngược hoàn toàn không? Nếu không, hợp tác.\n2. Việc này ai cần hơn, và mình có thể sai không? Nếu họ cần hơn hoặc mình có thể sai, nhường.\n3. Đang quá nóng hay gấp? Quá nóng thì tạm tránh và hẹn giờ quay lại; quá gấp và chắc chắn đúng, như chuyện an toàn, thì quyết.\n\n> [!EXAMPLE] Ví dụ 4: Ba xung đột, ba cách\n> **Tình huống:** (a) thợ tháo tấm chắn máy cưa để làm nhanh; (b) Ngân và Quân bất đồng về mẫu cho hội chợ; (c) đồng nghiệp đổi ca vì con ốm.\n>\n> **Rút ra:** (a) quyết ngay, dừng máy; (b) hợp tác, vì cả hai đều muốn khách dừng lại xem; (c) nhường, vì họ cần hơn nhiều. Dùng một kiểu cho cả ba đều sẽ hỏng ít nhất một việc.\n\n> [!TIP] Hỏi \"ai ngồi ghế này cũng cãi phải không?\"\n> Nếu câu trả lời là có, đừng cử hai người đi học kỹ năng giao tiếp. Hãy sửa mục tiêu, quy định hoặc lịch.\n\n> [!NOTE] Góc nhìn Việt Nam\n> \"Dĩ hòa vi quý\" giúp bữa cơm yên ổn, nhưng trong công việc nó có thể đẩy xung đột xuống dưới bàn. Hãy giữ hòa khí với người và nói thẳng về việc.\n\n> [!WARNING] Lỗi hay gặp\n> Thỏa hiệp mọi lúc. Chia đôi nghe công bằng, nhưng nửa cái tủ không ai mua. Hãy hỏi mỗi bên cần gì trước khi chia.\n\n> Nguồn: quá trình và nguồn gốc cơ cấu của xung đột là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i10_negotiate",
      "moduleId": "obeh_m10",
      "itemType": "ARTICLE",
      "title": "Bài 10.3: Người thứ ba và đàm phán nhiều vấn đề",
      "summary": "Trọng tài, thanh tra, hòa giải; và cách đổi điều mình ít cần lấy điều mình cần nhiều.",
      "externalUrl": "https://www.youtube.com/watch?v=YOPLzwlAUD4",
      "contentText": "> Câu hỏi của bài: **hai bên đều nhường một nửa ở mọi điểm, vì sao đó có thể là kết quả tệ?**\n\nHọc xong bài này, bạn chọn vai trò người thứ ba phù hợp, tiến hành một buổi hòa giải ngắn và tính lợi ích khi đổi chác nhiều vấn đề *(CLO1, CLO4, CLO5)*.\n\n## 1. Khi cần người thứ ba\n\n| Vai | Quyết cách nói chuyện? | Quyết kết quả? | Hợp khi |\n| :--- | :--- | :--- | :--- |\n| **Trọng tài** | Theo quy trình có sẵn | Có | Đã thử mà bế tắc |\n| **Người hỏi cung** | Có | Có | Gấp, chuyện nhỏ |\n| **Người hòa giải** | Có | Không | Hai bên còn phải làm việc với nhau |\n\nQuản lý thường tự nhiên rơi vào vai hỏi cung: nghe vội rồi phán. Vai ấy nhanh, nhưng hai bên thấy mình không được nghe và giải pháp hay thiếu dữ kiện.\n\n> [!EXAMPLE] Ví dụ 5: Hòa giải 30 phút\n> **Tình huống:** Quân và Bảo tranh cãi về đơn gấp. Hà đặt ba quy tắc rồi chia thời gian: mỗi người nói 5 phút không bị ngắt; người kia tóm lại 2 phút tới khi được gật đầu \"đúng ý tôi\"; 12 phút cùng tìm phương án; 4 phút viết lại.\n>\n> **Tính:** 2 × 5 + 2 × 2 + 12 + 4 = 30 phút.\n>\n> **Rút ra:** họ tự đi tới điều Hà không nghĩ ra: mỗi tuần dành sẵn 3 chỗ cho đơn gấp, hết chỗ thì khách trả thêm phí hoặc chờ.\n\n\n## 2. Đàm phán: đừng tranh từng món một\n\nTrước khi ngồi vào bàn, hãy biết hai điều: **điểm dừng** (mức tệ nhất bạn còn nhận) và **phương án thay thế** tốt nhất nếu không thỏa thuận được. Bước tiếp theo là **đàm phán nhiều vấn đề cùng lúc**. Vì hai bên coi trọng những điều khác nhau, bạn có thể nhường điều mình ít cần để lấy điều mình cần nhiều.\n\n| Điểm lợi ích | Mộc Lan | Nhà cung cấp gỗ |\n| :--- | :--- | :--- |\n| Giá: thấp / giữa / cao | 40 / 20 / 0 | 0 / 25 / 50 |\n| Giao: hằng tuần / hai tuần / hằng tháng | 50 / 25 / 0 | 0 / 5 / 10 |\n| Trả tiền: sau 60 ngày / 30 ngày / ngay | 10 / 5 / 0 | 0 / 20 / 40 |\n\n> [!EXAMPLE] Ví dụ 6: Chia đôi và đổi chác\n> **Dữ liệu:** phương án 1: chọn mức giữa ở cả ba dòng. Phương án 2: giá giữa, giao hằng tuần, trả tiền ngay.\n>\n> **Tính:** phương án 1: Mộc Lan 20 + 25 + 5 = 50, nhà cung cấp 25 + 5 + 20 = 50. Phương án 2: Mộc Lan 20 + 50 + 0 = 70, nhà cung cấp 25 + 0 + 40 = 65.\n>\n> **Rút ra:** tổng từ 100 lên 135 và cả hai cùng khá hơn. Muốn tìm ra phương án 2, phải hỏi \"trong ba điều này, điều nào quan trọng nhất với anh chị?\"\n\n\nBa thói quen giúp ích: chuẩn bị **mục tiêu** cao mà có lý do; **đưa vài gói phương án** cùng lúc thay vì một; và **nhượng bộ có điều kiện**: \"Nếu bên anh giao hằng tuần thì bên tôi trả ngay\".\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Tính điểm hai bên nếu giá thấp, giao hằng tháng, trả ngay. So với phương án 2.\n2. Nghĩ về một xung đột bạn từng gặp. Nó đến từ nguồn nào trong sáu nguồn? Nếu thay người thì có hết không?\n3. Đóng vai theo nhóm ba người: hai bên tranh chấp và một người hòa giải, theo lịch 30 phút ở ví dụ 5.\n\n\n> [!NOTE] Đáp án\n> Câu 1: Mộc Lan 40 + 0 + 0 = 40; nhà cung cấp 0 + 10 + 40 = 50; tổng 90, thấp hơn 135 và cả hai đều kém phương án 2. Câu 2: nếu người mới ngồi vào cũng cãi nhau, nguồn nằm ở cơ cấu. Câu 3: người hòa giải đạt khi không đưa ra phán quyết nào, và cả hai bên tự đọc được thỏa thuận mình viết.\n\n> [!TIP] Viết điểm của mình trước khi gặp\n> Chia 100 điểm cho các vấn đề. Vấn đề nào dưới 10 điểm là quà bạn có thể mang theo để đổi.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Đàm phán ở Việt Nam thường bắt đầu bằng trà và chuyện gia đình. Đừng coi đó là mất thời gian: đó là lúc hai bên xem có tin được nhau không. Còn thỏa thuận thì vẫn phải viết ra.\n\n> [!WARNING] Lỗi hay gặp\n> Tiết lộ mọi ưu tiên của mình cho người chỉ muốn thắng. Chia sẻ từng ít một, và xem họ có chia sẻ lại không.\n\n> Nguồn: vai trò của người thứ ba và đàm phán nhiều vấn đề là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i10_fc",
      "moduleId": "obeh_m10",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 10: Xung đột và đàm phán (6 thẻ)",
      "summary": "Khái niệm chính của Chương 10.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc10_1",
            "front": "Xung đột nhiệm vụ",
            "back": "Bất đồng về ý tưởng và cách làm, không nhắm vào người."
          },
          {
            "id": "obeh_fc10_2",
            "front": "Xung đột quan hệ",
            "back": "Bất đồng nhắm vào tính cách hoặc động cơ của nhau."
          },
          {
            "id": "obeh_fc10_3",
            "front": "Mục tiêu chung",
            "back": "Mục tiêu mà cả hai bên cùng cần và không bên nào tự đạt được."
          },
          {
            "id": "obeh_fc10_4",
            "front": "Người hòa giải",
            "back": "Điều khiển cách nói chuyện nhưng không quyết kết quả."
          },
          {
            "id": "obeh_fc10_5",
            "front": "Trọng tài",
            "back": "Nghe hai bên theo quy trình và ra quyết định ràng buộc."
          },
          {
            "id": "obeh_fc10_6",
            "front": "Đàm phán nhiều vấn đề",
            "back": "Nhường điều ít quan trọng để lấy điều quan trọng hơn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i10_quiz",
      "moduleId": "obeh_m10",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 10: Xung đột và đàm phán (6 câu • 10 phút)",
      "summary": "Sáu câu về loại xung đột, nguồn gốc, người thứ ba và đàm phán.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q10_1",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là xung đột nhiệm vụ?",
            "options": [
              {
                "id": "a",
                "text": "\"Khớp này sẽ nứt nếu dùng ván mỏng\""
              },
              {
                "id": "b",
                "text": "\"Bạn lúc nào cũng cẩu thả\""
              },
              {
                "id": "c",
                "text": "\"Người trẻ như bạn thì biết gì\""
              },
              {
                "id": "d",
                "text": "\"Bạn chỉ muốn lấy lòng sếp\""
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu này nói về sản phẩm và có thể kiểm tra; ba câu kia nói về con người và động cơ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 10"
          },
          {
            "id": "obeh_q10_2",
            "type": "SINGLE_CHOICE",
            "content": "Cách đọc nào về nghiên cứu xung đột nhiệm vụ là thận trọng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Luôn có lợi, nên tạo thêm tranh cãi"
              },
              {
                "id": "b",
                "text": "Không chắc có lợi; đỡ hại hơn khi không dính với xung đột quan hệ"
              },
              {
                "id": "c",
                "text": "Luôn có hại như nhau trong mọi nhóm"
              },
              {
                "id": "d",
                "text": "Không liên quan gì tới kết quả nhóm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các tổng hợp cho kết quả khác nhau và dao động lớn; điểm chung là nên tách nó khỏi xung đột quan hệ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 10"
          },
          {
            "id": "obeh_q10_3",
            "type": "SINGLE_CHOICE",
            "content": "Hai phòng cứ cãi nhau dù đã thay trưởng phòng ba lần. Bước nào nên làm trước?",
            "options": [
              {
                "id": "a",
                "text": "Thay trưởng phòng lần thứ tư"
              },
              {
                "id": "b",
                "text": "Cho cả hai phòng đi du lịch chung"
              },
              {
                "id": "c",
                "text": "Xem mục tiêu, quy định và cách thưởng của hai phòng có trái nhau không"
              },
              {
                "id": "d",
                "text": "Cấm hai phòng nói chuyện với nhau"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Người đổi mà xung đột còn nguyên thì nguồn nhiều khả năng nằm trong cơ cấu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 10"
          },
          {
            "id": "obeh_q10_4",
            "type": "SINGLE_CHOICE",
            "content": "Hai nhân viên cần tiếp tục làm chung nhiều năm đang bất hòa. Quản lý nên giữ vai nào trước?",
            "options": [
              {
                "id": "a",
                "text": "Trọng tài"
              },
              {
                "id": "b",
                "text": "Người hỏi cung"
              },
              {
                "id": "c",
                "text": "Người đứng ngoài và im lặng"
              },
              {
                "id": "d",
                "text": "Người hòa giải"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khi hai bên tự tìm ra giải pháp, họ dễ giữ lời và giữ được quan hệ hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 10"
          },
          {
            "id": "obeh_q10_5",
            "type": "SINGLE_CHOICE",
            "content": "Bạn được 30 điểm nếu họp buổi sáng, 5 điểm nếu chọn phòng A. Người kia được 5 điểm nếu họp buổi chiều, 30 điểm nếu chọn phòng B. Thỏa thuận nào cho tổng điểm cao nhất?",
            "options": [
              {
                "id": "a",
                "text": "Buổi chiều, phòng A: tổng 10"
              },
              {
                "id": "b",
                "text": "Buổi sáng, phòng B: tổng 60"
              },
              {
                "id": "c",
                "text": "Buổi sáng, phòng A: tổng 35"
              },
              {
                "id": "d",
                "text": "Buổi chiều, phòng B: tổng 35"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mỗi người giữ điều mình coi trọng nhất: 30 + 30 = 60.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 10"
          },
          {
            "id": "obeh_q10_6",
            "type": "SINGLE_CHOICE",
            "content": "Hai tổ tranh nhau một máy cưa. Đây là nguồn xung đột nào?",
            "options": [
              {
                "id": "a",
                "text": "Nguồn lực khan hiếm"
              },
              {
                "id": "b",
                "text": "Khác biệt nền tảng"
              },
              {
                "id": "c",
                "text": "Giao tiếp kém"
              },
              {
                "id": "d",
                "text": "Xung đột quan hệ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cả hai đều cần cùng một thứ mà không đủ cho cả hai cùng lúc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 10"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i11_change",
      "moduleId": "obeh_m11",
      "itemType": "ARTICLE",
      "title": "Bài 11.1: Lãnh đạo chuyển đổi và quản lý công việc",
      "summary": "Bốn việc của người lãnh đạo chuyển đổi, vì sao vẫn cần người giữ cho việc chạy đều, và cách đo một tầm nhìn.",
      "externalUrl": "https://www.youtube.com/watch?v=8dINX4A9fcY",
      "contentText": "> Câu hỏi của bài: **một người truyền cảm hứng rất giỏi mà công ty vẫn rối, thiếu điều gì?**\n\nHọc xong bài này, bạn giải thích lãnh đạo là việc chung chứ không chỉ của người có chức, phân biệt lãnh đạo chuyển đổi với quản lý công việc và thử một tầm nhìn *(CLO1, CLO4)*.\n\n## 1. Lãnh đạo có thể đến từ bất cứ ai\n\n**Lãnh đạo** là ảnh hưởng, tạo động lực và giúp người khác góp phần vào hiệu quả chung. **Lãnh đạo chia sẻ** là khi vai ấy được truyền tay: Lụa dẫn dắt khi bàn chuyện kho, một thợ sơn trẻ dẫn dắt khi thử loại sơn mới. Nó cần ba thứ: mục tiêu chung, sự hỗ trợ lẫn nhau và việc mọi người được lên tiếng.\n\nKhóa Nghệ thuật lãnh đạo đi sâu vào từng kỹ năng của người lãnh đạo. Chương này nhìn từ phía hành vi tổ chức: khi nào lãnh đạo có tác dụng, khi nào không, và vì sao người ta tưởng nó có tác dụng.\n\n## 2. Bốn việc của lãnh đạo chuyển đổi\n\n1. **Có tầm nhìn chung:** một bức tranh tương lai cụ thể, có ý nghĩa, hơi xa tầm với.\n2. **Kể tầm nhìn:** bằng câu chuyện, hình ảnh, một biểu tượng.\n3. **Làm gương:** giữ lời ở việc nhỏ trước.\n4. **Khuyến khích thử nghiệm:** cho phép nghi ngờ cách làm cũ và học từ lỗi.\n\n> [!EXAMPLE] Ví dụ 1: Hai câu tầm nhìn\n> **Tình huống:** bản đầu của Tường: \"Trở thành doanh nghiệp nội thất hàng đầu\". Bản sau: \"Trong hai năm, không gia đình nào phải ngồi chờ tủ của Mộc Lan quá ngày hẹn\".\n>\n> **Rút ra:** câu đầu đúng với mọi công ty, nên không giúp ai quyết định việc gì. Câu sau cho thợ sơn biết nên làm gì khi thấy cánh tủ thiếu bản lề vào chiều thứ sáu.\n\n## 3. Vẫn cần người giữ cho việc chạy đều\n\n**Quản lý công việc** (có sách gọi là lãnh đạo giao dịch) là nối việc với kết quả: giao việc rõ, theo dõi, thưởng đúng, gỡ vướng. Tầm nhìn cho biết **đi đâu**, quản lý lo **đi tới nơi**. Người giỏi cả hai thì hiếm, nên nhiều nhóm chia cho hai người.\n\n> [!EXAMPLE] Ví dụ 2: Tầm nhìn gặp bảng công việc\n> **Dữ liệu:** trong tháng đầu sau buổi nói chuyện của Tường, đơn trễ giảm từ 44 xuống 41 mỗi tháng. Tháng sau Hà và Bảo thêm bảng theo dõi từng đơn mỗi sáng: còn 24.\n>\n> **Tính:** lời nói: 44 − 41 = 3 đơn. Thêm bảng: 41 − 24 = 17 đơn.\n>\n> **Rút ra:** đừng vội nói bài nói chuyện vô ích: có thể nhờ nó mà thợ chịu dùng bảng. Muốn biết chắc phải thử ở hai tổ khác nhau, một tổ chỉ có bảng.\n\n\n> [!TIP] Thử tầm nhìn bằng một ngày xấu\n> Chọn một tình huống khó hôm nay. Nếu tầm nhìn không giúp chọn giữa hai cách xử lý, nó còn quá chung.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Nhiều chủ doanh nghiệp Việt Nam làm gương bằng cách đến sớm nhất, về muộn nhất. Tốt, nhưng cũng nên làm gương về việc nghỉ ngơi, nếu không cả công ty sẽ ngại về đúng giờ.\n\n> [!WARNING] Lỗi hay gặp\n> Đồng nhất lãnh đạo chuyển đổi với sức hút cá nhân. Người có sức hút có thể dẫn cả nhóm đi sai đường rất hăng hái.\n\n> Nguồn: lãnh đạo chuyển đổi, lãnh đạo chia sẻ và quản lý công việc là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i11_fit",
      "moduleId": "obeh_m11",
      "itemType": "ARTICLE",
      "title": "Bài 11.2: Chọn cách lãnh đạo, và khi nào không cần lãnh đạo",
      "summary": "Lý thuyết đường dẫn tới mục tiêu trong một bảng, và những thứ thay thế được người lãnh đạo.",
      "externalUrl": "https://www.youtube.com/watch?v=3GsEIy9sbXs",
      "contentText": "> Câu hỏi của bài: **sếp đi vắng một tháng mà việc vẫn chạy tốt, sếp dở hay sếp giỏi?**\n\nHọc xong bài này, bạn chọn cách lãnh đạo theo người và việc, đồng thời nhận ra điều gì có thể thay cho sự chỉ đạo *(CLO1, CLO5)*.\n\n## 1. Người đi trước dọn đường\n\nTheo **lý thuyết đường dẫn tới mục tiêu**, việc của lãnh đạo là làm cho đường tới mục tiêu rõ hơn và dễ đi hơn. Có bốn cách, mỗi cách hợp với một hoàn cảnh:\n\n| Cách | Hợp khi | Không hợp khi |\n| :--- | :--- | :--- |\n| **Chỉ dẫn** | Người mới, việc mơ hồ | Thợ lành nghề, việc quen |\n| **Hỗ trợ** | Việc lặp lại, căng thẳng | Nhóm đã rất gắn bó |\n| **Cùng bàn** | Người có kinh nghiệm muốn tự quyết | Việc gấp, ai cũng đã rõ |\n| **Đặt mục tiêu cao** | Người thích thử thách, việc phức tạp | Người đang quá tải |\n\n> [!EXAMPLE] Ví dụ 3: Một tuần của Ngân\n> **Tình huống:** Ngân có hai người: một thực tập sinh lần đầu vẽ cho xưởng, và một thiết kế viên 8 năm kinh nghiệm. Ngân dạy từng bước cho cả hai. Người thứ hai bắt đầu ngại tới họp.\n>\n> **Rút ra:** với thực tập sinh, chỉ dẫn là giúp đỡ. Với người 8 năm, nó thành sự nghi ngờ. Ngân chuyển sang hỏi: \"Bạn định xử lý khớp này ra sao, cần tôi dọn gì trước?\"\n\nDữ liệu khảo sát cũng cho thấy hoàn cảnh khác nhau giữa các bộ phận:\n\n> [!EXAMPLE] Ví dụ 4: Cùng công ty, hai kiểu cần\n> **Dữ liệu:** xưởng có 110 người: khối lượng việc 3,64, quyền tự chủ 2,44, căng thẳng 3,55. Thiết kế có 24 người: 3,18, 3,97 và 2,30.\n>\n> **Tính:** chênh lệch tự chủ là 3,97 − 2,44 = 1,53 điểm; chênh lệch căng thẳng là 3,55 − 2,30 = 1,25 điểm.\n>\n> **Rút ra:** xưởng cần hỗ trợ và thêm quyền tự quyết; thiết kế cần mục tiêu khó và ít bị soi. Một khóa huấn luyện lãnh đạo giống hệt nhau cho cả hai trưởng bộ phận sẽ lệch với ít nhất một người.\n\n\n## 2. Những thứ thay cho người lãnh đạo\n\n**Thay thế lãnh đạo** là những điều kiện làm cho một kiểu lãnh đạo trở nên không cần thiết:\n\n- Quy trình rõ và phản hồi ngay từ công việc thay cho chỉ dẫn.\n- Nhóm gắn kết thay cho sự hỗ trợ của sếp.\n- Tay nghề và lòng yêu nghề thay cho cả hai.\n\nVì vậy sếp vắng một tháng mà việc vẫn chạy có thể là dấu hiệu giỏi: người ấy đã xây xong những thứ thay thế mình. Dù vậy, chúng hiếm khi thay được hết, nhất là khi có chuyện mới.\n\n> [!TIP] Hỏi \"điều gì đang cản bạn?\"\n> Mỗi tuần hỏi từng người một câu đó và gỡ được một vật cản. Đây là phiên bản ngắn nhất của lý thuyết đường dẫn tới mục tiêu.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Người mới lên quản lý hay sợ rằng hỏi ý kiến thì bị coi là yếu. Cách nói giúp giữ cả hai: \"Tôi sẽ quyết trước thứ năm; từ giờ tới đó tôi cần nghe mọi người\".\n\n> [!WARNING] Lỗi hay gặp\n> Chọn cách lãnh đạo theo thói quen của mình rồi gọi đó là \"phong cách\". Người đi giày không theo cỡ của người bán.\n\n> Nguồn: lý thuyết đường dẫn tới mục tiêu và các yếu tố thay thế lãnh đạo là kiến thức chung trong giáo trình; số liệu của Mộc Lan là dữ liệu mô phỏng, tính trực tiếp từ tệp.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i11_eyes",
      "moduleId": "obeh_m11",
      "itemType": "ARTICLE",
      "title": "Bài 11.3: Lãnh đạo trong mắt người nhìn",
      "summary": "Vì sao ta chọn người trông giống lãnh đạo, gán công cho sếp, và điều nghiên cứu nói về giới và văn hóa.",
      "externalUrl": "https://www.youtube.com/watch?v=y1YQij8UcJg",
      "contentText": "> Câu hỏi của bài: **bạn chọn lớp trưởng vì bạn ấy làm được việc, hay vì bạn ấy trông giống lớp trưởng?**\n\nHọc xong bài này, bạn giải thích lý thuyết lãnh đạo ngầm định, nêu các phẩm chất thường gắn với lãnh đạo, tránh gán công sai và xét vai trò của giới, văn hóa *(CLO1, CLO4, CLO6)*.\n\n## 1. Khuôn mẫu trong đầu ta\n\nMỗi người mang sẵn một **hình mẫu về lãnh đạo**: tự tin, nói to, cao ráo, lớn tuổi. Ta so người trước mặt với hình mẫu ấy và thấy \"có tố chất\" khi khớp. Đó là **lý thuyết lãnh đạo ngầm định**. Hình mẫu giúp ta tin nhanh, nhưng cũng loại những người giỏi trông khác.\n\n> [!EXAMPLE] Ví dụ 5: Chọn tổ trưởng tổ sơn\n> **Dữ liệu:** ứng viên một: nói năng dõng dạc, tổ thử có 9 lỗi trên 100 cánh tủ. Ứng viên hai: ít nói, tổ thử có 4 lỗi trên 100. Bốn trong năm người chọn ứng viên một ngay sau phần giới thiệu.\n>\n> **Tính:** 9/4 = 2,25 lần lỗi.\n>\n> **Rút ra:** Hà đảo thứ tự: xem kết quả thử trước, gặp mặt sau, và chấm theo bảng tiêu chí đã viết. Lần này bốn người chọn ứng viên hai.\n\n\n## 2. Gán công cho sếp\n\nTa có xu hướng gán kết quả của cả tổ chức cho một người, vì nó dễ hiểu và cho cảm giác kiểm soát. Đó là **sự lãng mạn hóa lãnh đạo**. Cách phòng là so với nhóm tương tự.\n\n> [!EXAMPLE] Ví dụ 6: Doanh số tăng 10%, có phải nhờ Quân?\n> **Dữ liệu:** đơn của nhóm tăng từ 600 lên 660. Cùng quý, thị trường tủ bếp trong vùng tăng 12%.\n>\n> **Tính:** nhóm tăng 60/600 = 10%. Nếu chỉ tăng bằng thị trường thì phải đạt 600 × 1,12 = 672 đơn, tức đang thiếu 12.\n>\n> **Rút ra:** quý sau thị trường giảm mà nhóm giảm ít hơn thì Quân mới đáng khen, dù con số nhìn xấu hơn.\n\n\n## 3. Phẩm chất, giới và văn hóa\n\nCác phẩm chất thường gắn với lãnh đạo hiệu quả gồm: nghị lực, chính trực, mong muốn dẫn dắt, hiểu nghề, khả năng tư duy, trí tuệ cảm xúc, tự tin vừa phải. Chúng cho thấy **tiềm năng**, chưa phải kết quả. **Lãnh đạo chân thực** thêm một điều: hiểu giá trị của mình và sống nhất quán với nó.\n\nVề giới, Paustian-Underdahl và cộng sự (2014) gộp 99 mẫu: tính chung, **không có khác biệt** về hiệu quả lãnh đạo giữa nam và nữ. Khi người khác chấm, nữ được đánh giá cao hơn một chút; khi tự chấm, nam tự cho điểm cao hơn. Vậy nếu công ty đề bạt dựa trên việc tự giới thiệu, họ đang chọn sự tự tin.\n\nVề văn hóa, tầm nhìn và chính trực được quý ở nhiều nơi, nhưng cách thể hiện khác nhau: có nơi mong sếp hỏi ý mọi người, có nơi thấy như vậy là thiếu chủ kiến.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết năm từ đầu tiên bạn nghĩ tới khi nghe \"lãnh đạo\". Từ nào nói về vẻ ngoài, từ nào nói về việc làm?\n2. Một chi nhánh giảm doanh số 5% trong khi thị trường giảm 9%. Đánh giá trưởng chi nhánh.\n3. Chọn một điều bạn muốn người khác nói về mình khi bạn dẫn nhóm. Viết một việc bạn sẽ làm trong tuần này để điều đó thành thật.\n\n> [!NOTE] Đáp án\n> Câu 1: nếu quá nửa số từ nói về vẻ ngoài hoặc giọng nói, hãy cẩn thận khi bạn ngồi ghế tuyển chọn. Câu 2: chi nhánh làm tốt hơn thị trường 4 điểm; cần xem thêm vài kỳ trước khi kết luận là nhờ người đứng đầu. Câu 3: ví dụ \"giữ lời\", và việc làm là gửi biên bản trước 8 giờ tối đúng như đã hứa.\n\n\n> [!TIP] Giấu tên khi xem kết quả\n> Trước khi đề bạt, xem một bảng kết quả không có tên, tuổi, giới. Chọn hai người tốt nhất trên bảng rồi mới lật tên.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Xưởng Mộc Lan có 19 nữ trong 110 thợ và chưa có nữ tổ trưởng. Đừng vội kết luận vì sao; hãy hỏi bao nhiêu người đã được mời thử, và ca họp tổ trưởng có trùng giờ đón con không.\n\n> [!WARNING] Lỗi hay gặp\n> Từ một nghiên cứu trung bình suy ra điều về một người. \"Không khác biệt về trung bình\" cũng không nói rằng nơi bạn làm đã công bằng.\n\n> Nguồn: tóm tắt nghiên cứu Paustian-Underdahl, Walker & Woehr (2014), Gender and Perceptions of Leadership Effectiveness, Journal of Applied Psychology, đọc qua Consensus; lý thuyết lãnh đạo ngầm định là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i11_fc",
      "moduleId": "obeh_m11",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 11: Lãnh đạo (6 thẻ)",
      "summary": "Khái niệm chính của Chương 11.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc11_1",
            "front": "Lãnh đạo chia sẻ",
            "back": "Vai dẫn dắt được truyền tay theo việc và sở trường."
          },
          {
            "id": "obeh_fc11_2",
            "front": "Lãnh đạo chuyển đổi",
            "back": "Có tầm nhìn chung, truyền đạt, làm gương và khuyến khích thử nghiệm."
          },
          {
            "id": "obeh_fc11_3",
            "front": "Quản lý công việc",
            "back": "Nối việc với kết quả: giao rõ, theo dõi, thưởng đúng, gỡ vướng."
          },
          {
            "id": "obeh_fc11_4",
            "front": "Lý thuyết đường dẫn tới mục tiêu",
            "back": "Chọn cách lãnh đạo theo người và việc để đường tới đích rõ và dễ hơn."
          },
          {
            "id": "obeh_fc11_5",
            "front": "Thay thế lãnh đạo",
            "back": "Điều kiện làm cho một kiểu lãnh đạo trở nên không cần thiết."
          },
          {
            "id": "obeh_fc11_6",
            "front": "Lãnh đạo ngầm định",
            "back": "Ta đánh giá người khác bằng hình mẫu lãnh đạo có sẵn trong đầu."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i11_quiz",
      "moduleId": "obeh_m11",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 11: Lãnh đạo (6 câu • 10 phút)",
      "summary": "Sáu câu về cách lãnh đạo, yếu tố thay thế và nhận thức về lãnh đạo.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q11_1",
            "type": "SINGLE_CHOICE",
            "content": "Thực tập sinh lần đầu làm một việc mơ hồ và đang lo. Cách lãnh đạo nào hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đặt mục tiêu thật cao rồi để tự làm"
              },
              {
                "id": "b",
                "text": "Chỉ hỏi ý kiến và không hướng dẫn"
              },
              {
                "id": "c",
                "text": "Chỉ dẫn rõ ràng kèm hỗ trợ"
              },
              {
                "id": "d",
                "text": "Không làm gì vì sẽ quen"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Người mới cộng với việc mơ hồ cần đường đi rõ; lo lắng cần thêm sự hỗ trợ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 11"
          },
          {
            "id": "obeh_q11_2",
            "type": "SINGLE_CHOICE",
            "content": "Quy trình rõ, tay nghề cao và phản hồi ngay từ công việc khiến sếp không cần chỉ dẫn. Đây là gì?",
            "options": [
              {
                "id": "a",
                "text": "Thay thế lãnh đạo"
              },
              {
                "id": "b",
                "text": "Lãnh đạo ngầm định"
              },
              {
                "id": "c",
                "text": "Chính trị công sở"
              },
              {
                "id": "d",
                "text": "Lãng mạn hóa lãnh đạo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các điều kiện ấy làm thay phần việc của người chỉ dẫn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 11"
          },
          {
            "id": "obeh_q11_3",
            "type": "SINGLE_CHOICE",
            "content": "Doanh số chi nhánh tăng từ 200 lên 230, thị trường tăng 20%. Kết luận nào hợp lý?",
            "options": [
              {
                "id": "a",
                "text": "Trưởng chi nhánh rất giỏi vì doanh số tăng"
              },
              {
                "id": "b",
                "text": "Chi nhánh tăng 15%, chậm hơn thị trường, nên chưa thể ghi công cho trưởng chi nhánh"
              },
              {
                "id": "c",
                "text": "Chi nhánh tăng 30%, nhanh hơn thị trường"
              },
              {
                "id": "d",
                "text": "Thị trường không liên quan tới việc đánh giá"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "30/200 = 15%, thấp hơn 20%. Phải so với mốc chung trước khi gán công cho một người.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 11"
          },
          {
            "id": "obeh_q11_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu tầm nhìn nào hữu ích nhất cho quyết định hằng ngày?",
            "options": [
              {
                "id": "a",
                "text": "Trở thành bệnh viện hàng đầu khu vực"
              },
              {
                "id": "b",
                "text": "Không ngừng vươn tới sự xuất sắc"
              },
              {
                "id": "c",
                "text": "Đổi mới, sáng tạo, tận tâm"
              },
              {
                "id": "d",
                "text": "Mọi bệnh nhân được gọi vào khám trong 15 phút từ giờ hẹn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nó cụ thể, có ý nghĩa với người thật và cho biết hôm nay nên ưu tiên gì.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 11"
          },
          {
            "id": "obeh_q11_5",
            "type": "SINGLE_CHOICE",
            "content": "Hội đồng chọn quản lý bằng phần tự giới thiệu 10 phút. Theo Paustian-Underdahl và cộng sự, rủi ro nào đáng lo?",
            "options": [
              {
                "id": "a",
                "text": "Nữ luôn lãnh đạo giỏi hơn nên hội đồng sẽ chỉ chọn nữ"
              },
              {
                "id": "b",
                "text": "Nam luôn lãnh đạo giỏi hơn nên không có rủi ro"
              },
              {
                "id": "c",
                "text": "Mười phút là quá dài"
              },
              {
                "id": "d",
                "text": "Tự đánh giá lệch theo giới, nên người tự tin hơn có lợi dù hiệu quả ngang nhau"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tính chung không có khác biệt về hiệu quả, nhưng cách tự chấm thì khác. Hãy thêm kết quả công việc và đánh giá của người khác.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 11"
          },
          {
            "id": "obeh_q11_6",
            "type": "SINGLE_CHOICE",
            "content": "Ta thấy ai đó \"có tố chất lãnh đạo\" vì họ cao, nói to và tự tin. Lý thuyết nào giải thích điều này?",
            "options": [
              {
                "id": "a",
                "text": "Đường dẫn tới mục tiêu"
              },
              {
                "id": "b",
                "text": "Lãnh đạo chia sẻ"
              },
              {
                "id": "c",
                "text": "Lãnh đạo ngầm định"
              },
              {
                "id": "d",
                "text": "Hai nhân tố"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ta đang so người đó với hình mẫu sẵn trong đầu, chưa xét tới việc họ làm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 11"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i12_elements",
      "moduleId": "obeh_m12",
      "itemType": "ARTICLE",
      "title": "Bài 12.1: Bốn yếu tố của cơ cấu tổ chức",
      "summary": "Chia việc rồi nối việc: tầm quản lý, mức tập trung, mức chính thức hóa, và hai kiểu cơ học, hữu cơ.",
      "externalUrl": "https://www.youtube.com/watch?v=SxspGK4SaYM",
      "contentText": "> Câu hỏi của bài: **một người nên quản lý trực tiếp bao nhiêu người?**\n\nHọc xong bài này, bạn giải thích cách chia việc và phối hợp, tính số tầng quản lý theo tầm quản lý, so sánh cơ cấu cơ học với hữu cơ *(CLO1, CLO5)*.\n\n## 1. Chia ra thì phải nối lại\n\n**Cơ cấu tổ chức** là cách chia công việc và cách nối các phần lại: ai làm gì, báo cáo cho ai, theo quy định nào. Chia càng nhỏ thì mỗi người càng nhanh tay, nhưng chi phí **phối hợp** càng cao. Có ba cách phối hợp:\n\n- **Nói chuyện trực tiếp:** linh hoạt, hợp với nhóm nhỏ và việc mới.\n- **Cấp trên điều phối:** nhanh khi cần quyết, nhưng dễ nghẽn ở một người.\n- **Chuẩn hóa:** quy trình, chuẩn đầu ra, chuẩn tay nghề; hợp với việc lặp lại.\n\n## 2. Bốn núm vặn\n\n| Yếu tố | Vặn thấp | Vặn cao |\n| :--- | :--- | :--- |\n| **Tầm quản lý** | Ít người, kèm kỹ, nhiều tầng | Nhiều người, ít tầng, tự chủ hơn |\n| **Tập trung** | Người gần việc được quyết | Quyết ở trên, đồng nhất |\n| **Chính thức hóa** | Ít quy định, linh hoạt | Nhiều quy trình, ổn định |\n| **Chia bộ phận** | Đơn giản, ít phòng | Nhiều phòng, chuyên sâu |\n\n> [!EXAMPLE] Ví dụ 1: Tầm quản lý và số tầng\n> **Dữ liệu:** xưởng có 110 thợ. Phương án một: mỗi tổ trưởng phụ trách 10 người. Phương án hai: 22 người.\n>\n> **Tính:** 110/10 = 11 tổ trưởng và 110/22 = 5 tổ trưởng. Tổ trưởng dành 6 giờ mỗi tuần để kèm người: 6 × 60/10 = 36 phút cho mỗi thợ, so với 6 × 60/22 = 16 phút.\n>\n> **Rút ra:** tổ có nhiều người mới cần 10; tổ thợ lành nghề, việc quen có thể 22. Không có con số đúng cho cả xưởng.\n\n\n> [!EXAMPLE] Ví dụ 2: Ai được quyết đổi bản lề?\n> **Dữ liệu:** trước đây mọi thay đổi vật tư đều chờ Tường ký, trung bình 2 ngày, 30 lần mỗi tháng. Quy định mới: dưới 2 triệu đồng, tổ trưởng tự quyết; 24 lần thuộc nhóm này.\n>\n> **Tính:** 30 × 2 = 60 ngày chờ còn 6 × 2 = 12 ngày, giảm 80%.\n>\n> **Rút ra:** phân quyền theo mức rủi ro. Cuối tháng Tường xem lại danh sách 24 lần để học, không phải để bắt lỗi.\n\n\nVặn cả bốn núm lên cao, ta có **cơ cấu cơ học**: tầm quản lý hẹp, tập trung, nhiều quy định. Nó hợp với việc ổn định. Vặn xuống, ta có **cơ cấu hữu cơ**: tầm rộng, phân quyền, ít quy định, hợp với thay đổi nhanh.\n\n> [!TIP] Đếm số chữ ký\n> Lấy một yêu cầu bình thường và đếm số chữ ký nó cần. Với mỗi chữ ký, hỏi: \"Lần gần nhất người này từ chối là khi nào?\" Nếu chưa bao giờ, có thể bỏ.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Doanh nghiệp nhỏ ở Việt Nam thường tập trung mọi quyết định vào chủ. Hợp lý khi có 10 người; tới 240 người thì chủ trở thành chỗ nghẽn lớn nhất.\n\n> [!WARNING] Lỗi hay gặp\n> Bỏ bớt tầng quản lý chỉ để tiết kiệm lương. Nếu không trao thêm quyền và thông tin cho người ở dưới, quyết định sẽ dồn cả lên trên.\n\n> Nguồn: các yếu tố cơ cấu và hai kiểu cơ học, hữu cơ (Burns và Stalker) là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i12_departments",
      "moduleId": "obeh_m12",
      "itemType": "ARTICLE",
      "title": "Bài 12.2: Chia bộ phận theo kiểu nào?",
      "summary": "Đơn giản, chức năng, theo mảng, theo nhóm, ma trận và mạng lưới: được gì, mất gì.",
      "externalUrl": "https://www.youtube.com/watch?v=QAItjTUKaV4",
      "contentText": "> Câu hỏi của bài: **nên xếp người theo nghề họ làm hay theo khách họ phục vụ?**\n\nHọc xong bài này, bạn so sánh sáu kiểu chia bộ phận, chọn kiểu hợp với một công ty và nêu trước vấn đề sẽ phát sinh *(CLO1, CLO5)*.\n\n## 1. Sáu kiểu trong một bảng\n\n| Kiểu | Xếp người theo | Được | Mất |\n| :--- | :--- | :--- | :--- |\n| **Đơn giản** | Quanh người chủ | Nhanh, rẻ | Chủ quá tải |\n| **Chức năng** | Nghề: thiết kế, xưởng, bán hàng | Giỏi nghề, dùng chung máy | Tường ngăn giữa các phòng |\n| **Theo mảng** | Sản phẩm, vùng, loại khách | Sát khách, dễ lớn thêm | Trùng lặp người và máy |\n| **Theo nhóm** | Nhóm tự quản làm trọn việc | Linh hoạt, nhanh quyết | Cần nhiều huấn luyện |\n| **Ma trận** | Vừa nghề vừa dự án | Dùng người giỏi cho nhiều dự án | Hai sếp, dễ xung đột |\n| **Mạng lưới** | Thuê các công ty khác | Nhẹ, mở rộng nhanh | Ít kiểm soát |\n\n> [!EXAMPLE] Ví dụ 3: Mộc Lan có nên chia theo mảng?\n> **Dữ liệu:** hiện nay công ty chia theo chức năng: xưởng 110, thiết kế 24, bán hàng 46, giao lắp 30, văn phòng 30. Tường muốn chia hai mảng: nhà ở và văn phòng. Mỗi mảng cần máy cưa lớn riêng, giá 800 triệu đồng.\n>\n> **Tính:** 110 + 24 + 46 + 30 + 30 = 240 người. Tách xưởng thì phải mua thêm một máy: 800 triệu đồng.\n>\n> **Rút ra:** Hà đề xuất cách lai: giữ một xưởng chung, nhưng gom thiết kế và bán hàng thành hai nhóm khách hàng. Phần cần sát khách thì chia, phần cần máy lớn thì giữ chung.\n\n\n> [!EXAMPLE] Ví dụ 4: Một nhân viên, hai sếp\n> **Tình huống:** trong nhóm khách văn phòng, một thiết kế viên vừa báo cáo cho Ngân (chuyên môn) vừa cho Quân (dự án). Thứ sáu, cả hai cùng giao việc gấp, tổng 14 giờ, trong khi chỉ còn 8 giờ.\n>\n> **Tính:** 14 − 8 = 6 giờ không thể làm kịp, dù người đó giỏi tới đâu.\n>\n> **Rút ra:** ma trận chỉ chạy khi hai sếp gặp nhau trước. Quy tắc mới: Ngân và Quân cùng sửa một bảng ưu tiên trưa thứ năm, nhân viên không phải tự chọn làm mất lòng ai.\n\n\n## 2. Mỗi kiểu có một câu hỏi đau đầu\n\nKhông có kiểu nào hoàn hảo; ta chỉ chọn vấn đề mình chịu được. Khi chọn, hãy viết sẵn cách nối những chỗ sẽ đứt: họp ngắn liên phòng, người điều phối, mục tiêu chung.\n\n> [!TIP] Đi theo một đơn hàng\n> Trước khi vẽ sơ đồ mới, đi theo một đơn từ lúc khách gọi tới lúc lắp xong, đếm số lần bàn giao. Chỗ nhiều bàn giao nhất là chỗ nên gom người lại.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Ở nhiều công ty gia đình, sơ đồ trên giấy theo chức năng nhưng thực tế chạy theo ai là người nhà. Hãy vẽ cả hai rồi so; khoảng lệch là nơi nhân viên thấy bất công nhất.\n\n> [!WARNING] Lỗi hay gặp\n> Đổi sơ đồ để né một cuộc nói chuyện khó với một người. Cơ cấu mới, người cũ, chuyện cũ.\n\n> Nguồn: các kiểu chia bộ phận là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i12_contingency",
      "moduleId": "obeh_m12",
      "itemType": "ARTICLE",
      "title": "Bài 12.3: Cơ cấu nào hợp với hoàn cảnh nào?",
      "summary": "Môi trường, quy mô, công nghệ và chiến lược quyết định cơ cấu; một phiếu chấm nhanh cho công ty của bạn.",
      "externalUrl": "https://www.youtube.com/watch?v=Jb2KYRBLKa4",
      "contentText": "> Câu hỏi của bài: **công ty khởi nghiệp chép quy trình của tập đoàn lớn, chuyện gì sẽ xảy ra?**\n\nHọc xong bài này, bạn dùng bốn yếu tố hoàn cảnh để đánh giá một cơ cấu và đề xuất thay đổi có lý do *(CLO1, CLO4, CLO5)*.\n\n## 1. Bốn yếu tố hoàn cảnh\n\n- **Môi trường:** thay đổi nhanh thì cần hữu cơ; ổn định thì cơ học rẻ hơn. Phức tạp thì nên phân quyền; nhiều loại khách thì nên chia theo mảng.\n- **Quy mô:** càng lớn càng cần chuyên môn hóa, quy định và phân quyền.\n- **Công nghệ:** việc ít ngoại lệ và dễ phân tích thì hợp với quy trình; việc nhiều ngoại lệ, khó phân tích thì cần người tự quyết.\n- **Chiến lược:** cơ cấu đi theo chiến lược. Muốn khác biệt nhờ sáng tạo thì đừng xây cơ cấu của người bán giá rẻ.\n\n> [!EXAMPLE] Ví dụ 5: Chấm hai bộ phận bằng cùng một phiếu\n> **Dữ liệu:** thang 1 đến 5 cho ba câu: thay đổi nhanh, nhiều ngoại lệ, khó phân tích. Tổ cắt ván được 1, 2, 1. Thiết kế được 4, 5, 4.\n>\n> **Tính:** tổ cắt: (1 + 2 + 1)/3 = 1,33. Thiết kế: (4 + 5 + 4)/3 = 4,33.\n>\n> **Rút ra:** dưới 2,5 thì nghiêng về cơ học, trên 3,5 thì nghiêng về hữu cơ. Một công ty có thể cần cả hai, và chỗ giáp ranh giữa hai kiểu chính là nơi Hà phải canh kỹ nhất.\n\n\nMốc 2,5 và 3,5 là quy ước của khóa học để bắt đầu thảo luận, không phải chuẩn khoa học.\n\n## 2. Dữ liệu nói gì về quyền tự quyết?\n\n> [!EXAMPLE] Ví dụ 6: Cùng bận, khác nhau ở quyền tự quyết\n> **Dữ liệu:** trong tệp khảo sát, 78 người có khối lượng việc cao và tự chủ thấp: căng thẳng trung bình 4,07, nghỉ 2,69 ngày trong nửa năm. 42 người có khối lượng việc cao nhưng tự chủ cao: 2,98 và 2,02 ngày.\n>\n> **Tính:** chênh lệch căng thẳng 4,07 − 2,98 = 1,09 điểm; chênh lệch nghỉ 2,69 − 2,02 = 0,67 ngày mỗi người.\n>\n> **Rút ra:** mức tập trung không chỉ là chuyện sơ đồ; nó đi kèm sức khỏe của người làm. Tuy vậy đây là dữ liệu một thời điểm: chưa thể nói trao quyền sẽ làm giảm đúng 1,09 điểm.\n\n\n> [!TIP] Đổi một núm mỗi lần\n> Muốn thử phân quyền, giữ nguyên quy trình và tầm quản lý trong một quý. Đổi cả bốn cùng lúc thì bạn sẽ không biết điều gì đã giúp.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Cơ quan nhà nước có nhiều quy định vì phải công bằng và giải trình với dân. So sánh họ với công ty khởi nghiệp rồi chê chậm là bỏ qua yếu tố hoàn cảnh.\n\n> [!WARNING] Lỗi hay gặp\n> Chép cơ cấu của công ty nổi tiếng. Bạn thấy sơ đồ của họ, nhưng không thấy hoàn cảnh đã sinh ra nó.\n\n> Nguồn: các yếu tố hoàn cảnh của thiết kế tổ chức là kiến thức chung trong giáo trình; số liệu của Mộc Lan là dữ liệu mô phỏng, tính trực tiếp từ tệp.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i12_culture",
      "moduleId": "obeh_m12",
      "itemType": "ARTICLE",
      "title": "Bài 12.4: Văn hóa tổ chức và việc quản trị con người",
      "summary": "Ba tầng văn hóa, bốn kiểu văn hóa, và văn hóa đi vào tuyển dụng, đánh giá, giữ người ra sao. Bài bổ sung cho chuẩn đầu ra 2.",
      "externalUrl": "https://www.youtube.com/watch?v=qbagFGOPrRk",
      "contentText": "> Câu hỏi của bài: **văn hóa công ty nằm ở khẩu hiệu trên tường hay ở cách người ta xử lý một lỗi lúc 5 giờ chiều?**\n\nHọc xong bài này, bạn đọc văn hóa qua ba tầng, nhận ra bốn kiểu văn hóa và đánh giá tác động của văn hóa tới hoạt động nhân sự *(CLO2, CLO4)*.\n\n## 1. Ba tầng của văn hóa\n\n**Văn hóa tổ chức** là những giá trị và niềm tin chung, chỉ cho mọi người biết điều gì được coi là đúng ở đây. Edgar Schein chia làm ba tầng: thứ **nhìn thấy** (phòng ốc, chuyện kể, nghi lễ), giá trị **được tuyên bố**, và **giả định ngầm** mà không ai nói ra vì thấy quá hiển nhiên. Tầng thứ ba mới thật sự lái hành vi.\n\n> [!EXAMPLE] Ví dụ 7: Khẩu hiệu và hộp góp ý\n> **Dữ liệu:** tường xưởng ghi \"Lắng nghe từng ý kiến\". Hộp góp ý nhận 14 ý kiến trong tháng đầu, không ai trả lời; tháng hai còn 3, tháng ba còn 0. Khi Hà dán câu trả lời cho mọi ý kiến, tháng sau có 11.\n>\n> **Rút ra:** giá trị tuyên bố là lắng nghe; giả định ngầm mà thợ học được là \"nói cũng vậy thôi\". Muốn sửa giả định, phải có hành động lặp lại chứ không phải thêm khẩu hiệu.\n\n## 2. Bốn kiểu văn hóa\n\n| Kiểu | Quý nhất | Tuyển ai | Thưởng gì |\n| :--- | :--- | :--- | :--- |\n| **Gia đình** | Gắn bó, tham gia | Người biết hợp tác | Giúp đồng đội |\n| **Sáng tạo** | Thử cái mới | Người tò mò | Ý tưởng, kể cả thử hỏng |\n| **Thị trường** | Kết quả, khách hàng | Người thích ganh đua | Chỉ tiêu đạt được |\n| **Thứ bậc** | Ổn định, đúng quy trình | Người cẩn thận | Ít sai sót |\n\nHartnell và cộng sự (2011) gộp 84 nghiên cứu và thấy ba kiểu gia đình, sáng tạo, thị trường đều liên hệ thuận với hiệu quả, nhưng mạnh ở những mặt khác nhau. Vậy câu hỏi không phải là kiểu nào tốt nhất, mà là kiểu nào hợp với việc bạn cần làm.\n\n## 3. Văn hóa đi vào nhân sự bằng những cửa nào?\n\n1. **Tuyển dụng:** người ta nộp đơn vào nơi thấy hợp, công ty chọn người giống mình, ai không hợp thì rời đi. Vòng này làm văn hóa mạnh lên và cũng dễ làm mọi người giống nhau quá.\n2. **Hội nhập:** tuần đầu dạy người mới giả định ngầm nhanh hơn mọi sổ tay.\n3. **Đánh giá và thưởng:** cái gì được thưởng thì cái đó là văn hóa thật.\n4. **Giữ người:** gắn bó tình cảm giảm là dấu hiệu sớm của nghỉ việc.\n\n> [!EXAMPLE] Ví dụ 8: Văn hóa đo bằng số người ở lại\n> **Dữ liệu:** trong tệp khảo sát, nhóm có gắn bó dưới 2,5 gồm 30 người, 12 người đã nghỉ. Nhóm từ 3,5 trở lên gồm 78 người, 3 người nghỉ.\n>\n> **Tính:** 12/30 = 40% và 3/78 = 3,8%.\n>\n> **Rút ra:** mỗi lần thay một người tốn 18 triệu đồng, nên văn hóa làm người ta muốn ở lại là một khoản tiết kiệm có thật. Nhưng gắn bó thấp có thể do lương hoặc việc nặng, đừng gọi mọi thứ là \"vấn đề văn hóa\".\n\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Bộ phận giao lắp có 30 người, mỗi trưởng nhóm phụ trách 6. Cần bao nhiêu trưởng nhóm? Nếu tăng lên 10 thì còn bao nhiêu, và cần thêm điều kiện gì?\n2. Chọn một câu lạc bộ hoặc công ty bạn biết. Viết cho mỗi tầng văn hóa một ví dụ. Tầng hai và tầng ba có khớp nhau không?\n3. Một công ty muốn \"sáng tạo\" nhưng thưởng cho người ít sai sót nhất. Phân tích và đề xuất một thay đổi về đánh giá.\n\n\n> [!NOTE] Đáp án\n> Câu 1: 5 trưởng nhóm, còn 3 nếu tầm quản lý là 10; cần quy trình rõ, người có kinh nghiệm và quyền tự xử lý tại nhà khách. Câu 2: ví dụ nhìn thấy \"ai cũng ngồi cùng bàn\", tuyên bố \"bình đẳng\", ngầm \"sinh viên năm nhất không nên nói trước\". Câu 3: giá trị tuyên bố trái với giả định ngầm \"đừng sai\"; có thể thưởng cho một thử nghiệm được ghi chép tốt, dù kết quả là không dùng được.\n\n> [!TIP] Hỏi người mới vào ba tháng\n> \"Ở đây điều gì được khen mà không ai viết ra?\" Họ còn đủ mới để thấy lạ, và đủ lâu để biết đúng.\n\n> [!NOTE] Góc nhìn Việt Nam\n> \"Công ty là gia đình\" nghe ấm, nhưng gia đình không sa thải ai và cũng không trả lương tháng. Hãy giữ sự quan tâm của gia đình, và giữ cả hợp đồng, giờ làm, tiêu chí thưởng rõ ràng.\n\n> [!WARNING] Lỗi hay gặp\n> Từ chối ứng viên vì \"không hợp văn hóa\" mà không nói được giá trị nào. Thường đó là \"không giống tôi\".\n\n> Nguồn: tóm tắt nghiên cứu Hartnell, Ou & Kinicki (2011), Organizational Culture and Organizational Effectiveness, Journal of Applied Psychology, đọc qua Consensus; ba tầng văn hóa của Schein là kiến thức chung; số liệu của Mộc Lan là dữ liệu mô phỏng, tính trực tiếp từ tệp.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i12_fc",
      "moduleId": "obeh_m12",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 12: Cơ cấu và văn hóa (6 thẻ)",
      "summary": "Khái niệm chính của Chương 12.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc12_1",
            "front": "Tầm quản lý",
            "back": "Số người báo cáo trực tiếp cho một quản lý."
          },
          {
            "id": "obeh_fc12_2",
            "front": "Chính thức hóa",
            "back": "Mức độ hành vi được chuẩn hóa bằng quy định, quy trình."
          },
          {
            "id": "obeh_fc12_3",
            "front": "Cơ cấu hữu cơ",
            "back": "Tầm rộng, phân quyền, ít quy định; hợp với thay đổi nhanh."
          },
          {
            "id": "obeh_fc12_4",
            "front": "Cơ cấu ma trận",
            "back": "Kết hợp hai cách chia, thường là nghề và dự án; một người có hai sếp."
          },
          {
            "id": "obeh_fc12_5",
            "front": "Giả định ngầm",
            "back": "Tầng sâu nhất của văn hóa, không ai nói ra vì thấy hiển nhiên."
          },
          {
            "id": "obeh_fc12_6",
            "front": "Hút, chọn, rời",
            "back": "Vòng làm cho người trong một tổ chức ngày càng giống nhau."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i12_quiz",
      "moduleId": "obeh_m12",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 12: Cơ cấu và văn hóa (6 câu • 10 phút)",
      "summary": "Sáu câu về yếu tố cơ cấu, kiểu chia bộ phận, hoàn cảnh và văn hóa.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q12_1",
            "type": "SINGLE_CHOICE",
            "content": "Phòng có 96 nhân viên. Tầm quản lý tăng từ 8 lên 12. Số quản lý trực tiếp thay đổi ra sao?",
            "options": [
              {
                "id": "a",
                "text": "Từ 12 xuống 8"
              },
              {
                "id": "b",
                "text": "Từ 8 lên 12"
              },
              {
                "id": "c",
                "text": "Từ 12 xuống 6"
              },
              {
                "id": "d",
                "text": "Không đổi, vẫn 12"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "96/8 = 12 và 96/12 = 8.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 12"
          },
          {
            "id": "obeh_q12_2",
            "type": "SINGLE_CHOICE",
            "content": "Một nhân viên báo cáo cho cả trưởng phòng chuyên môn lẫn trưởng dự án. Đây là cơ cấu nào?",
            "options": [
              {
                "id": "a",
                "text": "Đơn giản"
              },
              {
                "id": "b",
                "text": "Ma trận"
              },
              {
                "id": "c",
                "text": "Chức năng"
              },
              {
                "id": "d",
                "text": "Mạng lưới"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hai tuyến báo cáo cùng lúc là dấu hiệu của ma trận.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 12"
          },
          {
            "id": "obeh_q12_3",
            "type": "SINGLE_CHOICE",
            "content": "Xưởng in thiệp thủ công, mẫu đổi mỗi tuần, khách yêu cầu rất khác nhau. Cơ cấu nào hợp hơn?",
            "options": [
              {
                "id": "a",
                "text": "Cơ học, mọi thay đổi chờ chủ ký"
              },
              {
                "id": "b",
                "text": "Cơ học, với sổ quy trình 200 trang"
              },
              {
                "id": "c",
                "text": "Hữu cơ, phân quyền cho người làm trực tiếp"
              },
              {
                "id": "d",
                "text": "Cơ cấu nào cũng như nhau"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thay đổi nhanh và nhiều ngoại lệ cần quyết định gần công việc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 12"
          },
          {
            "id": "obeh_q12_4",
            "type": "SINGLE_CHOICE",
            "content": "Công ty tuyên bố \"chúng ta là một đội\" nhưng cắt thưởng của ai dành thời gian dạy người mới vì doanh số cá nhân giảm. Đánh giá nào đúng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Văn hóa vẫn là \"một đội\" vì khẩu hiệu không đổi"
              },
              {
                "id": "b",
                "text": "Không liên quan tới nhân sự"
              },
              {
                "id": "c",
                "text": "Chỉ cần in khẩu hiệu to hơn"
              },
              {
                "id": "d",
                "text": "Cách thưởng dạy một giả định ngầm trái với giá trị tuyên bố, và sẽ làm việc dạy người mới biến mất"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Điều được thưởng mới là văn hóa thật. Đánh giá nên tính cả việc giúp người khác tiến bộ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 12"
          },
          {
            "id": "obeh_q12_5",
            "type": "SINGLE_CHOICE",
            "content": "Theo Hartnell và cộng sự, nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ văn hóa thị trường có ích"
              },
              {
                "id": "b",
                "text": "Các kiểu văn hóa khác nhau mạnh ở những mặt hiệu quả khác nhau"
              },
              {
                "id": "c",
                "text": "Văn hóa không liên quan tới hiệu quả"
              },
              {
                "id": "d",
                "text": "Văn hóa gia đình luôn làm giảm kết quả"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ba kiểu gia đình, sáng tạo và thị trường đều liên hệ thuận, với mức độ khác nhau theo từng loại kết quả.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 12"
          },
          {
            "id": "obeh_q12_6",
            "type": "SINGLE_CHOICE",
            "content": "Bạn quý sự ổn định và quy trình rõ ràng. Nơi nào có thể hợp hơn, và bạn nên làm gì trước khi quyết?",
            "options": [
              {
                "id": "a",
                "text": "Nơi có văn hóa thứ bậc; hỏi một người đang làm ở đó về một ngày bình thường"
              },
              {
                "id": "b",
                "text": "Nơi có văn hóa sáng tạo; nhận việc ngay"
              },
              {
                "id": "c",
                "text": "Nơi nào lương cao nhất; không cần hỏi thêm"
              },
              {
                "id": "d",
                "text": "Không nơi nào, vì mọi công ty đều giống nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Biết giá trị của mình rồi kiểm tra bằng người trong cuộc giúp tránh tin vào khẩu hiệu tuyển dụng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 12"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i13_forces",
      "moduleId": "obeh_m13",
      "itemType": "ARTICLE",
      "title": "Bài 13.1: Trường lực và sự kháng cự",
      "summary": "Vẽ lực đẩy và lực cản, đọc sự kháng cự như một nguồn thông tin, và vì sao đừng tin con số 70%.",
      "externalUrl": "https://www.youtube.com/watch?v=MjuGmhYhxgA",
      "contentText": "> Câu hỏi của bài: **người ta chống lại thay đổi, hay chống lại điều họ sợ sẽ mất?**\n\nHọc xong bài này, bạn vẽ và chấm điểm một trường lực, phân loại lý do kháng cự và đọc cẩn thận các con số phổ biến về thay đổi *(CLO1, CLO2, CLO5)*.\n\n## 1. Vì sao một việc cứ đứng yên?\n\nKurt Lewin nhìn mỗi hiện trạng như một thế cân bằng: **lực đẩy** kéo về phía mới, **lực cản** giữ lại phía cũ. Muốn dịch chuyển, có thể tăng lực đẩy hoặc giảm lực cản. Chỉ đẩy mạnh hơn thường làm lực cản mạnh theo; vì vậy hãy bắt đầu bằng việc **gỡ lực cản**.\n\n> [!EXAMPLE] Ví dụ 1: Trường lực của bảng theo dõi đơn\n> **Dữ liệu:** lực đẩy: khách phàn nàn (4), thưởng theo đơn đúng hẹn (3), Bảo ủng hộ (2). Lực cản: sợ bị soi (5), chưa quen dùng (3), mất 10 phút mỗi sáng (2). Điểm từ 1 đến 5.\n>\n> **Tính:** đẩy 4 + 3 + 2 = 9; cản 5 + 3 + 2 = 10, nên việc đứng yên. Khi cam kết bảng không dùng để phạt, \"sợ bị soi\" còn 2: cản còn 7.\n>\n> **Rút ra:** một lời hứa giữ được có tác dụng hơn thêm một khoản thưởng. Điểm số chỉ để cả nhóm cùng nhìn, không phải phép đo chính xác.\n\n\n## 2. Kháng cự nói với ta điều gì?\n\n| Lý do | Câu thường nghe | Việc nên làm |\n| :--- | :--- | :--- |\n| Mất mát thật | \"Rồi ai tính công cho tôi?\" | Bù lại hoặc thương lượng |\n| Không tin lý do | \"Cách cũ vẫn chạy mà\" | Cho xem dữ liệu, nghe phản biện |\n| Sợ không làm được | \"Tôi già rồi, học gì nổi\" | Dạy từng bước, có bạn kèm |\n| Phá thói quen, phá nhóm | \"Tổ tôi quen làm với nhau rồi\" | Giữ nhóm cũ khi có thể |\n| Giữ thể diện | \"Đâu phải ý của tôi\" | Mời góp phần từ đầu |\n\n> [!EXAMPLE] Ví dụ 2: Người phản đối to nhất đã đúng\n> **Tình huống:** một thợ cả phản đối quy định ghi giờ từng cánh tủ. Bảo tính bỏ qua. Hà ngồi lại nghe: anh ấy cho thấy ghi từng cánh tốn 25 phút mỗi ca, còn ghi theo cả tủ chỉ tốn 5 phút mà vẫn biết đơn nào trễ.\n>\n> **Tính:** tiết kiệm 20 phút × 11 tổ = 220 phút mỗi ca, gần 3,7 giờ.\n>\n> **Rút ra:** kháng cự là lời góp ý chưa được lịch sự hóa. Hãy hỏi \"điều gì làm anh lo?\" trước khi hỏi \"sao anh không chịu?\".\n\n\n## 3. Con số 70% từ đâu ra?\n\nBạn sẽ gặp câu \"70% thay đổi trong tổ chức thất bại\". Hughes (2011) lần theo năm nguồn thường được trích và thấy **không nguồn nào có bằng chứng thực nghiệm đủ tin cậy** cho con số ấy. Điều đó không có nghĩa thay đổi dễ; nó nghĩa là đừng dùng con số này để dọa người khác hoặc tự bào chữa.\n\n> [!TIP] Danh sách \"ai mất gì\"\n> Trước khi công bố thay đổi, viết tên từng nhóm và điều họ sẽ mất: tiền, giờ, quyền, tự hào. Ô nào trống thì bạn chưa hỏi họ.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Kháng cự ở đây ít khi thành lời. Dấu hiệu là \"dạ\" rồi việc không nhúc nhích, hoặc tài liệu cứ thất lạc. Hãy đo hành vi, đừng đếm số người gật đầu.\n\n> [!WARNING] Lỗi hay gặp\n> Gọi mọi người phản đối là \"ì\". Người gắn bó nhất với công ty thường phản đối trước, vì họ quan tâm.\n\n> Nguồn: tóm tắt nghiên cứu Hughes (2011), Do 70 Per Cent of All Organizational Change Initiatives Really Fail?, Journal of Change Management, đọc qua Consensus; phân tích trường lực của Lewin là kiến thức chung; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i13_steps",
      "moduleId": "obeh_m13",
      "itemType": "ARTICLE",
      "title": "Bài 13.2: Rã đông, thay đổi, đóng băng lại",
      "summary": "Tạo sự cấp thiết mà không dọa, thí điểm ở một tổ, tính mức giảm thật và giữ cho cách mới không trôi mất.",
      "externalUrl": "https://www.youtube.com/watch?v=Nd1nCcoMVrg",
      "contentText": "> Câu hỏi của bài: **vì sao nhiều cải tiến chạy tốt ba tháng rồi biến mất?**\n\nHọc xong bài này, bạn lập kế hoạch ba giai đoạn, thiết kế một thí điểm có nhóm so sánh và đề xuất cách giữ kết quả *(CLO1, CLO2, CLO5)*.\n\n## 1. Rã đông: vì sao phải đổi?\n\nNgười ta rời chỗ quen khi thấy ở lại có vấn đề **và** thấy chỗ mới tới được. Thiếu vế đầu thì không ai động đậy; thiếu vế sau thì chỉ có hoảng sợ. Cách tạo sự cấp thiết trung thực nhất là để nhân viên **gặp khách hàng**: một buổi chiều nghe hai khách kể chuyện chờ tủ có sức nặng hơn mười biểu đồ.\n\nCần thêm một **nhóm dẫn đường**: không chỉ trưởng bộ phận mà cả những người được tin trong mạng lưới, như Lụa. Tường, Hà, Bảo, Lụa và một thợ sơn trẻ là năm người đủ sức kéo cả xưởng.\n\n## 2. Thay đổi: thử nhỏ, so sánh thật\n\n> [!EXAMPLE] Ví dụ 3: Thí điểm một tổ, giữ một tổ so sánh\n> **Dữ liệu:** trong 8 tuần, tổ A dùng bảng theo dõi; tổ B giữ cách cũ. Đơn trễ của tổ A từ 20 xuống 9 trên 100 đơn; của tổ B từ 22 xuống 19 trên 100 đơn.\n>\n> **Tính:** tổ A giảm 11, tổ B giảm 3. Phần có thể ghi cho bảng: 11 − 3 = 8 đơn trên 100.\n>\n> **Rút ra:** báo cáo \"giảm 11\" là nói quá, vì cả xưởng đang khá lên. Với hai tổ, kết quả mới là gợi ý; nên thử thêm vài tổ rồi mới mở rộng.\n\n\nĐể thí điểm lan ra, bốn điều cần có: người ta **muốn** làm (thấy lợi, thấy được khen), **biết** làm (được sang xem tổ A), **rõ** vai mình và **đủ** phương tiện.\n\n## 3. Đóng băng lại: đổi hệ thống, đừng chỉ đổi lời nói\n\n> [!EXAMPLE] Ví dụ 4: Ba tháng sau\n> **Dữ liệu:** ngay sau thí điểm, tỷ lệ dùng bảng là 95%. Tháng ba còn 60%. Hà thấy cách tính thưởng vẫn theo số tủ, và người mới vào không ai dạy dùng bảng.\n>\n> **Tính:** giảm 95 − 60 = 35 điểm phần trăm chỉ trong ba tháng.\n>\n> **Rút ra:** cách mới chỉ bền khi nó nằm trong thưởng, trong tuần hội nhập và trong lịch họp sáng thứ hai. Sau khi sửa ba chỗ ấy, tỷ lệ trở lại 90%.\n\n\nChuỗi này cũng là một chuỗi việc nhân sự: tuyển, dạy, thưởng, đánh giá. Đó là lý do đổi mới tổ chức mà không đổi nhân sự thì hay trôi mất.\n\n> [!TIP] Ngày kiểm tra thứ 90\n> Ghi sẵn vào lịch: 90 ngày sau khi xong, đếm lại bao nhiêu người còn làm theo cách mới. Con số ấy mới là kết quả của dự án.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Từ giữa tháng Chạp tới rằm tháng Giêng, xưởng gỗ vừa dồn đơn vừa thiếu người. Đừng khởi động thay đổi lớn vào lúc ấy; hãy dùng mùa thấp điểm để thử.\n\n> [!WARNING] Lỗi hay gặp\n> Tuyên bố thắng lợi ở tuần thứ tư. Ban lãnh đạo chuyển sang việc khác, và cả xưởng hiểu rằng việc này đã xong.\n\n> Nguồn: mô hình ba giai đoạn của Lewin là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i13_approaches",
      "moduleId": "obeh_m13",
      "itemType": "ARTICLE",
      "title": "Bài 13.3: Bốn con đường thay đổi và câu hỏi đạo đức",
      "summary": "Nghiên cứu hành động, tìm điều đang tốt, họp nhóm lớn, nhóm học song song: khi nào dùng cách nào.",
      "externalUrl": "https://www.youtube.com/watch?v=VYc7xUlB3GQ",
      "contentText": "> Câu hỏi của bài: **nên bắt đầu từ \"chỗ nào đang hỏng\" hay từ \"lúc nào ta làm tốt nhất\"?**\n\nHọc xong bài này, bạn so sánh bốn cách tiếp cận thay đổi, viết câu hỏi tìm điều đang tốt và nhận ra vấn đề đạo đức, văn hóa *(CLO2, CLO4, CLO5)*.\n\n## 1. Bốn con đường\n\n| Cách | Bắt đầu từ | Hợp khi | Dễ hỏng khi |\n| :--- | :--- | :--- | :--- |\n| **Nghiên cứu hành động** | Một vấn đề và dữ liệu về nó | Vấn đề rõ, cần bằng chứng | Chỉ khảo sát mà không làm |\n| **Tìm điều đang tốt** | Lúc nhóm làm tốt nhất | Nhóm mệt vì bị chê | Dùng để né tin xấu |\n| **Họp nhóm lớn** | Cả hệ thống trong một phòng | Cần hướng đi chung | Kỳ vọng cao rồi im lặng |\n| **Nhóm học song song** | Nhóm thử nghiệm ngoài cơ cấu | Cơ cấu cũ quá cứng | Không ai mang kết quả về |\n\n## 2. Bốn bước tìm điều đang tốt\n\n**Khám phá** lúc tốt nhất, **mơ** về lúc ấy trở thành bình thường, **thiết kế** điều cần có, rồi **thực hiện**.\n\n> [!EXAMPLE] Ví dụ 5: Đơn hàng đẹp nhất năm\n> **Dữ liệu:** trong 600 đơn quý trước, 468 đơn đúng hẹn. Thay vì hỏi về 132 đơn trễ, Hà mời tổ kể về 5 đơn khiến họ tự hào nhất.\n>\n> **Tính:** 468/600 = 78% đơn đã đúng hẹn; đó là một kho bài học lớn hơn hẳn phần trễ.\n>\n> **Rút ra:** cả 5 đơn đều có một điểm chung: người thiết kế xuống xưởng trong ngày đầu tiên. Nhóm biến điều ấy thành quy định cho mọi đơn trên 30 triệu đồng.\n\n\n## 3. Ai được hỏi, ai bị ép?\n\nThay đổi con người luôn kèm câu hỏi đạo đức. Ba điều cần giữ:\n\n- **Riêng tư:** phiếu khảo sát ghi \"ẩn danh\" thì phải thật sự ẩn danh. Tổ có 4 người mà báo cáo theo tổ, tuổi và giới thì ai cũng đoán ra.\n- **Quyền từ chối:** không ép kể chuyện riêng trong hoạt động gắn kết.\n- **Lòng tự trọng:** đừng nói cách cũ là ngu ngốc; những người đang ngồi đó đã xây nên nó.\n\n> [!EXAMPLE] Ví dụ 6: Khảo sát ẩn danh mà không ẩn danh\n> **Tình huống:** bản báo cáo đầu ghi: \"nữ, tổ sơn, trên 50 tuổi, hài lòng 1,8\". Trong tổ sơn chỉ có một người như vậy.\n>\n> **Rút ra:** Hà thu hồi bản ấy, xin lỗi, và đặt quy tắc: không công bố nhóm nào dưới 10 người. Mất vài con số còn hơn mất lòng tin của cả xưởng.\n\nVề văn hóa: nhiều mô hình coi thay đổi là đường thẳng có đầu có cuối, và coi xung đột công khai là lành mạnh. Ở nơi quý sự hài hòa và nghĩ theo vòng, nên đi qua các cuộc nói chuyện riêng trước khi họp chung.\n\n> [!TIP] Ba câu hỏi tìm điều đang tốt\n> \"Kể về một ngày bạn thấy nhóm mình chạy trơn tru nhất. Hôm đó có gì khác? Ta cần gì để tuần sau có một ngày như vậy?\"\n\n> [!NOTE] Góc nhìn Việt Nam\n> Buổi tất niên là dịp tự nhiên để tìm điều đang tốt: mời ba người kể một chuyện đẹp trong năm thay cho bài diễn văn dài.\n\n> [!WARNING] Lỗi hay gặp\n> Dùng \"nghĩ tích cực\" để bỏ qua tai nạn, nợ lương hay quấy rối. Những việc ấy cần xử lý ngay, không cần mơ ước.\n\n> Nguồn: bốn cách tiếp cận thay đổi là kiến thức chung trong giáo trình; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i13_career",
      "moduleId": "obeh_m13",
      "itemType": "ARTICLE",
      "title": "Bài 13.4: Đổi mới nhân sự và con đường của bạn",
      "summary": "Dùng dữ liệu để chọn việc nhân sự nên đổi trước, và lập kế hoạch thích ứng nghề nghiệp 90 ngày. Bài bổ sung cho chuẩn đầu ra 2 và 6.",
      "externalUrl": "https://www.youtube.com/watch?v=eYSdBMymOLI",
      "contentText": "> Câu hỏi của bài: **chỉ có tiền cho một thay đổi về nhân sự, bạn chọn điều gì?**\n\nHọc xong bài này, bạn so sánh các phương án đổi mới nhân sự bằng lợi ích và chi phí, đánh giá tác động tới hiệu quả nhân sự và lập kế hoạch thích ứng cho bản thân *(CLO2, CLO5, CLO6)*.\n\n## 1. Từ dữ liệu tới việc đáng làm trước\n\nBộ phận nhân sự thường được đo bằng việc đã làm: bao nhiêu khóa học, bao nhiêu hồ sơ. **Hiệu quả** nhân sự là điều đã thay đổi: ai ở lại, ai làm tốt lên, bao nhiêu ngày nghỉ ốm giảm đi. Dữ liệu giúp chuyển từ câu thứ nhất sang câu thứ hai.\n\n> [!EXAMPLE] Ví dụ 7: Ba phương án, một ngân sách\n> **Dữ liệu:** mỗi người nghỉ việc tốn 18 triệu đồng để thay. (a) Trao quyền tự quyết cho tổ: tốn 60 triệu, ước tính bớt 9 người nghỉ. (b) Thưởng chuyên cần: tốn 120 triệu, bớt 8 người. (c) Bữa tiệc quý: tốn 40 triệu, bớt 1 người.\n>\n> **Tính:** (a) 9 × 18 − 60 = 102 triệu; (b) 8 × 18 − 120 = 24 triệu; (c) 1 × 18 − 40 = −22 triệu.\n>\n> **Rút ra:** chọn (a). Nếu chỉ bớt được 4 người, (a) vẫn còn 4 × 18 − 60 = 12 triệu, nên quyết định khá vững. Bữa tiệc vẫn có thể đáng làm vì vui, nhưng đừng gọi nó là giải pháp giữ người.\n\n\nCông nghệ mới, kể cả AI, có thể giúp đọc hàng trăm ý kiến hay xếp lịch. Nhưng khi quyết định về một con người (tuyển, phạt, cho nghỉ), hãy giữ ba điều: có người chịu trách nhiệm xem lại, người bị ảnh hưởng được biết lý do, và dữ liệu cá nhân chỉ dùng cho mục đích đã nói.\n\n## 2. Thay đổi bắt đầu từ mình\n\n**Thích ứng nghề nghiệp** gồm bốn thói quen: **lo trước** (nghĩ về tương lai), **làm chủ** (tự quyết và chịu trách nhiệm), **tò mò** (thử vai mới), **tự tin** (tin mình học được). Bạn đã có đủ nguyên liệu: kết quả tính cách và giá trị ở Chương 2, điểm mù ở Chương 3, điều tạo động lực ở Chương 5.\n\n> [!EXAMPLE] Ví dụ 8: Kế hoạch 90 ngày của Hà\n> **Tình huống:** điểm mạnh: lắng nghe. Điểm yếu: ngại nói khi sếp có mặt. Mục tiêu: trình bày 6 lần trong 90 ngày. Mỗi lần nhờ Bảo ghi một điều tốt và một điều cần sửa.\n>\n> **Tính:** 90/6 = 15 ngày một lần. Sau 45 ngày phải có ít nhất 3 lần.\n>\n> **Rút ra:** kế hoạch tốt có hành vi đếm được, có người phản hồi và có mốc giữa đường để chỉnh.\n\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Vẽ trường lực cho một thay đổi bạn muốn ở lớp hoặc nơi làm. Lực cản nào gỡ được rẻ nhất?\n2. Tính lại phương án (b) ở ví dụ 7 nếu thưởng chuyên cần chỉ bớt được 6 người nghỉ. Còn nên làm không?\n3. Viết kế hoạch 90 ngày của bạn: một điểm mạnh, một hành vi đếm được, một người phản hồi, một mốc giữa đường.\n\n\n> [!NOTE] Đáp án\n> Câu 1: thường rẻ nhất là một lời cam kết hoặc một buổi hướng dẫn, không phải tiền. Câu 2: 6 × 18 − 120 = −12 triệu đồng, nên không đáng làm chỉ vì mục đích giữ người; phương án này nhạy với ước tính, khác với phương án (a). Câu 3: thử đưa kế hoạch cho một người bạn; nếu bạn ấy đếm được bạn làm tới đâu thì kế hoạch đạt.\n\n> [!TIP] Lá thư gửi chính mình\n> Viết một trang: \"Sau 90 ngày, tôi muốn người làm chung nói gì về tôi?\" Bỏ vào phong bì, ghi ngày mở. Đây cũng là cách khép lại khóa học này.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Theo Gallup, 9% nhân viên ở Việt Nam thấy gắn kết với công việc. Con số ấy cũng nghĩa là người biết làm cho nơi làm việc tốt lên sẽ rất được cần. Ngành Quản trị nhân lực là chỗ để bắt đầu.\n\n> [!WARNING] Lỗi hay gặp\n> Chờ công ty lo đường nghề nghiệp cho mình. Công ty lo cho nhu cầu của công ty; bản đồ của bạn thì bạn phải vẽ.\n\n> Nguồn: [Gallup, Vietnam](https://www.gallup.com/workplace/707642/state-global-workplace-vietnam-country-level-data.aspx); bốn thói quen thích ứng nghề nghiệp (Savickas) là kiến thức chung; tình huống và con số của Mộc Lan do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i13_fc",
      "moduleId": "obeh_m13",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 13: Thay đổi tổ chức (6 thẻ)",
      "summary": "Khái niệm chính của Chương 13.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "obeh_fc13_1",
            "front": "Trường lực",
            "back": "Thế cân bằng giữa lực đẩy và lực cản của một thay đổi."
          },
          {
            "id": "obeh_fc13_2",
            "front": "Rã đông",
            "back": "Làm cho người ta thấy cần rời khỏi hiện trạng."
          },
          {
            "id": "obeh_fc13_3",
            "front": "Đóng băng lại",
            "back": "Đưa cách mới vào hệ thống thưởng, đào tạo và lịch làm việc."
          },
          {
            "id": "obeh_fc13_4",
            "front": "Nhóm dẫn đường",
            "back": "Những người có uy tín cùng cam kết kéo thay đổi đi tới."
          },
          {
            "id": "obeh_fc13_5",
            "front": "Tìm điều đang tốt",
            "back": "Thay đổi bằng cách học từ lúc nhóm làm tốt nhất."
          },
          {
            "id": "obeh_fc13_6",
            "front": "Thích ứng nghề nghiệp",
            "back": "Lo trước, làm chủ, tò mò và tự tin."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i13_quiz",
      "moduleId": "obeh_m13",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 13: Thay đổi tổ chức (6 câu • 10 phút)",
      "summary": "Sáu câu về trường lực, thí điểm, cách tiếp cận và đổi mới nhân sự.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "obeh_q13_1",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm thí điểm giảm lỗi từ 30 xuống 16 trên 100. Nhóm so sánh giảm từ 28 xuống 23 trên 100. Mức giảm có thể ghi cho thay đổi là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "14 lỗi trên 100"
              },
              {
                "id": "b",
                "text": "5 lỗi trên 100"
              },
              {
                "id": "c",
                "text": "9 lỗi trên 100"
              },
              {
                "id": "d",
                "text": "19 lỗi trên 100"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "(30 − 16) − (28 − 23) = 14 − 5 = 9. Phần 5 có lẽ sẽ xảy ra dù không thay đổi gì.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 13"
          },
          {
            "id": "obeh_q13_2",
            "type": "SINGLE_CHOICE",
            "content": "Theo Lewin, vì sao nên gỡ lực cản trước khi tăng lực đẩy?",
            "options": [
              {
                "id": "a",
                "text": "Đẩy mạnh hơn thường làm lực cản mạnh theo"
              },
              {
                "id": "b",
                "text": "Lực cản không bao giờ thay đổi được"
              },
              {
                "id": "c",
                "text": "Lực đẩy luôn tốn kém hơn"
              },
              {
                "id": "d",
                "text": "Người phản đối nên được bỏ qua"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Áp lực tăng thì phản lực cũng tăng; gỡ nỗi lo làm hiện trạng dịch chuyển với ít căng thẳng hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 13"
          },
          {
            "id": "obeh_q13_3",
            "type": "SINGLE_CHOICE",
            "content": "Báo cáo viết: \"Vì 70% thay đổi thất bại, ta nên dừng dự án\". Phản biện nào mạnh nhất?",
            "options": [
              {
                "id": "a",
                "text": "Con số đúng là 50%"
              },
              {
                "id": "b",
                "text": "Con số này không có bằng chứng thực nghiệm tin cậy, và cũng không nói gì về dự án cụ thể này"
              },
              {
                "id": "c",
                "text": "Mọi thay đổi đều thành công nếu cố gắng"
              },
              {
                "id": "d",
                "text": "Con số này chỉ đúng ở nước ngoài"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hughes xem năm nguồn hay được trích và không thấy bằng chứng đủ tin cậy. Quyết định nên dựa vào dữ liệu của chính dự án.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 13"
          },
          {
            "id": "obeh_q13_4",
            "type": "SINGLE_CHOICE",
            "content": "Đổi mới A tốn 50 triệu đồng và giữ được 5 người; đổi mới B tốn 20 triệu và giữ được 2 người. Thay một người tốn 18 triệu. Xét riêng về tiền, đánh giá nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "A lợi 90 triệu, B lợi 36 triệu; A có lợi hơn"
              },
              {
                "id": "b",
                "text": "B có lợi hơn vì tốn ít tiền hơn"
              },
              {
                "id": "c",
                "text": "Cả hai đều lỗ"
              },
              {
                "id": "d",
                "text": "A lợi 40 triệu, B lợi 16 triệu; A có lợi hơn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "5 × 18 − 50 = 40 và 2 × 18 − 20 = 16. Quên trừ chi phí sẽ thổi phồng lợi ích.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 13"
          },
          {
            "id": "obeh_q13_5",
            "type": "SINGLE_CHOICE",
            "content": "Bước nào giúp cách làm mới bền sau thay đổi?",
            "options": [
              {
                "id": "a",
                "text": "Gửi một thư chúc mừng"
              },
              {
                "id": "b",
                "text": "Chuyển ngay sang dự án khác"
              },
              {
                "id": "c",
                "text": "Cấm nhắc tới cách cũ"
              },
              {
                "id": "d",
                "text": "Đưa vào cách thưởng và tuần hội nhập của người mới"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hệ thống nhân sự giữ hành vi mới khi sự hào hứng ban đầu đã hết.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 13"
          },
          {
            "id": "obeh_q13_6",
            "type": "SINGLE_CHOICE",
            "content": "Kế hoạch phát triển nghề nghiệp nào dễ thực hiện nhất?",
            "options": [
              {
                "id": "a",
                "text": "Trở nên tự tin hơn trong năm nay"
              },
              {
                "id": "b",
                "text": "Đọc nhiều sách về kỹ năng"
              },
              {
                "id": "c",
                "text": "Trình bày 4 lần trong 60 ngày, nhờ một đồng nghiệp ghi phản hồi, xem lại ở ngày 30"
              },
              {
                "id": "d",
                "text": "Đợi công ty cử đi học"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Có hành vi đếm được, người phản hồi và mốc giữa đường để điều chỉnh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 13"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i13_essay",
      "moduleId": "obeh_m13",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, cá nhân: Tự luận cuối kỳ",
      "summary": "Tuần 9: ba câu về bộ phận giao lắp của Mộc Lan, gồm giải thích, đề xuất với 60 triệu đồng và nhìn lại bản thân.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để hỏi lại khái niệm, kiểm tra công thức bảng tính và chính tả. Phân tích, số liệu, lập luận và câu chữ của bài phải là của bạn. Không đưa dữ liệu cá nhân của ai vào công cụ AI. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nBài tự luận cá nhân, 1.500 đến 2.000 từ, nộp tuần 9 *(CLO1, CLO2, CLO4, CLO5, CLO6)*. Trả lời cả ba câu.\n\n## Tình huống: bộ phận giao lắp của Mộc Lan\n\nBộ phận giao lắp có 30 người, trong một năm có 8 người nghỉ. Khảo sát cho thấy khối lượng việc 3,72, quyền tự chủ 2,59, căng thẳng 3,49, hài lòng 2,81, gắn bó 2,97 và điểm hiệu suất 2,98, thấp nhất công ty. Mỗi sáng, lộ trình do văn phòng xếp sẵn; khi khách vắng nhà, tổ phải gọi về xin phép đổi lộ trình và chờ khoảng 20 phút. Khẩu hiệu trong kho ghi \"Khách hàng là trên hết\", còn tiền thưởng tính theo số chuyến. Trưởng bộ phận nói: \"Thanh niên bây giờ không chịu được khổ\".\n\n## Ba câu hỏi\n\n1. **Giải thích (khoảng 600 từ).** Câu nói của trưởng bộ phận mắc lỗi nhận thức nào? Dùng ít nhất ba khái niệm từ ba chương khác nhau để giải thích số người nghỉ, có dẫn số liệu và so với một bộ phận khác trong [tệp khảo sát](https://staging-store.vneconomics.com/assets/obeh01/staff_survey.csv). Nêu một điều mà dữ liệu này không chứng minh được.\n2. **Đề xuất (khoảng 800 từ).** Với 60 triệu đồng, đề xuất một thay đổi trong 90 ngày. Nêu văn hóa thật khác khẩu hiệu ở đâu, vẽ trường lực, thiết kế thí điểm có nhóm so sánh, tính lợi ích theo chi phí thay người 18 triệu đồng, và giao việc cho bộ phận nhân sự.\n3. **Nhìn lại mình (khoảng 300 từ).** Nếu bạn là nhân viên giao lắp, điều gì khiến bạn ở lại hoặc ra đi? Điều đó nói gì về giá trị của bạn và nơi bạn nên tìm việc? Viết một hành vi đếm được bạn sẽ tập trong 30 ngày tới.\n\n\n> [!TIP] Bắt đầu từ câu 2\n> Để hòa vốn, 60 triệu đồng phải giữ được ít nhất 4 người. Nếu đề xuất của bạn khó làm được điều đó, hãy chọn việc rẻ hơn.\n\n> [!WARNING] Kể lại lý thuyết\n> Người đọc đã biết thuyết kỳ vọng. Họ muốn thấy nó giải thích được điều gì ở bộ phận này, và chỗ nào nó không giải thích được.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Dùng khái niệm đúng chỗ (CLO1)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Ít nhất ba khái niệm từ ba chương, gắn với chi tiết của tình huống, chỉ ra đúng lỗi nhận thức."
          },
          {
            "criterion": "Phân tích và phản biện (CLO4)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Số liệu trích đúng, so với một bộ phận khác, nói rõ điều dữ liệu không chứng minh được."
          },
          {
            "criterion": "Đề xuất và tính toán (CLO2, CLO5)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Trong 60 triệu đồng, có thí điểm và nhóm so sánh, tính hòa vốn, gắn với văn hóa thật và việc của nhân sự."
          },
          {
            "criterion": "Nhìn lại bản thân (CLO6)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Nêu được giá trị của mình và một hành vi đếm được trong 30 ngày."
          },
          {
            "criterion": "Trình bày và trích dẫn (CLO4)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Mạch lạc, ít lỗi, nguồn theo APA 7, ghi rõ phần có AI hỗ trợ."
          }
        ]
      },
      "estimatedMinutes": 600,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_orgbeh_078216",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "obeh_i13_final_quiz",
      "moduleId": "obeh_m13",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Hành vi tổ chức (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi nộp bài tự luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "obeh_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Nét tính cách \"ngoan cường, ngăn nắp, giữ lời\" trong mô hình năm yếu tố có tên là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tận tâm"
              },
              {
                "id": "b",
                "text": "Hướng ngoại"
              },
              {
                "id": "c",
                "text": "Dễ chịu"
              },
              {
                "id": "d",
                "text": "Cởi mở với trải nghiệm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đây là nét liên hệ mạnh nhất với kết quả công việc trong các tổng hợp nghiên cứu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Đồng nghiệp trễ một lần, bạn kết luận ngay \"người này lười\" mà không hỏi về đường ngập. Đây là lỗi gì?",
            "options": [
              {
                "id": "a",
                "text": "Hiệu ứng gần đây"
              },
              {
                "id": "b",
                "text": "Lỗi quy kết cơ bản"
              },
              {
                "id": "c",
                "text": "Leo thang cam kết"
              },
              {
                "id": "d",
                "text": "Ỷ lại trong nhóm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ta đánh giá quá cao tính cách và quá thấp hoàn cảnh khi giải thích hành vi của người khác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Kỳ vọng làm được 0,5, kỳ vọng được nhận 0,8, giá trị phần thưởng 0,9. Động lực theo phép nhân là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,73"
              },
              {
                "id": "b",
                "text": "0,40"
              },
              {
                "id": "c",
                "text": "0,36"
              },
              {
                "id": "d",
                "text": "2,20"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "0,5 × 0,8 × 0,9 = 0,36. Vì là phép nhân, tăng yếu tố thấp nhất có tác dụng nhiều nhất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Việc nào cần kênh giao tiếp phong phú nhất?",
            "options": [
              {
                "id": "a",
                "text": "Nhắc giờ họp đã có trong lịch"
              },
              {
                "id": "b",
                "text": "Gửi số tồn kho cuối ngày"
              },
              {
                "id": "c",
                "text": "Thông báo mã phòng họp"
              },
              {
                "id": "d",
                "text": "Giải thích một mẫu thiết kế hoàn toàn mới cho xưởng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Việc mới và mơ hồ cần nhiều dấu hiệu và phản hồi ngay; việc quen, rõ thì tin nhắn là đủ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Hai bộ phận được giao hai mục tiêu trái nhau rồi cãi nhau. Nguồn xung đột nằm ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Tính cách xấu của trưởng bộ phận"
              },
              {
                "id": "b",
                "text": "Cơ cấu và cách đặt mục tiêu"
              },
              {
                "id": "c",
                "text": "Tin truyền miệng"
              },
              {
                "id": "d",
                "text": "Thiếu hoạt động vui chơi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đổi người mà giữ nguyên mục tiêu thì xung đột sẽ quay lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Nhà A được 7 điểm giá và 6 điểm chất lượng; nhà B được 5 và 9. Trọng số giá 0,3, chất lượng 0,7. Chọn nhà nào?",
            "options": [
              {
                "id": "a",
                "text": "Nhà B, 7,8 so với 6,3"
              },
              {
                "id": "b",
                "text": "Nhà A, 6,7 so với 6,2"
              },
              {
                "id": "c",
                "text": "Nhà B, 7,0 so với 6,5"
              },
              {
                "id": "d",
                "text": "Hai nhà bằng điểm nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "A: 0,3 × 7 + 0,7 × 6 = 6,3. B: 0,3 × 5 + 0,7 × 9 = 7,8.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Theo Schein, tầng nào của văn hóa khó thấy nhất nhưng lái hành vi mạnh nhất?",
            "options": [
              {
                "id": "a",
                "text": "Khẩu hiệu trên tường"
              },
              {
                "id": "b",
                "text": "Đồng phục và phòng ốc"
              },
              {
                "id": "c",
                "text": "Giá trị được tuyên bố"
              },
              {
                "id": "d",
                "text": "Giả định ngầm"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chúng được coi là hiển nhiên tới mức không ai nói ra, nên người mới phải tự học qua sai lầm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Công ty muốn nhân viên dám thử cái mới. Thay đổi nhân sự nào khớp nhất với văn hóa ấy?",
            "options": [
              {
                "id": "a",
                "text": "Trừ thưởng cho mỗi ý tưởng thất bại"
              },
              {
                "id": "b",
                "text": "Chỉ tuyển người chưa từng mắc lỗi"
              },
              {
                "id": "c",
                "text": "Đánh giá cả những thử nghiệm được ghi chép tốt dù không thành công"
              },
              {
                "id": "d",
                "text": "In thêm áp phích về sáng tạo"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Điều được thưởng dạy người ta giả định ngầm. Thưởng cho việc thử thì người ta mới dám thử.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Một chương trình hội nhập tốn 45 triệu đồng, giúp số người nghỉ giảm từ 14 xuống 9. Thay một người tốn 18 triệu đồng. Lợi ích ròng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "45 triệu đồng"
              },
              {
                "id": "b",
                "text": "90 triệu đồng"
              },
              {
                "id": "c",
                "text": "117 triệu đồng"
              },
              {
                "id": "d",
                "text": "Lỗ 27 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "(14 − 9) × 18 − 45 = 45 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm 9 người thường trễ hẹn, mỗi người chờ người khác. Bước nào nên làm đầu tiên?",
            "options": [
              {
                "id": "a",
                "text": "Thêm hai người cho đủ sức"
              },
              {
                "id": "b",
                "text": "Chia thành hai nhóm nhỏ, ghi rõ ai làm gì và hạn nào"
              },
              {
                "id": "c",
                "text": "Tổ chức một chuyến đi chơi"
              },
              {
                "id": "d",
                "text": "Chờ nhóm tự ổn định"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhóm nhỏ và đóng góp nhìn thấy được làm giảm ỷ lại và hao hụt phối hợp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm 8 người có bao nhiêu mối liên lạc, và nếu chia thành hai nhóm 4 người thì tổng số mối trong hai nhóm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "16 và 8"
              },
              {
                "id": "b",
                "text": "28 và 14"
              },
              {
                "id": "c",
                "text": "28 và 12"
              },
              {
                "id": "d",
                "text": "56 và 24"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "8 × 7/2 = 28; mỗi nhóm 4 người có 4 × 3/2 = 6, hai nhóm là 12.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Điều nào nên có trong kế hoạch nhóm ngay từ buổi đầu?",
            "options": [
              {
                "id": "a",
                "text": "Tên người sẽ bị phạt"
              },
              {
                "id": "b",
                "text": "Danh sách điểm yếu của từng người"
              },
              {
                "id": "c",
                "text": "Lời cam kết không bao giờ tranh luận"
              },
              {
                "id": "d",
                "text": "Cách quyết định khi ý kiến chia đôi"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chuyện khó được thống nhất khi mọi người còn bình tĩnh thì dễ hơn nhiều lúc đã căng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Một bài báo viết: \"Nhân viên hài lòng làm việc tốt hơn, vì tương quan là 0,18\". Phản biện nào chặt chẽ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Số 0,18 nghĩa là 18% nhân viên hài lòng"
              },
              {
                "id": "b",
                "text": "Mối liên hệ yếu, và tương quan chưa cho biết cái nào gây ra cái nào"
              },
              {
                "id": "c",
                "text": "Tương quan dương chứng minh nguyên nhân"
              },
              {
                "id": "d",
                "text": "Hài lòng không bao giờ liên quan tới hiệu suất"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Có thể làm tốt khiến người ta hài lòng, hoặc cả hai cùng do một yếu tố thứ ba.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm luôn đồng ý với sếp trong mọi cuộc họp. Cách hiểu nào thận trọng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Có thể đồng thuận thật, cũng có thể không ai dám nói; cần hỏi bằng cách ẩn danh"
              },
              {
                "id": "b",
                "text": "Nhóm rất gắn kết nên không cần làm gì"
              },
              {
                "id": "c",
                "text": "Sếp luôn đúng"
              },
              {
                "id": "d",
                "text": "Nhóm nên bị giải tán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Im lặng có nhiều nguyên nhân; hãy tạo kênh an toàn rồi mới kết luận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Thưởng cá nhân tăng doanh số 12% nhưng số lần nhân viên chỉ việc cho nhau giảm 50%, và đơn lỗi tăng. Phân tích nào đầy đủ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chính sách thành công vì doanh số tăng"
              },
              {
                "id": "b",
                "text": "Chính sách thất bại vì mọi phần thưởng đều có hại"
              },
              {
                "id": "c",
                "text": "Nhân viên có vấn đề về tính cách"
              },
              {
                "id": "d",
                "text": "Chính sách đẩy một động lực và làm hại động lực gắn bó; cần tính cả chi phí của đơn lỗi trước khi giữ hay bỏ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nhìn cả hai phía của một chính sách và quy ra chi phí mới đủ để quyết định.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Tổ dùng cách mới giảm lỗi từ 24 xuống 12. Tổ giữ cách cũ giảm từ 25 xuống 20. Nên báo cáo mức giảm nào nhờ cách mới?",
            "options": [
              {
                "id": "a",
                "text": "12 lỗi"
              },
              {
                "id": "b",
                "text": "5 lỗi"
              },
              {
                "id": "c",
                "text": "7 lỗi"
              },
              {
                "id": "d",
                "text": "17 lỗi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "(24 − 12) − (25 − 20) = 12 − 5 = 7.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên việc nhiều, ít quyền quyết và căng thẳng cao, trong khi không thể giảm việc ngay. Giải pháp nào nhắm đúng nguyên nhân?",
            "options": [
              {
                "id": "a",
                "text": "Cho họ tự quyết thứ tự công việc và cách làm trong phạm vi rõ ràng"
              },
              {
                "id": "b",
                "text": "Mời diễn giả nói về suy nghĩ tích cực"
              },
              {
                "id": "c",
                "text": "Tăng số lần kiểm tra trong ngày"
              },
              {
                "id": "d",
                "text": "Khuyên họ ngủ sớm hơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quyền tự chủ là nguồn lực làm giảm tác động của khối lượng việc, và có thể đổi ngay.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Chủ một quán ăn 12 người muốn áp dụng cơ cấu ma trận vì đọc thấy tập đoàn lớn dùng. Lời khuyên nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Áp dụng ngay vì tập đoàn lớn luôn đúng"
              },
              {
                "id": "b",
                "text": "Giữ cơ cấu đơn giản; ma trận chỉ đáng giá khi phải chia người giỏi cho nhiều dự án"
              },
              {
                "id": "c",
                "text": "Thêm ba tầng quản lý trước"
              },
              {
                "id": "d",
                "text": "Thuê ngoài toàn bộ nhà bếp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Cơ cấu phải hợp với quy mô, công việc và môi trường.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Bạn được khen phân tích giỏi nhưng ba người bạn đều nói bạn ít lắng nghe. Theo cửa sổ Johari, nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Bỏ qua, vì họ không hiểu bạn"
              },
              {
                "id": "b",
                "text": "Giải thích để họ đổi ý"
              },
              {
                "id": "c",
                "text": "Coi đó là điểm mù, hỏi thêm một ví dụ cụ thể và tập một hành vi mới"
              },
              {
                "id": "d",
                "text": "Thôi làm việc nhóm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Điều nhiều người thấy mà mình không thấy chính là ô mù; phản hồi cụ thể giúp thu nhỏ nó.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "obeh_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Bạn coi trọng quyền tự quyết. Nơi A trả 12 triệu đồng, mọi việc theo quy trình. Nơi B trả 11 triệu, tự chọn cách làm. Cách quyết định nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chọn nơi A vì hơn 1 triệu đồng"
              },
              {
                "id": "b",
                "text": "Chọn nơi B rồi mới nghĩ ra lý do"
              },
              {
                "id": "c",
                "text": "Để gia đình quyết định thay"
              },
              {
                "id": "d",
                "text": "Đặt trọng số cho lương, tự chủ, cơ hội học trước, rồi chấm hai nơi và hỏi người trong cuộc"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trọng số đặt trước khi chấm giúp giá trị của bạn dẫn đường, và người trong cuộc giúp kiểm tra lời quảng cáo.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 7
    }
  ],
  "announcements": [
    {
      "id": "obeh_ann_welcome",
      "classId": "public_lms_orgbeh_078216",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Hành vi tổ chức (078216)!",
      "content": "Khóa học có 13 chương trong 9 tuần, bám theo đề cương 078216 và thêm bài về văn hóa tổ chức, đổi mới nhân sự và thích ứng nghề nghiệp. Hãy đọc bài hướng dẫn học, mở trang dữ liệu, rồi vào Chương 1 để gặp Hà trong tuần làm việc đầu tiên ở xưởng Mộc Lan. Lập nhóm sớm, vì hồ sơ tình huống bắt đầu từ tuần 2 và thuyết trình ở tuần 5. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-28T12:00:00Z"
    }
  ]
}
OBEH_SEED_JSON;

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
