import type {
  LmsAnnouncement,
  LmsClass,
  LmsItem,
  LmsModule,
} from '../types/lms.ts';

export const IMKT_COURSE_ID = 'public_lms_imkt_079427';
export const IMKT_JOIN_CODE = 'IMKT01';

export function buildInternationalMarketingDemoSeed(
  now: string = new Date().toISOString()
): {
  lmsClass: LmsClass;
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
} {
  const lmsClass: LmsClass = {
    id: IMKT_COURSE_ID,
    ownerId: 'SYSTEM_VNE_OPEN',
    courseId: '079427',
    title: 'Marketing Quốc tế (079427) — Khóa học Mở Miễn phí',
    description:
      'Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 079427 • 3 Tín chỉ • 150 giờ • 11 Tuần • 8 Chương). Trang bị tư duy chiến lược và nghiệp vụ Marketing quốc tế từ khung EPRG, phân tích văn hóa Hofstede, lựa chọn thị trường mục tiêu bằng ma trận GE/McKinsey, phương thức thâm nhập thị trường, 4P toàn cầu (Tiêu chuẩn hóa vs Thích nghi hóa, Leo thang giá, Thị trường xám, Chống bán phá giá, Kênh phân phối & Truyền thông đa văn hóa) đến tổ chức bộ phận Marketing quốc tế.',
    semester: '3 Tín chỉ • 150 giờ • Miễn phí',
    joinCode: IMKT_JOIN_CODE,
    coverTheme: 'emerald-forest',
    enrollmentMode: 'OPEN_CATALOG',
    status: 'PUBLISHED',
    allowQa: true,
    syllabus: {
      instructorName: 'Ban biên tập VNEconomics',
      instructorTitle: 'Hệ thống Học tập Mở VNEconomics',
      contactEmail: 'info.vneconomics@gmail.com',
      officeHours: '45 giờ lý thuyết + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)',
      learningOutcomes: [
        'CLO1 (K2, K3): Trình bày khái quát về Marketing quốc tế và môi trường marketing quốc tế; nhận biết các yếu tố ảnh hưởng đến lựa chọn phương thức thâm nhập thị trường thế giới và xác định phân khúc, lựa chọn thị trường mục tiêu.',
        'CLO2 (K2, K3): Phân tích thông tin thị trường, giải quyết vấn đề tổ chức hoạt động marketing quốc tế; phân tích ảnh hưởng của môi trường quốc tế đến chiến lược sản phẩm, giá và phân phối toàn cầu.',
        'CLO3 (K2, K3, K4): Phân tích các chiến lược marketing mix (4P) trên thị trường quốc tế, các phương pháp thâm nhập và mở rộng thị trường thế giới.',
        'CLO4 (S3, S4): Nghiên cứu mô hình marketing quốc tế phù hợp với tình hình thực tiễn tại doanh nghiệp xuất nhập khẩu Việt Nam và thời sự quốc tế.',
        'CLO5 (S3, S4): Hoàn thiện kỹ năng làm việc cá nhân, nhóm chuyên nghiệp, hiệu quả trong nghiên cứu marketing và phân tích chiến lược marketing quốc tế.',
        'CLO6 (A1): Xác định các phẩm chất đạo đức, sự liêm chính, cách hành xử chuyên nghiệp, lãnh đạo bản thân và trách nhiệm xã hội của nhà quản trị, phụ trách kinh doanh xuất nhập khẩu.',
      ],
      gradingWeights: {
        quizPercent: 60,
        assignmentPercent: 20,
        completionPercent: 20,
      },
      certificateEnabled: true,
      certificateMinCompletion: 75,
      certificateMinScore10: 4.0,
      weeklySchedule: [
        { week: 'Tuần 1', topic: 'Chương 1: Tổng quan về Marketing Quốc tế', activity: 'Quốc tế hóa, khung EPRG, kế hoạch & mục đích vươn ra thị trường thế giới (4g LT + 8g TH)' },
        { week: 'Tuần 2', topic: 'Chương 2: Môi trường Marketing Quốc tế & Nghiên cứu Thị trường', activity: 'Môi trường PESTEL, văn hóa Hofstede, quy trình nghiên cứu & ma trận chọn thị trường (4g LT + 9g TH)' },
        { week: 'Tuần 3', topic: 'Chương 3: Phương pháp Thâm nhập & Mở rộng Thị trường Thế giới', activity: 'Xuất khẩu, Licensing/Franchising, FDI/JV/WOS, chiến lược Thác nước vs Vòi phun (4g LT + 9g TH)' },
        { week: 'Tuần 4', topic: 'Chương 4: Chiến lược Sản phẩm Quốc tế', activity: '5 chiến lược Keegan, bao bì – nhãn hiệu quốc tế & hiệu ứng xuất xứ quốc gia COO (4g LT + 10g TH)' },
        { week: 'Tuần 5', topic: 'Chương 5: Chiến lược Giá Quốc tế', activity: 'Hiện tượng Leo thang giá (Price Escalation), Thị trường xám & Chống bán phá giá (4g LT + 10g TH)' },
        { week: 'Tuần 6', topic: 'Chương 6: Phân phối Sản phẩm Quốc tế', activity: 'Cấu trúc kênh QT (EMC, ETC, Piggybacking), thâm nhập kênh & logistics xuất khẩu (4g LT + 10g TH)' },
        { week: 'Tuần 7', topic: 'Chương 7: Chiến lược Xúc tiến Quốc tế & Bài tập Nhóm (RUB011)', activity: 'Quảng cáo toàn cầu vs địa phương hóa, PR, hội chợ quốc tế & nộp Bài tập Nhóm 10% (5g LT + 11g TH)' },
        { week: 'Tuần 8–11', topic: 'Chương 8: Tổ chức Hoạt động MKT Quốc tế, Thuyết trình (RUB018b) & Ôn thi', activity: '4 mô hình tổ chức MKT QT, bảo vệ Dự án Nhóm 20% & Đề Tổng hợp 15 câu 60% (16g LT + 38g TH)' },
      ],
      capstoneScenario: {
        title: 'Dự án Phân tích & Xây dựng Chiến lược Marketing Quốc tế cho Doanh nghiệp Xuất khẩu Việt Nam',
        description:
          'Sinh viên làm việc theo nhóm (4–6 thành viên) đóng vai trò Ban chiến lược Marketing quốc tế của một doanh nghiệp xuất khẩu Việt Nam (ví dụ: Trung Nguyên Legend, Vinamilk, VinFast, TH True Milk, Thủy sản Minh Phú, Dệt may Việt Tiến hoặc Nông sản Lộc Trời) để phân tích môi trường một thị trường mục tiêu cụ thể (EU, Mỹ, Nhật Bản, ASEAN hoặc Trung Đông), chọn phương thức thâm nhập và thiết kế trọn bộ chiến lược 4P quốc tế kèm cơ cấu tổ chức thực thi.',
        deliverables: [
          'Báo cáo phân tích môi trường PESTEL, văn hóa Hofstede & Ma trận lựa chọn thị trường mục tiêu (Chủ đề 1–3)',
          'Kế hoạch thâm nhập thị trường và thiết kế 4P quốc tế (Tiêu chuẩn hóa vs Thích nghi hóa, dự toán leo thang giá, kênh phân phối & truyền thông đa văn hóa — Chủ đề 4–7)',
          'Thuyết trình nhóm theo chuẩn Rubric RUB018b (20% — Nội dung 30%, Cấu trúc & Trực quan 20%, Kỹ năng & Tương tác 20%, Quản lý thời gian & Q&A 20%, Phối hợp nhóm 10%)',
          'Hoàn thành Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 8 chương • 25 phút • Đạt ≥ 60%)',
        ],
      },
      resourcePortals: [
        { name: 'Open Textbook: International Business', url: 'https://open.umn.edu/opentextbooks/textbooks/international-business', category: 'Giáo trình OER' },
        { name: 'OpenStax Principles of Marketing', url: 'https://openstax.org/details/books/principles-marketing', category: 'Giáo trình OER' },
        { name: 'Open Textbook: Principles of Marketing', url: 'https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing', category: 'Giáo trình OER' },
        { name: 'OpenStax Introduction to Business', url: 'https://openstax.org/details/books/introduction-business', category: 'Kinh doanh OER' },
        { name: 'OpenStax Business Ethics', url: 'https://openstax.org/details/books/business-ethics', category: 'Đạo đức KD (CLO6)' },
        { name: 'Tổ chức Thương mại Thế giới (WTO)', url: 'https://www.wto.org/', category: 'Dữ liệu Thương mại' },
      ],
    },
    createdAt: now,
    updatedAt: now,
  };

  const modules: LmsModule[] = [
    {
      id: 'imk_m00',
      classId: IMKT_COURSE_ID,
      title: 'Tổng quan & Định hướng học tập (079427)',
      description:
        'Đề cương chi tiết, lộ trình 8 chương (11 tuần • 150 giờ), 6 chuẩn đầu ra CLO, quy chế đánh giá 20–20–60 (RUB001, RUB011, RUB018b), chính sách AI-1 và kho học liệu OER chuẩn quốc tế.',
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_m01',
      classId: IMKT_COURSE_ID,
      title: 'Chương 1: Tổng quan về Marketing Quốc tế',
      description:
        'Quá trình quốc tế hóa doanh nghiệp, bản chất và đặc điểm Marketing quốc tế, mô hình định hướng EPRG, kế hoạch Marketing xuất nhập khẩu và động cơ vươn ra thị trường thế giới.',
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_m02',
      classId: IMKT_COURSE_ID,
      title: 'Chương 2: Môi trường Marketing Quốc tế & Nghiên cứu Thị trường',
      description:
        'Phân tích môi trường kinh tế, văn hóa (Hofstede 6 chiều), chính trị – pháp lý, công nghệ; quy trình nghiên cứu Marketing quốc tế và Ma trận lựa chọn thị trường mục tiêu.',
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_m03',
      classId: IMKT_COURSE_ID,
      title: 'Chương 3: Phương pháp Thâm nhập & Mở rộng Thị trường Thế giới',
      description:
        'Các yếu tố quyết định phương thức thâm nhập; 3 nhóm phương thức (Xuất khẩu, Hợp đồng, Đầu tư trực tiếp FDI); chiến lược mở rộng Thác nước vs Vòi phun và rút lui – tái thâm nhập.',
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_m04',
      classId: IMKT_COURSE_ID,
      title: 'Chương 4: Chiến lược Sản phẩm Quốc tế',
      description:
        'Phát triển danh mục sản phẩm quốc tế, 5 chiến lược Tiêu chuẩn hóa vs Thích nghi hóa của Keegan, quyết định bao bì – nhãn hiệu toàn cầu và Hiệu ứng Xuất xứ Quốc gia (COO).',
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_m05',
      classId: IMKT_COURSE_ID,
      title: 'Chương 5: Chiến lược Giá Quốc tế',
      description:
        'Các yếu tố tác động định giá quốc tế, mô hình định lượng Leo thang giá (Price Escalation), chiến lược định giá, Thị trường xám (Gray Market) và phòng ngừa kiện Chống bán phá giá (Anti-dumping).',
      sortOrder: 5,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_m06',
      classId: IMKT_COURSE_ID,
      title: 'Chương 6: Phân phối Sản phẩm Quốc tế',
      description:
        'Cấu trúc kênh phân phối quốc tế (EMC, ETC, Piggybacking), tiêu chí tuyển chọn và quản trị trung gian nước ngoài, phân phối vật chất và logistics xuất khẩu.',
      sortOrder: 6,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_m07',
      classId: IMKT_COURSE_ID,
      title: 'Chương 7: Chiến lược Xúc tiến Quốc tế',
      description:
        'Rào cản truyền thông đa văn hóa, Quảng cáo quốc tế (Tiêu chuẩn hóa vs Địa phương hóa), PR quốc tế, khuyến mại, bán hàng cá nhân, hội chợ triển lãm và Bài tập Nhóm (RUB011).',
      sortOrder: 7,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_m08',
      classId: IMKT_COURSE_ID,
      title: 'Chương 8: Tổ chức Hoạt động Marketing Quốc tế & Tổng kết',
      description:
        'Tập trung hóa vs Phân quyền, 4 mô hình cơ cấu tổ chức Marketing quốc tế, Thuyết trình Dự án Nhóm (RUB018b) và Đề Ôn tập Tổng hợp Cuối kỳ 15 câu bao phủ 8 chương.',
      sortOrder: 8,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
  ];

  const items: LmsItem[] = [
    // =========================================================================
    // TOPIC 0: TỔNG QUAN & ĐỊNH HƯỚNG HỌC TẬP
    // =========================================================================
    {
      id: 'imk_i00_guide',
      moduleId: 'imk_m00',
      classId: IMKT_COURSE_ID,
      title: 'Hướng dẫn Lộ trình 8 Chương, Quy chế 20–20–60 & Chính sách AI-1',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## Chào mừng đến với Khóa học Mở: Marketing Quốc tế (079427)

**Marketing Quốc tế** (*International Marketing*, mã học phần **079427**, 3 tín chỉ — 150 giờ học) là học phần chuyên ngành cốt lõi trong khối ngành Quản trị kinh doanh, Kinh doanh quốc tế và Marketing. Trong bối cảnh Việt Nam tham gia sâu rộng vào mạng lưới hơn 16 Hiệp định Thương mại Tự do (FTA) thế hệ mới như EVFTA, CPTPP, RCEP và UKVFTA, doanh nghiệp Việt Nam không còn dừng lại ở gia công xuất khẩu thụ động (OEM) mà buộc phải xây dựng thương hiệu và chiến lược Marketing bài bản trên thương trường toàn cầu.

### 1. Lộ trình 8 Chương (11 Tuần • 45 giờ Lý thuyết + 105 giờ Tự học)

| Giai đoạn | Chủ đề trọng tâm | Thời lượng | Chuẩn đầu ra (CLO) |
| --- | --- | --- | --- |
| **Giai đoạn 1: Nền tảng & Thị trường** | Chương 1 (Tổng quan & EPRG), Chương 2 (Môi trường & Nghiên cứu TT) | Tuần 1–2 | CLO1, CLO2, CLO6 |
| **Giai đoạn 2: Thâm nhập Thị trường** | Chương 3 (Xuất khẩu, Hợp đồng, FDI, Thác nước vs Vòi phun) | Tuần 3 | CLO1, CLO3, CLO4 |
| **Giai đoạn 3: Chiến lược 4P Quốc tế** | Chương 4 (Sản phẩm), Chương 5 (Giá), Chương 6 (Phân phối), Chương 7 (Xúc tiến) | Tuần 4–7 | CLO2, CLO3, CLO4, CLO5 |
| **Giai đoạn 4: Tổ chức & Bảo vệ Dự án** | Chương 8 (Tổ chức bộ máy MKT QT), Thuyết trình RUB018b & Thi cuối kỳ | Tuần 8–11 | CLO2, CLO4, CLO5, CLO6 |

### 2. Cơ cấu Đánh giá Chuẩn Đề cương (20% – 20% – 60%)

- **Đánh giá thường xuyên (20%):** Gồm Chuyên cần & tiến độ tự học trên hệ thống (**RUB001 — 10%**) và **Bài tập Nhóm 10% (RUB011)** tại Chương 7 (Thái độ 20% + Kỹ năng làm việc nhóm 40% + Kết quả thực hiện 40%).
- **Đánh giá giữa kỳ (20%):** **Thuyết trình Dự án Nhóm (RUB018b)** tại Chương 8, chấm theo 5 nhóm tiêu chí chuẩn hóa: Nội dung (30%), Cấu trúc & Trực quan (20%), Kỹ năng trình bày & Tương tác (20%), Quản lý thời gian & Trả lời câu hỏi (20%) và Phối hợp nhóm (10%).
- **Thi kết thúc học phần (60%):** Hình thức tự luận phân tích tình huống (tại trường) kết hợp luyện thi **Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 8 chương • 25 phút • Đạt ≥ 60%)** trên nền tảng LMS để rèn phản xạ lý thuyết và tính toán định lượng (như Leo thang giá, Ma trận chọn thị trường).
- **Điều kiện đạt học phần & cấp chứng nhận LMS:** Hoàn thành ≥ 75% tổng số hoạt động và đạt điểm tổng kết tối thiểu **4,0/10**.

> [!IMPORTANT]
> **Chính sách Liêm chính Học thuật & Sử dụng AI mức 1 (AI-1 — Không sử dụng AI tạo sinh để làm hộ bài nộp):**
> - Trong các bài tập đánh giá (RUB011, RUB018b) và thi kết thúc học phần, sinh viên **tự thực hiện hoàn toàn** khâu phân tích dữ liệu, trích dẫn báo cáo thương mại và lập luận chiến lược; không sao chép văn bản do AI tạo ra.
> - Sinh viên chỉ được phép dùng công cụ tra cứu từ điển thuật ngữ song ngữ hoặc kiểm tra lỗi chính tả cơ bản và phải trích dẫn minh bạch mọi nguồn số liệu (WTO, ITC Trade Map, Tổng cục Hải quan, báo cáo thường niên doanh nghiệp).
> - Mọi hành vi đạo văn, bịa đặt số liệu xuất khẩu hoặc vi phạm bản quyền sẽ bị xử lý theo chuẩn đạo đức **CLO6**.

### 3. Mẹo Học tập Hiệu quả 3 Bước cho Mỗi Chương

1. **Đọc 2 bài giảng ngắn** (phần Nền tảng lý thuyết + phần Ứng dụng & Tình huống thực chiến) và ghi chú các công thức định lượng KaTeX, bảng so sánh.
2. **Xem video học thuật YouTube** (đã tuyển chọn, kiểm chứng phụ đề) và ôn tập ngay **6 thẻ Flashcards song ngữ** để nhớ vững thuật ngữ gốc tiếng Anh (*EPRG, Price Escalation, Gray Market, Piggybacking, Country-of-Origin Effect*).
3. **Làm Quiz chương (6 câu có giải thích chi tiết)** để kiểm tra độ hiểu sâu trước khi chuyển chương tiếp theo.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i00_oer',
      moduleId: 'imk_m00',
      classId: IMKT_COURSE_ID,
      title: 'Kho Giáo trình Mở OER: International Business (Open Textbook Library)',
      itemType: 'DOCUMENT',
      summary: '',
      contentText:
        'Giáo trình Mở Quốc tế được bình duyệt (Open Textbook Library — Đại học Minnesota), cung cấp nền tảng toàn diện về toàn cầu hóa, văn hóa kinh doanh quốc tế, phương thức thâm nhập thị trường và chiến lược marketing toàn cầu. Bấm vào liên kết để đọc trực tuyến hoặc tải bản PDF miễn phí hợp pháp.',
      externalUrl: 'https://open.umn.edu/opentextbooks/textbooks/international-business',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },

    // =========================================================================
    // CHƯƠNG 1: TỔNG QUAN VỀ MARKETING QUỐC TẾ
    // =========================================================================
    {
      id: 'imk_i01_art1',
      moduleId: 'imk_m01',
      classId: IMKT_COURSE_ID,
      title: 'Bài 1.1: Quá trình Quốc tế hóa, Bản chất Marketing Quốc tế & Khung EPRG',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Quá trình Quốc tế hóa Doanh nghiệp và Nhà hoạt động Quốc tế

Trong nền kinh tế toàn cầu hóa hiện đại, ranh giới giữa thị trường nội địa và thị trường thế giới ngày càng mờ nhạt. **Quá trình quốc tế hóa** (*Internationalization*) là tiến trình từng bước mà một doanh nghiệp mở rộng phạm vi hoạt động kinh doanh vượt ra ngoài biên giới quốc gia — từ việc nhận đơn hàng xuất khẩu thụ động cho đến thiết lập mạng lưới sản xuất, phân phối và định vị thương hiệu trên phạm vi toàn cầu.

Theo trường phái **Uppsala Model** (Johanson & Vahlne), doanh nghiệp truyền thống thường tiến ra nước ngoài theo trình tự giảm dần "khoảng cách tâm lý" (*psychic distance*) — bắt đầu từ các nước láng giềng có văn hóa, ngôn ngữ và thể chế tương đồng rồi mới mở rộng sang các thị trường xa hơn. Tuy nhiên, kỷ nguyên thương mại điện tử xuyên biên giới đã sản sinh ra thế hệ doanh nghiệp **Sinh ra để toàn cầu** (*Born Globals*), có thể bán hàng ra 20–30 quốc gia ngay trong 3 năm đầu thành lập.

**Nhà hoạt động quốc tế** (*International Marketer*) đóng vai trò cầu nối chiến lược giữa năng lực cốt lõi của doanh nghiệp với nhu cầu đa dạng của người tiêu dùng nước ngoài. Họ không chỉ cần am hiểu nghiệp vụ 4P mà còn phải sở hữu **năng lực đa văn hóa** (*Cultural Intelligence — CQ*), nhạy bén với biến động tỷ giá, thuế quan và tuân thủ nghiêm ngặt đạo đức kinh doanh toàn cầu (**CLO6**).

## 2. Khái niệm, Bản chất và Đặc điểm của Marketing Quốc tế

Theo Philip R. Cateora và cộng sự (2023), **Marketing quốc tế** (*International Marketing*) là quá trình hoạch định và thực hiện các hoạt động kinh doanh nhằm định hướng dòng chảy hàng hóa và dịch vụ của doanh nghiệp tới người tiêu dùng hoặc khách hàng tổ chức ở **nhiều hơn một quốc gia** để thu về lợi nhuận.

Điểm khác biệt cốt lõi giữa Marketing nội địa và Marketing quốc tế **không nằm ở bản chất các công cụ 4P** (vẫn là Sản phẩm, Giá, Phân phối, Xúc tiến), mà nằm ở **mức độ phức tạp và tính bất định của môi trường thực thi**. Khi vượt biên giới, doanh nghiệp phải đối mặt đồng thời với hai lớp biến số không kiểm soát được (*Uncontrollable Variables*):
1. **Biến số không kiểm soát ở nước chủ nhà** (*Domestic Uncontrollables*): chính sách khuyến khích/hạn chế xuất khẩu, tỷ giá hối đoái trong nước, hạ tầng cảng biển.
2. **Biến số không kiểm soát ở thị trường nước ngoài** (*Foreign Uncontrollables*): hệ thống pháp lý, văn hóa tiêu dùng, mức độ cạnh tranh, cấu trúc kênh phân phối và ổn định chính trị tại từng quốc gia mục tiêu.

Chính vì vậy, rào cản tâm lý lớn nhất của người làm Marketing quốc tế là **Tiêu chí Tự tham chiếu** (*Self-Reference Criterion — SRC*) — thói quen vô thức đánh giá thị trường nước ngoài dựa trên hệ giá trị, kinh nghiệm và chuẩn mực văn hóa của chính quê hương mình.

## 3. Khung Định hướng Quản trị EPRG của Perlmutter

Để nhận diện cấp độ trưởng thành trong tư duy toàn cầu của doanh nghiệp, Howard Perlmutter đề xuất **Khung EPRG** gồm 4 định hướng chiến lược:

| Định hướng | Triết lý cốt lõi | Ưu điểm nổi bật | Rủi ro chiến lược |
| --- | --- | --- | --- |
| **Vị chủng** (*Ethnocentric*) | Coi thị trường nội địa là trung tâm; bán sản phẩm dư thừa ra nước ngoài với ít thay đổi nhất. | Chi phí R&D và điều chỉnh thấp; quản trị đơn giản. | Bỏ lỡ nhu cầu địa phương; dễ thất bại vì dính bẫy SRC. |
| **Đa tâm** (*Polycentric*) | Mỗi quốc gia là một thị trường độc nhất; lập công ty con độc lập và tùy biến sâu 4P. | Đáp ứng sát thị hiếu bản địa; dễ được chính quyền sở tại ủng hộ. | Tốn kém chi phí trùng lặp; mất lợi thế kinh tế theo quy mô. |
| **Khu vực tâm** (*Regiocentric*) | Xem một vùng kinh tế (ASEAN, EU, NAFTA) là một thị trường thống nhất. | Cân bằng giữa chuẩn hóa và thích nghi trong nội khối FTA. | Khó đồng bộ chiến lược khi mở rộng liên lục địa. |
| **Địa tâm** (*Geocentric*) | Xem toàn thế giới là một thị trường tích hợp (*Think Global, Act Local*). | Tối ưu chuỗi cung ứng toàn cầu, tận dụng tri thức đa quốc gia. | Đòi hỏi đội ngũ quản trị toàn cầu tinh hoa và vốn rất lớn. |

> [!EXAMPLE]
> **Tình huống thực tiễn — Hành trình chuyển dịch EPRG của Vinamilk:**
> Giai đoạn đầu xuất khẩu sang Iraq (1997), Vinamilk tiếp cận theo định hướng **Vị chủng** (*Ethnocentric*), chủ yếu xuất khẩu sữa bột nguyên kem có sẵn theo chương trình đổi dầu lấy lương thực. Đến giai đoạn 2014–2024, Vinamilk đã dịch chuyển sang **Đa tâm & Khu vực tâm**: mua lại nhà máy Driftwood (Mỹ), xây nhà máy AngkorMilk (Campuchia), liên doanh Del Monte tại Philippines và tùy biến vị ngọt, quy chuẩn Halal cho thị trường Trung Đông.

> [!TIP]
> Khi phân tích một doanh nghiệp xuất khẩu Việt Nam trong bài tập nhóm, hãy xác định ngay doanh nghiệp đang đứng ở nấc thang nào trong khung **EPRG** — đó là căn cứ lý luận sắc bén để giải thích tại sao họ chọn chuẩn hóa hay thích nghi hóa ở các chương sau.
> Nguồn: Philip R. Cateora et al. (2023), *International Marketing* (19th ed.), Chương 1, McGraw-Hill; Open Textbook Library, *International Business*.

> [!WARNING]
> **Lỗi tư duy kinh điển cần tránh:** Nhiều sinh viên nhầm lẫn rằng *Ethnocentric* (Vị chủng) là "kém" còn *Geocentric* (Địa tâm) luôn là "tốt nhất". Thực tế, một doanh nghiệp vừa và nhỏ (SME) mới xuất khẩu lô hàng đầu tiên hoàn toàn hợp lý khi bắt đầu ở mức *Ethnocentric* hoặc *Regiocentric* để kiểm soát rủi ro dòng tiền trước khi đủ nguồn lực tiến lên *Geocentric*.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i01_art2',
      moduleId: 'imk_m01',
      classId: IMKT_COURSE_ID,
      title: 'Bài 1.2: Kế hoạch Marketing Xuất nhập khẩu & Động cơ Vươn ra Thị trường Thế giới',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Động cơ Chủ động và Động cơ Phản ứng khi Vươn ra Thị trường Thế giới

Không phải mọi doanh nghiệp bước ra thị trường quốc tế đều xuất phát từ một tầm nhìn chinh phục toàn cầu dài hạn. Trong lý thuyết quản trị xuất nhập khẩu, các nhà nghiên cứu chia mục đích vươn ra thị trường thế giới thành hai nhóm động cơ:

### Nhóm 1: Động cơ Chủ động (*Proactive Motives*)
Xuất phát từ chiến lược tăng trưởng tự thân và lợi thế cạnh tranh nội tại của doanh nghiệp:
- **Lợi thế lợi nhuận và tăng trưởng:** Thị trường nước ngoài có quy mô lớn hơn hoặc biên lợi nhuận cao hơn (ví dụ: cà phê đặc sản Việt Nam bán tại EU/Nhật có giá gấp 4–6 lần bán thô nội địa).
- **Lợi thế sản phẩm độc đáo hoặc công nghệ lõi:** Doanh nghiệp sở hữu tài sản trí tuệ, chỉ dẫn địa lý (nước mắm Phú Quốc, vải thiều Lục Ngạn, gạo ST25) hoặc năng lực phần mềm giá cạnh tranh (FPT Software).
- **Lợi thế kinh tế theo quy mô (*Economies of Scale*):** Mở rộng sản lượng tiêu thụ toàn cầu giúp dàn trải định phí R&D, khấu hao nhà máy, qua đó hạ giá thành đơn vị ngay cả tại thị trường nội địa.
- **Ưu đãi thuế quan từ các Hiệp định FTA:** Tận dụng thuế suất 0% của EVFTA, CPTPP để vượt qua đối thủ đến từ các nước không có FTA.

### Nhóm 2: Động cơ Phản ứng (*Reactive Motives*)
Xuất phát từ áp lực môi trường buộc doanh nghiệp phải tự vệ hoặc thích nghi:
- **Bão hòa thị trường nội địa & áp lực cạnh tranh:** Khi thị trường trong nước chật chội hoặc đối thủ ngoại tràn vào, doanh nghiệp buộc phải tìm "vùng nước xanh" ở nước ngoài.
- **Công suất dư thừa (*Excess Capacity*) & tính mùa vụ:** Nhà máy dệt may, da giày hoặc nông sản có mùa vụ trái ngược giữa Bắc bán cầu và Nam bán cầu giúp duy trì dây chuyền chạy quanh năm.
- **Đơn hàng bất ngờ từ nước ngoài (*Unsolicited Foreign Orders*):** Đối tác quốc tế tự tìm đến qua sàn B2B (Alibaba, Amazon Global Selling) hoặc hội chợ thương mại.
- **Đi theo khách hàng lớn:** Nhà cung cấp phụ trợ Việt Nam mở văn phòng/nhà máy theo chân chuỗi cung ứng của Samsung, Apple hoặc Nike.

## 2. Năm Giai đoạn Hội nhập Marketing Quốc tế

Theo Cateora (2023), mức độ cam kết của doanh nghiệp trên thương trường quốc tế phát triển qua 5 giai đoạn:
1. **Không có hoạt động Marketing trực tiếp ra nước ngoài** (*No Direct Foreign Marketing*): Sản phẩm ra nước ngoài tình cờ qua thương lái hoặc đơn đặt hàng không chủ ý.
2. **Marketing nước ngoài không thường xuyên** (*Infrequent Foreign Marketing*): Xuất khẩu tạm thời khi dư thừa tồn kho; ngừng xuất khẩu ngay khi cầu nội địa tăng lại.
3. **Marketing nước ngoài thường xuyên** (*Regular Foreign Marketing*): Có năng lực sản xuất dành riêng cho xuất khẩu, xây dựng hệ thống đại lý/nhà phân phối nước ngoài ổn định.
4. **Marketing Quốc tế** (*International Marketing*): Cam kết nguồn lực dài hạn, lập kế hoạch sản xuất và 4P riêng cho nhiều thị trường nước ngoài, doanh thu quốc tế chiếm tỷ trọng lớn.
5. **Marketing Toàn cầu** (*Global Marketing*): Xem thế giới là một thị trường thống nhất có phân khúc xuyên quốc gia, tối ưu hóa chuỗi giá trị toàn cầu và xây dựng thương hiệu toàn cầu.

## 3. Cấu trúc Kế hoạch & Chiến lược Marketing Xuất nhập khẩu

Một **Kế hoạch Marketing Xuất nhập khẩu** chuẩn mực giúp doanh nghiệp giảm thiểu rủi ro "cháy vốn" ở xứ người. Cấu trúc kế hoạch gồm 4 pha liên hoàn:

$$\\text{Sàng lọc Thị trường} \\rightarrow \\text{Thích nghi 4P & Dự toán Giá} \\rightarrow \\text{Triển khai Kênh & Xúc tiến} \\rightarrow \\text{Kiểm soát & Điều chỉnh KPI}$$

- **Pha 1 — Phân tích sơ bộ & Kiểm tra năng lực sẵn sàng xuất khẩu (*Export Readiness*):** Đánh giá năng lực sản xuất, chứng chỉ chất lượng (ISO, HACCP, GlobalGAP, CE, FDA), năng lực tài chính chịu đựng chu kỳ thanh toán quốc tế (L/C, D/P 60–90 ngày).
- **Pha 2 — Lựa chọn thị trường & Thiết lập mục tiêu SMART:** Chọn 1–2 thị trường trọng điểm thay vì dàn trải; đặt mục tiêu cụ thể về kim ngạch, thị phần, độ phủ điểm bán và biên lợi nhuận ròng sau thuế quan.
- **Pha 3 — Hoạch định 4P & Ngân sách Marketing quốc tế:** Quyết định mức độ điều chỉnh sản phẩm/nhãn mác, tính toán giá xuất khẩu (FOB/CIF) đến giá kệ bán lẻ nước ngoài, chọn đối tác nhập khẩu và phân bổ ngân sách hội chợ, quảng cáo số.
- **Pha 4 — Thực thi, Kiểm soát & Quản trị rủi ro:** Theo dõi chỉ số doanh số theo thị trường, tỷ lệ lặp lại đơn hàng, biến động tỷ giá và phản hồi chất lượng từ người tiêu dùng bản địa.

> [!EXAMPLE]
> **Tình huống thực tiễn — FPT Software và Động cơ Chủ động:**
> Thay vì chờ thị trường phần mềm nội địa bão hòa, FPT Software chủ động tiến vào thị trường Nhật Bản (từ năm 2005), Mỹ và châu Âu nhờ lợi thế chi phí kỹ sư cạnh tranh và năng lực chuyển đổi số. Đến nay, doanh thu dịch vụ CNTT từ thị trường nước ngoài của FPT đã vượt mốc 1 tỷ USD/năm, chuyển hẳn từ giai đoạn *Regular Foreign Marketing* sang *Global Marketing* với hơn 80 văn phòng tại 30 quốc gia.

> [!TIP]
> Doanh nghiệp mới xuất khẩu nên áp dụng quy tắc **"Tập trung nguồn lực (Concentration)"** vào 1–2 thị trường có hàng rào kỹ thuật phù hợp trước khi dùng chiến lược **"Đa dạng hóa (Diversification)"** sang nhiều quốc gia cùng lúc.
> Nguồn: Nguyễn Đông Phong (2017), *Marketing quốc tế*, NXB Kinh tế TP.HCM; WTO Trade Policy Review.

> [!WARNING]
> **Cảnh báo rủi ro "Xuất khẩu thụ động":** Doanh nghiệp chỉ xuất khẩu gia công theo đơn đặt hàng không thường xuyên (OEM thuần túy) rất dễ bị đối tác ép giá hoặc cắt đơn hàng đột ngột khi chi phí nhân công tăng — vì họ không nắm quyền sở hữu thương hiệu lẫn dữ liệu người tiêu dùng cuối cùng.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i01_vid',
      moduleId: 'imk_m01',
      classId: IMKT_COURSE_ID,
      title: 'Video Học thuật Chương 1: Khung Định hướng EPRG trong Kinh doanh Quốc tế',
      itemType: 'VIDEO',
      summary: '',
      contentText:
        'Video giảng giải trực quan 4 định hướng chiến lược EPRG (Ethnocentric, Polycentric, Regiocentric, Geocentric) của Perlmutter và cách các tập đoàn đa quốc gia chuyển dịch tư duy khi toàn cầu hóa. Hãy bật phụ đề tiếng Anh/Việt và ghi chú ví dụ minh họa cho từng định hướng.',
      externalUrl: 'https://www.youtube.com/watch?v=3ZReslKiwBg',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i01_fc',
      moduleId: 'imk_m01',
      classId: IMKT_COURSE_ID,
      title: 'Flashcards Chương 1: Thuật ngữ Nền tảng & Khung EPRG (6 thẻ)',
      itemType: 'FLASHCARDS',
      summary: '',
      contentText: 'Ôn nhanh 6 khái niệm cốt lõi của Chương 1 về bản chất Marketing quốc tế, SRC, EPRG và động cơ quốc tế hóa.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        flashcards: [
          {
            id: 'imk_fc01_1',
            front: 'Marketing Quốc tế (International Marketing)',
            back: 'Quá trình hoạch định và thực hiện các hoạt động kinh doanh nhằm định hướng dòng chảy hàng hóa và dịch vụ tới người tiêu dùng hoặc tổ chức ở nhiều hơn một quốc gia để thu lợi nhuận.',
            hint: 'Điểm khác biệt cốt lõi nằm ở môi trường không kiểm soát ở nhiều quốc gia.',
          },
          {
            id: 'imk_fc01_2',
            front: 'Tiêu chí Tự tham chiếu (Self-Reference Criterion — SRC)',
            back: 'Xu hướng vô thức của nhà quản trị khi dùng chuẩn mực văn hóa, kinh nghiệm và giá trị của quê hương mình để đánh giá và ra quyết định tại thị trường nước ngoài.',
            hint: 'Nguyên nhân hàng đầu gây thất bại chiến dịch marketing đa văn hóa.',
          },
          {
            id: 'imk_fc01_3',
            front: 'Định hướng Vị chủng (Ethnocentric Orientation)',
            back: 'Triết lý quản trị coi thị trường nội địa là ưu tiên hàng đầu; sản phẩm thiết kế cho trong nước được mang đi bán ở nước ngoài với rất ít điều chỉnh.',
            hint: 'Chữ E trong mô hình EPRG.',
          },
          {
            id: 'imk_fc01_4',
            front: 'Định hướng Đa tâm (Polycentric Orientation)',
            back: 'Triết lý coi mỗi quốc gia là một thị trường độc lập và riêng biệt; trao quyền cao cho công ty con địa phương tùy biến hoàn toàn 4P.',
            hint: 'Chữ P trong EPRG — khắc phục SRC nhưng dễ tốn kém chi phí trùng lặp.',
          },
          {
            id: 'imk_fc01_5',
            front: 'Định hướng Địa tâm (Geocentric Orientation)',
            back: 'Triết lý xem toàn thế giới là một thị trường tích hợp (Think Global, Act Local), phối hợp chuẩn hóa toàn cầu với thích nghi địa phương linh hoạt.',
            hint: 'Chữ G trong EPRG — cấp độ hội nhập cao nhất.',
          },
          {
            id: 'imk_fc01_6',
            front: 'Động cơ Chủ động vs Động cơ Phản ứng',
            back: 'Chủ động: vươn ra nước ngoài vì mục tiêu lợi nhuận, lợi thế công nghệ, quy mô, ưu đãi FTA. Phản ứng: xuất khẩu vì bão hòa nội địa, dư thừa công suất hoặc đơn hàng bất ngờ.',
            hint: 'Proactive Motives vs Reactive Motives.',
          },
        ],
      },
    },
    {
      id: 'imk_i01_quiz',
      moduleId: 'imk_m01',
      classId: IMKT_COURSE_ID,
      title: 'Quiz Chương 1: Tổng quan về Marketing Quốc tế (6 câu)',
      itemType: 'PRACTICE_QUIZ',
      summary: '',
      contentText: 'Kiểm tra hiểu biết về bản chất Marketing quốc tế, bẫy SRC, khung EPRG và động cơ quốc tế hóa.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'imk_q01_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1: Tổng quan Marketing Quốc tế',
            content: 'Điểm khác biệt cốt lõi nhất giữa Marketing nội địa và Marketing quốc tế nằm ở yếu tố nào?',
            options: [
              { id: 'a', text: 'Marketing quốc tế không còn sử dụng mô hình 4P truyền thống.' },
              { id: 'b', text: 'Mức độ phức tạp và tính bất định cao hơn của các biến số môi trường không kiểm soát ở nhiều quốc gia.' },
              { id: 'c', text: 'Marketing quốc tế chỉ áp dụng cho các tập đoàn đa quốc gia có vốn trên 1 tỷ USD.' },
              { id: 'd', text: 'Marketing quốc tế không cần nghiên cứu hành vi người tiêu dùng.' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Các nguyên lý và công cụ 4P vẫn giữ nguyên, nhưng môi trường thực thi (văn hóa, pháp lý, tỷ giá, chính trị, kênh phân phối) ở nhiều quốc gia phức tạp và bất định hơn rất nhiều.',
          },
          {
            id: 'imk_q01_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1: Tổng quan Marketing Quốc tế',
            content: 'Một giám đốc marketing người Việt cho rằng bao bì màu trắng tinh khiết sẽ được ưa chuộng tại thị trường Trung Quốc giống như ở phương Tây mà không kiểm tra ý nghĩa văn hóa bản địa. Đây là biểu hiện của hiện tượng nào?',
            options: [
              { id: 'a', text: 'Lợi thế kinh tế theo quy mô (Economies of Scale)' },
              { id: 'b', text: 'Tiêu chí Tự tham chiếu (Self-Reference Criterion — SRC)' },
              { id: 'c', text: 'Định hướng Địa tâm (Geocentric Orientation)' },
              { id: 'd', text: 'Hiệu ứng Xuất xứ Quốc gia (Country-of-Origin Effect)' },
            ],
            correctOptionIds: ['b'],
            explanation: 'SRC là xu hướng vô thức áp đặt hệ giá trị và giả định văn hóa của quê hương mình lên thị trường nước ngoài, dẫn đến sai lầm trong quyết định sản phẩm hoặc truyền thông.',
          },
          {
            id: 'imk_q01_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1: Tổng quan Marketing Quốc tế',
            content: 'Trong khung EPRG của Perlmutter, doanh nghiệp thiết lập công ty con độc lập tại từng quốc gia và cho phép tùy biến gần như hoàn toàn sản phẩm, giá và quảng cáo theo thị hiếu địa phương đang theo đuổi định hướng nào?',
            options: [
              { id: 'a', text: 'Vị chủng (Ethnocentric)' },
              { id: 'b', text: 'Đa tâm (Polycentric)' },
              { id: 'c', text: 'Khu vực tâm (Regiocentric)' },
              { id: 'd', text: 'Nội địa hóa thụ động' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Định hướng Đa tâm (Polycentric) coi mỗi nước là một thị trường riêng biệt, trao quyền tự chủ cao cho công ty con địa phương để thích nghi sâu.',
          },
          {
            id: 'imk_q01_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1: Tổng quan Marketing Quốc tế',
            content: 'Yếu tố nào sau đây thuộc nhóm "Động cơ Phản ứng" (Reactive Motives) thúc đẩy doanh nghiệp vươn ra thị trường thế giới?',
            options: [
              { id: 'a', text: 'Sở hữu bằng sáng chế công nghệ độc quyền toàn cầu' },
              { id: 'b', text: 'Thị trường nội địa bão hòa và nhà máy đang dư thừa công suất sản xuất' },
              { id: 'c', text: 'Ban lãnh đạo chủ động đặt mục tiêu doanh thu toàn cầu ngay từ ngày thành lập' },
              { id: 'd', text: 'Khai thác lợi thế thuế suất 0% của EVFTA theo chiến lược 5 năm' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Thị trường nội địa bão hòa, dư thừa công suất hoặc nhận đơn hàng bất ngờ là các động cơ phản ứng trước áp lực bên ngoài.',
          },
          {
            id: 'imk_q01_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1: Tổng quan Marketing Quốc tế',
            content: 'Khẩu hiệu chiến lược "Think Global, Act Local" (Tư duy toàn cầu, hành động địa phương) mô tả chính xác nhất định hướng nào trong khung EPRG?',
            options: [
              { id: 'a', text: 'Ethnocentric' },
              { id: 'b', text: 'Polycentric' },
              { id: 'c', text: 'Geocentric' },
              { id: 'd', text: 'Monocentric' },
            ],
            correctOptionIds: ['c'],
            explanation: 'Định hướng Địa tâm (Geocentric) kết hợp sức mạnh chuẩn hóa và nguồn lực toàn cầu với sự linh hoạt đáp ứng đặc thù địa phương.',
          },
          {
            id: 'imk_q01_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1: Tổng quan Marketing Quốc tế',
            content: 'Theo mô hình 5 giai đoạn hội nhập của Cateora, một doanh nghiệp chỉ xuất khẩu lô hàng dư tồn kho khi sức mua trong nước sụt giảm và ngưng ngay khi cầu nội địa hồi phục đang ở giai đoạn nào?',
            options: [
              { id: 'a', text: 'Marketing nước ngoài không thường xuyên (Infrequent Foreign Marketing)' },
              { id: 'b', text: 'Marketing nước ngoài thường xuyên (Regular Foreign Marketing)' },
              { id: 'c', text: 'Marketing Quốc tế (International Marketing)' },
              { id: 'd', text: 'Marketing Toàn cầu (Global Marketing)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Infrequent Foreign Marketing đặc trưng bởi hoạt động xuất khẩu ngắn hạn, mang tính thời vụ nhằm giải phóng công suất hoặc hàng tồn kho dư thừa.',
          },
        ],
      },
    },

    // =========================================================================
    // CHƯƠNG 2: MÔI TRƯỜNG MARKETING QUỐC TẾ & NGHIÊN CỨU THỊ TRƯỜNG
    // =========================================================================
    {
      id: 'imk_i02_art1',
      moduleId: 'imk_m02',
      classId: IMKT_COURSE_ID,
      title: 'Bài 2.1: Môi trường Kinh tế, Văn hóa (Hofstede), Chính trị – Pháp lý & Công nghệ',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Bốn Trụ cột Môi trường Marketing Quốc tế (PESTEL Toàn cầu)

Trước khi rót ngân sách vào bất kỳ quốc gia nào, nhà làm Marketing quốc tế phải giải mã 4 trụ cột môi trường không kiểm soát được:

### A. Môi trường Kinh tế (*Economic Environment*)
- **Trình độ phát triển & Thu nhập khả dụng:** Đánh giá qua GDP bình quân đầu người theo sức mua tương đương (*PPP — Purchasing Power Parity*), cơ cấu phân phối thu nhập (hệ số Gini) và tốc độ tăng trưởng tầng lớp trung lưu.
- **Tỷ giá hối đoái & Lạm phát:** Đồng nội tệ nước nhập khẩu mất giá mạnh sẽ lập tức làm tăng giá bán lẻ hàng nhập khẩu từ Việt Nam, thu hẹp sức mua.
- **Hội nhập kinh tế khu vực:** Các khối thương mại như EU, ASEAN (AFTA), USMCA, CPTPP, RCEP làm thay đổi sâu sắc biểu thuế nhập khẩu và quy tắc xuất xứ (*Rules of Origin*).

### B. Môi trường Văn hóa (*Cultural Environment*) — Mô hình 6 Chiều của Hofstede
Văn hóa là "lập trình tập thể của tâm trí" phân biệt nhóm người này với nhóm người khác. Mô hình **Geert Hofstede (6-D Model)** là công cụ chuẩn mực nhất để lượng hóa khác biệt văn hóa (thang điểm 0–100):
1. **Khoảng cách quyền lực (*Power Distance — PDI*):** Mức độ chấp nhận sự phân cấp bất bình đẳng (Việt Nam ~70 — cao; Đan Mạch ~18 — thấp). Ảnh hưởng đến thông điệp địa vị thương hiệu và cấu trúc bán hàng B2B.
2. **Chủ nghĩa Cá nhân vs Tập thể (*Individualism — IDV*):** Mỹ (~91) đề cao cái tôi cá nhân trong quảng cáo; Việt Nam (~20) và Nhật Bản (~46) đề cao gia đình, cộng đồng và sự đồng thuận nhóm.
3. **Nam tính vs Nữ tính (*Motivation towards Achievement & Success — MAS*):** Xã hội "nam tính" (Nhật Bản ~95, Mỹ ~62) coi trọng thành tích, cạnh tranh; xã hội "nữ tính" (Thụy Điển ~5) coi trọng chất lượng cuộc sống và bình đẳng.
4. **Né tránh bất định (*Uncertainty Avoidance — UAI*):** Quốc gia có UAI cao (Nhật ~92, Pháp ~86) đòi hỏi thông số kỹ thuật minh bạch, bảo hành dài hạn và chứng nhận uy tín trước khi mua.
5. **Định hướng dài hạn (*Long-Term Orientation — LTO*):** Trung Quốc, Nhật Bản, Hàn Quốc đề cao tiết kiệm, kiên nhẫn và xây dựng quan hệ đối tác lâu dài.
6. **Nuông chiều vs Kiềm chế (*Indulgence — IVR*):** Mức độ xã hội cho phép thỏa mãn mong muốn cá nhân và tận hưởng cuộc sống.

Bên cạnh đó, mô hình **Văn hóa Ngữ cảnh Cao vs Ngữ cảnh Thấp** (*High-Context vs Low-Context* của Edward T. Hall) chỉ rõ: tại các nước ngữ cảnh cao (Nhật Bản, Việt Nam, Ả Rập), thông điệp nằm nhiều ở ngữ điệu, mối quan hệ và ẩn ý; tại các nước ngữ cảnh thấp (Đức, Mỹ, Thụy Sĩ), hợp đồng và quảng cáo phải trực diện, rõ ràng từng con số.

### C. Môi trường Chính trị – Pháp lý (*Political & Legal Environment*)
- **Rủi ro chính trị:** Bất ổn chế độ, cấm vận thương mại, xung đột địa chính trị hoặc chính sách bảo hộ hàng nội địa.
- **Hệ thống luật pháp:** Thông luật (*Common Law* — Mỹ, Anh, Singapore: dựa trên án lệ và hợp đồng chi tiết), Dân luật (*Civil Law* — Pháp, Đức, Nhật, Việt Nam: dựa trên bộ luật thành văn) và Luật Thần quyền (*Theocratic Law* — luật Hồi giáo Sharia cấm lãi suất và đòi hỏi chứng nhận Halal).
- **Hàng rào kỹ thuật & Bảo hộ sở hữu trí tuệ:** Quy định an toàn thực phẩm (FDA Mỹ, EFSA châu Âu), Cơ chế Điều chỉnh Biên giới Carbon (CBAM của EU) và đăng ký nhãn hiệu quốc tế theo Hệ thống Madrid.

### D. Môi trường Công nghệ & Hạ tầng Số (*Technological Environment*)
Mức độ phổ cập Internet băng thông rộng, thanh toán không tiền mặt, hệ sinh thái thương mại điện tử (Amazon tại Mỹ/EU, Rakuten tại Nhật, Shopee/Lazada tại Đông Nam Á) quyết định trực tiếp cách tiếp cận khách hàng và chi phí thu hút người mua (*CAC*).

> [!EXAMPLE]
> **Tình huống thực tiễn — Bài học Văn hóa & Pháp lý của Walmart tại Đức:**
> Walmart từng thất bại và phải rút lui khỏi Đức (lỗ ~1 tỷ USD) do bỏ qua môi trường văn hóa và luật lao động: văn hóa chào hỏi quá nồng nhiệt kiểu Mỹ khiến khách hàng Đức cảm thấy khó chịu (khác biệt *High/Low context* và không gian cá nhân), đồng thời luật cạnh tranh Đức cấm bán dưới giá vốn khiến chiến lược "Giá rẻ mỗi ngày" (*EDLP*) mất tác dụng.

> [!TIP]
> Khi thuyết trình dự án nhóm cho thị trường mục tiêu, hãy lập bảng so sánh chỉ số **Hofstede (PDI, IDV, UAI, LTO)** giữa Việt Nam và nước mục tiêu để chứng minh bằng định lượng lý do cần điều chỉnh bao bì, thông điệp quảng cáo và cách đàm phán.
> Nguồn: Charles W. L. Hill (2022), *International Business*, Chương 4; Hofstede Insights; OpenStax *Principles of Marketing*.

> [!WARNING]
> **Cạm bẫy khi đánh giá quy mô thị trường:** Không bao giờ chỉ nhìn vào dân số đông hoặc GDP danh nghĩa để kết luận thị trường hấp dẫn. Một quốc gia đông dân nhưng hệ số bất bình đẳng thu nhập quá cao hoặc hàng rào kiểm dịch quá ngặt nghèo có thể mang lại sức mua thực tế cho phân khúc của bạn thấp hơn nhiều so với một thị trường nhỏ nhưng giàu có và mở cửa.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i02_art2',
      moduleId: 'imk_m02',
      classId: IMKT_COURSE_ID,
      title: 'Bài 2.2: Quy trình Nghiên cứu Marketing Quốc tế & Ma trận Lựa chọn Thị trường Mục tiêu',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Quy trình 6 Bước Nghiên cứu Marketing Quốc tế

Nghiên cứu Marketing quốc tế phức tạp hơn nghiên cứu nội địa ở chỗ phải đảm bảo **tính tương đương** (*Equivalence*) giữa các quốc gia: tương đương về khái niệm, tương đương về đo lường và tương đương về lấy mẫu.

1. **Bước 1 — Xác định vấn đề & Mục tiêu nghiên cứu:** Loại bỏ bẫy *Self-Reference Criterion (SRC)* ngay từ khâu đặt câu hỏi nghiên cứu (ví dụ: ở Mỹ, xe đạp là phương tiện thể thao; ở Hà Lan hay Việt Nam trước đây, xe đạp là phương tiện đi lại hàng ngày).
2. **Bước 2 — Thu thập dữ liệu thứ cấp (*Secondary Data*):** Khai thác nguồn dữ liệu uy tín toàn cầu trước khi tốn tiền khảo sát thực địa — bao gồm **WTO**, **ITC Trade Map** (dữ liệu kim ngạch theo mã HS 6 số), **World Bank**, **IMF**, **Euromonitor**, và Thương vụ Việt Nam tại nước ngoài.
3. **Bước 3 — Thiết kế & Thu thập dữ liệu sơ cấp (*Primary Data*):** Thực hiện phỏng vấn sâu, thảo luận nhóm (*Focus Group*) hoặc khảo sát bảng hỏi. Cần áp dụng kỹ thuật **Dịch ngược (*Back-Translation*)**: dịch bảng hỏi từ tiếng Việt sang tiếng nước ngoài, rồi nhờ một người độc lập dịch ngược lại tiếng Việt để phát hiện sai lệch sắc thái ngôn ngữ.
4. **Bước 4 — Khắc phục sai lệch trả lời văn hóa:** Người tiêu dùng ở một số nền văn hóa châu Á có xu hướng né tránh chấm điểm cực đoan (1 hoặc 5 trên thang Likert) vì lịch sự, trong khi người Mỹ lại trả lời thẳng thắn hơn.
5. **Bước 5 — Phân tích dữ liệu & Dự báo nhu cầu thị trường:** Kết hợp phương pháp phân tích chuỗi thời gian, tương đồng thị trường (*Analogy*) và độ co giãn thu nhập.
6. **Bước 6 — Trình bày báo cáo & Khuyến nghị chiến lược:** Chuyển hóa dữ liệu thành danh sách thị trường ưu tiên và gợi ý điều chỉnh 4P.

## 2. Quy trình Sàng lọc 4 Cấp & Ma trận Lựa chọn Thị trường Mục tiêu

Với hơn 190 quốc gia trên thế giới, doanh nghiệp sử dụng mô hình **Phễu sàng lọc 4 bước** để thu hẹp xuống 1–3 thị trường khả thi nhất:
- **Sàng lọc 1 (Vĩ mô):** Loại bỏ các quốc gia bị cấm vận, bất ổn chính trị nặng hoặc không có nhu cầu cơ bản (dựa trên GDP/người, khí hậu, dân số).
- **Sàng lọc 2 (Ngành hàng):** Phân tích tổng kim ngạch nhập khẩu mã HS sản phẩm, tốc độ tăng trưởng nhập khẩu 3–5 năm và mức thuế suất áp cho Việt Nam (FTA).
- **Sàng lọc 3 (Cạnh tranh & Rào cản):** Đánh giá thị phần của các đối thủ đang hiện diện, tiêu chuẩn kiểm dịch/kỹ thuật và chi phí logistics.
- **Sàng lọc 4 (Chấm điểm đa tiêu chí — Ma trận Thu hút Thị trường & Sức mạnh Cạnh tranh GE/McKinsey):**

Để lựa chọn khách quan giữa các quốc gia ứng viên, doanh nghiệp tính **Điểm hấp dẫn có trọng số** (*Weighted Attractiveness Score*) cho từng quốc gia $j$:

$$S_j = \\sum_{i=1}^{n} w_i \\cdot x_{ij}, \\quad \\text{với } \\sum_{i=1}^{n} w_i = 1$$

Trong đó $w_i$ là trọng số tầm quan trọng của tiêu chí thứ $i$ (ví dụ: Quy mô & tăng trưởng nhập khẩu 30%, Ưu đãi thuế FTA 25%, Mức độ cạnh tranh 20%, Khoảng cách logistics 15%, Độ tương đồng văn hóa 10%), và $x_{ij} \\in [1, 10]$ là điểm đánh giá của quốc gia $j$ ở tiêu chí $i$.

| Quốc gia ứng viên | Quy mô & Tăng trưởng (30%) | Thuế suất FTA (25%) | Mức độ cạnh tranh (20%) | Chi phí Logistics (15%) | Tương đồng văn hóa (10%) | Tổng điểm $S_j$ |
| --- | --- | --- | --- | --- | --- | --- |
| **Đức (EU — EVFTA)** | 9 × 0,30 = 2,70 | 9 × 0,25 = 2,25 | 6 × 0,20 = 1,20 | 6 × 0,15 = 0,90 | 5 × 0,10 = 0,50 | **7,55 (Ưu tiên 1)** |
| **Nhật Bản (CPTPP)** | 8 × 0,30 = 2,40 | 8 × 0,25 = 2,00 | 5 × 0,20 = 1,00 | 8 × 0,15 = 1,20 | 7 × 0,10 = 0,70 | **7,30 (Ưu tiên 2)** |
| **Thái Lan (ASEAN)** | 6 × 0,30 = 1,80 | 9 × 0,25 = 2,25 | 5 × 0,20 = 1,00 | 9 × 0,15 = 1,35 | 9 × 0,10 = 0,90 | **7,30 (Ưu tiên 2)** |

> [!EXAMPLE]
> **Tình huống thực tiễn — Doanh nghiệp Cà phê Đặc sản Việt Nam sàng lọc thị trường EU:**
> Sử dụng dữ liệu thứ cấp từ ITC Trade Map theo mã HS **090121** (cà phê rang chưa khử caffeine), một doanh nghiệp cà phê Đắk Lắk nhận thấy Đức là nước nhập khẩu cà phê lớn nhất châu Âu và hưởng thuế suất 0% theo EVFTA (so với thuế MFN 7,5% trước đây). Sau khi áp dụng Ma trận chấm điểm trọng số, Đức đạt 7,55 điểm — cao nhất trong 3 thị trường ứng viên — và được chọn làm thị trường mũi nhọn năm thứ nhất.

> [!TIP]
> Luôn kiểm tra **độ tin cậy và tính cập nhật** của dữ liệu thứ cấp quốc tế: so sánh chéo ít nhất 2 nguồn độc lập (ví dụ: ITC Trade Map và thống kê của Tổng cục Hải quan Việt Nam) vì số liệu xuất khẩu (FOB) và nhập khẩu (CIF) giữa hai nước thường có độ lệch do chi phí vận tải và trung chuyển.
> Nguồn: Philip R. Cateora et al. (2023), *International Marketing*, Chương 8; WTO Data Portal.

> [!WARNING]
> **Sai lầm hay gặp khi khảo sát đa quốc gia:** Dịch trực tiếp bảng hỏi bằng công cụ dịch máy mà không thực hiện *Back-Translation* (dịch ngược) và thử nghiệm trước (*Pre-test*) với người bản xứ dễ tạo ra những câu hỏi vô nghĩa hoặc gây xúc phạm văn hóa, làm hỏng hoàn toàn dữ liệu nghiên cứu.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i02_vid',
      moduleId: 'imk_m02',
      classId: IMKT_COURSE_ID,
      title: 'Video Học thuật Chương 2: Mô hình Văn hóa 6 Chiều của Hofstede',
      itemType: 'VIDEO',
      summary: '',
      contentText:
        'Video từ Business School 101 giải thích rõ ràng 6 chiều kích văn hóa của Geert Hofstede kèm ví dụ thực tiễn từ các tập đoàn quốc tế, giúp bạn vận dụng ngay vào việc phân tích thị trường mục tiêu.',
      externalUrl: 'https://www.youtube.com/watch?v=TX0fUAhBAfc',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i02_fc',
      moduleId: 'imk_m02',
      classId: IMKT_COURSE_ID,
      title: 'Flashcards Chương 2: Văn hóa Hofstede & Nghiên cứu Thị trường QT (6 thẻ)',
      itemType: 'FLASHCARDS',
      summary: '',
      contentText: 'Ghi nhớ nhanh 6 khái niệm trọng tâm về môi trường văn hóa, pháp lý và phương pháp nghiên cứu thị trường quốc tế.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        flashcards: [
          {
            id: 'imk_fc02_1',
            front: 'Khoảng cách quyền lực (Power Distance — PDI)',
            back: 'Mức độ mà các thành viên ít quyền lực hơn trong một quốc gia chấp nhận sự phân bổ quyền lực không đồng đều.',
            hint: 'Một trong 6 chiều kích văn hóa của Geert Hofstede.',
          },
          {
            id: 'imk_fc02_2',
            front: 'Né tránh bất định (Uncertainty Avoidance — UAI)',
            back: 'Mức độ con người trong một nền văn hóa cảm thấy bất an trước những tình huống mơ hồ, chưa biết trước và tìm cách giảm thiểu qua quy tắc, chứng nhận.',
            hint: 'Quốc gia có UAI cao (như Nhật Bản) rất coi trọng bảo hành và tiêu chuẩn kiểm định.',
          },
          {
            id: 'imk_fc02_3',
            front: 'Văn hóa Ngữ cảnh Cao vs Ngữ cảnh Thấp (Edward T. Hall)',
            back: 'Ngữ cảnh cao (Việt Nam, Nhật): giao tiếp gián tiếp, trọng quan hệ và ẩn ý. Ngữ cảnh thấp (Đức, Mỹ): giao tiếp trực diện, rõ ràng bằng lời nói và văn bản.',
            hint: 'High-Context vs Low-Context Culture.',
          },
          {
            id: 'imk_fc02_4',
            front: 'Thông luật (Common Law) vs Dân luật (Civil Law)',
            back: 'Common Law (Mỹ, Anh) dựa trên án lệ và hợp đồng cực kỳ chi tiết; Civil Law (Pháp, Đức, Việt Nam) dựa trên hệ thống bộ luật thành văn.',
            hint: 'Cần lưu ý khi soạn thảo hợp đồng đại lý và phân phối quốc tế.',
          },
          {
            id: 'imk_fc02_5',
            front: 'Kỹ thuật Dịch ngược (Back-Translation)',
            back: 'Dịch bảng hỏi từ ngôn ngữ gốc sang ngôn ngữ đích, sau đó nhờ một biên dịch viên độc lập dịch ngược lại ngôn ngữ gốc để kiểm tra sai lệch ý nghĩa.',
            hint: 'Bảo đảm tính tương đương ngôn ngữ trong nghiên cứu sơ cấp quốc tế.',
          },
          {
            id: 'imk_fc02_6',
            front: 'Ma trận Chấm điểm Trọng số (Weighted Market Screening)',
            back: 'Phương pháp định lượng tính tổng điểm hấp dẫn của các quốc gia ứng viên theo công thức tổng trọng số nhân điểm đánh giá từng tiêu chí.',
            hint: 'Giúp chọn lọc thị trường mục tiêu khách quan thay vì cảm tính.',
          },
        ],
      },
    },
    {
      id: 'imk_i02_quiz',
      moduleId: 'imk_m02',
      classId: IMKT_COURSE_ID,
      title: 'Quiz Chương 2: Môi trường & Nghiên cứu Thị trường Quốc tế (6 câu)',
      itemType: 'PRACTICE_QUIZ',
      summary: '',
      contentText: 'Đánh giá khả năng phân tích văn hóa Hofstede, môi trường pháp lý, kỹ thuật nghiên cứu và chấm điểm lựa chọn thị trường.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'imk_q02_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2: Môi trường & Nghiên cứu TT Quốc tế',
            content: 'Theo mô hình Hofstede, một thị trường có chỉ số Né tránh bất định (UAI) rất cao như Nhật Bản sẽ phản ứng tích cực nhất với yếu tố nào trong chiến lược Marketing?',
            options: [
              { id: 'a', text: 'Quảng cáo hài hước phá cách, bỏ qua thông số kỹ thuật' },
              { id: 'b', text: 'Chứng nhận chất lượng minh bạch, hướng dẫn sử dụng chi tiết và chính sách bảo hành rõ ràng' },
              { id: 'c', text: 'Thay đổi bao bì liên tục mỗi tháng mà không báo trước' },
              { id: 'd', text: 'Bán hàng không cần hợp đồng văn bản' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Khách hàng ở quốc gia có UAI cao rất cần sự chắc chắn, bằng chứng kiểm định và giảm thiểu rủi ro trước khi ra quyết định mua.',
          },
          {
            id: 'imk_q02_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2: Môi trường & Nghiên cứu TT Quốc tế',
            content: 'Trong phân loại văn hóa của Edward T. Hall, quốc gia nào sau đây là ví dụ điển hình của Văn hóa Ngữ cảnh Thấp (Low-Context Culture)?',
            options: [
              { id: 'a', text: 'Nhật Bản' },
              { id: 'b', text: 'Đức và Hoa Kỳ' },
              { id: 'c', text: 'Ả Rập Xê Út' },
              { id: 'd', text: 'Việt Nam' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Đức và Hoa Kỳ là các nền văn hóa ngữ cảnh thấp điển hình, nơi thông điệp được diễn đạt trực diện, rõ ràng và minh bạch trong văn bản.',
          },
          {
            id: 'imk_q02_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2: Môi trường & Nghiên cứu TT Quốc tế',
            content: 'Mục đích chính của kỹ thuật Dịch ngược (Back-Translation) trong nghiên cứu Marketing quốc tế là gì?',
            options: [
              { id: 'a', text: 'Giảm chi phí in ấn bảng hỏi khảo sát' },
              { id: 'b', text: 'Đảm bảo bảng hỏi ở ngôn ngữ đích giữ đúng ý nghĩa và sắc thái khái niệm so với bản gốc' },
              { id: 'c', text: 'Thay thế hoàn toàn việc thu thập dữ liệu thứ cấp' },
              { id: 'd', text: 'Tăng tốc độ dịch thuật bằng cách dùng một người dịch duy nhất' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Dịch ngược nhờ một biên dịch viên độc lập dịch bản dịch quay lại ngôn ngữ gốc giúp phát hiện kịp thời các lỗi sai lệch nghĩa hoặc thành ngữ văn hóa.',
          },
          {
            id: 'imk_q02_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2: Môi trường & Nghiên cứu TT Quốc tế',
            content: 'Khi xuất khẩu thực phẩm sang các quốc gia Hồi giáo (như Malaysia, Indonesia, UAE), doanh nghiệp Việt Nam phải đặc biệt lưu tâm đến hệ thống pháp lý và chứng nhận nào?',
            options: [
              { id: 'a', text: 'Thông luật (Common Law) và nhãn CE' },
              { id: 'b', text: 'Luật Thần quyền (Sharia) và chứng nhận Halal' },
              { id: 'c', text: 'Cơ chế CBAM của Liên minh châu Âu' },
              { id: 'd', text: 'Luật chống độc quyền Sherman Act' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Các nước Hồi giáo áp dụng quy định từ Luật Sharia đối với thực phẩm và mỹ phẩm; chứng nhận Halal là điều kiện bắt buộc để tiếp cận người tiêu dùng.',
          },
          {
            id: 'imk_q02_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2: Môi trường & Nghiên cứu TT Quốc tế',
            content: 'Một doanh nghiệp chấm điểm 2 thị trường theo 3 tiêu chí: Quy mô (trọng số 0,5), Thuế FTA (0,3) và Logistics (0,2). Thị trường A đạt điểm lần lượt (8; 6; 7), thị trường B đạt (7; 9; 6). Thị trường nào có tổng điểm hấp dẫn cao hơn?',
            options: [
              { id: 'a', text: 'Thị trường A (7,2 điểm) cao hơn thị trường B (7,4 điểm)' },
              { id: 'b', text: 'Thị trường B (7,4 điểm) cao hơn thị trường A (7,2 điểm)' },
              { id: 'c', text: 'Hai thị trường bằng nhau (7,3 điểm)' },
              { id: 'd', text: 'Thị trường A (7,6 điểm) cao hơn thị trường B (7,0 điểm)' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Điểm A = 8×0,5 + 6×0,3 + 7×0,2 = 4,0 + 1,8 + 1,4 = 7,2. Điểm B = 7×0,5 + 9×0,3 + 6×0,2 = 3,5 + 2,7 + 1,2 = 7,4. Vậy B cao hơn A.',
          },
          {
            id: 'imk_q02_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2: Môi trường & Nghiên cứu TT Quốc tế',
            content: 'Cơ sở dữ liệu công khai nào sau đây là nguồn dữ liệu thứ cấp uy tín hàng đầu để tra cứu kim ngạch xuất nhập khẩu toàn cầu theo mã HS 6 số?',
            options: [
              { id: 'a', text: 'ITC Trade Map và WTO Data Portal' },
              { id: 'b', text: 'Các bài đăng bình luận cá nhân trên mạng xã hội' },
              { id: 'c', text: 'Danh bạ điện thoại nội bộ doanh nghiệp' },
              { id: 'd', text: 'Khảo sát ý kiến 5 nhân viên trong công ty' },
            ],
            correctOptionIds: ['a'],
            explanation: 'ITC Trade Map và WTO Data Portal cung cấp dữ liệu thương mại chính thống theo mã HS cho hơn 200 quốc gia và vùng lãnh thổ.',
          },
        ],
      },
    },

    // =========================================================================
    // CHƯƠNG 3: PHƯƠNG PHÁP THÂM NHẬP & MỞ RỘNG THỊ TRƯỜNG THẾ GIỚI
    // =========================================================================
    {
      id: 'imk_i03_art1',
      moduleId: 'imk_m03',
      classId: IMKT_COURSE_ID,
      title: 'Bài 3.1: Ba Nhóm Phương thức Thâm nhập Thị trường Quốc tế (Xuất khẩu, Hợp đồng, FDI)',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Các Yếu tố Ảnh hưởng đến Lựa chọn Phương thức Thâm nhập

Lựa chọn **Phương thức Thâm nhập Thị trường** (*Market Entry Mode*) là một trong những quyết định chiến lược tốn kém và khó đảo ngược nhất trong Marketing quốc tế. Theo khung phân tích chuẩn, doanh nghiệp cần cân nhắc đồng thời hai nhóm nhân tố:
- **Nhân tố nội bộ:** Quy mô nguồn lực tài chính, kinh nghiệm quốc tế, bản chất sản phẩm (hàng hóa vật lý dễ vận chuyển vs dịch vụ đòi hỏi hiện diện trực tiếp) và mức độ mong muốn **kiểm soát** thương hiệu/công nghệ.
- **Nhân tố bên ngoài:** Quy mô và tốc độ tăng trưởng thị trường mục tiêu, rào cản thuế quan/phi thuế quan, mức độ rủi ro chính trị và quy định giới hạn tỷ lệ sở hữu nước ngoài (*Foreign Ownership Limit*).

Giữa các phương thức luôn tồn tại sự đánh đổi tuyến tính kinh điển giữa **Mức độ Cam kết Nguồn lực & Rủi ro** với **Quyền Kiểm soát & Tiềm năng Lợi nhuận**.

## 2. So sánh 3 Nhóm Phương thức Thâm nhập Thị trường

### Nhóm 1: Phương thức Xuất khẩu (*Exporting*)
Sản xuất tại Việt Nam và vận chuyển hàng hóa sang bán tại thị trường nước ngoài.
- **Xuất khẩu gián tiếp (*Indirect Exporting*):** Bán hàng thông qua các trung gian trong nước như Công ty Quản lý Xuất khẩu (EMC), Công ty Thương mại (ETC) hoặc đại lý thu mua nước ngoài. Rủi ro thấp nhất, vốn ít nhất, nhưng doanh nghiệp hoàn toàn không tiếp xúc được với người tiêu dùng cuối cùng.
- **Xuất khẩu trực tiếp (*Direct Exporting*):** Doanh nghiệp tự lập phòng xuất khẩu, đàm phán trực tiếp với nhà nhập khẩu/nhà phân phối nước ngoài hoặc mở chi nhánh bán hàng. Giúp tích lũy kinh nghiệm thị trường và giữ biên lợi nhuận cao hơn.

### Nhóm 2: Phương thức Hợp đồng (*Contractual Entry Modes*)
Chuyển giao tài sản vô hình (công nghệ, nhãn hiệu, mô hình vận hành) cho đối tác nước ngoài mà không cần đầu tư vốn sở hữu lớn:
- **Cấp phép (*Licensing*):** Bên cấp phép (*Licensor*) cho phép bên nhận phép (*Licensee*) sử dụng bằng sáng chế, nhãn hiệu hoặc bí quyết công nghệ để sản xuất và bán hàng tại nước sở tại, đổi lấy phí bản quyền (*Royalty Fee*). Nhược điểm lớn là nguy cơ tạo ra đối thủ cạnh tranh mới khi hết hạn hợp đồng.
- **Nhượng quyền thương mại (*Franchising*):** Hình thức chuyên sâu hơn của Licensing, phổ biến trong ngành dịch vụ/F&B (McDonald's, Highlands Coffee, Phở 24, Cộng Cà phê). Bên nhượng quyền không chỉ chuyển giao thương hiệu mà còn chuyển giao toàn bộ hệ thống vận hành, công thức, chuỗi cung ứng và kiểm soát chặt chất lượng.
- **Sản xuất theo hợp đồng (*Contract Manufacturing*):** Thuê nhà máy tại nước sở tại gia công sản phẩm (ví dụ: Nike, Apple thuê gia công tại Việt Nam và Trung Quốc) để tận dụng chi phí nhân công thấp và tránh thuế nhập khẩu.
- **Dự án chìa khóa trao tay (*Turnkey Projects*) & Hợp đồng quản lý (*Management Contracts*):** Phổ biến trong xây dựng hạ tầng, năng lượng và quản trị chuỗi khách sạn quốc tế (Marriott, Accor).

### Nhóm 3: Đầu tư Trực tiếp Nước ngoài (*Foreign Direct Investment — FDI*)
Doanh nghiệp trực tiếp bỏ vốn xây dựng hoặc mua lại cơ sở sản xuất/kinh doanh tại nước ngoài:
- **Liên doanh (*Joint Venture — JV*):** Góp vốn chung với đối tác địa phương để chia sẻ rủi ro tài chính, tận dụng mạng lưới phân phối và quan hệ pháp lý bản địa. Rủi ro lớn nhất là xung đột văn hóa quản trị và bất đồng chiến lược chia lợi nhuận.
- **Công ty 100% vốn nước ngoài (*Wholly Owned Subsidiary — WOS*):** Gồm hai hình thức: **Đầu tư mới (*Greenfield Investment*)** — tự xây dựng cơ sở từ đầu (kiểm soát tuyệt đối nhưng chậm thâm nhập), và **Mua bán – Sáp nhập (*M&A*)** — mua lại doanh nghiệp bản địa có sẵn thương hiệu và hệ thống phân phối (thâm nhập nhanh nhưng dễ gặp rủi ro tích hợp văn hóa hậu sáp nhập).

| Phương thức | Vốn & Rủi ro | Quyền kiểm soát | Tốc độ thâm nhập | Ví dụ tiêu biểu |
| --- | --- | --- | --- | --- |
| **Xuất khẩu trực tiếp** | Thấp – Trung bình | Trung bình | Nhanh | Thủy sản Minh Phú, Gạo Lộc Trời |
| **Licensing / Franchising** | Thấp | Trung bình (Franchising cao hơn) | Rất nhanh | Cộng Cà phê (Hàn Quốc, Malaysia), Trung Nguyên E-Coffee |
| **Liên doanh (JV)** | Trung bình – Cao | Chia sẻ (50/50 hoặc đa số) | Trung bình | Vinamilk – Del Monte (Philippines) |
| **WOS (Greenfield / M&A)** | Rất cao | Tuyệt đối (100%) | Chậm (Greenfield) / Nhanh (M&A) | Vinamilk mua Driftwood (Mỹ), Viettel (Metfone Campuchia) |

> [!EXAMPLE]
> **Tình huống thực tiễn — Cộng Cà phê dùng Nhượng quyền để tiến sang Hàn Quốc và Đông Nam Á:**
> Thay vì bỏ hàng triệu USD tự mở và vận hành hàng chục quán cà phê ở Seoul (WOS), Cộng Cà phê lựa chọn phương thức **Nhượng quyền thương mại (*Franchising*)** với đối tác bản địa am hiểu bất động sản và luật lao động Hàn Quốc. Nhờ đó, thương hiệu nhanh chóng mở rộng chuỗi cửa hàng với món cà phê cốt dừa đặc trưng mà vẫn kiểm soát chặt trải nghiệm không gian và chất lượng nguyên liệu.

> [!TIP]
> Khi đề xuất phương thức thâm nhập cho doanh nghiệp Việt Nam trong bài tập nhóm, hãy kiểm tra xem **nước mục tiêu có áp thuế nhập khẩu cao hay hàng rào nội địa hóa không** — nếu thuế nhập khẩu quá cao (ví dụ > 30%), Xuất khẩu thuần túy sẽ mất sức cạnh tranh và cần cân nhắc *Contract Manufacturing* hoặc *Joint Venture*.
> Nguồn: Charles W. L. Hill (2021), *Global Business Today*, Chương 13; Open Textbook Library, *International Business*.

> [!WARNING]
> **Rủi ro đánh mất công nghệ lõi trong Licensing & JV:** Doanh nghiệp sở hữu bí quyết công thức độc quyền hoặc công nghệ lõi tuyệt đối không nên chọn *Licensing* tại các quốc gia có thực thi quyền sở hữu trí tuệ yếu — vì bên nhận phép có thể sao chép công nghệ và trở thành đối thủ trực tiếp sau vài năm.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i03_art2',
      moduleId: 'imk_m03',
      classId: IMKT_COURSE_ID,
      title: 'Bài 3.2: Chiến lược Mở rộng (Thác nước vs Vòi phun), Rút lui & Tái thâm nhập Thị trường',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Chiến lược Mở rộng Thị trường Thế giới: Thác nước vs Vòi phun

Sau khi chọn được phương thức thâm nhập, doanh nghiệp phải quyết định **nhịp độ và trình tự mở rộng** sang các quốc gia tiếp theo. Trong Marketing quốc tế tồn tại hai mô hình chiến lược kinh điển:

### A. Chiến lược Thác nước (*Waterfall Strategy*)
Doanh nghiệp thâm nhập **tuần tự từng quốc gia (hoặc từng cụm thị trường) một**: bắt đầu từ thị trường phát triển/ưu tiên số 1, hoàn thiện sản phẩm, thu hồi dòng tiền và rút kinh nghiệm vận hành, rồi mới "đổ xuống" thị trường số 2, số 3.
- **Điều kiện áp dụng:** Vòng đời sản phẩm dài; doanh nghiệp bị giới hạn về vốn và nhân sự quản trị; chi phí thích nghi từng thị trường cao; rủi ro bị đối thủ sao chép ngay lập tức thấp.
- **Ưu điểm:** Giảm áp lực dòng tiền, tận dụng hiệu ứng học hỏi (*Learning Curve*) từ thị trường trước để giảm sai lầm ở thị trường sau.
- **Nhược điểm:** Mất lợi thế người đi đầu (*First-Mover Advantage*) ở các quốc gia chưa kịp đặt chân tới; tạo kẽ hở để đối thủ địa phương sao chép mô hình.

### B. Chiến lược Vòi phun (*Sprinkler Strategy*)
Doanh nghiệp tung sản phẩm và thâm nhập **đồng loạt nhiều quốc gia cùng một lúc** trong thời gian rất ngắn (ví dụ: Apple mở bán iPhone mới cùng lúc tại hàng chục quốc gia, hay các nền tảng SaaS/game ra mắt toàn cầu).
- **Điều kiện áp dụng:** Vòng đời sản phẩm ngắn (công nghệ, thời trang nhanh, phim ảnh); nguy cơ bị sao chép cực cao; doanh nghiệp có nguồn lực tài chính hùng hậu hoặc mạng lưới phân phối kỹ thuật số toàn cầu.
- **Ưu điểm:** Chiếm lĩnh thị phần nhanh, tạo tiếng vang truyền thông toàn cầu, ngăn chặn đối thủ sao chép và khóa chặt các nhà phân phối tốt nhất.
- **Nhược điểm:** Đòi hỏi nguồn vốn khổng lồ, áp lực chuỗi cung ứng cực lớn; nếu sản phẩm có lỗi thiết kế, khủng hoảng sẽ bùng phát đồng loạt trên toàn cầu.

## 2. Quyết định Rút lui (*Market Exit*) và Tái thâm nhập (*Re-entry*)

Thị trường quốc tế biến động không ngừng; ngay cả những tập đoàn hàng đầu thế giới cũng có lúc buộc phải rút lui để bảo toàn nguồn lực. **Rút lui thị trường không phải lúc nào cũng là thất bại**, mà có thể là một bước tái cấu trúc danh mục đầu tư chiến lược.

### Các nguyên nhân chính dẫn đến Rút lui thị trường:
1. **Hiệu quả tài chính kéo dài dưới kỳ vọng:** Biên lợi nhuận âm liên tục do cạnh tranh khốc liệt hoặc chi phí địa phương hóa quá cao.
2. **Cú sốc môi trường vĩ mô:** Chiến tranh, cấm vận kinh tế, lạm phát phi mã, biến động tỷ giá hoặc thay đổi chính sách thuế đột ngột.
3. **Sai lầm trong lựa chọn phương thức thâm nhập hoặc đối tác:** Đối tác liên doanh mâu thuẫn không thể hòa giải, hoặc chọn sai phân khúc khách hàng ngay từ đầu.
4. **Tái phân bổ nguồn lực toàn cầu:** Rút khỏi thị trường tăng trưởng chậm để dồn vốn cho các thị trường mới nổi tiềm năng hơn.

### Chiến lược Tái thâm nhập (*Re-entry Strategy*)
Nhiều thương hiệu từng rút lui đã quay lại thành công rực rỡ nhờ thay đổi mô hình kinh doanh, thời điểm hoặc phương thức thâm nhập (gọi là **Re-internationalization**). Để tái thâm nhập hiệu quả, doanh nghiệp cần:
- **Rút lui có trật tự (*Graceful Exit*):** Thanh toán đầy đủ nghĩa vụ thuế, bảo hành cho khách hàng cũ và đối tác địa phương nhằm bảo vệ uy tín thương hiệu cho ngày quay lại.
- **Học hỏi từ thất bại (*Organizational Learning*):** Thay đổi phương thức thâm nhập (ví dụ: chuyển từ tự vận hành WOS tốn kém sang nhượng quyền hoặc liên doanh với đối tác bản địa mạnh hơn).
- **Tái định vị sản phẩm & kênh phân phối:** Tận dụng thương mại điện tử xuyên biên giới để thăm dò lại sức mua với chi phí cố định thấp trước khi đầu tư lại hệ thống cửa hàng vật lý.

> [!EXAMPLE]
> **Tình huống thực tiễn — Chiến lược Thác nước của Viettel Global vs Chiến lược Vòi phun của Apple:**
> - **Viettel Global** áp dụng kỷ luật **Chiến lược Thác nước**: thành công tại Campuchia (Metfone, 2009) và Lào (Unitel) rồi mới từng bước mở rộng sang Haiti, Mozambique, Đông Timor, Peru, Burundi, Tanzania và Myanmar — dùng lợi nhuận và kinh nghiệm hạ tầng từ thị trường trước để nuôi thị trường sau.
> - **Apple** áp dụng **Chiến lược Vòi phun** mỗi mùa ra mắt iPhone mới nhằm tối đa hóa doanh thu trong vòng đời 12 tháng và ngăn đối thủ chiếm sóng truyền thông.

> [!TIP]
> Với phần lớn doanh nghiệp xuất khẩu Việt Nam (quy mô vừa và nhỏ), **Chiến lược Thác nước (Waterfall)** là lựa chọn an toàn và thực tế hơn — hãy chinh phục vững chắc một thị trường "bàn đạp" (như Nhật Bản hoặc Đức) để tạo chứng chỉ uy tín rồi mới mở rộng sang các nước lân cận trong khối.
> Nguồn: Philip R. Cateora et al. (2023), *International Marketing*, Chương 11; Nguyễn Đông Phong (2017), *Marketing quốc tế*.

> [!WARNING]
> **Đừng rút lui theo kiểu "đem con bỏ chợ":** Bỏ mặc dịch vụ hậu mãi hoặc tranh chấp pháp lý với nhà phân phối khi rút khỏi một quốc gia sẽ hủy hoại uy tín của doanh nghiệp trên toàn khu vực — đặc biệt trong thời đại mạng xã hội và đánh giá trực tuyến xuyên biên giới.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i03_vid',
      moduleId: 'imk_m03',
      classId: IMKT_COURSE_ID,
      title: 'Video Học thuật Chương 3: Các Chiến lược Thâm nhập Thị trường Toàn cầu',
      itemType: 'VIDEO',
      summary: '',
      contentText:
        'Video phân tích ưu, nhược điểm của các phương thức thâm nhập thị trường quốc tế từ Xuất khẩu, Licensing, Franchising, Liên doanh (JV) đến Công ty 100% vốn nước ngoài (WOS).',
      externalUrl: 'https://www.youtube.com/watch?v=9-8-FEyNGlE',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i03_fc',
      moduleId: 'imk_m03',
      classId: IMKT_COURSE_ID,
      title: 'Flashcards Chương 3: Thâm nhập & Mở rộng Thị trường Thế giới (6 thẻ)',
      itemType: 'FLASHCARDS',
      summary: '',
      contentText: 'Ôn nhanh 6 khái niệm về các phương thức thâm nhập, Greenfield vs M&A và chiến lược Thác nước vs Vòi phun.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        flashcards: [
          {
            id: 'imk_fc03_1',
            front: 'Cấp phép (Licensing)',
            back: 'Hợp đồng cho phép đối tác nước ngoài sử dụng bằng sáng chế, nhãn hiệu hoặc bí quyết công nghệ để sản xuất và tiêu thụ sản phẩm đổi lấy phí bản quyền (Royalty).',
            hint: 'Thuộc nhóm phương thức Hợp đồng; rủi ro tạo ra đối thủ mới.',
          },
          {
            id: 'imk_fc03_2',
            front: 'Nhượng quyền thương mại (Franchising)',
            back: 'Chuyển giao trọn gói thương hiệu, mô hình kinh doanh, quy trình vận hành và tiêu chuẩn chất lượng cho đối tác nước ngoài; phổ biến trong F&B và dịch vụ.',
            hint: 'Mức độ kiểm soát chất lượng chặt chẽ hơn Licensing.',
          },
          {
            id: 'imk_fc03_3',
            front: 'Liên doanh (Joint Venture — JV)',
            back: 'Thành lập pháp nhân mới tại nước ngoài bằng vốn góp chung giữa doanh nghiệp nước ngoài và đối tác bản địa nhằm chia sẻ rủi ro và tận dụng lợi thế địa phương.',
            hint: 'Rủi ro lớn nhất là xung đột quản trị và chia lợi nhuận.',
          },
          {
            id: 'imk_fc03_4',
            front: 'Greenfield Investment vs M&A (trong WOS)',
            back: 'Greenfield là tự xây dựng cơ sở mới từ đầu (kiểm soát văn hóa tốt nhưng chậm); M&A là mua lại doanh nghiệp bản địa có sẵn (vào thị trường nhanh nhưng khó tích hợp).',
            hint: 'Hai cách hình thành Công ty 100% vốn nước ngoài.',
          },
          {
            id: 'imk_fc03_5',
            front: 'Chiến lược Thác nước (Waterfall Strategy)',
            back: 'Mở rộng tuần tự từng quốc gia một, dùng kinh nghiệm và dòng tiền từ thị trường trước để làm bàn đạp cho thị trường sau.',
            hint: 'Phù hợp khi nguồn lực hạn chế và vòng đời sản phẩm dài.',
          },
          {
            id: 'imk_fc03_6',
            front: 'Chiến lược Vòi phun (Sprinkler Strategy)',
            back: 'Tung sản phẩm đồng loạt vào nhiều quốc gia cùng một thời điểm nhằm chiếm lĩnh thị phần nhanh và ngăn đối thủ sao chép.',
            hint: 'Phù hợp với sản phẩm công nghệ có vòng đời ngắn.',
          },
        ],
      },
    },
    {
      id: 'imk_i03_quiz',
      moduleId: 'imk_m03',
      classId: IMKT_COURSE_ID,
      title: 'Quiz Chương 3: Phương pháp Thâm nhập & Mở rộng Thị trường (6 câu)',
      itemType: 'PRACTICE_QUIZ',
      summary: '',
      contentText: 'Kiểm tra khả năng so sánh 3 nhóm phương thức thâm nhập, Greenfield vs M&A và chiến lược mở rộng.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'imk_q03_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3: Phương pháp Thâm nhập Thị trường',
            content: 'Phương thức thâm nhập nào sau đây đòi hỏi mức cam kết nguồn lực vốn cao nhất nhưng đồng thời mang lại quyền kiểm soát tuyệt đối nhất?',
            options: [
              { id: 'a', text: 'Xuất khẩu gián tiếp qua EMC' },
              { id: 'b', text: 'Cấp phép (Licensing)' },
              { id: 'c', text: 'Công ty 100% vốn nước ngoài (Wholly Owned Subsidiary — WOS)' },
              { id: 'd', text: 'Xuất khẩu trực tiếp qua đại lý' },
            ],
            correctOptionIds: ['c'],
            explanation: 'WOS đòi hỏi doanh nghiệp tự chịu 100% vốn đầu tư và rủi ro nhưng nắm toàn quyền kiểm soát công nghệ, thương hiệu và chiến lược.',
          },
          {
            id: 'imk_q03_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Phương pháp Thâm nhập Thị trường',
            content: 'Rủi ro chiến lược lớn nhất khi một doanh nghiệp công nghệ cao sử dụng phương thức Cấp phép (Licensing) tại một quốc gia có bảo hộ sở hữu trí tuệ yếu là gì?',
            options: [
              { id: 'a', text: 'Chi phí xây dựng nhà máy ban đầu quá lớn' },
              { id: 'b', text: 'Mất bí quyết công nghệ và vô tình nuôi dưỡng đối thủ cạnh tranh mới' },
              { id: 'c', text: 'Phải gánh chịu toàn bộ thuế nhập khẩu thành phẩm' },
              { id: 'd', text: 'Không thể thu bất kỳ khoản phí bản quyền nào' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Bên nhận phép có thể học hỏi công nghệ cốt lõi và sau khi kết thúc hợp đồng trở thành đối thủ cạnh tranh trực tiếp với bên cấp phép.',
          },
          {
            id: 'imk_q03_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Phương pháp Thâm nhập Thị trường',
            content: 'So với đầu tư mới hoàn toàn (Greenfield Investment), hình thức Mua bán – Sáp nhập (M&A) có ưu điểm nổi bật nào?',
            options: [
              { id: 'a', text: 'Tốc độ thâm nhập thị trường nhanh nhờ thừa hưởng ngay thương hiệu, khách hàng và hệ thống phân phối có sẵn' },
              { id: 'b', text: 'Không bao giờ gặp xung đột văn hóa doanh nghiệp' },
              { id: 'c', text: 'Luôn tốn ít tiền hơn xuất khẩu gián tiếp' },
              { id: 'd', text: 'Không cần tuân thủ luật cạnh tranh của nước sở tại' },
            ],
            correctOptionIds: ['a'],
            explanation: 'M&A giúp doanh nghiệp nhanh chóng sở hữu thị phần, nhà máy và kênh phân phối bản địa thay vì mất nhiều năm xây mới từ đầu.',
          },
          {
            id: 'imk_q03_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Phương pháp Thâm nhập Thị trường',
            content: 'Một chuỗi trà sữa Việt Nam muốn mở rộng nhanh sang 5 quốc gia Đông Nam Á với nguồn vốn tự có hạn chế nhưng cần đảm bảo đồng nhất công thức và nhận diện cửa hàng. Phương thức nào phù hợp nhất?',
            options: [
              { id: 'a', text: 'Dự án chìa khóa trao tay (Turnkey Project)' },
              { id: 'b', text: 'Nhượng quyền thương mại (Franchising)' },
              { id: 'c', text: 'Xuất khẩu gián tiếp' },
              { id: 'd', text: 'Đầu tư Greenfield 100% vốn' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Franchising cho phép mở rộng nhanh bằng vốn của đối tác nhận quyền bản địa trong khi vẫn kiểm soát chặt chuẩn mực vận hành và thương hiệu.',
          },
          {
            id: 'imk_q03_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3: Phương pháp Thâm nhập Thị trường',
            content: 'Chiến lược mở rộng thị trường quốc tế nào phù hợp nhất cho sản phẩm công nghệ có vòng đời rất ngắn và nguy cơ bị đối thủ sao chép cao?',
            options: [
              { id: 'a', text: 'Chiến lược Thác nước (Waterfall)' },
              { id: 'b', text: 'Chiến lược Vòi phun (Sprinkler)' },
              { id: 'c', text: 'Chiến lược Rút lui từng phần' },
              { id: 'd', text: 'Chiến lược Xuất khẩu thụ động' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Chiến lược Vòi phun giúp ra mắt đồng loạt trên nhiều thị trường để khai thác tối đa vòng đời ngắn và chiếm lợi thế người đi đầu.',
          },
          {
            id: 'imk_q03_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3: Phương pháp Thâm nhập Thị trường',
            content: 'Vì sao doanh nghiệp quyết định rút lui khỏi một thị trường quốc tế vẫn nên thực hiện "Rút lui có trật tự" (Graceful Exit)?',
            options: [
              { id: 'a', text: 'Để giữ uy tín thương hiệu, hoàn tất nghĩa vụ pháp lý/bảo hành và mở đường cho khả năng tái thâm nhập (Re-entry) trong tương lai' },
              { id: 'b', text: 'Để tăng tối đa chi phí tồn kho tại nước sở tại' },
              { id: 'c', text: 'Vì luật WTO cấm mọi doanh nghiệp rời bỏ thị trường nước ngoài' },
              { id: 'd', text: 'Để chuyển đổi ngay sang hình thức xuất khẩu gián tiếp trong 24 giờ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Rút lui có trật tự bảo vệ danh tiếng toàn cầu và quan hệ với chính quyền/đối tác địa phương, tạo tiền đề thuận lợi nếu doanh nghiệp tái thâm nhập sau này.',
          },
        ],
      },
    },

    // =========================================================================
    // CHƯƠNG 4: CHIẾN LƯỢC SẢN PHẨM QUỐC TẾ
    // =========================================================================
    {
      id: 'imk_i04_art1',
      moduleId: 'imk_m04',
      classId: IMKT_COURSE_ID,
      title: 'Bài 4.1: Tiêu chuẩn hóa vs Thích nghi hóa & 5 Chiến lược Sản phẩm Quốc tế của Keegan',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Cấu trúc Ba Cấp độ của Sản phẩm Quốc tế

Trong Marketing quốc tế, sản phẩm không chỉ là vật thể hữu hình mà gồm 3 lớp giá trị cần được rà soát kỹ khi vượt biên giới:
1. **Lớp sản phẩm cốt lõi (*Core Product*):** Lợi ích chức năng cơ bản (ví dụ: giải khát, giữ ấm, di chuyển). Lớp này thường dễ tiêu chuẩn hóa nhất.
2. **Lớp sản phẩm hữu hình (*Actual Product*):** Kiểu dáng, kích cỡ, công thức hương vị, bao bì, nhãn hiệu, thông số kỹ thuật (điện áp 110V ở Mỹ/Nhật vs 220V ở Việt Nam/EU). Lớp này thường đòi hỏi thích nghi theo quy định pháp luật và văn hóa.
3. **Lớp sản phẩm gia tăng (*Augmented Product*):** Bảo hành, lắp đặt, dịch vụ hậu mãi, hướng dẫn sử dụng đa ngôn ngữ và chứng nhận phát triển bền vững (ESG/Fairtrade).

## 2. Cuộc tranh luận Tiêu chuẩn hóa (*Standardization*) vs Thích nghi hóa (*Adaptation*)

Mọi nhà quản trị Marketing quốc tế đều phải giải bài toán cân bằng giữa hai thái cực:
- **Tiêu chuẩn hóa (*Standardization*):** Cung cấp cùng một sản phẩm trên nhiều quốc gia nhằm tối đa hóa **lợi thế kinh tế theo quy mô** (*Economies of Scale*), giảm chi phí R&D, mua nguyên liệu tập trung và xây dựng hình ảnh thương hiệu toàn cầu nhất quán (điển hình: chip bán dẫn, máy bay Boeing, điện thoại iPhone).
- **Thích nghi hóa (*Adaptation*):** Điều chỉnh sản phẩm để đáp ứng đặc thù từng thị trường, gồm hai mức độ:
  - *Thích nghi bắt buộc (Mandatory Adaptation):* Do luật pháp, tiêu chuẩn kỹ thuật, khí hậu, ngôn ngữ nhãn mác hoặc tôn giáo (tay lái nghịch tại Nhật/Anh/Thái Lan; chứng nhận Halal tại Indonesia; giới hạn dư lượng thuốc bảo vệ thực vật MRL tại EU).
  - *Thích nghi tự nguyện (Discretionary Adaptation):* Do doanh nghiệp chủ động điều chỉnh nhằm đáp ứng thị hiếu, khẩu vị hoặc sức mua địa phương (ví dụ: Oreo giảm ngọt và ra vị trà xanh Matcha tại Nhật Bản và Trung Quốc).

## 3. Năm Chiến lược Sản phẩm – Truyền thông Quốc tế của Warren Keegan

Warren J. Keegan xây dựng ma trận kinh điển kết hợp giữa quyết định **Sản phẩm** và **Thông điệp truyền thông**, tạo ra 5 lựa chọn chiến lược:

| Chiến lược Keegan | Sản phẩm | Truyền thông | Khi nào áp dụng? | Ví dụ thực tiễn |
| --- | --- | --- | --- | --- |
| **1. Mở rộng trực tiếp** (*Straight Extension*) | Giữ nguyên | Giữ nguyên | Nhu cầu & điều kiện sử dụng giống nhau toàn cầu. | Coca-Cola bản gốc, iPhone, đồng hồ Rolex |
| **2. Thích nghi truyền thông** (*Communication Adaptation*) | Giữ nguyên | Thay đổi | Cùng sản phẩm nhưng công dụng/động cơ mua khác nhau theo văn hóa. | Xe đạp (phương tiện đi lại ở nước đang phát triển vs thiết bị thể thao ở Mỹ) |
| **3. Thích nghi sản phẩm** (*Product Adaptation*) | Thay đổi | Giữ nguyên | Nhu cầu tương đồng nhưng điều kiện sử dụng/khẩu vị/luật pháp khác nhau. | McDonald's giữ thông điệp vui vẻ nhưng đổi sang Burger gà/chay (McAloo Tikki) tại Ấn Độ |
| **4. Thích nghi kép** (*Dual Adaptation*) | Thay đổi | Thay đổi | Cả điều kiện sử dụng lẫn động cơ văn hóa đều khác biệt sâu sắc. | Bột giặt điều chỉnh công thức cho máy giặt nước lạnh & đổi kịch bản quảng cáo gia đình bản địa |
| **5. Phát minh sản phẩm** (*Product Invention*) | Tạo mới hoàn toàn | Tạo mới | Thị trường có nhu cầu mới mà sản phẩm hiện tại không đáp ứng được (hoặc quá đắt). | Máy lọc nước năng lượng mặt trời giá rẻ cho vùng nông thôn châu Phi |

> [!EXAMPLE]
> **Tình huống thực tiễn — Chiến lược Thích nghi sản phẩm của Chinsu & Phở ăn liền Việt Nam tại Nhật Bản:**
> Khi đưa tương ớt Chinsu và phở ăn liền vào hệ thống siêu thị Nhật Bản, doanh nghiệp Việt Nam không thể giữ nguyên công thức nội địa (*Straight Extension*). Sản phẩm phải trải qua **thích nghi bắt buộc** (loại bỏ phụ gia không nằm trong danh mục cho phép của Bộ Y tế Nhật Bản, ghi nhãn thành phần tiếng Nhật chuẩn xác) và **thích nghi tự nguyện** (điều chỉnh độ cay thanh hơn, đóng gói dung tích nhỏ phù hợp hộ gia đình độc thân tại Tokyo).

> [!TIP]
> Xu hướng hiện đại không còn là "Tiêu chuẩn hóa hoàn toàn" hay "Thích nghi hoàn toàn", mà là **Tư duy Mô-đun (Modularization / Glocalization)**: chuẩn hóa 80% nền tảng cốt lõi bên trong để tiết kiệm chi phí, và tùy biến 20% lớp vỏ ngoài (hương vị, ngôn ngữ, bao bì) cho từng quốc gia.
> Nguồn: Philip R. Cateora et al. (2023), *International Marketing*, Chương 13; OpenStax *Principles of Marketing*.

> [!WARNING]
> **Chi phí ẩn của việc "Thích nghi quá đà":** Tùy biến quá nhiều biến thể sản phẩm cho những thị trường quy mô nhỏ sẽ làm phình to chi phí thiết kế, quản lý tồn kho (SKU proliferation) và bào mòn toàn bộ biên lợi nhuận xuất khẩu.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i04_art2',
      moduleId: 'imk_m04',
      classId: IMKT_COURSE_ID,
      title: 'Bài 4.2: Bao bì, Nhãn hiệu Quốc tế & Hiệu ứng Xuất xứ Quốc gia (COO)',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Quyết định Bao bì và Ghi nhãn Quốc tế (*International Packaging & Labeling*)

Trên thị trường quốc tế, bao bì không chỉ đóng vai trò **bảo vệ vật lý** hàng hóa trong suốt hành trình vận tải đa phương thức (chống ẩm mốc trên tàu biển, chịu va đập container) mà còn là **"người bán hàng thầm lặng"** và **tài liệu tuân thủ pháp lý**:
- **Quy chuẩn môi trường & Bao bì xanh:** Thị trường EU, Nhật Bản và Bắc Mỹ áp dụng quy định Trách nhiệm Mở rộng của Nhà sản xuất (*EPR*), yêu cầu bao bì dễ tái chế, hạn chế nhựa dùng một lần và ghi rõ ký hiệu phân loại rác.
- **Kích cỡ đóng gói theo hành vi mua sắm:** Tại Mỹ (nhà rộng, đi siêu thị ô tô 1 lần/tuần), bao bì cỡ đại (*Family Pack*) bán chạy; tại Nhật Bản và nhiều nước châu Á (căn hộ nhỏ, mua sắm hàng ngày), bao bì cỡ nhỏ hoặc gói dùng một lần (*Sachet*) lại chiếm ưu thế.
- **Ngôn ngữ & Biểu tượng văn hóa trên nhãn:** Nhiều quốc gia bắt buộc ghi nhãn song ngữ (Canada: Anh – Pháp; Bỉ: Pháp – Hà Lan). Màu sắc và con số trên bao bì cần tránh điều cấm kỵ (tránh số 4 tại Nhật/Trung Quốc/Hàn Quốc vì đồng âm với "tử"; lưu ý sắc thái màu trắng/vàng/tím tùy nền văn hóa).

## 2. Chiến lược Nhãn hiệu Quốc tế (*Global Branding vs Local Branding*)

Doanh nghiệp bước ra thế giới phải chọn một trong 3 kiến trúc thương hiệu:
1. **Thương hiệu toàn cầu (*Global Brand*):** Giữ cùng một tên gọi, logo và định vị trên toàn thế giới (Apple, Samsung, VinFast, Trung Nguyên Legend). Tận dụng hiệu ứng lan tỏa truyền thông xuyên biên giới và tiết kiệm chi phí đăng ký/quản trị thương hiệu.
2. **Thương hiệu địa phương (*Local Brand*):** Sử dụng tên gọi khác nhau tại từng quốc gia để gần gũi với ngôn ngữ bản địa hoặc tránh rủi ro phát âm khó/nghĩa xấu (ví dụ: kem Wall's của Unilever có tên Algida ở Ý, Langnese ở Đức, Ola ở Hà Lan; xe Honda Fit tại Nhật/Mỹ nhưng đổi thành Honda Jazz tại châu Âu và Đông Nam Á).
3. **Thương hiệu kết hợp (*Hybrid / Endorsed Brand*):** Dùng thương hiệu mẹ toàn cầu bảo chứng cho dòng sản phẩm mang tên địa phương (ví dụ: *Nestlé Milo*, *Vinamilk AngkorMilk*).

Đặc biệt, doanh nghiệp xuất khẩu **phải đăng ký bảo hộ nhãn hiệu quốc tế sớm** thông qua **Hệ thống Madrid (WIPO)** trước khi công bố sản phẩm tại nước ngoài để tránh nạn "đầu cơ thương hiệu" (*Trademark Squatting* — như bài học mất tên miền/nhãn hiệu trước đây của cà phê Trung Nguyên, kẹo dừa Bến Tre hay gạo ST25 tại một số thị trường).

## 3. Hiệu ứng Xuất xứ Quốc gia (*Country-of-Origin Effect — COO*)

**Hiệu ứng Xuất xứ Quốc gia (COO)** là tác động của hình ảnh, danh tiếng và định kiến về quốc gia sản xuất ("Made in ...") lên nhận thức chất lượng và quyết định mua hàng của người tiêu dùng nước ngoài.
- **COO Tích cực (*Positive COO*):** Đồng hồ Thụy Sĩ, ô tô Đức, mỹ phẩm Hàn Quốc, đồ điện tử Nhật Bản, nước hoa Pháp — cho phép doanh nghiệp định giá cao (*Price Premium*) ngay cả khi người tiêu dùng chưa từng dùng thử sản phẩm.
- **COO Trung tính hoặc Bất lợi (*Negative/Weak COO*):** Khi quốc gia xuất xứ chưa nổi tiếng về ngành hàng công nghệ cao hoặc hàng xa xỉ, người tiêu dùng có xu hướng nghi ngờ chất lượng và đòi hỏi mức giá rẻ hơn.

### Chiến lược khắc phục COO yếu cho Doanh nghiệp Xuất khẩu Việt Nam:
1. **Nhấn mạnh lợi thế xuất xứ tự nhiên ở ngành hàng mạnh:** Việt Nam có COO rất tốt về cà phê, hạt điều, hồ tiêu, thủy sản và thủ công mỹ nghệ — hãy gắn liền với **Chỉ dẫn địa lý** (*Geographical Indication*) và câu chuyện nông nghiệp bền vững.
2. **Bảo chứng bằng chứng nhận & giải thưởng quốc tế:** Đạt chuẩn *USDA Organic, EU Organic, ASC/MSC* (thủy sản), *Red Dot Design Award* hoặc giải *Gạo ngon nhất thế giới* (ST25) giúp xóa tan định kiến chất lượng.
3. **Liên minh thương hiệu (*Co-branding*) & Chiến lược "Designed in / Powered by":** Hợp tác với các studio thiết kế châu Âu (như Pininfarina thiết kế ngoại thất cho VinFast) hoặc dùng linh kiện từ đối tác uy tín toàn cầu để nâng tầm nhận thức thương hiệu.

> [!EXAMPLE]
> **Tình huống thực tiễn — Bài học bảo hộ nhãn hiệu Gạo ST25 tại Mỹ và Úc:**
> Sau khi gạo ST25 đạt giải "Gạo ngon nhất thế giới" năm 2019, nhiều doanh nghiệp nước ngoài tại Mỹ và Úc đã nhanh tay nộp đơn đăng ký độc quyền nhãn hiệu ST25 trước khi chủ sở hữu Việt Nam kịp đăng ký. Vụ việc gióng lên hồi chuông cảnh báo về tầm quan trọng sống còn của việc đăng ký nhãn hiệu quốc tế song song với chiến lược xuất khẩu.

> [!TIP]
> Để đánh giá xem tên thương hiệu Việt Nam có phù hợp làm *Global Brand* hay không, hãy áp dụng bài kiểm tra **3 tiêu chí**: (1) Người bản xứ có phát âm được dễ dàng không? (2) Tên gọi có vô tình mang nghĩa tiêu cực hay hài hước bằng ngôn ngữ nước mục tiêu không? (3) Có khả năng đăng ký bảo hộ hợp pháp tại WIPO hay không?
> Nguồn: Philip R. Cateora et al. (2023), *International Marketing*, Chương 13; WIPO Madrid System.

> [!WARNING]
> **Cẩn trọng với gian lận xuất xứ (*Origin Fraud*):** Trong bối cảnh căng thẳng thương mại và thuế chống lẩn tránh, việc gắn nhãn "Made in Vietnam" cho hàng hóa chỉ qua công đoạn đóng gói đơn giản mà không đạt hàm lượng giá trị khu vực (*RVC*) theo quy tắc xuất xứ FTA sẽ dẫn tới phạt nặng, tịch thu hàng và mất uy tín cả ngành hàng quốc gia (**CLO6**).`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i04_vid',
      moduleId: 'imk_m04',
      classId: IMKT_COURSE_ID,
      title: 'Video Học thuật Chương 4: Tiêu chuẩn hóa vs Thích nghi hóa trong Marketing Toàn cầu',
      itemType: 'VIDEO',
      summary: '',
      contentText:
        'Video phân tích sự đánh đổi giữa Tiêu chuẩn hóa (Standardization) và Thích nghi hóa (Adaptation) trong chiến lược sản phẩm toàn cầu kèm các tình huống thực tế của thương hiệu lớn.',
      externalUrl: 'https://www.youtube.com/watch?v=cfX0yhvmub4',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i04_fc',
      moduleId: 'imk_m04',
      classId: IMKT_COURSE_ID,
      title: 'Flashcards Chương 4: Sản phẩm Quốc tế, Keegan & COO (6 thẻ)',
      itemType: 'FLASHCARDS',
      summary: '',
      contentText: 'Ôn tập nhanh 6 khái niệm về Tiêu chuẩn hóa, 5 chiến lược Keegan, bao bì quốc tế và Hiệu ứng Xuất xứ Quốc gia (COO).',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        flashcards: [
          {
            id: 'imk_fc04_1',
            front: 'Thích nghi bắt buộc (Mandatory Adaptation)',
            back: 'Sự điều chỉnh sản phẩm do yêu cầu cưỡng chế của pháp luật, tiêu chuẩn kỹ thuật (điện áp, an toàn thực phẩm), khí hậu hoặc tôn giáo tại nước nhập khẩu.',
            hint: 'Khác với Thích nghi tự nguyện (Discretionary Adaptation).',
          },
          {
            id: 'imk_fc04_2',
            front: 'Mở rộng trực tiếp (Straight Extension — Keegan)',
            back: 'Giữ nguyên cả sản phẩm lẫn thông điệp truyền thông khi đưa sang thị trường nước ngoài.',
            hint: 'Chiến lược số 1 của Keegan — tiết kiệm chi phí nhất.',
          },
          {
            id: 'imk_fc04_3',
            front: 'Thích nghi truyền thông (Communication Adaptation)',
            back: 'Giữ nguyên sản phẩm vật lý nhưng thay đổi thông điệp định vị/quảng cáo vì người tiêu dùng nước ngoài sử dụng sản phẩm vì động cơ khác.',
            hint: 'Ví dụ: Xe đạp là phương tiện đi lại vs thiết bị tập thể thao.',
          },
          {
            id: 'imk_fc04_4',
            front: 'Thích nghi kép (Dual Adaptation)',
            back: 'Điều chỉnh đồng thời cả sản phẩm vật lý lẫn chiến dịch truyền thông để phù hợp với sự khác biệt sâu sắc về điều kiện sử dụng và văn hóa.',
            hint: 'Chiến lược tốn kém hơn nhưng hiệu quả khi thị trường khác biệt lớn.',
          },
          {
            id: 'imk_fc04_5',
            front: 'Hiệu ứng Xuất xứ Quốc gia (Country-of-Origin — COO)',
            back: 'Tác động của hình ảnh quốc gia sản xuất ("Made in ...") lên cảm nhận chất lượng và mức độ sẵn sàng chi trả của người tiêu dùng nước ngoài.',
            hint: 'Có thể khắc phục COO yếu bằng chứng nhận quốc tế và Co-branding.',
          },
          {
            id: 'imk_fc04_6',
            front: 'Hệ thống Madrid (WIPO)',
            back: 'Cơ chế đăng ký bảo hộ nhãn hiệu quốc tế cho phép doanh nghiệp nộp một đơn duy nhất để bảo hộ thương hiệu tại hơn 130 quốc gia thành viên.',
            hint: 'Biện pháp phòng ngừa nạn đầu cơ thương hiệu (Trademark Squatting).',
          },
        ],
      },
    },
    {
      id: 'imk_i04_quiz',
      moduleId: 'imk_m04',
      classId: IMKT_COURSE_ID,
      title: 'Quiz Chương 4: Chiến lược Sản phẩm Quốc tế (6 câu)',
      itemType: 'PRACTICE_QUIZ',
      summary: '',
      contentText: 'Kiểm tra khả năng áp dụng ma trận 5 chiến lược Keegan, bao bì quốc tế, thương hiệu toàn cầu và hiệu ứng COO.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'imk_q04_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4: Chiến lược Sản phẩm Quốc tế',
            content: 'Việc một hãng sản xuất đồ gia dụng Việt Nam phải chuyển đổi phích cắm và điện áp từ 220V sang 110V khi xuất khẩu sang Nhật Bản thuộc loại điều chỉnh nào?',
            options: [
              { id: 'a', text: 'Thích nghi tự nguyện (Discretionary Adaptation)' },
              { id: 'b', text: 'Thích nghi bắt buộc (Mandatory Adaptation)' },
              { id: 'c', text: 'Mở rộng trực tiếp (Straight Extension)' },
              { id: 'd', text: 'Phát minh sản phẩm (Product Invention)' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Tiêu chuẩn điện áp và phích cắm là yêu cầu kỹ thuật bắt buộc để sản phẩm có thể sử dụng và lưu hành hợp pháp tại Nhật Bản.',
          },
          {
            id: 'imk_q04_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4: Chiến lược Sản phẩm Quốc tế',
            content: 'Một thương hiệu giữ nguyên hoàn toàn công thức trà xanh đóng chai nhưng tại Việt Nam quảng cáo là "giải nhiệt mùa hè", còn tại châu Âu lại định vị là "thức uống chống oxy hóa ít đường cho giới văn phòng". Đây là chiến lược nào của Keegan?',
            options: [
              { id: 'a', text: 'Mở rộng trực tiếp (Straight Extension)' },
              { id: 'b', text: 'Thích nghi truyền thông (Communication Adaptation)' },
              { id: 'c', text: 'Thích nghi sản phẩm (Product Adaptation)' },
              { id: 'd', text: 'Thích nghi kép (Dual Adaptation)' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Sản phẩm giữ nguyên nhưng thông điệp truyền thông được điều chỉnh theo động cơ tiêu dùng khác nhau — đó là Communication Adaptation.',
          },
          {
            id: 'imk_q04_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4: Chiến lược Sản phẩm Quốc tế',
            content: 'Tại Ấn Độ, McDonald’s giữ nguyên định vị thương hiệu thân thiện toàn cầu nhưng thay thịt bò bằng nhân khoai tây và thịt gà (McAloo Tikki, Chicken Maharaja Mac). Đây là ví dụ của chiến lược nào?',
            options: [
              { id: 'a', text: 'Thích nghi sản phẩm (Product Adaptation)' },
              { id: 'b', text: 'Mở rộng trực tiếp (Straight Extension)' },
              { id: 'c', text: 'Tiêu chuẩn hóa tuyệt đối' },
              { id: 'd', text: 'Xuất khẩu gián tiếp' },
            ],
            correctOptionIds: ['a'],
            explanation: 'McDonald’s điều chỉnh thành phần sản phẩm để tôn trọng văn hóa/tôn giáo địa phương trong khi giữ nguyên định vị truyền thông.',
          },
          {
            id: 'imk_q04_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4: Chiến lược Sản phẩm Quốc tế',
            content: 'Hiệu ứng Xuất xứ Quốc gia (Country-of-Origin Effect — COO) phản ánh điều gì?',
            options: [
              { id: 'a', text: 'Chi phí vận tải biển giữa hai cảng xuất và nhập' },
              { id: 'b', text: 'Ảnh hưởng của hình ảnh và danh tiếng quốc gia sản xuất đến nhận thức chất lượng và quyết định mua của khách hàng' },
              { id: 'c', text: 'Tỷ giá quy đổi giữa đồng nội tệ và USD' },
              { id: 'd', text: 'Thời gian lưu kho tại cảng đích' },
            ],
            correctOptionIds: ['b'],
            explanation: 'COO mô tả cách nhãn "Made in ..." tác động tích cực hoặc tiêu cực đến đánh giá chất lượng của người tiêu dùng nước ngoài.',
          },
          {
            id: 'imk_q04_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4: Chiến lược Sản phẩm Quốc tế',
            content: 'Giải pháp nào sau đây giúp doanh nghiệp Việt Nam khắc phục Hiệu ứng Xuất xứ Quốc gia (COO) còn yếu khi xuất khẩu sang thị trường cao cấp EU/Mỹ?',
            options: [
              { id: 'a', text: 'Che giấu xuất xứ hàng hóa trái quy định hải quan' },
              { id: 'b', text: 'Đạt các chứng nhận chất lượng/bền vững quốc tế (EU Organic, ASC, ISO), hợp tác thiết kế/Co-branding và bảo hộ chỉ dẫn địa lý' },
              { id: 'c', text: 'Luôn bán giá thấp hơn giá thành để thu hút khách' },
              { id: 'd', text: 'Chỉ bán hàng không có nhãn mác' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Chứng nhận quốc tế, giải thưởng uy tín và hợp tác thương hiệu là các tín hiệu bảo chứng chất lượng minh bạch giúp vượt qua định kiến COO.',
          },
          {
            id: 'imk_q04_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4: Chiến lược Sản phẩm Quốc tế',
            content: 'Vì sao doanh nghiệp xuất khẩu cần nộp đơn đăng ký nhãn hiệu qua Hệ thống Madrid (WIPO) trước khi đẩy mạnh quảng bá tại nước ngoài?',
            options: [
              { id: 'a', text: 'Để được miễn 100% thuế nhập khẩu vào mọi quốc gia' },
              { id: 'b', text: 'Để ngăn chặn nạn đầu cơ thương hiệu (Trademark Squatting) và bảo vệ quyền sở hữu độc quyền tại nhiều nước chỉ qua một đầu mối' },
              { id: 'c', text: 'Để thay thế chứng nhận xuất xứ hàng hóa (C/O)' },
              { id: 'd', text: 'Để tự động được phân phối vào hệ thống siêu thị toàn cầu' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Quyền nhãn hiệu mang tính lãnh thổ; nếu không đăng ký sớm qua hệ thống quốc tế như Madrid, đối tượng khác có thể đăng ký trước tại nước sở tại và kiện ngược chính chủ sở hữu.',
          },
        ],
      },
    },

    // =========================================================================
    // CHƯƠNG 5: CHIẾN LƯỢC GIÁ QUỐC TẾ
    // =========================================================================
    {
      id: 'imk_i05_art1',
      moduleId: 'imk_m05',
      classId: IMKT_COURSE_ID,
      title: 'Bài 5.1: Yếu tố Tác động Giá Quốc tế, Hiện tượng Leo thang Giá & Chiến lược Định giá',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Các Yếu tố Đặc thù Tác động đến Định giá Quốc tế

Trong 4P quốc tế, **Giá (*Price*)** là công cụ duy nhất tạo ra doanh thu trực tiếp và cũng là yếu tố dễ bị tổn thương nhất trước biến động vĩ mô. Ngoài 3 yếu tố nền tảng như Marketing nội địa (chi phí, cầu thị trường, đối thủ cạnh tranh), nhà quản trị xuất khẩu phải tính thêm 5 biến số quốc tế:
1. **Chi phí xuyên biên giới:** Cước vận tải quốc tế (biển/hàng không), bảo hiểm hàng hóa, thuế xuất/nhập khẩu, phí thông quan và chi phí điều chỉnh sản phẩm theo tiêu chuẩn nước sở tại.
2. **Biến động tỷ giá hối đoái (*Exchange Rate Fluctuation*):** Khi đồng USD hoặc EUR giảm giá so với VND, doanh thu quy đổi về VND của nhà xuất khẩu Việt Nam bị thu hẹp nếu không điều chỉnh giá bán hoặc sử dụng công cụ phòng ngừa rủi ro tỷ giá (*Hedging*).
3. **Lạm phát ở nước nhập khẩu:** Tại các quốc gia lạm phát cao, doanh nghiệp cần định giá theo ngoại tệ mạnh (USD/EUR), rút ngắn thời hạn tín dụng thương mại hoặc ký điều khoản điều chỉnh giá định kỳ.
4. **Cấu trúc kênh phân phối đa tầng:** Nhiều thị trường (như Nhật Bản) có chuỗi trung gian nhiều lớp, mỗi lớp cộng thêm biên lợi nhuận (*Markup*), đẩy giá bán lẻ lên rất cao.
5. **Quy định kiểm soát giá & Thuế chống bán phá giá của chính phủ nước sở tại.**

## 2. Hiện tượng Leo thang Giá (*Price Escalation*) và Công thức Định lượng

**Leo thang giá (*Price Escalation*)** là hiện tượng giá bán lẻ của sản phẩm xuất khẩu tại thị trường nước ngoài bị đẩy lên **cao bất thường** so với giá bán tại thị trường nội địa do sự cộng dồn theo cấp số nhân của cước vận tải, thuế nhập khẩu (tính trên giá CIF) và biên lợi nhuận của nhiều tầng trung gian.

Giả sử giá xuất xưởng là $P_0$, chi phí vận tải + bảo hiểm quốc tế là $F$, thuế suất nhập khẩu là $t$ (tính trên giá CIF = $P_0 + F$), biên lợi nhuận nhà nhập khẩu là $m_1$, nhà bán buôn là $m_2$, nhà bán lẻ là $m_3$ (tính theo tỷ lệ cộng thêm trên giá vốn đầu vào của từng khâu):

$$P_{\\text{bán lẻ}} = (P_0 + F) \\cdot (1 + t) \\cdot (1 + m_1) \\cdot (1 + m_2) \\cdot (1 + m_3)$$

### Bảng minh họa Hiện tượng Leo thang Giá (1 thùng cà phê hòa tan xuất khẩu):

| Cấu phần chi phí | Bán tại Nội địa (USD) | Xuất khẩu truyền thống (USD) | Ghi chú tính toán |
| --- | :---: | :---: | --- |
| Giá xuất xưởng ($P_0$) | 10,00 | 10,00 | Chi phí sản xuất + lãi nhà máy |
| Vận tải biển & Bảo hiểm ($F$) | 0,00 | 2,00 | Giá CIF = 12,00 USD |
| Thuế nhập khẩu ($t = 15\\%$ trên CIF) | 0,00 | 1,80 | Giá sau thuế = 13,80 USD |
| Lãi nhà nhập khẩu ($m_1 = 20\\%$) | — | 2,76 | Giá giao bán buôn = 16,56 USD |
| Lãi nhà bán buôn ($m_2 = 15\\%$) | 1,50 | 2,48 | Nội địa: 11,50 USD; XK: 19,04 USD |
| Lãi nhà bán lẻ ($m_3 = 40\\%$) | 4,60 | 7,62 | Nội địa: 16,10 USD; XK: 26,66 USD |
| **Giá bán lẻ cuối cùng** | **16,10 USD** | **26,66 USD** | **Cao hơn 65,6% so với nội địa!** |

### Năm Biện pháp Giảm thiểu Leo thang Giá:
1. **Rút ngắn kênh phân phối:** Loại bỏ bớt tầng trung gian (bán trực tiếp cho chuỗi siêu thị hoặc qua thương mại điện tử xuyên biên giới).
2. **Giảm giá xuất xưởng tính thuế hoặc tách linh kiện (*CKD/SKD*):** Xuất khẩu dạng linh kiện rời hoặc hàng xá (bồn lớn) sang nước nhập khẩu rồi mới đóng gói/lắp ráp để hưởng mức thuế nhập khẩu nguyên liệu thấp hơn thành phẩm.
3. **Tận dụng tối đa ưu đãi thuế quan FTA (C/O Form EUR.1, CPTPP, D):** Đưa $t$ từ 15% về 0% giúp hạ giá bán lẻ theo hiệu ứng số nhân.
4. **Thay đổi phân loại mã HS hợp pháp hoặc tối ưu thiết kế bao bì nhẹ** để giảm cước vận tải $F$.
5. **Sản xuất hoặc gia công ngay tại nước nhập khẩu** (*Contract Manufacturing / FDI*) khi rào cản thuế quan quá cao.

## 3. Ba Chiến lược Định giá Toàn cầu Cốt lõi

- **Định giá Tiêu chuẩn hóa (*Ethnocentric / Standardized Pricing*):** Bán cùng một mức giá xuất xưởng (cộng cước và thuế thực tế) cho mọi quốc gia. Đơn giản nhưng bỏ qua sức mua và mức độ cạnh tranh từng nước.
- **Định giá Theo thị trường (*Polycentric / Market-Based Pricing*):** Trao quyền cho từng thị trường tự định giá dựa trên sức mua và đối thủ bản địa. Tối ưu doanh thu địa phương nhưng dễ làm nảy sinh **Thị trường xám (*Gray Market*)** nếu chênh lệch giá giữa các nước quá lớn.
- **Định giá Geocentric (Hành lang giá — *Price Corridor*):** Xác định khung giá mục tiêu toàn cầu có biên độ chênh lệch hợp lý giữa các quốc gia (đủ nhỏ để ngăn buôn lậu hàng song song nhưng đủ linh hoạt để thích nghi với sức mua địa phương).

> [!EXAMPLE]
> **Tình huống thực tiễn — Tận dụng EVFTA giảm hiệu ứng Leo thang giá của Giày da & Cà phê rang xay Việt Nam:**
> Trước khi EVFTA có hiệu lực, cà phê rang xay Việt Nam chịu thuế nhập khẩu 7,5–9% vào EU, khiến giá kệ bị đội lên hơn 12% sau khi qua các tầng phân phối. Khi EVFTA đưa thuế suất về 0% (với chứng nhận xuất xứ hợp lệ), cùng một mức giá xuất xưởng $P_0$, giá bán lẻ tại siêu thị Đức giảm trực tiếp gần 10%, giúp sản phẩm Việt cạnh tranh ngang ngửa với thương hiệu rang xay bản địa.

> [!TIP]
> Trong các bài toán trắc nghiệm và tự luận Chương 5, hãy nhớ rằng **thuế nhập khẩu luôn tính trên giá CIF ($P_0 + F$)**, còn phần cộng lãi (*Markup*) của các tầng trung gian luôn nhân nối tiếp nhau theo chuỗi — chỉ cần giảm 1 tầng trung gian hoặc đưa thuế về 0% sẽ tạo ra hiệu ứng giảm giá bán lẻ lớn hơn nhiều so với con số phần trăm ban đầu.
> Nguồn: Philip R. Cateora et al. (2023), *International Marketing*, Chương 18; WTO Tariff & Trade Data.

> [!WARNING]
> **Bẫy định giá theo chi phí toàn bộ (*Full-Cost Pricing*) khi mới xuất khẩu:** Nếu doanh nghiệp cộng toàn bộ định phí quản lý nội địa vào giá xuất khẩu mà không xét đến mức giá trần của đối thủ tại nước nhập khẩu, sản phẩm sẽ bị định giá quá cao và không thể bán được dù chất lượng tốt.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i05_art2',
      moduleId: 'imk_m05',
      classId: IMKT_COURSE_ID,
      title: 'Bài 5.2: Thị trường Xám (Gray Market), Chống Bán phá giá (Dumping) & Giá Chuyển giao',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Thị trường Xám (*Gray Market / Parallel Imports*)

**Thị trường xám** (hay *Nhập khẩu song song — Parallel Imports*) là hiện tượng **hàng hóa chính hãng** (không phải hàng giả!) được các thương nhân không được ủy quyền mua tại một quốc gia có giá bán thấp rồi tự ý vận chuyển sang bán lại ở một quốc gia khác có giá bán cao hơn, bỏ qua hệ thống nhà phân phối chính thức của hãng.

### Nguyên nhân & Hệ lụy của Thị trường xám:
- **Nguyên nhân:** Do chênh lệch giá quá lớn giữa các quốc gia (lớn hơn chi phí vận tải + thuế nhập khẩu), kết hợp với biến động tỷ giá đột ngột hoặc chính sách chiết khấu sản lượng quá cao cho một số nhà phân phối khu vực.
- **Hệ lụy:** Phá vỡ cấu trúc giá và làm mất lòng tin của hệ thống đại lý chính hãng; gây tổn hại hình ảnh thương hiệu khi hàng xám không tương thích bảo hành, thiếu hướng dẫn sử dụng tiếng bản địa hoặc bị bảo quản kém (mỹ phẩm, thực phẩm chức năng, sữa bột).

### Biện pháp kiểm soát Thị trường xám:
1. **Thiết lập Hành lang giá (*Price Corridor*):** Thu hẹp khoảng cách giá giữa các thị trường lân cận xuống dưới ngưỡng chi phí vận chuyển song song.
2. **Khác biệt hóa sản phẩm & bảo hành theo khu vực:** Điều chỉnh bao bì, ngôn ngữ, mã vạch theo dõi (*Track & Trace QR*) và chỉ áp dụng bảo hành chính hãng cho mã phân phối hợp lệ tại quốc gia đó.
3. **Ký điều khoản hạn chế tái xuất trong hợp đồng phân phối** (trong giới hạn luật cạnh tranh cho phép) và giám sát đơn hàng tăng đột biến bất thường từ một thị trường nhỏ.

## 2. Bán phá giá (*Dumping*) và Phòng ngừa Kiện Chống bán phá giá (*Anti-dumping*)

Theo Hiệp định Chống bán phá giá của **WTO**, một doanh nghiệp bị coi là **bán phá giá (*Dumping*)** khi xuất khẩu hàng hóa sang nước khác với mức giá **thấp hơn Giá trị thông thường (*Normal Value*)** — thường là giá bán sản phẩm tương tự tại thị trường nội địa của nước xuất khẩu (hoặc thấp hơn chi phí sản xuất toàn bộ) — và gây ra thiệt hại đáng kể cho ngành sản xuất nội địa của nước nhập khẩu.

Biên độ phá giá (*Dumping Margin*) được xác định theo công thức:

$$\\text{Biên độ phá giá (\\%)} = \\frac{P_{\\text{nội địa (Normal Value)}} - P_{\\text{xuất khẩu (Ex-factory)}}}{P_{\\text{xuất khẩu (Ex-factory)}}} \\times 100\\%$$

### Ba dạng Bán phá giá phổ biến:
- **Bán phá giá thời vụ / đột xuất (*Sporadic Dumping*):** Bán xả hàng tồn kho dư thừa ra nước ngoài trong thời gian ngắn để không làm sập giá nội địa.
- **Bán phá giá trục lợi / hủy diệt (*Predatory Dumping*):** Chủ ý bán lỗ để tiêu diệt đối thủ bản địa tại nước nhập khẩu rồi sau đó nâng giá độc quyền (bị luật pháp quốc tế nghiêm cấm).
- **Bán phá giá liên tục (*Persistent Dumping*):** Duy trì giá xuất khẩu thấp hơn giá nội địa lâu dài nhờ tận dụng chi phí biên thấp (*Marginal Cost Pricing*) khi thị trường nước ngoài có độ co giãn cầu theo giá cao hơn nội địa.

### Biện pháp Phòng ngừa cho Doanh nghiệp Xuất khẩu Việt Nam:
Nhiều ngành hàng xuất khẩu chủ lực của Việt Nam (tôm, cá tra, mật ong, thép, gỗ dán, lốp xe) thường xuyên đối mặt với các vụ kiện chống bán phá giá tại Mỹ và EU. Doanh nghiệp cần:
- Duy trì **hệ thống sổ sách kế toán chuẩn mực quốc tế (IFRS/VAS minh bạch)** để chứng minh chi phí sản xuất thực tế khi cơ quan điều tra nước ngoài sang thẩm tra.
- **Đa dạng hóa thị trường xuất khẩu** và tránh tăng trưởng kim ngạch quá đột ngột vào một thị trường duy nhất trong thời gian ngắn.
- Nâng cấp chất lượng, định vị thương hiệu cao hơn thay vì cạnh tranh thuần túy bằng giá rẻ.

## 3. Giá Chuyển giao (*Transfer Pricing*) và Hàng đổi hàng (*Countertrade*)

- **Giá chuyển giao (*Transfer Pricing*):** Mức giá mua bán nội bộ hàng hóa/dịch vụ giữa công ty mẹ và các công ty con ở nhiều quốc gia khác nhau. Các tập đoàn đa quốc gia phải tuân thủ **Nguyên tắc Giao dịch độc lập (*Arm's Length Principle*)** của OECD — tuyệt đối không lạm dụng giá chuyển giao để chuyển giá, trốn thuế thu nhập doanh nghiệp (**CLO6**).
- **Thương mại đối lưu (*Countertrade*):** Bao gồm Hàng đổi hàng (*Barter*), Mua đối lưu (*Counterpurchase*) và Bồi hoàn (*Offset*) — hữu ích khi xuất khẩu sang các quốc gia đang thiếu hụt ngoại tệ mạnh hoặc bị hạn chế chuyển đổi tiền tệ.

> [!EXAMPLE]
> **Tình huống thực tiễn — Doanh nghiệp Thủy sản Việt Nam vượt rào kiện Chống bán phá giá tại Mỹ:**
> Trong các kỳ rà soát hành chính thuế chống bán phá giá (POR) đối với cá tra và tôm Việt Nam tại thị trường Hoa Kỳ, những doanh nghiệp như Vĩnh Hoàn hay Minh Phú đạt được mức thuế suất 0% hoặc rất thấp nhờ **hợp tác đầy đủ với Bộ Thương mại Mỹ (DOC)**, lưu trữ chứng từ chi phí thức ăn – con giống – chế biến minh bạch từng lô hàng và đẩy mạnh sản phẩm giá trị gia tăng (tẩm bột, chế biến sẵn) thay vì chỉ bán nguyên liệu thô.

> [!TIP]
> Khi xây dựng chiến lược giá cho bài tập nhóm, luôn kiểm tra **mối quan hệ giữa giá xuất khẩu và giá nội địa**: nếu giá xuất khẩu (quy về giá xuất xưởng) thấp hơn giá bán nội địa, hãy cảnh báo ngay rủi ro bị khởi kiện chống bán phá giá theo quy định của WTO.
> Nguồn: WTO Anti-Dumping Agreement; Charles W. L. Hill (2022), *International Business*; OpenStax *Business Ethics*.

> [!WARNING]
> **Tuyệt đối không nhầm lẫn Hàng thị trường xám với Hàng giả (*Counterfeit Goods*):** Hàng thị trường xám là hàng **chính hãng 100%** nhưng đi qua kênh phân phối không được ủy quyền; còn hàng giả là hàng nhái xâm phạm quyền sở hữu trí tuệ — cách xử lý pháp lý cho hai hiện tượng này hoàn toàn khác nhau.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i05_vid',
      moduleId: 'imk_m05',
      classId: IMKT_COURSE_ID,
      title: 'Video Học thuật Chương 5: Hiện tượng Leo thang Giá & Khung Định giá Quốc tế',
      itemType: 'VIDEO',
      summary: '',
      contentText:
        'Video từ MasteringMHAMBA phân tích cơ chế cộng dồn chi phí gây ra hiện tượng Leo thang giá (Price Escalation) và các biện pháp điều chỉnh chiến lược giá trên thị trường toàn cầu.',
      externalUrl: 'https://www.youtube.com/watch?v=C0cqem0RBV4',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i05_fc',
      moduleId: 'imk_m05',
      classId: IMKT_COURSE_ID,
      title: 'Flashcards Chương 5: Chiến lược Giá Quốc tế & Phòng vệ Thương mại (6 thẻ)',
      itemType: 'FLASHCARDS',
      summary: '',
      contentText: 'Ôn nhanh 6 thuật ngữ định giá quốc tế: Price Escalation, Gray Market, Dumping, Price Corridor, Transfer Pricing và Countertrade.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        flashcards: [
          {
            id: 'imk_fc05_1',
            front: 'Leo thang giá (Price Escalation)',
            back: 'Hiện tượng giá bán lẻ sản phẩm xuất khẩu tại nước ngoài cao vọt so với nội địa do sự cộng dồn theo cấp số nhân của cước vận tải, thuế nhập khẩu và biên lợi nhuận nhiều tầng trung gian.',
            hint: 'Giảm bằng cách rút ngắn kênh, tận dụng FTA (thuế 0%) hoặc xuất CKD.',
          },
          {
            id: 'imk_fc05_2',
            front: 'Thị trường xám (Gray Market / Parallel Imports)',
            back: 'Kênh phân phối không được hãng ủy quyền mua hàng chính hãng ở nước giá rẻ rồi bán lại ở nước giá cao nhằm hưởng chênh lệch.',
            hint: 'Là hàng chính hãng, KHÔNG phải hàng giả (Counterfeit).',
          },
          {
            id: 'imk_fc05_3',
            front: 'Hành lang giá (Price Corridor)',
            back: 'Chiến lược định giá Geocentric quy định biên độ chênh lệch giá tối đa giữa các thị trường để vừa thích nghi sức mua vừa ngăn chặn thị trường xám.',
            hint: 'Cân bằng giữa định giá tiêu chuẩn hóa và định giá theo thị trường.',
          },
          {
            id: 'imk_fc05_4',
            front: 'Bán phá giá (Dumping)',
            back: 'Hành vi bán hàng xuất khẩu với mức giá thấp hơn giá trị thông thường tại thị trường nội địa nước xuất khẩu (hoặc dưới giá thành), gây thiệt hại cho ngành sản xuất nước nhập khẩu.',
            hint: 'Có thể dẫn đến thuế chống bán phá giá (Anti-dumping duty).',
          },
          {
            id: 'imk_fc05_5',
            front: 'Giá chuyển giao (Transfer Pricing)',
            back: 'Giá mua bán hàng hóa, dịch vụ nội bộ giữa công ty mẹ và các công ty con ở nhiều quốc gia khác nhau; phải tuân thủ nguyên tắc giao dịch độc lập (Arm’s Length Principle).',
            hint: 'Lạm dụng chuyển giá để trốn thuế vi phạm pháp luật và đạo đức CLO6.',
          },
          {
            id: 'imk_fc05_6',
            front: 'Thương mại đối lưu (Countertrade)',
            back: 'Các hình thức thanh toán quốc tế trao đổi hàng hóa/dịch vụ thay cho một phần hoặc toàn bộ tiền mặt (Barter, Counterpurchase, Offset) khi nước mua thiếu ngoại tệ mạnh.',
            hint: 'Giải pháp thương mại linh hoạt tại các thị trường hạn chế ngoại hối.',
          },
        ],
      },
    },
    {
      id: 'imk_i05_quiz',
      moduleId: 'imk_m05',
      classId: IMKT_COURSE_ID,
      title: 'Quiz Chương 5: Chiến lược Giá Quốc tế (6 câu)',
      itemType: 'PRACTICE_QUIZ',
      summary: '',
      contentText: 'Kiểm tra khả năng tính toán Leo thang giá, nhận diện Thị trường xám, Chống bán phá giá và Giá chuyển giao.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'imk_q05_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5: Chiến lược Giá Quốc tế',
            content: 'Một lô hàng có giá xuất xưởng 100 USD, cước vận tải + bảo hiểm quốc tế 20 USD (CIF = 120 USD), thuế nhập khẩu 10% (tính trên CIF), nhà nhập khẩu cộng lãi 25% và nhà bán lẻ cộng lãi 20%. Giá bán lẻ cuối cùng tại nước nhập khẩu là bao nhiêu?',
            options: [
              { id: 'a', text: '175,00 USD' },
              { id: 'b', text: '198,00 USD' },
              { id: 'c', text: '185,00 USD' },
              { id: 'd', text: '165,00 USD' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Giá bán lẻ = (100 + 20) × (1 + 0,10) × (1 + 0,25) × (1 + 0,20) = 120 × 1,1 × 1,25 × 1,2 = 132 × 1,5 = 198,00 USD.',
          },
          {
            id: 'imk_q05_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5: Chiến lược Giá Quốc tế',
            content: 'Biện pháp nào sau đây KHÔNG giúp giảm thiểu hiện tượng Leo thang giá (Price Escalation)?',
            options: [
              { id: 'a', text: 'Rút ngắn số tầng trung gian trong kênh phân phối' },
              { id: 'b', text: 'Tận dụng chứng nhận xuất xứ FTA để hưởng thuế nhập khẩu 0%' },
              { id: 'c', text: 'Xuất khẩu dạng linh kiện rời (CKD) để lắp ráp tại nước nhập khẩu' },
              { id: 'd', text: 'Tăng thêm nhiều lớp đại lý trung gian trước khi giao tới siêu thị' },
            ],
            correctOptionIds: ['d'],
            explanation: 'Thêm nhiều tầng trung gian làm tăng biên lợi nhuận cộng dồn theo cấp số nhân, khiến hiện tượng leo thang giá càng nghiêm trọng hơn.',
          },
          {
            id: 'imk_q05_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5: Chiến lược Giá Quốc tế',
            content: 'Phát biểu nào sau đây mô tả ĐÚNG NHẤT về Thị trường xám (Gray Market)?',
            options: [
              { id: 'a', text: 'Hoạt động buôn bán hàng giả, hàng nhái nhãn hiệu nổi tiếng' },
              { id: 'b', text: 'Hoạt động bán hàng chính hãng thông qua kênh không được hãng ủy quyền nhằm hưởng chênh lệch giá giữa các quốc gia' },
              { id: 'c', text: 'Hoạt động xuất khẩu hàng hóa chịu thuế suất 0% theo EVFTA' },
              { id: 'd', text: 'Hoạt động định giá thấp hơn chi phí sản xuất để triệt tiêu đối thủ' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Hàng thị trường xám (nhập khẩu song song) là hàng chính hãng thật nhưng đi qua kênh không được ủy quyền do chênh lệch giá giữa các thị trường.',
          },
          {
            id: 'imk_q05_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5: Chiến lược Giá Quốc tế',
            content: 'Để vừa hạn chế Thị trường xám vừa giữ độ linh hoạt nhất định theo sức mua từng nước, tập đoàn đa quốc gia nên áp dụng chiến lược định giá nào?',
            options: [
              { id: 'a', text: 'Định giá theo Hành lang giá (Price Corridor / Geocentric)' },
              { id: 'b', text: 'Bán phá giá hủy diệt (Predatory Dumping)' },
              { id: 'c', text: 'Để mỗi quốc gia tự định giá chênh lệch gấp 3 lần nhau' },
              { id: 'd', text: 'Không niêm yết giá trên toàn cầu' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Hành lang giá kiểm soát mức chênh lệch giá giữa các thị trường ở dưới ngưỡng đủ tạo lợi nhuận cho giới nhập khẩu song song.',
          },
          {
            id: 'imk_q05_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5: Chiến lược Giá Quốc tế',
            content: 'Theo quy định của WTO, một doanh nghiệp xuất khẩu có nguy cơ bị áp thuế Chống bán phá giá (Anti-dumping) khi nào?',
            options: [
              { id: 'a', text: 'Bán hàng tại nước ngoài cao hơn 50% so với giá trong nước' },
              { id: 'b', text: 'Xuất khẩu với giá thấp hơn giá trị thông thường tại thị trường nội địa và gây thiệt hại đáng kể cho ngành sản xuất nước nhập khẩu' },
              { id: 'c', text: 'Bán hàng thông qua sàn thương mại điện tử xuyên biên giới' },
              { id: 'd', text: 'Tăng chi phí quảng cáo tại thị trường nước ngoài' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Hai điều kiện cấu thành bán phá giá để áp thuế phòng vệ gồm: biên độ phá giá dương (giá XK < giá trị thông thường) và có thiệt hại đáng kể cho ngành nội địa nước nhập khẩu.',
          },
          {
            id: 'imk_q05_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5: Chiến lược Giá Quốc tế',
            content: 'Nguyên tắc Giao dịch độc lập (Arm’s Length Principle) của OECD được áp dụng để kiểm soát vấn đề đạo đức và pháp lý nào trong định giá quốc tế?',
            options: [
              { id: 'a', text: 'Giá chuyển giao nội bộ (Transfer Pricing) nhằm ngăn chặn hành vi chuyển giá trốn thuế' },
              { id: 'b', text: 'Định giá khuyến mại giờ vàng tại siêu thị bán lẻ' },
              { id: 'c', text: 'Phí vận chuyển nội địa từ kho ra bến xe' },
              { id: 'd', text: 'Định giá đấu giá tác phẩm nghệ thuật' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Arm’s Length Principle yêu cầu giá giao dịch nội bộ giữa các công ty liên kết xuyên biên giới phải tương đương giá giao dịch giữa các bên độc lập trên thị trường.',
          },
        ],
      },
    },

    // =========================================================================
    // CHƯƠNG 6: PHÂN PHỐI SẢN PHẨM QUỐC TẾ
    // =========================================================================
    {
      id: 'imk_i06_art1',
      moduleId: 'imk_m06',
      classId: IMKT_COURSE_ID,
      title: 'Bài 6.1: Cấu trúc Kênh Phân phối Quốc tế (EMC, ETC, Piggybacking) & Nhân tố Ảnh hưởng',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Đặc thù của Hệ thống Kênh Phân phối Quốc tế

**Kênh phân phối quốc tế (*International Distribution Channel*)** là tập hợp các tổ chức độc lập hoặc trực thuộc tham gia đưa sản phẩm từ nhà sản xuất ở quốc gia này đến người tiêu dùng cuối cùng ở quốc gia khác. Khác với phân phối nội địa, kênh quốc tế gồm **3 mắt xích liên kết**:
1. **Tổ chức xuất khẩu của người bán** (Phòng xuất khẩu tại Việt Nam).
2. **Kênh kết nối giữa hai quốc gia** (Vận tải quốc tế, hải quan, nhà nhập khẩu/đại lý trung gian).
3. **Kênh phân phối nội địa tại nước nhập khẩu** (Nhà bán buôn, chuỗi siêu thị, cửa hàng tiện lợi, sàn thương mại điện tử nước sở tại).

Cấu trúc kênh phân phối thay đổi rất mạnh giữa các quốc gia: **hệ thống bán lẻ tập trung cao** tại Mỹ, Đức, Pháp (nơi vài chuỗi lớn như Walmart, Aldi, Carrefour, Costco chi phối thị trường — kênh ngắn nhưng quyền lực mặc cả của nhà bán lẻ cực lớn) đối lập với **hệ thống bán lẻ phân mảnh** tại nhiều nước đang phát triển và Nhật Bản truyền thống (kênh dài, nhiều tầng bán buôn).

## 2. Sáu Nhân tố Quyết định Thiết kế Kênh Phân phối Quốc tế (Khung 6C)

Nhà quản trị Marketing quốc tế dùng **Mô hình 6C** để lựa chọn cấu trúc kênh tối ưu:
1. **Cost (Chi phí):** Chi phí thiết lập kênh ban đầu và chi phí duy trì vận hành (hoa hồng, chiết khấu, đào tạo đại lý).
2. **Capital (Yêu cầu vốn):** Mở chi nhánh bán hàng trực tiếp tốn vốn cố định lớn; dùng đại lý hưởng hoa hồng tốn ít vốn hơn.
3. **Control (Quyền kiểm soát):** Kênh càng ngắn (bán trực tiếp) thì quyền kiểm soát giá bán lẻ, trưng bày và trải nghiệm thương hiệu càng cao.
4. **Coverage (Độ phủ thị trường):** Khả năng tiếp cận rộng khắp về mặt địa lý và phân khúc khách hàng mục tiêu (đặc biệt quan trọng với hàng tiêu dùng nhanh FMCG).
5. **Character (Đặc tính sản phẩm & thị trường):** Hàng dễ hỏng (trái cây tươi, thủy sản đông lạnh) hoặc máy móc kỹ thuật phức tạp đòi hỏi kênh ngắn và năng lực bảo quản/bảo hành chuyên sâu.
6. **Continuity (Tính liên tục & Cam kết dài hạn):** Mức độ trung thành của trung gian — nhiều nhà phân phối nước ngoài chỉ mặn mà khi sản phẩm bán chạy và sẵn sàng bỏ rơi hãng khi gặp khó khăn.

## 3. Các Loại hình Trung gian Quốc tế Chủ chốt

### A. Trung gian ở Nước xuất khẩu (Xuất khẩu gián tiếp)
- **Công ty Quản lý Xuất khẩu (*Export Management Company — EMC*):** Đóng vai trò như "phòng xuất khẩu thuê ngoài" cho nhiều doanh nghiệp SME không cạnh tranh trực tiếp với nhau, hoạt động theo hoa hồng hoặc mua đứt bán đoạn.
- **Công ty Thương mại Xuất khẩu (*Export Trading Company — ETC*):** Quy mô cực lớn, vừa mua bán hàng hóa, vừa cung cấp logistics, tài trợ thương mại và nghiên cứu thị trường (điển hình là các *Sogo Shosha* khổng lồ của Nhật Bản như Mitsui, Mitsubishi, Itochu).
- **Phân phối cộng sinh (*Piggybacking*):** Doanh nghiệp mới xuất khẩu (*Rider*) gửi sản phẩm đi nhờ qua mạng lưới kênh phân phối quốc tế có sẵn của một doanh nghiệp lớn hơn (*Carrier*) có sản phẩm bổ sung, không cạnh tranh trực tiếp.

### B. Trung gian ở Nước nhập khẩu (Xuất khẩu trực tiếp)
- **Nhà phân phối nước ngoài (*Foreign Distributor*):** Mua đứt hàng hóa (nhận quyền sở hữu — *takes title*), tự trữ kho, tự định giá bán lại và chịu rủi ro tín dụng địa phương.
- **Đại lý nước ngoài (*Foreign Agent / Sales Representative*):** Không sở hữu hàng hóa, chỉ tìm kiếm đơn hàng và hưởng **hoa hồng (*Commission*)**; doanh nghiệp xuất khẩu giữ quyền định giá và giao hàng trực tiếp cho khách mua.
- **Sàn Thương mại Điện tử Xuyên biên giới (*Cross-Border E-Commerce*):** Amazon FBA, Alibaba.com, Rakuten — cho phép doanh nghiệp Việt Nam tiếp cận trực tiếp hàng triệu người mua B2C/B2B mà không cần qua nhiều lớp trung gian truyền thống.

> [!EXAMPLE]
> **Tình huống thực tiễn — Doanh nghiệp Nông sản & Thủ công mỹ nghệ Việt Nam tận dụng Amazon Global Selling (FBA):**
> Thay vì phải mất 2–3 năm đàm phán để chen chân vào chuỗi siêu thị truyền thống tại Mỹ (vốn đòi hỏi phí lên kệ *Slotting Fee* rất cao và sản lượng cực lớn), nhiều thương hiệu Việt như gốm sứ, đồ gia dụng tre, cà phê hòa tan và hạt điều rang đã đưa hàng trực tiếp vào kho **Amazon FBA** tại Mỹ. Cách tiếp cận kênh trực tiếp D2C này rút ngắn 2–3 tầng trung gian, giữ được biên lợi nhuận tốt và thu thập trực tiếp đánh giá (*reviews*) từ khách hàng Mỹ.

> [!TIP]
> Phân biệt thật chắc **Nhà phân phối (*Distributor*)** và **Đại lý (*Agent*)**: *Distributor* mua đứt hàng hóa (sở hữu hàng, chịu rủi ro tồn kho, hưởng chênh lệch mua–bán), còn *Agent* chỉ đại diện chào hàng (không sở hữu hàng, hưởng hoa hồng). Đây là câu hỏi kiểm tra rất phổ biến!
> Nguồn: Philip R. Cateora et al. (2023), *International Marketing*, Chương 15; Open Textbook Library, *International Business*.

> [!WARNING]
> **Rủi ro khi giao quyền "Phân phối độc quyền" (*Exclusive Distributorship*) quá sớm:** Ký hợp đồng độc quyền toàn quốc dài hạn cho một nhà phân phối nước ngoài khi chưa kiểm chứng năng lực bán hàng thực tế sẽ trói tay doanh nghiệp — thậm chí đối thủ có thể dùng chính nhà phân phối đó để "nhốt" thương hiệu của bạn không cho lên kệ.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i06_art2',
      moduleId: 'imk_m06',
      classId: IMKT_COURSE_ID,
      title: 'Bài 6.2: Tuyển chọn, Quản trị Trung gian Nước ngoài & Logistics Xuất khẩu',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Quy trình 4 Bước Tuyển chọn & Quản trị Trung gian Nước ngoài

Một sản phẩm xuất sắc vẫn sẽ thất bại hoàn toàn nếu giao vào tay một nhà phân phối yếu kém hoặc thiếu thiện chí. Quy trình quản trị kênh quốc tế gồm 4 bước chặt chẽ:

### Bước 1: Xác định Nguồn tìm kiếm Trung gian
Tìm danh sách ứng viên từ **Thương vụ Việt Nam tại nước ngoài**, Phòng Thương mại và Công nghiệp (VCCI, EuroCham, AmCham), **Hội chợ triển lãm chuyên ngành quốc tế** (Anuga, SIAL, Canton Fair), cơ sở dữ liệu hải quan và sàn B2B quốc tế.

### Bước 2: Thẩm định & Lựa chọn theo 5 Tiêu chí Vàng
1. **Năng lực tài chính & Uy tín tín dụng:** Kiểm tra báo cáo tín dụng doanh nghiệp (Dun & Bradstreet) để tránh rủi ro mất khả năng thanh toán.
2. **Độ phủ thị trường & Danh mục sản phẩm hiện có:** Sản phẩm của bạn nên **bổ sung** cho danh mục hiện tại của họ, không cạnh tranh trực tiếp với sản phẩm chủ lực của họ.
3. **Năng lực hạ tầng kho bãi & chuỗi lạnh (*Cold Chain*):** Đặc biệt sống còn với thực phẩm, nông sản và dược phẩm.
4. **Đội ngũ bán hàng & Kỹ năng hậu mãi:** Có nhân sự am hiểu kỹ thuật và quan hệ tốt với các chuỗi bán lẻ mục tiêu hay không.
5. **Mức độ cam kết & Tuân thủ đạo đức kinh doanh:** Sẵn sàng chia sẻ dữ liệu bán hàng (*Sell-out Data*) và tuân thủ quy định chống hối lộ quốc tế (**CLO6**).

### Bước 3: Thiết kế Hợp đồng & Tạo động lực (*Motivation*)
- **Cơ chế thưởng – phạt minh bạch:** Gắn quyền phân phối độc quyền với **chỉ tiêu doanh số tối thiểu hàng năm (*Minimum Sales Quota*)** — nếu không đạt chỉ tiêu trong 2 quý liên tiếp, quyền độc quyền tự động chấm dứt.
- **Hỗ trợ Marketing đồng tài trợ (*Co-op Advertising*):** Cung cấp tài liệu bán hàng, đào tạo sản phẩm, hàng mẫu và đồng chia sẻ chi phí trưng bày tại điểm bán (POSM).
- **Điều khoản chấm dứt hợp đồng rõ ràng:** Đặc biệt quan trọng tại EU và Trung Đông, nơi luật pháp bảo vệ đại lý địa phương rất mạnh và buộc hãng phải bồi thường lớn nếu đơn phương hủy hợp đồng không đúng trình tự.

### Bước 4: Đánh giá định kỳ & Giải quyết xung đột kênh
Theo dõi KPI định kỳ (tốc độ tăng trưởng doanh số, số điểm bán mở mới, vòng quay tồn kho, mức độ tuân thủ giá niêm yết) và duy trì liên lạc trực tiếp định kỳ để phát hiện sớm dấu hiệu xung đột kênh (như bán lấn vùng hoặc bán phá giá).

## 2. Phân phối Vật chất (*Physical Distribution*) & Logistics Xuất khẩu

**Logistics quốc tế** đảm bảo sản phẩm đến đúng địa điểm, đúng thời gian, đúng tình trạng chất lượng với tổng chi phí tối ưu:
- **Lựa chọn phương thức vận tải:** Vận tải biển (*Sea Freight* — chi phí thấp nhất, chiếm > 80% thương mại toàn cầu, phù hợp hàng cồng kềnh, nông sản, dệt may); Vận tải hàng không (*Air Freight* — nhanh, chi phí cao, phù hợp linh kiện điện tử, hoa tươi, trái cây cao cấp theo mùa); Vận tải đa phương thức (*Multimodal*).
- **Quy tắc Incoterms 2020 trong chiến lược Marketing:** Việc chào giá **FOB** (giao tại cảng xuất Việt Nam) giúp nhà xuất khẩu giảm rủi ro vận tải biển, nhưng chào giá **CIF / DAP / DDP** (giao tận kho nước nhập khẩu) lại giúp khách hàng nước ngoài dễ so sánh giá và tăng mạnh tỷ lệ chốt đơn đối với người mua vừa và nhỏ.
- **Tối ưu kho ngoại quan & Trung tâm hoàn tất đơn hàng (*Fulfillment Center*):** Lưu trữ sẵn một lượng hàng đệm tại kho nước nhập khẩu giúp rút ngắn thời gian giao hàng từ 30 ngày xuống còn 2–3 ngày, nâng cao vượt trội năng lực cạnh tranh.

> [!EXAMPLE]
> **Tình huống thực tiễn — Bài học Chuỗi lạnh (*Cold Chain*) của Vải thiều & Thanh long Xuất khẩu Việt Nam:**
> Để xuất khẩu vải thiều tươi Lục Ngạn sang Nhật Bản và EU đạt giá bán lẻ 15–20 USD/kg, khâu phân phối vật chất đóng vai trò quyết định: quả vải phải được xử lý chiếu xạ/xông hơi khử trùng đạt chuẩn kiểm dịch thực vật, đóng gói khí điều biến (MAP) và vận chuyển bằng đường hàng không hoặc container lạnh kiểm soát nhiệt độ $2\\text{–}4^\\circ\\text{C}$ liên tục. Chỉ một mắt xích gián đoạn nhiệt độ sẽ làm thâm vỏ và mất toàn bộ giá trị lô hàng.

> [!TIP]
> Khi làm việc với nhà phân phối nước ngoài, **luôn yêu cầu báo cáo dữ liệu bán ra (*Sell-out Data*) định kỳ hàng tháng**, không chỉ nhìn vào lượng hàng họ nhập vào kho (*Sell-in Data*) — vì *Sell-in* tăng ảo trong khi hàng nằm chết trong kho nhà phân phối là dấu hiệu cảnh báo đứt gãy kênh sắp xảy ra.
> Nguồn: Philip R. Cateora et al. (2023), *International Marketing*, Chương 15; Incoterms 2020 (ICC).

> [!WARNING]
> **Cẩn trọng với bẫy "Luật bảo vệ đại lý" tại châu Âu:** Trước khi ký hợp đồng đại lý/phân phối tại EU, bắt buộc phải rà soát điều khoản luật áp dụng và trọng tài thương mại quốc tế (như ICC hoặc VIAC) để tránh bị khóa chặt vào một đối tác kém hiệu quả hoặc chịu khoản phạt chấm dứt hợp đồng khổng lồ.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i06_vid',
      moduleId: 'imk_m06',
      classId: IMKT_COURSE_ID,
      title: 'Video Học thuật Chương 6: Quyết định Kênh Phân phối Toàn cầu',
      itemType: 'VIDEO',
      summary: '',
      contentText:
        'Video giảng dạy về cấu trúc kênh phân phối quốc tế, vai trò của các loại hình trung gian xuất nhập khẩu và nguyên tắc làm việc hiệu quả với đối tác phân phối toàn cầu.',
      externalUrl: 'https://www.youtube.com/watch?v=UaQOQz7D9us',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i06_fc',
      moduleId: 'imk_m06',
      classId: IMKT_COURSE_ID,
      title: 'Flashcards Chương 6: Kênh Phân phối Quốc tế & Logistics (6 thẻ)',
      itemType: 'FLASHCARDS',
      summary: '',
      contentText: 'Ôn nhanh 6 thuật ngữ trọng tâm về cấu trúc kênh phân phối quốc tế: Khung 6C, EMC, ETC, Piggybacking, Distributor vs Agent và Fulfillment.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        flashcards: [
          {
            id: 'imk_fc06_1',
            front: 'Mô hình 6C trong thiết kế kênh quốc tế',
            back: '6 nhân tố quyết định cấu trúc kênh: Cost (Chi phí), Capital (Vốn), Control (Kiểm soát), Coverage (Độ phủ), Character (Đặc tính sản phẩm/thị trường) và Continuity (Tính liên tục).',
            hint: 'Khung phân tích chuẩn của Philip Cateora.',
          },
          {
            id: 'imk_fc06_2',
            front: 'Công ty Quản lý Xuất khẩu (EMC)',
            back: 'Đơn vị trung gian tại nước xuất khẩu đóng vai trò như phòng xuất khẩu thuê ngoài cho nhiều doanh nghiệp SME không cạnh tranh trực tiếp với nhau.',
            hint: 'Export Management Company — thuộc xuất khẩu gián tiếp.',
          },
          {
            id: 'imk_fc06_3',
            front: 'Phân phối cộng sinh (Piggybacking)',
            back: 'Doanh nghiệp mới xuất khẩu (Rider) gửi sản phẩm đi nhờ qua mạng lưới phân phối quốc tế sẵn có của một doanh nghiệp lớn hơn (Carrier) có mặt hàng bổ sung.',
            hint: 'Giảm mạnh chi phí thiết lập kênh ban đầu cho SME.',
          },
          {
            id: 'imk_fc06_4',
            front: 'Nhà phân phối (Distributor) vs Đại lý (Agent)',
            back: 'Distributor mua đứt hàng hóa (nhận quyền sở hữu, chịu rủi ro tồn kho, hưởng lãi chênh lệch); Agent chỉ đại diện chào hàng (không sở hữu hàng, hưởng hoa hồng).',
            hint: 'Khác biệt cốt lõi nằm ở quyền sở hữu hàng hóa (Takes Title).',
          },
          {
            id: 'imk_fc06_5',
            front: 'Chỉ tiêu doanh số tối thiểu (Minimum Sales Quota)',
            back: 'Điều khoản hợp đồng gắn quyền phân phối độc quyền với mục tiêu doanh số định kỳ, giúp hãng có quyền thu hồi độc quyền nếu đối tác hoạt động yếu kém.',
            hint: 'Biện pháp kiểm soát rủi ro khi cấp quyền phân phối độc quyền.',
          },
          {
            id: 'imk_fc06_6',
            front: 'Dữ liệu Sell-in vs Sell-out',
            back: 'Sell-in là lượng hàng hãng bán vào kho nhà phân phối; Sell-out là lượng hàng thực tế nhà phân phối bán được tới tay người tiêu dùng cuối cùng.',
            hint: 'Chỉ theo dõi Sell-in dễ bị ảo giác tăng trưởng khi hàng ứ đọng ở kho trung gian.',
          },
        ],
      },
    },
    {
      id: 'imk_i06_quiz',
      moduleId: 'imk_m06',
      classId: IMKT_COURSE_ID,
      title: 'Quiz Chương 6: Phân phối Sản phẩm Quốc tế (6 câu)',
      itemType: 'PRACTICE_QUIZ',
      summary: '',
      contentText: 'Kiểm tra hiểu biết về mô hình 6C, trung gian EMC/ETC/Piggybacking, Distributor vs Agent và quản trị logistics xuất khẩu.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'imk_q06_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 6: Phân phối Sản phẩm Quốc tế',
            content: 'Sự khác biệt pháp lý và thương mại cơ bản nhất giữa Nhà phân phối nước ngoài (Foreign Distributor) và Đại lý nước ngoài (Foreign Agent) là gì?',
            options: [
              { id: 'a', text: 'Nhà phân phối mua đứt hàng hóa (nhận quyền sở hữu), còn Đại lý không sở hữu hàng hóa mà chỉ hưởng hoa hồng' },
              { id: 'b', text: 'Đại lý luôn có kho bãi lớn hơn Nhà phân phối' },
              { id: 'c', text: 'Nhà phân phối chỉ hoạt động trong nước xuất khẩu' },
              { id: 'd', text: 'Đại lý tự quyết định toàn bộ giá bán lẻ mà không cần hỏi nhà sản xuất' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Distributor nhận quyền sở hữu hàng hóa (takes title) và chịu rủi ro tồn kho/tín dụng, còn Agent chỉ là đại diện bán hàng hưởng hoa hồng.',
          },
          {
            id: 'imk_q06_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6: Phân phối Sản phẩm Quốc tế',
            content: 'Một doanh nghiệp sản xuất nước chấm Việt Nam ký thỏa thuận đưa sản phẩm đi nhờ qua mạng lưới phân phối tại EU của một tập đoàn bún phở khô Việt Nam đã có sẵn hệ thống đại lý. Hình thức này gọi là gì?',
            options: [
              { id: 'a', text: 'Nhượng quyền thương mại (Franchising)' },
              { id: 'b', text: 'Phân phối cộng sinh (Piggybacking)' },
              { id: 'c', text: 'Đầu tư Greenfield' },
              { id: 'd', text: 'Thị trường xám (Gray Market)' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Piggybacking là hình thức doanh nghiệp nhỏ (Rider) tận dụng kênh phân phối quốc tế có sẵn của doanh nghiệp lớn hơn (Carrier) có sản phẩm bổ sung không cạnh tranh.',
          },
          {
            id: 'imk_q06_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6: Phân phối Sản phẩm Quốc tế',
            content: 'Trong mô hình 6C thiết kế kênh phân phối quốc tế, yếu tố nào lý giải vì sao trái cây tươi và thủy sản đông lạnh đòi hỏi kênh ngắn và năng lực chuỗi lạnh chuyên biệt?',
            options: [
              { id: 'a', text: 'Capital (Yêu cầu vốn)' },
              { id: 'b', text: 'Character (Đặc tính sản phẩm và thị trường)' },
              { id: 'c', text: 'Continuity (Tính liên tục)' },
              { id: 'd', text: 'Coverage (Độ phủ thị trường)' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Character phản ánh đặc tính vật lý (dễ hỏng, cồng kềnh, kỹ thuật phức tạp) của sản phẩm và đặc điểm tập quán thị trường.',
          },
          {
            id: 'imk_q06_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 6: Phân phối Sản phẩm Quốc tế',
            content: 'Các tập đoàn thương mại tổng hợp khổng lồ của Nhật Bản (Sogo Shosha) như Mitsui, Mitsubishi, Itochu là ví dụ điển hình cho loại hình trung gian nào?',
            options: [
              { id: 'a', text: 'Công ty Thương mại Xuất khẩu (Export Trading Company — ETC)' },
              { id: 'b', text: 'Cửa hàng tạp hóa bán lẻ' },
              { id: 'c', text: 'Đại lý bảo hiểm hàng hải' },
              { id: 'd', text: 'Phòng bán hàng nội bộ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Sogo Shosha là hình mẫu kinh điển của Export Trading Company (ETC) tích hợp thương mại, logistics, tài chính và thông tin thị trường.',
          },
          {
            id: 'imk_q06_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 6: Phân phối Sản phẩm Quốc tế',
            content: 'Điều khoản hợp đồng nào là công cụ bảo vệ quan trọng nhất cho nhà xuất khẩu khi cấp quyền "Phân phối độc quyền" cho một đối tác tại nước ngoài?',
            options: [
              { id: 'a', text: 'Cam kết không bao giờ chấm dứt hợp đồng trong 20 năm' },
              { id: 'b', text: 'Quy định Chỉ tiêu doanh số tối thiểu (Minimum Sales Quota) gắn với điều kiện duy trì quyền độc quyền' },
              { id: 'c', text: 'Cho phép nhà phân phối tự ý thay đổi nhãn hiệu gốc của nhà sản xuất' },
              { id: 'd', text: 'Miễn trừ hoàn toàn nghĩa vụ báo cáo doanh số bán ra' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Minimum Sales Quota đảm bảo nhà phân phối độc quyền phải nỗ lực bán hàng thực sự; nếu không đạt chỉ tiêu, hãng có quyền thu hồi độc quyền.',
          },
          {
            id: 'imk_q06_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 6: Phân phối Sản phẩm Quốc tế',
            content: 'Vì sao doanh nghiệp xuất khẩu sử dụng kho hoàn tất đơn hàng (Fulfillment Center / Amazon FBA) đặt ngay tại Mỹ hoặc EU có thể gia tăng đáng kể sức cạnh tranh?',
            options: [
              { id: 'a', text: 'Giúp rút ngắn thời gian giao hàng tới người mua cuối từ vài tuần xuống 1–3 ngày và loại bỏ bớt các tầng trung gian truyền thống' },
              { id: 'b', text: 'Giúp miễn hoàn toàn thuế nhập khẩu vào Mỹ và EU đối với mọi mặt hàng' },
              { id: 'c', text: 'Giúp doanh nghiệp không cần tuân thủ tiêu chuẩn chất lượng của nước nhập khẩu' },
              { id: 'd', text: 'Giúp loại bỏ hoàn toàn chi phí vận tải biển từ Việt Nam' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Đưa hàng sẵn vào trung tâm hoàn tất đơn hàng tại nước đích giúp đáp ứng kỳ vọng giao nhanh của người tiêu dùng hiện đại và cắt giảm tầng trung gian.',
          },
        ],
      },
    },

    // =========================================================================
    // CHƯƠNG 7: CHIẾN LƯỢC XÚC TIẾN QUỐC TẾ
    // =========================================================================
    {
      id: 'imk_i07_art1',
      moduleId: 'imk_m07',
      classId: IMKT_COURSE_ID,
      title: 'Bài 7.1: Rào cản Truyền thông Đa văn hóa & Chiến lược Quảng cáo Quốc tế',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Quy trình Truyền thông Quốc tế và 4 Rào cản Xuyên biên giới

Trong **Truyền thông Marketing Tích hợp Quốc tế (*International IMC*)**, thông điệp do doanh nghiệp mã hóa (*Encoding*) ở nước xuất khẩu phải đi qua kênh truyền thông quốc tế và được người tiêu dùng nước ngoài giải mã (*Decoding*) qua lăng kính văn hóa riêng của họ. Nhiễu truyền thông (*Noise*) thường bùng phát từ 4 rào cản lớn:
1. **Rào cản Ngôn ngữ & Dịch thuật:** Một khẩu hiệu (*Slogan*) hay bằng tiếng Việt hoặc tiếng Anh có thể trở nên vô nghĩa, ngớ ngẩn hoặc phản cảm nếu dịch từng chữ (*literal translation*) sang tiếng bản địa.
2. **Rào cản Văn hóa, Tôn giáo & Biểu tượng:** Sử dụng hình ảnh trang phục hở hang tại Trung Đông, dùng phong cách hài hước châm biếm ở nền văn hóa đề cao sự trang trọng, hoặc dùng biểu tượng động vật/màu sắc cấm kỵ sẽ gây khủng hoảng tẩy chay ngay lập tức.
3. **Rào cản Pháp lý về Quảng cáo:** Luật quảng cáo khác biệt rất lớn giữa các nước — ví dụ: Mỹ cho phép **quảng cáo so sánh trực diện** (*Comparative Advertising*, như Pepsi so sánh trực tiếp với Coca-Cola), trong khi Đức, Nhật Bản và Việt Nam kiểm soát rất chặt hoặc cấm nêu tên đối thủ; EU cấm quảng cáo nhắm vào trẻ em dưới độ tuổi nhất định đối với đồ ngọt và siết chặt luật bảo vệ dữ liệu cá nhân (**GDPR**).
4. **Hạ tầng Truyền thông & Thói quen Kênh:** Tại Trung Quốc, Google, Facebook và YouTube bị chặn — doanh nghiệp bắt buộc phải dùng hệ sinh thái **WeChat, Douyin (TikTok nội địa), Xiaohongshu (Little Red Book)**; tại Hàn Quốc là **Naver và KakaoTalk**; tại Nhật Bản là **Line và X (Twitter)**; tại Mỹ/EU là **Instagram, YouTube, TikTok và LinkedIn** (cho B2B).

## 2. Quảng cáo Quốc tế: Tiêu chuẩn hóa (*Global*) vs Địa phương hóa (*Localized*)

| Tiêu chí | Quảng cáo Tiêu chuẩn hóa | Quảng cáo Địa phương hóa | Mô hình Kết hợp (*Pattern Advertising*) |
| --- | --- | --- | --- |
| **Đặc điểm** | Cùng ý tưởng lớn, hình ảnh và thông điệp trên toàn cầu (chỉ dịch phụ đề/lồng tiếng). | Thiết kế kịch bản, diễn viên, thông điệp riêng biệt cho từng quốc gia. | **Giữ nguyên Ý tưởng lớn (*Big Idea*) & Nhận diện toàn cầu**, thay đổi diễn viên, bối cảnh và sắc thái ngôn ngữ bản địa. |
| **Ưu điểm** | Tiết kiệm chi phí sản xuất TVC; đồng nhất hình ảnh thương hiệu toàn cầu. | Chạm sâu cảm xúc văn hóa bản địa; tuân thủ chuẩn xác luật quảng cáo sở tại. | Tối ưu nhất: vừa giữ bản sắc toàn cầu vừa thân thiện với văn hóa địa phương. |
| **Phù hợp với** | Hàng xa xỉ (Chanel, Rolex), công nghệ cao, sản phẩm B2B kỹ thuật. | Thực phẩm, đồ uống, hàng tiêu dùng gắn liền phong tục gia đình. | Phần lớn thương hiệu quốc tế hiện đại (Coca-Cola, Samsung, Vinamilk). |

## 3. Lựa chọn Công ty Quảng cáo Quốc tế (*Agency Selection*)

Doanh nghiệp bước ra nước ngoài có 3 lựa chọn tổ chức thực thi quảng cáo:
- **Mạng lưới Agency toàn cầu** (WPP, Omnicom, Publicis, Dentsu): Phối hợp chiến dịch đồng bộ nhiều nước nhưng chi phí quản lý rất cao.
- **Agency bản địa tại từng thị trường:** Am hiểu sâu sắc văn hóa, báo chí và KOL địa phương với chi phí hợp lý hơn — rất phù hợp với doanh nghiệp xuất khẩu Việt Nam.
- **Đội ngũ In-house kết hợp Digital Performance Marketing:** Tự vận hành quảng cáo số (Google Ads, Meta, LinkedIn, Amazon Ads) kết hợp thuê chuyên gia bản địa (*Native Copywriter*) kiểm duyệt ngôn ngữ.

> [!EXAMPLE]
> **Tình huống thực tiễn — Bài học Chiến dịch "Share a Coke" (Pattern Advertising):**
> Coca-Cola giữ nguyên một **Ý tưởng lớn (*Big Idea*)** thống nhất toàn cầu: in tên riêng lên vỏ lon để khuyến khích sẻ chia. Tuy nhiên, họ **địa phương hóa tinh tế** ở từng nước: tại Mỹ/Úc in tên cá nhân (*John, Sarah*), tại Việt Nam in cả danh xưng gia đình (*Mẹ yêu, Anh hai, Bạn thân* — phù hợp văn hóa tập thể IDV thấp), còn tại Trung Quốc in các biệt danh mạng xã hội phổ biến (*Bạch Phú Mỹ, Bạn cùng bàn*) để tránh sự gượng gạo khi gọi thẳng tên người lớn tuổi.

> [!TIP]
> Trước khi chạy bất kỳ chiến dịch quảng cáo quốc tế nào, hãy áp dụng quy tắc **"Kiểm duyệt 3 lớp"**: (1) *Native Copywriter* bản địa kiểm tra sắc thái từ ngữ & tiếng lóng, (2) Kiểm tra pháp lý quảng cáo (GDPR, quy định ghi nhãn dinh dưỡng/so sánh), và (3) Thử nghiệm A/B ngân sách nhỏ trên nhóm khách hàng mẫu tại nước mục tiêu.
> Nguồn: Philip R. Cateora et al. (2023), *International Marketing*, Chương 16; OpenStax *Principles of Marketing*.

> [!WARNING]
> **Thảm họa "Dịch từng chữ" (*Literal Translation*):** Không bao giờ dùng công cụ dịch tự động để dịch slogan quảng cáo mà không có người bản xứ hiệu đính. Trong lịch sử Marketing quốc tế, rất nhiều tập đoàn lớn đã phải thu hồi toàn bộ biển quảng cáo trị giá hàng triệu USD vì câu slogan sau khi dịch vô tình mang nghĩa hài hước hoặc xúc phạm văn hóa sở tại.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i07_art2',
      moduleId: 'imk_m07',
      classId: IMKT_COURSE_ID,
      title: 'Bài 7.2: PR Quốc tế, Khuyến mại, Bán hàng Cá nhân & Hội chợ Triển lãm Quốc tế',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Quan hệ Công chúng Quốc tế (*International Public Relations — PR*)

**PR quốc tế** là hoạt động xây dựng uy tín, thiện cảm và quản trị hình ảnh thương hiệu với các nhóm công chúng đa quốc gia (báo chí quốc tế, chính quyền nước sở tại, hiệp hội ngành nghề, tổ chức NGO và cộng đồng địa phương). Khác với quảng cáo trả tiền, PR tạo ra **độ tin cậy cao nhờ sự chứng thực của bên thứ ba**.
- **PR kiến tạo hình ảnh tích cực:** Tài trợ sự kiện văn hóa – thể thao quốc tế, công bố báo cáo phát triển bền vững (ESG), giảm phát thải carbon và hoạt động trách nhiệm xã hội (CSR) tại nước sở tại giúp vượt qua rào cản tâm lý "thương hiệu ngoại lai".
- **Quản trị khủng hoảng truyền thông xuyên biên giới:** Trong kỷ nguyên mạng xã hội, một sự cố thu hồi sản phẩm hoặc khiếu nại an toàn thực phẩm tại một quốc gia có thể lan truyền toàn cầu chỉ trong vài giờ. Nguyên tắc vàng là **minh bạch, phản hồi nhanh trong 24 giờ, đặt an toàn người tiêu dùng lên trên lợi nhuận ngắn hạn** và cử người phát ngôn am hiểu văn hóa bản địa (**CLO6**).

## 2. Khuyến mại Quốc tế (*International Sales Promotion*)

Khuyến mại (giảm giá, tặng mẫu dùng thử *Sampling*, bốc thăm trúng thưởng, chiết khấu thương mại cho nhà phân phối) chịu sự chi phối cực mạnh của **luật pháp và thói quen tiêu dùng từng quốc gia**:
- Tại Mỹ, phiếu giảm giá (*Coupons*) và chương trình hoàn tiền (*Cashback*) rất phổ biến.
- Tại nhiều nước châu Âu (như Đức, Pháp), luật pháp giới hạn chặt giá trị quà tặng đi kèm sản phẩm và quy định khắt khe về mùa giảm giá (*Soldes*) hoặc trò chơi trúng thưởng.
- Tại thị trường mới mà thương hiệu Việt chưa có độ nhận biết, hoạt động **dùng thử sản phẩm tại siêu thị (*In-store Sampling*)** kết hợp ưu đãi cho nhà phân phối (*Trade Promotion*) thường mang lại hiệu quả chuyển đổi cao hơn nhiều so với chỉ chạy quảng cáo hình ảnh.

## 3. Bán hàng Cá nhân (*International Personal Selling*) & Đàm phán Đa văn hóa

Trong xuất khẩu B2B (nông sản số lượng lớn, dệt may, máy móc, phần mềm), **bán hàng cá nhân** là công cụ xúc tiến quan trọng nhất. Doanh nghiệp cần chọn cơ cấu lực lượng bán hàng phù hợp:
- **Nhân sự từ nước chủ nhà (*Expatriates*):** Am hiểu sâu công nghệ/sản phẩm, trung thành với công ty mẹ nhưng chi phí nuôi quân rất cao và khó hòa nhập văn hóa nhanh.
- **Nhân sự bản địa (*Host-Country Nationals — HCNs*):** Am hiểu ngôn ngữ, mạng lưới quan hệ và luật pháp sở tại, chi phí thấp hơn — lựa chọn ưu tiên cho đội ngũ bán hàng tại nước ngoài.
- **Nhân sự nước thứ ba (*Third-Country Nationals — TCNs*):** Chuyên gia quốc tế linh hoạt điều động trong cùng một khu vực (ví dụ: chuyên gia Singapore phụ trách bán hàng khu vực ASEAN).

## 4. Hội chợ Triển lãm Thương mại Quốc tế (*International Trade Fairs*)

Đối với doanh nghiệp xuất khẩu Việt Nam, **Hội chợ triển lãm quốc tế** là kênh xúc tiến B2B hiệu quả nhất để tìm kiếm nhà nhập khẩu, khảo sát đối thủ và chốt hợp đồng trong 3–5 ngày tập trung (ví dụ: *Anuga* tại Đức và *SIAL* tại Pháp cho thực phẩm – đồ uống; *Foodex Japan* tại Nhật; *Gulfood* tại Dubai; *Canton Fair* tại Trung Quốc; *Vietnam International Sourcing* tại TP.HCM).

### Quy trình 3 Pha Tối đa hóa ROI khi tham gia Hội chợ Quốc tế:
1. **Trước hội chợ (3–6 tháng):** Đặt lịch hẹn trước (*Pre-scheduled B2B Meetings*) với ít nhất 20–30 nhà mua hàng tiềm năng; chuẩn bị catalogue song ngữ, bảng giá FOB/CIF nhiều mức MOQ, mẫu sản phẩm đạt chuẩn kiểm dịch và bộ chứng nhận (ISO, HACCP, Organic, Halal).
2. **Trong hội chợ:** Thiết kế gian hàng nổi bật bản sắc Việt Nam hiện đại; bố trí nhân sự giao tiếp ngoại ngữ trôi chảy, nắm vững giá và năng lực sản xuất; ghi chép chi tiết nhu cầu từng khách hàng ngay vào hệ thống CRM (không chỉ thu thập danh thiếp rời rạc).
3. **Sau hội chợ (Quy tắc 48 giờ vàng):** Gửi email cảm ơn kèm báo giá tùy chỉnh và hồ sơ năng lực trong vòng **48 giờ** sau khi kết thúc hội chợ — hơn 70% đơn hàng xuất khẩu từ hội chợ bị đánh mất chỉ vì doanh nghiệp phản hồi quá chậm!

> [!EXAMPLE]
> **Tình huống thực tiễn — Doanh nghiệp Thực phẩm Việt Nam bứt phá tại SIAL Paris & Anuga Đức:**
> Gian hàng quốc gia Việt Nam (*Foods of Vietnam*) tại hội chợ Anuga (Đức) và SIAL (Pháp) quy tụ hàng chục doanh nghiệp gạo, cà phê, hạt điều, gia vị và thực phẩm chế biến. Nhờ kết hợp **dùng thử món ăn Việt ngay tại gian hàng**, chuẩn bị sẵn chứng chỉ *EU Organic / BRC* và gửi mẫu kiểm nghiệm ngay trong tuần đầu sau hội chợ, nhiều doanh nghiệp đã ký được hợp đồng xuất khẩu trực tiếp vào các chuỗi siêu thị châu Âu thay vì phải qua thương lái trung gian.

> [!TIP]
> Trong kế hoạch xúc tiến của bài tập nhóm, đừng chỉ ghi chung chung "chạy quảng cáo Facebook/TikTok". Hãy phân rõ **Xúc tiến B2B** (Hội chợ chuyên ngành, LinkedIn, Trade Promotion cho nhà phân phối) và **Xúc tiến B2C** (Quảng cáo số theo nền tảng bản địa, In-store Sampling, KOL/KOC địa phương) kèm phân bổ ngân sách cụ thể!
> Nguồn: Philip R. Cateora et al. (2023), *International Marketing*, Chương 16–17; Cục Xúc tiến Thương mại (VIETRADE).

> [!WARNING]
> **Rủi ro đạo đức trong bán hàng B2B quốc tế (CLO6):** Tuyệt đối tránh hành vi "chi phí bôi trơn" hoặc hối lộ nhân viên thu mua nước ngoài — các đạo luật như **FCPA (Mỹ)** và **UK Bribery Act (Anh)** có hiệu lực xuyên biên giới với mức phạt tiền khổng lồ và tước quyền kinh doanh vĩnh viễn.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i07_vid',
      moduleId: 'imk_m07',
      classId: IMKT_COURSE_ID,
      title: 'Video Học thuật Chương 7: Quảng cáo & Xúc tiến Thương mại trên Thị trường Quốc tế',
      itemType: 'VIDEO',
      summary: '',
      contentText:
        'Video trình bày tầm quan trọng của quảng cáo, truyền thông đa văn hóa và các hoạt động xúc tiến thương mại giúp doanh nghiệp mở rộng độ phủ thương hiệu trên thị trường toàn cầu.',
      externalUrl: 'https://www.youtube.com/watch?v=Xu3vttsJXJE',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i07_fc',
      moduleId: 'imk_m07',
      classId: IMKT_COURSE_ID,
      title: 'Flashcards Chương 7: Truyền thông & Xúc tiến Quốc tế (6 thẻ)',
      itemType: 'FLASHCARDS',
      summary: '',
      contentText: 'Ôn nhanh 6 thuật ngữ trọng tâm về Pattern Advertising, Comparative Advertising, PR quốc tế, HCNs/Expatriates và Hội chợ thương mại.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        flashcards: [
          {
            id: 'imk_fc07_1',
            front: 'Quảng cáo theo khuôn mẫu (Pattern Advertising)',
            back: 'Chiến lược kết hợp giữ nguyên Ý tưởng lớn (Big Idea) và nhận diện thương hiệu toàn cầu, nhưng địa phương hóa diễn viên, bối cảnh và sắc thái ngôn ngữ tại từng nước.',
            hint: 'Ví dụ kinh điển: chiến dịch "Share a Coke".',
          },
          {
            id: 'imk_fc07_2',
            front: 'Quảng cáo so sánh (Comparative Advertising)',
            back: 'Hình thức quảng cáo so sánh trực diện sản phẩm của mình với đối thủ cạnh tranh; phổ biến tại Mỹ nhưng bị hạn chế hoặc cấm chặt tại nhiều quốc gia khác.',
            hint: 'Thể hiện sự khác biệt về rào cản pháp lý truyền thông quốc tế.',
          },
          {
            id: 'imk_fc07_3',
            front: 'Rào cản Hệ sinh thái Kênh số (Media Availability)',
            back: 'Sự khác biệt về nền tảng truyền thông thống trị ở từng quốc gia (WeChat/Douyin ở Trung Quốc, Naver/Kakao ở Hàn Quốc, Line ở Nhật Bản, Instagram/YouTube ở Mỹ/EU).',
            hint: 'Doanh nghiệp không thể bê nguyên kế hoạch truyền thông Việt Nam sang mọi nước.',
          },
          {
            id: 'imk_fc07_4',
            front: 'Nhân sự Bản địa (Host-Country Nationals — HCNs)',
            back: 'Công dân của chính nước sở tại được tuyển dụng làm lực lượng bán hàng/marketing nhờ lợi thế thông thạo ngôn ngữ, văn hóa và mạng lưới quan hệ địa phương.',
            hint: 'Thường tiết kiệm chi phí hơn cử nhân sự Expatriates từ nước chủ nhà.',
          },
          {
            id: 'imk_fc07_5',
            front: 'Hội chợ Triển lãm Quốc tế (International Trade Fairs)',
            back: 'Công cụ xúc tiến B2B tập trung giúp doanh nghiệp xuất khẩu gặp gỡ hàng chục nhà nhập khẩu tiềm năng, trưng bày mẫu và chốt hợp đồng trong 3–5 ngày.',
            hint: 'Cần tuân thủ quy tắc 48 giờ vàng phản hồi sau hội chợ.',
          },
          {
            id: 'imk_fc07_6',
            front: 'Đạo luật Chống Hối lộ Nước ngoài (FCPA / UK Bribery Act)',
            back: 'Các quy định pháp lý có hiệu lực xuyên biên giới nghiêm cấm doanh nghiệp hối lộ quan chức hoặc đối tác nước ngoài để giành hợp đồng thương mại.',
            hint: 'Gắn trực tiếp với chuẩn đạo đức kinh doanh xuất nhập khẩu CLO6.',
          },
        ],
      },
    },
    {
      id: 'imk_i07_quiz',
      moduleId: 'imk_m07',
      classId: IMKT_COURSE_ID,
      title: 'Quiz Chương 7: Chiến lược Xúc tiến Quốc tế (6 câu)',
      itemType: 'PRACTICE_QUIZ',
      summary: '',
      contentText: 'Kiểm tra hiểu biết về rào cản truyền thông đa văn hóa, Pattern Advertising, PR quốc tế, lực lượng bán hàng và hội chợ thương mại.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'imk_q07_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 7: Chiến lược Xúc tiến Quốc tế',
            content: 'Chiến dịch "Share a Coke" giữ nguyên ý tưởng in tên lên vỏ lon trên toàn cầu nhưng thay đổi danh xưng gia đình tại Việt Nam và biệt danh mạng xã hội tại Trung Quốc là ví dụ điển hình của hình thức nào?',
            options: [
              { id: 'a', text: 'Quảng cáo theo khuôn mẫu (Pattern Advertising)' },
              { id: 'b', text: 'Quảng cáo so sánh trực diện' },
              { id: 'c', text: 'Tiêu chuẩn hóa tuyệt đối không dịch ngôn ngữ' },
              { id: 'd', text: 'Bán hàng cá nhân B2B' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Pattern Advertising giữ nguyên Big Idea toàn cầu nhưng linh hoạt điều chỉnh chi tiết văn hóa, ngôn ngữ và nhân vật cho từng quốc gia.',
          },
          {
            id: 'imk_q07_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 7: Chiến lược Xúc tiến Quốc tế',
            content: 'Một thương hiệu mỹ phẩm thiên nhiên Việt Nam muốn quảng bá sản phẩm trực tuyến tới người tiêu dùng trẻ tại Trung Quốc đại lục nên ưu tiên hệ sinh thái nền tảng nào?',
            options: [
              { id: 'a', text: 'Facebook, Google Search và YouTube' },
              { id: 'b', text: 'WeChat, Douyin và Xiaohongshu (Little Red Book)' },
              { id: 'c', text: 'Naver và KakaoTalk' },
              { id: 'd', text: 'Chỉ gửi thư giấy qua bưu điện' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Tại Trung Quốc đại lục, Google/Facebook/YouTube không khả dụng; WeChat, Douyin và Xiaohongshu là các kênh số cốt lõi.',
          },
          {
            id: 'imk_q07_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 7: Chiến lược Xúc tiến Quốc tế',
            content: 'Ưu điểm lớn nhất khi tuyển dụng Nhân sự Bản địa (Host-Country Nationals — HCNs) cho đội ngũ bán hàng tại nước nhập khẩu là gì?',
            options: [
              { id: 'a', text: 'Am hiểu ngôn ngữ, tập quán kinh doanh, mạng lưới quan hệ sở tại và tiết kiệm chi phí điều động' },
              { id: 'b', text: 'Không cần bất kỳ khóa đào tạo nào về sản phẩm của công ty mẹ' },
              { id: 'c', text: 'Luôn có mức lương cao gấp 3 lần chuyên gia cử từ nước chủ nhà' },
              { id: 'd', text: 'Tự động được miễn mọi thủ tục thuế thu nhập' },
            ],
            correctOptionIds: ['a'],
            explanation: 'HCNs giúp xóa bỏ rào cản văn hóa – ngôn ngữ, dễ tạo dựng lòng tin với khách hàng bản địa và không tốn phụ cấp biệt phái (Expat package).',
          },
          {
            id: 'imk_q07_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 7: Chiến lược Xúc tiến Quốc tế',
            content: 'Trong 3 pha tham gia Hội chợ triển lãm quốc tế (Anuga, SIAL, Foodex), hành động nào quan trọng nhất trong vòng 48 giờ sau khi hội chợ bế mạc?',
            options: [
              { id: 'a', text: 'Cất danh thiếp vào tủ và chờ 2 tháng sau mới liên hệ' },
              { id: 'b', text: 'Gửi email cảm ơn kèm báo giá tùy chỉnh, hồ sơ chứng nhận và lịch gửi hàng mẫu theo đúng nhu cầu đã ghi nhận' },
              { id: 'c', text: 'Hủy toàn bộ hợp đồng với đại lý cũ' },
              { id: 'd', text: 'Xóa dữ liệu khách hàng để bảo mật' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Phản hồi nhanh trong 48 giờ vàng khi ấn tượng về sản phẩm và gian hàng còn mới quyết định phần lớn tỷ lệ chuyển đổi đơn hàng xuất khẩu.',
          },
          {
            id: 'imk_q07_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 7: Chiến lược Xúc tiến Quốc tế',
            content: 'Khi lên kế hoạch chạy quảng cáo số thu thập dữ liệu khách hàng tiềm năng (Lead Generation) tại Liên minh châu Âu (EU), doanh nghiệp Việt Nam bắt buộc phải tuân thủ quy định pháp lý nào?',
            options: [
              { id: 'a', text: 'Quy định Chung về Bảo vệ Dữ liệu (GDPR)' },
              { id: 'b', text: 'Chứng nhận Halal' },
              { id: 'c', text: 'Incoterms 2020' },
              { id: 'd', text: 'Hiệp định Chống bán phá giá' },
            ],
            correctOptionIds: ['a'],
            explanation: 'GDPR của EU quy định cực kỳ nghiêm ngặt về quyền đồng ý (Consent) và bảo vệ dữ liệu cá nhân trong mọi hoạt động marketing số nhắm tới cư dân EU.',
          },
          {
            id: 'imk_q07_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 7: Chiến lược Xúc tiến Quốc tế',
            content: 'Đâu là nguyên tắc ứng xử chuẩn mực (CLO6) khi doanh nghiệp xuất khẩu đối mặt với khủng hoảng truyền thông về chất lượng sản phẩm tại thị trường nước ngoài?',
            options: [
              { id: 'a', text: 'Im lặng hoàn toàn và xóa bình luận của khách hàng nước ngoài' },
              { id: 'b', text: 'Đổ lỗi cho nhà vận chuyển và từ chối thu hồi lô hàng lỗi' },
              { id: 'c', text: 'Phản hồi minh bạch, nhanh chóng trong 24 giờ, chủ động phối hợp cơ quan chức năng kiểm tra/thu hồi và đặt an toàn người tiêu dùng lên hàng đầu' },
              { id: 'd', text: 'Chi tiền hối lộ báo chí sở tại để che giấu thông tin' },
            ],
            correctOptionIds: ['c'],
            explanation: 'Sự minh bạch, trách nhiệm xã hội và tốc độ xử lý lấy an toàn người tiêu dùng làm trọng tâm là nền tảng của PR khủng hoảng quốc tế và đạo đức kinh doanh.',
          },
        ],
      },
    },
    {
      id: 'imk_i07_assign',
      moduleId: 'imk_m07',
      classId: IMKT_COURSE_ID,
      title: 'Bài tập Nhóm 10% (RUB011): Phân tích Môi trường & Kế hoạch 4P Quốc tế',
      itemType: 'ASSIGNMENT',
      summary: '',
      contentText: `### Yêu cầu Bài tập Nhóm (Trọng số 10% điểm học phần — Đánh giá theo Rubric RUB011)

**Bối cảnh:** Mỗi nhóm (4–6 sinh viên) chọn **01 doanh nghiệp xuất khẩu Việt Nam** (ví dụ: Trung Nguyên Legend, Vinamilk, Thủy sản Minh Phú, Gạo Lộc Trời, Dệt may Việt Tiến, Thực phẩm Masan/Chinsu, Cộng Cà phê hoặc một SME nông sản/thủ công mỹ nghệ thực tế) và **01 thị trường mục tiêu nước ngoài** (EU, Hoa Kỳ, Nhật Bản, Hàn Quốc, ASEAN hoặc Trung Đông).

**Nội dung báo cáo cần nộp (8–12 trang PDF/Word):**
1. **Hồ sơ doanh nghiệp & Định hướng EPRG hiện tại** (Chương 1).
2. **Phân tích môi trường PESTEL, đối chiếu 6 chiều văn hóa Hofstede & Ma trận chấm điểm chọn thị trường** có trích dẫn số liệu thật từ WTO / ITC Trade Map (Chương 2).
3. **Đề xuất Phương thức thâm nhập thị trường & Chiến lược mở rộng** (Thác nước vs Vòi phun) kèm lý giải (Chương 3).
4. **Thiết kế đồng bộ 4P Quốc tế** (Chương 4–7):
   - *Product:* Chọn 1 trong 5 chiến lược Keegan, bao bì/nhãn mác và giải pháp nâng tầm COO.
   - *Price:* Lập bảng dự toán **Leo thang giá (*Price Escalation*)** từ giá xuất xưởng đến giá kệ bán lẻ + biện pháp phòng ngừa Thị trường xám & Chống bán phá giá.
   - *Place:* Sơ đồ kênh phân phối quốc tế, tiêu chí chọn trung gian và phương án logistics.
   - *Promotion:* Chiến lược truyền thông đa văn hóa (B2B + B2C) và kế hoạch tham gia hội chợ quốc tế.
5. **Cam kết liêm chính học thuật (AI-1 & CLO6):** Ghi rõ bảng phân công thành viên và danh mục tài liệu tham khảo chuẩn APA.

> [!IMPORTANT]
> **Mức dùng AI: AI-1** — Nhóm tự phân tích số liệu và biên soạn báo cáo; không sử dụng AI viết hộ. Mọi số liệu kim ngạch, thuế suất FTA phải dẫn nguồn xác thực.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 5,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        maxPoints: 10,
        submissionHint:
          'Nộp đường link tài liệu báo cáo nhóm (Google Docs / PDF / Drive đặt chế độ xem công khai) kèm tên nhóm, danh sách MSSV và bảng tỷ lệ đóng góp của từng thành viên.',
        rubric: [
          {
            criterion: 'Thái độ tham gia & Kỷ luật nhóm (RUB011)',
            weightPercent: 20,
            maxPoints: 2.0,
            description:
              'Tích cực tham gia đầy đủ các buổi họp nhóm, chủ động trao đổi, nộp phần việc đúng hạn và tuân thủ nghiêm chính sách liêm chính AI-1 (CLO5, CLO6).',
          },
          {
            criterion: 'Kỹ năng làm việc nhóm & Phối hợp nghiên cứu (RUB011)',
            weightPercent: 40,
            maxPoints: 4.0,
            description:
              'Phân công công việc rõ ràng, lắng nghe và phản biện xây dựng, tổng hợp liền mạch dữ liệu thứ cấp quốc tế giữa các thành viên (CLO5).',
          },
          {
            criterion: 'Kết quả thực hiện & Chất lượng học thuật 4P Quốc tế (RUB011)',
            weightPercent: 40,
            maxPoints: 4.0,
            description:
              'Vận dụng chính xác khung EPRG, Hofstede, Ma trận chọn thị trường, công thức Leo thang giá và đề xuất chiến lược 4P khả thi cho doanh nghiệp Việt Nam (CLO1–CLO4).',
          },
        ],
      },
    },

    // =========================================================================
    // CHƯƠNG 8: TỔ CHỨC HOẠT ĐỘNG MARKETING QUỐC TẾ & TỔNG KẾT
    // =========================================================================
    {
      id: 'imk_i08_art1',
      moduleId: 'imk_m08',
      classId: IMKT_COURSE_ID,
      title: 'Bài 8.1: Yếu tố Cân nhắc khi Tổ chức Bộ phận Marketing Quốc tế & Tập trung vs Phân quyền',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Nguyên tắc "Cơ cấu đi theo Chiến lược" (*Structure Follows Strategy*)

Một chiến lược Marketing quốc tế dù xuất sắc đến đâu cũng sẽ thất bại trên giấy nếu doanh nghiệp không xây dựng được **cơ cấu tổ chức** (*Organizational Structure*) và cơ chế phối hợp phù hợp để thực thi. Theo học giả Alfred Chandler, **"Cơ cấu phải đi theo Chiến lược"**: khi doanh nghiệp tiến từ giai đoạn xuất khẩu nhỏ lẻ (*Infrequent Exporting*) sang hiện diện tại hàng chục quốc gia (*Global Marketing*), bộ máy tổ chức cũng phải tiến hóa tương ứng để tránh tắc nghẽn ra quyết định.

### Năm Yếu tố Cân nhắc khi Thiết kế Bộ phận Marketing Quốc tế:
1. **Tỷ trọng doanh thu quốc tế:** Khi doanh thu xuất khẩu mới chiếm < 10% tổng doanh thu, chỉ cần một phòng xuất khẩu nhỏ; khi vượt trên 30–50%, cần tái cấu trúc toàn bộ tập đoàn theo tư duy toàn cầu.
2. **Độ đa dạng của danh mục sản phẩm (*Product Diversity*):** Doanh nghiệp chỉ bán 1 dòng sản phẩm đồng nhất (như gạo, cà phê) sẽ tổ chức khác hẳn tập đoàn đa ngành bán từ điện gia dụng đến thiết bị y tế.
3. **Mức độ phân tán địa lý & khác biệt văn hóa:** Càng mở rộng sang nhiều châu lục có luật pháp và khẩu vị khác biệt, nhu cầu am hiểu sâu tại địa phương càng cao.
4. **Quy mô nguồn lực & Năng lực đội ngũ quản trị quốc tế:** Có sẵn lãnh đạo đa văn hóa để điều hành các đơn vị nước ngoài hay không.
5. **Trình độ công nghệ thông tin & Hệ thống ERP/CRM toàn cầu:** Giúp trụ sở chính giám sát dữ liệu bán hàng thời gian thực mà không cần bộ máy trung gian cồng kềnh.

## 2. Bài toán Tập trung hóa (*Centralization*) vs Phân quyền (*Decentralization*)

Trọng tâm của tổ chức Marketing quốc tế là quyết định **quyền ra quyết định nên đặt ở Trụ sở chính (*Headquarters — HQ*) hay trao cho Công ty con địa phương (*Local Subsidiaries*)**.

| Tiêu chí | Tập trung hóa (*Centralization*) | Phân quyền (*Decentralization*) |
| --- | --- | --- |
| **Quyền quyết định** | Nằm chủ yếu tại Trụ sở chính (HQ). | Trao quyền tự chủ cao cho Giám đốc quốc gia (*Country Manager*). |
| **Ưu điểm** | Đồng nhất hình ảnh thương hiệu toàn cầu; tối ưu kinh tế theo quy mô; kiểm soát chặt chi phí và rủi ro pháp lý. | Phản ứng cực nhanh với biến động thị trường bản địa; kích thích sáng tạo địa phương; tăng động lực nhân sự nước sở tại. |
| **Nhược điểm** | Chậm chạp, quan liêu; dễ mắc bẫy *SRC* do lãnh đạo ở HQ xa rời thực tế thị trường. | Trùng lặp nguồn lực giữa các nước; hình ảnh thương hiệu có nguy cơ bị phân mảnh; khó điều phối hành lang giá toàn cầu. |
| **Quyết định phù hợp** | Định vị thương hiệu lõi, R&D công nghệ nền tảng, ngân sách đầu tư lớn, quản trị tài chính & bản quyền. | Khuyến mại bán lẻ, quản trị đội ngũ bán hàng bản địa, lựa chọn KOL/Agency địa phương, chăm sóc khách hàng. |

## 3. Cơ chế Kiểm soát và Phối hợp Marketing Toàn cầu

Để đảm bảo "phân quyền nhưng không mất kiểm soát", các tập đoàn quốc tế kết hợp 3 cơ chế kiểm soát:
- **Kiểm soát đầu ra (*Output Control*):** Giao chỉ tiêu KPI rõ ràng cho từng thị trường (doanh số, thị phần, biên lợi nhuận đóng góp, mức độ nhận biết thương hiệu *Brand Awareness*).
- **Kiểm soát hành vi & quy trình (*Behavioral Control*):** Ban hành Bộ quy chuẩn thương hiệu toàn cầu (*Global Brand Guidelines*), quy trình phê duyệt bao bì, chính sách đạo đức chống hối lộ.
- **Kiểm soát văn hóa (*Cultural / Clan Control*):** Luân chuyển quản lý giữa trụ sở chính và các công ty con, đào tạo giá trị cốt lõi chung và tổ chức hội nghị Marketing toàn cầu định kỳ để chia sẻ bài học thành công (*Best Practices*).

> [!EXAMPLE]
> **Tình huống thực tiễn — Cách Uniqlo và Vinamilk cân bằng Tập trung & Phân quyền:**
> Tại **Uniqlo**, khâu R&D chất liệu lõi (Heattech, AIRism), chuỗi cung ứng toàn cầu và định vị thương hiệu tối giản *LifeWear* được **tập trung hóa chặt chẽ** tại trụ sở Nhật Bản. Ngược lại, việc lựa chọn kích cỡ trang phục, thời điểm chạy khuyến mại theo mùa khí hậu và hợp tác nghệ sĩ địa phương (BST UT kết hợp họa sĩ Việt Nam) lại được **phân quyền linh hoạt** cho ban điều hành tại từng quốc gia.

> [!TIP]
> Không có mô hình nào là "tập trung 100%" hay "phân quyền 100%" trong thực tế. Quy tắc thực chiến là **Phân quyền có điều kiện (*Coordinated Decentralization*)**: Tập trung những gì mang lại lợi thế quy mô và bản sắc cốt lõi, phân quyền những gì đòi hỏi tốc độ và sự thấu hiểu văn hóa địa phương.
> Nguồn: Charles W. L. Hill (2022), *International Business*, Chương 14; Philip R. Cateora et al. (2023), *International Marketing*.

> [!WARNING]
> **Hội chứng "Không được phát minh ở đây" (*Not-Invented-Here Syndrome*):** Khi phân quyền quá mạnh mà thiếu cơ chế phối hợp, các giám đốc quốc gia thường có tâm lý bảo thủ, từ chối áp dụng những ý tưởng sản phẩm hay chiến dịch xuất sắc từ trụ sở chính hoặc từ chi nhánh nước khác, gây lãng phí nguồn lực toàn tập đoàn.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i08_art2',
      moduleId: 'imk_m08',
      classId: IMKT_COURSE_ID,
      title: 'Bài 8.2: Bốn Mô hình Cơ cấu Tổ chức Marketing Quốc tế & Tiến hóa Tổ chức',
      itemType: 'ARTICLE',
      summary: '',
      contentText: `## 1. Giai đoạn Khởi đầu: Phòng Xuất khẩu (*Export Department*)

Khi doanh nghiệp Việt Nam mới bắt đầu xuất khẩu (doanh thu quốc tế còn nhỏ), tổ chức thường chỉ là một **Phòng Xuất khẩu** nằm dưới Phòng Kinh doanh/Marketing nội địa hoặc trực thuộc Ban Giám đốc. Mô hình này tiết kiệm chi phí, nhưng dễ bị "ra rìa" trong phân bổ nguồn lực khi thị trường nội địa tăng nóng.

## 2. Bốn Mô hình Cơ cấu Tổ chức Marketing Quốc tế Kinh điển

Khi quy mô kinh doanh nước ngoài mở rộng đáng kể, doanh nghiệp lựa chọn một trong 4 mô hình cấu trúc chính thức:

### Mô hình 1: Ban Quốc tế (*International Division Structure*)
Thành lập một **Ban/Khối Quốc tế** ngang cấp với các khối nội địa, tập hợp toàn bộ hoạt động xuất khẩu và quản lý công ty con nước ngoài về một đầu mối.
- **Ưu điểm:** Tập trung hóa đội ngũ chuyên gia quốc tế; tạo tiếng nói trọng lượng trong Ban lãnh đạo.
- **Nhược điểm:** Tạo ra "bức tường ngăn cách" giữa khối nội địa (nắm giữ R&D và nhà máy) với khối quốc tế; dễ phát sinh xung đột tranh giành nguồn lực và ưu tiên sản xuất.

### Mô hình 2: Cơ cấu Toàn cầu theo Sản phẩm (*Global Product Division*)
Xóa bỏ Ban Quốc tế; mỗi **Khối Sản phẩm** (ví dụ: Khối Điện thoại, Khối Gia dụng, Khối Bán dẫn của Samsung) chịu trách nhiệm toàn cầu từ R&D, sản xuất đến Marketing cho dòng sản phẩm của mình trên mọi quốc gia.
- **Ưu điểm:** Tối đa hóa lợi thế kinh tế theo quy mô toàn cầu, đẩy nhanh tốc độ chuyển giao công nghệ và đổi mới sản phẩm xuyên biên giới.
- **Nhược điểm:** Thiếu nhạy bén với đặc thù địa phương; khách hàng hoặc nhà phân phối ở một quốc gia có thể bị nhiều khối sản phẩm khác nhau của cùng một tập đoàn tiếp cận rời rạc, thiếu đồng bộ.
- **Phù hợp:** Tập đoàn có danh mục sản phẩm đa dạng, hàm lượng công nghệ cao và áp lực giảm chi phí lớn.

### Mô hình 3: Cơ cấu Toàn cầu theo Khu vực Địa lý (*Global Area / Geographic Division*)
Chia toàn thế giới thành các **Khối Khu vực tự chủ** (ví dụ: Bắc Mỹ, Châu Âu – EU, Châu Á – Thái Bình Dương, Trung Đông – Châu Phi). Mỗi Giám đốc khu vực quản lý trọn gói mọi dòng sản phẩm tại vùng lãnh thổ đó.
- **Ưu điểm:** Phản ứng cực nhanh và sâu sắc với nhu cầu văn hóa, pháp lý và đối thủ bản địa; phối hợp 4P đồng bộ trong từng khu vực FTA.
- **Nhược điểm:** Trùng lặp bộ phận R&D và chức năng giữa các khu vực; chậm chia sẻ tri thức và đổi mới sản phẩm giữa các châu lục.
- **Phù hợp:** Hàng tiêu dùng nhanh (FMCG), thực phẩm – đồ uống có sản phẩm tương đối ổn định nhưng đòi hỏi thích nghi văn hóa cao (ví dụ: Nestlé, Unilever giai đoạn trước).

### Mô hình 4: Cơ cấu Ma trận Toàn cầu (*Global Matrix Structure*)
Kết hợp đồng thời hai trục báo cáo: **Trục Sản phẩm toàn cầu** và **Trục Khu vực địa lý** (Giám đốc Marketing tại một nước báo cáo đồng thời cho cả Giám đốc Khu vực và Giám đốc Ngành hàng toàn cầu).
- **Ưu điểm:** Về lý thuyết, cân bằng được cả **hiệu quả quy mô toàn cầu** lẫn **độ nhạy bén địa phương** (*Glocalization*).
- **Nhược điểm:** Vi phạm nguyên tắc thống nhất chỉ huy (*hai sếp*); dễ phát sinh họp hành kéo dài, chậm ra quyết định, tranh chấp quyền lực và khó quy trách nhiệm khi kết quả kém.

| Mô hình Tổ chức | Điểm mạnh nổi bật | Điểm yếu lớn nhất | Doanh nghiệp phù hợp |
| --- | --- | --- | --- |
| **Ban Quốc tế** | Tập trung chuyên môn quốc tế | Xung đột giữa khối nội địa và quốc tế | Doanh nghiệp đang chuyển từ xuất khẩu sang đa quốc gia |
| **Toàn cầu theo Sản phẩm** | Chuyển giao công nghệ nhanh, kinh tế quy mô cao | Thiếu nhạy bén địa phương | Tập đoàn công nghệ, đa ngành hàng (Samsung, GE) |
| **Toàn cầu theo Địa lý** | Thích nghi văn hóa & pháp lý xuất sắc | Trùng lặp nguồn lực, khó chuẩn hóa toàn cầu | Hàng tiêu dùng, thực phẩm – đồ uống (FMCG) |
| **Ma trận Toàn cầu** | Cân bằng toàn cầu & địa phương | Cơ chế "hai sếp", họp nhiều, dễ xung đột | Tập đoàn siêu đa quốc gia có văn hóa quản trị rất trưởng thành |

> [!EXAMPLE]
> **Tình huống thực tiễn — Tiến hóa Cơ cấu Tổ chức của Doanh nghiệp Việt Nam vươn ra Toàn cầu:**
> Một doanh nghiệp nông sản/thực phẩm Việt Nam thường khởi đầu bằng **Phòng Xuất khẩu** (giai đoạn 1–3 thị trường), sau đó nâng cấp lên **Khối Kinh doanh Quốc tế** (*International Division*) khi doanh thu xuất khẩu vượt 20%. Khi đã xây dựng nhà máy và thương hiệu tại nhiều châu lục (như FPT Software hay Vinamilk), doanh nghiệp sẽ chuyển sang **Cơ cấu Khu vực Địa lý** (FPT Japan, FPT Americas, FPT Europe, FPT APAC) kết hợp các trung tâm năng lực chuyên môn toàn cầu.

> [!TIP]
> Khi đề xuất cơ cấu tổ chức cho doanh nghiệp xuất khẩu Việt Nam ở phần kết của bài thuyết trình **RUB018b**, hãy chọn mô hình **phù hợp với quy mô và giai đoạn phát triển thực tế** của doanh nghiệp — đừng vội đề xuất *Global Matrix* cho một doanh nghiệp SME mới chỉ xuất khẩu sang 2 thị trường!
> Nguồn: Charles W. L. Hill (2022), *International Business*, Chương 14; Open Textbook Library, *International Business*.

> [!WARNING]
> **Lưu ý khi áp dụng Cơ cấu Ma trận Toàn cầu:** Nhiều tập đoàn lớn từng thử nghiệm Ma trận toàn cầu rồi phải rút gọn vì nhân sự bị kẹt giữa hai mệnh lệnh mâu thuẫn từ sếp Sản phẩm và sếp Quốc gia. Nếu áp dụng, bắt buộc phải quy định rõ ai có quyền quyết định cuối cùng (*Final Decision Rights*) cho từng hạng mục (giá, sản phẩm, ngân sách quảng cáo).`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i08_vid',
      moduleId: 'imk_m08',
      classId: IMKT_COURSE_ID,
      title: 'Video Học thuật Chương 8: 6 Mô hình Cơ cấu Tổ chức của Doanh nghiệp Đa quốc gia',
      itemType: 'VIDEO',
      summary: '',
      contentText:
        'Video từ MasteringMHAMBA trình bày sự tiến hóa qua 6 mô hình cơ cấu tổ chức quốc tế theo nguyên tắc "Structure Follows Strategy", từ Phòng Xuất khẩu, Ban Quốc tế đến Toàn cầu theo Sản phẩm, Địa lý và Ma trận.',
      externalUrl: 'https://www.youtube.com/watch?v=uzambACCKyo',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      config: {},
      estimatedMinutes: 20,
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'imk_i08_fc',
      moduleId: 'imk_m08',
      classId: IMKT_COURSE_ID,
      title: 'Flashcards Chương 8: Tổ chức Hoạt động Marketing Quốc tế (6 thẻ)',
      itemType: 'FLASHCARDS',
      summary: '',
      contentText: 'Ôn nhanh 6 khái niệm về Tập trung vs Phân quyền và 4 mô hình cơ cấu tổ chức Marketing quốc tế.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        flashcards: [
          {
            id: 'imk_fc08_1',
            front: 'Tập trung hóa (Centralization) vs Phân quyền (Decentralization)',
            back: 'Tập trung đặt quyền quyết định ở trụ sở chính (đồng nhất, tiết kiệm quy mô); Phân quyền trao tự chủ cho công ty con địa phương (nhanh nhạy, sát văn hóa bản địa).',
            hint: 'Xu hướng tối ưu là Phân quyền có phối hợp.',
          },
          {
            id: 'imk_fc08_2',
            front: 'Cơ cấu Ban Quốc tế (International Division)',
            back: 'Thành lập một ban chuyên trách quản lý toàn bộ hoạt động kinh doanh nước ngoài ngang hàng với các khối nội địa.',
            hint: 'Nhược điểm lớn là dễ phát sinh xung đột giữa khối nội địa và khối quốc tế.',
          },
          {
            id: 'imk_fc08_3',
            front: 'Cơ cấu Toàn cầu theo Sản phẩm (Global Product Division)',
            back: 'Mỗi khối sản phẩm chịu trách nhiệm toàn cầu về R&D, sản xuất và marketing cho dòng sản phẩm của mình trên mọi thị trường.',
            hint: 'Mạnh về quy mô và công nghệ nhưng yếu về độ nhạy bén địa phương.',
          },
          {
            id: 'imk_fc08_4',
            front: 'Cơ cấu Toàn cầu theo Địa lý (Global Area Division)',
            back: 'Chia thế giới thành các khối khu vực tự chủ (Châu Âu, Bắc Mỹ, APAC...); mỗi khu vực quản lý toàn bộ dòng sản phẩm tại địa bàn đó.',
            hint: 'Rất phù hợp với ngành FMCG đòi hỏi thích nghi văn hóa cao.',
          },
          {
            id: 'imk_fc08_5',
            front: 'Cơ cấu Ma trận Toàn cầu (Global Matrix Structure)',
            back: 'Kết hợp đồng thời hai trục báo cáo theo Sản phẩm toàn cầu và Khu vực địa lý nhằm cân bằng quy mô toàn cầu và thích nghi địa phương.',
            hint: 'Dễ gặp rắc rối "hai sếp", họp nhiều và chậm ra quyết định.',
          },
          {
            id: 'imk_fc08_6',
            front: 'Hội chứng "Not-Invented-Here" (NIH)',
            back: 'Tâm lý bảo thủ của các chi nhánh nước ngoài từ chối tiếp nhận ý tưởng hoặc giải pháp thành công đến từ trụ sở chính hoặc chi nhánh quốc gia khác.',
            hint: 'Cần khắc phục bằng kiểm soát văn hóa và chia sẻ tri thức toàn cầu.',
          },
        ],
      },
    },
    {
      id: 'imk_i08_quiz',
      moduleId: 'imk_m08',
      classId: IMKT_COURSE_ID,
      title: 'Quiz Chương 8: Tổ chức Hoạt động Marketing Quốc tế (6 câu)',
      itemType: 'PRACTICE_QUIZ',
      summary: '',
      contentText: 'Kiểm tra hiểu biết về nguyên tắc tập trung – phân quyền và ưu nhược điểm 4 mô hình tổ chức Marketing quốc tế.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'imk_q08_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 8: Tổ chức Marketing Quốc tế',
            content: 'Quyết định nào sau đây thường nên được TẬP TRUNG HÓA tại trụ sở chính (HQ) thay vì phân quyền hoàn toàn cho từng công ty con địa phương?',
            options: [
              { id: 'a', text: 'Chọn giờ đăng bài mạng xã hội theo múi giờ từng quốc gia' },
              { id: 'b', text: 'Định vị thương hiệu cốt lõi toàn cầu, R&D công nghệ nền tảng và quản trị quyền sở hữu trí tuệ' },
              { id: 'c', text: 'Tuyển dụng nhân viên bán hàng tại cửa hàng bán lẻ địa phương' },
              { id: 'd', text: 'Chạy chương trình dùng thử sản phẩm cuối tuần tại siêu thị sở tại' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Thương hiệu lõi, R&D nền tảng và bản quyền cần tập trung tại HQ để bảo đảm tính nhất quán và lợi thế kinh tế theo quy mô.',
          },
          {
            id: 'imk_q08_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 8: Tổ chức Marketing Quốc tế',
            content: 'Hạn chế phổ biến nhất của mô hình Cơ cấu Ban Quốc tế (International Division) khi hoạt động xuất khẩu của doanh nghiệp phát triển mạnh là gì?',
            options: [
              { id: 'a', text: 'Không có ai phụ trách mảng xuất khẩu' },
              { id: 'b', text: 'Dễ phát sinh xung đột và tranh giành nguồn lực (R&D, công suất nhà máy) giữa khối nội địa và khối quốc tế' },
              { id: 'c', text: 'Luôn tốn nhiều nhân sự quản lý hơn cơ cấu Ma trận toàn cầu' },
              { id: 'd', text: 'Cấm doanh nghiệp bán hàng tại thị trường trong nước' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Do khối nội địa thường nắm quyền ưu tiên nhà máy và R&D, Ban Quốc tế dễ xảy ra xung đột lợi ích và thiếu sự hỗ trợ kịp thời.',
          },
          {
            id: 'imk_q08_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 8: Tổ chức Marketing Quốc tế',
            content: 'Một tập đoàn thực phẩm – đồ uống có sản phẩm công nghệ ổn định nhưng khẩu vị và luật ghi nhãn khác biệt rất lớn giữa châu Âu, Bắc Mỹ và châu Á nên chọn mô hình tổ chức nào?',
            options: [
              { id: 'a', text: 'Cơ cấu Toàn cầu theo Khu vực Địa lý (Global Area Division)' },
              { id: 'b', text: 'Cơ cấu Toàn cầu theo Sản phẩm (Global Product Division)' },
              { id: 'c', text: 'Chỉ dùng 1 nhân viên kiêm nhiệm xuất khẩu' },
              { id: 'd', text: 'Tập trung 100% mọi quyết định quảng cáo tại trụ sở chính' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Cơ cấu Toàn cầu theo Địa lý tối ưu hóa khả năng thích nghi văn hóa, khẩu vị và luật pháp tại từng vùng thị trường.',
          },
          {
            id: 'imk_q08_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 8: Tổ chức Marketing Quốc tế',
            content: 'Mô hình Cơ cấu Toàn cầu theo Sản phẩm (Global Product Division) phù hợp nhất với loại hình tập đoàn nào?',
            options: [
              { id: 'a', text: 'Tập đoàn đa ngành có danh mục sản phẩm công nghệ đa dạng, áp lực đổi mới nhanh và tối ưu quy mô toàn cầu cao' },
              { id: 'b', text: 'Doanh nghiệp chỉ bán duy nhất 1 sản phẩm nông sản thô ở 1 nước láng giềng' },
              { id: 'c', text: 'Cửa hàng tạp hóa gia đình' },
              { id: 'd', text: 'Doanh nghiệp không muốn chuẩn hóa bất kỳ công đoạn sản xuất nào' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Global Product Division giúp mỗi ngành hàng tập trung phát triển công nghệ lõi và triển khai nhanh sản phẩm mới ra toàn cầu.',
          },
          {
            id: 'imk_q08_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 8: Tổ chức Marketing Quốc tế',
            content: 'Nhược điểm kinh điển của Cơ cấu Ma trận Toàn cầu (Global Matrix Structure) trong thực tế vận hành là gì?',
            options: [
              { id: 'a', text: 'Không cho phép bán hàng sang nước ngoài' },
              { id: 'b', text: 'Cơ chế báo cáo "hai sếp" dễ gây xung đột quyền lực, họp hành kéo dài và chậm ra quyết định' },
              { id: 'c', text: 'Hoàn toàn bỏ qua yếu tố khu vực địa lý' },
              { id: 'd', text: 'Không cần bất kỳ cấp quản lý trung gian nào' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Ma trận toàn cầu vi phạm nguyên tắc thống nhất chỉ huy, đòi hỏi văn hóa phối hợp rất cao để tránh ách tắc và đùn đẩy trách nhiệm.',
          },
          {
            id: 'imk_q08_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 8: Tổ chức Marketing Quốc tế',
            content: 'Giải pháp nào sau đây thuộc nhóm "Kiểm soát văn hóa" (Cultural Control) giúp gắn kết các chi nhánh Marketing quốc tế với trụ sở chính?',
            options: [
              { id: 'a', text: 'Luân chuyển quản lý giữa trụ sở chính và các công ty con, đào tạo giá trị cốt lõi chung và tổ chức hội nghị chia sẻ Best Practices toàn cầu' },
              { id: 'b', text: 'Tăng gấp đôi thuế nhập khẩu' },
              { id: 'c', text: 'Cắt đứt liên lạc trực tuyến giữa các chi nhánh khu vực' },
              { id: 'd', text: 'Chỉ đánh giá chi nhánh dựa trên số giờ làm việc hành chính' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Kiểm soát văn hóa xây dựng nhận thức và giá trị chung xuyên quốc gia, giúp xóa bỏ hội chứng "Not-Invented-Here".',
          },
        ],
      },
    },
    {
      id: 'imk_i08_assign',
      moduleId: 'imk_m08',
      classId: IMKT_COURSE_ID,
      title: 'Thuyết trình Dự án Nhóm 20% (RUB018b): Bảo vệ Chiến lược Marketing Quốc tế',
      itemType: 'ASSIGNMENT',
      summary: '',
      contentText: `### Yêu cầu Thuyết trình Dự án Nhóm Giữa kỳ (Trọng số 20% — Chuẩn Rubric RUB018b)

**Nhiệm vụ:** Trên cơ sở báo cáo nghiên cứu doanh nghiệp xuất khẩu Việt Nam (đã triển khai từ Bài tập Nhóm RUB011), nhóm hoàn thiện **Slide thuyết trình chuyên nghiệp (12–16 slide)** và trình bày bảo vệ trực tiếp trước lớp (12–15 phút trình bày + 5 phút hỏi đáp Q&A).

**Cấu trúc Slide bắt buộc:**
1. **Tổng quan doanh nghiệp & Cơ hội thị trường mục tiêu** (số liệu ITC Trade Map / WTO + chỉ số văn hóa Hofstede).
2. **Chiến lược thâm nhập & Mở rộng thị trường** (so sánh phương án và chọn phương thức tối ưu).
3. **Chiến lược 4P Quốc tế tích hợp:** Sản phẩm (Keegan & COO), Dự toán Leo thang giá (KaTeX/bảng tính), Kênh phân phối & Logistics, Xúc tiến đa văn hóa.
4. **Đề xuất Cơ cấu tổ chức bộ phận Marketing quốc tế** (Chương 8) và quản trị rủi ro đạo đức/pháp lý (**CLO6**).

> [!IMPORTANT]
> **Chuẩn đánh giá RUB018b (5 nhóm tiêu chí = 100%):** Nội dung học thuật (30%) • Cấu trúc & Trực quan Slide (20%) • Kỹ năng thuyết trình & Tương tác (20%) • Quản lý thời gian & Trả lời câu hỏi Q&A (20%) • Phối hợp nhóm đồng đều (10%). Tuân thủ nghiêm **Mức dùng AI: AI-1**.`,
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 5,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        maxPoints: 10,
        submissionHint:
          'Nộp đường link bộ Slide thuyết trình (Google Slides / Canva / PDF công khai) kèm danh sách nhóm và phân công phần trình bày của từng thành viên.',
        rubric: [
          {
            criterion: 'Nội dung học thuật & Tính thực tiễn xuất khẩu (RUB018b)',
            weightPercent: 30,
            maxPoints: 3.0,
            description:
              'Phân tích sâu sắc môi trường quốc tế, số liệu thương mại xác thực, lập luận thuyết phục về phương thức thâm nhập, 4P và mô hình tổ chức MKT QT (CLO2–CLO4, CLO6).',
          },
          {
            criterion: 'Cấu trúc logic & Thiết kế trực quan Slide (RUB018b)',
            weightPercent: 20,
            maxPoints: 2.0,
            description:
              'Bố cục mạch lạc, trực quan hóa bằng biểu đồ Hofstede, sơ đồ kênh, bảng dự toán giá rõ ràng; không nhồi nhét chữ, trích dẫn nguồn chuẩn mực.',
          },
          {
            criterion: 'Kỹ năng thuyết trình & Tương tác khán giả (RUB018b)',
            weightPercent: 20,
            maxPoints: 2.0,
            description:
              'Phong thái tự tin, giao tiếp bằng mắt, giọng nói rõ ràng truyền cảm, không đọc nguyên văn slide và biết đặt câu hỏi tương tác với lớp (CLO5).',
          },
          {
            criterion: 'Quản lý thời gian & Trả lời câu hỏi phản biện Q&A (RUB018b)',
            weightPercent: 20,
            maxPoints: 2.0,
            description:
              'Đảm bảo đúng khung 12–15 phút; trả lời trúng trọng tâm, có dẫn chứng thực tế và giữ thái độ cầu thị khi tiếp nhận phản biện.',
          },
          {
            criterion: 'Phối hợp nhóm & Chuyển tiếp mạch lạc (RUB018b)',
            weightPercent: 10,
            maxPoints: 1.0,
            description:
              'Phân chia vai trò trình bày hợp lý, chuyển tiếp mượt mà giữa các thành viên và hỗ trợ lẫn nhau trong phần hỏi đáp (CLO5).',
          },
        ],
      },
    },
    {
      id: 'imk_i08_final_quiz',
      moduleId: 'imk_m08',
      classId: IMKT_COURSE_ID,
      title: 'Đề Ôn tập Tổng hợp Cuối kỳ Marketing Quốc tế (15 câu bao phủ 8 Chương • 20 phút)',
      itemType: 'PRACTICE_QUIZ',
      summary: '',
      contentText:
        'Bài kiểm tra tổng hợp 15 câu hỏi bao phủ toàn bộ 8 Chương (6 CLOs) theo chuẩn cấu trúc đề thi học phần 079427. Đạt ≥ 60% để hoàn thành điều kiện cấp Chứng nhận Hoàn thành Khóa học Mở VNEconomics.',
      externalUrl: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      estimatedMinutes: 15,
      sortOrder: 6,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
      config: {
        timeLimitMinutes: 20,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'imk_qf_01',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1: Tổng quan Marketing Quốc tế',
            content: 'Trong khung định hướng EPRG của Perlmutter, doanh nghiệp coi toàn thế giới là một thị trường tích hợp và theo đuổi triết lý "Think Global, Act Local" thuộc định hướng nào?',
            options: [
              { id: 'a', text: 'Vị chủng (Ethnocentric)' },
              { id: 'b', text: 'Đa tâm (Polycentric)' },
              { id: 'c', text: 'Địa tâm (Geocentric)' },
              { id: 'd', text: 'Nội địa thụ động' },
            ],
            correctOptionIds: ['c'],
            explanation: 'Định hướng Địa tâm (Geocentric) tối ưu hóa nguồn lực toàn cầu kết hợp linh hoạt thích nghi địa phương.',
          },
          {
            id: 'imk_qf_02',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1: Tổng quan Marketing Quốc tế',
            content: 'Để khắc phục bẫy Tiêu chí Tự tham chiếu (Self-Reference Criterion — SRC), nhà quản trị Marketing quốc tế cần làm gì đầu tiên?',
            options: [
              { id: 'a', text: 'Áp dụng nguyên xi chiến lược thành công ở thị trường nội địa sang mọi quốc gia' },
              { id: 'b', text: 'Nhận diện các giả định văn hóa vô thức của bản thân và tách biệt chúng khỏi thực tế văn hóa – hành vi của thị trường mục tiêu' },
              { id: 'c', text: 'Ngưng toàn bộ hoạt động nghiên cứu thị trường' },
              { id: 'd', text: 'Chỉ tuyển nhân sự chưa từng ra nước ngoài' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Quy trình 4 bước khử SRC của James Lee bắt đầu bằng việc nhận diện định kiến văn hóa quê hương và đối chiếu với chuẩn mực của nước mục tiêu.',
          },
          {
            id: 'imk_qf_03',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2: Môi trường & Nghiên cứu TT Quốc tế',
            content: 'Theo mô hình 6 chiều văn hóa Hofstede, một quốc gia có chỉ số Chủ nghĩa Cá nhân (IDV) rất cao như Hoa Kỳ (~91) sẽ phù hợp nhất với thông điệp quảng cáo nhấn mạnh điều gì?',
            options: [
              { id: 'a', text: 'Sự hy sinh bản thân vì lợi ích tập thể' },
              { id: 'b', text: 'Bản sắc cá nhân độc đáo, tự do lựa chọn và thành công riêng của người tiêu dùng' },
              { id: 'c', text: 'Sự phục tùng tuyệt đối trật tự thứ bậc truyền thống' },
              { id: 'd', text: 'Khuyến khích cả đại gia đình dùng chung một tài khoản cá nhân' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Xã hội cá nhân chủ nghĩa cao (IDV cao) đề cao cái tôi, sự khác biệt cá nhân và quyền tự quyết.',
          },
          {
            id: 'imk_qf_04',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2: Môi trường & Nghiên cứu TT Quốc tế',
            content: 'Khi thiết kế bảng hỏi khảo sát người tiêu dùng tại Đức và Nhật Bản từ bản gốc tiếng Việt, kỹ thuật nào giúp kiểm soát sai lệch sắc thái ngôn ngữ hiệu quả nhất?',
            options: [
              { id: 'a', text: 'Dịch ngược (Back-Translation) kết hợp thử nghiệm trước (Pre-test) với người bản xứ' },
              { id: 'b', text: 'Chỉ dùng bản tiếng Việt cho tất cả các quốc gia' },
              { id: 'c', text: 'Lược bỏ 50% câu hỏi để giảm độ dài' },
              { id: 'd', text: 'Chỉ phỏng vấn nhân viên nội bộ công ty tại Việt Nam' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Back-Translation giúp phát hiện sớm các thuật ngữ bị biến nghĩa khi chuyển ngôn ngữ và đảm bảo tính tương đương đo lường.',
          },
          {
            id: 'imk_qf_05',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Phương pháp Thâm nhập Thị trường',
            content: 'So với Xuất khẩu và Cấp phép (Licensing), Liên doanh (Joint Venture) mang lại lợi thế nổi bật nào cho doanh nghiệp khi thâm nhập một thị trường mới nổi phức tạp?',
            options: [
              { id: 'a', text: 'Không cần bỏ bất kỳ đồng vốn đầu tư nào' },
              { id: 'b', text: 'Chia sẻ rủi ro tài chính, tận dụng mạng lưới phân phối và hiểu biết pháp lý – văn hóa của đối tác bản địa' },
              { id: 'c', text: 'Đảm bảo 100% không bao giờ xảy ra bất đồng quản trị' },
              { id: 'd', text: 'Được miễn hoàn toàn luật doanh nghiệp của nước sở tại' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Liên doanh kết hợp thế mạnh công nghệ/thương hiệu của doanh nghiệp nước ngoài với am hiểu địa phương và kênh phân phối của đối tác sở tại.',
          },
          {
            id: 'imk_qf_06',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Phương pháp Thâm nhập Thị trường',
            content: 'Một doanh nghiệp SME xuất khẩu cà phê Việt Nam có nguồn vốn hạn chế, muốn chinh phục vững chắc thị trường Đức trước rồi mới mở rộng sang Pháp và Hà Lan. Đây là chiến lược mở rộng nào?',
            options: [
              { id: 'a', text: 'Chiến lược Vòi phun (Sprinkler)' },
              { id: 'b', text: 'Chiến lược Thác nước (Waterfall)' },
              { id: 'c', text: 'Chiến lược Rút lui khẩn cấp' },
              { id: 'd', text: 'Chiến lược Bán phá giá liên tục' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Chiến lược Thác nước thâm nhập tuần tự từng thị trường để tập trung nguồn lực và tích lũy kinh nghiệm trước khi mở rộng tiếp.',
          },
          {
            id: 'imk_qf_07',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4: Chiến lược Sản phẩm Quốc tế',
            content: 'Trong ma trận 5 chiến lược của Warren Keegan, việc điều chỉnh cả công thức sản phẩm (giảm đường, thêm vị Matcha) lẫn kịch bản quảng cáo phù hợp văn hóa bản địa gọi là gì?',
            options: [
              { id: 'a', text: 'Mở rộng trực tiếp (Straight Extension)' },
              { id: 'b', text: 'Thích nghi truyền thông (Communication Adaptation)' },
              { id: 'c', text: 'Thích nghi kép (Dual Adaptation)' },
              { id: 'd', text: 'Tiêu chuẩn hóa toàn cầu' },
            ],
            correctOptionIds: ['c'],
            explanation: 'Dual Adaptation thay đổi đồng thời cả sản phẩm lẫn thông điệp truyền thông để thích nghi sâu với thị trường nước ngoài.',
          },
          {
            id: 'imk_qf_08',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4: Chiến lược Sản phẩm Quốc tế',
            content: 'Để phòng ngừa nạn đầu cơ thương hiệu (Trademark Squatting) trước khi xuất khẩu sang nhiều quốc gia, doanh nghiệp Việt Nam nên thực hiện thủ tục nào?',
            options: [
              { id: 'a', text: 'Đăng ký bảo hộ nhãn hiệu quốc tế sớm qua Hệ thống Madrid (WIPO)' },
              { id: 'b', text: 'Chờ đến khi bán được 10 triệu USD mới đăng ký nhãn hiệu' },
              { id: 'c', text: 'Chỉ đăng ký tên miền nội địa .vn' },
              { id: 'd', text: 'Không in tên thương hiệu lên bao bì sản phẩm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Hệ thống Madrid giúp đăng ký bảo hộ nhãn hiệu đồng thời tại nhiều quốc gia thành viên trước khi sản phẩm ra mắt.',
          },
          {
            id: 'imk_qf_09',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5: Chiến lược Giá Quốc tế',
            content: 'Một thùng hàng có giá xuất xưởng 50 USD, vận tải + bảo hiểm quốc tế 10 USD (CIF = 60 USD). Nhờ chứng nhận xuất xứ EVFTA, thuế nhập khẩu giảm từ 10% xuống 0%. Nếu nhà nhập khẩu cộng lãi 20% và nhà bán lẻ cộng lãi 25%, giá bán lẻ giảm được bao nhiêu USD nhờ thuế suất 0%?',
            options: [
              { id: 'a', text: 'Giảm đúng 6,00 USD' },
              { id: 'b', text: 'Giảm 9,00 USD (từ 99,00 USD xuống 90,00 USD)' },
              { id: 'c', text: 'Giảm 5,00 USD' },
              { id: 'd', text: 'Không thay đổi giá bán lẻ' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Khi thuế 10%: P = 60 × 1,1 × 1,2 × 1,25 = 99 USD. Khi thuế 0%: P = 60 × 1,0 × 1,2 × 1,25 = 90 USD. Chênh lệch tiết kiệm là 9,00 USD (lớn hơn tiền thuế 6 USD nhờ hiệu ứng số nhân).',
          },
          {
            id: 'imk_qf_10',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5: Chiến lược Giá Quốc tế',
            content: 'Hiện tượng hàng chính hãng được thương nhân không được ủy quyền mua ở nước giá rẻ mang sang bán lại ở nước giá cao gọi là gì?',
            options: [
              { id: 'a', text: 'Thị trường xám / Nhập khẩu song song (Gray Market)' },
              { id: 'b', text: 'Hàng giả mạo thương hiệu (Counterfeit)' },
              { id: 'c', text: 'Thương mại đối lưu (Countertrade)' },
              { id: 'd', text: 'Định giá hớt váng nội địa' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thị trường xám là hiện tượng nhập khẩu song song hàng chính hãng ngoài kênh phân phối được ủy quyền do chênh lệch giá giữa các nước.',
          },
          {
            id: 'imk_qf_11',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6: Phân phối Sản phẩm Quốc tế',
            content: 'Hình thức một doanh nghiệp mới xuất khẩu gửi sản phẩm đi nhờ qua hệ thống kênh phân phối quốc tế có sẵn của một doanh nghiệp lớn hơn có mặt hàng bổ sung gọi là gì?',
            options: [
              { id: 'a', text: 'Phân phối cộng sinh (Piggybacking)' },
              { id: 'b', text: 'Bán phá giá đột xuất' },
              { id: 'c', text: 'Liên doanh sản xuất' },
              { id: 'd', text: 'Cấp phép công nghệ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Piggybacking giúp doanh nghiệp nhỏ (Rider) thâm nhập thị trường quốc tế nhanh với chi phí kênh thấp thông qua mạng lưới của doanh nghiệp lớn (Carrier).',
          },
          {
            id: 'imk_qf_12',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 6: Phân phối Sản phẩm Quốc tế',
            content: 'Chỉ số nào phản ánh chính xác nhất sức tiêu thụ thực tế của người tiêu dùng cuối cùng tại thị trường nước ngoài, giúp tránh ảo giác hàng ứ đọng tại kho trung gian?',
            options: [
              { id: 'a', text: 'Dữ liệu bán ra (Sell-out Data)' },
              { id: 'b', text: 'Chỉ nhìn vào lượng hàng xuất khỏi nhà máy (Sell-in Data)' },
              { id: 'c', text: 'Số lượng container đặt trước trên tàu biển' },
              { id: 'd', text: 'Số lượng nhân viên hành chính của hãng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Sell-out Data đo lượng hàng thực sự bán tới tay người mua cuối cùng, giúp quản trị kênh chính xác và phát hiện sớm tồn kho ảo.',
          },
          {
            id: 'imk_qf_13',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 7: Chiến lược Xúc tiến Quốc tế',
            content: 'Chiến lược quảng cáo quốc tế giữ nguyên Ý tưởng lớn (Big Idea) toàn cầu nhưng thay đổi diễn viên, bối cảnh và sắc thái ngôn ngữ cho từng quốc gia được gọi là gì?',
            options: [
              { id: 'a', text: 'Quảng cáo theo khuôn mẫu (Pattern Advertising)' },
              { id: 'b', text: 'Quảng cáo so sánh trực diện' },
              { id: 'c', text: 'Xuất khẩu gián tiếp' },
              { id: 'd', text: 'Tiêu chuẩn hóa tuyệt đối' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Pattern Advertising cân bằng giữa bản sắc thương hiệu toàn cầu và sự gần gũi văn hóa bản địa.',
          },
          {
            id: 'imk_qf_14',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 8: Tổ chức Marketing Quốc tế',
            content: 'Mô hình cơ cấu tổ chức nào chia thế giới thành các khối khu vực tự chủ (Châu Âu, Bắc Mỹ, APAC...) nhằm tối đa hóa khả năng thích nghi văn hóa và luật pháp địa phương?',
            options: [
              { id: 'a', text: 'Cơ cấu Toàn cầu theo Khu vực Địa lý (Global Area Division)' },
              { id: 'b', text: 'Cơ cấu Toàn cầu theo Sản phẩm (Global Product Division)' },
              { id: 'c', text: 'Phòng Xuất khẩu nội địa' },
              { id: 'd', text: 'Cơ cấu Chức năng thuần túy' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Global Area Division trao quyền quản trị tổng thể các dòng sản phẩm theo từng vùng địa lý để đáp ứng sát đặc thù văn hóa và pháp lý.',
          },
          {
            id: 'imk_qf_15',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1–8: Đạo đức & Liêm chính KD Quốc tế (CLO6)',
            content: 'Hành vi nào sau đây VI PHẠM chuẩn mực đạo đức nghề nghiệp và trách nhiệm pháp lý của nhà quản trị Marketing xuất nhập khẩu (CLO6)?',
            options: [
              { id: 'a', text: 'Đăng ký bảo hộ nhãn hiệu qua Hệ thống Madrid và minh bạch hồ sơ xuất xứ C/O' },
              { id: 'b', text: 'Gian lận xuất xứ "Made in Vietnam" cho hàng nhập khẩu chỉ đóng gói lại để né thuế và lạm dụng chuyển giá (Transfer Pricing) để trốn thuế' },
              { id: 'c', text: 'Hợp tác đầy đủ với cơ quan điều tra chống bán phá giá bằng sổ sách kế toán minh bạch' },
              { id: 'd', text: 'Chủ động thu hồi lô hàng lỗi và công bố minh bạch trong vòng 24 giờ' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Gian lận xuất xứ (Origin Fraud) và lạm dụng giá chuyển giao để trốn thuế là các vi phạm nghiêm trọng về pháp lý thương mại quốc tế và đạo đức kinh doanh CLO6.',
          },
        ],
      },
    },
  ];

  const announcements: LmsAnnouncement[] = [
    {
      id: 'imk_ann_1',
      classId: IMKT_COURSE_ID,
      authorName: 'Ban biên tập VNEconomics',
      title: 'Chào mừng đến với Khóa học Mở: Marketing Quốc tế (079427) — Chuẩn v2.2',
      content:
        'Khóa học Marketing Quốc tế (/lms/IMKT01 • 3 Tín chỉ • 8 Chương • 150 giờ) đã sẵn sàng với trọn bộ 16 bài giảng chuyên sâu, 8 video học thuật quốc tế, 48 thẻ Flashcards song ngữ, 63 câu hỏi trắc nghiệm có giải thích chi tiết (bao gồm Đề Tổng hợp 15 câu) và 2 bài tập Dự án Nhóm theo chuẩn Rubric RUB011 & RUB018b. Chúc bạn học tập hiệu quả!',
      isPinned: true,
      createdAt: now,
    },
    {
      id: 'imk_ann_2',
      classId: IMKT_COURSE_ID,
      authorName: 'Ban biên tập VNEconomics',
      title: 'Lưu ý Chính sách Liêm chính Học thuật (AI-1) & Nguồn Dữ liệu Thương mại',
      content:
        'Khi thực hiện Bài tập Nhóm RUB011 (Chương 7) và Thuyết trình Dự án RUB018b (Chương 8), sinh viên tuân thủ mức AI-1 (tự phân tích, không dùng AI viết hộ) và trích dẫn số liệu kim ngạch, thuế suất FTA từ các nguồn chính thống như WTO, ITC Trade Map, Tổng cục Hải quan và báo cáo doanh nghiệp.',
      isPinned: false,
      createdAt: now,
    },
  ];

  return { lmsClass, modules, items, announcements };
}

