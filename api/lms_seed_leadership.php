<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Nghệ thuật lãnh đạo (079769)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/leadershipLmsSeed.ts (8 modules, 60 published items).
 */

function ensureLeadershipFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_leadership_079769';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['lead_i07_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'LEAD_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_leadership_079769",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079769",
    "title": "Nghệ thuật lãnh đạo (079769) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 079769 (3 tín chỉ, 9 tuần). Gồm 39 bài giảng ngắn, 39 video, 56 flashcard, 76 câu trắc nghiệm, 3 bài tập và tệp khảo sát mô phỏng 96 nhân viên. Bạn theo Linh, 26 tuổi, lần đầu làm trưởng nhóm ở công ty dịch vụ nhà cửa hư cấu Nhà Gọn: đo hiệu quả lãnh đạo, dùng quyền lực cho đúng, đàm phán, giải quyết xung đột, giữ người, góp ý, ủy quyền, dẫn đội làm việc từ xa và viết kế hoạch thay đổi 90 ngày. Mỗi bài mở bằng một câu hỏi đời thường, có tình huống và phép tính làm lại được.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "LEAD01",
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
        "CLO1 (K2): Đánh giá và đo lường được hiệu quả lãnh đạo; nhận ra lãnh đạo là một quá trình tương tác giữa người lãnh đạo với người thừa hành trong tình huống nhất định.",
        "CLO2 (K3): Xác định và phân tích nguyên nhân của vấn đề bằng tư duy sáng tạo, phản biện, toàn cục; chọn cách lãnh đạo theo tình huống; phân tích quyền lực, ảnh hưởng, động lực, sự thỏa mãn và hiệu suất của cấp dưới.",
        "CLO3 (S1): Giao tiếp hiệu quả khi khai thác ý tưởng và thảo luận nhóm, chọn kênh đa phương tiện phù hợp; đàm phán, thỏa hiệp và giải quyết xung đột.",
        "CLO4 (S2): Tổ chức và lãnh đạo nhóm, nhận xét và phản biện hiệu quả; sắp xếp thời gian và nguồn lực; lãnh đạo bản thân, hành xử chuyên nghiệp, công bằng, chấp nhận sự khác biệt.",
        "CLO5 (A2): Xác định việc cần làm, vạch mục tiêu, bố trí người, phân công, ủy quyền; động viên nhân viên và kiểm soát việc thực hiện."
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
          "week": "Tuần 1 (20g)",
          "topic": "Chương 1: Lãnh đạo là một quá trình",
          "activity": "Trên lớp. Bài 1.1 đến 1.5. Quiz, lập nhóm và viết thỏa thuận nhóm."
        },
        {
          "week": "Tuần 2 (20g)",
          "topic": "Chương 2: Người lãnh đạo: phẩm chất và hành vi",
          "activity": "Trên lớp. Bài 2.1 đến 2.5. Quiz và bắt đầu luân phiên trưởng nhóm."
        },
        {
          "week": "Tuần 3 (20g)",
          "topic": "Chương 3: Quyền lực, ảnh hưởng và xung đột",
          "activity": "Trên lớp. Bài 3.1 đến 3.5. Đóng vai đàm phán theo cặp và làm quiz."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Người dưới quyền: động lực, thỏa mãn và nhóm",
          "activity": "Trên lớp. Bài 4.1 đến 4.5. Quiz và phỏng vấn một người đang lãnh đạo."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Các kỹ năng lãnh đạo",
          "activity": "Trên lớp. Bài 5.1 đến 5.5. Tập nghe và quả quyết theo cặp."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 5: Các kỹ năng lãnh đạo",
          "activity": "Trên lớp. Bài 5.6 đến 5.10. Quiz và chấm nhóm theo mô hình tên lửa."
        },
        {
          "week": "Tuần 7 (15g)",
          "topic": "Chương 6: Tình huống và lãnh đạo theo tình huống",
          "activity": "Trên lớp. Bài 6.1 đến 6.4. Quiz và phân tích tình huống trong nhóm."
        },
        {
          "week": "Tuần 8 (15g)",
          "topic": "Chương 7: Lãnh đạo và thay đổi",
          "activity": "Trên lớp. Bài 7.1 đến 7.5. Quiz và nháp kế hoạch 90 ngày."
        },
        {
          "week": "Tuần 9 (15g)",
          "topic": "Trình bày và tổng kết",
          "activity": "Trên lớp. Thuyết trình Bài tập 2 (20%), nộp hồ sơ Bài tập 1 (30%) và tiểu luận (50%), làm đề tổng hợp."
        }
      ],
      "capstoneScenario": {
        "title": "Dẫn một đội thật, từ tuần đầu tới kế hoạch 90 ngày",
        "description": "Cả khóa, nhóm bạn vừa học vừa là đội để tập lãnh đạo: luân phiên làm trưởng nhóm, phân tích cách lãnh đạo của một người thật, rồi viết tiểu luận có chẩn đoán, lựa chọn, chi phí và cách đo.",
        "deliverables": [
          "Hồ sơ làm việc nhóm và nhật ký trưởng nhóm (Tuần 1 đến 9)",
          "Thuyết trình phân tích một người lãnh đạo (Tuần 9)",
          "Tiểu luận nhóm 3.000 đến 4.000 từ về lãnh đạo (Tuần 9)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Khảo sát 96 nhân viên Nhà Gọn (CSV)",
          "url": "https://staging-store.vneconomics.com/assets/lead01/team_survey.csv",
          "category": "Dữ liệu thực hành"
        },
        {
          "name": "Gallup: người lao động Việt Nam (tiếng Anh)",
          "url": "https://www.gallup.com/workplace/707642/state-global-workplace-vietnam-country-level-data.aspx",
          "category": "Nghiên cứu và số liệu"
        },
        {
          "name": "Gallup: AI trong công việc (tiếng Anh)",
          "url": "https://www.gallup.com/699797/indicator-artificial-intelligence.aspx",
          "category": "Nghiên cứu và số liệu"
        },
        {
          "name": "Thử nghiệm làm việc kết hợp ở Trip.com, Nature 2024 (tiếng Anh)",
          "url": "https://pmc.ncbi.nlm.nih.gov/articles/PMC11208135/",
          "category": "Nghiên cứu và số liệu"
        },
        {
          "name": "Google re:Work: điều gì làm nên đội hiệu quả (tiếng Anh)",
          "url": "https://rework.withgoogle.com/intl/en/guides/understand-team-effectiveness",
          "category": "Học liệu mở"
        },
        {
          "name": "Bộ luật Lao động, văn bản hợp nhất tháng 12 năm 2026",
          "url": "https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/12/221-vbhn-vpqh.signed.pdf",
          "category": "Luật và chính sách"
        },
        {
          "name": "Bốn mô hình về hiệu quả đội nhóm, Hogan (tiếng Anh)",
          "url": "https://info.hoganassessments.com/blog/four-models-of-team-performance",
          "category": "Học liệu mở"
        }
      ]
    },
    "createdAt": "2026-12-28T12:00:00Z",
    "updatedAt": "2026-12-28T12:00:00Z"
  },
  "modules": [
    {
      "id": "lead_m00",
      "classId": "public_lms_leadership_079769",
      "title": "Tổng quan & Định hướng học tập (079769)",
      "description": "Lộ trình 9 tuần (150 giờ), giáo trình, dữ liệu Nhà Gọn và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "lead_m01",
      "classId": "public_lms_leadership_079769",
      "title": "Chương 1: Lãnh đạo là một quá trình",
      "description": "Tuần 1 • CLO1 đến CLO5 • Tam giác lãnh đạo, học từ trải nghiệm, đo hiệu quả và đọc khảo sát",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "lead_m02",
      "classId": "public_lms_leadership_079769",
      "title": "Chương 2: Người lãnh đạo: phẩm chất và hành vi",
      "description": "Tuần 2 • CLO1 đến CLO5 • Tính cách, trí tuệ, đạo đức, hành vi, phong cách và vai trò",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "lead_m03",
      "classId": "public_lms_leadership_079769",
      "title": "Chương 3: Quyền lực, ảnh hưởng và xung đột",
      "description": "Tuần 3 • CLO1 đến CLO5 • Năm nguồn quyền lực, cách gây ảnh hưởng, đàm phán và xung đột",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "lead_m04",
      "classId": "public_lms_leadership_079769",
      "title": "Chương 4: Người dưới quyền: động lực, thỏa mãn và nhóm",
      "description": "Tuần 4 • CLO1 đến CLO5 • Nhu cầu, kỳ vọng, công bằng, thỏa mãn, nhóm, quyết định và Bài tập 1",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "lead_m05",
      "classId": "public_lms_leadership_079769",
      "title": "Chương 5: Các kỹ năng lãnh đạo",
      "description": "Tuần 5 và 6 • CLO1 đến CLO5 • Thời gian, giao tiếp, lắng nghe, phản hồi, kỷ luật, ủy quyền và xây đội",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "lead_m06",
      "classId": "public_lms_leadership_079769",
      "title": "Chương 6: Tình huống và lãnh đạo theo tình huống",
      "description": "Tuần 7 • CLO1 đến CLO5 • Đọc tình huống, Fiedler, con đường tới mục tiêu, Vroom, đội từ xa, AI và Bài tập 2",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "lead_m07",
      "classId": "public_lms_leadership_079769",
      "title": "Chương 7: Lãnh đạo và thay đổi",
      "description": "Tuần 8 và 9 • CLO1 đến CLO5 • Công thức thay đổi, sức hút, chuyển hóa, kế hoạch 90 ngày, tiểu luận và đề tổng hợp",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i00_guide",
      "moduleId": "lead_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 9 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 079769, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **đọc được một tình huống lãnh đạo, đo hiệu quả bằng số liệu, chọn cách dẫn dắt hợp với từng người, nói được những điều khó nói, và viết được kế hoạch 90 ngày cho một đội**. Bạn không cần đang giữ chức vụ nào: nhóm bài tập của bạn chính là đội đầu tiên.\n\nKhóa học bám theo đề cương **Nghệ thuật lãnh đạo (079769)** của ngành Kinh tế số, 3 tín chỉ, **150 giờ**: 45 giờ lý thuyết trên lớp và 105 giờ tự học, trong 9 tuần. Đề cương không yêu cầu môn học trước.\n\n**Tài liệu theo đề cương:**\n\n- Nguyễn Hữu Lam (2014), *Nghệ thuật lãnh đạo*, NXB Lao động – Xã hội, Hà Nội (giáo trình chính).\n- Koontz, Weihrich và Cannice (2020), *Essentials of Management: An International, Innovation, and Leadership Perspective*, McGraw-Hill Education (India).\n- Hughes, Ginnett và Curphy (2019), *Leadership: Enhancing the Lessons of Experience*, McGraw-Hill Education.\n- Phạm Duy Hiếu (2021), *Tôi muốn trở thành nhà lãnh đạo*, NXB Công Thương, Hà Nội.\n- Nguyễn Mạnh Hùng (2019), *Tố chất và kỹ năng lãnh đạo doanh nghiệp*, NXB Khoa học Xã hội, Hà Nội.\n\nBài giảng, ví dụ và câu hỏi ở đây do ban biên tập **tự soạn** từ kiến thức chung và nguồn công khai ghi ở từng bài, không chép từ sách. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Phần được thêm so với đề cương:** kế hoạch tuần của đề cương để Chương 2 và Chương 3 trùng nội dung, và chuẩn đầu ra đòi đàm phán, giải quyết xung đột, ra quyết định nhóm mà không có bài dạy. Vì vậy khóa học để Chương 2 nói về phẩm chất và hành vi, Chương 3 về quyền lực và ảnh hưởng; thêm bài về đàm phán, xung đột, ra quyết định nhóm, đội làm việc từ xa và AI, kỷ luật theo Bộ luật Lao động, kế hoạch 90 ngày; và một tệp khảo sát 96 người để thực hành. Luật và số liệu được kiểm tra đến ngày 28 tháng 12 năm 2026 và còn thay đổi, nên hãy tra lại trước khi dùng.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Trả lời câu hỏi đầu bài** trong một phút, trước khi xem gì khác.\n2. **Xem video**, ghi một điều mới và một điều muốn kiểm tra. Video do các kênh bên ngoài thực hiện, một phần bằng tiếng Anh.\n3. **Đọc bài và thử một việc nhỏ** với người thật trong tuần: một câu hỏi, một lời góp ý, một lần im lặng năm giây.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 9 tuần:** Chương 1 đến 4 mỗi chương một tuần; Chương 5 tuần 5 và 6; Chương 6 tuần 7; Chương 7 tuần 8; tuần 9 thuyết trình, nộp tiểu luận và làm đề tổng hợp. Ba tuần đầu mỗi tuần 20 giờ, các tuần sau 15 giờ, đúng như đề cương.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Làm việc nhóm | 30% | Bài tập 1 |\n| Thuyết trình nhóm | 20% | Bài tập 2 |\n| Tiểu luận cuối kỳ (nhóm) | 50% | Bài tập 3 |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: bài tập 60%, quiz 20% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Theo đề cương, vắng **quá 20%** số buổi thì không được dự đánh giá cuối kỳ, và môn học đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc khi thực hành\n\n- **Tập trên mình trước.** Trước khi áp một mô hình lên người khác, hãy tự chấm mình theo mô hình đó.\n- **Nói về hành vi, đừng dán nhãn.** Mô hình trong khóa để mở cuộc trò chuyện, không để xếp loại con người.\n- **Giữ kín điều người khác tin kể.** Ví dụ mang ra lớp phải đổi tên và được đồng ý.\n- **Nói rõ độ chắc chắn.** Ghi điều nào đã đo, điều nào là phỏng đoán.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i00_tools",
      "moduleId": "lead_m00",
      "itemType": "ARTICLE",
      "title": "Dữ liệu Nhà Gọn và sổ số chuẩn",
      "summary": "Tệp khảo sát tải về được, từ điển dữ liệu, các con số để đối chiếu và bảng công thức.",
      "externalUrl": "",
      "contentText": "**Nhà Gọn** là công ty hư cấu dùng cho cả khóa: ứng dụng đặt dịch vụ dọn dẹp và sửa chữa nhà, 96 nhân viên, 8 đội. Tệp khảo sát do máy tính mô phỏng để luyện tập, không phải của doanh nghiệp hay con người nào.\n\n## 1. Tệp dữ liệu\n\nTải [team_survey.csv](https://staging-store.vneconomics.com/assets/lead01/team_survey.csv): 96 dòng, mỗi dòng là câu trả lời của một nhân viên. Mở bằng bảng tính bất kỳ. Tệp được dùng ở Bài 1.5, 4.3, 6.1 và đề tài 1 của Bài tập 3.\n\n## 2. Từ điển dữ liệu\n\n| Cột | Nghĩa |\n| :--- | :--- |\n| staff_id | Mã nhân viên, không phải tên thật |\n| team | Đội: CS1, CS2 (chăm sóc khách), CLEAN1, CLEAN2 (dọn dẹp), REPAIR1, REPAIR2 (sửa chữa), SALES, BACK (hậu cần) |\n| tenure_months | Số tháng đã làm |\n| clear_goals | \"Tôi biết rõ mục tiêu\", 1 đến 5 |\n| useful_feedback | \"Góp ý tôi nhận được hữu ích\", 1 đến 5 |\n| feels_heard | \"Ý kiến của tôi được lắng nghe\", 1 đến 5 |\n| treated_fairly | \"Tôi được đối xử công bằng\", 1 đến 5 |\n| satisfaction | Mức hài lòng với công việc, 1 đến 5 |\n| performance | Điểm hiệu suất, tối đa 100 |\n| left_within_12m | Có nghỉ việc trong 12 tháng sau đó không: 1 là có, 0 là không |\n\n**Điểm lãnh đạo** của một người là trung bình bốn câu clear_goals, useful_feedback, feels_heard, treated_fairly.\n\n## 3. Sổ số chuẩn\n\nĐối chiếu mọi bài làm và mọi câu trả lời của AI với các bảng này.\n\n| Đội | Điểm lãnh đạo | Hài lòng | Hiệu suất | Đã nghỉ |\n| :--- | ---: | ---: | ---: | ---: |\n| CS1 | 3,88 | 3,67 | 71,7 | 1 |\n| CS2 | 2,75 | 2,33 | 70,2 | 5 |\n| CLEAN1 | 3,50 | 3,83 | 70,3 | 3 |\n| CLEAN2 | 3,10 | 3,25 | 69,2 | 2 |\n| REPAIR1 | 3,67 | 3,50 | 74,2 | 2 |\n| REPAIR2 | 2,98 | 3,00 | 67,5 | 3 |\n| SALES | 3,35 | 3,33 | 69,2 | 1 |\n| BACK | 3,79 | 3,50 | 68,7 | 1 |\n\n| Nhóm theo điểm lãnh đạo | Số người | Đã nghỉ | Tỷ lệ | Hiệu suất |\n| :--- | ---: | ---: | ---: | ---: |\n| Từ 3,5 trở lên | 49 | 4 | 8,2% | 72,9 |\n| Dưới 3,5 | 47 | 14 | 29,8% | 67,2 |\n| **Cả công ty** | **96** | **18** | **18,8%** | **70,1** |\n\n**Tương quan:** hài lòng và hiệu suất 0,30; điểm lãnh đạo và hài lòng 0,52; điểm lãnh đạo và hiệu suất 0,24; điểm lãnh đạo và việc nghỉ -0,30. **Chi phí:** thay một người 24 triệu đồng; CS2 mất 120 triệu đồng một năm.\n\n## 4. Bảng công thức\n\n| Tên | Công thức | Bài |\n| :--- | :--- | :---: |\n| Tỷ lệ nghỉ việc | Số người nghỉ / số người của đội | 1.4 |\n| Chi phí nghỉ việc vượt mức | (Số nghỉ - mức chung) × chi phí thay một người | 1.4 |\n| Động lực kỳ vọng | Làm được × được nhận × đáng | 4.2 |\n| Số cặp trong nhóm | n × (n - 1) / 2 | 4.4 |\n| Chi phí cuộc họp | Số người × số giờ × đơn giá giờ công | 4.5 |\n| Hoàn vốn khi ủy quyền | Phút dạy / phút tiết kiệm mỗi tuần | 5.8 |\n| Điều kiện thay đổi | D × V × F > R | 7.2 |\n| Tác dụng ròng của thay đổi | Mức tăng của đội đổi - mức tăng của đội không đổi | 7.5 |",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i00_teamdoc",
      "moduleId": "lead_m00",
      "itemType": "DOCUMENT",
      "title": "Bài đọc: Google tìm hiểu điều gì làm nên đội hiệu quả",
      "summary": "Hướng dẫn công khai của Google re:Work, dùng cho Bài 5.9 và Bài tập 1 (tiếng Anh).",
      "externalUrl": "https://rework.withgoogle.com/intl/en/guides/understand-team-effectiveness",
      "contentText": "Trang [Google re:Work](https://rework.withgoogle.com/intl/en/guides/understand-team-effectiveness) kể lại Dự án Aristotle, nghiên cứu 180 đội trong công ty. Khi đọc, hãy tìm ba điều: họ định nghĩa \"đội hiệu quả\" thế nào, năm yếu tố xếp theo thứ tự ra sao, và những yếu tố nào không cho thấy liên hệ. Rồi tự hỏi: kết quả ở Google có đúng với nhóm bài tập của bạn không, và làm sao kiểm tra?",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i01_everyone",
      "moduleId": "lead_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Lãnh đạo là việc của mọi người",
      "summary": "Lãnh đạo là một quá trình chứ không phải một chức danh, gặp Linh và công ty Nhà Gọn, và ba hiểu lầm nên bỏ.",
      "externalUrl": "https://www.youtube.com/watch?v=uAy6EawKKME",
      "contentText": "> Câu hỏi của bài: **một nhân viên không có chức vụ gì có thể lãnh đạo không?**\n\nHọc xong bài này, bạn phân biệt lãnh đạo với chức danh, nêu được định nghĩa lãnh đạo như một quá trình và chỉ ra ba hiểu lầm thường gặp *(CLO1)*.\n\n## 1. Người đi cùng bạn suốt khóa học\n\n**Nhà Gọn** là công ty hư cấu cho đặt dịch vụ dọn nhà và sửa chữa qua ứng dụng, có 96 nhân viên chia thành 8 đội, mỗi đội 12 người. **Linh**, 26 tuổi, là nhân viên chăm sóc khách hàng giỏi nhất đội CS1. Sáng thứ hai, giám đốc **Phong** gọi Linh vào và nói: \"Từ hôm nay em phụ trách đội CS2\".\n\nTrong đội CS2 có bốn người ta sẽ gặp nhiều lần: **Hạnh** làm lâu năm và được mọi người nể; **Đạt** mới vào, hăng hái nhưng chưa biết việc; **Thư** rất giỏi mà gần đây im lặng; **Khải** nhanh nhẹn, nóng tính. Mỗi lý thuyết trong khóa sẽ được thử trên bốn người này.\n\n## 2. Lãnh đạo là gì?\n\nKhóa học dùng định nghĩa ngắn này: **lãnh đạo là quá trình ảnh hưởng tới một nhóm người để cùng đạt mục tiêu chung**. Bốn chữ cần gạch chân:\n\n- **Quá trình:** diễn ra theo thời gian, không phải một khoảnh khắc hay một phẩm chất bẩm sinh.\n- **Ảnh hưởng:** người khác thay đổi điều họ nghĩ hoặc làm, chứ không chỉ nghe lệnh cho xong.\n- **Nhóm:** không có người đi cùng thì không có lãnh đạo.\n- **Mục tiêu chung:** dùng người khác cho lợi ích riêng là thao túng, không phải lãnh đạo.\n\nTheo định nghĩa ấy, **chức danh** cho bạn quyền ký giấy tờ, còn lãnh đạo là điều người khác trao cho bạn mỗi ngày. Hạnh không có chức vụ nào, nhưng khi hệ thống sập, cả đội nhìn sang Hạnh trước. Đó là lãnh đạo không chính thức.\n\n> [!EXAMPLE] Ví dụ 1: Ai đang lãnh đạo trong giờ cao điểm?\n> **Tình huống:** chiều thứ sáu, ứng dụng báo lỗi, 80 khách gọi tới trong một giờ. Quản lý cũ của CS2 đang họp. Hạnh kéo ghế ra giữa phòng, chia ba người nghe máy, hai người nhắn tin, một người gọi kỹ thuật; 45 phút sau mọi khách đã được trả lời.\n>\n> **Phân tích:** Hạnh có ảnh hưởng, có nhóm đi theo và có mục tiêu chung, dù không có quyền ra lệnh. Người có chức danh thì vắng mặt.\n>\n> **Rút ra:** hỏi \"ai đang giúp nhóm tiến tới mục tiêu?\" sẽ tìm ra người lãnh đạo nhanh hơn hỏi \"ai là sếp?\".\n\n## 3. Ba hiểu lầm nên bỏ\n\n1. **\"Lãnh đạo là bẩm sinh.\"** Tính cách có góp phần, nhưng kỹ năng học được. Bài 1.3 có số liệu.\n2. **\"Lãnh đạo chỉ cần lẽ thường.\"** \"Muốn nhanh thì đi một mình\" và \"đoàn kết là sức mạnh\" đều là lẽ thường, và ngược nhau. Nghiên cứu giúp ta biết khi nào câu nào đúng.\n3. **\"Chỉ học được lãnh đạo trong trường đời.\"** Trải nghiệm mà không ngẫm lại thì chỉ là sự việc trôi qua. Học lý thuyết cho bạn tên gọi để nhìn thấy điều mình từng bỏ lỡ.\n\n> [!TIP] Bắt đầu lãnh đạo từ hôm nay\n> Chọn một nhóm bạn đang có mặt: nhóm bài tập, câu lạc bộ, ca làm thêm. Tuần này làm một việc giúp nhóm tiến lên mà không ai giao, rồi ghi lại phản ứng của mọi người.\n\n> [!WARNING] Lỗi hay gặp\n> Chờ có chức rồi mới học lãnh đạo. Linh nhận đội mới trong một buổi sáng; ai chưa tập từ trước sẽ phải tập ngay trên lưng 12 con người thật.\n\n> Nguồn: Nhà Gọn, Linh và mọi con số của họ do ban biên tập giả định. Cấu trúc bài theo Chương 1 của đề cương 079769; định nghĩa là cách diễn đạt tổng hợp thường gặp trong giáo trình lãnh đạo.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i01_triangle",
      "moduleId": "lead_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Người lãnh đạo, người thừa hành và tình huống",
      "summary": "Khung ba yếu tố để mổ xẻ mọi tình huống lãnh đạo, và vì sao cùng một cách làm lại thắng ở đội này, thua ở đội kia.",
      "externalUrl": "https://www.youtube.com/watch?v=33P93jJuw0w",
      "contentText": "> Câu hỏi của bài: **Linh làm y hệt sếp cũ của mình, sao đội mới lại không nghe?**\n\nHọc xong bài này, bạn dùng khung ba yếu tố để phân tích một tình huống lãnh đạo và nêu câu hỏi đúng cho từng yếu tố *(CLO1, CLO2)*.\n\n## 1. Ba yếu tố, một kết quả\n\nKhung **tương tác** nhìn lãnh đạo như kết quả của ba yếu tố gặp nhau. Bỏ quên yếu tố nào cũng dẫn tới lời giải thích sai.\n\n| Yếu tố | Câu hỏi cần hỏi | Ở đội CS2 |\n| :--- | :--- | :--- |\n| **Người lãnh đạo** | Tính cách, chuyên môn, kinh nghiệm, cách lên vị trí? | Linh giỏi nghề, mới quản lý lần đầu, được giám đốc chỉ định |\n| **Người thừa hành** | Kỳ vọng, năng lực, động lực, sự gắn kết, lòng tin? | Vừa mất 5 đồng nghiệp trong 12 tháng, dè dặt với sếp mới |\n| **Tình huống** | Việc gì, gấp hay không, nguồn lực, văn hóa, áp lực ngoài? | Mùa cao điểm trước Tết, phần mềm mới, chỉ tiêu tăng |\n\n## 2. Sự tương tác mới là điều đáng nhìn\n\n- **Lãnh đạo và người thừa hành:** Khải tôn trọng người giỏi nghề, nên Linh có điểm cộng; Hạnh từng mong được cất nhắc, nên Linh có điểm trừ. Cùng một Linh, hai mối quan hệ.\n- **Lãnh đạo và tình huống:** khi máy chủ sập, ra lệnh ngắn là đúng; khi bàn lịch trực Tết, ra lệnh ngắn là gây chuyện.\n- **Người thừa hành và tình huống:** Đạt cần hướng dẫn từng bước với phần mềm mới, nhưng tự tin khi trả lời khách cùng lứa tuổi.\n\nNgười thừa hành không phải khán giả. Người dám nói \"cách này sẽ hỏng\" đúng lúc cứu được người lãnh đạo. Vì thế khung này coi **người thừa hành tốt** quan trọng ngang người lãnh đạo tốt.\n\n> [!EXAMPLE] Ví dụ 2: Cùng một buổi họp sáng, hai kết quả\n> **Tình huống:** sếp cũ của Linh ở đội CS1 mở họp 10 phút mỗi sáng, đọc tên người sai sót hôm qua. CS1 cười và sửa ngay. Linh làm đúng như thế ở CS2; ngày thứ ba, Thư xin làm từ xa, Hạnh khoanh tay im lặng.\n>\n> **Phân tích:** người lãnh đạo dùng cùng hành vi. Khác ở người thừa hành: CS1 tin sếp mình sau ba năm; CS2 vừa mất 5 người và nghe tên mình như nghe báo trước ai sẽ đi tiếp.\n>\n> **Rút ra:** trước khi chép một cách làm, hãy hỏi nó đã sống nhờ điều kiện nào.\n\n> [!TIP] Vẽ ba cột trước khi kết luận\n> Khi nghe \"sếp ấy dở\" hay \"nhân viên ấy lười\", vẽ ba cột lãnh đạo, thừa hành, tình huống và ghi ít nhất hai ý mỗi cột. Phần lớn lời chê một người sẽ mềm đi khi cột thứ ba đầy lên.\n\n> [!WARNING] Lỗi hay gặp\n> Quy mọi kết quả cho người lãnh đạo. Đội thắng thì tung hô sếp, đội thua thì thay sếp, trong khi thị trường, nguồn lực và chính đội ngũ mới là phần lớn câu chuyện.\n\n> Nguồn: khung lãnh đạo, người thừa hành và tình huống là khung chung của lĩnh vực, được giáo trình tham khảo của đề cương (Hughes, Ginnett và Curphy) dùng làm trục; ví dụ do ban biên tập tự soạn.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i01_learn",
      "moduleId": "lead_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Học lãnh đạo từ trải nghiệm và từ lớp học",
      "summary": "Vòng hành động, quan sát, suy ngẫm; bằng chứng rằng đào tạo có tác dụng; và cách viết nhật ký lãnh đạo năm phút.",
      "externalUrl": "https://www.youtube.com/watch?v=U1gY8-iWuqI",
      "contentText": "> Câu hỏi của bài: **vì sao có người đi làm mười năm mà chỉ có một năm kinh nghiệm lặp lại mười lần?**\n\nHọc xong bài này, bạn áp dụng vòng hành động, quan sát, suy ngẫm cho một sự việc của chính mình và nêu bằng chứng về hiệu quả của đào tạo lãnh đạo *(CLO1, CLO4)*.\n\n## 1. Vòng xoắn ba bước\n\n1. **Hành động:** bạn làm một việc có thể thành hoặc bại.\n2. **Quan sát:** chuyện gì đã xảy ra, ai phản ứng thế nào, con số nói gì.\n3. **Suy ngẫm:** vì sao lại thế, lần sau đổi điều gì.\n\nLần sau bạn bắt đầu ở chỗ cao hơn, nên hình vẽ là một đường xoắn đi lên chứ không phải vòng tròn. Phần lớn chúng ta làm bước một cả ngày, bước hai vội vàng, và bỏ hẳn bước ba.\n\n## 2. Nhìn lệch: kẻ thù của quan sát\n\nKhi người khác sai, ta thường đổ cho tính cách (\"Đạt cẩu thả\"). Khi mình sai, ta đổ cho hoàn cảnh (\"hôm đó quá đông khách\"). Tâm lý học gọi đó là **lỗi quy kết**. Với người lãnh đạo, lỗi này đắt: nó khiến ta mắng người trong khi thứ hỏng là quy trình.\n\nBài tập chữa: với mỗi sai sót của người khác, viết ra **hai lý do thuộc về hoàn cảnh** trước khi được phép viết một lý do thuộc về tính cách.\n\n## 3. Đào tạo có tác dụng không?\n\nCó, nếu làm đúng cách. Một nghiên cứu tổng hợp năm 2017 gộp **335 mẫu độc lập** về đào tạo lãnh đạo và đo bốn tầng kết quả. Con số dưới đây là độ lớn tác động; khoảng 0,5 được coi là vừa, 0,8 là lớn:\n\n| Tầng | Hỏi điều gì | Tác động |\n| :--- | :--- | :---: |\n| Phản ứng | Người học có thích không | 0,63 |\n| Học được | Có biết thêm không | 0,73 |\n| Áp dụng | Có làm khác đi khi đi làm không | 0,82 |\n| Kết quả | Tổ chức có khá hơn không | 0,72 |\n\nĐiều làm khóa đào tạo hiệu quả hơn: khảo sát nhu cầu trước, có **phản hồi**, dùng nhiều cách dạy và đặc biệt là **thực hành**, chia thành nhiều buổi cách nhau thay vì dồn một ngày. Khóa học này được chia tuần và có bài tập cuối mỗi chương chính vì vậy.\n\n> [!EXAMPLE] Ví dụ 3: Nhật ký năm phút của Linh\n> **Hành động:** đọc tên người sai trong họp sáng, ba ngày liền.\n>\n> **Quan sát:** ngày 1 có 6 người lên tiếng, ngày 2 có 3, ngày 3 có 1. Số lỗi không giảm.\n>\n> **Suy ngẫm:** mình tưởng đang nhắc nhở, họ nghe thành đe dọa. Tuần tới: nêu lỗi mà không nêu tên, hỏi \"quy trình thiếu gì?\", và gặp riêng người cần giúp.\n>\n> **Rút ra:** số người lên tiếng giảm còn 1/6 trong ba ngày. Không ghi lại thì Linh chỉ nhớ \"họp vẫn ổn\".\n\n> [!TIP] Ba câu hỏi trước khi về nhà\n> Hôm nay tôi định làm gì? Điều gì đã xảy ra khác với dự định? Ngày mai tôi đổi một việc nào? Viết tay, không quá năm phút, giữ suốt chín tuần của khóa học.\n\n> [!WARNING] Lỗi hay gặp\n> Đo khóa đào tạo bằng phiếu hài lòng rồi dừng ở đó. Người học thích lớp học chưa có nghĩa là họ làm khác đi vào sáng thứ hai.\n\n> Nguồn: tóm tắt nghiên cứu [Lacerenza và cộng sự (2017)](https://academicnewsletter.sufe.edu.cn/info/370233), Journal of Applied Psychology; ta chỉ đọc phần tóm tắt.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i01_measure",
      "moduleId": "lead_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.4: Đo hiệu quả lãnh đạo",
      "summary": "Bốn nguồn bằng chứng, chi phí nghỉ việc tính bằng tiền, gắn kết ở Việt Nam và thế giới, và phản hồi 360 độ.",
      "externalUrl": "https://www.youtube.com/watch?v=Uld4egt-nSo",
      "contentText": "> Câu hỏi của bài: **đội CS2 đạt đủ chỉ tiêu, vậy quản lý cũ có phải người lãnh đạo giỏi không?**\n\nHọc xong bài này, bạn chọn được thước đo hiệu quả lãnh đạo, tính chi phí nghỉ việc và nêu điểm mạnh, điểm yếu của từng nguồn bằng chứng *(CLO1)*.\n\n## 1. Bốn nguồn bằng chứng\n\n| Nguồn | Ví dụ | Điểm yếu |\n| :--- | :--- | :--- |\n| Kết quả của đội | Doanh số, tỷ lệ giải quyết yêu cầu, chất lượng | Lẫn với thị trường, nguồn lực, may mắn |\n| Cảm nhận của cấp dưới | Khảo sát rõ mục tiêu, công bằng, được lắng nghe | Bị ảnh hưởng bởi thiện cảm chung |\n| Con người ở lại hay đi | Tỷ lệ nghỉ việc, xin chuyển đội, vắng mặt | Đến chậm, khi thấy thì đã muộn |\n| Đánh giá của cấp trên, đồng cấp | Phản hồi 360 độ | Nể nang, trả đũa nếu lộ danh tính |\n\nMột nguồn dễ lừa ta. Ba nguồn cùng chỉ một hướng thì đáng tin.\n\n## 2. Nghỉ việc đổi ra tiền\n\n> [!EXAMPLE] Ví dụ 4: CS2 \"đủ chỉ tiêu\" đã tốn bao nhiêu?\n> **Dữ liệu:** trong 12 tháng, cả công ty có 18 trong 96 người nghỉ; riêng CS2 có 5 trong 12 người. Thay một người tốn khoảng 24 triệu đồng: tuyển 4, đào tạo 8, năng suất hụt trong thời gian học việc 12. Điểm hiệu suất của CS2 là 70,2, toàn công ty 70,1.\n>\n> **Tính:** toàn công ty 18 / 96 = 18,8%; CS2 là 5 / 12 = 41,7%. Chi phí của CS2: 5 × 24 = 120 triệu đồng. Nếu CS2 nghỉ việc ở mức chung thì chỉ mất khoảng 2,25 người, tức 54 triệu đồng. Phần vượt là 66 triệu đồng.\n>\n> **Rút ra:** hiệu suất ngang mức chung nhưng người ra đi gấp hơn hai lần. Chỉ tiêu tháng này đang được trả bằng con người của tháng sau.\n\n## 3. Gắn kết: Việt Nam và thế giới\n\nGallup hỏi người lao động khắp nơi xem họ có nhiệt tình và để tâm tới công việc không. Báo cáo công bố tháng 4 năm 2026 cho biết:\n\n| Chỉ số | Việt Nam | Đông Nam Á | Thế giới |\n| :--- | :---: | :---: | :---: |\n| Gắn kết với công việc | 9% | 25% | 20% |\n| Căng thẳng nhiều trong ngày hôm trước | 13% | 25% | 40% |\n| Cho rằng đang là lúc tốt để tìm việc | 78% | 64% | 52% |\n\nCon số của Việt Nam là trung bình ba năm 2023 đến 2025. Đọc cả bảng: nhân viên ít căng thẳng, thấy dễ tìm việc khác, và rất ít người gắn bó. Đó là hoàn cảnh mà một quản lý tồi sẽ mất người rất nhanh.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Con số 9% đáng suy nghĩ nhưng không nên hiểu là người Việt lười. Khảo sát này chỉ tính \"gắn kết\" khi trả lời ở mức rất cao cho nhiều câu, và thói quen trả lời khiêm tốn khác nhau giữa các nước. So Việt Nam hôm nay với Việt Nam năm trước an toàn hơn so với nước khác.\n\n## 4. Phản hồi 360 độ\n\nCấp trên, đồng cấp, cấp dưới và chính bạn cùng chấm một bộ câu hỏi. Giá trị nằm ở **khoảng cách** giữa điểm tự chấm và điểm người khác chấm. Muốn trung thực cần ba điều kiện: ẩn danh thật (từ 4 người trở lên mỗi nhóm), dùng để phát triển chứ không để xét lương, và có buổi trò chuyện sau khi trả kết quả.\n\n> [!TIP] Đo sớm, đo ít\n> Bốn câu mỗi tháng là đủ: tôi biết mục tiêu của mình; tôi nhận được góp ý hữu ích; ý kiến của tôi được nghe; tôi được đối xử công bằng. Điểm tụt hai tháng liền là chuông báo, sớm hơn đơn xin nghỉ rất lâu.\n\n> [!WARNING] Lỗi hay gặp\n> Chỉ nhìn chỉ tiêu tháng. Người quản lý vắt kiệt đội sẽ có vài quý đẹp, và người kế nhiệm nhận hóa đơn.\n\n> Nguồn: [Gallup, trang dữ liệu Việt Nam](https://www.gallup.com/workplace/707642/state-global-workplace-vietnam-country-level-data.aspx) và [báo cáo 2026](https://www.gallup.com/file/workplace/712607/SOGW_Global-Press-Release-2026-04.pdf). Chi phí thay người là giả định của ban biên tập.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i01_survey",
      "moduleId": "lead_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.5: Đọc khảo sát của tám đội",
      "summary": "Thực hành trên tệp 96 nhân viên: so sánh đội, tìm tương quan và tránh ba cái bẫy khi kết luận về người lãnh đạo.",
      "externalUrl": "https://www.youtube.com/watch?v=DawRdXgWYQg",
      "contentText": "> Câu hỏi của bài: **điểm khảo sát thấp có chứng minh được người quản lý kém không?**\n\nHọc xong bài này, bạn tính điểm trung bình theo đội, đọc hệ số tương quan và viết kết luận có giới hạn rõ ràng về một người lãnh đạo *(CLO1, CLO2)*.\n\n## 1. Mở tệp dữ liệu\n\nTải [team_survey.csv](https://staging-store.vneconomics.com/assets/lead01/team_survey.csv), 96 dòng, mỗi dòng một nhân viên ẩn danh. Bốn câu hỏi về người quản lý chấm từ 1 đến 5: rõ mục tiêu, góp ý hữu ích, được lắng nghe, đối xử công bằng. Trung bình bốn câu gọi là **điểm lãnh đạo**. Dữ liệu do máy tính mô phỏng.\n\n| Đội | Điểm lãnh đạo | Hài lòng | Hiệu suất | Nghỉ việc |\n| :--- | :---: | :---: | :---: | :---: |\n| CS1 | 3,88 | 3,67 | 71,7 | 1 |\n| **CS2** | **2,75** | **2,33** | **70,2** | **5** |\n| CLEAN1 | 3,50 | 3,83 | 70,3 | 3 |\n| CLEAN2 | 3,10 | 3,25 | 69,2 | 2 |\n| REPAIR1 | 3,67 | 3,50 | 74,2 | 2 |\n| REPAIR2 | 2,98 | 3,00 | 67,5 | 3 |\n| SALES | 3,35 | 3,33 | 69,2 | 1 |\n| BACK | 3,79 | 3,50 | 68,7 | 1 |\n\nTrong bảng tính, dùng AVERAGEIF để lấy trung bình theo đội và CORREL để tính tương quan. CS2 thấp nhất ở cả điểm lãnh đạo lẫn hài lòng, và mất nhiều người nhất, nhưng hiệu suất đứng thứ tư trong tám đội.\n\n## 2. Từ con số tới câu hỏi\n\n> [!EXAMPLE] Ví dụ 5: Điểm lãnh đạo và quyết định ra đi\n> **Dữ liệu:** chia 96 người thành hai nhóm. Nhóm chấm quản lý từ 3,5 trở lên: 49 người, 4 người nghỉ. Nhóm chấm dưới 3,5: 47 người, 14 người nghỉ.\n>\n> **Tính:** 4 / 49 = 8,2% và 14 / 47 = 29,8%. Nhóm thứ hai nghỉ nhiều gấp 29,8 / 8,2 = 3,6 lần.\n>\n> **Rút ra:** cảm nhận về quản lý đi cùng với việc nghỉ. Nó đáng để điều tra tiếp, chưa đủ để kết tội ai.\n\nHệ số tương quan giữa hài lòng và hiệu suất trong tệp là **0,30**: có liên hệ, nhưng yếu. Bình phương của nó là 0,09, tức khoảng 9% khác biệt về hiệu suất đi cùng với khác biệt về hài lòng; 91% còn lại do điều khác. Con số 0,30 này không phải ngẫu nhiên: Bài 4.3 sẽ cho thấy nghiên cứu thật cũng tìm ra đúng cỡ đó.\n\n## 3. Ba cái bẫy\n\n1. **Tương quan chưa phải nguyên nhân.** Có thể quản lý kém làm người ta nghỉ. Cũng có thể đội phải trực đêm nên vừa ghét sếp vừa nghỉ.\n2. **Nhóm nhỏ dao động mạnh.** Mỗi đội chỉ có 12 người. Một người đi hay ở đã làm tỷ lệ thay đổi 1 / 12 = 8,3 điểm phần trăm.\n3. **Hiệu ứng hào quang.** Ai quý sếp thì chấm cao cả bốn câu. Bốn câu trông như bốn bằng chứng, thật ra có khi chỉ là một.\n\n> [!TIP] Viết kết luận theo ba câu\n> Câu một: dữ liệu cho thấy gì. Câu hai: có thể giải thích thế nào khác. Câu ba: cần hỏi thêm ai, điều gì. Kết luận thiếu câu hai là lời buộc tội.\n\n> [!WARNING] Lỗi hay gặp\n> Công bố điểm từng quản lý lên bảng tin. Lần khảo sát sau mọi điểm đều đẹp, và bạn mất luôn chiếc nhiệt kế.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Tính lại điểm lãnh đạo của đội REPAIR2 từ tệp và so với bảng trên.\n2. Viết ba câu theo mẫu ở trên về quản lý cũ của CS2.\n3. Nếu CS2 giảm số người nghỉ từ 5 xuống 2, công ty tiết kiệm bao nhiêu mỗi năm?\n\n> [!NOTE] Đáp án\n> Câu 1: bốn điểm trung bình là 2,92, 2,92, 2,75 và 3,33; trung bình của chúng là 2,98. Câu 2: bài tốt nêu 5 trên 12 người nghỉ và điểm 2,75, một cách giải thích khác như lịch trực hay phần mềm, và đề nghị phỏng vấn người đã nghỉ. Câu 3: 3 × 24 = 72 triệu đồng.\n\n> Nguồn: dữ liệu mô phỏng của ban biên tập; mọi con số tính trực tiếp từ tệp.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i01_fc",
      "moduleId": "lead_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tổng quan về lãnh đạo (8 thẻ)",
      "summary": "Khái niệm và thước đo của Chương 1.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "lead_fc01_1",
            "front": "Lãnh đạo",
            "back": "Quá trình ảnh hưởng tới một nhóm người để cùng đạt mục tiêu chung."
          },
          {
            "id": "lead_fc01_2",
            "front": "Lãnh đạo không chính thức",
            "back": "Có ảnh hưởng và người đi theo dù không có chức danh."
          },
          {
            "id": "lead_fc01_3",
            "front": "Khung tương tác",
            "back": "Người lãnh đạo, người thừa hành và tình huống cùng tạo ra kết quả."
          },
          {
            "id": "lead_fc01_4",
            "front": "Vòng xoắn học từ trải nghiệm",
            "back": "Hành động, quan sát, suy ngẫm, rồi hành động ở mức cao hơn."
          },
          {
            "id": "lead_fc01_5",
            "front": "Lỗi quy kết",
            "back": "Đổ lỗi người khác cho tính cách, đổ lỗi mình cho hoàn cảnh."
          },
          {
            "id": "lead_fc01_6",
            "front": "Tỷ lệ nghỉ việc",
            "back": "Số người nghỉ trong kỳ chia cho số nhân viên."
          },
          {
            "id": "lead_fc01_7",
            "front": "Phản hồi 360 độ",
            "back": "Cấp trên, đồng cấp, cấp dưới và bản thân cùng chấm một bộ câu hỏi."
          },
          {
            "id": "lead_fc01_8",
            "front": "Hiệu ứng hào quang",
            "back": "Ấn tượng chung làm mọi điểm chi tiết cùng cao hoặc cùng thấp."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i01_quiz",
      "moduleId": "lead_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan về lãnh đạo (8 câu • 12 phút)",
      "summary": "Tám câu về định nghĩa, khung ba yếu tố, học hỏi và đo lường.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "lead_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Theo định nghĩa của khóa học, lãnh đạo là gì?",
            "options": [
              {
                "id": "a",
                "text": "Một chức danh do tổ chức bổ nhiệm"
              },
              {
                "id": "b",
                "text": "Một tập hợp tính cách bẩm sinh"
              },
              {
                "id": "c",
                "text": "Một quá trình ảnh hưởng tới nhóm để đạt mục tiêu chung"
              },
              {
                "id": "d",
                "text": "Quyền thưởng và phạt nhân viên"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ba yếu tố quyết định là ảnh hưởng, nhóm người và mục tiêu chung. Chức danh hay quyền thưởng phạt có thể có mà vẫn không ai đi theo.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "lead_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Khung tương tác gồm ba yếu tố nào?",
            "options": [
              {
                "id": "a",
                "text": "Người lãnh đạo, người thừa hành, tình huống"
              },
              {
                "id": "b",
                "text": "Mục tiêu, ngân sách, thời hạn"
              },
              {
                "id": "c",
                "text": "Tầm nhìn, sứ mệnh, giá trị"
              },
              {
                "id": "d",
                "text": "Cấp trên, đồng cấp, cấp dưới"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kết quả lãnh đạo sinh ra khi ba yếu tố này gặp nhau; thiếu một yếu tố thì lời giải thích sẽ lệch.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "lead_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Một cách họp thành công ở đội CS1 nhưng thất bại ở CS2. Khung ba yếu tố giải thích thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Người lãnh đạo ở CS2 thiếu tố chất bẩm sinh"
              },
              {
                "id": "b",
                "text": "Cùng một hành vi nhưng người thừa hành và tình huống khác nhau"
              },
              {
                "id": "c",
                "text": "Cách họp ấy vốn sai, CS1 chỉ gặp may"
              },
              {
                "id": "d",
                "text": "Nhân viên CS2 kém năng lực hơn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "CS2 vừa mất nhiều đồng nghiệp và chưa có lòng tin, nên lời nhắc nghe thành lời đe dọa. Dữ liệu không cho thấy họ kém năng lực.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "lead_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên mới nhập sai đơn. Phản ứng nào tránh được lỗi quy kết?",
            "options": [
              {
                "id": "a",
                "text": "Ghi vào hồ sơ rằng người này cẩu thả"
              },
              {
                "id": "b",
                "text": "Nhắc cả đội rằng người mới thường kém"
              },
              {
                "id": "c",
                "text": "Bỏ qua vì ai cũng có lúc sai"
              },
              {
                "id": "d",
                "text": "Hỏi xem màn hình nhập liệu và phần hướng dẫn có chỗ nào dễ nhầm"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lỗi quy kết là vội đổ cho tính cách. Xét hoàn cảnh trước vẫn cho phép sửa lỗi; bỏ qua thì không học được gì.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "lead_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Theo nghiên cứu tổng hợp năm 2017, điều nào giúp đào tạo lãnh đạo hiệu quả hơn?",
            "options": [
              {
                "id": "a",
                "text": "Dồn toàn bộ vào một ngày"
              },
              {
                "id": "b",
                "text": "Chỉ nghe giảng để tiết kiệm thời gian"
              },
              {
                "id": "c",
                "text": "Bỏ khâu khảo sát nhu cầu"
              },
              {
                "id": "d",
                "text": "Có thực hành, có phản hồi và chia thành nhiều buổi"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phân tích nhu cầu, phản hồi, nhiều phương pháp với thực hành và các buổi cách nhau đều đi cùng hiệu quả cao hơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "lead_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Một đội 15 người có 3 người nghỉ trong năm. Thay mỗi người tốn 20 triệu đồng. Tỷ lệ nghỉ và chi phí là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "15% và 45 triệu đồng"
              },
              {
                "id": "b",
                "text": "20% và 300 triệu đồng"
              },
              {
                "id": "c",
                "text": "20% và 60 triệu đồng"
              },
              {
                "id": "d",
                "text": "5% và 60 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "3 / 15 = 20%, và 3 × 20 = 60 triệu đồng. Nhân cả 15 người là tính nhầm số người phải thay.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "lead_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Đội A đạt 103% chỉ tiêu, nghỉ việc 40%. Đội B đạt 98%, nghỉ việc 5%. Nhận định nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chưa đủ kết luận; cần tính chi phí thay người và hỏi lý do nghỉ"
              },
              {
                "id": "b",
                "text": "Quản lý A giỏi hơn vì vượt chỉ tiêu"
              },
              {
                "id": "c",
                "text": "Quản lý B giỏi hơn vì ít người nghỉ"
              },
              {
                "id": "d",
                "text": "Hai người ngang nhau vì bù trừ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Một thước đo dễ lừa ta. Chênh lệch nghỉ việc rất lớn cần đổi ra tiền và tìm nguyên nhân trước khi xếp hạng người lãnh đạo.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "lead_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Trong một khảo sát, người chấm quản lý thấp nghỉ việc gấp 3 lần người chấm cao. Câu nào diễn đạt đúng?",
            "options": [
              {
                "id": "a",
                "text": "Quản lý kém gây ra việc nghỉ, đã chứng minh xong"
              },
              {
                "id": "b",
                "text": "Hai điều đi cùng nhau; cần xét thêm nguyên nhân chung như ca trực"
              },
              {
                "id": "c",
                "text": "Hai điều không liên quan vì đây chỉ là khảo sát"
              },
              {
                "id": "d",
                "text": "Cần thay toàn bộ quản lý điểm thấp ngay"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tương quan cho biết nên nhìn vào đâu. Nguyên nhân chung, như lịch trực đêm, có thể tạo ra cả hai con số.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i02_traits",
      "moduleId": "lead_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Tính cách nào hợp với lãnh đạo?",
      "summary": "Năm nhóm tính cách lớn, bằng chứng từ 73 mẫu nghiên cứu, và vì sao người hướng nội vẫn lãnh đạo tốt.",
      "externalUrl": "https://www.youtube.com/watch?v=IB1FVbo8TSs",
      "contentText": "> Câu hỏi của bài: **có phải cứ nói to, tự tin thì làm sếp giỏi?**\n\nHọc xong bài này, bạn mô tả năm nhóm tính cách lớn, đọc đúng độ mạnh của mối liên hệ giữa tính cách và lãnh đạo *(CLO1, CLO2)*.\n\n## 1. Từ \"vĩ nhân\" tới năm nhóm tính cách\n\nĐầu thế kỷ 20, người ta tin nhà lãnh đạo là những con người đặc biệt và đi tìm danh sách phẩm chất của họ. Danh sách dài mãi mà không khớp nhau. Tới khi tâm lý học gom tính cách về **năm nhóm lớn**, kết quả mới rõ dần.\n\n| Nhóm | Người điểm cao | Liên hệ với lãnh đạo |\n| :--- | :--- | :---: |\n| Hướng ngoại | Chủ động, thích giao tiếp, muốn dẫn dắt | 0,31 |\n| Tận tâm | Có kế hoạch, giữ lời, làm tới nơi | 0,28 |\n| Cởi mở | Tò mò, thích cái mới | 0,24 |\n| Dễ chịu | Ấm áp, hợp tác | 0,08 |\n| Bất ổn cảm xúc | Dễ lo lắng, dễ nổi nóng | -0,24 |\n\nCác con số do một nghiên cứu tổng hợp năm 2002 gộp **222 hệ số tương quan từ 73 mẫu**. Dùng cả năm nhóm cùng lúc, hệ số tương quan bội là 0,48.\n\n## 2. 0,48 là nhiều hay ít?\n\n> [!EXAMPLE] Ví dụ 1: Tính cách giải thích được bao nhiêu?\n> **Tính:** bình phương 0,48 được 0,23. Vậy năm nhóm tính cách đi cùng khoảng 23% khác biệt về lãnh đạo; 77% còn lại đến từ kỹ năng, nhóm, tình huống và sai số đo. Riêng hướng ngoại: bình phương 0,31 là 0,096, chưa tới 10%.\n>\n> **Phân tích:** hướng ngoại liên hệ khá đều với cả hai việc: được nhìn nhận là lãnh đạo, và lãnh đạo có hiệu quả. Hãy tách hai việc đó ra khi tuyển người: phòng họp thường nghe người nói nhiều trước khi biết người ấy làm được gì.\n>\n> **Rút ra:** tính cách cho bạn xuất phát điểm, không quyết định đích đến.\n\nHệ số 0,08 của nhóm **dễ chịu** cũng đáng bàn. Người dễ chịu được quý mến, nhưng công việc lãnh đạo có lúc phải nói \"không\", phải phân xử, phải nhắc lỗi. Được yêu quý và lãnh đạo tốt là hai thước đo khác nhau.\n\n## 3. Linh là người hướng nội\n\nLinh thích một cuộc nói chuyện hai người hơn bục phát biểu. Thay vì đóng vai người khác, Linh dùng điểm mạnh và **thiết kế quanh điểm yếu**:\n\n- Họp cả đội rút còn 8 phút, thêm 12 cuộc trò chuyện riêng 20 phút mỗi hai tuần.\n- Viết trước ba ý chính để không phải ứng khẩu.\n- Mời Khải, người thích nói, dẫn phần khởi động buổi sáng.\n\nThời gian cho các cuộc trò chuyện riêng là 12 × 20 = 240 phút, tức 4 giờ mỗi hai tuần. Đó là khoản đầu tư ta sẽ kiểm lại ở Bài 5.3.\n\n> [!TIP] Dùng bài trắc nghiệm tính cách cho đúng chỗ\n> Dùng để hiểu mình và trò chuyện với đồng đội, đừng dùng để loại người. Kết quả 0,48 là của số đông; với một cá nhân cụ thể, dự đoán vẫn sai rất nhiều.\n\n> [!WARNING] Lỗi hay gặp\n> Chọn người nói hay nhất buổi phỏng vấn nhóm làm trưởng nhóm. Bạn vừa đo khả năng nói trong 30 phút, chưa đo khả năng dẫn dắt trong 12 tháng.\n\n> Nguồn: tóm tắt nghiên cứu [Judge, Bono, Ilies và Gerhardt (2002)](https://academicnewsletter.sufe.edu.cn/info/372622), Journal of Applied Psychology. Phần bình phương hệ số do ban biên tập tính.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i02_intelligence",
      "moduleId": "lead_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Trí tuệ, cảm xúc và khả năng đọc người",
      "summary": "Vì sao thông minh chỉ giúp lãnh đạo một phần, bốn kỹ năng cảm xúc và cách tập chúng trong công việc.",
      "externalUrl": "https://www.youtube.com/watch?v=7Qv0o1oh9f4",
      "contentText": "> Câu hỏi của bài: **vì sao người giỏi nhất phòng nhiều khi lại là người quản lý khó chịu nhất?**\n\nHọc xong bài này, bạn giải thích vai trò của trí tuệ và kỹ năng cảm xúc, nhận ra cảm xúc của mình và của người khác trong một tình huống *(CLO2, CLO4)*.\n\n## 1. Thông minh giúp tới đâu?\n\nMột nghiên cứu tổng hợp năm 2004 gộp **151 mẫu độc lập** và thấy hệ số tương quan giữa trí tuệ và lãnh đạo là 0,21, hoặc 0,27 sau khi hiệu chỉnh. Có, nhưng **thấp hơn nhiều người tưởng**. Hai lý do dễ hiểu:\n\n- **Khi căng thẳng, người ta nghĩ kém đi.** Cũng nghiên cứu ấy cho thấy mức căng thẳng của người lãnh đạo làm thay đổi lợi ích của trí tuệ.\n- **Ý hay mà không nói ra thì vô ích.** Trí tuệ chỉ có tác dụng với đội khi người lãnh đạo chỉ rõ việc cần làm và người khác chịu nghe.\n\nTách trí tuệ thành ba loại sẽ dễ dùng hơn: **phân tích** (giải bài toán), **sáng tạo** (tìm cách mới) và **thực tiễn** (biết ở đây việc chạy thế nào). Hạnh không giỏi bảng tính, nhưng biết khách nào chỉ cần gọi lại trước năm giờ là yên. Đó là trí tuệ thực tiễn.\n\n## 2. Bốn kỹ năng cảm xúc\n\n| Kỹ năng | Hỏi mình | Dấu hiệu thiếu |\n| :--- | :--- | :--- |\n| Nhận ra cảm xúc của mình | Lúc này tôi đang giận, lo hay ngượng? | Nói \"tôi hoàn toàn bình thường\" bằng giọng gắt |\n| Quản lý nó | Tôi cần 10 phút trước khi trả lời không? | Tin nhắn gửi lúc 23 giờ phải xóa vào buổi sáng |\n| Đọc cảm xúc người khác | Người này nói gì, và cơ thể họ nói gì? | Ngạc nhiên khi có người nộp đơn nghỉ |\n| Dùng cảm xúc trong quan hệ | Người này cần được giải quyết hay được nghe? | Đưa lời khuyên khi người ta chưa nói xong |\n\nKhái niệm \"trí tuệ cảm xúc\" rất nổi tiếng và cũng bị thổi phồng. Nên coi nó là **bốn kỹ năng tập được**, đừng coi là một chỉ số thần kỳ quyết định 80% thành công như vài cuốn sách quảng cáo.\n\n> [!EXAMPLE] Ví dụ 2: Thư im lặng\n> **Tình huống:** Thư, người từng góp nhiều ý nhất, ba tuần nay chỉ nói \"vâng\". Chỉ tiêu vẫn đạt. Linh có thể kết luận \"ổn rồi\".\n>\n> **Phân tích:** dữ kiện là sự thay đổi so với chính Thư, không phải so với người khác. Im lặng ở một người hay nói là tín hiệu mạnh hơn im lặng ở người vốn ít lời.\n>\n> **Rút ra:** Linh mở lời bằng điều quan sát được: \"Ba tuần nay chị ít nghe ý kiến của em. Có chuyện gì chị nên biết không?\". Câu này không phán xét và để cửa mở.\n\n> [!TIP] Gọi tên cảm xúc\n> Trước cuộc nói chuyện khó, viết một câu: \"Tôi đang cảm thấy ... vì ...\". Gọi được tên thì cảm xúc bớt cầm lái.\n\n> [!WARNING] Lỗi hay gặp\n> Hiểu \"kỹ năng cảm xúc\" là luôn dễ dãi. Đọc đúng cảm xúc của Khải giúp Linh chọn lúc và chọn cách nói, chứ không miễn cho Khải khỏi phải nghe điều khó nghe.\n\n> Nguồn: tóm tắt nghiên cứu Judge, Colbert và Ilies (2004), Intelligence and Leadership, Journal of Applied Psychology, đọc qua Consensus. Ba loại trí tuệ theo cách chia quen thuộc của Sternberg; phần kỹ năng cảm xúc là kiến thức chung.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i02_values",
      "moduleId": "lead_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Giá trị và đạo đức của người lãnh đạo",
      "summary": "Giá trị là gì, bốn cái cớ khiến người tử tế làm sai, và phép thử bốn câu trước khi quyết định.",
      "externalUrl": "https://www.youtube.com/watch?v=5rlErDNz8TY",
      "contentText": "> Câu hỏi của bài: **bạn sẽ làm gì nếu sếp bảo \"ghi giúp anh là khách đã hài lòng\"?**\n\nHọc xong bài này, bạn nêu các giá trị dẫn dắt quyết định của mình, nhận ra lời tự bào chữa và dùng phép thử bốn câu cho một tình huống khó *(CLO2, CLO4)*.\n\n## 1. Giá trị là thứ bạn chọn khi phải trả giá\n\n**Giá trị** là niềm tin bền vững về điều gì quan trọng: công bằng, trung thực, an toàn, thành tích, tự do, lòng trung thành. Ai cũng nói mình trung thực. Ta chỉ biết giá trị thật của một người khi hai điều tốt **đụng nhau** và người ấy phải bỏ một.\n\nNhân viên không đọc bảng \"giá trị cốt lõi\" treo ở sảnh. Họ nhìn xem ai được thăng chức, lỗi nào được bỏ qua, và sếp làm gì khi không ai nhìn. **Hành vi của người lãnh đạo là văn bản nội quy được đọc nhiều nhất.**\n\n## 2. Người tử tế làm sai bằng cách nào?\n\nÍt ai thức dậy với ý định gian dối. Người ta trượt từng bước nhờ những **lời tự bào chữa** nghe rất hợp lý:\n\n| Lời bào chữa | Nghe như | Câu hỏi đáp lại |\n| :--- | :--- | :--- |\n| Mục đích cao cả | \"Vì cả đội mà\" | Đội có đồng ý nếu biết không? |\n| Đẩy trách nhiệm | \"Sếp bảo vậy\" | Tên ai ký ở cuối? |\n| Nói giảm | \"Chỉnh số cho đẹp\" | Gọi đúng tên thì việc này là gì? |\n| So với người tệ hơn | \"Công ty kia còn làm quá hơn\" | Nếu không ai khác làm thì sao? |\n\n> [!EXAMPLE] Ví dụ 3: 120 phiếu khách hàng\n> **Tình huống:** tháng này CS2 thu 120 phiếu, 96 phiếu hài lòng, tức 80%. Chỉ tiêu để đội được thưởng là 85%. Trưởng nhóm kinh doanh gợi ý: \"Bỏ 7 phiếu xấu của khách khó tính ra là vừa\".\n>\n> **Tính:** 96 / 113 = 85,0%. Mẹo ấy đúng về số học.\n>\n> **Phân tích:** gọi đúng tên thì đây là xóa dữ liệu bất lợi để nhận tiền thưởng. Bảy khách kia có thể đang chỉ ra đúng một lỗi, chẳng hạn thợ đến trễ.\n>\n> **Rút ra:** Linh báo 80%, kèm ba nguyên nhân chính. Đội mất thưởng tháng này, và mọi người biết rằng con số của Linh là thật.\n\n## 3. Phép thử bốn câu\n\n1. **Hợp pháp không?** Nếu không thì dừng ngay.\n2. **Công bằng không?** Đặt mình vào chỗ người chịu thiệt nhất.\n3. **Công khai được không?** Nếu ngày mai cả công ty đọc được email này thì sao?\n4. **Lặp lại được không?** Nếu ai cũng làm thế thì nơi này trở thành gì?\n\n> [!NOTE] Góc nhìn Việt Nam\n> Trong văn hóa trọng tình, từ chối cấp trên là khó. Một cách nói giữ được cả hai: \"Em muốn giúp anh đạt chỉ tiêu. Số này mà sửa thì sau này anh khó giải thích. Cho em hai ngày, em gọi lại 24 khách chưa hài lòng\". Bạn từ chối **việc**, không từ chối **người**, và đưa ra một lối khác.\n\n> [!TIP] Viết ba giá trị của bạn thành hành vi\n> Đừng viết \"tôn trọng\". Hãy viết \"tôi không cầm điện thoại khi nhân viên đang nói\". Giá trị viết thành hành vi thì người khác kiểm tra được.\n\n> [!WARNING] Lỗi hay gặp\n> Coi đạo đức là chuyện của những vụ lớn. Phần lớn sai phạm lớn bắt đầu bằng một con số nhỏ được \"làm tròn giúp\".\n\n> Nguồn: các kiểu tự bào chữa tóm lược từ lý thuyết \"tách rời đạo đức\" của Bandura, kiến thức chung; tình huống giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i02_behavior",
      "moduleId": "lead_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Hành vi: quan tâm công việc và quan tâm con người",
      "summary": "Hai chiều hành vi trong nghiên cứu Ohio và Michigan, lưới quản trị, và số liệu cho biết chiều nào giúp điều gì.",
      "externalUrl": "https://www.youtube.com/watch?v=1TBuarqUXDY",
      "contentText": "> Câu hỏi của bài: **nên làm sếp nghiêm hay sếp hiền?**\n\nHọc xong bài này, bạn phân biệt hai chiều hành vi lãnh đạo, định vị một người trên lưới quản trị và chọn hành vi cần tăng thêm *(CLO1, CLO2)*.\n\n## 1. Từ \"là ai\" sang \"làm gì\"\n\nTính cách khó đổi, hành vi thì đổi được từ chiều nay. Từ cuối thập niên 1940, các nhóm nghiên cứu ở Đại học Bang Ohio và Đại học Michigan hỏi hàng nghìn nhân viên xem sếp họ **làm** gì, và cùng tìm ra hai chiều:\n\n- **Quan tâm công việc** (thiết lập cấu trúc): nói rõ mục tiêu, phân việc, đặt hạn, theo dõi chất lượng.\n- **Quan tâm con người** (quan tâm): lắng nghe, tôn trọng, hỗ trợ khi khó, để ý tới đời sống của nhân viên.\n\nPhát hiện quan trọng: đây là **hai trục độc lập**, không phải hai đầu của một cây thước. Một người có thể cao cả hai. Câu hỏi \"nghiêm hay hiền\" vì vậy đặt sai.\n\n## 2. Con số nói gì?\n\nMột nghiên cứu tổng hợp năm 2004 gộp khoảng 160 hệ số tương quan cho mỗi chiều:\n\n| Chiều | Liên hệ chung với kết quả lãnh đạo | Mạnh hơn ở |\n| :--- | :---: | :--- |\n| Quan tâm con người | 0,48 | Sự hài lòng, động lực, đánh giá hiệu quả người lãnh đạo |\n| Quan tâm công việc | 0,29 | Kết quả của nhóm và tổ chức, hơn một chút |\n\n> [!EXAMPLE] Ví dụ 4: Đọc điểm của hai quản lý\n> **Dữ liệu:** trong tệp khảo sát, đội BACK chấm quản lý \"rõ mục tiêu\" 4,00, \"được lắng nghe\" 4,08, nhưng \"góp ý hữu ích\" chỉ 3,42. Đội CS2 chấm lần lượt 2,58, 3,17 và 2,83.\n>\n> **Phân tích:** quản lý BACK cao cả hai chiều, còn thiếu một thói quen góp ý. Ở CS2, điểm thấp nhất trong ba là \"rõ mục tiêu\", thuộc chiều công việc. Đội mệt mỏi này không chỉ cần được thương; họ cần biết hôm nay phải làm gì.\n>\n> **Rút ra:** tuần đầu Linh viết lại mục tiêu của từng ca lên bảng trắng. Rõ ràng cũng là một dạng tử tế.\n\n## 3. Lưới quản trị\n\nBlake và Mouton vẽ hai chiều thành lưới, mỗi trục từ 1 đến 9. Số đầu là quan tâm công việc, số sau là quan tâm con người:\n\n```text\n people\n   9 | 1,9 country club            9,9 team\n     |\n   5 |              5,5 middle\n     |\n   1 | 1,1 absent                  9,1 command\n     +------------------------------------------\n       1              5              9   task\n```\n\n- **9,1 chỉ huy:** xong việc, cạn người.\n- **1,9 câu lạc bộ:** vui vẻ, trễ hẹn.\n- **1,1 vắng mặt:** có chức mà không có người.\n- **5,5 ở giữa:** mỗi thứ một nửa, không ai phàn nàn, không ai hứng khởi.\n- **9,9 đồng đội:** mục tiêu cao, quan tâm thật.\n\nTác giả coi 9,9 là tốt nhất ở mọi nơi. Chương 6 sẽ phản biện: có lúc tình huống đòi hỏi nghiêng hẳn về một phía.\n\n> [!TIP] Cộng thêm, đừng đổi vai\n> Nếu bạn đang mạnh về công việc, thêm một hành vi quan tâm nhỏ mỗi ngày, chẳng hạn hỏi thăm một người trước khi giao việc. Đừng cố biến thành người khác; đội sẽ thấy lạ và nghi ngờ.\n\n> [!WARNING] Lỗi hay gặp\n> Nghĩ rằng quan tâm con người là mềm yếu, còn đòi hỏi cao là vô tình. Số liệu cho thấy cả hai chiều cùng giúp; người giỏi đòi hỏi cao vì tin nhân viên làm được.\n\n> Nguồn: tóm tắt nghiên cứu Judge, Piccolo và Ilies (2004), The Forgotten Ones, Journal of Applied Psychology, đọc qua Consensus: 163 hệ số cho quan tâm con người, 159 cho quan tâm công việc. Số của đội lấy từ dữ liệu mô phỏng.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i02_styles",
      "moduleId": "lead_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Phong cách và vai trò của người lãnh đạo",
      "summary": "Ba phong cách kinh điển, khi nào dùng, và mười vai trò trong một ngày làm việc của người quản lý.",
      "externalUrl": "https://www.youtube.com/watch?v=E7k2sw9d2rk",
      "contentText": "> Câu hỏi của bài: **người lãnh đạo dân chủ có phải biểu quyết mọi việc không?**\n\nHọc xong bài này, bạn chọn phong cách chuyên quyền, dân chủ hay tự do cho một việc cụ thể và xếp công việc trong ngày vào các vai trò quản lý *(CLO1, CLO5)*.\n\n## 1. Ba phong cách kinh điển\n\nThập niên 1930, Kurt Lewin và cộng sự cho các nhóm trẻ em làm đồ thủ công dưới ba kiểu người hướng dẫn. Cách phân loại ấy còn dùng tới nay:\n\n| Phong cách | Ai quyết định? | Hợp khi | Rủi ro |\n| :--- | :--- | :--- | :--- |\n| Chuyên quyền | Người lãnh đạo | Khẩn cấp, việc nguy hiểm, người mới hoàn toàn | Phụ thuộc, im lặng, giận ngầm |\n| Dân chủ | Nhóm góp ý, người lãnh đạo chịu trách nhiệm | Cần ý hay và cần mọi người cam kết | Chậm, dễ thành họp mãi |\n| Tự do | Từng người | Người giỏi, tự giác, việc sáng tạo | Bỏ mặc nếu người ta chưa sẵn sàng |\n\nDân chủ không có nghĩa là biểu quyết. Nghĩa đúng: người bị ảnh hưởng **được nói trước khi quyết**, và biết lý do sau khi quyết. Người lãnh đạo vẫn quyết và vẫn chịu trách nhiệm.\n\n> [!EXAMPLE] Ví dụ 5: Một ngày, ba phong cách\n> **8 giờ 10:** thợ báo rò khí ga ở nhà khách. Linh ra lệnh: \"Ngắt van, đưa khách ra ngoài, gọi cứu hộ\". Chuyên quyền, và đúng.\n>\n> **14 giờ:** chia ca trực Tết. Linh nêu ba điều kiện bắt buộc, cả đội tự xếp lịch, Linh chốt hai chỗ trống. Dân chủ.\n>\n> **16 giờ:** Thư viết lại mẫu tin nhắn xin lỗi khách. Linh chỉ nói mục đích và hạn thứ sáu. Tự do.\n>\n> **Rút ra:** phong cách là đồ nghề, không phải tính cách. Người giỏi có đủ ba và biết lúc nào lấy ra cái nào.\n\n## 2. Người quản lý thật sự làm gì cả ngày?\n\nHenry Mintzberg đi theo quan sát các giám đốc và thấy ngày của họ vụn vặt, liên tục bị ngắt, chứ không ngồi lập kế hoạch như sách tả. Ông gom công việc thành mười vai trò trong ba nhóm:\n\n- **Quan hệ với người (3):** đại diện, lãnh đạo, liên lạc.\n- **Thông tin (3):** theo dõi, truyền đạt, phát ngôn.\n- **Quyết định (4):** khởi xướng, xử lý rối loạn, phân bổ nguồn lực, đàm phán.\n\n> [!EXAMPLE] Ví dụ 6: Linh kiểm lại một ngày\n> **Dữ liệu:** ghi trong 8 giờ: xử lý sự cố 210 phút, tự nghe điện thoại thay nhân viên 120, họp và báo cáo 90, trò chuyện với đội 30, việc khác 30.\n>\n> **Tính:** tổng 480 phút. Vai trò \"lãnh đạo\" theo nghĩa phát triển con người chỉ được 30 / 480 = 6,3%, còn chữa cháy và làm thay chiếm 330 / 480 = 68,8%.\n>\n> **Rút ra:** Linh vẫn đang làm việc của nhân viên giỏi nhất. Bước chuyển khó nhất khi lên quản lý là thôi tự làm.\n\n> [!TIP] Đặt trước giờ cho con người\n> Mở lịch tuần sau và khóa trước hai khung 60 phút cho trò chuyện với đội. Việc gấp sẽ tự tìm được chỗ; việc quan trọng thì không.\n\n> [!WARNING] Lỗi hay gặp\n> Gọi việc bỏ mặc là \"trao quyền\". Phong cách tự do chỉ đúng khi người nhận việc có năng lực và biết mục đích; nếu không, đó là vắng mặt.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp ba việc sau vào phong cách phù hợp: chọn màu áo đội, sơ tán khi báo cháy, dựng video giới thiệu do một người làm phim giỏi phụ trách.\n2. Ghi lại một ngày của bạn theo bốn nhóm: việc của mình, làm thay người khác, họp, trò chuyện phát triển người khác.\n3. Một đội có 200 phiếu, 164 phiếu hài lòng. Tỷ lệ là bao nhiêu, và bỏ bao nhiêu phiếu xấu thì \"đạt\" 85%? Vì sao không nên làm?\n\n> [!NOTE] Đáp án\n> Câu 1: dân chủ, chuyên quyền, tự do. Câu 2: không có đáp án chung; nếu \"làm thay\" trên 25%, hãy đọc trước Bài 5.8. Câu 3: 164 / 200 = 82%; bỏ 7 phiếu thì 164 / 193 = 85,0%. Không nên vì đó là xóa bằng chứng, và nguyên nhân khách phàn nàn vẫn còn nguyên.\n\n> Nguồn: thí nghiệm của Lewin và mười vai trò của Mintzberg là kiến thức chung trong giáo trình quản trị; số liệu của Linh do ban biên tập giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i02_fc",
      "moduleId": "lead_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Phẩm chất và hành vi lãnh đạo (8 thẻ)",
      "summary": "Tính cách, trí tuệ, giá trị, hành vi và phong cách.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "lead_fc02_1",
            "front": "Năm nhóm tính cách lớn",
            "back": "Hướng ngoại, tận tâm, cởi mở, dễ chịu, bất ổn cảm xúc."
          },
          {
            "id": "lead_fc02_2",
            "front": "Trí tuệ thực tiễn",
            "back": "Biết công việc ở nơi này thật sự vận hành thế nào."
          },
          {
            "id": "lead_fc02_3",
            "front": "Giá trị",
            "back": "Niềm tin bền vững về điều quan trọng, lộ rõ khi hai điều tốt đụng nhau."
          },
          {
            "id": "lead_fc02_4",
            "front": "Phép thử bốn câu",
            "back": "Hợp pháp, công bằng, công khai được, lặp lại được."
          },
          {
            "id": "lead_fc02_5",
            "front": "Quan tâm công việc",
            "back": "Nói rõ mục tiêu, phân việc, đặt hạn, theo dõi chất lượng."
          },
          {
            "id": "lead_fc02_6",
            "front": "Quan tâm con người",
            "back": "Lắng nghe, tôn trọng, hỗ trợ; liên hệ mạnh với sự hài lòng."
          },
          {
            "id": "lead_fc02_7",
            "front": "Lưới quản trị",
            "back": "Hai trục từ 1 đến 9: công việc và con người; 9,9 là kiểu đồng đội."
          },
          {
            "id": "lead_fc02_8",
            "front": "Phong cách dân chủ",
            "back": "Người bị ảnh hưởng được nói trước khi quyết; người lãnh đạo vẫn chịu trách nhiệm."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i02_quiz",
      "moduleId": "lead_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Phẩm chất và hành vi lãnh đạo (8 câu • 12 phút)",
      "summary": "Tám câu về tính cách, giá trị, hành vi và phong cách.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "lead_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong năm nhóm tính cách lớn, nhóm nào liên hệ mạnh nhất với lãnh đạo?",
            "options": [
              {
                "id": "a",
                "text": "Dễ chịu"
              },
              {
                "id": "b",
                "text": "Bất ổn cảm xúc"
              },
              {
                "id": "c",
                "text": "Hướng ngoại"
              },
              {
                "id": "d",
                "text": "Cởi mở"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hướng ngoại đạt 0,31, cao nhất trong nghiên cứu tổng hợp 2002; dễ chịu chỉ 0,08.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "lead_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Hệ số tương quan bội giữa tính cách và lãnh đạo là 0,48. Hiểu thế nào cho đúng?",
            "options": [
              {
                "id": "a",
                "text": "Tính cách đi cùng khoảng 23% khác biệt; phần lớn còn lại do điều khác"
              },
              {
                "id": "b",
                "text": "48% người có tính cách tốt sẽ thành lãnh đạo"
              },
              {
                "id": "c",
                "text": "Tính cách quyết định gần như tất cả"
              },
              {
                "id": "d",
                "text": "Tính cách không liên quan"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bình phương 0,48 được khoảng 0,23. Kỹ năng, nhóm và tình huống còn rất nhiều chỗ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "lead_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Thư, người vốn hay góp ý, im lặng ba tuần nhưng vẫn đạt chỉ tiêu. Linh nên mở lời thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Nói rằng thái độ của Thư đang có vấn đề"
              },
              {
                "id": "b",
                "text": "Nêu điều quan sát được rồi hỏi có chuyện gì mình nên biết"
              },
              {
                "id": "c",
                "text": "Chờ tới kỳ đánh giá cuối năm"
              },
              {
                "id": "d",
                "text": "Nhờ người khác tìm hiểu giúp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nêu quan sát không kèm phán xét giữ được cửa mở. Chờ cuối năm hoặc hỏi vòng thường tới lúc đã muộn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "lead_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu \"công ty kia còn làm quá hơn\" thuộc kiểu tự bào chữa nào?",
            "options": [
              {
                "id": "a",
                "text": "Mục đích cao cả"
              },
              {
                "id": "b",
                "text": "Đẩy trách nhiệm"
              },
              {
                "id": "c",
                "text": "Nói giảm"
              },
              {
                "id": "d",
                "text": "So với người tệ hơn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Việc người khác làm tệ hơn không làm cho việc của mình đúng. Phép thử lặp lại được giúp nhìn ra điều đó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "lead_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao câu hỏi \"nên nghiêm hay nên hiền\" là câu hỏi đặt sai?",
            "options": [
              {
                "id": "a",
                "text": "Vì nghiêm luôn cho kết quả tốt hơn"
              },
              {
                "id": "b",
                "text": "Vì hiền luôn được lòng nhân viên"
              },
              {
                "id": "c",
                "text": "Vì phong cách do bẩm sinh quyết định"
              },
              {
                "id": "d",
                "text": "Vì quan tâm công việc và quan tâm con người là hai trục độc lập"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Một người có thể cao cả hai chiều cùng lúc; cả hai đều liên hệ với kết quả lãnh đạo, 0,29 và 0,48.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "lead_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Kho hàng bốc khói, 10 nhân viên đang bên trong. Phong cách nào phù hợp trong hai phút đầu?",
            "options": [
              {
                "id": "a",
                "text": "Dân chủ: hỏi ý kiến về lối thoát"
              },
              {
                "id": "b",
                "text": "Tự do: ai cũng biết phải làm gì"
              },
              {
                "id": "c",
                "text": "Chuyên quyền: ra lệnh ngắn, rõ, một người chỉ huy"
              },
              {
                "id": "d",
                "text": "Dân chủ, nhưng biểu quyết nhanh"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nguy hiểm và thiếu thời gian là lúc mệnh lệnh rõ ràng cứu người. Hỏi ý kiến nên làm trước, khi lập phương án.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "lead_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Một đội có 150 phiếu, 120 phiếu hài lòng. Có người đề nghị bỏ 9 phiếu xấu để đạt 85%. Nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Tỷ lệ thật là 80%; bỏ phiếu là xóa bằng chứng và che nguyên nhân"
              },
              {
                "id": "b",
                "text": "Nên làm vì phép tính đúng"
              },
              {
                "id": "c",
                "text": "Nên làm nếu cả đội đồng ý"
              },
              {
                "id": "d",
                "text": "Tỷ lệ thật là 85% vì khách khó tính không tính"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "120 / 150 = 80%. Bỏ 9 phiếu cho 120 / 141 = 85,1%, đẹp trên giấy, nhưng không qua được câu hỏi công khai được không.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "lead_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhật ký một ngày 480 phút của quản lý: làm thay nhân viên 180, chữa cháy 180, họp 90, trò chuyện với đội 30. Việc nên đổi trước là gì?",
            "options": [
              {
                "id": "a",
                "text": "Bỏ hẳn phần trò chuyện để chữa cháy nhanh hơn"
              },
              {
                "id": "b",
                "text": "Giảm phần làm thay, chuyển thời gian sang hướng dẫn và trò chuyện"
              },
              {
                "id": "c",
                "text": "Làm thêm hai giờ mỗi tối"
              },
              {
                "id": "d",
                "text": "Giảm họp xuống không"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Làm thay chiếm 180 / 480 = 37,5% và khiến đội mãi phụ thuộc. Hướng dẫn cũng làm giảm chữa cháy về sau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i03_power",
      "moduleId": "lead_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Quyền lực đến từ đâu?",
      "summary": "Năm nguồn quyền lực, nguồn nào thuộc về ghế, nguồn nào thuộc về người, và cách Linh dựng quyền lực từ con số không.",
      "externalUrl": "https://www.youtube.com/watch?v=nYoK7a0NgRg",
      "contentText": "> Câu hỏi của bài: **Linh có quyết định bổ nhiệm, sao cả đội vẫn nhìn sang Hạnh?**\n\nHọc xong bài này, bạn phân biệt quyền lực, ảnh hưởng và cách gây ảnh hưởng; nhận ra năm nguồn quyền lực trong một nhóm thật *(CLO2)*.\n\n## 1. Ba từ hay bị lẫn\n\n- **Quyền lực** là khả năng làm người khác thay đổi. Nó như pin: có đó, chưa chắc đang dùng.\n- **Ảnh hưởng** là sự thay đổi đã xảy ra trong suy nghĩ hoặc hành vi của người khác.\n- **Cách gây ảnh hưởng** là việc bạn làm để dùng quyền lực: giải thích, hỏi ý, gây sức ép.\n\nQuyền lực không tự nó xấu. Người cứu hộ cần nó, người bắt nạt cũng cần nó. Điều đáng hỏi là nó đến từ đâu và phục vụ ai.\n\n## 2. Năm nguồn quyền lực\n\nFrench và Raven đưa ra cách chia này năm 1959. Ba nguồn đầu đi theo chiếc ghế, hai nguồn sau đi theo con người:\n\n| Nguồn | Người ta nghe vì | Trong đội CS2 |\n| :--- | :--- | :--- |\n| Chính danh | \"Đó là việc của vị trí này\" | Linh duyệt đơn nghỉ phép |\n| Khen thưởng | Có điều mình muốn | Linh đề xuất thưởng quý |\n| Cưỡng chế | Sợ hậu quả | Linh có thể lập biên bản |\n| Chuyên môn | Người này biết việc | Hạnh, Thư và một phần Linh |\n| Tham chiếu | Quý mến, muốn giống người ấy | Hạnh |\n\n> [!EXAMPLE] Ví dụ 1: Bản đồ quyền lực của đội CS2\n> **Dữ liệu:** Linh hỏi riêng 12 người: \"Khi bí, bạn hỏi ai trước?\". Bảy người đáp Hạnh, ba người đáp Thư, một người đáp Linh, một người tự tra.\n>\n> **Phân tích:** Linh giữ cả ba quyền của chiếc ghế, nhưng 10 trong 12 người hướng về Hạnh và Thư. Nếu Linh coi Hạnh là đối thủ, đội sẽ phải chọn phe.\n>\n> **Rút ra:** Linh mời Hạnh phụ trách kèm người mới và nói công khai lý do. Quyền lực được thừa nhận thì trở thành đồng minh.\n\n## 3. Người thừa hành cũng có quyền lực\n\nNhân viên có thể làm chậm việc, giữ thông tin, hoặc nghỉ. Người lãnh đạo càng dùng quyền cưỡng chế, nhân viên càng dùng những quyền im lặng đó. Quyền chuyên môn và tham chiếu tốn thời gian để xây, nhưng đi cùng bạn sang mọi công ty; quyền của chiếc ghế trả lại cùng chìa khóa phòng.\n\n> [!TIP] Ba việc tuần đầu của quản lý mới\n> Hỏi mỗi người điều gì cản trở công việc nhất; gỡ xong ít nhất một vật cản trong tuần; nói công khai mình học được gì từ ai. Cả ba đều nuôi quyền chuyên môn và tham chiếu.\n\n> [!WARNING] Lỗi hay gặp\n> Mở đầu bằng quyền cưỡng chế \"để lập uy\". Người ta tuân theo khi bạn có mặt, và bạn phải có mặt mãi.\n\n> Nguồn: năm nguồn quyền lực của French và Raven (1959) là kiến thức chung trong giáo trình; ví dụ giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i03_tactics",
      "moduleId": "lead_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Mười một cách gây ảnh hưởng",
      "summary": "Cách nào hiệu quả theo dữ liệu của gần 9.000 người, cách nào phản tác dụng, và cách ghép chúng thành một lời đề nghị.",
      "externalUrl": "https://www.youtube.com/watch?v=K3_L9W5_lQY",
      "contentText": "> Câu hỏi của bài: **cùng một đề nghị, vì sao người này nói thì được, người kia nói thì không?**\n\nHọc xong bài này, bạn gọi tên các cách gây ảnh hưởng, chọn cách phù hợp với cấp trên, đồng cấp, cấp dưới và soạn một lời đề nghị *(CLO2, CLO3)*.\n\n## 1. Hộp đồ nghề\n\n| Cách | Nghe như | Theo dữ liệu |\n| :--- | :--- | :---: |\n| Thuyết phục bằng lý lẽ | \"Số liệu ba tháng cho thấy...\" | tốt, ổn định nhất |\n| Khơi cảm hứng | \"Mình sẽ là đội đầu tiên...\" | tốt |\n| Tham vấn | \"Theo em nên bắt đầu từ đâu?\" | tốt |\n| Cùng làm | \"Chị lo phần dữ liệu, em lo phần gọi khách\" | tốt |\n| Chỉ ra lợi ích riêng | \"Việc này giúp em lên trưởng ca\" | tốt |\n| Tạo thiện cảm | \"Không ai viết khéo bằng em\" | tốt, nếu thật lòng |\n| Trao đổi | \"Đổi ca này, tuần sau chị bù\" | không rõ |\n| Nhờ vì tình cảm | \"Giúp chị lần này nhé\" | không rõ |\n| Viện dẫn quy định | \"Theo quy chế mục 4\" | không rõ |\n| Lập liên minh | \"Ai cũng đồng ý rồi\" | không rõ |\n| Gây sức ép | \"Mai không xong thì đừng trách\" | phản tác dụng |\n\nCột cuối dựa trên nghiên cứu tổng hợp gồm **49 mẫu độc lập, 8.987 người**. Sáu cách đầu đi cùng kết quả tốt hơn ở cả công việc lẫn quan hệ. Lý lẽ là cách duy nhất giữ được tác dụng ổn định trong mọi điều kiện được xét. Gây sức ép là cách duy nhất đi cùng kết quả **xấu**.\n\n## 2. Ba phản ứng có thể nhận được\n\n**Cam kết** (muốn làm), **tuân theo** (làm cho xong) và **chống đối** (tìm cách không làm). Nghiên cứu của Yukl cho thấy cam kết dễ đến hơn khi yêu cầu quan trọng và thú vị, người yêu cầu được quý trọng, dùng tham vấn, cảm hứng hoặc lý lẽ mạnh, và **không** ép.\n\n> [!EXAMPLE] Ví dụ 2: Nhờ Hạnh học phần mềm mới\n> **Lần 1:** \"Công ty bắt buộc rồi, tuần này chị phải học xong.\" (quy định và sức ép). Hạnh gật đầu, và tiếp tục dùng sổ tay.\n>\n> **Lần 2:** \"Mỗi ngày đội mất khoảng 70 phút vì tìm lại lịch sử khách trong sổ (lý lẽ). Chị rành khách nhất, theo chị màn hình nên hiện gì trước? (tham vấn). Em ngồi cùng chị hai buổi (cùng làm).\"\n>\n> **Tính:** 70 phút × 22 ngày = 1.540 phút, tức 25,7 giờ mỗi tháng.\n>\n> **Rút ra:** ghép ba cách nhẹ có sức hơn một cách nặng. Con số khiến lý lẽ đứng được, câu hỏi khiến Hạnh thành đồng tác giả.\n\n> [!TIP] Thử lý lẽ trước, đổi cách sau\n> Bị từ chối một lần chưa phải thất bại; thường là bạn chưa biết mối lo của họ. Hãy hỏi \"điều gì khiến anh ngại nhất?\" rồi mới chọn cách tiếp theo.\n\n> [!WARNING] Lỗi hay gặp\n> Dùng sức ép vì nó có vẻ nhanh. Kết quả là tuân theo ngoài mặt; bạn tiết kiệm mười phút hôm nay và mất nhiều tuần theo dõi.\n\n> Nguồn: tóm tắt các nghiên cứu Lee và cộng sự (2016), How do I get my way?, và Yukl và cộng sự (1996), Antecedents of influence outcomes, đọc qua Consensus.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i03_upward",
      "moduleId": "lead_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Ảnh hưởng lên trên và giữ quyền lực trong sạch",
      "summary": "Trình một đề xuất cho sếp trong một trang, xây lòng tin khi không có quyền, và ba dấu hiệu quyền lực đang làm hỏng mình.",
      "externalUrl": "https://www.youtube.com/watch?v=RTqKmtNbrmE",
      "contentText": "> Câu hỏi của bài: **làm sao để sếp gật đầu mà không phải nịnh?**\n\nHọc xong bài này, bạn viết được một đề xuất một trang cho cấp trên và tự kiểm tra cách mình dùng quyền lực *(CLO2, CLO3, CLO4)*.\n\n## 1. Nhìn từ ghế của sếp\n\nPhong đọc khoảng 60 tin nhắn mỗi ngày và chịu trách nhiệm về tiền mặt, khách lớn, giấy phép. Đề xuất của bạn thắng khi nó làm **nhẹ đầu** người đọc. Trước khi gửi, trả lời ba câu: sếp đang lo nhất điều gì, sếp thích đọc hay thích nghe, và sếp phải giải thích với ai.\n\n> [!EXAMPLE] Ví dụ 3: Đề xuất một trang của Linh\n> **Xin duyệt:** một chuyên viên đào tạo bán thời gian trong 6 tháng, 9 triệu đồng mỗi tháng.\n>\n> **Vì sao bây giờ:** CS2 mất 5 người trong 12 tháng, tốn 120 triệu đồng; bốn trong năm người nghỉ trong ba tháng đầu làm việc.\n>\n> **Tính:** chi phí 6 × 9 = 54 triệu đồng. Hòa vốn khi giữ lại được 54 / 24 = 2,25 người, tức 3 người. Nếu giữ được 3 người: 3 × 24 - 54 = 18 triệu đồng lợi.\n>\n> **Rủi ro và lối lui:** xem lại sau 3 tháng; nếu số người nghỉ không giảm thì dừng, đã tiêu 27 triệu đồng.\n\nĐể ý thứ tự: **điều cần duyệt** nằm ở dòng đầu, lý do ở giữa, lối lui ở cuối. Lối lui làm sếp dễ nói \"ừ\" vì quyết định có thể sửa.\n\n## 2. Khi bạn không có quyền\n\n- **Giữ lời việc nhỏ.** Hẹn gửi lúc 17 giờ thì 17 giờ có. Uy tín là chuỗi lời hứa nhỏ được giữ.\n- **Cho trước khi xin.** Chia sẻ dữ liệu, giới thiệu người, nhận phần việc khó.\n- **Ghi công đúng người.** Nói tên Thư khi trình bản tin nhắn Thư viết. Không mất gì, và được một đồng minh.\n- **Báo tin xấu sớm.** Tin xấu báo sớm là thông tin, báo muộn là sự cố.\n\n## 3. Quyền lực làm hỏng người giữ nó thế nào?\n\nCó quyền rồi, ta ít bị nói thẳng, nên dễ tưởng mình luôn đúng. Ba dấu hiệu sớm: người khác **cười to hơn** trước câu đùa của bạn, **không ai phản đối** trong ba cuộc họp liền, và bạn bắt đầu cho rằng **quy định dành cho người khác**. Cách chữa cũng cụ thể: giao cho một người nhiệm vụ phản biện mỗi cuộc họp, và công khai mỗi lần mình đổi ý nhờ ai.\n\n> [!TIP] Mang theo phương án, đừng mang theo vấn đề\n> Gặp sếp với hai phương án và một khuyến nghị. Sếp chọn nhanh hơn, và học được cách bạn suy nghĩ.\n\n> [!WARNING] Lỗi hay gặp\n> Vượt mặt sếp trực tiếp để thắng một lần. Bạn được một chữ ký và mất người có thể giúp mình 50 lần khác. Trừ khi có việc phạm pháp, khi đó kênh báo cáo khác là đúng.\n\n> Nguồn: bài do ban biên tập tự soạn từ kiến thức chung; mọi con số là giả định và nối với Bài 1.4.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i03_negotiate",
      "moduleId": "lead_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Đàm phán: tìm vùng thỏa thuận",
      "summary": "Phương án thay thế, vùng thỏa thuận, lập trường và lợi ích, qua hợp đồng đồng phục và một lịch trực Tết.",
      "externalUrl": "https://www.youtube.com/watch?v=JEoFHePrp6k",
      "contentText": "> Câu hỏi của bài: **khi nào nên đứng dậy rời bàn đàm phán?**\n\nHọc xong bài này, bạn xác định phương án thay thế tốt nhất, vùng thỏa thuận và tìm lợi ích phía sau lập trường của hai bên *(CLO3)*.\n\n## 1. Biết đường lui trước khi vào bàn\n\n**Phương án thay thế tốt nhất** (BATNA) là điều bạn sẽ làm nếu không thỏa thuận được. Nó quyết định **điểm dừng**: mức mà quá đó, rời bàn còn hơn ký. Người có phương án thay thế tốt nói chậm và nhẹ nhàng, vì họ không sợ.\n\n> [!EXAMPLE] Ví dụ 4: Hợp đồng 200 bộ đồng phục\n> **Dữ liệu:** Nhà Gọn có báo giá khác là 310 nghìn đồng một bộ, nên không trả quá 310. Xưởng may cần ít nhất 270 nghìn để có lãi. Xưởng mở giá 340.\n>\n> **Tính:** vùng thỏa thuận từ 270 đến 310, rộng 40 nghìn đồng một bộ, tức 200 × 40 = 8.000 nghìn đồng, hay 8 triệu đồng, để hai bên chia nhau. Chốt ở 285 thì Nhà Gọn được lợi 25 nghìn, xưởng được 15 nghìn mỗi bộ.\n>\n> **Rút ra:** biết 310 là điểm dừng thì con số mở đầu 340 không làm bạn hoảng.\n\n## 2. Lập trường và lợi ích\n\n**Lập trường** là điều người ta đòi. **Lợi ích** là lý do họ đòi. Cãi nhau về lập trường thì chỉ có thắng, thua hoặc chia đôi; hỏi ra lợi ích thì thường có lối thứ ba.\n\n> [!EXAMPLE] Ví dụ 5: Ai trực mùng Một?\n> **Lập trường:** Khải và Thư đều nói \"tôi không trực mùng Một\".\n>\n> **Lợi ích:** Linh hỏi \"điều gì khiến ngày đó quan trọng?\". Khải phải đưa mẹ về quê, xe chạy lúc 6 giờ sáng. Thư chỉ muốn ăn cơm trưa cùng gia đình.\n>\n> **Lối thứ ba:** Khải nghỉ trọn ngày và trực mùng Bốn; Thư trực ca tối từ 17 giờ. Không ai phải nhường điều mình cần.\n>\n> **Rút ra:** rút thăm sẽ nhanh hơn 10 phút và để lại một người ấm ức cả năm.\n\n## 3. Chuẩn bị trong một tờ giấy\n\n1. Tôi muốn gì, và **vì sao**?\n2. Phương án thay thế của tôi, và của họ?\n3. Điểm dừng của tôi (viết ra giấy trước khi vào phòng).\n4. Điều gì rẻ với tôi mà quý với họ: thanh toán sớm, lịch linh hoạt, lời giới thiệu?\n5. Tiêu chuẩn khách quan nào cả hai chấp nhận: giá thị trường, quy định, tiền lệ?\n\n> [!TIP] Im lặng sau khi nêu con số\n> Nói giá của bạn, một lý do, rồi dừng. Người nói tiếp thường là người tự hạ giá.\n\n> [!WARNING] Lỗi hay gặp\n> Chia đôi cho nhanh. Chia đôi giữa hai con số vô lý vẫn là một con số vô lý, và cả hai lợi ích thật có thể còn nguyên trên bàn.\n\n> Nguồn: khái niệm BATNA, vùng thỏa thuận và đàm phán theo lợi ích phổ biến từ trường phái Harvard, kiến thức chung; ví dụ giả định. Đề cương yêu cầu đàm phán ở CLO3 nên bài này được thêm vào.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i03_conflict",
      "moduleId": "lead_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.5: Giải quyết xung đột",
      "summary": "Xung đột nào có ích, năm cách xử lý, và kịch bản hòa giải 30 phút giữa hai nhân viên.",
      "externalUrl": "https://www.youtube.com/watch?v=2AvgpksBey0",
      "contentText": "> Câu hỏi của bài: **một đội không bao giờ cãi nhau có phải là đội khỏe mạnh?**\n\nHọc xong bài này, bạn phân biệt xung đột về việc và về người, chọn một trong năm cách xử lý và dẫn một buổi hòa giải ngắn *(CLO3, CLO4)*.\n\n## 1. Hai loại xung đột\n\n- **Xung đột về việc:** khác ý về cách làm, thứ tự ưu tiên, con số. Ở mức vừa phải, nó giúp đội bớt sai, với điều kiện mọi người tin nhau.\n- **Xung đột về người:** ghét giọng nói, nhắc chuyện cũ, nghi động cơ. Loại này hầu như luôn làm hại.\n\nNguy hiểm nằm ở chỗ loại thứ nhất trượt sang loại thứ hai chỉ sau một câu. \"Con số này sai\" là về việc; \"lúc nào em cũng làm ẩu\" là về người.\n\n## 2. Năm cách xử lý\n\nMô hình Thomas và Kilmann đặt mỗi cách theo hai trục: bạn giữ mục tiêu của mình tới đâu, và bạn hợp tác với mục tiêu của người kia tới đâu.\n\n| Cách | Giữ mục tiêu mình | Hợp tác | Dùng khi |\n| :--- | :---: | :---: | :--- |\n| Cạnh tranh | cao | thấp | An toàn, pháp luật, khẩn cấp |\n| Nhượng bộ | thấp | cao | Bạn sai, hoặc việc quan trọng với họ hơn |\n| Né tránh | thấp | thấp | Chuyện vặt, hoặc cần 24 giờ cho nguội |\n| Thỏa hiệp | vừa | vừa | Hết giờ, hai bên ngang sức |\n| Hợp tác | cao | cao | Cả hai mục tiêu đều quan trọng, có thời gian |\n\nKhông cách nào luôn đúng. Người chỉ có một cách sẽ dùng nó cho mọi việc: ai quen nhượng bộ thì nhượng cả khi an toàn bị đe dọa.\n\n> [!EXAMPLE] Ví dụ 6: Khải và trưởng đội CLEAN2\n> **Tình huống:** Khải hứa với khách \"30 phút nữa thợ tới\". Đội dọn nhà cần 60 phút. Trong 10 ngày có 14 lời hứa bị trễ. Hai người cãi nhau trong nhóm chat 96 người.\n>\n> **Phân tích:** gốc là việc: hai con số thời gian khác nhau. Nhóm chat biến nó thành chuyện thể diện, tức chuyện người.\n>\n> **Rút ra:** Linh đưa hai người ra khỏi nhóm chat, vào một phòng, với bảng 14 đơn trễ ở giữa bàn.\n\n## 3. Kịch bản hòa giải 30 phút\n\n1. **Mở (3 phút):** \"Mục tiêu là khách không phải chờ, không phải tìm người có lỗi. Mỗi người nói, người kia không ngắt.\"\n2. **Mỗi người kể (5 phút × 2):** chuyện gì xảy ra, ảnh hưởng tới công việc ra sao.\n3. **Nhắc lại lời nhau (5 phút):** mỗi người tóm tắt ý người kia tới khi người kia nói \"đúng\".\n4. **Tìm cách (8 phút):** liệt kê ít nhất ba cách trước khi chọn.\n5. **Chốt (4 phút):** ai làm gì, từ khi nào, kiểm lại ngày nào.\n\nKết quả: tin nhắn mẫu đổi thành \"thợ tới trong 60 đến 75 phút\", và đội dọn báo Khải nếu trễ quá 10 phút. Hai tuần sau còn 2 đơn trễ.\n\n> [!TIP] Khen riêng hay công khai đều được, phê bình thì chỉ riêng\n> Kéo cuộc cãi ra khỏi nhóm chat trong vòng 10 phút: \"Hai anh em qua phòng họp nhỏ nhé, chị đang ở đó\". Có khán giả thì không ai nhận sai được.\n\n> [!WARNING] Lỗi hay gặp\n> Coi im lặng là hòa thuận. Đội không bao giờ cãi nhau thường là đội đã thôi tin rằng nói ra có ích.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Vẽ bản đồ quyền lực của một nhóm bạn đang tham gia: ai có nguồn nào trong năm nguồn?\n2. Người bán muốn ít nhất 18 triệu đồng cho một máy tính cũ, người mua trả tối đa 21 triệu đồng. Vùng thỏa thuận là gì? Chốt ở 19 thì ai lợi hơn?\n3. Viết lại câu \"Lúc nào em cũng trễ, chán lắm rồi\" thành một câu về việc.\n\n> [!NOTE] Đáp án\n> Câu 1: bản đồ tốt có ít nhất một người không chức vụ mà có quyền chuyên môn hoặc tham chiếu. Câu 2: từ 18 đến 21, rộng 3 triệu đồng; ở 19, người mua lợi 2 triệu đồng, người bán lợi 1 triệu đồng. Câu 3: chẳng hạn \"Tuần này có ba buổi em vào sau 8 giờ 15, và khách đầu giờ phải chờ. Điều gì đang cản em tới đúng giờ?\".\n\n> Nguồn: năm cách xử lý theo mô hình Thomas và Kilmann, kiến thức chung; tình huống giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i03_fc",
      "moduleId": "lead_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Quyền lực và ảnh hưởng (8 thẻ)",
      "summary": "Nguồn quyền lực, cách gây ảnh hưởng, đàm phán và xung đột.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "lead_fc03_1",
            "front": "Quyền lực",
            "back": "Khả năng làm người khác thay đổi, dù chưa dùng tới."
          },
          {
            "id": "lead_fc03_2",
            "front": "Quyền chuyên môn",
            "back": "Người khác nghe vì bạn biết việc."
          },
          {
            "id": "lead_fc03_3",
            "front": "Quyền tham chiếu",
            "back": "Người khác nghe vì quý mến và muốn giống bạn."
          },
          {
            "id": "lead_fc03_4",
            "front": "Tham vấn",
            "back": "Mời người khác góp phần định hình việc cần làm."
          },
          {
            "id": "lead_fc03_5",
            "front": "BATNA",
            "back": "Phương án tốt nhất nếu không đạt thỏa thuận."
          },
          {
            "id": "lead_fc03_6",
            "front": "Vùng thỏa thuận",
            "back": "Khoảng giữa mức thấp nhất người bán chịu và mức cao nhất người mua trả."
          },
          {
            "id": "lead_fc03_7",
            "front": "Lợi ích và lập trường",
            "back": "Lập trường là điều người ta đòi; lợi ích là lý do phía sau."
          },
          {
            "id": "lead_fc03_8",
            "front": "Xung đột về người",
            "back": "Bất hòa nhắm vào tính cách, động cơ; hầu như luôn gây hại."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i03_quiz",
      "moduleId": "lead_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Quyền lực và ảnh hưởng (8 câu • 12 phút)",
      "summary": "Tám câu về nguồn quyền lực, ảnh hưởng, đàm phán và xung đột.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "lead_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Hai nguồn quyền lực nào đi theo con người chứ không theo chức vụ?",
            "options": [
              {
                "id": "a",
                "text": "Chính danh và khen thưởng"
              },
              {
                "id": "b",
                "text": "Cưỡng chế và chính danh"
              },
              {
                "id": "c",
                "text": "Chuyên môn và tham chiếu"
              },
              {
                "id": "d",
                "text": "Khen thưởng và cưỡng chế"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chuyên môn và lòng quý mến đi cùng bạn khi đổi việc; ba nguồn còn lại trả lại cùng chiếc ghế.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "lead_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Theo nghiên cứu tổng hợp 49 mẫu, cách nào đi cùng kết quả xấu hơn?",
            "options": [
              {
                "id": "a",
                "text": "Gây sức ép"
              },
              {
                "id": "b",
                "text": "Thuyết phục bằng lý lẽ"
              },
              {
                "id": "c",
                "text": "Tham vấn"
              },
              {
                "id": "d",
                "text": "Khơi cảm hứng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Gây sức ép là cách duy nhất có quan hệ âm với kết quả; lý lẽ ổn định nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "lead_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao người quản lý mới nên coi nhân viên được nể trọng là đồng minh?",
            "options": [
              {
                "id": "a",
                "text": "Vì người ấy sẽ sớm nghỉ việc"
              },
              {
                "id": "b",
                "text": "Vì quyền tham chiếu của người ấy đã có sẵn, và thừa nhận nó giúp cả đội khỏi chọn phe"
              },
              {
                "id": "c",
                "text": "Vì quy định công ty yêu cầu"
              },
              {
                "id": "d",
                "text": "Vì như thế quản lý khỏi phải học việc"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Quyền lực được thừa nhận trở thành nguồn lực chung; bị phủ nhận thì thành nguồn chống đối ngầm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "lead_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Hai nhân viên cùng đòi nghỉ chiều thứ sáu. Bước nào đúng tinh thần đàm phán theo lợi ích?",
            "options": [
              {
                "id": "a",
                "text": "Rút thăm ngay cho công bằng"
              },
              {
                "id": "b",
                "text": "Cho người vào làm trước được nghỉ"
              },
              {
                "id": "c",
                "text": "Bắt cả hai cùng đi làm"
              },
              {
                "id": "d",
                "text": "Hỏi mỗi người cần buổi chiều đó để làm gì"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Biết lý do phía sau mới thấy được lối thứ ba, chẳng hạn một người cần hai giờ đầu, người kia cần buổi tối.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "lead_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Người bán nhận thấp nhất 250 nghìn đồng, người mua trả cao nhất 290 nghìn đồng một áo, mua 100 áo. Vùng thỏa thuận trị giá tổng cộng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "29 triệu đồng"
              },
              {
                "id": "b",
                "text": "25 triệu đồng"
              },
              {
                "id": "c",
                "text": "Không có vùng thỏa thuận"
              },
              {
                "id": "d",
                "text": "4 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "(290 - 250) × 100 = 4.000 nghìn đồng, tức 4 triệu đồng. Vùng tồn tại vì mức trả cao nhất vượt mức nhận thấp nhất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "lead_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Một đề xuất tốn 36 triệu đồng và giữ được nhân viên, mỗi người giữ lại tiết kiệm 24 triệu đồng. Cần giữ ít nhất mấy người để có lợi?",
            "options": [
              {
                "id": "a",
                "text": "1 người"
              },
              {
                "id": "b",
                "text": "3 người"
              },
              {
                "id": "c",
                "text": "2 người"
              },
              {
                "id": "d",
                "text": "4 người"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "36 / 24 = 1,5, nên phải làm tròn lên 2 người; khi đó lợi 2 × 24 - 36 = 12 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "lead_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Thợ điện muốn bỏ qua bước ngắt nguồn để kịp giờ. Trưởng nhóm nên xử lý bất đồng này theo cách nào?",
            "options": [
              {
                "id": "a",
                "text": "Cạnh tranh: giữ vững quy tắc an toàn, giải thích sau"
              },
              {
                "id": "b",
                "text": "Thỏa hiệp: ngắt một nửa số thiết bị"
              },
              {
                "id": "c",
                "text": "Nhượng bộ: thợ là người có chuyên môn"
              },
              {
                "id": "d",
                "text": "Né tránh: để thợ tự quyết"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "An toàn tính mạng không có vùng để chia đôi. Giữ vững mục tiêu là đúng, kèm lời giải thích tôn trọng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "lead_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là xung đột về việc?",
            "options": [
              {
                "id": "a",
                "text": "\"Anh lúc nào cũng làm ẩu\""
              },
              {
                "id": "b",
                "text": "\"Tôi nghĩ con số 12% này tính thiếu chi phí vận chuyển\""
              },
              {
                "id": "c",
                "text": "\"Cô ấy chỉ muốn lấy lòng sếp\""
              },
              {
                "id": "d",
                "text": "\"Người bên đội đó khó ưa thật\""
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu này nói về con số và cách tính nên có thể kiểm tra. Ba câu còn lại nhắm vào con người.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i04_needs",
      "moduleId": "lead_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Người ta cần gì ở công việc?",
      "summary": "Thang nhu cầu Maslow, hai nhóm yếu tố của Herzberg, giới hạn của chúng và cách phỏng vấn giữ chân.",
      "externalUrl": "https://www.youtube.com/watch?v=wmHfvXr_mNE",
      "contentText": "> Câu hỏi của bài: **tăng lương 10% mà ba tháng sau người ta vẫn uể oải, vì sao?**\n\nHọc xong bài này, bạn dùng hai lý thuyết nhu cầu để chẩn đoán vì sao một nhân viên thiếu động lực và biết giới hạn của chúng *(CLO2, CLO5)*.\n\n## 1. Ba từ cần tách riêng\n\n- **Động lực:** điều khiến một người chọn việc này, bỏ sức vào và kiên trì.\n- **Sự thỏa mãn:** mức độ người ấy thích công việc.\n- **Hiệu suất:** kết quả hành vi so với mục tiêu.\n\nBa thứ có thể đi ba hướng. Hạnh rất thỏa mãn, hiệu suất vừa phải. Thư hiệu suất cao, thỏa mãn thấp. Đạt động lực tràn đầy, hiệu suất chưa có. Người lãnh đạo chữa sai bệnh nếu gọi cả ba là \"tinh thần làm việc\".\n\n## 2. Thang nhu cầu của Maslow\n\nMaslow chia nhu cầu thành năm nhóm: sinh lý, an toàn, thuộc về, được tôn trọng, và phát huy bản thân. Đổi sang công việc: lương đủ sống, hợp đồng ổn định, đồng đội, sự ghi nhận, cơ hội làm điều mình giỏi.\n\nHãy dùng nó như **danh sách để hỏi**, đừng dùng như chiếc thang bắt buộc. Nghiên cứu không ủng hộ ý rằng ai cũng phải xong tầng dưới mới cần tầng trên: người lương thấp vẫn cần được tôn trọng, và nhiều người bỏ việc lương cao vì mất nó.\n\n## 3. Hai nhóm yếu tố của Herzberg\n\n| Yếu tố duy trì | Yếu tố tạo động lực |\n| :--- | :--- |\n| Lương, quy định, điều kiện làm việc, quan hệ với sếp | Thành tựu, ghi nhận, bản thân công việc, trách nhiệm, thăng tiến |\n| Thiếu thì bất mãn; đủ thì hết than phiền | Có thì hứng khởi |\n\nÝ hay nhất của Herzberg: **hết bất mãn chưa phải là có động lực**. Sửa máy lạnh làm người ta thôi than nóng, không làm ai yêu nghề hơn. Lưu ý, kết quả gốc đến từ phỏng vấn kế toán và kỹ sư ở Mỹ thập niên 1950, nên ranh giới hai cột không cứng; ở nơi lương còn thấp, tiền lương vẫn thúc đẩy rất mạnh.\n\n> [!EXAMPLE] Ví dụ 1: Vì sao Thư uể oải sau khi tăng lương?\n> **Dữ liệu:** lương Thư tăng 10%, từ 12 lên 13,2 triệu đồng. Linh hỏi: \"Tuần vừa rồi, lúc nào em thấy đáng đi làm nhất?\". Thư nghĩ lâu rồi nói: \"Lần em viết lại mẫu tin nhắn. Mà chuyện đó hai tháng trước\".\n>\n> **Phân tích:** tiền giải quyết cột trái. Điều Thư thiếu nằm ở cột phải: công việc dùng tới tài năng.\n>\n> **Rút ra:** giao Thư thiết kế bộ kịch bản xử lý khiếu nại, có tên Thư ở trang đầu. Chi phí: 6 giờ mỗi tuần.\n\n> [!TIP] Phỏng vấn giữ chân\n> Đừng đợi phỏng vấn nghỉ việc. Mỗi quý hỏi từng người ba câu: điều gì khiến bạn còn ở đây; điều gì có thể khiến bạn đi; việc nào bạn muốn làm nhiều hơn?\n\n> [!WARNING] Lỗi hay gặp\n> Đoán nhu cầu của người khác theo nhu cầu của mình. Linh thích được khen trước đám đông; Thư thì chỉ muốn biến mất lúc ấy.\n\n> Nguồn: Maslow và Herzberg là kiến thức chung trong giáo trình quản trị; ví dụ giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i04_process",
      "moduleId": "lead_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Kỳ vọng, công bằng, mục tiêu và tự chủ",
      "summary": "Ba câu hỏi trong đầu nhân viên trước khi cố gắng, cảm giác bất công, mục tiêu tốt và ba nhu cầu bên trong.",
      "externalUrl": "https://www.youtube.com/watch?v=6hTGsN7ssRg",
      "contentText": "> Câu hỏi của bài: **treo thưởng lớn mà không ai cố hơn, lỗi nằm ở đâu?**\n\nHọc xong bài này, bạn tính động lực kỳ vọng, nhận ra cảm giác bất công và viết một mục tiêu đủ rõ, đủ khó *(CLO2, CLO5)*.\n\n## 1. Ba câu hỏi trước khi cố gắng\n\nLý thuyết **kỳ vọng** của Vroom nói rằng người ta tự nhẩm ba câu: cố thì có **làm được** không? Làm được thì có **được nhận** gì không? Thứ được nhận có **đáng** với tôi không? Ba câu nhân với nhau, nên một câu bằng 0 là cả tích bằng 0.\n\n> [!EXAMPLE] Ví dụ 2: Thưởng 2 triệu đồng cho 60 cuộc gọi mỗi ngày\n> **Dữ liệu:** Linh hỏi ba người và chấm từ 0 đến 1. Đạt: làm được 0,2; được nhận 0,9; đáng 1,0. Khải: 0,9; 0,9; 0,9. Hạnh: 0,8; 0,3 (năm ngoái đã hứa rồi quên); 0,9.\n>\n> **Tính:** Đạt 0,2 × 0,9 × 1,0 = 0,18. Khải 0,9 × 0,9 × 0,9 = 0,73. Hạnh 0,8 × 0,3 × 0,9 = 0,22.\n>\n> **Rút ra:** tăng thưởng chỉ sửa câu thứ ba, câu vốn đã cao. Đạt cần được dạy; Hạnh cần thấy lời hứa cũ được trả.\n\n## 2. Công bằng là một phép so sánh\n\nTheo lý thuyết **công bằng** của Adams, người ta so tỷ lệ \"nhận về trên bỏ ra\" của mình với người khác. Thấy lệch, họ tự cân lại: làm ít đi, đòi thêm, đổi người để so, hoặc nghỉ. Điều đáng nhớ là họ so bằng **cảm nhận**. Hai người cùng lương, một người trực đêm gấp đôi mà không ai nói ra, là đủ để sinh chuyện.\n\nBa thứ công bằng cần giữ: **kết quả** (ai được gì), **quy trình** (chia theo quy tắc nào, có được nói không) và **cách đối xử** (có được giải thích tử tế không). Khi không thể cho ai cũng được phần mình muốn, hai loại sau cứu bạn.\n\n## 3. Mục tiêu tốt và ba nhu cầu bên trong\n\nNghiên cứu của Locke và Latham qua nhiều thập niên kết luận: mục tiêu **cụ thể và khó** cho kết quả cao hơn mục tiêu \"cố hết sức\", với điều kiện người làm **chấp nhận** nó, có **năng lực** và được **phản hồi** trên đường đi.\n\n- Yếu: \"Trả lời khách nhanh hơn nhé\".\n- Tốt: \"Đến 31 tháng 1, 85% tin nhắn được trả lời trong 10 phút; hiện là 62%; xem lại mỗi thứ sáu\".\n\nCòn động lực bền thì sao? Lý thuyết **tự quyết** của Deci và Ryan nêu ba nhu cầu bên trong: **tự chủ** (có quyền chọn cách làm), **năng lực** (thấy mình giỏi lên) và **gắn kết** (thuộc về ai đó). Thưởng tiền giúp với việc đơn giản, đo đếm được; với việc cần sáng tạo, hãy lo ba nhu cầu này trước.\n\n> [!TIP] Hỏi ba câu trước khi treo thưởng\n> Họ có tin mình làm được không? Có tin mình sẽ giữ lời không? Có thật sự muốn thứ này không? Câu nào điểm thấp nhất thì sửa câu đó, tiền thường không phải câu ấy.\n\n> [!WARNING] Lỗi hay gặp\n> Đặt một con số rồi quên những gì con số bỏ lỡ. Thưởng theo số cuộc gọi thì cuộc gọi ngắn lại, và khách phải gọi lần hai.\n\n> Nguồn: các lý thuyết của Vroom, Adams, Locke và Latham, Deci và Ryan là kiến thức chung; điểm số trong ví dụ là giả định để tập tính.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i04_satisfaction",
      "moduleId": "lead_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Thỏa mãn có làm người ta giỏi hơn không?",
      "summary": "Con số 0,30 từ 54.417 người, bốn nhóm nhân viên, và vì sao đội \"ổn\" vẫn mất người.",
      "externalUrl": "https://www.youtube.com/watch?v=LxHnsQ3J-9Y",
      "contentText": "> Câu hỏi của bài: **cho nhân viên vui thì họ sẽ làm tốt, đúng hay sai?**\n\nHọc xong bài này, bạn giải thích mối liên hệ giữa thỏa mãn và hiệu suất bằng số liệu và phân nhóm nhân viên để chọn hành động *(CLO1, CLO2)*.\n\n## 1. Một con số thật khiêm tốn\n\nNghiên cứu tổng hợp năm 2001 gộp **312 mẫu với 54.417 người** và ước lượng hệ số tương quan giữa thỏa mãn chung và hiệu suất là **0,30**. Có liên hệ, vừa phải. Chiều nhân quả thì chưa rõ: vui nên làm tốt, làm tốt nên vui, hay cả hai cùng nhờ một công việc thú vị và một người sếp công bằng.\n\nDữ liệu Nhà Gọn cũng cho 0,30. Hãy xem con số ấy trông thế nào trong đời thật:\n\n> [!EXAMPLE] Ví dụ 3: Thỏa mãn cao và thỏa mãn thấp\n> **Dữ liệu:** 40 người chấm hài lòng từ 4 trở lên, 30 người trong đó đạt hiệu suất từ 70 điểm. 20 người chấm từ 2 trở xuống, 9 người trong đó đạt từ 70 điểm.\n>\n> **Tính:** 30 / 40 = 75% và 9 / 20 = 45%, chênh 30 điểm phần trăm.\n>\n> **Rút ra:** thỏa mãn làm tăng khả năng làm tốt, nhưng 10 người vui vẻ vẫn dưới 70 điểm, và 9 người bất mãn vẫn làm tốt. Chín người đó là những người bạn dễ mất nhất.\n\n## 2. Bốn nhóm, bốn cách làm\n\n| | Hiệu suất cao | Hiệu suất thấp |\n| :--- | :--- | :--- |\n| **Thỏa mãn cao** | Giữ nhịp, giao thử thách mới | Dạy nghề, làm rõ tiêu chuẩn |\n| **Thỏa mãn thấp** | Nói chuyện trong tuần này (Thư) | Tìm nguyên nhân: sai chỗ, thiếu kỹ năng hay chuyện riêng? |\n\nNhìn vào cả đội CS2: hài lòng 2,33, thấp nhất công ty; hiệu suất 70,2, ngang mức chung. Một báo cáo chỉ có cột hiệu suất sẽ ghi \"đạt\". Đó chính là góc dưới bên trái của bảng, ở cỡ cả một đội.\n\n## 3. Khi thấy hiệu suất thấp, đừng vội nghĩ tới động lực\n\nHiệu suất cần đủ bốn thứ. Thiếu thứ nào thì sửa thứ đó:\n\n1. **Rõ kỳ vọng:** biết thế nào là làm tốt.\n2. **Khả năng:** đã được dạy và đã tập.\n3. **Cơ hội:** có công cụ, thời gian, quyền hạn.\n4. **Động lực:** muốn làm.\n\nHỏi theo thứ tự ấy. Bài phát biểu truyền lửa không giúp được người chưa có mật khẩu vào hệ thống.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Theo dữ liệu Gallup ở Bài 1.4, 78% người lao động Việt Nam cho rằng đang là lúc tốt để tìm việc, trong khi chỉ 9% gắn kết. Người giỏi mà bất mãn không cãi; họ cập nhật hồ sơ. Vì vậy hãy hỏi trước khi họ có câu trả lời ở nơi khác.\n\n> [!TIP] Tô màu bốn ô mỗi quý\n> Viết tên từng người vào bốn ô, cho riêng bạn xem. Nếu một người chuyển ô mà bạn không biết vì sao, đó là cuộc trò chuyện cần đặt lịch trước tiên.\n\n> [!WARNING] Lỗi hay gặp\n> Đổi tất cả thành tiệc và quà. Niềm vui ngắn hạn không thay được mục tiêu rõ, góp ý hữu ích và cách đối xử công bằng.\n\n> Nguồn: tóm tắt [Judge, Thoresen, Bono và Patton (2001)](https://synapsesocial.com/papers/W2048923737), Psychological Bulletin; số của Nhà Gọn tính từ tệp mô phỏng.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i04_groups",
      "moduleId": "lead_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: Nhóm, đội và năm giai đoạn trưởng thành",
      "summary": "Quy mô nhóm, vai trò, chuẩn mực, kẻ ăn theo và điều người lãnh đạo nên làm ở từng giai đoạn.",
      "externalUrl": "https://www.youtube.com/watch?v=KMpNzHVBvZg",
      "contentText": "> Câu hỏi của bài: **vì sao nhóm bài tập tám người thường chỉ có ba người làm?**\n\nHọc xong bài này, bạn phân biệt nhóm với đội, tính số quan hệ trong nhóm, nhận ra giai đoạn phát triển và chọn cách dẫn dắt *(CLO2, CLO4)*.\n\n## 1. Nhóm chưa phải là đội\n\nMười người chờ thang máy là đám đông. Mười hai người cùng phòng, mỗi người một chỉ tiêu, là **nhóm**. **Đội** là nhóm có mục tiêu chung, phụ thuộc lẫn nhau và cùng chịu trách nhiệm về kết quả. Không phải việc nào cũng cần đội: nếu cộng kết quả từng người lại là xong, hãy để họ làm riêng cho nhanh.\n\n> [!EXAMPLE] Ví dụ 4: Thêm người, thêm bao nhiêu mối quan hệ?\n> **Công thức:** số cặp trong nhóm n người là n × (n - 1) / 2.\n>\n> **Tính:** 4 người có 6 cặp; 8 người có 28 cặp; 12 người có 66 cặp.\n>\n> **Rút ra:** người tăng gấp ba, số quan hệ tăng gấp 11. Linh chia CS2 thành ba tổ 4 người, mỗi tổ 6 cặp, có tổ trưởng luân phiên theo tháng.\n\n## 2. Ba lực vô hình trong nhóm\n\n- **Vai trò:** người lo việc, người lo tình cảm, và cả người phá đám. Xung đột vai trò xảy ra khi một người nhận hai yêu cầu trái nhau.\n- **Chuẩn mực:** luật không viết ra. \"Ở đây không ai về trước sếp\" là một chuẩn mực, dù không ai từng thông báo.\n- **Ăn theo:** khi phần đóng góp bị hòa lẫn, người ta gắng ít đi. Cách chữa: nhóm nhỏ hơn, phần việc có tên người, và kết quả từng phần nhìn thấy được.\n\n## 3. Năm giai đoạn\n\n| Giai đoạn | Dấu hiệu | Người lãnh đạo nên |\n| :--- | :--- | :--- |\n| Hình thành | Lịch sự, dè dặt | Nói rõ mục tiêu, vai trò; cho mọi người làm quen |\n| Sóng gió | Cãi nhau, chia phe, thử giới hạn | Giữ xung đột ở phần việc, dạy cách bất đồng |\n| Chuẩn hóa | Có thỏa thuận, có tiếng cười riêng | Viết lại quy ước, trao bớt quyền |\n| Hiệu suất | Tự giải quyết vấn đề | Gỡ vật cản, đứng lùi lại |\n| Kết thúc | Dự án xong, có người đi | Ghi công, rút bài học |\n\nMô hình của Tuckman là bản đồ, không phải lịch trình. Thêm một người mới hoặc đổi sếp, đội có thể lùi về sóng gió. CS2 của Linh, dù ngồi cạnh nhau gần một năm, đang ở đúng chỗ ấy.\n\n> [!TIP] Viết quy ước nhóm trong 15 phút\n> Hỏi cả nhóm: điều gì từng làm bạn khó chịu ở nhóm cũ? Mỗi điều đổi thành một quy ước tích cực, tối đa năm điều, ai cũng ký. Dùng cho nhóm bài tập của bạn ngay tuần này.\n\n> [!WARNING] Lỗi hay gặp\n> Thấy cãi nhau là dập ngay. Đội bị ép nhảy qua sóng gió sẽ mang mâu thuẫn ấy vào giai đoạn sau, dưới dạng im lặng.\n\n> Nguồn: mô hình năm giai đoạn của Tuckman, hiện tượng ăn theo là kiến thức chung; ví dụ giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i04_decision",
      "moduleId": "lead_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.5: Lãnh đạo nhóm ra quyết định",
      "summary": "Khi nào nên quyết cùng nhóm, tư duy bầy đàn, bốn cách chống lại nó và một buổi họp quyết định 45 phút.",
      "externalUrl": "https://www.youtube.com/watch?v=xanOR8_cqPU",
      "contentText": "> Câu hỏi của bài: **sao một phòng toàn người thông minh lại cùng gật đầu với một ý dở?**\n\nHọc xong bài này, bạn quyết định khi nào cần cả nhóm, nhận ra tư duy bầy đàn và điều khiển một buổi họp ra quyết định *(CLO2, CLO3, CLO4)*.\n\n## 1. Quyết một mình hay quyết cùng nhóm?\n\nNhóm cho nhiều thông tin hơn và cam kết mạnh hơn, đổi lại tốn thời gian và dễ dựa dẫm. Ba câu hỏi nhanh: chất lượng quyết định có quan trọng không; tôi đã đủ thông tin chưa; mọi người có phải tự nguyện làm theo thì việc mới chạy không? Bài 6.3 sẽ biến ba câu này thành một bảng quyết định.\n\n> [!EXAMPLE] Ví dụ 5: Cái giá của một cuộc họp\n> **Dữ liệu:** cả đội 12 người họp 90 phút để chọn mẫu phiếu khảo sát. Chi phí nhân công trung bình 75 nghìn đồng một giờ.\n>\n> **Tính:** 12 × 1,5 = 18 giờ công; 18 × 75 = 1.350 nghìn đồng, tức 1,35 triệu đồng. Nếu 3 người họp 30 phút: 1,5 giờ công, 112,5 nghìn đồng.\n>\n> **Rút ra:** việc nhỏ, đảo ngược được, thì giao cho nhóm nhỏ. Để dành cả đội cho việc cần cả đội cam kết.\n\n## 2. Tư duy bầy đàn\n\nIrving Janis dùng từ này cho những nhóm gắn bó tới mức ham **đồng thuận** hơn ham **đúng**. Dấu hiệu:\n\n- Người lãnh đạo nói ý mình trước, và cuộc họp kết thúc sớm.\n- Ai nghi ngờ thì được khuyên \"đừng tiêu cực\".\n- Không ai hỏi \"nếu sai thì sao?\".\n- Sau họp, ngoài hành lang mới nghe ý kiến thật.\n\nBốn cách chống: (1) người lãnh đạo **nói sau cùng**; (2) mỗi người **viết ý ra giấy trước** khi thảo luận; (3) cử một người **phản biện**, luân phiên; (4) làm bài tập **\"giả sử đã thất bại\"**: tưởng tượng sáu tháng sau kế hoạch hỏng, mỗi người viết ba lý do.\n\n## 3. Một buổi họp quyết định 45 phút\n\n| Phút | Việc | Câu của người dẫn |\n| :---: | :--- | :--- |\n| 5 | Nêu quyết định và ai chốt | \"Hôm nay chọn ca trực Tết. Tôi chốt sau khi nghe mọi người.\" |\n| 7 | Viết im lặng | \"Mỗi người ghi hai phương án.\" |\n| 13 | Đọc vòng tròn, chưa bình luận | \"Đạt trước, tôi sau cùng.\" |\n| 15 | Thảo luận, phản biện | \"Phương án này hỏng ở đâu?\" |\n| 5 | Chốt, nêu lý do | \"Tôi chọn phương án hai vì...\" |\n\nTổng cộng 45 phút. Bước viết im lặng giúp người ít nói như Thư có mặt trong kết quả; đọc vòng tròn từ người mới tới người lâu năm giúp Đạt không phải lặp lại lời Hạnh.\n\n> [!TIP] Nói rõ kiểu quyết định ngay từ đầu\n> \"Tôi hỏi ý kiến rồi quyết\" khác với \"cả nhóm cùng quyết\". Nói sai kiểu, bạn thu được ý kiến và mất lòng tin.\n\n> [!WARNING] Lỗi hay gặp\n> Hỏi ý kiến khi đã quyết xong. Nhân viên nhận ra rất nhanh, và lần sau họ sẽ không nói nữa.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một nhân viên chấm: làm được 0,5; được nhận 0,8; đáng 0,9. Tính động lực kỳ vọng. Tăng câu nào thêm 0,3 thì lợi nhất?\n2. Nhóm 6 người có bao nhiêu cặp? Thêm 2 người thì thêm bao nhiêu cặp?\n3. Dự một cuộc họp thật tuần này và đánh dấu xem có bao nhiêu trong bốn dấu hiệu bầy đàn.\n\n> [!NOTE] Đáp án\n> Câu 1: 0,5 × 0,8 × 0,9 = 0,36. Tăng câu đầu lên 0,8 cho 0,576, tức khoảng 0,58, là mức tăng lớn nhất vì nó đang thấp nhất (hai câu kia tối đa chỉ tới 1). Câu 2: 15 cặp; 8 người có 28 cặp, thêm 13. Câu 3: từ hai dấu hiệu trở lên thì đề nghị bước viết im lặng cho lần họp sau.\n\n> Nguồn: khái niệm tư duy bầy đàn của Janis và kỹ thuật nhóm danh nghĩa là kiến thức chung. Mô tả học phần có \"lãnh đạo ra quyết định nhóm\" nhưng kế hoạch tuần không có bài, nên bài này được thêm vào.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i04_fc",
      "moduleId": "lead_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Động lực, thỏa mãn và nhóm (8 thẻ)",
      "summary": "Các lý thuyết và công thức của Chương 4.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "lead_fc04_1",
            "front": "Yếu tố duy trì",
            "back": "Lương, quy định, điều kiện làm việc; thiếu thì bất mãn, đủ chưa chắc hứng khởi."
          },
          {
            "id": "lead_fc04_2",
            "front": "Động lực kỳ vọng",
            "back": "Làm được × được nhận × đáng; một thừa số bằng 0 thì tích bằng 0."
          },
          {
            "id": "lead_fc04_3",
            "front": "Lý thuyết công bằng",
            "back": "Người ta so tỷ lệ nhận về trên bỏ ra của mình với người khác."
          },
          {
            "id": "lead_fc04_4",
            "front": "Ba nhu cầu bên trong",
            "back": "Tự chủ, năng lực, gắn kết."
          },
          {
            "id": "lead_fc04_5",
            "front": "Thỏa mãn và hiệu suất",
            "back": "Tương quan khoảng 0,30: có liên hệ, vừa phải, chưa rõ chiều nhân quả."
          },
          {
            "id": "lead_fc04_6",
            "front": "Số cặp trong nhóm n người",
            "back": "n × (n - 1) / 2"
          },
          {
            "id": "lead_fc04_7",
            "front": "Ăn theo",
            "back": "Gắng ít đi khi phần đóng góp của mình bị hòa lẫn."
          },
          {
            "id": "lead_fc04_8",
            "front": "Tư duy bầy đàn",
            "back": "Nhóm ham đồng thuận hơn ham đúng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i04_quiz",
      "moduleId": "lead_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Động lực, thỏa mãn và nhóm (8 câu • 13 phút)",
      "summary": "Tám câu về động lực, công bằng, nhóm và quyết định.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "lead_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Theo Herzberg, điều nào là yếu tố tạo động lực?",
            "options": [
              {
                "id": "a",
                "text": "Máy lạnh hoạt động tốt"
              },
              {
                "id": "b",
                "text": "Quy định nghỉ phép rõ ràng"
              },
              {
                "id": "c",
                "text": "Được giao trách nhiệm và được ghi nhận"
              },
              {
                "id": "d",
                "text": "Lương trả đúng ngày"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ba điều kia thuộc nhóm duy trì: có thì hết than phiền, chưa chắc hứng khởi.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "lead_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Một nhân viên chấm: làm được 0,9; được nhận 0,1; đáng 0,9. Nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Trả lời hứa cũ và công khai cách tính thưởng"
              },
              {
                "id": "b",
                "text": "Cho đi học thêm kỹ năng"
              },
              {
                "id": "c",
                "text": "Tăng mức thưởng gấp đôi"
              },
              {
                "id": "d",
                "text": "Đổi sang việc khác"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tích chỉ 0,081 vì người này không tin mình sẽ được nhận. Kỹ năng và giá trị phần thưởng đều đã cao.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "lead_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu nào viết tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "\"Cả đội cố hết sức trong tháng này\""
              },
              {
                "id": "b",
                "text": "\"Đến 31 tháng 3, giảm đơn trễ từ 14% xuống 8%, xem lại mỗi thứ hai\""
              },
              {
                "id": "c",
                "text": "\"Không bao giờ để đơn nào bị trễ nữa\""
              },
              {
                "id": "d",
                "text": "\"Phục vụ khách tốt hơn trước\""
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mục tiêu tốt cụ thể, đủ khó, có hạn và có phản hồi. Mục tiêu không bao giờ trễ thì không ai tin là làm được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "lead_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Hệ số tương quan giữa thỏa mãn và hiệu suất khoảng 0,30 nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Vui vẻ chắc chắn làm người ta giỏi hơn"
              },
              {
                "id": "b",
                "text": "30% nhân viên hài lòng"
              },
              {
                "id": "c",
                "text": "Hai điều không liên quan"
              },
              {
                "id": "d",
                "text": "Có liên hệ vừa phải, còn nhiều yếu tố khác, và chưa rõ điều nào sinh ra điều nào"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hệ số tương quan đo mức cùng biến đổi, không phải tỷ lệ phần trăm và cũng không chứng minh nguyên nhân.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "lead_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm tăng từ 5 lên 10 người. Số cặp quan hệ thay đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Từ 5 lên 10"
              },
              {
                "id": "b",
                "text": "Từ 10 lên 20"
              },
              {
                "id": "c",
                "text": "Từ 25 lên 100"
              },
              {
                "id": "d",
                "text": "Từ 10 lên 45"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "5 × 4 / 2 = 10 và 10 × 9 / 2 = 45. Người gấp đôi, quan hệ gấp 4,5.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "lead_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Đội đang ở giai đoạn sóng gió. Người lãnh đạo nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Cấm tranh luận cho tới khi yên ổn"
              },
              {
                "id": "b",
                "text": "Đứng lùi lại và để đội tự lo"
              },
              {
                "id": "c",
                "text": "Giữ tranh luận ở phần việc và dạy cách bất đồng"
              },
              {
                "id": "d",
                "text": "Thay hết những người hay cãi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đứng lùi lại hợp với giai đoạn hiệu suất. Dập tranh luận chỉ biến mâu thuẫn thành im lặng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "lead_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Bước nào giúp chống tư duy bầy đàn?",
            "options": [
              {
                "id": "a",
                "text": "Mỗi người viết ý ra giấy trước khi thảo luận"
              },
              {
                "id": "b",
                "text": "Người lãnh đạo nêu ý mình đầu tiên"
              },
              {
                "id": "c",
                "text": "Chỉ mời người cùng quan điểm"
              },
              {
                "id": "d",
                "text": "Kết thúc họp càng nhanh càng tốt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Viết trước giữ lại ý kiến riêng khi chưa ai bị ảnh hưởng. Ba cách kia đều đẩy nhóm về phía đồng thuận sớm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "lead_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Họp 10 người trong 2 giờ, mỗi giờ công 80 nghìn đồng, để chọn loại bút. Nhận xét nào hợp lý?",
            "options": [
              {
                "id": "a",
                "text": "Tốn 160 nghìn đồng, chấp nhận được"
              },
              {
                "id": "b",
                "text": "Tốn 1,6 triệu đồng cho việc nhỏ và đảo ngược được; giao một người chọn"
              },
              {
                "id": "c",
                "text": "Tốn 800 nghìn đồng, vẫn nên họp đủ"
              },
              {
                "id": "d",
                "text": "Không tốn gì vì mọi người đã có lương"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "10 × 2 × 80 = 1.600 nghìn đồng. Dùng cả nhóm cho việc cần nhiều thông tin hoặc cần mọi người cam kết.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i04_groupwork",
      "moduleId": "lead_m04",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Hồ sơ làm việc nhóm và luân phiên lãnh đạo",
      "summary": "Tuần 1 đến 9: viết thỏa thuận nhóm, luân phiên làm trưởng nhóm, phỏng vấn một người lãnh đạo thật và cho nhau phản hồi, chấm theo rubric làm việc nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để hỏi lại khái niệm, gợi ý câu hỏi phỏng vấn và kiểm tra chính tả. Biên bản họp, nhận xét về nhau và bài học rút ra phải do chính nhóm viết từ việc đã xảy ra. Không đưa tên hay chuyện riêng của người khác vào công cụ AI. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, làm từ tuần 1 đến tuần 9. Đề cương chấm **làm việc nhóm** suốt môn học, nên bài này dùng chính nhóm bạn làm phòng thí nghiệm lãnh đạo *(CLO3, CLO4, CLO5)*:\n\n1. **Tuần 1, thỏa thuận nhóm:** mục tiêu, năm quy ước, cách ra quyết định, việc làm khi có người trễ hẹn (Bài 4.4).\n2. **Tuần 2 đến 8, trưởng nhóm luân phiên:** mỗi tuần một người dẫn, chọn trước một kỹ năng để thử, rồi viết nhật ký bốn dòng (Bài 5.1). Ai cũng dẫn ít nhất một lần.\n3. **Tuần 4, phỏng vấn một người đang lãnh đạo thật,** 20 đến 30 phút: trưởng ca, chủ quán, trưởng câu lạc bộ. Xin phép trước, đổi tên trong bài nếu họ muốn.\n4. **Tuần 6, giữa chặng:** chấm nhóm theo tám phần của mô hình tên lửa (Bài 5.9), chọn phần yếu đầu tiên và sửa nó trong hai tuần.\n5. **Tuần 9, phản hồi trong nhóm:** mỗi người nhận từ từng bạn một điều nên giữ và một điều nên thử, theo tình huống, hành vi, tác động (Bài 5.6).\n\n**Sản phẩm:** hồ sơ 6 đến 8 trang gồm thỏa thuận nhóm, nhật ký của từng trưởng nhóm, tóm tắt phỏng vấn, bảng chấm trước và sau, bảng đóng góp mà cả nhóm đã đồng ý. Số trang là gợi ý của khóa mở; tại trường, hãy theo quy định của giảng viên.\n\n> [!TIP] Ghi ngay trong ngày họp\n> Nhật ký viết dồn ở tuần 9 đọc rất giống nhau. Bốn dòng viết ngay sau buổi họp mới có chi tiết thật.\n\n> [!WARNING] Người đi nhờ\n> Đừng đợi tới bảng đóng góp cuối kỳ mới nói. Dùng bốn bước của Bài 5.4 ngay lần trễ hẹn thứ hai, và ghi lại điều đã thống nhất.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Đúng hẹn, giữ quy ước đã ký, tôn trọng khác biệt; mỗi người dẫn nhóm ít nhất một tuần."
          },
          {
            "criterion": "Kỹ năng thảo luận (CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Lắng nghe, hỏi mở, bất đồng về việc chứ không về người; biên bản cho thấy ai cũng được nói."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến (CLO2, CLO5)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Nhật ký dựa trên việc thật, chẩn đoán đúng phần yếu của nhóm, có một thay đổi đo được trước và sau."
          }
        ]
      },
      "estimatedMinutes": 600,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i05_selflead",
      "moduleId": "lead_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Lãnh đạo bản thân và thời gian của mình",
      "summary": "Nhật ký rút kinh nghiệm, ma trận quan trọng và gấp, thời gian tập trung và một tuần mẫu.",
      "externalUrl": "https://www.youtube.com/watch?v=tT89OZ7TNwc",
      "contentText": "> Câu hỏi của bài: **chưa sắp nổi ngày của mình thì sắp việc cho 12 người bằng cách nào?**\n\nHọc xong bài này, bạn dùng nhật ký để học từ trải nghiệm và sắp lại thời gian theo mức quan trọng *(CLO4)*.\n\n## 1. Học từ việc vừa xảy ra\n\nChương 1 nói trải nghiệm chỉ dạy ta khi ta dừng lại nhìn nó. Mẫu ghi năm phút cuối ngày có bốn dòng:\n\n1. **Việc gì** đã xảy ra, bằng sự kiện, không phán xét.\n2. **Tôi** đã làm gì và nghĩ gì lúc đó.\n3. **Vì sao** kết quả ra như vậy, kể cả phần của tình huống.\n4. **Lần sau** tôi thử điều gì khác, vào ngày nào.\n\nDòng thứ tư là dòng hay bị bỏ trống. Không có nó, nhật ký thành sổ than thở.\n\n## 2. Quan trọng và gấp\n\n| | Gấp | Không gấp |\n| :--- | :--- | :--- |\n| **Quan trọng** | Khách bị hỏng ống nước: làm ngay | Trò chuyện riêng, dạy người mới: đặt lịch trước |\n| **Ít quan trọng** | Tin nhắn hỏi số điện thoại: giao hoặc gộp lại | Lướt nhóm chat: bỏ |\n\nLãnh đạo nằm nhiều nhất ở ô trên bên phải, ô không bao giờ tự nhắc bạn. Vì vậy nó phải vào lịch trước, và việc gấp lấp vào chỗ còn lại.\n\n> [!EXAMPLE] Ví dụ 1: Lấy lại 3 giờ mỗi tuần\n> **Dữ liệu:** Linh trả lời tin nhắn nội bộ 18 lần một ngày, mỗi lần kể cả thời gian nhớ lại việc đang dở là 6 phút.\n>\n> **Tính:** 18 × 6 = 108 phút. Gộp thành 3 lần, mỗi lần 24 phút: 72 phút. Tiết kiệm 36 phút một ngày, 180 phút tức 3 giờ một tuần 5 ngày.\n>\n> **Rút ra:** 3 giờ đó đủ cho 9 cuộc trò chuyện riêng 20 phút. Với việc khẩn, cả đội thống nhất: gọi điện, đừng nhắn.\n\n> [!TIP] Hai khối giờ bất khả xâm phạm\n> Mỗi tuần đặt hai khối 90 phút vào lúc bạn tỉnh nhất, ghi tên công việc cụ thể, tắt thông báo. Ai cần gấp thì có số điện thoại.\n\n> [!WARNING] Lỗi hay gặp\n> Tự hào vì bận. Bận là số giờ đã tiêu, không phải kết quả. Hãy hỏi: nếu tuần này chỉ được giữ một việc, đó là việc nào?\n\n> Nguồn: ma trận quan trọng và gấp là công cụ quen thuộc trong quản lý thời gian; số liệu của Linh là giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i05_communicate",
      "moduleId": "lead_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Truyền đạt rõ và chọn đúng kênh",
      "summary": "Bốn phần của một thông điệp, chọn kênh theo độ khó, viết tin nhắn hai chiều và kiểm tra người nhận đã hiểu.",
      "externalUrl": "https://www.youtube.com/watch?v=WgxcznI1cpo",
      "contentText": "> Câu hỏi của bài: **đã nhắn trong nhóm rồi, sao vẫn năm người làm sai?**\n\nHọc xong bài này, bạn soạn một thông điệp công việc đủ bốn phần, chọn kênh phù hợp và kiểm tra mức hiểu *(CLO3)*.\n\n## 1. Bốn phần của một thông điệp\n\nNgười nghe cần trả lời được bốn câu: **chuyện gì**, **vì sao**, **tôi phải làm gì**, **đến khi nào**. Thiếu \"vì sao\", người ta làm như máy. Thiếu \"tôi phải làm gì\", cả nhóm nghĩ người khác sẽ làm.\n\n- Trước: \"Từ mai mọi người chú ý phần xác nhận lịch giúp chị nhé!\"\n- Sau: \"Tuần rồi 11 khách chờ mà không có ai đến, vì lịch chưa được xác nhận. Từ thứ hai, ai nhận cuộc gọi thì tự nhắn xác nhận trước 17 giờ hôm trước. Mẫu tin ở mục ghim. Ai vướng, trả lời dưới đây trước trưa mai.\"\n\n## 2. Chọn kênh theo độ khó\n\n| Nội dung | Kênh nên dùng | Vì sao |\n| :--- | :--- | :--- |\n| Con số, lịch, quy trình | Văn bản, bảng, video ngắn | Cần xem lại nhiều lần |\n| Ý tưởng cần góp nhanh | Bảng chung, khảo sát ngắn | Người ít nói cũng có chỗ |\n| Chuyện nhạy cảm, góp ý khó | Gặp mặt hoặc gọi có hình | Cần thấy nét mặt, hỏi lại ngay |\n| Thay đổi lớn | Nói trực tiếp, rồi gửi văn bản | Lần đầu để cảm, lần sau để tra |\n\n> [!EXAMPLE] Ví dụ 2: Bao nhiêu người thật sự biết?\n> **Dữ liệu:** Linh đăng quy định mới trong nhóm. 12 người, 9 người đã xem, 6 người trả lời đúng câu hỏi \"phải nhắn xác nhận trước mấy giờ?\".\n>\n> **Tính:** 9 / 12 = 75% đã xem; 6 / 12 = 50% đã hiểu.\n>\n> **Rút ra:** \"đã xem\" chưa phải \"đã hiểu\". Linh nhắc lại trong buổi họp 8 phút và mời Đạt nói lại bằng lời của mình.\n\n## 3. Hỏi để biết người ta đã hiểu\n\n\"Mọi người hiểu chưa?\" gần như luôn được đáp \"rồi ạ\". Hãy hỏi câu buộc phải dùng thông tin: \"Khách đặt chiều thứ bảy thì em nhắn lúc nào?\". Nếu sai, lỗi trước tiên thuộc về cách bạn nói.\n\n> [!TIP] Một tin nhắn, một việc\n> Tin có ba yêu cầu thường chỉ được làm một. Nếu buộc phải gộp, hãy đánh số và ghi tên người ở đầu từng dòng.\n\n> [!WARNING] Lỗi hay gặp\n> Góp ý chuyện nhạy cảm bằng tin nhắn lúc 11 giờ đêm. Chữ không có giọng nói, nên người đọc tự thêm giọng tệ nhất vào.\n\n> Nguồn: hướng dẫn chọn kênh là tổng hợp kinh nghiệm phổ biến; số liệu giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i05_listen",
      "moduleId": "lead_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Lắng nghe để người ta dám nói thật",
      "summary": "Ba mức nghe, bốn động tác, và buổi trò chuyện riêng 20 phút.",
      "externalUrl": "https://www.youtube.com/watch?v=cSohjlYQI2A",
      "contentText": "> Câu hỏi của bài: **nhân viên nói \"em ổn mà\", bạn hỏi tiếp câu gì?**\n\nHọc xong bài này, bạn thực hành nghe chủ động và điều khiển một buổi trò chuyện riêng 20 phút *(CLO3, CLO4)*.\n\n## 1. Ba mức nghe\n\n- **Nghe để trả lời:** đang soạn câu nói của mình trong lúc người kia nói.\n- **Nghe để hiểu ý:** nắm được sự việc và lập luận.\n- **Nghe cả cảm xúc:** nhận ra điều chưa nói, như giọng chùng xuống hay chủ đề bị né.\n\nBốn động tác giúp đi từ mức một lên mức ba: **im lặng** đủ lâu (đếm thầm đến năm), **hỏi mở** (\"kể thêm cho chị nghe\"), **nhắc lại** bằng lời của mình (\"chị hiểu là em mệt vì ca tối, đúng không?\"), và **gọi tên cảm xúc** một cách dè dặt (\"nghe như em đang thất vọng\").\n\n## 2. Buổi trò chuyện riêng 20 phút\n\n| Phút | Ai nói | Nội dung |\n| :---: | :--- | :--- |\n| 10 | Nhân viên | Điều họ muốn nói, họ chọn thứ tự |\n| 5 | Người lãnh đạo | Góp ý, thông tin mới, một lời ghi nhận |\n| 5 | Cả hai | Ai làm gì trước lần gặp sau |\n\n> [!EXAMPLE] Ví dụ 3: 4 giờ có đáng không?\n> **Dữ liệu:** 12 người, 20 phút, hai tuần một lần: 4 giờ. Một năm 26 kỳ là 104 giờ. Giờ công của Linh tính 120 nghìn đồng. Thay một người nghỉ tốn 24 triệu đồng.\n>\n> **Tính:** 104 × 120 = 12.480 nghìn đồng, khoảng 12,5 triệu đồng.\n>\n> **Rút ra:** chỉ cần giữ được một người mỗi hai năm là hòa vốn. CS2 mất 5 người trong một năm.\n\n## 3. Thư lên tiếng\n\n> [!EXAMPLE] Ví dụ 4: Sau năm giây im lặng\n> **Tình huống:** Linh: \"Dạo này họp em ít nói hẳn\". Thư: \"Em bình thường mà chị\". Linh im lặng năm giây, rồi hỏi: \"Lần gần nhất em thấy muốn nói mà thôi là khi nào?\". Thư kể: tháng trước Thư góp ý về mẫu tin, có người cười, và chị không nói gì.\n>\n> **Phân tích:** câu hỏi về một lần cụ thể dễ trả lời hơn câu \"em có sao không\". Nguyên nhân hóa ra nằm ở sự im lặng của chính Linh.\n>\n> **Rút ra:** Linh cảm ơn, nhận phần lỗi, không thanh minh, và hứa một việc làm được ngay: lần tới sẽ chặn tiếng cười.\n\n> [!TIP] Ghi lời hứa trước mặt họ\n> Viết việc bạn đã hứa vào sổ ngay lúc đó, và mở đầu buổi sau bằng chính dòng ấy. Không gì nói \"chị có nghe\" rõ hơn thế.\n\n> [!WARNING] Lỗi hay gặp\n> Giải quyết hộ quá nhanh. Người vừa kể xong một chuyện buồn thường cần được hiểu trước khi cần lời khuyên. Hãy hỏi: \"Em muốn chị nghe thôi hay cùng tìm cách?\"\n\n> Nguồn: kỹ thuật nghe chủ động là kiến thức chung; tình huống giả định, nối tiếp Bài 2.2.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i05_assertive",
      "moduleId": "lead_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.4: Quả quyết mà vẫn tôn trọng",
      "summary": "Phân biệt né tránh, gây hấn và quả quyết; công thức bốn bước; từ chối đúng cách.",
      "externalUrl": "https://www.youtube.com/watch?v=MYydqAibFtM",
      "contentText": "> Câu hỏi của bài: **làm sao nói \"không\" mà ngày mai vẫn làm việc với nhau được?**\n\nHọc xong bài này, bạn diễn đạt nhu cầu và giới hạn của mình một cách rõ ràng, công bằng, không né tránh cũng không tấn công *(CLO3, CLO4)*.\n\n## 1. Ba cách phản ứng\n\n| | Né tránh | Gây hấn | Quả quyết |\n| :--- | :--- | :--- | :--- |\n| Coi trọng ai | Người kia | Mình | Cả hai |\n| Khi Khải đi trễ | \"Thôi không sao\" | \"Cậu coi thường mọi người à?\" | \"Em trễ ba lần tuần này, Đạt phải trực thay. Từ mai chị cần em có mặt lúc 8 giờ.\" |\n| Hệ quả | Đạt bực, Khải trễ tiếp | Khải phòng thủ | Có chuẩn để theo |\n\n## 2. Bốn bước\n\n1. **Sự việc:** điều máy quay ghi được. \"Ba lần tuần này\", không phải \"lúc nào cũng\".\n2. **Tác động:** ai bị ảnh hưởng, ra sao.\n3. **Yêu cầu:** hành vi cụ thể, có thời điểm.\n4. **Mở lời:** \"Có điều gì chị chưa biết không?\"\n\nBước bốn làm nên khác biệt. Có thể Khải đang đưa mẹ đi trị bệnh mỗi sáng. Tiêu chuẩn vẫn giữ, cách giải quyết thì có thể khác.\n\n## 3. Từ chối đúng cách\n\n> [!EXAMPLE] Ví dụ 5: Một yêu cầu quá sức\n> **Tình huống:** giám đốc Phong muốn CS2 làm thêm báo cáo tuần, ước tính 6 giờ. Đội đã kín 480 giờ công của tuần, đang dùng 474.\n>\n> **Phân tích:** nhận hết thì khách chờ lâu hơn; từ chối trơn thì mất lòng. Linh nói: \"Em làm được trong 6 giờ còn lại, khi đó đội không còn giờ dự phòng nào. Nếu có thêm việc nữa, anh muốn em bỏ việc nào?\"\n>\n> **Rút ra:** đưa cho cấp trên lựa chọn kèm cái giá, đừng đưa một lời than.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Ở nơi trọng thể diện và thứ bậc, quả quyết không có nghĩa là nói thẳng trước đông người. Nói riêng, mở đầu bằng điều mình trân trọng, giữ nguyên yêu cầu. Mềm ở cách nói, chắc ở nội dung.\n\n> [!TIP] Tập trước với câu đầu tiên\n> Khó nhất là câu mở đầu. Viết ra, đọc thành tiếng ba lần, rồi mới gõ cửa. Linh, vốn hướng nội, làm vậy trước mọi cuộc trò chuyện khó.\n\n> [!WARNING] Lỗi hay gặp\n> Xin lỗi quá nhiều khi nêu yêu cầu chính đáng. \"Chị xin lỗi, chị ngại lắm, nhưng nếu được thì...\" khiến người nghe tưởng đó là điều tùy ý.\n\n> Nguồn: khái niệm quả quyết là kiến thức chung trong huấn luyện kỹ năng; ví dụ giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i05_stress",
      "moduleId": "lead_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.5: Căng thẳng: của mình và của đội",
      "summary": "Mức căng thẳng vừa đủ, yêu cầu và nguồn lực, dấu hiệu kiệt sức và việc người lãnh đạo thay đổi được.",
      "externalUrl": "https://www.youtube.com/watch?v=LRpB1mAKhrQ",
      "contentText": "> Câu hỏi của bài: **khi cả đội căng thẳng, một buổi học thiền có giải quyết được không?**\n\nHọc xong bài này, bạn nhận ra nguồn căng thẳng, so sánh yêu cầu với nguồn lực và chọn biện pháp ở cấp công việc trước cấp cá nhân *(CLO2, CLO4)*.\n\n## 1. Không căng quá, cũng không chùng quá\n\nÁp lực vừa phải giúp ta tỉnh táo; ít quá thì chán, nhiều và kéo dài thì phán đoán kém, dễ cáu, dễ ốm. Việc càng phức tạp, mức chịu được càng thấp: gấp khăn dưới áp lực thì được, xoa dịu khách đang khóc thì khó.\n\nGallup đo năm 2025: 13% người lao động Việt Nam nói hôm trước đã căng thẳng nhiều trong ngày, thấp hơn Đông Nam Á (25%) và thế giới (40%). Con số quốc gia thấp không bảo đảm đội của bạn ổn: trung bình giấu đi từng người.\n\n## 2. Yêu cầu và nguồn lực\n\nCăng thẳng tăng khi **yêu cầu** (khối lượng, khách khó, giờ giấc) vượt **nguồn lực** (người, thời gian, quyền quyết định, sự hỗ trợ). Có hai phía để chỉnh, và người lãnh đạo nắm phần lớn cả hai.\n\n> [!EXAMPLE] Ví dụ 6: Đếm tải trước khi khuyên \"cố lên\"\n> **Dữ liệu:** mỗi cuộc gọi trung bình 7 phút kể cả ghi chép. Một nhân viên có 480 phút, trừ nghỉ và họp còn 378 phút. Tuần này mỗi người nhận 66 cuộc một ngày.\n>\n> **Tính:** 378 / 7 = 54 cuộc là tối đa. 66 - 54 = 12 cuộc vượt, tức 84 phút làm thêm mỗi người mỗi ngày.\n>\n> **Rút ra:** vấn đề là phép chia, không phải tinh thần. Linh chuyển câu hỏi \"thợ đến chưa?\" sang tin nhắn tự động, bớt 13 cuộc một người.\n\n## 3. Dấu hiệu và việc cần làm\n\n- **Dấu hiệu kiệt sức:** mệt mà nghỉ không hết, lạnh nhạt với khách, thấy mình làm gì cũng vô ích.\n- **Ở cấp công việc:** giảm việc thừa, thêm người giờ cao điểm, cho đổi ca, rõ thứ tự ưu tiên.\n- **Ở cấp cá nhân:** ngủ, vận động, tắt thông báo, có người để nói.\n- **Khi vượt sức mình:** nếu ai đó có dấu hiệu nguy hiểm cho bản thân, hãy ở bên, báo người có trách nhiệm và giúp họ gặp chuyên gia. Bạn là quản lý, không phải bác sĩ.\n\n> [!TIP] Nhiệt kế hai giây\n> Đầu buổi họp, mỗi người giơ 1 đến 5 ngón tay cho mức năng lượng hôm nay. Ai giơ 1 hoặc 2 hai ngày liền, bạn gặp riêng trong ngày.\n\n> [!WARNING] Lỗi hay gặp\n> Dạy cách thở cho người đang bị giao gấp rưỡi việc. Biện pháp cá nhân có ích sau khi khối lượng đã hợp lý, không thay được nó.\n\n> Nguồn: [Gallup, trang dữ liệu Việt Nam](https://www.gallup.com/workplace/707642/state-global-workplace-vietnam-country-level-data.aspx); khung yêu cầu và nguồn lực là kiến thức chung; ví dụ giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i05_feedback",
      "moduleId": "lead_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.6: Phản hồi: vì sao một phần ba lại làm hỏng việc",
      "summary": "Kết quả từ 607 phép đo, cách nói về hành vi, và xây một hệ thống phản hồi cho cả đội.",
      "externalUrl": "https://www.youtube.com/watch?v=-oRKr5xA9N0",
      "contentText": "> Câu hỏi của bài: **góp ý cho nhân viên thì chắc chắn họ khá lên?**\n\nHọc xong bài này, bạn soạn phản hồi tập trung vào hành vi và thiết kế một hệ thống phản hồi thường xuyên *(CLO3, CLO5)*.\n\n## 1. Một kết quả làm nhiều người bất ngờ\n\nNghiên cứu tổng hợp của Kluger và DeNisi gộp **607 phép đo, 23.663 quan sát**. Trung bình, phản hồi giúp kết quả tăng (0,41 độ lệch chuẩn). Nhưng **hơn một phần ba** số lần phản hồi làm kết quả **giảm**. Giải thích của hai tác giả: phản hồi càng kéo sự chú ý về phía **con người** và càng rời xa **công việc** thì tác dụng càng yếu.\n\n- Kéo về con người: \"Em cẩu thả quá\", và cả \"Em thông minh ghê\".\n- Kéo về công việc: \"Ba trong mười đơn thiếu số nhà. Trước khi bấm gửi, đọc lại địa chỉ cho khách nghe.\"\n\n## 2. Câu chuyện ba phần\n\n**Tình huống, hành vi, tác động**, rồi mời người kia nói. Dùng cho cả khen lẫn góp ý:\n\n> [!EXAMPLE] Ví dụ 7: Khải, phiên bản một và phiên bản hai\n> **Phiên bản một:** \"Em nóng tính quá, khách sợ rồi đấy\".\n>\n> **Phiên bản hai:** \"Cuộc gọi 10 giờ 20 sáng nay (tình huống), em ngắt lời khách bốn lần (hành vi), khách gác máy và đặt bên khác (tác động). Lúc đó em đang nghĩ gì?\"\n>\n> **Rút ra:** Khải không đổi được \"tính\", nhưng đếm được số lần ngắt lời. Tuần sau Khải tự ghi: từ bốn xuống một.\n\n## 3. Từ lời góp ý tới hệ thống\n\n| Nhịp | Hình thức | Tiêu chuẩn |\n| :--- | :--- | :--- |\n| Trong ngày | Lời khen hoặc góp ý nhỏ | Dưới 2 phút, gần lúc sự việc xảy ra |\n| Hai tuần | Trò chuyện riêng | Hai chiều, có việc cần làm |\n| Quý | Nhìn lại mục tiêu | Không có gì bất ngờ |\n| Nửa năm | Phản hồi nhiều phía về người lãnh đạo | Ẩn danh, chỉ để phát triển |\n\nMỗi quý, nếu nhân viên ngạc nhiên về điểm đánh giá, hệ thống phía trên đã hỏng ở đâu đó. CS2 chấm \"góp ý hữu ích\" 2,83, thấp nhất công ty; Linh bắt đầu từ dòng đầu tiên.\n\n> [!TIP] Xin góp ý trước khi cho\n> \"Tuần rồi chị làm điều gì khiến việc của em khó hơn?\" Hỏi, cảm ơn, không cãi, sửa một điều. Sau ba lần như vậy, lời góp ý của bạn sẽ được nghe khác hẳn.\n\n> [!WARNING] Lỗi hay gặp\n> Kẹp lời chê giữa hai lời khen. Người nghe hoặc bỏ lỡ phần giữa, hoặc từ nay cảnh giác với mọi lời khen của bạn. Hãy nói riêng từng thứ.\n\n> Nguồn: tóm tắt [Kluger và DeNisi (1996)](https://cris.huji.ac.il/en/publications/the-effects-of-feedback-interventions-on-performance-a-historical/), Psychological Bulletin; tình huống giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i05_discipline",
      "moduleId": "lead_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.7: Kỷ luật công bằng và đúng luật",
      "summary": "Trước khi kỷ luật, năm bước công bằng, bốn hình thức trong Bộ luật Lao động và những việc bị cấm.",
      "externalUrl": "https://www.youtube.com/watch?v=0ieCAsXGPxg",
      "contentText": "> Câu hỏi của bài: **đi trễ một lần phạt 100 nghìn đồng, có được không?**\n\nHọc xong bài này, bạn xử lý vi phạm theo trình tự công bằng và nhận ra những cách phạt trái Bộ luật Lao động *(CLO4, CLO5)*.\n\n## 1. Kỷ luật là bước cuối của một chuỗi dài\n\nTrước khi nghĩ tới phạt, hỏi: người này có **biết** quy định không? Có **làm được** không? Người khác vi phạm có bị xử **như nhau** không? Đã được **nhắc** chưa? Nếu có câu trả lời \"không\", việc cần sửa nằm ở phía người lãnh đạo.\n\n## 2. Năm bước công bằng\n\n1. **Tìm hiểu** sự việc, xem chứng cứ, nghe người trong cuộc.\n2. **Nói riêng**, về hành vi, theo bốn bước của Bài 5.4.\n3. **Thỏa thuận** điều cần đổi, sự hỗ trợ và ngày xem lại.\n4. **Theo dõi** và ghi nhận cả khi có tiến bộ.\n5. **Xử lý chính thức** nếu vẫn tái diễn, cùng phòng nhân sự, đúng trình tự luật.\n\n## 3. Luật cho phép và cấm điều gì?\n\nTheo Bộ luật Lao động 2019 (Luật số 45/2019/QH14, bản hợp nhất tháng 12 năm 2026):\n\n- **Bốn hình thức** (Điều 124): khiển trách; kéo dài thời hạn nâng lương không quá 6 tháng; cách chức; sa thải.\n- **Cấm** (Điều 127): xâm phạm danh dự, nhân phẩm; **phạt tiền, cắt lương** thay cho kỷ luật; kỷ luật điều không có trong nội quy, hợp đồng hay pháp luật.\n- **Trình tự** (Điều 122): người sử dụng lao động phải chứng minh lỗi; có tổ chức đại diện người lao động tham gia; người lao động được tự bào chữa; lập biên bản; một hành vi chỉ một hình thức.\n- **Thời hiệu** (Điều 123): 6 tháng; 12 tháng với vi phạm liên quan tài chính, tài sản, bí mật.\n- **Không xử lý** khi người lao động đang ốm đau, mang thai, nghỉ thai sản hoặc nuôi con dưới 12 tháng tuổi.\n\n> [!EXAMPLE] Ví dụ 8: Bảng phạt trên tường\n> **Dữ liệu:** quản lý cũ của CS2 dán bảng: trễ 5 phút phạt 100 nghìn đồng. Tháng 11 có 23 lượt trễ.\n>\n> **Tính:** 23 × 100 = 2.300 nghìn đồng, tức 2,3 triệu đồng đã thu trái luật.\n>\n> **Rút ra:** Linh gỡ bảng, báo nhân sự hoàn tiền, và cùng đội tìm nguyên nhân: 15 trong 23 lượt rơi vào ca 7 giờ, lúc bãi xe chưa mở. Đổi giờ mở bãi giải quyết 65% vấn đề.\n\n> [!TIP] Ghi chép ngay trong ngày\n> Ngày, giờ, sự việc, lời của hai bên, điều đã thỏa thuận. Ghi chép trung thực bảo vệ cả nhân viên lẫn bạn.\n\n> [!WARNING] Lỗi hay gặp\n> Nêu tên người vi phạm trong nhóm chat để làm gương. Cách đó xâm phạm danh dự của họ, và cả đội học được rằng nên giấu lỗi.\n\n> Nguồn: [Bộ luật Lao động, văn bản hợp nhất](https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/12/221-vbhn-vpqh.signed.pdf); bài này để học, không thay tư vấn pháp lý. Một số sửa đổi có hiệu lực từ 1 tháng 3 năm 2027, hãy kiểm tra bản mới nhất.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i05_delegate",
      "moduleId": "lead_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.8: Ủy quyền: giao việc mà không bỏ rơi",
      "summary": "Vì sao người ta ngại giao, bài toán hoàn vốn thời gian, sáu điều cần nói và năm mức tự chủ.",
      "externalUrl": "https://www.youtube.com/watch?v=SI6cOkDOoyE",
      "contentText": "> Câu hỏi của bài: **\"tự làm cho nhanh\" đúng hôm nay, vậy sai ở chỗ nào?**\n\nHọc xong bài này, bạn chọn việc để giao, tính thời gian hoàn vốn và giao việc với mức tự chủ phù hợp *(CLO5)*.\n\n## 1. Bài toán của \"tự làm cho nhanh\"\n\n> [!EXAMPLE] Ví dụ 9: Báo cáo tuần của Linh\n> **Dữ liệu:** Linh làm báo cáo tuần mất 50 phút. Dạy Đạt mất 3 buổi, mỗi buổi 60 phút. Sau đó Linh chỉ cần 10 phút xem lại mỗi tuần.\n>\n> **Tính:** bỏ ra 180 phút, mỗi tuần được lại 40 phút, hoàn vốn sau 4,5 tuần. Sau một năm 52 tuần: 52 × 40 - 180 = 1.900 phút, gần 32 giờ.\n>\n> **Rút ra:** tuần này thì tự làm nhanh hơn thật. Từ tuần thứ năm trở đi, đó là cách chậm nhất. Đạt còn học được cách đọc số.\n\nNhìn lại nhật ký ở Chương 2: Linh dành 120 trong 480 phút, đúng 25% ngày, để nhận cuộc gọi thay nhân viên. Lý do thật thường không phải tốc độ, mà là sợ sai, thích được cần tới, hoặc chưa tin.\n\n## 2. Giao cái gì, giữ cái gì?\n\n- **Giao:** việc lặp lại, việc người khác làm tốt hơn mình, việc giúp ai đó lớn lên.\n- **Giữ:** khen, kỷ luật, chuyện bảo mật, định hướng của đội, và trách nhiệm cuối cùng.\n\nGiao quyền làm, không giao được trách nhiệm cuối cùng. Khi báo cáo của Đạt sai, Linh nói với giám đốc \"phần kiểm tra là của em\".\n\n## 3. Sáu điều cần nói, năm mức tự chủ\n\nKhi giao, nói đủ: **kết quả** mong muốn, **vì sao** quan trọng, **vì sao là bạn**, **giới hạn** (tiền, quyền, điều cấm), **hạn chót cùng các mốc xem lại**, và **chỗ hỏi** khi bí. Rồi chọn mức tự chủ:\n\n| Mức | Bạn nói | Hợp với |\n| :---: | :--- | :--- |\n| 1 | \"Làm đúng như chị chỉ\" | Đạt tuần đầu |\n| 2 | \"Tìm hiểu rồi báo, chị quyết\" | Đạt tháng thứ hai |\n| 3 | \"Đề xuất, chị đồng ý thì làm\" | Khải |\n| 4 | \"Cứ làm, báo chị sau\" | Thư |\n| 5 | \"Em toàn quyền\" | Hạnh, phần kèm người mới |\n\n> [!TIP] Hỏi lại thay vì nhận lại\n> Khi nhân viên mang việc đã giao trở lại, hãy hỏi: \"Em đã thử gì, và em nghiêng về cách nào?\". Việc vẫn ở phía họ, còn bạn góp suy nghĩ.\n\n> [!WARNING] Lỗi hay gặp\n> Giao xong rồi biến mất, tới hạn mới hỏi. Đó là bỏ rơi. Ngược lại, hỏi từng giờ là chưa giao. Mốc xem lại đã hẹn trước giúp tránh cả hai.\n\n> Nguồn: nguyên tắc ủy quyền là kiến thức chung; ví dụ nối tiếp nhật ký thời gian ở Chương 2, số liệu giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i05_rocket",
      "moduleId": "lead_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.9: Xây đội bằng mô hình tên lửa",
      "summary": "Tám phần của mô hình, an toàn tâm lý trong nghiên cứu của Google, và chẩn đoán một đội đang yếu.",
      "externalUrl": "https://www.youtube.com/watch?v=r0beFMaap7g",
      "contentText": "> Câu hỏi của bài: **đội yếu thì đi team building biển ba ngày, có đúng thuốc không?**\n\nHọc xong bài này, bạn chẩn đoán một đội bằng tám thành phần và chọn việc sửa trước tiên *(CLO2, CLO4)*.\n\n## 1. Tám phần của tên lửa\n\nMô hình tên lửa của Curphy và Hogan ví việc xây đội như phóng tên lửa: có thứ phải lắp trước. Đọc bảng từ trên xuống và dừng ở dòng đầu tiên mà đội bạn yếu.\n\n| Phần | Câu hỏi |\n| :--- | :--- |\n| Bối cảnh | Mọi người có hiểu giống nhau về khách hàng, khó khăn bên ngoài? |\n| Sứ mệnh | Ta tồn tại để làm gì, thế nào là thắng? |\n| Con người | Đủ người, đủ kỹ năng, rõ vai? |\n| Quy tắc | Ta họp, quyết định, giao tiếp theo cách nào? |\n| Cam kết | Mọi người có thật sự tin và làm? |\n| Nguồn lực và quyền | Có đủ quyền, tiền, công cụ? |\n| Tinh thần | Có tin nhau, nói thẳng được không? |\n| Kết quả | Có đạt mục tiêu và học được gì? |\n\nNhiều người bắt đầu từ \"tinh thần\" vì nó dễ thấy. Nhưng tinh thần xấu thường là khói; lửa nằm ở sứ mệnh mờ, vai trò chồng chéo hoặc thiếu quyền.\n\n## 2. Điều Google tìm thấy ở 180 đội\n\nDự án Aristotle của Google nghiên cứu 180 đội và kết luận: **ai** ở trong đội ít quan trọng hơn **cách họ làm việc với nhau**. Năm yếu tố theo thứ tự: **an toàn tâm lý**, tin cậy vào nhau, cấu trúc và sự rõ ràng, ý nghĩa, tác động. Quy mô đội, thâm niên, ngồi cùng chỗ hay tính hướng ngoại **không** cho thấy liên hệ đáng kể, ít nhất là tại Google.\n\n**An toàn tâm lý** là niềm tin rằng mình có thể hỏi, nhận lỗi, nói ngược mà không bị làm bẽ mặt. Nó không có nghĩa là dễ dãi: đội giỏi có cả an toàn lẫn tiêu chuẩn cao.\n\n## 3. Chẩn đoán CS2\n\n> [!EXAMPLE] Ví dụ 10: Đi biển hay viết lại sứ mệnh?\n> **Dữ liệu:** 12 người chấm tám phần từ 1 đến 5: bối cảnh 3,4; sứ mệnh 2,1; con người 3,2; quy tắc 2,4; cam kết 2,8; nguồn lực 3,0; tinh thần 2,3; kết quả 3,0. Đi biển ba ngày tốn 36 triệu đồng.\n>\n> **Phân tích:** dòng yếu đầu tiên từ trên xuống là sứ mệnh (2,1), rồi quy tắc (2,4). Hỏi sáu người \"CS2 thắng nghĩa là gì?\", Linh nhận sáu câu trả lời khác nhau.\n>\n> **Rút ra:** hai buổi 90 phút viết sứ mệnh và năm quy tắc họp, chi phí 36 giờ công, khoảng 2,7 triệu đồng nếu tính 75 nghìn đồng một giờ. Đi biển để dành ăn mừng khi đạt mục tiêu.\n\n> [!TIP] Câu nói tạo an toàn\n> \"Chuyện này chị chưa làm bao giờ, chị sẽ sai vài chỗ, nhắc chị nhé.\" Người lãnh đạo nhận mình có thể sai trước thì người khác mới dám.\n\n> [!WARNING] Lỗi hay gặp\n> Dùng nghiên cứu của Google như định luật. Đó là các đội kỹ sư và bán hàng của một công ty giàu; đội dọn nhà của bạn có thể có yếu tố khác đứng đầu. Lấy khung, rồi tự đo.\n\n> Nguồn: [Google re:Work](https://rework.withgoogle.com/intl/en/guides/understand-team-effectiveness); [Hogan Assessments](https://info.hoganassessments.com/blog/four-models-of-team-performance); điểm của CS2 là giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 8
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i05_develop",
      "moduleId": "lead_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.10: Phát triển người khác: kế hoạch, kèm cặp, trao quyền",
      "summary": "Kế hoạch phát triển một trang, bốn câu hỏi GROW và bốn điều kiện để trao quyền có tác dụng.",
      "externalUrl": "https://www.youtube.com/watch?v=Fjw7vEUdIDE",
      "contentText": "> Câu hỏi của bài: **người giỏi nhất đội rời đi vì hết chỗ để lớn, bạn đã có thể làm gì?**\n\nHọc xong bài này, bạn lập kế hoạch phát triển cá nhân, kèm cặp bằng câu hỏi và tạo điều kiện để nhân viên tự quyết *(CLO4, CLO5)*.\n\n## 1. Kế hoạch phát triển một trang\n\nMột kế hoạch dùng được có năm ô: **điểm mạnh** cần dùng nhiều hơn, **một** kỹ năng cần phát triển, **việc thật** để tập, **ai hỗ trợ**, **bằng chứng** sau 90 ngày. Chỉ một kỹ năng mỗi quý. Kế hoạch có tám kỹ năng là danh sách ước mơ.\n\n## 2. Kèm cặp bằng bốn câu hỏi\n\nMô hình GROW giúp bạn hỏi thay vì bảo:\n\n| Bước | Câu hỏi |\n| :--- | :--- |\n| Mục tiêu | \"Sau buổi này em muốn có được gì?\" |\n| Thực tế | \"Hiện giờ thế nào? Em đã thử gì?\" |\n| Lựa chọn | \"Còn cách nào nữa? Nếu không ngại tốn thì sao?\" |\n| Quyết tâm | \"Em sẽ làm gì, khi nào, chị giúp được gì?\" |\n\n> [!EXAMPLE] Ví dụ 11: Hạnh và lớp cho người mới\n> **Tình huống:** Hạnh được giao kèm người mới nhưng chỉ giảng, còn Đạt thì quên. Linh hỏi theo GROW. Hạnh tự tìm ra: \"Để Đạt gọi thử, chị nghe rồi góp ý\".\n>\n> **Tính:** trước, người mới cần 8 tuần để tự nhận 40 cuộc một ngày; với cách mới là 5 tuần. Ngắn đi 3 tuần, tức 37,5%.\n>\n> **Rút ra:** nếu Linh ra lệnh cách ấy, Hạnh có thể làm cho xong. Tự nghĩ ra, Hạnh bảo vệ nó.\n\nHỏi hợp với người đã có hiểu biết. Với Đạt ngày đầu tiên, hãy chỉ thẳng: hỏi người chưa biết gì \"em nghĩ nên làm sao?\" là bỏ mặc lịch sự.\n\n## 3. Trao quyền cần bốn thứ\n\nTrao quyền không phải một bài phát biểu. Người ta thật sự chủ động khi có đủ **thông tin** (thấy số liệu), **năng lực** (được dạy), **quyền rõ ràng** (được quyết đến mức nào) và **an toàn khi sai**. Linh cho mỗi nhân viên quyền đền tới 200 nghìn đồng mà không cần hỏi.\n\n> [!EXAMPLE] Ví dụ 12: 200 nghìn đồng tự quyết\n> **Dữ liệu:** trước: 60 khiếu nại một tháng, mỗi việc chờ quản lý 25 phút. Sau: 45 việc nhân viên tự giải quyết, trung bình đền 110 nghìn đồng.\n>\n> **Tính:** 45 × 110 = 4.950 nghìn đồng tiền đền. Giảm 45 × 25 = 1.125 phút chờ, gần 19 giờ của khách và của Linh.\n>\n> **Rút ra:** mức đền thực tế thấp hơn giới hạn gần một nửa. Người được tin thường tiêu tiền cẩn thận; vẫn nên xem sổ mỗi tháng.\n\n> [!TIP] Hỏi về nơi họ muốn tới\n> \"Hai năm nữa em muốn làm việc gì, kể cả ở công ty khác?\" Câu hỏi thành thật này giữ người lâu hơn là giấu họ khỏi cơ hội.\n\n> [!WARNING] Lỗi hay gặp\n> Giữ người giỏi cho riêng đội mình. Người quản lý không cho ai đi lên sẽ sớm không còn ai muốn đến.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết lại câu \"Em làm việc thiếu trách nhiệm quá\" theo ba phần: tình huống, hành vi, tác động.\n2. Một việc tốn 90 phút mỗi tuần. Dạy người khác mất 240 phút, sau đó bạn xem lại 10 phút mỗi tuần. Bao lâu hoàn vốn?\n3. Dùng GROW trò chuyện 15 phút với một bạn trong nhóm, rồi hỏi: tôi đã đưa ra bao nhiêu lời khuyên?\n\n> [!NOTE] Đáp án\n> Câu 1, một cách viết: \"Sáng thứ ba (tình huống), em nộp số liệu trễ 3 giờ và không báo (hành vi), nên cả nhóm phải trình bày với bảng trống (tác động). Có chuyện gì vậy em?\". Câu 2: 240 / 80 = 3 tuần. Câu 3: mục tiêu là không quá một lời khuyên, và chỉ sau khi được hỏi.\n\n> Nguồn: GROW và các điều kiện trao quyền là kiến thức chung; số liệu giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 9
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i05_fc",
      "moduleId": "lead_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Bộ kỹ năng của người lãnh đạo (8 thẻ)",
      "summary": "Các công thức nói và làm của Chương 5.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "lead_fc05_1",
            "front": "Bốn dòng nhật ký",
            "back": "Việc gì, tôi làm gì, vì sao, lần sau thử gì."
          },
          {
            "id": "lead_fc05_2",
            "front": "Bốn phần của thông điệp",
            "back": "Chuyện gì, vì sao, tôi phải làm gì, đến khi nào."
          },
          {
            "id": "lead_fc05_3",
            "front": "Quả quyết",
            "back": "Coi trọng nhu cầu của cả hai: sự việc, tác động, yêu cầu, mở lời."
          },
          {
            "id": "lead_fc05_4",
            "front": "Kluger và DeNisi",
            "back": "Hơn một phần ba phản hồi làm giảm kết quả; hãy nói về công việc."
          },
          {
            "id": "lead_fc05_5",
            "front": "Bốn hình thức kỷ luật",
            "back": "Khiển trách; kéo dài thời hạn nâng lương tối đa 6 tháng; cách chức; sa thải."
          },
          {
            "id": "lead_fc05_6",
            "front": "Thời gian hoàn vốn khi ủy quyền",
            "back": "Thời gian dạy chia cho thời gian tiết kiệm mỗi tuần."
          },
          {
            "id": "lead_fc05_7",
            "front": "An toàn tâm lý",
            "back": "Tin rằng hỏi, nhận lỗi, nói ngược sẽ không bị làm bẽ mặt."
          },
          {
            "id": "lead_fc05_8",
            "front": "GROW",
            "back": "Mục tiêu, thực tế, lựa chọn, quyết tâm."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 10
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i05_quiz",
      "moduleId": "lead_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Bộ kỹ năng của người lãnh đạo (8 câu • 13 phút)",
      "summary": "Tám câu về giao tiếp, phản hồi, kỷ luật, ủy quyền và xây đội.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "lead_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào mô tả hành vi, không phán xét tính cách?",
            "options": [
              {
                "id": "a",
                "text": "\"Em là người vô trách nhiệm\""
              },
              {
                "id": "b",
                "text": "\"Em lúc nào cũng muộn\""
              },
              {
                "id": "c",
                "text": "\"Em vào ca muộn 20 phút thứ hai và thứ tư\""
              },
              {
                "id": "d",
                "text": "\"Em không tôn trọng đồng nghiệp\""
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Máy quay ghi được sự việc này. Ba câu kia là nhãn hoặc nói quá, dễ gây tranh cãi.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "lead_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Cần báo cho một nhân viên rằng họ không được lên trưởng ca. Kênh nào hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Gặp riêng, nói lý do, rồi gửi kế hoạch phát triển bằng văn bản"
              },
              {
                "id": "b",
                "text": "Đăng danh sách người được chọn trong nhóm chung"
              },
              {
                "id": "c",
                "text": "Nhắn tin ngắn vào cuối ngày"
              },
              {
                "id": "d",
                "text": "Nhờ đồng nghiệp thân nói giúp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chuyện nhạy cảm cần thấy nét mặt và cho hỏi lại ngay; văn bản theo sau để tra cứu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "lead_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Theo Bộ luật Lao động, việc nào bị cấm?",
            "options": [
              {
                "id": "a",
                "text": "Khiển trách bằng văn bản"
              },
              {
                "id": "b",
                "text": "Trừ 200 nghìn đồng lương vì đi trễ"
              },
              {
                "id": "c",
                "text": "Lập biên bản cuộc họp kỷ luật"
              },
              {
                "id": "d",
                "text": "Kéo dài thời hạn nâng lương 3 tháng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Điều 127 cấm phạt tiền, cắt lương thay cho kỷ luật. Kéo dài nâng lương được phép tới 6 tháng, đúng trình tự.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "lead_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Việc tốn 70 phút mỗi tuần. Dạy người khác mất 300 phút, sau đó xem lại 10 phút mỗi tuần. Nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Không nên giao vì dạy quá lâu"
              },
              {
                "id": "b",
                "text": "Hoàn vốn sau 30 tuần"
              },
              {
                "id": "c",
                "text": "Hoàn vốn ngay tuần đầu"
              },
              {
                "id": "d",
                "text": "Hoàn vốn sau 5 tuần, nên giao nếu việc còn kéo dài hơn thế"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mỗi tuần được lại 70 - 10 = 60 phút; 300 / 60 = 5 tuần.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "lead_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Một đội chấm: bối cảnh 4,0; sứ mệnh 3,9; con người 3,8; quy tắc 2,0; tinh thần 2,2. Theo mô hình tên lửa, nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Tổ chức chuyến đi chơi để nâng tinh thần"
              },
              {
                "id": "b",
                "text": "Viết lại sứ mệnh"
              },
              {
                "id": "c",
                "text": "Tuyển thêm người"
              },
              {
                "id": "d",
                "text": "Thống nhất cách họp, quyết định và giao tiếp"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Quy tắc là phần yếu đầu tiên khi đọc từ dưới móng lên; tinh thần thấp có thể chỉ là hệ quả.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "lead_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao hơn một phần ba phản hồi trong nghiên cứu tổng hợp làm giảm kết quả?",
            "options": [
              {
                "id": "a",
                "text": "Vì phản hồi luôn đến quá muộn"
              },
              {
                "id": "b",
                "text": "Vì nhân viên không thích được khen"
              },
              {
                "id": "c",
                "text": "Vì nó kéo chú ý về con người thay vì công việc"
              },
              {
                "id": "d",
                "text": "Vì phản hồi bằng lời kém hơn văn bản"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đó là giải thích mà hai tác giả đưa ra. Lời khen về tài năng cũng có thể gây tác dụng này.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "lead_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "An toàn tâm lý nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tin rằng hỏi hay nhận lỗi sẽ không bị làm bẽ mặt"
              },
              {
                "id": "b",
                "text": "Không ai bị giao việc khó"
              },
              {
                "id": "c",
                "text": "Mọi người luôn đồng ý với nhau"
              },
              {
                "id": "d",
                "text": "Không ai bị đánh giá"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đội giỏi có cả an toàn lẫn tiêu chuẩn cao. An toàn giúp bất đồng được nói ra.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "lead_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi người có 400 phút làm việc, mỗi việc 8 phút, đang nhận 60 việc một ngày. Cả đội than mệt. Người lãnh đạo nên bắt đầu từ đâu?",
            "options": [
              {
                "id": "a",
                "text": "Mở lớp thiền buổi trưa"
              },
              {
                "id": "b",
                "text": "Giảm hoặc san bớt khoảng 10 việc mỗi người, vì sức tối đa là 50"
              },
              {
                "id": "c",
                "text": "Nói chuyện truyền động lực mỗi sáng"
              },
              {
                "id": "d",
                "text": "Thưởng cho người làm được 60 việc"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "400 / 8 = 50. Khi yêu cầu vượt nguồn lực, sửa khối lượng trước; thưởng chỉ đẩy người ta tới kiệt sức nhanh hơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 11
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i06_features",
      "moduleId": "lead_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Đọc một tình huống trước khi hành động",
      "summary": "Bốn lớp của tình huống: công việc, tổ chức, văn hóa, môi trường; và vì sao ta hay đổ lỗi cho con người.",
      "externalUrl": "https://www.youtube.com/watch?v=GHNhUA6PUG8",
      "contentText": "> Câu hỏi của bài: **người quản lý giỏi ở công ty cũ, sang đây lại thất bại; người đó kém đi hay chỗ này khác?**\n\nHọc xong bài này, bạn phân tích một tình huống theo bốn lớp và tránh lỗi quy hết cho tính cách *(CLO1, CLO2)*.\n\n## 1. Mắt ta thấy người, ít thấy tình huống\n\nKhi người khác mắc lỗi, ta nghĩ tới tính cách; khi mình mắc lỗi, ta nghĩ tới hoàn cảnh. Người lãnh đạo mang thói quen ấy vào phòng họp sẽ thay người mãi mà lỗi vẫn còn. Câu hỏi giúp cân lại: \"Nếu một người giỏi ngồi vào chỗ này, họ có gặp đúng chuyện này không?\"\n\n## 2. Bốn lớp\n\n| Lớp | Nhìn vào | Ví dụ ở Nhà Gọn |\n| :--- | :--- | :--- |\n| Công việc | Rõ hay mơ hồ, đơn giản hay phức tạp, ai phụ thuộc ai, có tự thấy kết quả không | Dọn nhà thấy ngay sạch bẩn; trực khiếu nại thì không |\n| Tổ chức | Cấp bậc, quy định, quyền hạn, cách thưởng | Đội trưởng không được duyệt đền tiền |\n| Văn hóa | Điều ở đây ai cũng cho là đương nhiên | \"Ở đây ai nói nhiều là gây chuyện\" |\n| Môi trường | Thị trường, công nghệ, luật, mùa vụ | Tuần trước Tết đơn tăng gấp đôi |\n\nVăn hóa là lớp khó thấy nhất vì chính ta đang ở trong nó. Muốn thấy, hãy xem ba thứ: **vật nhìn được** (cách ngồi, khẩu hiệu), **điều người ta nói là quan trọng**, và **điều thật sự được thưởng**. Khi thứ hai và thứ ba trái nhau, nhân viên tin thứ ba.\n\n> [!EXAMPLE] Ví dụ 1: Vì sao hai đội sửa chữa khác nhau?\n> **Dữ liệu:** REPAIR1 có điểm lãnh đạo 3,67, hiệu suất 74,2. REPAIR2 có 2,98 và 67,5. Phong định đổi trưởng đội REPAIR2.\n>\n> **Phân tích:** Linh hỏi thêm: REPAIR2 phụ trách khu ngoại thành, mỗi ca đi trung bình 58 km, còn REPAIR1 đi 22 km. Chênh 36 km, với tốc độ 24 km một giờ là 1,5 giờ mỗi ca nằm trên đường.\n>\n> **Rút ra:** đổi người mà giữ nguyên bản đồ thì người mới cũng mệt như người cũ. Chia lại khu vực trước, rồi mới đánh giá trưởng đội.\n\n> [!TIP] Bảng hai cột\n> Trước khi nhận xét một người, chia giấy làm hai: \"thuộc về người này\" và \"thuộc về tình huống\". Mỗi cột ít nhất ba dòng. Nếu cột phải trống, bạn chưa tìm đủ.\n\n> [!EXAMPLE] Ví dụ 2: Lời nói và phần thưởng\n> **Tình huống:** tường công ty ghi \"Khách hàng là trên hết\". Bảng thưởng lại tính theo số cuộc gọi. Khải nghe máy nhanh nhất, được thưởng ba tháng liền, và cũng có nhiều khách gọi lại nhất.\n>\n> **Rút ra:** Khải làm đúng điều tình huống dạy. Muốn đổi hành vi, đổi thước đo: tính số việc giải quyết xong ngay lần gọi đầu.\n\n> [!WARNING] Lỗi hay gặp\n> Đi tới cực kia và cho rằng mọi thứ tại hoàn cảnh. Bốn lớp tình huống giải thích hành vi; chúng không xóa trách nhiệm của người làm.\n\n> Nguồn: điểm của hai đội tính từ tệp mô phỏng team_survey.csv; quãng đường là số giả định thêm.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i06_contingency",
      "moduleId": "lead_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Fiedler và con đường tới mục tiêu",
      "summary": "Phong cách khó đổi thì đổi tình huống; hoặc đổi cách làm để dọn đường cho nhân viên.",
      "externalUrl": "https://www.youtube.com/watch?v=aGI5VYJ0cHg",
      "contentText": "> Câu hỏi của bài: **nên huấn luyện lại người lãnh đạo hay đặt họ vào đúng chỗ?**\n\nHọc xong bài này, bạn đánh giá mức thuận lợi của tình huống theo Fiedler và chọn hành vi theo lý thuyết con đường tới mục tiêu *(CLO2)*.\n\n## 1. Fiedler: ghép người với tình huống\n\nFiedler cho rằng phong cách khá bền: có người thiên về **công việc**, có người thiên về **quan hệ**. Mức thuận lợi của tình huống nằm ở ba điều, xếp theo sức nặng: **quan hệ** với nhân viên tốt hay xấu, **công việc** rõ hay mơ hồ, **quyền của vị trí** mạnh hay yếu.\n\n| Tình huống | Dấu hiệu | Người hợp hơn |\n| :--- | :--- | :--- |\n| Rất thuận lợi | Được tin, việc rõ, quyền đủ | Thiên về công việc |\n| Trung bình | Có cái tốt, có cái chưa | Thiên về quan hệ |\n| Rất khó | Bị nghi ngờ, việc rối, quyền yếu | Thiên về công việc |\n\nVì sao lúc rất khó lại cần người thiên về công việc? Nhà đang cháy thì phải có người hô lối ra. Khi thuận lợi, mọi người đã vui, chỉ cần ai đó giữ hướng. Ở giữa, sự khéo léo về quan hệ mới mở được khóa.\n\nCác nghiên cứu ủng hộ Fiedler một phần, và cách đo phong cách của ông bị tranh cãi nhiều. Giá trị còn lại là một ý táo bạo: khi người lãnh đạo không hợp, có thể **sửa tình huống**, như làm rõ công việc hoặc trao thêm quyền, thay vì chỉ sửa người.\n\n## 2. Con đường tới mục tiêu\n\nRobert House nhìn ngược lại: người lãnh đạo **đổi được** hành vi. Nhiệm vụ của họ là dọn đường để nhân viên thấy \"cố thì làm được, làm được thì có thứ đáng nhận\", tức ba câu hỏi kỳ vọng ở Bài 4.2. Có bốn kiểu hành vi:\n\n| Hành vi | Khi nhân viên | Ví dụ |\n| :--- | :--- | :--- |\n| Chỉ dẫn | Mới, việc mơ hồ | Đạt: đưa danh sách kiểm từng bước |\n| Hỗ trợ | Làm việc nhàm chán, căng thẳng | Ca đêm: đổi chỗ, mua cháo, hỏi thăm |\n| Tham gia | Giỏi, muốn có tiếng nói | Thư: cùng viết kịch bản khiếu nại |\n| Hướng thành tích | Tự tin, thích thử thách | Khải: nhận chỉ tiêu giải quyết ngay lần đầu |\n\n> [!EXAMPLE] Ví dụ 3: Vật cản nằm ở đâu?\n> **Dữ liệu:** 40 khiếu nại quá hạn trong tháng. Linh phân loại: 22 vì chờ BACK trả lời, 10 vì nhân viên không biết quy trình, 8 vì nhân viên quên.\n>\n> **Tính:** 22 / 40 = 55%, 10 / 40 = 25%, 8 / 40 = 20%.\n>\n> **Rút ra:** hơn nửa vật cản nằm ngoài tầm tay nhân viên. Dọn đường nghĩa là Linh gặp trưởng đội BACK, thống nhất trả lời trong 4 giờ. Một bài nói về \"tinh thần trách nhiệm\" chỉ chạm tới 20%.\n\n> [!TIP] Câu hỏi dọn đường\n> Mỗi thứ hai hỏi cả đội: \"Tuần này có điều gì cản mọi người mà chỉ chị mới gỡ được?\" Rồi gỡ một điều trước thứ sáu.\n\n> [!WARNING] Lỗi hay gặp\n> Chỉ dẫn tỉ mỉ cho người đã giỏi. Với Hạnh, danh sách kiểm từng bước là lời nhắn \"chị không tin em\".\n\n> Nguồn: mô hình của Fiedler và lý thuyết của House là kiến thức chung trong giáo trình lãnh đạo; số liệu giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i06_situational",
      "moduleId": "lead_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Chọn phong cách theo người, chọn cách quyết theo việc",
      "summary": "Hersey và Blanchard, bằng chứng ủng hộ và phản đối, bảng quyết định rút gọn của Vroom.",
      "externalUrl": "https://www.youtube.com/watch?v=kSxW142L8as",
      "contentText": "> Câu hỏi của bài: **đối xử với mọi người như nhau có phải lúc nào cũng công bằng?**\n\nHọc xong bài này, bạn chọn một trong bốn phong cách theo năng lực và sự sẵn sàng của nhân viên, chọn mức tham gia khi ra quyết định, và biết giới hạn của mô hình *(CLO2, CLO5)*.\n\n## 1. Bốn phong cách, bốn mức sẵn sàng\n\n| Nhân viên với việc này | Phong cách | Người lãnh đạo |\n| :--- | :--- | :--- |\n| Chưa biết làm, chưa tự tin | S1 Chỉ đạo | Chỉ rõ cách làm, xem sát |\n| Chưa biết làm, rất muốn làm | S2 Thuyết phục | Vừa chỉ vừa giải thích, khích lệ |\n| Làm được, còn do dự | S3 Tham gia | Hỏi ý, cùng quyết, tiếp thêm tự tin |\n| Làm được, tự tin | S4 Ủy quyền | Giao kết quả, để tự lo |\n\nMức sẵn sàng gắn với **từng việc**, không gắn với con người. Hạnh ở S4 khi xoa dịu khách, nhưng ở S1 khi dùng phần mềm mới. Khải ngược lại.\n\n## 2. Bằng chứng nói gì?\n\nĐây là mô hình được dạy rộng rãi, nhưng bằng chứng **lẫn lộn**. Nghiên cứu năm 2009 với 357 nhân viên và 80 người giám sát ngân hàng ở Na Uy thấy mô hình giải thích thêm rất ít. Một công trình sau đó của cùng hướng nghiên cứu thấy nó có tác dụng hơn khi người lãnh đạo và nhân viên **đánh giá giống nhau** về mức sẵn sàng.\n\nBài học dùng được ngay: đừng đoán. Hãy hỏi \"Với việc này, em thấy mình đang ở đâu, và cần chị ở mức nào?\". Hai bên thống nhất rồi mới chọn phong cách.\n\n> [!EXAMPLE] Ví dụ 4: Linh và Đạt chấm lệch nhau\n> **Dữ liệu:** năm việc, thang 1 đến 4. Linh chấm Đạt: 2, 3, 1, 2, 2. Đạt tự chấm: 2, 4, 3, 2, 3.\n>\n> **Tính:** trùng nhau 2 trong 5 việc, tức 40%. Lệch lớn nhất là việc thứ ba, xử lý khách đòi hoàn tiền: 1 và 3.\n>\n> **Rút ra:** hai người nghe lại một cuộc gọi thật. Đạt nhận ra mình bỏ sót bước xác minh; Linh nhận ra Đạt giữ bình tĩnh tốt hơn mình tưởng. Cả hai cùng chấm lại 2, và chọn S2.\n\n## 3. Vroom: ai tham gia quyết định?\n\nMô hình của Vroom và Yetton chọn mức tham gia theo **việc**. Bản rút gọn, hỏi lần lượt:\n\n| Hỏi | Không | Có |\n| :--- | :--- | :--- |\n| 1. Chất lượng quyết định có quan trọng không? | Tự quyết hoặc giao một người chọn | Hỏi tiếp câu 2 |\n| 2. Tôi đã đủ thông tin chưa? | Hỏi người biết, rồi sang câu 3 | Hỏi tiếp câu 3 |\n| 3. Cả đội có phải chấp nhận thì việc mới chạy không? | Tự quyết sau khi đã hỏi | Hỏi tiếp câu 4 |\n| 4. Mọi người có chung mục tiêu và đủ thời gian không? | Tham vấn mọi người, rồi tự quyết | Cả đội cùng quyết |\n\n> [!EXAMPLE] Ví dụ 5: Ba quyết định trong một ngày\n> **Màu ghế phòng họp:** chất lượng không quan trọng. Giao Đạt chọn.\n>\n> **Lịch trực Tết:** quan trọng, cần mọi người chấp nhận, nhưng ai cũng muốn nghỉ mùng Một nên mục tiêu không chung. Tham vấn từng người, rồi Linh quyết và giải thích.\n>\n> **Cách giảm khách gọi lại:** quan trọng, đội có thông tin, cùng mục tiêu, có hai tuần. Cả đội cùng quyết.\n\n> [!TIP] Đổi phong cách thì nói trước\n> \"Từ tuần này chị sẽ thôi duyệt từng tin của em, vì ba tuần rồi không sai cái nào.\" Không nói, người được tin tưởng có thể tưởng mình bị bỏ quên.\n\n> [!WARNING] Lỗi hay gặp\n> Dán nhãn \"nhân viên S1\" lên một người. Nhãn dính rất lâu, còn năng lực thì đổi mỗi tháng.\n\n> Nguồn: tóm tắt của Thompson và Vecchio (2009), Thompson và Glasø (2015, 2018), đọc qua cơ sở dữ liệu nghiên cứu; bảng bốn câu là bản rút gọn để học, không phải mô hình đầy đủ của Vroom và Yetton.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i06_hybrid",
      "moduleId": "lead_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Lãnh đạo đội từ xa và đội có AI",
      "summary": "Thử nghiệm với 1.612 nhân viên về làm việc ở nhà hai ngày, năm thỏa thuận cho đội kết hợp và vai trò của quản lý khi có AI.",
      "externalUrl": "https://www.youtube.com/watch?v=XUP4nEou4E8",
      "contentText": "> Câu hỏi của bài: **không nhìn thấy nhân viên thì làm sao biết họ làm việc?**\n\nHọc xong bài này, bạn dùng bằng chứng để bàn về làm việc kết hợp, lập thỏa thuận cho đội từ xa và dẫn dắt việc dùng AI có trách nhiệm *(CLO2, CLO3, CLO4)*.\n\n## 1. Một thử nghiệm rất gọn gàng\n\nNăm 2021 đến 2022, công ty du lịch Trip.com chia ngẫu nhiên **1.612 nhân viên** thành hai nhóm trong sáu tháng: một nhóm làm ở nhà thứ tư và thứ sáu, nhóm kia tới văn phòng cả tuần. Kết quả đăng trên Nature năm 2024:\n\n- Tỷ lệ nghỉ việc giảm từ 7,20% xuống 4,80%, tức **một phần ba**. Ở nữ giảm từ 9,2% xuống 4,2%.\n- Đánh giá hiệu suất và thăng chức: **không** thấy khác biệt.\n- Trước thử nghiệm, quản lý đoán năng suất giảm 2,6%; sau đó họ đoán tăng 1,0%.\n\nĐọc cẩn thận: đây là hai ngày mỗi tuần, với nhân viên có trình độ đại học, ở một công ty. Kết quả không nói gì về làm từ xa hoàn toàn, và thợ sửa ống nước thì không thể làm ở nhà mình.\n\n> [!EXAMPLE] Ví dụ 6: Thử nghiệm nhỏ ở CS2\n> **Dữ liệu:** Linh đề xuất cho 12 người luân phiên trực ở nhà 2 ngày mỗi tuần trong 8 tuần. Nếu tỷ lệ nghỉ việc giảm một phần ba như ở Trip.com, từ 5 người một năm còn khoảng 3,3 người.\n>\n> **Tính:** 5 × 2 / 3 = 3,33; bớt 1,67 người × 24 = 40 triệu đồng một năm.\n>\n> **Rút ra:** đó là phỏng đoán mượn từ nơi khác, nên phải thử. Đo trước và sau: tỷ lệ giải quyết ngay lần đầu, điểm hài lòng, số giờ hỗ trợ nhau. Đội 12 người quá nhỏ để kết luận chắc về nghỉ việc.\n\n## 2. Năm thỏa thuận cho đội không ngồi cùng nhau\n\n1. **Đo kết quả**, không đo đèn xanh trên ứng dụng.\n2. **Giờ chung:** 10 đến 15 giờ ai cũng liên lạc được; ngoài giờ đó thì không đòi trả lời ngay.\n3. **Viết ra:** quyết định nào cũng có một chỗ để tra.\n4. **Ngày gặp mặt** dành cho việc cần gặp: dạy nhau, tranh luận, ăn trưa.\n5. **Công bằng về cơ hội:** người ở xa không bị quên khi chia việc hay và xét thăng chức.\n\n## 3. Khi đội có thêm AI\n\nKhảo sát của Gallup tại Mỹ (công bố tháng 8 năm 2026) cho thấy 53% người lao động dùng AI trong công việc ít nhất vài lần một năm, 16% dùng hằng ngày, và chỉ 26% nói tổ chức có kế hoạch rõ. Những người được quản lý ủng hộ mạnh dùng AI thường xuyên nhiều gấp 1,7 lần. Công cụ giống nhau; khác biệt nằm ở người quản lý.\n\nBa quy tắc của Linh: (1) AI soạn nháp, người **chịu trách nhiệm** bấm gửi; (2) **không** đưa tên, số điện thoại, địa chỉ khách vào công cụ chưa được công ty cho phép; (3) không dùng AI để **chấm điểm hay kỷ luật** con người mà thiếu người xem lại và quyền giải thích của nhân viên.\n\n> [!TIP] Buổi \"chia sẻ một mẹo\" 10 phút\n> Mỗi tuần một người trình bày một việc AI giúp được và một lần AI sai. Phần \"sai\" quan trọng ngang phần \"được\".\n\n> [!WARNING] Lỗi hay gặp\n> Cài phần mềm chụp màn hình để \"quản lý từ xa\". Bạn sẽ đo được chuột có di chuyển hay không, và mất lòng tin của người giỏi. Theo dõi nhân viên còn chạm tới quy định về dữ liệu cá nhân.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chọn một lỗi gần đây của nhóm bạn, lập bảng hai cột: thuộc về người, thuộc về tình huống.\n2. 60 việc trễ: 33 vì chờ đội khác, 18 vì chưa biết làm, 9 vì quên. Tính tỷ lệ và nói Linh nên dọn đường ở đâu trước.\n3. Dùng bảng bốn câu để chọn cách quyết định \"nhóm sẽ thuyết trình đề tài nào\".\n\n> [!NOTE] Đáp án\n> Câu 1: nếu cột tình huống có dưới ba dòng, hãy hỏi thêm người trong cuộc. Câu 2: 55%, 30%, 15%; trước tiên là thỏa thuận thời hạn với đội kia, sau đó dạy quy trình. Câu 3: quan trọng, cần mọi người chấp nhận, cùng mục tiêu điểm tốt, có thời gian, nên cả nhóm cùng quyết.\n\n> Nguồn: [Bloom, Han, Liang (2024), Nature](https://pmc.ncbi.nlm.nih.gov/articles/PMC11208135/); [Gallup, AI trong công việc](https://www.gallup.com/699797/indicator-artificial-intelligence.aspx); số của CS2 là giả định. Đề cương không có bài về làm việc từ xa và AI, nên bài này được thêm vào.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i06_fc",
      "moduleId": "lead_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Lãnh đạo theo tình huống (8 thẻ)",
      "summary": "Các mô hình tình huống của Chương 6.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "lead_fc06_1",
            "front": "Bốn lớp của tình huống",
            "back": "Công việc, tổ chức, văn hóa, môi trường."
          },
          {
            "id": "lead_fc06_2",
            "front": "Thấy văn hóa thật ở đâu?",
            "back": "Ở điều thật sự được thưởng, không phải điều được viết trên tường."
          },
          {
            "id": "lead_fc06_3",
            "front": "Ba yếu tố của Fiedler",
            "back": "Quan hệ với nhân viên, độ rõ của công việc, quyền của vị trí."
          },
          {
            "id": "lead_fc06_4",
            "front": "Con đường tới mục tiêu",
            "back": "Người lãnh đạo đổi hành vi để dọn vật cản và làm rõ phần thưởng."
          },
          {
            "id": "lead_fc06_5",
            "front": "S1 đến S4",
            "back": "Chỉ đạo, thuyết phục, tham gia, ủy quyền, theo từng việc."
          },
          {
            "id": "lead_fc06_6",
            "front": "Bằng chứng về Hersey và Blanchard",
            "back": "Lẫn lộn; khá hơn khi hai bên cùng đánh giá giống nhau."
          },
          {
            "id": "lead_fc06_7",
            "front": "Câu hỏi đầu tiên trong bảng Vroom",
            "back": "Chất lượng của quyết định có quan trọng không?"
          },
          {
            "id": "lead_fc06_8",
            "front": "Thử nghiệm Trip.com",
            "back": "Hai ngày ở nhà: nghỉ việc giảm một phần ba, hiệu suất không đổi."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i06_quiz",
      "moduleId": "lead_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Lãnh đạo theo tình huống (8 câu • 13 phút)",
      "summary": "Tám câu về đọc tình huống, các mô hình và đội kết hợp.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "lead_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Khi người khác mắc lỗi, ta thường quy cho điều gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Quy định của công ty"
              },
              {
                "id": "b",
                "text": "Thời tiết và mùa vụ"
              },
              {
                "id": "c",
                "text": "Tính cách của họ"
              },
              {
                "id": "d",
                "text": "Lỗi của chính mình"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vì vậy cần bảng hai cột để buộc mình nhìn phần của tình huống.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "lead_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Công ty nói \"làm việc nhóm là trên hết\" nhưng chỉ thưởng người có doanh số cá nhân cao nhất. Nhân viên sẽ tin điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Doanh số cá nhân mới quan trọng"
              },
              {
                "id": "b",
                "text": "Làm việc nhóm là trên hết"
              },
              {
                "id": "c",
                "text": "Cả hai quan trọng như nhau"
              },
              {
                "id": "d",
                "text": "Không điều nào quan trọng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi lời nói trái với phần thưởng, người ta tin phần thưởng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "lead_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Người lãnh đạo mới bị đội nghi ngờ, công việc rối, quyền yếu. Theo Fiedler, phong cách nào hợp hơn?",
            "options": [
              {
                "id": "a",
                "text": "Thiên về quan hệ"
              },
              {
                "id": "b",
                "text": "Thiên về công việc"
              },
              {
                "id": "c",
                "text": "Để đội tự lo"
              },
              {
                "id": "d",
                "text": "Không phong cách nào có tác dụng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ở hai đầu, rất thuận lợi và rất khó, người thiên về công việc hợp hơn; ở giữa là người thiên về quan hệ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "lead_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên giỏi, tự tin về việc A nhưng lần đầu làm việc B. Người lãnh đạo nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Ủy quyền cả hai vì đây là người giỏi"
              },
              {
                "id": "b",
                "text": "Chỉ đạo sát cả hai cho công bằng"
              },
              {
                "id": "c",
                "text": "Đổi người này sang việc khác"
              },
              {
                "id": "d",
                "text": "Ủy quyền việc A, chỉ dẫn cụ thể việc B"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mức sẵn sàng gắn với từng việc, không gắn với con người.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "lead_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "80 đơn trễ: 48 vì hệ thống treo, 20 vì thiếu người, 12 vì nhân viên lơ là. Theo lý thuyết con đường tới mục tiêu, việc nào nên làm trước?",
            "options": [
              {
                "id": "a",
                "text": "Họp nhắc nhở ý thức trách nhiệm"
              },
              {
                "id": "b",
                "text": "Thưởng cho người không có đơn trễ"
              },
              {
                "id": "c",
                "text": "Giảm mục tiêu cho dễ đạt"
              },
              {
                "id": "d",
                "text": "Làm việc với bộ phận kỹ thuật để hệ thống hết treo"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "48 / 80 = 60% vật cản nằm ngoài tầm tay nhân viên, và chỉ người lãnh đạo mới gỡ được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "lead_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Kết luận nào đúng với bằng chứng về mô hình Hersey và Blanchard?",
            "options": [
              {
                "id": "a",
                "text": "Đã được chứng minh hoàn toàn"
              },
              {
                "id": "b",
                "text": "Đã bị bác bỏ, không nên dùng"
              },
              {
                "id": "c",
                "text": "Lẫn lộn, tốt hơn khi lãnh đạo và nhân viên đánh giá giống nhau"
              },
              {
                "id": "d",
                "text": "Chưa ai nghiên cứu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mô hình hữu ích để gợi cuộc trò chuyện. Hãy hỏi nhân viên thay vì tự đoán mức sẵn sàng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "lead_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Từ thử nghiệm Trip.com, phát biểu nào vượt quá bằng chứng?",
            "options": [
              {
                "id": "a",
                "text": "Làm từ xa cả tuần giúp mọi nghề tăng năng suất"
              },
              {
                "id": "b",
                "text": "Hai ngày ở nhà mỗi tuần đi cùng tỷ lệ nghỉ việc thấp hơn"
              },
              {
                "id": "c",
                "text": "Đánh giá hiệu suất không khác nhau rõ rệt"
              },
              {
                "id": "d",
                "text": "Nữ nhân viên giảm nghỉ việc nhiều hơn mức chung"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thử nghiệm chỉ xét hai ngày mỗi tuần, ở một công ty, với một loại công việc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "lead_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Điều nào nên đo khi quản lý đội làm từ xa?",
            "options": [
              {
                "id": "a",
                "text": "Số phút đèn xanh trên ứng dụng"
              },
              {
                "id": "b",
                "text": "Kết quả công việc đã thỏa thuận"
              },
              {
                "id": "c",
                "text": "Số lần di chuyển chuột"
              },
              {
                "id": "d",
                "text": "Tốc độ trả lời tin nhắn ban đêm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ba thứ kia đo sự có mặt và làm mất lòng tin.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i06_leadertalk",
      "moduleId": "lead_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Phân tích cách lãnh đạo của một người thật",
      "summary": "Chuẩn bị tuần 7 và 8, thuyết trình 15 phút ở tuần 9: tình huống, hành vi, kết quả, điều chưa ổn và bài học dùng được.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Khi chuẩn bị, nhóm được dùng AI để kiểm tra chính tả và gợi ý bố cục, nhưng mọi con số và trích dẫn phải do nhóm tự tra lại. Trang chiếu cuối ghi rõ AI đã giúp việc gì.\n\n## Yêu cầu\n\nThuyết trình nhóm 15 phút ở tuần 9, thêm 10 phút hỏi đáp: **phân tích cách lãnh đạo của một người thật** đã được báo chí, sách hoặc báo cáo công khai ghi lại *(CLO1, CLO2, CLO3)*. Chọn người trong kinh doanh, thể thao, giáo dục hoặc cộng đồng; ít nhất một nguồn độc lập với người đó.\n\n1. **Tình huống (3 phút):** bốn lớp của Bài 6.1, và một thời điểm khó cụ thể.\n2. **Hành vi (5 phút):** người ấy đã làm gì. Dùng tối đa hai mô hình trong khóa để giải thích.\n3. **Kết quả (3 phút):** đo bằng gì, so với lúc nào, có thể do nguyên nhân khác không.\n4. **Điều chưa ổn (2 phút):** một điểm yếu hoặc một câu hỏi đạo đức, có nguồn.\n5. **Bài học dùng được (2 phút):** một điều Linh ở Nhà Gọn nên thử và một điều không nên bắt chước, kèm lý do.\n\nMọi thành viên đều nói. Khi nghe nhóm khác, mỗi nhóm chuẩn bị một câu hỏi về bằng chứng.\n\n> [!TIP] Mở bằng khoảnh khắc khó\n> Bỏ phần tiểu sử. Bắt đầu ngay tại lúc người ấy phải chọn, để cả lớp cùng đoán họ sẽ làm gì.\n\n> [!WARNING] Bài ca ngợi\n> Chỉ dùng trang web của chính người đó, bạn sẽ có một quảng cáo. Người thành công kể lại thường quên may mắn và những ai đã giúp.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trình bày (CLO3)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Ít chữ, hình ảnh có nguồn, tiêu đề nói kết luận."
          },
          {
            "criterion": "Nội dung (CLO1, CLO2)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Phân tích đủ ba góc của tam giác lãnh đạo, dùng đúng mô hình, có bằng chứng và nói rõ nguyên nhân khác có thể có."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật (CLO3)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Âm thanh, video ngắn hoặc hình minh họa chạy trơn tru, có bản dự phòng."
          },
          {
            "criterion": "Kỹ năng trình bày và trả lời (CLO3)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Mở bằng khoảnh khắc khó, nhìn người nghe, mọi thành viên đều nói và trả lời bằng bằng chứng."
          },
          {
            "criterion": "Thời gian (CLO4)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đúng 15 phút, chênh lệch không quá 1 phút."
          }
        ]
      },
      "estimatedMinutes": 360,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i07_management",
      "moduleId": "lead_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Lãnh đạo và quản trị: hai chân của một người",
      "summary": "Quản trị lo trật tự, lãnh đạo lo thay đổi; vì sao cần cả hai và khi nào nghiêng về bên nào.",
      "externalUrl": "https://www.youtube.com/watch?v=Dz8AiOQEQmk",
      "contentText": "> Câu hỏi của bài: **đội chạy đúng quy trình mà vẫn tụt dần, còn thiếu gì?**\n\nHọc xong bài này, bạn phân biệt việc quản trị với việc lãnh đạo và xác định đội mình đang thiếu phần nào *(CLO1, CLO5)*.\n\n## 1. Hai loại việc\n\n| Quản trị | Lãnh đạo |\n| :--- | :--- |\n| Lập kế hoạch, ngân sách | Vạch hướng đi |\n| Tổ chức, bố trí người | Làm mọi người cùng hiểu và cùng muốn |\n| Kiểm soát, giải quyết sự cố | Khơi động lực, tiếp sức |\n| Kết quả: ổn định, đúng hẹn | Kết quả: thay đổi có ích |\n\nBảng này theo cách phân biệt nổi tiếng của John Kotter. Nó phân biệt **việc**, không phân biệt **người**. Buổi sáng Linh xếp ca trực là quản trị; buổi chiều giải thích vì sao cả đội phải đổi cách nhận khiếu nại là lãnh đạo.\n\nCâu \"nhà quản lý thì tầm thường, nhà lãnh đạo mới cao cả\" nghe hay nhưng có hại. Tầm nhìn mà không có lịch trực thì khách không được phục vụ. Lịch trực hoàn hảo mà không ai hiểu vì sao thì đội không đổi kịp thị trường.\n\n## 2. Bốn ô để tự kiểm\n\n| | Quản trị yếu | Quản trị mạnh |\n| :--- | :--- | :--- |\n| **Lãnh đạo mạnh** | Hứng khởi rồi hỗn loạn | Vừa chạy đều vừa đổi được |\n| **Lãnh đạo yếu** | Trôi dạt | Trật tự nhưng ì |\n\n> [!EXAMPLE] Ví dụ 1: Một tuần của Linh, nhìn bằng hai màu\n> **Dữ liệu:** tuần 40 giờ: 14 giờ xử lý sự cố, 9 giờ xếp ca và báo cáo, 7 giờ họp, 4 giờ trò chuyện riêng, 6 giờ thử cách làm mới với đội.\n>\n> **Tính:** việc hướng về con người và thay đổi: 4 + 6 = 10 giờ, 25%. Ba tháng trước, con số này gần bằng 6% (30 trong 480 phút mỗi ngày).\n>\n> **Rút ra:** không có tỷ lệ đúng cho mọi nơi. Nhưng nếu con số ấy bằng 0 nhiều tuần liền, đội chỉ đang được duy trì.\n\n> [!EXAMPLE] Ví dụ 2: Cùng một việc, hai lớp\n> **Tình huống:** công ty chuyển sang phần mềm mới. Lớp quản trị: lịch đào tạo, tài khoản, ngày tắt hệ thống cũ. Lớp lãnh đạo: vì sao phải đổi, điều gì sẽ khó, Hạnh được gì, ai có quyền nói \"chưa sẵn sàng\".\n>\n> **Rút ra:** thiếu lớp một, ngày đầu không ai đăng nhập được. Thiếu lớp hai, ai cũng đăng nhập được mà vẫn ghi sổ tay.\n\n> [!TIP] Hỏi thêm một câu sau mỗi việc quản trị\n> Xếp ca xong, hỏi: \"Tháng sau có cách nào khỏi phải xếp kiểu này?\" Câu đó biến việc duy trì thành hạt giống thay đổi.\n\n> [!WARNING] Lỗi hay gặp\n> Chờ có chức mới lãnh đạo. Chương 1 đã nói: Đạt, người mới nhất, vẫn có thể là người đầu tiên chỉ ra một cách làm tốt hơn.\n\n> Nguồn: phân biệt lãnh đạo và quản trị theo John Kotter là kiến thức chung; số giờ là giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i07_rational",
      "moduleId": "lead_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Thay đổi theo lối hợp lý",
      "summary": "Bất mãn, tầm nhìn, bước đầu và sức ì; bốn nỗi mất mát phía sau sự phản đối; con số 70% không có gốc.",
      "externalUrl": "https://www.youtube.com/watch?v=FYXo1YwFv-0",
      "contentText": "> Câu hỏi của bài: **ai cũng nói cần thay đổi, vậy sao không có gì thay đổi?**\n\nHọc xong bài này, bạn dùng công thức thay đổi để tìm phần còn thiếu và đọc sự phản đối như một nguồn thông tin *(CLO2, CLO5)*.\n\n## 1. Một công thức để chẩn đoán\n\nThay đổi xảy ra khi:\n\n$$D \\times V \\times F > R$$\n\n- **D**: mức **không hài lòng** với hiện tại.\n- **V**: hình dung rõ về tương lai, tức **tầm nhìn**.\n- **F**: **những bước đầu** cụ thể.\n- **R**: **sức cản**, gồm công sức, nỗi sợ và thói quen.\n\nVì là phép nhân, thiếu một phần thì không có thay đổi. Chỉ có bất mãn: than thở. Chỉ có tầm nhìn: khẩu hiệu. Chỉ có bước đầu: làm cho có. Con số dưới đây là để suy nghĩ cho có trật tự, không phải phép đo khoa học.\n\n> [!EXAMPLE] Ví dụ 3: Phần mềm mới, chấm ba lần\n> **Dữ liệu:** thang 0 đến 5; sức cản ước lượng 30. Tháng 10: D = 4, V = 2, F = 1. Tháng 11: D = 4, V = 3, F = 2. Tháng 12: D = 4, V = 3, F = 4.\n>\n> **Tính:** 4 × 2 × 1 = 8; 4 × 3 × 2 = 24; 4 × 3 × 4 = 48. Chỉ tháng 12 vượt 30.\n>\n> **Rút ra:** ai cũng ngán việc lục sổ 70 phút mỗi ngày từ lâu. Điều làm nên khác biệt là bước đầu: Đạt ngồi cạnh từng người 15 phút và chép hộ 20 khách hay gọi nhất.\n\n## 2. Phản đối là sợ mất\n\nNgười ta ít khi chống lại bản thân sự thay đổi; họ chống lại điều sẽ mất. Có bốn thứ hay mất:\n\n| Mất | Nghe như | Đáp lại bằng |\n| :--- | :--- | :--- |\n| Quyền lực | \"Trước giờ ai cũng hỏi tôi\" | Vai trò mới có giá trị thật |\n| Năng lực | \"Tôi già rồi, học không vô\" | Dạy riêng, cho phép vụng về |\n| Quan hệ | \"Đổi ca thì tôi ngồi với ai?\" | Giữ nhóm nhỏ khi có thể |\n| Phần thưởng | \"Vậy thưởng tính sao?\" | Nói rõ con số, bảo đảm giai đoạn chuyển tiếp |\n\n> [!EXAMPLE] Ví dụ 4: Nghe Hạnh cho đúng\n> **Tình huống:** Hạnh nói: \"Phần mềm hay lỗi, chị ghi sổ cho chắc\". Linh định cãi rằng lỗi chỉ 1%. Rồi hỏi: \"Bỏ cuốn sổ thì chị mất gì?\". Hạnh im lặng rồi cười: \"Mất cái việc ai cũng phải chạy lại hỏi chị\".\n>\n> **Rút ra:** lý do nói ra là kỹ thuật, lý do thật là vị trí. Linh mời Hạnh viết phần \"mẹo xử lý khách\" trong hệ thống mới, có tên Hạnh.\n\n## 3. Cẩn thận với con số 70%\n\nBạn sẽ gặp câu \"70% dự án thay đổi thất bại\" trong rất nhiều bài thuyết trình. Năm 2011, Mark Hughes lần theo năm nguồn hay được dẫn và kết luận **không có bằng chứng thực nghiệm hợp lệ và đáng tin** nào cho con số đó. Là người lãnh đạo, bạn mất uy tín khi dùng con số không gốc; là sinh viên, bạn mất điểm.\n\n> [!TIP] Bước đầu phải nhỏ tới mức buồn cười\n> \"Tuần này mỗi người nhập đúng một khách vào hệ thống mới.\" Bước nhỏ tạo bằng chứng rằng làm được, và bằng chứng hạ sức cản.\n\n> [!WARNING] Lỗi hay gặp\n> Gọi mọi ý kiến trái là \"chống đối\". Người phản đối đôi khi thấy đúng lỗ hổng của kế hoạch. Hãy hỏi trước khi thuyết phục.\n\n> Nguồn: [Hughes (2011)](https://research.brighton.ac.uk/en/publications/do-70-per-cent-of-all-organizational-change-initiatives-really-fa/), Journal of Change Management; công thức thay đổi và cách chia nỗi mất là kiến thức chung; điểm số giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i07_charisma",
      "moduleId": "lead_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Sức hút và mặt trái của nó",
      "summary": "Bốn điều tạo nên sức hút, cách kể một tầm nhìn, và bốn dấu hiệu nên cảnh giác.",
      "externalUrl": "https://www.youtube.com/watch?v=kI5va5ptQgM",
      "contentText": "> Câu hỏi của bài: **sức hút là trời cho hay luyện được, và nó có luôn tốt không?**\n\nHọc xong bài này, bạn giải thích các thành phần của lãnh đạo có sức hút, kể một tầm nhìn ngắn và nhận ra rủi ro đạo đức *(CLO2, CLO3)*.\n\n## 1. Sức hút nằm ở ba phía\n\nMax Weber dùng từ này cho quyền uy đến từ niềm tin vào phẩm chất khác thường của một người. Theo tam giác của Bài 1.2, nó cần cả ba góc:\n\n- **Người lãnh đạo:** tầm nhìn, cách nói, sự tự tin và gương mẫu, quan tâm riêng từng người.\n- **Người theo:** đồng cảm với người lãnh đạo, thấy mình mạnh lên, sẵn lòng làm hơn mức được giao.\n- **Tình huống:** khủng hoảng hoặc việc cần nhiều người dựa vào nhau.\n\nVì vậy sức hút không phải tài sản mang theo người. Cùng một người, cùng một bài nói, ở nơi khác có thể chỉ được vỗ tay lịch sự.\n\n## 2. Kể một tầm nhìn trong 60 giây\n\nLinh nói nhỏ, không hoa mỹ. Bốn phần sau vẫn dùng được cho người hướng nội:\n\n1. **Một người thật:** \"Bà Tám, 71 tuổi, gọi mình ba lần vì ống nước vỡ.\"\n2. **Điều không chấp nhận được:** \"Lần nào bà cũng phải kể lại từ đầu.\"\n3. **Hình ảnh tương lai:** \"Sang năm, bà gọi một lần, người nghe máy đã biết tên bà.\"\n4. **Lời mời:** \"Thứ hai này, mỗi người nhập một khách như bà Tám. Em bắt đầu trước.\"\n\n> [!EXAMPLE] Ví dụ 5: Cùng một nội dung, hai cách nói\n> **Cách một:** \"Mục tiêu quý 1 là tăng tỷ lệ giải quyết ngay lần đầu từ 58% lên 75%\".\n>\n> **Cách hai:** câu chuyện bà Tám, rồi mới tới con số: \"Hôm nay 42 trong 100 người phải gọi lại như bà. Mình đưa con số đó về 25\".\n>\n> **Rút ra:** hai cách cùng một phép tính. Cách một cho trí nhớ ngắn hạn, cách hai cho lý do để dậy sớm. Hãy dùng cả hai, kể chuyện trước.\n\n## 3. Mặt trái\n\nSức hút là một lực, không phải một đức tính. Cùng những kỹ năng ấy có thể dẫn người ta tới điều tệ hại. Bốn dấu hiệu cần dừng lại:\n\n- Câu hỏi bị coi là phản bội.\n- Công thuộc về người lãnh đạo, lỗi thuộc về nhân viên.\n- Người theo giảm tự tin khi thiếu người lãnh đạo.\n- Con số không được phép kiểm tra.\n\nPhép thử gọn nhất: sau một năm ở với người ấy, bạn **tự đứng** vững hơn hay **phụ thuộc** hơn?\n\n> [!EXAMPLE] Ví dụ 6: Lời mời khó cưỡng\n> **Tình huống:** một người nói rất cuốn hút mời Đạt nghỉ việc, góp 30 triệu đồng vào \"gia đình khởi nghiệp\", hứa mỗi tháng nhận 15% tiền góp. Đạt hỏi về giấy phép và báo cáo tài chính, người ấy đáp: \"Người thành công không hỏi vậy\".\n>\n> **Tính:** 15% mỗi tháng là 4,5 triệu đồng, chưa đầy 7 tháng đã trả hết vốn. Không việc kinh doanh bình thường nào bảo đảm được như thế.\n>\n> **Rút ra:** có đủ hai dấu hiệu: cấm hỏi và cấm kiểm tra con số. Đạt ở lại.\n\n> [!TIP] Luyện ba thứ nhỏ\n> Nhìn vào mắt người nghe khi nói câu quan trọng; dừng hai giây sau câu ấy; kể chuyện thật có tên người (đã xin phép). Ba điều này luyện được trong một tháng.\n\n> [!WARNING] Lỗi hay gặp\n> Bắt chước giọng nói của một diễn giả nổi tiếng. Người ta tin người nhất quán. Một Linh nói nhỏ và giữ lời đáng theo hơn một Linh hô khẩu hiệu.\n\n> Nguồn: khái niệm của Weber là kiến thức chung; các tình huống và nhân vật là giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i07_transform",
      "moduleId": "lead_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.4: Trao đổi và chuyển hóa",
      "summary": "Mô hình của Bass, bốn hành vi chuyển hóa, và kết quả từ 626 hệ số tương quan.",
      "externalUrl": "https://www.youtube.com/watch?v=hHMI0MDwouY",
      "contentText": "> Câu hỏi của bài: **thưởng đúng việc và truyền cảm hứng, cái nào mạnh hơn?**\n\nHọc xong bài này, bạn phân biệt lãnh đạo trao đổi với lãnh đạo chuyển hóa và dùng bằng chứng để phối hợp cả hai *(CLO1, CLO2)*.\n\n## 1. Hai kiểu quan hệ\n\nTrong lãnh đạo **trao đổi**, hai bên giữ lời: bạn làm xong, tôi trả đủ. Trong lãnh đạo **chuyển hóa**, người theo vượt lên lợi ích riêng vì một mục đích họ thấy đáng, và chính họ trưởng thành. Đề cương gọi đây là \"lãnh đạo mới về chất\"; tên quen dùng hiện nay là lãnh đạo chuyển hóa hay chuyển đổi.\n\n| Bốn hành vi chuyển hóa (Bass) | Linh làm |\n| :--- | :--- |\n| Làm gương | Tự trực ca khó đầu tiên của Tết |\n| Truyền cảm hứng | Chuyện bà Tám |\n| Khơi suy nghĩ | \"Nếu làm lại từ đầu, mình sẽ làm khác thế nào?\" |\n| Quan tâm từng người | 20 phút riêng mỗi hai tuần |\n\nBên trao đổi có **thưởng theo kết quả** (nói rõ, giữ lời) và **chỉ can thiệp khi có lỗi**. Thấp nhất là **buông trôi**: có chức mà vắng mặt.\n\n## 2. 626 hệ số tương quan nói gì?\n\nJudge và Piccolo (2004) tổng hợp 626 hệ số tương quan từ 87 nguồn:\n\n| Kiểu lãnh đạo | Hệ số chung với các kết quả |\n| :--- | :---: |\n| Chuyển hóa | 0,44 |\n| Thưởng theo kết quả | 0,39 |\n| Buông trôi | -0,37 |\n\n> [!EXAMPLE] Ví dụ 7: Đọc bảng này cho đúng\n> **Dữ liệu:** chênh giữa hai dòng đầu là 0,44 - 0,39 = 0,05. Hai kiểu tương quan với nhau tới 0,80.\n>\n> **Phân tích:** người giỏi truyền cảm hứng thường cũng giữ lời thưởng, nên rất khó tách công của từng thứ. Với vài kết quả, thưởng theo kết quả còn mạnh hơn.\n>\n> **Rút ra:** thứ rõ nhất trong bảng là dòng cuối. Vắng mặt gây hại gần bằng mức mà hai kiểu kia mang lại lợi ích.\n\nDữ liệu tương quan không chứng minh nguyên nhân: đội giỏi cũng làm người lãnh đạo dễ truyền cảm hứng hơn.\n\n## 3. Xây tầng dưới trước\n\n> [!EXAMPLE] Ví dụ 8: Truyền cảm hứng khi còn nợ thưởng\n> **Tình huống:** giám đốc Phong nói rất hay về \"sứ mệnh ngôi nhà Việt\" trong khi thưởng quý 3 của CS2, 9,6 triệu đồng cho 12 người, chưa trả. Cả phòng im lặng.\n>\n> **Tính:** 9,6 / 12 = 0,8 triệu đồng một người. Số tiền nhỏ, nhưng là một lời hứa.\n>\n> **Rút ra:** trả thưởng thứ tư, kể sứ mệnh thứ sáu. Trao đổi sòng phẳng là nền; chuyển hóa xây trên đó.\n\n> [!TIP] Mỗi tuần một dấu vào bốn ô\n> Kẻ bốn hành vi của Bass, cuối tuần ghi một việc thật bạn đã làm cho mỗi ô. Ô trống ba tuần liền là việc của tuần sau.\n\n> [!WARNING] Lỗi hay gặp\n> Coi \"trao đổi\" là thấp kém. Nhân viên nhận lương để sống. Nói về lý tưởng để khỏi nói về tiền là một dạng thiếu tôn trọng.\n\n> Nguồn: tóm tắt [Judge và Piccolo (2004)](https://academicnewsletter.sufe.edu.cn/info/372429), Journal of Applied Psychology; mô hình của Bass là kiến thức chung.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i07_plan90",
      "moduleId": "lead_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.5: Kế hoạch 90 ngày và nhìn lại cả khóa",
      "summary": "Tám bước của Kotter, kế hoạch 90 ngày của Linh, cách biết thay đổi đã thành hay chưa, và bản đồ bảy chương.",
      "externalUrl": "https://www.youtube.com/watch?v=8mVrDT9Atfc",
      "contentText": "> Câu hỏi của bài: **90 ngày đầu làm lãnh đạo, tuần nào làm gì?**\n\nHọc xong bài này, bạn lập kế hoạch thay đổi 90 ngày có mốc và chỉ số, đánh giá kết quả một cách thận trọng *(CLO1, CLO2, CLO5)*.\n\n## 1. Tám bước của Kotter\n\n1. Tạo cảm giác cấp bách bằng sự thật.\n2. Lập nhóm dẫn đường, gồm cả người có uy tín không chức danh.\n3. Dựng tầm nhìn nói được trong một phút.\n4. Truyền đạt nhiều lần, bằng cả việc làm.\n5. Gỡ vật cản, trao quyền.\n6. Tạo thắng lợi sớm, thấy được.\n7. Đừng dừng sớm, dùng thắng lợi nhỏ để sửa điều lớn hơn.\n8. Đưa cách mới vào nề nếp: tuyển người, thưởng, đào tạo.\n\nTám bước đúc kết từ kinh nghiệm tư vấn, rất tiện làm danh sách kiểm. Đời thật ít khi đi thẳng hàng; các bước chồng lên nhau và đôi khi phải quay lại.\n\n## 2. Kế hoạch 90 ngày của Linh\n\n| Ngày | Trọng tâm | Việc làm | Dấu hiệu tốt |\n| :---: | :--- | :--- | :--- |\n| 1–30 | Nghe và gỡ | 12 buổi trò chuyện riêng; gỡ bảng phạt; họp sáng còn 8 phút | Có người nói điều khó nghe |\n| 31–60 | Rõ hướng, thử nhỏ | Viết sứ mệnh; Hạnh kèm người mới; Thư viết kịch bản; quyền đền 200 nghìn đồng | Một thắng lợi nhìn thấy được |\n| 61–90 | Giữ và nhân rộng | Cả đội dùng phần mềm mới; khảo sát lại; báo cáo Phong | Việc chạy khi Linh nghỉ phép |\n\n> [!EXAMPLE] Ví dụ 9: Sau 90 ngày\n> **Dữ liệu:** điểm lãnh đạo của CS2 từ 2,75 lên 3,35; giải quyết ngay lần đầu từ 58% lên 71% (mục tiêu 75%); trong quý không ai nghỉ, quý trước 2 người.\n>\n> **Tính:** 0,60 điểm; 13 điểm phần trăm trên 17 điểm cần tăng, đạt 76% quãng đường.\n>\n> **Rút ra:** tiến bộ thật, nhưng chưa phải bằng chứng chắc chắn. Mùa thấp điểm cũng làm khách ít gọi lại hơn. Linh viết đúng như vậy trong báo cáo, và so thêm với CS1 cùng kỳ.\n\n> [!EXAMPLE] Ví dụ 10: So với đội không thay đổi\n> **Dữ liệu:** cùng quý, CS1 không đổi cách làm mà tỷ lệ giải quyết ngay lần đầu cũng tăng từ 66% lên 70%.\n>\n> **Tính:** phần tăng chung của mùa khoảng 4 điểm. Phần còn lại của CS2: 13 - 4 = 9 điểm.\n>\n> **Rút ra:** 9 điểm là ước lượng trung thực hơn 13 điểm. Người lãnh đạo dám bớt công của mình thì lời nói sau đó nặng ký hơn.\n\n## 3. Bản đồ bảy chương\n\n| Khi gặp | Quay lại |\n| :--- | :--- |\n| \"Tôi có đang làm tốt không?\" | Bài 1.4, 1.5 |\n| \"Đây có phải việc nên làm?\" | Bài 2.3 |\n| \"Họ không nghe tôi\" | Bài 3.1, 3.2 |\n| \"Hai người đang cãi nhau\" | Bài 3.5 |\n| \"Họ uể oải quá\" | Bài 4.1, 4.2, 5.5 |\n| \"Tôi làm không xuể\" | Bài 5.1, 5.8 |\n| \"Cách này nơi khác được, đây thì không\" | Bài 6.1, 6.3 |\n| \"Ai cũng muốn đổi mà không ai đổi\" | Bài 7.2 |\n\nLinh vẫn nói nhỏ, vẫn hay lo. Điều khác đi là trong buổi họp sáng cuối năm, khi điện thoại dồn dập, Đạt đứng lên chia việc, Thư lên tiếng trước, và Linh ngồi nghe. Lãnh đạo là việc của mọi người.\n\n> [!TIP] Viết thư cho mình của 90 ngày sau\n> Ghi một thói quen sẽ bắt đầu, một thói quen sẽ bỏ, và một người bạn nhờ nhắc. Hẹn giờ gửi thư đó vào ngày thứ 90.\n\n> [!WARNING] Lỗi hay gặp\n> Ăn mừng quá sớm. Bước 7 bị bỏ nhiều nhất: cả đội vừa quen cách mới thì người lãnh đạo đã chuyển sang ý tưởng tiếp theo.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chấm D, V, F từ 0 đến 5 cho một thay đổi bạn muốn trong lớp hoặc câu lạc bộ. Phần nào thấp nhất? Viết một việc để nâng nó.\n2. Đội A tăng từ 40% lên 55% sau khi đổi cách làm; đội B không đổi mà tăng từ 42% lên 48%. Ước lượng phần do cách làm mới.\n3. Viết kế hoạch 90 ngày của chính bạn: ba giai đoạn, mỗi giai đoạn hai việc và một dấu hiệu.\n\n> [!NOTE] Đáp án\n> Câu 1: việc nâng phần thấp nhất phải làm được trong tuần này. Câu 2: 15 - 6 = 9 điểm phần trăm, với giả định hai đội giống nhau ở mọi điều khác. Câu 3: dấu hiệu tốt là điều người khác nhìn thấy được, không phải cảm giác của bạn.\n\n> Nguồn: tám bước của Kotter là kiến thức chung; mọi số liệu của Nhà Gọn là giả định. Kế hoạch 90 ngày là phần thêm vào so với đề cương.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i07_fc",
      "moduleId": "lead_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Lãnh đạo và thay đổi (8 thẻ)",
      "summary": "Các ý chính của Chương 7.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "lead_fc07_1",
            "front": "Quản trị và lãnh đạo",
            "back": "Quản trị tạo trật tự, lãnh đạo tạo thay đổi có ích; một người cần cả hai."
          },
          {
            "id": "lead_fc07_2",
            "front": "Công thức thay đổi",
            "back": "D × V × F > R"
          },
          {
            "id": "lead_fc07_3",
            "front": "Bốn nỗi mất mát",
            "back": "Quyền lực, năng lực, quan hệ, phần thưởng."
          },
          {
            "id": "lead_fc07_4",
            "front": "Con số 70% thất bại",
            "back": "Hughes (2011): không có bằng chứng thực nghiệm đáng tin."
          },
          {
            "id": "lead_fc07_5",
            "front": "Phép thử sức hút",
            "back": "Sau một năm, người theo tự đứng vững hơn hay phụ thuộc hơn?"
          },
          {
            "id": "lead_fc07_6",
            "front": "Bốn hành vi chuyển hóa",
            "back": "Làm gương, truyền cảm hứng, khơi suy nghĩ, quan tâm từng người."
          },
          {
            "id": "lead_fc07_7",
            "front": "Hệ số của Judge và Piccolo",
            "back": "Chuyển hóa 0,44; thưởng theo kết quả 0,39; buông trôi -0,37."
          },
          {
            "id": "lead_fc07_8",
            "front": "Bước 7 của Kotter",
            "back": "Đừng dừng sớm: dùng thắng lợi nhỏ để sửa điều lớn hơn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i07_quiz",
      "moduleId": "lead_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Lãnh đạo và thay đổi (8 câu • 13 phút)",
      "summary": "Tám câu về thay đổi, sức hút, chuyển hóa và kế hoạch 90 ngày.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "lead_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Việc nào thuộc về lãnh đạo hơn là quản trị?",
            "options": [
              {
                "id": "a",
                "text": "Xếp lịch trực tuần tới"
              },
              {
                "id": "b",
                "text": "Đối chiếu chi phí với ngân sách"
              },
              {
                "id": "c",
                "text": "Làm mọi người hiểu vì sao phải đổi cách phục vụ"
              },
              {
                "id": "d",
                "text": "Lập báo cáo tháng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ba việc kia tạo trật tự. Cả hai loại đều cần, và một người có thể làm cả hai.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "lead_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Một nhóm có D = 5, V = 4, F = 0, sức cản 20. Nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Đưa ra một bước nhỏ, cụ thể cho tuần này"
              },
              {
                "id": "b",
                "text": "Nói mạnh hơn về những điều tồi tệ hiện nay"
              },
              {
                "id": "c",
                "text": "Viết lại tầm nhìn cho hay hơn"
              },
              {
                "id": "d",
                "text": "Kỷ luật những người phản đối"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "5 × 4 × 0 = 0: mọi người đã chán hiện tại và đã thấy đích, chỉ chưa biết bắt đầu từ đâu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "lead_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "\"Trước giờ khách hỏi gì cũng qua tôi.\" Câu này cho thấy nỗi sợ mất điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Phần thưởng bằng tiền"
              },
              {
                "id": "b",
                "text": "Quyền lực và vị thế"
              },
              {
                "id": "c",
                "text": "Quan hệ với bạn cùng ca"
              },
              {
                "id": "d",
                "text": "Sức khỏe"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đáp lại bằng một vai trò mới có giá trị thật sẽ hiệu quả hơn là cãi về kỹ thuật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "lead_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Bạn định viết \"70% dự án thay đổi thất bại\" vào tiểu luận. Cách nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Cứ viết vì ai cũng biết"
              },
              {
                "id": "b",
                "text": "Đổi thành 60% cho an toàn"
              },
              {
                "id": "c",
                "text": "Viết mà không ghi nguồn"
              },
              {
                "id": "d",
                "text": "Bỏ con số, hoặc nói rõ nghiên cứu cho thấy nó không có bằng chứng đáng tin"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hughes (2011) lần theo các nguồn hay được dẫn và không tìm thấy bằng chứng thực nghiệm hợp lệ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "lead_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Dấu hiệu nào cảnh báo mặt trái của sức hút?",
            "options": [
              {
                "id": "a",
                "text": "Người lãnh đạo kể chuyện thật về khách hàng"
              },
              {
                "id": "b",
                "text": "Nhân viên tự tin hơn khi làm một mình"
              },
              {
                "id": "c",
                "text": "Số liệu được công khai cho cả đội"
              },
              {
                "id": "d",
                "text": "Ai đặt câu hỏi bị coi là phản bội"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sức hút lành mạnh làm người theo mạnh lên và chịu được việc kiểm tra.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "lead_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Điều gì rút ra đúng từ nghiên cứu của Judge và Piccolo?",
            "options": [
              {
                "id": "a",
                "text": "Thưởng theo kết quả là vô ích"
              },
              {
                "id": "b",
                "text": "Buông trôi có hại không đáng kể"
              },
              {
                "id": "c",
                "text": "Giữ lời thưởng và truyền cảm hứng đều có ích, còn buông trôi có hại"
              },
              {
                "id": "d",
                "text": "Chuyển hóa chắc chắn gây ra hiệu suất cao"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Các hệ số là 0,44, 0,39 và -0,37. Đây là tương quan nên không chứng minh nguyên nhân.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "lead_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "Đội X tăng từ 50% lên 68% sau thay đổi; đội Y không đổi cách làm mà tăng từ 52% lên 57%. Ước lượng hợp lý nhất cho tác dụng của thay đổi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Khoảng 13 điểm phần trăm"
              },
              {
                "id": "b",
                "text": "Đúng 18 điểm phần trăm"
              },
              {
                "id": "c",
                "text": "Khoảng 23 điểm phần trăm"
              },
              {
                "id": "d",
                "text": "Khoảng 11 điểm phần trăm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "18 - 5 = 13. Đội Y cho biết phần tăng có thể đến từ mùa vụ, với giả định hai đội tương tự nhau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "lead_q07_8",
            "type": "SINGLE_CHOICE",
            "content": "Sau 60 ngày, chỉ số tăng và người lãnh đạo muốn chuyển sang dự án khác. Theo Kotter, rủi ro lớn nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhân viên sẽ đòi tăng lương"
              },
              {
                "id": "b",
                "text": "Cách cũ quay lại vì cách mới chưa vào nề nếp"
              },
              {
                "id": "c",
                "text": "Tầm nhìn quá rõ"
              },
              {
                "id": "d",
                "text": "Có quá nhiều thắng lợi sớm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bước 7 và 8: giữ nhịp, rồi đưa cách mới vào tuyển dụng, đào tạo và khen thưởng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i07_essay",
      "moduleId": "lead_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, nhóm: Tiểu luận về lãnh đạo một đội",
      "summary": "Nộp tuần 9: tiểu luận 3.000 đến 4.000 từ, chọn một trong ba đề tài: kế hoạch 90 ngày cho Nhà Gọn, một tổ chức thật hoặc một thay đổi về công nghệ và AI.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để hỏi lại khái niệm, kiểm tra công thức bảng tính và chính tả. Phân tích, số liệu, lập luận và câu chữ của bài phải là của nhóm. Không đưa dữ liệu cá nhân của ai vào công cụ AI. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nTiểu luận nhóm 3.000 đến 4.000 từ, nộp tuần 9, chọn **một** trong ba đề tài *(CLO1, CLO2, CLO4, CLO5)*:\n\n1. **Kế hoạch 90 ngày cho một đội của Nhà Gọn.** Chọn CLEAN2, REPAIR2 hoặc SALES. Dùng tệp khảo sát để chẩn đoán, rồi viết kế hoạch ba giai đoạn như Bài 7.5.\n2. **Lãnh đạo trong một tổ chức thật** mà nhóm được phép tìm hiểu: khảo sát ẩn danh ít nhất 10 người hoặc phỏng vấn 3 người, rồi đề xuất ba thay đổi có chi phí.\n3. **Dẫn dắt một thay đổi về công nghệ hoặc AI** trong một đội nhỏ: phân tích D, V, F và sức cản, viết quy tắc dùng AI có trách nhiệm và cách đo.\n\n## Cấu trúc năm phần\n\n1. **Bối cảnh và câu hỏi:** đội nào, vấn đề gì, vì sao đáng giải quyết, bằng một con số.\n2. **Chẩn đoán:** nhìn từ ba góc (người lãnh đạo, người thừa hành, tình huống). Tách điều đo được với điều suy đoán.\n3. **Lựa chọn:** ít nhất hai hướng, so chi phí, lợi ích, rủi ro, rồi nói vì sao chọn một.\n4. **Kế hoạch:** việc, người phụ trách, mốc, chỉ số, và điều sẽ làm nếu chỉ số không tăng.\n5. **Kết luận và cam kết:** ba ý cần nhớ, giới hạn của bài, và mỗi thành viên một thói quen lãnh đạo sẽ tập trong 90 ngày.\n\n> [!TIP] Bắt đầu từ bảng tính\n> Với đề tài 1, tính điểm của đội mình rồi đối chiếu trang \"Dữ liệu và sổ số chuẩn\". Sai một con số ở đầu sẽ làm sai cả kế hoạch.\n\n> [!WARNING] Bảo vệ người đã trả lời\n> Nói rõ mục đích, để họ tự nguyện, không ghi tên. Nếu một nhóm có dưới 5 người, hãy gộp lại để không ai bị nhận ra.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc (CLO4)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ năm phần, cân đối, chuyển ý rõ."
          },
          {
            "criterion": "Nội dung các phần (CLO1, CLO2, CLO5)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Chẩn đoán có số liệu, dùng đúng mô hình, kế hoạch có việc, người phụ trách, mốc và chi phí."
          },
          {
            "criterion": "Lập luận (CLO1, CLO2)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "So sánh ít nhất hai lựa chọn, tách tương quan với nguyên nhân, nêu giả định."
          },
          {
            "criterion": "Kết luận và cam kết (CLO4, CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Trả lời đúng câu hỏi ban đầu, nêu giới hạn, mỗi người một thói quen lãnh đạo có cách theo dõi."
          },
          {
            "criterion": "Hình thức và trích dẫn (CLO4)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Sạch lỗi, ít nhất sáu nguồn theo APA 7, ghi rõ phần có AI hỗ trợ và bảng đóng góp."
          }
        ]
      },
      "estimatedMinutes": 600,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_leadership_079769",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "lead_i07_final_quiz",
      "moduleId": "lead_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Nghệ thuật lãnh đạo (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi nộp tiểu luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "lead_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Ba yếu tố nào tạo nên lãnh đạo như một quá trình?",
            "options": [
              {
                "id": "a",
                "text": "Chức danh, lương, phòng làm việc"
              },
              {
                "id": "b",
                "text": "Kế hoạch, ngân sách, báo cáo"
              },
              {
                "id": "c",
                "text": "Người lãnh đạo, người thừa hành, tình huống"
              },
              {
                "id": "d",
                "text": "Tầm nhìn, khẩu hiệu, bài phát biểu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kết quả sinh ra từ sự tương tác giữa ba yếu tố, không từ riêng ai.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Quyền lực tham chiếu đến từ đâu?",
            "options": [
              {
                "id": "a",
                "text": "Sự quý mến và muốn noi theo"
              },
              {
                "id": "b",
                "text": "Chức vụ được bổ nhiệm"
              },
              {
                "id": "c",
                "text": "Khả năng phạt người khác"
              },
              {
                "id": "d",
                "text": "Ngân sách được duyệt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nó gắn với con người, nên đi theo bạn cả khi rời vị trí.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Theo Herzberg, lương đủ và quy định rõ thường làm được gì?",
            "options": [
              {
                "id": "a",
                "text": "Tạo hứng khởi lâu dài"
              },
              {
                "id": "b",
                "text": "Làm hết bất mãn"
              },
              {
                "id": "c",
                "text": "Thay cho sự ghi nhận"
              },
              {
                "id": "d",
                "text": "Làm giảm hiệu suất"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đó là yếu tố duy trì. Hứng khởi đến từ thành tựu, ghi nhận, bản thân công việc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Trong đàm phán, phương án tốt nhất nếu không thỏa thuận được có tác dụng gì?",
            "options": [
              {
                "id": "a",
                "text": "Làm đối phương tức giận"
              },
              {
                "id": "b",
                "text": "Giúp nói nhanh hơn"
              },
              {
                "id": "c",
                "text": "Thay cho việc chuẩn bị"
              },
              {
                "id": "d",
                "text": "Cho biết khi nào nên dừng lại"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Biết phương án thay thế, bạn không nhận một thỏa thuận tệ hơn nó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Giai đoạn nào của nhóm thường có nhiều tranh cãi về vai trò và quyền hạn?",
            "options": [
              {
                "id": "a",
                "text": "Hình thành"
              },
              {
                "id": "b",
                "text": "Chuẩn hóa"
              },
              {
                "id": "c",
                "text": "Kết thúc"
              },
              {
                "id": "d",
                "text": "Sóng gió"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người lãnh đạo giữ tranh luận ở phần việc thay vì dập tắt nó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Khi ủy quyền, điều gì người lãnh đạo vẫn phải giữ?",
            "options": [
              {
                "id": "a",
                "text": "Mọi quyết định nhỏ"
              },
              {
                "id": "b",
                "text": "Toàn bộ thông tin"
              },
              {
                "id": "c",
                "text": "Trách nhiệm cuối cùng về kết quả"
              },
              {
                "id": "d",
                "text": "Việc làm lại từ đầu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Có thể giao quyền làm, không giao được trách nhiệm cuối cùng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Yếu tố nào đứng đầu trong nghiên cứu 180 đội của Google?",
            "options": [
              {
                "id": "a",
                "text": "An toàn tâm lý"
              },
              {
                "id": "b",
                "text": "Ngồi cùng một chỗ"
              },
              {
                "id": "c",
                "text": "Thâm niên của thành viên"
              },
              {
                "id": "d",
                "text": "Quy mô đội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ba điều kia không cho thấy liên hệ đáng kể trong nghiên cứu ấy.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Đội đạt chỉ tiêu cuộc gọi nhưng 5 trong 12 người nghỉ trong năm. Nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Lãnh đạo tốt vì chỉ tiêu đã đạt"
              },
              {
                "id": "b",
                "text": "Kết quả ngắn hạn đang che một chi phí lớn về con người"
              },
              {
                "id": "c",
                "text": "Không thể kết luận gì về lãnh đạo"
              },
              {
                "id": "d",
                "text": "Chỉ cần tuyển nhanh hơn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đo lãnh đạo cần cả kết quả, trạng thái của đội và khả năng duy trì. Ở đây 41,7% đã rời đi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Một nhân viên giỏi cảm thấy bất công vì trực đêm nhiều gấp đôi đồng nghiệp cùng lương. Việc nào nên làm trước?",
            "options": [
              {
                "id": "a",
                "text": "Khuyên người đó đừng so sánh"
              },
              {
                "id": "b",
                "text": "Khen trước cả đội"
              },
              {
                "id": "c",
                "text": "Kiểm lại lịch, công khai quy tắc chia ca và sửa phần lệch"
              },
              {
                "id": "d",
                "text": "Cho nghỉ một ngày rồi thôi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Người ta so tỷ lệ bỏ ra và nhận về. Quy trình rõ giúp cảm giác công bằng trở lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Hai nhân viên cãi nhau vì bên này hứa với khách thời gian bên kia không làm kịp. Cách nào giải quyết tận gốc?",
            "options": [
              {
                "id": "a",
                "text": "Bảo cả hai nhường nhau"
              },
              {
                "id": "b",
                "text": "Tách hai người sang hai ca"
              },
              {
                "id": "c",
                "text": "Chọn người lớn tuổi hơn là đúng"
              },
              {
                "id": "d",
                "text": "Cùng xem số liệu và thống nhất khung giờ được phép hứa"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Xung đột nằm ở quy trình. Hợp tác tìm nguyên nhân sẽ bền hơn né tránh hay chia đôi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Cả tuần của người quản lý toàn việc gấp, không có thời gian dạy người mới. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Đặt lịch dạy trước, việc gấp lấp vào phần còn lại"
              },
              {
                "id": "b",
                "text": "Chờ đến khi hết việc gấp"
              },
              {
                "id": "c",
                "text": "Làm thêm mỗi tối đến khuya"
              },
              {
                "id": "d",
                "text": "Gửi tài liệu cho người mới tự đọc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Việc quan trọng mà không gấp không tự nhắc ta, nên phải vào lịch trước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Câu giao việc nào đầy đủ nhất?",
            "options": [
              {
                "id": "a",
                "text": "\"Em làm báo cáo giúp chị nhé\""
              },
              {
                "id": "b",
                "text": "\"Báo cáo một trang về đơn trễ, trưa thứ sáu, để chị họp; thứ tư mình xem nháp; bí thì hỏi Thư\""
              },
              {
                "id": "c",
                "text": "\"Làm báo cáo càng sớm càng tốt, đừng sai\""
              },
              {
                "id": "d",
                "text": "\"Em thích làm sao cũng được\""
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu này có kết quả, lý do, hạn chót, mốc xem lại và chỗ hỏi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên làm được việc nhưng còn do dự. Theo Hersey và Blanchard, nên dùng phong cách nào?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ đạo từng bước"
              },
              {
                "id": "b",
                "text": "Tham gia: hỏi ý, cùng quyết, tiếp thêm tự tin"
              },
              {
                "id": "c",
                "text": "Ủy quyền hoàn toàn"
              },
              {
                "id": "d",
                "text": "Chờ người đó tự tin rồi mới giao"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đây là mức S3. Nên hỏi xem người ấy tự đánh giá thế nào, vì mô hình hợp hơn khi hai bên thống nhất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Đọc \"phản hồi trung bình làm tăng kết quả, nhưng hơn một phần ba làm giảm\". Người lãnh đạo nên rút ra điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Đừng góp ý nữa"
              },
              {
                "id": "b",
                "text": "Góp ý càng nhiều càng tốt"
              },
              {
                "id": "c",
                "text": "Nói về công việc cụ thể và kiểm tra tác dụng"
              },
              {
                "id": "d",
                "text": "Chỉ khen, không chê"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trung bình dương không có nghĩa mọi lần đều tốt. Phản hồi hướng về con người dễ phản tác dụng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Đội 20 người, một năm có 6 người nghỉ. Thay một người tốn 24 triệu đồng. Mức nghỉ chung của công ty là 15%. Phần chi phí vượt mức chung là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "144 triệu đồng"
              },
              {
                "id": "b",
                "text": "24 triệu đồng"
              },
              {
                "id": "c",
                "text": "36 triệu đồng"
              },
              {
                "id": "d",
                "text": "72 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mức chung là 20 × 15% = 3 người. Vượt 3 người × 24 = 72 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Ba người chấm (làm được, được nhận, đáng): An 0,9, 0,9, 0,2; Bình 0,3, 0,9, 0,9; Chi 0,9, 0,2, 0,9. Tăng tiền thưởng giúp ai nhiều nhất?",
            "options": [
              {
                "id": "a",
                "text": "An, vì phần thưởng hiện chưa đáng với An"
              },
              {
                "id": "b",
                "text": "Bình, vì Bình chưa làm được việc"
              },
              {
                "id": "c",
                "text": "Chi, vì Chi không tin sẽ được nhận"
              },
              {
                "id": "d",
                "text": "Cả ba như nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bình cần được dạy, Chi cần thấy lời hứa được giữ. Chỉ An có phần \"đáng\" thấp nhất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Trong cuộc họp, giám đốc nói ý mình trước, mọi người gật đầu, ra hành lang thì lo ngại. Cần đổi gì cho lần sau?",
            "options": [
              {
                "id": "a",
                "text": "Viết ý kiến riêng trước, giám đốc nói sau cùng"
              },
              {
                "id": "b",
                "text": "Họp lâu hơn"
              },
              {
                "id": "c",
                "text": "Mời thêm người"
              },
              {
                "id": "d",
                "text": "Biểu quyết giơ tay ngay từ đầu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đó là dấu hiệu tư duy bầy đàn. Giơ tay ngay từ đầu còn làm tăng sức ép.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Quản lý phạt 100 nghìn đồng mỗi lần trễ, thu 1,8 triệu đồng trong tháng. Đánh giá nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Hợp lý vì mọi người bị phạt như nhau"
              },
              {
                "id": "b",
                "text": "Trái Bộ luật Lao động, và 18 lần trễ cho thấy cần tìm nguyên nhân chung"
              },
              {
                "id": "c",
                "text": "Được phép nếu dùng tiền cho đội ăn uống"
              },
              {
                "id": "d",
                "text": "Chỉ sai vì mức phạt quá cao"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Điều 127 cấm phạt tiền thay cho kỷ luật, dù mức nào và dùng vào đâu. 1.800 / 100 = 18 lần.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Một kế hoạch thay đổi có tầm nhìn rõ, bước đầu cụ thể, nhưng nhân viên thấy hiện tại vẫn ổn. Nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Viết thêm khẩu hiệu cho tầm nhìn"
              },
              {
                "id": "b",
                "text": "Chia bước đầu thành nhiều bước hơn"
              },
              {
                "id": "c",
                "text": "Cho mọi người thấy số liệu và nghe trực tiếp khách hàng đang gặp khó"
              },
              {
                "id": "d",
                "text": "Bắt đầu ngay và kỷ luật người chậm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trong công thức D × V × F, phần D đang gần bằng 0. Sự thật từ khách hàng nâng nó tốt hơn lời đe dọa.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "lead_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Kết quả khảo sát: đội có điểm lãnh đạo cao có 8,2% người nghỉ, đội điểm thấp có 29,8%. Kết luận nào chặt chẽ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Lãnh đạo kém là nguyên nhân duy nhất khiến người ta nghỉ"
              },
              {
                "id": "b",
                "text": "Nâng điểm khảo sát thì sẽ không ai nghỉ"
              },
              {
                "id": "c",
                "text": "Khảo sát vô ích vì không chứng minh được gì"
              },
              {
                "id": "d",
                "text": "Hai điều đi cùng nhau rõ rệt, cần xem thêm lương, thâm niên và khu vực"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chênh lệch lớn đáng hành động, nhưng dữ liệu quan sát không loại trừ các nguyên nhân khác.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 8
    }
  ],
  "announcements": [
    {
      "id": "lead_ann_welcome",
      "classId": "public_lms_leadership_079769",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Nghệ thuật lãnh đạo (079769)!",
      "content": "Khóa học có 7 chương trong 9 tuần, bám theo đề cương 079769 và thêm các bài về đàm phán, xung đột, quyết định nhóm, đội làm việc từ xa, AI và kế hoạch 90 ngày. Hãy đọc bài hướng dẫn học, mở trang dữ liệu, rồi vào Chương 1 để gặp Linh trong ngày đầu làm trưởng nhóm. Lập nhóm sớm, vì Bài tập 1 bắt đầu ngay tuần này. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-28T12:00:00Z"
    }
  ]
}
LEAD_SEED_JSON;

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
