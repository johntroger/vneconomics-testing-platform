<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Blockchain trong kinh tế số (079782)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/blockchainLmsSeed.ts (7 modules, 37 published items).
 */

function ensureBlockchainFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_blockchain_079782';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['bcd_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'BLOC_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_blockchain_079782",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079782",
    "title": "Blockchain trong kinh tế số (079782) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 079782 (3 tín chỉ, 6 chương). Gồm 18 bài giảng ngắn, 17 video, 43 flashcard, 64 câu trắc nghiệm và 3 bài thực hành. Nội dung đi từ hàm băm, đồng thuận, hợp đồng thông minh, tài chính và chính sách đến tokenomics, pháp lý và tự tạo token trên mạng thử nghiệm. Khóa học không tư vấn đầu tư.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "BLOC01",
    "coverTheme": "slate-midnight",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "60 giờ có hướng dẫn + 90 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Vận dụng kiến thức về blockchain để giải quyết các vấn đề của ngành kinh tế số.",
        "CLO2 (K2): Phân tích xu hướng công nghệ blockchain trong kinh tế và quản trị, cùng hành vi người tiêu dùng trên không gian số.",
        "CLO3 (S3): Ứng dụng blockchain trong kinh tế và kinh doanh.",
        "CLO4 (S4): Giải quyết các vấn đề trong môi trường quản trị phi tập trung trên blockchain và sáng tạo nội dung kỹ thuật số trên nền tảng web3.",
        "CLO5 (A2): Thích ứng với sự thay đổi trong nhiều bối cảnh, có định hướng tương lai rõ ràng, thể hiện động cơ khởi nghiệp, đổi mới sáng tạo và học tập suốt đời."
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
          "topic": "Chương 1: Tổng quan về công nghệ blockchain – Blockchain 1.0",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 1. Tự băm dữ liệu và tính tốc độ tăng cung của Bitcoin."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Blockchain 2.0",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 2. Tính phí gas và điểm thanh lý của khoản vay."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Blockchain 3.0",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 3. Trả lời sáu câu hỏi để biết có cần blockchain không."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Blockchain trong kinh tế",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 4. Làm bài thuyết trình giữa kỳ (20%)."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Blockchain trong kinh doanh",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 5. Đọc tokenomics và tính runway của một dự án."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Tạo token và hợp đồng thông minh",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 6. Tạo token thử nghiệm trên Remix."
        },
        {
          "week": "Tuần 7 (60g)",
          "topic": "Thực hành nhóm và tiểu luận",
          "activity": "Hoàn thiện token và nội dung số của nhóm (30%), viết tiểu luận cuối kỳ (50%), tự kiểm tra bằng đề tổng hợp 16 câu."
        }
      ],
      "capstoneScenario": {
        "title": "Từ một vấn đề thật đến một token thử nghiệm",
        "description": "Xuyên suốt khóa học, nhóm bạn theo một vấn đề có thật của lớp học, câu lạc bộ hoặc doanh nghiệp nhỏ. Mỗi chương thêm một phần: cơ chế, thiết kế hợp đồng, quyết định có cần blockchain không, tác động kinh tế, tokenomics và pháp lý, rồi sản phẩm chạy trên môi trường thử nghiệm.",
        "deliverables": [
          "Bài thuyết trình đánh giá trường hợp sử dụng với ba phương án (Chương 3, 4)",
          "Token, hợp đồng thông minh, bảng kiểm thử và nội dung số của nhóm (Chương 5, 6)",
          "Tiểu luận cá nhân về một quyết định doanh nghiệp, chính sách hoặc quản trị (Tuần 7)"
        ]
      },
      "resourcePortals": [
        {
          "name": "NIST: Blockchain Technology Overview",
          "url": "https://csrc.nist.gov/pubs/ir/8202/final",
          "category": "Tài liệu mở"
        },
        {
          "name": "MIT OpenCourseWare: Blockchain and Money",
          "url": "https://ocw.mit.edu/courses/15-s12-blockchain-and-money-fall-2018/",
          "category": "Khóa học mở"
        },
        {
          "name": "Mastering Bitcoin (bản mở)",
          "url": "https://github.com/bitcoinbook/bitcoinbook",
          "category": "Giáo trình mở"
        },
        {
          "name": "ethereum.org: Tài liệu cho người phát triển",
          "url": "https://ethereum.org/en/developers/docs/evm/",
          "category": "Hợp đồng thông minh"
        },
        {
          "name": "Anders Brownworth: Trình diễn blockchain",
          "url": "https://andersbrownworth.com/blockchain/",
          "category": "Mô phỏng"
        },
        {
          "name": "OpenZeppelin: Hướng dẫn ERC-20",
          "url": "https://docs.openzeppelin.com/contracts/5.x/erc20",
          "category": "Hợp đồng thông minh"
        },
        {
          "name": "Remix: Tạo và triển khai hợp đồng",
          "url": "https://remix-ide.readthedocs.io/en/latest/create_deploy.html",
          "category": "Hợp đồng thông minh"
        },
        {
          "name": "Atlantic Council: CBDC Tracker",
          "url": "https://www.atlanticcouncil.org/cbdctracker/",
          "category": "Số liệu"
        },
        {
          "name": "Luật Công nghiệp công nghệ số (71/2025/QH15)",
          "url": "https://thuvienphapluat.vn/van-ban/Cong-nghe-thong-tin/Luat-Cong-nghiep-cong-nghe-so-2025-so-71-2025-QH15-621341.aspx",
          "category": "Pháp luật"
        }
      ]
    },
    "createdAt": "2026-12-24T12:00:00Z",
    "updatedAt": "2026-12-24T12:00:00Z"
  },
  "modules": [
    {
      "id": "bcd_m00",
      "classId": "public_lms_blockchain_079782",
      "title": "Tổng quan & Định hướng học tập (079782)",
      "description": "Lộ trình 7 tuần (150 giờ), tài liệu mở, cách đánh giá 30–20–50 và nguyên tắc an toàn.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    },
    {
      "id": "bcd_m01",
      "classId": "public_lms_blockchain_079782",
      "title": "Chương 1: Tổng quan về công nghệ blockchain – Blockchain 1.0",
      "description": "Tuần 1 • 15 giờ • CLO1, CLO2, CLO5 • Hàm băm, đồng thuận, Bitcoin, Ethereum, NFT, stablecoin và CBDC",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    },
    {
      "id": "bcd_m02",
      "classId": "public_lms_blockchain_079782",
      "title": "Chương 2: Blockchain 2.0",
      "description": "Tuần 2 • 15 giờ • CLO1, CLO2, CLO4 • DeFi, hợp đồng thông minh, gas, ví, DAO và trí tuệ nhân tạo",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    },
    {
      "id": "bcd_m03",
      "classId": "public_lms_blockchain_079782",
      "title": "Chương 3: Blockchain 3.0",
      "description": "Tuần 3 • 15 giờ • CLO1, CLO2, CLO3, CLO5 • Định danh số, chính phủ, y tế, giáo dục và khi nào không cần blockchain",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    },
    {
      "id": "bcd_m04",
      "classId": "public_lms_blockchain_079782",
      "title": "Chương 4: Blockchain trong kinh tế",
      "description": "Tuần 4 • 15 giờ • CLO1, CLO2, CLO3, CLO4 • Mở rộng, chính sách, ngân hàng, sàn giao dịch, bù trừ và chuỗi cung ứng",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    },
    {
      "id": "bcd_m05",
      "classId": "public_lms_blockchain_079782",
      "title": "Chương 5: Blockchain trong kinh doanh",
      "description": "Tuần 5 • 15 giờ • CLO1, CLO2, CLO3, CLO5 • Kế toán, tokenomics, định giá, dòng tiền và pháp lý",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    },
    {
      "id": "bcd_m06",
      "classId": "public_lms_blockchain_079782",
      "title": "Chương 6: Tạo token và hợp đồng thông minh",
      "description": "Tuần 6 và 7 • 75 giờ • CLO1–CLO5 • ERC-20, Remix, kiểm thử, nội dung web3, tiểu luận và đề tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i00_guide",
      "moduleId": "bcd_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 7 tuần và cách đánh giá 30–20–50",
      "summary": "Cách học từng chương, tài liệu theo đề cương 079782, cách tính điểm và nguyên tắc an toàn.",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau 6 chương, bạn giải thích được blockchain hoạt động ra sao, biết khi nào **không** nên dùng nó, đọc được thiết kế kinh tế của một token, và tự tạo được một token cùng một hợp đồng thông minh trên môi trường thử nghiệm.\n\nKhóa học bám theo đề cương **Blockchain trong kinh tế số (079782)**, 3 tín chỉ, **150 giờ**: 60 giờ có hướng dẫn và 90 giờ tự học. Học phần không yêu cầu môn tiên quyết. Bạn không cần biết lập trình trước.\n\n**Tài liệu theo đề cương:**\n\n- Melanie Swan (2018, bản dịch), *Blockchain: Khởi nguồn cho một nền kinh tế mới*. Đây là tài liệu chính.\n- Marc Beckman (2022, bản dịch), *NFT: Cuộc cách mạng công nghệ*.\n- Vyas, Beije và Krishnamachari (2019), Tapscott và Tapscott (2018), Prusty (2018), Gaur và cộng sự (2018), Antonopoulos (2017) để đọc thêm.\n\nPhần lớn sách trên in trước khi Ethereum chuyển sang PoS và trước khi Việt Nam có luật về tài sản số. Khóa học đã cập nhật số liệu và luật đến tháng 12/2026.\n\n## 2. Học mỗi chương thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trong một phút trước khi đọc tiếp.\n2. **Xem video**, đọc bài, tự làm lại các ví dụ bằng giấy hoặc bảng tính.\n3. **Lật flashcard** một lần ngay sau khi học và một lần sau hai ngày.\n4. **Làm quiz.** Dưới 70% thì đọc lời giải thích, xem lại bài rồi làm lần nữa.\n\nMỗi tuần nên dành khoảng 15 giờ cho một chương. Tuần 7 dành 60 giờ cho thực hành nhóm và tiểu luận. Giá tài sản trong các ví dụ là **giả định** để dễ tính, trừ khi có ghi nguồn.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Quá trình: làm việc nhóm | 30% | Bài tập nhóm tạo token ở Chương 6 |\n| Giữa kỳ: thuyết trình | 20% | Bài thuyết trình ở Chương 4 |\n| Cuối kỳ: tiểu luận | 50% | Tiểu luận ở Chương 6 |\n\nĐề cương không có thi trắc nghiệm. Quiz trong khóa giúp bạn tự kiểm tra. Điểm tổng kết **trên hệ thống** được tính theo ba phần: bài tập 50%, quiz 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định theo tỷ lệ 30, 20 và 50. Chứng nhận của khóa mở cần hoàn thành ít nhất 80% bài học và đạt từ 4,0 trên 10.\n\n## 4. Bốn nguyên tắc an toàn\n\n- **Chỉ dùng môi trường thử nghiệm.** Không cần nạp tiền thật ở bất kỳ bước nào của khóa học.\n- **Giữ kín cụm từ khôi phục và khóa riêng.** Ban biên tập và giảng viên không bao giờ hỏi.\n- **Không chào bán token** cho bất kỳ ai, kể cả bạn bè.\n- **Khóa học không tư vấn đầu tư.** Tên dự án được nhắc để minh họa, không phải lời giới thiệu.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://csrc.nist.gov/pubs/ir/8202/final",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i00_nist",
      "moduleId": "bcd_m00",
      "itemType": "DOCUMENT",
      "title": "Tài liệu mở: Blockchain Technology Overview (NIST)",
      "summary": "Báo cáo nền tảng của cơ quan tiêu chuẩn Mỹ về cấu trúc, đồng thuận và cách cân nhắc ứng dụng blockchain.",
      "contentText": "Báo cáo [Blockchain Technology Overview, NISTIR 8202](https://csrc.nist.gov/pubs/ir/8202/final) đọc miễn phí. Hãy đọc phần hàm băm và đồng thuận cùng Chương 1, phần cân nhắc ứng dụng cùng Chương 3 và 4.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://ocw.mit.edu/courses/15-s12-blockchain-and-money-fall-2018/",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i00_mit",
      "moduleId": "bcd_m00",
      "itemType": "DOCUMENT",
      "title": "Khóa học mở: Blockchain and Money (MIT OpenCourseWare)",
      "summary": "Khóa học của MIT về tiền, tài chính và blockchain, có video và tài liệu đọc miễn phí.",
      "contentText": "Khóa [Blockchain and Money](https://ocw.mit.edu/courses/15-s12-blockchain-and-money-fall-2018/) của MIT, giấy phép CC BY-NC-SA 4.0. Khóa quay năm 2018 nên số liệu và luật đã cũ, còn cách đặt vấn đề vẫn rất tốt. Hãy xem song song với Chương 2, 4 và 5.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=bBC-nXj3Ng4",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i01_art",
      "moduleId": "bcd_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Cuốn sổ không ai sửa được một mình",
      "summary": "Hiểu blockchain, hàm băm SHA-256, sổ cái bất biến và mạng ngang hàng bằng một phép thử có số thật.",
      "contentText": "> Câu hỏi của bài: **ai cũng có thể mở máy lên và sửa bản sao sổ cái của mình. Vậy vì sao không ai lừa được cả mạng?**\n\nHọc xong bài này, bạn giải thích được blockchain gồm những phần nào và tính được vì sao sửa một giao dịch cũ lại khó *(CLO1)*.\n\n## 1. Blockchain là gì?\n\n**Blockchain (chuỗi khối)** là một cuốn sổ ghi giao dịch được nhiều máy cùng giữ. Giao dịch được gom thành **khối**. Mỗi khối chứa dấu vân tay của khối trước, nên các khối móc vào nhau thành chuỗi.\n\nHãy so với cuốn sổ của ngân hàng:\n\n| Tiêu chí | Sổ của ngân hàng | Blockchain công khai |\n| :--- | :--- | :--- |\n| Ai giữ sổ | Ngân hàng | Hàng nghìn máy |\n| Ai được ghi | Nhân viên có quyền | Máy thắng lượt theo luật chung |\n| Sửa sai | Ngân hàng điều chỉnh | Ghi thêm giao dịch mới, không xóa cái cũ |\n| Tin vào ai | Tổ chức và pháp luật | Luật của phần mềm, mật mã và lợi ích kinh tế |\n\nBlockchain 1.0 là giai đoạn dùng công nghệ này cho **tiền**. Blockchain 2.0 thêm **hợp đồng**. Blockchain 3.0 mở sang **các lĩnh vực ngoài tài chính**. Cách chia này do Melanie Swan đưa ra. Nó giúp sắp xếp kiến thức, chứ không phải ba phiên bản phần mềm.\n\n## 2. SHA-256: dấu vân tay của dữ liệu\n\n**Hàm băm** biến dữ liệu dài bất kỳ thành một chuỗi có độ dài cố định. SHA-256 luôn cho ra 256 bit, viết thành 64 ký tự. Nó có bốn tính chất:\n\n- **Cố định:** cùng đầu vào luôn cho cùng kết quả.\n- **Một chiều:** từ kết quả không suy ngược ra đầu vào được.\n- **Nhạy:** đổi một chữ thì kết quả đổi hoàn toàn.\n- **Khó trùng:** thực tế không tìm được hai đầu vào có cùng kết quả.\n\nVí dụ, mã băm của `Blockchain` bắt đầu bằng `625da44e`. Mã băm của `blockchain` bắt đầu bằng `ef7797e1`. Chỉ khác một chữ hoa.\n\nBăm **không phải** mã hóa. Dữ liệu mã hóa có thể giải ra nếu có khóa. Dữ liệu đã băm thì không có khóa nào để giải.\n\n> [!EXAMPLE] Ví dụ 1: Đào một khối thu nhỏ\n> **Dữ liệu:** `An tra Binh 50`. **Luật chơi:** thêm một con số vào cuối sao cho mã băm bắt đầu bằng bốn số 0.\n> **Xác suất mỗi lần thử:** mỗi ký tự có 16 khả năng, nên là 1 trên 16 mũ 4, bằng 1 trên 65.536.\n> **Kết quả khi máy thử lần lượt từ 0:** số 11239 thỏa mãn. Mã băm của `An tra Binh 50|11239` bắt đầu bằng `0000128004a7`.\n> **Bây giờ sửa 50 thành 500:** mã băm thành `991844a243a6`. Bốn số 0 biến mất, ai kiểm tra cũng thấy ngay.\n> **Muốn che dấu vết,** kẻ gian phải dò lại con số cho khối này và cho mọi khối phía sau.\n> **Nhận xét:** tìm con số thì tốn hàng nghìn lần thử, còn kiểm tra chỉ cần một lần.\n\n## 3. Sổ cái bất biến nghĩa là gì?\n\n\"Bất biến\" nghĩa là **rất tốn kém để sửa**, không phải \"không thể sửa về mặt vật lý\". Giả sử kẻ tấn công nắm tỷ lệ sức mạnh $q$, phần trung thực nắm $p = 1 - q$. Khi hắn đang chậm $z$ khối, khả năng đuổi kịp xấp xỉ:\n\n$$P = \\left(\\frac{q}{p}\\right)^z \\quad (q < p)$$\n\n> [!EXAMPLE] Ví dụ 2: Vì sao nên chờ thêm vài khối?\n> **Kẻ tấn công nắm 10%, chậm 6 khối:** 0,1 chia 0,9, lũy thừa 6, bằng khoảng 0,000002. Tức hai phần triệu.\n> **Kẻ tấn công nắm 30%, chậm 6 khối:** 0,3 chia 0,7, lũy thừa 6, bằng khoảng 0,006. Tức 0,6%.\n> **Kẻ tấn công nắm hơn 50%:** sớm muộn cũng đuổi kịp. Đây là **tấn công 51%**.\n> **Bài học:** đơn hàng nhỏ có thể chờ ít khối, giao dịch lớn nên chờ lâu hơn. Mạng nhỏ dễ bị tấn công hơn mạng lớn.\n\nSổ khó sửa **không** có nghĩa dữ liệu trong sổ là đúng. Nếu người ghi nhập sai ngay từ đầu, blockchain sẽ giữ cái sai đó rất cẩn thận.\n\n## 4. Mạng ngang hàng phân tán\n\nTrong **mạng P2P**, mỗi máy (gọi là **nút**) nối với một số máy khác và chuyển tiếp tin mới. Không có máy chủ trung tâm để tắt. Khi nhận một khối, nút **tự kiểm tra** theo luật: chữ ký đúng chưa, số dư đủ không, mã băm đạt chưa. Khối sai bị loại, dù người gửi là ai.\n\nQuyền tiêu tiền đến từ **khóa riêng**. Khóa riêng tạo chữ ký số, còn khóa công khai và địa chỉ để người khác kiểm tra. Mất khóa riêng là mất quyền tiêu. Ai có khóa riêng thì người đó tiêu được.\n\nBây giờ trả lời câu hỏi đầu bài. Bạn sửa được bản sao của mình, nhưng các nút khác tự kiểm tra và bác bỏ nó. Muốn thắng, bạn phải làm lại công việc nhanh hơn toàn bộ phần còn lại của mạng.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=M3EFi_POhps",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i01_art2",
      "moduleId": "bcd_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Ai được ghi trang tiếp theo?",
      "summary": "So sánh các cơ chế đồng thuận, tính khả năng chịu lỗi Byzantine và cái giá của PoW, PoS.",
      "contentText": "> Câu hỏi của bài: **hàng nghìn máy không quen nhau, có máy hỏng, có máy nói dối. Làm sao chúng đồng ý về một cuốn sổ?**\n\nHọc xong bài này, bạn phân tích được ưu và nhược điểm của các cơ chế đồng thuận và chọn được loại phù hợp với một tình huống *(CLO1, CLO2)*.\n\n## 1. Bài toán các vị tướng Byzantine\n\nCác vị tướng vây một thành và chỉ liên lạc bằng người đưa tin. Họ phải cùng tấn công hoặc cùng rút. Một số tướng là kẻ phản bội và gửi tin trái ngược nhau. Làm sao những người trung thực vẫn hành động thống nhất?\n\nTrong mạng máy tính, \"kẻ phản bội\" là nút hỏng, chậm hoặc cố tình gian lận. Hệ thống vẫn chạy đúng khi có những nút như vậy gọi là có **khả năng chịu lỗi Byzantine (BFT)**. Với nhóm thuật toán BFT kinh điển, muốn chịu được $f$ nút gian lận thì cần ít nhất:\n\n$$n = 3f + 1$$\n\n> [!EXAMPLE] Ví dụ 1: Cần bao nhiêu nút?\n> **Ngân hàng muốn chịu được 1 nút gian lận:** cần 3 × 1 + 1 = 4 nút.\n> **Muốn chịu được 3 nút:** cần 10 nút.\n> **Mạng có 12 nút:** 12 trừ 1 bằng 11, chia 3 được 3,67. Lấy phần nguyên, chịu được 3 nút.\n> **Mạng có 49 nút:** 48 chia 3 bằng 16 nút.\n> **Lưu ý:** 49 nút do một tổ chức vận hành thì vẫn chỉ là một người quyết định. Hãy hỏi **ai** giữ các nút, không chỉ hỏi có **bao nhiêu** nút.\n\n## 2. Giao thức đồng thuận làm gì?\n\nMột **giao thức đồng thuận** trả lời ba câu hỏi: ai được đề xuất khối, khi nào khối được coi là chắc chắn, và làm sai thì mất gì. Câu thứ ba quan trọng nhất. Trong mạng mở, ai cũng có thể tạo hàng nghìn danh tính giả, gọi là **tấn công Sybil**. Vì vậy quyền ghi sổ phải gắn với một thứ tốn kém.\n\n## 3. PoW: bằng chứng công việc\n\nCác **thợ đào** đua nhau dò con số như Ví dụ 1 ở Bài 1.1. Ai tìm ra trước thì được ghi khối và nhận thưởng. Độ khó tự điều chỉnh để Bitcoin có trung bình một khối mỗi 10 phút.\n\n- **Ưu điểm:** chạy từ năm 2009, luật đơn giản, ai có máy và điện đều tham gia được.\n- **Nhược điểm:** tốn điện, máy chuyên dụng đắt, thợ đào dồn về các nhóm lớn.\n\nĐiện không bị lãng phí một cách vô nghĩa: nó là hàng rào khiến tấn công trở nên đắt. Nhưng xã hội có quyền hỏi liệu hàng rào rẻ hơn có đủ tốt không.\n\n## 4. PoS: bằng chứng cổ phần\n\nNgười tham gia **khóa tiền** làm tài sản bảo đảm. Phần mềm chọn ngẫu nhiên người đề xuất khối, khả năng được chọn tăng theo số tiền khóa. Người gian lận bị **cắt tiền khóa (slashing)**.\n\nEthereum chuyển từ PoW sang PoS ngày 15/09/2022. Theo ethereum.org, mức tiêu thụ năng lượng giảm khoảng **99,95%**.\n\n> [!EXAMPLE] Ví dụ 2: Bao lâu mới đến lượt một người xác thực nhỏ?\n> **Giả định:** mạng có 1.000.000 suất xác thực, mỗi suất khóa 32 ETH. Mỗi 12 giây có một khối.\n> **Số khối mỗi ngày:** 86.400 chia 12 bằng 7.200.\n> **Thời gian chờ trung bình của một suất:** 1.000.000 chia 7.200, khoảng 139 ngày.\n> **Vì vậy** người ít tiền thường gộp vốn vào dịch vụ chung. Dịch vụ lớn lên thì quyền lực lại tập trung.\n> **Kết luận:** PoS giải quyết chuyện điện, nhưng không tự giải quyết chuyện tập trung.\n\n## 5. So sánh nhanh\n\n| Cơ chế | Quyền ghi sổ gắn với | Hợp với | Điểm yếu |\n| :--- | :--- | :--- | :--- |\n| PoW | Máy và điện | Mạng mở, cần trung lập | Tốn điện, chậm |\n| PoS | Tiền bị khóa | Mạng mở, nhiều ứng dụng | Người giàu có thêm ảnh hưởng |\n| PoA (bằng chứng thẩm quyền) | Danh tính được cấp phép | Mạng của cơ quan, doanh nghiệp | Phải tin nhóm được chọn |\n| BFT kinh điển | Danh sách nút biết trước | Nhóm nhỏ, cần nhanh | Nhiều nút thì chậm |\n\nKhông có cơ chế tốt nhất cho mọi việc. Mạng thanh toán toàn cầu cần trung lập. Mạng xác thực bằng cấp của một quốc gia có thể cần danh tính rõ và tốc độ hơn.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=FkUn86bH34M",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i01_art3",
      "moduleId": "bcd_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Cùng một màn hình giá, sáu loại tài sản khác nhau",
      "summary": "Phân biệt Bitcoin, Ethereum, Cardano, NFT, stablecoin, CBDC, meme và đọc đúng con số vốn hóa.",
      "contentText": "> Câu hỏi của bài: **một đồng meme có vốn hóa 100 tỷ đồng. Người giữ 1% có bán được 1 tỷ không?**\n\nHọc xong bài này, bạn phân loại được tài sản mã hóa, đọc đúng số liệu thị trường và nêu được giới hạn của blockchain *(CLO1, CLO2, CLO5)*.\n\n## 1. Bức tranh thị trường\n\nNgày 23/12/2026, tổng vốn hóa tài sản mã hóa vào khoảng **1.730 tỷ USD**, trong đó Bitcoin chiếm **55%**. Con số thay đổi từng giờ. Khi trích dẫn, hãy ghi ngày và nguồn.\n\nNguồn: [Au79 Macro dẫn CoinMarketCap](https://martyau79.substack.com/p/23dec2026-crypto-and-macro-liquidity).\n\n**Coin** là đồng gốc của một blockchain, dùng để trả phí mạng. **Token** được tạo bằng hợp đồng trên blockchain có sẵn. Từ \"tiền mã hóa\" quen miệng, nhưng nhiều loại không hoạt động như tiền.\n\n## 2. Bitcoin: \"vàng kỹ thuật số\"\n\nBitcoin có trần **21 triệu** đồng. Phần thưởng khối giảm một nửa sau mỗi 210.000 khối, khoảng bốn năm. Từ tháng 4/2024, thưởng là 3,125 BTC mỗi khối. Tháng 3/2026, đồng thứ 20 triệu đã được đào.\n\n> [!EXAMPLE] Ví dụ 1: Bitcoin tăng cung nhanh đến đâu?\n> **Mỗi ngày:** 144 khối × 3,125 = 450 BTC.\n> **Mỗi năm:** 450 × 365 = 164.250 BTC.\n> **So với 20 triệu đang có:** khoảng 0,82% mỗi năm.\n> **Sau lần giảm kế tiếp, dự kiến năm 2028:** còn khoảng 0,4%.\n> **Cẩn thận:** cung tăng chậm không bảo đảm giá tăng. Giá còn tùy cầu, và cầu có thể giảm mạnh.\n\nCách gọi \"vàng kỹ thuật số\" nhấn vào độ khan hiếm. Khác với vàng, Bitcoin mới có từ 2009 và giá dao động mạnh hơn nhiều.\n\nNguồn: [The Block, tháng 3/2026](https://www.theblock.co/post/392660/bitcoin-mined-supply-hits-20-million-btc).\n\n## 3. Ethereum và Cardano\n\n**Ethereum** đi tiên phong về **hợp đồng thông minh**: người dùng gửi lên mạng cả chương trình, không chỉ lệnh chuyển tiền. Bạn sẽ học kỹ ở Chương 2 và tự viết ở Chương 6.\n\n**Cardano** nổi bật ở **quản trị phi tập trung**. Thay đổi lớn phải qua biểu quyết của ba nhóm: đại diện được ủy quyền (DRep), đơn vị vận hành cụm cổ phần (SPO) và Ủy ban Hiến pháp. Một đề xuất cần ít nhất hai trong ba nhóm đồng ý. Đó là thử nghiệm về cách một cộng đồng tự đặt luật, và chưa chứng minh được là tốt hơn mọi cách khác.\n\nNguồn: [Cardano Foundation](https://cardanofoundation.org/governance).\n\n## 4. NFT, stablecoin, CBDC và meme\n\n- **NFT (token không thể thay thế):** mỗi token có mã riêng, dùng cho tranh số, vé, chứng nhận. Mua NFT là sở hữu **token**. Bản quyền tác phẩm chỉ thuộc về bạn nếu có thỏa thuận riêng.\n- **Stablecoin:** token được thiết kế để giữ giá, thường theo USD. Có loại bảo chứng bằng tiền và trái phiếu, có loại bảo chứng bằng tài sản mã hóa, có loại dựa vào thuật toán. TerraUSD thuộc loại cuối và sụp đổ tháng 5/2022.\n- **CBDC:** tiền số do ngân hàng trung ương phát hành, là nghĩa vụ của nhà nước. Nó không nhất thiết dùng blockchain.\n- **Meme:** token ra đời từ câu đùa hoặc trào lưu, thường không có dòng tiền hay công dụng. Giá dựa vào sự chú ý.\n\nCuối tháng 12/2026, tổng cung stablecoin khoảng 277 tỷ USD, riêng USDT chiếm khoảng 61%. Về CBDC, Atlantic Council đếm được 146 quốc gia và liên minh tiền tệ đang tìm hiểu, nhưng chỉ **3 nước** phát hành chính thức.\n\nNguồn: [DefiLlama](https://defillama.com/stablecoins), [Atlantic Council, cập nhật tháng 5/2026](https://www.atlanticcouncil.org/cbdctracker/).\n\n> [!EXAMPLE] Ví dụ 2: Vốn hóa 100 tỷ có thật là 100 tỷ?\n> **Đồng meme:** 1 tỷ token, giá giao dịch cuối là 100 đồng. Vốn hóa: 100 tỷ đồng.\n> **Kho thanh khoản** để mua bán chỉ có 200 triệu đồng và 2 triệu token.\n> **Người giữ 1%** đem bán 10 triệu token. Kho giữ tích hai bên không đổi: 200 × 2 = 400.\n> **Sau khi bán:** kho có 12 triệu token, nên còn 400 chia 12 = 33,3 triệu đồng.\n> **Người bán nhận:** 200 trừ 33,3 bằng 166,7 triệu đồng, không phải 1 tỷ.\n> **Giá mới:** 33,3 triệu chia 12 triệu token, khoảng 2,8 đồng. Giảm 97%.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Vốn hóa là giá cuối nhân số lượng. Nó không phải số tiền có thể rút ra.\n\n## 5. Giới hạn của blockchain và tiền mã hóa\n\n- **Tốc độ và phí:** mạng công khai xử lý chậm hơn hệ thống thẻ, phí tăng khi đông.\n- **Không có nút hoàn tác:** chuyển nhầm hoặc bị lừa thì khó đòi lại.\n- **Dữ liệu vào sai thì ra sai:** blockchain không kiểm chứng được thế giới thật.\n- **Riêng tư:** giao dịch công khai vĩnh viễn, địa chỉ có thể bị lần ra chủ.\n- **Lừa đảo:** hứa lãi cố định, ép nạp thêm, giả danh người nổi tiếng.\n\n> [!TIP] Góc nhìn Việt Nam\n> Chỉ số chấp nhận tài sản mã hóa năm 2026 của Chainalysis xếp Việt Nam **hạng 18** trên 117 quốc gia, riêng dòng tiền tổng xếp hạng 7. Nhiều bài báo vẫn nhắc các thứ hạng cao hơn của những năm trước. Cách tính năm 2026 gồm bốn chỉ số con, nên hạng của các năm không so thẳng với nhau được. Từ 01/01/2026, Luật Công nghiệp công nghệ số công nhận **tài sản số** là tài sản. Điều đó không biến tài sản mã hóa thành tiền để thanh toán.\n> Nguồn: [Chainalysis 2026](https://www.chainalysis.com/blog/2026-global-crypto-adoption-index/), [Luật 71/2025/QH15](https://thuvienphapluat.vn/van-ban/Cong-nghe-thong-tin/Luat-Cong-nghiep-cong-nghe-so-2025-so-71-2025-QH15-621341.aspx)\n\n> [!WARNING] Lỗi hay gặp khi làm bài\n> **Nói \"băm là mã hóa\".** Băm không có khóa để giải.\n> **Nói \"dữ liệu trên blockchain luôn đúng\".** Nó chỉ khó sửa sau khi ghi.\n> **Đồng nhất stablecoin với CBDC.** Stablecoin do công ty hoặc giao thức phát hành, CBDC do ngân hàng trung ương.\n> **Coi vốn hóa là tiền đã đổ vào.** Hãy xem cả thanh khoản.\n\nKhóa học này giải thích cơ chế và rủi ro. Nó không khuyên bạn mua hay bán tài sản nào.\n\n## Tự luyện và kiểm tra cuối chương\n\n1. Mạng BFT có 22 nút. Chịu được tối đa bao nhiêu nút gian lận?\n2. Mã băm phải bắt đầu bằng ba số 0. Trung bình cần thử bao nhiêu lần?\n3. Một mạng thưởng 5 đồng mỗi khối, 1.000 khối mỗi ngày, đang lưu hành 50 triệu đồng. Tốc độ tăng cung mỗi năm là bao nhiêu?\n\n*Đáp án: (1) 21 chia 3 bằng 7 nút. (2) 16 mũ 3 bằng 4.096 lần. (3) 5.000 × 365 = 1.825.000, chia 50 triệu bằng 3,65%.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Anders Brownworth, bản trình diễn blockchain trên trình duyệt](https://andersbrownworth.com/blockchain/).\n- [NIST, Blockchain Technology Overview](https://csrc.nist.gov/pubs/ir/8202/final).\n- [Mastering Bitcoin, bản mở trên GitHub](https://github.com/bitcoinbook/bitcoinbook).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i01_fc",
      "moduleId": "bcd_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Công nghệ blockchain (7 thẻ)",
      "summary": "Ghi nhớ hàm băm, chịu lỗi Byzantine, PoW, PoS và các loại tài sản mã hóa.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bcd_fc01_1",
            "front": "Bốn tính chất chính của SHA-256?",
            "back": "Cố định, một chiều, nhạy với thay đổi nhỏ và khó tìm hai đầu vào trùng kết quả."
          },
          {
            "id": "bcd_fc01_2",
            "front": "Vì sao sửa khối cũ làm hỏng các khối sau?",
            "back": "Mỗi khối chứa mã băm của khối trước. Sửa một khối thì mã băm đổi, nên mọi liên kết phía sau sai."
          },
          {
            "id": "bcd_fc01_3",
            "front": "Mạng BFT kinh điển cần bao nhiêu nút để chịu f nút gian lận?",
            "back": "Ít nhất 3f + 1 nút."
          },
          {
            "id": "bcd_fc01_4",
            "front": "PoW và PoS khác nhau ở điều gì?",
            "back": "PoW gắn quyền ghi sổ với máy và điện. PoS gắn với tiền bị khóa và có thể bị cắt."
          },
          {
            "id": "bcd_fc01_5",
            "front": "Tấn công Sybil là gì?",
            "back": "Một người tạo rất nhiều danh tính giả để chiếm ảnh hưởng. Đồng thuận chống lại bằng cách bắt mỗi suất phải tốn kém."
          },
          {
            "id": "bcd_fc01_6",
            "front": "Coin khác token ở đâu?",
            "back": "Coin là đồng gốc của một blockchain. Token được tạo bằng hợp đồng trên blockchain có sẵn."
          },
          {
            "id": "bcd_fc01_7",
            "front": "Stablecoin khác CBDC ở đâu?",
            "back": "Stablecoin do công ty hoặc giao thức phát hành. CBDC do ngân hàng trung ương phát hành và là nghĩa vụ của nhà nước."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i01_quiz",
      "moduleId": "bcd_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan về công nghệ blockchain (8 câu • 14 phút)",
      "summary": "Kiểm tra hàm băm, đồng thuận và các loại tài sản mã hóa.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "bcd_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong một blockchain, mỗi khối nối với khối trước nhờ:",
            "options": [
              {
                "id": "a",
                "text": "mã băm của khối trước"
              },
              {
                "id": "b",
                "text": "tên của thợ đào"
              },
              {
                "id": "c",
                "text": "số thứ tự nhà cung cấp mạng"
              },
              {
                "id": "d",
                "text": "mật khẩu chung của các nút"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mã băm của khối trước nằm trong khối sau. Khối trước bị sửa thì liên kết sai ngay.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bcd_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nói băm khác mã hóa?",
            "options": [
              {
                "id": "a",
                "text": "Băm chạy chậm hơn"
              },
              {
                "id": "b",
                "text": "Băm chỉ dùng cho số"
              },
              {
                "id": "c",
                "text": "Mã hóa giải được bằng khóa, còn kết quả băm không có khóa để giải"
              },
              {
                "id": "d",
                "text": "Băm làm dữ liệu dài thêm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mã hóa là hai chiều nếu có khóa. Băm là một chiều.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bcd_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Một liên minh ngân hàng dùng thuật toán BFT kinh điển và muốn chịu được 5 nút gian lận. Cần ít nhất:",
            "options": [
              {
                "id": "a",
                "text": "10 nút"
              },
              {
                "id": "b",
                "text": "11 nút"
              },
              {
                "id": "c",
                "text": "15 nút"
              },
              {
                "id": "d",
                "text": "16 nút"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "3 × 5 + 1 = 16 nút.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bcd_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao mạng mở không cho mỗi máy một phiếu?",
            "options": [
              {
                "id": "a",
                "text": "Vì máy không biết đếm phiếu"
              },
              {
                "id": "b",
                "text": "Vì một người có thể tạo hàng nghìn máy giả"
              },
              {
                "id": "c",
                "text": "Vì luật quốc tế cấm"
              },
              {
                "id": "d",
                "text": "Vì phiếu tốn nhiều dung lượng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đó là tấn công Sybil. PoW và PoS gắn quyền ghi sổ với một thứ tốn kém.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bcd_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi suất xác thực khóa 32 ETH, mạng có 720.000 suất, mỗi ngày 7.200 khối. Trung bình bao lâu một suất được đề xuất khối một lần?",
            "options": [
              {
                "id": "a",
                "text": "10 ngày"
              },
              {
                "id": "b",
                "text": "32 ngày"
              },
              {
                "id": "c",
                "text": "100 ngày"
              },
              {
                "id": "d",
                "text": "720 ngày"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "720.000 chia 7.200 bằng 100 ngày.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bcd_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Loại nào là nghĩa vụ của ngân hàng trung ương?",
            "options": [
              {
                "id": "a",
                "text": "Bitcoin"
              },
              {
                "id": "b",
                "text": "Stablecoin USDT"
              },
              {
                "id": "c",
                "text": "Đồng meme"
              },
              {
                "id": "d",
                "text": "CBDC"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "CBDC do ngân hàng trung ương phát hành. Ba loại còn lại thì không.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bcd_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Một token có 500 triệu đơn vị, giá cuối 200 đồng. Kho thanh khoản có 100 triệu đồng. Nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Vốn hóa là 100 tỷ đồng nhưng không thể rút ra từng ấy tiền"
              },
              {
                "id": "b",
                "text": "Vốn hóa là 100 triệu đồng"
              },
              {
                "id": "c",
                "text": "Người giữ 10% chắc chắn bán được 10 tỷ đồng"
              },
              {
                "id": "d",
                "text": "Dự án đã nhận 100 tỷ đồng tiền mặt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "500 triệu × 200 = 100 tỷ đồng. Lượng tiền rút được bị giới hạn bởi thanh khoản.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bcd_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Một người bạn nói: \"Đã ghi lên blockchain thì chắc chắn là hàng thật\". Phản hồi đúng nhất là:",
            "options": [
              {
                "id": "a",
                "text": "Đồng ý, vì blockchain không thể sai"
              },
              {
                "id": "b",
                "text": "Blockchain giữ nguyên dữ liệu đã ghi, còn dữ liệu nhập vào vẫn có thể sai"
              },
              {
                "id": "c",
                "text": "Sai, vì blockchain ai cũng sửa được"
              },
              {
                "id": "d",
                "text": "Đồng ý nếu mạng dùng PoS"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tính bất biến bảo vệ dữ liệu sau khi ghi. Nó không kiểm chứng món hàng ngoài đời.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=k9HYC0EJU6E",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i02_art",
      "moduleId": "bcd_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Vay tiền mà không gặp nhân viên ngân hàng",
      "summary": "Tìm hiểu dịch vụ tài chính, gây quỹ cộng đồng và thị trường dự đoán trên blockchain bằng ví dụ có số.",
      "contentText": "> Câu hỏi của bài: **phải thế chấp 20.000 USD để vay 12.000 USD. Ai lại đi vay kiểu đó, và khi nào họ mất tài sản?**\n\nHọc xong bài này, bạn giải thích được tài chính phi tập trung hoạt động ra sao và tính được điểm thanh lý của một khoản vay *(CLO1, CLO2)*.\n\n## 1. Từ tiền sang dịch vụ tài chính\n\nBlockchain 1.0 chuyển tiền. **Blockchain 2.0** thêm điều kiện vào việc chuyển: chuyển khi nào, cho ai, nếu điều gì xảy ra. Từ đó xuất hiện **tài chính phi tập trung (DeFi)**: các dịch vụ tài chính chạy bằng hợp đồng thông minh thay cho một tổ chức.\n\n| Dịch vụ | Cách truyền thống | Cách DeFi |\n| :--- | :--- | :--- |\n| Đổi tiền | Quầy hoặc sàn khớp lệnh | Kho thanh khoản tự tính giá |\n| Vay | Xét thu nhập, lịch sử tín dụng | Thế chấp nhiều hơn số vay |\n| Gửi tiết kiệm | Ngân hàng trả lãi, có bảo hiểm tiền gửi | Lãi thay đổi theo cung cầu, không có bảo hiểm tiền gửi |\n| Giờ làm việc | Theo giờ hành chính | Cả ngày |\n\nHợp đồng không biết bạn là ai, nên không thể đòi nợ. Nó chỉ tin vào tài sản đã khóa.\n\n> [!EXAMPLE] Ví dụ 1: Khoản vay thế chấp và điểm thanh lý\n> **Người vay khóa** 10 ETH, giả định giá 2.000 USD. Tài sản bảo đảm: 20.000 USD.\n> **Vay** 12.000 USD bằng stablecoin, tức 60% giá trị thế chấp.\n> **Luật của giao thức:** khoản vay không được vượt 80% giá trị thế chấp.\n> **Điểm thanh lý:** 10 × giá × 80% = 12.000, nên giá bằng 1.500 USD.\n> **Mức giảm chịu được:** từ 2.000 xuống 1.500 là 25%.\n> **Khi giá chạm 1.500,** hợp đồng cho người khác trả nợ thay và lấy tài sản với giá chiết khấu. Không ai gọi điện nhắc bạn.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Người vay cần tiền mặt nhưng chưa muốn bán tài sản. Cái giá là họ phải theo dõi giá suốt ngày đêm.\n\n**Rủi ro riêng của DeFi:** lỗi trong mã, dữ liệu giá bị thao túng, stablecoin mất giá, người quản trị nắm quyền ngầm, và giao diện giả mạo.\n\n## 2. Gây quỹ cộng đồng\n\nTrên nền tảng gây quỹ thông thường, một công ty giữ tiền và phán quyết. Với hợp đồng thông minh, luật được viết trước:\n\n- **Đạt mục tiêu trước hạn:** tiền chuyển cho dự án.\n- **Không đạt:** mỗi người tự rút lại phần của mình.\n- **Theo mốc:** giải ngân từng đợt khi người góp vốn bỏ phiếu đồng ý.\n\nVí dụ, mục tiêu là 500 triệu đồng và chỉ góp được 400 triệu khi hết hạn. Hợp đồng mở quyền hoàn tiền, dự án không động vào được. Nhưng hợp đồng **không** ép được dự án làm ra sản phẩm sau khi đã nhận tiền. Khâu đó vẫn cần uy tín, pháp luật và giám sát.\n\n## 3. Thị trường dự đoán\n\nTrên **thị trường dự đoán**, người ta mua bán \"cổ phiếu\" của một sự kiện. Cổ phiếu \"Có\" trả 1 USD nếu sự kiện xảy ra, và 0 USD nếu không.\n\n> [!EXAMPLE] Ví dụ 2: Giá nói lên điều gì?\n> **Giá cổ phiếu \"Có\":** 0,62 USD. Thị trường đang ước lượng khả năng khoảng 62%.\n> **Người tin rằng khả năng là 70%:** giá trị kỳ vọng là 0,70 USD, cao hơn giá mua 0,08 USD.\n> **Nếu khả năng thật chỉ là 50%:** kỳ vọng là 0,50 USD, mỗi cổ phiếu lỗ trung bình 0,12 USD.\n> **Ý nghĩa kinh tế:** giá gom thông tin rải rác của nhiều người.\n> **Hạn chế:** ít người tham gia thì giá dễ bị thao túng, và cần một nguồn đáng tin để công bố kết quả.\n\nMelanie Swan từng nhắc đến thị trường dự đoán dùng Bitcoin như một ứng dụng của Blockchain 2.0. Ngày nay phần lớn dùng stablecoin. Về pháp lý, nhiều nước coi hoạt động này là cá cược hoặc phái sinh. Ở Việt Nam, cá cược ngoài các hình thức được cấp phép là trái luật. Bạn học để hiểu cơ chế, **không** tham gia đặt tiền.",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=ZE2HxTmxfrI",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i02_art2",
      "moduleId": "bcd_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Chiếc máy bán hàng biết giữ lời hứa",
      "summary": "Hiểu hợp đồng thông minh, tài sản thông minh, máy ảo Ethereum, phí gas, ví và công cụ phát triển.",
      "contentText": "> Câu hỏi của bài: **hợp đồng tự trả bảo hiểm khi chuyến bay trễ. Nếu nguồn báo giờ bay sai thì ai chịu?**\n\nHọc xong bài này, bạn mô tả được hợp đồng thông minh chạy ra sao, tính được phí gas và chỉ ra điểm yếu của một thiết kế *(CLO1, CLO2)*.\n\n## 1. Hợp đồng thông minh\n\n**Hợp đồng thông minh** là chương trình lưu trên blockchain, tự chạy khi có người gọi và đúng điều kiện. Nick Szabo, người đặt ra khái niệm này, ví nó với máy bán hàng tự động: bỏ đủ tiền thì nước rơi ra, không cần người bán.\n\nTên gọi dễ gây hiểu lầm ở hai điểm:\n\n- **Nó không thông minh.** Nó làm đúng những gì đã viết, kể cả lỗi.\n- **Nó chưa chắc là hợp đồng.** Giá trị pháp lý còn tùy luật, ý chí các bên và năng lực ký kết.\n\n## 2. Tài sản thông minh\n\n**Tài sản thông minh (smart property)** là tài sản có quyền sở hữu hoặc quyền sử dụng được điều khiển qua blockchain. Ví dụ: khóa căn hộ cho thuê chỉ mở cho địa chỉ ví đã trả tiền tuần này.\n\nPhần khó nằm ở chỗ nối giữa hai thế giới. Token nói căn hộ là của bạn, nhưng cơ quan đăng ký đất đai có công nhận không? Nếu luật không công nhận, token chỉ là một lời hứa.\n\n## 3. Ethereum: máy ảo Turing-đầy đủ\n\n**Máy ảo Ethereum (EVM)** là môi trường chạy hợp đồng. Mọi nút chạy cùng đoạn mã và phải ra cùng kết quả. **Turing-đầy đủ** nghĩa là ngôn ngữ đủ mạnh để viết mọi thuật toán, gồm cả vòng lặp.\n\nVòng lặp vô tận có thể làm treo cả mạng. Ethereum giải quyết bằng **gas**: mỗi phép tính tốn một lượng gas, hết gas thì dừng.\n\n$$\\text{Phí} = \\text{gas đã dùng} \\times (\\text{phí cơ sở} + \\text{phí ưu tiên})$$\n\nPhí cơ sở bị đốt, phí ưu tiên trả cho người xác thực. Một **gwei** bằng một phần tỷ ETH.\n\n> [!EXAMPLE] Ví dụ 1: Phí thay đổi theo giờ cao điểm\n> **Chuyển một token** tốn khoảng 65.000 gas. Giả định 1 ETH bằng 2.000 USD.\n> **Lúc vắng:** phí cơ sở 3 gwei, ưu tiên 1 gwei. Tổng 65.000 × 4 = 260.000 gwei, bằng 0,00026 ETH, tức 0,52 USD.\n> **Lúc đông:** 50 cộng 2 gwei. Tổng 65.000 × 52 = 3.380.000 gwei, bằng 0,00338 ETH, tức 6,76 USD.\n> **Nhận xét:** phí **không** tùy số tiền chuyển. Chuyển 5 USD hay 5 triệu USD tốn gas như nhau.\n> **Hệ quả:** thanh toán nhỏ không hợp với mạng chính lúc đông. Người ta chuyển sang mạng lớp 2.\n\n## 4. Oracle: cửa sổ nhìn ra thế giới\n\nHợp đồng không tự lên mạng xem giờ bay hay giá vàng. Nó cần **oracle**, dịch vụ đưa dữ liệu bên ngoài vào blockchain.\n\n> [!EXAMPLE] Ví dụ 2: Bảo hiểm trễ chuyến có lời không?\n> **Phí bảo hiểm:** 50 nghìn đồng. **Trả khi trễ hơn 2 giờ:** 1 triệu đồng. **Khả năng trễ:** 4%.\n> **Chi trả kỳ vọng:** 4% × 1 triệu = 40 nghìn đồng.\n> **Phí oracle và gas:** 3 nghìn đồng. **Còn lại:** 50 − 40 − 3 = 7 nghìn đồng mỗi hợp đồng.\n> **Oracle báo trễ nhầm 1% số chuyến:** chi thêm 10 nghìn đồng. Lời 7 thành lỗ 3 nghìn đồng.\n> **Bài học:** chất lượng dữ liệu quyết định kết quả, dù mã hoàn hảo.\n\nVậy ai chịu khi nguồn báo sai? Mã sẽ vẫn trả tiền. Người thiết kế phải quy định trước: dùng nhiều nguồn, có thời gian khiếu nại, có bên xử lý tranh chấp.\n\n## 5. Giao thức, ví và công cụ\n\n**Các dự án giao thức Blockchain 2.0.** Thời kỳ đầu có Colored Coins, Counterparty, Mastercoin (nay là Omni) xây trên Bitcoin, Ripple cho thanh toán liên ngân hàng, NXT dùng PoS từ sớm. Ethereum thắng thế ở mảng hợp đồng nhờ môi trường lập trình tổng quát. Đọc danh sách cũ để thấy: phần lớn dự án mới sẽ biến mất.\n\n**Ví** không chứa coin. Nó giữ **khóa riêng** và ký giao dịch.\n\n- **Ví tự quản:** bạn giữ khóa và cụm từ khôi phục 12 hoặc 24 từ. Mất cụm từ là mất tài sản.\n- **Ví lưu ký:** sàn giữ hộ. Tiện, nhưng sàn sập thì bạn thành chủ nợ.\n- **Ví cứng:** khóa nằm trong thiết bị riêng, không rời ra ngoài.\n- **Ví hợp đồng:** cho phép nhiều chữ ký, hạn mức chi và khôi phục qua người thân.\n\n**Nền tảng phát triển và API:** Remix viết mã ngay trên trình duyệt, Hardhat và Foundry cho dự án lớn. Nhà cung cấp nút cho ứng dụng đọc blockchain qua API mà không phải tự chạy máy. Trang khám phá khối như Etherscan cho ai cũng tra được giao dịch.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=KHm0uUPqmVE",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i02_art3",
      "moduleId": "bcd_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Tổ chức không có giám đốc",
      "summary": "Tìm hiểu DAPP, DAO, DAC, DAS, lưu trữ phi tập trung và mối liên hệ với trí tuệ nhân tạo.",
      "contentText": "> Câu hỏi của bài: **một tổ chức cho mọi người giữ token bỏ phiếu. Vì sao năm ví có thể quyết định gần như tất cả?**\n\nHọc xong bài này, bạn đánh giá được mức phi tập trung của một tổ chức và chọn được nơi lưu dữ liệu hợp lý *(CLO1, CLO2, CLO4)*.\n\n## 1. Hệ sinh thái quanh blockchain\n\nBlockchain giỏi giữ dữ liệu **nhỏ và quan trọng**. Ứng dụng thật còn cần ba thứ:\n\n- **Lưu trữ:** IPFS tìm tệp theo mã băm của nội dung. Filecoin và Arweave trả tiền cho người giữ tệp.\n- **Giao tiếp:** các giao thức nhắn tin giữa ví với ví, không qua một công ty.\n- **Tính toán:** mạng cho thuê máy, rồi gửi kết quả kèm bằng chứng lên blockchain.\n\n> [!EXAMPLE] Ví dụ 1: Có nên lưu ảnh lên blockchain?\n> **Ghi 32 byte mới** tốn khoảng 20.000 gas. Giả định 4 gwei và 1 ETH bằng 2.000 USD.\n> **Ảnh 1 MB** có 1.048.576 byte, chia 32 bằng 32.768 ô.\n> **Tổng gas:** 32.768 × 20.000 = 655.360.000, vượt xa sức chứa của một khối.\n> **Chi phí:** 655.360.000 × 4 gwei = 2,62 ETH, khoảng 5.243 USD.\n> **Chỉ lưu mã băm 32 byte:** 20.000 gas, khoảng 0,16 USD.\n> **Cách làm đúng:** ảnh để ngoài, mã băm để trên chuỗi. Ai tải ảnh cũng kiểm tra được ảnh có bị đổi không.\n\nIPFS không tự giữ tệp mãi mãi. Khi không còn máy nào giữ, tệp biến mất, còn mã băm vẫn nằm đó.\n\n## 2. DAPP, DAO, DAC và DAS\n\nBốn khái niệm xếp theo mức tự quản tăng dần, theo cách trình bày của Melanie Swan:\n\n| Khái niệm | Nghĩa | Ví dụ dễ hình dung |\n| :--- | :--- | :--- |\n| **DAPP** | Ứng dụng phi tập trung, phần lõi là hợp đồng thông minh | Trang đổi token |\n| **DAO** | Tổ chức tự trị phi tập trung, luật và quỹ nằm trong hợp đồng | Cộng đồng bỏ phiếu chi quỹ |\n| **DAC** | Tập đoàn tự trị phi tập trung, có mục tiêu kinh doanh và chia lợi ích | Dịch vụ gọi xe do tài xế cùng sở hữu |\n| **DAS** | Xã hội tự trị phi tập trung, nhiều tổ chức như vậy phối hợp | Ý tưởng tương lai, chưa có hình mẫu hoàn chỉnh |\n\nMột DAPP có thể chỉ phi tập trung một nửa: hợp đồng nằm trên chuỗi, nhưng trang web do một công ty giữ. Hãy hỏi: ai có thể tắt nó, ai có thể nâng cấp mã, ai giữ khóa của quỹ?\n\n> [!EXAMPLE] Ví dụ 2: Năm ví thắng cả cộng đồng\n> **DAO có** 1.000.000 token. Năm ví lớn giữ 400.000, mỗi ví 80.000.\n> **Phần còn lại:** 600.000 token, nhưng chỉ 10% đi bỏ phiếu, tức 60.000.\n> **Tổng phiếu:** 460.000. Năm ví chiếm 400 chia 460, bằng 87%.\n> **Thử bỏ phiếu bậc hai:** số phiếu bằng căn bậc hai số token. Mỗi ví lớn có 283 phiếu, năm ví có 1.414.\n> **600 người nhỏ,** mỗi người 100 token, được 10 phiếu, tổng 6.000. Năm ví còn 19%.\n> **Lỗ hổng:** ví lớn có thể chia thành hàng nghìn ví nhỏ. Bỏ phiếu bậc hai cần xác minh mỗi người chỉ có một danh tính.\n\nĐó là câu trả lời cho câu hỏi đầu bài: một token một phiếu, cộng với thờ ơ, tạo ra quyền lực tập trung.\n\n**Bài học từ The DAO (2016).** Quỹ đầu tư này gom hàng triệu ETH rồi bị rút khoảng 3,6 triệu ETH qua một lỗi trong mã. Cộng đồng Ethereum chọn sửa lại lịch sử để trả tiền. Nhóm phản đối giữ chuỗi cũ, nay là Ethereum Classic. Vậy \"mã là luật\" vẫn dừng lại trước quyết định của con người.\n\n## 3. Con đường đến trí tuệ nhân tạo?\n\nSwan hình dung các hợp đồng ngày càng tự chủ sẽ thành một dạng trí tuệ nhân tạo. Đến nay, hai công nghệ gặp nhau ở những điểm thực tế hơn:\n\n- **Tác tử AI trả tiền cho nhau:** phần mềm có ví, mua dữ liệu hoặc dịch vụ theo hạn mức.\n- **Truy nguồn nội dung:** ghi mã băm và chữ ký để biết ảnh do ai tạo, lúc nào.\n- **Thị trường dữ liệu và máy tính:** trả thưởng cho người góp dữ liệu, card đồ họa.\n\nBlockchain không làm AI thông minh hơn, còn AI có thể khiến hợp đồng khó lường hơn. Giao ví cho phần mềm tự quyết thì cần hạn mức, nút dừng và người chịu trách nhiệm.\n\n> [!TIP] Góc nhìn Việt Nam\n> Ngày 05/12/2026, **NDAChain**, nền tảng chuỗi khối quốc gia của Trung tâm Dữ liệu quốc gia, được công bố vận hành cùng Sàn dữ liệu quốc gia. NDAChain hỗ trợ định danh, xác thực, truy xuất nguồn gốc và **hợp đồng thông minh**. Theo báo chí năm 2025, đây là mạng **được cấp phép**, tức các nút xác thực do những tổ chức được chọn vận hành. Nó khác mạng mở như Ethereum và phục vụ mục tiêu khác.\n> Nguồn: [Cổng thông tin Hà Tĩnh, dẫn báo Chính phủ](https://hatinh.gov.vn/vi/bai-viet/thu-tuong-du-le-cong-bo-van-hanh-san-du-lieu-quoc-gia-nen-tang-chuoi-khoi-quoc-gia), [VietnamPlus](https://www.vietnamplus.vn/nen-tang-blockchain-quoc-gia-ha-tang-moi-cua-chu-quyen-so-viet-nam-post1047045.vnp)\n\n> [!WARNING] Lỗi hay gặp khi làm bài\n> **Nói \"ví chứa coin\".** Ví chứa khóa riêng. Số dư nằm trên blockchain.\n> **Tính phí gas theo phần trăm số tiền.** Gas tùy số phép tính.\n> **Cho rằng DAO luôn dân chủ.** Hãy xem ai giữ token và bao nhiêu người bỏ phiếu.\n> **Quên oracle.** Hợp đồng không tự biết chuyện ngoài đời.\n\n## Tự luyện và kiểm tra cuối chương\n\n1. Một người khóa 5 ETH, giá 2.400 USD, vay 6.000 USD. Ngưỡng thanh lý 75%. Giá nào thì bị thanh lý?\n2. Giao dịch dùng 100.000 gas, phí cơ sở 8 gwei, ưu tiên 2 gwei. Phí là bao nhiêu ETH?\n3. Kể một dữ liệu nên để trên chuỗi và một dữ liệu nên để ngoài chuỗi của ứng dụng bán vé.\n\n*Đáp án: (1) 5 × giá × 75% = 6.000, giá bằng 1.600 USD. (2) 100.000 × 10 = 1.000.000 gwei, bằng 0,001 ETH. (3) Trên chuỗi: ai sở hữu vé. Ngoài chuỗi: ảnh sự kiện, tên và số điện thoại của khách.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [ethereum.org, Máy ảo Ethereum](https://ethereum.org/en/developers/docs/evm/) và [Gas và phí](https://ethereum.org/en/developers/docs/gas/).\n- [ethereum.org, Oracle](https://ethereum.org/en/developers/docs/oracles/) và [DAO](https://ethereum.org/en/dao/).\n- [MIT OpenCourseWare, khóa Blockchain and Money](https://ocw.mit.edu/courses/15-s12-blockchain-and-money-fall-2018/).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i02_fc",
      "moduleId": "bcd_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Blockchain 2.0 (8 thẻ)",
      "summary": "Ghi nhớ hợp đồng thông minh, gas, oracle, ví, DeFi và DAO.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bcd_fc02_1",
            "front": "Hợp đồng thông minh là gì?",
            "back": "Chương trình lưu trên blockchain, tự chạy khi được gọi và đúng điều kiện đã viết."
          },
          {
            "id": "bcd_fc02_2",
            "front": "Phí gas được tính thế nào?",
            "back": "Gas đã dùng nhân với tổng phí cơ sở và phí ưu tiên. Không tùy số tiền chuyển."
          },
          {
            "id": "bcd_fc02_3",
            "front": "Oracle làm nhiệm vụ gì?",
            "back": "Đưa dữ liệu bên ngoài như giá, thời tiết, giờ bay vào blockchain cho hợp đồng dùng."
          },
          {
            "id": "bcd_fc02_4",
            "front": "Vì sao vay DeFi thường phải thế chấp nhiều hơn số vay?",
            "back": "Hợp đồng không biết người vay là ai và không đòi nợ được. Nó chỉ dựa vào tài sản đã khóa."
          },
          {
            "id": "bcd_fc02_5",
            "front": "Ví tiền mã hóa thực ra giữ cái gì?",
            "back": "Khóa riêng dùng để ký giao dịch. Số dư nằm trên blockchain."
          },
          {
            "id": "bcd_fc02_6",
            "front": "DAO khác DAC ở đâu?",
            "back": "DAO là tổ chức tự trị nói chung. DAC có mục tiêu kinh doanh và chia lợi ích như một công ty."
          },
          {
            "id": "bcd_fc02_7",
            "front": "Tệp lớn nên lưu thế nào?",
            "back": "Lưu ngoài chuỗi, chỉ ghi mã băm lên blockchain để kiểm tra tính toàn vẹn."
          },
          {
            "id": "bcd_fc02_8",
            "front": "Turing-đầy đủ có nghĩa gì?",
            "back": "Ngôn ngữ đủ mạnh để viết mọi thuật toán. Ethereum dùng gas để chặn chương trình chạy mãi."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i02_quiz",
      "moduleId": "bcd_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Blockchain 2.0 (8 câu • 15 phút)",
      "summary": "Kiểm tra DeFi, hợp đồng thông minh, gas, ví và DAO.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "bcd_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Thành phần nào đưa dữ liệu thời tiết vào hợp đồng thông minh?",
            "options": [
              {
                "id": "a",
                "text": "Ví cứng"
              },
              {
                "id": "b",
                "text": "Thợ đào"
              },
              {
                "id": "c",
                "text": "Oracle"
              },
              {
                "id": "d",
                "text": "IPFS"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hợp đồng không tự đọc dữ liệu bên ngoài. Oracle làm việc đó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bcd_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Người vay khóa 8 ETH và vay 9.600 USD. Khoản vay không được vượt 80% giá trị thế chấp. Giá ETH nào làm khoản vay bị thanh lý?",
            "options": [
              {
                "id": "a",
                "text": "1.200 USD"
              },
              {
                "id": "b",
                "text": "1.500 USD"
              },
              {
                "id": "c",
                "text": "960 USD"
              },
              {
                "id": "d",
                "text": "1.920 USD"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "8 × giá × 80% = 9.600, nên giá bằng 1.500 USD.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bcd_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao Ethereum cần gas?",
            "options": [
              {
                "id": "a",
                "text": "Để trả lương cho lập trình viên"
              },
              {
                "id": "b",
                "text": "Để giữ giá ETH ổn định"
              },
              {
                "id": "c",
                "text": "Để mã hóa nội dung giao dịch"
              },
              {
                "id": "d",
                "text": "Để trả công tính toán và chặn chương trình chạy mãi"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Máy ảo Turing-đầy đủ cho phép vòng lặp. Hết gas thì chương trình dừng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bcd_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Giao dịch dùng 50.000 gas, phí cơ sở 18 gwei, ưu tiên 2 gwei, 1 ETH bằng 2.000 USD. Phí là:",
            "options": [
              {
                "id": "a",
                "text": "2 USD"
              },
              {
                "id": "b",
                "text": "0,2 USD"
              },
              {
                "id": "c",
                "text": "20 USD"
              },
              {
                "id": "d",
                "text": "1,8 USD"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "50.000 × 20 = 1.000.000 gwei = 0,001 ETH, bằng 2 USD.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bcd_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Trong ví tự quản, thứ bạn phải giữ bí mật tuyệt đối là:",
            "options": [
              {
                "id": "a",
                "text": "địa chỉ ví"
              },
              {
                "id": "b",
                "text": "mã giao dịch"
              },
              {
                "id": "c",
                "text": "cụm từ khôi phục"
              },
              {
                "id": "d",
                "text": "tên mạng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ai có cụm từ khôi phục sẽ kiểm soát tài sản. Địa chỉ và mã giao dịch có thể công khai.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bcd_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "DAO có 200.000 token được bỏ phiếu cho một đề xuất, trong đó 3 ví lớn bỏ 150.000. Nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Tổ chức rất phi tập trung vì dùng blockchain"
              },
              {
                "id": "b",
                "text": "Ba ví nắm 75% số phiếu nên thực chất quyết định kết quả"
              },
              {
                "id": "c",
                "text": "Ba ví nắm 15% số phiếu"
              },
              {
                "id": "d",
                "text": "Kết quả vô hiệu vì dưới 50%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "150.000 chia 200.000 bằng 75%. Hãy đo quyền lực thật chứ không nhìn tên gọi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bcd_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn làm ứng dụng trưng bày tranh số. Cách lưu trữ hợp lý là:",
            "options": [
              {
                "id": "a",
                "text": "ghi toàn bộ ảnh lên mạng chính"
              },
              {
                "id": "b",
                "text": "chỉ để ảnh trong điện thoại của trưởng nhóm"
              },
              {
                "id": "c",
                "text": "ghi mật khẩu quản trị lên blockchain"
              },
              {
                "id": "d",
                "text": "để ảnh ở kho lưu trữ ngoài chuỗi và ghi mã băm lên blockchain"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Dữ liệu lớn để ngoài chuỗi cho rẻ. Mã băm trên chuỗi giúp kiểm tra ảnh có bị đổi không.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bcd_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Sự kiện The DAO năm 2016 cho thấy điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Lỗi trong mã có thể gây mất tiền, và cộng đồng vẫn phải ra quyết định"
              },
              {
                "id": "b",
                "text": "Hợp đồng thông minh không bao giờ sai"
              },
              {
                "id": "c",
                "text": "Blockchain tự động hoàn tiền khi bị tấn công"
              },
              {
                "id": "d",
                "text": "DAO bị cấm trên toàn thế giới"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cộng đồng đã tách chuỗi để trả tiền. Mã không thay được mọi phán quyết của con người.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=f-tgeIssnOA",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i03_art",
      "moduleId": "bcd_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Tấm bằng không cần gọi điện xác minh",
      "summary": "Tìm hiểu mô hình tổ chức mới, tên miền phi tập trung, định danh số và dịch vụ chứng thực qua blockchain.",
      "contentText": "> Câu hỏi của bài: **trường cấp 5.000 tấm bằng. Làm sao để nhà tuyển dụng ở bất cứ đâu kiểm tra được trong vài giây, với chi phí chưa đến một USD?**\n\nHọc xong bài này, bạn thiết kế được một dịch vụ chứng thực đơn giản trên blockchain mà không lộ dữ liệu cá nhân *(CLO1, CLO2)*.\n\n## 1. Một cách tổ chức hoạt động khác\n\n**Blockchain 3.0** là các ứng dụng ngoài tiền tệ và tài chính: hành chính, y tế, khoa học, giáo dục, văn hóa. Swan cho rằng blockchain là một mô hình mới để phối hợp hoạt động với hiệu quả cao. Ba điểm tạo nên hiệu quả đó:\n\n- **Đối soát ít hơn:** các bên nhìn cùng một cuốn sổ thay vì gửi tệp qua lại.\n- **Phối hợp tự động:** điều kiện đúng thì bước sau tự chạy.\n- **Phạm vi rộng:** người ở nhiều nước tham gia theo cùng một luật.\n\nHiệu quả chỉ có khi **nhiều bên cùng dùng**. Một công ty tự lập blockchain cho riêng mình thường chỉ có một cơ sở dữ liệu chậm hơn.\n\n## 2. Tổ chức chống kiểm duyệt và tên miền phi tập trung\n\nHệ thống tên miền thông thường do các tổ chức quản lý. Họ có thể thu hồi một tên miền theo lệnh của tòa án hoặc cơ quan chức năng. **Tên miền phi tập trung** ghi quyền sở hữu tên lên blockchain. Namecoin là dự án đầu tiên, ENS trên Ethereum phổ biến hơn. ENS còn đổi địa chỉ ví dài 42 ký tự thành tên dễ đọc như `lophoc.eth`.\n\nKhả năng chống kiểm duyệt có **hai mặt**. Nó bảo vệ nhà báo ở nơi thông tin bị bóp nghẹt. Nó cũng gây khó khi cần gỡ trang lừa đảo hoặc nội dung xâm hại trẻ em. Người làm nghề phải cân nhắc cả hai mặt và tuân thủ luật nơi mình hoạt động.\n\nTrong thực tế vẫn còn nhiều điểm kiểm soát: trình duyệt, máy chủ, kho ứng dụng. \"Không ai gỡ được\" hiếm khi đúng hoàn toàn.\n\n## 3. Định danh số\n\nHiện nay bạn đưa ảnh chụp căn cước cho rất nhiều nơi. Mỗi nơi là một điểm có thể lộ. **Định danh phi tập trung** chia lại vai trò:\n\n1. **Bên cấp** (trường, cơ quan) ký số vào một chứng nhận.\n2. **Người giữ** (bạn) cất chứng nhận trong ví.\n3. **Bên kiểm tra** (nhà tuyển dụng) kiểm chữ ký, không cần gọi cho bên cấp.\n\n**DID** là mã định danh do bạn kiểm soát. **Chứng nhận kiểm chứng được (VC)** là giấy tờ đã ký số. **Bằng chứng không tiết lộ (ZKP)** cho phép chứng minh \"tôi trên 18 tuổi\" mà không đưa ngày sinh.\n\nQuy tắc quan trọng: **không ghi dữ liệu cá nhân lên blockchain**, kể cả đã băm. Số căn cước có số khả năng giới hạn, nên kẻ xấu có thể băm thử lần lượt để dò ra.\n\n## 4. Nghệ thuật số và dịch vụ chứng thực\n\nMuốn chứng minh một bản thiết kế đã tồn tại vào một ngày, bạn băm tệp rồi ghi mã băm lên blockchain. Đây là **bằng chứng tồn tại**. Nó dùng được cho công chứng tài liệu, bảo vệ tài sản trí tuệ, đánh dấu tác phẩm số.\n\nGiới hạn: nó chứng minh **tệp có vào lúc đó**, không chứng minh **bạn là tác giả**. Kẻ sao chép cũng có thể ghi trước. Vì vậy nó là chứng cứ hỗ trợ, không thay thế việc đăng ký quyền tác giả.\n\n> [!EXAMPLE] Ví dụ 1: Ghi 5.000 tấm bằng bằng một giao dịch\n> **Cách 1, mỗi bằng một giao dịch:** 5.000 × 50.000 gas = 250.000.000 gas. Với 4 gwei là 1 ETH. Giả định 1 ETH bằng 2.000 USD, tốn 2.000 USD.\n> **Cách 2, cây Merkle:** băm từng bằng, ghép đôi các mã rồi băm tiếp, lặp đến khi còn một mã gốc.\n> **Chỉ ghi mã gốc:** 50.000 gas, bằng 0,0002 ETH, tức 0,4 USD.\n> **Mỗi sinh viên giữ** tấm bằng và khoảng 13 mã băm trên đường đi, vì 2 mũ 13 bằng 8.192, lớn hơn 5.000.\n> **Nhà tuyển dụng** băm tấm bằng, ghép với 13 mã, so kết quả với mã gốc trên chuỗi.\n> **Phần còn thiếu:** cần danh sách bằng bị thu hồi, và cần biết chắc mã gốc do trường ghi.\n\nĐó là câu trả lời cho câu hỏi đầu bài: 0,4 USD cho 5.000 tấm bằng, và không cái tên nào bị công khai.",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i03_art2",
      "moduleId": "bcd_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Khi blockchain bước vào bệnh viện và lớp học",
      "summary": "Đánh giá ứng dụng trong chính phủ, khoa học, gen học, y tế, giáo dục và xuất bản khoa học.",
      "contentText": "> Câu hỏi của bài: **trả tiền cho người học khi họ biết chữ, thay vì trả trước cho lớp học. Cách nào giúp được nhiều người hơn?**\n\nHọc xong bài này, bạn phân tích được lợi ích và rủi ro của blockchain trong khu vực công và nghiên cứu *(CLO1, CLO2, CLO5)*.\n\n## 1. Chính phủ blockchain\n\nCác ý tưởng thường gặp: đăng ký đất đai, bầu cử, giấy phép, mua sắm công, trợ cấp có điều kiện. Điều blockchain làm tốt là **để lại dấu vết khó xóa** và cho nhiều cơ quan cùng đối chiếu.\n\nĐiều nó không làm được: phân xử hai người cùng nhận một thửa đất, hay ngăn cán bộ nhập sai. Với bầu cử, phiếu phải vừa bí mật vừa kiểm đếm được. Điện thoại nhiễm mã độc có thể đổi phiếu trước khi nó lên chuỗi. Vì vậy nhiều chuyên gia bảo mật vẫn khuyên giữ phiếu giấy.\n\n> [!TIP] Góc nhìn Việt Nam\n> Tại lễ công bố NDAChain ngày 05/12/2026, Thủ tướng nêu ba nhóm việc ưu tiên: **văn bằng, chứng chỉ**, **giấy phép điện tử** và **truy xuất nguồn gốc**. Bộ Giáo dục và Đào tạo cùng Bộ Tư pháp được giao thí điểm xác thực văn bằng trên chuỗi. Nền tảng VNUID về định danh, xác thực và truy xuất nguồn gốc sản phẩm được vận hành thử nghiệm. Đây là những việc có nhiều bên cùng kiểm tra, nên hợp với blockchain hơn các việc nội bộ của một cơ quan.\n> Nguồn: [Cổng thông tin Hà Tĩnh, dẫn báo Chính phủ](https://hatinh.gov.vn/vi/bai-viet/thu-tuong-du-le-cong-bo-van-hanh-san-du-lieu-quoc-gia-nen-tang-chuoi-khoi-quoc-gia)\n\n## 2. Khoa học cộng đồng\n\nNhiều nghiên cứu cần sức tính toán lớn: gấp nếp protein, tìm tín hiệu thiên văn, mô phỏng khí hậu. Người dân có thể góp máy lúc rảnh. Blockchain bổ sung cách **ghi nhận và trả thưởng** minh bạch cho người góp. Gridcoin là ví dụ lâu năm.\n\nMột hướng khác gọi là **khoa học phi tập trung (DeSci)**: cộng đồng góp quỹ và bỏ phiếu chọn đề tài. Rủi ro là đề tài dễ hiểu, dễ kêu gọi lấn át đề tài quan trọng nhưng khô khan.\n\n## 3. Hệ gen học và y tế\n\nDữ liệu gen có giá trị lớn cho nghiên cứu thuốc và cực kỳ nhạy cảm. Bạn đổi được mật khẩu, nhưng không đổi được gen. Gen của bạn còn tiết lộ về người thân, những người chưa hề đồng ý.\n\nMô hình hợp lý cho y tế:\n\n- **Hồ sơ bệnh án** nằm trong hệ thống bảo mật của bệnh viện.\n- **Blockchain** chỉ giữ nhật ký quyền truy cập: ai được xem, từ khi nào, đã bị thu hồi chưa.\n- **Bệnh nhân** cấp và rút quyền bằng ví của mình.\n- **Cấp cứu** có đường truy cập khẩn cấp, ghi lại để kiểm tra sau.\n\nQuyền yêu cầu xóa dữ liệu cá nhân mâu thuẫn với sổ không xóa được. Đó là lý do dữ liệu thật phải ở ngoài chuỗi.\n\n## 4. Giáo dục: Bitcoin MOOC và hợp đồng xóa mù chữ\n\nSwan đề xuất kết hợp khóa học trực tuyến mở với hợp đồng thông minh. Nhà tài trợ khóa tiền vào hợp đồng. Người học đạt mốc thì nhận tiền trực tiếp. Bà gọi đó là hợp đồng **xóa mù chữ** thông minh.\n\n> [!EXAMPLE] Ví dụ 1: Trả theo kết quả\n> **Ngân sách:** 100 người học × 1,2 triệu đồng = 120 triệu đồng.\n> **Chia mốc:** 30%, 30%, 40%, tức 360, 360 và 480 nghìn đồng.\n> **Kết quả:** 80 người qua mốc 1, 60 người qua mốc 2, 50 người qua mốc 3.\n> **Chi thực tế:** 80 × 0,36 + 60 × 0,36 + 50 × 0,48 = 28,8 + 21,6 + 24 = 74,4 triệu đồng.\n> **Chi phí mỗi người hoàn thành:** 74,4 chia 50 = 1,488 triệu đồng.\n> **Nếu trả trước toàn bộ:** 120 chia 50 = 2,4 triệu đồng.\n> **Tiền còn lại 45,6 triệu** mở thêm lớp mới.\n\nTrả theo mốc giúp được nhiều người hơn trên cùng ngân sách. Nhưng cần ba điều kiện: bài kiểm tra khó gian lận, người học có sẵn tiền đi lại lúc đầu, và giáo viên không bỏ rơi người học chậm. Cũng cần nói thẳng: ngân hàng và một quỹ uy tín làm được phần lớn việc này. Blockchain chỉ đáng dùng khi nhà tài trợ và người học ở nhiều nước, thiếu bên trung gian mà cả hai cùng tin.\n\n## 5. Xuất bản khoa học\n\nQuy trình xuất bản có vài điểm yếu: phản biện chậm và ít được ghi công, dữ liệu gốc khó kiểm tra, kết quả âm tính ít được đăng. Các đề xuất dùng blockchain gồm:\n\n- **Đóng dấu thời gian** cho đề cương và dữ liệu trước khi phân tích, để chống sửa giả thuyết sau khi biết kết quả.\n- **Ghi công phản biện** bằng chứng nhận kiểm chứng được.\n- **Theo dõi phiên bản** của bài báo và thông báo rút bài.\n\nBlockchain không đánh giá được một nghiên cứu hay hay dở. Việc đó vẫn cần chuyên gia. Trả token cho phản biện còn có thể làm người ta viết nhiều mà ẩu.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=ObGYNQLG3us",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i03_art3",
      "moduleId": "bcd_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Khi câu trả lời đúng là \"không cần blockchain\"",
      "summary": "Dùng cây quyết định và phép tính chi phí để biết khi nào nên chọn cơ sở dữ liệu thường.",
      "contentText": "> Câu hỏi của bài: **một công ty bỏ 1,8 tỷ đồng làm blockchain truy xuất nguồn gốc rồi lỗ. Cũng dự án đó, vì sao năm công ty cùng làm lại lời?**\n\nHọc xong bài này, bạn quyết định được một bài toán có cần blockchain không và bảo vệ được lựa chọn bằng số liệu *(CLO2, CLO3)*.\n\n## 1. Sáu câu hỏi trước khi chọn\n\n1. Có cần **lưu dữ liệu chung** không?\n2. Có **nhiều bên cùng ghi** không?\n3. Các bên có **thiếu tin nhau** không?\n4. Có phải **không tìm được** bên trung gian mà tất cả cùng tin không?\n5. Dữ liệu có cần **lịch sử khó sửa** không?\n6. Dữ liệu có **đưa lên chuỗi được** mà không vi phạm quyền riêng tư không?\n\nChỉ cần một câu trả lời \"không\" ở bốn câu đầu, một cơ sở dữ liệu thường là lựa chọn tốt hơn: rẻ, nhanh, sửa lỗi được, dễ tìm người vận hành.\n\n| Tình huống | Nên dùng | Vì sao |\n| :--- | :--- | :--- |\n| Quản lý kho của một cửa hàng | Cơ sở dữ liệu | Chỉ một bên ghi |\n| Điểm thi nội bộ của trường | Cơ sở dữ liệu có nhật ký | Trường là bên được tin |\n| Xác thực văn bằng giữa nhiều nước | Blockchain hoặc chữ ký số | Nhiều bên kiểm tra, không chung cơ quan |\n| Quỹ chung của nhóm ở nhiều nước | Blockchain | Không có ngân hàng chung thuận tiện |\n\nĐừng quên **chữ ký số**. Rất nhiều bài toán \"chống giả\" chỉ cần một tệp được ký số, không cần chuỗi khối.\n\n## 2. Bài học từ những dự án đã dừng\n\n**TradeLens** là nền tảng chuỗi cung ứng của Maersk và IBM, ra đời năm 2018. Ngày 29/11/2022, hai công ty thông báo đóng cửa vào đầu 2023. Công nghệ chạy được, nhưng không đạt mức khả thi thương mại, và chưa có được sự hợp tác của toàn ngành. Các hãng tàu đối thủ không dễ đưa dữ liệu vào nền tảng do Maersk đồng sở hữu.\n\n**Sở Giao dịch Chứng khoán Úc (ASX)** dừng dự án thay hệ thống bù trừ bằng sổ cái phân tán vào tháng 11/2022, dù đã công bố từ năm 2016. Báo chí thời điểm đó nêu chi phí khoảng 170 triệu USD. Hệ thống cũ vẫn chạy, còn hệ thống mới quá phức tạp.\n\nNguồn: [Blockworks](https://blockworks.com/news/ibm-maersk-snuff-blockchain-tradelens-lack-interest), [CoinDesk qua Yahoo](https://malaysia.news.yahoo.com/ibm-australian-stock-market-blockchain-202735137.html).\n\nĐiểm chung: khó nhất không phải mã, mà là **quản trị và động lực** của các bên.\n\n> [!EXAMPLE] Ví dụ 1: Một công ty hay năm công ty?\n> **Chi phí blockchain trong 5 năm:** xây dựng 800 triệu, vận hành 200 triệu mỗi năm. Tổng 1.800 triệu đồng.\n> **Lợi ích của mỗi công ty:** giảm tranh chấp 250 triệu mỗi năm. Trong 5 năm là 1.250 triệu.\n> **Làm một mình:** 1.250 − 1.800 = lỗ 550 triệu.\n> **So với cơ sở dữ liệu thường:** chi phí 800 triệu, lợi ích 750 triệu, lỗ 50 triệu. Vẫn đỡ hơn.\n> **Năm công ty chia chi phí:** mỗi bên 360 triệu, lợi ích 1.250 triệu, lời 890 triệu.\n> **Giả định quan trọng nhất:** cả năm công ty thực sự tham gia và cùng nhập dữ liệu đúng.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Giá trị nằm ở mạng lưới, không nằm ở phần mềm.\n\n## 3. Cách nói \"không\" cho thuyết phục\n\nKhi sếp muốn \"có blockchain cho hiện đại\", đừng tranh cãi về công nghệ. Hãy viết một trang gồm: vấn đề đang tốn bao nhiêu tiền, ba phương án kể cả không làm gì, chi phí năm năm, điều kiện nào thì đổi ý. Người ta dễ đồng ý với bảng so sánh hơn là lời chê.\n\n> [!WARNING] Lỗi hay gặp khi làm bài\n> **Ghi dữ liệu cá nhân đã băm lên chuỗi và cho là an toàn.** Dữ liệu ít khả năng có thể bị dò ra.\n> **Nhầm bằng chứng tồn tại với quyền tác giả.** Nó chỉ chứng minh tệp có vào lúc đó.\n> **Lấy \"minh bạch\" làm lý do duy nhất.** Trang web công khai cũng minh bạch.\n> **Quên phương án chữ ký số và cơ sở dữ liệu.** Đề bài yêu cầu so sánh thì phải có đủ.\n\n## Tự luyện và kiểm tra cuối chương\n\n1. Trường có 1.000 chứng chỉ. Trong cây Merkle, mỗi chứng chỉ cần khoảng mấy mã băm để kiểm tra?\n2. Quỹ có 60 triệu đồng cho 50 người, trả 50% ở mốc 1 và 50% ở mốc 2. Có 40 người qua mốc 1 và 30 người qua mốc 2. Chi bao nhiêu?\n3. Một quán cà phê muốn dùng blockchain để chấm công 8 nhân viên. Bạn khuyên gì?\n\n*Đáp án: (1) 2 mũ 10 bằng 1.024, nên khoảng 10 mã. (2) Mỗi mốc 0,6 triệu, chi 24 + 18 = 42 triệu đồng. (3) Không cần. Chỉ một bên ghi và chủ quán được tin, bảng tính là đủ.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [ethereum.org, Định danh phi tập trung](https://ethereum.org/en/decentralized-identity/).\n- [NIST, Blockchain Technology Overview](https://csrc.nist.gov/pubs/ir/8202/final), phần cân nhắc ứng dụng.\n- [Tài liệu ENS về tên miền trên Ethereum](https://docs.ens.domains/).",
      "config": {},
      "estimatedMinutes": 24,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i03_fc",
      "moduleId": "bcd_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Blockchain 3.0 (7 thẻ)",
      "summary": "Ghi nhớ định danh số, chứng thực, cây Merkle và khi nào không cần blockchain.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bcd_fc03_1",
            "front": "Ba vai trò trong định danh phi tập trung?",
            "back": "Bên cấp ký chứng nhận, người giữ cất trong ví, bên kiểm tra xác minh chữ ký."
          },
          {
            "id": "bcd_fc03_2",
            "front": "Bằng chứng không tiết lộ (ZKP) làm được gì?",
            "back": "Chứng minh một điều là đúng mà không đưa ra dữ liệu gốc, ví dụ trên 18 tuổi mà không nói ngày sinh."
          },
          {
            "id": "bcd_fc03_3",
            "front": "Bằng chứng tồn tại chứng minh điều gì?",
            "back": "Một tệp đã có vào một thời điểm. Nó không chứng minh ai là tác giả."
          },
          {
            "id": "bcd_fc03_4",
            "front": "Vì sao dùng cây Merkle khi cấp nhiều bằng?",
            "back": "Chỉ cần ghi một mã gốc lên chuỗi mà vẫn kiểm tra được từng tấm bằng."
          },
          {
            "id": "bcd_fc03_5",
            "front": "Vì sao hồ sơ bệnh án không nên nằm trên chuỗi?",
            "back": "Dữ liệu trên chuỗi khó xóa và nhiều người đọc được, trái với quyền riêng tư và quyền yêu cầu xóa."
          },
          {
            "id": "bcd_fc03_6",
            "front": "Khi nào nên dùng cơ sở dữ liệu thường?",
            "back": "Khi chỉ một bên ghi, hoặc đã có bên trung gian mà tất cả cùng tin."
          },
          {
            "id": "bcd_fc03_7",
            "front": "Vì sao TradeLens dừng hoạt động?",
            "back": "Không đạt khả thi thương mại và chưa có sự hợp tác của toàn ngành, dù công nghệ chạy được."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i03_quiz",
      "moduleId": "bcd_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Blockchain 3.0 (8 câu • 14 phút)",
      "summary": "Kiểm tra định danh số, chứng thực, khu vực công và lựa chọn công nghệ.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "bcd_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong định danh phi tập trung, trường đại học cấp bằng số đóng vai trò:",
            "options": [
              {
                "id": "a",
                "text": "bên kiểm tra"
              },
              {
                "id": "b",
                "text": "người giữ"
              },
              {
                "id": "c",
                "text": "bên cấp"
              },
              {
                "id": "d",
                "text": "thợ đào"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bên cấp ký số vào chứng nhận. Sinh viên giữ, nhà tuyển dụng kiểm tra.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bcd_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Một họa sĩ ghi mã băm của bức tranh lên blockchain. Việc đó chứng minh được gì?",
            "options": [
              {
                "id": "a",
                "text": "Tệp tranh đã tồn tại vào thời điểm ghi"
              },
              {
                "id": "b",
                "text": "Họa sĩ chắc chắn là tác giả"
              },
              {
                "id": "c",
                "text": "Bức tranh có giá trị cao"
              },
              {
                "id": "d",
                "text": "Không ai được sao chép tệp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bằng chứng tồn tại chỉ nói về tệp và thời điểm. Quyền tác giả cần chứng cứ khác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bcd_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Một trường cấp 2.000 bằng và chỉ ghi mã gốc của cây Merkle. Mỗi sinh viên cần giữ khoảng mấy mã băm để chứng minh bằng của mình?",
            "options": [
              {
                "id": "a",
                "text": "2"
              },
              {
                "id": "b",
                "text": "2.000"
              },
              {
                "id": "c",
                "text": "20"
              },
              {
                "id": "d",
                "text": "11"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "2 mũ 11 bằng 2.048, lớn hơn 2.000, nên khoảng 11 mã.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bcd_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao không nên ghi số căn cước đã băm lên blockchain công khai?",
            "options": [
              {
                "id": "a",
                "text": "Vì mã băm quá dài"
              },
              {
                "id": "b",
                "text": "Vì số khả năng giới hạn nên có thể băm thử để dò ra"
              },
              {
                "id": "c",
                "text": "Vì hàm băm chỉ dùng cho chữ"
              },
              {
                "id": "d",
                "text": "Vì phí gas tăng theo số căn cước"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Kẻ xấu băm lần lượt các số có thể rồi so sánh. Dữ liệu đã lên chuỗi lại không xóa được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bcd_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Quỹ học tập trả 200 nghìn ở mốc 1 và 300 nghìn ở mốc 2. Có 70 người qua mốc 1, 40 người qua mốc 2. Chi phí cho mỗi người hoàn thành là:",
            "options": [
              {
                "id": "a",
                "text": "500 nghìn đồng"
              },
              {
                "id": "b",
                "text": "350 nghìn đồng"
              },
              {
                "id": "c",
                "text": "650 nghìn đồng"
              },
              {
                "id": "d",
                "text": "26 nghìn đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tổng chi 70 × 200 + 40 × 300 = 26.000 nghìn đồng. Chia 40 người bằng 650 nghìn đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bcd_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Trường hợp nào phù hợp với blockchain nhất?",
            "options": [
              {
                "id": "a",
                "text": "Sổ chi tiêu của một gia đình"
              },
              {
                "id": "b",
                "text": "Danh bạ khách hàng của một cửa hàng"
              },
              {
                "id": "c",
                "text": "Lịch trực của một phòng ban"
              },
              {
                "id": "d",
                "text": "Các hãng vận tải, cảng và hải quan nhiều nước cùng ghi chứng từ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nhiều bên ghi, không bên nào làm chủ chung, và lịch sử cần khó sửa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bcd_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Dự án tốn 1.200 triệu đồng trong 5 năm, đem lại 200 triệu mỗi năm cho mỗi thành viên. Cần ít nhất bao nhiêu thành viên chia đều chi phí để mỗi bên có lời?",
            "options": [
              {
                "id": "a",
                "text": "2"
              },
              {
                "id": "b",
                "text": "1"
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
              "a"
            ],
            "explanation": "Lợi ích 5 năm là 1.000 triệu. Một thành viên lỗ 200 triệu. Hai thành viên mỗi bên chịu 600 triệu, lời 400 triệu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bcd_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Bệnh viện muốn đưa toàn bộ hồ sơ bệnh nhân lên blockchain công khai để \"minh bạch\". Bạn nên:",
            "options": [
              {
                "id": "a",
                "text": "ủng hộ, vì minh bạch luôn tốt"
              },
              {
                "id": "b",
                "text": "ủng hộ nếu bệnh viện được thưởng token"
              },
              {
                "id": "c",
                "text": "phản đối và đề xuất giữ hồ sơ ngoài chuỗi, chỉ ghi nhật ký quyền truy cập"
              },
              {
                "id": "d",
                "text": "im lặng vì đó là việc của kỹ thuật"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Dữ liệu sức khỏe rất nhạy cảm và không xóa được khi đã lên chuỗi. Trách nhiệm nghề nghiệp là nêu rủi ro và phương án thay thế.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=vPJ8oQ99r9c",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i04_art",
      "moduleId": "bcd_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Bảy giao dịch mỗi giây cho cả thế giới",
      "summary": "Đánh giá thách thức kỹ thuật, chính sách công, hệ thống được cấp phép và kinh tế học của sổ cái chung.",
      "contentText": "> Câu hỏi của bài: **một mạng chỉ xử lý vài giao dịch mỗi giây. Làm sao nó phục vụ được nửa triệu lượt quẹt vé trong một giờ?**\n\nHọc xong bài này, bạn chỉ ra được giới hạn kỹ thuật và chính sách của blockchain, và tính được khi nào một sổ cái chung đáng tiền *(CLO1, CLO2, CLO3)*.\n\n## 1. Thách thức kỹ thuật: tam giác khó\n\nMột blockchain muốn có đủ ba điều: **phi tập trung**, **bảo mật** và **khả năng mở rộng**. Tăng một điều thường làm yếu điều khác. Khối to hơn thì nhanh hơn, nhưng máy nhỏ không theo kịp, và số người giữ sổ giảm.\n\nCách giải phổ biến là **mạng lớp 2**: xử lý hàng loạt giao dịch bên ngoài, rồi ghi một bản tóm tắt lên mạng chính.\n\n> [!EXAMPLE] Ví dụ 1: Quẹt vé xe buýt trên blockchain\n> **Bitcoin** chứa khoảng 4.000 giao dịch mỗi khối, mỗi khối 600 giây. Tốc độ: gần 7 giao dịch mỗi giây.\n> **Giờ cao điểm của thành phố giả định:** 500.000 lượt quẹt. Chia 3.600 giây, cần 139 lượt mỗi giây.\n> **Ghi thẳng lên mạng 7 giao dịch mỗi giây:** mất gần 20 giờ để xử lý xong một giờ cao điểm.\n> **Gom 1.000 lượt thành một lô ở lớp 2:** còn 500 lô mỗi giờ, tức 0,14 giao dịch mỗi giây trên mạng chính.\n> **Cái giá:** hành khách phải tin thêm vào bên vận hành lớp 2 và cầu nối giữa hai lớp.\n\nBốn thách thức khác: nâng cấp mạng mà không chia rẽ cộng đồng, lỗi trong mã, cầu nối giữa các chuỗi bị tấn công, và trải nghiệm người dùng khó. Chỉ một ký tự sai trong địa chỉ cũng có thể làm mất tiền.\n\n## 2. Chính sách công: nhà nước quan tâm điều gì?\n\n- **Chống rửa tiền:** sàn phải biết khách hàng là ai.\n- **Bảo vệ nhà đầu tư:** công bố thông tin, chống thao túng.\n- **Ổn định tài chính:** stablecoin lớn sụp đổ có thể lan sang ngân hàng.\n- **Thuế:** xác định thời điểm và giá trị tính thuế.\n- **Chủ quyền tiền tệ:** dân dùng stablecoin ngoại tệ thì chính sách tiền tệ yếu đi.\n\nCác nước chọn những cách khác nhau. Liên minh châu Âu có luật MiCA cho nhà cung cấp dịch vụ và người phát hành. Mỹ có Đạo luật GENIUS cho stablecoin thanh toán, được ký ngày 18/07/2025. Một số nước cấm gần như toàn bộ. Quản quá chặt thì hoạt động chạy ra ngoài, quản quá lỏng thì người dân chịu thiệt.\n\nNguồn: [Neural Wired, tháng 8/2026](https://neuralwired.com/2026/08/15/genius-act-mica-stablecoin-rules-2026/).\n\n## 3. Hệ thống được cấp phép\n\n| Tiêu chí | Công khai | Liên minh được cấp phép | Riêng tư |\n| :--- | :--- | :--- | :--- |\n| Ai đọc | Mọi người | Thành viên | Một tổ chức |\n| Ai ghi | Mọi người theo luật | Thành viên được duyệt | Một tổ chức |\n| Tốc độ | Thấp đến vừa | Cao | Cao |\n| Rủi ro chính | Phí, lộ thông tin | Thành viên thông đồng, bế tắc quản trị | Gần như cơ sở dữ liệu thường |\n\nDoanh nghiệp thích hệ thống được cấp phép vì biết rõ đối tác và giữ được bí mật kinh doanh. Đổi lại, họ phải thương lượng: ai được vào, ai trả tiền, ai sửa luật, ai rời đi thì dữ liệu ra sao.\n\n## 4. Kinh tế chuỗi khối: chi phí của niềm tin\n\nHai nhà kinh tế Catalini và Gans cho rằng blockchain làm giảm hai loại chi phí: **chi phí xác minh** (kiểm tra một giao dịch có thật không) và **chi phí kết nối** (xây một thị trường mà không cần người trung gian mạnh). Hãy đánh giá một trường hợp sử dụng bằng hai loại chi phí đó.\n\n> [!EXAMPLE] Ví dụ 2: Khi nào sổ cái chung rẻ hơn đối soát từng cặp?\n> **Đối soát từng cặp:** với $n$ công ty có n × (n − 1) chia 2 cặp. Mỗi cặp tốn 120 triệu đồng mỗi năm.\n> **Sổ cái chung:** phí nền 300 triệu, cộng 100 triệu cho mỗi công ty mỗi năm.\n> **Ba công ty:** 3 cặp × 120 = 360 triệu. Sổ chung: 300 + 300 = 600 triệu. Đối soát từng cặp rẻ hơn.\n> **Năm công ty:** 10 cặp × 120 = 1.200 triệu. Sổ chung: 300 + 500 = 800 triệu. Tiết kiệm 400 triệu.\n> **Mười công ty:** 45 cặp × 120 = 5.400 triệu. Sổ chung: 1.300 triệu.\n> **Quy luật:** số cặp tăng theo bình phương, còn sổ chung tăng theo đường thẳng. Càng đông càng đáng.\n\n**Khung đánh giá một trường hợp sử dụng** gồm năm câu: ai đang mất tiền và mất bao nhiêu, blockchain giảm loại chi phí nào, ai phải thay đổi thói quen, phương án không blockchain là gì, bằng chứng nào sẽ khiến ta dừng lại.\n\nTrở lại câu hỏi đầu bài: mạng chính không cần ghi từng lượt quẹt. Nó chỉ cần chốt kết quả của cả lô.",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=lPD9fx8fK1k",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i04_art2",
      "moduleId": "bcd_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Khi mọi người đều muốn rút tiền cùng lúc",
      "summary": "Phân tích thanh toán, tiền số ngân hàng trung ương, sàn giao dịch, ICO và đầu tư mạo hiểm.",
      "contentText": "> Câu hỏi của bài: **nếu ai cũng giữ được tiền số của ngân hàng trung ương, điều gì xảy ra với ngân hàng thương mại nơi bạn đang gửi tiền?**\n\nHọc xong bài này, bạn phân tích được tác động của tiền số lên ngân hàng và so sánh được thị trường sơ cấp với thứ cấp của tài sản mã hóa *(CLO2, CLO3)*.\n\n## 1. Thanh toán\n\nChuyển tiền ra nước ngoài thường đi qua nhiều ngân hàng đại lý. Mỗi chặng thu phí và mất thời gian. Stablecoin rút ngắn đoạn giữa, nhưng hai đầu vẫn phải đổi ra tiền thường.\n\n> [!EXAMPLE] Ví dụ 1: Chuyển 200 USD về cho gia đình\n> **Kênh truyền thống giả định phí 6%:** mất 12 USD, người nhận có 188 USD.\n> **Kênh stablecoin:** phí mua 1% là 2 USD, phí mạng 0,5 USD, phí bán ở nước nhận 1% của 197,5 là 1,98 USD.\n> **Người nhận có** khoảng 195,5 USD. Tiết kiệm 7,5 USD.\n> **Phần chưa tính:** thời gian học cách dùng, rủi ro chuyển nhầm, sàn bị khóa, và quy định của từng nước.\n> **Kết luận:** lợi thế nằm ở đoạn giữa. Hai đầu quy đổi quyết định trải nghiệm thật.\n\nỞ Việt Nam, stablecoin và tài sản mã hóa **không phải phương tiện thanh toán hợp pháp**. Ví dụ trên giúp hiểu cơ chế, không phải hướng dẫn chuyển tiền.\n\n## 2. Ngân hàng trung ương và ngân hàng thương mại\n\nCBDC có hai loại. **CBDC bán buôn** dùng giữa các ngân hàng để thanh toán với nhau. **CBDC bán lẻ** cho người dân giữ trực tiếp. Loại thứ hai chạm đến vai trò của ngân hàng thương mại.\n\n> [!EXAMPLE] Ví dụ 2: Tiền gửi chảy sang CBDC\n> **Ngân hàng giả định:** tiền gửi 100 nghìn tỷ đồng, cho vay 85, tài sản dễ bán 15.\n> **Kịch bản 1:** khách chuyển 20 nghìn tỷ sang CBDC trong một tuần tin đồn. Ngân hàng chỉ có 15, thiếu 5 nghìn tỷ.\n> **Ngân hàng phải** vay gấp hoặc bán khoản vay với giá thấp.\n> **Kịch bản 2:** nhà nước giới hạn mỗi người giữ tối đa 10 triệu đồng CBDC. Ngân hàng có 1 triệu khách.\n> **Dòng tiền ra tối đa:** 10 triệu × 1 triệu người = 10 nghìn tỷ, thấp hơn 15. Ngân hàng chịu được.\n> **Bài học:** một dòng quy định về hạn mức quan trọng hơn việc chọn công nghệ nào.\n\nĐó là câu trả lời cho câu hỏi đầu bài, và là lý do nhiều nước đi chậm. Các ngân hàng thương mại cũng thử hướng riêng: **tiền gửi được token hóa**. Đó vẫn là tiền gửi ngân hàng, chỉ khác cách ghi sổ và khả năng lập trình.\n\n## 3. Thị trường thứ cấp và sàn giao dịch\n\nThị trường thứ cấp là nơi người mua đi bán lại với nhau.\n\n| Tiêu chí | Sàn tập trung (CEX) | Sàn phi tập trung (DEX) |\n| :--- | :--- | :--- |\n| Ai giữ tài sản | Sàn | Người dùng |\n| Khớp giá | Sổ lệnh | Kho thanh khoản |\n| Xác minh khách | Có | Thường không |\n| Rủi ro lớn nhất | Sàn phá sản, dùng tiền khách | Lỗi hợp đồng, token giả |\n\nSàn FTX sụp đổ tháng 11/2022 vì dùng tiền của khách sai mục đích. Từ đó nhiều sàn công bố **bằng chứng dự trữ**. Hãy đọc cả hai vế: sàn khoe có 900 triệu USD tài sản, nhưng nợ khách 1.000 triệu USD, thì tỷ lệ bảo đảm chỉ là 90%. Chỉ công bố tài sản mà không công bố nợ thì chưa chứng minh được gì.\n\n## 4. Thị trường sơ cấp: ICO và đầu tư mạo hiểm\n\n**ICO** là việc dự án bán token mới trực tiếp cho công chúng. Giai đoạn 2017 đến 2018 có hàng nghìn đợt ICO, nhiều dự án chỉ có một tài liệu giới thiệu rồi biến mất.\n\n| Tiêu chí | ICO | Đầu tư mạo hiểm (VC) |\n| :--- | :--- | :--- |\n| Ai góp vốn | Công chúng, số tiền nhỏ | Quỹ chuyên nghiệp |\n| Nhận lại | Token, thường không có quyền sở hữu công ty | Cổ phần, quyền biểu quyết |\n| Thẩm định | Người mua tự làm | Quỹ làm kỹ, có hợp đồng |\n| Thanh khoản | Bán được sớm, giá dao động | Chờ nhiều năm |\n\nTính định giá ngầm: dự án bán 20% số token để lấy 2 triệu USD, tức toàn bộ token được định giá 2 chia 20%, bằng **10 triệu USD**. Hãy hỏi: một dự án chưa có người dùng có đáng 10 triệu USD không?\n\nCác hình thức sau này thêm lớp kiểm soát: bán qua sàn (IEO), hoặc chào bán token đại diện chứng khoán theo luật chứng khoán (STO).\n\n> [!TIP] Góc nhìn Việt Nam\n> Nghị quyết 05/2025/NQ-CP thí điểm thị trường tài sản mã hóa trong 5 năm kể từ ngày 09/09/2025. Tổ chức vận hành thị trường cần vốn điều lệ góp tối thiểu **10.000 tỷ đồng**. Giao dịch và thanh toán bằng đồng Việt Nam. Đến ngày 19/12/2026, báo chí nêu năm đơn vị đang được xem xét và chưa sàn nào được cấp phép. Sáu tháng sau khi tổ chức đầu tiên được cấp phép, nhà đầu tư trong nước giao dịch ngoài các tổ chức này có thể bị xử phạt.\n> Nguồn: [LuatVietnam](https://luatvietnam.vn/linh-vuc-khac/nghi-quyet-05-ve-tai-san-so-tong-hop-6-noi-dung-dang-chu-y-883-104054-article.html), [Báo Tin tức, tháng 12/2026](https://baotintuc.vn/thi-diem-san-tai-san-ma-hoa-dua-giao-dich-vao-khuon-kho-minh-bach-post1412352.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=DsSzQfejwMk",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i04_art3",
      "moduleId": "bcd_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Container đến nơi rồi mà giấy tờ còn trên đường",
      "summary": "Áp dụng blockchain vào bù trừ thanh toán, tài trợ thương mại, chuỗi cung ứng, ID số và DAO.",
      "contentText": "> Câu hỏi của bài: **thanh toán chứng khoán ngay lập tức nghe rất hay. Vì sao nhiều công ty chứng khoán lại không muốn?**\n\nHọc xong bài này, bạn lượng hóa được lợi ích của blockchain trong khâu sau giao dịch và chuỗi cung ứng, rồi nêu được điều kiện để thành công *(CLO1, CLO3, CLO4)*.\n\n## 1. Bù trừ, thanh toán và xử lý sau giao dịch\n\nMua cổ phiếu có ba bước. **Giao dịch:** hai bên đồng ý giá. **Bù trừ:** tính xem mỗi bên phải trả, phải nhận bao nhiêu. **Thanh toán:** tiền và cổ phiếu đổi chủ.\n\nKhoảng cách giữa giao dịch và thanh toán tạo rủi ro: một bên có thể vỡ nợ. Sổ cái chung cho phép **thanh toán nguyên tử**: tiền và tài sản đổi chủ cùng lúc, hoặc không gì xảy ra cả.\n\n> [!EXAMPLE] Ví dụ 1: Nhanh hơn chưa chắc rẻ hơn\n> **Công ty chứng khoán** mỗi ngày mua 100 tỷ và bán 95 tỷ đồng.\n> **Thanh toán sau 2 ngày, có bù trừ:** chỉ cần chuẩn bị phần chênh 100 − 95 = 5 tỷ mỗi ngày.\n> **Thanh toán ngay từng giao dịch, không bù trừ:** có lúc phải có sẵn tới 100 tỷ đồng.\n> **Chi phí vốn 8% mỗi năm:** 5 tỷ tốn 0,4 tỷ, còn 100 tỷ tốn 8 tỷ.\n> **Lợi ích ngược lại:** rủi ro đối tác gần bằng 0, bớt tiền ký quỹ.\n> **Giải pháp giữa:** bù trừ vài lần trong ngày rồi thanh toán nguyên tử phần chênh.\n\nĐó là câu trả lời cho câu hỏi đầu bài: thanh toán ngay làm mất lợi ích của bù trừ.\n\n## 2. Tài chính thương mại và chuỗi cung ứng\n\nMột lô hàng xuất khẩu cần nhiều chứng từ: hóa đơn, vận đơn, chứng nhận xuất xứ, kiểm dịch, thư tín dụng. Giấy đi chậm hơn hàng, và một lỗi chính tả có thể làm ngân hàng từ chối thanh toán.\n\n> [!EXAMPLE] Ví dụ 2: Lô cà phê 2 tỷ đồng\n> **Hiện nay:** nhà xuất khẩu nhận tiền sau 60 ngày, vay vốn lưu động lãi 10% mỗi năm.\n> **Chi phí vốn:** 2.000 triệu × 10% × 60 chia 365 = 32,9 triệu đồng.\n> **Chứng từ số trên sổ chung giúp nhận tiền sau 20 ngày:** 2.000 × 10% × 20 chia 365 = 11 triệu đồng.\n> **Tiết kiệm mỗi lô:** 21,9 triệu đồng.\n> **Phí nền tảng 5 triệu mỗi lô:** còn lời 16,9 triệu.\n> **Điều kiện:** hãng tàu, hải quan và ngân hàng hai nước đều chấp nhận chứng từ số.\n\nNhớ lại TradeLens ở Bài 3.3. Phần tính toán thường đẹp, còn dòng \"điều kiện\" quyết định thành bại.\n\n**Truy xuất nguồn gốc** có cùng thách thức. Blockchain giữ được lịch sử của **mã QR**, không giữ được lịch sử của **quả xoài**. Cần thêm tem chống bóc, cảm biến, kiểm tra ngẫu nhiên và chế tài với người nhập sai.\n\n## 3. ID số trong kinh tế\n\nMỗi lần mở tài khoản ở một nơi mới, bạn lại làm xác minh từ đầu. Nếu ngân hàng A ký một chứng nhận \"đã xác minh\", ngân hàng B có thể dùng lại khi bạn đồng ý. Ví dụ mỗi lần xác minh tốn 60 nghìn đồng, một khách mở 4 tài khoản. Dùng lại chứng nhận với phí 10 nghìn mỗi lần, tổng chi phí giảm từ 240 xuống 90 nghìn đồng.\n\nCâu hỏi khó là trách nhiệm: nếu ngân hàng A xác minh sai và ngân hàng B bị lừa thì ai đền? Công nghệ không trả lời thay hợp đồng và luật.\n\n## 4. DAO dưới góc nhìn kinh tế\n\nDAO tìm cách giảm **chi phí đại diện**, tức thiệt hại khi người quản lý làm lợi cho mình thay vì cho chủ. Quỹ công khai, chi tiền phải qua phiếu. Nhưng DAO tạo chi phí mới:\n\n- **Chi phí ra quyết định:** mọi việc nhỏ đều bỏ phiếu thì ai cũng mệt.\n- **Bỏ phiếu theo tiền:** người giàu token quyết định thay người dùng.\n- **Mua quyền biểu quyết:** vay token một ngày để thông qua đề xuất rút quỹ.\n- **Tư cách pháp lý:** nếu không đăng ký, thành viên có thể phải chịu trách nhiệm cá nhân.\n\nCách làm thực tế: ủy quyền phiếu cho người am hiểu, lập nhóm nhỏ có ngân sách riêng, đặt thời gian chờ trước khi thực thi, và lập một pháp nhân để ký hợp đồng ngoài đời.\n\n> [!WARNING] Lỗi hay gặp khi làm bài\n> **Khen blockchain nhanh.** Mạng công khai thường chậm hơn. Lợi ích nằm ở việc bớt đối soát.\n> **Nhầm CBDC bán buôn với bán lẻ.** Chỉ loại bán lẻ đến tay người dân.\n> **Tính lợi ích mà quên điều kiện tham gia.** Hãy ghi rõ ai phải đồng ý.\n> **Tin bằng chứng dự trữ chỉ có tài sản.** Phải so với nợ khách hàng.\n\n## Tự luyện và kiểm tra cuối chương\n\n1. Sáu công ty, mỗi cặp đối soát tốn 80 triệu đồng mỗi năm. Sổ chung tốn 200 triệu phí nền cộng 90 triệu mỗi công ty. Nên chọn cách nào?\n2. Lô hàng 3 tỷ đồng, lãi vay 9%, rút ngắn thời gian nhận tiền từ 50 xuống 15 ngày. Tiết kiệm bao nhiêu?\n3. Dự án bán 15% token lấy 3 triệu USD. Định giá ngầm là bao nhiêu?\n\n*Đáp án: (1) 15 cặp × 80 = 1.200 triệu, sổ chung 200 + 540 = 740 triệu, chọn sổ chung. (2) 3.000 × 9% × 35 chia 365 = 25,9 triệu đồng. (3) 3 chia 15% bằng 20 triệu USD.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [MIT OpenCourseWare, Blockchain and Money](https://ocw.mit.edu/courses/15-s12-blockchain-and-money-fall-2018/), các bài về thanh toán, ngân hàng trung ương và thị trường.\n- [Atlantic Council, CBDC Tracker](https://www.atlanticcouncil.org/cbdctracker/).\n- [NIST, Blockchain Technology Overview](https://csrc.nist.gov/pubs/ir/8202/final), phần mạng được cấp phép.",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i04_fc",
      "moduleId": "bcd_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Blockchain trong kinh tế (7 thẻ)",
      "summary": "Ghi nhớ khả năng mở rộng, CBDC, sàn giao dịch, bù trừ và tài trợ thương mại.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bcd_fc04_1",
            "front": "Tam giác khó của blockchain gồm gì?",
            "back": "Phi tập trung, bảo mật và khả năng mở rộng. Tăng một thứ thường làm yếu thứ khác."
          },
          {
            "id": "bcd_fc04_2",
            "front": "Mạng lớp 2 làm gì?",
            "back": "Xử lý hàng loạt giao dịch bên ngoài rồi ghi bản tóm tắt lên mạng chính."
          },
          {
            "id": "bcd_fc04_3",
            "front": "Hai chi phí mà blockchain có thể giảm theo Catalini và Gans?",
            "back": "Chi phí xác minh giao dịch và chi phí kết nối để xây một thị trường."
          },
          {
            "id": "bcd_fc04_4",
            "front": "CBDC bán buôn khác bán lẻ ở đâu?",
            "back": "Bán buôn dùng giữa các ngân hàng. Bán lẻ cho người dân giữ trực tiếp."
          },
          {
            "id": "bcd_fc04_5",
            "front": "Bù trừ khác thanh toán ở đâu?",
            "back": "Bù trừ tính phần chênh mỗi bên phải trả. Thanh toán là lúc tiền và tài sản đổi chủ."
          },
          {
            "id": "bcd_fc04_6",
            "front": "Thanh toán nguyên tử là gì?",
            "back": "Tiền và tài sản đổi chủ cùng lúc, hoặc không có gì xảy ra."
          },
          {
            "id": "bcd_fc04_7",
            "front": "Đọc bằng chứng dự trữ của sàn thế nào?",
            "back": "So tài sản sàn nắm giữ với số nợ khách hàng, không chỉ nhìn tài sản."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i04_quiz",
      "moduleId": "bcd_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Blockchain trong kinh tế (8 câu • 15 phút)",
      "summary": "Kiểm tra khả năng mở rộng, ngân hàng, sàn giao dịch, bù trừ và chuỗi cung ứng.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "bcd_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Mạng chỉ cho các thành viên được duyệt đọc và ghi gọi là:",
            "options": [
              {
                "id": "a",
                "text": "mạng công khai"
              },
              {
                "id": "b",
                "text": "mạng được cấp phép"
              },
              {
                "id": "c",
                "text": "mạng thử nghiệm"
              },
              {
                "id": "d",
                "text": "mạng không dây"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mạng được cấp phép giới hạn người tham gia, hợp với liên minh doanh nghiệp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bcd_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Bốn công ty, mỗi cặp đối soát tốn 100 triệu đồng mỗi năm. Sổ cái chung tốn 200 triệu phí nền cộng 80 triệu mỗi công ty. Kết luận đúng là:",
            "options": [
              {
                "id": "a",
                "text": "Đối soát từng cặp rẻ hơn 120 triệu"
              },
              {
                "id": "b",
                "text": "Hai cách bằng nhau"
              },
              {
                "id": "c",
                "text": "Sổ chung rẻ hơn 80 triệu"
              },
              {
                "id": "d",
                "text": "Sổ chung rẻ hơn 200 triệu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "4 × 3 chia 2 = 6 cặp, tốn 600 triệu. Sổ chung 200 + 320 = 520 triệu, rẻ hơn 80 triệu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bcd_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nhiều nước giới hạn số CBDC bán lẻ mỗi người được giữ?",
            "options": [
              {
                "id": "a",
                "text": "Để tiền gửi không chảy khỏi ngân hàng thương mại quá nhanh"
              },
              {
                "id": "b",
                "text": "Để tiết kiệm dung lượng blockchain"
              },
              {
                "id": "c",
                "text": "Để người dân dùng tiền mặt nhiều hơn"
              },
              {
                "id": "d",
                "text": "Để tăng giá CBDC"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nếu tiền gửi rút ồ ạt, ngân hàng thiếu thanh khoản và phải giảm cho vay.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bcd_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Trên sàn tập trung, ai thường giữ khóa riêng của tài sản?",
            "options": [
              {
                "id": "a",
                "text": "Người dùng"
              },
              {
                "id": "b",
                "text": "Thợ đào"
              },
              {
                "id": "c",
                "text": "Ngân hàng trung ương"
              },
              {
                "id": "d",
                "text": "Sàn giao dịch"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sàn giữ hộ tài sản. Nếu sàn phá sản, người dùng trở thành chủ nợ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bcd_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Một sàn công bố giữ 720 triệu USD tài sản, trong khi nợ khách hàng 800 triệu USD. Tỷ lệ bảo đảm là:",
            "options": [
              {
                "id": "a",
                "text": "111%"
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
                "text": "72%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "720 chia 800 bằng 90%. Sàn đang thiếu 80 triệu USD.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bcd_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Lô hàng 1.460 triệu đồng, lãi vay 10% mỗi năm. Rút ngắn thời gian nhận tiền 30 ngày thì tiết kiệm khoảng:",
            "options": [
              {
                "id": "a",
                "text": "146 triệu đồng"
              },
              {
                "id": "b",
                "text": "1,2 triệu đồng"
              },
              {
                "id": "c",
                "text": "30 triệu đồng"
              },
              {
                "id": "d",
                "text": "12 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "1.460 × 10% × 30 chia 365 = 12 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bcd_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Thanh toán ngay từng giao dịch có nhược điểm gì với công ty chứng khoán?",
            "options": [
              {
                "id": "a",
                "text": "Tăng rủi ro đối tác"
              },
              {
                "id": "b",
                "text": "Không thể dùng máy tính"
              },
              {
                "id": "c",
                "text": "Mất lợi ích bù trừ nên phải chuẩn bị nhiều vốn hơn"
              },
              {
                "id": "d",
                "text": "Cổ phiếu mất giá trị"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bù trừ cho phép chỉ trả phần chênh. Bỏ bù trừ thì phải có đủ tiền cho từng lệnh mua.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bcd_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "DAO muốn chống việc vay token một ngày để rút quỹ. Biện pháp hợp lý nhất là:",
            "options": [
              {
                "id": "a",
                "text": "chụp số dư trước ngày đề xuất và đặt thời gian chờ trước khi thực thi"
              },
              {
                "id": "b",
                "text": "giấu địa chỉ quỹ"
              },
              {
                "id": "c",
                "text": "cho một người giữ toàn bộ khóa"
              },
              {
                "id": "d",
                "text": "bỏ phiếu nhanh trong một phút"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Số dư được chốt trước nên token vay muộn không có phiếu. Thời gian chờ giúp cộng đồng kịp phản ứng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i04_assign",
      "moduleId": "bcd_m04",
      "itemType": "ASSIGNMENT",
      "title": "Bài Thuyết trình giữa kỳ (20%): Có nên dùng blockchain không?",
      "summary": "Đánh giá một trường hợp sử dụng có thật bằng số liệu và ba phương án, chấm theo rubric thuyết trình của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nNhóm 3 đến 5 người chọn **một vấn đề có thật** trong thanh toán, chuỗi cung ứng, giáo dục, y tế hoặc quản trị công. Trả lời câu hỏi: **có nên dùng blockchain không?** *(CLO1, CLO2, CLO3, CLO5)*.\n\n**Bài trình bày dài 10 đến 12 phút, gồm năm phần:**\n\n1. **Vấn đề:** ai đang mất tiền hoặc thời gian, mất bao nhiêu, dựa trên nguồn nào.\n2. **Sáu câu hỏi** ở Bài 3.3, trả lời từng câu kèm lý do.\n3. **Ba phương án:** không làm gì, cơ sở dữ liệu thường, blockchain. So sánh chi phí và lợi ích trong 5 năm, ghi rõ giả định.\n4. **Rủi ro và chính sách:** dữ liệu cá nhân, pháp lý, ai phải đồng ý tham gia.\n5. **Kết luận:** chọn một phương án và nêu bằng chứng nào sẽ khiến nhóm đổi ý.\n\nKết luận \"không nên dùng blockchain\" vẫn được điểm tối đa nếu lập luận chắc.\n\n**Trước khi nộp, hãy tự kiểm tra:** mọi con số có nguồn hoặc cách tính chưa, slide có dữ liệu cá nhân không, có câu nào khuyên mua bán tài sản không.\n\n**Cách nộp:** dán đường dẫn slide và video trình bày (cho phép xem), kèm tóm tắt 200 chữ.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trình bày",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Slide rõ, ít chữ, hình minh họa dễ đọc, trích nguồn đầy đủ."
          },
          {
            "criterion": "Nội dung trình bày",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Vấn đề có số liệu, trả lời đủ sáu câu hỏi, so sánh ba phương án với giả định rõ ràng."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Dùng công cụ trình chiếu và hình ảnh phù hợp, không để lộ dữ liệu cá nhân."
          },
          {
            "criterion": "Kỹ năng thuyết trình",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Nói rõ ràng, phối hợp nhịp nhàng, trả lời được câu hỏi phản biện."
          },
          {
            "criterion": "Thời gian",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trình bày đúng thời lượng quy định."
          }
        ]
      },
      "estimatedMinutes": 60,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=to99fhYF9MU",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i05_art",
      "moduleId": "bcd_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Giữ một đồng coin thì ghi vào sổ thế nào?",
      "summary": "Học kế toán tài sản mã hóa, phân biệt token với cổ phần và đọc tokenomics của một dự án.",
      "contentText": "> Câu hỏi của bài: **hai dự án cùng giá token 0,10 USD. Vì sao một dự án có thể rớt giá nặng vào đúng tháng thứ 13?**\n\nHọc xong bài này, bạn ghi nhận được tài sản mã hóa theo chuẩn mực quốc tế và đọc được lịch mở khóa token *(CLO1, CLO2, CLO3)*.\n\n## 1. Kế toán tiền mã hóa\n\nDoanh nghiệp giữ tài sản mã hóa thì ghi nó là gì? Năm 2019, Ủy ban Diễn giải IFRS kết luận: tài sản mã hóa **không phải tiền**, cũng **không phải tài sản tài chính**.\n\n- **Giữ để bán trong hoạt động kinh doanh thông thường:** hàng tồn kho theo **IAS 2**.\n- **Các trường hợp khác:** tài sản vô hình theo **IAS 38**.\n\nKết luận này nói về tài sản mã hóa không do ai phát hành và không kèm quyền đòi ai, như Bitcoin. Stablecoin có quyền đổi lấy tiền thì phải phân tích riêng.\n\n> [!EXAMPLE] Ví dụ 1: Ba năm giữ tài sản mã hóa theo mô hình giá gốc\n> **Đầu năm 1:** công ty mua 500 triệu đồng, giữ lâu dài, ghi là tài sản vô hình.\n> **Cuối năm 1:** giá trị có thể thu hồi còn 350 triệu. Ghi lỗ suy giảm 150 triệu vào báo cáo lãi lỗ.\n> **Cuối năm 2:** giá trị lên 600 triệu. Chỉ hoàn nhập tối đa về giá gốc, tức lãi 150 triệu. Sổ ghi 500 triệu.\n> **Phần 100 triệu vượt giá gốc:** chưa ghi, chỉ thuyết minh.\n> **Năm 3 bán được 600 triệu:** lãi 100 triệu được ghi nhận lúc bán.\n> **Nhận xét:** sổ sách ghi lỗ nhanh và ghi lãi chậm.\n\nChuẩn mực Mỹ từ năm tài chính 2025 cho nhiều loại tài sản mã hóa theo **giá trị hợp lý**: tăng hay giảm đều vào lãi lỗ. Cùng một tài sản, hai bộ chuẩn mực cho hai kết quả. Khi đọc báo cáo, hãy xem công ty dùng chuẩn nào. Ở Việt Nam, hãy hỏi kiểm toán viên trước khi hạch toán.\n\nNguồn: [Ủy ban Diễn giải IFRS, tháng 6/2019](https://www.ifrs.org/content/dam/ifrs/supporting-implementation/agenda-decisions/2019/holdings-of-cryptocurrencies-june-2019.pdf).\n\n## 2. Token khác cổ phần\n\n| Tiêu chí | Cổ phần | Token tiện ích | Token quản trị |\n| :--- | :--- | :--- | :--- |\n| Bạn có gì | Một phần công ty | Quyền dùng dịch vụ | Quyền bỏ phiếu trong giao thức |\n| Lợi nhuận | Có thể nhận cổ tức | Không | Thường không |\n| Khi giải thể | Được chia phần còn lại | Thường không có gì | Thường không có gì |\n| Bảo vệ bởi | Luật doanh nghiệp, chứng khoán | Điều khoản dịch vụ | Mã và cộng đồng |\n\nMột công ty có thể vừa có cổ đông vừa có người giữ token. Khi lợi ích hai nhóm khác nhau, ban điều hành thường có nghĩa vụ pháp lý với cổ đông. Người mua token nên biết điều đó trước.\n\nTên gọi không quyết định bản chất. Nếu người mua góp tiền và chờ lời từ công sức của người khác, nhiều nước coi đó là **chứng khoán**, dù dự án gọi là \"token tiện ích\".\n\n## 3. Tokenomics\n\n**Tokenomics** là thiết kế kinh tế của token: tạo bao nhiêu, chia cho ai, khi nào mở khóa, dùng để làm gì. Bốn câu phải hỏi:\n\n1. **Tổng cung** có trần không? Ai có quyền phát hành thêm?\n2. **Phân bổ** cho đội ngũ, nhà đầu tư, cộng đồng bao nhiêu phần trăm?\n3. **Lịch mở khóa** ra sao? **Cliff** là thời gian khóa hoàn toàn, **vesting** là mở dần.\n4. **Lý do giữ** token là gì, ngoài hy vọng giá tăng?\n\n> [!EXAMPLE] Ví dụ 2: Tháng thứ 13 của dự án X\n> **Tổng cung:** 100 triệu token. **Lúc ra mắt lưu hành:** 15 triệu. **Giá:** 0,10 USD.\n> **Vốn hóa lưu hành:** 15 triệu × 0,10 = 1,5 triệu USD.\n> **Định giá pha loãng hoàn toàn (FDV):** 100 triệu × 0,10 = 10 triệu USD, gấp 6,7 lần.\n> **Đội ngũ giữ 24 triệu token:** khóa 12 tháng, sau đó mở đều trong 24 tháng, tức 1 triệu mỗi tháng.\n> **Từ tháng 13:** giả sử nguồn khác không đổi, mỗi tháng cung tăng 1 trên 15, khoảng 6,7%.\n> **Nếu cầu không tăng,** giá chịu sức ép giảm. Vốn hóa giữ nguyên 1,5 triệu thì giá sau một tháng còn 1,5 chia 16, khoảng 0,094 USD.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Lịch mở khóa được công bố trước, nên giá có thể giảm từ sớm khi người mua đọc kỹ.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=9UR4vAiTsaA",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i05_art2",
      "moduleId": "bcd_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Token này đáng giá bao nhiêu?",
      "summary": "Định giá token bằng phương trình trao đổi, dòng phí và kiểm chứng dòng tiền của dự án gọi vốn cộng đồng.",
      "contentText": "> Câu hỏi của bài: **ai cũng dùng một token rồi bán ngay trong ngày. Token đó có cần giá cao không?**\n\nHọc xong bài này, bạn định giá được một token bằng giả định rõ ràng và kiểm tra được kế hoạch dòng tiền của dự án *(CLO1, CLO2, CLO3)*.\n\n## 1. Vì sao khó định giá?\n\nCổ phiếu có lợi nhuận, trái phiếu có lãi. Nhiều token không tạo ra dòng tiền nào. Vì vậy phải hỏi: giá trị đến từ **đâu**? Có ba nguồn thường gặp: nhu cầu dùng để trả phí, phần phí được chia, hoặc chỉ là kỳ vọng bán lại cho người sau.\n\n## 2. Phương trình trao đổi\n\nVới token dùng để thanh toán trong một hệ sinh thái:\n\n$$M \\times V = P \\times Q$$\n\nTrong đó $M$ là tổng giá trị token cần lưu hành, $V$ là số lần mỗi token đổi chủ trong năm, còn $P \\times Q$ là tổng giá trị giao dịch trong năm.\n\n> [!EXAMPLE] Ví dụ 1: Dùng nhiều chưa chắc giá cao\n> **Giao dịch mỗi năm trong ứng dụng:** 12 triệu USD. **Token lưu hành:** 20 triệu.\n> **Mỗi token đổi chủ 6 lần mỗi năm:** M = 12 chia 6 = 2 triệu USD. Mỗi token đáng 0,10 USD.\n> **Người dùng mua xong xài ngay, 24 lần mỗi năm:** M = 0,5 triệu USD. Mỗi token đáng 0,025 USD.\n> **Kết luận:** cùng lượng giao dịch, vòng quay gấp 4 thì giá trị còn một phần tư.\n> **Dự án thường** thêm lý do để giữ: khóa token nhận quyền lợi, bỏ phiếu, giảm phí.\n\nĐó là câu trả lời cho câu hỏi đầu bài: token quay càng nhanh thì càng ít cần giá cao.\n\nNếu mức 0,10 USD chỉ đạt được sau 3 năm, hãy **chiết khấu** về hiện tại. Với mức sinh lời đòi hỏi 40% mỗi năm do rủi ro cao: 0,10 chia 1,4 mũ 3, bằng 0,10 chia 2,744, khoảng **0,036 USD**.\n\n## 3. Các cách khác và cái bẫy\n\n- **Dòng phí:** nếu token được chia phí, hãy tính như cổ phiếu: phí được chia mỗi năm, tốc độ tăng, tỷ lệ chiết khấu.\n- **So sánh:** lấy vốn hóa chia doanh thu phí của dự án tương tự. Nhớ dùng cả FDV.\n- **Hiệu ứng mạng:** giá trị tăng theo số người dùng thật. Hãy cẩn thận với tài khoản giả.\n\n**Bẫy lớn nhất** là chọn giả định để ra con số mong muốn. Hãy luôn làm ba kịch bản và ghi rõ giả định nào ảnh hưởng nhiều nhất. Định giá là cách để **suy nghĩ có kỷ luật**, không phải lời khuyên mua bán.\n\n## 4. Chứng minh dòng tiền khi gọi vốn cộng đồng\n\nNgười góp vốn cần biết tiền đi đâu và đủ sống bao lâu. Số tháng dự án còn sống được gọi là **runway**.\n\n> [!EXAMPLE] Ví dụ 2: Quỹ dự án sống được bao lâu?\n> **Gọi được** 3.000 triệu đồng. **Chi mỗi tháng** 180 triệu. **Runway:** 16,7 tháng.\n> **Dự án giữ một nửa quỹ bằng token của chính mình.** Giá token giảm 80%.\n> **Quỹ còn:** 1.500 tiền ổn định + 300 token = 1.800 triệu. Runway còn 10 tháng.\n> **Có doanh thu 60 triệu mỗi tháng:** chi ròng còn 120 triệu, runway là 15 tháng.\n> **Bài học:** token tự phát hành không phải tiền mặt. Giá giảm đúng lúc cần tiền nhất.\n\n**Bộ bằng chứng dòng tiền** của một dự án tử tế gồm:\n\n1. Bảng dự toán theo mốc: mỗi khoản gắn với một kết quả kiểm tra được.\n2. Địa chỉ quỹ công khai, cần nhiều chữ ký mới chi được.\n3. Báo cáo hằng quý: kế hoạch, thực tế, lý do lệch, mã giao dịch để đối chiếu.\n4. Điều kiện hoàn tiền nếu không đạt mốc.\n5. Khoản phải trả ngoài đời: lương, thuế, hợp đồng, những thứ blockchain không cho thấy.\n\nĐiểm 5 hay bị bỏ quên. Sổ trên chuỗi minh bạch phần **thu chi**, nhưng không hiện khoản nợ chưa ghi.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=pWGLtjG-F5c",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i05_art3",
      "moduleId": "bcd_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Trước khi mở bán, hãy gặp luật sư",
      "summary": "Nắm khung pháp lý, vấn đề công ty, sở hữu trí tuệ, bảo mật, thẩm định pháp lý và hành trang khởi nghiệp.",
      "contentText": "> Câu hỏi của bài: **một dự án hứa lãi 2% mỗi ngày và khoe có hợp đồng thông minh. Bạn mất bao lâu để biết đó là lừa đảo?**\n\nHọc xong bài này, bạn lập được danh sách thẩm định pháp lý cho một dự án blockchain và biết mình phải chuẩn bị gì khi khởi nghiệp *(CLO1, CLO2, CLO5)*.\n\n## 1. Khung pháp lý\n\nMột dự án phải trả lời ít nhất năm câu: tài sản này thuộc loại nào theo luật, ai được phép mua, ai được phép cung cấp dịch vụ, nộp thuế ra sao, và luật nước nào áp dụng khi người mua ở nhiều nơi.\n\n> [!TIP] Góc nhìn Việt Nam\n> Luật Công nghiệp công nghệ số chia **tài sản số** thành tài sản ảo, tài sản mã hóa và loại khác. Trong thời gian thí điểm theo Nghị quyết 05/2025/NQ-CP, bên phát hành tài sản mã hóa phải là **doanh nghiệp Việt Nam**, dựa trên **tài sản thực**, công bố bản cáo bạch ít nhất **15 ngày** trước khi chào bán, và chỉ chào bán cho **nhà đầu tư nước ngoài**. Vì vậy một nhóm sinh viên **không** được tự bán token cho công chúng. Theo Thông tư 32/2026/TT-BTC, cá nhân chuyển nhượng qua tổ chức được cấp phép nộp thuế **0,1%** trên giá chuyển nhượng từng lần.\n> Nguồn: [LuatVietnam, Nghị quyết 05](https://luatvietnam.vn/linh-vuc-khac/nghi-quyet-05-ve-tai-san-so-tong-hop-6-noi-dung-dang-chu-y-883-104054-article.html), [LuatVietnam, Thông tư 32](https://luatvietnam.vn/thue/thong-tu-32-2026-tt-btc-huong-dan-thue-gtgt-thue-tndn-thue-tncn-cho-tai-san-ma-hoa-430176-d1.html)\n\n> [!EXAMPLE] Ví dụ 1: Thuế khi lãi và khi lỗ\n> **Cá nhân** chuyển nhượng 200 triệu đồng qua tổ chức được cấp phép: thuế 200 triệu × 0,1% = 200 nghìn đồng.\n> **Dù người đó lỗ,** thuế vẫn là 200 nghìn, vì tính trên giá chuyển nhượng.\n> **Doanh nghiệp trong nước** mua 700 triệu, bán 900 triệu, chi phí liên quan 20 triệu.\n> **Thu nhập tính thuế:** 900 − 700 − 20 = 180 triệu. Thuế 20% là 36 triệu đồng.\n> **Doanh nghiệp bị lỗ** ở giao dịch này thì không có thu nhập để tính thuế.\n\n## 2. Vấn đề công ty\n\n- **Pháp nhân:** ai ký hợp đồng thuê, trả lương, chịu kiện? Không có pháp nhân thì sáng lập viên chịu trách nhiệm.\n- **Thỏa thuận sáng lập:** chia cổ phần và token, lịch mở khóa, chuyện gì xảy ra khi một người rời đi.\n- **Quyền kiểm soát:** ai giữ khóa quản trị? Dùng ví nhiều chữ ký, ví dụ 3 trên 5 người.\n- **Tách bạch:** tiền công ty, tiền cộng đồng và tiền cá nhân phải ở ba nơi.\n\n## 3. Sở hữu trí tuệ và hợp đồng thông minh\n\nMã công khai không có nghĩa ai cũng dùng tự do. Hãy đọc **giấy phép**: MIT cho dùng rộng rãi, một số giấy phép buộc bạn mở mã của mình. Tên và logo cần tra cứu, đăng ký **nhãn hiệu**. Với NFT, cần ghi rõ người mua được dùng tác phẩm vào việc gì.\n\nHợp đồng thông minh chỉ thực thi phần **viết được thành mã**. Các điều khoản như \"chất lượng hợp lý\" hay \"thiện chí\" cần văn bản pháp lý đi kèm. Hãy ghi rõ: khi mã và văn bản mâu thuẫn thì theo cái nào, và ai giải quyết tranh chấp.\n\n## 4. Quyền riêng tư, bảo mật và an ninh mạng\n\nTừ ngày 01/01/2026, Luật Bảo vệ dữ liệu cá nhân cho người dân quyền đồng ý, chỉnh sửa và yêu cầu xóa dữ liệu. Do đó không ghi dữ liệu cá nhân lên chuỗi.\n\nVề an ninh: thuê kiểm toán mã độc lập, treo thưởng tìm lỗi, đặt nút tạm dừng, thử trên mạng thử nghiệm trước. Kiểm toán làm giảm rủi ro chứ không xóa hết. Phần lớn người dùng mất tiền vì **lừa đảo ký giao dịch** và **lộ cụm từ khôi phục**, không phải vì thuật toán bị phá.\n\n## 5. Thẩm định pháp lý và nhận diện lừa đảo\n\n> [!EXAMPLE] Ví dụ 2: Lãi 2% mỗi ngày\n> **Phép tính:** 1,02 mũ 365 bằng khoảng 1.377. Một triệu đồng sẽ thành 1,38 tỷ sau một năm.\n> **So sánh:** không hoạt động kinh doanh hợp pháp nào giữ được mức đó.\n> **Nguồn tiền khả dĩ:** tiền của người vào sau. Đó là mô hình Ponzi.\n> **Thời gian để kết luận:** khoảng một phút với máy tính bỏ túi.\n\n**Danh sách thẩm định** trước khi hợp tác với một dự án:\n\n1. Pháp nhân, người đại diện, giấy phép có tra cứu được không?\n2. Đội ngũ có tên thật và lịch sử công việc kiểm chứng được không?\n3. Mã đã công khai và được kiểm toán chưa? Lỗi đã sửa chưa?\n4. Ai có quyền phát hành thêm, tạm dừng, rút quỹ?\n5. Phân bổ và lịch mở khóa có khớp dữ liệu trên chuỗi không?\n6. Có hứa lãi, thưởng giới thiệu nhiều tầng hoặc thúc ép thời gian không?\n\n## 6. Hành trang của người khởi nghiệp\n\nBắt đầu từ **vấn đề của khách**, không bắt đầu từ token. Thử giải pháp không có token trước. Nếu người ta vẫn dùng, lúc đó mới hỏi token có làm sản phẩm tốt hơn không.\n\nHành trang tối thiểu gồm: một người hiểu khách, một người hiểu mã, một luật sư để hỏi, dòng tiền cho 12 tháng, và thói quen học lại. Kiến thức công nghệ trong khóa này sẽ cũ đi sau vài năm. Cách đặt câu hỏi thì không.\n\n> [!WARNING] Lỗi hay gặp khi làm bài\n> **Ghi tài sản mã hóa là tiền hoặc tương đương tiền.** Theo IFRS thì không phải.\n> **Chỉ nhìn vốn hóa lưu hành.** Hãy tính cả FDV và lịch mở khóa.\n> **Định giá không ghi giả định.** Người chấm không kiểm tra được thì mất điểm.\n> **Tin nhãn \"đã kiểm toán\".** Hãy đọc báo cáo: phạm vi nào, phiên bản nào, còn lỗi gì.\n\n## Tự luyện và kiểm tra cuối chương\n\n1. Tổng cung 200 triệu token, lưu hành 40 triệu, giá 0,05 USD. Tính vốn hóa và FDV.\n2. Giao dịch năm 30 triệu USD, vòng quay 10, lưu hành 50 triệu token. Mỗi token đáng bao nhiêu?\n3. Quỹ 2.400 triệu đồng, chi 250 triệu, thu 50 triệu mỗi tháng. Runway bao lâu?\n\n*Đáp án: (1) Vốn hóa 2 triệu USD, FDV 10 triệu USD. (2) M = 3 triệu USD, mỗi token 0,06 USD. (3) 2.400 chia 200 bằng 12 tháng.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Ủy ban Diễn giải IFRS, Holdings of Cryptocurrencies](https://www.ifrs.org/content/dam/ifrs/supporting-implementation/agenda-decisions/2019/holdings-of-cryptocurrencies-june-2019.pdf).\n- [Luật Công nghiệp công nghệ số 71/2025/QH15](https://thuvienphapluat.vn/van-ban/Cong-nghe-thong-tin/Luat-Cong-nghiep-cong-nghe-so-2025-so-71-2025-QH15-621341.aspx).\n- [MIT OpenCourseWare, Blockchain and Money](https://ocw.mit.edu/courses/15-s12-blockchain-and-money-fall-2018/).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i05_fc",
      "moduleId": "bcd_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Blockchain trong kinh doanh (7 thẻ)",
      "summary": "Ghi nhớ kế toán, tokenomics, định giá, dòng tiền và thẩm định pháp lý.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bcd_fc05_1",
            "front": "Theo IFRS, tài sản mã hóa giữ lâu dài được ghi là gì?",
            "back": "Tài sản vô hình theo IAS 38. Nếu giữ để bán trong kinh doanh thông thường thì là hàng tồn kho theo IAS 2."
          },
          {
            "id": "bcd_fc05_2",
            "front": "FDV là gì?",
            "back": "Định giá pha loãng hoàn toàn, bằng giá nhân với tổng cung, gồm cả token chưa mở khóa."
          },
          {
            "id": "bcd_fc05_3",
            "front": "Cliff và vesting khác nhau thế nào?",
            "back": "Cliff là thời gian khóa hoàn toàn. Vesting là giai đoạn mở khóa dần sau đó."
          },
          {
            "id": "bcd_fc05_4",
            "front": "Vòng quay token tăng thì giá trị cần thiết thay đổi ra sao?",
            "back": "Giảm. Cùng lượng giao dịch, vòng quay gấp đôi thì tổng giá trị token cần lưu hành còn một nửa."
          },
          {
            "id": "bcd_fc05_5",
            "front": "Runway là gì?",
            "back": "Số tháng dự án còn hoạt động được, bằng quỹ hiện có chia cho chi ròng mỗi tháng."
          },
          {
            "id": "bcd_fc05_6",
            "front": "Người giữ token có phải cổ đông không?",
            "back": "Thường là không. Token hiếm khi kèm quyền sở hữu công ty hay chia tài sản khi giải thể."
          },
          {
            "id": "bcd_fc05_7",
            "front": "Ví nhiều chữ ký để làm gì?",
            "back": "Buộc nhiều người cùng ký mới chi được quỹ, tránh một người lấy hết."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i05_quiz",
      "moduleId": "bcd_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Blockchain trong kinh doanh (8 câu • 15 phút)",
      "summary": "Kiểm tra kế toán, tokenomics, định giá, dòng tiền và pháp lý.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "bcd_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Theo kết luận năm 2019 của Ủy ban Diễn giải IFRS, Bitcoin giữ lâu dài được ghi là:",
            "options": [
              {
                "id": "a",
                "text": "tiền mặt"
              },
              {
                "id": "b",
                "text": "tài sản tài chính"
              },
              {
                "id": "c",
                "text": "tài sản vô hình"
              },
              {
                "id": "d",
                "text": "doanh thu chưa thực hiện"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "IAS 38 áp dụng khi không giữ để bán trong hoạt động kinh doanh thông thường.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bcd_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Công ty mua tài sản mã hóa 800 triệu, theo mô hình giá gốc. Cuối năm 1 còn 500 triệu, cuối năm 2 lên 950 triệu. Sổ cuối năm 2 ghi:",
            "options": [
              {
                "id": "a",
                "text": "800 triệu đồng"
              },
              {
                "id": "b",
                "text": "950 triệu đồng"
              },
              {
                "id": "c",
                "text": "500 triệu đồng"
              },
              {
                "id": "d",
                "text": "650 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hoàn nhập suy giảm tối đa về giá gốc 800 triệu. Phần vượt chỉ ghi nhận khi bán.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bcd_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Thời gian token bị khóa hoàn toàn trước khi mở dần gọi là:",
            "options": [
              {
                "id": "a",
                "text": "vòng quay"
              },
              {
                "id": "b",
                "text": "gas"
              },
              {
                "id": "c",
                "text": "FDV"
              },
              {
                "id": "d",
                "text": "cliff"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sau cliff mới đến giai đoạn vesting, tức mở khóa dần.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bcd_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Tổng cung 500 triệu token, lưu hành 50 triệu, giá 0,02 USD. FDV gấp mấy lần vốn hóa lưu hành?",
            "options": [
              {
                "id": "a",
                "text": "2 lần"
              },
              {
                "id": "b",
                "text": "10 lần"
              },
              {
                "id": "c",
                "text": "20 lần"
              },
              {
                "id": "d",
                "text": "50 lần"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Vốn hóa 1 triệu USD, FDV 10 triệu USD. Tỷ lệ bằng 500 chia 50.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bcd_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Giao dịch trong ứng dụng đạt 40 triệu USD mỗi năm, mỗi token đổi chủ 8 lần, lưu hành 25 triệu token. Giá trị ước tính mỗi token là:",
            "options": [
              {
                "id": "a",
                "text": "1,60 USD"
              },
              {
                "id": "b",
                "text": "0,05 USD"
              },
              {
                "id": "c",
                "text": "0,20 USD"
              },
              {
                "id": "d",
                "text": "5 USD"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "M = 40 chia 8 = 5 triệu USD. Chia 25 triệu token bằng 0,20 USD.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bcd_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao người giữ token thường không được bảo vệ như cổ đông?",
            "options": [
              {
                "id": "a",
                "text": "Vì token không có giá"
              },
              {
                "id": "b",
                "text": "Vì cổ đông không được bỏ phiếu"
              },
              {
                "id": "c",
                "text": "Vì token luôn bất hợp pháp"
              },
              {
                "id": "d",
                "text": "Vì token thường không kèm quyền sở hữu công ty"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Quyền của người giữ token tùy điều khoản và mã. Khi công ty giải thể, họ thường không được chia tài sản.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bcd_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn có một ứng dụng hay và định bán token cho bạn bè để lấy vốn. Việc nên làm trước là:",
            "options": [
              {
                "id": "a",
                "text": "bán nhanh trước khi luật thay đổi"
              },
              {
                "id": "b",
                "text": "dừng việc bán, hỏi luật sư và thử sản phẩm không có token"
              },
              {
                "id": "c",
                "text": "đổi tên token thành điểm thưởng rồi bán"
              },
              {
                "id": "d",
                "text": "nhờ người nổi tiếng quảng bá"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ở Việt Nam việc chào bán tài sản mã hóa có điều kiện chặt. Đổi tên không đổi bản chất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bcd_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Dấu hiệu nào cho thấy rõ nhất một dự án có thể là lừa đảo?",
            "options": [
              {
                "id": "a",
                "text": "Cam kết lãi cố định mỗi ngày và thưởng khi giới thiệu người mới"
              },
              {
                "id": "b",
                "text": "Mã nguồn công khai"
              },
              {
                "id": "c",
                "text": "Có thời gian khóa token của đội ngũ"
              },
              {
                "id": "d",
                "text": "Công bố rủi ro trong tài liệu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lãi cố định rất cao và thưởng giới thiệu nhiều tầng là dấu hiệu điển hình của mô hình Ponzi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=WFRNjBUYGTI",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i06_art",
      "moduleId": "bcd_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Token đầu tiên của bạn dài chưa đến 20 dòng",
      "summary": "Hiểu chuẩn ERC-20, viết và triển khai một token thử nghiệm trên Remix mà không tốn tiền thật.",
      "contentText": "> Câu hỏi của bài: **vì sao ví và sàn nào cũng hiểu được token bạn vừa viết, dù họ chưa từng gặp bạn?**\n\nHọc xong bài này, bạn tạo được một token ERC-20 trong máy ảo Remix và giải thích được từng dòng mã *(CLO1, CLO3, CLO4)*.\n\n## 1. Quy tắc an toàn của chương này\n\n1. Chỉ dùng **Remix VM** (máy ảo trong trình duyệt) hoặc **mạng thử nghiệm Sepolia**. Tiền trên đó không có giá trị.\n2. Nếu dùng ví, hãy tạo **ví mới dành riêng cho học tập**. Không dùng ví đang chứa tài sản.\n3. Không bao giờ đưa cụm từ khôi phục hay khóa riêng cho ai, kể cả giảng viên.\n4. Không bán, không tặng token kèm lời hứa giá trị. Mọi nội dung phải ghi \"token thử nghiệm, không có giá trị\".\n\n## 2. Chuẩn token là gì?\n\n**ERC-20** là bản quy ước chung cho token có thể thay thế trên Ethereum. Hợp đồng nào có đủ các hàm này thì mọi ví đều dùng được:\n\n| Hàm | Làm gì |\n| :--- | :--- |\n| `totalSupply()` | Cho biết tổng cung |\n| `balanceOf(address)` | Cho biết số dư của một địa chỉ |\n| `transfer(to, amount)` | Chuyển token của mình |\n| `approve(spender, amount)` | Cho phép địa chỉ khác tiêu hộ một hạn mức |\n| `allowance(owner, spender)` | Xem hạn mức còn lại |\n| `transferFrom(from, to, amount)` | Chuyển hộ trong hạn mức |\n\nĐó là câu trả lời cho câu hỏi đầu bài: họ hiểu **chuẩn**, không cần hiểu bạn. **ERC-721** là chuẩn cho NFT, nơi mỗi token có một mã riêng.\n\nBlockchain không có số lẻ. ERC-20 thường dùng **18 chữ số thập phân**: 1 token được lưu là 1 kèm 18 số 0. Quên điều này là lỗi phổ biến nhất của người mới.\n\n## 3. Viết token\n\nTa dùng thư viện **OpenZeppelin**, bộ mã được kiểm tra kỹ và dùng rộng rãi. Tự viết lại từ đầu chỉ tăng nguy cơ lỗi.\n\n```solidity\n// SPDX-License-Identifier: MIT\npragma solidity ^0.8.20;\n\nimport {ERC20} from \"@openzeppelin/contracts/token/ERC20/ERC20.sol\";\nimport {Ownable} from \"@openzeppelin/contracts/access/Ownable.sol\";\n\ncontract LopHocToken is ERC20, Ownable {\n    uint256 public constant TRAN = 1_000_000 * 10 ** 18;\n\n    constructor() ERC20(\"Lop Hoc Token\", \"LHT\") Ownable(msg.sender) {\n        _mint(msg.sender, 100_000 * 10 ** 18);\n    }\n\n    function phatHanh(address den, uint256 soLuong) external onlyOwner {\n        require(totalSupply() + soLuong <= TRAN, \"Vuot tran\");\n        _mint(den, soLuong);\n    }\n}\n```\n\n**Đọc từng phần:**\n\n- `is ERC20, Ownable`: thừa hưởng các hàm chuẩn và khái niệm chủ sở hữu.\n- `TRAN`: trần tổng cung 1 triệu token, không ai đổi được.\n- `constructor`: chạy một lần khi triển khai, đặt tên, ký hiệu và tạo 100.000 token cho người triển khai.\n- `phatHanh`: tạo thêm token. `onlyOwner` chặn người lạ, `require` chặn vượt trần.\n\n## 4. Triển khai trên Remix, từng bước\n\n1. Mở `remix.ethereum.org`, tạo tệp `LopHocToken.sol`, dán mã vào.\n2. Vào thẻ **Solidity Compiler**, chọn phiên bản **0.8.30**, bấm Compile.\n3. Vào thẻ **Deploy & Run**, chọn môi trường **Remix VM**. Bạn có sẵn các tài khoản thử, mỗi tài khoản 100 ETH giả.\n4. Chọn hợp đồng `LopHocToken`, bấm Deploy.\n5. Gọi `totalSupply` và so với kết quả ở Ví dụ 1.\n\n**Chú ý phiên bản:** Solidity 0.9.0 ra tháng 12/2026. Dòng `pragma ^0.8.20` chỉ nhận các bản 0.8, nên nếu Remix tự chọn 0.9 thì mã sẽ báo lỗi. Hãy chọn lại 0.8.30.\n\n> [!EXAMPLE] Ví dụ 1: Đọc con số mà hợp đồng trả về\n> **`totalSupply` trả về:** 100000000000000000000000, tức số 1 kèm 23 số 0.\n> **Chia cho 1 kèm 18 số 0:** còn 1 kèm 5 số 0, tức 100.000 token.\n> **Muốn chuyển 25 token,** bạn phải nhập 25 kèm 18 số 0.\n> **Nếu chỉ nhập 25:** bạn chuyển 0,000000000000000025 token. Giao dịch vẫn thành công, nên rất khó nhận ra.\n\n> [!EXAMPLE] Ví dụ 2: Thử phá trần tổng cung\n> **Đang có** 100.000 token. **Trần** 1.000.000.\n> **Người lạ gọi `phatHanh`:** bị từ chối, vì không phải chủ sở hữu.\n> **Chủ phát hành 900.000:** thành công. Tổng cung vừa bằng 1.000.000.\n> **Chủ phát hành thêm 1 đơn vị nhỏ nhất:** bị từ chối, thông báo `Vuot tran`.\n> **Vì sao cần thử:** hãy kiểm tra cả trường hợp **phải thất bại**, không chỉ trường hợp thành công.\n\nHãy tự hỏi: ai giữ quyền `onlyOwner`? Khóa của người đó bị lộ thì kẻ gian phát hành được đến trần. Dự án thật chuyển quyền này cho ví nhiều chữ ký.",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=JPkgJwJHYSc",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i06_art2",
      "moduleId": "bcd_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Hợp đồng điểm danh và người có mười ví",
      "summary": "Xây hợp đồng thông minh thưởng token, kiểm thử từng trường hợp và tìm lỗ hổng trong thiết kế.",
      "contentText": "> Câu hỏi của bài: **hợp đồng chỉ cho mỗi ví nhận thưởng một lần. Vì sao một sinh viên vẫn nhận được mười lần?**\n\nHọc xong bài này, bạn viết được một hợp đồng dùng token của mình, lập được bảng kiểm thử và chỉ ra được lỗ hổng *(CLO1, CLO3, CLO4)*.\n\n## 1. Bài toán\n\nLớp học muốn tặng 10 LHT cho mỗi người điểm danh. Yêu cầu: mỗi ví nhận một lần, hợp đồng tự trả, ai cũng kiểm tra được.\n\n```solidity\n// SPDX-License-Identifier: MIT\npragma solidity ^0.8.20;\n\nimport {IERC20} from \"@openzeppelin/contracts/token/ERC20/IERC20.sol\";\n\ncontract DiemDanh {\n    IERC20 public immutable token;\n    uint256 public constant THUONG = 10 * 10 ** 18;\n    mapping(address => bool) public daNhan;\n\n    constructor(address diaChiToken) {\n        token = IERC20(diaChiToken);\n    }\n\n    function nhanThuong() external {\n        require(!daNhan[msg.sender], \"Da nhan\");\n        daNhan[msg.sender] = true;\n        require(token.transfer(msg.sender, THUONG), \"Chuyen loi\");\n    }\n}\n```\n\n- `IERC20`: **giao diện** cho phép hợp đồng này nói chuyện với hợp đồng token.\n- `mapping`: cuốn sổ ghi địa chỉ nào đã nhận.\n- `msg.sender`: địa chỉ đang gọi hàm.\n\n## 2. Triển khai và nạp thưởng\n\n1. Triển khai `LopHocToken` trước, sao chép địa chỉ hợp đồng.\n2. Triển khai `DiemDanh`, dán địa chỉ đó vào ô `diaChiToken`.\n3. Từ `LopHocToken`, gọi `transfer` để chuyển 1.000 LHT đến địa chỉ của `DiemDanh`. Nhớ thêm 18 số 0.\n4. Đổi sang tài khoản khác trong danh sách và gọi `nhanThuong`.\n\n> [!EXAMPLE] Ví dụ 1: Bảng kiểm thử đã chạy\n> **Gọi `nhanThuong` khi chưa nạp quỹ:** thất bại, vì hợp đồng không có token.\n> **Nạp 1.000 LHT rồi gọi lần 1:** thành công, ví nhận 10 LHT.\n> **Cùng ví gọi lần 2:** thất bại, thông báo `Da nhan`.\n> **Quỹ đủ cho:** 1.000 chia 10 = 100 ví.\n> **Lớp có 120 người:** người thứ 101 bị từ chối. Cần nạp thêm 200 LHT.\n> **Bài học:** viết bảng kiểm thử trước khi viết mã. Mỗi dòng gồm tình huống, kết quả mong đợi, kết quả thật.\n\n## 3. Thứ tự dòng mã có quan trọng không?\n\nRất quan trọng. Hãy để ý: hợp đồng ghi `daNhan = true` **trước** khi chuyển token. Quy tắc này gọi là **kiểm tra, ghi nhận, rồi mới gọi ra ngoài**.\n\n> [!EXAMPLE] Ví dụ 2: Tấn công gọi lại\n> **Giả sử** hợp đồng quỹ có 100 ETH, trả tiền trước rồi mới ghi sổ.\n> **Kẻ gian** gửi 1 ETH, sau đó rút bằng một hợp đồng của mình.\n> **Khi nhận 1 ETH,** hợp đồng của kẻ gian lập tức gọi rút lần nữa. Sổ chưa kịp ghi nên vẫn cho rút.\n> **Lặp lại** cho đến khi quỹ cạn hoặc hết gas.\n> **Nếu ghi sổ trước:** lần gọi thứ hai thấy số dư bằng 0 và bị từ chối.\n> **Đây là** kiểu lỗi đã làm The DAO mất khoảng 3,6 triệu ETH năm 2016.\n\nToken ERC-20 thông thường không gọi lại người nhận, nhưng một số token mở rộng thì có. Viết đúng thứ tự ngay từ đầu là thói quen rẻ nhất.\n\n## 4. Lỗ hổng nằm ở thiết kế\n\nMã trên chạy đúng, nhưng vẫn sai mục đích. Hợp đồng nhận biết **ví**, không nhận biết **người**. Một sinh viên tạo mười ví sẽ nhận 100 LHT. Đó là câu trả lời cho câu hỏi đầu bài, và là tấn công Sybil bạn đã gặp ở Chương 1.\n\n| Cách sửa | Ưu điểm | Nhược điểm |\n| :--- | :--- | :--- |\n| Giảng viên nạp danh sách ví được phép | Đơn giản | Tốn công, tập trung |\n| Mỗi người nhận một chữ ký riêng từ giảng viên | Không cần ghi danh sách lên chuỗi | Phải bảo vệ khóa ký |\n| Dùng chứng nhận định danh kiểm chứng được | Dùng lại được, bớt lộ thông tin | Cần hạ tầng định danh |\n\nHãy chú ý thêm hai điểm. Hợp đồng không có hàm rút lại quỹ thừa, nên token còn dư sẽ kẹt vĩnh viễn. Địa chỉ ví và việc điểm danh là công khai, nên **không** ghép danh sách tên sinh viên với ví rồi đăng lên mạng.\n\n## 5. Danh sách kiểm tra trước khi coi là xong\n\n1. Mỗi hàm: ai được gọi? Có ai không nên gọi mà gọi được không?\n2. Mỗi con số: đã nhân 18 chữ số thập phân chưa? Có trần chưa?\n3. Mỗi lần gọi ra ngoài: đã ghi nhận trước chưa?\n4. Quỹ thừa, quỹ thiếu, hết hạn thì sao?\n5. Người khác đọc mã có hiểu không? Nhờ một bạn ngoài nhóm đọc thử.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=_160oMzblY8",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i06_art3",
      "moduleId": "bcd_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Giới thiệu một token mà không bán giấc mơ",
      "summary": "Đưa hợp đồng lên Sepolia, sáng tạo nội dung số trung thực và lập kế hoạch học tiếp.",
      "contentText": "> Câu hỏi của bài: **làm sao để video giới thiệu token của nhóm vừa hấp dẫn, vừa không khiến ai mất tiền?**\n\nHọc xong bài này, bạn công bố được sản phẩm trên mạng thử nghiệm và tạo được bộ nội dung số trung thực trên nền tảng web3 *(CLO3, CLO4, CLO5)*.\n\n## 1. Từ máy ảo lên mạng thử nghiệm\n\nRemix VM mất dữ liệu khi tải lại trang. **Sepolia** là mạng thử nghiệm được khuyên dùng cho ứng dụng Ethereum. Ở đó người khác xem được hợp đồng của bạn.\n\n1. Tạo ví mới dành riêng cho học tập, chuyển sang mạng Sepolia. Mã chuỗi là **11155111**.\n2. Xin ETH thử nghiệm từ một **faucet**, trang phát miễn phí. Không trả tiền thật để mua ETH thử nghiệm.\n3. Trong Remix, chọn môi trường **Injected Provider** để kết nối ví.\n4. Kiểm tra lại mã chuỗi trước khi ký. Đây là bước quan trọng nhất.\n5. Triển khai, lưu địa chỉ hợp đồng, mở trang khám phá khối của Sepolia và **xác minh mã nguồn**.\n\nBước này là **tùy chọn**. Nhóm chỉ dùng Remix VM vẫn được chấm đủ điểm, miễn là có ảnh chụp và bảng kiểm thử.\n\n> [!EXAMPLE] Ví dụ 1: Đọc một giao dịch trên trang khám phá khối\n> **Status:** Success nghĩa là thành công. Fail thì vẫn mất phí gas.\n> **From và To:** ví của bạn và địa chỉ hợp đồng được gọi.\n> **Gas used** 52.000, **giá** 2 gwei. Phí: 52.000 × 2 = 104.000 gwei = 0,000104 ETH thử nghiệm.\n> **Tokens transferred:** 10 LHT từ hợp đồng `DiemDanh` đến ví của bạn.\n> **Ai cũng kiểm tra được** bốn dòng này. Đó là bằng chứng mạnh hơn ảnh chụp màn hình.\n\n## 2. Nội dung số trên nền tảng web3\n\n**Web3** là cách gọi các dịch vụ mạng mà người dùng giữ quyền sở hữu qua ví: bài viết, ảnh, thành viên cộng đồng. Nhóm bạn sẽ tạo một bộ nội dung giới thiệu token thử nghiệm:\n\n- **Một trang giới thiệu** trả lời: giải quyết việc gì, cho ai, hoạt động ra sao, giới hạn gì.\n- **Một video 60 đến 90 giây** quay màn hình thao tác thật.\n- **Một hình minh họa** do nhóm tự làm hoặc có giấy phép rõ ràng. Có thể tạo NFT thử nghiệm từ hình đó trên Sepolia.\n- **Một bảng thông tin:** tổng cung, phân bổ, ai giữ quyền phát hành, địa chỉ hợp đồng.\n\n> [!EXAMPLE] Ví dụ 2: Sửa một lời giới thiệu\n> **Bản đầu:** \"LHT, đồng coin của tương lai! Mua sớm trước khi tăng giá gấp 100 lần!\"\n> **Ba lỗi:** gọi token là coin, thúc ép mua, hứa lợi nhuận không có căn cứ.\n> **Bản sửa:** \"LHT là token thử nghiệm của lớp học, chạy trên Sepolia và không có giá trị. Bạn điểm danh, hợp đồng gửi 10 LHT. Tổng cung tối đa 1 triệu. Mã nguồn đã công khai để bạn đọc và góp ý.\"\n> **Vẫn hấp dẫn,** vì người xem thấy cái gì chạy được và được mời tham gia.\n> **Không ai mất tiền,** vì không có gì để mua.\n\n> [!TIP] Góc nhìn Việt Nam\n> Quảng bá tài sản mã hóa không phải chuyện đùa. Nghị định 284/2026/NĐ-CP có hiệu lực từ ngày 01/09/2026. Theo bài phân tích của một công ty luật, cung cấp dịch vụ hoặc quảng cáo dịch vụ tài sản mã hóa khi không có phép có thể bị phạt **180 đến 200 triệu đồng** đối với tổ chức. Mức phạt tối đa với cá nhân là 100 triệu đồng. Vì thế nội dung của nhóm chỉ giới thiệu **bài học và sản phẩm thử nghiệm**, không mời mua, không dẫn đến sàn nào.\n> Nguồn: [NCA, thị trường tài sản mã hóa Việt Nam](https://ncavn.com/thi-truong-tai-san-ma-hoa-viet-nam-luat-da-co-thi-truong-van-cho/)\n\n## 3. Từ bài tập đến ý tưởng khởi nghiệp\n\nTrước khi gọi sản phẩm của nhóm là \"dự án\", hãy đi qua bốn cửa:\n\n1. **Cửa nhu cầu:** ít nhất 10 người ngoài nhóm nói họ gặp vấn đề này.\n2. **Cửa blockchain:** sáu câu hỏi ở Bài 3.3 đều được trả lời.\n3. **Cửa pháp lý:** danh sách thẩm định ở Bài 5.3 không có dấu đỏ.\n4. **Cửa tiền:** biết ai trả, trả bao nhiêu, và quỹ sống được mấy tháng.\n\nPhần lớn ý tưởng dừng ở cửa 2, và đó là kết quả **tốt**. Bạn vừa tiết kiệm được nhiều tháng làm việc. Một sản phẩm tốt không cần blockchain vẫn là một sản phẩm tốt.\n\n## 4. Học tiếp khi công nghệ đổi mỗi năm\n\nChỉ trong năm 2026, trình biên dịch Solidity đã lên bản 0.9 và nhiều quy định mới có hiệu lực. Hãy lập một thói quen nhỏ:\n\n- **Mỗi tháng** đọc một nguồn gốc: tài liệu chính thức, văn bản luật, báo cáo có phương pháp.\n- **Mỗi quý** làm lại một bài thực hành với công cụ phiên bản mới.\n- **Mỗi năm** viết lại một trang: điều gì mình từng tin mà nay thấy sai.\n\n> [!WARNING] Lỗi hay gặp khi làm bài\n> **Quên 18 chữ số thập phân.** Chuyển 10 mà quên thêm số 0 thì người nhận gần như không có gì.\n> **Triển khai nhầm lên mạng chính.** Hãy kiểm tra mã chuỗi trước mỗi lần ký.\n> **Chỉ thử trường hợp thành công.** Bảng kiểm thử phải có trường hợp bị từ chối.\n> **Dán khóa riêng vào mã hoặc ảnh chụp.** Ai thấy cũng lấy được ví.\n\n## Tự luyện và kiểm tra cuối chương\n\n1. Hàm `transfer` cần tham số nào để chuyển 7 LHT?\n2. Quỹ có 1.500 LHT, mỗi ví nhận 10 LHT. Lớp có 160 người. Thiếu bao nhiêu LHT?\n3. Viết lại câu: \"Tham gia ngay kẻo lỡ, token này chắc chắn lên sàn!\"\n\n*Đáp án: (1) Địa chỉ người nhận và số 7 kèm 18 số 0. (2) Cần 1.600, thiếu 100 LHT. (3) Gợi ý: \"Đây là token thử nghiệm, không có giá trị và không niêm yết. Bạn có thể dùng thử tại địa chỉ hợp đồng này.\"*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenZeppelin, hướng dẫn ERC-20](https://docs.openzeppelin.com/contracts/5.x/erc20) và [kiểm soát quyền](https://docs.openzeppelin.com/contracts/5.x/access-control).\n- [Remix, tạo và triển khai hợp đồng](https://remix-ide.readthedocs.io/en/latest/create_deploy.html).\n- [Solidity, giới thiệu hợp đồng thông minh](https://docs.soliditylang.org/en/latest/introduction-to-smart-contracts.html).\n- [ethereum.org, các mạng thử nghiệm](https://ethereum.org/en/developers/docs/networks/).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i06_fc",
      "moduleId": "bcd_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Tạo token và hợp đồng thông minh (7 thẻ)",
      "summary": "Ghi nhớ ERC-20, số thập phân, kiểm soát quyền, kiểm thử và mạng thử nghiệm.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bcd_fc06_1",
            "front": "ERC-20 là gì?",
            "back": "Bản quy ước chung về các hàm của token có thể thay thế, giúp mọi ví và ứng dụng đều dùng được."
          },
          {
            "id": "bcd_fc06_2",
            "front": "Vì sao phải nhân với 10 mũ 18?",
            "back": "Blockchain không lưu số lẻ. ERC-20 thường dùng 18 chữ số thập phân, nên 1 token là 1 kèm 18 số 0."
          },
          {
            "id": "bcd_fc06_3",
            "front": "onlyOwner có tác dụng gì?",
            "back": "Chỉ cho chủ sở hữu hợp đồng gọi hàm đó. Người khác gọi thì bị từ chối."
          },
          {
            "id": "bcd_fc06_4",
            "front": "Quy tắc chống tấn công gọi lại?",
            "back": "Kiểm tra điều kiện, ghi nhận thay đổi, rồi mới gọi ra hợp đồng bên ngoài."
          },
          {
            "id": "bcd_fc06_5",
            "front": "Remix VM khác Sepolia ở đâu?",
            "back": "Remix VM chạy trong trình duyệt và mất khi tải lại trang. Sepolia là mạng thử nghiệm công khai, người khác xem được."
          },
          {
            "id": "bcd_fc06_6",
            "front": "Vì sao mỗi ví một lần không bằng mỗi người một lần?",
            "back": "Một người tạo được nhiều ví. Muốn đếm người thì cần danh sách hoặc chứng nhận định danh."
          },
          {
            "id": "bcd_fc06_7",
            "front": "Nội dung giới thiệu token thử nghiệm bắt buộc ghi gì?",
            "back": "Đây là token thử nghiệm, không có giá trị, không mời mua và không hứa lợi nhuận."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i06_quiz",
      "moduleId": "bcd_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Tạo token và hợp đồng thông minh (8 câu • 15 phút)",
      "summary": "Kiểm tra ERC-20, triển khai, kiểm thử, bảo mật và nội dung số.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "bcd_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Chuẩn phổ biến cho token có thể thay thế trên Ethereum là:",
            "options": [
              {
                "id": "a",
                "text": "ERC-721"
              },
              {
                "id": "b",
                "text": "SHA-256"
              },
              {
                "id": "c",
                "text": "ERC-20"
              },
              {
                "id": "d",
                "text": "IPFS"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "ERC-721 dành cho NFT. SHA-256 là hàm băm, còn IPFS dùng để lưu tệp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bcd_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Hợp đồng trả về số dư 5000000000000000000, tức 5 kèm 18 số 0. Token dùng 18 chữ số thập phân. Số dư thật là:",
            "options": [
              {
                "id": "a",
                "text": "5 token"
              },
              {
                "id": "b",
                "text": "5.000 token"
              },
              {
                "id": "c",
                "text": "500 token"
              },
              {
                "id": "d",
                "text": "0,5 token"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chia cho 1 kèm 18 số 0 thì còn 5.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bcd_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Trần tổng cung là 1.000.000 token, đã phát hành 640.000. Lệnh phát hành thêm 400.000 sẽ:",
            "options": [
              {
                "id": "a",
                "text": "thành công, tổng cung là 1.040.000"
              },
              {
                "id": "b",
                "text": "thành công một phần, chỉ tạo 360.000"
              },
              {
                "id": "c",
                "text": "làm hợp đồng tự xóa"
              },
              {
                "id": "d",
                "text": "bị từ chối toàn bộ vì vượt trần"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "640.000 + 400.000 vượt trần. Lệnh require làm cả giao dịch thất bại, không tạo một phần.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bcd_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao hợp đồng nên ghi \"đã nhận\" trước khi chuyển token?",
            "options": [
              {
                "id": "a",
                "text": "Để tiết kiệm phí đặt tên"
              },
              {
                "id": "b",
                "text": "Để lần gọi lại ngay sau đó bị từ chối"
              },
              {
                "id": "c",
                "text": "Để token tăng giá"
              },
              {
                "id": "d",
                "text": "Vì Solidity bắt buộc viết theo bảng chữ cái"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nếu ghi sau, hợp đồng xấu có thể gọi lại trước khi sổ được cập nhật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bcd_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Hợp đồng cho mỗi ví nhận thưởng một lần. Lỗ hổng thiết kế lớn nhất là:",
            "options": [
              {
                "id": "a",
                "text": "ví không có tên"
              },
              {
                "id": "b",
                "text": "token có 18 chữ số thập phân"
              },
              {
                "id": "c",
                "text": "một người có thể tạo nhiều ví"
              },
              {
                "id": "d",
                "text": "giao dịch được ghi công khai"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hợp đồng nhận biết địa chỉ, không nhận biết con người. Đó là tấn công Sybil.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bcd_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Quỹ thưởng có 750 LHT, mỗi ví nhận 15 LHT. Đã có 46 ví nhận. Còn đủ cho bao nhiêu ví?",
            "options": [
              {
                "id": "a",
                "text": "4"
              },
              {
                "id": "b",
                "text": "50"
              },
              {
                "id": "c",
                "text": "46"
              },
              {
                "id": "d",
                "text": "60"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "750 chia 15 bằng 50 ví. Trừ 46 còn 4.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bcd_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào phù hợp để giới thiệu token của nhóm?",
            "options": [
              {
                "id": "a",
                "text": "Mua sớm, giá sẽ tăng 10 lần"
              },
              {
                "id": "b",
                "text": "Cam kết hoàn tiền nếu lỗ"
              },
              {
                "id": "c",
                "text": "Chỉ còn hôm nay, số lượng có hạn"
              },
              {
                "id": "d",
                "text": "Token thử nghiệm trên Sepolia, không có giá trị, mời bạn dùng thử và góp ý"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nội dung trung thực nói rõ sản phẩm là gì, giới hạn ra sao và không mời mua.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bcd_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Việc nào tuyệt đối không được làm khi thực hành?",
            "options": [
              {
                "id": "a",
                "text": "Chọn đúng phiên bản trình biên dịch"
              },
              {
                "id": "b",
                "text": "Gửi cụm từ khôi phục của ví cho người khác"
              },
              {
                "id": "c",
                "text": "Tạo ví mới dành riêng cho học tập"
              },
              {
                "id": "d",
                "text": "Kiểm tra mã chuỗi trước khi ký"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ai có cụm từ khôi phục sẽ kiểm soát toàn bộ ví.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i06_assign",
      "moduleId": "bcd_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Làm việc nhóm (30%): Tạo token thử nghiệm và hợp đồng thông minh",
      "summary": "Tạo token, viết hợp đồng dùng token, kiểm thử và làm nội dung số giới thiệu, chấm theo rubric làm việc nhóm của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi trong mã. Bạn phải giải thích được từng dòng mã đã nộp. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nNhóm 3 đến 5 người tạo **một token thử nghiệm** và **một hợp đồng thông minh dùng token đó**, rồi giới thiệu bằng nội dung số *(CLO1, CLO2, CLO3, CLO4, CLO5)*.\n\n**Bài nộp gồm năm phần:**\n\n1. **Ý tưởng:** token dùng để làm gì trong một cộng đồng nhỏ, vì sao không dùng điểm thưởng thường.\n2. **Tokenomics:** tổng cung, trần, phân bổ, lịch mở khóa, ai giữ quyền phát hành.\n3. **Mã nguồn** của token và hợp đồng, chạy trên Remix VM hoặc Sepolia. Kèm **bảng kiểm thử** ít nhất 6 dòng, trong đó ít nhất 3 trường hợp phải bị từ chối.\n4. **Nội dung số:** một trang giới thiệu và một video 60 đến 90 giây, có dòng \"token thử nghiệm, không có giá trị\".\n5. **Nhật ký nhóm:** ai làm gì, bất đồng nào đã xảy ra và nhóm giải quyết thế nào.\n\n**Giới hạn bắt buộc:** không triển khai lên mạng chính, không dùng tiền thật, không chào bán hoặc hứa lợi nhuận, không để lộ khóa riêng hay cụm từ khôi phục.\n\n**Trước khi nộp, hãy tự kiểm tra:** mã có biên dịch được với bản 0.8.30 không, số lượng token đã tính 18 chữ số thập phân chưa, ảnh và nhạc có quyền sử dụng không.\n\n**Cách nộp:** dán đường dẫn thư mục (cho phép xem) và tóm tắt 200 chữ.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Mọi thành viên tham gia đủ, đúng hạn và nhận phần việc rõ ràng trong nhật ký nhóm."
          },
          {
            "criterion": "Kỹ năng thảo luận",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Trao đổi có lập luận, lắng nghe, xử lý được bất đồng và đi đến quyết định chung có lý do."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Token và hợp đồng chạy đúng bảng kiểm thử, tokenomics hợp lý, nội dung số trung thực và giữ đúng giới hạn an toàn."
          }
        ]
      },
      "estimatedMinutes": 120,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i06_essay",
      "moduleId": "bcd_m06",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận cuối kỳ (50%): Blockchain trong một quyết định thật",
      "summary": "Viết tiểu luận cá nhân về doanh nghiệp, chính sách hoặc quản trị, chấm theo rubric tiểu luận của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nMỗi người viết một tiểu luận 2.500 đến 3.500 chữ *(CLO1, CLO2, CLO3, CLO4, CLO5)*. Chọn **một** trong ba đề:\n\n1. **Doanh nghiệp:** một doanh nghiệp Việt Nam có nên phát hành token đại diện cho tài sản thực trong thời gian thí điểm không?\n2. **Chính sách:** Việt Nam nên thiết kế tiền số ngân hàng trung ương thế nào để không gây hại cho ngân hàng thương mại?\n3. **Quản trị:** một tổ chức cộng đồng nên vận hành theo mô hình DAO đến mức nào?\n\n**Cấu trúc đề nghị:**\n\n1. **Mở đầu:** câu hỏi, vì sao đáng quan tâm, câu trả lời ngắn của bạn.\n2. **Cơ sở:** khái niệm và cơ chế cần thiết, giải thích bằng lời của bạn.\n3. **Phân tích:** ít nhất một phép tính có giả định, một trường hợp thực tế, một quy định pháp luật còn hiệu lực.\n4. **Phản biện:** lý lẽ mạnh nhất chống lại quan điểm của bạn và cách bạn trả lời.\n5. **Kết luận:** khuyến nghị, điều kiện áp dụng, điều bạn chưa biết và sẽ học tiếp.\n\nDùng ít nhất 8 nguồn, trong đó có 3 bài báo hoặc sách học thuật. Trích dẫn theo APA 7. Hãy mở từng nguồn để chắc rằng nó tồn tại và nói đúng điều bạn viết.\n\n**Cách nộp:** dán đường dẫn tài liệu (cho phép xem) và tóm tắt 200 chữ.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc bài viết",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ mở đầu, cơ sở, phân tích, phản biện và kết luận, các phần cân đối và nối nhau hợp lý."
          },
          {
            "criterion": "Nội dung các phần",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Giải thích đúng khái niệm, có phép tính, trường hợp thực tế và quy định còn hiệu lực."
          },
          {
            "criterion": "Lập luận",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Luận điểm có bằng chứng, trả lời được lý lẽ phản biện mạnh nhất."
          },
          {
            "criterion": "Kết luận",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Khuyến nghị cụ thể, nêu điều kiện áp dụng và giới hạn của bài."
          },
          {
            "criterion": "Hình thức",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Văn phong rõ, trích dẫn APA 7 đúng, nguồn có thật và ít lỗi trình bày."
          }
        ]
      },
      "estimatedMinutes": 120,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_blockchain_079782",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "bcd_i06_final_quiz",
      "moduleId": "bcd_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Blockchain trong kinh tế số (16 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả 6 chương trước khi nộp tiểu luận.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "bcd_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Dấu vân tay của một khối blockchain được tạo bằng:",
            "options": [
              {
                "id": "a",
                "text": "khóa công khai của thợ đào"
              },
              {
                "id": "b",
                "text": "hàm băm"
              },
              {
                "id": "c",
                "text": "địa chỉ email"
              },
              {
                "id": "d",
                "text": "tên miền"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hàm băm biến nội dung khối thành một chuỗi có độ dài cố định.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Mạng BFT kinh điển có 31 nút. Số nút gian lận tối đa chịu được là:",
            "options": [
              {
                "id": "a",
                "text": "7"
              },
              {
                "id": "b",
                "text": "15"
              },
              {
                "id": "c",
                "text": "10"
              },
              {
                "id": "d",
                "text": "30"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "31 trừ 1 bằng 30, chia 3 bằng 10.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Ethereum chuyển từ PoW sang PoS chủ yếu làm thay đổi điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Quyền đề xuất khối gắn với tiền khóa thay vì máy và điện"
              },
              {
                "id": "b",
                "text": "Mọi giao dịch trở thành miễn phí"
              },
              {
                "id": "c",
                "text": "Hợp đồng thông minh không còn chạy"
              },
              {
                "id": "d",
                "text": "Số dư của người dùng bị xóa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "PoS thay thợ đào bằng người xác thực khóa tiền. Mức tiêu thụ điện giảm mạnh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Giao dịch dùng 80.000 gas, phí cơ sở 4 gwei, ưu tiên 1 gwei. Phí là:",
            "options": [
              {
                "id": "a",
                "text": "0,004 ETH"
              },
              {
                "id": "b",
                "text": "0,00032 ETH"
              },
              {
                "id": "c",
                "text": "0,04 ETH"
              },
              {
                "id": "d",
                "text": "0,0004 ETH"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "80.000 × 5 = 400.000 gwei = 0,0004 ETH.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Hợp đồng bảo hiểm mưa trả tiền sai dù mã không lỗi. Nguyên nhân hợp lý nhất là:",
            "options": [
              {
                "id": "a",
                "text": "ví cứng hết pin"
              },
              {
                "id": "b",
                "text": "oracle cung cấp dữ liệu sai"
              },
              {
                "id": "c",
                "text": "khối quá nhỏ"
              },
              {
                "id": "d",
                "text": "token có quá nhiều chữ số thập phân"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hợp đồng tin vào dữ liệu được đưa vào. Dữ liệu sai thì kết quả sai.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "DAO có năm ví giữ tổng cộng 60% số phiếu thường đi bầu. Biện pháp nào giảm tập trung mà ít bị lách nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đổi tên DAO"
              },
              {
                "id": "b",
                "text": "Bỏ phiếu bậc hai nhưng không xác minh danh tính"
              },
              {
                "id": "c",
                "text": "Bỏ phiếu bậc hai kèm xác minh mỗi người một danh tính"
              },
              {
                "id": "d",
                "text": "Cho năm ví thêm token"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Không xác minh danh tính thì ví lớn chia nhỏ thành nhiều ví để tăng phiếu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Khi nào chữ ký số là đủ và không cần blockchain?",
            "options": [
              {
                "id": "a",
                "text": "Khi một bên được tin phát hành giấy tờ và người nhận chỉ cần kiểm tra giấy thật hay giả"
              },
              {
                "id": "b",
                "text": "Khi nhiều bên không tin nhau cùng ghi vào một sổ"
              },
              {
                "id": "c",
                "text": "Khi cần chuyển tài sản số giữa người lạ"
              },
              {
                "id": "d",
                "text": "Khi không ai giữ khóa riêng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chữ ký số chứng minh nguồn gốc và tính toàn vẹn. Blockchain hữu ích khi nhiều bên cùng ghi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Bảy công ty, mỗi cặp đối soát tốn 50 triệu đồng. Sổ chung tốn 300 triệu phí nền cộng 60 triệu mỗi công ty. Tiết kiệm mỗi năm là:",
            "options": [
              {
                "id": "a",
                "text": "1.050 triệu đồng"
              },
              {
                "id": "b",
                "text": "720 triệu đồng"
              },
              {
                "id": "c",
                "text": "Không tiết kiệm"
              },
              {
                "id": "d",
                "text": "330 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "21 cặp × 50 = 1.050 triệu. Sổ chung 300 + 420 = 720 triệu. Chênh 330 triệu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "CBDC dùng riêng cho thanh toán giữa các ngân hàng gọi là:",
            "options": [
              {
                "id": "a",
                "text": "CBDC bán lẻ"
              },
              {
                "id": "b",
                "text": "CBDC bán buôn"
              },
              {
                "id": "c",
                "text": "stablecoin thuật toán"
              },
              {
                "id": "d",
                "text": "token quản trị"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "CBDC bán lẻ mới dành cho người dân.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Bài học chính từ TradeLens là:",
            "options": [
              {
                "id": "a",
                "text": "mã nguồn mở luôn thất bại"
              },
              {
                "id": "b",
                "text": "vận tải biển không cần chứng từ"
              },
              {
                "id": "c",
                "text": "công nghệ chạy được chưa đủ, các bên trong ngành phải cùng tham gia"
              },
              {
                "id": "d",
                "text": "blockchain không ghi được vận đơn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hai công ty chủ quản cho biết chưa đạt được sự hợp tác của toàn ngành và không khả thi về thương mại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Token có tổng cung 80 triệu, lưu hành 20 triệu, giá 0,25 USD. FDV là:",
            "options": [
              {
                "id": "a",
                "text": "20 triệu USD"
              },
              {
                "id": "b",
                "text": "5 triệu USD"
              },
              {
                "id": "c",
                "text": "25 triệu USD"
              },
              {
                "id": "d",
                "text": "80 triệu USD"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "FDV = 80 triệu × 0,25 = 20 triệu USD. Vốn hóa lưu hành chỉ là 5 triệu USD.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Quỹ dự án còn 1.800 triệu đồng, chi 210 triệu và thu 60 triệu mỗi tháng. Runway là:",
            "options": [
              {
                "id": "a",
                "text": "8,6 tháng"
              },
              {
                "id": "b",
                "text": "30 tháng"
              },
              {
                "id": "c",
                "text": "6,7 tháng"
              },
              {
                "id": "d",
                "text": "12 tháng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chi ròng 150 triệu mỗi tháng. 1.800 chia 150 bằng 12 tháng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Trong thời gian thí điểm ở Việt Nam, tài sản mã hóa mới phát hành được chào bán cho:",
            "options": [
              {
                "id": "a",
                "text": "mọi sinh viên"
              },
              {
                "id": "b",
                "text": "nhà đầu tư nước ngoài"
              },
              {
                "id": "c",
                "text": "người có tài khoản mạng xã hội"
              },
              {
                "id": "d",
                "text": "người trên 60 tuổi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nghị quyết 05/2025/NQ-CP chỉ cho chào bán, phát hành cho nhà đầu tư nước ngoài.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Trong hợp đồng token, việc giữ quyền onlyOwner bằng ví nhiều chữ ký giúp:",
            "options": [
              {
                "id": "a",
                "text": "tăng tổng cung"
              },
              {
                "id": "b",
                "text": "xóa được giao dịch cũ"
              },
              {
                "id": "c",
                "text": "giảm nguy cơ một khóa bị lộ là mất toàn bộ quyền kiểm soát"
              },
              {
                "id": "d",
                "text": "giao dịch không tốn gas"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cần nhiều người ký mới thực hiện được lệnh quản trị.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Một người quen mời bạn góp 5 triệu đồng, hứa lãi 1% mỗi ngày nhờ \"robot blockchain\". Việc nên làm là:",
            "options": [
              {
                "id": "a",
                "text": "từ chối, giải thích phép tính lãi kép và khuyên họ kiểm tra pháp nhân, giấy phép"
              },
              {
                "id": "b",
                "text": "góp thử một ít cho biết"
              },
              {
                "id": "c",
                "text": "mời thêm bạn để được thưởng"
              },
              {
                "id": "d",
                "text": "tin vì có hợp đồng thông minh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "1% mỗi ngày tương đương gấp khoảng 38 lần sau một năm. Không hoạt động hợp pháp nào bảo đảm được mức đó.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bcd_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ lập trình bạn học năm ngoái vừa ra phiên bản mới làm mã cũ báo lỗi. Cách ứng xử thể hiện năng lực học suốt đời là:",
            "options": [
              {
                "id": "a",
                "text": "bỏ học vì công nghệ đổi nhanh"
              },
              {
                "id": "b",
                "text": "tắt mọi thông báo lỗi"
              },
              {
                "id": "c",
                "text": "chép mã trên mạng mà không đọc"
              },
              {
                "id": "d",
                "text": "đọc ghi chú phát hành, ghim phiên bản cũ để chạy được, rồi lên kế hoạch cập nhật"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đọc nguồn gốc, giữ hệ thống chạy ổn định và cập nhật có kế hoạch là thói quen bền vững.",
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
      "id": "bcd_ann_welcome",
      "classId": "public_lms_blockchain_079782",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Blockchain trong kinh tế số (079782)!",
      "content": "Khóa học có 6 chương, bám theo đề cương 079782, số liệu và luật cập nhật đến tháng 12/2026. Bạn không cần biết lập trình và không cần nạp tiền thật ở bước nào. Hãy bắt đầu với bài hướng dẫn học 7 tuần, rồi vào Chương 1. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-24T12:00:00Z"
    }
  ]
}
BLOC_SEED_JSON;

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
