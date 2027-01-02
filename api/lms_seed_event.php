<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Tổ chức sự kiện (075419)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/eventManagementLmsSeed.ts (7 modules, 36 published items).
 */

function ensureEventManagementFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_event_075419';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['evt_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'EVT_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_event_075419",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "075419",
    "title": "Tổ chức sự kiện (075419) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 075419 (2 tín chỉ, 4 chương, 6 tuần). Gồm 18 bài giảng ngắn, 18 video, 42 flashcard, 64 câu trắc nghiệm và 2 bài tập nhóm. Nội dung đi hết một vòng của sự kiện: nghiên cứu, chủ đề, chương trình, ngân sách, tài trợ, hậu cần, thủ tục, kịch bản, nhân lực, sự cố, bế mạc, quyết toán và báo cáo. Nhóm bạn sẽ tổ chức một sự kiện nhỏ có thật.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "EVNT01",
    "coverTheme": "sunset-amber",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "30 giờ có hướng dẫn + 70 giờ tự học (Tổng 100 giờ • 2 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K2): Sử dụng kiến thức khoa học tự nhiên, xã hội, văn hóa, chính trị, pháp luật và các vấn đề đương đại vào tổ chức sự kiện.",
        "CLO2 (K2): Thu thập thông tin có chọn lọc để lựa chọn, lập kế hoạch và tổ chức sự kiện.",
        "CLO3 (S1, S2): Giao tiếp hiệu quả, phối hợp nhóm, tạo quan hệ tốt trong nội bộ và với bên ngoài.",
        "CLO4 (S3): Vận dụng kỹ thuật và phương pháp vào tổ chức sự kiện theo các chủ đề.",
        "CLO5 (A2): Tự học, tự nghiên cứu, trao đổi, học từ người khác và học tập suốt đời."
      ],
      "gradingWeights": {
        "quizPercent": 30,
        "assignmentPercent": 50,
        "completionPercent": 20
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (20g)",
          "topic": "Chương 1: Tổng quan về tổ chức sự kiện",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 1. Lập nhóm và chọn một sự kiện nhỏ."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2, phần 1: Nghiên cứu, chủ đề, chương trình",
          "activity": "3 bài giảng, video, flashcard và quiz. Khảo sát khách và chấm điểm hai phương án."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 2, phần 2: Ngân sách, truyền thông, tài trợ, hậu cần",
          "activity": "3 bài giảng, video, flashcard và quiz. Lập dự toán và tính điểm hòa vốn."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 3, phần 1: Ban tổ chức, thủ tục, kịch bản, khách mời",
          "activity": "3 bài giảng, video, flashcard và quiz. Viết bảng RACI và kịch bản điều hành."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 3, phần 2: Nhân lực, sự cố, điều hành",
          "activity": "3 bài giảng, video, flashcard và quiz. Lập bảng rủi ro và bảng nhân lực."
        },
        {
          "week": "Tuần 6 (20g)",
          "topic": "Chương 4: Kết thúc sự kiện",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 4. Thuyết trình kế hoạch (30%), hoàn thành sự kiện nhỏ (50%) và làm đề tổng hợp 16 câu."
        }
      ],
      "capstoneScenario": {
        "title": "Tổ chức một sự kiện nhỏ từ ý tưởng đến báo cáo",
        "description": "Từ tuần đầu, nhóm chọn một sự kiện nhỏ có từ 20 đến 100 khách. Mỗi tuần, nhóm dùng kiến thức vừa học để làm tiếp một phần của sự kiện đó, rồi tổ chức thật hoặc chạy thử, quyết toán và rút kinh nghiệm.",
        "deliverables": [
          "Bài thuyết trình kế hoạch sự kiện (Tuần 6, 30%)",
          "Hồ sơ trước sự kiện: kế hoạch, kịch bản điều hành, bảng nhân lực, bảng rủi ro",
          "Báo cáo sau sự kiện, quyết toán và vấn đáp (cuối học phần, 50%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Project Management and Event Planning (Fanshawe College)",
          "url": "https://ecampusontario.pressbooks.pub/projmgmteventplanning/",
          "category": "Giáo trình mở"
        },
        {
          "name": "HSE Vương quốc Anh: Đánh giá rủi ro đám đông",
          "url": "https://www.hse.gov.uk/event-safety/crowd-management-assess.htm",
          "category": "An toàn"
        },
        {
          "name": "HSE Vương quốc Anh: Sự cố và tình huống khẩn cấp",
          "url": "https://www.hse.gov.uk/event-safety/incidents-and-emergencies.htm",
          "category": "An toàn"
        },
        {
          "name": "THƯ VIỆN PHÁP LUẬT: Quy định về biểu diễn nghệ thuật",
          "url": "https://thuvienphapluat.vn/chinh-sach-phap-luat-moi/vn/ho-tro-phap-luat/chinh-sach-moi/109793/to-chuc-bieu-dien-nghe-thuat-cap-nhat-quy-dinh-moi-nhat",
          "category": "Pháp luật"
        },
        {
          "name": "THƯ VIỆN PHÁP LUẬT: Thanh toán không dùng tiền mặt",
          "url": "https://thuvienphapluat.vn/phap-luat-doanh-nghiep/bai-viet/cap-nhat-quy-dinh-thanh-toan-khong-dung-tien-mat-moi-nhat-theo-nghi-dinh-320-2025-nd-cp-17291.html",
          "category": "Pháp luật"
        },
        {
          "name": "Báo Tin tức: Sức sống của concert Việt",
          "url": "https://baotintuc.vn/suc-song-cua-concert-viet-bai-2-bien-suc-hut-thanh-gia-tri-kinh-te-post1404145.html",
          "category": "Tình huống"
        },
        {
          "name": "Hà Nội Mới: An toàn cho ngày hội Muôn sắc Việt Nam",
          "url": "https://hanoimoi.vn/muon-sac-viet-nam-chu-dong-bao-dam-an-toan-cho-ngay-hoi-van-hoa-1767441.html",
          "category": "Tình huống"
        }
      ]
    },
    "createdAt": "2026-12-26T12:00:00Z",
    "updatedAt": "2026-12-26T12:00:00Z"
  },
  "modules": [
    {
      "id": "evt_m00",
      "classId": "public_lms_event_075419",
      "title": "Tổng quan & Định hướng học tập (075419)",
      "description": "Lộ trình 6 tuần (100 giờ), tài liệu, cách đánh giá và nguyên tắc khi làm sự kiện thật.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "evt_m01",
      "classId": "public_lms_event_075419",
      "title": "Chương 1: Tổng quan về tổ chức sự kiện",
      "description": "Tuần 1 • 20 giờ • CLO1, CLO2 • Khái niệm, phân loại, quy trình, yếu tố ảnh hưởng, vai trò trong marketing và xã hội",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "evt_m02",
      "classId": "public_lms_event_075419",
      "title": "Chương 2, phần 1: Nghiên cứu, chủ đề và chương trình",
      "description": "Tuần 2 • 15 giờ • CLO1 đến CLO5 • Tính khả thi, chủ đề, ý tưởng chủ đạo, chương trình và kế hoạch tổng thể",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "evt_m03",
      "classId": "public_lms_event_075419",
      "title": "Chương 2, phần 2: Ngân sách, truyền thông, tài trợ và hậu cần",
      "description": "Tuần 3 • 15 giờ • CLO1 đến CLO5 • Dự toán, điểm hòa vốn, dòng tiền, gói tài trợ, sức chứa và dòng người",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "evt_m04",
      "classId": "public_lms_event_075419",
      "title": "Chương 3, phần 1: Ban tổ chức, thủ tục, kịch bản và khách mời",
      "description": "Tuần 4 • 15 giờ • CLO1 đến CLO5 • RACI, đường găng, thủ tục hành chính, kịch bản điều hành và lịch trình sản xuất",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "evt_m05",
      "classId": "public_lms_event_075419",
      "title": "Chương 3, phần 2: Nhân lực, sự cố và điều hành",
      "description": "Tuần 5 • 15 giờ • CLO1 đến CLO5 • Tình nguyện viên, bảng rủi ro, an toàn đám đông, bền vững và hòa nhập",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "evt_m06",
      "classId": "public_lms_event_075419",
      "title": "Chương 4: Kết thúc sự kiện",
      "description": "Tuần 6 • 20 giờ • CLO1 đến CLO5 • Bế mạc, tiễn khách, quyết toán, đo kết quả, báo cáo và hai bài tập nhóm",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i00_guide",
      "moduleId": "evt_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 6 tuần và cách đánh giá",
      "summary": "Lịch học, tài liệu theo đề cương 075419, cách tính điểm và nguyên tắc khi làm sự kiện thật.",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau bốn chương, bạn đi hết một vòng của một sự kiện: nghiên cứu, chọn chủ đề, lập kế hoạch và ngân sách, chuẩn bị, xử lý sự cố, kết thúc, quyết toán và rút kinh nghiệm. Bạn cũng sẽ tổ chức một sự kiện nhỏ có thật cùng nhóm.\n\nKhóa học bám theo đề cương **Tổ chức sự kiện (075419)**, 2 tín chỉ, **100 giờ**: 30 giờ có hướng dẫn và 70 giờ tự học. Bạn chỉ cần biết bốn phép tính, phần trăm và cách dùng bảng tính.\n\n**Tài liệu theo đề cương:**\n\n- Andrea Driessen (2019), *Lập kế hoạch tổ chức sự kiện chuyên nghiệp*, bản dịch, NXB Dân trí.\n- Arora và Sharma, chủ biên (2022), *Event tourism in Asian countries*.\n- O'Toole (2021), *Events feasibility and development*.\n- Adamou (2019), *Games and gamification in market research*.\n\nPhần mô tả của đề cương nhắc đến việc thực hiện sự kiện và ý nghĩa xã hội nhưng không có mục riêng. Khóa này đưa việc **điều hành ngày diễn ra** vào Bài 3.6 và **ý nghĩa xã hội** vào Bài 1.3. Luật và số liệu Việt Nam được kiểm tra vào tháng 12/2026.\n\n## 2. Học mỗi buổi thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trong một phút trước khi đọc tiếp.\n2. **Xem video**, đọc bài, rồi tự làm lại các ví dụ có con số trên bảng tính. Video bằng tiếng Anh, bạn có thể bật phụ đề.\n3. **Lật flashcard** một lần ngay sau khi học và một lần sau hai ngày.\n4. **Làm quiz.** Dưới 70% thì đọc lời giải thích, xem lại bài rồi làm lần nữa.\n5. **Áp dụng ngay** vào sự kiện của nhóm.\n\n**Lịch 6 tuần:** tuần 1 học Chương 1, tuần 2 và 3 học Chương 2, tuần 4 và 5 học Chương 3, tuần 6 học Chương 4. Ngay từ tuần 1, hãy lập nhóm 4 đến 6 người và chọn **một sự kiện nhỏ** để làm thật. Số liệu trong các ví dụ là **giả định** để dễ tính, trừ khi có ghi nguồn.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Chuyên cần | 20% | Mức hoàn thành bài học, giảng viên điểm danh trên lớp |\n| Thuyết trình nhóm | 30% | Bài tập 1: kế hoạch sự kiện, tuần 6 |\n| Thực hành, vấn đáp | 50% | Bài tập 2: tổ chức sự kiện nhỏ và báo cáo, cuối học phần |\n\nQuiz trong khóa giúp bạn tự kiểm tra. Điểm tổng kết **trên hệ thống** được tính theo ba phần: bài tập 50%, quiz 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Chứng nhận của khóa mở cần hoàn thành ít nhất 80% bài học và đạt từ 4,0 trên 10.\n\n## 4. Bốn nguyên tắc khi làm sự kiện thật\n\n- **An toàn trước.** Xin phép người quản lý địa điểm, không vượt sức chứa, luôn có người giữ quyền dừng.\n- **Đúng pháp luật.** Kiểm tra thủ tục, tác quyền và an toàn thực phẩm trước khi thông báo rộng rãi.\n- **Minh bạch tiền bạc.** Ghi mọi khoản thu chi và công bố cách dùng tiền thừa.\n- **Tôn trọng con người.** Xin đồng ý trước khi chụp ảnh, giữ kín thông tin đăng ký, không ép ai tham gia.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://ecampusontario.pressbooks.pub/projmgmteventplanning/",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i00_book",
      "moduleId": "evt_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình mở: Project Management and Event Planning",
      "summary": "Giáo trình tiếng Anh năm 2025 về quản lý dự án và lập kế hoạch sự kiện, có đủ từ chủ đề đến họp rút kinh nghiệm.",
      "contentText": "Giáo trình [Project Management and Event Planning for Office Administrators](https://ecampusontario.pressbooks.pub/projmgmteventplanning/) của Fanshawe College (Canada, 2025) đọc miễn phí trên mạng, bằng tiếng Anh. Sách phát hành theo giấy phép CC BY-NC-SA. Tiền tệ, giấy phép và quy định trong sách là của Canada, còn cách lập kế hoạch dùng tốt ở mọi nơi. Hãy đọc mục được gợi ý ở cuối mỗi chương của khóa.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.hse.gov.uk/event-safety/crowd-management-assess.htm",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i00_crowd",
      "moduleId": "evt_m00",
      "itemType": "DOCUMENT",
      "title": "Tài liệu mở: An toàn đám đông (HSE, Vương quốc Anh)",
      "summary": "Hướng dẫn tiếng Anh về đánh giá rủi ro khi đông người đến, ở lại và ra về.",
      "contentText": "Trang [đánh giá rủi ro đám đông](https://www.hse.gov.uk/event-safety/crowd-management-assess.htm) của cơ quan an toàn lao động Vương quốc Anh, bằng tiếng Anh. Hãy đọc cùng Bài 3.5 trước khi lập bảng rủi ro cho sự kiện của nhóm. Đây là hướng dẫn của nước ngoài, nên bạn vẫn phải theo quy định của Việt Nam và của chủ địa điểm.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=Aez1igmGKb4",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i01_art",
      "moduleId": "evt_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Khi nào một buổi tụ họp trở thành sự kiện?",
      "summary": "Hiểu khái niệm, đặc điểm, các bên tham gia và cách phân loại sự kiện.",
      "contentText": "> Câu hỏi của bài: **lớp học tuần nào cũng có 60 người. Buổi khai trương quán cà phê chỉ có 40 người. Vì sao buổi thứ hai mới gọi là sự kiện?**\n\nHọc xong bài này, bạn nhận ra được một sự kiện, nêu được các bên tham gia và xếp nó vào đúng loại *(CLO1, CLO2)*.\n\n## 1. Sự kiện là gì?\n\n**Sự kiện** là một hoạt động được lên kế hoạch, diễn ra tại một nơi và một thời gian xác định, đưa một nhóm người đến với nhau vì **một mục đích cụ thể**.\n\n**Tổ chức sự kiện** (tiếng Anh là event management) là toàn bộ công việc biến mục đích đó thành trải nghiệm thật: nghiên cứu, lên ý tưởng, lập kế hoạch, chuẩn bị, điều hành và tổng kết.\n\nSự kiện có bốn đặc điểm:\n\n- **Chỉ diễn ra một lần theo đúng cách đó.** Dù năm nào cũng tổ chức, khách, thời tiết và không khí đều khác.\n- **Có thời hạn cứng.** Báo cáo có thể nộp trễ một ngày. Lễ khai trương 9 giờ sáng thì không.\n- **Làm ra và tiêu dùng cùng lúc.** Khách thấy ngay mọi sai sót, bạn không thể thu hồi để sửa.\n- **Phụ thuộc vào con người.** Thái độ của người đón khách cũng là một phần của sản phẩm.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Lớp học hằng tuần là hoạt động lặp lại. Buổi khai trương có mục đích riêng, chỉ làm một lần và phải được thiết kế riêng. **Số người không quyết định** việc có phải sự kiện hay không.\n\n## 2. Ai tham gia vào một sự kiện?\n\n| Bên tham gia | Họ cần gì? |\n| :--- | :--- |\n| Chủ sự kiện (khách hàng của đơn vị tổ chức) | Đạt mục tiêu, đúng ngân sách |\n| Đơn vị tổ chức | Yêu cầu rõ ràng, quyết định kịp lúc |\n| Khách tham dự | Trải nghiệm đáng thời gian và tiền bỏ ra |\n| Nhà tài trợ | Được đúng nhóm người nhìn thấy và nhớ đến |\n| Nhà cung cấp, chủ địa điểm | Thông tin sớm, thanh toán đúng hẹn |\n| Cơ quan quản lý | An toàn, trật tự, đúng pháp luật |\n| Cộng đồng xung quanh | Ít ồn, ít kẹt xe, sạch sẽ sau khi xong |\n\nTrước khi làm bất cứ việc gì, hãy hỏi: **ai trả tiền, ai đến dự và ai bị ảnh hưởng?** Ba nhóm này thường khác nhau.\n\n## 3. Phân loại sự kiện\n\nCó nhiều cách phân loại. Mỗi cách giúp trả lời một câu hỏi khác nhau.\n\n| Cách phân loại | Các nhóm | Giúp quyết định điều gì |\n| :--- | :--- | :--- |\n| Theo mục đích | Kinh doanh, văn hóa nghệ thuật, thể thao, giáo dục, gây quỹ, cá nhân | Cách đo thành công |\n| Theo quy mô | Nhỏ, địa phương, lớn, siêu sự kiện như Olympic | Nhân lực, an toàn, thủ tục |\n| Theo hình thức | Trực tiếp, trực tuyến, kết hợp | Kỹ thuật và địa điểm |\n| Theo đối tượng | Nội bộ, khách mời, mở cho công chúng | Kiểm soát ra vào, truyền thông |\n\nTrong kinh doanh, bạn sẽ gặp cụm từ **MICE**: họp (meetings), du lịch khen thưởng (incentives), hội nghị (conferences) và triển lãm (exhibitions). Khách MICE thường đi theo đoàn và cần nhiều dịch vụ, nên nhiều địa phương muốn thu hút.\n\n> [!EXAMPLE] Ví dụ 1: Một thương hiệu, ba loại sự kiện\n> **Hãng sữa hạt muốn ra mắt vị mới.**\n> **Phương án A, họp báo 50 khách, chi 60 triệu đồng:** mỗi khách 1.200.000 đồng. Hợp nếu cần tin bài và uy tín.\n> **Phương án B, phát mẫu thử ở ba siêu thị, 3.000 người, chi 90 triệu đồng:** mỗi người 30.000 đồng. Hợp nếu cần nhiều người biết vị.\n> **Phương án C, lớp pha chế 40 người, chi 32 triệu đồng:** mỗi người 800.000 đồng. Hợp nếu cần người dùng chia sẻ sâu.\n> **Chi phí mỗi người của A cao gấp 40 lần B**, nhưng không vì thế mà A tệ. Ba phương án phục vụ ba mục đích khác nhau.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=aqzcKlm1oeQ",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i01_art2",
      "moduleId": "evt_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Một sự kiện đi qua những bước nào?",
      "summary": "Nắm quy trình năm giai đoạn và các yếu tố bên trong, bên ngoài ảnh hưởng đến sự kiện.",
      "contentText": "> Câu hỏi của bài: **sự kiện kéo dài 4 giờ. Vì sao người làm nghề nói họ đã làm việc 3 tháng?**\n\nHọc xong bài này, bạn kể được các bước của quy trình và chỉ ra yếu tố có thể làm thay đổi kế hoạch *(CLO1, CLO2)*.\n\n## 1. Quy trình năm giai đoạn\n\n1. **Khởi đầu:** làm rõ mục đích, khách tham dự, ngân sách và xem có nên làm hay không.\n2. **Lập kế hoạch:** chọn chủ đề, chương trình, địa điểm, ngân sách, truyền thông, hậu cần. Đây là nội dung Chương 2.\n3. **Chuẩn bị:** lập ban tổ chức, xin phép, ký hợp đồng, viết kịch bản, mời khách, tập dượt. Đây là nội dung Chương 3.\n4. **Diễn ra:** dàn dựng, đón khách, điều hành theo kịch bản, xử lý sự cố.\n5. **Kết thúc:** bế mạc, tiễn khách, tháo dỡ, quyết toán, báo cáo. Đây là nội dung Chương 4.\n\nĐó là câu trả lời cho câu hỏi đầu bài: khách chỉ thấy giai đoạn 4. Càng về sau, việc sửa một quyết định càng tốn kém. Đổi chủ đề ở tuần đầu chỉ mất một buổi họp. Đổi chủ đề khi đã in xong mọi thứ thì mất cả tiền in và thời gian.\n\n> [!EXAMPLE] Ví dụ 1: Đổi ý lúc nào thì rẻ? (số liệu giả định)\n> **Tình huống:** chủ sự kiện muốn đổi địa điểm.\n> **Còn 8 tuần, chưa đặt cọc:** mất 1 ngày công khảo sát, khoảng 500 nghìn đồng.\n> **Còn 4 tuần, đã cọc 30% của 40 triệu đồng:** mất cọc 12 triệu đồng.\n> **Còn 1 tuần, đã in thiệp và bảng chỉ dẫn 9 triệu đồng, mất cọc 50%:** mất 20 + 9 = 29 triệu đồng, chưa kể phải báo lại cho từng khách.\n> **Bài học:** hãy chốt mục đích, ngày và địa điểm **trước**, chốt màu hoa sau.\n\n## 2. Yếu tố bên ngoài\n\n- **Pháp luật:** một số hoạt động phải thông báo hoặc xin chấp thuận trước. Bài 3.2 nói rõ hơn.\n- **Kinh tế:** khi khách dè dặt chi tiêu, vé khó bán và nhà tài trợ cắt ngân sách.\n- **Văn hóa, xã hội:** ngày kiêng kỵ, màu sắc, cách xưng hô, món ăn, tôn giáo của khách.\n- **Tự nhiên:** mưa, nắng nóng, bão. Sự kiện ngoài trời luôn cần phương án trong nhà hoặc ngày dự phòng.\n- **Công nghệ:** bán vé qua mạng, soát vé bằng mã QR, phát trực tiếp.\n- **Đối thủ và lịch chung:** trùng ngày với kỳ thi, trận bóng lớn hoặc sự kiện khác cùng nhóm khách.\n\n## 3. Yếu tố bên trong\n\n- **Mục tiêu có rõ không.** Mục tiêu mờ khiến mọi quyết định thành tranh cãi về sở thích.\n- **Ngân sách và thời điểm có tiền.** Tài trợ hứa 100 triệu đồng nhưng chuyển sau sự kiện thì không trả được tiền cọc.\n- **Con người:** kinh nghiệm, số lượng, ai có quyền quyết định.\n- **Thời gian chuẩn bị:** ngắn thì phải làm đơn giản lại, không phải làm nhanh hơn mọi thứ.\n\n> [!EXAMPLE] Ví dụ 2: Chấm điểm yếu tố ảnh hưởng\n> **Hội sách trao tay của một câu lạc bộ sinh viên**, tổ chức ngoài trời vào tháng 9. Nhóm chấm khả năng xảy ra và mức tác động, mỗi mục từ 1 đến 5.\n> **Mưa lớn:** 4 × 5 = 20.\n> **Trùng lịch thi:** 2 × 5 = 10.\n> **Nhà sách đối tác rút lui:** 2 × 4 = 8.\n> **Thiếu người trông gian hàng:** 3 × 2 = 6.\n> **Quyết định:** xử lý mưa trước, bằng cách giữ chỗ nhà thi đấu làm phương án hai. Kiểm tra lịch thi chỉ mất một cuộc gọi nên làm ngay trong ngày.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=7sJaTiV5Hjs",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i01_art3",
      "moduleId": "evt_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Sự kiện giúp gì cho marketing và cho xã hội?",
      "summary": "Thấy vị trí của sự kiện trong chiến lược marketing, lợi ích và cái giá xã hội.",
      "contentText": "> Câu hỏi của bài: **500 người đến dự rồi về. Doanh nghiệp được gì, khi quảng cáo cùng số tiền đến được 100.000 người?**\n\nHọc xong bài này, bạn giải thích được vì sao doanh nghiệp làm sự kiện và nhìn thấy cả lợi ích lẫn cái giá xã hội *(CLO1, CLO2)*.\n\n## 1. Sự kiện làm tốt điều gì trong marketing?\n\n- **Cho trải nghiệm trực tiếp:** chạm, nếm, thử, hỏi người thật.\n- **Có thời gian chú ý dài:** khách ở lại hàng giờ, còn quảng cáo chỉ có vài giây.\n- **Tạo quan hệ hai chiều:** nghe được câu hỏi và lời chê ngay tại chỗ.\n- **Tạo nội dung:** hình ảnh, câu chuyện dùng được cho nhiều tuần sau.\n- **Thu dữ liệu có đồng ý:** người đăng ký thật sự quan tâm.\n\nCách làm này thường được gọi là **marketing trải nghiệm**. Nó hợp nhất khi sản phẩm cần được thử mới hiểu, hoặc khi khách cần tin vào con người đứng sau.\n\nSự kiện **không** thay thế quảng cáo. Quảng cáo đưa người ta đến, sự kiện khiến họ nhớ, còn chăm sóc sau đó biến sự quan tâm thành quan hệ.\n\n| Mục tiêu marketing | Loại sự kiện hợp | Chỉ số nên theo dõi |\n| :--- | :--- | :--- |\n| Ra mắt sản phẩm | Lễ ra mắt, phát mẫu thử | Số người thử, số bài viết |\n| Tìm khách hàng | Hội thảo, triển lãm | Số liên hệ đủ điều kiện, tỷ lệ mua |\n| Giữ khách cũ | Tiệc tri ân, câu lạc bộ | Tỷ lệ mua lại |\n| Tuyển dụng, gắn kết | Ngày hội việc làm, sự kiện nội bộ | Số hồ sơ, mức gắn bó |\n\n> [!EXAMPLE] Ví dụ 1: So sánh sự kiện với quảng cáo (số liệu giả định)\n> **Cùng 50 triệu đồng** cho một khóa học tiếng Anh giá 6 triệu đồng, lãi góp 40%, tức 2,4 triệu đồng mỗi học viên.\n> **Quảng cáo:** 100.000 người thấy, 1% bấm vào là 1.000 người, 2% trong số đó đăng ký, tức 20 học viên. Lãi góp 48 triệu đồng.\n> **Buổi học thử:** 500 người đến, 8% đăng ký, tức 40 học viên. Lãi góp 96 triệu đồng.\n> **Nhưng** cần quảng cáo để có 500 người đến. Nếu tốn thêm 30 triệu đồng cho việc đó thì tổng chi là 80 triệu đồng, phần còn lại là 96 − 80 = 16 triệu đồng.\n> **Kết luận:** quảng cáo một mình lỗ 2 triệu đồng, còn hai công cụ đi cùng nhau thì có lãi.\n\nĐó là câu trả lời cho câu hỏi đầu bài: sự kiện đến với ít người hơn nhưng **thay đổi được nhiều hơn** ở mỗi người.\n\n## 2. Ý nghĩa xã hội\n\nSự kiện giúp giữ gìn văn hóa, gắn kết cộng đồng, gây quỹ, tạo việc làm và kéo khách đến địa phương. Hội làng, giải chạy vì người bệnh hay ngày hội hiến máu có giá trị không đo được chỉ bằng tiền.\n\nCái giá cũng có thật: kẹt xe, tiếng ồn, rác, giá phòng tăng, rủi ro an toàn. Người tổ chức có trách nhiệm giảm cái giá đó, không để người dân xung quanh gánh thay.\n\n> [!TIP] Góc nhìn Việt Nam\n> Nhóm nhạc BIGBANG diễn hai đêm 24 và 25/10/2026 tại sân Mỹ Đình, thu hút khoảng **90.000 lượt khán giả**. Hà Nội ước đón khoảng 220.000 lượt khách trong hai ngày 23 và 24/10, và tổng thu từ du lịch ước khoảng **750 tỷ đồng**. Hãy đọc con số này cẩn thận: đó là ước tính tổng thu du lịch của thành phố, gồm cả khách đến vì lý do khác. Đó không phải tiền bán vé, cũng không phải phần do riêng đêm diễn tạo ra.\n> Nguồn: [Một Thế Giới, tháng 10/2026](https://1thegioi.vn/concert-bigbang-750-ti-dong-va-cau-chuyen-cong-nghiep-van-hoa-260573.html) và [Thể thao & Văn hóa, tháng 12/2026](https://thethaovanhoa.vn/bai-1-concert-viet-2026-tu-nhung-san-khau-van-nguoi-den-he-sinh-thai-kinh-te-am-nhac-20261222154554398.htm)\n\n> [!EXAMPLE] Ví dụ 2: Tính phần tăng thêm cho địa phương (số liệu giả định)\n> **Một thị trấn** bình thường đón 4.000 khách mỗi cuối tuần. Cuối tuần có lễ hội đón 10.000 khách.\n> **Khách tăng thêm:** 10.000 − 4.000 = 6.000 người.\n> **Mỗi khách chi** trung bình 500 nghìn đồng, nên phần tăng thêm là 6.000 × 500 nghìn = 3 tỷ đồng.\n> **Trừ chi phí công** cho vệ sinh, an ninh và sửa đường: 400 triệu đồng. Còn 2,6 tỷ đồng.\n> **Nếu báo cáo ghi 5 tỷ đồng** (10.000 × 500 nghìn) thì đã tính cả những khách vẫn đến dù không có lễ hội.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nghĩ sự kiện phải đông người.** Điều quyết định là mục đích và tính một lần, không phải số người.\n> **Nhầm quy trình với chương trình.** Quy trình là các giai đoạn làm việc của ban tổ chức. Chương trình là thứ khách trải qua trong ngày.\n> **Lấy tổng số khách làm tác động.** Phải trừ những người vẫn đến dù không có sự kiện.\n> **Coi sự kiện thay thế quảng cáo.** Chúng hỗ trợ nhau.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Sự kiện chi 45 triệu đồng cho 300 khách. Chi phí mỗi khách là bao nhiêu? Con số đó có đủ để nói sự kiện đắt hay rẻ không?\n2. Hội thảo có 200 người dự, 15% mua hàng, lãi góp mỗi đơn 900 nghìn đồng, tổng chi 20 triệu đồng. Lãi hay lỗ bao nhiêu?\n3. Tìm một sự kiện ở nơi bạn sống trong 3 tháng qua. Ai trả tiền, ai đến dự và ai bị ảnh hưởng?\n\n*Đáp án: (1) 45 triệu chia 300 = 150.000 đồng. Chưa đủ, phải so với mục đích. (2) 200 × 15% = 30 đơn, 30 × 900 nghìn = 27 triệu đồng, lãi 7 triệu đồng. (3) Câu mở, hãy nêu đủ ba nhóm.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Project Management and Event Planning, mục 8.2: các thành phần của sự kiện](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/8-2-event-components/).\n- [Project Management and Event Planning, mục 1.5: vòng đời dự án](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/1-5-life-cycle/).",
      "config": {},
      "estimatedMinutes": 24,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i01_fc",
      "moduleId": "evt_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tổng quan về tổ chức sự kiện (7 thẻ)",
      "summary": "Ghi nhớ khái niệm, đặc điểm, cách phân loại, quy trình và vai trò của sự kiện.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "evt_fc01_1",
            "front": "Sự kiện là gì?",
            "back": "Hoạt động được lên kế hoạch, diễn ra ở nơi và thời gian xác định, đưa một nhóm người đến với nhau vì một mục đích cụ thể."
          },
          {
            "id": "evt_fc01_2",
            "front": "Bốn đặc điểm của sự kiện?",
            "back": "Chỉ diễn ra một lần theo cách đó, có thời hạn cứng, làm ra và tiêu dùng cùng lúc, phụ thuộc vào con người."
          },
          {
            "id": "evt_fc01_3",
            "front": "MICE là viết tắt của gì?",
            "back": "Họp, du lịch khen thưởng, hội nghị và triển lãm."
          },
          {
            "id": "evt_fc01_4",
            "front": "Năm giai đoạn của quy trình tổ chức sự kiện?",
            "back": "Khởi đầu, lập kế hoạch, chuẩn bị, diễn ra và kết thúc."
          },
          {
            "id": "evt_fc01_5",
            "front": "Vì sao nên chốt ngày và địa điểm sớm?",
            "back": "Vì càng về sau, thay đổi càng tốn kém do đã đặt cọc, in ấn và mời khách."
          },
          {
            "id": "evt_fc01_6",
            "front": "Sự kiện làm tốt điều gì hơn quảng cáo?",
            "back": "Cho trải nghiệm trực tiếp, thời gian chú ý dài và quan hệ hai chiều."
          },
          {
            "id": "evt_fc01_7",
            "front": "Tính lượng khách do sự kiện mang lại thế nào?",
            "back": "Lấy số khách khi có sự kiện trừ số khách vẫn đến khi không có sự kiện."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i01_quiz",
      "moduleId": "evt_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan về tổ chức sự kiện (8 câu • 12 phút)",
      "summary": "Kiểm tra khái niệm, phân loại, quy trình, yếu tố ảnh hưởng và vai trò của sự kiện.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "evt_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Điều nào giúp phân biệt một sự kiện với một hoạt động thường ngày?",
            "options": [
              {
                "id": "a",
                "text": "Có trên 100 người dự"
              },
              {
                "id": "b",
                "text": "Có mục đích riêng, thời gian và địa điểm xác định, được thiết kế riêng"
              },
              {
                "id": "c",
                "text": "Có bán vé"
              },
              {
                "id": "d",
                "text": "Diễn ra ngoài trời"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Quy mô, vé và nơi tổ chức có thể thay đổi. Mục đích riêng và tính một lần mới là điểm phân biệt.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "evt_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Việc viết kịch bản, ký hợp đồng và tập dượt thuộc giai đoạn nào?",
            "options": [
              {
                "id": "a",
                "text": "Khởi đầu"
              },
              {
                "id": "b",
                "text": "Diễn ra"
              },
              {
                "id": "c",
                "text": "Kết thúc"
              },
              {
                "id": "d",
                "text": "Chuẩn bị"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Giai đoạn chuẩn bị biến kế hoạch thành các việc đã sẵn sàng cho ngày diễn ra.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "evt_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Phân loại sự kiện theo mục đích giúp quyết định điều gì trước tiên?",
            "options": [
              {
                "id": "a",
                "text": "Cách đo thành công"
              },
              {
                "id": "b",
                "text": "Màu sắc trang trí"
              },
              {
                "id": "c",
                "text": "Số nhà vệ sinh"
              },
              {
                "id": "d",
                "text": "Loại micro"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mục đích khác nhau thì thước đo khác nhau, ví dụ gây quỹ đo bằng tiền quyên góp, ra mắt đo bằng số người thử.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "evt_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Một thị trấn bình thường đón 3.000 khách mỗi cuối tuần. Cuối tuần có lễ hội đón 7.500 khách, mỗi người chi 400 nghìn đồng. Phần chi tiêu tăng thêm là:",
            "options": [
              {
                "id": "a",
                "text": "3 tỷ đồng"
              },
              {
                "id": "b",
                "text": "1,2 tỷ đồng"
              },
              {
                "id": "c",
                "text": "1,8 tỷ đồng"
              },
              {
                "id": "d",
                "text": "4,2 tỷ đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "7.500 − 3.000 = 4.500 khách. 4.500 × 400 nghìn = 1,8 tỷ đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "evt_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Buổi học thử có 250 người dự, 12% đăng ký, lãi góp mỗi người 2 triệu đồng, tổng chi 45 triệu đồng. Kết quả là:",
            "options": [
              {
                "id": "a",
                "text": "Lỗ 15 triệu đồng"
              },
              {
                "id": "b",
                "text": "Lãi 15 triệu đồng"
              },
              {
                "id": "c",
                "text": "Lãi 60 triệu đồng"
              },
              {
                "id": "d",
                "text": "Hòa vốn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "250 × 12% = 30 người. 30 × 2 = 60 triệu đồng, trừ 45 còn 15 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "evt_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm muốn tổ chức hội sách ngoài trời vào mùa mưa. Thông tin nào cần thu thập trước?",
            "options": [
              {
                "id": "a",
                "text": "Mẫu áo của ban tổ chức"
              },
              {
                "id": "b",
                "text": "Tên người dẫn chương trình"
              },
              {
                "id": "c",
                "text": "Kiểu chữ trên áp phích"
              },
              {
                "id": "d",
                "text": "Khả năng mưa và địa điểm trong nhà có thể thay thế"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mưa vừa dễ xảy ra vừa tác động lớn, nên quyết định cả địa điểm lẫn ngày.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "evt_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Tài trợ hứa 80 triệu đồng nhưng chỉ chuyển sau khi sự kiện kết thúc. Rủi ro chính là gì?",
            "options": [
              {
                "id": "a",
                "text": "Không có tiền để đặt cọc và trả trước cho nhà cung cấp"
              },
              {
                "id": "b",
                "text": "Khách không biết tên nhà tài trợ"
              },
              {
                "id": "c",
                "text": "Sự kiện bị đổi chủ đề"
              },
              {
                "id": "d",
                "text": "Phải in thêm thiệp mời"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tổng ngân sách đủ nhưng thời điểm có tiền không khớp với thời điểm phải chi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "evt_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Báo cáo ghi \"sự kiện tạo ra 750 tỷ đồng\" trong khi nguồn ghi đó là tổng thu du lịch của cả thành phố. Cách hiểu đúng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đó là tiền bán vé"
              },
              {
                "id": "b",
                "text": "Đó là lợi nhuận của ban tổ chức"
              },
              {
                "id": "c",
                "text": "Con số gồm cả khách đến vì lý do khác nên không phải tác động riêng của sự kiện"
              },
              {
                "id": "d",
                "text": "Con số đó chắc chắn sai"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tổng thu trong thời gian có sự kiện không bằng phần tăng thêm do sự kiện mang lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=Pz04xtY80w4",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i02_art",
      "moduleId": "evt_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Có nên làm sự kiện này không?",
      "summary": "Nghiên cứu chủ sự kiện, khách, đối thủ, nguồn lực và kết luận về tính khả thi.",
      "contentText": "> Câu hỏi của bài: **sếp nói \"làm một sự kiện thật hoành tráng cho tôi\". Bạn nên hỏi gì trước khi gật đầu?**\n\nHọc xong bài này, bạn thu thập được thông tin cần thiết và đưa ra được kết luận nên làm, nên sửa hay nên dừng *(CLO1, CLO2, CLO3)*.\n\n## 1. Làm rõ yêu cầu bằng 5W1H\n\n| Câu hỏi | Cần làm rõ |\n| :--- | :--- |\n| Why, vì sao? | Sau sự kiện, điều gì phải khác đi? |\n| Who, ai? | Ai đến dự, ai quyết định, ai trả tiền? |\n| What, cái gì? | Loại sự kiện, nội dung chính |\n| When, khi nào? | Ngày, giờ, thời gian chuẩn bị |\n| Where, ở đâu? | Khu vực, trong nhà hay ngoài trời |\n| How, thế nào? | Ngân sách, nguồn lực, điều cấm kỵ |\n\nHãy hỏi **vì sao** trước tiên. \"Hoành tráng\" là cảm nhận. \"300 đại lý hiểu chính sách mới và 60% ký đơn trong tuần\" là mục tiêu.\n\n**Mục tiêu tốt** có năm phần, thường nhớ bằng chữ **SMART**: cụ thể, đo được, đạt được, liên quan và có thời hạn.\n\n## 2. Nghiên cứu những gì?\n\n- **Chủ sự kiện:** ngành nghề, phong cách, bài học từ sự kiện trước, người có quyền duyệt cuối cùng.\n- **Khách tham dự:** tuổi, sở thích, giờ rảnh, cách di chuyển, chế độ ăn, nhu cầu hỗ trợ khi đi lại.\n- **Sự kiện tương tự:** giá vé, số khách, lời khen và lời chê.\n- **Nguồn lực:** tiền, người, thời gian, quan hệ.\n- **Bối cảnh:** luật, thời tiết, lịch thi, ngày lễ, tin thời sự.\n\n**Nguồn thông tin:** báo cáo có sẵn, phỏng vấn vài người trong nhóm khách, khảo sát ngắn, đi dự một sự kiện tương tự. Hãy ghi lại nguồn và ngày thu thập.\n\n> [!EXAMPLE] Ví dụ 1: Đọc một khảo sát nhỏ\n> **Câu lạc bộ** hỏi 120 sinh viên về hội sách trao tay.\n> **Quan tâm:** 78 người, tức 65%.\n> **Nói chắc chắn sẽ đến:** 36 người, tức 30%.\n> **Chọn giờ chiều:** 72 người, tức 60%.\n> **Trường có 2.000 sinh viên.** Nếu lấy 30% thì được 600 người. Nhưng nhiều người nói sẽ đến rồi không đến. Nhóm giả định hai phần ba đến thật: 600 × 2 chia 3 = 400 khách.\n> **Kế hoạch dùng 400 khách**, tổ chức buổi chiều, và ghi rõ hai phần ba là giả định cần kiểm tra bằng số đăng ký.\n\n## 3. Đánh giá tính khả thi\n\nHãy xét năm mặt: **thị trường** (có đủ người muốn đến không), **tài chính** (có đủ tiền không), **kỹ thuật và hậu cần** (có làm được không), **pháp lý và an toàn** (có được phép không) và **thời gian** (có kịp không).\n\nBảng **SWOT** giúp gom kết quả: điểm mạnh, điểm yếu, cơ hội và thách thức. Bảng chỉ có ích khi dẫn đến một quyết định.\n\n> [!EXAMPLE] Ví dụ 2: Chấm điểm khả thi cho hai phương án\n> **Trọng số:** thị trường 30%, tài chính 25%, kỹ thuật 15%, pháp lý và an toàn 15%, thời gian 15%.\n> **Phương án A, đêm nhạc ngoài trời** được 9, 4, 5, 4, 4 điểm: 2,7 + 1,0 + 0,75 + 0,6 + 0,6 = 5,65.\n> **Phương án B, hội sách buổi chiều** được 7, 8, 8, 8, 8 điểm: 2,1 + 2,0 + 1,2 + 1,2 + 1,2 = 7,7.\n> **Chọn B.** Đêm nhạc hút khách hơn nhưng thiếu tiền, thiếu thời gian và khó về thủ tục.\n> **Quy tắc bổ sung:** nếu mặt pháp lý và an toàn dưới 3 điểm thì dừng, dù tổng điểm cao.\n\nĐó là câu trả lời cho câu hỏi đầu bài: hãy hỏi điều gì phải thay đổi sau sự kiện, rồi kiểm tra năm mặt khả thi. **Nói \"chưa nên làm\" kèm lý do** cũng là một kết quả có giá trị.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=ppfONdsOkWI",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i02_art2",
      "moduleId": "evt_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Chủ đề hay khác khẩu hiệu hay ở đâu?",
      "summary": "Đi từ mục đích đến chủ đề, ý tưởng chủ đạo và trải nghiệm nhất quán.",
      "contentText": "> Câu hỏi của bài: **nhóm chọn chủ đề \"Kết nối, Bứt phá, Vươn xa\". Vì sao không ai biết phải trang trí thế nào?**\n\nHọc xong bài này, bạn tạo được một chủ đề có thể nhìn thấy, nghe thấy và làm theo được *(CLO1, CLO2, CLO4)*.\n\n## 1. Bốn khái niệm dễ lẫn\n\n| Khái niệm | Trả lời câu hỏi | Ví dụ với hội sách |\n| :--- | :--- | :--- |\n| Mục đích | Vì sao làm? | Để sách cũ có người đọc tiếp |\n| Chủ đề | Sự kiện nói về điều gì? | Mỗi cuốn sách có hai cuộc đời |\n| Ý tưởng chủ đạo (concept) | Khách sẽ trải qua điều gì? | Bưu điện của những cuốn sách |\n| Khẩu hiệu | Câu nào để nhớ và mời gọi? | \"Gửi sách đi, nhận chuyện về\" |\n\nChủ đề \"Kết nối, Bứt phá, Vươn xa\" gồm ba từ trừu tượng, dùng cho sự kiện nào cũng được. Vì vậy nó không giúp ai chọn màu, chọn nhạc hay chọn trò chơi. Đó là câu trả lời cho câu hỏi đầu bài.\n\n## 2. Từ mục đích đến ý tưởng\n\n1. **Viết mục đích** bằng một câu, bắt đầu bằng \"Để khách…\".\n2. **Tìm điều khách quan tâm** từ phần nghiên cứu.\n3. **Nghĩ nhiều ý tưởng**, chưa phê bình. Có thể dùng câu hỏi: nếu sự kiện là một nơi, một chuyến đi hoặc một món ăn thì là gì?\n4. **Chọn bằng tiêu chí** đã thống nhất từ trước.\n5. **Thử nghiệm:** kể ý tưởng trong 30 giây cho 5 người thuộc nhóm khách. Nếu họ kể lại được thì ý tưởng đủ rõ.\n\nNgười dẫn dắt hội họp Priya Parker, trong video của bài, khuyên bắt đầu bằng mục đích thật của buổi gặp, sau đó mới đến khăn trải bàn. Mục đích rõ cũng giúp quyết định **không** làm gì và **không** mời ai.\n\n## 3. Đưa ý tưởng vào năm giác quan\n\n| Điểm khách gặp | Với ý tưởng \"bưu điện sách\" |\n| :--- | :--- |\n| Lời mời | Tấm bưu thiếp có tem |\n| Cổng vào | Quầy \"nhận bưu phẩm\", đóng dấu lên tay |\n| Hoạt động chính | Gói sách, viết thư cho người đọc tiếp theo |\n| Âm thanh, mùi hương | Tiếng đóng dấu, nhạc nhẹ, mùi trà |\n| Quà ra về | Một cuốn sách có thư của người lạ |\n\nMọi chi tiết cùng nói một ý thì khách nhớ được, kể lại được và nhóm không phải tranh cãi từng món.\n\n> [!EXAMPLE] Ví dụ 1: Chọn ý tưởng bằng điểm số\n> **Tiêu chí:** hợp mục đích 40%, hợp khách 25%, làm được với ngân sách 25%, khác biệt 10%.\n> **\"Bưu điện sách\"** được 9, 8, 8, 9 điểm: 3,6 + 2,0 + 2,0 + 0,9 = 8,5.\n> **\"Phiên chợ xưa\"** được 6, 8, 7, 5 điểm: 2,4 + 2,0 + 1,75 + 0,5 = 6,65.\n> **\"Thư viện tương lai\"** được 7, 7, 3, 8 điểm: 2,8 + 1,75 + 0,75 + 0,8 = 6,1.\n> **Chọn \"Bưu điện sách\".** \"Thư viện tương lai\" nghe hay nhưng cần màn hình lớn, vượt quá ngân sách.\n\n> [!EXAMPLE] Ví dụ 2: Cùng ngân sách 6 triệu đồng cho trang trí\n> **Cách 1:** mua 20 món rời, mỗi món 300 nghìn đồng, không món nào liên quan nhau.\n> **Cách 2:** dồn 4 triệu đồng cho cổng \"bưu điện\" để chụp ảnh và 2 triệu đồng cho 400 con tem, mỗi con 5.000 đồng.\n> **Kết quả mong đợi:** ở cách 2, khách nào cũng cầm một con tem và đi qua một cổng dễ nhớ.\n> **Bài học:** tập trung vào ít điểm chạm, nhưng điểm nào cũng nói đúng ý.\n\n## 4. Kiểm tra trước khi chốt\n\n- Chủ đề có xúc phạm văn hóa, tôn giáo hoặc nhóm người nào không?\n- Có dùng hình ảnh, nhân vật, bài hát của người khác khi chưa được phép không?\n- Tên và biểu trưng có trùng với sự kiện khác không?\n- Khách lớn tuổi, trẻ em, người khuyết tật có tham gia được không?",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=b3B24wl3gCQ",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i02_art3",
      "moduleId": "evt_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Biến ý tưởng thành chương trình và kế hoạch tổng thể",
      "summary": "Thiết kế chương trình theo nhịp, chọn ngày giờ và viết kế hoạch tổng thể.",
      "contentText": "> Câu hỏi của bài: **chương trình có sáu bài phát biểu liền nhau. Làm sao giữ khách ở lại mà không làm mất lòng ai?**\n\nHọc xong bài này, bạn xếp được chương trình hợp lý và viết được bản kế hoạch để cả nhóm cùng làm *(CLO2, CLO3, CLO4)*.\n\n## 1. Thiết kế chương trình\n\nMột chương trình tốt có **nhịp**: mở đầu tạo chú ý, phần giữa thay đổi giữa nghe và làm, có một **cao trào** và một kết thúc đáng nhớ.\n\n- **Đặt nội dung quan trọng** khi khách tỉnh táo nhất, tránh ngay sau bữa ăn.\n- **Thay đổi hoạt động** đều đặn: nói, xem, làm, nói chuyện.\n- **Chừa thời gian đệm** cho việc đi lại, lên sân khấu, trễ giờ.\n- **Có giờ nghỉ thật.** Khách thường gặp gỡ nhau nhiều nhất trong giờ nghỉ.\n\n> [!EXAMPLE] Ví dụ 1: Sửa một chương trình 150 phút\n> **Bản cũ:** 6 bài phát biểu, mỗi bài 15 phút, tức 90 phút. Văn nghệ 20 phút, trao quà 20 phút, hỏi đáp 20 phút. Tổng 150 phút, không có phút nào dự phòng.\n> **Thực tế:** mỗi bài phát biểu trễ 3 phút thì trễ 18 phút, và phần hỏi đáp gần như mất hẳn.\n> **Bản mới:** 2 bài phát biểu 10 phút (20), tọa đàm chung cho bốn người còn lại (35), hoạt động tương tác (30), nghỉ và giao lưu (20), trao quà (15), hỏi đáp (15). Tổng 135 phút, còn **15 phút đệm**, tức 10%.\n> **Bốn vị khách** vẫn được nói và được giới thiệu trang trọng.\n\nĐó là câu trả lời cho câu hỏi đầu bài: gộp các bài phát biểu thành tọa đàm có người dẫn, và giải thích cho từng vị vì sao cách này giúp họ được lắng nghe hơn.\n\n## 2. Chọn ngày và giờ\n\nHãy lập danh sách ngày **không được**: lịch thi, ngày lễ, sự kiện lớn khác, ngày kiêng kỵ của khách, mùa mưa bão. Sau đó mới chọn trong những ngày còn lại. Nên có thêm một ngày dự phòng nếu tổ chức ngoài trời.\n\n## 3. Kế hoạch tổng thể gồm gì?\n\n1. **Tóm tắt:** tên, ngày, nơi, số khách, mục tiêu.\n2. **Chủ đề và ý tưởng chủ đạo.**\n3. **Chương trình** theo giờ.\n4. **Cơ cấu ban tổ chức** và người chịu trách nhiệm.\n5. **Các mốc thời gian** từ hôm nay đến khi quyết toán.\n6. **Ngân sách** và nguồn thu.\n7. **Truyền thông và tài trợ.**\n8. **Hậu cần:** địa điểm, thiết bị, ăn uống, đi lại.\n9. **Rủi ro** và phương án dự phòng.\n10. **Cách đo kết quả.**\n\nMỗi việc cần đủ ba thứ: **ai làm, làm xong lúc nào, thế nào là xong**. \"Lo phần in ấn\" chưa phải một việc. \"Bạn Hà nhận 400 con tem đã in trước 17 giờ ngày 10\" là một việc.\n\n> [!EXAMPLE] Ví dụ 2: Lập mốc bằng cách đi lùi\n> **Hội sách diễn ra ngày 20/9.** In tem mất 5 ngày, duyệt mẫu mất 2 ngày, thiết kế mất 4 ngày, nhóm muốn nhận trước 5 ngày để kiểm tra.\n> **Nhận hàng:** 20 − 5 = ngày 15/9.\n> **Gửi in:** 15 − 5 = ngày 10/9.\n> **Gửi mẫu để duyệt:** 10 − 2 = ngày 8/9.\n> **Bắt đầu thiết kế:** 8 − 4 = ngày 4/9.\n> **Nếu hôm nay là ngày 6/9** thì đã trễ 2 ngày. Nhóm phải chọn: in nhanh hơn, thiết kế đơn giản hơn hoặc nhận hàng sát ngày hơn.\n\n> [!TIP] Góc nhìn Việt Nam\n> Thị trường đông lên khiến việc nghiên cứu lịch và khách càng quan trọng. Theo báo cáo của RMIT Việt Nam được báo chí dẫn lại, năm 2025 cả nước có **hơn 800 sự kiện âm nhạc**, và riêng nền tảng Ticketbox bán hơn 1 triệu vé concert và lễ hội. Cùng lúc, có chương trình bán hết rất nhanh: chặng Hưng Yên ngày 5 và 6/12/2026 của \"Anh trai vượt ngàn chông gai\" hết 35.000 vé đặt sớm sau 27 phút. Đừng lấy trường hợp đó làm dự báo cho sự kiện của bạn. Hãy hỏi chính nhóm khách của bạn.\n> Nguồn: [Báo Tin tức, tháng 11/2026](https://baotintuc.vn/suc-song-cua-concert-viet-bai-2-bien-suc-hut-thanh-gia-tri-kinh-te-post1404145.html)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm mục đích với chủ đề.** Mục đích là lý do làm, chủ đề là điều sự kiện nói đến.\n> **Coi số người nói \"sẽ đến\" là số khách thật.** Phải trừ phần không đến và ghi rõ giả định.\n> **Lập chương trình kín từng phút.** Không có thời gian đệm thì trễ một phần sẽ kéo trễ tất cả.\n> **Viết SWOT mà không ra quyết định.** Bảng phân tích phải dẫn đến một lựa chọn.\n\n## Bài tập và tự kiểm tra cuối phần\n\n1. Khảo sát 80 người, 28 người nói chắc chắn đến. Nhóm khách có 1.500 người, giả định 60% số đó đến thật. Dự kiến bao nhiêu khách?\n2. Phương án được 8, 6, 7 điểm, trọng số 50%, 30%, 20%. Tổng điểm là bao nhiêu?\n3. Viết mục đích, chủ đề và ý tưởng chủ đạo cho một buổi chào tân sinh viên, mỗi mục một câu.\n\n*Đáp án: (1) 28 chia 80 = 35%, 1.500 × 35% × 60% = 315 khách. (2) 4,0 + 1,8 + 1,4 = 7,2. (3) Câu mở, ý tưởng phải giúp người khác hình dung khách sẽ trải qua điều gì.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Project Management and Event Planning, mục 8.5: chủ đề sự kiện](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/8-5-event-themes/).\n- [Project Management and Event Planning, mục 3.2: giai đoạn khởi đầu dự án](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/3-2-initiation/).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i02_fc",
      "moduleId": "evt_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2, phần 1: Nghiên cứu, chủ đề và chương trình (7 thẻ)",
      "summary": "Ghi nhớ 5W1H, tính khả thi, chủ đề, ý tưởng chủ đạo và kế hoạch tổng thể.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "evt_fc02_1",
            "front": "5W1H gồm những câu hỏi nào?",
            "back": "Vì sao, ai, cái gì, khi nào, ở đâu và thế nào."
          },
          {
            "id": "evt_fc02_2",
            "front": "Mục tiêu SMART có những phần nào?",
            "back": "Cụ thể, đo được, đạt được, liên quan và có thời hạn."
          },
          {
            "id": "evt_fc02_3",
            "front": "Năm mặt cần xét khi đánh giá tính khả thi?",
            "back": "Thị trường, tài chính, kỹ thuật và hậu cần, pháp lý và an toàn, thời gian."
          },
          {
            "id": "evt_fc02_4",
            "front": "Chủ đề khác ý tưởng chủ đạo thế nào?",
            "back": "Chủ đề là điều sự kiện nói đến. Ý tưởng chủ đạo cho biết khách sẽ trải qua điều gì."
          },
          {
            "id": "evt_fc02_5",
            "front": "Vì sao chương trình cần thời gian đệm?",
            "back": "Để một phần bị trễ không kéo trễ tất cả các phần sau."
          },
          {
            "id": "evt_fc02_6",
            "front": "Một việc trong kế hoạch cần đủ ba thứ gì?",
            "back": "Ai làm, làm xong lúc nào và thế nào là xong."
          },
          {
            "id": "evt_fc02_7",
            "front": "Lập mốc bằng cách đi lùi là gì?",
            "back": "Bắt đầu từ ngày diễn ra rồi trừ thời gian của từng việc để biết phải bắt đầu khi nào."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i02_quiz",
      "moduleId": "evt_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2, phần 1: Nghiên cứu, chủ đề và chương trình (8 câu • 14 phút)",
      "summary": "Kiểm tra cách nghiên cứu, đánh giá khả thi, chọn chủ đề và lập chương trình.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "evt_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Câu hỏi nào nên được làm rõ trước tiên với chủ sự kiện?",
            "options": [
              {
                "id": "a",
                "text": "Màu chủ đạo là gì?"
              },
              {
                "id": "b",
                "text": "Mời ca sĩ nào?"
              },
              {
                "id": "c",
                "text": "Vì sao cần tổ chức, sau đó điều gì phải thay đổi?"
              },
              {
                "id": "d",
                "text": "In bao nhiêu áp phích?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mục đích quyết định khách, nội dung, ngân sách và cách đo kết quả.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu nào viết tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Tạo một đêm thật đáng nhớ"
              },
              {
                "id": "b",
                "text": "60% trong 300 đại lý ký đơn hàng trong 7 ngày sau hội nghị"
              },
              {
                "id": "c",
                "text": "Có nhiều người đến dự"
              },
              {
                "id": "d",
                "text": "Thương hiệu được yêu thích hơn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mục tiêu này nêu rõ đối tượng, mức cần đạt và thời hạn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát 200 người, 50 người nói chắc chắn đến. Nhóm khách có 1.200 người, giả định 70% số đó đến thật. Dự kiến số khách là:",
            "options": [
              {
                "id": "a",
                "text": "300"
              },
              {
                "id": "b",
                "text": "840"
              },
              {
                "id": "c",
                "text": "250"
              },
              {
                "id": "d",
                "text": "210"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "50 chia 200 = 25%. 1.200 × 25% = 300, rồi 300 × 70% = 210 khách.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Phương án được 7, 8, 6, 9 điểm với trọng số 40%, 30%, 20%, 10%. Tổng điểm là:",
            "options": [
              {
                "id": "a",
                "text": "7,3"
              },
              {
                "id": "b",
                "text": "7,5"
              },
              {
                "id": "c",
                "text": "6,9"
              },
              {
                "id": "d",
                "text": "8,0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "2,8 + 2,4 + 1,2 + 0,9 = 7,3.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Ý tưởng nào là ý tưởng chủ đạo giúp cả nhóm biết phải làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Vươn tầm cao mới"
              },
              {
                "id": "b",
                "text": "Đoàn kết và phát triển"
              },
              {
                "id": "c",
                "text": "Khách đi qua một \"chuyến tàu đêm\" với bốn toa, mỗi toa một trải nghiệm"
              },
              {
                "id": "d",
                "text": "Tổ chức vào thứ bảy"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ý tưởng này cho biết khách sẽ trải qua điều gì, nên có thể thiết kế cổng, vé, âm thanh và hoạt động.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Bốn vị khách đều muốn phát biểu 20 phút, chương trình chỉ còn 40 phút. Cách nào vừa giữ nhịp vừa giữ quan hệ?",
            "options": [
              {
                "id": "a",
                "text": "Cắt tên hai vị mà không báo"
              },
              {
                "id": "b",
                "text": "Để cả bốn vị nói, khách tự về nếu chán"
              },
              {
                "id": "c",
                "text": "Rút ngắn giờ nghỉ còn 0 phút"
              },
              {
                "id": "d",
                "text": "Trao đổi trước và mời bốn vị cùng dự một tọa đàm có người dẫn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Báo trước và giải thích lý do giúp giữ quan hệ, còn tọa đàm giữ được nhịp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Sự kiện ngày 25. In mất 6 ngày, duyệt mất 2 ngày, thiết kế mất 5 ngày, muốn nhận hàng trước 4 ngày. Phải bắt đầu thiết kế ngày nào?",
            "options": [
              {
                "id": "a",
                "text": "Ngày 12"
              },
              {
                "id": "b",
                "text": "Ngày 8"
              },
              {
                "id": "c",
                "text": "Ngày 14"
              },
              {
                "id": "d",
                "text": "Ngày 10"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "25 − 4 = 21, 21 − 6 = 15, 15 − 2 = 13, 13 − 5 = ngày 8.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn chưa từng tổ chức hội sách. Cách tự học nào hữu ích nhất trước khi lập kế hoạch?",
            "options": [
              {
                "id": "a",
                "text": "Đi dự một hội sách, quan sát, hỏi người tổ chức và ghi lại bài học"
              },
              {
                "id": "b",
                "text": "Chép kế hoạch của sự kiện khác rồi đổi tên"
              },
              {
                "id": "c",
                "text": "Chờ giảng viên giao mẫu"
              },
              {
                "id": "d",
                "text": "Hỏi AI rồi dùng ngay không kiểm tra"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quan sát thực tế và hỏi người có kinh nghiệm giúp bạn hiểu lý do phía sau từng quyết định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=zjvDXG2trYY",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i03_art",
      "moduleId": "evt_m03",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Lập ngân sách để không vỡ kế hoạch",
      "summary": "Phân loại chi phí, tính điểm hòa vốn, dự phòng và dòng tiền của sự kiện.",
      "contentText": "> Câu hỏi của bài: **ngân sách trên giấy còn dư 10 triệu đồng. Vì sao bốn tuần trước ngày diễn ra, nhóm lại không có tiền trả cọc?**\n\nHọc xong bài này, bạn lập được bảng dự toán, tính được điểm hòa vốn và nhìn ra lúc nào thiếu tiền *(CLO2, CLO4)*.\n\n## 1. Hai loại chi phí\n\n- **Chi phí cố định** không đổi dù khách đông hay ít: thuê hội trường, sân khấu, người dẫn chương trình.\n- **Chi phí biến đổi** tăng theo số khách: suất ăn, quà, thẻ đeo.\n\nPhân biệt hai loại này giúp trả lời câu hỏi: thêm 50 khách thì tốn thêm bao nhiêu?\n\n## 2. Các bước lập dự toán\n\n1. **Liệt kê hạng mục** theo nhóm: địa điểm, kỹ thuật, ăn uống, nhân lực, truyền thông, giấy phép và bảo hiểm, quà tặng.\n2. **Xin báo giá** từ hai đến ba nơi cho hạng mục lớn. Hỏi rõ giá đã gồm thuế giá trị gia tăng, vận chuyển, lắp đặt và tháo dỡ chưa.\n3. **Ghi đủ bốn cột:** số lượng, đơn giá, thành tiền, căn cứ.\n4. **Thêm khoản dự phòng**, thường khoảng 5 đến 15% tùy mức rủi ro.\n5. **Liệt kê nguồn thu** và ghi mức chắc chắn của từng nguồn.\n\n> [!EXAMPLE] Ví dụ 1: Dự toán buổi hội thảo 200 khách (số liệu giả định)\n> **Cố định:** hội trường 12 triệu, âm thanh và màn hình 9 triệu, trang trí 6 triệu, truyền thông 5 triệu đồng. Cộng 32 triệu đồng.\n> **Biến đổi:** ăn nhẹ 45 nghìn, tài liệu 20 nghìn, thẻ đeo 5 nghìn đồng. Cộng 70 nghìn đồng mỗi khách, 200 khách là 14 triệu đồng.\n> **Tổng trước dự phòng:** 32 + 14 = 46 triệu đồng.\n> **Dự phòng 10%:** 4,6 triệu đồng.\n> **Tổng dự toán:** 50,6 triệu đồng, tức khoảng 253 nghìn đồng mỗi khách.\n\n## 3. Điểm hòa vốn\n\n**Điểm hòa vốn** là số vé cần bán để thu vừa bằng chi.\n\nSố vé hòa vốn = (chi phí cố định − tài trợ) ÷ (giá vé − chi phí biến đổi mỗi khách)\n\n> [!EXAMPLE] Ví dụ 2: Bán bao nhiêu vé thì đủ?\n> **Dùng số liệu ở Ví dụ 1**, coi khoản dự phòng 4,6 triệu đồng là chi phí cố định: 32 + 4,6 = 36,6 triệu đồng.\n> **Tài trợ bằng tiền:** 15 triệu đồng. Phần còn thiếu: 21,6 triệu đồng.\n> **Giá vé 190 nghìn đồng**, mỗi vé góp 190 − 70 = 120 nghìn đồng.\n> **Điểm hòa vốn:** 21.600 ÷ 120 = 180 vé, tức 90% của 200 chỗ.\n> **Nhận xét:** quá sát. Nếu chỉ bán được 150 vé thì thiếu 30 × 120 nghìn = 3,6 triệu đồng.\n> **Ba hướng sửa:** tìm thêm tài trợ, giảm chi phí cố định hoặc tăng giá vé nếu khảo sát cho thấy khách chấp nhận.\n\n## 4. Dòng tiền\n\nNgân sách cho biết **tổng** có đủ không. **Dòng tiền** cho biết **từng tuần** có đủ không. Đó là câu trả lời cho câu hỏi đầu bài: tiền tài trợ và tiền vé có thể về sau, còn tiền cọc phải trả trước.\n\n| Thời điểm | Thu | Chi | Còn lại cộng dồn |\n| :--- | ---: | ---: | ---: |\n| Tuần −6 | 10 triệu | 6 triệu | 4 triệu |\n| Tuần −4 | 5 triệu | 12 triệu | −3 triệu |\n| Tuần −2 | 20 triệu | 10 triệu | 7 triệu |\n| Sau sự kiện | 15 triệu | 12 triệu | 10 triệu |\n\nCả kế hoạch dư 10 triệu đồng nhưng tuần −4 thiếu 3 triệu đồng. Cách xử lý là xin nhà tài trợ chuyển sớm một phần, chia nhỏ tiền cọc hoặc mở bán vé sớm hơn.",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=TGVDWPSdS1o",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i03_art2",
      "moduleId": "evt_m03",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Đưa khách và nhà tài trợ đến với sự kiện",
      "summary": "Lập kế hoạch truyền thông theo giai đoạn và xây dựng gói tài trợ có lợi cho cả hai bên.",
      "contentText": "> Câu hỏi của bài: **bạn gửi 50 thư xin tài trợ giống nhau và không ai trả lời. Thư thiếu điều gì?**\n\nHọc xong bài này, bạn lên được lịch truyền thông và viết được đề nghị tài trợ đáng để đọc *(CLO2, CLO3, CLO4)*.\n\n## 1. Truyền thông đi theo hành trình của khách\n\n| Giai đoạn | Khách cần gì? | Việc nên làm |\n| :--- | :--- | :--- |\n| Biết đến | Sự kiện này là gì? | Áp phích, video ngắn, trang sự kiện |\n| Cân nhắc | Có đáng đi không? | Chương trình, diễn giả, hình năm trước |\n| Đăng ký | Có dễ không? | Biểu mẫu ngắn, giá sớm, trả lời nhanh |\n| Trước ngày diễn ra | Đi thế nào, mang gì? | Tin nhắc, bản đồ, giờ mở cửa |\n| Trong lúc diễn ra | Có gì để chia sẻ? | Thẻ bắt đầu bằng #, góc chụp ảnh |\n| Sau sự kiện | Có gì tiếp theo? | Cảm ơn, ảnh, khảo sát, lời mời mới |\n\nMột thông điệp chính, nhiều cách thể hiện. Mọi bài đăng phải trả lời được: **ai nên đến, được gì, khi nào, ở đâu, đăng ký thế nào**.\n\n> [!EXAMPLE] Ví dụ 1: Đi lùi từ số khách cần có\n> **Mục tiêu:** 200 khách đến thật.\n> **Tỷ lệ đến trên số đăng ký**, dựa vào hai lần trước: 80%. Cần 200 ÷ 0,8 = 250 người đăng ký.\n> **Tỷ lệ đăng ký trên số người vào trang:** 10%. Cần 2.500 lượt vào trang.\n> **Nguồn dự kiến:** thư điện tử 600, câu lạc bộ bạn 500, mạng xã hội không trả tiền 400. Cộng 1.500 lượt.\n> **Còn thiếu 1.000 lượt.** Với giá 3.000 đồng mỗi lượt bấm, cần 3 triệu đồng quảng cáo.\n> **Theo dõi mỗi tuần.** Nếu tuần đầu chỉ đạt 5% thay vì 10%, hãy sửa trang đăng ký trước khi mua thêm quảng cáo.\n\n## 2. Tài trợ là trao đổi, không phải xin\n\nNhà tài trợ bỏ tiền, hiện vật hoặc dịch vụ để đổi lấy **quyền lợi**: gặp đúng nhóm khách, hình ảnh gắn với sự kiện, nơi giới thiệu sản phẩm, dữ liệu có đồng ý.\n\n- **Tài trợ bằng tiền:** linh hoạt nhất.\n- **Tài trợ bằng hiện vật:** nước uống, địa điểm, quà. Chỉ tính vào ngân sách khi món đó **thay cho một khoản đã định mua**.\n- **Bảo trợ truyền thông:** đổi lấy bài đăng, thời lượng.\n\nĐề nghị tài trợ nên dài một đến hai trang, gồm: sự kiện nói về gì, khách là ai và bao nhiêu, vì sao hợp với **chính công ty đó**, các gói quyền lợi, cách báo cáo kết quả và người liên hệ.\n\n> [!EXAMPLE] Ví dụ 2: Ba gói tài trợ và cách kiểm tra giá trị\n> **Gói Vàng 20 triệu đồng, một suất:** gian hàng ở cổng, 5 phút giới thiệu, tên trên mọi ấn phẩm.\n> **Gói Bạc 8 triệu đồng, hai suất:** gian hàng nhỏ, tên trên áp phích.\n> **Gói Đồng 3 triệu đồng, bốn suất:** quà trong túi tài liệu.\n> **Nếu bán hết:** 20 + 16 + 12 = 48 triệu đồng. **Dự báo thận trọng:** một Bạc và hai Đồng, tức 14 triệu đồng.\n> **Đứng ở phía nhà tài trợ gói Bạc:** gặp 200 khách, tức 8 triệu ÷ 200 = 40 nghìn đồng mỗi người. Con số này chỉ hợp lý nếu 200 người đó đúng là khách họ cần.\n\nĐó là câu trả lời cho câu hỏi đầu bài: thư thiếu **lý do dành riêng cho người nhận**. Mười thư viết kỹ thường có ích hơn 50 thư sao chép.\n\n## 3. Giữ lời với nhà tài trợ và khách\n\nHãy ghi quyền lợi vào thỏa thuận, chụp ảnh làm bằng chứng và gửi báo cáo sau sự kiện. Quảng cáo phải nói đúng sự thật: không ghi \"vé cuối cùng\" khi còn hàng trăm vé, không dùng hình nghệ sĩ chưa xác nhận. Khi xin số điện thoại của khách, hãy nói rõ dùng để làm gì và để họ tự chọn.\n\n> [!TIP] Góc nhìn Việt Nam\n> Hai đêm diễn BIGBANG tại Hà Nội tháng 10/2026 có một ngân hàng là đơn vị đồng tổ chức và tài trợ. Theo bài phân tích trên Znews, tài trợ chưa hẳn là phần thu lớn nhất của ngành: trong khoảng 25,2 tỷ USD doanh thu năm 2025 của tập đoàn Live Nation, **tài trợ và quảng cáo là khoảng 1,33 tỷ USD, tức hơn 5%**. Đó là số của một tập đoàn quốc tế, không phải của riêng đêm diễn này. Sự kiện nhỏ của sinh viên có thể ngược lại: tài trợ chiếm phần lớn vì vé rẻ hoặc miễn phí.\n> Nguồn: [Znews, tháng 10/2026](https://znews.vn/thay-gi-khi-tung-duong-noi-khong-co-tai-tro-concert-bigbang-cung-chat-vat-post1691769.html)",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=-SHUR17qYvo",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i03_art3",
      "moduleId": "evt_m03",
      "itemType": "ARTICLE",
      "title": "Bài 2.6: Hậu cần, phần khách chỉ thấy khi nó hỏng",
      "summary": "Chọn địa điểm, tính sức chứa, dòng người, thiết bị, ăn uống và vệ sinh.",
      "contentText": "> Câu hỏi của bài: **hội trường đủ 300 ghế, vậy vì sao 300 khách vẫn phải xếp hàng 40 phút mới vào được?**\n\nHọc xong bài này, bạn lập được kế hoạch hậu cần và tính trước chỗ dễ nghẽn *(CLO1, CLO2, CLO4)*.\n\n## 1. Chọn địa điểm\n\nHãy đi khảo sát **đúng giờ dự kiến tổ chức**. Lúc 18 giờ, con đường và bãi xe rất khác lúc 10 giờ sáng.\n\n- **Sức chứa** theo kiểu kê bàn ghế, đã trừ sân khấu, bàn kỹ thuật và lối đi.\n- **Lối thoát hiểm** không khóa, không bị che, đủ rộng.\n- **Điện:** công suất, ổ cắm, máy phát dự phòng.\n- **Tiếp cận:** đường dốc, thang máy, nhà vệ sinh cho người dùng xe lăn.\n- **Giao thông, chỗ đậu xe**, đường cho xe chở hàng.\n- **Điều khoản:** giờ được vào dàn dựng, giờ phải trả chỗ, mức cọc, điều kiện hủy.\n\nKhông tự ước lượng sức chứa an toàn. Hãy hỏi chủ địa điểm về **sức chứa được phép** và phương án thoát nạn đã có.\n\n## 2. Tính dòng người\n\nĐó là câu trả lời cho câu hỏi đầu bài: ghế cho biết bao nhiêu người **ngồi được**, còn cửa cho biết bao nhiêu người **vào được mỗi phút**.\n\n> [!EXAMPLE] Ví dụ 1: Cần mấy bàn đón khách?\n> **Tình huống:** 300 khách, 70% đến trong 30 phút cuối, tức 210 người.\n> **Mỗi khách** mất 40 giây để tìm tên và nhận thẻ. Một bàn phục vụ 60 ÷ 40 = 1,5 người mỗi phút, 30 phút được 45 người.\n> **Với 2 bàn:** 90 người vào được, còn 120 người đứng chờ khi chương trình bắt đầu. Hai bàn cần thêm 120 ÷ 3 = 40 phút nữa.\n> **Số bàn cần có:** 210 ÷ 45 = 4,67, làm tròn lên 5 bàn.\n> **Cách khác:** gửi mã QR trước, mỗi khách chỉ mất 15 giây. Một bàn được 120 người trong 30 phút, nên 2 bàn là đủ. Hãy thêm 1 bàn cho khách quên mã.\n\n## 3. Bảng kế hoạch hậu cần\n\n| Mảng | Câu hỏi cần trả lời |\n| :--- | :--- |\n| Thiết bị | Loại nào, mấy cái, ai vận hành, có dự phòng không? |\n| Ăn uống | Bao nhiêu suất, ai ăn chay, dị ứng, giữ an toàn thực phẩm thế nào? |\n| Đi lại, lưu trú | Ai đón khách mời, xe nào, đợi ở đâu? |\n| Vật phẩm | Nhận khi nào, để ở đâu, ai giữ? |\n| Vệ sinh | Mấy điểm rác, mấy nhà vệ sinh, ai dọn, dọn lúc nào? |\n| Y tế | Trạm ở đâu, bệnh viện gần nhất, xe cấp cứu vào lối nào? |\n\n> [!EXAMPLE] Ví dụ 2: Tính suất ăn và nước uống\n> **250 người đăng ký**, tỷ lệ đến 80%, tức 200 khách. Thêm 25 người trong ban tổ chức: 225 người.\n> **Dự phòng 5%:** 225 × 5% = 11,25, làm tròn lên 12 suất. Đặt 237 suất.\n> **Nếu đặt 275 suất** theo số đăng ký cộng ban tổ chức thì dư khoảng 50 suất. Với 45 nghìn đồng mỗi suất, lãng phí 2,25 triệu đồng.\n> **Nước:** ngoài trời 4 giờ, dự kiến 2 chai mỗi người: 450 chai. Có bình nước lớn để rót thêm thì giảm được chai nhựa.\n> **Món chay:** 15 người đăng ký ăn chay thì đặt 18 suất, vì vài người sẽ đổi ý.\n\n> [!TIP] Góc nhìn Việt Nam\n> Sau đêm khai mạc Lễ hội Pháo hoa Quốc tế Đà Nẵng 2026, đơn vị môi trường thu gom khoảng **33 tấn rác**. Họ huy động hơn 300 người, gần 80 nhà vệ sinh di động và hơn 300 thùng rác lớn. Dọn dẹp là một phần của kế hoạch hậu cần, có người, có thiết bị và có ngân sách, không phải việc \"xong rồi tính\".\n> Nguồn: [Cổng thông tin Đà Nẵng, năm 2026](https://danang.gov.vn/vi/web/dng/w/thu-gom-khoang-33-tan-rac-sau-dem-khai-mac-diff-2026)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm ngân sách với dòng tiền.** Tổng dư vẫn có thể thiếu tiền giữa chừng.\n> **Quên trừ chi phí biến đổi khi tính hòa vốn.** Mỗi vé chỉ góp phần chênh lệch giữa giá vé và chi phí cho khách đó.\n> **Cộng mọi hiện vật tài trợ vào ngân sách.** Chỉ tính món thay cho khoản đã định mua.\n> **Chỉ đếm ghế.** Phải tính cả tốc độ vào cửa và lối thoát.\n\n## Bài tập và tự kiểm tra cuối phần\n\n1. Chi phí cố định 30 triệu đồng, tài trợ 12 triệu đồng, giá vé 150 nghìn đồng, chi phí biến đổi 60 nghìn đồng mỗi khách. Hòa vốn ở bao nhiêu vé?\n2. Cần 120 khách đến thật, tỷ lệ đến là 75%. Cần bao nhiêu người đăng ký?\n3. 160 khách đến trong 20 phút, mỗi khách mất 30 giây ở bàn đón. Cần mấy bàn?\n\n*Đáp án: (1) 18 triệu ÷ 90 nghìn = 200 vé. (2) 120 ÷ 0,75 = 160 người. (3) Một bàn phục vụ 2 người mỗi phút, 20 phút được 40 người, nên cần 160 ÷ 40 = 4 bàn.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Project Management and Event Planning, mục 13.3: lập ngân sách sự kiện](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/13-3-creating-an-event-budget/).\n- [Project Management and Event Planning, mục 13.4: tài trợ sự kiện](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/13-4-event-sponsorship/).\n- [Project Management and Event Planning, mục 10.5: quảng bá sự kiện](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/10-5-promoting-your-event/).",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i03_fc",
      "moduleId": "evt_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2, phần 2: Ngân sách, truyền thông, tài trợ và hậu cần (7 thẻ)",
      "summary": "Ghi nhớ cách lập dự toán, điểm hòa vốn, gói tài trợ và kế hoạch hậu cần.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "evt_fc03_1",
            "front": "Chi phí cố định khác chi phí biến đổi thế nào?",
            "back": "Chi phí cố định không đổi theo số khách. Chi phí biến đổi tăng khi thêm khách."
          },
          {
            "id": "evt_fc03_2",
            "front": "Công thức tính số vé hòa vốn?",
            "back": "(Chi phí cố định trừ tài trợ) chia (giá vé trừ chi phí biến đổi mỗi khách)."
          },
          {
            "id": "evt_fc03_3",
            "front": "Ngân sách khác dòng tiền thế nào?",
            "back": "Ngân sách cho biết tổng có đủ không. Dòng tiền cho biết từng thời điểm có đủ không."
          },
          {
            "id": "evt_fc03_4",
            "front": "Khi nào tính hiện vật tài trợ vào ngân sách?",
            "back": "Khi hiện vật đó thay cho một khoản đã định mua."
          },
          {
            "id": "evt_fc03_5",
            "front": "Đề nghị tài trợ phải có điều gì để không bị bỏ qua?",
            "back": "Lý do sự kiện hợp với chính công ty nhận thư."
          },
          {
            "id": "evt_fc03_6",
            "front": "Vì sao phải khảo sát địa điểm đúng giờ tổ chức?",
            "back": "Vì giao thông, ánh sáng, tiếng ồn và chỗ đậu xe thay đổi theo giờ."
          },
          {
            "id": "evt_fc03_7",
            "front": "Số bàn đón khách tính thế nào?",
            "back": "Lấy số khách trong giờ cao điểm chia số khách một bàn phục vụ được trong thời gian đó, rồi làm tròn lên."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i03_quiz",
      "moduleId": "evt_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2, phần 2: Ngân sách, truyền thông, tài trợ và hậu cần (8 câu • 15 phút)",
      "summary": "Kiểm tra cách tính ngân sách, hòa vốn, nguồn khách và hậu cần.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "evt_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Khoản nào là chi phí biến đổi?",
            "options": [
              {
                "id": "a",
                "text": "Tiền thuê hội trường trọn gói"
              },
              {
                "id": "b",
                "text": "Thù lao người dẫn chương trình"
              },
              {
                "id": "c",
                "text": "Tiền thuê sân khấu"
              },
              {
                "id": "d",
                "text": "Suất ăn nhẹ của từng khách"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Suất ăn tăng theo số khách, còn ba khoản kia không đổi trong phạm vi hội trường đó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Chi phí cố định 45 triệu đồng, tài trợ 15 triệu đồng, giá vé 200 nghìn đồng, chi phí biến đổi 80 nghìn đồng mỗi khách. Số vé hòa vốn là:",
            "options": [
              {
                "id": "a",
                "text": "150"
              },
              {
                "id": "b",
                "text": "250"
              },
              {
                "id": "c",
                "text": "375"
              },
              {
                "id": "d",
                "text": "225"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "(45 − 15) triệu ÷ (200 − 80) nghìn = 30.000 ÷ 120 = 250 vé.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Cần 180 khách đến thật, tỷ lệ đến là 60%. Trang đăng ký chuyển đổi 12%. Cần bao nhiêu lượt vào trang?",
            "options": [
              {
                "id": "a",
                "text": "300"
              },
              {
                "id": "b",
                "text": "1.500"
              },
              {
                "id": "c",
                "text": "2.500"
              },
              {
                "id": "d",
                "text": "3.600"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "180 ÷ 0,6 = 300 người đăng ký. 300 ÷ 0,12 = 2.500 lượt.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Kế hoạch dư 8 triệu đồng nhưng tuần thứ ba thiếu 5 triệu đồng để trả cọc. Cách xử lý hợp lý nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Xin nhà tài trợ chuyển sớm một phần hoặc thương lượng chia nhỏ tiền cọc"
              },
              {
                "id": "b",
                "text": "Bỏ qua vì cuối cùng vẫn dư"
              },
              {
                "id": "c",
                "text": "Xóa khoản dự phòng khỏi bảng"
              },
              {
                "id": "d",
                "text": "Báo với khách rằng sự kiện bị hủy"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vấn đề nằm ở thời điểm có tiền, nên cần đổi thời điểm thu hoặc chi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Cách mở đầu nào trong thư mời tài trợ gửi hãng văn phòng phẩm có sức thuyết phục nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chúng em rất cần kinh phí, mong công ty giúp đỡ"
              },
              {
                "id": "b",
                "text": "400 sinh viên năm nhất sẽ mua đồ dùng học tập trong tháng này và họ đều đi qua gian hàng của quý công ty"
              },
              {
                "id": "c",
                "text": "Sự kiện của chúng em rất hoành tráng"
              },
              {
                "id": "d",
                "text": "Kính gửi quý doanh nghiệp, đây là thư mẫu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu này nêu đúng nhóm khách, số lượng và lợi ích riêng cho hãng văn phòng phẩm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "240 khách đến trong 30 phút, mỗi khách mất 45 giây ở bàn đón. Cần ít nhất mấy bàn để không ai phải chờ sau 30 phút?",
            "options": [
              {
                "id": "a",
                "text": "4"
              },
              {
                "id": "b",
                "text": "5"
              },
              {
                "id": "c",
                "text": "8"
              },
              {
                "id": "d",
                "text": "6"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Một bàn phục vụ 30 × 60 ÷ 45 = 40 khách. 240 ÷ 40 = 6 bàn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Hội trường nhận 300 khách theo giấy tờ, ban tổ chức muốn kê thêm 60 ghế vào lối đi. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Kê thêm vì khách đã đăng ký"
              },
              {
                "id": "b",
                "text": "Kê thêm nhưng dặn khách đi nhanh"
              },
              {
                "id": "c",
                "text": "Không kê, vì che lối thoát nạn và vượt sức chứa được phép"
              },
              {
                "id": "d",
                "text": "Khóa bớt một cửa để dễ kiểm soát"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Sức chứa và lối thoát là giới hạn an toàn, không phải điều để thương lượng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "evt_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Quyền lợi của nhà tài trợ nên được xử lý thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Ghi rõ trong thỏa thuận, chụp bằng chứng và báo cáo sau sự kiện"
              },
              {
                "id": "b",
                "text": "Hứa miệng cho nhanh"
              },
              {
                "id": "c",
                "text": "Chỉ nói khi họ hỏi"
              },
              {
                "id": "d",
                "text": "Tự thay đổi vào ngày diễn ra"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ghi rõ và báo cáo lại giúp tránh hiểu lầm và giữ quan hệ cho lần sau.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=tIxIfLfTCF0",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i04_art",
      "moduleId": "evt_m04",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Ai làm việc gì, và xong lúc nào?",
      "summary": "Lập ban tổ chức, chia việc, lập tiến độ và theo dõi đường găng.",
      "contentText": "> Câu hỏi của bài: **cả nhóm 12 người đều nói \"tôi tưởng bạn kia làm\". Làm sao để câu đó không xuất hiện nữa?**\n\nHọc xong bài này, bạn lập được ban tổ chức, chia việc rõ ràng và theo dõi được tiến độ *(CLO2, CLO3, CLO4)*.\n\n## 1. Cơ cấu ban tổ chức\n\n| Ban | Việc chính |\n| :--- | :--- |\n| Trưởng ban | Quyết định cuối cùng, làm việc với chủ sự kiện |\n| Nội dung, chương trình | Kịch bản, diễn giả, tiết mục |\n| Hậu cần, kỹ thuật | Địa điểm, thiết bị, ăn uống, vận chuyển |\n| Truyền thông | Bài đăng, hình ảnh, báo chí |\n| Đối ngoại, tài trợ | Nhà tài trợ, khách mời |\n| Tài chính | Dự toán, thu chi, chứng từ |\n| An toàn | Rủi ro, y tế, trật tự |\n\nNhóm nhỏ có thể một người lo hai ban, nhưng **tài chính nên tách khỏi người đi mua** để có người kiểm tra chéo.\n\n## 2. Chia nhỏ công việc\n\n**Bảng chia nhỏ công việc** (WBS) tách sự kiện thành các phần, rồi thành việc đủ nhỏ để một người chịu trách nhiệm. Sau đó dùng bảng **RACI** để ghi vai trò:\n\n- **R:** người làm.\n- **A:** người chịu trách nhiệm cuối cùng. Mỗi việc **chỉ có một A**.\n- **C:** người cần hỏi ý kiến trước.\n- **I:** người cần được báo tin.\n\n> [!EXAMPLE] Ví dụ 1: Bảng RACI cho ba việc\n> **In 400 con tem:** R là Hà, A là trưởng ban truyền thông, C là nội dung, I là tài chính.\n> **Đặt hội trường:** R là Nam, A là trưởng ban hậu cần, C là an toàn, I là mọi ban.\n> **Trả lời nhà tài trợ:** R và A đều là Vy, C là tài chính, I là trưởng ban.\n> **Kiểm tra:** mỗi dòng có đúng một A. Nếu một dòng có hai A thì khi trễ hạn, người này sẽ chờ người kia.\n\nĐó là câu trả lời cho câu hỏi đầu bài: mỗi việc có **một** tên người chịu trách nhiệm, một hạn chót và một nơi để cả nhóm cùng nhìn thấy.\n\n## 3. Lập tiến độ\n\n**Sơ đồ Gantt** vẽ mỗi việc thành một thanh theo thời gian. **Đường găng** là chuỗi việc nối tiếp dài nhất. Trễ một ngày trên đường găng là cả kế hoạch trễ một ngày.\n\n> [!EXAMPLE] Ví dụ 2: Tìm đường găng\n> **Chuỗi 1:** chốt địa điểm (5 ngày), thiết kế (6 ngày), duyệt (2 ngày), in (5 ngày). Tổng 18 ngày.\n> **Chuỗi 2:** chốt địa điểm (5 ngày), đặt thiết bị (3 ngày), khảo sát kỹ thuật (2 ngày). Tổng 10 ngày.\n> **Đường găng là chuỗi 1**, dài 18 ngày.\n> **Chuỗi 2 có thể trễ** tối đa 18 − 10 = 8 ngày mà không ảnh hưởng ngày hoàn thành.\n> **Nếu có thêm một người**, hãy đưa vào thiết kế. Đưa vào đặt thiết bị không giúp cả kế hoạch nhanh hơn.\n\nMỗi tuần hãy họp ngắn 15 phút, chỉ hỏi ba câu: việc gì đã xong, việc gì sắp trễ, ai cần giúp gì. Ghi lại quyết định và gửi cho cả nhóm trong ngày.\n\n## 4. Tập luyện và rà soát\n\nSơ đồ đẹp không thay được việc rà soát thật. Hãy đặt ít nhất ba mốc kiểm tra: **chốt kế hoạch**, **chốt số lượng với nhà cung cấp** và **tổng duyệt**. Sau mỗi mốc, thay đổi nào cũng phải có người duyệt.",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=yn_yuV3n5lY",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i04_art2",
      "moduleId": "evt_m04",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Thủ tục hành chính, hỏi sớm rẻ hơn sửa muộn",
      "summary": "Xác định loại thủ tục, thời hạn và việc cần hỏi về biểu diễn, hội thảo, tác quyền và an toàn.",
      "contentText": "> Câu hỏi của bài: **sự kiện nội bộ có hai tiết mục ca nhạc. Có phải xin phép không, và phải hỏi trước bao lâu?**\n\nHọc xong bài này, bạn lập được danh sách thủ tục cần kiểm tra và biết hỏi cơ quan nào *(CLO1, CLO2, CLO4)*.\n\nVideo của bài nói về giấy phép sự kiện tại **Hoa Kỳ**. Hãy xem để hiểu cách suy nghĩ, còn quy định thì áp dụng luật Việt Nam. Bài này là kiến thức nền, **không thay cho tư vấn pháp lý**. Quy định dưới đây được kiểm tra vào tháng 12/2026 và có thể thay đổi.\n\n## 1. Năm câu hỏi để tìm thủ tục\n\n1. **Có biểu diễn nghệ thuật không?** Có bán vé, có mở cho công chúng không?\n2. **Có phải hội nghị, hội thảo quốc tế không?**\n3. **Có dùng nơi công cộng**, vỉa hè, lòng đường, công viên không?\n4. **Có khuyến mại, quảng cáo ngoài trời, quay số trúng thưởng không?**\n5. **Có dùng nhạc, hình, phim của người khác không?**\n\nTrả lời \"có\" ở câu nào thì ghi cơ quan phụ trách, hồ sơ và thời hạn vào bảng tiến độ.\n\n## 2. Biểu diễn nghệ thuật\n\nTheo Nghị định 144/2020/NĐ-CP, đã được sửa đổi trong các năm 2025 và 2026, có hai nhóm chính:\n\n| Trường hợp | Thủ tục | Thời hạn nộp |\n| :--- | :--- | :--- |\n| Phục vụ nội bộ cơ quan, tổ chức, hoặc tại cơ sở du lịch, vui chơi, nhà hàng mà không bán vé | Thông báo | Ít nhất 5 ngày làm việc trước |\n| Các trường hợp còn lại, như đêm nhạc bán vé | Đề nghị chấp thuận | Ít nhất 7 ngày làm việc trước |\n\nĐó là câu trả lời cho câu hỏi đầu bài: chương trình phục vụ nội bộ thuộc nhóm **thông báo**, ít nhất 5 ngày làm việc trước. Hội nghị khách hàng có ca nhạc là trường hợp dễ gây tranh luận, vì khách không phải người trong cơ quan. Khi đó hãy **hỏi bằng văn bản** cơ quan văn hóa ở địa phương. Nhà nước cũng đang xem xét chuyển thêm thủ tục sang hình thức thông báo, nên phải kiểm tra lại quy định vào lúc bạn tổ chức.\n\n## 3. Hội nghị, hội thảo quốc tế\n\n[Quyết định 30/2026/QĐ-TTg](https://phamdolaw.com/giay-phep-to-chuc-hoi-thao-quoc-te/) có hiệu lực từ ngày 24/7/2026. Khi phải xin phép, cơ quan có thẩm quyền trả lời trong 9 ngày làm việc, hoặc 15 ngày nếu cần lấy ý kiến nơi khác. Một số trường hợp chỉ cần thông báo trước ít nhất 5 ngày làm việc. Sau khi kết thúc, đơn vị tổ chức báo cáo trong 15 ngày làm việc. Hội nghị khách hàng và họp nội bộ không thuộc quyết định này.\n\n> [!EXAMPLE] Ví dụ 1: Đi lùi theo ngày làm việc\n> **Đêm nhạc bán vé** diễn ra thứ bảy ngày 21. Tuần làm việc từ thứ hai đến thứ sáu, không có ngày lễ.\n> **Đếm lùi 7 ngày làm việc:** thứ sáu 20, thứ năm 19, thứ tư 18, thứ ba 17, thứ hai 16, thứ sáu 13, thứ năm 12.\n> **Hạn chót theo cách đếm này là thứ năm ngày 12**, không phải ngày 14 như khi trừ 7 ngày lịch.\n> **Kế hoạch an toàn:** nộp trước ít nhất ba tuần, vì hồ sơ thiếu phải bổ sung và vé chỉ nên mở bán khi đã được chấp thuận.\n\n## 4. Tác quyền, dữ liệu cá nhân và an toàn\n\n- **Âm nhạc:** mua đĩa hay có tài khoản nghe nhạc không có nghĩa là được phát tại sự kiện. Hãy xin phép người nắm quyền hoặc tổ chức đại diện.\n- **Hình ảnh khách:** báo trước nơi có chụp hình, xin đồng ý khi dùng để quảng cáo, đặc biệt với trẻ em.\n- **Phòng cháy, an ninh, y tế, thực phẩm:** hỏi chủ địa điểm và cơ quan địa phương về yêu cầu áp dụng cho quy mô của bạn.\n- **Thỏa thuận bằng văn bản** với nhà cung cấp, nghệ sĩ: phạm vi việc, giá, tiến độ trả tiền, điều kiện hủy và trường hợp bất khả kháng.\n\n> [!EXAMPLE] Ví dụ 2: Danh sách thủ tục cho hội sách sinh viên\n> **Biểu diễn:** ba bạn sinh viên đánh đàn, không bán vé, trong trường. Hỏi phòng phụ trách sinh viên, nơi này sẽ xác định có phải gửi thông báo không.\n> **Nhạc:** dùng hai bài của người khác. Bạn Vy hỏi về tác quyền trước 4 tuần.\n> **Địa điểm:** sân trường, cần văn bản đồng ý, sơ đồ gian hàng và phương án điện.\n> **Đồ ăn:** một gian bán nước. Xin giấy tờ về an toàn thực phẩm của người bán.\n> **Kết quả:** bốn dòng, mỗi dòng có một người phụ trách, một hạn chót và nơi lưu văn bản.\n\n> [!TIP] Góc nhìn Việt Nam\n> Tiền bản quyền âm nhạc là khoản có thật trong ngân sách. Trung tâm Bảo vệ quyền tác giả âm nhạc Việt Nam (VCPMC) thu khoảng **424 tỷ đồng** năm 2025, tăng 8%, trong đó mảng biểu diễn và chương trình trực tiếp tăng 202%. Từ năm 2026, Nghị định 341/2025/NĐ-CP quy định mức phạt với việc sử dụng tác phẩm khi chưa được phép.\n> Nguồn: [Thể thao & Văn hóa, tháng 1/2026](https://thethaovanhoa.vn/thu-hon-424-ty-dong-tien-ban-quyen-am-nhac-viet-nam-nam-2025-20260112154822694.htm), [Dân trí, tháng 7/2026](https://dantri.com.vn/giai-tri/cuc-ban-quyen-de-nghi-chi-mot-dau-moi-thu-tien-ban-quyen-am-nhac-20260715162239269.htm) và [THƯ VIỆN PHÁP LUẬT, tháng 4/2026](https://thuvienphapluat.vn/chinh-sach-phap-luat-moi/vn/ho-tro-phap-luat/chinh-sach-moi/109793/to-chuc-bieu-dien-nghe-thuat-cap-nhat-quy-dinh-moi-nhat)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=L1dSnS3emNg",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i04_art3",
      "moduleId": "evt_m04",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Kịch bản, lịch trình sản xuất và khách mời",
      "summary": "Viết ba loại tài liệu điều hành, mời và chăm sóc khách, tổng duyệt.",
      "contentText": "> Câu hỏi của bài: **người dẫn chương trình có kịch bản rất hay. Vì sao nhạc vẫn bật sai và khách mời vẫn lên nhầm lúc?**\n\nHọc xong bài này, bạn viết được kịch bản điều hành, lịch trình sản xuất và quy trình đón khách *(CLO3, CLO4)*.\n\n## 1. Ba tài liệu, ba người đọc\n\n| Tài liệu | Dành cho ai? | Nội dung |\n| :--- | :--- | :--- |\n| Chương trình | Khách | Giờ và tên các phần |\n| Kịch bản dẫn | Người dẫn chương trình | Lời nói, tên và chức danh đúng, cách phát âm |\n| Kịch bản điều hành | Cả ê-kíp | Từng phút: ai làm gì, âm thanh, ánh sáng, màn hình, đạo cụ |\n\n**Lịch trình sản xuất** rộng hơn: bắt đầu từ lúc xe hàng đến cho đến khi trả lại mặt bằng.\n\nĐó là câu trả lời cho câu hỏi đầu bài: người dẫn có kịch bản, nhưng người bật nhạc và người đón khách mời thì không. Cả ê-kíp phải dùng **chung một bản**, ghi rõ số phiên bản và giờ cập nhật.\n\n> [!EXAMPLE] Ví dụ 1: Một đoạn kịch bản điều hành\n> **08:55, 5 phút:** video chào. Màn hình chạy tệp 01, đèn khán phòng giảm, Hà đưa hai khách mời vào cánh gà trái.\n> **09:00, 3 phút:** người dẫn chào. Micro 1 mở, nhạc nền tắt dần trong 5 giây.\n> **09:03, 7 phút:** đại diện ban tổ chức phát biểu. Micro ở bục mở, màn hình tệp 02, đồng hồ đếm ngược 7 phút.\n> **09:10, 2 phút:** chuyển sân khấu. Hai bạn kê bốn ghế, người dẫn đọc câu đố lấp khoảng trống.\n> **Kiểm tra:** 5 + 3 + 7 + 2 = 17 phút. Bắt đầu 08:55 nên phần tiếp theo vào lúc 09:12.\n\n## 2. Lịch trình sản xuất\n\nHãy đi lùi từ giờ mở cửa: thiết bị nặng vào trước, trang trí nhẹ vào sau, thử âm thanh khi phòng đã yên.\n\n> [!EXAMPLE] Ví dụ 2: Sáng ngày diễn ra\n> **Mở cửa đón khách lúc 08:30.** Tổng duyệt 60 phút, nghỉ và dọn 30 phút, thử âm thanh 45 phút, lắp sân khấu 120 phút, dỡ hàng 30 phút.\n> **Tổng thời gian:** 60 + 30 + 45 + 120 + 30 = 285 phút, tức 4 giờ 45 phút.\n> **Giờ xe hàng phải đến:** 08:30 trừ 4 giờ 45 phút = 03:45 sáng.\n> **Quyết định:** không hợp lý và không an toàn cho người làm. Nhóm xin vào lắp sân khấu từ chiều hôm trước, sáng chỉ còn 45 + 60 + 30 = 135 phút, bắt đầu lúc 06:15.\n> **Chi phí thêm** cho buổi chiều phải ghi vào ngân sách ngay.\n\n## 3. Khách mời\n\n- **Lập danh sách theo nhóm:** khách danh dự, diễn giả, nhà tài trợ, báo chí, khách thường.\n- **Thư mời** ghi đủ: vì sao mời họ, thời gian, nơi, vai trò của họ, trang phục, chỗ đậu xe, người liên hệ, hạn trả lời.\n- **Theo dõi trả lời** bằng một bảng chung. Trước ngày diễn ra vài ngày, hãy gọi xác nhận với khách quan trọng.\n- **Kiểm tra tên và chức danh** bằng cách hỏi chính người đó hoặc trợ lý. Đọc sai tên là lỗi khách nhớ rất lâu.\n- **Sơ đồ chỗ ngồi**, người đón riêng, lối đi riêng nếu cần.\n- **Phương án thay thế** khi diễn giả đến trễ hoặc vắng.\n\n## 4. Tổng duyệt\n\nCó hai kiểu: **đi qua kịch bản** quanh bàn để tìm chỗ vô lý, và **tổng duyệt kỹ thuật** tại chỗ với âm thanh, ánh sáng thật. Hãy tập kỹ các **điểm chuyển**: ai ra, ai vào, micro nào mở. Lỗi thường nằm ở đó, không nằm trong bài phát biểu.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Hai người cùng chịu trách nhiệm cuối cùng.** Mỗi việc chỉ có một A trong bảng RACI.\n> **Nhầm chương trình với kịch bản điều hành.** Chương trình cho khách, kịch bản điều hành cho ê-kíp.\n> **Đếm ngày lịch thay cho ngày làm việc.** Thủ tục hành chính thường tính theo ngày làm việc.\n> **Dồn người vào việc không nằm trên đường găng.** Ngày hoàn thành không đổi.\n\n## Bài tập và tự kiểm tra cuối phần\n\n1. Chuỗi A gồm các việc 4, 3 và 6 ngày. Chuỗi B gồm 5 và 4 ngày, làm song song với A. Đường găng dài bao nhiêu và chuỗi B được trễ mấy ngày?\n2. Mở cửa lúc 13:00. Tổng duyệt 45 phút, thử âm thanh 30 phút, lắp đặt 90 phút, nghỉ 30 phút. Phải bắt đầu lúc mấy giờ?\n3. Viết danh sách thủ tục cần hỏi cho một đêm nhạc gây quỹ có bán vé tại nhà văn hóa.\n\n*Đáp án: (1) A dài 13 ngày là đường găng, B dài 9 ngày nên được trễ 4 ngày. (2) 45 + 30 + 90 + 30 = 195 phút, tức 3 giờ 15 phút, bắt đầu lúc 09:45. (3) Câu mở, cần có chấp thuận biểu diễn, tác quyền, địa điểm, an toàn và thuế, chứng từ của tiền vé.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Project Management and Event Planning, mục 3.10: bảng chia nhỏ công việc](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/3-10-work-breakdown-structures/).\n- [Project Management and Event Planning, mục 8.4: tài liệu của sự kiện](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/8-4-event-documents/).",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i04_fc",
      "moduleId": "evt_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3, phần 1: Ban tổ chức, thủ tục, kịch bản và khách mời (7 thẻ)",
      "summary": "Ghi nhớ RACI, đường găng, thủ tục hành chính và các tài liệu điều hành.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "evt_fc04_1",
            "front": "Bốn chữ trong RACI là gì?",
            "back": "R là người làm, A là người chịu trách nhiệm cuối cùng, C là người cần hỏi ý kiến, I là người cần được báo tin."
          },
          {
            "id": "evt_fc04_2",
            "front": "Đường găng là gì?",
            "back": "Chuỗi việc nối tiếp dài nhất. Trễ một ngày ở đó thì cả kế hoạch trễ một ngày."
          },
          {
            "id": "evt_fc04_3",
            "front": "Biểu diễn phục vụ nội bộ cần thủ tục gì?",
            "back": "Thông báo ít nhất 5 ngày làm việc trước, theo quy định kiểm tra tháng 12/2026."
          },
          {
            "id": "evt_fc04_4",
            "front": "Đêm nhạc bán vé cần thủ tục gì?",
            "back": "Đề nghị chấp thuận, nộp ít nhất 7 ngày làm việc trước, theo quy định kiểm tra tháng 12/2026."
          },
          {
            "id": "evt_fc04_5",
            "front": "Chương trình khác kịch bản điều hành thế nào?",
            "back": "Chương trình dành cho khách. Kịch bản điều hành ghi từng phút việc của cả ê-kíp."
          },
          {
            "id": "evt_fc04_6",
            "front": "Lịch trình sản xuất bao gồm khoảng thời gian nào?",
            "back": "Từ lúc xe hàng đến cho đến khi trả lại mặt bằng."
          },
          {
            "id": "evt_fc04_7",
            "front": "Khi tổng duyệt nên tập kỹ phần nào nhất?",
            "back": "Các điểm chuyển giữa hai phần, nơi có người ra, người vào và đổi thiết bị."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i04_quiz",
      "moduleId": "evt_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3, phần 1: Ban tổ chức, thủ tục, kịch bản và khách mời (8 câu • 15 phút)",
      "summary": "Kiểm tra cách chia việc, lập tiến độ, thủ tục, kịch bản và mời khách.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "evt_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong bảng RACI, mỗi việc nên có mấy chữ A?",
            "options": [
              {
                "id": "a",
                "text": "Không có"
              },
              {
                "id": "b",
                "text": "Một"
              },
              {
                "id": "c",
                "text": "Hai"
              },
              {
                "id": "d",
                "text": "Bằng số thành viên"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Một người chịu trách nhiệm cuối cùng giúp tránh tình trạng người này chờ người kia.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Chuỗi 1 gồm các việc 3, 5 và 4 ngày. Chuỗi 2 gồm 6 và 2 ngày, làm song song. Phát biểu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Đường găng dài 8 ngày"
              },
              {
                "id": "b",
                "text": "Đường găng dài 20 ngày"
              },
              {
                "id": "c",
                "text": "Đường găng dài 12 ngày, chuỗi 2 được trễ tối đa 4 ngày"
              },
              {
                "id": "d",
                "text": "Chuỗi 2 không được trễ ngày nào"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chuỗi 1 dài 3 + 5 + 4 = 12 ngày. Chuỗi 2 dài 8 ngày, chênh 4 ngày.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Đêm nhạc bán vé cho công chúng tại Việt Nam, theo quy định được kiểm tra tháng 12/2026, thuộc nhóm nào?",
            "options": [
              {
                "id": "a",
                "text": "Không cần làm gì"
              },
              {
                "id": "b",
                "text": "Chỉ cần đăng lên mạng xã hội"
              },
              {
                "id": "c",
                "text": "Chỉ cần thông báo cho hàng xóm"
              },
              {
                "id": "d",
                "text": "Phải đề nghị cơ quan có thẩm quyền chấp thuận"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Biểu diễn bán vé không thuộc nhóm chỉ cần thông báo, nên phải nộp hồ sơ đề nghị chấp thuận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Nhạc bật sai, khách mời lên nhầm lúc dù người dẫn có kịch bản đầy đủ. Nguyên nhân dễ nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Ê-kíp không có chung một kịch bản điều hành"
              },
              {
                "id": "b",
                "text": "Khách đến quá đông"
              },
              {
                "id": "c",
                "text": "Người dẫn nói quá hay"
              },
              {
                "id": "d",
                "text": "Chương trình in sai màu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kịch bản dẫn chỉ có lời nói. Kỹ thuật và người đón khách cần bản ghi từng phút việc của họ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Mở cửa lúc 18:00. Tổng duyệt 60 phút, thử âm thanh 45 phút, lắp đặt 120 phút, nghỉ và dọn 30 phút. Phải bắt đầu lắp đặt lúc nào?",
            "options": [
              {
                "id": "a",
                "text": "14:15"
              },
              {
                "id": "b",
                "text": "13:45"
              },
              {
                "id": "c",
                "text": "13:15"
              },
              {
                "id": "d",
                "text": "14:45"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "60 + 45 + 120 + 30 = 255 phút, tức 4 giờ 15 phút. 18:00 trừ 4 giờ 15 phút là 13:45.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Diễn giả chưa xác nhận dù đã nhận thư mời một tuần. Nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "In tên họ lên áp phích"
              },
              {
                "id": "b",
                "text": "Mời người khác mà không báo"
              },
              {
                "id": "c",
                "text": "Gọi điện lịch sự để xác nhận, đồng thời chuẩn bị người thay thế"
              },
              {
                "id": "d",
                "text": "Chờ đến ngày diễn ra"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Liên hệ trực tiếp giữ được quan hệ, còn phương án thay thế bảo vệ chương trình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm có tài khoản nghe nhạc trả phí và muốn mở nhạc tại lễ hội. Kết luận nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Được mở vì đã trả tiền"
              },
              {
                "id": "b",
                "text": "Được mở nếu âm lượng nhỏ"
              },
              {
                "id": "c",
                "text": "Được mở nếu ghi tên ca sĩ"
              },
              {
                "id": "d",
                "text": "Phải hỏi và xin phép người nắm quyền hoặc tổ chức đại diện"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tài khoản cá nhân là để nghe riêng, không phải giấy phép phát tại sự kiện.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Cách nào chắc chắn nhất để ghi đúng tên và chức danh của khách mời?",
            "options": [
              {
                "id": "a",
                "text": "Hỏi chính người đó hoặc trợ lý của họ"
              },
              {
                "id": "b",
                "text": "Đoán theo thư điện tử"
              },
              {
                "id": "c",
                "text": "Chép từ một bài báo cũ"
              },
              {
                "id": "d",
                "text": "Hỏi AI rồi in ngay"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chức danh thay đổi thường xuyên, nên hãy lấy từ chính người được mời.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=slaVh9b4SGA",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i05_art",
      "moduleId": "evt_m05",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Chuẩn bị người và vật cho ngày diễn ra",
      "summary": "Tính nhân lực, tuyển và tập huấn tình nguyện viên, kiểm soát thiết bị và nhà cung cấp.",
      "contentText": "> Câu hỏi của bài: **có 30 tình nguyện viên mà quầy đón khách vẫn vắng người lúc 8 giờ. Lỗi ở số lượng hay ở cách sắp xếp?**\n\nHọc xong bài này, bạn tính được số người cần có, chuẩn bị cho họ và kiểm soát được vật tư *(CLO3, CLO4, CLO5)*.\n\n## 1. Tính nhân lực theo vị trí và theo ca\n\nĐừng bắt đầu bằng \"cần khoảng 30 bạn\". Hãy bắt đầu bằng **bản đồ vị trí**: cổng, bàn đón, khán phòng, cánh gà, kho, lối thoát, khu ăn uống. Với mỗi vị trí, ghi giờ cần người, số người và kỹ năng.\n\n> [!EXAMPLE] Ví dụ 1: Từ vị trí ra số người\n> **Bàn đón:** 5 người, từ 07:30 đến 09:30, tức 10 giờ công.\n> **Khán phòng:** 4 người, từ 08:00 đến 12:00, tức 16 giờ công.\n> **Hậu trường:** 3 người, từ 07:00 đến 12:00, tức 15 giờ công.\n> **Dọn dẹp:** 6 người, từ 12:00 đến 14:00, tức 12 giờ công.\n> **Tổng:** 53 giờ công. Nếu mỗi bạn làm tối đa 5 giờ thì ít nhất cần 53 ÷ 5 = 10,6, tức 11 bạn.\n> **Nhưng lúc 8:30** cần cùng lúc 5 + 4 + 3 = 12 bạn. Con số quyết định là **12**, không phải 11.\n> **Dự phòng 15%:** 12 × 15% = 1,8, tức thêm 2 bạn. Tuyển 14 bạn.\n\nĐó là câu trả lời cho câu hỏi đầu bài: 30 người là quá đủ, nhưng chưa ai được giao **vị trí, giờ có mặt và người thay ca**.\n\n## 2. Tuyển, tập huấn và chăm sóc\n\n1. **Mô tả việc thật:** giờ, chỗ đứng, việc nặng hay nhẹ, quyền lợi.\n2. **Chọn theo sở trường:** người thích nói chuyện ở bàn đón, người cẩn thận ở kho.\n3. **Tập huấn tại chỗ:** đi một vòng, chỉ lối thoát hiểm, trạm y tế, nhà vệ sinh.\n4. **Phát thẻ nhỏ:** sơ đồ, giờ ca, ba câu hỏi khách hay hỏi, số điện thoại trưởng ca.\n5. **Chăm sóc:** nước, bữa ăn, giờ nghỉ, chỗ để đồ, lời cảm ơn.\n\nTình nguyện viên không phải lao động miễn phí làm mọi việc. Việc điện, leo cao, bảo vệ, sơ cứu phải do người có chuyên môn làm. Với người được trả công, hãy ghi rõ công việc, thù lao và thời gian bằng văn bản.\n\n## 3. Chuẩn bị hậu cần cho ngày diễn ra\n\nBài 2.6 giúp bạn lên kế hoạch. Bây giờ là lúc **kiểm tra bằng mắt**.\n\n| Khi nào | Việc kiểm tra |\n| :--- | :--- |\n| Trước 7 ngày | Chốt số lượng, giờ giao, tên người giao với mọi nhà cung cấp |\n| Trước 3 ngày | Gọi xác nhận lần nữa, in sơ đồ và thẻ đeo |\n| Trước 1 ngày | Nhận hàng, đếm, dán nhãn thùng theo khu vực |\n| Sáng ngày diễn ra | Thử điện, micro, máy chiếu, mạng, đường đi của xe lăn |\n\n> [!EXAMPLE] Ví dụ 2: Đếm hàng khi nhận\n> **Đặt 237 suất ăn, 450 chai nước, 60 bảng tên.** Nhà cung cấp giao 220 suất, 456 chai và 60 bảng tên, trong đó 4 bảng sai chính tả.\n> **Thiếu 17 suất:** gọi ngay, yêu cầu giao bổ sung trước 11:00, ghi vào biên bản.\n> **Dư 6 chai:** ghi nhận, chỉ trả tiền theo số đã thống nhất.\n> **Sai 4 bảng:** 4 ÷ 60 là khoảng 6,7%. In lại ngay bằng máy in tại chỗ.\n> **Nếu không đếm** mà chỉ ký nhận, nhóm sẽ biết thiếu suất ăn vào lúc khách đã đói.",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=ksX4fsYuPt4",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i05_art2",
      "moduleId": "evt_m05",
      "itemType": "ARTICLE",
      "title": "Bài 3.5: Dự tính và xử lý sự cố",
      "summary": "Lập bảng rủi ro, chuẩn bị phương án, bảo đảm an toàn đám đông và thông tin khi hoãn hủy.",
      "contentText": "> Câu hỏi của bài: **còn 30 phút nữa là mở màn, trời đổ mưa to và mất điện một nửa sân khấu. Ai được quyền nói \"dừng lại\"?**\n\nHọc xong bài này, bạn lập được bảng rủi ro, soạn phương án và biết ưu tiên con người khi có sự cố *(CLO1, CLO3, CLO4)*.\n\n## 1. Bảng rủi ro\n\nHãy hỏi: điều gì có thể sai, khả năng bao nhiêu, hậu quả thế nào, ta làm gì **trước** và làm gì **khi** nó xảy ra. Có bốn cách xử lý: **tránh**, **giảm**, **chuyển** cho bên khác, như mua bảo hiểm, và **chấp nhận**.\n\n> [!EXAMPLE] Ví dụ 1: Bảng rủi ro của một đêm nhạc ngoài trời\n> **Khả năng và tác động chấm từ 1 đến 5.**\n> **Chen lấn ở cổng:** 3 × 5 = 15. Mở cổng sớm 60 phút, chia lối, có người điều phối.\n> **Mưa giông:** 3 × 5 = 15. Theo dõi dự báo, có ngưỡng dừng, có nơi trú.\n> **Mất điện:** 2 × 4 = 8. Thuê máy phát, đèn pin cho ê-kíp.\n> **Nghệ sĩ đến trễ:** 3 × 2 = 6. Đổi thứ tự tiết mục.\n> **Ưu tiên theo điểm**, nhưng rủi ro nào có thể làm chết người thì luôn phải xử lý, dù điểm khả năng thấp.\n\n## 2. An toàn đám đông\n\nCơ quan an toàn lao động Vương quốc Anh (HSE) khuyên xem xét **cách đám đông di chuyển** từ lúc đến, trong khi ở lại và lúc ra về. Những dấu hiệu nguy hiểm gồm hai dòng người đi ngược nhau, lối đi hẹp dần, ngõ cụt và khách đứng quá dày.\n\n- **Không vượt** sức chứa được phép, kể cả khi còn người muốn vào.\n- **Tách lối vào và lối ra.** Giữ một lối riêng cho xe cấp cứu.\n- **Có người quan sát** từ trên cao hoặc qua máy quay, và có kênh liên lạc với cổng.\n- **Biết khi nào ngừng nhận khách** hoặc ngừng nhạc.\n\n> [!EXAMPLE] Ví dụ 2: Khách ra về trong bao lâu? (cách tính đơn giản để học)\n> **Khu có rào**, 1.800 khách, ba cổng ra, mỗi cổng cho khoảng 60 người mỗi phút.\n> **Cả ba cổng mở:** 1.800 ÷ 180 = 10 phút.\n> **Một cổng bị xe chở hàng chắn:** 1.800 ÷ 120 = 15 phút, lâu hơn 50%.\n> **Quyết định:** cấm đậu xe trước mọi cổng ra và cử người giữ từng cổng.\n> **Lưu ý:** tốc độ thật phụ thuộc bề rộng, bậc thang, ánh sáng và sự hoảng loạn. Phương án thoát nạn phải do người có chuyên môn và cơ quan có thẩm quyền kiểm tra.\n\n## 3. Khi sự cố xảy ra\n\n1. **Bảo vệ người trước.** Dừng hoạt động nguy hiểm, gọi hỗ trợ: 113 công an, 114 cứu hỏa và cứu nạn, 115 cấp cứu.\n2. **Một người ra quyết định.** Tên của họ, và người thay thế, phải ghi trong kế hoạch.\n3. **Một kênh liên lạc.** Báo ngắn: chuyện gì, ở đâu, cần gì.\n4. **Nói với khách** bằng câu rõ, bình tĩnh: việc gì đang xảy ra, họ cần làm gì.\n5. **Ghi lại** giờ, việc đã làm, người chứng kiến.\n\nĐó là câu trả lời cho câu hỏi đầu bài: quyền dừng phải được giao **trước ngày diễn ra**, kèm ngưỡng rõ ràng, ví dụ có sét gần thì ngừng ngay. Người giữ quyền dừng không nên là người chịu áp lực bán vé.\n\n## 4. Hoãn hoặc hủy\n\nBáo sớm, xin lỗi thật lòng, nói lý do ở mức xác minh được, ghi rõ cách hoàn tiền và thời hạn. Đừng để khách biết tin khi đã đứng trước cổng.\n\n> [!TIP] Góc nhìn Việt Nam\n> Tối 28/12/2025, một đêm nhạc lớn tại Hà Nội bị **hoãn sát giờ diễn**, khi khán giả đã đến nơi. Vé có giá từ 600 nghìn đến 7 triệu đồng. Ban tổ chức cam kết hoàn tiền, nền tảng bán vé cho biết việc hoàn tiền mất tối đa 14 ngày làm việc, và cơ quan quản lý văn hóa mời đơn vị tổ chức làm việc ngay hôm sau. Bài học: phải kiểm tra tiến độ thanh toán, kỹ thuật và hợp đồng **trước nhiều ngày**, và có sẵn mẫu thông báo cùng quy trình hoàn vé.\n> Nguồn: [CafeF, tháng 12/2025](https://cafef.vn/vu-dem-nhac-o-ha-noi-bi-huy-khan-gia-lay-lai-tien-the-nao-188251230202924278.chn)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=V73ZWKiHtRM",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i05_art3",
      "moduleId": "evt_m05",
      "itemType": "ARTICLE",
      "title": "Bài 3.6: Điều hành ngày diễn ra và những yếu tố dễ quên",
      "summary": "Vận hành theo ca, giao tiếp, tương tác, bền vững và hòa nhập.",
      "contentText": "> Câu hỏi của bài: **kế hoạch đã xong, mọi người đã có mặt. Trưởng ban nên đứng ở đâu và làm gì?**\n\nHọc xong bài này, bạn điều hành được một ngày sự kiện và thêm được yếu tố tương tác, bền vững, hòa nhập *(CLO3, CLO4, CLO5)*.\n\n## 1. Nhịp của ngày diễn ra\n\n1. **Họp đầu giờ 10 phút:** mục tiêu, thay đổi mới nhất, ai giữ quyền dừng, kênh liên lạc.\n2. **Mở cửa theo danh sách kiểm:** chỉ mở khi an toàn, bàn đón và lối thoát đã sẵn sàng.\n3. **Theo dõi kịch bản điều hành:** một người giữ giờ, báo \"còn 5 phút\", \"còn 1 phút\".\n4. **Cập nhật định kỳ:** mỗi khu báo số khách, vấn đề, vật tư còn lại.\n5. **Bàn giao ca:** người cũ chỉ rời đi khi người mới đã nhận việc.\n\nĐó là câu trả lời cho câu hỏi đầu bài: trưởng ban đứng nơi **nhìn được toàn cảnh và liên lạc được với mọi khu**, không bận tay làm việc của khu nào. Nếu trưởng ban đi bưng ghế thì không còn ai nhìn thấy cổng đang nghẽn.\n\n> [!EXAMPLE] Ví dụ 1: Chương trình đang trễ 12 phút\n> **Lúc 10:00** chương trình trễ 12 phút. Phải kết thúc đúng 11:30 vì hội trường có lịch khác.\n> **Phần còn lại theo kế hoạch:** tọa đàm 35 phút, giải lao 20 phút, trao quà 15 phút, bế mạc 8 phút. Cộng 78 phút, dự kiến xong lúc 11:18 nếu đúng giờ.\n> **Vì trễ 12 phút**, dự kiến xong lúc 11:30, không còn phút nào dự phòng.\n> **Quyết định:** giải lao còn 15 phút, tọa đàm còn 30 phút. Lấy lại 10 phút.\n> **Báo cho ai:** người dẫn, kỹ thuật, bộ phận ăn uống và diễn giả, qua một tin duy nhất.\n\n## 2. Tương tác và trò chơi\n\n**Trò chơi hóa** (gamification) dùng yếu tố trò chơi như điểm, nhiệm vụ, phần thưởng để khách tham gia nhiều hơn. Trò chơi tốt phục vụ **mục đích** của sự kiện. Luật chơi phải ngắn, ai cũng chơi được và không ép ai lên sân khấu.\n\nVới hội sách \"bưu điện\", khách nhận tem khi làm xong ba việc: gửi một cuốn sách, viết một lá thư, nói chuyện với một người lạ. Đủ ba tem thì đổi quà. Trò chơi khiến khách làm đúng điều mà sự kiện mong muốn.\n\nNếu tặng thưởng theo may rủi hoặc có giá trị lớn, hãy kiểm tra quy định về khuyến mại trước.\n\n## 3. Bền vững và hòa nhập\n\n- **Giảm từ đầu:** đặt suất ăn sát số khách thật, cho thuê hoặc dùng lại bảng tên, phông nền.\n- **Phân loại rác:** thùng có hình minh họa, đặt cạnh nơi ăn, có người hướng dẫn.\n- **Đi lại:** gợi ý xe buýt, đi chung xe.\n- **Hòa nhập:** lối xe lăn, chỗ ngồi ưu tiên, phụ đề, chữ to, góc yên tĩnh, món ăn theo tôn giáo và sức khỏe.\n- **Hỏi trước:** biểu mẫu đăng ký có câu \"Bạn cần hỗ trợ gì để tham gia thoải mái?\".\n\n> [!EXAMPLE] Ví dụ 2: Ly dùng lại có đáng không? (số liệu giả định)\n> **Ly giấy:** 600 ly × 1.200 đồng = 720 nghìn đồng, bỏ đi 600 ly.\n> **Ly thuê:** 300 ly × 2.000 đồng, đã gồm rửa = 600 nghìn đồng. Khách đặt cọc 10.000 đồng, 5% không trả lại, tức 15 ly.\n> **Đền cho bên cho thuê:** 15 × 15.000 = 225 nghìn đồng. **Tiền cọc giữ lại:** 15 × 10.000 = 150 nghìn đồng.\n> **Chi phí thật:** 600 + 225 − 150 = 675 nghìn đồng, rẻ hơn 45 nghìn đồng và gần như không có rác ly.\n> **Điều kiện:** cần thêm một bàn trả ly và hai người trực. Nếu phải trả công thì kết quả có thể đổi ngược.\n\n> [!TIP] Góc nhìn Việt Nam\n> Ở ngày hội \"Muôn sắc Việt Nam\" tại sân Mỹ Đình tháng 11/2026, ban tổ chức đặt tổ y tế ngay tại các cửa vào, có máy sốc điện, bình ô-xy và xe cấp cứu, phân luồng khách và giữ **hành lang ưu tiên** cho cấp cứu. Khoảng 3.000 đoàn viên, thanh niên tham gia biểu diễn và hỗ trợ. Hãy để ý: y tế nằm ở cửa vào, nơi khách đông nhất, không nằm trong một căn phòng xa.\n> Nguồn: [Hà Nội Mới, tháng 11/2026](https://hanoimoi.vn/muon-sac-viet-nam-chu-dong-bao-dam-an-toan-cho-ngay-hoi-van-hoa-1767441.html)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lấy tổng giờ công chia đều để ra số người.** Phải xem thêm lúc cao điểm cần bao nhiêu người cùng lúc.\n> **Bỏ qua rủi ro ít xảy ra nhưng rất nặng.** Rủi ro tính mạng luôn phải có phương án.\n> **Nói \"ban tổ chức sẽ xử lý\" trong phương án sự cố.** Phải ghi tên người, việc làm và ngưỡng ra quyết định.\n> **Coi bền vững là trang trí.** Hãy nêu con số: bớt bao nhiêu suất dư, bao nhiêu ly bỏ đi.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Lúc cao điểm cần 6 người ở cổng, 5 người trong khán phòng, 4 người ở hậu trường. Dự phòng 20%. Tuyển bao nhiêu người?\n2. 2.400 khách, bốn cổng ra, mỗi cổng 50 người mỗi phút. Mất bao lâu để ra hết? Nếu một cổng đóng thì sao?\n3. Viết phương án cho tình huống diễn giả chính báo ốm trước giờ diễn 2 tiếng.\n\n*Đáp án: (1) 15 + 15 × 20% = 18 người. (2) 2.400 ÷ 200 = 12 phút, một cổng đóng thì 2.400 ÷ 150 = 16 phút. (3) Câu mở, cần ghi ai quyết định, nội dung thay thế, ai báo khách và nói thế nào.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Project Management and Event Planning, mục 6.7: kế hoạch dự phòng cho sự kiện](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/6-7-contingency-planning-for-events/).\n- [Project Management and Event Planning, mục 8.6: bền vững và hòa nhập](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/8-6-sustainability-inclusion/).\n- [HSE Vương quốc Anh: đánh giá rủi ro đám đông](https://www.hse.gov.uk/event-safety/crowd-management-assess.htm).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i05_fc",
      "moduleId": "evt_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3, phần 2: Nhân lực, sự cố và điều hành (7 thẻ)",
      "summary": "Ghi nhớ cách tính nhân lực, bảng rủi ro, an toàn đám đông và điều hành ngày diễn ra.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "evt_fc05_1",
            "front": "Tính số tình nguyện viên bắt đầu từ đâu?",
            "back": "Từ bản đồ vị trí, giờ cần người và số người cần cùng lúc vào giờ cao điểm."
          },
          {
            "id": "evt_fc05_2",
            "front": "Bốn cách xử lý rủi ro?",
            "back": "Tránh, giảm, chuyển cho bên khác và chấp nhận."
          },
          {
            "id": "evt_fc05_3",
            "front": "Khi có sự cố, việc đầu tiên là gì?",
            "back": "Bảo vệ con người, dừng hoạt động nguy hiểm và gọi hỗ trợ."
          },
          {
            "id": "evt_fc05_4",
            "front": "Vì sao phải giao quyền dừng từ trước?",
            "back": "Để quyết định được đưa ra nhanh, theo ngưỡng rõ ràng, không bị áp lực bán vé."
          },
          {
            "id": "evt_fc05_5",
            "front": "Ba số điện thoại khẩn cấp ở Việt Nam?",
            "back": "113 công an, 114 cứu hỏa và cứu nạn, 115 cấp cứu."
          },
          {
            "id": "evt_fc05_6",
            "front": "Trưởng ban nên đứng ở đâu trong ngày diễn ra?",
            "back": "Nơi nhìn được toàn cảnh và liên lạc được với mọi khu."
          },
          {
            "id": "evt_fc05_7",
            "front": "Trò chơi hóa trong sự kiện tốt khi nào?",
            "back": "Khi trò chơi khiến khách làm đúng điều sự kiện mong muốn, luật ngắn và ai cũng chơi được."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i05_quiz",
      "moduleId": "evt_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3, phần 2: Nhân lực, sự cố và điều hành (8 câu • 14 phút)",
      "summary": "Kiểm tra cách sắp xếp nhân lực, đánh giá rủi ro, an toàn và điều hành.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "evt_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Lúc cao điểm cần cùng lúc 8 người ở cổng, 6 người trong khán phòng và 6 người ở hậu trường. Dự phòng 15%. Cần tuyển:",
            "options": [
              {
                "id": "a",
                "text": "20 người"
              },
              {
                "id": "b",
                "text": "21 người"
              },
              {
                "id": "c",
                "text": "23 người"
              },
              {
                "id": "d",
                "text": "30 người"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "8 + 6 + 6 = 20 người. 20 × 15% = 3, tổng 23 người.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Số điện thoại gọi cấp cứu y tế ở Việt Nam là số nào?",
            "options": [
              {
                "id": "a",
                "text": "113"
              },
              {
                "id": "b",
                "text": "114"
              },
              {
                "id": "c",
                "text": "118"
              },
              {
                "id": "d",
                "text": "115"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "115 là cấp cứu y tế, 113 là công an, 114 là cứu hỏa và cứu nạn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Rủi ro A có điểm 2 × 5 và có thể gây chết người. Rủi ro B có điểm 4 × 3 và chỉ gây trễ giờ. Cách xử lý đúng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Lập phương án cho cả hai, và bắt buộc phải xử lý A dù điểm thấp hơn"
              },
              {
                "id": "b",
                "text": "Bỏ qua A vì điểm thấp hơn"
              },
              {
                "id": "c",
                "text": "Chỉ mua bảo hiểm cho B"
              },
              {
                "id": "d",
                "text": "Chờ xem rủi ro nào xảy ra trước"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Điểm giúp xếp thứ tự, nhưng rủi ro tính mạng không được chấp nhận chỉ vì ít xảy ra.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "3.000 khách, năm cổng ra, mỗi cổng 60 người mỗi phút. Một cổng bị chắn. Thời gian ra hết là:",
            "options": [
              {
                "id": "a",
                "text": "10 phút"
              },
              {
                "id": "b",
                "text": "12,5 phút"
              },
              {
                "id": "c",
                "text": "15 phút"
              },
              {
                "id": "d",
                "text": "50 phút"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bốn cổng cho 240 người mỗi phút. 3.000 ÷ 240 = 12,5 phút.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Một tình nguyện viên thấy khách bị ngất. Cách báo tin nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "\"Có chuyện rồi, mọi người ơi!\""
              },
              {
                "id": "b",
                "text": "Nhắn vào nhóm chat chung rồi chờ"
              },
              {
                "id": "c",
                "text": "\"Một khách ngất ở cửa B, cần y tế ngay, tôi đang ở cạnh\""
              },
              {
                "id": "d",
                "text": "Đi tìm trưởng ban trong khán phòng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tin báo cần đủ ba điều: chuyện gì, ở đâu, cần gì.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Trưởng ban đang giúp bê ghế thì cổng bị nghẽn mà không ai biết. Bài học chính là gì?",
            "options": [
              {
                "id": "a",
                "text": "Cần mua ghế nhẹ hơn"
              },
              {
                "id": "b",
                "text": "Trưởng ban phải giữ vị trí nhìn toàn cảnh và giao việc bê ghế cho người khác"
              },
              {
                "id": "c",
                "text": "Cần thêm một người dẫn chương trình"
              },
              {
                "id": "d",
                "text": "Nên đóng cổng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Người điều hành bận tay thì cả hệ thống mất người quan sát và ra quyết định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào trong biểu mẫu đăng ký giúp sự kiện hòa nhập hơn?",
            "options": [
              {
                "id": "a",
                "text": "Bạn có phải người khuyết tật không? Hãy nêu bệnh."
              },
              {
                "id": "b",
                "text": "Bạn cao bao nhiêu?"
              },
              {
                "id": "c",
                "text": "Bạn có tự đi được không?"
              },
              {
                "id": "d",
                "text": "Bạn cần hỗ trợ gì để tham gia thoải mái?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu hỏi này tập trung vào nhu cầu hỗ trợ và không buộc khách kể chuyện riêng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "evt_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Sau tập huấn, một bạn vẫn chưa rõ việc của mình. Cách học nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đi thử một vòng cùng trưởng ca, hỏi lại và ghi vào thẻ nhiệm vụ"
              },
              {
                "id": "b",
                "text": "Im lặng để không làm phiền"
              },
              {
                "id": "c",
                "text": "Chờ ngày diễn ra rồi tính"
              },
              {
                "id": "d",
                "text": "Đổi sang việc khác mà không báo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Học từ người có kinh nghiệm và tự ghi lại là cách học nhanh, an toàn cho cả nhóm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=AxsiQhl4t_I",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i06_art",
      "moduleId": "evt_m06",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Bế mạc và tiễn khách",
      "summary": "Thiết kế phần kết, tổ chức lối ra, chăm sóc khách và tháo dỡ.",
      "contentText": "> Câu hỏi của bài: **chương trình hay suốt ba tiếng, rồi khách kẹt 50 phút ở bãi xe. Ngày mai họ sẽ kể điều gì?**\n\nHọc xong bài này, bạn thiết kế được phần kết và đưa khách ra về an toàn, thoải mái *(CLO1, CLO3, CLO4)*.\n\n## 1. Vì sao phần kết quan trọng?\n\nCác nhà tâm lý học nhận thấy con người thường nhớ một trải nghiệm qua **khoảnh khắc mạnh nhất** và **lúc kết thúc**, hơn là qua trung bình của mọi phút. Đó gọi là **quy tắc đỉnh và kết**. Vì vậy, câu trả lời cho câu hỏi đầu bài là: nhiều người sẽ kể về bãi xe.\n\nQuy tắc này không có nghĩa phần giữa muốn làm sao cũng được. Nó nhắc bạn đừng tiêu hết sức lực trước khi đến phần cuối.\n\n## 2. Nghi thức bế mạc\n\nMột phần bế mạc gọn thường có năm việc, trong khoảng 5 đến 10 phút:\n\n1. **Nhắc lại** điều chính bằng một câu.\n2. **Công bố kết quả:** số sách trao đi, số tiền quyên góp, người thắng.\n3. **Cảm ơn** khách, nhà tài trợ, ê-kíp. Đọc đúng tên, đúng thứ tự đã thống nhất.\n4. **Kêu gọi một việc tiếp theo:** quét mã khảo sát, đăng ký lần sau.\n5. **Hướng dẫn ra về:** lối nào, xe ở đâu, nhận đồ ở đâu.\n\n> [!EXAMPLE] Ví dụ 1: Hai cách bế mạc\n> **Cách A:** đọc 18 lời cảm ơn, mỗi lời 40 giây, tức 720 giây, bằng 12 phút. Khách bắt đầu đứng dậy từ phút thứ ba.\n> **Cách B:** cảm ơn chung 30 giây, tên nhà tài trợ hiện trên màn hình 60 giây, công bố \"412 cuốn sách có chủ mới\" 30 giây, đọc một lá thư của khách 60 giây, hướng dẫn ra về và mời quét mã khảo sát 60 giây. Tổng 240 giây, bằng 4 phút.\n> **Kết quả:** cách B ngắn hơn 8 phút và kết thúc bằng một câu chuyện. Nhà tài trợ vẫn được nhìn thấy, đúng như thỏa thuận.\n\n## 3. Tiễn khách\n\n- **Trả khách theo đợt** nếu đông: mời từng khu, giữ nhạc nhẹ và quầy nước để khách không ra cùng lúc.\n- **Mở hết lối ra**, bật đủ đèn, có người chỉ đường đến tận bãi xe.\n- **Khách danh dự và diễn giả** có người đưa tiễn, xe đã chờ sẵn.\n- **Nói lời tạm biệt** ở cửa. Một câu cảm ơn và một nụ cười không tốn tiền.\n- **Đồ thất lạc:** một bàn, một sổ ghi, một số điện thoại.\n- **Người dễ tổn thương:** trẻ em chưa có người đón, khách say hoặc mệt phải có người ở cùng.\n\n> [!EXAMPLE] Ví dụ 2: Bãi xe mất bao lâu?\n> **600 xe máy, hai cửa ra**, mỗi xe mất 6 giây để soát vé. Mỗi cửa cho 10 xe mỗi phút, hai cửa 20 xe. Cần 600 ÷ 20 = 30 phút.\n> **Thu tiền trước khi vào** nên lúc ra chỉ mất 3 giây: 40 xe mỗi phút, cần 15 phút.\n> **Thêm giao lưu có nhạc 20 phút** sau bế mạc, một phần khách ở lại nên dòng xe thưa hơn.\n> **Bài học:** cách tốt nhất để sửa phút cuối là quyết định từ lúc lập kế hoạch.\n\n## 4. Tháo dỡ và trả mặt bằng\n\nChỉ tháo dỡ khi khách **đã ra hết**. Tháo theo thứ tự ngược với lúc lắp, người không có nhiệm vụ đứng ngoài khu vực. Đếm lại thiết bị thuê, chụp ảnh mặt bằng, ký biên bản bàn giao với chủ địa điểm. Phân loại rác và đồ còn dùng được trước khi xe rác đến.",
      "config": {},
      "estimatedMinutes": 24,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=3VnOhCr6FHE",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i06_art2",
      "moduleId": "evt_m06",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Thanh quyết toán minh bạch",
      "summary": "Đối chiếu dự toán và thực tế, chứng từ, thanh toán và báo cáo tài chính.",
      "contentText": "> Câu hỏi của bài: **sự kiện chi đúng bằng dự toán. Như vậy đã chắc chắn là quản lý tốt chưa?**\n\nHọc xong bài này, bạn lập được bảng quyết toán, giải thích được chênh lệch và lưu chứng từ đầy đủ *(CLO1, CLO2, CLO4)*.\n\n## 1. Các bước thanh quyết toán\n\n1. **Chốt công việc:** nghiệm thu với từng nhà cung cấp, ghi rõ phần thiếu hoặc hỏng.\n2. **Thu đủ chứng từ:** hợp đồng, biên bản, hóa đơn, chứng từ chuyển khoản.\n3. **Thanh toán** phần còn lại, nhận lại tiền cọc.\n4. **Thu các khoản chưa về:** tài trợ, tiền vé từ nền tảng bán vé.\n5. **Đối chiếu** dự toán với thực tế và giải thích chênh lệch.\n6. **Báo cáo và lưu trữ** cho chủ sự kiện, nhà tài trợ và lần sau.\n\n**Thanh toán** là trả tiền cho một khoản. **Quyết toán** là tổng hợp, đối chiếu và chốt toàn bộ thu chi.\n\n## 2. Phân tích chênh lệch\n\nChênh lệch = số thực tế − số dự toán\n\nVới **khoản chi**, thực tế thấp hơn dự toán thường là có lợi. Với **khoản thu**, thực tế cao hơn là có lợi. Nhưng \"có lợi\" chưa chắc là tốt: tiền ăn thấp vì khách đến ít là tin xấu.\n\n> [!EXAMPLE] Ví dụ 1: Tổng bằng nhau mà vẫn có vấn đề (số liệu giả định)\n> **Địa điểm:** dự toán 12 triệu, thực tế 12 triệu đồng.\n> **Kỹ thuật:** dự toán 9 triệu, thực tế 13 triệu đồng, vượt 4 triệu, tức 44%.\n> **Ăn uống:** dự toán 14 triệu, thực tế 10 triệu đồng, thấp hơn 4 triệu, tức 29%.\n> **Truyền thông:** dự toán 5 triệu, thực tế 5 triệu đồng.\n> **Tổng:** dự toán 40 triệu, thực tế 40 triệu đồng.\n> **Đằng sau con số:** kỹ thuật vượt vì thuê gấp máy phát. Ăn uống thấp vì chỉ có 143 khách đến thay vì 200.\n\nĐó là câu trả lời cho câu hỏi đầu bài: **chưa**. Hai chênh lệch lớn đã che nhau. Phải đọc từng dòng và tìm nguyên nhân.\n\n> [!EXAMPLE] Ví dụ 2: Tách do số khách hay do đơn giá\n> **Ăn uống dự toán:** 200 khách × 70 nghìn = 14 triệu đồng.\n> **Thực tế:** 160 khách × 80 nghìn = 12,8 triệu đồng. Nhìn qua thì tiết kiệm 1,2 triệu đồng.\n> **Phần do số khách:** (160 − 200) × 70 nghìn = −2,8 triệu đồng.\n> **Phần do đơn giá:** (80 − 70) nghìn × 160 = +1,6 triệu đồng.\n> **Cộng lại:** −2,8 + 1,6 = −1,2 triệu đồng, khớp với chênh lệch chung.\n> **Kết luận:** giá suất ăn đã tăng 14%. Lần sau với đủ 200 khách, chi phí sẽ là 16 triệu đồng.\n\n## 3. Chứng từ\n\n- **Ghi ngay** khi chi, đừng đợi đến cuối. Chụp hóa đơn và ghi vào bảng chung trong ngày.\n- **Hai người** cùng kiểm tra: người chi và người giữ sổ.\n- **Kiểm tra hóa đơn:** tên, mã số thuế, nội dung, số tiền, ngày.\n- **Tiền mặt** quyên góp phải đếm công khai, có biên bản hai chữ ký.\n- **Tiền thừa** xử lý đúng điều đã công bố. Tiền gây quỹ không được chuyển sang tiệc cho ban tổ chức.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo Nghị định 320/2025/NĐ-CP, từ ngày 15/12/2025, khoản mua hàng hóa, dịch vụ từng lần có giá trị **từ 5 triệu đồng** (đã gồm thuế giá trị gia tăng) phải có chứng từ thanh toán không dùng tiền mặt thì doanh nghiệp mới được tính vào chi phí được trừ khi tính thuế thu nhập doanh nghiệp. Mua nhiều lần trong một ngày của cùng một người bán mà tổng từ 5 triệu đồng cũng áp dụng như vậy. Quy định này đang được đề xuất sửa đổi, vì vậy hãy hỏi kế toán trước khi chi.\n> Nguồn: [THƯ VIỆN PHÁP LUẬT, tháng 8/2026](https://thuvienphapluat.vn/phap-luat-doanh-nghiep/bai-viet/cap-nhat-quy-dinh-thanh-toan-khong-dung-tien-mat-moi-nhat-theo-nghi-dinh-320-2025-nd-cp-17291.html)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=xV2jzRqAuiw",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i06_art3",
      "moduleId": "evt_m06",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Đo kết quả và học cho lần sau",
      "summary": "Khảo sát, chỉ số, hiệu quả đầu tư, họp rút kinh nghiệm và báo cáo tổng kết.",
      "contentText": "> Câu hỏi của bài: **khách khen \"vui lắm\", ảnh rất đẹp. Làm sao biết sự kiện có thật sự thành công?**\n\nHọc xong bài này, bạn đo được kết quả so với mục tiêu và viết được báo cáo mà người khác dùng lại được *(CLO2, CLO3, CLO5)*.\n\n## 1. Bốn tầng kết quả\n\n| Tầng | Câu hỏi | Ví dụ chỉ số |\n| :--- | :--- | :--- |\n| Tham gia | Ai đã đến? | Số đăng ký, tỷ lệ đến |\n| Cảm nhận | Họ thấy thế nào? | Điểm hài lòng, ý kiến |\n| Hành động | Họ làm gì sau đó? | Đơn hàng, sách trao đi, người đăng ký |\n| Tác động | Điều gì thay đổi lâu dài? | Tỷ lệ quay lại, thói quen mới |\n\nĐó là câu trả lời cho câu hỏi đầu bài: \"vui\" mới là tầng thứ hai. Thành công là đạt **mục tiêu đã viết từ đầu**, nên phải so với mục tiêu ở Bài 2.1.\n\n## 2. Khảo sát sau sự kiện\n\nGửi trong vòng 24 giờ, tối đa 5 câu, có một câu mở. Câu \"Bạn có sẵn lòng giới thiệu sự kiện này cho bạn bè không?\", chấm từ 0 đến 10, cho ra **điểm sẵn lòng giới thiệu** (NPS):\n\nNPS = % chấm 9 đến 10 − % chấm 0 đến 6\n\n> [!EXAMPLE] Ví dụ 1: Đọc khảo sát cho đúng\n> **200 khách**, 80 người trả lời, tỷ lệ trả lời là 40%.\n> **Chấm 9 đến 10:** 44 người, tức 55%. **Chấm 7 đến 8:** 24 người, tức 30%. **Chấm 0 đến 6:** 12 người, tức 15%.\n> **NPS:** 55 − 15 = 40.\n> **Cẩn thận:** 120 người không trả lời có thể nghĩ khác. Đừng viết \"55% khách rất hài lòng\". Hãy viết \"55% trong số 80 người trả lời\".\n> **Đọc 12 phiếu chấm thấp trước.** Nếu 9 phiếu nhắc đến bãi xe thì đã biết việc đầu tiên cần sửa.\n\n## 3. Hiệu quả đầu tư\n\nROI = (lợi ích tính bằng tiền − chi phí) ÷ chi phí × 100%\n\n> [!EXAMPLE] Ví dụ 2: ROI của một hội thảo\n> **Chi phí:** 40 triệu đồng tiền mặt, cộng 60 giờ công của nhân viên với 100 nghìn đồng mỗi giờ là 6 triệu đồng. Tổng 46 triệu đồng.\n> **Lợi ích:** 32 đơn hàng, lãi góp mỗi đơn 2 triệu đồng, tức 64 triệu đồng.\n> **Trừ khách vốn đã định mua:** 9 đơn, còn 23 đơn, tức 46 triệu đồng.\n> **ROI:** (46 − 46) ÷ 46 = 0%, tức hòa vốn.\n> **Nếu bỏ qua hai bước điều chỉnh:** (64 − 40) ÷ 40 = 60%, một con số đẹp nhưng gây hiểu lầm.\n> **Lợi ích chưa quy ra tiền:** 90 liên hệ mới và 14 bài viết của khách. Hãy ghi riêng, không gán giá tùy ý.\n\nSự kiện văn hóa, từ thiện, giáo dục không nên bị đánh giá chỉ bằng ROI. Hãy dùng chỉ số đúng với mục đích.\n\n## 4. Họp rút kinh nghiệm\n\nHãy họp trong vòng một tuần, khi mọi người còn nhớ. Hỏi bốn câu: ta **định** làm gì, điều gì **đã** xảy ra, **vì sao** khác, lần sau **giữ hay đổi** gì? Nói về việc, không đổ lỗi cho người. Mỗi bài học phải có tên người phụ trách và nơi lưu.\n\n\"Cần truyền thông tốt hơn\" chưa phải bài học. \"Gửi mã QR trước 2 ngày vì 35% khách không tìm thấy mã trong thư gửi trước 2 tuần, Vy sửa mẫu thư\" là bài học dùng được.\n\n## 5. Báo cáo tổng kết\n\nBáo cáo tốt dài vài trang và có: tóm tắt nửa trang, mục tiêu so với kết quả, số liệu khách, tài chính, truyền thông, phản hồi, sự cố và cách xử lý, bài học và đề xuất, phụ lục. Gửi bản riêng cho nhà tài trợ với đúng quyền lợi họ đã nhận. Gửi lời cảm ơn trong vài ngày đầu.\n\nHãy lưu mẫu, danh sách nhà cung cấp và bài học ở một nơi chung. Người tổ chức giỏi lên sau mỗi sự kiện vì họ **ghi lại và học tiếp**, không vì họ không bao giờ mắc lỗi.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm thanh toán với quyết toán.** Thanh toán là trả một khoản, quyết toán là chốt toàn bộ.\n> **Chỉ nhìn tổng chi.** Chênh lệch ngược chiều có thể che nhau.\n> **Dùng tỷ lệ của người trả lời để nói về mọi khách.** Luôn ghi số người trả lời.\n> **Tính ROI bằng doanh thu.** Phải dùng lãi góp và trừ phần khách vốn đã định mua.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Dự toán quà 150 phần × 40 nghìn đồng. Thực tế 180 phần × 35 nghìn đồng. Chênh lệch do số lượng và do đơn giá là bao nhiêu?\n2. 50 người trả lời khảo sát: 30 người chấm 9 đến 10, 10 người chấm 7 đến 8, 10 người chấm 0 đến 6. NPS là bao nhiêu?\n3. Chi phí 25 triệu đồng, 20 đơn hàng do sự kiện mang lại, lãi góp mỗi đơn 1,5 triệu đồng. ROI là bao nhiêu?\n\n*Đáp án: (1) Số lượng: 30 × 40 nghìn = +1,2 triệu đồng. Đơn giá: −5 nghìn × 180 = −900 nghìn đồng. Tổng +300 nghìn đồng. (2) 60% − 20% = 40. (3) (30 − 25) ÷ 25 = 20%.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Project Management and Event Planning, mục 7.6: họp rút kinh nghiệm sau sự kiện](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/7-6-event-debriefing/).\n- [Project Management and Event Planning, mục 13.2: ngân sách sự kiện](https://ecampusontario.pressbooks.pub/projmgmteventplanning/chapter/13-2-event-budget/).",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i06_fc",
      "moduleId": "evt_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Kết thúc sự kiện (7 thẻ)",
      "summary": "Ghi nhớ quy tắc đỉnh và kết, quyết toán, chênh lệch, khảo sát và báo cáo.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "evt_fc06_1",
            "front": "Quy tắc đỉnh và kết nói gì?",
            "back": "Người ta thường nhớ một trải nghiệm qua khoảnh khắc mạnh nhất và lúc kết thúc."
          },
          {
            "id": "evt_fc06_2",
            "front": "Khi nào được bắt đầu tháo dỡ?",
            "back": "Khi khách đã ra hết khỏi khu vực."
          },
          {
            "id": "evt_fc06_3",
            "front": "Thanh toán khác quyết toán thế nào?",
            "back": "Thanh toán là trả tiền cho một khoản. Quyết toán là tổng hợp, đối chiếu và chốt toàn bộ thu chi."
          },
          {
            "id": "evt_fc06_4",
            "front": "Vì sao phải đọc từng dòng chênh lệch?",
            "back": "Vì các khoản vượt và khoản thấp hơn có thể che nhau trong tổng số."
          },
          {
            "id": "evt_fc06_5",
            "front": "Cách tính NPS?",
            "back": "Tỷ lệ người chấm 9 đến 10 trừ tỷ lệ người chấm 0 đến 6."
          },
          {
            "id": "evt_fc06_6",
            "front": "Bốn tầng kết quả của sự kiện?",
            "back": "Tham gia, cảm nhận, hành động và tác động."
          },
          {
            "id": "evt_fc06_7",
            "front": "Bốn câu hỏi khi họp rút kinh nghiệm?",
            "back": "Định làm gì, điều gì đã xảy ra, vì sao khác, lần sau giữ hay đổi gì."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i06_quiz",
      "moduleId": "evt_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Kết thúc sự kiện (8 câu • 14 phút)",
      "summary": "Kiểm tra cách bế mạc, quyết toán, đo kết quả và rút kinh nghiệm.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "evt_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Khi nào ê-kíp được bắt đầu tháo dỡ sân khấu?",
            "options": [
              {
                "id": "a",
                "text": "Ngay khi người dẫn nói lời chào"
              },
              {
                "id": "b",
                "text": "Khi trưởng ban về"
              },
              {
                "id": "c",
                "text": "Khi khách đã ra hết khỏi khu vực"
              },
              {
                "id": "d",
                "text": "Khi trời tối"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tháo dỡ khi còn khách dễ gây tai nạn, vì có thiết bị nặng và lối đi bị chắn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "evt_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Quy tắc đỉnh và kết gợi ý điều gì cho người tổ chức?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ cần làm tốt phần mở đầu"
              },
              {
                "id": "b",
                "text": "Chuẩn bị một khoảnh khắc mạnh và một phần kết suôn sẻ"
              },
              {
                "id": "c",
                "text": "Kéo dài chương trình càng lâu càng tốt"
              },
              {
                "id": "d",
                "text": "Bỏ phần giữa của chương trình"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khoảnh khắc mạnh nhất và lúc kết thúc ảnh hưởng nhiều đến ký ức của khách.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "evt_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Ăn uống dự toán 100 khách × 60 nghìn đồng, thực tế 90 khách × 70 nghìn đồng. Phần chênh lệch do đơn giá là:",
            "options": [
              {
                "id": "a",
                "text": "+900 nghìn đồng"
              },
              {
                "id": "b",
                "text": "−600 nghìn đồng"
              },
              {
                "id": "c",
                "text": "+300 nghìn đồng"
              },
              {
                "id": "d",
                "text": "+1 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "(70 − 60) nghìn × 90 khách = 900 nghìn đồng. Phần do số khách là −600 nghìn, tổng là +300 nghìn đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "evt_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Trong 60 người trả lời, 36 người chấm 9 đến 10, 15 người chấm 7 đến 8, 9 người chấm 0 đến 6. NPS là:",
            "options": [
              {
                "id": "a",
                "text": "60"
              },
              {
                "id": "b",
                "text": "27"
              },
              {
                "id": "c",
                "text": "75"
              },
              {
                "id": "d",
                "text": "45"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "36 ÷ 60 = 60%, 9 ÷ 60 = 15%, 60 − 15 = 45.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "evt_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "300 khách dự, 45 người trả lời khảo sát và 90% trong số đó hài lòng. Câu nào đúng khi báo cáo?",
            "options": [
              {
                "id": "a",
                "text": "90% khách hài lòng"
              },
              {
                "id": "b",
                "text": "270 khách hài lòng"
              },
              {
                "id": "c",
                "text": "90% trong số 45 người trả lời hài lòng, tỷ lệ trả lời là 15%"
              },
              {
                "id": "d",
                "text": "Không ai không hài lòng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Người không trả lời có thể nghĩ khác, nên phải ghi rõ số người trả lời.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "evt_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Tổng chi đúng bằng dự toán nhưng kỹ thuật vượt 40% và ăn uống thấp hơn 30%. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Kết luận quản lý tốt"
              },
              {
                "id": "b",
                "text": "Tìm nguyên nhân của từng dòng và ghi vào bài học"
              },
              {
                "id": "c",
                "text": "Sửa số cho khớp"
              },
              {
                "id": "d",
                "text": "Chỉ báo cáo con số tổng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hai chênh lệch lớn có thể che nhau, và mỗi dòng có một nguyên nhân cần biết.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "evt_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là một bài học dùng được cho lần sau?",
            "options": [
              {
                "id": "a",
                "text": "Cần cố gắng hơn"
              },
              {
                "id": "b",
                "text": "Truyền thông chưa tốt"
              },
              {
                "id": "c",
                "text": "Mọi người đã làm hết sức"
              },
              {
                "id": "d",
                "text": "Thêm một bàn đón vì khách chờ 15 phút lúc 8:30, Nam cập nhật sơ đồ trước thứ sáu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Bài học dùng được nêu rõ việc cần đổi, bằng chứng, người phụ trách và thời hạn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "evt_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Trong buổi họp rút kinh nghiệm, câu nào giúp nhóm học được nhiều nhất?",
            "options": [
              {
                "id": "a",
                "text": "Vì sao hàng chờ dài hơn dự kiến và quy trình cần đổi chỗ nào?"
              },
              {
                "id": "b",
                "text": "Ai là người làm hỏng việc?"
              },
              {
                "id": "c",
                "text": "Sao bạn Hà lúc nào cũng chậm?"
              },
              {
                "id": "d",
                "text": "Có thể bỏ qua chuyện này không?"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu hỏi về quy trình giúp mọi người nói thật, còn đổ lỗi khiến họ im lặng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i06_present",
      "moduleId": "evt_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài thuyết trình nhóm (30%): Kế hoạch một sự kiện nhỏ",
      "summary": "Trình bày kế hoạch trong 15 phút và trả lời câu hỏi, chấm theo rubric thuyết trình của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Quan sát, bằng chứng và lập luận phải do bạn làm. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người trình bày **kế hoạch cho một sự kiện nhỏ mà nhóm sẽ làm thật** trong 15 phút, sau đó trả lời câu hỏi 10 phút *(CLO1, CLO2, CLO3, CLO4, CLO5)*. Sự kiện nên có từ 20 đến 100 khách, trong khuôn viên có người quản lý và chi phí thấp.\n\n**Bài trình bày gồm bảy phần:**\n\n1. **Vì sao:** mục đích, mục tiêu đo được, khách là ai. Đưa ra ít nhất một bằng chứng từ khảo sát hoặc phỏng vấn.\n2. **Khả thi:** bảng chấm điểm hai phương án theo năm mặt và lý do chọn.\n3. **Chủ đề và ý tưởng chủ đạo:** cho thấy ý tưởng ở ít nhất ba điểm khách gặp.\n4. **Chương trình và tiến độ:** chương trình có thời gian đệm, sơ đồ Gantt, đường găng, bảng RACI.\n5. **Ngân sách:** chi phí cố định, chi phí biến đổi, dự phòng, điểm hòa vốn hoặc nguồn bù.\n6. **Truyền thông, tài trợ, hậu cần:** số người đăng ký cần có và cách tính, số bàn đón khách.\n7. **Thủ tục và rủi ro:** bảng thủ tục có cơ quan cần hỏi, năm rủi ro, người giữ quyền dừng.\n\n**Quy tắc trình bày:** mỗi thành viên đều nói, mỗi trang chiếu một ý, số liệu có nguồn hoặc ghi rõ là giả định.\n\n**Trước khi nộp, hãy tự kiểm tra:** tổng ngân sách có cộng đúng không, mỗi việc có đúng một người chịu trách nhiệm không, đã tập đủ 15 phút chưa.\n\n**Cách nộp:** dán đường dẫn trang chiếu và bảng tính (cho phép xem), kèm video trình bày hoặc lịch trình bày trên lớp và bảng phân công của nhóm.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Nội dung phong phú",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ bảy phần, có ví dụ và bằng chứng riêng của nhóm."
          },
          {
            "criterion": "Nội dung khoa học, chính xác",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Khái niệm đúng, phép tính đúng, số liệu có nguồn hoặc ghi rõ là giả định."
          },
          {
            "criterion": "Cấu trúc hợp lý",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Các phần nối nhau rõ ràng, từ mục đích đến kế hoạch và rủi ro."
          },
          {
            "criterion": "Trực quan",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trang chiếu dễ đọc, bảng và sơ đồ giúp hiểu nhanh."
          },
          {
            "criterion": "Cách trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Nói rõ, đúng tốc độ, không đọc nguyên văn trang chiếu."
          },
          {
            "criterion": "Tương tác, cử chỉ",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Nhìn người nghe, cử chỉ tự nhiên, tạo được sự chú ý."
          },
          {
            "criterion": "Quản lý thời gian",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đúng 15 phút, phân bổ hợp lý giữa các phần."
          },
          {
            "criterion": "Trả lời câu hỏi",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trả lời đúng ý, có lý do, nói thật điều chưa biết."
          },
          {
            "criterion": "Phối hợp nhóm",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Mọi thành viên đều nói, chuyển phần trôi chảy và hỗ trợ nhau."
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i06_event",
      "moduleId": "evt_m06",
      "itemType": "ASSIGNMENT",
      "title": "Thực hành và vấn đáp (50%): Tổ chức sự kiện nhỏ",
      "summary": "Tổ chức thật hoặc chạy thử sự kiện, nộp hồ sơ, quyết toán, báo cáo và trả lời vấn đáp, chấm theo rubric của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Quan sát, bằng chứng và lập luận phải do bạn làm. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nNhóm **tổ chức thật** sự kiện đã lập kế hoạch ở Bài tập 1, nộp hồ sơ và trả lời vấn đáp *(CLO1, CLO2, CLO3, CLO4, CLO5)*.\n\n**An toàn là điều kiện bắt buộc.** Chỉ tổ chức khi đã có văn bản đồng ý của người quản lý địa điểm. Nếu không đủ điều kiện, nhóm làm **một buổi chạy thử** trong lớp với ít nhất 15 người đóng vai khách. Buổi chạy thử được chấm theo cùng rubric.\n\n**Phần A: Trước sự kiện**\n\n1. Bản tóm tắt ý tưởng dài một trang.\n2. Kế hoạch đã cập nhật, ghi rõ điều gì thay đổi so với bài thuyết trình và vì sao.\n3. Kịch bản điều hành theo từng phút, bảng nhân lực theo vị trí, bảng rủi ro.\n\n**Phần B: Ngày diễn ra**\n\n1. Sổ ghi việc: ít nhất **8 mốc** có giờ thật so với giờ kế hoạch.\n2. Ít nhất **2 tình huống ngoài dự kiến** và cách nhóm xử lý. Nếu không có, hãy nêu 2 điều suýt xảy ra.\n3. Từ 5 đến 10 ảnh có ngày, đã xin đồng ý của người trong ảnh.\n\n**Phần C: Sau sự kiện** (báo cáo 1.500 đến 2.000 chữ)\n\n1. So sánh mục tiêu với kết quả ở bốn tầng.\n2. Bảng quyết toán có dự toán, thực tế, chênh lệch và nguyên nhân, kèm ảnh chứng từ đã che thông tin cá nhân.\n3. Kết quả khảo sát, ghi số người trả lời và tỷ lệ trả lời.\n4. Ba bài học, mỗi bài có bằng chứng và việc sẽ đổi.\n\n**Vấn đáp cá nhân, 5 phút:** mỗi người trả lời hai câu về phần việc của mình và một câu về phần của bạn khác. Ví dụ: \"Nếu số khách tăng gấp đôi, em sẽ đổi ba điều gì trước?\"\n\n**Trước khi nộp, hãy tự kiểm tra:** số khách trong các bảng có khớp nhau không, tiền thừa đã xử lý như công bố chưa, có thông tin cá nhân nào bị lộ không.\n\n**Cách nộp:** dán đường dẫn thư mục hồ sơ (cho phép xem), kèm tóm tắt 200 chữ.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Ý tưởng sự kiện",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Ý tưởng rõ, hợp mục đích và khách, thể hiện được ở nhiều điểm khách gặp."
          },
          {
            "criterion": "Kế hoạch triển khai",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Kế hoạch đủ việc, người, hạn, ngân sách, thủ tục và rủi ro, có cập nhật khi thay đổi."
          },
          {
            "criterion": "Quá trình thực hiện",
            "weightPercent": 50,
            "maxPoints": 5,
            "description": "Phân công rõ, điều phối nhịp nhàng, xử lý tình huống linh hoạt, an toàn cho mọi người."
          },
          {
            "criterion": "Báo cáo sau sự kiện",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "So kết quả với mục tiêu, quyết toán minh bạch, bài học có bằng chứng."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_event_075419",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "evt_i06_final_quiz",
      "moduleId": "evt_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Tổ chức sự kiện (16 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi tổ chức sự kiện của nhóm.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "evt_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Công việc nào diễn ra đầu tiên trong quy trình tổ chức sự kiện?",
            "options": [
              {
                "id": "a",
                "text": "Viết kịch bản điều hành"
              },
              {
                "id": "b",
                "text": "Đặt suất ăn"
              },
              {
                "id": "c",
                "text": "Làm rõ mục đích, khách và ngân sách"
              },
              {
                "id": "d",
                "text": "Tổng duyệt"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mọi quyết định sau đó đều dựa vào mục đích, khách tham dự và ngân sách.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Công ty muốn khách hiểu một chiếc máy pha cà phê phải thử mới thấy hay. Vì sao sự kiện trải nghiệm hợp hơn chỉ chạy quảng cáo?",
            "options": [
              {
                "id": "a",
                "text": "Khách được chạm, thử, hỏi trực tiếp và có thời gian chú ý dài hơn"
              },
              {
                "id": "b",
                "text": "Sự kiện luôn rẻ hơn quảng cáo"
              },
              {
                "id": "c",
                "text": "Sự kiện đến với nhiều người hơn"
              },
              {
                "id": "d",
                "text": "Quảng cáo bị cấm với máy pha cà phê"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Điểm mạnh của sự kiện là trải nghiệm trực tiếp và quan hệ hai chiều, không phải số người tiếp cận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Hội nghị khách hàng có hai tiết mục ca nhạc, nhóm không chắc thuộc loại thủ tục nào. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Bỏ qua vì chỉ có hai tiết mục"
              },
              {
                "id": "b",
                "text": "Làm theo sự kiện của công ty khác"
              },
              {
                "id": "c",
                "text": "Tổ chức trước rồi xin phép sau"
              },
              {
                "id": "d",
                "text": "Hỏi bằng văn bản cơ quan văn hóa địa phương từ sớm"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khi quy định có thể hiểu nhiều cách, câu trả lời bằng văn bản của cơ quan quản lý là căn cứ an toàn nhất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Địa phương thường đón 5.000 khách mỗi cuối tuần. Cuối tuần có giải chạy đón 8.200 khách, mỗi người chi 600 nghìn đồng. Chi phí công cho giải là 320 triệu đồng. Phần tăng thêm sau khi trừ chi phí công là:",
            "options": [
              {
                "id": "a",
                "text": "4,6 tỷ đồng"
              },
              {
                "id": "b",
                "text": "1,6 tỷ đồng"
              },
              {
                "id": "c",
                "text": "1,92 tỷ đồng"
              },
              {
                "id": "d",
                "text": "4,92 tỷ đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "3.200 khách × 600 nghìn = 1,92 tỷ đồng, trừ 0,32 tỷ còn 1,6 tỷ đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát 160 người có 40 người nói chắc chắn đến. Nhóm khách có 2.400 người, giả định 50% số đó đến thật. Nên chuẩn bị cho khoảng bao nhiêu khách?",
            "options": [
              {
                "id": "a",
                "text": "300"
              },
              {
                "id": "b",
                "text": "600"
              },
              {
                "id": "c",
                "text": "1.200"
              },
              {
                "id": "d",
                "text": "240"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "40 ÷ 160 = 25%. 2.400 × 25% × 50% = 300 khách.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Trước khi chọn giữa hai địa điểm, thông tin nào quan trọng nhất cần có?",
            "options": [
              {
                "id": "a",
                "text": "Màu tường của từng nơi"
              },
              {
                "id": "b",
                "text": "Số bài đăng của từng nơi trên mạng"
              },
              {
                "id": "c",
                "text": "Sức chứa được phép, lối thoát nạn, điện, giờ vào dàn dựng và điều kiện hủy"
              },
              {
                "id": "d",
                "text": "Tên của người chủ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đây là những yếu tố quyết định an toàn, khả năng thực hiện và rủi ro tài chính.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Trong 40 người trả lời khảo sát, 22 người chấm 9 đến 10, 12 người chấm 7 đến 8, 6 người chấm 0 đến 6. NPS là:",
            "options": [
              {
                "id": "a",
                "text": "55"
              },
              {
                "id": "b",
                "text": "16"
              },
              {
                "id": "c",
                "text": "85"
              },
              {
                "id": "d",
                "text": "40"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "22 ÷ 40 = 55%, 6 ÷ 40 = 15%, 55 − 15 = 40.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Trong bảng RACI, chữ I chỉ ai?",
            "options": [
              {
                "id": "a",
                "text": "Người làm việc"
              },
              {
                "id": "b",
                "text": "Người cần được báo tin"
              },
              {
                "id": "c",
                "text": "Người chịu trách nhiệm cuối cùng"
              },
              {
                "id": "d",
                "text": "Người cần hỏi ý kiến trước"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "I là người được báo tin về tiến độ hoặc kết quả, không tham gia quyết định.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Phải cắt phần giới thiệu của nhà tài trợ từ 5 phút còn 2 phút vì chương trình trễ. Cách làm nào giữ được quan hệ?",
            "options": [
              {
                "id": "a",
                "text": "Cắt và im lặng"
              },
              {
                "id": "b",
                "text": "Đổ lỗi cho người dẫn chương trình"
              },
              {
                "id": "c",
                "text": "Báo ngay cho đại diện nhà tài trợ, đề nghị cách bù và ghi vào báo cáo"
              },
              {
                "id": "d",
                "text": "Kéo dài chương trình thêm một giờ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Báo sớm, đề xuất bù quyền lợi và ghi lại cho thấy ban tổ chức tôn trọng thỏa thuận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Đêm diễn phải hoãn vì giông lớn. Thông báo nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "\"Đêm diễn hoãn vì giông mạnh. Vé được giữ nguyên hoặc hoàn tiền trong 14 ngày. Mời quý khách đi theo lối B, C\""
              },
              {
                "id": "b",
                "text": "\"Chương trình có chút thay đổi, mong thông cảm\""
              },
              {
                "id": "c",
                "text": "\"Do trời mưa, chúng tôi không chịu trách nhiệm\""
              },
              {
                "id": "d",
                "text": "Không thông báo để tránh hoang mang"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thông báo tốt nêu lý do, cách xử lý vé và việc khách cần làm ngay để an toàn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Chi phí cố định 50 triệu đồng, tài trợ 14 triệu đồng, giá vé 250 nghìn đồng, chi phí biến đổi 100 nghìn đồng mỗi khách. Số vé hòa vốn là:",
            "options": [
              {
                "id": "a",
                "text": "200"
              },
              {
                "id": "b",
                "text": "334"
              },
              {
                "id": "c",
                "text": "144"
              },
              {
                "id": "d",
                "text": "240"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "(50 − 14) triệu ÷ (250 − 100) nghìn = 36.000 ÷ 150 = 240 vé.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Khách đến 320 người trong 40 phút, mỗi khách mất 30 giây ở bàn đón. Cần ít nhất mấy bàn?",
            "options": [
              {
                "id": "a",
                "text": "2"
              },
              {
                "id": "b",
                "text": "4"
              },
              {
                "id": "c",
                "text": "8"
              },
              {
                "id": "d",
                "text": "6"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Một bàn phục vụ 2 khách mỗi phút, 40 phút được 80 khách. 320 ÷ 80 = 4 bàn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Chuỗi A dài 15 ngày và chuỗi B dài 11 ngày, làm song song. Nhóm có thêm một người. Nên đưa vào đâu?",
            "options": [
              {
                "id": "a",
                "text": "Chuỗi B vì ngắn hơn"
              },
              {
                "id": "b",
                "text": "Chia đều cho hai chuỗi"
              },
              {
                "id": "c",
                "text": "Chuỗi A vì đó là đường găng"
              },
              {
                "id": "d",
                "text": "Không chuỗi nào vì người không giúp được gì"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chỉ rút ngắn đường găng mới làm cả kế hoạch xong sớm hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Dự toán quà 200 phần × 30 nghìn đồng, thực tế 240 phần × 25 nghìn đồng. Phát biểu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Tổng bằng nhau, nhưng số phần tăng 40 và đơn giá giảm 5 nghìn đồng"
              },
              {
                "id": "b",
                "text": "Vượt dự toán 1,2 triệu đồng"
              },
              {
                "id": "c",
                "text": "Tiết kiệm 1 triệu đồng"
              },
              {
                "id": "d",
                "text": "Không có gì cần giải thích"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cả hai đều là 6 triệu đồng. Phần do số lượng là +1,2 triệu và phần do đơn giá là −1,2 triệu đồng, che nhau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Sau sự kiện, việc nào giúp nhóm giỏi hơn ở lần sau?",
            "options": [
              {
                "id": "a",
                "text": "Xóa nhóm chat cho gọn"
              },
              {
                "id": "b",
                "text": "Chỉ giữ lại ảnh đẹp"
              },
              {
                "id": "c",
                "text": "Chờ người khác nhận xét"
              },
              {
                "id": "d",
                "text": "Họp trong tuần, ghi bài học có người phụ trách và lưu nơi mọi người tìm được"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Bài học chỉ có ích khi được ghi lại cụ thể và có người đưa vào lần sau.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "evt_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Bạn dùng AI để tìm quy định về biểu diễn nghệ thuật. Bước tiếp theo đúng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chép câu trả lời vào kế hoạch"
              },
              {
                "id": "b",
                "text": "Mở văn bản gốc, kiểm tra ngày hiệu lực và hỏi cơ quan phụ trách"
              },
              {
                "id": "c",
                "text": "Hỏi AI lần nữa bằng cùng một câu"
              },
              {
                "id": "d",
                "text": "Bỏ qua phần thủ tục"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Quy định thay đổi và AI có thể sai, nên phải kiểm chứng ở nguồn gốc trước khi dùng.",
            "difficulty": "Thông hiểu",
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
      "id": "evt_ann_welcome",
      "classId": "public_lms_event_075419",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Tổ chức sự kiện (075419)!",
      "content": "Khóa học có 4 chương trong 6 tuần, bám theo đề cương 075419, luật và số liệu được kiểm tra vào tháng 12/2026. Bạn chỉ cần biết các phép tính cơ bản và cách dùng bảng tính. Hãy bắt đầu với bài hướng dẫn học 6 tuần, lập nhóm và chọn một sự kiện nhỏ để làm thật, rồi vào Chương 1. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-26T12:00:00Z"
    }
  ]
}
EVT_SEED_JSON;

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
