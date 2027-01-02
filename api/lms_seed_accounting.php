<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Nguyên lý kế toán (076756)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/accountingPrinciplesLmsSeed.ts (8 modules, 48 published items).
 */

function ensureAccountingPrinciplesFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_acctprin_076756';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['acc_i07_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'ACC_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_acctprin_076756",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "076756",
    "title": "Nguyên lý kế toán (076756) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 076756 (4 tín chỉ, 12 tuần). Gồm 28 bài giảng ngắn, 28 video, 58 flashcard, 84 câu trắc nghiệm, đề luyện giữa kỳ và 2 bài tập. Bạn theo một cửa hàng in hư cấu từ ngày góp vốn đầu tiên: ghi kép, điều chỉnh, kết chuyển, lập báo cáo, mua bán hàng hóa có thuế GTGT, rồi đọc báo cáo của một công ty niêm yết. Nội dung cập nhật theo Thông tư 99/2025 và Luật Kế toán sửa đổi năm 2026.",
    "semester": "4 Tín chỉ • 200 giờ • Miễn phí",
    "joinCode": "NLKT01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "60 giờ trên lớp + 140 giờ tự học (Tổng 200 giờ • 4 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K2): Vận dụng các nguyên tắc và quy định hiện hành để thu thập thông tin về các hoạt động kinh tế phát sinh trong tổ chức.",
        "CLO2 (K3): Cung cấp thông tin kế toán chính xác phục vụ việc ra quyết định của các bên liên quan.",
        "CLO3 (S2): Đánh giá các vấn đề thực tiễn trong lĩnh vực kế toán.",
        "CLO4 (S1, S3): Trao đổi kiến thức trong nhóm, giao tiếp hiệu quả bằng đa phương tiện và xây dựng bộ máy kế toán phù hợp với doanh nghiệp.",
        "CLO5 (A1, A2): Tuân thủ pháp luật, tôn trọng đạo đức nghề nghiệp và trách nhiệm xã hội, học hỏi từ người khác, đặt mục tiêu ngắn hạn và dài hạn cho sự nghiệp."
      ],
      "gradingWeights": {
        "quizPercent": 60,
        "assignmentPercent": 20,
        "completionPercent": 20
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (15g)",
          "topic": "Chương 1: Một số vấn đề chung về kế toán",
          "activity": "Bài 1.1 đến 1.3, flashcard, quiz. Lập nhóm."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2, phần phương trình và báo cáo",
          "activity": "Bài 2.1 đến 2.3. Phân tích lại 11 nghiệp vụ của tháng 1."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 2, phần tài khoản và ghi kép",
          "activity": "Bài 2.4 và 2.5, flashcard, quiz. Tự định khoản rồi so với đáp án."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 3, phần dồn tích và điều chỉnh",
          "activity": "Bài 3.1 và 3.2."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 3, phần kết chuyển và báo cáo",
          "activity": "Bài 3.3 và 3.4, flashcard, quiz."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 4: Quy trình thực hiện công việc kế toán",
          "activity": "Bài 4.1 đến 4.3, flashcard, quiz. Thử một phần mềm kế toán bản dùng thử."
        },
        {
          "week": "Tuần 7 (15g)",
          "topic": "Chương 5, phần mua hàng và thuế",
          "activity": "Bài 5.1 và 5.2. Bắt đầu Bài tập 1."
        },
        {
          "week": "Tuần 8 (15g)",
          "topic": "Chương 5, phần bán hàng và giá vốn",
          "activity": "Bài 5.3 và 5.4. Định khoản xong các nghiệp vụ của nhóm."
        },
        {
          "week": "Tuần 9 (20g)",
          "topic": "Chương 5, phần chi phí và kết quả",
          "activity": "Bài 5.5 và 5.6, flashcard, quiz. Nộp và trình bày Bài tập 1."
        },
        {
          "week": "Tuần 10 (20g)",
          "topic": "Chương 6, phần đọc báo cáo và dòng tiền",
          "activity": "Bài 6.1 và 6.2. Chọn công ty cho Bài tập 2."
        },
        {
          "week": "Tuần 11 (20g)",
          "topic": "Chương 6, phần phân tích",
          "activity": "Bài 6.3, flashcard, quiz, đề luyện giữa kỳ rồi kiểm tra giữa kỳ (20%)."
        },
        {
          "week": "Tuần 12 (20g)",
          "topic": "Chương 7: Giới thiệu hệ thống kế toán Việt Nam",
          "activity": "Bài 7.1 đến 7.4, flashcard, quiz, đề tổng hợp. Nộp Bài tập 2."
        }
      ],
      "capstoneScenario": {
        "title": "Từ hóa đơn đầu tiên đến báo cáo niêm yết",
        "description": "Nhóm dựng sổ cho một công ty thương mại giả định trong một tháng, rồi mỗi người dùng chính kỹ năng đó để đọc báo cáo của một công ty niêm yết.",
        "deliverables": [
          "Bộ sổ và báo cáo của 10 đến 15 nghiệp vụ (Tuần 7 đến 9)",
          "Bài phân tích 5 đến 7 trang kèm bảng tính (Tuần 10 đến 12)"
        ]
      },
      "resourcePortals": [
        {
          "name": "OpenStax: Nguyên lý kế toán tài chính (tiếng Anh)",
          "url": "https://openstax.org/books/principles-financial-accounting/pages/1-2-identify-users-of-accounting-information-and-how-they-apply-information",
          "category": "Sách và tài liệu mở"
        },
        {
          "name": "Thông tư 99/2025/TT-BTC về chế độ kế toán doanh nghiệp",
          "url": "https://thuvienphapluat.vn/van-ban/Doanh-nghiep/Thong-tu-99-2025-TT-BTC-huong-dan-Che-do-ke-toan-doanh-nghiep-565484.aspx",
          "category": "Pháp luật"
        },
        {
          "name": "Luật sửa đổi Luật Kế toán năm 2026, bài giới thiệu",
          "url": "https://luatvietnam.vn/tin-van-ban-moi/da-co-luat-sua-doi-luat-ke-toan-va-luat-kiem-toan-doc-lap-so-186-116698-article.html",
          "category": "Pháp luật"
        },
        {
          "name": "Tra cứu hệ thống tài khoản theo Thông tư 99",
          "url": "https://dulieuphapluat.vn/cong-cu/he-thong-tai-khoan-ke-toan.html",
          "category": "Công cụ thực hành"
        },
        {
          "name": "MISA AMIS: danh sách 26 chuẩn mực kế toán Việt Nam",
          "url": "https://amis.misa.vn/39016/chuan-muc-ke-toan/",
          "category": "Công cụ thực hành"
        },
        {
          "name": "Báo cáo thường niên 2025 của Thế Giới Di Động",
          "url": "https://static2.vietstock.vn/data/HOSE/2025/BCTN/VN/MWG_Baocaothuongnien_2025.pdf",
          "category": "Số liệu và báo cáo"
        },
        {
          "name": "KPMG: thay đổi chính của chế độ kế toán mới",
          "url": "https://kpmg.com/vn/vi/insights/2025/11/key-changes-in-vietnamese-accounting-system-for-enterprises.html",
          "category": "Số liệu và báo cáo"
        },
        {
          "name": "IFAC: hồ sơ Việt Nam (tiếng Anh)",
          "url": "https://www.ifac.org/about-ifac/membership/profile/vietnam",
          "category": "Số liệu và báo cáo"
        }
      ]
    },
    "createdAt": "2026-12-27T12:00:00Z",
    "updatedAt": "2026-12-27T12:00:00Z"
  },
  "modules": [
    {
      "id": "acc_m00",
      "classId": "public_lms_acctprin_076756",
      "title": "Tổng quan & Định hướng học tập (076756)",
      "description": "Lộ trình 12 tuần (200 giờ), giáo trình, cách học, cách đánh giá và bảng mẫu.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "acc_m01",
      "classId": "public_lms_acctprin_076756",
      "title": "Chương 1: Một số vấn đề chung về kế toán",
      "description": "Tuần 1 • CLO1, CLO2, CLO3, CLO5 • Người dùng thông tin, bảy nguyên tắc, loại hình doanh nghiệp và đạo đức nghề",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "acc_m02",
      "classId": "public_lms_acctprin_076756",
      "title": "Chương 2: Tài khoản kế toán và kế toán kép",
      "description": "Tuần 2 và 3 • CLO1, CLO2 • Phương trình kế toán, bốn báo cáo, Nợ, Có và định khoản",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "acc_m03",
      "classId": "public_lms_acctprin_076756",
      "title": "Chương 3: Bút toán kết chuyển và lập báo cáo tài chính",
      "description": "Tuần 4 và 5 • CLO1, CLO2 • Cơ sở dồn tích, sáu bút toán điều chỉnh, kết chuyển và ba báo cáo",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "acc_m04",
      "classId": "public_lms_acctprin_076756",
      "title": "Chương 4: Quy trình thực hiện công việc kế toán",
      "description": "Tuần 6 • CLO1, CLO2, CLO4 • Chứng từ, sổ sách, đối chiếu ngân hàng, sửa sai và bộ máy kế toán",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "acc_m05",
      "classId": "public_lms_acctprin_076756",
      "title": "Chương 5: Kế toán trong doanh nghiệp thương mại",
      "description": "Tuần 7 đến 9 • CLO1, CLO2, CLO4 • Thuế GTGT, mua, bán, giá vốn, lương, báo cáo nhiều bậc và Bài tập 1",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "acc_m06",
      "classId": "public_lms_acctprin_076756",
      "title": "Chương 6: Thông tin báo cáo tài chính",
      "description": "Tuần 10 và 11 • CLO1, CLO2, CLO3 • Đọc báo cáo, dòng tiền, tỷ số, Bài tập 2 và đề luyện giữa kỳ",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "acc_m07",
      "classId": "public_lms_acctprin_076756",
      "title": "Chương 7: Giới thiệu hệ thống kế toán Việt Nam",
      "description": "Tuần 12 • CLO1, CLO3, CLO4, CLO5 • Lịch sử, Luật Kế toán, VAS, IFRS, VFRS, chọn chế độ và đề tổng hợp",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i00_guide",
      "moduleId": "acc_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 12 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 076756, phần bổ sung, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **ghi được sổ của một công ty nhỏ từ hóa đơn đầu tiên đến báo cáo tài chính cuối tháng, và đọc được báo cáo của một công ty lớn mà không bị con số làm choáng**. Bạn không cần giỏi toán, chỉ cần cộng trừ cẩn thận và chịu hỏi \"tiền này đi đâu, từ đâu đến\".\n\nKhóa học bám theo đề cương **Nguyên lý kế toán (076756)**, 4 tín chỉ, **200 giờ** gồm 60 giờ trên lớp và 140 giờ tự học, trong 12 tuần. Không cần học trước môn nào.\n\n**Tài liệu theo đề cương:**\n\n- Vũ Hữu Đức (chủ biên, 2024), *Nguyên lý kế toán*. Đây là giáo trình chính. Sách ra đời trước Thông tư 99/2025, nên khi học hãy đối chiếu tên báo cáo và số tài khoản với bài học.\n- John Wild, Winston Kwok, Sundar Venkatesh (2022), *Fundamental Accounting Principles*, McGraw-Hill.\n- Jerry Weygandt, Paul Kimmel, Jill Mitchell (2021), *Accounting Principles*, Wiley.\n- Robert Libby, Patricia Libby, Frank Hodge (2022), *Financial Accounting*, McGraw-Hill; Ernst & Young (2021), *International GAAP 2021*, Wiley.\n\n**Phần ban biên tập bổ sung.** Khóa học dùng quy định đang có hiệu lực: Thông tư 99/2025 (từ 1/1/2026), Luật Kế toán sửa đổi năm 2026, thuế suất và mức đóng bảo hiểm năm 2027. Ngoài đề cương, chúng tôi thêm thuế GTGT trong mua bán (Bài 5.1, 5.6), bảng lương và bảo hiểm (5.5), đối chiếu ngân hàng (4.2), dùng phần mềm và AI sao cho an toàn (4.3), cách tách ROE (6.3) và đề luyện giữa kỳ.\n\nBài giảng, ví dụ và câu hỏi do ban biên tập **tự soạn**, không chép từ sách. **Giấy Nắng**, chị Lan và Minh là hư cấu; mọi con số của công ty này là giả định và được đơn giản hóa để dễ học. Số liệu về doanh nghiệp thật luôn có nguồn đi kèm. Bài học không thay cho tư vấn thuế, pháp lý hay đầu tư.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Trả lời câu hỏi đầu bài** bằng một câu của bạn, trước khi đọc.\n2. **Xem video.** Video do các giảng viên và kênh bên ngoài thực hiện, nhiều video còn dùng Thông tư 200. Khi tên gọi hoặc số tài khoản khác nhau, hãy theo bài học.\n3. **Cầm bút định khoản lại** các nghiệp vụ của Giấy Nắng rồi mới xem đáp án. Kế toán học bằng tay nhanh hơn học bằng mắt.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm bài tập cuối chương và quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 12 tuần:** Chương 1 một tuần; Chương 2 tuần 2 và 3; Chương 3 tuần 4 và 5; Chương 4 tuần 6; Chương 5 từ tuần 7 đến 9; Chương 6 tuần 10 và 11; Chương 7 tuần 12. Bài tập nhóm nộp ở tuần 9, kiểm tra giữa kỳ ở tuần 11, bài tập cá nhân nộp ở tuần 12. Mỗi chương dựa trên chương trước, nên đừng bỏ qua Chương 2.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Chuyên cần và thảo luận | 20% | Hoàn thành bài học và Bài tập 1 theo nhóm |\n| Kiểm tra giữa kỳ, tuần 11 | 20% | Quiz các chương và đề luyện giữa kỳ |\n| Thi cuối kỳ | 60% | Đề tổng hợp 20 câu |\n\nĐiểm tổng kết **trên hệ thống** gồm: quiz 60%, bài tập 20% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn câu hỏi nên mang theo suốt khóa học\n\n- **Cái gì tăng, cái gì giảm?** Nghiệp vụ nào cũng đụng đến ít nhất hai tài khoản.\n- **Việc này thuộc kỳ nào?** Tiền đi hay đến không quyết định câu trả lời.\n- **Chứng từ đâu?** Không có chứng từ thì chưa ghi sổ.\n- **Ai sẽ dùng con số này để quyết định điều gì?** Ghi đúng mà người đọc không hiểu thì việc mới xong một nửa.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i00_tools",
      "moduleId": "acc_m00",
      "itemType": "DOCUMENT",
      "title": "Bảng tài khoản và bộ bảng mẫu",
      "summary": "Các tài khoản hay dùng, nhật ký, bảng cân đối thử, thẻ kho, đối chiếu ngân hàng, phiếu đọc báo cáo.",
      "externalUrl": "",
      "contentText": "Chép các bảng dưới đây vào bảng tính và thay phần in nghiêng bằng số liệu của bạn.\n\n## 1. Các tài khoản dùng nhiều trong khóa học\n\n| Nhóm | Tài khoản | Tăng ghi bên |\n| :--- | :--- | :---: |\n| **Tài sản** | 111 Tiền mặt, 112 Tiền gửi không kỳ hạn, 131 Phải thu của khách hàng, 133 Thuế GTGT được khấu trừ, 152 Nguyên liệu, vật liệu, 156 Hàng hóa, 211 Tài sản cố định hữu hình, 242 Chi phí chờ phân bổ | Nợ |\n| **Giảm trừ tài sản** | 214 Hao mòn tài sản cố định | Có |\n| **Nợ phải trả** | 331 Phải trả cho người bán, 3331 Thuế GTGT phải nộp, 3334 Thuế thu nhập doanh nghiệp, 334 Phải trả người lao động, 335 Chi phí phải trả, 338 Phải trả, phải nộp khác, 3387 Doanh thu chờ phân bổ, 341 Vay và nợ thuê tài chính | Có |\n| **Vốn chủ sở hữu** | 411 Vốn đầu tư của chủ sở hữu, 421 Lợi nhuận sau thuế chưa phân phối | Có |\n| **Doanh thu và thu nhập** | 511 Doanh thu bán hàng và cung cấp dịch vụ, 515 Doanh thu hoạt động tài chính, 711 Thu nhập khác | Có |\n| **Giảm trừ doanh thu** | 521 Các khoản giảm trừ doanh thu | Nợ |\n| **Chi phí** | 632 Giá vốn hàng bán, 635 Chi phí tài chính, 641 Chi phí bán hàng, 642 Chi phí quản lý doanh nghiệp, 811 Chi phí khác, 821 Chi phí thuế thu nhập doanh nghiệp | Nợ |\n| **Xác định kết quả** | 911 Xác định kết quả kinh doanh | hai bên bằng nhau |\n\n## 2. Nhật ký chung (Bài 4.2)\n\n| Ngày | Chứng từ | Diễn giải | Tài khoản | Nợ | Có |\n| :--- | :--- | :--- | :--- | ---: | ---: |\n| *ngày* | *số chứng từ* | *việc đã xảy ra* | *tài khoản ghi Nợ* | 0 | |\n| | | | *tài khoản ghi Có* | | 0 |\n\n## 3. Bảng cân đối thử (Bài 3.4)\n\n| Tài khoản | Trước điều chỉnh, Nợ | Trước điều chỉnh, Có | Điều chỉnh, Nợ | Điều chỉnh, Có | Sau điều chỉnh, Nợ | Sau điều chỉnh, Có |\n| :--- | ---: | ---: | ---: | ---: | ---: | ---: |\n| *tên tài khoản* | | | | | | |\n| **Tổng** | | | | | | |\n\n## 4. Thẻ hàng tồn kho (Bài 5.4)\n\n| Ngày | Nhập: số lượng và giá | Xuất: số lượng và giá | Tồn: số lượng | Tồn: giá trị |\n| :--- | :--- | :--- | ---: | ---: |\n| *ngày* | | | | |\n\n## 5. Đối chiếu ngân hàng (Bài 4.2)\n\n| Theo sổ công ty | Số tiền | Theo ngân hàng | Số tiền |\n| :--- | ---: | :--- | ---: |\n| Số dư theo sổ | | Số dư theo sao kê | |\n| Cộng: khoản thu chưa ghi | | Cộng: tiền đang chuyển | |\n| Trừ: phí chưa ghi | | Trừ: lệnh chi chưa thanh toán | |\n| **Số dư đúng** | | **Số dư đúng** | |\n\n## 6. Phiếu đọc báo cáo tài chính (Bài 6.3)\n\n| Tỷ số | Cách tính | Năm trước | Năm nay | Công ty so sánh |\n| :--- | :--- | ---: | ---: | ---: |\n| Khả năng thanh toán hiện hành | tài sản ngắn hạn / nợ ngắn hạn | | | |\n| Số ngày tồn kho | tồn kho / giá vốn × 365 | | | |\n| Hệ số nợ | nợ phải trả / tổng tài sản | | | |\n| Biên lãi ròng | lợi nhuận sau thuế / doanh thu thuần | | | |\n| Vòng quay tài sản | doanh thu thuần / tổng tài sản | | | |\n| ROE | lợi nhuận sau thuế / vốn chủ sở hữu | | | |\n\n## 7. Bảng phân công và khai báo AI\n\n| Thành viên | Việc đã làm | AI đã giúp gì | Đã kiểm tra thế nào |\n| :--- | :--- | :--- | :--- |\n| *tên* | | | |",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i01_what",
      "moduleId": "acc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Kế toán là gì và ai cần nó?",
      "summary": "Bốn việc của kế toán, người dùng thông tin bên trong và bên ngoài, và ba nhánh nghề.",
      "externalUrl": "https://www.youtube.com/watch?v=2LOQSTFxVlI",
      "contentText": "> Câu hỏi của bài: **tiền trong tài khoản tăng thì công ty đang lãi, có đúng không?**\n\nHọc xong bài này, bạn giải thích kế toán làm gì, phục vụ ai, và vì sao mỗi người dùng hỏi một câu khác nhau *(CLO1, CLO2)*.\n\n## 1. Ngôn ngữ của kinh doanh\n\nTrong khóa học này, bạn sẽ theo một công ty hư cấu tên là **Công ty TNHH Giấy Nắng**. Tháng 1 năm 2027, chị Lan mở công ty này để nhận thiết kế và in ấn. Sang tháng 2, công ty bán thêm sổ tay giấy tái chế. Bạn của chị Lan là Minh, sinh viên mới học kế toán, giúp chị ghi sổ. Bạn sẽ ghi sổ cùng Minh.\n\nLuật Kế toán của Việt Nam mô tả kế toán bằng một chuỗi việc: **thu thập, xử lý, kiểm tra, phân tích và cung cấp** thông tin kinh tế, tài chính dưới hình thức giá trị, hiện vật và thời gian lao động. Nói gọn lại, kế toán làm bốn việc:\n\n1. **Nhận ra** việc nào làm thay đổi tài sản hoặc nghĩa vụ của công ty. Chị Lan ký hợp đồng thuê nhà là một sự kiện; chị Lan trả tiền thuê mới là một nghiệp vụ phải ghi.\n2. **Đo** việc đó bằng tiền. Theo Thông tư 99/2025, đơn vị tiền tệ dùng để ghi sổ là đồng Việt Nam, trừ khi doanh nghiệp đủ điều kiện chọn ngoại tệ.\n3. **Ghi** vào sổ theo quy tắc chung, có chứng từ kèm theo.\n4. **Trình bày** kết quả thành báo cáo để người khác đọc và ra quyết định.\n\nGhi sổ chỉ là bước thứ ba. Phần mềm đang làm bước này ngày càng tốt. Giá trị của người làm kế toán nằm nhiều hơn ở bước một, bước hai và bước bốn.\n\n## 2. Ai đọc số liệu, và họ hỏi gì?\n\n| Người dùng | Câu hỏi của họ | Họ nhìn vào đâu |\n| :--- | :--- | :--- |\n| Chủ công ty, quản lý | Đơn hàng nào lãi? Tháng sau đủ tiền trả lương không? | Báo cáo nội bộ, chi tiết, hằng tuần |\n| Ngân hàng | Công ty có trả được nợ gốc và lãi không? | Nợ, tiền, dòng tiền kinh doanh |\n| Nhà đầu tư | Bỏ vốn vào đây có sinh lời hơn chỗ khác không? | Lợi nhuận, vốn chủ sở hữu |\n| Nhà cung cấp | Bán chịu cho họ có an toàn không? | Nợ ngắn hạn, tiền |\n| Cơ quan thuế, thống kê | Số thuế khai có đúng không? | Doanh thu, chi phí, hóa đơn |\n| Người lao động | Công ty có bền vững để tôi gắn bó không? | Lợi nhuận, quỹ lương |\n\nHai hàng đầu cho thấy hai nhánh của kế toán. **Kế toán tài chính** phục vụ người bên ngoài, theo khuôn mẫu chung để so sánh được. **Kế toán quản trị** phục vụ người bên trong, không cần khuôn mẫu, miễn là giúp ra quyết định. Khóa học này nói về kế toán tài chính.\n\n## 3. Tiền tăng chưa chắc là lãi\n\n> [!EXAMPLE] Ví dụ 1: Tài khoản ngân hàng của Giấy Nắng trong hai ngày đầu\n> **Ngày 2/1:** chị Lan góp 300 triệu đồng vào công ty. Tài khoản tăng từ 0 lên 300 triệu.\n> **Công ty lãi bao nhiêu?** Không đồng nào. Chưa có khách, chưa bán được gì. Tiền tăng vì chủ góp vốn.\n> **Ngày 15/1:** công ty giao xong một đơn thiết kế 35 triệu đồng, khách hẹn trả sau. Tiền không tăng, nhưng công ty đã tạo ra doanh thu 35 triệu.\n\nTiền và lợi nhuận là hai câu chuyện khác nhau. Kế toán tồn tại một phần vì chủ công ty rất dễ nhầm hai câu chuyện đó. Bài 3.1 sẽ quay lại điểm này.\n\n> [!TIP] Góc nhìn Việt Nam: Một công ty bán lẻ lớn cho thấy gì?\n> Theo báo cáo thường niên 2025, Thế Giới Di Động đạt doanh thu 155.928 tỷ đồng và lợi nhuận sau thuế 7.073 tỷ đồng. Hàng nghìn người chưa từng vào trụ sở công ty vẫn đánh giá được nó, vì các con số được lập theo quy tắc chung. Đó là việc kế toán tài chính làm được.\n\n> [!WARNING] Lỗi hay gặp: Trộn tiền nhà với tiền công ty\n> Chủ công ty nhỏ hay dùng một tài khoản cho cả tiền chợ lẫn tiền hàng. Khi đó không ai biết công ty lãi hay lỗ. Với kế toán, công ty là một **đơn vị riêng**: chị Lan rút tiền công ty để mua xe máy cho con thì đó không phải chi phí của công ty.\n\n> Nguồn: [Luật Kế toán, bản tóm tắt các quy định chính](https://taf.vn/luat-ke-toan.html); [Báo cáo thường niên 2025 của MWG](https://static2.vietstock.vn/data/HOSE/2025/BCTN/VN/MWG_Baocaothuongnien_2025.pdf)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i01_principles",
      "moduleId": "acc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Các nguyên tắc và chất lượng của thông tin",
      "summary": "Bảy nguyên tắc của Chuẩn mực số 01 qua từng ví dụ, và khi nào hai nguyên tắc va vào nhau.",
      "externalUrl": "https://www.youtube.com/watch?v=pOfUzYrSMSw",
      "contentText": "> Câu hỏi của bài: **hai người ghi sổ cho cùng một công ty, tại sao kết quả phải giống nhau?**\n\nHọc xong bài này, bạn gọi đúng tên nguyên tắc kế toán đứng sau một cách ghi sổ và phát hiện cách ghi vi phạm nguyên tắc *(CLO1, CLO5)*.\n\n## 1. Bảy nguyên tắc cơ bản\n\nChuẩn mực kế toán Việt Nam số 01 nêu bảy nguyên tắc. Đừng học thuộc câu chữ. Hãy học **câu hỏi** mà mỗi nguyên tắc trả lời.\n\n| Nguyên tắc | Câu hỏi | Ở Giấy Nắng |\n| :--- | :--- | :--- |\n| **Cơ sở dồn tích** | Ghi lúc nào? | Giao xong đơn 35 triệu thì ghi doanh thu ngay, dù khách trả tiền sau |\n| **Hoạt động liên tục** | Giả định gì về tương lai? | Máy in chia chi phí cho 5 năm, vì công ty còn hoạt động |\n| **Giá gốc** | Ghi bao nhiêu? | Máy mua 120 triệu ghi 120 triệu, dù chợ đang bán 130 triệu |\n| **Phù hợp** | Chi phí thuộc tháng nào? | Bán sổ tay tháng 2 thì giá vốn của chúng cũng vào tháng 2 |\n| **Nhất quán** | Có được đổi cách tính không? | Đã chọn cách tính giá xuất kho thì dùng ít nhất hết năm |\n| **Thận trọng** | Khi chưa chắc thì nghiêng về đâu? | Khách có dấu hiệu không trả nợ thì phải tính trước phần mất |\n| **Trọng yếu** | Chi tiết đến mức nào? | Cái dập ghim 50 nghìn đồng ghi thẳng vào chi phí |\n\n## 2. Khi hai nguyên tắc va vào nhau\n\nNguyên tắc không phải công thức. Có lúc chúng kéo về hai phía, và người làm kế toán phải lập luận.\n\n> [!EXAMPLE] Ví dụ 2: Lô giấy bị ẩm\n> Giả sử công ty có lô giấy mua giá 10 triệu đồng. Mưa dột làm giấy ẩm, chỉ còn bán được 6 triệu.\n> **Giá gốc** nói giữ ở 10 triệu. **Thận trọng** nói đừng báo tài sản cao hơn số có thể thu về.\n> **Cách xử lý:** vẫn giữ giá gốc 10 triệu trên sổ, đồng thời ghi thêm một khoản dự phòng giảm giá 4 triệu. Người đọc thấy giá trị còn lại 6 triệu và biết vì sao.\n\nThận trọng không có nghĩa là cố tình báo thấp. Giấu lãi năm nay để dành cho năm sau cũng là làm sai, giống như thổi phồng lãi.\n\n## 3. Thế nào là thông tin tốt?\n\nNgười đọc báo cáo cần thông tin đạt sáu yêu cầu, và đây cũng là cách bạn tự kiểm tra bài làm của mình:\n\n- **Trung thực:** mọi số đều có bằng chứng, phản ánh đúng việc đã xảy ra.\n- **Khách quan:** không uốn số theo ý người trả lương cho mình.\n- **Đầy đủ:** không bỏ sót khoản nợ nào chỉ vì hóa đơn đến muộn.\n- **Kịp thời:** báo cáo tháng 1 đưa ra vào tháng 6 thì không còn giúp ai quyết định.\n- **Dễ hiểu:** người có kiến thức kinh doanh cơ bản đọc được.\n- **So sánh được:** giữa các kỳ và giữa các công ty.\n\n> [!TIP] Góc nhìn Việt Nam: Đồng nghiệp mới của bạn sẽ hỏi chế độ nào?\n> Từ ngày 1/1/2026, doanh nghiệp áp dụng **Thông tư 99/2025** thay cho Thông tư 200/2014. Nhiều sách, video và cả đồng nghiệp vẫn dùng tên cũ. Ví dụ, \"Bảng cân đối kế toán\" nay gọi là \"Báo cáo tình hình tài chính\". Bảy nguyên tắc trong bài này không đổi, nên học nguyên tắc trước thì đổi thông tư vẫn không lo.\n\n> [!WARNING] Lỗi hay gặp: Nghĩ rằng dồn tích là \"ghi khi có tiền\"\n> Ngược lại. Dồn tích ghi vào lúc việc **xảy ra**, không đợi tiền. Dùng điện trong tháng 1 thì chi phí thuộc tháng 1, dù hóa đơn đến tháng 2 mới trả.\n\n> Nguồn: [MISA AMIS: hệ thống 26 chuẩn mực kế toán Việt Nam](https://amis.misa.vn/39016/chuan-muc-ke-toan/); [Thông tư 99/2025/TT-BTC](https://thuvienphapluat.vn/van-ban/Doanh-nghiep/Thong-tu-99-2025-TT-BTC-huong-dan-Che-do-ke-toan-doanh-nghiep-565484.aspx)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i01_forms",
      "moduleId": "acc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Loại hình doanh nghiệp và đạo đức nghề",
      "summary": "Loại hình doanh nghiệp làm đổi phần nào của sổ sách, ai đặt ra quy tắc, và năm nguyên tắc đạo đức.",
      "externalUrl": "https://www.youtube.com/watch?v=HsL0tlyI9ko",
      "contentText": "> Câu hỏi của bài: **sếp bảo \"dời hóa đơn này sang tháng sau cho đẹp số\", bạn trả lời thế nào?**\n\nHọc xong bài này, bạn chỉ ra phần vốn chủ sở hữu khác nhau giữa các loại hình doanh nghiệp và xử lý một tình huống đạo đức theo bốn bước *(CLO3, CLO5)*.\n\n## 1. Loại hình doanh nghiệp đổi phần nào của sổ?\n\nCách ghi mua hàng, bán hàng, trả lương gần như giống nhau ở mọi loại hình. Khác biệt nằm ở **vốn chủ sở hữu** và ở trách nhiệm trả nợ.\n\n| Loại hình | Ai góp vốn | Trách nhiệm với nợ | Phần vốn trên sổ |\n| :--- | :--- | :--- | :--- |\n| Doanh nghiệp tư nhân | Một cá nhân | Vô hạn, bằng cả tài sản riêng | Vốn của chủ |\n| Công ty hợp danh | Từ hai thành viên hợp danh | Thành viên hợp danh chịu vô hạn | Vốn của từng thành viên |\n| Công ty TNHH | Từ 1 đến 50 thành viên | Trong phần vốn góp | Vốn góp theo thành viên |\n| Công ty cổ phần | Từ 3 cổ đông, không giới hạn tối đa | Trong phần vốn góp | Vốn cổ phần, thặng dư vốn |\n\nCông ty chị Lan là công ty TNHH một thành viên. Nếu công ty phá sản, chị mất tối đa số vốn đã góp là 300 triệu đồng, không mất nhà riêng, trừ khi chị đứng ra bảo lãnh khoản vay bằng tài sản riêng.\n\nHộ kinh doanh không phải doanh nghiệp, nhưng từ năm 2026 cũng có chế độ kế toán riêng theo Thông tư 152/2025. Bài 7.4 sẽ so sánh các chế độ.\n\n## 2. Ai viết ra quy tắc?\n\n- **Bộ Tài chính** ban hành chuẩn mực, thông tư và quản lý hành nghề kế toán tại Việt Nam.\n- **Hội Kế toán và Kiểm toán Việt Nam (VAA)** thành lập năm 1994, **Hội Kiểm toán viên hành nghề Việt Nam (VACPA)** thành lập năm 2005. Hội không ban hành luật, nhưng góp ý dự thảo, đào tạo và giữ chuẩn đạo đức của nghề.\n- **IASB** viết chuẩn mực báo cáo tài chính quốc tế IFRS. **IFAC** là liên đoàn kế toán quốc tế, nơi VAA là thành viên từ năm 1998.\n- **ACCA, CPA Australia, ICAEW** là các tổ chức nghề nghiệp nước ngoài có nhiều hội viên và học viên ở Việt Nam. Chứng chỉ của họ là một đường đi nghề nghiệp, không thay cho luật Việt Nam.\n\n## 3. Năm nguyên tắc đạo đức\n\nThông tư 70/2015 đưa ra năm nguyên tắc cho người làm kế toán, kiểm toán: **chính trực; khách quan; năng lực chuyên môn và tính thận trọng; bảo mật; tư cách nghề nghiệp**. Khi gặp yêu cầu khó xử, hãy đi bốn bước.\n\n> [!EXAMPLE] Ví dụ 3: Hóa đơn cuối tháng\n> Giả sử cuối tháng 1, chị Lan sắp gặp ngân hàng xin vay. Chị bảo Minh: hóa đơn điện 5 triệu của tháng 1 để sang tháng 2 ghi cho lãi tháng 1 cao lên.\n> **Bước 1, sự thật là gì?** Điện đã dùng trong tháng 1. Theo cơ sở dồn tích, đó là chi phí tháng 1.\n> **Bước 2, ai bị ảnh hưởng?** Ngân hàng cho vay dựa trên lãi cao hơn thật. Người ký báo cáo là chị Lan và Minh.\n> **Bước 3, có cách nào khác?** Báo đúng số, kèm một dòng giải thích và danh sách đơn hàng tháng 2 đã ký.\n> **Bước 4, nói thế nào?** \"Em ghi đúng tháng để ngân hàng tin mình lâu dài. Em sẽ chuẩn bị thêm danh sách đơn hàng để chị mang đi.\" Nếu vẫn bị ép, ghi lại ý kiến bằng văn bản.\n\n> [!TIP] Góc nhìn Việt Nam: Ký tên là chịu trách nhiệm\n> Luật Kế toán cấm lập hai hệ thống sổ trở lên, để ngoài sổ tài sản hoặc nợ, giả mạo chứng từ, và cấm người có trách nhiệm quản lý, điều hành đơn vị kiêm làm kế toán, thủ kho, thủ quỹ, trừ doanh nghiệp tư nhân, công ty TNHH do một cá nhân làm chủ sở hữu và một số trường hợp khác. \"Sếp bảo em làm\" không xóa trách nhiệm của người ghi sổ.\n\n> [!WARNING] Lỗi hay gặp: Bảo mật không có nghĩa là im lặng trước sai phạm\n> Bạn không được kể lương của đồng nghiệp hay đơn giá của khách cho người ngoài. Nhưng khi cơ quan có thẩm quyền yêu cầu theo luật, bạn phải cung cấp thông tin. Bảo mật bảo vệ bí mật chính đáng, không bảo vệ gian lận.\n\n> Nguồn: [Thông tư 70/2015/TT-BTC về chuẩn mực đạo đức nghề nghiệp](https://luatvietnam.vn/ke-toan/thong-tu-70-2015-tt-btc-bo-tai-chinh-98182-d1.html); [IFAC: Vietnam](https://www.ifac.org/about-ifac/membership/profile/vietnam)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Với mỗi người dùng sau, viết một câu hỏi họ muốn báo cáo trả lời: chủ nhà cho thuê, nhân viên mới, ngân hàng.\n2. Công ty trả trước 60 triệu tiền thuê nhà 6 tháng và ghi hết vào chi phí tháng 1. Nguyên tắc nào bị vi phạm? Chi phí đúng của tháng 1 là bao nhiêu?\n3. Bạn được yêu cầu xóa một khoản nợ người bán khỏi sổ trước khi gửi báo cáo cho nhà đầu tư. Đi đủ bốn bước ở Ví dụ 3.\n\n*Đáp án: 1. Gợi ý: chủ nhà hỏi có đủ tiền trả thuê không; nhân viên hỏi công ty có trả lương đều không; ngân hàng hỏi có trả được nợ không. 2. Nguyên tắc phù hợp và cơ sở dồn tích; đúng ra là 60 / 6 = 10 triệu. 3. Khoản nợ có thật nên phải ghi; nhà đầu tư bị ảnh hưởng; giải pháp là báo đúng và giải thích kế hoạch trả nợ; trả lời bằng văn bản nếu bị ép.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Principles of Financial Accounting](https://openstax.org/books/principles-financial-accounting/pages/1-2-identify-users-of-accounting-information-and-how-they-apply-information): ai dùng thông tin kế toán (tiếng Anh).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i01_fc",
      "moduleId": "acc_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Nền tảng của kế toán (8 thẻ)",
      "summary": "Khái niệm, nguyên tắc và đạo đức của chương 1.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "acc_fc01_1",
            "front": "Bốn việc của kế toán",
            "back": "Nhận ra, đo, ghi, trình bày"
          },
          {
            "id": "acc_fc01_2",
            "front": "Kế toán tài chính khác kế toán quản trị ở đâu?",
            "back": "Tài chính phục vụ người bên ngoài theo khuôn mẫu chung; quản trị phục vụ người bên trong, không cần khuôn mẫu"
          },
          {
            "id": "acc_fc01_3",
            "front": "Cơ sở dồn tích",
            "back": "Ghi khi việc xảy ra, không đợi thu hay chi tiền"
          },
          {
            "id": "acc_fc01_4",
            "front": "Nguyên tắc phù hợp",
            "back": "Chi phí đi cùng kỳ với doanh thu mà nó tạo ra"
          },
          {
            "id": "acc_fc01_5",
            "front": "Nguyên tắc giá gốc",
            "back": "Ghi tài sản theo số tiền đã trả hoặc phải trả lúc có được nó"
          },
          {
            "id": "acc_fc01_6",
            "front": "Chủ công ty và công ty có phải là một?",
            "back": "Không. Công ty là đơn vị riêng, tiền của chủ không trộn với tiền công ty"
          },
          {
            "id": "acc_fc01_7",
            "front": "Năm nguyên tắc đạo đức nghề kế toán",
            "back": "Chính trực; khách quan; năng lực chuyên môn và thận trọng; bảo mật; tư cách nghề nghiệp"
          },
          {
            "id": "acc_fc01_8",
            "front": "Thông tư nào về chế độ kế toán doanh nghiệp có hiệu lực từ 1/1/2026?",
            "back": "Thông tư 99/2025/TT-BTC, thay Thông tư 200/2014"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i01_quiz",
      "moduleId": "acc_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Một số vấn đề chung về kế toán (7 câu • 10 phút)",
      "summary": "Người dùng, nguyên tắc, loại hình doanh nghiệp và đạo đức nghề.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "acc_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Việc nào sau đây là một nghiệp vụ kinh tế phải ghi sổ?",
            "options": [
              {
                "id": "a",
                "text": "Phỏng vấn một ứng viên"
              },
              {
                "id": "b",
                "text": "Lên ý tưởng cho một mẫu sổ tay mới"
              },
              {
                "id": "c",
                "text": "Trả 60 triệu đồng tiền thuê nhà"
              },
              {
                "id": "d",
                "text": "Hẹn gặp một khách hàng tiềm năng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chỉ việc trả tiền làm thay đổi tài sản của công ty và đo được bằng tiền.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "acc_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc nào yêu cầu ghi doanh thu, chi phí khi phát sinh, không phụ thuộc lúc thu hay chi tiền?",
            "options": [
              {
                "id": "a",
                "text": "Cơ sở dồn tích"
              },
              {
                "id": "b",
                "text": "Giá gốc"
              },
              {
                "id": "c",
                "text": "Trọng yếu"
              },
              {
                "id": "d",
                "text": "Nhất quán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dồn tích gắn việc ghi sổ với lúc sự việc xảy ra.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "acc_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Ngân hàng đang xét cho công ty vay ngắn hạn. Thông tin nào họ quan tâm nhất?",
            "options": [
              {
                "id": "a",
                "text": "Số năm kinh nghiệm của nhà thiết kế"
              },
              {
                "id": "b",
                "text": "Tiền, các khoản nợ sắp đến hạn và dòng tiền từ kinh doanh"
              },
              {
                "id": "c",
                "text": "Màu sắc bộ nhận diện thương hiệu"
              },
              {
                "id": "d",
                "text": "Kế hoạch nghỉ hè của nhân viên"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu hỏi của người cho vay là công ty có trả được nợ đúng hạn không.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "acc_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Máy in mua 120 triệu đồng, nay cửa hàng bán 130 triệu. Vì sao sổ vẫn ghi 120 triệu?",
            "options": [
              {
                "id": "a",
                "text": "Vì công ty giấu lãi"
              },
              {
                "id": "b",
                "text": "Vì máy đã hỏng"
              },
              {
                "id": "c",
                "text": "Vì kế toán không biết giá mới"
              },
              {
                "id": "d",
                "text": "Vì nguyên tắc giá gốc: ghi theo số tiền đã trả khi mua"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Giá đã trả có hóa đơn làm bằng chứng, còn giá thị trường thay đổi từng ngày.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "acc_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Điểm khác nhau rõ nhất trên sổ kế toán giữa công ty TNHH và công ty cổ phần nằm ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Cách ghi tiền điện"
              },
              {
                "id": "b",
                "text": "Cách ghi mua giấy"
              },
              {
                "id": "c",
                "text": "Cách đếm tiền trong quỹ"
              },
              {
                "id": "d",
                "text": "Phần vốn chủ sở hữu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nghiệp vụ hằng ngày ghi giống nhau; nguồn vốn góp thì khác: phần góp của thành viên hoặc cổ phần.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "acc_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Sếp yêu cầu dời hóa đơn điện của tháng 1 sang tháng 2 để xin vay. Cách ứng xử nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Làm theo vì sếp chịu trách nhiệm"
              },
              {
                "id": "b",
                "text": "Ghi vào cả hai tháng cho chắc"
              },
              {
                "id": "c",
                "text": "Ghi đúng tháng 1, giải thích lý do và đề nghị kèm danh sách đơn hàng đã ký"
              },
              {
                "id": "d",
                "text": "Xóa hóa đơn khỏi hồ sơ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Người ghi sổ vẫn chịu trách nhiệm; cách tốt là báo đúng và tìm bằng chứng tích cực khác cho ngân hàng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "acc_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Giả sử công ty trả 24 triệu đồng tiền bảo hiểm cháy nổ cho 12 tháng, bắt đầu từ 1/1. Chi phí của tháng 1 là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "2 triệu đồng"
              },
              {
                "id": "b",
                "text": "24 triệu đồng"
              },
              {
                "id": "c",
                "text": "12 triệu đồng"
              },
              {
                "id": "d",
                "text": "Không có chi phí"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bảo hiểm phục vụ 12 tháng nên mỗi tháng chịu 24 / 12 = 2 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i02_equation",
      "moduleId": "acc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Tình hình tài chính và phương trình kế toán",
      "summary": "Tài sản, nợ phải trả, vốn chủ sở hữu và vì sao hai bên luôn bằng nhau.",
      "externalUrl": "https://www.youtube.com/watch?v=BbfCP9XivBQ",
      "contentText": "> Câu hỏi của bài: **vì sao tổng tài sản luôn bằng tổng nguồn vốn, dù công ty lãi hay lỗ?**\n\nHọc xong bài này, bạn phân loại một khoản mục vào tài sản, nợ phải trả hoặc vốn chủ sở hữu và lập được phương trình kế toán *(CLO1)*.\n\n## 1. Hai câu hỏi về cùng một đống của cải\n\nTại một thời điểm, bạn có thể hỏi về công ty hai câu:\n\n- **Công ty đang có gì?** Câu trả lời là **tài sản**: tiền, hàng, máy, và cả quyền đòi tiền khách.\n- **Tiền để có những thứ đó từ đâu ra?** Chỉ có hai nguồn: đi vay, đi nợ người khác, gọi là **nợ phải trả**; và của chủ, gọi là **vốn chủ sở hữu**.\n\nVì cả hai câu nói về cùng một đống của cải nên hai con số luôn bằng nhau:\n\n$$ \\text{Tài sản} = \\text{Nợ phải trả} + \\text{Vốn chủ sở hữu} $$\n\nChuyển vế, ta được một cách hiểu rất thực tế: vốn chủ sở hữu là **phần còn lại** của tài sản sau khi trả hết nợ.\n\n## 2. Ba câu hỏi để biết một thứ có phải tài sản\n\n1. Công ty có **kiểm soát** nó không? Máy đi thuê theo tháng thì không phải tài sản của công ty.\n2. Nó có **mang lại lợi ích** trong tương lai không? Lô mực đã khô cứng thì không.\n3. Nó đến từ **việc đã xảy ra** và đo được bằng tiền không? Máy dự định mua năm sau thì chưa.\n\nNợ phải trả cũng xét tương tự: đó là nghĩa vụ hiện tại, từ việc đã xảy ra, và công ty sẽ phải bỏ tiền, hàng hoặc công sức ra để thanh toán.\n\n> [!EXAMPLE] Ví dụ 1: Giấy Nắng sau bốn ngày đầu\n> **Ngày 2:** góp vốn 300. **Ngày 3:** mua máy in 120, trả 70, còn nợ 50. **Ngày 4:** trả trước 6 tháng tiền thuê nhà 60. **Ngày 5:** mua giấy và mực 20, chưa trả tiền. Đơn vị là triệu đồng.\n> **Tài sản:** tiền còn 300 − 70 − 60 = 170; máy 120; tiền nhà trả trước 60; giấy mực 20. Tổng 370.\n> **Nguồn vốn:** nợ người bán 50 + 20 = 70; vốn chủ 300. Tổng 370. Hai bên bằng nhau.\n\nChú ý khoản tiền nhà trả trước 60. Tiền đã đi khỏi túi nhưng công ty được quyền dùng mặt bằng 6 tháng, nên đó là tài sản. Mỗi tháng trôi qua, một phần tài sản này biến thành chi phí. Chương 3 sẽ ghi việc biến đổi đó.\n\n> [!TIP] Góc nhìn Việt Nam: Ngắn hạn và dài hạn\n> Trên Báo cáo tình hình tài chính của doanh nghiệp Việt Nam, tài sản chia thành ngắn hạn và dài hạn, thường lấy mốc 12 tháng hoặc một chu kỳ kinh doanh. Cách chia này giúp ngân hàng trả lời nhanh: trong một năm tới, công ty có đủ thứ đổi ra tiền để trả các khoản đến hạn không?\n\n> [!WARNING] Lỗi hay gặp: Coi \"vốn chủ sở hữu\" là tiền trong két\n> Chị Lan góp 300 triệu, nhưng tiền chỉ còn 170 triệu. Vốn vẫn là 300 triệu vì nó đang nằm dưới dạng máy in, tiền nhà và giấy. Vốn chủ sở hữu nói về **nguồn gốc**, không nói về chỗ cất tiền.\n\n> Nguồn: [Newca: báo cáo tài chính theo Thông tư 99](https://newca.vn/bao-cao-tai-chinh-theo-thong-tu-99)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i02_effects",
      "moduleId": "acc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Mỗi nghiệp vụ làm đổi ít nhất hai chỗ",
      "summary": "Phân tích mười một nghiệp vụ tháng 1 của công ty và giữ phương trình cân bằng sau từng việc.",
      "externalUrl": "https://www.youtube.com/watch?v=hQ6vpqzlplc",
      "contentText": "> Câu hỏi của bài: **trả nợ nhà cung cấp có làm công ty nghèo đi không?**\n\nHọc xong bài này, bạn phân tích ảnh hưởng của một nghiệp vụ lên tài sản, nợ và vốn mà không cần biết Nợ, Có *(CLO1, CLO2)*.\n\n## 1. Bốn kiểu thay đổi\n\nHàng nghìn nghiệp vụ khác nhau chỉ rơi vào bốn kiểu:\n\n1. **Tài sản này đổi lấy tài sản kia.** Khách trả nợ: tiền tăng, khoản phải thu giảm.\n2. **Hai bên cùng tăng.** Mua giấy chịu: giấy tăng, nợ tăng.\n3. **Hai bên cùng giảm.** Trả nợ người bán: tiền giảm, nợ giảm.\n4. **Đổi trong nguồn vốn.** Chủ nợ đồng ý chuyển khoản cho vay thành vốn góp: nợ giảm, vốn tăng.\n\nDoanh thu và chi phí cũng nằm trong bốn kiểu này. **Doanh thu làm vốn chủ sở hữu tăng, chi phí làm vốn chủ sở hữu giảm**, vì lãi thuộc về chủ và lỗ cũng do chủ chịu.\n\n## 2. Mười một nghiệp vụ của tháng 1\n\n*(Đơn vị: triệu đồng)*\n\n| Ngày | Việc xảy ra | Tài sản | Nợ phải trả | Vốn chủ sở hữu |\n| :---: | :--- | :--- | :--- | :--- |\n| 2 | Chủ góp vốn | Tiền +300 | | Vốn góp +300 |\n| 3 | Mua máy in 120, trả 70 | Máy +120, tiền −70 | Phải trả +50 | |\n| 4 | Trả trước tiền nhà 6 tháng | Trả trước +60, tiền −60 | | |\n| 5 | Mua giấy, mực chịu | Vật liệu +20 | Phải trả +20 | |\n| 10 | Dịch vụ, khách trả ngay | Tiền +45 | | Doanh thu +45 |\n| 15 | Dịch vụ, khách nợ | Phải thu +35 | | Doanh thu +35 |\n| 18 | Nhận trước tiền gói chăm sóc 3 tháng | Tiền +24 | Doanh thu chờ phân bổ +24 | |\n| 20 | Trả bớt nợ người bán | Tiền −30 | Phải trả −30 | |\n| 22 | Khách trả bớt nợ | Tiền +20, phải thu −20 | | |\n| 25 | Trả lương | Tiền −28 | | Chi phí −28 |\n| 28 | Trả tiền điện, mạng | Tiền −5 | | Chi phí −5 |\n\n> [!EXAMPLE] Ví dụ 2: Kiểm tra cuối tháng\n> **Tiền:** 300 − 70 − 60 + 45 + 24 − 30 + 20 − 28 − 5 = 196.\n> **Tài sản:** tiền 196, phải thu 15, vật liệu 20, trả trước 60, máy 120. Tổng 411.\n> **Nguồn vốn:** phải trả 40, doanh thu chờ phân bổ 24, vốn góp 300, doanh thu trừ chi phí 80 − 33 = 47. Tổng 411. Cân bằng.\n\nCon số 47 **chưa phải** lợi nhuận tháng 1. Công ty chưa tính tiền nhà của tháng 1, chưa tính giấy đã dùng, chưa tính phần máy hao mòn. Chương 3 sẽ sửa điều đó và lợi nhuận sẽ còn 29.\n\n## 3. Trả lời câu hỏi đầu bài\n\nNgày 20, công ty trả 30 cho người bán. Tiền giảm 30, nợ cũng giảm 30, vốn chủ sở hữu không đổi. Công ty **không nghèo đi**. Công ty nghèo đi khi chi phí phát sinh, tức là ngày 25 và ngày 28. Người mới học hay gọi mọi khoản tiền ra là chi phí; bảng trên cho thấy năm lần tiền ra nhưng chỉ hai lần là chi phí.\n\n> [!TIP] Góc nhìn Việt Nam: Đặt cọc và gói trả trước\n> Phòng gym, trung tâm ngoại ngữ và nhà mạng thường thu tiền trước nhiều tháng. Tiền vào rất nhiều nhưng đó là **nợ** khách: nợ buổi tập, nợ buổi học. Khi một trung tâm đóng cửa đột ngột, học viên chính là chủ nợ. Nhìn vào khoản này, bạn hiểu vì sao có nơi tiền đầy két mà vẫn sụp.\n\n> [!WARNING] Lỗi hay gặp: Ghi doanh thu ngay khi khách trả trước\n> Ngày 18, công ty nhận 24 nhưng chưa làm gì cho khách. Nếu ghi doanh thu 24, tháng 1 sẽ lãi ảo, còn tháng 2 và tháng 3 phải làm việc mà không có doanh thu.\n\n> Nguồn: [MISA AMIS: doanh thu chờ phân bổ, tài khoản 3387](https://amis.misa.vn/255379/tai-khoan-338-theo-thong-tu-99/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i02_reports",
      "moduleId": "acc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Bốn báo cáo kể một câu chuyện",
      "summary": "Bốn báo cáo theo Thông tư 99, mỗi báo cáo trả lời một câu hỏi, và các con số nối với nhau.",
      "externalUrl": "https://www.youtube.com/watch?v=NF0macnGe2Y",
      "contentText": "> Câu hỏi của bài: **nếu chỉ được xem một báo cáo, bạn sẽ bỏ lỡ điều gì?**\n\nHọc xong bài này, bạn nêu tên bốn báo cáo theo Thông tư 99 và chỉ ra ba con số nối chúng lại với nhau *(CLO1, CLO2)*.\n\n## 1. Bốn báo cáo, bốn câu hỏi\n\n| Mẫu số | Tên theo Thông tư 99 | Câu hỏi | Thời gian |\n| :--- | :--- | :--- | :--- |\n| B 01-DN | **Báo cáo tình hình tài chính** | Có gì, nợ gì? | Tại một ngày |\n| B 02-DN | **Báo cáo kết quả hoạt động kinh doanh** | Lãi hay lỗ, vì sao? | Trong một kỳ |\n| B 03-DN | **Báo cáo lưu chuyển tiền tệ** | Tiền đến từ đâu, đi đâu? | Trong một kỳ |\n| B 09-DN | **Bản thuyết minh báo cáo tài chính** | Các con số được tính thế nào? | Cả hai |\n\nBáo cáo đầu giống một **bức ảnh**, hai báo cáo sau giống một **đoạn phim**. Bản thuyết minh giống lời chú thích, nơi công ty khai mình chọn cách tính nào.\n\nBảng cân đối kế toán là tên cũ của mẫu B 01-DN. Bạn sẽ còn gặp tên này trong nhiều sách, video, phần mềm, và trong báo cáo trước năm 2026.\n\n## 2. Bốn báo cáo nối nhau ở đâu?\n\n> [!EXAMPLE] Ví dụ 3: Tháng 1 của Giấy Nắng, sau khi điều chỉnh ở Chương 3\n> **Kết quả kinh doanh:** doanh thu 92, chi phí 63, lợi nhuận 29 triệu đồng.\n> **Lưu chuyển tiền tệ:** kinh doanh −24, đầu tư −80, tài chính +300. Tiền tăng 196.\n> **Tình hình tài chính ngày 31/1:** tài sản 391, trong đó tiền 196; nợ phải trả 62; vốn chủ sở hữu 329.\n\nBa điểm nối cần kiểm tra mỗi lần đọc một bộ báo cáo:\n\n1. **Lợi nhuận chảy vào vốn.** Vốn cuối kỳ = 300 góp vào + 29 lãi = 329.\n2. **Tiền phải khớp.** Tiền cuối kỳ trên lưu chuyển tiền tệ là 196, đúng bằng dòng tiền trên báo cáo tình hình tài chính.\n3. **Hai bên phải cân.** 391 = 62 + 329.\n\nBây giờ hãy thử bỏ đi từng báo cáo. Chỉ xem kết quả kinh doanh, bạn thấy lãi 29 và không biết hoạt động kinh doanh đang làm hụt 24 tiền mặt. Chỉ xem tiền, bạn thấy có 196 và tưởng công ty kiếm rất giỏi, trong khi 300 là tiền góp. Vì vậy bốn báo cáo luôn đi cùng nhau.\n\n> [!TIP] Góc nhìn Việt Nam: Nộp khi nào?\n> Theo Thông tư 99, báo cáo tài chính năm nộp trong 90 ngày kể từ ngày kết thúc năm. Với công ty dùng năm dương lịch, mốc này rơi vào cuối tháng 3. Doanh nghiệp nhỏ hơn có thể theo chế độ khác, xem Bài 7.4.\n\n> [!WARNING] Lỗi hay gặp: Ghi \"tháng 1\" cho báo cáo tình hình tài chính\n> Bức ảnh phải có ngày chụp. Báo cáo này ghi \"tại ngày 31/1/2027\", còn báo cáo kết quả kinh doanh ghi \"tháng 1/2027\" vì nó gom cả kỳ.\n\n> Nguồn: [Thông tư 99/2025/TT-BTC, Điều 17 và Điều 25](https://thuvienphapluat.vn/van-ban/Doanh-nghiep/Thong-tu-99-2025-TT-BTC-huong-dan-Che-do-ke-toan-doanh-nghiep-565484.aspx)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i02_accounts",
      "moduleId": "acc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Tài khoản kế toán, Nợ và Có",
      "summary": "Tài khoản chữ T, quy tắc tăng giảm của từng loại và cách đọc số hiệu tài khoản.",
      "externalUrl": "https://www.youtube.com/watch?v=KwfDoYt8QKs",
      "contentText": "> Câu hỏi của bài: **vì sao tiền tăng thì ghi Nợ? Có phải công ty đang nợ ai không?**\n\nHọc xong bài này, bạn mở tài khoản chữ T, ghi đúng bên và tính số dư *(CLO1)*.\n\n## 1. Vì sao cần tài khoản?\n\nBảng ở Bài 2.2 rõ ràng, nhưng một cửa hàng có hàng trăm giao dịch mỗi ngày thì bảng đó dài vô tận. Kế toán gom mọi thay đổi của **cùng một đối tượng** vào một chỗ, gọi là **tài khoản**. Mỗi tài khoản có hai bên, vẽ giống chữ T. Bên trái gọi là **Nợ**, bên phải gọi là **Có**.\n\nHai chữ này chỉ là **tên của hai bên**, không mang nghĩa mắc nợ hay sở hữu. Nếu bạn thấy khó, hãy đọc thầm là \"trái\" và \"phải\".\n\n## 2. Quy tắc tăng giảm\n\n| Loại tài khoản | Tăng ghi bên | Giảm ghi bên | Số dư thường ở |\n| :--- | :---: | :---: | :---: |\n| Tài sản | Nợ | Có | Nợ |\n| Nợ phải trả | Có | Nợ | Có |\n| Vốn chủ sở hữu | Có | Nợ | Có |\n| Doanh thu | Có | Nợ | Không có số dư cuối kỳ |\n| Chi phí | Nợ | Có | Không có số dư cuối kỳ |\n\nBạn chỉ cần nhớ một điều: **tài sản đứng bên trái phương trình nên tăng ở bên trái**. Nợ phải trả và vốn đứng bên phải nên tăng ở bên phải. Doanh thu làm vốn tăng nên theo vốn, ghi bên Có. Chi phí làm vốn giảm nên ngược lại, ghi bên Nợ.\n\n> [!EXAMPLE] Ví dụ 4: Tài khoản 112 của Giấy Nắng trong tháng 1\n> **Bên Nợ, tiền vào:** 300 + 45 + 24 + 20 = 389.\n> **Bên Có, tiền ra:** 70 + 60 + 30 + 28 + 5 = 193.\n> **Số dư cuối tháng:** 389 − 193 = 196, nằm bên Nợ vì đây là tài sản.\n\n## 3. Đọc số hiệu tài khoản\n\nHệ thống tài khoản của Thông tư 99 có 71 tài khoản cấp 1. Chữ số đầu cho biết loại, nên bạn đoán được bản chất của một tài khoản chưa từng gặp:\n\n| Đầu số | Loại | Ví dụ dùng trong khóa học |\n| :---: | :--- | :--- |\n| 1, 2 | Tài sản | 112 Tiền gửi không kỳ hạn, 131 Phải thu của khách hàng, 156 Hàng hóa, 211 Tài sản cố định hữu hình, 242 Chi phí chờ phân bổ |\n| 3 | Nợ phải trả | 331 Phải trả cho người bán, 334 Phải trả người lao động, 341 Vay và nợ thuê tài chính |\n| 4 | Vốn chủ sở hữu | 411 Vốn đầu tư của chủ sở hữu, 421 Lợi nhuận sau thuế chưa phân phối |\n| 5, 7 | Doanh thu, thu nhập | 511 Doanh thu bán hàng và cung cấp dịch vụ, 515 Doanh thu hoạt động tài chính, 711 Thu nhập khác |\n| 6, 8 | Chi phí | 632 Giá vốn hàng bán, 641 Chi phí bán hàng, 642 Chi phí quản lý doanh nghiệp, 811 Chi phí khác |\n| 9 | Xác định kết quả | 911 Xác định kết quả kinh doanh |\n\nCó một số ngoại lệ. 214 Hao mòn tài sản cố định đứng ở đầu số 2 nhưng làm **giảm** tài sản nên ghi tăng bên Có. 521 Các khoản giảm trừ doanh thu cũng đầu số 5 nhưng làm giảm doanh thu nên ghi tăng bên Nợ. Tài khoản 131 và 331 có thể có số dư ở cả hai bên, ví dụ khi khách ứng tiền trước.\n\n> [!TIP] Góc nhìn Việt Nam: Tên tài khoản vừa đổi\n> So với Thông tư 200, tài khoản 112 đổi tên thành \"Tiền gửi không kỳ hạn\", 242 thành \"Chi phí chờ phân bổ\", 3387 thành \"Doanh thu chờ phân bổ\", 155 thành \"Sản phẩm\". Có thêm tài khoản 215 cho tài sản sinh học và 332 cho cổ tức phải trả; các tài khoản như 611 và 631 không còn. Gặp tên cũ trong tài liệu, bạn chỉ cần nhìn số hiệu.\n\n> [!WARNING] Lỗi hay gặp: Ghi trả lương bên Có của tài khoản chi phí\n> Nhiều bạn nghĩ \"tiền ra\" thì mọi thứ đều ghi Có. Chỉ tài khoản tiền ghi Có vì tiền giảm. Chi phí thì đang **tăng**, nên ghi Nợ.\n\n> Nguồn: [Hệ thống tài khoản kế toán doanh nghiệp](https://dulieuphapluat.vn/cong-cu/he-thong-tai-khoan-ke-toan.html); [MISA: các điểm thay đổi của Thông tư 99](https://helpact.misa.vn/kb/tong-hop-cac-diem-thay-doi-trong-thong-tu-99-thay-the-thong-tu-200/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i02_double",
      "moduleId": "acc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Ghi kép và định khoản",
      "summary": "Bốn bước định khoản, toàn bộ bút toán tháng 1 và bảng kiểm tra tổng Nợ bằng tổng Có.",
      "externalUrl": "https://www.youtube.com/watch?v=oQ2jHJ6mXn0",
      "contentText": "> Câu hỏi của bài: **tổng Nợ bằng tổng Có, vậy sổ chắc chắn đúng chưa?**\n\nHọc xong bài này, bạn định khoản được các nghiệp vụ dịch vụ thường gặp và nói được giới hạn của việc kiểm tra tổng Nợ, tổng Có *(CLO1, CLO2)*.\n\n## 1. Quy tắc ghi kép\n\nMỗi nghiệp vụ được ghi vào ít nhất hai tài khoản, một bên Nợ và một bên Có, **tổng số tiền hai bên bằng nhau**. Quy tắc này chỉ là phương trình kế toán viết theo cách khác. Nhà toán học Luca Pacioli in phần mô tả cách ghi này trong một cuốn sách ở Venice năm 1494; các thương nhân Ý đã dùng nó từ trước đó.\n\nBốn bước để **định khoản**, tức là viết ra tài khoản nào ghi Nợ, tài khoản nào ghi Có:\n\n1. **Kể lại** việc xảy ra bằng một câu: công ty nhận gì, đưa gì?\n2. **Chọn tài khoản** cho từng thứ thay đổi.\n3. **Hỏi tăng hay giảm**, rồi tra quy tắc để biết Nợ hay Có.\n4. **Kiểm tra** tổng Nợ bằng tổng Có.\n\n> [!EXAMPLE] Ví dụ 5: Mua máy in, trả một phần\n> **Bước 1:** ngày 3/1 công ty nhận máy in 120, đưa 70 tiền ngân hàng và một lời hứa trả 50.\n> **Bước 2 và 3:** máy (211) tăng, ghi Nợ; tiền gửi (112) giảm, ghi Có; phải trả (331) tăng, ghi Có.\n> Nợ 211 Tài sản cố định hữu hình: 120\n> Có 112 Tiền gửi không kỳ hạn: 70\n> Có 331 Phải trả cho người bán: 50\n> **Bước 4:** 120 = 70 + 50. Bút toán có hơn hai tài khoản như vậy gọi là định khoản phức tạp.\n\n## 2. Toàn bộ bút toán tháng 1\n\n*(Đơn vị: triệu đồng)*\n\n| Ngày | Ghi Nợ | Ghi Có | Số tiền |\n| :---: | :--- | :--- | ---: |\n| 2 | 112 Tiền gửi không kỳ hạn | 411 Vốn đầu tư của chủ sở hữu | 300 |\n| 3 | 211 Tài sản cố định hữu hình | 112 Tiền gửi không kỳ hạn | 70 |\n| 3 | 211 Tài sản cố định hữu hình | 331 Phải trả cho người bán | 50 |\n| 4 | 242 Chi phí chờ phân bổ | 112 Tiền gửi không kỳ hạn | 60 |\n| 5 | 152 Nguyên liệu, vật liệu | 331 Phải trả cho người bán | 20 |\n| 10 | 112 Tiền gửi không kỳ hạn | 511 Doanh thu bán hàng và cung cấp dịch vụ | 45 |\n| 15 | 131 Phải thu của khách hàng | 511 Doanh thu bán hàng và cung cấp dịch vụ | 35 |\n| 18 | 112 Tiền gửi không kỳ hạn | 3387 Doanh thu chờ phân bổ | 24 |\n| 20 | 331 Phải trả cho người bán | 112 Tiền gửi không kỳ hạn | 30 |\n| 22 | 112 Tiền gửi không kỳ hạn | 131 Phải thu của khách hàng | 20 |\n| 25 | 642 Chi phí quản lý doanh nghiệp | 334 Phải trả người lao động | 28 |\n| 25 | 334 Phải trả người lao động | 112 Tiền gửi không kỳ hạn | 28 |\n| 28 | 642 Chi phí quản lý doanh nghiệp | 112 Tiền gửi không kỳ hạn | 5 |\n| | **Tổng cộng** | | **715** |\n\nNgày 25 có hai dòng. Dòng đầu ghi công ty **nợ** nhân viên 28 vì họ đã làm việc. Dòng sau ghi công ty **trả** khoản nợ đó. Tách ra như vậy thì cuối tháng luôn biết còn nợ lương ai không. Trong ví dụ này, để dễ theo dõi, mọi chi phí của công ty dịch vụ được gom vào 642; Chương 5 sẽ tách riêng giá vốn và chi phí bán hàng. Thuế GTGT cũng để đến Chương 5.\n\n## 3. Cân mà vẫn sai\n\nTổng Nợ bằng tổng Có chỉ chứng minh mỗi bút toán đủ hai bên. Nó **không** phát hiện được các lỗi sau:\n\n- Bỏ sót cả một nghiệp vụ.\n- Ghi một nghiệp vụ hai lần.\n- Dùng sai tài khoản, ví dụ ghi máy in vào chi phí.\n- Ghi sai số tiền giống nhau ở cả hai bên.\n\n> [!TIP] Góc nhìn Việt Nam: Tập đọc bút toán như đọc câu chuyện\n> Trong phỏng vấn thực tập kế toán, một câu hỏi quen là: \"Nợ 331, Có 112 là gì?\". Đừng trả lời \"ghi Nợ 331 và ghi Có 112\". Hãy kể: \"Công ty chuyển khoản trả nợ nhà cung cấp\". Mỗi ngày đọc ngược mười bút toán như vậy, bạn sẽ nhanh hơn hẳn.\n\n> [!WARNING] Lỗi hay gặp: Ép cho cân bằng cách thêm số\n> Khi lệch, có người thêm một dòng \"chênh lệch\" để xong việc. Hãy tìm nguyên nhân. Mẹo nhanh: nếu số lệch chia hết cho 2, có thể một số đã ghi nhầm bên; nếu chia hết cho 9, có thể hai chữ số bị đảo, như 54 thành 45.\n\n> Nguồn: [Thông tư 99/2025/TT-BTC, phần tài khoản kế toán](https://thuvienphapluat.vn/van-ban/Doanh-nghiep/Thong-tu-99-2025-TT-BTC-huong-dan-Che-do-ke-toan-doanh-nghiep-565484.aspx)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một tiệm sửa xe có tiền 40, phụ tùng 25, dụng cụ 60, nợ người bán 30 (triệu đồng). Vốn chủ sở hữu là bao nhiêu?\n2. Định khoản: (a) rút 10 triệu từ ngân hàng về quỹ tiền mặt; (b) khách ứng trước 6 triệu cho đơn hàng tháng sau bằng chuyển khoản; (c) mua giấy 8 triệu trả bằng tiền mặt.\n3. Đọc thành câu chuyện: Nợ 112, Có 131: 15.\n\n*Đáp án: 1. 40 + 25 + 60 − 30 = 95 triệu. 2. (a) Nợ 111, Có 112: 10; (b) Nợ 112, Có 131: 6, vì khoản khách ứng trước cho một đơn hàng cụ thể theo dõi ở bên Có của 131; (c) Nợ 152, Có 111: 8. 3. Khách hàng chuyển khoản trả 15 triệu tiền còn nợ.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Principles of Financial Accounting](https://openstax.org/books/principles-financial-accounting/pages/3-3-define-and-describe-the-initial-steps-in-the-accounting-cycle): các bước đầu của chu trình kế toán (tiếng Anh).",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i02_fc",
      "moduleId": "acc_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Tài khoản và ghi kép (9 thẻ)",
      "summary": "Phương trình, quy tắc Nợ Có và các bút toán quen thuộc của chương 2.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "acc_fc02_1",
            "front": "Phương trình kế toán",
            "back": "Tài sản = Nợ phải trả + Vốn chủ sở hữu"
          },
          {
            "id": "acc_fc02_2",
            "front": "Tài sản tăng ghi bên nào?",
            "back": "Bên Nợ, bên trái"
          },
          {
            "id": "acc_fc02_3",
            "front": "Doanh thu tăng ghi bên nào, vì sao?",
            "back": "Bên Có, vì doanh thu làm vốn chủ sở hữu tăng"
          },
          {
            "id": "acc_fc02_4",
            "front": "Tài khoản đầu số 6 là loại gì?",
            "back": "Chi phí"
          },
          {
            "id": "acc_fc02_5",
            "front": "Khách trả trước cho gói dịch vụ nhiều tháng ghi vào đâu?",
            "back": "Có 3387, là một khoản nợ phải trả"
          },
          {
            "id": "acc_fc02_6",
            "front": "Trả nợ người bán có phải là chi phí không?",
            "back": "Không. Tiền giảm, nợ giảm, vốn không đổi"
          },
          {
            "id": "acc_fc02_7",
            "front": "Tên mới của Bảng cân đối kế toán",
            "back": "Báo cáo tình hình tài chính, mẫu B 01-DN"
          },
          {
            "id": "acc_fc02_8",
            "front": "Tổng Nợ bằng tổng Có nhưng sổ vẫn sai khi nào?",
            "back": "Bỏ sót, ghi trùng, sai tài khoản, sai số tiền ở cả hai bên"
          },
          {
            "id": "acc_fc02_9",
            "front": "Số dư của tài khoản tài sản tính thế nào?",
            "back": "Dư đầu kỳ + tổng Nợ − tổng Có"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i02_quiz",
      "moduleId": "acc_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Tài khoản và kế toán kép (8 câu • 12 phút)",
      "summary": "Phân tích nghiệp vụ, quy tắc Nợ Có và định khoản.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "acc_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Phương trình kế toán nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Tài sản = Doanh thu − Chi phí"
              },
              {
                "id": "b",
                "text": "Tài sản = Nợ phải trả + Vốn chủ sở hữu"
              },
              {
                "id": "c",
                "text": "Tài sản + Nợ phải trả = Vốn chủ sở hữu"
              },
              {
                "id": "d",
                "text": "Tiền = Lợi nhuận"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mọi thứ công ty có đều đến từ người khác hoặc từ chủ sở hữu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "acc_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Theo Thông tư 99/2025, báo cáo nào cho biết tài sản và nguồn vốn tại một ngày?",
            "options": [
              {
                "id": "a",
                "text": "Báo cáo tình hình tài chính"
              },
              {
                "id": "b",
                "text": "Báo cáo kết quả hoạt động kinh doanh"
              },
              {
                "id": "c",
                "text": "Báo cáo lưu chuyển tiền tệ"
              },
              {
                "id": "d",
                "text": "Tờ khai thuế GTGT"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đây là mẫu B 01-DN, trước năm 2026 gọi là Bảng cân đối kế toán.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "acc_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Công ty chuyển khoản trả 30 triệu nợ người bán. Ảnh hưởng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tài sản giảm, vốn chủ sở hữu giảm"
              },
              {
                "id": "b",
                "text": "Tài sản giảm, chi phí tăng"
              },
              {
                "id": "c",
                "text": "Tài sản giảm, nợ phải trả giảm, vốn chủ sở hữu không đổi"
              },
              {
                "id": "d",
                "text": "Không có gì thay đổi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trả nợ không phải chi phí; chi phí đã được ghi, hoặc sẽ được ghi, khi dùng thứ đã mua.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "acc_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Trung tâm Anh ngữ thu 12 triệu học phí cho khóa 6 tháng bắt đầu từ tháng sau. Hôm nay ghi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Tiền tăng, doanh thu tăng"
              },
              {
                "id": "b",
                "text": "Tiền tăng, vốn góp tăng"
              },
              {
                "id": "c",
                "text": "Chưa ghi gì cho đến khi khóa học kết thúc"
              },
              {
                "id": "d",
                "text": "Tiền tăng, nợ phải trả tăng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trung tâm đang nợ học viên các buổi học nên ghi vào doanh thu chờ phân bổ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "acc_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao chi phí tăng được ghi bên Nợ?",
            "options": [
              {
                "id": "a",
                "text": "Vì công ty đang mắc nợ"
              },
              {
                "id": "b",
                "text": "Vì chi phí làm vốn chủ sở hữu giảm, mà vốn giảm ghi bên Nợ"
              },
              {
                "id": "c",
                "text": "Vì tiền luôn ghi bên Nợ"
              },
              {
                "id": "d",
                "text": "Vì chi phí là nợ phải trả"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nợ và Có chỉ là tên hai bên; quy tắc suy ra từ phương trình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "acc_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Mua máy tính 25 triệu, trả ngay 10 triệu bằng chuyển khoản, còn lại nợ. Giả sử máy đủ điều kiện là tài sản cố định và bỏ qua thuế. Định khoản nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Nợ 211: 10; Có 112: 10"
              },
              {
                "id": "b",
                "text": "Nợ 112: 10; Nợ 331: 15; Có 211: 25"
              },
              {
                "id": "c",
                "text": "Nợ 211: 25; Có 112: 10; Có 331: 15"
              },
              {
                "id": "d",
                "text": "Nợ 642: 25; Có 112: 25"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Máy ghi theo toàn bộ giá mua 25, không phụ thuộc đã trả bao nhiêu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "acc_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Tài khoản 131 có số dư đầu tháng 12 bên Nợ; trong tháng bán chịu 40, khách trả 33 (triệu đồng). Số dư cuối tháng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "19, bên Nợ"
              },
              {
                "id": "b",
                "text": "5, bên Nợ"
              },
              {
                "id": "c",
                "text": "85, bên Nợ"
              },
              {
                "id": "d",
                "text": "19, bên Có"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "12 + 40 − 33 = 19; phải thu là tài sản nên dư bên Nợ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "acc_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Đầu năm: tài sản 500, nợ phải trả 200. Trong năm chủ góp thêm 50, công ty lãi 70, không chia lãi. Vốn chủ sở hữu cuối năm là bao nhiêu (triệu đồng)?",
            "options": [
              {
                "id": "a",
                "text": "370"
              },
              {
                "id": "b",
                "text": "620"
              },
              {
                "id": "c",
                "text": "120"
              },
              {
                "id": "d",
                "text": "420"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Vốn đầu năm 500 − 200 = 300; cộng 50 góp thêm và 70 lãi được 420.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i03_accrual",
      "moduleId": "acc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Lợi nhuận và cơ sở dồn tích",
      "summary": "Vì sao tiền và lợi nhuận lệch nhau, và vì sao cuối kỳ phải điều chỉnh sổ.",
      "externalUrl": "https://www.youtube.com/watch?v=a1zQHLU9css",
      "contentText": "> Câu hỏi của bài: **trong tháng 1, hoạt động kinh doanh của công ty hụt 24 triệu đồng tiền mặt. Vậy sao kế toán lại báo lãi 29 triệu?**\n\nHọc xong bài này, bạn tính lợi nhuận theo hai cách, tiền và dồn tích, rồi giải thích phần chênh lệch *(CLO1, CLO2)*.\n\n## 1. Hai cách trả lời câu \"tháng này lãi bao nhiêu?\"\n\n**Cơ sở tiền** đếm tiền vào trừ tiền ra. **Cơ sở dồn tích** đếm phần việc đã làm xong trừ nguồn lực đã dùng. Luật và chuẩn mực kế toán Việt Nam yêu cầu doanh nghiệp lập kết quả kinh doanh theo cơ sở dồn tích.\n\n> [!EXAMPLE] Ví dụ 1: Tháng 1 của Giấy Nắng, nhìn bằng hai cặp kính\n> **Theo tiền:** thu từ khách 45 + 24 + 20 = 89. Chi cho kinh doanh: tiền nhà 60, giấy mực 20, lương 28, điện 5, tổng 113. Kết quả 89 − 113 = −24.\n> **Theo dồn tích:** doanh thu của việc đã làm 92, chi phí của thứ đã dùng 63. Kết quả 92 − 63 = 29.\n> **Chênh lệch lớn nhất** đến từ tiền nhà: trả 60 cho 6 tháng, nhưng tháng 1 chỉ dùng 10.\n\nCách nào đúng? Cả hai đều đúng, nhưng trả lời hai câu khác nhau. Tiền cho biết công ty có **sống sót** đến tháng sau không. Lợi nhuận cho biết công việc này có **đáng làm** không. Chị Lan cần cả hai.\n\n## 2. Vì sao sổ cuối tháng chưa dùng được ngay?\n\nTrong tháng, Minh chỉ ghi khi có chứng từ: hóa đơn, phiếu chi, giấy báo ngân hàng. Nhưng nhiều thay đổi diễn ra **âm thầm**, không có tờ giấy nào gửi đến:\n\n- Mỗi ngày trôi qua, công ty dùng mất một ngày thuê nhà đã trả trước.\n- Máy in mòn đi sau mỗi bản in.\n- Nhân viên đã làm mấy ngày cuối tháng nhưng kỳ lương chưa tới.\n- Đơn hàng làm xong một phần, chưa xuất hóa đơn.\n\n**Bút toán điều chỉnh** là cách ghi lại những thay đổi âm thầm đó vào ngày cuối kỳ, trước khi lập báo cáo.\n\n## 3. Bốn nhóm điều chỉnh\n\n| | Tiền đi trước | Tiền đi sau |\n| :--- | :--- | :--- |\n| **Chi phí** | Chi phí chờ phân bổ, khấu hao, vật liệu đã dùng | Chi phí phải trả: lương, lãi vay, điện chưa có hóa đơn |\n| **Doanh thu** | Doanh thu chờ phân bổ | Doanh thu đã làm, chưa xuất hóa đơn |\n\nHai đặc điểm chung giúp bạn tự kiểm tra: mỗi bút toán điều chỉnh luôn chạm vào **một tài khoản kết quả** (doanh thu hoặc chi phí) và **một tài khoản của báo cáo tình hình tài chính**; và **không bao giờ chạm vào tài khoản tiền**.\n\n> [!TIP] Góc nhìn Việt Nam: Lãi trên giấy và tiền thật ở doanh nghiệp xây dựng\n> Nhà thầu xây dựng thường ghi doanh thu theo khối lượng hoàn thành trong khi chủ đầu tư trả chậm nhiều tháng. Báo cáo có lãi mà công ty vẫn thiếu tiền trả thợ. Khi đọc báo cáo của ngành này, người có kinh nghiệm luôn xem khoản phải thu tăng bao nhiêu rồi mới tin con số lãi.\n\n> [!WARNING] Lỗi hay gặp: Điều chỉnh cho \"đẹp\" con số\n> Điều chỉnh là để phản ánh đúng việc đã xảy ra, không phải để đạt con số sếp muốn. Mỗi bút toán cần một bảng tính và lý do kèm theo, để người khác tính lại được.\n\n> Nguồn: [MISA AMIS: Chuẩn mực số 01 và cơ sở dồn tích](https://amis.misa.vn/39016/chuan-muc-ke-toan/)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i03_adjust",
      "moduleId": "acc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Sáu bút toán điều chỉnh của tháng 1",
      "summary": "Phân bổ tiền nhà, khấu hao, vật liệu đã dùng, doanh thu nhận trước, lương và doanh thu chưa ghi.",
      "externalUrl": "https://www.youtube.com/watch?v=1UAHqHeRyQo",
      "contentText": "> Câu hỏi của bài: **nếu Minh quên sáu bút toán này, chị Lan sẽ tưởng tháng 1 lãi bao nhiêu?**\n\nHọc xong bài này, bạn tính và ghi đúng các bút toán điều chỉnh thường gặp, rồi nói được mỗi bút toán làm lợi nhuận tăng hay giảm *(CLO1, CLO2)*.\n\n## 1. Tiền đã đi trước, nay ghi phần đã dùng\n\n**Tiền nhà.** Công ty trả trước 60 cho 6 tháng. Hết tháng 1, một tháng đã dùng xong: 60 / 6 = 10.\n\n**Khấu hao máy in.** Máy 120 dự kiến dùng 5 năm, tức 60 tháng, không tính giá trị thu hồi. Mỗi tháng 120 / 60 = 2. Ta không trừ thẳng vào tài khoản 211 mà ghi vào tài khoản hao mòn 214, để người đọc vẫn thấy giá mua ban đầu.\n\n**Giấy mực đã dùng.** Mua 20, kiểm kê cuối tháng còn 8. Đã dùng 20 − 8 = 12. Kế toán không cần theo dõi từng tờ giấy, chỉ cần đếm phần còn lại.\n\n## 2. Khách trả trước, nay đã làm một phần\n\nNgày 18, khách trả 24 cho gói chăm sóc bộ nhận diện trong 3 tháng, tính từ tháng 1. Đến 31/1, công ty đã làm xong phần việc của tháng đầu: 24 / 3 = 8. Khoản nợ khách giảm 8 và doanh thu tăng 8.\n\n## 3. Tiền chưa đi, nhưng việc đã xong\n\n**Lương.** Kỳ lương tính đến ngày 25. Từ ngày 26 đến 31, nhân viên làm thêm phần công trị giá 6, sẽ trả vào tháng 2. Đó là chi phí của tháng 1.\n\n**Doanh thu chưa xuất hóa đơn.** Ngày 31, công ty hoàn thành và bàn giao phần thiết kế menu trị giá 4, khách đã xác nhận, hóa đơn chưa kịp ghi sổ. Doanh thu thuộc tháng 1.\n\n## 4. Bảng tổng hợp sáu bút toán\n\n*(Đơn vị: triệu đồng)*\n\n| Nội dung | Ghi Nợ | Ghi Có | Số tiền | Lợi nhuận |\n| :--- | :--- | :--- | ---: | ---: |\n| Tiền nhà tháng 1 | 642 Chi phí quản lý doanh nghiệp | 242 Chi phí chờ phân bổ | 10 | −10 |\n| Khấu hao máy in | 642 Chi phí quản lý doanh nghiệp | 214 Hao mòn tài sản cố định | 2 | −2 |\n| Giấy mực đã dùng | 642 Chi phí quản lý doanh nghiệp | 152 Nguyên liệu, vật liệu | 12 | −12 |\n| Gói chăm sóc, tháng đầu | 3387 Doanh thu chờ phân bổ | 511 Doanh thu bán hàng và cung cấp dịch vụ | 8 | +8 |\n| Lương chưa trả | 642 Chi phí quản lý doanh nghiệp | 334 Phải trả người lao động | 6 | −6 |\n| Thiết kế menu | 131 Phải thu của khách hàng | 511 Doanh thu bán hàng và cung cấp dịch vụ | 4 | +4 |\n| **Tổng ảnh hưởng** | | | | **−18** |\n\n> [!EXAMPLE] Ví dụ 2: Trước và sau điều chỉnh\n> **Trước:** doanh thu 80, chi phí 33, \"lãi\" 47.\n> **Sau:** doanh thu 80 + 8 + 4 = 92; chi phí 33 + 10 + 2 + 12 + 6 = 63; lãi 29.\n> **Kết luận:** quên điều chỉnh làm lãi cao hơn thật 18 triệu đồng, tức khoảng 62% so với con số đúng. Chị Lan có thể đã rút tiền chia lãi dựa trên một con số không có thật.\n\n> [!EXAMPLE] Ví dụ 3: Tự tính nhanh: lãi vay\n> Giả sử ngày 1/3, một công ty vay 200 triệu đồng, lãi 9% một năm, trả lãi mỗi quý.\n> Cuối tháng 3 chưa trả lãi, nhưng đã dùng tiền một tháng: 200 × 9% / 12 = 1,5 triệu đồng.\n> Ghi Nợ 635 Chi phí tài chính: 1,5; Có 335 Chi phí phải trả: 1,5.\n\n> [!TIP] Góc nhìn Việt Nam: Khấu hao theo quy định thuế\n> Kế toán chọn thời gian khấu hao theo thời gian sử dụng thực tế. Cơ quan thuế lại có khung thời gian riêng cho từng nhóm tài sản khi tính chi phí được trừ. Hai con số có thể khác nhau, và doanh nghiệp giữ bảng theo dõi phần chênh lệch. Khi đi làm, hãy hỏi ngay: \"Bảng khấu hao này dùng cho kế toán hay cho thuế?\"\n\n> [!WARNING] Lỗi hay gặp: Ghi tiền trong bút toán điều chỉnh\n> Thấy \"lương tháng 1 chưa trả\", nhiều bạn ghi Có 112. Tiền chưa hề đi. Hãy ghi Có 334, khi nào chuyển khoản mới ghi giảm tiền.\n\n> Nguồn: [Chế độ kế toán theo Thông tư 99/2025](https://luatvietnam.vn/thue-phi-le-phi/diem-moi-cua-thong-tu-99-ve-che-do-ke-toan-doanh-nghiep-565-105064-article.html)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i03_closing",
      "moduleId": "acc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Kết chuyển và xác định kết quả",
      "summary": "Vì sao doanh thu, chi phí phải về 0, ba bút toán kết chuyển qua 911 và trường hợp lỗ.",
      "externalUrl": "https://www.youtube.com/watch?v=Ro9iebxJS00",
      "contentText": "> Câu hỏi của bài: **vì sao đầu tháng 2 doanh thu lại bắt đầu từ 0, còn tiền thì không?**\n\nHọc xong bài này, bạn thực hiện các bút toán kết chuyển để tìm lãi hoặc lỗ và chuyển kết quả sang vốn chủ sở hữu *(CLO1, CLO2)*.\n\n## 1. Tài khoản tạm thời và tài khoản thường trực\n\nTài khoản tài sản, nợ phải trả và vốn là **thường trực**: tiền cuối tháng 1 là tiền đầu tháng 2. Tài khoản doanh thu, chi phí là **tạm thời**: chúng giống đồng hồ đo quãng đường của một chuyến đi. Mỗi kỳ mới phải bấm về 0, nếu không ta sẽ cộng doanh thu tháng 1 vào tháng 2 và không so sánh được.\n\nViệc đưa chúng về 0 gọi là **kết chuyển**. Nơi nhận là 911 Xác định kết quả kinh doanh. Bên Có của 911 gom doanh thu, bên Nợ gom chi phí. Phần chênh lệch là lãi hoặc lỗ, được chuyển sang 421 Lợi nhuận sau thuế chưa phân phối.\n\n## 2. Ba bút toán của tháng 1\n\n*(Đơn vị: triệu đồng)*\n\n| Bước | Ghi Nợ | Ghi Có | Số tiền |\n| :--- | :--- | :--- | ---: |\n| 1. Chuyển doanh thu | 511 Doanh thu bán hàng và cung cấp dịch vụ | 911 Xác định kết quả kinh doanh | 92 |\n| 2. Chuyển chi phí | 911 Xác định kết quả kinh doanh | 642 Chi phí quản lý doanh nghiệp | 63 |\n| 3. Chuyển lợi nhuận | 911 Xác định kết quả kinh doanh | 421 Lợi nhuận sau thuế chưa phân phối | 29 |\n\n> [!EXAMPLE] Ví dụ 4: Tài khoản 911 sau khi kết chuyển\n> **Bên Có:** 92. **Bên Nợ:** 63 + 29 = 92. Tài khoản 911 không còn số dư.\n> **Các tài khoản 511 và 642** cũng về 0, sẵn sàng cho tháng 2.\n> **Tài khoản 421** dư Có 29: đây là lợi nhuận đang giữ lại trong công ty.\n\nVì sao không có bút toán thuế thu nhập doanh nghiệp? Theo Luật số 33/2026, doanh nghiệp nhỏ và vừa được miễn thuế này trong 3 năm kể từ khi được cấp giấy chứng nhận đăng ký lần đầu, áp dụng từ 1/1/2027. Bài học giả định Giấy Nắng đủ điều kiện. Nếu phải nộp, sẽ có thêm hai bút toán: ghi chi phí thuế vào 821 Chi phí thuế thu nhập doanh nghiệp, rồi kết chuyển 821 sang 911 trước khi tính lợi nhuận sau thuế.\n\n## 3. Nếu lỗ thì sao?\n\nGiả sử doanh thu chỉ có 50 và chi phí vẫn 63. Bên Nợ của 911 lớn hơn bên Có 13. Để đưa 911 về 0, ta ghi Có 911 và ghi Nợ 421 số tiền 13. Tài khoản 421 dư bên Nợ nghĩa là lỗ lũy kế, và nó được trình bày **số âm trong vốn chủ sở hữu**, không phải ở phần tài sản.\n\n> [!TIP] Góc nhìn Việt Nam: Phần mềm kết chuyển bằng một nút bấm\n> Hầu hết phần mềm kế toán ở Việt Nam có nút \"Kết chuyển lãi lỗ\". Nút này chạy đúng quy tắc, nhưng nó kết chuyển cả những gì bạn ghi sai. Trước khi bấm, hãy chắc rằng sáu bút toán điều chỉnh đã có; sau khi bấm, hãy mở tài khoản 911 xem số dư có bằng 0 không.\n\n> [!WARNING] Lỗi hay gặp: Kết chuyển cả tài khoản 242 hay 3387\n> Tên có chữ \"chi phí\" và \"doanh thu\" nên nhiều bạn chuyển chúng sang 911. Nhưng 242 là **tài sản** (đầu số 2) và 3387 là **nợ phải trả** (đầu số 3). Chúng giữ số dư qua tháng sau. Hãy nhìn chữ số đầu, đừng nhìn tên.\n\n> Nguồn: [Luật số 33/2026/QH16: miễn thuế thu nhập doanh nghiệp 3 năm](https://thue.man.net.vn/luat-so-33-2026-qh16/)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i03_statements",
      "moduleId": "acc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Từ bảng cân đối thử đến báo cáo",
      "summary": "Lập bảng cân đối thử đã điều chỉnh, ba báo cáo của tháng 1 và nhìn lại cả chu trình.",
      "externalUrl": "https://www.youtube.com/watch?v=5tjmy-CAZYw",
      "contentText": "> Câu hỏi của bài: **từ một chồng bút toán, làm sao ra được báo cáo mà ngân hàng đọc được?**\n\nHọc xong bài này, bạn lập được bảng cân đối thử, báo cáo kết quả kinh doanh và báo cáo tình hình tài chính đơn giản *(CLO1, CLO2)*.\n\n## 1. Bảng cân đối thử đã điều chỉnh\n\nBảng cân đối thử, ở Việt Nam hay gọi là bảng cân đối tài khoản hoặc bảng cân đối số phát sinh, liệt kê số dư của mọi tài khoản. Tổng dư Nợ phải bằng tổng dư Có.\n\n*(Đơn vị: triệu đồng)*\n\n| Tài khoản, ngày 31/1, trước kết chuyển | Dư Nợ | Dư Có |\n| :--- | ---: | ---: |\n| 112 Tiền gửi không kỳ hạn | 196 | |\n| 131 Phải thu của khách hàng | 19 | |\n| 152 Nguyên liệu, vật liệu | 8 | |\n| 211 Tài sản cố định hữu hình | 120 | |\n| 214 Hao mòn tài sản cố định | | 2 |\n| 242 Chi phí chờ phân bổ | 50 | |\n| 331 Phải trả cho người bán | | 40 |\n| 334 Phải trả người lao động | | 6 |\n| 3387 Doanh thu chờ phân bổ | | 16 |\n| 411 Vốn đầu tư của chủ sở hữu | | 300 |\n| 511 Doanh thu bán hàng và cung cấp dịch vụ | | 92 |\n| 642 Chi phí quản lý doanh nghiệp | 63 | |\n| **Tổng cộng** | **456** | **456** |\n\n## 2. Ba báo cáo của tháng 1\n\n**Báo cáo kết quả hoạt động kinh doanh, tháng 1/2027** (dạng rút gọn)\n\n| Chỉ tiêu | Số tiền |\n| :--- | ---: |\n| Doanh thu dịch vụ | 92 |\n| Lương (28 + 6) | (34) |\n| Vật liệu đã dùng | (12) |\n| Tiền thuê nhà | (10) |\n| Điện, mạng | (5) |\n| Khấu hao | (2) |\n| **Lợi nhuận** | **29** |\n\n**Báo cáo tình hình tài chính, tại ngày 31/1/2027** (dạng rút gọn)\n\n| Tài sản | Số tiền | Nguồn vốn | Số tiền |\n| :--- | ---: | :--- | ---: |\n| Tiền | 196 | Phải trả người bán | 40 |\n| Phải thu khách hàng | 19 | Phải trả người lao động | 6 |\n| Vật liệu | 8 | Doanh thu chờ phân bổ | 16 |\n| Chi phí chờ phân bổ | 50 | Vốn góp của chủ sở hữu | 300 |\n| Máy in, giá trị còn lại (120 − 2) | 118 | Lợi nhuận chưa phân phối | 29 |\n| **Tổng tài sản** | **391** | **Tổng nguồn vốn** | **391** |\n\n> [!EXAMPLE] Ví dụ 5: Báo cáo lưu chuyển tiền tệ tháng 1, viết gọn\n> **Kinh doanh:** thu khách 89, trả tiền nhà 60, trả người bán giấy mực 20, trả lương 28, trả điện 5. Kết quả −24.\n> **Đầu tư:** trả tiền máy in 70 ngày 3 và 10 ngày 20. Kết quả −80.\n> **Tài chính:** chủ góp vốn +300.\n> **Tiền tăng trong tháng:** −24 − 80 + 300 = 196, khớp với dòng tiền ở trên.\n\nKhoản 30 trả người bán ngày 20 được tách thành 20 cho giấy mực (kinh doanh) và 10 cho máy in (đầu tư). Mua máy là quyết định dài hạn nên không trộn với chi tiêu hằng ngày.\n\n## 3. Chu trình kế toán trong tám bước\n\n1. Phân tích nghiệp vụ từ chứng từ.\n2. Ghi sổ nhật ký.\n3. Chuyển sang sổ cái.\n4. Lập bảng cân đối thử lần một.\n5. Ghi các bút toán điều chỉnh và lập bảng cân đối thử đã điều chỉnh.\n6. Lập các báo cáo tài chính.\n7. Kết chuyển doanh thu, chi phí.\n8. Khóa sổ và kiểm tra lần cuối: chỉ còn tài khoản thường trực có số dư.\n\nSách nước ngoài có thể tách thành chín hay mười bước. Ở Việt Nam, nhiều đơn vị kết chuyển trước rồi mới in báo cáo, vì phần mềm lấy số từ 911. Thứ tự này không làm thay đổi con số.\n\n> [!TIP] Góc nhìn Việt Nam: Kỳ kế toán năm đầu tiên\n> Luật Kế toán cho phép công ty mới thành lập có kỳ đầu hoặc kỳ cuối ngắn hơn 90 ngày cộng vào năm liền kề, nhưng kỳ gộp phải ngắn hơn 15 tháng. Nhờ vậy, công ty mở tháng 11 không phải làm riêng một bộ báo cáo cho hai tháng.\n\n> [!WARNING] Lỗi hay gặp: Quên trừ hao mòn\n> Tài khoản 214 dư Có nhưng không nằm ở nguồn vốn. Nó đứng bên tài sản với dấu trừ: 120 − 2 = 118. Đặt nhầm chỗ thì hai bên vẫn cân mà tổng tài sản sai.\n\n> Nguồn: [Thông tư 99/2025/TT-BTC, phần báo cáo tài chính](https://thuvienphapluat.vn/van-ban/Doanh-nghiep/Thong-tu-99-2025-TT-BTC-huong-dan-Che-do-ke-toan-doanh-nghiep-565484.aspx); [Luật Kế toán, tóm tắt](https://taf.vn/luat-ke-toan.html)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Ngày 1/2 công ty trả 36 triệu đồng phí bảo hiểm 12 tháng, ghi vào 242. Viết bút toán điều chỉnh ngày 28/2.\n2. Doanh thu 140, giá vốn và chi phí 155 (triệu đồng). Viết các bút toán kết chuyển.\n3. Quên ghi khấu hao 5 triệu thì tổng tài sản, lợi nhuận và vốn chủ sở hữu sai thế nào?\n\n*Đáp án: 1. Nợ 642, Có 242: 36 / 12 = 3. 2. Nợ 511, Có 911: 140; Nợ 911, Có 642: 155; lỗ 15 nên Nợ 421, Có 911: 15. 3. Cả ba đều cao hơn thật 5 triệu.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Principles of Financial Accounting](https://openstax.org/books/principles-financial-accounting/pages/4-2-discuss-the-adjustment-process-and-illustrate-common-types-of-adjusting-entries): các loại bút toán điều chỉnh (tiếng Anh).",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i03_fc",
      "moduleId": "acc_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Điều chỉnh và kết chuyển (9 thẻ)",
      "summary": "Các bút toán cuối kỳ và thứ tự của chu trình kế toán.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "acc_fc03_1",
            "front": "Bút toán điều chỉnh không bao giờ chạm vào tài khoản nào?",
            "back": "Tài khoản tiền"
          },
          {
            "id": "acc_fc03_2",
            "front": "Phân bổ tiền thuê nhà trả trước",
            "back": "Nợ 642, Có 242"
          },
          {
            "id": "acc_fc03_3",
            "front": "Khấu hao tài sản cố định dùng ở văn phòng",
            "back": "Nợ 642, Có 214"
          },
          {
            "id": "acc_fc03_4",
            "front": "Đã làm một phần gói dịch vụ khách trả trước",
            "back": "Nợ 3387, Có 511"
          },
          {
            "id": "acc_fc03_5",
            "front": "Lương cuối tháng chưa trả",
            "back": "Nợ 642, Có 334"
          },
          {
            "id": "acc_fc03_6",
            "front": "Kết chuyển doanh thu",
            "back": "Nợ 511, Có 911"
          },
          {
            "id": "acc_fc03_7",
            "front": "Kết chuyển lãi",
            "back": "Nợ 911, Có 421"
          },
          {
            "id": "acc_fc03_8",
            "front": "Kết chuyển lỗ",
            "back": "Nợ 421, Có 911"
          },
          {
            "id": "acc_fc03_9",
            "front": "Tài khoản tạm thời gồm những loại nào?",
            "back": "Doanh thu, thu nhập, chi phí và 911"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i03_quiz",
      "moduleId": "acc_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Kết chuyển và lập báo cáo (8 câu • 12 phút)",
      "summary": "Dồn tích, điều chỉnh, kết chuyển và bảng cân đối thử.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "acc_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu và chi phí được kết chuyển vào tài khoản nào?",
            "options": [
              {
                "id": "a",
                "text": "411 Vốn đầu tư của chủ sở hữu"
              },
              {
                "id": "b",
                "text": "911 Xác định kết quả kinh doanh"
              },
              {
                "id": "c",
                "text": "131 Phải thu của khách hàng"
              },
              {
                "id": "d",
                "text": "242 Chi phí chờ phân bổ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tài khoản 911 gom doanh thu và chi phí rồi chuyển phần chênh lệch sang 421.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "acc_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm nào chỉ gồm tài khoản thường trực, giữ số dư qua kỳ sau?",
            "options": [
              {
                "id": "a",
                "text": "112, 242, 331, 411"
              },
              {
                "id": "b",
                "text": "112, 511, 642, 411"
              },
              {
                "id": "c",
                "text": "511, 632, 641, 642"
              },
              {
                "id": "d",
                "text": "911, 511, 131, 211"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tài khoản tài sản, nợ và vốn giữ số dư; doanh thu, chi phí và 911 thì không.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "acc_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Công ty quên bút toán phân bổ tiền nhà trả trước của tháng. Hậu quả là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tài sản cao hơn, lợi nhuận thấp hơn thật"
              },
              {
                "id": "b",
                "text": "Nợ phải trả cao hơn thật"
              },
              {
                "id": "c",
                "text": "Tài sản và lợi nhuận đều cao hơn thật"
              },
              {
                "id": "d",
                "text": "Không ảnh hưởng gì vì tiền đã trả"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phần tiền nhà đã dùng vẫn nằm ở tài sản và chưa vào chi phí.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "acc_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao một công ty có lãi vẫn có thể hết tiền trả lương?",
            "options": [
              {
                "id": "a",
                "text": "Vì kế toán tính sai lãi"
              },
              {
                "id": "b",
                "text": "Vì lợi nhuận luôn nhỏ hơn tiền"
              },
              {
                "id": "c",
                "text": "Vì lương không phải chi phí"
              },
              {
                "id": "d",
                "text": "Doanh thu đã ghi nhưng khách chưa trả, trong khi các khoản chi đến hạn ngay"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lợi nhuận đo việc đã làm, tiền đo khoản đã thu; hai thời điểm có thể cách nhau nhiều tháng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "acc_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Tài khoản 214 trên báo cáo tình hình tài chính được trình bày thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Số dương trong nợ phải trả"
              },
              {
                "id": "b",
                "text": "Số âm trong phần tài sản"
              },
              {
                "id": "c",
                "text": "Số dương trong vốn chủ sở hữu"
              },
              {
                "id": "d",
                "text": "Không trình bày"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hao mòn làm giảm giá trị còn lại của tài sản cố định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "acc_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Xe tải 480 triệu đồng, dùng 8 năm, không có giá trị thu hồi, khấu hao đều. Chi phí khấu hao một tháng là bao nhiêu triệu đồng?",
            "options": [
              {
                "id": "a",
                "text": "60"
              },
              {
                "id": "b",
                "text": "40"
              },
              {
                "id": "c",
                "text": "5"
              },
              {
                "id": "d",
                "text": "4"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "8 năm là 96 tháng; 480 / 96 = 5.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "acc_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Cuối kỳ kiểm kê còn 14 triệu đồng văn phòng phẩm; đầu kỳ có 9, mua thêm 30. Bút toán điều chỉnh nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Nợ 642, Có 152: 25"
              },
              {
                "id": "b",
                "text": "Nợ 642, Có 152: 14"
              },
              {
                "id": "c",
                "text": "Nợ 152, Có 642: 25"
              },
              {
                "id": "d",
                "text": "Nợ 642, Có 112: 30"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đã dùng 9 + 30 − 14 = 25.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "acc_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Trước điều chỉnh, lợi nhuận là 60 triệu đồng. Cần ghi thêm: khấu hao 7, doanh thu nhận trước đã làm xong 10, lương chưa trả 5. Lợi nhuận đúng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "62 triệu đồng"
              },
              {
                "id": "b",
                "text": "38 triệu đồng"
              },
              {
                "id": "c",
                "text": "82 triệu đồng"
              },
              {
                "id": "d",
                "text": "58 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "60 − 7 + 10 − 5 = 58.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i04_vouchers",
      "moduleId": "acc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Quy trình kế toán bắt đầu từ chứng từ",
      "summary": "Năm chặng của công việc kế toán, chứng từ hợp lệ cần có gì, cách kiểm tra và phân loại.",
      "externalUrl": "https://www.youtube.com/watch?v=IHqODEAvhSc",
      "contentText": "> Câu hỏi của bài: **không có giấy tờ, một giao dịch có thật có được ghi vào sổ không?**\n\nHọc xong bài này, bạn mô tả đường đi của một chứng từ từ lúc lập đến lúc lưu và phát hiện chứng từ thiếu nội dung *(CLO1, CLO4)*.\n\n## 1. Năm chặng công việc\n\nBạn đã học cách ghi. Chương này trả lời câu hỏi khác: trong một công ty thật, ai làm gì, theo thứ tự nào?\n\n1. **Thu thập:** nhận hóa đơn, phiếu nhập kho, bảng chấm công, sao kê ngân hàng.\n2. **Kiểm tra và phân loại:** đúng không, đủ không, thuộc loại nghiệp vụ nào.\n3. **Ghi sổ:** nhật ký, sổ cái, sổ chi tiết.\n4. **Đối chiếu và điều chỉnh:** so sổ với thực tế, ghi bút toán cuối kỳ.\n5. **Cung cấp thông tin:** báo cáo cho người cần, đúng hạn, rồi lưu trữ.\n\n## 2. Chứng từ là gì và cần có gì?\n\n**Chứng từ kế toán** là giấy tờ hoặc dữ liệu điện tử chứng minh nghiệp vụ đã phát sinh và hoàn thành. Mỗi nghiệp vụ chỉ lập **một lần** chứng từ. Theo Luật Kế toán, chứng từ có các nội dung chủ yếu sau:\n\n- Tên và số hiệu của chứng từ; ngày, tháng, năm lập.\n- Tên, địa chỉ của bên lập và bên nhận.\n- Nội dung nghiệp vụ; số lượng, đơn giá và số tiền, trong đó tổng tiền thu, chi ghi bằng cả số và chữ.\n- Chữ ký, họ tên của người lập, người duyệt và người liên quan.\n\nThông tư 99 cho phép doanh nghiệp tự thiết kế mẫu chứng từ, miễn đủ nội dung luật định. Điểm này linh hoạt hơn trước, nhưng công ty phải ban hành quy chế hạch toán kế toán nêu rõ mẫu nào dùng cho việc gì. Riêng hóa đơn bán hàng phải theo quy định của cơ quan thuế, không tự chế được.\n\n| Nghiệp vụ của Giấy Nắng | Chứng từ gốc | Người lập hoặc giữ |\n| :--- | :--- | :--- |\n| Mua máy in | Hóa đơn, hợp đồng, biên bản giao nhận | Người mua, kế toán |\n| Mua giấy | Hóa đơn, phiếu nhập kho | Thủ kho |\n| Trả lương | Bảng chấm công, bảng lương, ủy nhiệm chi | Kế toán, ngân hàng |\n| Bán dịch vụ | Hóa đơn, biên bản nghiệm thu | Kế toán |\n\n## 3. Năm câu hỏi trước khi ghi sổ\n\n> [!EXAMPLE] Ví dụ 1: Minh soát một hóa đơn mua giấy\n> Người bán gửi hóa đơn: 200 ram giấy, đơn giá 100.000 đồng, thành tiền 21.000.000 đồng. Phiếu nhập kho ghi 200 ram.\n> **Có thật không?** Có, hàng đã nhập kho. **Đúng người không?** Tên và mã số thuế của công ty đúng.\n> **Tính đúng không?** 200 × 100.000 = 20.000.000. Hóa đơn thừa 1.000.000 đồng.\n> **Đã duyệt chưa? Đã ghi lần nào chưa?** Chưa. Minh gửi lại người bán để xử lý hóa đơn sai, chưa ghi sổ và không tự sửa trên hóa đơn.\n\n> [!TIP] Góc nhìn Việt Nam: Lưu chứng từ bao lâu?\n> Luật Kế toán chia ba mức: ít nhất 5 năm cho tài liệu dùng trong quản lý, điều hành, không dùng trực tiếp để ghi sổ; ít nhất 10 năm cho chứng từ dùng trực tiếp ghi sổ, sổ kế toán và báo cáo năm; lưu vĩnh viễn với tài liệu có tính sử liệu. Bản điện tử cũng phải lưu, nên hãy đặt tên tệp theo ngày và số chứng từ ngay từ ngày đầu.\n\n> [!WARNING] Lỗi hay gặp: Gom cả tháng rồi mới ghi\n> Hóa đơn dồn đến ngày 30 thì không ai nhớ khoản 3 triệu ngày 6 là gì. Hãy ghi trong ngày hoặc trong tuần. Đi chợ về mà để ba tuần sau mới tính tiền thì khó mà đúng.\n\n> Nguồn: [Luật Kế toán, tóm tắt các quy định về chứng từ và lưu trữ](https://taf.vn/luat-ke-toan.html); [Thông tư 99/2025/TT-BTC, Điều 9 đến Điều 13](https://thuvienphapluat.vn/van-ban/Doanh-nghiep/Thong-tu-99-2025-TT-BTC-huong-dan-Che-do-ke-toan-doanh-nghiep-565484.aspx)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i04_ledger",
      "moduleId": "acc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Sổ nhật ký, sổ cái và sổ chi tiết",
      "summary": "Ghi theo thời gian, xếp lại theo tài khoản, chi tiết theo từng đối tượng và đối chiếu.",
      "externalUrl": "https://www.youtube.com/watch?v=Up58CIcwMJ4",
      "contentText": "> Câu hỏi của bài: **đã có sổ nhật ký ghi đủ mọi việc, vì sao vẫn cần sổ cái?**\n\nHọc xong bài này, bạn chuyển số liệu từ nhật ký sang sổ cái, lập sổ chi tiết và đối chiếu chúng với nhau *(CLO1, CLO2)*.\n\n## 1. Hai cách xếp cùng một dữ liệu\n\n**Sổ nhật ký chung** xếp nghiệp vụ theo **thời gian**, giống nhật ký tin nhắn. Muốn biết ngày 20 có việc gì, mở nhật ký. **Sổ cái** xếp theo **tài khoản**, giống lọc tin nhắn theo người gửi. Muốn biết còn nợ người bán bao nhiêu, mở sổ cái tài khoản 331.\n\nViệc chép từ nhật ký sang sổ cái gọi là **chuyển sổ**. Không có thông tin mới nào được tạo ra, chỉ xếp lại. Vì vậy phần mềm làm bước này tức thì.\n\n*(Đơn vị: triệu đồng)*\n\n| Ngày | Diễn giải | Đối ứng | Nợ | Có | Dư Có |\n| :---: | :--- | :---: | ---: | ---: | ---: |\n| 3 | Mua máy in, phần còn nợ | 211 | | 50 | 50 |\n| 5 | Mua giấy, mực | 152 | | 20 | 70 |\n| 20 | Trả bớt nợ | 112 | 30 | | 40 |\n\nBảng trên là sổ cái tài khoản 331 tháng 1 của Giấy Nắng. Số dư 40 chính là con số trên báo cáo tình hình tài chính ở Bài 3.4.\n\n## 2. Sổ chi tiết: nợ ai, bao nhiêu?\n\nSổ cái nói công ty nợ người bán 40, nhưng không nói nợ ai. **Sổ chi tiết** tách theo từng đối tượng: từng người bán, từng khách, từng mặt hàng.\n\n> [!EXAMPLE] Ví dụ 2: Đối chiếu sổ cái 331 với sổ chi tiết\n> **Người bán máy in:** nợ 50, đã trả 10, còn 40.\n> **Người bán giấy:** nợ 20, đã trả 20, còn 0.\n> **Cộng chi tiết:** 40 + 0 = 40, bằng sổ cái. Nếu hai số lệch nhau, chắc chắn có một nơi ghi sai và phải tìm ra trước khi lập báo cáo.\n\n## 3. Đối chiếu với bên ngoài: ngân hàng\n\nSổ của ta và sao kê ngân hàng hiếm khi bằng nhau đúng vào một ngày, vì có khoản một bên đã ghi mà bên kia chưa. **Bảng đối chiếu ngân hàng** giải thích từng khoản lệch.\n\n> [!EXAMPLE] Ví dụ 3: Một công ty khác, cuối tháng\n> Giả sử sổ công ty ghi còn 88 triệu đồng, sao kê ngân hàng ghi 96,8 triệu.\n> **Khoản 1:** lệnh chi 9 triệu gửi chiều 31, ngân hàng chưa xử lý. Trừ vào phía ngân hàng: 96,8 − 9 = 87,8.\n> **Khoản 2:** phí dịch vụ 0,2 triệu ngân hàng đã trừ, công ty chưa ghi. Trừ vào phía sổ: 88 − 0,2 = 87,8.\n> **Kết quả:** hai bên cùng 87,8. Chỉ khoản 2 cần một bút toán: ghi chi phí 0,2.\n\n> [!TIP] Góc nhìn Việt Nam: Các hình thức sổ bạn sẽ nghe tên\n> Sách giáo khoa Việt Nam thường giới thiệu các hình thức nhật ký chung, nhật ký - sổ cái, chứng từ ghi sổ, nhật ký - chứng từ và kế toán trên máy tính. Thông tư 99 cho doanh nghiệp tự thiết kế sổ và đưa vào quy chế hạch toán. Trong thực tế, phần lớn phần mềm cho in theo mẫu nhật ký chung, nên hãy nắm chắc mẫu này trước.\n\n> [!WARNING] Lỗi hay gặp: Đối chiếu bằng cách sửa số cho khớp\n> Lệch 0,2 triệu thì bực mình, nhưng hai lỗi lớn ngược chiều nhau cũng có thể tạo ra một khoản lệch rất nhỏ. Mỗi khoản lệch phải có tên và ngày.\n\n> Nguồn: [Thông tư 99/2025/TT-BTC, quy định về sổ kế toán](https://thuvienphapluat.vn/van-ban/Doanh-nghiep/Thong-tu-99-2025-TT-BTC-huong-dan-Che-do-ke-toan-doanh-nghiep-565484.aspx)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i04_control",
      "moduleId": "acc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Sửa sai, kiểm soát và đưa thông tin đi",
      "summary": "Ba cách sửa sổ, bốn nguyên tắc kiểm soát cho công ty nhỏ, phần mềm, AI và bộ máy kế toán.",
      "externalUrl": "https://www.youtube.com/watch?v=EOMh4R4XuVk",
      "contentText": "> Câu hỏi của bài: **công ty chỉ có bốn người, làm sao để không ai một mình lấy tiền mà không bị phát hiện?**\n\nHọc xong bài này, bạn sửa một bút toán sai theo đúng quy định và thiết kế việc phân công cho một bộ máy kế toán nhỏ *(CLO1, CLO4, CLO5)*.\n\n## 1. Sửa sổ mà không xóa dấu vết\n\nLuật không cho tẩy xóa sổ kế toán. Người đọc phải thấy được số cũ, số mới và lý do. Có ba cách:\n\n| Cách | Dùng khi | Ví dụ |\n| :--- | :--- | :--- |\n| **Cải chính** | Sổ giấy, sai chữ hoặc số, chưa ảnh hưởng số tổng cộng | Gạch một đường, viết số đúng lên trên, ký tên |\n| **Ghi số âm** | Sai tài khoản, hoặc ghi thừa số tiền | Ghi lại bút toán sai với số âm, rồi ghi bút toán đúng |\n| **Ghi bổ sung** | Đúng tài khoản nhưng ghi thiếu tiền | Ghi thêm phần thiếu |\n\n> [!EXAMPLE] Ví dụ 4: Ba lỗi, ba cách sửa\n> **Lỗi 1:** trả tiền điện 5 nhưng ghi Nợ 331, Có 112. Sai tài khoản. Sửa: Nợ 331, Có 112: (5); rồi Nợ 642, Có 112: 5.\n> **Lỗi 2:** thu của khách 45 nhưng ghi 54. Ghi thừa 9. Sửa: Nợ 112, Có 511: (9).\n> **Lỗi 3:** trả lương 28 nhưng ghi 22. Ghi thiếu 6. Sửa: Nợ 334, Có 112: 6.\n\n## 2. Bốn nguyên tắc kiểm soát cho công ty nhỏ\n\n1. **Tách việc.** Người duyệt chi, người giữ tiền và người ghi sổ là ba người khác nhau. Nếu chỉ có hai người, chủ công ty nên giữ quyền duyệt và tự xem sao kê ngân hàng mỗi tuần.\n2. **Có hạn mức.** Chi dưới 2 triệu đồng thì trưởng nhóm duyệt, trên mức đó chủ duyệt. Viết thành quy định.\n3. **Đếm thật.** Kiểm quỹ tiền mặt và kho bất ngờ, so với sổ, lập biên bản.\n4. **Để lại dấu vết.** Mỗi người một tài khoản phần mềm. Không dùng chung mật khẩu, vì khi có sự cố sẽ không biết ai làm.\n\n## 3. Phần mềm và AI làm được đến đâu?\n\nPhần mềm đọc hóa đơn điện tử, gợi ý bút toán, chuyển sổ và lập báo cáo. AI còn nhận ra hóa đơn trùng hoặc khoản chi bất thường. Nhưng có ba việc vẫn cần người: quyết định **bản chất** của một nghiệp vụ, **ước tính** (máy dùng mấy năm, khách có trả nợ không), và **chịu trách nhiệm** trước pháp luật.\n\nLuật sửa đổi năm 2026, có hiệu lực từ ngày 1/3/2027, nói rõ đơn vị vẫn chịu trách nhiệm về thông tin kế toán khi thuê ngoài hoặc dùng công nghệ. Vì vậy quy tắc làm việc với AI là: để AI đề xuất, người có chuyên môn kiểm tra, và không đưa dữ liệu lương hay khách hàng lên công cụ công cộng.\n\n## 4. Xây bộ máy kế toán vừa cỡ\n\n| Quy mô | Cách tổ chức hợp lý | Điểm cần canh |\n| :--- | :--- | :--- |\n| Dưới 10 người | Một người nội bộ gom chứng từ, thuê dịch vụ kế toán bên ngoài | Chọn nơi đủ điều kiện hành nghề; chủ vẫn phải đọc báo cáo |\n| 10 đến 50 người | Kế toán trưởng và một đến hai kế toán viên | Tách thủ quỹ khỏi người ghi sổ |\n| Nhiều chi nhánh | Tập trung, phân tán hoặc kết hợp, tùy chi nhánh có tự ghi sổ không | Thống nhất tài khoản và hạn gửi số liệu |\n\n> [!TIP] Góc nhìn Việt Nam: Một trang cho chủ công ty\n> Chủ công ty nhỏ hiếm khi mở báo cáo 20 trang. Nhiều kế toán giỏi gửi mỗi sáng thứ Hai một trang gồm năm số: tiền hiện có, khách nợ quá hạn, nợ phải trả trong 30 ngày tới, doanh thu tuần, và một điều cần quyết định. Cung cấp thông tin đúng cách là phần việc giúp nghề kế toán được trọng.\n\n> [!WARNING] Lỗi hay gặp: Tin người nên không cần kiểm soát\n> Kiểm soát không phải là nghi ngờ. Nó bảo vệ cả người trung thực: khi quỹ thiếu tiền mà không có biên bản đếm quỹ, mọi người đều bị nghi.\n\n> Nguồn: [LuatVietnam: Luật sửa đổi Luật Kế toán, 11/2026](https://luatvietnam.vn/tin-van-ban-moi/da-co-luat-sua-doi-luat-ke-toan-va-luat-kiem-toan-doc-lap-so-186-116698-article.html)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Kể đúng thứ tự năm chặng công việc cho một hóa đơn tiền mạng 1,1 triệu đồng.\n2. Sổ công ty ghi tiền gửi 142 triệu; sao kê 150 triệu. Có lệnh chi 11 triệu chưa xử lý và lãi tiền gửi 0,4 triệu công ty chưa ghi, cùng một khoản khách trả 3,4 triệu ngân hàng đã nhận mà công ty chưa ghi và một khoản phí ngân hàng 6,8 triệu công ty chưa ghi. Hai bên có khớp không?\n3. Công ty có chủ, một nhân viên bán hàng, một kế toán bán thời gian. Hãy phân công việc duyệt chi, giữ tiền, ghi sổ và đối chiếu ngân hàng.\n\n*Đáp án: 1. Nhận hóa đơn; kiểm tra tên, số tiền, đã trả chưa; ghi sổ; đối chiếu với sao kê; đưa vào báo cáo và lưu. 2. Phía ngân hàng 150 − 11 = 139; phía sổ 142 + 0,4 + 3,4 − 6,8 = 139. Khớp. 3. Một cách: chủ duyệt chi và xem sao kê; nhân viên bán hàng giữ quỹ nhỏ; kế toán ghi sổ và lập bảng đối chiếu, chủ ký.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Principles of Financial Accounting](https://openstax.org/books/principles-financial-accounting/pages/3-3-define-and-describe-the-initial-steps-in-the-accounting-cycle): từ chứng từ đến sổ nhật ký (tiếng Anh).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i04_fc",
      "moduleId": "acc_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Quy trình và kiểm soát (7 thẻ)",
      "summary": "Chứng từ, sổ sách, sửa sai và kiểm soát của chương 4.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "acc_fc04_1",
            "front": "Năm chặng công việc kế toán",
            "back": "Thu thập, kiểm tra và phân loại, ghi sổ, đối chiếu và điều chỉnh, cung cấp thông tin"
          },
          {
            "id": "acc_fc04_2",
            "front": "Sổ nhật ký chung xếp theo gì? Sổ cái xếp theo gì?",
            "back": "Nhật ký theo thời gian, sổ cái theo tài khoản"
          },
          {
            "id": "acc_fc04_3",
            "front": "Sổ chi tiết dùng để làm gì?",
            "back": "Cho biết từng khách, từng người bán, từng mặt hàng; tổng phải bằng sổ cái"
          },
          {
            "id": "acc_fc04_4",
            "front": "Khi nào sửa sổ bằng ghi số âm?",
            "back": "Khi ghi sai tài khoản hoặc ghi thừa số tiền"
          },
          {
            "id": "acc_fc04_5",
            "front": "Khi nào ghi bổ sung?",
            "back": "Khi đúng tài khoản nhưng số tiền ghi thiếu"
          },
          {
            "id": "acc_fc04_6",
            "front": "Ba việc cần tách cho ba người",
            "back": "Duyệt chi, giữ tiền, ghi sổ"
          },
          {
            "id": "acc_fc04_7",
            "front": "Chứng từ dùng trực tiếp để ghi sổ lưu ít nhất bao lâu?",
            "back": "10 năm"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i04_quiz",
      "moduleId": "acc_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Quy trình kế toán (7 câu • 10 phút)",
      "summary": "Chứng từ, sổ sách, sửa sai và kiểm soát nội bộ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "acc_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Sổ nào ghi nghiệp vụ theo thứ tự thời gian?",
            "options": [
              {
                "id": "a",
                "text": "Sổ cái"
              },
              {
                "id": "b",
                "text": "Sổ nhật ký chung"
              },
              {
                "id": "c",
                "text": "Bảng cân đối thử"
              },
              {
                "id": "d",
                "text": "Báo cáo tình hình tài chính"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sổ cái xếp lại cùng dữ liệu đó theo từng tài khoản.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "acc_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Theo Luật Kế toán, chứng từ dùng trực tiếp để ghi sổ phải lưu tối thiểu bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "10 năm"
              },
              {
                "id": "b",
                "text": "1 năm"
              },
              {
                "id": "c",
                "text": "3 năm"
              },
              {
                "id": "d",
                "text": "5 năm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mức 5 năm dành cho tài liệu quản lý không trực tiếp ghi sổ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "acc_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Sổ cái 131 là 75 triệu đồng, tổng sổ chi tiết các khách là 72 triệu. Việc đầu tiên nên làm là gì?",
            "options": [
              {
                "id": "a",
                "text": "Sửa sổ chi tiết thành 75"
              },
              {
                "id": "b",
                "text": "Lấy số trung bình 73,5"
              },
              {
                "id": "c",
                "text": "Tìm nghiệp vụ chỉ ghi ở một nơi hoặc ghi khác số tiền"
              },
              {
                "id": "d",
                "text": "Bỏ qua vì chênh lệch nhỏ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hai sổ ghi cùng một dữ liệu nên chênh lệch luôn có nguyên nhân cụ thể.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "acc_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao người giữ quỹ không nên đồng thời ghi sổ tiền?",
            "options": [
              {
                "id": "a",
                "text": "Vì thủ quỹ không biết tính"
              },
              {
                "id": "b",
                "text": "Vì phần mềm không cho phép"
              },
              {
                "id": "c",
                "text": "Vì làm vậy tốn giấy"
              },
              {
                "id": "d",
                "text": "Vì một người có thể vừa lấy tiền vừa sửa sổ để che giấu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tách việc khiến gian lận cần ít nhất hai người thông đồng và dễ bị phát hiện hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "acc_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Trả nhà cung cấp 27 triệu đồng nhưng ghi nhầm thành 72 triệu, đúng tài khoản. Sửa thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Ghi thêm Nợ 331, Có 112: 45"
              },
              {
                "id": "b",
                "text": "Ghi Nợ 331, Có 112 số âm 45"
              },
              {
                "id": "c",
                "text": "Ghi thêm Nợ 642, Có 112: 45"
              },
              {
                "id": "d",
                "text": "Xóa dòng sai và ghi lại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ghi thừa 72 − 27 = 45 nên dùng ghi số âm; sổ không được tẩy xóa.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "acc_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Số dư theo sổ 60 triệu đồng. Ngân hàng đã trừ phí 0,5 triệu và nhận 4 triệu khách chuyển, công ty chưa ghi hai khoản này. Số dư đúng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "56,5 triệu đồng"
              },
              {
                "id": "b",
                "text": "64,5 triệu đồng"
              },
              {
                "id": "c",
                "text": "63,5 triệu đồng"
              },
              {
                "id": "d",
                "text": "60 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "60 − 0,5 + 4 = 63,5; cả hai khoản đều phải ghi bổ sung vào sổ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "acc_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Công ty 6 người có chủ, một kế toán và bốn nhân viên bán hàng. Cách phân công nào kiểm soát tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chủ duyệt chi và tự xem sao kê; một nhân viên giữ quỹ; kế toán ghi sổ"
              },
              {
                "id": "b",
                "text": "Kế toán duyệt chi, giữ quỹ và ghi sổ cho nhanh"
              },
              {
                "id": "c",
                "text": "Bốn nhân viên dùng chung một mật khẩu phần mềm"
              },
              {
                "id": "d",
                "text": "Không cần phân công vì công ty nhỏ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Công ty nhỏ vẫn tách được ba việc nếu chủ tham gia duyệt và đối chiếu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i05_trading",
      "moduleId": "acc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Doanh nghiệp thương mại và thuế GTGT",
      "summary": "Mua để bán khác dịch vụ ở đâu, vòng tiền hàng, và vì sao thuế GTGT không phải doanh thu.",
      "externalUrl": "https://www.youtube.com/watch?v=H7qpUx4Th5k",
      "contentText": "> Câu hỏi của bài: **khách trả 77.000 đồng cho một cuốn sổ, công ty được giữ lại bao nhiêu?**\n\nHọc xong bài này, bạn mô tả vòng quay của doanh nghiệp thương mại và tách được thuế GTGT đầu vào, đầu ra khỏi giá mua, giá bán *(CLO1, CLO2)*.\n\n## 1. Giấy Nắng bắt đầu bán hàng\n\nTháng 2 năm 2027, ngoài thiết kế, công ty nhập sổ tay giấy tái chế về bán. Từ một công ty dịch vụ, Giấy Nắng có thêm mảng **thương mại**: mua hàng và bán lại, không tự sản xuất. Chương này chỉ tính riêng mảng sổ tay để bạn thấy rõ từng con số.\n\n| | Dịch vụ | Thương mại |\n| :--- | :--- | :--- |\n| Bán cái gì | Công sức, kỹ năng | Hàng mua từ người khác |\n| Tài sản nổi bật | Phải thu, thiết bị | Hàng hóa |\n| Chi phí lớn nhất | Lương | Giá vốn hàng bán |\n| Con số cần xem đầu tiên | Số giờ làm được tính tiền | Lãi gộp |\n\n**Lãi gộp** bằng doanh thu thuần trừ giá vốn hàng bán. Bán một cuốn sổ 70.000 đồng mà giá vốn 42.000 đồng thì lãi gộp là 28.000 đồng. Khoản này phải trả hết tiền thuê nhà, lương, quảng cáo rồi mới còn lại lợi nhuận.\n\n## 2. Vòng tiền hàng\n\nTiền biến thành hàng, hàng biến thành khoản phải thu, phải thu biến lại thành tiền. Vòng này càng dài, công ty càng cần nhiều vốn. Ở mảng sổ tay, công ty trả tiền cho xưởng, chờ bán, rồi có khách sỉ trả sau 30 ngày. Nếu bán chậm, tiền nằm chết trên kệ.\n\n## 3. Thuế GTGT: công ty chỉ là người thu hộ\n\nThuế giá trị gia tăng (GTGT, VAT) đánh vào người tiêu dùng cuối cùng, nhưng doanh nghiệp là nơi thu và nộp. Với **phương pháp khấu trừ**, công ty nộp phần chênh lệch:\n\n$$ \\text{Thuế phải nộp} = \\text{Thuế đầu ra} - \\text{Thuế đầu vào được khấu trừ} $$\n\n- **Thuế đầu ra** là thuế công ty thu của khách khi bán, ghi Có 3331 Thuế GTGT phải nộp.\n- **Thuế đầu vào** là thuế công ty trả cho người bán khi mua, ghi Nợ 133 Thuế GTGT được khấu trừ.\n\n> [!EXAMPLE] Ví dụ 1: Một cuốn sổ đi qua hai công ty\n> **Xưởng bán cho Giấy Nắng:** giá 40.000 đồng, thuế 10% là 4.000 đồng. Giấy Nắng trả 44.000 đồng.\n> **Giấy Nắng bán cho khách:** giá 70.000 đồng, thuế 7.000 đồng. Khách trả 77.000 đồng.\n> **Giấy Nắng nộp thuế:** 7.000 − 4.000 = 3.000 đồng, đúng bằng 10% phần giá trị tăng thêm 30.000 đồng.\n> **Trả lời câu hỏi đầu bài:** doanh thu là 70.000 đồng. 7.000 đồng kia chưa bao giờ là của công ty.\n\n> [!TIP] Góc nhìn Việt Nam: Thuế suất từ ngày 1/1/2027\n> Nhiều mặt hàng được giảm thuế GTGT từ 10% xuống 8% đến hết ngày 31/12/2026. Từ ngày 1/1/2027, mức phổ biến trở lại 10%. Vì vậy các ví dụ tháng 2/2027 trong khóa học dùng 10%. Một số hàng hóa chịu 5%, 0% hoặc không chịu thuế, nên khi làm thật hãy tra đúng mặt hàng.\n\n> [!WARNING] Lỗi hay gặp: Ghi doanh thu cả phần thuế\n> Khách chuyển 46,2 triệu đồng, nhiều bạn ghi doanh thu 46,2. Hãy tách: 46,2 / 1,1 = 42 là doanh thu, 4,2 là thuế nợ Nhà nước. Tính cả thuế thì lãi ảo, và đến kỳ nộp thuế lại không có tiền.\n\n> Nguồn: [VietnamPlus: thuế GTGT trở lại 10% từ 1/1/2027](https://www.vietnamplus.vn/thue-gtgt-voi-hang-hoa-dich-vu-duoc-giam-2-se-quay-lai-10-tu-ngay-112027-post1156879.vnp)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i05_buying",
      "moduleId": "acc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Kế toán mua hàng",
      "summary": "Giá gốc của hàng gồm những gì, bút toán mua chịu, chi phí vận chuyển, chiết khấu và trả lại hàng.",
      "externalUrl": "https://www.youtube.com/watch?v=7UMtEQBSgYY",
      "contentText": "> Câu hỏi của bài: **tiền xe chở hàng về kho là chi phí tháng này hay là giá của món hàng?**\n\nHọc xong bài này, bạn tính giá gốc hàng nhập kho và ghi các bút toán mua hàng, kể cả khi có chiết khấu hoặc trả lại *(CLO1)*.\n\n## 1. Giá gốc của hàng mua\n\nTheo nguyên tắc giá gốc, hàng nhập kho được ghi theo **mọi khoản chi cần thiết để có hàng ở trạng thái sẵn sàng bán**:\n\n**Giá gốc = giá mua chưa thuế GTGT + vận chuyển, bốc xếp, thuế nhập khẩu nếu có − chiết khấu thương mại, giảm giá được hưởng.**\n\nThuế GTGT đầu vào được khấu trừ thì **không** nằm trong giá gốc, vì công ty sẽ lấy lại khoản đó. Lương nhân viên bán hàng và tiền thuê cửa hàng cũng không nằm trong giá gốc, vì đó là chi phí để bán.\n\n> [!EXAMPLE] Ví dụ 2: Lô hàng đầu tiên, ngày 3/2\n> Mua 1.000 cuốn, giá 40.000 đồng một cuốn, thuế 10%, chưa trả tiền. Tiền xe 2 triệu, thuế 0,2 triệu, chuyển khoản ngay.\n> **Tiền hàng:** Nợ 156 Hàng hóa: 40; Nợ 133 Thuế GTGT được khấu trừ: 4; Có 331 Phải trả cho người bán: 44.\n> **Tiền xe:** Nợ 156 Hàng hóa: 2; Nợ 133 Thuế GTGT được khấu trừ: 0,2; Có 112 Tiền gửi không kỳ hạn: 2,2.\n> **Giá gốc một cuốn:** (40 + 2) triệu / 1.000 = 42.000 đồng.\n\nTrả lời câu hỏi đầu bài: tiền xe là **giá của món hàng**. Cuốn nào chưa bán thì phần tiền xe của nó vẫn nằm trong kho, chưa phải chi phí. Ngày 12/2, công ty mua thêm 1.000 cuốn, giá 46.000 đồng một cuốn, xưởng giao miễn phí: Nợ 156: 46; Nợ 133: 4,6; Có 331: 50,6.\n\n## 2. Ba loại \"bớt tiền\" dễ nhầm\n\n| Tên | Vì sao được bớt | Người mua ghi |\n| :--- | :--- | :--- |\n| **Chiết khấu thương mại** | Mua nhiều | Giảm giá gốc hàng (Có 156) |\n| **Giảm giá hàng mua** | Hàng kém chất lượng, giao sai | Giảm giá gốc hàng (Có 156) |\n| **Chiết khấu thanh toán** | Trả tiền sớm | Thu nhập tài chính (Có 515) |\n\n> [!EXAMPLE] Ví dụ 3: Có nên trả sớm để lấy chiết khấu 1%?\n> Giả sử một người bán cho điều kiện \"1/10, n/30\": trả trong 10 ngày thì bớt 1%, không thì phải trả đủ trong 30 ngày. Khoản nợ là 50 triệu đồng.\n> **Trả sớm:** được bớt 0,5 triệu. Ghi Nợ 331 Phải trả cho người bán: 50; Có 112 Tiền gửi không kỳ hạn: 49,5; Có 515 Doanh thu hoạt động tài chính: 0,5.\n> **So với giữ tiền thêm 20 ngày:** 0,5 / 49,5 = 1,01% cho 20 ngày, tương đương khoảng 18,4% một năm. Nếu công ty có tiền nhàn rỗi, trả sớm lợi hơn gửi ngân hàng.\n\n**Trả lại hàng** thì ghi ngược lúc mua. Giả sử trả 50 cuốn lỗi của lô thứ hai: Nợ 331: 2,53; Có 156: 2,3; Có 133: 0,23.\n\n> [!TIP] Góc nhìn Việt Nam: Hóa đơn đầu vào quyết định tiền thuế\n> Mua giấy 4 triệu ở chợ không có hóa đơn, công ty mất quyền khấu trừ thuế và có thể không được tính chi phí khi tính thuế thu nhập. Món hàng tưởng rẻ hơn 5% hóa ra đắt hơn. Trước khi mặc cả, hãy hỏi người bán có xuất hóa đơn điện tử không.\n\n> [!WARNING] Lỗi hay gặp: Ghi hàng mua thẳng vào chi phí\n> Mua hàng về là đổi tiền lấy hàng, chưa mất gì cả. Chỉ khi **bán** thì hàng mới thành chi phí, qua tài khoản 632.\n\n> Nguồn: [Kế toán hàng tồn kho theo Thông tư 99/2025](https://ketoanleanh.edu.vn/kinh-nghiem-ke-toan/nguyen-tac-ke-toan-hang-ton-kho-theo-thong-tu-99-2025-tt-btc.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i05_selling",
      "moduleId": "acc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Kế toán bán hàng và các khoản giảm trừ",
      "summary": "Hai bút toán cho mỗi lần bán, khi nào được ghi doanh thu, và cách ghi hàng bị trả lại.",
      "externalUrl": "https://www.youtube.com/watch?v=g7-zuidbm7w",
      "contentText": "> Câu hỏi của bài: **mỗi lần bán hàng, vì sao kế toán phải ghi hai bút toán chứ không phải một?**\n\nHọc xong bài này, bạn ghi doanh thu, thuế và giá vốn của một lần bán, rồi xử lý hàng bị trả lại *(CLO1, CLO2)*.\n\n## 1. Khi nào được ghi doanh thu?\n\nDoanh thu bán hàng được ghi khi công ty đã **chuyển giao hàng và quyền kiểm soát, rủi ro cho khách**, và chắc rằng sẽ thu được tiền. Ngày ký hợp đồng, ngày khách đặt cọc chưa phải là ngày ghi doanh thu.\n\n## 2. Hai bút toán cho mỗi lần bán\n\nBán hàng gồm hai việc xảy ra cùng lúc: công ty **được** quyền thu tiền, và công ty **mất** hàng. Mỗi việc cần một bút toán.\n\n> [!EXAMPLE] Ví dụ 4: Ngày 8/2, bán 600 cuốn thu tiền ngay\n> Giá bán 70.000 đồng một cuốn, thuế 10%. Hàng thuộc lô đầu, giá gốc 42.000 đồng một cuốn.\n> **Doanh thu:** Nợ 112 Tiền gửi không kỳ hạn: 46,2; Có 511 Doanh thu bán hàng và cung cấp dịch vụ: 42; Có 3331 Thuế GTGT phải nộp: 4,2.\n> **Giá vốn:** Nợ 632 Giá vốn hàng bán: 25,2; Có 156 Hàng hóa: 25,2.\n> **Lãi gộp của lần bán:** 42 − 25,2 = 16,8 triệu đồng.\n\nNgày 20/2, công ty bán chịu 900 cuốn cho một chuỗi nhà sách: Nợ 131: 69,3; Có 511: 63; Có 3331: 6,3. Giá vốn của lần này phụ thuộc cách tính giá xuất kho, Bài 5.4 sẽ tính là 39,8.\n\n## 3. Các khoản giảm trừ doanh thu\n\nCó ba khoản làm doanh thu giảm: **chiết khấu thương mại** cho khách mua nhiều, **giảm giá hàng bán** vì hàng lỗi, và **hàng bán bị trả lại**. Cả ba ghi vào 521 Các khoản giảm trừ doanh thu, cuối kỳ chuyển sang 511 để ra **doanh thu thuần**. Theo Thông tư 99, tài khoản 521 vẫn còn nhưng không bắt buộc chia sẵn tài khoản cấp 2; công ty tự mở chi tiết nếu cần.\n\n> [!EXAMPLE] Ví dụ 5: Ngày 25/2, nhà sách trả lại 100 cuốn in lệch màu\n> **Giảm doanh thu và thuế:** Nợ 521 Các khoản giảm trừ doanh thu: 7; Nợ 3331 Thuế GTGT phải nộp: 0,7; Có 131 Phải thu của khách hàng: 7,7.\n> **Nhận lại hàng:** các cuốn này thuộc lô thứ hai, giá gốc 46.000 đồng. Nợ 156 Hàng hóa: 4,6; Có 632 Giá vốn hàng bán: 4,6.\n> **Doanh thu thuần tháng 2:** 42 + 63 − 7 = 98 triệu đồng.\n> Các cuốn in lệch vẫn bán được với giá đầy đủ ở kênh khác, nên bài này giữ nguyên giá gốc. Nếu chỉ bán được dưới giá gốc, phải lập dự phòng như Bài 1.2.\n\nCòn **chiết khấu thanh toán** cho khách trả sớm thì sao? Đó là cái giá của việc nhận tiền sớm, nên người bán ghi vào 635 Chi phí tài chính, không trừ doanh thu.\n\n> [!TIP] Góc nhìn Việt Nam: Bán trên sàn thương mại điện tử\n> Khách trả 77.000 đồng nhưng sàn chỉ chuyển về, ví dụ, 65.000 đồng sau khi trừ phí. Doanh thu của công ty vẫn là 70.000 đồng chưa thuế; phần phí sàn là chi phí bán hàng. Ghi doanh thu theo số tiền nhận về sẽ làm sai cả doanh thu lẫn thuế.\n\n> [!WARNING] Lỗi hay gặp: Chỉ ghi doanh thu, quên giá vốn\n> Khi đó kho trên sổ vẫn đầy trong khi kệ đã trống, và lãi cao vô lý. Mỗi lần thấy 511, hãy tự hỏi: 632 đâu? Riêng dịch vụ thì không có hàng xuất kho.\n\n> Nguồn: [KPMG: các thay đổi chính của Thông tư 99](https://kpmg.com/vn/vi/insights/2025/11/key-changes-in-vietnamese-accounting-system-for-enterprises.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i05_cogs",
      "moduleId": "acc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.4: Giá vốn hàng bán, tính theo cách nào?",
      "summary": "Nhập trước xuất trước, bình quân và thực tế đích danh trên cùng một bộ số liệu.",
      "externalUrl": "https://www.youtube.com/watch?v=GFlSeg2tbmU",
      "contentText": "> Câu hỏi của bài: **cùng số hàng, cùng giá bán, tại sao hai công ty lại báo lãi khác nhau?**\n\nHọc xong bài này, bạn tính giá vốn và hàng tồn cuối kỳ theo nhập trước xuất trước và bình quân gia quyền *(CLO1, CLO2)*.\n\n## 1. Vấn đề: những cuốn sổ giống hệt nhau\n\nTrong kho có cuốn giá gốc 42.000 đồng và cuốn 46.000 đồng, nhìn không phân biệt được. Khách lấy đi 900 cuốn. Vậy đã xuất cuốn nào? Kế toán chọn một **quy ước** và giữ nó nhất quán.\n\n| Ngày | Việc | Số cuốn | Giá gốc một cuốn (đồng) | Giá trị (triệu đồng) |\n| :---: | :--- | ---: | ---: | ---: |\n| 3/2 | Nhập lô 1 | 1.000 | 42.000 | 42 |\n| 8/2 | Bán | 600 | ? | ? |\n| 12/2 | Nhập lô 2 | 1.000 | 46.000 | 46 |\n| 20/2 | Bán | 900 | ? | ? |\n\nTổng có để bán: 2.000 cuốn, 88 triệu đồng. Đã bán 1.500, còn 500 cuốn (chưa tính 100 cuốn bị trả lại ngày 25/2).\n\n## 2. Nhập trước, xuất trước (FIFO)\n\n> [!EXAMPLE] Ví dụ 6: Hàng cũ ra trước\n> **Ngày 8/2:** 600 cuốn đều từ lô 1: 600 × 42.000 = 25,2 triệu.\n> **Ngày 20/2:** 400 cuốn còn lại của lô 1 (16,8 triệu) và 500 cuốn của lô 2 (23 triệu), tổng 39,8 triệu.\n> **Giá vốn:** 25,2 + 39,8 = 65. **Tồn kho:** 500 × 46.000 = 23 triệu. Kiểm tra: 65 + 23 = 88.\n\n## 3. Bình quân gia quyền\n\n> [!EXAMPLE] Ví dụ 7: Trộn chung rồi lấy giá trung bình\n> **Bình quân cả kỳ:** 88 triệu / 2.000 = 44.000 đồng một cuốn. Giá vốn 1.500 × 44.000 = 66 triệu; tồn kho 22 triệu.\n> **Bình quân sau mỗi lần nhập:** sau ngày 12/2 trong kho có 400 cuốn giá 16,8 và 1.000 cuốn giá 46, tổng 62,8 triệu cho 1.400 cuốn, tức khoảng 44.857 đồng một cuốn. Lần bán thứ hai có giá vốn 40,37 triệu; cả tháng 65,57 triệu; tồn kho 22,43 triệu.\n\n| Cách tính | Giá vốn | Tồn kho | Lãi gộp (doanh thu 105) |\n| :--- | ---: | ---: | ---: |\n| Nhập trước, xuất trước | 65,00 | 23,00 | 40,00 |\n| Bình quân sau mỗi lần nhập | 65,57 | 22,43 | 39,43 |\n| Bình quân cả kỳ | 66,00 | 22,00 | 39,00 |\n\nKhi giá mua đang tăng, nhập trước xuất trước cho giá vốn thấp nhất và lãi cao nhất. Tiền thật vào túi công ty thì như nhau. Vì vậy muốn so hai công ty, hãy đọc bản thuyết minh xem họ dùng cách nào.\n\nNgoài hai cách trên, chế độ kế toán còn cho dùng **thực tế đích danh** (hàng giá trị lớn, phân biệt được từng món như xe hơi, trang sức), **giá bán lẻ** (siêu thị) và giá định mức. Nhập sau xuất trước (LIFO) có trong sách Mỹ nhưng không được dùng ở Việt Nam và theo IFRS.\n\n> [!TIP] Góc nhìn Việt Nam: Chọn một lần cho cả năm\n> Doanh nghiệp chọn cách tính giá xuất kho, ghi vào quy chế hạch toán và dùng nhất quán. Đổi giữa năm để lãi đẹp hơn là vi phạm nguyên tắc nhất quán. Từ phần sau của khóa học, Giấy Nắng dùng nhập trước xuất trước.\n\n> [!WARNING] Lỗi hay gặp: Nhầm quy ước tính giá với cách lấy hàng\n> FIFO là quy ước về **giá trị**. Thủ kho có thể lấy cuốn nằm trên cùng, thuộc lô mới, mà sổ vẫn tính giá của lô cũ. Riêng hàng có hạn dùng thì nên xuất thật theo thứ tự nhập.\n\n> Nguồn: [Kế toán hàng tồn kho theo Thông tư 99/2025](https://ketoanleanh.edu.vn/kinh-nghiem-ke-toan/nguyen-tac-ke-toan-hang-ton-kho-theo-thong-tu-99-2025-tt-btc.html)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i05_opex",
      "moduleId": "acc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.5: Chi phí hoạt động và tiền lương",
      "summary": "Tách chi phí bán hàng với quản lý, và đi hết một bảng lương có các khoản bảo hiểm.",
      "externalUrl": "https://www.youtube.com/watch?v=uZHmJGEcTks",
      "contentText": "> Câu hỏi của bài: **lương ghi trong hợp đồng là 20 triệu đồng, vậy nhân viên này tốn của công ty bao nhiêu?**\n\nHọc xong bài này, bạn xếp đúng một khoản chi vào 641, 642 hoặc 635 và tính được chi phí lương đầy đủ *(CLO1, CLO5)*.\n\n## 1. Chi phí này phục vụ việc gì?\n\n| Tài khoản | Phục vụ | Ví dụ |\n| :--- | :--- | :--- |\n| 641 Chi phí bán hàng | Bán hàng và đưa hàng đến khách | Lương bán hàng, quảng cáo, phí sàn, giao hàng, bao bì |\n| 642 Chi phí quản lý doanh nghiệp | Vận hành chung | Lương văn phòng, thuê văn phòng, khấu hao, phí ngân hàng, phần mềm |\n| 635 Chi phí tài chính | Huy động vốn | Lãi vay, chiết khấu thanh toán cho khách |\n| 811 Chi phí khác | Việc bất thường | Tiền phạt hợp đồng |\n\nVì sao phải tách? Vì mỗi nhóm có người chịu trách nhiệm khác nhau. Chi phí bán hàng tăng cùng doanh thu có thể là tốt. Chi phí quản lý tăng trong khi doanh thu đứng yên là dấu hiệu cần hỏi. Từ tháng 2, mảng sổ tay của Giấy Nắng tách hai nhóm này.\n\n> [!EXAMPLE] Ví dụ 8: Chi phí tháng 2 của mảng sổ tay\n> **Giao hàng 3 và quảng cáo 5**, thuế GTGT 0,8, chuyển khoản: Nợ 641 Chi phí bán hàng: 8; Nợ 133 Thuế GTGT được khấu trừ: 0,8; Có 112 Tiền gửi không kỳ hạn: 8,8.\n> **Lương bán hàng**, gồm cả bảo hiểm phần công ty chịu, 10: Nợ 641 Chi phí bán hàng: 10; Có 334 Phải trả người lao động và 338 Phải trả, phải nộp khác: 10.\n> **Chi phí quản lý** phân bổ cho mảng này: 9, ghi vào 642.\n> **Tổng:** 641 là 18, 642 là 9.\n\n## 2. Đi hết một bảng lương\n\nTheo mức áp dụng năm 2026 và 2027, hằng tháng công ty và người lao động cùng đóng ba loại bảo hiểm bắt buộc, tính trên tiền lương làm căn cứ đóng và có mức trần:\n\n| Khoản | Công ty đóng | Người lao động đóng |\n| :--- | ---: | ---: |\n| Bảo hiểm xã hội | 17,5% | 8% |\n| Bảo hiểm y tế | 3% | 1,5% |\n| Bảo hiểm thất nghiệp | 1% | 1% |\n| **Cộng** | **21,5%** | **10,5%** |\n\n> [!EXAMPLE] Ví dụ 9: Nhân viên bán hàng lương 20 triệu đồng\n> **Lương phải trả:** Nợ 641 Chi phí bán hàng: 20; Có 334 Phải trả người lao động: 20.\n> **Phần công ty đóng:** 20 × 21,5% = 4,3. Nợ 641 Chi phí bán hàng: 4,3; Có 338 Phải trả, phải nộp khác: 4,3.\n> **Trừ vào lương nhân viên:** 20 × 10,5% = 2,1. Nợ 334 Phải trả người lao động: 2,1; Có 338 Phải trả, phải nộp khác: 2,1.\n> **Kết quả:** nhân viên nhận 17,9 triệu (chưa trừ thuế thu nhập cá nhân nếu có), còn công ty tốn 24,3 triệu.\n\nChênh lệch giữa 24,3 và 17,9 là 6,4 triệu đồng, đi vào quỹ bảo hiểm. Khi tuyển người, hãy dự toán theo 24,3. Ngoài ra còn kinh phí công đoàn, và quy định về bảo hiểm có thể thay đổi, nên luôn kiểm tra mức mới nhất.\n\n> [!TIP] Góc nhìn Việt Nam: Đọc phiếu lương của chính bạn\n> Khi nhận việc đầu tiên, hãy hỏi mức lương làm căn cứ đóng bảo hiểm là bao nhiêu. Nếu lương thỏa thuận 12 triệu mà công ty chỉ đóng trên 6 triệu, tiền thai sản, thất nghiệp và lương hưu của bạn đều tính trên 6 triệu.\n\n> [!WARNING] Lỗi hay gặp: Ghi 2,1 triệu thành chi phí công ty\n> Phần 10,5% là tiền **của nhân viên**, công ty chỉ giữ lại để nộp hộ. Nó làm giảm số phải trả nhân viên (334), không làm tăng chi phí.\n\n> Nguồn: [LuatVietnam: tỷ lệ đóng bảo hiểm bắt buộc](https://luatvietnam.vn/bao-hiem/ty-le-dong-bhxh-cua-doanh-nghiep-va-nguoi-lao-dong-563-100379-article.html); [CareerLink: mức đóng từ 1/1/2027](https://www.careerlink.vn/cam-nang-viec-lam/luat-lao-dong/muc-dong-bhxh-2027)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i05_result",
      "moduleId": "acc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.6: Kết quả kinh doanh của doanh nghiệp thương mại",
      "summary": "Khấu trừ thuế GTGT cuối tháng, kết chuyển nhiều tài khoản và báo cáo nhiều bậc.",
      "externalUrl": "https://www.youtube.com/watch?v=YtgcI_3ZFMM",
      "contentText": "> Câu hỏi của bài: **bán 1.400 cuốn sổ, thu về cả trăm triệu, sao cuối cùng chỉ còn lãi 10 triệu đồng?**\n\nHọc xong bài này, bạn hoàn thành các bút toán cuối tháng của doanh nghiệp thương mại và lập báo cáo kết quả kinh doanh nhiều bậc *(CLO1, CLO2)*.\n\n## 1. Khấu trừ thuế GTGT\n\nCuối tháng, so thuế đầu ra với thuế đầu vào của mảng sổ tay:\n\n- **Đầu ra:** 4,2 (bán ngày 8) + 6,3 (bán ngày 20) − 0,7 (hàng trả lại) = 9,8.\n- **Đầu vào:** 4 + 0,2 (lô 1 và tiền xe) + 4,6 (lô 2) + 0,8 (giao hàng, quảng cáo) = 9,6.\n\nBút toán khấu trừ lấy số **nhỏ hơn**: Nợ 3331 Thuế GTGT phải nộp: 9,6; Có 133 Thuế GTGT được khấu trừ: 9,6. Tài khoản 3331 còn dư Có 0,2: công ty phải nộp 200.000 đồng. Nếu đầu vào lớn hơn, phần dư ở 133 được chuyển sang kỳ sau.\n\n## 2. Kết chuyển\n\nTrong tháng còn có lãi tiền gửi 0,4 (ghi vào 515) và lãi vay 1 (ghi vào 635). Các bút toán kết chuyển:\n\n*(Đơn vị: triệu đồng)*\n\n| Nội dung | Ghi Nợ | Ghi Có | Số tiền |\n| :--- | :--- | :--- | ---: |\n| Giảm trừ doanh thu | 511 Doanh thu bán hàng và cung cấp dịch vụ | 521 Các khoản giảm trừ doanh thu | 7 |\n| Doanh thu thuần | 511 Doanh thu bán hàng và cung cấp dịch vụ | 911 Xác định kết quả kinh doanh | 98 |\n| Doanh thu tài chính | 515 Doanh thu hoạt động tài chính | 911 Xác định kết quả kinh doanh | 0,4 |\n| Giá vốn (65 − 4,6) | 911 Xác định kết quả kinh doanh | 632 Giá vốn hàng bán | 60,4 |\n| Chi phí tài chính | 911 Xác định kết quả kinh doanh | 635 Chi phí tài chính | 1 |\n| Chi phí bán hàng | 911 Xác định kết quả kinh doanh | 641 Chi phí bán hàng | 18 |\n| Chi phí quản lý | 911 Xác định kết quả kinh doanh | 642 Chi phí quản lý doanh nghiệp | 9 |\n| Lợi nhuận | 911 Xác định kết quả kinh doanh | 421 Lợi nhuận sau thuế chưa phân phối | 10 |\n\n## 3. Báo cáo nhiều bậc\n\nBản rút gọn dưới đây tách từng bậc lợi nhuận. Mẫu B 02-DN đầy đủ có thêm vài dòng.\n\n*(Đơn vị: triệu đồng)*\n\n| Chỉ tiêu, tháng 2/2027, mảng sổ tay | Số tiền | % doanh thu thuần |\n| :--- | ---: | ---: |\n| Doanh thu bán hàng | 105 | |\n| Các khoản giảm trừ | (7) | |\n| **Doanh thu thuần** | **98** | 100 |\n| Giá vốn hàng bán | (60,4) | 61,6 |\n| **Lợi nhuận gộp** | **37,6** | 38,4 |\n| Doanh thu tài chính | 0,4 | 0,4 |\n| Chi phí tài chính | (1) | 1,0 |\n| Chi phí bán hàng | (18) | 18,4 |\n| Chi phí quản lý doanh nghiệp | (9) | 9,2 |\n| **Lợi nhuận trước thuế** | **10** | 10,2 |\n\n> [!EXAMPLE] Ví dụ 10: Đọc báo cáo để ra quyết định\n> **Từ 100 đồng doanh thu,** 61,6 đồng trả cho xưởng, 18,4 đồng để bán, 9,2 đồng để vận hành, còn lại khoảng 10 đồng.\n> **Nếu xưởng giảm giá 5%,** giá vốn bớt khoảng 3 triệu, lợi nhuận tăng từ 10 lên khoảng 13 triệu, tức tăng 30%.\n> **Kết luận cho chị Lan:** thương lượng giá mua đáng công hơn cắt bớt vài khoản nhỏ ở văn phòng.\n\nBài học giả định Giấy Nắng được miễn thuế thu nhập doanh nghiệp. Nếu phải nộp theo mức 15% dành cho doanh nghiệp có doanh thu năm không quá 3 tỷ đồng, thuế là 1,5 và lợi nhuận sau thuế còn 8,5.\n\n> [!TIP] Góc nhìn Việt Nam: Biên lãi gộp nói lên ngành nghề\n> Từ báo cáo năm 2025 của Thế Giới Di Động, có thể tính biên lãi gộp khoảng 19,9%: họ sống nhờ bán rất nhiều. Mảng sổ tay của Giấy Nắng có biên 38,4% nhưng doanh thu rất nhỏ. Biên cao chưa chắc tốt hơn; hãy so công ty với chính ngành của nó.\n\n> [!WARNING] Lỗi hay gặp: Quên hàng trả lại khi tính giá vốn\n> Doanh thu đã trừ 7 mà giá vốn vẫn để 65 thì lãi gộp chỉ còn 33, thấp hơn thật 4,6. Hàng về kho thì giá vốn cũng phải giảm theo.\n\n> Nguồn: [LuatVietnam: thuế suất thuế thu nhập doanh nghiệp theo Luật 67/2025](https://luatvietnam.vn/thue-phi-le-phi/thue-suat-thue-tndn-moi-nhat-theo-luat-so-67-2025-qh15-565-104201-article.html); [Dữ liệu tài chính MWG](https://dulieuphapluat.vn/cong-cu/cong-ty-niem-yet/mwg-cong-ty-co-phan-dau-tu-the-gioi-di-dong.html)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Mua 200 hộp quà, giá 150.000 đồng một hộp chưa thuế, thuế 10%, tiền xe 1 triệu đồng chưa thuế. Giá gốc một hộp là bao nhiêu?\n2. Tồn đầu kỳ 100 cái giá 20.000 đồng; mua 300 cái giá 24.000 đồng; bán 250 cái. Tính giá vốn theo nhập trước xuất trước và theo bình quân cả kỳ.\n3. Đầu ra 15 triệu, đầu vào được khấu trừ 18 triệu. Viết bút toán khấu trừ và cho biết số còn lại nằm ở đâu.\n\n*Đáp án: 1. (30 + 1) triệu / 200 = 155.000 đồng. 2. FIFO: 100 × 20.000 + 150 × 24.000 = 5.600.000 đồng; bình quân 23.000 đồng một cái nên giá vốn 5.750.000 đồng. 3. Nợ 3331, Có 133: 15; tài khoản 133 còn dư Nợ 3, chuyển sang kỳ sau.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Principles of Financial Accounting](https://openstax.org/books/principles-financial-accounting/pages/1-2-identify-users-of-accounting-information-and-how-they-apply-information), sách mở có các chương về doanh nghiệp thương mại và hàng tồn kho (tiếng Anh).",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i05_fc",
      "moduleId": "acc_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Doanh nghiệp thương mại (10 thẻ)",
      "summary": "Mua, bán, giá vốn, lương và kết quả của chương 5.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "acc_fc05_1",
            "front": "Giá gốc hàng mua gồm gì?",
            "back": "Giá mua chưa thuế GTGT được khấu trừ + chi phí đưa hàng về − chiết khấu thương mại, giảm giá"
          },
          {
            "id": "acc_fc05_2",
            "front": "Hai bút toán khi bán hàng",
            "back": "Nợ 112 hoặc 131, Có 511, Có 3331; và Nợ 632, Có 156"
          },
          {
            "id": "acc_fc05_3",
            "front": "Thuế GTGT phải nộp",
            "back": "Thuế đầu ra trừ thuế đầu vào được khấu trừ"
          },
          {
            "id": "acc_fc05_4",
            "front": "Doanh thu thuần",
            "back": "Doanh thu trừ các khoản giảm trừ (521)"
          },
          {
            "id": "acc_fc05_5",
            "front": "Lợi nhuận gộp",
            "back": "Doanh thu thuần trừ giá vốn hàng bán"
          },
          {
            "id": "acc_fc05_6",
            "front": "Khi giá mua tăng, cách nào cho lãi cao hơn: FIFO hay bình quân?",
            "back": "FIFO, vì giá vốn lấy từ lô cũ rẻ hơn"
          },
          {
            "id": "acc_fc05_7",
            "front": "Người mua hưởng chiết khấu thanh toán ghi vào đâu?",
            "back": "Có 515"
          },
          {
            "id": "acc_fc05_8",
            "front": "Người bán cho chiết khấu thanh toán ghi vào đâu?",
            "back": "Nợ 635"
          },
          {
            "id": "acc_fc05_9",
            "front": "Bảo hiểm bắt buộc: công ty đóng và người lao động đóng",
            "back": "21,5%; 10,5%"
          },
          {
            "id": "acc_fc05_10",
            "front": "Phí sàn thương mại điện tử là chi phí gì?",
            "back": "Chi phí bán hàng, 641"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i05_quiz",
      "moduleId": "acc_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Kế toán doanh nghiệp thương mại (8 câu • 15 phút)",
      "summary": "Thuế GTGT, mua, bán, giá vốn, lương và kết quả.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "acc_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Khoản nào KHÔNG nằm trong giá gốc của hàng mua về để bán (doanh nghiệp khấu trừ thuế)?",
            "options": [
              {
                "id": "a",
                "text": "Tiền xe chở hàng về kho"
              },
              {
                "id": "b",
                "text": "Giá mua chưa thuế"
              },
              {
                "id": "c",
                "text": "Thuế nhập khẩu"
              },
              {
                "id": "d",
                "text": "Thuế GTGT đầu vào được khấu trừ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khoản thuế này được trừ vào thuế đầu ra nên không phải là giá của hàng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "acc_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Lương nhân viên bán hàng ghi vào tài khoản nào?",
            "options": [
              {
                "id": "a",
                "text": "642 Chi phí quản lý doanh nghiệp"
              },
              {
                "id": "b",
                "text": "641 Chi phí bán hàng"
              },
              {
                "id": "c",
                "text": "632 Giá vốn hàng bán"
              },
              {
                "id": "d",
                "text": "635 Chi phí tài chính"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chi phí phục vụ việc bán hàng thuộc 641.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "acc_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Khách hàng trả tiền sớm nên được bớt 1%. Người bán xử lý thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Ghi giảm doanh thu qua 521"
              },
              {
                "id": "b",
                "text": "Ghi giảm giá vốn"
              },
              {
                "id": "c",
                "text": "Ghi vào chi phí tài chính, không giảm doanh thu"
              },
              {
                "id": "d",
                "text": "Không ghi gì"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đây là cái giá của việc nhận tiền sớm, khác với chiết khấu vì mua nhiều.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "acc_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Giá mua tăng dần trong năm. So với bình quân cả kỳ, nhập trước xuất trước cho kết quả gì?",
            "options": [
              {
                "id": "a",
                "text": "Giá vốn thấp hơn, tồn kho cao hơn, lãi cao hơn"
              },
              {
                "id": "b",
                "text": "Giá vốn cao hơn, lãi thấp hơn"
              },
              {
                "id": "c",
                "text": "Giá vốn thấp hơn, tồn kho thấp hơn"
              },
              {
                "id": "d",
                "text": "Thu về nhiều tiền mặt hơn từ khách"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các lô cũ rẻ hơn vào giá vốn trước, lô mới đắt hơn ở lại trong kho.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "acc_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Khách trả 88 triệu đồng gồm thuế GTGT 10%. Doanh thu là bao nhiêu triệu đồng?",
            "options": [
              {
                "id": "a",
                "text": "88"
              },
              {
                "id": "b",
                "text": "79,2"
              },
              {
                "id": "c",
                "text": "96,8"
              },
              {
                "id": "d",
                "text": "80"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "88 / 1,1 = 80; thuế là 8.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "acc_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Tồn đầu 50 chiếc giá 100.000 đồng; mua 150 chiếc giá 120.000 đồng; bán 120 chiếc. Giá vốn theo nhập trước xuất trước là bao nhiêu triệu đồng?",
            "options": [
              {
                "id": "a",
                "text": "13,8"
              },
              {
                "id": "b",
                "text": "13,4"
              },
              {
                "id": "c",
                "text": "14,4"
              },
              {
                "id": "d",
                "text": "12"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "50 × 100.000 + 70 × 120.000 = 13.400.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "acc_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu 200, hàng bị trả lại 10, giá vốn sau khi trừ hàng trả lại 120, chi phí bán hàng 30, chi phí quản lý 15 (triệu đồng). Lợi nhuận gộp và lợi nhuận trước thuế là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "70 và 25"
              },
              {
                "id": "b",
                "text": "80 và 35"
              },
              {
                "id": "c",
                "text": "70 và 40"
              },
              {
                "id": "d",
                "text": "60 và 15"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Doanh thu thuần 190 − 120 = 70; 70 − 30 − 15 = 25.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "acc_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Lương tháng làm căn cứ đóng bảo hiểm là 16 triệu đồng. Với mức công ty đóng 21,5%, tổng chi phí của công ty cho nhân viên này là bao nhiêu triệu đồng (chưa kể kinh phí công đoàn)?",
            "options": [
              {
                "id": "a",
                "text": "16"
              },
              {
                "id": "b",
                "text": "14,32"
              },
              {
                "id": "c",
                "text": "19,44"
              },
              {
                "id": "d",
                "text": "17,68"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "16 + 16 × 21,5% = 19,44.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i05_month",
      "moduleId": "acc_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Một tháng của một công ty thương mại",
      "summary": "Tuần 7 đến 9: tự thiết kế 10 đến 15 nghiệp vụ và hoàn thành cả chu trình kế toán.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để gợi ý tình huống kinh doanh, kiểm tra chính tả và hỏi lại khái niệm. Định khoản, phép tính và báo cáo phải do nhóm tự làm, vì đó chính là điều bài này muốn bạn tập. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 3 đến 5 người, tuần 7 đến tuần 9. Đề tài **Một tháng của một công ty thương mại** *(CLO1, CLO2, CLO4)*. Nhóm lập một công ty thương mại giả định rồi đi hết chu trình kế toán của tháng đầu tiên.\n\n1. **Thiết kế 10 đến 15 nghiệp vụ.** Phải có: góp vốn, mua hàng chịu có thuế GTGT, bán hàng, hàng bị trả lại hoặc giảm giá, trả lương, trả trước một khoản chi phí. Mỗi nghiệp vụ ghi ngày, số tiền và chứng từ đi kèm.\n2. **Định khoản** vào nhật ký chung, chuyển sang sổ cái và lập bảng cân đối thử.\n3. **Tính giá vốn** theo nhập trước xuất trước và theo bình quân, rồi chọn một cách và nói lý do.\n4. **Điều chỉnh, khấu trừ thuế và kết chuyển** cuối tháng.\n5. **Lập** báo cáo kết quả hoạt động kinh doanh và báo cáo tình hình tài chính, viết nửa trang lời khuyên cho chủ công ty.\n6. **Phân vai bộ máy kế toán:** ai lập chứng từ, ai duyệt, ai giữ tiền, ai ghi sổ. Đổi vai một lần giữa tháng.\n\n**Sản phẩm:** một bảng tính có đủ sổ và báo cáo, kèm bản thuyết minh 3 đến 4 trang và buổi trình bày 7 phút.\n\n> [!TIP] Dựng sẵn ba ô kiểm tra\n> Trong bảng tính, hãy đặt ba ô: tổng Nợ trừ tổng Có; tài sản trừ nợ và vốn; tổng sổ chi tiết trừ sổ cái. Cả ba phải bằng 0. Có ô nào khác 0 thì dừng lại tìm lỗi trước khi làm tiếp.\n\n> [!WARNING] Đừng dùng số liệu thật khi chưa được phép\n> Nếu lấy cảm hứng từ cửa hàng của gia đình hay nơi làm thêm, hãy đổi tên, đổi số tiền và không chụp hóa đơn có tên khách. Sổ sách của người khác là thông tin mật.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Bảng phân công rõ, mọi người đều làm và đổi vai, đúng hạn, trung thực về phần có AI hỗ trợ."
          },
          {
            "criterion": "Kỹ năng thảo luận (CLO1, CLO4)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Nghiệp vụ hợp lý và đủ loại; giải thích được từng định khoản, cách tính giá vốn và cách chia việc."
          },
          {
            "criterion": "Chất lượng đóng góp (CLO1, CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Sổ cân, giá vốn và thuế tính đúng, hai báo cáo khớp nhau, lời khuyên cho chủ công ty dựa trên con số."
          }
        ]
      },
      "estimatedMinutes": 900,
      "sortOrder": 8
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i06_read",
      "moduleId": "acc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Đọc một bộ báo cáo tài chính",
      "summary": "Thứ tự đọc, năm nơi cần dừng lại, và thực hành với số liệu của một công ty niêm yết.",
      "externalUrl": "https://www.youtube.com/watch?v=lZXbewmpdNs",
      "contentText": "> Câu hỏi của bài: **trước một báo cáo dài 60 trang, bạn đọc trang nào đầu tiên?**\n\nHọc xong bài này, bạn đọc một bộ báo cáo tài chính theo thứ tự hợp lý và rút ra ba nhận xét có số liệu *(CLO2, CLO3)*.\n\n## 1. Báo cáo tài chính để làm gì?\n\nMục đích của báo cáo tài chính là cung cấp thông tin về **tình hình tài chính, kết quả kinh doanh và các luồng tiền**, để người dùng ra quyết định kinh tế. Người lập phải tuân thủ chuẩn mực, trình bày trung thực, tách tài sản với nợ phải trả, và nêu số kỳ trước để so sánh.\n\n## 2. Thứ tự đọc cho người bận\n\n1. **Ý kiến kiểm toán.** Kiểm toán viên có chấp nhận toàn phần không? Có đoạn \"vấn đề cần nhấn mạnh\" không?\n2. **Kết quả kinh doanh.** Doanh thu và lợi nhuận đi cùng chiều không?\n3. **Lưu chuyển tiền tệ.** Tiền kinh doanh có theo kịp lợi nhuận không?\n4. **Tình hình tài chính.** Tài sản tăng nhờ vốn chủ hay nhờ vay nợ?\n5. **Thuyết minh.** Tìm cách ghi doanh thu, cách tính hàng tồn kho, giao dịch với bên liên quan, nợ tiềm tàng.\n\nĐọc theo thứ tự này, bạn mất khoảng 20 phút và đã biết nên hỏi thêm điều gì.\n\n## 3. Thực hành: Thế Giới Di Động (MWG) năm 2025\n\nĐơn vị: nghìn tỷ đồng, đã làm tròn.\n\n| Chỉ tiêu | 2024 | 2025 | Thay đổi |\n| :--- | ---: | ---: | ---: |\n| Doanh thu | 134,3 | 155,9 | +16,1% |\n| Lợi nhuận sau thuế | 3,73 | 7,07 | +89,5% |\n| Tổng tài sản | 70,4 | 83,9 | +19,2% |\n| Nợ phải trả | 42,3 | 50,8 | +20,0% |\n| Vốn chủ sở hữu | 28,1 | 33,2 | +18,0% |\n\n> [!EXAMPLE] Ví dụ 1: Ba nhận xét có số liệu\n> **Nhận xét 1:** lợi nhuận tăng nhanh hơn doanh thu nhiều lần (89,5% so với 16,1%). Phần tăng này đến từ kiểm soát giá vốn hay chi phí? Phải mở thuyết minh.\n> **Nhận xét 2:** nợ phải trả chiếm 50,8 / 83,9 = 60,5% tài sản, gần như không đổi so với năm trước (60,1%).\n> **Nhận xét 3:** vốn chủ tăng 5,1 nghìn tỷ trong khi lãi 7,07 nghìn tỷ. Khoảng 2 nghìn tỷ còn lại có thể đã đi vào cổ tức hoặc mua lại cổ phiếu; đây là câu hỏi, chưa phải kết luận.\n\nĐọc báo cáo giỏi không phải là biết hết câu trả lời, mà là đặt được câu hỏi đúng.\n\n> [!TIP] Góc nhìn Việt Nam: Lấy báo cáo ở đâu?\n> Công ty niêm yết phải công bố báo cáo quý, bán niên và năm trên trang của mình và của sở giao dịch chứng khoán. Hãy lấy bản gốc có chữ ký và ý kiến kiểm toán, rồi mới dùng các trang tổng hợp để vẽ biểu đồ. Báo cáo năm 2025 còn theo mẫu Thông tư 200, nên bạn sẽ thấy tên \"Bảng cân đối kế toán\".\n\n> [!WARNING] Lỗi hay gặp: So sánh hai công ty mà quên đơn vị và phạm vi\n> Một báo cáo ghi \"triệu đồng\", báo cáo kia ghi \"đồng\"; một là công ty mẹ, một là hợp nhất cả tập đoàn. Đọc sai dòng đơn vị sẽ sai một triệu lần. Hãy khoanh hai thông tin này trước khi đọc số.\n\n> Nguồn: [Báo cáo thường niên 2025 của MWG](https://static2.vietstock.vn/data/HOSE/2025/BCTN/VN/MWG_Baocaothuongnien_2025.pdf)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i06_cashflow",
      "moduleId": "acc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Báo cáo lưu chuyển tiền tệ",
      "summary": "Ba dòng tiền, hai cách lập và cách đi từ lãi 29 đến dòng tiền âm 24.",
      "externalUrl": "https://www.youtube.com/watch?v=Yrxl7DqDUew",
      "contentText": "> Câu hỏi của bài: **vì sao người ta nói \"lợi nhuận là ý kiến, tiền mặt là sự thật\"?**\n\nHọc xong bài này, bạn xếp một khoản thu chi vào đúng dòng tiền và giải thích chênh lệch giữa lợi nhuận với tiền từ kinh doanh *(CLO1, CLO2)*.\n\n## 1. Ba dòng tiền\n\n| Dòng tiền | Gồm gì | Thường mong đợi |\n| :--- | :--- | :--- |\n| **Kinh doanh** | Thu của khách, trả người bán, lương, thuế | Dương và tăng dần |\n| **Đầu tư** | Mua, bán máy móc, góp vốn nơi khác | Âm khi công ty đang lớn lên |\n| **Tài chính** | Vay, trả nợ gốc, góp vốn, chia cổ tức | Tùy giai đoạn |\n\nDấu của ba dòng tiền kể câu chuyện của công ty. Công ty mới mở thường là (−, −, +): kinh doanh chưa có tiền, đang mua máy, sống nhờ vốn góp. Đó chính là Giấy Nắng tháng 1. Công ty trưởng thành thường là (+, −, −): tự nuôi mình, tiếp tục đầu tư và trả nợ, chia cổ tức.\n\n## 2. Từ lợi nhuận đến tiền: phương pháp gián tiếp\n\nBài 3.4 đã lập dòng tiền kinh doanh bằng **phương pháp trực tiếp**: liệt kê từng khoản thu, chi. **Phương pháp gián tiếp** đi từ lợi nhuận rồi sửa hai loại lệch: khoản không phải tiền, và tiền kẹt trong hoặc giữ lại từ các khoản ngắn hạn.\n\n> [!EXAMPLE] Ví dụ 2: Giấy Nắng tháng 1: từ +29 đến −24\n> **Lợi nhuận:** 29.\n> **Cộng khấu hao 2:** là chi phí nhưng không chi tiền.\n> **Trừ tiền bị kẹt:** phải thu tăng 19, vật liệu còn 8, tiền nhà trả trước còn 50. Tổng −77.\n> **Cộng tiền chưa phải trả:** lương còn nợ 6, khách trả trước còn 16. Tổng +22.\n> **Kết quả:** 29 + 2 − 77 + 22 = −24, đúng bằng phương pháp trực tiếp. Khoản nợ mua máy 40 không tính ở đây vì thuộc dòng đầu tư.\n\nNhìn bảng này, chị Lan biết ngay thủ phạm: 50 triệu đồng tiền nhà trả trước. Nếu thương lượng trả theo tháng, dòng tiền kinh doanh tháng 1 sẽ là +26 chứ không phải −24.\n\n## 3. Công ty lớn cũng đọc như vậy\n\n> [!EXAMPLE] Ví dụ 3: Dòng tiền của MWG năm 2025\n> **Ba dòng, nghìn tỷ đồng:** kinh doanh +6,10; đầu tư −6,66; tài chính +0,67. Tổng cộng khoảng +0,11.\n> **So với lãi:** tiền kinh doanh bằng 6,10 / 7,07 = 86% lợi nhuận sau thuế. Năm 2024, tỷ lệ này là 8,52 / 3,73, hơn hai lần.\n> **Câu hỏi tiếp theo:** năm 2025 tiền kẹt ở đâu? Hàng tồn kho hay phải thu? Mở thuyết minh để kiểm tra.\n\n> [!TIP] Góc nhìn Việt Nam: Dự báo 13 tuần cho công ty nhỏ\n> Báo cáo lưu chuyển tiền tệ nhìn về quá khứ. Chủ công ty nhỏ cần thêm một bảng nhìn về phía trước: 13 cột cho 13 tuần, mỗi cột ghi tiền dự kiến vào, ra và số dư. Đặc biệt lưu ý tuần trước Tết, khi lương thưởng, tiền hàng và thuế đến cùng lúc.\n\n> [!WARNING] Lỗi hay gặp: Tưởng khấu hao mang tiền về\n> Trong phương pháp gián tiếp ta \"cộng khấu hao\", nên có bạn kết luận khấu hao nhiều thì nhiều tiền. Không phải. Ta cộng lại vì trước đó nó đã bị trừ khi tính lợi nhuận mà không hề chi tiền.\n\n> Nguồn: [Dữ liệu tài chính MWG, 2024 và 2025](https://dulieuphapluat.vn/cong-cu/cong-ty-niem-yet/mwg-cong-ty-co-phan-dau-tu-the-gioi-di-dong.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i06_ratios",
      "moduleId": "acc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Phân tích báo cáo tài chính",
      "summary": "So theo thời gian, theo cơ cấu và bằng tỷ số, rồi tách ROE để biết lợi nhuận từ đâu.",
      "externalUrl": "https://www.youtube.com/watch?v=fgn7nZFHcZw",
      "contentText": "> Câu hỏi của bài: **lãi 7 nghìn tỷ đồng là nhiều hay ít?**\n\nHọc xong bài này, bạn tính và diễn giải các tỷ số cơ bản, kèm giới hạn của chúng *(CLO2, CLO3)*.\n\n## 1. Một con số đứng một mình không có nghĩa\n\nMuốn biết nhiều hay ít, phải so với một thứ khác. Có ba cách so:\n\n- **Theo chiều ngang:** so với năm trước. Doanh thu tăng 16,1%.\n- **Theo chiều dọc:** so với một tổng trong cùng báo cáo. Giá vốn chiếm khoảng 80,1% doanh thu.\n- **Bằng tỷ số:** chia hai con số ở hai nơi khác nhau. Lãi chia cho vốn chủ.\n\n## 2. Bốn nhóm tỷ số cần biết trước\n\n| Nhóm | Tỷ số | Cách tính |\n| :--- | :--- | :--- |\n| Sinh lời | Biên lãi gộp; biên lãi ròng | Lãi gộp / doanh thu; lãi sau thuế / doanh thu |\n| Sinh lời trên vốn | ROA; ROE | Lãi sau thuế / tổng tài sản bình quân; lãi sau thuế / vốn chủ bình quân |\n| Hiệu quả hoạt động | Số ngày tồn kho; số ngày thu tiền | Tồn kho / giá vốn × 365; phải thu / doanh thu × 365 |\n| An toàn | Hệ số nợ; khả năng thanh toán hiện hành | Nợ phải trả / tổng tài sản; tài sản ngắn hạn / nợ ngắn hạn |\n\n> [!EXAMPLE] Ví dụ 4: Tỷ số của MWG\n> **Biên lãi gộp:** (155,9 − 124,9) / 155,9 = 19,9%, năm trước 20,5%.\n> **Biên lãi ròng:** 7,07 / 155,9 = 4,5%, năm trước 2,8%.\n> **Số ngày tồn kho cuối năm:** 27,3 / 124,9 × 365 = khoảng 80 ngày.\n> **Đọc cùng nhau:** biên lãi gộp giảm nhẹ mà biên lãi ròng tăng mạnh. Vậy lãi tăng không đến từ bán giá cao hơn, mà từ chi phí vận hành trên mỗi đồng doanh thu thấp đi, hoặc từ thu nhập khác. Đây là câu trả lời cho Nhận xét 1 ở Bài 6.1.\n\n## 3. Tách ROE thành ba phần\n\nROE cho biết 100 đồng vốn của chủ tạo ra bao nhiêu đồng lãi. Công thức DuPont tách nó ra:\n\n$$ \\text{ROE} = \\text{Biên lãi ròng} \\times \\text{Vòng quay tài sản} \\times \\text{Đòn bẩy} $$\n\n> [!EXAMPLE] Ví dụ 5: ROE của MWG đến từ đâu?\n> **Biên lãi ròng:** 4,54%. Mỗi 100 đồng bán ra chỉ lãi hơn 4 đồng.\n> **Vòng quay tài sản:** 155,9 / 77,2 = 2,02 lần một năm, tính trên tài sản bình quân.\n> **Đòn bẩy:** 77,2 / 30,6 = 2,52. Mỗi đồng vốn chủ đi cùng khoảng 1,52 đồng nợ.\n> **ROE:** 4,54% × 2,02 × 2,52 = khoảng 23,1%. Công ty bán lẻ sống nhờ quay hàng nhanh, không nhờ lãi dày.\n\nHai công ty có cùng ROE 23% có thể rất khác nhau: một bên nhờ sản phẩm lãi cao, một bên nhờ vay nhiều. Bên vay nhiều sẽ gặp khó trước nếu lãi suất tăng.\n\n## 4. Giới hạn của tỷ số\n\n- Số cuối năm có thể không đại diện cho cả năm: cửa hàng thường ôm nhiều hàng trước Tết.\n- Hai công ty dùng cách tính giá xuất kho hay khấu hao khác nhau thì tỷ số lệch nhau dù kinh doanh như nhau.\n- Tỷ số không nói về con người, thương hiệu, hay một vụ kiện sắp tới.\n\n> [!TIP] Góc nhìn Việt Nam: Cùng ngành, cùng năm, cùng phạm vi\n> Ngân hàng có hệ số nợ trên 90% là bình thường, vì tiền gửi của khách là nợ phải trả. Nhà bán lẻ mà ở mức đó thì rất nguy hiểm. Luôn tìm hai đến ba công ty cùng ngành để so trước khi khen hay chê.\n\n> [!WARNING] Lỗi hay gặp: Biến bài phân tích thành lời khuyên mua cổ phiếu\n> Tỷ số mô tả quá khứ. Số liệu ở đây dùng để học cách tính, không phải khuyến nghị đầu tư. Giá cổ phiếu còn phụ thuộc kỳ vọng tương lai mà báo cáo không có.\n\n> Nguồn: [Báo cáo thường niên 2025 của MWG](https://static2.vietstock.vn/data/HOSE/2025/BCTN/VN/MWG_Baocaothuongnien_2025.pdf); [Vietnambiz: hàng tồn kho của MWG cuối năm 2025](https://vietnambiz.vn/mwg-lai-ky-hon-7000-ty-dong-nam-2025-2026130235549625.htm)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào dòng tiền kinh doanh, đầu tư hay tài chính: (a) trả nợ gốc ngân hàng; (b) thu tiền khách nợ; (c) bán xe tải cũ; (d) nộp thuế.\n2. Lợi nhuận 80, khấu hao 12, phải thu tăng 30, tồn kho giảm 5, phải trả người bán tăng 8. Tính dòng tiền kinh doanh.\n3. Dùng số liệu mảng sổ tay của Giấy Nắng tháng 2 để tính biên lãi gộp. Vì sao chưa nên so với 19,9% của MWG?\n\n*Đáp án: 1. (a) tài chính; (b) kinh doanh; (c) đầu tư; (d) kinh doanh. 2. 80 + 12 − 30 + 5 + 8 = 75. 3. 37,6 / 98 = 38,4%. Khác ngành hàng, khác quy mô, và mới có một tháng số liệu.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Principles of Financial Accounting](https://openstax.org/books/principles-financial-accounting/pages/1-2-identify-users-of-accounting-information-and-how-they-apply-information), sách mở có chương về lưu chuyển tiền tệ và phụ lục phân tích báo cáo (tiếng Anh).",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i06_fc",
      "moduleId": "acc_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Đọc và phân tích báo cáo (8 thẻ)",
      "summary": "Dòng tiền và tỷ số của chương 6.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "acc_fc06_1",
            "front": "Ba dòng tiền",
            "back": "Kinh doanh, đầu tư, tài chính"
          },
          {
            "id": "acc_fc06_2",
            "front": "Phương pháp gián tiếp bắt đầu từ đâu?",
            "back": "Từ lợi nhuận, rồi điều chỉnh khoản không phải tiền và thay đổi các khoản ngắn hạn"
          },
          {
            "id": "acc_fc06_3",
            "front": "Phải thu tăng làm dòng tiền kinh doanh thế nào?",
            "back": "Giảm, vì đã ghi doanh thu mà chưa thu tiền"
          },
          {
            "id": "acc_fc06_4",
            "front": "ROE",
            "back": "Lợi nhuận sau thuế / vốn chủ sở hữu bình quân"
          },
          {
            "id": "acc_fc06_5",
            "front": "Ba phần của ROE theo DuPont",
            "back": "Biên lãi ròng × vòng quay tài sản × đòn bẩy"
          },
          {
            "id": "acc_fc06_6",
            "front": "Số ngày tồn kho",
            "back": "Hàng tồn kho / giá vốn hàng bán × 365"
          },
          {
            "id": "acc_fc06_7",
            "front": "Khả năng thanh toán hiện hành",
            "back": "Tài sản ngắn hạn / nợ ngắn hạn"
          },
          {
            "id": "acc_fc06_8",
            "front": "Hai thứ cần khoanh trước khi so hai báo cáo",
            "back": "Đơn vị tính và phạm vi (công ty mẹ hay hợp nhất)"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i06_quiz",
      "moduleId": "acc_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Thông tin báo cáo tài chính (7 câu • 12 phút)",
      "summary": "Đọc báo cáo, dòng tiền và tỷ số.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "acc_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Mua máy móc trả bằng tiền thuộc dòng tiền nào?",
            "options": [
              {
                "id": "a",
                "text": "Kinh doanh"
              },
              {
                "id": "b",
                "text": "Tài chính"
              },
              {
                "id": "c",
                "text": "Không thuộc dòng nào"
              },
              {
                "id": "d",
                "text": "Đầu tư"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mua tài sản dài hạn là hoạt động đầu tư.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "acc_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "ROE đo điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Tỷ lệ nợ trên tài sản"
              },
              {
                "id": "b",
                "text": "Lãi tạo ra trên mỗi đồng vốn chủ sở hữu"
              },
              {
                "id": "c",
                "text": "Số ngày bán hết hàng"
              },
              {
                "id": "d",
                "text": "Tốc độ tăng doanh thu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "ROE bằng lợi nhuận sau thuế chia vốn chủ sở hữu bình quân.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "acc_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Biên lãi gộp giảm nhẹ nhưng biên lãi ròng tăng mạnh. Cách giải thích nào hợp lý?",
            "options": [
              {
                "id": "a",
                "text": "Công ty tăng giá bán"
              },
              {
                "id": "b",
                "text": "Giá vốn giảm mạnh"
              },
              {
                "id": "c",
                "text": "Chi phí bán hàng, quản lý hoặc tài chính trên mỗi đồng doanh thu đã giảm"
              },
              {
                "id": "d",
                "text": "Công ty đã ngừng nộp thuế GTGT"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tăng giá hoặc giảm giá vốn sẽ làm biên lãi gộp tăng, trái với dữ kiện.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "acc_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Công ty báo lãi tăng ba năm liền nhưng tiền từ kinh doanh âm cả ba năm. Điều nào nên kiểm tra trước?",
            "options": [
              {
                "id": "a",
                "text": "Khoản phải thu và hàng tồn kho có phình ra không"
              },
              {
                "id": "b",
                "text": "Màu của báo cáo thường niên"
              },
              {
                "id": "c",
                "text": "Số nhân viên nghỉ phép"
              },
              {
                "id": "d",
                "text": "Công ty có tài khoản mạng xã hội không"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lãi không thành tiền thường kẹt ở khách chưa trả hoặc hàng chưa bán.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "acc_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Lợi nhuận 50, khấu hao 10, phải thu tăng 25, phải trả người bán tăng 5 (triệu đồng). Dòng tiền kinh doanh là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "90"
              },
              {
                "id": "b",
                "text": "20"
              },
              {
                "id": "c",
                "text": "30"
              },
              {
                "id": "d",
                "text": "40"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "50 + 10 − 25 + 5 = 40.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "acc_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Giá vốn cả năm 730 triệu đồng, tồn kho cuối năm 90 triệu. Số ngày tồn kho là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "8 ngày"
              },
              {
                "id": "b",
                "text": "45 ngày"
              },
              {
                "id": "c",
                "text": "90 ngày"
              },
              {
                "id": "d",
                "text": "30 ngày"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "90 / 730 × 365 = 45 ngày.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "acc_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Công ty có biên lãi ròng 5%, vòng quay tài sản 2 lần, đòn bẩy 2. ROE là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "20%"
              },
              {
                "id": "b",
                "text": "10%"
              },
              {
                "id": "c",
                "text": "9%"
              },
              {
                "id": "d",
                "text": "5%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "5% × 2 × 2 = 20%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i06_listed",
      "moduleId": "acc_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, cá nhân: Đọc báo cáo tài chính của một công ty niêm yết",
      "summary": "Tuần 10 đến 12: tám tỷ số, so sánh với năm trước và với công ty cùng ngành, kết luận có bằng chứng.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để giải thích thuật ngữ và gợi ý câu hỏi. Số liệu phải tự lấy từ báo cáo gốc, tỷ số tự tính và nhận xét tự viết. AI thường đọc nhầm đơn vị hoặc nhầm năm, nên đừng chép số từ câu trả lời của AI. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nCá nhân, tuần 10 đến tuần 12. Đề tài **Đọc báo cáo tài chính của một công ty niêm yết** *(CLO2, CLO3, CLO5)*. Chọn một công ty phi tài chính trên sàn chứng khoán Việt Nam, không chọn ngân hàng, bảo hiểm, chứng khoán và không dùng công ty đã phân tích trong Bài 6.1.\n\n1. **Lấy báo cáo năm đã kiểm toán** của hai năm gần nhất. Ghi tên công ty kiểm toán, loại ý kiến, đơn vị tính và chế độ kế toán.\n2. **Lập bảng 10 con số chính** kèm số trang trong báo cáo gốc.\n3. **Tính ít nhất tám tỷ số** thuộc bốn nhóm: thanh toán, hiệu quả, cơ cấu vốn, sinh lời. Tách ROE thành ba phần.\n4. **So sánh** với năm trước và với một công ty cùng ngành.\n5. **Kết luận** bằng ba điểm mạnh, hai điều cần lo và ba câu hỏi bạn muốn hỏi ban giám đốc.\n6. **Nhìn lại:** nửa trang về một điều bạn học được từ bạn cùng lớp và một mục tiêu nghề nghiệp có cách đo.\n\n**Sản phẩm:** bài viết 5 đến 7 trang và bảng tính có công thức, liên kết đến báo cáo gốc.\n\n> [!TIP] Bắt đầu từ thứ thay đổi nhiều nhất\n> Đặt hai năm cạnh nhau và tính phần trăm thay đổi của từng dòng. Ba dòng đổi nhiều nhất thường dẫn thẳng đến câu chuyện của cả năm; tìm lời giải thích trong thuyết minh trước khi tìm trên báo.\n\n> [!WARNING] Đây là bài tập đọc báo cáo, không phải lời khuyên mua cổ phiếu\n> Hãy kết luận về tình hình tài chính của công ty, không kết luận nên mua hay bán. Giá cổ phiếu còn phụ thuộc vào nhiều điều nằm ngoài báo cáo.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Số liệu đúng và có nguồn (CLO2)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Lấy từ báo cáo đã kiểm toán, đúng năm, đúng đơn vị, có số trang."
          },
          {
            "criterion": "Tính và giải thích tỷ số (CLO2, CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Đủ tám tỷ số, công thức kiểm tra được, giải thích bằng thuyết minh chứ không chỉ mô tả tăng giảm."
          },
          {
            "criterion": "Kết luận và nhìn lại (CLO3, CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Ba điểm mạnh, hai điều cần lo, ba câu hỏi hay; mục tiêu nghề nghiệp đo được."
          },
          {
            "criterion": "Hình thức trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Bảng, hình có tên và nguồn; ít lỗi chính tả; khai báo việc dùng AI."
          }
        ]
      },
      "estimatedMinutes": 720,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i06_mid_quiz",
      "moduleId": "acc_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề luyện giữa kỳ: Chương 1 đến Chương 5 (12 câu • 25 phút)",
      "summary": "Làm trước bài kiểm tra giữa kỳ ở tuần 11.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 25,
        "questions": [
          {
            "id": "acc_qm_1",
            "type": "SINGLE_CHOICE",
            "content": "Ai là người dùng thông tin kế toán bên trong công ty?",
            "options": [
              {
                "id": "a",
                "text": "Ngân hàng cho vay"
              },
              {
                "id": "b",
                "text": "Cơ quan thuế"
              },
              {
                "id": "c",
                "text": "Giám đốc kinh doanh"
              },
              {
                "id": "d",
                "text": "Nhà cung cấp"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ba nhóm còn lại dựa vào báo cáo được cung cấp ra bên ngoài.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "acc_qm_2",
            "type": "SINGLE_CHOICE",
            "content": "Tài khoản nào có số dư bình thường bên Có?",
            "options": [
              {
                "id": "a",
                "text": "112 Tiền gửi không kỳ hạn"
              },
              {
                "id": "b",
                "text": "156 Hàng hóa"
              },
              {
                "id": "c",
                "text": "642 Chi phí quản lý doanh nghiệp"
              },
              {
                "id": "d",
                "text": "331 Phải trả cho người bán"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nợ phải trả tăng bên Có nên số dư thường ở bên Có.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "acc_qm_3",
            "type": "SINGLE_CHOICE",
            "content": "Thông tư 99/2025 gọi mẫu B 01-DN là gì?",
            "options": [
              {
                "id": "a",
                "text": "Bảng cân đối thử"
              },
              {
                "id": "b",
                "text": "Báo cáo tình hình tài chính"
              },
              {
                "id": "c",
                "text": "Báo cáo thu chi"
              },
              {
                "id": "d",
                "text": "Bản thuyết minh"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tên cũ là Bảng cân đối kế toán.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "acc_qm_4",
            "type": "SINGLE_CHOICE",
            "content": "Nhận 30 triệu đồng khách trả trước cho dịch vụ sẽ làm trong 3 tháng tới. Ghi sai thành doanh thu thì điều gì xảy ra?",
            "options": [
              {
                "id": "a",
                "text": "Lợi nhuận cao hơn thật, nợ phải trả thấp hơn thật"
              },
              {
                "id": "b",
                "text": "Lợi nhuận thấp hơn thật"
              },
              {
                "id": "c",
                "text": "Tiền cao hơn thật"
              },
              {
                "id": "d",
                "text": "Không có gì sai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tiền vẫn đúng; sai ở chỗ công ty còn nợ khách phần việc chưa làm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "acc_qm_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao phải lập bảng cân đối thử trước báo cáo tài chính?",
            "options": [
              {
                "id": "a",
                "text": "Để nộp cho cơ quan thuế thay báo cáo"
              },
              {
                "id": "b",
                "text": "Để chứng minh không có lỗi nào"
              },
              {
                "id": "c",
                "text": "Để tính lương"
              },
              {
                "id": "d",
                "text": "Để kiểm tra tổng Nợ bằng tổng Có và có sẵn số dư của mọi tài khoản"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Bảng này không phát hiện được lỗi bỏ sót hay sai tài khoản, nên không chứng minh sổ hoàn toàn đúng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "acc_qm_6",
            "type": "SINGLE_CHOICE",
            "content": "Chi phí nào sau đây thuộc giá vốn của cửa hàng bán giày?",
            "options": [
              {
                "id": "a",
                "text": "Tiền thuê cửa hàng"
              },
              {
                "id": "b",
                "text": "Lương nhân viên bán hàng"
              },
              {
                "id": "c",
                "text": "Giá mua của những đôi giày đã bán"
              },
              {
                "id": "d",
                "text": "Giá mua của những đôi giày còn trong kho"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hàng chưa bán vẫn là tài sản; tiền thuê và lương là chi phí bán hàng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "acc_qm_7",
            "type": "SINGLE_CHOICE",
            "content": "Ngày 1/4 công ty trả trước 48 triệu đồng tiền thuê 12 tháng. Trên báo cáo ngày 30/6, chi phí chờ phân bổ còn bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "12 triệu đồng"
              },
              {
                "id": "b",
                "text": "36 triệu đồng"
              },
              {
                "id": "c",
                "text": "48 triệu đồng"
              },
              {
                "id": "d",
                "text": "44 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ba tháng đã dùng: 3 × 4 = 12; còn 48 − 12 = 36.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "acc_qm_8",
            "type": "SINGLE_CHOICE",
            "content": "Bán chịu hàng giá chưa thuế 50 triệu đồng, thuế GTGT 10%. Bút toán doanh thu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Nợ 131: 55; Có 511: 50; Có 3331: 5"
              },
              {
                "id": "b",
                "text": "Nợ 131: 55; Có 511: 55"
              },
              {
                "id": "c",
                "text": "Nợ 131: 50; Nợ 133: 5; Có 511: 55"
              },
              {
                "id": "d",
                "text": "Nợ 632: 50; Có 156: 50"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khách nợ cả thuế; phần thuế là khoản nợ Nhà nước.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "acc_qm_9",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu 300, chi phí 340 (triệu đồng). Bút toán chuyển kết quả cuối kỳ là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nợ 911, Có 421: 40"
              },
              {
                "id": "b",
                "text": "Nợ 421, Có 112: 40"
              },
              {
                "id": "c",
                "text": "Nợ 421, Có 911: 40"
              },
              {
                "id": "d",
                "text": "Nợ 642, Có 911: 340"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lỗ 40 nên bên Nợ 911 lớn hơn; ghi Có 911 để cân và ghi giảm 421.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "acc_qm_10",
            "type": "SINGLE_CHOICE",
            "content": "Nhập 80 cái giá 50.000 đồng, sau đó 120 cái giá 60.000 đồng, bán 100 cái. Theo bình quân cả kỳ, giá vốn là bao nhiêu triệu đồng?",
            "options": [
              {
                "id": "a",
                "text": "5,2"
              },
              {
                "id": "b",
                "text": "5,5"
              },
              {
                "id": "c",
                "text": "6"
              },
              {
                "id": "d",
                "text": "5,6"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đơn giá bình quân (4 + 7,2) triệu / 200 = 56.000 đồng; nhân 100 cái.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "acc_qm_11",
            "type": "SINGLE_CHOICE",
            "content": "Thuế GTGT đầu ra 12, đầu vào được khấu trừ 9 (triệu đồng). Sau bút toán khấu trừ, tài khoản nào còn số dư?",
            "options": [
              {
                "id": "a",
                "text": "133, dư Nợ 3"
              },
              {
                "id": "b",
                "text": "3331, dư Có 3"
              },
              {
                "id": "c",
                "text": "3331, dư Có 12"
              },
              {
                "id": "d",
                "text": "Không tài khoản nào"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khấu trừ 9, còn phải nộp 3.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "acc_qm_12",
            "type": "SINGLE_CHOICE",
            "content": "Đầu tháng vật liệu 6, mua thêm 24, cuối tháng kiểm kê còn 10 (triệu đồng). Nếu quên bút toán điều chỉnh, lợi nhuận sai bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Cao hơn thật 20"
              },
              {
                "id": "b",
                "text": "Thấp hơn thật 20"
              },
              {
                "id": "c",
                "text": "Cao hơn thật 10"
              },
              {
                "id": "d",
                "text": "Không sai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đã dùng 6 + 24 − 10 = 20 nhưng chưa ghi vào chi phí.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          }
        ]
      },
      "estimatedMinutes": 25,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i07_history",
      "moduleId": "acc_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Kế toán Việt Nam đi từ đâu đến đâu?",
      "summary": "Từ cuốn sách ở Venice đến bốn chế độ kế toán Việt Nam, và vai trò của từng tổ chức.",
      "externalUrl": "https://www.youtube.com/watch?v=2PDTBG394CI",
      "contentText": "> Câu hỏi của bài: **vì sao cứ khoảng mười năm Việt Nam lại thay chế độ kế toán doanh nghiệp?**\n\nHọc xong bài này, bạn kể được các mốc chính của kế toán Việt Nam và nói rõ tổ chức nào làm việc gì *(CLO3, CLO5)*.\n\n## 1. Từ thương nhân Venice\n\nNăm 1494, tu sĩ và nhà toán học Luca Pacioli in một cuốn sách toán ở Venice, trong đó có một phần mô tả cách ghi sổ kép mà thương nhân địa phương đang dùng. Ông không phát minh ra ghi kép, nhưng nhờ kỹ thuật in, cách ghi này lan khắp châu Âu. Hơn 500 năm sau, bút toán Nợ và Có của Minh vẫn theo đúng nguyên tắc đó.\n\nBài học ở đây: kế toán đổi khi **cách làm ăn** đổi. Thương mại đường dài sinh ra ghi kép. Công ty cổ phần sinh ra báo cáo công khai và kiểm toán. Thị trường vốn toàn cầu sinh ra chuẩn mực quốc tế.\n\n## 2. Bốn chế độ kế toán doanh nghiệp\n\n| Áp dụng từ | Văn bản | Bối cảnh |\n| :--- | :--- | :--- |\n| 1/1/1996 | Quyết định 1141-TC/QĐ/CĐKT năm 1995 | Chuyển sang kinh tế thị trường, cần một hệ thống tài khoản mới |\n| 2006 | Quyết định 15/2006 | Đưa 26 chuẩn mực đã ban hành vào thực hành |\n| 2015 | Thông tư 200/2014 | Hội nhập sâu, đề cao bản chất hơn hình thức |\n| 1/1/2026 | Thông tư 99/2025 | Trao quyền tự thiết kế cho doanh nghiệp, tiến gần chuẩn mực quốc tế |\n\n> [!EXAMPLE] Ví dụ 1: Một thay đổi nhìn từ sổ của Minh\n> **Trước 2026:** mẫu sổ, mẫu chứng từ theo hướng dẫn của Thông tư 200; muốn thêm hoặc đổi tài khoản cấp 1 phải được Bộ Tài chính chấp thuận.\n> **Từ 2026:** doanh nghiệp được tự sửa đổi, bổ sung tài khoản, chứng từ, sổ cho phù hợp, nhưng phải ban hành quy chế hạch toán và chịu trách nhiệm.\n> **Ý nghĩa:** tự do hơn đi cùng trách nhiệm giải thích nhiều hơn. Người làm kế toán phải hiểu nguyên tắc, không thể chỉ chép mẫu.\n\nTrả lời câu hỏi đầu bài: khoảng cách giữa các lần thay là 10, 9 và 11 năm, mỗi lần gắn với một bước của nền kinh tế. Trong sự nghiệp 35 năm, bạn có thể học lại chế độ ba lần. Vì vậy năng lực quan trọng nhất là **tự cập nhật**.\n\n## 3. Ai làm gì?\n\n- **Quốc hội** ban hành luật. **Chính phủ** ban hành nghị định. **Bộ Tài chính** ban hành chuẩn mực, thông tư, quản lý chứng chỉ và kiểm tra.\n- **VAA** (1994) và **VACPA** (2005) là hội nghề nghiệp: đào tạo, cập nhật kiến thức, góp ý chính sách, giám sát đạo đức hội viên. Cả hai đều là thành viên của liên đoàn kế toán quốc tế IFAC.\n- **Trường đại học và tổ chức nghề nghiệp quốc tế** đào tạo người làm nghề.\n\n> [!TIP] Góc nhìn Việt Nam: Lập bản đồ nghề cho 1 năm và 5 năm\n> Mục tiêu một năm nên đo được: nắm vững một phần mềm kế toán, tự lập trọn bộ báo cáo cho một công ty nhỏ, đọc xong Thông tư 99. Mục tiêu năm năm có thể là chứng chỉ kế toán viên, kiểm toán viên hoặc ACCA, CPA. Hãy viết ra và xem lại mỗi sáu tháng.\n\n> [!WARNING] Lỗi hay gặp: Học theo sách cũ mà không biết là cũ\n> Trước khi học một bài định khoản trên mạng, hãy nhìn ngày đăng và tên chế độ. Tài liệu dùng \"TT200\", \"Bảng cân đối kế toán\" hay tài khoản 611 là tài liệu trước 2026. Phần nguyên tắc vẫn dùng được, phần tên gọi và mẫu biểu thì phải đối chiếu lại.\n\n> Nguồn: [Quyết định 1141-TC/QĐ/CĐKT ngày 1/11/1995](https://caselaw.vn/van-ban-phap-luat/242891-quyet-dinh-so-1141-tc-qd-cdkt-ngay-01-11-1995-cua-bo-truong-bo-tai-chinh-ve-che-do-ke-toan-doanh-nghiep-van-ban-het-hieu-luc); [IFAC: Hội Kế toán và Kiểm toán Việt Nam (tiếng Anh)](https://www.ifac.org/about-ifac/membership/members/vietnam-association-accountants-and-auditors)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i07_law",
      "moduleId": "acc_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Luật Kế toán",
      "summary": "Những điều phải làm, những điều bị cấm, và các thay đổi có hiệu lực từ ngày 1/3/2027.",
      "externalUrl": "https://www.youtube.com/watch?v=KquiSeIT7rY",
      "contentText": "> Câu hỏi của bài: **chị Lan muốn có \"một sổ cho mình xem và một sổ nộp thuế\". Minh nên trả lời ra sao?**\n\nHọc xong bài này, bạn nêu các nghĩa vụ và hành vi bị cấm chính, rồi áp dụng vào một tình huống thật *(CLO1, CLO5)*.\n\n## 1. Luật nằm ở đâu trong hệ thống?\n\nQuy định về kế toán xếp thành tầng. Tầng dưới không được trái tầng trên:\n\n1. **Luật Kế toán** số 88/2015, đã được sửa đổi bởi Luật số 56/2024 và Luật số 62/2026.\n2. **Nghị định** của Chính phủ hướng dẫn luật và mức xử phạt.\n3. **Chuẩn mực kế toán** và **thông tư** của Bộ Tài chính.\n4. **Quy chế hạch toán** của chính doanh nghiệp.\n\n## 2. Bảy nghĩa vụ cần nhớ\n\n- Mỗi đơn vị chỉ có **một hệ thống sổ** cho một kỳ kế toán năm.\n- Mọi bút toán phải có chứng từ hợp pháp.\n- Ghi sổ kịp thời, rõ ràng, liên tục, không tẩy xóa.\n- Kiểm kê tài sản vào cuối kỳ kế toán năm.\n- Lập báo cáo tài chính năm và nộp trong 90 ngày.\n- Bố trí người làm kế toán đủ tiêu chuẩn hoặc thuê đơn vị dịch vụ.\n- Lưu trữ tài liệu ít nhất 5 năm, ít nhất 10 năm hoặc vĩnh viễn, tùy loại.\n\n## 3. Hai sổ: ranh giới giữa quản trị và gian lận\n\n> [!EXAMPLE] Ví dụ 2: Minh trả lời chị Lan\n> **Điều được phép:** một báo cáo quản trị riêng cho chủ, ví dụ lãi theo từng khách hàng, lấy số từ **cùng một** sổ kế toán.\n> **Điều bị cấm:** lập hai hệ thống sổ có số liệu khác nhau, để ngoài sổ một phần doanh thu.\n> **Câu trả lời:** \"Em sẽ làm cho chị một trang báo cáo riêng mỗi tuần, đủ chi tiết để quyết định. Nhưng sổ thì chỉ có một, và doanh thu nào cũng nằm trong đó.\"\n\n## 4. Luật sửa đổi năm 2026 thay đổi gì?\n\nQuốc hội thông qua Luật số 62/2026 vào tháng 11/2026, có hiệu lực từ ngày 1/3/2027. Những điểm liên quan trực tiếp đến người học:\n\n- **Giảm điều kiện kinh doanh** dịch vụ kế toán, chuyển mạnh sang kiểm tra sau.\n- **Coi trọng năng lực cá nhân:** người làm dịch vụ kế toán trưởng phải có chứng chỉ và ít nhất 2 năm kinh nghiệm.\n- **Cấm thuê, mượn, cho thuê chứng chỉ.**\n- **Trách nhiệm không chuyển đi được:** đơn vị thuê ngoài hoặc dùng công nghệ vẫn chịu trách nhiệm về số liệu.\n\nNghị định và thông tư hướng dẫn luật mới có thể còn được ban hành thêm, nên hãy kiểm tra bản mới nhất khi bạn học đến bài này.\n\n> [!TIP] Góc nhìn Việt Nam: Cho mượn bằng kế toán trưởng\n> Trên mạng vẫn có tin \"cho thuê chứng chỉ, mỗi tháng vài triệu\". Người cho thuê đứng tên trên báo cáo mà không biết trong đó có gì. Khi công ty bị thanh tra, tên bạn nằm ở dòng chữ ký. Đừng đổi cả sự nghiệp lấy vài triệu đồng.\n\n> [!WARNING] Lỗi hay gặp: Nghĩ rằng công ty nhỏ thì luật không áp dụng\n> Luật áp dụng cho mọi doanh nghiệp. Chế độ kế toán có thể đơn giản hơn cho công ty nhỏ, nhưng nghĩa vụ ghi sổ trung thực và lưu chứng từ thì giống nhau.\n\n> Nguồn: [LuatVietnam: đã có Luật sửa đổi Luật Kế toán và Luật Kiểm toán độc lập](https://luatvietnam.vn/tin-van-ban-moi/da-co-luat-sua-doi-luat-ke-toan-va-luat-kiem-toan-doc-lap-so-186-116698-article.html); [Luật Kế toán, tóm tắt](https://taf.vn/luat-ke-toan.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i07_standards",
      "moduleId": "acc_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Chuẩn mực: VAS, IFRS và VFRS",
      "summary": "26 chuẩn mực Việt Nam, khác biệt chính với IFRS và lộ trình chuẩn mực mới đến năm 2031.",
      "externalUrl": "https://www.youtube.com/watch?v=Gw-E50qkark",
      "contentText": "> Câu hỏi của bài: **cùng một công ty, báo cáo theo chuẩn mực Việt Nam và theo IFRS có thể ra hai con số vốn khác nhau. Con số nào thật?**\n\nHọc xong bài này, bạn phân biệt chuẩn mực với chế độ kế toán và nêu ba khác biệt giữa VAS với IFRS *(CLO1, CLO3)*.\n\n## 1. Chuẩn mực khác chế độ ở đâu?\n\n**Chuẩn mực** trả lời câu hỏi \"vì sao và khi nào\": khi nào được ghi doanh thu, tài sản đo theo giá nào. **Chế độ kế toán**, nằm trong thông tư, trả lời \"bằng cách nào\": dùng tài khoản số mấy, báo cáo mẫu nào. Các nước dùng IFRS thường không có tài khoản thống nhất toàn quốc; Việt Nam có cả hai lớp.\n\n## 2. 26 chuẩn mực Việt Nam (VAS)\n\nBộ Tài chính ban hành 26 chuẩn mực trong năm đợt, từ cuối năm 2001 đến cuối năm 2005. Bạn đã dùng nhiều chuẩn mực mà không để ý:\n\n| Chuẩn mực | Nội dung | Bạn gặp ở |\n| :--- | :--- | :--- |\n| VAS 01 | Chuẩn mực chung | Bài 1.2 |\n| VAS 02 | Hàng tồn kho | Bài 5.4 |\n| VAS 03 | Tài sản cố định hữu hình | Bài 3.2 |\n| VAS 14 | Doanh thu và thu nhập khác | Bài 5.3 |\n| VAS 21 | Trình bày báo cáo tài chính | Bài 6.1 |\n| VAS 24 | Báo cáo lưu chuyển tiền tệ | Bài 6.2 |\n\n## 3. Ba khác biệt lớn với IFRS\n\nVAS được soạn dựa trên chuẩn mực quốc tế thời điểm đầu những năm 2000. Từ đó IFRS đã đổi nhiều lần, còn VAS gần như đứng yên.\n\n> [!EXAMPLE] Ví dụ 3: Một cửa hàng thuê mặt bằng 5 năm\n> Giả sử tiền thuê 120 triệu đồng một năm, trả cuối mỗi năm.\n> **Theo VAS:** thuê hoạt động, mỗi năm ghi chi phí 120. Khoản phải trả 5 năm tới không nằm trên báo cáo tình hình tài chính.\n> **Theo IFRS 16:** ghi ngay một tài sản \"quyền sử dụng\" và một khoản nợ thuê, bằng giá trị hiện tại của 5 lần trả tiền. Với lãi suất 10%, con số này khoảng 455 triệu.\n> **Hệ quả:** cùng một cửa hàng, hệ số nợ theo IFRS cao hơn hẳn.\n\n- **Giá trị hợp lý.** IFRS cho hoặc buộc đo nhiều tài sản theo giá thị trường. VAS chủ yếu giữ giá gốc.\n- **Doanh thu.** IFRS 15 dùng mô hình năm bước dựa trên nghĩa vụ trong hợp đồng. VAS 14 dựa vào chuyển giao rủi ro và lợi ích.\n- **Thuê tài sản.** Như ví dụ trên.\n\nVậy con số nào thật? Cả hai đều đúng **theo quy tắc của mình**, giống nhiệt độ đo bằng độ C hay độ F. Người đọc phải biết thước đo trước khi so sánh.\n\n## 4. Bước tiếp theo: VFRS\n\nTháng 10/2026, Bộ Tài chính khởi động xây dựng 42 chuẩn mực báo cáo tài chính Việt Nam (VFRS) dựa trên bộ IFRS 2026. Kế hoạch chia ba đợt: 10 chuẩn mực trong 2026–2027, 21 trong 2027–2028, 11 trong 2028–2029; dự kiến bắt buộc áp dụng từ 1/1/2031. Sinh viên học năm 2027 sẽ làm việc với bộ chuẩn mực này trong phần lớn sự nghiệp.\n\n> [!TIP] Góc nhìn Việt Nam: Học IFRS từ bây giờ, theo cách nhẹ nhàng\n> Mỗi tháng chọn một chủ đề đã học trong khóa này, ví dụ hàng tồn kho, rồi đọc bản tóm tắt chuẩn mực quốc tế tương ứng (IAS 2) và ghi ba điểm giống, một điểm khác. Sau một năm bạn có 12 trang ghi chú mà nhà tuyển dụng sẽ muốn xem.\n\n> [!WARNING] Lỗi hay gặp: Nói \"Việt Nam đã bắt buộc dùng IFRS\"\n> Chưa. Phần lớn doanh nghiệp vẫn dùng VAS và Thông tư 99, 133 hoặc 58. IFRS được dùng tự nguyện ở một số nhóm doanh nghiệp, và VFRS đang được soạn. Khi viết báo cáo, hãy ghi rõ năm và nguồn vì lộ trình có thể thay đổi.\n\n> Nguồn: [Thời báo Tài chính Việt Nam: xây dựng 42 chuẩn mực VFRS](https://thoibaotaichinhvietnam.vn/chinh-thuc-trien-khai-xay-dung-42-chuan-muc-bao-cao-tai-chinh-viet-nam-205280.html); [MISA AMIS: 26 chuẩn mực VAS](https://amis.misa.vn/39016/chuan-muc-ke-toan/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i07_regimes",
      "moduleId": "acc_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.4: Chọn chế độ kế toán và quan hệ với thuế",
      "summary": "Bốn chế độ đang song song, cách chọn cho một công ty mới, và vì sao lãi kế toán khác thu nhập tính thuế.",
      "externalUrl": "https://www.youtube.com/watch?v=mc899J4DzFc",
      "contentText": "> Câu hỏi của bài: **công ty của chị Lan nên theo Thông tư 99, 133 hay 58?**\n\nHọc xong bài này, bạn chọn được chế độ kế toán phù hợp cho một đơn vị và giải thích chênh lệch giữa lợi nhuận kế toán với thu nhập chịu thuế *(CLO1, CLO3, CLO4)*.\n\n## 1. Bốn chế độ đang có hiệu lực\n\n| Văn bản | Dành cho | Điểm chính |\n| :--- | :--- | :--- |\n| Thông tư 99/2025 | Mọi doanh nghiệp, nhất là quy mô lớn | Đầy đủ nhất: 71 tài khoản cấp 1, bốn báo cáo |\n| Thông tư 133/2016 | Doanh nghiệp nhỏ và vừa | Ít tài khoản hơn, ví dụ gộp chi phí bán hàng và quản lý vào 642 |\n| Thông tư 58/2026 | Doanh nghiệp siêu nhỏ, từ 1/7/2026 | Thay Thông tư 132/2018; hộ kinh doanh có thể chọn áp dụng |\n| Thông tư 152/2025 | Hộ và cá nhân kinh doanh, từ 1/1/2026 | Sổ đơn giản, phục vụ kê khai thuế |\n\nDoanh nghiệp nhỏ và vừa được chọn Thông tư 99 nếu muốn. Đã chọn thì dùng nhất quán trong năm và thông báo cho cơ quan thuế khi đổi. Bản thay thế Thông tư 133 đang ở giai đoạn dự thảo vào cuối năm 2026.\n\n> [!EXAMPLE] Ví dụ 4: Chọn cho Giấy Nắng\n> **Tình hình:** vốn 300 triệu, bốn người, doanh thu dự kiến khoảng 2 tỷ đồng một năm, muốn vay ngân hàng và gọi thêm vốn sau hai năm.\n> **Phương án đơn giản:** Thông tư 58 cho doanh nghiệp siêu nhỏ. Ít việc, nhưng thông tin ít cho người cho vay.\n> **Phương án giữa:** Thông tư 133. Đủ báo cáo để vay vốn, khối lượng vừa sức một kế toán.\n> **Phương án đầy đủ:** Thông tư 99. Hợp khi sắp gọi vốn lớn hoặc hợp nhất với công ty khác. Khóa học dùng phương án này để bạn học được hệ thống đầy đủ nhất.\n\n## 2. Lợi nhuận kế toán và thu nhập tính thuế\n\nKế toán hỏi: công ty thực sự lãi bao nhiêu? Luật thuế hỏi: khoản nào được trừ khi tính thuế? Hai câu hỏi khác nhau nên hai con số khác nhau. Doanh nghiệp giữ **một bộ sổ**, rồi điều chỉnh trên tờ khai thuế.\n\n> [!EXAMPLE] Ví dụ 5: Từ lãi 500 đến thuế 81\n> Giả sử một công ty có doanh thu 2,8 tỷ đồng một năm, không thuộc diện miễn thuế, lãi kế toán trước thuế 500 triệu.\n> **Cộng lại** chi phí không được trừ: tiền phạt vi phạm hành chính 10 và chi phí không có hóa đơn 30.\n> **Thu nhập tính thuế:** 500 + 10 + 30 = 540. Thuế suất 15% vì doanh thu không quá 3 tỷ: 540 × 15% = 81 triệu.\n> **Lãi sau thuế:** 500 − 81 = 419. Chi phí 30 không hóa đơn làm công ty mất thêm 4,5 triệu tiền thuế.\n\nCác mức thuế thu nhập doanh nghiệp hiện nay: 15% cho doanh nghiệp có doanh thu năm không quá 3 tỷ đồng, 17% cho mức trên 3 đến 50 tỷ, và 20% là mức chung. Từ 1/1/2027, doanh nghiệp nhỏ và vừa mới thành lập còn được miễn thuế 3 năm.\n\n## 3. Kế toán nối với những định chế nào?\n\n- **Thuế:** hóa đơn, tờ khai, quyết toán.\n- **Ngân hàng:** báo cáo tài chính là hồ sơ vay vốn.\n- **Bảo hiểm xã hội:** số lao động và mức đóng.\n- **Thị trường chứng khoán:** công ty đại chúng phải kiểm toán và công bố thông tin.\n- **Kiểm toán độc lập:** đưa ra ý kiến về tính trung thực, hợp lý của báo cáo.\n\n> [!TIP] Góc nhìn Việt Nam: Hộ kinh doanh bước vào sổ sách\n> Từ năm 2026, hộ kinh doanh có chế độ kế toán riêng. Hàng triệu người bán phở, tạp hóa, shop online cần học cách ghi doanh thu, giữ hóa đơn. Đây là cơ hội để nhóm bạn dùng kiến thức khóa học: nhận giúp một hộ gần nhà ghi sổ một tháng, có sự đồng ý của họ, sẽ học được nhiều hơn mười bài tập.\n\n> [!WARNING] Lỗi hay gặp: Làm sổ theo ý cơ quan thuế để khỏi phải điều chỉnh\n> Bỏ khỏi sổ một khoản phạt vì \"đằng nào cũng không được trừ\" sẽ làm lãi kế toán và tiền trên sổ sai. Hãy ghi đủ, rồi loại ra trên tờ khai.\n\n> Nguồn: [Newca: Thông tư 133 còn áp dụng không](https://newca.vn/thong-tu-133-con-ap-dung-khong); [LuatVietnam: thuế suất theo Luật 67/2025](https://luatvietnam.vn/thue-phi-le-phi/thue-suat-thue-tndn-moi-nhat-theo-luat-so-67-2025-qh15-565-104201-article.html)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp các văn bản sau từ cao xuống thấp: Thông tư 99/2025, quy chế hạch toán của công ty, Luật Kế toán, nghị định hướng dẫn.\n2. Lãi kế toán 1.200 triệu, chi phí không được trừ 100 triệu, doanh thu năm 20 tỷ đồng, không được miễn thuế. Tính thuế thu nhập doanh nghiệp.\n3. Viết một mục tiêu nghề nghiệp cho 1 năm và một cho 5 năm, mỗi mục tiêu có cách đo.\n\n*Đáp án: 1. Luật Kế toán; nghị định; Thông tư 99/2025; quy chế của công ty. 2. (1.200 + 100) × 17% = 221 triệu đồng. 3. Gợi ý: \"trong 12 tháng tự lập trọn bộ báo cáo cho một công ty nhỏ, có người hướng dẫn soát lại\".*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [IFAC: Vietnam](https://www.ifac.org/about-ifac/membership/profile/vietnam): khung pháp lý và chuẩn mực của Việt Nam (tiếng Anh).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i07_fc",
      "moduleId": "acc_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Hệ thống kế toán Việt Nam (7 thẻ)",
      "summary": "Luật, chuẩn mực, chế độ và thuế của chương 7.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "acc_fc07_1",
            "front": "Thứ bậc văn bản kế toán",
            "back": "Luật, nghị định, chuẩn mực và thông tư, quy chế của doanh nghiệp"
          },
          {
            "id": "acc_fc07_2",
            "front": "Chuẩn mực trả lời câu hỏi gì? Chế độ trả lời câu hỏi gì?",
            "back": "Chuẩn mực: vì sao, khi nào. Chế độ: dùng tài khoản nào, mẫu nào"
          },
          {
            "id": "acc_fc07_3",
            "front": "Việt Nam có bao nhiêu chuẩn mực VAS?",
            "back": "26, ban hành trong năm đợt từ 2001 đến 2005"
          },
          {
            "id": "acc_fc07_4",
            "front": "Luật số 62/2026 sửa Luật Kế toán có hiệu lực khi nào?",
            "back": "1/3/2027"
          },
          {
            "id": "acc_fc07_5",
            "front": "Chế độ kế toán cho doanh nghiệp siêu nhỏ",
            "back": "Thông tư 58/2026, từ 1/7/2026"
          },
          {
            "id": "acc_fc07_6",
            "front": "Vì sao lãi kế toán khác thu nhập tính thuế?",
            "back": "Có chi phí thật nhưng luật thuế không cho trừ, và ngược lại"
          },
          {
            "id": "acc_fc07_7",
            "front": "Được phép có mấy hệ thống sổ kế toán?",
            "back": "Một. Báo cáo quản trị riêng phải lấy số từ chính sổ đó"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i07_quiz",
      "moduleId": "acc_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Hệ thống kế toán Việt Nam (7 câu • 10 phút)",
      "summary": "Lịch sử, luật, chuẩn mực, chế độ và thuế.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "acc_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Cơ quan nào ban hành chuẩn mực và thông tư về kế toán doanh nghiệp tại Việt Nam?",
            "options": [
              {
                "id": "a",
                "text": "VACPA"
              },
              {
                "id": "b",
                "text": "IASB"
              },
              {
                "id": "c",
                "text": "Bộ Tài chính"
              },
              {
                "id": "d",
                "text": "Ngân hàng Nhà nước"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hội nghề nghiệp góp ý, còn quyền ban hành thuộc Bộ Tài chính.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "acc_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi nào bị Luật Kế toán cấm?",
            "options": [
              {
                "id": "a",
                "text": "Dùng phần mềm kế toán"
              },
              {
                "id": "b",
                "text": "Thuê đơn vị dịch vụ kế toán"
              },
              {
                "id": "c",
                "text": "Lập báo cáo quản trị cho chủ công ty"
              },
              {
                "id": "d",
                "text": "Lập hai hệ thống sổ kế toán có số liệu khác nhau"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mỗi đơn vị chỉ có một hệ thống sổ cho một kỳ kế toán năm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "acc_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Phát biểu nào đúng về chuẩn mực và chế độ kế toán?",
            "options": [
              {
                "id": "a",
                "text": "Hai khái niệm là một"
              },
              {
                "id": "b",
                "text": "Chuẩn mực nêu nguyên tắc ghi nhận, đo lường; chế độ hướng dẫn tài khoản, sổ, mẫu báo cáo"
              },
              {
                "id": "c",
                "text": "Chế độ cao hơn luật"
              },
              {
                "id": "d",
                "text": "Chuẩn mực chỉ dùng cho ngân hàng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Một bên trả lời vì sao và khi nào, một bên trả lời bằng cách nào.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "acc_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao hệ số nợ của một chuỗi cửa hàng thuê mặt bằng thường cao hơn khi lập theo IFRS 16 so với VAS?",
            "options": [
              {
                "id": "a",
                "text": "Vì nghĩa vụ trả tiền thuê tương lai được ghi thành nợ phải trả"
              },
              {
                "id": "b",
                "text": "Vì IFRS không cho ghi tài sản"
              },
              {
                "id": "c",
                "text": "Vì doanh thu luôn thấp hơn"
              },
              {
                "id": "d",
                "text": "Vì VAS tính sai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "IFRS 16 ghi cả quyền sử dụng tài sản lẫn khoản nợ thuê, nên nợ tăng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "acc_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Hai bạn mở quán trà dạng hộ kinh doanh, bán trực tiếp, chưa có kế toán. Chế độ nào phù hợp nhất để bắt đầu?",
            "options": [
              {
                "id": "a",
                "text": "Thông tư 99/2025"
              },
              {
                "id": "b",
                "text": "Chuẩn mực IFRS đầy đủ"
              },
              {
                "id": "c",
                "text": "Không cần ghi sổ gì"
              },
              {
                "id": "d",
                "text": "Thông tư 152/2025"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thông tư 152 dành cho hộ, cá nhân kinh doanh, sổ đơn giản và phục vụ kê khai thuế.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "acc_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Bạn được đề nghị cho mượn chứng chỉ để đứng tên kế toán trưởng ở một công ty bạn không làm việc, 5 triệu đồng một tháng. Cách xử lý nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Nhận nếu công ty nhỏ"
              },
              {
                "id": "b",
                "text": "Nhận nhưng không ký báo cáo"
              },
              {
                "id": "c",
                "text": "Từ chối, vì luật cấm và bạn sẽ chịu trách nhiệm về số liệu mình không biết"
              },
              {
                "id": "d",
                "text": "Nhận và xin tăng tiền"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Luật sửa đổi có hiệu lực từ 1/3/2027 cấm thuê, mượn, cho thuê chứng chỉ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "acc_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "Lãi kế toán trước thuế 300 triệu đồng, trong đó có 20 triệu tiền phạt không được trừ. Thuế suất 15%, không miễn thuế. Thuế phải nộp là bao nhiêu triệu đồng?",
            "options": [
              {
                "id": "a",
                "text": "45"
              },
              {
                "id": "b",
                "text": "48"
              },
              {
                "id": "c",
                "text": "42"
              },
              {
                "id": "d",
                "text": "64"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "(300 + 20) × 15% = 48; tiền phạt được cộng lại.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_acctprin_076756",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "acc_i07_final_quiz",
      "moduleId": "acc_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Nguyên lý kế toán (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "acc_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Tài sản, theo nghĩa kế toán, phải thỏa điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Là vật cầm nắm được"
              },
              {
                "id": "b",
                "text": "Đã trả đủ tiền"
              },
              {
                "id": "c",
                "text": "Do công ty kiểm soát và dự kiến đem lại lợi ích trong tương lai"
              },
              {
                "id": "d",
                "text": "Có giá thị trường cao hơn giá mua"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phần mềm hay hàng mua chịu vẫn là tài sản nếu công ty kiểm soát và có lợi ích về sau.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong các tài khoản sau, tài khoản nào là tạm thời và phải về 0 cuối kỳ?",
            "options": [
              {
                "id": "a",
                "text": "632 Giá vốn hàng bán"
              },
              {
                "id": "b",
                "text": "156 Hàng hóa"
              },
              {
                "id": "c",
                "text": "411 Vốn đầu tư của chủ sở hữu"
              },
              {
                "id": "d",
                "text": "131 Phải thu của khách hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Doanh thu và chi phí được kết chuyển sang tài khoản 911; tài sản, nợ và vốn giữ số dư.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Báo cáo nào giải thích vì sao tiền đầu năm và cuối năm khác nhau?",
            "options": [
              {
                "id": "a",
                "text": "Báo cáo tình hình tài chính"
              },
              {
                "id": "b",
                "text": "Báo cáo lưu chuyển tiền tệ"
              },
              {
                "id": "c",
                "text": "Báo cáo kết quả hoạt động kinh doanh"
              },
              {
                "id": "d",
                "text": "Bảng cân đối thử"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Báo cáo này chia thu chi thành ba dòng: kinh doanh, đầu tư, tài chính.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "VFRS là tên gọi của gì?",
            "options": [
              {
                "id": "a",
                "text": "Phần mềm kế toán của Bộ Tài chính"
              },
              {
                "id": "b",
                "text": "Một loại thuế mới"
              },
              {
                "id": "c",
                "text": "Hội nghề nghiệp kế toán"
              },
              {
                "id": "d",
                "text": "Bộ chuẩn mực báo cáo tài chính Việt Nam đang được xây dựng dựa trên IFRS"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Bộ này dự kiến gồm 42 chuẩn mực, ban hành theo ba đợt.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc nào giúp một công ty nhỏ giảm rủi ro mất tiền do một người làm mọi khâu?",
            "options": [
              {
                "id": "a",
                "text": "Ghi sổ mỗi năm một lần"
              },
              {
                "id": "b",
                "text": "Trả lương cao hơn"
              },
              {
                "id": "c",
                "text": "Chỉ dùng tiền mặt"
              },
              {
                "id": "d",
                "text": "Tách người duyệt chi, người giữ tiền và người ghi sổ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khi ba việc nằm ở ba người, muốn gian lận phải có người khác đồng lõa.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Nhận hóa đơn quảng cáo của tháng 5 vào ngày 31/5, tháng 6 mới trả tiền. Chi phí thuộc tháng nào và vì sao?",
            "options": [
              {
                "id": "a",
                "text": "Tháng 6, vì tiền đi ra trong tháng 6"
              },
              {
                "id": "b",
                "text": "Chia đều hai tháng"
              },
              {
                "id": "c",
                "text": "Tháng 5, vì dịch vụ đã được sử dụng trong tháng 5"
              },
              {
                "id": "d",
                "text": "Không ghi cho đến cuối năm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cơ sở dồn tích ghi chi phí khi phát sinh. Cuối tháng 5 ghi một khoản phải trả.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Bảng cân đối thử có tổng Nợ bằng tổng Có. Lỗi nào vẫn có thể tồn tại?",
            "options": [
              {
                "id": "a",
                "text": "Ghi nhầm chi phí quản lý sang chi phí bán hàng"
              },
              {
                "id": "b",
                "text": "Chỉ ghi bên Nợ, quên bên Có"
              },
              {
                "id": "c",
                "text": "Ghi Nợ 50, ghi Có 5"
              },
              {
                "id": "d",
                "text": "Cộng sai một cột"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ghi sai tài khoản nhưng đúng số tiền hai bên thì bảng vẫn cân.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao thuế GTGT thu của khách không phải là doanh thu?",
            "options": [
              {
                "id": "a",
                "text": "Vì khách chưa trả tiền"
              },
              {
                "id": "b",
                "text": "Công ty thu hộ và phải nộp cho Nhà nước nên đó là nợ phải trả"
              },
              {
                "id": "c",
                "text": "Vì số tiền quá nhỏ"
              },
              {
                "id": "d",
                "text": "Vì thuế được ghi vào giá vốn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thuế đầu ra ghi vào tài khoản 3331, trừ thuế đầu vào rồi nộp phần còn lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Một công ty tăng trưởng nhanh, có lãi nhưng dòng tiền kinh doanh âm. Nguyên nhân thường gặp nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Khấu hao quá lớn"
              },
              {
                "id": "b",
                "text": "Chủ góp thêm vốn"
              },
              {
                "id": "c",
                "text": "Tiền nằm trong hàng tồn kho và khoản khách còn nợ"
              },
              {
                "id": "d",
                "text": "Người bán cho nợ lâu hơn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Khấu hao không làm tiền ra đi, còn góp vốn và nợ người bán làm tiền tăng hoặc ở lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Hai công ty cùng ngành có biên lãi gộp 40% và 20%, nhưng ROE bằng nhau. Cách giải thích nào hợp lý?",
            "options": [
              {
                "id": "a",
                "text": "Một trong hai báo cáo chắc chắn sai"
              },
              {
                "id": "b",
                "text": "ROE không liên quan đến lợi nhuận"
              },
              {
                "id": "c",
                "text": "Công ty biên cao luôn tốt hơn"
              },
              {
                "id": "d",
                "text": "Công ty biên thấp quay vòng tài sản nhanh hơn hoặc dùng nhiều nợ hơn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "ROE là tích của biên lãi ròng, vòng quay tài sản và đòn bẩy, nên có nhiều đường đến cùng một con số.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Công ty thuê dịch vụ kế toán bên ngoài. Ai chịu trách nhiệm về số liệu trên báo cáo tài chính?",
            "options": [
              {
                "id": "a",
                "text": "Công ty, tức người đại diện theo pháp luật, vẫn chịu trách nhiệm"
              },
              {
                "id": "b",
                "text": "Chỉ đơn vị dịch vụ"
              },
              {
                "id": "c",
                "text": "Cơ quan thuế"
              },
              {
                "id": "d",
                "text": "Không ai, vì đã ký hợp đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thuê ngoài là thuê công việc, trách nhiệm pháp lý không chuyển đi theo.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao kế toán viên không nên nhận quà lớn từ nhà cung cấp của công ty mình?",
            "options": [
              {
                "id": "a",
                "text": "Vì quà phải nộp thuế GTGT"
              },
              {
                "id": "b",
                "text": "Món quà có thể làm phán đoán thiếu khách quan, hoặc khiến người khác nghi ngờ điều đó"
              },
              {
                "id": "c",
                "text": "Vì nhà cung cấp sẽ lỗ"
              },
              {
                "id": "d",
                "text": "Vì quà không ghi vào sổ được"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khách quan là một nguyên tắc đạo đức nghề nghiệp. Hãy từ chối hoặc báo cáo theo quy định công ty.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Mua hàng giá chưa thuế 60 triệu đồng, thuế GTGT 10%, phí vận chuyển chưa thuế 2 triệu. Hàng nhập kho có giá gốc bao nhiêu triệu đồng?",
            "options": [
              {
                "id": "a",
                "text": "60"
              },
              {
                "id": "b",
                "text": "62"
              },
              {
                "id": "c",
                "text": "66"
              },
              {
                "id": "d",
                "text": "68,2"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giá gốc gồm giá mua và chi phí đưa hàng về kho; thuế được khấu trừ nằm ở tài khoản 133.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Đầu tháng có 40 cái giá 200.000 đồng, nhập thêm 60 cái giá 250.000 đồng, bán 70 cái. Theo nhập trước xuất trước, hàng tồn cuối tháng trị giá bao nhiêu triệu đồng?",
            "options": [
              {
                "id": "a",
                "text": "6"
              },
              {
                "id": "b",
                "text": "6,9"
              },
              {
                "id": "c",
                "text": "7,5"
              },
              {
                "id": "d",
                "text": "15,5"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Còn 30 cái, đều thuộc lô mới: 30 × 250.000 = 7,5 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Cuối tháng cần điều chỉnh: phân bổ tiền thuê trả trước 6, lương chưa trả 9, dịch vụ đã làm chưa lập hóa đơn 20 (triệu đồng). Lợi nhuận thay đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Giảm 15"
              },
              {
                "id": "b",
                "text": "Tăng 20"
              },
              {
                "id": "c",
                "text": "Giảm 5"
              },
              {
                "id": "d",
                "text": "Tăng 5"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Doanh thu thêm 20, chi phí thêm 6 + 9 = 15, nên lợi nhuận tăng 5.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu thuần 400, giá vốn 260, chi phí bán hàng 50, chi phí quản lý 30 (triệu đồng). Biên lãi gộp và lợi nhuận hoạt động là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "35% và 60"
              },
              {
                "id": "b",
                "text": "65% và 60"
              },
              {
                "id": "c",
                "text": "35% và 140"
              },
              {
                "id": "d",
                "text": "15% và 60"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lãi gộp 140, bằng 35% doanh thu. Trừ tiếp 80 chi phí hoạt động còn 60.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Phải thu bình quân 50 triệu đồng, doanh thu bán chịu cả năm 365 triệu đồng. Trung bình bao nhiêu ngày thì thu được tiền?",
            "options": [
              {
                "id": "a",
                "text": "50"
              },
              {
                "id": "b",
                "text": "7,3"
              },
              {
                "id": "c",
                "text": "73"
              },
              {
                "id": "d",
                "text": "315"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "50 / 365 × 365 ngày = 50 ngày.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Bán xe cũ thu 200 triệu đồng tiền mặt, nhờ vậy lợi nhuận quý tăng gấp đôi. Khi đánh giá quý này, bạn nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Khen công ty tăng trưởng gấp đôi"
              },
              {
                "id": "b",
                "text": "Tách khoản lãi một lần này ra rồi so lợi nhuận từ kinh doanh chính"
              },
              {
                "id": "c",
                "text": "Bỏ qua cả báo cáo"
              },
              {
                "id": "d",
                "text": "Cộng thêm 200 vào doanh thu bán hàng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khoản bán tài sản khó lặp lại, nên không nói lên sức kiếm tiền thường xuyên.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Công ty 15 người muốn giám đốc, kho và kế toán cùng thấy một con số tồn kho. Cách tổ chức nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mỗi bộ phận giữ một bảng tính riêng"
              },
              {
                "id": "b",
                "text": "Mọi người đều được sửa mọi số"
              },
              {
                "id": "c",
                "text": "Một hệ thống chung, kho nhập phiếu, kế toán duyệt, kiểm kê định kỳ và phân quyền theo vai trò"
              },
              {
                "id": "d",
                "text": "Chỉ giám đốc được biết tồn kho"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Một nguồn số liệu, có người nhập, người duyệt và đối chiếu thực tế thì vừa nhanh vừa kiểm soát được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "acc_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Bạn phát hiện mình đã ghi nhầm một hóa đơn 40 triệu đồng ở báo cáo đã gửi cho sếp hôm qua. Cách làm nào đúng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Lặng lẽ sửa ở tháng sau"
              },
              {
                "id": "b",
                "text": "Xóa hóa đơn khỏi phần mềm"
              },
              {
                "id": "c",
                "text": "Chờ xem có ai hỏi không"
              },
              {
                "id": "d",
                "text": "Báo ngay, gửi bản sửa có nêu ảnh hưởng, ghi bút toán điều chỉnh có chứng từ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người đọc có thể đang ra quyết định dựa trên con số sai. Sửa công khai cũng để lại dấu vết kiểm tra được.",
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
      "id": "acc_ann_welcome",
      "classId": "public_lms_acctprin_076756",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Nguyên lý kế toán (076756)!",
      "content": "Khóa học có 7 chương trong 12 tuần, bám theo đề cương 076756 và cập nhật theo Thông tư 99/2025. Hãy đọc bài hướng dẫn học rồi vào Chương 1. Bảng mẫu nhật ký, bảng cân đối thử và thẻ kho nằm trong phần Tổng quan. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-27T12:00:00Z"
    }
  ]
}
ACC_SEED_JSON;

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
