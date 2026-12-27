<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "An toàn và bảo mật thương mại điện tử (076774)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/ecommerceSecurityLmsSeed.ts (9 modules, 61 published items).
 */

function ensureEcommerceSecurityFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_ecsec_076774';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['sec_i08_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'SEC_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_ecsec_076774",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "076774",
    "title": "An toàn và bảo mật thương mại điện tử (076774) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 076774 (3 tín chỉ, 10 tuần). Gồm 38 bài giảng ngắn, 38 video, 73 flashcard, 83 câu trắc nghiệm, 3 bài tập và hai tệp nhật ký mô phỏng để thực hành. Bạn theo Sen Nhỏ, một cửa hàng mỹ phẩm trực tuyến hư cấu: tính rủi ro bằng tiền, học mã cổ điển rồi AES, RSA, hàm băm, chữ ký số, luật chữ ký số, bảo vệ thanh toán và đăng nhập, sau đó tự ký tệp bằng OpenSSL, tìm dấu vết tấn công trong nhật ký và diễn tập sự cố. Mỗi bài mở bằng một câu hỏi đời thường, có phép tính làm lại được.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "SECU01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "30 giờ lý thuyết + 30 giờ thực hành + 90 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Vận dụng kiến thức cơ bản về bảo mật thông tin, mã hóa, xác thực, quản lý truy cập và các nguyên lý bảo vệ dữ liệu để phân tích các nguy cơ an ninh mạng trong môi trường kinh doanh số.",
        "CLO2 (K2): Phân tích các mối đe dọa như tấn công mạng, phần mềm độc hại, lừa đảo trực tuyến và xu hướng công nghệ bảo mật mới để đề xuất các giải pháp bảo vệ thông tin phù hợp với tiêu chuẩn quốc tế và quy định pháp luật.",
        "CLO3 (S1): Giao tiếp và phối hợp hiệu quả trong nhóm để xây dựng và triển khai các kế hoạch đảm bảo an toàn dữ liệu cho tổ chức.",
        "CLO4 (S3): Ứng dụng các công cụ và kỹ thuật bảo mật trong môi trường số để nhận diện, phòng ngừa và khắc phục các sự cố liên quan đến an toàn thông tin.",
        "CLO5 (A1): Tuân thủ pháp luật, các quy chuẩn đạo đức nghề nghiệp và thể hiện tinh thần trách nhiệm trong bảo vệ dữ liệu cá nhân và thông tin tổ chức, góp phần xây dựng môi trường kinh doanh số an toàn và đáng tin cậy."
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
          "topic": "Chương 1: Tổng quan về an toàn thông tin",
          "activity": "Trên lớp. Bài 1.1 đến 1.5. Quiz, lập nhóm và chọn vụ tấn công để phân tích."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Mã hóa đối xứng: từ mã cổ điển tới AES",
          "activity": "Trên lớp. Bài 2.1 đến 2.6. Mã hóa bằng tay theo cặp và làm quiz."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Mã hóa khóa công khai và RSA",
          "activity": "Trên lớp. Bài 3.1 đến 3.5. Quiz, thảo luận và nộp Bài tập 1 (30%)."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Hàm băm và toàn vẹn dữ liệu",
          "activity": "Trên lớp. Bài 4.1 đến 4.4. So giá trị băm của hai tệp và làm quiz."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Các lược đồ chữ ký số",
          "activity": "Trên lớp. Bài 5.1 đến 5.5. Ký và kiểm tra bằng số nhỏ, làm quiz."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Chứng thư, ứng dụng và luật chữ ký số",
          "activity": "Trên lớp. Bài 6.1 đến 6.4. Quiz và thuyết trình Bài tập 2 (20%)."
        },
        {
          "week": "Tuần 7 (15g)",
          "topic": "Chương 7: Bảo vệ hệ thống thương mại điện tử",
          "activity": "Trên lớp. Bài 7.1 đến 7.3. Tính tỷ lệ khiếu nại từ payments.csv."
        },
        {
          "week": "Tuần 8 (15g)",
          "topic": "Chương 7: Bảo vệ hệ thống thương mại điện tử",
          "activity": "Trên lớp. Bài 7.4 đến 7.5. Quiz và viết quy tắc chống lừa đảo cho Sen Nhỏ."
        },
        {
          "week": "Tuần 9 (15g)",
          "topic": "Chương 8: Thực hành, ứng phó sự cố và dự án",
          "activity": "Trên lớp. Bài 8.1 đến 8.2. Thực hành OpenSSL và đọc nhật ký."
        },
        {
          "week": "Tuần 10 (15g)",
          "topic": "Chương 8: Thực hành, ứng phó sự cố và dự án",
          "activity": "Trên lớp. Bài 8.3 đến 8.4. Diễn tập sự cố, quiz, nộp tiểu luận (50%) và làm đề tổng hợp."
        }
      ],
      "capstoneScenario": {
        "title": "Bảo vệ một cửa hàng, từ con số đầu tiên tới buổi diễn tập",
        "description": "Cả khóa, nhóm bạn làm việc như bộ phận an toàn của một cửa hàng nhỏ: phân tích một vụ tấn công có thật, khuyên chủ cửa hàng có nên ký số không, rồi viết kế hoạch an toàn có chi phí, người phụ trách và cách đo.",
        "deliverables": [
          "Hồ sơ phân tích một vụ tấn công (Tuần 3)",
          "Thuyết trình về lợi ích và rủi ro của chữ ký số (Tuần 6)",
          "Tiểu luận nhóm 3.000 đến 4.000 từ về an toàn thông tin (Tuần 10)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Nhật ký đăng nhập Sen Nhỏ (CSV)",
          "url": "https://staging-store.vneconomics.com/assets/secu01/login_log.csv",
          "category": "Dữ liệu thực hành"
        },
        {
          "name": "Dữ liệu thanh toán Sen Nhỏ (CSV)",
          "url": "https://staging-store.vneconomics.com/assets/secu01/payments.csv",
          "category": "Dữ liệu thực hành"
        },
        {
          "name": "Luật Giao dịch điện tử, văn bản hợp nhất 2026",
          "url": "https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/3/36-vbhn-vpqh.pdf",
          "category": "Luật và chính sách"
        },
        {
          "name": "Nghị định 23/2025/NĐ-CP về chữ ký điện tử",
          "url": "https://xaydungchinhsach.chinhphu.vn/nghi-dinh-so-23-2025-nd-cp-quy-dinh-ve-chu-ky-dien-tu-va-dich-vu-tin-cay-119250225073330307.htm",
          "category": "Luật và chính sách"
        },
        {
          "name": "Luật Bảo vệ dữ liệu cá nhân 91/2025/QH15",
          "url": "https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx",
          "category": "Luật và chính sách"
        },
        {
          "name": "Báo cáo DBIR 2026, Verizon (tiếng Anh)",
          "url": "https://www.verizon.com/business/resources/executivebriefs/2026-dbir-executive-summary.pdf",
          "category": "Số liệu ngành"
        },
        {
          "name": "OWASP Top 10:2025 (tiếng Anh)",
          "url": "https://owasp.org/Top10/2025/0x00_2025-Introduction/",
          "category": "Học liệu mở"
        },
        {
          "name": "Chuẩn chữ ký số FIPS 186-5, NIST (tiếng Anh)",
          "url": "https://csrc.nist.gov/news/2023/nist-releases-fips-186-5-and-sp-800-186",
          "category": "Học liệu mở"
        }
      ]
    },
    "createdAt": "2026-12-27T12:00:00Z",
    "updatedAt": "2026-12-27T12:00:00Z"
  },
  "modules": [
    {
      "id": "sec_m00",
      "classId": "public_lms_ecsec_076774",
      "title": "Tổng quan & Định hướng học tập (076774)",
      "description": "Lộ trình 10 tuần (150 giờ), giáo trình, dữ liệu Sen Nhỏ và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sec_m01",
      "classId": "public_lms_ecsec_076774",
      "title": "Chương 1: Tổng quan về an toàn thông tin",
      "description": "Tuần 1 • CLO1 đến CLO5 • Tài sản số, ba mục tiêu, các kiểu tấn công, hệ mật mã và rủi ro bằng tiền",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sec_m02",
      "classId": "public_lms_ecsec_076774",
      "title": "Chương 2: Mã hóa đối xứng: từ mã cổ điển tới AES",
      "description": "Tuần 2 • CLO1 đến CLO5 • Affine, thay thế, Vigenere, Hill, Playfair và AES",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sec_m03",
      "classId": "public_lms_ecsec_076774",
      "title": "Chương 3: Mã hóa khóa công khai và RSA",
      "description": "Tuần 3 • CLO1 đến CLO5 • Khóa công khai, RSA, cài đặt, độ an toàn, Rabin và Bài tập 1",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sec_m04",
      "classId": "public_lms_ecsec_076774",
      "title": "Chương 4: Hàm băm và toàn vẹn dữ liệu",
      "description": "Tuần 4 • CLO1 đến CLO5 • Hàm băm, MDC, SHA, HMAC và lưu mật khẩu",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sec_m05",
      "classId": "public_lms_ecsec_076774",
      "title": "Chương 5: Các lược đồ chữ ký số",
      "description": "Tuần 5 • CLO1 đến CLO5 • Chữ ký RSA, ElGamal, DSS, ECDSA, Shamir và chữ ký có nén",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sec_m06",
      "classId": "public_lms_ecsec_076774",
      "title": "Chương 6: Chứng thư, ứng dụng và luật chữ ký số",
      "description": "Tuần 6 • CLO1 đến CLO5 • PKI, ứng dụng, luật các nước, luật Việt Nam và Bài tập 2",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sec_m07",
      "classId": "public_lms_ecsec_076774",
      "title": "Chương 7: Bảo vệ hệ thống thương mại điện tử",
      "description": "Tuần 7 và 8 • CLO1 đến CLO5 • TLS, thanh toán, tường lửa, xác thực, lừa đảo và tấn công web",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sec_m08",
      "classId": "public_lms_ecsec_076774",
      "title": "Chương 8: Thực hành, ứng phó sự cố và dự án",
      "description": "Tuần 9 và 10 • CLO1 đến CLO5 • OpenSSL, đọc nhật ký, diễn tập sự cố, tiểu luận và đề tổng hợp",
      "sortOrder": 8,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i00_guide",
      "moduleId": "sec_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 10 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 076774, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **đọc được cách mật mã bảo vệ một đơn hàng, tự tay mã hóa, ký và kiểm tra một tệp, tìm ra dấu vết tấn công trong nhật ký, và viết được kế hoạch an toàn có chi phí cho một cửa hàng trực tuyến**. Toán trong khóa chỉ cần cộng, nhân, chia lấy dư; mọi ví dụ đều dùng số nhỏ để bạn tính bằng tay.\n\nKhóa học bám theo đề cương **An toàn và bảo mật thương mại điện tử (076774)** của ngành Kinh tế số, 3 tín chỉ, **150 giờ**: 30 giờ lý thuyết, 30 giờ thực hành và 90 giờ tự học, ở đây chia thành 10 tuần. Đề cương không yêu cầu môn học trước. Nếu chưa học thương mại điện tử, hãy xem trước khóa Thương mại điện tử (075450) trên cùng hệ thống.\n\n**Tài liệu theo đề cương:**\n\n- Nguyễn Văn Hùng (chủ biên), Phan Quan Việt (2019), *Giáo trình Thương mại điện tử*, NXB Tài chính, Hà Nội (giáo trình chính).\n- NIST (2022), *Assessing security and privacy controls in information systems and organizations* (SP 800-53A).\n- David Kim và Michael Solomon (2018), *Fundamentals of Information Systems Security*, Jones & Bartlett.\n- William Randolph Simpson (2016), *Enterprise Level Security*, CRC Press.\n\nBài giảng, ví dụ và câu hỏi ở đây do ban biên tập **tự soạn** từ nguồn công khai, có ghi nguồn ở từng bài, không chép từ sách. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Phần được thêm so với đề cương:** phần mô tả môn học có nhắc tới tường lửa, IDS, IPSec, SSL và SET nhưng không chương nào dạy, còn mã cổ điển không đi tới mã hiện đại. Vì vậy khóa học thêm AES, cách dùng RSA an toàn, HMAC và lưu mật khẩu; **Chương 7** về TLS, thanh toán, mạng, xác thực và tấn công web; **Chương 8** gồm bốn bài thực hành. Ba chương của đề cương trùng tên \"Hàm băm và chữ ký số\" được đặt lại tên theo nội dung. Luật và số liệu được kiểm tra đến ngày 27 tháng 12 năm 2026 và còn thay đổi, nên hãy tra lại trước khi dùng.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Trả lời câu hỏi đầu bài** trong một phút, trước khi xem gì khác.\n2. **Xem video**, ghi một điều mới và một điều muốn kiểm tra. Video do các kênh bên ngoài thực hiện, một phần bằng tiếng Anh.\n3. **Đọc bài và làm lại phép tính** bằng máy tính bỏ túi hoặc bảng tính. Đổi một con số và xem kết luận còn đứng vững không.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 10 tuần, mỗi tuần 15 giờ:** Chương 1 đến 6 mỗi chương một tuần; Chương 7 tuần 7 và 8; Chương 8 tuần 9 và 10. Bốn tuần cuối là 60 giờ thực hành của đề cương. Thảo luận ở tuần 3, thuyết trình ở tuần 6, tiểu luận ở tuần 10.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Làm việc nhóm | 30% | Bài tập 1 |\n| Thuyết trình nhóm | 20% | Bài tập 2 |\n| Tiểu luận cuối kỳ (nhóm) | 50% | Bài tập 3 |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: bài tập 60%, quiz 20% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Theo đề cương, vắng **quá 20%** số buổi thì không được dự đánh giá cuối kỳ, và môn học đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc khi thực hành\n\n- **Chỉ thử trên máy và dữ liệu của mình.** Quét, dò mật khẩu hay truy cập hệ thống người khác khi chưa được phép là vi phạm pháp luật.\n- **Không dùng mật khẩu thật** trong bài tập, và không gửi khóa bí mật cho ai, kể cả giảng viên.\n- **Số nhỏ để học, thư viện chuẩn để dùng.** Mọi ví dụ tính tay ở đây đều bẻ được trong chớp mắt.\n- **Nói rõ điều chưa biết.** Ghi điều nào đã kiểm tra, điều nào là phỏng đoán.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i00_tools",
      "moduleId": "sec_m00",
      "itemType": "ARTICLE",
      "title": "Dữ liệu Sen Nhỏ và sổ số chuẩn",
      "summary": "Hai tệp tải về được, từ điển dữ liệu, các con số để đối chiếu và bảng công thức.",
      "externalUrl": "",
      "contentText": "**Sen Nhỏ** là cửa hàng mỹ phẩm trực tuyến hư cấu dùng cho cả khóa. Mọi con số do máy tính mô phỏng hoặc do ban biên tập giả định để luyện tập, không phải của doanh nghiệp nào. Địa chỉ IP trong tệp thuộc các dải dành riêng cho tài liệu, không chỉ tới ai.\n\n## 1. Hai tệp dữ liệu\n\n| Tệp | Số dòng | Mỗi dòng là | Dùng ở bài |\n| :--- | ---: | :--- | :---: |\n| [login_log.csv](https://staging-store.vneconomics.com/assets/secu01/login_log.csv) | 4.996 | Một lượt đăng nhập, từ 9 đến 11/11/2026 | 8.2, 8.4 |\n| [payments.csv](https://staging-store.vneconomics.com/assets/secu01/payments.csv) | 2.035 | Một lần thanh toán thẻ cùng thời gian | 7.2, 8.2, 8.4 |\n\nBấm vào tên tệp để tải rồi mở bằng bảng tính. Với SQL, cài DuckDB (miễn phí) và chạy thử câu này trong thư mục chứa tệp:\n\n```sql\nSELECT three_ds, count(*) AS payments,\n       sum((result = 'approved')::int) AS approved,\n       sum(chargeback::int) AS chargebacks\nFROM 'payments.csv' GROUP BY three_ds;\n```\n\n## 2. Từ điển dữ liệu\n\n| Cột | Nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| ts | Thời điểm | 2026-11-11 02:10:00 |\n| ip | Địa chỉ mạng gửi yêu cầu | 192,0,2,11 |\n| account | Mã tài khoản, không phải tên thật | C1239 |\n| result | Kết quả: ok, fail; approved, declined | fail |\n| client | Phần mềm gửi yêu cầu | python-requests |\n| card_token | Mã thay thế thẻ | card_80743 |\n| amount | Số tiền, đồng | 420000 |\n| three_ds | Có qua 3-D Secure không | yes, no |\n| chargeback | Sau đó có bị khiếu nại hoàn tiền không | yes, no |\n\n## 3. Sổ số chuẩn\n\nĐối chiếu mọi bài làm và mọi câu trả lời của AI với các bảng này.\n\n| Đăng nhập | Số lượt | Tỷ lệ sai |\n| :--- | ---: | ---: |\n| 9/11 | 1.032 | 11,1% |\n| 10/11 | 1.062 | 10,6% |\n| 11/11 | 2.902 | 68,2% |\n| **Tổng** | **4.996** | **44,2%** |\n\n| Thanh toán | Thành công | Khiếu nại | Tỷ lệ |\n| :--- | ---: | ---: | ---: |\n| Có 3-D Secure | 1.003 | 1 | 0,10% |\n| Không có | 700 | 31 | 4,43% |\n| **Tổng** | **1.703** | **32** | **1,88%** |\n\nGiá trị khiếu nại: 28.744.000 đồng trên doanh số thẻ 724.451.000 đồng. Đợt dò mật khẩu: 40 địa chỉ IP, 1.900 lượt, 24 lần thành công. Đợt thử thẻ: 3 địa chỉ IP, 260 thẻ.\n\n**Kinh doanh của Sen Nhỏ:** 600 đơn mỗi ngày, giá trị trung bình 420 nghìn đồng, lãi gộp 30%, 48.000 hồ sơ khách, 18 nhân viên. Rủi ro lớn: tài khoản bị chiếm 104 triệu đồng mỗi năm, mã độc tống tiền 90 triệu đồng mỗi năm; ngân sách 60 triệu đồng.\n\n## 4. Bảng công thức\n\n| Tên | Công thức | Bài |\n| :--- | :--- | :---: |\n| Thiệt hại kỳ vọng mỗi năm | Thiệt hại một lần × số lần mỗi năm | 1.5 |\n| Mã affine | y = (a × x + b) mod 26 | 2.1 |\n| RSA | c = m mũ e mod n; m = c mũ d mod n | 3.2 |\n| Chữ ký RSA | S = h mũ d mod n; kiểm tra S mũ e mod n = h | 5.1 |\n| Chữ ký ElGamal | r = g mũ k mod p; s = (h - x × r) / k mod (p - 1) | 5.2 |\n| DSA và ECDSA | s = (h + x × r) / k mod q | 5.3, 5.4 |\n| Độ tin cậy của báo động | Báo đúng / (báo đúng + báo nhầm) | 7.3 |\n| Tỷ lệ khiếu nại | Số khiếu nại / giao dịch thành công | 7.2 |\n| Lợi ích ròng | Thiệt hại tránh được - chi phí biện pháp | 8.4 |\n\n**Công cụ miễn phí:** OpenSSL (có sẵn trên Linux, macOS và Git Bash của Windows), DuckDB, bảng tính bất kỳ, CyberChef trong trình duyệt. Chỉ nhập dữ liệu giả vào công cụ trực tuyến.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i00_lawdoc",
      "moduleId": "sec_m00",
      "itemType": "DOCUMENT",
      "title": "Bài đọc: Nghị định 23/2025 về chữ ký điện tử",
      "summary": "Trang giới thiệu của Chính phủ, dùng cho Chương 6 và Bài tập 2.",
      "externalUrl": "https://xaydungchinhsach.chinhphu.vn/nghi-dinh-so-23-2025-nd-cp-quy-dinh-ve-chu-ky-dien-tu-va-dich-vu-tin-cay-119250225073330307.htm",
      "contentText": "Trang [Nghị định 23/2025/NĐ-CP](https://xaydungchinhsach.chinhphu.vn/nghi-dinh-so-23-2025-nd-cp-quy-dinh-ve-chu-ky-dien-tu-va-dich-vu-tin-cay-119250225073330307.htm) của Chính phủ giới thiệu quy định về chữ ký điện tử và dịch vụ tin cậy. Khi đọc, hãy tìm ba điều: chứng thư của thuê bao dài tối đa bao lâu, dịch vụ tin cậy gồm những loại nào, và nghị định này thay văn bản nào. Nghị định đã được sửa đổi đầu năm 2026, nên hãy kiểm tra bản mới trước khi trích dẫn.",
      "config": {},
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i01_asset",
      "moduleId": "sec_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Một cửa hàng online có gì để mất?",
      "summary": "Thông tin, hệ thống thông tin, tài sản thông tin và cách lập sổ tài sản cho một cửa hàng.",
      "externalUrl": "https://www.youtube.com/watch?v=inWWhr5tnEA",
      "contentText": "> Câu hỏi của bài: **nếu sáng mai cửa hàng mất sạch máy tính, thứ gì mua lại được và thứ gì không?**\n\nHọc xong bài này, bạn phân biệt thông tin với hệ thống thông tin, liệt kê và xếp hạng tài sản thông tin của một cửa hàng online *(CLO1)*.\n\n## 1. Gặp Sen Nhỏ\n\n**Sen Nhỏ** là một cửa hàng mỹ phẩm online hư cấu với 18 nhân viên, khoảng 600 đơn mỗi ngày, mỗi đơn trung bình 420 nghìn đồng. Chủ là chị Mai, người phụ trách kỹ thuật là Khôi, người chăm sóc khách hàng là Yến. Cửa hàng bán qua trang web riêng, một ứng dụng và hai sàn. Khách trả bằng thẻ, ví hoặc chuyển khoản. Cả khóa học đi cùng ba người này, từ một mẩu giấy ghi mật khẩu tới một vụ tấn công lúc 2 giờ sáng.\n\n## 2. Thông tin và hệ thống thông tin\n\n**Thông tin** là dữ liệu đã có nghĩa với một người: \"khách C0123 hay mua serum, địa chỉ ở quận 7\". **Hệ thống thông tin** là con người, quy trình, dữ liệu, phần mềm, phần cứng và mạng cùng làm việc để thu thập, xử lý, lưu và chia sẻ thông tin đó. **An toàn thông tin** là bảo vệ cả hai trước việc bị xem trộm, sửa trộm, phá hỏng hoặc làm gián đoạn, dù do kẻ xấu, do sơ ý hay do thiên tai.\n\nĐiểm hay bị quên: con người và quy trình cũng là một phần của hệ thống. Một nhân viên đọc mã xác thực cho người lạ qua điện thoại đã mở cửa dù mọi phần mềm đều đúng.\n\n## 3. Sổ tài sản: việc đầu tiên\n\nKhông ai bảo vệ được thứ mình không biết là mình có. Khôi mất một buổi chiều để lập bảng này:\n\n| Tài sản | Ở đâu | Người giữ | Nếu mất hoặc lộ | Mức |\n| :--- | :--- | :--- | :--- | :--- |\n| 48.000 hồ sơ khách hàng | Cơ sở dữ liệu của web | Khoi | Vi phạm luật dữ liệu cá nhân, mất lòng tin | Cao |\n| Khóa kết nối cổng thanh toán | Tệp cấu hình trên máy chủ | Khoi | Kẻ xấu tạo lệnh hoàn tiền giả | Cao |\n| Tài khoản trang bán hàng trên mạng xã hội | Điện thoại của ba nhân viên | Yen | Mất kênh bán, khách bị lừa | Cao |\n| Ảnh sản phẩm | Ổ đĩa dùng chung | Yen | Chụp lại mất ba ngày | Thấp |\n\nBảng có một cột quyết định: **người giữ**. Tài sản không có tên người giữ là tài sản không ai bảo vệ.\n\n> [!EXAMPLE] Ví dụ 1: Một giờ ngừng bán đáng giá bao nhiêu?\n> **Dữ liệu:** 600 đơn mỗi ngày, mỗi đơn 420 nghìn đồng, lãi gộp 30%.\n>\n> **Tính:** doanh thu một ngày là 600 × 420 = 252.000 nghìn đồng. Mỗi giờ trung bình 252.000 / 24 = 10.500 nghìn đồng doanh thu, tức 3.150 nghìn đồng lãi gộp.\n>\n> **Rút ra:** giờ 21 giờ tối đắt hơn giờ 3 giờ sáng nhiều lần, nên hãy tính theo giờ cao điểm khi lập kế hoạch sự cố.\n\n> [!TIP] Bắt đầu từ tiền và dữ liệu khách\n> Đi theo một đơn hàng từ lúc khách bấm mua tới lúc tiền về, ghi lại mọi nơi thông tin dừng lại. Bạn sẽ có phần lớn sổ tài sản trong một giờ.\n\n> [!WARNING] Lỗi hay gặp\n> Chỉ ghi máy móc vào sổ tài sản. Máy tính mua lại được trong một ngày; danh sách khách hàng, khóa bí mật và lòng tin thì không.\n\n> Nguồn: kiến thức chung về an toàn thông tin; Sen Nhỏ và mọi số liệu của cửa hàng là giả định.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i01_cia",
      "moduleId": "sec_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Ba thuộc tính cơ bản của bảo mật thông tin",
      "summary": "Bảo mật, toàn vẹn, sẵn sàng, cùng hai thuộc tính mà giao dịch thương mại cần thêm: xác thực và chống chối bỏ.",
      "externalUrl": "https://www.youtube.com/watch?v=-9_qRQi8Ic4",
      "contentText": "> Câu hỏi của bài: **khách nói \"tôi không hề đặt đơn này\". Cửa hàng lấy gì để chứng minh?**\n\nHọc xong bài này, bạn gọi đúng tên thuộc tính bị vi phạm trong một sự cố và chọn biện pháp tương ứng *(CLO1, CLO4)*.\n\n## 1. Bộ ba C, I, A\n\n| Thuộc tính | Câu hỏi | Vi phạm ở Sen Nhỏ | Biện pháp |\n| :--- | :--- | :--- | :--- |\n| Bảo mật (Confidentiality) | Ai được xem? | Nhân viên cũ vẫn mở được danh sách khách | Phân quyền, mã hóa |\n| Toàn vẹn (Integrity) | Có bị sửa trộm không? | Số tài khoản nhận tiền trên hóa đơn bị đổi | Hàm băm, chữ ký số, nhật ký |\n| Sẵn sàng (Availability) | Cần thì có không? | Web sập đúng đêm khuyến mại | Dự phòng, sao lưu, chống quá tải |\n\nBa thuộc tính thường kéo nhau về ba phía. Bắt nhân viên nhập năm lớp mật khẩu thì rất bảo mật, nhưng đơn không ai xử lý. Để mọi người dùng chung một tài khoản thì luôn sẵn sàng, nhưng không còn gì là bí mật. Công việc của người làm an toàn là chọn điểm cân bằng cho từng tài sản.\n\n## 2. Hai thuộc tính mà mua bán cần thêm\n\n- **Tính xác thực (authenticity):** đúng là người đó, đúng là trang web đó. Khách cần biết mình đang ở trang thật của Sen Nhỏ; Sen Nhỏ cần biết người đăng nhập đúng là chủ tài khoản.\n- **Chống chối bỏ (non-repudiation):** người đã đồng ý không thể nói \"không phải tôi\". Mật khẩu không đủ làm chứng, vì cửa hàng cũng có thể tạo ra dòng nhật ký đó. Chữ ký số ở Chương 5 làm được, vì chỉ người ký giữ khóa bí mật.\n\n> [!EXAMPLE] Ví dụ 2: \"Sẵn sàng 99,9%\" nghĩa là được nghỉ bao lâu?\n> **Dữ liệu:** một năm có 365 × 24 = 8.760 giờ.\n>\n> **Tính:** mức 99,9% cho phép dừng 8,76 giờ mỗi năm; mức 99% cho phép 87,6 giờ, tức gần 4 ngày.\n>\n> **Rút ra:** hỏi nhà cung cấp hai điều: con số nào, và giờ dừng có rơi vào đêm khuyến mại không.\n\n## 3. Tập gọi tên sự cố\n\n> [!EXAMPLE] Ví dụ 3: Bốn chuyện trong một tuần\n> **Thứ Hai:** tệp Excel khách hàng gửi nhầm người. Mất tính bảo mật.\n>\n> **Thứ Ba:** giá serum bị sửa từ 390 nghìn thành 39 nghìn đồng. Mất tính toàn vẹn.\n>\n> **Thứ Năm:** có trang web giống hệt Sen Nhỏ nhận tiền của khách. Mất tính xác thực.\n>\n> **Rút ra:** thứ Sáu, web sập hai giờ là chuyện của tính sẵn sàng. Bốn sự cố cần bốn biện pháp khác nhau; một phần mềm diệt virus không giải quyết được chuyện nào.\n\n> [!TIP] Hỏi theo thứ tự\n> Với mỗi tài sản, hỏi \"lộ thì sao, sai thì sao, mất thì sao\". Câu nào làm bạn lo nhất thì bảo vệ thuộc tính đó trước.\n\n> [!WARNING] Lỗi hay gặp\n> Cho rằng mã hóa lo hết mọi thứ. Mã hóa giữ bí mật, nhưng tự nó không báo cho bạn biết dữ liệu đã bị sửa, và không cứu được dữ liệu đã bị xóa.\n\n> Nguồn: kiến thức chung về an toàn thông tin.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i01_attack",
      "moduleId": "sec_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Các hình thức tấn công",
      "summary": "Tấn công thụ động và chủ động, bốn kiểu can thiệp vào dòng thông tin, và những gì số liệu mới nhất nói về đường vào.",
      "externalUrl": "https://www.youtube.com/watch?v=NTCF0fXG8e0",
      "contentText": "> Câu hỏi của bài: **kẻ tấn công thường phá khóa hay thường được mời vào nhà?**\n\nHọc xong bài này, bạn phân loại được một vụ tấn công theo hai cách và nêu đường vào phổ biến nhất *(CLO1, CLO2)*.\n\n## 1. Bốn kiểu can thiệp\n\nHãy hình dung thông tin chảy từ khách tới cửa hàng. Kẻ xấu có bốn cách chen vào:\n\n```text\nNormal        customer -----------------> shop\nInterception  customer -------+---------> shop      (reads a copy)\n                              +--> thief\nInterruption  customer ------X            shop      (blocks)\nModification  customer ---> thief ------> shop      (changes)\nFabrication                 thief ------> shop      (invents)\n```\n\n| Kiểu | Thuộc tính bị phá | Ví dụ |\n| :--- | :--- | :--- |\n| Nghe lén | Bảo mật | Đọc trộm dữ liệu trên wifi quán cà phê |\n| Gián đoạn | Sẵn sàng | Làm ngập web bằng yêu cầu giả (DDoS) |\n| Sửa đổi | Toàn vẹn | Đổi số tài khoản nhận tiền |\n| Giả mạo | Xác thực | Trang web giả, hóa đơn chuyển khoản giả |\n\nNghe lén là **tấn công thụ động**: không để lại dấu vết, khó phát hiện, nên phải phòng bằng mã hóa. Ba kiểu còn lại là **tấn công chủ động**: khó chặn hoàn toàn, nên phải phát hiện sớm và phục hồi nhanh.\n\n## 2. Đường vào thật sự\n\nBáo cáo DBIR 2026 của Verizon xem xét hơn 31.000 sự cố, trong đó hơn 22.000 vụ lộ dữ liệu đã xác nhận ở 145 nước:\n\n| Yếu tố | Tỷ lệ số vụ | Nghĩa với cửa hàng nhỏ |\n| :--- | :--- | :--- |\n| Có yếu tố con người | 62% | Tập huấn rẻ hơn thiết bị |\n| Có mã độc tống tiền | 48% | Bản sao lưu tách rời là bắt buộc |\n| Có bên thứ ba | 48% | Hỏi về an toàn trước khi cài tiện ích |\n| Vào qua lỗ hổng chưa vá | 31% | Cập nhật trong vài ngày, không phải vài tháng |\n| Vào bằng mật khẩu bị lộ | 13% | Bật xác thực hai lớp |\n\nCác tỷ lệ không cộng thành 100%, vì một vụ có thể có nhiều yếu tố. Vậy câu trả lời là: nhiều vụ bắt đầu bằng một cánh cửa mở sẵn, do người bên trong mở hoặc do quên vá.\n\n> [!EXAMPLE] Ví dụ 4: Xác suất ít nhất một người bấm nhầm\n> **Dữ liệu:** Sen Nhỏ có 18 nhân viên. Giả sử mỗi người có 5% khả năng bấm vào một email lừa đảo khéo.\n>\n> **Tính:** cả 18 người không bấm: 0,95 mũ 18 = 39,7%. Vậy ít nhất một người bấm: 60,3%.\n>\n> **Rút ra:** đừng xây hệ thống dựa trên giả định không ai mắc lỗi. Hãy làm sao để một cú bấm nhầm không đủ gây thảm họa.\n\n## 3. Ở Việt Nam\n\nBộ Công an ghi nhận khoảng 4.200 vụ lừa đảo trực tuyến trong năm 2025. Tổng thiệt hại thì các báo dẫn khác nhau: gần 5.000 tỷ đồng theo Nhân Dân ngày 23/6/2026, khoảng 8.000 tỷ đồng theo Người Quan Sát ngày 17/10/2026. Khi hai nguồn vênh nhau như vậy, hãy nêu cả hai và nói rõ ngày, đừng chọn con số to hơn cho hấp dẫn. Nửa đầu năm 2026 có 959 vụ, giảm 56% so với cùng kỳ, thiệt hại khoảng 1.500 tỷ đồng.\n\n> [!TIP] Phân loại bằng hai câu hỏi\n> \"Kẻ xấu chỉ nhìn hay có động tay?\" và \"thuộc tính nào bị phá?\". Trả lời xong hai câu là đã biết nên phòng, nên phát hiện hay nên phục hồi.\n\n> [!WARNING] Lỗi hay gặp\n> Nghĩ \"cửa hàng mình nhỏ, ai thèm tấn công\". Phần lớn công cụ tấn công quét tự động cả mạng, không chọn theo quy mô.\n\n> Nguồn: [Verizon, DBIR 2026](https://www.verizon.com/business/resources/executivebriefs/2026-dbir-executive-summary.pdf); [Nhân Dân, 23/6/2026](https://nhandan.vn/muc-tieu-khong-chi-la-tien-post970942.html); [Người Quan Sát, 17/10/2026](https://nguoiquansat.vn/4-200-vu-lua-dao-truc-tuyen-8-000-ti-dong-boc-hoi-bo-cong-an-canh-bao-khan-322502.html); [Đại Đoàn Kết, 24/8/2026](https://daidoanket.vn/thach-thuc-trong-lua-dao-truc-tuyen.html).",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i01_crypto",
      "moduleId": "sec_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.4: Mật mã làm được gì và không làm được gì?",
      "summary": "Từ vựng cơ bản, nguyên lý Kerckhoffs, ba họ mật mã và nơi chúng xuất hiện trong một lần thanh toán.",
      "externalUrl": "https://www.youtube.com/watch?v=2aHkqB2-46k",
      "contentText": "> Câu hỏi của bài: **nếu ai cũng biết cách ổ khóa hoạt động thì cửa còn an toàn không?**\n\nHọc xong bài này, bạn dùng đúng các thuật ngữ mật mã, giải thích nguyên lý Kerckhoffs và chỉ ra ba họ mật mã trong một lần thanh toán *(CLO1)*.\n\n## 1. Tám từ cần nhớ\n\n| Từ | Nghĩa |\n| :--- | :--- |\n| Bản rõ (plaintext) | Nội dung ai cũng đọc được |\n| Bản mã (ciphertext) | Nội dung sau khi mã hóa |\n| Khóa (key) | Giá trị bí mật điều khiển việc mã hóa |\n| Mã hóa, giải mã | Từ bản rõ sang bản mã, và ngược lại |\n| Thuật toán (cipher) | Quy tắc biến đổi, công khai cho mọi người |\n| Thám mã (cryptanalysis) | Tìm bản rõ hoặc khóa khi không được trao khóa |\n| Không gian khóa | Số khóa có thể có |\n\n**Nguyên lý Kerckhoffs** (thế kỷ 19) nói: hệ thống phải an toàn ngay cả khi kẻ thù biết mọi thứ về nó, trừ khóa. Vì vậy các chuẩn như AES được công bố cho cả thế giới tìm lỗi. Một sản phẩm quảng cáo \"thuật toán riêng, tuyệt mật\" là tín hiệu đáng ngờ, không phải ưu điểm.\n\n## 2. Ba họ mật mã\n\n| Họ | Khóa | Giỏi việc gì | Chương |\n| :--- | :--- | :--- | :--- |\n| Khóa bí mật (đối xứng) | Một khóa chung cho hai bên | Mã hóa nhanh khối lượng lớn | 2 |\n| Khóa công khai (bất đối xứng) | Một cặp: công khai và bí mật | Trao khóa cho người lạ, ký số | 3, 5 |\n| Hàm băm | Không có khóa | Dấu vân tay của dữ liệu | 4 |\n\nKhi khách bấm \"Thanh toán\" ở Sen Nhỏ, cả ba họ cùng làm việc trong chưa tới một giây: khóa công khai giúp trình duyệt kiểm tra đúng trang web và thỏa thuận khóa; khóa bí mật mã hóa số thẻ trên đường đi; hàm băm phát hiện nếu một bit bị sửa.\n\n> [!EXAMPLE] Ví dụ 5: Thử hết khóa mất bao lâu?\n> **Dữ liệu:** giả sử một dàn máy thử được 1.000 tỷ khóa mỗi giây, tức 10 mũ 12.\n>\n> **Khóa 56 bit (chuẩn DES cũ):** 2 mũ 56 = 7,2 × 10 mũ 16 khóa, hết 72.000 giây, tức 20 giờ.\n>\n> **Khóa 128 bit (AES):** 2 mũ 128 = 3,4 × 10 mũ 38 khóa, hết khoảng 1,1 × 10 mũ 19 năm.\n>\n> **Rút ra:** mỗi bit thêm vào nhân đôi công sức. Với AES, kẻ xấu sẽ đi lấy trộm khóa chứ không thử khóa.\n\n## 3. Vai trò, và giới hạn\n\nMật mã cho phép hai người chưa từng gặp nhau mua bán với nhau. Không có nó thì không có thẻ online, ngân hàng số hay hợp đồng điện tử. Nhưng nó **không** chặn được: khách tự gửi mã xác thực cho kẻ lừa đảo, nhân viên có quyền xem rồi chụp màn hình, phần mềm viết lỗi, hay máy đã bị cài mã độc trước khi mã hóa. Vì vậy khóa này học mật mã ở Chương 2 đến 6, rồi học phần còn lại của bức tường ở Chương 7 và 8.\n\n> [!TIP] Khóa trước, thuật toán sau\n> Khi ai đó khoe \"chúng tôi mã hóa AES 256 bit\", hãy hỏi tiếp: \"khóa nằm ở đâu, ai lấy được, bao lâu đổi một lần?\".\n\n> [!WARNING] Lỗi hay gặp\n> Tự chế thuật toán hoặc giấu cách làm rồi coi đó là bảo mật. Mã Base64 hay viết ngược chuỗi không phải mã hóa, vì không có khóa.\n\n> Nguồn: kiến thức chung về mật mã; tốc độ thử khóa là giả định để so sánh.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i01_risk",
      "moduleId": "sec_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.5: Đặt giá cho rủi ro rồi mới mua khóa",
      "summary": "Mô hình mối đe dọa STRIDE, thiệt hại kỳ vọng mỗi năm và bốn cách xử lý rủi ro.",
      "externalUrl": "https://www.youtube.com/watch?v=Wdbw2mQCSpE",
      "contentText": "> Câu hỏi của bài: **chị Mai có 60 triệu đồng cho an toàn năm nay. Tiêu vào đâu trước?**\n\nHọc xong bài này, bạn tìm mối đe dọa một cách có hệ thống bằng STRIDE, ước thiệt hại mỗi năm và chọn cách xử lý có lý do *(CLO1, CLO2, CLO3)*.\n\n## 1. STRIDE: sáu câu hỏi để không bỏ sót\n\nVẽ đường đi của một đơn hàng, rồi ở mỗi điểm hỏi sáu câu. STRIDE là chữ đầu của sáu từ tiếng Anh:\n\n| Chữ | Mối đe dọa | Ở trang thanh toán của Sen Nhỏ |\n| :--- | :--- | :--- |\n| S | Giả danh (Spoofing) | Đăng nhập bằng mật khẩu ăn cắp |\n| T | Sửa đổi (Tampering) | Đổi giá trong yêu cầu gửi lên máy chủ |\n| R | Chối bỏ (Repudiation) | \"Tôi không đặt đơn này\" |\n| I | Lộ thông tin (Information disclosure) | Đổi số trên đường dẫn là xem được đơn của người khác |\n| D | Từ chối dịch vụ (Denial of service) | Máy tự động giữ hết hàng trong giỏ |\n| E | Leo thang quyền (Elevation of privilege) | Tài khoản khách vào được trang quản trị |\n\n## 2. Thiệt hại kỳ vọng mỗi năm\n\nNhân thiệt hại của **một lần** xảy ra với **số lần mỗi năm**. Kết quả gọi là ALE (annualized loss expectancy). Con số không chính xác tuyệt đối, nhưng buộc mọi người nói rõ giả định thay vì cãi nhau bằng cảm giác.\n\n> [!EXAMPLE] Ví dụ 6: Hai rủi ro, 60 triệu đồng\n> **Chiếm tài khoản khách:** mỗi đợt mất 26 triệu đồng, ước 4 đợt mỗi năm: 26 × 4 = 104 triệu đồng.\n>\n> **Mã độc tống tiền:** mỗi lần mất 900 triệu đồng, ước 10 năm một lần: 900 × 0,1 = 90 triệu đồng mỗi năm.\n>\n> **Biện pháp 1:** giới hạn tần suất đăng nhập và xác thực hai lớp, 30 triệu đồng mỗi năm, còn 1 đợt. Giảm 78, lợi ròng 48 triệu đồng.\n>\n> **Biện pháp 2:** sao lưu tách rời và diễn tập, 25 triệu đồng mỗi năm, thiệt hại mỗi lần còn 200 triệu đồng. Giảm 90 - 20 = 70, lợi ròng 45 triệu đồng.\n>\n> **Rút ra:** làm cả hai hết 55 triệu đồng, vừa ngân sách. Tường lửa đắt tiền để sau.\n\n## 3. Bốn cách xử lý\n\n1. **Giảm:** thêm biện pháp để ít xảy ra hơn hoặc thiệt hại nhỏ hơn.\n2. **Tránh:** thôi không làm việc sinh ra rủi ro. Sen Nhỏ không lưu số thẻ, nên không thể làm lộ số thẻ.\n3. **Chuyển:** mua bảo hiểm hoặc thuê cổng thanh toán. Tiền chuyển được, trách nhiệm trước khách thì không chuyển hết.\n4. **Chấp nhận:** ghi rõ ai chấp nhận, vì sao, và ngày xem lại. Chấp nhận mà không ghi là bỏ quên.\n\n> [!TIP] Dùng khoảng, đừng dùng một số\n> Ước ba mức: thấp, vừa, cao. Nếu kết luận không đổi ở cả ba mức thì yên tâm quyết. Nếu đổi, hãy đi tìm thêm dữ liệu về giả định đó.\n\n> [!WARNING] Lỗi hay gặp\n> Mua thiết bị trước, tìm rủi ro sau. Người bán luôn có sẵn nỗi sợ để bán kèm; bảng ALE là cách lịch sự để hỏi \"sợ này trị giá bao nhiêu?\".\n\n> Nguồn: kiến thức chung về quản lý rủi ro; mọi số tiền là giả định.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một nhân viên gửi nhầm bảng lương cho cả công ty. Thuộc tính nào bị vi phạm, đây là tấn công hay sơ ý, có phải sự cố an toàn không?\n2. Cửa hàng có 25 nhân viên, mỗi người 4% khả năng bấm nhầm. Tính xác suất ít nhất một người bấm.\n3. Một rủi ro gây mất 40 triệu đồng, xảy ra 3 lần mỗi năm. Biện pháp giá 50 triệu đồng mỗi năm giảm còn 1 lần. Có đáng làm không?\n\n> [!NOTE] Đáp án\n> Câu 1: tính bảo mật; là sơ ý, không phải tấn công, nhưng vẫn là sự cố an toàn và phải xử lý. Câu 2: 1 - 0,96 mũ 25 = 64%. Câu 3: giảm được 80 triệu đồng, trừ 50 còn lợi 30 triệu đồng, đáng làm nếu tin được con số 3 lần.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i01_fc",
      "moduleId": "sec_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Nền tảng an toàn thông tin (8 thẻ)",
      "summary": "Thuộc tính, tấn công, mật mã, rủi ro.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sec_fc01_1",
            "front": "Tính bảo mật",
            "back": "Chỉ người được phép mới xem được"
          },
          {
            "id": "sec_fc01_2",
            "front": "Tính toàn vẹn",
            "back": "Dữ liệu không bị sửa trộm"
          },
          {
            "id": "sec_fc01_3",
            "front": "Tính sẵn sàng",
            "back": "Cần thì dùng được"
          },
          {
            "id": "sec_fc01_4",
            "front": "Chống chối bỏ",
            "back": "Người đã đồng ý không thể nói \"không phải tôi\""
          },
          {
            "id": "sec_fc01_5",
            "front": "Tấn công thụ động",
            "back": "Chỉ nghe, đọc, không sửa; phòng bằng mã hóa"
          },
          {
            "id": "sec_fc01_6",
            "front": "Nguyên lý Kerckhoffs",
            "back": "Chỉ khóa cần bí mật, thuật toán thì công khai"
          },
          {
            "id": "sec_fc01_7",
            "front": "STRIDE",
            "back": "Giả danh, sửa đổi, chối bỏ, lộ tin, từ chối dịch vụ, leo thang quyền"
          },
          {
            "id": "sec_fc01_8",
            "front": "ALE",
            "back": "Thiệt hại một lần nhân số lần mỗi năm"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i01_quiz",
      "moduleId": "sec_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Nền tảng an toàn thông tin (8 câu • 15 phút)",
      "summary": "Kiểm tra ba thuộc tính, hình thức tấn công, mật mã và rủi ro.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "sec_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Ba thuộc tính cơ bản của bảo mật thông tin là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhanh, rẻ, bền"
              },
              {
                "id": "b",
                "text": "Mã hóa, băm, ký số"
              },
              {
                "id": "c",
                "text": "Bảo mật, toàn vẹn, sẵn sàng"
              },
              {
                "id": "d",
                "text": "Con người, quy trình, máy móc"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mã hóa, băm, ký số là công cụ; ba thuộc tính là điều cần đạt.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sec_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên lý Kerckhoffs nói điều gì phải được giữ bí mật?",
            "options": [
              {
                "id": "a",
                "text": "Khóa"
              },
              {
                "id": "b",
                "text": "Tên thuật toán"
              },
              {
                "id": "c",
                "text": "Mã nguồn chương trình"
              },
              {
                "id": "d",
                "text": "Độ dài bản mã"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hệ thống tốt vẫn an toàn khi đối thủ biết mọi thứ trừ khóa.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sec_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Kẻ xấu đổi số tài khoản nhận tiền trên hóa đơn gửi khách. Đây là kiểu can thiệp nào?",
            "options": [
              {
                "id": "a",
                "text": "Nghe lén, phá tính bảo mật"
              },
              {
                "id": "b",
                "text": "Sửa đổi, phá tính toàn vẹn"
              },
              {
                "id": "c",
                "text": "Gián đoạn, phá tính sẵn sàng"
              },
              {
                "id": "d",
                "text": "Tấn công thụ động"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nội dung có thật bị thay đổi trên đường đi, nên là sửa đổi và là tấn công chủ động.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sec_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nghe lén phải được phòng ngừa hơn là phát hiện?",
            "options": [
              {
                "id": "a",
                "text": "Vì nó hiếm khi xảy ra"
              },
              {
                "id": "b",
                "text": "Vì nó làm hỏng thiết bị"
              },
              {
                "id": "c",
                "text": "Vì luật không cấm"
              },
              {
                "id": "d",
                "text": "Vì nó hầu như không để lại dấu vết"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người nghe lén chỉ sao chép, dòng dữ liệu vẫn chạy bình thường, nên cách tốt nhất là mã hóa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sec_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Theo DBIR 2026, yếu tố nào có mặt trong 62% số vụ lộ dữ liệu?",
            "options": [
              {
                "id": "a",
                "text": "Máy tính lượng tử"
              },
              {
                "id": "b",
                "text": "Thiên tai"
              },
              {
                "id": "c",
                "text": "Phá được AES"
              },
              {
                "id": "d",
                "text": "Con người"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lừa đảo, dùng lại mật khẩu và thao tác sai đều thuộc yếu tố con người.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sec_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Dịch vụ cam kết sẵn sàng 99,5% trong một năm 8.760 giờ. Được phép dừng tối đa bao nhiêu giờ?",
            "options": [
              {
                "id": "a",
                "text": "4,38"
              },
              {
                "id": "b",
                "text": "8,76"
              },
              {
                "id": "c",
                "text": "43,8"
              },
              {
                "id": "d",
                "text": "438"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "8.760 × 0,5% = 43,8.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sec_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Một rủi ro gây mất 50 triệu đồng mỗi lần, 2 lần mỗi năm. Biện pháp giá 35 triệu đồng mỗi năm giảm còn 0,5 lần. Lợi ròng mỗi năm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "40 triệu đồng"
              },
              {
                "id": "b",
                "text": "75 triệu đồng"
              },
              {
                "id": "c",
                "text": "65 triệu đồng"
              },
              {
                "id": "d",
                "text": "15 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trước: 100; sau: 25; giảm 75; trừ chi phí 35 còn 40.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sec_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Thêm 10 bit vào độ dài khóa thì số khóa phải thử tăng bao nhiêu lần?",
            "options": [
              {
                "id": "a",
                "text": "10"
              },
              {
                "id": "b",
                "text": "1.024"
              },
              {
                "id": "c",
                "text": "20"
              },
              {
                "id": "d",
                "text": "100"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mỗi bit nhân đôi số khóa: 2 mũ 10 = 1.024.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i02_affine",
      "moduleId": "sec_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Mã dịch chuyển và mã Affine",
      "summary": "Mã hóa bằng phép cộng rồi bằng phép nhân và cộng, số học mod 26 và vì sao 25 khóa là quá ít.",
      "externalUrl": "https://www.youtube.com/watch?v=2qwCC8jX6S8",
      "contentText": "> Câu hỏi của bài: **chiếc đồng hồ 12 giờ dạy ta điều gì về mật mã?**\n\nHọc xong bài này, bạn mã hóa và giải mã bằng mã dịch chuyển và mã Affine, tính nghịch đảo mod 26 và chỉ ra điểm yếu *(CLO1)*.\n\n## 1. Vì sao còn học mật mã cổ điển?\n\nCác mã trong năm bài đầu của chương này **không còn an toàn**; máy tính phá chúng trong tích tắc. Ta học vì mỗi mã dạy một bài học mà AES vẫn dùng: thay thế, hoán vị, khóa dài, trộn nhiều ký tự. Tên chương trong đề cương là \"khóa bí mật\" vì người gửi và người nhận dùng chung một khóa.\n\nQuy ước chung: đánh số chữ cái A = 0, B = 1, tới Z = 25. \"Mod 26\" là phần dư khi chia cho 26, giống kim đồng hồ: quá 25 thì quay về 0.\n\n## 2. Mã dịch chuyển\n\nChọn khóa k. Mã hóa: C = (P + k) mod 26. Giải mã: P = (C - k) mod 26. Khi k = 3, đó là mã Caesar. Từ LOTUS với k = 3 thành ORWXV: L (11) thành O (14), O (14) thành R (17), và cứ thế.\n\nChỉ có 25 khóa có ích. Kẻ xấu thử hết trong vài phút bằng tay.\n\n## 3. Mã Affine: thêm phép nhân\n\nKhóa là cặp (a; b). Mã hóa: C = (a × P + b) mod 26. Để giải mã phải \"chia\" cho a, tức nhân với **nghịch đảo** của a: số mà nhân với a rồi lấy mod 26 thì được 1. Nghịch đảo chỉ tồn tại khi a không có ước chung với 26, nên a chỉ có 12 giá trị: 1, 3, 5, 7, 9, 11, 15, 17, 19, 21, 23, 25.\n\n> [!EXAMPLE] Ví dụ 1: Mã hóa chữ SHOP với khóa (5; 8)\n> **Đổi ra số:** S, H, O, P = 18, 7, 14, 15.\n>\n> **Tính 5 × P + 8:** 98, 43, 78, 83; lấy mod 26 được 20, 17, 0, 5, tức URAF.\n>\n> **Giải mã:** nghịch đảo của 5 là 21, vì 5 × 21 = 105 = 4 × 26 + 1. Chữ U (20): 21 × (20 - 8) = 252, 252 mod 26 = 18, đúng là S.\n>\n> **Rút ra:** số khóa là 12 × 26 = 312. Nhiều hơn 25, nhưng máy tính thử hết trong chưa tới một phần nghìn giây.\n\n## 4. Phá mã Affine bằng hai chữ cái\n\nMã Affine còn yếu hơn con số 312. Nếu đoán được hai cặp chữ (chẳng hạn chữ hay gặp nhất trong bản mã ứng với E), ta có hai phương trình bậc nhất với hai ẩn a, b, và giải ra ngay. Bài học: **một công thức tuyến tính quá đơn giản thì không giấu được gì**. AES vì thế có một bước cố tình phi tuyến.\n\n> [!TIP] Tìm nghịch đảo không cần mẹo\n> Trong Python, gõ pow(5, -1, 26) là ra 21. Làm tay thì viết các số 27, 53, 79, 105 (cộng dần 26 vào 1) tới khi gặp số chia hết cho a.\n\n> [!WARNING] Lỗi hay gặp\n> Chọn a = 2 hoặc a = 13. Khi đó hai chữ khác nhau ra cùng một chữ mã, và không ai giải mã được nữa, kể cả bạn.\n\n> Nguồn: kiến thức chung về mật mã cổ điển; ví dụ đã chạy lại bằng Python 3.13.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i02_subst",
      "moduleId": "sec_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Mã thay thế và mã hoán vị",
      "summary": "26 giai thừa khóa mà vẫn bị phá bằng cách đếm chữ, và cách xáo vị trí theo cột.",
      "externalUrl": "https://www.youtube.com/watch?v=gCWljzTavlo",
      "contentText": "> Câu hỏi của bài: **một mã có số khóa nhiều hơn số hạt cát trên Trái Đất, sao học sinh vẫn phá được trong một buổi chiều?**\n\nHọc xong bài này, bạn thực hiện được mã thay thế, mã hoán vị theo cột và giải thích phép phân tích tần suất *(CLO1, CLO2)*.\n\n## 1. Mã thay thế\n\nKhóa là một bảng chữ cái đã xáo trộn: A thành Q, B thành M, vân vân. Có 26 × 25 × 24 × ... × 1 = 26! cách xáo, khoảng 4 × 10 mũ 26. Thử hết là bất khả thi với mọi máy tính ngày nay.\n\nNhưng mỗi chữ luôn đổi thành **cùng một** chữ, nên thói quen của ngôn ngữ vẫn lộ ra. Trong tiếng Anh, E chiếm khoảng 12,7% số chữ, T khoảng 9,1%, còn Z chưa tới 0,1%. Kẻ thám mã đếm chữ trong bản mã, ghép chữ hay gặp nhất với E, rồi lần theo các từ ngắn. Cách này gọi là **phân tích tần suất**, do học giả Ả Rập Al-Kindi mô tả từ thế kỷ 9.\n\n> [!EXAMPLE] Ví dụ 2: Đếm chữ trong một bản mã\n> **Dữ liệu:** bản mã dài 400 chữ. Chữ X xuất hiện 52 lần, chữ G 36 lần, chữ J 1 lần.\n>\n> **Tính:** X chiếm 52 / 400 = 13%, G chiếm 36 / 400 = 9%, J chiếm 1 / 400 = 0,25%.\n>\n> **Rút ra:** thử X là E và G là T trước. Mỗi chữ đoán đúng thu hẹp các chữ còn lại; số 26! không giúp được gì.\n\n## 2. Mã hoán vị\n\nMã thay thế đổi chữ, giữ chỗ. **Mã hoán vị** giữ chữ, đổi chỗ. Viết bản rõ thành các hàng có độ dài bằng khóa, rồi đọc theo cột, thứ tự cột do khóa quyết định:\n\n```text\nPlaintext  MOVE STOCK TODAY      key  4 2 1 3\nRows                                  M O V E\n                                      S T O C\n                                      K T O D\n                                      A Y X X   (X fills the gap)\nRead column 1, 2, 3, 4                VOOX OTTY ECDX MSKA\n```\n\nDấu hiệu nhận ra: tần suất chữ trong bản mã giống hệt ngôn ngữ thường (trừ vài chữ X thêm vào), vì không chữ nào bị thay.\n\n## 3. Ghép hai ý tưởng\n\nThay thế tạo ra **sự rối** (confusion): khó thấy khóa liên hệ thế nào với bản mã. Hoán vị tạo ra **sự khuếch tán** (diffusion): dấu vết của một chữ rải ra nhiều chỗ. Claude Shannon chỉ ra năm 1949 rằng một mã mạnh cần cả hai, lặp nhiều vòng. AES là đúng công thức đó với 10 vòng trở lên.\n\n> [!TIP] Nhận dạng mã trong một phút\n> Đếm chữ. Tần suất giống tiếng Anh thì là hoán vị. Có đỉnh cao nhưng ở chữ lạ thì là thay thế. Phẳng đều thì là Vigenere hoặc mã hiện đại.\n\n> [!WARNING] Lỗi hay gặp\n> Tin rằng \"nhiều khóa\" đồng nghĩa với \"an toàn\". Không gian khóa lớn là điều kiện cần, chưa đủ: phải không còn đường tắt nào nhanh hơn thử hết khóa.\n\n> Nguồn: kiến thức chung về mật mã cổ điển; tần suất chữ tiếng Anh là số làm tròn thường dùng trong giáo trình.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i02_vigenere",
      "moduleId": "sec_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Mã Vigenere: đổi khóa theo từng chữ",
      "summary": "Khóa là một từ, vì sao tần suất bị san phẳng, và cách tìm lại độ dài khóa.",
      "externalUrl": "https://www.youtube.com/watch?v=QgHnr8-h0xI",
      "contentText": "> Câu hỏi của bài: **làm sao để cùng một chữ E lại thành năm chữ khác nhau?**\n\nHọc xong bài này, bạn mã hóa và giải mã Vigenere, giải thích vì sao nó chống được đếm chữ và điều gì khiến nó thua *(CLO1)*.\n\n## 1. Khóa là một từ\n\nViết khóa lặp lại dưới bản rõ. Mỗi chữ của khóa là một độ dịch riêng: C = (P + K) mod 26, trong đó K là chữ khóa đứng ngay dưới. Đó là nhiều mã dịch chuyển xen kẽ nhau.\n\n```text\nPlain    S  E  N  D  M  O  N  E  Y  N  O  W\n         18 4  13 3  12 14 13 4  24 13 14 22\nKey      L  O  T  U  S  L  O  T  U  S  L  O\n         11 14 19 20 18 11 14 19 20 18 11 14\nSum      29 18 32 23 30 25 27 23 44 31 25 36\nMod 26   3  18 6  23 4  25 1  23 18 5  25 10\nCipher   D  S  G  X  E  Z  B  X  S  F  Z  K\n```\n\nHai chữ E của bản rõ (vị trí 2 và 8) thành S và X. Ngược lại, hai chữ Z trong bản mã đều đến từ chữ O, vì cả hai rơi vào chữ khóa L. Dấu vết vẫn còn, chỉ khó thấy hơn.\n\n> [!EXAMPLE] Ví dụ 3: Giải mã hai chữ\n> **Chữ thứ nhất:** D (3), khóa L (11): 3 - 11 = -8, cộng 26 được 18, là S.\n>\n> **Chữ thứ năm:** E (4), khóa S (18): 4 - 18 = -14, cộng 26 được 12, là M.\n>\n> **Rút ra:** người có khóa làm phép trừ là xong. Số khóa dài 5 chữ là 26 mũ 5 = 11.881.376, nhiều với người, ít với máy.\n\n## 2. Vì sao \"không thể phá\" lại bị phá\n\nVigenere từng được gọi là \"mã không thể phá\" suốt gần ba thế kỷ. Điểm yếu là khóa **lặp lại**. Nếu một cụm chữ hay gặp rơi đúng vào cùng một đoạn khóa hai lần, bản mã cũng lặp hai lần. Khoảng cách giữa hai lần lặp chia hết cho độ dài khóa. Phương pháp Kasiski (1863) làm như sau:\n\n1. Tìm các cụm ba chữ lặp lại trong bản mã và đo khoảng cách.\n2. Lấy ước chung của các khoảng cách để đoán độ dài khóa.\n3. Tách bản mã thành từng cột. Mỗi cột là một mã dịch chuyển đơn giản: đếm chữ là ra.\n\n> [!EXAMPLE] Ví dụ 4: Đoán độ dài khóa\n> **Dữ liệu:** ba cụm lặp cách nhau 45, 60 và 75 chữ.\n>\n> **Tính:** ước chung lớn nhất của 45, 60, 75 là 15. Vậy độ dài khóa là 3, 5 hoặc 15.\n>\n> **Rút ra:** thử 5 trước: tách bản mã làm 5 cột, nếu mỗi cột có đỉnh rõ như tiếng Anh thì đoán đúng.\n\n## 3. Nếu khóa không bao giờ lặp?\n\nKhóa ngẫu nhiên thật sự, dài bằng bản tin và chỉ dùng một lần thì mã trở nên **không thể phá**, kể cả với máy tính vô hạn. Đó là mã sổ một lần (one-time pad). Nhưng muốn gửi 1 GB thì phải trao trước 1 GB khóa. Toàn bộ mật mã hiện đại là cách sống chung với sự thật đó: dùng một khóa ngắn để sinh ra dòng khóa dài trông như ngẫu nhiên.\n\n> [!TIP] Khóa là câu, không phải từ\n> Bài học của Vigenere vẫn đúng với mật khẩu: dài quan trọng hơn cầu kỳ. Bốn từ ngẫu nhiên khó đoán hơn một từ có ký tự lạ.\n\n> [!WARNING] Lỗi hay gặp\n> Dùng lại dòng khóa cho hai bản tin. Trừ hai bản mã cho nhau là khóa biến mất, chỉ còn hiệu của hai bản rõ. Lỗi này phá được cả những mã hiện đại.\n\n> Nguồn: kiến thức chung về mật mã cổ điển; ví dụ đã chạy lại bằng Python 3.13.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i02_hill",
      "moduleId": "sec_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Mã Hill: mã hóa bằng ma trận",
      "summary": "Mã hóa từng cặp chữ, ma trận nghịch đảo mod 26 và điểm yếu khi biết trước bản rõ.",
      "externalUrl": "https://www.youtube.com/watch?v=-EQ8UomTrAQ",
      "contentText": "> Câu hỏi của bài: **nếu mỗi chữ mã phụ thuộc vào hai chữ gốc thì đếm chữ còn tác dụng không?**\n\nHọc xong bài này, bạn mã hóa và giải mã Hill cỡ 2 × 2 bằng tay, kiểm tra được một ma trận có dùng làm khóa được không *(CLO1)*.\n\n## 1. Mã hóa theo khối\n\nLester Hill (1929) đề nghị mã hóa **từng khối chữ** thay vì từng chữ. Với khối 2 chữ, khóa là ma trận K cỡ 2 × 2. Mỗi cặp số được nhân với K rồi lấy mod 26. Đây là lần đầu đại số tuyến tính bước vào mật mã, và là tổ tiên của các mã khối ngày nay.\n\n```text\nK = | 3  3 |      C1 = (3*P1 + 3*P2) mod 26\n    | 2  5 |      C2 = (2*P1 + 5*P2) mod 26\n```\n\n> [!EXAMPLE] Ví dụ 5: Mã hóa SHOP\n> **Cặp SH = (18; 7):** 3 × 18 + 3 × 7 = 75, 75 mod 26 = 23 (X); 2 × 18 + 5 × 7 = 71, 71 mod 26 = 19 (T).\n>\n> **Cặp OP = (14; 15):** 3 × 14 + 3 × 15 = 87, 87 mod 26 = 9 (J); 2 × 14 + 5 × 15 = 103, 103 mod 26 = 25 (Z).\n>\n> **Rút ra:** SHOP thành XTJZ. Đổi một chữ trong cặp thì cả hai chữ mã đều đổi; đó là sự khuếch tán.\n\n## 2. Giải mã: cần ma trận nghịch đảo\n\nQuy trình ba bước:\n\n1. **Định thức:** 3 × 5 - 3 × 2 = 9. Khóa dùng được chỉ khi định thức không có ước chung với 26.\n2. **Nghịch đảo của 9 mod 26** là 3, vì 9 × 3 = 27.\n3. **Đổi chỗ đường chéo, đổi dấu hai số còn lại, nhân với 3**, rồi lấy mod 26:\n\n```text\nK inverse = 3 * |  5 -3 | mod 26 = | 15 17 |\n                | -2  3 |          | 20  9 |\nCheck X T = (23, 19):\n  15*23 + 17*19 = 668  mod 26 = 18  (S)\n  20*23 +  9*19 = 631  mod 26 =  7  (H)\n```\n\n## 3. Điểm yếu chí mạng\n\nĐếm từng chữ không còn tác dụng, đếm cặp chữ thì khó hơn nhiều. Nhưng Hill hoàn toàn **tuyến tính**. Kẻ xấu biết trước hai cặp bản rõ và bản mã, ví dụ đoán thư luôn mở đầu bằng \"DEAR\", là lập được hệ phương trình và tính ra K. Tấn công này gọi là **biết trước bản rõ** (known-plaintext). Mã hiện đại phải đứng vững ngay cả khi kẻ xấu có hàng tỷ cặp như thế.\n\n> [!TIP] Kiểm tra khóa trước khi mã hóa\n> Tính định thức trước tiên. Nếu nó chẵn hoặc chia hết cho 13 thì bỏ ma trận đó, vì sẽ không giải mã được.\n\n> [!WARNING] Lỗi hay gặp\n> Nhân sai chiều. Khóa này nhân K với **cột** (P1; P2). Một số sách nhân **hàng** với K và ra kết quả khác. Hãy ghi rõ quy ước trong bài làm.\n\n> Nguồn: kiến thức chung về mật mã cổ điển; ví dụ đã chạy lại bằng Python 3.13.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i02_playfair",
      "moduleId": "sec_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Mã Playfair: bảng 5 × 5",
      "summary": "Dựng bảng từ khóa, ba quy tắc cho từng cặp chữ và so sánh các mã cổ điển.",
      "externalUrl": "https://www.youtube.com/watch?v=UURjVI5cw4g",
      "contentText": "> Câu hỏi của bài: **người lính ở chiến hào, không máy móc, mã hóa một bản tin trong hai phút bằng cách nào?**\n\nHọc xong bài này, bạn dựng được bảng Playfair, mã hóa một câu ngắn và so sánh bảy mã cổ điển đã học *(CLO1, CLO4)*.\n\n## 1. Dựng bảng\n\nViết từ khóa vào bảng 5 × 5, bỏ chữ trùng, rồi điền nốt bảng chữ cái. I và J dùng chung một ô để đủ 25 ô. Với khóa LOTUS:\n\n```text\nL O T U S\nA B C D E\nF G H I K        (I and J share one cell)\nM N P Q R\nV W X Y Z\n```\n\n## 2. Ba quy tắc cho từng cặp\n\nChia bản rõ thành cặp. Hai chữ giống nhau trong một cặp thì chèn X vào giữa; thừa một chữ thì thêm X ở cuối.\n\n1. **Cùng hàng:** lấy chữ bên phải mỗi chữ, hết hàng thì vòng về đầu.\n2. **Cùng cột:** lấy chữ ngay dưới, hết cột thì vòng lên đầu.\n3. **Khác hàng, khác cột:** hai chữ là hai góc của một hình chữ nhật; lấy hai góc còn lại, mỗi chữ giữ nguyên hàng của mình.\n\n> [!EXAMPLE] Ví dụ 6: Mã hóa PAY SHOP\n> **Chia cặp:** PA, YS, HO, PX (thêm X vì thừa một chữ).\n>\n> **Hình chữ nhật:** PA thành MC, YS thành ZU, HO thành GT.\n>\n> **Cùng cột:** PX thành XT, vì dưới P là X, dưới X vòng lên T.\n>\n> **Rút ra:** bản mã là MCZUGTXT. Người nhận làm ngược lại: sang trái thay vì sang phải, lên thay vì xuống; quy tắc hình chữ nhật giữ nguyên.\n\nPlayfair được quân Anh dùng từ cuối thế kỷ 19 tới Thế chiến thứ nhất. Có 25 × 24 = 600 cặp chữ khác nhau nên đếm khó hơn, nhưng với vài trăm chữ bản mã, một người kiên nhẫn vẫn phá được.\n\n## 3. So sánh các mã cổ điển\n\n| Mã | Số khóa | Bị phá bằng | Bài học còn dùng |\n| :--- | ---: | :--- | :--- |\n| Dịch chuyển | 25 | Thử hết khóa | Khóa phải đủ nhiều |\n| Affine | 312 | Hai phương trình | Tránh công thức tuyến tính |\n| Thay thế | 26! | Đếm chữ | Khóa nhiều chưa đủ |\n| Vigenere | 26 mũ n | Khóa lặp lại | Không dùng lại dòng khóa |\n| Hill | Rất lớn | Biết trước bản rõ | Trộn cả khối |\n| Playfair | Rất lớn | Đếm cặp chữ | Khối lớn thì khó đếm hơn |\n\n> [!TIP] Làm tay trước, kiểm bằng máy sau\n> Làm một từ bốn chữ bằng tay cho mỗi mã, rồi kiểm bằng CrypTool-Online hoặc vài dòng Python. Sai ở đâu, bạn hiểu ở đó.\n\n> [!WARNING] Lỗi hay gặp\n> Quên tách cặp trùng. Từ CALL phải chia thành CA, LX, L..., không phải CA, LL; bảng không có quy tắc cho hai chữ giống nhau.\n\n> Nguồn: kiến thức chung về mật mã cổ điển; ví dụ đã chạy lại bằng Python 3.13.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i02_aes",
      "moduleId": "sec_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.6: Từ cổ điển tới AES",
      "summary": "AES làm gì trong mỗi vòng, vì sao chế độ hoạt động quan trọng không kém thuật toán, và GCM phát hiện sửa trộm ra sao.",
      "externalUrl": "https://www.youtube.com/watch?v=Rk0NIQfEXBA",
      "contentText": "> Câu hỏi của bài: **cùng dùng AES, vì sao một cửa hàng an toàn còn cửa hàng kia vẫn lộ?**\n\nHọc xong bài này, bạn mô tả AES ở mức khối và vòng, phân biệt ECB, CTR, GCM và chọn cấu hình đúng *(CLO1, CLO2, CLO4)*.\n\nĐề cương dừng ở mật mã cổ điển. Bài này được thêm vào, vì mọi giao dịch online bạn làm hôm nay đều dùng một mã khóa bí mật hiện đại, thường là AES.\n\n## 1. AES trong một phút\n\nAES (chuẩn của NIST từ năm 2001) mã hóa khối **128 bit**, tức 16 byte, với khóa 128, 192 hoặc 256 bit, qua 10, 12 hoặc 14 vòng. Mỗi vòng có bốn bước, và bạn đã gặp ý tưởng của cả bốn:\n\n| Bước | Làm gì | Họ hàng cổ điển |\n| :--- | :--- | :--- |\n| SubBytes | Thay từng byte theo bảng phi tuyến | Mã thay thế |\n| ShiftRows | Dịch vòng các hàng | Mã hoán vị |\n| MixColumns | Nhân mỗi cột với một ma trận | Hill |\n| AddRoundKey | Trộn khóa của vòng | Vigenere |\n\n> [!EXAMPLE] Ví dụ 7: Đổi một chữ số, bản mã đổi bao nhiêu?\n> **Thử nghiệm:** mã hóa hai lệnh chỉ khác một chữ số, \"PAY 00100000 VND\" và \"PAY 00100001 VND\", bằng cùng một khóa AES 128 bit.\n>\n> **Kết quả:** hai bản mã khác nhau 65 trong 128 bit, tức 50,8%.\n>\n> **Rút ra:** đây là hiệu ứng tuyết lở: mỗi bit bản mã trông như tung đồng xu. Đếm tần suất không còn gì để đếm.\n\n## 2. Chế độ hoạt động: nơi hay sai nhất\n\nAES chỉ mã hóa 16 byte. Dữ liệu dài hơn cần một **chế độ hoạt động** để nối các khối.\n\n- **ECB** mã hóa từng khối riêng. Hai khối giống nhau ra hai bản mã giống nhau, nên hình dạng dữ liệu vẫn lộ. Đừng dùng.\n- **CTR** biến AES thành máy sinh dòng khóa. Nhanh, không lộ hình dạng, nhưng kẻ xấu sửa được bản mã mà người nhận không biết.\n- **GCM** là CTR cộng một thẻ xác thực 16 byte. Sửa một bit là giải mã báo lỗi. Đây là lựa chọn mặc định của TLS hiện nay.\n\n```text\nECB   block 1 \"PAY 00100000 VND\"  d487cec3d052247e58e0be1d95c19da8\n      block 2 \"PAY 00100000 VND\"  d487cec3d052247e58e0be1d95c19da8\nCTR   attacker flips 1 byte of the ciphertext, without the key\n      sent \"PAY 100000 VND\"   received \"PAY 900000 VND\"\nGCM   same attack             decryption stops: InvalidTag\n```\n\nBa kết quả trên lấy từ một lần chạy thật bằng thư viện cryptography của Python. Dòng CTR đáng sợ nhất: **mã hóa mà không xác thực thì 100 nghìn có thể thành 900 nghìn**.\n\n## 3. Cấu hình cho Sen Nhỏ\n\n1. Dùng AES-256-GCM hoặc ChaCha20-Poly1305 qua một thư viện phổ biến.\n2. Số dùng một lần (nonce) phải khác nhau cho mỗi lần mã hóa với cùng khóa. Trùng nonce trong GCM là mất an toàn.\n3. Khóa nằm ngoài mã nguồn, trong kho quản lý khóa, có người giữ và lịch đổi.\n\n> [!TIP] Ba câu hỏi cho đội kỹ thuật\n> \"Chế độ nào?\", \"nonce sinh ra thế nào?\", \"khóa để đâu?\". Người không lập trình vẫn hỏi được, và câu trả lời ấp úng là đủ biết cần xem lại.\n\n> [!WARNING] Lỗi hay gặp\n> Chép đoạn mã mẫu trên mạng có chữ ECB, hoặc có khóa ghi thẳng trong chương trình. Đoạn mã đó chạy được, và chính vì chạy được nên không ai xem lại.\n\n> Nguồn: kiến thức chung về AES và chế độ hoạt động; kết quả chạy ngày 27/12/2026.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Mã hóa từ SALE bằng mã Affine với khóa (7; 3).\n2. Ma trận có hàng một là 4, 3 và hàng hai là 2, 5 có dùng làm khóa Hill được không?\n3. Mã hóa từ LOTUS bằng Vigenere với khóa SEN.\n\n> [!NOTE] Đáp án\n> Câu 1: 25, 3, 2, 5, tức ZDCF. Câu 2: định thức 14 là số chẵn, có ước chung 2 với 26, nên không dùng được. Câu 3: 3, 18, 6, 12, 22, tức DSGMW.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i02_fc",
      "moduleId": "sec_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Mật mã khóa bí mật (9 thẻ)",
      "summary": "Mã cổ điển, AES và chế độ hoạt động.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sec_fc02_1",
            "front": "Mã dịch chuyển",
            "back": "C = (P + k) mod 26"
          },
          {
            "id": "sec_fc02_2",
            "front": "Mã Affine",
            "back": "C = (a × P + b) mod 26"
          },
          {
            "id": "sec_fc02_3",
            "front": "Nghịch đảo mod 26",
            "back": "Số nhân với a thì dư 1; chỉ có khi a không chung ước với 26"
          },
          {
            "id": "sec_fc02_4",
            "front": "Phân tích tần suất",
            "back": "Đếm chữ để phá mã thay thế"
          },
          {
            "id": "sec_fc02_5",
            "front": "Phương pháp Kasiski",
            "back": "Tìm độ dài khóa Vigenere từ khoảng cách các cụm lặp"
          },
          {
            "id": "sec_fc02_6",
            "front": "Mã Hill",
            "back": "Nhân từng khối chữ với ma trận, mod 26"
          },
          {
            "id": "sec_fc02_7",
            "front": "Rối và khuếch tán",
            "back": "Giấu quan hệ với khóa; rải dấu vết của mỗi chữ"
          },
          {
            "id": "sec_fc02_8",
            "front": "ECB",
            "back": "Khối giống nhau ra bản mã giống nhau; không dùng"
          },
          {
            "id": "sec_fc02_9",
            "front": "GCM",
            "back": "Mã hóa kèm thẻ xác thực, phát hiện sửa trộm"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i02_quiz",
      "moduleId": "sec_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Mật mã khóa bí mật (8 câu • 18 phút)",
      "summary": "Kiểm tra mã dịch chuyển, Affine, thay thế, Vigenere, Hill, Playfair và AES.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "sec_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Mật mã khóa bí mật có đặc điểm gì?",
            "options": [
              {
                "id": "a",
                "text": "Khóa được đăng công khai"
              },
              {
                "id": "b",
                "text": "Không cần khóa"
              },
              {
                "id": "c",
                "text": "Người gửi và người nhận dùng chung một khóa"
              },
              {
                "id": "d",
                "text": "Mỗi người có một cặp khóa"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vì thế nó còn gọi là mật mã đối xứng; cặp khóa là của mật mã khóa công khai.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sec_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Mã nào giữ nguyên các chữ và chỉ đổi vị trí?",
            "options": [
              {
                "id": "a",
                "text": "Mã hoán vị"
              },
              {
                "id": "b",
                "text": "Mã Affine"
              },
              {
                "id": "c",
                "text": "Mã Vigenere"
              },
              {
                "id": "d",
                "text": "Mã thay thế"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì chữ giữ nguyên, tần suất chữ của bản mã giống ngôn ngữ thường.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sec_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao mã thay thế bị phá dù có 26! khóa?",
            "options": [
              {
                "id": "a",
                "text": "Vì máy tính thử hết được 26! khóa"
              },
              {
                "id": "b",
                "text": "Vì tần suất chữ của ngôn ngữ vẫn còn trong bản mã"
              },
              {
                "id": "c",
                "text": "Vì khóa quá ngắn để nhớ"
              },
              {
                "id": "d",
                "text": "Vì bản mã dài hơn bản rõ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phân tích tần suất là đường tắt, không cần thử khóa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sec_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Khóa Affine nào không dùng được?",
            "options": [
              {
                "id": "a",
                "text": "(3; 7)"
              },
              {
                "id": "b",
                "text": "(25; 1)"
              },
              {
                "id": "c",
                "text": "(11; 0)"
              },
              {
                "id": "d",
                "text": "(4; 9)"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Số 4 có ước chung 2 với 26 nên không có nghịch đảo và không giải mã được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sec_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Hệ thống mã hóa dữ liệu thẻ bằng AES-ECB. Nên khuyên gì?",
            "options": [
              {
                "id": "a",
                "text": "Giữ nguyên vì AES chưa bị phá"
              },
              {
                "id": "b",
                "text": "Chuyển sang mã Hill"
              },
              {
                "id": "c",
                "text": "Mã hóa ECB hai lần"
              },
              {
                "id": "d",
                "text": "Chuyển sang AES-GCM với nonce không lặp"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "ECB làm lộ các khối trùng nhau; GCM che hình dạng dữ liệu và phát hiện sửa trộm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sec_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Mã hóa chữ T (19) bằng Affine với khóa (3; 10). Kết quả là số nào?",
            "options": [
              {
                "id": "a",
                "text": "3"
              },
              {
                "id": "b",
                "text": "67"
              },
              {
                "id": "c",
                "text": "15"
              },
              {
                "id": "d",
                "text": "9"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "3 × 19 + 10 = 67; 67 - 2 × 26 = 15, là chữ P.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sec_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Khóa Hill có hàng một là 3, 3 và hàng hai là 2, 5. Cặp (1; 2) thành cặp nào?",
            "options": [
              {
                "id": "a",
                "text": "(9; 12)"
              },
              {
                "id": "b",
                "text": "(7; 13)"
              },
              {
                "id": "c",
                "text": "(9; 10)"
              },
              {
                "id": "d",
                "text": "(3; 10)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "3 × 1 + 3 × 2 = 9; 2 × 1 + 5 × 2 = 12.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sec_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Trong bản mã Vigenere, các cụm lặp cách nhau 24, 36 và 60 chữ. Độ dài khóa nào phù hợp?",
            "options": [
              {
                "id": "a",
                "text": "5"
              },
              {
                "id": "b",
                "text": "6"
              },
              {
                "id": "c",
                "text": "7"
              },
              {
                "id": "d",
                "text": "8"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Độ dài khóa phải là ước chung; ước chung lớn nhất là 12, và 6 là ước của 12.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i03_idea",
      "moduleId": "sec_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Ý tưởng khóa công khai và trao đổi khóa",
      "summary": "Bài toán phân phối khóa, Diffie–Hellman làm bằng số nhỏ, và vì sao thực tế luôn dùng cả hai loại khóa.",
      "externalUrl": "https://www.youtube.com/watch?v=GSIDS_lvRv4",
      "contentText": "> Câu hỏi của bài: **hai người chưa từng gặp, nói chuyện giữa chợ, làm sao có được một bí mật chung?**\n\nHọc xong bài này, bạn giải thích vì sao cần khóa công khai, tính được số khóa cần quản lý và một lần trao đổi Diffie–Hellman *(CLO1)*.\n\n## 1. Bài toán phân phối khóa\n\nVới khóa bí mật, mỗi cặp người cần một khóa riêng, và khóa đó phải được trao trước qua một đường an toàn. Với n người, số khóa là n × (n - 1) / 2.\n\n> [!EXAMPLE] Ví dụ 1: Bao nhiêu khóa cho 1.000 người?\n> **Khóa bí mật:** 1.000 × 999 / 2 = 499.500 khóa, mỗi khóa phải trao tận tay.\n>\n> **Khóa công khai:** mỗi người một cặp, tổng cộng 1.000 cặp. Khóa công khai cứ đăng lên bảng.\n>\n> **Rút ra:** Sen Nhỏ không thể hẹn gặp 48.000 khách để trao khóa. Không có khóa công khai thì không có thương mại điện tử.\n\n## 2. Một cặp khóa, hai việc\n\nNăm 1976, Whitfield Diffie và Martin Hellman công bố ý tưởng: mỗi người có **khóa công khai** cho cả thế giới và **khóa bí mật** chỉ mình giữ. Hai khóa liên hệ bằng một phép toán dễ làm xuôi, rất khó làm ngược.\n\n| Việc | Dùng khóa nào | Ví von |\n| :--- | :--- | :--- |\n| Gửi bí mật cho Mai | Khóa công khai của Mai | Hòm thư: ai cũng bỏ vào được, chỉ Mai mở |\n| Mai ký hợp đồng | Khóa bí mật của Mai | Con dấu: chỉ Mai có, ai cũng nhận ra |\n\n## 3. Diffie–Hellman bằng số nhỏ\n\nKhách và cửa hàng cùng biết p = 47 và g = 5; cả chợ cũng biết.\n\n```text\nCustomer picks secret a = 12       Shop picks secret b = 31\nA = 5^12 mod 47 = 18  ----18---->\n                      <---39-----  B = 5^31 mod 47 = 39\n39^12 mod 47 = 14                  18^31 mod 47 = 14\n           shared secret = 14 (never sent)\n```\n\nKẻ nghe lén thấy 47, 5, 18, 39 nhưng phải tìm a sao cho 5 mũ a chia 47 dư 18. Với số nhỏ, thử 46 lần là ra. Với số dài 2.048 bit, chưa ai biết cách làm trong thời gian hợp lý. Đó là **bài toán logarit rời rạc**.\n\n## 4. Mã hóa lai: dùng cả hai\n\nKhóa công khai chậm. Trên một máy chủ thử nghiệm ngày 27/12/2026, một nhân xử lý giải mã RSA 2.048 bit được 3.742 lần mỗi giây, mỗi lần tối đa 190 byte, tức khoảng 0,7 MB mỗi giây. Cùng máy đó chạy AES-256-GCM khoảng 15.400 MB mỗi giây, nhanh hơn hơn 20.000 lần.\n\nNên thực tế luôn là **mã hóa lai**: khóa công khai chỉ dùng để thống nhất một khóa AES ngắn, rồi AES làm phần còn lại. TLS, ứng dụng nhắn tin và email mã hóa đều làm vậy.\n\n> [!TIP] Nhớ bằng một câu\n> Mã hóa bằng khóa của **người nhận**, ký bằng khóa của **người gửi**. Lẫn hai điều này là lỗi phổ biến nhất trong bài thi.\n\n> [!WARNING] Lỗi hay gặp\n> Nhận khóa công khai qua tin nhắn rồi tin ngay. Diffie–Hellman không cho biết bạn đang nói với ai: kẻ đứng giữa có thể trao đổi khóa với cả hai phía. Chứng thư số ở Chương 6 giải quyết chuyện đó.\n\n> Nguồn: kiến thức chung về mật mã khóa công khai; tốc độ đo bằng OpenSSL 3.0.13.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i03_rsa",
      "moduleId": "sec_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: RSA: tạo khóa, mã hóa, giải mã",
      "summary": "Năm bước tạo khóa RSA với số nhỏ và một lần mã hóa làm được trên máy tính bỏ túi.",
      "externalUrl": "https://www.youtube.com/watch?v=4zahvcJ9glg",
      "contentText": "> Câu hỏi của bài: **nhân 13 với 23 mất ba giây. Tìm hai số có tích 299 mất bao lâu?**\n\nHọc xong bài này, bạn tạo được cặp khóa RSA nhỏ, mã hóa và giải mã một số bằng tay hoặc máy tính bỏ túi *(CLO1)*.\n\n## 1. Ý tưởng\n\nRivest, Shamir và Adleman công bố RSA năm 1977. Phép khó làm ngược ở đây là **phân tích một số lớn ra thừa số nguyên tố**. Nhân hai số nguyên tố dài 1.024 bit là chuyện chớp mắt; tách tích của chúng ra thì chưa ai làm nổi bằng máy tính thường.\n\n## 2. Năm bước tạo khóa\n\n1. Chọn hai số nguyên tố p, q khác nhau và giữ kín. Ví dụ p = 13, q = 23.\n2. Tính n = p × q = 299. Số này công khai.\n3. Tính phi(n) = (p - 1) × (q - 1) = 12 × 22 = 264. Số này bí mật.\n4. Chọn e không có ước chung với 264, ví dụ e = 5. **Khóa công khai là (299; 5).**\n5. Tìm d sao cho e × d chia 264 dư 1: d = 53, vì 5 × 53 = 265. **Khóa bí mật là 53.** Hủy p, q và phi(n).\n\n## 3. Mã hóa và giải mã\n\nBản rõ là một số M nhỏ hơn n. Mã hóa: C = M mũ e mod n. Giải mã: M = C mũ d mod n.\n\n> [!EXAMPLE] Ví dụ 2: Gửi mã kho 42 cho Sen Nhỏ\n> **Bước 1:** 42 × 42 = 1.764; 1.764 mod 299 = 269.\n>\n> **Bước 2:** 269 × 269 = 72.361; 72.361 mod 299 = 3. Đây là 42 mũ 4.\n>\n> **Bước 3:** 3 × 42 = 126. Đây là 42 mũ 5, nên C = 126.\n>\n> **Giải mã:** 126 mũ 53 mod 299 = 42. Bài sau chỉ cách tính số mũ 53 mà không nhân 52 lần.\n>\n> **Rút ra:** ai cũng gửi được số 126, chỉ người giữ số 53 đọc ra 42.\n\nKẻ xấu biết 299 và 5. Nếu tách được 299 = 13 × 23, họ tính ra 264 rồi ra 53 trong vài giây. Vì vậy an toàn của RSA nằm trọn ở độ lớn của n.\n\n> [!TIP] Kiểm nhanh ba dòng\n> Trong Python: pow(42, 5, 299) cho 126, pow(126, 53, 299) cho 42, pow(5, -1, 264) cho 53. Hãy thử với p, q của bạn.\n\n> [!WARNING] Lỗi hay gặp\n> Lấy d là nghịch đảo của e theo mod n. Phải theo mod phi(n). Với ví dụ này, dùng 299 thay cho 264 sẽ ra một số không giải mã được gì.\n\n> Nguồn: kiến thức chung về RSA; ví dụ đã chạy lại bằng Python 3.13.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i03_impl",
      "moduleId": "sec_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Vì sao giải mã ra đúng, và thực hiện RSA",
      "summary": "Định lý Euler trong ba dòng, bình phương và nhân, và lớp đệm OAEP mà sách giáo khoa hay bỏ qua.",
      "externalUrl": "https://www.youtube.com/watch?v=oOcTVTpUsPQ",
      "contentText": "> Câu hỏi của bài: **tính một số mũ 53 mà chỉ nhân tám lần, được không?**\n\nHọc xong bài này, bạn giải thích được quy tắc giải mã RSA, tính lũy thừa bằng bình phương và nhân, và nói vì sao phải có lớp đệm *(CLO1, CLO4)*.\n\n## 1. Kiểm tra quy tắc giải mã\n\nĐịnh lý Euler nói: nếu M không có ước chung với n thì M mũ phi(n) chia n dư 1. Ta chọn d để e × d = 1 + k × phi(n) với một số nguyên k. Khi đó:\n\n```text\nC^d = (M^e)^d = M^(e*d) = M^(1 + k*phi)\n    = M * (M^phi)^k\n    = M * 1^k\n    = M      (mod n)\n```\n\nKhi M chia hết cho p hoặc q, định lý Euler không áp dụng trực tiếp, nhưng xét riêng theo mod p và mod q rồi ghép lại vẫn cho kết quả đúng. Vậy quy tắc đúng với **mọi** M từ 0 tới n - 1.\n\n## 2. Bình phương và nhân\n\nKhóa thật có d dài 2.048 bit; nhân từng lần một thì vũ trụ tàn vẫn chưa xong. Mẹo là viết d ở hệ nhị phân, bình phương liên tiếp, rồi chỉ nhân những lũy thừa cần dùng.\n\n> [!EXAMPLE] Ví dụ 3: Giải mã 126 với d = 53\n> **Nhị phân:** 53 = 32 + 16 + 4 + 1.\n>\n> **Bình phương liên tiếp mod 299:** mũ 1: 126; mũ 2: 29; mũ 4: 243; mũ 8: 146; mũ 16: 87; mũ 32: 94.\n>\n> **Nhân bốn số cần dùng:** 94 × 87 = 8.178, dư 105; 105 × 243 = 25.515, dư 100; 100 × 126 = 12.600, dư 42.\n>\n> **Rút ra:** 5 lần bình phương và 3 lần nhân, tổng 8 phép thay vì 52. Với d dài 2.048 bit, khoảng 3.000 phép là xong.\n\n## 3. RSA \"sách giáo khoa\" không an toàn\n\nCông thức trần trụi có ba lỗ hổng:\n\n- **Đoán được:** cùng M luôn ra cùng C. Nếu nội dung chỉ là \"CÓ\" hoặc \"KHÔNG\", kẻ xấu mã hóa cả hai rồi so.\n- **Nhân được:** tích hai bản mã là bản mã của tích hai bản rõ. Bài 5.1 dùng đúng điểm này để giả chữ ký.\n- **e nhỏ, M nhỏ:** nếu M mũ e chưa vượt n thì chỉ cần khai căn.\n\nLớp đệm **OAEP** trộn thêm số ngẫu nhiên trước khi mã hóa. Chạy thử: mã hóa chữ \"YES\" hai lần bằng cùng khóa 2.048 bit cho hai bản mã 256 byte hoàn toàn khác nhau.\n\n> [!TIP] Dùng thư viện, đừng tự viết\n> Làm RSA bằng tay để hiểu; làm bằng thư viện để bán hàng. Trong thư viện, tìm chữ OAEP cho mã hóa và PSS cho chữ ký.\n\n> [!WARNING] Lỗi hay gặp\n> Để thời gian tính toán phụ thuộc vào khóa. Bình phương và nhân kiểu trên chạy lâu hơn khi gặp bit 1, và người đo thời gian có thể suy ra khóa. Thư viện tốt đã che điều này.\n\n> Nguồn: kiến thức chung về RSA; ví dụ OAEP chạy bằng thư viện cryptography của Python.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i03_secure",
      "moduleId": "sec_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Độ an toàn của RSA, điểm bất động và máy tính lượng tử",
      "summary": "Kích thước khóa, những bản tin tự mã hóa thành chính mình, và lịch thay RSA của NIST tới năm 2035.",
      "externalUrl": "https://www.youtube.com/watch?v=-ShwJqAalOk",
      "contentText": "> Câu hỏi của bài: **có bản tin nào mã hóa xong vẫn y nguyên không?**\n\nHọc xong bài này, bạn đếm được điểm bất động của RSA, chọn kích thước khóa và lập được kế hoạch chuyển sang mật mã hậu lượng tử *(CLO1, CLO2)*.\n\n## 1. Điểm bất động\n\n**Điểm bất động** là số M mà M mũ e mod n lại bằng chính M: mã hóa xong vẫn là bản rõ. Các số 0, 1 và n - 1 luôn như vậy. Số điểm bất động là:\n\n```text\ncount = (1 + gcd(e-1, p-1)) * (1 + gcd(e-1, q-1))\n```\n\n> [!EXAMPLE] Ví dụ 4: Đếm với khóa (299; 5)\n> **Tính:** ước chung lớn nhất của 4 và 12 là 4; của 4 và 22 là 2. Vậy có (1 + 4) × (1 + 2) = 15 điểm.\n>\n> **Kiểm bằng máy:** 0, 1, 47, 70, 91, 92, 116, 138, 161, 183, 207, 208, 229, 252, 298.\n>\n> **Tỷ lệ:** 15 / 299 = 5%. Với số thật dài 2.048 bit, tỷ lệ nhỏ tới mức không bao giờ gặp tình cờ.\n>\n> **Rút ra:** điểm bất động là chuyện thú vị của số nhỏ. Lớp đệm ngẫu nhiên xóa nốt mối lo còn lại.\n\n## 2. Chọn kích thước khóa\n\n| Khóa | Tình trạng năm 2026 | Sức chống đỡ gần bằng |\n| :--- | :--- | :--- |\n| RSA 829 bit | Đã bị tách thừa số năm 2020 | Không dùng |\n| RSA 1.024 bit | Bị loại khỏi các chuẩn từ lâu | 80 bit |\n| RSA 2.048 bit | Mức tối thiểu hiện nay | 112 bit |\n| RSA 3.072 bit hoặc P-256 | Nên dùng cho hệ thống mới | 128 bit |\n\nPhần lớn vụ phá RSA ngoài đời không tách thừa số. Kẻ xấu lấy trộm tệp khóa, lợi dụng bộ sinh số ngẫu nhiên kém khiến hai trang web chung một số nguyên tố, hoặc khai thác thông báo lỗi của phần mềm.\n\n## 3. Máy tính lượng tử và mốc 2035\n\nThuật toán Shor (1994) trên một máy tính lượng tử đủ lớn sẽ tách thừa số và giải logarit rời rạc nhanh chóng, tức là phá cả RSA, Diffie–Hellman và đường cong elliptic. Máy đủ lớn chưa có, nhưng nguy cơ \"**lưu hôm nay, giải mã sau**\" thì có thật: dữ liệu bị ghi lại bây giờ có thể bị đọc trong tương lai.\n\nNgày 27/10/2026, NIST công bố bản cuối của tài liệu IR 8547: RSA, ECDSA, EdDSA và Diffie–Hellman bị khuyến cáo thôi dùng sau năm 2030 và không được phép sau năm 2035 trong các hệ thống theo chuẩn NIST. Phương án thay thế để trao khóa là ML-KEM. Đầu tháng 12/2026, NIST còn báo rằng lịch có thể được đẩy nhanh hơn. AES 256 bit và SHA-2 không nằm trong danh sách phải thay.\n\nViệc của Sen Nhỏ năm nay chỉ gồm hai điều: lập danh sách nơi nào đang dùng RSA hoặc ECDSA, và hỏi nhà cung cấp cổng thanh toán, chứng thư, máy chủ về kế hoạch chuyển đổi. Khả năng thay thuật toán mà không phải viết lại hệ thống gọi là **linh hoạt mật mã** (crypto-agility).\n\n> [!TIP] Tính tuổi thọ của bí mật\n> Hỏi \"dữ liệu này còn nhạy cảm bao nhiêu năm nữa?\". Số thẻ thì vài năm; hồ sơ sức khỏe thì cả đời. Dữ liệu càng sống lâu, càng phải chuyển sớm.\n\n> [!WARNING] Lỗi hay gặp\n> Kết luận \"máy tính lượng tử phá mọi mã hóa\". Nó phá các hệ khóa công khai hiện nay; với AES và hàm băm, chỉ cần khóa và đầu ra đủ dài.\n\n> Nguồn: [PostQuantum về NIST IR 8547 bản cuối](https://postquantum.com/security-pqc/nist-ir-8547-final/); [Encryption Consulting](https://www.encryptionconsulting.com/nist-ir-8547-final-pqc-transition/); phần còn lại là kiến thức chung.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i03_rabin",
      "moduleId": "sec_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.5: Hệ mật mã Rabin",
      "summary": "Mã hóa chỉ bằng một phép bình phương, bốn đáp án khi giải mã và so sánh hiệu quả với RSA.",
      "externalUrl": "https://www.youtube.com/watch?v=iwCYey4im6Y",
      "contentText": "> Câu hỏi của bài: **nếu giải mã ra bốn đáp án thì làm sao biết đáp án nào đúng?**\n\nHọc xong bài này, bạn tạo khóa, mã hóa, giải mã Rabin với số nhỏ và so sánh với RSA về tốc độ và độ an toàn *(CLO1)*.\n\n## 1. Tạo khóa và mã hóa\n\nMichael Rabin (1979) dùng số mũ cố định là 2. Khóa bí mật là hai số nguyên tố p, q, cùng chia 4 dư 3 để việc giải mã đơn giản. Khóa công khai chỉ là n = p × q. Mã hóa: C = M × M mod n. Chỉ một phép bình phương, nhanh hơn mọi phiên bản RSA.\n\n## 2. Giải mã: tìm căn bậc hai\n\nMỗi số có hai căn theo mod p và hai căn theo mod q, ghép lại thành **bốn** đáp án theo mod n.\n\n> [!EXAMPLE] Ví dụ 5: Rabin với p = 11, q = 19\n> **Khóa công khai:** n = 11 × 19 = 209.\n>\n> **Mã hóa M = 50:** 50 × 50 = 2.500; 2.500 mod 209 = 201.\n>\n> **Căn theo mod 11:** 201 mod 11 = 3; lấy 3 mũ (11 + 1) / 4 = 3 mũ 3 = 27, dư 5. Hai căn: 5 và 6.\n>\n> **Căn theo mod 19:** 201 mod 19 = 11; lấy 11 mũ 5, dư 7. Hai căn: 7 và 12.\n>\n> **Ghép lại:** bốn số nhỏ hơn 209 thỏa cả hai: 50, 83, 126, 159. Bản rõ là 50.\n>\n> **Rút ra:** chỉ nhìn bốn số thì không biết số nào đúng. Cần thêm một dấu hiệu nằm trong bản rõ.\n\n## 3. Chọn đáp án đúng\n\nCách thường dùng là **thêm phần dư thừa**: lặp lại vài bit cuối của bản tin trước khi mã hóa. Sau khi giải mã, chỉ đáp án có đoạn lặp đúng mới được nhận. Ví dụ, quy ước bản tin viết ở hệ nhị phân phải có 3 bit cuối lặp lại 3 bit ngay trước đó. Xác suất một đáp án sai tình cờ hợp lệ là 1/8; lặp 64 bit thì coi như bằng 0.\n\n## 4. Đánh giá hiệu quả\n\n| Tiêu chí | Rabin | RSA |\n| :--- | :--- | :--- |\n| Tốc độ mã hóa | 1 phép bình phương | 17 phép với e = 65.537 |\n| Giải mã | Tương đương RSA, thêm bước chọn 1 trong 4 | Một đáp án duy nhất |\n| Chứng minh an toàn | Phá được đồng nghĩa với tách được n | Chưa ai chứng minh được điều tương đương |\n| Bản sách giáo khoa bị hỏi thử bản mã | Lộ luôn khóa bí mật | Lộ một số bản tin |\n| Dùng ngoài đời | Hiếm | Rất phổ biến |\n\nDòng thứ tư đáng nhớ: nếu ai đó được phép gửi bản mã bất kỳ và nhận về một căn, họ có thể tách n. Một hệ có chứng minh đẹp vẫn thua nếu dùng sai cách.\n\n> [!TIP] Kiểm bằng vét cạn khi số nhỏ\n> Một dòng Python đủ để thấy bốn căn: liệt kê mọi r nhỏ hơn 209 mà r × r chia 209 dư 201. Hãy đối chiếu với kết quả làm tay.\n\n> [!WARNING] Lỗi hay gặp\n> Chọn p hoặc q chia 4 dư 1, ví dụ 13. Công thức (p + 1) / 4 khi đó không ra số nguyên và phép giải mã nhanh không dùng được.\n\n> Nguồn: kiến thức chung về hệ Rabin; ví dụ đã chạy lại bằng Python 3.13.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Tạo khóa RSA với p = 7, q = 17, e = 5: tìm n, phi(n) và d.\n2. Mã hóa M = 10 bằng khóa công khai ở câu 1.\n3. Diffie–Hellman với p = 23, g = 5, a = 4, b = 3. Tìm hai số gửi đi và bí mật chung.\n\n> [!NOTE] Đáp án\n> Câu 1: n = 119, phi(n) = 96, d = 77 vì 5 × 77 = 385 = 4 × 96 + 1. Câu 2: 10 mũ 5 = 100.000, chia 119 dư 40. Câu 3: gửi 4 và 10, bí mật chung là 18.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i03_fc",
      "moduleId": "sec_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Mật mã khóa công khai (10 thẻ)",
      "summary": "Diffie–Hellman, RSA, Rabin và hậu lượng tử.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sec_fc03_1",
            "front": "Số khóa bí mật cho n người",
            "back": "n × (n - 1) / 2"
          },
          {
            "id": "sec_fc03_2",
            "front": "Diffie–Hellman",
            "back": "Hai người lạ lập được bí mật chung qua kênh công khai"
          },
          {
            "id": "sec_fc03_3",
            "front": "Khóa công khai RSA",
            "back": "Cặp (n; e), với n = p × q"
          },
          {
            "id": "sec_fc03_4",
            "front": "Khóa bí mật RSA",
            "back": "Số d với e × d chia phi(n) dư 1"
          },
          {
            "id": "sec_fc03_5",
            "front": "Bình phương và nhân",
            "back": "Tính lũy thừa lớn bằng cách viết số mũ ở hệ nhị phân"
          },
          {
            "id": "sec_fc03_6",
            "front": "Điểm bất động",
            "back": "Bản tin mã hóa xong vẫn là chính nó"
          },
          {
            "id": "sec_fc03_7",
            "front": "OAEP",
            "back": "Lớp đệm ngẫu nhiên khi mã hóa bằng RSA"
          },
          {
            "id": "sec_fc03_8",
            "front": "Mã hóa lai",
            "back": "Khóa công khai trao khóa AES, AES mã hóa dữ liệu"
          },
          {
            "id": "sec_fc03_9",
            "front": "Hệ Rabin",
            "back": "Mã hóa C = M × M mod n; giải mã ra bốn đáp án"
          },
          {
            "id": "sec_fc03_10",
            "front": "ML-KEM",
            "back": "Chuẩn trao khóa hậu lượng tử của NIST"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i03_quiz",
      "moduleId": "sec_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Mật mã khóa công khai (8 câu • 18 phút)",
      "summary": "Kiểm tra Diffie–Hellman, RSA, độ an toàn và hệ Rabin.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "sec_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Muốn gửi bí mật cho Mai, bạn mã hóa bằng khóa nào?",
            "options": [
              {
                "id": "a",
                "text": "Khóa bí mật của bạn"
              },
              {
                "id": "b",
                "text": "Khóa bí mật của Mai"
              },
              {
                "id": "c",
                "text": "Khóa công khai của Mai"
              },
              {
                "id": "d",
                "text": "Khóa công khai của bạn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chỉ khóa bí mật của Mai mở được, và chỉ Mai giữ nó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sec_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Độ an toàn của RSA dựa trên bài toán khó nào?",
            "options": [
              {
                "id": "a",
                "text": "Tách một số lớn ra thừa số nguyên tố"
              },
              {
                "id": "b",
                "text": "Sắp xếp danh sách dài"
              },
              {
                "id": "c",
                "text": "Đếm tần suất chữ cái"
              },
              {
                "id": "d",
                "text": "Tìm đường đi ngắn nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ai tách được n sẽ tính ra phi(n) rồi ra khóa bí mật.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sec_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao TLS không mã hóa toàn bộ dữ liệu bằng RSA?",
            "options": [
              {
                "id": "a",
                "text": "Vì RSA đã bị cấm"
              },
              {
                "id": "b",
                "text": "Vì RSA chậm hơn AES rất nhiều lần"
              },
              {
                "id": "c",
                "text": "Vì RSA không giải mã được"
              },
              {
                "id": "d",
                "text": "Vì RSA cần internet"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khóa công khai chỉ dùng để thống nhất khóa, phần dữ liệu giao cho AES hoặc ChaCha20.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sec_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Lớp đệm OAEP giải quyết vấn đề gì?",
            "options": [
              {
                "id": "a",
                "text": "Khóa bị quá ngắn"
              },
              {
                "id": "b",
                "text": "Tốc độ quá chậm"
              },
              {
                "id": "c",
                "text": "Không có chứng thư"
              },
              {
                "id": "d",
                "text": "Cùng một bản tin luôn ra cùng một bản mã"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phần ngẫu nhiên làm mỗi lần mã hóa cho kết quả khác nhau, nên không đoán thử được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sec_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Điều nào đúng về máy tính lượng tử và mật mã?",
            "options": [
              {
                "id": "a",
                "text": "Đã phá được mọi trang web năm 2026"
              },
              {
                "id": "b",
                "text": "Chỉ phá được mã Caesar"
              },
              {
                "id": "c",
                "text": "Làm hàm băm trở nên vô dụng"
              },
              {
                "id": "d",
                "text": "Đe dọa RSA và ECDSA nhiều hơn AES 256 bit"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thuật toán Shor nhắm vào phân tích thừa số và logarit rời rạc, không nhắm vào AES.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sec_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Một nhóm 40 người dùng khóa bí mật riêng cho từng cặp. Cần bao nhiêu khóa?",
            "options": [
              {
                "id": "a",
                "text": "1.600"
              },
              {
                "id": "b",
                "text": "40"
              },
              {
                "id": "c",
                "text": "780"
              },
              {
                "id": "d",
                "text": "1.560"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "40 × 39 / 2 = 780.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sec_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "RSA có p = 5, q = 11, e = 3. Khóa bí mật d là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "27"
              },
              {
                "id": "b",
                "text": "37"
              },
              {
                "id": "c",
                "text": "18"
              },
              {
                "id": "d",
                "text": "13"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "phi = 4 × 10 = 40; 3 × 27 = 81 = 2 × 40 + 1.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sec_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Hệ Rabin có n = 77. Mã hóa M = 20 được số nào?",
            "options": [
              {
                "id": "a",
                "text": "40"
              },
              {
                "id": "b",
                "text": "15"
              },
              {
                "id": "c",
                "text": "57"
              },
              {
                "id": "d",
                "text": "20"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "20 × 20 = 400; 400 - 5 × 77 = 15.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i03_attackcase",
      "moduleId": "sec_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Phân tích một vụ tấn công có thật",
      "summary": "Tuần 1 đến 3: dựng dòng thời gian, tìm đường tấn công, tính rủi ro cho Sen Nhỏ và thảo luận 20 phút, chấm theo rubric làm việc nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để hỏi lại khái niệm, tìm hướng tra cứu và kiểm tra chính tả. Dòng thời gian, bảng rủi ro và nhận định phải do nhóm tự làm từ nguồn đã đọc. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 5 người, làm từ tuần 1, thảo luận trước lớp ở tuần 3. Theo đề cương: **phân tích một tình huống tấn công có thật** nhằm vào một doanh nghiệp bán hàng, ví điện tử, sàn giao dịch hoặc đơn vị giao hàng, đã được báo chí hay chính doanh nghiệp công bố *(CLO1, CLO2, CLO3)*:\n\n1. **Dòng thời gian.** Ghi từ dấu hiệu đầu tiên tới lúc phục hồi, mỗi mốc có nguồn. Chỗ nào nguồn không nói thì ghi \"chưa rõ\".\n2. **Đường tấn công.** Kẻ xấu vào bằng cách nào, theo bảng các kiểu tấn công ở Bài 1.3. Phân biệt điều đã xác nhận với điều suy đoán.\n3. **Mục tiêu bị ảnh hưởng:** bí mật, toàn vẹn hay sẵn sàng, mỗi mục một câu bằng chứng (Bài 1.2).\n4. **Bảng rủi ro cho Sen Nhỏ.** Nếu chuyện tương tự xảy ra với Sen Nhỏ thì mất khoảng bao nhiêu? Dùng số ở Bài 1.1 và 1.5, ghi rõ giả định.\n5. **Thảo luận 20 phút trước lớp:** 8 phút trình bày, 12 phút trả lời. Nhóm nghe phải đề nghị một biện pháp rẻ hơn biện pháp của nhóm trình bày.\n\n**Sản phẩm:** tệp 4 đến 6 trang gồm dòng thời gian, sơ đồ đường tấn công, bảng rủi ro, ba biện pháp, bảng phân công, câu hỏi đã nhận và câu trả lời, ít nhất ba nguồn. Số trang là gợi ý của khóa mở; tại trường, hãy theo quy định của giảng viên.\n\n> [!TIP] Bắt đầu từ thông báo chính thức\n> Đọc thông báo của doanh nghiệp trước, rồi tới báo chí, sau cùng mới tới bài phân tích trên mạng. Mỗi lớp xa hơn thì suy đoán nhiều hơn.\n\n> [!WARNING] Thử lại cuộc tấn công\n> Bài này phân tích trên giấy. Không quét, dò mật khẩu hay truy cập hệ thống của bất kỳ ai, và không tải dữ liệu bị lộ về xem.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tích cực, đúng giờ, phân công rõ, tôn trọng ý kiến khác."
          },
          {
            "criterion": "Kỹ năng thảo luận (CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Trình bày rõ, lắng nghe, trả lời bằng nguồn đã đọc; ai cũng được nói."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến (CLO1, CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Dòng thời gian có nguồn, tách điều xác nhận với phỏng đoán, bảng rủi ro tính đúng, ba biện pháp hợp với cửa hàng nhỏ."
          }
        ]
      },
      "estimatedMinutes": 240,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i04_concept",
      "moduleId": "sec_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Hàm băm: khái niệm, tính chất và nghịch lý sinh nhật",
      "summary": "Dấu vân tay của dữ liệu, ba tính chất an toàn, cách phân loại và vì sao 23 người là đủ để trùng ngày sinh.",
      "externalUrl": "https://www.youtube.com/watch?v=Kt4U0OmOM48",
      "contentText": "> Câu hỏi của bài: **làm sao biết một tệp 2 GB vừa tải về không bị sửa, mà chỉ cần đọc 64 ký tự?**\n\nHọc xong bài này, bạn phát biểu được ba tính chất của hàm băm mật mã, phân loại hàm băm và tính công sức tìm va chạm *(CLO1)*.\n\nTrong đề cương, chương này cùng tên với chương 5 và 6 (\"Hàm băm và chữ ký số\"). Khóa học tách ra cho dễ theo: Chương 4 là hàm băm, Chương 5 là lược đồ chữ ký, Chương 6 là ứng dụng và luật.\n\n## 1. Một dấu vân tay cho dữ liệu\n\n**Hàm băm** nhận dữ liệu dài bao nhiêu cũng được và trả về một chuỗi **ngắn, độ dài cố định**. SHA-256 luôn trả 256 bit, viết thành 64 ký tự hệ 16. Cùng đầu vào luôn ra cùng đầu ra. Không có khóa, và **không giải ngược được**: hàm băm không phải mã hóa.\n\n```text\nPAY 1200000 VND\n  b2b7df500fe95647de445b501376c4ae\n  145c90ad76d0f1ab24c8abc82d574e0e\nPAY 1200001 VND\n  21e34667b02640a52789eb1e63cb598d\n  0673d101335ecf4dba0b566de4c65b55\n```\n\nHai lệnh khác nhau một chữ số, hai giá trị băm khác nhau 136 trong 256 bit, tức khoảng một nửa.\n\n## 2. Ba tính chất an toàn\n\n| Tính chất | Nghĩa | Hỏng thì sao? | Công sức với n bit |\n| :--- | :--- | :--- | :--- |\n| Một chiều (kháng tiền ảnh) | Biết h, không tìm được x | Từ giá trị băm đoán ra mật khẩu | 2 mũ n |\n| Kháng tiền ảnh thứ hai | Có x, không tìm được y khác có cùng giá trị băm | Thay hợp đồng đã ký bằng hợp đồng khác | 2 mũ n |\n| Kháng va chạm | Không tìm được cặp x, y bất kỳ trùng giá trị băm | Soạn sẵn hai hợp đồng, ký bản này, đưa ra bản kia | 2 mũ n/2 |\n\nVa chạm **luôn tồn tại**, vì vô số đầu vào dồn vào hữu hạn đầu ra. \"Kháng va chạm\" nghĩa là không ai **tìm ra** nổi trong thời gian hợp lý.\n\n## 3. Nghịch lý sinh nhật\n\n> [!EXAMPLE] Ví dụ 1: Vì sao cột cuối là n/2?\n> **Dữ liệu:** một lớp có 23 người, năm có 365 ngày.\n>\n> **Tính:** số cặp là 23 × 22 / 2 = 253. Xác suất không cặp nào trùng ngày sinh là 49,3%, nên có ít nhất một cặp trùng: 50,7%.\n>\n> **Áp vào hàm băm:** va chạm xuất hiện sau khoảng căn bậc hai của số giá trị. Với 64 bit chỉ cần khoảng 2 mũ 32 = 4.294.967.296 lần thử; máy làm 1 tỷ phép mỗi giây tìm ra sau hơn 4 giây.\n>\n> **Rút ra:** muốn an toàn mức 128 bit trước va chạm thì đầu ra phải dài 256 bit. Tên SHA-256 từ đó mà ra.\n\n## 4. Phân loại\n\n- **Không khóa (MDC,** mã phát hiện sửa đổi): ai cũng tính được. Dùng kiểm tra tệp, làm bước đầu của chữ ký số.\n- **Có khóa (MAC,** mã xác thực thông điệp): chỉ người có khóa chung tính được. Dùng để biết thông điệp đến từ đúng đối tác. Bài 4.4 nói về HMAC.\n\n> [!TIP] Đối chiếu tệp tải về\n> Trên Windows gõ certutil -hashfile tên_tệp SHA256, trên Mac gõ shasum -a 256 tên_tệp. So với giá trị trên trang chính thức, và nhớ lấy giá trị đó từ một nguồn khác với nơi tải tệp.\n\n> [!WARNING] Lỗi hay gặp\n> Đăng tệp và giá trị băm cạnh nhau trên cùng một máy chủ rồi yên tâm. Kẻ đã sửa được tệp thì cũng sửa được giá trị băm. Muốn chống sửa trộm phải có khóa hoặc chữ ký.\n\n> Nguồn: kiến thức chung về hàm băm; giá trị băm tính bằng Python 3.13.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i04_mdc",
      "moduleId": "sec_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Hàm băm không khóa: MDC độ dài đơn và độ dài kép",
      "summary": "Biến một mã khối thành hàm băm: Matyas–Meyer–Oseas, Davies–Meyer, Miyaguchi–Preneel, MDC-2 và MDC-4.",
      "externalUrl": "https://www.youtube.com/watch?v=v2meZjHsS_o",
      "contentText": "> Câu hỏi của bài: **đã có sẵn một máy mã hóa tốt, có thể biến nó thành máy lấy dấu vân tay không?**\n\nHọc xong bài này, bạn mô tả cấu trúc lặp Merkle–Damgård, viết được ba công thức MDC độ dài đơn và giải thích vì sao cần độ dài kép *(CLO1)*.\n\n## 1. Băm từng khối một\n\nDữ liệu dài được cắt thành các khối x1, x2, ... Một **hàm nén** trộn khối hiện tại với kết quả trước đó: H1 từ H0 và x1, H2 từ H1 và x2, cho tới khối cuối. H0 là hằng số công khai. Khối cuối luôn chứa **độ dài** của bản tin. Cách nối này là cấu trúc Merkle–Damgård, dùng trong MD5, SHA-1 và SHA-2.\n\n## 2. MDC độ dài đơn\n\nLấy một mã khối E có sẵn làm hàm nén. \"Độ dài đơn\" nghĩa là giá trị băm dài **bằng một khối** của mã đó. Dấu + dưới đây là phép XOR, cộng từng bit:\n\n```text\nName                  Formula                          key is\nMatyas-Meyer-Oseas    H[i] = E(H[i-1]; x[i]) + x[i]     H[i-1]\nDavies-Meyer          H[i] = E(x[i]; H[i-1]) + H[i-1]   x[i]\nMiyaguchi-Preneel     H[i] = E(H[i-1]; x[i])            H[i-1]\n                             + x[i] + H[i-1]\n(E(key; data) = encrypt data with key)\n```\n\nPhần cộng thêm ở cuối rất quan trọng. Không có nó, ai cũng giải mã ngược để đi lùi, vì khóa của bước đó không bí mật. Phép cộng làm hàm trở thành một chiều.\n\n> [!EXAMPLE] Ví dụ 2: Matyas–Meyer–Oseas với số hai chữ số\n> **Mã đồ chơi:** E(k; x) = (7 × x + 3 × k) mod 100, cộng theo mod 100, H0 = 0. Bản tin gồm ba khối 12, 35, 20.\n>\n> **Khối 1:** 7 × 12 + 3 × 0 = 84; 84 + 12 = 96.\n>\n> **Khối 2:** 7 × 35 + 3 × 96 = 533, dư 33; 33 + 35 = 68.\n>\n> **Khối 3:** 7 × 20 + 3 × 68 = 344, dư 44; 44 + 20 = 64.\n>\n> **Đổi khối đầu thành 13:** làm lại ba bước, ra 4, rồi 92, rồi 36.\n>\n> **Rút ra:** thay đổi ở khối đầu lan tới kết quả cuối, 64 thành 36. Nhưng chỉ có 100 giá trị, nên chừng 12 bản tin là dễ có hai bản trùng nhau.\n\nÁp công thức Matyas–Meyer–Oseas thật với AES, hai lệnh \"PAY 1200000 VND\" và \"PAY 1200001 VND\" cho hai giá trị 128 bit không có gì giống nhau: bắt đầu bằng 8f4552... và 897bdd....\n\n## 3. MDC độ dài kép\n\nKhi các công thức này ra đời, mã khối phổ biến là DES với khối 64 bit. Giá trị băm 64 bit bị tìm ra va chạm sau khoảng 2 mũ 32 lần thử, quá ít. Giải pháp là **độ dài kép**: chạy hai dòng song song rồi ghép lại, được 128 bit.\n\n- **MDC-2:** mỗi khối được băm bằng hai phép Matyas–Meyer–Oseas với hai khóa khác nhau, rồi **đổi chéo nửa phải** của hai kết quả. Mỗi khối tốn 2 phép mã hóa.\n- **MDC-4:** nối hai lượt MDC-2 cho mỗi khối. Tốn 4 phép mã hóa, chậm gấp đôi, khó tấn công hàm nén hơn.\n\n```text\nMDC-2   x[i] --> E with key from A --> + x[i] --> [ C1 | C2 ]\n        x[i] --> E with key from B --> + x[i] --> [ D1 | D2 ]\n        next A = [ C1 | D2 ]     next B = [ D1 | C2 ]\n```\n\n> [!EXAMPLE] Ví dụ 3: Gấp đôi độ dài, gấp bao nhiêu lần công sức?\n> **Dữ liệu:** một dàn máy băm 1 tỷ lần mỗi giây.\n>\n> **Tính:** 64 bit cần 2 mũ 32 lần, hơn 4 giây. 128 bit cần 2 mũ 64 = 1,8 × 10 mũ 19 lần, khoảng 585 năm.\n>\n> **Rút ra:** gấp đôi độ dài làm công sức **bình phương**. Nhưng 1.000 dàn máy như vậy làm xong trong chưa tới 8 tháng, nên 128 bit ngày nay cũng không còn đủ.\n\nBạn sẽ hiếm khi gặp MDC-2 trong hệ thống mới. Giá trị của bài này nằm ở ý tưởng: SHA-256 bên trong cũng là một mã khối theo kiểu Davies–Meyer, chỉ khác là mã khối đó được thiết kế riêng để băm.\n\n> [!TIP] Nhớ ba công thức bằng một câu hỏi\n> \"Khối dữ liệu làm khóa hay làm bản rõ?\" Davies–Meyer: dữ liệu làm khóa. Hai công thức còn lại: dữ liệu làm bản rõ.\n\n> [!WARNING] Lỗi hay gặp\n> Nhầm MDC với MAC. MDC không có khóa bí mật: khóa trong công thức ở trên là giá trị công khai của bước trước. Nó phát hiện thay đổi, không chứng minh ai gửi.\n\n> Nguồn: kiến thức chung về hàm băm dựa trên mã khối; giá trị với AES tính bằng Python 3.13.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i04_sha",
      "moduleId": "sec_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: SHA-2, SHA-3 và những hàm băm đã hỏng",
      "summary": "Bảng chọn hàm băm năm 2026, chuyện MD5 và SHA-1, và sáu chỗ hàm băm làm việc trong một cửa hàng.",
      "externalUrl": "https://www.youtube.com/watch?v=DMtFhACPnTY",
      "contentText": "> Câu hỏi của bài: **một hàm băm \"chết\" như thế nào?**\n\nHọc xong bài này, bạn chọn được hàm băm phù hợp, nhận ra hệ thống còn dùng MD5 hoặc SHA-1 và nêu ứng dụng của hàm băm trong thương mại điện tử *(CLO1, CLO2, CLO4)*.\n\n## 1. Bảng tình trạng\n\n| Hàm | Độ dài | Tình trạng | Dùng cho |\n| :--- | ---: | :--- | :--- |\n| MD5 (1992) | 128 bit | Hỏng: tìm va chạm trong vài giây trên máy cá nhân | Không dùng cho an toàn |\n| SHA-1 (1995) | 160 bit | Hỏng: va chạm thật công bố năm 2017 | Thay ngay |\n| SHA-256 (2001) | 256 bit | An toàn | Lựa chọn mặc định |\n| SHA-512 (2001) | 512 bit | An toàn | Máy chủ 64 bit, chữ ký lâu dài |\n| SHA-3 (2015) | 224 đến 512 bit | An toàn, cấu trúc khác hẳn | Phương án dự phòng cho SHA-2 |\n\nSHA-3 không dùng Merkle–Damgård mà dùng cấu trúc \"bọt biển\": hút dữ liệu vào rồi vắt kết quả ra. NIST chọn nó qua một cuộc thi công khai để nếu một ngày SHA-2 có vấn đề, thế giới vẫn còn một họ khác hẳn.\n\n## 2. Va chạm gây hại ra sao?\n\nNăm 2008, một nhóm nghiên cứu dùng va chạm MD5 để tạo ra chứng thư giả của một tổ chức chứng thực, đủ sức mạo danh bất kỳ trang web nào. Năm 2012, mã độc Flame dùng kỹ thuật tương tự để giả bản cập nhật Windows. Năm 2017, Google và viện CWI công bố hai tệp PDF khác nội dung có cùng giá trị SHA-1. Mỗi lần như vậy, thế giới mất nhiều năm để thay xong. Lời khuyên: khi một hàm băm bắt đầu \"nứt\", hãy đổi ngay, đừng đợi nó vỡ.\n\n> [!EXAMPLE] Ví dụ 4: Đọc nhanh độ dài để nhận ra hàm băm\n> **Dữ liệu:** trong cơ sở dữ liệu cũ của Sen Nhỏ có cột chứa chuỗi 32 ký tự hệ 16, ví dụ bắt đầu bằng e10adc39.\n>\n> **Tính:** mỗi ký tự hệ 16 là 4 bit: 32 × 4 = 128 bit, đúng độ dài MD5. SHA-1 dài 160 / 4 = 40 ký tự, SHA-256 dài 256 / 4 = 64 ký tự.\n>\n> **Rút ra:** chuỗi e10adc39... chính là MD5 của \"123456\". Gõ nó vào công cụ tìm kiếm là ra ngay. Khôi phải thay cách lưu mật khẩu trong tuần này.\n\n## 3. Sáu chỗ hàm băm làm việc\n\n1. **Chữ ký số:** ký giá trị băm thay vì cả tệp, xem Chương 5.\n2. **Kiểm tra tệp:** biết bản cập nhật tải về không bị hỏng.\n3. **Tìm bản trùng:** hai ảnh sản phẩm giống hệt có cùng giá trị băm.\n4. **Nhật ký chống sửa:** mỗi dòng chứa giá trị băm của dòng trước, sửa một dòng là lộ cả chuỗi. Chuỗi khối dùng ý này.\n5. **Khóa tệp script của bên thứ ba:** trình duyệt chỉ chạy tệp nếu giá trị băm khớp với giá trị ghi trong trang (SRI).\n6. **Thẻ xác thực và mật khẩu:** có thêm khóa hoặc muối, là nội dung bài sau.\n\n> [!TIP] Lập danh sách hàm băm đang dùng\n> Tìm chữ md5 và sha1 trong mã nguồn và cấu hình. Mỗi chỗ tìm được, hỏi: dùng cho an toàn hay chỉ để kiểm tra trùng? Chỉ nhóm đầu cần thay gấp.\n\n> [!WARNING] Lỗi hay gặp\n> Băm số điện thoại rồi coi như đã ẩn danh. Số điện thoại chỉ có vài trăm triệu khả năng; máy thử hết trong một giây. Dữ liệu đó vẫn là dữ liệu cá nhân.\n\n> Nguồn: kiến thức chung về các chuẩn hàm băm và những vụ va chạm đã công bố.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i04_hmac",
      "moduleId": "sec_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: HMAC và cách lưu mật khẩu",
      "summary": "Hàm băm có khóa để tin cậy thông báo thanh toán, và muối cộng hàm băm chậm để giữ mật khẩu khách.",
      "externalUrl": "https://www.youtube.com/watch?v=8ZtInClXe1Q",
      "contentText": "> Câu hỏi của bài: **máy chủ của bạn nhận tin \"đơn 17 đã thanh toán\". Ai nói câu đó?**\n\nHọc xong bài này, bạn kiểm tra một thông báo có HMAC và thiết kế cách lưu mật khẩu đúng *(CLO1, CLO4)*.\n\nĐề cương chỉ nhắc hàm băm không khóa. Hai ứng dụng dưới đây được thêm vào vì cửa hàng nào cũng gặp ngay tuần đầu.\n\n## 1. HMAC: hàm băm có khóa\n\nCổng thanh toán báo kết quả bằng cách gọi vào một địa chỉ trên máy chủ của Sen Nhỏ. Ai biết địa chỉ đó cũng gọi được. Vì vậy hai bên giữ chung một khóa bí mật, và mỗi thông báo kèm một thẻ HMAC tính từ khóa và nội dung:\n\n```text\nHMAC(K, m) = H( (K xor opad) || H( (K xor ipad) || m ) )\n\nnotice  order=17&amount=350000\ntag     939f004ac2de28db6101d08a63bdc004...  accepted\nnotice  order=17&amount=035000   (changed on the way)\ntag     caf13cc5888a44af...  does not match, rejected\n```\n\nHai lần băm lồng nhau không phải để cho đẹp. Nếu chỉ băm khóa nối với nội dung bằng SHA-256, kẻ xấu có thể **nối thêm** dữ liệu vào cuối và tính tiếp ra thẻ hợp lệ mà không cần biết khóa. HMAC chặn được điều đó.\n\nHMAC cho tính toàn vẹn và xác thực giữa hai bên. Nó **không** chống chối bỏ: cả hai cùng có khóa, nên không chứng minh được với người thứ ba ai đã tạo thẻ.\n\n## 2. Lưu mật khẩu: bốn thế hệ\n\n| Cách lưu | Khi cơ sở dữ liệu bị lộ |\n| :--- | :--- |\n| Chữ thường | Mất hết ngay lập tức |\n| Băm nhanh, không muối | Tra bảng tính sẵn; ai trùng mật khẩu thì lộ cùng lúc |\n| Băm nhanh, có muối | Phải thử từng người, nhưng thử rất nhanh |\n| Hàm chậm có muối: Argon2id, scrypt, bcrypt | Mật khẩu tốt sống sót |\n\n**Muối** là chuỗi ngẫu nhiên khác nhau cho mỗi người, lưu công khai cạnh giá trị băm. Nhờ muối, hai khách cùng dùng \"123456\" vẫn có hai giá trị khác nhau, và bảng tính sẵn trở thành vô dụng.\n\n> [!EXAMPLE] Ví dụ 5: Chậm lại là một tính năng\n> **Dữ liệu:** mật khẩu 8 ký tự gồm chữ thường và số: 36 mũ 8 = 2,82 × 10 mũ 12 khả năng. Giả sử kẻ xấu có dàn máy thử 10 tỷ SHA-256 mỗi giây, nhưng chỉ 1.000 lần mỗi giây với hàm chậm.\n>\n> **Hàm nhanh:** 282 giây, chưa tới 5 phút là thử hết.\n>\n> **Hàm chậm:** 2,82 tỷ giây, khoảng 89 năm.\n>\n> **Phía cửa hàng:** một lần đăng nhập bằng scrypt mất 0,28 giây trên máy thử nghiệm. Khách không nhận ra.\n>\n> **Rút ra:** cùng một mật khẩu, cách lưu quyết định khách mất tài khoản sau 5 phút hay sau cả đời người.\n\n## 3. Quy tắc cho Sen Nhỏ\n\n1. Lưu mật khẩu bằng Argon2id, hoặc bcrypt nếu nền tảng chỉ có nó. Không tự viết.\n2. Chặn các mật khẩu nằm trong danh sách đã lộ, thay vì bắt khách có ký tự đặc biệt.\n3. Đổi sang hàm băm mới dần dần: mỗi khi khách đăng nhập đúng, tính lại và ghi đè.\n4. Kiểm thẻ HMAC bằng phép so sánh thời gian không đổi, và chỉ giao hàng khi thẻ đúng, số tiền đúng, đơn chưa được xử lý.\n\n> [!TIP] Dấu hiệu nhận ra trang web lưu sai\n> Bấm \"quên mật khẩu\" mà nhận lại đúng mật khẩu cũ qua email nghĩa là trang đó lưu mật khẩu đọc được. Hãy đổi mật khẩu ấy ở mọi nơi khác.\n\n> [!WARNING] Lỗi hay gặp\n> Giao hàng ngay khi trình duyệt của khách hiện \"thanh toán thành công\". Trang đó nằm trên máy khách và sửa được. Chỉ tin thông báo có HMAC từ máy chủ của cổng thanh toán.\n\n> Nguồn: kiến thức chung về HMAC và lưu mật khẩu; thẻ HMAC và thời gian scrypt đo bằng Python 3.13; tốc độ dàn máy là giả định.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Với mã đồ chơi ở Bài 4.2, băm bản tin gồm hai khối 10 và 25, H0 = 0.\n2. Một chuỗi băm dài 40 ký tự hệ 16. Đó là hàm nào, có nên dùng không?\n3. Hàm băm dài 80 bit cần khoảng bao nhiêu lần thử để tìm va chạm? Máy làm 1 tỷ lần mỗi giây mất bao lâu?\n\n> [!NOTE] Đáp án\n> Câu 1: H1 = 70 + 10 = 80; H2: 175 + 240 = 415, dư 15, cộng 25 được 40. Câu 2: 40 × 4 = 160 bit, là SHA-1; không dùng cho an toàn nữa. Câu 3: 2 mũ 40, khoảng 1,1 × 10 mũ 12 lần, mất chừng 18 phút.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i04_fc",
      "moduleId": "sec_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Hàm băm (9 thẻ)",
      "summary": "Tính chất, MDC, SHA, HMAC và mật khẩu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sec_fc04_1",
            "front": "Hàm băm",
            "back": "Dữ liệu dài bất kỳ thành chuỗi ngắn cố định, không giải ngược"
          },
          {
            "id": "sec_fc04_2",
            "front": "Kháng va chạm",
            "back": "Không tìm nổi hai đầu vào có cùng giá trị băm"
          },
          {
            "id": "sec_fc04_3",
            "front": "Nghịch lý sinh nhật",
            "back": "Hàm n bit chỉ chống va chạm ở mức 2 mũ n/2"
          },
          {
            "id": "sec_fc04_4",
            "front": "MDC",
            "back": "Hàm băm không khóa, phát hiện sửa đổi"
          },
          {
            "id": "sec_fc04_5",
            "front": "MAC",
            "back": "Hàm băm có khóa chung, xác thực nguồn"
          },
          {
            "id": "sec_fc04_6",
            "front": "Matyas–Meyer–Oseas",
            "back": "Mã hóa khối dữ liệu với khóa là kết quả trước, rồi cộng lại khối đó"
          },
          {
            "id": "sec_fc04_7",
            "front": "MDC-2",
            "back": "Hai dòng song song, đổi chéo nửa phải, giá trị băm dài gấp đôi khối"
          },
          {
            "id": "sec_fc04_8",
            "front": "Muối",
            "back": "Chuỗi ngẫu nhiên riêng cho mỗi mật khẩu"
          },
          {
            "id": "sec_fc04_9",
            "front": "Argon2id",
            "back": "Hàm băm chậm để lưu mật khẩu"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i04_quiz",
      "moduleId": "sec_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Hàm băm (8 câu • 15 phút)",
      "summary": "Kiểm tra tính chất, MDC, SHA, HMAC và cách lưu mật khẩu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "sec_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Điều nào đúng về SHA-256?",
            "options": [
              {
                "id": "a",
                "text": "Giải ngược được nếu có khóa"
              },
              {
                "id": "b",
                "text": "Đầu ra dài bằng đầu vào"
              },
              {
                "id": "c",
                "text": "Đầu ra luôn dài 256 bit"
              },
              {
                "id": "d",
                "text": "Mỗi lần chạy ra một kết quả khác"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hàm băm không có khóa và luôn cho cùng kết quả với cùng đầu vào.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sec_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "MDC khác MAC ở điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "MDC không có khóa bí mật"
              },
              {
                "id": "b",
                "text": "MDC dài hơn"
              },
              {
                "id": "c",
                "text": "MAC không phát hiện được sửa đổi"
              },
              {
                "id": "d",
                "text": "MDC chỉ dùng cho mật khẩu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không có khóa thì ai cũng tính lại được, nên MDC không chứng minh nguồn gốc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sec_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "MDC-2 ra đời chủ yếu để khắc phục điều gì của MDC độ dài đơn với DES?",
            "options": [
              {
                "id": "a",
                "text": "DES chạy quá nhanh"
              },
              {
                "id": "b",
                "text": "Giá trị băm 64 bit quá ngắn trước va chạm"
              },
              {
                "id": "c",
                "text": "Thiếu khóa bí mật"
              },
              {
                "id": "d",
                "text": "Không băm được tệp dài"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hai dòng song song cho giá trị 128 bit, đẩy công sức tìm va chạm từ 2 mũ 32 lên 2 mũ 64.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sec_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Cách nào tốt nhất để lưu mật khẩu khách hàng?",
            "options": [
              {
                "id": "a",
                "text": "Mã hóa AES với khóa ghi trong mã nguồn"
              },
              {
                "id": "b",
                "text": "SHA-256 không muối"
              },
              {
                "id": "c",
                "text": "MD5 hai lần"
              },
              {
                "id": "d",
                "text": "Argon2id với muối riêng từng người"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Muối làm bảng tính sẵn vô dụng, hàm chậm làm việc thử hàng loạt trở nên quá đắt.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sec_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Máy chủ nhận thông báo \"đơn đã thanh toán\". Việc nào phải làm trước?",
            "options": [
              {
                "id": "a",
                "text": "Giao hàng ngay"
              },
              {
                "id": "b",
                "text": "Gửi lời cảm ơn khách"
              },
              {
                "id": "c",
                "text": "Xóa đơn"
              },
              {
                "id": "d",
                "text": "Tính lại HMAC và so với thẻ kèm theo"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ai cũng gọi được địa chỉ nhận thông báo; chỉ thẻ đúng mới chứng tỏ nó đến từ cổng thanh toán.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sec_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Hàm băm dài 100 bit chịu được khoảng bao nhiêu lần thử trước khi có va chạm?",
            "options": [
              {
                "id": "a",
                "text": "2 mũ 10"
              },
              {
                "id": "b",
                "text": "2 mũ 25"
              },
              {
                "id": "c",
                "text": "2 mũ 50"
              },
              {
                "id": "d",
                "text": "2 mũ 100"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Theo nghịch lý sinh nhật, lấy một nửa số bit.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sec_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Mật khẩu là số PIN 6 chữ số. Hàm chậm cho thử 1.000 lần mỗi giây. Thử hết mất bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "Khoảng 17 phút"
              },
              {
                "id": "b",
                "text": "Khoảng 17 giờ"
              },
              {
                "id": "c",
                "text": "Khoảng 1 năm"
              },
              {
                "id": "d",
                "text": "Khoảng 6 giây"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "1.000.000 / 1.000 = 1.000 giây, gần 17 phút. Hàm chậm không cứu được mật khẩu quá ngắn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sec_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Chuỗi băm có 64 ký tự hệ 16. Độ dài tính bằng bit là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "64"
              },
              {
                "id": "b",
                "text": "256"
              },
              {
                "id": "c",
                "text": "128"
              },
              {
                "id": "d",
                "text": "512"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "64 × 4 = 256.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i05_rsasig",
      "moduleId": "sec_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Chữ ký số và lược đồ chữ ký RSA",
      "summary": "Ký là gì, kiểm tra ra sao, giả chữ ký RSA \"sách giáo khoa\" bằng một phép nhân và cách vá.",
      "externalUrl": "https://www.youtube.com/watch?v=TmA2QWSLSPg",
      "contentText": "> Câu hỏi của bài: **ảnh chụp chữ ký tay dán vào tệp Word có phải là chữ ký số không?**\n\nHọc xong bài này, bạn mô tả ba thuật toán của một lược đồ chữ ký, ký và kiểm tra bằng RSA với số nhỏ, giải thích vì sao phải băm trước khi ký *(CLO1)*.\n\n## 1. Chữ ký số là gì?\n\n**Chữ ký số** là một con số tính từ **nội dung** văn bản và **khóa bí mật** của người ký. Ảnh chữ ký tay thì ai cũng cắt dán được, và không đổi khi văn bản bị sửa. Chữ ký số thì ngược lại: đổi một dấu phẩy là hỏng, và không chuyển sang văn bản khác được.\n\nMột lược đồ chữ ký gồm ba thuật toán:\n\n1. **Tạo khóa:** sinh khóa bí mật để ký và khóa công khai để kiểm tra.\n2. **Ký:** nhận văn bản và khóa bí mật, trả ra chữ ký.\n3. **Kiểm tra:** nhận văn bản, chữ ký và khóa công khai, trả lời \"hợp lệ\" hoặc \"không\".\n\n## 2. Ký bằng RSA\n\nDùng lại cặp khóa ở Chương 3, nhưng đổi thứ tự: ký bằng khóa bí mật d, kiểm tra bằng khóa công khai e.\n\n> [!EXAMPLE] Ví dụ 1: Mai ký số 42\n> **Khóa:** n = 299, e = 5, d = 53.\n>\n> **Ký:** S = 42 mũ 53 mod 299 = 217.\n>\n> **Kiểm tra:** 217 mũ 5 mod 299 = 42, trùng với văn bản, nên hợp lệ. Nếu kẻ xấu đổi văn bản thành 43, phép kiểm vẫn ra 42 và lộ ngay.\n>\n> **Rút ra:** chỉ người có số 53 tạo được 217, còn cả thế giới kiểm tra được bằng số 5.\n\n## 3. Giả chữ ký bằng một phép nhân\n\nRSA trần có một \"tính nết\" nguy hiểm: chữ ký của tích bằng tích các chữ ký.\n\n> [!EXAMPLE] Ví dụ 2: Kẻ xấu không cần khóa bí mật\n> **Xin hai chữ ký vô hại:** Mai ký số 3 được 87, ký số 14 được 274.\n>\n> **Nhân lại:** 87 × 274 = 23.838; 23.838 mod 299 = 217.\n>\n> **Rút ra:** 217 chính là chữ ký của 3 × 14 = 42, số mà Mai chưa từng đồng ý ký. Tệ hơn: chọn bừa S = 100 rồi tính 100 mũ 5 mod 299 = 16 là đã có một \"văn bản\" 16 với chữ ký hợp lệ.\n\nCách vá là **băm trước khi ký**, kèm lớp đệm ngẫu nhiên (chuẩn PSS). Giá trị băm của tích không bằng tích các giá trị băm, nên phép nhân ở trên mất tác dụng; và từ một chữ ký bịa ra, kẻ xấu không tìm được văn bản nào có giá trị băm khớp.\n\n| | Mã hóa | Ký |\n| :--- | :--- | :--- |\n| Người gửi dùng | Khóa công khai của người nhận | Khóa bí mật của mình |\n| Người nhận dùng | Khóa bí mật của mình | Khóa công khai của người gửi |\n| Bảo đảm | Bí mật | Toàn vẹn, xác thực, chống chối bỏ |\n\n> [!TIP] Ký không che nội dung\n> Văn bản đã ký vẫn ai cũng đọc được. Muốn vừa ký vừa kín thì ký trước, rồi mã hóa cả văn bản lẫn chữ ký.\n\n> [!WARNING] Lỗi hay gặp\n> Dùng chung một cặp khóa RSA cho cả mã hóa lẫn ký. Với công thức trần, ký hộ ai đó một \"số ngẫu nhiên\" có thể chính là giải mã hộ một bí mật của mình.\n\n> Nguồn: kiến thức chung về chữ ký RSA; ví dụ đã chạy lại bằng Python 3.13.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i05_elgamal",
      "moduleId": "sec_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Lược đồ chữ ký ElGamal",
      "summary": "Chữ ký gồm hai số, dựa trên logarit rời rạc, mỗi lần ký cần một số ngẫu nhiên mới.",
      "externalUrl": "https://www.youtube.com/watch?v=f5lG6BCC7es",
      "contentText": "> Câu hỏi của bài: **ký cùng một hợp đồng hai lần mà ra hai chữ ký khác nhau, như vậy có đáng ngờ không?**\n\nHọc xong bài này, bạn tạo khóa, ký và kiểm tra bằng ElGamal với số nhỏ, nêu vai trò của số ngẫu nhiên k *(CLO1)*.\n\n## 1. Ý tưởng và khóa\n\nTaher ElGamal (1985) dựng chữ ký trên bài toán logarit rời rạc đã gặp ở Diffie–Hellman. Cả hệ thống dùng chung số nguyên tố p và số g. Mỗi người chọn khóa bí mật x và công bố y = g mũ x mod p.\n\n## 2. Ký và kiểm tra\n\n```text\nSign h (the hash of the document):\n  pick random k, no common factor with p-1, use once\n  r = g^k mod p\n  s = (h - x*r) * k^(-1)  mod (p-1)\n  signature = (r; s)\nVerify:\n  g^h  must equal  y^r * r^s   (mod p)\n```\n\n> [!EXAMPLE] Ví dụ 3: Ký giá trị băm 20\n> **Khóa:** p = 47, g = 5, x = 9, y = 5 mũ 9 mod 47 = 40.\n>\n> **Chọn k = 7:** r = 5 mũ 7 mod 47 = 11. Nghịch đảo của 7 mod 46 là 33, vì 7 × 33 = 231 = 5 × 46 + 1.\n>\n> **Tính s:** 20 - 9 × 11 = -79, cộng 2 × 46 được 13; 13 × 33 = 429, chia 46 dư 15. Chữ ký là (11; 15).\n>\n> **Kiểm tra:** vế trái 5 mũ 20 mod 47 = 3. Vế phải: 40 mũ 11 mod 47 = 11, 11 mũ 15 mod 47 = 43, tích 11 × 43 = 473, chia 47 dư 3. Khớp.\n>\n> **Rút ra:** người kiểm tra không hề biết x = 9 hay k = 7, chỉ dùng số công khai.\n\n## 3. Vì sao phép kiểm tra đúng?\n\nTừ công thức của s suy ra h = x × r + k × s theo mod p - 1. Đưa lên số mũ của g: g mũ h = (g mũ x) mũ r × (g mũ k) mũ s = y mũ r × r mũ s. Muốn giả chữ ký, kẻ xấu phải biết x hoặc giải logarit rời rạc.\n\n## 4. Số k: nhỏ mà quyết định\n\nVì k ngẫu nhiên, ký cùng văn bản hai lần ra hai chữ ký khác nhau, đều hợp lệ. Điều đó bình thường. Điều **không** bình thường là hai chữ ký có **cùng r**: nghĩa là k đã bị dùng lại, và bài sau cho thấy chỉ vài phép tính là lộ khóa bí mật.\n\nSo với RSA: chữ ký ElGamal dài gấp đôi số p, kiểm tra chậm hơn vì phải tính ba lũy thừa. Đổi lại, nó mở đường cho một họ lược đồ nhỏ gọn hơn nhiều là DSS và ECDSA.\n\n> [!TIP] Phân biệt hai cái tên\n> ElGamal có cả hệ **mã hóa** lẫn lược đồ **chữ ký**, công thức khác nhau. Khi tìm tài liệu, hãy gõ thêm chữ \"signature\".\n\n> [!WARNING] Lỗi hay gặp\n> Tính s theo mod p thay vì mod p - 1. Số mũ quay vòng theo p - 1, nên mọi phép tính ở số mũ phải theo mod 46, không phải 47.\n\n> Nguồn: kiến thức chung về lược đồ ElGamal; ví dụ đã chạy lại bằng Python 3.13.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i05_dss",
      "moduleId": "sec_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Chuẩn chữ ký số DSS",
      "summary": "DSA rút gọn chữ ký ElGamal, tai họa khi dùng lại k, và vì sao bản DSS năm 2023 bỏ DSA.",
      "externalUrl": "https://www.youtube.com/watch?v=iS1nK4G6EtA",
      "contentText": "> Câu hỏi của bài: **một máy chơi game bị mở khóa toàn thế giới chỉ vì một con số không chịu thay đổi. Số nào?**\n\nHọc xong bài này, bạn ký và kiểm tra bằng DSA với số nhỏ, tính lại khóa bí mật khi k bị dùng lại và biết chuẩn nào còn hiệu lực *(CLO1, CLO2)*.\n\n## 1. DSS và DSA\n\n**DSS** (Digital Signature Standard) là tên **chuẩn** của NIST, mã FIPS 186, ra đời năm 1994. **DSA** là tên **thuật toán** đầu tiên trong chuẩn đó. DSA cải tiến ElGamal: vẫn tính theo số nguyên tố lớn p, nhưng số mũ quay trong một nhóm nhỏ có q phần tử. Với p dài 2.048 bit và q dài 256 bit, chữ ký chỉ còn 2 × 256 = 512 bit thay vì 4.096 bit.\n\n```text\nSign:    r = (g^k mod p) mod q\n         s = (h + x*r) * k^(-1) mod q\nVerify:  w  = s^(-1) mod q\n         u1 = h*w mod q      u2 = r*w mod q\n         v  = (g^u1 * y^u2 mod p) mod q     valid if v = r\n```\n\n> [!EXAMPLE] Ví dụ 4: DSA với p = 47, q = 23\n> **Khóa:** g = 25, x = 9, y = 25 mũ 9 mod 47 = 2.\n>\n> **Ký h = 14 với k = 6:** 25 mũ 6 mod 47 = 18, nên r = 18. Nghịch đảo của 6 mod 23 là 4. s = (14 + 9 × 18) × 4 = 704, chia 23 dư 14.\n>\n> **Kiểm tra:** w = 5 vì 14 × 5 = 70 = 3 × 23 + 1. u1 = 70 mod 23 = 1, u2 = 90 mod 23 = 21. Tính 25 × 2 mũ 21 mod 47 = 18, bằng r. Hợp lệ.\n>\n> **Rút ra:** chữ ký (18; 14) gồm hai số nhỏ hơn q, dù phép tính diễn ra với p.\n\n## 2. Dùng lại k: mất khóa\n\n> [!EXAMPLE] Ví dụ 5: Tính ra khóa bí mật từ hai chữ ký\n> **Dữ liệu công khai:** h1 = 14 có chữ ký (18; 14); h2 = 3 có chữ ký (18; 16). Hai số r giống nhau, vậy k giống nhau.\n>\n> **Tìm k:** k = (h1 - h2) / (s1 - s2) = 11 / (-2) theo mod 23. Nghịch đảo của -2 (tức 21) là 11, nên k = 11 × 11 = 121, dư 6.\n>\n> **Tìm x:** x = (s1 × k - h1) / r = (84 - 14) / 18 = 70 / 18 theo mod 23. 70 dư 1, nghịch đảo của 18 là 9, nên x = 9.\n>\n> **Rút ra:** vài phép tính học sinh, không cần siêu máy tính. Năm 2010, khóa ký phần mềm của máy PlayStation 3 bị lộ đúng theo cách này, vì mọi chữ ký dùng chung một k.\n\nCách phòng hiện nay: tính k **từ khóa bí mật và giá trị băm** bằng một hàm xác định (chuẩn RFC 6979), hoặc dùng EdDSA vốn đã làm sẵn việc đó. Không còn phụ thuộc vào may rủi của bộ sinh số ngẫu nhiên.\n\n## 3. DSS ngày nay\n\nBản hiện hành là **FIPS 186-5**, ban hành tháng 2/2023. Chuẩn này giữ RSA, ECDSA, thêm EdDSA, và **không còn cho phép tạo chữ ký mới bằng DSA**; DSA chỉ được dùng để kiểm tra chữ ký đã ký từ trước. Vì vậy khi đề cương viết \"chuẩn DSS\", hãy hiểu là cả bộ chuẩn, và khi làm hệ thống mới thì chọn ECDSA hoặc EdDSA.\n\n> [!TIP] Soi hai chữ ký cạnh nhau\n> Khi kiểm tra một hệ thống dùng DSA hoặc ECDSA, chỉ cần tìm xem có hai chữ ký nào trùng nửa đầu (số r) không. Trùng là báo động đỏ.\n\n> [!WARNING] Lỗi hay gặp\n> Nói \"DSA an toàn vì khóa dài\". Khóa dài không cứu được một lần sinh k cẩu thả. Trong mật mã, lỗi thường nằm ở cách dùng, không ở toán.\n\n> Nguồn: [NIST, FIPS 186-5, 2/2023](https://csrc.nist.gov/news/2023/nist-releases-fips-186-5-and-sp-800-186); phần còn lại là kiến thức chung, ví dụ chạy lại bằng Python 3.13.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i05_ecdsa",
      "moduleId": "sec_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.4: Chữ ký trên đường cong elliptic",
      "summary": "Cộng điểm trên một đường cong nhỏ, ECDSA từng bước và vì sao khóa 256 bit đủ thay khóa 3.072 bit.",
      "externalUrl": "https://www.youtube.com/watch?v=Br8o9KnyPJI",
      "contentText": "> Câu hỏi của bài: **vì sao chữ ký trên điện thoại của bạn ngắn gấp sáu lần mà vẫn mạnh ngang RSA?**\n\nHọc xong bài này, bạn thực hiện được phép cộng điểm trên đường cong nhỏ, ký và kiểm tra ECDSA, so sánh kích thước với RSA *(CLO1, CLO4)*.\n\n## 1. Một phép \"cộng\" lạ\n\nĐường cong elliptic trong mật mã là tập các cặp số (x; y) thỏa một phương trình theo mod p. Ta dùng đường cong nhỏ y × y = x × x × x + 2x + 2 theo mod 17. Hai điểm \"cộng\" với nhau ra một điểm thứ ba theo công thức, và cộng một điểm G với chính nó nhiều lần sẽ đi một vòng 19 bước:\n\n```text\n 1G=(5;1)    2G=(6;3)    3G=(10;6)   4G=(3;1)    5G=(9;16)\n 6G=(16;13)  7G=(0;6)    8G=(13;7)   9G=(7;6)   10G=(7;11)\n11G=(13;10) 12G=(0;11)  13G=(16;4)  14G=(9;1)   15G=(3;16)\n16G=(10;11) 17G=(6;14)  18G=(5;16)  19G = start again (O)\n```\n\nBiết d thì tính d × G rất nhanh bằng cách nhân đôi liên tiếp. Biết G và d × G mà tìm d thì phải dò; với đường cong 256 bit, dò tới khi Mặt Trời tắt cũng chưa xong. Đó là logarit rời rạc trên đường cong elliptic, khó hơn hẳn bản dùng cho số thường, nên khóa ngắn hơn nhiều.\n\n## 2. ECDSA từng bước\n\nECDSA chính là DSA với phép nhân lũy thừa được thay bằng phép cộng điểm.\n\n> [!EXAMPLE] Ví dụ 6: Khôi ký bản cập nhật\n> **Khóa:** bí mật d = 7, công khai Q = 7G = (0; 6). Giá trị băm h = 11.\n>\n> **Ký với k = 5:** 5G = (9; 16), nên r = 9. Nghịch đảo của 5 mod 19 là 4. s = (11 + 7 × 9) × 4 = 296, chia 19 dư 11. Chữ ký là (9; 11).\n>\n> **Kiểm tra:** w = 7 vì 11 × 7 = 77 = 4 × 19 + 1. u1 = 11 × 7 = 77, dư 1; u2 = 9 × 7 = 63, dư 6. Điểm 1G + 6Q = 1G + 42G = 43G = 5G = (9; 16). Hoành độ 9 bằng r, hợp lệ.\n>\n> **Rút ra:** người kiểm tra không biết 7 và 5, chỉ cộng các điểm công khai. Họ không tính được \"43G\" như ta, nhưng vẫn tới đúng điểm đó.\n\n## 3. So sánh bằng số\n\n| | RSA 3.072 bit | ECDSA P-256 |\n| :--- | ---: | ---: |\n| Khóa công khai | 384 byte | 64 byte |\n| Chữ ký | 384 byte | 64 byte |\n| Mức an toàn | 128 bit | 128 bit |\n\nTốc độ đo trên cùng máy ngày 27/12/2026: P-256 ký được 52.922 lần mỗi giây, RSA 2.048 bit (yếu hơn) chỉ 3.742 lần. Khi kiểm tra thì ngược lại: RSA 69.364 lần, P-256 16.643 lần. Vì vậy thứ ký ít, kiểm nhiều như chứng thư gốc vẫn hay dùng RSA; điện thoại và máy chủ web ký liên tục thì dùng đường cong.\n\nTrong FIPS 186-5 còn có **EdDSA** (Ed25519): cùng ý tưởng đường cong, k được tính tự động từ khóa và văn bản nên không thể dùng lại nhầm. Đây là lựa chọn tốt cho phần mềm mới.\n\n> [!TIP] Xem chữ ký của một trang web\n> Bấm vào biểu tượng cạnh địa chỉ trên trình duyệt, mở chi tiết chứng thư, tìm dòng \"Signature algorithm\" và \"Public key\". Ghi lại của ba trang bạn hay dùng rồi so sánh.\n\n> [!WARNING] Lỗi hay gặp\n> Tự chọn tham số đường cong. Một đường cong chọn kém có thể bị giải trong vài phút. Chỉ dùng đường cong đã được chuẩn hóa: P-256, P-384, Curve25519.\n\n> Nguồn: kiến thức chung về ECDSA; ví dụ chạy lại bằng Python 3.13, tốc độ đo bằng OpenSSL 3.0.13.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i05_others",
      "moduleId": "sec_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.5: Lược đồ Shamir, Ong–Schnorr–Shamir và chữ ký có nén",
      "summary": "Dùng email làm khóa công khai, một lược đồ nhanh nhưng đã bị phá, và vì sao mọi chữ ký thật đều băm trước.",
      "externalUrl": "https://www.youtube.com/watch?v=2TJJYEFLm0g",
      "contentText": "> Câu hỏi của bài: **nếu địa chỉ email chính là khóa công khai thì có cần danh bạ khóa nữa không?**\n\nHọc xong bài này, bạn trình bày ý tưởng chữ ký dựa trên danh tính của Shamir, kiểm được một chữ ký Ong–Schnorr–Shamir và tính lợi ích của chữ ký có nén *(CLO1, CLO2)*.\n\n## 1. Shamir: danh tính là khóa công khai\n\nĐề cương ghi \"lược đồ Shamir\" mà không nói rõ bản nào. Khóa học chọn **chữ ký dựa trên danh tính** ông đề xuất năm 1984, vì ý tưởng vẫn còn được dùng. Một trung tâm tin cậy có khóa RSA (n; e; d). Người có danh tính i (ví dụ giá trị băm của email) tới trung tâm nhận khóa bí mật g = i mũ d mod n. Từ đó, ai biết email là kiểm được chữ ký, không cần tra danh bạ.\n\n```text\nSign m:   pick random r;  t = r^e mod n\n          f = hash(t, m);  s = g * r^f mod n\nVerify:   s^e  must equal  i * t^f   (mod n)\n```\n\n> [!EXAMPLE] Ví dụ 7: Ký bằng danh tính 42\n> **Trung tâm:** n = 299, e = 5, d = 53, cấp cho danh tính 42 khóa g = 217.\n>\n> **Ký:** chọn r = 2: t = 2 mũ 5 = 32. Giả sử giá trị băm f = 3: s = 217 × 8 = 1.736, chia 299 dư 241.\n>\n> **Kiểm tra:** 241 mũ 5 mod 299 = 258, và 42 × 32 mũ 3 mod 299 = 258. Khớp.\n>\n> **Rút ra:** rất tiện, nhưng trung tâm biết khóa của **mọi người** và có thể ký thay họ. Đây là lý do nó hợp với một công ty hơn là với cả một quốc gia.\n\n## 2. Ong–Schnorr–Shamir: nhanh, và đã hỏng\n\nLược đồ OSS (1984) chỉ cần vài phép nhân để ký và kiểm tra. Khóa bí mật là k; khóa công khai là n và h = -1/(k × k) mod n. Muốn ký M, chọn r ngẫu nhiên và tính hai số S1, S2; người kiểm tra xem S1 × S1 + h × S2 × S2 có bằng M theo mod n không.\n\n> [!EXAMPLE] Ví dụ 8: Kiểm một chữ ký OSS\n> **Khóa:** n = 299, k = 10, h = 296. Thật vậy, 296 × 100 = 29.600, chia 299 dư 298, tức -1.\n>\n> **Chữ ký của M = 42:** S1 = 21, S2 = 100.\n>\n> **Kiểm tra:** 21 × 21 = 441; 296 × 100 × 100 = 2.960.000; tổng 2.960.441, chia 299 dư 42. Hợp lệ.\n>\n> **Rút ra:** rất nhanh. Nhưng ngay năm 1984, John Pollard tìm ra cách giải phương trình này mà **không cần tách n**, nên ai cũng giả được chữ ký. OSS không còn được dùng.\n\nBài học đáng giá hơn công thức: một lược đồ chỉ đáng tin khi việc phá nó **đã được chứng minh** là khó như một bài toán nổi tiếng, và khi nhiều người giỏi đã cố phá trong nhiều năm.\n\n## 3. Chữ ký có nén\n\n\"Nén\" ở đây nghĩa là băm văn bản trước rồi ký giá trị băm. Không nén, văn bản dài phải cắt thành nhiều mẩu và ký từng mẩu.\n\n> [!EXAMPLE] Ví dụ 9: Ký một hợp đồng 2 MB\n> **Không nén:** 2.000.000 / 255 byte mỗi mẩu là 7.844 chữ ký RSA 2.048 bit. Với 3.742 chữ ký mỗi giây, mất 2,1 giây và thêm khoảng 2 MB chữ ký.\n>\n> **Có nén:** băm một lần rồi ký một lần, chữ ký 256 byte, chưa tới một phần nghìn giây cho phần ký.\n>\n> **Rút ra:** nén còn an toàn hơn: khi ký từng mẩu, kẻ xấu có thể đảo thứ tự hoặc bỏ bớt mẩu mà từng chữ ký vẫn đúng.\n\n> [!TIP] Câu hỏi kiểm tra một lược đồ lạ\n> \"Nó dựa trên bài toán khó nào, ai đã chứng minh, chuẩn nào ghi nhận, bao nhiêu năm chưa bị phá?\" Thiếu một câu trả lời là chưa nên dùng.\n\n> [!WARNING] Lỗi hay gặp\n> Băm bằng hàm yếu rồi ký bằng khóa mạnh. Chữ ký RSA 4.096 bit trên giá trị MD5 vẫn giả được, vì kẻ xấu chỉ cần tìm hai văn bản cùng giá trị MD5.\n\n> Nguồn: kiến thức chung về các lược đồ chữ ký; ví dụ đã chạy lại bằng Python 3.13.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Với n = 299, e = 5, chữ ký 87 có hợp lệ cho văn bản 3 không?\n2. ECDSA trên đường cong ở Bài 5.4 với d = 3, k = 2, h = 5. Tìm r và s.\n3. Hai chữ ký DSA có r giống nhau. Bạn báo cáo điều gì và yêu cầu làm gì?\n\n> [!NOTE] Đáp án\n> Câu 1: 87 mũ 5 mod 299 = 3, hợp lệ. Câu 2: 2G = (6; 3) nên r = 6; nghịch đảo của 2 mod 19 là 10; s = (5 + 3 × 6) × 10 = 230, dư 2; chữ ký (6; 2). Câu 3: báo rằng k đã bị dùng lại, coi khóa bí mật như đã lộ; yêu cầu thu hồi chứng thư, tạo khóa mới và chuyển sang cách sinh k xác định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i05_fc",
      "moduleId": "sec_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Lược đồ chữ ký số (9 thẻ)",
      "summary": "RSA, ElGamal, DSS, ECDSA, Shamir, OSS.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sec_fc05_1",
            "front": "Ký dùng khóa nào?",
            "back": "Khóa bí mật của người ký"
          },
          {
            "id": "sec_fc05_2",
            "front": "Chữ ký RSA",
            "back": "S = h mũ d mod n; kiểm tra S mũ e mod n = h"
          },
          {
            "id": "sec_fc05_3",
            "front": "Chữ ký ElGamal",
            "back": "Cặp (r; s), dựa trên logarit rời rạc"
          },
          {
            "id": "sec_fc05_4",
            "front": "DSS",
            "back": "Bộ chuẩn chữ ký của NIST, bản hiện hành là FIPS 186-5"
          },
          {
            "id": "sec_fc05_5",
            "front": "Dùng lại k",
            "back": "Hai chữ ký cùng r làm lộ khóa bí mật"
          },
          {
            "id": "sec_fc05_6",
            "front": "ECDSA",
            "back": "DSA trên đường cong elliptic, khóa 256 bit mạnh ngang RSA 3.072 bit"
          },
          {
            "id": "sec_fc05_7",
            "front": "Chữ ký dựa trên danh tính",
            "back": "Email hay tên là khóa công khai, trung tâm cấp khóa bí mật"
          },
          {
            "id": "sec_fc05_8",
            "front": "Ong–Schnorr–Shamir",
            "back": "Nhanh nhưng đã bị phá năm 1984"
          },
          {
            "id": "sec_fc05_9",
            "front": "Chữ ký có nén",
            "back": "Băm văn bản trước, ký giá trị băm"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i05_quiz",
      "moduleId": "sec_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Lược đồ chữ ký số (8 câu • 18 phút)",
      "summary": "Kiểm tra RSA, ElGamal, DSS, ECDSA và chữ ký có nén.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "sec_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Để kiểm tra chữ ký của Mai trên hợp đồng, cần khóa nào?",
            "options": [
              {
                "id": "a",
                "text": "Khóa bí mật của Mai"
              },
              {
                "id": "b",
                "text": "Khóa bí mật của người kiểm tra"
              },
              {
                "id": "c",
                "text": "Khóa công khai của Mai"
              },
              {
                "id": "d",
                "text": "Không cần khóa"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ai cũng có thể kiểm tra vì khóa công khai được công bố.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sec_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Lược đồ chữ ký nào đã bị phá và không còn được dùng?",
            "options": [
              {
                "id": "a",
                "text": "Ong–Schnorr–Shamir"
              },
              {
                "id": "b",
                "text": "ECDSA"
              },
              {
                "id": "c",
                "text": "RSA-PSS"
              },
              {
                "id": "d",
                "text": "EdDSA"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Pollard tìm ra cách giải phương trình của nó mà không cần tách thừa số.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sec_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao phải băm văn bản trước khi ký RSA?",
            "options": [
              {
                "id": "a",
                "text": "Để giấu nội dung"
              },
              {
                "id": "b",
                "text": "Để chặn việc nhân các chữ ký và để ký nhanh"
              },
              {
                "id": "c",
                "text": "Để không cần khóa bí mật"
              },
              {
                "id": "d",
                "text": "Để chữ ký dài hơn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giá trị băm phá vỡ quan hệ nhân, và chỉ cần ký một lần cho tệp dài bất kỳ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sec_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Theo FIPS 186-5, DSA còn được dùng để làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Ký mọi văn bản mới"
              },
              {
                "id": "b",
                "text": "Mã hóa email"
              },
              {
                "id": "c",
                "text": "Lưu mật khẩu"
              },
              {
                "id": "d",
                "text": "Kiểm tra chữ ký đã ký từ trước"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chữ ký mới dùng RSA, ECDSA hoặc EdDSA.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sec_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Hai chữ ký ECDSA của cùng một máy chủ có số r giống hệt nhau. Việc cần làm trước tiên là gì?",
            "options": [
              {
                "id": "a",
                "text": "Bỏ qua, vì đó là chuyện bình thường"
              },
              {
                "id": "b",
                "text": "Ký lại hai văn bản bằng khóa cũ"
              },
              {
                "id": "c",
                "text": "Tăng dung lượng máy chủ"
              },
              {
                "id": "d",
                "text": "Coi khóa bí mật đã lộ, thay khóa và thu hồi chứng thư"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cùng r nghĩa là cùng k; từ hai chữ ký công khai tính được khóa bí mật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sec_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "RSA có n = 33, e = 3, d = 7. Chữ ký của h = 2 là số nào?",
            "options": [
              {
                "id": "a",
                "text": "8"
              },
              {
                "id": "b",
                "text": "14"
              },
              {
                "id": "c",
                "text": "29"
              },
              {
                "id": "d",
                "text": "2"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "2 mũ 7 = 128; 128 - 3 × 33 = 29.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sec_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Trên đường cong có vòng 19 điểm, 12G + 10G bằng điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "3G"
              },
              {
                "id": "b",
                "text": "22G"
              },
              {
                "id": "c",
                "text": "2G"
              },
              {
                "id": "d",
                "text": "19G"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "12 + 10 = 22 và 22 - 19 = 3.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sec_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi giây máy chủ ký được 50.000 lần bằng P-256, mỗi lần khách truy cập cần 1 chữ ký. Bao nhiêu phần trăm công suất dùng cho 2.000 lượt mỗi giây?",
            "options": [
              {
                "id": "a",
                "text": "0,4%"
              },
              {
                "id": "b",
                "text": "4%"
              },
              {
                "id": "c",
                "text": "40%"
              },
              {
                "id": "d",
                "text": "25%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "2.000 / 50.000 = 4%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i06_pki",
      "moduleId": "sec_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Chứng thư số, PKI và quản lý khóa",
      "summary": "Ai bảo đảm khóa công khai này là của Mai, chuỗi tin cậy, thu hồi, và vòng đời của một khóa.",
      "externalUrl": "https://www.youtube.com/watch?v=T4Df5_cojAs",
      "contentText": "> Câu hỏi của bài: **ổ khóa trên thanh địa chỉ có nghĩa là trang web này đáng tin không?**\n\nHọc xong bài này, bạn giải thích chứng thư số và chuỗi tin cậy, đọc lỗi chứng thư, lập được kế hoạch vòng đời khóa *(CLO1, CLO4)*.\n\n## 1. Mắt xích còn thiếu\n\nChương 5 kiểm tra được chữ ký **nếu** ta có đúng khóa công khai của Mai. Nhưng kẻ xấu có thể đưa khóa của họ và nói \"đây là khóa của Mai\". Cần một bên thứ ba được tin cậy đứng ra xác nhận. Bên đó là **tổ chức chứng thực** (CA), và lời xác nhận là **chứng thư số**: một tệp ghi tên chủ, khóa công khai, thời hạn, mục đích, và được CA ký.\n\nCA gốc hiếm khi ký trực tiếp. Nó ký cho CA trung gian, CA trung gian ký cho trang web. Trình duyệt đi ngược chuỗi này tới một CA gốc có sẵn trong máy. Toàn bộ con người, quy trình, phần mềm và quy định quanh đó gọi là **hạ tầng khóa công khai (PKI)**.\n\n```text\n$ openssl verify -CAfile ca.crt shop.crt\nshop.crt: OK\n$ openssl verify shop.crt                      (root not trusted)\nerror 20: unable to get local issuer certificate\n$ openssl verify -CAfile ca.crt -attime ... shop.crt  (60 days on)\nerror 10: certificate has expired\n```\n\nBa dòng trên là kết quả chạy thật với một CA thử nghiệm. Khi gặp cảnh báo chứng thư, hãy phân biệt: **không rõ ai cấp** (có thể là kẻ đứng giữa), **hết hạn** (thường là quên gia hạn), hay **sai tên miền** (có thể là trang giả).\n\n> [!EXAMPLE] Ví dụ 1: Phải gia hạn bao nhiêu lần?\n> **Dữ liệu:** thời hạn tối đa của chứng thư TLS công khai là 200 ngày từ 15/3/2026, 100 ngày từ 15/3/2027, 47 ngày từ 15/3/2029. Sen Nhỏ có 6 tên miền phụ.\n>\n> **Tính số lần mỗi năm:** 365 / 200 = 1,8; 365 / 100 = 3,7; 365 / 47 = 7,8. Nhân 6 tên miền: từ khoảng 11 lên khoảng 47 lần.\n>\n> **Rút ra:** không thể gia hạn bằng tay và trí nhớ nữa. Phải tự động hóa (giao thức ACME) và đặt cảnh báo trước 14 ngày.\n\n## 2. Ổ khóa nói gì và không nói gì\n\nỔ khóa chỉ nói: bạn đang nối kín với **đúng tên miền** trên thanh địa chỉ. Nó không nói người đứng sau tên miền là người tốt. Trang giả mạo \"sen-nho-khuyenmai\" cũng xin được chứng thư miễn phí trong một phút. Thứ phải đọc là **tên miền**, không phải ổ khóa.\n\n## 3. Vòng đời của một khóa\n\n| Giai đoạn | Phải làm gì | Lỗi hay gặp |\n| :--- | :--- | :--- |\n| Sinh khóa | Dùng bộ sinh ngẫu nhiên của hệ điều hành hoặc thiết bị HSM | Khóa là một câu tự nghĩ ra |\n| Trao và lưu | Kho quản lý khóa, chỉ dịch vụ cần mới đọc được | Khóa nằm trong mã nguồn đưa lên GitHub |\n| Sử dụng | Mỗi khóa một việc, ghi nhật ký | Một khóa cho cả thử nghiệm lẫn chạy thật |\n| Đổi | Theo lịch, và ngay khi người giữ nghỉ việc | Không ai biết đổi thế nào |\n| Thu hồi, hủy | Báo CA thu hồi chứng thư, xóa mọi bản sao | Còn bản sao trong email cũ |\n\n> [!TIP] Diễn tập đổi khóa\n> Chọn một khóa ít quan trọng và thử đổi trong giờ vắng. Nếu mất hơn một giờ hoặc phải gọi người đã nghỉ việc, bạn vừa tìm ra rủi ro lớn nhất của mình.\n\n> [!WARNING] Lỗi hay gặp\n> Bấm \"vẫn tiếp tục\" khi thấy cảnh báo chứng thư trên wifi công cộng. Đó đúng là lúc cảnh báo có ý nghĩa nhất.\n\n> Nguồn: [DigiCert về thời hạn chứng thư TLS](https://www.digicert.com/blog/tls-certificate-lifetimes-will-officially-reduce-to-47-days); kết quả openssl chạy ngày 27/12/2026.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i06_uses",
      "moduleId": "sec_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Ứng dụng của chữ ký số",
      "summary": "Bảy nơi chữ ký số làm việc mỗi ngày, ba cách giữ khóa ký, và dấu thời gian cho hợp đồng.",
      "externalUrl": "https://www.youtube.com/watch?v=Wxv_CeRsjDE",
      "contentText": "> Câu hỏi của bài: **hôm nay bạn đã dùng chữ ký số mấy lần mà không biết?**\n\nHọc xong bài này, bạn kể được các ứng dụng của chữ ký số, phân biệt chữ ký điện tử với chữ ký số và chọn cách giữ khóa phù hợp *(CLO1, CLO3, CLO4)*.\n\n## 1. Điện tử hay số?\n\n**Chữ ký điện tử** là khái niệm pháp lý rộng: dữ liệu điện tử gắn với một thông điệp để xác nhận người ký và sự chấp thuận của họ. **Chữ ký số** là một loại trong đó, dùng cặp khóa bất đối xứng. Mọi chữ ký số là chữ ký điện tử, chiều ngược lại thì không. Bấm \"Tôi đồng ý\", nhập OTP, vẽ ngón tay lên màn hình đều không phải chữ ký số.\n\n## 2. Bảy ứng dụng\n\n| Ứng dụng | Ai ký | Người dùng nhận được gì |\n| :--- | :--- | :--- |\n| Truy cập trang web HTTPS | Máy chủ và CA | Đúng trang web |\n| Cập nhật ứng dụng | Nhà phát triển | Bản cập nhật không bị cài mã độc |\n| Hóa đơn điện tử | Người bán | Hóa đơn không bị sửa |\n| Hợp đồng điện tử | Các bên | Bằng chứng khi tranh chấp |\n| Kê khai thuế, bảo hiểm | Doanh nghiệp | Không phải tới tận nơi |\n| Đăng nhập bằng passkey | Điện thoại của bạn | Không có mật khẩu để lộ |\n| Email doanh nghiệp (DKIM) | Máy chủ email | Nhận ra thư mạo danh |\n\nMỗi lần mở điện thoại xem báo và cập nhật một ứng dụng, bạn đã dựa vào hàng chục chữ ký số.\n\n## 3. Khóa ký nằm ở đâu?\n\n| Cách | Ưu điểm | Điểm yếu |\n| :--- | :--- | :--- |\n| USB token | Khóa không rời khỏi thiết bị | Mất, hỏng, cho mượn; khó dùng trên điện thoại |\n| Trên điện thoại | Luôn mang theo, có sinh trắc học | Đổi máy phải cấp lại |\n| Ký từ xa | Khóa nằm trong thiết bị bảo mật của nhà cung cấp, ký được trên mọi máy | Phụ thuộc nhà cung cấp và cách xác nhận người ký |\n\n> [!EXAMPLE] Ví dụ 2: Hợp đồng điện tử có đáng làm không?\n> **Dữ liệu:** Sen Nhỏ ký 40 hợp đồng mỗi tháng với nhà cung cấp và người sáng tạo nội dung. Bản giấy tốn 85 nghìn đồng (in, chuyển phát hai chiều, lưu) và 6 ngày. Bản điện tử tốn 12 nghìn đồng và 1 ngày, phí nền tảng 500 nghìn đồng mỗi tháng.\n>\n> **Tính:** giấy: 40 × 85 = 3.400; điện tử: 40 × 12 + 500 = 980. Tiết kiệm 2.420 nghìn đồng mỗi tháng.\n>\n> **Rút ra:** tiền tiết kiệm nhỏ, nhưng rút 5 ngày cho mỗi hợp đồng giúp chiến dịch chạy kịp mùa bán. Điểm hòa vốn chỉ là 500 / 73, khoảng 7 hợp đồng mỗi tháng.\n\n## 4. Dấu thời gian\n\nChữ ký chứng minh **ai** ký, không tự chứng minh **khi nào**, vì đồng hồ máy tính chỉnh được. **Dấu thời gian** do bên cung cấp dịch vụ tin cậy ký lên giá trị băm của văn bản và giờ hiện tại. Nó giải quyết hai việc: chống ký lùi ngày, và chứng minh văn bản được ký **khi chứng thư còn hiệu lực**, để vài năm sau chứng thư hết hạn thì hợp đồng vẫn kiểm được.\n\n> [!TIP] Kiểm một tệp PDF đã ký\n> Mở bằng phần mềm đọc PDF có bảng \"Signatures\", xem ba điều: tên trong chứng thư, tài liệu có bị sửa sau khi ký không, có dấu thời gian không. Bản in ra giấy thì không kiểm được chữ ký số.\n\n> [!WARNING] Lỗi hay gặp\n> Đưa USB token và mã PIN cho kế toán \"ký giúp\". Về mặt kỹ thuật, mọi văn bản họ ký là văn bản do bạn ký. Hãy ủy quyền bằng văn bản và cấp chứng thư riêng cho người được ủy quyền.\n\n> Nguồn: [Luật Giao dịch điện tử, văn bản hợp nhất](https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/3/36-vbhn-vpqh.pdf), Điều 3; chi phí hợp đồng là giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i06_laws",
      "moduleId": "sec_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Luật chữ ký số ở một số nước",
      "summary": "Ba trường phái luật, so sánh Liên minh châu Âu, Hoa Kỳ, Trung Quốc, Singapore, Nhật Bản, và bài toán ký xuyên biên giới.",
      "externalUrl": "https://www.youtube.com/watch?v=z8BLpJgLQKk",
      "contentText": "> Câu hỏi của bài: **hợp đồng ký số ở Hà Nội mang sang Berlin thì có giá trị không?**\n\nHọc xong bài này, bạn so sánh cách các nước công nhận chữ ký điện tử và nêu được các bước chuẩn bị khi ký với đối tác nước ngoài *(CLO1, CLO2, CLO5)*.\n\n## 1. Ba trường phái\n\n- **Mở, trung lập công nghệ:** luật chỉ nói không được phủ nhận một chữ ký chỉ vì nó là điện tử; mạnh hay yếu do tòa xét. Hoa Kỳ theo hướng này.\n- **Quy định chặt:** chỉ công nhận một loại công nghệ do nhà nước cấp phép. Nhiều nước từng bắt đầu như vậy.\n- **Hai tầng:** mọi chữ ký điện tử đều có thể dùng làm chứng cứ, riêng loại bảo đảm cao thì **đương nhiên ngang chữ ký tay**. Liên minh châu Âu, Singapore và Việt Nam hiện nay gần với nhóm này.\n\n## 2. So sánh\n\n| Nơi | Luật chính | Điểm đáng nhớ |\n| :--- | :--- | :--- |\n| Liên minh châu Âu | Quy định eIDAS, sửa đổi bởi Quy định 2024/1183 từ ngày 20/5/2024 | Ba mức: đơn giản, nâng cao, đủ điều kiện (QES). QES ngang chữ ký tay ở 27 nước |\n| Hoa Kỳ | Luật ESIGN năm 2000 và luật mẫu UETA năm 1999, được 47 bang áp dụng | Không bắt buộc công nghệ; di chúc và một số thông báo có thể bị loại trừ |\n| Trung Quốc | Luật Chữ ký điện tử | Có giá trị, nhưng theo Dropbox (3/2025) tòa án vẫn dựa nhiều vào giấy |\n| Singapore | Luật Giao dịch điện tử | Chữ ký điện tử an toàn được suy đoán ngang chữ ký tay; loại trừ di chúc, mua bán nhà đất |\n| Nhật Bản | Luật Chữ ký điện tử và chứng thực năm 2000 | Một số chữ ký cần chứng thực của tổ chức được chính phủ công nhận |\n\nChâu Âu đang đi thêm một bước: tới cuối tháng 12/2026 mỗi nước thành viên phải cung cấp **ví định danh số**, kèm chữ ký đủ điều kiện miễn phí cho cá nhân dùng ngoài mục đích nghề nghiệp; nhiều doanh nghiệp phải chấp nhận ví này từ cuối tháng 12/2027. Người bán hàng sang châu Âu nên theo dõi.\n\n## 3. Ký với đối tác nước ngoài\n\nKhông có hiệp ước nào làm cho mọi chữ ký có giá trị khắp nơi. Hãy xử lý theo thứ tự:\n\n1. **Loại hợp đồng có bị loại trừ không?** Nhà đất, di chúc, giấy tờ cần công chứng thường có luật riêng.\n2. **Chọn luật áp dụng và nơi giải quyết tranh chấp**, ghi vào hợp đồng.\n3. **Thêm điều khoản chấp nhận ký điện tử:** loại chữ ký, nền tảng, cách kiểm tra, ai giữ bản gốc.\n4. **Hỏi luật sư ở nước kia** khi giá trị lớn. Một buổi tư vấn rẻ hơn một vụ kiện.\n\n> [!EXAMPLE] Ví dụ 3: Sen Nhỏ ký với nhà phân phối ở Đức\n> **Tình huống:** hợp đồng phân phối trị giá 1,8 tỷ đồng mỗi năm. Đối tác dùng chữ ký đủ điều kiện (QES), Mai dùng chữ ký số công cộng của Việt Nam.\n>\n> **Phân tích:** ở Đức, chữ ký của Mai chưa đương nhiên là QES, nên chỉ có giá trị chứng cứ. Luật Việt Nam (Điều 27) cho phía Việt Nam chọn chấp nhận chữ ký nước ngoài và tự chịu trách nhiệm về lựa chọn đó.\n>\n> **Rút ra:** hai bên thống nhất ký trên một nền tảng cấp QES cho cả hai người, ghi rõ trong hợp đồng, và giữ cả nhật ký xác thực lẫn dấu thời gian.\n\n> [!TIP] Đọc luật như đọc chính sách trả hàng\n> Tìm ba thứ: phạm vi, ngoại lệ, điều kiện để được bảo vệ. Phần còn lại đọc khi cần.\n\n> [!WARNING] Lỗi hay gặp\n> Nghĩ rằng \"có giá trị pháp lý\" nghĩa là \"chắc chắn thắng kiện\". Luật chỉ bảo đảm chữ ký không bị gạt bỏ; bạn vẫn phải chứng minh ai ký và nội dung còn nguyên.\n\n> Nguồn: [Dropbox, 3/2025](https://www.dropbox.com/resources/electronic-signature-laws-around-the-world-a-look-at-esignature-laws-by-country); [Adobe về Singapore, 7/2026](https://helpx.adobe.com/legal/esignatures/regulations/singapore.html); [Garrigues về ví định danh châu Âu](https://www.garrigues.com/en_GB/garrigues-digital/european-digital-identity-wallet-now-has-timetable-tasks-be-completed-december). Bài này để học, không phải tư vấn pháp lý.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i06_vietnam",
      "moduleId": "sec_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Chữ ký số tại Việt Nam",
      "summary": "Luật Giao dịch điện tử, Nghị định 23/2025, ba loại chữ ký, điều kiện an toàn và việc cần làm khi lộ khóa.",
      "externalUrl": "https://www.youtube.com/watch?v=pcC5AAxoJlU",
      "contentText": "> Câu hỏi của bài: **chữ ký vẽ bằng ngón tay trên máy tính bảng của shipper có ngang chữ ký tay không?**\n\nHọc xong bài này, bạn phân loại chữ ký điện tử theo luật Việt Nam, nêu điều kiện để ngang chữ ký tay và lập quy trình dùng chữ ký số cho một cửa hàng *(CLO1, CLO2, CLO5)*.\n\n## 1. Khung pháp lý hiện nay\n\n| Văn bản | Nội dung | Hiệu lực |\n| :--- | :--- | :--- |\n| Luật Giao dịch điện tử số 20/2023/QH15 | Giá trị của thông điệp dữ liệu, chữ ký, hợp đồng điện tử | 1/7/2024 |\n| Nghị định 23/2025/NĐ-CP | Chữ ký điện tử và dịch vụ tin cậy; thay Nghị định 130/2018 | 10/4/2025 |\n| Nghị định 15/2026 | Sửa đổi Nghị định 23/2025 | 14/1/2026 |\n\nĐề cương được viết năm 2022, khi Luật năm 2005 và Nghị định 130/2018 còn áp dụng. Tài liệu cũ dẫn hai văn bản đó nay chỉ còn giá trị tham khảo lịch sử.\n\n## 2. Ba loại chữ ký theo phạm vi sử dụng (Điều 22)\n\n1. **Chữ ký điện tử chuyên dùng:** do một tổ chức tạo ra, chỉ dùng trong hoạt động của chính tổ chức đó.\n2. **Chữ ký số công cộng:** dùng trong hoạt động công cộng, được bảo đảm bằng chứng thư chữ ký số công cộng. Đây là loại cá nhân và doanh nghiệp mua hoặc đăng ký.\n3. **Chữ ký số chuyên dùng công vụ:** dùng trong hoạt động công vụ của cơ quan nhà nước.\n\n**Khi nào ngang chữ ký tay?** Theo Điều 23, chữ ký số, và chữ ký điện tử chuyên dùng bảo đảm an toàn, có giá trị pháp lý tương đương chữ ký của cá nhân trong văn bản giấy. Các loại khác không bị phủ nhận giá trị chỉ vì là điện tử, nhưng người đưa ra phải tự chứng minh. Vậy nét vẽ trên máy tính bảng của shipper **không** đương nhiên ngang chữ ký tay; nó là một chứng cứ, mạnh hay yếu tùy dữ liệu đi kèm như vị trí, giờ, ảnh.\n\n**Điều kiện của chữ ký số (Điều 22 khoản 3)**, viết gọn: xác nhận được người ký và sự chấp thuận; dữ liệu ký chỉ gắn với nội dung được chấp thuận; chỉ người ký kiểm soát tại thời điểm ký; mọi thay đổi sau khi ký đều phát hiện được; có chứng thư hợp lệ; phương tiện ký không làm lộ khóa. Bạn nhận ra ngay toán học của Chương 4 và 5 đằng sau từng dòng.\n\n## 3. Con số và dịch vụ\n\nThời hạn tối đa của chứng thư theo Nghị định 23/2025: chứng thư gốc quốc gia 25 năm; dịch vụ chứng thực chữ ký số công cộng 10 năm; dịch vụ cấp dấu thời gian 5 năm; **chứng thư của thuê bao 3 năm**. Khi phát hiện dấu hiệu lộ khóa, nhà cung cấp phải báo cáo trong 24 giờ.\n\nCá nhân hiện có thể đăng ký chữ ký số ký từ xa ngay trong ứng dụng VNeID với một số nhà cung cấp; video của bài hướng dẫn từng bước. Theo bài đăng trên Báo Mới tháng 9/2026, cả nước đã có hơn 33,6 triệu chứng thư.\n\n> [!EXAMPLE] Ví dụ 4: Chứng thư hết hạn giữa hợp đồng\n> **Tình huống:** Mai ký hợp đồng thuê kho 5 năm ngày 1/3/2026. Chứng thư của Mai cấp ngày 1/6/2024, hạn 3 năm, tức tới 1/6/2027.\n>\n> **Phân tích:** ngày ký nằm trong hạn, nên chữ ký hợp lệ. Hợp đồng còn chạy tới 2031 dù chứng thư đã hết hạn.\n>\n> **Rút ra:** phải chứng minh được **ngày ký**. Không có dấu thời gian thì năm 2030 bên kia có thể nói hợp đồng ký sau khi chứng thư hết hạn.\n\n## 4. Lợi ích, rủi ro, và quy trình cho cửa hàng\n\n| Lợi ích | Rủi ro | Cách giảm |\n| :--- | :--- | :--- |\n| Ký từ xa, nhanh, rẻ | Bị lừa bấm xác nhận trên điện thoại | Đọc tên văn bản trước khi xác nhận |\n| Phát hiện mọi sửa đổi | Ký nhầm bản cũ | Kiểm số phiên bản |\n| Chống chối bỏ | Người khác giữ token ký thay | Mỗi người một chứng thư, có ủy quyền |\n| Lưu trữ gọn | Nền tảng ngừng hoạt động | Tải bản gốc kèm chữ ký về lưu riêng |\n\nNếu nghi lộ khóa: báo nhà cung cấp tạm dừng chứng thư **ngay**, liệt kê văn bản đã ký từ lúc nghi ngờ, báo đối tác, rồi mới tìm nguyên nhân. Thứ tự này đáng dán cạnh máy.\n\n> [!TIP] Tra văn bản còn hiệu lực\n> Trước khi trích một nghị định, tìm số hiệu trên cổng thông tin của Chính phủ và đọc dòng \"Tình trạng hiệu lực\". Văn bản về chữ ký số thay đổi nhiều trong hai năm 2025 và 2026.\n\n> [!WARNING] Lỗi hay gặp\n> Gọi mọi thứ là \"chữ ký số\". Ảnh chữ ký dán vào PDF, mã OTP hay nút \"Đồng ý\" có thể là chữ ký điện tử hoặc cách xác nhận khác, với giá trị chứng minh rất khác nhau.\n\n> Nguồn: [Luật Giao dịch điện tử, văn bản hợp nhất](https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/3/36-vbhn-vpqh.pdf); [Chính phủ về Nghị định 23/2025](https://xaydungchinhsach.chinhphu.vn/nghi-dinh-so-23-2025-nd-cp-quy-dinh-ve-chu-ky-dien-tu-va-dich-vu-tin-cay-119250225073330307.htm); [FastCA](https://fastca.vn/nd-23-2025-nd-cp-ve-chu-ky-dien-tu-va-dich-vu-tin-cay); [VBPO, 11/2026](https://vbpo.com.vn/chu-ky-so-la-gi/); [Báo Mới, 9/2026](https://baomoi.com/chu-ky-so-vuot-33-6-trieu-chung-thu-dich-vu-tin-cay-chuyen-sang-do-giao-dich-c56138929.epi). Bài này để học, không phải tư vấn pháp lý.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Trình duyệt báo chứng thư \"chỉ hợp lệ cho shop-khac.example\" khi bạn mở trang Sen Nhỏ. Có những khả năng nào, bạn làm gì?\n2. Một công ty ký 25 hợp đồng mỗi tháng, giấy 90 nghìn đồng, điện tử 15 nghìn đồng cộng phí 600 nghìn đồng mỗi tháng. Tiết kiệm bao nhiêu?\n3. Nhân viên nhận hàng vẽ tay trên máy tính bảng. Kể ba dữ liệu nên lưu kèm để tăng giá trị chứng minh.\n\n> [!NOTE] Đáp án\n> Câu 1: máy chủ cấu hình nhầm, bạn gõ sai địa chỉ, hoặc có kẻ đứng giữa; không nhập gì cả, kiểm tên miền và báo cửa hàng qua kênh khác. Câu 2: 2.250 - 975 = 1.275 nghìn đồng mỗi tháng. Câu 3: ví dụ thời điểm từ máy chủ, vị trí, ảnh kiện hàng, giá trị băm của biên nhận.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i06_fc",
      "moduleId": "sec_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Chứng thư, ứng dụng và luật (9 thẻ)",
      "summary": "PKI, dấu thời gian, luật các nước và Việt Nam.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sec_fc06_1",
            "front": "Chứng thư số",
            "back": "Tệp gắn tên chủ với khóa công khai, được CA ký"
          },
          {
            "id": "sec_fc06_2",
            "front": "CA",
            "back": "Tổ chức chứng thực, bên thứ ba được tin cậy"
          },
          {
            "id": "sec_fc06_3",
            "front": "PKI",
            "back": "Con người, quy trình, phần mềm và quy định quanh khóa công khai"
          },
          {
            "id": "sec_fc06_4",
            "front": "Thu hồi chứng thư",
            "back": "Hủy hiệu lực trước hạn, ví dụ khi lộ khóa"
          },
          {
            "id": "sec_fc06_5",
            "front": "Dấu thời gian",
            "back": "Chứng minh văn bản tồn tại vào thời điểm nào"
          },
          {
            "id": "sec_fc06_6",
            "front": "Chữ ký điện tử",
            "back": "Khái niệm pháp lý rộng, gồm cả chữ ký số"
          },
          {
            "id": "sec_fc06_7",
            "front": "QES",
            "back": "Chữ ký đủ điều kiện của châu Âu, ngang chữ ký tay"
          },
          {
            "id": "sec_fc06_8",
            "front": "Điều 23 Luật 20/2023",
            "back": "Chữ ký số có giá trị tương đương chữ ký tay trên giấy"
          },
          {
            "id": "sec_fc06_9",
            "front": "Thời hạn chứng thư thuê bao",
            "back": "Tối đa 3 năm theo Nghị định 23/2025"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i06_quiz",
      "moduleId": "sec_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Chứng thư, ứng dụng và luật (7 câu • 15 phút)",
      "summary": "Kiểm tra PKI, ứng dụng, luật các nước và luật Việt Nam.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "sec_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Chứng thư số xác nhận điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Trang web bán hàng tốt"
              },
              {
                "id": "b",
                "text": "Máy tính không có virus"
              },
              {
                "id": "c",
                "text": "Khóa công khai này thuộc về chủ được ghi tên"
              },
              {
                "id": "d",
                "text": "Mật khẩu đủ mạnh"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "CA ký lên mối liên hệ giữa tên và khóa công khai.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sec_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Theo Luật Giao dịch điện tử của Việt Nam, chữ ký số có giá trị thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Tương đương chữ ký của cá nhân trên văn bản giấy"
              },
              {
                "id": "b",
                "text": "Chỉ dùng được trong công ty"
              },
              {
                "id": "c",
                "text": "Không có giá trị nếu thiếu dấu đỏ"
              },
              {
                "id": "d",
                "text": "Chỉ có giá trị trong 24 giờ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đó là quy định tại Điều 23.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sec_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Ổ khóa trên trình duyệt hiện bình thường nhưng tên miền lạ. Nên kết luận gì?",
            "options": [
              {
                "id": "a",
                "text": "Trang an toàn vì có ổ khóa"
              },
              {
                "id": "b",
                "text": "Kết nối kín, nhưng có thể đang nối với kẻ lừa đảo"
              },
              {
                "id": "c",
                "text": "Máy tính bị hỏng"
              },
              {
                "id": "d",
                "text": "CA đã phá sản"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chứng thư chỉ bảo đảm đúng tên miền; trang giả cũng xin được chứng thư.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sec_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao hợp đồng dài hạn nên có dấu thời gian?",
            "options": [
              {
                "id": "a",
                "text": "Để chữ ký ngắn hơn"
              },
              {
                "id": "b",
                "text": "Để giấu nội dung"
              },
              {
                "id": "c",
                "text": "Để không cần chứng thư"
              },
              {
                "id": "d",
                "text": "Để chứng minh đã ký khi chứng thư còn hiệu lực"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chứng thư thuê bao chỉ dài tối đa 3 năm, còn hợp đồng có thể dài hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sec_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Nghi ngờ khóa ký của công ty bị lộ. Việc làm trước tiên là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chờ điều tra xong nguyên nhân"
              },
              {
                "id": "b",
                "text": "Đổi mật khẩu wifi"
              },
              {
                "id": "c",
                "text": "Xóa mọi hợp đồng cũ"
              },
              {
                "id": "d",
                "text": "Yêu cầu nhà cung cấp tạm dừng chứng thư"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mỗi phút chậm trễ là thêm cơ hội để kẻ xấu ký thay bạn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sec_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Có 8 tên miền, chứng thư dài tối đa 47 ngày. Mỗi năm phải gia hạn khoảng bao nhiêu lần?",
            "options": [
              {
                "id": "a",
                "text": "Khoảng 8"
              },
              {
                "id": "b",
                "text": "Khoảng 16"
              },
              {
                "id": "c",
                "text": "Khoảng 62"
              },
              {
                "id": "d",
                "text": "Khoảng 376"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "365 / 47 = 7,8; 7,8 × 8 = 62.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sec_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Chứng thư cấp ngày 10/5/2025, dài tối đa theo Nghị định 23/2025. Văn bản nào ký hợp lệ về mặt thời hạn?",
            "options": [
              {
                "id": "a",
                "text": "Ký ngày 1/4/2028"
              },
              {
                "id": "b",
                "text": "Ký ngày 1/4/2025"
              },
              {
                "id": "c",
                "text": "Ký ngày 1/6/2028"
              },
              {
                "id": "d",
                "text": "Ký ngày 1/4/2029"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thuê bao dài tối đa 3 năm: từ 10/5/2025 tới 10/5/2028.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i06_signtalk",
      "moduleId": "sec_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Lợi ích và rủi ro của chữ ký số",
      "summary": "Tuần 5 và 6: minh họa ký và kiểm tra, nêu cơ sở pháp lý, đưa lời khuyên và thuyết trình 15 phút.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Khi chuẩn bị, nhóm được dùng AI để kiểm tra chính tả và gợi ý bố cục, nhưng mọi con số và điều luật phải do nhóm tự tra lại. Trang chiếu cuối ghi rõ AI đã giúp việc gì.\n\n## Yêu cầu\n\nVẫn nhóm cũ, chuẩn bị từ tuần 5, trình bày ở tuần 6. Đề tài theo đề cương: **lợi ích và rủi ro của chữ ký số trong giao dịch thương mại điện tử**, trình bày dưới dạng một lời khuyên cho Mai *(CLO1, CLO2, CLO3, CLO5)*:\n\n1. **Câu hỏi:** Sen Nhỏ có nên chuyển toàn bộ hợp đồng với nhà cung cấp và người sáng tạo nội dung sang ký số không?\n2. **Minh họa kỹ thuật:** ký và kiểm tra một tệp bằng OpenSSL, cho thấy bản sửa bị bắt (Bài 8.1 có đủ lệnh). Chuẩn bị sẵn ảnh màn hình để dự phòng.\n3. **Cơ sở pháp lý:** nêu Điều 22 và Điều 23 của Luật Giao dịch điện tử bằng lời của nhóm, và một trường hợp chữ ký **không** đương nhiên ngang chữ ký tay.\n4. **Bảng lợi ích và rủi ro:** ít nhất ba lợi ích có con số và ba rủi ro có cách giảm; so ba cách giữ khóa ở Bài 6.2.\n5. **Trình bày 15 phút, hỏi đáp 5 phút.** Mở bằng lời khuyên, kết bằng điều có thể làm nhóm đổi ý. Mọi thành viên đều nói.\n\n**Sản phẩm:** tối đa 10 trang chiếu, tệp minh họa gồm văn bản, chữ ký, khóa công khai (không có khóa bí mật), bảng phân công và danh sách nguồn. Thời lượng và số trang là gợi ý của khóa mở; tại trường, hãy theo quy định của giảng viên.\n\n> [!TIP] Cho lớp tự kiểm tra\n> Phát hai tệp gần giống nhau và khóa công khai, để lớp tự tìm bản nào bị sửa. Hai phút đó thuyết phục hơn mười trang định nghĩa.\n\n> [!WARNING] Nhầm chữ ký số với ảnh chữ ký\n> Nếu trang chiếu có ảnh nét chữ viết tay để minh họa chữ ký số, nhóm đã sai ngay từ đầu. Hãy cho xem dãy byte và kết quả kiểm tra.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trình bày (CLO3)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Ít chữ, sơ đồ dễ hiểu, tiêu đề nói kết luận."
          },
          {
            "criterion": "Nội dung (CLO1, CLO2, CLO5)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Đúng về kỹ thuật và điều luật, ba lợi ích có con số, ba rủi ro có cách giảm, một lời khuyên cụ thể."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật (CLO4)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Minh họa ký và kiểm tra chạy được, có bản dự phòng, không lộ khóa bí mật."
          },
          {
            "criterion": "Kỹ năng trình bày và trả lời (CLO3)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Mở bằng lời khuyên, nói rõ, mọi thành viên đều nói và giải thích được phần của nhóm."
          },
          {
            "criterion": "Thời gian (CLO3)",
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
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i07_tls",
      "moduleId": "sec_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Từ SSL tới TLS 1.3",
      "summary": "Mọi khối mật mã đã học ghép lại trong nửa giây khi bạn mở một trang web.",
      "externalUrl": "https://www.youtube.com/watch?v=86cQJ0MMses",
      "contentText": "> Câu hỏi của bài: **nửa giây trước khi trang web hiện ra, trình duyệt và máy chủ đã nói với nhau những gì?**\n\nHọc xong bài này, bạn mô tả bắt tay TLS 1.3 và vai trò của từng khối mật mã, đánh giá cấu hình TLS của một trang web *(CLO1, CLO4)*.\n\n## 1. SSL đã chết, tên thì còn\n\n**SSL** do Netscape làm vào giữa những năm 1990 để người ta dám gõ số thẻ lên web. Từ năm 1999 giao thức được viết lại và đổi tên thành **TLS**. SSL 2.0, SSL 3.0, TLS 1.0 và TLS 1.1 đều có lỗ hổng và đã bị loại bỏ. Ngày nay chỉ dùng **TLS 1.2** và **TLS 1.3**. Khi ai đó bán \"chứng thư SSL\", họ đang nói chứng thư TLS theo tên cũ.\n\n## 2. Bắt tay trong một vòng\n\n```text\nBrowser                                      Server\n  ClientHello: random number,\n  ciphers it knows, DH share    -------->\n                                <--------  ServerHello: DH share\n                                           {Certificate}\n                                           {CertificateVerify: signature}\n                                           {Finished: HMAC}\n  {Finished: HMAC}              -------->\n  {Order, password, ...}        <------->  {Web page}\n  { } = already encrypted\n```\n\n| Bước | Khối mật mã | Đã học ở |\n| :--- | :--- | :--- |\n| Thống nhất khóa phiên | Diffie–Hellman trên đường cong elliptic | Chương 3 và 5 |\n| Chứng minh đúng máy chủ | Chứng thư và chữ ký số | Chương 5 và 6 |\n| Xác nhận bắt tay không bị sửa | HMAC | Chương 4 |\n| Truyền dữ liệu | AES-GCM hoặc ChaCha20-Poly1305 | Chương 2 |\n\nKhóa phiên sinh mới cho mỗi kết nối và bị xóa sau đó. Vì vậy, dù ai đó ghi lại đường truyền hôm nay rồi năm sau lấy được khóa bí mật của máy chủ, họ vẫn không đọc được. Tính chất này gọi là **bí mật chuyển tiếp** (forward secrecy).\n\n> [!EXAMPLE] Ví dụ 1: TLS 1.3 nhanh hơn bao nhiêu?\n> **Dữ liệu:** một vòng đi về giữa điện thoại 4G và máy chủ mất 80 mili giây. TLS 1.2 cần 2 vòng bắt tay, TLS 1.3 cần 1 vòng. Cả hai đều cần thêm 1 vòng TCP.\n>\n> **Tính:** (1 + 2) × 80 = 240; (1 + 1) × 80 = 160 mili giây. Nhanh hơn 80 mili giây, tức 33%.\n>\n> **Rút ra:** nâng cấp bảo mật ở đây còn làm trang nhanh hơn. Không phải lúc nào an toàn cũng đánh đổi với tiện lợi.\n\n## 3. TLS không bảo vệ điều gì?\n\nTLS bảo vệ dữ liệu **trên đường đi**. Tới nơi rồi, dữ liệu được mở ra. Máy chủ bị cài mã độc, cơ sở dữ liệu để hở, nhân viên tải danh sách khách về máy riêng, hay trang giả có chứng thư thật đều nằm ngoài tầm của TLS. Vì vậy câu \"trang web có HTTPS nên an toàn\" chỉ đúng một phần nhỏ.\n\nDanh sách kiểm tra cấu hình cho cửa hàng:\n\n1. Tắt mọi phiên bản dưới TLS 1.2.\n2. Tự chuyển mọi địa chỉ http sang https và bật **HSTS**, để trình duyệt nhớ không bao giờ nối kiểu cũ nữa.\n3. Chứng thư tự gia hạn, có cảnh báo trước 14 ngày.\n4. Kết nối giữa ứng dụng và cơ sở dữ liệu cũng dùng TLS.\n\n> [!TIP] Hỏi nhà cung cấp một câu\n> \"Trang của chúng tôi đạt điểm mấy trên công cụ kiểm tra TLS công khai, và vì sao chưa phải A?\" Chỉ kiểm tra trang của chính bạn hoặc trang bạn được phép kiểm tra.\n\n> [!WARNING] Lỗi hay gặp\n> Để ứng dụng di động \"bỏ qua lỗi chứng thư\" cho tiện lúc thử nghiệm rồi quên gỡ. Khi đó mọi wifi công cộng đều có thể đứng giữa.\n\n> Nguồn: kiến thức chung về TLS; độ trễ 80 mili giây là giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i07_payment",
      "moduleId": "sec_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Thanh toán an toàn: từ SET tới 3-D Secure",
      "summary": "Vì sao giao thức SET rất hay mà chết, 3-D Secure làm gì, mã thay thế thẻ và chuẩn PCI DSS.",
      "externalUrl": "https://www.youtube.com/watch?v=QtOOOvYuxx8",
      "contentText": "> Câu hỏi của bài: **khi bạn trả tiền bằng thẻ, cửa hàng có cần biết số thẻ không?**\n\nHọc xong bài này, bạn so sánh SET với 3-D Secure, giải thích mã thay thế và PCI DSS, đọc số liệu thanh toán để quyết định khi nào bật xác thực *(CLO1, CLO2, CLO4)*.\n\n## 1. SET: thiết kế đẹp, không ai dùng\n\nNăm 1996 Visa và Mastercard, cùng Microsoft, IBM, Netscape và VeriSign, đưa ra **SET**. Điểm hay nhất là **chữ ký kép**: người mua băm riêng thông tin đơn hàng và thông tin thẻ, ghép hai giá trị băm rồi ký một lần. Cửa hàng chỉ thấy đơn hàng, ngân hàng chỉ thấy thẻ, nhưng cả hai đều kiểm được rằng hai phần thuộc về nhau.\n\nSET thất bại vì đòi **người mua** cài phần mềm ví và có chứng thư riêng. Người bán, ngân hàng phải nâng cấp đồng loạt. Trong khi đó gõ số thẻ qua SSL thì \"đủ tốt\". Bài học cho mọi dự án an toàn: thứ khó dùng sẽ không được dùng.\n\n## 2. 3-D Secure: hỏi đúng người, đúng lúc\n\nVisa bắt đầu **3-D Secure** năm 1999, các tổ chức thẻ khác theo sau. \"3-D\" là ba miền: ngân hàng phát hành, ngân hàng của người bán, và hạ tầng ở giữa. Bản đầu bật cửa sổ đòi mật khẩu, làm nhiều người bỏ giỏ hàng. Bản 2 do EMVCo công bố năm 2016 gửi kèm dữ liệu rủi ro (thiết bị, địa chỉ, lịch sử). Giao dịch bình thường được duyệt **im lặng**; giao dịch lạ mới phải xác nhận trong ứng dụng ngân hàng.\n\n> [!EXAMPLE] Ví dụ 2: Dữ liệu của Sen Nhỏ nói gì?\n> **Dữ liệu mô phỏng ba ngày:** 1.703 giao dịch thẻ thành công. Có 3-D Secure: 1.003 giao dịch, 1 khiếu nại hoàn tiền. Không có: 700 giao dịch, 31 khiếu nại.\n>\n> **Tính tỷ lệ:** 1 / 1.003 = 0,10%; 31 / 700 = 4,43%.\n>\n> **Cẩn thận:** 27 trong 31 khiếu nại đến từ hai đợt tấn công. Bỏ hai đợt đó, nhóm không có 3-D Secure còn 4 / 663 = 0,60%, vẫn gấp khoảng 6 lần.\n>\n> **Rút ra:** nên bật 3-D Secure cho đơn lạ và đơn lớn. Đừng nói \"3-D Secure giảm gian lận 44 lần\", vì hai nhóm khách vốn không giống nhau.\n\n## 3. Không giữ thì không mất: mã thay thế\n\n**Mã thay thế** (tokenization): cổng thanh toán giữ số thẻ thật và trả cho cửa hàng một mã vô nghĩa, chỉ dùng được với cửa hàng đó. Sen Nhỏ lưu mã này để khách mua lại một chạm. Kẻ lấy được cơ sở dữ liệu của Sen Nhỏ không tiêu được gì. Ví Apple Pay hay Google Pay cũng dùng nguyên lý này.\n\n**PCI DSS** là bộ yêu cầu của ngành thẻ cho mọi nơi lưu, xử lý hoặc truyền dữ liệu thẻ. Không chạm vào số thẻ thì phần phải tuân thủ thu nhỏ rất nhiều. Bản 4.0.1 có hai yêu cầu đáng chú ý cho trang thanh toán: lập danh mục và phê duyệt từng **đoạn mã** chạy trên trang (6.4.3), và phát hiện khi trang bị **sửa trái phép** (11.6.1). Lý do: kẻ xấu cài một đoạn mã nhỏ vào trang thanh toán để chép số thẻ ngay khi khách gõ, gọi là web skimming.\n\n| Cách nhận thẻ | Số thẻ đi qua đâu | Gánh nặng cho cửa hàng |\n| :--- | :--- | :--- |\n| Chuyển sang trang của cổng | Chỉ cổng thanh toán | Nhỏ nhất |\n| Khung nhúng của cổng | Cổng, nhưng trang của bạn bao quanh | Vừa; phải giữ sạch mã trên trang |\n| Tự làm ô nhập thẻ | Máy chủ của bạn | Rất lớn, không nên với cửa hàng nhỏ |\n\n## 4. Chuyển khoản và mã QR tại Việt Nam\n\nPhần lớn đơn của Sen Nhỏ trả bằng QR hoặc tiền mặt khi nhận. Rủi ro ở đây khác hẳn: mã QR bị dán đè, ảnh chuyển khoản giả, người mua bị lừa chuyển vào tài khoản mạo danh cửa hàng. Cách phòng: tạo **QR động** có sẵn số tiền và mã đơn, chỉ xác nhận đơn khi **ngân hàng báo có** chứ không theo ảnh chụp, và công bố một tên tài khoản duy nhất. Phía ngân hàng, Thông tư 50/2024 (đã sửa đổi) quy định cách xác thực theo loại giao dịch, vì vậy khách có thể phải quét khuôn mặt cho khoản lớn.\n\n> [!TIP] Ba câu hỏi trước khi thêm một đoạn mã vào trang thanh toán\n> Ai chịu trách nhiệm đoạn mã này? Trang thanh toán có thật sự cần nó không? Nếu nhà cung cấp của nó bị tấn công thì sao? Phần lớn mã đo quảng cáo không cần có mặt ở bước nhập thẻ.\n\n> [!WARNING] Lỗi hay gặp\n> Nhân viên hỏi khách gửi ảnh thẻ hoặc mã CVV qua tin nhắn để \"hỗ trợ thanh toán\". Không cửa hàng nào được giữ CVV, và hộp tin nhắn là nơi bị đọc trộm đầu tiên.\n\n> Nguồn: [TechTarget về SET](https://www.techtarget.com/news/Secure-Electronic-Transaction-SET/838811/); [Entersekt về lịch sử 3-D Secure, 5/2024](https://www.entersekt.com/resources/a-history-of-3-d-secure-creating-workabl); [Report URI về PCI DSS 4.0.1](https://blog.report-uri.com/pci-dss-4-0-1-and-requirements-6-4-3-and-11-6-1-what-changed-for-payment-page-scripts/); [LuatVietnam, văn bản hợp nhất về xác thực ngân hàng](https://luatvietnam.vn/tai-chinh/van-ban-hop-nhat-25-vbhn-nhnn-2026-quy-dinh-an-toan-bao-mat-dich-vu-truc-tuyen-nganh-ngan-hang-431744-d5.html).",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i07_network",
      "moduleId": "sec_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Tường lửa, IDS và VPN",
      "summary": "Ba người gác cổng của hệ thống, IPSec làm việc ra sao, và vì sao báo động quá nhiều cũng nguy hiểm.",
      "externalUrl": "https://www.youtube.com/watch?v=uTm0lLxiEtg",
      "contentText": "> Câu hỏi của bài: **một hệ thống báo trộm kêu 200 lần mỗi ngày có tốt hơn hệ thống kêu 2 lần không?**\n\nHọc xong bài này, bạn phân biệt tường lửa, WAF, IDS, IPS và VPN, viết được luật tường lửa đơn giản và tính độ tin cậy của một báo động *(CLO1, CLO4)*.\n\n## 1. Ai gác cổng nào?\n\n| Công cụ | Nhìn vào | Làm gì | Ví dụ tòa nhà |\n| :--- | :--- | :--- | :--- |\n| Tường lửa | Địa chỉ, cổng, trạng thái kết nối | Cho qua hoặc chặn | Bảo vệ xem thẻ ra vào |\n| WAF | Nội dung yêu cầu web | Chặn yêu cầu có dấu hiệu tấn công | Máy soi hành lý |\n| IDS | Lưu lượng hoặc nhật ký máy | Chỉ báo động | Camera có chuông |\n| IPS | Như IDS | Báo động và chặn | Cửa tự khóa khi có báo động |\n| VPN | Đường đi giữa hai mạng | Đường hầm mã hóa | Lối đi riêng có mái che |\n\nLuật tường lửa đọc từ trên xuống, gặp dòng khớp đầu tiên thì dừng. Nguyên tắc vàng: dòng cuối luôn là **chặn tất cả**.\n\n```text\n#  from           to            port   action\n1  anywhere       web server    443    allow\n2  office VPN     web server    22     allow\n3  web server     database      5432   allow\n4  anywhere       anywhere      any    DENY + log\n```\n\nĐọc bảng: khách chỉ vào được trang web; Khôi quản trị máy chủ chỉ khi đã vào VPN; cơ sở dữ liệu chỉ nói chuyện với máy chủ web. Nếu ai đó đảo dòng 4 lên đầu thì cả cửa hàng ngừng chạy, còn nếu quên dòng 4 thì cơ sở dữ liệu phơi ra Internet.\n\n## 2. IPSec và VPN\n\nTLS bảo vệ một ứng dụng; **IPSec** bảo vệ **mọi gói tin** giữa hai máy hoặc hai mạng. IPSec có ba phần: **IKE** thống nhất khóa (Diffie–Hellman và chứng thư), **ESP** mã hóa và xác thực gói tin, **AH** chỉ xác thực mà không che nội dung nên nay ít dùng. Có hai chế độ: **vận chuyển** (chỉ bọc phần nội dung, dùng giữa hai máy) và **đường hầm** (bọc cả gói cũ trong gói mới, dùng nối hai văn phòng). WireGuard là lựa chọn mới hơn, ít tùy chọn nên ít cấu hình sai.\n\nNhược điểm chung của VPN: ai vào được đường hầm thường được tin quá mức. Tư duy **không mặc định tin ai** (zero trust) yêu cầu kiểm tra người, thiết bị và quyền ở **từng ứng dụng**, dù người đó đang ngồi trong văn phòng.\n\n## 3. Báo động giả: bài toán tỷ lệ nền\n\n> [!EXAMPLE] Ví dụ 3: IDS chính xác 99% có đáng tin không?\n> **Dữ liệu:** mỗi ngày có 100.000 yêu cầu, 50 trong đó là tấn công. IDS bắt được 99% tấn công và báo nhầm 1% yêu cầu bình thường.\n>\n> **Tính:** báo đúng 50 × 0,99 = 49,5; báo nhầm 99.950 × 0,01 = 999,5. Tổng 1.049 báo động mỗi ngày.\n>\n> **Rút ra:** 49,5 / 1.049 = 4,7%: cứ 21 báo động mới có 1 cái thật. Người trực sẽ quen tay tắt chuông. Giảm báo nhầm từ 1% xuống 0,1% đưa tỷ lệ thật lên 33%.\n\n> [!TIP] Bắt đầu bằng năm báo động\n> Cửa hàng nhỏ chỉ cần năm báo động tốt: tỷ lệ đăng nhập sai tăng vọt, tài khoản quản trị mới, xuất danh sách khách, thay đổi trang thanh toán, máy chủ tải dữ liệu ra ngoài bất thường.\n\n> [!WARNING] Lỗi hay gặp\n> Mở cổng quản trị (22, 3389) hoặc cổng cơ sở dữ liệu ra Internet \"tạm một buổi\". Các chương trình dò quét tự động thường tìm thấy trong vài giờ.\n\n> Nguồn: kiến thức chung về an ninh mạng; số liệu IDS là giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i07_auth",
      "moduleId": "sec_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.4: Xác thực: mật khẩu, MFA và passkey",
      "summary": "Ba loại bằng chứng, vì sao SMS OTP yếu, TOTP chạy ra sao và passkey chặn lừa đảo thế nào.",
      "externalUrl": "https://www.youtube.com/watch?v=ceMFO302dtU",
      "contentText": "> Câu hỏi của bài: **nếu kẻ lừa đảo dựng trang giả giống hệt và bạn gõ cả mật khẩu lẫn OTP, điều gì vẫn cứu được bạn?**\n\nHọc xong bài này, bạn phân loại yếu tố xác thực, so sánh OTP với passkey và chọn cách xác thực cho khách, nhân viên, quản trị viên *(CLO1, CLO4)*.\n\n## 1. Ba câu hỏi khác nhau\n\n- **Định danh:** bạn nói bạn là ai? (tên đăng nhập)\n- **Xác thực:** chứng minh đi. (mật khẩu, vân tay, khóa)\n- **Phân quyền:** bạn được làm gì? (xem đơn, xuất dữ liệu)\n\nBằng chứng có ba loại: **thứ bạn biết** (mật khẩu), **thứ bạn có** (điện thoại, khóa bảo mật), **thứ thuộc về bạn** (vân tay, khuôn mặt). Xác thực đa yếu tố (MFA) cần ít nhất hai loại **khác nhau**. Mật khẩu cộng câu hỏi bí mật vẫn chỉ là một loại.\n\n## 2. OTP chạy thế nào?\n\n**TOTP** là mã 6 số trong ứng dụng xác thực: máy chủ và điện thoại cùng giữ một khóa bí mật, cùng tính HMAC của số thứ tự khoảng 30 giây hiện tại, rồi lấy 6 chữ số. Đây chính là HMAC của Bài 4.4. Với khóa mẫu trong chuẩn RFC 6238 và khoảng thời gian số 1, chương trình của khóa học tính ra đúng mã 287082.\n\n> [!EXAMPLE] Ví dụ 4: Đoán mò mã 6 số\n> **Dữ liệu:** có 1.000.000 mã. Hệ thống khóa sau 5 lần sai.\n>\n> **Tính:** xác suất đoán trúng một tài khoản: 5 / 1.000.000 = 0,0005%. Nhưng nếu thử trên 48.000 tài khoản của Sen Nhỏ: 48.000 × 5 / 1.000.000 = 0,24 tài khoản, tức cứ bốn đợt như thế thì gần như trúng một.\n>\n> **Rút ra:** nếu **không khóa**, kẻ xấu thử 1.000 mã mỗi giây sẽ có 30.000 lần trong 30 giây, trúng 3%. Giới hạn số lần thử quan trọng ngang với độ dài mã.\n\n## 3. Bậc thang mức an toàn\n\n| Cách | Chống mật khẩu lộ | Chống trang giả | Điểm yếu |\n| :--- | :--- | :--- | :--- |\n| Chỉ mật khẩu | Không | Không | Dùng lại ở nhiều nơi |\n| OTP qua SMS | Có | Không | Chiếm SIM, mã độc đọc tin nhắn |\n| Ứng dụng TOTP | Có | Không | Bị lừa đọc mã |\n| Bấm duyệt trên ứng dụng | Có | Một phần | Bị gửi dồn dập tới khi bấm bừa |\n| Passkey, khóa bảo mật | Có | Có | Quy trình khôi phục khi mất máy |\n\n**Passkey** là chữ ký số của Chương 5 trong túi áo bạn. Khi đăng ký, điện thoại tạo cặp khóa **riêng cho tên miền đó** và chỉ gửi khóa công khai. Khi đăng nhập, máy chủ gửi một số ngẫu nhiên, điện thoại xin vân tay rồi ký. Trang giả có tên miền khác nên điện thoại **không tìm thấy khóa** để ký: bạn có bị lừa cũng không giao được gì. Máy chủ bị lộ dữ liệu cũng chỉ lộ khóa công khai.\n\nTheo Liên minh FIDO (5/2026), ước tính có 5 tỷ passkey đang được dùng; trong khảo sát 11.000 người ở 10 nước, 75% đã bật ít nhất một passkey, và 47% có khả năng bỏ mua hàng khi quên mật khẩu. Với người bán, đăng nhập dễ cũng là doanh thu.\n\n## 4. Phân quyền tối thiểu\n\nXác thực tốt mà quyền quá rộng thì vẫn nguy hiểm. Quy tắc **quyền tối thiểu**: mỗi người chỉ có đúng quyền cần cho việc của mình, trong đúng thời gian cần. Yến chăm sóc khách cần **xem** đơn, không cần **xuất** 48.000 số điện thoại. Rà lại quyền mỗi quý và khóa tài khoản ngay trong ngày nhân viên nghỉ việc.\n\n> [!TIP] Thứ tự nên bật\n> Quản trị viên và kế toán dùng passkey hoặc khóa bảo mật trước, rồi tới toàn bộ nhân viên, sau cùng mới mời khách bật. Bảo vệ 5 tài khoản mạnh nhất đáng giá hơn 5.000 tài khoản thường.\n\n> [!WARNING] Lỗi hay gặp\n> Đăng nhập bằng passkey rất chặt nhưng nút \"Quên mật khẩu\" chỉ hỏi ngày sinh. Kẻ xấu luôn chọn cánh cửa yếu nhất, và đó thường là quy trình khôi phục.\n\n> Nguồn: [Liên minh FIDO, 7/5/2026](https://fidoalliance.org/fido-alliance-reports-accelerating-global-passkey-adoption-on-world-passkey-day-2026/); phần còn lại là kiến thức chung.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i07_threats",
      "moduleId": "sec_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.5: Lừa đảo, mã độc và tấn công web",
      "summary": "Kịch bản lừa người bán hàng, ransomware, mười rủi ro OWASP 2025 và cách sửa SQL injection bằng một dấu hỏi.",
      "externalUrl": "https://www.youtube.com/watch?v=MaKfBoC15zo",
      "contentText": "> Câu hỏi của bài: **một \"khách sỉ\" gửi tệp danh sách hàng cần mua đuôi .zip. Yến nên làm gì?**\n\nHọc xong bài này, bạn nhận ra dấu hiệu lừa đảo và mã độc, xếp một lỗ hổng vào nhóm OWASP và nêu cách phòng tương ứng *(CLO2, CLO4)*.\n\n## 1. Lừa người dễ hơn phá mã\n\nBáo cáo DBIR 2026 của Verizon, dựa trên hơn 22.000 vụ lộ dữ liệu ở 145 nước, cho biết 62% có yếu tố con người, 48% có mã độc tống tiền và 48% có liên quan tới bên thứ ba. Cách đột nhập đầu tiên nhiều nhất nay là khai thác lỗ hổng phần mềm (31%), rồi tới lừa đảo (16%) và dùng thông tin đăng nhập bị lộ (13%).\n\nBốn kịch bản nhắm vào người bán hàng tại Việt Nam:\n\n1. **Giả khách mua sỉ** gửi tệp \"danh sách hàng\" có mã độc, chiếm trình duyệt đang đăng nhập sẵn trang quản trị.\n2. **Giả sàn thương mại điện tử** báo gian hàng sắp bị khóa, kèm liên kết đăng nhập.\n3. **Giả đơn vị vận chuyển** yêu cầu nộp phí hoặc cài ứng dụng ngoài kho chính thức.\n4. **Giả giám đốc** nhắn kế toán chuyển tiền gấp, có thể kèm giọng nói do AI tạo.\n\nDấu hiệu chung: **gấp, sợ, hoặc hời**, kèm một việc phải làm ngay. Quy tắc cho cả công ty: dừng lại, và xác nhận qua **kênh khác** mà mình đã biết từ trước.\n\n> [!EXAMPLE] Ví dụ 5: Diễn tập lừa đảo có đáng làm không?\n> **Dữ liệu:** Sen Nhỏ gửi thư thử cho 18 nhân viên. Tháng 9: 6 người bấm, 2 người báo cáo. Tháng 12, sau ba buổi tập ngắn: 2 người bấm, 11 người báo cáo.\n>\n> **Tính:** tỷ lệ bấm giảm từ 33% xuống 11%; tỷ lệ báo cáo tăng từ 11% lên 61%.\n>\n> **Rút ra:** không bao giờ về 0% người bấm. Chỉ số đáng theo dõi hơn là **tỷ lệ báo cáo**, vì một người báo sớm cứu được cả công ty. Đừng phạt người bấm nhầm, nếu không lần sau họ sẽ giấu.\n\n## 2. Mã độc\n\n| Loại | Làm gì | Cách phòng chính |\n| :--- | :--- | :--- |\n| Mã độc tống tiền | Mã hóa dữ liệu, dọa công bố, đòi tiền | Sao lưu tách rời, thử phục hồi, vá lỗi |\n| Mã độc đánh cắp thông tin | Lấy mật khẩu và phiên đăng nhập trong trình duyệt | Không cài phần mềm lạ, passkey, đăng xuất |\n| Trojan ngân hàng | Đọc SMS, điều khiển điện thoại | Chỉ cài từ kho chính thức |\n| Mạng máy tính ma | Dùng máy bạn để tấn công nơi khác | Đổi mật khẩu mặc định của camera, bộ phát wifi |\n\nTrong DBIR 2026, 69% nạn nhân của mã độc tống tiền **không trả tiền**. Trả tiền không bảo đảm lấy lại dữ liệu, còn nuôi đợt tấn công kế tiếp. Thứ quyết định là bản sao lưu đã được **thử phục hồi**.\n\n## 3. Mười rủi ro web OWASP 2025\n\n| Mã | Tên | Ví dụ ở cửa hàng |\n| :--- | :--- | :--- |\n| A01 | Kiểm soát truy cập hỏng | Đổi số đơn trên địa chỉ là xem được đơn của người khác |\n| A02 | Cấu hình sai | Kho ảnh sao lưu để công khai |\n| A03 | Chuỗi cung ứng phần mềm | Tiện ích WordPress bị cài mã độc trong bản cập nhật |\n| A04 | Lỗi mật mã | Lưu mật khẩu bằng MD5 |\n| A05 | Chèn mã | Gõ câu lệnh vào ô tìm kiếm |\n| A06 | Thiết kế không an toàn | Mã giảm giá dùng được vô hạn lần |\n| A07 | Lỗi xác thực | Không giới hạn số lần đăng nhập sai |\n| A08 | Lỗi toàn vẹn phần mềm, dữ liệu | Tin giá tiền do trình duyệt gửi lên |\n| A09 | Thiếu nhật ký và cảnh báo | Bị dò mật khẩu cả đêm mà không ai biết |\n| A10 | Xử lý sai tình huống bất thường | Cổng thanh toán lỗi thì đơn vẫn được duyệt |\n\n**Sửa lỗi chèn mã chỉ bằng một dấu hỏi.** Hai cách viết cùng một câu tra cứu đơn hàng, đã chạy thử trên dữ liệu mẫu:\n\n```text\ninput typed in the box:   x' OR '1'='1\n\nBAD   sql = \"... WHERE phone = '\" + input + \"'\"\n      -> returns ALL 3 orders\n\nGOOD  sql = \"... WHERE phone = ?\"   with (input)\n      -> returns nothing: the input is only data\n```\n\nỞ cách sai, dữ liệu khách gõ trở thành **một phần câu lệnh**. Ở cách đúng, tham số luôn chỉ là dữ liệu. Tương tự, khi hiện nhận xét của khách lên trang, phải đổi ký tự đặc biệt để đoạn mã họ gõ hiện ra như chữ chứ không chạy (chống XSS). Chỉ thử những điều này trên hệ thống của chính bạn; thử trên trang của người khác khi chưa được phép là vi phạm pháp luật.\n\n> [!TIP] Vá nhanh thứ đang bị khai thác\n> DBIR 2026 cho biết trung vị thời gian vá lỗ hổng nghiêm trọng là 43 ngày. Cửa hàng dùng WordPress nên bật tự cập nhật cho bản vá bảo mật, và gỡ hẳn tiện ích không dùng nữa.\n\n> [!WARNING] Lỗi hay gặp\n> Chỉ kiểm tra dữ liệu ở trình duyệt. Người dùng có thể gửi thẳng yêu cầu tới máy chủ; mọi kiểm tra quan trọng về giá, quyền và số lượng phải làm lại ở máy chủ.\n\n> Nguồn: [Verizon, DBIR 2026, bản tóm tắt](https://www.verizon.com/business/resources/executivebriefs/2026-dbir-executive-summary.pdf); [OWASP Top 10:2025](https://owasp.org/Top10/2025/0x00_2025-Introduction/); số liệu diễn tập là giả định.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. IDS có 20.000 yêu cầu mỗi ngày, 10 là tấn công, bắt được 90%, báo nhầm 0,5%. Trong các báo động, bao nhiêu phần trăm là thật?\n2. Xếp vào nhóm OWASP: khách đổi địa chỉ từ don=1001 thành don=1002 và thấy đơn của người khác. Nêu cách sửa.\n3. Chọn cách xác thực cho ba nhóm của Sen Nhỏ: quản trị viên, nhân viên kho, khách hàng. Giải thích ngắn.\n\n> [!NOTE] Đáp án\n> Câu 1: báo đúng 9, báo nhầm 19.990 × 0,005 = 99,95; tỷ lệ thật 9 / 108,95 = 8,3%. Câu 2: A01, kiểm soát truy cập hỏng; máy chủ phải kiểm tra đơn có thuộc người đang đăng nhập không, ở mọi yêu cầu. Câu 3: quản trị viên dùng khóa bảo mật hoặc passkey, bắt buộc; nhân viên kho dùng passkey trên thiết bị kho với quyền hẹp; khách được mời bật passkey, có OTP dự phòng và hỏi thêm khi đăng nhập lạ.",
      "config": {},
      "estimatedMinutes": 55,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i07_fc",
      "moduleId": "sec_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Bảo vệ hệ thống thương mại điện tử (10 thẻ)",
      "summary": "TLS, thanh toán, mạng, xác thực và tấn công.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sec_fc07_1",
            "front": "TLS 1.3",
            "back": "Giao thức kết nối kín hiện nay, thay cho SSL"
          },
          {
            "id": "sec_fc07_2",
            "front": "Bí mật chuyển tiếp",
            "back": "Lộ khóa máy chủ sau này không mở được dữ liệu cũ"
          },
          {
            "id": "sec_fc07_3",
            "front": "Chữ ký kép của SET",
            "back": "Cửa hàng chỉ thấy đơn, ngân hàng chỉ thấy thẻ"
          },
          {
            "id": "sec_fc07_4",
            "front": "3-D Secure",
            "back": "Ngân hàng phát hành xác nhận chủ thẻ khi giao dịch có rủi ro"
          },
          {
            "id": "sec_fc07_5",
            "front": "Mã thay thế thẻ",
            "back": "Mã vô nghĩa đứng thay số thẻ tại cửa hàng"
          },
          {
            "id": "sec_fc07_6",
            "front": "WAF",
            "back": "Lọc nội dung yêu cầu web"
          },
          {
            "id": "sec_fc07_7",
            "front": "IDS khác IPS",
            "back": "IDS chỉ báo, IPS báo và chặn"
          },
          {
            "id": "sec_fc07_8",
            "front": "Passkey",
            "back": "Cặp khóa riêng cho từng tên miền, chống trang giả"
          },
          {
            "id": "sec_fc07_9",
            "front": "Quyền tối thiểu",
            "back": "Chỉ cấp đúng quyền cần, đúng thời gian cần"
          },
          {
            "id": "sec_fc07_10",
            "front": "SQL injection",
            "back": "Dữ liệu nhập biến thành câu lệnh; chống bằng tham số"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i07_quiz",
      "moduleId": "sec_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Bảo vệ hệ thống thương mại điện tử (8 câu • 16 phút)",
      "summary": "Kiểm tra TLS, thanh toán, mạng, xác thực và tấn công web.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 16,
        "questions": [
          {
            "id": "sec_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Phiên bản nào còn nên dùng cho trang web?",
            "options": [
              {
                "id": "a",
                "text": "SSL 3.0"
              },
              {
                "id": "b",
                "text": "TLS 1.3"
              },
              {
                "id": "c",
                "text": "TLS 1.0"
              },
              {
                "id": "d",
                "text": "SSL 2.0"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mọi phiên bản dưới TLS 1.2 đã bị loại bỏ vì có lỗ hổng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sec_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Cách xác thực nào chống được trang giả mạo?",
            "options": [
              {
                "id": "a",
                "text": "Passkey gắn với tên miền"
              },
              {
                "id": "b",
                "text": "Mật khẩu dài"
              },
              {
                "id": "c",
                "text": "Mật khẩu và OTP qua SMS"
              },
              {
                "id": "d",
                "text": "Câu hỏi bí mật"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trang giả có tên miền khác nên thiết bị không có khóa để ký.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sec_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao giao thức SET không được dùng rộng rãi?",
            "options": [
              {
                "id": "a",
                "text": "Vì chữ ký kép bị phá"
              },
              {
                "id": "b",
                "text": "Vì ngân hàng cấm thẻ"
              },
              {
                "id": "c",
                "text": "Vì đòi người mua cài phần mềm và chứng thư"
              },
              {
                "id": "d",
                "text": "Vì không có mã hóa"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thiết kế tốt nhưng quá khó dùng và tốn kém cho mọi bên.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sec_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Khách đổi giá trong yêu cầu gửi đi từ 420.000 thành 1.000 và đơn vẫn được nhận. Lỗi nằm ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Chứng thư đã hết hạn"
              },
              {
                "id": "b",
                "text": "Mật khẩu của khách yếu"
              },
              {
                "id": "c",
                "text": "Mạng wifi chậm"
              },
              {
                "id": "d",
                "text": "Máy chủ tin dữ liệu do trình duyệt gửi"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Giá phải được máy chủ lấy từ cơ sở dữ liệu của mình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sec_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Kế toán nhận tin nhắn thoại giống hệt giọng giám đốc, yêu cầu chuyển tiền gấp. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Chuyển ngay vì đúng giọng"
              },
              {
                "id": "b",
                "text": "Gọi lại bằng số đã lưu và theo quy trình hai người duyệt"
              },
              {
                "id": "c",
                "text": "Trả lời ngay trong tin nhắn đó để hỏi lại"
              },
              {
                "id": "d",
                "text": "Chuyển một nửa trước"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giọng nói có thể do AI tạo; phải xác nhận qua kênh khác đã biết trước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sec_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Có 50.000 yêu cầu mỗi ngày, 100 là tấn công. IDS bắt 80%, báo nhầm 0,2%. Khoảng bao nhiêu phần trăm báo động là thật?",
            "options": [
              {
                "id": "a",
                "text": "80%"
              },
              {
                "id": "b",
                "text": "8%"
              },
              {
                "id": "c",
                "text": "45%"
              },
              {
                "id": "d",
                "text": "99,8%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "80 / (80 + 49.900 × 0,002) = 80 / 179,8 = 44,5%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sec_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "Một đợt dò OTP 6 số thử 3 lần trên mỗi tài khoản trong 200.000 tài khoản. Trung bình trúng bao nhiêu tài khoản?",
            "options": [
              {
                "id": "a",
                "text": "0,6"
              },
              {
                "id": "b",
                "text": "0,003"
              },
              {
                "id": "c",
                "text": "6"
              },
              {
                "id": "d",
                "text": "60"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "200.000 × 3 / 1.000.000 = 0,6.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sec_q07_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm có 3-D Secure: 2 khiếu nại trên 2.000 giao dịch. Nhóm không có: 9 trên 1.500. Tỷ lệ nhóm sau gấp mấy lần nhóm trước?",
            "options": [
              {
                "id": "a",
                "text": "4,5 lần"
              },
              {
                "id": "b",
                "text": "9 lần"
              },
              {
                "id": "c",
                "text": "7 lần"
              },
              {
                "id": "d",
                "text": "6 lần"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "0,1% và 0,6%; 0,6 / 0,1 = 6.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          }
        ]
      },
      "estimatedMinutes": 16,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i08_lab",
      "moduleId": "sec_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: Thực hành mã hóa, băm và ký bằng OpenSSL",
      "summary": "Mười lệnh trên máy của bạn: khóa một đơn hàng, lấy dấu vân tay, ký, kiểm tra và bắt quả tang bản giả.",
      "externalUrl": "https://www.youtube.com/watch?v=RE9OSl_yuvc",
      "contentText": "> Câu hỏi của bài: **sửa một con số trong đơn hàng thì chữ ký phát hiện được không? Hãy tự tay thử.**\n\nHọc xong bài này, bạn tự mã hóa, giải mã, băm, tạo khóa, ký và kiểm tra một tệp, giải thích được mọi thông báo *(CLO1, CLO3, CLO4)*.\n\n## 1. Chuẩn bị\n\nOpenSSL có sẵn trên Linux và macOS. Trên Windows, cài Git for Windows rồi mở \"Git Bash\". Nếu máy không cài được, dùng trang CyberChef chạy trong trình duyệt cho phần băm và mã hóa. **Chỉ dùng dữ liệu giả**, không đưa mật khẩu hay dữ liệu khách thật vào công cụ trực tuyến. Làm theo cặp: một người là cửa hàng, một người là nhà cung cấp.\n\n```text\n$ printf 'order=17;amount=350000;pay_to=SEN NHO' > order.txt\n```\n\n## 2. Mã hóa bằng mật khẩu\n\n```text\n$ openssl enc -aes-256-cbc -pbkdf2 -iter 600000 -salt \\\n    -in order.txt -out order.enc -pass pass:demo-only\n$ openssl enc -d -aes-256-cbc -pbkdf2 -iter 600000 \\\n    -in order.enc -pass pass:demo-only\norder=17;amount=350000;pay_to=SEN NHO\n$ openssl enc -d ... -pass pass:wrong\nbad decrypt\n```\n\nBa điều cần quan sát. **-pbkdf2 -iter 600000** bắt máy làm 600.000 vòng để biến mật khẩu thành khóa, khiến việc dò mật khẩu chậm đi. **-salt** thêm 8 byte ngẫu nhiên, nên mã hóa hai lần ra hai tệp khác nhau. Tệp 37 byte thành 64 byte: 16 byte đầu là nhãn và muối, 48 byte là ba khối AES.\n\n## 3. Băm và so sánh\n\n```text\n$ openssl dgst -sha256 order.txt\n5e62c348561879ea21beedb1ca5de175 46e0b1cfdc20dfad7ec583e1255b6982\n$ sed 's/350000/950000/' order.txt > fake.txt\n$ openssl dgst -sha256 fake.txt\n5b9c2acf385743e1244de1b42c61c408 f0ffcde9153b66fbcac22c29f1fd5340\n```\n\nĐổi một chữ số, dấu vân tay đổi hoàn toàn. (Giá trị in thành hai nửa cho dễ đọc; máy in liền một dòng.) Nếu giá trị của bạn khác, gần như chắc chắn tệp của bạn có thêm ký tự xuống dòng ở cuối.\n\n> [!EXAMPLE] Ví dụ 1: Vì sao tệp thành 64 byte?\n> **Dữ liệu:** nội dung dài 37 byte; khối AES dài 16 byte; phần đầu 16 byte.\n>\n> **Tính:** 37 / 16 = 2,3, làm tròn lên 3 khối; 3 × 16 = 48; 48 + 16 = 64.\n>\n> **Rút ra:** mã hóa che nội dung nhưng vẫn lộ **độ dài** gần đúng. Kẻ quan sát phân biệt được tin nhắn ngắn với tệp lớn.\n\n## 4. Ký và kiểm tra\n\n```text\n$ openssl genpkey -algorithm EC \\\n    -pkeyopt ec_paramgen_curve:P-256 -out shop.key\n$ openssl pkey -in shop.key -pubout -out shop.pub\n$ openssl dgst -sha256 -sign shop.key -out order.sig order.txt\n$ openssl dgst -sha256 -verify shop.pub \\\n    -signature order.sig order.txt\nVerified OK\n$ openssl dgst -sha256 -verify shop.pub \\\n    -signature order.sig fake.txt\nVerification failure\n```\n\nBạn vừa tái hiện cả Chương 5: khóa bí mật ở lại với cửa hàng, khóa công khai và chữ ký gửi đi, bản sửa thành 950.000 bị bắt ngay. Hãy đổi vai và thử ba tình huống: gửi nhầm khóa công khai của người khác; ký lại cùng tệp (chữ ký khác, vẫn hợp lệ); thêm một dấu cách vào cuối tệp.\n\n> [!EXAMPLE] Ví dụ 2: Bài toán trao khóa công khai\n> **Tình huống:** bạn gửi shop.pub qua email. Kẻ xấu chiếm hộp thư, thay bằng khóa của họ và ký đơn giả.\n>\n> **Phân tích:** phép kiểm tra vẫn báo \"Verified OK\", vì chữ ký khớp với khóa giả.\n>\n> **Rút ra:** hãy gọi điện đọc cho nhau giá trị băm của shop.pub để so từng ký tự, hoặc dùng chứng thư do bên tin cậy cấp (Bài 6.1).\n\n**Nộp bài thực hành:** ảnh màn hình hoặc tệp nhật ký lệnh, order.enc, order.sig, shop.pub, và một đoạn 150 từ giải thích ba tình huống thử. **Không nộp shop.key.** Nếu bạn lỡ nộp, đó là bài học đắt giá nhất hôm nay: hãy tạo khóa mới.\n\n> [!TIP] Ghi lại lệnh và phiên bản\n> Chạy \"openssl version\" và chép vào bài. Kết quả ở đây dùng bản 3.0.13. Bản khác có thể in thông báo hơi khác.\n\n> [!WARNING] Lỗi hay gặp\n> Gõ mật khẩu thật ngay trong lệnh như ví dụ trên. Lịch sử lệnh lưu lại hết. Ngoài lớp học, bỏ phần \"-pass\" để chương trình hỏi mật khẩu.\n\n> Nguồn: mọi lệnh đã chạy thật bằng OpenSSL 3.0.13 ngày 27/12/2026.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i08_logs",
      "moduleId": "sec_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Đọc nhật ký để tìm dấu vết tấn công",
      "summary": "Gần 5.000 lượt đăng nhập và 2.035 giao dịch của Sen Nhỏ: tìm đợt dò mật khẩu, đợt thử thẻ và số tiền mất.",
      "externalUrl": "https://www.youtube.com/watch?v=ZD5eUh_pml8",
      "contentText": "> Câu hỏi của bài: **hệ thống đã đặt \"khóa sau 5 lần sai\", vì sao 24 tài khoản vẫn bị mở trong 40 phút?**\n\nHọc xong bài này, bạn dùng SQL hoặc bảng tính tìm bất thường trong nhật ký, phân biệt tấn công với người dùng bình thường và tính thiệt hại *(CLO2, CLO3, CLO4)*.\n\n## 1. Hai tệp dữ liệu\n\nTải [login_log.csv](https://staging-store.vneconomics.com/assets/secu01/login_log.csv) (4.996 dòng: giờ, địa chỉ IP, tài khoản, kết quả, phần mềm) và [payments.csv](https://staging-store.vneconomics.com/assets/secu01/payments.csv) (2.035 dòng). Đây là dữ liệu **mô phỏng** từ ngày 9 tới 11/11/2026; địa chỉ IP lấy từ dải dành riêng cho tài liệu, không thuộc về ai. Câu lệnh dưới chạy trên DuckDB; trong bảng tính, dùng Pivot Table cho kết quả giống hệt.\n\n## 2. Bước 1: nhìn từ xa\n\n```sql\nSELECT ts::date AS day, count(*) AS logins,\n       round(100 * avg((result = 'fail')::int), 1) AS fail_pct\nFROM 'login_log.csv' GROUP BY 1 ORDER BY 1;\n```\n\n| Ngày | Lượt đăng nhập | Tỷ lệ sai |\n| :--- | ---: | ---: |\n| 9/11 | 1.032 | 11,1% |\n| 10/11 | 1.062 | 10,6% |\n| 11/11 | 2.902 | 68,2% |\n\nKhoảng 11% sai là bình thường: người ta hay quên mật khẩu. Ngày 11 thì không. Chia theo giờ, khung 2 giờ sáng có 1.904 lượt với 98,6% sai, trong khi giờ bận thứ hai chỉ có 101 lượt.\n\n## 3. Bước 2: ai làm?\n\n```sql\nSELECT ip, count(*) AS tries, count(DISTINCT account) AS accounts,\n       round(100 * avg((result = 'fail')::int), 1) AS fail_pct\nFROM 'login_log.csv' GROUP BY ip\nHAVING count(DISTINCT account) >= 10\n   AND avg((result = 'fail')::int) > 0.8;\n```\n\n> [!EXAMPLE] Ví dụ 3: Vì sao khóa tài khoản không cứu được?\n> **Kết quả:** đúng 40 địa chỉ IP, 1.900 lượt thử trong 40 phút, mỗi tài khoản chỉ bị thử **một lần**, 24 lần thành công (1,3%).\n>\n> **Phân tích:** kẻ xấu không dò mật khẩu của một người. Họ có sẵn danh sách tên và mật khẩu lộ từ nơi khác (credential stuffing). Luật \"khóa sau 5 lần sai\" đếm theo tài khoản, nên không bao giờ chạm ngưỡng.\n>\n> **Rút ra:** phải đếm thêm **theo nguồn**: một IP thử từ 10 tài khoản trở lên và sai trên 80%. Luật này bắt đúng 40 IP, không bắt nhầm ai.\n\n**Bẫy:** nếu chỉ đếm số tài khoản, bạn sẽ chặn nhầm địa chỉ 203.0.113.10 với 70 tài khoản. Nhưng tỷ lệ sai của nó chỉ 2,5%: đó là một tòa nhà văn phòng dùng chung một đường mạng. Vì vậy luật tốt cần **hai** dấu hiệu cùng lúc.\n\n## 4. Bước 3: mất bao nhiêu?\n\n> [!EXAMPLE] Ví dụ 4: Nối hai tệp\n> **Tài khoản bị chiếm:** từ 3 giờ tới 5 giờ sáng ngày 11, 15 đơn trị giá 32.250.000 đồng từ dải IP lạ. Sau đó 12 đơn bị khiếu nại, mất 25.980.000 đồng.\n>\n> **Thử thẻ:** đêm trước, 3 địa chỉ IP thử 260 thẻ khác nhau trong 25 phút với số tiền 10 tới 19 nghìn đồng, 91% bị từ chối.\n>\n> **Rút ra:** 25.980 / 28.744 = 90% tiền khiếu nại đến từ tài khoản bị chiếm. Khoảng thời gian giữa lúc bị dò mật khẩu và lúc đặt đơn là lúc một cảnh báo tốt có thể cứu được tiền.\n\n**Nhiệm vụ của nhóm:** (1) chạy lại ba câu lệnh; (2) viết câu lệnh tìm đợt thử thẻ, gợi ý là đếm số thẻ khác nhau theo IP; (3) đề nghị ba quy tắc cảnh báo, mỗi quy tắc ghi ngưỡng và ví dụ báo nhầm; (4) viết báo cáo nửa trang cho Mai, câu đầu là kết luận.\n\n> [!TIP] Giữ nhật ký đúng cách\n> Ghi giờ theo một múi giờ chung, chép nhật ký sang nơi quản trị viên máy chủ không xóa được, và không bao giờ ghi mật khẩu người dùng gõ sai: chúng rất giống mật khẩu đúng.\n\n> [!WARNING] Lỗi hay gặp\n> Kết luận \"kẻ tấn công ở nước X\" từ địa chỉ IP. IP cho biết đường đi cuối cùng, có thể là máy của một nạn nhân khác. Viết \"đến từ dải IP…\", không viết tên nước hay tên người.\n\n> Nguồn: dữ liệu mô phỏng của khóa học; kết quả chạy bằng DuckDB ngày 27/12/2026.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i08_incident",
      "moduleId": "sec_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.3: Diễn tập sự cố và trách nhiệm pháp lý",
      "summary": "Một kịch bản bốn chặng trên bàn giấy, sáu bước ứng phó, mốc 72 giờ và cách nói thật với khách hàng.",
      "externalUrl": "https://www.youtube.com/watch?v=u_5swJ1C27k",
      "contentText": "> Câu hỏi của bài: **3 giờ sáng, kẻ lạ nhắn: \"Chúng tôi có 48.000 dòng dữ liệu khách của bạn.\" Ai quyết định, và quyết định gì trước?**\n\nHọc xong bài này, bạn điều hành một buổi diễn tập sự cố, lập dòng thời gian, xác định nghĩa vụ thông báo và soạn thông điệp cho khách *(CLO2, CLO3, CLO4, CLO5)*.\n\n## 1. Sáu bước ứng phó\n\n1. **Chuẩn bị:** danh sách liên lạc in ra giấy, bản sao lưu đã thử, quyền quyết định rõ ràng.\n2. **Nhận biết:** xác nhận có sự cố thật không, mức độ nào, ghi giờ phát hiện.\n3. **Khoanh vùng:** ngắt máy bị nhiễm khỏi mạng, khóa tài khoản, đổi khóa. **Không tắt máy, không xóa nhật ký.**\n4. **Loại bỏ:** gỡ mã độc, vá lỗ hổng, kiểm tra cửa hậu.\n5. **Phục hồi:** khôi phục từ bản sao sạch, theo dõi kỹ trong hai tuần.\n6. **Rút kinh nghiệm:** họp trong 7 ngày, tìm nguyên nhân trong quy trình, không tìm người để đổ lỗi.\n\nTrường hợp thật: ngày 24/3/2024, công ty chứng khoán VNDirect bị tấn công bằng mã độc tống tiền; tới ngày 1/4/2024 các sở giao dịch mới cho kết nối giao dịch trở lại. Một tuần ngừng hoạt động cho thấy khâu phục hồi quyết định thiệt hại nhiều hơn khâu bị xâm nhập.\n\n## 2. Kịch bản diễn tập trên bàn giấy\n\nDiễn tập này chỉ gồm giấy, bút và thảo luận; không ai chạm vào hệ thống thật. Mỗi nhóm 5 đến 6 người, đóng vai: Mai (quyết định), Khôi (kỹ thuật), Yến (khách hàng), kế toán, người phụ trách pháp lý, và một **thư ký** ghi giờ cùng mọi quyết định. Người dẫn đọc từng chặng, nhóm có 10 phút cho mỗi chặng.\n\n| Chặng | Diễn biến | Nhóm phải trả lời |\n| :--- | :--- | :--- |\n| 1, thứ Tư 02:55 | Cảnh báo: 98% đăng nhập sai trong một giờ | Có gọi Khôi dậy không? Làm gì trong 15 phút? |\n| 2, thứ Tư 09:00 | 24 tài khoản bị mở, 15 đơn lạ đang đóng gói | Giữ đơn nào? Báo ai trong 24 khách? |\n| 3, thứ Tư 15:00 | Tin nhắn đòi 200 triệu đồng, kèm 50 dòng dữ liệu khách có thật | Có trả không? Dữ liệu đi ra từ đâu? Mốc 72 giờ tính từ khi nào? |\n| 4, thứ Năm 08:00 | Một khách đăng bài lên mạng, 2.000 lượt chia sẻ | Ai lên tiếng, nói gì, trong bao lâu? |\n\n## 3. Nghĩa vụ pháp lý\n\n- **Luật Bảo vệ dữ liệu cá nhân 91/2025/QH15, Điều 23:** vi phạm có thể gây hại cho người có dữ liệu thì phải thông báo cho cơ quan chuyên trách chậm nhất **72 giờ** kể từ khi phát hiện.\n- **Luật An ninh mạng 116/2025/QH15**, hiệu lực từ 1/7/2026: chủ hệ thống phải bảo vệ hệ thống theo cấp độ và phối hợp xử lý sự cố.\n- **Nghị định 330/2026/NĐ-CP** (19/8/2026) quy định mức phạt về dữ liệu cá nhân; mua bán trái phép dữ liệu bị phạt theo bội số của khoản thu được.\n- **Luật Thương mại điện tử 122/2025/QH15**, hiệu lực từ 1/7/2026: các sàn phải xác thực người bán và lưu dữ liệu hợp đồng; Sen Nhỏ bán trên hai sàn nên cần báo cho sàn khi tài khoản gian hàng bị ảnh hưởng.\n\n> [!EXAMPLE] Ví dụ 5: Tính hạn thông báo\n> **Dữ liệu:** phát hiện dữ liệu khách bị lộ lúc 15:00 thứ Tư.\n>\n> **Tính:** 72 giờ là 3 ngày, hạn cuối 15:00 **thứ Bảy**, không phải thứ Hai. Đừng trông chờ ngày nghỉ được trừ ra; hãy tính theo giờ đồng hồ.\n>\n> **Rút ra:** gửi thông báo ban đầu với những gì đã biết rồi bổ sung sau. Chờ đủ thông tin là cách trễ hạn phổ biến nhất.\n\n> [!EXAMPLE] Ví dụ 6: Thông điệp cho 24 khách\n> **Nên:** \"Sáng nay có người đăng nhập vào tài khoản Sen Nhỏ của bạn bằng mật khẩu bị lộ từ nơi khác. Chúng tôi đã khóa tài khoản và giữ lại đơn hàng lạ. Họ có thể đã thấy tên, địa chỉ và số điện thoại của bạn; chúng tôi không lưu số thẻ. Bạn hãy đổi mật khẩu ở những nơi dùng chung mật khẩu này. Cần hỗ trợ, gọi số in trên hộp hàng.\"\n>\n> **Đừng:** \"Hệ thống gặp trục trặc nhỏ, mong quý khách thông cảm.\"\n>\n> **Rút ra:** nói bốn điều: chuyện gì, dữ liệu nào, chúng tôi đã làm gì, bạn nên làm gì. Không đính kèm liên kết, vì kẻ xấu sẽ bắt chước ngay.\n\n> [!TIP] Dòng thời gian là tài sản\n> Thư ký ghi \"giờ, việc, ai quyết định, dựa vào đâu\". Sau này bạn cần nó cho cơ quan quản lý, bảo hiểm và buổi rút kinh nghiệm.\n\n> [!WARNING] Lỗi hay gặp\n> Thương lượng hoặc trả tiền trong hoảng loạn. Trước hết báo cơ quan chức năng và người phụ trách pháp lý; kiểm tra dữ liệu mẫu có thật là của mình không, vì nhiều kẻ chỉ dọa bằng dữ liệu cũ.\n\n> Nguồn: [Nhà Đầu Tư về VNDirect](https://nhadautu.vn/hose-va-hnx-cho-phep-vndirect-ket-noi-tro-lai-d84792.html); [Rajah & Tann về Luật An ninh mạng](https://www.rajahtannasia.com/viewpoints/law-on-cybersecurity-comes-into-operation-on-1-july-2026-establishing-a-unified-legal-framework-on-cybersecurity-and-network-information-security-in-vietnam/); [EY về Nghị định 330/2026](https://www.ey.com/content/dam/ey-unified-site/ey-com/vi-vn/technical/tax/documents/ey-vn-decree-330-providing-sanctions-for-personal-data-protection.pdf); [Doanh nghiệp Hội nhập về Luật Thương mại điện tử](https://doanhnghiephoinhap.vn/chinh-thuc-bat-buoc-san-thuong-mai-dien-tu-dinh-danh-nguoi-ban-den-bu-neu-lot-hang-gia-141777.html). Bài này để học, không phải tư vấn pháp lý.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i08_project",
      "moduleId": "sec_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.4: Kế hoạch an toàn thông tin cho một cửa hàng",
      "summary": "Ghép cả khóa học vào một kế hoạch 90 ngày có chi phí, người phụ trách và cách đo, kèm đạo đức nghề nghiệp.",
      "externalUrl": "https://www.youtube.com/watch?v=BXsYRGmJdh0",
      "contentText": "> Câu hỏi của bài: **nếu chỉ được làm ba việc trong 30 ngày tới, bạn chọn gì cho cửa hàng?**\n\nHọc xong bài này, bạn lập kế hoạch an toàn 90 ngày dựa trên rủi ro, bảo vệ kế hoạch bằng con số và cam kết quy tắc đạo đức *(CLO2, CLO3, CLO4, CLO5)*.\n\n## 1. Từ rủi ro tới kế hoạch\n\nĐừng bắt đầu bằng danh sách công cụ. Bắt đầu bằng bốn câu: ta giữ **tài sản** gì, **ai** muốn lấy, **đường nào** dễ nhất, mất thì **bao nhiêu tiền**? Bài 1.5 đã cho Sen Nhỏ hai rủi ro lớn: tài khoản bị chiếm 104 triệu đồng mỗi năm và mã độc tống tiền 90 triệu đồng mỗi năm.\n\n> [!EXAMPLE] Ví dụ 7: Chọn việc theo tiền cứu được\n> **Bốn việc** (chi phí mỗi năm, thiệt hại tránh được, triệu đồng):\n>\n> (1) Cảnh báo theo IP và passkey: 30, tránh 78.\n>\n> (2) Sao lưu tách rời, thử phục hồi mỗi quý: 25, tránh 72.\n>\n> (3) Tập huấn và diễn tập: 6, tránh 15.\n>\n> (4) Thuê trung tâm giám sát 24 giờ: 180, tránh 40.\n>\n> **Tính:** lợi ích ròng lần lượt là 48, 47, 9 và -140. Ngân sách 60 đủ cho (1) và (2), dùng hết 55; việc (3) cần thêm 1 triệu đồng.\n>\n> **Rút ra:** xin thêm 1 triệu đồng để được lợi 9 triệu là lời đề nghị dễ được duyệt. Việc (4) nghe oai nhất nhưng lỗ.\n\n## 2. Kế hoạch 90 ngày\n\n| Giai đoạn | Việc | Bằng chứng xong |\n| :--- | :--- | :--- |\n| Ngày 1 đến 30 | Passkey cho 5 tài khoản quản trị; sao lưu tách rời; khóa tài khoản người đã nghỉ | Một lần phục hồi thành công, có ghi giờ |\n| Ngày 31 đến 60 | Hai luật cảnh báo từ Bài 8.2; 3-D Secure cho đơn trên 2 triệu đồng; rà mã trên trang thanh toán | Cảnh báo thử kêu trong 5 phút |\n| Ngày 61 đến 90 | Diễn tập Bài 8.3; hợp đồng điện tử có dấu thời gian; chính sách dữ liệu cá nhân | Dòng thời gian diễn tập và ba việc phải sửa |\n\nĐo kế hoạch bằng bốn con số, xem mỗi tháng: thời gian phát hiện, thời gian phục hồi, tỷ lệ báo cáo thư lừa đảo, và tỷ lệ khiếu nại hoàn tiền trên doanh số thẻ.\n\n> [!EXAMPLE] Ví dụ 8: Tỷ lệ khiếu nại hoàn tiền\n> **Dữ liệu:** payments.csv có 1.703 giao dịch thành công trị giá 724.451.000 đồng; 32 khiếu nại trị giá 28.744.000 đồng.\n>\n> **Tính:** theo số lượng: 32 / 1.703 = 1,88%; theo tiền: 28.744 / 724.451 = 3,97%.\n>\n> **Rút ra:** hai con số kể hai chuyện: kẻ xấu chọn đơn lớn. Báo cáo cả hai, và ghi rõ đây là ba ngày có tấn công, không phải mức bình thường.\n\n## 3. Đạo đức nghề nghiệp\n\n1. **Chỉ kiểm tra hệ thống khi có phép bằng văn bản**, ghi rõ phạm vi và thời gian. Tò mò không phải là lý do hợp pháp.\n2. **Tìm thấy lỗ hổng thì báo riêng** cho chủ hệ thống, cho họ thời gian sửa, không đăng lên mạng và không đòi tiền.\n3. **Xem ít nhất có thể:** cần chứng minh dữ liệu bị lộ thì xem một dòng, không tải cả bảng.\n4. **Nói đúng điều mình biết:** ghi rõ điều đã kiểm, điều suy đoán, điều chưa biết.\n\n## 4. Bài tiểu luận nhóm\n\nBài tập 3 yêu cầu một kế hoạch an toàn cho cửa hàng trực tuyến. Cấu trúc gợi ý:\n\n1. Tóm tắt nửa trang: ba việc, chi phí, lợi ích.\n2. Cửa hàng và sơ đồ dữ liệu: dữ liệu nào, nằm ở đâu, ai chạm vào.\n3. Bảng rủi ro có số tiền (Bài 1.5).\n4. Biện pháp kỹ thuật, giải thích được bằng kiến thức Chương 2 đến 7.\n5. Kịch bản ứng phó và nghĩa vụ pháp lý.\n6. Kế hoạch 90 ngày, cách đo, và giới hạn của bài.\n\n> [!TIP] Viết cho người ký tiền\n> Đọc bản tóm tắt cho một người ngoài ngành. Nếu họ hỏi \"vậy tôi phải làm gì?\", bạn chưa viết xong.\n\n> [!WARNING] Lỗi hay gặp\n> Đưa cấu hình thật, địa chỉ máy chủ hay lỗ hổng chưa sửa của một cửa hàng có thật vào bài nộp. Xin phép, đổi tên và lược bỏ chi tiết có thể giúp kẻ xấu.\n\n> Nguồn: tổng hợp từ các chương trước; chi phí và mức giảm là giả định. Video của bài nói về bảo vệ dữ liệu cá nhân.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Trong nhật ký có một IP thử 55 tài khoản, sai 3 lần. Có nên chặn không? Vì sao?\n2. Phát hiện lộ dữ liệu lúc 22:00 thứ Sáu. Hạn thông báo cuối cùng là khi nào?\n3. Một biện pháp tốn 40 triệu đồng mỗi năm, giảm xác suất một sự cố 500 triệu đồng từ 20% xuống 5%. Có nên làm không?\n\n> [!NOTE] Đáp án\n> Câu 1: không; tỷ lệ sai 3 / 55 = 5,5% là bình thường, có thể là văn phòng hoặc quán dùng chung mạng. Câu 2: 22:00 thứ Hai, đủ 72 giờ kể cả cuối tuần. Câu 3: tránh được 500 × 15% = 75 triệu đồng, trừ 40 còn lợi 35 triệu đồng, nên làm.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i08_fc",
      "moduleId": "sec_m08",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 8: Thực hành và ứng phó (9 thẻ)",
      "summary": "OpenSSL, nhật ký, sự cố, kế hoạch và đạo đức.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sec_fc08_1",
            "front": "openssl dgst -sha256",
            "back": "Tính giá trị băm của một tệp"
          },
          {
            "id": "sec_fc08_2",
            "front": "Verification failure",
            "back": "Tệp hoặc chữ ký đã đổi, hoặc dùng sai khóa công khai"
          },
          {
            "id": "sec_fc08_3",
            "front": "Credential stuffing",
            "back": "Thử hàng loạt mật khẩu lộ từ nơi khác, mỗi tài khoản một lần"
          },
          {
            "id": "sec_fc08_4",
            "front": "Thử thẻ",
            "back": "Nhiều thẻ, số tiền nhỏ, tỷ lệ từ chối cao, ít IP"
          },
          {
            "id": "sec_fc08_5",
            "front": "Khoanh vùng",
            "back": "Ngắt mạng, khóa tài khoản, giữ nguyên bằng chứng"
          },
          {
            "id": "sec_fc08_6",
            "front": "72 giờ",
            "back": "Hạn báo vi phạm dữ liệu cá nhân kể từ khi phát hiện"
          },
          {
            "id": "sec_fc08_7",
            "front": "Diễn tập trên bàn giấy",
            "back": "Thảo luận tình huống, không chạm hệ thống thật"
          },
          {
            "id": "sec_fc08_8",
            "front": "Lợi ích ròng",
            "back": "Thiệt hại tránh được trừ chi phí biện pháp"
          },
          {
            "id": "sec_fc08_9",
            "front": "Tiết lộ có trách nhiệm",
            "back": "Báo riêng lỗ hổng cho chủ hệ thống, chờ sửa"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i08_quiz",
      "moduleId": "sec_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 8: Thực hành và ứng phó (8 câu • 16 phút)",
      "summary": "Kiểm tra lệnh OpenSSL, đọc nhật ký, ứng phó sự cố và đạo đức.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 16,
        "questions": [
          {
            "id": "sec_q08_1",
            "type": "SINGLE_CHOICE",
            "content": "Kiểm tra chữ ký báo \"Verification failure\". Kết luận nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Khóa bí mật đã bị lộ"
              },
              {
                "id": "b",
                "text": "Tệp, chữ ký và khóa công khai không khớp nhau"
              },
              {
                "id": "c",
                "text": "Máy tính có virus"
              },
              {
                "id": "d",
                "text": "Tệp chưa được mã hóa"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Có thể tệp bị sửa hoặc bạn dùng sai khóa; cần kiểm từng khả năng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sec_q08_2",
            "type": "SINGLE_CHOICE",
            "content": "Khi nào được phép kiểm tra lỗ hổng trang web của người khác?",
            "options": [
              {
                "id": "a",
                "text": "Khi có phép bằng văn bản, nêu rõ phạm vi"
              },
              {
                "id": "b",
                "text": "Khi trang đó không có mật khẩu"
              },
              {
                "id": "c",
                "text": "Khi chỉ để học"
              },
              {
                "id": "d",
                "text": "Khi làm vào ban đêm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thiếu cho phép thì dù ý tốt vẫn có thể vi phạm pháp luật.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sec_q08_3",
            "type": "SINGLE_CHOICE",
            "content": "Đợt tấn công thử 1.900 tài khoản, mỗi tài khoản một lần. Luật nào phát hiện được?",
            "options": [
              {
                "id": "a",
                "text": "Khóa tài khoản sau 5 lần sai"
              },
              {
                "id": "b",
                "text": "Bắt đổi mật khẩu mỗi năm"
              },
              {
                "id": "c",
                "text": "Một IP thử nhiều tài khoản với tỷ lệ sai cao"
              },
              {
                "id": "d",
                "text": "Giới hạn độ dài tên đăng nhập"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mỗi tài khoản chỉ sai một lần nên phải đếm theo nguồn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sec_q08_4",
            "type": "SINGLE_CHOICE",
            "content": "Máy chủ nghi nhiễm mã độc tống tiền. Việc khoanh vùng nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Xóa nhật ký cho sạch"
              },
              {
                "id": "b",
                "text": "Cài lại máy ngay"
              },
              {
                "id": "c",
                "text": "Cắm ổ sao lưu vào để chép dữ liệu"
              },
              {
                "id": "d",
                "text": "Ngắt mạng, giữ máy bật và giữ nguyên bằng chứng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cắm ổ sao lưu có thể làm mất luôn bản sao; xóa hoặc cài lại làm mất dấu vết.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sec_q08_5",
            "type": "SINGLE_CHOICE",
            "content": "Thông báo nào cho khách sau khi lộ dữ liệu là phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "\"Hệ thống bảo trì định kỳ.\""
              },
              {
                "id": "b",
                "text": "Nói chuyện gì xảy ra, dữ liệu nào, đã làm gì, khách nên làm gì"
              },
              {
                "id": "c",
                "text": "\"Chúng tôi an toàn tuyệt đối.\""
              },
              {
                "id": "d",
                "text": "Im lặng chờ xem"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khách cần đủ bốn điều này để tự bảo vệ mình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sec_q08_6",
            "type": "SINGLE_CHOICE",
            "content": "Một IP thử 60 thẻ, 54 thẻ bị từ chối, mỗi lần 12 nghìn đồng. Tỷ lệ từ chối là bao nhiêu và đó là dấu hiệu gì?",
            "options": [
              {
                "id": "a",
                "text": "54%, khách quên mã PIN"
              },
              {
                "id": "b",
                "text": "10%, bình thường"
              },
              {
                "id": "c",
                "text": "90%, đang thử thẻ bị đánh cắp"
              },
              {
                "id": "d",
                "text": "90%, cổng thanh toán hỏng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "54 / 60 = 90%; nhiều thẻ khác nhau, số tiền nhỏ, cùng một nguồn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sec_q08_7",
            "type": "SINGLE_CHOICE",
            "content": "Phát hiện lộ dữ liệu cá nhân lúc 09:00 ngày 14/1. Hạn cuối thông báo cho cơ quan chuyên trách là khi nào?",
            "options": [
              {
                "id": "a",
                "text": "09:00 ngày 17/1"
              },
              {
                "id": "b",
                "text": "09:00 ngày 15/1"
              },
              {
                "id": "c",
                "text": "17:00 ngày 16/1"
              },
              {
                "id": "d",
                "text": "09:00 ngày 21/1"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "72 giờ là đúng 3 ngày.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sec_q08_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm có 50 triệu đồng. Biện pháp A tốn 30, tránh 70; B tốn 25, tránh 60; C tốn 20, tránh 52. Chọn hai biện pháp nào trong ngân sách để lợi ích ròng lớn nhất?",
            "options": [
              {
                "id": "a",
                "text": "A và B"
              },
              {
                "id": "b",
                "text": "B và C"
              },
              {
                "id": "c",
                "text": "Chỉ A"
              },
              {
                "id": "d",
                "text": "A và C"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "A và C tốn 50, lợi ròng 40 + 32 = 72; B và C lợi 35 + 32 = 67; A và B tốn 55, vượt ngân sách.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          }
        ]
      },
      "estimatedMinutes": 16,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i08_essay",
      "moduleId": "sec_m08",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, nhóm: Tiểu luận về an toàn thông tin cho cửa hàng trực tuyến",
      "summary": "Tuần 7 đến 10: tiểu luận 3.000 đến 4.000 từ, chọn một trong ba đề tài: kế hoạch 90 ngày, điều tra sự cố hoặc quy trình ký số.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để hỏi lại khái niệm, nháp câu lệnh hoặc công thức và kiểm tra chính tả. Sơ đồ, số liệu, lập luận và câu chữ của bài phải là của nhóm. Không đưa cấu hình hay dữ liệu thật của doanh nghiệp vào công cụ AI. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nBài nhóm cuối kỳ, làm từ tuần 7 đến tuần 10. Viết tiểu luận **3.000 đến 4.000 từ** *(CLO1, CLO2, CLO3, CLO4, CLO5)*. Chọn **một** trong ba đề tài:\n\n- **Đề 1:** Kế hoạch an toàn thông tin 90 ngày cho một cửa hàng trực tuyến cụ thể.\n- **Đề 2:** Điều tra sự cố của Sen Nhỏ từ hai tệp nhật ký, kèm bộ luật cảnh báo và kế hoạch ứng phó.\n- **Đề 3:** Thiết kế quy trình ký số và quản lý khóa cho một doanh nghiệp nhỏ, đúng luật Việt Nam và dùng được với một đối tác nước ngoài.\n\n**Bố cục gợi ý:**\n\n1. **Tóm tắt và mở đầu (10%):** ba việc cần duyệt, chi phí, lợi ích, ai quyết định.\n2. **Tài sản và rủi ro (25%):** sơ đồ dữ liệu, bảng rủi ro bằng tiền, giả định ghi rõ.\n3. **Biện pháp kỹ thuật (30%):** mã hóa, xác thực, thanh toán, nhật ký; mỗi biện pháp nói nó chặn rủi ro nào.\n4. **Con người, pháp luật và ứng phó (20%):** đào tạo, phân quyền, nghĩa vụ 72 giờ, thông điệp cho khách.\n5. **Lộ trình và kết luận (15%):** ba giai đoạn 30 ngày, bốn chỉ số đo, giới hạn của bài, và 80 từ của mỗi người về một cam kết đạo đức nghề nghiệp.\n\n**Nguồn:** ít nhất sáu nguồn theo APA 7, gồm một giáo trình trong đề cương và hai văn bản pháp luật đang áp dụng. Số liệu mô phỏng của khóa học phải ghi rõ là mô phỏng.\n\n**Đóng góp cá nhân:** kèm bảng ghi mỗi người làm phần nào, bao nhiêu giờ, cả nhóm cùng ký. Đề cương chấm chung cho nhóm; bảng này giúp giảng viên điều chỉnh khi đóng góp quá chênh lệch.\n\n> [!TIP] Nối mỗi biện pháp với một rủi ro\n> Kẻ một bảng hai cột: rủi ro bên trái, biện pháp bên phải. Biện pháp nào không có rủi ro để nối thì bỏ.\n\n> [!WARNING] Liệt kê công cụ thay cho kế hoạch\n> \"Cài tường lửa, mua phần mềm diệt virus, dùng mã hóa\" chưa phải kế hoạch. Thiếu người phụ trách, ngày xong, chi phí và cách đo thì chưa đạt.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc (CLO3)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ năm phần, cân đối, chuyển ý rõ."
          },
          {
            "criterion": "Nội dung các phần (CLO1, CLO2, CLO4)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Sơ đồ dữ liệu rõ, rủi ro tính bằng tiền, biện pháp đúng kỹ thuật và nối với từng rủi ro, có kịch bản ứng phó."
          },
          {
            "criterion": "Lập luận (CLO1, CLO2)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "So sánh chi phí và lợi ích, nêu cách khác đã cân nhắc, tách số đo được với giả định."
          },
          {
            "criterion": "Kết luận và lộ trình (CLO4, CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Ba giai đoạn có người phụ trách và cách đo, đúng nghĩa vụ về dữ liệu cá nhân, mỗi người có một cam kết đạo đức."
          },
          {
            "criterion": "Hình thức và trích dẫn (CLO5)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Sạch lỗi, ít nhất sáu nguồn theo APA 7, ghi rõ phần có AI hỗ trợ và bảng đóng góp."
          }
        ]
      },
      "estimatedMinutes": 600,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_ecsec_076774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sec_i08_final_quiz",
      "moduleId": "sec_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: An toàn và bảo mật thương mại điện tử (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi nộp tiểu luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "sec_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Ba mục tiêu cơ bản của an toàn thông tin là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhanh, rẻ, đẹp"
              },
              {
                "id": "b",
                "text": "Bí mật, toàn vẹn, sẵn sàng"
              },
              {
                "id": "c",
                "text": "Mật khẩu, tường lửa, sao lưu"
              },
              {
                "id": "d",
                "text": "Mã hóa, nén, lưu trữ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mật khẩu hay sao lưu là biện pháp; ba mục tiêu mới là đích cần đạt.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Thuật toán nào là mã hóa đối xứng đang được dùng rộng rãi?",
            "options": [
              {
                "id": "a",
                "text": "AES"
              },
              {
                "id": "b",
                "text": "RSA"
              },
              {
                "id": "c",
                "text": "SHA-256"
              },
              {
                "id": "d",
                "text": "ECDSA"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "RSA là khóa công khai, SHA-256 là hàm băm, ECDSA là chữ ký số.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Muốn gửi thư mật cho Mai bằng RSA, cần dùng khóa nào để mã hóa?",
            "options": [
              {
                "id": "a",
                "text": "Khóa bí mật của Mai"
              },
              {
                "id": "b",
                "text": "Khóa bí mật của người gửi"
              },
              {
                "id": "c",
                "text": "Khóa công khai của Mai"
              },
              {
                "id": "d",
                "text": "Khóa công khai của người gửi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chỉ khóa bí mật của Mai mở được, và chỉ Mai giữ khóa đó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ nào lọc nội dung các yêu cầu gửi tới trang web để chặn tấn công?",
            "options": [
              {
                "id": "a",
                "text": "VPN"
              },
              {
                "id": "b",
                "text": "HSM"
              },
              {
                "id": "c",
                "text": "CA"
              },
              {
                "id": "d",
                "text": "WAF"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "VPN tạo đường hầm, HSM giữ khóa, CA cấp chứng thư.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Theo Luật Bảo vệ dữ liệu cá nhân, vi phạm có thể gây hại phải được thông báo trong bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "Trong 30 ngày"
              },
              {
                "id": "b",
                "text": "Trong 72 giờ từ khi phát hiện"
              },
              {
                "id": "c",
                "text": "Trong 7 ngày"
              },
              {
                "id": "d",
                "text": "Không cần thông báo"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đó là thời hạn tại Điều 23 của luật.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Mã độc tống tiền gây hại chủ yếu bằng cách nào?",
            "options": [
              {
                "id": "a",
                "text": "Làm màn hình tối đi"
              },
              {
                "id": "b",
                "text": "Gửi quảng cáo"
              },
              {
                "id": "c",
                "text": "Mã hóa dữ liệu rồi đòi tiền"
              },
              {
                "id": "d",
                "text": "Tăng tiền điện"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vì vậy bản sao lưu tách rời và đã thử phục hồi là lá chắn quan trọng nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao không lưu mật khẩu bằng SHA-256 trần?",
            "options": [
              {
                "id": "a",
                "text": "Vì nó quá nhanh, kẻ xấu thử được hàng triệu mật khẩu mỗi giây"
              },
              {
                "id": "b",
                "text": "Vì nó giải mã được"
              },
              {
                "id": "c",
                "text": "Vì giá trị quá dài"
              },
              {
                "id": "d",
                "text": "Vì nó đã bị phá"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cần hàm chậm có muối như Argon2id hoặc scrypt.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "HMAC khác chữ ký số ở điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "HMAC không phát hiện được sửa đổi"
              },
              {
                "id": "b",
                "text": "HMAC dùng khóa công khai"
              },
              {
                "id": "c",
                "text": "HMAC che được nội dung"
              },
              {
                "id": "d",
                "text": "Hai bên chung một khóa nên không chống chối bỏ được"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Bên nhận cũng tạo được HMAC đó, nên không chứng minh được ai đã gửi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên nhận email \"sàn sắp khóa gian hàng\" kèm liên kết đăng nhập. Cách xử lý nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Bấm liên kết để xem cho chắc"
              },
              {
                "id": "b",
                "text": "Tự mở trang của sàn từ địa chỉ đã lưu và báo cho nhóm kỹ thuật"
              },
              {
                "id": "c",
                "text": "Trả lời email xin thêm thời gian"
              },
              {
                "id": "d",
                "text": "Chuyển tiếp cho mọi người cùng bấm thử"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tự đi vào bằng đường đã biết loại bỏ được trang giả, và báo sớm giúp người khác tránh bẫy.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Trang đơn hàng hiện đơn của người khác khi đổi số trên địa chỉ. Cách sửa gốc là gì?",
            "options": [
              {
                "id": "a",
                "text": "Giấu số đơn bằng chữ nhỏ"
              },
              {
                "id": "b",
                "text": "Bật HTTPS"
              },
              {
                "id": "c",
                "text": "Bắt khách đổi mật khẩu"
              },
              {
                "id": "d",
                "text": "Máy chủ kiểm tra quyền sở hữu đơn ở mỗi yêu cầu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đây là lỗi kiểm soát truy cập, đứng đầu danh sách OWASP 2025.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Kiểm tra chữ ký của một tệp báo \"Verified OK\". Điều nào vẫn chưa chắc chắn?",
            "options": [
              {
                "id": "a",
                "text": "Tệp có bị sửa sau khi ký không"
              },
              {
                "id": "b",
                "text": "Chữ ký có khớp với khóa không"
              },
              {
                "id": "c",
                "text": "Khóa công khai có thật sự thuộc về người đó không"
              },
              {
                "id": "d",
                "text": "Phép băm có chạy không"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cần chứng thư hoặc một kênh khác để xác nhận chủ của khóa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Bạn vô tình thấy kho sao lưu của một công ty để công khai. Cách làm nào đúng đạo đức nghề nghiệp?",
            "options": [
              {
                "id": "a",
                "text": "Không tải thêm, báo riêng cho công ty và chờ họ sửa"
              },
              {
                "id": "b",
                "text": "Tải hết về để làm bằng chứng"
              },
              {
                "id": "c",
                "text": "Đăng lên mạng để cảnh báo mọi người"
              },
              {
                "id": "d",
                "text": "Đòi tiền công trước khi báo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tải dữ liệu hay công bố đều làm tăng thiệt hại cho người có dữ liệu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Khi diễn tập sự cố, vì sao cần một thư ký ghi giờ và mọi quyết định?",
            "options": [
              {
                "id": "a",
                "text": "Để tìm người chịu lỗi"
              },
              {
                "id": "b",
                "text": "Để có dòng thời gian cho báo cáo và rút kinh nghiệm"
              },
              {
                "id": "c",
                "text": "Để kéo dài cuộc họp"
              },
              {
                "id": "d",
                "text": "Vì phần mềm bắt buộc"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trong lúc căng thẳng không ai nhớ đúng giờ; hạn 72 giờ lại tính từ lúc phát hiện.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao không nên bắt đầu hệ thống mới với chữ ký DSA?",
            "options": [
              {
                "id": "a",
                "text": "Vì DSA không có khóa bí mật"
              },
              {
                "id": "b",
                "text": "Vì DSA che nội dung"
              },
              {
                "id": "c",
                "text": "Vì chuẩn FIPS 186-5 chỉ còn cho dùng DSA để kiểm tra chữ ký cũ"
              },
              {
                "id": "d",
                "text": "Vì DSA cần máy chủ riêng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chọn ECDSA, EdDSA hoặc RSA cho chữ ký mới.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Mã affine y = 3x + 5 (mod 26), với A = 0. Chữ H (7) được mã thành chữ nào?",
            "options": [
              {
                "id": "a",
                "text": "Z"
              },
              {
                "id": "b",
                "text": "B"
              },
              {
                "id": "c",
                "text": "V"
              },
              {
                "id": "d",
                "text": "A"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "3 × 7 + 5 = 26, chia 26 dư 0, tức chữ A.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "RSA có p = 3, q = 11, e = 3. Khóa bí mật d là số nào?",
            "options": [
              {
                "id": "a",
                "text": "7"
              },
              {
                "id": "b",
                "text": "3"
              },
              {
                "id": "c",
                "text": "9"
              },
              {
                "id": "d",
                "text": "11"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "φ = 2 × 10 = 20; 3 × 7 = 21 = 20 + 1.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Một sự cố gây thiệt hại 300 triệu đồng, xác suất 10% mỗi năm. Biện pháp A tốn 12 triệu đồng, hạ xác suất xuống 2%. Lợi ích ròng mỗi năm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "30 triệu đồng"
              },
              {
                "id": "b",
                "text": "12 triệu đồng"
              },
              {
                "id": "c",
                "text": "24 triệu đồng"
              },
              {
                "id": "d",
                "text": "18 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "300 × (10% - 2%) = 24; 24 - 12 = 12.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Nhật ký có ba IP: IP 1 thử 80 tài khoản, sai 3%; IP 2 thử 45 tài khoản, sai 97%; IP 3 thử 1 tài khoản, sai 100%. Theo luật \"từ 10 tài khoản và sai trên 80%\", chặn IP nào?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ IP 1"
              },
              {
                "id": "b",
                "text": "IP 2 và IP 3"
              },
              {
                "id": "c",
                "text": "Chỉ IP 2"
              },
              {
                "id": "d",
                "text": "Cả ba"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "IP 1 có thể là văn phòng dùng chung mạng; IP 3 là một người quên mật khẩu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm có 4 người, mỗi người 6 giờ. Việc: phân tích nhật ký 9 giờ, viết báo cáo 8 giờ, làm trang chiếu 5 giờ, diễn tập 1 giờ cả nhóm. Còn dư bao nhiêu giờ?",
            "options": [
              {
                "id": "a",
                "text": "Thiếu 2 giờ"
              },
              {
                "id": "b",
                "text": "Dư 2 giờ"
              },
              {
                "id": "c",
                "text": "Dư 1 giờ"
              },
              {
                "id": "d",
                "text": "Vừa đủ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Có 4 × 6 = 24 giờ; cần 9 + 8 + 5 + 4 × 1 = 26 giờ. Phải bớt việc hoặc thêm thời gian ngay từ đầu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sec_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Chứng thư của Khôi hết hạn ngày 30/6/2026. Hợp đồng ký ngày 12/6/2026 có dấu thời gian, bị tranh chấp năm 2028. Nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Hợp đồng mất giá trị từ ngày 30/6/2026"
              },
              {
                "id": "b",
                "text": "Phải ký lại mỗi năm"
              },
              {
                "id": "c",
                "text": "Dấu thời gian thay được chữ ký"
              },
              {
                "id": "d",
                "text": "Chứng minh được là đã ký khi chứng thư còn hiệu lực"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ngày 12/6/2026 nằm trong hạn, và dấu thời gian chứng minh ngày đó.",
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
      "id": "sec_ann_welcome",
      "classId": "public_lms_ecsec_076774",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa An toàn và bảo mật thương mại điện tử (076774)!",
      "content": "Khóa học có 8 chương trong 10 tuần, bám theo đề cương 076774 và thêm phần bảo vệ thanh toán, đăng nhập, trang web cùng bốn bài thực hành. Hãy đọc bài hướng dẫn học, mở trang dữ liệu, rồi vào Chương 1 để gặp cửa hàng Sen Nhỏ. Mọi công cụ dùng trong khóa đều miễn phí. Chỉ thực hành trên máy và dữ liệu của chính bạn. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-27T12:00:00Z"
    }
  ]
}
SEC_SEED_JSON;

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
