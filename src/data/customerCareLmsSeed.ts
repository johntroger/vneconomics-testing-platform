import type {
  LmsAnnouncement,
  LmsClass,
  LmsItem,
  LmsModule,
} from '../types/lms.ts';

export const CARE_COURSE_ID = 'public_lms_care_077277';
export const CARE_JOIN_CODE = 'CARE01';

/**
 * Khóa học Mở Miễn phí: Chăm sóc khách hàng (Customer Care — Mã HP: 077277)
 * Biên soạn theo Chuẩn VNEconomics LMS v2.2:
 * - Bám sát 100% Đề cương học phần 077277 (2 Tín chỉ • 100 giờ: 15g lý thuyết + 30g trải nghiệm thực tế + 55g tự học • 4 Tuần • 5 CLOs)
 * - 8 bài giảng ngắn (2 bài/chương, >= 1.500 từ/chương) tích hợp KaTeX (CSAT, NPS, CES, SERVQUAL, FCR, AHT, SLA, Mystery Shopping)
 * - 4 video YouTube oEmbed 200 OK + 6 cổng OER 200 OK (OpenStax, UMN OTL, HubSpot Academy)
 * - 24 Flashcards + 39 câu Quiz tính giờ (4 Quiz chương + Đề Tổng hợp 15 câu) + 2 Bài tập Rubric (RUB002 10% & RUB018b 20%, AI-1)
 */
export function buildCustomerCareDemoSeed(now = new Date().toISOString()): {
  lmsClass: LmsClass;
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
} {
  const lmsClass: LmsClass = {
    id: CARE_COURSE_ID,
    ownerId: 'SYSTEM_VNE_OPEN',
    courseId: '077277',
    title: 'Chăm sóc khách hàng (077277) — Khóa học Mở Miễn phí',
    description:
      'Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 077277 • 2 Tín chỉ • 100 giờ • 4 Tuần). Trang bị tư duy dịch vụ khách hàng xuất sắc và kỹ năng thực chiến: tổng quan CSKH & đo lường sự thỏa mãn (CSAT, NPS, CES, SERVQUAL), năng lực nhân viên CSKH – giao dịch điện thoại – quản trị xung đột (LAST/HEARD), lập kế hoạch CSKH toàn diện – quản lý hồ sơ khách hàng & công cụ số hóa (Omnichannel, Helpdesk, AI), cùng 30 giờ trải nghiệm khảo sát thực tế tại siêu thị/doanh nghiệp bán lẻ.',
    semester: '2 Tín chỉ • 100 giờ • Miễn phí',
    joinCode: CARE_JOIN_CODE,
    coverTheme: 'rose-coral',
    enrollmentMode: 'OPEN_CATALOG',
    status: 'PUBLISHED',
    allowQa: true,
    syllabus: {
      instructorName: 'Ban biên tập VNEconomics',
      instructorTitle: 'Hệ thống Học tập Mở VNEconomics',
      contactEmail: 'info.vneconomics@gmail.com',
      officeHours: '15 giờ lý thuyết + 30 giờ đi thực tế, trải nghiệm + 55 giờ tự học (Tổng 100 giờ • 2 Tín chỉ)',
      learningOutcomes: [
        'CLO1 (K2): Xác định các yếu tố ảnh hưởng đến sự thỏa mãn khách hàng, các trở ngại và khó khăn của hoạt động chăm sóc khách hàng của các doanh nghiệp trong bối cảnh hiện tại.',
        'CLO2 (K2): Phân tích các bước tiến hành lập kế hoạch chăm sóc khách hàng và quản lý hồ sơ thông tin khách hàng.',
        'CLO3 (S1, S3): Phối hợp các kỹ năng giao tiếp, làm việc nhóm, tư duy sáng tạo, năng lực phát hiện và giải quyết những vấn đề trong công tác Chăm sóc khách hàng.',
        'CLO4 (S4): Tích hợp các công cụ số hóa khi nghiên cứu quy trình và vận hành hoạt động Chăm sóc khách hàng.',
        'CLO5 (A1, A2): Rèn luyện trách nhiệm xã hội, thái độ tích cực, tinh thần trách nhiệm, ý thức tự học và chủ động nghiên cứu của người làm công tác Chăm sóc khách hàng.',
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
        { week: 'Tuần 1 (25g)', topic: 'Chương 1: Tổng quan về Chăm sóc Khách hàng & Đo lường Sự thỏa mãn', activity: '2 bài giảng + video + 6 Flashcards + Quiz C1 (6 câu)' },
        { week: 'Tuần 2 (25g)', topic: 'Chương 2: Nhân viên CSKH, Giao dịch Điện thoại & Quản trị Xung đột', activity: '2 bài giảng + video + 6 Flashcards + Quiz C2 (6 câu)' },
        { week: 'Tuần 2–3 (20g)', topic: 'Chương 3: Quản lý CSKH Toàn diện, Lập Kế hoạch & Số hóa Hồ sơ Khách hàng', activity: '2 bài giảng + video + 6 Flashcards + Quiz C3 + Bài tập RUB002 (10%)' },
        { week: 'Tuần 3–4 (30g)', topic: 'Chương 4: Thực hành Trải nghiệm Thực tế tại Siêu thị/Bán lẻ & Báo cáo Tổng kết', activity: '2 bài giảng + video + 6 Flashcards + Quiz C4 + Thuyết trình RUB018b (20%) + Đề Tổng hợp (15 câu)' },
      ],
      capstoneScenario: {
        title: 'Dự án Trải nghiệm Thực tế 30 Tiết: Kiểm toán Chất lượng Chăm sóc Khách hàng tại Siêu thị / Doanh nghiệp Bán lẻ',
        description:
          'Dựa theo nội dung Thực hành ngoài 30 tiết của Đề cương 077277, nhóm sinh viên đóng vai khách hàng bí mật (Mystery Shopper) kết hợp khảo sát thực tế tại một siêu thị bán lẻ (như Unimax, Co.opmart, WinMart, AEON, Bách Hóa Xanh...) hoặc chuỗi cửa hàng dịch vụ. Nhóm thu thập dữ liệu bằng công cụ số (Google Forms/QR Survey), đánh giá các yếu tố ảnh hưởng sự thỏa mãn khách hàng theo thang SERVQUAL/CSAT, chỉ ra rào cản/điểm nghẽn CSKH hiện tại và đề xuất kế hoạch cải tiến toàn diện.',
        deliverables: [
          'Bài tập Thực hành Chương 3 (RUB002 — 10%, 4 tiêu chí): Lập Kế hoạch CSKH & Thiết kế Phiếu thu thập/quản lý hồ sơ thông tin khách hàng số hóa',
          'Báo cáo & Thuyết trình Nhóm Trải nghiệm Thực tế (RUB018b — 20%): Phân tích yếu tố thỏa mãn, rào cản CSKH tại siêu thị/doanh nghiệp bán lẻ và giải pháp cải tiến',
          'Đề Ôn tập Tổng hợp Cuối kỳ (15 câu • 20 phút • phủ đều 4 Chương và 5 CLOs)',
        ],
      },
      resourcePortals: [
        { name: 'OpenStax — Principles of Marketing (CC-BY 4.0)', url: 'https://openstax.org/details/books/principles-marketing', category: 'Giáo trình OER' },
        { name: 'OpenStax — Introduction to Business', url: 'https://openstax.org/details/books/introduction-business', category: 'Quản trị Doanh nghiệp' },
        { name: 'OpenStax — Business Ethics (Đạo đức Dịch vụ)', url: 'https://openstax.org/details/books/business-ethics', category: 'Đạo đức & Tuân thủ' },
        { name: 'Business Communication for Success (UMN OTL)', url: 'https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success', category: 'Giao tiếp Khách hàng' },
        { name: 'Principles of Marketing (UMN OTL)', url: 'https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing', category: 'Marketing Dịch vụ' },
        { name: 'HubSpot Academy — Customer Service & CX', url: 'https://academy.hubspot.com/', category: 'Công cụ Số hóa CSKH' },
      ],
    },
    createdAt: now,
    updatedAt: now,
  };

  const modules: LmsModule[] = [
    {
      id: 'car_m00',
      classId: CARE_COURSE_ID,
      title: 'Tổng quan & Định hướng học tập (077277)',
      description: 'Lộ trình 4 tuần (100 giờ: 15g lý thuyết + 30g trải nghiệm thực tế + 55g tự học), chuẩn đầu ra 5 CLOs, quy chế 20–20–60 và chính sách AI-1.',
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'car_m01',
      classId: CARE_COURSE_ID,
      title: 'Chương 1: Tổng quan về Chăm sóc Khách hàng & Công tác CSKH',
      description: 'Tuần 1 • 25 giờ • CLO1, CLO3, CLO4, CLO5 • Khái niệm, phân loại khách hàng, các giai đoạn đáp ứng, xu hướng nghề CSKH và công cụ đo lường CSAT/NPS/CES/SERVQUAL.',
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'car_m02',
      classId: CARE_COURSE_ID,
      title: 'Chương 2: Nhân viên Chăm sóc Khách hàng, Giao dịch Điện thoại & Quản trị Xung đột',
      description: 'Tuần 2 • 25 giờ • CLO1–CLO5 • Chân dung năng lực & thái độ nhân viên CSKH, các điều cấm kỵ giao tiếp, chuẩn giao dịch qua điện thoại và xử lý phàn nàn theo mô hình LAST/HEARD.',
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'car_m03',
      classId: CARE_COURSE_ID,
      title: 'Chương 3: Quản lý CSKH Toàn diện, Lập Kế hoạch & Công cụ Số hóa Hồ sơ Khách hàng',
      description: 'Tuần 2–3 • 20 giờ • CLO2, CLO3, CLO4, CLO5 • Quy trình lập kế hoạch CSKH, quản lý cơ sở dữ liệu & hồ sơ khách hàng, công cụ số hóa Omnichannel/Helpdesk/AI + Bài tập RUB002 (10%).',
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'car_m04',
      classId: CARE_COURSE_ID,
      title: 'Chương 4: Thực hành Trải nghiệm Thực tế CSKH tại Siêu thị/Bán lẻ & Báo cáo Tổng kết',
      description: 'Tuần 3–4 • 30 giờ trải nghiệm + Báo cáo • CLO1–CLO5 • Phương pháp Mystery Shopping, phân tích rào cản CSKH tại siêu thị bán lẻ, Thuyết trình nhóm RUB018b (20%) & Đề Tổng hợp 15 câu.',
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
  ];

  const baseItem = {
    classId: CARE_COURSE_ID,
    fileUrl: '',
    fileName: '',
    fileSize: 0,
    fileMime: '',
    externalUrl: '',
    isPublished: true,
    createdAt: now,
    updatedAt: now,
  };

  const items: LmsItem[] = [
    // =========================================================================
    // TOPIC 0: TỔNG QUAN & ĐỊNH HƯỚNG HỌC TẬP (2 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'car_i00_guide',
      moduleId: 'car_m00',
      itemType: 'ARTICLE',
      title: 'Hướng dẫn lộ trình 4 tuần (100 giờ), Quy chế 20–20–60 & Chính sách AI-1 (077277)',
      summary: 'Đề cương học phần Chăm sóc khách hàng (2 Tín chỉ • 15g lý thuyết + 30g trải nghiệm thực tế + 55g tự học), 5 CLOs và hướng dẫn tự học.',
      contentText: `# Chào mừng đến với khóa học Chăm sóc khách hàng (077277)

Học phần **Chăm sóc khách hàng** (*Customer Care*, Mã HP: **077277**) thuộc khối kiến thức **Cốt lõi ngành** (Ngành Marketing — Khoa Quản trị Kinh doanh), quy mô **2 Tín chỉ • 100 giờ học tập** gồm **15 giờ lý thuyết**, **30 giờ đi thực tế trải nghiệm tại doanh nghiệp/siêu thị bán lẻ** và **55 giờ tự học/nghiên cứu**. Khóa học được biên soạn theo chuẩn **VNEconomics LMS v2.2**, bám sát các tài liệu kinh điển của **Adam Toporek (2022)** (*Dịch vụ khách hàng hoàn hảo*), **Robert W. Lucas (2019)** (*Customer Service Skills for Success 7E*), **Lưu Đan Thọ & Lượng Văn Quốc (2016)**, **Phạm Ái Minh (2017)** và **Trịnh Minh Thảo (2016)**.

## 1. Lộ trình học tập 4 tuần (100 giờ)

| Tuần | Nội dung trọng tâm | Thời lượng | Đầu ra & Đánh giá |
| :--- | :--- | :---: | :--- |
| **Tuần 1** | Chương 1: Tổng quan CSKH, các yếu tố thỏa mãn & công cụ đo lường (CSAT, NPS, CES, SERVQUAL) | 25g (5g LT + 20g TH) | 2 bài giảng, 1 video, 6 Flashcards, Quiz C1 (6 câu) |
| **Tuần 2** | Chương 2: Nhân viên CSKH, giao dịch qua điện thoại & quản trị xung đột khách hàng | 25g (5g LT + 20g TH) | 2 bài giảng, 1 video, 6 Flashcards, Quiz C2 (6 câu) |
| **Tuần 2–3** | Chương 3: Quản lý CSKH toàn diện, lập kế hoạch CSKH & số hóa hồ sơ thông tin khách hàng | 20g | 2 bài giảng, 1 video, 6 Flashcards, Quiz C3 + **Bài tập RUB002 (10%)** |
| **Tuần 3–4** | Chương 4: Thực hành trải nghiệm thực tế 30 tiết tại siêu thị/bán lẻ & Báo cáo tổng kết | 30g trải nghiệm + Ôn tập | 2 bài giảng, 1 video, 6 Flashcards, Quiz C4 + **Thuyết trình RUB018b (20%)** + **Đề Tổng hợp 15 câu** |

## 2. Cơ cấu đánh giá học phần (QU_QC98_20-20-60)

- **Đánh giá thường xuyên (20%):** Chuyên cần & thái độ tham dự (**RUB001** — 10%) + Bài tập thực hành (**RUB002** — 10%).
- **Điểm Giữa kỳ (20%):** Thuyết trình nhóm kết quả trải nghiệm thực tế (**RUB018b** — 20%).
- **Điểm Thi kết thúc học phần (60%):** Đánh giá tổng hợp tự luận/tình huống và Đề ôn tập 15 câu bao phủ 5 CLOs (Điểm đạt tối thiểu **4,0/10**; tham dự tối thiểu **80%** thời lượng học tập).

> [!IMPORTANT]
> **Chính sách sử dụng Trí tuệ Nhân tạo (Mức dùng AI: AI-1 — Hỗ trợ nghiên cứu & định dạng có khai báo)**
> Sinh viên được phép dùng AI ở mức **AI-1** để gợi ý cấu trúc phiếu khảo sát, kiểm tra công thức CSAT/NPS/SERVQUAL hoặc rà soát kịch bản xử lý khiếu nại. **Nghiêm cấm** ngụy tạo dữ liệu khảo sát thực tế tại siêu thị/doanh nghiệp bán lẻ. Mọi bài nộp phải đính kèm minh chứng quan sát thật và mục *Khai báo sử dụng AI*.`,
      config: {},
      estimatedMinutes: 15,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'car_i00_oer',
      moduleId: 'car_m00',
      itemType: 'DOCUMENT',
      title: 'Kho Học liệu Mở OER Quốc tế về Dịch vụ Khách hàng & Giao tiếp Kinh doanh',
      summary: 'Danh mục 6 nguồn tài liệu mở chính thống (OpenStax, UMN OTL, HubSpot Academy) đã kiểm duyệt 200 OK phục vụ tự học và khảo sát thực tế.',
      externalUrl: 'https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success',
      contentText: `### Danh mục học liệu mở chính thức của khóa học (đã kiểm duyệt 200 OK)

1. **Business Communication for Success (UMN OTL):** [open.umn.edu/opentextbooks/textbooks/business-communication-for-success](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success) — Kỹ năng giao tiếp kinh doanh, lắng nghe tích cực, giao tiếp qua điện thoại và xử lý xung đột.
2. **OpenStax — Principles of Marketing (CC-BY 4.0):** [openstax.org/details/books/principles-marketing](https://openstax.org/details/books/principles-marketing) — Giá trị khách hàng, chất lượng dịch vụ, hành trình trải nghiệm và giữ chân khách hàng.
3. **Principles of Marketing (UMN OTL):** [open.umn.edu/opentextbooks/textbooks/principles-of-marketing](https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing) — Marketing dịch vụ, đo lường sự thỏa mãn và thiết kế chương trình chăm sóc khách hàng.
4. **OpenStax — Introduction to Business:** [openstax.org/details/books/introduction-business](https://openstax.org/details/books/introduction-business) — Vận hành dịch vụ bán lẻ, quản trị chất lượng và chuyển đổi số doanh nghiệp.
5. **OpenStax — Business Ethics:** [openstax.org/details/books/business-ethics](https://openstax.org/details/books/business-ethics) — Đạo đức nghề nghiệp, minh bạch thông tin và bảo mật dữ liệu cá nhân khách hàng (CLO5).
6. **HubSpot Academy — Customer Service & CX:** [academy.hubspot.com](https://academy.hubspot.com/) — Hệ thống bài học thực hành về Helpdesk, Omnichannel, CSAT/NPS và tự động hóa CSKH (CLO4).`,
      config: {},
      estimatedMinutes: 10,
      sortOrder: 1,
    },

    // =========================================================================
    // CHƯƠNG 1: TỔNG QUAN VỀ CHĂM SÓC KHÁCH HÀNG & CÔNG TÁC CSKH (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'car_i01_art1',
      moduleId: 'car_m01',
      itemType: 'ARTICLE',
      title: 'Bài 1.1: Khái niệm, Phân loại Khách hàng & Bản chất Công tác Chăm sóc Khách hàng',
      summary: 'Khái niệm khách hàng nội bộ và bên ngoài, 4 giai đoạn đáp ứng khách hàng, vai trò chiến lược của CSKH và các xu hướng nghề CSKH trong kỷ nguyên số.',
      contentText: `# Bài 1.1: Khái niệm, Phân loại Khách hàng & Bản chất Công tác Chăm sóc Khách hàng

## 1. Khách hàng là ai? Phân loại và tầm quan trọng sống còn đối với doanh nghiệp

Theo quan điểm hiện đại của **Trịnh Minh Thảo (2016)** và **Robert W. Lucas (2019)**, **khách hàng không phải là một giao dịch đơn lẻ mà là một mối quan hệ dài hạn** tạo nên dòng tiền và lý do tồn tại của doanh nghiệp. Trong khoa học quản trị dịch vụ, khách hàng được phân làm **2 nhóm lớn** không thể tách rời:

1. **Khách hàng bên ngoài (External Customers):** Là các cá nhân hoặc tổ chức trực tiếp tìm hiểu, mua sắm, sử dụng và trả tiền cho sản phẩm/dịch vụ của doanh nghiệp. Họ có thể chia theo hành vi và mức độ gắn bó thành: *Khách hàng tiềm năng (Prospects)*, *Khách hàng mua lần đầu (First-time Buyers)*, *Khách hàng mua lặp lại (Repeat Customers)*, *Khách hàng trung thành (Loyal Customers)* và *Người truyền bá thương hiệu (Brand Advocates)*.
2. **Khách hàng nội bộ (Internal Customers):** Chính là các nhân viên, đồng nghiệp và các phòng ban khác nhau bên trong doanh nghiệp (ví dụ: bộ phận Kho vận là nhà cung cấp dịch vụ cho bộ phận Bán hàng; bộ phận IT là nhà cung cấp dịch vụ cho tổng đài viên CSKH). **Nguyên lý dây chuyền dịch vụ – lợi nhuận (Service–Profit Chain)** chứng minh rằng: *một doanh nghiệp không bao giờ có thể chăm sóc khách hàng bên ngoài tốt hơn cách họ đối xử với khách hàng nội bộ của chính mình.*

Tầm quan trọng của khách hàng thể hiện ở 3 quy luật kinh tế thực nghiệm:
- **Chi phí thu hút mới đắt gấp 5–7 lần chi phí giữ chân:** Theo các nghiên cứu quản trị dịch vụ, chỉ cần tăng tỷ lệ giữ chân khách hàng thêm **5%** có thể làm tăng lợi nhuận ròng từ **25% đến 95%**.
- **Hiệu ứng lan tỏa bất đối xứng:** Một khách hàng hài lòng thường kể cho 3–5 người quen, nhưng một khách hàng bức xúc có thể kể cho 10–15 người — và trong kỷ nguyên mạng xã hội (Facebook, TikTok, Google Maps), một bài đăng phàn nàn có thể tiếp cận hàng trăm nghìn người chỉ sau một đêm.
- **Nguồn dữ liệu đổi mới sản phẩm miễn phí:** Phản hồi, góp ý và cả những lời phàn nàn của khách hàng là "mỏ vàng" giúp doanh nghiệp cải tiến sản phẩm nhanh hơn đối thủ.

## 2. Công tác chăm sóc khách hàng & 4 Giai đoạn đáp ứng khách hàng

**Chăm sóc khách hàng (Customer Care)** là tổng hợp tất cả các hoạt động, tương tác và cảm xúc tích cực mà doanh nghiệp mang lại cho khách hàng **trước, trong và sau khi mua hàng** nhằm thỏa mãn nhu cầu hiện tại, dự đoán nhu cầu tiềm ẩn và xây dựng niềm tin bền vững. Khác với *Dịch vụ khách hàng (Customer Service)* vốn thường mang tính phản ứng khi khách hàng liên hệ, **Chăm sóc khách hàng (Customer Care)** mang tính **chủ động, thấu cảm và hướng tới gắn kết cảm xúc lâu dài**.

Quá trình đáp ứng nhu cầu khách hàng phát triển qua **4 giai đoạn tiến hóa**:
1. **Giai đoạn 1 — Giao dịch thuần túy (Transactional):** Chỉ tập trung bán được hàng, thu tiền xong là kết thúc mối quan hệ; dịch vụ hậu mãi bị xem là gánh nặng chi phí.
2. **Giai đoạn 2 — Phản ứng hỗ trợ (Reactive Support):** Thiết lập đường dây nóng, quầy đổi trả để tiếp nhận và xử lý khi khách hàng gặp sự cố hoặc khiếu nại.
3. **Giai đoạn 3 — Chủ động chăm sóc (Proactive Care):** Chủ động hướng dẫn sử dụng, nhắc lịch bảo dưỡng, hỏi thăm mức độ hài lòng sau mua và ngăn ngừa sự cố trước khi khách hàng phải gọi điện phàn nàn.
4. **Giai đoạn 4 — Kiến tạo trải nghiệm xuất sắc & Đồng sáng tạo (Experience & Advocacy):** Cá nhân hóa toàn diện trên mọi điểm chạm đa kênh (Omnichannel), mang lại "khoảnh khắc WOW" khiến khách hàng tự nguyện trở thành đại sứ thương hiệu.

## 3. Cơ hội, thách thức và 5 xu hướng mới của nghề Chăm sóc khách hàng

Trong bối cảnh chuyển đổi số mạnh mẽ, nghề CSKH đang chuyển dịch từ vị trí "trực tổng đài thụ động" sang **Chuyên viên Thành công Khách hàng (Customer Success)** với 5 xu hướng nổi bật:
- **Chăm sóc đa kênh hợp nhất (Omnichannel Care):** Khách hàng bắt đầu chat trên Zalo/Facebook, gọi hotline rồi đến trực tiếp cửa hàng đều được nhận diện liền mạch mà không phải lặp lại câu chuyện.
- **Tự phục vụ thông minh (AI Self-Service & Chatbot 24/7):** Ứng dụng AI trả lời tức thì 60%–70% câu hỏi lặp lại (tra cứu đơn hàng, chính sách đổi trả), giải phóng nhân sự để tập trung vào các tình huống cần sự thấu cảm sâu sắc của con người.
- **Cá nhân hóa dựa trên dữ liệu thời gian thực (Hyper-personalization):** Ghi nhớ lịch sử mua hàng, sở thích và thói quen để gợi ý chăm sóc đúng lúc, đúng kênh.
- **Tốc độ phản hồi tức thời (Zero-friction & Instant Response):** Thế hệ khách hàng số (Gen Z, Millennials) kỳ vọng thời gian phản hồi trên chat dưới 2 phút và thủ tục đổi trả không rườm rà.
- **Thách thức về áp lực cảm xúc & đạo đức dữ liệu:** Nhân viên CSKH đối mặt nguy cơ kiệt sức cảm xúc (*Emotional Burnout*) khi xử lý khủng hoảng truyền thông và phải tuân thủ nghiêm ngặt quyền riêng tư dữ liệu khách hàng (CLO5).

> [!EXAMPLE]
> **Tình huống thực tế 1.1 — Chuyển từ "Phản ứng" sang "Chủ động" tại chuỗi bán lẻ điện máy Việt Nam**
> Thay vì đợi khách hàng mua máy lạnh gọi điện báo lỗi sau nhiều tháng sử dụng, một chuỗi bán lẻ điện máy lớn tại Việt Nam thiết lập quy trình **chăm sóc chủ động**: tự động nhắn Zalo OA hướng dẫn cách chỉnh chế độ tiết kiệm điện sau 2 ngày lắp đặt, gọi điện khảo sát thái độ kỹ thuật viên sau 7 ngày và nhắc lịch vệ sinh định kỳ sau 6 tháng. Kết quả: tỷ lệ cuộc gọi phàn nàn do lỗi sử dụng sai giảm 38% và doanh thu dịch vụ bảo dưỡng tăng 2,1 lần.

> [!TIP]
> **Nguyên tắc vàng của Adam Toporek (2022) — "Luôn có lý do đằng sau mọi hành vi":** Trước khi phán xét một khách hàng "khó tính", hãy đặt mình vào bối cảnh của họ (đang vội, từng bị lừa ở nơi khác, hoặc đang chịu áp lực gia đình/công việc). Sự thấu cảm chủ động biến 80% tình huống căng thẳng thành cơ hội ghi điểm trung thành.
> Nguồn: Tham khảo nền tảng dịch vụ và giá trị khách hàng tại [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing) và [Business Communication for Success (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'car_i01_art2',
      moduleId: 'car_m01',
      itemType: 'ARTICLE',
      title: 'Bài 1.2: Các Yếu tố Ảnh hưởng Sự thỏa mãn, Trở ngại CSKH & Công cụ Đo lường (CSAT, NPS, CES, SERVQUAL)',
      summary: 'Phân tích các yếu tố cấu thành sự thỏa mãn, 5 rào cản phổ biến trong CSKH tại doanh nghiệp Việt Nam và hệ thống công thức KaTeX đo lường CSAT, NPS, CES, SERVQUAL.',
      contentText: `# Bài 1.2: Các Yếu tố Ảnh hưởng Sự thỏa mãn, Trở ngại CSKH & Công cụ Đo lường (CSAT, NPS, CES, SERVQUAL)

## 1. Các yếu tố ảnh hưởng đến sự thỏa mãn của khách hàng (CLO1)

Theo lý thuyết **Kỳ vọng – Xác nhận (Expectation–Disconfirmation Theory)**, sự thỏa mãn của khách hàng (*Customer Satisfaction*) là kết quả so sánh giữa **Chất lượng cảm nhận thực tế ($P$ — Perceived Performance)** và **Kỳ vọng ban đầu ($E$ — Expectation)**:
- Nếu $P < E$: Khách hàng **thất vọng / bất mãn** (nguy cơ rời bỏ và truyền miệng tiêu cực).
- Nếu $P = E$: Khách hàng **hài lòng ở mức trung tính** (vẫn dễ chuyển sang đối thủ nếu có khuyến mãi).
- Nếu $P > E$: Khách hàng **rất hài lòng / thích thú (Delighted)** — nền tảng của lòng trung thành bền vững.

Các yếu tố quyết định sự thỏa mãn hội tụ trong **Mô hình 5 thành phần chất lượng dịch vụ SERVQUAL** (Parasuraman, Zeithaml & Berry):
1. **Độ tin cậy (Reliability):** Thực hiện đúng lời hứa ngay từ lần đầu tiên (giao đúng hàng, đúng giờ, tính đúng giá). Đây luôn là yếu tố có trọng số cao nhất (~32%).
2. **Khả năng đáp ứng (Responsiveness):** Sự sẵn sàng hỗ trợ kịp thời, tốc độ phục vụ nhanh chóng, không để khách hàng chờ đợi mỏi mòn.
3. **Năng lực phục vụ / Sự đảm bảo (Assurance):** Kiến thức chuyên môn vững vàng, thái độ lịch sự và khả năng tạo dựng niềm tin an toàn cho khách hàng.
4. **Sự đồng cảm (Empathy):** Sự quan tâm chân thành, lắng nghe và chăm sóc cá nhân hóa theo nhu cầu riêng của từng khách hàng.
5. **Phương tiện hữu hình (Tangibles):** Không gian cửa hàng/siêu thị sạch đẹp, bảng chỉ dẫn rõ ràng, đồng phục nhân viên gọn gàng, giao diện ứng dụng/website thân thiện.

## 2. Năm trở ngại, khó khăn phổ biến của công tác CSKH tại doanh nghiệp hiện nay

Khi khảo sát thực tế các doanh nghiệp và siêu thị bán lẻ tại Việt Nam, 5 rào cản cốt lõi thường gặp nhất bao gồm:
- **Thiếu đồng bộ dữ liệu (Data Silos):** Bộ phận bán hàng, giao nhận và CSKH không dùng chung hệ thống nên khách hàng phải cung cấp lại thông tin nhiều lần.
- **Quá tải nhân sự giờ cao điểm & Biến động nhân sự cao (High Turnover):** Vào cuối tuần hoặc dịp lễ Tết, quầy thu ngân/tổng đài quá tải dẫn đến thái độ nhân viên thiếu kiên nhẫn, trả lời qua loa.
- **Quy trình cứng nhắc, thiếu trao quyền (Lack of Empowerment):** Nhân viên tuyến đầu không có quyền quyết định đổi trả hoặc tặng voucher nhỏ dưới 100.000đ mà phải chờ quản lý ký duyệt nhiều tầng, khiến khách hàng nổi giận.
- **Lạm dụng kịch bản máy móc / Chatbot vô hồn:** Trả lời rập khuôn copy-paste không giải quyết đúng vấn đề thực tế của khách hàng.
- **Hứa quá mức nhưng thực hiện dưới chuẩn (Over-promising, Under-delivering):** Quảng cáo thổi phồng tạo kỳ vọng $E$ quá cao khiến trải nghiệm thực tế $P$ chắc chắn gây thất vọng.

## 3. Hệ thống công thức đo lường độ thỏa mãn của khách hàng (KaTeX)

Nhà quản trị CSKH không đánh giá bằng cảm tính mà sử dụng **4 công cụ đo lường chuẩn quốc tế**:

1. **CSAT (Customer Satisfaction Score — Chỉ số Hài lòng tức thời, thang 1–5):**
$$CSAT = \frac{\text{Số phản hồi Hài lòng (4 điểm) và Rất hài lòng (5 điểm)}}{\text{Tổng số phản hồi khảo sát}} \times 100\%$$

2. **NPS (Net Promoter Score — Chỉ số Đo lường Sự trung thành & Khả năng giới thiệu, thang 0–10):**
Chia khách hàng thành 3 nhóm: *Promoters* (9–10 điểm), *Passives* (7–8 điểm) và *Detractors* (0–6 điểm):
$$NPS = \%Promoters - \%Detractors \qquad (-100 \le NPS \le +100)$$

3. **CES (Customer Effort Score — Chỉ số Nỗ lực của Khách hàng, thang 1–7):**
Đo mức độ dễ dàng khi khách hàng giải quyết một vấn đề (đổi trả, thanh toán, hỏi đáp). Tỷ lệ khách hàng đồng ý rằng *"Doanh nghiệp giúp tôi giải quyết vấn đề rất dễ dàng"* (mức 5–7) càng cao thì tỷ lệ rời bỏ càng thấp:
$$CES_{rate} = \frac{\text{Số phản hồi đồng ý mức 5–7}}{\text{Tổng số phản hồi}} \times 100\%$$

4. **Điểm khoảng cách chất lượng SERVQUAL (Service Quality Gap):**
$$Q_j = P_j - E_j \qquad \text{và} \qquad Q_{weighted} = \sum_{j=1}^{5} w_j (P_j - E_j)$$
Nếu $Q_j < 0$, doanh nghiệp đang có **khoảng cách chất lượng âm** ở tiêu chí $j$ và cần ưu tiên khắc phục ngay tiêu chí có mức âm lớn nhất.

> [!EXAMPLE]
> **Ví dụ tính toán có lời giải 1.2 — Đo lường CSAT và NPS tại một siêu thị bán lẻ**
> Trong tháng 11, một siêu thị thu thập được $n = 400$ phiếu khảo sát QR tại quầy thu ngân. Kết quả:
> - Câu hỏi hài lòng (1–5 sao): 180 phiếu 5 sao, 140 phiếu 4 sao, 50 phiếu 3 sao, 30 phiếu 1–2 sao.
> - Câu hỏi sẵn sàng giới thiệu (0–10 điểm): 220 khách thuộc nhóm *Promoters* (9–10), 100 khách *Passives* (7–8), và 80 khách *Detractors* (0–6).
>
> **Tính toán:**
> - Chỉ số $CSAT = \frac{180 + 140}{400} \times 100\% = \frac{320}{400} \times 100\% = \mathbf{80\%}$.
> - Chỉ số $NPS = \frac{220}{400}\times 100\% - \frac{80}{400}\times 100\% = 55\% - 20\% = \mathbf{+35}$.
> - **Nhận định quản trị:** CSAT đạt ngưỡng khá (80%), NPS dương (+35) ở mức tốt cho ngành bán lẻ, nhưng cần phỏng vấn sâu 80 khách *Detractors* (20%) để tìm nguyên nhân gốc rễ (thường do thời gian xếp hàng tính tiền quá lâu hoặc hàng hết hạn/thiếu bảng giá).

> [!WARNING]
> **Sai lầm hay gặp khi dùng chỉ số CSAT và NPS:** Đừng bao giờ chỉ đo lường rồi "cất vào ngăn kéo"! Trong thực tế, nhiều doanh nghiệp ép nhân viên xin khách hàng đánh giá 5 sao (làm méo mó số liệu) mà không triển khai vòng lặp **Closed-Loop Feedback** (gọi điện xin lỗi và xử lý tận gốc cho nhóm khách hàng *Detractors* trong vòng 24–48 giờ).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'car_i01_video',
      moduleId: 'car_m01',
      itemType: 'VIDEO',
      title: 'Video Chương 1: Customer Metrics — Đo lường NPS, CSAT và Giá trị Khách hàng (IBM)',
      summary: 'Video học thuật từ IBM giải thích trực quan cách thiết kế, tính toán và ứng dụng các chỉ số đo lường sự thỏa mãn và trung thành của khách hàng.',
      externalUrl: 'https://www.youtube.com/watch?v=FiEqtWlv-J4',
      contentText: '',
      config: {},
      estimatedMinutes: 8,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'car_i01_flashcards',
      moduleId: 'car_m01',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 1: Nền tảng CSKH & Công cụ Đo lường Thỏa mãn (6 thẻ)',
      summary: 'Ôn nhanh khái niệm khách hàng nội bộ, 4 giai đoạn đáp ứng, 5 yếu tố SERVQUAL và công thức CSAT, NPS, CES.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'car_i01_fc1',
            front: 'Khách hàng nội bộ (Internal Customers) là ai và tại sao họ quan trọng với chất lượng CSKH?',
            back: 'Là các nhân viên và phòng ban trong chính doanh nghiệp phụ thuộc vào kết quả công việc của nhau. Theo Chuỗi Dịch vụ – Lợi nhuận, doanh nghiệp không thể chăm sóc khách hàng bên ngoài tốt hơn cách họ chăm sóc nhân viên nội bộ.',
            hint: 'Liên hệ nguyên lý Service–Profit Chain.',
          },
          {
            id: 'car_i01_fc2',
            front: 'Sự khác biệt cốt lõi giữa Dịch vụ khách hàng (Customer Service) và Chăm sóc khách hàng (Customer Care)?',
            back: 'Customer Service thường mang tính phản ứng (hỗ trợ khi khách hỏi hoặc gặp lỗi), còn Customer Care mang tính chủ động, thấu cảm và nuôi dưỡng mối quan hệ cảm xúc bền vững trước – trong – sau mua.',
            hint: 'Phản ứng hỗ trợ vs Chủ động thấu cảm.',
          },
          {
            id: 'car_i01_fc3',
            front: 'Năm thành phần chất lượng dịch vụ trong mô hình SERVQUAL là gì?',
            back: '1) Độ tin cậy (Reliability), 2) Khả năng đáp ứng (Responsiveness), 3) Năng lực phục vụ/Đảm bảo (Assurance), 4) Sự đồng cảm (Empathy), 5) Phương tiện hữu hình (Tangibles).',
            hint: 'Nhớ từ khóa tiếng Anh RATER.',
          },
          {
            id: 'car_i01_fc4',
            front: 'Công thức tính chỉ số NPS (Net Promoter Score) và biên độ giá trị của NPS?',
            back: 'NPS = %Promoters (9–10 điểm) - %Detractors (0–6 điểm). Nhóm Passives (7–8 điểm) không cộng cũng không trừ. Biên độ NPS nằm từ -100 đến +100.',
            hint: 'Chỉ lấy nhóm ủng hộ trừ nhóm chỉ trích.',
          },
          {
            id: 'car_i01_fc5',
            front: 'Chỉ số CES (Customer Effort Score) đo lường điều gì?',
            back: 'Đo lường mức độ dễ dàng (hay tốn công sức) mà khách hàng phải bỏ ra để hoàn thành một yêu cầu hoặc giải quyết sự cố với doanh nghiệp. Nỗ lực càng thấp, tỷ lệ trung thành càng cao.',
            hint: 'Effort = Công sức khách hàng phải bỏ ra.',
          },
          {
            id: 'car_i01_fc6',
            front: 'Theo Lý thuyết Kỳ vọng – Xác nhận (P vs E), khi nào khách hàng cảm thấy thất vọng?',
            back: 'Khi Chất lượng cảm nhận thực tế (P) thấp hơn Kỳ vọng ban đầu (E), tức khoảng cách Q = P - E < 0. Nguyên nhân phổ biến là doanh nghiệp quảng cáo hứa quá mức (Over-promising).',
            hint: 'So sánh giữa Perceived Performance (P) và Expectation (E).',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'car_i01_quiz',
      moduleId: 'car_m01',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 1: Tổng quan CSKH & Đo lường Sự thỏa mãn (6 câu • 10 phút)',
      summary: 'Kiểm tra nhận biết và vận dụng về khách hàng nội bộ, 5 yếu tố SERVQUAL, trở ngại CSKH và tính toán CSAT/NPS.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'car_q01_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1',
            content: 'Trong mô hình 5 yếu tố chất lượng dịch vụ SERVQUAL, yếu tố nào phản ánh khả năng doanh nghiệp thực hiện đúng lời hứa một cách chính xác và tin cậy ngay từ lần đầu tiên?',
            options: [
              { id: 'a', text: 'Độ tin cậy (Reliability)' },
              { id: 'b', text: 'Phương tiện hữu hình (Tangibles)' },
              { id: 'c', text: 'Sự đồng cảm (Empathy)' },
              { id: 'd', text: 'Chi phí chuyển đổi (Switching Cost)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Độ tin cậy (Reliability) là năng lực thực hiện dịch vụ đúng như cam kết một cách chuẩn xác và nhất quán ngay từ lần đầu tiên.',
          },
          {
            id: 'car_q01_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1',
            content: 'Trong hệ thống chỉ số NPS (thang điểm 0–10), khách hàng chấm 7 hoặc 8 điểm được xếp vào nhóm nào?',
            options: [
              { id: 'a', text: 'Nhóm Thụ động (Passives) — hài lòng vừa phải nhưng dễ chuyển sang đối thủ' },
              { id: 'b', text: 'Nhóm Ủng hộ nhiệt thành (Promoters)' },
              { id: 'c', text: 'Nhóm Chỉ trích (Detractors)' },
              { id: 'd', text: 'Nhóm Khách hàng nội bộ (Internal Customers)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thang NPS phân chia: 9–10 là Promoters, 7–8 là Passives (thụ động, không đưa vào phép trừ trực tiếp nhưng vẫn tính trong tổng mẫu), và 0–6 là Detractors.',
          },
          {
            id: 'car_q01_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1',
            content: 'Tại sao việc các phòng ban (Bán hàng, Kho vận, Tổng đài) không chia sẻ chung dữ liệu khách hàng (Data Silos) lại là trở ngại lớn nhất làm suy giảm chỉ số CES?',
            options: [
              { id: 'a', text: 'Vì khách hàng phải lặp lại thông tin và chờ đợi chuyển tiếp qua nhiều bộ phận, làm tăng công sức (Effort) khi cần giải quyết vấn đề' },
              { id: 'b', text: 'Vì khách hàng không thích nhận khuyến mãi giảm giá' },
              { id: 'c', text: 'Vì nhân viên tổng đài sẽ không còn việc để làm' },
              { id: 'd', text: 'Vì pháp luật cấm các bộ phận trong cùng công ty xem lịch sử đơn hàng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Data Silos buộc khách hàng phải giải thích lại vấn đề nhiều lần ở các kênh khác nhau, trực tiếp đẩy nỗ lực của khách hàng lên cao và gây bực bội.',
          },
          {
            id: 'car_q01_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1',
            content: 'Theo nguyên lý Chuỗi Dịch vụ – Lợi nhuận (Service–Profit Chain), doanh nghiệp cần đầu tư chăm sóc "Khách hàng nội bộ" vì lý do cốt lõi nào?',
            options: [
              { id: 'a', text: 'Nhân viên được hỗ trợ tốt, có thái độ tích cực và được trao quyền sẽ trực tiếp tạo ra trải nghiệm xuất sắc cho khách hàng bên ngoài' },
              { id: 'b', text: 'Để nhân viên mua toàn bộ sản phẩm tồn kho của công ty' },
              { id: 'c', text: 'Để không cần tuyển dụng bộ phận chăm sóc khách hàng bên ngoài' },
              { id: 'd', text: 'Để tăng chi phí vận hành nhằm giảm thuế thu nhập doanh nghiệp' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Chất lượng dịch vụ bên ngoài luôn phản chiếu chất lượng môi trường và sự hỗ trợ nội bộ dành cho nhân viên tuyến đầu.',
          },
          {
            id: 'car_q01_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1',
            content: 'Một cửa hàng bán lẻ khảo sát 200 khách hàng sau mua về mức độ sẵn sàng giới thiệu (thang 0–10): có 110 người chấm 9–10 điểm, 50 người chấm 7–8 điểm và 40 người chấm 0–6 điểm. Chỉ số NPS của cửa hàng là bao nhiêu?',
            options: [
              { id: 'a', text: '+35' },
              { id: 'b', text: '+55' },
              { id: 'c', text: '+70' },
              { id: 'd', text: '+20' },
            ],
            correctOptionIds: ['a'],
            explanation: '%Promoters = 110/200 = 55%; %Detractors = 40/200 = 20%. Do đó NPS = 55% - 20% = +35.',
          },
          {
            id: 'car_q01_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1',
            content: 'Khảo sát SERVQUAL tại một siêu thị cho kết quả trung bình trên thang 5: Độ tin cậy (P=4,2; E=4,5), Khả năng đáp ứng (P=3,1; E=4,6), Phương tiện hữu hình (P=4,4; E=4,2). Ban quản lý cần ưu tiên cải thiện yếu tố nào đầu tiên?',
            options: [
              { id: 'a', text: 'Khả năng đáp ứng (Responsiveness) vì có khoảng cách chất lượng âm lớn nhất (-1,5 điểm)' },
              { id: 'b', text: 'Phương tiện hữu hình (Tangibles) vì điểm cảm nhận cao hơn kỳ vọng (+0,2 điểm)' },
              { id: 'c', text: 'Chỉ cần giảm giá bán mà không cần sửa tốc độ phục vụ' },
              { id: 'd', text: 'Không cần cải thiện yếu tố nào vì mọi điểm cảm nhận đều trên 3,0' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Khoảng cách Q = P - E ở Khả năng đáp ứng là 3,1 - 4,6 = -1,5 (âm sâu nhất), cho thấy khách hàng đang rất bức xúc về tốc độ phục vụ hoặc chờ thanh toán.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 2: NHÂN VIÊN CSKH, GIAO DỊCH ĐIỆN THOẠI & QUẢN TRỊ XUNG ĐỘT (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'car_i02_art1',
      moduleId: 'car_m02',
      itemType: 'ARTICLE',
      title: 'Bài 2.1: Yêu cầu đối với Nhân viên CSKH, 7 Cấm kỵ Giao tiếp & Chuẩn Giao dịch qua Điện thoại',
      summary: 'Khung năng lực ASK của nhân viên CSKH chuyên nghiệp, 7 điều cấm kỵ khi giao tiếp với khách hàng (Phạm Ái Minh) và quy trình 5 bước giao dịch qua điện thoại chuẩn mực.',
      contentText: `# Bài 2.1: Yêu cầu đối với Nhân viên CSKH, 7 Cấm kỵ Giao tiếp & Chuẩn Giao dịch qua Điện thoại

## 1. Chân dung năng lực của Nhân viên Chăm sóc Khách hàng theo mô hình ASK

Nhân viên chăm sóc khách hàng là "gương mặt và giọng nói đại diện cho thương hiệu" tại mọi điểm chạm. Theo **Robert W. Lucas (2019)**, một nhân viên CSKH xuất sắc cần hội tụ đầy đủ **3 trụ cột ASK**:
- **Attitude (Thái độ — chiếm 60% thành công):** Tư duy tích cực, lòng trắc ẩn và sự thấu cảm (*Empathy*), khả năng giữ bình tĩnh trước áp lực cảm xúc (*Emotional Intelligence — EQ*), tinh thần chịu trách nhiệm (không đổ lỗi cho phòng ban khác) và thái độ cầu thị.
- **Skills (Kỹ năng):** Lắng nghe tích cực (*Active Listening*), đặt câu hỏi mở/đóng đúng lúc, sử dụng ngôn ngữ tích cực (*Positive Phrasing*), quản trị thời gian, làm việc nhóm và sử dụng thành thạo phần mềm CRM/Helpdesk.
- **Knowledge (Kiến thức):** Am hiểu sâu sắc tính năng sản phẩm/dịch vụ, chính sách bảo hành – đổi trả, quy trình vận hành nội bộ, đối thủ cạnh tranh và quyền lợi hợp pháp của người tiêu dùng.

## 2. Bảy điều cấm kỵ khi giao tiếp với khách hàng (Phạm Ái Minh, 2017)

Một lời nói bất cẩn có thể phá hủy công sức xây dựng thương hiệu suốt nhiều năm. Nhân viên CSKH tuyệt đối tránh **7 điều cấm kỵ** sau và biết cách chuyển hóa sang **ngôn ngữ tích cực**:

| Điều cấm kỵ (Tuyệt đối tránh) | Ví dụ câu nói sai | Cách chuyển hóa sang Ngôn ngữ tích cực |
| :--- | :--- | :--- |
| **1. Nói "Không" thô bạo / Từ chối cộc lốc** | *"Hết hàng rồi, không có đâu!"* | *"Mẫu này hiện đang tạm hết, em xin phép kiểm tra chi nhánh gần nhất hoặc đặt giữ mẫu tương đương cho anh/chị nhé!"* |
| **2. Đổ lỗi cho bộ phận khác hoặc cho hệ thống** | *"Lỗi này do bên kho/IT, em không biết!"* | *"Em rất tiếc về sự bất tiện này. Em sẽ trực tiếp làm việc với bộ phận liên quan để xử lý cho anh/chị trước 15h hôm nay."* |
| **3. Tranh cãi hơn thua với khách hàng** | *"Anh đọc kỹ lại hướng dẫn đi, lỗi do anh dùng sai!"* | *"Để thiết bị hoạt động ổn định nhất, em xin phép hướng dẫn lại thao tác từng bước cùng anh nhé."* |
| **4. Dùng thuật ngữ nội bộ / tiếng lóng khó hiểu** | *"Đơn này bị pending trên ERP do lỗi SKU."* | *"Đơn hàng đang được hệ thống xác nhận lại mã sản phẩm và sẽ xuất kho trong 2 giờ tới ạ."* |
| **5. Ngắt lời hoặc tỏ thái độ thờ ơ, nhìn điện thoại** | *(Vừa bấm điện thoại vừa ậm ừ)* | Duy trì giao tiếp bằng mắt, gật đầu lắng nghe và ghi chép thông tin khách hàng. |
| **6. Hứa suông ngoài thẩm quyền** | *"Chắc chắn chiều nay có!"* (nhưng không kiểm tra) | *"Em xin phép kiểm tra chính xác lịch giao và gọi lại báo anh/chị trong vòng 15 phút."* |
| **7. Đánh giá khách hàng qua vẻ bề ngoài** | Thái độ lạnh nhạt với khách mặc đồ giản dị | Phục vụ công bằng, tôn trọng và tận tâm với mọi khách hàng (CLO5). |

## 3. Quy trình 5 bước Giao dịch qua Điện thoại (Telephone Etiquette) & Chỉ số vận hành

Khi giao tiếp qua điện thoại, khách hàng không nhìn thấy nụ cười hay cử chỉ của bạn — **86% ấn tượng đến từ giọng điệu (Tone of Voice)** và chỉ 14% từ câu chữ. Quy trình chuẩn quốc tế gồm 5 bước:
1. **Nhấc máy trong vòng 3 hồi chuông (< 10 giây):** Giữ tư thế ngồi thẳng, mỉm cười khi nói (*"Smile while you dial"* giúp thanh quản mở và giọng nói ấm áp hơn).
2. **Chào chuẩn 3 thành phần:** *Lời chào + Tên công ty/bộ phận + Tên nhân viên + Lời đề nghị hỗ trợ* (Ví dụ: *"Dạ em chào anh/chị, tổng đài CSKH VNEconomics, em là Minh Anh xin nghe, em có thể hỗ trợ gì cho anh/chị ạ?"*).
3. **Lắng nghe, ghi chép & Xác nhận lại thông tin:** Nếu cần chuyển máy (*Transfer*) hoặc giữ máy (*Hold*), **bắt buộc xin phép trước** và không để khách chờ quá **60 giây** mà không quay lại cập nhật.
4. **Đưa ra giải pháp rõ ràng kèm mốc thời gian cụ thể (Cam kết SLA).**
5. **Tóm tắt, hỏi thêm nhu cầu và để khách hàng gác máy trước:** Tránh dập máy đột ngột khi khách chưa kết thúc lời chào.

Hai chỉ số KPI cốt lõi đo hiệu quả giao dịch tổng đài/đa kênh:
- **Tỷ lệ giải quyết ngay trong lần liên hệ đầu tiên (First Contact Resolution — FCR):**
$$FCR = \frac{\text{Số yêu cầu được giải quyết dứt điểm ngay lần đầu}}{\text{Tổng số yêu cầu tiếp nhận}} \times 100\%$$
- **Thời gian xử lý trung bình mỗi cuộc gọi (Average Handle Time — AHT):**
$$AHT = \frac{\text{Tổng thời gian nói chuyện} + \text{Tổng thời gian giữ máy (Hold)} + \text{Thời gian ghi chú sau gọi (ACW)}}{\text{Tổng số cuộc gọi xử lý}}$$

> [!EXAMPLE]
> **Tình huống thực tế 2.1 — Cân bằng giữa tốc độ AHT và chất lượng FCR**
> Một tổng đài ngân hàng ép chỉ tiêu AHT dưới 2 phút/cuộc gọi. Kết quả: nhân viên vội vàng trả lời qua loa cho xong để đạt KPI tốc độ, khiến 42% khách hàng phải gọi lại lần 2 và lần 3 (FCR tụt xuống 58%). Khi ngân hàng điều chỉnh trọng số KPI ưu tiên **FCR ≥ 82%** thay vì chỉ chạy theo AHT thấp, tổng lượng cuộc gọi lặp lại giảm 35% và chi phí vận hành tổng đài thực tế giảm mạnh.

> [!TIP]
> **Kỹ thuật "Gương cảm xúc tích cực" qua điện thoại:** Nếu khách hàng nói quá nhanh và lớn tiếng vì đang bức xúc, hãy hạ tốc độ nói xuống chậm hơn 15% và giữ âm lượng trầm ấm, ổn định. Theo cơ chế tâm lý đồng bộ, nhịp giọng bình tĩnh của bạn sẽ kéo mức độ căng thẳng của khách hàng hạ xuống sau 30–45 giây.
> Nguồn: Tham khảo kỹ năng giao tiếp kinh doanh và giao tiếp điện thoại tại [Business Communication for Success (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'car_i02_art2',
      moduleId: 'car_m02',
      itemType: 'ARTICLE',
      title: 'Bài 2.2: Quản trị Xung đột Khách hàng, Xử lý Phàn nàn (Mô hình LAST / HEARD) & Phục hồi Dịch vụ',
      summary: 'Tâm lý học khách hàng tức giận, quy trình hạ nhiệt xung đột 4 bước LAST và 5 bước HEARD, cùng Nghịch lý Phục hồi Dịch vụ (Service Recovery Paradox).',
      contentText: `# Bài 2.2: Quản trị Xung đột Khách hàng, Xử lý Phàn nàn (Mô hình LAST / HEARD) & Phục hồi Dịch vụ

## 1. Bản chất xung đột khách hàng và giá trị ẩn sau lời phàn nàn

Trong quản trị chăm sóc khách hàng, **lời phàn nàn không phải là kẻ thù mà là "món quà thứ hai" khách hàng trao cho doanh nghiệp**. Thống kê thực tế cho thấy **96% khách hàng không hài lòng sẽ âm thầm bỏ đi mà không phàn nàn**, và 91% trong số họ không bao giờ quay lại. Chỉ khoảng 4% lên tiếng góp ý — nghĩa là mỗi lời phàn nàn bạn nhận được đại diện cho khoảng 24 khách hàng khác đang gặp cùng vấn đề!

Khách hàng nổi nóng thường xuất phát từ **2 tầng nhu cầu**:
- **Tầng cảm xúc (Emotional Need — Phải xử lý TRƯỚC):** Họ cảm thấy không được tôn trọng, bị bỏ rơi, bị lừa dối hoặc mất thời gian. Khi cảm xúc đang dâng cao, mọi lý lẽ logic đều trở nên vô tác dụng.
- **Tầng giải pháp (Logical/Practical Need — Xử lý SAU):** Họ muốn sản phẩm được đổi mới, hoàn tiền, sửa lỗi hoặc bồi thường xứng đáng.

## 2. Quy trình chuẩn hóa Hạ nhiệt & Giải quyết Xung đột: Mô hình LAST & HEARD

Để xử lý chuyên nghiệp mọi tình huống khách hàng phàn nàn (tại quầy, qua điện thoại hay trên mạng xã hội), nhân viên CSKH áp dụng **Mô hình LAST** (4 bước) hoặc **Mô hình HEARD của Disney** (5 bước):

| Bước | Mô hình LAST | Mô hình HEARD (Disney) | Hành động cụ thể của Nhân viên CSKH |
| :---: | :--- | :--- | :--- |
| **1** | **L — Listen** (Lắng nghe) | **H — Hear** (Lắng nghe trọn vẹn) | Để khách trút hết bức xúc không ngắt lời, ghi chép chi tiết, không biện minh hay phòng thủ |
| **2** | **A — Apologize** (Xin lỗi chân thành) | **E — Empathize** (Thấu cảm) + **A — Apologize** | Xin lỗi trực tiếp vì trải nghiệm không tốt mà khách phải chịu (ngay cả khi lỗi xuất phát từ khâu khác) |
| **3** | **S — Solve** (Giải quyết) | **R — Resolve** (Giải quyết nhanh) | Đưa ra 2 lựa chọn giải pháp rõ ràng trong thẩm quyền để khách cảm thấy có quyền làm chủ; cam kết mốc thời gian cụ thể |
| **4** | **T — Thank** (Cảm ơn & Theo dõi) | **D — Diagnose** (Chẩn đoán gốc rễ) | Cảm ơn khách đã góp ý, kiểm tra lại sau khi xử lý xong và báo cáo nội bộ để sửa lỗi hệ thống, không tái diễn |

## 3. Nghịch lý Phục hồi Dịch vụ (Service Recovery Paradox) & Công thức ROI Phục hồi

**Nghịch lý Phục hồi Dịch vụ** là hiện tượng đã được chứng minh trong khoa học hành vi khách hàng: *một khách hàng gặp sự cố nhưng được doanh nghiệp phục hồi dịch vụ xuất sắc, nhanh chóng và tận tâm thường có mức độ trung thành và sẵn sàng giới thiệu (NPS) CAO HƠN cả khách hàng chưa từng gặp sự cố nào.*

Hiệu quả kinh tế của một quyết định bồi thường phục hồi dịch vụ (ví dụ tặng voucher hoặc đổi mới miễn phí với chi phí $C_{rec}$) để giữ chân một khách hàng có giá trị vòng đời $CLV$ (với xác suất giữ chân thành công sau phục hồi là $p_{save}$) được lượng hóa bằng công thức **Lợi tức Phục hồi Dịch vụ (Service Recovery ROI)**:

$$ROI_{recovery} = \frac{p_{save} \times CLV - C_{rec}}{C_{rec}} \times 100\%$$

> [!EXAMPLE]
> **Ví dụ tính toán có lời giải 2.2 — Ra quyết định trao quyền phục hồi dịch vụ tại chuỗi F&B**
> Một khách hàng thân thiết (có giá trị vòng đời $CLV = 6.000.000\text{ VNĐ}$) đặt đơn giao hàng bị đổ tràn nước súp do lỗi đóng gói. Quản lý ca được trao quyền xử lý ngay trong 15 phút: gọi điện xin lỗi chân thành theo mô hình LAST, giao lại phần ăn mới miễn phí kèm phiếu ưu đãi 100.000đ (tổng chi phí phục hồi $C_{rec} = 250.000\text{ VNĐ}$). Giả sử xác suất giữ chân thành công khách hàng nhờ phục hồi nhanh là $p_{save} = 80\%$.
> - **Tính toán ROI Phục hồi:**
> $$ROI_{recovery} = \frac{0,80 \times 6.000.000 - 250.000}{250.000} \times 100\% = \frac{4.550.000}{250.000} \times 100\% = \mathbf{1.820\%}$$
> Chi 250.000đ để bảo vệ dòng lợi nhuận kỳ vọng 4.800.000đ là quyết định tài chính cực kỳ khôn ngoan — chưa kể tránh được nguy cơ khủng hoảng đánh giá 1 sao trên ứng dụng giao đồ ăn!

> [!WARNING]
> **Cảnh báo về giới hạn của Nghịch lý Phục hồi Dịch vụ & Ranh giới tôn trọng nhân viên:** Nghịch lý phục hồi chỉ xảy ra ở **lần lỗi đầu tiên**; nếu cùng một lỗi tái diễn lần thứ 2 trở đi, niềm tin khách hàng sẽ sụp đổ hoàn toàn. Đồng thời, trong trường hợp khách hàng có hành vi xúc phạm danh dự, quấy rối hoặc đe dọa bạo lực, nhân viên có quyền giữ ranh giới chuyên nghiệp và chuyển cấp quản lý xử lý — *"Khách hàng luôn cần được tôn trọng, nhưng nhân viên cũng có quyền được bảo vệ an toàn và nhân phẩm"* (CLO5).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'car_i02_video',
      moduleId: 'car_m02',
      itemType: 'VIDEO',
      title: 'Video Chương 2: De-escalation Skills Training — Kỹ năng Hạ nhiệt Xung đột Khách hàng',
      summary: 'Video huấn luyện thực chiến của TS. Jeremy Pollack về tâm lý xung đột, kiểm soát cảm xúc và các kỹ thuật hạ nhiệt khách hàng tức giận.',
      externalUrl: 'https://www.youtube.com/watch?v=KvHi2trFlpo',
      contentText: '',
      config: {},
      estimatedMinutes: 12,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'car_i02_flashcards',
      moduleId: 'car_m02',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 2: Nhân viên CSKH, Điện thoại & Xử lý Xung đột (6 thẻ)',
      summary: 'Ôn nhanh mô hình ASK, quy tắc 3 hồi chuông, FCR vs AHT, mô hình LAST/HEARD và Nghịch lý Phục hồi Dịch vụ.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'car_i02_fc1',
            front: 'Mô hình năng lực ASK của nhân viên CSKH gồm 3 thành phần nào?',
            back: 'Attitude (Thái độ — quan trọng nhất: thấu cảm, EQ, trách nhiệm), Skills (Kỹ năng lắng nghe, giao tiếp, công cụ số), và Knowledge (Kiến thức sản phẩm, chính sách, quy trình).',
            hint: 'A – S – K.',
          },
          {
            id: 'car_i02_fc2',
            front: 'Bốn bước của mô hình xử lý phàn nàn LAST là gì?',
            back: 'L — Listen (Lắng nghe không ngắt lời), A — Apologize (Xin lỗi chân thành), S — Solve (Đưa ra giải pháp rõ ràng), T — Thank (Cảm ơn góp ý & theo dõi sau xử lý).',
            hint: 'L – A – S – T.',
          },
          {
            id: 'car_i02_fc3',
            front: 'Quy tắc vàng về thời gian nhấc máy và giữ máy (Hold) trong giao dịch qua điện thoại?',
            back: 'Nhấc máy trong vòng 3 hồi chuông (< 10 giây); bắt buộc xin phép trước khi giữ máy/chuyển máy và không để khách chờ quá 60 giây mà không quay lại thông báo.',
            hint: '3 hồi chuông & tối đa 60 giây chờ.',
          },
          {
            id: 'car_i02_fc4',
            front: 'Sự khác biệt giữa hai chỉ số FCR và AHT trong vận hành tổng đài CSKH?',
            back: 'FCR (First Contact Resolution) đo tỷ lệ giải quyết dứt điểm ngay lần liên hệ đầu tiên (chất lượng); AHT (Average Handle Time) đo thời gian xử lý trung bình mỗi cuộc gọi (tốc độ).',
            hint: 'FCR đo chất lượng giải quyết, AHT đo tốc độ.',
          },
          {
            id: 'car_i02_fc5',
            front: 'Nghịch lý Phục hồi Dịch vụ (Service Recovery Paradox) phát biểu điều gì?',
            back: 'Khách hàng gặp sự cố nhưng được doanh nghiệp xử lý phục hồi nhanh chóng, tận tâm có thể trở nên trung thành hơn cả khách hàng chưa từng gặp sự cố (chỉ đúng khi lỗi không lặp lại).',
            hint: 'Biến khủng hoảng lần đầu thành cơ hội tạo lòng trung thành.',
          },
          {
            id: 'car_i02_fc6',
            front: 'Khi đối mặt với khách hàng đang rất tức giận, cần ưu tiên xử lý tầng nhu cầu nào trước?',
            back: 'Phải xử lý Tầng cảm xúc (lắng nghe, thấu cảm, xin lỗi hạ nhiệt) TRƯỚC khi đưa ra giải pháp logic ở Tầng thực tế.',
            hint: 'Cảm xúc trước, lý lẽ sau.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'car_i02_quiz',
      moduleId: 'car_m02',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 2: Nhân viên CSKH, Điện thoại & Quản trị Xung đột (6 câu • 10 phút)',
      summary: 'Đánh giá hiểu biết về 7 điều cấm kỵ giao tiếp, chuẩn giao dịch điện thoại, mô hình LAST/HEARD và tính ROI phục hồi dịch vụ.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'car_q02_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2',
            content: 'Trong mô hình xử lý phàn nàn khách hàng LAST, chữ cái đầu tiên "L" đại diện cho bước hành động nào?',
            options: [
              { id: 'a', text: 'Listen — Lắng nghe trọn vẹn, không ngắt lời hay biện minh' },
              { id: 'b', text: 'Leave — Kết thúc cuộc gọi thật nhanh để giảm AHT' },
              { id: 'c', text: 'Lecture — Giải thích dài dòng để chứng minh khách hàng sai' },
              { id: 'd', text: 'Limit — Từ chối tiếp nhận mọi yêu cầu bồi thường' },
            ],
            correctOptionIds: ['a'],
            explanation: 'LAST gồm 4 bước: Listen (Lắng nghe) → Apologize (Xin lỗi) → Solve (Giải quyết) → Thank (Cảm ơn & theo dõi).',
          },
          {
            id: 'car_q02_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2',
            content: 'Theo chuẩn giao dịch qua điện thoại chuyên nghiệp, nhân viên CSKH nên nhấc máy trong thời hạn bao lâu và xử lý việc gác máy như thế nào?',
            options: [
              { id: 'a', text: 'Nhấc máy trong vòng 3 hồi chuông (< 10 giây) và luôn để khách hàng gác máy trước' },
              { id: 'b', text: 'Để chuông reo ít nhất 7 lần để tỏ ra bận rộn và gác máy ngay khi nói xong' },
              { id: 'c', text: 'Chuyển máy sang bộ phận khác ngay lập tức mà không cần xin phép khách' },
              { id: 'd', text: 'Giữ máy (Hold) 5 phút liên tục để kiểm tra toàn bộ hồ sơ rồi mới quay lại' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Nhấc máy nhanh trong 3 hồi chuông thể hiện sự sẵn sàng đáp ứng, và để khách hàng gác máy trước thể hiện phép lịch sự và tránh cắt ngang lời khách.',
          },
          {
            id: 'car_q02_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2',
            content: 'Khi khách hàng phàn nàn đơn hàng giao trễ 2 ngày do lỗi bộ phận kho vận, cách phản hồi nào sau đây tuân thủ đúng nguyên tắc "Ngôn ngữ tích cực" và không vi phạm điều cấm kỵ giao tiếp?',
            options: [
              { id: 'a', text: 'Em rất xin lỗi về sự chậm trễ này. Em sẽ kiểm tra ngay với kho vận và cam kết cập nhật giờ giao chính xác cho anh/chị trong 15 phút nữa ạ.' },
              { id: 'b', text: 'Việc giao trễ là do lỗi bên kho vận chứ không phải bên bộ phận CSKH bọn em.' },
              { id: 'c', text: 'Mùa lễ Tết ai cũng bị giao trễ cả, anh/chị thông cảm chờ thêm đi ạ.' },
              { id: 'd', text: 'Đơn của anh/chị đang bị pending trên hệ thống ERP do sai mã SKU.' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Không đổ lỗi nội bộ, không dùng tiếng lóng kỹ thuật khó hiểu, nhận trách nhiệm đại diện thương hiệu và cam kết mốc thời gian phản hồi cụ thể.',
          },
          {
            id: 'car_q02_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2',
            content: 'Tại sao nhiều chuyên gia dịch vụ gọi lời phàn nàn của khách hàng là "món quà quý giá" cho doanh nghiệp?',
            options: [
              { id: 'a', text: 'Vì phần lớn khách hàng bất mãn sẽ âm thầm bỏ đi; người lên tiếng giúp doanh nghiệp nhận diện lỗ hổng vận hành và có cơ hội sửa sai để giữ chân họ' },
              { id: 'b', text: 'Vì doanh nghiệp có thể thu thêm phí xử lý khiếu nại từ khách hàng' },
              { id: 'c', text: 'Vì lời phàn nàn chứng tỏ doanh nghiệp không cần cải tiến sản phẩm nữa' },
              { id: 'd', text: 'Vì nhân viên CSKH sẽ được giảm chỉ tiêu doanh số khi có nhiều phàn nàn' },
            ],
            correctOptionIds: ['a'],
            explanation: '96% khách hàng bất mãn thường bỏ đi trong im lặng; 4% lên tiếng chính là nguồn thông tin quý giúp doanh nghiệp phát hiện lỗi hệ thống và phục hồi lòng tin.',
          },
          {
            id: 'car_q02_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2',
            content: 'Một tổng đài tiếp nhận 500 cuộc gọi sự cố trong tuần, trong đó 390 cuộc được giải quyết dứt điểm ngay trong lần gọi đầu tiên, 110 cuộc khách hàng phải gọi lại lần hai. Chỉ số FCR (First Contact Resolution) của tổng đài là bao nhiêu?',
            options: [
              { id: 'a', text: '78%' },
              { id: 'b', text: '22%' },
              { id: 'c', text: '85%' },
              { id: 'd', text: '65%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'FCR = (390 / 500) × 100% = 78%.',
          },
          {
            id: 'car_q02_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2',
            content: 'Một khách hàng trung thành (CLV = 5.000.000 VNĐ) gặp lỗi sản phẩm lần đầu. Quản lý chi 200.000 VNĐ để đổi mới tận nhà kèm thư xin lỗi (xác suất giữ chân thành công sau phục hồi là 80%). Lợi tức Phục hồi Dịch vụ (Service Recovery ROI) của quyết định này bằng bao nhiêu?',
            options: [
              { id: 'a', text: '1.900%' },
              { id: 'b', text: '2.400%' },
              { id: 'c', text: '400%' },
              { id: 'd', text: '190%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Giá trị kỳ vọng giữ lại = 80% × 5.000.000 = 4.000.000 VNĐ. ROI = ((4.000.000 - 200.000) / 200.000) × 100% = (3.800.000 / 200.000) × 100% = 1.900%.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 3: QUẢN LÝ CSKH TOÀN DIỆN, LẬP KẾ HOẠCH & SỐ HÓA (6 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'car_i03_art1',
      moduleId: 'car_m03',
      itemType: 'ARTICLE',
      title: 'Bài 3.1: Quản lý CSKH Toàn diện & Quy trình 6 Bước Lập Kế hoạch Chăm sóc Khách hàng',
      summary: 'Tư duy quản lý CSKH toàn diện, quy trình 6 bước lập kế hoạch CSKH bài bản (CLO2), xây dựng cam kết chất lượng SLA và ngân sách chăm sóc theo phân khúc.',
      contentText: `# Bài 3.1: Quản lý CSKH Toàn diện & Quy trình 6 Bước Lập Kế hoạch Chăm sóc Khách hàng

## 1. Tư duy "Quản lý để Chăm sóc Khách hàng Toàn diện" (Total Customer Care Management)

Chăm sóc khách hàng không thể chỉ là nỗ lực đơn độc của một phòng CSKH 3–5 người. **Quản lý CSKH toàn diện** đòi hỏi mọi phòng ban trong doanh nghiệp (từ Thiết kế sản phẩm, Mua hàng, Kho vận, Marketing đến Kế toán công nợ) đều vận hành xoay quanh nguyên tắc **Lấy khách hàng làm trung tâm (Customer-Centricity)**.

Để thiết lập hệ thống CSKH toàn diện vững chắc, nhà quản trị cần xây dựng **4 trụ cột quản trị**:
1. **Tiêu chuẩn dịch vụ rõ ràng (Service Standards & SLA):** Cụ thể hóa mọi lời hứa thành con số đo được (Ví dụ: *Thời gian phản hồi chat ≤ 2 phút; Thời gian giải quyết khiếu nại đổi trả ≤ 24 giờ; Tỷ lệ nhấc máy dưới 10 giây ≥ 90%*).
2. **Trao quyền hợp lý cho tuyến đầu (Frontline Empowerment):** Quy định rõ hạn mức ngân sách xử lý sự cố tức thời (ví dụ nhân viên quầy được quyền tặng voucher 100.000đ hoặc đổi hàng lỗi dưới 500.000đ ngay tại chỗ mà không cần chờ giám đốc duyệt).
3. **Cơ chế đào tạo và đo lường gắn với thưởng – phạt minh bạch:** Đánh giá nhân viên bằng tổ hợp chỉ số cân bằng giữa năng suất và sự hài lòng (CSAT + FCR + SLA Compliance) thay vì chỉ ép số lượng cuộc gọi.
4. **Văn hóa lắng nghe và cải tiến liên tục (Voice of Customer — VoC):** Định kỳ hàng tuần/tháng tổng hợp 5 lỗi phát sinh nhiều nhất từ tổng đài gửi ngược về bộ phận Sản phẩm và Vận hành để triệt tiêu tận gốc nguyên nhân.

## 2. Quy trình 6 bước Lập Kế hoạch Chăm sóc Khách hàng (CLO2)

Một bản **Kế hoạch Chăm sóc Khách hàng** chuyên nghiệp (theo quý hoặc năm) được triển khai tuần tự qua **6 bước chuẩn hóa**:

1. **Bước 1 — Phân tích hiện trạng & Phân khúc khách hàng mục tiêu:** Tổng hợp dữ liệu khách hàng theo giá trị chi tiêu (VIP / Thân thiết / Mới / Có nguy cơ rời bỏ — RFM) và nhận diện các điểm nghẽn hiện tại trên hành trình trải nghiệm.
2. **Bước 2 — Thiết lập mục tiêu SMART cho hoạt động CSKH:** Ví dụ: *"Nâng chỉ số CSAT trung bình từ 78% lên 88%, tăng FCR lên ≥ 85% và giảm tỷ lệ rời bỏ khách hàng thân thiết (Churn Rate) xuống dưới 8% trong Quý III."*
3. **Bước 3 — Thiết kế kịch bản & Chương trình chăm sóc theo từng phân khúc:**
   - *Khách hàng mới (Onboarding):* Gửi hướng dẫn sử dụng trong 24h, gọi điện/nhắn tin hỏi thăm sau 7 ngày.
   - *Khách hàng thân thiết / VIP:* Tích điểm hạng thành viên, ưu đãi sinh nhật, đường dây hỗ trợ ưu tiên không phải chờ đợi.
   - *Khách hàng ngủ quên / Có nguy cơ rời bỏ (Win-back):* Khảo sát lý do ngừng mua kèm ưu đãi cá nhân hóa quay lại.
4. **Bước 4 — Xác định kênh tiếp xúc & Phân bổ nguồn lực – ngân sách:** Lựa chọn tổ hợp kênh phù hợp (Hotline, Zalo OA, Facebook Messenger, Email, App, Tại cửa hàng), phân ca trực hợp lý theo giờ cao điểm và dự toán ngân sách quà tặng/công nghệ.
5. **Bước 5 — Triển khai thực thi & Truyền thông nội bộ:** Ban hành Sổ tay quy trình chuẩn (*SOP — Standard Operating Procedures*), tập huấn kịch bản cho nhân viên và chạy thử nghiệm trước khi áp dụng diện rộng.
6. **Bước 6 — Đo lường KPI, Giám sát SLA & Tối ưu hóa định kỳ:** Theo dõi bảng điều khiển (*Dashboard*) hàng tuần để phát hiện sớm dấu hiệu quá tải hoặc sụt giảm chất lượng.

## 3. Công thức đo lường Tuân thủ Cam kết Dịch vụ (SLA) & Tỷ lệ Rời bỏ Cuộc gọi

Hai chỉ số quản trị vận hành bắt buộc trong mọi kế hoạch CSKH hiện đại:

$$SLA_{compliance} = \frac{\text{Số yêu cầu / Ticket được xử lý đúng hạn cam kết}}{\text{Tổng số yêu cầu / Ticket tiếp nhận}} \times 100\%$$

$$Abandonment\;Rate = \frac{\text{Số cuộc gọi khách hàng cúp máy trước khi gặp nhân viên}}{\text{Tổng số cuộc gọi đến tổng đài}} \times 100\%$$

*(Ngưỡng tiêu chuẩn quốc tế: $SLA_{compliance} \ge 90\%$ và $Abandonment\;Rate < 5\%$.)*

> [!EXAMPLE]
> **Ví dụ tính toán 3.1 — Đánh giá hiệu quả kế hoạch phân ca trực tổng đài bằng SLA và Abandonment Rate**
> Trong tháng 10, phòng CSKH một chuỗi siêu thị tiếp nhận $2.000$ yêu cầu hỗ trợ, trong đó $1.840$ yêu cầu được giải quyết đúng hạn SLA 24 giờ; riêng kênh hotline nhận $1.200$ cuộc gọi nhưng có $96$ cuộc khách hàng cúp máy vì chờ quá lâu.
> - Tỷ lệ tuân thủ SLA: $SLA_{compliance} = \frac{1.840}{2.000} \times 100\% = \mathbf{92\%}$ (Đạt chuẩn $\ge 90\%$).
> - Tỷ lệ bỏ cuộc gọi: $Abandonment\;Rate = \frac{96}{1.200} \times 100\% = \mathbf{8\%}$ (Vượt ngưỡng cảnh báo $5\%$).
> - **Hành động điều chỉnh:** Dù SLA chung đạt 92%, tỷ lệ cúp máy 8% cho thấy nút thắt nằm ở khung giờ cao điểm hotline (18h–20h). Quản lý cần điều chuyển thêm 2 nhân sự trực ca tối hoặc bật tính năng *Gọi lại tự động (Callback)* để kéo tỷ lệ bỏ cuộc gọi xuống dưới 4%.

> [!TIP]
> **Mẹo thiết kế SOP dễ nhớ cho nhân viên mới:** Mỗi quy trình xử lý sự cố trong kế hoạch CSKH nên gói gọn trong **1 trang A4 dạng lưu đồ (Flowchart)** kèm 3 mốc thời gian đỏ: *Thời hạn phản hồi đầu tiên (First Response Time)*, *Thời hạn leo thang cấp quản lý (Escalation Time)* và *Thời hạn đóng phiếu (Resolution Time)*.
> Nguồn: Tham khảo lập kế hoạch dịch vụ và quản trị vận hành tại [OpenStax — Introduction to Business](https://openstax.org/details/books/introduction-business).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'car_i03_art2',
      moduleId: 'car_m03',
      itemType: 'ARTICLE',
      title: 'Bài 3.2: Quản lý Hồ sơ Thông tin Khách hàng & Tích hợp Công cụ Số hóa trong CSKH (CLO2, CLO4)',
      summary: 'Cấu trúc 4 lớp dữ liệu hồ sơ khách hàng, quy trình làm sạch & bảo mật dữ liệu (Nghị định 13/2023/NĐ-CP) và bộ công cụ số hóa Omnichannel, Helpdesk, AI Chatbot.',
      contentText: `# Bài 3.2: Quản lý Hồ sơ Thông tin Khách hàng & Tích hợp Công cụ Số hóa trong CSKH (CLO2, CLO4)

## 1. Quản lý hồ sơ thông tin khách hàng: Tạo lập "Góc nhìn 360 độ" (Single Customer View)

Dữ liệu là "nhiên liệu" của mọi chương trình chăm sóc khách hàng hiện đại. Một **Hồ sơ thông tin khách hàng chuẩn mực** (Customer Profile) gồm **4 lớp dữ liệu** được cập nhật liên tục sau mỗi lần tương tác:

1. **Dữ liệu định danh & Nhân khẩu học (Identity & Demographic):** Họ tên, số điện thoại (khóa chính chống trùng lặp), email, ngày sinh, giới tính, khu vực sinh sống, nhóm khách hàng (cá nhân/doanh nghiệp).
2. **Dữ liệu giao dịch (Transactional Data):** Lịch sử đơn hàng, tổng giá trị chi tiêu tích lũy, sản phẩm hay mua, tần suất mua, phương thức thanh toán và hạng thành viên (Bạc/Vàng/Kim cương).
3. **Dữ liệu tương tác & Hỗ trợ (Interaction & Service History):** Toàn bộ lịch sử cuộc gọi, đoạn chat Zalo/Facebook, phiếu yêu cầu hỗ trợ (*Ticket*), lịch sử bảo hành, các khiếu nại trước đây và cách đã giải quyết.
4. **Dữ liệu sở thích & Phản hồi (Preference & Feedback Data):** Kênh liên hệ ưa thích, khung giờ thuận tiện nhận cuộc gọi, điểm CSAT/NPS gần nhất và các ghi chú cá nhân hóa tinh tế (ví dụ: *dị ứng hải sản*, *thích giao hàng ngoài giờ hành chính*).

## 2. Tích hợp các công cụ số hóa vào quy trình CSKH hiện đại (CLO4)

Để đáp ứng kỳ vọng phản hồi tức thời trên hàng chục kênh cùng lúc, doanh nghiệp ứng dụng **5 nhóm công cụ số hóa cốt lõi**:

| Nhóm công cụ số | Ví dụ tiêu biểu | Giá trị mang lại cho quy trình CSKH |
| :--- | :--- | :--- |
| **1. Hệ thống Quản lý Phiếu hỗ trợ (Helpdesk / Ticketing)** | Zendesk, Freshdesk, HubSpot Service Hub | Tự động biến mọi tin nhắn/email/cuộc gọi thành 1 mã *Ticket* duy nhất, phân công nhân viên, đếm ngược SLA, không bao giờ bỏ sót khách |
| **2. Nền tảng Hội thoại Đa kênh (Omnichannel Inbox)** | Pancake, Harasocial, Zalo OA, StringeeX | Gom toàn bộ tin nhắn Facebook, Zalo, Shopee, TikTok Shop, Website Livechat và Tổng đài IP về **1 màn hình duy nhất** |
| **3. Kho Tri thức & AI Chatbot Tự phục vụ** | Help Center FAQ, AI Chatbot tích hợp LLM | Tự động trả lời câu hỏi thường gặp 24/7, tra cứu trạng thái vận đơn, giảm tải 50%–65% khối lượng lặp lại cho nhân viên |
| **4. Công cụ Khảo sát & Thu thập VoC Số hóa** | Google Forms, Typeform, QR Code tại quầy, ZNS | Tự động gửi tin nhắn khảo sát CSAT/NPS ngay sau khi đơn hàng hoàn tất; tổng hợp biểu đồ thời gian thực |
| **5. Bảng điều khiển Phân tích & Cảnh báo (BI Dashboard)** | Looker Studio, Power BI, CRM Analytics | Theo dõi trực quan CSAT, NPS, FCR, SLA và tự động gửi cảnh báo đỏ khi có khách chấm 1–2 sao |

### Công thức đo lường Hiệu quả Tự phục vụ Số (Ticket Deflection Rate)
Để đánh giá xem Kho tri thức FAQ và AI Chatbot có thực sự giúp ích cho khách hàng hay không, nhà quản trị tính **Tỷ lệ chuyển hướng tự phục vụ (Ticket Deflection Rate)**:

$$Deflection\;Rate = \frac{\text{Số phiên khách tự giải quyết thành công qua FAQ/Chatbot (không tạo Ticket)}}{\text{Tổng số phiên truy cập hỗ trợ (Tự phục vụ + Tạo Ticket)}} \times 100\%$$

> [!EXAMPLE]
> **Tình huống thực tế 3.2 — Số hóa quy trình tiếp nhận phản hồi bằng QR Code & Ticketing**
> Trước khi số hóa, một chuỗi cửa hàng thực phẩm sạch dùng sổ góp ý giấy đặt ở góc cửa hàng — cả tháng chỉ có 4–5 tờ góp ý và quản lý đọc trễ cả tuần. Sau khi tích hợp công cụ số (đặt mã **QR Code CSAT** ngay trên hóa đơn tính tiền, kết nối tự động về hệ thống *Ticket* và nhóm Zalo Ban Quản lý), số lượng phản hồi thật tăng lên **650 lượt/tháng**. Đặc biệt, mọi đánh giá từ 1–3 sao đều tự động kích hoạt cảnh báo đỏ giúp Cửa hàng trưởng gọi điện xin lỗi và xử lý cho khách ngay trong vòng 2 giờ.

> [!WARNING]
> **Cảnh báo Pháp lý & Đạo đức Bảo mật Dữ liệu Khách hàng (CLO5 — Nghị định 13/2023/NĐ-CP):** Khi thu thập và quản lý hồ sơ khách hàng, doanh nghiệp **bắt buộc** phải xin sự đồng ý rõ ràng trước khi lưu trữ/sử dụng dữ liệu cá nhân, chỉ thu thập thông tin tối thiểu cần thiết, phân quyền truy cập nghiêm ngặt (nhân viên nghỉ việc phải khóa tài khoản ngay) và **tuyệt đối nghiêm cấm** hành vi mua bán, tiết lộ số điện thoại/lịch sử mua hàng của khách cho bên thứ ba.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'car_i03_video',
      moduleId: 'car_m03',
      itemType: 'VIDEO',
      title: 'Video Chương 3: What Is Omnichannel Customer Service? — Chăm sóc Khách hàng Đa kênh Hợp nhất',
      summary: 'Video giải thích trực quan mô hình chăm sóc khách hàng đa kênh hợp nhất (Omnichannel), đồng bộ hồ sơ khách hàng và nâng cao trải nghiệm CX.',
      externalUrl: 'https://www.youtube.com/watch?v=g-eLqqk2ymc',
      contentText: '',
      config: {},
      estimatedMinutes: 7,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'car_i03_flashcards',
      moduleId: 'car_m03',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 3: Lập Kế hoạch CSKH & Công cụ Số hóa (6 thẻ)',
      summary: 'Ôn tập SLA, Abandonment Rate, 4 lớp dữ liệu khách hàng, Omnichannel, Helpdesk Ticketing và Nghị định 13/2023/NĐ-CP.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'car_i03_fc1',
            front: 'SLA (Service Level Agreement) trong quản trị CSKH là gì?',
            back: 'Là cam kết chuẩn mực dịch vụ có định lượng rõ ràng về thời gian phản hồi đầu tiên (First Response Time) và thời gian giải quyết dứt điểm (Resolution Time) đối với yêu cầu của khách hàng.',
            hint: 'Cam kết thời gian xử lý đo lường được.',
          },
          {
            id: 'car_i03_fc2',
            front: 'Bốn lớp dữ liệu cấu thành một Hồ sơ thông tin khách hàng 360 độ là gì?',
            back: '1) Dữ liệu định danh & nhân khẩu học, 2) Dữ liệu giao dịch mua hàng, 3) Dữ liệu lịch sử tương tác/khiếu nại, và 4) Dữ liệu sở thích & phản hồi cá nhân hóa.',
            hint: 'Định danh – Giao dịch – Tương tác – Sở thích.',
          },
          {
            id: 'car_i03_fc3',
            front: 'Hệ thống Helpdesk / Ticketing giải quyết vấn đề gì cho phòng CSKH?',
            back: 'Biến mọi yêu cầu từ nhiều kênh thành các mã phiếu (Ticket) duy nhất, phân công rõ người chịu trách nhiệm, tự động đếm ngược SLA và lưu vết lịch sử để không bao giờ bỏ sót khách hàng.',
            hint: 'Quản lý phiếu yêu cầu hỗ trợ có mã số và đồng hồ SLA.',
          },
          {
            id: 'car_i03_fc4',
            front: 'Sự khác biệt cốt lõi giữa Đa kênh rời rạc (Multichannel) và Đa kênh hợp nhất (Omnichannel)?',
            back: 'Multichannel có nhiều kênh (Zalo, FB, Hotline) nhưng dữ liệu tách rời nhau; Omnichannel kết nối đồng bộ toàn bộ kênh về một hồ sơ khách hàng duy nhất giúp trải nghiệm xuyên suốt.',
            hint: 'Rời rạc vs Đồng bộ xuyên suốt 1 hồ sơ.',
          },
          {
            id: 'car_i03_fc5',
            front: 'Tỷ lệ bỏ cuộc gọi (Abandonment Rate) vượt quá 5% cảnh báo điều gì?',
            back: 'Cảnh báo tình trạng tổng đài bị quá tải hoặc phân bổ ca trực chưa hợp lý khiến khách hàng chờ quá lâu và cúp máy trước khi gặp nhân viên.',
            hint: 'Khách hàng cúp máy vì chờ lâu.',
          },
          {
            id: 'car_i03_fc6',
            front: 'Nguyên tắc đạo đức & pháp lý tối thượng khi quản lý hồ sơ khách hàng theo Nghị định 13/2023/NĐ-CP?',
            back: 'Phải có sự đồng ý minh bạch của khách hàng, thu thập vừa đủ mục đích, phân quyền bảo mật chặt chẽ và tuyệt đối không mua bán hay rò rỉ dữ liệu cá nhân cho bên thứ ba.',
            hint: 'Bảo vệ dữ liệu cá nhân & quyền riêng tư (CLO5).',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'car_i03_quiz',
      moduleId: 'car_m03',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 3: Lập Kế hoạch CSKH & Công cụ Số hóa (6 câu • 10 phút)',
      summary: 'Kiểm tra quy trình 6 bước lập kế hoạch CSKH, quản lý hồ sơ 360 độ, chỉ số SLA/Abandonment và đạo đức dữ liệu.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'car_q03_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3',
            content: 'Trong quản lý hồ sơ thông tin khách hàng 360 độ, thông tin về lịch sử khiếu nại, các cuộc gọi tổng đài và phiếu yêu cầu bảo hành thuộc lớp dữ liệu nào?',
            options: [
              { id: 'a', text: 'Dữ liệu tương tác và hỗ trợ (Interaction & Service History)' },
              { id: 'b', text: 'Dữ liệu định danh nhân khẩu học cơ bản' },
              { id: 'c', text: 'Dữ liệu báo cáo tài chính kiểm toán của đối thủ' },
              { id: 'd', text: 'Dữ liệu chứng từ hải quan xuất nhập khẩu' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Toàn bộ lịch sử cuộc gọi, tin nhắn, phiếu hỗ trợ và khiếu nại nằm ở lớp Dữ liệu tương tác & hỗ trợ.',
          },
          {
            id: 'car_q03_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3',
            content: 'Công cụ số hóa nào giúp gom toàn bộ tin nhắn từ Facebook, Zalo OA, Livechat website và cuộc gọi hotline về cùng một màn hình quản lý đồng nhất?',
            options: [
              { id: 'a', text: 'Nền tảng Hội thoại Đa kênh hợp nhất (Omnichannel Inbox / Helpdesk)' },
              { id: 'b', text: 'Phần mềm thiết kế đồ họa chỉnh sửa ảnh tĩnh' },
              { id: 'c', text: 'Sổ ghi chép bằng giấy đặt tại quầy bảo vệ' },
              { id: 'd', text: 'Phần mềm trình chiếu slide ngoại tuyến' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Nền tảng Omnichannel Inbox / Helpdesk tích hợp tất cả kênh liên lạc vào một giao diện tập trung gắn với hồ sơ khách hàng.',
          },
          {
            id: 'car_q03_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3',
            content: 'Tại sao việc trao quyền hạn mức xử lý sự cố tức thời (Frontline Empowerment) cho nhân viên quầy/tổng đài lại là trụ cột quan trọng của quản lý CSKH toàn diện?',
            options: [
              { id: 'a', text: 'Giúp giải quyết nhanh sự cố ngay tại điểm chạm, nâng cao FCR và tránh khiến khách hàng bức xúc vì chờ duyệt qua nhiều tầng quản lý' },
              { id: 'b', text: 'Để nhân viên có thể tự ý đóng cửa cửa hàng sớm hơn giờ quy định' },
              { id: 'c', text: 'Để doanh nghiệp không cần xây dựng quy trình SOP nữa' },
              { id: 'd', text: 'Để loại bỏ hoàn toàn vai trò của quản lý cấp trung' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Trao quyền trong hạn mức rõ ràng (kèm quy trình SOP) giúp xử lý nhanh sự cố nhỏ ngay lập tức, tạo ấn tượng chuyên nghiệp và giảm chi phí leo thang.',
          },
          {
            id: 'car_q03_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3',
            content: 'Trong quy trình 6 bước lập kế hoạch CSKH, vì sao mục tiêu của kế hoạch bắt buộc phải viết theo chuẩn SMART thay vì ghi chung chung "nâng cao chất lượng phục vụ"?',
            options: [
              { id: 'a', text: 'Vì mục tiêu SMART có chỉ số định lượng (CSAT, NPS, FCR, SLA) và mốc thời gian cụ thể giúp theo dõi tiến độ và đánh giá hiệu quả khách quan' },
              { id: 'b', text: 'Vì mục tiêu SMART không cần ngân sách triển khai' },
              { id: 'c', text: 'Vì chỉ có doanh nghiệp công nghệ mới cần đo lường chất lượng' },
              { id: 'd', text: 'Vì mục tiêu chung chung luôn đạt điểm tuyệt đối trong mọi kỳ kiểm toán' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Chỉ khi định lượng rõ bằng con số và thời hạn (SMART), ban quản lý mới đo lường được mức độ hoàn thành và điều chỉnh nguồn lực kịp thời.',
          },
          {
            id: 'car_q03_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3',
            content: 'Trong một tuần, bộ phận CSKH nhận 800 Ticket hỗ trợ, trong đó 704 Ticket được giải quyết đúng hạn cam kết SLA và 96 Ticket bị trễ hạn. Tỷ lệ tuân thủ SLA của tuần đó là bao nhiêu và đã đạt ngưỡng chuẩn quốc tế (>= 90%) chưa?',
            options: [
              { id: 'a', text: '88% — Chưa đạt ngưỡng chuẩn 90%, cần rà soát nguyên nhân trễ hạn' },
              { id: 'b', text: '92% — Đã vượt ngưỡng chuẩn 90%' },
              { id: 'c', text: '12% — Đạt mức xuất sắc' },
              { id: 'd', text: '96% — Không cần điều chỉnh quy trình' },
            ],
            correctOptionIds: ['a'],
            explanation: 'SLA_compliance = (704 / 800) × 100% = 88%, thấp hơn ngưỡng tiêu chuẩn 90% nên cần kiểm tra điểm nghẽn nhân sự hoặc quy trình.',
          },
          {
            id: 'car_q03_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3',
            content: 'Một nhân viên CSKH sắp nghỉ việc đề nghị tải toàn bộ file Excel chứa 15.000 số điện thoại và lịch sử mua hàng của khách về máy tính cá nhân "để làm kỷ niệm và tham khảo". Dưới góc độ quản trị dữ liệu và đạo đức nghề nghiệp (CLO5), xử lý đúng là gì?',
            options: [
              { id: 'a', text: 'Nghiêm cấm và chặn quyền xuất dữ liệu hàng loạt, thu hồi tài khoản ngay khi nghỉ việc theo đúng quy định bảo mật dữ liệu cá nhân (Nghị định 13/2023/NĐ-CP)' },
              { id: 'b', text: 'Đồng ý cho sao chép vì nhân viên đó đã có nhiều đóng góp cho công ty' },
              { id: 'c', text: 'Chỉ cho phép sao chép danh sách khách hàng VIP để giữ mối quan hệ' },
              { id: 'd', text: 'Đăng công khai danh sách đó lên nhóm chung để mọi người cùng lưu trữ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Dữ liệu khách hàng là tài sản bảo mật và chịu sự điều chỉnh nghiêm ngặt của pháp luật bảo vệ dữ liệu cá nhân; tuyệt đối không được sao chép mang ra khỏi doanh nghiệp.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    {
      ...baseItem,
      id: 'car_i03_assign_rub002',
      moduleId: 'car_m03',
      itemType: 'ASSIGNMENT',
      title: 'Bài tập Thực hành (10% — RUB002): Lập Kế hoạch CSKH & Thiết kế Hồ sơ Khách hàng Số hóa',
      summary: 'Bài tập đánh giá thường xuyên theo Rubric RUB002 (4 tiêu chí: 10% – 20% – 40% – 30%) về lập kế hoạch CSKH 6 bước và tích hợp công cụ số hóa (CLO2, CLO3, CLO4).',
      contentText: `### Đề bài Thực hành Lập Kế hoạch CSKH & Quản lý Hồ sơ Khách hàng (Trọng số 10% • Rubric RUB002)

- **Chuẩn đầu ra đánh giá:** CLO1, CLO2, CLO3, CLO4, CLO5.
- **Mức dùng AI: AI-1** (Được dùng AI gợi ý mẫu bảng khảo sát và cấu trúc SOP; sinh viên tự xây dựng kế hoạch cho doanh nghiệp cụ thể, tự thiết kế biểu mẫu Google Forms/QR thực tế và ghi rõ mục *Khai báo sử dụng AI*).

#### Yêu cầu nhiệm vụ:
Chọn **01 doanh nghiệp bán lẻ / chuỗi cửa hàng dịch vụ** tại Việt Nam (có thể dùng chung doanh nghiệp cho dự án trải nghiệm Chương 4) và xây dựng **Hồ sơ Kế hoạch CSKH** (4–6 trang PDF) gồm 3 phần:
1. **Kế hoạch CSKH theo quy trình 6 bước (CLO2):** Xác định 3 phân khúc khách hàng, đặt ít nhất 3 mục tiêu SMART (CSAT, NPS, FCR/SLA) và đề xuất kịch bản chăm sóc trước – trong – sau mua.
2. **Thiết kế Cấu trúc Hồ sơ Khách hàng 360 độ & Công cụ số hóa (CLO4):** Thiết kế bảng trường dữ liệu 4 lớp, tạo **01 link Google Forms khảo sát CSAT/NPS thực tế** kèm quy tắc bảo mật dữ liệu theo Nghị định 13/2023/NĐ-CP (CLO5).
3. **Bài học kinh nghiệm & Khai báo AI-1:** Rút ra 3 bài học vận hành có giá trị và minh bạch phần hỗ trợ của công cụ AI.`,
      config: {
        maxPoints: 10,
        submissionHint: 'Nộp link Google Drive / PDF kèm link Google Forms khảo sát thực tế (chế độ công khai xem) và mục Khai báo sử dụng AI-1.',
        rubric: [
          {
            criterion: 'Thái độ tham dự & Tuân thủ quy định nộp bài (RUB002 — Tiêu chí 1)',
            weightPercent: 10,
            maxPoints: 1.0,
            description: 'Tuân thủ nghiêm túc yêu cầu biểu mẫu, nộp đúng hạn, trình bày khoa học và có mục Khai báo sử dụng AI-1 minh bạch.',
          },
          {
            criterion: 'Thảo luận nhóm & Mức độ đóng góp tích cực (RUB002 — Tiêu chí 2)',
            weightPercent: 20,
            maxPoints: 2.0,
            description: 'Phối hợp nhóm tích cực, thảo luận xây dựng kịch bản CSKH thực tế và phân công nhiệm vụ rõ ràng (CLO3).',
          },
          {
            criterion: 'Phương pháp thu thập thông tin, số liệu khoa học & Số hóa (RUB002 — Tiêu chí 3)',
            weightPercent: 40,
            maxPoints: 4.0,
            description: 'Kế hoạch 6 bước chặt chẽ (CLO2), mục tiêu SMART, hồ sơ khách hàng 4 lớp và link Google Forms khảo sát CSAT/NPS hoạt động tốt (CLO4).',
          },
          {
            criterion: 'Rút ra bài học kinh nghiệm có giá trị thực tiễn & Đạo đức dữ liệu (RUB002 — Tiêu chí 4)',
            weightPercent: 30,
            maxPoints: 3.0,
            description: 'Đúc kết bài học quản trị sâu sắc, có giải pháp bảo mật dữ liệu khách hàng đúng pháp luật (CLO5).',
          },
        ],
      },
      estimatedMinutes: 60,
      sortOrder: 5,
    },

    // =========================================================================
    // CHƯƠNG 4: THỰC HÀNH TRẢI NGHIỆM THỰC TẾ TẠI SIÊU THỊ/BÁN LẺ (7 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'car_i04_art1',
      moduleId: 'car_m04',
      itemType: 'ARTICLE',
      title: 'Bài 4.1: Phương pháp Khảo sát Thực tế 30 Tiết tại Siêu thị/Bán lẻ & Kỹ thuật Mystery Shopping',
      summary: 'Hướng dẫn triển khai 30 giờ trải nghiệm thực tế theo Đề cương 077277: phương pháp Khách hàng bí mật (Mystery Shopping), bảng điểm trọng số KaTeX và bản đồ điểm chạm siêu thị.',
      contentText: `# Bài 4.1: Phương pháp Khảo sát Thực tế 30 Tiết tại Siêu thị/Bán lẻ & Kỹ thuật Mystery Shopping

## 1. Mục tiêu và thiết kế 30 giờ Thực hành trải nghiệm tại Siêu thị / Doanh nghiệp Bán lẻ

Điểm đặc sắc nhất của học phần **Chăm sóc khách hàng (077277)** là **30 giờ trải nghiệm thực tế** (chiếm 30% tổng thời lượng môn học). Thay vì chỉ học lý thuyết trên slide, sinh viên trực tiếp thâm nhập thực địa tại một **Siêu thị bán lẻ** (như *Unimax, Co.opmart, WinMart, AEON Mall, Lotte Mart, Bách Hóa Xanh*) hoặc chuỗi cửa hàng dịch vụ để giải quyết 2 câu hỏi nghiên cứu cốt lõi (CLO1, CLO3, CLO4):
1. **Yếu tố nào đang thực sự tạo nên sự thỏa mãn của khách hàng tại điểm bán?**
2. **Những trở ngại, điểm nghẽn và thiếu sót cụ thể nào đang tồn tại trong quy trình CSKH thực tế của siêu thị đó?**

## 2. Phương pháp Khách hàng Bí mật (Mystery Shopping) & 6 Điểm chạm Siêu thị

**Mystery Shopping (Khách hàng bí mật)** là phương pháp nghiên cứu quan sát thực địa chuẩn quốc tế trong ngành bán lẻ và dịch vụ, trong đó người đánh giá đóng vai một khách hàng bình thường đi mua sắm, tương tác thử với nhân viên (hỏi tìm sản phẩm, hỏi chương trình khuyến mãi, thử đổi trả hoặc góp ý nhẹ) rồi chấm điểm khách quan ngay sau khi rời khỏi cửa hàng dựa trên **Bảng kiểm chuẩn hóa (Audit Checklist)**.

Khi khảo sát một siêu thị bán lẻ, nhóm sinh viên bắt buộc quan sát trọn vẹn **6 điểm chạm vật lý & số hóa**:
1. **Điểm chạm 1 — Bãi giữ xe & Cổng vào:** Thái độ bảo vệ, sự thuận tiện gửi xe, vệ sinh lối vào, xe đẩy/giỏ hàng sẵn có.
2. **Điểm chạm 2 — Không gian & Bố trí quầy kệ (Tangibles):** Bảng chỉ dẫn ngành hàng dễ tìm, niêm yết giá rõ ràng khớp với giá tính tiền, ánh sáng, nhiệt độ, hạn sử dụng sản phẩm.
3. **Điểm chạm 3 — Tương tác với Nhân viên quầy hàng:** Ánh mắt, nụ cười chào đón, sự chủ động hỗ trợ tìm sản phẩm, kiến thức tư vấn về nguồn gốc/khuyến mãi.
4. **Điểm chạm 4 — Quầy Thu ngân & Thanh toán (Điểm nghẽn phổ biến nhất):** Thời gian chờ xếp hàng (giờ thường vs giờ cao điểm 17h–20h), tốc độ quét mã, hỗ trợ thanh toán số (QR/Ví điện tử), nhắc tích điểm thành viên và thái độ trao hóa đơn bằng hai tay.
5. **Điểm chạm 5 — Quầy Dịch vụ Khách hàng (CSKH / Đổi trả / Giữ đồ):** Quy trình xử lý đổi hàng lỗi, giải đáp thắc mắc thẻ thành viên, thái độ khi gặp tình huống khó.
6. **Điểm chạm 6 — Kênh Số hóa & Hậu mãi (CLO4):** Ứng dụng tích điểm, Zalo OA, Fanpage trả lời tin nhắn, dịch vụ giao hàng tận nhà và khả năng tiếp nhận góp ý qua QR Code.

## 3. Công thức chấm điểm Chất lượng Dịch vụ Thực địa (Mystery Shopping Score — KaTeX)

Để loại bỏ cảm tính khi so sánh giữa các siêu thị hoặc giữa khung giờ thấp điểm và cao điểm, nhóm sử dụng công thức **Điểm Chất lượng Dịch vụ Có trọng số (Weighted Mystery Shopping Score)**:

$$S_{MS} = \sum_{i=1}^{k} w_i \cdot s_i \qquad \text{với} \quad \sum_{i=1}^{k} w_i = 1$$

Trong đó $s_i \in [0, 10]$ là điểm chấm thực tế của điểm chạm thứ $i$ và $w_i$ là trọng số tầm quan trọng của điểm chạm đó đối với khách hàng siêu thị.

> [!EXAMPLE]
> **Ví dụ tính toán 4.1 — Chấm điểm Mystery Shopping thực địa tại một siêu thị bán lẻ**
> Nhóm sinh viên khảo sát một siêu thị vào tối Thứ 7 (giờ cao điểm) với 5 nhóm tiêu chí có trọng số: *(1) Bãi xe & Không gian ($w_1 = 15\%$): 8,0 điểm*; *(2) Quầy kệ & Giá niêm yết ($w_2 = 20\%$): 8,5 điểm*; *(3) Thái độ nhân viên quầy ($w_3 = 20\%$): 7,5 điểm*; *(4) Tốc độ & Thái độ Thu ngân ($w_4 = 30\%$): 5,5 điểm (xếp hàng 18 phút, mở thiếu quầy)*; *(5) Kênh số hóa & Đổi trả ($w_5 = 15\%$): 7,0 điểm*.
> - **Tổng điểm chất lượng thực địa:**
> $$S_{MS} = 0,15(8,0) + 0,20(8,5) + 0,20(7,5) + 0,30(5,5) + 0,15(7,0) = 1,20 + 1,70 + 1,50 + 1,65 + 1,05 = \mathbf{7,10 / 10}$$
> - **Phát hiện trọng yếu:** Điểm chạm số 4 (Thu ngân — chiếm trọng số lớn nhất 30%) kéo tụt toàn bộ điểm hài lòng chung! Giải pháp trọng tâm phải đánh thẳng vào quầy thanh toán tự động (Self-checkout), thanh toán QR nhanh và quy trình mở thêm quầy dự phòng khi hàng chờ vượt quá 4 người.

> [!TIP]
> **Mẹo thu thập dữ liệu số hóa tại thực địa (CLO4):** Thiết lập sẵn biểu mẫu chấm điểm Mystery Shopping trên **Google Forms** để ngay khi bước ra khỏi siêu thị, mỗi thành viên điền điểm độc lập trên điện thoại trong vòng 3 phút (tránh quên chi tiết và tránh bị hiệu ứng tâm lý đám đông giữa các thành viên).
> Nguồn: Tham khảo phương pháp nghiên cứu trải nghiệm khách hàng bán lẻ tại [Principles of Marketing (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing) và [HubSpot Academy](https://academy.hubspot.com/).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'car_i04_art2',
      moduleId: 'car_m04',
      itemType: 'ARTICLE',
      title: 'Bài 4.2: Phân tích Dữ liệu Thực tế (Ma trận IPA), Thiết kế Giải pháp & Kỹ năng Báo cáo Trải nghiệm',
      summary: 'Phương pháp phân tích Ma trận Tầm quan trọng – Hiệu suất (IPA), xây dựng lộ trình giải pháp cải tiến CSKH khả thi và chuẩn bị thuyết trình báo cáo đạt điểm tối đa RUB018b.',
      contentText: `# Bài 4.2: Phân tích Dữ liệu Thực tế (Ma trận IPA), Thiết kế Giải pháp & Kỹ năng Báo cáo Trải nghiệm

## 1. Phân tích dữ liệu khảo sát thực địa bằng Ma trận IPA (Importance–Performance Analysis)

Sau khi thu thập phiếu khảo sát khách hàng (tối thiểu 30–50 phiếu qua Google Forms/QR) kết hợp với nhật ký quan sát Mystery Shopping, nhiều nhóm sinh viên mắc lỗi chỉ đọc lại biểu đồ tròn mà không rút ra được **thứ tự ưu tiên hành động**. Công cụ mạnh mẽ nhất để chuyển dữ liệu thành chiến lược là **Ma trận IPA (Tầm quan trọng $I$ × Mức độ thể hiện thực tế $P$)**:

| Góc phần tư IPA | Đặc điểm số liệu | Chiến lược hành động cho Siêu thị / Doanh nghiệp |
| :--- | :--- | :--- |
| **Góc I: Tập trung Cải thiện ngay (Concentrate Here)** | Tầm quan trọng **CAO** • Thể hiện **THẤP** | **ƯU TIÊN SỐ 1:** Điểm yếu chí mạng làm mất khách (ví dụ: chờ thu ngân lâu, giá kệ lệch giá máy tính tiền, thái độ bảo vệ cộc cằn) → Dồn ngân sách và nguồn lực xử lý lập tức |
| **Góc II: Duy trì Phát huy (Keep Up the Good Work)** | Tầm quan trọng **CAO** • Thể hiện **CAO** | **Lợi thế cạnh tranh cốt lõi:** Tiếp tục giữ vững tiêu chuẩn và dùng làm điểm nhấn truyền thông (ví dụ: hàng tươi sống sạch, không gian mát mẻ) |
| **Góc III: Ưu tiên Thấp (Low Priority)** | Tầm quan trọng **THẤP** • Thể hiện **THẤP** | Chưa cần vội đầu tư lớn khi nguồn lực còn hạn chế; chỉ cải thiện từng bước sau khi xử lý xong Góc I |
| **Góc IV: Có thể Dư thừa nguồn lực (Possible Overkill)** | Tầm quan trọng **THẤP** • Thể hiện **CAO** | Xem xét điều chuyển bớt nguồn lực dư thừa từ khu vực này sang hỗ trợ cho Góc I |

## 2. Thiết kế gói giải pháp cải tiến CSKH theo mô hình 3 tầng (Con người – Quy trình – Công nghệ)

Mọi đề xuất cải tiến trong báo cáo cuối khóa phải cụ thể, khả thi và đo lường được thay vì hô khẩu hiệu chung chung *"cần nâng cao thái độ nhân viên"*. Hãy cấu trúc giải pháp theo **3 tầng đồng bộ**:
- **Tầng 1 — Con người & Văn hóa dịch vụ:** Đề xuất chương trình huấn luyện ngắn 15 phút đầu ca (*Daily Huddle*) về 7 điều cấm kỵ giao tiếp, quy tắc mỉm cười chào 3m và cơ chế khen thưởng *"Nhân viên được khách khen nhiều nhất tuần"*.
- **Tầng 2 — Quy trình vận hành (SOP):** Thiết lập **Quy tắc "1+3" tại quầy thu ngân** (khi một quầy có từ 4 khách trở lên đang chờ, nhân viên hỗ trợ lập tức mở thêm quầy dự phòng trong 2 phút), chuẩn hóa quy trình đổi trả không rườm rà trong 5 phút và kiểm tra rà soát giá kệ mỗi sáng.
- **Tầng 3 — Công nghệ & Số hóa (CLO4):** Triển khai làn thanh toán nhanh dưới 5 món (*Express Lane / Self-checkout*), tích hợp hóa đơn điện tử kèm mã QR khảo sát CSAT tức thời và dùng Zalo OA tự động gửi ưu đãi cá nhân hóa theo lịch sử mua hàng.

## 3. Bí quyết thuyết trình nhóm xuất sắc theo chuẩn Rubric RUB018b (20%)

Để chinh phục trọn vẹn 5 nhóm tiêu chí của **RUB018b** trong buổi báo cáo Tuần 4:
1. **Nội dung khoa học & Dẫn chứng thật (30%):** Mở đầu bằng 1 câu chuyện trải nghiệm thật (*Storytelling*) nhóm gặp tại siêu thị, kèm ảnh chụp thực tế (đã che mặt bảo vệ quyền riêng tư), bảng số liệu CSAT/NPS/IPA và công thức tính rõ ràng.
2. **Cấu trúc & Tính trực quan (20%):** Slide tối giản chữ (tối đa 5–6 dòng/slide), ưu tiên biểu đồ IPA, bản đồ hành trình khách hàng và bảng so sánh *Trước – Sau cải tiến*.
3. **Kỹ năng trình bày & Tương tác cử chỉ (20%):** Không đọc nguyên văn slide hay nhìn màn hình; duy trì giao tiếp bằng mắt với cả lớp, giọng nói có điểm nhấn.
4. **Quản trị thời gian & Phản biện sắc bén (20%):** Chia mốc phút chặt chẽ cho từng thành viên (tổng 10–12 phút), chuẩn bị trước 5 câu hỏi phản biện khó về chi phí triển khai và tính khả thi.
5. **Phối hợp nhóm & Đạo đức nghiên cứu (10% — CLO3, CLO5):** Chuyển giao lượt nói mượt mà, hỗ trợ đồng đội khi trả lời câu hỏi, trung thực tuyệt đối với dữ liệu thực địa.

> [!EXAMPLE]
> **Tình huống thực tế 4.2 — Chuyển hóa dữ liệu khảo sát thành giải pháp thắng điểm tối đa**
> Một nhóm sinh viên khảo sát 60 khách hàng tại siêu thị khu dân cư phát hiện 2 vấn đề rơi vào **Góc I (IPA)**: *(1) Khách lớn tuổi khó đọc bảng giá chữ quá nhỏ ở kệ thấp* và *(2) Thời gian chờ cân hàng tươi sống mất trung bình 6 phút vào khung 17h30–19h00*. Nhóm đề xuất 2 giải pháp chi phí gần như bằng 0: tăng cỡ chữ bảng giá lên tối thiểu 18pt ở các kệ thực phẩm thiết yếu và đóng gói cân sẵn theo định lượng phổ biến (300g/500g) kèm tem mã vạch trước 17h00. Ban giám khảo đánh giá cực cao vì giải pháp vừa dựa trên dữ liệu thật vừa khả thi ngay lập tức.

> [!WARNING]
> **Cảnh báo đạo đức nghiên cứu thực địa (CLO5):** Khi đi trải nghiệm Mystery Shopping và khảo sát tại siêu thị, sinh viên phải **tôn trọng nội quy điểm bán**, không quay phim/chụp ảnh trực diện gương mặt nhân viên hoặc khách hàng khi chưa được phép, không cố tình gây rối hay xúc phạm nhân viên để "thử phản ứng", và **tuyệt đối không tự bịa số liệu khảo sát**.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'car_i04_video',
      moduleId: 'car_m04',
      itemType: 'VIDEO',
      title: 'Video Chương 4: How Mystery Shopping Transforms Retail Customer Experience (QDegrees)',
      summary: 'Video minh họa quy trình ứng dụng Khách hàng bí mật (Mystery Shopping) để đánh giá điểm chạm bán lẻ và nâng tầm trải nghiệm khách hàng tại siêu thị.',
      externalUrl: 'https://www.youtube.com/watch?v=qQdAaHBqdM8',
      contentText: '',
      config: {},
      estimatedMinutes: 7,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'car_i04_flashcards',
      moduleId: 'car_m04',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 4: Trải nghiệm Thực tế, Mystery Shopping & Ma trận IPA (6 thẻ)',
      summary: 'Ôn nhanh kỹ thuật Mystery Shopping, 6 điểm chạm siêu thị, công thức điểm trọng số, 4 góc phần tư IPA và đạo đức thực địa.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'car_i04_fc1',
            front: 'Phương pháp Khách hàng bí mật (Mystery Shopping) là gì?',
            back: 'Là phương pháp nghiên cứu quan sát thực địa trong đó người đánh giá đóng vai khách hàng bình thường đi mua sắm, tương tác thực tế và chấm điểm khách quan dựa trên bảng kiểm (Checklist) chuẩn hóa.',
            hint: 'Quan sát ẩn danh theo tiêu chí khách quan.',
          },
          {
            id: 'car_i04_fc2',
            front: 'Trong Ma trận IPA (Importance–Performance Analysis), góc phần tư nào là "Ưu tiên cải thiện số 1"?',
            back: 'Góc phần tư I (Concentrate Here): những tiêu chí có Tầm quan trọng CAO đối với khách hàng nhưng Mức độ thể hiện thực tế của doanh nghiệp đang THẤP.',
            hint: 'Quan trọng cao + Thực hiện thấp.',
          },
          {
            id: 'car_i04_fc3',
            front: 'Điểm chạm nào thường là "nút thắt cổ chai" gây giảm hài lòng lớn nhất tại siêu thị bán lẻ vào giờ cao điểm?',
            back: 'Quầy Thu ngân & Thanh toán (thời gian xếp hàng chờ đợi lâu, mở thiếu quầy, lỗi giá niêm yết lệch với giá máy quét).',
            hint: 'Khâu cuối cùng trước khi khách rời siêu thị.',
          },
          {
            id: 'car_i04_fc4',
            front: 'Mô hình giải pháp cải tiến CSKH 3 tầng bao gồm những trụ cột nào?',
            back: '1) Con người & Văn hóa dịch vụ (đào tạo, khen thưởng), 2) Quy trình vận hành (SOP, quy tắc mở quầy 1+3, đổi trả nhanh), và 3) Công nghệ & Số hóa (QR CSAT, Self-checkout, Zalo OA).',
            hint: 'People – Process – Technology.',
          },
          {
            id: 'car_i04_fc5',
            front: 'Góc phần tư IV trong Ma trận IPA (Possible Overkill) mang ý nghĩa quản trị gì?',
            back: 'Tiêu chí có tầm quan trọng thấp nhưng doanh nghiệp đang thể hiện quá cao — gợi ý có thể điều chuyển bớt nguồn lực dư thừa sang khắc phục Góc phần tư I.',
            hint: 'Tầm quan trọng thấp + Thực hiện cao.',
          },
          {
            id: 'car_i04_fc6',
            front: 'Ba quy tắc đạo đức bắt buộc khi đi thực tế Mystery Shopping tại siêu thị (CLO5) là gì?',
            back: '1) Tôn trọng nội quy & không quay/chụp cận mặt nhân viên khi chưa được phép, 2) Không cố tình gây rối hay xúc phạm nhân viên để "thử phản ứng", 3) Trung thực 100% với dữ liệu khảo sát.',
            hint: 'Tôn trọng, không gây rối, dữ liệu trung thực.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'car_i04_quiz',
      moduleId: 'car_m04',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 4: Thực hành Trải nghiệm Thực tế & Ma trận IPA (6 câu • 10 phút)',
      summary: 'Kiểm tra kỹ thuật Mystery Shopping, phân tích Ma trận IPA, tính điểm trọng số thực địa và đạo đức khảo sát.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'car_q04_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4',
            content: 'Phương pháp nghiên cứu thực địa trong đó người đánh giá đóng vai một người mua sắm bình thường để trải nghiệm dịch vụ và chấm điểm theo bảng kiểm chuẩn hóa gọi là gì?',
            options: [
              { id: 'a', text: 'Khách hàng bí mật (Mystery Shopping)' },
              { id: 'b', text: 'Phân tích hồi quy tuyến tính đa biến' },
              { id: 'c', text: 'Thử nghiệm A/B giao diện quảng cáo' },
              { id: 'd', text: 'Phỏng vấn sâu ban giám đốc qua điện thoại' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Mystery Shopping giúp ghi nhận trải nghiệm khách quan, tự nhiên nhất của khách hàng tại điểm bán mà không bị hiệu ứng "diễn tốt khi biết có người kiểm tra".',
          },
          {
            id: 'car_q04_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4',
            content: 'Trong Ma trận Tầm quan trọng – Hiệu suất (IPA), một yếu tố dịch vụ được khách hàng đánh giá có Tầm quan trọng CAO và doanh nghiệp cũng đang thể hiện CAO sẽ nằm ở góc phần tư nào?',
            options: [
              { id: 'a', text: 'Duy trì và Phát huy (Keep Up the Good Work — Lợi thế cạnh tranh cốt lõi)' },
              { id: 'b', text: 'Tập trung cải thiện khẩn cấp (Concentrate Here)' },
              { id: 'c', text: 'Ưu tiên thấp (Low Priority)' },
              { id: 'd', text: 'Dư thừa nguồn lực cần cắt bỏ (Possible Overkill)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tầm quan trọng CAO + Hiệu suất CAO là điểm mạnh cốt lõi mà doanh nghiệp cần duy trì ổn định và phát huy.',
          },
          {
            id: 'car_q04_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4',
            content: 'Tại sao khi thực hiện khảo sát Mystery Shopping theo nhóm tại siêu thị, các thành viên nên chấm điểm độc lập trên Google Forms ngay khi vừa rời cửa hàng thay vì bàn bạc chung trước rồi mới ghi điểm?',
            options: [
              { id: 'a', text: 'Để đảm bảo tính khách quan, giữ nguyên trí nhớ chi tiết tức thời và tránh hiệu ứng tâm lý đám đông làm sai lệch đánh giá' },
              { id: 'b', text: 'Để tiết kiệm dung lượng pin điện thoại' },
              { id: 'c', text: 'Vì Google Forms không cho phép nhập dữ liệu sau 10 phút' },
              { id: 'd', text: 'Để mọi thành viên chắc chắn cho ra cùng một con số điểm giống hệt nhau' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Chấm điểm độc lập ngay sau trải nghiệm giúp hạn chế sai lệch trí nhớ và thiên kiến đồng thuận (Groupthink), nâng cao độ tin cậy của dữ liệu thực địa.',
          },
          {
            id: 'car_q04_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4',
            content: 'Trong đạo đức nghiên cứu thực địa (CLO5), hành động nào sau đây bị NGHIÊM CẤM khi sinh viên thực hành Mystery Shopping tại một siêu thị bán lẻ?',
            options: [
              { id: 'a', text: 'Cố tình lớn tiếng gây sự, xúc phạm nhân viên thu ngân và lén quay video cận mặt đăng mạng xã hội để "thử phản ứng"' },
              { id: 'b', text: 'Đặt câu hỏi bình thường về vị trí quầy hàng hoặc chính sách tích điểm thành viên' },
              { id: 'c', text: 'Ghi nhận thời gian chờ xếp hàng tại quầy thanh toán bằng đồng hồ điện thoại' },
              { id: 'd', text: 'Trải nghiệm quy trình thanh toán bằng mã QR và đánh giá mức độ thuận tiện' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Mystery Shopping phải tuân thủ đạo đức nghiên cứu: ứng xử văn minh, tôn trọng nhân phẩm nhân viên và bảo vệ quyền riêng tư hình ảnh cá nhân.',
          },
          {
            id: 'car_q04_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4',
            content: 'Kết quả chấm điểm Mystery Shopping tại một siêu thị gồm 3 tiêu chí: Không gian (trọng số 20%, đạt 8,0 điểm), Nhân viên tư vấn (trọng số 30%, đạt 7,0 điểm), Quầy thu ngân (trọng số 50%, đạt 6,0 điểm). Tổng điểm chất lượng có trọng số của siêu thị là bao nhiêu?',
            options: [
              { id: 'a', text: '6,70 / 10' },
              { id: 'b', text: '7,00 / 10' },
              { id: 'c', text: '7,30 / 10' },
              { id: 'd', text: '6,30 / 10' },
            ],
            correctOptionIds: ['a'],
            explanation: 'S_MS = 0,20 × 8,0 + 0,30 × 7,0 + 0,50 × 6,0 = 1,60 + 2,10 + 3,00 = 6,70 / 10.',
          },
          {
            id: 'car_q04_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4',
            content: 'Khảo sát 50 khách hàng tại siêu thị cho thấy tiêu chí "Thời gian chờ thanh toán" có Tầm quan trọng 4,8/5 nhưng Mức độ thể hiện chỉ đạt 2,9/5; trong khi "Âm nhạc phát trong siêu thị" có Tầm quan trọng 2,5/5 và Thể hiện 4,4/5. Đề xuất quản trị nào là tối ưu nhất theo Ma trận IPA?',
            options: [
              { id: 'a', text: 'Tập trung khắc phục ngay thời gian chờ thanh toán (Góc I) bằng làn thanh toán nhanh/quy tắc mở quầy 1+3, và không đầu tư thêm cho hệ thống âm nhạc (Góc IV)' },
              { id: 'b', text: 'Đầu tư thêm ngân sách lớn nâng cấp dàn loa phát nhạc vì khách đang chấm 4,4/5' },
              { id: 'c', text: 'Bỏ qua vấn đề chờ thanh toán vì khách hàng nào đi siêu thị cũng phải chờ' },
              { id: 'd', text: 'Tắt toàn bộ đèn và điều hòa để giảm chi phí vận hành' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thời gian chờ thanh toán rơi vào Góc I (Quan trọng cao – Thể hiện thấp) cần ưu tiên xử lý khẩn cấp; âm nhạc rơi vào Góc IV (Quan trọng thấp – Thể hiện cao) không nên dồn thêm nguồn lực.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    {
      ...baseItem,
      id: 'car_i04_pres_rub018b',
      moduleId: 'car_m04',
      itemType: 'ASSIGNMENT',
      title: 'Bài tập Giữa kỳ / Thuyết trình Nhóm (20% — RUB018b): Báo cáo Trải nghiệm Thực tế CSKH tại Siêu thị/Bán lẻ',
      summary: 'Đánh giá Thuyết trình nhóm theo Rubric RUB018b (5 nhóm tiêu chí: 30% – 20% – 20% – 20% – 10%) tổng kết 30 tiết thực hành trải nghiệm ngoài trường.',
      contentText: `### Đề bài Thuyết trình Nhóm Báo cáo Trải nghiệm Thực tế 30 Tiết (Trọng số 20% • Rubric RUB018b)

- **Chuẩn đầu ra đánh giá:** CLO1, CLO2, CLO3, CLO4, CLO5.
- **Mức dùng AI: AI-1** (Được dùng AI hỗ trợ thiết kế bố cục slide, tính toán bảng IPA và kiểm tra chính tả; toàn bộ minh chứng khảo sát thực địa, phiếu Google Forms và ảnh chụp không gian siêu thị phải là dữ liệu thật 100%, kèm mục *Khai báo sử dụng AI* ở slide cuối).

#### Yêu cầu nội dung báo cáo (12–15 slide, trình bày 10–12 phút):
1. **Tổng quan doanh nghiệp/siêu thị khảo sát & Phương pháp thực địa:** Giới thiệu điểm bán (siêu thị Unimax, Co.opmart, WinMart, AEON, chuỗi bán lẻ...), thời điểm khảo sát (thấp điểm vs cao điểm) và quy mô mẫu khảo sát số hóa (CLO4).
2. **Kết quả chấm điểm Mystery Shopping & Phân tích Ma trận IPA (CLO1):** Trình bày điểm trọng số 6 điểm chạm, chỉ số CSAT/NPS và nhận diện rõ ít nhất 3 trở ngại/điểm nghẽn CSKH rơi vào Góc I của Ma trận IPA.
3. **Đề xuất Gói Giải pháp Cải tiến 3 Tầng (Con người – Quy trình – Số hóa):** Giải pháp cụ thể, khả thi kèm KPI đo lường hiệu quả sau cải tiến (CLO2, CLO4).
4. **Đạo đức nghiên cứu & Bài học nghề nghiệp (CLO5):** Xác nhận tuân thủ nguyên tắc bảo vệ quyền riêng tư khi khảo sát thực địa và đúc kết bài học cho người làm CSKH.`,
      config: {
        maxPoints: 10,
        submissionHint: 'Nộp link Slide thuyết trình (PDF/PPTX) kèm file tổng hợp dữ liệu Google Sheets khảo sát thực tế và mục Khai báo sử dụng AI-1.',
        rubric: [
          {
            criterion: 'Nội dung phong phú, chính xác & khoa học (RUB018b — Tiêu chí 1 & 2)',
            weightPercent: 30,
            maxPoints: 3.0,
            description: 'Dữ liệu thực địa trung thực, phân tích chính xác CSAT/NPS/Mystery Shopping/IPA (CLO1) và đề xuất giải pháp 3 tầng khả thi (CLO2, CLO4).',
          },
          {
            criterion: 'Cấu trúc bài hợp lý & Tính trực quan, thẩm mỹ của slide (RUB018b — Tiêu chí 3 & 4)',
            weightPercent: 20,
            maxPoints: 2.0,
            description: 'Bố cục mạch lạc, slide trực quan bằng biểu đồ IPA/hành trình điểm chạm, ít chữ, thẩm mỹ chuyên nghiệp.',
          },
          {
            criterion: 'Kỹ năng trình bày & Tương tác bằng mắt, cử chỉ (RUB018b — Tiêu chí 5 & 6)',
            weightPercent: 20,
            maxPoints: 2.0,
            description: 'Dẫn dắt lôi cuốn, lập luận thuyết phục, không đọc slide, duy trì giao tiếp bằng mắt và ngôn ngữ cơ thể tự tin.',
          },
          {
            criterion: 'Quản lý thời gian & Trả lời câu hỏi phản biện (RUB018b — Tiêu chí 7 & 8)',
            weightPercent: 20,
            maxPoints: 2.0,
            description: 'Làm chủ đúng thời lượng 10–12 phút và giải đáp đầy đủ, thuyết phục các câu hỏi phản biện thực tiễn.',
          },
          {
            criterion: 'Sự phối hợp trong nhóm, Đạo đức thực địa & Khai báo AI-1 (RUB018b — Tiêu chí 9)',
            weightPercent: 10,
            maxPoints: 1.0,
            description: 'Phối hợp hỗ trợ ăn ý giữa các thành viên (CLO3), tuân thủ đạo đức khảo sát (CLO5) và khai báo AI-1 minh bạch.',
          },
        ],
      },
      estimatedMinutes: 60,
      sortOrder: 5,
    },
    {
      ...baseItem,
      id: 'car_i04_final_quiz',
      moduleId: 'car_m04',
      itemType: 'PRACTICE_QUIZ',
      title: 'Đề Ôn tập Tổng hợp Cuối kỳ: Chăm sóc Khách hàng (15 câu • 20 phút • phủ 4 Chương)',
      summary: 'Bài kiểm tra tổng hợp 15 câu hỏi chuẩn 5 CLOs bao phủ trọn vẹn 4 chương: Tổng quan CSKH, Đo lường CSAT/NPS/SERVQUAL, Kỹ năng nhân viên – Điện thoại – Xung đột, Lập kế hoạch – Số hóa và Trải nghiệm thực tế bán lẻ.',
      contentText: '',
      config: {
        timeLimitMinutes: 20,
        passPercent: 40,
        shuffleQuestions: true,
        questions: [
          {
            id: 'car_qf_01',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 1 — CLO1] Trong phân loại khách hàng của doanh nghiệp, đội ngũ nhân viên và các phòng ban phối hợp hỗ trợ lẫn nhau trong quy trình tạo giá trị được gọi là gì?',
            options: [
              { id: 'a', text: 'Khách hàng nội bộ (Internal Customers)' },
              { id: 'b', text: 'Khách hàng vãng lai (Walk-in Customers)' },
              { id: 'c', text: 'Khách hàng chỉ trích (Detractors)' },
              { id: 'd', text: 'Khách hàng bí mật (Mystery Shoppers)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Khách hàng nội bộ là các cá nhân và bộ phận bên trong doanh nghiệp trực tiếp tiếp nhận kết quả công việc từ các bộ phận khác để phục vụ khách hàng cuối cùng.',
          },
          {
            id: 'car_qf_02',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 1 — CLO1] Theo Lý thuyết Kỳ vọng – Xác nhận, điều gì xảy ra nếu chiến dịch quảng cáo thổi phồng chất lượng vượt xa năng lực phục vụ thực tế của doanh nghiệp (Over-promising)?',
            options: [
              { id: 'a', text: 'Đẩy kỳ vọng (E) lên quá cao so với cảm nhận thực tế (P), tạo khoảng cách chất lượng âm (Q < 0) khiến khách hàng thất vọng và rời bỏ' },
              { id: 'b', text: 'Tự động làm tăng sự trung thành của khách hàng trong dài hạn' },
              { id: 'c', text: 'Giảm hoàn toàn chi phí đào tạo nhân viên CSKH' },
              { id: 'd', text: 'Khiến chỉ số NPS luôn đạt mức tối đa +100' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Hứa quá mức làm tăng mẫu số kỳ vọng E, dẫn đến trải nghiệm thực tế P khó đáp ứng nổi và gây thất vọng nặng nề.',
          },
          {
            id: 'car_qf_03',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 1 — CLO4] Một chuỗi cửa hàng thu được 250 phiếu khảo sát hài lòng sau mua (thang 1–5 sao): 125 phiếu 5 sao, 85 phiếu 4 sao, 25 phiếu 3 sao và 15 phiếu 1–2 sao. Chỉ số CSAT của chuỗi cửa hàng là bao nhiêu?',
            options: [
              { id: 'a', text: '84%' },
              { id: 'b', text: '50%' },
              { id: 'c', text: '94%' },
              { id: 'd', text: '74%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'CSAT = ((125 + 85) / 250) × 100% = (210 / 250) × 100% = 84%.',
          },
          {
            id: 'car_qf_04',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 1 — CLO1] Khảo sát 100 khách hàng theo thang NPS (0–10): có 52 khách chấm 9–10 điểm, 28 khách chấm 7–8 điểm và 20 khách chấm 0–6 điểm. Chỉ số NPS bằng bao nhiêu?',
            options: [
              { id: 'a', text: '+32' },
              { id: 'b', text: '+52' },
              { id: 'c', text: '+80' },
              { id: 'd', text: '+24' },
            ],
            correctOptionIds: ['a'],
            explanation: 'NPS = %Promoters (52%) - %Detractors (20%) = +32.',
          },
          {
            id: 'car_qf_05',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 2 — CLO3] Trong mô hình năng lực ASK của nhân viên CSKH chuyên nghiệp, yếu tố nào được đánh giá đóng vai trò nền tảng quan trọng nhất (chiếm tỷ trọng lớn nhất)?',
            options: [
              { id: 'a', text: 'Thái độ (Attitude — sự thấu cảm, tinh thần trách nhiệm và trí tuệ cảm xúc EQ)' },
              { id: 'b', text: 'Tốc độ gõ bàn phím máy tính' },
              { id: 'c', text: 'Chiều cao và ngoại hình của nhân viên' },
              { id: 'd', text: 'Khả năng tranh luận thắng khách hàng trong mọi tình huống' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Kiến thức và kỹ năng có thể đào tạo nhanh, nhưng Thái độ (thấu cảm, bình tĩnh, trách nhiệm) là nền tảng cốt lõi quyết định chất lượng phục vụ.',
          },
          {
            id: 'car_qf_06',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 2 — CLO3] Trong mô hình xử lý phàn nàn HEARD của Disney, bước cuối cùng "D — Diagnose" yêu cầu doanh nghiệp thực hiện công việc gì sau khi đã giải quyết xong cho khách hàng?',
            options: [
              { id: 'a', text: 'Chẩn đoán nguyên nhân gốc rễ trong quy trình vận hành để khắc phục triệt để, ngăn lỗi tái diễn với các khách hàng khác' },
              { id: 'b', text: 'Xóa bỏ toàn bộ lịch sử khiếu nại khỏi hệ thống để làm đẹp báo cáo' },
              { id: 'c', text: 'Đưa khách hàng đó vào danh sách hạn chế mua hàng' },
              { id: 'd', text: 'Trừ lương toàn bộ nhân viên ca trực hôm đó mà không tìm nguyên nhân' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Diagnose (Chẩn đoán gốc rễ) chuyển hóa từng sự cố riêng lẻ thành cải tiến hệ thống dài hạn.',
          },
          {
            id: 'car_qf_07',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 2 — CLO3] Một khách hàng gọi điện lên tổng đài với giọng rất bức xúc vì bị trừ tiền hai lần khi thanh toán QR tại cửa hàng. Hành động ĐẦU TIÊN nhân viên CSKH cần làm theo chuẩn mô hình LAST là gì?',
            options: [
              { id: 'a', text: 'Giữ giọng trầm ấm, lắng nghe trọn vẹn không ngắt lời, ghi nhận mã giao dịch rồi xin lỗi chân thành về trải nghiệm bất tiện trước khi tra soát hoàn tiền' },
              { id: 'b', text: 'Ngắt lời ngay và khẳng định lỗi do ngân hàng của khách hàng chứ không phải do cửa hàng' },
              { id: 'c', text: 'Yêu cầu khách hàng giữ máy 5 phút mà không xin phép để hỏi quản lý' },
              { id: 'd', text: 'Nhắc khách hàng đọc lại quy định miễn trừ trách nhiệm in ở mặt sau hóa đơn' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Phải xử lý tầng cảm xúc trước (Listen + Apologize) để hạ nhiệt xung đột, sau đó mới triển khai giải pháp tra soát hoàn tiền nhanh chóng.',
          },
          {
            id: 'car_qf_08',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 2 — CLO5] Giới hạn quan trọng nhất của "Nghịch lý Phục hồi Dịch vụ" (Service Recovery Paradox) là gì?',
            options: [
              { id: 'a', text: 'Hiệu ứng tích cực chỉ xảy ra khi sự cố xuất hiện lần đầu và được xử lý xuất sắc; nếu cùng một lỗi tái diễn nhiều lần, niềm tin khách hàng sẽ sụp đổ' },
              { id: 'b', text: 'Doanh nghiệp nên cố tình tạo ra lỗi để có cơ hội xin lỗi khách hàng' },
              { id: 'c', text: 'Chỉ áp dụng cho khách hàng mua hàng trực tuyến, không áp dụng tại cửa hàng' },
              { id: 'd', text: 'Không cần xin lỗi mà chỉ cần tặng phiếu giảm giá là đủ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Nghịch lý phục hồi không phải cái cớ để làm ẩu; sự cố lặp lại sẽ phá hủy hoàn toàn uy tín thương hiệu.',
          },
          {
            id: 'car_qf_09',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 3 — CLO2] Trong quy trình 6 bước lập kế hoạch chăm sóc khách hàng, bước đầu tiên doanh nghiệp cần thực hiện là gì?',
            options: [
              { id: 'a', text: 'Phân tích hiện trạng dịch vụ, nhận diện điểm nghẽn và phân khúc khách hàng mục tiêu' },
              { id: 'b', text: 'Mua sắm phần mềm đắt tiền nhất trên thị trường trước khi xác định nhu cầu' },
              { id: 'c', text: 'Gửi tin nhắn quảng cáo hàng loạt cho toàn bộ số điện thoại không phân biệt' },
              { id: 'd', text: 'Đóng cửa toàn bộ tổng đài điện thoại để tiết kiệm chi phí' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Phân tích hiện trạng và phân khúc khách hàng là nền tảng để đặt mục tiêu SMART và thiết kế chương trình chăm sóc đúng đối tượng.',
          },
          {
            id: 'car_qf_10',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 3 — CLO4] Điểm vượt trội cốt lõi của chăm sóc khách hàng Đa kênh hợp nhất (Omnichannel) so với Đa kênh rời rạc (Multichannel) là gì?',
            options: [
              { id: 'a', text: 'Đồng bộ xuyên suốt dữ liệu và lịch sử tương tác của khách hàng trên mọi kênh về một hồ sơ 360 độ duy nhất' },
              { id: 'b', text: 'Chỉ sử dụng duy nhất một kênh liên lạc là điện thoại bàn' },
              { id: 'c', text: 'Tự động từ chối mọi tin nhắn đến vào ngày cuối tuần' },
              { id: 'd', text: 'Không cần nhân viên con người tham gia xử lý khiếu nại phức tạp' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Omnichannel kết nối liền mạch mọi điểm chạm online và offline vào cùng một hồ sơ khách hàng, giúp giảm nỗ lực (CES) cho khách hàng.',
          },
          {
            id: 'car_qf_11',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 3 — CLO4] Hệ thống Help Center & AI Chatbot của một doanh nghiệp ghi nhận 1.000 lượt khách hàng tìm kiếm hỗ trợ trong tháng, trong đó 620 lượt tự giải quyết thành công mà không cần tạo Ticket gặp nhân viên. Tỷ lệ chuyển hướng tự phục vụ (Ticket Deflection Rate) bằng bao nhiêu?',
            options: [
              { id: 'a', text: '62%' },
              { id: 'b', text: '38%' },
              { id: 'c', text: '50%' },
              { id: 'd', text: '72%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Deflection Rate = (620 / 1.000) × 100% = 62%, giúp giảm đáng kể áp lực lặp lại cho đội ngũ nhân viên CSKH.',
          },
          {
            id: 'car_qf_12',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 3 — CLO5] Theo Nghị định 13/2023/NĐ-CP về bảo vệ dữ liệu cá nhân, nguyên tắc bắt buộc khi doanh nghiệp thu thập hồ sơ thông tin khách hàng là gì?',
            options: [
              { id: 'a', text: 'Phải có sự đồng ý rõ ràng của khách hàng, sử dụng đúng mục đích đã thông báo và bảo mật nghiêm ngặt' },
              { id: 'b', text: 'Được phép bán danh sách khách hàng cho đối tác khác nếu khách không gọi điện phản đối' },
              { id: 'c', text: 'Thu thập càng nhiều thông tin nhạy cảm càng tốt dù không liên quan đến dịch vụ' },
              { id: 'd', text: 'Cho phép mọi nhân viên tải file dữ liệu khách hàng về điện thoại cá nhân' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Pháp luật bảo vệ dữ liệu cá nhân và đạo đức nghề nghiệp yêu cầu sự đồng ý minh bạch, thu thập tối thiểu và bảo mật tuyệt đối.',
          },
          {
            id: 'car_qf_13',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 4 — CLO1] Trong Ma trận IPA (Tầm quan trọng – Hiệu suất) dùng phân tích dữ liệu khảo sát siêu thị, vì sao doanh nghiệp phải ưu tiên ngân sách cho Góc phần tư I (Concentrate Here)?',
            options: [
              { id: 'a', text: 'Vì đây là những tiêu chí khách hàng coi là RẤT QUAN TRỌNG nhưng siêu thị đang thực hiện KÉM, trực tiếp gây bất mãn và mất khách' },
              { id: 'b', text: 'Vì đây là những tiêu chí ít quan trọng nhất và dễ làm nhất' },
              { id: 'c', text: 'Vì siêu thị đang thực hiện quá tốt ở nhóm tiêu chí này rồi' },
              { id: 'd', text: 'Vì Góc phần tư I không ảnh hưởng đến doanh thu bán lẻ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Góc I đại diện cho khoảng cách hài lòng nghiêm trọng nhất ở các yếu tố cốt lõi quyết định quyết định quay lại của khách hàng.',
          },
          {
            id: 'car_qf_14',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 4 — CLO2] Qua khảo sát thực tế tại siêu thị vào khung giờ 18h–20h, nhóm phát hiện thời gian chờ tính tiền trung bình lên tới 15 phút dù vẫn còn 3 quầy thu ngân đang đóng. Giải pháp quy trình (SOP) nào thiết thực và khả thi nhất ngay lập tức?',
            options: [
              { id: 'a', text: 'Áp dụng quy tắc "1+3" (mở thêm quầy dự phòng ngay khi hàng chờ vượt quá 3–4 khách) kết hợp tách làn thanh toán nhanh dưới 5 món và khuyến khích quét QR' },
              { id: 'b', text: 'Đóng cửa siêu thị lúc 17h30 để không bị đông khách vào buổi tối' },
              { id: 'c', text: 'Tăng giá bán toàn bộ mặt hàng lên 20% để giảm bớt lượng khách đến mua' },
              { id: 'd', text: 'Yêu cầu khách hàng tự cộng tiền bằng máy tính cầm tay trước khi ra quầy' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Quy tắc mở quầy linh hoạt theo độ dài hàng chờ kết hợp làn thanh toán nhanh giải quyết trực tiếp điểm nghẽn giờ cao điểm với chi phí tối ưu.',
          },
          {
            id: 'car_qf_15',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 4 Chương',
            content: '[Chương 4 — CLO5] Một nhóm sinh viên sắp đến hạn nộp báo cáo trải nghiệm thực tế nhưng mới khảo sát được 12 khách hàng thay vì mục tiêu 40 khách hàng. Một thành viên đề xuất tự ngồi điền thêm 28 phiếu Google Forms giả cho đủ số lượng. Quyết định đúng chuẩn đạo đức nghề nghiệp (CLO5) là gì?',
            options: [
              { id: 'a', text: 'Từ chối tuyệt đối việc bịa số liệu; tổ chức phân công cả nhóm bổ sung khảo sát thực tế minh bạch hoặc báo cáo trung thực cỡ mẫu hiện có kèm hạn chế nghiên cứu' },
              { id: 'b', text: 'Đồng ý tự điền 28 phiếu giả miễn là dùng các địa chỉ email khác nhau' },
              { id: 'c', text: 'Sao chép nguyên văn bộ số liệu khảo sát của một nhóm khóa trước' },
              { id: 'd', text: 'Nhờ AI tạo ngẫu nhiên 28 dòng dữ liệu khảo sát rồi ghi là dữ liệu thực địa' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Trung thực học thuật và liêm chính dữ liệu là yêu cầu cốt lõi của CLO5 và chính sách AI-1; tuyệt đối không ngụy tạo dữ liệu khảo sát.',
          },
        ],
      },
      estimatedMinutes: 20,
      sortOrder: 6,
    },
  ];

  const announcements: LmsAnnouncement[] = [
    {
      id: 'car_ann_1',
      classId: CARE_COURSE_ID,
      authorName: 'Ban biên tập VNEconomics',
      title: 'Chào mừng đến với Khóa học Mở Miễn phí: Chăm sóc Khách hàng (077277)',
      content:
        'Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (2 Tín chỉ • 100 giờ • 4 Tuần: 15g lý thuyết + 30g trải nghiệm thực tế tại siêu thị/bán lẻ + 55g tự học). Hãy bắt đầu từ Tổng quan học tập, luyện tập 24 Flashcards, chinh phục 39 câu Quiz tính giờ và hoàn thành 2 Bài tập Rubric (RUB002 10% & Thuyết trình Trải nghiệm Thực tế RUB018b 20%).',
      isPinned: true,
      createdAt: now,
    },
  ];

  return { lmsClass, modules, items, announcements };
}
