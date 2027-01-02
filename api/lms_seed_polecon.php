<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Kinh tế chính trị Mác - Lênin (075581)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/politicalEconomyLmsSeed.ts (7 modules, 42 published items).
 */

function ensurePoliticalEconomyFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_polecon_075581';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['pec_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'PEC_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_polecon_075581",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "075581",
    "title": "Kinh tế chính trị Mác - Lênin (075581) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 075581 (2 tín chỉ, 6 tuần). Gồm 24 bài giảng ngắn, 24 video, 48 flashcard, 70 câu trắc nghiệm và 2 bài tập. Nội dung đi từ hàng hóa, tiền, giá trị thặng dư, cạnh tranh và độc quyền đến kinh tế thị trường định hướng xã hội chủ nghĩa, quan hệ lợi ích, công nghiệp hóa và hội nhập. Mỗi bài mở bằng một câu hỏi đời thường, có ví dụ tính từng bước và số liệu Việt Nam 2025 đến 2026 kèm nguồn.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "KTCT01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "30 giờ có hướng dẫn + 70 giờ tự học (Tổng 100 giờ • 2 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Phân tích được những quy luật cơ bản, cốt lõi của kinh tế chính trị Mác - Lênin trong bối cảnh phát triển kinh tế của đất nước và thế giới ngày nay.",
        "CLO2 (K1): Vận dụng kiến thức cơ bản để hình thành tư duy phân tích, đánh giá, nhận diện bản chất các quan hệ lợi ích kinh tế và giải thích một số vấn đề đương đại.",
        "CLO3 (S1): Xây dựng kỹ năng giải quyết các vấn đề về quan hệ lợi ích và hội nhập kinh tế quốc tế một cách sáng tạo, linh hoạt trong bối cảnh công nghiệp hóa, hiện đại hóa.",
        "CLO4 (S1): Phát triển kỹ năng làm việc nhóm và thuyết trình qua thảo luận, tranh luận các vấn đề kinh tế - chính trị đương đại.",
        "CLO5 (A2): Thể hiện thái độ tích cực trong việc vận dụng quan điểm kinh tế chính trị Mác - Lênin vào tu dưỡng, rèn luyện đạo đức và tham gia hoạt động kinh tế - xã hội."
      ],
      "gradingWeights": {
        "quizPercent": 50,
        "assignmentPercent": 30,
        "completionPercent": 20
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (20g)",
          "topic": "Bài 1: Đối tượng, phương pháp nghiên cứu và chức năng",
          "activity": "Trên lớp. Bài 1.1 đến 1.3, flashcard, quiz."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Bài 2: Hàng hóa, thị trường và vai trò của các chủ thể",
          "activity": "Tự học. Bài 2.1 đến 2.5, flashcard, quiz. Lập nhóm, chọn món hàng để mổ xẻ giá."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Bài 3: Giá trị thặng dư trong nền kinh tế thị trường",
          "activity": "Trực tuyến. Bài 3.1 đến 3.5, flashcard, quiz. Trình bày Bài tập 1 của nhóm (10%)."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Bài 4: Cạnh tranh và độc quyền trong nền kinh tế thị trường",
          "activity": "Tự học. Bài 4.1 đến 4.4, flashcard, quiz. Chọn đề tài tự luận, tìm số liệu."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Bài 5: Kinh tế thị trường định hướng xã hội chủ nghĩa và các quan hệ lợi ích",
          "activity": "Trên lớp. Bài 5.1 đến 5.3, flashcard, quiz. Nộp Bài tập 2, tự luận (20%)."
        },
        {
          "week": "Tuần 6 (20g)",
          "topic": "Bài 6: Công nghiệp hóa, hiện đại hóa và hội nhập kinh tế quốc tế",
          "activity": "Tự học. Bài 6.1 đến 6.4, flashcard, quiz và đề tổng hợp trước khi thi cuối kỳ (60%)."
        }
      ],
      "capstoneScenario": {
        "title": "Từ giá một món hàng đến một quan hệ lợi ích: đọc nền kinh tế quanh bạn",
        "description": "Nhóm mổ xẻ giá của một món hàng thật thành chi phí, tiền công và phần còn lại. Sau đó, mỗi người viết một bài tự luận về một quan hệ lợi ích có thật, có số liệu và đề xuất.",
        "deliverables": [
          "Bảng tính giá của một món hàng, có ghi rõ số thật và số ước lượng (Tuần 2 đến 3)",
          "Bài trình bày và tranh luận nhóm (Tuần 3, 10%)",
          "Bài tự luận cá nhân 900 đến 1.200 từ (Tuần 5, 20%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "C. Mác, Tư bản, tập I, bản tiếng Anh, Marxists Internet Archive",
          "url": "https://www.marxists.org/archive/marx/works/1867-c1/index.htm",
          "category": "Tác phẩm kinh điển"
        },
        {
          "name": "V. I. Lênin, Chủ nghĩa đế quốc, chương VII, Marxists Internet Archive",
          "url": "https://www.marxists.org/archive/lenin/works/1916/imp-hsc/ch07.htm",
          "category": "Tác phẩm kinh điển"
        },
        {
          "name": "Nghị quyết Đại hội XIV, Báo điện tử Chính phủ",
          "url": "https://baochinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-102260206211344712.htm",
          "category": "Văn kiện, pháp luật"
        },
        {
          "name": "Tạp chí Công Thương, Nghị quyết 79-NQ/TW",
          "url": "https://tapchicongthuong.vn/bo-chinh-tri-ban-hanh-nghi-quyet-ve-phat-trien-kinh-te-nha-nuoc-390350.htm",
          "category": "Văn kiện, pháp luật"
        },
        {
          "name": "LuatVietnam, điểm mới của Luật Cạnh tranh sửa đổi 2026",
          "url": "https://luatvietnam.vn/linh-vuc-khac/diem-moi-luat-canh-tranh-sua-doi-2026-883-116836-article.html",
          "category": "Văn kiện, pháp luật"
        },
        {
          "name": "Cục Thống kê, báo cáo 9 tháng năm 2026",
          "url": "https://www.nso.gov.vn/bai-top/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/",
          "category": "Số liệu, nghiên cứu"
        },
        {
          "name": "Cục Thống kê, Khảo sát mức sống dân cư 2025",
          "url": "https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf",
          "category": "Số liệu, nghiên cứu"
        }
      ]
    },
    "createdAt": "2026-12-27T12:00:00Z",
    "updatedAt": "2026-12-27T12:00:00Z"
  },
  "modules": [
    {
      "id": "pec_m00",
      "classId": "public_lms_polecon_075581",
      "title": "Tổng quan & Định hướng học tập (075581)",
      "description": "Lộ trình 6 tuần (100 giờ), giáo trình, bảng ký hiệu và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "pec_m01",
      "classId": "public_lms_polecon_075581",
      "title": "Bài 1: Đối tượng, phương pháp nghiên cứu và chức năng của kinh tế chính trị Mác - Lênin",
      "description": "Tuần 1 • CLO1, CLO2, CLO5 • Lịch sử hình thành, đối tượng, phương pháp và bốn chức năng",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "pec_m02",
      "classId": "public_lms_polecon_075581",
      "title": "Bài 2: Hàng hóa, thị trường và vai trò của các chủ thể tham gia thị trường",
      "description": "Tuần 2 • CLO1 đến CLO3, CLO5 • Hàng hóa, giá trị, tiền, các quy luật và chủ thể thị trường",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "pec_m03",
      "classId": "public_lms_polecon_075581",
      "title": "Bài 3: Giá trị thặng dư trong nền kinh tế thị trường",
      "description": "Tuần 3 • CLO1 đến CLO5 • Sức lao động, giá trị thặng dư, tích lũy, lợi nhuận, lợi tức, địa tô và Bài tập 1 của nhóm",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "pec_m04",
      "classId": "public_lms_polecon_075581",
      "title": "Bài 4: Cạnh tranh và độc quyền trong nền kinh tế thị trường",
      "description": "Tuần 4 • CLO1, CLO2, CLO4 • Hai loại cạnh tranh, độc quyền, năm đặc điểm và độc quyền nhà nước",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "pec_m05",
      "classId": "public_lms_polecon_075581",
      "title": "Bài 5: Kinh tế thị trường định hướng xã hội chủ nghĩa và các quan hệ lợi ích kinh tế ở Việt Nam",
      "description": "Tuần 5 • CLO1 đến CLO5 • Mô hình kinh tế, thể chế, quan hệ lợi ích và Bài tập 2 tự luận",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "pec_m06",
      "classId": "public_lms_polecon_075581",
      "title": "Bài 6: Công nghiệp hóa, hiện đại hóa và hội nhập kinh tế quốc tế của Việt Nam",
      "description": "Tuần 6 • CLO1 đến CLO5 • Cách mạng công nghiệp, công nghiệp hóa, hội nhập, tự chủ và đề tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i00_guide",
      "moduleId": "pec_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 6 tuần, bảng ký hiệu và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 075581, ký hiệu dùng trong khóa và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **phân tích được những quy luật cốt lõi của kinh tế chính trị Mác - Lênin**, nhận ra bản chất của các quan hệ lợi ích, giải thích một số vấn đề kinh tế hôm nay và thảo luận về chúng một cách có căn cứ.\n\nKhóa học bám theo đề cương **Kinh tế chính trị Mác - Lênin (075581)**, 2 tín chỉ, **100 giờ**: 30 giờ có hướng dẫn (10 giờ trên lớp, 20 giờ trực tuyến) và 70 giờ tự học, trong 6 tuần. Học phần học trước là Triết học Mác - Lênin.\n\n**Tài liệu theo đề cương:**\n\n- Ngô Tuấn Nghĩa và cộng sự (2021), *Giáo trình Kinh tế chính trị Mác - Lênin* (dành cho bậc đại học hệ không chuyên lý luận chính trị), NXB Chính trị quốc gia, Hà Nội. Đây là giáo trình chính.\n- Bộ Giáo dục và Đào tạo (2019), *Giáo trình Kinh tế chính trị Mác - Lênin*. Tài liệu tham khảo.\n- Phạm Văn Sinh, Phạm Quang Phan (chủ biên) và cộng sự (2018), *Giáo trình Những nguyên lý cơ bản của chủ nghĩa Mác - Lênin*. Sách của chương trình cũ, gộp ba môn; chỉ nên đọc phần kinh tế chính trị.\n\nBài giảng, ví dụ và câu hỏi trong khóa này do ban biên tập **tự soạn**, theo thứ tự các bài của đề cương, không chép từ sách. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Về cách trình bày:** đây là môn lý luận chính trị, nên bài học trình bày quan điểm của giáo trình. Ở chỗ giới nghiên cứu còn nhìn khác nhau, bài học nói rõ điều đó. Bạn được khuyến khích đặt câu hỏi, miễn là có căn cứ.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Đọc câu hỏi đầu bài** và viết câu trả lời của bạn trong một phút.\n2. **Xem video**, ghi ba khái niệm mới. Video do các giảng viên và kênh bên ngoài thực hiện, có thể khác bài học vài chỗ.\n3. **Đọc bài và bấm máy tính cùng ví dụ.** Bài 2 và Bài 3 có công thức: hãy che kết quả, tự tính rồi mới xem.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n6. **So lại câu trả lời đầu tiên** của bạn. Bạn đổi ý ở đâu, vì sao?\n\n**Lịch 6 tuần:** mỗi tuần một bài. Theo đề cương, Bài 1 và Bài 5 học trên lớp, Bài 3 học trực tuyến, Bài 2, Bài 4 và Bài 6 chủ yếu tự học. Bài 1 và Bài 6 nặng nhất (20 giờ mỗi bài). Riêng Bài 3 có nhiều công thức, nên bạn hãy chia thành ít nhất ba buổi.\n\n## 3. Bảng ký hiệu\n\n| Ký hiệu | Nghĩa | Công thức |\n| :---: | :--- | :--- |\n| $c$ | Tư bản bất biến | Máy, nguyên liệu |\n| $v$ | Tư bản khả biến | Tiền mua sức lao động |\n| $m$ | Giá trị thặng dư | Giá trị mới trừ $v$ |\n| $G$ | Giá trị hàng hóa | $G = c + v + m$ |\n| $m'$ | Tỷ suất giá trị thặng dư | $m' = m : v \\times 100\\%$ |\n| $M$ | Khối lượng giá trị thặng dư | $M = m' \\times V$ |\n| $k$ | Chi phí sản xuất | $k = c + v$ |\n| $p'$ | Tỷ suất lợi nhuận | $p' = p : (c + v) \\times 100\\%$ |\n\nRiêng ở Bài 2.4, chữ $M$ chỉ lượng tiền cần cho lưu thông, theo cách viết của phần tiền tệ.\n\n## 4. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Chuyên cần | 10% | Mức hoàn thành bài học |\n| Làm việc nhóm, tuần 3 | 10% | Bài tập 1 |\n| Tự luận, tuần 5 | 20% | Bài tập 2 |\n| Cuối kỳ, trắc nghiệm | 60% | Quiz mỗi bài và đề tổng hợp để luyện, bài thi thật do nhà trường tổ chức |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: quiz 50%, bài tập 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\nĐề cương chưa có thang chấm cho bài tự luận, nên rubric của Bài tập 2 do ban biên tập đề xuất.\n\n## 5. Bốn nguyên tắc khi học\n\n- **Hỏi về quan hệ, không chỉ hỏi về con số.** Sau mỗi con số, hãy hỏi ai làm, ai sở hữu, ai được hưởng.\n- **Lý luận đi cùng số liệu.** Mỗi nhận định về hôm nay cần một con số hoặc một ví dụ có nguồn.\n- **Trình bày công bằng ý kiến khác** rồi mới trả lời.\n- **Phân biệt ví dụ giả định và số liệu thật.** Trong khóa này, ví dụ mở bằng chữ \"Giả sử\" là số tự đặt để dễ tính.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i00_capital",
      "moduleId": "pec_m00",
      "itemType": "DOCUMENT",
      "title": "Văn bản gốc: C. Mác, Tư bản, tập I (1867)",
      "summary": "Bản tiếng Anh miễn phí, dùng cho Bài 1 đến Bài 3.",
      "externalUrl": "https://www.marxists.org/archive/marx/works/1867-c1/index.htm",
      "contentText": "Trang [Marxists Internet Archive](https://www.marxists.org/archive/marx/works/1867-c1/index.htm) đăng miễn phí bản tiếng Anh. Bạn không cần đọc cả bộ. Hãy đọc ba đoạn ngắn: lời tựa lần xuất bản đầu (mục đích và phương pháp), phần 1 chương 1 (hai thuộc tính của hàng hóa) và ví dụ kéo sợi ở chương 9 (tỷ suất giá trị thặng dư). Lưu ý bản tiếng Anh đánh số chương khác bản tiếng Đức và một số bản tiếng Việt. Nếu đọc tiếng Việt, hãy tìm bản của NXB Chính trị quốc gia Sự thật ở thư viện.",
      "config": {},
      "estimatedMinutes": 12,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i00_nghiquyet",
      "moduleId": "pec_m00",
      "itemType": "DOCUMENT",
      "title": "Văn kiện: Nghị quyết Đại hội XIV của Đảng (2026)",
      "summary": "Toàn văn trên Báo điện tử Chính phủ, dùng cho Bài 5, Bài 6 và Bài tập 2.",
      "externalUrl": "https://baochinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-102260206211344712.htm",
      "contentText": "Trang [Nghị quyết Đại hội XIV](https://baochinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-102260206211344712.htm) đăng toàn văn. Khi đọc, hãy tìm bốn điều: mục tiêu tăng trưởng đến năm 2030, vai trò của kinh tế nhà nước, vai trò của kinh tế tư nhân, và mô hình tăng trưởng mới. Giáo trình in trước Đại hội XIV, nên hãy dùng trang này để cập nhật số liệu và cách diễn đạt.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i01_history",
      "moduleId": "pec_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Kinh tế chính trị từ đâu mà có?",
      "summary": "Bốn chặng đường từ chủ nghĩa trọng thương đến C. Mác, Ph. Ăngghen và V. I. Lênin.",
      "externalUrl": "https://www.youtube.com/watch?v=Vk2RxhXNNPw",
      "contentText": "> Câu hỏi của bài: **một nước giàu lên nhờ đâu: nhờ tích trữ vàng, nhờ ruộng đất, hay nhờ lao động của người dân?**\n\nHọc xong bài này, bạn kể được các chặng hình thành và phát triển của kinh tế chính trị, và nói được C. Mác đã kế thừa, thay đổi điều gì *(CLO1)*.\n\n## 1. Một câu hỏi, ba câu trả lời\n\nThuật ngữ **kinh tế chính trị** xuất hiện năm 1615, trong một cuốn sách của nhà kinh tế người Pháp A. Montchretien. Nhưng phải đến thế kỷ XVIII, nó mới thành một môn khoa học có hệ thống khái niệm riêng. Trước C. Mác, ba trường phái lần lượt trả lời câu hỏi \"của cải từ đâu ra?\".\n\n| Trường phái | Của cải từ đâu ra? | Đóng góp | Hạn chế |\n| :--- | :--- | :--- | :--- |\n| **Trọng thương** (thế kỷ XV đến XVII) | Từ lưu thông, nhất là xuất siêu để thu vàng bạc | Lần đầu tìm hiểu nền kinh tế thị trường tư bản chủ nghĩa | Chỉ thấy bề ngoài của mua bán |\n| **Trọng nông** (thế kỷ XVIII, ở Pháp) | Từ sản xuất nông nghiệp | Chuyển sự chú ý từ lưu thông sang sản xuất | Coi chỉ nông nghiệp mới tạo ra của cải |\n| **Cổ điển Anh** (cuối thế kỷ XVII đến giữa thế kỷ XIX) | Từ lao động trong mọi ngành sản xuất | Xây dựng lý luận giá trị - lao động (W. Petty, A. Smith, D. Ricardo) | Coi chủ nghĩa tư bản là tự nhiên và vĩnh viễn; chưa giải thích được lợi nhuận từ đâu ra |\n\nMỗi trường phái thắng ở chỗ sâu hơn trường phái trước: từ mua bán, xuống sản xuất, rồi xuống lao động.\n\n> [!EXAMPLE] Ví dụ 1: Ba trường phái cùng nhìn một nước\n> **Tình huống:** một nước xuất khẩu nhiều gạo và thu về nhiều vàng, nhưng năng suất lao động nhiều năm không tăng.\n> **Trọng thương:** nước này đang giàu lên, vì vàng chảy vào.\n> **Trọng nông:** nước này giàu nhờ ruộng lúa, không phải nhờ vàng.\n> **Cổ điển Anh:** phải nhìn năng suất lao động. Năng suất đứng yên thì của cải mỗi người khó tăng lâu dài.\n> **Bài học:** cùng một sự việc, câu hỏi đặt sâu hơn cho câu trả lời đúng hơn.\n\n## 2. C. Mác và Ph. Ăngghen thay đổi điều gì?\n\nC. Mác (1818 đến 1883) kế thừa phần khoa học của kinh tế chính trị cổ điển Anh, nhất là lý luận giá trị - lao động. Rồi ông đi xa hơn ở ba điểm:\n\n1. **Tìm ra tính hai mặt của lao động sản xuất hàng hóa.** Nhờ đó ông giải thích được vì sao một vật vừa có ích vừa có giá trị (Bài 2).\n2. **Xây dựng học thuyết giá trị thặng dư.** Học thuyết này trả lời câu hỏi mà phái cổ điển bỏ ngỏ: lợi nhuận từ đâu ra nếu mọi thứ đều mua bán đúng giá (Bài 3).\n3. **Coi chủ nghĩa tư bản là một giai đoạn lịch sử**, có ra đời, phát triển và sẽ được thay thế, chứ không phải trật tự tự nhiên.\n\nBộ **Tư bản** là công trình lớn nhất của ông. Tập I in năm 1867. Tập II và tập III do Ph. Ăngghen (1820 đến 1895) biên tập và xuất bản sau khi C. Mác qua đời.\n\n## 3. V. I. Lênin và sự phát triển tiếp theo\n\nV. I. Lênin (1870 đến 1924) phân tích giai đoạn mới của chủ nghĩa tư bản: từ cạnh tranh tự do chuyển sang **độc quyền** (Bài 4). Ông cũng bàn về kinh tế trong thời kỳ quá độ, với chính sách kinh tế mới năm 1921 cho phép trao đổi hàng hóa. Sau đó, các Đảng Cộng sản tiếp tục bổ sung lý luận bằng thực tiễn của mình. Ở Việt Nam, kết quả nổi bật là lý luận về **kinh tế thị trường định hướng xã hội chủ nghĩa** (Bài 5).\n\n> [!TIP] Góc nhìn Việt Nam\n> Câu hỏi \"giàu lên nhờ đâu\" vẫn còn mới. Chín tháng đầu năm 2026, Việt Nam nhập siêu 19,42 tỷ USD, trong khi GDP vẫn tăng 9,01%. Nếu nghĩ như phái trọng thương, bạn sẽ cho rằng nhập siêu là nghèo đi. Nhưng cần hỏi thêm: nhập máy móc và nguyên liệu về để sản xuất, hay nhập hàng về để tiêu dùng?\n> Nguồn: [Cục Thống kê, báo cáo 9 tháng năm 2026](https://www.nso.gov.vn/bai-top/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/)\n\nVậy câu trả lời cho đầu bài là gì? Theo dòng phát triển của môn học, lao động và năng suất lao động là gốc. Vàng và ruộng đất quan trọng, nhưng tự chúng không làm nên giá trị.\n\n> Nguồn: [C. Marx, Capital, Volume I (1867), Marxists Internet Archive](https://www.marxists.org/archive/marx/works/1867-c1/index.htm)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i01_subject",
      "moduleId": "pec_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Môn này nghiên cứu tiền bạc hay con người?",
      "summary": "Đối tượng nghiên cứu, mục đích và phương pháp trừu tượng hóa khoa học.",
      "externalUrl": "https://www.youtube.com/watch?v=R8xZsg9SPpQ",
      "contentText": "> Câu hỏi của bài: **khi bạn trả 45.000 đồng cho một ly trà sữa, bạn đang có quan hệ với ly trà sữa hay với những con người phía sau nó?**\n\nHọc xong bài này, bạn nêu được đối tượng, mục đích và phương pháp nghiên cứu của kinh tế chính trị Mác - Lênin, phân biệt quy luật kinh tế với chính sách kinh tế *(CLO1, CLO2)*.\n\n## 1. Đối tượng: quan hệ giữa người với người\n\nĐối tượng nghiên cứu của kinh tế chính trị Mác - Lênin là **các quan hệ xã hội của sản xuất và trao đổi**. Các quan hệ này được đặt trong mối liên hệ biện chứng với trình độ của lực lượng sản xuất và kiến trúc thượng tầng của phương thức sản xuất nhất định.\n\nNói đơn giản, môn này không dạy cách pha trà sữa, cũng không dạy cách làm giàu. Nó hỏi: ai sở hữu quán, ai làm, ai quyết định, và số tiền thu được chia thế nào? Bốn khâu phải xét cùng nhau là **sản xuất, phân phối, trao đổi, tiêu dùng**.\n\n## 2. Mục đích: tìm ra quy luật\n\nTrong lời tựa bộ Tư bản, C. Mác viết rằng mục đích cuối cùng của tác phẩm là tìm ra quy luật vận động kinh tế của xã hội hiện đại. **Quy luật kinh tế** là những mối liên hệ bản chất, khách quan, lặp đi lặp lại trong các hiện tượng và quá trình kinh tế.\n\n| Tiêu chí | Quy luật kinh tế | Chính sách kinh tế |\n| :--- | :--- | :--- |\n| Nguồn gốc | Khách quan, hình thành từ hoạt động của con người nhưng không theo ý muốn của riêng ai | Do con người đặt ra |\n| Có thay đổi được không? | Không thể xóa bỏ, chỉ có thể nhận thức và vận dụng | Có thể sửa, bổ sung, bãi bỏ |\n| Ví dụ | Quy luật giá trị, quy luật cung cầu | Lương tối thiểu, thuế, lãi suất điều hành |\n\n> [!EXAMPLE] Ví dụ 1: Quy luật hay chính sách?\n> **Được mùa vải, giá vải giảm:** quy luật cung cầu.\n> **Lương tối thiểu vùng I tăng lên 5.700.000 đồng từ 1/1/2027:** chính sách.\n> **Hỏi tiếp:** chính sách có hiệu quả hơn khi nào? Khi nó tính đúng các quy luật. Lương tối thiểu quá thấp thì người lao động không đủ sống, quá cao so với năng suất thì doanh nghiệp khó thuê thêm người.\n\n## 3. Phương pháp: dùng sức mạnh của trừu tượng hóa\n\nNhà sinh học có kính hiển vi, nhà hóa học có thuốc thử. Nhà kinh tế chính trị thì không. C. Mác nói rằng sức mạnh của **trừu tượng hóa khoa học** phải thay cho cả hai.\n\n- **Trừu tượng hóa khoa học** là gạt đi những yếu tố ngẫu nhiên, tạm thời để giữ lại cái ổn định, điển hình, bản chất. Gạt bỏ tùy tiện yếu tố bản chất thì kết luận sẽ sai.\n- **Lôgic kết hợp với lịch sử:** đi từ đơn giản đến phức tạp, đồng thời kiểm tra xem lý luận có khớp với tiến trình lịch sử không.\n- **Các phương pháp khác:** phân tích, tổng hợp, thống kê, so sánh, khảo sát thực tế.\n\n> [!EXAMPLE] Ví dụ 2: Trừu tượng hóa một ly trà sữa\n> **Bước 1, gạt đi:** vị, màu ly, tên quán, hôm nay mưa hay nắng.\n> **Bước 2, giữ lại:** nó được làm ra để bán, và có lao động của nhiều người kết tinh trong đó.\n> **Bước 3, rút ra:** ly trà sữa là một **hàng hóa**. Từ khái niệm đơn giản này, Bài 2 sẽ đi tới tiền, giá cả và thị trường.\n\n> Nguồn: [C. Marx, Capital I, Preface to the First German Edition (1867)](https://www.marxists.org/archive/marx/works/1867-c1/p1.htm). Mức lương: Nghị định 399/2026/NĐ-CP, [VietnamPlus, 3/11/2026](https://www.vietnamplus.vn/tang-luong-toi-thieu-tu-112027-doi-voi-nguoi-lao-dong-lam-viec-theo-hop-dong-post1145923.vnp)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i01_functions",
      "moduleId": "pec_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Học kinh tế chính trị để làm gì?",
      "summary": "Bốn chức năng và cách dùng chúng để đọc một bản tin kinh tế.",
      "externalUrl": "https://www.youtube.com/watch?v=pgBw5-5WkFE",
      "contentText": "> Câu hỏi của bài: **bạn không định làm nhà lý luận. Vậy môn này giúp gì cho một kỹ sư, một nhân viên marketing hay một chủ quán ăn?**\n\nHọc xong bài này, bạn trình bày được bốn chức năng của kinh tế chính trị Mác - Lênin và dùng chúng để đặt câu hỏi cho một sự việc kinh tế *(CLO1, CLO2, CLO5)*.\n\n## 1. Bốn chức năng\n\n| Chức năng | Nội dung | Câu hỏi bạn có thể tự đặt |\n| :--- | :--- | :--- |\n| **Nhận thức** | Cung cấp tri thức về quan hệ giữa người với người trong sản xuất và trao đổi, về quy luật kinh tế | Đằng sau con số này là quan hệ nào? |\n| **Thực tiễn** | Giúp nhà nước, doanh nghiệp và cá nhân vận dụng quy luật để giải quyết công việc | Nên làm gì khác đi? |\n| **Tư tưởng** | Góp phần xây dựng thế giới quan, niềm tin và thái độ với lao động | Điều này công bằng với ai? |\n| **Phương pháp luận** | Làm nền cho các môn kinh tế ngành như tài chính, marketing, quản trị | Khái niệm này bắt nguồn từ đâu? |\n\n> [!EXAMPLE] Ví dụ 1: Đọc một bản tin bằng bốn chức năng\n> **Bản tin:** chín tháng đầu năm 2026, khu vực có vốn đầu tư nước ngoài chiếm 80,7% kim ngạch xuất khẩu hàng hóa của Việt Nam.\n> **Nhận thức:** ai sở hữu nhà máy, ai làm ra hàng, phần giá trị nào ở lại Việt Nam?\n> **Thực tiễn:** doanh nghiệp trong nước làm gì để thành nhà cung cấp cho các nhà máy đó?\n> **Tư tưởng:** ta đánh giá cao thu hút đầu tư, đồng thời muốn người lao động được hưởng phần xứng đáng.\n> **Phương pháp luận:** khái niệm \"giá trị gia tăng\" ở môn Kế toán hay Thương mại quốc tế gắn với giá trị mới mà lao động tạo ra.\n\n## 2. Ba người, ba cách dùng\n\n- **Kỹ sư** thiết kế dây chuyền cần hiểu rằng máy móc chuyển giá trị vào sản phẩm, còn lao động tạo ra giá trị mới (Bài 3). Khi tự động hóa, ai được hưởng phần năng suất tăng thêm là một câu hỏi xã hội, không chỉ là câu hỏi kỹ thuật.\n- **Nhân viên marketing** cần hiểu giá trị sử dụng khác giá trị ra sao, và vì sao giá có thể lên xuống quanh giá trị (Bài 2).\n- **Chủ quán ăn** cần hiểu cạnh tranh, sức mạnh của các ứng dụng giao đồ ăn lớn (Bài 4) và lợi ích hài hòa với nhân viên (Bài 5).\n\n> [!EXAMPLE] Ví dụ 2: Một câu hỏi, hai môn học\n> **Câu hỏi:** vì sao giá thuê mặt bằng ở trung tâm cao?\n> **Kinh tế học vi mô:** cầu lớn, cung cố định, nên giá cân bằng cao.\n> **Kinh tế chính trị:** ai sở hữu đất, phần tiền thuê ấy lấy từ giá trị do ai tạo ra, và nhà nước nên điều tiết thế nào? Bài 3.5 sẽ gọi tên nó là địa tô.\n> **Nhận xét:** hai môn không loại trừ nhau. Một bên giỏi mô tả giá hình thành thế nào, bên kia hỏi sâu về quan hệ và lợi ích.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nói đối tượng của môn học là của cải hay tiền:** đối tượng là quan hệ xã hội của sản xuất và trao đổi, đặt trong mối liên hệ với lực lượng sản xuất và kiến trúc thượng tầng.\n> **Lẫn quy luật với chính sách:** quy luật là khách quan; chính sách do con người đặt ra và sửa được.\n> **Cho rằng trọng nông coi lưu thông là nguồn của cải:** đó là trọng thương. Trọng nông nhấn mạnh nông nghiệp.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Nối trường phái với câu trả lời \"của cải từ đâu ra\": trọng thương, trọng nông, cổ điển Anh.\n2. Phân loại quy luật hay chính sách: (a) giảm thuế giá trị gia tăng; (b) giá tăng khi hàng khan hiếm; (c) quy định trần lãi suất.\n3. Chọn một bản tin kinh tế tuần này và viết bốn câu hỏi, mỗi chức năng một câu.\n\n*Đáp án: (1) Lưu thông; nông nghiệp; lao động trong mọi ngành sản xuất. (2) a: chính sách; b: quy luật; c: chính sách. (3) Bài mở.*\n\n---\n\n> Nguồn: [Cục Thống kê, báo cáo 9 tháng năm 2026](https://www.nso.gov.vn/bai-top/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/)\n\n### Nguồn học liệu mở đọc thêm\n- [Capital, Volume I, Marxists Internet Archive](https://www.marxists.org/archive/marx/works/1867-c1/index.htm).",
      "config": {},
      "estimatedMinutes": 22,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i01_fc",
      "moduleId": "pec_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 1: Đối tượng, phương pháp, chức năng (7 thẻ)",
      "summary": "Lịch sử, đối tượng, phương pháp và chức năng của kinh tế chính trị.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "pec_fc01_1",
            "front": "Trọng thương coi của cải đến từ đâu?",
            "back": "Lưu thông, nhất là xuất siêu thu vàng bạc"
          },
          {
            "id": "pec_fc01_2",
            "front": "Trọng nông coi của cải đến từ đâu?",
            "back": "Sản xuất nông nghiệp"
          },
          {
            "id": "pec_fc01_3",
            "front": "Đóng góp lớn nhất của phái cổ điển Anh",
            "back": "Lý luận giá trị - lao động"
          },
          {
            "id": "pec_fc01_4",
            "front": "Đối tượng nghiên cứu của kinh tế chính trị Mác - Lênin",
            "back": "Quan hệ xã hội của sản xuất và trao đổi, gắn với lực lượng sản xuất và kiến trúc thượng tầng"
          },
          {
            "id": "pec_fc01_5",
            "front": "Quy luật kinh tế là gì?",
            "back": "Mối liên hệ bản chất, khách quan, lặp lại của các hiện tượng kinh tế"
          },
          {
            "id": "pec_fc01_6",
            "front": "Phương pháp quan trọng nhất",
            "back": "Trừu tượng hóa khoa học"
          },
          {
            "id": "pec_fc01_7",
            "front": "Bốn chức năng",
            "back": "Nhận thức, thực tiễn, tư tưởng, phương pháp luận"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i01_quiz",
      "moduleId": "pec_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 1: Đối tượng, phương pháp, chức năng (8 câu • 10 phút)",
      "summary": "Kiểm tra lịch sử, đối tượng, phương pháp và chức năng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "pec_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Trường phái nào coi lưu thông, nhất là ngoại thương, là nguồn gốc của cải?",
            "options": [
              {
                "id": "a",
                "text": "Trọng nông"
              },
              {
                "id": "b",
                "text": "Cổ điển Anh"
              },
              {
                "id": "c",
                "text": "Trọng thương"
              },
              {
                "id": "d",
                "text": "Kinh tế chính trị Mác - Lênin"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trọng thương nhấn mạnh xuất siêu để thu vàng bạc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "pec_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Đối tượng nghiên cứu của kinh tế chính trị Mác - Lênin là gì?",
            "options": [
              {
                "id": "a",
                "text": "Quan hệ xã hội của sản xuất và trao đổi"
              },
              {
                "id": "b",
                "text": "Kỹ thuật sản xuất của từng ngành"
              },
              {
                "id": "c",
                "text": "Cách quản lý tiền của một gia đình"
              },
              {
                "id": "d",
                "text": "Tâm lý của người tiêu dùng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các quan hệ này được đặt trong mối liên hệ với lực lượng sản xuất và kiến trúc thượng tầng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "pec_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Phương pháp nào giữ vai trò quan trọng nhất trong kinh tế chính trị, thay cho kính hiển vi và thuốc thử?",
            "options": [
              {
                "id": "a",
                "text": "Thí nghiệm trong phòng"
              },
              {
                "id": "b",
                "text": "Trừu tượng hóa khoa học"
              },
              {
                "id": "c",
                "text": "Bỏ phiếu"
              },
              {
                "id": "d",
                "text": "Dự đoán theo cảm tính"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "C. Mác nêu ý này trong lời tựa bộ Tư bản.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "pec_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nói phái cổ điển Anh tiến bộ hơn phái trọng nông?",
            "options": [
              {
                "id": "a",
                "text": "Vì họ quay lại coi vàng là của cải duy nhất"
              },
              {
                "id": "b",
                "text": "Vì họ bác bỏ vai trò của lao động"
              },
              {
                "id": "c",
                "text": "Vì họ chỉ nghiên cứu nông nghiệp"
              },
              {
                "id": "d",
                "text": "Vì họ thấy lao động trong mọi ngành sản xuất đều tạo ra giá trị"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trọng nông chỉ công nhận nông nghiệp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "pec_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Việc nào sau đây là chính sách kinh tế, không phải quy luật kinh tế?",
            "options": [
              {
                "id": "a",
                "text": "Giá giảm khi cung vượt cầu"
              },
              {
                "id": "b",
                "text": "Giá cả lên xuống quanh giá trị"
              },
              {
                "id": "c",
                "text": "Năng suất tăng làm giá trị một sản phẩm giảm"
              },
              {
                "id": "d",
                "text": "Chính phủ quy định mức lương tối thiểu theo vùng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chính sách do con người ban hành và có thể sửa đổi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "pec_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Môn học này làm nền cho các môn như tài chính, marketing. Đó là chức năng nào?",
            "options": [
              {
                "id": "a",
                "text": "Tư tưởng"
              },
              {
                "id": "b",
                "text": "Thực tiễn"
              },
              {
                "id": "c",
                "text": "Phương pháp luận"
              },
              {
                "id": "d",
                "text": "Giải trí"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Các khái niệm như giá trị, vốn, lợi nhuận được các môn khác dùng tiếp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "pec_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Khi nghiên cứu vì sao giá nhà tăng, nhóm bạn quyết định bỏ qua màu sơn và tên dự án, giữ lại đất đai, thu nhập và lãi suất. Nhóm đang làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Trừu tượng hóa khoa học: bỏ cái ngẫu nhiên, giữ cái bản chất"
              },
              {
                "id": "b",
                "text": "Bịa số liệu"
              },
              {
                "id": "c",
                "text": "Thay đổi quy luật kinh tế"
              },
              {
                "id": "d",
                "text": "Bỏ qua yếu tố bản chất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nếu bỏ luôn thu nhập và lãi suất thì kết luận sẽ sai.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "pec_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn đọc tin một nhà máy tăng sản lượng gấp đôi nhờ rô bốt. Câu hỏi nào thể hiện rõ nhất chức năng tư tưởng của môn học?",
            "options": [
              {
                "id": "a",
                "text": "Rô bốt chạy bằng pin gì?"
              },
              {
                "id": "b",
                "text": "Người lao động có được hưởng phần nào từ năng suất tăng thêm không?"
              },
              {
                "id": "c",
                "text": "Nhà máy sơn màu gì?"
              },
              {
                "id": "d",
                "text": "Rô bốt nặng bao nhiêu?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chức năng này gắn với cách nhìn về công bằng và thái độ với lao động.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 1"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i02_commodity",
      "moduleId": "pec_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Vì sao rau nhà trồng để ăn không phải là hàng hóa?",
      "summary": "Điều kiện ra đời của sản xuất hàng hóa và hai thuộc tính của hàng hóa.",
      "externalUrl": "https://www.youtube.com/watch?v=G2z9McgxbCM",
      "contentText": "> Câu hỏi của bài: **mẹ bạn trồng một luống rau sạch. Bữa nào cả nhà ăn, bữa nào mang ra chợ bán. Khi nào luống rau ấy là hàng hóa?**\n\nHọc xong bài này, bạn nêu được hai điều kiện ra đời của sản xuất hàng hóa, phân biệt giá trị sử dụng, giá trị và giá trị trao đổi *(CLO1)*.\n\n## 1. Hai điều kiện của sản xuất hàng hóa\n\n**Sản xuất hàng hóa** là kiểu tổ chức kinh tế trong đó người ta làm ra sản phẩm để trao đổi, mua bán, chứ không phải để tự dùng. Nó chỉ xuất hiện khi có đủ hai điều kiện:\n\n- **Phân công lao động xã hội:** mỗi người chuyên làm một vài thứ, nhưng cần nhiều thứ. Vì vậy họ **cần nhau**.\n- **Sự tách biệt tương đối về mặt kinh tế giữa các chủ thể sản xuất:** sản phẩm của ai thuộc về người đó. Muốn dùng đồ của nhau thì phải **trao đổi**.\n\nThiếu một trong hai thì không có sản xuất hàng hóa. Trong một gia đình có phân công, nhưng không ai bán cơm cho ai, vì tài sản là chung.\n\n## 2. Hàng hóa và hai thuộc tính\n\n**Hàng hóa** là sản phẩm của lao động, có thể thỏa mãn một nhu cầu nào đó của con người thông qua trao đổi, mua bán. Hàng hóa có thể là vật thể, như chiếc áo, hoặc phi vật thể, như một buổi cắt tóc hay một phần mềm. Nó có hai thuộc tính:\n\n| Tiêu chí | Giá trị sử dụng | Giá trị |\n| :--- | :--- | :--- |\n| Là gì? | Công dụng thỏa mãn nhu cầu | Lao động xã hội của người sản xuất hàng hóa kết tinh trong hàng hóa |\n| Do đâu mà có? | Thuộc tính tự nhiên của vật và kỹ năng làm ra nó | Quan hệ giữa những người sản xuất, trao đổi |\n| Ai quan tâm trước? | Người mua | Người bán |\n| Tính chất | Phạm trù vĩnh viễn | Phạm trù lịch sử, chỉ có trong kinh tế hàng hóa |\n\n**Giá trị trao đổi** là tỷ lệ trao đổi giữa hai hàng hóa, ví dụ 1 áo đổi 10 kg gạo. Áo và gạo khác hẳn nhau về công dụng, vậy vì sao so được? Vì cả hai đều là kết quả của lao động. Giá trị là nội dung, giá trị trao đổi là hình thức biểu hiện ra ngoài. Khi có tiền, giá trị biểu hiện bằng **giá cả**.\n\n> [!EXAMPLE] Ví dụ 1: Trả lời câu hỏi đầu bài\n> **Rau để nhà ăn:** có công dụng, có lao động, nhưng không qua trao đổi. Đó là sản phẩm, không phải hàng hóa.\n> **Rau mang ra chợ:** làm ra để bán, nên là hàng hóa.\n> **Không khí:** có công dụng nhưng không phải sản phẩm của lao động, nên không có giá trị.\n> **Rau hỏng không ai mua:** mất giá trị sử dụng thì giá trị cũng không được thực hiện.\n\n## 3. Một mâu thuẫn nhỏ, một rủi ro lớn\n\nNgười bán có giá trị sử dụng trong tay nhưng cần giá trị (tiền). Người mua có tiền nhưng cần giá trị sử dụng. Hai bên phải gặp nhau trên thị trường. Nếu hàng không bán được, lao động đã bỏ ra không được xã hội thừa nhận. Đó là lý do người làm marketing phải bắt đầu từ nhu cầu, không phải từ sản phẩm.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i02_value",
      "moduleId": "pec_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Làm chậm hơn thì bán đắt hơn được không?",
      "summary": "Tính hai mặt của lao động, lượng giá trị và ảnh hưởng của năng suất.",
      "externalUrl": "https://www.youtube.com/watch?v=JOVVjSLphCQ",
      "contentText": "> Câu hỏi của bài: **hai người thợ cùng may một kiểu áo. An may mất 4 giờ, Bình may mất 2 giờ. Áo của An có đáng giá gấp đôi áo của Bình không?**\n\nHọc xong bài này, bạn phân biệt lao động cụ thể và lao động trừu tượng, tính được lượng giá trị khi năng suất hoặc cường độ lao động thay đổi *(CLO1)*.\n\n## 1. Một lao động, hai mặt\n\n- **Lao động cụ thể** là lao động có ích dưới một hình thức nhất định: may khác xây, xây khác lập trình. Nó tạo ra **giá trị sử dụng**.\n- **Lao động trừu tượng** là lao động khi gạt đi hình thức cụ thể, chỉ còn là sự hao phí sức lực thần kinh, cơ bắp của con người. Nó tạo ra **giá trị**.\n\nĐây không phải hai loại lao động khác nhau, mà là hai mặt của cùng một lao động. C. Mác là người đầu tiên phát hiện ra điều này.\n\n## 2. Đo giá trị bằng gì?\n\nĐo bằng thời gian, nhưng không phải thời gian của từng người. Thước đo là **thời gian lao động xã hội cần thiết**: thời gian để làm ra một đơn vị hàng hóa trong điều kiện sản xuất bình thường của xã hội, với trình độ thành thạo trung bình và cường độ lao động trung bình.\n\n> [!EXAMPLE] Ví dụ 1: Áo của An và áo của Bình\n> **Giả sử:** thời gian xã hội cần thiết cho kiểu áo này là 3 giờ, và 1 giờ lao động xã hội biểu hiện bằng 50.000 đồng.\n> **Trên thị trường:** cả hai chiếc áo đều chỉ được tính 3 giờ, tức 150.000 đồng giá trị mới.\n> **An:** bỏ ra 4 giờ, được thừa nhận 3 giờ, thiệt 1 giờ.\n> **Bình:** bỏ ra 2 giờ, được thừa nhận 3 giờ, lợi 1 giờ.\n> **Kết luận:** làm chậm không làm hàng đắt lên. Đây là lý do người sản xuất phải luôn cải tiến.\n\n## 3. Ba yếu tố ảnh hưởng đến lượng giá trị\n\n| Yếu tố | Số sản phẩm | Giá trị một sản phẩm | Tổng giá trị |\n| :--- | :---: | :---: | :---: |\n| **Năng suất** tăng 2 lần | Tăng 2 lần | Giảm 2 lần | Không đổi |\n| **Cường độ** tăng 2 lần | Tăng 2 lần | Không đổi | Tăng 2 lần |\n| **Thời gian** kéo dài 2 lần | Tăng 2 lần | Không đổi | Tăng 2 lần |\n\n**Tính chất phức tạp của lao động** cũng quan trọng. Lao động phức tạp, như viết phần mềm hay phẫu thuật, cần đào tạo lâu, nên trong cùng một thời gian nó tạo ra nhiều giá trị hơn lao động giản đơn.\n\n> [!EXAMPLE] Ví dụ 2: Phân biệt năng suất và cường độ\n> **Ban đầu:** 8 giờ làm 16 sản phẩm, tổng giá trị mới 640.000 đồng, mỗi sản phẩm 40.000 đồng.\n> **Mua máy tốt hơn (năng suất tăng 2 lần):** 32 sản phẩm, tổng vẫn 640.000 đồng, mỗi sản phẩm còn 20.000 đồng.\n> **Làm vội hơn, ít nghỉ hơn (cường độ tăng 1,5 lần):** 24 sản phẩm, tổng 960.000 đồng, mỗi sản phẩm vẫn 40.000 đồng.\n> **Nhận xét:** năng suất cao làm hàng rẻ hơn mà không làm người lao động mệt hơn. Tăng cường độ giống như kéo dài ngày làm việc.\n\nCơ cấu giá trị của một hàng hóa gồm giá trị cũ của nguyên liệu, máy móc (ký hiệu $c$) và giá trị mới do lao động tạo ra (gồm $v$ và $m$, sẽ học ở Bài 3):\n\n$$G = c + v + m$$\n\n> Nguồn: [C. Marx, Capital I, Chapter 1](https://www.marxists.org/archive/marx/works/1867-c1/ch01.htm)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i02_money",
      "moduleId": "pec_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Tờ 500.000 đồng có giá trị vì đâu?",
      "summary": "Nguồn gốc, bản chất, năm chức năng của tiền và một số hàng hóa đặc biệt.",
      "externalUrl": "https://www.youtube.com/watch?v=6NpwcMXEPMo",
      "contentText": "> Câu hỏi của bài: **in một tờ 500.000 đồng tốn rất ít tiền. Vậy vì sao nó mua được cả bao gạo?**\n\nHọc xong bài này, bạn giải thích được nguồn gốc, bản chất của tiền và nhận ra năm chức năng của tiền trong đời sống *(CLO1, CLO2)*.\n\n## 1. Tiền ra đời thế nào?\n\nGiá trị của hàng hóa không nhìn thấy, không sờ thấy được. Nó chỉ lộ ra khi đem trao đổi. Cách biểu hiện ấy đi qua bốn hình thái:\n\n1. **Giản đơn, ngẫu nhiên:** 1 con gà đổi 10 kg thóc.\n2. **Mở rộng:** 1 con gà đổi được thóc, hoặc vải, hoặc rìu. Nhưng phải tìm đúng người cần gà.\n3. **Chung:** mọi hàng hóa đều đổi lấy một thứ được nhiều người chấp nhận, như gia súc, vải, vỏ ốc.\n4. **Tiền:** vai trò ấy cố định ở vàng, bạc, vì chúng bền, dễ chia, gọn nhẹ mà chứa nhiều lao động.\n\n**Bản chất:** tiền là một loại hàng hóa đặc biệt, tách ra làm **vật ngang giá chung** cho mọi hàng hóa. Nó biểu hiện lao động xã hội và quan hệ giữa những người sản xuất, trao đổi.\n\nTờ giấy bạc tự nó gần như không có giá trị. Nó là **dấu hiệu của giá trị**, do nhà nước phát hành và buộc xã hội công nhận. Sức mua của nó phụ thuộc vào việc lượng tiền có khớp với lượng hàng hay không. Đó là câu trả lời cho đầu bài.\n\n## 2. Năm chức năng của tiền\n\n| Chức năng | Ví dụ trong một ngày của bạn |\n| :--- | :--- |\n| **Thước đo giá trị** | Bảng giá ở căng tin: cơm 35.000 đồng |\n| **Phương tiện lưu thông** | Bạn trả tiền và nhận suất cơm ngay |\n| **Phương tiện cất trữ** | Mẹ bạn cất một chỉ vàng |\n| **Phương tiện thanh toán** | Đóng học phí, trả nợ, mua trước trả sau |\n| **Tiền tệ thế giới** | Doanh nghiệp trả tiền nhập máy bằng ngoại tệ |\n\nMuốn làm thước đo thì chỉ cần tiền trong ý niệm: bảng giá không cần có vàng bên cạnh. Muốn mua thì phải có tiền thật.\n\n> [!EXAMPLE] Ví dụ 1: Nhận diện chức năng\n> **Quét mã trả ly cà phê:** phương tiện lưu thông. Tiền điện tử trong tài khoản vẫn là tiền, chỉ khác hình thức.\n> **Cuối tháng trả thẻ tín dụng:** phương tiện thanh toán, vì hàng đã nhận trước.\n> **Dán giá một căn hộ:** thước đo giá trị.\n\n## 3. Những thứ có giá mà không hẳn là hàng hóa thường\n\n- **Dịch vụ** là hàng hóa vô hình: lao động và tiêu dùng thường diễn ra cùng lúc, không cất vào kho được.\n- **Đất đai chưa cải tạo** có giá cả nhưng không do lao động làm ra. Giá của nó gắn với địa tô (Bài 3.5).\n- **Cổ phiếu, trái phiếu** mang lại thu nhập cho người giữ, và giá của chúng dựa trên thu nhập kỳ vọng. C. Mác gọi đó là tư bản giả. Giá chứng khoán tăng không có nghĩa là của cải thật đã tăng tương ứng.\n\n> [!TIP] Góc nhìn Việt Nam\n> Tiền và hàng phải khớp nhau. Chín tháng đầu năm 2026, giá tiêu dùng ở Việt Nam tăng bình quân 4,52% so với cùng kỳ. Nghĩa là một giỏ hàng giá 1.000.000 đồng năm trước nay cần khoảng 1.045.200 đồng. Khi so tiền lương hai năm, hãy trừ phần tăng giá trước khi nói mình khá hơn bao nhiêu.\n> Nguồn: [VOH, 4/10/2026](https://voh.com.vn/kinh-te/gdp-9-thang-nam-2026-tang-901-dong-luc-tang-truong-tap-trung-o-cong-nghiep-xay-dung-va-dich-vu-671464.html)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i02_laws",
      "moduleId": "pec_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Ai quyết định giá: người bán, người mua hay một \"bàn tay\" nào đó?",
      "summary": "Thị trường, cơ chế thị trường, nền kinh tế thị trường và bốn quy luật chủ yếu.",
      "externalUrl": "https://www.youtube.com/watch?v=MAC2pTq4PGQ",
      "contentText": "> Câu hỏi của bài: **sầu riêng đầu mùa 150.000 đồng một ký, giữa mùa còn 60.000 đồng. Lao động trồng một ký sầu riêng gần như không đổi. Vậy cái gì làm giá đổi?**\n\nHọc xong bài này, bạn nêu được vai trò của thị trường, ưu thế và khuyết tật của kinh tế thị trường, giải thích giá cả bằng quy luật giá trị và ba quy luật khác *(CLO1, CLO2)*.\n\n## 1. Thị trường làm được ba việc\n\n**Thị trường** là tổng hòa các quan hệ trao đổi, mua bán, trong đó giá cả và số lượng hàng hóa được xác định. Nó thực hiện giá trị của hàng hóa, kích thích sáng tạo và phân bổ nguồn lực, và gắn kết nền kinh tế trong nước với thế giới.\n\n**Cơ chế thị trường** là hệ thống quan hệ tự điều chỉnh theo yêu cầu của các quy luật kinh tế. Tín hiệu của nó là giá cả. **Nền kinh tế thị trường** là nền kinh tế hàng hóa phát triển cao, vận hành theo cơ chế đó.\n\n| Ưu thế | Khuyết tật |\n| :--- | :--- |\n| Tạo động lực sáng tạo mạnh | Tiềm ẩn khủng hoảng |\n| Phát huy tiềm năng của mọi chủ thể, vùng miền | Dễ làm cạn kiệt tài nguyên, suy thoái môi trường |\n| Nhiều cách thỏa mãn nhu cầu | Phân hóa giàu nghèo sâu sắc |\n\nKhuyết tật này thị trường khó tự sửa. Vì vậy cần có vai trò của nhà nước, sẽ học ở Bài 2.5 và Bài 5.\n\n## 2. Quy luật giá trị: trục của giá cả\n\n**Yêu cầu:** sản xuất và trao đổi phải dựa trên hao phí lao động xã hội cần thiết. Khi sản xuất, hao phí cá biệt phải thấp hơn hoặc bằng hao phí xã hội. Khi trao đổi, phải theo nguyên tắc ngang giá. Giá cả lên xuống quanh giá trị do cung cầu, nhưng giá trị vẫn là trục.\n\n**Ba tác động:** điều tiết sản xuất và lưu thông; kích thích cải tiến kỹ thuật, tăng năng suất; phân hóa người sản xuất thành người giàu, người nghèo.\n\n> [!EXAMPLE] Ví dụ 1: Sầu riêng dưới góc nhìn quy luật giá trị\n> **Giả sử:** giá trị xã hội của một ký sầu riêng tương ứng 80.000 đồng.\n> **Đầu mùa:** cung ít hơn cầu, giá 150.000 đồng, cao hơn giá trị. Nhiều hộ muốn trồng thêm.\n> **Giữa mùa:** cung nhiều hơn cầu, giá 60.000 đồng, thấp hơn giá trị.\n> **Ai trụ được?** hộ có hao phí cá biệt 50.000 đồng vẫn có lời ở mức 60.000. Hộ tốn 75.000 đồng thì lỗ. Đây chính là tác động phân hóa.\n\n## 3. Ba quy luật đi cùng\n\n- **Cung - cầu:** cung lớn hơn cầu thì giá thấp hơn giá trị, và ngược lại. Giá cả lại tác động trở lại cung và cầu.\n- **Lưu thông tiền tệ:** lượng tiền cần thiết phải khớp với hàng hóa lưu thông. Phát hành thừa tiền giấy sẽ gây lạm phát.\n- **Cạnh tranh:** các chủ thể ganh đua kinh tế để có điều kiện sản xuất, tiêu thụ và lợi ích tốt nhất (Bài 4).\n\nCông thức đơn giản của lượng tiền cần thiết cho lưu thông, với $P$ là mức giá, $Q$ là khối lượng hàng hóa, $V$ là số vòng quay của tiền:\n\n$$M = \\frac{P \\times Q}{V}$$\n\n> [!EXAMPLE] Ví dụ 2: Tính lượng tiền cần thiết\n> **Giả sử:** tổng giá cả hàng hóa trong năm là 1.200 tỷ đồng, mỗi đồng tiền quay 6 vòng.\n> **Tính:** $M = 1200 : 6 = 200$ tỷ đồng.\n> **Nếu phát hành 400 tỷ:** hàng hóa và vòng quay không đổi thì mức giá có xu hướng tăng gấp đôi. Tiền nhiều hơn không làm xã hội giàu hơn.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i02_actors",
      "moduleId": "pec_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Ai đang chơi trên sân thị trường?",
      "summary": "Người sản xuất, người tiêu dùng, chủ thể trung gian và nhà nước.",
      "externalUrl": "https://www.youtube.com/watch?v=dflqgVV__OY",
      "contentText": "> Câu hỏi của bài: **bạn đặt một đôi giày trên sàn thương mại điện tử. Có bao nhiêu chủ thể tham gia trước khi đôi giày đến tay bạn?**\n\nHọc xong bài này, bạn xác định được vai trò, lợi ích và trách nhiệm của bốn nhóm chủ thể chính trên thị trường *(CLO2, CLO3, CLO5)*.\n\n## 1. Bốn nhóm chủ thể\n\n| Chủ thể | Vai trò | Trách nhiệm |\n| :--- | :--- | :--- |\n| **Người sản xuất** | Kết hợp các yếu tố để làm ra hàng hóa, dịch vụ và tạo thu nhập | Không làm hại sức khỏe và lợi ích của người khác |\n| **Người tiêu dùng** | Sức mua của họ quyết định sản xuất có tiếp tục hay không | Tiêu dùng có trách nhiệm với xã hội và môi trường |\n| **Chủ thể trung gian** | Nối sản xuất với tiêu dùng: thương nhân, môi giới, sàn số, ngân hàng | Thông tin trung thực; loại bỏ trung gian lừa đảo |\n| **Nhà nước** | Quản lý kinh tế, tạo lập thể chế, khắc phục khuyết tật của thị trường | Môi trường kinh doanh công bằng, minh bạch |\n\n> [!EXAMPLE] Ví dụ 1: Đôi giày đi qua những ai?\n> **Sản xuất:** xưởng giày, người trồng cao su, nhà cung cấp vải.\n> **Trung gian:** cửa hàng trên sàn, chính sàn thương mại điện tử, ví điện tử hoặc ngân hàng, công ty giao hàng, người làm quảng cáo.\n> **Nhà nước:** đặt luật thương mại điện tử, thu thuế, bảo vệ người tiêu dùng.\n> **Bạn:** người trả tiền cuối cùng và cũng là người viết đánh giá, tức là gửi tín hiệu cho người sản xuất.\n\n## 2. Trung gian: có ích hay ăn chặn?\n\nTrung gian làm phân công lao động sâu hơn và giúp hàng đến tay người mua nhanh hơn. Nhưng khi trung gian nắm quá nhiều quyền lực, họ có thể ép cả người bán lẫn người mua. Theo số liệu của Metric, chín tháng đầu năm 2026 bốn sàn lớn ở Việt Nam đạt doanh số gần 442.000 tỷ đồng, tăng 44,47% so với cùng kỳ.\n\n> [!EXAMPLE] Ví dụ 2: Phân tích phí sàn\n> **Giả sử:** áo bán 200.000 đồng, sàn thu tổng phí 15%, tức 30.000 đồng.\n> **Lợi ích của người bán:** tiếp cận nhiều khách, không phải thuê mặt bằng.\n> **Lợi ích của sàn:** thu phí trên mỗi giao dịch.\n> **Câu hỏi về quyền lực:** nếu sàn tăng phí lên 20% và người bán không còn nơi nào khác để bán, quan hệ ấy còn công bằng không? Bài 4 sẽ trở lại câu hỏi này.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lẫn năng suất với cường độ:** năng suất tăng làm giá trị một sản phẩm giảm; cường độ tăng thì giá trị một sản phẩm không đổi.\n> **Nói giá trị do cung cầu quyết định:** cung cầu làm giá cả lên xuống; giá trị do hao phí lao động xã hội cần thiết quyết định.\n> **Lẫn phương tiện lưu thông với phương tiện thanh toán:** nếu hàng và tiền không trao tay cùng lúc thì đó là thanh toán.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một xưởng làm 8 giờ được 100 cái bánh, tổng giá trị mới 1.000.000 đồng. Năng suất tăng 2 lần. Giá trị mới của một cái bánh là bao nhiêu?\n2. Vẫn xưởng ấy, nếu cường độ tăng 1,2 lần (năng suất như cũ) thì tổng giá trị mới là bao nhiêu?\n3. Tiền thực hiện chức năng nào: (a) trả góp điện thoại; (b) niêm yết giá xe; (c) trả tiền mặt mua bánh mì?\n4. Chọn một món hàng bạn mua tuần này và liệt kê các chủ thể đã tham gia.\n\n*Đáp án: (1) 5.000 đồng, vì 200 cái chia nhau 1.000.000 đồng. (2) 1.200.000 đồng. (3) a: thanh toán; b: thước đo giá trị; c: lưu thông. (4) Bài mở.*\n\n---\n\n**Một lưu ý khi học rộng hơn:** kinh tế học hiện đại thường giải thích giá bằng lợi ích cận biên và chi phí, không dùng khái niệm giá trị - lao động. Hai cách nhìn đặt câu hỏi khác nhau. Khi làm bài thi môn này, hãy dùng khái niệm của giáo trình.\n\n> Nguồn: [Người Quan Sát, dẫn số liệu Metric, 29/10/2026](https://nguoiquansat.vn/nguoi-viet-chi-gan-442-000-ty-mua-hang-tren-4-san-tmdt-tiktok-shop-ap-sat-shopee-voi-khoang-cach-gan-2-324946.html)\n\n### Nguồn học liệu mở đọc thêm\n- [Capital, Volume I, Chapter 1: Commodities](https://www.marxists.org/archive/marx/works/1867-c1/ch01.htm).",
      "config": {},
      "estimatedMinutes": 22,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i02_fc",
      "moduleId": "pec_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 2: Hàng hóa, tiền, thị trường (9 thẻ)",
      "summary": "Hàng hóa, giá trị, tiền, quy luật và chủ thể thị trường.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "pec_fc02_1",
            "front": "Hai điều kiện của sản xuất hàng hóa",
            "back": "Phân công lao động xã hội và sự tách biệt tương đối về kinh tế giữa các chủ thể sản xuất"
          },
          {
            "id": "pec_fc02_2",
            "front": "Hai thuộc tính của hàng hóa",
            "back": "Giá trị sử dụng và giá trị"
          },
          {
            "id": "pec_fc02_3",
            "front": "Lao động nào tạo ra giá trị?",
            "back": "Lao động trừu tượng"
          },
          {
            "id": "pec_fc02_4",
            "front": "Thước đo lượng giá trị",
            "back": "Thời gian lao động xã hội cần thiết"
          },
          {
            "id": "pec_fc02_5",
            "front": "Năng suất tăng thì giá trị một sản phẩm",
            "back": "Giảm, còn tổng giá trị không đổi"
          },
          {
            "id": "pec_fc02_6",
            "front": "Bản chất của tiền",
            "back": "Hàng hóa đặc biệt, làm vật ngang giá chung"
          },
          {
            "id": "pec_fc02_7",
            "front": "Năm chức năng của tiền",
            "back": "Thước đo giá trị, lưu thông, cất trữ, thanh toán, tiền tệ thế giới"
          },
          {
            "id": "pec_fc02_8",
            "front": "Ba tác động của quy luật giá trị",
            "back": "Điều tiết; kích thích kỹ thuật, năng suất; phân hóa giàu nghèo"
          },
          {
            "id": "pec_fc02_9",
            "front": "Bốn nhóm chủ thể của thị trường",
            "back": "Người sản xuất, người tiêu dùng, trung gian, nhà nước"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i02_quiz",
      "moduleId": "pec_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 2: Hàng hóa, tiền, thị trường (9 câu • 15 phút)",
      "summary": "Kiểm tra hàng hóa, lượng giá trị, tiền, các quy luật và chủ thể thị trường.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "pec_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Điều kiện nào khiến người sản xuất phải trao đổi với nhau, thay vì dùng chung?",
            "options": [
              {
                "id": "a",
                "text": "Mọi người có sở thích giống nhau"
              },
              {
                "id": "b",
                "text": "Có nhiều đất đai"
              },
              {
                "id": "c",
                "text": "Sự tách biệt tương đối về kinh tế giữa các chủ thể sản xuất"
              },
              {
                "id": "d",
                "text": "Nhà nước bắt buộc"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phân công lao động làm họ cần nhau; sự tách biệt làm họ phải trao đổi.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "pec_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Lao động trừu tượng tạo ra cái gì của hàng hóa?",
            "options": [
              {
                "id": "a",
                "text": "Giá trị"
              },
              {
                "id": "b",
                "text": "Giá trị sử dụng"
              },
              {
                "id": "c",
                "text": "Màu sắc"
              },
              {
                "id": "d",
                "text": "Khối lượng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lao động cụ thể tạo ra giá trị sử dụng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "pec_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Bản chất của tiền là gì?",
            "options": [
              {
                "id": "a",
                "text": "Một loại giấy do ngân hàng in"
              },
              {
                "id": "b",
                "text": "Hàng hóa đặc biệt, làm vật ngang giá chung"
              },
              {
                "id": "c",
                "text": "Một loại thuế"
              },
              {
                "id": "d",
                "text": "Phần thưởng cho người giàu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tiền giấy là dấu hiệu của giá trị.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "pec_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Năng suất lao động tăng 2 lần, các điều kiện khác không đổi. Điều gì xảy ra?",
            "options": [
              {
                "id": "a",
                "text": "Giá trị một sản phẩm tăng 2 lần"
              },
              {
                "id": "b",
                "text": "Tổng giá trị tăng 2 lần"
              },
              {
                "id": "c",
                "text": "Số sản phẩm không đổi"
              },
              {
                "id": "d",
                "text": "Giá trị một sản phẩm giảm 2 lần, tổng giá trị không đổi"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cùng một lượng lao động nay chia cho số sản phẩm gấp đôi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "pec_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao một chiếc áo may mất nhiều giờ hơn mức trung bình lại không bán được đắt hơn áo cùng loại?",
            "options": [
              {
                "id": "a",
                "text": "Vì khách không thích áo"
              },
              {
                "id": "b",
                "text": "Vì lao động không tạo ra giá trị"
              },
              {
                "id": "c",
                "text": "Vì nhà nước cấm bán đắt"
              },
              {
                "id": "d",
                "text": "Vì thị trường chỉ thừa nhận thời gian lao động xã hội cần thiết"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phần thời gian vượt mức xã hội là phần thiệt của người sản xuất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "pec_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Bạn mua điện thoại, nhận máy hôm nay và trả tiền vào tháng sau. Khi trả tiền, tiền thực hiện chức năng nào?",
            "options": [
              {
                "id": "a",
                "text": "Phương tiện cất trữ"
              },
              {
                "id": "b",
                "text": "Thước đo giá trị"
              },
              {
                "id": "c",
                "text": "Phương tiện thanh toán"
              },
              {
                "id": "d",
                "text": "Tiền tệ thế giới"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hàng và tiền không trao tay cùng lúc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "pec_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Một xưởng làm 8 giờ được 40 sản phẩm, giá trị mới của mỗi sản phẩm là 15.000 đồng. Nếu cường độ lao động tăng 1,5 lần, tổng giá trị mới là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "900.000 đồng"
              },
              {
                "id": "b",
                "text": "600.000 đồng"
              },
              {
                "id": "c",
                "text": "400.000 đồng"
              },
              {
                "id": "d",
                "text": "1.200.000 đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Số sản phẩm thành 60, giá trị mỗi sản phẩm không đổi: 60 × 15.000 = 900.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "pec_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Thịt heo tăng giá mạnh, nhiều hộ đổ xô nuôi heo, vài tháng sau giá lại giảm sâu. Quy luật nào giải thích tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Quy luật tự nhiên về thời tiết"
              },
              {
                "id": "b",
                "text": "Quy luật giá trị và quy luật cung cầu"
              },
              {
                "id": "c",
                "text": "Quy luật lưu thông tiền tệ"
              },
              {
                "id": "d",
                "text": "Không có quy luật nào"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giá cao hơn giá trị kéo sản xuất tăng; cung vượt cầu thì giá lại xuống dưới giá trị.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "pec_q02_9",
            "type": "SINGLE_CHOICE",
            "content": "Quán bạn bán qua một ứng dụng giao đồ ăn, và ứng dụng vừa tăng phí. Cách xử lý nào dựa trên hiểu biết về các chủ thể thị trường?",
            "options": [
              {
                "id": "a",
                "text": "Bán hàng kém chất lượng để bù phí"
              },
              {
                "id": "b",
                "text": "Ngừng đóng thuế"
              },
              {
                "id": "c",
                "text": "Tính lại chi phí, mở thêm kênh bán trực tiếp và cùng các quán khác thương lượng, phản ánh với cơ quan quản lý nếu bị ép"
              },
              {
                "id": "d",
                "text": "Viết đánh giá giả để hút khách"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cách này tính đến trung gian, người sản xuất khác và nhà nước, và không làm hại người tiêu dùng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 2"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i03_labor-power",
      "moduleId": "pec_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Nếu mua bán đều đúng giá, lãi từ đâu ra?",
      "summary": "Công thức chung của tư bản và hàng hóa sức lao động.",
      "externalUrl": "https://www.youtube.com/watch?v=TdE4_WKhW9s",
      "contentText": "> Câu hỏi của bài: **một chủ xưởng mua vải đúng giá, mua máy đúng giá, trả lương đúng giá thị trường và bán áo cũng đúng giá. Vậy tiền lãi từ đâu ra?**\n\nHọc xong bài này, bạn giải thích được công thức chung của tư bản và vì sao sức lao động là hàng hóa đặc biệt *(CLO1, CLO2)*.\n\n## 1. Hai cách tiêu một đồng tiền\n\n| | Lưu thông hàng hóa giản đơn | Lưu thông tư bản |\n| :--- | :--- | :--- |\n| Công thức | H - T - H | T - H - T' |\n| Đọc là | Bán để mua | Mua để bán lấy nhiều tiền hơn |\n| Mục đích | Giá trị sử dụng | Giá trị lớn hơn |\n| Ví dụ | Bác nông dân bán gạo, mua thuốc | Chủ xưởng bỏ tiền mua vải, thuê thợ, bán áo |\n\nTrong đó H là hàng hóa, T là tiền. Phần tăng thêm được gọi là **giá trị thặng dư**, ký hiệu $m$ (sách tiếng Anh thường viết là $s$):\n\n$$T' = T + \\Delta t$$\n\n**Tư bản** là giá trị mang lại giá trị thặng dư. Một tỷ đồng nằm trong két chưa phải là tư bản. Một tỷ đồng dùng để thuê lao động sản xuất và sinh lời thì là tư bản.\n\n## 2. Mâu thuẫn trong công thức\n\nMua bán đơn thuần không tạo ra giá trị mới. Nếu ai cũng bán đắt hơn 10%, thì khi đi mua họ cũng phải trả đắt hơn 10%. Xã hội không giàu thêm. Nhưng nếu không có mua bán thì tiền cũng không thể tăng. Lời giải: người có tiền phải tìm được trên thị trường **một hàng hóa mà khi tiêu dùng nó thì tạo ra giá trị mới, lớn hơn giá trị của chính nó**. Hàng hóa đó là sức lao động.\n\n> [!EXAMPLE] Ví dụ 1: Buôn đi bán lại có tạo ra giá trị không?\n> **Tình huống:** Hùng mua vé xem ca nhạc 1.000.000 đồng, bán lại 1.500.000 đồng cho Lan.\n> **Hùng:** được thêm 500.000 đồng.\n> **Lan:** trả nhiều hơn 500.000 đồng.\n> **Cả xã hội:** vẫn một chỗ ngồi, một buổi diễn. Tiền chỉ chuyển từ túi này sang túi khác.\n\n## 3. Hàng hóa sức lao động\n\n**Sức lao động** là toàn bộ năng lực thể chất và tinh thần mà con người dùng khi làm ra của cải. Nó trở thành hàng hóa khi có hai điều kiện: người lao động **được tự do về thân thể**, có quyền bán sức lao động của mình; và họ **không có đủ tư liệu sản xuất** để tự làm, nên phải bán sức lao động.\n\n| Thuộc tính | Đặc điểm |\n| :--- | :--- |\n| Giá trị | Đo gián tiếp qua giá trị những thứ cần để sống, nuôi con và học nghề. Có yếu tố tinh thần và lịch sử: mức sống tối thiểu ở mỗi nước, mỗi thời khác nhau |\n| Giá trị sử dụng | Khi được dùng (tức là khi lao động), nó tạo ra giá trị mới lớn hơn giá trị của chính nó |\n\n> [!EXAMPLE] Ví dụ 2: Ước lượng giá trị sức lao động của một công nhân\n> **Giả sử mỗi tháng cần:** ăn ở 5.000.000 đồng, nuôi con 2.500.000 đồng, học nghề và sinh hoạt tinh thần 1.500.000 đồng.\n> **Cộng:** 9.000.000 đồng một tháng.\n> **So với thực tế:** thu nhập bình quân của lao động làm công hưởng lương ở Việt Nam chín tháng đầu năm 2026 là 10,1 triệu đồng một tháng, còn lương tối thiểu vùng I từ 1/1/2027 là 5,7 triệu đồng. Lương tối thiểu là mức sàn, chưa phải là giá trị đầy đủ của sức lao động.\n\nVậy câu trả lời cho đầu bài: người chủ mua sức lao động đúng giá trị của nó, nhưng việc sử dụng sức lao động ấy tạo ra nhiều hơn số tiền đã trả. Phần dôi ra là giá trị thặng dư.\n\n> Nguồn: [C. Marx, Capital I, Chapter 6](https://www.marxists.org/archive/marx/works/1867-c1/ch06.htm). [Cục Thống kê, lao động việc làm 9 tháng năm 2026](https://www.nso.gov.vn/tin-tuc-thong-ke/2026/10/thong-cao-bao-chi-ve-tinh-hinh-lao-dong-viec-lam-quy-iii-va-9-thang-nam-2026/)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i03_surplus",
      "moduleId": "pec_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Trong 8 giờ làm, mấy giờ là làm cho mình?",
      "summary": "Tư bản bất biến, tư bản khả biến, tỷ suất và khối lượng giá trị thặng dư, hai phương pháp sản xuất.",
      "externalUrl": "https://www.youtube.com/watch?v=eQD-6zZWgjU",
      "contentText": "> Câu hỏi của bài: **Mai may áo 8 giờ một ngày và nhận 300.000 đồng tiền công. Có cách nào tính xem mấy giờ trong đó đã đủ bù tiền công không?**\n\nHọc xong bài này, bạn tính được giá trị thặng dư, tỷ suất và khối lượng giá trị thặng dư, phân biệt phương pháp tuyệt đối và tương đối *(CLO1, CLO2)*.\n\n## 1. Hai bộ phận của tư bản\n\n- **Tư bản bất biến (**$c$): nguyên liệu, máy móc, nhà xưởng. Giá trị của chúng được lao động cụ thể chuyển nguyên vẹn vào sản phẩm, không tăng thêm.\n- **Tư bản khả biến (**$v$): phần mua sức lao động. Giá trị này tăng lên trong sản xuất, vì lao động trừu tượng tạo ra giá trị mới lớn hơn $v$.\n\nMáy móc rất quan trọng: nó làm năng suất tăng. Nhưng theo học thuyết này, máy chỉ chuyển giá trị của nó, còn giá trị mới do lao động sống tạo ra.\n\n> [!EXAMPLE] Ví dụ 1: Một ngày ở xưởng của Mai (số liệu giả định)\n> **Đầu vào:** vải và phụ liệu 2.000.000 đồng, hao mòn máy 100.000 đồng, tiền công 300.000 đồng.\n> **Giá trị mới:** mỗi giờ tạo ra 75.000 đồng, 8 giờ là 600.000 đồng.\n> **Giá trị hàng hóa:** $G = 2.100.000 + 300.000 + 300.000 = 2.700.000$ đồng.\n> **Giá trị thặng dư:** $m = 600.000 - 300.000 = 300.000$ đồng.\n> **Trả lời:** 300.000 : 75.000 = 4 giờ là đủ bù tiền công (thời gian tất yếu). 4 giờ còn lại là thời gian thặng dư.\n\n## 2. Đo mức độ và quy mô\n\n**Tỷ suất giá trị thặng dư (**$m'$) cho biết người lao động làm cho mình bao nhiêu, làm không công bao nhiêu. C. Mác coi đây là thước đo chính xác của **mức độ bóc lột** sức lao động. **Khối lượng giá trị thặng dư (**$M$) cho biết quy mô, với $V$ là tổng tư bản khả biến:\n\n$$m' = \\frac{m}{v} \\times 100\\%$$\n\n$$M = m' \\times V$$\n\nXưởng của Mai có $m' = 300.000 : 300.000 = 100\\%$. Nếu có 50 thợ như Mai thì mỗi ngày $M = 100\\% \\times 15.000.000 = 15.000.000$ đồng.\n\n> [!EXAMPLE] Ví dụ 2: Ví dụ kéo sợi của C. Mác (Tư bản, tập I, chương 9)\n> **Số liệu một tuần, tính bằng bảng Anh:** $c = 378$, $v = 52$, sợi bán được 510.\n> **Tính:** $m = 510 - (378 + 52) = 80$.\n> **Tỷ suất:** $m' = 80 : 52 \\approx 153{,}8\\%$.\n> **Điều đáng học:** ông không so $m$ với toàn bộ 430 bảng, vì $c$ không tạo ra giá trị mới. So với toàn bộ vốn sẽ cho một con số khác, đó là tỷ suất lợi nhuận (Bài 3.4).\n\n## 3. Hai con đường tăng giá trị thặng dư\n\n| | Tuyệt đối | Tương đối |\n| :--- | :--- | :--- |\n| Cách làm | Kéo dài ngày lao động hoặc tăng cường độ, thời gian tất yếu giữ nguyên | Rút ngắn thời gian tất yếu nhờ tăng năng suất ở ngành làm ra hàng tiêu dùng cho người lao động |\n| Giới hạn | Sức khỏe con người, luật lao động, đấu tranh của công nhân | Trình độ khoa học, công nghệ |\n| Phổ biến khi | Kỹ thuật còn thấp | Công nghiệp hiện đại |\n\n**Giá trị thặng dư siêu ngạch** là phần thu thêm của doanh nghiệp đi trước về công nghệ, nhờ giá trị cá biệt thấp hơn giá trị xã hội. Nó mất đi khi cả ngành đuổi kịp, vì vậy doanh nghiệp luôn phải đổi mới. Đây là động lực trực tiếp của tiến bộ kỹ thuật.\n\n> [!EXAMPLE] Ví dụ 3: Xưởng của Mai đổi cách làm\n> **Cách 1, làm 10 giờ, tiền công như cũ:** giá trị mới 750.000 đồng, $m$ = 450.000 đồng, $m'$ = 150%.\n> **Cách 2, vẫn 8 giờ, thời gian tất yếu còn 3 giờ vì hàng tiêu dùng rẻ đi:** $v$ = 225.000 đồng, $m$ = 375.000 đồng, $m'$ ≈ 166,7%.\n> **Nhận xét:** cách 1 là tuyệt đối, cách 2 là tương đối. Ở cách 2 đời sống có thể không giảm, vì hàng rẻ hơn, nhưng phần của người lao động trong giá trị mới lại nhỏ đi.\n\n> Nguồn: [C. Marx, Capital I, Chapter 9](https://www.marxists.org/archive/marx/works/1867-c1/ch09.htm), [Chapter 12](https://www.marxists.org/archive/marx/works/1867-c1/ch12.htm)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i03_accumulation",
      "moduleId": "pec_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Lãi rồi, tiêu hay đầu tư tiếp?",
      "summary": "Chu chuyển của tư bản, bản chất, nhân tố và hệ quả của tích lũy tư bản.",
      "externalUrl": "https://www.youtube.com/watch?v=Igfgu0DbRew",
      "contentText": "> Câu hỏi của bài: **hai quán cà phê mở cùng ngày, vốn bằng nhau. Mười năm sau một quán thành chuỗi 40 cửa hàng, quán kia đóng cửa. Kinh tế chính trị giải thích thế nào?**\n\nHọc xong bài này, bạn giải thích được chu chuyển, bản chất và các nhân tố của tích lũy tư bản, tính được cấu tạo hữu cơ và nêu hệ quả xã hội *(CLO1, CLO2)*.\n\n## 1. Vốn quay càng nhanh càng có lợi\n\nTư bản vận động liên tục qua ba giai đoạn: mua, sản xuất, bán. Khi sự vận động ấy lặp lại đều đặn, ta gọi là **chu chuyển**. Số vòng chu chuyển trong năm là $n = CH : ch$, với $CH$ là thời gian một năm, $ch$ là thời gian một vòng.\n\n| Cách chia | Dựa vào đâu? | Các bộ phận |\n| :--- | :--- | :--- |\n| Bất biến và khả biến | Vai trò trong việc tạo ra giá trị thặng dư | $c$: máy, nguyên liệu; $v$: tiền công |\n| Cố định và lưu động | Cách chuyển giá trị vào sản phẩm | Cố định: máy, nhà xưởng (chuyển dần); lưu động: nguyên liệu, tiền công (chuyển hết trong một vòng) |\n\n> [!EXAMPLE] Ví dụ 1: Hai quán, hai tốc độ\n> **Quán A:** một vòng vốn 60 ngày, một năm $n = 360 : 60 = 6$ vòng.\n> **Quán B:** một vòng 30 ngày, $n = 360 : 30 = 12$ vòng.\n> **Kết quả:** với cùng số vốn lưu động và cùng mức lời mỗi vòng, quán B thu gấp đôi trong một năm. Đây là lý do doanh nghiệp giảm hàng tồn kho.\n\n## 2. Tích lũy tư bản là gì?\n\n**Tích lũy tư bản** là biến một phần giá trị thặng dư thành tư bản, để tái sản xuất mở rộng. Ví dụ, chủ xưởng lãi 100 triệu đồng, dùng 40 triệu để sinh hoạt và 60 triệu mua thêm máy, thuê thêm thợ. Tỷ lệ tích lũy là 60%.\n\n**Bốn nhân tố** làm quy mô tích lũy lớn lên: trình độ khai thác sức lao động, năng suất lao động xã hội, mức sử dụng hiệu quả máy móc, và quy mô tư bản ứng trước. Nhìn từ góc độ quốc gia, bài học là tăng năng suất và dùng vốn hiệu quả thì mới có nguồn để phát triển.\n\n## 3. Ba hệ quả\n\n1. **Cấu tạo hữu cơ tăng.** Tỷ lệ $c : v$ phản ánh trình độ kỹ thuật. Càng nhiều máy, tỷ lệ này càng cao và nhu cầu lao động giảm tương đối, dễ dẫn đến thất nghiệp.\n2. **Tích tụ và tập trung tư bản tăng.** Tích tụ là lớn lên nhờ biến giá trị thặng dư thành tư bản. Tập trung là hợp nhất các tư bản có sẵn, như mua lại, sáp nhập.\n3. **Chênh lệch thu nhập giữa người sở hữu tư bản và người làm thuê tăng**, cả tương đối lẫn có lúc tuyệt đối.\n\n> [!EXAMPLE] Ví dụ 2: Tích tụ hay tập trung?\n> **Chuỗi cà phê dùng lãi mở thêm 5 quán:** tích tụ. Tư bản xã hội cũng tăng.\n> **Chuỗi mua lại 12 quán của đối thủ:** tập trung. Tư bản của chuỗi tăng nhưng tổng tư bản xã hội không đổi.\n> **Câu trả lời cho đầu bài:** quán lớn lên nhờ quay vốn nhanh, giữ lãi để đầu tư, dùng công nghệ và có thể mua lại đối thủ. May mắn và năng lực quản lý cũng có phần, nhưng quy luật tích lũy khiến khoảng cách ban đầu nhỏ dần thành lớn.\n\n> [!TIP] Góc nhìn Việt Nam\n> Khảo sát mức sống năm 2025 cho thấy nhóm 20% thu nhập cao nhất ở Việt Nam có 11,8 triệu đồng một người một tháng, gấp 5,6 lần nhóm 20% thấp nhất (2,1 triệu đồng). Tiền công, tiền lương chiếm 57,4% tổng thu nhập của hộ. Vì thế, tăng năng suất và trả lương xứng đáng là cách trực tiếp để nhiều người khá lên.\n> Nguồn: [Cục Thống kê, Khảo sát mức sống dân cư 2025](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i03_profit",
      "moduleId": "pec_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Vì sao vốn chạy từ ngành này sang ngành khác?",
      "summary": "Chi phí sản xuất, lợi nhuận, tỷ suất lợi nhuận và lợi nhuận bình quân.",
      "externalUrl": "https://www.youtube.com/watch?v=2B0EpIFJ8Oo",
      "contentText": "> Câu hỏi của bài: **khi trà chanh \"hot\", cả phố mở quán trà chanh. Vài tháng sau, lời của nghề ấy cũng chỉ ngang nghề khác. Cơ chế nào làm vậy?**\n\nHọc xong bài này, bạn phân biệt giá trị thặng dư với lợi nhuận, tính tỷ suất lợi nhuận và giải thích sự hình thành lợi nhuận bình quân *(CLO1, CLO2)*.\n\n## 1. Từ giá trị thặng dư đến lợi nhuận\n\nNgười chủ không nhìn thấy $c$ và $v$ riêng ra. Họ thấy **chi phí sản xuất**: $k = c + v$. Phần bán được nhiều hơn chi phí gọi là **lợi nhuận** ($p$). Vì vậy giá trị hàng hóa được viết thành $G = k + p$.\n\nLợi nhuận chính là giá trị thặng dư, nhưng được hình dung như con đẻ của **toàn bộ** vốn bỏ ra. Cách nhìn này che mất vai trò của lao động: có vẻ như máy, đất hay tài kinh doanh tự sinh ra lời.\n\n**Tỷ suất lợi nhuận** cho biết đầu tư vào đâu có lợi hơn:\n\n$$p' = \\frac{p}{c + v} \\times 100\\%$$\n\n> [!EXAMPLE] Ví dụ 1: Cùng một xưởng, hai tỷ suất\n> **Số liệu của Mai:** $c = 2.100.000$; $v = 300.000$; $m = 300.000$.\n> **Tỷ suất giá trị thặng dư:** $m' = 300.000 : 300.000 = 100\\%$.\n> **Tỷ suất lợi nhuận:** $p' = 300.000 : 2.400.000 = 12{,}5\\%$.\n> **Ý nghĩa:** $m'$ cho người lao động biết giá trị mới được chia thế nào, $p'$ cho nhà đầu tư biết 100 đồng vốn sinh ra bao nhiêu lời. Hỏi nhầm chỉ số thì hiểu nhầm vấn đề.\n\n**Bốn nhân tố** ảnh hưởng đến $p'$: tỷ suất giá trị thặng dư (cùng chiều), cấu tạo hữu cơ (ngược chiều), tốc độ chu chuyển (cùng chiều) và mức tiết kiệm tư bản bất biến (cùng chiều).\n\n## 2. Lợi nhuận bình quân\n\nVốn chạy từ ngành lời thấp sang ngành lời cao. Khi vốn dồn vào, cung tăng, giá giảm, lời giảm. Quá trình này dừng lại khi các ngành có tỷ suất lợi nhuận xấp xỉ nhau. Lúc đó, vốn bằng nhau thu lợi nhuận bằng nhau, dù đầu tư vào ngành nào. Đó là **lợi nhuận bình quân** ($\\bar{p}$). Giá hàng hóa xoay quanh **giá cả sản xuất** = $k + \\bar{p}$.\n\n| Ngành (vốn 100) | $c$ | $v$ | $m$ ($m' = 100\\%$) | Giá trị | Lợi nhuận bình quân | Giá cả sản xuất |\n| :--- | :---: | :---: | :---: | :---: | :---: | :---: |\n| Cơ khí | 80 | 20 | 20 | 120 | 20 | 120 |\n| Dệt | 70 | 30 | 30 | 130 | 20 | 120 |\n| Hóa chất | 90 | 10 | 10 | 110 | 20 | 120 |\n| **Cộng** | 240 | 60 | 60 | 360 | 60 | 360 |\n\n\n> [!EXAMPLE] Ví dụ 2: Đọc bảng trên\n> **Tỷ suất bình quân:** $60 : 300 = 20\\%$.\n> **Ai được, ai mất?** hóa chất tạo ra 10 nhưng nhận 20; dệt tạo ra 30 nhưng nhận 20.\n> **Toàn xã hội:** tổng giá cả sản xuất vẫn bằng tổng giá trị (360), tổng lợi nhuận vẫn bằng tổng giá trị thặng dư (60).\n> **Trả lời đầu bài:** quán trà chanh mọc lên vì lời cao, rồi chính sự đổ xô ấy kéo lời về mức chung.\n\n**Ghi chú học thuật:** bảng trên giữ nguyên chi phí theo giá trị cho đơn giản. Cách chuyển từ giá trị sang giá cả sản xuất một cách chặt chẽ vẫn là đề tài tranh luận lâu dài giữa các nhà kinh tế.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i03_forms",
      "moduleId": "pec_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.5: Lãi ngân hàng và tiền thuê đất lấy từ đâu?",
      "summary": "Lợi nhuận thương nghiệp, lợi tức và địa tô.",
      "externalUrl": "https://www.youtube.com/watch?v=2MNFjVQG3I0",
      "contentText": "> Câu hỏi của bài: **bạn gửi tiết kiệm, một năm sau tiền tự nhiều lên. Có đúng là \"tiền đẻ ra tiền\" không?**\n\nHọc xong bài này, bạn giải thích được nguồn gốc của lợi nhuận thương nghiệp, lợi tức, địa tô và vận dụng vào vay vốn, thuê mặt bằng *(CLO1, CLO2, CLO3)*.\n\nGiá trị thặng dư do lao động trong sản xuất tạo ra không nằm hết trong tay người chủ sản xuất. Nó được chia cho những người cùng góp phần hoặc cùng nắm quyền sở hữu. Có ba phần chính.\n\n## 1. Lợi nhuận thương nghiệp\n\nNhà sản xuất nhường một phần giá trị thặng dư cho người bán hàng, vì người bán giúp tiêu thụ nhanh và vốn quay nhanh. Nhìn bề ngoài, đó là chênh lệch giữa giá bán và giá mua.\n\n## 2. Lợi tức\n\n**Lợi tức (**$z$) là phần lợi nhuận bình quân mà người đi vay trả cho người cho vay để được dùng vốn trong một thời gian. **Tỷ suất lợi tức** $z' = z : TB \\times 100\\%$, với $TB$ là số vốn cho vay. Thông thường nó cao hơn 0 và thấp hơn tỷ suất lợi nhuận bình quân.\n\n> [!EXAMPLE] Ví dụ 1: Chia một phần lời giữa người vay và người cho vay\n> **Giả sử:** chị Hoa vay 1.000 triệu đồng mở xưởng bánh, lãi suất 8% một năm. Tỷ suất lợi nhuận bình quân là 15%.\n> **Lợi nhuận:** 150 triệu đồng.\n> **Trả lợi tức:** 80 triệu đồng.\n> **Còn lại cho chị Hoa:** 70 triệu đồng.\n> **Vậy:** tiền gửi tiết kiệm không tự đẻ ra tiền. Lãi của bạn là một phần giá trị do người lao động trong xưởng như xưởng chị Hoa tạo ra. Nếu xưởng chỉ lời 6%, chị phải bù lỗ để trả lãi.\n\n## 3. Địa tô\n\n**Địa tô (**$R$) là phần giá trị thặng dư ngoài lợi nhuận bình quân mà người kinh doanh trên đất trả cho chủ đất. Có ba loại chính:\n\n- **Địa tô chênh lệch I:** nhờ đất tốt hơn hoặc vị trí thuận lợi hơn có sẵn.\n- **Địa tô chênh lệch II:** nhờ đầu tư thâm canh thêm trên cùng một mảnh đất.\n- **Địa tô tuyệt đối:** phải trả cho mọi mảnh đất, kể cả đất xấu nhất, vì đất có chủ.\n\n> [!EXAMPLE] Ví dụ 2: Tính địa tô chênh lệch\n> **Giả sử:** ba thửa ruộng cùng bỏ vốn 100, lợi nhuận bình quân 20, nên mỗi thửa cần thu 120. Sản lượng là 4, 5 và 6 tạ.\n> **Giá chung:** do thửa xấu nhất quyết định: 120 : 4 = 30 một tạ, vì xã hội cần cả sản lượng của thửa đó.\n> **Thu về:** 120; 150; 180.\n> **Địa tô chênh lệch:** 0; 30; 60.\n> **Áp dụng:** thay \"đất tốt\" bằng \"mặt tiền gần trường đại học\", bạn hiểu vì sao tiền thuê quán ở đó cao.\n\n**Giá cả đất đai** là địa tô được tư bản hóa: bằng địa tô chia cho tỷ suất lợi tức nhận gửi của ngân hàng. Mảnh đất cho thuê 60 triệu đồng một năm, lãi suất tiền gửi 6%, thì giá khoảng 1.000 triệu đồng. Lãi suất giảm, giá đất có xu hướng tăng.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lẫn sức lao động với lao động:** cái được mua bán là sức lao động; lao động là quá trình sử dụng nó.\n> **Tính** $m'$ **bằng cách chia cho cả** $c + v$: đó là tỷ suất lợi nhuận $p'$. Tỷ suất giá trị thặng dư chỉ chia cho $v$.\n> **Xếp nguyên liệu vào tư bản cố định:** nguyên liệu là tư bản bất biến nhưng là tư bản lưu động.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một doanh nghiệp có $c$ = 800, $v$ = 200, $m'$ = 150%. Tính $m$, giá trị hàng hóa $G$ và $p'$.\n2. Ngày làm 8 giờ, thời gian tất yếu 5 giờ. Tính $m'$. Nếu thời gian tất yếu giảm còn 4 giờ thì sao?\n3. Phân loại: (a) lò nướng; (b) bột mì; (c) lương thợ. Mỗi thứ là tư bản bất biến hay khả biến, cố định hay lưu động?\n4. Tìm giá thuê mặt bằng ở hai con phố gần bạn và giải thích sự chênh lệch bằng địa tô.\n\n*Đáp án: (1) 300; 1.300; 30%. (2) 60%; sau đó 100%. (3) a: bất biến, cố định; b: bất biến, lưu động; c: khả biến, lưu động. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Capital, Volume I, Chapter 25: The General Law of Capitalist Accumulation](https://www.marxists.org/archive/marx/works/1867-c1/ch25.htm).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i03_fc",
      "moduleId": "pec_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 3: Giá trị thặng dư (9 thẻ)",
      "summary": "Sức lao động, giá trị thặng dư, tích lũy, lợi nhuận, lợi tức và địa tô.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "pec_fc03_1",
            "front": "Công thức chung của tư bản",
            "back": "T - H - T', với T' lớn hơn T"
          },
          {
            "id": "pec_fc03_2",
            "front": "Hai điều kiện để sức lao động thành hàng hóa",
            "back": "Tự do về thân thể và không có đủ tư liệu sản xuất"
          },
          {
            "id": "pec_fc03_3",
            "front": "Giá trị sử dụng đặc biệt của sức lao động",
            "back": "Tạo ra giá trị mới lớn hơn giá trị của chính nó"
          },
          {
            "id": "pec_fc03_4",
            "front": "Tư bản bất biến và tư bản khả biến",
            "back": "$c$: máy, nguyên liệu, chỉ chuyển giá trị; $v$: mua sức lao động, tăng lên trong sản xuất"
          },
          {
            "id": "pec_fc03_5",
            "front": "Công thức tỷ suất giá trị thặng dư",
            "back": "$m' = m : v \\times 100\\%$"
          },
          {
            "id": "pec_fc03_6",
            "front": "Công thức tỷ suất lợi nhuận",
            "back": "$p' = p : (c + v) \\times 100\\%$"
          },
          {
            "id": "pec_fc03_7",
            "front": "Tuyệt đối và tương đối khác nhau ở đâu?",
            "back": "Kéo dài ngày lao động; rút ngắn thời gian tất yếu"
          },
          {
            "id": "pec_fc03_8",
            "front": "Tích tụ và tập trung khác nhau ở đâu?",
            "back": "Tích tụ từ giá trị thặng dư; tập trung là hợp nhất tư bản có sẵn"
          },
          {
            "id": "pec_fc03_9",
            "front": "Lợi tức là gì?",
            "back": "Một phần lợi nhuận bình quân trả cho người cho vay"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i03_quiz",
      "moduleId": "pec_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 3: Giá trị thặng dư (9 câu • 18 phút)",
      "summary": "Kiểm tra sức lao động, giá trị thặng dư, tích lũy và các hình thức biểu hiện.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "pec_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Hàng hóa nào, khi được sử dụng, tạo ra giá trị mới lớn hơn giá trị của chính nó?",
            "options": [
              {
                "id": "a",
                "text": "Sức lao động"
              },
              {
                "id": "b",
                "text": "Máy móc"
              },
              {
                "id": "c",
                "text": "Nguyên liệu"
              },
              {
                "id": "d",
                "text": "Đất đai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Máy và nguyên liệu chỉ chuyển giá trị cũ vào sản phẩm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "pec_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Tiền công công nhân thuộc bộ phận nào của tư bản?",
            "options": [
              {
                "id": "a",
                "text": "Bất biến và cố định"
              },
              {
                "id": "b",
                "text": "Bất biến và lưu động"
              },
              {
                "id": "c",
                "text": "Khả biến và cố định"
              },
              {
                "id": "d",
                "text": "Khả biến và lưu động"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nó tạo ra giá trị thặng dư và được thu hồi hết trong một vòng chu chuyển.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "pec_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Tích lũy tư bản là gì?",
            "options": [
              {
                "id": "a",
                "text": "Cất tiền trong két"
              },
              {
                "id": "b",
                "text": "Biến một phần giá trị thặng dư thành tư bản"
              },
              {
                "id": "c",
                "text": "Vay thêm tiền để tiêu dùng"
              },
              {
                "id": "d",
                "text": "Giảm sản lượng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhờ đó quy mô sản xuất lần sau lớn hơn lần trước.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "pec_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Nhà máy giữ nguyên 8 giờ làm, nhưng thời gian lao động tất yếu rút từ 4 giờ còn 3 giờ nhờ năng suất xã hội tăng. Đây là phương pháp nào?",
            "options": [
              {
                "id": "a",
                "text": "Giá trị thặng dư tuyệt đối"
              },
              {
                "id": "b",
                "text": "Địa tô chênh lệch"
              },
              {
                "id": "c",
                "text": "Giá trị thặng dư tương đối"
              },
              {
                "id": "d",
                "text": "Lợi nhuận thương nghiệp"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ngày lao động không dài thêm, chỉ có tỷ lệ chia thời gian thay đổi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "pec_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao lợi nhuận dễ che giấu nguồn gốc của giá trị thặng dư?",
            "options": [
              {
                "id": "a",
                "text": "Vì lợi nhuận luôn bằng 0"
              },
              {
                "id": "b",
                "text": "Vì doanh nghiệp không ghi sổ"
              },
              {
                "id": "c",
                "text": "Vì lợi nhuận chỉ có ở ngân hàng"
              },
              {
                "id": "d",
                "text": "Vì nó được so với toàn bộ vốn, nên có vẻ như máy móc cũng tự sinh lời"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "So với $v$ thì thấy rõ vai trò của lao động; so với $c + v$ thì vai trò ấy bị mờ đi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "pec_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Hai công ty sáp nhập thành một. Đó là gì và tổng tư bản xã hội thay đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Tập trung tư bản, tổng tư bản xã hội không đổi"
              },
              {
                "id": "b",
                "text": "Tích tụ tư bản, tổng tư bản xã hội tăng"
              },
              {
                "id": "c",
                "text": "Chu chuyển tư bản, tổng tư bản xã hội giảm"
              },
              {
                "id": "d",
                "text": "Địa tô, tổng tư bản xã hội tăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tập trung chỉ phân bố lại các tư bản đã có.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "pec_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp có $c$ = 600, $v$ = 200, $m$ = 200 (triệu đồng). Tỷ suất giá trị thặng dư và tỷ suất lợi nhuận là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "25% và 100%"
              },
              {
                "id": "b",
                "text": "100% và 25%"
              },
              {
                "id": "c",
                "text": "100% và 33,3%"
              },
              {
                "id": "d",
                "text": "33,3% và 25%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "200 : 200 = 100%; 200 : 800 = 25%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "pec_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn vay vốn mở quán với lãi suất 10% một năm, nhưng tỷ suất lợi nhuận dự kiến chỉ 7%. Nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Vẫn có lời 17%"
              },
              {
                "id": "b",
                "text": "Lãi suất không ảnh hưởng gì"
              },
              {
                "id": "c",
                "text": "Lợi nhuận không đủ trả lợi tức, bạn phải bù phần thiếu"
              },
              {
                "id": "d",
                "text": "Ngân hàng sẽ chịu phần thiếu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lợi tức là một phần của lợi nhuận, nên bình thường phải nhỏ hơn lợi nhuận.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "pec_q03_9",
            "type": "SINGLE_CHOICE",
            "content": "Chủ quán thấy tiền thuê ở mặt tiền gần trường đại học cao gấp ba trong hẻm. Cách giải thích nào đúng theo kinh tế chính trị?",
            "options": [
              {
                "id": "a",
                "text": "Vị trí thuận lợi mang lại lợi nhuận siêu ngạch, phần này chuyển thành địa tô chênh lệch"
              },
              {
                "id": "b",
                "text": "Vì đất ở mặt tiền do nhiều lao động làm ra hơn"
              },
              {
                "id": "c",
                "text": "Vì chủ nhà hẻm không cần tiền"
              },
              {
                "id": "d",
                "text": "Vì cà phê ngoài mặt tiền ngon hơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ở mặt tiền bán được nhiều hơn với cùng số vốn, giống như thửa ruộng tốt.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 3"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i03_group",
      "moduleId": "pec_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm (10%): Mổ xẻ giá của một món hàng",
      "summary": "Tuần 2 đến 3: phân tích giá của một hàng hóa có thật, trình bày và tranh luận, chấm theo rubric làm việc nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để gợi ý câu hỏi phỏng vấn, sắp xếp trang chiếu và kiểm tra chính tả. Giá cả, chi phí, lời người được hỏi và kết luận phải do nhóm thu thập và kiểm tra. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, tuần 2 đến tuần 3. Đề tài **Mổ xẻ giá của một món hàng**: chọn một hàng hóa hoặc dịch vụ thật quanh bạn (ly trà sữa, tô phở, chiếc áo, một cuốc xe) và giải thích giá của nó bằng kiến thức Bài 1 đến Bài 3 *(CLO1, CLO2, CLO4, CLO5)*:\n\n1. **Chọn hàng và lập giả thuyết (tuần 2):** giá bán bao nhiêu, nhóm đoán phần nào chiếm nhiều nhất?\n2. **Thu thập (tuần 2 đến 3):** hỏi ít nhất hai người trong chuỗi (chủ quán, người làm, nhà cung cấp) khi họ đồng ý. Phần nào không hỏi được thì ước lượng từ giá thị trường và ghi rõ là ước lượng.\n3. **Lập bảng** $c$, $v$ **và phần còn lại** cho một đơn vị hàng hóa. Tính $m'$ và $p'$. Nêu rõ giả định và điểm yếu của phép tính.\n4. **Giải thích giá:** quy luật nào đang tác động, ai là các chủ thể, phần còn lại được chia thành lợi nhuận, lợi tức, tiền thuê mặt bằng ra sao?\n5. **Trình bày và tranh luận (tuần 3, trên lớp):** 7 phút trình bày, 5 phút hỏi đáp. Mỗi nhóm trả lời câu hỏi: \"Giá này có công bằng không, với ai?\". Mỗi thành viên nói ít nhất một phần và mỗi nhóm đặt một câu hỏi cho nhóm khác.\n\n**Về phạm vi:** tuần 3 mới học được nửa môn, nên bài này chỉ dùng kiến thức từ Bài 1 đến Bài 3. Số người hỏi và thời lượng là gợi ý của khóa mở; nếu học tại trường, hãy theo yêu cầu của giảng viên.\n\n**Trước khi nộp, hãy tự kiểm tra:** số nào là số thật, số nào là ước lượng? Có nhầm $m'$ với $p'$ không? Có chi tiết nào làm lộ bí mật kinh doanh hoặc danh tính người được hỏi không?\n\n**Cách nộp:** một thành viên nộp đường dẫn đến trang chiếu, bảng tính, bảng phân công và biên bản họp.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tích cực, đúng hạn, tôn trọng người được hỏi và bạn cùng nhóm."
          },
          {
            "criterion": "Kỹ năng thảo luận (CLO4)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Trình bày rõ, lắng nghe, đặt câu hỏi và trả lời bằng lý lẽ; ai cũng được nói."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến (CLO1, CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Bảng tính đúng, tách rõ số thật và số ước lượng, dùng đúng khái niệm Bài 1 đến Bài 3."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i04_competition",
      "moduleId": "pec_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Đối thủ làm khó bạn hay giúp bạn giỏi hơn?",
      "summary": "Cạnh tranh trong nội bộ ngành, giữa các ngành và hai mặt của cạnh tranh.",
      "externalUrl": "https://www.youtube.com/watch?v=Du81_lTsY5U",
      "contentText": "> Câu hỏi của bài: **một con phố có năm quán phở. Nếu bốn quán đóng cửa, quán còn lại sẽ nấu ngon hơn hay dở đi?**\n\nHọc xong bài này, bạn phân biệt cạnh tranh trong nội bộ ngành với cạnh tranh giữa các ngành, đánh giá được tác động tích cực và tiêu cực của cạnh tranh *(CLO1, CLO2)*.\n\n## 1. Cạnh tranh là gì?\n\n**Cạnh tranh** là sự ganh đua giữa các chủ thể kinh tế để có ưu thế về sản xuất và tiêu thụ, qua đó thu lợi ích tối đa. Trong kinh tế thị trường, nó là điều tất yếu, vì mỗi chủ thể độc lập và có lợi ích riêng.\n\n| | Trong nội bộ ngành | Giữa các ngành |\n| :--- | :--- | :--- |\n| Ai với ai? | Các quán phở với nhau | Vốn ở ngành phở với vốn ở ngành trà sữa |\n| Cách làm | Cải tiến kỹ thuật, giảm giá trị cá biệt, nâng chất lượng, dịch vụ | Chuyển vốn từ ngành này sang ngành khác |\n| Kết quả | Hình thành **giá trị thị trường** của hàng hóa | Hình thành **lợi nhuận bình quân** và **giá cả sản xuất** |\n\n> [!EXAMPLE] Ví dụ 1: Hai loại cạnh tranh trong một câu chuyện\n> **Quán phở Thơm:** mua nồi nấu nước dùng tiết kiệm gas, giá thành một tô giảm từ 32.000 xuống 27.000 đồng, trong khi giá bán chung là 45.000 đồng. Đây là cạnh tranh trong nội bộ ngành, và phần lời thêm 5.000 đồng một tô là siêu ngạch.\n> **Sáu tháng sau:** quán nào cũng mua nồi ấy, giá bán chung giảm, phần siêu ngạch mất đi.\n> **Chủ quán khác:** thấy trà sữa lời hơn nên bán quán phở để mở quán trà sữa. Đây là cạnh tranh giữa các ngành.\n\n## 2. Hai mặt của cạnh tranh\n\n- **Tích cực:** thúc đẩy lực lượng sản xuất; điều chỉnh linh hoạt các nguồn lực; phát triển nền kinh tế thị trường; tăng khả năng thỏa mãn nhu cầu xã hội.\n- **Tiêu cực khi không lành mạnh:** tổn hại môi trường kinh doanh (hàng giả, nói xấu đối thủ); lãng phí nguồn lực xã hội; làm hại phúc lợi của người tiêu dùng.\n\n> [!EXAMPLE] Ví dụ 2: Lành mạnh hay không?\n> **Giảm giá nhờ cải tiến quy trình:** lành mạnh.\n> **Thuê người viết đánh giá một sao cho đối thủ:** không lành mạnh.\n> **Hiện dòng \"chỉ còn 1 sản phẩm\" trong khi kho còn đầy:** không lành mạnh. Luật số 27/2026/QH16 đưa việc thiết kế giao diện làm sai lệch lựa chọn của khách, như tạo cảm giác khan hiếm giả, vào nhóm hành vi bị cấm, có hiệu lực từ 1/7/2027.\n\nTrở lại phố phở: khi chỉ còn một quán, sức ép phải nấu ngon và giữ giá gần như biến mất. Người ăn mất lựa chọn. Nhưng cũng chính cạnh tranh đã khiến bốn quán kia đóng cửa. Cạnh tranh đẻ ra độc quyền, và đó là chuyện của bài sau.\n\n> Nguồn: [LuatVietnam, điểm mới của Luật Cạnh tranh sửa đổi 2026](https://luatvietnam.vn/linh-vuc-khac/diem-moi-luat-canh-tranh-sua-doi-2026-883-116836-article.html)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i04_monopoly",
      "moduleId": "pec_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Độc quyền có luôn xấu không?",
      "summary": "Nguyên nhân hình thành, giá cả độc quyền, tác động và quan hệ với cạnh tranh.",
      "externalUrl": "https://www.youtube.com/watch?v=AsGBJpukR_c",
      "contentText": "> Câu hỏi của bài: **một ứng dụng quá tiện đến mức ai cũng dùng, rồi nó tăng phí. Ta nên khen nó giỏi hay lo nó mạnh quá?**\n\nHọc xong bài này, bạn giải thích được vì sao độc quyền ra đời, độc quyền tác động hai mặt thế nào và vì sao nó không xóa bỏ cạnh tranh *(CLO1, CLO2)*.\n\n## 1. Độc quyền từ đâu ra?\n\n**Độc quyền** là sự liên minh giữa các doanh nghiệp lớn, có khả năng thâu tóm việc sản xuất và tiêu thụ một số loại hàng hóa, định ra giá cả độc quyền để thu lợi nhuận độc quyền cao. Có ba nguyên nhân chính:\n\n1. **Lực lượng sản xuất phát triển:** công nghệ mới cần vốn lớn, chỉ doanh nghiệp lớn theo được.\n2. **Cạnh tranh:** doanh nghiệp nhỏ phá sản hoặc bị mua lại, doanh nghiệp còn lại ngày càng lớn.\n3. **Khủng hoảng và tín dụng:** khủng hoảng loại bớt đối thủ, còn hệ thống tín dụng giúp tập trung vốn nhanh.\n\n**Giá cả độc quyền** = chi phí sản xuất + lợi nhuận độc quyền. Tổ chức độc quyền thường áp giá cao khi bán và giá thấp khi mua. Dù vậy, trên phạm vi toàn xã hội, nó không xóa bỏ quy luật giá trị: phần độc quyền được thêm là phần người khác bị bớt.\n\n> [!EXAMPLE] Ví dụ 1: Giá độc quyền chuyển thu nhập từ ai sang ai?\n> **Giả sử:** giá cả sản xuất của một hộp thuốc là 100.000 đồng, trong đó lợi nhuận bình quân là 20.000 đồng. Công ty nắm bằng sáng chế duy nhất bán 180.000 đồng.\n> **Lợi nhuận độc quyền:** 100.000 đồng, trong đó 80.000 đồng nằm ngoài lợi nhuận bình quân.\n> **Ai trả?** người bệnh hoặc quỹ bảo hiểm.\n> **Mặt khác:** phần lời ấy có thể nuôi nghiên cứu thuốc mới. Vì thế pháp luật cho độc quyền sáng chế có thời hạn, không phải mãi mãi.\n\n## 2. Hai mặt của độc quyền\n\n| Tích cực | Tiêu cực |\n| :--- | :--- |\n| Có khả năng lớn trong nghiên cứu và triển khai kỹ thuật | Cạnh tranh không hoàn hảo, thiệt hại cho người tiêu dùng và xã hội |\n| Tăng năng suất và sức cạnh tranh của chính tổ chức độc quyền | Có thể kìm hãm tiến bộ kỹ thuật khi không còn sức ép |\n| Tạo sức mạnh kinh tế để phát triển theo hướng sản xuất lớn, hiện đại | Chi phối quan hệ kinh tế, xã hội, làm tăng phân hóa giàu nghèo |\n\n## 3. Độc quyền không giết chết cạnh tranh\n\nĐộc quyền ra đời từ cạnh tranh tự do và đối lập với nó, nhưng làm cạnh tranh gay gắt và đa dạng hơn. Có bốn kiểu: giữa tổ chức độc quyền với doanh nghiệp ngoài độc quyền; giữa các tổ chức độc quyền với nhau; trong nội bộ một tổ chức độc quyền; và giữa các doanh nghiệp vừa, nhỏ với nhau.\n\n> [!EXAMPLE] Ví dụ 2: Hai sàn lớn vẫn phải đua\n> **Số liệu:** theo Metric, khoảng cách thị phần doanh số giữa Shopee và TikTok Shop ở Việt Nam chỉ còn 1,7 điểm phần trăm trong quý III/2026, so với 14,3 điểm một năm trước.\n> **Đọc theo lý luận:** hai tổ chức rất lớn vẫn cạnh tranh gay gắt với nhau. Mức tập trung cao không có nghĩa là hết cạnh tranh.\n> **Cần hỏi thêm:** người bán nhỏ có bị ép phí từ cả hai phía không?\n\nVậy câu trả lời cho đầu bài là cả hai. Hãy ghi nhận năng lực của doanh nghiệp, đồng thời theo dõi cách họ dùng sức mạnh. Pháp luật Việt Nam không cấm một doanh nghiệp lớn lên. Luật cấm **lạm dụng** vị trí thống lĩnh. Doanh nghiệp có thị phần từ 30% trở lên trên thị trường liên quan được coi là có vị trí thống lĩnh.\n\n> Nguồn: [Người Quan Sát, dẫn số liệu Metric, 29/10/2026](https://nguoiquansat.vn/nguoi-viet-chi-gan-442-000-ty-mua-hang-tren-4-san-tmdt-tiktok-shop-ap-sat-shopee-voi-khoang-cach-gan-2-324946.html), [LuatVietnam, điểm mới của Luật Cạnh tranh sửa đổi 2026](https://luatvietnam.vn/linh-vuc-khac/diem-moi-luat-canh-tranh-sua-doi-2026-883-116836-article.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i04_features",
      "moduleId": "pec_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Năm đặc điểm Lênin nêu năm 1916 còn đúng đến đâu?",
      "summary": "Năm đặc điểm kinh tế của độc quyền và biểu hiện mới.",
      "externalUrl": "https://www.youtube.com/watch?v=NTdICGENe-4",
      "contentText": "> Câu hỏi của bài: **năm 1916 chưa có Internet, chưa có công ty nghìn tỷ đô la. Một cuốn sách viết năm ấy có giúp ta hiểu các tập đoàn hôm nay không?**\n\nHọc xong bài này, bạn trình bày được năm đặc điểm kinh tế của độc quyền theo V. I. Lênin và chỉ ra biểu hiện mới của từng đặc điểm *(CLO1, CLO2)*.\n\n## 1. Năm đặc điểm, xưa và nay\n\nTrong tác phẩm \"Chủ nghĩa đế quốc, giai đoạn tột cùng của chủ nghĩa tư bản\" (viết năm 1916), V. I. Lênin nêu năm đặc điểm:\n\n| Đặc điểm | Thời V. I. Lênin | Biểu hiện mới |\n| :--- | :--- | :--- |\n| 1. **Tập trung sản xuất và các tổ chức độc quyền** | Các-ten, xanh-đi-ca, tờ-rớt, công-xoóc-xi-om | Tập đoàn đa ngành, xuyên quốc gia; nhiều doanh nghiệp nhỏ làm vệ tinh |\n| 2. **Tư bản tài chính** | Tư bản ngân hàng hợp nhất với tư bản công nghiệp, chi phối bằng \"chế độ tham dự\" | Quỹ đầu tư, chứng khoán, bảo hiểm; cổ phiếu mệnh giá nhỏ, nhiều người cùng nắm |\n| 3. **Xuất khẩu tư bản** | Từ nước phát triển sang nước kém phát triển | Dòng vốn cả giữa các nước phát triển; nước đang phát triển cũng đầu tư ra ngoài |\n| 4. **Phân chia thị trường thế giới giữa các tổ chức độc quyền** | Thỏa thuận quốc tế về giá, sản lượng, khu vực | Chuỗi giá trị toàn cầu, đi kèm với khu vực hóa kinh tế |\n| 5. **Phân chia lãnh thổ thế giới** | Các cường quốc chia nhau thuộc địa | Ảnh hưởng qua vốn, công nghệ, thương mại, biện pháp trừng phạt kinh tế |\n\nV. I. Lênin tóm gọn: chủ nghĩa đế quốc là giai đoạn **độc quyền** của chủ nghĩa tư bản.\n\n**Bốn hình thức tổ chức độc quyền** xếp theo mức liên kết tăng dần. **Các-ten:** thỏa thuận giá, sản lượng, thị trường, mỗi bên vẫn tự sản xuất và bán. **Xanh-đi-ca:** có ban quản trị chung lo mua bán, vẫn sản xuất riêng. **Tờ-rớt:** thống nhất cả sản xuất và tiêu thụ, thành viên thành cổ đông. **Công-xoóc-xi-om:** liên kết dọc nhiều ngành, dựa vào một nhóm tài chính lớn.\n\n> [!EXAMPLE] Ví dụ 1: Các nước xuất khẩu dầu họp bàn hạn ngạch\n> **Tình huống:** các nước thành viên OPEC thỏa thuận mức sản lượng để tác động tới giá dầu, nhưng mỗi nước vẫn tự khai thác và tự bán.\n> **Giống hình thức nào?** giống các-ten: chỉ có thỏa thuận về sản lượng.\n> **Điểm yếu:** thành viên dễ sản xuất vượt hạn ngạch khi giá cao. Đây là cạnh tranh trong nội bộ tổ chức độc quyền.\n\n## 2. Nhìn từ Việt Nam: xuất khẩu tư bản có hai chiều\n\nTheo giáo trình, xuất khẩu tư bản là đưa giá trị ra nước ngoài để thu giá trị thặng dư. Có hai hình thức: **đầu tư trực tiếp** (xây nhà máy, mua doanh nghiệp để trực tiếp quản lý) và **đầu tư gián tiếp** (mua cổ phiếu, trái phiếu, cho vay). Với nước nhận, dòng vốn này vừa là cơ hội vừa là phép thử.\n\n> [!EXAMPLE] Ví dụ 2: Vốn FDI vào Việt Nam chín tháng đầu năm 2026\n> **Số liệu:** vốn đăng ký 50,36 tỷ USD, vốn thực hiện 21,07 tỷ USD, tăng 12,1% so với cùng kỳ.\n> **Lợi ích:** việc làm, xuất khẩu, công nghệ và cách quản lý mới.\n> **Điều cần canh chừng:** khu vực này chiếm 80,7% xuất khẩu, trong khi doanh nghiệp trong nước còn ít tham gia chuỗi cung ứng; nguy cơ chuyển giá để giảm thuế.\n> **Kết luận:** lý luận của V. I. Lênin nhắc ta hỏi \"ai thu lợi, ai nắm quyền\", còn chính sách phải biến vốn ngoài thành năng lực trong nước.\n\nVậy cuốn sách năm 1916 vẫn hữu ích như một bộ câu hỏi: ai lớn đến mức chi phối, vốn chảy đi đâu, ai chia thị trường. Nhưng số liệu và ví dụ thì phải lấy của hôm nay. Các học giả ngoài mác-xít cũng có cách giải thích khác về đầu tư quốc tế, chẳng hạn dựa vào lợi thế về công nghệ hay chi phí.\n\n> Nguồn: [V. I. Lenin, Imperialism, the Highest Stage of Capitalism, Chapter VII](https://www.marxists.org/archive/lenin/works/1916/imp-hsc/ch07.htm), [Cục Thống kê, báo cáo 9 tháng năm 2026](https://www.nso.gov.vn/bai-top/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i04_state-monopoly",
      "moduleId": "pec_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: Khi nhà nước tư sản và tập đoàn lớn đi cùng nhau",
      "summary": "Độc quyền nhà nước, vai trò lịch sử và giới hạn của chủ nghĩa tư bản.",
      "externalUrl": "https://www.youtube.com/watch?v=oFxUkfJatmk",
      "contentText": "> Câu hỏi của bài: **khi ngân hàng lớn sắp phá sản, nhiều chính phủ dùng tiền thuế để cứu. Đó là cứu người gửi tiền hay cứu ông chủ ngân hàng?**\n\nHọc xong bài này, bạn nêu được nguyên nhân, bản chất, hình thức của độc quyền nhà nước trong chủ nghĩa tư bản và đánh giá khách quan vai trò lịch sử của chủ nghĩa tư bản *(CLO1, CLO2, CLO4)*.\n\n## 1. Vì sao nhà nước phải vào cuộc?\n\n**Độc quyền nhà nước trong chủ nghĩa tư bản** là sự kết hợp sức mạnh của các tổ chức độc quyền tư nhân với sức mạnh của nhà nước tư sản thành một thể chế thống nhất, nhằm phục vụ lợi ích của độc quyền và duy trì sự phát triển của chủ nghĩa tư bản. Có bốn nguyên nhân: quy mô sản xuất quá lớn cần điều tiết chung; có những ngành cần mà tư nhân không muốn làm (hạ tầng, nghiên cứu cơ bản); mâu thuẫn xã hội cần xoa dịu bằng trợ cấp, phúc lợi; và xung đột lợi ích quốc tế cần nhà nước đứng ra.\n\n| Hình thức | Nội dung |\n| :--- | :--- |\n| Kết hợp nhân sự | Người của tập đoàn sang làm trong chính quyền và ngược lại, qua các hội chủ doanh nghiệp |\n| Sở hữu nhà nước | Doanh nghiệp nhà nước, mua cổ phần, hợp đồng và đơn đặt hàng của nhà nước |\n| Công cụ điều tiết | Ngân sách, thuế, tiền tệ, tín dụng, kế hoạch, luật pháp |\n\n> [!EXAMPLE] Ví dụ 1: Cứu ngân hàng: ai được lợi?\n> **Giả sử:** một nước chi 10 tỷ USD để cứu ngân hàng sắp đổ vỡ.\n> **Người gửi tiền:** giữ được tiền, tránh hoảng loạn.\n> **Chủ ngân hàng:** giữ được một phần tài sản mà lẽ ra họ mất.\n> **Người đóng thuế:** gánh chi phí.\n> **Kết luận:** cả hai câu trả lời đều đúng một phần. Điều cần xem là điều kiện đi kèm: cổ đông có mất vốn trước không, lãnh đạo có chịu trách nhiệm không, tiền có được hoàn lại không.\n\n## 2. Chủ nghĩa tư bản: công và giới hạn\n\n- **Vai trò tích cực:** thúc đẩy lực lượng sản xuất phát triển nhanh; chuyển nền sản xuất nhỏ thành sản xuất lớn, hiện đại; xã hội hóa sản xuất, tức là làm mọi khâu và mọi nước phụ thuộc lẫn nhau.\n- **Giới hạn:** mục đích chủ yếu vẫn là lợi ích của thiểu số sở hữu tư bản; là nguồn gốc của nhiều cuộc chiến tranh giành thị trường; khoảng cách giàu nghèo trong từng nước và giữa các nước.\n\n**Mâu thuẫn cơ bản** là giữa tính chất xã hội hóa ngày càng cao của lực lượng sản xuất với chế độ chiếm hữu tư nhân về tư liệu sản xuất. Từ đó giáo trình kết luận rằng chủ nghĩa tư bản không tồn tại vĩnh viễn, dù nó vẫn còn khả năng điều chỉnh và phát triển.\n\n> [!TIP] Góc nhìn Việt Nam\n> Đừng nhầm độc quyền nhà nước trong chủ nghĩa tư bản với việc Nhà nước Việt Nam giữ một số ngành như truyền tải điện. Giáo trình phân biệt bằng câu hỏi: phục vụ ai, ai kiểm soát? Dù ở mô hình nào, người dân cũng cần thông tin công khai về giá và chất lượng. Khi thảo luận nhóm, hãy tìm một dịch vụ độc quyền ở nơi bạn sống và xem thông tin ấy có dễ tìm không.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lẫn kết quả của hai loại cạnh tranh:** trong nội bộ ngành tạo ra giá trị thị trường; giữa các ngành tạo ra lợi nhuận bình quân.\n> **Nói độc quyền xóa bỏ cạnh tranh:** độc quyền làm cạnh tranh gay gắt và đa dạng hơn.\n> **Lẫn xuất khẩu tư bản với xuất khẩu hàng hóa:** xuất khẩu tư bản đưa vốn ra ngoài để thu giá trị thặng dư; xuất khẩu hàng hóa là để thực hiện giá trị.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Phân loại cạnh tranh: (a) hai hãng điện thoại đua ra mẫu mới; (b) nhà đầu tư bỏ dệt may sang làm pin.\n2. Bốn công ty ký thỏa thuận cùng giữ giá bán không dưới 100.000 đồng, nhưng vẫn tự sản xuất và tự bán. Đó giống hình thức độc quyền nào?\n3. Tranh luận: \"Nên chia nhỏ các nền tảng số quá lớn\". Viết hai lý do ủng hộ và hai lý do phản đối.\n\n*Đáp án: (1) a: trong nội bộ ngành; b: giữa các ngành. (2) Các-ten. Thỏa thuận kiểu này bị luật cạnh tranh cấm. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [V. I. Lenin, Imperialism, the Highest Stage of Capitalism](https://www.marxists.org/archive/lenin/works/1916/imp-hsc/ch07.htm).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i04_fc",
      "moduleId": "pec_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 4: Cạnh tranh và độc quyền (8 thẻ)",
      "summary": "Hai loại cạnh tranh, độc quyền, năm đặc điểm và độc quyền nhà nước.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "pec_fc04_1",
            "front": "Cạnh tranh trong nội bộ ngành tạo ra gì?",
            "back": "Giá trị thị trường"
          },
          {
            "id": "pec_fc04_2",
            "front": "Cạnh tranh giữa các ngành tạo ra gì?",
            "back": "Lợi nhuận bình quân và giá cả sản xuất"
          },
          {
            "id": "pec_fc04_3",
            "front": "Ba nguyên nhân hình thành độc quyền",
            "back": "Lực lượng sản xuất phát triển; cạnh tranh; khủng hoảng và tín dụng"
          },
          {
            "id": "pec_fc04_4",
            "front": "Giá cả độc quyền gồm gì?",
            "back": "Chi phí sản xuất cộng lợi nhuận độc quyền"
          },
          {
            "id": "pec_fc04_5",
            "front": "Tư bản tài chính là gì?",
            "back": "Sự hợp nhất tư bản ngân hàng và tư bản công nghiệp độc quyền"
          },
          {
            "id": "pec_fc04_6",
            "front": "Hai hình thức xuất khẩu tư bản",
            "back": "Đầu tư trực tiếp và đầu tư gián tiếp"
          },
          {
            "id": "pec_fc04_7",
            "front": "Bốn hình thức tổ chức độc quyền",
            "back": "Các-ten, xanh-đi-ca, tờ-rớt, công-xoóc-xi-om"
          },
          {
            "id": "pec_fc04_8",
            "front": "Mâu thuẫn cơ bản của chủ nghĩa tư bản",
            "back": "Lực lượng sản xuất xã hội hóa cao mâu thuẫn với chiếm hữu tư nhân tư liệu sản xuất"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i04_quiz",
      "moduleId": "pec_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 4: Cạnh tranh và độc quyền (8 câu • 12 phút)",
      "summary": "Kiểm tra cạnh tranh, độc quyền, năm đặc điểm và độc quyền nhà nước.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "pec_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Cạnh tranh trong nội bộ ngành dẫn đến hình thành cái gì?",
            "options": [
              {
                "id": "a",
                "text": "Lợi nhuận bình quân"
              },
              {
                "id": "b",
                "text": "Địa tô tuyệt đối"
              },
              {
                "id": "c",
                "text": "Tư bản tài chính"
              },
              {
                "id": "d",
                "text": "Giá trị thị trường"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lợi nhuận bình quân là kết quả của cạnh tranh giữa các ngành.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "pec_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Tư bản tài chính hình thành từ sự hợp nhất nào?",
            "options": [
              {
                "id": "a",
                "text": "Đất đai và lao động"
              },
              {
                "id": "b",
                "text": "Tư bản độc quyền ngân hàng và tư bản độc quyền công nghiệp"
              },
              {
                "id": "c",
                "text": "Nông nghiệp và du lịch"
              },
              {
                "id": "d",
                "text": "Thuế và ngân sách"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đây là đặc điểm thứ hai trong năm đặc điểm mà V. I. Lênin nêu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "pec_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Hình thức độc quyền nào chỉ thỏa thuận về giá, sản lượng, thị trường, còn sản xuất và bán hàng vẫn riêng?",
            "options": [
              {
                "id": "a",
                "text": "Xanh-đi-ca"
              },
              {
                "id": "b",
                "text": "Tờ-rớt"
              },
              {
                "id": "c",
                "text": "Các-ten"
              },
              {
                "id": "d",
                "text": "Công-xoóc-xi-om"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vì liên kết lỏng nên hình thức này dễ tan vỡ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "pec_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nói độc quyền không thủ tiêu cạnh tranh?",
            "options": [
              {
                "id": "a",
                "text": "Vì các tổ chức độc quyền vẫn đua với nhau và với doanh nghiệp bên ngoài"
              },
              {
                "id": "b",
                "text": "Vì độc quyền chỉ có ở nông thôn"
              },
              {
                "id": "c",
                "text": "Vì luật bắt mọi doanh nghiệp bằng nhau"
              },
              {
                "id": "d",
                "text": "Vì độc quyền không bao giờ có lợi nhuận"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Độc quyền sinh ra từ cạnh tranh và làm cạnh tranh gay gắt hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "pec_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Một tập đoàn nước ngoài mua 100% một nhà máy ở Việt Nam và cử người sang điều hành. Đây là gì?",
            "options": [
              {
                "id": "a",
                "text": "Xuất khẩu hàng hóa"
              },
              {
                "id": "b",
                "text": "Xuất khẩu tư bản, hình thức đầu tư gián tiếp"
              },
              {
                "id": "c",
                "text": "Độc quyền nhà nước"
              },
              {
                "id": "d",
                "text": "Xuất khẩu tư bản, hình thức đầu tư trực tiếp"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nhà đầu tư trực tiếp quản lý, khác với chỉ mua cổ phiếu, trái phiếu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "pec_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Điều gì phân biệt độc quyền nhà nước trong chủ nghĩa tư bản với độc quyền tư nhân?",
            "options": [
              {
                "id": "a",
                "text": "Không còn lợi nhuận"
              },
              {
                "id": "b",
                "text": "Sức mạnh của tổ chức độc quyền kết hợp với sức mạnh của nhà nước tư sản"
              },
              {
                "id": "c",
                "text": "Không có doanh nghiệp lớn"
              },
              {
                "id": "d",
                "text": "Chỉ hoạt động trong nông nghiệp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các hình thức gồm kết hợp nhân sự, sở hữu nhà nước và công cụ điều tiết.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "pec_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Một sàn thương mại điện tử có 40% thị phần buộc người bán không được bán trên sàn khác. Cách nhìn nào đúng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Sàn có dấu hiệu lạm dụng vị trí thống lĩnh, vì đã hạn chế lựa chọn của người bán và cản đối thủ"
              },
              {
                "id": "b",
                "text": "Hợp lý, vì sàn lớn có quyền làm mọi thứ"
              },
              {
                "id": "c",
                "text": "Sàn vi phạm chỉ vì có thị phần lớn"
              },
              {
                "id": "d",
                "text": "Không liên quan đến cạnh tranh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Luật không cấm lớn; luật cấm lạm dụng vị trí thống lĩnh.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "pec_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn tranh luận về việc chia nhỏ các tập đoàn công nghệ và hai bên bắt đầu nói át nhau. Người điều phối nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Chọn bên nói to hơn là bên thắng"
              },
              {
                "id": "b",
                "text": "Kết thúc ngay để tránh mất lòng"
              },
              {
                "id": "c",
                "text": "Cho mỗi bên một lượt có giờ, yêu cầu nêu số liệu, rồi tóm tắt điểm chung và điểm khác"
              },
              {
                "id": "d",
                "text": "Tự quyết định thay cả nhóm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tranh luận tốt cần thời gian công bằng và bằng chứng. Đây là kỹ năng của CLO4.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 4"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i05_socialist-market",
      "moduleId": "pec_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Kinh tế thị trường mà lại định hướng xã hội chủ nghĩa: nghĩa là gì?",
      "summary": "Khái niệm, tính tất yếu và năm đặc trưng của mô hình Việt Nam.",
      "externalUrl": "https://www.youtube.com/watch?v=bxfFRA08eHk",
      "contentText": "> Câu hỏi của bài: **ở Việt Nam, giá xăng lên xuống theo thị trường, nhưng nhà nước vẫn điều tiết; doanh nghiệp tư nhân rất lớn, nhưng vẫn có doanh nghiệp nhà nước. Đây là thị trường nửa vời hay một mô hình có logic riêng?**\n\nHọc xong bài này, bạn giải thích được khái niệm, tính tất yếu và các đặc trưng của kinh tế thị trường định hướng xã hội chủ nghĩa ở Việt Nam *(CLO1, CLO2)*.\n\n## 1. Khái niệm\n\n**Kinh tế thị trường định hướng xã hội chủ nghĩa** là nền kinh tế vận hành theo các quy luật của thị trường, đồng thời góp phần từng bước xác lập một xã hội dân giàu, nước mạnh, dân chủ, công bằng, văn minh; có sự điều tiết của Nhà nước do Đảng Cộng sản Việt Nam lãnh đạo.\n\nNó là sự kết hợp hai điều: **cái chung** của mọi nền kinh tế thị trường (giá cả, cạnh tranh, cung cầu) và **cái riêng** về mục tiêu xã hội.\n\n## 2. Vì sao Việt Nam chọn mô hình này?\n\n1. **Phù hợp quy luật khách quan:** sản xuất hàng hóa đã có đủ điều kiện, nên kinh tế thị trường phát triển là tất yếu.\n2. **Kinh tế thị trường có ưu việt:** nó là phương tiện để phát triển lực lượng sản xuất nhanh và hiệu quả.\n3. **Phù hợp nguyện vọng của nhân dân** về một xã hội giàu mạnh và công bằng.\n\n## 3. Năm đặc trưng\n\n| Đặc trưng | Nội dung |\n| :--- | :--- |\n| **Mục tiêu** | Phát triển lực lượng sản xuất, nâng cao đời sống nhân dân, dân giàu, nước mạnh, dân chủ, công bằng, văn minh |\n| **Sở hữu và thành phần kinh tế** | Nhiều hình thức sở hữu, nhiều thành phần; kinh tế nhà nước giữ vai trò chủ đạo, kinh tế tư nhân là một động lực quan trọng nhất |\n| **Quản lý** | Nhà nước pháp quyền quản lý bằng pháp luật, chiến lược, kế hoạch và công cụ kinh tế, dưới sự lãnh đạo của Đảng |\n| **Phân phối** | Theo kết quả lao động, hiệu quả kinh tế là chủ yếu; theo mức góp vốn và nguồn lực khác; qua an sinh, phúc lợi xã hội |\n| **Tăng trưởng gắn với công bằng xã hội** | Thực hiện công bằng ngay trong từng chính sách, từng giai đoạn, không đợi giàu rồi mới chia |\n\n**Cập nhật 2025 đến 2026.** Hai nghị quyết của Bộ Chính trị làm rõ vai trò của từng khu vực. **Nghị quyết 79-NQ/TW (6/1/2026)** về kinh tế nhà nước tính cả đất đai, tài nguyên, ngân sách, dự trữ quốc gia, doanh nghiệp và đơn vị sự nghiệp công lập, khẳng định vai trò chủ đạo nhưng **bình đẳng trước pháp luật** với các khu vực khác. **Nghị quyết 68-NQ/TW (2025)** đặt mục tiêu đến năm 2030 kinh tế tư nhân đóng góp khoảng 55 đến 58% GDP. Nghị quyết Đại hội XIV (tháng 1/2026) nhấn mạnh cả hai ý này.\n\n> [!EXAMPLE] Ví dụ 1: Chủ đạo khác với chiếm phần lớn\n> **Câu hỏi:** kinh tế tư nhân được đặt mục tiêu hơn một nửa GDP, vậy sao kinh tế nhà nước vẫn \"chủ đạo\"?\n> **Giải thích:** chủ đạo nói về **vai trò**: ổn định vĩ mô, định hướng chiến lược, quốc phòng, an ninh, việc cấp bách mà thị trường không làm. Nó không nói về tỷ trọng.\n> **Hình ảnh dễ nhớ:** trên một con tàu, người cầm lái không phải là người đông nhất, nhưng quyết định hướng đi. Nếu cầm lái không tốt thì cả tàu chịu thiệt, vì vậy khu vực này phải hiệu quả và minh bạch.\n\n> [!EXAMPLE] Ví dụ 2: Nhận ra ba cách phân phối trong một gia đình\n> **Ba:** lương kỹ thuật viên 14 triệu đồng: theo lao động.\n> **Mẹ:** cổ tức 1 triệu đồng: theo vốn góp.\n> **Bà:** trợ cấp hưu trí xã hội: qua an sinh.\n> **Nhận xét:** nhiều hình thức phân phối cùng tồn tại vì nhiều hình thức sở hữu cùng tồn tại.\n\n> Nguồn: [Tạp chí Công Thương, Nghị quyết 79-NQ/TW](https://tapchicongthuong.vn/bo-chinh-tri-ban-hanh-nghi-quyet-ve-phat-trien-kinh-te-nha-nuoc-390350.htm), [LuatVietnam, mục tiêu của Nghị quyết 68-NQ/TW](https://english.luatvietnam.vn/legal-updates/by-2030-the-private-sector-is-expected-to-contribute-approximately-5558-of-gdp-892-101975-article.html), [Nghị quyết Đại hội XIV, Báo điện tử Chính phủ](https://baochinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-102260206211344712.htm)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i05_institutions",
      "moduleId": "pec_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Luật tốt có làm ra tiền không?",
      "summary": "Thể chế kinh tế, vì sao phải hoàn thiện và ba nhóm nhiệm vụ.",
      "externalUrl": "https://www.youtube.com/watch?v=5qKz3VNuftI",
      "contentText": "> Câu hỏi của bài: **hai người cùng có ý tưởng hay. Một người mất 5 ngày để mở công ty, người kia mất 5 tháng xin giấy tờ. Ai có lợi thế, và lợi thế ấy từ đâu ra?**\n\nHọc xong bài này, bạn nêu được các bộ phận của thể chế kinh tế, lý do phải hoàn thiện và những nhiệm vụ chính *(CLO1, CLO2, CLO3)*.\n\n## 1. Thể chế là luật chơi, người chơi và sân chơi\n\n**Thể chế kinh tế** là hệ thống quy tắc, luật pháp, bộ máy quản lý và cơ chế vận hành nhằm điều chỉnh hành vi của các chủ thể và các quan hệ kinh tế. Có thể nhớ bằng ba phần:\n\n- **Luật chơi:** luật, nghị định, quy tắc xã hội được nhà nước thừa nhận.\n- **Người chơi:** cơ quan nhà nước, doanh nghiệp, tổ chức xã hội, người dân.\n- **Cách chơi:** cơ chế cạnh tranh, phân cấp, phối hợp, giám sát, giải trình.\n\n## 2. Vì sao phải hoàn thiện?\n\n1. **Thể chế chưa đồng bộ:** kinh tế thị trường định hướng xã hội chủ nghĩa ở Việt Nam còn mới, luật còn chỗ chồng chéo.\n2. **Hệ thống chưa đầy đủ:** một số loại thị trường như thị trường đất đai, khoa học công nghệ mới hình thành.\n3. **Hiệu lực, hiệu quả chưa cao:** quy định có nhưng thực hiện chưa nghiêm.\n\n> [!EXAMPLE] Ví dụ 1: Tính cái giá của thủ tục chậm\n> **Giả sử:** một xưởng đã vay 2.000 triệu đồng với lãi 9% một năm và thuê mặt bằng 40 triệu đồng một tháng, nhưng phải đợi giấy phép 5 tháng.\n> **Lãi vay:** 2.000 × 9% × 5 : 12 = 75 triệu đồng.\n> **Tiền thuê:** 40 × 5 = 200 triệu đồng.\n> **Tổng:** 275 triệu đồng chưa làm ra sản phẩm nào. Rút ngắn thủ tục còn 1 tháng thì tiết kiệm được 220 triệu đồng.\n\nVậy luật tốt không trực tiếp tạo ra giá trị, nhưng nó giảm lao động và vốn bị lãng phí, và khuyến khích người ta sản xuất. Nghị quyết Đại hội XIV xác định đột phá mạnh mẽ về thể chế phát triển, trong đó thể chế kinh tế là trọng tâm.\n\n## 3. Ba nhóm nhiệm vụ\n\n| Nhóm | Việc cần làm | Dấu hiệu làm tốt |\n| :--- | :--- | :--- |\n| **Sở hữu và thành phần kinh tế** | Bảo vệ quyền sở hữu hợp pháp, quyền tự do kinh doanh; các thành phần bình đẳng | Doanh nghiệp nhỏ tiếp cận được đất và vốn |\n| **Các yếu tố thị trường và các loại thị trường** | Giá cả theo thị trường; phát triển thị trường vốn, lao động, đất đai, công nghệ | Thông tin công khai, giao dịch an toàn |\n| **Tăng trưởng gắn với công bằng; hội nhập; vai trò của Đảng và Nhà nước** | Luật phù hợp cam kết quốc tế; an sinh cho người yếu thế; nâng năng lực bộ máy | Người dân giám sát được |\n\n> [!EXAMPLE] Ví dụ 2: Chẩn đoán một trục trặc\n> **Tình huống:** nông dân làm được cà phê đặc sản nhưng không vay được vốn vì tài sản trên đất chưa có giấy chứng nhận.\n> **Thuộc nhóm nào?** sở hữu (chưa xác lập quyền tài sản rõ) và thị trường vốn.\n> **Hướng gỡ:** cấp giấy nhanh hơn, cho vay theo hợp đồng bao tiêu, hợp tác xã đứng ra bảo lãnh.\n\n> Nguồn: [Nghị quyết Đại hội XIV, Báo điện tử Chính phủ](https://baochinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-102260206211344712.htm)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i05_interests",
      "moduleId": "pec_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Chủ muốn trả ít, thợ muốn nhận nhiều. Làm sao để cùng có lợi?",
      "summary": "Lợi ích kinh tế, các quan hệ lợi ích, nhân tố ảnh hưởng và vai trò của Nhà nước.",
      "externalUrl": "https://www.youtube.com/watch?v=ZvCa9cQrHIo",
      "contentText": "> Câu hỏi của bài: **cuối năm, công nhân muốn thưởng Tết cao, chủ doanh nghiệp muốn giữ tiền mua máy. Ai đúng?**\n\nHọc xong bài này, bạn nhận diện được bản chất của lợi ích kinh tế, phân tích một quan hệ lợi ích và đề xuất cách hài hòa *(CLO2, CLO3, CLO4, CLO5)*.\n\n## 1. Lợi ích kinh tế là gì?\n\n**Lợi ích kinh tế** là lợi ích vật chất thu được khi thực hiện các hoạt động kinh tế của con người. Biểu hiện của nó khác nhau: với chủ doanh nghiệp là lợi nhuận, với người lao động là tiền công, với người cho vay là lợi tức, với chủ đất là địa tô, với Nhà nước là thuế.\n\nNó là **động lực trực tiếp** của hoạt động kinh tế và là cơ sở cho các lợi ích khác như chính trị, văn hóa. Nhưng nếu theo đuổi lợi ích bằng cách trái luật, nó trở thành trở lực cho phát triển.\n\n## 2. Bốn quan hệ lợi ích cơ bản\n\n| Quan hệ | Thống nhất ở đâu? | Mâu thuẫn ở đâu? |\n| :--- | :--- | :--- |\n| Người lao động và người sử dụng lao động | Doanh nghiệp sống được thì có việc và có lương | Chia giá trị mới: lương cao hơn thì lợi nhuận trước mắt thấp hơn |\n| Giữa những người sử dụng lao động | Cùng cần thị trường ổn định, chuỗi cung ứng tốt | Giành khách, giành người giỏi |\n| Giữa những người lao động | Đoàn kết thì thương lượng mạnh hơn | Cạnh tranh việc làm, chấp nhận lương thấp |\n| Cá nhân, nhóm và xã hội | Làm giàu đúng luật thì xã hội cũng giàu | \"Lợi ích nhóm\" lấn át lợi ích chung |\n\n**Bốn nhân tố** ảnh hưởng đến các quan hệ này: trình độ lực lượng sản xuất, địa vị của chủ thể trong hệ thống quan hệ sản xuất, chính sách phân phối thu nhập của nhà nước, và hội nhập kinh tế quốc tế.\n\n> [!EXAMPLE] Ví dụ 1: Giải bài toán thưởng Tết\n> **Giả sử:** xưởng có 40 thợ, lợi nhuận sau thuế 1.200 triệu đồng. Thợ muốn thưởng 20 triệu đồng mỗi người, tức 800 triệu đồng. Máy mới giá 700 triệu đồng.\n> **Vướng:** 800 + 700 = 1.500 triệu đồng, vượt lợi nhuận 300 triệu đồng.\n> **Một cách hài hòa:** thưởng 12 triệu đồng mỗi người (480 triệu), trả trước cho máy 50% (350 triệu), còn 370 triệu dự phòng. Cam kết năm sau chia thêm cho thợ một phần năng suất tăng nhờ máy.\n> **Vì sao ổn?** cả hai bên đều có phần hôm nay và có lý do để làm tốt hơn ngày mai. Không ai \"đúng\" một mình.\n\n## 3. Hai cách thực hiện lợi ích và vai trò của Nhà nước\n\nLợi ích được thực hiện theo **nguyên tắc thị trường** (mua bán, thương lượng) và theo **chính sách của nhà nước cùng vai trò của các tổ chức xã hội**. Chỉ dựa vào thị trường thì người yếu thế dễ thiệt. Vì vậy Nhà nước có bốn việc:\n\n1. Bảo vệ lợi ích hợp pháp, tạo môi trường thuận lợi cho mọi người tìm kiếm lợi ích.\n2. Điều hòa lợi ích giữa cá nhân, doanh nghiệp và xã hội, qua thuế, lương tối thiểu, an sinh.\n3. Kiểm soát, ngăn ngừa các quan hệ lợi ích có hại như buôn lậu, trốn thuế, tham nhũng.\n4. Giải quyết mâu thuẫn bằng đối thoại, thương lượng, hòa giải, tòa án.\n\n> [!TIP] Góc nhìn Việt Nam\n> Nghị định 399/2026/NĐ-CP nâng lương tối thiểu vùng I từ 5.310.000 lên 5.700.000 đồng một tháng và vùng IV từ 3.700.000 lên 4.040.000 đồng, áp dụng từ 1/1/2027. Đây là ví dụ điển hình của việc Nhà nước điều hòa lợi ích. Nếu bạn làm thêm, hãy kiểm tra mức theo giờ: 27.400 đồng ở vùng I và 19.400 đồng ở vùng IV.\n> Nguồn: [VietnamPlus, 3/11/2026](https://www.vietnamplus.vn/tang-luong-toi-thieu-tu-112027-doi-voi-nguoi-lao-dong-lam-viec-theo-hop-dong-post1145923.vnp)\n\n> [!EXAMPLE] Ví dụ 2: Tài xế công nghệ và ứng dụng\n> **Thống nhất:** nhiều chuyến thì cả hai cùng có thu nhập.\n> **Mâu thuẫn:** tỷ lệ chia mỗi chuyến, thuật toán phân chuyến, ai chịu rủi ro tai nạn.\n> **Cách xử lý theo bài học:** công khai cách tính, đối thoại định kỳ qua tổ chức đại diện, luật quy định mức bảo hiểm tối thiểu.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lẫn \"chủ đạo\" với \"chiếm tỷ trọng lớn nhất\":** chủ đạo là vai trò dẫn dắt của kinh tế nhà nước.\n> **Nói phân phối ở Việt Nam chỉ theo lao động:** có nhiều hình thức, trong đó theo kết quả lao động và hiệu quả kinh tế là chủ yếu.\n> **Cho rằng lợi ích cá nhân luôn trái với lợi ích xã hội:** làm giàu đúng luật thì hai lợi ích thống nhất.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Phân loại cách phân phối: (a) học bổng cho sinh viên nghèo; (b) tiền công theo sản phẩm; (c) lãi tiền gửi.\n2. Một địa phương có ba quy định trái nhau về cùng một thủ tục. Đó là vấn đề nào của thể chế?\n3. Vẽ bảng hai cột \"thống nhất\" và \"mâu thuẫn\" cho quan hệ giữa bạn và nơi bạn đang làm thêm (hoặc nơi người thân làm).\n\n*Đáp án: (1) a: qua phúc lợi; b: theo kết quả lao động; c: theo vốn. (2) Thể chế chưa đồng bộ. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Toàn văn Nghị quyết Đại hội XIV, Báo điện tử Chính phủ](https://baochinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-102260206211344712.htm).",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i05_fc",
      "moduleId": "pec_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 5: Kinh tế thị trường và lợi ích (8 thẻ)",
      "summary": "Mô hình kinh tế Việt Nam, thể chế và quan hệ lợi ích.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "pec_fc05_1",
            "front": "Kinh tế thị trường định hướng xã hội chủ nghĩa kết hợp điều gì?",
            "back": "Quy luật thị trường và mục tiêu dân giàu, nước mạnh, dân chủ, công bằng, văn minh"
          },
          {
            "id": "pec_fc05_2",
            "front": "Vai trò của kinh tế nhà nước",
            "back": "Chủ đạo"
          },
          {
            "id": "pec_fc05_3",
            "front": "Vai trò của kinh tế tư nhân theo Nghị quyết Đại hội XIV",
            "back": "Một động lực quan trọng nhất của nền kinh tế"
          },
          {
            "id": "pec_fc05_4",
            "front": "Các hình thức phân phối",
            "back": "Theo lao động và hiệu quả kinh tế, theo vốn góp, qua an sinh và phúc lợi"
          },
          {
            "id": "pec_fc05_5",
            "front": "Ba phần của thể chế kinh tế",
            "back": "Luật chơi, người chơi, cách chơi"
          },
          {
            "id": "pec_fc05_6",
            "front": "Lợi ích kinh tế là gì?",
            "back": "Lợi ích vật chất thu được từ hoạt động kinh tế"
          },
          {
            "id": "pec_fc05_7",
            "front": "Bốn nhân tố ảnh hưởng đến quan hệ lợi ích",
            "back": "Lực lượng sản xuất, địa vị chủ thể, chính sách phân phối, hội nhập"
          },
          {
            "id": "pec_fc05_8",
            "front": "Bốn việc của Nhà nước trong quan hệ lợi ích",
            "back": "Bảo vệ, điều hòa, ngăn ngừa, giải quyết mâu thuẫn"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i05_quiz",
      "moduleId": "pec_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 5: Kinh tế thị trường và lợi ích (8 câu • 12 phút)",
      "summary": "Kiểm tra mô hình kinh tế, thể chế và các quan hệ lợi ích.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "pec_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong nền kinh tế thị trường định hướng xã hội chủ nghĩa ở Việt Nam, thành phần nào giữ vai trò chủ đạo?",
            "options": [
              {
                "id": "a",
                "text": "Kinh tế có vốn đầu tư nước ngoài"
              },
              {
                "id": "b",
                "text": "Kinh tế tập thể"
              },
              {
                "id": "c",
                "text": "Kinh tế hộ gia đình"
              },
              {
                "id": "d",
                "text": "Kinh tế nhà nước"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chủ đạo là vai trò dẫn dắt, không phải tỷ trọng lớn nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "pec_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Thể chế kinh tế gồm những gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ có luật thuế"
              },
              {
                "id": "b",
                "text": "Quy tắc, luật pháp, bộ máy quản lý và cơ chế vận hành"
              },
              {
                "id": "c",
                "text": "Chỉ có doanh nghiệp nhà nước"
              },
              {
                "id": "d",
                "text": "Chỉ có tài nguyên thiên nhiên"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Có thể nhớ bằng luật chơi, người chơi và cách chơi.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "pec_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Lợi ích kinh tế của người cho vay biểu hiện ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Tiền công"
              },
              {
                "id": "b",
                "text": "Địa tô"
              },
              {
                "id": "c",
                "text": "Lợi tức"
              },
              {
                "id": "d",
                "text": "Thuế"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mỗi chủ thể có hình thức lợi ích riêng, gắn với vị trí của họ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "pec_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao thực hiện công bằng xã hội ngay trong từng chính sách được coi là một đặc trưng của mô hình này?",
            "options": [
              {
                "id": "a",
                "text": "Vì mục tiêu là phát triển cho con người, nên không đợi giàu rồi mới lo công bằng"
              },
              {
                "id": "b",
                "text": "Vì tăng trưởng không quan trọng"
              },
              {
                "id": "c",
                "text": "Vì mọi người phải có thu nhập bằng nhau"
              },
              {
                "id": "d",
                "text": "Vì thị trường tự bảo đảm công bằng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Công bằng không phải là cào bằng, mà là cơ hội và phân phối hợp lý.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "pec_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Quan hệ giữa người lao động và người sử dụng lao động là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ có mâu thuẫn"
              },
              {
                "id": "b",
                "text": "Chỉ có thống nhất"
              },
              {
                "id": "c",
                "text": "Không liên quan"
              },
              {
                "id": "d",
                "text": "Vừa thống nhất vừa mâu thuẫn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Họ cùng cần doanh nghiệp tồn tại, nhưng chia nhau phần giá trị mới.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "pec_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Nâng lương tối thiểu vùng thể hiện vai trò nào của Nhà nước trong quan hệ lợi ích?",
            "options": [
              {
                "id": "a",
                "text": "Thay thị trường quyết định mọi mức lương"
              },
              {
                "id": "b",
                "text": "Điều hòa lợi ích giữa người lao động, doanh nghiệp và xã hội"
              },
              {
                "id": "c",
                "text": "Xóa bỏ lợi nhuận"
              },
              {
                "id": "d",
                "text": "Tăng thu ngân sách"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhà nước đặt mức sàn; phần cao hơn vẫn do hai bên thương lượng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "pec_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Công nhân phản đối doanh nghiệp đổi ca đột ngột, hai bên căng thẳng. Bước nào nên làm trước?",
            "options": [
              {
                "id": "a",
                "text": "Tổ chức đối thoại có công đoàn, nêu rõ lý do, thiệt hại của mỗi bên và phương án thử trong một tháng"
              },
              {
                "id": "b",
                "text": "Sa thải người phản đối"
              },
              {
                "id": "c",
                "text": "Nghỉ việc đồng loạt không báo trước"
              },
              {
                "id": "d",
                "text": "Im lặng chờ qua chuyện"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đối thoại, thương lượng là cách giải quyết mâu thuẫn lợi ích đầu tiên, ít tốn kém nhất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "pec_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn mở cửa hàng trực tuyến và có người chỉ cách không xuất hóa đơn để trốn thuế. Cách ứng xử nào đúng với quan điểm về lợi ích hợp pháp?",
            "options": [
              {
                "id": "a",
                "text": "Làm theo vì ai cũng làm"
              },
              {
                "id": "b",
                "text": "Làm theo nhưng giữ bí mật"
              },
              {
                "id": "c",
                "text": "Từ chối, kê khai đúng và tìm cách giảm chi phí hợp pháp"
              },
              {
                "id": "d",
                "text": "Chỉ kê khai một nửa"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trốn thuế làm hại lợi ích chung và cạnh tranh không lành mạnh với người làm đúng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 5"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i05_essay",
      "moduleId": "pec_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, cá nhân (20%): Tự luận về một quan hệ lợi ích kinh tế",
      "summary": "Tuần 4 đến 5: bài viết 900 đến 1.200 từ, có số liệu, ý kiến khác và một đề xuất.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để hỏi nghĩa khái niệm, tìm ý phản biện và kiểm tra chính tả. Bạn không được dùng AI để viết bài, tạo số liệu hoặc câu trích. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nLàm cá nhân, tuần 4 đến tuần 5, dài 900 đến 1.200 từ. Phân tích một quan hệ lợi ích kinh tế có thật ở Việt Nam và đề xuất một cách làm hài hòa hơn *(CLO1, CLO2, CLO3, CLO5)*:\n\n1. **Chọn một trong bốn đề tài:** (a) người lao động và người sử dụng lao động trong một ngành bạn biết; (b) người bán nhỏ hoặc tài xế và nền tảng số lớn; (c) doanh nghiệp trong nước và doanh nghiệp có vốn đầu tư nước ngoài trong một chuỗi cung ứng; (d) người thuê và người cho thuê mặt bằng, nhà ở.\n2. **Mở bài (khoảng 150 từ):** nêu quan hệ ấy bằng một số liệu có nguồn và năm.\n3. **Cơ sở lý luận (khoảng 300 từ):** trình bày đúng hai khái niệm hoặc quy luật của môn học, bằng lời của bạn.\n4. **Phân tích (khoảng 400 từ):** hai bên thống nhất ở đâu, mâu thuẫn ở đâu, ai mạnh hơn và vì sao.\n5. **Ý kiến khác (khoảng 100 từ):** nêu công bằng cách nhìn của bên bạn không đồng tình rồi trả lời.\n6. **Đề xuất (khoảng 150 từ):** một việc cụ thể cho nhà nước hoặc doanh nghiệp và một việc bạn làm được. Kèm ít nhất ba nguồn, trong đó có giáo trình và một văn bản hoặc số liệu chính thức.\n\n**Trước khi nộp, hãy tự kiểm tra:** số liệu nào cũng có năm và nguồn chưa, khái niệm có đúng giáo trình không, bạn đã nói công bằng về cả hai bên chưa?\n\n**Cách nộp:** dán đường dẫn đến tài liệu (cho phép xem) hoặc tải tệp lên. Không ghi tên thật của người khác nếu chưa được đồng ý.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Nắm vững lý luận (CLO1)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Hai khái niệm hoặc quy luật đúng giáo trình, diễn đạt bằng lời của mình."
          },
          {
            "criterion": "Phân tích quan hệ lợi ích (CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Quan hệ cụ thể, số liệu có năm và nguồn, chỉ ra chỗ thống nhất, chỗ mâu thuẫn và nguyên nhân."
          },
          {
            "criterion": "Đề xuất giải pháp (CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Trình bày công bằng ý kiến khác; giải pháp làm được, tính đến cả hai bên."
          },
          {
            "criterion": "Trách nhiệm và trung thực (CLO5)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ nguồn, ghi rõ phần có AI hỗ trợ, ngôn từ tôn trọng, đúng hạn."
          }
        ]
      },
      "estimatedMinutes": 240,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i06_revolutions",
      "moduleId": "pec_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Máy hơi nước, điện, máy tính, rồi đến AI: điều gì lặp lại?",
      "summary": "Bốn cuộc cách mạng công nghiệp, vai trò của chúng và các mô hình công nghiệp hóa.",
      "externalUrl": "https://www.youtube.com/watch?v=ef2JUfpd5es",
      "contentText": "> Câu hỏi của bài: **mỗi lần có máy mới, người ta lại lo mất việc. Lần này với AI có gì khác không?**\n\nHọc xong bài này, bạn kể được bốn cuộc cách mạng công nghiệp, nêu vai trò của chúng với lực lượng sản xuất, quan hệ sản xuất và so sánh ba mô hình công nghiệp hóa *(CLO1, CLO2)*.\n\n## 1. Bốn cuộc cách mạng\n\n**Cách mạng công nghiệp** là bước phát triển nhảy vọt về chất của tư liệu lao động, dựa trên những phát minh đột phá, kéo theo thay đổi về phân công lao động xã hội và năng suất.\n\n| Lần | Thời gian | Dấu ấn kỹ thuật | Thay đổi chính |\n| :---: | :--- | :--- | :--- |\n| 1 | Giữa thế kỷ XVIII đến giữa thế kỷ XIX, bắt đầu ở Anh | Máy hơi nước, máy dệt | Từ lao động thủ công sang máy móc: **cơ khí hóa** |\n| 2 | Nửa cuối thế kỷ XIX đến đầu thế kỷ XX | Điện, động cơ đốt trong, dây chuyền | Sản xuất hàng loạt, **điện khí hóa** |\n| 3 | Từ khoảng đầu thập niên 60 đến cuối thế kỷ XX | Máy tính, Internet, điện tử | **Tự động hóa**, thông tin số |\n| 4 | Khái niệm được nêu từ năm 2011 ở Đức | AI, Internet vạn vật, dữ liệu lớn, in 3D | Kết nối thế giới thực với thế giới số |\n\n**Ba vai trò lặp lại qua cả bốn lần:** thúc đẩy lực lượng sản xuất; hoàn thiện quan hệ sản xuất (sở hữu, tổ chức, phân phối thay đổi theo); đổi mới cách quản trị của nhà nước và doanh nghiệp.\n\n> [!EXAMPLE] Ví dụ 1: Một nhân viên trực tổng đài trước AI\n> **Tình huống:** công ty dùng trợ lý AI trả lời 60% câu hỏi đơn giản. Trước đây 50 nhân viên trả lời 5.000 câu mỗi ngày.\n> **Tính:** còn 2.000 câu cho người. Với năng suất cũ (100 câu mỗi người) chỉ cần 20 người.\n> **Hai kịch bản:** cắt 30 người, hoặc giữ lại và đào tạo họ xử lý ca khó, chăm sóc khách, kiểm tra câu trả lời của AI.\n> **Bài học:** kỹ thuật cho biết điều gì có thể, còn quan hệ sản xuất quyết định ai được hưởng. Đó cũng là điều lặp lại từ thời máy dệt.\n\n## 2. Ba con đường công nghiệp hóa\n\n| Mô hình | Cách làm | Điều cần rút ra |\n| :--- | :--- | :--- |\n| **Cổ điển** (Anh, thế kỷ XVIII) | Bắt đầu từ công nghiệp nhẹ, vốn lấy từ bóc lột lao động và thuộc địa, kéo dài 60 đến 80 năm | Phát triển nhưng mâu thuẫn xã hội gay gắt |\n| **Liên Xô (cũ)** | Ưu tiên công nghiệp nặng, kế hoạch hóa tập trung | Nhanh trong thời gian ngắn, nhưng chậm đổi mới về sau |\n| **Nhật Bản và các nước công nghiệp mới** | Đi tắt, hướng ra xuất khẩu, tiếp thu công nghệ, trong khoảng 20 đến 30 năm | Kết hợp nội lực và ngoại lực; gợi ý tốt cho nước đi sau |\n\n> [!EXAMPLE] Ví dụ 2: Đi sau có lợi thế gì?\n> **Nước đi trước:** dựng mạng điện thoại cố định khắp nơi rồi mới có di động.\n> **Nước đi sau:** nhiều gia đình bỏ qua điện thoại bàn, dùng thẳng điện thoại thông minh và ví điện tử.\n> **Điều kiện:** đi tắt chỉ thành công khi có người biết dùng, biết sửa và biết cải tiến công nghệ. Không có con người thì chỉ là mua máy về.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i06_industrialization",
      "moduleId": "pec_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Việt Nam cần thêm nhà máy hay cần thêm người giỏi?",
      "summary": "Công nghiệp hóa, hiện đại hóa ở Việt Nam: khái niệm, tính tất yếu, nội dung và thích ứng với công nghệ mới.",
      "externalUrl": "https://www.youtube.com/watch?v=GDq05PCqp4k",
      "contentText": "> Câu hỏi của bài: **Việt Nam lắp ráp rất nhiều điện thoại, nhưng phần lớn linh kiện phải nhập. Như vậy đã là nước công nghiệp chưa?**\n\nHọc xong bài này, bạn nêu được khái niệm, lý do và nội dung của công nghiệp hóa, hiện đại hóa ở Việt Nam, đọc được một vài chỉ tiêu đo mức độ tiến bộ *(CLO1, CLO3)*.\n\n## 1. Khái niệm và lý do\n\n**Công nghiệp hóa, hiện đại hóa** là quá trình chuyển đổi căn bản, toàn diện các hoạt động sản xuất, kinh doanh, dịch vụ và quản lý từ dùng lao động thủ công là chính sang dùng phổ biến lao động với công nghệ, phương tiện, phương pháp tiên tiến, để tạo ra năng suất lao động xã hội cao.\n\nCó hai lý do chính. Một là quy luật chung: nước nào muốn có nền sản xuất lớn đều phải trải qua. Hai là với Việt Nam, nó xây dựng **cơ sở vật chất - kỹ thuật** cho chủ nghĩa xã hội, củng cố liên minh công nhân, nông dân, trí thức và tăng năng lực quốc phòng.\n\n## 2. Đang ở đâu, muốn tới đâu?\n\n| Chỉ tiêu | Hiện nay | Mục tiêu đến năm 2030 |\n| :--- | :--- | :--- |\n| GDP bình quân đầu người | 5.026 USD (2025) | Khoảng 8.500 USD |\n| Năng suất lao động | 245,0 triệu đồng một lao động, tăng 6,83% (2025) | Tăng khoảng 8,5% một năm |\n| Công nghiệp chế biến, chế tạo | Đóng góp 33,85% tăng trưởng chín tháng năm 2026 | Khoảng 28% GDP |\n| Lao động có bằng, chứng chỉ | 30,4% (quý III/2026) | 35 đến 40% |\n\n> [!EXAMPLE] Ví dụ 1: Đọc bảng để trả lời câu hỏi đầu bài\n> **Quan sát 1:** trong bảng, chỉ có khoảng 3 trên 10 lao động có bằng hoặc chứng chỉ.\n> **Quan sát 2:** mục tiêu năng suất tăng 8,5% một năm, cao hơn mức 6,83% của năm 2025.\n> **Suy luận:** xây thêm nhà máy mà giữ nguyên kỹ năng thì khó đạt. Cần cả hai, nhưng con người là điểm nghẽn rõ hơn.\n> **Vậy lắp ráp điện thoại:** là một bước, chưa phải đích. Đích là làm được phần có nhiều giá trị mới: thiết kế, linh kiện, phần mềm.\n\n## 3. Nội dung và cách thích ứng\n\n1. **Tạo điều kiện để chuyển từ sản xuất lạc hậu sang sản xuất tiến bộ:** thể chế, vốn, con người, hội nhập.\n2. **Ứng dụng khoa học, công nghệ hiện đại**, cả trong nông nghiệp và dịch vụ, không chỉ trong nhà máy.\n3. **Chuyển đổi cơ cấu kinh tế** theo hướng hiện đại: giảm tỷ trọng nông nghiệp, tăng công nghiệp và dịch vụ, nâng hiệu quả từng ngành.\n4. **Hoàn thiện quan hệ sản xuất** cho phù hợp với lực lượng sản xuất.\n5. **Thích ứng với cách mạng công nghiệp lần thứ tư:** đổi mới sáng tạo, hạ tầng số, chuyển đổi số trong nhà nước và doanh nghiệp, học tập suốt đời.\n\nNghị quyết Đại hội XIV xác lập mô hình tăng trưởng mới, lấy khoa học, công nghệ, đổi mới sáng tạo và chuyển đổi số làm động lực chính. Mục tiêu đến năm 2030 là kinh tế số đạt khoảng 30% GDP.\n\n> [!EXAMPLE] Ví dụ 2: Hiện đại hóa một vườn cà phê\n> **Trước:** tưới tràn, bán cà phê nhân thô qua thương lái.\n> **Sau:** cảm biến độ ẩm, tưới nhỏ giọt, hợp tác xã rang xay và bán trực tuyến, có mã truy xuất nguồn gốc.\n> **Đọc theo bài:** công nghệ mới (nội dung 2), giá trị mới cao hơn nhờ chế biến (nội dung 3), hợp tác xã là quan hệ sản xuất phù hợp hơn (nội dung 4).\n\n> Nguồn: [VOV, GDP năm 2025](https://vov.vn/kinh-te/gdp-nam-2025-tang-802-gdp-binh-quan-dau-nguoi-dat-5026-usdnguoinam-post1258992.vov), [Cục Thống kê, GDP 9 tháng năm 2026](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/10/tang-truong-gdp-quy-iii-va-9-thang-nam-2026-ba-dong-luc-tao-da-cho-muc-tieu-tang-truong-cao/), [Cục Thống kê, lao động việc làm 9 tháng năm 2026](https://www.nso.gov.vn/tin-tuc-thong-ke/2026/10/thong-cao-bao-chi-ve-tinh-hinh-lao-dong-viec-lam-quy-iii-va-9-thang-nam-2026/), [Nghị quyết Đại hội XIV, Báo điện tử Chính phủ](https://baochinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-102260206211344712.htm)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i06_integration",
      "moduleId": "pec_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Mở cửa thì được gì, mất gì?",
      "summary": "Hội nhập kinh tế quốc tế: lý do, mức độ, hình thức và tác động hai mặt.",
      "externalUrl": "https://www.youtube.com/watch?v=MZlNykelNcc",
      "contentText": "> Câu hỏi của bài: **nhờ hiệp định thương mại, táo nhập rẻ hơn và cá tra bán ra nhiều hơn. Người trồng mận Mộc Châu nên vui hay nên lo?**\n\nHọc xong bài này, bạn giải thích được vì sao phải hội nhập, xếp được các mức độ hội nhập và phân tích tác động hai mặt lên một nhóm người cụ thể *(CLO2, CLO3)*.\n\n## 1. Vì sao phải hội nhập?\n\n**Hội nhập kinh tế quốc tế** của một quốc gia là quá trình gắn kết nền kinh tế của mình với nền kinh tế thế giới, dựa trên sự chia sẻ lợi ích và tuân thủ các chuẩn mực quốc tế chung. Nó tất yếu vì hai lẽ: xu thế toàn cầu hóa, và vì đây là cách phổ biến để các nước đang phát triển tiếp cận vốn, công nghệ, thị trường.\n\n| Mức độ (từ thấp đến cao) | Điểm chính |\n| :--- | :--- |\n| 1. Thỏa thuận thương mại ưu đãi | Giảm thuế cho nhau một số hàng |\n| 2. Khu vực mậu dịch tự do (FTA) | Bỏ phần lớn thuế quan giữa các thành viên |\n| 3. Liên minh thuế quan | Thêm biểu thuế chung với bên ngoài |\n| 4. Thị trường chung | Thêm tự do di chuyển vốn và lao động |\n| 5. Liên minh kinh tế - tiền tệ | Thêm chính sách và đồng tiền chung |\n\nHình thức hội nhập gồm ngoại thương, đầu tư quốc tế, hợp tác quốc tế và dịch vụ thu ngoại tệ như du lịch.\n\n**Việt Nam đang ở đâu?** Tính đến tháng 8/2026, Việt Nam có 17 FTA đang có hiệu lực. Hiệp định với khối EFTA được ký ngày 18/10/2026 là FTA thứ 18, dự kiến thực thi từ đầu năm 2027. Tổng kim ngạch xuất nhập khẩu hàng hóa cả năm 2026 được Cục Thống kê ước tính vượt 1.265 tỷ USD.\n\n## 2. Tác động hai mặt\n\n| Tích cực | Tiêu cực |\n| :--- | :--- |\n| Mở rộng thị trường, thu hút vốn và công nghệ | Cạnh tranh gay gắt, có doanh nghiệp và ngành gặp khó, thậm chí phá sản |\n| Nâng chất lượng nguồn nhân lực | Phụ thuộc vào thị trường ngoài, dễ tổn thương trước biến động |\n| Thúc đẩy cải cách thể chế | Lợi ích phân phối không đều, tăng khoảng cách giàu nghèo |\n| Giao lưu văn hóa, củng cố an ninh nhờ đan xen lợi ích | Nguy cơ thành bãi thải công nghệ, ô nhiễm; thách thức với bản sắc và chủ quyền |\n\n> [!EXAMPLE] Ví dụ 1: Người trồng mận Mộc Châu\n> **Mất:** khách có thêm lựa chọn là táo, nho nhập giá rẻ; mận không ngon sẽ khó bán.\n> **Được:** phân bón, máy đóng gói nhập rẻ hơn; có thể xuất khẩu mận sấy nếu đạt chuẩn.\n> **Điều quyết định:** có làm được chuẩn an toàn và truy xuất nguồn gốc hay không, có liên kết thành hợp tác xã hay không.\n> **Trả lời:** vừa vui vừa lo. Hội nhập là cơ hội cho người chuẩn bị, và chính sách phải giúp người chưa kịp chuẩn bị.\n\n> [!EXAMPLE] Ví dụ 2: Ai thu lợi từ xuất khẩu?\n> **Số liệu chín tháng năm 2026:** xuất khẩu 434,30 tỷ USD, trong đó khu vực FDI 350,41 tỷ USD (80,7%), khu vực trong nước 83,89 tỷ USD (19,3%).\n> **Cán cân:** khu vực FDI xuất siêu 14,86 tỷ USD, khu vực trong nước nhập siêu 34,28 tỷ USD.\n> **Nhận xét:** hội nhập đang rất mạnh, nhưng năng lực của doanh nghiệp trong nước là chỗ cần nâng. Đây là lý do của bài tiếp theo.\n\n> Nguồn: [Báo Công Thương, 3/9/2026](https://congthuong.vn/cong-thuong-viet-nam-trong-buc-tranh-toan-cau-dau-nam-2026-bai-4-muoi-bay-canh-cua-471369.html), [Báo Công Thương, 22/12/2026](https://congthuong.vn/hoi-nhap-nam-2026-lam-duoc-nhieu-viec-chua-tung-co-486074.html), [Cục Thống kê, báo cáo 9 tháng năm 2026](https://www.nso.gov.vn/bai-top/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i06_self-reliance",
      "moduleId": "pec_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Hội nhập sâu mà vẫn tự chủ, có mâu thuẫn không?",
      "summary": "Phương hướng nâng cao hiệu quả hội nhập và xây dựng nền kinh tế độc lập, tự chủ.",
      "externalUrl": "https://www.youtube.com/watch?v=RPdeeMG2Oyo",
      "contentText": "> Câu hỏi của bài: **một xưởng may bán 90% hàng cho một khách nước ngoài duy nhất. Xưởng ấy đang thành công hay đang mong manh?**\n\nHọc xong bài này, bạn đánh giá được mức độ phụ thuộc, nêu các phương hướng hội nhập và cách xây dựng nền kinh tế độc lập, tự chủ *(CLO2, CLO3, CLO5)*.\n\n## 1. Độc lập, tự chủ không phải là đóng cửa\n\n**Nền kinh tế độc lập, tự chủ** là nền kinh tế không bị lệ thuộc vào nước khác, tổ chức khác về đường lối, chính sách phát triển, và không bị dùng các điều kiện kinh tế để áp đặt, khống chế. Nó không phải là tự làm lấy mọi thứ. Độc lập, tự chủ giúp hội nhập có lợi; hội nhập hiệu quả lại tạo sức mạnh để tự chủ hơn.\n\n> [!EXAMPLE] Ví dụ 1: Đo sự phụ thuộc của xưởng may\n> **Giả sử:** doanh thu 10 tỷ đồng, khách A chiếm 90%. Khách A giảm đơn 30%.\n> **Thiệt hại:** 10 × 90% × 30% = 2,7 tỷ đồng, tức 27% doanh thu.\n> **Nếu khách A chỉ chiếm 35%:** thiệt hại là 1,05 tỷ đồng, tức 10,5%.\n> **Kết luận:** xưởng vừa thành công vừa mong manh. Đa dạng hóa khách hàng là cách tự chủ của một doanh nghiệp, cũng như đa dạng hóa thị trường với một quốc gia.\n\n## 2. Sáu phương hướng hội nhập hiệu quả\n\n1. Nhận thức đúng về thời cơ và thách thức.\n2. Có chiến lược và lộ trình phù hợp với năng lực của mình.\n3. Tích cực, chủ động tham gia và thực hiện đầy đủ cam kết quốc tế.\n4. Hoàn thiện thể chế và luật pháp.\n5. Nâng cao năng lực cạnh tranh của nền kinh tế và doanh nghiệp.\n6. Xây dựng nền kinh tế độc lập, tự chủ.\n\n> [!EXAMPLE] Ví dụ 2: Một công ty nông sản chuẩn bị xuất sang châu Âu\n> **Bước 1:** đọc quy tắc xuất xứ, vì không đáp ứng thì không được hưởng thuế ưu đãi.\n> **Bước 2:** kiểm tra dư lượng thuốc bảo vệ thực vật và truy xuất nguồn gốc.\n> **Bước 3:** thử lô nhỏ, tính đủ chi phí vận chuyển và chứng nhận.\n> **Bước 4:** giữ ít nhất hai thị trường để không lệ thuộc một nơi.\n> **Ứng với phương hướng nào?** bước 1 và 2 là thực hiện cam kết; bước 3 là năng lực cạnh tranh; bước 4 là tự chủ.\n\n## 3. Còn bạn thì sao?\n\nMột sinh viên cũng hội nhập và tự chủ được: giỏi một nghề, dùng được ngoại ngữ, hiểu luật lao động, làm việc tử tế và biết đặt câu hỏi về lợi ích của các bên. Đó là cách đưa kinh tế chính trị ra khỏi trang sách. Bạn hãy chọn một việc làm trong tháng này, chẳng hạn đọc hợp đồng lao động trước khi ký, hoặc thử mua hàng của một doanh nghiệp nhỏ trong nước và góp ý thật.\n\n> [!TIP] Góc nhìn Việt Nam\n> Năm 2026, xuất khẩu của Việt Nam vừa phát triển vừa được đa dạng hóa: tính đến hết tháng 11, xuất khẩu sang khối MERCOSUR tăng 36,1%, sang Mexico tăng 47,5%. Nhưng Hoa Kỳ vẫn là thị trường lớn nhất, đạt 140,0 tỷ USD trong chín tháng, tức gần một phần ba tổng xuất khẩu. Hãy tự hỏi: nếu bạn là người làm chính sách, bạn sẽ ưu tiên giữ thị trường lớn hay mở thêm thị trường mới?\n> Nguồn: [Báo Công Thương, 22/12/2026](https://congthuong.vn/hoi-nhap-nam-2026-lam-duoc-nhieu-viec-chua-tung-co-486074.html)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Đồng nhất công nghiệp hóa với xây nhà máy:** đó là sự chuyển đổi toàn diện cả sản xuất, dịch vụ và quản lý.\n> **Lẫn FTA với liên minh thuế quan:** liên minh thuế quan có thêm biểu thuế chung với bên ngoài.\n> **Hiểu độc lập, tự chủ là tự cung tự cấp:** tự chủ là không bị lệ thuộc và áp đặt, vẫn mở cửa buôn bán.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Ghép mỗi cuộc cách mạng công nghiệp với một dấu ấn: máy hơi nước, dây chuyền điện, máy tính, AI.\n2. Sáu nước bỏ thuế quan với nhau và áp cùng một biểu thuế với bên ngoài, nhưng lao động chưa được tự do di chuyển. Đó là mức hội nhập nào?\n3. Một doanh nghiệp có 60% doanh thu từ thị trường X. X giảm nhập 20%. Doanh thu giảm bao nhiêu phần trăm?\n4. Chọn một mặt hàng ở quê bạn, viết một cơ hội, một thách thức khi hội nhập và một việc nên làm.\n\n*Đáp án: (1) Lần 1, 2, 3, 4 theo thứ tự. (2) Liên minh thuế quan. (3) 12%, vì 60% × 20%. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Cục Thống kê, báo cáo kinh tế - xã hội 9 tháng năm 2026](https://www.nso.gov.vn/bai-top/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i06_fc",
      "moduleId": "pec_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 6: Công nghiệp hóa và hội nhập (7 thẻ)",
      "summary": "Cách mạng công nghiệp, công nghiệp hóa, hội nhập và tự chủ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "pec_fc06_1",
            "front": "Dấu ấn của bốn cuộc cách mạng công nghiệp",
            "back": "Cơ khí hóa; điện khí hóa; tự động hóa; kết nối thực và số"
          },
          {
            "id": "pec_fc06_2",
            "front": "Ba vai trò của cách mạng công nghiệp",
            "back": "Thúc đẩy lực lượng sản xuất; hoàn thiện quan hệ sản xuất; đổi mới quản trị"
          },
          {
            "id": "pec_fc06_3",
            "front": "Ba mô hình công nghiệp hóa",
            "back": "Cổ điển; Liên Xô (cũ); Nhật Bản và các nước công nghiệp mới"
          },
          {
            "id": "pec_fc06_4",
            "front": "Công nghiệp hóa, hiện đại hóa hướng tới điều gì?",
            "back": "Năng suất lao động xã hội cao nhờ công nghệ, phương tiện, phương pháp tiên tiến"
          },
          {
            "id": "pec_fc06_5",
            "front": "Năm mức độ hội nhập kinh tế",
            "back": "Ưu đãi thương mại, FTA, liên minh thuế quan, thị trường chung, liên minh kinh tế - tiền tệ"
          },
          {
            "id": "pec_fc06_6",
            "front": "Một tác động tiêu cực của hội nhập",
            "back": "Phụ thuộc vào thị trường ngoài, dễ tổn thương trước biến động"
          },
          {
            "id": "pec_fc06_7",
            "front": "Nền kinh tế độc lập, tự chủ là gì?",
            "back": "Không bị lệ thuộc về đường lối, chính sách và không bị áp đặt bằng điều kiện kinh tế"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i06_quiz",
      "moduleId": "pec_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 6: Công nghiệp hóa và hội nhập (8 câu • 12 phút)",
      "summary": "Kiểm tra cách mạng công nghiệp, công nghiệp hóa, hội nhập và tự chủ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "pec_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Dấu ấn của cuộc cách mạng công nghiệp lần thứ nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Máy tính"
              },
              {
                "id": "b",
                "text": "Trí tuệ nhân tạo"
              },
              {
                "id": "c",
                "text": "Điện và dây chuyền"
              },
              {
                "id": "d",
                "text": "Máy hơi nước và cơ khí hóa"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nó khởi đầu ở nước Anh vào giữa thế kỷ XVIII.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "pec_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Mức độ hội nhập nào bỏ phần lớn thuế quan giữa các thành viên nhưng chưa có biểu thuế chung với bên ngoài?",
            "options": [
              {
                "id": "a",
                "text": "Liên minh thuế quan"
              },
              {
                "id": "b",
                "text": "Khu vực mậu dịch tự do"
              },
              {
                "id": "c",
                "text": "Thị trường chung"
              },
              {
                "id": "d",
                "text": "Liên minh kinh tế - tiền tệ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mỗi thành viên vẫn giữ biểu thuế riêng với nước ngoài khối.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "pec_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Mục đích cuối cùng về kinh tế của công nghiệp hóa, hiện đại hóa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Có nhiều ống khói"
              },
              {
                "id": "b",
                "text": "Bỏ hẳn nông nghiệp"
              },
              {
                "id": "c",
                "text": "Tạo ra năng suất lao động xã hội cao"
              },
              {
                "id": "d",
                "text": "Nhập nhiều máy móc nhất có thể"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Máy móc là phương tiện, năng suất mới là đích.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "pec_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nói hội nhập làm tăng nguy cơ dễ tổn thương của nền kinh tế?",
            "options": [
              {
                "id": "a",
                "text": "Vì biến động ở thị trường ngoài truyền nhanh vào trong nước"
              },
              {
                "id": "b",
                "text": "Vì không còn ai mua hàng"
              },
              {
                "id": "c",
                "text": "Vì hội nhập cấm sản xuất trong nước"
              },
              {
                "id": "d",
                "text": "Vì thuế quan luôn tăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Càng phụ thuộc vào ít thị trường thì cú sốc càng mạnh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "pec_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Ý nào diễn tả đúng quan hệ giữa độc lập, tự chủ và hội nhập?",
            "options": [
              {
                "id": "a",
                "text": "Chọn một trong hai"
              },
              {
                "id": "b",
                "text": "Tự chủ là không mua bán với nước ngoài"
              },
              {
                "id": "c",
                "text": "Hội nhập thì không cần tự chủ"
              },
              {
                "id": "d",
                "text": "Hai bên hỗ trợ nhau: tự chủ giúp hội nhập có lợi, hội nhập hiệu quả tăng sức tự chủ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đây là cách hiểu ở Bài 6.4.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "pec_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Khu vực FDI chiếm khoảng 80,7% xuất khẩu của Việt Nam. Con số này gợi ý điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Doanh nghiệp trong nước không xuất khẩu gì"
              },
              {
                "id": "b",
                "text": "Cần nâng năng lực doanh nghiệp trong nước và liên kết của họ với khu vực FDI"
              },
              {
                "id": "c",
                "text": "Nên dừng mọi đầu tư nước ngoài"
              },
              {
                "id": "d",
                "text": "Xuất khẩu không còn quan trọng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mục tiêu là biến vốn ngoài thành năng lực trong nước, không phải đóng cửa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "pec_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Công ty bạn bán 80% hàng sang một thị trường, và thị trường ấy vừa áp thuế mới. Phương án nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Rà lại xuất xứ, thương lượng chia sẻ chi phí với khách, đồng thời mở thêm hai thị trường có FTA"
              },
              {
                "id": "b",
                "text": "Ngồi chờ thuế được bỏ"
              },
              {
                "id": "c",
                "text": "Khai sai xuất xứ để tránh thuế"
              },
              {
                "id": "d",
                "text": "Đóng cửa công ty"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phương án này xử lý trước mắt và giảm phụ thuộc về lâu dài, không vi phạm pháp luật.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "pec_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Xưởng bạn thực tập sắp lắp dây chuyền tự động, một số cô chú lớn tuổi lo mất việc. Bạn nên góp ý gì theo tinh thần của môn học?",
            "options": [
              {
                "id": "a",
                "text": "Không lắp máy nữa"
              },
              {
                "id": "b",
                "text": "Giấu tin đến ngày cuối"
              },
              {
                "id": "c",
                "text": "Thông báo sớm, đào tạo lại, chuyển sang việc phù hợp và chia sẻ phần năng suất tăng thêm"
              },
              {
                "id": "d",
                "text": "Cho nghỉ hết người lớn tuổi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tiến bộ kỹ thuật là cần, và lợi ích của người lao động cũng phải được tính đến.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 6"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_polecon_075581",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "pec_i06_final_quiz",
      "moduleId": "pec_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Kinh tế chính trị Mác - Lênin (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "pec_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Ai là người đầu tiên phát hiện tính hai mặt của lao động sản xuất hàng hóa?",
            "options": [
              {
                "id": "a",
                "text": "A. Smith"
              },
              {
                "id": "b",
                "text": "D. Ricardo"
              },
              {
                "id": "c",
                "text": "V. I. Lênin"
              },
              {
                "id": "d",
                "text": "C. Mác"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phát hiện này là chìa khóa để giải thích giá trị và giá trị thặng dư.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Bộ phận tư bản nào tăng thêm giá trị trong quá trình sản xuất?",
            "options": [
              {
                "id": "a",
                "text": "Tư bản bất biến"
              },
              {
                "id": "b",
                "text": "Tư bản khả biến"
              },
              {
                "id": "c",
                "text": "Tư bản cố định"
              },
              {
                "id": "d",
                "text": "Tư bản cho vay"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Vì nó mua sức lao động, hàng hóa duy nhất tạo ra giá trị mới.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Cạnh tranh giữa các ngành dẫn đến hình thành cái gì?",
            "options": [
              {
                "id": "a",
                "text": "Giá trị thị trường"
              },
              {
                "id": "b",
                "text": "Tiền tệ thế giới"
              },
              {
                "id": "c",
                "text": "Lợi nhuận bình quân"
              },
              {
                "id": "d",
                "text": "Lao động cụ thể"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vốn di chuyển cho đến khi tỷ suất lợi nhuận các ngành xấp xỉ nhau.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Hai hình thức xuất khẩu tư bản là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đầu tư trực tiếp và đầu tư gián tiếp"
              },
              {
                "id": "b",
                "text": "Bán lẻ và bán buôn"
              },
              {
                "id": "c",
                "text": "Vay ngắn hạn và dài hạn"
              },
              {
                "id": "d",
                "text": "Du lịch và lao động"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trực tiếp là tự quản lý; gián tiếp là mua chứng khoán, cho vay.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Theo Nghị quyết Đại hội XIV, kinh tế số cần đạt khoảng bao nhiêu GDP vào năm 2030?",
            "options": [
              {
                "id": "a",
                "text": "Khoảng 5%"
              },
              {
                "id": "b",
                "text": "Khoảng 15%"
              },
              {
                "id": "c",
                "text": "Khoảng 90%"
              },
              {
                "id": "d",
                "text": "Khoảng 30%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khoa học, công nghệ, đổi mới sáng tạo và chuyển đổi số là động lực chính của mô hình tăng trưởng mới.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Đối với người lao động, lợi ích kinh tế biểu hiện trực tiếp ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Lợi tức"
              },
              {
                "id": "b",
                "text": "Tiền công, thu nhập"
              },
              {
                "id": "c",
                "text": "Địa tô"
              },
              {
                "id": "d",
                "text": "Thuế"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Người lao động còn quan tâm điều kiện làm việc, nhưng tiền công là biểu hiện trực tiếp nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao kéo dài ngày lao động và tăng năng suất đều có thể làm tăng giá trị thặng dư, nhưng là hai phương pháp khác nhau?",
            "options": [
              {
                "id": "a",
                "text": "Vì một cách tăng thời gian thặng dư bằng ngày dài hơn, cách kia bằng rút ngắn thời gian tất yếu"
              },
              {
                "id": "b",
                "text": "Vì một cách không cần lao động"
              },
              {
                "id": "c",
                "text": "Vì một cách chỉ dùng trong nông nghiệp"
              },
              {
                "id": "d",
                "text": "Vì cả hai đều làm giá trị sức lao động tăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tuyệt đối và tương đối khác nhau ở chỗ này.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Một nước phát hành quá nhiều tiền giấy trong khi hàng hóa không tăng. Điều gì dễ xảy ra?",
            "options": [
              {
                "id": "a",
                "text": "Mọi người giàu lên thật sự"
              },
              {
                "id": "b",
                "text": "Giá trị hàng hóa giảm về 0"
              },
              {
                "id": "c",
                "text": "Giá cả tăng, sức mua của tiền giảm"
              },
              {
                "id": "d",
                "text": "Tiền không còn chức năng nào"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đây là lạm phát, theo quy luật lưu thông tiền tệ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Cấu tạo hữu cơ của tư bản tăng lên phản ánh điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Doanh nghiệp dùng ít máy hơn"
              },
              {
                "id": "b",
                "text": "Lương tăng nhanh hơn giá máy"
              },
              {
                "id": "c",
                "text": "Tư bản không còn được tích lũy"
              },
              {
                "id": "d",
                "text": "Phần máy móc, nguyên liệu tăng nhanh hơn phần tiền công"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nhu cầu lao động vì thế giảm tương đối.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nói lợi tức có nguồn gốc từ giá trị thặng dư?",
            "options": [
              {
                "id": "a",
                "text": "Vì ngân hàng tự in ra lợi tức"
              },
              {
                "id": "b",
                "text": "Vì người đi vay dùng vốn để sản xuất, kinh doanh rồi trích một phần lợi nhuận trả cho người cho vay"
              },
              {
                "id": "c",
                "text": "Vì tiền tự sinh sôi trong két"
              },
              {
                "id": "d",
                "text": "Vì nhà nước tặng cho người gửi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tiền chỉ mang lại lợi tức khi được đưa vào hoạt động tạo ra giá trị.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "\"Kinh tế nhà nước giữ vai trò chủ đạo\" nên hiểu thế nào cho đúng?",
            "options": [
              {
                "id": "a",
                "text": "Kinh tế nhà nước phải chiếm trên 90% GDP"
              },
              {
                "id": "b",
                "text": "Tư nhân không được kinh doanh"
              },
              {
                "id": "c",
                "text": "Dẫn dắt, ổn định vĩ mô và làm việc then chốt, đồng thời bình đẳng trước pháp luật với khu vực khác"
              },
              {
                "id": "d",
                "text": "Doanh nghiệp nhà nước không cần hiệu quả"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nghị quyết 79-NQ/TW nêu cả vai trò chủ đạo và sự bình đẳng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Điểm chung giữa đa dạng hóa thị trường xuất khẩu và xây dựng nền kinh tế độc lập, tự chủ là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đều giảm lệ thuộc và giảm thiệt hại khi một nơi biến động"
              },
              {
                "id": "b",
                "text": "Đều nhằm đóng cửa nền kinh tế"
              },
              {
                "id": "c",
                "text": "Đều làm tăng thuế"
              },
              {
                "id": "d",
                "text": "Đều bỏ các cam kết quốc tế"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tự chủ đi cùng hội nhập, không thay thế hội nhập.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Khi thảo luận nhóm về một vấn đề kinh tế gây tranh cãi, vì sao nên thống nhất định nghĩa trước?",
            "options": [
              {
                "id": "a",
                "text": "Vì định nghĩa giúp kéo dài thời gian"
              },
              {
                "id": "b",
                "text": "Vì nhiều cuộc cãi nhau xuất phát từ việc dùng một từ theo hai nghĩa"
              },
              {
                "id": "c",
                "text": "Vì người nói trước luôn đúng"
              },
              {
                "id": "d",
                "text": "Vì không cần số liệu nữa"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ví dụ, \"bóc lột\" trong kinh tế chính trị là một khái niệm đo được bằng $m'$, khác với cách nói cảm tính.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Một xưởng có $c$ = 500, $v$ = 100, $m'$ = 200% (triệu đồng). Giá trị hàng hóa và tỷ suất lợi nhuận là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "700 và 20%"
              },
              {
                "id": "b",
                "text": "800 và 200%"
              },
              {
                "id": "c",
                "text": "600 và 33,3%"
              },
              {
                "id": "d",
                "text": "800 và 33,3%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "$m$ = 200; $G$ = 500 + 100 + 200 = 800; $p'$ = 200 : 600 ≈ 33,3%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Giá trị xã hội của một sản phẩm là 50.000 đồng, chi phí cá biệt của bạn là 58.000 đồng. Theo quy luật giá trị, bạn nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Giữ nguyên cách làm và bán 60.000 đồng"
              },
              {
                "id": "b",
                "text": "Làm chậm hơn để hàng quý hơn"
              },
              {
                "id": "c",
                "text": "Cải tiến quy trình để hạ chi phí xuống dưới 50.000 đồng, hoặc chuyển sang mặt hàng mình làm tốt hơn"
              },
              {
                "id": "d",
                "text": "Chê hàng của đối thủ trên mạng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thị trường chỉ thừa nhận hao phí xã hội cần thiết.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Ứng dụng gọi xe tăng tỷ lệ thu từ 20% lên 28%. Một chuyến 100.000 đồng, tài xế nhận ít hơn bao nhiêu, và quan hệ nào cần phân tích?",
            "options": [
              {
                "id": "a",
                "text": "8.000 đồng; quan hệ lợi ích giữa nền tảng và người lao động"
              },
              {
                "id": "b",
                "text": "28.000 đồng; quan hệ giữa hai hành khách"
              },
              {
                "id": "c",
                "text": "20.000 đồng; quan hệ giữa hai nhà nước"
              },
              {
                "id": "d",
                "text": "0 đồng; không có quan hệ lợi ích"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "28.000 trừ 20.000 là 8.000 đồng. Hai bên cùng cần chuyến xe nhưng mâu thuẫn ở cách chia.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Hợp tác xã xoài muốn xuất khẩu theo một FTA. Việc nào nên làm trước tiên?",
            "options": [
              {
                "id": "a",
                "text": "Vay thật nhiều tiền để mở rộng ngay"
              },
              {
                "id": "b",
                "text": "Gửi hàng trước, giấy tờ tính sau"
              },
              {
                "id": "c",
                "text": "Chờ thị trường đó tự tìm đến"
              },
              {
                "id": "d",
                "text": "Kiểm tra quy tắc xuất xứ và tiêu chuẩn an toàn thực phẩm của thị trường đó"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Không đạt quy tắc xuất xứ thì không được hưởng thuế ưu đãi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm có một bạn im lặng suốt buổi, còn một bạn nói hết giờ. Trưởng nhóm nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Cho bạn im lặng 0 điểm"
              },
              {
                "id": "b",
                "text": "Chia lượt nói, giao trước cho mỗi người một câu hỏi để chuẩn bị"
              },
              {
                "id": "c",
                "text": "Để tự nhiên cho vui"
              },
              {
                "id": "d",
                "text": "Giải tán nhóm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Có chuẩn bị và có lượt thì ai cũng đóng góp được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Người bán quảng cáo thực phẩm chức năng \"chữa khỏi mọi bệnh\" và rủ bạn làm cộng tác viên hưởng hoa hồng cao. Bạn nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhận lời, vì lợi ích của mình là trên hết"
              },
              {
                "id": "b",
                "text": "Nhận lời nhưng dùng tên giả"
              },
              {
                "id": "c",
                "text": "Từ chối và cảnh báo người quen, vì lợi ích này dựa trên việc lừa người tiêu dùng"
              },
              {
                "id": "d",
                "text": "Rủ thêm bạn bè cùng làm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lợi ích cá nhân chính đáng khi không làm hại người khác và không trái luật.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pec_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Bạn chuẩn bị ký hợp đồng làm thêm. Việc nào thể hiện đúng nhất cách vận dụng môn học vào đời sống?",
            "options": [
              {
                "id": "a",
                "text": "Đọc hợp đồng, so với lương tối thiểu theo giờ, hỏi rõ thời giờ làm việc và làm tốt phần việc của mình"
              },
              {
                "id": "b",
                "text": "Ký ngay để khỏi mất việc"
              },
              {
                "id": "c",
                "text": "Đòi mức lương cao nhất thành phố"
              },
              {
                "id": "d",
                "text": "Không làm việc cho ai nữa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hiểu quyền lợi và làm tròn trách nhiệm là hai mặt của thái độ lao động tích cực.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 6
    }
  ],
  "announcements": [
    {
      "id": "pec_ann_welcome",
      "classId": "public_lms_polecon_075581",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Kinh tế chính trị Mác - Lênin (075581)!",
      "content": "Khóa học có 6 bài trong 6 tuần, bám theo đề cương 075581. Hãy đọc bài hướng dẫn học và bảng ký hiệu, rồi vào Bài 1 và viết câu trả lời của bạn cho câu hỏi đầu bài trước khi xem video. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-27T12:00:00Z"
    }
  ]
}
PEC_SEED_JSON;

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
