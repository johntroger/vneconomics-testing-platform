<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Chuyển đổi số (079779)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/digitalTransformationLmsSeed.ts (8 modules, 47 published items).
 */

function ensureDigitalTransformationFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_digitrans_079779';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['cds_i07_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'CDS_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_digitrans_079779",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079779",
    "title": "Chuyển đổi số (079779) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 079779 (3 tín chỉ, 7 tuần). Gồm 26 bài giảng ngắn, 26 video, 55 flashcard, 74 câu trắc nghiệm, 3 bài tập nhóm và bộ bảng mẫu thực hành. Nội dung đi từ chuyển đổi số là gì, vì sao cần, ai làm, đến người dân, doanh nghiệp và cơ quan nhà nước, rồi kết thúc bằng xưởng thực hành vẽ, đo và thiết kế lại một quy trình với RPA, AI và blockchain. Cập nhật các luật mới năm 2025 đến 2026.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "CDSO01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "60 giờ có hướng dẫn + 90 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Vận dụng kiến thức về chuyển đổi số, nền tảng số, quản lý quy trình, RPA, AI và blockchain để thiết kế và cải tiến quy trình.",
        "CLO2 (K3): Đánh giá hiệu quả và tác động của việc đưa công nghệ số vào quy trình.",
        "CLO3 (S1): Đề xuất giải pháp cải tiến quy trình bằng công cụ số, dữ liệu và tư duy phân tích.",
        "CLO4 (S2): Phối hợp nhóm và giao tiếp hiệu quả trong môi trường số.",
        "CLO5 (A1): Tuân thủ đạo đức nghề nghiệp và pháp luật, có trách nhiệm xã hội và ý thức học tập suốt đời."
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
          "week": "Tuần 1 (15g)",
          "topic": "Chương 1: Chuyển đổi số là gì?",
          "activity": "Bài 1.1 đến 1.4, flashcard, quiz. Chọn một nơi bạn biết rõ để áp dụng suốt khóa."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Vì sao cần chuyển đổi số?",
          "activity": "Bài 2.1 đến 2.3, flashcard, quiz. Lập nhóm, chọn tổ chức cho Bài tập 1."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Chuyển đổi số là việc của ai?",
          "activity": "Bài 3.1 đến 3.4, flashcard, quiz. Quan sát và chấm điểm cho Bài tập 1."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Cẩm nang cho người dân",
          "activity": "Bài 4.1 đến 4.3, flashcard, quiz. Nộp Bài tập 1 (30%), bắt đầu Bài tập 2."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Cẩm nang cho doanh nghiệp",
          "activity": "Bài 5.1 đến 5.4, flashcard, quiz. Tính TCO và ROI cho Bài tập 2, bắt đầu đo quy trình cho tiểu luận."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Cẩm nang cho cơ quan nhà nước",
          "activity": "Bài 6.1 đến 6.4, flashcard, quiz. Trình bày Bài tập 2 (20%)."
        },
        {
          "week": "Tuần 7 (60g)",
          "topic": "Chương 7: Xưởng thực hành thiết kế lại quy trình",
          "activity": "30 giờ thực hành có hướng dẫn và 30 giờ tự học. Bài 7.1 đến 7.4, đề tổng hợp, hoàn thành và nộp Bài tập 3 (50%)."
        }
      ],
      "capstoneScenario": {
        "title": "Từ một quy trình đang đau đến một cách làm mới đáng tiền",
        "description": "Nhóm chọn một tổ chức nhỏ có thật, chẩn đoán năm phương diện, thuyết phục người nghe về một giải pháp số, rồi vẽ, đo và thiết kế lại một quy trình kèm kế hoạch thử nghiệm. Ba bài tập nối tiếp nhau trên cùng một tổ chức.",
        "deliverables": [
          "Báo cáo chẩn đoán 3 đến 4 trang và chiến lược một trang (Tuần 2 đến 4)",
          "Buổi trình bày 10 phút về một giải pháp số và một quyết định (Tuần 4 đến 6)",
          "Tiểu luận nhóm 12 đến 15 trang với hai sơ đồ BPMN và bảng đo quy trình (Tuần 5 đến 7)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Digital transformation, Open Book Publishers (tiếng Anh, đọc miễn phí)",
          "url": "https://www.openbookpublishers.com/books/10.11647/OBP.0350",
          "category": "Sách và cẩm nang"
        },
        {
          "name": "Cẩm nang chuyển đổi số: chuyển đổi số là gì?",
          "url": "https://special.nhandan.vn/chuyendoisolagi/index.html",
          "category": "Sách và cẩm nang"
        },
        {
          "name": "Trường Kinh doanh Columbia: giới thiệu sách của Rogers (tiếng Anh)",
          "url": "https://business.columbia.edu/insights/chazen-global-insights/digital-transformation-playbook-rethink-your-business-digital-age",
          "category": "Sách và cẩm nang"
        },
        {
          "name": "Bảng ký hiệu BPMN của Camunda (tiếng Anh)",
          "url": "https://camunda.com/BPMN/reference/",
          "category": "Công cụ thực hành"
        },
        {
          "name": "Cục Thống kê: tỉ trọng kinh tế số 2021 đến 2025",
          "url": "https://www.nso.gov.vn/tin-tuc-thong-ke/2026/01/thong-cao-bao-chi-ty-trong-gia-tri-tang-them-cua-kinh-te-so-trong-gdp-grdp-giai-doan-2021-2025/",
          "category": "Số liệu và báo cáo"
        },
        {
          "name": "Diễn đàn Kinh tế Thế giới: Tương lai việc làm 2025 (tiếng Anh)",
          "url": "https://weforum.org/press/2025/01/future-of-jobs-report-2025-78-million-new-job-opportunities-by-2030-but-urgent-upskilling-needed-to-prepare-workforces/",
          "category": "Số liệu và báo cáo"
        },
        {
          "name": "Luật Chuyển đổi số số 148/2025/QH15",
          "url": "https://expertis.vn/van-ban/luat-chuyen-doi-so-2025-so-148-2025-qh15/",
          "category": "Pháp luật"
        },
        {
          "name": "Luật Trí tuệ nhân tạo số 134/2025/QH15",
          "url": "https://thuvienphapluat.vn/van-ban/Cong-nghe-thong-tin/Luat-Tri-tue-nhan-tao-2025-so-134-2025-QH15-679013.aspx",
          "category": "Pháp luật"
        }
      ]
    },
    "createdAt": "2026-12-27T12:00:00Z",
    "updatedAt": "2026-12-27T12:00:00Z"
  },
  "modules": [
    {
      "id": "cds_m00",
      "classId": "public_lms_digitrans_079779",
      "title": "Tổng quan & Định hướng học tập (079779)",
      "description": "Lộ trình 7 tuần (150 giờ), giáo trình, cách học, cách đánh giá và bộ bảng mẫu thực hành.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cds_m01",
      "classId": "public_lms_digitrans_079779",
      "title": "Chương 1: Chuyển đổi số là gì?",
      "description": "Tuần 1 • CLO1, CLO2, CLO5 • Số hóa, chuyển đổi số, công nghệ số, cách mạng công nghiệp lần thứ tư và giới hạn",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cds_m02",
      "classId": "public_lms_digitrans_079779",
      "title": "Chương 2: Vì sao cần chuyển đổi số?",
      "description": "Tuần 2 • CLO1 đến CLO4 • Ba trụ cột quốc gia, mô hình đột phá và năm phương diện của Rogers",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cds_m03",
      "classId": "public_lms_digitrans_079779",
      "title": "Chương 3: Chuyển đổi số là việc của ai?",
      "description": "Tuần 3 • CLO1 đến CLO5 • Ba vai trò, lộ trình, chiến lược, nền tảng, chi phí và Bài tập 1",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cds_m04",
      "classId": "public_lms_digitrans_079779",
      "title": "Chương 4: Cẩm nang cho người dân",
      "description": "Tuần 4 • CLO2, CLO3, CLO5 • Danh tính số, việc làm và an toàn trên mạng",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cds_m05",
      "classId": "public_lms_digitrans_079779",
      "title": "Chương 5: Cẩm nang cho doanh nghiệp",
      "description": "Tuần 5 • CLO1 đến CLO5 • ERP, mô hình kinh doanh, kênh bán, dữ liệu, văn hóa, AI và Bài tập 2",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cds_m06",
      "classId": "public_lms_digitrans_079779",
      "title": "Chương 6: Cẩm nang cho cơ quan nhà nước",
      "description": "Tuần 6 • CLO1 đến CLO5 • Chính phủ số, chia sẻ dữ liệu, tám ngành, rủi ro, pháp luật và đạo đức",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cds_m07",
      "classId": "public_lms_digitrans_079779",
      "title": "Chương 7: Xưởng thực hành thiết kế lại quy trình",
      "description": "Tuần 7 • CLO1 đến CLO5 • BPMN, đo quy trình, RPA, AI, blockchain, thử nghiệm, Bài tập 3 và đề tổng hợp",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i00_guide",
      "moduleId": "cds_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 7 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 079779, phần bổ sung, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **nhìn vào một tổ chức và nói được nó đang ở đâu trên đường chuyển đổi số, vẽ và đo một quy trình thật, đề xuất cách làm mới bằng công nghệ, rồi chứng minh bằng con số rằng nó đáng làm hay không đáng làm**. Bạn cũng biết tự bảo vệ mình và người khác trong môi trường số.\n\nKhóa học bám theo đề cương **Chuyển đổi số (079779)**, 3 tín chỉ, **150 giờ**: 60 giờ có hướng dẫn và 90 giờ tự học, trong 7 tuần. Không cần học trước môn nào và không cần biết lập trình.\n\n**Tài liệu theo đề cương:**\n\n- David L. Rogers (Phạm Anh Tuấn dịch, 2024), *Chiến lược chuyển đổi số*, NXB Tổng hợp TP. Hồ Chí Minh. Đây là giáo trình chính, nguồn của năm phương diện.\n- Cöster, Danielson, Ekenberg, Gullberg và cộng sự (2023), *Digital transformation*, Open Book Publishers. Sách tiếng Anh, đọc miễn phí.\n- Śledziewska, Włoch (2021), *The economics of digital transformation*, Routledge.\n- Hinterhuber, Vescovi, Checchinato (chủ biên, 2021), *Managing digital transformation*, Routledge.\n- Think Tank VINASA (2022), *Việt Nam thời chuyển đổi số*, NXB Thế giới và Thái Hà Books.\n\n**Phần ban biên tập bổ sung.** Đề cương yêu cầu quản lý quy trình, RPA, AI và blockchain trong chuẩn đầu ra, nhưng danh sách sáu chương chưa có bài nào dạy các nội dung này. Khóa học thêm hẳn **Chương 7: vẽ, đo và thiết kế lại quy trình**, dùng thời lượng thực hành của tuần 7. Khóa học cũng thêm: năm phương diện của Rogers ngay từ Chương 2, cách tính TCO, hoàn vốn và ROI (Bài 3.4), quy tắc dùng AI trong công ty (5.4), bảng rủi ro và các luật mới 2025 đến 2026 (6.4). Vài mục đề cương lặp lại nhau đã được gộp.\n\nBài giảng, ví dụ và câu hỏi do ban biên tập **tự soạn**, không chép từ sách. **Tiệm bánh Mộc** và các nhân vật trong bài là hư cấu. Số liệu ghi \"minh họa\" là số tự đặt; số liệu thật luôn có nguồn đi kèm.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Đọc câu hỏi đầu bài** và viết ra câu trả lời của bạn trước khi học.\n2. **Xem video.** Video do các giảng viên và kênh bên ngoài thực hiện; số liệu trong video có thể cũ hơn bài học.\n3. **Áp dụng ngay** vào một nơi bạn biết rõ: quán của gia đình, câu lạc bộ, chỗ làm thêm.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm bài tập cuối chương và quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 7 tuần:** mỗi tuần từ 1 đến 6 học một chương (15 giờ). Tuần 7 dành 60 giờ cho Chương 7, đề tổng hợp và tiểu luận nhóm. Đừng dồn mọi việc vào tuần 7: Bài tập 1 bắt đầu từ tuần 2, Bài tập 2 từ tuần 4, và nên đo quy trình thật từ tuần 5.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Làm việc nhóm | 30% | Bài tập 1: Chẩn đoán một tổ chức nhỏ |\n| Thuyết trình nhóm | 20% | Bài tập 2: Một giải pháp số, một quyết định |\n| Tiểu luận nhóm | 50% | Bài tập 3: Thiết kế lại một quy trình bằng công nghệ số |\n\nĐiểm tổng kết **trên hệ thống** gồm: quiz 30%, bài tập 50% và mức hoàn thành bài học 20%. Quiz là phần tự kiểm tra, đề cương không có. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn câu hỏi nên mang theo suốt khóa học\n\n- **Để làm gì?** Mọi công nghệ phải trả lời được câu này trước.\n- **Bằng chứng đâu?** Một điểm số không có bằng chứng chỉ là cảm giác.\n- **Ai được, ai mất?** Tiền không kể hết câu chuyện.\n- **Thử nhỏ thế nào?** Bốn tuần thử nghiệm tốt hơn một năm tranh luận.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i00_tools",
      "moduleId": "cds_m00",
      "itemType": "DOCUMENT",
      "title": "Bộ bảng mẫu cho ba bài tập nhóm",
      "summary": "Bảng chẩn đoán năm phương diện, TCO và hoàn vốn, đo quy trình, rủi ro và phiếu thử nghiệm.",
      "externalUrl": "",
      "contentText": "Các bảng dưới đây dùng cho ba bài tập nhóm. Hãy chép vào bảng tính của nhóm và điền dần.\n\n## 1. Chẩn đoán năm phương diện (Bài tập 1)\n\n| Phương diện | Điểm 1 đến 5 | Bằng chứng (thấy gì, nghe gì, ngày nào) | Đang cản mục tiêu nào? |\n| :--- | :---: | :--- | :--- |\n| Khách hàng | ... | ... | ... |\n| Cạnh tranh | ... | ... | ... |\n| Dữ liệu | ... | ... | ... |\n| Đổi mới | ... | ... | ... |\n| Giá trị | ... | ... | ... |\n\n## 2. Chi phí ba năm và hoàn vốn (Bài tập 2)\n\n| Khoản, triệu đồng | Phương án A | Phương án B | Nguồn hoặc giả định |\n| :--- | :---: | :---: | :--- |\n| Mua hoặc thuê | ... | ... | ... |\n| Cài đặt, chuyển dữ liệu | ... | ... | ... |\n| Đào tạo | ... | ... | ... |\n| Bảo trì | ... | ... | ... |\n| **Tổng 3 năm (TCO)** | ... | ... | |\n| Lợi ích mỗi tháng | ... | ... | ... |\n| Thời gian hoàn vốn, tháng | ... | ... | |\n| Hoàn vốn khi lợi ích giảm một nửa | ... | ... | |\n\n## 3. Đo quy trình (Bài tập 3)\n\n| Bước | Ai làm | Chờ, phút | Làm, phút | Lỗi gặp phải | Bỏ, gộp, tự động hóa? |\n| :---: | :--- | :---: | :---: | :--- | :--- |\n| 1 | ... | ... | ... | ... | ... |\n| 2 | ... | ... | ... | ... | ... |\n| 3 | ... | ... | ... | ... | ... |\n\n## 4. Bảng rủi ro và phiếu thử nghiệm\n\n| Rủi ro | Khả năng | Mức hại | Điểm | Cách phòng, ai lo |\n| :--- | :---: | :---: | :---: | :--- |\n| ... | ... | ... | ... | ... |\n\n- **Giả thuyết:** chúng tôi tin rằng ... sẽ làm ... tăng hoặc giảm.\n- **Cách thử:** ai, ở đâu, bao lâu.\n- **Con số quyết định:** ...\n- **Ngưỡng làm tiếp và ngưỡng dừng:** ...",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i00_openbook",
      "moduleId": "cds_m00",
      "itemType": "DOCUMENT",
      "title": "Sách mở: Digital transformation (Open Book Publishers)",
      "summary": "Sách tham khảo trong đề cương, tiếng Anh, đọc miễn phí.",
      "externalUrl": "https://www.openbookpublishers.com/books/10.11647/OBP.0350",
      "contentText": "Cuốn [Digital transformation](https://www.openbookpublishers.com/books/10.11647/OBP.0350) của Cöster, Danielson, Ekenberg, Gullberg và cộng sự (2023) nằm trong danh sách tham khảo của đề cương và được nhà xuất bản cho đọc miễn phí. Sách bàn về mục tiêu kinh doanh, rủi ro, quy trình và cách ra quyết định, nên hợp nhất với Chương 3, Chương 7 và Bài tập 3 của khóa học này. Sách viết bằng tiếng Anh học thuật; nếu mới bắt đầu, hãy đọc phần mở đầu của từng chương trước. Giấy phép của sách là CC BY-NC-ND: bạn được chia sẻ nguyên văn cho mục đích học tập, phải ghi tên tác giả, và không được sửa rồi phát hành lại.",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i01_what",
      "moduleId": "cds_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Số hóa, tin học hóa và chuyển đổi số khác nhau ở đâu?",
      "summary": "Ba khái niệm hay bị nhầm, định nghĩa trong luật và phép thử một câu hỏi.",
      "externalUrl": "https://www.youtube.com/watch?v=1QvgPbIcWWc",
      "contentText": "> Câu hỏi của bài: **một tiệm bánh chụp ảnh sổ đặt hàng rồi lưu lên điện thoại. Tiệm đó đã chuyển đổi số chưa?**\n\nHọc xong bài này, bạn phân biệt ba khái niệm và xếp đúng một việc làm cụ thể vào từng loại *(CLO1)*.\n\n## 1. Ba bậc thang\n\nHãy theo chân **Tiệm bánh Mộc**, một cửa hàng hư cấu sẽ đi cùng bạn suốt khóa học. Tiệm có ba cửa hàng, một xưởng, và nhận bánh sinh nhật đặt trước.\n\n| Bậc | Thay đổi điều gì? | Tiệm bánh Mộc làm gì? |\n| :--- | :--- | :--- |\n| **Số hóa** (digitization) | Dạng của thông tin: từ giấy sang dữ liệu | Gõ sổ đặt hàng vào bảng tính |\n| **Tin học hóa** (digitalization) | Công cụ: việc cũ, cách cũ, nhưng nhanh hơn | Dùng phần mềm bán hàng thay máy tính tay |\n| **Chuyển đổi số** (digital transformation) | Cách làm việc, cách phục vụ, cách kiếm tiền | Khách tự thiết kế bánh trên web, xưởng nhận lịch ngay, tiệm dùng dữ liệu để gợi ý trước ngày sinh nhật |\n\nCẩm nang chuyển đổi số của Bộ Thông tin và Truyền thông diễn đạt ngắn gọn: tin học hóa là số hóa quy trình **đã có** mà không đổi quy trình đó; khi quy trình, mô hình hoạt động hoặc cách cung cấp dịch vụ **thay đổi**, đó là chuyển đổi số.\n\nTừ ngày 1/7/2026, khái niệm này còn có định nghĩa trong luật. **Luật Chuyển đổi số số 148/2025/QH15** (Điều 3) coi chuyển đổi số là việc thay đổi cách vận hành, quản trị và cung cấp dịch vụ dựa trên công nghệ số, dữ liệu, hệ thống, nền tảng và quy trình, nhằm tạo ra giá trị mới, hiệu quả và minh bạch.\n\n> [!EXAMPLE] Ví dụ 1: Trả lời câu hỏi đầu bài\n> Chụp ảnh sổ đặt hàng chỉ đổi **dạng** của thông tin. Nhân viên vẫn ghi tay, vẫn gọi điện hỏi xưởng. Đó là số hóa, bậc thấp nhất.\n> Bậc thấp không có nghĩa là vô ích. Không có dữ liệu số thì không thể lên bậc trên.\n\n## 2. Phép thử một câu hỏi\n\nKhi nghe ai nói \"chúng tôi đã chuyển đổi số\", hãy hỏi: **nếu tắt phần mềm đi, công việc có quay về đúng như cũ không?**\n\n- Nếu có, đó mới là tin học hóa: phần mềm chỉ làm nhanh việc cũ.\n- Nếu không thể quay về, vì cách phục vụ và cách kiếm tiền đã khác, đó là chuyển đổi số.\n\n> [!TIP] Góc nhìn Việt Nam: 1,3 triệu sản phẩm đã có mã, bao nhiêu có dữ liệu?\n> Hệ thống truy xuất nguồn gốc nông sản chạy chính thức từ ngày 1/7/2026. Đến ngày 15/12/2026, đã có 1.316.558 sản phẩm đăng ký, nhưng chỉ 165.204 sản phẩm (12,55%) có dữ liệu truy xuất thật.\n> Bài học: đăng ký tài khoản là bước số hóa. Giá trị chỉ xuất hiện khi người trồng, người đóng gói và người mua cùng đổi cách làm.\n> Nguồn: [Sức khỏe & Đời sống, 18/12/2026](https://suckhoedoisong.vn/truy-xuat-nguon-goc-la-giay-thong-hanh-so-cua-nong-san-viet-nam-169261218112604391.htm)\n\n\n> Nguồn: [Cẩm nang chuyển đổi số, Báo Nhân Dân](https://special.nhandan.vn/chuyendoisolagi/index.html); [Luật 148/2025/QH15](https://expertis.vn/van-ban/luat-chuyen-doi-so-2025-so-148-2025-qh15/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i01_tech",
      "moduleId": "cds_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Năm công nghệ số, mỗi thứ giải quyết việc gì?",
      "summary": "AI, IoT, dữ liệu lớn, điện toán đám mây và chuỗi khối qua một dòng chảy dữ liệu.",
      "externalUrl": "https://www.youtube.com/watch?v=5JLBwLilDVE",
      "contentText": "> Câu hỏi của bài: **nhà cung cấp mời tiệm bánh mua \"giải pháp AI, IoT, blockchain trọn gói\". Tiệm nên hỏi lại câu gì?**\n\nHọc xong bài này, bạn giải thích năm công nghệ bằng lời đơn giản và chọn đúng công nghệ cho một vấn đề *(CLO1, CLO3)*.\n\n## 1. Năm công nghệ trên một dòng chảy\n\nHãy hình dung dữ liệu đi như nước: có nơi thu, nơi chứa, nơi lọc và nơi dùng.\n\n| Công nghệ | Nói đơn giản | Việc ở tiệm bánh |\n| :--- | :--- | :--- |\n| **Internet vạn vật (IoT)** | Đồ vật có cảm biến, tự gửi dữ liệu | Tủ lạnh báo khi quá nóng |\n| **Điện toán đám mây (cloud)** | Thuê máy chủ, phần mềm qua Internet, dùng bao nhiêu trả bấy nhiêu | Ba cửa hàng cùng xem một sổ đơn hàng |\n| **Dữ liệu lớn (big data)** | Nhiều dữ liệu, đến nhanh, nhiều dạng, phải có cách xử lý riêng | Tiệm chưa cần. Vài nghìn đơn vẫn vừa một bảng tính |\n| **Trí tuệ nhân tạo (AI)** | Phần mềm học từ dữ liệu để đoán, phân loại hoặc tạo nội dung | Đoán số bánh cần làm cho cuối tuần |\n| **Chuỗi khối (blockchain)** | Sổ ghi chung, nhiều bên cùng giữ, rất khó sửa lén | Chưa cần. Chỉ có một bên giữ sổ thì cơ sở dữ liệu thường là đủ |\n\nNăm công nghệ này mạnh nhất khi **đi cùng nhau**: cảm biến thu dữ liệu, đám mây chứa, AI đọc và gợi ý. Nhưng mỗi mắt xích thêm vào cũng thêm chi phí và thêm chỗ có thể hỏng.\n\n## 2. Bắt đầu từ vấn đề, không từ công nghệ\n\nBa câu hỏi giúp bạn chọn đúng:\n\n1. **Vấn đề là gì, tốn bao nhiêu?** Ví dụ: mỗi tuần bỏ 40 bánh thừa.\n2. **Dữ liệu cần thiết đã có chưa?** Không ghi số bánh thừa thì AI không có gì để học.\n3. **Có cách đơn giản hơn không?** Một bảng đếm theo ngày trong tuần có thể đã giải quyết được phần lớn.\n\n> [!EXAMPLE] Ví dụ 2: Có cần blockchain không?\n> **Sổ nợ của tiệm:** một chủ, một người ghi. Không cần.\n> **Nguồn gốc cà phê xuất khẩu:** nông dân, hợp tác xã, nhà rang và nhà nhập khẩu cùng ghi, không ai tin hẳn ai. Có thể nên dùng.\n> **Lưu ý:** blockchain chống sửa sổ, nhưng không biết dữ liệu nhập vào ban đầu là đúng hay sai.\n\n> [!WARNING] Đừng mua công nghệ rồi mới tìm vấn đề\n> Câu nên hỏi nhà cung cấp là: \"Giải pháp này làm giảm con số nào của tôi, giảm bao nhiêu, trong bao lâu, và ai đã đạt được?\". Không có con số thì chưa ký.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i01_fourth",
      "moduleId": "cds_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Cách mạng công nghiệp lần thứ tư khác ba lần trước ở điểm nào?",
      "summary": "Bốn cuộc cách mạng, sự hội tụ công nghệ, và quan hệ giữa khoa học công nghệ, đổi mới sáng tạo với chuyển đổi số.",
      "externalUrl": "https://www.youtube.com/watch?v=AedCeWz2H8Y",
      "contentText": "> Câu hỏi của bài: **vì sao người ta nói chuyển đổi số giống như \"thay đổi kích thước bàn ăn\"?**\n\nHọc xong bài này, bạn nêu nét riêng của cuộc cách mạng lần thứ tư và phân biệt ba khái niệm hay đi cùng nhau *(CLO1)*.\n\n## 1. Bốn lần thay đổi\n\n| Lần | Động lực | Máy móc thay con người ở việc gì? |\n| :---: | :--- | :--- |\n| 1 | Hơi nước, cơ khí | Sức cơ bắp |\n| 2 | Điện, dây chuyền | Sản xuất hàng loạt |\n| 3 | Máy tính, Internet | Tính toán, lưu trữ |\n| 4 | Nhiều công nghệ hội tụ: AI, IoT, dữ liệu lớn, đám mây | Một phần việc quan sát, dự đoán và ra quyết định |\n\nĐiểm khác căn bản của lần thứ tư là **sự hội tụ**. Không có một phát minh duy nhất làm biểu tượng. Sức mạnh đến từ việc thế giới vật lý và thế giới số nối với nhau: cái máy ngoài xưởng có một bản sao dữ liệu trên màn hình.\n\n## 2. Ba khái niệm hay đi cùng nhau\n\n- **Khoa học và công nghệ** tạo ra hiểu biết và công cụ mới. Ví dụ: tìm ra loại men giúp bánh mềm lâu hơn.\n- **Đổi mới sáng tạo** biến ý tưởng mới thành giá trị mà người khác chịu trả tiền. Ví dụ: bán bánh theo gói \"mỗi tháng một vị\". Việc này không nhất thiết cần công nghệ số.\n- **Chuyển đổi số** thay đổi cách tổ chức hoạt động nhờ công nghệ số và dữ liệu.\n\nBa việc này chồng lên nhau. Khi đổi mới dựa vào dữ liệu và nền tảng số, nó cũng chính là chuyển đổi số.\n\n> [!EXAMPLE] Ví dụ 3: Chiếc bàn ăn dài 20 mét\n> Kéo bàn ăn từ 1,2 mét lên 1,6 mét: thêm hai ghế, mọi thứ như cũ. Kéo lên 20 mét: không ai với tới món ở đầu kia, phải đổi cách bày, cách phục vụ, cả cách trò chuyện.\n> **Ý nghĩa:** khi quy mô thay đổi đủ lớn, **bản chất** của việc cũng thay đổi. Từ 30 đơn một ngày lên 3.000 đơn, tiệm bánh không thể chỉ thuê thêm người nghe điện thoại.\n\nHình ảnh \"bàn ăn\" có trong đề cương môn học; phần giải thích trên là của ban biên tập.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i01_limits",
      "moduleId": "cds_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.4: Chuyển đổi số khó ở đâu và có gì không tốt?",
      "summary": "Khó khăn về thói quen và nhận thức, mặt trái của công nghệ, và số liệu khảo sát doanh nghiệp Việt Nam.",
      "externalUrl": "https://www.youtube.com/watch?v=pJ8brPTokAI",
      "contentText": "> Câu hỏi của bài: **gần một nửa doanh nghiệp trong một báo cáo từng dùng giải pháp số rồi bỏ. Lỗi tại phần mềm hay tại đâu?**\n\nHọc xong bài này, bạn nêu những khó khăn chính, nhận ra mặt trái và đề xuất cách giảm rủi ro *(CLO2, CLO5)*.\n\n## 1. Khó nhất là thói quen, không phải máy móc\n\nCẩm nang chuyển đổi số tách hai điều. **Khó khăn lớn nhất** là thay đổi thói quen. **Thách thức lớn nhất** là nhận thức đúng, và điều này bắt đầu từ người đứng đầu.\n\nSố liệu ở Việt Nam cho thấy khoảng cách giữa \"có dùng\" và \"đã đổi\":\n\n- Theo một khảo sát toàn quốc được VCCI đăng lại ngày 22/8/2025, **69%** doanh nghiệp mới dùng ứng dụng ở mức cơ bản như thư điện tử, phần mềm kế toán. Hơn 5% chưa bắt đầu.\n- Theo báo cáo năm 2022 của Cục Phát triển doanh nghiệp, **48,8%** từng dùng một số giải pháp nhưng nay không còn dùng. Chỉ 2,2% làm chủ được công nghệ.\n\n> [!WARNING] Đọc số liệu khảo sát cho đúng\n> Các bài báo trên không ghi cỡ mẫu, và số 48,8% đã từ năm 2022, trước khi nhiều doanh nghiệp quen với bán hàng trực tuyến. Hãy dùng chúng để thấy xu hướng, đừng coi là con số chính xác của hôm nay.\n\n## 2. Bốn lý do dự án hay hỏng\n\n1. **Không có vấn đề rõ ràng.** \"Người ta làm thì mình cũng làm.\"\n2. **Giao hết cho phòng kỹ thuật.** Người bán hàng không được hỏi, nên không chịu dùng.\n3. **Số hóa cả phần dở.** Quy trình thừa ba chữ ký thì phần mềm sẽ có ba nút duyệt.\n4. **Phần mềm rời rạc.** Năm phần mềm không nói chuyện với nhau, nhân viên phải nhập lại năm lần.\n\n> [!EXAMPLE] Ví dụ 4: Tiệm bánh Mộc bỏ phần mềm sau hai tháng\n> **Chuyện xảy ra:** chủ tiệm mua phần mềm quản lý. Nhân viên vẫn ghi sổ \"cho chắc\", rồi cuối ngày mới nhập máy. Việc tăng gấp đôi, ai cũng than.\n> **Nguyên nhân gốc:** không ai quyết định ngày bỏ sổ giấy.\n> **Cách sửa:** chạy song song đúng hai tuần, ở một cửa hàng, rồi bỏ sổ.\n\n## 3. Mặt trái cần nhìn thẳng\n\n- **Lừa đảo và bắt nạt trên mạng** (Bài 4.3).\n- **Mất quyền riêng tư:** mỗi lần bấm là một dấu vết.\n- **Người bị bỏ lại:** người lớn tuổi, người khuyết tật, vùng sóng yếu.\n- **Phụ thuộc:** nền tảng đổi luật hay tăng phí, người bán chịu theo.\n\nMặt trái không phải lý do để dừng lại. Nó là danh sách việc phải làm: với mỗi dự án số, hãy viết thêm một dòng \"ai có thể bị thiệt, và ta làm gì cho họ?\".\n\n> Nguồn: [VCCI, 22/8/2025](https://vcci.com.vn/news/chuyen-doi-so-o-doanh-nghiep-viet-khoang-cach-lon-giua-ky-vong-va-thuc-tien); [Tạp chí Công Thương, 11/7/2026](https://tapchicongthuong.vn/chuyen-doi-so-trong-doanh-nghiep-nho-va-vua-giai-doan-2026-2030-531142.htm)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào ba bậc: (a) quét hóa đơn giấy thành tệp PDF; (b) bán vé xem phim qua ứng dụng, giá thay đổi theo chỗ trống; (c) dùng phần mềm tính lương theo đúng cách cũ.\n2. Bốn cửa hàng trong một chuỗi muốn cùng xem tồn kho. Công nghệ nào cần trước nhất?\n3. Một trường mua ứng dụng điểm danh nhưng giảng viên vẫn điểm danh giấy. Nêu hai nguyên nhân có thể và một cách sửa.\n\n> **Đáp án:** **(1)** a là số hóa, b là chuyển đổi số vì cách bán và cách định giá đã khác, c là tin học hóa. **(2)** Điện toán đám mây, để mọi cửa hàng cùng xem một nguồn dữ liệu. **(3)** Ví dụ: không ai công bố ngày bỏ giấy, hoặc ứng dụng chậm hơn giấy. Sửa: thử ở hai lớp, hỏi giảng viên vướng ở đâu, sửa xong mới áp dụng rộng.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i01_fc",
      "moduleId": "cds_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Chuyển đổi số là gì (8 thẻ)",
      "summary": "Ba bậc thang, năm công nghệ và khó khăn chính.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cds_fc01_1",
            "front": "Số hóa (digitization) là gì?",
            "back": "Chuyển thông tin từ giấy sang dữ liệu số"
          },
          {
            "id": "cds_fc01_2",
            "front": "Tin học hóa là gì?",
            "back": "Dùng phần mềm làm việc cũ nhanh hơn, quy trình không đổi"
          },
          {
            "id": "cds_fc01_3",
            "front": "Chuyển đổi số thay đổi điều gì?",
            "back": "Cách làm việc, cách phục vụ và cách tạo ra giá trị"
          },
          {
            "id": "cds_fc01_4",
            "front": "IoT",
            "back": "Đồ vật có cảm biến, tự gửi dữ liệu qua mạng"
          },
          {
            "id": "cds_fc01_5",
            "front": "Điện toán đám mây",
            "back": "Thuê máy chủ và phần mềm qua Internet, dùng bao nhiêu trả bấy nhiêu"
          },
          {
            "id": "cds_fc01_6",
            "front": "Khi nào nên nghĩ đến chuỗi khối?",
            "back": "Khi nhiều bên cùng ghi một sổ và không hoàn toàn tin nhau"
          },
          {
            "id": "cds_fc01_7",
            "front": "Nét riêng của cách mạng công nghiệp lần thứ tư",
            "back": "Nhiều công nghệ hội tụ, nối thế giới vật lý với thế giới số"
          },
          {
            "id": "cds_fc01_8",
            "front": "Khó khăn lớn nhất của chuyển đổi số",
            "back": "Thay đổi thói quen của con người"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i01_quiz",
      "moduleId": "cds_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Chuyển đổi số là gì (8 câu • 15 phút)",
      "summary": "Kiểm tra ba bậc thang, công nghệ số và khó khăn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "cds_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Quét hồ sơ giấy thành tệp PDF là ví dụ của việc gì?",
            "options": [
              {
                "id": "a",
                "text": "Chuyển đổi số"
              },
              {
                "id": "b",
                "text": "Đổi mới mô hình kinh doanh"
              },
              {
                "id": "c",
                "text": "Số hóa"
              },
              {
                "id": "d",
                "text": "Tự động hóa quy trình"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chỉ dạng của thông tin thay đổi; cách làm việc vẫn như cũ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "cds_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Công nghệ nào giúp đồ vật tự gửi dữ liệu nhờ cảm biến?",
            "options": [
              {
                "id": "a",
                "text": "Internet vạn vật"
              },
              {
                "id": "b",
                "text": "Chuỗi khối"
              },
              {
                "id": "c",
                "text": "Điện toán đám mây"
              },
              {
                "id": "d",
                "text": "Bảng tính"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "IoT gắn cảm biến và kết nối mạng vào đồ vật.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "cds_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao dùng phần mềm kế toán mới chưa chắc là chuyển đổi số?",
            "options": [
              {
                "id": "a",
                "text": "Vì phần mềm kế toán không dùng dữ liệu số"
              },
              {
                "id": "b",
                "text": "Vì công việc vẫn theo đúng quy trình cũ, chỉ nhanh hơn"
              },
              {
                "id": "c",
                "text": "Vì kế toán không được phép dùng phần mềm"
              },
              {
                "id": "d",
                "text": "Vì chuyển đổi số chỉ dành cho cơ quan nhà nước"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phép thử là: tắt phần mềm đi, công việc có quay về đúng như cũ không? Nếu có, đó là tin học hóa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "cds_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Điểm khác căn bản của cách mạng công nghiệp lần thứ tư là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ dựa vào một phát minh duy nhất"
              },
              {
                "id": "b",
                "text": "Máy hơi nước thay sức người"
              },
              {
                "id": "c",
                "text": "Điện lần đầu được dùng trong nhà máy"
              },
              {
                "id": "d",
                "text": "Nhiều công nghệ hội tụ, nối thế giới vật lý với thế giới số"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hơi nước thuộc lần thứ nhất, điện thuộc lần thứ hai. Lần thứ tư không có một phát minh duy nhất làm biểu tượng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "cds_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "1.316.558 sản phẩm đã đăng ký truy xuất nguồn gốc nhưng chỉ 12,55% có dữ liệu thật. Điều này cho thấy gì?",
            "options": [
              {
                "id": "a",
                "text": "Hệ thống đã thành công hoàn toàn"
              },
              {
                "id": "b",
                "text": "Người tiêu dùng không cần biết nguồn gốc"
              },
              {
                "id": "c",
                "text": "Dữ liệu càng ít càng tốt"
              },
              {
                "id": "d",
                "text": "Đăng ký nhiều chưa có nghĩa là cách làm đã thay đổi"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Số tài khoản đo mức đăng ký. Giá trị chỉ có khi dữ liệu được ghi và được dùng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "cds_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Một quán cà phê bỏ nhiều bánh thừa mỗi tối nhưng chưa bao giờ ghi lại số lượng. Bước đầu tiên hợp lý nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Mua hệ thống AI dự báo ngay"
              },
              {
                "id": "b",
                "text": "Lập chuỗi khối để lưu công thức bánh"
              },
              {
                "id": "c",
                "text": "Ghi số bánh thừa theo ngày trong vài tuần"
              },
              {
                "id": "d",
                "text": "Ngừng bán bánh"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chưa có dữ liệu thì AI không có gì để học. Một bảng đếm đơn giản có khi đã đủ để giảm bánh thừa.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "cds_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Một phường chuyển hẳn sang đăng ký khám bệnh qua ứng dụng. Nhiều người lớn tuổi không đăng ký được. Cách làm có trách nhiệm nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Giữ thêm kênh điện thoại hoặc người hỗ trợ tại chỗ, đồng thời làm ứng dụng dễ dùng hơn"
              },
              {
                "id": "b",
                "text": "Chờ họ tự học"
              },
              {
                "id": "c",
                "text": "Bỏ ứng dụng và quay lại giấy hoàn toàn"
              },
              {
                "id": "d",
                "text": "Từ chối khám cho người không dùng ứng dụng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mặt trái không phải lý do để dừng, mà là việc cần giải quyết. Không ai được mất quyền lợi vì không dùng được công nghệ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "cds_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Công ty mua phần mềm duyệt chi, nhưng quy trình cũ có ba chữ ký giống nhau. Nên làm gì trước khi cài đặt?",
            "options": [
              {
                "id": "a",
                "text": "Đưa nguyên cả ba bước vào phần mềm"
              },
              {
                "id": "b",
                "text": "Bỏ những bước duyệt không cần thiết rồi mới đưa lên phần mềm"
              },
              {
                "id": "c",
                "text": "Thêm chữ ký thứ tư cho chắc"
              },
              {
                "id": "d",
                "text": "Để phòng kỹ thuật tự quyết"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Số hóa một quy trình dở thì được một quy trình dở chạy nhanh hơn. Hãy sửa quy trình trước.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i02_nation",
      "moduleId": "cds_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Việt Nam chuyển đổi số để làm gì, và đang ở đâu?",
      "summary": "Ba trụ cột quốc gia, tỉ trọng kinh tế số 14,02% GDP, mục tiêu 2030 và khung pháp luật mới.",
      "externalUrl": "https://www.youtube.com/watch?v=PnxvFdv9A1o",
      "contentText": "> Câu hỏi của bài: **kinh tế số chiếm 46,30% GRDP của Bắc Ninh nhưng chỉ 13,43% của TP. Hồ Chí Minh. Có phải Bắc Ninh \"số hơn\" không?**\n\nHọc xong bài này, bạn giải thích ba trụ cột của chuyển đổi số quốc gia và đọc đúng chỉ tiêu kinh tế số *(CLO1, CLO2)*.\n\n## 1. Ba trụ cột\n\nChuyển đổi số quốc gia là thay đổi cách làm việc của cả ba khu vực cùng lúc:\n\n- **Chính phủ số:** cơ quan nhà nước vận hành và ra quyết định dựa trên dữ liệu.\n- **Kinh tế số:** hoạt động kinh tế dựa trên dữ liệu, hạ tầng và nền tảng số.\n- **Xã hội số:** người dân giao tiếp, học tập, chữa bệnh, mua bán chủ yếu qua dịch vụ số.\n\nBa trụ cột này được định nghĩa trong Điều 3 của Luật Chuyển đổi số, có hiệu lực từ ngày 1/7/2026. Ví dụ dễ thấy: bạn đăng ký kinh doanh qua mạng (chính phủ số), bán hàng qua sàn (kinh tế số), và học thêm qua lớp trực tuyến (xã hội số).\n\n## 2. Đang ở đâu?\n\n| Năm | Kinh tế số trong GDP |\n| :---: | :---: |\n| 2021 | 12,87% |\n| 2025 (ước tính) | 14,02% |\n| Mục tiêu 2030 theo Quyết định 749/QĐ-TTg | 20% |\n| Mục tiêu 2030 theo Nghị quyết 57-NQ/TW | tối thiểu 30% |\n\nTrong 14,02% của năm 2025, **8,42%** đến từ các ngành số lõi như sản xuất điện tử, viễn thông, phần mềm; **5,6%** đến từ việc các ngành khác dùng công nghệ số.\n\n\n> [!EXAMPLE] Ví dụ 1: Mục tiêu cách thực tế bao xa?\n> **Đã đi:** từ 2021 đến 2025, tỉ trọng tăng 14,02 - 12,87 = 1,15 điểm phần trăm trong 4 năm, khoảng 0,29 điểm mỗi năm.\n> **Còn lại:** muốn đạt 20% vào năm 2030 phải tăng thêm 5,98 điểm trong 5 năm, khoảng 1,20 điểm mỗi năm.\n> **Kết luận:** tốc độ phải nhanh gấp khoảng 4 lần. Làm thêm như cũ là không đủ, phải đổi cách làm.\n\n\n> [!TIP] Góc nhìn Việt Nam: Vì sao Bắc Ninh dẫn đầu?\n> Năm 2025, tỉ trọng kinh tế số trong GRDP của Bắc Ninh là 46,30%, Thái Nguyên 29,53%, Hà Nội 17,34%, TP. Hồ Chí Minh 13,43%. Sản xuất hàng điện tử được tính vào ngành số lõi, nên tỉnh có nhà máy điện tử lớn sẽ có tỉ trọng cao.\n> Vậy chỉ số này đo **cơ cấu ngành**, chưa đo việc người dân và cửa hàng nhỏ ở đó dùng công nghệ giỏi đến đâu.\n> Nguồn: [Cục Thống kê, 5/1/2026](https://www.nso.gov.vn/tin-tuc-thong-ke/2026/01/thong-cao-bao-chi-ty-trong-gia-tri-tang-them-cua-kinh-te-so-trong-gdp-grdp-giai-doan-2021-2025/)\n\n## 3. Vì sao Việt Nam cần, và có cơ hội không?\n\n- **Cần:** muốn tăng thu nhập, phải tạo ra nhiều giá trị hơn trong mỗi giờ làm. Công nghệ số là một trong các cách nhanh nhất để làm điều đó.\n- **Cơ hội:** người đi sau có thể bỏ qua công nghệ cũ. Nhiều người Việt dùng thanh toán bằng mã QR mà chưa từng có thẻ tín dụng.\n- **Điều kiện:** cơ hội chỉ thành kết quả khi có hạ tầng, có kỹ năng và có luật bảo vệ người dùng.\n\n> Nguồn: [Tin nhanh Chứng khoán, 28/1/2026](https://www.tinnhanhchungkhoan.vn/kinh-te-so-dong-luc-tang-truong-moi-cua-viet-nam-post384491.html); [Luật 148/2025/QH15](https://expertis.vn/van-ban/luat-chuyen-doi-so-2025-so-148-2025-qh15/)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i02_disrupt",
      "moduleId": "cds_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: \"Chuyển đổi số hay là chết\" có đúng không?",
      "summary": "Vì sao công ty mạnh vẫn thua, hai điều kiện của một mô hình đột phá và cách tự kiểm tra.",
      "externalUrl": "https://www.youtube.com/watch?v=OpT_ZFxGiEM",
      "contentText": "> Câu hỏi của bài: **một ứng dụng giao đồ ăn mới mở trong khu bạn ở. Nó là đối thủ bình thường hay là mối đe dọa thật sự với quán cơm nhà bạn?**\n\nHọc xong bài này, bạn giải thích vì sao doanh nghiệp cần chuyển đổi số và phân biệt đối thủ thường với kẻ đột phá *(CLO1, CLO2)*.\n\n## 1. Khẩu hiệu và sự thật\n\n\"Chuyển đổi số hay là chết\" là câu nói để thúc giục, không phải quy luật. Không phải ai chậm cũng chết, và không phải ai nhanh cũng sống. Nói đúng hơn: **khi khách hàng đã đổi cách mua, doanh nghiệp không đổi cách bán sẽ mất dần khách**.\n\nCác công ty điện thoại, máy ảnh phim từng dẫn đầu rồi sa sút thường được kể như bài học. Điểm chung không phải là họ thiếu kỹ sư giỏi. Họ khó từ bỏ việc **đang** mang lại nhiều tiền.\n\n## 2. Hai điều kiện của một mô hình đột phá\n\nDavid L. Rogers, tác giả giáo trình chính của môn học, cho rằng một đối thủ chỉ thật sự gây **đột phá** khi thỏa cả hai điều kiện:\n\n1. **Khác biệt lớn về giá trị:** ít nhất một nhóm khách thấy nó tốt hơn hẳn.\n2. **Khác biệt lớn về mạng lưới tạo giá trị:** cách nó làm ra, giao và thu tiền khác đến mức doanh nghiệp cũ rất khó bắt chước.\n\n> [!EXAMPLE] Ví dụ 2: Ba đối thủ của quán cơm\n> **Quán cơm mới, rẻ hơn 2 nghìn đồng:** giá trị hơn một chút, cách làm y hệt. Đối thủ thường.\n> **Quán cơm có trang đặt món riêng:** tiện hơn rõ, nhưng quán bạn cũng làm được trong vài tuần. Vẫn là đối thủ thường.\n> **Bếp trung tâm chỉ bán qua ứng dụng, không có mặt bằng, dùng dữ liệu hàng nghìn đơn để chọn món:** khách văn phòng thấy tiện hơn hẳn, và quán có mặt bằng khó bắt chước. Đây là mối đe dọa đột phá.\n\n## 3. Doanh nghiệp cần, và mỗi người cũng cần\n\n**Doanh nghiệp** chuyển đổi số để: hiểu khách hơn, giảm việc thừa, ra quyết định nhanh hơn và mở nguồn thu mới. Nếu một dự án không gắn với ít nhất một trong bốn điều này, hãy xem lại.\n\n**Cá nhân** cần vì công việc đang đổi. Theo khảo sát hơn 1.000 công ty của Diễn đàn Kinh tế Thế giới (tháng 1/2025), gần 40% kỹ năng cần cho công việc sẽ thay đổi đến năm 2030.\n\n> [!WARNING] Lỗi hay gặp\n> Đừng gọi mọi sản phẩm mới là \"đột phá\". Một sản phẩm tốt hơn nhưng doanh nghiệp cũ bắt chước được ngay thì chỉ là cải tiến. Phải kiểm tra **cả hai** điều kiện.\n\n> Nguồn: [Tóm tắt sách của David L. Rogers, Readingraphics](https://readingraphics.com/book-summary-the-digital-transformation-playbook/33037); [Diễn đàn Kinh tế Thế giới, 1/2025](https://weforum.org/press/2025/01/future-of-jobs-report-2025-78-million-new-job-opportunities-by-2030-but-urgent-upskilling-needed-to-prepare-workforces/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i02_domains",
      "moduleId": "cds_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Năm phương diện của Rogers giúp nhìn một doanh nghiệp thế nào?",
      "summary": "Khách hàng, cạnh tranh, dữ liệu, đổi mới, giá trị: trước và sau khi có công nghệ số.",
      "externalUrl": "https://www.youtube.com/watch?v=CPZvupB2W2A",
      "contentText": "> Câu hỏi của bài: **nếu chỉ được hỏi chủ một doanh nghiệp năm câu để biết họ \"số\" đến đâu, bạn sẽ hỏi gì?**\n\nHọc xong bài này, bạn dùng năm phương diện để chẩn đoán một doanh nghiệp *(CLO1, CLO3)*.\n\n## 1. Năm phương diện\n\nRogers cho rằng chuyển đổi số không chủ yếu là chuyện công nghệ, mà là chuyện **chiến lược và cách nghĩ mới** ở năm phương diện:\n\n| Phương diện | Cách nghĩ cũ | Cách nghĩ mới | Câu hỏi chẩn đoán |\n| :--- | :--- | :--- | :--- |\n| **Khách hàng** | Đám đông nghe quảng cáo | Mạng lưới: khách nói với nhau, nói lại với bạn | Khách nói gì về bạn khi bạn không có mặt? |\n| **Cạnh tranh** | Đối thủ cùng ngành, được thua rõ ràng | Vừa là đối tác vừa là đối thủ; nền tảng nối nhiều bên | Ai đứng giữa bạn và khách? |\n| **Dữ liệu** | Để báo cáo cuối tháng | Là tài sản, nối giữa các phòng ban | Quyết định gần nhất dựa vào dữ liệu là gì? |\n| **Đổi mới** | Dự án lớn, sếp quyết, sợ sai | Thử nhỏ, thử nhanh, học từ kết quả | Tháng này bạn thử điều gì mới? |\n| **Giá trị** | Giữ nguyên lời hứa với khách | Liên tục hỏi: khách còn cần ta vì điều gì? | Ba năm nữa khách trả tiền cho điều gì? |\n\n> [!EXAMPLE] Ví dụ 3: Chẩn đoán Tiệm bánh Mộc\n> **Khách hàng (2/5):** có trang mạng xã hội, nhưng chỉ đăng ảnh, ít trả lời bình luận.\n> **Cạnh tranh (3/5):** bán qua ứng dụng giao hàng, biết mình phụ thuộc vào họ.\n> **Dữ liệu (1/5):** sổ giấy, không biết khách nào quay lại.\n> **Đổi mới (2/5):** chủ tiệm tự nghĩ món mới, làm một mẻ lớn rồi mới biết ế.\n> **Giá trị (3/5):** \"bánh ngon, tươi\", đúng nhưng ai cũng nói vậy.\n> **Kết luận:** dữ liệu yếu nhất, và nó kéo theo khách hàng lẫn đổi mới. Nên bắt đầu từ đó.\n\n## 2. Dùng khung này cho đúng\n\nĐiểm số chỉ có ích khi có **bằng chứng** đi kèm. Đừng hỏi \"anh có chú trọng dữ liệu không?\", vì ai cũng trả lời có. Hãy hỏi \"cho tôi xem báo cáo gần nhất anh dùng để ra quyết định\".\n\nCũng đừng cố đưa cả năm phương diện lên điểm 5. Hãy tìm phương diện yếu nhất đang **cản** mục tiêu kinh doanh, và làm nó trước.\n\n> [!TIP] Nối với tuần thực hành\n> Đề cương yêu cầu dùng năm phương diện này trong tuần thực hành. Bạn sẽ gặp lại chúng ở Bài tập 1 (chẩn đoán) và Bài 7.4 (mạng lưới khách hàng và thử nghiệm).\n\n> Nguồn: [Trường Kinh doanh Columbia, giới thiệu sách của Rogers](https://business.columbia.edu/insights/chazen-global-insights/digital-transformation-playbook-rethink-your-business-digital-age)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Tỉ trọng kinh tế số của một tỉnh tăng từ 9% lên 12% trong 3 năm. Mỗi năm tăng trung bình bao nhiêu điểm phần trăm? Nếu giữ tốc độ đó, bao nhiêu năm nữa đạt 20%?\n2. Dùng hai điều kiện để xét: ngân hàng chỉ có trên điện thoại, không có chi nhánh. Nó có phải mối đe dọa đột phá với ngân hàng truyền thống không?\n3. Chọn một quán bạn hay đến. Chấm phương diện \"dữ liệu\" từ 1 đến 5 và ghi một bằng chứng.\n\n> **Đáp án:** **(1)** 1 điểm mỗi năm; còn 8 điểm nên cần 8 năm. **(2)** Điều kiện 1: có, với khách trẻ thấy tiện hơn hẳn. Điều kiện 2: một phần, vì ngân hàng cũ cũng làm được ứng dụng nhưng khó bỏ chi phí chi nhánh. Câu trả lời tốt phải xét đủ cả hai. **(3)** Ví dụ: 2 điểm, vì quán có máy tính tiền nhưng nhân viên không biết món nào bán chạy nhất tuần trước.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i02_fc",
      "moduleId": "cds_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Vì sao cần chuyển đổi số (7 thẻ)",
      "summary": "Ba trụ cột, đột phá và năm phương diện.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cds_fc02_1",
            "front": "Ba trụ cột của chuyển đổi số quốc gia",
            "back": "Chính phủ số, kinh tế số, xã hội số"
          },
          {
            "id": "cds_fc02_2",
            "front": "Kinh tế số chiếm bao nhiêu GDP năm 2025?",
            "back": "14,02% (ước tính)"
          },
          {
            "id": "cds_fc02_3",
            "front": "Ngành số lõi gồm những gì?",
            "back": "Sản xuất điện tử, viễn thông, phần mềm và dịch vụ dữ liệu"
          },
          {
            "id": "cds_fc02_4",
            "front": "Hai điều kiện của mô hình đột phá",
            "back": "Giá trị hơn hẳn cho khách, và cách tạo giá trị khó bắt chước"
          },
          {
            "id": "cds_fc02_5",
            "front": "Năm phương diện của Rogers",
            "back": "Khách hàng, cạnh tranh, dữ liệu, đổi mới, giá trị"
          },
          {
            "id": "cds_fc02_6",
            "front": "Cách nghĩ mới về khách hàng",
            "back": "Khách hàng là mạng lưới, nói với nhau và nói lại với doanh nghiệp"
          },
          {
            "id": "cds_fc02_7",
            "front": "Cách nghĩ mới về đổi mới",
            "back": "Thử nhỏ, thử nhanh và học từ kết quả"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i02_quiz",
      "moduleId": "cds_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Vì sao cần chuyển đổi số (7 câu • 15 phút)",
      "summary": "Kiểm tra ba trụ cột, chỉ tiêu kinh tế số, đột phá và năm phương diện.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "cds_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Ba trụ cột của chuyển đổi số quốc gia là gì?",
            "options": [
              {
                "id": "a",
                "text": "Phần cứng, phần mềm, Internet"
              },
              {
                "id": "b",
                "text": "Trung ương, tỉnh, xã"
              },
              {
                "id": "c",
                "text": "Chính phủ số, kinh tế số, xã hội số"
              },
              {
                "id": "d",
                "text": "Khách hàng, dữ liệu, giá trị"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ba khái niệm này được định nghĩa trong Điều 3 của Luật Chuyển đổi số.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "cds_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Phương diện nào KHÔNG thuộc năm phương diện của Rogers?",
            "options": [
              {
                "id": "a",
                "text": "Mặt bằng"
              },
              {
                "id": "b",
                "text": "Khách hàng"
              },
              {
                "id": "c",
                "text": "Dữ liệu"
              },
              {
                "id": "d",
                "text": "Đổi mới"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Năm phương diện là khách hàng, cạnh tranh, dữ liệu, đổi mới và giá trị.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "cds_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao tỉ trọng kinh tế số của Bắc Ninh cao hơn nhiều so với TP. Hồ Chí Minh?",
            "options": [
              {
                "id": "a",
                "text": "Vì TP. Hồ Chí Minh không có Internet"
              },
              {
                "id": "b",
                "text": "Vì sản xuất điện tử được tính là ngành số lõi và chiếm phần lớn kinh tế của tỉnh"
              },
              {
                "id": "c",
                "text": "Vì mọi cửa hàng nhỏ ở Bắc Ninh đều bán trực tuyến"
              },
              {
                "id": "d",
                "text": "Vì chỉ tiêu này đo số người dùng điện thoại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chỉ tiêu đo giá trị tăng thêm, nên phụ thuộc nhiều vào cơ cấu ngành.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "cds_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Quán mới dùng đúng cách nấu và cách bán như quán bạn, chỉ rẻ hơn một chút. Theo Rogers, đó là gì?",
            "options": [
              {
                "id": "a",
                "text": "Một mô hình đột phá"
              },
              {
                "id": "b",
                "text": "Một nền tảng"
              },
              {
                "id": "c",
                "text": "Một đối tác"
              },
              {
                "id": "d",
                "text": "Một đối thủ bình thường"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Giá trị chỉ hơn một chút và cách làm dễ bắt chước, nên không thỏa điều kiện nào.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "cds_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Để chấm phương diện \"dữ liệu\" của một doanh nghiệp, câu hỏi nào cho bằng chứng tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Anh có coi trọng dữ liệu không?"
              },
              {
                "id": "b",
                "text": "Anh có thích công nghệ không?"
              },
              {
                "id": "c",
                "text": "Công ty anh có hiện đại không?"
              },
              {
                "id": "d",
                "text": "Cho tôi xem báo cáo gần nhất anh dùng để ra quyết định"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu hỏi có hoặc không dễ nhận câu trả lời đẹp. Xin xem vật chứng thì biết sự thật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "cds_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Tỉ trọng kinh tế số tăng từ 12,87% (2021) lên 14,02% (2025). Trung bình mỗi năm tăng khoảng bao nhiêu điểm phần trăm?",
            "options": [
              {
                "id": "a",
                "text": "1,15"
              },
              {
                "id": "b",
                "text": "3,50"
              },
              {
                "id": "c",
                "text": "0,29"
              },
              {
                "id": "d",
                "text": "0,05"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "(14,02 - 12,87) / 4 = 1,15 / 4 ≈ 0,29. Số 1,15 là mức tăng của cả bốn năm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "cds_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Một tiệm bánh có điểm chẩn đoán: khách hàng 2, cạnh tranh 3, dữ liệu 1, đổi mới 2, giá trị 3. Mục tiêu là tăng khách quay lại. Nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Ghi lại khách nào mua gì, khi nào, có sự đồng ý của họ"
              },
              {
                "id": "b",
                "text": "Mở thêm cửa hàng thứ tư"
              },
              {
                "id": "c",
                "text": "Giảm giá mọi loại bánh 30%"
              },
              {
                "id": "d",
                "text": "Đổi biển hiệu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dữ liệu yếu nhất và cản trực tiếp mục tiêu: không biết ai đã mua thì không thể mời họ quay lại.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i03_roles",
      "moduleId": "cds_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Ai dẫn dắt, ai làm, ai tham gia chuyển đổi số?",
      "summary": "Ba vai trò, bốn loại doanh nghiệp công nghệ số và vì sao đây là việc của toàn dân.",
      "externalUrl": "https://www.youtube.com/watch?v=cV_29ZX6HCc",
      "contentText": "> Câu hỏi của bài: **giám đốc nói: \"Việc này tôi giao cho phòng IT\". Dự án đang gặp nguy hiểm gì?**\n\nHọc xong bài này, bạn phân vai rõ ràng cho một dự án số và nhận ra dự án thiếu người dẫn dắt *(CLO1, CLO4)*.\n\n## 1. Ba vai trò, ba câu hỏi\n\n| Vai trò | Trả lời câu hỏi | Việc phải làm | Ở Tiệm bánh Mộc |\n| :--- | :--- | :--- | :--- |\n| **Người dẫn dắt** | Vì sao đổi, đổi đến đâu? | Chọn mục tiêu, cho nguồn lực, gỡ vướng, tự mình dùng trước | Chủ tiệm |\n| **Chuyên gia công nghệ số** | Làm bằng cách nào? | Chọn công cụ, dựng hệ thống, giữ an toàn dữ liệu | Công ty phần mềm, một nhân viên rành máy tính |\n| **Người tham gia** | Có dùng được trong việc thật không? | Nói ra chỗ vướng, thử, góp ý, đổi thói quen | Thợ bánh, người bán, và cả khách |\n\nPhòng IT trả lời giỏi câu \"làm bằng cách nào\", nhưng không có quyền trả lời câu \"vì sao đổi\". Khi không ai trả lời câu đầu tiên, dự án sẽ tối ưu phần mềm thay vì tối ưu công việc.\n\n> [!EXAMPLE] Ví dụ 1: Bảng phân vai trên một trang giấy\n> **Việc:** đưa phần nhận đơn bánh sinh nhật lên biểu mẫu trực tuyến.\n> **Quyết định cuối cùng:** chủ tiệm. Chỉ **một** người.\n> **Người làm:** chị Lan (cửa hàng 1) và công ty phần mềm.\n> **Phải hỏi ý kiến:** thợ trưởng ở xưởng, kế toán.\n> **Cần được báo:** hai cửa hàng còn lại.\n\n## 2. Có những loại doanh nghiệp công nghệ số nào?\n\nBạn không phải tự làm hết. Có thể nhìn thị trường theo bốn nhóm:\n\n- **Làm chủ công nghệ lõi:** tạo ra nền tảng, thiết bị.\n- **Làm sản phẩm:** phần mềm bán hàng, kế toán, quản lý.\n- **Triển khai và tích hợp:** lắp ráp giải pháp cho từng khách.\n- **Khởi nghiệp sáng tạo:** thử mô hình mới với công nghệ có sẵn.\n\nKhẩu hiệu **Make in Viet Nam** khuyến khích doanh nghiệp Việt tự thiết kế và làm ra sản phẩm, không dừng ở lắp ráp. Với người mua, \"hàng Việt\" là một điểm cộng khi sản phẩm hợp luật Việt Nam và có người hỗ trợ bằng tiếng Việt, nhưng vẫn phải so chất lượng và giá.\n\n## 3. Vì sao gọi là cuộc cách mạng toàn dân?\n\nVì công nghệ chỉ tạo giá trị khi có người dùng. Mã QR ở chợ vô nghĩa nếu người bán không biết kiểm tra tiền đã vào. Khắp nơi có Tổ công nghệ số cộng đồng hướng dẫn bà con; theo C06, khoảng 93,5 nghìn tổ đang hoạt động (10/2026).\n\n> [!WARNING] Dấu hiệu thiếu người dẫn dắt\n> Không ai nói được mục tiêu bằng một con số. Sếp yêu cầu báo cáo giấy trong khi nhân viên đã dùng phần mềm. Mọi cuộc họp đều bàn về tính năng, không ai nhắc đến khách hàng.\n\n> Nguồn: [VTV, 19/10/2026](https://vtv.vn/phat-trien-cong-dan-so-hon-864-trieu-tai-khoan-dinh-danh-dien-tu-duoc-cap-100261019105554318.htm)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i03_roadmap",
      "moduleId": "cds_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Lộ trình chuyển đổi số bắt đầu từ đâu?",
      "summary": "Đổi trước khủng hoảng, đo mức sẵn sàng, năm chặng và cách chọn việc làm trước.",
      "externalUrl": "https://www.youtube.com/watch?v=HvFRBODCy38",
      "contentText": "> Câu hỏi của bài: **nên đợi khủng hoảng rồi mới đổi, hay đổi khi mọi thứ còn tốt?**\n\nHọc xong bài này, bạn lập được lộ trình năm chặng và xếp thứ tự ưu tiên cho các việc *(CLO1, CLO3)*.\n\n## 1. Sửa mái nhà khi trời nắng\n\nKhủng hoảng giúp mọi người chịu đổi nhanh, nhưng lúc đó tiền và thời gian đều ít. Đổi khi còn tốt thì có nguồn lực, nhưng khó thuyết phục vì \"đang ổn mà\". Cách dung hòa là **thử nghiệm nhỏ ngay bây giờ**: tốn ít, học nhanh, và khi khủng hoảng đến bạn đã có sẵn cách làm.\n\nNgười ta hay nói: cách tốt nhất để dự đoán tương lai là tạo ra nó. Hiểu cho đúng: bạn không đoán được khách sẽ thích gì, nhưng có thể đưa cho 50 khách dùng thử và nhìn họ làm.\n\n## 2. Năm chặng đường\n\n| Chặng | Việc chính | Xong khi nào? |\n| :--- | :--- | :--- |\n| 1. Chẩn đoán | Chấm năm phương diện, vẽ quy trình đau nhất | Có một vấn đề và một con số |\n| 2. Dọn dữ liệu | Thống nhất mã khách, mã hàng; một nguồn dữ liệu | Hai phòng ban ra cùng một con số |\n| 3. Thử nhỏ | Một cửa hàng, một quy trình, 4 đến 8 tuần | So được trước và sau |\n| 4. Mở rộng | Đào tạo, sửa quy trình, bỏ cách cũ | Cách cũ đã ngừng hẳn |\n| 5. Đổi mô hình | Sản phẩm, dịch vụ hoặc nguồn thu mới từ dữ liệu | Có doanh thu trước đây không có |\n\nCác chặng không phải lúc nào cũng đi thẳng. Thử nhỏ thất bại thì quay lại chẩn đoán, và đó là chuyện bình thường.\n\n## 3. Chọn việc làm trước\n\nChấm mỗi ý tưởng theo hai câu hỏi, thang 1 đến 5: **giúp được bao nhiêu** và **khó đến đâu**. Lấy điểm giúp chia điểm khó.\n\n> [!EXAMPLE] Ví dụ 2: Bốn ý tưởng của Tiệm bánh Mộc\n> **Biểu mẫu đặt bánh trực tuyến:** giúp 4, khó 2, tỉ số 2,0.\n> **Mã QR tự đối chiếu tiền cọc:** giúp 4, khó 2, tỉ số 2,0.\n> **AI dự báo số bánh:** giúp 3, khó 4, tỉ số 0,75. Để sau, vì chưa có dữ liệu.\n> **Ứng dụng riêng của tiệm:** giúp 2, khó 5, tỉ số 0,4. Bỏ.\n> **Kết luận:** làm hai việc đầu cùng lúc, vì chúng nằm trên cùng một quy trình.\n\n\n> [!TIP] Địa phương bắt đầu thế nào cho dễ?\n> Cùng một cách nghĩ: chọn một việc mà nhiều người dân gặp hằng tháng, ví dụ xếp hàng xác nhận giấy tờ. Làm trọn vẹn ở một xã, đo thời gian chờ trước và sau, rồi mới nhân rộng.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i03_strategy",
      "moduleId": "cds_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Viết chiến lược số và chọn nền tảng thế nào?",
      "summary": "Chiến lược trên một trang, nền tảng số là gì, sáu câu hỏi trước khi ký hợp đồng và khi nào nên thuê tư vấn.",
      "externalUrl": "https://www.youtube.com/watch?v=423K2a-zIOc",
      "contentText": "> Câu hỏi của bài: **hai phần mềm giá như nhau. Một bên cho tải toàn bộ dữ liệu về bất cứ lúc nào, bên kia thì không. Khác biệt đó đáng giá bao nhiêu?**\n\nHọc xong bài này, bạn viết chiến lược số trên một trang và chọn nền tảng bằng tiêu chí rõ ràng *(CLO1, CLO3)*.\n\n## 1. Chiến lược số trên một trang\n\nChiến lược không phải danh sách phần mềm sẽ mua. Nó trả lời năm câu:\n\n1. **Khách nào, vấn đề gì?** Người đặt bánh sinh nhật phải chờ nhiều giờ mới được xác nhận.\n2. **Mục tiêu bằng số, có thời hạn?** Xác nhận trong 15 phút, trước ngày 30/6.\n3. **Đổi điều gì trong cách làm?** Khách tự điền, xưởng và cửa hàng cùng xem một lịch.\n4. **Cần gì?** Một biểu mẫu, một lịch chung, hai buổi tập huấn.\n5. **Không làm gì?** Chưa làm ứng dụng riêng, chưa dùng AI.\n\nCâu thứ năm hay bị quên nhất, nhưng nó bảo vệ bốn câu còn lại.\n\n## 2. Nền tảng số là gì?\n\nTheo Luật Chuyển đổi số, nền tảng số là hệ thống thông tin tạo ra môi trường số để các bên giao dịch, cung cấp, sử dụng hoặc phát triển sản phẩm, dịch vụ. Có thể hình dung nó như **khu chợ có sẵn điện nước**: bạn thuê sạp và bán ngay, không phải xây chợ.\n\nVới doanh nghiệp nhỏ, dùng nền tảng có sẵn thường là lựa chọn đầu tiên. Từ ngày 15/1/2026, theo Nghị định 20/2026/NĐ-CP, doanh nghiệp nhỏ, siêu nhỏ, hộ và cá nhân kinh doanh được Nhà nước cung cấp miễn phí nền tảng số và phần mềm kế toán dùng chung.\n\n> [!EXAMPLE] Ví dụ 3: Sáu câu hỏi trước khi ký hợp đồng\n> **1.** Tôi tải toàn bộ dữ liệu về được không, ở dạng nào?\n> **2.** Nó nối được với phần mềm kế toán và ngân hàng của tôi không?\n> **3.** Tổng chi phí ba năm là bao nhiêu, gồm cả đào tạo và phí thêm người dùng?\n> **4.** Dữ liệu khách hàng lưu ở đâu, ai xem được, và có hợp luật không?\n> **5.** Khi hỏng, ai trả lời, trong bao lâu, bằng tiếng gì?\n> **6.** Cho tôi nói chuyện với một khách đã dùng hơn một năm.\n\nTrả lời câu hỏi đầu bài: không tải được dữ liệu nghĩa là khi muốn rời đi, bạn phải bắt đầu lại từ số không. Người ta gọi đó là **bị khóa vào nhà cung cấp**. Giá thuê có thể tăng, và bạn không còn đường thương lượng.\n\n> [!TIP] Có nên thuê tư vấn?\n> Thuê khi bạn thiếu kinh nghiệm hoặc cần người ngoài nói thẳng. Đừng thuê để người khác quyết định thay mình. Hãy yêu cầu ba thứ: kết quả viết ra được, việc chuyển giao cho nhân viên của bạn, và công khai nếu họ hưởng hoa hồng từ phần mềm họ giới thiệu.\n\n> Nguồn: [Thanh Niên, 17/1/2026](https://thanhnien.vn/mien-phi-phan-mem-ke-toan-cho-ho-kinh-doanh-tu-151-185260117094153246.htm)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i03_money",
      "moduleId": "cds_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Chi bao nhiêu cho chuyển đổi số là vừa?",
      "summary": "Tổng chi phí sở hữu, thời gian hoàn vốn, ROI và chi phí của việc không làm gì.",
      "externalUrl": "https://www.youtube.com/watch?v=y_JZ4lb5xgg",
      "contentText": "> Câu hỏi của bài: **phần mềm A giá 60 triệu đồng mua đứt. Phần mềm B thuê 2,5 triệu mỗi tháng. Sau ba năm, cái nào rẻ hơn?**\n\nHọc xong bài này, bạn tính tổng chi phí, thời gian hoàn vốn, ROI và dùng chúng để quyết định *(CLO2, CLO3)*.\n\n## 1. Giá mua chỉ là phần nổi\n\n**Tổng chi phí sở hữu (TCO)** gồm mọi khoản trong suốt thời gian sử dụng: mua hoặc thuê, cài đặt, chuyển dữ liệu, đào tạo, bảo trì, và giờ làm của nhân viên.\n\n| Khoản, triệu đồng, 3 năm | A (mua) | B (thuê) |\n| :--- | :---: | :---: |\n| Mua hoặc thuê | 60 | 2,5 × 36 = 90 |\n| Máy chủ và bảo trì | 1,5 × 36 = 54 | 0 |\n| Cài đặt, chuyển dữ liệu | 15 | 5 |\n| Đào tạo | 6 | 6 |\n| **Tổng** | **135** | **101** |\n\n\nB có tiền thuê cao hơn giá mua A, nhưng tổng lại rẻ hơn 34 triệu đồng. Số liệu này là minh họa; điều cần nhớ là **cách tính**.\n\n\n## 2. Hoàn vốn và ROI\n\n$$\\text{Hoàn vốn} = \\frac{\\text{Chi phí ban đầu}}{\\text{Lợi ích ròng mỗi tháng}}\\qquad ROI = \\frac{\\text{Lợi ích} - \\text{Chi phí}}{\\text{Chi phí}}\\times 100\\%$$\n\n> [!EXAMPLE] Ví dụ 4: Có nên làm biểu mẫu đặt bánh?\n> **Chi phí ban đầu:** 24 triệu đồng. **Phí hằng tháng:** 2 triệu.\n> **Lợi ích hằng tháng:** tiết kiệm 100 giờ làm, mỗi giờ 40 nghìn đồng, tức 4 triệu; bớt 20 bánh làm sai, mỗi bánh 200 nghìn, tức 4 triệu. Tổng 8 triệu.\n> **Lợi ích ròng mỗi tháng:** 8 - 2 = 6 triệu. **Hoàn vốn:** 24 / 6 = 4 tháng.\n> **ROI năm đầu:** lợi ích 96, chi phí 24 + 24 = 48, nên ROI = (96 - 48) / 48 = 100%.\n> **Kiểm tra lại:** nếu lợi ích chỉ bằng một nửa dự tính, lợi ích ròng còn 4 - 2 = 2 triệu, hoàn vốn mất 12 tháng. Vẫn chấp nhận được.\n\n\n> [!WARNING] Giờ tiết kiệm chưa phải là tiền\n> 100 giờ chỉ thành tiền khi bạn làm được gì đó với chúng: bán thêm, bớt tăng ca, hoặc không phải tuyển thêm người. Nếu nhân viên chỉ rảnh hơn, lợi ích bằng tiền là 0. Hãy viết rõ giờ đó sẽ dùng vào đâu.\n\n## 3. Bao nhiêu là vừa?\n\nCẩm nang chuyển đổi số nêu mức chi trung bình của thế giới khoảng 2 đến 3% doanh thu, còn Việt Nam khoảng 0,3%. Cẩm nang cũng khuyên dành ít nhất 10% ngân sách số cho an toàn thông tin. Cẩm nang không ghi năm của số liệu, nên hãy xem đây là mức tham khảo.\n\nCách an toàn cho doanh nghiệp nhỏ: chi từng bước, mỗi bước **tự trả được tiền cho bước sau**. Và đừng quên cột cuối cùng trong bảng so sánh: **chi phí của việc không làm gì**, ví dụ số khách bỏ đi vì phải chờ.\n\n> Nguồn: [Cẩm nang chuyển đổi số: chi bao nhiêu tiền?](https://special.nhandan.vn/chuyendoiso-baonhieutien/index.html)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Ai nên là người quyết định cuối cùng khi một bệnh viện chuyển sang hồ sơ điện tử: trưởng phòng IT, giám đốc, hay công ty phần mềm? Vì sao?\n2. Chấm hai ý tưởng: X giúp 5, khó 4; Y giúp 3, khó 1. Làm việc nào trước?\n3. Dự án tốn 30 triệu đồng ban đầu, phí 1 triệu mỗi tháng, lợi ích 6 triệu mỗi tháng. Tính thời gian hoàn vốn và ROI năm đầu.\n\n> **Đáp án:** **(1)** Giám đốc, vì việc này đổi cách làm của bác sĩ, điều dưỡng và kế toán, vượt ngoài quyền của phòng IT. **(2)** X = 1,25, Y = 3. Làm Y trước. **(3)** Lợi ích ròng 5 triệu mỗi tháng, hoàn vốn 30 / 5 = 6 tháng. Lợi ích năm đầu 72, chi phí 30 + 12 = 42, ROI = 30 / 42 = 71,4%.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i03_fc",
      "moduleId": "cds_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Ai làm và làm thế nào (8 thẻ)",
      "summary": "Vai trò, lộ trình, nền tảng và chi phí.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cds_fc03_1",
            "front": "Người dẫn dắt trả lời câu hỏi nào?",
            "back": "Vì sao đổi và đổi đến đâu"
          },
          {
            "id": "cds_fc03_2",
            "front": "Năm chặng của lộ trình",
            "back": "Chẩn đoán, dọn dữ liệu, thử nhỏ, mở rộng, đổi mô hình"
          },
          {
            "id": "cds_fc03_3",
            "front": "Nền tảng số",
            "back": "Hệ thống tạo môi trường số để các bên giao dịch và dùng dịch vụ"
          },
          {
            "id": "cds_fc03_4",
            "front": "Bị khóa vào nhà cung cấp",
            "back": "Khó rời đi vì không mang được dữ liệu theo"
          },
          {
            "id": "cds_fc03_5",
            "front": "TCO",
            "back": "Tổng chi phí sở hữu, gồm cả đào tạo, bảo trì và giờ làm"
          },
          {
            "id": "cds_fc03_6",
            "front": "Thời gian hoàn vốn",
            "back": "Chi phí ban đầu chia cho lợi ích ròng mỗi tháng"
          },
          {
            "id": "cds_fc03_7",
            "front": "ROI",
            "back": "(Lợi ích - Chi phí) / Chi phí"
          },
          {
            "id": "cds_fc03_8",
            "front": "Câu hay bị quên trong chiến lược số",
            "back": "Chúng ta sẽ KHÔNG làm gì?"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i03_quiz",
      "moduleId": "cds_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Ai làm và làm thế nào (8 câu • 18 phút)",
      "summary": "Kiểm tra vai trò, lộ trình, nền tảng, hoàn vốn và ROI.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "cds_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Ai chịu trách nhiệm trả lời câu \"Vì sao phải đổi?\" trong một dự án số?",
            "options": [
              {
                "id": "a",
                "text": "Nhà cung cấp phần mềm"
              },
              {
                "id": "b",
                "text": "Người dẫn dắt tổ chức"
              },
              {
                "id": "c",
                "text": "Khách hàng"
              },
              {
                "id": "d",
                "text": "Kỹ thuật viên lắp máy"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mục tiêu và mức độ thay đổi là quyết định của người đứng đầu, không giao cho phòng kỹ thuật được.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "cds_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "TCO là viết tắt của khái niệm nào?",
            "options": [
              {
                "id": "a",
                "text": "Tổng chi phí sở hữu"
              },
              {
                "id": "b",
                "text": "Tỉ suất lợi nhuận"
              },
              {
                "id": "c",
                "text": "Tốc độ chuyển đổi"
              },
              {
                "id": "d",
                "text": "Thuế thu nhập công ty"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "TCO cộng mọi khoản trong suốt thời gian sử dụng, không chỉ giá mua.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "cds_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên thử ở một cửa hàng trước khi áp dụng cho cả chuỗi?",
            "options": [
              {
                "id": "a",
                "text": "Vì luật bắt buộc như vậy"
              },
              {
                "id": "b",
                "text": "Vì các cửa hàng khác không cần đổi"
              },
              {
                "id": "c",
                "text": "Để học từ sai sót với chi phí nhỏ và so được trước với sau"
              },
              {
                "id": "d",
                "text": "Để kéo dài dự án"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thử nhỏ giúp sửa lỗi sớm. Khi mở rộng, bạn đã có số liệu để thuyết phục.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "cds_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Trước khi ký hợp đồng phần mềm quản lý khách hàng, câu hỏi nào bảo vệ quyền rời đi của bạn?",
            "options": [
              {
                "id": "a",
                "text": "Phần mềm có màu gì?"
              },
              {
                "id": "b",
                "text": "Công ty có bao nhiêu nhân viên?"
              },
              {
                "id": "c",
                "text": "Có ứng dụng trên đồng hồ không?"
              },
              {
                "id": "d",
                "text": "Tôi có tải toàn bộ dữ liệu về được không?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Không mang được dữ liệu đi thì bạn bị khóa vào nhà cung cấp, dù giá tăng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "cds_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Dự án giúp nhân viên bớt 80 giờ mỗi tháng nhưng không ai biết giờ đó dùng vào đâu. Nên ghi lợi ích bằng tiền thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Nhân 80 với lương và ghi là đã lãi"
              },
              {
                "id": "b",
                "text": "Chưa tính thành tiền cho đến khi có kế hoạch dùng số giờ đó"
              },
              {
                "id": "c",
                "text": "Ghi gấp đôi cho đẹp"
              },
              {
                "id": "d",
                "text": "Bỏ dự án ngay"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giờ tiết kiệm chỉ thành tiền khi bán thêm, bớt tăng ca hoặc khỏi tuyển người.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "cds_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Chi phí ban đầu 36 triệu đồng, lợi ích 9 triệu mỗi tháng, phí 3 triệu mỗi tháng. Bao lâu hoàn vốn?",
            "options": [
              {
                "id": "a",
                "text": "4 tháng"
              },
              {
                "id": "b",
                "text": "12 tháng"
              },
              {
                "id": "c",
                "text": "6 tháng"
              },
              {
                "id": "d",
                "text": "3 tháng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lợi ích ròng 9 - 3 = 6 triệu mỗi tháng; 36 / 6 = 6 tháng. Quên trừ phí sẽ ra 4 tháng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "cds_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Thuê phần mềm 2 triệu đồng mỗi tháng, cài đặt 4 triệu, đào tạo 4 triệu. TCO trong 2 năm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "56 triệu đồng"
              },
              {
                "id": "b",
                "text": "48 triệu đồng"
              },
              {
                "id": "c",
                "text": "32 triệu đồng"
              },
              {
                "id": "d",
                "text": "10 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "2 × 24 = 48; 48 + 4 + 4 = 56 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "cds_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Bốn ý tưởng có điểm giúp và điểm khó: A (5, 5), B (4, 2), C (2, 4), D (3, 3). Nên làm ý tưởng nào trước?",
            "options": [
              {
                "id": "a",
                "text": "Ý tưởng A"
              },
              {
                "id": "b",
                "text": "Ý tưởng C"
              },
              {
                "id": "c",
                "text": "Ý tưởng D"
              },
              {
                "id": "d",
                "text": "Ý tưởng B"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tỉ số giúp chia khó: 1; 2; 0,5; 1. Tỉ số cao nhất là 2.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i03_diagnose",
      "moduleId": "cds_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Chẩn đoán một tổ chức nhỏ",
      "summary": "Tuần 2 đến 4: chấm năm phương diện có bằng chứng, xếp ưu tiên và viết chiến lược một trang (30% theo đề cương).",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để kiểm tra chính tả và gợi ý câu hỏi phỏng vấn. Quan sát, chấm điểm và kết luận phải do nhóm tự làm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 5 người, tuần 2 đến tuần 4. Đề tài **Một tổ chức nhỏ đang ở đâu trên đường chuyển đổi số?** *(CLO1, CLO3, CLO4)*. Kiến thức cần có nằm trong Chương 1 đến 3.\n\n1. **Chọn một tổ chức nhỏ** mà nhóm đến được: quán ăn, cửa hàng, câu lạc bộ, văn phòng khoa. Xin phép trước khi quan sát và phỏng vấn.\n2. **Chấm năm phương diện của Rogers** từ 1 đến 5. Mỗi điểm phải có ít nhất một bằng chứng nhóm tận mắt thấy hoặc nghe.\n3. **Phân loại:** những gì họ đang làm là số hóa dữ liệu, số hóa quy trình hay chuyển đổi số? Giải thích.\n4. **Chọn ba ý tưởng** và xếp thứ tự bằng tỉ số giúp chia khó.\n5. **Viết chiến lược một trang** cho ý tưởng đứng đầu, đủ năm câu, có câu \"không làm gì\".\n\n**Sản phẩm:** báo cáo 3 đến 4 trang, bảng chấm điểm kèm bằng chứng, chiến lược một trang và bảng phân công.\n\n> [!TIP] Buổi thảo luận nhóm\n> Trước khi họp, mỗi người tự chấm điểm riêng. Trong buổi họp chỉ bàn về những ô lệch nhau từ 2 điểm trở lên: đó là chỗ có điều đáng học. Ghi lại cả ý kiến không được chọn.\n\n> [!WARNING] Tôn trọng người giúp mình\n> Không ghi tên thật, số điện thoại hay doanh thu cụ thể của tổ chức nếu họ chưa đồng ý. Gửi lại cho họ một bản tóm tắt: đó là lời cảm ơn có ích nhất.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Bảng phân công rõ, mọi người đều làm, đúng hạn, trung thực về phần có AI hỗ trợ."
          },
          {
            "criterion": "Thảo luận và chẩn đoán (CLO1, CLO4)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Mỗi điểm có bằng chứng tận nơi; phân biệt đúng số hóa với chuyển đổi số; ghi lại cả ý kiến khác nhau trong nhóm."
          },
          {
            "criterion": "Chất lượng đề xuất (CLO1, CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Ba ý tưởng được xếp hạng có lý do; chiến lược một trang có mục tiêu bằng số, thời hạn và câu \"không làm gì\"."
          }
        ]
      },
      "estimatedMinutes": 600,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i04_citizen",
      "moduleId": "cds_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Công dân số có gì và được lợi gì?",
      "summary": "Danh tính số, chữ ký số, dịch vụ công trực tuyến và quyền của bạn khi dùng chúng.",
      "externalUrl": "https://www.youtube.com/watch?v=gLlc0dC3c78",
      "contentText": "> Câu hỏi của bài: **bạn làm lại giấy tờ và vẫn phải khai địa chỉ lần thứ năm. Theo luật mới, điều đó có còn đúng không?**\n\nHọc xong bài này, bạn kể được những năng lực của một công dân số và dùng dịch vụ công trực tuyến có hiểu biết *(CLO3, CLO5)*.\n\n## 1. Từ công dân đến công dân số\n\nCó điện thoại thông minh chưa làm nên một công dân số. Cẩm nang chuyển đổi số liệt kê chín yếu tố, có thể gom thành ba nhóm dễ nhớ:\n\n| Nhóm | Gồm | Ví dụ hằng ngày |\n| :--- | :--- | :--- |\n| **Biết làm** | Tìm thông tin, giao tiếp, mua bán trực tuyến | So sánh ba cửa hàng trước khi mua |\n| **Biết giữ** | An toàn, sức khỏe, quyền riêng tư | Tắt quyền vị trí của ứng dụng đèn pin |\n| **Biết điều** | Đạo đức, pháp luật, quyền và trách nhiệm | Không đăng ảnh người khác khi chưa hỏi |\n\n## 2. Danh tính số là gì?\n\n**Danh tính số** là thông tin giúp hệ thống biết chắc \"bạn là bạn\" trên mạng. Ở Việt Nam, tài khoản định danh điện tử được dùng qua ứng dụng VNeID. **Chữ ký số** là cách xác nhận bạn đồng ý với một văn bản điện tử, và cho biết văn bản có bị sửa sau khi ký hay không.\n\n> [!TIP] Góc nhìn Việt Nam: Đã đi được bao xa?\n> Đến tháng 10/2026 có hơn 86,4 triệu tài khoản định danh điện tử được cấp, và 49,7% hồ sơ dịch vụ công được nộp trực tuyến. Đến ngày 30/9/2026, trong 3.745 thủ tục có thể làm trực tuyến, 2.361 thủ tục làm được trọn vẹn trên mạng, khoảng 63%.\n> Nói cách khác, cứ mười thủ tục trực tuyến thì gần bốn thủ tục bạn vẫn phải đến nơi ở một bước nào đó.\n> Nguồn: [VTV, 19/10/2026](https://vtv.vn/phat-trien-cong-dan-so-hon-864-trieu-tai-khoan-dinh-danh-dien-tu-duoc-cap-100261019105554318.htm); [TTXVN, 10/12/2026](https://vietnammedia.vnanet.vn/news/giup-nguoi-dan-huong-loi-toi-da-tu-dich-vu-cong-truc-tuyen-toan-trinh-212230.htm)\n\n\n## 3. Lợi ích, và quyền đi kèm\n\n- **Tiết kiệm thời gian:** nộp hồ sơ lúc 9 giờ tối, không cần xin nghỉ làm.\n- **Tiếp cận xa hơn:** học sinh ở vùng xa nghe được bài giảng của trường ở thành phố.\n- **Chỉ khai một lần:** Luật Chuyển đổi số đặt nguyên tắc người dân và doanh nghiệp chỉ cung cấp thông tin một lần; cơ quan nhà nước phải dùng lại dữ liệu đã có.\n- **Không ai bị bỏ lại:** luật cũng yêu cầu chú ý người cao tuổi, người khuyết tật và nhóm yếu thế khi thiết kế dịch vụ số.\n\n> [!EXAMPLE] Ví dụ 1: Trả lời câu hỏi đầu bài\n> **Tình huống:** bạn đổi giấy phép lái xe, biểu mẫu hỏi lại địa chỉ đã có trong cơ sở dữ liệu dân cư.\n> **Theo nguyên tắc:** hệ thống nên tự điền, bạn chỉ kiểm tra và xác nhận.\n> **Thực tế:** nhiều nơi chưa nối xong dữ liệu. Bạn có quyền hỏi vì sao phải khai lại và gửi góp ý qua kênh phản ánh của cổng dịch vụ công.\n\n> Nguồn: [Luật Chuyển đổi số 148/2025/QH15, Điều 6 và Điều 8](https://expertis.vn/van-ban/luat-chuyen-doi-so-2025-so-148-2025-qh15/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i04_work",
      "moduleId": "cds_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Chuyển đổi số có lấy mất việc của bạn không?",
      "summary": "Việc bị thay, việc mới sinh ra, cách tự đánh giá công việc của mình và kế hoạch học trong 30 ngày.",
      "externalUrl": "https://www.youtube.com/watch?v=Dn307ayF_IM",
      "contentText": "> Câu hỏi của bài: **trong một ngày làm việc của bạn (hoặc của bố mẹ bạn), máy làm thay được mấy phần?**\n\nHọc xong bài này, bạn đọc số liệu việc làm có phê phán và tự lập kế hoạch học kỹ năng số *(CLO2, CLO5)*.\n\n## 1. Mất việc hay đổi việc?\n\nDiễn đàn Kinh tế Thế giới (báo cáo tháng 1/2025, khảo sát hơn 1.000 công ty ở 55 nền kinh tế) dự báo đến năm 2030: 170 triệu việc làm mới xuất hiện, 92 triệu việc mất đi.\n\n$$170 - 92 = 78\\ \\text{triệu}$$\n\n\nTăng ròng 78 triệu nghe thật dễ chịu, nhưng hãy đọc kỹ. **Người mất việc và người nhận việc mới thường không phải cùng một người.** Người đứng quầy thu vé không tự nhiên thành người phân tích dữ liệu. Cũng nhớ rằng đây là dự báo dựa trên ý kiến của công ty lớn, chưa phải điều đã xảy ra.\n\n## 2. Chia công việc thành từng việc nhỏ\n\nCông nghệ hiếm khi thay cả một nghề. Nó thay **từng việc nhỏ**. Vì vậy câu hỏi đúng là: trong nghề của tôi, việc nào dễ bị thay?\n\n| Dễ giao cho máy | Khó giao cho máy |\n| :--- | :--- |\n| Lặp lại, có quy tắc rõ | Mỗi lần một khác |\n| Đầu vào là chữ và số đã gõ sẵn | Phải nhìn, nghe, chạm, đi lại |\n| Sai thì sửa dễ | Sai thì hại người, phải có người chịu trách nhiệm |\n\n> [!EXAMPLE] Ví dụ 2: Một ngày của chị Lan, người bán ở Tiệm bánh Mộc\n> **8 giờ làm việc:** chép đơn 1,5 giờ, đối chiếu tiền cọc 1 giờ, trả lời \"mấy giờ mở cửa\" 0,5 giờ, tư vấn bánh 3 giờ, xử lý khách phàn nàn 1 giờ, trưng bày 1 giờ.\n> **Máy làm được:** ba việc đầu, tổng 3 giờ, tức 37,5% ngày làm việc.\n> **Hai con đường:** chủ tiệm cắt bớt giờ làm của chị, hoặc chuyển 3 giờ đó sang chăm khách cũ. Công nghệ giống nhau, kết quả khác nhau vì **quyết định của con người**.\n\n\n## 3. Cuộc sống và việc học đổi ra sao?\n\nBạn mua vé, khám bệnh từ xa, học ngoại ngữ, bán đồ cũ, tất cả trên một màn hình. Thuận tiện đi kèm cái giá: mất tập trung, khó tắt thông báo, và dễ tin điều mình muốn tin. Người học tốt đặt giờ dùng và giờ nghỉ, chứ không để ứng dụng quyết định.\n\n> [!TIP] Kế hoạch 30 ngày\n> **Tuần 1:** ghi lại những việc bạn làm lặp lại. **Tuần 2:** chọn một việc và tự động hóa nó bằng bảng tính hoặc biểu mẫu. **Tuần 3:** nhờ một người khác dùng thử. **Tuần 4:** viết lại nửa trang: đã tiết kiệm bao nhiêu phút, sai ở đâu.\n> Nửa trang đó đáng giá hơn một chứng chỉ khi bạn đi phỏng vấn, vì nó là bằng chứng bạn đã làm.\n\n> Nguồn: [Diễn đàn Kinh tế Thế giới, 1/2025](https://weforum.org/press/2025/01/future-of-jobs-report-2025-78-million-new-job-opportunities-by-2030-but-urgent-upskilling-needed-to-prepare-workforces/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i04_safety",
      "moduleId": "cds_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Giữ an toàn trên mạng và xử lý khi bị lừa",
      "summary": "Tình hình lừa đảo, dấu hiệu thiết bị bị xâm nhập, sáu thói quen và việc cần làm trong giờ đầu tiên.",
      "externalUrl": "https://www.youtube.com/watch?v=nImeTt6Sn_Q",
      "contentText": "> Câu hỏi của bài: **một người gọi video, mặt và giọng đúng là anh trai bạn, nhờ chuyển gấp 20 triệu đồng. Bạn làm gì trong 60 giây tới?**\n\nHọc xong bài này, bạn nhận ra dấu hiệu lừa đảo, bảo vệ tài khoản và xử lý đúng khi có sự cố *(CLO3, CLO5)*.\n\n## 1. Tình hình thật\n\nTheo Bộ Công an, năm 2025 ghi nhận khoảng 4.200 vụ lừa đảo trực tuyến, thiệt hại khoảng 8.000 tỷ đồng. Chín tháng đầu năm 2026 có khoảng 1.800 vụ.\n\n> [!EXAMPLE] Ví dụ 3: Đọc số liệu cho đúng\n> **Trung bình mỗi vụ:** 8.000 / 4.200 ≈ 1,9 tỷ đồng. Con số này bị vài vụ rất lớn kéo lên; phần lớn nạn nhân mất ít hơn nhiều.\n> **Có thật ít vụ như vậy?** Khảo sát của Hiệp hội An ninh mạng quốc gia (60.300 người, năm 2025) cho thấy 0,18% người dùng là nạn nhân, và chỉ 32,12% nạn nhân đi trình báo.\n> **Kết luận:** cứ ba nạn nhân thì khoảng hai người im lặng. Số vụ được ghi nhận thấp hơn số vụ thật.\n\n\n## 2. Dấu hiệu thiết bị có thể bị xâm nhập\n\n- Máy nóng, hết pin nhanh dù không dùng.\n- Máy treo, tự mở ứng dụng.\n- Dữ liệu di động hoặc cước phí tăng bất thường.\n- Có ứng dụng bạn không cài.\n\nMột dấu hiệu chưa chắc chắn, vì pin cũ cũng hết nhanh. Có hai dấu hiệu trở lên thì ngắt mạng, đừng mở ứng dụng ngân hàng, và nhờ người có chuyên môn kiểm tra.\n\n## 3. Sáu thói quen chặn phần lớn rủi ro\n\n1. **Mật khẩu dài và khác nhau** cho từng tài khoản quan trọng, lưu trong trình quản lý mật khẩu.\n2. **Xác thực hai bước** cho thư điện tử và ngân hàng.\n3. **Cập nhật** hệ điều hành và ứng dụng.\n4. **Chỉ cài** từ kho ứng dụng chính thức, không cài tệp người lạ gửi.\n5. **Không đọc mã OTP** cho bất kỳ ai, kể cả người tự xưng là công an hay ngân hàng.\n6. **Gọi lại bằng số bạn đã có** khi ai đó xin tiền.\n\nTrả lời câu hỏi đầu bài: tắt máy, gọi lại cho anh trai bằng số trong danh bạ, hoặc hỏi một chuyện chỉ hai anh em biết. Hình và giọng nói đều có thể do AI tạo ra; **sự gấp gáp** chính là dấu hiệu.\n\n> [!WARNING] Nếu đã lỡ chuyển tiền\n> **Ngay lập tức:** gọi tổng đài ngân hàng của bạn (số in trên thẻ) để yêu cầu khóa và tra soát. Đổi mật khẩu từ một thiết bị khác.\n> **Giữ bằng chứng:** chụp màn hình tin nhắn, số tài khoản, thời gian. Đừng xóa cuộc trò chuyện.\n> **Trình báo** công an nơi gần nhất hoặc gửi tin báo tội phạm qua VNeID. **Cảnh giác** với người hứa \"lấy lại tiền giúp\" và xin phí trước: đó thường là vụ lừa thứ hai.\n\n> Nguồn: [Người Quan Sát, dẫn Bộ Công an, 10/2026](https://nguoiquansat.vn/4-200-vu-lua-dao-truc-tuyen-8-000-ti-dong-boc-hoi-bo-cong-an-canh-bao-khan-322502.html); [Sở hữu trí tuệ, khảo sát của Hiệp hội An ninh mạng quốc gia](https://sohuutritue.net.vn/canh-bao-lua-dao-truc-tuyen-ngay-cang-tinh-vi-trong-nam-2026-d348700.html)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một báo viết: \"Chuyển đổi số tạo thêm 78 triệu việc làm, không ai phải lo\". Chỉ ra hai chỗ chưa ổn.\n2. Một kế toán làm 8 giờ: nhập hóa đơn 3 giờ, đối chiếu 1 giờ, giải thích báo cáo cho sếp 2 giờ, làm việc với thuế 2 giờ. Bao nhiêu phần trăm ngày làm việc dễ giao cho máy?\n3. Bạn nhận tin nhắn: \"Tài khoản VNeID của bạn bị khóa, bấm vào đây trong 30 phút\". Nêu hai dấu hiệu lừa đảo và việc nên làm.\n\n> **Đáp án:** **(1)** Đó là dự báo chứ chưa xảy ra; 78 triệu là số ròng, vẫn có 92 triệu việc mất đi và người mất việc thường không phải người nhận việc mới. **(2)** 4 / 8 = 50%. **(3)** Có hối thúc thời gian và có đường dẫn lạ. Không bấm; tự mở ứng dụng chính thức để kiểm tra.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i04_fc",
      "moduleId": "cds_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Công dân số (7 thẻ)",
      "summary": "Danh tính số, việc làm và an toàn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cds_fc04_1",
            "front": "Danh tính số",
            "back": "Thông tin giúp hệ thống biết chắc bạn là ai trên mạng"
          },
          {
            "id": "cds_fc04_2",
            "front": "Chữ ký số",
            "back": "Xác nhận bạn đồng ý và cho biết văn bản có bị sửa không"
          },
          {
            "id": "cds_fc04_3",
            "front": "Nguyên tắc khai báo một lần",
            "back": "Người dân chỉ cung cấp thông tin một lần, cơ quan nhà nước dùng lại"
          },
          {
            "id": "cds_fc04_4",
            "front": "Công nghệ thường thay thế cái gì?",
            "back": "Từng việc nhỏ, hiếm khi thay cả một nghề"
          },
          {
            "id": "cds_fc04_5",
            "front": "Dự báo việc làm đến 2030 của WEF",
            "back": "Thêm 170 triệu, mất 92 triệu, ròng 78 triệu"
          },
          {
            "id": "cds_fc04_6",
            "front": "Ba dấu hiệu máy có thể bị xâm nhập",
            "back": "Nóng và hao pin, cước tăng lạ, có ứng dụng không tự cài"
          },
          {
            "id": "cds_fc04_7",
            "front": "Việc đầu tiên khi lỡ chuyển tiền cho kẻ lừa đảo",
            "back": "Gọi ngân hàng để yêu cầu khóa và tra soát"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i04_quiz",
      "moduleId": "cds_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Công dân số (7 câu • 15 phút)",
      "summary": "Kiểm tra danh tính số, việc làm và an toàn trên mạng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "cds_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Chữ ký số dùng để làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Tăng tốc độ mạng"
              },
              {
                "id": "b",
                "text": "Xác nhận bạn đồng ý với văn bản điện tử và phát hiện văn bản bị sửa"
              },
              {
                "id": "c",
                "text": "Trang trí tên trên mạng xã hội"
              },
              {
                "id": "d",
                "text": "Lưu ảnh lên đám mây"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chữ ký số gắn với người ký và với nội dung tại lúc ký.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "cds_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nên đọc mã OTP cho ai?",
            "options": [
              {
                "id": "a",
                "text": "Không ai cả"
              },
              {
                "id": "b",
                "text": "Nhân viên ngân hàng gọi điện"
              },
              {
                "id": "c",
                "text": "Người tự xưng là công an"
              },
              {
                "id": "d",
                "text": "Người mua hàng đang chuyển tiền cho bạn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "OTP là chìa khóa cuối cùng của tài khoản. Không bên chính thức nào cần bạn đọc nó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "cds_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao số vụ lừa đảo được ghi nhận thấp hơn thực tế?",
            "options": [
              {
                "id": "a",
                "text": "Vì Internet xóa hết dấu vết"
              },
              {
                "id": "b",
                "text": "Vì ngân hàng luôn hoàn tiền"
              },
              {
                "id": "c",
                "text": "Vì phần lớn nạn nhân không trình báo"
              },
              {
                "id": "d",
                "text": "Vì lừa đảo chỉ xảy ra với người già"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Khảo sát năm 2025 cho thấy chỉ 32,12% nạn nhân trình báo.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "cds_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Dự báo \"tăng ròng 78 triệu việc làm\" có nghĩa gì?",
            "options": [
              {
                "id": "a",
                "text": "Không có việc nào mất đi"
              },
              {
                "id": "b",
                "text": "Mỗi người mất việc sẽ có việc mới"
              },
              {
                "id": "c",
                "text": "78 triệu việc đã được tạo ra năm nay"
              },
              {
                "id": "d",
                "text": "Số việc mới nhiều hơn số việc mất 78 triệu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "170 triệu việc mới trừ 92 triệu việc mất. Số ròng không cho biết ai mất và ai được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "cds_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Việc nào khó giao cho máy nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chép số điện thoại vào bảng"
              },
              {
                "id": "b",
                "text": "Trấn an một khách đang giận vì bánh cưới bị hỏng"
              },
              {
                "id": "c",
                "text": "Cộng doanh thu cuối ngày"
              },
              {
                "id": "d",
                "text": "Gửi lời nhắc lịch giao hàng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Việc này khác nhau mỗi lần, cần cảm xúc và cần người chịu trách nhiệm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "cds_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Một người có việc làm 40 giờ mỗi tuần, trong đó 12 giờ là nhập liệu lặp lại. Phần này chiếm bao nhiêu phần trăm?",
            "options": [
              {
                "id": "a",
                "text": "12%"
              },
              {
                "id": "b",
                "text": "28%"
              },
              {
                "id": "c",
                "text": "30%"
              },
              {
                "id": "d",
                "text": "70%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "12 / 40 = 30%. Đây là phần nên xem xét tự động hóa trước.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "cds_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Điện thoại của bạn nóng, hao pin và xuất hiện một ứng dụng bạn không cài. Nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Ngắt mạng, không mở ứng dụng ngân hàng, nhờ kiểm tra"
              },
              {
                "id": "b",
                "text": "Mở ứng dụng ngân hàng xem còn tiền không"
              },
              {
                "id": "c",
                "text": "Bấm vào ứng dụng lạ để xem nó là gì"
              },
              {
                "id": "d",
                "text": "Sạc pin rồi dùng tiếp như thường"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hai dấu hiệu trở lên là đủ để cẩn thận. Mở ứng dụng ngân hàng lúc này có thể làm lộ mật khẩu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i05_erp",
      "moduleId": "cds_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Mua phần mềm ERP có phải là chuyển đổi số?",
      "summary": "ERP làm được gì, vì sao doanh nghiệp nhỏ hay dừng giữa chừng và ý nghĩa của \"sáng tạo phá hủy\".",
      "externalUrl": "https://www.youtube.com/watch?v=FEcKkPVh4iY",
      "contentText": "> Câu hỏi của bài: **một công ty chi 3 tỷ đồng mua ERP. Hai năm sau, phòng kinh doanh vẫn gửi báo cáo bằng bảng tính riêng. Chuyện gì đã xảy ra?**\n\nHọc xong bài này, bạn phân biệt số hóa quy trình với chuyển đổi số và nêu được cách làm hợp với doanh nghiệp nhỏ *(CLO1, CLO3)*.\n\n## 1. ERP là gì?\n\n**ERP** (hoạch định nguồn lực doanh nghiệp) là phần mềm nối kho, mua hàng, bán hàng, kế toán và nhân sự vào **một nguồn dữ liệu chung**. Bán một chiếc bánh thì kho tự trừ và doanh thu tự tăng.\n\nERP số hóa **quy trình bên trong**. Chuyển đổi số rộng hơn: nó hỏi cả khách hàng, sản phẩm và cách kiếm tiền có nên đổi không. Một công ty có ERP tốt mà vẫn bán đúng như 10 năm trước thì mới số hóa quy trình.\n\n> [!WARNING] Vì sao phòng kinh doanh vẫn dùng bảng tính riêng?\n> Thường có ba lý do: phần mềm hỏi nhiều ô mà họ thấy vô ích; sếp vẫn hỏi báo cáo theo mẫu cũ; không ai quyết định ngày **ngừng hẳn** cách cũ. Cả ba đều là chuyện quản lý, không phải lỗi phần mềm.\n\n## 2. Doanh nghiệp nhỏ: dùng rồi lại bỏ\n\nTạp chí Công Thương (7/2026) dẫn một báo cáo năm 2022: 48,8% doanh nghiệp từng dùng giải pháp số nhưng **đã dừng**, chỉ 2,2% nói đã làm chủ, và chỉ 6,2% có mục tiêu rõ. Khảo sát được VCCI công bố tháng 8/2025 cho thấy tình hình có chuyển biến, nhưng khoảng 69% vẫn ở mức cơ bản.\n\nHai con số 48,8% và 6,2% đi cùng nhau không phải ngẫu nhiên: không có mục tiêu thì không biết đã xong chưa, và người ta bỏ khi hết hào hứng. Đây là suy luận hợp lý, nhưng báo cáo không chứng minh cái này gây ra cái kia.\n\n## 3. Nhỏ thì đi trước hay đi sau?\n\n- **Lợi thế:** ít tầng nấc, chủ quyết trong một ngày, đổi thói quen của 10 người dễ hơn 10.000 người.\n- **Bất lợi:** ít tiền, ít người biết công nghệ, sai một lần là đau.\n- **Cách làm hợp:** thuê nền tảng có sẵn, làm một quy trình, dùng công cụ miễn phí trước.\n\n> [!EXAMPLE] Ví dụ 1: Sáng tạo phá hủy ở phố bạn\n> **Sáng tạo phá hủy** là khi cái mới sinh ra đồng thời làm cái cũ mất đi. Tiệm cho thuê băng đĩa biến mất khi có xem phim trực tuyến. Tiệm rửa ảnh thu nhỏ lại khi điện thoại có máy ảnh tốt.\n> **Bài học:** nhu cầu xem phim và giữ kỷ niệm vẫn còn nguyên. Chỉ có **cách đáp ứng** là đổi. Hãy gắn doanh nghiệp với nhu cầu, đừng gắn với công cụ.\n\n> Nguồn: [Tạp chí Công Thương, 11/7/2026](https://tapchicongthuong.vn/chuyen-doi-so-trong-doanh-nghiep-nho-va-vua-giai-doan-2026-2030-531142.htm); [Quản lý nhà nước, 3/6/2026](https://www.quanlynhanuoc.vn/2026/06/03/chuyen-doi-so-tai-doanh-nghiep-nho-va-vua-o-viet-nam-thuc-trang-va-ham-y-chinh-sach/); [Cẩm nang: chuyển đổi số và doanh nghiệp](https://special.nhandan.vn/chuyendoiso-doanhnghiep/index.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i05_model",
      "moduleId": "cds_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Đổi mô hình kinh doanh: bán cho ai, bán gì, thu tiền thế nào?",
      "summary": "Bốn câu hỏi của một mô hình kinh doanh, năm kiểu thu tiền và bài toán nền tảng hai phía.",
      "externalUrl": "https://www.youtube.com/watch?v=CUdEWZv5TaU",
      "contentText": "> Câu hỏi của bài: **vì sao một ứng dụng có thể cho hàng triệu người dùng miễn phí mà vẫn có lãi?**\n\nHọc xong bài này, bạn mô tả, tính toán và so sánh các mô hình kinh doanh dựa trên công nghệ số *(CLO1, CLO2)*.\n\n## 1. Bốn câu hỏi\n\n**Mô hình kinh doanh** là câu trả lời cho bốn câu: phục vụ **ai**, đem lại **điều gì**, làm ra và giao **bằng cách nào**, thu tiền **ra sao**. Đổi một câu trả lời thường kéo theo ba câu còn lại.\n\n| Kiểu thu tiền | Khách trả cho | Khó ở chỗ |\n| :--- | :--- | :--- |\n| **Bán đứt** | Món hàng | Phải tìm khách mới mãi |\n| **Thuê bao** | Quyền dùng theo tháng | Giữ khách không hủy |\n| **Miễn phí có bản trả tiền** | Tính năng nâng cao | Chỉ một phần nhỏ chịu trả |\n| **Nền tảng** | Mỗi giao dịch giữa hai bên | Phải có đủ cả hai bên |\n| **Quảng cáo** | Sự chú ý của người dùng | Dễ xâm phạm riêng tư |\n\n> [!EXAMPLE] Ví dụ 2: Ứng dụng miễn phí có lãi không?\n> **Giả định:** 100.000 người dùng; 3% trả 50 nghìn đồng mỗi tháng; phục vụ mỗi người (kể cả người miễn phí) tốn 0,8 nghìn đồng mỗi tháng.\n> **Thu:** 3.000 × 50 = 150.000 nghìn, tức 150 triệu đồng. **Chi phục vụ:** 100.000 × 0,8 = 80.000 nghìn, tức 80 triệu. **Còn lại:** 70 triệu để trả lương và các khoản khác.\n> **Điểm hòa vốn dịch vụ:** cần 80 / 150 × 3% = 1,6% người dùng trả tiền.\n> **Vì sao làm được:** phục vụ thêm một người dùng số tốn rất ít. Tiệm bánh thì không: mỗi chiếc bánh tặng tốn nguyên một chiếc bánh.\n\n\n## 2. Bán giá rẻ có phải chuyển đổi số?\n\nNhiều công ty số bắt đầu bằng giá rẻ hoặc miễn phí. Giá rẻ chỉ bền khi **chi phí cũng thấp thật** nhờ cách làm mới, như ví dụ trên. Nếu rẻ vì bù lỗ, đó là tiền mua khách; hết tiền thì khách đi. Bài kiểm tra đơn giản: \"Nếu tăng về giá thường, khách ở lại vì điều gì?\"\n\n## 3. Có nên thành nền tảng?\n\n**Nền tảng** nối hai nhóm cần nhau: người bán và người mua, tài xế và hành khách. Giá trị tăng khi có thêm người tham gia; người ta gọi đó là **hiệu ứng mạng lưới**. Khó nhất là lúc đầu: không có người bán thì không ai vào mua, và ngược lại.\n\nĐa số doanh nghiệp nhỏ nên **dùng** nền tảng của người khác, chưa nên **xây** nền tảng riêng. Nhưng hãy giữ một kênh nói chuyện trực tiếp với khách, để không phụ thuộc hoàn toàn.\n\n> [!WARNING] Lỗi hay gặp\n> Trang bán hàng của riêng một công ty không phải nền tảng, dù có nhiều khách. Nền tảng phải để **các bên khác giao dịch với nhau** qua nó.\n\n> Nguồn: [Purdue Center for Food and Agricultural Business, tóm tắt sách của Rogers](https://agribusiness.purdue.edu/?p=6610)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i05_channel",
      "moduleId": "cds_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Kênh trực tuyến có thay cửa hàng không?",
      "summary": "Kênh bổ sung cho nhau, lợi nhuận từng kênh và cách khởi đầu bán trực tuyến.",
      "externalUrl": "https://www.youtube.com/watch?v=ylH8KFN9iZ8",
      "contentText": "> Câu hỏi của bài: **cùng một chiếc bánh 300 nghìn đồng, bán ở cửa hàng hay bán qua ứng dụng giao hàng thì tiệm lãi nhiều hơn?**\n\nHọc xong bài này, bạn tính lãi theo kênh và kết hợp kênh trực tuyến với cửa hàng *(CLO2, CLO3)*.\n\n## 1. Doanh thu bằng nhau, lãi khác nhau\n\n> [!EXAMPLE] Ví dụ 3: Lãi của một chiếc bánh 300 nghìn đồng\n> Số liệu minh họa, đơn vị nghìn đồng. Nguyên liệu và công làm bánh là 150 ở mọi kênh.\n> **Cửa hàng:** mặt bằng và người bán 60. Lãi 300 - 150 - 60 = 90.\n> **Ứng dụng giao hàng:** hoa hồng 25% là 75, hộp chống xóc 10. Lãi 300 - 150 - 75 - 10 = 65.\n> **Trang đặt bánh của tiệm:** phí thanh toán 5, quảng cáo 20, giao hàng 25, hộp 10. Lãi 300 - 150 - 60 = 90.\n> **Đọc kết quả:** ứng dụng lãi thấp nhất trên mỗi bánh, nhưng mang đến khách mới. Nên dùng nó để **tìm khách**, rồi mời họ quay lại qua trang của mình.\n\n\n**Lưu ý đạo đức:** nhiều ứng dụng cấm mời khách ra ngoài trong quá trình giao dịch. Hãy đọc điều khoản. Cách sạch là làm sản phẩm và dịch vụ tốt đến mức khách tự tìm bạn, và chỉ lưu thông tin khi khách đồng ý.\n\n## 2. Bổ sung, không phải thay thế\n\nCẩm nang chuyển đổi số nhấn mạnh: kênh trực tuyến **bổ sung** cho kênh trực tiếp. Khách xem ảnh trên mạng, đến tiệm nếm thử, rồi đặt trên điện thoại. Nếu tính công cho kênh cuối cùng thôi, bạn sẽ đóng nhầm cửa hàng.\n\nNgười ta gọi cách bán mà mọi kênh dùng chung một kho, một giá và một lịch sử khách hàng là **bán hàng hợp kênh**. Điều kiện để làm được là dữ liệu chung, chứ không phải số lượng kênh.\n\n## 3. Bắt đầu bán trực tuyến trong bốn bước\n\n1. **Chọn 5 món** dễ giao, còn ngon sau 2 giờ. Đừng đưa cả thực đơn lên.\n2. **Chụp ảnh thật**, ghi rõ kích cỡ, giá, thời gian nhận.\n3. **Mở một kênh** và trả lời trong 15 phút, tốt hơn mở năm kênh rồi bỏ trống.\n4. **Đo hằng tuần:** số người xem, số người hỏi, số người mua. Chỗ nào rơi nhiều nhất thì sửa chỗ đó.\n\n> [!TIP] Phễu của Tiệm bánh Mộc\n> 2.000 người xem, 100 người hỏi, 60 người mua. Từ xem đến hỏi là 5%, từ hỏi đến mua là 60%. Khâu yếu là trang giới thiệu, không phải người tư vấn.\n\n\n> Nguồn: [Cẩm nang: chuyển đổi số và kênh phân phối](https://special.nhandan.vn/chuyendoiso-kenhphanphoi/index.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i05_inside",
      "moduleId": "cds_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.4: Quản trị nội bộ: dữ liệu, văn hóa và trợ lý AI",
      "summary": "Dữ liệu là tài sản, có nên lập đơn vị số riêng, quản trị thay đổi và quy tắc dùng AI trong công ty.",
      "externalUrl": "https://www.youtube.com/watch?v=LUxr8QQ6TPc",
      "contentText": "> Câu hỏi của bài: **nhân viên dán danh sách khách hàng vào một công cụ AI miễn phí để viết thư chúc mừng sinh nhật. Lợi gì, hại gì?**\n\nHọc xong bài này, bạn đề xuất cách quản lý dữ liệu, con người và AI khi doanh nghiệp chuyển đổi số *(CLO3, CLO4, CLO5)*.\n\n## 1. Dữ liệu là tài sản, nhưng phải chăm\n\nDữ liệu không mòn khi dùng, và dùng càng nhiều càng có giá trị. Nhưng nó **hỏng** khi sai, cũ hoặc trùng lặp. Vì vậy mỗi loại dữ liệu quan trọng cần một **người giữ**: ai được sửa, sửa khi nào, ai được xem.\n\nTrong sổ sách kế toán, phần lớn dữ liệu tự tạo ra không được ghi như nhà xưởng hay máy móc. Nhưng khi mua bán công ty, tệp khách hàng sạch và có sự đồng ý hợp pháp có thể làm giá cao hơn hẳn.\n\n## 2. Con người và văn hóa\n\nCó nên lập một đơn vị số riêng? Cẩm nang khuyên thận trọng: chuyển đổi số là việc của cả công ty. Đơn vị riêng giống chiếc ca nô chạy nhanh bên con tàu lớn; ca nô đi xa đến đâu thì tàu vẫn ở chỗ cũ. Nhưng trong thời gian chuyển tiếp, doanh nghiệp thường phải chạy **hai việc cùng lúc**: giữ việc đang nuôi sống mình, và nuôi việc mới.\n\nNhân viên phản đối thường vì **sợ**, không phải vì lười: sợ mất việc, sợ bị theo dõi, sợ lộ ra mình không biết. Ba việc giúp ích: nói thật về việc ai bị ảnh hưởng; cho học trong giờ làm; khen người báo lỗi sớm.\n\n> [!EXAMPLE] Ví dụ 4: Kiến thức hiện và kiến thức ẩn\n> **Kiến thức hiện** viết ra được: công thức bánh, bảng giá. **Kiến thức ẩn** nằm trong tay nghề: bác Tư nhìn bột là biết cần thêm nước.\n> **Rủi ro:** bác Tư nghỉ hưu, bí quyết đi theo.\n> **Cách làm:** quay 10 video ngắn khi bác làm, cùng bác ghi chú, rồi cho trợ lý AI trả lời dựa trên kho ghi chú đó. Hỏi ý kiến bác trước, và ghi tên bác vào tài liệu.\n\n## 3. Quy tắc dùng AI trong công ty\n\n| Mức | Dữ liệu | Có đưa vào công cụ AI công cộng không? |\n| :--- | :--- | :--- |\n| Xanh | Thông tin đã công bố: giờ mở cửa, thực đơn | Được |\n| Vàng | Số liệu nội bộ đã bỏ tên người và tên công ty | Hỏi quản lý trước |\n| Đỏ | Tên, số điện thoại, ngày sinh của khách; hợp đồng; mật khẩu | Không |\n\nTrả lời câu hỏi đầu bài: lợi là nhanh. Hại là dữ liệu cá nhân của khách bị đưa sang bên thứ ba mà không có sự đồng ý, và có thể vi phạm luật bảo vệ dữ liệu cá nhân. Cách đúng: nhờ AI viết **mẫu thư chung**, rồi phần mềm nội bộ tự điền tên.\n\n> [!TIP] AI trả lời, người chịu trách nhiệm\n> Luật Trí tuệ nhân tạo, có hiệu lực từ ngày 1/3/2026, đặt nguyên tắc con người giữ quyền kiểm soát. Trong công ty, hãy ghi tên một người duyệt cho mọi nội dung AI gửi ra ngoài.\n\n> Nguồn: [Luật Trí tuệ nhân tạo 134/2025/QH15](https://thuvienphapluat.vn/van-ban/Cong-nghe-thong-tin/Luat-Tri-tue-nhan-tao-2025-so-134-2025-QH15-679013.aspx); [Cẩm nang: quản trị nội bộ](https://special.nhandan.vn/quantrinoibo/index.html)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một ứng dụng có 50.000 người dùng, 4% trả 40 nghìn đồng mỗi tháng, chi phí phục vụ 1 nghìn đồng mỗi người. Tính phần còn lại mỗi tháng.\n2. Trang web của một hãng giày chỉ bán giày của hãng. Đó có phải nền tảng không? Vì sao?\n3. Xếp ba dữ liệu vào mức xanh, vàng, đỏ: địa chỉ cửa hàng; doanh thu tháng 11 không ghi tên công ty; số điện thoại của 20 khách.\n\n> **Đáp án:** **(1)** Thu 2.000 × 40 = 80 triệu đồng, chi 50 triệu, còn 30 triệu. **(2)** Không, vì chỉ có một người bán; không có các bên khác giao dịch với nhau. **(3)** Xanh, vàng, đỏ.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i05_fc",
      "moduleId": "cds_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Doanh nghiệp chuyển đổi số (8 thẻ)",
      "summary": "ERP, mô hình kinh doanh, kênh bán và quản trị nội bộ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cds_fc05_1",
            "front": "ERP",
            "back": "Phần mềm nối kho, bán hàng, kế toán, nhân sự vào một nguồn dữ liệu chung"
          },
          {
            "id": "cds_fc05_2",
            "front": "Sáng tạo phá hủy",
            "back": "Cái mới sinh ra đồng thời làm cái cũ mất đi"
          },
          {
            "id": "cds_fc05_3",
            "front": "Bốn câu hỏi của mô hình kinh doanh",
            "back": "Phục vụ ai, đem lại gì, làm bằng cách nào, thu tiền ra sao"
          },
          {
            "id": "cds_fc05_4",
            "front": "Hiệu ứng mạng lưới",
            "back": "Càng nhiều người tham gia, dịch vụ càng có giá trị"
          },
          {
            "id": "cds_fc05_5",
            "front": "Bán hàng hợp kênh",
            "back": "Mọi kênh dùng chung kho, giá và lịch sử khách hàng"
          },
          {
            "id": "cds_fc05_6",
            "front": "Kiến thức ẩn",
            "back": "Hiểu biết nằm trong tay nghề, khó viết ra giấy"
          },
          {
            "id": "cds_fc05_7",
            "front": "Dữ liệu mức đỏ khi dùng AI",
            "back": "Thông tin cá nhân của khách, hợp đồng, mật khẩu"
          },
          {
            "id": "cds_fc05_8",
            "front": "Vì sao nhân viên phản đối thay đổi?",
            "back": "Thường vì sợ mất việc, sợ bị theo dõi, sợ lộ ra mình không biết"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i05_quiz",
      "moduleId": "cds_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Doanh nghiệp chuyển đổi số (8 câu • 18 phút)",
      "summary": "Kiểm tra ERP, mô hình kinh doanh, kênh bán, dữ liệu và AI trong công ty.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "cds_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "ERP chủ yếu giúp doanh nghiệp làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Tự động tìm khách hàng mới"
              },
              {
                "id": "b",
                "text": "Thiết kế logo"
              },
              {
                "id": "c",
                "text": "Thay toàn bộ nhân viên"
              },
              {
                "id": "d",
                "text": "Nối các bộ phận vào một nguồn dữ liệu chung"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "ERP số hóa quy trình bên trong. Đổi khách hàng và mô hình là việc của chiến lược.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "cds_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Nền tảng khác một trang bán hàng thông thường ở điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "Nó có nhiều màu hơn"
              },
              {
                "id": "b",
                "text": "Nó để các bên khác giao dịch với nhau"
              },
              {
                "id": "c",
                "text": "Nó luôn miễn phí"
              },
              {
                "id": "d",
                "text": "Nó không cần khách hàng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trang chỉ bán hàng của mình thì vẫn là một cửa hàng, dù có rất nhiều khách.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "cds_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Ứng dụng giao hàng lãi thấp hơn trên mỗi bánh. Vì sao tiệm vẫn có thể nên dùng?",
            "options": [
              {
                "id": "a",
                "text": "Vì lãi thấp luôn tốt hơn"
              },
              {
                "id": "b",
                "text": "Vì ứng dụng làm bánh ngon hơn"
              },
              {
                "id": "c",
                "text": "Vì nó mang đến khách mới mà cửa hàng không tự tìm được"
              },
              {
                "id": "d",
                "text": "Vì luật bắt buộc bán qua ứng dụng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mỗi kênh có một vai trò. So lãi từng bánh chưa đủ, phải nhìn cả khách mới và khách quay lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "cds_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên không chịu dùng phần mềm mới. Bước đầu tiên hợp lý nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hỏi họ vướng ở đâu và lo điều gì"
              },
              {
                "id": "b",
                "text": "Phạt tiền ngay"
              },
              {
                "id": "c",
                "text": "Mua phần mềm đắt hơn"
              },
              {
                "id": "d",
                "text": "Im lặng và chờ họ quen"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phản đối thường đến từ nỗi sợ hoặc từ một bước bất tiện có thật. Hỏi trước thì sửa đúng chỗ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "cds_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Dữ liệu nào không được dán vào công cụ AI công cộng?",
            "options": [
              {
                "id": "a",
                "text": "Thực đơn đã in trên bảng hiệu"
              },
              {
                "id": "b",
                "text": "Giờ mở cửa"
              },
              {
                "id": "c",
                "text": "Địa chỉ cửa hàng"
              },
              {
                "id": "d",
                "text": "Danh sách tên và số điện thoại khách hàng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đây là dữ liệu cá nhân. Đưa cho bên thứ ba khi chưa có sự đồng ý là rủi ro pháp lý và làm mất lòng tin.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "cds_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Ứng dụng có 20.000 người dùng, 5% trả 60 nghìn đồng mỗi tháng, chi phí phục vụ 1 nghìn đồng mỗi người. Mỗi tháng còn lại bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "60 triệu đồng"
              },
              {
                "id": "b",
                "text": "40 triệu đồng"
              },
              {
                "id": "c",
                "text": "20 triệu đồng"
              },
              {
                "id": "d",
                "text": "1.180 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "1.000 × 60 nghìn = 60 triệu; phục vụ 20 triệu; còn 40 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "cds_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Giá bán 200 nghìn đồng, giá vốn 110 nghìn, hoa hồng ứng dụng 20%, bao bì 10 nghìn. Lãi mỗi sản phẩm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "40 nghìn đồng"
              },
              {
                "id": "b",
                "text": "80 nghìn đồng"
              },
              {
                "id": "c",
                "text": "50 nghìn đồng"
              },
              {
                "id": "d",
                "text": "90 nghìn đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hoa hồng 200 × 20% = 40. Lãi 200 - 110 - 40 - 10 = 40 nghìn đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "cds_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Một trang có 5.000 lượt xem, 50 người hỏi, 35 người mua. Nên cải thiện khâu nào trước?",
            "options": [
              {
                "id": "a",
                "text": "Người tư vấn, vì chỉ 70% người hỏi mua hàng"
              },
              {
                "id": "b",
                "text": "Hộp bánh, vì hộp chưa đẹp"
              },
              {
                "id": "c",
                "text": "Trang giới thiệu, vì chỉ 1% người xem hỏi mua"
              },
              {
                "id": "d",
                "text": "Không cần cải thiện gì"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "50 / 5.000 = 1%, còn 35 / 50 = 70%. Chỗ rơi nhiều nhất là từ xem sang hỏi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i05_present",
      "moduleId": "cds_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Một giải pháp số, một quyết định",
      "summary": "Tuần 4 đến 6: trình bày 10 phút, so sánh hai phương án bằng TCO, hoàn vốn và rủi ro (20% theo đề cương).",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để góp ý câu chữ trên slide và gợi ý câu hỏi phản biện. Lựa chọn, tính toán và lời trình bày phải do nhóm tự làm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nCùng nhóm với Bài tập 1, tuần 4 đến tuần 6. Đề tài **Một giải pháp số, một quyết định**: thuyết phục \"ban giám đốc\" (lớp học) nên hoặc **không nên** đầu tư vào một giải pháp *(CLO1, CLO2, CLO3, CLO4)*. Đề xuất \"không làm\" cũng được điểm cao nếu lập luận tốt.\n\n1. **Nêu vấn đề** bằng một con số từ Bài tập 1, và ai đang chịu thiệt.\n2. **So sánh hai phương án**, trong đó một phương án là dùng nền tảng có sẵn. Tính TCO ba năm cho cả hai.\n3. **Tính thời gian hoàn vốn và ROI**, rồi tính lại khi lợi ích chỉ bằng một nửa.\n4. **Bảng rủi ro** có ít nhất bốn dòng, trong đó một dòng về dữ liệu cá nhân và một dòng về con người.\n5. **Đề nghị:** làm, không làm hoặc thử nhỏ trước, kèm ngưỡng quyết định.\n\n**Buổi trình bày:** 10 phút nói và 5 phút trả lời câu hỏi, tối đa 8 slide. Mọi thành viên đều nói. Mỗi slide có một ý chính viết thành câu. Mỗi con số có nguồn hoặc ghi rõ \"nhóm giả định\".\n\n**Sản phẩm:** tệp slide, bảng tính TCO và ROI, và một trang trả lời ba câu hỏi khó nhất nhóm dự đoán sẽ bị hỏi.\n\n> [!TIP] Mở đầu bằng kết luận\n> Slide đầu tiên nên là: \"Chúng tôi đề nghị ... vì ...\". Người nghe biết mình cần quyết định điều gì thì sẽ theo dõi phần tính toán tốt hơn.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức slide",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Tối đa 8 slide, mỗi slide một ý chính, chữ đủ lớn, con số có nguồn hoặc ghi rõ giả định."
          },
          {
            "criterion": "Nội dung (CLO1, CLO2, CLO3)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Vấn đề có số liệu, hai phương án so công bằng, TCO và hoàn vốn đúng, có trường hợp xấu và ngưỡng quyết định."
          },
          {
            "criterion": "Công cụ hỗ trợ (CLO3)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Bảng tính kiểm tra lại được, sơ đồ hoặc bản thử do nhóm tự làm, trình chiếu suôn sẻ."
          },
          {
            "criterion": "Tương tác và trả lời (CLO4)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Nói với người nghe, không đọc slide, trả lời đúng câu hỏi và thừa nhận điều chưa biết."
          },
          {
            "criterion": "Phối hợp nhóm (CLO4)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Mọi thành viên đều nói, chuyển phần mượt, đúng giờ."
          }
        ]
      },
      "estimatedMinutes": 900,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i06_egov",
      "moduleId": "cds_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Chính phủ điện tử khác chính phủ số thế nào?",
      "summary": "Đưa cách cũ lên mạng hay thiết kế lại từ đầu, chính quyền số ở địa phương và đô thị thông minh.",
      "externalUrl": "https://www.youtube.com/watch?v=QADPYa714VY",
      "contentText": "> Câu hỏi của bài: **khi em bé vừa chào đời, bố mẹ phải đi mấy nơi để làm giấy tờ? Có thể không phải đi nơi nào không?**\n\nHọc xong bài này, bạn phân biệt chính phủ điện tử, chính phủ số, chính quyền số và đô thị thông minh *(CLO1, CLO2)*.\n\n## 1. Cùng một việc, hai cách nghĩ\n\n**Chính phủ điện tử** đưa quy trình đang có lên mạng: vẫn từng ấy tờ khai, nhưng nộp bằng máy tính. **Chính phủ số** thiết kế lại dịch vụ dựa trên dữ liệu: cơ quan nhà nước đã biết thì không hỏi lại, và có khi chủ động làm trước khi dân xin.\n\n| | Chính phủ điện tử | Chính phủ số |\n| :--- | :--- | :--- |\n| **Điểm xuất phát** | Quy trình của cơ quan | Sự kiện trong đời người dân: sinh con, mở quán |\n| **Dữ liệu** | Mỗi nơi giữ riêng | Dùng chung, khai một lần |\n| **Ai chủ động?** | Người dân đi xin | Nhà nước có thể nhắc hoặc làm sẵn |\n| **Đo bằng** | Số thủ tục đã lên mạng | Thời gian và công sức người dân bớt được |\n\n> [!EXAMPLE] Ví dụ 1: Sinh con\n> **Kiểu giấy:** khai sinh, đăng ký thường trú, bảo hiểm y tế. Ba nơi, ba bộ hồ sơ.\n> **Kiểu điện tử:** ba trang web, ba tài khoản, vẫn ba bộ hồ sơ.\n> **Kiểu số:** bệnh viện gửi giấy chứng sinh điện tử, bố mẹ xác nhận tên con một lần, hệ thống tự chuyển cho cả ba bên. Việt Nam đã gộp các thủ tục này thành một bộ hồ sơ liên thông, đúng hướng từ \"thủ tục\" sang \"sự kiện\".\n\n## 2. Có phải xong cái này mới làm cái kia?\n\nKhông. Cẩm nang chuyển đổi số nói hai việc làm **song song**: tiếp tục đưa thủ tục còn thiếu lên mạng, đồng thời thiết kế lại những dịch vụ quan trọng nhất. Chờ số hóa hết mọi thứ rồi mới nghĩ lại thì sẽ mất hai lần tiền.\n\n## 3. Chính quyền số và đô thị thông minh\n\n- **Chính quyền số:** chính phủ số ở cấp địa phương, gần dân nhất.\n- **Đô thị thông minh:** rộng hơn, gồm cả chính quyền số, kinh tế số và xã hội số trong một đô thị, ví dụ giao thông, rác, điện nước.\n\nCảm biến và màn hình lớn chưa làm nên đô thị thông minh. Câu hỏi đúng là: dữ liệu từ cảm biến đã làm ai quyết định khác đi, và người dân bớt được gì?\n\n> [!WARNING] Cẩn thận với xếp hạng\n> Theo Khảo sát Chính phủ điện tử của Liên Hợp Quốc năm 2026, Hàn Quốc đứng đầu, điểm trung bình toàn cầu là 0,6675 (năm 2024 là 0,6382), và khoảng 1,95 tỷ người sống ở các nước dưới mức trung bình. Xếp hạng so sánh các nước với nhau: một nước có thể **tiến bộ mà vẫn tụt hạng** vì nước khác đi nhanh hơn. Hãy đọc cả điểm số, không chỉ thứ hạng.\n\n\n> Nguồn: [Digital Watch và CADE, về khảo sát của LHQ 2026](https://cadeproject.org/updates/the-2026-un-e-government-survey-is-out/); [Cẩm nang: chuyển đổi số trong cơ quan nhà nước](https://special.nhandan.vn/chuyendoiso-nhanuoc/index.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i06_share",
      "moduleId": "cds_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Vì sao các cơ quan phải chia sẻ dữ liệu?",
      "summary": "Kiến trúc như bản vẽ nhà, kết nối điểm nối điểm hay qua trục chung, và đo chất lượng dịch vụ công trực tuyến.",
      "externalUrl": "https://www.youtube.com/watch?v=9lQUk4DGyqs",
      "contentText": "> Câu hỏi của bài: **10 cơ quan cần trao đổi dữ liệu với nhau. Nếu nối từng cặp, cần bao nhiêu đường nối?**\n\nHọc xong bài này, bạn giải thích lợi ích của trục chia sẻ dữ liệu và đánh giá một dịch vụ công trực tuyến *(CLO1, CLO2)*.\n\n## 1. Kiến trúc là gì mà phải có?\n\nXây nhà mà mỗi thợ một ý thì cửa không khớp tường. **Kiến trúc chính phủ số** là bản vẽ chung: hệ thống nào có, dữ liệu nào dùng chung, nối với nhau theo chuẩn nào. Không có nó, mỗi nơi mua một phần mềm và không nơi nào nói chuyện được với nơi nào.\n\n## 2. Nối từng cặp hay nối qua trục?\n\n$$\\text{Số cặp} = \\frac{n(n-1)}{2}$$\n\n> [!EXAMPLE] Ví dụ 2: Trả lời câu hỏi đầu bài\n> **Nối từng cặp:** 10 × 9 / 2 = 45 đường nối. Mỗi đường một hợp đồng, một định dạng, một nguy cơ hỏng.\n> **Qua trục chung:** mỗi cơ quan nối một lần, cần 10 đường.\n> **Thêm cơ quan thứ 11:** cách một thêm 10 đường; cách hai thêm 1.\n> **Cái giá:** trục chung hỏng thì tất cả cùng ngừng, nên phải có dự phòng và bảo vệ rất kỹ.\n\n\nỞ Việt Nam, trục này gọi là **nền tảng tích hợp, chia sẻ dữ liệu**, có ở cấp quốc gia và cấp bộ, tỉnh. Cơ sở dữ liệu quốc gia về dân cư là nguồn gốc cho họ tên, ngày sinh, địa chỉ, để các nơi khác không phải giữ bản sao riêng.\n\n## 3. Dịch vụ công trực tuyến: đủ chưa?\n\n- **Trực tuyến một phần:** nộp hồ sơ trên mạng nhưng có bước phải đến trực tiếp.\n- **Trực tuyến toàn trình:** làm hết trên mạng, kết quả gửi về tận nơi.\n\nĐếm số thủ tục đã lên mạng thì dễ, nhưng dễ làm đẹp con số. Hãy hỏi thêm ba câu: bao nhiêu người **tự làm được** không cần cán bộ gõ hộ; mất **bao nhiêu phút**; bao nhiêu hồ sơ **bị trả lại**.\n\n> [!EXAMPLE] Ví dụ 3: Hai xã, một con số đẹp\n> **Xã A:** 95% hồ sơ trực tuyến, nhưng 80% trong đó do cán bộ gõ hộ. Người dân tự làm: 95% × 20% = 19%.\n> **Xã B:** 60% trực tuyến, 10% nhờ gõ hộ. Người dân tự làm: 60% × 90% = 54%.\n> **Kết luận:** nếu mục tiêu là dân bớt phụ thuộc, xã B đi xa hơn, dù bảng xếp hạng có thể nói ngược lại. (Số liệu minh họa.)\n\n\n> [!TIP] Chia sẻ không có nghĩa là ai cũng xem được\n> Cách tốt là hệ thống chỉ trả lời **đúng câu hỏi**. Ví dụ cơ quan cấp phép hỏi \"người này đủ 18 tuổi chưa?\", hệ thống trả \"rồi\", không cần gửi cả ngày sinh và địa chỉ. Và mọi lượt tra cứu phải được ghi lại.\n\n> Nguồn: [Luật Chuyển đổi số 148/2025/QH15, Điều 3](https://expertis.vn/van-ban/luat-chuyen-doi-so-2025-so-148-2025-qh15/)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i06_sectors",
      "moduleId": "cds_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Mỗi ngành chuyển đổi số khác nhau ra sao?",
      "summary": "Bảng tám ngành, tính lại con số của một ngân hàng và cách học từ ngành khác.",
      "externalUrl": "https://www.youtube.com/watch?v=ou6im1G3k60",
      "contentText": "> Câu hỏi của bài: **bệnh viện có thể học gì từ sân bay, và nông dân học gì từ ngân hàng?**\n\nHọc xong bài này, bạn so sánh việc chuyển đổi số giữa các ngành và kiểm tra số liệu do doanh nghiệp công bố *(CLO1, CLO2, CLO3)*.\n\n## 1. Tám ngành, tám câu hỏi\n\n| Ngành | Điểm đau | Việc đáng làm | Phải cẩn thận với |\n| :--- | :--- | :--- | :--- |\n| Y tế | Chờ lâu, xét nghiệm lại | Bệnh án điện tử dùng chung, đặt lịch, khám từ xa | Dữ liệu sức khỏe rất nhạy cảm |\n| Giáo dục | Một bài giảng cho mọi trình độ | Học liệu mở, lộ trình riêng cho từng em | Khoảng cách thiết bị, phụ thuộc AI |\n| Tài chính, ngân hàng | Giấy tờ, đối chiếu thủ công | Mở tài khoản từ xa, robot phần mềm | Lừa đảo, giả mạo |\n| Nông nghiệp | Được mùa mất giá, khó chứng minh nguồn gốc | Nhật ký canh tác số, truy xuất nguồn gốc | Ghi cho có, dữ liệu sai |\n| Giao thông, logistics | Xe chạy rỗng chiều về | Nền tảng ghép hàng, tối ưu tuyến | Ép giờ tài xế |\n| Năng lượng | Đọc công tơ bằng tay, thất thoát | Công tơ điện tử, dự báo phụ tải | Tấn công mạng vào hạ tầng |\n| Tài nguyên, môi trường | Hồ sơ đất phân tán | Bản đồ số, quan trắc tự động | Dữ liệu cũ khác thực địa |\n| Sản xuất | Máy hỏng bất ngờ | Cảm biến, bảo trì theo dự báo | Công nhân chưa được đào tạo lại |\n\nĐọc theo cột \"điểm đau\" bạn sẽ thấy nhiều ngành đau **giống nhau**: chờ lâu, ghi tay, dữ liệu nằm rời rạc. Vì vậy lời giải có thể mượn của nhau. Sân bay cho khách làm thủ tục trước ở nhà; bệnh viện cũng có thể cho bệnh nhân khai triệu chứng trước khi đến.\n\n## 2. Kiểm tra lại con số đẹp\n\n> [!EXAMPLE] Ví dụ 4: Ngân hàng nhanh hơn 30 lần?\n> **Bài báo (9/2025):** ở HDBank, một việc giảm từ 3 phút còn 5 giây nhờ robot phần mềm, và bài gọi đó là \"30 lần\".\n> **Tính lại:** 3 phút = 180 giây; 180 / 5 = 36 lần. Con số trong bài thấp hơn phép tính, có thể do làm tròn.\n> **Hỏi tiếp:** đó là thời gian của **một bước** hay **cả hồ sơ**? Khách có nhận tiền nhanh hơn 36 lần không? Bài viết giới thiệu một sản phẩm phần mềm cụ thể, nên cần thêm nguồn độc lập.\n\n\nCùng bài báo cho biết VietinBank tiết kiệm 65% thời gian với khoảng 3.000 hồ sơ mỗi tháng, và Techcombank tiết kiệm 586.000 giờ mỗi năm. Hãy tự kiểm tra xem con số cuối cùng lớn cỡ nào: nếu một người làm khoảng 2.000 giờ mỗi năm, đó là công sức của gần 300 người.\n\n\n> [!TIP] Góc nhìn Việt Nam: Mã QR trên quả sầu riêng\n> Truy xuất nguồn gốc là ví dụ rõ nhất về \"công nghệ có, dữ liệu thiếu\". Bài 1.1 cho thấy số sản phẩm đăng ký nhiều nhưng số có đủ dữ liệu ít hơn hẳn. Mã QR chỉ đáng tin bằng người ghi nhật ký ở vườn.\n\n> Nguồn: [Thời báo Ngân hàng, 23/9/2025](https://thoibaonganhang.vn/bai-hoc-trien-khai-tu-dong-hoa-quy-trinh-tu-6-ngan-hang-viet-tieu-bieu-170632.html); [Cẩm nang: chuyển đổi số và xã hội](https://special.nhandan.vn/chuyendoiso-xahoi/index.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i06_law",
      "moduleId": "cds_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Kỹ năng, rủi ro, pháp luật và đạo đức số",
      "summary": "Ba lớp kỹ năng số, bảng rủi ro, bốn đạo luật cần biết và năm câu hỏi đạo đức.",
      "externalUrl": "https://www.youtube.com/watch?v=4vG1DskxBMI",
      "contentText": "> Câu hỏi của bài: **một phường dùng AI để chấm điểm hồ sơ xin trợ cấp. Hồ sơ của bà Sáu bị từ chối và không ai giải thích được vì sao. Sai ở đâu?**\n\nHọc xong bài này, bạn lập bảng rủi ro cho một dự án số và đối chiếu với pháp luật, đạo đức *(CLO4, CLO5)*.\n\n## 1. Kỹ năng số không chỉ là biết dùng máy\n\n- **Lớp nền:** dùng thiết bị, tìm và kiểm tra thông tin, giữ an toàn.\n- **Lớp nghề:** dùng công cụ số cho việc của mình, đọc hiểu số liệu, làm việc nhóm từ xa.\n- **Lớp dẫn dắt:** nhận ra việc nào nên đổi, thuyết phục người khác, chịu trách nhiệm.\n\nPhổ cập kỹ năng số không thể chỉ bằng một buổi tập huấn. Người lớn học nhanh nhất khi giải quyết **việc của chính họ**: dạy bà con bán hàng thì dạy ngay trên mặt hàng của họ.\n\n## 2. Bảng rủi ro\n\nMỗi rủi ro chấm hai điểm từ 1 đến 5: **khả năng xảy ra** và **mức hại**. Nhân hai điểm; từ 12 trở lên phải có cách phòng trước khi chạy.\n\n| Rủi ro | Khả năng | Mức hại | Điểm | Cách phòng |\n| :--- | :---: | :---: | :---: | :--- |\n| Lộ dữ liệu cá nhân | 3 | 5 | 15 | Thu ít, mã hóa, giới hạn người xem |\n| Phụ thuộc một nhà cung cấp | 4 | 3 | 12 | Quyền xuất dữ liệu ghi trong hợp đồng |\n| Người già không dùng được | 4 | 4 | 16 | Giữ quầy trực tiếp, có người giúp |\n| Mất mạng vài giờ | 3 | 2 | 6 | Quy trình giấy dự phòng |\n\n\n## 3. Bốn đạo luật cần biết\n\n| Luật | Ý chính cho người làm dự án |\n| :--- | :--- |\n| Luật Chuyển đổi số 148/2025/QH15 (hiệu lực 1/7/2026) | Khai báo một lần; thiết kế để ai cũng dùng được; có danh mục hành vi bị cấm |\n| Luật Trí tuệ nhân tạo 134/2025/QH15 (hiệu lực 1/3/2026) | Ba mức rủi ro; minh bạch; con người giữ quyền kiểm soát |\n| Luật Bảo vệ dữ liệu cá nhân 91/2025/QH15 (hiệu lực 1/1/2026) | Phải có sự đồng ý hoặc căn cứ khác theo luật; chỉ dùng đúng mục đích |\n| Luật Dữ liệu 60/2024/QH15 (hiệu lực 1/7/2025) | Quản lý, chia sẻ dữ liệu; trung tâm dữ liệu quốc gia |\n\nKhoảng trống luôn có: công nghệ chạy trước, luật theo sau. Khi chưa có quy định rõ, hãy dùng năm câu hỏi dưới đây, và hỏi người có chuyên môn pháp lý. Bài học này không thay lời tư vấn pháp luật.\n\n1. Người bị ảnh hưởng có biết và có hiểu không?\n2. Họ có đường khiếu nại với một con người không?\n3. Nhóm nào chịu thiệt nhiều nhất nếu hệ thống sai?\n4. Ta có đang thu nhiều dữ liệu hơn mức cần không?\n5. Nếu chuyện này lên báo, ta có giải thích được không?\n\n> [!EXAMPLE] Ví dụ 5: Hồ sơ của bà Sáu\n> **Sai ở quy trình, không chỉ ở máy:** AI ra quyết định cuối cùng, không ai kiểm tra, không có lý do, không có đường khiếu nại.\n> **Sửa:** AI chỉ xếp thứ tự hồ sơ và gợi ý chỗ thiếu; cán bộ quyết định và ghi lý do; mọi hồ sơ bị từ chối đều có người thứ hai xem lại; bà Sáu nhận được thư giải thích bằng lời dễ hiểu.\n\n> [!WARNING] Chủ quyền và riêng tư\n> Hai rủi ro cẩm nang nhấn mạnh là mất chủ quyền số (dữ liệu quan trọng nằm trong tay bên khác) và mất riêng tư. Chúng thường đến từ những quyết định nhỏ, như chọn công cụ miễn phí mà không đọc điều khoản.\n\n> Nguồn: [Cổng thông tin tỉnh Quảng Ngãi: nội dung Luật Trí tuệ nhân tạo](https://skh.quangngai.gov.vn/danh-muc-cot-phai/pho-bien-giao-duc-phap-luat/noi-dung-cot-loi-cua-luat-tri-tue-nhan-tao-so-134-2025-qh15.html); [Cẩm nang: kỹ năng số](https://special.nhandan.vn/kynangso/index.html)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Sáu sở cần chia sẻ dữ liệu. Tính số đường nối nếu nối từng cặp và nếu qua trục chung.\n2. Một phường khoe \"100% hồ sơ trực tuyến\". Viết ba câu hỏi bạn sẽ hỏi thêm.\n3. Trường học muốn dùng camera nhận diện khuôn mặt để điểm danh. Chấm điểm rủi ro lộ dữ liệu (khả năng 3, mức hại 5) và đề xuất một cách nhẹ hơn.\n\n> **Đáp án:** **(1)** 6 × 5 / 2 = 15 đường; qua trục là 6 đường. **(2)** Ví dụ: bao nhiêu người tự làm; mất bao nhiêu phút; bao nhiêu hồ sơ bị trả lại. **(3)** 15 điểm, phải có cách phòng trước. Cách nhẹ hơn: quét thẻ học sinh, hoặc giáo viên bấm điểm danh trên điện thoại; mục đích vẫn đạt mà không thu dữ liệu sinh trắc của trẻ em.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i06_fc",
      "moduleId": "cds_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Chuyển đổi số ở khu vực công (8 thẻ)",
      "summary": "Chính phủ số, chia sẻ dữ liệu, ngành, rủi ro và luật.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cds_fc06_1",
            "front": "Chính phủ điện tử",
            "back": "Đưa quy trình đang có lên mạng"
          },
          {
            "id": "cds_fc06_2",
            "front": "Chính phủ số",
            "back": "Thiết kế lại dịch vụ dựa trên dữ liệu và nhu cầu người dân"
          },
          {
            "id": "cds_fc06_3",
            "front": "Đô thị thông minh",
            "back": "Chính quyền số, kinh tế số và xã hội số trong một đô thị"
          },
          {
            "id": "cds_fc06_4",
            "front": "Dịch vụ công trực tuyến toàn trình",
            "back": "Làm hết trên mạng, không phải đến trực tiếp"
          },
          {
            "id": "cds_fc06_5",
            "front": "Lợi ích của trục chia sẻ dữ liệu",
            "back": "Mỗi cơ quan chỉ nối một lần, thay vì nối từng cặp"
          },
          {
            "id": "cds_fc06_6",
            "front": "Điểm rủi ro",
            "back": "Khả năng xảy ra nhân với mức hại"
          },
          {
            "id": "cds_fc06_7",
            "front": "Nguyên tắc chính của Luật Trí tuệ nhân tạo",
            "back": "Con người giữ quyền kiểm soát"
          },
          {
            "id": "cds_fc06_8",
            "front": "Một nước có thể tiến bộ mà vẫn tụt hạng, vì sao?",
            "back": "Vì các nước khác tiến nhanh hơn"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i06_quiz",
      "moduleId": "cds_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Chuyển đổi số ở khu vực công (8 câu • 18 phút)",
      "summary": "Kiểm tra chính phủ số, chia sẻ dữ liệu, dịch vụ công, rủi ro và pháp luật.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "cds_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Chính phủ số khác chính phủ điện tử chủ yếu ở điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "Dùng máy tính đắt hơn"
              },
              {
                "id": "b",
                "text": "Chỉ dành cho doanh nghiệp"
              },
              {
                "id": "c",
                "text": "Không cần pháp luật"
              },
              {
                "id": "d",
                "text": "Thiết kế lại dịch vụ dựa trên dữ liệu, không chỉ đưa mẫu đơn lên mạng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chính phủ điện tử giữ nguyên quy trình cũ. Chính phủ số hỏi lại vì sao cần từng bước.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "cds_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Luật Trí tuệ nhân tạo của Việt Nam chia hệ thống AI theo mấy mức rủi ro?",
            "options": [
              {
                "id": "a",
                "text": "Hai"
              },
              {
                "id": "b",
                "text": "Ba"
              },
              {
                "id": "c",
                "text": "Năm"
              },
              {
                "id": "d",
                "text": "Mười"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Điều 9 chia ba mức; mức càng cao thì nghĩa vụ càng nhiều.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "cds_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Một xã có 95% hồ sơ trực tuyến nhưng phần lớn do cán bộ gõ hộ. Điều đó cho thấy gì?",
            "options": [
              {
                "id": "a",
                "text": "Xã đã chuyển đổi số xong"
              },
              {
                "id": "b",
                "text": "Người dân không cần dịch vụ công"
              },
              {
                "id": "c",
                "text": "Con số cao chưa chắc nghĩa là người dân tự dùng được"
              },
              {
                "id": "d",
                "text": "Dịch vụ trực tuyến là vô ích"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hãy đo thêm tỉ lệ tự làm, thời gian và số hồ sơ bị trả lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "cds_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Khi giới thiệu dịch vụ số cho người cao tuổi, cách làm nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Hướng dẫn trên chính việc họ cần, và vẫn giữ quầy trực tiếp"
              },
              {
                "id": "b",
                "text": "Đóng quầy để họ buộc phải học"
              },
              {
                "id": "c",
                "text": "Gửi một tệp hướng dẫn 80 trang"
              },
              {
                "id": "d",
                "text": "Nhờ họ đưa điện thoại và mật khẩu để làm hộ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người lớn học tốt nhất khi giải quyết việc của mình. Luật cũng yêu cầu chú ý nhóm yếu thế.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "cds_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Hệ thống AI từ chối hồ sơ trợ cấp mà không ai giải thích được. Thiếu sót lớn nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Màn hình quá nhỏ"
              },
              {
                "id": "b",
                "text": "Hồ sơ viết bằng tiếng Việt"
              },
              {
                "id": "c",
                "text": "Phần mềm chưa đủ đắt"
              },
              {
                "id": "d",
                "text": "Không có người chịu trách nhiệm xem lại và không có đường khiếu nại"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Quyết định ảnh hưởng đến con người cần có người kiểm soát, có lý do và có cách sửa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "cds_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Tám cơ quan nối dữ liệu với nhau từng cặp thì cần bao nhiêu đường nối?",
            "options": [
              {
                "id": "a",
                "text": "8"
              },
              {
                "id": "b",
                "text": "28"
              },
              {
                "id": "c",
                "text": "56"
              },
              {
                "id": "d",
                "text": "64"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "8 × 7 / 2 = 28. Qua trục chung chỉ cần 8.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "cds_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Một bước xử lý giảm từ 4 phút xuống 8 giây. Bước đó nhanh hơn bao nhiêu lần?",
            "options": [
              {
                "id": "a",
                "text": "30 lần"
              },
              {
                "id": "b",
                "text": "2 lần"
              },
              {
                "id": "c",
                "text": "32 lần"
              },
              {
                "id": "d",
                "text": "240 lần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "4 phút = 240 giây; 240 / 8 = 30. Nhớ đổi về cùng đơn vị trước khi chia.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "cds_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Một dự án có bốn rủi ro với cặp điểm (khả năng, mức hại): A (2, 5), B (4, 4), C (5, 1), D (3, 3). Nên phòng rủi ro nào trước?",
            "options": [
              {
                "id": "a",
                "text": "Rủi ro A, vì mức hại cao nhất"
              },
              {
                "id": "b",
                "text": "Rủi ro C, vì dễ xảy ra nhất"
              },
              {
                "id": "c",
                "text": "Rủi ro B, 16 điểm"
              },
              {
                "id": "d",
                "text": "Rủi ro D, vì hai điểm bằng nhau"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tích lần lượt là 10, 16, 5, 9. Phải xét cả hai yếu tố cùng lúc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i07_bpmn",
      "moduleId": "cds_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Vẽ một quy trình để ai cũng hiểu",
      "summary": "Quy trình là gì, năm ký hiệu BPMN cơ bản và cách hỏi để vẽ đúng việc thật.",
      "externalUrl": "https://www.youtube.com/watch?v=zEto0c1h0Wc",
      "contentText": "> Câu hỏi của bài: **hỏi ba người trong cùng một cửa hàng \"đơn đặt bánh đi qua những bước nào?\" và nhận ba câu trả lời khác nhau. Tin ai?**\n\nHọc xong bài này, bạn vẽ được sơ đồ một quy trình đang có bằng ký hiệu BPMN cơ bản *(CLO1, CLO4)*.\n\n## 1. Quy trình là gì?\n\n**Quy trình** là chuỗi việc biến một yêu cầu thành kết quả cho khách, thường đi qua nhiều người. Nó có điểm bắt đầu (\"khách nhắn muốn đặt bánh\") và điểm kết thúc (\"khách nhận được xác nhận\"). **Quản lý quy trình (BPM)** là vòng lặp: vẽ ra, đo, thiết kế lại, chạy thử, theo dõi, rồi làm lại.\n\nSố hóa một quy trình chưa ai hiểu rõ là cách nhanh nhất để làm sai nhanh hơn. Vì thế ta vẽ trước, mua phần mềm sau.\n\n## 2. Năm ký hiệu là đủ để bắt đầu\n\n**BPMN** là bộ ký hiệu chuẩn quốc tế để vẽ quy trình. Bộ đầy đủ rất dài; người mới chỉ cần năm ký hiệu:\n\n| Ký hiệu | Hình | Nghĩa | Ví dụ |\n| :--- | :--- | :--- | :--- |\n| Sự kiện | Hình tròn (viền mảnh: bắt đầu; viền đậm: kết thúc) | Điều gì đó xảy ra | Khách nhắn tin |\n| Công việc | Chữ nhật bo góc | Một người làm một việc | Ghi đơn vào sổ |\n| Cổng rẽ | Hình thoi | Chọn một đường (X) hoặc làm song song (+) | Đã có cọc chưa? |\n| Mũi tên | Nét liền; nét đứt khi gửi tin giữa hai tổ chức | Thứ tự | Ghi đơn rồi báo xưởng |\n| Làn | Dải ngang | Ai làm | Cửa hàng, xưởng, kế toán |\n\n## 3. Vẽ quy trình của Tiệm bánh Mộc\n\nDưới đây là quy trình nhận đơn bánh sinh nhật hiện tại, viết bằng chữ theo từng làn. Bạn hãy vẽ lại bằng hình.\n\n| Bước | Làn | Việc |\n| :---: | :--- | :--- |\n| 1 | Cửa hàng | Trả lời tin nhắn, hỏi thông tin, ghi vào sổ |\n| 2 | Cửa hàng | Chép lại đơn vào nhóm chat của xưởng |\n| 3 | Xưởng | Đọc nhóm chat, kiểm tra lịch làm bánh. **Cổng X:** còn chỗ thì đi tiếp, hết chỗ thì báo cửa hàng |\n| 4 | Kế toán | Mở tài khoản ngân hàng, đối chiếu tiền cọc |\n| 5 | Cửa hàng | Gọi cho khách để xác nhận |\n\n> [!EXAMPLE] Ví dụ 1: Ba người, ba câu trả lời\n> **Chủ tiệm nói 3 bước:** đó là quy trình **người ta nghĩ** là có.\n> **Nhân viên mới nói 5 bước:** đó là quy trình **được dạy**.\n> **Chị Lan nói 7 bước:** chị còn chụp ảnh sổ gửi riêng cho bác Tư, và ghi thêm vào giấy dán vì sợ quên. Đó là quy trình **thật**.\n> **Cách biết:** ngồi cạnh và nhìn 5 đơn từ đầu đến cuối. Những bước \"chống quên\" chính là nơi quy trình đang hỏng.\n\n> [!TIP] Ba quy tắc vẽ\n> Tên công việc bắt đầu bằng động từ: \"Đối chiếu tiền cọc\", không viết \"Tiền cọc\". Mỗi hình thoi là một câu hỏi, và mỗi đường ra ghi câu trả lời. Một trang giấy không quá 15 hình; nhiều hơn thì tách ra.\n> Phép thử cuối: đọc to sơ đồ; nếu nghe thành những câu rõ ràng thì vẽ đúng.\n\n> [!WARNING] Lỗi hay gặp\n> Vẽ quy trình **mong muốn** rồi gọi đó là quy trình hiện tại. Hãy vẽ hai bản riêng: bản \"đang là\" (as-is) và bản \"sẽ là\" (to-be).\n\n> Nguồn: [Bảng ký hiệu BPMN, Camunda](https://camunda.com/BPMN/reference/)",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i07_measure",
      "moduleId": "cds_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Đo quy trình và tìm điểm nghẽn",
      "summary": "Thời gian làm, thời gian chờ, hiệu suất dòng chảy, tỉ lệ lỗi và điểm nghẽn.",
      "externalUrl": "https://www.youtube.com/watch?v=tkuv0ZTfQB4",
      "contentText": "> Câu hỏi của bài: **khách chờ 5 giờ để được xác nhận một đơn bánh. Trong 5 giờ đó, có bao nhiêu phút thật sự có người làm việc?**\n\nHọc xong bài này, bạn tính được các chỉ số cơ bản của một quy trình và chỉ ra chỗ cần sửa trước *(CLO1, CLO2)*.\n\n## 1. Bốn con số\n\n- **Thời gian làm:** lúc có người thật sự xử lý.\n- **Thời gian chờ:** lúc đơn nằm yên.\n- **Tổng thời gian** (lead time): làm cộng chờ, tính từ mắt khách hàng.\n- **Tỉ lệ lỗi:** số đơn phải sửa trên tổng số đơn.\n\n$$\\text{Hiệu suất dòng chảy} = \\frac{\\text{Thời gian làm}}{\\text{Tổng thời gian}}\\times 100\\%$$\n\n## 2. Đo Tiệm bánh Mộc\n\nNhóm khảo sát bấm giờ 20 đơn và lấy trung bình (số liệu minh họa, đơn vị phút):\n\n| Bước | Chờ trước khi làm | Làm |\n| :--- | :---: | :---: |\n| 1. Trả lời khách và ghi sổ | 40 | 6 |\n| 2. Chép vào nhóm chat | 0 | 4 |\n| 3. Xưởng kiểm tra lịch | 60 | 5 |\n| 4. Đối chiếu tiền cọc | 120 | 3 |\n| 5. Gọi xác nhận | 57 | 5 |\n| **Tổng** | **277** | **23** |\n\n\n> [!EXAMPLE] Ví dụ 2: Trả lời câu hỏi đầu bài\n> **Tổng thời gian:** 277 + 23 = 300 phút, đúng 5 giờ.\n> **Hiệu suất dòng chảy:** 23 / 300 = 7,7%. Hơn 92% thời gian là chờ.\n> **Ý nghĩa:** dù nhân viên làm nhanh gấp đôi, khách chỉ đợi ít hơn 11,5 phút. Phải cắt thời gian chờ.\n\n\nBước 4 là chỗ chờ lâu nhất: kế toán chỉ mở tài khoản ngân hàng hai lần mỗi ngày. Việc đó mất 3 phút, nhưng gây ra 120 phút chờ.\n\n## 3. Điểm nghẽn\n\n**Điểm nghẽn** là khâu có **công suất nhỏ nhất**; cả dây chuyền không thể nhanh hơn nó. Chờ lâu và điểm nghẽn thường đi cùng nhau nhưng không phải lúc nào cũng là một.\n\n> [!EXAMPLE] Ví dụ 3: Một ngày lễ ở xưởng\n> **Công suất mỗi giờ:** nướng 30 bánh, phủ kem 24 bánh, viết chữ 12 bánh, đóng hộp 40 bánh.\n> **Điểm nghẽn:** viết chữ, 12 bánh mỗi giờ. Mua thêm lò nướng chỉ làm bánh chưa viết chữ chất đống.\n> **Cách xử lý:** thêm một người biết viết chữ, hoặc cho khách chọn miếng chữ in sẵn. Khi viết chữ lên 26, điểm nghẽn chuyển sang phủ kem (24). Sửa xong một chỗ thì đo lại.\n\n> [!TIP] Đo mà không làm người ta sợ\n> Nói rõ: ta đo **quy trình**, không đo **con người**. Cho nhân viên cùng bấm giờ và xem kết quả trước sếp. Không ghi tên ai vào bảng. Người ta sợ thì con số sẽ đẹp giả.\n\n> [!WARNING] Trung bình che mất chuyện xấu\n> Trung bình 300 phút có thể gồm nhiều đơn 100 phút và vài đơn 2 ngày. Hãy ghi thêm trường hợp chậm nhất, vì đó là người khách sẽ kể với bạn bè.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i07_redesign",
      "moduleId": "cds_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Thiết kế lại quy trình: bỏ, gộp, tự động hóa",
      "summary": "Thứ tự năm câu hỏi, chọn giữa RPA, AI, blockchain, và tính lợi ích của Tiệm bánh Mộc.",
      "externalUrl": "https://www.youtube.com/watch?v=bRXXtOhgZ2s",
      "contentText": "> Câu hỏi của bài: **nếu một bước vô ích được robot làm nhanh gấp 100 lần, tiệm được lợi gì?**\n\nHọc xong bài này, bạn đề xuất quy trình mới, chọn công nghệ phù hợp và chứng minh bằng con số *(CLO1, CLO2, CLO3)*.\n\n## 1. Hỏi đúng thứ tự\n\n1. **Bỏ** được bước này không? Khách có trả tiền cho nó không?\n2. **Gộp** được với bước khác không?\n3. **Làm song song** được không?\n4. **Đơn giản hóa** được không? Ít ô hơn, ít người duyệt hơn?\n5. **Tự động hóa** phần còn lại.\n\nTự động hóa đứng **cuối cùng**. Câu trả lời cho câu hỏi đầu bài: không được gì, và còn mất tiền nuôi robot.\n\n## 2. Chọn công nghệ nào?\n\n| Công nghệ | Hợp khi | Không hợp khi | Ở tiệm bánh |\n| :--- | :--- | :--- | :--- |\n| **Biểu mẫu, quy tắc tự động** | Dữ liệu nhập một lần, quy tắc rõ | Mỗi ca một khác | Đặt bánh, xếp lịch |\n| **RPA** (robot phần mềm) | Hệ thống cũ không nối được, thao tác lặp lại | Màn hình hay đổi, cần phán đoán | Lấy sao kê ngân hàng mỗi 10 phút |\n| **AI** | Chữ tự do, hình ảnh, dự báo; chấp nhận sai một ít | Sai là nguy hiểm, không có người kiểm tra | Gợi ý lời chúc, phân loại câu hỏi |\n| **Blockchain** | Nhiều bên không tin nhau, cần sổ chung khó sửa | Chỉ một công ty dùng | Chưa cần |\n\n> [!WARNING] Blockchain không biến dữ liệu sai thành đúng\n> Nó chỉ làm cho dữ liệu khó sửa **sau khi** đã ghi. Nếu người nhập khai trứng sạch cho trứng thường, sổ sẽ giữ mãi một lời nói dối. RPA cũng vậy: nó lặp lại sai sót rất nhanh và không biết xấu hổ.\n\n## 3. Quy trình mới của Tiệm bánh Mộc\n\n- **Bỏ:** chép sang nhóm chat, vì xưởng xem chung lịch với cửa hàng.\n- **Gộp:** khách tự điền biểu mẫu, chọn ngày còn chỗ và trả cọc trong cùng một lượt.\n- **Tự động hóa:** hệ thống khớp mã đơn với tiền cọc và gửi tin xác nhận.\n- **Giữ con người:** nhân viên đọc lại đơn có yêu cầu lạ và gọi cho khách khi cần.\n\n| Chỉ số | Trước | Sau (dự tính) |\n| :--- | :---: | :---: |\n| Thời gian làm, phút | 23 | 5 |\n| Thời gian chờ, phút | 277 | 10 |\n| Tổng thời gian, phút | 300 | 15 |\n| Hiệu suất dòng chảy | 7,7% | 33,3% |\n| Tỉ lệ đơn sai | 8% | 2% |\n\n\n> [!EXAMPLE] Ví dụ 4: Có đáng tiền không?\n> **Quy mô:** 30 đơn mỗi ngày × 26 ngày = 780 đơn mỗi tháng.\n> **Giờ làm tiết kiệm:** 18 phút × 780 / 60 = 234 giờ; với 40 nghìn đồng mỗi giờ là 9,36 triệu.\n> **Lỗi giảm:** từ 62,4 xuống 15,6 đơn mỗi tháng, bớt 46,8 đơn. Mỗi đơn sai tốn 100 nghìn nguyên liệu và 20 phút sửa: 4,68 + 0,624 = 5,304 triệu.\n> **Lợi ích:** 9,36 + 5,304 = 14,664 triệu mỗi tháng. Phí hệ thống 4 triệu, còn 10,664 triệu.\n> **Hoàn vốn:** 60 triệu ban đầu / 10,664 = 5,6 tháng. **ROI năm đầu:** (175,97 - 108) / 108 = 62,9%.\n\n\n**Câu hỏi khó phải trả lời:** 234 giờ kia đi đâu? Nếu không cắt người và cũng không bán thêm, 9,36 triệu chỉ nằm trên giấy. Khi đó lợi ích thật là 5,304 - 4 = 1,304 triệu mỗi tháng, và hoàn vốn mất gần 4 năm. Kế hoạch tốt phải ghi rõ giờ đó dùng vào việc gì, ví dụ chăm khách cũ để tăng số đơn.\n\n\n> [!TIP] Ai được, ai mất?\n> Ghi thêm một bảng nhỏ: khách được gì, nhân viên được và mất gì, ai cần học lại. Đánh giá tác động chỉ bằng tiền là đánh giá một nửa.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i07_network",
      "moduleId": "cds_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.4: Mạng lưới khách hàng, thử nghiệm và kiểm tra đột phá",
      "summary": "Năm chiến lược khách hàng của Rogers, thử nghiệm nhỏ có tiêu chí dừng, và kiểm tra mô hình đột phá.",
      "externalUrl": "https://www.youtube.com/watch?v=-9cc19ATOIk",
      "contentText": "> Câu hỏi của bài: **bạn có 5 triệu đồng và 4 tuần để biết một ý tưởng có đáng làm không. Bạn sẽ làm gì?**\n\nHọc xong bài này, bạn chọn chiến lược khách hàng, thiết kế một thử nghiệm nhỏ và kiểm tra một mô hình đột phá *(CLO2, CLO3, CLO4)*.\n\n## 1. Khách hàng là một mạng lưới\n\nTrong mạng lưới, khách không chỉ mua. Họ hỏi nhau, khoe ảnh, chê, chỉ cách dùng, đôi khi còn nghĩ ra sản phẩm mới. Rogers gợi ý năm chiến lược để kết nối với họ:\n\n| Chiến lược | Khách muốn | Tiệm bánh Mộc có thể |\n| :--- | :--- | :--- |\n| **Tiếp cận** | Nhanh, dễ, mọi lúc | Đặt bánh lúc 11 giờ đêm, xem ngay ngày còn chỗ |\n| **Thu hút** | Nội dung đáng xem | Video 30 giây \"bánh ra lò\" |\n| **Tùy chỉnh** | Hợp riêng với mình | Chọn cỡ, vị, chữ trên bánh |\n| **Kết nối** | Được nói, được nghe | Mời khách đăng ảnh, trả lời từng lời góp ý |\n| **Cộng tác** | Cùng làm ra cái mới | Khách bình chọn vị bánh Trung thu năm sau |\n\nĐừng chọn cả năm. Chọn một hoặc hai chiến lược khớp với mục tiêu và với sức của nhân viên.\n\n## 2. Thử nhỏ, học nhanh\n\n**Sản phẩm khả dụng tối thiểu (MVP)** là phiên bản nhỏ nhất đủ để khách thật dùng và cho bạn một câu trả lời. Nó không phải bản làm dở. Trước khi thử, hãy viết bốn dòng:\n\n1. **Giả thuyết:** chúng tôi tin rằng ... sẽ làm ... tăng hoặc giảm.\n2. **Cách thử:** ai, ở đâu, bao lâu.\n3. **Con số quyết định:** đo gì.\n4. **Ngưỡng:** đạt bao nhiêu thì làm tiếp, dưới bao nhiêu thì dừng.\n\n> [!EXAMPLE] Ví dụ 5: 5 triệu đồng và 4 tuần\n> **Giả thuyết:** cho đặt bánh trực tuyến sẽ giảm số khách bỏ đi vì chờ.\n> **Cách thử:** dùng biểu mẫu miễn phí ở cửa hàng 1. Chưa mua phần mềm. Hai cửa hàng còn lại giữ cách cũ để so sánh.\n> **Con số:** tỉ lệ khách hỏi rồi đặt. **Ngưỡng:** hiện là 50%; đạt 60% trở lên thì mua hệ thống, dưới 55% thì dừng, ở giữa thì sửa và thử thêm 2 tuần.\n> **Kết quả giả định:** 200 người hỏi, 126 người đặt, tức 63%. Làm tiếp. (Số liệu minh họa.)\n\n\n> [!TIP] Viết ngưỡng trước khi thấy kết quả\n> Nếu viết sau, bạn sẽ chọn ngưỡng vừa khít với điều mình muốn. Đây là lời khuyên rẻ nhất và khó làm theo nhất trong khóa học.\n\n## 3. Kiểm tra một mô hình đột phá\n\nDùng lại hai điều kiện ở Bài 2.2, lần này với đủ bảng và bằng chứng. Ví dụ: \"Bánh sinh nhật từ bếp trung tâm, giao trong 2 giờ, không có cửa hàng\".\n\n| Câu hỏi | Bằng chứng cần tìm | Nhận định tạm |\n| :--- | :--- | :--- |\n| Khách nào thấy hơn hẳn? | Hỏi 20 người từng quên đặt bánh | Người bận, cần gấp |\n| Tiệm cũ khó bắt chước ở đâu? | So chi phí mặt bằng, số cửa hàng, hợp đồng thuê | Tiệm vẫn có thể giao nhanh từ cửa hàng gần nhất |\n| Kết luận? | Đủ cả hai điều kiện chưa? | Mới một: đối thủ mạnh, chưa phải đột phá |\n\n**Tiệm bánh Mộc nên phản ứng thế nào?** Không hoảng. Nhóm khách cần gấp là có thật, nên thử dịch vụ \"bánh trong 2 giờ\" với 3 mẫu có sẵn ở cửa hàng gần nhất. Một thử nghiệm nhỏ trả lời tốt hơn một cuộc họp dài.\n\n> [!WARNING] Thử nghiệm với người thật\n> Đừng thu dữ liệu nhiều hơn mức cần. Đừng để khách của nhóm đối chứng chịu thiệt nặng. Và báo cho nhân viên biết đang có thử nghiệm, vì họ là người nhận mọi câu hỏi.\n\n> Nguồn: [Trường Kinh doanh Columbia, về sách của Rogers](https://business.columbia.edu/insights/chazen-global-insights/digital-transformation-playbook-rethink-your-business-digital-age); [Tóm tắt sách, Readingraphics](https://readingraphics.com/book-summary-the-digital-transformation-playbook/33037)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một quy trình có thời gian làm 12 phút và thời gian chờ 108 phút. Tính hiệu suất dòng chảy.\n2. Một quán có công suất mỗi giờ: nhận món 60, nấu 25, dọn món 40. Điểm nghẽn ở đâu? Thuê thêm người nhận món có giúp không?\n3. Chọn công nghệ: (a) nối phần mềm kho cũ không có cổng kết nối với bảng tính; (b) đọc thư phàn nàn viết tự do; (c) khách nhập đơn một lần.\n4. Viết giả thuyết và ngưỡng cho ý tưởng \"gửi tin nhắn nhắc khách trước ngày sinh nhật của con họ một tuần\".\n\n> **Đáp án:** **(1)** 12 / 120 = 10%. **(2)** Nấu, 25 món mỗi giờ. Không giúp, vì đơn chỉ chất đống trước bếp. **(3)** (a) RPA; (b) AI có người kiểm tra; (c) biểu mẫu. **(4)** Ví dụ: \"Lời nhắc sẽ nâng tỉ lệ khách cũ đặt lại từ 20% lên 30%. Thử với 100 khách đã đồng ý nhận tin, trong 4 tuần; dưới 25% thì dừng.\" Nhớ xin đồng ý, vì ngày sinh của trẻ là dữ liệu cá nhân.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i07_fc",
      "moduleId": "cds_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Thiết kế lại quy trình (9 thẻ)",
      "summary": "BPMN, đo lường, tự động hóa và thử nghiệm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cds_fc07_1",
            "front": "BPM",
            "back": "Quản lý quy trình: vẽ, đo, thiết kế lại, chạy thử, theo dõi"
          },
          {
            "id": "cds_fc07_2",
            "front": "Hình thoi trong BPMN",
            "back": "Cổng rẽ: chọn một đường hoặc làm song song"
          },
          {
            "id": "cds_fc07_3",
            "front": "Hiệu suất dòng chảy",
            "back": "Thời gian làm chia cho tổng thời gian"
          },
          {
            "id": "cds_fc07_4",
            "front": "Điểm nghẽn",
            "back": "Khâu có công suất nhỏ nhất, quyết định tốc độ cả dây chuyền"
          },
          {
            "id": "cds_fc07_5",
            "front": "Thứ tự thiết kế lại",
            "back": "Bỏ, gộp, làm song song, đơn giản hóa, rồi mới tự động hóa"
          },
          {
            "id": "cds_fc07_6",
            "front": "RPA",
            "back": "Robot phần mềm lặp lại thao tác của người trên màn hình"
          },
          {
            "id": "cds_fc07_7",
            "front": "Khi nào nên nghĩ đến blockchain?",
            "back": "Khi nhiều bên không tin nhau cần một sổ chung khó sửa"
          },
          {
            "id": "cds_fc07_8",
            "front": "MVP",
            "back": "Phiên bản nhỏ nhất đủ để khách thật dùng và cho câu trả lời"
          },
          {
            "id": "cds_fc07_9",
            "front": "Năm chiến lược khách hàng của Rogers",
            "back": "Tiếp cận, thu hút, tùy chỉnh, kết nối, cộng tác"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i07_quiz",
      "moduleId": "cds_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Thiết kế lại quy trình (8 câu • 20 phút)",
      "summary": "Kiểm tra BPMN, các chỉ số quy trình, chọn công nghệ và thử nghiệm nhỏ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "cds_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong BPMN, một công việc được vẽ bằng hình gì?",
            "options": [
              {
                "id": "a",
                "text": "Hình tròn"
              },
              {
                "id": "b",
                "text": "Hình thoi"
              },
              {
                "id": "c",
                "text": "Hình tam giác"
              },
              {
                "id": "d",
                "text": "Hình chữ nhật bo góc"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hình tròn là sự kiện, hình thoi là cổng rẽ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "cds_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Khi thiết kế lại quy trình, câu hỏi nào phải đặt trước tiên?",
            "options": [
              {
                "id": "a",
                "text": "Mua robot nào?"
              },
              {
                "id": "b",
                "text": "Có thể bỏ bước này không?"
              },
              {
                "id": "c",
                "text": "Có dùng blockchain được không?"
              },
              {
                "id": "d",
                "text": "Ai sẽ duyệt thêm?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tự động hóa một bước vô ích chỉ làm việc vô ích chạy nhanh hơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "cds_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Trường hợp nào hợp với RPA nhất?",
            "options": [
              {
                "id": "a",
                "text": "Quyết định có sa thải một nhân viên không"
              },
              {
                "id": "b",
                "text": "Nếm thử vị bánh mới"
              },
              {
                "id": "c",
                "text": "Chép số liệu giống nhau giữa hai phần mềm cũ không nối được"
              },
              {
                "id": "d",
                "text": "Xin lỗi một khách đang giận"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "RPA mạnh ở thao tác lặp lại theo quy tắc rõ, yếu ở phán đoán và cảm xúc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "cds_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Chỉ một công ty ghi và dùng dữ liệu của mình. Vì sao blockchain thường không cần thiết?",
            "options": [
              {
                "id": "a",
                "text": "Vì không có nhiều bên thiếu tin tưởng nhau; cơ sở dữ liệu thường rẻ và nhanh hơn"
              },
              {
                "id": "b",
                "text": "Vì blockchain bị cấm ở mọi nước"
              },
              {
                "id": "c",
                "text": "Vì blockchain chỉ lưu được hình ảnh"
              },
              {
                "id": "d",
                "text": "Vì blockchain tự xóa dữ liệu mỗi ngày"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá trị của blockchain nằm ở sổ chung giữa nhiều bên. Một bên thì không cần trả giá đó.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "cds_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Khi đo thời gian làm việc, cách nào giúp nhóm có số liệu thật?",
            "options": [
              {
                "id": "a",
                "text": "Giấu máy quay để theo dõi"
              },
              {
                "id": "b",
                "text": "Hứa phạt người chậm nhất"
              },
              {
                "id": "c",
                "text": "Chỉ hỏi giám đốc"
              },
              {
                "id": "d",
                "text": "Nói rõ là đo quy trình, cho nhân viên cùng tham gia và không ghi tên"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người lo sợ sẽ làm khác thường ngày. Quay lén còn có thể vi phạm quyền riêng tư.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "cds_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Một quy trình có thời gian làm 18 phút, thời gian chờ 102 phút. Hiệu suất dòng chảy là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "17,6%"
              },
              {
                "id": "b",
                "text": "15%"
              },
              {
                "id": "c",
                "text": "85%"
              },
              {
                "id": "d",
                "text": "18%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "18 / (18 + 102) = 18 / 120 = 15%. Mẫu số là tổng thời gian, không phải thời gian chờ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "cds_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "Một xưởng may có công suất mỗi giờ: cắt 50 áo, may 20 áo, ủi 35 áo. Đầu tư máy cắt mới gấp đôi công suất thì mỗi giờ ra bao nhiêu áo?",
            "options": [
              {
                "id": "a",
                "text": "20 áo"
              },
              {
                "id": "b",
                "text": "100 áo"
              },
              {
                "id": "c",
                "text": "35 áo"
              },
              {
                "id": "d",
                "text": "40 áo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Điểm nghẽn là khâu may, 20 áo mỗi giờ. Tăng khâu khác không đổi kết quả.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "cds_q07_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm đặt ngưỡng: đạt 40% thì làm tiếp, dưới 30% thì dừng. Kết quả: 150 người dùng thử, 66 người mua. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Dừng, vì chỉ có 66 người mua"
              },
              {
                "id": "b",
                "text": "Sửa ngưỡng thành 50% rồi dừng"
              },
              {
                "id": "c",
                "text": "Làm tiếp, vì tỉ lệ là 44%"
              },
              {
                "id": "d",
                "text": "Thử lại từ đầu vì chưa đủ thông tin"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "66 / 150 = 44%, vượt ngưỡng đã viết trước. Không đổi ngưỡng sau khi thấy kết quả.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i07_essay",
      "moduleId": "cds_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, tiểu luận nhóm: Thiết kế lại một quy trình bằng công nghệ số",
      "summary": "Tuần 5 đến 7: tiểu luận 12 đến 15 trang, từ sơ đồ hiện tại đến quy trình mới, tác động và kế hoạch thử nghiệm (50% theo đề cương).",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để kiểm tra chính tả và góp ý cấu trúc. Không dùng AI để viết phần phân tích, tạo số liệu hay tạo nguồn trích dẫn. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nCùng nhóm, tuần 5 đến tuần 7. Tiểu luận **Thiết kế lại một quy trình bằng công nghệ số**, dài 12 đến 15 trang, phát triển từ Bài tập 1 và 2 *(CLO1, CLO2, CLO3, CLO4, CLO5)*. Tiểu luận có sáu phần:\n\n1. **Bối cảnh** (khoảng 2 trang): tổ chức, năm phương diện, mạng lưới khách hàng và một chiến lược khách hàng nhóm chọn.\n2. **Quy trình hiện tại** (khoảng 3 trang): sơ đồ BPMN, số đo của ít nhất 10 lượt, hiệu suất dòng chảy, điểm nghẽn.\n3. **Quy trình mới** (khoảng 3 trang): sơ đồ BPMN thứ hai, bước nào bỏ, gộp, tự động hóa, và vì sao chọn công nghệ đó.\n4. **Đánh giá tác động** (khoảng 3 trang): thời gian, lỗi, TCO, hoàn vốn, ROI; ai được, ai mất; trường hợp xấu.\n5. **Thử nghiệm và rủi ro** (khoảng 2 trang): giả thuyết, cách thử, ngưỡng, bảng rủi ro, căn cứ pháp luật về dữ liệu và AI nếu có dùng.\n6. **Nhìn lại** (khoảng 1 trang): đối thủ nào có thể là mô hình đột phá với tổ chức này; nhóm đã sai ở đâu và học được gì.\n\n**Nguồn:** ít nhất 5 nguồn, trong đó có giáo trình của Rogers và một văn bản luật. Trích dẫn thống nhất theo một kiểu. Chỉ ghi những nguồn nhóm đã mở và đọc.\n\n**Sản phẩm:** tiểu luận dạng PDF, hai sơ đồ BPMN, bảng số đo và tính toán, bảng phân công.\n\n> [!WARNING] Ba lỗi làm mất nhiều điểm nhất\n> Vẽ quy trình mong muốn rồi gọi đó là quy trình hiện tại. Tính giờ tiết kiệm thành tiền mà không nói giờ đó dùng vào đâu. Chọn AI hoặc blockchain trước rồi mới đi tìm vấn đề.\n\n**Về cách đánh giá:** phần trình bày đẹp không bù được cho số đo bịa. Nếu nhóm không đo được, hãy ghi \"ước lượng\" và nói rõ dựa vào đâu; điều đó không bị trừ điểm.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ sáu phần, các phần nối với nhau, độ dài hợp lý."
          },
          {
            "criterion": "Nội dung các phần (CLO1, CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Hai sơ đồ BPMN đúng ký hiệu, ít nhất 10 lượt đo, tính đúng hiệu suất, TCO, hoàn vốn và ROI."
          },
          {
            "criterion": "Lập luận (CLO2, CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Giải thích vì sao bỏ, gộp hay tự động hóa từng bước; xem xét người được, người mất và trường hợp xấu."
          },
          {
            "criterion": "Kết luận và đạo đức (CLO3, CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Có thử nghiệm với ngưỡng rõ, bảng rủi ro, căn cứ pháp luật về dữ liệu và phần nhìn lại trung thực."
          },
          {
            "criterion": "Hình thức trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trích dẫn thống nhất, bảng và hình có tên và nguồn, ít lỗi chính tả, khai báo việc dùng AI."
          }
        ]
      },
      "estimatedMinutes": 2100,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_digitrans_079779",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cds_i07_final_quiz",
      "moduleId": "cds_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Chuyển đổi số (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi hoàn thành tiểu luận nhóm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "cds_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Đưa khách hàng vào cách tạo ra và nhận giá trị mới nhờ dữ liệu và công nghệ, thay đổi cả tổ chức. Đó là gì?",
            "options": [
              {
                "id": "a",
                "text": "Số hóa tài liệu"
              },
              {
                "id": "b",
                "text": "Nâng cấp máy tính"
              },
              {
                "id": "c",
                "text": "Mở trang mạng xã hội"
              },
              {
                "id": "d",
                "text": "Chuyển đổi số"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Số hóa tài liệu và quy trình chỉ là các bước đi trước.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Năm phương diện của Rogers là gì?",
            "options": [
              {
                "id": "a",
                "text": "Sản phẩm, giá, phân phối, quảng bá, con người"
              },
              {
                "id": "b",
                "text": "Khách hàng, cạnh tranh, dữ liệu, đổi mới, giá trị"
              },
              {
                "id": "c",
                "text": "Kho, bán hàng, kế toán, nhân sự, thuế"
              },
              {
                "id": "d",
                "text": "Vẽ, đo, thiết kế, chạy thử, theo dõi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đây là khung của giáo trình chính, dùng để chẩn đoán một doanh nghiệp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "\"Tổng thời gian\" (lead time) của một quy trình gồm những gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ thời gian làm"
              },
              {
                "id": "b",
                "text": "Chỉ thời gian chờ"
              },
              {
                "id": "c",
                "text": "Thời gian làm và thời gian chờ"
              },
              {
                "id": "d",
                "text": "Thời gian cài phần mềm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Khách hàng cảm nhận tổng thời gian, không cảm nhận riêng từng phần.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc \"khai báo một lần\" nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Người dân cung cấp thông tin một lần, cơ quan nhà nước dùng lại dữ liệu đã có"
              },
              {
                "id": "b",
                "text": "Mỗi năm chỉ được nộp một hồ sơ"
              },
              {
                "id": "c",
                "text": "Mỗi nhà chỉ có một tài khoản"
              },
              {
                "id": "d",
                "text": "Khai sai một lần thì mất quyền"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nguyên tắc này nằm trong Điều 6 của Luật Chuyển đổi số.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "MVP trong thử nghiệm kinh doanh là gì?",
            "options": [
              {
                "id": "a",
                "text": "Phiên bản đắt nhất"
              },
              {
                "id": "b",
                "text": "Bản làm dở để nộp cho kịp hạn"
              },
              {
                "id": "c",
                "text": "Nhân viên xuất sắc nhất tháng"
              },
              {
                "id": "d",
                "text": "Phiên bản nhỏ nhất mà khách thật dùng được và cho ta một câu trả lời"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mục đích của MVP là học nhanh với chi phí thấp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Một công ty có ERP tốt nhưng vẫn bán cùng sản phẩm, cùng cách, cho cùng nhóm khách như 10 năm trước. Nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Công ty đã chuyển đổi số hoàn toàn"
              },
              {
                "id": "b",
                "text": "Công ty đã số hóa quy trình, chưa chuyển đổi số"
              },
              {
                "id": "c",
                "text": "Công ty chưa dùng công nghệ nào"
              },
              {
                "id": "d",
                "text": "ERP không có ích gì"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "ERP rất có ích cho nội bộ, nhưng chuyển đổi số còn chạm đến khách hàng và mô hình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao tỉ trọng kinh tế số cao của một tỉnh chưa chắc cho thấy người dân tỉnh đó giỏi công nghệ?",
            "options": [
              {
                "id": "a",
                "text": "Vì chỉ tiêu tính theo giá trị tăng thêm, gồm cả nhà máy điện tử lớn"
              },
              {
                "id": "b",
                "text": "Vì chỉ tiêu chỉ đếm số điện thoại"
              },
              {
                "id": "c",
                "text": "Vì chỉ tiêu do doanh nghiệp tự chấm"
              },
              {
                "id": "d",
                "text": "Vì chỉ tiêu bỏ qua sản xuất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trước khi dùng một chỉ tiêu, hãy hỏi nó đo cái gì và bỏ qua cái gì.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi tháng một nhóm tiết kiệm được 100 giờ làm nhưng không bán thêm, không bớt tăng ca, không giảm người. Nên kết luận gì?",
            "options": [
              {
                "id": "a",
                "text": "Lợi ích bằng 100 giờ nhân với lương"
              },
              {
                "id": "b",
                "text": "Dự án chắc chắn thất bại"
              },
              {
                "id": "c",
                "text": "Lợi ích bằng tiền chưa có, cần kế hoạch dùng số giờ đó"
              },
              {
                "id": "d",
                "text": "Phải mua thêm phần mềm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Giờ rảnh chỉ thành tiền khi được dùng vào việc tạo giá trị.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên viết ngưỡng thành công trước khi chạy thử nghiệm?",
            "options": [
              {
                "id": "a",
                "text": "Để thử nghiệm chạy nhanh hơn"
              },
              {
                "id": "b",
                "text": "Để khách hàng thấy ngưỡng đó"
              },
              {
                "id": "c",
                "text": "Để không cần đo nữa"
              },
              {
                "id": "d",
                "text": "Để không chỉnh tiêu chí cho khớp với kết quả mình muốn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ngưỡng viết sau thường vừa khít với mong muốn, nên không giúp ra quyết định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Khách hàng vẫn thích nếm bánh ở cửa hàng nhưng đặt qua điện thoại. Doanh nghiệp nên hiểu thế nào về hai kênh?",
            "options": [
              {
                "id": "a",
                "text": "Cửa hàng vô ích, nên đóng ngay"
              },
              {
                "id": "b",
                "text": "Hai kênh bổ sung cho nhau và cần chung dữ liệu"
              },
              {
                "id": "c",
                "text": "Điện thoại vô ích vì khách vẫn đến tiệm"
              },
              {
                "id": "d",
                "text": "Hai kênh phải có giá khác nhau"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nếu chỉ tính công cho kênh cuối cùng, ta sẽ cắt nhầm kênh đã thuyết phục khách.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Trong một dự án số, vì sao mỗi việc chỉ nên có một người quyết định cuối cùng?",
            "options": [
              {
                "id": "a",
                "text": "Để những người khác khỏi góp ý"
              },
              {
                "id": "b",
                "text": "Để tiết kiệm giấy"
              },
              {
                "id": "c",
                "text": "Để rõ trách nhiệm và không bị kẹt khi ý kiến khác nhau"
              },
              {
                "id": "d",
                "text": "Vì luật chỉ cho phép một người làm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nhiều người vẫn góp ý, nhưng quyền quyết định cần rõ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm làm việc từ xa hay hiểu sai việc của nhau. Cách nào giúp nhiều nhất?",
            "options": [
              {
                "id": "a",
                "text": "Một bảng việc chung ghi rõ ai, làm gì, khi nào xong"
              },
              {
                "id": "b",
                "text": "Thêm ba nhóm chat mới"
              },
              {
                "id": "c",
                "text": "Gọi cho nhau lúc nửa đêm"
              },
              {
                "id": "d",
                "text": "Để mỗi người giữ một bản kế hoạch riêng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Một nguồn thông tin chung giúp cả nhóm nhìn thấy cùng một sự thật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Công ty muốn đưa hồ sơ sức khỏe nhân viên vào một công cụ AI công cộng để tóm tắt. Nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Nên, vì tóm tắt giúp tiết kiệm thời gian"
              },
              {
                "id": "b",
                "text": "Không nên, vì đây là dữ liệu cá nhân nhạy cảm và cần căn cứ pháp lý"
              },
              {
                "id": "c",
                "text": "Nên, nếu công cụ miễn phí"
              },
              {
                "id": "d",
                "text": "Không sao, vì nhân viên làm cho công ty"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tiện lợi không thay được sự đồng ý và mục đích hợp pháp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Thời gian làm 24 phút, thời gian chờ 276 phút. Hiệu suất dòng chảy là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "8,7%"
              },
              {
                "id": "b",
                "text": "92%"
              },
              {
                "id": "c",
                "text": "24%"
              },
              {
                "id": "d",
                "text": "8%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "24 / 300 = 8%. Chia cho 276 sẽ ra 8,7% và là sai.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Chi phí ban đầu 45 triệu đồng. Lợi ích 12 triệu mỗi tháng, phí vận hành 3 triệu mỗi tháng. Thời gian hoàn vốn là bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "3,75 tháng"
              },
              {
                "id": "b",
                "text": "15 tháng"
              },
              {
                "id": "c",
                "text": "5 tháng"
              },
              {
                "id": "d",
                "text": "4 tháng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "45 / (12 - 3) = 5 tháng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Tỉ lệ đơn sai giảm từ 6% xuống 1,5% với 800 đơn mỗi tháng. Mỗi tháng bớt được bao nhiêu đơn sai?",
            "options": [
              {
                "id": "a",
                "text": "36"
              },
              {
                "id": "b",
                "text": "48"
              },
              {
                "id": "c",
                "text": "12"
              },
              {
                "id": "d",
                "text": "45"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "800 × (6% - 1,5%) = 800 × 4,5% = 36 đơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Bảy sở cần chia sẻ dữ liệu. So với nối từng cặp, dùng trục chung bớt được bao nhiêu đường nối?",
            "options": [
              {
                "id": "a",
                "text": "21"
              },
              {
                "id": "b",
                "text": "7"
              },
              {
                "id": "c",
                "text": "42"
              },
              {
                "id": "d",
                "text": "14"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nối từng cặp cần 7 × 6 / 2 = 21; qua trục cần 7; bớt 14.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Quán ăn có công suất mỗi giờ: nhận món 45, nấu 30, tính tiền 18. Có tiền cải thiện một khâu, nên chọn khâu nào?",
            "options": [
              {
                "id": "a",
                "text": "Nhận món"
              },
              {
                "id": "b",
                "text": "Tính tiền"
              },
              {
                "id": "c",
                "text": "Nấu"
              },
              {
                "id": "d",
                "text": "Khâu nào cũng như nhau"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khâu có công suất nhỏ nhất quyết định cả dây chuyền. Thanh toán bằng mã QR tại bàn là một gợi ý.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Khách phàn nàn không biết đơn đang ở đâu, và nhân viên gọi điện 60 cuộc mỗi ngày để trả lời. Giải pháp nào nên thử trước?",
            "options": [
              {
                "id": "a",
                "text": "Xây ứng dụng riêng cho cả chuỗi trong một năm"
              },
              {
                "id": "b",
                "text": "Tuyển thêm ba người gọi điện"
              },
              {
                "id": "c",
                "text": "Tự động gửi tin báo trạng thái đơn ở một cửa hàng trong 4 tuần, đo số cuộc gọi"
              },
              {
                "id": "d",
                "text": "Đưa toàn bộ đơn hàng lên blockchain"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thử nhỏ, rẻ, đo được và đánh đúng vào nguyên nhân của cuộc gọi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cds_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nhận cuộc gọi video từ \"sếp\" yêu cầu chuyển gấp 50 triệu đồng và giữ bí mật. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Dừng lại và gọi cho sếp bằng số đã lưu, làm đúng quy trình duyệt chi"
              },
              {
                "id": "b",
                "text": "Chuyển ngay vì đã thấy mặt"
              },
              {
                "id": "c",
                "text": "Chuyển một nửa trước cho chắc"
              },
              {
                "id": "d",
                "text": "Đọc mã OTP để sếp tự chuyển"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hình và giọng có thể do AI tạo. Gấp và bí mật là hai dấu hiệu lừa đảo điển hình.",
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
      "id": "cds_ann_welcome",
      "classId": "public_lms_digitrans_079779",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Chuyển đổi số (079779)!",
      "content": "Khóa học có 7 chương trong 7 tuần, bám theo đề cương 079779. Hãy đọc bài hướng dẫn học, tải bộ bảng mẫu về bảng tính của nhóm, rồi vào Chương 1. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-27T12:00:00Z"
    }
  ]
}
CDS_SEED_JSON;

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
