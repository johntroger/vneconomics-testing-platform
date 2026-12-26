<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Quản trị sản xuất và chất lượng (077432)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/operationsQualityLmsSeed.ts (10 modules, 47 published items).
 */

function ensureOperationsQualityFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_operations_077432';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['ops_i09_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'OPSQ_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_operations_077432",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "077432",
    "title": "Quản trị sản xuất và chất lượng (077432) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 077432 (3 tín chỉ, 9 chương). Gồm 22 bài giảng ngắn, 22 video, 54 flashcard, 70 câu trắc nghiệm và 3 bài tập nhóm. Nội dung đi từ quy trình và năng suất, dự báo, công suất, địa điểm, mặt bằng, tồn kho, điều độ đến kiểm soát chất lượng và ISO 9001, gồm cả phiên bản 2026.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "OPSM01",
    "coverTheme": "rose-coral",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "45 giờ có hướng dẫn + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K2, K3): Thiết lập quy trình vận hành của một tổ chức và trình bày các yếu tố chính trong quản trị vận hành.",
        "CLO2 (K2, K3): Tính toán dự báo nhu cầu phục vụ hoạt động sản xuất kinh doanh.",
        "CLO3 (S2, S3): Ứng dụng các bài toán quyết định công suất dựa trên sự tăng trưởng của nhu cầu.",
        "CLO4 (S2, S3): Trình bày các vấn đề về quản lý chất lượng và áp dụng hệ thống ISO 9001 trong tổ chức.",
        "CLO5 (A1): Tự nâng cao trình độ, có trách nhiệm, tuân thủ pháp luật, khách quan, có trách nhiệm xã hội và đạo đức nghề nghiệp."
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
          "topic": "Chương 1: Tổng quan về quản trị vận hành",
          "activity": "2 bài giảng, video, flashcard và Quiz Chương 1. Đi theo một sản phẩm, vẽ quy trình và tìm điểm nghẽn."
        },
        {
          "week": "Tuần 2 (25g)",
          "topic": "Chương 2: Dự báo nhu cầu",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 2. Dự báo sáu kỳ bán hàng bằng ba phương pháp."
        },
        {
          "week": "Tuần 3 (25g)",
          "topic": "Chương 3: Hoạch định công suất",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 3. Tính điểm hòa vốn và vẽ một cây quyết định."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Xác định địa điểm công ty",
          "activity": "2 bài giảng, video, flashcard và Quiz Chương 4. Nộp bài thảo luận nhóm (30%)."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Bố trí mặt bằng",
          "activity": "2 bài giảng, video, flashcard và Quiz Chương 5. Vẽ lại mặt bằng của một cơ sở và đo quãng đường."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Quản trị tồn kho và hoạch định nhu cầu vật tư (MRP)",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 6. Phân loại ABC và tính lượng đặt hàng."
        },
        {
          "week": "Tuần 7 (15g)",
          "topic": "Chương 7: Điều độ tác nghiệp",
          "activity": "2 bài giảng, video, flashcard và Quiz Chương 7. Trình bày bài thuyết trình nhóm (20%)."
        },
        {
          "week": "Tuần 8 (15g)",
          "topic": "Chương 8: Quản lý chất lượng",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 8. Lập biểu đồ Pareto và biểu đồ kiểm soát."
        },
        {
          "week": "Tuần 9 (10g)",
          "topic": "Chương 9: Hệ thống quản lý chất lượng ISO 9001",
          "activity": "2 bài giảng, video, flashcard và Quiz Chương 9. Nộp tiểu luận nhóm (50%) và làm đề tổng hợp 16 câu."
        }
      ],
      "capstoneScenario": {
        "title": "Cải tiến một cơ sở có thật, từ quy trình đến ISO 9001",
        "description": "Xuyên suốt khóa học, nhóm bạn theo một cơ sở có thật như quán ăn, phòng khám, cửa hàng hoặc xưởng nhỏ. Mỗi chương thêm một phần: quy trình, dự báo, công suất, địa điểm, mặt bằng, tồn kho, lịch làm việc, rồi hệ thống chất lượng.",
        "deliverables": [
          "Biên bản thảo luận có số đo quy trình, dự báo, công suất và địa điểm (Chương 1 đến 4)",
          "Bài thuyết trình giải một bài toán mặt bằng, tồn kho hoặc điều độ (Chương 5 đến 7)",
          "Tiểu luận nhóm về cải tiến vận hành và hệ thống chất lượng theo ISO 9001 (Chương 8, 9)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Operations Management (Fanshawe College)",
          "url": "https://ecampusontario.pressbooks.pub/opsmgmt/",
          "category": "Giáo trình mở"
        },
        {
          "name": "Introduction to Operations Management (LibreTexts)",
          "url": "https://biz.libretexts.org/Bookshelves/Management/Introduction_to_Operations_Management",
          "category": "Giáo trình mở"
        },
        {
          "name": "MIT OpenCourseWare: Introduction to Operations Management",
          "url": "https://ocw.mit.edu/courses/15-760b-introduction-to-operations-management-spring-2004/",
          "category": "Khóa học mở"
        },
        {
          "name": "Forecasting: Principles and Practice",
          "url": "https://otexts.com/fpp3/",
          "category": "Giáo trình mở"
        },
        {
          "name": "ASQ: Bảy công cụ chất lượng",
          "url": "https://asq.org/quality-resources/seven-basic-quality-tools",
          "category": "Chất lượng"
        },
        {
          "name": "NIST: Biểu đồ kiểm soát",
          "url": "https://www.itl.nist.gov/div898/handbook/pmc/section3/pmc32.htm",
          "category": "Chất lượng"
        },
        {
          "name": "ISO: Bộ tiêu chuẩn ISO 9000",
          "url": "https://www.iso.org/standards/popular/iso-9000-family",
          "category": "Tiêu chuẩn"
        },
        {
          "name": "Cushman & Wakefield: Bất động sản công nghiệp phía Nam",
          "url": "https://www.cushmanwakefield.com/vi-vn/vietnam/news/2026/11/industrial-property-values-in-southern-vietnam",
          "category": "Số liệu"
        }
      ]
    },
    "createdAt": "2026-12-25T12:00:00Z",
    "updatedAt": "2026-12-25T12:00:00Z"
  },
  "modules": [
    {
      "id": "ops_m00",
      "classId": "public_lms_operations_077432",
      "title": "Tổng quan & Định hướng học tập (077432)",
      "description": "Lộ trình 9 tuần (150 giờ), tài liệu mở, cách đánh giá 30–20–50 và nguyên tắc khi làm bài.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "ops_m01",
      "classId": "public_lms_operations_077432",
      "title": "Chương 1: Tổng quan về quản trị vận hành",
      "description": "Tuần 1 • 15 giờ • CLO1, CLO4, CLO5 • Quá trình biến đổi, năng suất, điểm nghẽn, mười quyết định và định luật Little",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "ops_m02",
      "classId": "public_lms_operations_077432",
      "title": "Chương 2: Dự báo nhu cầu",
      "description": "Tuần 2 • 25 giờ • CLO1, CLO2, CLO3, CLO5 • Chuỗi thời gian, mùa vụ, hồi quy, tương quan và kiểm soát sai số",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "ops_m03",
      "classId": "public_lms_operations_077432",
      "title": "Chương 3: Hoạch định công suất",
      "description": "Tuần 3 • 25 giờ • CLO1, CLO3, CLO5 • Loại quá trình, dịch vụ, công suất, hòa vốn, cây quyết định và đầu tư",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "ops_m04",
      "classId": "public_lms_operations_077432",
      "title": "Chương 4: Xác định địa điểm công ty",
      "description": "Tuần 4 • 15 giờ • CLO1, CLO5 • Nhân tố địa điểm, cho điểm, trọng tâm, bài toán vận tải và địa điểm dịch vụ",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "ops_m05",
      "classId": "public_lms_operations_077432",
      "title": "Chương 5: Bố trí mặt bằng",
      "description": "Tuần 5 • 15 giờ • CLO1, CLO5 • Vận chuyển vật liệu, cân bằng dây chuyền, bố trí theo quá trình, kho và cửa hàng",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "ops_m06",
      "classId": "public_lms_operations_077432",
      "title": "Chương 6: Quản trị tồn kho và hoạch định nhu cầu vật tư (MRP)",
      "description": "Tuần 6 • 15 giờ • CLO1, CLO2, CLO5 • ABC, EOQ, giảm giá, EPQ, điểm đặt hàng lại, biên tế, MRP và ERP",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "ops_m07",
      "classId": "public_lms_operations_077432",
      "title": "Chương 7: Điều độ tác nghiệp",
      "description": "Tuần 7 • 15 giờ • CLO1, CLO5 • Nguyên tắc ưu tiên, tỷ số tới hạn, Johnson và phương pháp Hungary",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "ops_m08",
      "classId": "public_lms_operations_077432",
      "title": "Chương 8: Quản lý chất lượng",
      "description": "Tuần 8 • 15 giờ • CLO1, CLO4, CLO5 • Chi phí chất lượng, SPC, bảy công cụ, 5S và nhóm chất lượng",
      "sortOrder": 8,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "ops_m09",
      "classId": "public_lms_operations_077432",
      "title": "Chương 9: Hệ thống quản lý chất lượng ISO 9001",
      "description": "Tuần 9 • 10 giờ • CLO1, CLO4, CLO5 • Bộ ISO 9000, bảy nguyên tắc, ISO 9001:2015 và 2026, tiểu luận và đề tổng hợp",
      "sortOrder": 9,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i00_guide",
      "moduleId": "ops_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 9 tuần và cách đánh giá 30–20–50",
      "summary": "Cách học từng chương, tài liệu theo đề cương 077432, cách tính điểm và nguyên tắc khi làm bài.",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau 9 chương, bạn vẽ và đo được một quy trình, dự báo được nhu cầu, quyết định được công suất, địa điểm, mặt bằng và tồn kho, xếp được lịch làm việc, rồi trình bày được một hệ thống quản lý chất lượng theo ISO 9001.\n\nKhóa học bám theo đề cương **Quản trị sản xuất và chất lượng (077432)**, 3 tín chỉ, **150 giờ**: 45 giờ có hướng dẫn và 105 giờ tự học. Bạn chỉ cần biết bốn phép tính, phần trăm và cách dùng bảng tính.\n\n**Tài liệu theo đề cương:**\n\n- Đặng Minh Trang, Lưu Đan Thọ (2016), *Quản trị vận hành hiện đại*.\n- Phạm Huy Tuân, Nguyễn Phi Trung (2016), *Giáo trình quản trị sản xuất và chất lượng*.\n- Đặng Minh Trang, Lưu Đan Thọ (2015), *Quản trị vận hành hiện đại: Bài tập và bài giải*.\n- Trần Đức Lộc, Trần Văn Phùng, Đỗ Công Nông (2013), *Giáo trình quản trị sản xuất và tác nghiệp*.\n\nĐề cương dạy ISO 9001:2015. Phiên bản **ISO 9001:2026** đã được công bố ngày 16/09/2026, nên Chương 9 dạy cả hai. Số liệu Việt Nam trong khóa được cập nhật đến tháng 12/2026.\n\n## 2. Học mỗi chương thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trong một phút trước khi đọc tiếp.\n2. **Xem video**, đọc bài, rồi tự làm lại các ví dụ trên bảng tính. Đừng chỉ đọc lời giải.\n3. **Lật flashcard** một lần ngay sau khi học và một lần sau hai ngày.\n4. **Làm quiz.** Dưới 70% thì đọc lời giải thích, xem lại bài rồi làm lần nữa.\n\nChương 2 và 3 cần 25 giờ mỗi chương. Chương 9 cần 10 giờ. Các chương còn lại cần 15 giờ. Số liệu của các quán, xưởng trong ví dụ là **giả định** để dễ tính, trừ khi có ghi nguồn.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Thảo luận | 30% | Bài thảo luận nhóm ở Chương 4 |\n| Thuyết trình | 20% | Bài thuyết trình nhóm ở Chương 7 |\n| Tiểu luận | 50% | Tiểu luận nhóm ở Chương 9 |\n\nQuiz trong khóa giúp bạn tự kiểm tra. Điểm tổng kết **trên hệ thống** được tính theo ba phần: bài tập 50%, quiz 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định theo tỷ lệ 30, 20 và 50. Sinh viên tại trường cần dự ít nhất 80% số buổi. Chứng nhận của khóa mở cần hoàn thành ít nhất 80% bài học và đạt từ 4,0 trên 10.\n\n## 4. Bốn nguyên tắc khi làm bài\n\n- **Số liệu thật hoặc giả định rõ ràng.** Không trộn hai loại mà không ghi chú.\n- **Xin phép** trước khi đo đạc, chụp ảnh tại nơi làm việc của người khác.\n- **Không ghi tên hay hình** của nhân viên, khách hàng vào bài nộp.\n- **An toàn trước.** Không đề xuất cắt giảm biện pháp an toàn hoặc giờ nghỉ để tăng năng suất.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://ecampusontario.pressbooks.pub/opsmgmt/",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i00_book",
      "moduleId": "ops_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình mở: Operations Management (Fanshawe College)",
      "summary": "Giáo trình tiếng Anh đọc miễn phí của Azim Abbas và Seyed Goosheh, có bài tập kèm lời giải.",
      "contentText": "Giáo trình [Operations Management](https://ecampusontario.pressbooks.pub/opsmgmt/) của Azim Abbas và Seyed Goosheh, giấy phép CC BY-NC-SA 4.0. Hãy đọc chương cùng chủ đề sau mỗi bài và làm thêm bài tập có lời giải.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://ocw.mit.edu/courses/15-760b-introduction-to-operations-management-spring-2004/",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i00_mit",
      "moduleId": "ops_m00",
      "itemType": "DOCUMENT",
      "title": "Khóa học mở: Introduction to Operations Management (MIT OpenCourseWare)",
      "summary": "Tài liệu môn học của MIT về phân tích quy trình, tồn kho, chất lượng và chuỗi cung ứng.",
      "contentText": "Khóa [Introduction to Operations Management](https://ocw.mit.edu/courses/15-760b-introduction-to-operations-management-spring-2004/) của MIT, giấy phép CC BY-NC-SA 4.0. Khóa dạy năm 2004 nên ví dụ đã cũ, còn cách phân tích vẫn dùng tốt. Hãy đọc cùng Chương 1, 6 và 8.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=9RxCPt10D5A",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i01_art",
      "moduleId": "ops_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Một ly trà sữa đi qua bao nhiêu công đoạn?",
      "summary": "Hiểu thực chất của quá trình vận hành, vẽ quy trình, đo năng suất và tìm điểm nghẽn.",
      "contentText": "> Câu hỏi của bài: **hai quán trà sữa bán cùng giá, cùng số ly mỗi ngày. Vì sao một quán lãi gấp đôi quán kia?**\n\nHọc xong bài này, bạn vẽ được quy trình vận hành của một tổ chức và tính được năng suất của nó *(CLO1, CLO5)*.\n\n## 1. Thực chất của quá trình vận hành\n\n**Vận hành** là biến đầu vào thành đầu ra có giá trị cao hơn. Nhà máy biến vải thành áo. Bệnh viện biến người bệnh thành người khỏe hơn. Trường học biến người chưa biết thành người biết làm.\n\nMọi quá trình vận hành đều có năm phần:\n\n1. **Đầu vào:** nguyên liệu, lao động, máy móc, vốn, thông tin.\n2. **Quá trình biến đổi:** các bước làm thay đổi hình dạng, vị trí, trạng thái hoặc hiểu biết.\n3. **Đầu ra:** hàng hóa hoặc dịch vụ.\n4. **Phản hồi:** số đo và ý kiến để điều chỉnh.\n5. **Môi trường:** luật, đối thủ, thời tiết, những thứ bạn không kiểm soát được.\n\n**Quản trị vận hành** là thiết kế, điều hành và cải tiến quá trình đó.\n\n## 2. Hàng hóa và dịch vụ khác nhau ở đâu?\n\n| Tiêu chí | Hàng hóa | Dịch vụ |\n| :--- | :--- | :--- |\n| Hình thái | Cầm nắm được | Phần lớn vô hình |\n| Tồn kho | Cất được để bán sau | Không cất được, ghế trống là mất |\n| Khách hàng | Ít có mặt lúc sản xuất | Thường tham gia vào quá trình |\n| Đo chất lượng | Dễ, bằng thông số | Khó, phụ thuộc cảm nhận |\n| Vị trí | Có thể xa khách | Thường phải gần khách |\n\nPhần lớn doanh nghiệp bán cả hai. Quán ăn bán món ăn kèm phục vụ. Hãng thang máy bán thang kèm bảo trì.\n\n## 3. Vẽ một quy trình\n\nMuốn cải tiến thì phải nhìn thấy quy trình trước. Hãy làm theo sáu bước:\n\n1. Chọn điểm bắt đầu và điểm kết thúc rõ ràng.\n2. Đi theo **một** sản phẩm hoặc **một** khách hàng từ đầu đến cuối.\n3. Ghi mọi bước, kể cả lúc **chờ** và lúc **di chuyển**.\n4. Bấm giờ từng bước, ít nhất năm lần.\n5. Ghi ai làm, dùng máy gì, quyết định gì.\n6. Hỏi ở mỗi bước: khách có sẵn lòng trả tiền cho bước này không?\n\nBước có câu trả lời \"có\" là bước **tạo giá trị**. Các bước còn lại nên bỏ, gộp hoặc làm nhanh hơn, trừ những bước cần cho an toàn và pháp luật.\n\n> [!EXAMPLE] Ví dụ 1: Điểm nghẽn của quán trà sữa\n> **Quy trình:** nhận đơn 20 giây, pha 60 giây, dán nắp và giao 15 giây. Mỗi bước có một người, riêng khâu pha có 2 người.\n> **Khâu pha:** 60 chia 2 = 30 giây cho mỗi ly.\n> **Điểm nghẽn** là bước chậm nhất, tức khâu pha: 3.600 chia 30 = 120 ly mỗi giờ.\n> **Thêm người nhận đơn:** quán vẫn chỉ ra 120 ly mỗi giờ.\n> **Thêm người pha thứ ba:** khâu pha còn 20 giây, bằng khâu nhận đơn. Quán đạt 180 ly mỗi giờ.\n> **Bài học:** cải thiện chỗ không phải điểm nghẽn thì đầu ra không tăng.\n\n## 4. Mục tiêu của quá trình vận hành\n\n- **Chi phí** thấp.\n- **Chất lượng** đúng điều đã hứa.\n- **Tốc độ** từ lúc đặt đến lúc nhận.\n- **Độ tin cậy:** giao đúng hẹn.\n- **Linh hoạt:** đổi mẫu, đổi số lượng nhanh.\n\nKhó làm tốt nhất cả năm mục tiêu cùng lúc. Hãng bay giá rẻ ưu tiên chi phí. Phòng cấp cứu ưu tiên tốc độ và chất lượng. Mỗi tổ chức phải chọn mục tiêu nào giúp mình thắng. Phần còn lại chỉ cần đạt mức khách chấp nhận.\n\n## 5. Năng suất\n\n$$\\text{Năng suất} = \\frac{\\text{Đầu ra}}{\\text{Đầu vào}}$$\n\nTính theo một đầu vào gọi là **năng suất đơn yếu tố**. Tính theo tổng chi phí của nhiều đầu vào gọi là **năng suất đa yếu tố**.\n\n> [!EXAMPLE] Ví dụ 2: Hai quán trà sữa (đơn vị tiền: nghìn đồng mỗi ngày)\n> **Cả hai quán** bán 240 ly, giá 25. Doanh thu mỗi quán: 6.000.\n> **Quán A:** 3 người × 8 giờ = 24 giờ công. Năng suất lao động: 240 chia 24 = 10 ly mỗi giờ công.\n> **Quán B:** 5 người × 8 giờ = 40 giờ công. Năng suất lao động: 6 ly mỗi giờ công.\n> **Chi phí quán A:** lương 24 × 30 = 720, nguyên liệu 2.880, mặt bằng 600. Tổng 4.200, lãi 1.800.\n> **Chi phí quán B:** lương 40 × 30 = 1.200, nguyên liệu 3.312 do pha hỏng nhiều, mặt bằng 600. Tổng 5.112, lãi 888.\n> **Năng suất đa yếu tố:** quán A 6.000 chia 4.200 = 1,43. Quán B 6.000 chia 5.112 = 1,17.\n\nĐó là câu trả lời cho câu hỏi đầu bài: khác biệt nằm ở **cách vận hành**, không nằm ở giá bán. Tăng năng suất cũng không đồng nghĩa với ép người lao động làm nhanh hơn. Quán B nên sửa công thức pha, chỗ đặt dụng cụ và lịch ca trước.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=l-MnHBREzG8",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i01_art2",
      "moduleId": "ops_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Người quản trị vận hành quyết định những gì?",
      "summary": "Nắm vai trò của vận hành trong doanh nghiệp, mười quyết định chính và quan hệ giữa hàng chờ, tốc độ và thời gian.",
      "contentText": "> Câu hỏi của bài: **khách phàn nàn vì phải chờ lâu. Bạn nên thêm người, đổi quy trình hay chỉ cần đổi giờ làm?**\n\nHọc xong bài này, bạn nêu được các quyết định của người quản trị vận hành và biết đo thời gian chờ trước khi quyết định *(CLO1, CLO4, CLO5)*.\n\n## 1. Vận hành trong doanh nghiệp\n\nMỗi doanh nghiệp có ba chức năng nền tảng. **Marketing** tạo ra nhu cầu. **Tài chính** lo vốn và theo dõi tiền. **Vận hành** tạo ra thứ được bán. Thiếu một trong ba, doanh nghiệp dừng lại.\n\nBa chức năng hay mâu thuẫn. Marketing muốn nhiều mẫu mã, vận hành muốn ít mẫu để chạy đều, tài chính muốn ít tồn kho. Người quản trị giỏi biến các mong muốn đó thành con số để so sánh, thay vì tranh cãi bằng cảm giác.\n\n## 2. Mười quyết định chính\n\n| Nhóm | Quyết định | Học ở |\n| :--- | :--- | :--- |\n| Chiến lược | Thiết kế sản phẩm, quá trình và công suất | Chương 3 |\n| Chiến lược | Địa điểm | Chương 4 |\n| Chiến lược | Bố trí mặt bằng | Chương 5 |\n| Chiến lược | Chất lượng và hệ thống quản lý | Chương 8, 9 |\n| Chiến thuật | Dự báo, hoạch định tổng hợp | Chương 2 |\n| Chiến thuật | Tồn kho, nhu cầu vật tư, chuỗi cung ứng | Chương 6 |\n| Hằng ngày | Điều độ, phân việc, bảo trì | Chương 7 |\n\nQuyết định chiến lược khó sửa và ảnh hưởng nhiều năm. Quyết định hằng ngày dễ sửa nhưng lặp lại hàng nghìn lần. Vì vậy cả hai đều đáng được tính kỹ.\n\n**Hoạch định tổng hợp** là lập kế hoạch sản lượng cho 3 đến 18 tháng tới. Có hai chiến lược gốc. **Theo sát nhu cầu:** tuyển thêm hoặc giảm bớt theo mùa, ít tồn kho nhưng tốn chi phí nhân sự. **Giữ mức đều:** sản xuất đều quanh năm, ổn định việc làm nhưng tốn chi phí tồn kho. Đa số doanh nghiệp trộn hai cách, thêm làm thêm giờ hoặc thuê ngoài.\n\n**Bảo trì** cũng có hai hướng. **Bảo trì phòng ngừa** thay chi tiết theo lịch, trước khi hỏng. **Sửa khi hỏng** rẻ lúc đầu nhưng dừng máy bất ngờ. Máy là điểm nghẽn thì nên bảo trì phòng ngừa.\n\n## 3. Đo thời gian chờ bằng định luật Little\n\nTrong một hệ thống chạy ổn định, ba đại lượng luôn gắn với nhau:\n\n$$L = \\lambda \\times W$$\n\n$L$ là số khách trung bình trong hệ thống, $\\lambda$ là số khách đến mỗi đơn vị thời gian, $W$ là thời gian trung bình một khách ở trong hệ thống. Công thức này đúng cho cả hàng chờ, đơn hàng dở dang và hồ sơ chờ duyệt.\n\n> [!EXAMPLE] Ví dụ 1: Khách chờ bao lâu?\n> **Đếm vào giờ cao điểm:** trung bình có 18 khách trong quán, mỗi giờ có 120 khách được phục vụ.\n> **Thời gian mỗi khách ở trong quán:** 18 chia 120 = 0,15 giờ = 9 phút.\n> **Mục tiêu là 5 phút** với cùng 120 khách mỗi giờ: số khách trong quán phải còn 120 × 5 chia 60 = 10.\n> **Cách làm:** cho đặt trước qua điện thoại để 8 khách không phải đứng chờ tại quán.\n> **Ý nghĩa:** chỉ cần đếm người và đếm đầu ra, bạn biết thời gian chờ mà không phải bấm giờ từng khách.\n\n> [!EXAMPLE] Ví dụ 2: Bao nhiêu phần trăm thời gian tạo ra giá trị?\n> **Một hồ sơ vay** mất 5 ngày làm việc, mỗi ngày 8 giờ, tức 40 giờ từ lúc nộp đến lúc có kết quả.\n> **Thời gian có người thật sự làm trên hồ sơ:** nhập liệu 20 phút, thẩm định 70 phút, phê duyệt 30 phút. Tổng 120 phút = 2 giờ.\n> **Tỷ lệ thời gian tạo giá trị:** 2 chia 40 = 5%.\n> **Làm việc nhanh gấp đôi:** tiết kiệm 1 giờ, hồ sơ vẫn mất 39 giờ.\n> **Giảm một nửa thời gian chờ giữa các bàn:** tiết kiệm 19 giờ, hồ sơ còn 21 giờ.\n> **Bài học:** hãy đánh vào thời gian chờ trước.\n\nĐó cũng là câu trả lời cho câu hỏi đầu bài. Hãy **đo trước**: khách chờ ở bước nào, vào giờ nào. Nếu chỉ nghẽn giờ trưa, đổi lịch ca có thể đủ. Nếu nghẽn cả ngày ở một bước, hãy sửa bước đó.\n\n## 4. Quản trị vận hành thay đổi ra sao?\n\n- **Thế kỷ 18 và 19:** phân công lao động, chi tiết lắp lẫn.\n- **Đầu thế kỷ 20:** Taylor nghiên cứu thao tác, Ford chạy dây chuyền.\n- **Sau năm 1950:** kiểm soát chất lượng bằng thống kê, hệ thống sản xuất Toyota.\n- **Từ năm 1970:** máy tính tính nhu cầu vật tư, rồi hệ thống hoạch định nguồn lực doanh nghiệp (ERP).\n- **Hiện nay:** cảm biến, dữ liệu thời gian thực, trí tuệ nhân tạo, kinh tế tuần hoàn.\n\nCông cụ thay đổi, câu hỏi không đổi: làm đúng thứ khách cần, đúng lúc, với ít lãng phí nhất.\n\n> [!TIP] Góc nhìn Việt Nam\n> Toyota Việt Nam và Bộ Công Thương có chương trình hỗ trợ nhà cung cấp trong nước của ngành ô tô. Từ năm 2020 đến 2025, chương trình hỗ trợ **20 doanh nghiệp**. Đợt tổng kết ngày 14/01/2026 có 5 nhà cung cấp, làm 5S, an toàn lao động và Kaizen, qua đó giảm tồn kho và diện tích nhà xưởng. Bài báo không nêu số liệu của từng doanh nghiệp, nên khi trích dẫn hãy nói đúng mức đó.\n> Nguồn: [Báo Nhân Dân, tháng 01/2026](https://nhandan.vn/ocop/ho-tro-5-nha-cung-cap-tham-gia-du-an-giam-ton-kho-va-dien-tich-nha-xuong-post936966.html)\n\n## 5. Trách nhiệm của người vận hành\n\nQuyết định vận hành chạm vào sức khỏe người lao động, an toàn của khách và môi trường. Ba nguyên tắc cho mọi bài trong khóa này:\n\n1. **An toàn và pháp luật là điều kiện**, không phải mục tiêu để đánh đổi lấy chi phí.\n2. **Số liệu phải trung thực.** Báo cáo đẹp trên dữ liệu sai gây hại hơn báo cáo xấu.\n3. **Nói rõ ai chịu thiệt** khi đề xuất thay đổi, và giảm thiệt hại đó thế nào.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm sản lượng với năng suất.** Sản lượng tăng vì thêm người thì năng suất có thể vẫn giảm.\n> **Cộng thời gian các bước để tính công suất.** Công suất do bước chậm nhất quyết định, không do tổng thời gian.\n> **Dùng định luật Little với đơn vị lệch nhau.** Khách tính theo giờ thì thời gian cũng ra giờ.\n> **Coi dịch vụ không có quy trình.** Dịch vụ nào cũng vẽ được quy trình.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Xưởng có 4 người, mỗi người làm 8 giờ, ra 160 sản phẩm. Năng suất lao động là bao nhiêu?\n2. Quy trình ba bước mất 40, 90 và 30 giây, mỗi bước một người. Mỗi giờ ra tối đa bao nhiêu sản phẩm?\n3. Phòng khám có trung bình 30 người, mỗi giờ khám xong 20 người. Mỗi người ở lại bao lâu?\n\n*Đáp án: (1) 160 chia 32 = 5 sản phẩm mỗi giờ công. (2) 3.600 chia 90 = 40 sản phẩm. (3) 30 chia 20 = 1,5 giờ.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Operations Management (Abbas và Goosheh, Fanshawe College)](https://ecampusontario.pressbooks.pub/opsmgmt/), chương 1 và 2.\n- [Open University, Understanding operations management](https://www.open.edu/openlearn/money-business/leadership-management/understanding-operations-management/content-section-0).\n- [MIT OpenCourseWare, Introduction to Operations Management](https://ocw.mit.edu/courses/15-760b-introduction-to-operations-management-spring-2004/).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i01_fc",
      "moduleId": "ops_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tổng quan quản trị vận hành (6 thẻ)",
      "summary": "Ghi nhớ quá trình biến đổi, năng suất, điểm nghẽn và định luật Little.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ops_fc01_1",
            "front": "Vận hành là gì?",
            "back": "Quá trình biến đầu vào thành hàng hóa hoặc dịch vụ có giá trị cao hơn."
          },
          {
            "id": "ops_fc01_2",
            "front": "Điểm nghẽn là gì?",
            "back": "Bước chậm nhất của quy trình. Nó quyết định đầu ra tối đa của cả quy trình."
          },
          {
            "id": "ops_fc01_3",
            "front": "Năng suất đa yếu tố khác năng suất đơn yếu tố thế nào?",
            "back": "Đa yếu tố chia đầu ra cho tổng nhiều đầu vào quy về cùng đơn vị. Đơn yếu tố chỉ dùng một đầu vào, như giờ công."
          },
          {
            "id": "ops_fc01_4",
            "front": "Năm mục tiêu của vận hành?",
            "back": "Chi phí, chất lượng, tốc độ, độ tin cậy và linh hoạt."
          },
          {
            "id": "ops_fc01_5",
            "front": "Định luật Little viết thế nào?",
            "back": "Số khách trong hệ thống bằng tốc độ khách đến nhân với thời gian trung bình mỗi khách ở lại."
          },
          {
            "id": "ops_fc01_6",
            "front": "Hai chiến lược gốc của hoạch định tổng hợp?",
            "back": "Theo sát nhu cầu, hoặc giữ mức sản xuất đều và dùng tồn kho để bù."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i01_quiz",
      "moduleId": "ops_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan quản trị vận hành (6 câu • 12 phút)",
      "summary": "Kiểm tra quá trình biến đổi, năng suất, điểm nghẽn và thời gian chờ.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ops_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình biến đổi, ý kiến của khách dùng để điều chỉnh quy trình thuộc phần nào?",
            "options": [
              {
                "id": "a",
                "text": "Đầu vào"
              },
              {
                "id": "b",
                "text": "Phản hồi"
              },
              {
                "id": "c",
                "text": "Đầu ra"
              },
              {
                "id": "d",
                "text": "Môi trường"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phản hồi là số đo và ý kiến giúp điều chỉnh đầu vào và quá trình.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ops_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Quy trình có ba bước: 30 giây, 50 giây và 20 giây, mỗi bước một người. Đầu ra tối đa mỗi giờ là:",
            "options": [
              {
                "id": "a",
                "text": "36 sản phẩm"
              },
              {
                "id": "b",
                "text": "100 sản phẩm"
              },
              {
                "id": "c",
                "text": "72 sản phẩm"
              },
              {
                "id": "d",
                "text": "180 sản phẩm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bước chậm nhất mất 50 giây. 3.600 chia 50 = 72 sản phẩm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ops_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Đặc điểm nào khiến ghế trống trên chuyến bay là khoản mất không lấy lại được?",
            "options": [
              {
                "id": "a",
                "text": "Dịch vụ không cất vào kho được"
              },
              {
                "id": "b",
                "text": "Dịch vụ luôn rẻ hơn hàng hóa"
              },
              {
                "id": "c",
                "text": "Dịch vụ không có quy trình"
              },
              {
                "id": "d",
                "text": "Khách hàng không tham gia dịch vụ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chuyến bay cất cánh rồi thì ghế trống không thể bán lại vào ngày khác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ops_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Tháng trước 10 người làm ra 2.000 sản phẩm. Tháng này 12 người làm ra 2.280 sản phẩm, giờ làm mỗi người như cũ. Năng suất lao động:",
            "options": [
              {
                "id": "a",
                "text": "tăng 14%"
              },
              {
                "id": "b",
                "text": "không đổi"
              },
              {
                "id": "c",
                "text": "tăng 5%"
              },
              {
                "id": "d",
                "text": "giảm 5%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trước là 200, nay là 2.280 chia 12 = 190 sản phẩm mỗi người. 190 chia 200 = 0,95, tức giảm 5%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ops_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Quán có điểm nghẽn ở khâu pha. Việc nào làm tăng đầu ra?",
            "options": [
              {
                "id": "a",
                "text": "Thêm một người thu ngân"
              },
              {
                "id": "b",
                "text": "Mua máy dán nắp nhanh hơn"
              },
              {
                "id": "c",
                "text": "Giảm thời gian pha mỗi ly"
              },
              {
                "id": "d",
                "text": "Mở thêm bàn ngồi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đầu ra do bước chậm nhất quyết định, nên chỉ cải thiện khâu pha mới có tác dụng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ops_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Quản đốc đề nghị bỏ bước kiểm tra an toàn vì \"không tạo giá trị cho khách\". Cách xử lý đúng là:",
            "options": [
              {
                "id": "a",
                "text": "Đồng ý ngay để tăng năng suất"
              },
              {
                "id": "b",
                "text": "Bỏ bước này vào ca đêm"
              },
              {
                "id": "c",
                "text": "Ghi là đã kiểm tra dù không làm"
              },
              {
                "id": "d",
                "text": "Giữ bước này và tìm cách làm nhanh hơn mà vẫn đủ yêu cầu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "An toàn và pháp luật là điều kiện bắt buộc. Có thể cải tiến cách làm, không được bỏ hoặc khai gian.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=Wo5YWXDRXv8",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i02_art",
      "moduleId": "ops_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Bán bao nhiêu phần cơm vào thứ Hai tới?",
      "summary": "Hiểu nhu cầu, vai trò và quy trình dự báo, các cách định tính và phương pháp trung bình.",
      "contentText": "> Câu hỏi của bài: **quán bán hết 80 phần cơm mỗi ngày. Có phải nhu cầu đúng bằng 80 phần không?**\n\nHọc xong bài này, bạn chọn được cách dự báo phù hợp và tính được dự báo bằng trung bình động *(CLO1, CLO2)*.\n\n## 1. Nhu cầu và vai trò của dự báo\n\n**Nhu cầu** là số lượng khách muốn mua ở một mức giá và một thời điểm. **Doanh số** là số lượng thật sự bán được. Khi hết hàng, doanh số nhỏ hơn nhu cầu.\n\nCó hai loại nhu cầu. **Nhu cầu độc lập** do thị trường quyết định, như số xe máy bán ra, nên phải dự báo. **Nhu cầu phụ thuộc** suy ra được từ kế hoạch khác, như số bánh xe, nên chỉ cần tính. Chương 6 sẽ học loại thứ hai.\n\nDự báo là đầu vào của gần như mọi quyết định: công suất, nhân sự, nguyên liệu, tiền mặt. Dự báo **luôn có sai số**. Mục tiêu là sai số nhỏ, biết trước cỡ của nó và chuẩn bị cho nó.\n\n| Tầm dự báo | Thời gian | Dùng để |\n| :--- | :--- | :--- |\n| Ngắn hạn | Dưới 3 tháng | Đặt hàng, xếp ca, điều độ |\n| Trung hạn | 3 tháng đến 3 năm | Kế hoạch sản xuất, ngân sách |\n| Dài hạn | Trên 3 năm | Xây nhà máy, chọn địa điểm, sản phẩm mới |\n\nDự báo cho **cả nhóm hàng** thường chính xác hơn cho từng món. Dự báo cho **tuần tới** thường chính xác hơn cho năm tới.\n\n> [!EXAMPLE] Ví dụ 1: Nhu cầu thật của quán cơm\n> **Quán mở từ 8 giờ đến 20 giờ,** tức 12 giờ. Ngày nào cũng hết 80 phần lúc 18 giờ, tức sau 10 giờ bán.\n> **Tốc độ bán:** 80 chia 10 = 8 phần mỗi giờ.\n> **Ước lượng nhu cầu cả ngày** nếu khách đến đều: 8 × 12 = 96 phần.\n> **Thiếu khoảng** 16 phần mỗi ngày.\n> **Giới hạn:** khách ăn tối có thể đông hơn, nên hãy ghi số khách hỏi mua sau 18 giờ để ước lượng tốt hơn.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Dự báo từ doanh số lúc hết hàng sẽ luôn thấp hơn nhu cầu thật.\n\n## 2. Quy trình dự báo bảy bước\n\n1. Xác định dự báo dùng để quyết định việc gì.\n2. Chọn mặt hàng, đơn vị đo và tầm dự báo.\n3. Thu thập và **làm sạch dữ liệu:** ngày hết hàng, ngày khuyến mãi, lỗi nhập.\n4. **Vẽ đồ thị** để thấy dạng dữ liệu.\n5. Chọn một đến ba mô hình phù hợp với dạng đó.\n6. Thử mô hình trên dữ liệu cũ, so sánh sai số, rồi chọn.\n7. Dùng, theo dõi sai số và sửa khi cần.\n\nBước 4 giúp bạn tách bốn thành phần của chuỗi dữ liệu:\n\n- **Xu hướng:** tăng hoặc giảm dần qua nhiều kỳ.\n- **Mùa vụ:** lặp lại theo tuần, tháng hoặc quý.\n- **Chu kỳ:** lên xuống kéo dài nhiều năm theo nền kinh tế.\n- **Ngẫu nhiên:** phần còn lại, không giải thích được.\n\n## 3. Hai cách tiếp cận\n\n**Định tính** dựa vào hiểu biết của con người, hợp với sản phẩm mới hoặc khi thiếu dữ liệu:\n\n- **Ý kiến ban điều hành:** nhanh, nhưng dễ bị người có chức vụ cao dẫn dắt.\n- **Tổng hợp từ lực lượng bán hàng:** gần khách, nhưng có thể báo thấp để dễ đạt chỉ tiêu.\n- **Khảo sát khách hàng:** trực tiếp, nhưng ý định mua thường cao hơn mua thật.\n- **Phương pháp Delphi:** hỏi chuyên gia ẩn danh qua nhiều vòng cho đến khi ý kiến hội tụ.\n\n**Định lượng** dùng dữ liệu quá khứ. **Chuỗi thời gian** giả định tương lai lặp lại dạng cũ. **Mô hình nhân quả** tìm yếu tố giải thích, như giá hoặc quảng cáo.\n\nHai cách nên đi cùng nhau. Hãy để mô hình cho con số ban đầu, rồi con người chỉnh khi biết điều mô hình không biết, ví dụ đối thủ sắp mở cửa bên cạnh. Nhớ ghi lại lý do chỉnh.\n\n## 4. Trung bình động\n\n**Dự báo giản đơn** lấy đúng kỳ gần nhất. **Trung bình động** lấy trung bình của $n$ kỳ gần nhất. **Trung bình động có trọng số** cho kỳ mới trọng số lớn hơn.\n\n$$F_{t+1} = \\frac{A_t + A_{t-1} + \\dots + A_{t-n+1}}{n}$$\n\n$F$ là dự báo, $A$ là số thực tế.\n\n> [!EXAMPLE] Ví dụ 2: Dự báo số phần cơm ngày thứ 7\n> **Sáu ngày qua:** 100, 110, 120, 115, 125, 130.\n> **Dự báo giản đơn:** 130.\n> **Trung bình động 3 ngày:** (115 + 125 + 130) chia 3 = 123,3.\n> **Có trọng số 0,5, 0,3 và 0,2** từ mới đến cũ: 130 × 0,5 + 125 × 0,3 + 115 × 0,2 = 125,5.\n> **Nhận xét:** dữ liệu đang tăng, nên trung bình động luôn chạy sau thực tế. Trọng số lớn cho kỳ mới làm giảm độ trễ này.\n\nChọn $n$ lớn thì đường dự báo mượt nhưng phản ứng chậm. Chọn $n$ nhỏ thì nhạy nhưng dễ bị nhiễu kéo đi.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=AmXaVttgMuA",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i02_art2",
      "moduleId": "ops_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Doanh số kem giảm 40%, có đáng lo không?",
      "summary": "Dùng san bằng số mũ, đường xu hướng và chỉ số mùa để dự báo chuỗi thời gian.",
      "contentText": "> Câu hỏi của bài: **tháng 11 quán bán 100 cây kem, tháng 12 chỉ còn 60 cây. Quán đang yếu đi hay chỉ vì trời lạnh?**\n\nHọc xong bài này, bạn dự báo được chuỗi có xu hướng và chuỗi có mùa vụ *(CLO2)*.\n\n## 1. San bằng số mũ\n\n**San bằng số mũ** chỉ cần dự báo cũ và số thực tế mới nhất:\n\n$$F_{t+1} = F_t + \\alpha (A_t - F_t)$$\n\n$\\alpha$ nằm từ 0 đến 1. Công thức nói rằng: dự báo mới bằng dự báo cũ cộng một phần sai số vừa mắc. $\\alpha$ lớn thì phản ứng nhanh, $\\alpha$ nhỏ thì ổn định.\n\n> [!EXAMPLE] Ví dụ 1: San bằng số mũ với hệ số 0,3\n> **Tuần 1:** dự báo 100, thực tế 110. Dự báo tuần 2: 100 + 0,3 × 10 = 103.\n> **Tuần 2:** thực tế 120. Dự báo tuần 3: 103 + 0,3 × 17 = 108,1.\n> **Tuần 3:** thực tế 115. Dự báo tuần 4: 108,1 + 0,3 × 6,9 = 110,17, làm tròn 110.\n> **Nếu dùng hệ số 0,8:** dự báo tuần 2 là 108, bám sát hơn nhưng cũng dao động mạnh hơn.\n> **Cách chọn hệ số:** thử nhiều giá trị trên dữ liệu cũ và lấy giá trị có sai số nhỏ nhất.\n\nSan bằng số mũ đơn giản vẫn **chạy sau** khi dữ liệu có xu hướng. Lúc đó cần thêm phần xu hướng.\n\n## 2. Đường xu hướng\n\nTa kẻ đường thẳng gần các điểm nhất, theo phương pháp bình phương nhỏ nhất:\n\n$$\\hat{y} = a + bx, \\quad b = \\frac{\\sum (x - \\bar{x})(y - \\bar{y})}{\\sum (x - \\bar{x})^2}, \\quad a = \\bar{y} - b\\bar{x}$$\n\n> [!EXAMPLE] Ví dụ 2: Xu hướng năm năm (đơn vị: nghìn sản phẩm)\n> **Năm 1 đến năm 5 bán được:** 20, 24, 27, 33, 36.\n> **Trung bình:** năm là 3, sản lượng là 28.\n> **Tử số:** (−2)(−8) + (−1)(−4) + 0 + 1 × 5 + 2 × 8 = 41. **Mẫu số:** 4 + 1 + 0 + 1 + 4 = 10.\n> **Độ dốc:** b = 41 chia 10 = 4,1. **Hệ số chặn:** a = 28 − 4,1 × 3 = 15,7.\n> **Dự báo năm 6:** 15,7 + 4,1 × 6 = 40,3 nghìn sản phẩm.\n> **Cẩn thận:** đường thẳng không biết nhà máy có giới hạn công suất hay thị trường sắp bão hòa.\n\nBảng tính có sẵn hàm `SLOPE`, `INTERCEPT` và `FORECAST.LINEAR`. Hãy tính tay một lần để hiểu, sau đó dùng máy.\n\n## 3. Dữ liệu biến đổi theo mùa\n\n**Chỉ số mùa** cho biết một kỳ cao hay thấp hơn mức trung bình bao nhiêu. Chỉ số 1,3 nghĩa là cao hơn 30%. Chỉ số 0,8 nghĩa là thấp hơn 20%. Bốn chỉ số quý cộng lại bằng 4, mười hai chỉ số tháng cộng lại bằng 12.\n\n**Các bước làm:**\n\n1. Tính trung bình của từng quý qua các năm.\n2. Tính trung bình chung của mọi quý.\n3. Chỉ số mùa bằng trung bình của quý chia trung bình chung.\n4. Dự báo cả năm, chia đều cho bốn quý, rồi nhân với chỉ số.\n\n> [!EXAMPLE] Ví dụ 3: Bốn quý của xưởng bánh mứt (đơn vị: tấn)\n> **Năm 1:** 80, 100, 90, 130. Tổng 400. **Năm 2:** 96, 118, 110, 156. Tổng 480.\n> **Trung bình từng quý:** 88, 109, 100, 143. **Trung bình chung:** 440 chia 4 = 110.\n> **Chỉ số mùa:** 0,80, 0,99, 0,91 và 1,30.\n> **Dự báo cả năm 3** là 560 tấn, nên trung bình mỗi quý là 140 tấn.\n> **Dự báo quý 1:** 140 × 0,80 = 112 tấn. **Dự báo quý 4:** 140 × 1,30 = 182 tấn.\n> **Ý nghĩa:** nguyên liệu và người cho quý 4 phải gấp hơn 1,5 lần quý 1. Phải tuyển và đặt hàng từ quý 3.\n\n**Khử mùa vụ** là chia số thực tế cho chỉ số mùa để thấy xu hướng thật. Giả sử tháng 11 có chỉ số 1,0 và tháng 12 có chỉ số 0,5. Số đã khử mùa là 100 chia 1,0 = 100 và 60 chia 0,5 = 120. Đó là câu trả lời cho câu hỏi đầu bài: quán đang bán **tốt hơn** 20%, chỉ là mùa lạnh che mất.\n\n> [!TIP] Góc nhìn Việt Nam\n> Phụ tải điện là ví dụ rõ về mùa vụ và xu hướng cùng lúc. Lúc 13 giờ 50 ngày 24/06/2026, công suất cực đại toàn quốc đạt kỷ lục **58.456 MW**, tăng **13,5%** so với cùng kỳ năm 2025. Đỉnh này do nắng nóng. Nếu dự báo bằng trung bình cả năm, ngành điện sẽ thiếu nguồn đúng những giờ cần nhất. Vì vậy phải dự báo cả **đỉnh**, không chỉ dự báo tổng.\n> Nguồn: [Báo Tiền Phong, tháng 06/2026](https://tienphong.vn/nang-nong-gay-gat-phu-tai-dien-quoc-gia-lap-ky-luc-moi-post1854153.tpo)\n\n## 4. Tết là bài toán riêng\n\nTết theo âm lịch nên rơi vào tháng 1 hoặc tháng 2 dương lịch. Nếu so tháng 1 năm nay với tháng 1 năm trước, bạn có thể so tháng có Tết với tháng không có Tết. Cách làm: xếp dữ liệu theo **số tuần trước Tết** thay vì theo tháng, rồi mới tính chỉ số mùa.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=k5ugyeITdkk",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i02_art3",
      "moduleId": "ops_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Dự báo sai một chút mỗi tuần có nguy hiểm không?",
      "summary": "Dùng hồi quy và tương quan để dự báo nhân quả, rồi đo sai số và kiểm soát dự báo.",
      "contentText": "> Câu hỏi của bài: **suốt năm tuần, dự báo phần lớn thấp hơn thực tế, dù mỗi lần chỉ lệch chút ít. Có cần sửa mô hình không?**\n\nHọc xong bài này, bạn dự báo được bằng một yếu tố nguyên nhân và biết khi nào mô hình không còn đáng tin *(CLO2, CLO3, CLO5)*.\n\n## 1. Dự báo nhân quả bằng hồi quy\n\nChuỗi thời gian chỉ nhìn vào quá khứ của chính nó. **Hồi quy** hỏi: yếu tố nào kéo doanh số đi? Đó có thể là giá, quảng cáo, nhiệt độ, thu nhập hoặc số nhà mới xây.\n\nCông thức giống đường xu hướng ở Bài 2.2, nhưng $x$ bây giờ là yếu tố nguyên nhân chứ không phải thời gian.\n\n> [!EXAMPLE] Ví dụ 1: Quảng cáo và doanh số\n> **Chi quảng cáo x (triệu đồng):** 1, 2, 3, 4, 5. **Doanh số y (trăm sản phẩm):** 12, 14, 19, 20, 25.\n> **Trung bình:** x là 3, y là 18. **Tử số:** 12 + 4 + 0 + 2 + 14 = 32. **Mẫu số:** 10.\n> **Độ dốc:** b = 3,2. **Hệ số chặn:** a = 18 − 3,2 × 3 = 8,4.\n> **Chi 6 triệu đồng:** 8,4 + 3,2 × 6 = 27,6, tức 2.760 sản phẩm.\n> **Đọc kết quả:** trong khoảng đã quan sát, thêm 1 triệu đồng quảng cáo đi cùng thêm 320 sản phẩm.\n> **Giới hạn:** mức 6 đã ra ngoài khoảng 1 đến 5, nên phải dè dặt.\n\n## 2. Tương quan và mức độ phù hợp\n\n**Hệ số tương quan** $r$ nằm từ −1 đến 1, cho biết hai biến đi cùng nhau chặt đến đâu. **Hệ số xác định** $r^2$ cho biết mô hình giải thích được bao nhiêu phần biến động.\n\nVới dữ liệu ở Ví dụ 1, $r$ bằng 0,983 và $r^2$ bằng 0,966. Khoảng 97% biến động của doanh số đi theo chi quảng cáo. **Sai số chuẩn của ước lượng** là 1,1 trăm sản phẩm, cho biết các điểm thường cách đường thẳng bao xa.\n\n**Tương quan không phải nguyên nhân.** Doanh số kem và số vụ đuối nước cùng tăng vào mùa hè. Cả hai do trời nóng, không phải do nhau. Trước khi tin một mô hình, hãy hỏi: cơ chế nào nối hai biến này? Có yếu tố thứ ba không? Năm điểm dữ liệu có đủ không? Với việc thật, hãy dùng ít nhất vài chục điểm.\n\n## 3. Bốn thước đo sai số\n\nSai số bằng số thực tế trừ dự báo.\n\n| Thước đo | Cách tính | Điểm mạnh |\n| :--- | :--- | :--- |\n| MAD | Trung bình của trị tuyệt đối sai số | Dễ hiểu, cùng đơn vị với hàng hóa |\n| MSE | Trung bình của bình phương sai số | Phạt nặng sai số lớn |\n| MAPE | Trung bình của phần trăm sai số | So sánh được giữa các mặt hàng |\n| Độ lệch | Tổng sai số có dấu | Thấy dự báo lệch về một phía |\n\nMAPE không dùng được khi có kỳ bán bằng 0, và rất lớn khi số bán nhỏ.\n\n## 4. Tín hiệu theo dõi\n\n$$\\text{Tín hiệu theo dõi} = \\frac{\\text{Tổng sai số có dấu}}{\\text{MAD}}$$\n\nTín hiệu gần 0 nghĩa là sai số lên xuống bù nhau. Nhiều công ty đặt giới hạn từ −4 đến 4. Vượt giới hạn thì mô hình đang **lệch một phía** và cần sửa.\n\n> [!EXAMPLE] Ví dụ 2: Năm tuần dự báo thấp\n> **Dự báo mỗi tuần:** 100. **Thực tế:** 102, 98, 106, 108, 111.\n> **Sai số:** 2, −2, 6, 8, 11. **Tổng có dấu:** 25. **Tổng trị tuyệt đối:** 29.\n> **MAD:** 29 chia 5 = 5,8. **MSE:** (4 + 4 + 36 + 64 + 121) chia 5 = 45,8.\n> **MAPE:** khoảng 5,4%, nhìn qua thì có vẻ tốt.\n> **Tín hiệu theo dõi:** 25 chia 5,8 = 4,3, vượt giới hạn 4.\n> **Kết luận:** nhu cầu đang tăng mà mô hình không biết. Cần thêm phần xu hướng.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Sai số nhỏ nhưng **cùng chiều** nguy hiểm hơn sai số lớn hơn mà bù nhau, vì thiếu hụt cộng dồn từng tuần.\n\n## 5. Dùng dự báo có trách nhiệm\n\n- **Đưa ra khoảng, không chỉ một con số.** Nói \"từ 90 đến 120, khả năng cao là 105\" giúp người khác chuẩn bị tốt hơn.\n- **Không sửa dự báo cho vừa ý cấp trên.** Chỉ tiêu là điều ta muốn, dự báo là điều ta tin. Hai con số phải tách riêng.\n- **Nối dự báo với công suất.** Dự báo tăng 8% mỗi năm trong 5 năm nghĩa là nhu cầu gấp 1,47 lần. Chương 3 sẽ dùng con số đó để quyết định công suất.\n- **Bảo vệ dữ liệu khách hàng.** Dự báo cần số lượng, hiếm khi cần tên người mua.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lấy dự báo trừ thực tế.** Quy ước thường dùng là thực tế trừ dự báo. Dấu ngược lại làm sai kết luận về độ lệch.\n> **Dùng san bằng số mũ đơn giản cho chuỗi có mùa vụ.** Kết quả luôn chậm một nhịp.\n> **Quên kiểm tra tổng chỉ số mùa.** Bốn quý phải cộng lại bằng 4.\n> **Thấy tương quan cao thì kết luận là nguyên nhân.**\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Dự báo kỳ này là 200, thực tế 220, hệ số san bằng 0,2. Dự báo kỳ tới?\n2. Dự báo cả năm 1.200 sản phẩm, chỉ số mùa quý 2 là 1,15. Dự báo quý 2?\n3. Tổng sai số có dấu là −18, MAD là 6. Tín hiệu theo dõi là bao nhiêu, có vượt giới hạn 4 không?\n\n*Đáp án: (1) 200 + 0,2 × 20 = 204. (2) 300 × 1,15 = 345 sản phẩm. (3) −3, chưa vượt, nhưng dự báo đang cao hơn thực tế.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [LibreTexts, Forecasting (Drane và Faramarzi)](https://biz.libretexts.org/Bookshelves/Management/Introduction_to_Operations_Management/03%3A_Forecasting).\n- [Forecasting: Principles and Practice (Hyndman và Athanasopoulos)](https://otexts.com/fpp3/), sách trực tuyến miễn phí.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i02_fc",
      "moduleId": "ops_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Dự báo nhu cầu (6 thẻ)",
      "summary": "Ghi nhớ trung bình động, san bằng số mũ, chỉ số mùa, hồi quy và sai số.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ops_fc02_1",
            "front": "Vì sao doanh số có thể thấp hơn nhu cầu?",
            "back": "Vì hết hàng. Khách muốn mua nhưng không mua được nên không được ghi lại."
          },
          {
            "id": "ops_fc02_2",
            "front": "Nhu cầu độc lập khác nhu cầu phụ thuộc thế nào?",
            "back": "Nhu cầu độc lập do thị trường quyết định và phải dự báo. Nhu cầu phụ thuộc tính được từ kế hoạch sản xuất."
          },
          {
            "id": "ops_fc02_3",
            "front": "Công thức san bằng số mũ?",
            "back": "Dự báo mới bằng dự báo cũ cộng hệ số nhân với sai số vừa mắc."
          },
          {
            "id": "ops_fc02_4",
            "front": "Chỉ số mùa 1,3 nghĩa là gì?",
            "back": "Kỳ đó cao hơn mức trung bình 30%."
          },
          {
            "id": "ops_fc02_5",
            "front": "MAD là gì?",
            "back": "Trung bình của trị tuyệt đối sai số dự báo, cùng đơn vị với hàng hóa."
          },
          {
            "id": "ops_fc02_6",
            "front": "Tín hiệu theo dõi dùng để làm gì?",
            "back": "Phát hiện dự báo lệch về một phía. Bằng tổng sai số có dấu chia cho MAD."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i02_quiz",
      "moduleId": "ops_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Dự báo nhu cầu (6 câu • 15 phút)",
      "summary": "Kiểm tra trung bình động, san bằng số mũ, mùa vụ, hồi quy và kiểm soát dự báo.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "ops_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Phương pháp hỏi chuyên gia ẩn danh qua nhiều vòng để ý kiến hội tụ là:",
            "options": [
              {
                "id": "a",
                "text": "Khảo sát khách hàng"
              },
              {
                "id": "b",
                "text": "Hồi quy"
              },
              {
                "id": "c",
                "text": "Delphi"
              },
              {
                "id": "d",
                "text": "Trung bình động"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Delphi giấu tên người trả lời để tránh ảnh hưởng của chức vụ, rồi lặp lại nhiều vòng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ops_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Ba tháng gần nhất bán 240, 260 và 280. Trung bình động 3 tháng cho tháng tới là:",
            "options": [
              {
                "id": "a",
                "text": "260"
              },
              {
                "id": "b",
                "text": "280"
              },
              {
                "id": "c",
                "text": "270"
              },
              {
                "id": "d",
                "text": "780"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "(240 + 260 + 280) chia 3 = 260.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ops_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Dự báo tháng này là 500, thực tế là 460, hệ số san bằng là 0,25. Dự báo tháng tới là:",
            "options": [
              {
                "id": "a",
                "text": "510"
              },
              {
                "id": "b",
                "text": "460"
              },
              {
                "id": "c",
                "text": "480"
              },
              {
                "id": "d",
                "text": "490"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "500 + 0,25 × (460 − 500) = 500 − 10 = 490.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ops_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Dự báo cả năm là 2.400 sản phẩm. Chỉ số mùa của quý 4 là 1,25. Dự báo quý 4 là:",
            "options": [
              {
                "id": "a",
                "text": "600"
              },
              {
                "id": "b",
                "text": "750"
              },
              {
                "id": "c",
                "text": "3.000"
              },
              {
                "id": "d",
                "text": "480"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mỗi quý trung bình 2.400 chia 4 = 600. Nhân 1,25 được 750.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ops_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Tín hiệu theo dõi bằng 6 trong khi giới hạn là 4. Điều đó cho thấy:",
            "options": [
              {
                "id": "a",
                "text": "Dự báo rất chính xác"
              },
              {
                "id": "b",
                "text": "Nhu cầu không thay đổi"
              },
              {
                "id": "c",
                "text": "Dự báo liên tục thấp hơn thực tế"
              },
              {
                "id": "d",
                "text": "Dự báo liên tục cao hơn thực tế"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tổng sai số có dấu dương nghĩa là thực tế thường cao hơn dự báo. Mô hình cần sửa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ops_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Giám đốc yêu cầu sửa dự báo từ 900 lên 1.200 để bằng chỉ tiêu. Bạn nên:",
            "options": [
              {
                "id": "a",
                "text": "Sửa theo và không ghi chú"
              },
              {
                "id": "b",
                "text": "Giữ dự báo 900, ghi chỉ tiêu 1.200 riêng và nêu cách rút ngắn khoảng cách"
              },
              {
                "id": "c",
                "text": "Từ chối đưa ra dự báo"
              },
              {
                "id": "d",
                "text": "Lấy trung bình hai số là 1.050"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dự báo là điều có căn cứ để tin, chỉ tiêu là điều mong muốn. Trộn hai số làm sai kế hoạch vật tư và nhân sự.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=KaIPe5pUVbc",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i03_art",
      "moduleId": "ops_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Tiệm may đo có nên mua dây chuyền tự động?",
      "summary": "Phân biệt các loại quá trình sản xuất, chọn quá trình theo sản lượng và thiết kế quá trình dịch vụ.",
      "contentText": "> Câu hỏi của bài: **máy tự động làm mỗi sản phẩm rẻ hơn ba lần. Vì sao nhiều xưởng vẫn không nên mua?**\n\nHọc xong bài này, bạn chọn được loại quá trình phù hợp với sản lượng và mức độ đa dạng của sản phẩm *(CLO1, CLO3)*.\n\n## 1. Các loại quá trình sản xuất\n\n| Loại | Sản lượng | Đa dạng | Ví dụ |\n| :--- | :--- | :--- | :--- |\n| Dự án | Một | Rất cao | Xây cầu, làm phim |\n| Sản xuất lẻ | Thấp | Cao | May đo, xưởng cơ khí |\n| Theo lô | Trung bình | Trung bình | Bánh kẹo, sách in |\n| Dây chuyền | Cao | Thấp | Xe máy, tủ lạnh |\n| Liên tục | Rất cao | Rất thấp | Xi măng, điện, sữa |\n\nCàng xuống cuối bảng, máy càng **chuyên dùng**, chi phí cố định càng cao, chi phí mỗi sản phẩm càng thấp và càng khó đổi mẫu.\n\nHai cách trên có thể kết hợp. **Sản xuất theo yêu cầu hàng loạt** dùng bộ phận chuẩn rồi ghép theo ý khách. Hãng máy tính làm sẵn các bộ phận và chỉ lắp khi có đơn.\n\n## 2. Chọn quá trình bằng con số\n\nSo sánh tổng chi phí của từng phương án theo sản lượng $Q$:\n\n$$TC = F + V \\times Q$$\n\n$F$ là chi phí cố định, $V$ là biến phí mỗi sản phẩm.\n\n> [!EXAMPLE] Ví dụ 1: Máy đa năng hay dây chuyền? (đơn vị: triệu đồng mỗi năm)\n> **Máy đa năng:** chi phí cố định 200, biến phí 0,06 mỗi áo.\n> **Dây chuyền tự động:** chi phí cố định 1.400, biến phí 0,02 mỗi áo.\n> **Điểm hai phương án ngang nhau:** (1.400 − 200) chia (0,06 − 0,02) = 30.000 áo mỗi năm.\n> **Tiệm làm 10.000 áo:** máy đa năng 200 + 600 = 800, dây chuyền 1.400 + 200 = 1.600.\n> **Nhà máy làm 50.000 áo:** máy đa năng 200 + 3.000 = 3.200, dây chuyền 1.400 + 1.000 = 2.400.\n> **Kết luận:** dưới 30.000 áo thì giữ máy đa năng, trên mức đó thì mua dây chuyền.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Biến phí thấp hơn ba lần chỉ có lợi khi sản lượng đủ lớn để chia chi phí cố định. Tiệm may đo còn mất thứ khách trả tiền: sự **linh hoạt**.\n\n## 3. Quá trình dịch vụ\n\nDịch vụ khó vì khách có mặt và nhu cầu mỗi người mỗi khác. Hai câu hỏi giúp phân loại: dịch vụ cần **nhiều lao động** hay nhiều thiết bị, và **cá nhân hóa** cao hay thấp.\n\n| | Cá nhân hóa thấp | Cá nhân hóa cao |\n| :--- | :--- | :--- |\n| Ít lao động | Hãng bay, khách sạn bình dân | Bệnh viện, tiệm sửa xe |\n| Nhiều lao động | Bán lẻ, trường học đại trà | Luật sư, tư vấn, bác sĩ riêng |\n\n**Bảy chiến lược** để phục vụ nhanh mà vẫn giữ chất lượng:\n\n1. **Tách** việc cần gặp khách khỏi việc không cần. Ngân hàng để quầy gặp khách, phần xử lý hồ sơ ở phía sau.\n2. **Tự phục vụ:** khách tự lấy hàng, tự làm thủ tục.\n3. **Trì hoãn:** chỉ tùy biến ở bước cuối, như pha màu sơn tại cửa hàng.\n4. **Tập trung:** giới hạn thực đơn để làm nhanh.\n5. **Mô-đun:** ghép gói dịch vụ từ các phần có sẵn.\n6. **Tự động hóa** bước lặp lại.\n7. **Xếp lịch và đào tạo:** đặt chỗ trước, một người làm được nhiều việc.\n\n> [!EXAMPLE] Ví dụ 2: Thêm máy tự làm thủ tục ở sân bay\n> **Hiện tại:** 4 quầy, mỗi khách 3 phút. Công suất: 4 × 60 chia 3 = 80 khách mỗi giờ.\n> **Giả định** 60% khách dùng máy tự làm thủ tục, 40% vẫn đến quầy.\n> **Quầy phục vụ được 80 khách,** tức tổng số khách có thể lên 80 chia 0,40 = 200 khách mỗi giờ.\n> **Số khách dùng máy:** 200 × 0,60 = 120 mỗi giờ. Mỗi khách mất 1 phút, nên cần 120 chia 60 = 2 máy.\n> **Kết quả:** công suất tăng từ 80 lên 200 mà không thêm quầy.\n> **Điều cần giữ:** một quầy cho người lớn tuổi và người khuyết tật.\n\n## 4. Bản đồ dịch vụ\n\n**Bản đồ dịch vụ** vẽ quy trình trên hai phần, cách nhau bởi **đường tầm nhìn**: phía trên là những gì khách thấy, phía dưới là việc ở hậu trường. Hãy đánh dấu ở mỗi bước chỗ khách có thể chờ, chỗ có thể nhầm và cách chặn lỗi. Ví dụ: máy rút tiền chỉ nhả tiền sau khi khách rút thẻ, nên khách ít quên thẻ.",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=swvGQU6UESg",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i03_art2",
      "moduleId": "ops_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Chạy hết 100% công suất có phải tốt nhất?",
      "summary": "Đo công suất, tính số máy cần mua, chọn thời điểm mở rộng và phân tích hòa vốn.",
      "contentText": "> Câu hỏi của bài: **quản lý khoe máy lúc nào cũng bận 100%. Đó là tin vui hay cảnh báo?**\n\nHọc xong bài này, bạn tính được công suất cần có theo dự báo nhu cầu và tìm được điểm hòa vốn *(CLO1, CLO3)*.\n\n## 1. Ba mức công suất\n\n- **Công suất thiết kế:** đầu ra tối đa trong điều kiện lý tưởng.\n- **Công suất hiệu quả:** mức làm được sau khi trừ bảo trì, đổi ca, đổi mẫu.\n- **Sản lượng thực tế:** phần làm ra thật, sau hỏng máy, thiếu vật tư và phế phẩm.\n\n$$\\text{Mức sử dụng} = \\frac{\\text{Sản lượng thực tế}}{\\text{Công suất thiết kế}}, \\quad \\text{Hiệu suất} = \\frac{\\text{Sản lượng thực tế}}{\\text{Công suất hiệu quả}}$$\n\n> [!EXAMPLE] Ví dụ 1: Đo công suất và tính số máy\n> **Lò bánh** có công suất thiết kế 1.200 ổ mỗi ngày, công suất hiệu quả 1.000, thực tế 850.\n> **Mức sử dụng:** 850 chia 1.200 = 70,8%. **Hiệu suất:** 850 chia 1.000 = 85%.\n> **Bài toán số máy:** nhu cầu 90.000 sản phẩm mỗi năm, mỗi sản phẩm 10 phút máy, thêm 500 giờ đổi mẫu.\n> **Giờ máy cần có:** 90.000 × 10 chia 60 = 15.000. Cộng 500 thành 15.500 giờ.\n> **Giờ của một máy:** 2 ca × 8 giờ × 250 ngày = 4.000. Để dự phòng 20%, còn 3.200 giờ.\n> **Số máy:** 15.500 chia 3.200 = 4,84, làm tròn **lên** 5 máy.\n\n## 2. Vì sao cần dự phòng?\n\nKhách đến không đều và thời gian làm không đều. Khi mức sử dụng tiến gần 100%, hàng chờ tăng rất nhanh. Với một quầy phục vụ và khách đến ngẫu nhiên, số khách trung bình trong hệ thống theo mô hình xếp hàng cơ bản là:\n\n| Mức sử dụng | Số khách trung bình trong hệ thống |\n| :---: | :---: |\n| 50% | 1 |\n| 80% | 4 |\n| 90% | 9 |\n| 95% | 19 |\n\nTừ 80% lên 95%, đầu ra chỉ tăng thêm 19% nhưng số khách phải ở lại tăng gần năm lần. Đó là câu trả lời cho câu hỏi đầu bài: 100% thường là **cảnh báo**. Bệnh viện cần dự phòng nhiều. Nhà máy xi măng chạy đều nên cần ít hơn.\n\n**Phần dự phòng công suất** bằng 1 trừ mức sử dụng. Nhu cầu càng biến động và hậu quả của việc thiếu càng nặng thì dự phòng càng lớn.\n\n## 3. Mở rộng lúc nào?\n\n- **Đi trước nhu cầu:** xây sẵn. Giành được khách, nhưng rủi ro thừa.\n- **Đi sau nhu cầu:** chờ chắc chắn rồi xây. An toàn vốn, nhưng mất khách.\n- **Đi kèm nhu cầu:** thêm từng phần nhỏ. Linh hoạt, nhưng chi phí mỗi phần cao hơn.\n\nTrước khi xây, hãy thử các cách rẻ hơn: sửa điểm nghẽn, thêm ca, thuê ngoài, giảm thời gian đổi mẫu, khuyến khích khách mua giờ thấp điểm.\n\n**Tính theo mốc:** nhu cầu hôm nay 10.000, tăng 8% mỗi năm. Sau 5 năm là 10.000 × 1,08 mũ 5, khoảng 14.700. Nếu công suất hiện tại là 12.000, bạn sẽ thiếu từ năm thứ ba, khi nhu cầu là 12.600. Nếu xây mất 18 tháng thì phải quyết định ngay trong năm thứ nhất.\n\n> [!TIP] Góc nhìn Việt Nam\n> VinFast khánh thành nhà máy Hà Tĩnh ngày 29/06/2025, giai đoạn đầu có công suất khoảng **200.000 xe mỗi năm**, xây trong chưa đầy 7 tháng. Cuối năm 2025, nhà máy Hải Phòng xuất xưởng chiếc xe thứ **200.000 trong năm**. Đây là chiến lược thêm công suất trước khi nhu cầu đến hết. Câu hỏi để thảo luận: nếu nhu cầu chỉ đạt 60% dự báo, chi phí cố định mỗi xe thay đổi thế nào?\n> Nguồn: [Cổng thông tin Hà Tĩnh, tháng 06/2025](https://hatinh.gov.vn/vi/bai-viet/khanh-thanh-nha-may-san-xuat-o-to-dien-vinfast-ha-tinh), [VnEconomy, tháng 12/2025](https://vneconomy.vn/automotive/nha-may-vinfast-hai-phong-can-moc-xuat-xuong-chiec-o-to-dien-thu-200000-nam-2025.htm)\n\n## 4. Phân tích hòa vốn\n\n**Điểm hòa vốn** là sản lượng mà doanh thu vừa bằng tổng chi phí:\n\n$$Q_{BE} = \\frac{F}{P - V}$$\n\n$P$ là giá bán. Phần $P - V$ gọi là **số dư đảm phí**: mỗi sản phẩm góp bao nhiêu để trả chi phí cố định.\n\n> [!EXAMPLE] Ví dụ 2: Bếp ăn công nghiệp hòa vốn khi nào? (đơn vị: nghìn đồng)\n> **Chi phí cố định:** 900.000 mỗi năm. **Giá một suất:** 50. **Biến phí:** 20.\n> **Số dư đảm phí:** 50 − 20 = 30 mỗi suất.\n> **Hòa vốn:** 900.000 chia 30 = 30.000 suất mỗi năm.\n> **Muốn lãi 300.000:** (900.000 + 300.000) chia 30 = 40.000 suất.\n> **Bếp chỉ nấu được 36.000 suất:** hòa vốn được, nhưng chưa đạt mức lãi mong muốn. Phải tăng công suất, tăng giá hoặc giảm biến phí.\n> **Giảm giá còn 45:** hòa vốn tăng lên 900.000 chia 25 = 36.000 suất. Bếp phải chạy hết công suất chỉ để không lỗ.\n\nPhân tích hòa vốn giả định giá và biến phí không đổi, và làm bao nhiêu bán hết bấy nhiêu. Khi thuê thêm nhà xưởng, chi phí cố định nhảy một bậc, và bạn phải tính lại.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=ydvnVw80I_8",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i03_art3",
      "moduleId": "ops_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Xây lớn hay xây nhỏ khi chưa biết tương lai?",
      "summary": "Dùng tiêu chuẩn quyết định, giá trị kỳ vọng, cây quyết định và giá trị hiện tại ròng.",
      "contentText": "> Câu hỏi của bài: **xây nhỏ rồi mở rộng sau có thể đáng giá hơn xây lớn ngay không, dù chi phí mở rộng cao hơn?**\n\nHọc xong bài này, bạn lập được bảng quyết định, vẽ được cây quyết định và so sánh được các phương án đầu tư công suất *(CLO3, CLO5)*.\n\n## 1. Khung của một quyết định\n\nMỗi quyết định có ba phần: các **phương án** ta chọn được, các **trạng thái** ta không kiểm soát được, và **kết quả** của từng cặp.\n\nCó ba tình huống. **Chắc chắn:** biết trước trạng thái, chỉ cần chọn kết quả tốt nhất. **Rủi ro:** biết xác suất. **Không chắc chắn:** không biết cả xác suất.\n\n## 2. Khi không biết xác suất\n\n- **Lạc quan (maximax):** chọn phương án có kết quả tốt nhất cao nhất.\n- **Thận trọng (maximin):** chọn phương án có kết quả xấu nhất ít tệ nhất.\n- **Đồng khả năng (Laplace):** coi các trạng thái như nhau, lấy trung bình.\n- **Hối tiếc nhỏ nhất (minimax regret):** chọn phương án có mức tiếc nuối lớn nhất nhỏ nhất.\n\n> [!EXAMPLE] Ví dụ 1: Ba phương án công suất (lãi, đơn vị: tỷ đồng)\n> **Xây lớn:** thị trường tốt 20, xấu −18. **Xây nhỏ:** tốt 10, xấu −2. **Không xây:** 0 và 0.\n> **Lạc quan:** xây lớn, vì 20 là cao nhất. **Thận trọng:** không xây, vì 0 tốt hơn −2 và −18.\n> **Đồng khả năng:** xây lớn (20 − 18) chia 2 = 1, xây nhỏ (10 − 2) chia 2 = 4. Chọn xây nhỏ.\n> **Mức tiếc lớn nhất:** xây lớn 18, xây nhỏ 10, không xây 20. Chọn xây nhỏ.\n> **Nhận xét:** cùng một bảng, bốn tiêu chuẩn cho ba câu trả lời. Tiêu chuẩn phản ánh thái độ với rủi ro, nên phải chọn trước khi nhìn kết quả.\n\n## 3. Khi biết xác suất\n\n**Giá trị kỳ vọng bằng tiền (EMV)** là trung bình của các kết quả, có trọng số là xác suất.\n\nGiả sử xác suất thị trường tốt là 0,6. Xây lớn: 0,6 × 20 + 0,4 × (−18) = 4,8. Xây nhỏ: 0,6 × 10 + 0,4 × (−2) = 5,2. Không xây: 0. Chọn xây nhỏ.\n\n**Giá trị của thông tin hoàn hảo (EVPI)** là số tiền tối đa nên trả để biết trước tương lai. Nếu biết trước, ta xây lớn khi tốt và không xây khi xấu: 0,6 × 20 + 0,4 × 0 = 12. Trừ đi 5,2 còn **6,8 tỷ đồng**. Một cuộc khảo sát không thể hoàn hảo, nên phải rẻ hơn con số này nhiều.\n\n## 4. Cây quyết định\n\nKhi có nhiều quyết định nối tiếp, hãy vẽ cây. **Ô vuông** là chỗ ta quyết định. **Hình tròn** là chỗ thị trường quyết định. Vẽ từ trái sang phải, tính từ **phải sang trái**: ở hình tròn lấy giá trị kỳ vọng, ở ô vuông lấy nhánh tốt nhất.\n\n> [!EXAMPLE] Ví dụ 2: Xây nhỏ rồi mở rộng (đơn vị: tỷ đồng)\n> **Nhánh 1, xây lớn ngay:** EMV là 4,8 như trên.\n> **Nhánh 2, xây nhỏ.** Sau hai năm, nếu thị trường tốt thì được chọn mở rộng (lãi tổng 14) hoặc giữ nguyên (lãi 10).\n> **Tính từ phải sang trái:** ở ô vuông chọn mở rộng, vì 14 lớn hơn 10.\n> **Nếu thị trường xấu:** giữ nguyên, kết quả −2.\n> **EMV của nhánh 2:** 0,6 × 14 + 0,4 × (−2) = 7,6.\n> **Giá trị của quyền được chờ:** 7,6 − 5,2 = 2,4.\n> **Kết luận:** xây nhỏ và chừa đất để mở rộng, dù 14 vẫn thấp hơn 20 của phương án xây lớn.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Khả năng **đổi ý sau khi biết thêm** có giá trị thật. Muốn có quyền đó, bạn phải chuẩn bị từ đầu: mua đủ đất, làm móng chờ, ký hợp đồng có điều khoản mở rộng.\n\nEMV là trung bình của nhiều lần. Doanh nghiệp chỉ xây một lần, và khoản lỗ 18 tỷ có thể làm phá sản. Vì vậy hãy luôn hỏi thêm: ta chịu được kết quả xấu nhất không?\n\n## 5. Chiến lược đầu tư\n\nĐầu tư công suất tạo dòng tiền nhiều năm, nên cần quy về hiện tại. **Giá trị hiện tại ròng (NPV)** bằng tổng dòng tiền đã chiết khấu trừ vốn bỏ ra. NPV dương thì đáng làm.\n\n$$NPV = \\sum_{t=1}^{n} \\frac{CF_t}{(1+i)^t} - C_0$$\n\n> [!EXAMPLE] Ví dụ 3: Có nên mua máy mới? (đơn vị: tỷ đồng)\n> **Vốn:** 10. **Tiết kiệm mỗi năm:** 4 trong 3 năm. **Bán máy cuối năm 3:** 1.\n> **Lãi suất chiết khấu 12%:** 4 × 2,402 + 1 × 0,712 = 9,61 + 0,71 = 10,32. NPV = 0,32, nên mua.\n> **Lãi suất chiết khấu 15%:** 4 × 2,283 + 1 × 0,658 = 9,13 + 0,66 = 9,79. NPV = −0,21, không nên mua.\n> **Bài học:** quyết định đổi theo lãi suất. Hãy báo cáo cả mức lãi suất làm NPV bằng 0, ở đây là khoảng 14%.\n\n**Ba lựa chọn vốn** thường gặp là mua đứt, thuê và thuê ngoài gia công. Mua đứt rẻ về lâu dài nếu dùng nhiều. Thuê giữ được tiền mặt và dễ đổi công nghệ. Thuê ngoài chuyển rủi ro công suất cho bên khác, nhưng mất một phần kiểm soát chất lượng.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Làm tròn số máy xuống.** 4,1 máy vẫn phải mua 5 máy, hoặc giải thích cách bù phần thiếu.\n> **Nhầm hiệu suất với mức sử dụng.** Hiệu suất chia cho công suất hiệu quả nên luôn cao hơn hoặc bằng mức sử dụng.\n> **Tính cây quyết định từ trái sang phải.** Phải tính ngược từ kết quả cuối.\n> **Cho rằng EMV là số tiền sẽ nhận được.** Đó là trung bình, có khi không kết quả nào bằng nó.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Công suất thiết kế 500, hiệu quả 400, thực tế 360. Tính mức sử dụng và hiệu suất.\n2. Chi phí cố định 240 triệu đồng, giá 80 nghìn đồng, biến phí 50 nghìn đồng. Điểm hòa vốn?\n3. Phương án lãi 30 với xác suất 0,7 và lỗ 20 với xác suất 0,3. EMV là bao nhiêu?\n\n*Đáp án: (1) 72% và 90%. (2) 240.000 chia 30 = 8.000 sản phẩm. (3) 21 − 6 = 15.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [LibreTexts, Strategic Capacity Planning](https://biz.libretexts.org/Bookshelves/Management/Introduction_to_Operations_Management/07%3A_Strategic_Capacity_Planning).\n- [Operations Management (Fanshawe College)](https://ecampusontario.pressbooks.pub/opsmgmt/), chương 5 và 8.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i03_fc",
      "moduleId": "ops_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Hoạch định công suất (6 thẻ)",
      "summary": "Ghi nhớ loại quá trình, mức sử dụng, hòa vốn, EMV và NPV.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ops_fc03_1",
            "front": "Năm loại quá trình sản xuất?",
            "back": "Dự án, sản xuất lẻ, theo lô, dây chuyền và liên tục."
          },
          {
            "id": "ops_fc03_2",
            "front": "Mức sử dụng khác hiệu suất thế nào?",
            "back": "Mức sử dụng chia sản lượng cho công suất thiết kế. Hiệu suất chia cho công suất hiệu quả."
          },
          {
            "id": "ops_fc03_3",
            "front": "Công thức điểm hòa vốn?",
            "back": "Chi phí cố định chia cho hiệu của giá bán và biến phí mỗi sản phẩm."
          },
          {
            "id": "ops_fc03_4",
            "front": "EMV là gì?",
            "back": "Giá trị kỳ vọng bằng tiền, tức trung bình các kết quả có trọng số là xác suất."
          },
          {
            "id": "ops_fc03_5",
            "front": "EVPI cho biết điều gì?",
            "back": "Số tiền tối đa nên trả để có thông tin hoàn hảo về tương lai."
          },
          {
            "id": "ops_fc03_6",
            "front": "Vì sao không nên chạy 100% công suất?",
            "back": "Vì nhu cầu và thời gian làm biến động. Gần 100% thì hàng chờ tăng rất nhanh."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i03_quiz",
      "moduleId": "ops_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Hoạch định công suất (6 câu • 15 phút)",
      "summary": "Kiểm tra loại quá trình, công suất, hòa vốn, quyết định và đầu tư.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "ops_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Loại quá trình có sản lượng rất cao và mức đa dạng rất thấp là:",
            "options": [
              {
                "id": "a",
                "text": "Dự án"
              },
              {
                "id": "b",
                "text": "Sản xuất lẻ"
              },
              {
                "id": "c",
                "text": "Theo lô"
              },
              {
                "id": "d",
                "text": "Liên tục"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Quá trình liên tục như xi măng, điện dùng thiết bị chuyên dùng và gần như không đổi mẫu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ops_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Công suất thiết kế 800, công suất hiệu quả 640, thực tế 576. Hiệu suất là:",
            "options": [
              {
                "id": "a",
                "text": "72%"
              },
              {
                "id": "b",
                "text": "90%"
              },
              {
                "id": "c",
                "text": "80%"
              },
              {
                "id": "d",
                "text": "111%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "576 chia 640 = 90%. Mức sử dụng mới là 576 chia 800 = 72%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ops_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Máy A có chi phí cố định 100 triệu đồng, biến phí 50 nghìn đồng. Máy B có chi phí cố định 260 triệu đồng, biến phí 30 nghìn đồng. Hai máy ngang nhau ở sản lượng:",
            "options": [
              {
                "id": "a",
                "text": "3.200 sản phẩm"
              },
              {
                "id": "b",
                "text": "5.200 sản phẩm"
              },
              {
                "id": "c",
                "text": "8.000 sản phẩm"
              },
              {
                "id": "d",
                "text": "16.000 sản phẩm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "(260 − 100) triệu chia cho (50 − 30) nghìn = 8.000 sản phẩm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ops_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Một phương án lãi 50 với xác suất 0,4 và lỗ 10 với xác suất 0,6. EMV là:",
            "options": [
              {
                "id": "a",
                "text": "14"
              },
              {
                "id": "b",
                "text": "20"
              },
              {
                "id": "c",
                "text": "26"
              },
              {
                "id": "d",
                "text": "40"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "0,4 × 50 − 0,6 × 10 = 20 − 6 = 14.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ops_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Quy tắc maximin phù hợp với người quyết định như thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Lạc quan, thích rủi ro"
              },
              {
                "id": "b",
                "text": "Biết chắc xác suất"
              },
              {
                "id": "c",
                "text": "Chỉ quan tâm lãi cao nhất"
              },
              {
                "id": "d",
                "text": "Thận trọng, muốn tránh kết quả tệ nhất"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Maximin so sánh kết quả xấu nhất của từng phương án và chọn cái ít xấu nhất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ops_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Quầy phục vụ đang bận 95% thời gian, khách đến ngẫu nhiên. Điều dễ xảy ra nhất là:",
            "options": [
              {
                "id": "a",
                "text": "Không có hàng chờ"
              },
              {
                "id": "b",
                "text": "Hàng chờ dài và thay đổi thất thường"
              },
              {
                "id": "c",
                "text": "Nhân viên rảnh phần lớn thời gian"
              },
              {
                "id": "d",
                "text": "Thời gian phục vụ mỗi khách bằng 0"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khi mức sử dụng gần 100%, chỉ một biến động nhỏ cũng tạo ra hàng chờ dài.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=RgCQOpESYes",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i04_art",
      "moduleId": "ops_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Đất rẻ hơn 6%, có nên dời nhà máy?",
      "summary": "Hiểu vai trò của địa điểm, các nhân tố ảnh hưởng, phương pháp cho điểm và phân tích chi phí theo sản lượng.",
      "contentText": "> Câu hỏi của bài: **một khu công nghiệp ở tỉnh khác cho thuê đất rẻ hơn 6%. Bao nhiêu lý do có thể khiến việc dời nhà máy vẫn lỗ?**\n\nHọc xong bài này, bạn so sánh được các địa điểm nhà máy bằng điểm số và bằng chi phí *(CLO1, CLO5)*.\n\n## 1. Thực chất và vai trò của địa điểm\n\nChọn địa điểm là chọn nơi đặt nhà máy, kho hoặc cửa hàng. Quyết định này có ba đặc điểm:\n\n- **Khó đảo ngược.** Dời nhà máy tốn tiền tháo lắp, mất người giỏi và mất khách.\n- **Khóa chi phí trong nhiều năm.** Tiền vận chuyển, tiền lương, tiền thuê đi theo địa điểm.\n- **Ảnh hưởng đến cả doanh thu** nếu khách phải đến tận nơi.\n\nMục tiêu cũng khác nhau. **Nhà máy** thường tìm nơi có tổng chi phí thấp nhất. **Cửa hàng** tìm nơi có doanh thu cao nhất so với chi phí. **Trạm cứu hỏa, bệnh viện** tìm nơi đến được mọi người trong thời gian cho phép.\n\nKhi thiếu chỗ, doanh nghiệp có bốn lựa chọn: mở rộng tại chỗ, thêm cơ sở mới, dời hẳn, hoặc giữ nguyên và thuê ngoài. Đừng bỏ qua lựa chọn cuối.\n\n## 2. Các nhân tố ảnh hưởng\n\n| Cấp | Câu hỏi cần trả lời |\n| :--- | :--- |\n| Quốc gia | Luật, thuế, tỷ giá, ổn định, hiệp định thương mại? |\n| Vùng, tỉnh | Lao động, giao thông, điện nước, gần nguyên liệu hoặc gần thị trường? |\n| Khu đất | Giá, diện tích, nền đất, ngập nước, xử lý chất thải, đường vào? |\n\n**Gần nguyên liệu** khi nguyên liệu nặng, dễ hỏng hoặc hao nhiều khi chế biến, như mía, cá, đá vôi. **Gần thị trường** khi sản phẩm cồng kềnh hoặc cần tươi, như nước giải khát, bánh mì, bê tông trộn sẵn.\n\n**Lương thấp chưa chắc rẻ.** Hãy tính chi phí lao động **mỗi sản phẩm**. Nơi trả 400 nghìn đồng mỗi ngày, mỗi người làm 80 sản phẩm thì tốn 5 nghìn đồng một sản phẩm. Nơi trả 330 nghìn đồng mỗi ngày nhưng chỉ làm 60 sản phẩm thì tốn 5,5 nghìn đồng.\n\n## 3. Phương pháp cho điểm có trọng số\n\nCác bước: liệt kê nhân tố, cho trọng số có tổng bằng 1, chấm từng nơi từ 0 đến 100, nhân rồi cộng, sau đó **thử đổi trọng số**.\n\n> [!EXAMPLE] Ví dụ 1: Hai địa điểm cho xưởng may\n> **Trọng số:** lao động 0,30, vận chuyển 0,25, giá thuê 0,20, điện nước 0,15, môi trường sống 0,10.\n> **Nơi A chấm lần lượt:** 70, 90, 55, 90, 85. **Nơi B:** 85, 70, 80, 60, 70.\n> **Điểm A:** 21 + 22,5 + 11 + 13,5 + 8,5 = 76,5.\n> **Điểm B:** 25,5 + 17,5 + 16 + 9 + 7 = 75,0. Chọn A, nhưng chỉ hơn 1,5 điểm.\n> **Đổi trọng số:** lao động lên 0,40, vận chuyển còn 0,15. A còn 74,5, B lên 76,5.\n> **Kết luận:** kết quả đảo chiều. Hai nơi gần ngang nhau, nên phải đi thực địa và tính chi phí trước khi chọn.\n\nĐây là phương pháp có phần chủ quan. Hãy cho trọng số **trước** khi chấm điểm, để không ai chỉnh trọng số cho hợp với nơi mình thích.\n\n## 4. Phân tích chi phí theo sản lượng\n\nGiống cách chọn quá trình ở Bài 3.1: mỗi nơi có chi phí cố định và biến phí riêng. Nơi rẻ nhất phụ thuộc vào sản lượng.\n\n> [!EXAMPLE] Ví dụ 2: Ba tỉnh, ba cơ cấu chi phí (đơn vị: tỷ đồng, sản lượng Q tính bằng nghìn sản phẩm)\n> **Nơi X:** 3 + 0,075 × Q. **Nơi Y:** 6 + 0,045 × Q. **Nơi Z:** 11 + 0,025 × Q.\n> **X và Y ngang nhau** khi Q = 3 chia 0,03 = 100. **Y và Z ngang nhau** khi Q = 5 chia 0,02 = 250.\n> **Đọc kết quả:** dưới 100 nghìn sản phẩm chọn X, từ 100 đến 250 nghìn chọn Y, trên 250 nghìn chọn Z.\n> **Kế hoạch 200 nghìn sản phẩm:** X tốn 18, Y tốn 15, Z tốn 16. Chọn Y.\n> **Nếu dự báo tăng lên 300 nghìn sau ba năm:** Y tốn 19,5, Z tốn 18,5. Phải cân nhắc Z ngay từ đầu.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo Cushman & Wakefield, giá thuê đất công nghiệp quý 3 năm 2026 ở TP.HCM là **4,99 triệu đồng mỗi m² cho cả kỳ thuê**, Tây Ninh là **4,68 triệu đồng**, thấp hơn khoảng 6%. Tỷ lệ lấp đầy là 85,1% ở TP.HCM và 60,9% ở Tây Ninh. Nơi còn nhiều đất trống thường dễ thương lượng hơn và còn chỗ để mở rộng. Số liệu này theo ranh giới tỉnh sau sáp nhập, nên đừng so trực tiếp với báo cáo cũ.\n> Nguồn: [Cushman & Wakefield, tháng 11/2026](https://www.cushmanwakefield.com/vi-vn/vietnam/news/2026/11/industrial-property-values-in-southern-vietnam)\n\nBây giờ hãy trả lời câu hỏi đầu bài. Với khu đất 20.000 m², chênh lệch 0,31 triệu đồng mỗi m² là 6,2 tỷ đồng cho cả kỳ thuê, có thể kéo dài vài chục năm. Nếu mỗi năm tốn thêm 0,5 tỷ đồng vận chuyển thì chưa đến 13 năm là hết phần tiết kiệm. Đó là chưa tính tuyển người mới, đào tạo và gián đoạn sản xuất. Giá đất chỉ là **một dòng** trong bảng tính.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=cipzCjYhs38",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i04_art2",
      "moduleId": "ops_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Kho hàng có nên nằm giữa bản đồ?",
      "summary": "Dùng phương pháp trọng tâm, bài toán vận tải và mô hình sức hút để chọn kho và điểm dịch vụ.",
      "contentText": "> Câu hỏi của bài: **bạn giao hàng cho bốn thành phố. Đặt kho đúng chính giữa bốn điểm có phải là tốt nhất?**\n\nHọc xong bài này, bạn tìm được vị trí kho theo khối lượng hàng và đánh giá được địa điểm cửa hàng *(CLO1, CLO5)*.\n\n## 1. Phương pháp trọng tâm\n\nPhương pháp này tìm điểm đặt kho để hàng đi quãng đường ngắn, có tính đến **khối lượng**:\n\n$$X = \\frac{\\sum x_i W_i}{\\sum W_i}, \\quad Y = \\frac{\\sum y_i W_i}{\\sum W_i}$$\n\n$x_i, y_i$ là tọa độ của điểm giao thứ $i$, $W_i$ là lượng hàng giao đến đó.\n\n> [!EXAMPLE] Ví dụ 1: Kho cho bốn cửa hàng\n> **Tọa độ và lượng hàng (thùng mỗi tháng):** A (30, 120) nhận 2.000, B (90, 110) nhận 1.000, C (130, 130) nhận 1.000, D (60, 40) nhận 2.000.\n> **Tổng lượng hàng:** 6.000 thùng.\n> **X:** (60.000 + 90.000 + 130.000 + 120.000) chia 6.000 = 66,7.\n> **Y:** (240.000 + 110.000 + 130.000 + 80.000) chia 6.000 = 93,3.\n> **Điểm giữa đơn thuần** của bốn cửa hàng là (77,5, 100).\n> **Nhận xét:** kho lệch về phía A và D, vì hai nơi đó nhận gấp đôi hàng.\n\nĐó là câu trả lời cho câu hỏi đầu bài: kho nên nằm ở **trọng tâm của hàng hóa**, không phải giữa bản đồ. Kết quả chỉ là điểm bắt đầu. Điểm tính ra có thể rơi vào sông, khu dân cư hoặc nơi xe tải bị cấm. Hãy tìm khu đất thật ở gần đó, rồi tính lại theo đường đi thật.\n\n## 2. Bài toán vận tải\n\nKhi đã có nhiều nhà máy và nhiều nơi nhận, thêm một nhà máy mới sẽ làm **cả mạng lưới** thay đổi. Vì vậy phải so sánh tổng chi phí của toàn mạng.\n\n> [!EXAMPLE] Ví dụ 2: Nhà máy thứ hai nên đặt ở đâu? (chi phí vận chuyển, nghìn đồng mỗi kiện)\n> **Nhu cầu:** Hà Nội 300, Đà Nẵng 300, TP.HCM 400 kiện. Mỗi nhà máy làm được 500 kiện.\n> **Nhà máy đang có ở TP.HCM:** đi Hà Nội 30, Đà Nẵng 20, TP.HCM 5.\n> **Phương án Đà Nẵng:** đi Hà Nội 18, Đà Nẵng 4, TP.HCM 20.\n> **Phân bổ tốt nhất:** Đà Nẵng giao 300 tại chỗ và 200 ra Hà Nội. TP.HCM giao 400 tại chỗ và 100 ra Hà Nội. Tổng: 1.200 + 3.600 + 2.000 + 3.000 = 9.800.\n> **Phương án Hà Nội:** đi Hà Nội 4, Đà Nẵng 18, TP.HCM 30.\n> **Phân bổ tốt nhất:** Hà Nội giao 300 tại chỗ và 200 vào Đà Nẵng. TP.HCM giao 400 tại chỗ và 100 ra Đà Nẵng. Tổng: 1.200 + 3.600 + 2.000 + 2.000 = 8.800.\n> **Kết luận:** chọn Hà Nội, rẻ hơn 1.000 nghìn đồng mỗi đợt giao, dù Đà Nẵng nằm giữa.\n\nVới mạng lớn, hãy dùng công cụ Solver của bảng tính: ô cần tìm là số kiện trên mỗi tuyến, mục tiêu là tổng chi phí nhỏ nhất, ràng buộc là công suất và nhu cầu.\n\n## 3. Địa điểm của công ty dịch vụ\n\nCửa hàng, phòng khám, rạp phim sống nhờ **lượng khách đi qua**. Câu hỏi đổi từ \"ở đâu rẻ nhất\" sang \"ở đâu nhiều khách phù hợp nhất\".\n\n| | Nhà máy | Dịch vụ |\n| :--- | :--- | :--- |\n| Trọng tâm | Chi phí | Doanh thu |\n| Dữ liệu chính | Vận chuyển, lương, điện nước | Dân số, thu nhập, lượng người qua lại |\n| Kỹ thuật | Trọng tâm, vận tải, chi phí theo sản lượng | Đếm khách, mô hình sức hút, bản đồ số |\n| Giả định | Khách không quan tâm nơi sản xuất | Khách phải đến hoặc phải được phục vụ tận nơi |\n\n**Mô hình sức hút** cho rằng khách bị hút bởi cửa hàng lớn và ngại đường xa. Sức hút bằng diện tích chia cho bình phương khoảng cách. Xác suất khách chọn một cửa hàng bằng sức hút của nó chia cho tổng sức hút.\n\n> [!EXAMPLE] Ví dụ 3: Siêu thị nhỏ gần nhà hay siêu thị lớn xa hơn?\n> **Siêu thị A:** 400 m², cách khu dân cư 2 km. Sức hút: 400 chia 4 = 100.\n> **Siêu thị B:** 1.800 m², cách 6 km. Sức hút: 1.800 chia 36 = 50.\n> **Xác suất chọn A:** 100 chia 150 = 66,7%. **Chọn B:** 33,3%.\n> **Khu có 3.000 hộ:** khoảng 2.000 hộ đến A.\n> **Giới hạn:** mô hình bỏ qua giá, chỗ đậu xe, giao hàng tận nhà và thói quen. Hãy khảo sát vài chục người để kiểm tra.\n\n**Mạng lưới dịch vụ khẩn cấp** dùng tiêu chí khác: đếm xem bao nhiêu người được đến trong vòng 10 phút. Một điểm phục vụ thêm ở vùng xa có thể kém hiệu quả về tiền nhưng cứu được người.\n\n## 4. Kiểm tra trước khi ký hợp đồng\n\n1. Đi thực địa vào **ít nhất ba thời điểm**: sáng, tối và ngày mưa.\n2. Kiểm tra quy hoạch, giấy tờ đất, phòng cháy và quy định môi trường.\n3. Hỏi ba doanh nghiệp đang ở đó về điện, nước, tuyển người.\n4. Gặp cộng đồng xung quanh nếu cơ sở có tiếng ồn, mùi hoặc xe tải.\n5. Tính phương án **rút lui**: nếu sai, mất bao nhiêu?\n\nChọn nơi có luật môi trường lỏng để tiết kiệm là chuyển chi phí sang người dân ở đó. Cách làm này vừa trái đạo đức vừa rủi ro, vì quy định có thể siết lại trong khi nhà máy còn hoạt động hàng chục năm.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Trọng số không cộng thành 1.** Khi đó điểm tổng không so sánh được.\n> **Lấy trung bình tọa độ mà quên nhân lượng hàng.**\n> **So chi phí của riêng nhà máy mới** trong bài toán vận tải. Phải so tổng chi phí cả mạng lưới.\n> **Dùng tiêu chí của nhà máy cho cửa hàng.** Nơi rẻ nhất thường ít khách nhất.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Nơi M có điểm 80 và 60, trọng số 0,7 và 0,3. Điểm tổng là bao nhiêu?\n2. Hai điểm giao có tọa độ x là 10 và 50, lượng hàng 300 và 100. Tọa độ x của kho?\n3. Nơi P tốn 4 + 0,06 × Q, nơi R tốn 7 + 0,04 × Q (tỷ đồng, nghìn sản phẩm). Ngang nhau ở sản lượng nào?\n\n*Đáp án: (1) 56 + 18 = 74. (2) (3.000 + 5.000) chia 400 = 20. (3) 3 chia 0,02 = 150 nghìn sản phẩm.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Operations Management, mục 9.3: các phương pháp chọn địa điểm](https://ecampusontario.pressbooks.pub/opsmgmt/?p=137).\n- [LibreTexts, Facility Location](https://biz.libretexts.org/Bookshelves/Management/Introduction_to_Operations_Management/08%3A_Facility_Location).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i04_fc",
      "moduleId": "ops_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Xác định địa điểm (6 thẻ)",
      "summary": "Ghi nhớ mục tiêu địa điểm, cho điểm có trọng số, trọng tâm, vận tải và sức hút.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ops_fc04_1",
            "front": "Vì sao quyết định địa điểm quan trọng?",
            "back": "Vì khó đảo ngược và khóa chi phí, doanh thu trong nhiều năm."
          },
          {
            "id": "ops_fc04_2",
            "front": "Khi nào nên đặt nhà máy gần nguyên liệu?",
            "back": "Khi nguyên liệu nặng, dễ hỏng hoặc hao nhiều khi chế biến."
          },
          {
            "id": "ops_fc04_3",
            "front": "Phương pháp cho điểm có trọng số làm thế nào?",
            "back": "Cho trọng số có tổng bằng 1, chấm từng nơi, nhân rồi cộng, sau đó thử đổi trọng số."
          },
          {
            "id": "ops_fc04_4",
            "front": "Phương pháp trọng tâm tính tọa độ thế nào?",
            "back": "Lấy tổng tọa độ nhân lượng hàng, chia cho tổng lượng hàng."
          },
          {
            "id": "ops_fc04_5",
            "front": "Bài toán vận tải so sánh điều gì?",
            "back": "Tổng chi phí vận chuyển của toàn mạng lưới cho từng phương án địa điểm."
          },
          {
            "id": "ops_fc04_6",
            "front": "Mô hình sức hút tính sức hút của cửa hàng thế nào?",
            "back": "Diện tích cửa hàng chia cho bình phương khoảng cách đến khách."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i04_quiz",
      "moduleId": "ops_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Xác định địa điểm (6 câu • 12 phút)",
      "summary": "Kiểm tra nhân tố địa điểm, cho điểm, chi phí theo sản lượng, trọng tâm và địa điểm dịch vụ.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ops_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Nhà máy chế biến mía thường đặt gần:",
            "options": [
              {
                "id": "a",
                "text": "trung tâm thành phố"
              },
              {
                "id": "b",
                "text": "vùng nguyên liệu"
              },
              {
                "id": "c",
                "text": "sân bay"
              },
              {
                "id": "d",
                "text": "trường đại học"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mía nặng, nhanh giảm chất lượng và phần lớn khối lượng bị bỏ đi khi chế biến, nên chở đi xa rất tốn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ops_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Nơi trả lương 360 nghìn đồng mỗi ngày, mỗi người làm 90 sản phẩm. Chi phí lao động mỗi sản phẩm là:",
            "options": [
              {
                "id": "a",
                "text": "3,6 nghìn đồng"
              },
              {
                "id": "b",
                "text": "9 nghìn đồng"
              },
              {
                "id": "c",
                "text": "2,5 nghìn đồng"
              },
              {
                "id": "d",
                "text": "4 nghìn đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "360 chia 90 = 4 nghìn đồng mỗi sản phẩm. Luôn so chi phí trên mỗi sản phẩm, không so tiền lương.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ops_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Hai cửa hàng có tọa độ x là 20 và 80, nhận 100 và 200 thùng. Tọa độ x của kho theo phương pháp trọng tâm là:",
            "options": [
              {
                "id": "a",
                "text": "50"
              },
              {
                "id": "b",
                "text": "40"
              },
              {
                "id": "c",
                "text": "60"
              },
              {
                "id": "d",
                "text": "70"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "(20 × 100 + 80 × 200) chia 300 = 18.000 chia 300 = 60.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ops_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Cửa hàng M rộng 900 m², cách khách 3 km. Cửa hàng N rộng 400 m², cách 2 km. Theo mô hình sức hút, xác suất khách chọn M là:",
            "options": [
              {
                "id": "a",
                "text": "50%"
              },
              {
                "id": "b",
                "text": "69%"
              },
              {
                "id": "c",
                "text": "31%"
              },
              {
                "id": "d",
                "text": "75%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sức hút của M là 900 chia 9 = 100, của N là 400 chia 4 = 100. Hai nơi bằng nhau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ops_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Hai địa điểm có tổng điểm 76,5 và 75,0. Việc nên làm tiếp theo là:",
            "options": [
              {
                "id": "a",
                "text": "Chọn ngay nơi 76,5 điểm"
              },
              {
                "id": "b",
                "text": "Chọn ngay nơi 75,0 điểm"
              },
              {
                "id": "c",
                "text": "Bỏ cả hai nơi"
              },
              {
                "id": "d",
                "text": "Thử đổi trọng số và kiểm tra thực địa"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chênh lệch quá nhỏ so với phần chủ quan của phương pháp. Cần kiểm tra độ nhạy và thực tế.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ops_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Một tỉnh có giá thuê thấp nhưng chưa có trạm xử lý nước thải phù hợp. Cách làm có trách nhiệm là:",
            "options": [
              {
                "id": "a",
                "text": "Thuê ngay và xả thải vào ban đêm"
              },
              {
                "id": "b",
                "text": "Tính chi phí tự xử lý đạt chuẩn vào phương án rồi mới so sánh"
              },
              {
                "id": "c",
                "text": "Bỏ mục môi trường khỏi báo cáo"
              },
              {
                "id": "d",
                "text": "Chờ có người khiếu nại rồi xử lý"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tuân thủ môi trường là điều kiện bắt buộc. Chi phí này phải nằm trong bảng so sánh ngay từ đầu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i04_assign",
      "moduleId": "ops_m04",
      "itemType": "ASSIGNMENT",
      "title": "Bài Thảo luận nhóm (30%): Quan sát một cơ sở thật",
      "summary": "Đo một quy trình thật, dự báo nhu cầu, tính công suất và chấm điểm địa điểm, chấm theo rubric thảo luận của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung, phép tính và lập luận phải do bạn làm. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nNhóm 3 đến 5 người chọn **một cơ sở có thật** gần bạn: quán ăn, căng tin, tiệm giặt, phòng khám, cửa hàng hoặc xưởng nhỏ. Quan sát, đo đạc rồi thảo luận để trả lời: **nên thay đổi quy trình, công suất hay địa điểm trước?** *(CLO1, CLO2, CLO3, CLO5)*.\n\n**Biên bản thảo luận gồm năm phần:**\n\n1. **Quy trình hiện tại:** sơ đồ các bước, thời gian từng bước đo ít nhất 5 lần, điểm nghẽn.\n2. **Dự báo:** nhu cầu của ít nhất 6 kỳ, một phương pháp dự báo và sai số MAD.\n3. **Công suất:** mức sử dụng hiện tại và số người hoặc máy cần có theo dự báo.\n4. **Địa điểm:** chấm điểm nơi hiện tại và một nơi khác, có thử đổi trọng số.\n5. **Ý kiến của từng thành viên:** mỗi người nêu một đề xuất, một ý phản biện, và nhóm quyết định vì sao.\n\n**Trước khi nộp, hãy tự kiểm tra:** đã xin phép chủ cơ sở chưa, số nào đo thật và số nào giả định, có tên hoặc hình người khác trong bài không.\n\n**Cách nộp:** dán đường dẫn biên bản và bảng tính (cho phép xem), kèm tóm tắt 200 chữ.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Chuyên cần",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Mọi thành viên có mặt ở các buổi quan sát và thảo luận, làm đủ phần việc và đúng hạn."
          },
          {
            "criterion": "Thái độ tham gia",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Chủ động nhận việc, lắng nghe và tôn trọng ý kiến khác."
          },
          {
            "criterion": "Kỹ năng thảo luận",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Nêu ý kiến có số liệu, phản biện đúng trọng tâm và giúp nhóm đi đến quyết định có lý do."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Sơ đồ, dự báo, công suất và bảng chấm điểm đúng cách tính, đề xuất khả thi."
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=isu6MG3v0-s",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i05_art",
      "moduleId": "ops_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Làm sao để cứ hơn 80 giây lại ra một chiếc xe?",
      "summary": "Hiểu các kiểu bố trí mặt bằng, vận chuyển nguyên vật liệu và cân bằng dây chuyền sản xuất.",
      "contentText": "> Câu hỏi của bài: **lắp một chiếc ô tô cần rất nhiều giờ công. Vì sao một nhà máy vẫn có thể xuất xưởng một chiếc sau hơn 80 giây?**\n\nHọc xong bài này, bạn chọn được kiểu bố trí mặt bằng và cân bằng được một dây chuyền đơn giản *(CLO1, CLO5)*.\n\n## 1. Vận chuyển nguyên vật liệu\n\nDi chuyển vật liệu tốn tiền, tốn thời gian và làm hỏng hàng, nhưng **không** làm sản phẩm tốt hơn. Vì vậy mục tiêu của mọi mặt bằng là di chuyển ít hơn và an toàn hơn.\n\n**Nguyên tắc:**\n\n- Đi đường ngắn, một chiều, không cắt ngang nhau.\n- Chuyển theo lượng hợp lý, tránh chạy xe rỗng.\n- Dùng trọng lực và băng tải khi luồng đi cố định.\n- Tách lối đi của người và của xe nâng.\n- Để vật nặng ở tầm từ đầu gối đến vai.\n\n| Thiết bị | Hợp với |\n| :--- | :--- |\n| Băng tải | Đường cố định, lượng lớn |\n| Xe nâng, xe đẩy | Đường thay đổi, lượng vừa |\n| Cầu trục | Vật rất nặng trong một khu |\n| Xe tự hành (AGV) | Đường lặp lại nhưng cần đổi được |\n\n## 2. Các kiểu bố trí mặt bằng\n\n- **Theo sản phẩm:** máy xếp theo thứ tự các bước, như dây chuyền lắp xe. Nhanh, rẻ mỗi sản phẩm, nhưng khó đổi mẫu và một chỗ hỏng làm dừng cả dây.\n- **Theo quá trình:** máy cùng loại đặt cùng khu, như bệnh viện có khoa chụp, khoa xét nghiệm. Linh hoạt, nhưng đi lại nhiều và phải chờ.\n- **Vị trí cố định:** sản phẩm đứng yên, người và máy đến với nó, như đóng tàu, xây nhà.\n- **Theo ô (tế bào):** nhóm máy khác nhau cho một họ sản phẩm giống nhau, thường xếp hình chữ U để một người coi được nhiều máy.\n- **Kết hợp:** nhiều nhà máy dùng cả hai, ví dụ gia công theo quá trình, lắp ráp theo sản phẩm.\n- **Bán lẻ, kho và văn phòng** có quy tắc riêng, học ở Bài 5.2.\n\n## 3. Phân tích bố trí theo sản phẩm\n\nTrên dây chuyền, công việc được chia cho các **trạm**. Mục tiêu là các trạm bận gần bằng nhau. Các bước:\n\n1. Liệt kê công việc, thời gian và **việc nào phải làm trước**.\n2. Tính **thời gian chu kỳ:** thời gian làm việc trong ngày chia cho nhu cầu mỗi ngày.\n3. Tính **số trạm ít nhất:** tổng thời gian công việc chia thời gian chu kỳ, làm tròn lên.\n4. Xếp việc vào trạm. Ưu tiên việc dài nhất trong số các việc đã đủ điều kiện và còn vừa trạm.\n5. Tính hiệu suất và cải tiến.\n\n$$\\text{Hiệu suất dây chuyền} = \\frac{\\text{Tổng thời gian công việc}}{\\text{Số trạm} \\times \\text{Thời gian chu kỳ}}$$\n\n> [!EXAMPLE] Ví dụ 1: Dây chuyền lắp quạt điện\n> **Ca làm 8 giờ** = 28.800 giây, cần 480 quạt. Thời gian chu kỳ: 60 giây.\n> **Công việc (giây):** A 40, B 30 (sau A), C 20 (sau A), D 35 (sau B), E 25 (sau C), F 30 (sau D và E). Tổng 180.\n> **Số trạm ít nhất:** 180 chia 60 = 3.\n> **Xếp việc:** trạm 1 gồm A và C (60), trạm 2 gồm B và E (55), trạm 3 là D (35), trạm 4 là F (30).\n> **Kết quả:** 4 trạm. Hiệu suất: 180 chia (4 × 60) = 75%.\n> **Lý do không đạt 3 trạm:** D và F cộng lại là 65 giây, vượt 5 giây.\n\n> [!EXAMPLE] Ví dụ 2: Cải tiến 5 giây, bớt được một trạm\n> **Nhóm kỹ thuật** làm đồ gá để việc D giảm từ 35 xuống 30 giây.\n> **Xếp lại:** trạm 1 gồm A và C (60), trạm 2 gồm B và D (60), trạm 3 gồm E và F (55).\n> **Hiệu suất mới:** 175 chia (3 × 60) = 97,2%.\n> **Người thứ tư** được chuyển sang việc kiểm tra và thay ca nghỉ, không phải cho nghỉ việc.\n> **Cảnh báo:** trạm chạy đúng 60 giây không còn dự phòng. Hãy để người thay thế và nút dừng dây chuyền khi có lỗi.\n\nĐây là câu trả lời cho câu hỏi đầu bài. Nhiều xe được làm **cùng lúc** ở nhiều trạm. Nhịp ra xe bằng thời gian của trạm chậm nhất, không bằng tổng thời gian làm một chiếc.\n\n> [!TIP] Góc nhìn Việt Nam\n> Ngày 14/12/2025, nhà máy VinFast Hải Phòng lập kỷ lục **1.062 xe trong một ngày**, gần 43 xe mỗi giờ theo bài báo. Lấy 3.600 giây chia 43, nhịp ra xe là khoảng **84 giây mỗi chiếc**. Con số đó là nhịp của cả nhà máy, có thể gồm nhiều dây chuyền, nên không có nghĩa mỗi xe chỉ mất 84 giây để lắp.\n> Nguồn: [VnEconomy, tháng 12/2025](https://vneconomy.vn/automotive/nha-may-vinfast-hai-phong-can-moc-xuat-xuong-chiec-o-to-dien-thu-200000-nam-2025.htm)\n\n## 4. Con người trên dây chuyền\n\nLặp một thao tác hàng nghìn lần dễ gây đau cơ khớp và chán việc. Các cách giảm: đổi vị trí theo giờ, cho người làm nhiều kỹ năng, chỉnh bàn đúng tầm và cho quyền dừng dây khi thấy lỗi. Dây chuyền cân bằng trên giấy nhưng làm người bị thương thì vẫn là dây chuyền hỏng.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=OiPhiwuHt0c",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i05_art2",
      "moduleId": "ops_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Vì sao siêu thị hay để sữa ở cuối cửa hàng?",
      "summary": "Bố trí theo quá trình gián đoạn, kho hàng, bán lẻ và văn phòng.",
      "contentText": "> Câu hỏi của bài: **ở kho, hàng bán chạy được đặt gần cửa. Vì sao ở siêu thị, món nhiều người mua lại hay nằm tận bên trong?**\n\nHọc xong bài này, bạn sắp xếp được các phòng ban để giảm quãng đường và giải thích được cách bố trí kho, cửa hàng *(CLO1, CLO5)*.\n\n## 1. Bố trí theo quá trình gián đoạn\n\nXưởng sản xuất lẻ, bệnh viện và trường học có nhiều loại việc, mỗi loại đi một đường khác nhau. Không thể xếp máy theo một thứ tự chung. Cách làm là đặt những bộ phận **trao đổi nhiều nhất** ở gần nhau.\n\n$$\\text{Tổng quãng đường} = \\sum_{i,j} F_{ij} \\times D_{ij}$$\n\n$F_{ij}$ là số chuyến giữa hai bộ phận, $D_{ij}$ là khoảng cách giữa chúng. Nếu chi phí mỗi mét khác nhau, hãy nhân thêm chi phí.\n\n**Các bước:**\n\n1. Lập bảng số chuyến giữa từng cặp bộ phận trong một tuần thường.\n2. Vẽ các vị trí có thể đặt và khoảng cách.\n3. Đặt thử, tính tổng quãng đường.\n4. Đổi chỗ từng cặp, giữ cách nào làm tổng giảm.\n5. Kiểm tra ràng buộc: tiếng ồn, vệ sinh, thoát hiểm, tường chịu lực.\n\n> [!EXAMPLE] Ví dụ 1: Bốn phòng của một phòng khám\n> **Bốn phòng xếp hàng ngang,** hai phòng cạnh nhau cách 10 m.\n> **Số chuyến mỗi ngày:** A–B 30, A–C 80, A–D 20, B–C 10, B–D 60, C–D 40.\n> **Thứ tự hiện tại A, B, C, D:** 300 + 1.600 + 600 + 100 + 1.200 + 400 = 4.200 m.\n> **Thứ tự B, D, C, A:** cặp nhiều chuyến nhất là A–C và B–D đều nằm cạnh nhau.\n> **Tổng mới:** 900 + 800 + 400 + 200 + 600 + 400 = 3.300 m, giảm 21,4%.\n> **Cả năm 300 ngày:** bớt 270 km đi bộ cho nhân viên và người bệnh.\n\nVới 4 phòng có 24 cách xếp, thử hết được. Với 10 phòng có hơn 3,6 triệu cách, phải dùng phần mềm hoặc cách tìm gần đúng.\n\n**Bảng quan hệ gần gũi** dùng khi khó đo bằng số chuyến. Mỗi cặp được chấm từ \"bắt buộc gần\" đến \"không được gần\". Ví dụ: phòng cấp cứu bắt buộc gần phòng chụp, bếp ăn không được gần kho hóa chất.\n\n## 2. Ô sản xuất\n\nNếu trong xưởng có nhóm sản phẩm đi cùng một đường, hãy tách chúng ra thành một **ô**. Lợi ích là ít di chuyển, ít hàng dở dang, dễ thấy lỗi. Điều kiện là nhóm sản phẩm đủ lớn và ổn định. Một chi tiết trước đây đi 200 m qua bốn khu và chờ ở mỗi khu có thể xong trong một ô rộng vài mét.\n\n## 3. Kho hàng\n\nTrong kho, phần lớn thời gian của người lấy hàng là **đi bộ**. Quy tắc cơ bản: hàng lấy nhiều lần nhất đặt gần cửa nhất. Chú ý đếm **số lần lấy**, không đếm số lượng hay giá trị.\n\n> [!EXAMPLE] Ví dụ 2: Đổi chỗ ba nhóm hàng trong kho\n> **Số lần lấy mỗi ngày:** nhóm 1 là 500, nhóm 2 là 100, nhóm 3 là 50.\n> **Ba khu cách cửa** 10 m, 30 m và 50 m.\n> **Đặt ngược** (nhóm 1 ở xa nhất): 500 × 50 + 100 × 30 + 50 × 10 = 28.500 m mỗi ngày.\n> **Đặt đúng** (nhóm 1 gần nhất): 500 × 10 + 100 × 30 + 50 × 50 = 10.500 m mỗi ngày.\n> **Tiết kiệm:** 18.000 m, tức 63%, mà không mua thêm thiết bị.\n> **Cả hai cách** tính một chiều. Tính cả lượt về thì con số gấp đôi, tỷ lệ tiết kiệm không đổi.\n\nHai cách khác giúp kho nhanh hơn. **Chuyển tải thẳng** đưa hàng từ xe nhập sang xe xuất mà không cất vào kệ. **Vị trí ngẫu nhiên có quản lý** cho phép để hàng vào ô trống bất kỳ, miễn là hệ thống ghi lại đúng chỗ.\n\n## 4. Cửa hàng bán lẻ\n\nCửa hàng muốn khách **thấy nhiều hàng hơn**. Vì vậy siêu thị thường để món thiết yếu như sữa ở phía trong, để hàng mua ngẫu hứng ở quầy tính tiền và đầu kệ. Đó là câu trả lời cho câu hỏi đầu bài: kho tối thiểu quãng đường, còn cửa hàng tối đa lượng hàng khách nhìn thấy. Một lý do khác rất thực tế là tủ lạnh sữa cần đặt sát khu lạnh phía sau.\n\nCách làm này có giới hạn. Người lớn tuổi và người khuyết tật cần lối đi rộng và chỗ nghỉ. Nếu khách khó chịu, họ sẽ mua trực tuyến.\n\n**Không gian dịch vụ** gồm ba phần: điều kiện xung quanh (ánh sáng, tiếng ồn, mùi), cách bày trí và công năng, biển báo và biểu tượng.\n\n## 5. Văn phòng\n\nVăn phòng cần dòng thông tin chứ không phải dòng vật liệu. Không gian mở giúp trao đổi nhanh nhưng ồn. Cách thường dùng là chia vùng: khu làm việc nhóm, khu yên tĩnh, phòng họp nhỏ và phòng gọi điện.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Tính thời gian chu kỳ bằng tổng thời gian công việc.** Thời gian chu kỳ bằng thời gian có sẵn chia cho nhu cầu.\n> **Xếp việc sai thứ tự trước sau** để cho vừa trạm.\n> **Làm tròn số trạm xuống.** 3,1 trạm thì cần ít nhất 4.\n> **Đặt hàng có giá trị cao gần cửa kho.** Tiêu chí là số lần lấy, còn hàng giá trị cao cần chỗ an toàn.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Ngày làm 27.000 giây, cần 300 sản phẩm, tổng thời gian công việc 315 giây. Tính thời gian chu kỳ và số trạm ít nhất.\n2. Dây chuyền đó dùng 4 trạm. Hiệu suất là bao nhiêu?\n3. Hai phòng trao đổi 40 chuyến, cách nhau 30 m. Dời lại còn 10 m thì mỗi ngày bớt bao nhiêu mét?\n\n*Đáp án: (1) 90 giây, 3,5 làm tròn lên 4 trạm. (2) 315 chia 360 = 87,5%. (3) 40 × 20 = 800 m.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [LibreTexts, Process Design](https://biz.libretexts.org/Bookshelves/Management/Introduction_to_Operations_Management/06%3A_Process_Design).\n- [Operations Management (Fanshawe College)](https://ecampusontario.pressbooks.pub/opsmgmt/), chương về bố trí mặt bằng.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i05_fc",
      "moduleId": "ops_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Bố trí mặt bằng (6 thẻ)",
      "summary": "Ghi nhớ các kiểu bố trí, thời gian chu kỳ, số trạm, hiệu suất và quy tắc xếp kho.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ops_fc05_1",
            "front": "Bố trí theo sản phẩm khác theo quá trình thế nào?",
            "back": "Theo sản phẩm xếp máy theo thứ tự bước làm. Theo quá trình gom máy cùng loại vào một khu."
          },
          {
            "id": "ops_fc05_2",
            "front": "Thời gian chu kỳ tính thế nào?",
            "back": "Thời gian làm việc có sẵn mỗi ngày chia cho nhu cầu mỗi ngày."
          },
          {
            "id": "ops_fc05_3",
            "front": "Số trạm ít nhất tính thế nào?",
            "back": "Tổng thời gian công việc chia thời gian chu kỳ, làm tròn lên."
          },
          {
            "id": "ops_fc05_4",
            "front": "Hiệu suất dây chuyền tính thế nào?",
            "back": "Tổng thời gian công việc chia cho tích của số trạm và thời gian chu kỳ."
          },
          {
            "id": "ops_fc05_5",
            "front": "Trong kho, hàng nào nên đặt gần cửa nhất?",
            "back": "Hàng có số lần lấy nhiều nhất, không phải hàng đắt nhất."
          },
          {
            "id": "ops_fc05_6",
            "front": "Bố trí theo ô có lợi gì?",
            "back": "Ít di chuyển, ít hàng dở dang, dễ thấy lỗi và một người coi được nhiều máy."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i05_quiz",
      "moduleId": "ops_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Bố trí mặt bằng (6 câu • 12 phút)",
      "summary": "Kiểm tra kiểu bố trí, cân bằng dây chuyền, quãng đường và xếp kho.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ops_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Đóng một con tàu lớn thường dùng kiểu bố trí nào?",
            "options": [
              {
                "id": "a",
                "text": "Theo sản phẩm"
              },
              {
                "id": "b",
                "text": "Theo quá trình"
              },
              {
                "id": "c",
                "text": "Theo ô"
              },
              {
                "id": "d",
                "text": "Vị trí cố định"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Con tàu quá lớn để di chuyển, nên người, máy và vật liệu phải đến với nó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ops_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi ngày làm 25.200 giây và cần 420 sản phẩm. Thời gian chu kỳ là:",
            "options": [
              {
                "id": "a",
                "text": "60 giây"
              },
              {
                "id": "b",
                "text": "42 giây"
              },
              {
                "id": "c",
                "text": "70 giây"
              },
              {
                "id": "d",
                "text": "168 giây"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "25.200 chia 420 = 60 giây mỗi sản phẩm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ops_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Tổng thời gian công việc là 260 giây, thời gian chu kỳ 50 giây, dùng 6 trạm. Hiệu suất dây chuyền gần nhất với:",
            "options": [
              {
                "id": "a",
                "text": "52%"
              },
              {
                "id": "b",
                "text": "87%"
              },
              {
                "id": "c",
                "text": "96%"
              },
              {
                "id": "d",
                "text": "115%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "260 chia (6 × 50) = 260 chia 300 = 86,7%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ops_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm hàng X được lấy 300 lần mỗi ngày, nhóm Y 100 lần. Khu gần cách cửa 10 m, khu xa 40 m. Cách đặt tốt nhất có tổng quãng đường một chiều là:",
            "options": [
              {
                "id": "a",
                "text": "13.000 m"
              },
              {
                "id": "b",
                "text": "16.000 m"
              },
              {
                "id": "c",
                "text": "7.000 m"
              },
              {
                "id": "d",
                "text": "20.000 m"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "X ở gần: 300 × 10 + 100 × 40 = 3.000 + 4.000 = 7.000 m.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ops_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nhà máy có thể ra một sản phẩm mỗi phút dù mỗi sản phẩm cần 3 giờ công?",
            "options": [
              {
                "id": "a",
                "text": "Vì công nhân làm nhanh gấp 180 lần"
              },
              {
                "id": "b",
                "text": "Vì số liệu chắc chắn sai"
              },
              {
                "id": "c",
                "text": "Vì nhiều sản phẩm được làm cùng lúc ở nhiều trạm"
              },
              {
                "id": "d",
                "text": "Vì bỏ qua khâu kiểm tra"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nhịp ra sản phẩm do trạm chậm nhất quyết định. Tổng giờ công được chia cho nhiều trạm chạy song song.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ops_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Để dây chuyền cân bằng hơn, quản lý muốn bỏ nút dừng khẩn cấp ở hai trạm. Bạn nên:",
            "options": [
              {
                "id": "a",
                "text": "Đồng ý vì hiệu suất tăng"
              },
              {
                "id": "b",
                "text": "Chỉ bỏ ở ca đêm"
              },
              {
                "id": "c",
                "text": "Đồng ý nếu công nhân không phản đối"
              },
              {
                "id": "d",
                "text": "Giữ nút dừng và tìm cách giảm thời gian thao tác khác"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "An toàn lao động là yêu cầu bắt buộc. Cân bằng dây chuyền phải làm bằng cải tiến thao tác và phân việc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=AYpjPWmlyHM",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i06_art",
      "moduleId": "ops_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Kho đầy hàng, vì sao vẫn thiếu hàng?",
      "summary": "Hiểu chi phí tồn kho, hai hệ thống kiểm soát, phân loại ABC và mô hình EOQ.",
      "contentText": "> Câu hỏi của bài: **kho đã chật mà tuần nào khách cũng hỏi món đang hết. Vấn đề nằm ở số lượng hay ở cách quản lý?**\n\nHọc xong bài này, bạn phân loại được hàng tồn kho và tính được lượng đặt hàng kinh tế *(CLO1, CLO5)*.\n\n## 1. Tồn kho để làm gì, tốn những gì?\n\nTồn kho giúp đáp ứng nhu cầu lên xuống, tránh dừng sản xuất, mua được giá tốt và chống biến động giá. Cái giá phải trả gồm bốn loại chi phí:\n\n- **Chi phí mua hàng:** giá mua nhân số lượng.\n- **Chi phí đặt hàng** (hoặc chi phí chuẩn bị máy nếu tự làm): phí mỗi lần đặt, nhận, kiểm tra. Ký hiệu $S$.\n- **Chi phí tồn trữ:** vốn bị giữ, kho bãi, bảo hiểm, hư hỏng, lỗi mốt. Ký hiệu $H$, tính cho một đơn vị trong một năm.\n- **Chi phí thiếu hàng:** mất doanh thu, mất khách, dừng dây chuyền. Khó đo nhưng thường lớn nhất.\n\nĐặt hàng nhiều lần với lượng nhỏ thì tốn chi phí đặt. Đặt ít lần với lượng lớn thì tốn chi phí tồn trữ. Bài toán là tìm điểm cân bằng.\n\n## 2. Hai hệ thống kiểm soát\n\n| | Xem lại liên tục | Xem lại định kỳ |\n| :--- | :--- | :--- |\n| Khi nào đặt | Khi tồn kho chạm điểm đặt hàng | Vào ngày cố định, ví dụ thứ Hai |\n| Đặt bao nhiêu | Lượng cố định | Đủ để đầy đến mức mục tiêu |\n| Ưu điểm | Ít rủi ro thiếu, tồn kho an toàn thấp | Dễ gom đơn, ít công theo dõi |\n| Hợp với | Hàng quan trọng, có mã vạch | Hàng rẻ, nhiều món cùng nhà cung cấp |\n\n## 3. Phân loại ABC\n\nKhông phải món nào cũng đáng được theo dõi như nhau. **Phân loại ABC** xếp hàng theo **giá trị sử dụng hằng năm**, bằng nhu cầu năm nhân đơn giá.\n\n> [!EXAMPLE] Ví dụ 1: Phân loại 10 món (đơn vị: triệu đồng mỗi năm)\n> **Tổng giá trị sử dụng:** 1.000.\n> **Nhóm A:** 2 món, tổng 750, tức 20% số món chiếm 75% giá trị. Kiểm đếm hằng tuần, dự báo kỹ, làm việc sát với nhà cung cấp.\n> **Nhóm B:** 3 món, tổng 180, tức 18% giá trị. Kiểm hằng tháng.\n> **Nhóm C:** 5 món, tổng 70, tức 7% giá trị. Kiểm mỗi quý, đặt lượng lớn cho đỡ công.\n> **Ngoại lệ:** một con ốc rẻ thuộc nhóm C nhưng thiếu là dừng máy thì phải theo dõi như nhóm A.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Kho đầy những món nhóm C bán chậm, trong khi món nhóm A lại không được theo dõi. Vấn đề là **cơ cấu**, không phải tổng số lượng.\n\n**Kiểm kê theo chu kỳ** là đếm mỗi ngày một ít món thay vì đóng cửa đếm cả kho cuối năm. Nhờ vậy số liệu luôn gần đúng và sai sót được tìm ra sớm.\n\n## 4. Lượng đặt hàng kinh tế (EOQ)\n\nĐây là mô hình cơ bản của hệ thống xem lại liên tục. **Giả định:** nhu cầu đều và biết trước, thời gian giao hàng cố định, nhận đủ một lần, không giảm giá, không thiếu hàng.\n\n$$TC = \\frac{D}{Q} S + \\frac{Q}{2} H, \\quad Q^* = \\sqrt{\\frac{2DS}{H}}$$\n\n$D$ là nhu cầu cả năm, $Q$ là lượng mỗi lần đặt. Tại $Q^*$, chi phí đặt hàng bằng chi phí tồn trữ.\n\n> [!EXAMPLE] Ví dụ 2: Cửa hàng đặt bao nhiêu mỗi lần? (chi phí tính bằng nghìn đồng)\n> **Dữ liệu:** nhu cầu 1.000 cái mỗi năm, chi phí mỗi lần đặt 100, chi phí tồn trữ 20 mỗi cái mỗi năm.\n> **EOQ:** căn bậc hai của (2 × 1.000 × 100 chia 20) = căn bậc hai của 10.000 = 100 cái.\n> **Số lần đặt:** 10 lần mỗi năm. **Chi phí:** đặt 1.000 cộng tồn trữ 1.000 = 2.000.\n> **Nếu đặt 150 cái:** đặt 666,7 cộng tồn trữ 1.500 = 2.166,7, chỉ tăng 8,3%.\n> **Ý nghĩa:** đặt lệch 50% chỉ tốn thêm khoảng 8%. Hãy làm tròn theo thùng, theo xe mà không lo.\n\nTính bền này rất hữu ích: ước lượng chi phí chỉ cần gần đúng. Ngược lại, muốn đặt lượng nhỏ mà vẫn rẻ thì phải **giảm chi phí mỗi lần đặt**, ví dụ bằng đặt hàng tự động.\n\n> [!TIP] Góc nhìn Việt Nam\n> Ngày 30/09/2026, Thế Giới Di Động có hàng tồn kho **35.054 tỷ đồng**, tăng 7.787 tỷ so với đầu năm. Dự phòng giảm giá là 776 tỷ đồng, so với 609 tỷ cuối năm 2025. Chuỗi bán lẻ tăng hàng trước mùa mua sắm cuối năm là hợp lý. Khoản dự phòng nhắc rằng điện thoại để lâu sẽ mất giá, đó cũng là một phần của chi phí tồn trữ.\n> Nguồn: [Việt Báo, tháng 11/2026](https://vietbao.vn/buc-tranh-tai-san-hon-107000-ty-dong-cua-the-gioi-di-dong-co-gi-dang-chu-y-613623.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=kdTzkWhwmK8",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i06_art2",
      "moduleId": "ops_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Mua nhiều được giảm giá, có nên mua?",
      "summary": "Xử lý giảm giá theo lượng, lượng sản xuất kinh tế, điểm đặt hàng lại và phân tích biên tế.",
      "contentText": "> Câu hỏi của bài: **nhà cung cấp giảm 4% nếu mua 500 cái thay vì 100 cái. Nhận lời ngay có đúng không?**\n\nHọc xong bài này, bạn quyết định được có nên nhận giảm giá, khi nào đặt lại và mua bao nhiêu cho hàng một mùa *(CLO1, CLO2)*.\n\n## 1. Giảm giá theo số lượng\n\nKhi có giảm giá, tổng chi phí phải tính **cả tiền mua hàng**. Chi phí tồn trữ thường tính bằng phần trăm $i$ của đơn giá, nên giá giảm thì chi phí tồn trữ mỗi cái cũng giảm nhẹ.\n\n**Các bước:** tính EOQ cho từng mức giá. Nếu EOQ thấp hơn lượng tối thiểu của mức giá đó thì lấy đúng lượng tối thiểu. Sau đó so tổng chi phí.\n\n> [!EXAMPLE] Ví dụ 1: Ba mức giá (đơn vị: nghìn đồng)\n> **Dữ liệu:** nhu cầu 1.000 cái, chi phí mỗi lần đặt 100, tồn trữ 20% đơn giá.\n> **Giá 100 khi mua dưới 200 cái:** EOQ 100. Tổng: 100.000 + 1.000 + 1.000 = 102.000.\n> **Giá 98 từ 200 cái:** EOQ là 101, chưa đủ, phải mua 200. Tổng: 98.000 + 500 + 1.960 = 100.460.\n> **Giá 96 từ 500 cái:** phải mua 500. Tổng: 96.000 + 200 + 4.800 = 101.000.\n> **Kết luận:** mua mỗi lần 200 cái. Mức giảm sâu nhất không phải lựa chọn rẻ nhất.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Ngoài con số, hãy hỏi thêm: kho còn chỗ không, hàng có hết hạn không, và 500 cái có trói ta với mẫu cũ không?\n\n## 2. Mô hình lượng sản xuất kinh tế (EPQ)\n\nKhi **tự sản xuất**, hàng về kho dần dần trong lúc vẫn đang bán. Tồn kho cao nhất vì thế thấp hơn lượng sản xuất.\n\n$$Q^* = \\sqrt{\\frac{2DS}{H \\left(1 - \\frac{d}{p}\\right)}}$$\n\n$d$ là nhu cầu mỗi ngày, $p$ là sức sản xuất mỗi ngày.\n\n> [!EXAMPLE] Ví dụ 2: Xưởng tự làm mỗi lô bao nhiêu? (chi phí tính bằng nghìn đồng)\n> **Dữ liệu:** nhu cầu 10.000 cái mỗi năm, tức 40 cái mỗi ngày làm việc. Xưởng làm được 100 cái mỗi ngày.\n> **Chi phí chuẩn bị máy:** 300 mỗi lô. **Chi phí tồn trữ:** 10 mỗi cái mỗi năm.\n> **Lượng mỗi lô:** căn bậc hai của (2 × 10.000 × 300 chia (10 × 0,6)) = 1.000 cái.\n> **Mỗi lô làm trong** 1.000 chia 100 = 10 ngày. Trong 10 ngày đó bán 400 cái.\n> **Tồn kho cao nhất:** 600 cái. Kho chỉ cần chỗ cho 600, không cần cho 1.000.\n\n## 3. Điểm đặt hàng lại\n\nEOQ trả lời **đặt bao nhiêu**. **Điểm đặt hàng lại (ROP)** trả lời **khi nào đặt**.\n\n$$ROP = d \\times L + Z \\sigma \\sqrt{L}$$\n\n$L$ là số ngày chờ hàng, $\\sigma$ là độ lệch chuẩn của nhu cầu mỗi ngày, $Z$ phụ thuộc mức phục vụ mong muốn. Phần cộng thêm là **tồn kho an toàn**.\n\n> [!EXAMPLE] Ví dụ 3: Khi nào đặt lại?\n> **Dữ liệu:** bán 20 cái mỗi ngày, chờ hàng 5 ngày, độ lệch chuẩn 4 cái mỗi ngày.\n> **Nhu cầu trong lúc chờ:** 20 × 5 = 100 cái. **Độ lệch trong 5 ngày:** 4 × 2,236 = 8,9.\n> **Mức phục vụ 95%** (Z = 1,65): tồn kho an toàn 15, đặt lại khi còn 115 cái.\n> **Mức phục vụ 99%** (Z = 2,33): tồn kho an toàn 21, đặt lại khi còn 121 cái.\n> **Nhận xét:** thêm 4 điểm phần trăm mức phục vụ tốn thêm 40% tồn kho an toàn.\n> **Cách rẻ hơn:** rút thời gian chờ từ 5 xuống 2 ngày, tồn kho an toàn ở mức 95% còn khoảng 9 cái.\n\n## 4. Phân tích biên tế\n\nCó những món chỉ bán được **một mùa**: bánh trung thu, lịch năm mới, báo giấy, hoa Tết. Mua thiếu thì mất lãi, mua thừa thì lỗ. Ta xét từng cái mua thêm:\n\n- **Lợi nhuận biên (MP):** lãi nếu bán được cái đó.\n- **Thua lỗ biên (ML):** lỗ nếu không bán được.\n\nNên mua thêm khi xác suất bán được cái đó đủ lớn:\n\n$$P \\geq \\frac{ML}{MP + ML}$$\n\n> [!EXAMPLE] Ví dụ 4: Nhập bao nhiêu hộp bánh trung thu? (đơn vị: nghìn đồng)\n> **Mỗi hộp** mua 100, bán 150, thừa thì thanh lý được 70. MP = 50, ML = 30.\n> **Ngưỡng xác suất:** 30 chia (50 + 30) = 0,375.\n> **Xác suất bán được ít nhất:** 100 hộp là 1,00, 110 hộp là 0,85, 120 hộp là 0,60, 130 hộp là 0,35, 140 hộp là 0,10.\n> **Quyết định:** nhập 120 hộp, vì 0,60 còn lớn hơn 0,375 nhưng 0,35 thì không.\n> **Nếu không thanh lý được:** ML = 100, ngưỡng là 0,667, chỉ nên nhập 110 hộp.\n\nMón lãi nhiều, lỗ ít thì nên nhập nhiều hơn mức trung bình. Món lãi ít, lỗ nặng thì nên nhập ít hơn. Kết quả này dùng được cả cho đặt phòng khách sạn và số suất ăn trên chuyến bay. Ở đây dự báo ở Chương 2 cho xác suất, còn tồn kho cho quyết định.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=u3P6YMI5Ah0",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i06_art3",
      "moduleId": "ops_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Thiếu một con ốc, dừng cả dây chuyền",
      "summary": "Tính nhu cầu vật tư từ định mức, chọn cỡ lô và hiểu MRP mở rộng thành ERP ra sao.",
      "contentText": "> Câu hỏi của bài: **khách đặt 100 chiếc bàn giao tuần 8. Phải đặt mua ốc từ tuần nào và mua bao nhiêu con?**\n\nHọc xong bài này, bạn lập được bảng nhu cầu vật tư từ kế hoạch sản xuất *(CLO1, CLO5)*.\n\n## 1. Vì sao cần cách tiếp cận khác?\n\nEOQ dành cho nhu cầu **độc lập** và khá đều. Ốc, chân bàn, mặt bàn có nhu cầu **phụ thuộc**: khi biết số bàn thì biết chính xác số ốc. Chúng cũng đến theo đợt chứ không đều. Dùng EOQ cho chúng sẽ vừa thừa vừa thiếu.\n\n**Hoạch định nhu cầu vật tư (MRP)** cần năm đầu vào:\n\n1. **Lịch sản xuất chính:** làm món gì, bao nhiêu, tuần nào.\n2. **Định mức vật tư (BOM):** một sản phẩm gồm những gì, mỗi thứ bao nhiêu.\n3. **Tồn kho hiện có** và mức an toàn.\n4. **Đơn hàng đang về.**\n5. **Thời gian chờ** của từng thứ.\n\nSố liệu sai một chỗ thì kết quả sai cả bảng. Các hệ thống tốt yêu cầu tồn kho chính xác khoảng 99%.\n\n## 2. Cách tính\n\n$$\\text{Nhu cầu ròng} = \\text{Nhu cầu tổng} - \\text{Tồn kho có thể dùng} - \\text{Hàng sắp về}$$\n\nTính từ sản phẩm cuối xuống từng cấp. Sau đó **lùi lại** đúng thời gian chờ để biết tuần phát đơn.\n\n> [!EXAMPLE] Ví dụ 1: 100 chiếc bàn cho tuần 8\n> **Mỗi bàn:** 1 mặt, 4 chân. **Mỗi chân:** 2 con ốc.\n> **Tồn kho:** 20 bàn, 30 mặt, 50 chân, 100 ốc. **Thời gian chờ:** lắp bàn 1 tuần, mặt 1 tuần, chân 2 tuần, ốc 1 tuần.\n> **Bàn:** 100 − 20 = 80 chiếc, bắt đầu lắp tuần 7.\n> **Mặt:** 80 − 30 = 50 cái, cần ở tuần 7, đặt tuần 6.\n> **Chân:** 80 × 4 − 50 = 270 cái, cần ở tuần 7, bắt đầu làm tuần 5.\n> **Ốc:** 270 × 2 − 100 = 440 con, cần ở tuần 5, đặt tuần 4.\n> **Lưu ý:** ốc tính theo 270 chân **phải làm thêm**, không theo 320 chân.\n\nĐó là câu trả lời cho câu hỏi đầu bài: đặt **440 con ốc vào tuần 4**. Trễ một tuần ở ốc là trễ cả đơn hàng.\n\n## 3. Chọn cỡ lô\n\n- **Theo từng lô (lot-for-lot):** cần bao nhiêu đặt bấy nhiêu. Không tồn kho, nhiều lần chuẩn bị.\n- **Gộp theo kỳ:** đặt một lần cho vài tuần.\n- **Cân bằng chi phí:** gộp thêm tuần cho đến khi chi phí tồn trữ gần bằng chi phí chuẩn bị.\n\n> [!EXAMPLE] Ví dụ 2: Bốn tuần, ba cách đặt (đơn vị: nghìn đồng)\n> **Nhu cầu ròng bốn tuần:** 30, 40, 20, 50. Mỗi lần đặt 100, giữ một cái qua một tuần 1.\n> **Theo từng lô:** 4 lần đặt = 400, không tồn trữ. Tổng 400.\n> **Gộp hai tuần:** 2 lần đặt = 200. Giữ 40 cái một tuần và 50 cái một tuần = 90. Tổng 290.\n> **Gộp cả bốn tuần:** 1 lần đặt = 100. Giữ 40 + 20 × 2 + 50 × 3 = 230. Tổng 330.\n> **Chọn** gộp hai tuần. Nếu chi phí mỗi lần đặt giảm còn 20 thì cách theo từng lô chỉ tốn 80 và trở thành tốt nhất.\n\n## 4. Mở rộng hệ thống MRP\n\n- **MRP vòng kín:** kiểm tra xem nhà xưởng có đủ công suất không. Nếu quá tải thì sửa lịch rồi tính lại.\n- **MRP II:** đưa thêm nhân công, tiền và giờ máy vào kế hoạch.\n- **DRP:** dùng cùng cách tính cho mạng lưới kho và cửa hàng.\n- **ERP:** nối vật tư với bán hàng, kế toán, nhân sự trên một cơ sở dữ liệu.\n- **Tức thời (JIT):** bên sau cần gì thì kéo từ bên trước, tồn kho rất thấp. Cách này cần nhà cung cấp tin cậy.\n\nJIT làm lộ ra vấn đề vốn bị tồn kho che khuất, nhưng cũng dễ gãy khi chuỗi cung ứng đứt. Sau các đợt gián đoạn gần đây, nhiều công ty giữ thêm dự trữ cho linh kiện khó thay thế và tìm nhà cung cấp thứ hai.\n\n**Phần mềm không thay được quy trình.** Dự án ERP hay thất bại vì dữ liệu gốc sai và người dùng không được hỏi ý kiến. Hãy dọn định mức và số tồn kho trước khi mua phần mềm.\n\n## 5. Trách nhiệm trong tồn kho\n\nHàng hết hạn phải tiêu hủy đúng quy định, không sửa nhãn để bán tiếp. Ghi tồn kho cao hơn thực tế để làm đẹp báo cáo là gian lận. Khi thiếu hàng thiết yếu như thuốc, hãy ưu tiên người cần nhất và báo sớm cho khách.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lệch đơn vị thời gian trong EOQ.** Nhu cầu theo năm thì chi phí tồn trữ cũng theo năm.\n> **Quên tiền mua hàng khi xét giảm giá.**\n> **Nhân nhu cầu tổng xuống các cấp mà quên trừ tồn kho ở cấp trên.**\n> **Nhân độ lệch chuẩn với số ngày chờ.** Phải nhân với **căn bậc hai** của số ngày.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Nhu cầu 3.600 cái mỗi năm, chi phí đặt 50, chi phí tồn trữ 4. EOQ là bao nhiêu?\n2. Bán 30 cái mỗi ngày, chờ 4 ngày, tồn kho an toàn 20. Điểm đặt hàng lại?\n3. Cần 60 xe đạp, tồn 10 xe. Mỗi xe 2 bánh, tồn 25 bánh. Cần thêm bao nhiêu bánh?\n\n*Đáp án: (1) căn bậc hai của 90.000 = 300 cái. (2) 120 + 20 = 140 cái. (3) 50 × 2 − 25 = 75 bánh.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Operations Management (Fanshawe College)](https://ecampusontario.pressbooks.pub/opsmgmt/), các chương về tồn kho và MRP.\n- [MIT OpenCourseWare, Introduction to Operations Management](https://ocw.mit.edu/courses/15-760b-introduction-to-operations-management-spring-2004/), phần tồn kho.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i06_fc",
      "moduleId": "ops_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Tồn kho và MRP (6 thẻ)",
      "summary": "Ghi nhớ chi phí tồn kho, ABC, EOQ, điểm đặt hàng lại, phân tích biên tế và MRP.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ops_fc06_1",
            "front": "Bốn loại chi phí tồn kho?",
            "back": "Chi phí mua hàng, chi phí đặt hàng, chi phí tồn trữ và chi phí thiếu hàng."
          },
          {
            "id": "ops_fc06_2",
            "front": "Phân loại ABC dựa trên gì?",
            "back": "Giá trị sử dụng hằng năm, bằng nhu cầu năm nhân đơn giá."
          },
          {
            "id": "ops_fc06_3",
            "front": "Tại lượng đặt hàng kinh tế, điều gì xảy ra?",
            "back": "Chi phí đặt hàng cả năm bằng chi phí tồn trữ cả năm, tổng của chúng nhỏ nhất."
          },
          {
            "id": "ops_fc06_4",
            "front": "Điểm đặt hàng lại gồm những gì?",
            "back": "Nhu cầu trong thời gian chờ hàng cộng tồn kho an toàn."
          },
          {
            "id": "ops_fc06_5",
            "front": "Khi nào nên nhập thêm một đơn vị hàng một mùa?",
            "back": "Khi xác suất bán được đơn vị đó không nhỏ hơn ML chia cho tổng MP và ML."
          },
          {
            "id": "ops_fc06_6",
            "front": "Nhu cầu ròng tính thế nào?",
            "back": "Nhu cầu tổng trừ tồn kho có thể dùng, trừ hàng sắp về."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i06_quiz",
      "moduleId": "ops_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Tồn kho và MRP (6 câu • 15 phút)",
      "summary": "Kiểm tra ABC, EOQ, giảm giá, điểm đặt hàng lại, phân tích biên tế và MRP.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "ops_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong phân loại ABC, nhóm A gồm những món:",
            "options": [
              {
                "id": "a",
                "text": "có tên bắt đầu bằng chữ A"
              },
              {
                "id": "b",
                "text": "ít về số món nhưng chiếm phần lớn giá trị"
              },
              {
                "id": "c",
                "text": "nhiều về số món nhưng ít giá trị"
              },
              {
                "id": "d",
                "text": "luôn dễ hỏng nhất"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhóm A thường khoảng 10% đến 20% số món nhưng chiếm phần lớn giá trị sử dụng hằng năm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ops_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Nhu cầu 2.000 cái mỗi năm, chi phí mỗi lần đặt 80, chi phí tồn trữ 8 mỗi cái mỗi năm. EOQ là:",
            "options": [
              {
                "id": "a",
                "text": "141 cái"
              },
              {
                "id": "b",
                "text": "400 cái"
              },
              {
                "id": "c",
                "text": "200 cái"
              },
              {
                "id": "d",
                "text": "40.000 cái"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Căn bậc hai của (2 × 2.000 × 80 chia 8) = căn bậc hai của 40.000 = 200.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ops_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Bán 50 cái mỗi ngày, chờ hàng 6 ngày, tồn kho an toàn 40 cái. Điểm đặt hàng lại là:",
            "options": [
              {
                "id": "a",
                "text": "340 cái"
              },
              {
                "id": "b",
                "text": "300 cái"
              },
              {
                "id": "c",
                "text": "90 cái"
              },
              {
                "id": "d",
                "text": "260 cái"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "50 × 6 + 40 = 340 cái.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ops_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Một hộp quà mua 80, bán 120, thừa thì bỏ (nghìn đồng). Nên nhập thêm một hộp khi xác suất bán được ít nhất là:",
            "options": [
              {
                "id": "a",
                "text": "0,33"
              },
              {
                "id": "b",
                "text": "0,40"
              },
              {
                "id": "c",
                "text": "0,50"
              },
              {
                "id": "d",
                "text": "0,67"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "MP = 40, ML = 80. Ngưỡng là 80 chia 120 = 0,67.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ops_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Cần giao 200 tủ, tồn kho 40 tủ. Mỗi tủ có 3 ngăn kéo, tồn 80 ngăn kéo. Nhu cầu ròng ngăn kéo là:",
            "options": [
              {
                "id": "a",
                "text": "600"
              },
              {
                "id": "b",
                "text": "520"
              },
              {
                "id": "c",
                "text": "400"
              },
              {
                "id": "d",
                "text": "480"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cần làm 160 tủ. 160 × 3 = 480, trừ 80 còn 400 ngăn kéo.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ops_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Kho có 200 hộp sữa hết hạn. Kế toán đề nghị cứ ghi như hàng tốt để báo cáo không bị lỗ. Bạn nên:",
            "options": [
              {
                "id": "a",
                "text": "Đồng ý vì chỉ là số liệu nội bộ"
              },
              {
                "id": "b",
                "text": "Ghi giảm giá trị, tiêu hủy đúng quy định và tìm nguyên nhân tồn đọng"
              },
              {
                "id": "c",
                "text": "Dán lại nhãn hạn sử dụng"
              },
              {
                "id": "d",
                "text": "Tặng cho nhân viên và không ghi lại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ghi sai là gian lận, bán hoặc phát hàng hết hạn gây hại cho sức khỏe. Cần xử lý đúng và sửa cách đặt hàng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=p2m9n9Bh4bU",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i07_art",
      "moduleId": "ops_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Năm đơn hàng, làm đơn nào trước?",
      "summary": "Hiểu điều độ tác nghiệp trong phân xưởng sản xuất lẻ và so sánh các nguyên tắc xếp thứ tự gia công.",
      "contentText": "> Câu hỏi của bài: **làm theo thứ tự ai đến trước nghe rất công bằng. Vì sao cách đó thường làm nhiều đơn bị trễ hơn?**\n\nHọc xong bài này, bạn xếp được thứ tự công việc theo năm nguyên tắc và so sánh kết quả bằng số *(CLO1, CLO5)*.\n\n## 1. Điều độ tác nghiệp là gì?\n\n**Điều độ tác nghiệp** là quyết định việc nào, ai làm, máy nào, bắt đầu lúc nào. Đây là bước cuối cùng của kế hoạch: công suất tính theo năm, hoạch định tổng hợp theo tháng, lịch sản xuất chính theo tuần, còn điều độ theo **giờ**.\n\nCó hai hướng xếp lịch. **Xếp tới** bắt đầu ngay khi có đơn, hợp với việc gấp như phòng cấp cứu. **Xếp lùi** tính ngược từ hạn giao, hợp với nhà hàng tiệc cưới hoặc lắp ráp theo đơn.\n\n**Phân xưởng sản xuất lẻ** khó điều độ nhất, vì mỗi đơn đi một đường riêng, thời gian khác nhau và luôn có đơn gấp chen vào. Người điều độ cần bốn thứ: danh sách việc, đường đi của từng việc, thời gian ở từng máy và hạn giao.\n\n**Các việc phải làm mỗi ngày:**\n\n1. Kiểm tra vật tư, khuôn và người đã sẵn sàng chưa **trước khi** phát lệnh.\n2. Giao tải cho từng máy, so với công suất.\n3. Xếp thứ tự ở từng máy.\n4. Theo dõi, xử lý máy hỏng và đơn gấp.\n5. Ghi lại thời gian thật để lần sau ước lượng tốt hơn.\n\n**Biểu đồ Gantt** vẽ công việc theo thời gian trên từng máy, giúp thấy ngay chỗ trống và chỗ quá tải. **Kiểm soát đầu vào, đầu ra** so lượng việc giao vào với lượng việc làm xong. Nếu giao vào nhiều hơn làm ra, hàng dở dang sẽ dồn lại.\n\n## 2. Các nguyên tắc ưu tiên\n\n| Nguyên tắc | Làm trước | Điểm mạnh | Điểm yếu |\n| :--- | :--- | :--- | :--- |\n| FCFS | Việc đến trước | Công bằng, dễ hiểu | Thường trễ nhiều |\n| SPT | Việc ngắn nhất | Thời gian trung bình thấp nhất | Việc dài bị đẩy lùi mãi |\n| EDD | Hạn giao sớm nhất | Độ trễ lớn nhất nhỏ nhất | Không tối ưu thời gian trung bình |\n| LPT | Việc dài nhất | Hợp khi chia việc cho nhiều máy | Thường chậm nhất |\n| CR | Tỷ số tới hạn nhỏ nhất | Cập nhật được mỗi ngày | Phải có số liệu mới liên tục |\n\n> [!EXAMPLE] Ví dụ 1: Năm đơn hàng trên một máy (đơn vị: ngày)\n> **Đơn (thời gian làm, hạn giao)** theo thứ tự đến: A (5, 10), B (3, 4), C (8, 22), D (2, 12), E (6, 14).\n> **FCFS, thứ tự A B C D E:** xong lúc 5, 8, 16, 18, 24. Trung bình 14,2 ngày. Tổng trễ 20, trung bình 4,0.\n> **SPT, thứ tự D B A E C:** xong lúc 2, 5, 10, 16, 24. Trung bình 11,4 ngày. Tổng trễ 5, trung bình 1,0.\n> **EDD, thứ tự B A D E C:** xong lúc 3, 8, 10, 16, 24. Trung bình 12,2 ngày. Tổng trễ 4, trung bình 0,8.\n> **Số việc trung bình trong xưởng:** tổng thời gian hoàn thành chia tổng thời gian làm. FCFS 71 chia 24 = 2,96. SPT 57 chia 24 = 2,38. EDD 61 chia 24 = 2,54.\n> **Chọn** SPT nếu muốn xưởng gọn, EDD nếu bị phạt khi trễ.\n\nĐó là câu trả lời cho câu hỏi đầu bài. FCFS không nhìn vào thời gian làm lẫn hạn giao. Một việc dài đứng trước sẽ bắt mọi việc ngắn phía sau phải chờ.\n\nTuy vậy, FCFS vẫn hợp với **con người đứng xếp hàng**, vì khách rất nhạy với sự công bằng. Cách dung hòa ở siêu thị là mở thêm quầy riêng cho giỏ hàng ít món.\n\n## 3. Tỷ số tới hạn\n\n$$CR = \\frac{\\text{Hạn giao} - \\text{Hôm nay}}{\\text{Số ngày làm việc còn cần}}$$\n\nCR nhỏ hơn 1 nghĩa là sẽ trễ nếu không tăng tốc. CR bằng 1 là vừa kịp. CR lớn hơn 1 là còn dư thời gian.\n\n> [!EXAMPLE] Ví dụ 2: Sáng ngày 10, ưu tiên đơn nào?\n> **Đơn X:** hạn ngày 20, còn 8 ngày việc. CR = 10 chia 8 = 1,25, còn dư.\n> **Đơn Y:** hạn ngày 15, còn 6 ngày việc. CR = 5 chia 6 = 0,83, đang trễ.\n> **Đơn Z:** hạn ngày 18, còn 8 ngày việc. CR = 8 chia 8 = 1,00, vừa kịp.\n> **Thứ tự:** Y, Z, X.\n> **Hành động cho Y:** làm thêm giờ, hoặc tách một phần cho xưởng khác, và **báo khách ngay hôm nay**, đừng đợi đến ngày 15.\n\n> [!TIP] Góc nhìn Việt Nam\n> Bệnh viện Đại học Y Dược TP.HCM khám khoảng **8.000 đến 8.500 lượt ngoại trú mỗi ngày**. Khoảng 95% người bệnh đặt lịch trước, được chia theo ngày và khung giờ. Bệnh viện Chợ Rẫy có hơn 8.000 lượt mỗi ngày, trên 70% đặt qua ứng dụng. Chia khung giờ chính là điều độ: nó dàn đều khách đến, nhờ vậy hàng chờ ngắn hơn mà không phải xây thêm phòng.\n> Nguồn: [Việt Báo, tháng 09/2026](https://vietbao.vn/so-luot-kham-tang-ky-luc-hai-benh-vien-lon-nhat-tphcm-van-hanh-nhu-the-nao-607467.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=XNcTRdtK5_A",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i07_art2",
      "moduleId": "ops_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Chỉ đổi thứ tự có tiết kiệm được 3 giờ?",
      "summary": "Dùng quy tắc Johnson cho hai máy và phương pháp Hungary để phân việc cho người và máy.",
      "contentText": "> Câu hỏi của bài: **năm công việc đều đi qua hai máy, tổng thời gian không đổi. Đổi thứ tự thì có gì để tiết kiệm?**\n\nHọc xong bài này, bạn xếp được công việc qua hai máy và phân công được người với việc sao cho tổng chi phí thấp nhất *(CLO1, CLO5)*.\n\n## 1. Quy tắc Johnson cho hai máy\n\nCác công việc đều đi qua máy 1 rồi đến máy 2. Mục tiêu là **thời điểm xong việc cuối cùng** sớm nhất.\n\n**Bốn bước:**\n\n1. Liệt kê thời gian của mọi việc trên cả hai máy.\n2. Tìm thời gian **nhỏ nhất** trong bảng.\n3. Nếu số đó ở **máy 1**, xếp việc đó sớm nhất có thể. Nếu ở **máy 2**, xếp muộn nhất có thể.\n4. Gạch việc đó và lặp lại.\n\n> [!EXAMPLE] Ví dụ 1: Cắt rồi sơn (đơn vị: giờ)\n> **Việc (cắt, sơn):** A (4, 7), B (6, 3), C (2, 5), D (8, 6), E (5, 9).\n> **Nhỏ nhất là 2** ở máy cắt của C: C đứng đầu. **Tiếp theo là 3** ở máy sơn của B: B đứng cuối.\n> **Tiếp là 4** ở máy cắt của A: A đứng thứ hai. **Tiếp là 5** ở máy cắt của E: E đứng thứ ba. Còn lại D.\n> **Thứ tự:** C, A, E, D, B.\n> **Máy cắt xong lúc:** 2, 6, 11, 19, 25. **Máy sơn xong lúc:** 7, 14, 23, 29, 32.\n> **Tổng thời gian:** 32 giờ. Thứ tự A, B, C, D, E mất 35 giờ.\n> **Máy sơn chờ** chỉ 2 giờ lúc đầu, sau đó chạy liên tục.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Tổng giờ làm không đổi, nhưng **thời gian máy sau phải chờ máy trước** thì đổi theo thứ tự. Tiết kiệm 3 giờ mà không cần đầu tư.\n\n**Ba máy:** quy tắc Johnson dùng được nếu thời gian nhỏ nhất trên máy 1 **hoặc** máy 3 không nhỏ hơn thời gian lớn nhất trên máy 2. Khi đó gộp thành hai máy giả: máy 1 cộng máy 2, và máy 2 cộng máy 3. Nếu không thỏa điều kiện, dùng phần mềm hoặc cách tìm gần đúng.\n\n## 2. Bố trí công việc cho máy và người\n\nKhi có nhiều người và nhiều việc, mỗi người làm một việc, câu hỏi là ghép ai với việc gì. Với 3 người có 6 cách. Với 8 người có 40.320 cách. **Phương pháp Hungary** tìm được cách tốt nhất mà không phải thử hết.\n\n**Các bước cho bài toán chi phí nhỏ nhất:**\n\n1. Mỗi hàng trừ đi số nhỏ nhất của hàng.\n2. Mỗi cột trừ đi số nhỏ nhất của cột.\n3. Kẻ ít đường thẳng nhất để che hết các số 0. Nếu số đường bằng số hàng thì đã tối ưu.\n4. Nếu chưa đủ: tìm số nhỏ nhất chưa bị che, trừ nó khỏi mọi số chưa che, cộng nó vào giao điểm hai đường, rồi quay lại bước 3.\n5. Chọn các số 0 sao cho mỗi hàng, mỗi cột có đúng một số.\n\n> [!EXAMPLE] Ví dụ 2: Ba thợ, ba công việc (chi phí, đơn vị: trăm nghìn đồng)\n> **An:** việc 1 là 9, việc 2 là 11, việc 3 là 14. **Bình:** 6, 15, 13. **Chi:** 12, 13, 6.\n> **Trừ theo hàng:** An 0, 2, 5. Bình 0, 9, 7. Chi 6, 7, 0.\n> **Trừ theo cột** (cột 2 trừ 2): An 0, 0, 5. Bình 0, 7, 7. Chi 6, 5, 0.\n> **Cần đúng 3 đường** để che hết các số 0, nên đã tối ưu.\n> **Ghép:** Bình chỉ có số 0 ở việc 1. An nhận việc 2. Chi nhận việc 3.\n> **Tổng chi phí:** 11 + 6 + 6 = 23.\n> **So sánh:** ghép An 1, Bình 2, Chi 3 tốn 9 + 15 + 6 = 30.\n\n## 3. Các kiểu bài toán phân việc\n\n- **Tối đa lợi nhuận hoặc doanh số:** lấy số lớn nhất trong bảng trừ đi từng số, rồi giải như bài toán nhỏ nhất. Nếu bảng ở Ví dụ 2 là lợi nhuận thì cách ghép tốt nhất là An 3, Bình 2, Chi 1, tổng 41.\n- **Số người khác số việc:** thêm hàng giả hoặc cột giả có chi phí 0. Ai nhận việc giả thì được nghỉ ca đó.\n- **Có cặp bị cấm:** đặt chi phí rất lớn, ví dụ người chưa có chứng chỉ thì không được vận hành cần cẩu.\n- **Một người làm nhiều việc:** đây là bài toán phân tải, thường giải bằng Solver.\n\n> [!EXAMPLE] Ví dụ 3: Bốn việc nhưng chỉ có ba thợ\n> **Thêm một thợ giả** có chi phí 0 cho cả bốn việc, bảng thành 4 × 4.\n> **Kết quả** ghép thợ giả với việc nào thì việc đó phải thuê ngoài hoặc dời sang ngày sau.\n> **Nếu việc 4 bắt buộc làm hôm nay:** đặt chi phí của thợ giả ở việc 4 rất lớn, ví dụ 999.\n> **Kiểm tra:** thuê ngoài một việc tốn 20, trong khi trả thêm giờ cho An tốn 15. Hãy trả thêm giờ, miễn là An không vượt số giờ luật cho phép.\n\n## 4. Điều độ dịch vụ và con người\n\nDịch vụ không cất được, nên điều độ chủ yếu là **khớp người với giờ khách đến**. Bốn cách phổ biến: đặt chỗ trước, giá thấp vào giờ vắng, nhân viên làm bán thời gian vào giờ cao điểm và đào tạo người làm được nhiều quầy.\n\nLịch ca ảnh hưởng đến sức khỏe và gia đình của người lao động. Hãy báo lịch trước, chia đều ca đêm và ngày lễ, bảo đảm giờ nghỉ giữa hai ca. Thuật toán tìm ra lịch rẻ nhất chưa chắc là lịch con người chịu được lâu dài.\n\n**Lý thuyết ràng buộc** nhắc rằng lịch của cả xưởng nên bám theo điểm nghẽn. Một giờ mất ở điểm nghẽn là một giờ mất của cả xưởng. Một giờ tiết kiệm ở chỗ khác chỉ tạo thêm hàng dở dang.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm thời gian làm với thời gian hoàn thành.** Thời gian hoàn thành gồm cả lúc chờ.\n> **Tính độ trễ âm cho việc xong sớm.** Trong cách tính này, xong sớm thì trễ bằng 0.\n> **Để máy 2 bắt đầu trước khi máy 1 làm xong việc đó.**\n> **Áp dụng phương pháp Hungary cho bảng lợi nhuận mà quên đổi dấu.**\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Ba việc mất 6, 2 và 4 ngày. Theo SPT, thời gian hoàn thành trung bình là bao nhiêu?\n2. Hôm nay là ngày 30, hạn giao ngày 42, còn 15 ngày việc. CR là bao nhiêu và nghĩa là gì?\n3. Ba việc qua hai máy: P (3, 6), Q (7, 2), R (4, 5). Thứ tự theo Johnson?\n\n*Đáp án: (1) 2, 6, 12, trung bình 6,67 ngày. (2) 12 chia 15 = 0,8, đang trễ. (3) P, R, Q.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Operations Management, mục 15.3: điều độ và quy tắc Johnson](https://ecampusontario.pressbooks.pub/opsmgmt/?p=1523).\n- [MIT OpenCourseWare, Introduction to Operations Management](https://ocw.mit.edu/courses/15-760b-introduction-to-operations-management-spring-2004/).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i07_fc",
      "moduleId": "ops_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Điều độ tác nghiệp (6 thẻ)",
      "summary": "Ghi nhớ nguyên tắc ưu tiên, tỷ số tới hạn, quy tắc Johnson và phương pháp Hungary.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ops_fc07_1",
            "front": "Điều độ tác nghiệp quyết định điều gì?",
            "back": "Việc nào làm trước, ai làm, máy nào và bắt đầu lúc nào."
          },
          {
            "id": "ops_fc07_2",
            "front": "SPT có ưu điểm gì?",
            "back": "Thời gian hoàn thành trung bình và số việc dở dang thấp nhất trên một máy."
          },
          {
            "id": "ops_fc07_3",
            "front": "Khi nào dùng EDD?",
            "back": "Khi trễ hạn bị phạt và cần giữ độ trễ lớn nhất ở mức thấp nhất."
          },
          {
            "id": "ops_fc07_4",
            "front": "Tỷ số tới hạn nhỏ hơn 1 nghĩa là gì?",
            "back": "Công việc sẽ trễ nếu không tăng tốc."
          },
          {
            "id": "ops_fc07_5",
            "front": "Quy tắc Johnson xếp việc thế nào?",
            "back": "Thời gian nhỏ nhất ở máy 1 thì xếp sớm nhất. Nhỏ nhất ở máy 2 thì xếp muộn nhất."
          },
          {
            "id": "ops_fc07_6",
            "front": "Phương pháp Hungary dùng để làm gì?",
            "back": "Ghép mỗi người với một việc sao cho tổng chi phí nhỏ nhất."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i07_quiz",
      "moduleId": "ops_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Điều độ tác nghiệp (6 câu • 15 phút)",
      "summary": "Kiểm tra nguyên tắc ưu tiên, tỷ số tới hạn, Johnson và phân việc.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "ops_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc ưu tiên việc có thời gian làm ngắn nhất viết tắt là:",
            "options": [
              {
                "id": "a",
                "text": "FCFS"
              },
              {
                "id": "b",
                "text": "EDD"
              },
              {
                "id": "c",
                "text": "SPT"
              },
              {
                "id": "d",
                "text": "CR"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "SPT là viết tắt của \"shortest processing time\", thời gian gia công ngắn nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "ops_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Ba việc mất 5, 1 và 3 ngày, làm theo SPT trên một máy. Thời gian hoàn thành trung bình gần nhất với:",
            "options": [
              {
                "id": "a",
                "text": "3,0 ngày"
              },
              {
                "id": "b",
                "text": "4,7 ngày"
              },
              {
                "id": "c",
                "text": "9,0 ngày"
              },
              {
                "id": "d",
                "text": "6,7 ngày"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thứ tự 1, 3, 5. Xong lúc 1, 4, 9. Trung bình 14 chia 3 = 4,67.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "ops_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Hôm nay là ngày 5. Đơn hàng có hạn ngày 17 và còn 10 ngày việc. Tỷ số tới hạn là:",
            "options": [
              {
                "id": "a",
                "text": "1,2"
              },
              {
                "id": "b",
                "text": "1,7"
              },
              {
                "id": "c",
                "text": "0,83"
              },
              {
                "id": "d",
                "text": "0,5"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "(17 − 5) chia 10 = 1,2. Đơn hàng còn dư thời gian.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "ops_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Bốn việc (máy 1, máy 2): M (5, 4), N (1, 6), P (7, 2), Q (3, 8). Thứ tự theo Johnson là:",
            "options": [
              {
                "id": "a",
                "text": "P, M, Q, N"
              },
              {
                "id": "b",
                "text": "N, P, M, Q"
              },
              {
                "id": "c",
                "text": "Q, N, M, P"
              },
              {
                "id": "d",
                "text": "N, Q, M, P"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nhỏ nhất là 1 ở máy 1: N đầu. Rồi 2 ở máy 2: P cuối. Rồi 3 ở máy 1: Q thứ hai. Còn M.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "ops_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Bài toán phân việc có 5 việc và 4 thợ. Cách xử lý đúng trước khi dùng phương pháp Hungary là:",
            "options": [
              {
                "id": "a",
                "text": "Bỏ ngẫu nhiên một việc"
              },
              {
                "id": "b",
                "text": "Thêm một thợ giả có chi phí 0"
              },
              {
                "id": "c",
                "text": "Nhân đôi mọi chi phí"
              },
              {
                "id": "d",
                "text": "Cộng hai cột lại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phương pháp Hungary cần bảng vuông. Việc ghép với thợ giả sẽ phải dời lại hoặc thuê ngoài.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "ops_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Phần mềm xếp lịch đề xuất một điều dưỡng làm ca đêm rồi ca sáng liền nhau vì rẻ nhất. Bạn nên:",
            "options": [
              {
                "id": "a",
                "text": "Duyệt vì phần mềm đã tối ưu"
              },
              {
                "id": "b",
                "text": "Duyệt nếu người đó còn trẻ"
              },
              {
                "id": "c",
                "text": "Thêm ràng buộc thời gian nghỉ rồi chạy lại lịch"
              },
              {
                "id": "d",
                "text": "Để người đó tự đổi ca với đồng nghiệp"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mệt mỏi làm tăng sai sót y khoa và vi phạm quyền nghỉ ngơi. Đó phải là ràng buộc, không phải lựa chọn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i07_assign",
      "moduleId": "ops_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài Thuyết trình nhóm (20%): Giải một bài toán vận hành",
      "summary": "Trình bày lời giải cho một bài toán mặt bằng, tồn kho hoặc điều độ, chấm theo rubric thuyết trình của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung, phép tính và lập luận phải do bạn làm. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nNhóm 3 đến 5 người chọn **một bài toán vận hành** trong Chương 5, 6 hoặc 7 và giải nó cho một cơ sở có thật hoặc một tình huống gần với thực tế *(CLO1, CLO2, CLO5)*. Bạn có thể dùng tiếp cơ sở ở bài thảo luận.\n\n**Chọn một trong ba hướng:**\n\n1. **Mặt bằng:** giảm quãng đường đi lại hoặc cân bằng một dây chuyền.\n2. **Tồn kho:** phân loại ABC ít nhất 15 món, tính EOQ và điểm đặt hàng lại cho hai món nhóm A.\n3. **Điều độ:** xếp lịch ít nhất 6 việc theo ba nguyên tắc, hoặc phân việc cho ít nhất 4 người.\n\n**Bài trình bày dài 10 đến 12 phút, gồm bốn phần:**\n\n1. **Hiện trạng** bằng số liệu và hình vẽ.\n2. **Cách tính**, đủ rõ để người nghe làm lại được.\n3. **So sánh trước và sau** bằng thời gian, quãng đường hoặc tiền.\n4. **Giới hạn:** giả định nào sai sẽ làm kết luận đổi, và ai bị ảnh hưởng.\n\nMỗi thành viên phải nói và trả lời ít nhất một câu hỏi.\n\n**Cách nộp:** dán đường dẫn slide, bảng tính và video trình bày (cho phép xem), kèm tóm tắt 200 chữ.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Đầy đủ nội dung",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Có hiện trạng, cách tính, so sánh trước và sau, giới hạn."
          },
          {
            "criterion": "Tính chính xác",
            "weightPercent": 45,
            "maxPoints": 4.5,
            "description": "Phương pháp phù hợp, phép tính đúng, số liệu có nguồn hoặc ghi rõ là giả định."
          },
          {
            "criterion": "Cấu trúc",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "Mở đầu, thân bài và kết luận rõ, các phần nối nhau hợp lý."
          },
          {
            "criterion": "Tính trực quan",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "Slide ít chữ, hình vẽ và biểu đồ dễ đọc."
          },
          {
            "criterion": "Kỹ năng trình bày",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "Nói rõ, tốc độ vừa phải, không đọc slide."
          },
          {
            "criterion": "Tương tác cử chỉ",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "Nhìn người nghe, cử chỉ tự nhiên, giữ được sự chú ý."
          },
          {
            "criterion": "Quản lý thời gian",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "Trình bày trong 10 đến 12 phút."
          },
          {
            "criterion": "Trả lời câu hỏi",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trả lời đúng trọng tâm, nói thật khi chưa biết."
          },
          {
            "criterion": "Sự phối hợp trong nhóm",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Mọi thành viên đều trình bày, chuyển phần nhịp nhàng và hỗ trợ nhau."
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=MYEYQ6sOG7o",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i08_art",
      "moduleId": "ops_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: Vì sao nói chất lượng là miễn phí?",
      "summary": "Hiểu khái niệm, sự hình thành chất lượng, các yếu tố ảnh hưởng, chi phí chất lượng và các phương thức quản lý.",
      "contentText": "> Câu hỏi của bài: **Philip Crosby nói \"chất lượng là miễn phí\". Kiểm tra, đào tạo, máy tốt đều tốn tiền. Vậy ông muốn nói gì?**\n\nHọc xong bài này, bạn trình bày được quản lý chất lượng là gì và tính được chi phí chất lượng của một tổ chức *(CLO1, CLO4)*.\n\n## 1. Chất lượng là gì?\n\nTheo cách hiểu của bộ tiêu chuẩn ISO 9000, **chất lượng** là mức độ mà các đặc tính của sản phẩm hoặc dịch vụ **đáp ứng yêu cầu**. Yêu cầu đến từ khách hàng, từ pháp luật và từ những điều hiển nhiên khách không nói ra.\n\nVì vậy chất lượng không có nghĩa là đắt tiền. Một cây bút 5.000 đồng viết trơn, không lem là bút có chất lượng. Một chiếc đồng hồ đắt tiền chạy sai giờ thì không.\n\n**Tám khía cạnh** để đánh giá hàng hóa: tính năng, đặc điểm thêm, độ tin cậy, phù hợp thông số, độ bền, khả năng sửa chữa, thẩm mỹ và cảm nhận. Với **dịch vụ**, khách thường xét năm điều: độ tin cậy, phản hồi nhanh, sự bảo đảm, sự thấu cảm và phương tiện hữu hình.\n\n## 2. Chất lượng hình thành ở đâu?\n\nChất lượng không sinh ra ở khâu kiểm tra. Nó đi qua một vòng:\n\n1. **Nghiên cứu** nhu cầu của khách.\n2. **Thiết kế:** biến nhu cầu thành thông số.\n3. **Mua** nguyên liệu đúng.\n4. **Sản xuất** đúng thiết kế.\n5. **Kiểm tra**, đóng gói, lưu kho.\n6. **Bán, lắp đặt, bảo hành**, rồi lấy ý kiến để quay lại bước 1.\n\nSai ở bước thiết kế thì các bước sau làm tốt đến đâu cũng cho ra sản phẩm khách không cần. Lỗi phát hiện càng muộn thì sửa càng đắt.\n\n**Các yếu tố ảnh hưởng.** Bên trong thường nhớ bằng **4M**: con người (Men), phương pháp (Methods), máy móc (Machines), nguyên vật liệu (Materials). Bên ngoài gồm nhu cầu thị trường, trình độ công nghệ, chính sách của nhà nước, khí hậu và thói quen tiêu dùng.\n\n> [!EXAMPLE] Ví dụ 1: Tỷ lệ đạt giảm dần qua nhiều bước\n> **Quy trình 5 bước,** mỗi bước đạt 98%.\n> **Tỷ lệ sản phẩm đạt cả 5 bước:** 0,98 mũ 5 = 90,4%. Cứ 1.000 sản phẩm có khoảng 96 sản phẩm lỗi.\n> **Nâng mỗi bước lên 99,5%:** 0,995 mũ 5 = 97,5%, chỉ còn khoảng 25 sản phẩm lỗi.\n> **Quy trình 20 bước với 98% mỗi bước:** 0,98 mũ 20 = 66,8%.\n> **Bài học:** con số 98% nghe rất tốt, nhưng càng nhiều bước thì càng không đủ.\n\n## 3. Chi phí chất lượng\n\n- **Chi phí phòng ngừa:** đào tạo, thiết kế chống lỗi, bảo trì, đánh giá nhà cung cấp.\n- **Chi phí đánh giá:** kiểm tra, thử nghiệm, hiệu chuẩn thiết bị.\n- **Chi phí sai hỏng bên trong:** phế phẩm, làm lại, dừng máy, trước khi đến tay khách.\n- **Chi phí sai hỏng bên ngoài:** đổi trả, bảo hành, kiện tụng, mất uy tín.\n\n> [!EXAMPLE] Ví dụ 2: Tăng chi phòng ngừa, giảm tổng chi phí (đơn vị: triệu đồng)\n> **Doanh thu:** 10.000 mỗi năm.\n> **Trước cải tiến:** phòng ngừa 50, đánh giá 100, sai hỏng bên trong 300, bên ngoài 350. Tổng 800, bằng 8% doanh thu.\n> **Sau cải tiến:** phòng ngừa 150, đánh giá 120, bên trong 120, bên ngoài 110. Tổng 500, bằng 5% doanh thu.\n> **Chi thêm** 120 cho phòng ngừa và đánh giá, **bớt được** 420 chi phí sai hỏng.\n> **Lợi ích ròng:** 300 mỗi năm, chưa tính khách quay lại.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Thứ tốn tiền là **làm sai**. Khoản chi để làm đúng ngay từ đầu thường được trả lại nhiều hơn số đã bỏ ra. \"Miễn phí\" ở đây nghĩa là tự hoàn vốn, không phải không cần chi.\n\n## 4. Lịch sử và những bài học\n\n| Người | Đóng góp chính |\n| :--- | :--- |\n| Walter Shewhart | Biểu đồ kiểm soát, phân biệt nguyên nhân ngẫu nhiên và nguyên nhân đặc biệt |\n| W. Edwards Deming | 14 điểm cho nhà quản lý, phổ biến vòng PDCA |\n| Joseph Juran | Hoạch định, kiểm soát và cải tiến chất lượng |\n| Armand Feigenbaum | Kiểm soát chất lượng toàn diện |\n| Kaoru Ishikawa | Biểu đồ nhân quả, nhóm chất lượng |\n| Philip Crosby | Làm đúng ngay từ đầu, không lỗi |\n\n**Bài học chung:** phần lớn lỗi do **hệ thống**, không do cá nhân. Lãnh đạo phải tham gia. Cải tiến là việc hằng ngày, không phải một phong trào.\n\n## 5. Các phương thức và hệ thống quản lý\n\n1. **Kiểm tra chất lượng:** lọc hàng hỏng ra khỏi hàng tốt. Không ngăn được lỗi.\n2. **Kiểm soát chất lượng (QC):** kiểm soát 4M để ít sinh ra lỗi.\n3. **Đảm bảo chất lượng (QA):** có hệ thống và bằng chứng để khách tin.\n4. **Kiểm soát chất lượng toàn diện (TQC):** mọi phòng ban cùng làm.\n5. **Quản lý chất lượng toàn diện (TQM):** cả tổ chức hướng vào khách hàng và cải tiến lâu dài.\n\n**Hệ thống quản lý chất lượng** là tập hợp chính sách, quá trình, trách nhiệm và hồ sơ giúp tổ chức làm đúng một cách ổn định, không phụ thuộc vào một người giỏi. Chương 9 sẽ học hệ thống phổ biến nhất, theo ISO 9001.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=Aj7lJLR-7b4",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i08_art2",
      "moduleId": "ops_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Máy rót 499 ml, có cần chỉnh không?",
      "summary": "Kiểm soát quá trình bằng thống kê, năng lực quá trình và bảy công cụ chất lượng.",
      "contentText": "> Câu hỏi của bài: **máy rót nước được đặt ở mức 500 ml. Mẫu vừa đo có trung bình 499 ml. Có nên dừng máy để chỉnh?**\n\nHọc xong bài này, bạn lập được biểu đồ kiểm soát và phân biệt được máy ổn định với máy đạt yêu cầu *(CLO1, CLO4)*.\n\n## 1. Hai loại biến động\n\nKhông có hai chai nào giống hệt nhau. **Biến động ngẫu nhiên** luôn có, do rất nhiều nguyên nhân nhỏ. **Biến động đặc biệt** có nguyên nhân rõ, như vòi bị nghẹt hoặc người mới chưa quen máy.\n\nChỉnh máy vì biến động ngẫu nhiên sẽ làm kết quả **xấu hơn**. **Kiểm soát quá trình bằng thống kê (SPC)** giúp biết khi nào nên hành động, khi nào nên để yên.\n\n## 2. Biểu đồ kiểm soát\n\nHai biểu đồ thường đi cặp: **biểu đồ trung bình** xem mức có lệch không, **biểu đồ khoảng biến thiên** xem độ phân tán có tăng không.\n\n$$UCL = \\bar{\\bar{X}} + A_2 \\bar{R}, \\quad LCL = \\bar{\\bar{X}} - A_2 \\bar{R}$$\n\n$\\bar{\\bar{X}}$ là trung bình của các trung bình mẫu, $\\bar{R}$ là khoảng biến thiên trung bình. $A_2$ tra bảng theo cỡ mẫu: mẫu 4 là 0,729, mẫu 5 là 0,577.\n\n> [!EXAMPLE] Ví dụ 1: Biểu đồ cho máy rót nước (đơn vị: ml)\n> **Lấy 20 mẫu, mỗi mẫu 5 chai.** Trung bình chung 500, khoảng biến thiên trung bình 6.\n> **Giới hạn cho trung bình:** 500 ± 0,577 × 6, tức từ 496,54 đến 503,46.\n> **Giới hạn trên cho khoảng biến thiên:** 2,114 × 6 = 12,7. Giới hạn dưới là 0.\n> **Mẫu mới có trung bình 499:** nằm trong giới hạn, **không chỉnh máy**.\n> **Mẫu khác có trung bình 495,8:** vượt giới hạn dưới, dừng lại tìm nguyên nhân.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Nhưng điểm nằm trong giới hạn chưa đủ. Hãy tìm nguyên nhân cả khi có **dấu hiệu bất thường**: khoảng 8 điểm liên tiếp ở cùng một phía, 6 điểm liên tiếp cùng tăng, hoặc các điểm lên xuống theo ca.\n\n**Dữ liệu đếm** dùng biểu đồ khác: **biểu đồ p** cho tỷ lệ sản phẩm lỗi, **biểu đồ c** cho số lỗi trên một đơn vị, ví dụ số vết xước trên một cánh cửa.\n\n## 3. Ổn định chưa chắc đạt yêu cầu\n\n**Giới hạn kiểm soát** do quá trình tự nói ra. **Giới hạn kỹ thuật** do khách hoặc thiết kế đặt ra. Hai thứ này khác nhau. Chỉ số năng lực nối chúng lại:\n\n$$C_p = \\frac{USL - LSL}{6\\sigma}, \\quad C_{pk} = \\min\\left(\\frac{USL - \\mu}{3\\sigma}, \\frac{\\mu - LSL}{3\\sigma}\\right)$$\n\n> [!EXAMPLE] Ví dụ 2: Máy có đủ năng lực không? (đơn vị: ml)\n> **Yêu cầu của khách:** từ 490 đến 510. **Độ lệch chuẩn ước lượng:** 6 chia 2,326 = 2,58.\n> **Cp:** 20 chia (6 × 2,58) = 1,29. Thường người ta muốn ít nhất 1,33, nên máy gần đạt.\n> **Khi trung bình đúng 500:** Cpk cũng bằng 1,29.\n> **Khi trung bình trôi lên 504:** Cpk = (510 − 504) chia (3 × 2,58) = 0,78.\n> **Ý nghĩa:** độ phân tán không đổi, nhưng lệch tâm làm nhiều chai vượt mức. Chỉnh về giữa trước, sau đó mới tìm cách giảm phân tán.\n\n**Six Sigma** là chương trình cải tiến nhằm đưa số lỗi xuống rất thấp, theo năm bước: xác định, đo, phân tích, cải tiến, kiểm soát.\n\n## 4. Bảy công cụ chất lượng\n\n| Công cụ | Trả lời câu hỏi |\n| :--- | :--- |\n| Phiếu kiểm tra | Lỗi gì, bao nhiêu, ở đâu? |\n| Biểu đồ Pareto | Nên sửa lỗi nào trước? |\n| Biểu đồ nhân quả | Có thể do đâu? |\n| Lưu đồ | Quy trình đang chạy thế nào? |\n| Biểu đồ phân bố | Số đo phân tán ra sao? |\n| Biểu đồ phân tán | Hai yếu tố có liên quan không? |\n| Biểu đồ kiểm soát | Quá trình có ổn định không? |\n\n> [!EXAMPLE] Ví dụ 3: Pareto cho xưởng may\n> **200 lỗi trong tháng:** đường may lệch 90, sót chỉ 60, bẩn vải 25, sai cỡ 15, khác 10.\n> **Tỷ lệ cộng dồn:** 45%, 75%, 87,5%, 95%, 100%.\n> **Quyết định:** tập trung vào hai lỗi đầu, vì chúng chiếm 75%.\n> **Giảm một nửa hai lỗi này:** bớt 75 lỗi. Xóa hết ba nhóm còn lại chỉ bớt 50 lỗi.\n> **Cân nhắc thêm:** nếu \"sai cỡ\" gây trả hàng đắt nhất, hãy vẽ lại biểu đồ theo **tiền** thay vì theo số lỗi.\n\n**Kiểm tra mẫu khi nhận hàng** vẫn hữu ích khi thử nghiệm làm hỏng sản phẩm hoặc lô hàng rất lớn. Nhưng nó chỉ chia rủi ro giữa người mua và người bán, không làm sản phẩm tốt hơn.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=52qJ-AcdkdA",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i08_art3",
      "moduleId": "ops_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.3: Dọn nhà xưởng thì liên quan gì đến lợi nhuận?",
      "summary": "Áp dụng nhóm chất lượng, chương trình 5S, Kaizen và nắm luật chất lượng sản phẩm mới của Việt Nam.",
      "contentText": "> Câu hỏi của bài: **giám đốc nói 5S chỉ là tổng vệ sinh. Làm sao chứng minh nó đáng tiền?**\n\nHọc xong bài này, bạn tổ chức được một chương trình 5S và một nhóm chất lượng, có số liệu trước và sau *(CLO1, CLO4, CLO5)*.\n\n## 1. Chương trình 5S\n\n1. **Sàng lọc (Seiri):** bỏ những thứ không cần.\n2. **Sắp xếp (Seiton):** mỗi thứ một chỗ, ai cũng tìm thấy.\n3. **Sạch sẽ (Seiso):** lau dọn cũng là lúc phát hiện rò dầu, ốc lỏng.\n4. **Săn sóc (Seiketsu):** biến ba việc trên thành chuẩn, có hình mẫu và người phụ trách.\n5. **Sẵn sàng (Shitsuke):** giữ thành thói quen.\n\n**Cách bắt đầu:** chọn một khu nhỏ, chụp ảnh trước, đo thời gian tìm đồ. Gắn **thẻ đỏ** vào thứ nghi là không cần, sau 30 ngày không ai dùng thì chuyển đi. Vẽ vạch và dán nhãn. Mỗi tuần chấm điểm một lần. Không vứt đồ của người khác khi chưa hỏi.\n\n> [!EXAMPLE] Ví dụ 1: Tính tiền cho 5S\n> **Tổ bảo trì 12 người,** mỗi người mất 15 phút mỗi ngày để tìm dụng cụ, làm 250 ngày mỗi năm.\n> **Thời gian mất:** 12 × 15 × 250 = 45.000 phút = 750 giờ.\n> **Tính tiền** với 60 nghìn đồng mỗi giờ: 45 triệu đồng mỗi năm.\n> **Sau 5S,** mỗi người chỉ mất 4 phút: 200 giờ, tức 12 triệu đồng.\n> **Tiết kiệm:** 33 triệu đồng mỗi năm. Chi phí kệ, nhãn và vạch sơn là 10 triệu đồng, hoàn vốn sau khoảng 4 tháng.\n> **Điều kiện:** 550 giờ dư ra phải được dùng cho việc có ích, ví dụ bảo trì phòng ngừa.\n\nĐó là câu trả lời cho câu hỏi đầu bài: đừng nói \"xưởng sạch hơn\", hãy đo **thời gian tìm đồ, số tai nạn, số lần dừng máy** trước và sau.\n\n## 2. Nhóm chất lượng\n\n**Nhóm chất lượng (QC circle)** gồm khoảng 5 đến 10 người cùng khu làm việc, tự nguyện gặp nhau đều đặn để giải quyết vấn đề của chính họ. Các bước: chọn vấn đề, thu thập số liệu, tìm nguyên nhân, thử giải pháp, đo kết quả, chuẩn hóa, trình bày.\n\n> [!EXAMPLE] Ví dụ 2: Nhóm chất lượng ở xưởng đóng gói\n> **Vấn đề:** 4% trong 50.000 hộp mỗi tháng bị móp. Mỗi hộp hỏng tốn 30 nghìn đồng.\n> **Chi phí:** 2.000 hộp × 30 nghìn = 60 triệu đồng mỗi tháng.\n> **Tìm nguyên nhân** bằng biểu đồ nhân quả: phần lớn hộp móp khi xếp quá 6 tầng.\n> **Giải pháp:** kẻ vạch giới hạn 5 tầng, thêm tấm lót giữa.\n> **Sau hai tháng:** tỷ lệ còn 1,5%, tức 750 hộp, 22,5 triệu đồng. Tiết kiệm 37,5 triệu đồng mỗi tháng.\n> **Giữ kết quả:** đưa vạch 5 tầng vào hướng dẫn công việc và theo dõi bằng biểu đồ p.\n\nNhóm hay thất bại khi quản lý không trả lời đề xuất, khi bắt buộc tham gia ngoài giờ mà không trả công, hoặc khi dùng kết quả để tìm người đổ lỗi.\n\n## 3. Kaizen và hệ thống tinh gọn\n\n**Kaizen** là cải tiến nhỏ, liên tục, do chính người làm việc đề xuất. **Sản xuất tinh gọn** tìm và bỏ lãng phí: sản xuất thừa, chờ đợi, vận chuyển, gia công thừa, tồn kho, thao tác thừa, sản phẩm lỗi và bỏ phí năng lực của con người.\n\n**Năm lần hỏi vì sao** giúp đi từ triệu chứng đến gốc rễ. Máy dừng vì cháy cầu chì. Cầu chì cháy vì quá tải. Quá tải vì ổ trục khô dầu. Khô dầu vì bơm dầu yếu. Bơm yếu vì cặn lọt vào do không có lưới lọc. Thay cầu chì thì mai lại cháy, còn gắn lưới lọc thì hết.\n\n**Chống sai lỗi (Poka-yoke)** làm cho lỗi khó xảy ra: phích cắm chỉ vào được một chiều, máy không chạy khi cửa còn mở.\n\n> [!TIP] Góc nhìn Việt Nam\n> Luật số **78/2025/QH15** sửa đổi Luật Chất lượng sản phẩm, hàng hóa, có hiệu lực từ **01/01/2026**. Hàng hóa được quản lý theo ba mức rủi ro: thấp, trung bình và cao. Mức thấp thì doanh nghiệp tự công bố tiêu chuẩn áp dụng. Mức cao phải được tổ chức do nhà nước chỉ định chứng nhận và phải truy xuất được nguồn gốc. Người bán hàng trên mạng phải công khai thông tin về chất lượng và nguồn gốc.\n> Nguồn: [Luật sư Việt Nam, 2025](https://lsvn.vn/tu-01-01-2026-phan-biet-san-pham-hang-hoa-theo-03-muc-do-rui-ro-ve-kha-nang-quan-ly-a160818.html), [Báo Nhân Dân, 2025](https://nhandan.vn/post-887856.html)\n\n## 4. Trách nhiệm khi phát hiện lỗi\n\nKhi sản phẩm lỗi có thể gây hại, thứ tự ưu tiên là: **dừng bán, báo cho khách và cơ quan quản lý, thu hồi, tìm nguyên nhân gốc**, sau đó mới bàn đến chi phí. Giấu lỗi có thể giữ được doanh thu một quý nhưng làm hại con người và mất niềm tin nhiều năm. Người báo lỗi cần được bảo vệ, không bị phạt.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm giới hạn kiểm soát với giới hạn kỹ thuật.** Một bên do quá trình, một bên do khách hàng.\n> **Xếp chi phí bảo hành vào sai hỏng bên trong.** Hàng đã đến tay khách là sai hỏng bên ngoài.\n> **Nói quá trình ổn định thì chắc chắn đạt yêu cầu.** Máy có thể rất ổn định ở mức sai.\n> **Kể 5S như khẩu hiệu** mà không có số đo trước và sau.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Trung bình chung 80, khoảng biến thiên trung bình 5, mẫu 4 (hệ số 0,729). Giới hạn trên và dưới?\n2. Chi phí đào tạo 40, kiểm tra 60, làm lại 90, bảo hành 110 (triệu đồng). Tỷ lệ chi phí sai hỏng trong tổng?\n3. Quy trình 3 bước, mỗi bước đạt 95%. Tỷ lệ đạt cả quy trình?\n\n*Đáp án: (1) 83,65 và 76,36. (2) 200 chia 300 = 66,7%. (3) 0,95 mũ 3 = 85,7%.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [ASQ, Seven Basic Quality Tools](https://asq.org/quality-resources/seven-basic-quality-tools) và [Cost of Quality](https://asq.org/quality-resources/cost-of-quality).\n- [NIST, Variables Control Charts](https://www.itl.nist.gov/div898/handbook/pmc/section3/pmc32.htm).\n- [LibreTexts, Managing Quality](https://biz.libretexts.org/Bookshelves/Management/Introduction_to_Operations_Management/05%3A_Managing_Quality).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i08_fc",
      "moduleId": "ops_m08",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 8: Quản lý chất lượng (6 thẻ)",
      "summary": "Ghi nhớ chi phí chất lượng, biểu đồ kiểm soát, năng lực quá trình, 5S và nhóm chất lượng.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ops_fc08_1",
            "front": "Chất lượng là gì theo cách hiểu của ISO 9000?",
            "back": "Mức độ các đặc tính của sản phẩm hoặc dịch vụ đáp ứng yêu cầu."
          },
          {
            "id": "ops_fc08_2",
            "front": "Bốn nhóm chi phí chất lượng?",
            "back": "Phòng ngừa, đánh giá, sai hỏng bên trong và sai hỏng bên ngoài."
          },
          {
            "id": "ops_fc08_3",
            "front": "Giới hạn kiểm soát khác giới hạn kỹ thuật thế nào?",
            "back": "Giới hạn kiểm soát tính từ dữ liệu của quá trình. Giới hạn kỹ thuật do khách hàng hoặc thiết kế đặt ra."
          },
          {
            "id": "ops_fc08_4",
            "front": "Cpk khác Cp ở điểm nào?",
            "back": "Cpk xét cả việc trung bình có lệch khỏi tâm hay không. Cp chỉ xét độ phân tán."
          },
          {
            "id": "ops_fc08_5",
            "front": "Năm chữ S gồm những gì?",
            "back": "Sàng lọc, sắp xếp, sạch sẽ, săn sóc và sẵn sàng."
          },
          {
            "id": "ops_fc08_6",
            "front": "Biểu đồ Pareto giúp gì?",
            "back": "Chỉ ra số ít nguyên nhân gây ra phần lớn vấn đề, để sửa chúng trước."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i08_quiz",
      "moduleId": "ops_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 8: Quản lý chất lượng (6 câu • 15 phút)",
      "summary": "Kiểm tra chi phí chất lượng, SPC, năng lực quá trình, Pareto, 5S và nhóm chất lượng.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "ops_q08_1",
            "type": "SINGLE_CHOICE",
            "content": "Chi phí đào tạo công nhân để tránh lỗi thuộc nhóm:",
            "options": [
              {
                "id": "a",
                "text": "phòng ngừa"
              },
              {
                "id": "b",
                "text": "đánh giá"
              },
              {
                "id": "c",
                "text": "sai hỏng bên trong"
              },
              {
                "id": "d",
                "text": "sai hỏng bên ngoài"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phòng ngừa là chi phí bỏ ra trước để lỗi không xảy ra.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "ops_q08_2",
            "type": "SINGLE_CHOICE",
            "content": "Trung bình chung 200, khoảng biến thiên trung bình 10, cỡ mẫu 5 (hệ số 0,577). Giới hạn trên của biểu đồ trung bình là:",
            "options": [
              {
                "id": "a",
                "text": "210"
              },
              {
                "id": "b",
                "text": "200,58"
              },
              {
                "id": "c",
                "text": "257,7"
              },
              {
                "id": "d",
                "text": "205,77"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "200 + 0,577 × 10 = 205,77.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "ops_q08_3",
            "type": "SINGLE_CHOICE",
            "content": "Yêu cầu kỹ thuật từ 40 đến 52, trung bình 48, độ lệch chuẩn 1,5. Cpk gần nhất với:",
            "options": [
              {
                "id": "a",
                "text": "1,33"
              },
              {
                "id": "b",
                "text": "0,89"
              },
              {
                "id": "c",
                "text": "1,78"
              },
              {
                "id": "d",
                "text": "0,67"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "(52 − 48) chia 4,5 = 0,89 và (48 − 40) chia 4,5 = 1,78. Lấy số nhỏ hơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "ops_q08_4",
            "type": "SINGLE_CHOICE",
            "content": "Trước cải tiến, chi phí chất lượng gồm phòng ngừa 20, đánh giá 30, sai hỏng 150. Sau cải tiến là 50, 40 và 60 (triệu đồng). Tổng chi phí giảm:",
            "options": [
              {
                "id": "a",
                "text": "90 triệu đồng"
              },
              {
                "id": "b",
                "text": "40 triệu đồng"
              },
              {
                "id": "c",
                "text": "50 triệu đồng"
              },
              {
                "id": "d",
                "text": "150 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trước là 200, sau là 150. Giảm 50 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "ops_q08_5",
            "type": "SINGLE_CHOICE",
            "content": "Một mẫu có trung bình nằm trong giới hạn kiểm soát và không có dấu hiệu bất thường. Người vận hành nên:",
            "options": [
              {
                "id": "a",
                "text": "Chỉnh máy về đúng giá trị trung tâm"
              },
              {
                "id": "b",
                "text": "Dừng máy ngay"
              },
              {
                "id": "c",
                "text": "Loại bỏ cả lô hàng"
              },
              {
                "id": "d",
                "text": "Để máy chạy tiếp và lấy mẫu theo lịch"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Biến động ngẫu nhiên là bình thường. Chỉnh máy khi không cần sẽ làm tăng biến động.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "ops_q08_6",
            "type": "SINGLE_CHOICE",
            "content": "Phát hiện lô đồ chơi đã bán có chi tiết nhỏ dễ bong, trẻ có thể nuốt. Việc phải làm trước tiên là:",
            "options": [
              {
                "id": "a",
                "text": "Chờ có khiếu nại rồi mới xử lý"
              },
              {
                "id": "b",
                "text": "Giảm giá để bán nhanh số còn lại"
              },
              {
                "id": "c",
                "text": "Dừng bán, báo khách và thu hồi"
              },
              {
                "id": "d",
                "text": "Sửa hướng dẫn sử dụng trên trang web"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "An toàn của người dùng đứng trước chi phí. Tìm nguyên nhân gốc được làm song song sau khi đã chặn rủi ro.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=O5T4H8K_rwQ",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i09_art",
      "moduleId": "ops_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.1: Có chứng chỉ ISO 9001 thì sản phẩm chắc chắn tốt?",
      "summary": "Hiểu bộ tiêu chuẩn ISO 9000, bảy nguyên tắc quản lý chất lượng, vòng PDCA và tư duy dựa trên rủi ro.",
      "contentText": "> Câu hỏi của bài: **hai công ty cùng có chứng chỉ ISO 9001, nhưng một bên bị khách trả hàng liên tục. Chứng chỉ có vô nghĩa không?**\n\nHọc xong bài này, bạn giải thích được ISO 9001 chứng nhận điều gì và viết được mục tiêu chất lượng đo được *(CLO1, CLO4)*.\n\n## 1. Bộ tiêu chuẩn ISO 9000\n\n**ISO** là Tổ chức Tiêu chuẩn hóa Quốc tế. ISO viết tiêu chuẩn, **không cấp chứng chỉ**. Chứng chỉ do các tổ chức chứng nhận độc lập cấp.\n\n| Tiêu chuẩn | Dùng để |\n| :--- | :--- |\n| ISO 9000 | Giải thích khái niệm, nguyên tắc và từ vựng |\n| ISO 9001 | Nêu **yêu cầu** của hệ thống quản lý chất lượng, dùng để chứng nhận |\n| ISO 9004 | Hướng dẫn nâng cao chất lượng của tổ chức để thành công bền vững |\n| ISO 19011 | Hướng dẫn đánh giá hệ thống quản lý |\n\nISO 9001 áp dụng cho mọi loại tổ chức: nhà máy, bệnh viện, trường học, cơ quan nhà nước. Tiêu chuẩn nói **phải đạt điều gì**, còn làm thế nào thì tổ chức tự chọn.\n\nĐiều quan trọng nhất: ISO 9001 chứng nhận **hệ thống quản lý**, không chứng nhận **sản phẩm**. Nó nói rằng tổ chức có cách làm ổn định để đáp ứng yêu cầu và sửa sai. Nếu tổ chức đặt mục tiêu thấp hoặc làm hồ sơ đối phó thì sản phẩm vẫn có thể kém. Đó là câu trả lời cho câu hỏi đầu bài. Chứng chỉ có ý nghĩa khi hệ thống được dùng thật mỗi ngày. Hãy hỏi thêm: phạm vi chứng nhận gồm hoạt động nào, ai cấp, còn hạn không?\n\n## 2. Bảy nguyên tắc quản lý chất lượng\n\n1. **Hướng vào khách hàng.**\n2. **Sự lãnh đạo:** lãnh đạo tạo mục đích chung và điều kiện để mọi người làm được.\n3. **Sự tham gia của mọi người.**\n4. **Tiếp cận theo quá trình:** quản lý các hoạt động như một chuỗi liên kết.\n5. **Cải tiến.**\n6. **Ra quyết định dựa trên bằng chứng.**\n7. **Quản lý mối quan hệ** với nhà cung cấp và các bên liên quan.\n\nBạn đã gặp các nguyên tắc này trong những chương trước: quy trình ở Chương 1, bằng chứng bằng số liệu ở Chương 2, cải tiến ở Chương 8.\n\n## 3. Vòng PDCA\n\n- **Hoạch định (Plan):** đặt mục tiêu, xác định quá trình, rủi ro và nguồn lực.\n- **Thực hiện (Do):** làm theo kế hoạch.\n- **Kiểm tra (Check):** đo, so với mục tiêu.\n- **Hành động (Act):** sửa và cải tiến, rồi bắt đầu vòng mới.\n\n> [!EXAMPLE] Ví dụ 1: Mục tiêu chất lượng của công ty giao hàng\n> **Mục tiêu mơ hồ:** \"nâng cao chất lượng giao hàng\".\n> **Mục tiêu đo được:** \"tỷ lệ giao đúng hẹn đạt 95% trong quý 2, trưởng kho chịu trách nhiệm\".\n> **Kiểm tra:** 500 đơn, đúng hẹn 460, đạt 92%.\n> **Khoảng cách:** 95% của 500 là 475 đơn, còn thiếu 15 đơn.\n> **Phân tích 40 đơn trễ:** 26 đơn do xuất kho sau 15 giờ, 9 đơn sai địa chỉ, 5 đơn lý do khác.\n> **Hành động:** đổi giờ chốt đơn sang 14 giờ. Chỉ cần cứu 15 trong 26 đơn đó là đạt mục tiêu.\n\n## 4. Tư duy dựa trên rủi ro\n\nTiêu chuẩn yêu cầu tổ chức nghĩ trước về **rủi ro** (điều có thể làm hỏng mục tiêu) và **cơ hội** (điều có thể giúp đạt tốt hơn). Một cách đơn giản là chấm khả năng xảy ra và mức ảnh hưởng, mỗi thứ từ 1 đến 5, rồi nhân lại.\n\n> [!EXAMPLE] Ví dụ 2: Bảng rủi ro của bếp ăn trường học\n> **Tủ lạnh hỏng cuối tuần:** khả năng 3, ảnh hưởng 5, điểm 15.\n> **Nhân viên không rửa tay đúng cách:** khả năng 4, ảnh hưởng 5, điểm 20.\n> **Giao thiếu khăn giấy:** khả năng 4, ảnh hưởng 1, điểm 4.\n> **Ưu tiên:** xử lý rửa tay trước, bằng bồn rửa ngay lối vào, hướng dẫn bằng hình và kiểm tra ngẫu nhiên.\n> **Sau hai tháng:** khả năng giảm còn 2, điểm còn 10. Vẫn phải theo dõi vì ảnh hưởng không đổi.\n> **Giới hạn:** điểm số là ước lượng. Rủi ro có thể gây chết người luôn phải xử lý, dù điểm thấp.\n\nISO 9001 không bắt buộc dùng bảng chấm điểm này. Bạn chỉ cần chứng minh đã nhận ra rủi ro và có hành động tương xứng.\n\n## 5. Lợi ích và giới hạn\n\n**Lợi ích:** việc ít phụ thuộc vào một người, lỗi được sửa tận gốc, đủ điều kiện dự thầu hoặc bán cho khách lớn, người mới học việc nhanh. **Chi phí:** thời gian của nhân viên, tư vấn, phí đánh giá, bảo trì hệ thống. **Bẫy thường gặp:** viết quá nhiều giấy tờ không ai đọc, chỉ dọn dẹp trước ngày đánh giá, xem đây là việc của riêng phòng chất lượng.",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=3wzi8Dsbb88",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i09_art2",
      "moduleId": "ops_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.2: Chứng chỉ ISO 9001:2015 còn dùng được đến khi nào?",
      "summary": "Nắm cấu trúc ISO 9001, thay đổi của phiên bản 2026 và các bước xây dựng hệ thống.",
      "contentText": "> Câu hỏi của bài: **giáo trình dạy ISO 9001:2015, nhưng phiên bản 2026 đã ra đời. Bạn nên học và áp dụng bản nào?**\n\nHọc xong bài này, bạn lập được kế hoạch xây dựng hệ thống theo ISO 9001 và biết phải chuyển đổi những gì *(CLO4, CLO5)*.\n\n## 1. Cấu trúc của ISO 9001\n\nBa điều khoản đầu nói về phạm vi, tài liệu viện dẫn và thuật ngữ. Yêu cầu nằm ở điều khoản 4 đến 10, xếp theo vòng PDCA:\n\n| Điều khoản | Nội dung | PDCA |\n| :---: | :--- | :--- |\n| 4 | Bối cảnh của tổ chức, các bên quan tâm, phạm vi | Hoạch định |\n| 5 | Sự lãnh đạo, chính sách, vai trò | Hoạch định |\n| 6 | Hoạch định, rủi ro và cơ hội, mục tiêu, thay đổi | Hoạch định |\n| 7 | Hỗ trợ: nguồn lực, năng lực, nhận thức, thông tin dạng văn bản | Thực hiện |\n| 8 | Thực hiện: yêu cầu khách hàng, thiết kế, mua ngoài, sản xuất, giao hàng | Thực hiện |\n| 9 | Đánh giá kết quả: đo lường, đánh giá nội bộ, xem xét của lãnh đạo | Kiểm tra |\n| 10 | Cải tiến, sự không phù hợp và hành động khắc phục | Hành động |\n\n## 2. Phiên bản 2026 thay đổi gì?\n\nISO 9001:2026 được công bố ngày **16/09/2026**, thay cho bản 2015. Cấu trúc, cách tiếp cận theo quá trình, PDCA và tư duy dựa trên rủi ro đều được giữ. Các thay đổi chính theo tóm tắt của các tổ chức chứng nhận:\n\n- **Lãnh đạo và nhận thức (5.1.1, 7.3):** thêm yêu cầu về **văn hóa chất lượng** và **hành vi đạo đức**.\n- **Rủi ro và cơ hội (6.1):** tách thành hai phần riêng, để cơ hội không bị bỏ quên.\n- **Quản lý thay đổi (6.3):** yêu cầu rõ hơn.\n- **Biến đổi khí hậu (4.1, 4.2):** nội dung sửa đổi năm 2024 được đưa hẳn vào tiêu chuẩn.\n- **Cải tiến (10.1):** gộp hai mục cũ về cải tiến.\n- **Phụ lục A:** giải thích nhiều hơn để hiểu thống nhất.\n\n> [!TIP] Góc nhìn Việt Nam\n> Doanh nghiệp Việt Nam đang giữ chứng chỉ ISO 9001:2015 có **ba năm** để chuyển đổi. Theo kế hoạch được các tổ chức chứng nhận công bố, chứng chỉ bản 2015 hết giá trị sau **30/09/2029**. Chứng nhận lần đầu theo bản 2015 chỉ được cấp đến **31/03/2028**. Hãy hỏi tổ chức chứng nhận của bạn khi nào họ được công nhận để đánh giá theo bản 2026.\n> Nguồn: [DNV, 2026](https://www.dnv.us/assurance/Management-Systems/new-iso/transition/iso-9001-revision/), [Qfacts, 2026](https://qfacts.be/blog/iso-9001-2026-what-changes)\n\nĐó là câu trả lời cho câu hỏi đầu bài. Hãy học **cấu trúc chung** của hai bản, vì phần lớn giống nhau. Nếu xây hệ thống mới từ bây giờ, hãy theo bản 2026. Nếu đang có chứng chỉ 2015, đừng vội bỏ, hãy lập kế hoạch chuyển đổi.\n\n## 3. Các bước xây dựng hệ thống\n\n1. **Lãnh đạo cam kết**, chọn phạm vi và người phụ trách.\n2. **Đánh giá khoảng cách:** so hiện trạng với từng điều khoản.\n3. **Vẽ bản đồ quá trình**, xác định chủ quá trình và chỉ số đo.\n4. **Xác định rủi ro, cơ hội** và mục tiêu chất lượng.\n5. **Viết tài liệu vừa đủ:** chính sách, quy trình then chốt, biểu mẫu.\n6. **Đào tạo và chạy thử** ít nhất vài tháng để có hồ sơ thật.\n7. **Đánh giá nội bộ** và **xem xét của lãnh đạo**.\n8. **Đánh giá chứng nhận** hai giai đoạn: xem tài liệu, rồi đánh giá tại chỗ.\n9. **Duy trì:** đánh giá giám sát hằng năm, chứng nhận lại sau ba năm.\n\n> [!EXAMPLE] Ví dụ 1: Kế hoạch 9 tháng cho công ty 60 người\n> **Tháng 1:** đánh giá khoảng cách, thấy đạt 38 trong 60 yêu cầu trong bảng kiểm nội bộ, tức 63%.\n> **Tháng 2 đến 4:** sửa 22 điểm còn thiếu, ưu tiên điểm liên quan đến khách hàng và an toàn.\n> **Tháng 5 đến 7:** chạy thử, thu hồ sơ. **Tháng 8:** đánh giá nội bộ và họp lãnh đạo.\n> **Tháng 9:** đánh giá chứng nhận.\n> **Ước tính công sức:** nhóm 5 người, mỗi người 4 giờ mỗi tuần trong 36 tuần = 720 giờ.\n> **Lưu ý:** số 60 yêu cầu là cách công ty tự chia bảng kiểm, không phải con số của tiêu chuẩn.\n\n## 4. Sự không phù hợp và hành động khắc phục\n\n**Khắc phục tạm thời** xử lý lỗi vừa xảy ra. **Hành động khắc phục** loại bỏ nguyên nhân để lỗi không lặp lại. Hai việc này khác nhau và cần cả hai.\n\n> [!EXAMPLE] Ví dụ 2: Khách nhận sai nhãn trên 120 thùng hàng\n> **Khắc phục tạm thời:** đổi 120 thùng, xin lỗi khách, kiểm tra 480 thùng cùng lô còn trong kho.\n> **Hỏi vì sao:** nhãn sai vì công nhân lấy nhầm cuộn. Nhầm vì hai cuộn để cạnh nhau và giống nhau. Để cạnh nhau vì không có quy định vị trí.\n> **Hành động khắc phục:** tách khu để nhãn, thêm bước quét mã trước khi in.\n> **Kiểm tra hiệu lực sau ba tháng:** 0 lỗi trong 9.000 thùng.\n> **Cách làm sai:** ghi \"đã nhắc nhở công nhân\" rồi đóng hồ sơ.\n\n## 5. Đánh giá và đạo đức\n\nNgười đánh giá phải **độc lập** với việc mình đánh giá, dựa trên bằng chứng và giữ bí mật. Đánh giá để tìm chỗ yếu của hệ thống, không để bắt lỗi cá nhân. Ghi lùi ngày hồ sơ, mua chứng chỉ hoặc quảng cáo sai phạm vi chứng nhận đều là lừa dối khách hàng.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nói sản phẩm được chứng nhận ISO 9001.** Chỉ hệ thống quản lý được chứng nhận.\n> **Nói ISO cấp chứng chỉ.** Tổ chức chứng nhận độc lập mới cấp.\n> **Liệt kê tám nguyên tắc.** Từ bản 2015 chỉ còn bảy nguyên tắc.\n> **Coi sửa hàng lỗi là hành động khắc phục.** Phải loại bỏ nguyên nhân.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Mục tiêu giao đúng hẹn 96%. Trong 250 đơn có 235 đơn đúng hẹn. Còn thiếu bao nhiêu đơn?\n2. Rủi ro có khả năng 2 và ảnh hưởng 4. Điểm là bao nhiêu, so với rủi ro 3 và 3?\n3. Đánh giá nội bộ thuộc điều khoản nào và bước nào của PDCA?\n\n*Đáp án: (1) 240 − 235 = 5 đơn. (2) 8, thấp hơn 9. (3) Điều khoản 9, bước Kiểm tra.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [ISO, ISO 9000 family](https://www.iso.org/standards/popular/iso-9000-family) và [Quality management](https://www.iso.org/quality-management).\n- [eScert, ISO 9001:2026 changes and transition](https://escert.com/en/blog/iso-9001-2026-changes-and-transition/).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i09_fc",
      "moduleId": "ops_m09",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 9: Hệ thống quản lý chất lượng ISO 9001 (6 thẻ)",
      "summary": "Ghi nhớ bộ ISO 9000, bảy nguyên tắc, PDCA, cấu trúc điều khoản và mốc chuyển đổi.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ops_fc09_1",
            "front": "ISO 9001 chứng nhận điều gì?",
            "back": "Hệ thống quản lý chất lượng của tổ chức, không phải sản phẩm."
          },
          {
            "id": "ops_fc09_2",
            "front": "Bảy nguyên tắc quản lý chất lượng?",
            "back": "Hướng vào khách hàng, lãnh đạo, sự tham gia, tiếp cận theo quá trình, cải tiến, quyết định dựa trên bằng chứng và quản lý mối quan hệ."
          },
          {
            "id": "ops_fc09_3",
            "front": "PDCA gồm những bước nào?",
            "back": "Hoạch định, thực hiện, kiểm tra và hành động."
          },
          {
            "id": "ops_fc09_4",
            "front": "Các yêu cầu của ISO 9001 nằm ở điều khoản nào?",
            "back": "Điều khoản 4 đến 10."
          },
          {
            "id": "ops_fc09_5",
            "front": "ISO 9001:2026 thêm nhấn mạnh gì về lãnh đạo?",
            "back": "Văn hóa chất lượng và hành vi đạo đức."
          },
          {
            "id": "ops_fc09_6",
            "front": "Hành động khắc phục khác sửa lỗi tạm thời thế nào?",
            "back": "Hành động khắc phục loại bỏ nguyên nhân để lỗi không lặp lại. Sửa lỗi tạm thời chỉ xử lý lỗi vừa xảy ra."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i09_quiz",
      "moduleId": "ops_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 9: Hệ thống quản lý chất lượng ISO 9001 (6 câu • 12 phút)",
      "summary": "Kiểm tra bộ ISO 9000, nguyên tắc, PDCA, điều khoản và chuyển đổi phiên bản.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ops_q09_1",
            "type": "SINGLE_CHOICE",
            "content": "Tiêu chuẩn nào nêu yêu cầu và được dùng để chứng nhận?",
            "options": [
              {
                "id": "a",
                "text": "ISO 9000"
              },
              {
                "id": "b",
                "text": "ISO 9004"
              },
              {
                "id": "c",
                "text": "ISO 9001"
              },
              {
                "id": "d",
                "text": "ISO 19011"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "ISO 9000 nói về từ vựng, ISO 9004 và ISO 19011 là hướng dẫn. Chỉ ISO 9001 nêu yêu cầu để chứng nhận.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "ops_q09_2",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu tỷ lệ lỗi tối đa 2%. Tháng này kiểm 1.500 sản phẩm và có 42 lỗi. Cách viết đúng ở bước Kiểm tra là:",
            "options": [
              {
                "id": "a",
                "text": "Tỷ lệ lỗi 2,8%, chưa đạt, vượt 12 sản phẩm"
              },
              {
                "id": "b",
                "text": "Tỷ lệ lỗi 2,8%, đạt mục tiêu"
              },
              {
                "id": "c",
                "text": "Tỷ lệ lỗi 4,2%, vượt 22 sản phẩm"
              },
              {
                "id": "d",
                "text": "Chất lượng khá tốt, cần cố gắng thêm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "42 chia 1.500 = 2,8%. Mức cho phép là 30 sản phẩm, nên vượt 12.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "ops_q09_3",
            "type": "SINGLE_CHOICE",
            "content": "Hai rủi ro: P có khả năng 2, ảnh hưởng 5. Q có khả năng 4, ảnh hưởng 3. Theo cách nhân điểm, nên ưu tiên:",
            "options": [
              {
                "id": "a",
                "text": "P, vì ảnh hưởng lớn hơn"
              },
              {
                "id": "b",
                "text": "Hai rủi ro ngang nhau"
              },
              {
                "id": "c",
                "text": "Không rủi ro nào"
              },
              {
                "id": "d",
                "text": "Q, vì 12 lớn hơn 10"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "P được 10 điểm, Q được 12 điểm. Tuy vậy vẫn cần xem lại P nếu có thể gây hại nghiêm trọng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "ops_q09_4",
            "type": "SINGLE_CHOICE",
            "content": "Một công ty quảng cáo \"nước giải khát của chúng tôi được chứng nhận ISO 9001\". Câu này sai vì:",
            "options": [
              {
                "id": "a",
                "text": "ISO 9001 chỉ dành cho nhà máy thép"
              },
              {
                "id": "b",
                "text": "ISO 9001 chứng nhận hệ thống quản lý, không chứng nhận sản phẩm"
              },
              {
                "id": "c",
                "text": "ISO 9001 đã bị hủy bỏ"
              },
              {
                "id": "d",
                "text": "chỉ cơ quan nhà nước mới có ISO 9001"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Công ty có thể nói hệ thống quản lý của mình được chứng nhận, kèm phạm vi, không nói sản phẩm được chứng nhận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "ops_q09_5",
            "type": "SINGLE_CHOICE",
            "content": "Chứng chỉ ISO 9001:2015 còn hạn của một công ty nên được xử lý thế nào vào đầu năm 2027?",
            "options": [
              {
                "id": "a",
                "text": "Coi như hết giá trị ngay"
              },
              {
                "id": "b",
                "text": "Dùng mãi mãi không cần đổi"
              },
              {
                "id": "c",
                "text": "Vẫn dùng và lập kế hoạch chuyển sang bản 2026 trong thời gian cho phép"
              },
              {
                "id": "d",
                "text": "Nộp lại cho ISO ở Geneva"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Có giai đoạn chuyển đổi ba năm. Theo kế hoạch đã công bố, chứng chỉ bản 2015 hết giá trị sau 30/09/2029.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "ops_q09_6",
            "type": "SINGLE_CHOICE",
            "content": "Trước ngày đánh giá, trưởng nhóm bảo bạn ký bù biên bản kiểm tra của ba tháng chưa làm. Bạn nên:",
            "options": [
              {
                "id": "a",
                "text": "Ký vì ai cũng làm vậy"
              },
              {
                "id": "b",
                "text": "Ký nhưng ghi ngày hôm nay"
              },
              {
                "id": "c",
                "text": "Xóa toàn bộ biểu mẫu"
              },
              {
                "id": "d",
                "text": "Từ chối ký bù, ghi nhận đó là sự không phù hợp và lập hành động khắc phục"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hồ sơ giả là gian lận. Báo đúng thiếu sót giúp hệ thống được sửa và giữ uy tín khi đánh giá.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i09_essay",
      "moduleId": "ops_m09",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận nhóm (50%): Cải tiến vận hành và hệ thống chất lượng",
      "summary": "Phân tích vận hành, chất lượng và đề xuất hệ thống theo ISO 9001 cho một tổ chức, chấm theo rubric tiểu luận của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung, phép tính và lập luận phải do bạn làm. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nNhóm 3 đến 5 người viết tiểu luận 4.000 đến 5.000 chữ: **cải tiến vận hành và xây dựng hệ thống quản lý chất lượng cho một tổ chức** *(CLO1, CLO2, CLO3, CLO4, CLO5)*.\n\n**Cấu trúc đề nghị:**\n\n1. **Mở đầu:** tổ chức, vấn đề, câu trả lời ngắn của nhóm.\n2. **Phân tích vận hành:** quy trình, dự báo nhu cầu, công suất, và ít nhất một trong ba phần: mặt bằng, tồn kho, điều độ.\n3. **Phân tích chất lượng:** chi phí chất lượng, biểu đồ Pareto, và biểu đồ nhân quả hoặc biểu đồ kiểm soát từ số liệu của nhóm.\n4. **Áp dụng ISO 9001:** bản đồ quá trình, ba mục tiêu đo được, năm rủi ro kèm hành động, đánh giá khoảng cách theo điều khoản 4 đến 10. Ghi rõ dùng bản 2015 hay 2026 và vì sao.\n5. **Đề xuất:** kế hoạch 6 tháng, chi phí, lợi ích, ai chịu trách nhiệm.\n6. **Kết luận:** điều kiện để đề xuất thành công, giới hạn của bài, tác động đến người lao động và môi trường.\n\nDùng ít nhất 8 nguồn, trong đó có 3 sách hoặc bài báo học thuật và 1 văn bản pháp luật còn hiệu lực. Trích dẫn theo APA 7. Hãy mở từng nguồn để chắc rằng nó tồn tại và nói đúng điều bạn viết.\n\n**Phụ lục bắt buộc:** bảng tính gốc và bảng phân công công việc của nhóm.\n\n**Cách nộp:** dán đường dẫn tài liệu và bảng tính (cho phép xem), kèm tóm tắt 200 chữ.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc hợp lý",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ sáu phần, cân đối và nối nhau hợp lý."
          },
          {
            "criterion": "Diễn giải và phân tích",
            "weightPercent": 50,
            "maxPoints": 5,
            "description": "Số liệu rõ nguồn, phép tính đúng, áp dụng đúng công cụ vận hành, chất lượng và ISO 9001."
          },
          {
            "criterion": "Lập luận",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Đề xuất đi từ bằng chứng, có so sánh phương án và trả lời ý phản biện."
          },
          {
            "criterion": "Kết luận",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Khuyến nghị cụ thể, nêu điều kiện áp dụng, giới hạn và tác động đến con người."
          },
          {
            "criterion": "Hình thức trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Văn phong rõ, trích dẫn APA 7 đúng, nguồn có thật, có phụ lục bảng tính."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_operations_077432",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "ops_i09_final_quiz",
      "moduleId": "ops_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Quản trị sản xuất và chất lượng (16 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả 9 chương trước khi nộp tiểu luận.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "ops_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Xưởng có 5 người, mỗi người làm 8 giờ, tạo ra 320 sản phẩm. Năng suất lao động là:",
            "options": [
              {
                "id": "a",
                "text": "64 sản phẩm mỗi giờ công"
              },
              {
                "id": "b",
                "text": "8 sản phẩm mỗi giờ công"
              },
              {
                "id": "c",
                "text": "40 sản phẩm mỗi giờ công"
              },
              {
                "id": "d",
                "text": "0,125 sản phẩm mỗi giờ công"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "320 chia (5 × 8) = 320 chia 40 = 8 sản phẩm mỗi giờ công.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Quy trình có điểm nghẽn ở khâu sấy. Mua thêm máy đóng gói sẽ:",
            "options": [
              {
                "id": "a",
                "text": "tăng đầu ra gấp đôi"
              },
              {
                "id": "b",
                "text": "làm khâu sấy nhanh hơn"
              },
              {
                "id": "c",
                "text": "không làm tăng đầu ra"
              },
              {
                "id": "d",
                "text": "giảm thời gian sấy"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đầu ra do bước chậm nhất quyết định. Cải thiện khâu khác chỉ tạo thêm thời gian rảnh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Dự báo tháng này 300, thực tế 340, hệ số san bằng 0,3. Dự báo tháng tới là:",
            "options": [
              {
                "id": "a",
                "text": "312"
              },
              {
                "id": "b",
                "text": "328"
              },
              {
                "id": "c",
                "text": "340"
              },
              {
                "id": "d",
                "text": "288"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "300 + 0,3 × 40 = 312.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Phương trình xu hướng là 50 + 6x, với x là số thứ tự năm. Dự báo năm thứ 7 là:",
            "options": [
              {
                "id": "a",
                "text": "56"
              },
              {
                "id": "b",
                "text": "63"
              },
              {
                "id": "c",
                "text": "86"
              },
              {
                "id": "d",
                "text": "92"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "50 + 6 × 7 = 92.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên theo dõi tín hiệu theo dõi chứ không chỉ MAD?",
            "options": [
              {
                "id": "a",
                "text": "Vì MAD luôn bằng 0"
              },
              {
                "id": "b",
                "text": "Vì MAD chỉ dùng cho dịch vụ"
              },
              {
                "id": "c",
                "text": "Vì MAD không cho biết dự báo có lệch về một phía hay không"
              },
              {
                "id": "d",
                "text": "Vì tín hiệu theo dõi không cần dữ liệu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "MAD lấy trị tuyệt đối nên mất dấu. Tín hiệu theo dõi giữ dấu nên phát hiện được sai số cùng chiều.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Chi phí cố định 600 triệu đồng, giá 200 nghìn đồng, biến phí 120 nghìn đồng. Điểm hòa vốn là:",
            "options": [
              {
                "id": "a",
                "text": "3.000 sản phẩm"
              },
              {
                "id": "b",
                "text": "7.500 sản phẩm"
              },
              {
                "id": "c",
                "text": "5.000 sản phẩm"
              },
              {
                "id": "d",
                "text": "1.875 sản phẩm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "600.000 chia (200 − 120) = 7.500 sản phẩm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Cần 9.000 giờ máy mỗi năm. Mỗi máy có 2.400 giờ, dự phòng 25%. Số máy cần mua là:",
            "options": [
              {
                "id": "a",
                "text": "4"
              },
              {
                "id": "b",
                "text": "3"
              },
              {
                "id": "c",
                "text": "5"
              },
              {
                "id": "d",
                "text": "6"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mỗi máy dùng được 2.400 × 0,75 = 1.800 giờ. 9.000 chia 1.800 = 5 máy.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Lợi ích chính của phương án \"xây nhỏ, chừa chỗ mở rộng\" là:",
            "options": [
              {
                "id": "a",
                "text": "chi phí mỗi sản phẩm luôn thấp nhất"
              },
              {
                "id": "b",
                "text": "không cần dự báo nhu cầu"
              },
              {
                "id": "c",
                "text": "loại bỏ mọi rủi ro"
              },
              {
                "id": "d",
                "text": "giữ quyền quyết định sau khi biết thêm về thị trường"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khả năng đổi ý khi có thông tin mới có giá trị, nhất là khi nhu cầu chưa chắc chắn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Nơi K tốn 2 + 0,08 × Q, nơi L tốn 5 + 0,05 × Q (tỷ đồng, Q tính bằng nghìn sản phẩm). Kế hoạch 120 nghìn sản phẩm thì nên chọn:",
            "options": [
              {
                "id": "a",
                "text": "L, tốn 11 tỷ đồng"
              },
              {
                "id": "b",
                "text": "K, tốn 11,6 tỷ đồng"
              },
              {
                "id": "c",
                "text": "K, tốn 9,6 tỷ đồng"
              },
              {
                "id": "d",
                "text": "L, tốn 6 tỷ đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "K tốn 2 + 9,6 = 11,6. L tốn 5 + 6 = 11. Chọn L.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Tổng thời gian công việc 420 giây, thời gian chu kỳ 90 giây. Số trạm ít nhất là:",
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
                "text": "6"
              },
              {
                "id": "d",
                "text": "7"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "420 chia 90 = 4,67, làm tròn lên 5.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Nhu cầu 4.500 cái mỗi năm, chi phí đặt 40, chi phí tồn trữ 4. EOQ là:",
            "options": [
              {
                "id": "a",
                "text": "212 cái"
              },
              {
                "id": "b",
                "text": "900 cái"
              },
              {
                "id": "c",
                "text": "300 cái"
              },
              {
                "id": "d",
                "text": "90 cái"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Căn bậc hai của (2 × 4.500 × 40 chia 4) = căn bậc hai của 90.000 = 300.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Khoản nào là chi phí sai hỏng bên ngoài?",
            "options": [
              {
                "id": "a",
                "text": "Đào tạo công nhân"
              },
              {
                "id": "b",
                "text": "Kiểm tra nguyên liệu đầu vào"
              },
              {
                "id": "c",
                "text": "Làm lại sản phẩm trước khi giao"
              },
              {
                "id": "d",
                "text": "Đổi hàng cho khách và bảo hành"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sai hỏng bên ngoài xảy ra sau khi sản phẩm đã đến tay khách.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Yêu cầu kỹ thuật từ 95 đến 107, độ lệch chuẩn 1,6, trung bình đúng giữa. Cp gần nhất với:",
            "options": [
              {
                "id": "a",
                "text": "1,25"
              },
              {
                "id": "b",
                "text": "2,50"
              },
              {
                "id": "c",
                "text": "0,80"
              },
              {
                "id": "d",
                "text": "7,50"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "(107 − 95) chia (6 × 1,6) = 12 chia 9,6 = 1,25.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Trong ISO 9001, \"xem xét của lãnh đạo\" thuộc bước nào của vòng PDCA?",
            "options": [
              {
                "id": "a",
                "text": "Hoạch định"
              },
              {
                "id": "b",
                "text": "Kiểm tra"
              },
              {
                "id": "c",
                "text": "Thực hiện"
              },
              {
                "id": "d",
                "text": "Hành động"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Xem xét của lãnh đạo nằm ở điều khoản 9, đánh giá kết quả, tương ứng bước Kiểm tra.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Nhà cung cấp rẻ hơn 15% nhưng dùng lao động trẻ em. Quyết định phù hợp là:",
            "options": [
              {
                "id": "a",
                "text": "Mua nhưng không công bố"
              },
              {
                "id": "b",
                "text": "Mua một nửa số lượng"
              },
              {
                "id": "c",
                "text": "Không mua và chọn nhà cung cấp tuân thủ pháp luật"
              },
              {
                "id": "d",
                "text": "Mua đến khi báo chí đưa tin"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Pháp luật và quyền con người là điều kiện bắt buộc khi chọn nhà cung cấp, không phải một mục để trừ điểm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ops_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm của bạn phát hiện công thức trong tiểu luận đã nộp bị sai, làm kết luận đổi chiều. Việc nên làm là:",
            "options": [
              {
                "id": "a",
                "text": "Im lặng vì giảng viên chưa phát hiện"
              },
              {
                "id": "b",
                "text": "Sửa số liệu gốc cho khớp kết luận cũ"
              },
              {
                "id": "c",
                "text": "Đổ lỗi cho công cụ AI"
              },
              {
                "id": "d",
                "text": "Báo giảng viên, nêu chỗ sai và nộp bản sửa"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trung thực với số liệu là yêu cầu nghề nghiệp. Người ký tên chịu trách nhiệm về kết quả, kể cả khi có dùng AI.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 5
    }
  ],
  "announcements": [
    {
      "id": "ops_ann_welcome",
      "classId": "public_lms_operations_077432",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Quản trị sản xuất và chất lượng (077432)!",
      "content": "Khóa học có 9 chương, bám theo đề cương 077432, số liệu và luật cập nhật đến tháng 12/2026. Bạn chỉ cần biết các phép tính cơ bản và cách dùng bảng tính. Hãy bắt đầu với bài hướng dẫn học 9 tuần, rồi vào Chương 1. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-25T12:00:00Z"
    }
  ]
}
OPSQ_SEED_JSON;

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
