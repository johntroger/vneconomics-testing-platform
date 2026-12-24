<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & Deep OER v2.0 Upgrader for the Open Free Course:
 * "Kinh tế Quốc tế (000838)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/internationalEconomicsLmsSeed.ts (5 modules, 19 published items).
 */

function ensureInternationalEconomicsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_intecon_000838';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['int_i00_oer_book']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'INTECON_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_intecon_000838",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "000838",
    "title": "Kinh tế Quốc tế (000838) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.1 (Đề cương 000838 • 3 Tín chỉ • 4 Chương). Tích hợp bài giảng định dạng học thuật Rich Markdown + KaTeX, 5 video YouTube học thuật (CrashCourse, MRU, Jacob Clifford, Revision Village), giáo trình Mở Open Textbook Library & Cổng WTO/VCCI, 26 Flashcards, 36 câu Quiz tính giờ và 2 bài tập Rubric (RUB018b & RUB011).",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "INTE01",
    "coverTheme": "slate-midnight",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "45 giờ lý thuyết + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1, K2): Trình bày được các khái niệm Kinh tế quốc tế, thương mại quốc tế, đầu tư quốc tế, kinh tế đối ngoại và liên kết kinh tế quốc tế.",
        "CLO2 (K3): Phân tích được giá trị, đóng góp, nguyên nhân, lợi ích và thách thức của thương mại quốc tế, đầu tư quốc tế và kinh tế đối ngoại.",
        "CLO3 (K4): Giới thiệu được các liên kết kinh tế quốc tế điển hình (WTO, ASEAN, EU, CPTPP) và thuyết trình bài học hội nhập kinh tế quốc tế.",
        "CLO4 (S1): Hoàn thiện kỹ năng làm việc cá nhân, nhóm chuyên nghiệp, hiệu quả trong quá trình tìm hiểu các liên kết quốc tế.",
        "CLO5 (S1): Thực hành kỹ năng giải quyết vấn đề nhằm đưa ra các giải pháp hiệu quả trong thương mại và hội nhập.",
        "CLO6 (A1): Ý thức về vai trò và trách nhiệm của nhà quản trị đối với doanh nghiệp và Đất nước trong thời kỳ hội nhập KTQT."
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
          "week": "Tuần 1 (20g)",
          "topic": "Chương 1: Những Vấn đề Chung về Kinh tế Quốc tế",
          "activity": "Video CrashCourse #15 + Toàn cầu hóa & TMQT + 6 Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2–3 (35g)",
          "topic": "Chương 2 (Phần A): Lý thuyết TMQT & Chính sách Tự do hóa",
          "activity": "Video MRU + Lợi thế tuyệt đối, So sánh (Ricardo), H–O & Krugman + Quiz C2A"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 2 (Phần B): Chính sách Bảo hộ — Thuế quan & Phi thuế quan",
          "activity": "Video Jacob Clifford + Thuế quan, Hạn ngạch, TBT/SPS + 8 Flashcards + Quiz C2B"
        },
        {
          "week": "Tuần 5–7 (45g)",
          "topic": "Chương 3: Đầu tư Quốc tế (FDI/FPI/ODA) & Di chuyển Lao động",
          "activity": "Video FDI + Mô hình OLI + 6 Flashcards + Quiz C3 + Bài tập Thuyết trình (RUB018b)"
        },
        {
          "week": "Tuần 8–9 (35g)",
          "topic": "Chương 4: Liên kết Kinh tế Quốc tế (WTO, ASEAN, EU, CPTPP)",
          "activity": "Video Economic Integration + 6 Flashcards + Bài tập Nhóm FTA (RUB011) + Đề Cuối kỳ (12 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Chiến lược Xuất khẩu & Tận dụng Ưu đãi FTA (EVFTA / CPTPP / RCEP) cho một Ngành hàng Việt Nam",
        "description": "Xuyên suốt 4 chương, bạn chọn 1 ngành hàng xuất khẩu chủ lực của Việt Nam (VD: Dệt may, Thủy sản, Gỗ & Nội thất, Điện tử hoặc Nông sản chế biến) để phân tích lợi thế so sánh, rào cản thuế quan/phi thuế quan (CBAM, TBT/SPS), dòng vốn FDI vào chuỗi cung ứng và đề xuất chiến lược tận dụng quy tắc xuất xứ (C/O) trong các FTA thế hệ mới.",
        "deliverables": [
          "Slide Thuyết trình phân tích dòng vốn FDI hoặc chuỗi giá trị xuất khẩu ngành hàng (Rubric RUB018b — 20%)",
          "Hồ sơ nhóm so sánh WTO, ASEAN, EU & CPTPP cho doanh nghiệp Việt Nam (Rubric RUB011)",
          "Đề Ôn tập Tổng hợp Cuối kỳ 12 câu bao phủ 4 chương & 6 CLOs (≥ 60%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "International Economics: Theory & Policy (OTL)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy",
          "category": "Giáo trình OER"
        },
        {
          "name": "OpenStax Macroeconomics 3e (Trade)",
          "url": "https://openstax.org/details/books/principles-macroeconomics-3e",
          "category": "Giáo trình OER"
        },
        {
          "name": "LibreTexts Economics Bookshelf",
          "url": "https://socialsci.libretexts.org/Bookshelves/Economics",
          "category": "Giáo trình OER"
        },
        {
          "name": "World Trade Organization (WTO)",
          "url": "https://www.wto.org/",
          "category": "Tổ chức Quốc tế"
        },
        {
          "name": "Trung tâm WTO & Hội nhập (VCCI)",
          "url": "https://trungtamwto.vn/",
          "category": "Hội nhập VN"
        },
        {
          "name": "European Union Official Portal",
          "url": "https://european-union.europa.eu/index_en",
          "category": "Liên kết Khu vực"
        },
        {
          "name": "FRED Economic Data (St. Louis Fed)",
          "url": "https://fred.stlouisfed.org/",
          "category": "Số liệu Quốc tế"
        }
      ]
    },
    "createdAt": "2026-12-24T03:27:32.229Z",
    "updatedAt": "2026-12-24T03:27:32.229Z"
  },
  "modules": [
    {
      "id": "int_m00",
      "classId": "public_lms_intecon_000838",
      "title": "Tổng quan & Định hướng học tập (000838)",
      "description": "Lộ trình 9 tuần (150 giờ), giáo trình Mở Open Textbook Library, Cổng WTO/VCCI và quy chế đánh giá 20–20–60.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z"
    },
    {
      "id": "int_m01",
      "classId": "public_lms_intecon_000838",
      "title": "Chương 1: Những Vấn đề Chung về Kinh tế Quốc tế",
      "description": "Tuần 1 • 20 giờ • CLO1–CLO6 • Khái quát KTQT, Xu hướng toàn cầu hóa & Mậu dịch quốc tế",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z"
    },
    {
      "id": "int_m02",
      "classId": "public_lms_intecon_000838",
      "title": "Chương 2: Thương mại Quốc tế — Lý thuyết, Tự do hóa & Bảo hộ",
      "description": "Tuần 2–4 • 50 giờ • CLO1, CLO2, CLO3, CLO6 • Ricardo, H–O, Krugman, Thuế quan & Hàng rào phi thuế quan",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z"
    },
    {
      "id": "int_m03",
      "classId": "public_lms_intecon_000838",
      "title": "Chương 3: Đầu tư Quốc tế & Di chuyển Lao động Quốc tế",
      "description": "Tuần 5–7 • 45 giờ • CLO1, CLO2, CLO3, CLO6 • OLI, FDI/FPI/ODA, Lao động quốc tế & Thuyết trình (RUB018b)",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z"
    },
    {
      "id": "int_m04",
      "classId": "public_lms_intecon_000838",
      "title": "Chương 4: Liên kết Kinh tế Quốc tế (WTO, ASEAN, EU, CPTPP)",
      "description": "Tuần 8–9 • 35 giờ • CLO1–CLO6 • 5 cấp độ liên kết, Bài tập nhóm FTA (RUB011) & Đề Tổng hợp Cuối kỳ",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i00_guide",
      "moduleId": "int_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình học 9 tuần & Quy chế đánh giá 20–20–60",
      "summary": "Phương pháp tự học 150 giờ theo chuẩn Deep OER v2.1 và cấu trúc 4 chương Kinh tế Quốc tế 000838.",
      "contentText": "> *\"Thương mại quốc tế không phải là trò chơi có tổng bằng không — chuyên môn hóa theo lợi thế so sánh cho phép cả hai quốc gia cùng mở rộng giới hạn tiêu dùng.\"* — **Paul Krugman**\n\n## 1. Tổng quan Học phần Kinh tế Quốc tế (000838 — 3 Tín chỉ)\n- **Quy mô học phần**: 3 Tín chỉ — **150 giờ** (45 giờ lý thuyết + 105 giờ tự học trong 9 tuần).\n- **Giáo trình tham khảo chính theo Đề cương**: Đỗ Đức Bình & Ngô Thị Tuyết Mai (2010), *Giáo trình Kinh tế quốc tế* (NXB ĐH KTQD); Dominick Salvatore (2020), *International Economics*; Robert J. Carbaugh (2019); Paul R. Krugman, Maurice Obstfeld & Marc J. Melitz (2015).\n- **Học liệu Mở quốc tế đối chiếu song song**: [International Economics: Theory and Policy (Open Textbook Library)](https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy), [OpenStax Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e) và [Trung tâm WTO & Hội nhập (VCCI)](https://trungtamwto.vn/).\n\n## 2. Vòng lặp tự học 4 bước ở mỗi chương\n- **Bước 1**: Xem **Video YouTube học thuật** nhúng sẵn và đọc Bài giảng Rich Markdown kèm ví dụ tính toán KaTeX.\n- **Bước 2**: Lật trọn bộ **Flashcards** để nắm chắc mô hình Ricardo, Heckscher–Ohlin, thuế quan, OLI và 5 cấp độ liên kết kinh tế.\n- **Bước 3**: Làm **Quiz phòng thi tính giờ** (câu sai tự động lưu vào *Sổ câu làm sai*).\n- **Bước 4**: Hoàn thiện **Bài tập Thuyết trình (RUB018b)** và **Bài tập Nhóm FTA (RUB011)**.\n\n> [!NOTE] Quy chế đánh giá & Chứng nhận\n> - **Trọng số điểm theo Đề cương (`QU_QC98_20-20-60`)**: Đánh giá thường xuyên (Chuyên cần 10% + Làm việc nhóm 10%) **20%** • Thuyết trình Giữa kỳ **20%** • Thi Trắc nghiệm Cuối kỳ **60%**.\n> - **Điều kiện cấp Chứng nhận (PDF + QR)**: Hoàn thành **≥ 80%** học liệu và điểm tổng kết **≥ 4.0/10**.",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i00_oer_book",
      "moduleId": "int_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở Quốc tế: International Economics — Theory and Policy (CC-BY)",
      "summary": "Giáo trình Kinh tế Quốc tế chuẩn đại học miễn phí hợp pháp trên Open Textbook Library.",
      "contentText": "Giáo trình [International Economics: Theory and Policy](https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy) (Open Textbook Library) bao phủ đầy đủ mô hình Ricardo, Heckscher–Ohlin, thuế quan, hạn ngạch, đầu tư trực tiếp nước ngoài và liên kết kinh tế khu vực.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://trungtamwto.vn/",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i00_vcci",
      "moduleId": "int_m00",
      "itemType": "DOCUMENT",
      "title": "Cổng Tra cứu Hiệp định Thương mại Tự do: Trung tâm WTO & Hội nhập (VCCI)",
      "summary": "Kho dữ liệu tiếng Việt chính thức về WTO, CPTPP, EVFTA, RCEP, thuế suất ưu đãi và quy tắc xuất xứ cho doanh nghiệp Việt Nam.",
      "contentText": "Truy cập [Trung tâm WTO & Hội nhập VCCI](https://trungtamwto.vn/) kết hợp trang chính thức [World Trade Organization (WTO)](https://www.wto.org/) để tra cứu biểu thuế FTA và các vụ kiện phòng vệ thương mại thực tế.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=geoe-6NBy10",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i01_art",
      "moduleId": "int_m01",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 1: Những Vấn đề Chung về Kinh tế Quốc tế",
      "summary": "Video CrashCourse #15 + Khái quát KTQT, Xu hướng Toàn cầu hóa/Khu vực hóa, Độ mở nền kinh tế & Các vấn đề mậu dịch quốc tế.",
      "contentText": "> *\"Không một quốc gia nào trở nên thịnh vượng lâu dài bằng cách đóng cửa cô lập mình khỏi dòng chảy thương mại và tri thức toàn cầu.\"* — **Dominick Salvatore**\n\n## 1. Khái niệm & Đối tượng Nghiên cứu của Kinh tế Quốc tế\n- **Kinh tế quốc tế (*International Economics*)**: Nghiên cứu sự phụ thuộc lẫn nhau về kinh tế giữa các quốc gia thông qua 4 dòng chảy chính: **(1) Thương mại hàng hóa & dịch vụ**, **(2) Dòng vốn đầu tư (FDI, FPI, ODA)**, **(3) Di chuyển lao động & công nghệ**, và **(4) Tài chính – Tiền tệ quốc tế**.\n- **Độ mở thương mại (*Trade Openness*)**: Đo mức độ hội nhập của một nền kinh tế vào thương mại toàn cầu:\n$$\\text{Độ mở thương mại} = \\frac{X + M}{\\text{GDP}} \\times 100\\%$$\nTrong đó $X$ là tổng kim ngạch xuất khẩu và $M$ là tổng kim ngạch nhập khẩu.\n\n## 2. Các Xu hướng Phát triển Nổi bật của Kinh tế Quốc tế hiện đại\n- **Toàn cầu hóa (*Globalization*) & Chuỗi giá trị toàn cầu (*GVC*)**: Một sản phẩm (VD: điện thoại thông minh) được thiết kế ở Mỹ, sản xuất chip ở Đài Loan/Hàn Quốc, lắp ráp tại Việt Nam và bán khắp thế giới.\n- **Khu vực hóa (*Regionalism*) & FTA thế hệ mới**: Bùng nổ các hiệp định tiêu chuẩn cao (CPTPP, EVFTA, RCEP) bao gồm cả thương mại số, lao động và môi trường.\n- **Dịch chuyển chuỗi cung ứng (*China+1 / Friend-shoring*) & Chuyển đổi xanh**: Các hàng rào xanh như **CBAM** (Cơ chế điều chỉnh biên giới carbon của EU) đang tái định hình tiêu chuẩn xuất khẩu.\n- **Kinh tế số & Thương mại điện tử xuyên biên giới**: Dịch vụ số, phần mềm và bán lẻ xuyên biên giới tăng trưởng vượt tốc độ thương mại hàng hóa truyền thống.\n\n## 3. Một số Chỉ tiêu Cơ bản về Mậu dịch Quốc tế\n- **Cán cân thương mại (*Trade Balance*)**: $NX = X - M$ ($NX > 0$: thặng dư/xuất siêu; $NX < 0$: thâm hụt/nhập siêu).\n- **Tỷ lệ trao đổi (*Terms of Trade — TOT*)**:\n$$\\text{TOT} = \\frac{P_X}{P_M} \\times 100$$\nKhi $\\text{TOT}$ tăng, cùng một đơn vị hàng xuất khẩu có thể đổi được nhiều hàng nhập khẩu hơn (có lợi cho quốc gia xuất khẩu).\n\n> [!EXAMPLE] Ví dụ tính Độ mở Thương mại & Tỷ lệ Trao đổi (TOT)\n> Giả sử năm 2024 một quốc gia có $\\text{GDP} = 450$ tỷ USD, xuất khẩu $X = 380$ tỷ USD, nhập khẩu $M = 360$ tỷ USD:\n> - **Cán cân thương mại**: $NX = 380 - 360 = +20$ tỷ USD (*xuất siêu*).\n> - **Độ mở thương mại**: $\\frac{380 + 360}{450} \\times 100\\% = 164.4\\%$ (rất cao — đặc trưng của các nền kinh tế định hướng xuất khẩu như Việt Nam).\n> - Nếu chỉ số giá xuất khẩu $P_X = 110$ và giá nhập khẩu $P_M = 100 \\Rightarrow \\text{TOT} = \\frac{110}{100} \\times 100 = 110$ (*tỷ lệ trao đổi cải thiện 10%*).\n\n> [!TIP] Góc nhìn Việt Nam & Toàn cầu hóa\n> Việt Nam thuộc nhóm các nền kinh tế có **độ mở thương mại cao nhất thế giới** ($> 160\\%\\text{ GDP}$), tham gia hơn 16 FTA đang có hiệu lực. Điều này mang lại động lực tăng trưởng mạnh từ xuất khẩu & FDI, nhưng cũng khiến nền kinh tế nhạy cảm hơn với cú sốc cầu thế giới. Xem thêm video ngắn [Globalization explained](https://www.youtube.com/watch?v=JJ0nFD19eT8).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên tính nhầm **Độ mở thương mại** bằng $\\frac{X - M}{\\text{GDP}}$. Hãy nhớ: **Độ mở** phải là tổng luồng thương mại hai chiều $\\frac{X + M}{\\text{GDP}}$ (có thể vượt $100\\%$ ở các nền kinh tế trung chuyển/gia công như Singapore hay Việt Nam).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [International Economics: Theory and Policy (OTL)](https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy) — *Chapter 1 (Introductory Trade Issues)*.\n- Video bổ trợ: [Globalization explained](https://www.youtube.com/watch?v=JJ0nFD19eT8).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i01_fc",
      "moduleId": "int_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tổng quan Kinh tế Quốc tế (6 thẻ)",
      "summary": "Ghi nhớ 4 dòng chảy KTQT, Độ mở thương mại, Cán cân thương mại, Terms of Trade và GVC.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "int_fc01_1",
            "front": "Công thức tính Độ mở thương mại (Trade Openness) của một quốc gia?",
            "back": "Độ mở thương mại = [(Xuất khẩu X + Nhập khẩu M) / GDP] × 100%. Giá trị này có thể lớn hơn 100%."
          },
          {
            "id": "int_fc01_2",
            "front": "Tỷ lệ trao đổi (Terms of Trade — TOT) được tính như thế nào?",
            "back": "TOT = (Chỉ số giá xuất khẩu P_X / Chỉ số giá nhập khẩu P_M) × 100. TOT tăng có nghĩa là điều kiện thương mại được cải thiện."
          },
          {
            "id": "int_fc01_3",
            "front": "Chuỗi giá trị toàn cầu (Global Value Chain — GVC) là gì?",
            "back": "Sự phân tách các công đoạn sản xuất một sản phẩm (R&D, linh kiện, lắp ráp, phân phối) sang nhiều quốc gia khác nhau nhằm tối ưu chi phí và lợi thế."
          },
          {
            "id": "int_fc01_4",
            "front": "Cơ chế điều chỉnh biên giới carbon (CBAM) của EU tác động gì đến xuất khẩu?",
            "back": "Đánh thuế/phí carbon lên hàng nhập khẩu phát thải cao (thép, xi măng, nhôm, phân bón...), buộc doanh nghiệp xuất khẩu phải xanh hóa sản xuất."
          },
          {
            "id": "int_fc01_5",
            "front": "Xuất siêu (Trade Surplus) và Nhập siêu (Trade Deficit) khác nhau thế nào?",
            "back": "Xuất siêu khi X > M (cán cân thương mại dương); Nhập siêu khi X < M (cán cân thương mại âm)."
          },
          {
            "id": "int_fc01_6",
            "front": "Xu hướng \"China+1\" trong chuỗi cung ứng toàn cầu mang lại cơ hội gì cho Việt Nam?",
            "back": "Các tập đoàn đa quốc gia đa dạng hóa nhà máy ngoài Trung Quốc sang Đông Nam Á, giúp Việt Nam thu hút mạnh FDI công nghệ và mở rộng xuất khẩu."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i01_quiz",
      "moduleId": "int_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan Kinh tế Quốc tế (6 câu • 10 phút)",
      "summary": "Kiểm tra khái niệm KTQT, độ mở thương mại, tỷ lệ trao đổi (TOT) và xu hướng toàn cầu hóa.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "int_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Một quốc gia có $\\text{GDP} = 400$ tỷ USD, xuất khẩu $X = 320$ tỷ USD và nhập khẩu $M = 280$ tỷ USD. Độ mở thương mại của quốc gia đó là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "10%"
              },
              {
                "id": "b",
                "text": "70%"
              },
              {
                "id": "c",
                "text": "80%"
              },
              {
                "id": "d",
                "text": "150%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Độ mở thương mại $= \\frac{320 + 280}{400} \\times 100\\% = 150\\%$."
          },
          {
            "id": "int_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Nếu chỉ số giá xuất khẩu của một nước tăng từ 100 lên 120 trong khi chỉ số giá nhập khẩu giữ nguyên ở 100, thì **Tỷ lệ trao đổi (Terms of Trade — TOT)** thay đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Cải thiện (tăng lên 120): nước này đổi được nhiều hàng nhập khẩu hơn cho mỗi đơn vị xuất khẩu"
              },
              {
                "id": "b",
                "text": "Xấu đi (giảm xuống 83.3)"
              },
              {
                "id": "c",
                "text": "Không thay đổi"
              },
              {
                "id": "d",
                "text": "Gây thâm hụt cán cân thương mại ngay lập tức"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\text{TOT} = (120 / 100) \\times 100 = 120$, tỷ lệ trao đổi cải thiện 20%."
          },
          {
            "id": "int_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Thách thức lớn nhất đối với một nền kinh tế có độ mở thương mại rất cao (như Việt Nam $> 160\\%$ GDP) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Không thể thu hút vốn FDI"
              },
              {
                "id": "b",
                "text": "Dễ chịu tác động lan truyền nhanh khi kinh tế thế giới suy giảm hoặc chuỗi cung ứng đứt gãy"
              },
              {
                "id": "c",
                "text": "Không được tham gia các hiệp định FTA"
              },
              {
                "id": "d",
                "text": "Bắt buộc phải nhập siêu liên tục"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Độ mở cao giúp tận dụng tăng trưởng toàn cầu nhưng cũng làm tăng mức độ nhạy cảm với cú sốc bên ngoài."
          },
          {
            "id": "int_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Cơ chế **CBAM** do Liên minh châu Âu (EU) áp dụng liên quan trực tiếp đến xu hướng nào của kinh tế quốc tế?",
            "options": [
              {
                "id": "a",
                "text": "Miễn hoàn toàn thuế cho hàng công nghiệp nặng"
              },
              {
                "id": "b",
                "text": "Chuyển đổi xanh & định giá phát thải carbon đối với hàng nhập khẩu"
              },
              {
                "id": "c",
                "text": "Cố định tỷ giá hối đoái toàn cầu theo bản vị vàng"
              },
              {
                "id": "d",
                "text": "Cấm thương mại điện tử xuyên biên giới"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "CBAM (Carbon Border Adjustment Mechanism) là cơ chế điều chỉnh biên giới carbon nhằm thúc đẩy giảm phát thải."
          },
          {
            "id": "int_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Hoạt động nào sau đây minh họa rõ nhất cho **Chuỗi giá trị toàn cầu (Global Value Chain — GVC)**?",
            "options": [
              {
                "id": "a",
                "text": "Một nông trại tự trồng và bán rau tại chợ địa phương"
              },
              {
                "id": "b",
                "text": "Một hãng điện thoại thiết kế ở Mỹ, sản xuất màn hình ở Hàn Quốc, lắp ráp ở Việt Nam và phân phối toàn cầu"
              },
              {
                "id": "c",
                "text": "Một quốc gia tự cung tự cấp 100% lương thực và đóng cửa biên giới"
              },
              {
                "id": "d",
                "text": "Chính phủ tăng thuế thu nhập cá nhân trong nước"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phân công từng công đoạn từ R&D đến sản xuất linh kiện và lắp ráp ở nhiều quốc gia là đặc trưng của GVC."
          },
          {
            "id": "int_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Một nền kinh tế ghi nhận xuất khẩu $X = 180$ tỷ USD và nhập khẩu $M = 205$ tỷ USD trong năm. Trạng thái cán cân thương mại là gì?",
            "options": [
              {
                "id": "a",
                "text": "Xuất siêu 25 tỷ USD"
              },
              {
                "id": "b",
                "text": "Nhập siêu (thâm hụt thương mại) 25 tỷ USD"
              },
              {
                "id": "c",
                "text": "Cân bằng thương mại"
              },
              {
                "id": "d",
                "text": "Thặng dư ngân sách 25 tỷ USD"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$NX = X - M = 180 - 205 = -25$ tỷ USD → Nhập siêu (thâm hụt thương mại) 25 tỷ USD."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=4rUfoU04QJM",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02a_art",
      "moduleId": "int_m02",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 2 (Phần A): Lý thuyết Thương mại Quốc tế & Tự do hóa",
      "summary": "Video MRU Comparative Advantage + Lợi thế tuyệt đối (Adam Smith), Lợi thế so sánh (David Ricardo), Heckscher–Ohlin, Lý thuyết thương mại mới (Krugman) & Tự do hóa TMQT.",
      "contentText": "> *\"Ngay cả khi một quốc gia sản xuất kém hiệu quả hơn ở MỌI mặt hàng, quốc gia đó vẫn có thể hưởng lợi từ thương mại nếu chuyên môn hóa vào mặt hàng mình kém hiệu quả ít nhất.\"* — **David Ricardo (1817)**\n\n## 1. Hệ thống các Lý thuyết Thương mại Quốc tế Cổ điển & Hiện đại\n| Học thuyết & Tác giả | Cơ sở phát sinh thương mại | Thông điệp cốt lõi |\n| :--- | :--- | :--- |\n| **Chủ nghĩa Trọng thương** (*Mercantilism*) | Khuyến khích xuất siêu, tích trữ vàng | Coi thương mại là trò chơi tổng bằng 0 (quan điểm cũ đã bị bác bỏ) |\n| **Lợi thế Tuyệt đối** (*Adam Smith*, 1776) | Năng suất lao động cao hơn tuyệt đối | Mỗi nước chuyên môn hóa hàng mình làm rẻ/nhanh hơn tuyệt đối |\n| **Lợi thế So sánh** (*David Ricardo*, 1817) | **Chi phí cơ hội thấp hơn** | Kể cả nước yếu hơn toàn diện vẫn cùng có lợi khi trao đổi theo tỷ lệ phù hợp |\n| **Heckscher–Ohlin (H–O)** | **Mức độ dồi dào yếu tố sản xuất** ($K, L$) | Nước dồi dào lao động xuất khẩu hàng thâm dụng lao động; nước dồi dào vốn xuất khẩu hàng thâm dụng vốn |\n| **Thương mại Mới** (*Paul Krugman*, 1979) | **Lợi thế kinh tế theo quy mô** & Đa dạng sản phẩm | Giải thích **thương mại nội ngành** (*Intra-industry trade*, VD: Đức vừa xuất vừa nhập ô tô) |\n\n## 2. Chính sách Tự do hóa Thương mại Quốc tế\n- **Bản chất**: Cắt giảm thuế quan và dỡ bỏ rào cản phi thuế quan để hàng hóa lưu thông theo cơ chế thị trường.\n- **Lợi ích**: Tăng thặng dư tiêu dùng (giá rẻ hơn, đa dạng mẫu mã), nâng cao hiệu quả phân bổ nguồn lực, thúc đẩy đổi mới công nghệ qua cạnh tranh.\n- **Nguyên tắc nền tảng trong TMQT tự do (WTO)**: **Tối huệ quốc (MFN)** (đối xử bình đẳng giữa các đối tác thương mại) và **Đối xử quốc gia (NT)** (hàng nhập khẩu sau khi qua biên giới được đối xử ngang hàng nội địa).\n\n> [!EXAMPLE] Bài tập tính Lợi thế So sánh (David Ricardo)\n> Trong 1 ngày lao động, năng suất của Việt Nam và Nhật Bản như sau:\n> - **Việt Nam**: sản xuất được $40$ áo HOẶC $10$ linh kiện $\\Rightarrow$ Chi phí cơ hội của $1$ linh kiện $= 4$ áo; của $1$ áo $= 0.25$ linh kiện.\n> - **Nhật Bản**: sản xuất được $60$ áo HOẶC $30$ linh kiện $\\Rightarrow$ Chi phí cơ hội của $1$ linh kiện $= 2$ áo; của $1$ áo $= 0.5$ linh kiện.\n> - **Kết luận**: Nhật Bản có lợi thế tuyệt đối cả 2 mặt hàng, nhưng:\n>   - **Việt Nam** có **lợi thế so sánh về Áo** ($0.25 < 0.5$ linh kiện) $\\Rightarrow$ chuyên môn hóa xuất khẩu **Áo**.\n>   - **Nhật Bản** có **lợi thế so sánh về Linh kiện** ($2 < 4$ áo) $\\Rightarrow$ chuyên môn hóa xuất khẩu **Linh kiện**.\n> - **Khung tỷ lệ trao đổi hai bên cùng có lợi**: $2\\text{ áo} < 1\\text{ linh kiện} < 4\\text{ áo}$ (VD: $1\\text{ linh kiện} = 3\\text{ áo}$).\n\n> [!TIP] Góc nhìn Việt Nam & Lý thuyết Heckscher–Ohlin\n> Giai đoạn đầu hội nhập, Việt Nam xuất khẩu mạnh dệt may, da giày, nông sản (thâm dụng lao động — đúng mô hình H–O). Hiện nay, nhờ tích lũy vốn, công nghệ và FDI, cơ cấu xuất khẩu đang dịch chuyển mạnh sang điện tử, máy móc và phần mềm. Xem thêm video luyện tập của Jacob Clifford: [Comparative Advantage and Trade](https://www.youtube.com/watch?v=XTEb98PY0XA).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên nhìn thấy Nhật Bản làm được nhiều Áo hơn Việt Nam ($60 > 40$) liền kết luận Nhật Bản nên xuất khẩu cả hai! Hãy luôn tính **chi phí cơ hội** để xác định **lợi thế so sánh**, không bao giờ chỉ nhìn vào lợi thế tuyệt đối.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [International Economics: Theory and Policy (OTL)](https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy) — *Chapter 2, 5 & 6 (Ricardian Model; Heckscher–Ohlin; Economies of Scale)*.\n- Video luyện bài tập: [Comparative Advantage and Trade (Jacob Clifford)](https://www.youtube.com/watch?v=XTEb98PY0XA).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02a_quiz",
      "moduleId": "int_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2A: Lý thuyết Thương mại Quốc tế (6 câu • 10 phút)",
      "summary": "Kiểm tra tính toán chi phí cơ hội, lợi thế so sánh (Ricardo), Heckscher–Ohlin, Krugman và nguyên tắc MFN/NT.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "int_q02a_1",
            "type": "SINGLE_CHOICE",
            "content": "Theo học thuyết **Lợi thế so sánh** của David Ricardo, một quốc gia nên chuyên môn hóa sản xuất và xuất khẩu mặt hàng mà nước đó có:",
            "options": [
              {
                "id": "a",
                "text": "Chi phí cơ hội sản xuất thấp hơn so với đối tác thương mại"
              },
              {
                "id": "b",
                "text": "Giá bán bằng nội tệ cao nhất"
              },
              {
                "id": "c",
                "text": "Năng suất tuyệt đối cao nhất thế giới ở mọi ngành"
              },
              {
                "id": "d",
                "text": "Thuế nhập khẩu cao nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lợi thế so sánh được xác định bằng chi phí cơ hội tương đối thấp hơn."
          },
          {
            "id": "int_q02a_2",
            "type": "SINGLE_CHOICE",
            "content": "Nước A sản xuất được 10 máy tính hoặc 40 tấn gạo; Nước B sản xuất được 6 máy tính hoặc 12 tấn gạo. **Chi phí cơ hội của 1 máy tính** ở nước A và nước B lần lượt là:",
            "options": [
              {
                "id": "a",
                "text": "4 tấn gạo và 2 tấn gạo (B có lợi thế so sánh về máy tính)"
              },
              {
                "id": "b",
                "text": "0.25 tấn gạo và 0.5 tấn gạo (A có lợi thế so sánh về máy tính)"
              },
              {
                "id": "c",
                "text": "40 tấn gạo và 12 tấn gạo"
              },
              {
                "id": "d",
                "text": "Không nước nào có lợi thế so sánh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nước A: $40/10 = 4$ tấn gạo/máy tính; Nước B: $12/6 = 2$ tấn gạo/máy tính → B rẻ hơn về máy tính, A rẻ hơn về gạo."
          },
          {
            "id": "int_q02a_3",
            "type": "SINGLE_CHOICE",
            "content": "Từ câu trên (chi phí cơ hội 1 máy tính là 4 tấn gạo ở A và 2 tấn gạo ở B), **tỷ lệ trao đổi nào giúp cả hai nước cùng có lợi**?",
            "options": [
              {
                "id": "a",
                "text": "1 máy tính đổi 1.5 tấn gạo"
              },
              {
                "id": "b",
                "text": "1 máy tính đổi 3 tấn gạo"
              },
              {
                "id": "c",
                "text": "1 máy tính đổi 5 tấn gạo"
              },
              {
                "id": "d",
                "text": "1 máy tính đổi 6 tấn gạo"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tỷ lệ trao đổi phải nằm giữa 2 chi phí cơ hội: $2 < 3 < 4$ tấn gạo cho 1 máy tính."
          },
          {
            "id": "int_q02a_4",
            "type": "SINGLE_CHOICE",
            "content": "Theo mô hình **Heckscher–Ohlin**, một quốc gia dồi dào lao động tương đối và khan hiếm vốn sẽ có xu hướng:",
            "options": [
              {
                "id": "a",
                "text": "Xuất khẩu hàng thâm dụng vốn và nhập khẩu hàng thâm dụng lao động"
              },
              {
                "id": "b",
                "text": "Xuất khẩu hàng thâm dụng lao động và nhập khẩu hàng thâm dụng vốn"
              },
              {
                "id": "c",
                "text": "Không tham gia thương mại quốc tế"
              },
              {
                "id": "d",
                "text": "Chỉ trao đổi với các nước có cùng mức độ dồi dào lao động"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Định lý H–O khẳng định mỗi nước xuất khẩu hàng sử dụng nhiều yếu tố sản xuất dồi dào tương đối của mình."
          },
          {
            "id": "int_q02a_5",
            "type": "SINGLE_CHOICE",
            "content": "Lý thuyết Thương mại Mới của **Paul Krugman** giải thích hiện tượng **Thương mại nội ngành** (VD: Đức vừa xuất khẩu ô tô sang Pháp vừa nhập khẩu ô tô từ Pháp) chủ yếu nhờ yếu tố nào?",
            "options": [
              {
                "id": "a",
                "text": "Sự khác biệt khí hậu giữa Đức và Pháp"
              },
              {
                "id": "b",
                "text": "Lợi thế kinh tế theo quy mô (Economies of Scale) và nhu cầu đa dạng sản phẩm của người tiêu dùng"
              },
              {
                "id": "c",
                "text": "Chủ nghĩa trọng thương tích trữ vàng"
              },
              {
                "id": "d",
                "text": "Hạn ngạch nhập khẩu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Krugman chỉ ra rằng quy mô sản xuất lớn và sản phẩm dị biệt tạo ra thương mại nội ngành ngay cả giữa các nước tương đồng."
          },
          {
            "id": "int_q02a_6",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc **Tối huệ quốc (MFN — Most-Favoured-Nation)** trong thương mại quốc tế yêu cầu điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Mọi ưu đãi thuế quan dành cho một nước thành viên WTO phải được mở rộng ngay lập tức và vô điều kiện cho các nước thành viên khác (trừ ngoại lệ FTA)"
              },
              {
                "id": "b",
                "text": "Đánh thuế cao nhất lên hàng hóa từ các nước phát triển"
              },
              {
                "id": "c",
                "text": "Bắt buộc mọi nước dùng chung một đồng tiền"
              },
              {
                "id": "d",
                "text": "Ưu tiên tuyệt đối hàng sản xuất trong nước hơn hàng nhập khẩu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "MFN là nguyên tắc không phân biệt đối xử giữa các đối tác thương mại thành viên WTO."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=XGrKx2chuI4",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02b_art",
      "moduleId": "int_m02",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 2 (Phần B): Chính sách Bảo hộ — Thuế quan & Hàng rào Phi thuế quan",
      "summary": "Video Jacob Clifford (Tariffs & Quotas) + Tác động phúc lợi của Thuế quan (DWL), Hạn ngạch, Trợ cấp xuất khẩu, Chống bán phá giá & Hàng rào kỹ thuật (TBT/SPS).",
      "contentText": "> *\"Thuế quan bảo vệ nhà sản xuất trong nước nhưng chuyển gánh nặng chi phí sang người tiêu dùng và tạo ra tổn thất vô ích cho toàn xã hội.\"* — **OpenStax Economics**\n\n## 1. Thuế quan (*Tariffs*) & Tác động Phúc lợi đối với Quốc gia nhỏ\n- **Phân loại thuế quan**:\n  - **Thuế theo tỷ lệ phần trăm (*Ad Valorem Tariff*)**: tính theo % giá trị lô hàng (VD: $15\\%$ giá CIF).\n  - **Thuế tuyệt đối (*Specific Tariff*)**: thu số tiền cố định trên mỗi đơn vị (VD: $$200$/tấn).\n  - **Thuế hỗn hợp (*Compound Tariff*)**: kết hợp cả hai.\n- **Tác động khi Chính phủ đánh thuế nhập khẩu $t$ (nâng giá từ $P_W$ lên $P_W + t$)**:\n  - **Người tiêu dùng**: Thiệt hại nặng (giá tăng, lượng tiêu dùng giảm) $\\Rightarrow \\Delta CS < 0$.\n  - **Nhà sản xuất nội địa**: Hưởng lợi (bán giá cao hơn, sản lượng nội địa tăng) $\\Rightarrow \\Delta PS > 0$.\n  - **Ngân sách Chính phủ**: Thu được thuế $= t \\times Q_{\\text{nhập khẩu sau thuế}}$.\n  - **Tổn thất vô ích (*Deadweight Loss — DWL*)**: Phần mất trắng của xã hội do méo mó sản xuất và tiêu dùng ($\\text{DWL} = \\frac{1}{2} t \\cdot \\Delta Q_S + \\frac{1}{2} t \\cdot \\Delta Q_D$).\n\n## 2. Các Hàng rào Phi thuế quan (*Non-Tariff Barriers — NTBs*)\n| Công cụ phi thuế quan | Cơ chế hoạt động | Lưu ý thực tiễn |\n| :--- | :--- | :--- |\n| **Hạn ngạch nhập khẩu** (*Import Quota*) | Giới hạn trực tiếp số lượng tối đa được nhập | Tăng giá như thuế quan nhưng **Chính phủ không thu thuế** (tô hạn ngạch rơi vào nhà nhập khẩu có giấy phép) |\n| **Trợ cấp xuất khẩu** (*Export Subsidy*) | Hỗ trợ tài chính cho doanh nghiệp xuất khẩu | Dễ bị nước nhập khẩu điều tra áp **thuế đối kháng (*Countervailing Duty*)** |\n| **Thuế chống bán phá giá** (*Anti-Dumping*) | Áp thuế bổ sung khi hàng nhập bán thấp hơn giá trị thông thường gây thiệt hại ngành nội địa | Công cụ phòng vệ thương mại phổ biến nhất tại Mỹ & EU đối với hàng Việt Nam |\n| **Hàng rào kỹ thuật (TBT) & Kiểm dịch (SPS)** | Tiêu chuẩn an toàn thực phẩm, dư lượng kháng sinh, nhãn sinh thái, truy xuất nguồn gốc | Hợp pháp theo WTO nhưng là rào cản khó vượt nhất với nông – thủy sản Việt Nam |\n\n> [!EXAMPLE] Ví dụ tính Thu thuế & Tổn thất Vô ích (DWL) của Thuế quan\n> Giá thế giới của thép là $P_W = 500\\text{ USD/tấn}$. Chính phủ đánh thuế nhập khẩu $t = 100\\text{ USD/tấn}$ làm giá nội địa lên $600\\text{ USD/tấn}$:\n> - Sản lượng nội địa tăng từ $20$ lên $30$ nghìn tấn ($\\Delta Q_S = 10$).\n> - Lượng cầu nội địa giảm từ $80$ xuống $60$ nghìn tấn ($\\Delta Q_D = 20$).\n> - **Lượng nhập khẩu sau thuế**: $60 - 30 = 30$ nghìn tấn $\\Rightarrow$ **Thu ngân sách** $= 100 \\times 30 = 3{,}000$ nghìn USD ($3$ triệu USD).\n> - **Tổn thất vô ích (DWL)**: $\\frac{1}{2}(100 \\times 10) + \\frac{1}{2}(100 \\times 20) = 500 + 1{,}000 = 1{,}500$ nghìn USD ($1.5$ triệu USD).\n\n> [!TIP] Góc nhìn Xuất khẩu Việt Nam\n> Khi thuế quan trong các FTA (EVFTA, CPTPP) dần về **$0\\%$**, rào cản thực sự với doanh nghiệp Việt Nam chuyển sang **Hàng rào phi thuế quan (SPS, TBT, truy xuất nguồn gốc IUU với thủy sản, điều tra chống lẩn tránh thuế tại Mỹ)**. Tra cứu cảnh báo sớm tại [Trung tâm WTO & Hội nhập VCCI](https://trungtamwto.vn/).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Hay nhầm rằng **Thuế quan** và **Hạn ngạch** có tác động hoàn toàn giống nhau lên ngân sách nhà nước. Khác biệt lớn nhất: **Thuế quan** tạo nguồn thu cho ngân sách Chính phủ, còn **Hạn ngạch** (nếu không bán đấu giá giấy phép) chuyển phần lợi nhuận chênh lệch (*Quota Rent*) sang người nắm giấy phép nhập khẩu!\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e) — *Chapter 20 (Globalization and Protectionism)*.\n- Bổ trợ chính sách: [International Economics: Theory and Policy (OTL)](https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy) — *Chapter 7 (Trade Policy Effects)*.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02_fc",
      "moduleId": "int_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Lý thuyết & Chính sách Thương mại (8 thẻ)",
      "summary": "Tổng hợp 8 thẻ cốt lõi của toàn Chương 2: Ricardo, H–O, Krugman, MFN, Thuế quan, Hạn ngạch, Chống bán phá giá và TBT/SPS.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "int_fc02_1",
            "front": "Lợi thế tuyệt đối (Adam Smith) khác Lợi thế so sánh (David Ricardo) ở điểm nào?",
            "back": "Lợi thế tuyệt đối so sánh năng suất trực tiếp (ai làm nhiều hơn); Lợi thế so sánh so sánh chi phí cơ hội (ai hy sinh ít hàng kia hơn)."
          },
          {
            "id": "int_fc02_2",
            "front": "Mô hình Heckscher–Ohlin giải thích thương mại dựa trên yếu tố nào?",
            "back": "Sự khác biệt về mức độ dồi dào tương đối các yếu tố sản xuất (Vốn K, Lao động L) giữa các quốc gia."
          },
          {
            "id": "int_fc02_3",
            "front": "Thuế quan tính theo % giá trị hàng nhập khẩu gọi là gì?",
            "back": "Thuế quan theo giá trị (Ad Valorem Tariff), phân biệt với Thuế tuyệt đối (Specific Tariff — tiền cố định/đơn vị)."
          },
          {
            "id": "int_fc02_4",
            "front": "Ai là người chịu thiệt hại chính khi Chính phủ đánh thuế nhập khẩu?",
            "back": "Người tiêu dùng trong nước (phải mua giá cao hơn, tiêu dùng ít đi) và toàn xã hội (phát sinh Tổn thất vô ích — DWL)."
          },
          {
            "id": "int_fc02_5",
            "front": "Khác biệt lớn nhất giữa Thuế quan và Hạn ngạch nhập khẩu (không đấu giá)?",
            "back": "Thuế quan tạo doanh thu cho ngân sách Chính phủ; Hạn ngạch chuyển phần lợi nhuận chênh lệch (Quota Rent) cho người giữ giấy phép nhập khẩu."
          },
          {
            "id": "int_fc02_6",
            "front": "Bán phá giá (Dumping) trong thương mại quốc tế là gì?",
            "back": "Xuất khẩu hàng hóa với giá thấp hơn giá bán tại thị trường nội địa nước xuất khẩu (hoặc thấp hơn giá thành), gây thiệt hại đáng kể cho ngành sản xuất nước nhập khẩu."
          },
          {
            "id": "int_fc02_7",
            "front": "TBT và SPS là viết tắt của 2 nhóm hàng rào phi thuế quan nào?",
            "back": "TBT = Hàng rào kỹ thuật trong thương mại (Technical Barriers to Trade); SPS = Biện pháp kiểm dịch động thực vật & an toàn thực phẩm (Sanitary and Phytosanitary)."
          },
          {
            "id": "int_fc02_8",
            "front": "Lập luận \"Ngành công nghiệp non trẻ\" (Infant Industry Argument) biện hộ cho điều gì?",
            "back": "Bảo hộ tạm thời một ngành công nghiệp mới ở nước đang phát triển cho đến khi đủ quy mô và năng lực cạnh tranh quốc tế."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02b_quiz",
      "moduleId": "int_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2B: Thuế quan & Hàng rào Phi thuế quan (6 câu • 10 phút)",
      "summary": "Kiểm tra tính toán doanh thu thuế, tổn thất vô ích (DWL), hạn ngạch và các biện pháp phòng vệ thương mại.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "int_q02b_1",
            "type": "SINGLE_CHOICE",
            "content": "Thuế nhập khẩu quy định mức thu cố định **$150 cho mỗi tấn đường** thuộc loại thuế quan nào?",
            "options": [
              {
                "id": "a",
                "text": "Thuế theo giá trị (Ad Valorem)"
              },
              {
                "id": "b",
                "text": "Thuế tuyệt đối (Specific Tariff)"
              },
              {
                "id": "c",
                "text": "Thuế hỗn hợp"
              },
              {
                "id": "d",
                "text": "Hạn ngạch nhập khẩu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thu số tiền cố định trên mỗi đơn vị khối lượng/số lượng là Thuế tuyệt đối (Specific Tariff)."
          },
          {
            "id": "int_q02b_2",
            "type": "SINGLE_CHOICE",
            "content": "Khi một quốc gia nhỏ đánh thuế nhập khẩu $t = 20$ USD/đơn vị, sản lượng nội địa tăng thêm $50$ đơn vị và lượng cầu nội địa giảm đi $70$ đơn vị. **Tổn thất vô ích (DWL)** của xã hội là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "600 USD"
              },
              {
                "id": "b",
                "text": "1.200 USD"
              },
              {
                "id": "c",
                "text": "2.400 USD"
              },
              {
                "id": "d",
                "text": "1.000 USD"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{DWL} = \\frac{1}{2}(20 \\times 50) + \\frac{1}{2}(20 \\times 70) = 500 + 700 = 1{,}200$ USD."
          },
          {
            "id": "int_q02b_3",
            "type": "SINGLE_CHOICE",
            "content": "Biện pháp bảo hộ nào **KHÔNG** tạo ra nguồn thu thuế cho ngân sách Chính phủ (trừ khi tổ chức đấu giá giấy phép)?",
            "options": [
              {
                "id": "a",
                "text": "Thuế nhập khẩu theo giá trị"
              },
              {
                "id": "b",
                "text": "Thuế chống bán phá giá"
              },
              {
                "id": "c",
                "text": "Hạn ngạch nhập khẩu (Import Quota) cấp phát miễn phí"
              },
              {
                "id": "d",
                "text": "Thuế tuyệt đối"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hạn ngạch cấp phát miễn phí chuyển phần tô hạn ngạch (Quota Rent) cho doanh nghiệp giữ giấy phép nhập khẩu."
          },
          {
            "id": "int_q02b_4",
            "type": "SINGLE_CHOICE",
            "content": "Quy định khắt khe của EU về dư lượng thuốc bảo vệ thực vật tối đa đối với trái cây tươi nhập khẩu từ Việt Nam thuộc nhóm rào cản nào?",
            "options": [
              {
                "id": "a",
                "text": "Thuế quan tuyệt đối"
              },
              {
                "id": "b",
                "text": "Biện pháp kiểm dịch động thực vật & an toàn thực phẩm (SPS)"
              },
              {
                "id": "c",
                "text": "Thuế chống trợ cấp"
              },
              {
                "id": "d",
                "text": "Phá giá tiền tệ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Quy định về dư lượng thuốc BVTV, kiểm dịch thực phẩm thuộc nhóm hàng rào phi thuế quan SPS."
          },
          {
            "id": "int_q02b_5",
            "type": "SINGLE_CHOICE",
            "content": "Khi một quốc gia bị chứng minh là đã trợ cấp trái quy định cho hàng xuất khẩu gây thiệt hại cho ngành nội địa nước nhập khẩu, nước nhập khẩu có thể áp dụng biện pháp nào theo WTO?",
            "options": [
              {
                "id": "a",
                "text": "Thuế đối kháng / Chống trợ cấp (Countervailing Duty)"
              },
              {
                "id": "b",
                "text": "Miễn thuế MFN"
              },
              {
                "id": "c",
                "text": "Giảm tỷ lệ dự trữ bắt buộc"
              },
              {
                "id": "d",
                "text": "Hủy bỏ nguyên tắc Đối xử quốc gia"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thuế đối kháng (Countervailing Duty) được áp dụng để triệt tiêu lợi thế không công bằng từ trợ cấp xuất khẩu."
          },
          {
            "id": "int_q02b_6",
            "type": "SINGLE_CHOICE",
            "content": "Khi Chính phủ áp thuế nhập khẩu lên mặt hàng thép, nhóm đối tượng nào trong nước **được hưởng lợi trực tiếp**?",
            "options": [
              {
                "id": "a",
                "text": "Người tiêu dùng mua nhà và ô tô"
              },
              {
                "id": "b",
                "text": "Các nhà sản xuất thép nội địa và ngân sách nhà nước"
              },
              {
                "id": "c",
                "text": "Các doanh nghiệp xây dựng sử dụng thép làm đầu vào"
              },
              {
                "id": "d",
                "text": "Các nhà xuất khẩu thép nước ngoài"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhà sản xuất thép nội địa bán được giá cao hơn và tăng sản lượng; Chính phủ có thêm nguồn thu thuế."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=QI8zEyplFn4",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i03_art",
      "moduleId": "int_m03",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 3: Đầu tư Quốc tế & Di chuyển Lao động Quốc tế",
      "summary": "Video FDI Explained + Mô hình OLI (Dunning), So sánh FDI vs FPI vs ODA, Tác động tích cực/tiêu cực của ĐTQT và Di chuyển Lao động Quốc tế.",
      "contentText": "> *\"FDI không chỉ mang theo dòng vốn tài chính, mà còn mang theo công nghệ, kỹ năng quản trị và tấm vé gia nhập chuỗi cung ứng toàn cầu.\"* — **John H. Dunning**\n\n## 1. Lý thuyết Chiết trung OLI của John Dunning về Đầu tư Trực tiếp Nước ngoài (FDI)\nMột tập đoàn đa quốc gia (*MNE*) chỉ thực hiện **FDI** khi hội tụ đủ 3 lợi thế (**OLI**):\n- **O — Ownership (*Lợi thế sở hữu*)**: Sở hữu công nghệ lõi, thương hiệu mạnh, bằng sáng chế hoặc năng lực quản trị vượt trội.\n- **L — Location (*Lợi thế địa điểm*)**: Nước tiếp nhận có nhân công cạnh tranh, thị trường lớn, vị trí địa lý thuận lợi, hạ tầng và ưu đãi thuế/FTA.\n- **I — Internalization (*Lợi thế nội bộ hóa*)**: Tự mở công ty con để kiểm soát chất lượng và bảo vệ bí quyết công nghệ hiệu quả hơn so với bán bản quyền (*Licensing*).\n\n## 2. Phân biệt các Hình thức Đầu tư Quốc tế (FDI, FPI, ODA)\n| Tiêu chí | FDI (*Đầu tư trực tiếp*) | FPI (*Đầu tư gián tiếp*) | ODA (*Hỗ trợ phát triển chính thức*) |\n| :--- | :--- | :--- | :--- |\n| Chủ thể đầu tư | Doanh nghiệp, tập đoàn đa quốc gia (tư nhân) | Quỹ đầu tư, nhà đầu tư tài chính | Chính phủ, tổ chức quốc tế (WB, ADB, JICA) |\n| Quyền quản trị | **Trực tiếp quản lý, điều hành** (thường sở hữu $\\ge 10\\%$ vốn có quyền biểu quyết) | **Không trực tiếp quản lý** (mua cổ phiếu, trái phiếu) | Thực hiện qua dự án công, hạ tầng, an sinh |\n| Tính ổn định | Dài hạn, gắn với nhà máy/tài sản cố định (khó rút vốn đột ngột) | Ngắn/trung hạn, **thanh khoản cao** (dễ đảo chiều dòng vốn nóng) | Dài hạn, lãi suất ưu đãi hoặc viện trợ không hoàn lại |\n\n## 3. Tác động của Đầu tư Quốc tế & Di chuyển Lao động Quốc tế\n- **Tác động tích cực của FDI**: Bổ sung vốn đầu tư phát triển, tạo hàng triệu việc làm, thúc đẩy xuất khẩu và chuyển giao công nghệ.\n- **Thách thức của FDI**: Nguy cơ **chuyển giá (*Transfer Pricing*)** trốn thuế, ô nhiễm môi trường, phụ thuộc vào khu vực FDI và chèn lấn doanh nghiệp nội địa yếu.\n- **Di chuyển lao động quốc tế (*International Labor Migration*)**: Xuất phát từ chênh lệch tiền lương thực và cơ hội nghề nghiệp. Tạo ra dòng **Kiều hối (*Remittances*)** lớn cho nước xuất khẩu lao động, nhưng đồng thời đặt ra bài toán **Chảy máu chất xám (*Brain Drain*)** — cần chuyển hóa thành **Tuần hoàn chất xám (*Brain Gain / Circulation*)**.\n\n> [!EXAMPLE] Phân tích Dự án FDI tại Việt Nam theo Khung OLI (Samsung Electronics)\n> - **O**: Công nghệ bán dẫn, màn hình và thương hiệu toàn cầu của Samsung.\n> - **L**: Việt Nam có lực lượng lao động trẻ, chi phí hợp lý, ổn định chính trị, ưu đãi thuế và mạng lưới 16+ FTA xuất khẩu sang Mỹ/EU.\n> - **I**: Samsung tự xây nhà máy 100% vốn tại Bắc Ninh, Thái Nguyên, TP.HCM để bảo mật quy trình công nghệ cao thay vì thuê ngoài hoàn toàn.\n\n> [!TIP] Góc nhìn Việt Nam & Chất lượng dòng vốn FDI\n> Việt Nam đang chuyển từ chiến lược *\"thu hút FDI bằng mọi giá\"* sang **thu hút FDI chọn lọc chất lượng cao** (bán dẫn, AI, năng lượng tái tạo, R&D), gắn với mục tiêu nâng tỷ lệ nội địa hóa để doanh nghiệp Việt tham gia sâu hơn vào chuỗi cung ứng của các tập đoàn đa quốc gia. Xem thêm góc nhìn từ World Bank: [Shifting Shores: FDI Relocations](https://www.youtube.com/watch?v=VLSW9Ihs_ok).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Hay nhầm giữa **FDI** và **FPI**: Nếu một quỹ ngoại mua $3\\%$ cổ phiếu của Vinamilk trên sàn HOSE để ăn cổ tức/chênh lệch giá thì đó là **FPI** (gián tiếp); chỉ khi nhà đầu tư nước ngoài nắm tỷ lệ chi phối/tham gia trực tiếp điều hành (chuẩn IMF $\\ge 10\\%$ quyền biểu quyết hoặc lập công ty con/liên doanh) mới là **FDI**.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [International Economics: Theory and Policy (OTL)](https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy) — *International Factor Movements*.\n- Video chuyên sâu: [Shifting Shores: FDI Relocations and Political Risk (World Bank)](https://www.youtube.com/watch?v=VLSW9Ihs_ok).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i03_fc",
      "moduleId": "int_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Đầu tư & Lao động Quốc tế (6 thẻ)",
      "summary": "Khắc sâu mô hình OLI, phân biệt FDI/FPI/ODA, Chuyển giá, Kiều hối và Chảy máu chất xám.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "int_fc03_1",
            "front": "3 yếu tố O–L–I trong Lý thuyết chiết trung của John Dunning là gì?",
            "back": "O = Ownership (Lợi thế sở hữu công nghệ/thương hiệu), L = Location (Lợi thế địa điểm nước tiếp nhận), I = Internalization (Lợi thế tự vận hành nội bộ)."
          },
          {
            "id": "int_fc03_2",
            "front": "Điểm khác biệt cốt lõi giữa FDI và FPI?",
            "back": "Nhà đầu tư FDI tham gia trực tiếp quản lý, điều hành doanh nghiệp (thường ≥ 10% vốn biểu quyết, dài hạn); nhà đầu tư FPI chỉ mua chứng khoán tìm lợi nhuận tài chính, không trực tiếp quản trị."
          },
          {
            "id": "int_fc03_3",
            "front": "FDI \"Đầu tư mới\" (Greenfield) khác FDI \"Mua bán & Sáp nhập\" (M&A) ở đâu?",
            "back": "Greenfield là xây dựng nhà máy, cơ sở sản xuất mới hoàn toàn từ đầu; M&A là mua lại hoặc sáp nhập doanh nghiệp đã có sẵn tại nước tiếp nhận."
          },
          {
            "id": "int_fc03_4",
            "front": "Hành vi \"Chuyển giá\" (Transfer Pricing) của một số doanh nghiệp FDI gây tác hại gì?",
            "back": "Nâng khống giá nguyên liệu mua từ công ty mẹ/hạ giá xuất khẩu để báo lỗ giả tại nước tiếp nhận, làm thất thu thuế thu nhập doanh nghiệp."
          },
          {
            "id": "int_fc03_5",
            "front": "ODA (Official Development Assistance) có đặc trưng gì?",
            "back": "Nguồn vốn hỗ trợ phát triển chính thức từ chính phủ/tổ chức quốc tế dành cho nước đang phát triển, gồm viện trợ không hoàn lại hoặc vay ưu đãi lãi suất thấp, thời hạn dài."
          },
          {
            "id": "int_fc03_6",
            "front": "Hiện tượng \"Chảy máu chất xám\" (Brain Drain) là gì?",
            "back": "Sự di cư của nguồn nhân lực trình độ cao (kỹ sư, bác sĩ, nhà khoa học) từ nước đang phát triển sang nước phát triển tìm thu nhập và môi trường tốt hơn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i03_quiz",
      "moduleId": "int_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Đầu tư Quốc tế & Di chuyển Lao động (6 câu • 10 phút)",
      "summary": "Kiểm tra mô hình OLI, phân biệt FDI/FPI/ODA, chuyển giá và tác động di chuyển lao động quốc tế.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "int_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Một quỹ đầu tư của Mỹ mua 2% cổ phiếu của một ngân hàng Việt Nam trên sàn chứng khoán HOSE mà không tham gia hội đồng quản trị. Đây là hình thức đầu tư nào?",
            "options": [
              {
                "id": "a",
                "text": "Đầu tư trực tiếp nước ngoài (FDI)"
              },
              {
                "id": "b",
                "text": "Đầu tư gián tiếp nước ngoài (FPI)"
              },
              {
                "id": "c",
                "text": "Hỗ trợ phát triển chính thức (ODA)"
              },
              {
                "id": "d",
                "text": "Tín dụng thương mại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mua tỷ lệ nhỏ cổ phiếu trên sàn chứng khoán không tham gia điều hành là Đầu tư gián tiếp (FPI)."
          },
          {
            "id": "int_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình **OLI** của Dunning, việc Việt Nam có chi phí nhân công cạnh tranh, vị trí cửa ngõ ASEAN và nhiều hiệp định FTA thuộc lợi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Lợi thế sở hữu (Ownership — O)"
              },
              {
                "id": "b",
                "text": "Lợi thế địa điểm (Location — L)"
              },
              {
                "id": "c",
                "text": "Lợi thế nội bộ hóa (Internalization — I)"
              },
              {
                "id": "d",
                "text": "Lợi thế tuyệt đối tuyệt đối"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các đặc điểm hấp dẫn của quốc gia tiếp nhận vốn thuộc Lợi thế địa điểm (Location)."
          },
          {
            "id": "int_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Tập đoàn Intel xây dựng mới hoàn toàn nhà máy lắp ráp và kiểm định chip tại Khu Công nghệ cao TP.HCM. Đây là hình thức FDI nào?",
            "options": [
              {
                "id": "a",
                "text": "FDI theo hình thức Đầu tư mới (Greenfield Investment)"
              },
              {
                "id": "b",
                "text": "FDI theo hình thức Mua bán & Sáp nhập (M&A)"
              },
              {
                "id": "c",
                "text": "Đầu tư gián tiếp FPI"
              },
              {
                "id": "d",
                "text": "Viện trợ không hoàn lại ODA"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Xây dựng mới cơ sở vật chất, nhà máy từ đầu là Greenfield Investment."
          },
          {
            "id": "int_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Rủi ro vĩ mô nào thường gắn với dòng vốn **FPI** nhiều hơn so với **FDI**?",
            "options": [
              {
                "id": "a",
                "text": "Tính thanh khoản cao nên dễ rút vốn ồ ạt (đảo chiều dòng vốn nóng) khi thị trường tài chính biến động"
              },
              {
                "id": "b",
                "text": "Gây ô nhiễm môi trường từ nhà máy sản xuất"
              },
              {
                "id": "c",
                "text": "Mất nhiều năm xây dựng cơ sở hạ tầng"
              },
              {
                "id": "d",
                "text": "Không thể giao dịch trên sàn chứng khoán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "FPI đầu tư vào cổ phiếu/trái phiếu nên có thể bán tháo rút vốn rất nhanh gây bất ổn tỷ giá và thị trường chứng khoán."
          },
          {
            "id": "int_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Khoản tiền mà người lao động Việt Nam làm việc ở Nhật Bản, Hàn Quốc, Mỹ gửi về cho gia đình trong nước gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Vốn ODA"
              },
              {
                "id": "b",
                "text": "Kiều hối (Remittances)"
              },
              {
                "id": "c",
                "text": "Thuế quan đối kháng"
              },
              {
                "id": "d",
                "text": "Tô hạn ngạch"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Kiều hối (Remittances) là nguồn ngoại tệ quan trọng đóng góp vào cán cân thanh toán và tiêu dùng nội địa."
          },
          {
            "id": "int_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi một công ty con FDI tại Việt Nam liên tục báo lỗ nhiều năm dù doanh thu tăng mạnh nhờ mua nguyên liệu giá cao bất thường từ công ty mẹ ở nước thuế suất thấp là dấu hiệu của:",
            "options": [
              {
                "id": "a",
                "text": "Chuyển giao công nghệ"
              },
              {
                "id": "b",
                "text": "Chuyển giá (Transfer Pricing) nhằm né thuế thu nhập doanh nghiệp"
              },
              {
                "id": "c",
                "text": "Lợi thế kinh tế theo quy mô"
              },
              {
                "id": "d",
                "text": "Bán phá giá ngược"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Định giá giao dịch nội bộ bất thường để dịch chuyển lợi nhuận sang thiên đường thuế là hành vi Chuyển giá."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i03_assign",
      "moduleId": "int_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Giữa kỳ — Thuyết trình Nhóm (20%): Phân tích FDI hoặc Xuất khẩu Ngành hàng Việt Nam",
      "summary": "Nộp link Slide thuyết trình (Google Slides / Canva) chấm theo đúng Rubric RUB018b của Đề cương 000838.",
      "contentText": "## Yêu cầu Bài tập Thuyết trình Giữa kỳ (20% Tổng điểm)\n- **Chủ đề**: Chọn 1 tập đoàn FDI lớn tại Việt Nam (VD: Samsung, Intel, Lego, Foxconn, Toyota...) **HOẶC** 1 ngành hàng xuất khẩu chủ lực của Việt Nam.\n- **Nội dung bắt buộc**:\n  1. Phân tích động cơ và lợi thế theo khung **OLI** (nếu là FDI) hoặc **Lợi thế so sánh & Rào cản TBT/SPS** (nếu là xuất khẩu).\n  2. Số liệu cập nhật (kim ngạch, vốn đăng ký/thực hiện, tỷ lệ nội địa hóa, tác động việc làm).\n  3. Đánh giá thách thức và đề xuất giải pháp nâng cao giá trị gia tăng cho doanh nghiệp Việt Nam.\n- **Hình thức nộp**: Dán link Google Slides / Canva (chế độ công khai xem).",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trình bày thuyết trình (Font chữ, màu sắc, kết cấu logic, bảng biểu)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Slide rõ ràng, biểu đồ số liệu thương mại/FDI trực quan."
          },
          {
            "criterion": "Nội dung trình bày (Số liệu cập nhật, nhận định riêng, đề xuất giải pháp)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Vận dụng chuẩn lý thuyết KTQT và số liệu thực tế cập nhật."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật (PowerPoint/Canva, bản đồ chuỗi cung ứng, hình ảnh)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Phối hợp hiệu quả các công cụ trực quan minh họa."
          },
          {
            "criterion": "Kỹ năng thuyết trình & Tương tác (Rành mạch, trả lời phản biện, phối hợp nhóm)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Trình bày thuyết phục, phân bổ thời gian tốt, trả lời phản biện sắc bén."
          },
          {
            "criterion": "Thời gian trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đảm bảo đúng thời lượng quy định."
          }
        ]
      },
      "estimatedMinutes": 45,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=kMZaveUc2I0",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i04_art",
      "moduleId": "int_m04",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 4: Liên kết Kinh tế Quốc tế (WTO, ASEAN, EU, CPTPP)",
      "summary": "Video Economic Integration + 5 cấp độ liên kết kinh tế, Tạo lập & Chuyển hướng thương mại, Tổ chức WTO và bài học hội nhập ASEAN, EU, CPTPP của Việt Nam.",
      "contentText": "> *\"Liên kết kinh tế khu vực là con dao hai lưỡi: nó tạo lập thương mại mới giữa các thành viên, nhưng cũng có thể làm chuyển hướng thương mại khỏi nhà cung cấp hiệu quả hơn ngoài khối.\"* — **Jacob Viner (1950)**\n\n## 1. Năm Cấp độ Liên kết Kinh tế Quốc tế (từ thấp đến cao)\n| Cấp độ | Tên gọi | Đặc điểm cốt lõi | Ví dụ tiêu biểu |\n| :---: | :--- | :--- | :--- |\n| **1** | **Khu vực Mậu dịch Tự do (FTA)** | Xóa bỏ thuế quan nội khối; mỗi nước giữ biểu thuế riêng với nước ngoài khối (cần **Quy tắc xuất xứ C/O**) | AFTA (ASEAN), CPTPP, EVFTA, USMCA |\n| **2** | **Liên minh Thuế quan (Customs Union)** | FTA + **Biểu thuế quan chung (CET)** đối với nước ngoài khối | Mercosur, SACU |\n| **3** | **Thị trường Chung (Common Market)** | Liên minh thuế quan + **Tự do di chuyển Vốn và Lao động** | Khu vực Kinh tế châu Âu (EEA) |\n| **4** | **Liên minh Kinh tế & Tiền tệ (EMU)** | Thị trường chung + **Hài hòa chính sách kinh tế, dùng chung đồng tiền & NHTW chung** | Khu vực đồng Euro (**Eurozone — EU**) |\n| **5** | **Liên minh Toàn diện (Complete Integration)** | Thống nhất cả chính sách tài khóa, tiền tệ và thể chế siêu quốc gia | Mục tiêu dài hạn của hội nhập sâu |\n\n## 2. Hiệu ứng Tĩnh của Liên kết Kinh tế (Jacob Viner)\n- **Tạo lập thương mại (*Trade Creation*)**: Hàng hóa sản xuất chi phí cao trong nước được thay thế bằng hàng nhập khẩu chi phí thấp hơn từ thành viên trong khối $\\Rightarrow$ **Tăng phúc lợi**.\n- **Chuyển hướng thương mại (*Trade Diversion*)**: Hàng nhập khẩu chi phí thấp từ nước ngoài khối bị thay thế bằng hàng chi phí cao hơn từ nước thành viên trong khối (do được hưởng thuế $0\\%$) $\\Rightarrow$ **Giảm hiệu quả phân bổ**.\n\n## 3. Các Tổ chức & Liên kết Kinh tế Quốc tế Điển hình\n- **WTO (*World Trade Organization*, 1995)**: Hơn 160 thành viên, quản trị thương mại đa phương theo các nguyên tắc MFN, NT, Minh bạch và Cơ chế giải quyết tranh chấp. Việt Nam gia nhập WTO năm **2007** (thành viên thứ 150).\n- **ASEAN & Cộng đồng Kinh tế ASEAN (AEC, 2015)**: Thị trường và cơ sở sản xuất thống nhất của khu vực Đông Nam Á; hạt nhân của hiệp định **RCEP** (khối thương mại lớn nhất thế giới về quy mô dân số & GDP).\n- **Liên minh châu Âu (EU)**: Mô hình liên kết sâu nhất thế giới (27 nước, thị trường chung & đồng Euro); đối tác ký **EVFTA** (hiệu lực 8/2020) với Việt Nam.\n- **CPTPP**: Hiệp định FTA thế hệ mới tiêu chuẩn cao gồm 12 thành viên (bao gồm Việt Nam, Nhật Bản, Canada, Úc, Anh...), cam kết mạnh về thương mại số, sở hữu trí tuệ, doanh nghiệp nhà nước và môi trường.\n\n> [!EXAMPLE] Phân biệt nhanh FTA và Liên minh Thuế quan (Customs Union)\n> - Trong **FTA** (như CPTPP): Việt Nam và Nhật Bản xóa thuế cho nhau, nhưng Việt Nam vẫn tự quyết thuế nhập khẩu ô tô từ Mỹ khác với Nhật Bản $\\Rightarrow$ bắt buộc kiểm tra **Giấy chứng nhận xuất xứ (C/O)** để tránh hàng nước thứ ba \"mượn đường\".\n> - Trong **Liên minh Thuế quan** (như EU): Tất cả thành viên áp dụng **cùng một biểu thuế quan chung (CET)** với hàng nhập từ Mỹ, nên hàng hóa sau khi vào 1 nước EU có thể lưu thông tự do khắp khối.\n\n> [!TIP] Góc nhìn Thực tiễn Doanh nghiệp Việt Nam\n> Để hưởng thuế suất ưu đãi $0\\%$ trong EVFTA/CPTPP, doanh nghiệp Việt Nam phải đáp ứng **Quy tắc xuất xứ (*Rules of Origin*)** (VD: nguyên tắc *\"từ vải trở đi\"* trong EVFTA cho ngành dệt may). Xem thêm video so sánh ngắn: [Free Trade Areas vs. Customs Unions (tutor2u)](https://www.youtube.com/watch?v=K_zJ2henMhI).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Hay nhầm thứ tự giữa **Liên minh Thuế quan (Customs Union)** và **Thị trường Chung (Common Market)**: Nhớ rằng *Liên minh Thuế quan* chỉ mới thống nhất biểu thuế chung cho **hàng hóa**, còn *Thị trường Chung* tiến thêm 1 bậc khi cho phép tự do di chuyển cả **Vốn và Lao động**.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Tổ chức Thương mại Thế giới: [World Trade Organization (WTO)](https://www.wto.org/).\n- Cổng thông tin EU: [European Union Official Portal](https://european-union.europa.eu/index_en).\n- Tra cứu FTA Việt Nam: [Trung tâm WTO & Hội nhập (VCCI)](https://trungtamwto.vn/).\n- Video bổ trợ: [Free Trade Areas vs. Customs Unions (tutor2u)](https://www.youtube.com/watch?v=K_zJ2henMhI).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i04_fc",
      "moduleId": "int_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Liên kết Kinh tế Quốc tế (6 thẻ)",
      "summary": "Ghi nhớ 5 cấp độ liên kết, Trade Creation vs Trade Diversion, WTO, AEC, EU và CPTPP.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "int_fc04_1",
            "front": "Thứ tự 5 cấp độ Liên kết kinh tế quốc tế từ thấp đến cao?",
            "back": "1. Khu vực Mậu dịch Tự do (FTA) → 2. Liên minh Thuế quan → 3. Thị trường Chung → 4. Liên minh Kinh tế & Tiền tệ → 5. Liên minh Toàn diện."
          },
          {
            "id": "int_fc04_2",
            "front": "Khác biệt giữa Khu vực Mậu dịch Tự do (FTA) và Liên minh Thuế quan (Customs Union)?",
            "back": "Liên minh Thuế quan có thêm Biểu thuế quan chung (CET) với các nước ngoài khối; FTA thì mỗi thành viên tự giữ biểu thuế riêng với nước ngoài khối."
          },
          {
            "id": "int_fc04_3",
            "front": "Tại sao FTA bắt buộc phải có Quy tắc Xuất xứ (Rules of Origin — C/O)?",
            "back": "Để ngăn hàng hóa từ nước ngoài khối nhập qua nước thành viên có thuế thấp rồi trung chuyển hưởng thuế 0% sang nước thành viên khác (chệch hướng thương mại)."
          },
          {
            "id": "int_fc04_4",
            "front": "Phân biệt Tạo lập thương mại (Trade Creation) và Chuyển hướng thương mại (Trade Diversion)?",
            "back": "Trade Creation: thay hàng nội địa đắt bằng hàng trong khối rẻ hơn (tăng phúc lợi). Trade Diversion: thay hàng ngoài khối rẻ bằng hàng trong khối đắt hơn do ưu đãi thuế."
          },
          {
            "id": "int_fc04_5",
            "front": "Việt Nam chính thức trở thành thành viên thứ 150 của WTO vào năm nào?",
            "back": "Năm 2007 (chính thức từ ngày 11/01/2007)."
          },
          {
            "id": "int_fc04_6",
            "front": "Điểm mới của các FTA thế hệ mới (CPTPP, EVFTA) so với FTA truyền thống?",
            "back": "Không chỉ cắt giảm thuế hàng hóa mà còn mở cửa dịch vụ, đầu tư, mua sắm công, sở hữu trí tuệ, thương mại số, lao động và phát triển bền vững."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i04_assign",
      "moduleId": "int_m04",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Nhóm 2 (Làm việc nhóm 10%): Hồ sơ So sánh WTO, ASEAN, EU & CPTPP cho Doanh nghiệp Việt Nam",
      "summary": "Nộp link Báo cáo nhóm (Google Docs / PDF) chấm theo đúng Rubric Làm việc nhóm RUB011 của Đề cương 000838.",
      "contentText": "## Yêu cầu Bài tập Nhóm 2 (Rubric Làm việc nhóm — RUB011)\n- **Nhiệm vụ**: Lập bảng so sánh hệ thống 4 cơ chế hội nhập **WTO**, **ASEAN (AEC)**, **EU (EVFTA)** và **CPTPP** theo các tiêu chí: *Cấp độ liên kết, Quy mô thị trường, Cam kết cắt giảm thuế, Quy tắc xuất xứ (C/O) và Khuyến nghị hành động cho 1 doanh nghiệp SME Việt Nam*.\n- **Yêu cầu minh chứng làm việc nhóm**: Đính kèm bảng phân công nhiệm vụ và đóng góp của từng thành viên.\n- **Hình thức nộp**: Dán link Google Docs / PDF (chế độ công khai xem).",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (Chủ động khơi gợi vấn đề và dẫn dắt thảo luận nhóm)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tham gia đầy đủ, tích cực phối hợp đúng tiến độ."
          },
          {
            "criterion": "Kỹ năng thảo luận (Phân tích, đánh giá sắc bén các cơ chế hội nhập)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "So sánh rõ ràng, có chiều sâu học thuật và dẫn chứng thực tế."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến (Sáng tạo, đề xuất giải pháp phù hợp cho DN Việt Nam)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Đề xuất thiết thực giúp doanh nghiệp tận dụng ưu đãi C/O và vượt rào cản."
          }
        ]
      },
      "estimatedMinutes": 40,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i04_final_quiz",
      "moduleId": "int_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (12 câu bao phủ 4 Chương • 20 phút • 60%)",
      "summary": "Phòng thi tính giờ tổng hợp kiến thức toàn khóa Kinh tế Quốc tế 000838 (CLO1–CLO6).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "int_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Chỉ tiêu **Độ mở thương mại** được xác định bằng công thức nào?",
            "options": [
              {
                "id": "a",
                "text": "$(X - M) / \\text{GDP} \\times 100\\%$"
              },
              {
                "id": "b",
                "text": "$(X + M) / \\text{GDP} \\times 100\\%$"
              },
              {
                "id": "c",
                "text": "$P_X / P_M \\times 100$"
              },
              {
                "id": "d",
                "text": "$\\text{FDI} / \\text{GDP} \\times 100\\%$"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Độ mở thương mại đo tổng kim ngạch xuất nhập khẩu trên GDP: $(X + M) / \\text{GDP} \\times 100\\%$."
          },
          {
            "id": "int_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Theo lý thuyết **Lợi thế so sánh (David Ricardo)**, ngay cả khi nước A kém hiệu quả hơn nước B ở cả 2 sản phẩm, hai nước vẫn có lợi khi giao thương nếu:",
            "options": [
              {
                "id": "a",
                "text": "Chi phí cơ hội sản xuất giữa hai nước là khác nhau"
              },
              {
                "id": "b",
                "text": "Hai nước có chi phí cơ hội hoàn toàn giống hệt nhau"
              },
              {
                "id": "c",
                "text": "Hai nước áp dụng thuế quan 100%"
              },
              {
                "id": "d",
                "text": "Cả hai nước cùng xuất khẩu một mặt hàng duy nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chỉ cần tồn tại sự khác biệt về chi phí cơ hội, mỗi nước đều có lợi thế so sánh ở một mặt hàng."
          },
          {
            "id": "int_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Lý thuyết **Heckscher–Ohlin** dự đoán nước dồi dào vốn (K) và khan hiếm lao động (L) sẽ xuất khẩu nhóm hàng nào?",
            "options": [
              {
                "id": "a",
                "text": "Hàng thâm dụng lao động phổ thông"
              },
              {
                "id": "b",
                "text": "Hàng thâm dụng vốn (máy móc, thiết bị công nghệ cao)"
              },
              {
                "id": "c",
                "text": "Chỉ xuất khẩu nông sản thô"
              },
              {
                "id": "d",
                "text": "Không có lợi thế xuất khẩu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Theo H–O, quốc gia xuất khẩu mặt hàng sử dụng nhiều yếu tố sản xuất dồi dào tương đối của mình."
          },
          {
            "id": "int_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc **Đối xử Quốc gia (NT — National Treatment)** của WTO có nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hàng nhập khẩu sau khi hoàn thành thủ tục hải quan/nộp thuế phải được đối xử bình đẳng với hàng nội địa về thuế nội địa và quy định phân phối"
              },
              {
                "id": "b",
                "text": "Miễn 100% thuế nhập khẩu cho mọi quốc gia"
              },
              {
                "id": "c",
                "text": "Ưu tiên trợ cấp riêng cho doanh nghiệp nhà nước"
              },
              {
                "id": "d",
                "text": "Cấm doanh nghiệp nước ngoài đầu tư vào trong nước"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "NT cấm phân biệt đối xử giữa hàng nhập khẩu (đã qua biên giới) và hàng sản xuất trong nước."
          },
          {
            "id": "int_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Khi một quốc gia nhỏ đánh thuế nhập khẩu $t = 50$ USD/tấn làm lượng nhập khẩu còn lại là $40{,}000$ tấn, doanh thu thuế quan của Chính phủ là:",
            "options": [
              {
                "id": "a",
                "text": "500.000 USD"
              },
              {
                "id": "b",
                "text": "1.000.000 USD"
              },
              {
                "id": "c",
                "text": "2.000.000 USD"
              },
              {
                "id": "d",
                "text": "4.000.000 USD"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Doanh thu thuế $= t \\times Q_{\\text{nhập khẩu}} = 50 \\times 40{,}000 = 2{,}000{,}000$ USD."
          },
          {
            "id": "int_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Hàng rào nào sau đây thuộc nhóm **Hàng rào phi thuế quan (NTBs)**?",
            "options": [
              {
                "id": "a",
                "text": "Thuế nhập khẩu theo giá trị 10%"
              },
              {
                "id": "b",
                "text": "Thuế tuyệt đối 100 USD/tấn"
              },
              {
                "id": "c",
                "text": "Hạn ngạch nhập khẩu, tiêu chuẩn kỹ thuật (TBT) và kiểm dịch (SPS)"
              },
              {
                "id": "d",
                "text": "Thuế xuất khẩu tài nguyên"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hạn ngạch, TBT và SPS đều là các rào cản phi thuế quan."
          },
          {
            "id": "int_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình **OLI** của Dunning, yếu tố **I (Internalization)** giải thích tại sao doanh nghiệp chọn:",
            "options": [
              {
                "id": "a",
                "text": "Tự mở công ty con ở nước ngoài để trực tiếp kiểm soát công nghệ và vận hành thay vì bán bản quyền (Licensing)"
              },
              {
                "id": "b",
                "text": "Chỉ mua trái phiếu chính phủ nước ngoài"
              },
              {
                "id": "c",
                "text": "Ngừng xuất khẩu ra thị trường quốc tế"
              },
              {
                "id": "d",
                "text": "Chỉ vay vốn ODA"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Internalization lý giải lợi ích của việc nội bộ hóa hoạt động qua FDI nhằm bảo vệ bí quyết và giảm chi phí giao dịch."
          },
          {
            "id": "int_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Đặc trưng phân biệt **FDI** với **FPI** là gì?",
            "options": [
              {
                "id": "a",
                "text": "FDI có quyền tham gia trực tiếp quản lý, điều hành doanh nghiệp và gắn bó dài hạn"
              },
              {
                "id": "b",
                "text": "FDI chỉ do Chính phủ tài trợ không hoàn lại"
              },
              {
                "id": "c",
                "text": "FPI luôn đi kèm xây dựng nhà máy sản xuất"
              },
              {
                "id": "d",
                "text": "FPI không thể mua bán trên thị trường chứng khoán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "FDI gắn với quyền kiểm soát/quản trị trực tiếp và đầu tư dài hạn."
          },
          {
            "id": "int_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Cấp độ liên kết kinh tế nào có **tự do di chuyển hàng hóa, biểu thuế quan chung với bên ngoài VÀ tự do di chuyển Vốn, Lao động** (nhưng chưa nhất thiết dùng chung đồng tiền)?",
            "options": [
              {
                "id": "a",
                "text": "Khu vực Mậu dịch Tự do (FTA)"
              },
              {
                "id": "b",
                "text": "Liên minh Thuế quan (Customs Union)"
              },
              {
                "id": "c",
                "text": "Thị trường Chung (Common Market)"
              },
              {
                "id": "d",
                "text": "Liên minh Toàn diện"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thị trường Chung (Common Market) mở rộng từ Liên minh Thuế quan bằng cách cho tự do di chuyển yếu tố sản xuất (Vốn & Lao động)."
          },
          {
            "id": "int_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Khu vực đồng Euro (**Eurozone**) thuộc cấp độ liên kết kinh tế nào?",
            "options": [
              {
                "id": "a",
                "text": "Khu vực Mậu dịch Tự do (FTA)"
              },
              {
                "id": "b",
                "text": "Liên minh Thuế quan"
              },
              {
                "id": "c",
                "text": "Liên minh Kinh tế và Tiền tệ (Economic & Monetary Union)"
              },
              {
                "id": "d",
                "text": "Thỏa thuận thương mại ưu đãi (PTA)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Eurozone có thị trường chung, đồng tiền chung Euro và Ngân hàng Trung ương châu Âu (ECB) → Liên minh Kinh tế & Tiền tệ."
          },
          {
            "id": "int_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Khi Việt Nam tham gia một FTA làm thay thế hàng nhập khẩu giá rẻ từ nước ngoài khối bằng hàng đắt hơn từ nước thành viên trong khối (chỉ vì nước thành viên được miễn thuế), hiện tượng đó gọi là:",
            "options": [
              {
                "id": "a",
                "text": "Tạo lập thương mại (Trade Creation)"
              },
              {
                "id": "b",
                "text": "Chuyển hướng thương mại (Trade Diversion)"
              },
              {
                "id": "c",
                "text": "Lợi thế kinh tế theo quy mô"
              },
              {
                "id": "d",
                "text": "Tuần hoàn chất xám"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trade Diversion xảy ra khi ưu đãi thuế làm chuyển nguồn nhập khẩu từ nước hiệu quả hơn (ngoài khối) sang nước kém hiệu quả hơn (trong khối)."
          },
          {
            "id": "int_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Điều kiện cốt lõi để hàng xuất khẩu của doanh nghiệp Việt Nam được hưởng thuế suất ưu đãi $0\\%$ trong **EVFTA** hoặc **CPTPP** là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đáp ứng Quy tắc Xuất xứ (Rules of Origin) và có Chứng nhận xuất xứ (C/O) hợp lệ theo hiệp định"
              },
              {
                "id": "b",
                "text": "Chỉ cần có trụ sở đặt tại Việt Nam, nguyên liệu nhập từ đâu cũng được"
              },
              {
                "id": "c",
                "text": "Bán hàng với giá thấp hơn giá thành"
              },
              {
                "id": "d",
                "text": "Không cần tuân thủ tiêu chuẩn TBT/SPS của thị trường nhập khẩu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mọi FTA đều yêu cầu hàng hóa thỏa mãn Quy tắc xuất xứ (C/O) để được hưởng thuế suất ưu đãi."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 3
    }
  ],
  "announcements": [
    {
      "id": "int_ann_welcome",
      "classId": "public_lms_intecon_000838",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Kinh tế Quốc tế (000838)!",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.1 (3 Tín chỉ • 4 Chương • Đề cương 000838), tích hợp 5 video YouTube học thuật (CrashCourse, MRU, Jacob Clifford, GlobalHub, Revision Village), giáo trình Mở Open Textbook Library & Cổng WTO/VCCI, 26 Flashcards, 36 câu Quiz tính giờ và 2 Bài tập Rubric (RUB018b & RUB011). Hãy bắt đầu từ Tổng quan & Chương 1!",
      "isPinned": true,
      "createdAt": "2026-12-24T03:27:32.229Z"
    }
  ]
}
INTECON_SEED_JSON;

    $seed = json_decode($rawJson, true);
    if (!is_array($seed) || empty($seed['lmsClass'])) {
        return;
    }

    $cls = $seed['lmsClass'];
    $syllabusJson = json_encode($cls['syllabus'] ?? null, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    try {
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
                'UPDATE lms_classes SET title = ?, description = ?, semester = ?, syllabus_json = ?, updated_at = ? WHERE id = ?'
            )->execute([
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
    } catch (Throwable) {
        // Non-fatal: do not block API requests if seed encounters a lock
    }
}
