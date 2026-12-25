import type {
  LmsAnnouncement,
  LmsClass,
  LmsItem,
  LmsModule,
} from '../types/lms.ts';

export const RISK_COURSE_ID = 'public_lms_risk_078214';
export const RISK_JOIN_CODE = 'RISK01';

/**
 * Khóa học Mở Miễn phí: Quản trị Rủi ro (Risk Management — Mã HP: 078214)
 * Biên soạn theo Chuẩn VNEconomics LMS v2.2:
 * - Bám sát 100% Đề cương học phần 078214 (2 Tín chỉ • 100 giờ: 30g lý thuyết + 70g tự học • 6 Tuần • 6 Chương • 5 CLOs)
 * - 12 bài giảng ngắn (2 bài/chương, >= 1.500 từ/chương) tích hợp KaTeX (Ma trận Rủi ro R = L × C, Tổn thất kỳ vọng E[L], Khẩu vị rủi ro, Phòng ngừa tỷ giá)
 * - 6 video YouTube oEmbed 200 OK + 6 cổng OER 200 OK
 * - 36 Flashcards + 51 câu Quiz tính giờ (6 Quiz chương + Đề Tổng hợp 15 câu • 20 phút) + 2 Bài tập Rubric (Thuyết trình 20% & Tiểu luận 50%, AI-1)
 */
export function buildRiskManagementDemoSeed(
  now: string = new Date().toISOString()
): {
  lmsClass: LmsClass;
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
} {
  const lmsClass: LmsClass = {
    id: RISK_COURSE_ID,
    ownerId: 'SYSTEM_VNE_OPEN',
    courseId: '078214',
    title: 'Quản trị Rủi ro (078214) — Khóa học Mở Miễn phí',
    description:
      'Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 078214 • 2 Tín chỉ • 100 giờ • 6 Tuần • 6 Chương). Trang bị tư duy và phương pháp Quản trị Rủi ro Doanh nghiệp (ERM — ISO 31000 / COSO), phân tích 7 loại rủi ro chiến lược & bài học biến nguy thành cơ (Toyota, Apple, Coach, Tsutaya), đo lường chỉ số rủi ro (C, L) trong môi trường văn hóa, pháp lý – chính trị – kinh tế vĩ mô, kiểm soát rủi ro hợp đồng xuất nhập khẩu (Incoterms, L/C) và quy trình Quản trị Khủng hoảng 4W (Trước – Trong – Sau khủng hoảng).',
    semester: '2 Tín chỉ • 100 giờ • Miễn phí',
    joinCode: RISK_JOIN_CODE,
    coverTheme: 'ocean-indigo',
    enrollmentMode: 'OPEN_CATALOG',
    status: 'PUBLISHED',
    allowQa: true,
    syllabus: {
      instructorName: 'Ban biên tập VNEconomics',
      instructorTitle: 'Hệ thống Học tập Mở VNEconomics',
      contactEmail: 'info.vneconomics@gmail.com',
      officeHours: '30 giờ lý thuyết + 70 giờ tự học (Tổng 100 giờ • 2 Tín chỉ)',
      learningOutcomes: [
        'CLO1 (K2, K3): Vận dụng được các phương pháp để nhận dạng các rủi ro trong hoạt động.',
        'CLO2 (K2, K3): Phân tích được các rủi ro và rủi ro chiến lược.',
        'CLO3 (S3): Thực hiện được cách đo lường các chỉ số rủi ro (C, L) chiến lược và rủi ro trong môi trường văn hóa, luật pháp, chính trị và kinh tế, trong kinh doanh xuất nhập khẩu.',
        'CLO4 (S3): Đánh giá được các mức độ rủi ro và các giải pháp quản trị rủi ro.',
        'CLO5 (A2): Nâng cao ý thức trách nhiệm cá nhân, nghiêm túc học tập, tăng cường phương pháp tự học có hiệu quả.',
      ],
      gradingWeights: {
        quizPercent: 50,
        assignmentPercent: 20,
        completionPercent: 30,
      },
      certificateEnabled: true,
      certificateMinCompletion: 75,
      certificateMinScore10: 4.0,
      weeklySchedule: [
        { week: 'Tuần 1 (15g)', topic: 'Chương 1: Rủi ro và Quản trị Rủi ro', activity: 'Khủng hoảng 2007–2009, phân loại rủi ro, ISO 31000, 3 trụ cột QTRR & Ma trận R = L × C (5g LT + 10g TH)' },
        { week: 'Tuần 2 (15g)', topic: 'Chương 2: Quản trị Rủi ro Chiến lược', activity: '7 loại rủi ro chiến lược, bài học Toyota/Apple/Coach/Tsutaya & lập kế hoạch chiến lược (5g LT + 10g TH)' },
        { week: 'Tuần 3 (15g)', topic: 'Chương 3: Môi trường Văn hóa và Các Rủi ro Liên quan', activity: '6 thành tố văn hóa, chiều kích Hofstede, định hướng thái độ & biện pháp phòng ngừa (5g LT + 10g TH)' },
        { week: 'Tuần 4 (20g)', topic: 'Chương 4: Môi trường Pháp lý, Chính trị, Kinh tế và Các Rủi ro', activity: '3 hệ thống luật, rủi ro chính trị vĩ mô/vi mô & rủi ro kinh tế toàn cầu (5g LT + 15g TH)' },
        { week: 'Tuần 5 (20g)', topic: 'Chương 5: Rủi ro trong Kinh doanh Xuất nhập khẩu & Thuyết trình Nhóm (20%)', activity: 'Tình huống nhập khẩu gặp rủi ro, đàm phán – soạn thảo – thực hiện HĐ ngoại thương & Thuyết trình (5g LT + 15g TH)' },
        { week: 'Tuần 6 (15g)', topic: 'Chương 6: Khủng hoảng, Quản trị Khủng hoảng & Tiểu luận Cuối kỳ (50%)', activity: 'Phân loại khủng hoảng, phản ứng, khung 4W, 3 giai đoạn Trước–Trong–Sau, Tiểu luận & Đề Tổng hợp 15 câu (5g LT + 10g TH)' },
      ],
      capstoneScenario: {
        title: 'Dự án Đánh giá Ma trận Rủi ro (C, L) & Kế hoạch Quản trị Khủng hoảng cho Doanh nghiệp Việt Nam',
        description:
          'Sinh viên làm việc theo nhóm (4–6 thành viên) chọn 01 doanh nghiệp kinh doanh hoặc xuất nhập khẩu thực tế tại Việt Nam để nhận dạng danh mục rủi ro (chiến lược, văn hóa, pháp lý – chính trị – kinh tế, hợp đồng xuất nhập khẩu), đo lường chỉ số rủi ro theo Ma trận Khả năng xảy ra (L) × Mức độ nghiêm trọng (C), đề xuất giải pháp ứng phó (Né tránh – Giảm thiểu – Chuyển giao – Chấp nhận) và thiết kế Kế hoạch Quản trị Khủng hoảng 4W (Trước – Trong – Sau khủng hoảng).',
        deliverables: [
          'Thuyết trình Nhóm Chương 5 (Trọng số 20%): Chấm theo 5 nhóm tiêu chí chuẩn hóa (Nội dung 60%, Cấu trúc & Trực quan 5%, Kỹ năng & Tương tác 10%, Thời gian & Q&A 15%, Phối hợp nhóm 10%)',
          'Tiểu luận Nhóm Cuối kỳ Chương 6 (Trọng số 50%): Chấm theo 5 tiêu chí chuẩn hóa (Cấu trúc 10%, Diễn giải phân tích 50%, Lập luận 20%, Kết luận 10%, Hình thức 10%) tuân thủ chính sách AI-1',
          'Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 6 chương • 20 phút • Đạt >= 60%)',
        ],
      },
      resourcePortals: [
        { name: 'Risk Management for Enterprises and Individuals (UMN OTL)', url: 'https://open.umn.edu/opentextbooks/textbooks/risk-management-for-enterprises-and-individuals', category: 'Giáo trình OER' },
        { name: 'International Business (UMN OTL)', url: 'https://open.umn.edu/opentextbooks/textbooks/international-business', category: 'Rủi ro Quốc tế' },
        { name: 'OpenStax — Principles of Management', url: 'https://openstax.org/details/books/principles-management', category: 'Quản trị Chiến lược' },
        { name: 'OpenStax — Introduction to Business', url: 'https://openstax.org/details/books/introduction-business', category: 'Kinh doanh OER' },
        { name: 'OpenStax — Business Ethics', url: 'https://openstax.org/details/books/business-ethics', category: 'Đạo đức & Tuân thủ' },
        { name: 'Tổ chức Thương mại Thế giới (WTO)', url: 'https://www.wto.org/', category: 'Rủi ro Thương mại' },
      ],
    },
    createdAt: now,
    updatedAt: now,
  };

  const modules: LmsModule[] = [
    {
      id: 'rsk_m00',
      classId: RISK_COURSE_ID,
      title: 'Tổng quan & Định hướng học tập (078214)',
      description:
        'Đề cương chi tiết học phần Quản trị Rủi ro (2 Tín chỉ • 100 giờ • 6 Tuần • 6 Chương), 5 CLOs, quy chế đánh giá 30–20–50, chính sách AI-1 và kho OER quốc tế.',
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'rsk_m01',
      classId: RISK_COURSE_ID,
      title: 'Chương 1: Rủi ro và Quản trị Rủi ro',
      description:
        'Tuần 1 • 15 giờ • CLO1, CLO2 • Khủng hoảng tài chính 2007–2009, khái niệm & phân loại rủi ro, quản trị rủi ro hiện đại (ISO 31000/COSO ERM), 3 trụ cột và Ma trận Rủi ro R = L × C.',
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'rsk_m02',
      classId: RISK_COURSE_ID,
      title: 'Chương 2: Quản trị Rủi ro Chiến lược',
      description:
        'Tuần 2 • 15 giờ • CLO1, CLO3, CLO4, CLO5 • 7 loại rủi ro chiến lược (Dự án, Khách hàng, Chuyển dịch ngành, Đối thủ độc đáo, Thương hiệu, Ngành, Trì trệ), bài học Toyota/Apple/Coach/Tsutaya và lập kế hoạch chiến lược.',
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'rsk_m03',
      classId: RISK_COURSE_ID,
      title: 'Chương 3: Môi trường Văn hóa và Các Rủi ro Liên quan',
      description:
        'Tuần 3 • 15 giờ • CLO1, CLO2, CLO4, CLO5 • Khái niệm & 6 thành tố văn hóa (Ngôn ngữ, Tôn giáo, Giá trị, Phong tục, Vật chất, Thẩm mỹ – Giáo dục), chiều kích Hofstede, rủi ro văn hóa và biện pháp phòng ngừa.',
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'rsk_m04',
      classId: RISK_COURSE_ID,
      title: 'Chương 4: Môi trường Pháp lý, Chính trị, Kinh tế và Các Rủi ro Liên quan',
      description:
        'Tuần 4 • 20 giờ • CLO1, CLO3, CLO5 • Hệ thống luật pháp (Common/Civil/Theocratic), rủi ro chính trị vĩ mô/vi mô, hệ thống kinh tế và rủi ro vĩ mô toàn cầu (tỷ giá, lạm phát, lãi suất).',
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'rsk_m05',
      classId: RISK_COURSE_ID,
      title: 'Chương 5: Rủi ro trong Kinh doanh Xuất nhập khẩu',
      description:
        'Tuần 5 • 20 giờ • CLO1, CLO3, CLO4, CLO5 • Phân tích tình huống giao dịch nhập khẩu gặp rủi ro; rủi ro đàm phán, soạn thảo – ký kết và tổ chức thực hiện hợp đồng ngoại thương + Thuyết trình Nhóm (20%).',
      sortOrder: 5,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'rsk_m06',
      classId: RISK_COURSE_ID,
      title: 'Chương 6: Khủng hoảng, Quản trị Khủng hoảng & Tổng kết',
      description:
        'Tuần 6 • 15 giờ • CLO1, CLO3, CLO4 • Khái niệm, phân loại & đặc trưng khủng hoảng, khung 4W, 3 giai đoạn Trước – Trong – Sau khủng hoảng + Tiểu luận Nhóm (50%) & Đề Tổng hợp 15 câu.',
      sortOrder: 6,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
  ];

  const baseItem = {
    classId: RISK_COURSE_ID,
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
      id: 'rsk_i00_guide',
      moduleId: 'rsk_m00',
      itemType: 'ARTICLE',
      title: 'Hướng dẫn Lộ trình 6 Chương, Quy chế 30–20–50 & Chính sách AI-1 (078214)',
      summary:
        'Đề cương tổng thể học phần Quản trị Rủi ro (2 Tín chỉ • 100 giờ • 6 Tuần • 6 Chương • 5 CLOs), quy chế đánh giá 30–20–50 và hướng dẫn tự học.',
      contentText: `## Chào mừng đến với Khóa học Mở: Quản trị Rủi ro (078214)

**Quản trị Rủi ro** (*Risk Management*, Mã HP: **078214**, **2 Tín chỉ • 100 giờ**: 30 giờ lý thuyết trên lớp + 70 giờ tự học trong 6 tuần) là học phần cốt lõi ngành Quản trị Kinh doanh, trang bị cho sinh viên hệ thống tư duy, công cụ định lượng ($C, L$) và kỹ năng quản trị rủi ro toàn diện theo các giáo trình quốc tế hàng đầu của **David L. Olson & Desheng Dash Wu (2020)** và **Paul Hopkin & Clive Thompson (2022)**.

### 1. Lộ trình 6 Chương (6 Tuần • 100 giờ)

| Giai đoạn | Chương & Tuần | Trọng tâm học thuật | Chuẩn đầu ra |
| --- | --- | --- | --- |
| **Nền tảng & Chiến lược** | Chương 1–2 (Tuần 1–2) | Khái niệm, phân loại rủi ro, ISO 31000/COSO ERM, Ma trận R = L × C; 7 rủi ro chiến lược & bài học Toyota/Apple/Coach/Tsutaya | CLO1–CLO5 |
| **Môi trường Quốc tế** | Chương 3–4 (Tuần 3–4) | 6 thành tố văn hóa, Hofstede & rủi ro văn hóa; Hệ thống pháp lý, rủi ro chính trị vĩ mô/vi mô & rủi ro kinh tế toàn cầu | CLO1–CLO5 |
| **Xuất nhập khẩu & Khủng hoảng** | Chương 5–6 (Tuần 5–6) | Rủi ro đàm phán – soạn thảo – thực hiện hợp đồng XNK (Incoterms, L/C); Khủng hoảng & Khung 4W (Trước – Trong – Sau) + **Thuyết trình 20%** + **Tiểu luận 50%** | CLO1–CLO5 |

### 2. Cơ cấu Đánh giá Chuẩn Đề cương (**QU_QC98_30-20-50_TL/BTL**)

- **Thảo luận nhóm & Chuyên cần (30%):** Tham gia thảo luận và bài tập tình huống hàng tuần (Chuyên cần 40% + Thái độ 10% + Kỹ năng thảo luận 30% + Chất lượng đóng góp 20%).
- **Thuyết trình Nhóm (20% — Chương 5):** Báo cáo tình huống đánh giá rủi ro doanh nghiệp (Nội dung 60% + Cấu trúc & trực quan 5% + Kỹ năng & tương tác 10% + Thời gian & Q&A 15% + Phối hợp nhóm 10%).
- **Tiểu luận Nhóm Cuối kỳ (50% — Chương 6) kết hợp Đề Ôn tập Tổng hợp 15 câu:** Báo cáo hoàn chỉnh (Cấu trúc 10% + Diễn giải phân tích 50% + Lập luận 20% + Kết luận 10% + Hình thức trình bày 10%).
- **Điều kiện đạt học phần & cấp chứng nhận LMS:** Tham dự >= 80% số buổi, hoàn thành >= 75% hoạt động LMS và đạt điểm tổng kết tối thiểu **4,0/10**.

> [!IMPORTANT]
> **Mức dùng AI: AI-1** — Sinh viên tự phân tích tình huống, tự tính toán ma trận rủi ro $(C, L)$ và biên soạn bài thuyết trình/tiểu luận; không dùng AI viết hộ bài nộp. Tuân thủ nghiêm quy định kiểm soát đạo văn và trích dẫn minh bạch (**CLO5**).`,
      config: {},
      estimatedMinutes: 15,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'rsk_i00_oer',
      moduleId: 'rsk_m00',
      itemType: 'DOCUMENT',
      title: 'Kho Giáo trình Mở OER: Risk Management for Enterprises and Individuals (UMN OTL)',
      summary:
        'Danh mục 6 cổng học liệu mở chuẩn quốc tế (đã kiểm duyệt 200 OK) về Quản trị rủi ro doanh nghiệp (ERM), rủi ro quốc tế, quản trị chiến lược và đạo đức kinh doanh.',
      contentText: `### Danh mục 6 Nguồn Học liệu Mở Chính thức của Khóa học (100% Kiểm duyệt 200 OK)

1. **Risk Management for Enterprises and Individuals (UMN OTL):** [open.umn.edu/opentextbooks/textbooks/risk-management-for-enterprises-and-individuals](https://open.umn.edu/opentextbooks/textbooks/risk-management-for-enterprises-and-individuals) — Giáo trình mở chuyên sâu về nhận dạng, đo lường, kiểm soát và tài trợ rủi ro doanh nghiệp.
2. **International Business (UMN OTL):** [open.umn.edu/opentextbooks/textbooks/international-business](https://open.umn.edu/opentextbooks/textbooks/international-business) — Phân tích rủi ro văn hóa, chính trị, pháp lý, tỷ giá và thương mại quốc tế.
3. **OpenStax — Principles of Management:** [openstax.org/details/books/principles-management](https://openstax.org/details/books/principles-management) — Hoạch định chiến lược, quản trị biến động và lãnh đạo trong khủng hoảng.
4. **OpenStax — Introduction to Business:** [openstax.org/details/books/introduction-business](https://openstax.org/details/books/introduction-business) — Quản trị vận hành, bảo hiểm và quản trị tài chính doanh nghiệp.
5. **OpenStax — Business Ethics:** [openstax.org/details/books/business-ethics](https://openstax.org/details/books/business-ethics) — Trách nhiệm xã hội, tuân thủ pháp luật và đạo đức nghề nghiệp (**CLO5**).
6. **World Trade Organization (WTO):** [wto.org](https://www.wto.org/) — Quy định thương mại đa biên, giải quyết tranh chấp và cảnh báo rủi ro xuất nhập khẩu.`,
      externalUrl: 'https://open.umn.edu/opentextbooks/textbooks/risk-management-for-enterprises-and-individuals',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 1,
    },

    // =========================================================================
    // CHƯƠNG 1: RỦI RO VÀ QUẢN TRỊ RỦI RO (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'rsk_i01_art1',
      moduleId: 'rsk_m01',
      itemType: 'ARTICLE',
      title: 'Bài 1.1: Khái niệm Rủi ro, Bài học Khủng hoảng 2007–2009 & Hệ thống Phân loại Rủi ro',
      summary:
        'Bài học quản trị rủi ro từ khủng hoảng tài chính toàn cầu 2007–2009, khái niệm rủi ro theo ISO 31000, phân biệt Risk vs Uncertainty vs Peril vs Hazard và 5 tiêu thức phân loại rủi ro.',
      contentText: `## 1. Khởi nguồn Nhận thức Hiện đại: Bài học từ Khủng hoảng Tài chính Toàn cầu 2007–2009

Cuộc **Khủng hoảng tài chính toàn cầu 2007–2009** (khởi phát từ bong bóng cho vay thế chấp dưới chuẩn *Subprime Mortgage* tại Mỹ và sự sụp đổ của ngân hàng đầu tư 158 năm tuổi Lehman Brothers tháng 9/2008) đã làm bốc hơi hơn 10 nghìn tỷ USD tài sản toàn cầu. Nguyên nhân sâu xa không phải vì các định chế tài chính thiếu chuyên gia toán học, mà vì **thất bại mang tính hệ thống của Quản trị Rủi ro**:
- Quá tin vào các mô hình định lượng giả định thị trường luôn ổn định, bỏ qua **rủi ro đuôi cực đoan** (*Tail Risk / Black Swan*).
- Quản trị rủi ro rời rạc theo từng phòng ban (*Silo Risk Management*) mà thiếu cái nhìn tổng thể toàn doanh nghiệp (*ERM*).
- Cơ chế lương thưởng khuyến khích chấp nhận rủi ro ngắn hạn quá mức để đổi lấy lợi nhuận trước mắt.

Từ bài học đắt giá đó, **Quản trị Rủi ro Doanh nghiệp (*Enterprise Risk Management — ERM*)** theo chuẩn **ISO 31000** và **COSO ERM** đã trở thành chức năng sống còn tại mọi tổ chức hiện đại.

## 2. Khái niệm Rủi ro & Các Thuật ngữ Liên quan

Trong quản trị hiện đại, **ISO 31000** định nghĩa cực kỳ súc tích: **Rủi ro (*Risk*)** là *"tác động của sự bất định lên các mục tiêu"* (*Effect of uncertainty on objectives*). Điểm đột phá của định nghĩa này là rủi ro mang **tính hai mặt**: nó có thể tạo ra **tổn thất (*Downside Risk / Threat*)** hoặc **cơ hội tăng trưởng (*Upside Risk / Opportunity*)** nếu doanh nghiệp chủ động chuẩn bị trước.

Để vận dụng chính xác trong phân tích nghiệp vụ (**CLO1**), cần phân biệt 4 thuật ngữ gốc:
- **Rủi ro (*Risk*):** Tình huống bất định mà ta **có thể ước lượng được xác suất** xảy ra và mức độ tác động dựa trên dữ liệu quá khứ hoặc mô hình.
- **Sự bất định (*Uncertainty*):** Tình huống không biết trước kết quả và **không thể đo lường xác suất khách quan** (theo Frank Knight).
- **Hiểm họa (*Peril*):** Nguyên nhân trực tiếp gây ra tổn thất (ví dụ: hỏa hoạn, bão lũ, tàu đắm, tấn công mạng ransomware).
- **Nguy cơ (*Hazard*):** Điều kiện làm **tăng xác suất hoặc mức độ nghiêm trọng** của hiểm họa — gồm *Nguy cơ vật chất* (kho chứa hàng dễ cháy không có hệ thống chữa cháy), *Nguy cơ đạo đức* (*Moral Hazard*: cố tình gian lận trục lợi bảo hiểm) và *Nguy cơ tinh thần* (*Morale Hazard*: thái độ cẩu thả, lơ là vì ỷ lại đã mua bảo hiểm).

## 3. Năm Tiêu thức Phân loại Rủi ro Doanh nghiệp

1. **Theo Quản trị Rủi ro Truyền thống:**
   - *Rủi ro Thuần túy (Pure Risk):* Chỉ có 2 kết quả — **tổn thất hoặc không tổn thất** (cháy kho, tai nạn lao động, chìm tàu). Thường **có thể mua bảo hiểm**.
   - *Rủi ro Suy đoán / Đầu cơ (Speculative Risk):* Có 3 kết quả — **lãi, hòa vốn hoặc lỗ** (đầu tư tung sản phẩm mới, biến động tỷ giá, chứng khoán). Thường **không thể bảo hiểm** bằng hợp đồng bảo hiểm thương mại thông thường mà phải quản trị bằng chiến lược và công cụ phái sinh.
2. **Theo Nguồn gốc phát sinh:** Rủi ro nội bộ (sai sót nhân sự, đứt gãy hệ thống CNTT, gian lận nội bộ) vs Rủi ro bên ngoài (thiên tai, thay đổi luật thuế, đối thủ phá giá).
3. **Theo Môi trường tác động:** Rủi ro chiến lược, rủi ro văn hóa, rủi ro pháp lý – chính trị, rủi ro kinh tế vĩ mô, rủi ro công nghệ – an ninh mạng.
4. **Theo Đối tượng chịu tổn thất:** Rủi ro tài sản (nhà xưởng, hàng hóa), rủi ro nhân lực (tai nạn, mất nhân sự chủ chốt), rủi ro trách nhiệm pháp lý (kiện tụng bồi thường sản phẩm lỗi) và rủi ro gián đoạn kinh doanh.
5. **Theo Ngành nghề & Lĩnh vực kinh doanh:** Rủi ro tín dụng/thanh khoản (ngân hàng), rủi ro chuỗi lạnh/kiểm dịch (nông thủy sản), rủi ro vận tải biển/L/C (xuất nhập khẩu).

> [!EXAMPLE]
> **Tình huống thực tiễn — Phân biệt Peril, Physical Hazard và Morale Hazard tại Kho Logistics:**
> Tại một kho chứa hàng may mặc xuất khẩu ở Bình Dương: **Cháy nổ** là *Hiểm họa (Peril)*; việc **hệ thống dây điện cũ kỹ đặt sát thùng carton khô** là *Nguy cơ vật chất (Physical Hazard)*; còn việc nhân viên kho **hút thuốc gần khu vực hàng hóa vì nghĩ rằng công ty đã mua bảo hiểm cháy nổ đầy đủ** là *Nguy cơ tinh thần (Morale Hazard)*.

> [!TIP]
> Khi nhận dạng rủi ro cho một doanh nghiệp trong bài thảo luận, hãy luôn phân tách rõ **Rủi ro Thuần túy** (ưu tiên phòng ngừa & chuyển giao qua bảo hiểm) và **Rủi ro Suy đoán** (ưu tiên phân tích chiến lược, đa dạng hóa danh mục & phòng ngừa tài chính)!
> Nguồn: David L. Olson & Desheng Dash Wu (2020), *Enterprise Risk Management Models*, Springer; Open Textbook Library, *Risk Management for Enterprises and Individuals*.

> [!WARNING]
> **Hiểu lầm kinh điển về Quản trị Rủi ro:** Mục tiêu của Quản trị Rủi ro **KHÔNG phải là triệt tiêu mọi rủi ro về 0** (vì không có rủi ro thì cũng không có lợi nhuận kinh doanh!), mà là **nhận diện minh bạch, đo lường chính xác và đưa mức rủi ro về trong Khẩu vị Rủi ro (*Risk Appetite*)** của tổ chức để tối ưu tỷ lệ Lợi nhuận / Rủi ro.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'rsk_i01_art2',
      moduleId: 'rsk_m01',
      itemType: 'ARTICLE',
      title: 'Bài 1.2: Ba Trụ cột Quản trị Rủi ro (ISO 31000), Ma trận Đo lường (L × C) & Chiến lược 4T',
      summary:
        'Quy trình quản trị rủi ro theo chuẩn ISO 31000, 3 trụ cột cốt lõi (Nhận dạng–Phân tích–Đo lường, Kiểm soát rủi ro, Tài trợ rủi ro), công thức Ma trận Rủi ro R = L × C và 4 phương án xử lý rủi ro.',
      contentText: `## 1. Quan điểm Hiện đại & Ba Trụ cột Cốt lõi của Quản trị Rủi ro

Theo Paul Hopkin & Clive Thompson (2022) và chuẩn **ISO 31000**, **Quản trị Rủi ro (*Risk Management*)** là tập hợp các hoạt động phối hợp nhằm định hướng và kiểm soát một tổ chức đối với rủi ro. Hệ thống quản trị rủi ro vận hành trên **3 trụ cột liên hoàn**:

### Trụ cột 1: Nhận dạng – Phân tích – Đo lường Rủi ro (*Risk Identification, Analysis & Measurement*)
- **Phương pháp nhận dạng (**CLO1**):** Danh mục kiểm tra (*Checklist*), phân tích lưu đồ quy trình (*Flowchart*), phỏng vấn chuyên gia (*Delphi / Brainstorming*), phân tích lịch sử tổn thất và phân tích PESTEL/SWOT.
- **Đo lường rủi ro định tính & bán định lượng (**CLO3**):** Đánh giá mỗi rủi ro theo 2 chỉ số cốt lõi là **Khả năng xảy ra (*Likelihood — L*, thang 1–5)** và **Mức độ nghiêm trọng / Hậu quả (*Consequence / Impact — C*, thang 1–5)**:

$$R = L \\times C \\quad (R \\in [1, 25])$$

- **Đo lường tổn thất kỳ vọng định lượng (*Expected Loss*):** Khi có xác suất $p_i$ và mức thiệt hại tài chính $X_i$ của các kịch bản rủi ro:

$$E[L] = \\sum_{i=1}^{n} p_i \\cdot X_i$$

| Điểm Rủi ro $R = L \\times C$ | Phân loại Mức độ (Bản đồ nhiệt *Heat Map*) | Hành động Quản trị Yêu cầu |
| :---: | --- | --- |
| **1 – 4** | **Thấp (Xanh lá)** | Chấp nhận rủi ro, duy trì kiểm soát định kỳ thông thường. |
| **5 – 9** | **Trung bình (Vàng)** | Theo dõi chặt, thiết lập biện pháp giảm thiểu chi phí hợp lý. |
| **10 – 15** | **Cao (Cam)** | Lập kế hoạch hành động ưu tiên, báo cáo Ban Giám đốc, cân nhắc chuyển giao/bảo hiểm. |
| **16 – 25** | **Rất cao / Nghiêm trọng (Đỏ)** | Can thiệp khẩn cấp, né tránh hoặc tái cấu trúc ngay; tuyệt đối không chấp nhận trần. |

### Trụ cột 2: Kiểm soát Rủi ro – Phòng ngừa Tổn thất (*Risk Control & Loss Prevention*)
Nhằm làm **giảm tần suất xảy ra ($L$)** hoặc **giảm mức độ thiệt hại ($C$)** khi sự cố xảy ra:
- **Né tránh rủi ro (*Risk Avoidance*):** Không tham gia hoạt động quá nguy hiểm (ví dụ: không giao hàng trả chậm cho đối tác mới không có bảo lãnh ngân hàng).
- **Ngăn ngừa tổn thất (*Loss Prevention* — giảm $L$):** Đào tạo an toàn lao động, kiểm tra chất lượng trước xuất hàng, tường lửa bảo mật dữ liệu.
- **Giảm thiểu tổn thất (*Loss Reduction* — giảm $C$):** Hệ thống vòi phun chữa cháy tự động, sao lưu dữ liệu đám mây hàng ngày, đa dạng hóa nhà cung cấp (chiến lược *China + 1*).

### Trụ cột 3: Tài trợ Rủi ro (*Risk Financing*)
Chuẩn bị sẵn nguồn lực tài chính để bù đắp tổn thất nếu rủi ro vẫn xảy ra:
- **Chuyển giao rủi ro (*Risk Transfer*):** Mua bảo hiểm thương mại (bảo hiểm hàng hải, cháy nổ, trách nhiệm sản phẩm), sử dụng hợp đồng phòng ngừa tỷ giá (*Forward / Options*) hoặc điều khoản miễn trừ/bồi thường trong hợp đồng.
- **Tự giữ / Lưu giữ rủi ro (*Risk Retention*):** Tự chi trả bằng dòng tiền hoạt động hoặc lập **Quỹ dự phòng rủi ro nội bộ** đối với các tổn thất tần suất cao nhưng giá trị nhỏ (như hao hụt tự nhiên hàng lưu kho).

## 2. Khung 4T trong Ứng phó Rủi ro (Hopkin & Thompson, 2022)

Nhà quản trị tóm gọn toàn bộ quyết định xử lý rủi ro thành **4 chữ T**:
1. **Tolerate (Chấp nhận):** Khi rủi ro nằm trong khẩu vị rủi ro hoặc chi phí xử lý lớn hơn giá trị thiệt hại tiềm năng.
2. **Treat (Kiểm soát / Giảm thiểu):** Áp dụng biện pháp phòng ngừa và giảm nhẹ ($L$ và/hoặc $C$).
3. **Transfer (Chuyển giao):** Chuyển gánh nặng tài chính sang bên thứ ba (bảo hiểm, thuê ngoài, hợp đồng phái sinh).
4. **Terminate (Chấm dứt / Né tránh):** Dừng hẳn hoạt động, rút khỏi thị trường hoặc ngừng sản phẩm gây rủi ro vượt ngưỡng chịu đựng.

> [!EXAMPLE]
> **Tình huống thực tiễn — Ứng dụng Ma trận $R = L \\times C$ và Khung 4T cho Doanh nghiệp Thương mại Điện tử:**
> Một doanh nghiệp bán lẻ trực tuyến chấm điểm 2 rủi ro:
> - *Rủi ro tấn công mã độc khóa dữ liệu khách hàng (Ransomware):* $L = 4$, $C = 5 \\Rightarrow R = 20$ (**Đỏ — Rất cao**) → Áp dụng **Treat** (sao lưu dữ liệu 3-2-1, xác thực đa yếu tố) kết hợp **Transfer** (mua bảo hiểm an ninh mạng).
> - *Rủi ro móp nhẹ hộp carton khi giao hàng nội thành:* $L = 3$, $C = 1 \\Rightarrow R = 3$ (**Xanh — Thấp**) → Áp dụng **Tolerate** (chấp nhận và trích quỹ đổi hộp nhỏ).

> [!TIP]
> Phân biệt rõ **Rủi ro Vốn có (*Inherent Risk*)** — mức rủi ro khi chưa có biện pháp kiểm soát — và **Rủi ro Còn lại (*Residual Risk*)** — mức rủi ro sau khi đã triển khai kiểm soát. Mục tiêu của nhà quản trị là đưa **Rủi ro Còn lại** về dưới đường **Khẩu vị Rủi ro (*Risk Appetite*)**!
> Nguồn: Paul Hopkin & Clive Thompson (2022), *Fundamentals of Risk Management*, Kogan Page; ISO 31000:2018.

> [!WARNING]
> **Lưu ý khi dùng Ma trận $L \\times C$:** Không được đánh đồng hai rủi ro có cùng tích $R = 5$: một rủi ro xảy ra thường xuyên nhưng thiệt hại nhỏ ($L = 5, C = 1$) hoàn toàn khác với một rủi ro cực hiếm nhưng có thể làm phá sản công ty ($L = 1, C = 5$) — rủi ro $C = 5$ luôn cần phương án chuyển giao (bảo hiểm) hoặc dự phòng khẩn cấp!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'rsk_i01_vid',
      moduleId: 'rsk_m01',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 1: Quản trị Rủi ro Doanh nghiệp (ERM) & Phân loại Rủi ro',
      summary:
        'Video giảng giải học thuật từ Farhat Lectures về Quản trị rủi ro doanh nghiệp (ERM), các nhóm rủi ro chính và cách tích hợp quản trị rủi ro vào chiến lược tổ chức.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=949i1Fu-0OI',
      config: {},
      estimatedMinutes: 12,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'rsk_i01_fc',
      moduleId: 'rsk_m01',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 1: Khái niệm Rủi ro, ERM & Ma trận 4T (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi: ISO 31000, Pure vs Speculative Risk, Peril vs Hazard, Ma trận L × C, Inherent vs Residual Risk và 4T.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'rsk_fc01_1',
            front: 'Định nghĩa Rủi ro theo chuẩn ISO 31000',
            back: 'Rủi ro là "tác động của sự bất định lên các mục tiêu" (Effect of uncertainty on objectives) — bao hàm cả tác động tiêu cực (mối đe dọa) lẫn tích cực (cơ hội).',
            hint: 'Quan điểm hiện đại nhìn rủi ro hai chiều thay vì chỉ phòng thủ tiêu cực.',
          },
          {
            id: 'rsk_fc01_2',
            front: 'Rủi ro Thuần túy (Pure Risk) vs Rủi ro Suy đoán (Speculative Risk)',
            back: 'Pure Risk chỉ có thể gây tổn thất hoặc không tổn thất (thường mua được bảo hiểm); Speculative Risk có thể mang lại lãi, hòa hoặc lỗ (không bảo hiểm thông thường được).',
            hint: 'Ví dụ: Cháy kho là Pure Risk; đầu tư tung sản phẩm mới là Speculative Risk.',
          },
          {
            id: 'rsk_fc01_3',
            front: 'Hiểm họa (Peril) vs Nguy cơ (Hazard)',
            back: 'Peril là nguyên nhân trực tiếp gây tổn thất (cháy nổ, bão lũ); Hazard là điều kiện làm tăng xác suất hoặc mức độ nghiêm trọng của Peril (vật chất, đạo đức, tinh thần).',
            hint: 'Morale Hazard là sự cẩu thả vì ỷ lại đã có bảo hiểm.',
          },
          {
            id: 'rsk_fc01_4',
            front: 'Ma trận Rủi ro R = L × C',
            back: 'Đo lường mức độ rủi ro bằng tích của Khả năng xảy ra (Likelihood — L, thang 1–5) và Mức độ nghiêm trọng (Consequence — C, thang 1–5).',
            hint: 'Dùng để vẽ Bản đồ nhiệt rủi ro (Risk Heat Map) và xếp hạng ưu tiên.',
          },
          {
            id: 'rsk_fc01_5',
            front: 'Khung 4T trong Xử lý Rủi ro (Hopkin)',
            back: 'Tolerate (Chấp nhận), Treat (Kiểm soát/Giảm thiểu), Transfer (Chuyển giao/Bảo hiểm) và Terminate (Chấm dứt/Né tránh).',
            hint: '4 lựa chọn chiến lược ứng phó mọi loại rủi ro doanh nghiệp.',
          },
          {
            id: 'rsk_fc01_6',
            front: 'Rủi ro Vốn có (Inherent Risk) vs Rủi ro Còn lại (Residual Risk)',
            back: 'Inherent Risk là mức rủi ro trước khi có biện pháp kiểm soát; Residual Risk là mức rủi ro còn tồn tại sau khi đã áp dụng các biện pháp kiểm soát.',
            hint: 'Residual Risk phải nằm trong giới hạn Khẩu vị Rủi ro (Risk Appetite).',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'rsk_i01_quiz',
      moduleId: 'rsk_m01',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 1: Rủi ro và Quản trị Rủi ro (6 câu)',
      summary: 'Kiểm tra hiểu biết về ISO 31000, phân loại rủi ro, Peril/Hazard, Ma trận R = L × C, Tổn thất kỳ vọng và khung 4T.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'rsk_q01_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1: Rủi ro và Quản trị Rủi ro',
            content: 'Theo tiêu chuẩn quốc tế ISO 31000, định nghĩa chuẩn mực nhất về Rủi ro (Risk) là gì?',
            options: [
              { id: 'a', text: 'Tác động của sự bất định lên các mục tiêu (có thể mang lại mối đe dọa hoặc cơ hội)' },
              { id: 'b', text: 'Chỉ bao gồm các tai nạn cháy nổ có thể mua bảo hiểm' },
              { id: 'c', text: 'Khoản chi phí cố định đã biết trước chắc chắn 100%' },
              { id: 'd', text: 'Sự sụt giảm doanh thu do nhân viên nghỉ phép' },
            ],
            correctOptionIds: ['a'],
            explanation: 'ISO 31000 định nghĩa rủi ro là "effect of uncertainty on objectives", nhấn mạnh cả hai chiều đe dọa và cơ hội.',
          },
          {
            id: 'rsk_q01_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1: Rủi ro và Quản trị Rủi ro',
            content: 'Trường hợp nào sau đây là ví dụ điển hình của "Rủi ro Thuần túy" (Pure Risk)?',
            options: [
              { id: 'a', text: 'Nhà xưởng bị hỏa hoạn hoặc tàu chở hàng gặp bão bị chìm' },
              { id: 'b', text: 'Doanh nghiệp đầu tư tung ra dòng sản phẩm thời trang mới' },
              { id: 'c', text: 'Mua cổ phiếu công nghệ với kỳ vọng tăng giá' },
              { id: 'd', text: 'Đầu cơ ngoại tệ chờ tỷ giá tăng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Rủi ro thuần túy chỉ có 2 khả năng: tổn thất hoặc không tổn thất (không có khả năng sinh lời), thường có thể bảo hiểm.',
          },
          {
            id: 'rsk_q01_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1: Rủi ro và Quản trị Rủi ro',
            content: 'Sau khi mua bảo hiểm toàn diện cho đội xe tải, một tài xế lái xe cẩu thả hơn và bỏ qua lịch bảo dưỡng định kỳ. Yếu tố này thuộc loại nguy cơ nào?',
            options: [
              { id: 'a', text: 'Nguy cơ tinh thần (Morale Hazard)' },
              { id: 'b', text: 'Hiểm họa tự nhiên (Natural Peril)' },
              { id: 'c', text: 'Rủi ro suy đoán (Speculative Risk)' },
              { id: 'd', text: 'Rủi ro chuyển dịch ngành' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Morale Hazard là thái độ bất cẩn, giảm nỗ lực phòng ngừa tổn thất do tâm lý ỷ lại đã có bảo hiểm chi trả.',
          },
          {
            id: 'rsk_q01_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1: Rủi ro và Quản trị Rủi ro',
            content: 'Trong khung 4T ứng phó rủi ro của Hopkin & Thompson, việc doanh nghiệp mua hợp đồng bảo hiểm hàng hóa vận tải biển quốc tế thuộc nhóm giải pháp nào?',
            options: [
              { id: 'a', text: 'Transfer (Chuyển giao rủi ro)' },
              { id: 'b', text: 'Terminate (Né tránh rủi ro)' },
              { id: 'c', text: 'Tolerate (Chấp nhận rủi ro)' },
              { id: 'd', text: 'Tăng mức độ rủi ro vốn có' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Bảo hiểm là công cụ tài trợ rủi ro kinh điển giúp chuyển giao gánh nặng tổn thất tài chính sang công ty bảo hiểm (Transfer).',
          },
          {
            id: 'rsk_q01_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1: Rủi ro và Quản trị Rủi ro',
            content: 'Một kho hàng ước tính trong 1 năm có 2% xác suất xảy ra cháy lớn thiệt hại 5 tỷ đồng, 10% xác suất ngập nước thiệt hại 400 triệu đồng và 88% không có sự cố. Tổn thất kỳ vọng hàng năm E[L] là bao nhiêu?',
            options: [
              { id: 'a', text: '140 triệu đồng' },
              { id: 'b', text: '5,4 tỷ đồng' },
              { id: 'c', text: '100 triệu đồng' },
              { id: 'd', text: '40 triệu đồng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'E[L] = (0,02 × 5.000 triệu) + (0,10 × 400 triệu) + (0,88 × 0) = 100 + 40 = 140 triệu đồng.',
          },
          {
            id: 'rsk_q01_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1: Rủi ro và Quản trị Rủi ro',
            content: 'Rủi ro A có (L = 5, C = 1 → R = 5) và Rủi ro B có (L = 1, C = 5 → R = 5). Nhận định quản trị nào sau đây là chuẩn xác nhất?',
            options: [
              { id: 'a', text: 'Dù cùng điểm R = 5, Rủi ro B (thiệt hại thảm họa C = 5) cần được ưu tiên chuyển giao/bảo hiểm hoặc lập kế hoạch dự phòng khẩn cấp, còn Rủi ro A có thể tự lưu giữ hoặc cải tiến quy trình nhỏ' },
              { id: 'b', text: 'Hai rủi ro hoàn toàn giống nhau nên đều bỏ qua không cần xử lý' },
              { id: 'c', text: 'Chỉ cần mua bảo hiểm cho Rủi ro A vì tần suất xảy ra cao' },
              { id: 'd', text: 'Cần chấm dứt hoàn toàn hoạt động kinh doanh vì Rủi ro A' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Rủi ro tần suất thấp nhưng hậu quả thảm họa (C = 5) có thể đánh sập doanh nghiệp nếu không chuyển giao hoặc dự phòng; rủi ro nhỏ xảy ra đều (C = 1) nên tự giữ (Retention) và tối ưu quy trình.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 2: QUẢN TRỊ RỦI RO CHIẾN LƯỢC (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'rsk_i02_art1',
      moduleId: 'rsk_m02',
      itemType: 'ARTICLE',
      title: 'Bài 2.1: Bản chất Rủi ro Chiến lược & 7 Loại Rủi ro Chiến lược Kinh điển (Adrian Slywotzky)',
      summary:
        'Khái niệm rủi ro chiến lược, vì sao 80% sự sụt giảm giá trị vốn hóa bắt nguồn từ rủi ro chiến lược và phân tích sâu 7 loại rủi ro chiến lược kinh điển của Slywotzky & Drzik.',
      contentText: `## 1. Quan điểm Ban đầu về Rủi ro Chiến lược (*Strategic Risk*)

Trong khi các nhà quản trị truyền thống thường dành 80% thời gian cho rủi ro tài chính và rủi ro vận hành, nghiên cứu của Mercer Management Consulting (Adrian Slywotzky & John Drzik) trên hơn 2.000 tập đoàn toàn cầu cho thấy **hơn 80% các cú sốc làm bốc hơi giá trị cổ đông lại bắt nguồn từ Rủi ro Chiến lược**.

**Rủi ro Chiến lược (*Strategic Risk*)** là tập hợp các sự kiện và xu hướng bên ngoài hoặc quyết định sai lầm bên trong có khả năng **làm suy yếu, lỗi thời hoặc phá hủy mô hình kinh doanh, lợi thế cạnh tranh và lộ trình tăng trưởng dài hạn** của doanh nghiệp.

## 2. Bảy Loại Rủi ro Chiến lược Cốt lõi (Mô hình Slywotzky)

Để nhận dạng và quản trị rủi ro chiến lược có hệ thống (**CLO2, CLO3**), doanh nghiệp phải theo dõi đồng thời **7 lớp rủi ro chiến lược**:

1. **Rủi ro Ngành (*Industry Risk*):** Toàn bộ biên lợi nhuận của ngành suy giảm do dư thừa công suất, hàng hóa hóa (*Commoditization* — mọi sản phẩm giống nhau chỉ cạnh tranh bằng giá) hoặc biến động chi phí đầu vào cực mạnh (ví dụ: ngành hàng không, thép, vận tải biển chu kỳ).
2. **Rủi ro Chuyển dịch Công nghệ / Chuyển dịch Ngành (*Technology & Industry Transition Risk*):** Công nghệ đột phá làm thay đổi hoàn toàn luật chơi và xóa sổ mô hình cũ (ví dụ: máy ảnh số xóa sổ phim Kodak; ứng dụng gọi xe Grab/Uber làm thay đổi ngành taxi truyền thống; AI tạo sinh làm thay đổi ngành gia công nội dung).
3. **Rủi ro Thương hiệu (*Brand Risk*):** Tài sản thương hiệu bị xói mòn do khủng hoảng chất lượng, mất tính phù hợp với thế hệ khách hàng trẻ hoặc mở rộng thương hiệu thiếu kiểm soát (*Brand Dilution*).
4. **Rủi ro Xuất hiện Đối thủ Độc đáo Bất khả Chiến bại (*Emergence of an Unbeatable Unique Competitor*):** Một đối thủ sở hữu mô hình kinh doanh hoàn toàn mới với cấu trúc chi phí thấp hơn 30–50% hoặc hệ sinh thái vượt trội (ví dụ: sự xuất hiện của Amazon đối với các chuỗi nhà sách truyền thống, hay Walmart đối với bán lẻ địa phương).
5. **Rủi ro Khách hàng (*Customer Risk*):** Thị hiếu và ưu tiên của khách hàng dịch chuyển âm thầm (ví dụ: chuyển sang tiêu dùng xanh, mua sắm qua livestream), hoặc doanh nghiệp phụ thuộc quá mức (> 30–40% doanh thu) vào 1–2 khách hàng B2B lớn.
6. **Rủi ro Dự án (*Project Risk*):** Thất bại của một dự án đầu tư chiến lược quy mô khổng lồ (như xây nhà máy mới, dự án R&D trọng điểm hoặc thương vụ M&A thất bại) có thể kéo cả tập đoàn vào khủng hoảng thanh khoản.
7. **Rủi ro Trì trệ (*Stagnation Risk*):** Rủi ro nguy hiểm nhất vì nó diễn ra âm thầm: doanh nghiệp ngủ quên trên chiến thắng, doanh thu đi ngang nhiều năm, thiếu động lực đổi mới sản phẩm và dần đánh mất nhân tài vào tay đối thủ năng động hơn.

| Loại Rủi ro Chiến lược | Dấu hiệu Cảnh báo Sớm (*KRI*) | Biện pháp Đối phó Trọng tâm |
| --- | --- | --- |
| **Chuyển dịch Ngành** | Tỷ lệ áp dụng công nghệ mới vượt mốc 10–15% thị trường. | Thành lập đơn vị đổi mới độc lập, đầu tư thử nghiệm sớm (*Real Options*). |
| **Khách hàng** | Tỷ lệ rời bỏ (*Churn Rate*) tăng, tần suất mua giảm. | Nghiên cứu sâu hành vi mới, đa dạng hóa tệp khách hàng. |
| **Đối thủ Độc đáo** | Đối thủ tăng trưởng > 30%/năm bằng mô hình giá trị khác hẳn. | Không đối đầu trực diện ở điểm mạnh của họ; tái thiết kế mô hình kinh doanh. |
| **Dự án lớn** | Trễ tiến độ > 20%, đội vốn liên tục qua các mốc kiểm duyệt. | Chia nhỏ dự án theo mô hình *Stage-Gate*, đặt ngưỡng cắt lỗ rõ ràng. |
| **Trì trệ** | Tỷ lệ doanh thu từ sản phẩm mới < 3 năm xuống dưới 10%. | Tái tạo văn hóa đổi mới, mở rộng sang phân khúc liền kề. |

> [!EXAMPLE]
> **Tình huống thực tiễn — Bài học Nokia & Blockbuster trước Rủi ro Chuyển dịch Ngành:**
> Năm 2007, Nokia nắm hơn 40% thị phần điện thoại di động toàn cầu nhưng đánh giá thấp sự chuyển dịch từ phần cứng sang hệ sinh thái phần mềm/ứng dụng (iOS & Android). Tương tự, chuỗi cho thuê băng đĩa Blockbuster từ chối mua lại Netflix với giá 50 triệu USD năm 2000 và phá sản năm 2010 — minh chứng kinh điển cho việc bỏ qua **Rủi ro Chuyển dịch Ngành** và **Rủi ro Trì trệ**.

> [!TIP]
> Trong bài tập nhóm, hãy thiết lập ít nhất **2 Chỉ báo Rủi ro Chính (*Key Risk Indicators — KRIs*)** cho mỗi rủi ro chiến lược — khác với KPI (đo kết quả đã qua), **KRI là đèn cảnh báo sớm** giúp ban lãnh đạo hành động trước khi tổn thất xảy ra!
> Nguồn: Adrian Slywotzky & John Drzik (Harvard Business Review, *Countering the Biggest Risk of All*); David L. Olson & Desheng Dash Wu (2020), *Enterprise Risk Management Models*.

> [!WARNING]
> **Cạm bẫy "Ngủ quên trên Bò sữa":** Những doanh nghiệp đang dẫn đầu thị trường thường là những tổ chức dễ mắc **Rủi ro Trì trệ** nhất vì họ ngại tự thay đổi mô hình đang hái ra tiền — cho đến khi đối thủ mới đến thay đổi toàn bộ cuộc chơi.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'rsk_i02_art2',
      moduleId: 'rsk_m02',
      itemType: 'ARTICLE',
      title: 'Bài 2.2: Biến Nguy thành Cơ (Toyota, Apple, Coach, Tsutaya) & Nền tảng Hoạch định Chiến lược',
      summary:
        '4 bài học kinh điển biến rủi ro chiến lược thành đòn bẩy tăng trưởng của Toyota, Apple, Coach và Tsutaya; nền tảng quản trị chiến lược, lập kế hoạch chiến lược và kế hoạch kinh doanh.',
      contentText: `## 1. Bốn Bài học Kinh điển từ các Tập đoàn Toàn cầu trong việc Biến Nguy thành Cơ

Theo Slywotzky & Drzik và giáo trình Quản trị Rủi ro, những tập đoàn vĩ đại nhất không chỉ "phòng thủ" trước rủi ro chiến lược mà biết **chủ động chuyển hóa mối đe dọa thành động cơ tăng trưởng mới**:

### 1. Toyota — Biến Rủi ro Dự án & Ngành thành Lợi thế Tiên phong (Xe Hybrid Prius)
Khi ngành ô tô đối mặt với rủi ro biến động giá dầu và quy định khí thải khắt khe, thay vì đặt cược tất cả vào một thiết kế duy nhất hoặc chờ đợi bị động, **Toyota** áp dụng chiến lược **đặt cược từng bước có kiểm soát (*Smart Experimentation*)** để phát triển công nghệ Hybrid (Prius). Toyota chấp nhận lỗ có tính toán ở thế hệ đầu để tích lũy bằng sáng chế và hoàn thiện chuỗi cung ứng pin — biến rủi ro môi trường thành lợi thế dẫn đầu xe xanh trong suốt hai thập kỷ.

### 2. Apple — Biến Rủi ro Chuyển dịch Ngành & Trì trệ thành Hệ sinh thái Đột phá
Cuối thập niên 1990, Apple đứng bên bờ vực phá sản do thị phần máy tính Mac sụt giảm xuống dưới 5% trước đối thủ thống trị Microsoft–Intel. Thay vì cố cạnh tranh trực diện trên thị trường PC đang bão hòa, Steve Jobs xoay trục sang **rủi ro chuyển dịch sang giải trí số**: ra mắt iPod + iTunes (2001), sau đó chủ động **tự ăn mòn iPod** bằng iPhone + App Store (2007) — tạo ra một hệ sinh thái phần cứng – phần mềm – dịch vụ khó sao chép nhất lịch sử kinh doanh.

### 3. Coach — Quản trị Rủi ro Khách hàng & Tái định vị Thương hiệu ("Xa xỉ Dễ tiếp cận")
Thập niên 1990, thương hiệu đồ da **Coach** đối mặt với **Rủi ro Khách hàng** nghiêm trọng: sản phẩm bền nhưng thiết kế già cỗi, bị kẹt ở giữa (không đủ rẻ như hàng phổ thông, không đủ hào nhoáng như hàng xa xỉ châu Âu). Coach thực hiện khảo sát sâu hàng chục nghìn phụ nữ, tái định vị thành phân khúc **"Xa xỉ Dễ tiếp cận (*Accessible Luxury*)"**, chuyển sang phong cách thời trang trẻ trung, ra bộ sưu tập mới hàng tháng và tối ưu chuỗi cung ứng gia công — giúp doanh số tăng gấp nhiều lần.

### 4. Tsutaya (Nhật Bản) — Biến Rủi ro Khách hàng & Suy thoái Bán lẻ thành Nền tảng Dữ liệu & Trải nghiệm
Khi ngành cho thuê đĩa nhạc/phim và bán sách giấy suy thoái mạnh tại Nhật Bản, **Tsutaya** (thuộc CCC) không ngồi chờ chết. Họ giải bài toán **Rủi ro Khách hàng** bằng hai đòn bẩy: (1) Tạo ra **Thẻ tích điểm T-Card** kết nối hàng trăm đối tác bán lẻ để thu thập dữ liệu hành vi tiêu dùng của hơn nửa dân số Nhật Bản, và (2) Biến nhà sách thành **"Không gian Phong cách sống" (*Lifestyle Destination* — Daikanyama T-Site)** tích hợp cà phê, triển lãm và tư vấn nghệ thuật.

## 2. Nền tảng Hoạch định Chiến lược & Tích hợp Quản trị Rủi ro

Để quản trị rủi ro chiến lược hiệu quả, nhà quản trị cần nắm vững mối liên hệ giữa 4 khái niệm nền tảng:
- **Chiến lược (*Strategy*):** Định hướng dài hạn xác định cách doanh nghiệp tạo ra lợi thế cạnh tranh khác biệt để chiến thắng trên thị trường mục tiêu.
- **Quản trị Chiến lược (*Strategic Management*):** Chu trình liên tục gồm 4 giai đoạn: *Phân tích môi trường → Hoạch định chiến lược → Thực thi chiến lược → Kiểm soát & Điều chỉnh chiến lược*.
- **Hoạch định Chiến lược (*Strategic Planning*):** Quá trình xây dựng tầm nhìn, sứ mệnh, mục tiêu 3–5 năm và phân bổ nguồn lực cốt lõi — trong đó **Phân tích Kịch bản (*Scenario Planning*)** và **Đo lường Ma trận $(L, C)$** phải được nhúng ngay vào bước lựa chọn phương án chiến lược.
- **Kế hoạch Kinh doanh (*Business Plan*):** Văn bản cụ thể hóa chiến lược thành mục tiêu tài chính, kế hoạch Marketing, vận hành, nhân sự và **kế hoạch dự phòng rủi ro (*Contingency Plan*)** cho chu kỳ 12–36 tháng.

> [!EXAMPLE]
> **Tình huống thực tiễn — Thế Giới Di Động chuyển dịch trước Rủi ro Bão hòa Ngành Điện thoại:**
> Nhận thấy **Rủi ro Trì trệ & Bão hòa** của thị trường điện thoại di động tại Việt Nam, Thế Giới Di Động (MWG) đã chủ động mở rộng sang chuỗi Điện Máy Xanh, sau đó chấp nhận đầu tư thử nghiệm kéo dài nhiều năm cho chuỗi thực phẩm **Bách Hóa Xanh** (với giai đoạn tái cấu trúc cắt lỗ quyết liệt các cửa hàng yếu năm 2022–2023) để tìm động lực tăng trưởng mới bền vững hơn.

> [!TIP]
> Khi trình bày kế hoạch chiến lược của doanh nghiệp trong bài thuyết trình, luôn bổ sung mục **"3 Giả định Chiến lược Trọng yếu & Kế hoạch Dự phòng (Plan B)"** — đó chính là dấu ấn của tư duy Quản trị Rủi ro Chiến lược hiện đại!
> Nguồn: David L. Olson & Desheng Dash Wu (2020), *Enterprise Risk Management Models*; OpenStax *Principles of Management*.

> [!WARNING]
> **Đừng tách rời Lập kế hoạch Chiến lược khỏi Quản trị Rủi ro:** Nếu phòng Chiến lược viết kế hoạch tăng trưởng 30%/năm còn phòng Rủi ro chỉ ngồi kiểm tra lỗi tuân thủ sau khi kế hoạch đã chốt, doanh nghiệp sẽ rơi vào tình trạng "lái xe tốc độ cao mà bịt mắt".`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'rsk_i02_vid',
      moduleId: 'rsk_m02',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 2: Quản trị Rủi ro Doanh nghiệp & Rủi ro Chiến lược trong Thực tiễn (CFI)',
      summary:
        'Video từ Corporate Finance Institute (CFI) phân tích cách doanh nghiệp áp dụng Khẩu vị rủi ro, Sổ đăng ký rủi ro, Bản đồ nhiệt và Phân tích kịch bản vào quản trị rủi ro chiến lược.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=qp9-W6DAZn8',
      config: {},
      estimatedMinutes: 9,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'rsk_i02_fc',
      moduleId: 'rsk_m02',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 2: Quản trị Rủi ro Chiến lược & Bài học Tập đoàn (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi: 7 rủi ro chiến lược, KRI vs KPI, Scenario Planning và bài học Toyota/Apple/Coach/Tsutaya.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'rsk_fc02_1',
            front: 'Bảy loại Rủi ro Chiến lược (Adrian Slywotzky)',
            back: '1) Rủi ro Ngành, 2) Chuyển dịch Ngành/Công nghệ, 3) Thương hiệu, 4) Đối thủ Độc đáo Bất khả Chiến bại, 5) Khách hàng, 6) Dự án và 7) Trì trệ (Stagnation).',
            hint: 'Chiếm hơn 80% nguyên nhân sụt giảm giá trị vốn hóa doanh nghiệp.',
          },
          {
            id: 'rsk_fc02_2',
            front: 'Chỉ báo Rủi ro Chính (KRI) vs Chỉ số Hiệu suất (KPI)',
            back: 'KPI đo kết quả hoạt động đã xảy ra (Lagging); KRI là tín hiệu cảnh báo sớm mức độ gia tăng rủi ro trước khi tổn thất xảy ra (Leading).',
            hint: 'Key Risk Indicator giúp hành động phòng ngừa chủ động.',
          },
          {
            id: 'rsk_fc02_3',
            front: 'Rủi ro Trì trệ (Stagnation Risk)',
            back: 'Rủi ro âm thầm khi doanh nghiệp ngủ quên trên chiến thắng, doanh thu đi ngang, thiếu đổi mới sản phẩm và dần mất vị thế vào tay đối thủ năng động.',
            hint: 'Dấu hiệu KRI: tỷ trọng doanh thu từ sản phẩm mới xuống rất thấp.',
          },
          {
            id: 'rsk_fc02_4',
            front: 'Bài học biến nguy thành cơ của Coach',
            back: 'Đối mặt Rủi ro Khách hàng (thiết kế già cỗi), Coach nghiên cứu sâu nhu cầu phụ nữ và tái định vị thành "Xa xỉ Dễ tiếp cận" (Accessible Luxury), trẻ hóa toàn diện sản phẩm.',
            hint: 'Chuyển hóa rủi ro khách hàng thành tăng trưởng bứt phá.',
          },
          {
            id: 'rsk_fc02_5',
            front: 'Bài học biến nguy thành cơ của Tsutaya (Nhật Bản)',
            back: 'Trước sự suy thoái của băng đĩa/sách giấy, Tsutaya xây dựng hệ sinh thái thẻ dữ liệu khách hàng T-Card và biến cửa hàng thành không gian trải nghiệm phong cách sống.',
            hint: 'Kết hợp dữ liệu hành vi với trải nghiệm không gian vật lý.',
          },
          {
            id: 'rsk_fc02_6',
            front: 'Hoạch định Kịch bản (Scenario Planning)',
            back: 'Phương pháp xây dựng trước nhiều viễn cảnh tương lai hợp lý (lạc quan, cơ sở, bi quan/khủng hoảng) kèm phương án ứng phó để doanh nghiệp không bị động.',
            hint: 'Công cụ cốt lõi nhúng Quản trị Rủi ro vào Hoạch định Chiến lược.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'rsk_i02_quiz',
      moduleId: 'rsk_m02',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 2: Quản trị Rủi ro Chiến lược (6 câu)',
      summary: 'Kiểm tra hiểu biết về 7 rủi ro chiến lược, KRI, Scenario Planning và bài học quản trị của các tập đoàn toàn cầu.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'rsk_q02_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2: Quản trị Rủi ro Chiến lược',
            content: 'Sự sụp đổ của hãng phim chụp ảnh Kodak trước sự trỗi dậy của máy ảnh kỹ thuật số và smartphone là ví dụ kinh điển cho loại rủi ro chiến lược nào?',
            options: [
              { id: 'a', text: 'Rủi ro Chuyển dịch Công nghệ / Chuyển dịch Ngành (Industry Transition Risk)' },
              { id: 'b', text: 'Rủi ro Thiên tai thuần túy' },
              { id: 'c', text: 'Rủi ro Tỷ giá ngắn hạn' },
              { id: 'd', text: 'Rủi ro Tai nạn lao động' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Công nghệ kỹ thuật số đã làm thay đổi hoàn toàn luật chơi và khiến mô hình kinh doanh phim truyền thống lỗi thời.',
          },
          {
            id: 'rsk_q02_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2: Quản trị Rủi ro Chiến lược',
            content: 'Sự khác biệt cốt lõi giữa Chỉ báo Rủi ro Chính (KRI) và Chỉ số Hiệu suất Chính (KPI) là gì?',
            options: [
              { id: 'a', text: 'KPI đo kết quả hiệu suất đã đạt được, còn KRI là tín hiệu cảnh báo sớm mức độ rủi ro đang gia tăng để hành động trước khi tổn thất xảy ra' },
              { id: 'b', text: 'KRI chỉ dùng trong phòng kế toán thuế' },
              { id: 'c', text: 'KPI luôn lớn hơn KRI gấp 10 lần' },
              { id: 'd', text: 'Hai chỉ số hoàn toàn giống hệt nhau về chức năng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'KRI (Key Risk Indicator) đóng vai trò "đèn cảnh báo sớm" giúp nhận diện rủi ro đang tiệm cận ngưỡng chịu đựng.',
          },
          {
            id: 'rsk_q02_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2: Quản trị Rủi ro Chiến lược',
            content: 'Chiến lược cốt lõi giúp thương hiệu Coach vượt qua Rủi ro Khách hàng và tăng trưởng vượt bậc là gì?',
            options: [
              { id: 'a', text: 'Nghiên cứu sâu nhu cầu mới và tái định vị thành phân khúc "Xa xỉ Dễ tiếp cận" (Accessible Luxury) với thiết kế trẻ trung, đổi mới liên tục' },
              { id: 'b', text: 'Giữ nguyên thiết kế cũ trong 30 năm và giảm giá 70%' },
              { id: 'c', text: 'Đóng cửa toàn bộ cửa hàng bán lẻ và ngừng sản xuất túi xách' },
              { id: 'd', text: 'Chỉ bán hàng cho một khách hàng doanh nghiệp duy nhất' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Coach đã chuyển hóa rủi ro khách hàng thành cơ hội bằng cách định vị khoảng trống Accessible Luxury và rút ngắn chu kỳ ra mắt bộ sưu tập.',
          },
          {
            id: 'rsk_q02_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2: Quản trị Rủi ro Chiến lược',
            content: 'Vì sao việc một doanh nghiệp B2B có tới 65% tổng doanh thu phụ thuộc vào duy nhất một đối tác mua hàng lớn được xếp vào "Rủi ro Khách hàng" nghiêm trọng?',
            options: [
              { id: 'a', text: 'Nếu đối tác đó chuyển nhà cung cấp, ép giảm giá hoặc phá sản, doanh nghiệp sẽ lập tức đối mặt khủng hoảng thanh khoản và đứt gãy hoạt động' },
              { id: 'b', text: 'Vì luật pháp cấm bán hàng cho doanh nghiệp lớn' },
              { id: 'c', text: 'Vì doanh nghiệp sẽ không bao giờ phải giao hàng' },
              { id: 'd', text: 'Vì chi phí chăm sóc một khách hàng luôn cao hơn 1.000 khách hàng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Rủi ro tập trung khách hàng (Customer Concentration Risk) làm mất quyền mặc cả và đẩy doanh nghiệp vào thế sinh tử chỉ sau một biến động của đối tác.',
          },
          {
            id: 'rsk_q02_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2: Quản trị Rủi ro Chiến lược',
            content: 'Một hãng bán lẻ điện máy đang dẫn đầu thị trường ghi nhận 3 năm liền doanh thu đi ngang, tỷ trọng doanh thu từ sản phẩm/dịch vụ mới giảm xuống dưới 5% và nhiều quản lý giỏi nghỉ việc sang đối thủ. Đây là dấu hiệu cảnh báo sớm (KRI) của loại rủi ro chiến lược nào?',
            options: [
              { id: 'a', text: 'Rủi ro Trì trệ (Stagnation Risk)' },
              { id: 'b', text: 'Rủi ro Dự án xây dựng nhà máy' },
              { id: 'c', text: 'Rủi ro Tai nạn hàng hải' },
              { id: 'd', text: 'Rủi ro Tôn giáo và Ngôn ngữ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Doanh thu đi ngang, thiếu đổi mới sản phẩm mới và chảy máu nhân tài là 3 triệu chứng điển hình của Rủi ro Trì trệ.',
          },
          {
            id: 'rsk_q02_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2: Quản trị Rủi ro Chiến lược',
            content: 'Để phòng ngừa Rủi ro Dự án khi chuẩn bị đầu tư 500 tỷ đồng xây dựng dòng sản phẩm công nghệ mới hoàn toàn, giải pháp quản trị nào sau đây hiệu quả nhất?',
            options: [
              { id: 'a', text: 'Chia dự án thành nhiều giai đoạn thử nghiệm nhỏ (Smart Experimentation / Stage-Gate), giải ngân theo kết quả kiểm chứng và đặt ngưỡng cắt lỗ rõ ràng' },
              { id: 'b', text: 'Giải ngân 100% số tiền ngay ngày đầu tiên mà không cần kiểm chứng thị trường' },
              { id: 'c', text: 'Không lập kế hoạch kịch bản bi quan để tránh ảnh hưởng tinh thần nhóm' },
              { id: 'd', text: 'Giao toàn bộ quyền quyết định cho một cá nhân không có thẩm định độc lập' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Như bài học Toyota Prius, thử nghiệm từng bước có kiểm soát và thẩm định theo từng cổng (Stage-Gate) giúp giới hạn tổn thất tối đa nếu giả định sai.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 3: MÔI TRƯỜNG VĂN HÓA VÀ CÁC RỦI RO LIÊN QUAN (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'rsk_i03_art1',
      moduleId: 'rsk_m03',
      itemType: 'ARTICLE',
      title: 'Bài 3.1: Khái niệm, 6 Thành tố Văn hóa & Các Chiều kích Văn hóa trong Quản trị Rủi ro',
      summary:
        'Khái niệm văn hóa kinh doanh, phân tích 6 thành tố văn hóa cốt lõi (Ngôn ngữ, Tôn giáo, Giá trị – Thái độ, Phong tục tập quán, Văn hóa vật chất, Thẩm mỹ – Giáo dục) và chiều kích văn hóa Hofstede/Hall.',
      contentText: `## 1. Khái niệm Văn hóa và Sáu Thành tố Cấu thành Môi trường Văn hóa

Trong kinh doanh hiện đại và đặc biệt khi mở rộng ra thị trường quốc tế, **Văn hóa (*Culture*)** được ví như "tảng băng trôi": phần nổi dễ thấy là ngôn ngữ, trang phục, ẩm thực; nhưng 90% phần chìm quyết định hành vi kinh doanh lại là **hệ giá trị, niềm tin, chuẩn mực đạo đức và giả định ngầm** được truyền từ thế hệ này sang thế hệ khác.

Theo cấu trúc chuẩn trong quản trị rủi ro quốc tế, môi trường văn hóa gồm **6 thành tố cốt lõi** mà bất kỳ sai sót nào cũng có thể kích hoạt rủi ro lớn:
1. **Ngôn ngữ (*Language*):** Bao gồm cả ngôn ngữ lời nói (*Verbal* — tiếng lóng, phương ngữ, sai sót dịch thuật hợp đồng/nhãn hiệu) và ngôn ngữ phi lời nói (*Non-verbal* — khoảng cách giao tiếp, ánh mắt, cử chỉ tay). Một cử chỉ bình thường ở nước này có thể là xúc phạm nghiêm trọng ở nước khác.
2. **Tôn giáo (*Religion*):** Quy định ngày nghỉ lễ, chế độ ăn uống (chứng nhận *Halal* trong Hồi giáo, kiêng thịt bò trong Ấn Độ giáo), quan điểm về lãi suất tài chính (Ngân hàng Hồi giáo *Islamic Banking* cấm tính lãi *Riba*) và đạo đức tiêu dùng.
3. **Giá trị và Thái độ (*Values and Attitudes*):** Thái độ với thời gian (đúng giờ tuyệt đối kiểu Đức/Nhật *Monochronic* vs linh hoạt quan hệ *Polychronic*), thái độ với sự thay đổi, rủi ro, quyền lực và bình đẳng giới.
4. **Phong tục và Tập quán (*Manners and Customs*):** Nghi thức chào hỏi, trao danh thiếp bằng hai tay tại Nhật/Hàn, văn hóa tặng quà (tránh tặng đồng hồ tại Trung Quốc vì đồng âm với "tiễn chung"), cách đàm phán thương mại.
5. **Yếu tố Vật chất của Văn hóa (*Material Elements*):** Hạ tầng giao thông, năng lượng, viễn thông và trình độ công nghệ ảnh hưởng trực tiếp tới cách sản phẩm được bảo quản, vận chuyển và sử dụng.
6. **Thẩm mỹ và Giáo dục (*Aesthetics & Education*):** Quan niệm về cái đẹp, biểu tượng màu sắc/con số (số 4 kỵ ở Đông Á, số 13 kỵ ở phương Tây; màu trắng gắn với tang lễ ở nhiều nước châu Á) và trình độ dân trí ảnh hưởng đến khả năng đọc hiểu hướng dẫn sử dụng sản phẩm.

## 2. Chiều kích Văn hóa (Hofstede) & Định hướng Thái độ (*Attitudinal Orientations*)

Để đo lường rủi ro khoảng cách văn hóa (**CLO3**), các nhà quản trị kết hợp 2 khung chuẩn:
- **Sáu chiều kích Hofstede:** Khoảng cách quyền lực (*PDI*), Cá nhân vs Tập thể (*IDV*), Nam tính vs Nữ tính (*MAS*), Né tránh bất định (*UAI*), Định hướng dài hạn (*LTO*) và Nuông chiều vs Kiềm chế (*IVR*). Ví dụ: doanh nghiệp đến từ nước có *UAI thấp* khi ký hợp đồng với đối tác Nhật Bản (*UAI = 92*) mà không chuẩn bị hồ sơ kỹ thuật chi tiết và quy trình bảo hành minh bạch sẽ đối mặt rủi ro mất hợp đồng rất cao.
- **Bốn Định hướng Thái độ (*EPRG*):** **Vị chủng (*Ethnocentric*)** — tin rằng văn hóa quê hương ưu việt hơn (nguồn gốc của mọi rủi ro văn hóa); **Đa tâm (*Polycentric*)** — tôn trọng đặc thù từng nước; **Khu vực tâm (*Regiocentric*)**; và **Địa tâm (*Geocentric*)** — tư duy đa văn hóa cởi mở.

> [!EXAMPLE]
> **Tình huống thực tiễn — Rủi ro Ngôn ngữ & Biểu tượng trong Thương mại Quốc tế:**
> Hãng ô tô Chevrolet từng gặp rắc rối khi bán mẫu xe **Chevy Nova** tại các nước nói tiếng Tây Ban Nha vì *"No va"* có nghĩa là *"Không chạy được"*. Tương tự, một thương hiệu đồ thể thao quốc tế từng bị cộng đồng Hồi giáo phản đối dữ dội và buộc phải thu hồi hàng chục nghìn đôi giày chỉ vì họa tiết cách điệu ở đế giày vô tình trông giống chữ Ả Rập chỉ đấng tối cao.

> [!TIP]
> Để đánh giá mức độ **Rủi ro Văn hóa ($C, L$)** trước khi đàm phán với đối tác nước ngoài, hãy lập nhanh **Bảng đối chiếu 4 điểm**: (1) Ngữ cảnh giao tiếp cao hay thấp (*Hall*)? (2) Mức độ né tránh bất định (*UAI*) cao hay thấp? (3) Quy tắc tôn giáo/cấm kỵ đặc thù? (4) Quy chuẩn trao đổi hợp đồng & quà tặng?
> Nguồn: Paul Hopkin & Clive Thompson (2022), *Fundamentals of Risk Management*; Open Textbook Library, *International Business*.

> [!WARNING]
> **Bẫy "Tư duy Vị chủng" (*Ethnocentrism*):** Giả định rằng đối tác nước ngoài suy nghĩ, ra quyết định và hiểu hàm ý câu nói "Vâng / Yes" giống hệt mình là nguyên nhân phổ biến nhất gây hiểu lầm hợp đồng — tại Nhật Bản hay Việt Nam, gật đầu "Yes" nhiều khi chỉ có nghĩa là *"Tôi đang nghe bạn nói"*, KHÔNG có nghĩa là *"Tôi đồng ý ký hợp đồng"*!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'rsk_i03_art2',
      moduleId: 'rsk_m03',
      itemType: 'ARTICLE',
      title: 'Bài 3.2: Nhận diện Rủi ro Môi trường Văn hóa & Hệ thống Biện pháp Phòng ngừa',
      summary:
        '4 nhóm rủi ro điển hình phát sinh từ môi trường văn hóa (đàm phán, quản trị nhân sự/liên doanh, sản phẩm – truyền thông, đạo đức quà tặng) và 5 biện pháp phòng ngừa thực chiến.',
      contentText: `## 1. Bốn Nhóm Rủi ro Điển hình Phát sinh từ Môi trường Văn hóa

Khi sự khác biệt văn hóa không được nhận diện và quản trị kịp thời, doanh nghiệp phải đối mặt với 4 nhóm rủi ro gây tổn thất trực tiếp về tài chính và uy tín:

1. **Rủi ro Đứt gãy Đàm phán & Tranh chấp Hợp đồng:** Đối tác từ văn hóa *Ngữ cảnh Thấp* (Mỹ, Đức) chỉ coi trọng điều khoản viết rõ trên giấy, trong khi đối tác *Ngữ cảnh Cao* (Nhật, Trung Quốc, Ả Rập) coi trọng mối quan hệ tin cậy (*Guanxi / Nemawashi*) và sự linh hoạt sau ký kết. Xung đột kỳ vọng này dễ dẫn đến đổ vỡ thương vụ ở phút chót.
2. **Rủi ro Xung đột Văn hóa trong Quản trị Nhân sự & Liên doanh (M&A / JV):** Hơn 50% thương vụ liên doanh và M&A xuyên biên giới thất bại không phải do lỗi tài chính mà do **xung đột văn hóa quản trị** (phong cách chỉ đạo tập quyền vs trao quyền phẳng, cách góp ý thẳng thắn vs giữ thể diện *Saving Face*).
3. **Rủi ro Tẩy chay Sản phẩm & Khủng hoảng Truyền thông Đa văn hóa:** Quảng cáo, bao bì hoặc tên sản phẩm vô tình chạm vào điều cấm kỵ tôn giáo, sắc tộc, lịch sử hoặc phân biệt giới tính sẽ bùng phát làn sóng tẩy chay xuyên biên giới trên mạng xã hội chỉ trong vài giờ.
4. **Rủi ro Ranh giới Văn hóa Tặng quà vs Hối lộ (**CLO5**):** Ở một số nền văn hóa Á Đông, tặng quà dịp lễ Tết là phép lịch sự xây dựng quan hệ; nhưng dưới góc nhìn luật chống tham nhũng quốc tế (**FCPA Mỹ, UK Bribery Act**) và quy tắc ứng xử tập đoàn đa quốc gia, tặng quà vượt ngưỡng quy định bị coi là hành vi **hối lộ thương mại** gây rủi ro pháp lý nghiêm trọng.

## 2. Năm Biện pháp Phòng ngừa và Giảm thiểu Rủi ro Văn hóa

| Biện pháp Phòng ngừa | Cách thức triển khai thực chiến | Tác động lên Ma trận ($L, C$) |
| --- | --- | --- |
| **1. Đào tạo Năng lực Đa văn hóa (*Cultural Intelligence — CQ*)** | Tổ chức khóa huấn luyện văn hóa kinh doanh, nghi thức giao tiếp và đàm phán cho nhân sự trước khi đi công tác hoặc tiếp đối tác nước ngoài. | Giảm mạnh xác suất sai sót giao tiếp ($L$). |
| **2. Kiểm duyệt Đa tầng (*Localization & Back-Translation*)** | Thuê chuyên gia bản địa (*Native Reviewers*) rà soát tên thương hiệu, bao bì, hợp đồng và kịch bản quảng cáo trước khi công bố. | Ngăn chặn khủng hoảng tẩy chay tốn kém ($C$). |
| **3. Tuyển dụng Nhân sự Bản địa (*HCNs*) & Cố vấn Văn hóa** | Bố trí quản lý địa phương hoặc chuyên gia cầu nối am hiểu cả hai nền văn hóa vào ban dự án liên doanh/xuất khẩu. | Giảm rủi ro xung đột vận hành nội bộ ($L, C$). |
| **4. Ban hành Quy tắc Ứng xử Minh bạch (*Code of Conduct*)** | Quy định rõ hạn mức quà tặng lễ nghĩa hợp pháp, quy trình kê khai xung đột lợi ích và chuẩn đạo đức làm việc đa văn hóa. | Ngăn ngừa rủi ro pháp lý chống hối lộ ($C$). |
| **5. Xây dựng Cơ chế Giải quyết Khác biệt Linh hoạt** | Dùng biên bản ghi nhớ (*Minutes of Meeting*) xác nhận lại bằng văn bản sau mỗi buổi họp trực tiếp để tránh hiểu nhầm giữa văn hóa ngữ cảnh cao và thấp. | Giảm tranh chấp diễn giải hợp đồng ($L$). |

> [!EXAMPLE]
> **Tình huống thực tiễn — Bài học Liên doanh Việt Nam – Nhật Bản về Quản trị Rủi ro Văn hóa:**
> Khi hợp tác với đối tác Nhật Bản, nhiều doanh nghiệp Việt Nam từng gặp căng thẳng vì thói quen "giấu lỗi nhỏ để tự sửa" (vì sợ mất mặt), trong khi văn hóa quản trị Nhật Bản áp dụng nguyên tắc **Ho-Ren-So** (*Hokoku* — Báo cáo sớm, *Renraku* — Liên lạc kịp thời, *Sodan* — Tham vấn ngay khi có dấu hiệu bất thường). Khi doanh nghiệp Việt đào tạo đội ngũ áp dụng kỷ luật *Ho-Ren-So* và lập biên bản họp rõ ràng sau mỗi tuần, rủi ro chậm tiến độ và mất lòng tin đối tác đã giảm hơn 70%.

> [!TIP]
> Để ghi điểm cao phần phân tích rủi ro văn hóa trong bài tập nhóm, hãy kết hợp **Biên bản xác nhận sau họp (*Written Recap*)** cho các thương vụ giữa đối tác Ngữ cảnh Cao và Ngữ cảnh Thấp — giải pháp đơn giản, chi phí gần như bằng 0 nhưng hiệu quả giảm rủi ro cực cao!
> Nguồn: Open Textbook Library, *International Business*; OpenStax *Business Ethics*.

> [!WARNING]
> **Tránh "Định kiến Rập khuôn" (*Cultural Stereotyping*):** Mô hình Hofstede phản ánh giá trị **trung bình ở cấp độ quốc gia**, không có nghĩa là 100% cá nhân ở nước đó đều hành xử giống hệt nhau — hãy dùng khung văn hóa như bản đồ định hướng ban đầu kết hợp quan sát tinh tế từng đối tác cụ thể.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'rsk_i03_vid',
      moduleId: 'rsk_m03',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 3: Kinh doanh Toàn cầu và Quản trị Rủi ro Đa văn hóa',
      summary:
        'Video phân tích tác động của sự khác biệt văn hóa đến giao tiếp, đàm phán, quản trị nhân sự đa quốc gia và cách doanh nghiệp phòng ngừa rủi ro đa văn hóa.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=fRP9pQ7lFn0',
      config: {},
      estimatedMinutes: 9,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'rsk_i03_fc',
      moduleId: 'rsk_m03',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 3: Môi trường Văn hóa & Phòng ngừa Rủi ro (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi: 6 thành tố văn hóa, Mô hình tảng băng, Ethnocentrism, Ho-Ren-So, Cultural Intelligence và Stereotyping.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'rsk_fc03_1',
            front: 'Sáu thành tố cốt lõi của Môi trường Văn hóa',
            back: '1) Ngôn ngữ (lời nói & phi lời nói), 2) Tôn giáo, 3) Giá trị & Thái độ, 4) Phong tục & Tập quán, 5) Yếu tố Vật chất của văn hóa, 6) Thẩm mỹ & Giáo dục.',
            hint: 'Sai sót ở bất kỳ thành tố nào cũng có thể kích hoạt rủi ro kinh doanh.',
          },
          {
            id: 'rsk_fc03_2',
            front: 'Tư duy Vị chủng (Ethnocentrism)',
            back: 'Niềm tin vô thức cho rằng văn hóa, chuẩn mực và cách làm việc của quê hương mình là ưu việt nhất — nguồn gốc hàng đầu gây ra rủi ro văn hóa.',
            hint: 'Cần khắc phục bằng đào tạo Năng lực Đa văn hóa (CQ).',
          },
          {
            id: 'rsk_fc03_3',
            front: 'Năng lực Đa văn hóa (Cultural Intelligence — CQ)',
            back: 'Khả năng thấu hiểu, thích nghi và làm việc hiệu quả trong những bối cảnh văn hóa đa dạng khác biệt với xuất thân của bản thân.',
            hint: 'Kỹ năng sống còn của nhà quản trị rủi ro quốc tế.',
          },
          {
            id: 'rsk_fc03_4',
            front: 'Nguyên tắc Ho-Ren-So (Nhật Bản)',
            back: 'Hokoku (Báo cáo sớm), Renraku (Liên lạc kịp thời) và Sodan (Tham vấn ngay khi có vấn đề) — giúp ngăn chặn rủi ro nhỏ biến thành khủng hoảng trong dự án.',
            hint: 'Đặc biệt quan trọng khi hợp tác với đối tác Nhật Bản.',
          },
          {
            id: 'rsk_fc03_5',
            front: 'Rủi ro ranh giới Quà tặng Văn hóa vs Hối lộ',
            back: 'Tặng quà giá trị cao nhân dịp lễ có thể được xem là phép lịch sự ở một số nơi nhưng lại bị coi là hối lộ thương mại theo FCPA/UK Bribery Act.',
            hint: 'Cần quy định rõ hạn mức minh bạch trong Code of Conduct.',
          },
          {
            id: 'rsk_fc03_6',
            front: 'Định kiến Rập khuôn Văn hóa (Cultural Stereotyping)',
            back: 'Sai lầm khi áp đặt máy móc đặc điểm trung bình của một quốc gia lên mọi cá nhân mà không quan sát thực tế đối tác cụ thể.',
            hint: 'Mô hình văn hóa chỉ là bản đồ tham khảo ban đầu, không phải khuôn đúc cứng nhắc.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'rsk_i03_quiz',
      moduleId: 'rsk_m03',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 3: Môi trường Văn hóa và Các Rủi ro Liên quan (6 câu)',
      summary: 'Kiểm tra hiểu biết về 6 thành tố văn hóa, chiều kích Hofstede, rủi ro đa văn hóa và biện pháp phòng ngừa.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'rsk_q03_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3: Môi trường Văn hóa & Rủi ro',
            content: 'Yếu tố nào sau đây thuộc thành tố "Tôn giáo" có ảnh hưởng trực tiếp đến rủi ro sản phẩm và tài chính khi kinh doanh tại các quốc gia Hồi giáo?',
            options: [
              { id: 'a', text: 'Yêu cầu chứng nhận Halal cho thực phẩm/mỹ phẩm và quy định cấm lãi suất (Riba) trong tài chính Hồi giáo' },
              { id: 'b', text: 'Quy định về điện áp lưới điện 110V hay 220V' },
              { id: 'c', text: 'Tỷ giá hối đoái thả nổi hàng ngày' },
              { id: 'd', text: 'Chi phí cước container đường biển' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Luật Hồi giáo quy định chặt về tiêu chuẩn Halal và cấm thu/trả lãi suất cố định (Riba) trong giao dịch tài chính.',
          },
          {
            id: 'rsk_q03_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3: Môi trường Văn hóa & Rủi ro',
            content: 'Khả năng thấu hiểu, thích nghi và phối hợp làm việc hiệu quả với đối tác đến từ nhiều nền văn hóa khác nhau được gọi là gì?',
            options: [
              { id: 'a', text: 'Năng lực Đa văn hóa (Cultural Intelligence — CQ)' },
              { id: 'b', text: 'Tư duy Vị chủng (Ethnocentrism)' },
              { id: 'c', text: 'Rủi ro Trì trệ (Stagnation Risk)' },
              { id: 'd', text: 'Nguy cơ Đạo đức (Moral Hazard)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Cultural Intelligence (CQ) là năng lực cốt lõi giúp giảm thiểu rủi ro xung đột văn hóa trong môi trường đa quốc gia.',
          },
          {
            id: 'rsk_q03_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Môi trường Văn hóa & Rủi ro',
            content: 'Vì sao việc đối tác từ nền văn hóa Ngữ cảnh Cao (High-Context) gật đầu nói "Yes" trong buổi đàm phán có thể tạo ra rủi ro hiểu lầm nghiêm trọng cho đối tác từ nền văn hóa Ngữ cảnh Thấp (Low-Context)?',
            options: [
              { id: 'a', text: 'Trong văn hóa Ngữ cảnh Cao, "Yes" thường chỉ thể hiện sự lịch sự rằng họ đang lắng nghe, chứ chưa chắc là đồng ý ký kết điều khoản hợp đồng' },
              { id: 'b', text: 'Vì người thuộc văn hóa Ngữ cảnh Cao không biết tiếng Anh' },
              { id: 'c', text: 'Vì luật quốc tế cấm sử dụng từ "Yes" trong phòng họp' },
              { id: 'd', text: 'Vì văn hóa Ngữ cảnh Thấp không bao giờ sử dụng hợp đồng văn bản' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Sự khác biệt cách diễn đạt trực diện (Low-Context) và gián tiếp giữ thể diện (High-Context) là nguồn gốc phổ biến của hiểu lầm đàm phán.',
          },
          {
            id: 'rsk_q03_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Môi trường Văn hóa & Rủi ro',
            content: 'Nguyên tắc Ho-Ren-So (Báo cáo sớm – Liên lạc kịp thời – Tham vấn ngay) trong văn hóa quản trị Nhật Bản giúp giảm thiểu rủi ro nào hiệu quả nhất?',
            options: [
              { id: 'a', text: 'Rủi ro che giấu sai sót nhỏ kéo dài đến khi bùng phát thành sự cố chậm tiến độ hoặc hỏng lô hàng lớn' },
              { id: 'b', text: 'Rủi ro động đất tự nhiên' },
              { id: 'c', text: 'Rủi ro tăng thuế suất nhập khẩu' },
              { id: 'd', text: 'Rủi ro biến động giá dầu thế giới' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Ho-Ren-So khuyến khích minh bạch thông tin sớm để cả nhóm cùng xử lý vấn đề ngay khi còn nhỏ.',
          },
          {
            id: 'rsk_q03_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3: Môi trường Văn hóa & Rủi ro',
            content: 'Một doanh nghiệp Việt Nam chuẩn bị ra mắt dòng bánh kẹo xuất khẩu sang thị trường Trung Đông và châu Âu. Biện pháp phòng ngừa rủi ro văn hóa nào nên được triển khai TRƯỚC KHI in ấn hàng loạt bao bì?',
            options: [
              { id: 'a', text: 'Thuê chuyên gia bản địa thẩm định tên thương hiệu, màu sắc, biểu tượng, chứng nhận Halal và thực hiện dịch ngược (Back-Translation) toàn bộ nhãn mác' },
              { id: 'b', text: 'Dùng công cụ dịch tự động miễn phí rồi in ngay 1 triệu hộp để tiết kiệm thời gian' },
              { id: 'c', text: 'Giữ nguyên toàn bộ hình ảnh và tiếng lóng Việt Nam vì tin rằng văn hóa nào cũng giống nhau' },
              { id: 'd', text: 'Chỉ kiểm tra sau khi khách hàng nước ngoài lên tiếng tẩy chay' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Kiểm duyệt bản địa hóa và dịch ngược trước khi sản xuất hàng loạt giúp ngăn chặn rủi ro thu hồi bao bì và khủng hoảng tẩy chay tốn kém.',
          },
          {
            id: 'rsk_q03_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3: Môi trường Văn hóa & Rủi ro',
            content: 'Nhân viên kinh doanh của công ty dự định tặng một chiếc đồng hồ đắt tiền cho giám đốc thu mua của một tập đoàn Mỹ nhân dịp ký hợp đồng mới để thể hiện sự hiếu khách. Chuyên viên quản trị rủi ro nên khuyến nghị thế nào?',
            options: [
              { id: 'a', text: 'Ngăn chặn ngay vì quà tặng giá trị cao vi phạm quy tắc ứng xử chống hối lộ (FCPA / Code of Conduct) và có thể làm hủy hợp đồng, ảnh hưởng uy tín doanh nghiệp' },
              { id: 'b', text: 'Khuyến khích tặng thêm tiền mặt để chắc chắn thắng thầu' },
              { id: 'c', text: 'Ghi hóa đơn thành chi phí văn phòng phẩm để che giấu kế toán' },
              { id: 'd', text: 'Không cần quan tâm vì văn hóa tặng quà luôn được chấp nhận ở mọi nước' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Cần phân định rạch ròi giữa quà lưu niệm lễ nghĩa giá trị nhỏ hợp lệ với hành vi tặng quà đắt tiền bị coi là hối lộ thương mại theo chuẩn đạo đức và pháp luật quốc tế.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 4: MÔI TRƯỜNG PHÁP LÝ, CHÍNH TRỊ, KINH TẾ VÀ CÁC RỦI RO (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'rsk_i04_art1',
      moduleId: 'rsk_m04',
      itemType: 'ARTICLE',
      title: 'Bài 4.1: Môi trường Pháp lý, Hệ thống Chính trị & Biện pháp Phòng ngừa Rủi ro Chính trị – Pháp lý',
      summary:
        'Ba hệ thống luật pháp chính (Common Law, Civil Law, Theocratic Law), tác động của pháp luật lên hoạt động doanh nghiệp, phân loại rủi ro chính trị vĩ mô/vi mô và các biện pháp phòng ngừa.',
      contentText: `## 1. Môi trường Pháp lý & Các Rủi ro Liên quan đến Hoạt động Doanh nghiệp

Mọi quyết định kinh doanh từ thành lập công ty, ký kết hợp đồng, tuyển dụng nhân sự đến xuất khẩu hàng hóa đều chịu sự ràng buộc của khung pháp lý sở tại và công ước quốc tế. Doanh nghiệp bước ra thế giới cần phân biệt **3 hệ thống pháp luật chính**:
1. **Thông luật (*Common Law* — Mỹ, Anh, Úc, Singapore):** Hình thành dựa trên truyền thống, **án lệ (*Precedents*)** và tập quán tư pháp. Hợp đồng trong hệ thống *Common Law* thường rất dài và chi tiết vì tòa án giải thích chặt chẽ dựa trên câu chữ hai bên đã thỏa thuận.
2. **Dân luật (*Civil Law* — Pháp, Đức, Nhật Bản, Việt Nam):** Dựa trên hệ thống **bộ luật thành văn** được pháp điển hóa chi tiết. Hợp đồng thường ngắn gọn hơn vì nhiều quyền và nghĩa vụ mặc định đã được quy định sẵn trong Bộ luật Dân sự/Thương mại.
3. **Luật Thần quyền (*Theocratic Law* — Luật Hồi giáo Sharia tại một số nước Trung Đông):** Bắt nguồn từ giáo lý tôn giáo, điều chỉnh sâu đến hợp đồng tài chính (cấm lãi suất cố định) và đạo đức kinh doanh.

### Các Nhóm Rủi ro Pháp lý Doanh nghiệp Trọng yếu:
- **Rủi ro Hợp đồng & Giải quyết Tranh chấp:** Chọn nhầm luật áp dụng hoặc thiếu điều khoản trọng tài thương mại quốc tế (ICC, SIAC, VIAC) khiến bản án không thể thi hành tại nước của đối tác.
- **Rủi ro Trách nhiệm Sản phẩm (*Product Liability*):** Tại Mỹ và EU, luật bảo vệ người tiêu dùng cực kỳ nghiêm ngặt — một sản phẩm gây hại sức khỏe có thể dẫn tới án kiện tập thể (*Class Action Lawsuit*) với mức bồi thường hàng chục triệu USD.
- **Rủi ro Sở hữu Trí tuệ & Dữ liệu Cá nhân:** Bị sao chép công nghệ, mất nhãn hiệu (*Trademark Squatting*) hoặc bị phạt nặng do vi phạm luật bảo vệ dữ liệu (như **GDPR** của EU với mức phạt lên tới 4% doanh thu toàn cầu).
- **Rủi ro Tuân thủ Chống cạnh tranh & Thuế quan:** Vô tình vi phạm luật chống độc quyền, quy tắc xuất xứ FTA hoặc bị điều tra phòng vệ thương mại.

## 2. Môi trường Chính trị & Quản trị Rủi ro Chính trị (*Political Risk*)

**Rủi ro Chính trị (*Political Risk*)** là khả năng các quyết định của chính phủ, thay đổi thể chế, xung đột địa chính trị hoặc bất ổn xã hội làm gián đoạn hoạt động, giảm giá trị tài sản hoặc hạn chế khả năng chuyển lợi nhuận của doanh nghiệp.

Rủi ro chính trị được chia làm 2 cấp độ:
- **Rủi ro Chính trị Vĩ mô (*Macro Political Risk*):** Tác động đồng loạt lên **tất cả** doanh nghiệp nước ngoài tại một quốc gia (chiến tranh, đảo chính, cấm vận thương mại, bạo loạn, kiểm soát ngoại hối toàn quốc không cho chuyển lợi nhuận về nước).
- **Rủi ro Chính trị Vi mô (*Micro Political Risk*):** Chỉ nhắm vào **một ngành cụ thể hoặc một doanh nghiệp cụ thể** (quốc hữu hóa/tịch thu tài sản ngành khai khoáng/năng lượng, áp thuế đặc biệt cho một mặt hàng, thu hồi giấy phép đột ngột hoặc yêu cầu tỷ lệ nội địa hóa bắt buộc).

### Bốn Biện pháp Phòng ngừa Rủi ro Chính trị Thực chiến:
1. **Bảo hiểm Rủi ro Chính trị (*Political Risk Insurance — PRI*):** Mua bảo hiểm từ các tổ chức uy tín như **MIGA** (thuộc Nhóm Ngân hàng Thế giới — World Bank) hoặc các công ty bảo hiểm tín dụng xuất khẩu (ECA) để được bồi thường nếu xảy ra tịch thu tài sản, chiến tranh hay cấm chuyển ngoại tệ.
2. **Chiến lược Bản địa hóa & Liên doanh (*Local Partnering / JV*):** Hợp tác góp vốn với đối tác bản địa uy tín, sử dụng nhân sự và nhà cung cấp địa phương để gắn chặt lợi ích doanh nghiệp với sự phát triển kinh tế – xã hội nước sở tại.
3. **Đa dạng hóa Địa lý Chuỗi cung ứng (*China + 1 / Friend-shoring*):** Không đặt toàn bộ nhà máy hoặc phụ thuộc 100% nguồn nguyên liệu vào một quốc gia duy nhất có rủi ro địa chính trị cao.
4. **Kiểm soát Tài sản Lõi & Chuẩn hóa Điều khoản Bất khả kháng (*Force Majeure*):** Giữ công nghệ lõi ở trụ sở an toàn, tài trợ một phần dự án bằng vốn vay ngân hàng địa phương và soạn chặt điều khoản *Force Majeure* trong mọi hợp đồng dài hạn.

> [!EXAMPLE]
> **Tình huống thực tiễn — Bảo hiểm Rủi ro Chính trị MIGA & Chiến lược Chuỗi cung ứng Đa điểm:**
> Trước biến động địa chính trị toàn cầu và đứt gãy tuyến vận tải Biển Đỏ giai đoạn 2023–2024, nhiều tập đoàn sản xuất điện tử và dệt may đã đồng thời áp dụng hai biện pháp: (1) dịch chuyển một phần dây chuyền sang Việt Nam, Ấn Độ và Mexico (**Đa dạng hóa địa lý**) để giảm rủi ro tập trung; (2) mua **Bảo hiểm Rủi ro Chính trị của MIGA** cho các dự án đầu tư hạ tầng và năng lượng dài hạn tại các thị trường mới nổi.

> [!TIP]
> Khi đo lường **Rủi ro Chính trị ($L, C$)** cho một quốc gia trong báo cáo nhóm (**CLO3**), hãy tham khảo các chỉ số định lượng công khai như **Chỉ số Quản trị Toàn cầu của Ngân hàng Thế giới (WGI)** hoặc xếp hạng rủi ro quốc gia của **OECD / Coface** thay vì chỉ nhận xét cảm tính!
> Nguồn: Open Textbook Library, *International Business*; Paul Hopkin & Clive Thompson (2022), *Fundamentals of Risk Management*.

> [!WARNING]
> **Không bao giờ phó mặc điều khoản "Giải quyết tranh chấp" ở cuối hợp đồng:** Nhiều doanh nghiệp Việt Nam chỉ đọc kỹ giá và số lượng mà bỏ qua điều khoản luật áp dụng và trọng tài — đến khi xảy ra tranh chấp mới phát hiện phải sang tòa án ở một quốc gia xa lạ với chi phí luật sư đắt hơn cả giá trị lô hàng!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'rsk_i04_art2',
      moduleId: 'rsk_m04',
      itemType: 'ARTICLE',
      title: 'Bài 4.2: Môi trường Kinh tế Toàn cầu & Quản trị Rủi ro Kinh tế Vĩ mô (Tỷ giá, Lạm phát, Lãi suất)',
      summary:
        'Các hệ thống kinh tế trên thế giới, xu hướng kinh tế toàn cầu, phân tích định lượng rủi ro tỷ giá hối đoái (Transaction/Translation/Economic Exposure), lạm phát – lãi suất và công cụ phòng ngừa tài chính.',
      contentText: `## 1. Các Hệ thống Kinh tế & Xu hướng Kinh tế Toàn cầu

Môi trường kinh tế định hình sức mua, chi phí vốn và độ ổn định dòng tiền của mọi doanh nghiệp. Trên thế giới tồn tại 3 mô hình hệ thống kinh tế cơ bản:
- **Kinh tế Thị trường (*Market Economy*):** Nguồn lực phân bổ chủ yếu theo quy luật cung – cầu và giá cả tự do; sở hữu tư nhân giữ vai trò chủ đạo.
- **Kinh tế Kế hoạch hóa Tập trung (*Command Economy*):** Nhà nước quyết định kế hoạch sản xuất, giá cả và phân phối nguồn lực.
- **Kinh tế Hỗn hợp (*Mixed Economy*):** Kết hợp cơ chế thị trường năng động với sự điều tiết vĩ mô, an sinh xã hội và định hướng của Nhà nước (mô hình phổ biến nhất hiện nay, trong đó có kinh tế thị trường định hướng XHCN tại Việt Nam).

Trong thập niên 2020, doanh nghiệp đối mặt với **4 xu hướng kinh tế vĩ mô giàu biến động**: (1) Lạm phát toàn cầu và chu kỳ thắt chặt – nới lỏng lãi suất của các ngân hàng trung ương lớn (Fed, ECB); (2) Phân mảnh thương mại và xu hướng bảo hộ thuế quan; (3) Biến động tỷ giá mạnh giữa USD, EUR, JPY và đồng tiền các nước mới nổi; (4) Chuyển dịch xanh (*Net Zero*, thuế carbon biên giới CBAM) làm thay đổi cấu trúc chi phí sản xuất.

## 2. Ba Nhóm Rủi ro Kinh tế Vĩ mô Trọng yếu & Cách Đo lường

### A. Rủi ro Tỷ giá Hối đoái (*Foreign Exchange Risk*)
Chia thành 3 dạng tác động trực tiếp đến doanh nghiệp:
1. **Rủi ro Giao dịch (*Transaction Exposure*):** Biến động tỷ giá giữa ngày ký hợp đồng xuất/nhập khẩu và ngày thanh toán thực tế làm thay đổi giá trị dòng tiền quy đổi về VND.
2. **Rủi ro Quy đổi (*Translation Exposure*):** Biến động tỷ giá làm thay đổi giá trị sổ sách tài sản/nợ phải trả khi hợp nhất báo cáo tài chính từ công ty con ở nước ngoài về công ty mẹ.
3. **Rủi ro Kinh tế (*Economic / Operating Exposure*):** Biến động tỷ giá dài hạn làm thay đổi sức cạnh tranh về giá của doanh nghiệp so với đối thủ quốc tế (ví dụ: đồng Yên Nhật mất giá mạnh khiến hàng xuất khẩu Việt Nam sang Nhật đắt hơn tương đối).

**Công thức đo lường Lãi/Lỗ Tỷ giá Giao dịch:**
Giả sử doanh nghiệp xuất khẩu lô hàng trị giá $V$ (USD) với kỳ hạn thanh toán 90 ngày; tỷ giá giao ngay lúc ký hợp đồng là $S_0$ (VND/USD) và tỷ giá thực tế ngày nhận tiền là $S_1$:

$$\\Delta \\text{VND} = V \\times (S_1 - S_0)$$

Nếu $V = 500.000\\text{ USD}$, $S_0 = 25.000\\text{ VND/USD}$ và sau 90 ngày USD giảm còn $S_1 = 24.400\\text{ VND/USD}$, doanh nghiệp lập tức bị lỗ tỷ giá giao dịch:
$$\\Delta \\text{VND} = 500.000 \\times (24.400 - 25.000) = -300.000.000\\text{ VND}$$

### B. Rủi ro Lạm phát & Biến động Giá Hàng hóa Nguyên liệu (*Inflation & Commodity Risk*)
Lạm phát tăng vọt làm tăng chi phí nguyên vật liệu, năng lượng, nhân công đồng thời bào mòn sức mua của người tiêu dùng. Doanh nghiệp ký hợp đồng bán giá cố định dài hạn nhưng không khóa giá nguyên liệu đầu vào sẽ rơi vào cảnh "càng bán càng lỗ".

### C. Rủi ro Lãi suất (*Interest Rate Risk*)
Khi lãi suất thị trường tăng cao, doanh nghiệp có đòn bẩy nợ vay biến đổi (*Floating-rate Debt*) lớn sẽ chịu áp lực chi phí lãi vay nặng nề, làm giảm lợi nhuận ròng và gia tăng nguy cơ mất khả năng thanh toán (*Liquidity Risk*).

## 3. Công cụ Phòng ngừa Rủi ro Kinh tế Vĩ mô (*Hedging & Operational Mitigation*)

| Rủi ro Kinh tế | Công cụ Tài chính (*Financial Hedging*) | Biện pháp Vận hành (*Operational Hedging*) |
| --- | --- | --- |
| **Rủi ro Tỷ giá** | Hợp đồng kỳ hạn (*FX Forward*), Quyền chọn tiền tệ (*FX Options*), Hoán đổi (*Currency Swap*). | **Phòng ngừa tự nhiên (*Natural Hedging*):** Khớp dòng thu ngoại tệ xuất khẩu với dòng chi nhập khẩu nguyên liệu hoặc vay vốn bằng cùng một đồng tiền. |
| **Rủi ro Lạm phát / Giá nguyên liệu** | Hợp đồng tương lai hàng hóa (*Commodity Futures*) đối với cà phê, cao su, dầu, thép. | Ký điều khoản **Điều chỉnh giá theo chỉ số nguyên liệu (*Price Escalation Clause*)** trong hợp đồng dài hạn. |
| **Rủi ro Lãi suất** | Hợp đồng Hoán đổi Lãi suất (*Interest Rate Swap — IRS*) chuyển lãi thả nổi sang cố định. | Kiểm soát tỷ lệ Nợ/Vốn chủ sở hữu an toàn, cân đối kỳ hạn vay phù hợp vòng đời tài sản. |

> [!EXAMPLE]
> **Tình huống thực tiễn — Doanh nghiệp Xuất khẩu Việt Nam dùng FX Forward & Natural Hedging:**
> Một doanh nghiệp dệt may xuất khẩu sang Mỹ thu về 10 triệu USD/năm đồng thời nhập khẩu vải và phụ liệu khoảng 4 triệu USD/năm. Phần 4 triệu USD được bù trừ trực tiếp nhờ **Phòng ngừa tự nhiên (*Natural Hedging*)**; phần chênh lệch ròng 6 triệu USD còn lại, giám đốc tài chính ký **Hợp đồng bán ngoại tệ kỳ hạn (*FX Forward*)** với ngân hàng thương mại để cố định trước tỷ giá quy đổi về VND, bảo vệ trọn vẹn biên lợi nhuận kế hoạch.

> [!TIP]
> Nhớ phân biệt **Hợp đồng Kỳ hạn (*Forward*)** — bắt buộc hai bên thực hiện đúng tỷ giá đã khóa (không mất phí quyền chọn nhưng bỏ lỡ cơ hội nếu tỷ giá biến động có lợi) — và **Hợp đồng Quyền chọn (*Option*)** — cho doanh nghiệp quyền (chứ không bắt buộc) thực hiện giao dịch nếu bất lợi, đổi lại phải trả một khoản phí quyền chọn (*Option Premium*) ban đầu!
> Nguồn: David L. Olson & Desheng Dash Wu (2020), *Enterprise Risk Management Models*; WTO Economic Research.

> [!WARNING]
> **Cấm biến Phòng ngừa (*Hedging*) thành Đầu cơ (*Speculation*):** Doanh nghiệp sản xuất – thương mại chỉ được sử dụng công cụ phái sinh tương ứng với dòng tiền hàng hóa thực tế của mình; việc mua bán phái sinh vượt quá quy mô kinh doanh để kiếm lời chênh lệch tỷ giá là hành vi đầu cơ cực kỳ nguy hiểm có thể làm phá sản công ty.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'rsk_i04_vid',
      moduleId: 'rsk_m04',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 4: Giải mã Rủi ro Chính trị & Cách Giảm thiểu Rủi ro Quốc gia',
      summary:
        'Video từ GlobalHub giải thích rõ các loại hình rủi ro chính trị vĩ mô – vi mô trong kinh doanh quốc tế và các chiến lược thực tế giúp doanh nghiệp phòng ngừa tổn thất.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=QXMZ3wWRiyo',
      config: {},
      estimatedMinutes: 8,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'rsk_i04_fc',
      moduleId: 'rsk_m04',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 4: Rủi ro Pháp lý, Chính trị & Kinh tế Vĩ mô (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi: Common vs Civil Law, Macro vs Micro Political Risk, MIGA, Transaction Exposure, FX Forward và Natural Hedging.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'rsk_fc04_1',
            front: 'Thông luật (Common Law) vs Dân luật (Civil Law)',
            back: 'Common Law (Mỹ, Anh, Singapore) dựa trên án lệ và hợp đồng rất chi tiết; Civil Law (Pháp, Đức, Nhật, Việt Nam) dựa trên bộ luật thành văn pháp điển hóa.',
            hint: 'Quyết định trực tiếp cách soạn thảo và diễn giải hợp đồng thương mại.',
          },
          {
            id: 'rsk_fc04_2',
            front: 'Rủi ro Chính trị Vĩ mô (Macro) vs Vi mô (Micro)',
            back: 'Vĩ mô tác động đồng loạt lên mọi doanh nghiệp nước ngoài (chiến tranh, đảo chính, cấm chuyển ngoại tệ); Vi mô chỉ nhắm vào một ngành hoặc doanh nghiệp cụ thể (quốc hữu hóa, thu hồi giấy phép).',
            hint: 'Có thể chuyển giao qua Bảo hiểm Rủi ro Chính trị (PRI — MIGA).',
          },
          {
            id: 'rsk_fc04_3',
            front: 'Rủi ro Giao dịch Tỷ giá (Transaction Exposure)',
            back: 'Rủi ro biến động tỷ giá hối đoái trong khoảng thời gian từ lúc ký kết hợp đồng đến lúc thanh toán thực tế làm thay đổi giá trị dòng tiền quy đổi về nội tệ.',
            hint: 'Công thức lãi/lỗ quy đổi: ΔVND = V × (S1 − S0).',
          },
          {
            id: 'rsk_fc04_4',
            front: 'Hợp đồng Kỳ hạn Ngoại tệ (FX Forward)',
            back: 'Thỏa thuận khóa trước một tỷ giá cố định với ngân hàng cho giao dịch mua/bán ngoại tệ diễn ra vào một ngày xác định trong tương lai nhằm loại bỏ rủi ro tỷ giá.',
            hint: 'Bắt buộc thực hiện vào ngày đáo hạn, khác với Quyền chọn (Option).',
          },
          {
            id: 'rsk_fc04_5',
            front: 'Phòng ngừa Tự nhiên (Natural Hedging)',
            back: 'Biện pháp vận hành khớp trực tiếp dòng thu ngoại tệ (xuất khẩu) với dòng chi ngoại tệ (nhập khẩu nguyên liệu hoặc trả nợ vay) bằng cùng một đồng tiền.',
            hint: 'Giảm rủi ro tỷ giá mà không tốn phí giao dịch phái sinh.',
          },
          {
            id: 'rsk_fc04_6',
            front: 'Bảo hiểm Rủi ro Chính trị (PRI — MIGA)',
            back: 'Cơ chế bảo hiểm (như tổ chức MIGA thuộc Ngân hàng Thế giới) bảo vệ nhà đầu tư nước ngoài trước rủi ro tịch thu tài sản, chiến tranh, bạo loạn và hạn chế chuyển đổi ngoại tệ.',
            hint: 'Công cụ chuyển giao rủi ro chính trị hàng đầu cho dự án FDI dài hạn.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'rsk_i04_quiz',
      moduleId: 'rsk_m04',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 4: Môi trường Pháp lý, Chính trị & Kinh tế (6 câu)',
      summary: 'Kiểm tra hiểu biết về 3 hệ thống luật, rủi ro chính trị vĩ mô/vi mô, đo lường rủi ro tỷ giá và các công cụ phòng ngừa.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'rsk_q04_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4: Rủi ro Pháp lý, Chính trị & Kinh tế',
            content: 'Sự kiện chính phủ nước sở tại đột ngột ban hành lệnh quốc hữu hóa riêng các doanh nghiệp khai thác khoáng sản nước ngoài (trong khi các ngành khác vẫn hoạt động bình thường) thuộc loại rủi ro nào?',
            options: [
              { id: 'a', text: 'Rủi ro Chính trị Vi mô (Micro Political Risk)' },
              { id: 'b', text: 'Rủi ro Chính trị Vĩ mô (Macro Political Risk)' },
              { id: 'c', text: 'Rủi ro Văn hóa Ngôn ngữ' },
              { id: 'd', text: 'Rủi ro Thiên tai thuần túy' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Rủi ro chính trị vi mô chỉ nhắm vào một ngành nghề hoặc một nhóm doanh nghiệp cụ thể thay vì toàn bộ nền kinh tế.',
          },
          {
            id: 'rsk_q04_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4: Rủi ro Pháp lý, Chính trị & Kinh tế',
            content: 'Tổ chức nào thuộc Nhóm Ngân hàng Thế giới (World Bank) chuyên cung cấp Bảo hiểm Rủi ro Chính trị (PRI) cho các dự án đầu tư xuyên biên giới?',
            options: [
              { id: 'a', text: 'MIGA (Cơ quan Bảo lãnh Đầu tư Đa phương)' },
              { id: 'b', text: 'WHO (Tổ chức Y tế Thế giới)' },
              { id: 'c', text: 'UNESCO' },
              { id: 'd', text: 'FIFA' },
            ],
            correctOptionIds: ['a'],
            explanation: 'MIGA (Multilateral Investment Guarantee Agency) chuyên cung cấp bảo hiểm rủi ro chính trị trước nguy cơ tịch thu tài sản, chiến tranh và hạn chế chuyển ngoại tệ.',
          },
          {
            id: 'rsk_q04_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4: Rủi ro Pháp lý, Chính trị & Kinh tế',
            content: 'Tại sao hợp đồng thương mại ký kết với đối tác tại Mỹ hoặc Anh (hệ thống Thông luật — Common Law) thường phải soạn thảo rất dài và chi tiết mọi tình huống phát sinh?',
            options: [
              { id: 'a', text: 'Vì hệ thống Thông luật dựa trên án lệ và tòa án sẽ phán quyết chặt chẽ theo đúng từng điều khoản hai bên đã ghi nhận trong hợp đồng' },
              { id: 'b', text: 'Vì các nước Thông luật không có tòa án thương mại' },
              { id: 'c', text: 'Vì luật pháp Mỹ cấm sử dụng trọng tài thương mại' },
              { id: 'd', text: 'Vì tiếng Anh không thể viết câu ngắn gọn' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Khác với Dân luật có sẵn bộ luật thành văn điều chỉnh mặc định, Thông luật đòi hỏi hợp đồng phải quy định rất rõ mọi tình huống dự phòng.',
          },
          {
            id: 'rsk_q04_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4: Rủi ro Pháp lý, Chính trị & Kinh tế',
            content: 'Điểm khác biệt cốt lõi giữa Hợp đồng Quyền chọn Ngoại tệ (FX Option) và Hợp đồng Kỳ hạn Ngoại tệ (FX Forward) là gì?',
            options: [
              { id: 'a', text: 'FX Option cho doanh nghiệp quyền (không bắt buộc) thực hiện nếu tỷ giá bất lợi đổi lấy phí quyền chọn, còn FX Forward bắt buộc thực hiện ở tỷ giá đã khóa' },
              { id: 'b', text: 'FX Option hoàn toàn miễn phí ban đầu còn FX Forward rất đắt' },
              { id: 'c', text: 'FX Forward chỉ áp dụng cho đồng EUR, không dùng cho USD' },
              { id: 'd', text: 'Hai công cụ hoàn toàn giống hệt nhau về quyền và nghĩa vụ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Option linh hoạt hơn vì cho phép bỏ quyền khi tỷ giá thị trường diễn biến có lợi hơn, nhưng doanh nghiệp phải trả trước khoản phí quyền chọn (Premium).',
          },
          {
            id: 'rsk_q04_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4: Rủi ro Pháp lý, Chính trị & Kinh tế',
            content: 'Một công ty Việt Nam ký hợp đồng nhập khẩu máy móc trị giá 200.000 USD thanh toán sau 60 ngày. Lúc ký hợp đồng tỷ giá là 24.800 VND/USD; đến ngày thanh toán tỷ giá tăng lên 25.400 VND/USD. Nếu không phòng ngừa tỷ giá, công ty phải chi thêm bao nhiêu tiền VND?',
            options: [
              { id: 'a', text: 'Chi thêm 120 triệu VND (lỗ tỷ giá giao dịch 120 triệu VND)' },
              { id: 'b', text: 'Tiết kiệm được 120 triệu VND' },
              { id: 'c', text: 'Chi thêm 60 triệu VND' },
              { id: 'd', text: 'Không bị ảnh hưởng gì vì giao dịch tính bằng USD' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Người nhập khẩu phải mua USD để trả nợ; tỷ giá tăng 600 VND/USD nên chi phí tăng thêm = 200.000 × (25.400 − 24.800) = 120.000.000 VND.',
          },
          {
            id: 'rsk_q04_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4: Rủi ro Pháp lý, Chính trị & Kinh tế',
            content: 'Một doanh nghiệp thủy sản thu 8 triệu USD/năm từ xuất khẩu sang Mỹ và cần chi 3 triệu USD/năm để nhập khẩu thức ăn, phụ gia bằng USD. Cách phối hợp phòng ngừa tỷ giá tối ưu chi phí nhất là gì?',
            options: [
              { id: 'a', text: 'Dùng Phòng ngừa Tự nhiên (Natural Hedging) bù trừ trực tiếp 3 triệu USD thu – chi, và ký FX Forward/Option phòng ngừa cho phần chênh lệch ròng 5 triệu USD còn lại' },
              { id: 'b', text: 'Đổi toàn bộ 8 triệu USD về VND rồi lại mua 3 triệu USD từ ngân hàng để trả tiền nhập khẩu' },
              { id: 'c', text: 'Mua hợp đồng phái sinh đầu cơ trị giá 50 triệu USD để kiếm thêm lợi nhuận' },
              { id: 'd', text: 'Ngừng xuất khẩu sang Mỹ để tránh hoàn toàn đồng USD' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Natural Hedging giúp triệt tiêu rủi ro và tiết kiệm chênh lệch tỷ giá mua–bán cho 3 triệu USD khớp dòng tiền, chỉ cần phòng ngừa tài chính cho phần ròng 5 triệu USD.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 5: RỦI RO TRONG KINH DOANH XUẤT NHẬP KHẨU (6 items — gồm TT 20%)
    // =========================================================================
    {
      ...baseItem,
      id: 'rsk_i05_art1',
      moduleId: 'rsk_m05',
      itemType: 'ARTICLE',
      title: 'Bài 5.1: Tình huống Giao dịch Nhập khẩu Gặp Rủi ro & Rủi ro Đàm phán – Soạn thảo Hợp đồng Ngoại thương',
      summary:
        'Giải phẫu tình huống giao dịch nhập khẩu điển hình gặp rủi ro, nhận diện rủi ro lừa đảo thương mại trong đàm phán đối tác và 5 điểm mù rủi ro chết người khi soạn thảo – ký kết hợp đồng ngoại thương.',
      contentText: `## 1. Giải phẫu Tình huống Giao dịch Nhập khẩu Gặp Rủi ro Điển hình

Kinh doanh xuất nhập khẩu (XNK) là lĩnh vực có **mật độ rủi ro cao nhất** vì giao dịch diễn ra giữa hai chủ thể xa cách về địa lý, khác biệt pháp luật, vận chuyển đường dài và thanh toán qua nhiều ngân hàng trung gian.

Hãy xét một tình huống kinh điển thường gặp tại doanh nghiệp Việt Nam:
> **Tình huống:** Công ty nhập khẩu A (Việt Nam) tìm thấy nhà cung cấp nguyên liệu B trên sàn B2B quốc tế chào giá rẻ hơn thị trường 15%. Hai bên đàm phán vội qua email, ký hợp đồng điều kiện **CIF Hải Phòng** nhưng không quy định rõ điều kiện bảo hiểm (chỉ ghi chung chung "Insurance covered by Seller"), không chỉ định đơn vị giám định độc lập tại cảng xếp (SGS/Vinacontrol) và đồng ý thanh toán **100% T/T trả trước** (*Advance Payment*). Kết quả: khi container mở ra tại cảng Hải Phòng, hàng bên trong bị ẩm mốc nặng và sai hoàn toàn thông số kỹ thuật — nhưng tiền đã chuyển đi, nhà cung cấp cắt liên lạc, còn công ty bảo hiểm từ chối bồi thường vì người bán chỉ mua bảo hiểm điều kiện tối thiểu **ICC (C)** không bảo hiểm rủi ro ẩm mốc!

Từ tình huống trên, có thể thấy rủi ro XNK không xảy ra ngẫu nhiên mà tích tụ qua từng giai đoạn: **Đàm phán → Soạn thảo & Ký kết → Tổ chức thực hiện hợp đồng**.

## 2. Rủi ro trong Giai đoạn Đàm phán Hợp đồng Ngoại thương

1. **Rủi ro Lừa đảo & Đối tác "Ma" (*Counterparty Fraud*):** Kẻ gian lập website giả mạo công ty uy tín, chào giá thấp bất thường để lừa nhận tiền cọc T/T hoặc chiếm đoạt bộ chứng từ gốc.
2. **Rủi ro Mạo danh Email (*Business Email Compromise — BEC*):** Tin tặc xâm nhập email của một trong hai bên, giả mạo thư thông báo *"thay đổi tài khoản ngân hàng nhận tiền"* ngay sát ngày thanh toán khiến người mua chuyển nhầm hàng trăm nghìn USD cho kẻ lừa đảo.
3. **Rủi ro Thiếu Thẩm quyền Ký kết (*Lack of Authority*):** Người trực tiếp đàm phán và ký hợp đồng không phải đại diện theo pháp luật hoặc không có giấy ủy quyền hợp lệ, dẫn đến hợp đồng bị tuyên vô hiệu khi có tranh chấp.
4. **Rủi ro Bất cân xứng Thông tin Giá & Chi phí Logistics:** Chào giá cố định khi chưa tính đủ biến động cước tàu biển, phụ phí mùa cao điểm (PSS) hoặc thuế phòng vệ thương mại.

## 3. Rủi ro trong Giai đoạn Soạn thảo và Ký kết Hợp đồng Ngoại thương

Năm điều khoản "tử huyệt" bắt buộc phải kiểm soát chặt trước khi đặt bút ký (**CLO1, CLO3**):
- **Điều khoản Tên hàng & Quy cách Chất lượng:** Mô tả chung chung (ví dụ: *"Hạt điều loại 1"*) mà không gắn tiêu chuẩn định lượng cụ thể (độ ẩm ≤ 5%, tỷ lệ vỡ ≤ 3%, mã tiêu chuẩn AFI/TCVN) sẽ không có căn cứ pháp lý để khiếu nại khi hàng kém chất lượng.
- **Điều khoản Incoterms 2020:** Nhầm lẫn điểm chuyển giao rủi ro (ví dụ: người mua nhập theo giá **CIF** lầm tưởng người bán chịu rủi ro tới cảng đích, nhưng thực tế theo Incoterms 2020, rủi ro đã chuyển sang người mua ngay khi hàng **xếp lên tàu tại cảng đi**!).
- **Điều khoản Thanh toán Quốc tế:** Chọn phương thức thanh toán bất lợi — với người xuất khẩu, *Open Account* (ghi sổ trả sau) có rủi ro không thu được tiền cao nhất; với người nhập khẩu, *T/T trả trước 100%* có rủi ro mất tiền trắng cao nhất.
- **Điều khoản Bất khả kháng (*Force Majeure*):** Không liệt kê rõ phạm vi sự kiện (chiến tranh, phong tỏa cảng, dịch bệnh, cấm xuất khẩu), thời hạn thông báo và chứng từ xác nhận hợp lệ (VCCI/Phòng Thương mại).
- **Điều khoản Luật áp dụng & Trọng tài:** Thiếu thỏa thuận chọn cơ quan trọng tài uy tín (VIAC, SIAC, ICC) làm kéo dài tranh chấp nhiều năm.

> [!EXAMPLE]
> **Tình huống thực tiễn — Vụ lừa đảo 100 Container Hạt điều Việt Nam xuất sang Ý (2022):**
> Trong vụ việc chấn động ngành nông sản Việt Nam năm 2022, các doanh nghiệp xuất khẩu đồng ý thanh toán theo phương thức **Nhờ thu kèm chứng từ (D/P — Documents against Payment)** thông qua ngân hàng trung gian do bên mua chỉ định mà không thẩm định kỹ đối tác. Kẻ gian đã đánh cắp bộ vận đơn gốc (*Original Bill of Lading*) tại ngân hàng để lấy hàng ở cảng Ý mà không trả tiền — bài học xương máu về rủi ro chọn sai phương thức thanh toán và lỏng lẻo thẩm định đối tác!

> [!TIP]
> **Quy tắc 3 Kiểm tra Vàng chống Lừa đảo BEC & Đối tác Ma:** (1) Luôn tra cứu pháp nhân đối tác qua Thương vụ Việt Nam tại nước ngoài hoặc báo cáo tín dụng *Dun & Bradstreet*; (2) Không bao giờ chấp nhận thay đổi số tài khoản ngân hàng chỉ qua email — bắt buộc **gọi điện thoại/video xác nhận trực tiếp** qua số đã lưu ban đầu; (3) Với đối tác mới, ưu tiên dùng **Thư tín dụng không hủy ngang (*Irrevocable L/C*)** tại ngân hàng hạng nhất.
> Nguồn: ICC Incoterms 2020 & UCP 600; WTO Trade Finance Guide.

> [!WARNING]
> **Hiểu lầm tai hại về điều kiện CIF:** Trong điều kiện **CIF**, người bán chỉ có nghĩa vụ mua bảo hiểm ở mức tối thiểu **ICC (C)** (chỉ đền bù các thảm họa cực lớn như chìm tàu, cháy nổ tàu). Nếu nhập khẩu hàng dễ hỏng, dễ mất cắp hoặc dễ ẩm mốc, người mua **phải ghi rõ trong hợp đồng yêu cầu người bán mua bảo hiểm mọi rủi ro ICC (A)**!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'rsk_i05_art2',
      moduleId: 'rsk_m05',
      itemType: 'ARTICLE',
      title: 'Bài 5.2: Rủi ro Tổ chức Thực hiện Hợp đồng Ngoại thương (L/C, Vận tải, Hải quan & Biện pháp Kiểm soát)',
      summary:
        'Hệ thống rủi ro phát sinh trong quá trình thực hiện hợp đồng xuất nhập khẩu (bộ chứng từ L/C theo UCP 600, vận tải biển & bảo hiểm hàng hải, kiểm dịch – hải quan) và ma trận giải pháp kiểm soát.',
      contentText: `## 1. Bốn Nhóm Rủi ro Chính trong Tổ chức Thực hiện Hợp đồng Ngoại thương

Ngay cả khi hợp đồng được soạn thảo chặt chẽ, giai đoạn **tổ chức thực hiện** (chuẩn bị hàng, thuê tàu, mua bảo hiểm, thông quan, lập bộ chứng từ thanh toán) vẫn tiềm ẩn 4 nhóm rủi ro dễ gây thiệt hại nặng:

### A. Rủi ro Bộ chứng từ Thư tín dụng (*Letter of Credit — L/C*) theo UCP 600
Ngân hàng trong giao dịch L/C làm việc dựa trên nguyên tắc **độc lập với hàng hóa** và **tuân thủ nghiêm ngặt (*Strict Compliance*)** — ngân hàng chỉ kiểm tra bề mặt chứng từ, không kiểm tra hàng thật. Thống kê của ICC cho thấy hơn **60–70% bộ chứng từ L/C bị phát hiện bất hợp lệ (*Discrepancies*)** ngay lần xuất trình đầu tiên (như sai chính tả tên cảng, chậm ngày giao hàng *Latest Shipment Date*, thiếu ký hậu vận đơn, xuất trình quá 21 ngày). Khi chứng từ bất hợp lệ, ngân hàng phát hành có quyền **từ chối thanh toán**, đẩy nhà xuất khẩu vào thế bị người mua ép giảm giá mạnh!

### B. Rủi ro Vận tải Quốc tế, Tổn thất Hàng hóa & Lưu container (*Demurrage / Detention*)
- **Tổn thất vật lý:** Hàng bị vỡ, ướt nước biển, cháy container, hỏng hệ thống lạnh (*Reefer container*) hoặc bị cướp biển/tắc nghẽn tuyến hàng hải (như khủng hoảng kênh đào Suez & Biển Đỏ).
- **Rủi ro phát sinh phí lưu bãi/lưu vỏ (*DEM/DET*):** Chậm trễ làm thủ tục hải quan hoặc kẹt cảng khiến phí lưu container đội lên hàng nghìn USD mỗi ngày.
- **Rủi ro Vận đơn (*Bill of Lading*):** Dùng vận đơn đích danh hoặc giao hàng không thu hồi vận đơn gốc dễ dẫn đến mất quyền định đoạt hàng hóa.

### C. Rủi ro Hải quan, Kiểm dịch & Hàng rào Kỹ thuật (SPS/TBT)
Hàng nông sản, thủy sản Việt Nam xuất sang EU, Mỹ, Nhật Bản có nguy cơ bị **cảnh báo dư lượng thuốc bảo vệ thực vật/kháng sinh**, sai mã HS, sai chứng nhận xuất xứ **C/O** (mất ưu đãi thuế FTA) hoặc bị **trả về / tiêu hủy tại cảng đích** với chi phí cực lớn.

### D. Rủi ro Thanh toán & Rủi ro Ngân hàng Phát hành
Đối tác nhập khẩu phá sản, cố tình trì hoãn nhận hàng khi giá thị trường giảm, hoặc bản thân ngân hàng phát hành L/C tại một quốc gia rủi ro cao mất khả năng thanh toán.

## 2. Ma trận Kiểm soát & Tài trợ Rủi ro Xuất nhập khẩu Toàn diện

| Giai đoạn / Rủi ro | Biện pháp Kiểm soát (*Treat*) | Biện pháp Chuyển giao (*Transfer*) |
| --- | --- | --- |
| **Chất lượng & Số lượng hàng** | Thuê giám định độc lập (SGS, Intertek, Vinacontrol) cấp chứng thư trước khi xếp hàng (*Pre-shipment Inspection*). | Quy định rõ quyền phạt vi phạm và khấu trừ thanh toán trong hợp đồng. |
| **Chứng từ L/C bất hợp lệ** | Soát xét kỹ bản nháp L/C (*Draft L/C*) trước khi giao hàng; dùng checklist kiểm tra chéo UCP 600 trước khi nộp ngân hàng. | Đàm phán yêu cầu **L/C Xác nhận (*Confirmed L/C*)** khi ngân hàng phát hành ở nước có rủi ro quốc gia cao. |
| **Tổn thất vận tải biển** | Đóng gói chuẩn xuất khẩu, chèn lót container, gắn thiết bị theo dõi nhiệt độ (Data Logger) cho hàng lạnh. | Mua **Bảo hiểm Hàng hóa Mọi rủi ro ICC (A)** trị giá 110% giá CIF. |
| **Không thu được tiền (Open Account / D/P)** | Giới hạn hạn mức tín dụng cho từng khách hàng; chia nhỏ tiến độ thanh toán (30% đặt cọc + 70% L/C). | Mua **Bảo hiểm Tín dụng Xuất khẩu (*Export Credit Insurance*)** hoặc dùng dịch vụ Bao thanh toán xuất khẩu (*Export Factoring*). |

> [!EXAMPLE]
> **Tình huống thực tiễn — Kiểm soát Rủi ro L/C của Doanh nghiệp Xuất khẩu Gạo Việt Nam:**
> Một doanh nghiệp xuất khẩu gạo sang Tây Phi nhận được L/C từ một ngân hàng địa phương chưa có xếp hạng tín nhiệm quốc tế. Thay vì giao hàng ngay, bộ phận quản trị rủi ro yêu cầu đối tác bổ sung **xác nhận L/C (*Confirmed L/C*)** từ một ngân hàng quốc tế hạng A tại châu Âu/Singapore (chuyển giao rủi ro ngân hàng và rủi ro quốc gia), đồng thời thuê SGS giám định độ ẩm và độ tấm ngay tại cảng TP.HCM trước khi niêm phong container. Nhờ đó, doanh nghiệp thu đủ 100% tiền hàng an toàn đúng hạn.

> [!TIP]
> **Checklist 5 điểm phải soi ngay khi nhận bản L/C từ khách hàng nước ngoài:** (1) L/C có ghi *Irrevocable* không? (2) Có điều khoản mềm (*Soft Clause*) nào phụ thuộc vào chữ ký người mua mới được thanh toán không? (3) Ngày giao hàng muộn nhất (*Latest Shipment Date*) và ngày hết hạn (*Expiry Date*) có đủ thời gian sản xuất – chuẩn bị chứng từ không? (4) Tên công ty, địa chỉ, mô tả hàng hóa có chính xác từng chữ cái không? (5) Ngân hàng phát hành có uy tín không?
> Nguồn: ICC UCP 600 & Incoterms 2020; Open Textbook Library, *International Business*.

> [!WARNING]
> **Cảnh giác tối đa với "Điều khoản Mềm" (*Soft Clause*) trong L/C:** Nếu L/C yêu cầu xuất trình *"Giấy chứng nhận kiểm tra chất lượng do chính Người mua ký xác nhận"* mới được ngân hàng trả tiền, thì L/C đó gần như **mất hoàn toàn tính bảo vệ** — vì người mua chỉ cần cố tình không ký là ngân hàng sẽ từ chối thanh toán!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'rsk_i05_vid',
      moduleId: 'rsk_m05',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 5: Quy trình Thanh toán L/C & Kiểm soát Rủi ro Chứng từ Xuất khẩu',
      summary:
        'Video hướng dẫn chi tiết quy trình thanh toán bằng Thư tín dụng (L/C) trong xuất nhập khẩu, phân tích các rủi ro sai sót chứng từ (Discrepancies) và cách nhà xuất khẩu tự bảo vệ mình.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=NdrPkZGvIq8',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'rsk_i05_fc',
      moduleId: 'rsk_m05',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 5: Rủi ro Hợp đồng & Thanh toán Xuất nhập khẩu (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi: BEC Fraud, CIF & ICC (A)/(C), Strict Compliance UCP 600, Confirmed L/C, Soft Clause và Force Majeure.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'rsk_fc05_1',
            front: 'Lừa đảo Mạo danh Email (BEC — Business Email Compromise)',
            back: 'Tin tặc xâm nhập email doanh nghiệp và gửi thông báo giả mạo "thay đổi số tài khoản ngân hàng nhận tiền" ngay trước lúc thanh toán để chiếm đoạt tiền hàng XNK.',
            hint: 'Bắt buộc xác nhận lại qua điện thoại/video bằng số gốc đã lưu.',
          },
          {
            id: 'rsk_fc05_2',
            front: 'Điểm chuyển giao rủi ro & Bảo hiểm tối thiểu trong CIF (Incoterms 2020)',
            back: 'Rủi ro chuyển từ người bán sang người mua ngay khi hàng xếp lên tàu tại cảng đi; người bán chỉ bắt buộc mua bảo hiểm tối thiểu mức ICC (C) nếu hợp đồng không thỏa thuận mức ICC (A).',
            hint: 'Hàng dễ ẩm mốc/hư hỏng nên yêu cầu rõ mức bảo hiểm mọi rủi ro ICC (A).',
          },
          {
            id: 'rsk_fc05_3',
            front: 'Nguyên tắc Tuân thủ Nghiêm ngặt (Strict Compliance — UCP 600)',
            back: 'Trong thanh toán L/C, ngân hàng chỉ kiểm tra sự phù hợp tuyệt đối trên bề mặt bộ chứng từ (không kiểm tra hàng hóa thực tế); sai sót nhỏ (Discrepancy) cũng có thể bị từ chối trả tiền.',
            hint: 'Hơn 60% bộ chứng từ L/C bị lỗi ở lần xuất trình đầu tiên.',
          },
          {
            id: 'rsk_fc05_4',
            front: 'Thư tín dụng Xác nhận (Confirmed L/C)',
            back: 'L/C có thêm cam kết thanh toán độc lập của một ngân hàng thứ hai uy tín (Confirming Bank), giúp bảo vệ nhà xuất khẩu trước rủi ro phá sản của ngân hàng phát hành và rủi ro quốc gia.',
            hint: 'Đặc biệt cần thiết khi xuất khẩu sang các quốc gia có rủi ro cao.',
          },
          {
            id: 'rsk_fc05_5',
            front: 'Điều khoản Mềm (Soft Clause) trong L/C',
            back: 'Điều khoản đặt quyền kiểm soát việc thanh toán vào tay người mua (ví dụ: đòi chứng thư do chính người mua ký), làm mất đi tính bảo đảm độc lập của L/C.',
            hint: 'Phải yêu cầu tu chỉnh loại bỏ ngay trước khi giao hàng.',
          },
          {
            id: 'rsk_fc05_6',
            front: 'Giám định Trước khi Giao hàng (Pre-shipment Inspection)',
            back: 'Thuê tổ chức giám định độc lập uy tín (SGS, Intertek, Vinacontrol) kiểm tra chất lượng, số lượng và niêm phong container tại cảng đi trước khi tàu rời bến.',
            hint: 'Biện pháp kiểm soát rủi ro hàng giả/kém chất lượng cực hiệu quả cho người nhập khẩu.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'rsk_i05_quiz',
      moduleId: 'rsk_m05',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 5: Rủi ro trong Kinh doanh Xuất nhập khẩu (6 câu)',
      summary: 'Kiểm tra khả năng nhận diện và phòng ngừa rủi ro đàm phán, soạn thảo hợp đồng, Incoterms, thanh toán L/C và vận tải XNK.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'rsk_q05_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5: Rủi ro Kinh doanh Xuất nhập khẩu',
            content: 'Theo quy tắc Incoterms 2020, trong điều kiện giao hàng CIF (Cost, Insurance and Freight), rủi ro mất mát/hư hỏng hàng hóa chuyển từ người bán sang người mua tại thời điểm nào?',
            options: [
              { id: 'a', text: 'Ngay khi hàng hóa được xếp lên tàu tại cảng đi (cảng xuất khẩu)' },
              { id: 'b', text: 'Khi hàng hóa được dỡ xuống kho của người mua tại nước nhập khẩu' },
              { id: 'c', text: 'Sau khi người mua bán hết hàng cho người tiêu dùng cuối cùng' },
              { id: 'd', text: 'Người bán chịu mọi rủi ro cho tới hết 1 năm bảo hành' },
            ],
            correctOptionIds: ['a'],
            explanation: 'CIF thuộc nhóm C — người bán trả cước và bảo hiểm tới cảng đích nhưng rủi ro đã chuyển giao cho người mua ngay khi hàng lên tàu tại cảng đi.',
          },
          {
            id: 'rsk_q05_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5: Rủi ro Kinh doanh Xuất nhập khẩu',
            content: 'Trong các phương thức thanh toán quốc tế sau đây, phương thức nào tiềm ẩn rủi ro KHÔNG THU ĐƯỢC TIỀN cao nhất cho người xuất khẩu khi giao dịch với đối tác mới?',
            options: [
              { id: 'a', text: 'Ghi sổ trả sau (Open Account — giao hàng và chứng từ trước, chờ người mua tự chuyển tiền sau)' },
              { id: 'b', text: 'Chuyển tiền trả trước 100% (Advance Payment T/T)' },
              { id: 'c', text: 'Thư tín dụng không hủy ngang có xác nhận (Confirmed Irrevocable L/C)' },
              { id: 'd', text: 'Thanh toán tiền mặt 100% ngay tại xưởng trước khi đóng hàng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Open Account đặt toàn bộ rủi ro tín dụng lên nhà xuất khẩu vì hàng hóa và quyền sở hữu đã chuyển sang người mua trước khi nhận tiền.',
          },
          {
            id: 'rsk_q05_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5: Rủi ro Kinh doanh Xuất nhập khẩu',
            content: 'Theo UCP 600, vì sao một lỗi nhỏ như viết sai chính tả tên cảng hoặc xuất trình chứng từ chậm 1 ngày so với quy định L/C lại tạo ra rủi ro thanh toán nghiêm trọng cho nhà xuất khẩu?',
            options: [
              { id: 'a', text: 'Vì ngân hàng tuân thủ nguyên tắc Strict Compliance (kiểm tra bề mặt chứng từ nghiêm ngặt) và có quyền từ chối thanh toán khi có bất hợp lệ (Discrepancy)' },
              { id: 'b', text: 'Vì ngân hàng sẽ tự động tịch thu toàn bộ tàu biển' },
              { id: 'c', text: 'Vì luật hải quan cấm sửa lỗi đánh máy trên mọi hợp đồng' },
              { id: 'd', text: 'Vì ngân hàng phải trực tiếp đến cảng kiểm tra từng thùng hàng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Bất hợp lệ chứng từ làm mất cam kết thanh toán bắt buộc của ngân hàng phát hành, buộc người xuất khẩu phụ thuộc vào sự chấp nhận của người mua.',
          },
          {
            id: 'rsk_q05_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5: Rủi ro Kinh doanh Xuất nhập khẩu',
            content: 'Biện pháp quan trọng nhất để bảo vệ nhà xuất khẩu khi nhận được L/C do một ngân hàng nhỏ tại quốc gia có rủi ro chính trị – kinh tế cao phát hành là gì?',
            options: [
              { id: 'a', text: 'Yêu cầu bổ sung xác nhận L/C (Confirmed L/C) từ một ngân hàng quốc tế hạng nhất' },
              { id: 'b', text: 'Chuyển sang phương thức ghi sổ trả sau 180 ngày' },
              { id: 'c', text: 'Giao hàng ngay lập tức mà không cần kiểm tra nội dung L/C' },
              { id: 'd', text: 'Gửi thẳng vận đơn gốc qua đường bưu điện thường cho người mua' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Confirmed L/C chuyển giao rủi ro mất khả năng thanh toán của ngân hàng phát hành và rủi ro quốc gia sang ngân hàng xác nhận uy tín.',
          },
          {
            id: 'rsk_q05_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5: Rủi ro Kinh doanh Xuất nhập khẩu',
            content: 'Ngay trước ngày chuyển tiền cọc 80.000 USD cho nhà cung cấp lâu năm tại Đức, kế toán công ty nhận được email từ địa chỉ gần giống email đối tác thông báo: "Tài khoản cũ đang bảo trì, vui lòng chuyển tiền vào tài khoản mới tại Hồng Kông". Hành động chuẩn mực nhất là gì?',
            options: [
              { id: 'a', text: 'Tạm dừng chuyển tiền ngay lập tức và gọi điện thoại/video trực tiếp vào số điện thoại gốc đã lưu trước đó của đối tác để xác minh nguy cơ lừa đảo BEC' },
              { id: 'b', text: 'Chuyển tiền ngay để không bị chậm tiến độ giao hàng' },
              { id: 'c', text: 'Trả lời lại chính địa chỉ email đó để hỏi xem có phải lừa đảo không' },
              { id: 'd', text: 'Chuyển trước 50% để thử xem tài khoản mới có nhận được không' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Đây là kịch bản kinh điển của tấn công BEC (Business Email Compromise); tuyệt đối chỉ xác minh qua kênh liên lạc độc lập (Out-of-Band Verification).',
          },
          {
            id: 'rsk_q05_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5: Rủi ro Kinh doanh Xuất nhập khẩu',
            content: 'Một doanh nghiệp Việt Nam nhập khẩu lô thiết bị điện tử chính xác cao theo điều kiện CIF Hải Phòng. Để tránh bị từ chối bồi thường khi hàng bị ẩm ướt hoặc mất cắp trong quá trình vận chuyển biển, doanh nghiệp cần yêu cầu bổ sung điều khoản nào trong hợp đồng?',
            options: [
              { id: 'a', text: 'Yêu cầu rõ người bán phải mua Bảo hiểm Mọi rủi ro điều kiện ICC (A) trị giá 110% giá CIF (thay vì mức tối thiểu mặc định ICC (C))' },
              { id: 'b', text: 'Giữ nguyên mặc định CIF và không cần đề cập điều kiện bảo hiểm' },
              { id: 'c', text: 'Yêu cầu bỏ hẳn bảo hiểm để giảm giá mua 0,5%' },
              { id: 'd', text: 'Chấp nhận điều khoản mềm Soft Clause có lợi cho người bán' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Mặc định CIF chỉ bắt buộc người bán mua ICC (C) phạm vi rất hẹp; hàng giá trị cao/dễ hư hỏng phải quy định rõ điều kiện bảo hiểm mọi rủi ro ICC (A).',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    {
      ...baseItem,
      id: 'rsk_i05_assign',
      moduleId: 'rsk_m05',
      itemType: 'ASSIGNMENT',
      title: 'Thuyết trình Nhóm 20%: Đánh giá Ma trận Rủi ro (C, L) & Rủi ro Xuất nhập khẩu',
      summary:
        'Bài thuyết trình nhóm trọng số 20% theo Rubric Thuyết trình của Đề cương 078214 (Nội dung 60%, Cấu trúc 5%, Kỹ năng & Tương tác 10%, Thời gian & Q&A 15%, Phối hợp nhóm 10%).',
      contentText: `### Yêu cầu Thuyết trình Nhóm (Trọng số 20% điểm học phần — Đề cương 078214)

**Nhiệm vụ:** Mỗi nhóm (4–6 sinh viên) chọn **01 doanh nghiệp kinh doanh hoặc xuất nhập khẩu thực tế tại Việt Nam** (hoặc 01 tình huống giao dịch xuất nhập khẩu gặp rủi ro thực tế), thiết kế bộ **Slide thuyết trình (12–16 slide)** và trình bày trước lớp (12–15 phút trình bày + 5 phút hỏi đáp Q&A):
1. **Nhận dạng danh mục rủi ro** theo các môi trường (Chiến lược, Văn hóa, Pháp lý – Chính trị – Kinh tế, Hợp đồng XNK — **CLO1, CLO2**).
2. **Đo lường & xếp hạng Ma trận Rủi ro ($R = L \\times C$)** kèm Bản đồ nhiệt (*Heat Map*) trực quan và Chỉ báo cảnh báo sớm (KRI — **CLO3**).
3. **Đề xuất giải pháp kiểm soát & tài trợ rủi ro** theo Khung **4T** (*Tolerate – Treat – Transfer – Terminate*) gắn với nguồn lực thực tế (**CLO4**).

> [!IMPORTANT]
> **Mức dùng AI: AI-1** — Nhóm tự nghiên cứu tình huống, tính toán ma trận $(C, L)$ và chuẩn bị bài trình bày; không dùng AI làm hộ slide hoặc nội dung. Mọi số liệu doanh nghiệp phải trích dẫn nguồn minh bạch (**CLO5**).`,
      config: {
        maxPoints: 10,
        submissionHint:
          'Nộp đường link bộ Slide thuyết trình (Google Slides / Canva / PDF chế độ xem công khai) kèm danh sách nhóm, MSSV và bảng phân công trình bày.',
        rubric: [
          {
            criterion: 'Nội dung học thuật: phong phú (10%) & chính xác, khoa học (50%) (CLO1–CLO4)',
            weightPercent: 60,
            maxPoints: 6.0,
            description: 'Nhận dạng đúng rủi ro, đo lường chính xác chỉ số (C, L), lập luận khoa học và đề xuất giải pháp 4T thuyết phục.',
          },
          {
            criterion: 'Cấu trúc bài hợp lý và tính trực quan, thẩm mỹ của Slide',
            weightPercent: 5,
            maxPoints: 0.5,
            description: 'Bố cục rõ ràng, trực quan hóa bằng Bản đồ nhiệt rủi ro (Heat Map), bảng biểu dễ đọc.',
          },
          {
            criterion: 'Kỹ năng trình bày (5%) và Tương tác, cử chỉ (5%)',
            weightPercent: 10,
            maxPoints: 1.0,
            description: 'Dẫn dắt vấn đề lôi cuốn, thuyết phục; giao tiếp bằng mắt và cử chỉ tự tin, không đọc nguyên văn slide.',
          },
          {
            criterion: 'Quản lý thời gian (5%) và Trả lời câu hỏi phản biện Q&A (10%)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Làm chủ đúng khung thời gian quy định và trả lời đầy đủ, rõ ràng, thỏa đáng các câu hỏi đặt ra.',
          },
          {
            criterion: 'Sự phối hợp trong nhóm & Tuân thủ liêm chính AI-1 (CLO5)',
            weightPercent: 10,
            maxPoints: 1.0,
            description: 'Phối hợp nhịp nhàng, chia sẻ hỗ trợ nhau khi báo cáo và trả lời Q&A; tuân thủ nghiêm chính sách AI-1.',
          },
        ],
      },
      estimatedMinutes: 40,
      sortOrder: 5,
    },

    // =========================================================================
    // CHƯƠNG 6: KHỦNG HOẢNG VÀ QUẢN TRỊ KHỦNG HOẢNG (7 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'rsk_i06_art1',
      moduleId: 'rsk_m06',
      itemType: 'ARTICLE',
      title: 'Bài 6.1: Khái niệm, Phân loại Khủng hoảng, Đặc trưng Chung & Phản ứng Điển hình',
      summary:
        'Bản chất khủng hoảng tổ chức, phân loại các dạng khủng hoảng (tự nhiên, công nghệ, nhân sự, tài chính, truyền thông/đạo đức), ví dụ thực tiễn, đặc trưng chung và sai lầm phản ứng điển hình.',
      contentText: `## 1. Khái niệm Khủng hoảng Tổ chức (*Organizational Crisis*)

Nếu **Rủi ro** là khả năng bất định có thể xảy ra trong tương lai, thì **Khủng hoảng (*Crisis*)** là thời điểm rủi ro nghiêm trọng **đã thực sự bùng phát**, vượt quá khả năng xử lý của quy trình vận hành hàng ngày và **đe dọa trực tiếp đến sự tồn vong, tài chính, an toàn con người hoặc uy tín thương hiệu** của tổ chức.

Mọi cuộc khủng hoảng đều hội tụ **4 đặc trưng chung cốt lõi**:
1. **Tính bất ngờ & Tốc độ lan truyền cực nhanh (*Surprise & Escalation*):** Thường ập đến không báo trước (hoặc các dấu hiệu cảnh báo sớm bị phớt lờ) và lan rộng cấp số nhân trong kỷ nguyên mạng xã hội.
2. **Mức độ đe dọa nghiêm trọng (*High Threat*):** Đe dọa trực tiếp đến tính mạng con người, tài sản, dòng tiền, giấy phép hoạt động hoặc lòng tin công chúng.
3. **Áp lực thời gian ra quyết định cực ngắn (*Short Decision Time*):** Ban lãnh đạo buộc phải hành động trong vài giờ đầu tiên ("Giờ vàng" — *Golden Hours*) ngay khi thông tin còn hỗn loạn và chưa đầy đủ.
4. **Tính bất định cao & Sự soi xét gắt gao của công chúng/báo chí.**

## 2. Phân loại Khủng hoảng & Ví dụ Minh họa Thực tiễn

Theo Viện Quản trị Khủng hoảng (ICM) và Coombs, khủng hoảng doanh nghiệp được chia thành **5 nhóm chính** (hoặc 2 trục: *Khủng hoảng đột ngột* vs *Khủng hoảng âm ỉ*):
1. **Khủng hoảng Thiên tai & Dịch bệnh (*Natural & Pandemic Crises*):** Bão lũ, động đất, đại dịch COVID-19 làm đứt gãy toàn bộ chuỗi cung ứng và sản xuất.
2. **Khủng hoảng Công nghệ & Vận hành (*Technological & Operational Crises*):** Sự cố rò rỉ dữ liệu khách hàng, tấn công mạng, cháy nổ nhà máy, lỗi kỹ thuật sản phẩm diện rộng (ví dụ: sự cố cháy pin *Samsung Galaxy Note 7* năm 2016 buộc thu hồi toàn cầu).
3. **Khủng hoảng Tài chính (*Financial Crises*):** Mất thanh khoản đột ngột, sụp đổ ngân hàng đối tác, biến động dòng tiền mất kiểm soát.
4. **Khủng hoảng Sản phẩm, An toàn & Đạo đức (*Product Harm & Organizational Misdeeds*):** Ngộ độc thực phẩm, gian lận khí thải (*Volkswagen Dieselgate* 2015), hành vi vi phạm đạo đức của lãnh đạo cấp cao.
5. **Khủng hoảng Truyền thông & Tin đồn (*Rumors & Social Media Crises*):** Tin giả bôi nhọ thương hiệu hoặc phát ngôn thiếu nhạy cảm của nhân viên/đại sứ thương hiệu lan truyền dữ dội trên mạng xã hội.

## 3. Những Phản ứng Điển hình (và Sai lầm Chết người) Khi Khủng hoảng Xảy ra

Khi đối mặt cú sốc đột ngột, tâm lý phòng vệ tự nhiên thường đẩy ban lãnh đạo vào **4 phản ứng sai lầm kinh điển** khiến khủng hoảng nhỏ biến thành thảm họa:
- **Phủ nhận & Che giấu (*Denial / Cover-up*):** Phủ nhận trách nhiệm, xóa bình luận, giấu thông tin lỗi sản phẩm. Thực tế cho thấy *"sự che giấu luôn gây phẫn nộ gấp 10 lần bản thân sự cố ban đầu"*.
- **Im lặng & Chậm trễ (*Silence / Paralysis*):** Đợi điều tra xong 100% mới lên tiếng (mất 5–7 ngày), để mặc khoảng trống thông tin cho tin đồn và sự phẫn nộ chiếm lĩnh truyền thông.
- **Đổ lỗi (*Scapegoating*):** Đổ lỗi cho nhà cung cấp, nhân viên cấp dưới hoặc chính khách hàng thay vì nhận trách nhiệm xử lý trước.
- **Phát ngôn mâu thuẫn nội bộ:** Mỗi phòng ban nói một kiểu vì không có người phát ngôn duy nhất (*Single Spokesperson*).

> [!EXAMPLE]
> **Tình huống thực tiễn — Tylenol (1982) vs Volkswagen Dieselgate (2015):**
> - **Tylenol (Johnson & Johnson, 1982 — Hình mẫu vàng):** Khi xảy ra vụ kẻ xấu tẩm độc vào chai thuốc Tylenol ở Chicago khiến 7 người tử vong (dù không phải lỗi nhà máy), CEO James Burke lập tức **thu hồi toàn bộ 31 triệu chai thuốc trên toàn nước Mỹ** (tốn > 100 triệu USD), họp báo minh bạch 100% và sáng tạo ra nắp chai chống giả mạo (*Tamper-evident Seal*). Kết quả: Tylenol phục hồi thị phần ngoạn mục chỉ sau 1 năm.
> - **Volkswagen (2015 — Bài học che giấu):** Cố tình gian lận phần mềm kiểm tra khí thải và ban đầu quanh co chối tội đã khiến tập đoàn chịu khoản phạt và bồi thường lên tới **hơn 30 tỷ USD** cùng tổn thất uy tín kéo dài hàng thập kỷ.

> [!TIP]
> Trong khủng hoảng, hãy phân biệt rõ **Khủng hoảng Âm ỉ (*Smoldering Crisis* — chiếm > 70% tổng số vụ khủng hoảng doanh nghiệp)** với **Khủng hoảng Đột ngột (*Sudden Crisis*)**: phần lớn khủng hoảng đều có dấu hiệu cảnh báo từ nhiều tháng trước (khiếu nại lặp lại, lỗi vận hành nhỏ bị bỏ qua) nhưng bị ban lãnh đạo phớt lờ!
> Nguồn: Paul Hopkin & Clive Thompson (2022), *Fundamentals of Risk Management*; OpenStax *Principles of Management*.

> [!WARNING]
> **Tuyệt đối không dùng tư duy "Im lặng là vàng" trong khủng hoảng hiện đại:** Trong thời đại mạng xã hội, sự im lặng kéo dài quá 24 giờ luôn bị công chúng diễn giải là **"có tật giật mình"** hoặc **"coi thường khách hàng"**.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'rsk_i06_art2',
      moduleId: 'rsk_m06',
      itemType: 'ARTICLE',
      title: 'Bài 6.2: Khung 4W & Quy trình Quản trị Khủng hoảng 3 Giai đoạn (Trước – Trong – Sau Khủng hoảng)',
      summary:
        'Khái niệm và mục tiêu Quản trị Khủng hoảng, Khung 4 câu hỏi cốt lõi (4W Framework), phân tích nguyên nhân gốc & các bên liên quan, và hệ thống hành động chi tiết Trước – Trong – Sau khủng hoảng.',
      contentText: `## 1. Khái niệm, Mục tiêu & Khung 4W trong Quản trị Khủng hoảng (*Crisis Management*)

**Quản trị Khủng hoảng (*Crisis Management*)** là quá trình có hệ thống mà tổ chức sử dụng để **dự báo, chuẩn bị sẵn sàng, ứng phó nhanh chóng khi khủng hoảng nổ ra và phục hồi bền vững sau khủng hoảng** nhằm bảo vệ tối đa tính mạng con người, tài sản, hoạt động liên tục (*Business Continuity*) và danh tiếng tổ chức.

Khi xây dựng Kịch bản Khủng hoảng Giả định (*Hypothetical Crisis Scenario*) hoặc khi sự cố thực sự xảy ra, Ban Quản trị Khủng hoảng (*Crisis Management Team — CMT*) phải lập tức trả lời **Khung 4 Câu hỏi Cốt lõi (4W Framework)**:
1. **WHAT (Chuyện gì đang xảy ra?):** Xác định bản chất, phạm vi, mức độ nghiêm trọng thực sự của sự cố và đâu là **nguyên nhân gốc rễ** (*Root Cause*).
2. **WHO (Ai bị ảnh hưởng & Ai chịu trách nhiệm?):** Lập bản đồ **Các bên liên quan bị ảnh hưởng (*Affected Stakeholders*)** theo thứ tự ưu tiên: (1) Người tiêu dùng/Nạn nhân → (2) Nhân viên nội bộ → (3) Đối tác/Nhà cung cấp → (4) Cơ quan quản lý & Báo chí → (5) Cổ đông; đồng thời chỉ định rõ Trưởng ban CMT và **Người phát ngôn duy nhất**.
3. **WHEN (Thời điểm & Khung thời gian hành động?):** Kích hoạt cơ chế phản ứng trong **24 giờ vàng** (phát thông cáo sơ bộ trong 2–4 giờ đầu thể hiện sự thấu cảm và cam kết xác minh, cập nhật định kỳ minh bạch).
4. **WHERE & HOW (Xảy ra ở đâu & Xử lý bằng cách nào?):** Khoanh vùng sự cố, kích hoạt **Kế hoạch Kinh doanh Liên tục (*BCP*)**, đường dây nóng hỗ trợ, kênh truyền thông chính thức và ngân sách khắc phục hậu quả.

## 2. Quy trình Quản trị Khủng hoảng 3 Giai đoạn: Trước – Trong – Sau Khủng hoảng

| Giai đoạn | Mục tiêu chiến lược | Các công việc cốt lõi phải làm |
| --- | --- | --- |
| **1. TRƯỚC khủng hoảng (*Pre-Crisis — Phòng ngừa & Sẵn sàng*)** | Ngăn ngừa khủng hoảng xảy ra và chuẩn bị sẵn năng lực ứng phó tức thì. | • Thiết lập hệ thống cảnh báo sớm (KRI) và quét tín hiệu rủi ro.<br>• Thành lập **Ban Quản trị Khủng hoảng (CMT)** đa phòng ban (CEO, Pháp chế, Truyền thông, Vận hành, CNTT).<br>• Soạn thảo **Cẩm nang Ứng phó Khủng hoảng (*CMP*)** & **Kế hoạch Duy trì Hoạt động Liên tục (*BCP*)**.<br>• Diễn tập tình huống giả định (*Crisis Simulation Drill*) ít nhất 1–2 lần/năm. |
| **2. TRONG khủng hoảng (*During Crisis — Ứng phó & Khoanh vùng*)** | Bảo vệ an toàn con người trước hết, ngăn sự cố lan rộng và kiểm soát thông điệp. | • Kích hoạt CMT và đánh giá nhanh theo **Khung 4W**.<br>• Đặt **an toàn & lợi ích nạn nhân/khách hàng** lên trên lợi nhuận ngắn hạn.<br>• Phát ngôn **Nhanh – Thật – Thấu cảm – Nhất quán** qua duy nhất 1 người phát ngôn chính thức.<br>• Triển khai biện pháp khắc phục cụ thể (thu hồi, đổi trả, hỗ trợ y tế/tài chính). |
| **3. SAU khủng hoảng (*Post-Crisis — Phục hồi & Học hỏi*)** | Tái thiết lòng tin, khôi phục kinh doanh và nâng cấp hệ thống phòng thủ. | • Thực hiện đầy đủ mọi cam kết bồi thường, hỗ trợ đã công bố.<br>• Phân tích nguyên nhân gốc rễ (*After-Action Review / Post-Mortem*) mà không săn lùng đổ lỗi cá nhân.<br>• Cập nhật lại quy trình kiểm soát rủi ro, điều chỉnh Ma trận $(L, C)$ và bộ Cẩm nang CMP.<br>• Truyền thông minh bạch về các cải tiến đã thực hiện để xây dựng lại uy tín. |

## 3. Phân biệt Kế hoạch Ứng phó Khủng hoảng (*CMP*) & Kế hoạch Kinh doanh Liên tục (*BCP*)

- **CMP (*Crisis Management Plan*):** Tập trung vào **lãnh đạo chiến lược, ra quyết định khẩn cấp và truyền thông các bên liên quan** để bảo vệ con người và uy tín.
- **BCP (*Business Continuity Plan*):** Tập trung vào **vận hành kỹ thuật** nhằm giữ cho các quy trình cốt lõi (hệ thống CNTT, nhà máy, chuỗi cung ứng, trả lương) không bị tê liệt hoặc khôi phục trong **Thời gian Khôi phục Mục tiêu (*RTO — Recovery Time Objective*)**.

> [!EXAMPLE]
> **Tình huống thực tiễn — Quản trị Khủng hoảng Chuỗi cung ứng & Truyền thông của một Hãng Hàng không:**
> Khi một chuyến bay gặp sự cố kỹ thuật phải hạ cánh khẩn cấp (chưa có thiệt hại về người), hãng hàng không áp dụng quy trình 3 giai đoạn: **Trong 60 phút đầu**, kích hoạt CMT và phát thông cáo minh bạch xác nhận an toàn 100% hành khách (đập tan tin đồn thất thiệt); bố trí máy bay dự bị (*BCP*) và bồi thường thiện chí tại chỗ. **Sau sự cố**, công bố công khai kết quả kiểm tra kỹ thuật cùng cơ quan hàng không để củng cố lòng tin an toàn bay.

> [!TIP]
> Trong phần **Quản trị Khủng hoảng** của Tiểu luận Cuối kỳ (50%), hãy xây dựng **01 Kịch bản Khủng hoảng Giả định** sát thực tế nhất cho doanh nghiệp của nhóm, áp dụng trọn vẹn **Khung 4W** và lập bảng kế hoạch hành động **Trước – Trong – Sau khủng hoảng** — đây là điểm nhấn học thuật sắc bén đạt trọn vẹn **CLO3 & CLO4**!
> Nguồn: Paul Hopkin & Clive Thompson (2022), *Fundamentals of Risk Management*; OpenStax *Principles of Management*.

> [!WARNING]
> **Bẫy "Cẩm nang Nằm trên Kệ" (*Shelf-ware Plan*):** Một cuốn Kế hoạch Quản trị Khủng hoảng dày 200 trang nhưng chưa từng được **diễn tập thử (*Simulation Drill*)** và không cập nhật danh bạ liên lạc mới nhất sẽ hoàn toàn vô dụng khi khủng hoảng thật nổ ra vào 2 giờ sáng ngày cuối tuần!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'rsk_i06_vid',
      moduleId: 'rsk_m06',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 6: Quản trị Khủng hoảng Toàn diện cho Lãnh đạo Doanh nghiệp',
      summary:
        'Video từ Bryghtpath LLC hướng dẫn chi tiết bản chất khủng hoảng tổ chức, cấu trúc Ban Quản trị Khủng hoảng (CMT), các giai đoạn ứng phó và bài học xây dựng năng lực chống chịu (Resilience).',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=y2b-2hFH1Ic',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'rsk_i06_fc',
      moduleId: 'rsk_m06',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 6: Khủng hoảng, Khung 4W & Quản trị 3 Giai đoạn (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi: 4 đặc trưng khủng hoảng, Smoldering vs Sudden Crisis, Khung 4W, CMT, CMP vs BCP và After-Action Review.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'rsk_fc06_1',
            front: 'Bốn đặc trưng chung của Khủng hoảng Tổ chức',
            back: '1) Tính bất ngờ & lan truyền nhanh, 2) Đe dọa nghiêm trọng sự tồn vong/uy tín/an toàn, 3) Áp lực thời gian ra quyết định cực ngắn (Golden Hours), 4) Tính bất định cao.',
            hint: 'Vượt quá khả năng xử lý của quy trình vận hành thông thường.',
          },
          {
            id: 'rsk_fc06_2',
            front: 'Khủng hoảng Âm ỉ (Smoldering Crisis) vs Đột ngột (Sudden Crisis)',
            back: 'Khủng hoảng âm ỉ (chiếm > 70%) có nhiều dấu hiệu cảnh báo sớm bị bỏ qua trước khi bùng phát; khủng hoảng đột ngột ập đến bất ngờ không lường trước (thiên tai, tai nạn).',
            hint: 'Hệ thống KRI giúp chặn đứng phần lớn khủng hoảng âm ỉ.',
          },
          {
            id: 'rsk_fc06_3',
            front: 'Khung 4W trong Quản trị Khủng hoảng',
            back: 'What (Chuyện gì xảy ra & nguyên nhân gốc), Who (Các bên liên quan bị ảnh hưởng & người phát ngôn), When (Hành động trong 24 giờ vàng), Where & How (Khoanh vùng, BCP & khắc phục).',
            hint: '4 câu hỏi cốt tử Ban Quản trị Khủng hoảng (CMT) phải trả lời ngay.',
          },
          {
            id: 'rsk_fc06_4',
            front: 'Ba giai đoạn Quản trị Khủng hoảng',
            back: '1) Trước khủng hoảng (Phòng ngừa, lập CMT/CMP, diễn tập), 2) Trong khủng hoảng (Bảo vệ con người, khoanh vùng, phát ngôn nhanh – thật – nhất quán), 3) Sau khủng hoảng (Phục hồi, rút kinh nghiệm, nâng cấp quy trình).',
            hint: 'Pre-Crisis → During Crisis → Post-Crisis.',
          },
          {
            id: 'rsk_fc06_5',
            front: 'CMP (Crisis Management Plan) vs BCP (Business Continuity Plan)',
            back: 'CMP tập trung vào lãnh đạo khẩn cấp và truyền thông bảo vệ con người/uy tín; BCP tập trung duy trì và khôi phục các hoạt động vận hành cốt lõi trong thời gian mục tiêu (RTO).',
            hint: 'Hai kế hoạch bổ trợ chặt chẽ giúp tổ chức vững vàng chống chịu.',
          },
          {
            id: 'rsk_fc06_6',
            front: 'Bài học vàng từ khủng hoảng Tylenol (1982)',
            back: 'Đặt an toàn người tiêu dùng lên trên chi phí ngắn hạn, chủ động thu hồi toàn quốc, truyền thông minh bạch 100% và cải tiến sản phẩm (nắp chống giả mạo) giúp khôi phục hoàn toàn niềm tin.',
            hint: 'Đối lập hoàn toàn với bài học che giấu của Volkswagen Dieselgate.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'rsk_i06_quiz',
      moduleId: 'rsk_m06',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 6: Khủng hoảng và Quản trị Khủng hoảng (6 câu)',
      summary: 'Kiểm tra hiểu biết về đặc trưng & phân loại khủng hoảng, sai lầm phản ứng, Khung 4W, 3 giai đoạn quản trị và CMP vs BCP.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'rsk_q06_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 6: Khủng hoảng & Quản trị Khủng hoảng',
            content: 'Loại khủng hoảng nào chiếm tỷ trọng lớn hơn (trên 70%) trong thực tế doanh nghiệp, vốn có nhiều dấu hiệu cảnh báo sớm nhưng bị ban lãnh đạo phớt lờ trước khi bùng phát?',
            options: [
              { id: 'a', text: 'Khủng hoảng Âm ỉ (Smoldering Crisis)' },
              { id: 'b', text: 'Khủng hoảng Động đất đột ngột' },
              { id: 'c', text: 'Khủng hoảng Sóng thần tự nhiên' },
              { id: 'd', text: 'Khủng hoảng Không gian vũ trụ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Phần lớn khủng hoảng doanh nghiệp là Smoldering Crises bắt nguồn từ các vấn đề nội bộ/khiếu nại kéo dài không được xử lý triệt để.',
          },
          {
            id: 'rsk_q06_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 6: Khủng hoảng & Quản trị Khủng hoảng',
            content: 'Sự khác biệt trọng tâm giữa Kế hoạch Ứng phó Khủng hoảng (CMP) và Kế hoạch Duy trì Hoạt động Liên tục (BCP) là gì?',
            options: [
              { id: 'a', text: 'CMP tập trung vào lãnh đạo khẩn cấp và truyền thông bảo vệ con người/uy tín; BCP tập trung khôi phục và duy trì vận hành cốt lõi trong thời gian mục tiêu (RTO)' },
              { id: 'b', text: 'CMP chỉ dùng cho doanh nghiệp nhà nước, BCP chỉ dùng cho công ty tư nhân' },
              { id: 'c', text: 'BCP chỉ nhằm mục đích viết thông cáo báo chí' },
              { id: 'd', text: 'Hai kế hoạch hoàn toàn thay thế lẫn nhau nên chỉ cần lập 1 bản' },
            ],
            correctOptionIds: ['a'],
            explanation: 'CMP giải quyết khía cạnh lãnh đạo – truyền thông – bảo vệ uy tín, còn BCP đảm bảo hoạt động sản xuất/CNTT cốt lõi không bị đứt gãy lâu.',
          },
          {
            id: 'rsk_q06_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6: Khủng hoảng & Quản trị Khủng hoảng',
            content: 'Vì sao việc chỉ định "Một người phát ngôn duy nhất" (Single Spokesperson) là nguyên tắc sống còn trong giai đoạn TRONG khủng hoảng?',
            options: [
              { id: 'a', text: 'Đảm bảo thông điệp phát ra chính xác, nhất quán, tránh tình trạng mỗi phòng ban phát ngôn mâu thuẫn gây hoang mang và mất lòng tin công chúng' },
              { id: 'b', text: 'Để che giấu toàn bộ sự thật khỏi báo chí và khách hàng' },
              { id: 'c', text: 'Để tiết kiệm tiền giấy in thông cáo báo chí' },
              { id: 'd', text: 'Để các phòng ban khác không cần tham gia giải quyết khủng hoảng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thông điệp mâu thuẫn nội bộ là chất xúc tác khiến khủng hoảng truyền thông bùng phát mất kiểm soát.',
          },
          {
            id: 'rsk_q06_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6: Khủng hoảng & Quản trị Khủng hoảng',
            content: 'Hoạt động quan trọng nhất cần làm ở giai đoạn TRƯỚC khủng hoảng để tránh tình trạng cẩm nang ứng phó trở thành "tài liệu nằm trên kệ" (Shelf-ware Plan) là gì?',
            options: [
              { id: 'a', text: 'Thường xuyên tổ chức diễn tập tình huống khủng hoảng giả định (Simulation Drills) và cập nhật danh bạ/quy trình định kỳ' },
              { id: 'b', text: 'In cẩm nang thật dày 500 trang rồi khóa kín trong tủ của Giám đốc' },
              { id: 'c', text: 'Chờ đến khi khủng hoảng thật xảy ra mới đọc hướng dẫn lần đầu' },
              { id: 'd', text: 'Không thành lập Ban Quản trị Khủng hoảng trước để tránh gây lo lắng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Diễn tập giả định giúp các thành viên CMT thành thạo vai trò, phát hiện lỗ hổng phối hợp và rút ngắn thời gian phản ứng khi có sự cố thật.',
          },
          {
            id: 'rsk_q06_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 6: Khủng hoảng & Quản trị Khủng hoảng',
            content: 'Lúc 19 giờ tối, trên mạng xã hội lan truyền video khách hàng phát hiện dị vật trong lô sản phẩm đóng hộp của công ty và bài đăng đã đạt 50.000 lượt chia sẻ. Trong 4 giờ đầu tiên, Ban Quản trị Khủng hoảng nên thực hiện hành động nào?',
            options: [
              { id: 'a', text: 'Lập tức kích hoạt CMT, liên hệ trực tiếp khách hàng thăm hỏi/xác minh, tạm phong tỏa lô hàng nghi vấn để kiểm nghiệm độc lập và phát thông cáo sơ bộ minh bạch thể hiện sự cầu thị' },
              { id: 'b', text: 'Im lặng hoàn toàn 1 tuần để chờ dư luận tự quên đi' },
              { id: 'c', text: 'Thuê tài khoản ảo tấn công và đe dọa kiện khách hàng ngay lập tức trước khi kiểm tra lô hàng' },
              { id: 'd', text: 'Xóa trang Fanpage chính thức của công ty' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Phản hồi nhanh trong giờ vàng, ưu tiên an toàn người tiêu dùng, minh bạch xác minh và cầu thị là chuẩn mực ứng phó khủng hoảng hiệu quả nhất.',
          },
          {
            id: 'rsk_q06_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 6: Khủng hoảng & Quản trị Khủng hoảng',
            content: 'Sau khi đã giải quyết xong một sự cố gián đoạn hệ thống thanh toán kéo dài 6 giờ, cuộc họp đánh giá hậu khủng hoảng (After-Action Review) nên tập trung vào mục tiêu nào để tổ chức thực sự trưởng thành?',
            options: [
              { id: 'a', text: 'Tìm nguyên nhân gốc rễ mang tính hệ thống, cập nhật lại quy trình dự phòng BCP, điều chỉnh chỉ số KRI và ghi nhận bài học phòng ngừa tái diễn' },
              { id: 'b', text: 'Chỉ tìm một nhân viên cấp dưới để sa thải làm vật tế thần rồi giữ nguyên hệ thống cũ' },
              { id: 'c', text: 'Xóa toàn bộ nhật ký sự cố để kiểm toán không nhìn thấy' },
              { id: 'd', text: 'Cắt giảm ngân sách nâng cấp hạ tầng CNTT vì sự cố đã qua' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Post-Crisis hiệu quả tập trung vào học hỏi tổ chức (Organizational Learning) và nâng cấp năng lực chống chịu thay vì chỉ đổ lỗi cá nhân.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    {
      ...baseItem,
      id: 'rsk_i06_assign',
      moduleId: 'rsk_m06',
      itemType: 'ASSIGNMENT',
      title: 'Tiểu luận Nhóm Cuối kỳ 50%: Phân tích Rủi ro Toàn diện & Kế hoạch Quản trị Khủng hoảng',
      summary:
        'Tiểu luận nhóm kết thúc học phần trọng số 50% chấm theo Rubric Tiểu luận của Đề cương 078214 (Cấu trúc 10%, Diễn giải phân tích 50%, Lập luận 20%, Kết luận 10%, Hình thức 10%).',
      contentText: `### Yêu cầu Tiểu luận Nhóm Kết thúc Học phần (Trọng số 50% — Đề cương 078214)

**Nhiệm vụ:** Trên cơ sở phản biện từ buổi Thuyết trình Nhóm (20%), nhóm hoàn thiện **Báo cáo Tiểu luận học thuật (12–18 trang PDF/Word)** cho doanh nghiệp đã chọn, gồm đầy đủ các nội dung:
1. **Tổng quan doanh nghiệp & Nhận dạng danh mục rủi ro** (Rủi ro chiến lược 7 nhóm Slywotzky, rủi ro môi trường văn hóa, pháp lý – chính trị – kinh tế vĩ mô và rủi ro kinh doanh xuất nhập khẩu — **CLO1, CLO2**).
2. **Đo lường định lượng & Ma trận Rủi ro ($R = L \\times C$):** Chấm điểm rủi ro vốn có (*Inherent Risk*), xác định Chỉ báo cảnh báo sớm (KRI) và ước lượng tổn thất kỳ vọng $E[L]$ cho 2–3 kịch bản trọng yếu (**CLO3**).
3. **Đánh giá mức độ rủi ro & Đề xuất hệ thống giải pháp 4T** (*Tolerate – Treat – Transfer – Terminate*) kèm lộ trình triển khai và ước lượng rủi ro còn lại (*Residual Risk* — **CLO4**).
4. **Xây dựng Kịch bản Khủng hoảng Giả định & Kế hoạch Quản trị Khủng hoảng:** Vận dụng **Khung 4W** và trình bày chi tiết kế hoạch hành động **Trước – Trong – Sau khủng hoảng** (CMP & BCP).
5. **Kết luận, Bảng phân công đóng góp thành viên & Danh mục tài liệu tham khảo** chuẩn APA (**CLO5**).

> [!IMPORTANT]
> **Mức dùng AI: AI-1** — Nhóm tự nghiên cứu, tự tính toán ma trận rủi ro $(C, L)$ và tự viết tiểu luận; nghiêm cấm sao chép đạo văn hoặc dùng AI tạo sinh viết hộ bài nộp (**CLO5**).`,
      config: {
        maxPoints: 10,
        submissionHint:
          'Nộp đường link file Tiểu luận nhóm hoàn chỉnh (PDF / Google Docs chế độ xem công khai) kèm danh sách MSSV, bảng phân công đóng góp và tài liệu tham khảo.',
        rubric: [
          {
            criterion: 'Cấu trúc hợp lý, cân đối và mạch lạc',
            weightPercent: 10,
            maxPoints: 1.0,
            description: 'Bố cục đầy đủ các phần theo yêu cầu đề tài, phân bổ tỷ trọng cân đối, liên kết chặt chẽ.',
          },
          {
            criterion: 'Nội dung đầy đủ — Diễn giải, phân tích rủi ro (C, L) & khủng hoảng (CLO1–CLO4)',
            weightPercent: 50,
            maxPoints: 5.0,
            description: 'Phân tích sâu sắc, chính xác các nhóm rủi ro, đo lường (C, L), giải pháp 4T và kế hoạch khủng hoảng 4W.',
          },
          {
            criterion: 'Nội dung đầy đủ — Lập luận chặt chẽ, logic & minh chứng xác thực',
            weightPercent: 20,
            maxPoints: 2.0,
            description: 'Lập luận hoàn toàn chặt chẽ, logic, dẫn chứng số liệu thực tế có trích dẫn nguồn đáng tin cậy.',
          },
          {
            criterion: 'Nội dung đầy đủ — Kết luận & Khuyến nghị quản trị phù hợp',
            weightPercent: 10,
            maxPoints: 1.0,
            description: 'Kết luận súc tích, tổng hợp đúng trọng tâm và đưa ra khuyến nghị khả thi cho doanh nghiệp.',
          },
          {
            criterion: 'Hình thức trình bày chuẩn mực (font, căn lề, format, chính tả) & Liêm chính AI-1 (CLO5)',
            weightPercent: 10,
            maxPoints: 1.0,
            description: 'Định dạng nhất quán, không lỗi chính tả, trích dẫn đầy đủ và tuân thủ nghiêm chính sách AI-1.',
          },
        ],
      },
      estimatedMinutes: 60,
      sortOrder: 5,
    },
    {
      ...baseItem,
      id: 'rsk_i06_final_quiz',
      moduleId: 'rsk_m06',
      itemType: 'PRACTICE_QUIZ',
      title: 'Đề Ôn tập Tổng hợp Cuối kỳ Quản trị Rủi ro (15 câu bao phủ 6 Chương • 20 phút)',
      summary:
        'Bài kiểm tra tổng hợp 15 câu hỏi bao phủ toàn bộ 6 Chương và 5 CLOs của học phần 078214. Đạt >= 60% để hoàn thành điều kiện cấp Chứng nhận Khóa học Mở.',
      contentText: '',
      config: {
        timeLimitMinutes: 20,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'rsk_qf_01',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1: Rủi ro và Quản trị Rủi ro',
            content: 'Theo chuẩn ISO 31000, định nghĩa "tác động của sự bất định lên các mục tiêu" hàm ý điều gì quan trọng nhất đối với nhà quản trị?',
            options: [
              { id: 'a', text: 'Rủi ro có tính hai mặt — vừa có thể là mối đe dọa gây tổn thất, vừa có thể là cơ hội tăng trưởng nếu quản trị chủ động' },
              { id: 'b', text: 'Rủi ro chỉ bao gồm các sự cố cháy nổ và tai nạn lao động' },
              { id: 'c', text: 'Mọi doanh nghiệp phải giảm rủi ro về đúng bằng 0 mới được kinh doanh' },
              { id: 'd', text: 'Rủi ro không liên quan gì đến mục tiêu chiến lược' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Quan điểm quản trị rủi ro hiện đại nhìn nhận rủi ro theo cả hai chiều Downside (Threat) và Upside (Opportunity).',
          },
          {
            id: 'rsk_qf_02',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1: Rủi ro và Quản trị Rủi ro',
            content: 'Sự khác biệt giữa Rủi ro Vốn có (Inherent Risk) và Rủi ro Còn lại (Residual Risk) là gì?',
            options: [
              { id: 'a', text: 'Inherent Risk là mức rủi ro trước khi có kiểm soát; Residual Risk là mức rủi ro còn lại sau khi đã áp dụng các biện pháp kiểm soát' },
              { id: 'b', text: 'Residual Risk luôn lớn gấp đôi Inherent Risk' },
              { id: 'c', text: 'Inherent Risk chỉ tồn tại sau khi đã mua bảo hiểm 100%' },
              { id: 'd', text: 'Hai khái niệm hoàn toàn giống nhau' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Kiểm soát rủi ro giúp giảm Inherent Risk xuống mức Residual Risk nằm trong giới hạn Khẩu vị Rủi ro (Risk Appetite).',
          },
          {
            id: 'rsk_qf_03',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1: Rủi ro và Quản trị Rủi ro',
            content: 'Một hệ thống máy chủ thương mại điện tử có 5% xác suất bị gián đoạn nặng trong năm gây thiệt hại 2 tỷ đồng và 20% xác suất bị gián đoạn nhẹ thiệt hại 100 triệu đồng. Tổn thất kỳ vọng hàng năm E[L] là bao nhiêu?',
            options: [
              { id: 'a', text: '120 triệu đồng' },
              { id: 'b', text: '2,1 tỷ đồng' },
              { id: 'c', text: '100 triệu đồng' },
              { id: 'd', text: '20 triệu đồng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'E[L] = (0,05 × 2.000 triệu) + (0,20 × 100 triệu) = 100 + 20 = 120 triệu đồng.',
          },
          {
            id: 'rsk_qf_04',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2: Quản trị Rủi ro Chiến lược',
            content: 'Việc một đối thủ mới xuất hiện với mô hình kinh doanh hoàn toàn khác biệt, cấu trúc chi phí thấp hơn 40% và nhanh chóng hút mất khách hàng của toàn ngành thuộc loại rủi ro chiến lược nào?',
            options: [
              { id: 'a', text: 'Rủi ro Xuất hiện Đối thủ Độc đáo Bất khả Chiến bại (Unbeatable Unique Competitor)' },
              { id: 'b', text: 'Rủi ro Tỷ giá giao dịch' },
              { id: 'c', text: 'Rủi ro Thiên tai thuần túy' },
              { id: 'd', text: 'Rủi ro Chứng từ L/C' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Đây là một trong 7 rủi ro chiến lược cốt lõi của Slywotzky (ví dụ điển hình là Amazon đối với bán lẻ sách truyền thống).',
          },
          {
            id: 'rsk_qf_05',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2: Quản trị Rủi ro Chiến lược',
            content: 'Bài học cốt lõi từ cách Tsutaya (Nhật Bản) chuyển hóa Rủi ro Khách hàng và sự suy thoái của ngành băng đĩa/sách giấy là gì?',
            options: [
              { id: 'a', text: 'Kết hợp nền tảng dữ liệu hành vi khách hàng (thẻ T-Card) với việc biến nhà sách thành không gian trải nghiệm phong cách sống (Lifestyle Destination)' },
              { id: 'b', text: 'Cố giữ nguyên mô hình cho thuê băng đĩa cũ và không thu thập dữ liệu khách hàng' },
              { id: 'c', text: 'Đóng cửa toàn bộ hệ thống cửa hàng vật lý trong 1 tháng' },
              { id: 'd', text: 'Tăng giá cho thuê đĩa lên gấp 5 lần' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tsutaya đã biến mối đe dọa suy thoái ngành bán lẻ truyền thống thành lợi thế dữ liệu và không gian trải nghiệm độc đáo.',
          },
          {
            id: 'rsk_qf_06',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3: Môi trường Văn hóa & Rủi ro',
            content: 'Thành tố nào sau đây KHÔNG nằm trong 6 thành tố cơ bản của môi trường văn hóa?',
            options: [
              { id: 'a', text: 'Thuế suất chống bán phá giá' },
              { id: 'b', text: 'Ngôn ngữ (lời nói và phi lời nói)' },
              { id: 'c', text: 'Tôn giáo và tín ngưỡng' },
              { id: 'd', text: 'Phong tục tập quán, giá trị và thẩm mỹ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thuế suất chống bán phá giá thuộc môi trường pháp lý – thương mại, không thuộc 6 thành tố văn hóa.',
          },
          {
            id: 'rsk_qf_07',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Môi trường Văn hóa & Rủi ro',
            content: 'Để hạn chế rủi ro hiểu nhầm cam kết khi đàm phán giữa doanh nghiệp từ văn hóa Ngữ cảnh Cao và đối tác từ văn hóa Ngữ cảnh Thấp, biện pháp đơn giản mà hiệu quả nhất sau mỗi cuộc họp là gì?',
            options: [
              { id: 'a', text: 'Gửi Biên bản ghi nhớ (Minutes of Meeting / Written Recap) xác nhận rõ các điểm đã thống nhất và các điểm còn mở để hai bên cùng xác nhận bằng văn bản' },
              { id: 'b', text: 'Chỉ ghi nhớ bằng lời nói để giữ không khí thân mật' },
              { id: 'c', text: 'Không bao giờ đặt câu hỏi xác nhận lại vì sợ mất lịch sự' },
              { id: 'd', text: 'Dùng tiếng lóng địa phương trong mọi email trao đổi' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Văn bản xác nhận sau họp giúp xóa bỏ khoảng mờ diễn giải giữa hai phong cách giao tiếp khác biệt.',
          },
          {
            id: 'rsk_qf_08',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4: Rủi ro Pháp lý, Chính trị & Kinh tế',
            content: 'Chính phủ nước sở tại ban hành lệnh kiểm soát ngoại hối cấm tất cả các doanh nghiệp nước ngoài chuyển lợi nhuận về nước thuộc loại rủi ro nào?',
            options: [
              { id: 'a', text: 'Rủi ro Chính trị Vĩ mô (Macro Political Risk)' },
              { id: 'b', text: 'Rủi ro Chính trị Vi mô (Micro Political Risk)' },
              { id: 'c', text: 'Rủi ro Đạo đức cá nhân' },
              { id: 'd', text: 'Rủi ro Thẩm mỹ bao bì' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Biện pháp áp dụng diện rộng lên toàn bộ doanh nghiệp nước ngoài tại quốc gia đó là Rủi ro Chính trị Vĩ mô.',
          },
          {
            id: 'rsk_qf_09',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4: Rủi ro Pháp lý, Chính trị & Kinh tế',
            content: 'Một doanh nghiệp xuất khẩu cà phê dự kiến thu về 300.000 USD sau 90 ngày. Tỷ giá lúc ký hợp đồng là 25.200 VND/USD, nhưng đến ngày nhận tiền giảm còn 24.700 VND/USD. Doanh nghiệp bị lỗ tỷ giá giao dịch bao nhiêu nếu không phòng ngừa?',
            options: [
              { id: 'a', text: '150 triệu VND' },
              { id: 'b', text: '300 triệu VND' },
              { id: 'c', text: '50 triệu VND' },
              { id: 'd', text: 'Lãi 150 triệu VND' },
            ],
            correctOptionIds: ['a'],
            explanation: 'ΔVND = 300.000 × (24.700 − 25.200) = −150.000.000 VND (lỗ tỷ giá giao dịch 150 triệu VND).',
          },
          {
            id: 'rsk_qf_10',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5: Rủi ro Kinh doanh Xuất nhập khẩu',
            content: 'Điều khoản nào sau đây trong Thư tín dụng (L/C) được coi là "Điều khoản Mềm" (Soft Clause) cực kỳ rủi ro cho nhà xuất khẩu?',
            options: [
              { id: 'a', text: 'Yêu cầu xuất trình giấy chứng nhận chất lượng do chính người mua ký xác nhận thì ngân hàng mới trả tiền' },
              { id: 'b', text: 'Yêu cầu xuất trình vận đơn đường biển sạch (Clean On-Board B/L)' },
              { id: 'c', text: 'Yêu cầu xuất trình giấy chứng nhận xuất xứ C/O do cơ quan có thẩm quyền cấp' },
              { id: 'd', text: 'Ghi rõ L/C tuân thủ quy tắc UCP 600 của ICC' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Soft Clause trao quyền cản trở thanh toán trực tiếp vào tay người mua, phá vỡ bản chất bảo lãnh độc lập của L/C.',
          },
          {
            id: 'rsk_qf_11',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5: Rủi ro Kinh doanh Xuất nhập khẩu',
            content: 'Để phòng ngừa đồng thời rủi ro hàng kém chất lượng từ nhà cung cấp mới và rủi ro hư hỏng/ẩm mốc trên tàu biển khi nhập khẩu lô hạt điều thô theo điều kiện CIF, doanh nghiệp nhập khẩu nên áp dụng cặp giải pháp nào?',
            options: [
              { id: 'a', text: 'Thuê giám định độc lập trước khi xếp hàng (Pre-shipment Inspection) và yêu cầu người bán mua bảo hiểm mọi rủi ro ICC (A)' },
              { id: 'b', text: 'Thanh toán 100% T/T trả trước và chấp nhận bảo hiểm mặc định ICC (C)' },
              { id: 'c', text: 'Không ký hợp đồng văn bản và không mua bảo hiểm' },
              { id: 'd', text: 'Chỉ kiểm tra hàng sau khi đã trả đủ tiền và tàu đã rời đi 3 tháng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Giám định trước xếp hàng kiểm soát rủi ro gian lận chất lượng tại nguồn; bảo hiểm ICC (A) bảo vệ rủi ro ẩm mốc/hư hỏng trên biển.',
          },
          {
            id: 'rsk_qf_12',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 6: Khủng hoảng & Quản trị Khủng hoảng',
            content: 'Trong Khung 4W của Quản trị Khủng hoảng, chữ "WHO" yêu cầu Ban Quản trị Khủng hoảng (CMT) xác định hai nhóm đối tượng cốt lõi nào?',
            options: [
              { id: 'a', text: 'Các bên liên quan bị ảnh hưởng (ưu tiên nạn nhân/khách hàng) và Người chịu trách nhiệm xử lý / Người phát ngôn duy nhất' },
              { id: 'b', text: 'Chỉ duy nhất danh sách cổ đông lớn' },
              { id: 'c', text: 'Chỉ đối thủ cạnh tranh trong ngành' },
              { id: 'd', text: 'Chỉ nhà cung cấp văn phòng phẩm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'WHO xác định rõ ai bị ảnh hưởng cần bảo vệ trước tiên và ai có thẩm quyền điều phối – phát ngôn chính thức.',
          },
          {
            id: 'rsk_qf_13',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6: Khủng hoảng & Quản trị Khủng hoảng',
            content: 'Bài học quản trị khủng hoảng kinh điển từ sự cố thuốc Tylenol (1982) của Johnson & Johnson là gì?',
            options: [
              { id: 'a', text: 'Đặt an toàn tính mạng người tiêu dùng lên trên lợi nhuận ngắn hạn, chủ động thu hồi toàn quốc, truyền thông minh bạch và cải tiến bao bì chống giả mạo' },
              { id: 'b', text: 'Phủ nhận trách nhiệm và giữ im lặng trong 3 tuần đầu tiên' },
              { id: 'c', text: 'Giảm giá 50% các chai thuốc còn tồn kho để bán hết nhanh' },
              { id: 'd', text: 'Đổ lỗi hoàn toàn cho hệ thống siêu thị bán lẻ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Hành động quyết đoán, minh bạch và lấy an toàn cộng đồng làm trung tâm đã biến khủng hoảng Tylenol thành hình mẫu xây dựng lòng tin thương hiệu.',
          },
          {
            id: 'rsk_qf_14',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6: Khủng hoảng & Quản trị Khủng hoảng',
            content: 'Trong quy trình Quản trị Khủng hoảng 3 giai đoạn, việc lập danh sách KRI cảnh báo sớm, thành lập CMT và diễn tập tình huống giả định thuộc giai đoạn nào?',
            options: [
              { id: 'a', text: 'Giai đoạn TRƯỚC khủng hoảng (Pre-Crisis — Phòng ngừa & Sẵn sàng)' },
              { id: 'b', text: 'Giai đoạn TRONG khủng hoảng (During Crisis)' },
              { id: 'c', text: 'Giai đoạn SAU khủng hoảng (Post-Crisis)' },
              { id: 'd', text: 'Giai đoạn thanh lý tài sản doanh nghiệp' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Mọi hoạt động chuẩn bị năng lực, lập kế hoạch và diễn tập đều nằm ở giai đoạn Pre-Crisis để sẵn sàng khi có biến cố.',
          },
          {
            id: 'rsk_qf_15',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1–6: Đạo đức & Trách nhiệm Quản trị Rủi ro (CLO5)',
            content: 'Hành vi nào sau đây VI PHẠM chuẩn mực đạo đức nghề nghiệp và trách nhiệm trong Quản trị Rủi ro (CLO5)?',
            options: [
              { id: 'a', text: 'Cố tình che giấu dữ liệu rủi ro sản phẩm lỗi để đạt thưởng doanh số ngắn hạn và bịa đặt số liệu đánh giá (C, L) trong báo cáo quản trị' },
              { id: 'b', text: 'Báo cáo trung thực các dấu hiệu cảnh báo sớm (KRI) ngay cả khi đó là tin xấu với cấp trên' },
              { id: 'c', text: 'Tuân thủ chính sách liêm chính AI-1 và trích dẫn minh bạch nguồn số liệu quốc tế' },
              { id: 'd', text: 'Chủ động phòng ngừa rủi ro hối lộ bằng Quy tắc ứng xử (Code of Conduct)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Che giấu rủi ro và làm sai lệch dữ liệu đánh giá là nguyên nhân gốc của nhiều cuộc khủng hoảng lớn (như 2007–2009 hay Dieselgate), vi phạm nghiêm trọng đạo đức nghề nghiệp CLO5.',
          },
        ],
      },
      estimatedMinutes: 20,
      sortOrder: 6,
    },
  ];

  const announcements: LmsAnnouncement[] = [
    {
      id: 'rsk_ann_1',
      classId: RISK_COURSE_ID,
      authorName: 'Ban biên tập VNEconomics',
      title: 'Chào mừng đến với Khóa học Mở: Quản trị Rủi ro (078214) — Chuẩn v2.2',
      content:
        'Khóa học Quản trị Rủi ro (/lms/RISK01 • 2 Tín chỉ • 6 Chương • 100 giờ) đã sẵn sàng với trọn bộ 12 bài giảng chuyên sâu, 6 video học thuật quốc tế, 36 thẻ Flashcards song ngữ, 51 câu hỏi trắc nghiệm có giải thích chi tiết (bao gồm Đề Tổng hợp 15 câu • 20 phút) và 2 bài tập dự án theo chuẩn Rubric Thuyết trình (20%) & Tiểu luận (50%). Chúc bạn học tập hiệu quả!',
      isPinned: true,
      createdAt: now,
    },
    {
      id: 'rsk_ann_2',
      classId: RISK_COURSE_ID,
      authorName: 'Ban biên tập VNEconomics',
      title: 'Lưu ý Chính sách Liêm chính Học thuật (Mức AI-1) & Quy chế Đánh giá 30–20–50',
      content:
        'Học phần 078214 áp dụng cơ cấu điểm 30% Thảo luận – 20% Thuyết trình Nhóm – 50% Tiểu luận Nhóm Cuối kỳ. Khi thực hiện bài nộp, sinh viên tuân thủ mức AI-1 (tự phân tích tình huống, tự tính toán ma trận rủi ro C, L, không dùng AI viết hộ) và trích dẫn minh bạch nguồn tài liệu.',
      isPinned: false,
      createdAt: now,
    },
  ];

  return { lmsClass, modules, items, announcements };
}
