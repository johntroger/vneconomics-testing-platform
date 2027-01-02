<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Tư tưởng Hồ Chí Minh (075584)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/hoChiMinhIdeologyLmsSeed.ts (7 modules, 37 published items).
 */

function ensureHoChiMinhIdeologyFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_hcm_075584';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['hcm_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'HCM_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_hcm_075584",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "075584",
    "title": "Tư tưởng Hồ Chí Minh (075584) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 075584 (2 tín chỉ, 6 tuần). Gồm 19 bài giảng ngắn, 19 video, 48 flashcard, 68 câu trắc nghiệm và 2 bài tập. Nội dung đi từ khái niệm, nguồn gốc và quá trình hình thành đến độc lập dân tộc và chủ nghĩa xã hội, Đảng và Nhà nước, đoàn kết, văn hóa, đạo đức, con người. Mỗi bài mở bằng một câu hỏi đời thường và khép lại bằng một việc làm được. Các câu trích có ghi nguồn để bạn tự đối chiếu.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "HCMI01",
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
        "CLO1 (K1): Trình bày được những kiến thức cơ bản của tư tưởng Hồ Chí Minh, đồng thời phân tích những nội dung cơ bản từ lý luận đến thực tiễn để giải quyết các vấn đề chính trị - xã hội, văn hóa, con người.",
        "CLO2 (S1): Tổ chức làm việc theo nhóm hiệu quả, giao tiếp rõ ràng, phản biện logic và giải quyết vấn đề sáng tạo trong các bối cảnh học thuật và thực tiễn.",
        "CLO3 (S1): Sử dụng kiến thức học phần để giải quyết một số vấn đề liên quan đến hệ thống tư tưởng Hồ Chí Minh và các vấn đề thực tiễn.",
        "CLO4 (A2): Chủ động học tập, tự tìm kiếm và tiếp thu kiến thức một cách có hệ thống, đáp ứng yêu cầu của học phần và thích ứng với các tình huống thực tiễn.",
        "CLO5 (A2): Giữ vững lập trường, bảo vệ chính kiến cá nhân dựa trên lập luận khoa học, đồng thời chịu trách nhiệm về quyết định và hành động của mình trong học tập và công việc nhóm."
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
          "week": "Tuần 1 (15g)",
          "topic": "Bài 1: Khái niệm, đối tượng, phương pháp và ý nghĩa",
          "activity": "Trên lớp. Bài 1.1 đến 1.3, flashcard, quiz. Chọn văn bản cho Bài tập 1."
        },
        {
          "week": "Tuần 2 (17g)",
          "topic": "Bài 2: Cơ sở, quá trình hình thành và phát triển",
          "activity": "Trực tuyến. Bài 2.1 đến 2.3, flashcard, quiz. Lập nhóm, chọn quan điểm và việc làm."
        },
        {
          "week": "Tuần 3 (17g)",
          "topic": "Bài 3: Độc lập dân tộc và chủ nghĩa xã hội",
          "activity": "Trực tuyến. Bài 3.1 đến 3.3, flashcard, quiz. Hỏi người trong cuộc, báo cáo tiến độ nhóm."
        },
        {
          "week": "Tuần 4 (17g)",
          "topic": "Bài 4: Đảng Cộng sản Việt Nam và nhà nước của dân, do dân, vì dân",
          "activity": "Trực tuyến. Bài 4.1 đến 4.3, flashcard, quiz. Nộp Bài tập 1."
        },
        {
          "week": "Tuần 5 (17g)",
          "topic": "Bài 5: Đại đoàn kết toàn dân tộc và đoàn kết quốc tế",
          "activity": "Trên lớp. Bài 5.1 đến 5.3, flashcard, quiz. Trình bày Bài tập 2 (30%)."
        },
        {
          "week": "Tuần 6 (17g)",
          "topic": "Bài 6: Văn hóa, đạo đức, con người và ôn tập",
          "activity": "Trực tuyến. Bài 6.1 đến 6.4, flashcard, quiz và đề tổng hợp trước khi thi cuối kỳ (50%)."
        }
      ],
      "capstoneScenario": {
        "title": "Một tư tưởng, một việc làm: dùng một quan điểm của Hồ Chí Minh để cải thiện một việc nhỏ quanh bạn",
        "description": "Nhóm chọn một quan điểm trong khóa, tìm văn bản gốc, hỏi người trong cuộc, làm thử một việc ở trường hoặc nơi ở, đo trước và sau rồi trình bày kết quả trung thực.",
        "deliverables": [
          "Bài phân tích một văn bản gốc, cá nhân (Tuần 1 đến 4)",
          "Bảng phân công, biên bản họp, ý kiến người trong cuộc và số liệu trước, sau (Tuần 2 đến 4)",
          "Bài trình bày nhóm và phần tự phê bình (Tuần 5, 30%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Tuyên ngôn Độc lập (1945), báo Nhân Dân",
          "url": "https://nhandan.vn/post-713015.html",
          "category": "Văn bản gốc"
        },
        {
          "name": "Dân vận (1949), báo Nhân Dân",
          "url": "https://nhandan.vn/dan-van-post878071.html",
          "category": "Văn bản gốc"
        },
        {
          "name": "Di chúc, báo Tuổi Trẻ",
          "url": "https://tuoitre.vn/di-chuc-cua-chu-tich-ho-chi-minh-216820.htm",
          "category": "Văn bản gốc"
        },
        {
          "name": "Nghị quyết Đại hội XIV, Báo điện tử Chính phủ",
          "url": "https://xaydungchinhsach.chinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-119260206221643667.htm",
          "category": "Văn kiện, chính sách"
        },
        {
          "name": "Chỉ thị 07-CT/TW (2026), Thời báo VTV",
          "url": "https://vtv.vn/day-manh-hoc-tap-thuc-hanh-tu-tuong-dao-duc-phuong-phap-phong-cach-ho-chi-minh-trong-giai-doan-phat-trien-moi-10026071616291873.htm",
          "category": "Văn kiện, chính sách"
        },
        {
          "name": "Nghị quyết UNESCO về Hồ Chí Minh, báo Nhân Dân",
          "url": "https://nhandan.vn/nghi-quyet-cua-unesco-ton-vinh-chu-tich-ho-chi-minh-post714978.html",
          "category": "Tư liệu, số liệu"
        },
        {
          "name": "Hiện vật tại Bảo tàng Hồ Chí Minh - Chi nhánh TP.HCM, báo Thanh Niên",
          "url": "https://thanhnien.vn/can-canh-cac-hien-vat-tu-lieu-quy-tai-bao-tang-ho-chi-minh-18526051411495626.htm",
          "category": "Tư liệu, số liệu"
        },
        {
          "name": "Một năm chính quyền địa phương hai cấp, Vietnam+",
          "url": "https://www.vietnamplus.vn/chinh-quyen-dia-phuong-2-cap-tu-tinh-gon-bo-may-den-quan-tri-hien-dai-post1122418.vnp",
          "category": "Tư liệu, số liệu"
        }
      ]
    },
    "createdAt": "2026-12-26T12:00:00Z",
    "updatedAt": "2026-12-26T12:00:00Z"
  },
  "modules": [
    {
      "id": "hcm_m00",
      "classId": "public_lms_hcm_075584",
      "title": "Tổng quan & Định hướng học tập (075584)",
      "description": "Lộ trình 6 tuần (100 giờ), giáo trình, cách học, cách dùng câu trích và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "hcm_m01",
      "classId": "public_lms_hcm_075584",
      "title": "Bài 1: Khái niệm, đối tượng, phương pháp nghiên cứu và ý nghĩa môn học",
      "description": "Tuần 1 • CLO1, CLO3 đến CLO5 • Định nghĩa năm 2011, đối tượng, năm nguyên tắc phương pháp, cách kiểm tra câu trích",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "hcm_m02",
      "classId": "public_lms_hcm_075584",
      "title": "Bài 2: Cơ sở, quá trình hình thành và phát triển tư tưởng Hồ Chí Minh",
      "description": "Tuần 2 • CLO1, CLO3, CLO5 • Cơ sở thực tiễn, lý luận, nhân tố chủ quan, năm thời kỳ, giá trị",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "hcm_m03",
      "classId": "public_lms_hcm_075584",
      "title": "Bài 3: Tư tưởng Hồ Chí Minh về độc lập dân tộc và chủ nghĩa xã hội",
      "description": "Tuần 3 • CLO1, CLO3, CLO5 • Độc lập dân tộc, cách mạng giải phóng dân tộc, chủ nghĩa xã hội, thời kỳ quá độ",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "hcm_m04",
      "classId": "public_lms_hcm_075584",
      "title": "Bài 4: Tư tưởng Hồ Chí Minh về Đảng Cộng sản Việt Nam và nhà nước của nhân dân, do nhân dân, vì nhân dân",
      "description": "Tuần 4 • CLO1, CLO3 đến CLO5 • Đảng trong sạch, vững mạnh, nhà nước dân chủ, pháp quyền và Bài tập 1",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "hcm_m05",
      "classId": "public_lms_hcm_075584",
      "title": "Bài 5: Tư tưởng Hồ Chí Minh về đại đoàn kết toàn dân tộc và đoàn kết quốc tế",
      "description": "Tuần 5 • CLO1 đến CLO5 • Lực lượng, điều kiện, Mặt trận, đoàn kết quốc tế và Bài tập 2 của nhóm",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "hcm_m06",
      "classId": "public_lms_hcm_075584",
      "title": "Bài 6: Tư tưởng Hồ Chí Minh về văn hóa, đạo đức, con người",
      "description": "Tuần 6 • CLO1, CLO3 đến CLO5 • Văn hóa soi đường, bốn chuẩn mực đạo đức, trồng người, vận dụng và đề tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i00_guide",
      "moduleId": "hcm_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 6 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 075584, cách học mỗi bài, cách dùng câu trích và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **trình bày được những nội dung cơ bản của tư tưởng Hồ Chí Minh**, đọc một văn bản gốc trong đúng hoàn cảnh, dùng quan điểm đã học để nhìn một việc hôm nay và bảo vệ ý kiến bằng lập luận có nguồn. Bạn cũng tập làm việc nhóm bằng một dự án nhỏ, có thật.\n\nKhóa học bám theo đề cương **Tư tưởng Hồ Chí Minh (075584)**, 2 tín chỉ, **100 giờ**: 30 giờ có hướng dẫn (10 giờ trên lớp, 20 giờ trực tuyến) và 70 giờ tự học, trong 6 tuần. Bạn nên học môn Lịch sử Đảng Cộng sản Việt Nam trước.\n\n**Tài liệu theo đề cương:**\n\n- Mạch Quang Thắng và cộng sự (2021), *Giáo trình Tư tưởng Hồ Chí Minh* (dành cho bậc đại học hệ không chuyên lý luận chính trị), NXB Chính trị quốc gia Sự thật. Đây là giáo trình chính.\n- Hồ Chí Minh (2011), *Toàn tập*, 15 tập, NXB Chính trị quốc gia Sự thật. Dùng để đối chiếu câu trích.\n- Đặng Xuân Kỳ (chủ biên, 2016), *Hồ Chí Minh, Biên niên tiểu sử*, tập 1.\n- Bùi Đình Phong (2021), *Khát vọng Hồ Chí Minh*.\n\nBài giảng, ví dụ và câu hỏi trong khóa này do ban biên tập **tự soạn**, theo thứ tự các bài của đề cương, không chép từ sách. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Về câu trích:** câu đặt trong ngoặc kép đã được đối chiếu với bản đăng trên báo hoặc trang chính thức, không phải với bản in của Toàn tập. Các bản có thể lệch vài chữ. Khi viết bài, hãy đối chiếu lại với Toàn tập.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Đọc câu hỏi đầu bài** và viết câu trả lời của bạn trong một phút.\n2. **Xem video**, ghi ba ý. Dừng lại khi có năm hoặc tên văn bản.\n3. **Đọc bài**, tự hỏi: ai nói, với ai, trong hoàn cảnh nào?\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n6. **So lại câu trả lời đầu tiên** của bạn. Bạn đổi ý ở đâu, vì sao?\n\n**Lịch 6 tuần:** mỗi tuần một bài. Theo đề cương, Bài 1 và Bài 5 học trên lớp, bốn bài còn lại học trực tuyến. Dự án nhóm bắt đầu từ tuần 2, báo cáo tiến độ ở tuần 3 và trình bày ở tuần 5.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Lý thuyết, trắc nghiệm | 20% | Quiz cuối mỗi bài |\n| Làm việc nhóm | 30% | Bài tập 2; Bài tập 1 giúp bạn chuẩn bị |\n| Cuối kỳ, trắc nghiệm | 50% | Đề tổng hợp cuối khóa để luyện, bài thi thật do nhà trường tổ chức |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: quiz 50%, bài tập 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc khi học\n\n- **Hiểu trước, nhớ sau.** Nhớ một câu mà không biết hoàn cảnh thì dễ dùng sai.\n- **Trích là phải có nguồn.** Không tìm được nguồn thì diễn đạt lại.\n- **Nói đi đôi với làm.** Mỗi tuần chọn một việc nhỏ và làm thật.\n- **Tranh luận về ý, tôn trọng người.** Ý kiến khác là cơ hội để kiểm tra lập luận của mình.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i00_tuyenngon",
      "moduleId": "hcm_m00",
      "itemType": "DOCUMENT",
      "title": "Văn bản gốc: Tuyên ngôn Độc lập (1945)",
      "summary": "Toàn văn trên báo Nhân Dân, dùng cho Bài 3 và Bài tập 1.",
      "externalUrl": "https://nhandan.vn/post-713015.html",
      "contentText": "Trang [Tuyên ngôn Độc lập](https://nhandan.vn/post-713015.html) của báo Nhân Dân đăng toàn văn. Khi đọc, hãy đánh dấu ba phần: nguyên lý về quyền, bằng chứng về tội ác của thực dân và lời tuyên bố độc lập. Bạn sẽ dùng cách lập luận này ở Bài 3.1.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i00_dichuc",
      "moduleId": "hcm_m00",
      "itemType": "DOCUMENT",
      "title": "Văn bản gốc: Di chúc của Chủ tịch Hồ Chí Minh",
      "summary": "Bản công bố năm 1969, đăng trên báo Tuổi Trẻ, dùng cho Bài 4, Bài 6 và Bài tập 1.",
      "externalUrl": "https://tuoitre.vn/di-chuc-cua-chu-tich-ho-chi-minh-216820.htm",
      "contentText": "Trang [Di chúc của Chủ tịch Hồ Chí Minh](https://tuoitre.vn/di-chuc-cua-chu-tich-ho-chi-minh-216820.htm) đăng bản công bố năm 1969. Hãy đọc chậm và ghi lại: Người dặn điều gì về Đảng, về thanh niên, về nhân dân lao động? Chọn một điều và nói vì sao nó còn cần hôm nay.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i01_concept",
      "moduleId": "hcm_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: \"Tư tưởng\" khác \"câu nói hay\" ở chỗ nào? Khái niệm tư tưởng Hồ Chí Minh",
      "summary": "Đọc kỹ định nghĩa năm 2011: bản chất, nguồn gốc, nội dung và giá trị.",
      "externalUrl": "https://www.youtube.com/watch?v=RRkw3byQzn4",
      "contentText": "> Câu hỏi của bài: **bạn thấy một câu được gắn tên Bác Hồ trên mạng, rất hay, được chia sẻ hàng nghìn lần. Biết câu đó đã là hiểu tư tưởng Hồ Chí Minh chưa?**\n\nHọc xong bài này, bạn nêu được khái niệm tư tưởng Hồ Chí Minh và chỉ ra bốn ý chính trong khái niệm đó *(CLO1)*.\n\n## 1. Từ một câu nói đến một hệ thống\n\nTrong tiếng Việt, **tư tưởng** có hai nghĩa. Nghĩa thường ngày là ý nghĩ của một người. Nghĩa khoa học là một **hệ thống quan điểm** được xây dựng trên một nền tảng triết học nhất quán, đại diện cho nguyện vọng của một giai cấp hoặc một dân tộc, được hình thành từ thực tiễn và quay lại chỉ đạo thực tiễn.\n\nMôn học này dùng nghĩa thứ hai. Vì thế, một câu nói đứng riêng chưa phải là tư tưởng. Nó chỉ có nghĩa đầy đủ khi ta biết **ai nói, nói với ai, trong hoàn cảnh nào** và câu đó nối với những quan điểm khác ra sao.\n\n## 2. Định nghĩa của Đảng năm 2011\n\nĐại hội VII (1991) lần đầu xác định Đảng lấy chủ nghĩa Mác - Lênin và tư tưởng Hồ Chí Minh làm nền tảng tư tưởng, kim chỉ nam cho hành động. Hai mươi năm sau, Đại hội XI (2011) đưa ra khái niệm đang được dùng trong giáo trình. Khái niệm mở đầu bằng cụm \"**hệ thống quan điểm toàn diện và sâu sắc về những vấn đề cơ bản của cách mạng Việt Nam**\". Phần còn lại có thể đọc theo bảng sau:\n\n| Ý trong khái niệm | Trả lời câu hỏi | Diễn giải ngắn |\n| :--- | :--- | :--- |\n| Bản chất | Đó là gì? | Một hệ thống quan điểm toàn diện và sâu sắc |\n| Nguồn gốc | Từ đâu mà có? | Vận dụng và phát triển sáng tạo chủ nghĩa Mác - Lênin vào điều kiện nước ta, kế thừa truyền thống dân tộc, tiếp thu tinh hoa văn hóa nhân loại |\n| Nội dung | Bàn về việc gì? | Những vấn đề cơ bản của cách mạng Việt Nam |\n| Giá trị | Để làm gì? | Tài sản tinh thần to lớn của Đảng và dân tộc, soi đường cho sự nghiệp cách mạng |\n\nĐó là lời đáp cho câu hỏi đầu bài: **chưa**. Biết một câu nói là biết một viên gạch. Hiểu tư tưởng là thấy được ngôi nhà, tức là thấy các quan điểm về độc lập, chủ nghĩa xã hội, Đảng, Nhà nước, đoàn kết, văn hóa, đạo đức và con người nâng đỡ nhau.\n\n> [!EXAMPLE] Ví dụ 1: Đọc một câu theo cách của môn học\n> **Câu:** \"Bao nhiêu lợi ích đều vì dân.\"\n> **Nguồn:** bài báo Dân vận, ký tên X.Y.Z., báo Sự thật số 120, ngày 15/10/1949.\n> **Hoàn cảnh:** cả nước đang kháng chiến chống Pháp, chính quyền còn non trẻ, cán bộ cần dân góp sức và phải học cách làm việc với dân.\n> **Nối với quan điểm khác:** nhà nước của dân, do dân, vì dân (Bài 4) và đại đoàn kết (Bài 5).\n> **Kết luận:** câu này không phải khẩu hiệu. Nó là một tiêu chuẩn để đánh giá chính sách: ai được lợi?",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i01_method",
      "moduleId": "hcm_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Hai người đọc cùng một câu mà hiểu trái ngược: đối tượng và phương pháp nghiên cứu",
      "summary": "Môn học nghiên cứu cái gì, năm nguyên tắc phương pháp luận và cách kiểm tra một trích dẫn.",
      "externalUrl": "https://www.youtube.com/watch?v=WrU8_Wez5nI",
      "contentText": "> Câu hỏi của bài: **có người nói Hồ Chí Minh coi trọng tiết kiệm, vậy đi ăn mừng sinh nhật là sai với tư tưởng của Người. Suy luận này hỏng ở đâu?**\n\nHọc xong bài này, bạn nêu được đối tượng nghiên cứu của môn học và dùng năm nguyên tắc phương pháp để đọc một quan điểm *(CLO1, CLO4)*.\n\n## 1. Môn học nghiên cứu cái gì?\n\nĐối tượng nghiên cứu gồm hai phần gắn với nhau:\n\n- **Hệ thống quan điểm** của Hồ Chí Minh về những vấn đề cơ bản của cách mạng Việt Nam, thể hiện trong bài nói, bài viết và trong hành động của Người.\n- **Quá trình vận động** của hệ thống đó: nó ra đời thế nào, được bổ sung ra sao và được hiện thực hóa trong đời sống cách mạng Việt Nam như thế nào.\n\nVì vậy, môn học không phải là môn tiểu sử. Cuộc đời Hồ Chí Minh được nhắc đến khi nó giúp giải thích **vì sao** một quan điểm ra đời. Môn học cũng tiếp nối môn Lịch sử Đảng Cộng sản Việt Nam, là học phần nên học trước theo đề cương.\n\n## 2. Năm nguyên tắc phương pháp luận\n\n| Nguyên tắc | Tự hỏi khi đọc |\n| :--- | :--- |\n| Thống nhất tính Đảng và tính khoa học | Lập trường của tôi có rõ và bằng chứng của tôi có thật không? |\n| Thống nhất lý luận và thực tiễn | Quan điểm này giải quyết việc gì ngoài đời? |\n| Quan điểm lịch sử - cụ thể | Câu này nói năm nào, với ai, trước việc gì? |\n| Quan điểm toàn diện và hệ thống | Nó liên hệ với các quan điểm khác thế nào? |\n| Quan điểm kế thừa và phát triển | Hoàn cảnh hôm nay khác gì, và phải vận dụng ra sao? |\n\nNgoài năm nguyên tắc này, môn học dùng các phương pháp cụ thể: phương pháp **lịch sử** (theo thời gian), phương pháp **lô-gích** (tìm bản chất và quan hệ), phân tích văn bản, so sánh và kết hợp nhiều ngành.\n\nBây giờ hãy quay lại câu hỏi đầu bài. Người suy luận đã quên quan điểm **toàn diện** và **lịch sử - cụ thể**. Hồ Chí Minh giải thích tiết kiệm là không xa xỉ, không hoang phí, không bừa bãi; tiết kiệm **không phải là bủn xỉn**. Một buổi sinh nhật vừa sức mình không trái với quan điểm đó. Vay tiền để tổ chức cho bằng người khác thì đáng bàn.\n\n> [!EXAMPLE] Ví dụ 2: Kiểm tra một trích dẫn trong bốn bước\n> **Câu cần kiểm tra:** một áp phích ghi \"là người đầy tớ thật trung thành của nhân dân\", ghi nguồn là Di chúc.\n> **Bước 1, tìm bản gốc:** mở toàn văn Di chúc công bố năm 1969, không dừng ở bài chia sẻ.\n> **Bước 2, so từng chữ:** bản đăng trên báo Tuổi Trẻ ghi \"là người đầy tớ trung thành của nhân dân\", không có chữ \"thật\". Các bản in khác nhau có thể lệch vài chữ.\n> **Bước 3, chọn bản chuẩn:** đối chiếu với Hồ Chí Minh Toàn tập, xuất bản lần thứ ba, 2011, rồi ghi tập và trang.\n> **Bước 4, quyết định:** chưa đối chiếu được thì diễn đạt lại bằng lời của mình và bỏ dấu ngoặc kép.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i01_meaning",
      "moduleId": "hcm_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Học môn này để làm gì, ngoài việc qua môn?",
      "summary": "Ba ý nghĩa của môn học đối với sinh viên và cách biến chúng thành việc làm được.",
      "externalUrl": "https://www.youtube.com/watch?v=I4dU90kwLAM",
      "contentText": "> Câu hỏi của bài: **một sinh viên ngành công nghệ hỏi: \"Em viết phần mềm, học tư tưởng Hồ Chí Minh thì giúp gì cho công việc?\" Bạn trả lời bằng một ví dụ cụ thể nào?**\n\nHọc xong bài này, bạn trình bày được ý nghĩa của môn học và tự đặt một mục tiêu rèn luyện đo được *(CLO1, CLO4, CLO5)*.\n\n## 1. Ba ý nghĩa đối với sinh viên\n\n1. **Nâng cao năng lực tư duy lý luận.** Bạn tập nhìn một việc trong hoàn cảnh của nó, tìm nguyên nhân rồi mới kết luận. Đây là cách làm việc của Hồ Chí Minh: từ thực tiễn thuộc địa mà đi tìm con đường cứu nước, chứ không chép sẵn một khuôn mẫu.\n2. **Giáo dục và thực hành đạo đức cách mạng, củng cố niềm tin.** Môn học giúp bạn hiểu vì sao đất nước chọn con đường độc lập dân tộc gắn liền với chủ nghĩa xã hội, và biết trình bày điều đó bằng lập luận, không chỉ bằng cảm xúc.\n3. **Rèn luyện phương pháp và phong cách làm việc.** Nói đi đôi với làm, gần dân, viết ngắn và dễ hiểu, làm việc có kế hoạch. Những điều này dùng được ở mọi nghề.\n\nVới bạn sinh viên công nghệ, có thể trả lời: trong bài Dân vận, Hồ Chí Minh yêu cầu người phụ trách phải \"**óc nghĩ, mắt trông, tai nghe, chân đi, miệng nói, tay làm**\". Người viết phần mềm giỏi cũng vậy: đến chỗ người dùng, xem họ bấm sai ở đâu, nghe họ nói, rồi mới sửa. Một ứng dụng dịch vụ công mà người cao tuổi không dùng được thì chưa phục vụ dân, dù mã nguồn rất đẹp.\n\n## 2. Bảo vệ ý kiến một cách khoa học\n\nChuẩn đầu ra của học phần yêu cầu bạn giữ vững lập trường và bảo vệ chính kiến **dựa trên lập luận khoa học**. Hãy dùng khung bốn câu: (1) ý kiến của tôi là gì; (2) bằng chứng nào, nguồn nào; (3) ý kiến khác nói gì và đúng ở điểm nào; (4) sau khi cân nhắc, tôi kết luận thế nào và chịu trách nhiệm về điều gì.\n\nCách này cũng giúp bạn đọc tin trên mạng. Khi gặp thông tin xuyên tạc hoặc cắt ghép về lịch sử, đừng vội tranh cãi. Hãy tìm bản gốc, chỉ ra chỗ bị cắt, rồi trả lời ngắn và lịch sự.\n\n> [!TIP] Góc nhìn Việt Nam\n> Ngày 13/7/2026, Bộ Chính trị ban hành **Chỉ thị số 07-CT/TW** về đẩy mạnh học tập, thực hành tư tưởng, đạo đức, phương pháp, phong cách Hồ Chí Minh trong giai đoạn phát triển mới, sau mười năm thực hiện Chỉ thị số 05-CT/TW (2016). Chỉ thị yêu cầu khắc phục triệt để **bệnh hình thức**, dùng công nghệ số và trí tuệ nhân tạo để làm học liệu, và đánh giá bằng sản phẩm, chất lượng công việc cùng sự hài lòng của người dân. Áp dụng vào lớp học: thay vì chép mười trang, bạn chọn **một** việc cụ thể, làm trong sáu tuần và đưa ra được kết quả.\n> Nguồn: [Thời báo VTV, 16/7/2026](https://vtv.vn/day-manh-hoc-tap-thuc-hanh-tu-tuong-dao-duc-phuong-phap-phong-cach-ho-chi-minh-trong-giai-doan-phat-trien-moi-10026071616291873.htm)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm năm:** Đại hội VII (1991) đưa tư tưởng Hồ Chí Minh vào nền tảng tư tưởng của Đảng. Khái niệm đang dùng trong giáo trình là của Đại hội XI (2011).\n> **Coi đối tượng nghiên cứu là tiểu sử:** đối tượng là hệ thống quan điểm và quá trình vận động của nó. Tiểu sử chỉ là tư liệu.\n> **Quên một nguồn gốc:** đề thi hay bỏ bớt một trong ba nguồn: chủ nghĩa Mác - Lênin, truyền thống dân tộc, tinh hoa văn hóa nhân loại.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Không nhìn bài, viết lại khái niệm tư tưởng Hồ Chí Minh bằng lời của bạn theo bốn ý: bản chất, nguồn gốc, nội dung, giá trị.\n2. Tìm trên mạng một câu gắn tên Hồ Chí Minh và kiểm tra theo bốn bước của Ví dụ 2. Ghi kết luận: đúng, sai chữ, hay chưa tìm được nguồn.\n3. Đặt một mục tiêu rèn luyện sáu tuần: làm gì, bao nhiêu lần một tuần, ai xác nhận.\n\n*Đáp án: (1) Đối chiếu với bảng ở Bài 1.1. (2, 3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Toàn văn bài báo Dân vận, báo Nhân Dân điện tử](https://nhandan.vn/dan-van-post878071.html).\n- [Toàn văn Di chúc của Chủ tịch Hồ Chí Minh, báo Tuổi Trẻ](https://tuoitre.vn/di-chuc-cua-chu-tich-ho-chi-minh-216820.htm).",
      "config": {},
      "estimatedMinutes": 18,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i01_fc",
      "moduleId": "hcm_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 1: Khái niệm và phương pháp (8 thẻ)",
      "summary": "Khái niệm, đối tượng, phương pháp và ý nghĩa môn học.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "hcm_fc01_1",
            "front": "Khái niệm tư tưởng Hồ Chí Minh trong giáo trình là của đại hội nào?",
            "back": "Đại hội XI (2011)"
          },
          {
            "id": "hcm_fc01_2",
            "front": "Đại hội nào lần đầu đưa tư tưởng Hồ Chí Minh vào nền tảng tư tưởng của Đảng?",
            "back": "Đại hội VII (1991)"
          },
          {
            "id": "hcm_fc01_3",
            "front": "Ba nguồn gốc nêu trong khái niệm",
            "back": "Chủ nghĩa Mác - Lênin, truyền thống dân tộc, tinh hoa văn hóa nhân loại"
          },
          {
            "id": "hcm_fc01_4",
            "front": "Đối tượng nghiên cứu của môn học",
            "back": "Hệ thống quan điểm của Hồ Chí Minh và quá trình vận động, hiện thực hóa của nó"
          },
          {
            "id": "hcm_fc01_5",
            "front": "Quan điểm lịch sử - cụ thể nhắc ta hỏi gì?",
            "back": "Nói khi nào, với ai, trong hoàn cảnh nào?"
          },
          {
            "id": "hcm_fc01_6",
            "front": "Kế thừa và phát triển nghĩa là gì?",
            "back": "Giữ tinh thần, vận dụng cho phù hợp với hoàn cảnh mới"
          },
          {
            "id": "hcm_fc01_7",
            "front": "Phương pháp lô-gích khác phương pháp lịch sử ở đâu?",
            "back": "Tìm bản chất và quan hệ, không kể theo thời gian"
          },
          {
            "id": "hcm_fc01_8",
            "front": "Không đối chiếu được một câu trích thì làm gì?",
            "back": "Diễn đạt lại bằng lời của mình, bỏ ngoặc kép"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i01_quiz",
      "moduleId": "hcm_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 1: Khái niệm và phương pháp (8 câu • 10 phút)",
      "summary": "Kiểm tra khái niệm, đối tượng, phương pháp và ý nghĩa môn học.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "hcm_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Khái niệm tư tưởng Hồ Chí Minh đang dùng trong giáo trình được nêu ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Đại hội VI của Đảng, năm 1986"
              },
              {
                "id": "b",
                "text": "Hội nghị thành lập Đảng, năm 1930"
              },
              {
                "id": "c",
                "text": "Đại hội XI của Đảng, năm 2011"
              },
              {
                "id": "d",
                "text": "Tuyên ngôn Độc lập, năm 1945"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đại hội XI (2011) hoàn thiện khái niệm; Đại hội VII (1991) mới đưa tư tưởng Hồ Chí Minh vào nền tảng tư tưởng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "hcm_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Đối tượng nghiên cứu của môn học là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hệ thống quan điểm của Hồ Chí Minh và quá trình vận động của nó"
              },
              {
                "id": "b",
                "text": "Toàn bộ tiểu sử của Hồ Chí Minh"
              },
              {
                "id": "c",
                "text": "Lịch sử các phong trào yêu nước trước 1930"
              },
              {
                "id": "d",
                "text": "Các văn bản pháp luật do Hồ Chí Minh ký"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tiểu sử và văn kiện là tư liệu; đối tượng là hệ thống quan điểm và sự vận động của nó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "hcm_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Nguồn nào KHÔNG được nêu trong khái niệm của Đại hội XI?",
            "options": [
              {
                "id": "a",
                "text": "Chủ nghĩa Mác - Lênin"
              },
              {
                "id": "b",
                "text": "Thuyết tiến hóa xã hội"
              },
              {
                "id": "c",
                "text": "Giá trị truyền thống tốt đẹp của dân tộc"
              },
              {
                "id": "d",
                "text": "Tinh hoa văn hóa nhân loại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ba nguồn đầu có trong khái niệm; thuyết tiến hóa xã hội thì không.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "hcm_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Đặt một câu nói vào đúng năm, đúng người nghe và đúng sự việc là vận dụng nguyên tắc nào?",
            "options": [
              {
                "id": "a",
                "text": "Kế thừa và phát triển"
              },
              {
                "id": "b",
                "text": "Thống nhất tính Đảng và tính khoa học"
              },
              {
                "id": "c",
                "text": "Quan điểm toàn diện và hệ thống"
              },
              {
                "id": "d",
                "text": "Quan điểm lịch sử - cụ thể"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lịch sử - cụ thể yêu cầu xét sự vật trong thời gian và hoàn cảnh của nó.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "hcm_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao một câu nói đứng riêng chưa phải là tư tưởng theo nghĩa khoa học?",
            "options": [
              {
                "id": "a",
                "text": "Vì câu nói thường quá ngắn"
              },
              {
                "id": "b",
                "text": "Vì câu nói không được in trong sách"
              },
              {
                "id": "c",
                "text": "Vì chỉ triết gia mới có tư tưởng"
              },
              {
                "id": "d",
                "text": "Vì tư tưởng là hệ thống quan điểm nhất quán, gắn với thực tiễn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tính hệ thống và nền tảng nhất quán là điểm phân biệt.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "hcm_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Khi tự học môn này, cách nào thể hiện sự chủ động và có hệ thống?",
            "options": [
              {
                "id": "a",
                "text": "Học thuộc các câu trích trong một bộ thẻ có sẵn"
              },
              {
                "id": "b",
                "text": "Chờ giảng viên gửi đáp án rồi chép"
              },
              {
                "id": "c",
                "text": "Đọc bản gốc, đặt câu hỏi, nối quan điểm mới với bài đã học"
              },
              {
                "id": "d",
                "text": "Chỉ xem video tóm tắt trước kỳ thi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chuẩn đầu ra yêu cầu tự tìm kiếm và tiếp thu kiến thức có hệ thống.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "hcm_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Một câu lạc bộ in áp phích có câu trích chưa rõ nguồn. Cách xử lý nào đúng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đối chiếu với Toàn tập; chưa tìm được thì diễn đạt lại và bỏ ngoặc kép"
              },
              {
                "id": "b",
                "text": "Cứ in vì câu đó đã được chia sẻ nhiều"
              },
              {
                "id": "c",
                "text": "Ghi nguồn là \"Internet\" cho đủ"
              },
              {
                "id": "d",
                "text": "Đổi tên tác giả thành \"Khuyết danh\""
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Số lượt chia sẻ không chứng minh câu trích là thật.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "hcm_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Một bạn nói: \"Hồ Chí Minh dạy tiết kiệm nên lớp mình không được liên hoan.\" Phản biện nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Thời nay không cần tiết kiệm nữa"
              },
              {
                "id": "b",
                "text": "Tiết kiệm là không hoang phí, không phải bủn xỉn; liên hoan vừa sức là được"
              },
              {
                "id": "c",
                "text": "Bạn ấy đúng, mọi cuộc vui đều là lãng phí"
              },
              {
                "id": "d",
                "text": "Chỉ người lớn tuổi mới phải tiết kiệm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phải xét quan điểm toàn diện: Hồ Chí Minh phân biệt tiết kiệm với bủn xỉn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 1"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i02_basis",
      "moduleId": "hcm_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Vì sao cùng yêu nước, cùng mất nước, mà chỉ một người đi tìm con đường khác?",
      "summary": "Cơ sở thực tiễn, cơ sở lý luận và nhân tố chủ quan hình thành tư tưởng Hồ Chí Minh.",
      "externalUrl": "https://www.youtube.com/watch?v=XXOkdG4sLq4",
      "contentText": "> Câu hỏi của bài: **đầu thế kỷ XX, rất nhiều người Việt Nam yêu nước và sẵn sàng hy sinh. Vì sao các phong trào ấy chưa thành công, và điều gì khiến Nguyễn Tất Thành chọn hướng đi khác?**\n\nHọc xong bài này, bạn phân biệt được cơ sở thực tiễn, cơ sở lý luận và nhân tố chủ quan, mỗi loại nêu được một dẫn chứng *(CLO1)*.\n\n## 1. Cơ sở thực tiễn\n\n**Trong nước.** Cuối thế kỷ XIX, Việt Nam từ một nước phong kiến độc lập trở thành xã hội thuộc địa nửa phong kiến. Mâu thuẫn giữa toàn thể dân tộc và thực dân xâm lược trở nên gay gắt nhất. Phong trào Cần Vương, khởi nghĩa Yên Thế, phong trào của Phan Bội Châu và Phan Châu Trinh đều anh dũng nhưng lần lượt thất bại. Nguyên nhân chung là **thiếu một đường lối phù hợp với thời đại** và chưa tập hợp được toàn dân. Cùng lúc đó, giai cấp công nhân Việt Nam ra đời, tạo cơ sở xã hội mới.\n\n**Thế giới.** Chủ nghĩa tư bản chuyển sang giai đoạn đế quốc, chia nhau thuộc địa. Vì vậy, đấu tranh giải phóng dân tộc không còn là việc riêng của một nước. Cách mạng Tháng Mười Nga năm 1917 thành công và Quốc tế Cộng sản ra đời năm 1919 mở ra khả năng mới cho các dân tộc bị áp bức.\n\n## 2. Cơ sở lý luận\n\n| Nguồn | Hồ Chí Minh tiếp nhận điều gì |\n| :--- | :--- |\n| Giá trị truyền thống của dân tộc | Chủ nghĩa yêu nước, tinh thần đoàn kết, nhân nghĩa, lạc quan, cần cù và sáng tạo |\n| Tinh hoa văn hóa nhân loại | Phương Đông: tu dưỡng đạo đức của Nho giáo, lòng từ bi của Phật giáo, tư tưởng dân tộc, dân quyền, dân sinh của Tôn Trung Sơn. Phương Tây: tự do, bình đẳng, bác ái; phong cách dân chủ |\n| Chủ nghĩa Mác - Lênin | Thế giới quan và phương pháp luận khoa học, con đường giải phóng dân tộc theo cách mạng vô sản |\n\nTrong ba nguồn, giáo trình coi **chủ nghĩa Mác - Lênin** có vai trò quyết định bản chất của tư tưởng Hồ Chí Minh. Tiếp thu ở đây luôn đi cùng chọn lọc: Người lấy điều hợp với dân tộc, bỏ điều không còn phù hợp, chẳng hạn quan niệm phân biệt đẳng cấp hoặc coi thường phụ nữ trong Nho giáo.\n\n## 3. Nhân tố chủ quan\n\nHoàn cảnh ấy chung cho cả một thế hệ, nên phải kể đến con người. Hồ Chí Minh có lý tưởng cứu dân cứu nước, ý chí và nghị lực lớn, tư duy độc lập, vốn hiểu biết từ nhiều năm lao động ở nhiều nước. Người còn có năng lực **tổng kết thực tiễn thành lý luận**.\n\n> [!EXAMPLE] Ví dụ 1: Tách ba loại cơ sở trong một câu chuyện\n> **Sự việc:** ngày 5/6/1911, tại Bến Nhà Rồng, Nguyễn Tất Thành lấy tên Văn Ba, xuống làm phụ bếp trên tàu Amiral Latouche-Tréville.\n> **Cơ sở thực tiễn:** nước mất, các phong trào trước đó thất bại.\n> **Cơ sở lý luận:** lòng yêu nước của gia đình, quê hương; những chữ tự do, bình đẳng, bác ái mà Người muốn tìm hiểu tận gốc.\n> **Nhân tố chủ quan:** dám chọn hướng sang phương Tây và chấp nhận lao động chân tay để đi và học.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i02_process",
      "moduleId": "hcm_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Từ Văn Ba đến Chủ tịch nước: năm thời kỳ hình thành và phát triển",
      "summary": "Năm mốc thời gian, điểm mới của mỗi thời kỳ và cách nhớ không nhầm.",
      "externalUrl": "https://www.youtube.com/watch?v=XVJEmXE27oA",
      "contentText": "> Câu hỏi của bài: **nếu chỉ được chọn một năm là bước ngoặt trong cuộc đời Hồ Chí Minh, bạn chọn 1911, 1920, 1930 hay 1941? Vì sao?**\n\nHọc xong bài này, bạn sắp xếp đúng năm thời kỳ và nêu được điểm mới về tư tưởng trong từng thời kỳ *(CLO1)*.\n\n## 1. Năm thời kỳ\n\n| Thời kỳ | Điểm mới về tư tưởng | Dấu mốc nên nhớ |\n| :--- | :--- | :--- |\n| Trước ngày 5/6/1911 | Hình thành tư tưởng yêu nước và chí hướng cứu nước | Học ở quê, ở Huế; dạy học ở trường Dục Thanh, Phan Thiết |\n| Giữa 1911 đến cuối 1920 | Tìm thấy con đường cứu nước theo cách mạng vô sản | Yêu sách của nhân dân An Nam (1919); đọc Luận cương của Lênin (7/1920); tham gia lập Đảng Cộng sản Pháp (12/1920) |\n| Cuối 1920 đến đầu 1930 | Hình thành những nội dung cơ bản về cách mạng Việt Nam | Đường Kách mệnh (1927); Cương lĩnh chính trị đầu tiên và thành lập Đảng (đầu 1930) |\n| Đầu 1930 đến đầu 1941 | Vượt qua thử thách, giữ vững đường lối | Bị bắt ở Hồng Kông (1931); về nước ngày 28/1/1941 |\n| Đầu 1941 đến 9/1969 | Tiếp tục phát triển, hoàn thiện và soi đường cho cách mạng | Tuyên ngôn Độc lập (2/9/1945); hai cuộc kháng chiến; Di chúc |\n\n## 2. Đọc bảng này thế nào?\n\nHãy đọc theo **câu hỏi mà Người phải trả lời** trong từng thời kỳ. Trước 1911: vì sao mất nước? Từ 1911: các nước làm thế nào? Từ 1920: cách mạng Việt Nam cần gì? Từ 1930: khi đường lối bị phê phán, có giữ hay không? Từ 1941: làm sao giành và giữ độc lập, rồi xây dựng đất nước?\n\nThời kỳ 1930 đến 1941 đáng chú ý với người học. Khi đó, Quốc tế Cộng sản và một số đồng chí phê phán quan điểm đặt vấn đề giải phóng dân tộc lên trước của Nguyễn Ái Quốc. Người chấp hành tổ chức nhưng vẫn giữ ý kiến. Hội nghị Trung ương 8 (5/1941) đặt nhiệm vụ giải phóng dân tộc lên hàng đầu, và thắng lợi năm 1945 chứng minh hướng đi đó. Đây là một ví dụ về **giữ chính kiến có căn cứ** mà không phá kỷ luật chung.\n\nVề câu hỏi đầu bài: nhiều nhà nghiên cứu chọn **1920**, vì đó là lúc Người chuyển từ người yêu nước thành người cộng sản và tìm thấy con đường. Nhưng nếu tiêu chí của bạn là khởi đầu, 1911 cũng có lý. Điều quan trọng là nói rõ tiêu chí.\n\n> [!EXAMPLE] Ví dụ 2: Xếp một văn bản vào đúng thời kỳ\n> **Bài toán:** xếp Đường Kách mệnh, Tuyên ngôn Độc lập và Yêu sách của nhân dân An Nam vào năm thời kỳ.\n> **Bước 1, năm:** 1927; 1945; 1919.\n> **Bước 2, thời kỳ:** Đường Kách mệnh thuộc thời kỳ thứ ba; Tuyên ngôn thuộc thời kỳ thứ năm; Yêu sách thuộc thời kỳ thứ hai.\n> **Bước 3, kiểm tra bằng nội dung:** bản Yêu sách mới đòi quyền tự do, dân chủ; Đường Kách mệnh đã nói đến đảng cách mạng và phương pháp; Tuyên ngôn khẳng định một nhà nước độc lập.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i02_value",
      "moduleId": "hcm_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Một tư tưởng của thế kỷ XX còn giá trị gì với người sinh năm 2008?",
      "summary": "Giá trị đối với cách mạng Việt Nam và đối với nhân loại, nghị quyết UNESCO năm 1987.",
      "externalUrl": "https://www.youtube.com/watch?v=YMdUcMQ0jE4",
      "contentText": "> Câu hỏi của bài: **một bạn nói: \"Độc lập có rồi, chuyện cũ học làm gì?\" Bạn chỉ ra điều gì trong tư tưởng Hồ Chí Minh vẫn đang được dùng hôm nay?**\n\nHọc xong bài này, bạn trình bày được giá trị của tư tưởng Hồ Chí Minh đối với cách mạng Việt Nam và nhân loại, có dẫn chứng *(CLO1, CLO3)*.\n\n## 1. Đối với cách mạng Việt Nam\n\n- **Đưa cách mạng giải phóng dân tộc đến thắng lợi:** từ Cách mạng Tháng Tám 1945, đến Điện Biên Phủ 1954 và thống nhất đất nước 1975.\n- **Là nền tảng tư tưởng và kim chỉ nam:** cùng với chủ nghĩa Mác - Lênin, tư tưởng Hồ Chí Minh định hướng đường lối đổi mới. Nghị quyết Đại hội XIV (1/2026) tiếp tục yêu cầu **kiên định, vận dụng và phát triển sáng tạo** nền tảng này.\n\n## 2. Đối với sự tiến bộ của nhân loại\n\n- **Mở một con đường cho các dân tộc thuộc địa:** một nước nhỏ có thể tự đứng lên giành độc lập, không chờ cách mạng ở chính quốc thắng lợi trước.\n- **Góp vào đấu tranh vì hòa bình, độc lập, dân chủ và tiến bộ xã hội** trên thế giới.\n\nTại khóa họp Đại hội đồng lần thứ 24 ở Paris (20/10 đến 20/11/1987), UNESCO thông qua **Nghị quyết 24C/18.65** về kỷ niệm 100 năm ngày sinh Chủ tịch Hồ Chí Minh vào năm 1990. Bản tiếng Việt do báo Nhân Dân giới thiệu gọi Người là \"**Anh hùng giải phóng dân tộc và Nhà văn hóa kiệt xuất của Việt Nam**\".\n\nTrả lời cho câu hỏi đầu bài: độc lập đã có, nhưng câu hỏi **độc lập để làm gì** thì mỗi thế hệ phải trả lời lại. Tự chủ về công nghệ, chăm lo cho người yếu thế, chống tham nhũng, giữ hòa bình đều là những việc đang làm và đều có gốc trong các quan điểm ta sẽ học từ Bài 3.\n\n> [!TIP] Góc nhìn Việt Nam\n> Tại Bảo tàng Hồ Chí Minh - Chi nhánh TP.HCM (Bến Nhà Rồng), người xem có thể thấy tư liệu về chuyến đi năm 1911: nhật ký cảng Sài Gòn tháng 6/1911 và trang lương của tàu Amiral Latouche-Tréville có tên **Văn Ba**. Theo báo Thanh Niên, năm trước đó bảo tàng đón hơn 500.000 lượt khách, và bảo tàng tạm đóng cửa để sửa chữa đến tháng 9/2026. Hãy kiểm tra giờ mở cửa trước khi đi. Đây cũng là cách học theo nguyên tắc lý luận gắn với thực tiễn: xem **tư liệu gốc** thay vì chỉ nghe kể.\n> Nguồn: [Báo Thanh Niên, 14/5/2026](https://thanhnien.vn/can-canh-cac-hien-vat-tu-lieu-quy-tai-bao-tang-ho-chi-minh-18526051411495626.htm)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm 1911 với 1920:** 1911 là năm ra đi tìm đường; 1920 mới là năm tìm thấy con đường cứu nước.\n> **Bỏ nhân tố chủ quan:** nếu chỉ kể hoàn cảnh, ta không giải thích được vì sao người khác cùng hoàn cảnh lại đi hướng khác.\n> **Nói tư tưởng Hồ Chí Minh là phép cộng các học thuyết:** đó là sự kế thừa có chọn lọc, trong đó chủ nghĩa Mác - Lênin quyết định bản chất.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Vẽ một trục thời gian có năm thời kỳ. Dưới mỗi thời kỳ, viết một câu hỏi mà Hồ Chí Minh phải trả lời.\n2. Xếp vào ba nhóm cơ sở: Cách mạng Tháng Mười; lòng nhân nghĩa của người Việt; tư duy độc lập; chủ nghĩa Tam dân.\n3. Chọn một năm bước ngoặt và bảo vệ lựa chọn trong 120 từ, nêu rõ tiêu chí.\n\n*Đáp án: (2) Cách mạng Tháng Mười: thực tiễn; nhân nghĩa và Tam dân: lý luận; tư duy độc lập: chủ quan. (1, 3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Nghị quyết của UNESCO tôn vinh Chủ tịch Hồ Chí Minh, báo Nhân Dân](https://nhandan.vn/nghi-quyet-cua-unesco-ton-vinh-chu-tich-ho-chi-minh-post714978.html).",
      "config": {},
      "estimatedMinutes": 18,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i02_fc",
      "moduleId": "hcm_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 2: Nguồn gốc và quá trình (8 thẻ)",
      "summary": "Cơ sở hình thành, năm thời kỳ và giá trị.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "hcm_fc02_1",
            "front": "Nguyên nhân chung khiến các phong trào yêu nước trước 1930 thất bại",
            "back": "Thiếu đường lối phù hợp với thời đại, chưa tập hợp được toàn dân"
          },
          {
            "id": "hcm_fc02_2",
            "front": "Nguồn lý luận quyết định bản chất tư tưởng Hồ Chí Minh",
            "back": "Chủ nghĩa Mác - Lênin"
          },
          {
            "id": "hcm_fc02_3",
            "front": "Ngày rời Bến Nhà Rồng",
            "back": "5/6/1911, với tên Văn Ba"
          },
          {
            "id": "hcm_fc02_4",
            "front": "Tháng 7/1920 có sự kiện gì?",
            "back": "Đọc Luận cương của Lênin về vấn đề dân tộc và thuộc địa"
          },
          {
            "id": "hcm_fc02_5",
            "front": "Đường Kách mệnh xuất bản năm nào?",
            "back": "{1927}"
          },
          {
            "id": "hcm_fc02_6",
            "front": "Ngày về nước sau 30 năm",
            "back": "28/1/1941"
          },
          {
            "id": "hcm_fc02_7",
            "front": "Nghị quyết UNESCO về kỷ niệm 100 năm ngày sinh Hồ Chí Minh",
            "back": "Nghị quyết 24C/18.65, năm 1987"
          },
          {
            "id": "hcm_fc02_8",
            "front": "Thời kỳ vượt qua thử thách, giữ vững đường lối",
            "back": "Đầu 1930 đến đầu 1941"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i02_quiz",
      "moduleId": "hcm_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 2: Nguồn gốc và quá trình (8 câu • 10 phút)",
      "summary": "Kiểm tra cơ sở, năm thời kỳ và giá trị.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "hcm_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Nguyễn Tất Thành ra đi tìm đường cứu nước ngày nào?",
            "options": [
              {
                "id": "a",
                "text": "3/2/1930"
              },
              {
                "id": "b",
                "text": "19/5/1911"
              },
              {
                "id": "c",
                "text": "5/6/1911"
              },
              {
                "id": "d",
                "text": "28/1/1941"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ngày 5/6/1911, Người rời Bến Nhà Rồng; ngày 28/1/1941 là ngày về nước.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "hcm_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Nguồn nào quyết định bản chất của tư tưởng Hồ Chí Minh theo giáo trình?",
            "options": [
              {
                "id": "a",
                "text": "Chủ nghĩa Mác - Lênin"
              },
              {
                "id": "b",
                "text": "Nho giáo"
              },
              {
                "id": "c",
                "text": "Chủ nghĩa Tam dân"
              },
              {
                "id": "d",
                "text": "Tư tưởng Khai sáng Pháp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ba nguồn còn lại được kế thừa có chọn lọc; chủ nghĩa Mác - Lênin cho thế giới quan và phương pháp luận.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "hcm_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Nghị quyết 24C/18.65 của UNESCO được thông qua năm nào?",
            "options": [
              {
                "id": "a",
                "text": "{1969}"
              },
              {
                "id": "b",
                "text": "{1987}"
              },
              {
                "id": "c",
                "text": "{1975}"
              },
              {
                "id": "d",
                "text": "{1990}"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nghị quyết thông qua năm 1987 để kỷ niệm vào năm 1990.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "hcm_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao năm 1920 được coi là bước ngoặt?",
            "options": [
              {
                "id": "a",
                "text": "Người rời Tổ quốc lần đầu tiên"
              },
              {
                "id": "b",
                "text": "Người đọc Tuyên ngôn Độc lập"
              },
              {
                "id": "c",
                "text": "Người về nước lãnh đạo cách mạng"
              },
              {
                "id": "d",
                "text": "Người tìm thấy con đường cứu nước theo cách mạng vô sản"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đọc Luận cương của Lênin (7/1920) và tham gia lập Đảng Cộng sản Pháp (12/1920) đánh dấu bước chuyển này.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "hcm_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Sự kiện nào thuộc cơ sở thực tiễn thế giới?",
            "options": [
              {
                "id": "a",
                "text": "Phong trào Cần Vương"
              },
              {
                "id": "b",
                "text": "Truyền thống nhân nghĩa"
              },
              {
                "id": "c",
                "text": "Tư duy độc lập của Hồ Chí Minh"
              },
              {
                "id": "d",
                "text": "Cách mạng Tháng Mười Nga 1917"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cần Vương là thực tiễn trong nước; nhân nghĩa là cơ sở lý luận; tư duy độc lập là nhân tố chủ quan.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "hcm_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Hồ Chí Minh tiếp thu Nho giáo theo cách nào?",
            "options": [
              {
                "id": "a",
                "text": "Tiếp nhận toàn bộ"
              },
              {
                "id": "b",
                "text": "Bác bỏ hoàn toàn"
              },
              {
                "id": "c",
                "text": "Chọn điều phù hợp như tu dưỡng đạo đức, bỏ quan niệm đẳng cấp"
              },
              {
                "id": "d",
                "text": "Chỉ dùng để làm thơ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kế thừa có chọn lọc là nguyên tắc chung với mọi nguồn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "hcm_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Trong nhóm, ý kiến có căn cứ của bạn bị đa số bác. Cách làm nào gần với bài học 1930 đến 1941 nhất?",
            "options": [
              {
                "id": "a",
                "text": "Làm theo quyết định chung, ghi lại lập luận của mình và chờ bằng chứng để bàn lại"
              },
              {
                "id": "b",
                "text": "Bỏ nhóm và làm một mình"
              },
              {
                "id": "c",
                "text": "Nói là mình sai cho xong"
              },
              {
                "id": "d",
                "text": "Âm thầm làm ngược quyết định"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giữ chính kiến có căn cứ và tôn trọng kỷ luật chung có thể đi cùng nhau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "hcm_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn cần chứng minh Nguyễn Tất Thành làm việc trên tàu năm 1911. Nguồn nào mạnh nhất?",
            "options": [
              {
                "id": "a",
                "text": "Một video ngắn có nhạc nền"
              },
              {
                "id": "b",
                "text": "Trang lương của tàu có tên Văn Ba, do bảo tàng trưng bày"
              },
              {
                "id": "c",
                "text": "Lời kể lại trên một diễn đàn"
              },
              {
                "id": "d",
                "text": "Một bức tranh vẽ sau này"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tư liệu gốc cùng thời có giá trị hơn lời kể lại hay tác phẩm sáng tác sau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 2"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i03_independence",
      "moduleId": "hcm_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Độc lập là đủ, hay độc lập để làm gì? Tư tưởng về độc lập dân tộc",
      "summary": "Bốn nội dung về độc lập dân tộc và năm luận điểm về cách mạng giải phóng dân tộc.",
      "externalUrl": "https://www.youtube.com/watch?v=Yf5iXUJk1vg",
      "contentText": "> Câu hỏi của bài: **một nước có cờ, có quốc ca, có ghế ở Liên Hợp Quốc nhưng người dân vẫn đói và không được đi học. Theo Hồ Chí Minh, nước đó đã độc lập chưa?**\n\nHọc xong bài này, bạn trình bày được bốn nội dung về độc lập dân tộc và những luận điểm chính về cách mạng giải phóng dân tộc *(CLO1)*.\n\n## 1. Vấn đề độc lập dân tộc\n\n1. **Độc lập, tự do là quyền thiêng liêng của mọi dân tộc.** Tuyên ngôn Độc lập năm 1945 đi từ quyền của con người đến quyền của dân tộc: \"dân tộc nào cũng có quyền sống, quyền sung sướng và quyền tự do\". Năm 1966, giữa lúc chiến tranh ác liệt, Người khẳng định \"**Không có gì quý hơn độc lập, tự do**\".\n2. **Độc lập phải gắn với tự do, hạnh phúc của nhân dân.** Đây là câu trả lời cho câu hỏi đầu bài. Trong thư gửi ủy ban nhân dân các cấp ngày 17/10/1945, Người viết: \"nếu nước độc lập mà dân không hưởng hạnh phúc tự do, thì độc lập cũng chẳng có nghĩa lý gì\".\n3. **Độc lập phải thật sự và hoàn toàn:** tự chủ về chính trị, quốc phòng, ngoại giao, kinh tế, chứ không phải độc lập trên giấy.\n4. **Độc lập gắn liền với thống nhất và toàn vẹn lãnh thổ:** \"Nước Việt Nam là một, dân tộc Việt Nam là một\".\n\n## 2. Cách mạng giải phóng dân tộc\n\n| Luận điểm | Diễn giải |\n| :--- | :--- |\n| Con đường | Muốn thắng lợi phải đi theo cách mạng vô sản |\n| Lãnh đạo | Phải do Đảng Cộng sản lãnh đạo |\n| Lực lượng | Đại đoàn kết toàn dân tộc, lấy liên minh công - nông làm nền tảng |\n| Tính chủ động | Cần chủ động, sáng tạo, có khả năng thắng lợi trước cách mạng ở chính quốc |\n| Phương pháp | Bạo lực cách mạng, kết hợp đấu tranh chính trị và vũ trang; tận dụng mọi khả năng hòa bình |\n\nLuận điểm thứ tư là đóng góp lớn. Thời đó, nhiều người cho rằng thuộc địa phải chờ cách mạng ở các nước tư bản thắng lợi. Hồ Chí Minh lập luận rằng thuộc địa là nơi chủ nghĩa đế quốc dựa vào để sống, nên nhân dân thuộc địa có thể đứng lên trước, và thắng lợi ấy còn giúp cách mạng ở chính quốc.\n\n> [!EXAMPLE] Ví dụ 1: Từ quyền con người đến quyền dân tộc\n> **Tiền đề:** Tuyên ngôn 1945 mở đầu bằng cách dẫn Tuyên ngôn Độc lập 1776 của Mỹ và bản Tuyên ngôn của Cách mạng Pháp, đều nói về quyền của **con người**.\n> **Bước suy rộng:** Hồ Chí Minh suy ra \"tất cả các dân tộc trên thế giới đều sinh ra bình đẳng\".\n> **Kết luận:** nếu các nước đó tôn trọng tuyên ngôn của chính mình thì phải tôn trọng độc lập của Việt Nam.\n> **Bài học lập luận:** bắt đầu từ điều người nghe đã công nhận, rồi đi đến điều mình muốn chứng minh.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i03_socialism",
      "moduleId": "hcm_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Chủ nghĩa xã hội trông như thế nào trong bữa cơm của người dân?",
      "summary": "Đặc trưng, mục tiêu, động lực của chủ nghĩa xã hội và thời kỳ quá độ ở Việt Nam.",
      "externalUrl": "https://www.youtube.com/watch?v=aiCYpP1e9-w",
      "contentText": "> Câu hỏi của bài: **nếu phải giải thích chủ nghĩa xã hội cho một cô bán hàng ngoài chợ mà không dùng từ chuyên môn, bạn nói thế nào?**\n\nHọc xong bài này, bạn nêu được đặc trưng, mục tiêu, động lực của chủ nghĩa xã hội và đặc điểm của thời kỳ quá độ ở Việt Nam theo tư tưởng Hồ Chí Minh *(CLO1, CLO3)*.\n\n## 1. Chủ nghĩa xã hội là gì?\n\nHồ Chí Minh thường giải thích chủ nghĩa xã hội bằng lời giản dị: làm sao cho dân giàu, nước mạnh, mọi người được ăn no, mặc ấm, được học hành, ốm đau có thuốc, già được nghỉ ngơi. Với cô bán hàng, bạn có thể nói: đó là xã hội mà **người lao động là chủ**, ai làm nhiều thì hưởng nhiều, người yếu thế không bị bỏ lại. Giáo trình tóm tắt thành bốn đặc trưng:\n\n| Lĩnh vực | Đặc trưng |\n| :--- | :--- |\n| Chính trị | Xã hội có chế độ dân chủ, nhân dân làm chủ |\n| Kinh tế | Phát triển cao, dựa trên lực lượng sản xuất hiện đại và chế độ công hữu tư liệu sản xuất chủ yếu |\n| Văn hóa, đạo đức, xã hội | Trình độ cao, công bằng, hợp lý, quan hệ tốt đẹp giữa người với người |\n| Chủ thể | Công trình tập thể của nhân dân dưới sự lãnh đạo của Đảng |\n\n## 2. Mục tiêu và động lực\n\n**Mục tiêu** cũng đi theo bốn mặt: chế độ dân chủ; nền kinh tế phát triển gắn với đời sống nhân dân; nền văn hóa dân tộc, khoa học, đại chúng; quan hệ xã hội dân chủ, công bằng, văn minh.\n\n**Động lực** quan trọng nhất là con người, tức là lợi ích, quyền làm chủ và sức mạnh đoàn kết của nhân dân. Kèm theo đó phải trừ những lực cản: chủ nghĩa cá nhân, tham ô, lãng phí, quan liêu, chia rẽ, chủ quan, bảo thủ.\n\n## 3. Thời kỳ quá độ ở Việt Nam\n\nTheo Hồ Chí Minh, đặc điểm lớn nhất là Việt Nam đi lên từ **một nước nông nghiệp lạc hậu, không trải qua giai đoạn phát triển tư bản chủ nghĩa**. Mâu thuẫn chính là giữa yêu cầu phát triển cao và điểm xuất phát thấp. Vì thế đây là thời kỳ cải biến sâu sắc, khó khăn và lâu dài. Người nhắc bốn nguyên tắc: xây dựng trên nền tảng chủ nghĩa Mác - Lênin; giữ vững độc lập dân tộc; đoàn kết và học kinh nghiệm các nước anh em nhưng **không giáo điều**; xây đi đôi với chống.\n\n> [!EXAMPLE] Ví dụ 2: Đo mục tiêu bằng con số và bằng đời sống\n> **Dữ liệu:** Nghị quyết Đại hội XIV đặt mục tiêu giai đoạn 2026-2030: tăng trưởng GDP từ 10%/năm trở lên, GDP bình quân đầu người năm 2030 khoảng 8.500 USD, HDI khoảng 0,8.\n> **Đọc bằng quan điểm của bài:** hai số đầu nói về kinh tế. HDI cộng thêm sức khỏe và giáo dục, nên gần với cách hiểu ăn no, được học, được chữa bệnh.\n> **Câu hỏi phải đặt thêm:** phần tăng trưởng đến với ai? Trẻ em vùng cao, người lao động tự do có được hưởng không?\n> **Kết luận:** tăng trưởng là điều kiện, đời sống của nhân dân mới là thước đo.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i03_link",
      "moduleId": "hcm_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Đi trước, đi sau hay đi cùng? Mối quan hệ giữa độc lập dân tộc và chủ nghĩa xã hội",
      "summary": "Quan hệ hai chiều, điều kiện bảo đảm và cách vận dụng hiện nay.",
      "externalUrl": "https://www.youtube.com/watch?v=Ri0O9J_oIeA",
      "contentText": "> Câu hỏi của bài: **một công ty Việt Nam mua toàn bộ công nghệ lõi từ một nhà cung cấp nước ngoài vì rẻ và nhanh. Ở góc độ độc lập dân tộc gắn với chủ nghĩa xã hội, bạn hỏi thêm điều gì trước khi khen hay chê?**\n\nHọc xong bài này, bạn giải thích được mối quan hệ giữa độc lập dân tộc và chủ nghĩa xã hội và vận dụng để phân tích một vấn đề hiện nay *(CLO1, CLO3, CLO5)*.\n\n## 1. Quan hệ hai chiều\n\n- **Độc lập dân tộc là cơ sở, tiền đề** để tiến lên chủ nghĩa xã hội. Chưa có độc lập thì nhân dân không có quyền chọn con đường của mình.\n- **Chủ nghĩa xã hội là điều kiện bảo đảm nền độc lập vững chắc.** Dân giàu, nước mạnh, xã hội công bằng thì độc lập mới giữ được lâu.\n\nVì vậy, câu trả lời cho tên bài là **đi cùng**: có thứ tự trước sau trong từng giai đoạn, nhưng không tách rời về mục tiêu.\n\nCó ba điều kiện để giữ mối quan hệ này: sự lãnh đạo của Đảng Cộng sản; khối đại đoàn kết toàn dân tộc với nền tảng là liên minh công - nông; và gắn bó với cách mạng thế giới, tức là đoàn kết quốc tế.\n\n## 2. Vận dụng trong giai đoạn hiện nay\n\nGiáo trình nêu các hướng: kiên định mục tiêu và con đường; phát huy dân chủ xã hội chủ nghĩa; củng cố hệ thống chính trị; đấu tranh với suy thoái về tư tưởng, đạo đức, lối sống. Với người học ngành kinh tế, công nghệ hay sức khỏe, có thể đổi các hướng đó thành ba câu hỏi:\n\n1. Việc này làm ta **tự chủ** hơn hay phụ thuộc hơn?\n2. **Ai được hưởng lợi**, ai chịu thiệt?\n3. Người bị ảnh hưởng có được **biết và được bàn** không?\n\nTrở lại công ty ở đầu bài. Mua công nghệ không sai. Độc lập không có nghĩa là đóng cửa. Điều cần hỏi là: có phương án thay thế khi nhà cung cấp dừng bán không, kỹ sư trong nước có được học để làm chủ dần không, dữ liệu của khách hàng nằm ở đâu. Trả lời được ba điều đó, ta mới có căn cứ để khen hay chê.\n\n> [!TIP] Góc nhìn Việt Nam\n> **Nghị quyết Đại hội XIV** (Đại hội họp từ 19 đến 23/1/2026 tại Hà Nội) đặt hai mốc: đến **2030**, Việt Nam là nước đang phát triển có công nghiệp hiện đại, thu nhập trung bình cao; đến **2045**, là nước phát triển, thu nhập cao. Hai mốc này rơi vào 100 năm thành lập Đảng và 100 năm lập nước. Cách đọc theo bài học: mốc kinh tế luôn đi cùng yêu cầu giữ vững độc lập, tự chủ và nâng cao đời sống nhân dân.\n> Nguồn: [Báo điện tử Chính phủ, toàn văn Nghị quyết Đại hội XIV, 2026](https://xaydungchinhsach.chinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-119260206221643667.htm)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Cho rằng thuộc địa phải chờ chính quốc:** Hồ Chí Minh khẳng định ngược lại, cách mạng giải phóng dân tộc có thể thắng lợi trước.\n> **Coi độc lập là đích cuối cùng:** độc lập phải gắn với tự do, hạnh phúc của nhân dân.\n> **Hiểu bạo lực cách mạng là chỉ dùng vũ khí:** đó là sức mạnh của quần chúng, gồm cả đấu tranh chính trị và vũ trang, và luôn tìm khả năng hòa bình trước.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết lại bốn nội dung về độc lập dân tộc, mỗi nội dung một câu của riêng bạn.\n2. Nối động lực và lực cản: (a) quyền làm chủ của dân; (b) lãng phí; (c) đoàn kết; (d) quan liêu.\n3. Chọn một tin kinh tế trong tuần và trả lời ba câu hỏi vận dụng ở mục 2.\n\n*Đáp án: (2) Động lực: a, c. Lực cản: b, d. (1, 3) Đối chiếu với bài học, bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Toàn văn Tuyên ngôn Độc lập, báo Nhân Dân](https://nhandan.vn/post-713015.html).\n- [Bài về lời kêu gọi ngày 17/7/1966, báo Nhân Dân, 5/6/2026](https://nhandan.vn/khang-dinh-chan-ly-khong-co-gi-quy-hon-doc-lap-tu-do-post967221.html).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i03_fc",
      "moduleId": "hcm_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 3: Độc lập và chủ nghĩa xã hội (8 thẻ)",
      "summary": "Độc lập dân tộc, chủ nghĩa xã hội và mối quan hệ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "hcm_fc03_1",
            "front": "Bốn nội dung về độc lập dân tộc",
            "back": "Quyền thiêng liêng; gắn với tự do, hạnh phúc; thật sự, hoàn toàn; gắn với thống nhất"
          },
          {
            "id": "hcm_fc03_2",
            "front": "Câu \"Không có gì quý hơn độc lập, tự do\" nằm trong văn bản nào?",
            "back": "Lời kêu gọi đồng bào và chiến sĩ cả nước, 17/7/1966"
          },
          {
            "id": "hcm_fc03_3",
            "front": "Lực lượng của cách mạng giải phóng dân tộc",
            "back": "Toàn dân tộc, nền tảng là liên minh công - nông"
          },
          {
            "id": "hcm_fc03_4",
            "front": "Quan hệ với cách mạng ở chính quốc",
            "back": "Chủ động, có thể thắng lợi trước"
          },
          {
            "id": "hcm_fc03_5",
            "front": "Động lực quan trọng nhất của chủ nghĩa xã hội",
            "back": "Con người, nhân dân"
          },
          {
            "id": "hcm_fc03_6",
            "front": "Đặc điểm lớn nhất của thời kỳ quá độ ở Việt Nam",
            "back": "Từ nước nông nghiệp lạc hậu, không qua giai đoạn phát triển tư bản chủ nghĩa"
          },
          {
            "id": "hcm_fc03_7",
            "front": "Độc lập dân tộc có vai trò gì đối với chủ nghĩa xã hội?",
            "back": "Là cơ sở, tiền đề"
          },
          {
            "id": "hcm_fc03_8",
            "front": "Chủ nghĩa xã hội có vai trò gì đối với độc lập?",
            "back": "Là điều kiện bảo đảm độc lập vững chắc"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i03_quiz",
      "moduleId": "hcm_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 3: Độc lập và chủ nghĩa xã hội (8 câu • 10 phút)",
      "summary": "Kiểm tra độc lập dân tộc, chủ nghĩa xã hội và mối quan hệ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "hcm_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Câu \"Không có gì quý hơn độc lập, tự do\" được Hồ Chí Minh nêu trong lời kêu gọi ngày nào?",
            "options": [
              {
                "id": "a",
                "text": "2/9/1945"
              },
              {
                "id": "b",
                "text": "19/12/1946"
              },
              {
                "id": "c",
                "text": "17/7/1966"
              },
              {
                "id": "d",
                "text": "10/5/1969"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ngày 17/7/1966 là ngày ra Lời kêu gọi đồng bào và chiến sĩ cả nước.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "hcm_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Theo Hồ Chí Minh, cách mạng giải phóng dân tộc phải đi theo con đường nào?",
            "options": [
              {
                "id": "a",
                "text": "Cách mạng vô sản"
              },
              {
                "id": "b",
                "text": "Cải lương xin quyền từ thực dân"
              },
              {
                "id": "c",
                "text": "Khôi phục chế độ phong kiến"
              },
              {
                "id": "d",
                "text": "Chờ nước khác giải phóng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đây là kết luận Người rút ra sau khi khảo sát nhiều cuộc cách mạng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "hcm_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Động lực quan trọng nhất của chủ nghĩa xã hội là gì?",
            "options": [
              {
                "id": "a",
                "text": "Vốn vay nước ngoài"
              },
              {
                "id": "b",
                "text": "Con người, nhân dân"
              },
              {
                "id": "c",
                "text": "Tài nguyên thiên nhiên"
              },
              {
                "id": "d",
                "text": "Máy móc"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các nguồn lực khác chỉ phát huy qua con người.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "hcm_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Ý nào nói đúng về quan hệ giữa cách mạng ở thuộc địa và ở chính quốc?",
            "options": [
              {
                "id": "a",
                "text": "Thuộc địa phải chờ chính quốc thắng lợi"
              },
              {
                "id": "b",
                "text": "Hai cuộc cách mạng không liên quan"
              },
              {
                "id": "c",
                "text": "Chính quốc phải chờ thuộc địa"
              },
              {
                "id": "d",
                "text": "Thuộc địa có thể chủ động và thắng lợi trước"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hai bên có quan hệ khăng khít và bình đẳng; thuộc địa có thể thắng lợi trước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "hcm_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao chủ nghĩa xã hội bảo đảm cho độc lập dân tộc?",
            "options": [
              {
                "id": "a",
                "text": "Vì nó thay thế hoàn toàn quốc phòng"
              },
              {
                "id": "b",
                "text": "Vì khi đó không cần quan hệ với nước ngoài"
              },
              {
                "id": "c",
                "text": "Vì nó ra đời trước độc lập"
              },
              {
                "id": "d",
                "text": "Vì dân giàu, nước mạnh, xã hội công bằng tạo sức mạnh giữ độc lập"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sức mạnh bên trong là chỗ dựa lâu dài của độc lập.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "hcm_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc \"không giáo điều\" khi học kinh nghiệm nước khác nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Không học nước nào cả"
              },
              {
                "id": "b",
                "text": "Sao chép đúng từng bước"
              },
              {
                "id": "c",
                "text": "Học có chọn lọc và điều chỉnh theo điều kiện Việt Nam"
              },
              {
                "id": "d",
                "text": "Chỉ học nước giàu nhất"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mỗi nước có điểm xuất phát khác nhau nên không có khuôn chung.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "hcm_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Một tỉnh khoe GDP tăng cao nhưng bệnh viện huyện thiếu thuốc. Nhận xét nào sát với tư tưởng Hồ Chí Minh nhất?",
            "options": [
              {
                "id": "a",
                "text": "Tăng trưởng cần, nhưng phải đo bằng đời sống người dân"
              },
              {
                "id": "b",
                "text": "GDP cao là đã đạt mục tiêu"
              },
              {
                "id": "c",
                "text": "Tăng trưởng là điều xấu"
              },
              {
                "id": "d",
                "text": "Y tế không liên quan đến chủ nghĩa xã hội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Độc lập và phát triển chỉ có nghĩa khi dân được hưởng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "hcm_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn tranh luận về việc mua phần mềm nước ngoài cho trường. Lập luận nào có cơ sở nhất?",
            "options": [
              {
                "id": "a",
                "text": "Hàng ngoại luôn tốt hơn"
              },
              {
                "id": "b",
                "text": "So sánh chi phí, quyền kiểm soát dữ liệu, phương án thay thế và nguồn số liệu cho từng ý"
              },
              {
                "id": "c",
                "text": "Cấm hết phần mềm nước ngoài"
              },
              {
                "id": "d",
                "text": "Theo ý người nói to nhất"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tự chủ không phải là đóng cửa; lập luận cần tiêu chí và bằng chứng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 3"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i04_party",
      "moduleId": "hcm_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Người lãnh đạo mà lại là đầy tớ? Tư tưởng về Đảng Cộng sản Việt Nam",
      "summary": "Tính tất yếu, vai trò lãnh đạo và yêu cầu Đảng phải trong sạch, vững mạnh.",
      "externalUrl": "https://www.youtube.com/watch?v=eex_DK1UtS4",
      "contentText": "> Câu hỏi của bài: **trong Di chúc, Hồ Chí Minh vừa gọi Đảng là \"đảng cầm quyền\" vừa yêu cầu làm \"đầy tớ\" của nhân dân. Hai điều này có mâu thuẫn không?**\n\nHọc xong bài này, bạn giải thích được vì sao cần có Đảng và nêu các yêu cầu để Đảng trong sạch, vững mạnh *(CLO1)*.\n\n## 1. Tính tất yếu và vai trò lãnh đạo\n\nLực lượng của nhân dân rất lớn, nhưng muốn thành sức mạnh thì phải được tổ chức và dẫn đường. Hồ Chí Minh ví cách mạng như con thuyền, còn Đảng như người cầm lái: lái có vững thì thuyền mới chạy.\n\nVề sự ra đời, Lênin nêu công thức gồm chủ nghĩa Mác và phong trào công nhân. Hồ Chí Minh bổ sung một yếu tố rút ra từ Việt Nam: **phong trào yêu nước**. Lý do là phong trào này có trước, rất rộng và cùng mục tiêu giải phóng dân tộc với phong trào công nhân. Vì vậy, Đảng vừa là đảng của giai cấp công nhân, vừa là đảng của nhân dân lao động và của dân tộc.\n\n## 2. Đảng phải trong sạch, vững mạnh\n\nHồ Chí Minh nói đến Đảng ở hai mặt: **đạo đức** và **văn minh**. Đảng có đạo đức khi mục tiêu là độc lập cho dân tộc, hạnh phúc cho nhân dân. Đảng văn minh khi đại diện cho trí tuệ của dân tộc, hoạt động trong khuôn khổ Hiến pháp và pháp luật, và cán bộ là tấm gương. Các nguyên tắc hoạt động chính gồm:\n\n| Nguyên tắc | Hiểu nhanh |\n| :--- | :--- |\n| Lấy chủ nghĩa Mác - Lênin làm nền tảng | Vận dụng cho hợp hoàn cảnh, không giáo điều |\n| Tập trung dân chủ | Bàn thì tự do nêu ý kiến; quyết rồi thì cùng làm |\n| Tự phê bình và phê bình | Như rửa mặt hằng ngày; nói đúng việc, có tình đồng chí |\n| Kỷ luật nghiêm minh, tự giác | Mọi đảng viên bình đẳng trước kỷ luật |\n| Đoàn kết, thống nhất | Di chúc: giữ gìn \"như giữ gìn con ngươi của mắt mình\" |\n| Liên hệ mật thiết với nhân dân | Dựa vào dân để xây dựng Đảng |\n\nGiờ có thể trả lời câu hỏi đầu bài: **không mâu thuẫn**. Lãnh đạo nói về trách nhiệm dẫn đường. Đầy tớ nói về mục đích: quyền lực được dùng cho ai. Di chúc nối hai ý này bằng yêu cầu đạo đức: mỗi đảng viên và cán bộ phải \"thật sự cần kiệm liêm chính, chí công vô tư\".\n\n> [!EXAMPLE] Ví dụ 1: Phê bình đúng cách trong một nhóm học tập\n> **Tình huống:** trưởng nhóm tự sửa bài của mọi người vào phút chót, không báo ai.\n> **Cách nói chưa tốt:** \"Bạn lúc nào cũng độc đoán.\"\n> **Cách nói theo bài học:** \"Phần 2 bị đổi số liệu lúc 23 giờ mà nhóm không biết. Lần sau mình thống nhất khóa bản cuối trước 20 giờ nhé. Mình cũng có lỗi là gửi trễ.\"\n> **Vì sao tốt hơn:** nói về việc, không nói về người; có đề nghị sửa; có tự phê bình.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i04_state",
      "moduleId": "hcm_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Quyền lực nằm ở đâu? Nhà nước của dân, do dân, vì dân",
      "summary": "Nhà nước dân chủ, nhà nước pháp quyền và nhà nước trong sạch, vững mạnh.",
      "externalUrl": "https://www.youtube.com/watch?v=E57cUA7G2As",
      "contentText": "> Câu hỏi của bài: **một người dân đi làm giấy khai sinh cho con. Theo tư tưởng Hồ Chí Minh, ai là chủ trong căn phòng đó, và điều gì phải xảy ra để câu trả lời ấy không chỉ nằm trên giấy?**\n\nHọc xong bài này, bạn phân biệt được \"của dân\", \"do dân\", \"vì dân\" và nêu đặc điểm của nhà nước pháp quyền *(CLO1, CLO3)*.\n\n## 1. Nhà nước dân chủ\n\nTrong bài Dân vận (1949), dưới đề mục \"Nước ta là nước dân chủ\", Hồ Chí Minh viết: \"Bao nhiêu quyền hạn đều của dân\" và kết lại: \"**quyền hành và lực lượng đều ở nơi dân**\". Từ đó có ba ý:\n\n| Cụm từ | Trả lời câu hỏi | Biểu hiện |\n| :--- | :--- | :--- |\n| Của dân | Quyền lực thuộc về ai? | Dân bầu, dân kiểm soát, dân có quyền bãi miễn đại biểu không xứng đáng |\n| Do dân | Ai dựng nên và nuôi bộ máy? | Dân góp ý, đóng thuế, tham gia quản lý; dân làm chủ và cũng có nghĩa vụ |\n| Vì dân | Phục vụ ai? | Không đặc quyền; lấy lợi ích của dân làm mục tiêu |\n\nThư ngày 17/10/1945 nói gọn ý thứ ba: \"**Việc gì lợi cho dân, ta phải hết sức làm. Việc gì hại đến dân, ta phải hết sức tránh.**\"\n\n## 2. Nhà nước pháp quyền\n\n- **Hợp hiến, hợp pháp:** chính quyền phải do dân bầu ra. Tổng tuyển cử đầu tiên diễn ra ngày 6/1/1946 và Hiến pháp đầu tiên được thông qua ngày 9/11/1946, khi đất nước còn muôn vàn khó khăn.\n- **Thượng tôn pháp luật:** quản lý bằng luật, luật phải đi vào đời sống, cán bộ phải gương mẫu chấp hành.\n- **Pháp quyền nhân nghĩa:** luật bảo vệ quyền con người và có tính khuyến thiện. Nghiêm minh nhưng không vô cảm.\n\n## 3. Nhà nước trong sạch, vững mạnh\n\nCũng trong bức thư tháng 10/1945, chỉ sau ngày lập nước hơn sáu tuần, Hồ Chí Minh nêu sáu lỗi của cán bộ: **trái phép, cậy thế, hủ hóa, tư túng, chia rẽ, kiêu ngạo**. Người cũng nhiều lần gọi tham ô, lãng phí, quan liêu là giặc nội xâm. Muốn phòng những lỗi này phải kiểm soát quyền lực, và người kiểm soát quan trọng nhất là nhân dân.\n\n> [!EXAMPLE] Ví dụ 2: Phòng làm giấy khai sinh\n> **Của dân:** người dân là chủ. Họ có quyền biết quy trình, thời hạn, phí, và có quyền khiếu nại.\n> **Do dân:** tiền lương và thiết bị ở đây từ thuế của dân; dân cũng phải khai đúng sự thật.\n> **Vì dân:** hồ sơ đơn giản, hẹn đúng giờ, có người hướng dẫn cho ai không dùng được điện thoại.\n> **Phép thử:** nếu người dân phải nhờ quen biết mới xong việc thì cụm \"của dân\" mới chỉ nằm trên giấy.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i04_apply",
      "moduleId": "hcm_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Nhìn chính quyền gần nhà bằng con mắt của người làm chủ",
      "summary": "Vận dụng vào xây dựng Đảng, xây dựng Nhà nước và quyền, trách nhiệm của sinh viên.",
      "externalUrl": "https://www.youtube.com/watch?v=dnMCD3MGGFo",
      "contentText": "> Câu hỏi của bài: **số liệu cho thấy phần lớn hồ sơ công được nộp trực tuyến. Con số đó đã đủ để kết luận nhà nước phục vụ dân tốt chưa?**\n\nHọc xong bài này, bạn vận dụng tư tưởng Hồ Chí Minh để nhận xét một dịch vụ công, có số liệu và có đề nghị *(CLO3, CLO5)*.\n\n## 1. Xây dựng Đảng\n\nNghị quyết Đại hội XIV tiếp tục đặt nhiệm vụ xây dựng, chỉnh đốn Đảng và hệ thống chính trị **trong sạch, vững mạnh toàn diện**. Đối chiếu với tư tưởng Hồ Chí Minh, có ba việc phải làm cùng lúc: đề ra đường lối đúng, tổ chức thực hiện tốt, và **chỉnh đốn thường xuyên** chứ không đợi có sai phạm mới sửa.\n\n## 2. Xây dựng Nhà nước\n\nNghị quyết cũng khẳng định Nhà nước pháp quyền xã hội chủ nghĩa Việt Nam **của Nhân dân, do Nhân dân, vì Nhân dân**. Các việc chính: hoàn thiện pháp luật, cải cách hành chính, tinh gọn bộ máy, xây dựng đội ngũ cán bộ đủ đức và tài, kiểm soát quyền lực, chống tham nhũng, lãng phí, tiêu cực.\n\n> [!TIP] Góc nhìn Việt Nam\n> Từ 1/7/2025, chính quyền địa phương được tổ chức theo hai cấp: tỉnh và xã. Sau một năm, theo Vietnam+, cả nước tiếp nhận hơn **42,5 triệu** hồ sơ; **91,74%** nộp trực tuyến; hơn 95% giải quyết đúng hạn; mức hài lòng của người dân đạt **83,08%**. Báo cũng nêu điều chưa được: cấp xã quá tải, thiếu người chuyên môn, dữ liệu chưa thông suốt. Đọc bằng tư tưởng Hồ Chí Minh: thành tích là đáng ghi nhận, nhưng gần 17% còn lại cũng là **chủ**, và phải hỏi vì sao họ chưa hài lòng.\n> Nguồn: [Vietnam+, 5/7/2026](https://www.vietnamplus.vn/chinh-quyen-dia-phuong-2-cap-tu-tinh-gon-bo-may-den-quan-tri-hien-dai-post1122418.vnp)\n\n## 3. Sinh viên làm được gì?\n\n1. **Biết quyền của mình:** bầu cử từ đủ 18 tuổi, góp ý dự thảo văn bản, khiếu nại đúng nơi.\n2. **Góp ý có căn cứ:** nêu việc cụ thể, thời gian, bằng chứng và đề nghị. Tránh suy đoán về cá nhân.\n3. **Giúp người khác làm chủ:** hướng dẫn ông bà dùng dịch vụ công trực tuyến cũng là vận dụng bài học này.\n\nTrả lời câu hỏi đầu bài: **chưa đủ**. Tỷ lệ nộp trực tuyến đo cách nộp, chưa đo người dân có tự làm được không, có phải đi lại không và có hài lòng không.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm công thức ra đời của Đảng:** với Việt Nam có thêm phong trào yêu nước, không chỉ hai yếu tố.\n> **Lẫn \"do dân\" với \"vì dân\":** \"do dân\" nói ai dựng nên và nuôi bộ máy; \"vì dân\" nói bộ máy phục vụ ai.\n> **Hiểu pháp quyền chỉ là phạt nặng:** Hồ Chí Minh nói đến pháp quyền nhân nghĩa, nghiêm minh đi cùng nhân đạo và giáo dục.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào của dân, do dân, vì dân: (a) dân nộp thuế; (b) dân bãi miễn đại biểu; (c) miễn học phí cho trẻ em; (d) dân góp ý dự thảo luật.\n2. Viết lại một lời phê bình bạn từng nghe theo mẫu ở Ví dụ 1.\n3. Vào một cổng dịch vụ công, thử tìm thủ tục mà gia đình bạn từng làm. Ghi hai điểm dễ và một điểm khó. Không nhập dữ liệu cá nhân.\n\n*Đáp án: (1) a: do dân; b: của dân; c: vì dân; d: do dân. (2, 3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Bài viết có trích thư ngày 17/10/1945, báo Nhân Dân, 3/9/2020](https://nhandan.vn/viec-gi-loi-cho-dan-ta-phai-het-suc-lam-post615409.html).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i04_fc",
      "moduleId": "hcm_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 4: Đảng và Nhà nước (8 thẻ)",
      "summary": "Đảng Cộng sản Việt Nam và nhà nước của dân, do dân, vì dân.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "hcm_fc04_1",
            "front": "Ba yếu tố dẫn đến sự ra đời của Đảng Cộng sản Việt Nam",
            "back": "Chủ nghĩa Mác - Lênin, phong trào công nhân, phong trào yêu nước"
          },
          {
            "id": "hcm_fc04_2",
            "front": "Tập trung dân chủ nghĩa là gì?",
            "back": "Bàn bạc dân chủ, quyết định rồi thì cùng thực hiện"
          },
          {
            "id": "hcm_fc04_3",
            "front": "Di chúc ví sự đoàn kết của Đảng với điều gì?",
            "back": "Con ngươi của mắt mình"
          },
          {
            "id": "hcm_fc04_4",
            "front": "Ý chính của nhà nước \"của dân\"",
            "back": "Quyền lực thuộc về nhân dân"
          },
          {
            "id": "hcm_fc04_5",
            "front": "Tổng tuyển cử đầu tiên",
            "back": "6/1/1946"
          },
          {
            "id": "hcm_fc04_6",
            "front": "Hiến pháp đầu tiên của nước Việt Nam Dân chủ Cộng hòa",
            "back": "Thông qua ngày 9/11/1946"
          },
          {
            "id": "hcm_fc04_7",
            "front": "Sáu lỗi cán bộ trong thư ngày 17/10/1945",
            "back": "Trái phép, cậy thế, hủ hóa, tư túng, chia rẽ, kiêu ngạo"
          },
          {
            "id": "hcm_fc04_8",
            "front": "Pháp quyền nhân nghĩa",
            "back": "Luật nghiêm minh, bảo vệ quyền con người và khuyến thiện"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i04_quiz",
      "moduleId": "hcm_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 4: Đảng và Nhà nước (8 câu • 10 phút)",
      "summary": "Kiểm tra tư tưởng về Đảng và nhà nước.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "hcm_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Theo Hồ Chí Minh, sự ra đời của Đảng Cộng sản Việt Nam có thêm yếu tố nào so với công thức của Lênin?",
            "options": [
              {
                "id": "a",
                "text": "Phong trào nông dân châu Âu"
              },
              {
                "id": "b",
                "text": "Phong trào cải cách tôn giáo"
              },
              {
                "id": "c",
                "text": "Phong trào yêu nước Việt Nam"
              },
              {
                "id": "d",
                "text": "Phong trào sinh viên quốc tế"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phong trào yêu nước có trước và rộng khắp ở Việt Nam.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "hcm_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Cuộc Tổng tuyển cử đầu tiên của nước Việt Nam Dân chủ Cộng hòa diễn ra khi nào?",
            "options": [
              {
                "id": "a",
                "text": "6/1/1946"
              },
              {
                "id": "b",
                "text": "2/9/1945"
              },
              {
                "id": "c",
                "text": "9/11/1946"
              },
              {
                "id": "d",
                "text": "3/2/1930"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ngày 9/11/1946 là ngày thông qua Hiến pháp đầu tiên.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "hcm_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Lỗi nào KHÔNG nằm trong sáu lỗi nêu ở thư ngày 17/10/1945?",
            "options": [
              {
                "id": "a",
                "text": "Cậy thế"
              },
              {
                "id": "b",
                "text": "Nhút nhát"
              },
              {
                "id": "c",
                "text": "Tư túng"
              },
              {
                "id": "d",
                "text": "Kiêu ngạo"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sáu lỗi là trái phép, cậy thế, hủ hóa, tư túng, chia rẽ, kiêu ngạo.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "hcm_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Quyền bãi miễn đại biểu không xứng đáng thể hiện rõ nhất ý nào?",
            "options": [
              {
                "id": "a",
                "text": "Vì dân"
              },
              {
                "id": "b",
                "text": "Pháp quyền nhân nghĩa"
              },
              {
                "id": "c",
                "text": "Tập trung dân chủ"
              },
              {
                "id": "d",
                "text": "Của dân"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người trao quyền có quyền thu lại; đó là quyền lực thuộc về dân.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "hcm_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao \"lãnh đạo\" và \"đầy tớ\" không mâu thuẫn?",
            "options": [
              {
                "id": "a",
                "text": "Vì đầy tớ chỉ là cách nói khiêm tốn"
              },
              {
                "id": "b",
                "text": "Vì lãnh đạo chỉ làm việc nhỏ"
              },
              {
                "id": "c",
                "text": "Vì hai từ dùng cho hai thời kỳ khác nhau"
              },
              {
                "id": "d",
                "text": "Vì lãnh đạo là trách nhiệm dẫn đường, còn phục vụ dân là mục đích"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Quyền lực có mục đích là phục vụ người trao quyền.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "hcm_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Pháp quyền theo tư tưởng Hồ Chí Minh đòi hỏi điều gì trước hết ở cán bộ?",
            "options": [
              {
                "id": "a",
                "text": "Được miễn trừ khi có công"
              },
              {
                "id": "b",
                "text": "Tự đặt luật riêng cho địa phương"
              },
              {
                "id": "c",
                "text": "Gương mẫu chấp hành pháp luật"
              },
              {
                "id": "d",
                "text": "Chỉ phạt, không giải thích"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Luật áp dụng cho mọi người, và cán bộ phải làm gương.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "hcm_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Một xã báo cáo 98% hồ sơ nộp trực tuyến, nhưng đa số do cán bộ nộp hộ. Nhận xét nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Con số cao nhưng cần hướng dẫn để người dân tự làm được và hỏi mức hài lòng"
              },
              {
                "id": "b",
                "text": "98% là phục vụ dân tốt, không cần xem thêm"
              },
              {
                "id": "c",
                "text": "Nên bỏ dịch vụ trực tuyến"
              },
              {
                "id": "d",
                "text": "Người dân không cần biết quy trình"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dân là chủ thì phải tự làm được, không chỉ được đếm trong báo cáo.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "hcm_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn thấy bảng phí ở một văn phòng khác với quy định. Cách góp ý nào có trách nhiệm nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đăng ảnh cán bộ lên mạng và đoán họ ăn chặn"
              },
              {
                "id": "b",
                "text": "Ghi lại ngày, nội dung bảng phí, so với quy định và gửi đến nơi tiếp nhận phản ánh"
              },
              {
                "id": "c",
                "text": "Im lặng vì sợ phiền"
              },
              {
                "id": "d",
                "text": "Trả tiền rồi quên đi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Góp ý có bằng chứng, đúng nơi, không quy kết cá nhân khi chưa đủ căn cứ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 4"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i04_text",
      "moduleId": "hcm_m04",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, cá nhân: Đọc văn bản gốc, nhìn việc hôm nay",
      "summary": "Tuần 1 đến 4: phân tích một văn bản của Hồ Chí Minh và vận dụng vào một việc cụ thể, kèm bảng kiểm trích dẫn.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để hỏi nghĩa từ khó, tìm ý phản biện và kiểm tra chính tả. Bạn không được dùng AI để viết bài hoặc để tạo câu trích. AI thường ghép sai lời và nguồn, nên mọi câu trong ngoặc kép phải do bạn tự đối chiếu với văn bản. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nLàm cá nhân, tuần 1 đến tuần 4. Đọc một văn bản gốc của Hồ Chí Minh và dùng nó để nhìn một việc hôm nay, dài 800 đến 1.000 từ *(CLO1, CLO3, CLO4, CLO5)*:\n\n1. **Chọn văn bản:** Tuyên ngôn Độc lập (1945), Dân vận (1949) hoặc Di chúc. Đường dẫn có trong Bài mở đầu và cuối các bài học.\n2. **Hoàn cảnh (khoảng 150 từ):** viết năm nào, cho ai, trước việc gì. Đây là quan điểm lịch sử - cụ thể.\n3. **Quan điểm chính (khoảng 300 từ):** nêu hai luận điểm và nối với một bài trong khóa. Trích tối đa ba câu ngắn, mỗi câu có nguồn.\n4. **Vận dụng (khoảng 350 từ):** chọn một việc cụ thể ở trường, nơi ở hoặc trong ngành học. Dùng quan điểm đó để nhận xét điều làm được, điều chưa được, kèm ít nhất một số liệu.\n5. **Ý kiến khác (khoảng 100 từ):** nêu một ý kiến trái với bạn, chỉ ra phần đúng của nó rồi trả lời.\n6. **Bảng kiểm trích dẫn:** mỗi câu trích một dòng, gồm câu, văn bản, ngày, đường dẫn hoặc tập và trang, đã đối chiếu chưa.\n\n**Trước khi nộp, hãy tự kiểm tra:** câu nào trong ngoặc kép cũng có nguồn chưa, có chỗ nào chỉ khen hoặc chỉ chê không, và người chưa học môn này đọc có hiểu không.\n\n**Cách nộp:** dán đường dẫn đến tài liệu (cho phép xem) hoặc tải tệp lên. Không ghi tên thật của người thứ ba nếu chưa được đồng ý.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hiểu văn bản và hoàn cảnh (CLO1)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Nêu đúng hoàn cảnh, hai luận điểm và liên hệ với bài học."
          },
          {
            "criterion": "Vận dụng vào thực tiễn (CLO3)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Việc cụ thể, có số liệu, chỉ ra điều được và chưa được."
          },
          {
            "criterion": "Lập luận và chính kiến (CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Có ý kiến trái chiều, trả lời bằng lý lẽ, không công kích cá nhân."
          },
          {
            "criterion": "Tự học và trích dẫn trung thực (CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Bảng kiểm trích dẫn đủ, đúng hạn, ghi rõ phần có AI hỗ trợ."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i05_nation",
      "moduleId": "hcm_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Đoàn kết với cả người từng ở phía bên kia? Đại đoàn kết toàn dân tộc",
      "summary": "Vai trò, lực lượng, điều kiện và hình thức tổ chức của khối đại đoàn kết toàn dân tộc.",
      "externalUrl": "https://www.youtube.com/watch?v=BQ1oSZo9_hg",
      "contentText": "> Câu hỏi của bài: **trong một nhóm có người chăm, người lười, người từng cãi nhau với bạn. Bạn chỉ chọn người giống mình, hay tìm cách làm việc với tất cả?**\n\nHọc xong bài này, bạn trình bày được vai trò, lực lượng, điều kiện và hình thức tổ chức của đại đoàn kết toàn dân tộc *(CLO1, CLO2)*.\n\n## 1. Vai trò\n\nVới Hồ Chí Minh, đại đoàn kết toàn dân tộc là vấn đề **chiến lược**, quyết định thành công của cách mạng. Nó không phải là cách tạm thời khi gặp khó. Nó còn là **mục tiêu, nhiệm vụ hàng đầu**, vì đoàn kết vừa để làm cách mạng, vừa là xã hội mà ta muốn sống trong đó.\n\nCâu được nhắc nhiều nhất là \"**Đoàn kết, đoàn kết, đại đoàn kết. Thành công, thành công, đại thành công**\". Báo chí ghi lại câu này ở nhiều dịp khác nhau, nên khi trích trong bài viết, bạn hãy tra Hồ Chí Minh Toàn tập để ghi đúng ngày và sự kiện.\n\n## 2. Lực lượng và điều kiện\n\n**Chủ thể** là toàn thể nhân dân, không phân biệt dân tộc, tôn giáo, giàu nghèo, ở trong hay ngoài nước. **Nền tảng** là công nhân, nông dân và trí thức. Nền càng vững thì khối đoàn kết càng mở rộng được. Bốn điều kiện để xây dựng:\n\n1. **Lấy lợi ích chung làm điểm quy tụ:** tìm điểm giống nhau, tôn trọng khác biệt không trái lợi ích chung.\n2. **Kế thừa truyền thống** yêu nước, nhân nghĩa, đoàn kết.\n3. **Khoan dung, độ lượng:** nhìn phần tốt trong mỗi người, mở đường cho người lầm lỗi quay về.\n4. **Tin dân, dựa vào dân.**\n\nVậy là có câu trả lời cho câu hỏi đầu bài. Khoan dung không phải là bỏ qua mọi lỗi. Nhóm vẫn cần luật chung. Nhưng mỗi người đều được giao một việc hợp sức mình và có cơ hội sửa sai.\n\n## 3. Hình thức tổ chức: Mặt trận\n\nĐoàn kết phải có tổ chức. Đó là **Mặt trận dân tộc thống nhất**, qua các thời kỳ có tên khác nhau: Hội Phản đế Đồng minh (1930), Mặt trận Việt Minh (1941), Mặt trận Liên Việt (hợp nhất năm 1951), Mặt trận Tổ quốc Việt Nam (1955), Mặt trận Dân tộc Giải phóng miền Nam Việt Nam (1960). Mặt trận làm việc theo ba nguyên tắc: dựa trên liên minh công nhân, nông dân, trí thức và do Đảng lãnh đạo; **hiệp thương dân chủ**; đoàn kết lâu dài, chặt chẽ, chân thành.\n\n> [!EXAMPLE] Ví dụ 1: Hiệp thương dân chủ trong một nhóm sáu người\n> **Bất đồng:** ba bạn muốn làm video, hai bạn muốn viết báo cáo, một bạn im lặng.\n> **Bước 1, tìm lợi ích chung:** cả nhóm muốn sản phẩm rõ ý và nộp đúng hạn.\n> **Bước 2, mời người im lặng nói trước:** bạn ấy ngại xuất hiện trước máy quay.\n> **Bước 3, phương án ghép:** video 3 phút, kèm báo cáo 2 trang; bạn ngại quay phụ trách số liệu.\n> **Điểm khác biểu quyết:** biểu quyết 3-2 sẽ có người thua. Hiệp thương tìm phương án mà ai cũng có phần.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i05_world",
      "moduleId": "hcm_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Muốn người khác giúp, trước hết phải làm gì? Đoàn kết quốc tế",
      "summary": "Sự cần thiết, lực lượng, hình thức và nguyên tắc đoàn kết quốc tế.",
      "externalUrl": "https://www.youtube.com/watch?v=ccJ3m0Rsuqo",
      "contentText": "> Câu hỏi của bài: **một nước nhỏ có thể vừa nhận sự giúp đỡ của nhiều nước lớn, vừa giữ được tiếng nói riêng không?**\n\nHọc xong bài này, bạn nêu được vì sao cần đoàn kết quốc tế, với ai và theo nguyên tắc nào *(CLO1)*.\n\n## 1. Vì sao cần?\n\nCó hai lý do. Thứ nhất, để kết hợp **sức mạnh dân tộc với sức mạnh thời đại**, tạo thành sức mạnh tổng hợp. Thứ hai, để góp phần cùng nhân dân thế giới thực hiện các mục tiêu chung là hòa bình, độc lập, dân chủ và tiến bộ. Hồ Chí Minh coi cách mạng Việt Nam là một bộ phận của cách mạng thế giới, nên giúp bạn cũng là tự giúp mình.\n\n## 2. Đoàn kết với ai, bằng hình thức nào?\n\n| Lực lượng | Ví dụ |\n| :--- | :--- |\n| Phong trào cộng sản và công nhân quốc tế | Sự giúp đỡ của các nước xã hội chủ nghĩa trong hai cuộc kháng chiến |\n| Phong trào giải phóng dân tộc | Liên minh với Lào và Campuchia; ủng hộ các nước Á, Phi, Mỹ Latinh |\n| Lực lượng tiến bộ, yêu chuộng hòa bình | Nhân dân Pháp, Mỹ phản đối chiến tranh |\n\nHình thức được hình dung như nhiều **tầng mặt trận**: đại đoàn kết dân tộc; mặt trận đoàn kết ba nước Đông Dương; mặt trận nhân dân Á - Phi đoàn kết với Việt Nam; mặt trận nhân dân thế giới đoàn kết với Việt Nam. Người phân biệt rất rõ nhân dân các nước với chính phủ gây chiến tranh. Vì thế, nhân dân Pháp và Mỹ được coi là bạn.\n\n## 3. Hai nguyên tắc\n\n1. **Đoàn kết trên cơ sở thống nhất mục tiêu và lợi ích, có lý, có tình.** Có lý là giữ nguyên tắc. Có tình là tôn trọng, thông cảm, không áp đặt.\n2. **Đoàn kết trên cơ sở độc lập, tự chủ, tự lực, tự cường.** Hồ Chí Minh nhắc rằng muốn được giúp thì trước hết phải tự giúp mình. Nội lực quyết định, ngoại lực quan trọng.\n\nĐó là câu trả lời cho đầu bài: **có thể**, nếu nước đó tự đứng được, có mục tiêu rõ và không để sự giúp đỡ biến thành phụ thuộc.\n\n> [!EXAMPLE] Ví dụ 2: Nhận tài trợ mà vẫn tự chủ\n> **Tình huống:** một tổ chức nước ngoài muốn tài trợ dự án lọc nước của câu lạc bộ sinh viên, với điều kiện dùng thiết bị của họ và giao toàn bộ dữ liệu.\n> **Có lý:** mục tiêu chung là nước sạch; dữ liệu người dân phải được bảo vệ theo pháp luật Việt Nam.\n> **Có tình:** cảm ơn, giải thích lý do, đề nghị chia sẻ dữ liệu đã ẩn danh.\n> **Tự lực:** xin được đào tạo để sinh viên tự sửa thiết bị khi tài trợ kết thúc.",
      "config": {},
      "estimatedMinutes": 22,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i05_today",
      "moduleId": "hcm_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Đoàn kết trong thời mạng xã hội chia người ta thành từng phe",
      "summary": "Vận dụng tư tưởng đoàn kết trong hoạch định chính sách, trong Mặt trận, trong hội nhập và trong nhóm học tập.",
      "externalUrl": "https://www.youtube.com/watch?v=AtbQeFo0c0U",
      "contentText": "> Câu hỏi của bài: **một bài đăng chê bai người dân một vùng miền được chia sẻ rất nhiều. Bạn làm gì để không góp thêm lửa mà vẫn không im lặng?**\n\nHọc xong bài này, bạn vận dụng tư tưởng đoàn kết để xử lý một tình huống xã hội và để tổ chức làm việc nhóm hiệu quả *(CLO2, CLO3, CLO5)*.\n\n## 1. Ba hướng vận dụng\n\n- **Quán triệt trong chủ trương, đường lối:** chính sách phải tính đến lợi ích của nhiều nhóm, nhất là đồng bào dân tộc thiểu số, người yếu thế và người Việt Nam ở nước ngoài.\n- **Xây dựng khối đại đoàn kết** trên nền tảng liên minh công nhân, nông dân, trí thức dưới sự lãnh đạo của Đảng, trong đó Mặt trận giữ vai trò tập hợp, giám sát và phản biện xã hội.\n- **Kết hợp với đoàn kết quốc tế:** hội nhập sâu nhưng giữ độc lập, tự chủ; là bạn, là đối tác tin cậy của các nước.\n\n> [!TIP] Góc nhìn Việt Nam\n> **Đại hội đại biểu toàn quốc MTTQ Việt Nam lần thứ XI** họp tại Hà Nội từ 11 đến 13/5/2026, với chủ đề \"Đoàn kết - Dân chủ - Đổi mới - Sáng tạo - Phát triển\". Hơn 1.300 người dự. Đại hội thông qua bảy chương trình hành động, trong đó có một chương trình mới về khoa học, công nghệ và chuyển đổi số. Điều này cho thấy đoàn kết hôm nay còn diễn ra trên **không gian mạng**: tập hợp ý kiến, vận động ủng hộ, chống tin giả gây chia rẽ.\n> Nguồn: [Báo Phụ nữ Việt Nam, 5/2026](https://phunuvietnam.vn/thong-cao-bao-chi-ve-dai-hoi-dai-bieu-toan-quoc-mat-tran-to-quoc-viet-nam-lan-thu-xi-nhiem-ky-2026-2031-238260504175611193.htm)\n\n## 2. Khi mạng xã hội chia phe\n\nVới bài đăng ở đầu bài, có bốn việc nên làm: không chia sẻ lại, vì mỗi lượt chia sẻ là một lần khuếch đại; báo cáo nội dung cho nền tảng; nếu trả lời thì nêu một câu ngắn về điểm chung và một dữ kiện; nhắn riêng cho người quen đã chia sẻ, thay vì bêu tên họ. Bốn việc này đi từ các điều kiện của đoàn kết: lợi ích chung, khoan dung và tin vào phần tốt của mỗi người.\n\n## 3. Làm việc nhóm trong học phần này\n\nĐiểm nhóm chiếm 30% theo đề cương, và phiếu chấm có bốn tiêu chí. Hãy chuyển từng tiêu chí thành việc làm:\n\n| Tiêu chí | Việc nên làm |\n| :--- | :--- |\n| Tổ chức nhóm (30%) | Bảng phân công có tên, việc, hạn và người dự phòng |\n| Tham gia, chuyên cần (20%) | Ghi biên bản ngắn mỗi buổi họp |\n| Thảo luận, đóng góp ý kiến (20%) | Mỗi người ít nhất một ý kiến có nguồn |\n| Phối hợp nhóm (30%) | Đọc chéo bài của nhau trước hạn hai ngày |\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi đoàn kết là thủ đoạn chính trị nhất thời:** với Hồ Chí Minh, đó là chiến lược lâu dài.\n> **Nhầm nền tảng với toàn bộ lực lượng:** công nhân, nông dân, trí thức là nền tảng; lực lượng là toàn thể nhân dân.\n> **Nghĩ đoàn kết quốc tế là trông chờ bên ngoài:** nguyên tắc là độc lập, tự chủ, tự lực, tự cường.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp tên Mặt trận theo thời gian: Mặt trận Tổ quốc Việt Nam; Việt Minh; Hội Phản đế Đồng minh.\n2. Kể một lần nhóm bạn bất đồng. Áp dụng ba bước hiệp thương ở Ví dụ 1, kết quả có thể khác không?\n3. Viết một câu trả lời không quá 40 từ cho bài đăng chia rẽ vùng miền.\n\n*Đáp án: (1) Hội Phản đế Đồng minh (1930), Việt Minh (1941), Mặt trận Tổ quốc Việt Nam (1955). (2, 3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Đại đoàn kết toàn dân tộc, tư tưởng nhất quán của Bác Hồ, Giáo dục Việt Nam, 15/5/2020](https://giaoduc.net.vn/dai-doan-ket-toan-dan-toc-tu-tuong-nhat-quan-cua-bac-ho-post209344.gd).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i05_fc",
      "moduleId": "hcm_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 5: Đoàn kết (8 thẻ)",
      "summary": "Đại đoàn kết toàn dân tộc và đoàn kết quốc tế.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "hcm_fc05_1",
            "front": "Nền tảng của khối đại đoàn kết",
            "back": "Công nhân, nông dân, trí thức"
          },
          {
            "id": "hcm_fc05_2",
            "front": "Điểm quy tụ của đoàn kết",
            "back": "Lợi ích chung"
          },
          {
            "id": "hcm_fc05_3",
            "front": "Hình thức tổ chức của khối đại đoàn kết",
            "back": "Mặt trận dân tộc thống nhất"
          },
          {
            "id": "hcm_fc05_4",
            "front": "Nguyên tắc làm việc đặc trưng của Mặt trận",
            "back": "Hiệp thương dân chủ"
          },
          {
            "id": "hcm_fc05_5",
            "front": "Mặt trận Việt Minh thành lập năm nào?",
            "back": "{1941}"
          },
          {
            "id": "hcm_fc05_6",
            "front": "Mục đích kết hợp sức mạnh dân tộc với sức mạnh thời đại",
            "back": "Tạo sức mạnh tổng hợp cho cách mạng"
          },
          {
            "id": "hcm_fc05_7",
            "front": "\"Có lý, có tình\" nghĩa là gì?",
            "back": "Giữ nguyên tắc, đồng thời tôn trọng và thông cảm"
          },
          {
            "id": "hcm_fc05_8",
            "front": "Nội lực và ngoại lực",
            "back": "Nội lực quyết định, ngoại lực quan trọng"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i05_quiz",
      "moduleId": "hcm_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 5: Đoàn kết (8 câu • 10 phút)",
      "summary": "Kiểm tra đại đoàn kết toàn dân tộc và đoàn kết quốc tế.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "hcm_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Nền tảng của khối đại đoàn kết toàn dân tộc là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ có công nhân"
              },
              {
                "id": "b",
                "text": "Các doanh nghiệp lớn"
              },
              {
                "id": "c",
                "text": "Công nhân, nông dân và trí thức"
              },
              {
                "id": "d",
                "text": "Người Việt Nam ở nước ngoài"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nền tảng là ba lực lượng này; toàn khối gồm mọi người dân Việt Nam.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "hcm_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Mặt trận nào ra đời năm 1941?",
            "options": [
              {
                "id": "a",
                "text": "Mặt trận Việt Minh"
              },
              {
                "id": "b",
                "text": "Mặt trận Tổ quốc Việt Nam"
              },
              {
                "id": "c",
                "text": "Hội Phản đế Đồng minh"
              },
              {
                "id": "d",
                "text": "Mặt trận Liên Việt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hội Phản đế Đồng minh năm 1930; Liên Việt hợp nhất năm 1951; Mặt trận Tổ quốc Việt Nam năm 1955.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "hcm_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Đoàn kết quốc tế theo Hồ Chí Minh dựa trên cơ sở nào?",
            "options": [
              {
                "id": "a",
                "text": "Phụ thuộc vào nước mạnh nhất"
              },
              {
                "id": "b",
                "text": "Độc lập, tự chủ, tự lực, tự cường"
              },
              {
                "id": "c",
                "text": "Đứng ngoài mọi việc của thế giới"
              },
              {
                "id": "d",
                "text": "Chỉ quan hệ với nước láng giềng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tự lực là điều kiện để hợp tác bình đẳng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "hcm_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao đại đoàn kết được coi là vấn đề chiến lược?",
            "options": [
              {
                "id": "a",
                "text": "Vì chỉ cần khi có chiến tranh"
              },
              {
                "id": "b",
                "text": "Vì giúp giảm số cuộc họp"
              },
              {
                "id": "c",
                "text": "Vì thay thế được luật pháp"
              },
              {
                "id": "d",
                "text": "Vì nó lâu dài và quyết định thành công của cách mạng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chiến lược là lâu dài và quyết định, không phải đối phó nhất thời.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "hcm_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Hiệp thương dân chủ khác biểu quyết theo đa số ở điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "Không cần ai phát biểu"
              },
              {
                "id": "b",
                "text": "Người đứng đầu quyết định thay"
              },
              {
                "id": "c",
                "text": "Ý kiến thiểu số bị bỏ qua"
              },
              {
                "id": "d",
                "text": "Bàn bạc để tìm phương án các bên cùng chấp nhận"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hiệp thương hướng tới đồng thuận, tôn trọng khác biệt.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "hcm_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao Hồ Chí Minh coi nhân dân Pháp và Mỹ là bạn trong thời chiến?",
            "options": [
              {
                "id": "a",
                "text": "Vì muốn vay tiền họ"
              },
              {
                "id": "b",
                "text": "Vì hai nước đó không tham chiến"
              },
              {
                "id": "c",
                "text": "Vì Người phân biệt nhân dân yêu hòa bình với chính phủ gây chiến tranh"
              },
              {
                "id": "d",
                "text": "Vì họ nói cùng ngôn ngữ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Sự phân biệt này mở rộng lực lượng ủng hộ Việt Nam.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "hcm_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm có một thành viên trễ hạn hai lần. Cách xử lý nào vừa giữ kỷ luật vừa giữ đoàn kết?",
            "options": [
              {
                "id": "a",
                "text": "Hỏi lý do, chia lại việc hợp sức, thống nhất hạn mới và hệ quả nếu trễ"
              },
              {
                "id": "b",
                "text": "Xóa tên bạn ấy khỏi bài mà không báo"
              },
              {
                "id": "c",
                "text": "Làm hộ và không nói gì"
              },
              {
                "id": "d",
                "text": "Kể lỗi của bạn ấy lên mạng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khoan dung đi cùng quy tắc chung và việc làm cụ thể.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "hcm_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Trường bạn nhận hợp tác với một đại học nước ngoài. Đề nghị nào thể hiện đúng nguyên tắc đoàn kết quốc tế?",
            "options": [
              {
                "id": "a",
                "text": "Chấp nhận mọi điều kiện để giữ quan hệ"
              },
              {
                "id": "b",
                "text": "Cùng xác định mục tiêu, hai bên cùng đóng góp và cùng có quyền quyết định"
              },
              {
                "id": "c",
                "text": "Từ chối vì họ là người nước ngoài"
              },
              {
                "id": "d",
                "text": "Để họ quyết định toàn bộ chương trình"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thống nhất mục tiêu, có lý có tình và giữ tự chủ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 5"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i05_group",
      "moduleId": "hcm_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm (30%): Một tư tưởng, một việc làm",
      "summary": "Tuần 2 đến 5: dự án nhỏ có thật, chấm theo rubric làm việc nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để gợi ý câu hỏi phỏng vấn, chỉnh bố cục trang chiếu và kiểm tra chính tả. Lời người dân, số liệu, câu trích và kết luận phải do nhóm thu thập và kiểm tra. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, tuần 2 đến tuần 5. Dự án **Một tư tưởng, một việc làm**: chọn một quan điểm trong khóa và dùng nó để cải thiện một việc nhỏ, có thật *(CLO1, CLO2, CLO3, CLO4, CLO5)*:\n\n1. **Lập nhóm và nội quy (tuần 2):** bảng phân công có tên, việc, hạn, người dự phòng; ba quy tắc chung của nhóm.\n2. **Chọn quan điểm và việc (tuần 2):** ví dụ \"vì dân\" với góc hỗ trợ dịch vụ công cho người lớn tuổi, \"kiệm\" với rác và điện ở ký túc xá, \"đoàn kết\" với tân sinh viên xa nhà.\n3. **Nghe người trong cuộc (tuần 3):** hỏi ít nhất năm người, xin phép trước, ghi lại một điều làm nhóm bất ngờ. Tuần này nhóm báo cáo tiến độ trong buổi thảo luận.\n4. **Làm thử (tuần 3 và 4):** làm trong phạm vi an toàn, hợp pháp, không thu tiền. Ghi số liệu trước và sau.\n5. **Trình bày (tuần 5, trên lớp):** 8 phút trình bày và 4 phút hỏi đáp. Đủ năm phần: quan điểm và nguồn, vấn đề, việc đã làm, kết quả trung thực, bài học.\n6. **Tự phê bình và phê bình:** mỗi người viết 100 từ về phần mình làm tốt, phần mình chưa làm tốt và một lời góp ý cho nhóm, theo mẫu ở Bài 4.1.\n\n**Về thời điểm:** đề cương ghi điểm làm việc nhóm ở tuần 3. Khóa này lấy tuần 3 làm mốc báo cáo tiến độ và tuần 5 làm buổi trình bày, vì tuần 5 có buổi học trên lớp. Nếu bạn học tại trường, hãy theo lịch của giảng viên.\n\n**Trước khi nộp, hãy tự kiểm tra:** ai cũng có việc và có tiếng nói chưa, câu trích có nguồn chưa, kết quả chưa đạt có được nói thật chưa.\n\n**Cách nộp:** một thành viên nộp đường dẫn đến thư mục gồm trang chiếu, bảng phân công, biên bản họp, số liệu và các đoạn tự phê bình. Làm mờ mặt và bỏ tên thật của người được hỏi nếu họ chưa đồng ý.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Tổ chức nhóm (CLO2)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Phân công rõ việc, người, hạn; kế hoạch hợp với quan điểm và vấn đề đã chọn."
          },
          {
            "criterion": "Tham gia làm việc nhóm, chuyên cần (CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Dự đủ các buổi họp, có biên bản, hoàn thành việc đúng hạn."
          },
          {
            "criterion": "Thảo luận và đóng góp ý kiến (CLO1, CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Ý kiến dựa trên nội dung môn học và có nguồn; biết nghe và bảo vệ quan điểm bằng lý lẽ."
          },
          {
            "criterion": "Phối hợp và làm việc nhóm (CLO2, CLO3)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Sản phẩm thống nhất, kết quả trước và sau được báo cáo trung thực, có tự phê bình và phê bình."
          }
        ]
      },
      "estimatedMinutes": 240,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i06_culture",
      "moduleId": "hcm_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Văn hóa là món trang trí hay là ngọn đèn? Tư tưởng về văn hóa",
      "summary": "Quan niệm, quan hệ với các lĩnh vực khác, vai trò và nền văn hóa mới.",
      "externalUrl": "https://www.youtube.com/watch?v=8E940gAAxpo",
      "contentText": "> Câu hỏi của bài: **một thành phố còn thiếu tiền làm đường. Có người đề nghị cắt ngân sách thư viện và bảo tàng vì \"có thực mới vực được đạo\". Bạn nghĩ sao?**\n\nHọc xong bài này, bạn nêu được quan niệm và vai trò của văn hóa theo Hồ Chí Minh, vận dụng vào một lựa chọn cụ thể *(CLO1, CLO3)*.\n\nNăm 1943, ở cuối tập Nhật ký trong tù, Hồ Chí Minh ghi một định nghĩa rất rộng: \"Vì lẽ sinh tồn cũng như mục đích của cuộc sống, loài người mới sáng tạo và phát minh ra ngôn ngữ, chữ viết, đạo đức\", rồi kể tiếp pháp luật, khoa học, tôn giáo, văn học, nghệ thuật và những công cụ cho sinh hoạt hằng ngày. Văn hóa, theo nghĩa này, là **toàn bộ sáng tạo** của con người để sống và sống tốt hơn.\n\nNgười đặt văn hóa **ngang hàng** với chính trị, kinh tế, xã hội; bốn lĩnh vực tác động lẫn nhau. Khai mạc Hội nghị Văn hóa toàn quốc ngày 24/11/1946, Người nói: \"**Văn hóa phải soi đường cho quốc dân đi**\". Văn hóa có ba vai trò: là mục tiêu và động lực của cách mạng; là một **mặt trận**, trên đó văn nghệ sĩ là chiến sĩ; và phải **phục vụ quần chúng nhân dân**.\n\nNền văn hóa mới có ba tính chất: **dân tộc, khoa học, đại chúng**. Vì vậy, với thành phố ở đầu bài, câu tục ngữ kia đúng một nửa. Kinh tế là điều kiện, nhưng cắt thư viện là tắt bớt đèn của trẻ em không có tiền mua sách. Phương án tốt hơn là rà lại khoản lãng phí trước và mở thư viện cho nhiều người hơn.",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i06_ethics",
      "moduleId": "hcm_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Bốn mùa, bốn phương, bốn đức: tư tưởng về đạo đức",
      "summary": "Vai trò của đạo đức cách mạng, bốn chuẩn mực và ba nguyên tắc rèn luyện.",
      "externalUrl": "https://www.youtube.com/watch?v=tlEVa4LA3HE",
      "contentText": "> Câu hỏi của bài: **bạn giỏi nhất lớp nhưng để bạn mình chép bài trong giờ kiểm tra. Bạn đang thiếu tài hay thiếu đức, và thiếu đức nào?**\n\nHọc xong bài này, bạn trình bày được bốn chuẩn mực và ba nguyên tắc đạo đức cách mạng, tự liên hệ bằng việc làm *(CLO1, CLO5)*.\n\n**Vai trò.** Đạo đức là gốc của người cách mạng, như cây có gốc, sông có nguồn. Đức và tài phải đi cùng nhau. Trong một buổi nói chuyện ngày 12/6/1956, Người nói \"Có tài không có đức, tham ô hủ hóa có hại cho nước\", còn có đức mà không có tài thì cũng chẳng giúp ích được ai.\n\n| Chuẩn mực | Nghĩa hôm nay |\n| :--- | :--- |\n| Trung với nước, hiếu với dân | Đặt lợi ích chung lên trước, kính trọng và học dân |\n| Cần, kiệm, liêm, chính, chí công vô tư | Làm việc có kế hoạch; không lãng phí; không tham; ngay thẳng; việc chung trước việc riêng |\n| Thương yêu con người | Giúp người yếu thế; phê bình để người ta tốt lên |\n| Tinh thần quốc tế trong sáng | Tôn trọng các dân tộc, chống kỳ thị |\n\nTrong bài Cần, Kiệm, Liêm, Chính (1949), Người ví bốn đức với bốn mùa của trời, bốn phương của đất và kết luận: \"**Thiếu một đức thì không thành người**\". Cần không phải là làm quá sức. Kiệm không phải là bủn xỉn. Người đọc hay bỏ qua hai ý này.\n\n**Ba nguyên tắc rèn luyện:** nói đi đôi với làm, nêu gương; xây đi đôi với chống; tu dưỡng suốt đời. Cho bạn chép bài là thiếu **chính**. Nó còn thiếu cả lòng thương đúng nghĩa, vì bạn ấy mất cơ hội học.\n\n> [!EXAMPLE] Ví dụ 1: Đổi một đức thành thói quen đo được\n> **Đức chọn:** kiệm, cụ thể là tiết kiệm thời gian.\n> **Mục tiêu mơ hồ:** \"Em sẽ dùng điện thoại ít hơn.\"\n> **Mục tiêu đo được:** giảm giờ lướt mạng từ 4 giờ xuống 2 giờ mỗi ngày trong sáu tuần, theo số liệu của điện thoại.\n> **Phép tính:** 2 giờ × 7 ngày × 6 tuần = 84 giờ, gần bằng 100 giờ học tập định mức của cả học phần này.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i06_people",
      "moduleId": "hcm_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: \"Trồng người\" mất bao lâu? Tư tưởng về con người",
      "summary": "Quan niệm về con người, vai trò của con người và chiến lược trồng người.",
      "externalUrl": "https://www.youtube.com/watch?v=PS1rvFLjyzU",
      "contentText": "> Câu hỏi của bài: **nếu trường chỉ được đo một thứ khi sinh viên ra trường, nên đo điểm trung bình, mức lương đầu tiên hay cách họ đối xử với người khác?**\n\nHọc xong bài này, bạn trình bày được quan niệm về con người và chiến lược trồng người của Hồ Chí Minh *(CLO1)*.\n\nHồ Chí Minh nhìn con người như một chỉnh thể: có trí lực, tâm lực, thể lực, có mặt tốt và mặt chưa tốt, sống trong những quan hệ xã hội cụ thể. Người nói đến \"người\" theo nghĩa hẹp là gia đình, bạn bè; nghĩa rộng là đồng bào; rộng nữa là cả loài người. Con người vừa là **mục tiêu** vừa là **động lực** của cách mạng. Mọi chủ trương phải vì con người, và chỉ thành công khi con người tham gia.\n\n**Trồng người** là việc cấp bách và lâu dài. Tháng 9/1945, trong thư gửi học sinh nhân ngày khai trường đầu tiên của nước độc lập, Người gửi gắm việc đất nước có thể \"sánh vai với các cường quốc năm châu\" vào việc học của các em. Trong Di chúc, Người viết: \"Bồi dưỡng thế hệ cách mạng cho đời sau là một việc rất quan trọng và rất cần thiết\". Nội dung gồm cả **đức, trí, thể, mỹ**; cách làm là học đi đôi với hành, nhà trường gắn với gia đình và xã hội.\n\nVới câu hỏi đầu bài, không con số nào đủ. Nhưng nếu trường chỉ đo điểm và lương, trường đã bỏ mất chữ đức. Một cách làm vừa sức là hỏi người cùng nhóm, nơi thực tập và người được phục vụ, rồi ghép với điểm học.",
      "config": {},
      "estimatedMinutes": 15,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i06_build",
      "moduleId": "hcm_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Từ khẩu hiệu đến việc làm: xây dựng văn hóa, đạo đức, con người Việt Nam hôm nay",
      "summary": "Vận dụng vào phát triển văn hóa, con người và rèn luyện của sinh viên.",
      "externalUrl": "https://www.youtube.com/watch?v=djetDQVVr7I",
      "contentText": "> Câu hỏi của bài: **lớp bạn treo khẩu hiệu \"Học tập và làm theo Bác\". Sau một học kỳ, làm sao biết khẩu hiệu đó đã thành việc thật?**\n\nHọc xong bài này, bạn đề xuất được một việc rèn luyện hoặc hoạt động văn hóa có kết quả kiểm chứng được *(CLO3, CLO4, CLO5)*.\n\n**Về văn hóa và con người,** cần xây dựng nền văn hóa tiên tiến, đậm đà bản sắc dân tộc và con người phát triển toàn diện. Bản sắc không có nghĩa là giữ nguyên mọi thứ cũ, và tiếp thu không có nghĩa là bắt chước. **Về đạo đức,** việc cần làm là nêu gương, chống chủ nghĩa cá nhân, và tạo cơ chế để người tốt được bảo vệ. Ngày 3/2/1969, báo Nhân Dân đăng bài của Người về nâng cao đạo đức cách mạng, quét sạch chủ nghĩa cá nhân. Vấn đề đó hôm nay vẫn mới.\n\n> [!TIP] Góc nhìn Việt Nam\n> **Nghị quyết Đại hội XIV** (2026) nêu nhiệm vụ \"Xây dựng và phát triển nền văn hoá Việt Nam tiên tiến, đậm đà bản sắc dân tộc\" và coi phát triển văn hóa, con người là nền tảng. Cùng năm, **Chỉ thị 07-CT/TW** đòi đánh giá việc học tập và làm theo Bác bằng sản phẩm và chất lượng công việc. Ghép hai văn bản: văn hóa không chỉ là lễ hội, mà là cách ta làm việc, đối xử và phục vụ mỗi ngày.\n> Nguồn: [Báo Dân trí, 7/2/2026](https://dantri.com.vn/thoi-su/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-20260207083919041.htm)\n\n> [!EXAMPLE] Ví dụ 2: Biến khẩu hiệu của lớp thành việc thật\n> **Chọn một việc:** tủ sách cũ cho khóa sau.\n> **Trước:** 0 cuốn; hỏi 30 bạn khóa dưới, 18 bạn thiếu giáo trình.\n> **Sau sáu tuần:** 42 cuốn, 25 lượt mượn, 11 trong 18 bạn đã có sách.\n> **Kết luận trung thực:** đạt 11/18, tức 61%; 7 bạn còn lại cần sách ngành khác. Số liệu là giả định để minh họa.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Cho rằng văn hóa đứng sau kinh tế:** Hồ Chí Minh đặt văn hóa ngang hàng với chính trị, kinh tế, xã hội.\n> **Trích sai câu về tài và đức:** trên mạng có nhiều phiên bản khác chữ nhau. Hãy đối chiếu Toàn tập trước khi dùng ngoặc kép.\n> **Chỉ coi con người là phương tiện:** con người vừa là động lực vừa là mục tiêu.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Tự chấm bốn đức cần, kiệm, liêm, chính từ 1 đến 5, mỗi đức kèm một bằng chứng trong tuần.\n2. Nối ba tính chất của nền văn hóa mới với ví dụ: (a) chữa mê tín bằng kiến thức y học; (b) giữ tiếng nói dân tộc; (c) thư viện mở cho mọi người.\n3. Viết kế hoạch một việc theo Ví dụ 2: trước, việc làm, sau, cách kiểm chứng.\n\n*Đáp án: (2) a: khoa học; b: dân tộc; c: đại chúng. (1, 3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Văn hóa phải soi đường cho quốc dân đi, báo Hà Tĩnh, 23/11/2021](https://baohatinh.vn/van-hoa-phai-soi-duong-cho-quoc-dan-di-post223002.html).\n- [Bác Hồ và đức cần, kiệm, liêm, chính, báo Thế giới và Việt Nam, 26/3/2017](https://baoquocte.vn/bac-ho-va-duc-can-kiem-liem-chinh-54907.html).",
      "config": {},
      "estimatedMinutes": 18,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i06_fc",
      "moduleId": "hcm_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 6: Văn hóa, đạo đức, con người (8 thẻ)",
      "summary": "Quan điểm về văn hóa, đạo đức, con người và vận dụng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "hcm_fc06_1",
            "front": "Hồ Chí Minh nói văn hóa phải soi đường cho quốc dân đi vào dịp nào?",
            "back": "Hội nghị Văn hóa toàn quốc, 24/11/1946"
          },
          {
            "id": "hcm_fc06_2",
            "front": "Ba tính chất của nền văn hóa mới",
            "back": "Dân tộc, khoa học, đại chúng"
          },
          {
            "id": "hcm_fc06_3",
            "front": "Bốn chuẩn mực đạo đức cách mạng",
            "back": "Trung với nước, hiếu với dân; cần kiệm liêm chính, chí công vô tư; thương yêu con người; tinh thần quốc tế trong sáng"
          },
          {
            "id": "hcm_fc06_4",
            "front": "Kiệm có phải là bủn xỉn không?",
            "back": "Không; là không xa xỉ, không hoang phí"
          },
          {
            "id": "hcm_fc06_5",
            "front": "Ba nguyên tắc rèn luyện đạo đức",
            "back": "Nói đi đôi với làm; xây đi đôi với chống; tu dưỡng suốt đời"
          },
          {
            "id": "hcm_fc06_6",
            "front": "Vai trò của con người trong cách mạng",
            "back": "Vừa là mục tiêu vừa là động lực"
          },
          {
            "id": "hcm_fc06_7",
            "front": "Bốn mặt trong nội dung trồng người",
            "back": "Đức, trí, thể, mỹ"
          },
          {
            "id": "hcm_fc06_8",
            "front": "Bài báo của Hồ Chí Minh ngày 3/2/1969 bàn về điều gì?",
            "back": "Nâng cao đạo đức cách mạng, quét sạch chủ nghĩa cá nhân"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i06_quiz",
      "moduleId": "hcm_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 6: Văn hóa, đạo đức, con người (8 câu • 10 phút)",
      "summary": "Kiểm tra tư tưởng về văn hóa, đạo đức, con người.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "hcm_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Ba tính chất của nền văn hóa mới theo Hồ Chí Minh là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hiện đại, giải trí, sang trọng"
              },
              {
                "id": "b",
                "text": "Cổ truyền, khép kín, bảo thủ"
              },
              {
                "id": "c",
                "text": "Dân tộc, khoa học, đại chúng"
              },
              {
                "id": "d",
                "text": "Đô thị, quốc tế, thương mại"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ba tính chất này gắn văn hóa với cội nguồn, tri thức và nhân dân.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "hcm_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Chuẩn mực nào thuộc đạo đức cách mạng?",
            "options": [
              {
                "id": "a",
                "text": "Trung với nước, hiếu với dân"
              },
              {
                "id": "b",
                "text": "Trung thành với một cá nhân"
              },
              {
                "id": "c",
                "text": "Thắng bằng mọi giá"
              },
              {
                "id": "d",
                "text": "Giữ kín mọi sai sót"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đây là chuẩn mực bao trùm nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "hcm_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Hồ Chí Minh ghi định nghĩa rộng về văn hóa vào năm nào?",
            "options": [
              {
                "id": "a",
                "text": "{1930}"
              },
              {
                "id": "b",
                "text": "{1943}"
              },
              {
                "id": "c",
                "text": "{1954}"
              },
              {
                "id": "d",
                "text": "{1969}"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Định nghĩa nằm ở cuối tập Nhật ký trong tù, năm 1943.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "hcm_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nói con người vừa là mục tiêu vừa là động lực?",
            "options": [
              {
                "id": "a",
                "text": "Vì con người là lực lượng rẻ nhất"
              },
              {
                "id": "b",
                "text": "Vì máy móc chưa phát triển"
              },
              {
                "id": "c",
                "text": "Vì con người không có nhược điểm"
              },
              {
                "id": "d",
                "text": "Vì cách mạng nhằm đem lại hạnh phúc cho con người và do con người thực hiện"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Làm vì dân và nhờ dân là hai mặt của cùng quan điểm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "hcm_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "\"Xây đi đôi với chống\" trong rèn luyện đạo đức nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ tìm lỗi người khác"
              },
              {
                "id": "b",
                "text": "Chỉ khen, tránh nói đến cái sai"
              },
              {
                "id": "c",
                "text": "Phá hết cái cũ rồi mới làm cái mới"
              },
              {
                "id": "d",
                "text": "Nuôi điều tốt đồng thời bỏ điều xấu, trước hết ở chính mình"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Xây là chính, chống là cần thiết, và bắt đầu từ bản thân.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "hcm_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Nhận định nào đúng về quan hệ giữa đức và tài?",
            "options": [
              {
                "id": "a",
                "text": "Có tài thì không cần đức"
              },
              {
                "id": "b",
                "text": "Có đức thì không cần học"
              },
              {
                "id": "c",
                "text": "Đức là gốc, nhưng phải đi cùng tài"
              },
              {
                "id": "d",
                "text": "Hai thứ loại trừ nhau"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thiếu một trong hai đều không phục vụ dân tốt.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "hcm_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn muốn rèn chữ \"cần\" trong sáu tuần. Kế hoạch nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đọc 20 trang giáo trình mỗi ngày, ghi sổ, cuối tuần nhờ bạn kiểm tra"
              },
              {
                "id": "b",
                "text": "Cố gắng chăm hơn trước"
              },
              {
                "id": "c",
                "text": "Thức trắng hai đêm trước kỳ thi"
              },
              {
                "id": "d",
                "text": "Đăng khẩu hiệu lên trang cá nhân"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cần là bền bỉ, có kế hoạch, không phải làm quá sức.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "hcm_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Lễ hội của trường bị chê là phô trương. Đề xuất nào hợp với ba tính chất của văn hóa mới?",
            "options": [
              {
                "id": "a",
                "text": "Thuê người nổi tiếng để đông khách hơn"
              },
              {
                "id": "b",
                "text": "Giảm sân khấu, thêm gian hàng nghề truyền thống có giải thích đúng, mở cửa miễn phí cho khu phố"
              },
              {
                "id": "c",
                "text": "Bỏ mọi lễ hội"
              },
              {
                "id": "d",
                "text": "Chép nguyên một lễ hội nước ngoài"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nghề truyền thống là dân tộc, giải thích đúng là khoa học, mở cửa miễn phí là đại chúng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 6"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_hcm_075584",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "hcm_i06_final_quiz",
      "moduleId": "hcm_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Tư tưởng Hồ Chí Minh (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi trắc nghiệm cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "hcm_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Đại hội nào lần đầu xác định chủ nghĩa Mác - Lênin và tư tưởng Hồ Chí Minh là nền tảng tư tưởng của Đảng?",
            "options": [
              {
                "id": "a",
                "text": "Đại hội II (1951)"
              },
              {
                "id": "b",
                "text": "Đại hội IV (1976)"
              },
              {
                "id": "c",
                "text": "Đại hội VII (1991)"
              },
              {
                "id": "d",
                "text": "Đại hội XI (2011)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đại hội XI (2011) hoàn thiện khái niệm, còn mốc đầu tiên là Đại hội VII.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Một bạn đọc một câu nói năm 1946 rồi áp dụng y nguyên cho năm 2026. Bạn ấy bỏ qua nguyên tắc nào?",
            "options": [
              {
                "id": "a",
                "text": "Lịch sử - cụ thể và kế thừa, phát triển"
              },
              {
                "id": "b",
                "text": "Tập trung dân chủ"
              },
              {
                "id": "c",
                "text": "Hiệp thương dân chủ"
              },
              {
                "id": "d",
                "text": "Tự phê bình và phê bình"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phải xét hoàn cảnh ra đời rồi mới vận dụng cho hoàn cảnh mới.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Yếu tố nào là nhân tố chủ quan trong cơ sở hình thành tư tưởng Hồ Chí Minh?",
            "options": [
              {
                "id": "a",
                "text": "Truyền thống yêu nước"
              },
              {
                "id": "b",
                "text": "Năng lực tổng kết thực tiễn thành lý luận"
              },
              {
                "id": "c",
                "text": "Chủ nghĩa Mác - Lênin"
              },
              {
                "id": "d",
                "text": "Quốc tế Cộng sản ra đời năm 1919"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hai ý đầu là cơ sở lý luận, ý thứ ba là cơ sở thực tiễn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Hồ Chí Minh về nước trực tiếp lãnh đạo cách mạng vào ngày nào?",
            "options": [
              {
                "id": "a",
                "text": "5/6/1911"
              },
              {
                "id": "b",
                "text": "19/8/1945"
              },
              {
                "id": "c",
                "text": "2/9/1945"
              },
              {
                "id": "d",
                "text": "28/1/1941"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người trở về sau 30 năm kể từ ngày ra đi năm 1911.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Lập luận của Tuyên ngôn Độc lập 1945 đi theo hướng nào?",
            "options": [
              {
                "id": "a",
                "text": "Từ kinh tế đến văn hóa"
              },
              {
                "id": "b",
                "text": "Từ quyền của dân tộc đến quyền của vua"
              },
              {
                "id": "c",
                "text": "Từ luật quốc tế đến luật gia đình"
              },
              {
                "id": "d",
                "text": "Từ quyền của con người đến quyền của dân tộc"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người dẫn quyền con người trong hai bản tuyên ngôn Mỹ, Pháp rồi suy rộng ra quyền các dân tộc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Luận điểm nào là sáng tạo nổi bật của Hồ Chí Minh về cách mạng giải phóng dân tộc?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ cần công nhân tham gia"
              },
              {
                "id": "b",
                "text": "Không cần tổ chức lãnh đạo"
              },
              {
                "id": "c",
                "text": "Có thể thắng lợi trước cách mạng ở chính quốc"
              },
              {
                "id": "d",
                "text": "Chỉ dùng con đường xin cải cách"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Quan điểm phổ biến khi đó là thuộc địa phải chờ chính quốc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Đặc điểm lớn nhất của thời kỳ quá độ ở Việt Nam là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đi lên từ nước nông nghiệp lạc hậu, không qua phát triển tư bản chủ nghĩa"
              },
              {
                "id": "b",
                "text": "Có nền công nghiệp hiện đại sẵn"
              },
              {
                "id": "c",
                "text": "Đã qua giai đoạn tư bản phát triển"
              },
              {
                "id": "d",
                "text": "Không có khó khăn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì vậy thời kỳ này lâu dài và nhiều khó khăn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Quan hệ đúng giữa độc lập dân tộc và chủ nghĩa xã hội là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hai mục tiêu loại trừ nhau"
              },
              {
                "id": "b",
                "text": "Độc lập là tiền đề, chủ nghĩa xã hội bảo đảm độc lập vững chắc"
              },
              {
                "id": "c",
                "text": "Chủ nghĩa xã hội phải có trước độc lập"
              },
              {
                "id": "d",
                "text": "Chỉ cần một trong hai"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Quan hệ là hai chiều.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc nào nói \"bàn thì tự do nêu ý kiến, quyết rồi thì cùng làm\"?",
            "options": [
              {
                "id": "a",
                "text": "Pháp quyền nhân nghĩa"
              },
              {
                "id": "b",
                "text": "Tự lực cánh sinh"
              },
              {
                "id": "c",
                "text": "Tập trung dân chủ"
              },
              {
                "id": "d",
                "text": "Kế thừa và phát triển"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Dân chủ khi bàn, tập trung khi thực hiện.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Người dân nộp thuế, góp ý và tham gia quản lý thể hiện rõ nhất ý nào?",
            "options": [
              {
                "id": "a",
                "text": "Của dân"
              },
              {
                "id": "b",
                "text": "Vì dân"
              },
              {
                "id": "c",
                "text": "Thượng tôn pháp luật"
              },
              {
                "id": "d",
                "text": "Do dân"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "\"Do dân\" nói ai dựng nên và nuôi bộ máy nhà nước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Dấu hiệu nào cho thấy bạn bảo vệ chính kiến một cách khoa học?",
            "options": [
              {
                "id": "a",
                "text": "Nêu bằng chứng có nguồn và nói rõ điều gì sẽ khiến bạn xem lại ý kiến"
              },
              {
                "id": "b",
                "text": "Nói to và lặp lại nhiều lần"
              },
              {
                "id": "c",
                "text": "Nhắc đến chức danh của người ủng hộ bạn"
              },
              {
                "id": "d",
                "text": "Không bao giờ thay đổi ý kiến"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giữ lập trường bằng lý lẽ khác với cố chấp: lý lẽ có thể kiểm tra được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Trong đoàn kết quốc tế, nội lực và ngoại lực có quan hệ thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Ngoại lực quyết định tất cả"
              },
              {
                "id": "b",
                "text": "Nội lực quyết định, ngoại lực quan trọng"
              },
              {
                "id": "c",
                "text": "Không cần ngoại lực"
              },
              {
                "id": "d",
                "text": "Hai bên không liên quan"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Muốn được giúp thì trước hết phải tự giúp mình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Câu kết của Hồ Chí Minh về bốn đức cần, kiệm, liêm, chính là gì?",
            "options": [
              {
                "id": "a",
                "text": "Có một đức là đủ"
              },
              {
                "id": "b",
                "text": "Thiếu một đức thì không thành người"
              },
              {
                "id": "c",
                "text": "Đức chỉ cần cho cán bộ"
              },
              {
                "id": "d",
                "text": "Tài quan trọng hơn đức"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Người ví bốn đức với bốn mùa và bốn phương.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bất đồng về chủ đề. Bước đầu tiên theo tinh thần hiệp thương là gì?",
            "options": [
              {
                "id": "a",
                "text": "Bốc thăm ngay"
              },
              {
                "id": "b",
                "text": "Để trưởng nhóm quyết"
              },
              {
                "id": "c",
                "text": "Xác định lợi ích chung mà ai cũng đồng ý"
              },
              {
                "id": "d",
                "text": "Tách thành hai nhóm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đoàn kết bắt đầu từ điểm quy tụ là lợi ích chung.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Cả nhóm đồng ý rất nhanh với một kết luận chưa có số liệu. Vai trò phản biện tốt nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Im lặng để giữ hòa khí"
              },
              {
                "id": "b",
                "text": "Bác bỏ mà không nêu lý do"
              },
              {
                "id": "c",
                "text": "Đồng ý rồi phàn nàn sau"
              },
              {
                "id": "d",
                "text": "Hỏi bằng chứng nào khiến nhóm đổi ý và đề nghị kiểm tra một nguồn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phản biện là giúp nhóm đúng hơn, không phải thắng nhau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Một ứng dụng của phường chỉ có tiếng Việt chữ nhỏ, người cao tuổi khó dùng. Đề xuất nào sát với \"vì dân\" nhất?",
            "options": [
              {
                "id": "a",
                "text": "Thêm chữ lớn, giọng đọc và giữ một quầy hỗ trợ trực tiếp"
              },
              {
                "id": "b",
                "text": "Yêu cầu người cao tuổi mua điện thoại mới"
              },
              {
                "id": "c",
                "text": "Đóng quầy trực tiếp để tăng tỷ lệ trực tuyến"
              },
              {
                "id": "d",
                "text": "Chờ người dân khiếu nại rồi tính"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thước đo là người dân có được phục vụ hay không, không phải tỷ lệ trực tuyến.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Công ty bạn nhận vốn nước ngoài để phát triển sản phẩm. Điều khoản nào giữ được tự chủ tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Hai bên cùng hưởng lợi, công ty giữ quyền với công nghệ lõi và được đào tạo"
              },
              {
                "id": "b",
                "text": "Giao toàn bộ quyền quyết định cho nhà đầu tư"
              },
              {
                "id": "c",
                "text": "Từ chối mọi khoản vốn nước ngoài"
              },
              {
                "id": "d",
                "text": "Giấu điều khoản bất lợi với nhân viên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hợp tác trên cơ sở cùng có lợi và tự lực.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Bạn gặp một quan điểm mới ngoài giáo trình. Cách tiếp nhận nào có hệ thống nhất?",
            "options": [
              {
                "id": "a",
                "text": "Tin ngay vì mới"
              },
              {
                "id": "b",
                "text": "Xem nguồn, so với bài đã học, ghi điểm giống và khác"
              },
              {
                "id": "c",
                "text": "Bỏ qua vì không thi"
              },
              {
                "id": "d",
                "text": "Chép lại nguyên văn vào vở"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tiếp thu có hệ thống là đặt cái mới vào mạng kiến thức đã có.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Còn hai tuần nữa thi. Kế hoạch ôn nào chủ động nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đọc lại từ đầu đến cuối một lần"
              },
              {
                "id": "b",
                "text": "Chờ bạn gửi đề cương"
              },
              {
                "id": "c",
                "text": "Làm đề, xếp câu sai theo bài, ôn bài yếu nhất trước rồi làm lại"
              },
              {
                "id": "d",
                "text": "Chỉ học bài mình thích"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Dùng kết quả của mình để điều chỉnh là cách tự học hiệu quả.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "hcm_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Bạn trích sai một câu trong bài nhóm và đã nộp. Cách xử lý nào thể hiện trách nhiệm?",
            "options": [
              {
                "id": "a",
                "text": "Chờ xem có ai phát hiện không"
              },
              {
                "id": "b",
                "text": "Đổ lỗi cho AI"
              },
              {
                "id": "c",
                "text": "Xóa tên mình khỏi phần đó"
              },
              {
                "id": "d",
                "text": "Báo nhóm và giảng viên, gửi bản sửa kèm nguồn đúng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chịu trách nhiệm là nhận lỗi sớm và sửa bằng việc làm.",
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
      "id": "hcm_ann_welcome",
      "classId": "public_lms_hcm_075584",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Tư tưởng Hồ Chí Minh (075584)!",
      "content": "Khóa học có 6 bài trong 6 tuần, bám theo đề cương 075584. Hãy đọc bài hướng dẫn học, mở thử Tuyên ngôn Độc lập, rồi vào Bài 1 và viết câu trả lời của bạn cho câu hỏi đầu bài trước khi xem video. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-26T12:00:00Z"
    }
  ]
}
HCM_SEED_JSON;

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
