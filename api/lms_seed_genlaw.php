<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Pháp luật đại cương (070011)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/generalLawLmsSeed.ts (7 modules, 48 published items).
 */

function ensureGeneralLawFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_genlaw_070011';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['glw_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'GLW_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_genlaw_070011",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "070011",
    "title": "Pháp luật đại cương (070011) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 070011 (2 tín chỉ, 6 tuần). Gồm 30 bài giảng ngắn, 30 video, 55 flashcard, 68 câu trắc nghiệm và 2 bài tập. Bạn theo gia đình Hân, một gia đình hư cấu, qua sáu chương: nhà nước, pháp luật, hiến pháp và hành chính, dân sự và thừa kế, lao động và hôn nhân, hình sự và phòng chống tham nhũng. Mỗi bài mở bằng một câu hỏi đời thường, có tình huống giải theo bốn bước và nguồn kèm ngày hiệu lực. Luật được kiểm tra đến ngày 27 tháng 12 năm 2026.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "PLDC01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "30 giờ trực tuyến có hướng dẫn + 70 giờ tự học (Tổng 100 giờ • 2 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Trình bày được các kiến thức cơ bản về nhà nước và pháp luật; hệ thống cơ quan nhà nước và hệ thống pháp luật hiện hành của Việt Nam.",
        "CLO2 (K1): Giải thích được các quy định pháp luật cơ bản liên quan đến các tình huống trong cuộc sống và lĩnh vực nghề nghiệp trong tương lai.",
        "CLO3 (S1): Trình bày được các nguyên tắc tư duy phản biện và kỹ năng thuyết phục trong các tình huống pháp lý thực tế.",
        "CLO4 (S1): Nhận diện được các quy định pháp luật áp dụng đối với các trường hợp thực tế trong cuộc sống và hoạt động nghề nghiệp.",
        "CLO5 (A1): Nhận thức được trách nhiệm tuân thủ pháp luật, các chuẩn mực đạo đức và trách nhiệm xã hội trong hoạt động nghề nghiệp.",
        "CLO6 (A1): Nhận biết được sự thay đổi của các quy định pháp luật liên quan đến lĩnh vực nghề nghiệp trong bối cảnh hội nhập."
      ],
      "gradingWeights": {
        "quizPercent": 80,
        "assignmentPercent": 10,
        "completionPercent": 10
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (15g)",
          "topic": "Chương 1: Những vấn đề cơ bản về nhà nước",
          "activity": "Trực tuyến. Bài 1.1 đến 1.5, flashcard, quiz. Lập nhóm và chọn tình huống cho Bài tập 1."
        },
        {
          "week": "Tuần 2 (20g)",
          "topic": "Chương 2: Những vấn đề cơ bản về pháp luật",
          "activity": "Trực tuyến. Bài 2.1 đến 2.6, flashcard, quiz. Tra văn bản gốc cho Bài tập 1."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Luật Hiến pháp và Luật Hành chính",
          "activity": "Trực tuyến. Bài 3.1 đến 3.4, flashcard, quiz. Thuyết trình nhóm (10%)."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Luật Dân sự và Luật Tố tụng dân sự",
          "activity": "Trực tuyến. Bài 4.1 đến 4.5, flashcard, quiz. Trắc nghiệm Chương 1 đến 3 (20%)."
        },
        {
          "week": "Tuần 5 (20g)",
          "topic": "Chương 5: Luật Lao động và Luật Hôn nhân và gia đình",
          "activity": "Trực tuyến. Bài 5.1 đến 5.5, flashcard, quiz. Trắc nghiệm giữa kỳ (40%) và Bài tập 2 để luyện thêm."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Luật Hình sự, Tố tụng hình sự và phòng chống tham nhũng",
          "activity": "Trực tuyến. Bài 6.1 đến 6.5, flashcard, quiz. Làm đề tổng hợp trước khi thi cuối kỳ (20%)."
        }
      ],
      "capstoneScenario": {
        "title": "Một gia đình, sáu ngành luật, bốn bước lập luận",
        "description": "Nhóm chọn một chuyện đời thường, chia hai phe và tranh luận bằng Hiến pháp và luật hành chính. Sau đó, mỗi người viết một lá thư giải thích pháp luật cho một người thân đang gặp chuyện về tiền lương, di chúc hoặc thuê nhà.",
        "deliverables": [
          "Bài trình bày nhóm về một tình huống",
          "Bảng ba điều luật có số hiệu và ngày hiệu lực",
          "Thư giải thích pháp luật 500 đến 700 từ"
        ]
      },
      "resourcePortals": [
        {
          "name": "Bộ luật Lao động năm 2019, toàn văn",
          "url": "https://thuvienphapluat.vn/van-ban-trai-nghiem/Lao-dong-Tien-luong/Bo-Luat-lao-dong-2019-333670.aspx",
          "category": "Văn bản gốc"
        },
        {
          "name": "Bộ luật Hình sự năm 2026, số 36/2026/QH16",
          "url": "https://thuvienphapluat.vn/van-ban/Trach-nhiem-hinh-su/Bo-luat-Hinh-su-2026-so-36-2026-QH16-713738.aspx",
          "category": "Văn bản gốc"
        },
        {
          "name": "Văn bản hợp nhất Luật Xử lý vi phạm hành chính, số 171, tháng 9 năm 2026",
          "url": "https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/10/171-vbhn-vpqh.signed.pdf",
          "category": "Văn bản gốc"
        },
        {
          "name": "Danh sách 38 luật thông qua cuối năm 2026, Dân chủ và Pháp luật",
          "url": "https://danchuphapluat.vn/danh-sach-toan-van-38-luat-duoc-thong-qua-tai-ky-hop-thu-2-quoc-hoi-khoa-xvi-10925.html",
          "category": "Luật và chính sách"
        },
        {
          "name": "Chương trình lập pháp năm 2027, Báo Chính phủ",
          "url": "https://baochinhphu.vn/nghi-quyet-ve-chuong-trinh-lap-phap-nam-2027-102260930172336385.htm",
          "category": "Luật và chính sách"
        },
        {
          "name": "Nghị quyết 203/2025 sửa Hiến pháp, Kiểm toán nhà nước",
          "url": "https://www.sav.gov.vn/vi/bai-viet/nghi-quyet-so-2032025qh15-cua-quoc-hoi-sua-doi-bo-sung-mot-so-dieu-cua-hien-phap-nuoc-cong-hoa-xa-hoi-chu-nghia-viet-nam",
          "category": "Luật và chính sách"
        },
        {
          "name": "Ba hàng thừa kế theo pháp luật, Thư viện Pháp luật",
          "url": "https://thuvienphapluat.vn/phap-luat/cac-hang-thua-ke-theo-phap-luat-hieu-dung-de-tranh-tranh-chap-di-san-88431-245399.html",
          "category": "Giải thích dễ đọc"
        },
        {
          "name": "Lương tối thiểu từ năm 2027, LuatVietnam",
          "url": "https://luatvietnam.vn/tin-van-ban-moi/da-co-nghi-dinh-399-2026-nd-cp-quy-dinh-muc-luong-toi-thieu-ap-dung-tu-nam-2027-186-115035-article.html",
          "category": "Giải thích dễ đọc"
        }
      ]
    },
    "createdAt": "2026-12-27T12:00:00Z",
    "updatedAt": "2026-12-27T12:00:00Z"
  },
  "modules": [
    {
      "id": "glw_m00",
      "classId": "public_lms_genlaw_070011",
      "title": "Tổng quan & Định hướng học tập (070011)",
      "description": "Lộ trình 6 tuần (100 giờ), giáo trình, phiếu tra cứu và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "glw_m01",
      "classId": "public_lms_genlaw_070011",
      "title": "Chương 1: Những vấn đề cơ bản về nhà nước",
      "description": "Tuần 1 • CLO1 đến CLO6 • Nguồn gốc, đặc trưng, hình thức nhà nước, nhà nước pháp quyền và bộ máy Việt Nam",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "glw_m02",
      "classId": "public_lms_genlaw_070011",
      "title": "Chương 2: Những vấn đề cơ bản về pháp luật",
      "description": "Tuần 2 • CLO1 đến CLO6 • Đặc trưng của luật, hệ thống văn bản, quy phạm, quan hệ, vi phạm và lập luận",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "glw_m03",
      "classId": "public_lms_genlaw_070011",
      "title": "Chương 3: Luật Hiến pháp và Luật Hành chính",
      "description": "Tuần 3 • CLO1 đến CLO6 • Hiến pháp, quyền và nghĩa vụ, quyết định hành chính, xử phạt và Bài tập 1",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "glw_m04",
      "classId": "public_lms_genlaw_070011",
      "title": "Chương 4: Luật Dân sự và Luật Tố tụng dân sự",
      "description": "Tuần 4 • CLO1 đến CLO6 • Tài sản, hợp đồng, di chúc, chia thừa kế và ra tòa dân sự",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "glw_m05",
      "classId": "public_lms_genlaw_070011",
      "title": "Chương 5: Luật Lao động và Luật Hôn nhân và gia đình",
      "description": "Tuần 5 • CLO1 đến CLO6 • Hợp đồng lao động, tiền lương, nghỉ việc, kết hôn, ly hôn và Bài tập 2",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "glw_m06",
      "classId": "public_lms_genlaw_070011",
      "title": "Chương 6: Luật Hình sự, Tố tụng hình sự và phòng chống tham nhũng",
      "description": "Tuần 6 • CLO1 đến CLO6 • Tội phạm, hình phạt, vụ án hình sự, tham nhũng, theo dõi luật mới và đề tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i00_guide",
      "moduleId": "glw_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 6 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 070011, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **đọc được một văn bản pháp luật, tra được luật còn hiệu lực hay không và lập luận bốn bước** cho chuyện của chính mình: thuê phòng, đi làm, bị phạt, chia thừa kế, kết hôn. Bạn cũng biết khi nào cần dừng lại và tìm luật sư.\n\nKhóa học bám theo đề cương **Pháp luật đại cương (070011)**, học phần đại cương bắt buộc, 2 tín chỉ, **100 giờ**: 30 giờ trực tuyến có hướng dẫn và 70 giờ tự học, trong 6 tuần. Đề cương không yêu cầu môn học trước.\n\n**Tài liệu theo đề cương:**\n\n- Chu Hải Thanh (2024), *Giáo trình pháp luật đại cương*, NXB Đại học Quốc gia TP. Hồ Chí Minh.\n- Vũ Thị Bích Hường và cộng sự (2018), *Tập bài giảng Lý luận về Nhà nước*, NXB Hồng Đức.\n- Phan Nhật Thanh, Đỗ Minh Khôi, Vũ Thị Bích Hường (2019), *Tập bài giảng Lý luận về Nhà nước*.\n\nBài giảng, ví dụ và câu hỏi ở đây do ban biên tập **tự soạn** từ nguồn công khai, có ghi nguồn ở từng bài, không chép từ sách. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Phần được thêm so với đề cương:** thực hiện pháp luật và trách nhiệm pháp lý (Bài 2.5), lập luận pháp lý (Bài 2.6), cách theo dõi luật mới (Bài 6.5) và một bài tập cá nhân. Luật được kiểm tra đến ngày 27 tháng 12 năm 2026.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Trả lời câu hỏi đầu bài** trong một phút, trước khi xem gì khác.\n2. **Xem video**, ghi một điều mới và một điều muốn kiểm tra. Video do các kênh bên ngoài thực hiện, nhiều video ra trước các luật mới, nên khi khác nhau hãy theo bài đọc và văn bản gốc.\n3. **Đọc bài**, rồi che phần kết luận của ví dụ và tự lập luận trước.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 6 tuần:** mỗi tuần một chương. Tuần 2 và tuần 5 nặng nhất, mỗi tuần 20 giờ. Thuyết trình nhóm ở tuần 3; bài trắc nghiệm ở tuần 4; trắc nghiệm giữa kỳ ở tuần 5.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Trắc nghiệm tuần 4 | 20% | Quiz Chương 1 đến 3 |\n| Thuyết trình nhóm tuần 3 | 10% | Bài tập 1, và Bài tập 2 để luyện thêm |\n| Chuyên cần | 10% | Mức hoàn thành bài học |\n| Trắc nghiệm giữa kỳ tuần 5 | 40% | Quiz Chương 4 và 5 |\n| Thi cuối kỳ, trắc nghiệm | 20% | Quiz Chương 6 và đề tổng hợp 20 câu |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: quiz 80%, bài tập 10% và mức hoàn thành bài học 10%, khớp với tỷ trọng của đề cương. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc an toàn\n\n- **Đây là bài học, không phải tư vấn pháp lý.** Có tranh chấp thật, hãy hỏi luật sư, trung tâm trợ giúp pháp lý hoặc cơ quan có thẩm quyền.\n- **Luôn kiểm tra ngày hiệu lực.** Nhiều luật mới có hiệu lực từ ngày 1 tháng 3 năm 2027; xem bảng ở trang phiếu tra cứu.\n- **Che tên và giấy tờ** của người thật trong mọi bài nộp.\n- **Gia đình Hân là hư cấu.** Mọi con số trong ví dụ mở đầu bằng \"giả sử\" hay \"tình huống\" đều do ban biên tập đặt ra.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i00_tools",
      "moduleId": "glw_m00",
      "itemType": "ARTICLE",
      "title": "Phiếu tra cứu: gia đình Hân, khung bốn bước và bảng luật đang chuyển giao",
      "summary": "Nhân vật, khung lập luận, chín con số cần nhớ và bảng luật cũ, luật mới.",
      "externalUrl": "",
      "contentText": "## 1. Gia đình Hân\n\n| Nhân vật | Là ai? | Gặp chuyện gì? |\n| :--- | :--- | :--- |\n| Hân | Sinh viên 19 tuổi | Đặt cọc phòng trọ, làm thêm ở quán cà phê, bị dùng ảnh để quảng cáo |\n| Khoa | Anh trai, mới đi làm kế toán | Thử việc, làm thêm giờ, mua xe cũ, bị cho nghỉ việc |\n| Bố Phúc và mẹ Thu | Chủ tiệm tạp hóa | Đăng ký hộ kinh doanh, bị xử phạt, bị gợi ý đưa phong bì |\n| Bà Sáu | Bà nội | Lập di chúc, chia di sản của ông nội |\n| Cô Lan | Em gái của bố Phúc | Bị đụng xe, là người thừa kế |\n| Duy | Bạn của Hân, 20 tuổi | Vượt đèn đỏ, cho thuê tài khoản ngân hàng |\n\n## 2. Khung lập luận bốn bước\n\n1. **Vấn đề:** câu hỏi pháp lý là gì? Viết thành một câu có dấu hỏi.\n2. **Quy tắc:** điều nào, của văn bản nào, còn hiệu lực đến ngày nào?\n3. **Áp dụng:** sự việc nào khớp với từng phần của quy tắc? Bằng chứng ở đâu?\n4. **Kết luận:** trả lời thẳng câu hỏi ở bước một, nêu cả điều chưa chắc.\n\n## 3. Bảng số cần nhớ\n\n| Việc | Con số | Học ở |\n| :--- | :--- | :---: |\n| Khiếu nại, khởi kiện quyết định hành chính | 90 ngày, 1 năm | 3.4 |\n| Phạt tổ chức so với cá nhân | Gấp 2 lần | 3.4 |\n| Lãi vay tối đa | 20% một năm | 4.2 |\n| Phần thừa kế bắt buộc | Hai phần ba một suất | 4.4 |\n| Kháng cáo bản án | 15 ngày | 4.5, 6.3 |\n| Thử việc, trình độ cao đẳng trở lên | 60 ngày, lương từ 85% | 5.1 |\n| Làm thêm giờ | 150%, 200%, 300% | 5.2 |\n| Báo trước khi nghỉ việc | 45 ngày, 30 ngày, 3 ngày làm việc | 5.3 |\n| Mốc trộm cắp, lừa đảo | 5 triệu đồng | 6.1 |\n\n## 4. Luật đang chuyển giao\n\n| Lĩnh vực | Đang áp dụng (tháng 12 năm 2026) | Sắp thay |\n| :--- | :--- | :--- |\n| Hình sự | Bộ luật năm 2015, kèm quy định có lợi áp dụng từ ngày 3 tháng 12 năm 2026 | Bộ luật số 36/2026, từ ngày 1 tháng 3 năm 2027 |\n| Tố tụng hình sự | Bộ luật năm 2015 | Bộ luật số 50/2026, từ ngày 1 tháng 3 năm 2027 |\n| Hộ tịch, nuôi con nuôi | Luật năm 2014 và năm 2010 | Luật số 03/2026 và 31/2026, từ ngày 1 tháng 3 năm 2027 |\n| Xử phạt hành chính | Luật năm 2012, bản hợp nhất tháng 9 năm 2026 | Luật số 40/2026, từ ngày 1 tháng 1 năm 2028 |\n| Dân sự; hôn nhân và gia đình | Bộ luật năm 2015; Luật năm 2014 | Chưa có trong chương trình lập pháp năm 2027 |\n\n> [!TIP] Dùng trang này thế nào?\n> In ra hoặc lưu vào điện thoại. Trước mỗi bài tập, đánh dấu ngày bạn kiểm tra lại từng dòng ở bảng cuối.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i00_boluat",
      "moduleId": "glw_m00",
      "itemType": "DOCUMENT",
      "title": "Văn bản: Bộ luật Lao động năm 2019",
      "summary": "Toàn văn, dùng cho Chương 5 và Bài tập 2.",
      "externalUrl": "https://thuvienphapluat.vn/van-ban-trai-nghiem/Lao-dong-Tien-luong/Bo-Luat-lao-dong-2019-333670.aspx",
      "contentText": "Trang [Bộ luật Lao động năm 2019](https://thuvienphapluat.vn/van-ban-trai-nghiem/Lao-dong-Tien-luong/Bo-Luat-lao-dong-2019-333670.aspx) đăng toàn văn bộ luật. Hãy dùng nó để tập đọc một văn bản dài: xem mục lục, tìm Điều 20, Điều 25, Điều 35 và Điều 98, rồi so với các bảng ở Bài 5.1 đến 5.3. Từ ngày 1 tháng 3 năm 2027, phần ngày nghỉ lễ được sửa bởi Luật số 52/2026.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i01_origin",
      "moduleId": "glw_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Nhà nước từ đâu mà có?",
      "summary": "Bốn học thuyết ngoài Mác-xít và cách giải thích của chủ nghĩa Mác - Lênin.",
      "externalUrl": "https://www.youtube.com/watch?v=4nTAyECLzNw",
      "contentText": "> Câu hỏi của bài: **Nếu ngày mai không còn nhà nước, khu phố của bạn sẽ thiếu điều gì trước tiên?**\n\nHọc xong bài này, bạn so sánh được các học thuyết về nguồn gốc nhà nước và nêu được hai nguyên nhân theo quan điểm Mác - Lênin *(CLO1, CLO3)*.\n\nSuốt khóa học này, bạn sẽ đi cùng **gia đình Hân**, một gia đình hư cấu: Hân là sinh viên 19 tuổi, anh trai Khoa mới đi làm, bố Phúc và mẹ Thu bán tạp hóa, bà nội là bà Sáu. Mỗi chương, một chuyện đời thường của họ chạm vào một ngành luật. Chương này mở đầu bằng câu Hân hỏi ở bàn ăn: \"Vì sao mình phải nghe theo nhà nước?\"\n\n## 1. Các cách giải thích ngoài Mác-xít\n\n| Học thuyết | Nhà nước từ đâu ra? | Điểm yếu dễ thấy |\n| :--- | :--- | :--- |\n| **Thần quyền** | Do thượng đế tạo ra, vua thay trời trị dân | Không kiểm chứng được, dễ dùng để biện minh cho người cầm quyền |\n| **Gia trưởng** | Gia đình lớn dần thành họ, thành làng, thành nước; vua như người cha | Quyền lực công khác quyền của cha mẹ |\n| **Khế ước xã hội** | Mọi người thỏa thuận trao một phần quyền để được bảo vệ | Không có bản khế ước nào trong lịch sử, nhưng ý tưởng ảnh hưởng lớn đến hiến pháp hiện đại |\n| **Bạo lực** | Bên thắng trận lập bộ máy để cai trị bên thua | Không giải thích được những nhà nước ra đời không qua xâm lược |\n\n## 2. Quan điểm Mác - Lênin\n\nTheo quan điểm này, nhà nước **không tồn tại từ đầu và không vĩnh viễn**. Xã hội nguyên thủy sống theo thị tộc, của cải làm ra vừa đủ ăn, chưa có gì để tranh giành. Khi công cụ tốt hơn, của cải dư ra, một số người chiếm làm của riêng. Hai nguyên nhân dẫn đến nhà nước là:\n\n1. **Nguyên nhân kinh tế:** xuất hiện chế độ tư hữu về tư liệu sản xuất.\n2. **Nguyên nhân xã hội:** xã hội chia thành các giai cấp có lợi ích đối kháng đến mức không thể tự điều hòa.\n\n> [!EXAMPLE] Ví dụ 1: Từ kho lúa chung đến người gác kho\n> **Giả sử:** một thị tộc có 50 người, mỗi năm cần 10 tấn lúa để ăn. Trước kia họ làm ra đúng 10 tấn. Có công cụ kim loại, họ làm ra 14 tấn.\n>\n> **Câu hỏi mới:** 4 tấn dư thuộc về ai? Người giữ kho giữ luôn phần dư, cho người khác vay rồi thu lại nhiều hơn.\n>\n> **Rút ra:** khi có của dư và có người chiếm riêng, xuất hiện nhu cầu về một lực lượng đứng ra giữ trật tự. Đó là mầm mống của nhà nước theo cách giải thích này.\n\n> [!TIP] Đọc học thuyết như đọc lập luận\n> Đừng chỉ học thuộc tên. Với mỗi thuyết, hãy hỏi ba câu: **nó giải thích điều gì tốt, nó bỏ sót điều gì, và ai có lợi khi nhiều người tin nó?** Đây là bước đầu của tư duy phản biện mà cả khóa sẽ dùng.\n\n> Nguồn: [Luật Minh Khuê, các học thuyết về nguồn gốc nhà nước](https://luatminhkhue.vn/nguon-goc-cua-nha-nuoc-la-gi.aspx). Nhận xét về điểm yếu: ban biên tập.",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i01_features",
      "moduleId": "glw_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Điều gì khiến nhà nước khác một câu lạc bộ?",
      "summary": "Năm đặc trưng, hai mặt bản chất và các chức năng của nhà nước.",
      "externalUrl": "https://www.youtube.com/watch?v=FKvprf5u4b4",
      "contentText": "> Câu hỏi của bài: **Câu lạc bộ bóng đá cũng có chủ tịch, nội quy và phí hội viên. Vậy nhà nước khác ở đâu?**\n\nHọc xong bài này, bạn nhận ra năm đặc trưng của nhà nước và phân biệt bản chất với chức năng *(CLO1)*.\n\n## 1. Năm đặc trưng\n\n| Đặc trưng | Nhà nước | Câu lạc bộ của Khoa |\n| :--- | :--- | :--- |\n| Quyền lực công đặc biệt | Có quân đội, công an, tòa án, trại giam | Chỉ có thể loại hội viên |\n| Quản lý dân cư theo lãnh thổ | Ai sống trên địa bàn cũng chịu quản lý | Chỉ quản người tự nguyện vào |\n| Chủ quyền quốc gia | Độc lập với nước khác, tự quyết việc trong nước | Không có |\n| Ban hành pháp luật | Quy tắc bắt buộc với mọi người | Nội quy chỉ ràng buộc hội viên |\n| Quy định và thu thuế | Bắt buộc, để nuôi bộ máy và làm việc chung | Phí hội viên, không đóng thì thôi tham gia |\n\nVậy sự khác biệt nằm ở chỗ: bạn có thể rời câu lạc bộ, nhưng không thể tuyên bố \"tôi không tham gia pháp luật nữa\".\n\n## 2. Bản chất và chức năng\n\nNhà nước nào cũng có **hai mặt bản chất**. Mặt giai cấp: bảo vệ trước hết lợi ích của lực lượng cầm quyền. Mặt xã hội: lo việc chung như đường sá, trường học, chống dịch, giữ an ninh. Hai mặt luôn đi cùng nhau, nhưng tỷ lệ khác nhau tùy nước và tùy thời kỳ.\n\n**Chức năng** là những việc nhà nước làm để thực hiện bản chất ấy. Chức năng đối nội gồm giữ trật tự, bảo vệ quyền tự do của người dân, quản lý kinh tế, tổ chức văn hóa và giáo dục. Chức năng đối ngoại gồm bảo vệ lãnh thổ và hợp tác với nước khác. Nhà nước thực hiện chúng qua ba việc: làm luật, tổ chức thi hành luật và bảo vệ luật.\n\n> [!EXAMPLE] Ví dụ 2: Một buổi sáng của Hân có bao nhiêu nhà nước?\n> Hân bật vòi nước (tiêu chuẩn nước sạch), đi xe máy có biển số (đăng ký phương tiện), dừng đèn đỏ (luật giao thông), mua bánh mì ở quán có giấy tờ an toàn thực phẩm, rồi vào trường đại học được cấp phép mở ngành. **Mặt xã hội** của nhà nước có mặt trong từng việc. Khi một xe vượt đèn đỏ và bị phạt, **quyền lực công đặc biệt** mới lộ ra.\n\n> Nguồn: [Lawfirm.vn, khái niệm, bản chất và chức năng của nhà nước](https://lawfirm.vn/khai-niem-nguon-goc-ban-chat-va-chuc-nang-cua-nha-nuoc). Danh sách năm đặc trưng theo cách trình bày phổ biến trong giáo trình.",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i01_forms",
      "moduleId": "glw_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Vua, tổng thống và thủ tướng khác nhau thế nào?",
      "summary": "Hình thức chính thể, hình thức cấu trúc và chế độ chính trị.",
      "externalUrl": "https://www.youtube.com/watch?v=ihi4u7xW-lg",
      "contentText": "> Câu hỏi của bài: **Nước Anh có vua, nước Mỹ có tổng thống. Vậy nước nào dân chủ hơn?**\n\nHọc xong bài này, bạn mô tả một nhà nước bằng ba câu hỏi: ai đứng đầu, chia quyền theo vùng ra sao, cai trị bằng cách nào *(CLO1, CLO3)*.\n\n## 1. Câu hỏi thứ nhất: hình thức chính thể\n\n- **Quân chủ:** người đứng đầu lên ngôi do thừa kế. *Quân chủ tuyệt đối* trao toàn quyền cho vua. *Quân chủ lập hiến* để vua làm biểu tượng, còn nghị viện và thủ tướng điều hành, như Anh, Nhật Bản, Thái Lan.\n- **Cộng hòa:** cơ quan quyền lực được bầu theo nhiệm kỳ. Có cộng hòa tổng thống (Mỹ), cộng hòa đại nghị (Đức, Ấn Độ), cộng hòa hỗn hợp (Pháp) và cộng hòa xã hội chủ nghĩa (Việt Nam).\n\n## 2. Câu hỏi thứ hai: hình thức cấu trúc\n\n- **Đơn nhất:** một hiến pháp, một hệ thống pháp luật, một bộ máy từ trung ương xuống địa phương. Việt Nam thuộc nhóm này.\n- **Liên bang:** các bang có luật và cơ quan riêng bên cạnh luật liên bang. Cùng một hành vi có thể hợp pháp ở bang này mà bị phạt ở bang bên cạnh.\n\n## 3. Câu hỏi thứ ba: chế độ chính trị\n\nĐây là **cách** nhà nước thực hiện quyền lực: dân chủ (thuyết phục, tham gia, kiểm soát) hay phản dân chủ (áp đặt, cấm đoán). Hình thức chính thể không nói thay cho chế độ chính trị. Một nước có vua vẫn có thể bầu cử tự do, và một nước mang tên cộng hòa vẫn có thể độc tài.\n\n> [!EXAMPLE] Ví dụ 3: Mô tả Việt Nam trong ba dòng\n> **Chính thể:** cộng hòa xã hội chủ nghĩa; Quốc hội do dân bầu 5 năm một lần.\n>\n> **Cấu trúc:** đơn nhất; từ ngày 1 tháng 7 năm 2025, chính quyền địa phương chỉ còn hai cấp là cấp tỉnh và cấp xã.\n>\n> **Cách thực hiện quyền lực:** quyền lực nhà nước thống nhất, có phân công, phối hợp và kiểm soát giữa các cơ quan lập pháp, hành pháp, tư pháp (Điều 2 Hiến pháp).\n\n> [!WARNING] Lỗi hay gặp: Đoán chế độ từ tên nước\n> Câu hỏi đầu bài đánh lừa bạn ở đây. Vua Anh gần như không điều hành, nên không thể nói \"có vua thì kém dân chủ\". Muốn so mức dân chủ, hãy hỏi: người dân thay được người cầm quyền không, tòa án có độc lập không, báo chí có được phê bình không?\n\n> Nguồn: [Kiểm toán nhà nước, Nghị quyết 203/2025 sửa Hiến pháp](https://www.sav.gov.vn/vi/bai-viet/nghi-quyet-so-2032025qh15-cua-quoc-hoi-sua-doi-bo-sung-mot-so-dieu-cua-hien-phap-nuoc-cong-hoa-xa-hoi-chu-nghia-viet-nam). Ví dụ các nước: kiến thức chung.",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i01_ruleoflaw",
      "moduleId": "glw_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.4: Khi nhà nước cũng phải tuân theo luật",
      "summary": "Nhà nước pháp quyền là gì và nhận ra nó bằng dấu hiệu nào.",
      "externalUrl": "https://www.youtube.com/watch?v=-RAgnbwqFMc",
      "contentText": "> Câu hỏi của bài: **Cán bộ phường nói: \"Quy định là thế, chị cứ làm theo.\" Bạn có quyền hỏi \"quy định nào\" không?**\n\nHọc xong bài này, bạn giải thích nhà nước pháp quyền bằng lời của mình và dùng năm dấu hiệu để đánh giá một tình huống *(CLO1, CLO3, CLO5)*.\n\nTrong nhà nước cai trị *bằng* luật, luật là cây gậy của người cầm quyền. Trong **nhà nước pháp quyền**, chính người cầm quyền cũng đứng *dưới* luật. Điều 2 và Điều 8 Hiến pháp năm 2013 viết rằng Việt Nam là nhà nước pháp quyền xã hội chủ nghĩa của Nhân dân, do Nhân dân, vì Nhân dân, và nhà nước được tổ chức, hoạt động theo Hiến pháp và pháp luật.\n\n## 1. Năm dấu hiệu nhận biết\n\n1. **Hiến pháp đứng cao nhất;** văn bản trái Hiến pháp phải bị bãi bỏ.\n2. **Quyền lực bị kiểm soát;** không cơ quan nào vừa làm luật, vừa thi hành, vừa xét xử.\n3. **Quyền con người được bảo đảm** và chỉ bị hạn chế bằng luật.\n4. **Tòa án xét xử độc lập,** chỉ tuân theo pháp luật.\n5. **Luật công khai, dễ hiểu và ổn định,** để người dân biết trước hậu quả việc mình làm.\n\nCó một công thức ngắn giúp bạn nhớ: **người dân được làm những gì pháp luật không cấm; cơ quan nhà nước chỉ được làm những gì pháp luật cho phép.** Vì vậy câu hỏi \"quy định nào?\" ở đầu bài không phải là cãi lại. Nó là quyền của bạn, và là nghĩa vụ trả lời của cán bộ.\n\n> [!EXAMPLE] Ví dụ 4: Mẹ Thu và tờ giấy yêu cầu đóng góp\n> **Tình huống:** một người tự xưng cán bộ yêu cầu cửa hàng nộp 500.000 đồng \"phí trật tự\", không đưa văn bản.\n>\n> **Ba câu hỏi lịch sự:** anh chị công tác ở đơn vị nào; khoản này theo văn bản số mấy; có biên lai không?\n>\n> **Vì sao hỏi được:** thuế và phí bắt buộc phải có văn bản quy định. Không có căn cứ thì đó là khoản vận động tự nguyện, hoặc là lừa đảo.\n\n> [!TIP] Hỏi căn cứ mà vẫn giữ hòa khí\n> Thay vì \"Anh lấy quyền gì?\", hãy nói \"Anh cho em xin số văn bản để em đọc và làm cho đúng ạ\". Nội dung như nhau, nhưng câu sau dễ nhận được câu trả lời hơn. Kỹ năng thuyết phục trong pháp luật thường bắt đầu từ giọng điệu.\n\n> Nguồn: Hiến pháp năm 2013, Điều 2, 8, 14, 31 và 103; [Lawfirm.vn, khái niệm, bản chất và chức năng của nhà nước](https://lawfirm.vn/khai-niem-nguon-goc-ban-chat-va-chuc-nang-cua-nha-nuoc).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i01_apparatus",
      "moduleId": "glw_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.5: Ai làm việc gì trong bộ máy nhà nước Việt Nam?",
      "summary": "Từ Quốc hội đến ủy ban nhân dân cấp xã, sau lần sắp xếp năm 2025.",
      "externalUrl": "https://www.youtube.com/watch?v=u8rlqEDGyU0",
      "contentText": "> Câu hỏi của bài: **Bà Sáu muốn xin giấy xác nhận, Khoa muốn kiện công ty, Hân muốn góp ý cho một dự luật. Mỗi người gõ cửa nào?**\n\nHọc xong bài này, bạn nối đúng việc với cơ quan có thẩm quyền trong bộ máy hiện nay *(CLO1, CLO4)*.\n\n## 1. Các cơ quan ở trung ương\n\n| Cơ quan | Vai trò theo Hiến pháp | Ví dụ việc cụ thể |\n| :--- | :--- | :--- |\n| Quốc hội | Đại biểu cao nhất của Nhân dân; làm hiến pháp và luật, quyết định việc lớn, giám sát tối cao | Khóa XVI có 500 đại biểu, bầu ngày 15 tháng 3 năm 2026 |\n| Chủ tịch nước | Đứng đầu nhà nước, thay mặt nước về đối nội và đối ngoại | Công bố luật, quyết định đặc xá |\n| Chính phủ | Hành chính nhà nước cao nhất, thực hiện quyền hành pháp | Ban hành nghị định, điều hành các bộ |\n| Tòa án nhân dân | Xét xử, thực hiện quyền tư pháp | Ba cấp: tối cao, tỉnh, khu vực |\n| Viện kiểm sát nhân dân | Thực hành quyền công tố, kiểm sát hoạt động tư pháp | Truy tố bị can ra tòa |\n| Hội đồng bầu cử quốc gia | Tổ chức bầu cử đại biểu Quốc hội | Công bố kết quả bầu cử |\n| Kiểm toán nhà nước | Kiểm toán việc dùng tài chính và tài sản công | Kiểm toán một dự án cầu đường |\n\n## 2. Địa phương chỉ còn hai cấp\n\nNghị quyết 203/2025/QH15 sửa 5 trong 120 điều của Hiến pháp. Từ ngày 1 tháng 7 năm 2025, **cấp huyện kết thúc hoạt động**; địa phương chỉ còn cấp tỉnh (tỉnh, thành phố trực thuộc trung ương) và cấp xã (xã, phường, đặc khu). Mỗi cấp có Hội đồng nhân dân do dân bầu và Ủy ban nhân dân lo việc hành chính. Tòa án cấp huyện được thay bằng **tòa án nhân dân khu vực**.\n\n> [!EXAMPLE] Ví dụ 5: Ba người, ba cánh cửa\n> **Bà Sáu:** giấy tờ hộ tịch và xác nhận thường làm tại Ủy ban nhân dân cấp xã, nhiều loại nộp được trên Cổng dịch vụ công.\n>\n> **Khoa:** tranh chấp lao động sơ thẩm nộp đơn ở tòa án nhân dân khu vực, không phải ở ủy ban.\n>\n> **Hân:** góp ý dự luật trên cổng dự thảo trực tuyến của Quốc hội, hoặc gửi đại biểu Quốc hội nơi mình cư trú.\n\n> [!WARNING] Lỗi hay gặp: Dùng sơ đồ bộ máy cũ\n> Sách, video và bài mẫu trước tháng 7 năm 2025 vẫn ghi ba cấp chính quyền, tòa án cấp huyện và tòa án nhân dân cấp cao. **Cả ba điều đó không còn đúng.** Trước khi chép một sơ đồ, hãy xem ngày của nó.\n\n> Nguồn: [Thư viện Pháp luật, bộ máy nhà nước theo Hiến pháp](https://thuvienphapluat.vn/ma-so-thue/phap-luat-thue/bo-may-nha-nuoc-viet-nam-gom-nhung-co-quan-nao-theo-hien-phap-558102-200590.html); [VietnamPlus, 500 người trúng cử khóa XVI](https://www.vietnamplus.vn/500-nguoi-trung-cu-dai-bieu-quoc-hoi-khoa-xvi-post1100226.vnp); [Tuổi Trẻ, thẩm quyền tòa án khu vực](https://tuoitre.vn/quoc-hoi-chot-quy-dinh-tham-quyen-xet-xu-dan-su-cua-cac-toa-an-20250625085004792.htm)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Lấy ví dụ một quy tắc của lớp học và một điều luật. Nêu ba điểm khác nhau dựa trên năm đặc trưng.\n2. Chọn một nước ngoài Việt Nam và mô tả bằng ba câu hỏi ở Bài 1.3.\n3. Một video năm 2023 nói Việt Nam có ba cấp chính quyền địa phương. Câu ấy sai hay đúng?\n\n> [!NOTE] Đáp án\n> Câu 1: gợi ý là phạm vi áp dụng, ai ban hành, và hậu quả khi không làm theo. Câu 2: tùy nước bạn chọn; nhớ tách chính thể khỏi chế độ chính trị. Câu 3: đúng vào thời điểm quay video, nhưng sai nếu dùng để mô tả hiện nay, vì cấp huyện đã kết thúc từ ngày 1 tháng 7 năm 2025.",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i01_fc",
      "moduleId": "glw_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Nhà nước (9 thẻ)",
      "summary": "Nguồn gốc, đặc trưng, hình thức và bộ máy.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "glw_fc01_1",
            "front": "Hai nguyên nhân ra đời của nhà nước (Mác - Lênin)",
            "back": "Tư hữu về tư liệu sản xuất và mâu thuẫn giai cấp không thể điều hòa"
          },
          {
            "id": "glw_fc01_2",
            "front": "Thuyết khế ước xã hội",
            "back": "Người dân trao một phần quyền cho nhà nước để được bảo vệ"
          },
          {
            "id": "glw_fc01_3",
            "front": "Năm đặc trưng của nhà nước",
            "back": "Quyền lực công đặc biệt, quản lý dân cư theo lãnh thổ, chủ quyền, ban hành pháp luật, thu thuế"
          },
          {
            "id": "glw_fc01_4",
            "front": "Hai mặt bản chất của nhà nước",
            "back": "Mặt giai cấp và mặt xã hội"
          },
          {
            "id": "glw_fc01_5",
            "front": "Quân chủ lập hiến",
            "back": "Vua là biểu tượng, nghị viện và thủ tướng điều hành"
          },
          {
            "id": "glw_fc01_6",
            "front": "Nhà nước đơn nhất",
            "back": "Một hiến pháp, một hệ thống pháp luật, một bộ máy thống nhất"
          },
          {
            "id": "glw_fc01_7",
            "front": "Nhà nước pháp quyền",
            "back": "Nhà nước cũng phải đứng dưới Hiến pháp và pháp luật"
          },
          {
            "id": "glw_fc01_8",
            "front": "Hai cấp chính quyền địa phương",
            "back": "Cấp tỉnh và cấp xã, từ ngày 1 tháng 7 năm 2025"
          },
          {
            "id": "glw_fc01_9",
            "front": "Ba cấp tòa án",
            "back": "Tối cao, cấp tỉnh, khu vực"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i01_quiz",
      "moduleId": "glw_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Nhà nước (8 câu • 12 phút)",
      "summary": "Kiểm tra nguồn gốc, đặc trưng, hình thức và bộ máy nhà nước.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "glw_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Theo quan điểm Mác - Lênin, nguyên nhân kinh tế khiến nhà nước ra đời là gì?",
            "options": [
              {
                "id": "a",
                "text": "Các gia đình gộp lại thành làng"
              },
              {
                "id": "b",
                "text": "Mọi người ký một bản khế ước"
              },
              {
                "id": "c",
                "text": "Xuất hiện chế độ tư hữu về tư liệu sản xuất"
              },
              {
                "id": "d",
                "text": "Thượng đế chọn ra một vị vua"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ba phương án còn lại lần lượt gần với thuyết gia trưởng, khế ước xã hội và thần quyền.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "glw_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Điểm nào phân biệt rõ nhất nhà nước với một hiệp hội lớn có hàng triệu hội viên?",
            "options": [
              {
                "id": "a",
                "text": "Ban hành quy tắc bắt buộc với mọi người trên lãnh thổ và có lực lượng cưỡng chế"
              },
              {
                "id": "b",
                "text": "Có người đứng đầu"
              },
              {
                "id": "c",
                "text": "Có tiền đóng góp"
              },
              {
                "id": "d",
                "text": "Có trụ sở và con dấu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hiệp hội chỉ ràng buộc người tự nguyện tham gia và không có quyền lực công.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "glw_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Nhật Bản có Thiên hoàng, nhưng thủ tướng và nghị viện điều hành đất nước. Đây là hình thức chính thể nào?",
            "options": [
              {
                "id": "a",
                "text": "Cộng hòa tổng thống"
              },
              {
                "id": "b",
                "text": "Quân chủ lập hiến"
              },
              {
                "id": "c",
                "text": "Quân chủ tuyệt đối"
              },
              {
                "id": "d",
                "text": "Cộng hòa đại nghị"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Người đứng đầu kế thừa ngôi vị nên là quân chủ, và quyền lực bị hiến pháp giới hạn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "glw_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Cuối năm 2026, Hân cần nộp đơn khởi kiện đòi lại tiền cọc phòng trọ từ chủ nhà. Đơn vụ án dân sự sơ thẩm thường nộp ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Tòa án nhân dân cấp huyện"
              },
              {
                "id": "b",
                "text": "Ủy ban nhân dân cấp xã"
              },
              {
                "id": "c",
                "text": "Viện kiểm sát nhân dân"
              },
              {
                "id": "d",
                "text": "Tòa án nhân dân khu vực"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Từ ngày 1 tháng 7 năm 2025, tòa án khu vực thay tòa án cấp huyện và xét xử sơ thẩm phần lớn vụ dân sự.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "glw_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Cơ quan nào có quyền làm hiến pháp và luật ở Việt Nam?",
            "options": [
              {
                "id": "a",
                "text": "Chính phủ"
              },
              {
                "id": "b",
                "text": "Chủ tịch nước"
              },
              {
                "id": "c",
                "text": "Tòa án nhân dân tối cao"
              },
              {
                "id": "d",
                "text": "Quốc hội"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chính phủ ban hành nghị định để hướng dẫn, còn luật do Quốc hội thông qua.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "glw_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong buổi tranh luận, một bạn nói: \"Nước có vua thì chắc chắn kém dân chủ.\" Phản biện nào chặt chẽ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Bạn nói vậy là thiếu hiểu biết"
              },
              {
                "id": "b",
                "text": "Vua nào cũng tốt với dân"
              },
              {
                "id": "c",
                "text": "Chính thể và chế độ chính trị là hai câu hỏi khác nhau; ở quân chủ lập hiến, dân vẫn bầu ra người điều hành"
              },
              {
                "id": "d",
                "text": "Việt Nam không có vua nên không cần bàn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phản biện tốt nhắm vào lập luận, tách khái niệm bị trộn và đưa ra phản ví dụ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "glw_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào nói đúng tinh thần nhà nước pháp quyền?",
            "options": [
              {
                "id": "a",
                "text": "Cơ quan nhà nước chỉ được làm những gì pháp luật cho phép"
              },
              {
                "id": "b",
                "text": "Người dân chỉ được làm những gì cơ quan cho phép"
              },
              {
                "id": "c",
                "text": "Luật chỉ dành cho người dân, không dành cho cán bộ"
              },
              {
                "id": "d",
                "text": "Có nhiều luật là đủ gọi là pháp quyền"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người cầm quyền cũng chịu sự ràng buộc của luật; số lượng luật không phải thước đo.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "glw_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Từ ngày 1 tháng 7 năm 2025, chính quyền địa phương ở Việt Nam thay đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Bỏ cấp xã, giữ cấp huyện"
              },
              {
                "id": "b",
                "text": "Kết thúc cấp huyện, còn cấp tỉnh và cấp xã"
              },
              {
                "id": "c",
                "text": "Thêm một cấp vùng"
              },
              {
                "id": "d",
                "text": "Không thay đổi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thay đổi này đi kèm việc sửa Hiến pháp bằng Nghị quyết 203/2025.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i02_whatislaw",
      "moduleId": "glw_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Luật khác nội quy và đạo đức ở chỗ nào?",
      "summary": "Khái niệm, đặc trưng, vai trò của pháp luật và quan hệ với kinh tế, nhà nước.",
      "externalUrl": "https://www.youtube.com/watch?v=juSYE8uHk0E",
      "contentText": "> Câu hỏi của bài: **Không giữ thang máy cho người già và không trả tiền thuê nhà đều đáng trách. Vì sao chỉ một việc đưa bạn ra tòa?**\n\nHọc xong bài này, bạn nêu bốn đặc trưng của pháp luật và xếp đúng một quy tắc vào nhóm pháp luật, đạo đức hay nội quy *(CLO1, CLO3)*.\n\n**Pháp luật** là hệ thống quy tắc xử sự bắt buộc chung, do nhà nước ban hành hoặc thừa nhận và bảo đảm thực hiện, nhằm điều chỉnh các quan hệ xã hội. Câu này dài, nhưng tách ra chỉ có bốn đặc trưng:\n\n| Đặc trưng | Nghĩa là | Thử với hợp đồng thuê phòng của Hân |\n| :--- | :--- | :--- |\n| Quy phạm phổ biến | Áp dụng nhiều lần, cho mọi người ở vào hoàn cảnh đó | Quy định về đặt cọc dùng cho mọi người thuê |\n| Quyền lực nhà nước, bắt buộc chung | Được bảo đảm bằng cưỡng chế | Thua kiện mà không trả thì bị thi hành án |\n| Xác định chặt chẽ về hình thức | Viết rõ, có số, có ngày, có điều khoản | Điều 328 Bộ luật Dân sự năm 2015 |\n| Tính hệ thống | Văn bản dưới không trái văn bản trên | Nội quy nhà trọ không được trái luật |\n\n## 1. Pháp luật, đạo đức, tập quán, nội quy\n\nChúng chồng lên nhau nhiều hơn ta nghĩ. \"Không lấy của người khác\" vừa là đạo đức vừa là luật. \"Giữ thang máy cho người già\" chỉ là đạo đức: hậu quả là bị chê trách, không phải bị phạt. \"Trong nhà trọ không nấu ăn sau 22 giờ\" là nội quy: ràng buộc người đã đồng ý ở đó.\n\n## 2. Pháp luật với kinh tế và nhà nước\n\n- **Với kinh tế:** kinh tế quyết định nội dung của luật. Có giao dịch trên mạng thì mới có luật giao dịch điện tử. Ngược lại, luật tốt mở đường cho kinh tế, luật lỗi thời cản đường.\n- **Với nhà nước:** nhà nước làm ra luật, nhưng khi đã ban hành thì chính nhà nước cũng bị luật ràng buộc, như Bài 1.4.\n\n> [!EXAMPLE] Ví dụ 1: Xếp nhóm năm quy tắc của nhà Hân\n> (a) Đội mũ bảo hiểm khi đi xe máy: **pháp luật**. (b) Mời người lớn trước khi ăn: **tập quán, đạo đức**. (c) Nộp bài đúng hạn cho lớp: **nội quy**. (d) Trả lương cho nhân viên đúng hạn: **pháp luật**. (e) Không nói xấu người đã khuất: thường là **đạo đức**, nhưng nếu vu khống thì trở thành **pháp luật**.\n\n> Nguồn: phần khái niệm theo cách trình bày phổ biến trong giáo trình; điều luật đặt cọc: [Thư viện Pháp luật](https://thuvienphapluat.vn/phap-luat/hop-dong-dat-coc-co-can-phai-cong-chung-hay-khong-viec-cong-chung-hop-dong-dat-coc-duoc-thuc-hien-n-414438-12144.html).",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i02_sources",
      "moduleId": "glw_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Luật, nghị định, thông tư: cái nào lớn hơn?",
      "summary": "Văn bản quy phạm pháp luật, tập quán pháp và án lệ.",
      "externalUrl": "https://www.youtube.com/watch?v=2nr54tprb0I",
      "contentText": "> Câu hỏi của bài: **Thông tư nói một đằng, nghị định nói một nẻo. Bạn làm theo cái nào?**\n\nHọc xong bài này, bạn xếp đúng thứ bậc văn bản, xử lý khi hai văn bản khác nhau và biết khi nào tập quán hay án lệ được dùng *(CLO1, CLO4, CLO6)*.\n\n## 1. Chiếc thang văn bản\n\n| Bậc | Văn bản | Ai ban hành? |\n| :---: | :--- | :--- |\n| 1 | Hiến pháp | Quốc hội |\n| 2 | Bộ luật, luật, nghị quyết | Quốc hội |\n| 3 | Pháp lệnh, nghị quyết; lệnh, quyết định | Ủy ban Thường vụ Quốc hội; Chủ tịch nước |\n| 4 | Nghị định, nghị quyết | Chính phủ |\n| 5 | Quyết định | Thủ tướng Chính phủ |\n| 6 | Nghị quyết | Hội đồng Thẩm phán Tòa án nhân dân tối cao |\n| 7 | Thông tư | Bộ trưởng, Chánh án tối cao, Viện trưởng tối cao, Tổng Kiểm toán |\n| 8 | Nghị quyết, quyết định cấp tỉnh, rồi cấp xã | Hội đồng nhân dân, Ủy ban nhân dân |\n\nBảng rút gọn theo Điều 4 Luật Văn bản quy phạm pháp luật số 32/2026/QH16, có hiệu lực từ ngày 1 tháng 3 năm 2027. Luật đang áp dụng đến hết tháng 2 năm 2027 là Luật số 64/2025/QH15.\n\n## 2. Khi hai văn bản khác nhau\n\n1. **Khác bậc:** theo văn bản ở bậc cao hơn. Nghị định thắng thông tư.\n2. **Cùng một cơ quan ban hành:** hiện nay theo văn bản ra sau. Từ ngày 1 tháng 3 năm 2027, Điều 68 của luật mới yêu cầu xét **quy định cụ thể hơn cho lĩnh vực đó trước**, rồi mới xét văn bản ra sau.\n3. **Luôn kiểm tra ngày hiệu lực,** vì văn bản mới ký có thể chưa áp dụng.\n\n## 3. Tập quán pháp và án lệ\n\n**Tập quán pháp** là thói quen lâu đời được nhà nước thừa nhận. Theo Bộ luật Dân sự, tập quán chỉ được dùng khi các bên không thỏa thuận và luật không quy định, và không trái nguyên tắc cơ bản.\n\n**Án lệ** là lập luận trong một bản án đã có hiệu lực, được Tòa án nhân dân tối cao chọn và công bố để các tòa tham khảo khi xử vụ tương tự. Đến tháng 9 năm 2026, Việt Nam có 90 án lệ, trong đó 8 án lệ mới áp dụng từ ngày 1 tháng 7 năm 2026.\n\n> [!EXAMPLE] Ví dụ 2: Một chục là mấy quả?\n> **Chuyện:** mẹ Thu đặt \"một chục cam\" từ một nhà vườn miền Tây. Nhà vườn giao 12 quả, vì ở vùng ấy \"chục\" quen tính 12. Khi mẹ Thu bán lại cho khách ở nơi khác, khách chỉ mong 10 quả.\n>\n> **Câu hỏi pháp lý:** hợp đồng không ghi rõ con số, luật cũng không quy định \"một chục\" ở chợ là mấy. Khi đó tập quán nơi giao kết có thể được dùng để giải thích.\n>\n> **Rút ra:** ghi con số vào đơn hàng thì không ai phải cãi nhau về tập quán.\n\n> [!WARNING] Lỗi hay gặp: Đọc thông tư mà quên luật mẹ\n> Nghị định và thông tư thường dễ hiểu hơn nên nhiều người chỉ đọc chúng. Nhưng khi luật mẹ đổi, văn bản hướng dẫn có thể hết hiệu lực theo. Hãy tìm **văn bản hợp nhất** mới nhất: từ ngày 1 tháng 3 năm 2027, bản hợp nhất là căn cứ chính thức để trích dẫn (Điều 75 luật mới).\n\n> Nguồn: [Thư viện Pháp luật, hệ thống văn bản từ 1/3/2027](https://thuvienphapluat.vn/lao-dong-tien-luong/he-thong-van-ban-quy-pham-phap-luat-tu-01032027-ra-sao-69754.html); [LuatVietnam, điểm mới của luật năm 2026](https://luatvietnam.vn/linh-vuc-khac/9-diem-moi-cua-luat-van-ban-quy-pham-phap-luat-2026-883-116744-article.html); [danh sách 90 án lệ](https://thuvienphapluat.vn/banan/tin-tuc/tong-hop-82-an-le-da-duoc-cong-bo-o-viet-nam-duoc-cap-nhat-moi-nhat-2026-6712.html)",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i02_norms",
      "moduleId": "glw_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Mổ xẻ một điều luật",
      "summary": "Giả định, quy định, chế tài và cách các quy phạm ghép thành hệ thống.",
      "externalUrl": "https://www.youtube.com/watch?v=MZcuLtEOt4Q",
      "contentText": "> Câu hỏi của bài: **Đọc một điều luật dài năm dòng mà không hiểu, bạn nên bắt đầu từ chữ nào?**\n\nHọc xong bài này, bạn tách một quy phạm thành ba bộ phận và chỉ ra nó thuộc ngành luật nào *(CLO1, CLO4)*.\n\n## 1. Ba bộ phận của quy phạm\n\n- **Giả định:** ai, trong hoàn cảnh nào?\n- **Quy định:** được làm, phải làm hay không được làm gì?\n- **Chế tài:** làm sai thì chịu hậu quả gì?\n\nBa phần không nhất thiết nằm cùng một chỗ. Chế tài thường ở văn bản khác, như nghị định xử phạt. Vì vậy đọc xong \"không được làm\" mà chưa thấy mức phạt thì chưa có nghĩa là không bị phạt.\n\n> [!EXAMPLE] Ví dụ 3: Công ty giữ bằng gốc của Khoa\n> **Điều luật:** người sử dụng lao động không được giữ bản chính giấy tờ tùy thân, văn bằng, chứng chỉ của người lao động (Điều 17 Bộ luật Lao động năm 2019).\n>\n> **Giả định:** người sử dụng lao động, khi giao kết và thực hiện hợp đồng lao động.\n>\n> **Quy định:** không được giữ bản chính.\n>\n> **Chế tài:** không có trong điều này; nằm ở nghị định xử phạt vi phạm hành chính về lao động.\n\n## 2. Từ một quy phạm đến cả hệ thống\n\nNhiều quy phạm cùng loại ghép thành **chế định** (ví dụ chế định thừa kế). Nhiều chế định ghép thành **ngành luật** (luật dân sự). Các ngành luật tạo thành hệ thống pháp luật. Người ta phân ngành dựa vào hai câu hỏi: luật điều chỉnh **quan hệ nào** và bằng **phương pháp nào**.\n\n| Ngành luật | Quan hệ được điều chỉnh | Phương pháp chính | Học ở |\n| :--- | :--- | :--- | :---: |\n| Hiến pháp | Nền tảng chính trị, quyền công dân | Định ra nguyên tắc | 3 |\n| Hành chính | Quản lý nhà nước | Mệnh lệnh, một bên ra quyết định | 3 |\n| Dân sự | Tài sản, nhân thân, thừa kế | Bình đẳng, thỏa thuận | 4 |\n| Lao động | Người lao động và người sử dụng lao động | Thỏa thuận, có mức sàn bảo vệ | 5 |\n| Hôn nhân và gia đình | Vợ chồng, cha mẹ và con | Tự nguyện, bình đẳng | 5 |\n| Hình sự | Nhà nước và người phạm tội | Quyền uy, trừng trị và giáo dục | 6 |\n\n> [!TIP] Gạch chân động từ trước\n> Câu trả lời cho câu hỏi đầu bài: hãy tìm **\"được\", \"phải\", \"không được\"**. Đó là phần quy định. Nhìn về trước nó để tìm giả định, rồi tìm chế tài ở điều khác hoặc văn bản khác.\n\n> Nguồn: [Thư viện Pháp luật, Bộ luật Lao động năm 2019](https://thuvienphapluat.vn/van-ban-trai-nghiem/Lao-dong-Tien-luong/Bo-Luat-lao-dong-2019-333670.aspx)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i02_relations",
      "moduleId": "glw_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Từ ly trà đá đến quan hệ pháp luật",
      "summary": "Chủ thể, nội dung, khách thể và sự kiện pháp lý.",
      "externalUrl": "https://www.youtube.com/watch?v=oBE0qxl4MhQ",
      "contentText": "> Câu hỏi của bài: **Hai người bạn hẹn nhau đi ăn rồi một người không đến. Có quan hệ pháp luật nào ở đây không?**\n\nHọc xong bài này, bạn chỉ ra ba yếu tố của một quan hệ pháp luật và sự kiện làm nó phát sinh, thay đổi hay chấm dứt *(CLO1, CLO4)*.\n\n**Quan hệ pháp luật** là quan hệ xã hội được pháp luật điều chỉnh, trong đó các bên có quyền và nghĩa vụ được nhà nước bảo đảm. Hẹn ăn tối chỉ là quan hệ bạn bè. Nhưng nếu hai người góp tiền đặt bàn, việc trả lại tiền góp đã có thể là chuyện của luật dân sự.\n\n## 1. Ba yếu tố\n\n1. **Chủ thể:** cá nhân, tổ chức có đủ *năng lực pháp luật* (khả năng có quyền) và *năng lực hành vi* (khả năng tự mình thực hiện).\n2. **Nội dung:** quyền và nghĩa vụ của mỗi bên.\n3. **Khách thể:** lợi ích các bên hướng tới, như tài sản, công việc, danh dự.\n\n| Độ tuổi | Giao dịch dân sự được tự làm |\n| :--- | :--- |\n| Dưới 6 tuổi | Không; người đại diện làm thay |\n| Từ đủ 6 đến dưới 15 tuổi | Việc nhỏ hằng ngày phù hợp lứa tuổi; việc khác cần người đại diện đồng ý |\n| Từ đủ 15 đến dưới 18 tuổi | Phần lớn giao dịch, trừ nhà đất, tài sản phải đăng ký và việc luật đòi hỏi đồng ý |\n| Từ đủ 18 tuổi | Mọi giao dịch, trừ khi bị mất hoặc hạn chế năng lực |\n\n## 2. Sự kiện pháp lý\n\nQuan hệ pháp luật không tự nhiên có. Nó cần một **sự kiện pháp lý**: *hành vi* (ký hợp đồng, gây tai nạn) hoặc *sự biến* xảy ra ngoài ý muốn (sinh ra, chết đi, bão lũ). Một sự kiện có thể kéo theo nhiều quan hệ cùng lúc.\n\n> [!EXAMPLE] Ví dụ 4: Ngày ông nội mất, luật làm việc gì?\n> **Sự kiện:** ông nội của Hân qua đời. Đây là sự biến.\n>\n> **Chấm dứt:** hôn nhân giữa ông và bà Sáu; hợp đồng mà ông phải tự mình thực hiện.\n>\n> **Phát sinh:** quan hệ thừa kế giữa ông và những người được hưởng di sản; nghĩa vụ đăng ký khai tử của người thân.\n>\n> **Rút ra:** một sự kiện, ít nhất bốn quan hệ. Bạn sẽ chia phần di sản này ở Bài 4.4.\n\n> Nguồn: Bộ luật Dân sự năm 2015, Điều 16 đến 24; kiến thức giáo trình về quan hệ pháp luật.",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i02_breach",
      "moduleId": "glw_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Làm đúng, làm sai và cái giá phải trả",
      "summary": "Bốn hình thức thực hiện pháp luật, vi phạm pháp luật và bốn loại trách nhiệm.",
      "externalUrl": "https://www.youtube.com/watch?v=EsjfYCxcbPg",
      "contentText": "> Câu hỏi của bài: **Đứng yên không làm gì cũng có thể là tuân theo luật, và cũng có thể là phạm luật. Khi nào là khi nào?**\n\nHọc xong bài này, bạn gọi đúng tên bốn hình thức thực hiện pháp luật và xác định loại trách nhiệm pháp lý trong một tình huống *(CLO2, CLO4, CLO5)*.\n\n## 1. Bốn hình thức thực hiện\n\n| Hình thức | Bạn làm gì? | Ví dụ của Khoa |\n| :--- | :--- | :--- |\n| **Tuân thủ** | Không làm điều bị cấm | Không lái xe sau khi uống rượu |\n| **Thi hành** | Chủ động làm điều bắt buộc | Đăng ký nghĩa vụ quân sự |\n| **Sử dụng** | Làm điều được phép, có thể không làm | Khởi kiện công ty nợ lương |\n| **Áp dụng** | Cơ quan có thẩm quyền ra quyết định cho một trường hợp cụ thể | Ủy ban nhân dân đăng ký kết hôn cho hai người |\n\nVậy câu trả lời cho câu hỏi đầu bài: đứng yên là đúng khi luật **cấm** làm, và là sai khi luật **bắt buộc** làm, ví dụ thấy người nguy hiểm tính mạng mà có điều kiện cứu lại bỏ đi.\n\n## 2. Khi nào là vi phạm pháp luật?\n\nCần đủ **bốn dấu hiệu**: có hành vi thật (không phạt suy nghĩ); hành vi trái pháp luật; người làm có lỗi, cố ý hoặc vô ý; và người đó có năng lực trách nhiệm pháp lý, tức đủ tuổi và nhận thức được. Thiếu một dấu hiệu thì chưa phải vi phạm.\n\n| Loại | Xâm phạm điều gì? | Trách nhiệm |\n| :--- | :--- | :--- |\n| Hình sự | Hành vi nguy hiểm cho xã hội, có trong Bộ luật Hình sự | Hình phạt do tòa án tuyên |\n| Hành chính | Quy tắc quản lý nhà nước, chưa đến mức tội phạm | Cảnh cáo, phạt tiền và biện pháp khác |\n| Dân sự | Tài sản, nhân thân, hợp đồng của người khác | Bồi thường, trả lại, xin lỗi công khai |\n| Kỷ luật | Kỷ luật lao động, công vụ, học tập | Khiển trách đến sa thải, buộc thôi học |\n\n> [!EXAMPLE] Ví dụ 5: Một cú va xe, hai loại trách nhiệm\n> **Tình huống:** Duy, bạn của Hân, 20 tuổi, vượt đèn đỏ và làm hỏng xe của cô Lan. Sửa xe hết 3.200.000 đồng. Không ai bị thương.\n>\n> **Bốn dấu hiệu:** có hành vi, trái luật giao thông, có lỗi, đủ tuổi. Đủ cả bốn.\n>\n> **Trách nhiệm:** hành chính vì vượt đèn đỏ, và dân sự vì phải bồi thường 3.200.000 đồng. Nộp phạt cho nhà nước **không thay** cho bồi thường cho cô Lan.\n\n**Ý thức pháp luật** là phần còn lại phía sau mọi quy định: hiểu biết, thái độ và thói quen của mỗi người. Người dừng đèn đỏ lúc nửa đêm khi không có ai nhìn là người có ý thức pháp luật, không chỉ sợ bị phạt.\n\n> Nguồn: [Thư viện Pháp luật, bốn hình thức thực hiện pháp luật](https://thuvienphapluat.vn/phap-luat/thuc-hien-phap-luat-la-gi-thuc-hien-phap-luat-co-nhung-hinh-thuc-nao-phan-biet-cac-hinh-thuc-thuc-h-549015-178043.html); [Luật Minh Khuê, các loại vi phạm](https://luatminhkhue.vn/phan-biet-cac-loai-vi-pham-phap-luat-trach-nhiem-phap-luat.aspx)",
      "config": {},
      "estimatedMinutes": 36,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i02_reasoning",
      "moduleId": "glw_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.6: Lập luận pháp lý bốn bước",
      "summary": "Tra luật, lập luận theo khung bốn bước và thuyết phục mà không cãi nhau.",
      "externalUrl": "https://www.youtube.com/watch?v=DISqerGyOhQ",
      "contentText": "> Câu hỏi của bài: **Bạn biết mình đúng, nhưng nói mãi chủ nhà vẫn không trả cọc. Thiếu điều gì trong lời nói của bạn?**\n\nHọc xong bài này, bạn tìm đúng điều luật còn hiệu lực và viết một lập luận bốn bước *(CLO3, CLO4, CLO6)*.\n\n## 1. Khung bốn bước\n\n1. **Vấn đề:** câu hỏi pháp lý cần trả lời, viết thành một câu.\n2. **Quy tắc:** điều luật nào, còn hiệu lực không?\n3. **Áp dụng:** ghép từng sự việc vào từng điều kiện của điều luật.\n4. **Kết luận:** trả lời câu hỏi ở bước một, nêu mức chắc chắn.\n\nTrong tiếng Anh, khung này gọi là IRAC (Issue, Rule, Application, Conclusion). Bước hay bị bỏ qua nhất là bước ba: nhiều người nêu luật rồi nhảy thẳng đến kết luận.\n\n> [!EXAMPLE] Ví dụ 6: Hân đòi lại 2 triệu tiền cọc\n> **Sự việc:** Hân đặt cọc 2.000.000 đồng để giữ một phòng trọ. Giấy cọc ghi ngày nhận phòng. Trước ngày đó, chủ nhà cho người khác thuê vì được trả giá cao hơn.\n>\n> **Vấn đề:** chủ nhà phải trả lại bao nhiêu?\n>\n> **Quy tắc:** Điều 328 Bộ luật Dân sự năm 2015: bên nhận cọc từ chối giao kết thì trả lại tiền cọc và một khoản tương đương, trừ khi có thỏa thuận khác.\n>\n> **Áp dụng:** khoản tiền được ghi rõ là đặt cọc; chủ nhà là bên từ chối; giấy cọc không có thỏa thuận khác.\n>\n> **Kết luận:** Hân có cơ sở yêu cầu 4.000.000 đồng. Nếu giấy chỉ ghi \"tiền giữ chỗ\", kết luận sẽ kém chắc hơn.\n\n## 2. Tìm luật ở đâu và thuyết phục ra sao?\n\n- **Tra cứu:** Cơ sở dữ liệu quốc gia về pháp luật (vbpl.vn) và Công báo. Luôn xem ba dòng: số văn bản, ngày hiệu lực, tình trạng.\n- **Tách sự việc khỏi cảm xúc:** \"Ngày 5 anh cho người khác thuê\" mạnh hơn \"Anh lừa em\".\n- **Nói thay phía bên kia trước:** nêu lý lẽ tốt nhất của họ, rồi mới trả lời.\n- **Chừa một lối ra:** đề nghị một phương án mà bên kia có thể đồng ý trong danh dự.\n\n> [!WARNING] Lỗi hay gặp: Tin điều luật do AI hoặc mạng xã hội đưa ra\n> AI có thể viết ra số điều không tồn tại hoặc đã hết hiệu lực, với giọng rất tự tin. Hãy mở văn bản gốc và **đọc chính điều đó** trước khi dùng. Khóa học này cũng chỉ là tài liệu học tập, không thay cho tư vấn của luật sư.\n\n> Nguồn: [Thư viện Pháp luật, đặt cọc theo Điều 328](https://thuvienphapluat.vn/phap-luat/hop-dong-dat-coc-co-can-phai-cong-chung-hay-khong-viec-cong-chung-hop-dong-dat-coc-duoc-thuc-hien-n-414438-12144.html)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Tách giả định, quy định, chế tài của câu: \"Người điều khiển xe máy phải đội mũ bảo hiểm; vi phạm thì bị phạt tiền.\"\n2. Em trai 12 tuổi của Duy bán chiếc điện thoại 9 triệu đồng mà bố mẹ không biết. Giao dịch có vững không?\n3. Viết lập luận bốn bước cho cô Lan để yêu cầu Duy trả 3.200.000 đồng.\n\n> [!NOTE] Đáp án\n> Câu 1: giả định là người điều khiển xe máy; quy định là phải đội mũ; chế tài là phạt tiền. Câu 2: không vững, vì 12 tuổi chỉ được tự làm việc nhỏ hằng ngày; người đại diện có thể yêu cầu tòa án tuyên vô hiệu. Câu 3: quy tắc là người gây thiệt hại do lỗi phải bồi thường (Điều 584 Bộ luật Dân sự); phần áp dụng cần nêu hành vi, lỗi, thiệt hại và quan hệ nhân quả, kèm hóa đơn sửa xe.",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i02_fc",
      "moduleId": "glw_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Pháp luật (10 thẻ)",
      "summary": "Đặc trưng, nguồn luật, quan hệ pháp luật và trách nhiệm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "glw_fc02_1",
            "front": "Bốn đặc trưng của pháp luật",
            "back": "Quy phạm phổ biến, bắt buộc chung bằng quyền lực nhà nước, chặt chẽ về hình thức, có hệ thống"
          },
          {
            "id": "glw_fc02_2",
            "front": "Ba nguồn luật ở Việt Nam",
            "back": "Văn bản quy phạm pháp luật, tập quán pháp, án lệ"
          },
          {
            "id": "glw_fc02_3",
            "front": "Nghị định và thông tư",
            "back": "Chính phủ ban hành nghị định; bộ trưởng ban hành thông tư; nghị định cao hơn"
          },
          {
            "id": "glw_fc02_4",
            "front": "Ba bộ phận của quy phạm",
            "back": "Giả định, quy định, chế tài"
          },
          {
            "id": "glw_fc02_5",
            "front": "Ba yếu tố của quan hệ pháp luật",
            "back": "Chủ thể, nội dung, khách thể"
          },
          {
            "id": "glw_fc02_6",
            "front": "Sự kiện pháp lý",
            "back": "Hành vi hoặc sự biến làm phát sinh, thay đổi, chấm dứt quan hệ pháp luật"
          },
          {
            "id": "glw_fc02_7",
            "front": "Bốn hình thức thực hiện pháp luật",
            "back": "Tuân thủ, thi hành, sử dụng, áp dụng"
          },
          {
            "id": "glw_fc02_8",
            "front": "Bốn dấu hiệu của vi phạm pháp luật",
            "back": "Có hành vi, trái pháp luật, có lỗi, có năng lực trách nhiệm"
          },
          {
            "id": "glw_fc02_9",
            "front": "Bốn loại trách nhiệm pháp lý",
            "back": "Hình sự, hành chính, dân sự, kỷ luật"
          },
          {
            "id": "glw_fc02_10",
            "front": "Khung lập luận bốn bước",
            "back": "Vấn đề, quy tắc, áp dụng, kết luận"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i02_quiz",
      "moduleId": "glw_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Pháp luật (8 câu • 13 phút)",
      "summary": "Kiểm tra nguồn luật, quy phạm, quan hệ pháp luật và lập luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "glw_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Văn bản nào do Chính phủ ban hành?",
            "options": [
              {
                "id": "a",
                "text": "Luật"
              },
              {
                "id": "b",
                "text": "Thông tư"
              },
              {
                "id": "c",
                "text": "Nghị định"
              },
              {
                "id": "d",
                "text": "Pháp lệnh"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Luật do Quốc hội, pháp lệnh do Ủy ban Thường vụ Quốc hội, thông tư chủ yếu do bộ trưởng ban hành.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "glw_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Một thông tư và một nghị định đang có hiệu lực quy định khác nhau về cùng một việc. Áp dụng văn bản nào?",
            "options": [
              {
                "id": "a",
                "text": "Nghị định, vì ở bậc cao hơn"
              },
              {
                "id": "b",
                "text": "Thông tư, vì chi tiết hơn"
              },
              {
                "id": "c",
                "text": "Văn bản nào dài hơn"
              },
              {
                "id": "d",
                "text": "Tùy cán bộ quyết định"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khác bậc thì theo văn bản có hiệu lực pháp lý cao hơn. Quy tắc \"cụ thể hơn\" chỉ xét khi cùng một cơ quan ban hành.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "glw_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Phần nào của quy phạm cho biết hậu quả khi làm sai?",
            "options": [
              {
                "id": "a",
                "text": "Giả định"
              },
              {
                "id": "b",
                "text": "Chế tài"
              },
              {
                "id": "c",
                "text": "Quy định"
              },
              {
                "id": "d",
                "text": "Khách thể"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giả định nêu hoàn cảnh, quy định nêu cách xử sự; khách thể thuộc về quan hệ pháp luật.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "glw_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Khoa nộp đơn khởi kiện công ty nợ lương. Đây là hình thức thực hiện pháp luật nào?",
            "options": [
              {
                "id": "a",
                "text": "Tuân thủ pháp luật"
              },
              {
                "id": "b",
                "text": "Thi hành pháp luật"
              },
              {
                "id": "c",
                "text": "Áp dụng pháp luật"
              },
              {
                "id": "d",
                "text": "Sử dụng pháp luật"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khởi kiện là quyền, Khoa có thể làm hoặc không. Áp dụng pháp luật là việc của tòa án khi ra phán quyết.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "glw_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Một người 30 tuổi lên cơn động kinh đột ngột lần đầu, ngã vào kệ và làm vỡ hàng. Vì sao khó coi đây là vi phạm pháp luật?",
            "options": [
              {
                "id": "a",
                "text": "Vì hàng hóa có giá trị nhỏ"
              },
              {
                "id": "b",
                "text": "Vì cửa hàng có bảo hiểm"
              },
              {
                "id": "c",
                "text": "Vì người đó đủ 18 tuổi"
              },
              {
                "id": "d",
                "text": "Vì thiếu lỗi: người đó không thể nhận thức và điều khiển hành vi lúc ấy"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Vi phạm pháp luật cần đủ bốn dấu hiệu; ở đây không có cố ý hay vô ý.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "glw_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Bản nháp của Hân viết: \"Theo Điều 328, chủ nhà phải trả gấp đôi. Vậy em được 4 triệu.\" Bước nào còn thiếu?",
            "options": [
              {
                "id": "a",
                "text": "Quy tắc"
              },
              {
                "id": "b",
                "text": "Kết luận"
              },
              {
                "id": "c",
                "text": "Áp dụng: chứng minh khoản tiền là đặt cọc và chủ nhà là bên từ chối"
              },
              {
                "id": "d",
                "text": "Lời chào mở đầu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nêu luật rồi nhảy tới kết luận là lỗi phổ biến; bên kia sẽ phản bác đúng vào khoảng trống ấy.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "glw_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Hôm nay là ngày 27 tháng 12 năm 2026. Luật số 32/2026/QH16 có hiệu lực từ ngày 1 tháng 3 năm 2027. Bạn nên làm gì khi viết bài nộp tuần này?",
            "options": [
              {
                "id": "a",
                "text": "Dùng luật đang có hiệu lực và ghi chú luật mới áp dụng từ ngày nào"
              },
              {
                "id": "b",
                "text": "Dùng ngay luật mới vì đã được thông qua"
              },
              {
                "id": "c",
                "text": "Bỏ qua cả hai luật"
              },
              {
                "id": "d",
                "text": "Chọn luật có lợi cho bài viết"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thông qua và có hiệu lực là hai mốc khác nhau; người đọc cần biết cả hai.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "glw_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Biểu hiện nào thể hiện rõ nhất ý thức pháp luật?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ làm đúng khi có camera"
              },
              {
                "id": "b",
                "text": "Tự giác làm đúng cả khi không ai giám sát"
              },
              {
                "id": "c",
                "text": "Thuộc lòng nhiều số điều luật"
              },
              {
                "id": "d",
                "text": "Tìm kẽ hở để có lợi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ý thức gồm hiểu biết, thái độ và thói quen; hiểu biết không đi cùng hành động thì chưa đủ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i03_constitution",
      "moduleId": "glw_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Đọc Hiến pháp như đọc bản thiết kế ngôi nhà",
      "summary": "Luật Hiến pháp, chế độ chính trị, chế độ kinh tế, sở hữu và lần sửa năm 2025.",
      "externalUrl": "https://www.youtube.com/watch?v=nIfMoo52Sks",
      "contentText": "> Câu hỏi của bài: **Một luật mới được cả Quốc hội thông qua mà vẫn có thể bị sửa vì \"trái\". Trái với cái gì?**\n\nHọc xong bài này, bạn tìm đúng chương trong Hiến pháp cho một vấn đề và giải thích chế độ chính trị, chế độ kinh tế bằng ví dụ *(CLO1, CLO2, CLO6)*.\n\n**Luật Hiến pháp** là ngành luật nền tảng. Nó điều chỉnh những quan hệ cơ bản nhất: ai nắm quyền lực nhà nước, nền kinh tế vận hành theo hướng nào, và người dân có những quyền gì. Nguồn quan trọng nhất là **Hiến pháp năm 2013**, gồm 11 chương và 120 điều, có hiệu lực từ ngày 1 tháng 1 năm 2014. Các luật tổ chức bộ máy và luật bầu cử cũng là nguồn.\n\n## 1. Mở đúng chương\n\n| Bạn muốn biết | Chương | Ý chính |\n| :--- | :---: | :--- |\n| Ai nắm quyền lực nhà nước? | I | Tất cả quyền lực nhà nước thuộc về Nhân dân; Đảng Cộng sản Việt Nam là lực lượng lãnh đạo |\n| Tôi có quyền gì? | II | Quyền con người, quyền và nghĩa vụ công dân |\n| Đất đai thuộc về ai? | III | Đất đai thuộc sở hữu toàn dân, nhà nước đại diện quản lý; người dân có quyền sử dụng đất |\n| Ai bảo vệ đất nước? | IV | Bảo vệ Tổ quốc là sự nghiệp toàn dân |\n| Quốc hội, tòa án làm gì? | V - X | Bộ máy nhà nước, học ở Bài 1.5 |\n\n## 2. Chế độ kinh tế và sở hữu\n\nĐiều 51 xác định nền kinh tế Việt Nam là **kinh tế thị trường định hướng xã hội chủ nghĩa**, có nhiều hình thức sở hữu và nhiều thành phần kinh tế; kinh tế nhà nước giữ vai trò chủ đạo. Điều 32 bảo vệ quyền sở hữu tư nhân và quyền thừa kế. Nhà nước chỉ được trưng mua tài sản khi thật cần thiết vì quốc phòng, an ninh hoặc lợi ích quốc gia, và **phải bồi thường theo giá thị trường**.\n\n> [!EXAMPLE] Ví dụ 1: Tiệm tạp hóa và mảnh đất nhà bà Sáu\n> **Hàng hóa trong tiệm:** sở hữu tư nhân của bố Phúc và mẹ Thu, được Điều 32 bảo vệ.\n>\n> **Ngôi nhà:** cũng là sở hữu tư nhân.\n>\n> **Mảnh đất dưới ngôi nhà:** thuộc sở hữu toàn dân; gia đình có **quyền sử dụng đất**. Vì thế giấy tờ nhà đất ghi \"quyền sử dụng đất, quyền sở hữu tài sản gắn liền với đất\" chứ không ghi \"quyền sở hữu đất\".\n\n## 3. Lần sửa năm 2025\n\nNghị quyết 203/2025/QH15 ngày 16 tháng 6 năm 2025 sửa năm điều: Điều 9 (Mặt trận Tổ quốc), Điều 10 (Công đoàn), Điều 84 (quyền trình dự án luật), Điều 110 và 111 (hai cấp chính quyền địa phương). Phần quyền con người và chế độ kinh tế **không đổi**. Bài học ở đây: khi nghe \"Hiến pháp đã sửa\", hãy hỏi *sửa điều nào*.\n\n> Nguồn: [Kiểm toán nhà nước, Nghị quyết 203/2025 sửa Hiến pháp](https://www.sav.gov.vn/vi/bai-viet/nghi-quyet-so-2032025qh15-cua-quoc-hoi-sua-doi-bo-sung-mot-so-dieu-cua-hien-phap-nuoc-cong-hoa-xa-hoi-chu-nghia-viet-nam); Hiến pháp năm 2013.",
      "config": {},
      "estimatedMinutes": 36,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i03_rights",
      "moduleId": "glw_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Quyền của bạn dừng ở đâu?",
      "summary": "Quyền con người, quyền và nghĩa vụ công dân, chính sách xã hội.",
      "externalUrl": "https://www.youtube.com/watch?v=KHDDWslqS4A",
      "contentText": "> Câu hỏi của bài: **Tự do ngôn luận là quyền hiến định. Vậy viết điều sai về người khác trên mạng có được bảo vệ không?**\n\nHọc xong bài này, bạn phân biệt quyền con người với quyền công dân và kiểm tra một giới hạn quyền có hợp hiến không *(CLO1, CLO2, CLO3, CLO5)*.\n\n## 1. Mọi người và công dân\n\nKhi đọc Chương II, hãy để ý chữ mở đầu. **\"Mọi người\"** có quyền: áp dụng cho cả người nước ngoài ở Việt Nam, như quyền sống, quyền bất khả xâm phạm về thân thể, quyền riêng tư. **\"Công dân\"** có quyền: chỉ dành cho người có quốc tịch Việt Nam, như bầu cử từ đủ 18 tuổi, ứng cử từ đủ 21 tuổi (Điều 27), tham gia quản lý nhà nước.\n\n| Nhóm quyền | Ví dụ | Trong đời Hân |\n| :--- | :--- | :--- |\n| Chính trị | Bầu cử, ứng cử, khiếu nại, tố cáo | Đi bầu lần đầu tháng 3 năm 2026 |\n| Dân sự, tự do cá nhân | Thư tín, chỗ ở, đi lại, ngôn luận | Chủ trọ không được tự ý vào phòng |\n| Kinh tế, xã hội, văn hóa | Kinh doanh, việc làm, học tập, an sinh xã hội | Vay vốn sinh viên, bảo hiểm y tế |\n\n## 2. Phép thử giới hạn quyền\n\nĐiều 14 cho phép hạn chế quyền con người, quyền công dân khi đủ **hai điều kiện**: do **luật** quy định, và thật cần thiết vì quốc phòng, an ninh quốc gia, trật tự, an toàn xã hội, đạo đức xã hội hoặc sức khỏe cộng đồng. Một nội quy hay một công văn không đủ sức hạn chế quyền.\n\n> [!EXAMPLE] Ví dụ 2: Bài đăng của Hân về quán cơm\n> **Câu a:** \"Hôm qua mình ăn ở quán X, cơm nguội và phục vụ chậm, đây là ảnh và hóa đơn.\" Đây là ý kiến dựa trên trải nghiệm thật, được bảo vệ.\n>\n> **Câu b:** \"Quán X dùng thịt bẩn, ai ăn cũng ngộ độc\", trong khi Hân không có bằng chứng. Đây là khẳng định sự việc sai, xâm phạm uy tín của người khác. Hân có thể phải gỡ bài, xin lỗi, bồi thường và bị phạt.\n>\n> **Rút ra:** quyền của bạn dừng ở nơi quyền của người khác bắt đầu. Điều 15 viết rõ: quyền không tách rời nghĩa vụ.\n\n## 3. Nghĩa vụ và chính sách xã hội\n\nNghĩa vụ cơ bản gồm trung thành với Tổ quốc, bảo vệ Tổ quốc, tuân theo Hiến pháp và pháp luật, **nộp thuế** và học tập. Chiều ngược lại, nhà nước có trách nhiệm về an sinh xã hội, y tế, giáo dục và hỗ trợ người yếu thế. Từ ngày 1 tháng 9 năm 2026, Luật Tiếp cận thông tin số 01/2026 đang áp dụng; đây là công cụ để người dân yêu cầu cơ quan nhà nước cung cấp thông tin.\n\n> [!TIP] Hỏi quyền theo ba câu\n> Trước khi nói \"tôi có quyền\", hãy tự hỏi: **điều nào cho tôi quyền này, luật nào giới hạn nó, và quyền của ai đang ở phía bên kia?** Trả lời được cả ba, lập luận của bạn khó bị bác.\n\n> Nguồn: Hiến pháp năm 2013, Điều 14, 15, 21, 25, 27, 34 đến 47; [danh sách luật năm 2026, Dân chủ và Pháp luật](https://danchuphapluat.vn/danh-sach-toan-van-38-luat-duoc-thong-qua-tai-ky-hop-thu-2-quoc-hoi-khoa-xvi-10925.html).",
      "config": {},
      "estimatedMinutes": 36,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i03_admin",
      "moduleId": "glw_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Vì sao cán bộ ký là bạn phải làm theo?",
      "summary": "Luật Hành chính, quan hệ pháp luật hành chính và cách nhà nước quản lý.",
      "externalUrl": "https://www.youtube.com/watch?v=bllkGUar8nU",
      "contentText": "> Câu hỏi của bài: **Mua gạo thì hai bên trả giá. Xin giấy phép thì không ai trả giá với ủy ban. Vì sao?**\n\nHọc xong bài này, bạn nhận ra một quan hệ pháp luật hành chính và kiểm tra một quyết định hành chính có hợp pháp không *(CLO1, CLO2, CLO4)*.\n\n**Luật Hành chính** điều chỉnh các quan hệ phát sinh khi nhà nước quản lý: cấp giấy, thu hồi giấy, kiểm tra, xử phạt, tuyển dụng công chức. Đặc điểm nổi bật là **hai bên không ngang nhau về ý chí**: một bên nhân danh nhà nước và có quyền ra quyết định đơn phương.\n\n## 1. So hai quan hệ cùng một tiệm tạp hóa\n\n| Câu hỏi | Mẹ Thu mua hàng của nhà phân phối | Mẹ Thu đăng ký hộ kinh doanh |\n| :--- | :--- | :--- |\n| Các bên có ngang nhau không? | Có, thỏa thuận giá | Không, một bên nhân danh nhà nước |\n| Ngành luật | Dân sự, thương mại | Hành chính |\n| Tranh chấp thì sao? | Thương lượng, hòa giải, trọng tài, tòa án | Khiếu nại hoặc khởi kiện vụ án hành chính |\n| Vi phạm thì chịu trước ai? | Trước bên kia | Trước nhà nước |\n\n## 2. Một quyết định hợp pháp cần gì?\n\nHãy dùng bốn câu hỏi khi cầm một quyết định hành chính trên tay:\n\n1. **Đúng người?** Người ký có thẩm quyền về việc đó và ở địa bàn đó không?\n2. **Đúng căn cứ?** Văn bản được viện dẫn còn hiệu lực không?\n3. **Đúng trình tự?** Có lập biên bản, có thông báo, có cho giải trình khi luật yêu cầu không?\n4. **Đúng nội dung?** Mức áp dụng có khớp hành vi thật không?\n\n> [!EXAMPLE] Ví dụ 3: Tờ quyết định buộc tháo mái hiên\n> **Tình huống:** tháng 10 năm 2026, tiệm tạp hóa nhận quyết định buộc tháo mái hiên lấn vỉa hè. Quyết định do \"Chủ tịch Ủy ban nhân dân quận\" ký.\n>\n> **Kiểm tra:** câu hỏi 1 cho kết quả lạ: cấp huyện, gồm quận, đã kết thúc từ ngày 1 tháng 7 năm 2025, nên chức danh ấy không còn.\n>\n> **Việc nên làm:** đến Ủy ban nhân dân phường hỏi lại bằng văn bản. Mái hiên có thể vẫn sai, nhưng quyết định phải do đúng người ký.\n\n> [!WARNING] Lỗi hay gặp: Nghĩ mọi thứ có con dấu đều là mệnh lệnh\n> Công văn trả lời, thư mời và giấy vận động đều có con dấu, nhưng không phải quyết định hành chính buộc bạn làm việc gì. Hãy đọc tên loại văn bản ở dòng đầu.\n\n> Nguồn: phần lý thuyết theo cách trình bày phổ biến trong giáo trình luật hành chính; hai cấp chính quyền: [Thư viện Pháp luật, bộ máy nhà nước theo Hiến pháp](https://thuvienphapluat.vn/ma-so-thue/phap-luat-thue/bo-may-nha-nuoc-viet-nam-gom-nhung-co-quan-nao-theo-hien-phap-558102-200590.html).",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i03_sanction",
      "moduleId": "glw_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Bị phạt, và khi bạn không đồng ý",
      "summary": "Vi phạm hành chính, hình thức xử phạt, cách tính mức phạt, khiếu nại và khởi kiện.",
      "externalUrl": "https://www.youtube.com/watch?v=QMdrQVVpIGo",
      "contentText": "> Câu hỏi của bài: **Bạn bị phạt vì một lỗi mà bạn tin là mình không mắc. Nộp hay không nộp?**\n\nHọc xong bài này, bạn xác định hình thức xử phạt, tính mức phạt thông thường và chọn đúng đường khiếu nại *(CLO2, CLO4, CLO5, CLO6)*.\n\n## 1. Vi phạm hành chính và năm hình thức xử phạt\n\n**Vi phạm hành chính** là hành vi có lỗi do cá nhân, tổ chức thực hiện, vi phạm quy định về quản lý nhà nước mà **không phải là tội phạm** và theo luật phải bị xử phạt. Người từ đủ 16 tuổi bị xử phạt về mọi vi phạm; từ đủ 14 đến dưới 16 tuổi chỉ bị xử phạt khi cố ý và chỉ bị cảnh cáo.\n\n- Hình thức chính: **cảnh cáo** và **phạt tiền**.\n- Có thể kèm theo: tước giấy phép hoặc đình chỉ có thời hạn, tịch thu tang vật, trục xuất.\n- Mỗi vi phạm chỉ bị phạt **một lần**. Mức phạt của tổ chức bằng **2 lần** cá nhân.\n- Thời hiệu thông thường là **1 năm**; một số lĩnh vực như đất đai, xây dựng, bảo hiểm, kế toán là 2 năm.\n\n> [!EXAMPLE] Ví dụ 4: Mức phạt được chọn trong khung thế nào?\n> **Giả sử:** một vi phạm có khung phạt từ 4.000.000 đến 6.000.000 đồng đối với cá nhân.\n>\n> **Không có tình tiết gì:** lấy mức trung bình, (4 + 6) / 2 = 5 triệu đồng.\n>\n> **Có tình tiết giảm nhẹ:** thấp hơn 5 triệu nhưng không dưới 4 triệu.\n>\n> **Người vi phạm là công ty:** cùng hành vi, mức trung bình là 5 × 2 = 10 triệu đồng.\n\n## 2. Khi bạn không đồng ý\n\n| Con đường | Gửi ai? | Thời hiệu |\n| :--- | :--- | :--- |\n| Khiếu nại lần đầu | Người đã ra quyết định | 90 ngày từ ngày nhận hoặc biết quyết định |\n| Khiếu nại lần hai | Thủ trưởng cấp trên trực tiếp | Sau khi có kết quả lần đầu hoặc quá hạn mà không được giải quyết |\n| Khởi kiện vụ án hành chính | Tòa án nhân dân | 1 năm từ ngày nhận hoặc biết quyết định |\n\n**Khiếu nại** là khi quyết định đụng tới quyền lợi của chính bạn. **Tố cáo** là báo cho cơ quan có thẩm quyền về vi phạm của người khác. Hai việc theo hai luật khác nhau, nên hãy ghi đúng tên đơn.\n\nTrả lời câu hỏi đầu bài: khiếu nại thường **không làm quyết định tự động dừng lại**. Cách an toàn là làm theo quyết định đúng hạn để tránh tiền chậm nộp và cưỡng chế, giữ biên lai, rồi khiếu nại. Nếu thắng, bạn được hoàn lại tiền.\n\n## 3. Luật sắp thay đổi\n\nLuật Xử lý vi phạm hành chính số 40/2026/QH16 được thông qua ngày 20 tháng 11 năm 2026 và **có hiệu lực từ ngày 1 tháng 1 năm 2028**. Đến lúc đó, mức phạt tối đa với cá nhân tăng từ 1 tỷ lên 1,5 tỷ đồng, và người vi phạm có thể được làm việc phục vụ cộng đồng thay cho khoản phạt đến 5 triệu đồng. Hiện nay vẫn áp dụng luật cũ, bản hợp nhất tháng 9 năm 2026.\n\n> Nguồn: [Văn bản hợp nhất Luật Xử lý vi phạm hành chính, số 171, tháng 9 năm 2026](https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/10/171-vbhn-vpqh.signed.pdf); [LuatVietnam, khiếu nại và khởi kiện hành chính](https://luatvietnam.vn/hanh-chinh/phan-biet-khieu-nai-va-khoi-kien-hanh-chinh-570-25323-article.html); [Báo Chính phủ, luật mới số 40/2026](https://xaydungchinhsach.chinhphu.vn/quoc-hoi-thong-qua-luat-xu-ly-vi-pham-hanh-chinh-sua-doi-119261120175434524.htm)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Khung phạt cho cá nhân là 2 đến 3 triệu đồng. Mức thông thường cho một công ty là bao nhiêu?\n2. Khoa nhận quyết định xử phạt ngày 10 tháng 1 năm 2027. Hạn khiếu nại lần đầu khoảng khi nào?\n3. Trường ra nội quy cấm sinh viên viết bất cứ ý kiến nào về trường trên mạng. Dùng phép thử ở Bài 3.2 để nhận xét.\n\n> [!NOTE] Đáp án\n> Câu 1: trung bình cá nhân 2,5 triệu, công ty gấp đôi là 5 triệu đồng. Câu 2: 90 ngày sau, khoảng ngày 10 tháng 4 năm 2027. Câu 3: nội quy không phải là luật, nên không thể hạn chế quyền tự do ngôn luận một cách chung chung như vậy; nhà trường vẫn có thể xử lý nội dung sai sự thật hoặc xúc phạm theo pháp luật.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i03_fc",
      "moduleId": "glw_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Hiến pháp và hành chính (9 thẻ)",
      "summary": "Quyền, nghĩa vụ, quyết định hành chính và xử phạt.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "glw_fc03_1",
            "front": "Hiến pháp năm 2013",
            "back": "11 chương, 120 điều; sửa 5 điều năm 2025"
          },
          {
            "id": "glw_fc03_2",
            "front": "Nền kinh tế theo Điều 51",
            "back": "Kinh tế thị trường định hướng xã hội chủ nghĩa, nhiều hình thức sở hữu"
          },
          {
            "id": "glw_fc03_3",
            "front": "Đất đai thuộc về ai?",
            "back": "Sở hữu toàn dân; người dân có quyền sử dụng đất"
          },
          {
            "id": "glw_fc03_4",
            "front": "Hai điều kiện hạn chế quyền (Điều 14)",
            "back": "Do luật quy định và thật cần thiết vì lợi ích chung được liệt kê"
          },
          {
            "id": "glw_fc03_5",
            "front": "Tuổi bầu cử và ứng cử",
            "back": "Đủ 18 tuổi và đủ 21 tuổi"
          },
          {
            "id": "glw_fc03_6",
            "front": "Đặc điểm của quan hệ hành chính",
            "back": "Một bên nhân danh nhà nước, có quyền ra quyết định đơn phương"
          },
          {
            "id": "glw_fc03_7",
            "front": "Hai hình thức xử phạt chính",
            "back": "Cảnh cáo và phạt tiền"
          },
          {
            "id": "glw_fc03_8",
            "front": "Thời hiệu khiếu nại lần đầu",
            "back": "90 ngày từ ngày nhận hoặc biết quyết định"
          },
          {
            "id": "glw_fc03_9",
            "front": "Khiếu nại và tố cáo",
            "back": "Khiếu nại vì quyền lợi của mình; tố cáo vi phạm của người khác"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i03_quiz",
      "moduleId": "glw_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Hiến pháp và hành chính (8 câu • 13 phút)",
      "summary": "Kiểm tra quyền hiến định, quyết định hành chính, xử phạt và khiếu nại.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "glw_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Theo Hiến pháp năm 2013, đất đai ở Việt Nam thuộc sở hữu của ai?",
            "options": [
              {
                "id": "a",
                "text": "Người đứng tên trên giấy chứng nhận"
              },
              {
                "id": "b",
                "text": "Ủy ban nhân dân cấp xã"
              },
              {
                "id": "c",
                "text": "Toàn dân, do nhà nước đại diện chủ sở hữu và quản lý"
              },
              {
                "id": "d",
                "text": "Doanh nghiệp nhà nước"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Người đứng tên có quyền sử dụng đất, là một quyền tài sản có giá trị, nhưng không phải quyền sở hữu đất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "glw_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Một người Nhật đang làm việc ở Đà Nẵng có quyền nào theo Hiến pháp Việt Nam?",
            "options": [
              {
                "id": "a",
                "text": "Quyền bất khả xâm phạm về thân thể"
              },
              {
                "id": "b",
                "text": "Quyền bầu cử đại biểu Quốc hội"
              },
              {
                "id": "c",
                "text": "Quyền ứng cử Hội đồng nhân dân"
              },
              {
                "id": "d",
                "text": "Quyền làm công chức nhà nước"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quyền ghi \"mọi người\" áp dụng cho cả người nước ngoài; quyền chính trị dành cho công dân.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "glw_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Một khu nhà trọ dán thông báo: \"Chủ nhà được mở điện thoại của người thuê để kiểm tra an ninh.\" Nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Hợp lệ vì người thuê đã đọc thông báo"
              },
              {
                "id": "b",
                "text": "Không hợp lệ, vì bí mật thông tin riêng tư chỉ có thể bị hạn chế theo luật"
              },
              {
                "id": "c",
                "text": "Hợp lệ nếu có chữ ký của tổ trưởng"
              },
              {
                "id": "d",
                "text": "Chỉ sai nếu người thuê là nữ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nội quy tư nhân không thể hạn chế quyền hiến định về đời sống riêng tư và thư tín.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "glw_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao đăng ký hộ kinh doanh là quan hệ pháp luật hành chính?",
            "options": [
              {
                "id": "a",
                "text": "Vì có trả lệ phí"
              },
              {
                "id": "b",
                "text": "Vì hai bên thỏa thuận giá"
              },
              {
                "id": "c",
                "text": "Vì có hợp đồng mua bán"
              },
              {
                "id": "d",
                "text": "Vì một bên nhân danh nhà nước để quản lý và ra quyết định"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Dấu hiệu nhận biết là sự không ngang nhau về ý chí, không phải khoản tiền.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "glw_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Khung phạt với cá nhân là 10 đến 20 triệu đồng, không có tình tiết tăng nặng hay giảm nhẹ. Một công ty vi phạm thường bị phạt bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "15 triệu đồng"
              },
              {
                "id": "b",
                "text": "20 triệu đồng"
              },
              {
                "id": "c",
                "text": "40 triệu đồng"
              },
              {
                "id": "d",
                "text": "30 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mức trung bình với cá nhân là 15 triệu; tổ chức chịu gấp hai lần.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "glw_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Bạn thấy một cửa hàng xả nước thải ra kênh. Bạn nên dùng hình thức nào để báo cơ quan chức năng?",
            "options": [
              {
                "id": "a",
                "text": "Khiếu nại lần đầu"
              },
              {
                "id": "b",
                "text": "Khởi kiện vụ án hành chính"
              },
              {
                "id": "c",
                "text": "Tố cáo hoặc phản ánh vi phạm của người khác"
              },
              {
                "id": "d",
                "text": "Tự đến niêm phong cửa hàng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Khiếu nại dành cho quyết định đụng đến quyền lợi của chính mình; niêm phong là quyền của cơ quan nhà nước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "glw_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Luật Xử lý vi phạm hành chính số 40/2026/QH16 có hiệu lực từ khi nào?",
            "options": [
              {
                "id": "a",
                "text": "Ngày 1 tháng 1 năm 2028"
              },
              {
                "id": "b",
                "text": "Ngày 20 tháng 11 năm 2026"
              },
              {
                "id": "c",
                "text": "Ngày 1 tháng 1 năm 2027"
              },
              {
                "id": "d",
                "text": "Ngày 1 tháng 3 năm 2027"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ngày 20 tháng 11 năm 2026 là ngày thông qua; phần lớn luật khác của kỳ họp có hiệu lực từ tháng 3 năm 2027.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "glw_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn muốn thuyết phục Ủy ban nhân dân phường xem lại một quyết định phạt. Câu mở đầu nào hiệu quả nhất?",
            "options": [
              {
                "id": "a",
                "text": "Các anh làm sai hết rồi"
              },
              {
                "id": "b",
                "text": "Quyết định số này ghi vi phạm ngày 3, nhưng ảnh có giờ cho thấy hôm đó tiệm đóng cửa; tôi đề nghị xem xét lại"
              },
              {
                "id": "c",
                "text": "Tôi sẽ đăng lên mạng cho mọi người biết"
              },
              {
                "id": "d",
                "text": "Tôi quen lãnh đạo cấp trên"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nêu đúng điểm sai, có bằng chứng và có đề nghị cụ thể thì người nhận mới có việc để làm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i03_present",
      "moduleId": "glw_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Một chuyện đời thường, hai phe lập luận",
      "summary": "Tuần 1 đến 3: thuyết trình 12 phút, chấm theo rubric thuyết trình nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Khi chuẩn bị, nhóm được dùng AI để gợi ý cấu trúc và kiểm tra chính tả, nhưng điều luật và lập luận phải do nhóm tự tra, tự viết. Trang chiếu cuối ghi rõ AI đã giúp việc gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, chuẩn bị từ tuần 1, trình bày ở tuần 3. Đề tài **Một chuyện đời thường qua mắt Hiến pháp và luật hành chính** *(CLO1, CLO2, CLO3, CLO4)*. Chọn một tình huống:\n\n- **A.** Chủ trọ gắn camera ở hành lang và đòi xem điện thoại của người thuê.\n- **B.** Một quán ăn bị phạt vì lấn vỉa hè, còn quán bên cạnh thì không.\n- **C.** Một nhóm sinh viên bị gỡ bài viết góp ý về dịch vụ công trên mạng.\n- **D.** Tình huống thật của địa phương, được giảng viên đồng ý.\n\nBài trình bày cần có:\n\n1. **Hai phe:** một nửa nhóm bảo vệ người dân, một nửa bảo vệ cơ quan hoặc chủ trọ. Mỗi phe lập luận theo khung bốn bước.\n2. **Cơ sở pháp lý:** ít nhất ba điều luật còn hiệu lực, có số hiệu, ngày hiệu lực và link văn bản gốc.\n3. **Một sơ đồ:** ai có quyền gì, ai gửi đơn cho ai, trong bao lâu.\n4. **Lời khuyên cuối:** người trong cuộc nên làm ba việc gì, theo thứ tự nào.\n\n**Sản phẩm:** 8 đến 10 trang chiếu, trình bày 12 phút và trả lời câu hỏi 5 phút, kèm bảng phân công. Số trang và thời lượng là gợi ý của khóa mở; nếu học tại trường, hãy theo yêu cầu của giảng viên. Che tên người và địa chỉ thật.\n\n> [!WARNING] Ba lỗi hay mất điểm\n> Chỉ đọc điều luật mà không nối với sự việc; dẫn văn bản đã hết hiệu lực; một phe lập luận hời hợt vì nhóm đã chọn sẵn người thắng.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Nội dung trình bày (CLO1, CLO2, CLO3, CLO4)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Đủ nội dung yêu cầu, cơ sở pháp lý phù hợp và còn hiệu lực, lập luận chặt chẽ cho cả hai phe."
          },
          {
            "criterion": "Hình thức trình bày (CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Khoa học, có hệ thống; có sơ đồ, bảng biểu; sinh động, dùng tốt công nghệ thông tin."
          },
          {
            "criterion": "Kỹ năng trình bày (CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Ngôn ngữ rõ ràng, biểu cảm; đúng 12 phút; mọi thành viên trả lời được câu hỏi."
          }
        ]
      },
      "estimatedMinutes": 240,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i04_property",
      "moduleId": "glw_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Cái gì là của bạn?",
      "summary": "Luật Dân sự, tài sản, quyền sở hữu và quyền nhân thân.",
      "externalUrl": "https://www.youtube.com/watch?v=SKxTjlGu3X8",
      "contentText": "> Câu hỏi của bài: **Bạn mượn xe của bạn mình đi cả tháng. Chiếc xe ở nhà bạn, bạn đổ xăng, bạn rửa xe. Bạn bán nó được không?**\n\nHọc xong bài này, bạn phân biệt ba quyền của chủ sở hữu và nhận ra khi nào quyền nhân thân bị xâm phạm *(CLO1, CLO2, CLO4)*.\n\n**Luật Dân sự** điều chỉnh quan hệ tài sản và quan hệ nhân thân giữa những người **bình đẳng, tự do ý chí và tự chịu trách nhiệm**. Nguồn chính là Bộ luật Dân sự năm 2015, có hiệu lực từ ngày 1 tháng 1 năm 2017. Đến tháng 12 năm 2026, bộ luật này không nằm trong danh sách luật sửa đổi năm 2026, và cũng không có trong chương trình lập pháp năm 2027.\n\n## 1. Bốn loại tài sản và ba quyền\n\nTài sản gồm **vật, tiền, giấy tờ có giá và quyền tài sản** (Điều 105), như quyền sử dụng đất, quyền đòi nợ. Chủ sở hữu có ba quyền:\n\n| Quyền | Nghĩa | Người mượn xe có không? |\n| :--- | :--- | :--- |\n| **Chiếm hữu** | Nắm giữ, chi phối tài sản | Có, tạm thời, vì được giao |\n| **Sử dụng** | Khai thác công dụng, hưởng lợi | Có, trong phạm vi đã thỏa thuận |\n| **Định đoạt** | Bán, tặng, cho, để thừa kế, bỏ đi | **Không** |\n\nVậy câu trả lời cho câu hỏi đầu bài là không. Bán xe mượn có thể biến một chuyện dân sự thành chuyện hình sự.\n\n## 2. Quyền nhân thân: thứ không bán được\n\n**Quyền nhân thân** gắn với chính con người bạn, như họ tên, hình ảnh, danh dự, đời sống riêng tư (Điều 25 đến 39). Nói chung nó không chuyển cho người khác được. Với hình ảnh, Điều 32 quy định người khác muốn dùng phải được bạn đồng ý; dùng vì mục đích thương mại thì phải trả thù lao, trừ khi các bên có thỏa thuận khác.\n\n> [!EXAMPLE] Ví dụ 1: Tấm ảnh của Hân trên bảng quảng cáo\n> **Tình huống:** quán trà sữa lấy ảnh Hân từ trang cá nhân để in quảng cáo, không hỏi.\n>\n> **Quyền bị xâm phạm:** quyền đối với hình ảnh. Việc ảnh để công khai trên mạng **không** có nghĩa là Hân cho phép dùng để bán hàng.\n>\n> **Hân có thể yêu cầu:** gỡ ảnh, xin lỗi, trả thù lao hoặc bồi thường.\n\n> [!TIP] Giữ bằng chứng trước khi nhắn tin\n> Chụp màn hình có ngày giờ và đường dẫn, chụp cả bảng quảng cáo tại quán. Nhiều người nhắn giận dữ trước, bên kia gỡ ảnh, rồi không còn gì để chứng minh.\n\n> Nguồn: Bộ luật Dân sự năm 2015, Điều 3, 25 đến 39, 105, 158; [Báo Chính phủ, chương trình lập pháp năm 2027](https://baochinhphu.vn/nghi-quyet-ve-chuong-trinh-lap-phap-nam-2027-102260930172336385.htm).",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i04_contract",
      "moduleId": "glw_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Hợp đồng nào có giá trị?",
      "summary": "Điều kiện có hiệu lực, hợp đồng vô hiệu, đặt cọc và lãi suất vay.",
      "externalUrl": "https://www.youtube.com/watch?v=gDPZAXna1_M",
      "contentText": "> Câu hỏi của bài: **Nhắn tin \"ok em mua nhé\" có phải là ký hợp đồng không?**\n\nHọc xong bài này, bạn kiểm tra một hợp đồng bằng ba điều kiện, nêu hậu quả khi vô hiệu và tính lãi hợp pháp *(CLO2, CLO4)*.\n\n**Hợp đồng** là sự thỏa thuận giữa các bên về việc xác lập, thay đổi hoặc chấm dứt quyền, nghĩa vụ dân sự. Nó có thể bằng lời nói, văn bản, tin nhắn hoặc hành vi cụ thể. Vì vậy tin nhắn \"ok em mua nhé\" **có thể** là chấp nhận một lời đề nghị đã rõ hàng và rõ giá. Một số loại phải theo hình thức riêng, như chuyển nhượng quyền sử dụng đất phải công chứng hoặc chứng thực.\n\n## 1. Ba điều kiện có hiệu lực\n\n1. **Đúng người:** các bên có năng lực phù hợp với giao dịch.\n2. **Tự nguyện:** không bị lừa dối, đe dọa, cưỡng ép.\n3. **Đúng mục đích:** nội dung không vi phạm điều cấm của luật, không trái đạo đức xã hội.\n\nHình thức chỉ là điều kiện **khi luật có quy định** (Điều 117).\n\n| Vì sao vô hiệu? | Ví dụ | Thời hiệu yêu cầu tòa án tuyên |\n| :--- | :--- | :--- |\n| Vi phạm điều cấm, trái đạo đức | Mua bán bằng đại học giả | Không giới hạn |\n| Giả tạo | Ký tặng nhà để trốn nợ | Không giới hạn |\n| Lừa dối, đe dọa, cưỡng ép | Giấu việc xe bị ngập nước | 2 năm |\n| Nhầm lẫn | Tưởng mua bản gốc nhưng là bản sao | 2 năm |\n| Người chưa đủ năng lực tự ký | Em bé 12 tuổi bán điện thoại | 2 năm |\n\nKhi vô hiệu, các bên **trả lại cho nhau những gì đã nhận**, bên có lỗi gây thiệt hại phải bồi thường (Điều 131).\n\n> [!EXAMPLE] Ví dụ 2: Khoa mua xe máy cũ\n> **Tình huống:** Khoa mua xe cũ giá 18.000.000 đồng. Người bán viết \"xe chưa từng ngập nước\". Một tuần sau thợ mở máy, thấy bùn và có hóa đơn sửa xe ngập nước từ tháng trước.\n>\n> **Lập luận bốn bước:** vấn đề, hợp đồng có vô hiệu do lừa dối không; quy tắc, Điều 127; áp dụng, người bán biết và cố ý nói sai về tính chất của xe, vì thế Khoa mới mua; kết luận, Khoa có thể yêu cầu tòa án tuyên vô hiệu, trả xe và nhận lại 18.000.000 đồng.\n\n## 2. Đặt cọc và vay tiền\n\n**Đặt cọc** (Điều 328): bên đặt cọc bỏ thì mất cọc; bên nhận cọc bỏ thì trả lại cọc và thêm một khoản bằng như thế, trừ khi có thỏa thuận khác. **Vay tiền** (Điều 468): lãi thỏa thuận không quá **20% một năm** của khoản vay; phần vượt không có hiệu lực.\n\n> [!EXAMPLE] Ví dụ 3: Lãi \"chỉ 5% một tháng\"\n> **Tính:** vay 10.000.000 đồng trong 6 tháng. Lãi 5% một tháng là 3.000.000 đồng, tương đương 60% một năm.\n>\n> **Mức tối đa theo luật:** 20% một năm, 6 tháng là 1.000.000 đồng.\n>\n> **Rút ra:** phần vượt 2.000.000 đồng không có hiệu lực. Lãi cao gấp nhiều lần mức tối đa còn có thể là tội phạm cho vay lãi nặng.\n\n> [!WARNING] Lỗi hay gặp: Ký trước, đọc sau\n> Câu \"ai cũng ký mẫu này\" không phải là lý do. Trước khi ký, hãy tìm năm chỗ: tên và giấy tờ của bên kia, số tiền, thời hạn, điều kiện chấm dứt, và hậu quả khi vi phạm. Chỗ nào để trống thì gạch bỏ hoặc điền đủ.\n\n> Nguồn: [Tạp chí Tòa án, giao dịch dân sự vô hiệu](https://tapchitoaan.vn/tuyen-bo-giao-dich-dan-su-vo-hieu-va-giai-quyet-hau-qua-giao-dich-dan-su-vo-hieu); [Thư viện Pháp luật, đặt cọc theo Điều 328](https://thuvienphapluat.vn/phap-luat/hop-dong-dat-coc-co-can-phai-cong-chung-hay-khong-viec-cong-chung-hop-dong-dat-coc-duoc-thuc-hien-n-414438-12144.html)",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i04_will",
      "moduleId": "glw_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Di chúc viết tay có được không?",
      "summary": "Thời điểm mở thừa kế, di chúc hợp pháp và người không được hưởng di sản.",
      "externalUrl": "https://www.youtube.com/watch?v=XH01G4Ue5D0",
      "contentText": "> Câu hỏi của bài: **Ông nội viết một tờ giấy trong ngăn kéo: \"Nhà để lại cho thằng Phúc.\" Không ai làm chứng, không công chứng. Tờ giấy ấy có giá trị không?**\n\nHọc xong bài này, bạn kiểm tra một di chúc theo điều kiện luật định và biết ai không được hưởng di sản *(CLO2, CLO4, CLO5)*.\n\n## 1. Ba khái niệm mở đầu\n\n- **Thời điểm mở thừa kế:** lúc người có tài sản chết. Mọi phép tính bắt đầu từ thời điểm này.\n- **Địa điểm mở thừa kế:** nơi cư trú cuối cùng của người đó; nếu không xác định được thì là nơi có toàn bộ hoặc phần lớn di sản.\n- **Di sản:** tài sản riêng của người chết và phần của họ trong tài sản chung. Nợ và chi phí mai táng hợp lý được trả trước khi chia.\n\n## 2. Di chúc hợp pháp\n\n| Loại di chúc | Điều kiện chính |\n| :--- | :--- |\n| Tự viết, không có người làm chứng | Người lập **tự tay viết và ký** toàn bộ |\n| Có người làm chứng | Ít nhất **2 người** làm chứng; người thừa kế và người có quyền lợi liên quan không được làm chứng |\n| Có công chứng hoặc chứng thực | Lập tại tổ chức công chứng hoặc Ủy ban nhân dân cấp xã |\n| Miệng | Chỉ khi tính mạng bị đe dọa, có ít nhất 2 người làm chứng; nếu sau 3 tháng người đó còn sống và minh mẫn thì bị hủy |\n\nDù ở loại nào, người lập phải **minh mẫn, sáng suốt, không bị lừa dối, đe dọa, cưỡng ép**, và nội dung không trái luật, không trái đạo đức. Người từ đủ 15 đến dưới 18 tuổi lập di chúc thì cần cha mẹ hoặc người giám hộ đồng ý.\n\n> [!EXAMPLE] Ví dụ 4: Kiểm tra tờ giấy trong ngăn kéo\n> **Đạt:** nếu chính ông viết tay và ký tên thì không cần người làm chứng hay công chứng.\n>\n> **Cần kiểm tra:** có ngày tháng không; lúc viết ông có minh mẫn không; chữ có đúng của ông không. \"Nhà\" là tài sản chung với bà Sáu, nên ông chỉ định đoạt được **phần của mình**.\n>\n> **Rút ra:** tờ giấy có thể có giá trị, nhưng không trao cả căn nhà cho bố Phúc.\n\n## 3. Ai không được hưởng?\n\nĐiều 621 loại những người bị kết án vì cố ý xâm phạm tính mạng, sức khỏe hoặc ngược đãi nghiêm trọng người để lại di sản; vi phạm nghiêm trọng nghĩa vụ nuôi dưỡng; giết người thừa kế khác để chiếm phần; lừa dối, ép buộc hoặc giả mạo, sửa, hủy di chúc. Ngoại lệ: họ **vẫn được hưởng** nếu người để lại di sản đã biết việc đó mà vẫn cho hưởng theo di chúc.\n\n> [!WARNING] Lỗi hay gặp: \"Con bất hiếu thì tự động mất phần\"\n> Ít về thăm nhà không nằm trong Điều 621. Muốn không cho một người con đã trưởng thành hưởng, người có tài sản phải nói rõ trong di chúc. Luật tách chuyện đáng trách về tình cảm khỏi chuyện mất quyền.\n\n> Nguồn: [Thư viện Pháp luật, di chúc không công chứng](https://thuvienphapluat.vn/hoi-dap-phap-luat/di-chuc-bang-van-ban-khong-co-cong-chung-chung-thuc-hop-phap-khi-nao-138073489.html); [bài viết về Điều 621, tháng 11 năm 2026](https://xn--luts-tib7365b.net/bai-viet/quan-he-ruot-thit-khong-dong-nghia-voi-duoc-huong-di-san); Bộ luật Dân sự năm 2015, Điều 611 đến 643.",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i04_heirs",
      "moduleId": "glw_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: Chia di sản của ông nội",
      "summary": "Ba hàng thừa kế, thừa kế thế vị và phần bắt buộc hai phần ba.",
      "externalUrl": "https://www.youtube.com/watch?v=OVFjGOnLTGQ",
      "contentText": "> Câu hỏi của bài: **Ông mất không để lại di chúc. Nhà 2,4 tỷ đồng chia cho bốn người, mỗi người 600 triệu. Đúng hay sai?**\n\nHọc xong bài này, bạn tính đúng di sản, xác định người thừa kế và chia trong hai trường hợp có và không có di chúc *(CLO2, CLO4)*.\n\n## 1. Ba hàng thừa kế\n\nThừa kế theo pháp luật được dùng khi không có di chúc, di chúc không hợp pháp, hoặc phần tài sản không được di chúc nhắc tới. Người **cùng hàng hưởng phần bằng nhau**. Hàng sau chỉ được hưởng khi không còn ai ở hàng trước.\n\n| Hàng | Gồm những ai? |\n| :---: | :--- |\n| 1 | Vợ hoặc chồng, cha mẹ đẻ, cha mẹ nuôi, con đẻ, con nuôi |\n| 2 | Ông bà, anh chị em ruột; cháu ruột khi người chết là ông bà |\n| 3 | Cụ; bác, chú, cậu, cô, dì ruột; cháu ruột khi người chết là bác, chú, cậu, cô, dì; chắt |\n\nCon dâu và con rể **không** thuộc hàng nào; họ chỉ được hưởng nếu có di chúc. **Thừa kế thế vị** (Điều 652): nếu con chết trước hoặc cùng lúc với người để lại di sản, thì cháu hưởng phần mà cha hoặc mẹ của cháu đáng lẽ được hưởng.\n\n> [!EXAMPLE] Ví dụ 5: Trường hợp 1, không có di chúc\n> **Gia đình:** ông nội và bà Sáu có ba người con: bố Phúc, cô Lan, và bác Hải đã mất năm 2020, để lại hai con là An và Bình. Cha mẹ của ông nội đã mất từ lâu.\n>\n> **Bước 1, tìm di sản:** nhà 2,4 tỷ là tài sản chung, phần của ông là 1.200 triệu. Trừ chi phí mai táng và nợ 120 triệu, còn **1.080 triệu đồng**.\n>\n> **Bước 2, đếm phần:** bà Sáu, bố Phúc, cô Lan, và phần của bác Hải: 4 phần.\n>\n> **Bước 3, chia:** 1.080 / 4 = 270 triệu mỗi phần. An và Bình thế vị bác Hải, mỗi người 135 triệu đồng.\n\nVậy câu ở đầu bài sai hai chỗ: chia cả phần của bà Sáu, và quên trừ nợ cùng chi phí mai táng.\n\n## 2. Khi di chúc bỏ quên người thân\n\nĐiều 644 bảo vệ một số người: **con chưa thành niên, cha, mẹ, vợ, chồng, con đã thành niên mà không có khả năng lao động**. Dù di chúc không cho, hoặc cho ít hơn, họ vẫn được hưởng ít nhất **hai phần ba của một suất theo pháp luật**, trừ khi họ từ chối hoặc thuộc diện Điều 621.\n\n> [!EXAMPLE] Ví dụ 6: Trường hợp 2, di chúc để hết cho bố Phúc\n> **Một suất theo pháp luật:** 270 triệu đồng, như trường hợp 1.\n>\n> **Bà Sáu:** là vợ, nên được ít nhất 2/3 × 270 = 180 triệu đồng.\n>\n> **Bố Phúc:** 1.080 − 180 = 900 triệu đồng.\n>\n> **Cô Lan, An và Bình:** không được phần nào, vì cô Lan đã thành niên và còn làm việc được; cháu không nằm trong Điều 644.\n\n> [!TIP] Bốn bước cho mọi bài chia thừa kế\n> **Một,** tách phần của người chết khỏi tài sản chung. **Hai,** trừ nợ và chi phí. **Ba,** có di chúc hợp pháp không? **Bốn,** kiểm tra người được bảo vệ ở Điều 644 và người thế vị ở Điều 652.\n\n> Nguồn: [Thư viện Pháp luật, ba hàng thừa kế](https://thuvienphapluat.vn/phap-luat/cac-hang-thua-ke-theo-phap-luat-hieu-dung-de-tranh-tranh-chap-di-san-88431-245399.html); [LuatVietnam, cách tính hai phần ba suất thừa kế](https://luatvietnam.vn/dan-su/tinh-2-3-cua-mot-suat-thua-ke-theo-phap-luat-568-29824-article.html)",
      "config": {},
      "estimatedMinutes": 42,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i04_procedure",
      "moduleId": "glw_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.5: Ra tòa dân sự thì đi những bước nào?",
      "summary": "Tố tụng dân sự từ hòa giải, nộp đơn, sơ thẩm, phúc thẩm đến thi hành án.",
      "externalUrl": "https://www.youtube.com/watch?v=NYpv3x3TTvk",
      "contentText": "> Câu hỏi của bài: **Bạn thắng kiện, nhưng ba tháng sau vẫn chưa nhận được đồng nào. Tòa án có lỗi không?**\n\nHọc xong bài này, bạn vẽ được đường đi của một vụ án dân sự và cân nhắc có nên khởi kiện không *(CLO2, CLO3, CLO4)*.\n\n## 1. Ba nguyên tắc cần nhớ\n\n- **Quyền tự định đoạt:** tòa án chỉ xử khi có người khởi kiện và chỉ trong phạm vi yêu cầu. Các bên được rút đơn, hòa giải bất cứ lúc nào.\n- **Ai yêu cầu, người đó chứng minh:** tòa án không đi tìm chứng cứ thay bạn.\n- **Hòa giải là một bước bắt buộc** trong phần lớn vụ án trước khi mở phiên tòa.\n\n## 2. Đường đi của vụ án\n\n| Bước | Việc chính | Mốc thời gian |\n| :--- | :--- | :--- |\n| 1. Nộp đơn khởi kiện | Tại tòa án nhân dân khu vực, thường là nơi bị đơn cư trú; tranh chấp nhà đất thì nơi có nhà đất | Tranh chấp hợp đồng: thời hiệu 3 năm |\n| 2. Thụ lý, chuẩn bị xét xử | Nộp tạm ứng án phí, giao nộp chứng cứ, hòa giải | Vài tháng, tùy loại vụ án |\n| 3. Phiên tòa sơ thẩm | Trình bày, tranh luận, tuyên án | Chưa có hiệu lực ngay |\n| 4. Phúc thẩm | Tòa án cấp tỉnh xét lại khi có kháng cáo, kháng nghị | Kháng cáo trong 15 ngày kể từ ngày tuyên án |\n| 5. Thi hành án | Người thắng làm đơn yêu cầu cơ quan thi hành án | Phải chủ động yêu cầu |\n\nNgoài ra có **giám đốc thẩm** (khi bản án đã có hiệu lực nhưng vi phạm nghiêm trọng, kháng nghị trong 3 năm) và **tái thẩm** (khi có tình tiết mới, trong 1 năm kể từ ngày biết). Đây là thủ tục đặc biệt, không phải \"cấp xét xử thứ ba\".\n\nTrả lời câu hỏi đầu bài: không. Bản án là *quyền*, còn thi hành án là *việc phải yêu cầu*. Người thắng cần nộp đơn và giúp tìm tài sản của người phải trả.\n\n> [!EXAMPLE] Ví dụ 7: Hân có nên kiện để đòi 4 triệu?\n> **Được:** tối đa 4.000.000 đồng nếu chứng minh được đặt cọc.\n>\n> **Mất:** thời gian đi lại, vài tháng chờ, án phí tạm ứng, và quan hệ với chủ nhà.\n>\n> **Thứ tự hợp lý:** gửi yêu cầu bằng văn bản có hạn trả lời; nhờ tổ hòa giải ở cơ sở; cuối cùng mới khởi kiện. Biết rõ mình **có thể** kiện làm cho hai bước đầu hiệu quả hơn.\n\n> Nguồn: [Luật Long Phan, thời hạn kháng cáo dân sự, tháng 12 năm 2026](https://luatlongphan.vn/thoi-han-giai-quyet-khang-cao-dan-su); [Luật sư Khắc Long, thẩm quyền tòa án khu vực](https://luatsukhaclong.vn/toa-an-nhan-dan-khu-vuc-co-tham-quyen-giai-quyet-nhung-vu-an-nao/)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một người mất, để lại di sản 900 triệu đồng đã trừ nợ. Người thừa kế hàng thứ nhất gồm vợ và hai con đã trưởng thành, khỏe mạnh. Chia khi không có di chúc.\n2. Cũng gia đình ấy, nhưng di chúc để hết cho người con cả. Người vợ được bao nhiêu?\n3. Vay 20 triệu đồng trong một năm với lãi 3% một tháng. Lãi nào hợp pháp?\n\n> [!NOTE] Đáp án\n> Câu 1: ba suất bằng nhau, mỗi người 300 triệu đồng. Câu 2: hai phần ba của 300 là 200 triệu; con cả nhận 700 triệu, người con kia không có phần. Câu 3: lãi thỏa thuận là 7,2 triệu một năm, nhưng tối đa hợp pháp là 20% của 20 triệu, tức 4 triệu đồng.",
      "config": {},
      "estimatedMinutes": 36,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i04_fc",
      "moduleId": "glw_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Dân sự và tố tụng dân sự (9 thẻ)",
      "summary": "Sở hữu, hợp đồng, thừa kế và các bước ra tòa.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "glw_fc04_1",
            "front": "Ba quyền của chủ sở hữu",
            "back": "Chiếm hữu, sử dụng, định đoạt"
          },
          {
            "id": "glw_fc04_2",
            "front": "Bốn loại tài sản (Điều 105)",
            "back": "Vật, tiền, giấy tờ có giá, quyền tài sản"
          },
          {
            "id": "glw_fc04_3",
            "front": "Ba điều kiện để hợp đồng có hiệu lực",
            "back": "Đúng năng lực, tự nguyện, mục đích và nội dung hợp pháp"
          },
          {
            "id": "glw_fc04_4",
            "front": "Hậu quả của hợp đồng vô hiệu",
            "back": "Trả lại cho nhau những gì đã nhận; bên có lỗi bồi thường"
          },
          {
            "id": "glw_fc04_5",
            "front": "Lãi vay tối đa trong Bộ luật Dân sự",
            "back": "20% một năm"
          },
          {
            "id": "glw_fc04_6",
            "front": "Hàng thừa kế thứ nhất",
            "back": "Vợ hoặc chồng, cha mẹ, con; gồm cả cha mẹ nuôi và con nuôi"
          },
          {
            "id": "glw_fc04_7",
            "front": "Thừa kế thế vị",
            "back": "Cháu hưởng phần của cha hoặc mẹ đã chết trước ông bà"
          },
          {
            "id": "glw_fc04_8",
            "front": "Phần bắt buộc theo Điều 644",
            "back": "Ít nhất hai phần ba một suất theo pháp luật cho vợ, chồng, cha, mẹ, con chưa thành niên, con không có khả năng lao động"
          },
          {
            "id": "glw_fc04_9",
            "front": "Thời hạn kháng cáo bản án dân sự sơ thẩm",
            "back": "15 ngày từ ngày tuyên án"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i04_quiz",
      "moduleId": "glw_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Dân sự và tố tụng dân sự (8 câu • 15 phút)",
      "summary": "Kiểm tra sở hữu, hợp đồng, thừa kế và tố tụng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "glw_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Quyền nào chỉ chủ sở hữu mới có, người mượn thì không?",
            "options": [
              {
                "id": "a",
                "text": "Quyền chiếm hữu"
              },
              {
                "id": "b",
                "text": "Quyền sử dụng"
              },
              {
                "id": "c",
                "text": "Quyền định đoạt"
              },
              {
                "id": "d",
                "text": "Quyền giữ gìn tài sản"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Người mượn được giữ và dùng trong phạm vi thỏa thuận, nhưng không được bán hay tặng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "glw_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Hợp đồng giả tạo để trốn nợ bị xử lý ra sao?",
            "options": [
              {
                "id": "a",
                "text": "Vô hiệu, và không giới hạn thời gian yêu cầu tòa án tuyên"
              },
              {
                "id": "b",
                "text": "Có hiệu lực vì hai bên đều ký"
              },
              {
                "id": "c",
                "text": "Có hiệu lực sau 2 năm"
              },
              {
                "id": "d",
                "text": "Chỉ vô hiệu khi có công chứng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giả tạo và vi phạm điều cấm là hai trường hợp không áp dụng thời hiệu 2 năm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "glw_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Người cha mất không có di chúc. Di sản sau khi trừ nợ là 800 triệu đồng. Còn lại vợ, mẹ của ông và hai con. Mỗi người được bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Vợ 400 triệu, hai con mỗi người 200 triệu, mẹ không có phần"
              },
              {
                "id": "b",
                "text": "Mỗi người 200 triệu đồng"
              },
              {
                "id": "c",
                "text": "Hai con mỗi người 400 triệu"
              },
              {
                "id": "d",
                "text": "Mẹ 100 triệu, những người khác chia phần còn lại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Vợ, cha mẹ và con cùng ở hàng thứ nhất, nên bốn người chia đều.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "glw_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Di sản 600 triệu đồng, đã trừ nợ. Người mất có vợ và một con 30 tuổi khỏe mạnh. Di chúc để hết cho một người bạn. Người vợ được ít nhất bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Không được gì"
              },
              {
                "id": "b",
                "text": "300 triệu đồng"
              },
              {
                "id": "c",
                "text": "400 triệu đồng"
              },
              {
                "id": "d",
                "text": "200 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Một suất theo pháp luật là 600 / 2 = 300 triệu; hai phần ba của suất ấy là 200 triệu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "glw_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Ai có thể làm chứng cho việc lập di chúc của bà Sáu?",
            "options": [
              {
                "id": "a",
                "text": "Bố Phúc, con trai của bà"
              },
              {
                "id": "b",
                "text": "Người được bà để lại đất trong di chúc"
              },
              {
                "id": "c",
                "text": "Một em học sinh 15 tuổi"
              },
              {
                "id": "d",
                "text": "Người hàng xóm 40 tuổi, không có quyền lợi gì trong di chúc"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người thừa kế, người có quyền lợi liên quan và người chưa thành niên không được làm chứng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "glw_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao câu \"tôi thắng kiện nên tiền sẽ tự về\" là sai?",
            "options": [
              {
                "id": "a",
                "text": "Vì tòa án giữ tiền trong 1 năm"
              },
              {
                "id": "b",
                "text": "Vì bản án dân sự không bắt buộc"
              },
              {
                "id": "c",
                "text": "Vì người thắng phải yêu cầu cơ quan thi hành án nếu bên kia không tự trả"
              },
              {
                "id": "d",
                "text": "Vì phải xử lại ở cấp phúc thẩm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bản án có hiệu lực là bắt buộc, nhưng việc thi hành thường bắt đầu từ đơn yêu cầu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "glw_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Bên kia nói: \"Tiền đó là tiền thuê trả trước, không phải đặt cọc.\" Bạn phản biện mạnh nhất bằng gì?",
            "options": [
              {
                "id": "a",
                "text": "Giấy viết tay có chữ \"đặt cọc\", ngày nhận phòng và chữ ký của hai bên"
              },
              {
                "id": "b",
                "text": "Lời kể của bạn thân"
              },
              {
                "id": "c",
                "text": "Bài viết trên mạng về đặt cọc"
              },
              {
                "id": "d",
                "text": "Cam đoan rằng bạn nói thật"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người yêu cầu phải chứng minh; văn bản do chính bên kia ký có sức nặng hơn lời kể.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "glw_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nhận nhầm 5 triệu đồng chuyển khoản từ người lạ. Cách xử lý đúng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Giữ lại vì lỗi của người chuyển"
              },
              {
                "id": "b",
                "text": "Báo ngân hàng và hoàn trả qua ngân hàng cho đúng người"
              },
              {
                "id": "c",
                "text": "Chuyển ngay cho bất kỳ ai nhắn tin xin lại"
              },
              {
                "id": "d",
                "text": "Rút tiền rồi khóa tài khoản"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giữ tài sản không có căn cứ pháp luật thì phải hoàn trả; đi qua ngân hàng giúp tránh kẻ giả làm người chuyển nhầm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i05_labour",
      "moduleId": "glw_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Đọc hợp đồng lao động đầu tiên",
      "summary": "Nguyên tắc của luật lao động, các loại hợp đồng và thời gian thử việc.",
      "externalUrl": "https://www.youtube.com/watch?v=Vmr0tFv2tBw",
      "contentText": "> Câu hỏi của bài: **Công ty đưa bạn tờ \"Hợp đồng cộng tác viên\". Bạn làm đủ tám giờ, có sếp giao việc, nhận lương tháng. Đó là hợp đồng gì?**\n\nHọc xong bài này, bạn nhận ra một hợp đồng lao động dù nó mang tên khác, và kiểm tra điều khoản thử việc *(CLO1, CLO2, CLO4)*.\n\n**Luật Lao động** điều chỉnh quan hệ giữa người lao động làm công ăn lương và người sử dụng lao động. Hai bên tự do thỏa thuận, nhưng người lao động thường ở thế yếu hơn, nên luật đặt ra **mức sàn**: thỏa thuận thấp hơn luật thì không có giá trị, cao hơn luật thì được khuyến khích. Nguồn chính là Bộ luật Lao động năm 2019, có hiệu lực từ năm 2021.\n\n## 1. Tên gọi không quyết định, nội dung mới quyết định\n\nĐiều 13 nói rõ: dù hai bên đặt tên khác, nếu nội dung thể hiện **việc làm có trả công, tiền lương và sự quản lý, điều hành, giám sát** của một bên, thì đó là hợp đồng lao động. Vì thế \"hợp đồng cộng tác viên\" ở đầu bài thực chất là hợp đồng lao động, và bạn có đủ quyền về bảo hiểm, nghỉ phép, lương tối thiểu.\n\n| Vấn đề | Quy định | Điều |\n| :--- | :--- | :---: |\n| Ký lúc nào? | **Trước khi** bắt đầu làm việc | 13 |\n| Hình thức | Bằng văn bản, mỗi bên giữ một bản; hợp đồng điện tử có giá trị như giấy; chỉ được nói miệng khi dưới 1 tháng, trừ vài trường hợp | 14 |\n| Loại | Không xác định thời hạn, hoặc xác định thời hạn không quá 36 tháng | 20 |\n| Công ty không được làm | Giữ bản chính giấy tờ, văn bằng; bắt đặt cọc tiền hay tài sản | 17 |\n\nHết hạn hợp đồng mà vẫn làm việc thì trong 30 ngày hai bên phải ký hợp đồng mới. Hợp đồng xác định thời hạn thường chỉ được ký thêm **một lần**; sau đó phải là hợp đồng không xác định thời hạn.\n\n## 2. Thử việc\n\n- Mỗi công việc chỉ được thử việc **một lần**.\n- Tối đa 180 ngày với người quản lý doanh nghiệp; **60 ngày** với việc cần trình độ cao đẳng trở lên; 30 ngày với việc cần trung cấp; 6 ngày làm việc với việc khác.\n- Lương thử việc ít nhất **85%** lương của công việc đó.\n- Trong thời gian thử việc, mỗi bên có quyền dừng mà không cần báo trước.\n\n> [!EXAMPLE] Ví dụ 1: Khoa kiểm tra thư mời nhận việc\n> **Thư mời viết:** nhân viên kế toán, yêu cầu bằng đại học, lương 12.000.000 đồng, thử việc 3 tháng, lương thử việc 9.000.000 đồng.\n>\n> **Lỗi 1:** 3 tháng khoảng 90 ngày, vượt mức tối đa 60 ngày.\n>\n> **Lỗi 2:** mức sàn là 85% × 12.000.000 = 10.200.000 đồng, nên 9.000.000 đồng thiếu 1.200.000 đồng mỗi tháng.\n>\n> **Cách hỏi khéo:** \"Em đọc Điều 25 và 26 thấy thử việc tối đa 60 ngày và lương từ 85%. Anh chị giúp em chỉnh lại thư mời được không ạ?\"\n\n> [!TIP] Bảy dòng phải tìm trong hợp đồng\n> Công việc và nơi làm việc; thời hạn; **mức lương và ngày trả**; giờ làm; ngày nghỉ; bảo hiểm; điều kiện chấm dứt. Thiếu dòng nào, hãy hỏi bằng thư điện tử để có bằng chứng.\n\n> Nguồn: [Bộ luật Lao động năm 2019, toàn văn](https://thuvienphapluat.vn/van-ban-trai-nghiem/Lao-dong-Tien-luong/Bo-Luat-lao-dong-2019-333670.aspx); [Thư viện Pháp luật, thử việc](https://thuvienphapluat.vn/lao-dong-tien-luong/duoc-thu-viec-toi-da-may-lan-doi-voi-mot-cong-viec-58816.html)",
      "config": {},
      "estimatedMinutes": 36,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i05_wage",
      "moduleId": "glw_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Tính lương, làm thêm giờ và ngày nghỉ",
      "summary": "Lương tối thiểu, làm thêm giờ, nghỉ phép và hai ngày lễ mới từ năm 2027.",
      "externalUrl": "https://www.youtube.com/watch?v=lAeSeyCy8n8",
      "contentText": "> Câu hỏi của bài: **Quán cà phê trả Hân 22.000 đồng một giờ \"vì em là sinh viên\". Được không?**\n\nHọc xong bài này, bạn so mức lương với lương tối thiểu, tính tiền làm thêm giờ và số ngày nghỉ *(CLO2, CLO4, CLO6)*.\n\n## 1. Lương tối thiểu\n\nMức lương thỏa thuận không được thấp hơn lương tối thiểu của vùng nơi làm việc. Từ ngày 1 tháng 1 năm 2027, Nghị định 399/2026 áp dụng các mức sau:\n\n| Vùng | Theo tháng (đồng) | Theo giờ (đồng) |\n| :---: | ---: | ---: |\n| I | 5.700.000 | 27.400 |\n| II | 5.080.000 | 24.400 |\n| III | 4.450.000 | 21.400 |\n| IV | 4.040.000 | 19.400 |\n\nKhông có mức riêng cho sinh viên. Quán của Hân ở vùng I, nên 22.000 đồng là sai, cả khi so với mức của năm 2026 là 25.500 đồng.\n\n> [!EXAMPLE] Ví dụ 2: Hân thiệt bao nhiêu mỗi tháng?\n> **Giả sử:** Hân làm 80 giờ trong tháng 1 năm 2027 với 22.000 đồng một giờ.\n>\n> **Tính:** (27.400 − 22.000) × 80 = 432.000 đồng.\n>\n> **Rút ra:** đây là khoản tối thiểu Hân có quyền đòi thêm. Giữ lịch làm và tin nhắn chốt ca để chứng minh số giờ.\n\n## 2. Giờ làm và làm thêm giờ\n\nGiờ làm bình thường không quá **8 giờ một ngày và 48 giờ một tuần**. Làm thêm phải được bạn **đồng ý**, thường không quá 40 giờ một tháng và 200 giờ một năm (một số ngành đến 300 giờ). Tiền làm thêm tính trên lương giờ thực trả: ngày thường ít nhất **150%**, ngày nghỉ hằng tuần **200%**, ngày lễ, Tết **300%** (chưa kể lương ngày lễ của người hưởng lương ngày). Làm ban đêm được thêm ít nhất 30%.\n\n> [!EXAMPLE] Ví dụ 3: Tiền làm thêm của Khoa trong một tuần\n> **Lương giờ:** 11.440.000 đồng một tháng, 26 ngày, mỗi ngày 8 giờ: 11.440.000 / 208 = 55.000 đồng.\n>\n> **4 giờ tối ngày thường, trước 22 giờ:** 4 × 55.000 × 150% = 330.000 đồng.\n>\n> **8 giờ ngày Chủ nhật:** 8 × 55.000 × 200% = 880.000 đồng.\n>\n> **Tổng:** 330.000 + 880.000 = 1.210.000 đồng.\n\n## 3. Ngày nghỉ có lương\n\nLàm đủ 12 tháng trong điều kiện bình thường thì có **12 ngày phép năm**; chưa đủ năm thì tính theo tỷ lệ. Hiện mỗi năm có 11 ngày nghỉ lễ, Tết hưởng nguyên lương. Theo Luật số 52/2026, từ ngày 1 tháng 3 năm 2027 con số này là **13 ngày**, thêm ngày 27 tháng 7 và ngày 24 tháng 11.\n\n> [!WARNING] Lỗi hay gặp: Nhầm \"lương vùng\" với \"lương của mình\"\n> Tiền làm thêm và lương ngày nghỉ tính trên lương thỏa thuận của bạn, không phải trên lương tối thiểu vùng. Nếu bảng lương ghi \"làm thêm tính theo lương vùng\", hãy hỏi lại.\n\n> Nguồn: [LuatVietnam, Nghị định 399/2026 về lương tối thiểu](https://luatvietnam.vn/tin-van-ban-moi/da-co-nghi-dinh-399-2026-nd-cp-quy-dinh-muc-luong-toi-thieu-ap-dung-tu-nam-2027-186-115035-article.html); [Thư viện Pháp luật, làm thêm giờ năm 2026](https://thuvienphapluat.vn/lao-dong-tien-luong/quy-dinh-ve-thoi-gian-tang-ca-nam-2026-93437-62505.html); [Thể thao và Văn hóa, hai ngày nghỉ mới](https://thethaovanhoa.vn/ky-hop-thu-2-quoc-hoi-khoa-xvi-chinh-thuc-bo-sung-2-ngay-nghi-le-tet-huong-nguyen-luong-20261121134856203.htm)",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i05_quit",
      "moduleId": "glw_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Nghỉ việc cho đúng luật",
      "summary": "Báo trước khi nghỉ, bị cho nghỉ trái luật, kỷ luật lao động và trợ cấp.",
      "externalUrl": "https://www.youtube.com/watch?v=eMerpkGw_-4",
      "contentText": "> Câu hỏi của bài: **Sếp nhắn lúc 11 giờ đêm: \"Mai khỏi đi làm nữa.\" Bạn có thật sự mất việc không?**\n\nHọc xong bài này, bạn tính đúng ngày báo trước và nhận ra một quyết định cho nghỉ việc trái luật *(CLO2, CLO3, CLO4)*.\n\n## 1. Người lao động muốn nghỉ\n\nBạn **không cần nêu lý do**, chỉ cần báo trước (Điều 35):\n\n| Hợp đồng | Báo trước ít nhất |\n| :--- | :---: |\n| Không xác định thời hạn | 45 ngày |\n| Từ 12 đến 36 tháng | 30 ngày |\n| Dưới 12 tháng | 3 ngày làm việc |\n\nBạn được nghỉ **ngay** khi không được trả lương đúng hạn, bị ngược đãi, bị quấy rối tình dục, hoặc không được bố trí đúng công việc đã thỏa thuận.\n\n## 2. Công ty muốn cho nghỉ\n\nCông ty chỉ được đơn phương chấm dứt khi có **lý do luật định** (Điều 36), chẳng hạn người lao động thường xuyên không hoàn thành công việc theo quy chế đã ban hành, hoặc ốm đau điều trị dài ngày chưa khỏi, và cũng phải báo trước. Không được cho nghỉ khi người lao động đang ốm đau theo chỉ định của cơ sở y tế có thẩm quyền, đang nghỉ phép, đang mang thai hoặc nuôi con dưới 12 tháng tuổi (Điều 37).\n\nNếu cho nghỉ trái luật, công ty phải nhận lại người lao động, trả lương và đóng bảo hiểm cho những ngày không được làm việc, cộng **ít nhất 2 tháng lương** (Điều 41).\n\n> [!EXAMPLE] Ví dụ 4: Tin nhắn lúc 11 giờ đêm\n> **Tình huống:** Khoa có hợp đồng 24 tháng, lương 12.000.000 đồng, bị cho nghỉ bằng một tin nhắn, không lý do, không báo trước. Vụ việc được giải quyết sau đúng 3 tháng.\n>\n> **Lập luận:** không có lý do luật định và không báo trước, nên là đơn phương chấm dứt trái luật.\n>\n> **Khoản tối thiểu:** 3 tháng lương không được làm việc là 36.000.000 đồng, cộng ít nhất 2 tháng là 24.000.000 đồng, tổng 60.000.000 đồng, chưa kể bảo hiểm và tiền của những ngày không báo trước.\n\n## 3. Kỷ luật và chiều ngược lại\n\nKỷ luật lao động có bốn hình thức: khiển trách, kéo dài thời hạn nâng lương không quá 6 tháng, cách chức, sa thải. **Không được phạt tiền hay cắt lương** thay cho kỷ luật (Điều 127). Ngược lại, người lao động tự ý nghỉ không báo trước cũng phải bồi thường cho công ty nửa tháng lương và tiền lương của những ngày không báo trước (Điều 40).\n\n> [!TIP] Nghỉ việc đẹp\n> Gửi đơn bằng thư điện tử, ghi rõ ngày làm việc cuối; bàn giao có danh sách; xin **sổ bảo hiểm xã hội và quyết định nghỉ việc**. Công ty phải thanh toán trong 14 ngày làm việc, một số trường hợp đặc biệt không quá 30 ngày.\n\n> Nguồn: [Bộ luật Lao động năm 2019, Điều 35 đến 48, 124, 127](https://thuvienphapluat.vn/van-ban-trai-nghiem/Lao-dong-Tien-luong/Bo-Luat-lao-dong-2019-333670.aspx)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i05_marriage",
      "moduleId": "glw_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.4: Kết hôn: tình yêu và một chữ ký",
      "summary": "Nguyên tắc hôn nhân, điều kiện, đăng ký và quan hệ vợ chồng, cha mẹ con.",
      "externalUrl": "https://www.youtube.com/watch?v=pQQKXWlfndw",
      "contentText": "> Câu hỏi của bài: **Đám cưới 300 khách, sống chung năm năm, có một con, nhưng chưa đăng ký. Họ có phải là vợ chồng trước pháp luật không?**\n\nHọc xong bài này, bạn kiểm tra điều kiện kết hôn và nêu hậu quả của việc không đăng ký *(CLO1, CLO2, CLO4, CLO5)*.\n\n**Luật Hôn nhân và gia đình năm 2014** dựa trên các nguyên tắc: tự nguyện, tiến bộ, một vợ một chồng, vợ chồng bình đẳng, bảo vệ phụ nữ, trẻ em và người cao tuổi. Hôn nhân giữa người Việt Nam khác dân tộc, khác tôn giáo hoặc với người nước ngoài đều được tôn trọng.\n\n## 1. Bốn điều kiện\n\n1. **Tuổi:** nam từ đủ **20**, nữ từ đủ **18**.\n2. **Tự nguyện:** do hai người tự quyết định.\n3. **Năng lực:** không bị mất năng lực hành vi dân sự.\n4. **Không thuộc trường hợp cấm:** kết hôn giả tạo, tảo hôn, cưỡng ép, đang có vợ hoặc chồng, cùng dòng máu trực hệ hoặc trong phạm vi ba đời, cha mẹ nuôi với con nuôi và một số quan hệ khác.\n\nNhà nước **không thừa nhận** hôn nhân giữa những người cùng giới tính; luật không cấm họ sống chung hay tổ chức lễ cưới, nhưng họ không có quyền, nghĩa vụ vợ chồng theo luật.\n\n## 2. Đăng ký là lúc hôn nhân bắt đầu\n\nKết hôn phải đăng ký tại cơ quan có thẩm quyền, với công dân trong nước là Ủy ban nhân dân cấp xã. Theo Luật Hộ tịch năm 2026, **từ ngày 1 tháng 3 năm 2027** người dân có thể đăng ký ở cấp xã mà không phụ thuộc nơi cư trú, và giấy tờ hộ tịch điện tử có giá trị như bản giấy.\n\n> [!EXAMPLE] Ví dụ 5: Mai và Tín, năm năm không đăng ký\n> **Quan hệ vợ chồng:** không phát sinh. Nếu Tín mất, Mai **không** ở hàng thừa kế thứ nhất.\n>\n> **Tài sản mua chung:** giải quyết theo thỏa thuận; không có thì theo quy định chung về tài sản chung, ai góp bao nhiêu phải chứng minh.\n>\n> **Đứa con:** có **đầy đủ quyền** như con của cặp vợ chồng có đăng ký.\n\nVậy trả lời câu hỏi đầu bài: không. Đám cưới là phong tục, còn tờ giấy đăng ký mới là sự kiện pháp lý.\n\n## 3. Trong gia đình, ai có nghĩa vụ gì?\n\nVợ chồng bình đẳng, có nghĩa vụ chung thủy, chăm sóc, cùng chia sẻ việc nhà. Cha mẹ có nghĩa vụ nuôi dưỡng, giáo dục con; không được phân biệt đối xử hay bạo lực. Con có nghĩa vụ kính trọng, chăm sóc cha mẹ. Con đã thành niên ở chung có nghĩa vụ đóng góp công sức hoặc thu nhập cho nhu cầu của gia đình.\n\n> [!WARNING] Lỗi hay gặp: \"Trong nhà đóng cửa bảo nhau\"\n> Bạo lực gia đình là hành vi vi phạm pháp luật, không phải chuyện riêng. Đánh đập, lăng mạ, kiểm soát tiền bạc hay ép buộc đều nằm trong luật. Người chứng kiến có quyền và trách nhiệm báo tin: công an, Ủy ban nhân dân cấp xã, hoặc **Tổng đài quốc gia bảo vệ trẻ em 111** khi có trẻ em.\n\n> Nguồn: [Thư viện Pháp luật, điều kiện kết hôn năm 2026](https://thuvienphapluat.vn/hoi-dap-phap-luat/dieu-kien-ket-hon-2026-gom-nhung-gi-138079609.html); [điểm mới của Luật Hộ tịch năm 2026](https://luatnhatthu.vn/luat-ho-tich-2026-diem-moi/)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i05_divorce",
      "moduleId": "glw_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.5: Ly hôn, chia tài sản và con cái",
      "summary": "Tài sản chung và riêng, thủ tục ly hôn, quyền nuôi con và nuôi con nuôi.",
      "externalUrl": "https://www.youtube.com/watch?v=Pd-OoXRITPg",
      "contentText": "> Câu hỏi của bài: **Chồng đi làm, vợ ở nhà nuôi con mười năm. Khi ly hôn, vợ có được chia tài sản không?**\n\nHọc xong bài này, bạn phân biệt tài sản chung, tài sản riêng và chia thử một trường hợp ly hôn *(CLO2, CLO3, CLO4)*.\n\n## 1. Của chung hay của riêng?\n\n| Tài sản | Chung hay riêng? |\n| :--- | :--- |\n| Lương, tiền kinh doanh trong thời kỳ hôn nhân | Chung |\n| Nhà mua trước khi cưới | Riêng |\n| Tiền cho thuê căn nhà riêng ấy, thu trong thời kỳ hôn nhân | Chung, trừ khi có thỏa thuận khác |\n| Đất được cha mẹ tặng riêng cho một người | Riêng |\n| Không chứng minh được là riêng | Coi là chung |\n\n## 2. Ly hôn\n\nCó hai cách: **thuận tình** (cả hai đồng ý và đã thỏa thuận về con, tài sản) và **theo yêu cầu của một bên** (phải chứng minh hôn nhân trầm trọng, mục đích hôn nhân không đạt được). Chồng **không có quyền yêu cầu** ly hôn khi vợ đang có thai, sinh con hoặc nuôi con dưới 12 tháng tuổi. Chỉ tòa án mới chấm dứt được hôn nhân bằng ly hôn.\n\nTài sản chung về nguyên tắc **chia đôi**, có tính đến hoàn cảnh, công sức đóng góp, lợi ích nghề nghiệp và lỗi của mỗi bên. **Lao động trong gia đình được coi như lao động có thu nhập**. Đó là câu trả lời cho câu hỏi đầu bài: người vợ được chia, và nguyên tắc xuất phát vẫn là một nửa.\n\n> [!EXAMPLE] Ví dụ 6: Chia căn hộ 3 tỷ đồng\n> **Dữ kiện:** căn hộ mua sau khi cưới, giá 3.000 triệu đồng. Vợ góp 1.000 triệu từ tiền bán đất riêng, có chứng từ. Hai người còn nợ ngân hàng 400 triệu cho căn hộ này.\n>\n> **Phần chung:** 3.000 − 1.000 − 400 = 1.600 triệu đồng.\n>\n> **Chia đôi:** mỗi người 800 triệu. Vợ nhận 1.000 + 800 = 1.800 triệu, chồng 800 triệu.\n>\n> **Lưu ý:** tòa án có thể điều chỉnh tỷ lệ theo bốn yếu tố ở trên.\n\n## 3. Con cái sau ly hôn và nuôi con nuôi\n\nTòa án quyết định theo **quyền lợi mọi mặt của con**. Con dưới 36 tháng tuổi thường được giao cho mẹ trực tiếp nuôi; con từ đủ 7 tuổi thì phải xem xét nguyện vọng. Người không trực tiếp nuôi có **nghĩa vụ cấp dưỡng và quyền thăm con**; không ai được cản trở.\n\n**Nuôi con nuôi** tạo ra quan hệ cha mẹ và con đầy đủ, nên con nuôi ở hàng thừa kế thứ nhất như con đẻ. Luật Nuôi con nuôi năm 2026 có hiệu lực từ ngày 1 tháng 3 năm 2027 có hai điểm dễ nhớ: trẻ từ đủ **7 tuổi** phải đồng ý (trước là 9 tuổi), và cha mẹ đẻ chỉ được đồng ý cho con sau khi sinh ít nhất **30 ngày** (trước là 15 ngày).\n\n> Nguồn: [chia tài sản khi ly hôn, Điều 59](https://hoatieu.vn/phap-luat/nguyen-tac-chia-tai-san-khi-ly-hon-205319); [Tạp chí Tòa án, quyền yêu cầu ly hôn](https://tapchitoaan.vn/quyen-yeu-cau-giai-quyet-ly-hon-theo-luat-hon-nhan-va-gia-dinh-nam-2014-vuong-mac-va-kien-nghi9614.html); [Dân chủ và Pháp luật, Luật Nuôi con nuôi năm 2026](https://danchuphapluat.vn/diem-moi-co-ban-cua-luat-nuoi-con-nuoi-nam-2026-10926.html)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một người có lương giờ 40.000 đồng làm thêm 6 giờ vào ngày nghỉ hằng tuần, ban ngày. Tính tiền làm thêm tối thiểu.\n2. Khoa có hợp đồng 24 tháng, muốn nghỉ từ ngày 1 tháng 6 năm 2027. Khoa phải báo muộn nhất khoảng ngày nào?\n3. Người chồng được cha mẹ tặng riêng một mảnh đất, rồi cho thuê trong thời kỳ hôn nhân. Mảnh đất và tiền thuê là chung hay riêng?\n\n> [!NOTE] Đáp án\n> Câu 1: 6 × 40.000 × 200% = 480.000 đồng. Câu 2: ít nhất 30 ngày trước, tức khoảng ngày 1 tháng 5 năm 2027. Câu 3: mảnh đất là tài sản riêng; tiền thuê thu trong thời kỳ hôn nhân là tài sản chung nếu hai người không thỏa thuận khác.",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i05_fc",
      "moduleId": "glw_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Lao động và gia đình (9 thẻ)",
      "summary": "Hợp đồng, lương, nghỉ việc, kết hôn và ly hôn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "glw_fc05_1",
            "front": "Dấu hiệu của hợp đồng lao động",
            "back": "Việc làm có trả công, tiền lương, và sự quản lý, giám sát của một bên"
          },
          {
            "id": "glw_fc05_2",
            "front": "Thử việc với công việc cần trình độ cao đẳng trở lên",
            "back": "Tối đa 60 ngày, lương ít nhất 85%"
          },
          {
            "id": "glw_fc05_3",
            "front": "Lương tối thiểu vùng I từ năm 2027",
            "back": "5.700.000 đồng một tháng; 27.400 đồng một giờ"
          },
          {
            "id": "glw_fc05_4",
            "front": "Tiền làm thêm giờ",
            "back": "150% ngày thường, 200% ngày nghỉ tuần, 300% ngày lễ"
          },
          {
            "id": "glw_fc05_5",
            "front": "Báo trước khi nghỉ việc",
            "back": "45 ngày, 30 ngày hoặc 3 ngày làm việc, tùy loại hợp đồng"
          },
          {
            "id": "glw_fc05_6",
            "front": "Cho nghỉ việc trái luật",
            "back": "Nhận lại, trả lương những ngày không làm việc, thêm ít nhất 2 tháng lương"
          },
          {
            "id": "glw_fc05_7",
            "front": "Tuổi kết hôn",
            "back": "Nam đủ 20, nữ đủ 18"
          },
          {
            "id": "glw_fc05_8",
            "front": "Tài sản chung của vợ chồng",
            "back": "Thu nhập trong thời kỳ hôn nhân; tài sản không chứng minh được là riêng"
          },
          {
            "id": "glw_fc05_9",
            "front": "Nguyên tắc chia tài sản khi ly hôn",
            "back": "Chia đôi, có tính bốn yếu tố; việc nhà được coi như lao động có thu nhập"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i05_quiz",
      "moduleId": "glw_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Lao động và gia đình (8 câu • 15 phút)",
      "summary": "Kiểm tra hợp đồng, tiền lương, nghỉ việc, hôn nhân và ly hôn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "glw_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Hợp đồng lao động xác định thời hạn dài nhất là bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "12 tháng"
              },
              {
                "id": "b",
                "text": "24 tháng"
              },
              {
                "id": "c",
                "text": "36 tháng"
              },
              {
                "id": "d",
                "text": "60 tháng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Điều 20 giới hạn hợp đồng xác định thời hạn ở 36 tháng kể từ khi có hiệu lực.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "glw_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Công việc cần bằng đại học, lương chính thức 14.000.000 đồng. Thư mời ghi thử việc 60 ngày, lương 11.000.000 đồng. Nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Thời gian đúng, nhưng lương thấp hơn mức 11.900.000 đồng"
              },
              {
                "id": "b",
                "text": "Cả thời gian và lương đều đúng"
              },
              {
                "id": "c",
                "text": "Thời gian quá dài, lương đúng"
              },
              {
                "id": "d",
                "text": "Cả hai đều sai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "85% của 14.000.000 là 11.900.000 đồng; 60 ngày là mức tối đa cho công việc cần trình độ cao đẳng trở lên.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "glw_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao công ty không được giữ bằng tốt nghiệp gốc của bạn?",
            "options": [
              {
                "id": "a",
                "text": "Vì bằng gốc dễ hỏng"
              },
              {
                "id": "b",
                "text": "Vì luật cấm, để người lao động không bị trói buộc khi muốn nghỉ"
              },
              {
                "id": "c",
                "text": "Vì chỉ trường mới được giữ"
              },
              {
                "id": "d",
                "text": "Vì phải trả phí giữ hộ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Điều 17 cấm giữ bản chính giấy tờ và cấm bắt đặt cọc bằng tiền hay tài sản.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "glw_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Lương giờ 60.000 đồng. Một người làm 8 giờ ban ngày vào ngày lễ và hưởng lương tháng. Tiền làm thêm tối thiểu là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "480.000 đồng"
              },
              {
                "id": "b",
                "text": "960.000 đồng"
              },
              {
                "id": "c",
                "text": "720.000 đồng"
              },
              {
                "id": "d",
                "text": "1.440.000 đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "8 × 60.000 × 300% = 1.440.000 đồng; mức 300% áp dụng cho ngày lễ, Tết.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "glw_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Quy định nào của công ty là trái luật?",
            "options": [
              {
                "id": "a",
                "text": "Phải báo trước 30 ngày khi nghỉ hợp đồng 24 tháng"
              },
              {
                "id": "b",
                "text": "Phải bàn giao công việc trước khi nghỉ"
              },
              {
                "id": "c",
                "text": "Đi trễ nhiều lần bị khiển trách"
              },
              {
                "id": "d",
                "text": "Đi trễ một lần bị phạt 200.000 đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phạt tiền, cắt lương thay cho kỷ luật bị cấm; khiển trách theo nội quy đã đăng ký thì được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "glw_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Hôn nhân có giá trị pháp lý từ lúc nào?",
            "options": [
              {
                "id": "a",
                "text": "Khi tổ chức lễ cưới"
              },
              {
                "id": "b",
                "text": "Khi hai gia đình đồng ý"
              },
              {
                "id": "c",
                "text": "Khi được đăng ký tại cơ quan có thẩm quyền"
              },
              {
                "id": "d",
                "text": "Khi sống chung đủ 2 năm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lễ cưới là phong tục; quyền và nghĩa vụ vợ chồng phát sinh từ việc đăng ký.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "glw_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Người chồng nói: \"Cô ấy không đi làm nên không có phần trong căn nhà.\" Phản biện nào đúng luật và thuyết phục nhất?",
            "options": [
              {
                "id": "a",
                "text": "Luật coi việc nhà là lao động có thu nhập, nên nhà mua trong thời kỳ hôn nhân về nguyên tắc chia đôi"
              },
              {
                "id": "b",
                "text": "Vợ luôn được nhiều hơn chồng"
              },
              {
                "id": "c",
                "text": "Ai đứng tên thì người đó hưởng"
              },
              {
                "id": "d",
                "text": "Vì có con nên vợ được cả căn nhà"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phản biện tốt nêu đúng quy tắc rồi nối với sự việc, không thay một câu sai bằng một câu sai khác.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "glw_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Từ ngày 1 tháng 3 năm 2027, điều nào thay đổi với người đi làm?",
            "options": [
              {
                "id": "a",
                "text": "Giờ làm tối đa giảm còn 40 giờ một tuần"
              },
              {
                "id": "b",
                "text": "Số ngày nghỉ lễ, Tết có lương tăng từ 11 lên 13"
              },
              {
                "id": "c",
                "text": "Thử việc không còn phải trả lương"
              },
              {
                "id": "d",
                "text": "Phép năm tăng lên 20 ngày"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Luật số 52/2026 thêm ngày 27 tháng 7 và ngày 24 tháng 11; các mức còn lại nêu ở đây không có trong luật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i05_letter",
      "moduleId": "glw_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, cá nhân: Thư giải thích pháp luật cho người thân",
      "summary": "Tuần 5: thư 500 đến 700 từ theo khung bốn bước, là bài luyện thêm của khóa mở.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để hỏi lại khái niệm, gợi ý dàn ý và kiểm tra chính tả. Lập luận, điều luật và câu chữ của bài phải là của bạn. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nBài cá nhân ở tuần 5, dài **500 đến 700 từ**. Đây là bài luyện thêm của khóa mở, không có trong đề cương. Bạn viết **một lá thư giải thích pháp luật** cho một người thân đang gặp chuyện *(CLO2, CLO3, CLO4, CLO5, CLO6)*. Chọn một tình huống:\n\n- **A. Tiền làm thêm:** chị họ của bạn làm 12 giờ thêm vào hai ngày Chủ nhật, lương giờ 45.000 đồng, nhưng chỉ được trả 540.000 đồng.\n- **B. Di chúc:** bác của bạn muốn để hết nhà cho người con út và hỏi vợ bác có quyền gì.\n- **C. Hợp đồng thuê nhà:** bạn của bạn bị chủ nhà giữ cọc vì \"phòng có vết trầy\", dù hợp đồng không nói gì về vết trầy.\n\nLá thư cần có:\n\n1. **Câu trả lời ngay ở đoạn đầu**, bằng lời một người không học luật hiểu được.\n2. **Bốn bước lập luận:** vấn đề, quy tắc (số điều, văn bản, ngày hiệu lực, link), áp dụng, kết luận.\n3. **Phía bên kia có thể nói gì?** Nêu một lập luận mạnh nhất của họ và trả lời.\n4. **Ba việc nên làm theo thứ tự**, bắt đầu từ việc rẻ và nhẹ nhàng nhất.\n5. **Một câu về giới hạn:** điều gì bạn chưa chắc, khi nào cần hỏi luật sư, và luật nào sắp đổi.\n\n> [!TIP] Tự kiểm tra trước khi nộp\n> Đưa thư cho một người không học luật đọc trong ba phút. Nếu họ kể lại đúng ba việc nên làm, thư của bạn đã đạt.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Quy tắc đúng và còn hiệu lực (CLO2, CLO6)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Đúng điều luật, có số hiệu, ngày hiệu lực, link gốc và nêu thay đổi sắp tới."
          },
          {
            "criterion": "Áp dụng vào sự việc (CLO4)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Nối từng phần của quy tắc với sự việc và bằng chứng; phép tính đúng nếu có."
          },
          {
            "criterion": "Phản biện và thuyết phục (CLO3)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Nêu lập luận mạnh nhất của phía bên kia, trả lời thẳng, ba bước hành động hợp lý."
          },
          {
            "criterion": "Trách nhiệm và cách viết (CLO5)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Lời dễ hiểu, nêu giới hạn, che thông tin cá nhân, ghi rõ phần có AI hỗ trợ."
          }
        ]
      },
      "estimatedMinutes": 120,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i06_crime",
      "moduleId": "glw_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Khi nào một hành vi là tội phạm?",
      "summary": "Khái niệm tội phạm, bốn loại tội, tuổi chịu trách nhiệm và hai bộ luật nối tiếp nhau.",
      "externalUrl": "https://www.youtube.com/watch?v=QfLL5KcI8IA",
      "contentText": "> Câu hỏi của bài: **Hai người cùng trộm một chiếc điện thoại 4 triệu đồng, một người tháng 6 năm 2026, một người tháng 12 năm 2026. Vì sao có thể bị xử lý khác nhau?**\n\nHọc xong bài này, bạn nêu bốn dấu hiệu của tội phạm, xếp loại tội theo mức hình phạt và biết đang dùng bộ luật nào *(CLO1, CLO2, CLO4, CLO6)*.\n\n**Luật Hình sự** quy định hành vi nào là tội phạm và hình phạt tương ứng. Đây là ngành luật nghiêm khắc nhất, chỉ nhà nước mới có quyền áp dụng.\n\n## 1. Bốn dấu hiệu của tội phạm\n\n1. **Nguy hiểm đáng kể cho xã hội.** Nếu tính nguy hiểm không đáng kể thì không phải là tội phạm.\n2. **Được Bộ luật Hình sự quy định.** Không có điều luật thì không có tội.\n3. **Có lỗi**, cố ý hoặc vô ý.\n4. **Người thực hiện có năng lực trách nhiệm hình sự**, hoặc là pháp nhân thương mại trong một số tội.\n\n## 2. Bốn loại tội\n\n| Loại | Mức cao nhất của khung hình phạt |\n| :--- | :--- |\n| Ít nghiêm trọng | Phạt tiền, cải tạo không giam giữ, hoặc tù đến 3 năm |\n| Nghiêm trọng | Trên 3 năm đến 7 năm tù |\n| Rất nghiêm trọng | Trên 7 năm đến 15 năm tù |\n| Đặc biệt nghiêm trọng | Trên 15 năm đến 20 năm, tù chung thân hoặc tử hình |\n\n**Tuổi:** từ đủ 16 tuổi chịu trách nhiệm về mọi tội; từ đủ 14 đến dưới 16 tuổi chỉ chịu trách nhiệm về tội rất nghiêm trọng, đặc biệt nghiêm trọng thuộc danh sách điều luật nêu.\n\n## 3. Hai bộ luật nối tiếp nhau\n\nKhi bạn học khóa này, luật đang chuyển giao. Bộ luật Hình sự năm 2015 còn áp dụng đến hết tháng 2 năm 2027. **Bộ luật Hình sự số 36/2026/QH16**, gồm 417 điều, có hiệu lực từ ngày 1 tháng 3 năm 2027. Tuy vậy, một số quy định **có lợi cho người phạm tội** đã được áp dụng sớm từ ngày 3 tháng 12 năm 2026, trong đó có mức định lượng tài sản cao hơn.\n\n> [!EXAMPLE] Ví dụ 1: Hai chiếc điện thoại 4 triệu đồng\n> **Mốc cũ:** trộm cắp từ 2 triệu đồng là có thể bị truy cứu trách nhiệm hình sự.\n>\n> **Mốc mới, áp dụng từ ngày 3 tháng 12 năm 2026:** từ 5 triệu đồng.\n>\n> **Vụ tháng 12:** 4 triệu dưới mốc mới, nên thường chỉ bị xử phạt hành chính, trả lại tài sản và bồi thường. Nếu người đó đã bị xử phạt hoặc có án tích về chiếm đoạt tài sản thì **vẫn có thể** là tội phạm.\n>\n> **Vụ tháng 6:** nếu đến nay chưa xử xong, người đó cũng có thể được áp dụng quy định mới có lợi hơn.\n\n> [!WARNING] Lỗi hay gặp: \"Dưới 5 triệu thì không sao\"\n> Dưới mốc vẫn là vi phạm pháp luật, vẫn bị phạt và phải trả lại. Nhiều hành vi như cướp tài sản hay sản xuất, mua bán ma túy không cần mốc tiền nào để thành tội phạm.\n\n> Nguồn: [Bộ luật Hình sự năm 2026, số 36/2026/QH16](https://thuvienphapluat.vn/van-ban/Trach-nhiem-hinh-su/Bo-luat-Hinh-su-2026-so-36-2026-QH16-713738.aspx); [Tạp chí Tòa án, Công văn 732 về quy định áp dụng từ ngày 3 tháng 12 năm 2026](https://tapchitoaan.vn/cong-van-732-cua-toa-an-nhan-dan-toi-cao-nhung-quy-dinh-hinh-su-va-to-tung-hinh-su-ap-dung-tu-ngay-0312202616867.html)",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i06_penalty",
      "moduleId": "glw_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Hình phạt và những cái bẫy của người trẻ",
      "summary": "Hình phạt, biện pháp tư pháp, một số tội hay gặp và việc cho thuê tài khoản ngân hàng.",
      "externalUrl": "https://www.youtube.com/watch?v=X371O4O9e1Q",
      "contentText": "> Câu hỏi của bài: **\"Cho anh thuê tài khoản ngân hàng, mỗi tháng 2 triệu, em không phải làm gì.\" Lời mời này nguy hiểm ở đâu?**\n\nHọc xong bài này, bạn phân biệt hình phạt với biện pháp tư pháp và nhận ra ba cái bẫy pháp lý quen thuộc *(CLO2, CLO4, CLO5)*.\n\n## 1. Hình phạt\n\n**Hình phạt chính** với cá nhân gồm: cảnh cáo, phạt tiền, cải tạo không giam giữ, trục xuất, tù có thời hạn (từ 3 tháng đến 20 năm với một tội), tù chung thân và tử hình. Mỗi tội chỉ bị áp dụng **một** hình phạt chính. Hình phạt bổ sung có thể là cấm hành nghề, tước một số quyền công dân, tịch thu tài sản.\n\n**Biện pháp tư pháp** không phải là hình phạt, mà để khắc phục và phòng ngừa: tịch thu vật, tiền liên quan đến tội phạm; trả lại tài sản, bồi thường, buộc công khai xin lỗi; bắt buộc chữa bệnh.\n\nBộ luật năm 2026 bỏ hình phạt tử hình ở thêm sáu tội và mở rộng phạt tiền, một thay đổi theo hướng nhân đạo hơn.\n\n## 2. Bốn nhóm tội nên biết\n\n| Nhóm | Ví dụ | Điều cần nhớ |\n| :--- | :--- | :--- |\n| Xâm phạm con người | Giết người, cố ý gây thương tích, làm nhục người khác | Một cú đánh \"cho bõ tức\" có thể thành án |\n| Xâm phạm sở hữu | Trộm cắp, lừa đảo, lạm dụng tín nhiệm | Từ ngày 3 tháng 12 năm 2026: mốc chung 5 triệu đồng, lạm dụng tín nhiệm 10 triệu đồng |\n| Trật tự công cộng, công nghệ | Đánh bạc, chiếm đoạt tài sản qua mạng | Đánh bạc từ 20 triệu đồng; dưới mức đó vẫn bị phạt hành chính |\n| Ma túy, giao thông | Tàng trữ, vận chuyển, mua bán; lái xe gây tai nạn nghiêm trọng | \"Cầm hộ một gói hàng\" không phải là lý do miễn tội |\n\n> [!EXAMPLE] Ví dụ 2: Tài khoản ngân hàng của Duy\n> **Tình huống:** Duy cho người lạ thuê tài khoản. Ba tuần sau, tài khoản nhận 300 triệu đồng của một người bị lừa rồi chuyển đi hết.\n>\n> **Duy có thể gặp gì?** bị xử phạt vì cho thuê tài khoản; bị xem xét về tội phạm nếu biết hoặc bỏ mặc việc tài khoản được dùng để lừa đảo; bị yêu cầu hoàn trả.\n>\n> **Việc cần làm ngay:** khóa tài khoản, báo ngân hàng, đến cơ quan công an trình báo và giữ toàn bộ tin nhắn.\n\n> [!TIP] Ba lời mời cần từ chối\n> **Cho thuê tài khoản hoặc sim. Nhận hộ gói hàng, chuyển tiền hộ người lạ. \"Việc nhẹ lương cao\" ở nước ngoài, không cần hợp đồng.** Tự hỏi: nếu việc này hợp pháp, vì sao họ không tự làm bằng tên của họ?\n\n## 3. Tự vệ đến đâu là đủ?\n\n**Phòng vệ chính đáng** là chống trả một cách cần thiết người đang xâm phạm lợi ích hợp pháp của mình hoặc người khác. Đây không phải là tội phạm. Nhưng khi kẻ tấn công đã bỏ chạy mà bạn đuổi theo đánh, thì không còn là phòng vệ. Hai câu hỏi cần trả lời: sự xâm phạm có **đang diễn ra** không, và mức chống trả có **cần thiết** không.\n\n> Nguồn: [Bộ luật Hình sự năm 2026, Điều 35 và các điều về tội phạm](https://thuvienphapluat.vn/van-ban/Trach-nhiem-hinh-su/Bo-luat-Hinh-su-2026-so-36-2026-QH16-713738.aspx); [LawPro, mức định lượng mới trong luật hình sự](https://lawpro.vn/dinh-luong-truy-cuu-hinh-su.html)",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i06_criminalcase",
      "moduleId": "glw_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Một vụ án hình sự đi qua những cửa nào?",
      "summary": "Tố tụng hình sự từ khởi tố đến thi hành án và quyền của người bị buộc tội.",
      "externalUrl": "https://www.youtube.com/watch?v=RJZNlprS3ws",
      "contentText": "> Câu hỏi của bài: **Báo đăng: \"Bắt nghi phạm trộm xe.\" Vì sao không được gọi người đó là \"tên tội phạm\"?**\n\nHọc xong bài này, bạn xếp đúng thứ tự các giai đoạn và nêu quyền của người bị buộc tội *(CLO1, CLO2, CLO4)*.\n\nCâu trả lời nằm ở nguyên tắc **suy đoán vô tội**: một người được coi là không có tội cho đến khi có **bản án kết tội của tòa án đã có hiệu lực pháp luật**. Trách nhiệm chứng minh thuộc về cơ quan tiến hành tố tụng; người bị buộc tội không phải tự chứng minh mình vô tội.\n\n## 1. Các giai đoạn\n\n| Giai đoạn | Ai làm chính? | Kết quả | Người liên quan được gọi là |\n| :--- | :--- | :--- | :--- |\n| 1. Khởi tố | Cơ quan điều tra | Quyết định khởi tố vụ án, bị can | Bị can |\n| 2. Điều tra | Cơ quan điều tra | Kết luận điều tra | Bị can |\n| 3. Truy tố | Viện kiểm sát nhân dân | Cáo trạng | Bị can |\n| 4. Xét xử | Tòa án nhân dân | Bản án sơ thẩm, có thể có phúc thẩm | Bị cáo |\n| 5. Thi hành án | Cơ quan thi hành án hình sự | Chấp hành bản án, tái hòa nhập | Người bị kết án |\n\nTòa án nhân dân khu vực xét xử sơ thẩm vụ án có hình phạt đến 20 năm tù; tòa án cấp tỉnh xử sơ thẩm vụ có khung đến tù chung thân, tử hình. Bản án sơ thẩm bị kháng cáo trong **15 ngày**, quyết định trong 7 ngày.\n\nSau khi bản án có hiệu lực vẫn còn hai cửa đặc biệt: **giám đốc thẩm** khi phát hiện vi phạm pháp luật nghiêm trọng, và **tái thẩm** khi có tình tiết mới làm thay đổi cơ bản nội dung bản án.\n\n## 2. Quyền của người bị buộc tội\n\n> [!EXAMPLE] Ví dụ 3: Duy bị mời lên làm việc\n> **Việc nên làm:** hỏi rõ mình được mời với tư cách gì; đọc kỹ biên bản, yêu cầu sửa chỗ sai rồi mới ký; nhờ người bào chữa.\n>\n> **Quyền của Duy:** được biết lý do; được trình bày hoặc **không buộc phải đưa ra lời khai chống lại chính mình**; được tự bào chữa hoặc nhờ luật sư; được khiếu nại.\n>\n> **Việc không nên:** xóa tin nhắn, bỏ trốn, nhờ \"chạy án\".\n\nBộ luật Tố tụng hình sự số 50/2026/QH16 có hiệu lực từ ngày 1 tháng 3 năm 2027, bổ sung thủ tục dành cho người tự nguyện nhận tội và khung pháp lý cho tố tụng điện tử.\n\n> [!WARNING] Lỗi hay gặp: Xét xử trên mạng xã hội\n> Đăng ảnh, địa chỉ và gọi một người là \"kẻ trộm\" khi tòa án chưa kết tội có thể xâm phạm danh dự và đời sống riêng tư của họ. Người đăng có thể phải chịu trách nhiệm, kể cả khi sau này người kia bị kết án vì việc khác.\n\n> Nguồn: [Báo Hà Nội Mới, điểm mới của Bộ luật Tố tụng hình sự năm 2026](https://hanoimoi.vn/nhung-diem-moi-cua-bo-luat-to-tung-hinh-su-nam-2026-1770202.html); [Luật Minh Khuê, thời hạn kháng cáo hình sự](https://luatminhkhue.vn/thoi-han-khang-cao-khang-nghi-ban-an-so-tham-hinh-su.aspx); [Luật Dương Gia, giám đốc thẩm và tái thẩm](https://luatduonggia.vn/phap-luat/so-tham-phuc-tham-giam-doc-tham-tai-tham-trong-to-tung-hinh-su-la-gi/)",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i06_corruption",
      "moduleId": "glw_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Phong bì \"cho nhanh việc\"",
      "summary": "Tham nhũng là gì, đặc trưng, các nhóm hành vi, kê khai tài sản và cách ứng xử.",
      "externalUrl": "https://www.youtube.com/watch?v=TT4H1kqnxF0",
      "contentText": "> Câu hỏi của bài: **Người ta gợi ý \"bồi dưỡng\" 500.000 đồng để hồ sơ xong sớm. Ai cũng làm vậy. Sai ở đâu?**\n\nHọc xong bài này, bạn nhận ra hành vi tham nhũng qua ba dấu hiệu và chọn cách từ chối an toàn *(CLO2, CLO4, CLO5, CLO6)*.\n\n## 1. Ba dấu hiệu\n\nLuật Phòng, chống tham nhũng năm 2018 định nghĩa: tham nhũng là hành vi của **người có chức vụ, quyền hạn** đã **lợi dụng chức vụ, quyền hạn đó** vì **vụ lợi**. Thiếu một trong ba dấu hiệu thì hành vi có thể sai, nhưng không gọi là tham nhũng.\n\n| Tình huống | Có chức vụ? | Lợi dụng? | Vụ lợi? | Kết luận |\n| :--- | :---: | :---: | :---: | :--- |\n| Cán bộ nhận tiền để duyệt hồ sơ | Có | Có | Có | Tham nhũng, nhận hối lộ |\n| Kế toán trường lập hóa đơn khống lấy tiền | Có | Có | Có | Tham nhũng, tham ô |\n| Người lạ trộm két của ủy ban | Không | Không | Có | Trộm cắp, không phải tham nhũng |\n| Cán bộ làm mất hồ sơ do cẩu thả | Có | Không | Không | Vi phạm kỷ luật, có thể nặng hơn |\n\nCác nhóm hành vi điển hình trong khu vực nhà nước: tham ô tài sản, nhận hối lộ, lạm dụng chức vụ chiếm đoạt tài sản, lợi dụng chức vụ gây ảnh hưởng để trục lợi, giả mạo trong công tác, nhũng nhiễu. Luật cũng áp dụng cho **doanh nghiệp, tổ chức ngoài nhà nước** với một số hành vi như tham ô, nhận hối lộ.\n\n> [!EXAMPLE] Ví dụ 4: Mẹ Thu và chiếc phong bì\n> **Tình huống:** người nhận hồ sơ nói \"giấy tờ còn lâu, chị tính sao cho em út uống nước\".\n>\n> **Rủi ro nếu đưa:** người đưa cũng vi phạm; giá trị lớn thì là tội đưa hối lộ. Lần sau tiệm sẽ lại bị \"gợi ý\".\n>\n> **Cách từ chối:** \"Chị ghi giúp em giấy hẹn ngày trả kết quả ạ.\" Giấy hẹn có ngày là công cụ mạnh nhất: quá hạn thì có căn cứ để phản ánh.\n\n> [!WARNING] Lỗi hay gặp: Gọi hối lộ bằng tên dễ nghe\n> \"Cảm ơn\", \"bồi dưỡng\", \"trà nước\" không làm thay đổi bản chất. Thử một câu: *nếu ghi khoản này vào biên lai công khai, hai bên có dám ký không?*\n\n## 2. Phòng ngừa và ai có trách nhiệm\n\n- **Công khai, minh bạch:** ngân sách, thủ tục, tuyển dụng phải được công bố.\n- **Kê khai tài sản, thu nhập:** theo luật sửa đổi có hiệu lực từ ngày 1 tháng 7 năm 2026, người có nghĩa vụ phải kê khai tài sản từ **150 triệu đồng** (trước là 50 triệu), và kê khai bổ sung khi biến động từ 1 tỷ đồng trong năm.\n- **Cơ quan có trách nhiệm:** Thanh tra, Kiểm toán nhà nước, cơ quan điều tra, Viện kiểm sát, Tòa án, cùng Quốc hội, Hội đồng nhân dân, Mặt trận Tổ quốc, báo chí và **mỗi công dân**.\n\n> Nguồn: [Công an Quảng Ngãi, điểm mới của luật sửa đổi có hiệu lực từ ngày 1 tháng 7 năm 2026](https://congan.quangngai.gov.vn/danh-muc-san-pham/-tin-tuc-su-kien/mot-so-diem-moi-cua-luat-sua-doi-bo-sung-mot-so-dieu-cua-luat-phong-chong-tham-nhung.html); [Luật Minh Khuê, các hành vi tham nhũng](https://luatminhkhue.vn/cac-hanh-vi-tham-nhung-theo-quy-dinh-cua-phap-luat-hien-hanh.aspx)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i06_keepup",
      "moduleId": "glw_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.5: Luật đổi liên tục, người đi làm theo kịp bằng cách nào?",
      "summary": "Lịch hiệu lực của các luật mới, hội nhập quốc tế và thói quen tuân thủ trong nghề.",
      "externalUrl": "https://www.youtube.com/watch?v=TYE0TSfwDR4",
      "contentText": "> Câu hỏi của bài: **Kiến thức pháp luật bạn học năm nay có còn đúng khi bạn đi làm ba năm nữa không?**\n\nHọc xong bài này, bạn lập lịch theo dõi luật cho nghề của mình và nêu ba thói quen tuân thủ *(CLO4, CLO5, CLO6)*.\n\nCâu trả lời ngắn: các **nguyên tắc** còn, các **con số và điều khoản** thì không chắc. Riêng kỳ họp cuối năm 2026, Quốc hội đã thông qua 38 luật. Vì vậy thứ cần mang theo từ khóa học này không phải là bảng số, mà là **cách kiểm tra**.\n\n## 1. Lịch hiệu lực cần ghi nhớ\n\n| Ngày có hiệu lực | Văn bản | Đụng đến ai? |\n| :--- | :--- | :--- |\n| 1 tháng 1 năm 2027 | Nghị định 399/2026 về lương tối thiểu | Người đi làm, chủ tiệm |\n| 1 tháng 3 năm 2027 | Bộ luật Hình sự, Bộ luật Tố tụng hình sự, Luật Hộ tịch, Luật Nuôi con nuôi, Luật số 52/2026 về ngày nghỉ | Mọi người |\n| 1 tháng 7 năm 2027 | Luật Đất đai số 47/2026 | Người có nhà đất |\n| 1 tháng 1 năm 2028 | Luật Xử lý vi phạm hành chính số 40/2026 | Mọi người, doanh nghiệp |\n\n## 2. Luật Việt Nam và cam kết quốc tế\n\nKhi Việt Nam tham gia một điều ước quốc tế, nhiều luật trong nước được sửa để phù hợp. Nếu văn bản quy phạm pháp luật trong nước và điều ước mà Việt Nam là thành viên quy định khác nhau về cùng một vấn đề, thì nói chung **áp dụng điều ước, trừ Hiến pháp**. Vì thế người làm xuất khẩu phải theo dõi cả luật Việt Nam, điều ước, và luật của nước nhập hàng.\n\n> [!EXAMPLE] Ví dụ 5: Khoa lập \"sổ luật\" cho nghề kế toán\n> **Bước 1:** liệt kê năm văn bản đụng đến việc hằng ngày: kế toán, thuế, hóa đơn, bảo hiểm, lao động.\n>\n> **Bước 2:** mỗi văn bản ghi số hiệu, ngày hiệu lực, link gốc, người phụ trách.\n>\n> **Bước 3:** ngày đầu mỗi tháng dành 20 phút kiểm tra lại cột \"tình trạng hiệu lực\".\n\n> [!EXAMPLE] Ví dụ 6: \"Sếp bảo làm\"\n> **Tình huống:** sếp bảo Khoa xuất hóa đơn cho một đơn hàng không có thật.\n>\n> **Ba câu trả lời xếp theo mức độ:** \"Em cần chứng từ giao hàng để lập ạ.\" Nếu vẫn bị ép: \"Anh gửi yêu cầu này qua thư điện tử giúp em.\" Nếu có thư thật: từ chối, báo người quản lý cao hơn, và cân nhắc nghỉ việc.\n>\n> **Rút ra:** làm theo lệnh trái luật không tự động được miễn trách nhiệm. Tên người ký trên chứng từ là tên của bạn.\n\n> [!TIP] Ba thói quen của người làm nghề tử tế\n> **Hỏi bằng văn bản, lưu chứng cứ, và dừng lại khi thấy mình phải giấu.** Khi một việc chỉ làm được nếu không ai biết, thường nó có vấn đề về luật hoặc về đạo đức.\n\n> [!WARNING] Lỗi hay gặp: Hỏi AI rồi tin luôn\n> Công cụ AI có thể đưa ra số điều luật đã hết hiệu lực hoặc không tồn tại, bằng giọng rất chắc chắn. Dùng AI để hiểu ý chính, rồi **mở văn bản gốc** kiểm tra số hiệu, ngày hiệu lực và nguyên văn điều khoản.\n\n> Nguồn: [Dân chủ và Pháp luật, 38 luật thông qua năm 2026](https://danchuphapluat.vn/danh-sach-toan-van-38-luat-duoc-thong-qua-tai-ky-hop-thu-2-quoc-hoi-khoa-xvi-10925.html); nguyên tắc áp dụng điều ước theo Luật Điều ước quốc tế năm 2016\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Ngày 20 tháng 12 năm 2026, một người lừa bán hàng qua mạng, chiếm đoạt 6 triệu đồng. Hành vi có đạt mốc định lượng của tội lừa đảo không?\n2. Xếp thứ tự: truy tố, thi hành án, khởi tố, xét xử, điều tra.\n3. Một giảng viên được giao chấm thi, nhận quà để nâng điểm. Kiểm tra ba dấu hiệu tham nhũng.\n\n> [!NOTE] Đáp án\n> Câu 1: có, vì mốc áp dụng từ ngày 3 tháng 12 năm 2026 là 5 triệu đồng và 6 triệu vượt mốc này; các dấu hiệu khác của tội vẫn phải được chứng minh. Câu 2: khởi tố, điều tra, truy tố, xét xử, thi hành án. Câu 3: có quyền hạn được giao là chấm thi, lợi dụng quyền hạn đó, và nhận quà là vụ lợi, nên đủ cả ba dấu hiệu.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i06_fc",
      "moduleId": "glw_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Hình sự và phòng chống tham nhũng (9 thẻ)",
      "summary": "Tội phạm, hình phạt, tố tụng hình sự và tham nhũng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "glw_fc06_1",
            "front": "Bốn dấu hiệu của tội phạm",
            "back": "Nguy hiểm đáng kể, được luật hình sự quy định, có lỗi, người có năng lực trách nhiệm"
          },
          {
            "id": "glw_fc06_2",
            "front": "Tội ít nghiêm trọng",
            "back": "Mức cao nhất đến 3 năm tù"
          },
          {
            "id": "glw_fc06_3",
            "front": "Tuổi chịu trách nhiệm hình sự về mọi tội",
            "back": "Từ đủ 16 tuổi"
          },
          {
            "id": "glw_fc06_4",
            "front": "Mốc trộm cắp và lừa đảo từ ngày 3 tháng 12 năm 2026",
            "back": "5 triệu đồng (trước là 2 triệu); dưới mốc vẫn có thể là tội trong một số trường hợp"
          },
          {
            "id": "glw_fc06_5",
            "front": "Suy đoán vô tội",
            "back": "Coi là không có tội cho đến khi có bản án kết tội đã có hiệu lực"
          },
          {
            "id": "glw_fc06_6",
            "front": "Năm giai đoạn của vụ án hình sự",
            "back": "Khởi tố, điều tra, truy tố, xét xử, thi hành án"
          },
          {
            "id": "glw_fc06_7",
            "front": "Giám đốc thẩm và tái thẩm",
            "back": "Vi phạm pháp luật nghiêm trọng; tình tiết mới"
          },
          {
            "id": "glw_fc06_8",
            "front": "Ba dấu hiệu của tham nhũng",
            "back": "Có chức vụ, quyền hạn; lợi dụng nó; vì vụ lợi"
          },
          {
            "id": "glw_fc06_9",
            "front": "Mức kê khai tài sản từ ngày 1 tháng 7 năm 2026",
            "back": "Tài sản từ 150 triệu đồng (trước là 50 triệu)"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i06_quiz",
      "moduleId": "glw_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Hình sự và phòng chống tham nhũng (8 câu • 13 phút)",
      "summary": "Kiểm tra tội phạm, hình phạt, tố tụng hình sự và tham nhũng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "glw_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Ai có quyền tuyên một người là có tội?",
            "options": [
              {
                "id": "a",
                "text": "Cơ quan điều tra"
              },
              {
                "id": "b",
                "text": "Viện kiểm sát nhân dân"
              },
              {
                "id": "c",
                "text": "Tòa án nhân dân"
              },
              {
                "id": "d",
                "text": "Báo chí"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chỉ bản án của tòa án đã có hiệu lực mới xác định một người có tội.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "glw_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Một tội có khung hình phạt cao nhất là 10 năm tù thuộc loại nào?",
            "options": [
              {
                "id": "a",
                "text": "Rất nghiêm trọng"
              },
              {
                "id": "b",
                "text": "Ít nghiêm trọng"
              },
              {
                "id": "c",
                "text": "Nghiêm trọng"
              },
              {
                "id": "d",
                "text": "Đặc biệt nghiêm trọng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trên 7 năm đến 15 năm là tội rất nghiêm trọng; xét theo mức cao nhất của khung, không phải mức tòa án tuyên.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "glw_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Ngày 15 tháng 12 năm 2026, một người chưa từng vi phạm trộm chiếc xe đạp 3 triệu đồng. Nhận định nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chắc chắn bị phạt tù vì vượt 2 triệu đồng"
              },
              {
                "id": "b",
                "text": "Thường bị xử phạt hành chính và phải trả lại xe"
              },
              {
                "id": "c",
                "text": "Không bị xử lý vì dưới 5 triệu đồng"
              },
              {
                "id": "d",
                "text": "Chỉ cần xin lỗi chủ xe là xong"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mốc 5 triệu đồng đã áp dụng từ ngày 3 tháng 12 năm 2026; dưới mốc vẫn là vi phạm hành chính.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "glw_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Bạn cùng phòng nhờ bạn mở tài khoản rồi đưa thẻ cho \"anh quen trên mạng\" với giá 1 triệu đồng. Bạn nên nói gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhận nếu người kia gửi căn cước"
              },
              {
                "id": "b",
                "text": "Nhận nhưng chỉ cho thuê 1 tháng"
              },
              {
                "id": "c",
                "text": "Nhận nếu trả trước đủ tiền"
              },
              {
                "id": "d",
                "text": "Từ chối và giải thích rằng tài khoản có thể bị dùng để nhận tiền lừa đảo"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cho thuê, bán tài khoản là hành vi bị cấm, và chủ tài khoản là người đầu tiên bị tìm đến.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "glw_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao người bị buộc tội không phải chứng minh mình vô tội?",
            "options": [
              {
                "id": "a",
                "text": "Vì luật sư sẽ làm thay"
              },
              {
                "id": "b",
                "text": "Vì họ không được phép nói"
              },
              {
                "id": "c",
                "text": "Vì tòa án luôn tin họ"
              },
              {
                "id": "d",
                "text": "Vì trách nhiệm chứng minh thuộc về cơ quan tiến hành tố tụng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đây là mặt còn lại của suy đoán vô tội: ai buộc tội thì phải chứng minh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "glw_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi nào là tham nhũng?",
            "options": [
              {
                "id": "a",
                "text": "Người bán hàng cân thiếu cho khách"
              },
              {
                "id": "b",
                "text": "Sinh viên quay cóp trong phòng thi"
              },
              {
                "id": "c",
                "text": "Trưởng phòng mua sắm của cơ quan nhà nước nhận tiền để chọn một nhà cung cấp"
              },
              {
                "id": "d",
                "text": "Cán bộ đi họp muộn vì kẹt xe"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chỉ trường hợp này có đủ chức vụ, lợi dụng chức vụ và vụ lợi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "glw_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Bộ luật Hình sự số 36/2026/QH16 có hiệu lực từ ngày nào?",
            "options": [
              {
                "id": "a",
                "text": "Ngày 1 tháng 3 năm 2027"
              },
              {
                "id": "b",
                "text": "Ngày 20 tháng 11 năm 2026"
              },
              {
                "id": "c",
                "text": "Ngày 1 tháng 1 năm 2028"
              },
              {
                "id": "d",
                "text": "Ngày 1 tháng 7 năm 2027"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Một số quy định có lợi cho người phạm tội được áp dụng sớm từ ngày 3 tháng 12 năm 2026.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "glw_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn làm ở công ty xuất khẩu nông sản sang châu Âu. Cách theo dõi luật nào đầy đủ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ theo dõi luật Việt Nam vì công ty ở Việt Nam"
              },
              {
                "id": "b",
                "text": "Theo dõi luật Việt Nam, điều ước liên quan và quy định của nước nhập hàng, có lịch kiểm tra định kỳ"
              },
              {
                "id": "c",
                "text": "Chờ khách hàng nhắc khi có thay đổi"
              },
              {
                "id": "d",
                "text": "Hỏi AI mỗi khi có sự cố"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trong hội nhập, một lô hàng chịu nhiều lớp quy định cùng lúc; kiểm tra định kỳ rẻ hơn sửa sai.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_genlaw_070011",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "glw_i06_final_quiz",
      "moduleId": "glw_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Pháp luật đại cương (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "glw_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Đặc trưng nào của nhà nước mà câu lạc bộ hay công ty không có?",
            "options": [
              {
                "id": "a",
                "text": "Có người đứng đầu"
              },
              {
                "id": "b",
                "text": "Có nội quy"
              },
              {
                "id": "c",
                "text": "Ban hành pháp luật bắt buộc với mọi người trên lãnh thổ"
              },
              {
                "id": "d",
                "text": "Có tài sản riêng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tổ chức nào cũng có thể có nội quy, nhưng chỉ nhà nước ban hành pháp luật và bảo đảm thực hiện bằng cưỡng chế.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Cơ quan nào có quyền ban hành Bộ luật Dân sự?",
            "options": [
              {
                "id": "a",
                "text": "Quốc hội"
              },
              {
                "id": "b",
                "text": "Chính phủ"
              },
              {
                "id": "c",
                "text": "Tòa án nhân dân tối cao"
              },
              {
                "id": "d",
                "text": "Bộ Tư pháp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hiến pháp, bộ luật và luật do Quốc hội ban hành.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Một thông tư quy định trái với luật. Áp dụng văn bản nào?",
            "options": [
              {
                "id": "a",
                "text": "Thông tư, vì chi tiết hơn"
              },
              {
                "id": "b",
                "text": "Luật, vì có hiệu lực pháp lý cao hơn"
              },
              {
                "id": "c",
                "text": "Văn bản nào dài hơn"
              },
              {
                "id": "d",
                "text": "Văn bản nào do cán bộ chọn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Văn bản cấp dưới phải phù hợp với văn bản cấp trên.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao Tòa án xét xử độc lập là một yêu cầu của nhà nước pháp quyền?",
            "options": [
              {
                "id": "a",
                "text": "Để tòa án không phải công bố bản án"
              },
              {
                "id": "b",
                "text": "Để thẩm phán tự đặt ra luật mới"
              },
              {
                "id": "c",
                "text": "Để vụ án được xử nhanh hơn"
              },
              {
                "id": "d",
                "text": "Để phán quyết dựa vào pháp luật, không dựa vào sức ép của ai"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khi chính cơ quan nhà nước là một bên, người dân chỉ yên tâm nếu tòa án chỉ tuân theo pháp luật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Hai bên ký hợp đồng mua bán bằng lái xe giả. Hợp đồng này thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Có hiệu lực vì tự nguyện"
              },
              {
                "id": "b",
                "text": "Có hiệu lực nếu có công chứng"
              },
              {
                "id": "c",
                "text": "Có hiệu lực sau khi trả đủ tiền"
              },
              {
                "id": "d",
                "text": "Vô hiệu vì vi phạm điều cấm của luật"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tự nguyện chưa đủ; mục đích và nội dung cũng phải hợp pháp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Bạn đặt cọc 3 triệu đồng thuê phòng. Chủ nhà đổi ý, cho người khác thuê. Không có thỏa thuận riêng. Bạn được nhận bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "3 triệu đồng"
              },
              {
                "id": "b",
                "text": "4,5 triệu đồng"
              },
              {
                "id": "c",
                "text": "6 triệu đồng"
              },
              {
                "id": "d",
                "text": "Không được nhận lại"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bên nhận cọc từ chối thì trả lại tiền cọc và một khoản tương đương: 3 + 3 = 6 triệu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Người chồng mất không có di chúc, di sản đã trừ nợ là 1.200 triệu đồng. Còn vợ, cha của ông và hai con. Mỗi suất là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "300 triệu đồng"
              },
              {
                "id": "b",
                "text": "400 triệu đồng"
              },
              {
                "id": "c",
                "text": "600 triệu đồng"
              },
              {
                "id": "d",
                "text": "240 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bốn người ở hàng thừa kế thứ nhất, mỗi suất 1.200 / 4 = 300 triệu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Theo Bộ luật Lao động năm 2019, lương thử việc ít nhất bằng bao nhiêu phần trăm lương của công việc?",
            "options": [
              {
                "id": "a",
                "text": "50%"
              },
              {
                "id": "b",
                "text": "85%"
              },
              {
                "id": "c",
                "text": "70%"
              },
              {
                "id": "d",
                "text": "100%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mức sàn này nằm ở Điều 26; hai bên có thể thỏa thuận cao hơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao một người từ đủ 14 đến dưới 16 tuổi vẫn có thể bị xử lý hình sự?",
            "options": [
              {
                "id": "a",
                "text": "Vì mọi tội đều áp dụng cho mọi lứa tuổi"
              },
              {
                "id": "b",
                "text": "Vì cha mẹ yêu cầu"
              },
              {
                "id": "c",
                "text": "Vì luật quy định trách nhiệm với một số tội rất nghiêm trọng, đặc biệt nghiêm trọng"
              },
              {
                "id": "d",
                "text": "Vì các em đã có căn cước"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Từ đủ 16 tuổi mới chịu trách nhiệm về mọi tội phạm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Bốn bước lập luận pháp lý theo thứ tự là gì?",
            "options": [
              {
                "id": "a",
                "text": "Kết luận, vấn đề, áp dụng, quy tắc"
              },
              {
                "id": "b",
                "text": "Quy tắc, kết luận, vấn đề, áp dụng"
              },
              {
                "id": "c",
                "text": "Áp dụng, quy tắc, kết luận, vấn đề"
              },
              {
                "id": "d",
                "text": "Vấn đề, quy tắc, áp dụng, kết luận"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Bước áp dụng nối quy tắc với sự việc cụ thể, và là bước hay bị bỏ qua nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Một bạn lập luận: \"Công ty này lớn nên không thể làm sai luật.\" Lỗi lập luận nằm ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Dùng danh tiếng thay cho quy tắc và bằng chứng"
              },
              {
                "id": "b",
                "text": "Dùng quá nhiều điều luật"
              },
              {
                "id": "c",
                "text": "Kết luận quá thận trọng"
              },
              {
                "id": "d",
                "text": "Trình bày sự việc quá chi tiết"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cần hỏi: công ty đã làm gì, điều nào cấm, bằng chứng ở đâu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Bạn đề nghị công ty trả thiếu lương làm thêm. Thư nào thuyết phục nhất?",
            "options": [
              {
                "id": "a",
                "text": "Trả tiền ngay, nếu không tôi đăng lên mạng"
              },
              {
                "id": "b",
                "text": "Bảng giờ có xác nhận cho thấy 10 giờ làm thêm; theo Điều 98 tôi đề nghị trả phần còn thiếu trước ngày 15"
              },
              {
                "id": "c",
                "text": "Ai cũng biết công ty trả thiếu"
              },
              {
                "id": "d",
                "text": "Tôi rất buồn và mong công ty xem lại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Có sự việc, bằng chứng, quy tắc, yêu cầu và thời hạn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Hân mua điện thoại, người bán không chịu bảo hành. Ngành luật nào liên quan trực tiếp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Luật Hình sự"
              },
              {
                "id": "b",
                "text": "Luật Dân sự và pháp luật bảo vệ người tiêu dùng"
              },
              {
                "id": "c",
                "text": "Luật Hiến pháp"
              },
              {
                "id": "d",
                "text": "Luật Hôn nhân và gia đình"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đây là quan hệ mua bán giữa hai bên bình đẳng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Lương giờ 50.000 đồng. Bạn làm thêm 4 giờ ngày thường và 6 giờ ngày nghỉ tuần, đều ban ngày. Tiền làm thêm tối thiểu là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "500.000 đồng"
              },
              {
                "id": "b",
                "text": "750.000 đồng"
              },
              {
                "id": "c",
                "text": "900.000 đồng"
              },
              {
                "id": "d",
                "text": "1.000.000 đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "4 × 50.000 × 150% = 300.000 và 6 × 50.000 × 200% = 600.000, tổng 900.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Một cửa hàng nhận quyết định phạt ngày 1 tháng 3 năm 2027 và không đồng ý. Trong thời hiệu thông thường, cửa hàng có thể làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Chờ quyết định tự hết hiệu lực"
              },
              {
                "id": "b",
                "text": "Tố cáo người ký vì không thích quyết định"
              },
              {
                "id": "c",
                "text": "Kháng cáo trong 15 ngày"
              },
              {
                "id": "d",
                "text": "Khiếu nại trong 90 ngày hoặc khởi kiện trong 1 năm"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Kháng cáo 15 ngày dành cho bản án sơ thẩm, không dành cho quyết định hành chính.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Trong thời kỳ hôn nhân, người vợ được bố mẹ tặng riêng 500 triệu đồng, có giấy tờ, và dùng góp mua căn nhà 2.000 triệu, không vay. Ly hôn, theo nguyên tắc chia đôi thì người chồng nhận bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "750 triệu đồng"
              },
              {
                "id": "b",
                "text": "1.000 triệu đồng"
              },
              {
                "id": "c",
                "text": "500 triệu đồng"
              },
              {
                "id": "d",
                "text": "1.250 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trừ phần riêng của vợ còn 1.500 triệu, chia đôi là 750 triệu; tòa án có thể điều chỉnh theo hoàn cảnh.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao \"sếp bảo làm\" không đủ để miễn trách nhiệm khi lập chứng từ giả?",
            "options": [
              {
                "id": "a",
                "text": "Vì người lập biết việc đó sai mà vẫn làm và ký tên"
              },
              {
                "id": "b",
                "text": "Vì sếp luôn đúng"
              },
              {
                "id": "c",
                "text": "Vì chỉ kế toán trưởng chịu trách nhiệm"
              },
              {
                "id": "d",
                "text": "Vì chứng từ giả không gây hại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trách nhiệm pháp lý gắn với hành vi và lỗi của từng người.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Bạn thực tập ở phòng khách hàng. Đồng nghiệp muốn mượn danh sách số điện thoại để bán hàng riêng. Bạn nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Đưa vì là đồng nghiệp"
              },
              {
                "id": "b",
                "text": "Từ chối và báo người phụ trách dữ liệu"
              },
              {
                "id": "c",
                "text": "Bán lại với giá thấp"
              },
              {
                "id": "d",
                "text": "Đưa nhưng xóa tên khách"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Số điện thoại là dữ liệu cá nhân, chỉ được dùng đúng mục đích khách đã đồng ý.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Nên hiểu câu \"Hiến pháp được sửa năm 2025\" thế nào cho đúng?",
            "options": [
              {
                "id": "a",
                "text": "Hiến pháp năm 2013 đã hết hiệu lực hoàn toàn"
              },
              {
                "id": "b",
                "text": "Phần quyền công dân được viết lại"
              },
              {
                "id": "c",
                "text": "Năm điều được sửa, chủ yếu về Mặt trận, Công đoàn và chính quyền địa phương"
              },
              {
                "id": "d",
                "text": "Tên nước đã thay đổi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nghị quyết 203/2025/QH15 sửa các Điều 9, 10, 84, 110 và 111.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "glw_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Tháng 4 năm 2027 bạn đọc một bài báo năm 2025 về tội trộm cắp. Bước nào cần làm trước khi dùng bài báo ấy?",
            "options": [
              {
                "id": "a",
                "text": "Dùng luôn vì luật ít khi thay đổi"
              },
              {
                "id": "b",
                "text": "Hỏi bạn bè xem có đúng không"
              },
              {
                "id": "c",
                "text": "Chỉ cần ghi tên tác giả"
              },
              {
                "id": "d",
                "text": "Kiểm tra lại số điều và mức tiền trong Bộ luật Hình sự số 36/2026"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Bộ luật mới có hiệu lực từ ngày 1 tháng 3 năm 2027, đổi cả số điều lẫn mức định lượng.",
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
      "id": "glw_ann_welcome",
      "classId": "public_lms_genlaw_070011",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Pháp luật đại cương (070011)!",
      "content": "Khóa học có 6 chương trong 6 tuần, bám theo đề cương 070011. Hãy đọc bài hướng dẫn học, lưu phiếu tra cứu, rồi vào Chương 1 để gặp gia đình Hân. Nhiều luật mới có hiệu lực từ ngày 1 tháng 3 năm 2027, nên mỗi bài đều ghi rõ quy định nào đang áp dụng. Đây là bài học, không phải tư vấn pháp lý. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-27T12:00:00Z"
    }
  ]
}
GLW_SEED_JSON;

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
