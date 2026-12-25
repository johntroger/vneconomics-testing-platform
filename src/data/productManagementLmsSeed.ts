import type {
  LmsAnnouncement,
  LmsClass,
  LmsItem,
  LmsModule,
} from '../types/lms.ts';

export const PROD_COURSE_ID = 'public_lms_prod_077467';
export const PROD_JOIN_CODE = 'PROD01';

/**
 * Khóa học Mở Miễn phí: Quản trị và Phát triển Sản phẩm (Product Innovation Management — Mã HP: 077467)
 * Biên soạn theo Chuẩn VNEconomics LMS v2.2:
 * - Bám sát 100% Đề cương học phần 077467 (3 Tín chỉ • 150 giờ: 45g lý thuyết + 105g tự học • 8 Tuần • 8 Chương • 6 CLOs)
 * - 16 bài giảng ngắn (2 bài/chương, >= 1.500 từ/chương) tích hợp KaTeX (BCG, Scoring Model, BEP, ATAR, Cannibalization, NPS/CSAT)
 * - 8 video YouTube oEmbed 200 OK + 6 cổng OER 200 OK
 * - 48 Flashcards + 63 câu Quiz tính giờ (8 Quiz chương + Đề Tổng hợp 15 câu • 20 phút) + 2 Bài tập Rubric (RUB018b 30% & RUB019b 50%, AI-1)
 */
export function buildProductManagementDemoSeed(
  now: string = new Date().toISOString()
): {
  lmsClass: LmsClass;
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
} {
  const lmsClass: LmsClass = {
    id: PROD_COURSE_ID,
    ownerId: 'SYSTEM_VNE_OPEN',
    courseId: '077467',
    title: 'Quản trị và Phát triển Sản phẩm (077467) — Khóa học Mở Miễn phí',
    description:
      'Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 077467 • 3 Tín chỉ • 150 giờ • 8 Tuần • 8 Chương). Trang bị trọn vẹn tư duy và công cụ Quản trị & Phát triển Sản phẩm từ cấu trúc 3 cấp độ sản phẩm, quản trị danh mục – dòng sản phẩm (BCG, Width/Length/Depth), thiết kế và quản trị thương hiệu (CBBE), quản trị chất lượng – dịch vụ bổ trợ (8 chiều kích Garvin, TQM, QFD), phát triển sản phẩm mới (Stage-Gate, Design Thinking, PLC), xây dựng – sàng lọc ý tưởng (SCAMPER, R-W-W, Prototype), tung sản phẩm ra thị trường (GTM, ATAR, BEP) đến thiết kế Chân dung Khách hàng (Buyer Persona) và Hành trình Trải nghiệm Khách hàng.',
    semester: '3 Tín chỉ • 150 giờ • Miễn phí',
    joinCode: PROD_JOIN_CODE,
    coverTheme: 'royal-violet',
    enrollmentMode: 'OPEN_CATALOG',
    status: 'PUBLISHED',
    allowQa: true,
    syllabus: {
      instructorName: 'Ban biên tập VNEconomics',
      instructorTitle: 'Hệ thống Học tập Mở VNEconomics',
      contactEmail: 'info.vneconomics@gmail.com',
      officeHours: '45 giờ lý thuyết + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)',
      learningOutcomes: [
        'CLO1 (K1): Áp dụng kiến thức cơ bản về cấu thành sản phẩm, dòng sản phẩm và tập hợp sản phẩm vào phân tích sản phẩm của doanh nghiệp.',
        'CLO2 (K3): Phân tích tình hình quản trị sản phẩm của doanh nghiệp.',
        'CLO3 (K4): Thực hiện chiến lược và kế hoạch quản trị sản phẩm của doanh nghiệp.',
        'CLO4 (S1): Xây dựng chiến lược truyền thông và kế hoạch hành động phù hợp với mục tiêu quản trị sản phẩm.',
        'CLO5 (S2, S3, S4): Thực hiện chiến lược và kế hoạch quản trị sản phẩm trong bối cảnh doanh nghiệp.',
        'CLO6 (A1, A2): Thể hiện ý thức trách nhiệm đối với công việc và thái độ tích cực trong học tập, phát triển bản thân.',
      ],
      gradingWeights: {
        quizPercent: 50,
        assignmentPercent: 30,
        completionPercent: 20,
      },
      certificateEnabled: true,
      certificateMinCompletion: 75,
      certificateMinScore10: 4.0,
      weeklySchedule: [
        { week: 'Tuần 1 (25g)', topic: 'Chương 1: Khái quát về Quản trị Sản phẩm', activity: 'Cơ cấu tổ chức Marketing, vai trò Product Manager & yếu tố biến động (5g LT + 20g TH)' },
        { week: 'Tuần 2 (15g)', topic: 'Chương 2: Xây dựng Chiến lược Sản phẩm', activity: '3 cấp độ sản phẩm, Dòng & Tập hợp sản phẩm, Ma trận BCG & các bước hoạch định (5g LT + 10g TH)' },
        { week: 'Tuần 3 (25g)', topic: 'Chương 3: Thiết kế và Quản trị Thương hiệu Sản phẩm', activity: 'Tài sản thương hiệu CBBE, kiến trúc thương hiệu, mở rộng dòng & nhận diện (5g LT + 20g TH)' },
        { week: 'Tuần 4 (15g)', topic: 'Chương 4: Quản trị Chất lượng và Dịch vụ Sản phẩm', activity: '8 chiều kích Garvin, QFD, TQM/Six Sigma/ISO 9001 & dịch vụ bổ trợ – bao gói (5g LT + 10g TH)' },
        { week: 'Tuần 5 (15g)', topic: 'Chương 5: Phát triển Sản phẩm mới & Chu kỳ sống Sản phẩm', activity: 'Phân loại sản phẩm mới, Stage-Gate, Design Thinking/MVP & quản trị PLC (5g LT + 10g TH)' },
        { week: 'Tuần 6 (15g)', topic: 'Chương 6: Xây dựng và Lựa chọn Ý tưởng Sản phẩm mới', activity: 'SCAMPER, VoC, chấm điểm sàng lọc R-W-W, Concept Test, Prototype & thử nghiệm (5g LT + 10g TH)' },
        { week: 'Tuần 7 (15g)', topic: 'Chương 7: Tung Sản phẩm ra Thị trường & Thuyết trình RUB018b (30%)', activity: 'Go-to-Market (GTM), Rogers Diffusion, mô hình ATAR, BEP & Thuyết trình nhóm (5g LT + 10g TH)' },
        { week: 'Tuần 8 (25g)', topic: 'Chương 8: Chân dung Khách hàng, Hành trình Trải nghiệm & Tiểu luận RUB019b (50%)', activity: 'Buyer Persona, Empathy Map, Customer Journey Map, Tiểu luận cuối kỳ & Đề Tổng hợp 15 câu (10g LT + 15g TH)' },
      ],
      capstoneScenario: {
        title: 'Dự án Phân tích Quản trị Danh mục & Phát triển Sản phẩm mới cho Doanh nghiệp tại Việt Nam',
        description:
          'Sinh viên làm việc theo nhóm (4–6 thành viên) chọn 01 doanh nghiệp thực tế tại Việt Nam (ví dụ: Vinamilk, Masan Consumer, Biti’s, Cocoon, VinFast, Highlands Coffee hoặc một thương hiệu công nghệ/FMCG) để phân tích thực trạng cấu trúc sản phẩm – danh mục – thương hiệu – chất lượng, xây dựng Chân dung Khách hàng (Buyer Persona) & Hành trình Trải nghiệm, đồng thời đề xuất trọn bộ kế hoạch phát triển và tung 01 sản phẩm mới ra thị trường (Ý tưởng → Sàng lọc → Prototype → GTM → Dự báo ATAR/BEP).',
        deliverables: [
          'Thuyết trình Nhóm Chương 7 (RUB018b — 30%): 7 tiêu chí chuẩn hóa bao phủ CLO1–CLO6 kèm slide trực quan và phản biện Q&A',
          'Tiểu luận Nhóm Cuối kỳ Chương 8 (RUB019b — 50%): Báo cáo học thuật trọn vẹn 6 tiêu chí (CLO1–CLO6), trích dẫn tối thiểu 5 tài liệu tham khảo và tuân thủ AI-1',
          'Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 8 chương • 20 phút • Đạt ≥ 60%)',
        ],
      },
      resourcePortals: [
        { name: 'OpenStax — Principles of Marketing (CC-BY 4.0)', url: 'https://openstax.org/details/books/principles-marketing', category: 'Giáo trình OER' },
        { name: 'Principles of Marketing (UMN OTL)', url: 'https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing', category: 'Chiến lược Sản phẩm' },
        { name: 'OpenStax — Entrepreneurship (Đổi mới & MVP)', url: 'https://openstax.org/details/books/entrepreneurship', category: 'Phát triển Sản phẩm mới' },
        { name: 'OpenStax — Introduction to Business', url: 'https://openstax.org/details/books/introduction-business', category: 'Quản trị Chất lượng' },
        { name: 'OpenStax — Business Ethics (Đạo đức Sản phẩm)', url: 'https://openstax.org/details/books/business-ethics', category: 'Đạo đức & Tuân thủ' },
        { name: 'HubSpot Academy — Product Marketing & CX', url: 'https://academy.hubspot.com/', category: 'GTM & Buyer Persona' },
      ],
    },
    createdAt: now,
    updatedAt: now,
  };

  const modules: LmsModule[] = [
    {
      id: 'prd_m00',
      classId: PROD_COURSE_ID,
      title: 'Tổng quan & Định hướng học tập (077467)',
      description:
        'Đề cương chi tiết học phần Quản trị và Phát triển Sản phẩm (3 Tín chỉ • 150 giờ • 8 Tuần • 8 Chương), 6 CLOs, quy chế đánh giá 20–30–50 (RUB001, RUB018b, RUB019b), chính sách AI-1 và kho OER.',
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'prd_m01',
      classId: PROD_COURSE_ID,
      title: 'Chương 1: Khái quát về Quản trị Sản phẩm',
      description:
        'Tuần 1 • 25 giờ • CLO1–CLO3 • Cơ cấu tổ chức Marketing, bản chất và nội dung quản trị sản phẩm, các biến động môi trường tác động đến vai trò Product Manager và trải nghiệm khách hàng.',
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'prd_m02',
      classId: PROD_COURSE_ID,
      title: 'Chương 2: Xây dựng Chiến lược Sản phẩm',
      description:
        'Tuần 2 • 15 giờ • CLO1–CLO5 • Khái quát và quy trình xây dựng chiến lược sản phẩm, 3 cấp độ sản phẩm, quản trị Dòng & Tập hợp sản phẩm (Width/Length/Depth/Consistency) và Ma trận BCG.',
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'prd_m03',
      classId: PROD_COURSE_ID,
      title: 'Chương 3: Thiết kế và Quản trị Thương hiệu Sản phẩm',
      description:
        'Tuần 3 • 25 giờ • CLO1–CLO3 • Khái quát thương hiệu & Mô hình Tài sản thương hiệu CBBE (Keller), quyết định kiến trúc thương hiệu, mở rộng dòng/thương hiệu, Co-branding và hệ thống nhận diện.',
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'prd_m04',
      classId: PROD_COURSE_ID,
      title: 'Chương 4: Quản trị Chất lượng và Dịch vụ Sản phẩm',
      description:
        'Tuần 4 • 15 giờ • CLO1, CLO2, CLO4 • 8 chiều kích chất lượng sản phẩm (Garvin), chỉ tiêu chất lượng & QFD (House of Quality), quá trình TQM/Six Sigma/ISO 9001 và quản trị dịch vụ bổ trợ – bao gói.',
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'prd_m05',
      classId: PROD_COURSE_ID,
      title: 'Chương 5: Phát triển Sản phẩm mới & Chu kỳ sống Sản phẩm',
      description:
        'Tuần 5 • 15 giờ • CLO2–CLO6 • Phân loại 6 nhóm sản phẩm mới, chiến lược phát triển & quy trình Stage-Gate, Design Thinking/MVP và quản trị chiến lược theo 4 giai đoạn Chu kỳ sống sản phẩm (PLC).',
      sortOrder: 5,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'prd_m06',
      classId: PROD_COURSE_ID,
      title: 'Chương 6: Xây dựng và Lựa chọn Ý tưởng Sản phẩm mới',
      description:
        'Tuần 6 • 15 giờ • CLO1–CLO6 • Tạo sinh ý tưởng (SCAMPER, VoC, Open Innovation), sàng lọc bằng mô hình chấm điểm trọng số & R-W-W, phát triển khái niệm (Concept Testing), Prototype và thử nghiệm thị trường.',
      sortOrder: 6,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'prd_m07',
      classId: PROD_COURSE_ID,
      title: 'Chương 7: Tung Sản phẩm ra Thị trường',
      description:
        'Tuần 7 • 15 giờ • CLO1–CLO5 • Chiến lược Go-to-Market (GTM), Đường cong khuếch tán đổi mới Rogers, phân tích hiệu quả tài chính sản phẩm mới (BEP, ATAR, Cannibalization) + Thuyết trình Nhóm RUB018b (30%).',
      sortOrder: 7,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'prd_m08',
      classId: PROD_COURSE_ID,
      title: 'Chương 8: Chân dung Khách hàng, Hành trình Trải nghiệm & Tổng kết',
      description:
        'Tuần 8 • 25 giờ • CLO1–CLO6 • Khung Jobs-to-be-Done (JTBD), xây dựng Hồ sơ Chân dung Khách hàng (Buyer Persona), Empathy Map, Customer Journey Map + Tiểu luận Nhóm RUB019b (50%) & Đề Tổng hợp 15 câu.',
      sortOrder: 8,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
  ];

  const baseItem = {
    classId: PROD_COURSE_ID,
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
      id: 'prd_i00_guide',
      moduleId: 'prd_m00',
      itemType: 'ARTICLE',
      title: 'Hướng dẫn Lộ trình 8 Chương, Quy chế 20–30–50 & Chính sách AI-1 (077467)',
      summary:
        'Đề cương tổng thể học phần Quản trị và Phát triển Sản phẩm (3 Tín chỉ • 150 giờ • 8 Chương • 6 CLOs), cơ cấu điểm RUB001 – RUB018b – RUB019b và hướng dẫn tự học.',
      contentText: `## Chào mừng đến với Khóa học Mở: Quản trị và Phát triển Sản phẩm (077467)

**Quản trị và Phát triển Sản phẩm** (*Product Innovation Management*, Mã HP: **077467**, **3 Tín chỉ • 150 giờ**: 45 giờ lý thuyết trên lớp + 105 giờ tự học trong 8 tuần) là học phần chuyên sâu giúp sinh viên làm chủ trọn vẹn vòng đời của một sản phẩm — từ hoạch định danh mục, thiết kế thương hiệu – chất lượng cho đến đổi mới sáng tạo, sàng lọc ý tưởng, tung sản phẩm mới ra thị trường và tối ưu hóa trải nghiệm khách hàng.

### 1. Lộ trình 8 Chương (8 Tuần • 150 giờ)

| Giai đoạn | Chương & Tuần | Trọng tâm học thuật | Chuẩn đầu ra |
| --- | --- | --- | --- |
| **Nền tảng & Danh mục** | Chương 1–2 (Tuần 1–2) | Vai trò Product Manager, cấu trúc tổ chức Marketing; 3 cấp độ sản phẩm, Tập hợp/Dòng sản phẩm & Ma trận BCG | CLO1–CLO5 |
| **Thương hiệu & Chất lượng** | Chương 3–4 (Tuần 3–4) | Tài sản thương hiệu CBBE, Kiến trúc thương hiệu & nhận diện; 8 chiều kích chất lượng Garvin, QFD, TQM & dịch vụ bổ trợ | CLO1–CLO4 |
| **Đổi mới & Phát triển SP mới** | Chương 5–6 (Tuần 5–6) | Quy trình Stage-Gate, Design Thinking/MVP, Chu kỳ sống sản phẩm (PLC); Tạo ý tưởng SCAMPER, sàng lọc R-W-W & Thử nghiệm | CLO1–CLO6 |
| **Tung thị trường & Chân dung KH** | Chương 7–8 (Tuần 7–8) | Kế hoạch Go-to-Market, dự báo ATAR & BEP; Buyer Persona & Customer Journey Map + **RUB018b (30%)** + **RUB019b (50%)** | CLO1–CLO6 |

### 2. Cơ cấu Đánh giá Chuẩn Đề cương (**QU_QC98_30-20-50_TL/BTL**)

- **Chuyên cần (20% — **RUB001**):** Đi học đầy đủ, đúng giờ (50%) và tích cực chuẩn bị bài, phát biểu xây dựng bài (50%) — đo lường **CLO6**.
- **Thuyết trình Nhóm (30% — **RUB018b**, Tuần 7–8):** Chấm theo 7 tiêu chí chuẩn hóa (Vận dụng lý thuyết sản phẩm 15% + Phân tích thực trạng có số liệu 20% + Trình bày kế hoạch 4 bước 15% + Chân dung & hành trình KH 15% + Cấu trúc slide & trình bày 15% + Trả lời Q&A 10% + Phối hợp nhóm 10%).
- **Tiểu luận Nhóm Cuối kỳ (50% — **RUB019b**) kết hợp Đề Ôn tập Tổng hợp 15 câu:** Báo cáo hoàn chỉnh chấm theo 6 tiêu chí (Cơ sở lý thuyết 15% + Phân tích thực trạng 20% + Đề xuất chiến lược phát triển SP 20% + Thiết kế trải nghiệm KH 15% + Trình bày lập luận 15% + Trách nhiệm, trung thực & ≥ 5 tài liệu tham khảo 15%).
- **Điều kiện đạt học phần & cấp chứng nhận LMS:** Tham dự ≥ 80% số buổi, hoàn thành ≥ 75% hoạt động LMS và đạt điểm tổng kết tối thiểu **4,0/10**.

> [!IMPORTANT]
> **Chính sách Liêm chính Học thuật — Mức dùng AI: AI-1 (Tự thực hiện, không dùng AI viết hộ bài nộp):**
> - Trong bài Thuyết trình **RUB018b** và Tiểu luận **RUB019b**, sinh viên tự thu thập minh chứng thực tế, tính toán chỉ tiêu tài chính (ATAR, BEP, BCG) và xây dựng hồ sơ Chân dung Khách hàng; **nghiêm cấm** sao chép nội dung do AI tạo sinh hoặc bịa đặt số liệu khảo sát.
> - Mọi bài nộp phải đính kèm bảng phân công nhóm và tối thiểu **5 tài liệu tham khảo** trích dẫn chuẩn APA (**CLO6**).`,
      config: {},
      estimatedMinutes: 15,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prd_i00_oer',
      moduleId: 'prd_m00',
      itemType: 'DOCUMENT',
      title: 'Kho Giáo trình Mở OER: Principles of Marketing & Product Innovation (OpenStax)',
      summary:
        'Danh mục 6 cổng học liệu mở chuẩn quốc tế (CC-BY 4.0 / công khai hợp pháp, đã kiểm duyệt 200 OK) về chiến lược sản phẩm, đổi mới sáng tạo, quản trị chất lượng và hành trình khách hàng.',
      contentText: `### Danh mục 6 Nguồn Học liệu Mở Chính thức của Khóa học (100% Kiểm duyệt 200 OK)

1. **OpenStax — Principles of Marketing (CC-BY 4.0):** [openstax.org/details/books/principles-marketing](https://openstax.org/details/books/principles-marketing) — Nền tảng về cấu trúc sản phẩm, dòng sản phẩm, thương hiệu, bao gói và chu kỳ sống sản phẩm.
2. **Principles of Marketing (UMN Open Textbook Library):** [open.umn.edu/opentextbooks/textbooks/principles-of-marketing](https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing) — Phân tích chi tiết quy trình phát triển sản phẩm mới (NPD), sàng lọc ý tưởng và chiến lược thương mại hóa.
3. **OpenStax — Entrepreneurship:** [openstax.org/details/books/entrepreneurship](https://openstax.org/details/books/entrepreneurship) — Tư duy thiết kế (*Design Thinking*), Sản phẩm khả dụng tối thiểu (*MVP*), kiểm chứng khái niệm và đổi mới mô hình kinh doanh.
4. **OpenStax — Introduction to Business:** [openstax.org/details/books/introduction-business](https://openstax.org/details/books/introduction-business) — Quản trị chất lượng toàn diện (TQM), ISO 9001, Six Sigma và vận hành chuỗi cung ứng sản phẩm.
5. **OpenStax — Business Ethics:** [openstax.org/details/books/business-ethics](https://openstax.org/details/books/business-ethics) — Trách nhiệm an toàn sản phẩm, đạo đức đổi mới sáng tạo và phát triển bền vững (**CLO6**).
6. **HubSpot Academy — Product Marketing & CX:** [academy.hubspot.com](https://academy.hubspot.com/) — Khung thực hành xây dựng *Buyer Persona*, *Customer Journey Map* và chiến lược *Go-to-Market*.`,
      externalUrl: 'https://openstax.org/details/books/principles-marketing',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 1,
    },

    // =========================================================================
    // CHƯƠNG 1: KHÁI QUÁT VỀ QUẢN TRỊ SẢN PHẨM (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prd_i01_art1',
      moduleId: 'prd_m01',
      itemType: 'ARTICLE',
      title: 'Bài 1.1: Cơ cấu Tổ chức Marketing & Bản chất, Nội dung Quản trị Sản phẩm',
      summary:
        'Các mô hình tổ chức bộ phận Marketing – Sản phẩm trong doanh nghiệp, khái niệm và vai trò trung tâm của Nhà quản trị sản phẩm (Product Manager) cùng 5 nhóm nội dung cốt lõi.',
      contentText: `## 1. Cơ cấu Tổ chức Marketing và Vị trí của Quản trị Sản phẩm trong Doanh nghiệp

Trong doanh nghiệp hiện đại, sản phẩm là trung tâm tạo ra giá trị và dòng tiền bền vững. Tùy theo quy mô danh mục hàng hóa và đặc thù thị trường, doanh nghiệp tổ chức bộ máy Marketing và Quản trị sản phẩm theo một trong 4 mô hình phổ biến (Kotler & Armstrong, 2024; Gorchels, 2012):

| Mô hình Tổ chức | Đặc trưng cốt lõi | Ưu điểm nổi bật | Nhược điểm cần lưu ý |
| --- | --- | --- | --- |
| **1. Tổ chức theo Chức năng** (*Functional*) | Chia theo phòng ban chuyên môn: Nghiên cứu, Quảng cáo, Bán hàng, PR. | Chuyên môn hóa sâu, quản trị đơn giản, tiết kiệm chi phí. | Không có người chịu trách nhiệm cuối cùng cho từng sản phẩm khi danh mục mở rộng. |
| **2. Tổ chức theo Sản phẩm / Thương hiệu** (*Product / Brand Management*) | Mỗi **Product Manager (PM)** hoặc **Brand Manager** phụ trách trọn vẹn một sản phẩm/dòng sản phẩm. | Tập trung cao độ, phản ứng nhanh với đối thủ, đảm bảo không sản phẩm nhỏ nào bị bỏ quên. | PM có trách nhiệm lớn nhưng ít quyền hành trực tiếp lên các phòng ban chức năng khác (dễ xung đột nguồn lực). |
| **3. Tổ chức theo Thị trường / Khách hàng** (*Market Management*) | Chia theo phân khúc khách hàng (B2B, B2C, SME, Enterprise). | Thấu hiểu sâu sắc nhu cầu đặc thù từng nhóm khách hàng. | Dễ trùng lặp tính năng sản phẩm giữa các nhóm khách hàng khác nhau. |
| **4. Tổ chức Ma trận** (*Product × Market Matrix*) | Kết hợp đồng thời Giám đốc Sản phẩm và Giám đốc Thị trường/Khu vực. | Bao quát cả chiều sâu sản phẩm lẫn chiều rộng phân khúc. | Chi phí quản lý cao, dễ nảy sinh mâu thuẫn ưu tiên ("hai sếp"). |

## 2. Khái quát về Quản trị Sản phẩm (*Product Management*)

**Quản trị sản phẩm** (*Product Management*) là quá trình hoạch định, tổ chức, phối hợp liên chức năng và kiểm soát toàn bộ vòng đời của một sản phẩm (hoặc dòng sản phẩm) — từ khi hình thành ý tưởng, nghiên cứu phát triển, định vị thương hiệu, tung ra thị trường, tối ưu tăng trưởng cho đến khi rút khỏi thị trường — nhằm đồng thời tối đa hóa **giá trị cho khách hàng** và **lợi nhuận dài hạn cho doanh nghiệp**.

Người ta thường ví **Nhà quản trị sản phẩm (*Product Manager — PM*)** là **"Mini-CEO của sản phẩm"**, đứng tại giao điểm của 3 trụ cột:
1. **Khách hàng / Trải nghiệm người dùng (*UX & Customer Needs*):** Hiểu nỗi đau (*Pain Points*) và mong muốn tiềm ẩn của người mua.
2. **Kinh doanh (*Business Viability*):** Đảm bảo mô hình doanh thu, biên lợi nhuận gộp, thị phần và tăng trưởng bền vững.
3. **Công nghệ / Sản xuất (*Technical Feasibility*):** Phối hợp chặt chẽ với R&D, Kỹ thuật, Chuỗi cung ứng để tạo ra sản phẩm khả thi về chất lượng và chi phí.

## 3. Năm Nhóm Nội dung Cốt lõi của Quản trị Sản phẩm

Theo Linda Gorchels (2012) trong *The Product Manager's Handbook*, công việc của nhà quản trị sản phẩm xoay quanh 5 trụ cột nghiệp vụ liên hoàn:
1. **Nghiên cứu thị trường & Thấu hiểu khách hàng:** Phân tích xu hướng ngành, đối thủ cạnh tranh, xây dựng chân dung khách hàng (*Buyer Persona*) và đo lường mức độ hài lòng.
2. **Hoạch định chiến lược & Danh mục sản phẩm:** Xác định định vị sản phẩm, mở rộng hoặc tinh gọn dòng sản phẩm, thiết kế kiến trúc thương hiệu và bao gói.
3. **Phát triển sản phẩm mới (*New Product Development — NPD*):** Dẫn dắt quá trình từ tạo sinh ý tưởng, sàng lọc, thiết kế nguyên mẫu (*Prototype*), thử nghiệm thị trường đến thương mại hóa.
4. **Phối hợp liên phòng ban & Lập kế hoạch Go-to-Market:** Làm việc với R&D, Sản xuất, Tài chính, Pháp chế, Sales và Truyền thông để đồng bộ thông điệp và lịch trình tung hàng.
5. **Theo dõi hiệu quả kinh doanh (P&L) & Quản trị vòng đời:** Giám sát doanh thu, biên lợi nhuận, tỷ lệ giữ chân khách hàng (*Retention Rate*), cải tiến liên tục và quyết định loại bỏ sản phẩm suy thoái.

> [!EXAMPLE]
> **Tình huống thực tiễn — Mô hình Brand/Product Manager tại Masan Consumer & Unilever Việt Nam:**
> Tại các tập đoàn FMCG lớn như Unilever hay Masan Consumer, mỗi nhãn hàng chủ lực (ví dụ: *Chinsu*, *Omachi*, *Sunlight*, *Omo*) đều có đội ngũ **Brand / Product Manager** chịu trách nhiệm trọn vẹn bảng lãi lỗ (P&L) của dòng sản phẩm đó. PM không trực tiếp vận hành nhà máy hay chạy quảng cáo, nhưng đóng vai trò "nhạc trưởng" kết nối phòng R&D cải tiến công thức, phòng Cung ứng đảm bảo nguyên liệu và phòng Trade Marketing đưa sản phẩm lên kệ siêu thị đúng mùa cao điểm.

> [!TIP]
> Phân biệt thật rõ **Quản trị Sản phẩm (*Product Management*)** với **Quản trị Dự án (*Project Management*)**: Dự án có điểm bắt đầu và kết thúc cố định (tập trung trả lời *"Làm như thế nào và đúng tiến độ không?"*), còn Quản trị Sản phẩm kéo dài suốt vòng đời sản phẩm trên thị trường (tập trung trả lời *"Làm sản phẩm GÌ, cho AI và TẠI SAO mang lại giá trị?"*).
> Nguồn: Linda Gorchels (2012), *The Product Manager's Handbook*, McGraw-Hill; OpenStax *Principles of Marketing*.

> [!WARNING]
> **Sai lầm phổ biến của Product Manager mới vào nghề:** Quá say mê tính năng kỹ thuật của sản phẩm (*Product-centric / Feature Factory*) mà quên kiểm chứng xem khách hàng có thực sự sẵn sàng trả tiền cho tính năng đó hay không — đây là nguyên nhân hàng đầu khiến hơn 40% sản phẩm mới thất bại ngay năm đầu tiên.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prd_i01_art2',
      moduleId: 'prd_m01',
      itemType: 'ARTICLE',
      title: 'Bài 1.2: Những Thay đổi Ảnh hưởng đến Quản trị Sản phẩm & Tầm quan trọng của Trải nghiệm Khách hàng',
      summary:
        '6 xu hướng biến động định hình lại ngành Quản trị sản phẩm hiện đại (AI, rút ngắn vòng đời, kinh tế xanh ESG, dữ liệu) và vai trò chiến lược của phân loại & hành trình trải nghiệm khách hàng.',
      contentText: `## 1. Sáu Xu hướng Thay đổi Mạnh mẽ Hoạt động Quản trị Sản phẩm Hiện đại

Môi trường kinh doanh thập niên 2020 đặt các nhà quản trị sản phẩm trước những biến động chưa từng có, buộc doanh nghiệp phải chuyển từ tư duy quản trị tĩnh sang tư duy thích nghi linh hoạt (*Agile Product Management*):

1. **Vòng đời sản phẩm ngày càng bị rút ngắn (*Shortening Product Life Cycles*):** Trước đây một mẫu điện thoại, xe máy hay dòng mỹ phẩm có thể bán ổn định 5–7 năm; ngày nay chỉ sau 12–18 tháng sản phẩm đã lỗi thời trước tốc độ cải tiến của đối thủ. Doanh nghiệp buộc phải rút ngắn thời gian ra thị trường (*Time-to-Market*).
2. **Bùng nổ công nghệ số, AI và Cá nhân hóa theo dữ liệu (*Data-Driven & AI*):** Dữ liệu hành vi thời gian thực từ ứng dụng di động, thương mại điện tử và cảm biến IoT cho phép PM liên tục đo lường tính năng nào được dùng nhiều nhất, thử nghiệm A/B (*A/B Testing*) và cá nhân hóa sản phẩm cho từng phân khúc siêu nhỏ.
3. **Cạnh tranh xuyên biên giới & Sự trỗi dậy của Thương mại điện tử:** Doanh nghiệp Việt Nam không chỉ cạnh tranh với đối thủ nội địa mà còn đối đầu trực tiếp với hàng hóa từ Trung Quốc, Hàn Quốc, Mỹ ngay trên các sàn Shopee, TikTok Shop, Lazada.
4. **Áp lực Phát triển Bền vững & Kinh tế Tuần hoàn (*ESG & Green Products*):** Người tiêu dùng Gen Z và các quy định quốc tế (như bao bì tái chế, giảm phát thải carbon) yêu cầu sản phẩm phải xanh ngay từ khâu chọn nguyên liệu, sản xuất đến bao bì và tái chế sau tiêu dùng.
5. **Dịch chuyển từ "Bán sản phẩm vật lý" sang "Bán giải pháp & Thuê bao" (*Product-as-a-Service*):** Từ phần mềm (Microsoft 365, Canva), ô tô (thuê pin, cập nhật phần mềm OTA) đến máy lọc nước cho thuê — ranh giới giữa sản phẩm hữu hình và dịch vụ liên tục đang dần hòa làm một.
6. **Quyền lực khách hàng và Truyền miệng số (*Social Proof*):** Một đánh giá 1 sao hay video bóc phốt chất lượng trên TikTok có thể hủy hoại doanh số của một dòng sản phẩm chỉ trong 48 giờ, buộc quản trị sản phẩm phải gắn liền với quản trị trải nghiệm toàn diện.

## 2. Phân loại Trải nghiệm & Tầm quan trọng của Hành trình Trải nghiệm Khách hàng (CX)

Trong bối cảnh sản phẩm vật lý rất dễ bị sao chép về tính năng và giá bán, **Trải nghiệm Khách hàng (*Customer Experience — CX*)** trở thành lợi thế cạnh tranh khó sao chép nhất. Theo Pine & Gilmore (*Kinh tế Trải nghiệm*) và lý thuyết quản trị sản phẩm hiện đại, trải nghiệm khách hàng quanh một sản phẩm được phân loại theo 4 khía cạnh chính:
- **Trải nghiệm chức năng (*Functional Experience*):** Sản phẩm có giải quyết đúng, nhanh, bền và dễ sử dụng nhu cầu cốt lõi không?
- **Trải nghiệm cảm xúc (*Emotional Experience*):** Sản phẩm mang lại cảm giác tự hào, an tâm, thú vị hay gắn kết bản sắc cá nhân?
- **Trải nghiệm cảm quan (*Sensory Experience*):** Thiết kế thẩm mỹ, màu sắc, mùi hương, âm thanh mở hộp (*Unboxing*), giao diện trực quan.
- **Trải nghiệm xã hội (*Social Experience*):** Cộng đồng người dùng xoay quanh sản phẩm (ví dụ: cộng đồng chạy bộ của Biti’s Hunter, cộng đồng người dùng Apple hay VinFast).

### Vì sao Hành trình Trải nghiệm Khách hàng quyết định thành bại của Quản trị Sản phẩm?
**Hành trình khách hàng (*Customer Journey*)** trải dài qua 5 chặng liên hoàn: **Nhận biết (*Awareness*) → Cân nhắc (*Consideration*) → Mua hàng (*Purchase*) → Sử dụng & Hậu mãi (*Usage & Service*) → Trung thành & Giới thiệu (*Loyalty & Advocacy*)**.

Nếu doanh nghiệp chỉ tối ưu khâu quảng cáo để bán được hàng lần đầu nhưng bỏ rơi trải nghiệm mở hộp, hướng dẫn sử dụng rắc rối hoặc bảo hành chậm chạp, tỷ lệ mua lại sẽ sụt giảm nghiêm trọng. Ngược lại, đo lường trải nghiệm bằng các chỉ số chuẩn như **Chỉ số Hài lòng Khách hàng (*CSAT*)** và **Chỉ số Khuyến nghị Ròng (*Net Promoter Score — NPS*)**:

$$\\text{NPS} = \\%\text{Người ủng hộ (9–10 điểm)} - \\%\text{Người phản đối (0–6 điểm)}$$

giúp nhà quản trị sản phẩm phát hiện chính xác "điểm đứt gãy" (*Pain Points*) để đưa ngay vào danh sách ưu tiên cải tiến sản phẩm phiên bản tiếp theo.

> [!EXAMPLE]
> **Tình huống thực tiễn — Mỹ phẩm thuần chay Cocoon Việt Nam bứt phá nhờ xu hướng ESG & Trải nghiệm cảm quan:**
> Nắm bắt xu hướng tiêu dùng xanh và minh bạch thành phần của giới trẻ Việt Nam, **Cocoon** định vị 100% thuần chay (*Vegan*), không thử nghiệm trên động vật (đạt chứng nhận Leaping Bunny), khai thác nông sản đặc trưng Việt Nam (bí đao, cà phê Đắk Lắk, hoa hồng Cao Bằng) và triển khai chương trình thu hồi vỏ chai cũ đổi sản phẩm mới. Sự kết hợp giữa **công thức sản phẩm tốt**, **trải nghiệm cảm quan tự nhiên** và **giá trị xã hội bền vững** đã giúp Cocoon cạnh tranh sòng phẳng với các thương hiệu ngoại nhập.

> [!TIP]
> Khi thảo luận nhóm ở Chương 1 về **"Tầm quan trọng của hành trình trải nghiệm khách hàng đối với doanh nghiệp"**, hãy lấy một sản phẩm bạn vừa mua gần đây và chỉ ra **ít nhất 1 điểm chạm làm bạn ấn tượng (Moment of Delight)** và **1 điểm chạm gây khó chịu (Pain Point)** — đó chính là điểm khởi đầu thực tế nhất để đề xuất cải tiến sản phẩm!
> Nguồn: Philip Kotler, Gary Armstrong & Sridhar Balasubramanian (2024), *Principles of Marketing*, Chương 8; OpenStax *Principles of Marketing*.

> [!WARNING]
> **Đừng nhầm lẫn Dịch vụ Khách hàng (*Customer Service*) với Trải nghiệm Khách hàng (*Customer Experience — CX*):** Dịch vụ khách hàng chỉ là một lát cắt phản ứng khi khách cần hỗ trợ hoặc khiếu nại; còn CX bao trùm toàn bộ nhận thức của khách hàng từ trước khi mua, trong khi sử dụng sản phẩm cho đến sau khi sử dụng — và nhà quản trị sản phẩm phải chịu trách nhiệm thiết kế CX ngay từ trong bản vẽ sản phẩm.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prd_i01_vid',
      moduleId: 'prd_m01',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 1: Tổng quan về Quản trị Sản phẩm, Kỹ năng & Thách thức',
      summary:
        'Video tổng hợp toàn diện vai trò của Nhà quản trị sản phẩm (Product Manager), các kỹ năng cốt lõi, công cụ và thách thức thực tế trong doanh nghiệp hiện đại.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=SCtBWA-tSAA',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prd_i01_fc',
      moduleId: 'prd_m01',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 1: Khái quát Quản trị Sản phẩm & Trải nghiệm KH (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi về cơ cấu tổ chức Marketing, Product Manager, Product-as-a-Service và NPS.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'prd_fc01_1',
            front: 'Quản trị Sản phẩm (Product Management)',
            back: 'Quá trình hoạch định, tổ chức, phối hợp liên chức năng và kiểm soát toàn bộ vòng đời sản phẩm từ ý tưởng đến loại bỏ nhằm tối đa hóa giá trị khách hàng và lợi nhuận doanh nghiệp.',
            hint: 'Kéo dài suốt vòng đời sản phẩm, khác với Quản trị Dự án có ngày kết thúc cố định.',
          },
          {
            id: 'prd_fc01_2',
            front: 'Ba trụ cột giao điểm của Nhà quản trị Sản phẩm (PM)',
            back: 'Khách hàng / Trải nghiệm người dùng (UX), Kinh doanh (Business Viability) và Công nghệ / Sản xuất (Technical Feasibility).',
            hint: 'PM đóng vai trò "nhạc trưởng" kết nối 3 trụ cột này.',
          },
          {
            id: 'prd_fc01_3',
            front: 'Nhược điểm lớn nhất của Mô hình Tổ chức theo Sản phẩm',
            back: 'Product Manager chịu trách nhiệm P&L rất lớn cho sản phẩm nhưng lại có ít quyền lực hành chính trực tiếp lên các phòng ban chức năng khác (R&D, Sales, Sản xuất).',
            hint: 'Đòi hỏi kỹ năng lãnh đạo bằng tầm ảnh hưởng (Influence without authority).',
          },
          {
            id: 'prd_fc01_4',
            front: 'Bẫy "Nhà máy Tính năng" (Feature Factory)',
            back: 'Sai lầm khi đội ngũ sản phẩm liên tục bổ sung thật nhiều tính năng kỹ thuật mà không kiểm chứng giá trị thực sự hoặc mức độ sẵn sàng chi trả của khách hàng.',
            hint: 'Biểu hiện của tư duy trọng sản phẩm (Product-centric) thay vì trọng khách hàng.',
          },
          {
            id: 'prd_fc01_5',
            front: 'Bốn khía cạnh Trải nghiệm Khách hàng quanh Sản phẩm',
            back: 'Trải nghiệm chức năng (Functional), Trải nghiệm cảm xúc (Emotional), Trải nghiệm cảm quan (Sensory) và Trải nghiệm xã hội (Social).',
            hint: 'Giúp sản phẩm thoát khỏi cuộc chiến cạnh tranh giá thuần túy.',
          },
          {
            id: 'prd_fc01_6',
            front: 'Chỉ số Khuyến nghị Ròng (Net Promoter Score — NPS)',
            back: 'NPS = % Người ủng hộ (chấm 9–10 điểm) − % Người phản đối (chấm 0–6 điểm); đo lường mức độ trung thành và sẵn sàng giới thiệu sản phẩm.',
            hint: 'Nhóm chấm 7–8 điểm là nhóm Trung lập (Passives) không cộng/trừ trực tiếp.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prd_i01_quiz',
      moduleId: 'prd_m01',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 1: Khái quát về Quản trị Sản phẩm (6 câu)',
      summary: 'Kiểm tra hiểu biết về cơ cấu tổ chức Marketing, vai trò PM, xu hướng biến động và trải nghiệm khách hàng.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prd_q01_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1: Khái quát về Quản trị Sản phẩm',
            content: 'Nhà quản trị sản phẩm (Product Manager — PM) đứng tại giao điểm phối hợp của 3 trụ cột nào trong doanh nghiệp?',
            options: [
              { id: 'a', text: 'Khách hàng (UX), Kinh doanh (Business) và Công nghệ / Sản xuất (Tech)' },
              { id: 'b', text: 'Kế toán thuế, Bảo vệ an ninh và Hành chính văn thư' },
              { id: 'c', text: 'Chỉ làm việc độc lập trong phòng Quảng cáo' },
              { id: 'd', text: 'Chỉ phụ trách kiểm đếm hàng tồn kho cuối tháng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'PM kết nối nhu cầu khách hàng, mục tiêu kinh doanh/lợi nhuận và khả năng thực thi công nghệ – sản xuất.',
          },
          {
            id: 'prd_q01_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1: Khái quát về Quản trị Sản phẩm',
            content: 'Ưu điểm nổi bật nhất của mô hình tổ chức Marketing theo Sản phẩm / Thương hiệu (Product/Brand Management) là gì?',
            options: [
              { id: 'a', text: 'Giảm hoàn toàn nhu cầu phối hợp giữa các phòng ban' },
              { id: 'b', text: 'Mỗi dòng sản phẩm có người chịu trách nhiệm chuyên biệt, phản ứng nhanh với thị trường và không bị bỏ quên' },
              { id: 'c', text: 'Loại bỏ hoàn toàn chi phí nghiên cứu thị trường' },
              { id: 'd', text: 'Chỉ phù hợp cho doanh nghiệp bán duy nhất 1 sản phẩm' },
            ],
            correctOptionIds: ['b'],
            explanation: 'Giao từng Product/Brand Manager phụ trách riêng giúp đảm bảo mọi sản phẩm trong danh mục đều được tập trung nguồn lực và phản ứng linh hoạt.',
          },
          {
            id: 'prd_q01_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1: Khái quát về Quản trị Sản phẩm',
            content: 'Điểm khác biệt cốt lõi giữa Quản trị Sản phẩm (Product Management) và Quản trị Dự án (Project Management) là gì?',
            options: [
              { id: 'a', text: 'Quản trị Dự án tập trung vào phạm vi – tiến độ có điểm kết thúc rõ ràng; Quản trị Sản phẩm tập trung tối ưu giá trị và vòng đời sản phẩm liên tục' },
              { id: 'b', text: 'Quản trị Sản phẩm không bao giờ quan tâm đến doanh thu hay khách hàng' },
              { id: 'c', text: 'Hai khái niệm hoàn toàn giống hệt nhau trong mọi doanh nghiệp' },
              { id: 'd', text: 'Quản trị Dự án chỉ tồn tại trong ngành nông nghiệp' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Project Management trả lời "làm đúng tiến độ/ngân sách", còn Product Management chịu trách nhiệm lâu dài về giá trị khách hàng và kết quả kinh doanh suốt vòng đời sản phẩm.',
          },
          {
            id: 'prd_q01_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1: Khái quát về Quản trị Sản phẩm',
            content: 'Xu hướng nào sau đây đang buộc các doanh nghiệp phải đẩy mạnh mô hình "Kinh tế Tuần hoàn" và sản phẩm thuần chay/tái chế ngay từ khâu thiết kế?',
            options: [
              { id: 'a', text: 'Áp lực phát triển bền vững (ESG) và tiêu dùng xanh của thế hệ khách hàng mới' },
              { id: 'b', text: 'Vòng đời sản phẩm kéo dài lên 50 năm không thay đổi' },
              { id: 'c', text: 'Sự biến mất hoàn toàn của thương mại điện tử' },
              { id: 'd', text: 'Khách hàng không còn quan tâm đến thành phần sản phẩm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tiêu dùng xanh và tiêu chuẩn ESG buộc doanh nghiệp tích hợp yếu tố bền vững từ nguyên liệu, sản xuất đến bao bì tái chế.',
          },
          {
            id: 'prd_q01_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1: Khái quát về Quản trị Sản phẩm',
            content: 'Khảo sát 200 khách hàng sử dụng dòng sữa hạt mới của doanh nghiệp cho kết quả: 110 người chấm 9–10 điểm, 50 người chấm 7–8 điểm và 40 người chấm 0–6 điểm. Chỉ số NPS của sản phẩm là bao nhiêu?',
            options: [
              { id: 'a', text: '+35 điểm (55% − 20%)' },
              { id: 'b', text: '+55 điểm' },
              { id: 'c', text: '+75 điểm' },
              { id: 'd', text: '+15 điểm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tỷ lệ Promoters = 110/200 = 55%; Tỷ lệ Detractors = 40/200 = 20%; NPS = 55% − 20% = +35 điểm (nhóm 7–8 điểm không tính vào hiệu số).',
          },
          {
            id: 'prd_q01_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1: Khái quát về Quản trị Sản phẩm',
            content: 'Một công ty phần mềm liên tục ra mắt 20 tính năng mới mỗi quý theo ý thích của đội kỹ thuật nhưng tỷ lệ khách hàng rời bỏ vẫn tăng cao vì giao diện quá rối và không giải quyết đúng việc cần làm. Công ty đang mắc phải sai lầm nào?',
            options: [
              { id: 'a', text: 'Bẫy "Nhà máy Tính năng" (Feature Factory) — tập trung vào tính năng kỹ thuật thay vì giá trị và trải nghiệm khách hàng' },
              { id: 'b', text: 'Quá tập trung vào nghiên cứu chân dung khách hàng' },
              { id: 'c', text: 'Áp dụng quá mức mô hình tổ chức theo khu vực địa lý' },
              { id: 'd', text: 'Đặt giá bán quá thấp so với đối thủ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Ra mắt tính năng hàng loạt mà không xuất phát từ nỗi đau khách hàng và kiểm chứng giá trị thực là biểu hiện kinh điển của Feature Factory.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 2: XÂY DỰNG CHIẾN LƯỢC SẢN PHẨM (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prd_i02_art1',
      moduleId: 'prd_m02',
      itemType: 'ARTICLE',
      title: 'Bài 2.1: Khái quát Chiến lược Sản phẩm, 3 Cấp độ Sản phẩm & Quy trình Hoạch định',
      summary:
        'Khái niệm chiến lược sản phẩm, mô hình 3 cấp độ cấu thành sản phẩm của Kotler, phân loại hàng tiêu dùng – hàng công nghiệp và quy trình 5 bước xây dựng chiến lược sản phẩm.',
      contentText: `## 1. Cấu thành Sản phẩm: Mô hình Ba Cấp độ của Philip Kotler (CLO1)

Trong Marketing và Quản trị sản phẩm, **Sản phẩm (*Product*)** là bất cứ thứ gì có thể cung cấp cho thị trường để gây sự chú ý, mua sắm, sử dụng hay tiêu dùng nhằm thỏa mãn một nhu cầu hay mong muốn (bao gồm hàng hóa vật lý, dịch vụ, trải nghiệm, phần mềm, ý tưởng).

Để thiết kế chiến lược sản phẩm vượt trội đối thủ, Kotler & Armstrong (2024) phân tích sản phẩm thành **3 cấp độ đồng tâm**:
1. **Giá trị cốt lõi cho khách hàng (*Core Customer Value*):** Lợi ích nền tảng thực sự mà người mua đang tìm kiếm — trả lời câu hỏi *"Khách hàng thực sự mua cái gì?"* (ví dụ: mua chiếc khoan không phải vì mũi khoan mà vì "cái lỗ trên tường"; mua son môi là mua "sự tự tin và sắc đẹp").
2. **Sản phẩm hiện thực (*Actual Product*):** Biến giá trị cốt lõi thành hình hài cụ thể thông qua 5 thuộc tính: **mức chất lượng, tính năng, thiết kế kiểu dáng, tên thương hiệu và bao gói**.
3. **Sản phẩm gia tăng (*Augmented Product*):** Các dịch vụ và lợi ích bổ sung xung quanh sản phẩm hiện thực giúp tạo khác biệt cạnh tranh: **bảo hành, giao lắp miễn phí, trả góp 0%, ứng dụng chăm sóc sau bán, cộng đồng người dùng**.

## 2. Phân loại Sản phẩm để Định hướng Chiến lược

Cách người tiêu dùng mua sắm quyết định hoàn toàn cách doanh nghiệp thiết kế chiến lược sản phẩm và kênh phân phối:
- **Hàng tiêu dùng thiết yếu / tiện lợi (*Convenience Products*):** Mua thường xuyên, ít cân nhắc, giá thấp (nước mắm, mì gói, kem đánh răng) → cần độ phủ phân phối rộng tối đa và bao bì bắt mắt.
- **Hàng tiêu dùng mua sắm có lựa chọn (*Shopping Products*):** Mua ít thường xuyên hơn, khách so sánh kỹ chất lượng – giá – kiểu dáng (quần áo, điện thoại, đồ gia dụng) → cần khác biệt hóa tính năng và tư vấn bán hàng tốt.
- **Hàng đặc biệt (*Specialty Products*):** Thương hiệu độc đáo, khách sẵn sàng nỗ lực tìm kiếm và ít nhạy cảm giá (đồng hồ Rolex, siêu xe, túi xách xa xỉ) → cần phân phối độc quyền và bảo vệ giá trị biểu tượng.
- **Hàng thụ động (*Unsought Products*):** Khách chưa nghĩ tới hoặc chưa muốn mua (bảo hiểm nhân thọ, thiết bị báo cháy) → cần truyền thông giáo dục thị trường mạnh mẽ.
- **Hàng công nghiệp (*Industrial Products — B2B*):** Nguyên vật liệu, linh kiện, máy móc thiết bị → quyết định dựa trên thông số kỹ thuật, độ tin cậy chuỗi cung ứng và tổng chi phí sở hữu (*TCO*).

## 3. Quy trình 5 Bước Xây dựng Chiến lược Sản phẩm

**Chiến lược sản phẩm (*Product Strategy*)** là bản lộ trình dài hạn xác định sản phẩm mang lại giá trị gì, cho phân khúc khách hàng nào và làm thế nào để đạt được mục tiêu kinh doanh bền vững. Quy trình hoạch định gồm 5 bước hệ thống:
1. **Bước 1 — Phân tích hiện trạng (*Situation Analysis*):** Đánh giá môi trường vĩ mô (PESTEL), quy mô & tốc độ tăng trưởng ngành, điểm mạnh/yếu của đối thủ và sức khỏe danh mục sản phẩm hiện tại của doanh nghiệp (SWOT).
2. **Bước 2 — Xác định Thị trường mục tiêu & Tuyên bố Định vị (*Targeting & Positioning*):** Xác định rõ phân khúc ưu tiên và điểm khác biệt cốt lõi (*Point of Difference — POD*) so với đối thủ thay thế.
3. **Bước 3 — Thiết lập Mục tiêu Chiến lược Sản phẩm (SMART):** Đặt chỉ tiêu cụ thể về doanh thu, thị phần, biên lợi nhuận gộp, tỷ lệ sản phẩm mới đóng góp doanh thu và chỉ số NPS trong 1–3 năm.
4. **Bước 4 — Lựa chọn Nội dung Chiến lược Sản phẩm:** Quyết định cấu trúc tập hợp/dòng sản phẩm, cải tiến chất lượng, định vị thương hiệu, bao gói và lộ trình phát triển sản phẩm mới (*Product Roadmap*).
5. **Bước 5 — Triển khai nguồn lực, Đo lường & Hiệu chỉnh:** Phân bổ ngân sách R&D – Marketing, thiết lập KPI theo quý và điều chỉnh kịp thời trước phản ứng của thị trường.

> [!EXAMPLE]
> **Tình huống thực tiễn — Ba cấp độ sản phẩm của Xe máy điện & Ô tô điện VinFast:**
> - **Giá trị cốt lõi:** Di chuyển xanh, an toàn, thông minh và tiết kiệm chi phí vận hành.
> - **Sản phẩm hiện thực:** Thiết kế ngoại thất hợp tác studio Ý (Pininfarina/Torino Design), pin LFP chống nước chuẩn IP67, màn hình giải trí tích hợp trợ lý ảo tiếng Việt.
> - **Sản phẩm gia tăng:** Chính sách bảo hành dài hạn lên đến 7–10 năm, mạng lưới trạm sạc phủ khắp 63 tỉnh thành, cứu hộ 24/7 và cập nhật phần mềm từ xa (OTA) — chính lớp *Sản phẩm gia tăng* này giúp xóa bỏ rào cản tâm lý của người mua xe điện lần đầu.

> [!TIP]
> Khi cạnh tranh ngày càng gay gắt, lớp *Sản phẩm hiện thực* rất dễ bị đối thủ sao chép trong vài tháng. Hãy chú trọng thiết kế lớp **Sản phẩm gia tăng (Augmented Product)** vì đó là nơi tạo ra sự khác biệt bền vững và biên lợi nhuận cao nhất!
> Nguồn: Philip Kotler, Gary Armstrong & Sridhar Balasubramanian (2024), *Principles of Marketing*, Chương 8; OpenStax *Principles of Marketing*.

> [!WARNING]
> **Cẩn trọng với "Bệnh thiển cận Marketing" (*Marketing Myopia*):** Định nghĩa sản phẩm theo hình hài vật lý hiện tại thay vì theo **Giá trị cốt lõi** sẽ khiến doanh nghiệp bị đào thải khi công nghệ mới xuất hiện (ví dụ: Kodak chỉ nhìn mình là hãng bán phim chụp ảnh thay vì hãng "lưu giữ khoảnh khắc ký ức").`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prd_i02_art2',
      moduleId: 'prd_m02',
      itemType: 'ARTICLE',
      title: 'Bài 2.2: Quản trị Dòng sản phẩm, Tập hợp sản phẩm (Product Mix) & Ma trận Danh mục BCG',
      summary:
        'Bốn chiều kích tập hợp sản phẩm (Width, Length, Depth, Consistency), chiến lược kéo dài/lấp đầy dòng sản phẩm và ứng dụng định lượng Ma trận BCG để phân bổ nguồn lực danh mục.',
      contentText: `## 1. Dòng sản phẩm (*Product Line*) và Tập hợp sản phẩm (*Product Mix*)

Để phân tích cấu trúc danh mục của một doanh nghiệp (đáp ứng trực tiếp **CLO1** và **CLO2**), cần phân biệt rõ hai khái niệm nền tảng:
- **Dòng sản phẩm (*Product Line*):** Một nhóm các sản phẩm có liên quan chặt chẽ với nhau vì thực hiện chức năng tương tự, bán cho cùng nhóm khách hàng, qua cùng kênh phân phối hoặc nằm trong cùng khung giá (ví dụ: dòng *Sữa tươi tiệt trùng* của Vinamilk).
- **Tập hợp sản phẩm / Danh mục sản phẩm (*Product Mix / Product Portfolio*):** Toàn bộ các dòng sản phẩm và mặt hàng (SKU) mà một doanh nghiệp cung cấp ra thị trường.

Tập hợp sản phẩm được đo lường qua **4 chiều kích chuẩn mực**:
1. **Chiều rộng (*Width*):** Số lượng **dòng sản phẩm** khác nhau mà doanh nghiệp kinh doanh (ví dụ: Vinamilk có 6 dòng chính: Sữa nước, Sữa bột, Sữa chua, Sữa đặc, Nước giải khát/Sữa hạt, Kem).
2. **Chiều dài (*Length*):** Tổng số **mặt hàng (SKU)** trong tất cả các dòng sản phẩm cộng lại.
3. **Chiều sâu (*Depth*):** Số lượng **biến thể** (hương vị, dung tích, quy cách đóng gói) của mỗi sản phẩm trong một dòng (ví dụ: sữa tươi có 4 vị: có đường, ít đường, không đường, dâu × 2 dung tích 110ml và 180ml → độ sâu = 8).
4. **Tính nhất quán (*Consistency*):** Mức độ gắn kết giữa các dòng sản phẩm về mục đích tiêu dùng cuối cùng, dây chuyền sản xuất hoặc kênh phân phối.

## 2. Các Quyết định Chiến lược về Dòng sản phẩm

Nhà quản trị sản phẩm có thể mở rộng hoặc tinh gọn dòng sản phẩm qua 3 kỹ thuật chính:
- **Lấp đầy dòng sản phẩm (*Line Filling*):** Bổ sung thêm mặt hàng **trong phạm vi khung giá hiện tại** nhằm thu thêm lợi nhuận, lấp khoảng trống để đối thủ không chen chân được (rủi ro: tự ăn mòn doanh số lẫn nhau — *Cannibalization* — nếu các mặt hàng quá giống nhau).
- **Kéo dài dòng sản phẩm (*Line Stretching*):** Mở rộng vượt ra ngoài khung giá hiện tại theo 3 hướng:
  - *Kéo dài xuống dưới (Downward Stretching):* Ra dòng giá rẻ hơn để tiếp cận phân khúc bình dân (ví dụ: iPhone SE, Samsung Galaxy A).
  - *Kéo dài lên trên (Upward Stretching):* Ra dòng cao cấp để tăng biên lợi nhuận và nâng tầm uy tín (ví dụ: Toyota ra mắt thương hiệu Lexus, Vinamilk ra dòng *Green Farm* và *Organic*).
  - *Kéo dài hai chiều (Two-Way Stretching):* Mở rộng cả hai đầu cao cấp và phổ thông cùng lúc.
- **Cắt tỉa dòng sản phẩm (*Line Pruning*):** Loại bỏ các SKU bán chậm, biên lợi nhuận âm để tập trung nguồn lực cho các mặt hàng chủ lực (*Hero SKUs*).

## 3. Phân tích Danh mục Sản phẩm bằng Ma trận BCG (*Boston Consulting Group*)

Để quyết định dòng sản phẩm nào cần **đầu tư mạnh**, dòng nào **thu hoạch tiền mặt** và dòng nào **cần loại bỏ**, nhà quản trị dùng **Ma trận BCG** dựa trên 2 trục định lượng:
- **Trục tung — Tốc độ tăng trưởng thị trường (*Market Growth Rate — MGR*):** Thường lấy mốc chuẩn 10%/năm để phân chia Cao vs Thấp.
- **Trục hoành — Thị phần tương đối (*Relative Market Share — RMS*):**

$$\\text{RMS} = \\frac{\\text{Doanh số (hoặc Thị phần) của sản phẩm doanh nghiệp}}{\\text{Doanh số (hoặc Thị phần) của đối thủ dẫn đầu lớn nhất}}$$

(Nếu doanh nghiệp chính là người dẫn đầu, chia cho đối thủ lớn thứ 2; mốc phân chia Cao vs Thấp là $\\text{RMS} = 1,0$).

| Ô Ma trận BCG | Đặc điểm (Tăng trưởng × RMS) | Dòng tiền ròng | Chiến lược Sản phẩm đề xuất |
| --- | --- | --- | --- |
| **Ngôi sao (*Stars*)** | Tăng trưởng Cao • RMS ≥ 1,0 | Cân bằng (thu lớn, chi đầu tư cũng lớn) | **Xây dựng (*Build*):** Tiếp tục đầu tư R&D, mở rộng công suất để giữ ngôi dẫn đầu; tương lai sẽ thành Bò sữa. |
| **Bò sữa (*Cash Cows*)** | Tăng trưởng Thấp • RMS ≥ 1,0 | Dương rất mạnh (nguồn nuôi cả công ty) | **Duy trì (*Hold*) / Thu hoạch (*Harvest*):** Giữ thị phần với chi phí tối ưu, dùng tiền mặt nuôi Ngôi sao và Dấu hỏi. |
| **Dấu hỏi (*Question Marks*)** | Tăng trưởng Cao • RMS < 1,0 | Âm nặng (cần vốn lớn để giành thị phần) | **Chọn lọc (*Build* hoặc *Divest*):** Chỉ chọn sản phẩm có lợi thế khác biệt để đầu tư lên Ngôi sao; còn lại rút lui sớm. |
| **Chó mực (*Dogs*)** | Tăng trưởng Thấp • RMS < 1,0 | Hòa vốn hoặc âm | **Thu hoạch (*Harvest*) hoặc Loại bỏ (*Divest*):** Tối ưu chi phí, bán lại hoặc ngừng kinh doanh để giải phóng vốn. |

> [!EXAMPLE]
> **Tình huống thực tiễn — Phân tích Ma trận BCG cho Danh mục Sản phẩm Vinamilk:**
> - **Bò sữa (*Cash Cows*):** Sữa đặc Ông Thọ & Ngôi Sao Phương Nam (thị phần dẫn đầu tuyệt đối, RMS > 2,0, tăng trưởng ngành chậm nhưng sinh dòng tiền cực lớn).
> - **Ngôi sao (*Stars*):** Sữa tươi *Vinamilk Green Farm* & Sữa chua uống men sống Probi (thị phần dẫn đầu trong phân khúc thực phẩm tốt cho sức khỏe tăng trưởng cao).
> - **Dấu hỏi (*Question Marks*):** Dòng sữa hạt cao cấp (*Vinamilk 9 Loại Hạt*) đang tăng trưởng nhanh nhưng chịu sự cạnh tranh gay gắt từ TH True Nut và sữa nhập khẩu — cần đầu tư chọn lọc.

> [!TIP]
> Trong báo cáo phân tích doanh nghiệp (**RUB018b** / **RUB019b**), một danh mục sản phẩm khỏe mạnh phải đảm bảo **cân bằng dòng tiền**: có đủ *Bò sữa* tạo tiền mặt nuôi *Ngôi sao* và 1–2 *Dấu hỏi* triển vọng — nếu công ty chỉ toàn *Bò sữa* mà không có *Ngôi sao/Dấu hỏi*, doanh nghiệp sẽ cạn động lực tăng trưởng sau 3–5 năm!
> Nguồn: Philip Kotler & Kevin Lane Keller (2020), *Quản trị Marketing*, NXB Hồng Đức; OpenStax *Principles of Marketing*.

> [!WARNING]
> **Hạn chế của Ma trận BCG cần lưu ý:** Ma trận BCG chỉ xét 2 yếu tố (tăng trưởng ngành & thị phần tương đối) nên dễ bỏ qua các yếu tố quan trọng khác như biên lợi nhuận thực tế, sức mạnh thương hiệu hay vai trò "sản phẩm mồi" kéo khách cho toàn hệ sinh thái (vì vậy khi phân tích sâu nên kết hợp thêm Ma trận GE/McKinsey 9 ô).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prd_i02_vid',
      moduleId: 'prd_m02',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 2: Tập hợp Sản phẩm (Product Mix) & Quyết định Dòng Sản phẩm',
      summary:
        'Video minh họa trực quan 4 chiều kích của Tập hợp sản phẩm (Width, Length, Depth, Consistency) và các quyết định kéo dài, lấp đầy dòng sản phẩm.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=6K-MVmCUB7Q',
      config: {},
      estimatedMinutes: 8,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prd_i02_fc',
      moduleId: 'prd_m02',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 2: Cấu thành Sản phẩm, Product Mix & Ma trận BCG (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm trọng tâm về 3 cấp độ sản phẩm, 4 chiều Product Mix, Line Stretching/Filling và Ma trận BCG.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'prd_fc02_1',
            front: 'Ba cấp độ cấu thành sản phẩm (Philip Kotler)',
            back: '1) Giá trị cốt lõi (Core Customer Value), 2) Sản phẩm hiện thực (Actual Product: chất lượng, tính năng, thiết kế, thương hiệu, bao gói), 3) Sản phẩm gia tăng (Augmented Product: bảo hành, giao lắp, hậu mãi).',
            hint: 'Lớp gia tăng là nơi tạo khác biệt bền vững nhất.',
          },
          {
            id: 'prd_fc02_2',
            front: 'Chiều rộng (Width) vs Chiều sâu (Depth) của Tập hợp sản phẩm',
            back: 'Chiều rộng là số lượng dòng sản phẩm khác nhau của doanh nghiệp; Chiều sâu là số lượng biến thể (hương vị, kích cỡ, màu sắc) của mỗi sản phẩm trong một dòng.',
            hint: 'Chiều dài (Length) là tổng số SKU của tất cả các dòng cộng lại.',
          },
          {
            id: 'prd_fc02_3',
            front: 'Lấp đầy dòng (Line Filling) vs Kéo dài dòng (Line Stretching)',
            back: 'Line Filling là thêm mặt hàng trong khung giá hiện tại; Line Stretching là mở rộng vượt ra ngoài khung giá hiện tại (lên trên, xuống dưới hoặc hai chiều).',
            hint: 'Line Filling quá dày dễ gây tự ăn mòn doanh số (Cannibalization).',
          },
          {
            id: 'prd_fc02_4',
            front: 'Công thức Thị phần Tương đối (RMS) trong Ma trận BCG',
            back: 'RMS = Doanh số (hoặc thị phần) của sản phẩm doanh nghiệp / Doanh số (hoặc thị phần) của đối thủ dẫn đầu lớn nhất. Mốc phân chia Cao vs Thấp là RMS = 1,0.',
            hint: 'Relative Market Share — trục hoành của Ma trận BCG.',
          },
          {
            id: 'prd_fc02_5',
            front: 'Bò sữa (Cash Cows) trong Ma trận BCG',
            back: 'Sản phẩm có thị phần tương đối cao (RMS >= 1,0) trong ngành tăng trưởng chậm; tạo dòng tiền dương dồi dào để tài trợ cho Ngôi sao và Dấu hỏi.',
            hint: 'Chiến lược ưu tiên: Duy trì (Hold) hoặc Thu hoạch (Harvest).',
          },
          {
            id: 'prd_fc02_6',
            front: 'Bệnh thiển cận Marketing (Marketing Myopia)',
            back: 'Sai lầm khi doanh nghiệp chỉ nhìn vào hình hài vật lý hiện tại của sản phẩm mà quên mất giá trị cốt lõi và nhu cầu đang tiến hóa của khách hàng.',
            hint: 'Khái niệm kinh điển của Theodore Levitt.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prd_i02_quiz',
      moduleId: 'prd_m02',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 2: Xây dựng Chiến lược Sản phẩm (6 câu)',
      summary: 'Kiểm tra khả năng phân tích 3 cấp độ sản phẩm, 4 chiều Product Mix, kéo dài dòng sản phẩm và tính toán Ma trận BCG.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prd_q02_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2: Xây dựng Chiến lược Sản phẩm',
            content: 'Chính sách bảo hành 10 năm, cứu hộ 24/7 và hệ thống trạm sạc của một hãng ô tô điện thuộc cấp độ nào trong mô hình 3 cấp độ sản phẩm của Philip Kotler?',
            options: [
              { id: 'a', text: 'Sản phẩm gia tăng (Augmented Product)' },
              { id: 'b', text: 'Giá trị cốt lõi (Core Customer Value)' },
              { id: 'c', text: 'Sản phẩm hiện thực (Actual Product)' },
              { id: 'd', text: 'Nguyên liệu đầu vào' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Bảo hành, hậu mãi, giao lắp và các dịch vụ bổ sung quanh sản phẩm hiện thực thuộc lớp Sản phẩm gia tăng.',
          },
          {
            id: 'prd_q02_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2: Xây dựng Chiến lược Sản phẩm',
            content: 'Trong 4 chiều kích của Tập hợp sản phẩm (Product Mix), số lượng các dòng sản phẩm khác nhau mà doanh nghiệp đang kinh doanh được gọi là gì?',
            options: [
              { id: 'a', text: 'Chiều rộng (Width)' },
              { id: 'b', text: 'Chiều sâu (Depth)' },
              { id: 'c', text: 'Chiều dài (Length)' },
              { id: 'd', text: 'Tính nhất quán (Consistency)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Width đo số dòng sản phẩm khác nhau; Length là tổng số SKU; Depth là số biến thể của mỗi sản phẩm.',
          },
          {
            id: 'prd_q02_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2: Xây dựng Chiến lược Sản phẩm',
            content: 'Việc một hãng sữa bổ sung thêm dòng sữa tươi Organic cao cấp có giá bán cao hơn 40% so với dòng sữa tươi tiêu chuẩn hiện tại là ví dụ của chiến lược nào?',
            options: [
              { id: 'a', text: 'Kéo dài dòng sản phẩm lên trên (Upward Line Stretching)' },
              { id: 'b', text: 'Kéo dài dòng sản phẩm xuống dưới (Downward Line Stretching)' },
              { id: 'c', text: 'Cắt tỉa dòng sản phẩm (Line Pruning)' },
              { id: 'd', text: 'Loại bỏ toàn bộ danh mục' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Mở rộng dòng sản phẩm vượt lên khung giá và tiêu chuẩn cao hơn hiện tại là Upward Line Stretching.',
          },
          {
            id: 'prd_q02_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2: Xây dựng Chiến lược Sản phẩm',
            content: 'Rủi ro lớn nhất khi doanh nghiệp thực hiện "Lấp đầy dòng sản phẩm" (Line Filling) quá dày đặc là gì?',
            options: [
              { id: 'a', text: 'Tự ăn mòn doanh số lẫn nhau giữa các mặt hàng (Cannibalization) và gây rối cho khách hàng khi lựa chọn' },
              { id: 'b', text: 'Làm giảm hoàn toàn số lượng SKU trong kho' },
              { id: 'c', text: 'Khiến sản phẩm không thể phân phối qua siêu thị' },
              { id: 'd', text: 'Tăng lập tức thị phần tương đối lên gấp 5 lần' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Nếu các mặt hàng mới trong cùng khung giá không đủ khác biệt rõ rệt, chúng sẽ hút khách từ chính mặt hàng cũ của công ty và tăng chi phí quản trị SKU.',
          },
          {
            id: 'prd_q02_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2: Xây dựng Chiến lược Sản phẩm',
            content: 'Dòng sản phẩm nước giải khát X của doanh nghiệp có doanh số 120 tỷ đồng/năm trong một phân khúc đang tăng trưởng 18%/năm; đối thủ dẫn đầu lớn nhất trong phân khúc này đạt doanh số 300 tỷ đồng/năm. Trên Ma trận BCG (mốc tăng trưởng 10%, RMS = 1,0), sản phẩm X nằm ở ô nào?',
            options: [
              { id: 'a', text: 'Dấu hỏi (Question Marks) — vì tăng trưởng cao (18%) nhưng RMS = 0,4 (< 1,0)' },
              { id: 'b', text: 'Ngôi sao (Stars) — vì tăng trưởng cao và RMS = 2,5' },
              { id: 'c', text: 'Bò sữa (Cash Cows) — vì doanh số đạt trên 100 tỷ đồng' },
              { id: 'd', text: 'Chó mực (Dogs) — vì tăng trưởng dưới 20%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'RMS = 120 / 300 = 0,4 (< 1,0) và tốc độ tăng trưởng ngành 18% (> 10%), nên sản phẩm X nằm ở ô Dấu hỏi (Question Marks).',
          },
          {
            id: 'prd_q02_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2: Xây dựng Chiến lược Sản phẩm',
            content: 'Một công ty mỹ phẩm có 3 dòng sản phẩm: Sữa rửa mặt (3 mùi × 2 dung tích), Kem chống nắng (2 loại × 2 dung tích) và Son dưỡng (4 màu). Chiều rộng (Width) và Chiều dài (Length) tập hợp sản phẩm lần lượt là bao nhiêu?',
            options: [
              { id: 'a', text: 'Chiều rộng = 3 dòng; Chiều dài = 14 SKU' },
              { id: 'b', text: 'Chiều rộng = 14 dòng; Chiều dài = 3 SKU' },
              { id: 'c', text: 'Chiều rộng = 3 dòng; Chiều dài = 9 SKU' },
              { id: 'd', text: 'Chiều rộng = 6 dòng; Chiều dài = 14 SKU' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Chiều rộng = 3 dòng sản phẩm. Chiều dài = (3×2) + (2×2) + 4 = 6 + 4 + 4 = 14 SKU.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 3: THIẾT KẾ VÀ QUẢN TRỊ THƯƠNG HIỆU SẢN PHẨM (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prd_i03_art1',
      moduleId: 'prd_m03',
      itemType: 'ARTICLE',
      title: 'Bài 3.1: Khái quát Thương hiệu, Tài sản Thương hiệu (CBBE) & Các Quyết định Thương hiệu',
      summary:
        'Bản chất thương hiệu sản phẩm, Kim tự tháp Tài sản thương hiệu dựa trên khách hàng (Keller CBBE) và 4 quyết định chiến lược thương hiệu (Định vị, Kiến trúc, Mở rộng, Co-branding).',
      contentText: `## 1. Bản chất Thương hiệu và Mô hình Tài sản Thương hiệu CBBE của Kevin Lane Keller

Theo Hiệp hội Marketing Hoa Kỳ (AMA) và Kotler & Keller (2020), **Thương hiệu (*Brand*)** là một tên gọi, thuật ngữ, ký hiệu, biểu tượng, thiết kế hoặc sự kết hợp của chúng nhằm nhận diện hàng hóa/dịch vụ của một người bán và phân biệt với đối thủ cạnh tranh. Quan trọng hơn, thương hiệu không chỉ là chiếc logo in trên bao bì mà là **tổng hòa mọi cảm nhận, ký ức và lời hứa giá trị** nằm trong tâm trí khách hàng.

**Tài sản thương hiệu (*Brand Equity*)** là giá trị gia tăng mà thương hiệu mang lại cho sản phẩm — cho phép doanh nghiệp bán với mức giá cao hơn (*Price Premium*), duy trì lòng trung thành cao hơn và mở rộng sang ngành hàng mới dễ dàng hơn. **Kim tự tháp CBBE (*Customer-Based Brand Equity*)** của Keller gồm 4 tầng phát triển từ đáy lên đỉnh:
1. **Tầng 1 — Nhận diện Thương hiệu (*Brand Salience*):** Trả lời *"Bạn là ai?"* — Khách hàng có nhớ đến thương hiệu nhanh chóng trong đúng tình huống tiêu dùng không (*Top-of-Mind Awareness*)?
2. **Tầng 2 — Ý nghĩa Thương hiệu (*Brand Meaning*):** Trả lời *"Bạn là gì?"* — Gồm **Hiệu năng (*Performance*):** chất lượng, độ tin cậy, giá trị sử dụng; và **Hình ảnh (*Imagery*):** tính cách thương hiệu, cảm xúc và giá trị biểu tượng.
3. **Tầng 3 — Phản hồi của Khách hàng (*Brand Response*):** Trả lời *"Tôi nghĩ và cảm thấy gì về bạn?"* — Gồm **Đánh giá lý tính (*Judgments*):** chất lượng vượt trội, uy tín; và **Cảm xúc (*Feelings*):** ấm áp, tự hào, hứng khởi.
4. **Tầng 4 — Cộng hưởng Thương hiệu (*Brand Resonance*):** Trả lời *"Mối quan hệ giữa tôi và bạn sâu sắc đến đâu?"* — Đỉnh cao nhất của tài sản thương hiệu: khách hàng trung thành tuyệt đối, gắn kết cộng đồng và chủ động bảo vệ/giới thiệu thương hiệu.

## 2. Các Quyết định Chiến lược về Thương hiệu Sản phẩm

### A. Lựa chọn Kiến trúc Thương hiệu (*Brand Architecture*)
Khi sở hữu nhiều dòng sản phẩm, doanh nghiệp phải chọn kiến trúc quản trị phù hợp:
- **Ngôi nhà Thương hiệu (*Branded House*):** Dùng một thương hiệu mẹ thống nhất cho mọi sản phẩm (ví dụ: *Vinamilk, Apple, Google, Viettel, Samsung*). Tiết kiệm chi phí truyền thông, lan tỏa uy tín nhanh, nhưng rủi ro khủng hoảng ở một sản phẩm có thể kéo sập cả thương hiệu mẹ.
- **Ngôi nhà của các Thương hiệu (*House of Brands*):** Mỗi dòng sản phẩm mang một thương hiệu độc lập, nhắm tới phân khúc khác nhau (ví dụ: P&G với *Tide, Pampers, Head & Shoulders, Gillette*; Masan với *Chinsu, Nam Ngư, Omachi, Kokomi*). Bao phủ đa phân khúc và cô lập rủi ro tốt nhưng rất tốn chi phí xây dựng từng thương hiệu riêng.
- **Thương hiệu Bảo chứng / Kết hợp (*Endorsed / Hybrid Brands*):** Thương hiệu con có tên riêng nhưng được thương hiệu mẹ bảo chứng uy tín (ví dụ: *Nestle Milo*, *Biti’s Hunter*, *Honda Vision*).

### B. Bốn Chiến lược Phát triển Thương hiệu (*Brand Development Matrix*)

| Chiến lược | Danh mục Sản phẩm Hiện tại | Danh mục Sản phẩm Mới |
| --- | --- | --- |
| **Tên Thương hiệu Hiện tại** | **1. Mở rộng Dòng (*Line Extension*):** Thêm hương vị, kích cỡ, công thức mới dưới cùng tên thương hiệu (VD: *Omachi* thêm vị sườn hầm, tôm chua cay). | **2. Mở rộng Thương hiệu (*Brand Extension*):** Dùng tên thương hiệu uy tín bước sang ngành hàng mới (VD: *Biti’s* từ dép sang giày thể thao; *Vinamilk* từ sữa sang nước trái cây/kem). |
| **Tên Thương hiệu Mới** | **3. Đa thương hiệu (*Multibrands*):** Tạo nhiều nhãn hiệu trong cùng ngành hàng để chiếm nhiều diện tích kệ và phủ nhiều phân khúc giá (VD: *Chinsu* cao cấp & *Nam Ngư* phổ thông). | **4. Thương hiệu Mới (*New Brands*):** Lập tên hoàn toàn mới khi bước vào ngành hàng quá xa rời định vị cũ (VD: Toyota tạo *Lexus* cho xe sang). |

### C. Đồng thương hiệu (*Co-branding*) và Nhãn hàng riêng (*Private Label*)
- **Co-branding:** Hai thương hiệu uy tín kết hợp tạo sản phẩm chung (ví dụ: *Nike × Apple Watch*, *Biti’s Hunter × Sơn Tùng M-TP / Marvel*) để tận dụng tệp khách hàng của nhau.
- **Nhãn hàng riêng (*Private Label / Store Brand*):** Sản phẩm do chuỗi siêu thị (Co.op Select, WinMart Good) đặt gia công dưới tên riêng — đang tạo áp lực cạnh tranh giá cực lớn lên các thương hiệu nhà sản xuất.

> [!EXAMPLE]
> **Tình huống thực tiễn — Tái sinh Thương hiệu Biti’s bằng chiến lược Thương hiệu Bảo chứng (Biti’s Hunter):**
> Giai đoạn 2010–2015, thương hiệu mẹ *Biti’s* bị giới trẻ gắn mác "bền nhưng già cỗi". Thay vì bỏ tên cũ hay cố gượng ép, doanh nghiệp tung ra dòng sản phẩm bảo chứng **Biti’s Hunter** (giày sneaker nhẹ, thiết kế trẻ trung) kết hợp chiến dịch truyền thông văn hóa Việt (*Đi để trở về*). Chiến lược này vừa giữ được uy tín chất lượng 30 năm của Biti’s, vừa tái định vị thành công ở tầng *Brand Imagery* và *Brand Resonance* với Gen Z.

> [!TIP]
> Khi đề xuất chiến lược **Mở rộng Thương hiệu (*Brand Extension*)** cho doanh nghiệp trong bài tiểu luận, luôn kiểm tra **"Độ tương thích nhận thức (*Perceived Fit*)"**: nếu mở rộng sang ngành hàng quá xa rời năng lực cốt lõi (như hãng kem đánh răng Colgate từng thất bại khi bán đồ ăn đông lạnh!), thương hiệu sẽ bị **loãng định vị (*Brand Dilution*)**.
> Nguồn: Philip Kotler & Kevin Lane Keller (2020), *Quản trị Marketing*, Chương 9–10; OpenStax *Principles of Marketing*.

> [!WARNING]
> **Cạm bẫy khi chọn tên thương hiệu mới:** Đặt tên quá mô tả chung chung (ví dụ: "Nước uống ngon") sẽ **không thể đăng ký bảo hộ độc quyền** tại Cục Sở hữu trí tuệ và dễ bị đối thủ sao chép; hãy chọn tên có tính phân biệt cao, dễ đọc, giàu liên tưởng tích cực và đã tra cứu trùng lặp pháp lý.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prd_i03_art2',
      moduleId: 'prd_m03',
      itemType: 'ARTICLE',
      title: 'Bài 3.2: Thiết kế Hệ thống Nhận diện Thương hiệu & Quản trị Thương hiệu Sản phẩm Dài hạn',
      summary:
        'Tầm quan trọng và 6 tiêu chí thiết kế Hệ thống Nhận diện Thương hiệu (Brand Identity), quy chuẩn Brand Guidelines, quản trị tái định vị (Rebranding) và đo lường sức khỏe thương hiệu.',
      contentText: `## 1. Tầm quan trọng và Cấu phần của Hệ thống Nhận diện Thương hiệu (*Brand Identity System*)

Trong môi trường ngập tràn thông tin (mỗi ngày một người tiêu dùng tiếp xúc hàng nghìn mẫu quảng cáo), **Hệ thống Nhận diện Thương hiệu** là tập hợp các dấu hiệu cảm quan giúp khách hàng nhận ra sản phẩm chỉ trong **1–3 giây** và gợi nhớ lập tức định vị thương hiệu mà không cần đọc hết dòng chữ.

Một Hệ thống Nhận diện Thương hiệu hoàn chỉnh bao gồm:
1. **Nhận diện Cốt lõi (*Visual Identity*):** Tên thương hiệu (*Brand Name*), Logo/Biểu tượng, Bảng màu chủ đạo (*Color Palette* — ví dụ: đỏ Coca-Cola, xanh dương Vinamilk, xanh lá Starbucks), Hệ thống phông chữ (*Typography*) và Kiểu dáng bao bì đặc trưng (*Iconic Packaging*).
2. **Nhận diện Phi thị giác (*Sensory Identity*):** Khẩu hiệu (*Slogan / Tagline*), Âm thanh nhận diện (*Sonic Branding* — tiếng mở máy Netflix "Ta-dum", nhạc hiệu Intel), Mùi hương đặc trưng tại cửa hàng và Giọng điệu truyền thông (*Tone of Voice*).
3. **Ứng dụng Đa điểm chạm (*Brand Touchpoints*):** Bao bì sản phẩm, gian hàng siêu thị (POSM), website/ứng dụng di động, đồng phục nhân viên và thiết kế hộp giao hàng thương mại điện tử.

### Sáu Tiêu chí Vàng chọn Yếu tố Nhận diện Thương hiệu của Kevin Lane Keller:
- **Dễ nhớ (*Memorable*):** Dễ nhận diện và dễ gợi nhớ khi mua hàng.
- **Có ý nghĩa (*Meaningful*):** Truyền tải được thông tin về ngành hàng hoặc lợi ích sản phẩm.
- **Dễ yêu thích (*Likable*):** Giàu thẩm mỹ, tạo thiện cảm về thị giác và ngữ âm.
- **Có khả năng chuyển giao (*Transferable*):** Dễ mở rộng sang dòng sản phẩm mới và thị trường quốc tế (không bị rào cản ngôn ngữ).
- **Có khả năng thích nghi (*Adaptable*):** Dễ dàng cập nhật hiện đại hóa theo thời gian mà không mất gốc (như logo tối giản hiển thị sắc nét trên màn hình smartphone).
- **Có khả năng bảo hộ (*Protectable*):** Đủ tính độc đáo để đăng ký bảo hộ pháp lý về nhãn hiệu và bản quyền kiểu dáng công nghiệp.

## 2. Quy trình Quản trị Thương hiệu Sản phẩm Dài hạn

Xây dựng thương hiệu là một chặng đường dài; giữ cho thương hiệu luôn tươi mới và không bị suy thoái còn khó hơn:

### A. Ban hành Bộ Quy chuẩn Thương hiệu (*Brand Guidelines*)
Chuẩn hóa tỷ lệ logo, mã màu in ấn (CMYK) và hiển thị số (RGB/HEX), khoảng cách an toàn, kiểu chữ và nguyên tắc sử dụng hình ảnh để mọi đối tác (Agency, nhà in, đại lý phân phối) thể hiện thương hiệu đồng nhất 100%.

### B. Kiểm toán Sức khỏe Thương hiệu (*Brand Health Tracking*)
Định kỳ hàng quý/năm, nhà quản trị sản phẩm đo lường **Phễu Sức khỏe Thương hiệu**:
$$\\text{Nhận biết (Awareness)} \\rightarrow \\text{Cân nhắc (Consideration)} \\rightarrow \\text{Dùng thử (Trial)} \\rightarrow \\text{Mua lặp lại (Repeat)} \\rightarrow \\text{Ủng hộ (Advocacy)}$$
Nếu *Nhận biết* cao (80%) nhưng *Cân nhắc* thấp (15%), vấn đề nằm ở định vị hoặc hình ảnh thương hiệu; nếu *Dùng thử* cao nhưng *Mua lặp lại* thấp, vấn đề nằm ở chất lượng sản phẩm thực tế không khớp lời hứa.

### C. Làm mới Thương hiệu (*Brand Refresh*) & Tái định vị (*Rebranding*)
Khi tệp khách hàng già đi hoặc thị hiếu thay đổi, doanh nghiệp thực hiện **Làm mới bộ nhận diện (*Brand Refresh*)** để hiện đại hóa hình ảnh nhưng giữ nguyên di sản cốt lõi — hoặc **Tái định vị toàn diện (*Rebranding*)** khi thay đổi hẳn mô hình kinh doanh hay sáp nhập.

### D. Bảo vệ Thương hiệu trước Hàng giả & Khủng hoảng
Chủ động đăng ký bảo hộ nhãn hiệu, kiểu dáng bao bì, tích hợp tem chống giả QR truy xuất nguồn gốc và xây dựng sẵn kịch bản ứng phó khủng hoảng truyền thông minh bạch (**CLO6**).

> [!EXAMPLE]
> **Tình huống thực tiễn — Cuộc tái định vị Bộ nhận diện của Vinamilk năm 2023:**
> Sau gần 50 năm phát triển, năm 2023 Vinamilk công bố bộ nhận diện thương hiệu mới theo phong cách *Wordmark* táo bạo với dòng chữ **"Vinamilk — Est 1976"**, phông chữ thiết kế riêng và bảng màu xanh dương – kem sữa hiện đại. Chiến dịch không chỉ giúp logo hiển thị sắc nét vượt trội trên bao bì lẫn nền tảng số, mà còn tạo ra cơn sốt tương tác mạng xã hội (hàng triệu người dùng tạo ảnh đại diện theo mẫu Vinamilk), trẻ hóa mạnh mẽ tầng *Brand Imagery* trong mắt thế hệ Gen Z.

> [!TIP]
> Trong bài thuyết trình nhóm Chương 3 về **"Tầm quan trọng của việc xây dựng hệ thống nhận diện thương hiệu"**, hãy dùng **6 tiêu chí của Keller** (*Memorable, Meaningful, Likable, Transferable, Adaptable, Protectable*) làm bảng chấm điểm so sánh bộ nhận diện của thương hiệu bạn chọn với 1 đối thủ trực tiếp!
> Nguồn: Philip Kotler & Kevin Lane Keller (2020), *Quản trị Marketing*, Chương 9; HubSpot Academy.

> [!WARNING]
> **Sai lầm khi Rebranding quá đột ngột:** Thay đổi hoàn toàn màu sắc chủ đạo và kiểu dáng bao bì quen thuộc trong một đêm mà không có chiến dịch truyền thông dẫn dắt có thể khiến khách hàng trung thành không nhận ra sản phẩm trên kệ siêu thị — từng khiến nước cam Tropicana mất hơn 30 triệu USD doanh số chỉ sau 2 tháng đổi bao bì năm 2009.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prd_i03_vid',
      moduleId: 'prd_m03',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 3: Tài sản Thương hiệu (Brand Equity) — Vì sao Thương hiệu Mạnh Có Giá Trị Cao Hơn',
      summary:
        'Video phân tích cách các doanh nghiệp xây dựng, đo lường và bảo vệ tài sản thương hiệu qua mô hình Aaker và Kim tự tháp CBBE của Kevin Lane Keller.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=naCrP-BxTg0',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prd_i03_fc',
      moduleId: 'prd_m03',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 3: Thương hiệu Sản phẩm, CBBE & Nhận diện (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi về CBBE, Branded House vs House of Brands, Brand Extension, Brand Dilution và Brand Guidelines.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'prd_fc03_1',
            front: 'Bốn tầng Kim tự tháp CBBE (Kevin Lane Keller)',
            back: 'Từ đáy lên đỉnh: 1) Nhận diện (Salience) → 2) Ý nghĩa (Meaning: Performance & Imagery) → 3) Phản hồi (Response: Judgments & Feelings) → 4) Cộng hưởng (Resonance).',
            hint: 'Customer-Based Brand Equity.',
          },
          {
            id: 'prd_fc03_2',
            front: 'Branded House vs House of Brands',
            back: 'Branded House dùng 1 thương hiệu mẹ chung cho mọi sản phẩm (Apple, Vinamilk); House of Brands tạo thương hiệu độc lập cho từng dòng sản phẩm (P&G, Unilever).',
            hint: 'Hai mô hình kiến trúc thương hiệu đối lập nhau.',
          },
          {
            id: 'prd_fc03_3',
            front: 'Mở rộng Dòng (Line Extension) vs Mở rộng Thương hiệu (Brand Extension)',
            back: 'Line Extension thêm hương vị/kích cỡ trong cùng ngành hàng hiện tại; Brand Extension dùng tên thương hiệu cũ bước sang một ngành hàng mới.',
            hint: 'Brand Extension cần kiểm tra kỹ độ tương thích nhận thức (Perceived Fit).',
          },
          {
            id: 'prd_fc03_4',
            front: 'Loãng định vị thương hiệu (Brand Dilution)',
            back: 'Hiện tượng uy tín và hình ảnh sắc nét của thương hiệu bị suy yếu do mở rộng quá mức sang các sản phẩm không phù hợp hoặc kém chất lượng.',
            hint: 'Rủi ro lớn nhất của Brand Extension thiếu kiểm soát.',
          },
          {
            id: 'prd_fc03_5',
            front: 'Sáu tiêu chí chọn Yếu tố Nhận diện Thương hiệu (Keller)',
            back: 'Dễ nhớ (Memorable), Có ý nghĩa (Meaningful), Dễ yêu thích (Likable), Chuyển giao được (Transferable), Thích nghi được (Adaptable) và Bảo hộ được (Protectable).',
            hint: '3 tiêu chí xây dựng thương hiệu + 3 tiêu chí bảo vệ/mở rộng.',
          },
          {
            id: 'prd_fc03_6',
            front: 'Phễu Sức khỏe Thương hiệu (Brand Health Funnel)',
            back: 'Chuỗi chỉ số đo lường theo tầng: Nhận biết (Awareness) → Cân nhắc (Consideration) → Dùng thử (Trial) → Mua lặp lại (Repeat) → Ủng hộ (Advocacy).',
            hint: 'Giúp chẩn đoán đúng khâu bị tắc nghẽn trong quản trị thương hiệu.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prd_i03_quiz',
      moduleId: 'prd_m03',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 3: Thiết kế và Quản trị Thương hiệu Sản phẩm (6 câu)',
      summary: 'Kiểm tra hiểu biết về mô hình CBBE, kiến trúc thương hiệu, 4 chiến lược phát triển thương hiệu và hệ thống nhận diện.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prd_q03_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3: Thiết kế & Quản trị Thương hiệu',
            content: 'Tầng cao nhất trên đỉnh Kim tự tháp Tài sản Thương hiệu dựa trên Khách hàng (CBBE) của Kevin Lane Keller là tầng nào?',
            options: [
              { id: 'a', text: 'Cộng hưởng Thương hiệu (Brand Resonance)' },
              { id: 'b', text: 'Nhận diện Thương hiệu (Brand Salience)' },
              { id: 'c', text: 'Hiệu năng Sản phẩm (Brand Performance)' },
              { id: 'd', text: 'Định giá Khuyến mại' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Brand Resonance là đỉnh cao của CBBE — phản ánh mức độ trung thành sâu sắc, gắn kết cộng đồng và chủ động ủng hộ thương hiệu.',
          },
          {
            id: 'prd_q03_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3: Thiết kế & Quản trị Thương hiệu',
            content: 'Tập đoàn P&G sở hữu nhiều thương hiệu độc lập như Tide, Pampers, Gillette, Head & Shoulders mà ít nhấn mạnh tên P&G trên mặt trước bao bì. Đây là mô hình kiến trúc thương hiệu nào?',
            options: [
              { id: 'a', text: 'Ngôi nhà của các Thương hiệu (House of Brands)' },
              { id: 'b', text: 'Ngôi nhà Thương hiệu (Branded House)' },
              { id: 'c', text: 'Nhãn hàng riêng (Private Label)' },
              { id: 'd', text: 'Đồng thương hiệu (Co-branding)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'House of Brands xây dựng mỗi sản phẩm thành một thương hiệu độc lập nhằm phủ nhiều phân khúc và cô lập rủi ro khủng hoảng.',
          },
          {
            id: 'prd_q03_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Thiết kế & Quản trị Thương hiệu',
            content: 'Rủi ro chiến lược lớn nhất của kiến trúc "Ngôi nhà Thương hiệu" (Branded House) so với "House of Brands" là gì?',
            options: [
              { id: 'a', text: 'Sự cố chất lượng hoặc khủng hoảng truyền thông ở một dòng sản phẩm có thể ảnh hưởng dây chuyền đến uy tín toàn bộ thương hiệu mẹ' },
              { id: 'b', text: 'Chi phí xây dựng nhận diện thương hiệu cao gấp 10 lần House of Brands' },
              { id: 'c', text: 'Không thể áp dụng cho doanh nghiệp công nghệ hoặc thực phẩm' },
              { id: 'd', text: 'Không thể đăng ký bảo hộ nhãn hiệu độc quyền' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Vì mọi sản phẩm dùng chung một tên thương hiệu mẹ, khủng hoảng ở một mặt hàng dễ gây hiệu ứng domino tiêu cực lên cả danh mục.',
          },
          {
            id: 'prd_q03_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Thiết kế & Quản trị Thương hiệu',
            content: 'Việc một hãng mì ăn liền bổ sung thêm hương vị mới (ví dụ: vị bò hầm tiêu xanh) dưới đúng tên thương hiệu hiện có thuộc chiến lược phát triển thương hiệu nào?',
            options: [
              { id: 'a', text: 'Mở rộng Dòng (Line Extension)' },
              { id: 'b', text: 'Mở rộng Thương hiệu (Brand Extension)' },
              { id: 'c', text: 'Đa thương hiệu (Multibrands)' },
              { id: 'd', text: 'Thương hiệu Mới (New Brands)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Dùng tên thương hiệu hiện có để ra thêm biến thể/hương vị trong cùng danh mục sản phẩm hiện tại là Line Extension.',
          },
          {
            id: 'prd_q03_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3: Thiết kế & Quản trị Thương hiệu',
            content: 'Kết quả kiểm toán sức khỏe thương hiệu của một dòng đồ uống mới cho thấy: Nhận biết đạt 85%, Dùng thử đạt 60%, nhưng Mua lặp lại chỉ đạt 8%. Kết luận chẩn đoán nào sau đây là chính xác nhất?',
            options: [
              { id: 'a', text: 'Truyền thông quảng bá tạo độ nhận biết và kích thích dùng thử rất tốt, nhưng chất lượng/hương vị hoặc giá trị sản phẩm thực tế không đáp ứng kỳ vọng khách hàng' },
              { id: 'b', text: 'Doanh nghiệp chưa chi đủ ngân sách quảng cáo nhận diện thương hiệu' },
              { id: 'c', text: 'Logo có kích thước quá nhỏ trên bảng hiệu ngoài trời' },
              { id: 'd', text: 'Thương hiệu đã đạt đỉnh Cộng hưởng Thương hiệu (Brand Resonance)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tỷ lệ Awareness (85%) và Trial (60%) cao chứng tỏ Marketing truyền thông hiệu quả, nhưng Repeat tụt xuống 8% chỉ ra vấn đề nghiêm trọng ở chất lượng/trải nghiệm sản phẩm thực tế.',
          },
          {
            id: 'prd_q03_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3: Thiết kế & Quản trị Thương hiệu',
            content: 'Vì sao hãng kem đánh răng Colgate từng thất bại khi tung ra dòng sản phẩm "Bữa ăn đông lạnh mang thương hiệu Colgate" (Colgate Kitchen Entrees)?',
            options: [
              { id: 'a', text: 'Thiếu độ tương thích nhận thức (Perceived Fit) giữa liên tưởng hương vị kem đánh răng và thực phẩm, gây loãng định vị thương hiệu (Brand Dilution)' },
              { id: 'b', text: 'Vì Colgate chưa có độ nhận biết thương hiệu trên thị trường' },
              { id: 'c', text: 'Vì luật pháp cấm các công ty hàng tiêu dùng bán thực phẩm đông lạnh' },
              { id: 'd', text: 'Vì bao bì sản phẩm có màu đỏ quá nổi bật' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Mở rộng thương hiệu sang ngành hàng xung đột mạnh về liên tưởng cảm quan với ngành hàng gốc là bài học kinh điển về thất bại thiếu Perceived Fit.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 4: QUẢN TRỊ CHẤT LƯỢNG VÀ DỊCH VỤ SẢN PHẨM (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prd_i04_art1',
      moduleId: 'prd_m04',
      itemType: 'ARTICLE',
      title: 'Bài 4.1: Khái quát Quản trị Chất lượng Sản phẩm, 8 Chiều kích Garvin & Các Chỉ tiêu Đo lường',
      summary:
        'Bản chất chất lượng theo ISO 9000, 8 chiều kích chất lượng sản phẩm của David Garvin, bộ chỉ tiêu kỹ thuật – kinh tế và công cụ QFD (Ngôi nhà Chất lượng) chuyển hóa tiếng nói khách hàng.',
      contentText: `## 1. Bản chất Chất lượng Sản phẩm & 8 Chiều kích Chất lượng của David Garvin

Theo tiêu chuẩn quốc tế **ISO 9000**, **Chất lượng (*Quality*)** là *mức độ của một tập hợp các đặc tính vốn có của một sản phẩm đáp ứng các yêu cầu (nhu cầu và mong đợi của khách hàng)*. Như vậy, chất lượng không phải do nhà máy tự định nghĩa một chiều, mà phải được **khách hàng cảm nhận và xác nhận**.

Giáo sư **David A. Garvin** (Đại học Harvard) đã xây dựng khung phân tích kinh điển gồm **8 chiều kích chất lượng sản phẩm** giúp nhà quản trị sản phẩm không chỉ cạnh tranh bằng "ít lỗi" mà còn định vị chất lượng khác biệt:
1. **Hiệu năng (*Performance*):** Các đặc tính vận hành chính của sản phẩm (ví dụ: độ sắc nét màn hình TV, tốc độ xử lý laptop, khả năng tẩy sạch của bột giặt).
2. **Tính năng bổ trợ (*Features*):** Các đặc điểm tăng thêm sự tiện lợi (như chống nước IP68, sạc nhanh, điều khiển qua ứng dụng điện thoại).
3. **Độ tin cậy (*Reliability*):** Xác suất sản phẩm hoạt động không hỏng hóc trong một khoảng thời gian xác định (*MTBF — Mean Time Between Failures*).
4. **Tính phù hợp tiêu chuẩn (*Conformance*):** Mức độ thiết kế và sản xuất thực tế khớp đúng với thông số kỹ thuật và quy chuẩn an toàn (TCVN, FDA, CE, HACCP).
5. **Độ bền (*Durability*):** Tuổi thọ sử dụng thực tế của sản phẩm trước khi suy giảm hiệu năng hoặc phải thay thế.
6. **Khả năng sửa chữa – bảo trì (*Serviceability*):** Tốc độ, sự lịch thiệp, chi phí và độ dễ dàng khi bảo hành, thay thế linh kiện.
7. **Tính thẩm mỹ (*Aesthetics*):** Cảm nhận trực quan về kiểu dáng, màu sắc, mùi vị, chất liệu — mang tính chủ quan cao của từng phân khúc khách hàng.
8. **Chất lượng cảm nhận (*Perceived Quality*):** Ấn tượng chất lượng gián tiếp thông qua danh tiếng thương hiệu, xuất xứ quốc gia và đánh giá cộng đồng.

## 2. Các Chỉ tiêu Đánh giá Chất lượng Sản phẩm & Triển khai Chức năng Chất lượng (QFD)

Trong quản trị sản phẩm thực tiễn, chất lượng được lượng hóa qua 3 nhóm chỉ tiêu:
- **Chỉ tiêu kỹ thuật – sử dụng:** Tỷ lệ sản phẩm lỗi (*Defect Rate / DPMO*), chỉ số năng lực quy trình ($C_{pk}$), tuổi thọ trung bình, tiêu chuẩn an toàn vệ sinh.
- **Chỉ tiêu kinh tế — Chi phí Chất lượng (*Cost of Quality — CoQ*):** Gồm *Chi phí phòng ngừa* (đào tạo, thiết kế chuẩn), *Chi phí thẩm định* (kiểm tra QC), *Chi phí sai hỏng nội bộ* (phế phẩm, làm lại) và *Chi phí sai hỏng bên ngoài* (bảo hành, thu hồi sản phẩm, mất uy tín thương hiệu). Quy tắc vàng: **1 đồng đầu tư phòng ngừa tiết kiệm 10–100 đồng chi phí xử lý sai hỏng bên ngoài**.
- **Chỉ tiêu hài lòng khách hàng:** Tỷ lệ khiếu nại chất lượng, tỷ lệ đổi trả hàng (*Return Rate*), điểm đánh giá sao trung bình (Rating 1–5★).

### Công cụ QFD (*Quality Function Deployment — Ngôi nhà Chất lượng / House of Quality*)
Để tránh tình trạng đội kỹ thuật thiết kế sản phẩm khác xa điều khách hàng muốn, doanh nghiệp sử dụng ma trận **Ngôi nhà Chất lượng (QFD)** chuyển hóa trực tiếp **Tiếng nói Khách hàng (*Voice of Customer — VoC*: "Cái gì — WHATs")** thành **Thông số Kỹ thuật cụ thể (*Engineering Characteristics*: "Như thế nào — HOWs")** kèm đánh giá so sánh với đối thủ cạnh tranh.

> [!EXAMPLE]
> **Tình huống thực tiễn — Cách Toyota & Apple chọn Chiều kích Chất lượng khác nhau của Garvin:**
> Không một sản phẩm nào cần đạt điểm 10 ở cả 8 chiều kích cùng lúc (vì giá thành sẽ quá đắt). **Toyota** tập trung thắng tuyệt đối ở *Độ tin cậy (Reliability)*, *Độ bền (Durability)* và *Khả năng sửa chữa (Serviceability)*. Trong khi đó, **Apple** định vị dẫn đầu ở *Tính thẩm mỹ (Aesthetics)*, *Hiệu năng hệ sinh thái (Performance)* và *Chất lượng cảm nhận (Perceived Quality)*.

> [!TIP]
> Khi phân tích chất lượng sản phẩm trong bài tập nhóm (**CLO2**), hãy chấm điểm sản phẩm của doanh nghiệp bạn chọn theo **8 chiều kích Garvin (thang 1–10)** để chỉ ra ngay 2 chiều kích là điểm mạnh cạnh tranh và 1–2 chiều kích đang bị đối thủ vượt mặt!
> Nguồn: David A. Garvin (Harvard Business Review); OpenStax *Introduction to Business* (Operations & Quality Management).

> [!WARNING]
> **Cẩn trọng với Chi phí Sai hỏng Bên ngoài (*External Failure Cost*):** Một đợt thu hồi sản phẩm (*Product Recall*) do lỗi an toàn thực phẩm hoặc lỗi kỹ thuật không chỉ gây thiệt hại tài chính trực tiếp mà còn phá hủy tài sản thương hiệu tích lũy nhiều năm — luôn đặt tiêu chuẩn an toàn lên hàng đầu (**CLO6**).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prd_i04_art2',
      moduleId: 'prd_m04',
      itemType: 'ARTICLE',
      title: 'Bài 4.2: Quá trình Quản trị Chất lượng (TQM, Six Sigma, ISO 9001) & Quản trị Dịch vụ Sản phẩm, Bao gói',
      summary:
        'Chu trình cải tiến PDCA, hệ thống Quản trị chất lượng toàn diện (TQM), Six Sigma (DMAIC), tiêu chuẩn ISO 9001 và chiến lược quản trị dịch vụ bổ trợ, bao gói – ghi nhãn sản phẩm.',
      contentText: `## 1. Quá trình Quản trị Chất lượng: Chu trình PDCA, TQM, Six Sigma & ISO 9001

Quản trị chất lượng hiện đại đã tiến hóa từ giai đoạn **Kiểm tra cuối dây chuyền (*Quality Control — QC*: phát hiện lỗi sau khi đã làm hỏng)** sang **Đảm bảo chất lượng (*Quality Assurance — QA*: phòng ngừa lỗi ngay trong quy trình)** và **Quản trị Chất lượng Toàn diện (*Total Quality Management — TQM*)**.

### A. Chu trình Cải tiến Liên tục PDCA (Deming Cycle)
Mọi hệ thống chất lượng chuẩn mực đều vận hành theo vòng tròn 4 bước không ngừng nghỉ:
1. **Plan (Hoạch định):** Xác định mục tiêu chất lượng, tiêu chuẩn kỹ thuật và kế hoạch phòng ngừa lỗi.
2. **Do (Thực hiện):** Triển khai sản xuất thử hoặc áp dụng quy trình mới ở quy mô kiểm soát.
3. **Check (Kiểm tra):** Đo lường kết quả thực tế, đối chiếu với tiêu chuẩn mục tiêu và phân tích nguyên nhân gốc rễ sai lệch (Biểu đồ xương cá Ishikawa, Pareto 80/20).
4. **Act (Hành động điều chỉnh):** Chuẩn hóa cải tiến thành công trên toàn hệ thống hoặc khắc phục sai sót cho chu kỳ tiếp theo.

### B. So sánh 3 Hệ thống Quản trị Chất lượng Phổ biến

| Hệ thống | Triết lý cốt lõi | Công cụ / Quy trình tiêu biểu | Lợi ích cho Quản trị Sản phẩm |
| --- | --- | --- | --- |
| **TQM** (*Total Quality Management*) | Chất lượng là trách nhiệm của **mọi thành viên** từ lãnh đạo đến công nhân, lấy khách hàng làm trung tâm và cải tiến liên tục (*Kaizen*). | Vòng tròn chất lượng (QCC), 7 công cụ QC, PDCA. | Xây dựng văn hóa chất lượng bền vững trong toàn doanh nghiệp. |
| **Six Sigma** | Giảm thiểu biến động quy trình bằng thống kê để đạt mức **≤ 3,4 lỗi trên 1 triệu cơ hội (DPMO)**. | Chu trình **DMAIC** (*Define – Measure – Analyze – Improve – Control*). | Nâng cao độ đồng nhất tuyệt đối và cắt giảm mạnh chi phí phế phẩm. |
| **ISO 9001** | Hệ thống quản lý chất lượng chuẩn hóa quốc tế theo hướng tiếp cận quy trình và tư duy dựa trên rủi ro. | Tài liệu hóa SOP, đánh giá nội bộ và chứng nhận bên thứ ba. | Tạo "giấy thông hành" uy tín để sản phẩm vào siêu thị lớn và xuất khẩu. |

## 2. Quản trị Chất lượng Dịch vụ Sản phẩm (*Product Support Services*)

Đối với các sản phẩm kỹ thuật, điện máy, phần mềm hoặc hàng tiêu dùng giá trị cao, **dịch vụ hỗ trợ sản phẩm** (lắp đặt, hướng dẫn sử dụng, bảo trì định kỳ, tổng đài chăm sóc, chính sách đổi trả) quyết định trực tiếp sự hài lòng dài hạn.
- **Đo lường theo 5 tiêu chí SERVQUAL:** Độ tin cậy (*Reliability*), Độ phản hồi nhanh (*Responsiveness*), Năng lực phục vụ (*Assurance*), Sự thấu cảm (*Empathy*) và Phương tiện hữu hình (*Tangibles*).
- **Chính sách Cam kết Dịch vụ (*Service Guarantee*):** Chính sách "1 đổi 1 trong 30 ngày", "Hoàn tiền 100% nếu không hài lòng" hoặc "Bảo hành tận nhà trong 24 giờ" giúp giảm mạnh rủi ro cảm nhận khi khách mua sản phẩm mới.

## 3. Quyết định Bao gói và Ghi nhãn Sản phẩm (*Packaging & Labeling*)

Bao gói ngày nay không còn chỉ là lớp vỏ bảo vệ vật lý mà đóng vai trò **"Nhân viên bán hàng 5 giây tại điểm bán"**:
- **Ba lớp bao gói:** *Bao gói sơ cấp* (tiếp xúc trực tiếp sản phẩm: tuýp kem, chai thủy tinh), *Bao gói thứ cấp* (hộp giấy bảo vệ và truyền thông thương hiệu) và *Bao gói vận chuyển* (thùng carton, pallet).
- **Chức năng Marketing của Bao gói:** Thu hút ánh nhìn trên kệ hàng, tạo trải nghiệm mở hộp (*Unboxing*) đáng nhớ, tăng tính tiện lợi khi sử dụng (nắp bật, túi zip khóa kéo) và truyền tải cam kết bảo vệ môi trường (giảm nhựa, bao bì phân hủy sinh học).
- **Chức năng của Ghi nhãn (*Labeling*):** Nhận diện thương hiệu, phân loại cấp chất lượng, cung cấp thông tin pháp lý bắt buộc (thành phần, ngày sản xuất, hạn sử dụng, cảnh báo dị ứng, mã vạch/QR truy xuất nguồn gốc) và quảng bá định vị sản phẩm.

> [!EXAMPLE]
> **Tình huống thực tiễn — Điện Máy Xanh & Thế Giới Di Động thắng nhờ Quản trị Dịch vụ Sản phẩm:**
> Dù bán cùng một mẫu TV Samsung, máy lạnh Daikin hay điện thoại iPhone như nhiều đại lý khác, **Điện Máy Xanh** tạo khác biệt vượt trội ở lớp *Dịch vụ sản phẩm*: giao hàng và lắp đặt nhanh trong ngày, chính sách "1 đổi 1 trong 30 ngày nếu lỗi nhà sản xuất", bảo hành điện tử qua số điện thoại và đội ngũ kỹ thuật viên chuẩn hóa thái độ phục vụ theo quy trình SOP.

> [!TIP]
> Trong quản trị bao gói sản phẩm hiện đại, hãy kiểm tra **"Nguyên tắc 3 giây tại kệ hàng"**: đứng cách kệ siêu thị 2 mét, khách hàng có nhận ra ngay *thương hiệu là ai*, *sản phẩm là gì* và *lợi ích nổi bật nhất là gì* trong vòng 3 giây hay không?
> Nguồn: Philip Kotler, Gary Armstrong & Sridhar Balasubramanian (2024), *Principles of Marketing*, Chương 8; OpenStax *Introduction to Business*.

> [!WARNING]
> **Tránh hành vi "Tẩy xanh" (*Greenwashing*) trên bao bì (CLO6):** In các nhãn mác gây hiểu lầm như "100% thân thiện môi trường" hoặc "Hữu cơ tự nhiên" mà không có chứng nhận kiểm định thực tế sẽ làm mất niềm tin nghiêm trọng của người tiêu dùng và đối mặt với chế tài xử phạt quảng cáo sai sự thật.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prd_i04_vid',
      moduleId: 'prd_m04',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 4: Quản trị Chất lượng Toàn diện (TQM) & Cải tiến Liên tục',
      summary:
        'Video giảng giải học thuật từ Farhat Lectures về nguyên lý Quản trị chất lượng toàn diện (TQM), cải tiến liên tục Kaizen, tinh gọn và kiểm soát chi phí chất lượng.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=njrF7gKrVeQ',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prd_i04_fc',
      moduleId: 'prd_m04',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 4: Chất lượng Sản phẩm, TQM, QFD & Bao gói (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi: 8 chiều kích Garvin, QFD, Chi phí chất lượng CoQ, Six Sigma (DMAIC), PDCA và 3 lớp bao gói.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'prd_fc04_1',
            front: 'Tám chiều kích Chất lượng Sản phẩm (David Garvin)',
            back: 'Hiệu năng (Performance), Tính năng (Features), Độ tin cậy (Reliability), Phù hợp tiêu chuẩn (Conformance), Độ bền (Durability), Khả năng bảo trì (Serviceability), Thẩm mỹ (Aesthetics) và Chất lượng cảm nhận (Perceived Quality).',
            hint: 'Khung phân tích chất lượng toàn diện nhất trong quản trị sản phẩm.',
          },
          {
            id: 'prd_fc04_2',
            front: 'Ngôi nhà Chất lượng (QFD — Quality Function Deployment)',
            back: 'Công cụ ma trận chuyển hóa trực tiếp Tiếng nói Khách hàng (VoC — WHATs) thành các Thông số Kỹ thuật thiết kế cụ thể (HOWs).',
            hint: 'Thu hẹp khoảng cách giữa bộ phận Marketing và R&D.',
          },
          {
            id: 'prd_fc04_3',
            front: 'Bốn nhóm Chi phí Chất lượng (Cost of Quality — CoQ)',
            back: 'Chi phí phòng ngừa (Prevention), Chi phí thẩm định (Appraisal), Chi phí sai hỏng nội bộ (Internal Failure) và Chi phí sai hỏng bên ngoài (External Failure).',
            hint: 'Chi phí sai hỏng bên ngoài (thu hồi, mất uy tín) là đắt đỏ nhất.',
          },
          {
            id: 'prd_fc04_4',
            front: 'Six Sigma & Chu trình DMAIC',
            back: 'Phương pháp quản trị chất lượng hướng tới mức <= 3,4 lỗi trên 1 triệu cơ hội (DPMO), triển khai qua 5 bước: Define – Measure – Analyze – Improve – Control.',
            hint: 'Tập trung giảm thiểu độ biến động của quy trình sản xuất.',
          },
          {
            id: 'prd_fc04_5',
            front: 'Chu trình Cải tiến Liên tục PDCA (Deming)',
            back: 'Vòng lặp 4 bước: Plan (Hoạch định) → Do (Thực hiện) → Check (Kiểm tra) → Act (Hành động điều chỉnh & chuẩn hóa).',
            hint: 'Nền tảng vận hành của ISO 9001 và TQM.',
          },
          {
            id: 'prd_fc04_6',
            front: 'Ba lớp Bao gói Sản phẩm',
            back: 'Bao gói sơ cấp (tiếp xúc trực tiếp sản phẩm), Bao gói thứ cấp (hộp bảo vệ & truyền thông thương hiệu) và Bao gói vận chuyển (thùng carton, pallet).',
            hint: 'Bao gói hiện đại đóng vai trò "nhân viên bán hàng 5 giây tại kệ hàng".',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prd_i04_quiz',
      moduleId: 'prd_m04',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 4: Quản trị Chất lượng và Dịch vụ Sản phẩm (6 câu)',
      summary: 'Kiểm tra hiểu biết về 8 chiều kích Garvin, QFD, TQM/Six Sigma/ISO 9001, dịch vụ bổ trợ và bao gói – ghi nhãn.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prd_q04_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4: Quản trị Chất lượng & Dịch vụ Sản phẩm',
            content: 'Trong 8 chiều kích chất lượng sản phẩm của David Garvin, xác suất một chiếc máy lạnh hoạt động ổn định không hỏng hóc trong 5 năm đầu tiên thuộc chiều kích nào?',
            options: [
              { id: 'a', text: 'Độ tin cậy (Reliability)' },
              { id: 'b', text: 'Tính thẩm mỹ (Aesthetics)' },
              { id: 'c', text: 'Tính năng bổ trợ (Features)' },
              { id: 'd', text: 'Bao gói vận chuyển' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Reliability đo xác suất sản phẩm hoạt động chính xác, không hỏng hóc trong một khoảng thời gian xác định.',
          },
          {
            id: 'prd_q04_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4: Quản trị Chất lượng & Dịch vụ Sản phẩm',
            content: 'Mục tiêu thống kê chuẩn mực của phương pháp quản trị chất lượng Six Sigma là kiểm soát tỷ lệ lỗi không vượt quá bao nhiêu?',
            options: [
              { id: 'a', text: '3,4 lỗi trên 1 triệu cơ hội (DPMO)' },
              { id: 'b', text: '340 lỗi trên 1.000 sản phẩm' },
              { id: 'c', text: '10% sản phẩm lỗi mỗi lô' },
              { id: 'd', text: '60 lỗi trên 100 sản phẩm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Six Sigma hướng tới độ chính xác 99,99966%, tương đương tối đa 3,4 lỗi trên 1 triệu cơ hội.',
          },
          {
            id: 'prd_q04_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4: Quản trị Chất lượng & Dịch vụ Sản phẩm',
            content: 'Công cụ "Ngôi nhà Chất lượng" (QFD — Quality Function Deployment) giúp giải quyết điểm nghẽn nào trong quá trình thiết kế sản phẩm?',
            options: [
              { id: 'a', text: 'Chuyển hóa chính xác Tiếng nói Khách hàng (VoC) thành các thông số kỹ thuật thiết kế cụ thể cho đội R&D' },
              { id: 'b', text: 'Thay thế hoàn toàn việc kiểm tra an toàn thực phẩm' },
              { id: 'c', text: 'Tự động giảm 50% thuế giá trị gia tăng của sản phẩm' },
              { id: 'd', text: 'Thiết kế logo thương hiệu mà không cần hỏi khách hàng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'QFD là cầu nối định lượng giữa mong muốn của khách hàng (WHATs) và thông số kỹ thuật (HOWs).',
          },
          {
            id: 'prd_q04_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4: Quản trị Chất lượng & Dịch vụ Sản phẩm',
            content: 'Trong 4 nhóm Chi phí Chất lượng (CoQ), khoản chi phí cho một đợt thu hồi sản phẩm lỗi trên toàn quốc và bồi thường khách hàng thuộc nhóm nào?',
            options: [
              { id: 'a', text: 'Chi phí sai hỏng bên ngoài (External Failure Cost)' },
              { id: 'b', text: 'Chi phí phòng ngừa (Prevention Cost)' },
              { id: 'c', text: 'Chi phí thẩm định (Appraisal Cost)' },
              { id: 'd', text: 'Chi phí sai hỏng nội bộ (Internal Failure Cost)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Sai hỏng phát sinh sau khi sản phẩm đã giao tới tay khách hàng (bảo hành, thu hồi, kiện tụng, mất uy tín) là External Failure Cost — loại chi phí tốn kém nhất.',
          },
          {
            id: 'prd_q04_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4: Quản trị Chất lượng & Dịch vụ Sản phẩm',
            content: 'Một hãng mỹ phẩm thay chai thủy tinh nắp vặn bất tiện bằng chai vòi bơm định lượng (pump) đựng trong hộp giấy tái chế có mã QR kiểm tra thành phần. Hai lớp bao gói nào đã được cải tiến trực tiếp?',
            options: [
              { id: 'a', text: 'Bao gói sơ cấp (chai vòi bơm) và Bao gói thứ cấp (hộp giấy tái chế có mã QR)' },
              { id: 'b', text: 'Chỉ cải tiến Bao gói vận chuyển (pallet gỗ)' },
              { id: 'c', text: 'Không liên quan đến quyết định bao gói' },
              { id: 'd', text: 'Chỉ thay đổi giá trị cốt lõi mà không đổi bao gói' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Chai đựng trực tiếp mỹ phẩm là bao gói sơ cấp; hộp giấy bên ngoài truyền thông thương hiệu và QR là bao gói thứ cấp.',
          },
          {
            id: 'prd_q04_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4: Quản trị Chất lượng & Dịch vụ Sản phẩm',
            content: 'Một doanh nghiệp thực phẩm in nổi dòng chữ "100% Hữu cơ tự nhiên" lên bao bì dù nguyên liệu chưa từng đạt chứng nhận Organic nào nhằm bán giá cao hơn 30%. Hành vi này thuộc loại vi phạm nào?',
            options: [
              { id: 'a', text: 'Tẩy xanh (Greenwashing) và ghi nhãn sai sự thật, vi phạm pháp luật bảo vệ người tiêu dùng và đạo đức kinh doanh (CLO6)' },
              { id: 'b', text: 'Chiến lược sản phẩm gia tăng chuẩn mực' },
              { id: 'c', text: 'Áp dụng thành công tiêu chuẩn ISO 9001' },
              { id: 'd', text: 'Kỹ thuật cải tiến liên tục Kaizen' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Ghi nhãn xanh không có căn cứ chứng nhận là hành vi Greenwashing, vi phạm nghiêm trọng chuẩn mực đạo đức và luật quảng cáo/ghi nhãn.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 5: PHÁT TRIỂN SẢN PHẨM MỚI & CHU KỲ SỐNG SẢN PHẨM (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prd_i05_art1',
      moduleId: 'prd_m05',
      itemType: 'ARTICLE',
      title: 'Bài 5.1: Khái quát Sản phẩm mới, Quy trình Stage-Gate & Tư duy Thiết kế (Design Thinking / MVP)',
      summary:
        '6 nhóm phân loại sản phẩm mới của Booz-Allen-Hamilton, chiến lược phát triển sản phẩm mới, quy trình Stage-Gate quản trị rủi ro và tư duy tinh gọn Design Thinking / MVP.',
      contentText: `## 1. Khái niệm & 6 Nhóm Phân loại Sản phẩm Mới (Booz-Allen-Hamilton)

Trong Quản trị đổi mới sản phẩm, **Sản phẩm mới (*New Product*)** không chỉ là phát minh khoa học chưa từng tồn tại trên thế giới, mà là bất kỳ sản phẩm gốc, cải tiến, điều chỉnh hoặc nhãn hiệu mới nào được doanh nghiệp phát triển qua nỗ lực R&D và Marketing. Theo mô hình kinh điển của **Booz-Allen-Hamilton**, sản phẩm mới được phân thành **6 nhóm** dựa trên mức độ mới với **Thị trường** và mức độ mới với **Doanh nghiệp**:

1. **Sản phẩm mới với thế giới (*New-to-the-World* — ~10%):** Tạo ra một thị trường hoàn toàn mới (ví dụ: iPhone đầu tiên năm 2007, ChatGPT năm 2022). Rủi ro rất cao nhưng mang lại biên lợi nhuận đột phá.
2. **Dòng sản phẩm mới với doanh nghiệp (*New Product Lines* — ~20%):** Thị trường đã có nhưng doanh nghiệp lần đầu bước vào (ví dụ: VinFast bước vào mảng ô tô điện, Biti’s bước vào mảng giày thể thao Hunter).
3. **Bổ sung vào dòng sản phẩm hiện tại (*Additions to Existing Lines* — ~26%):** Thêm hương vị, kích cỡ, phiên bản mới vào dòng đang bán (ví dụ: Trà xanh 0 độ vị chanh không đường).
4. **Cải tiến và nâng cấp sản phẩm hiện có (*Improvements & Revisions* — ~26%):** Nâng cấp hiệu năng, thiết kế hoặc công thức tốt hơn thế hệ cũ (iPhone 16 thay thế iPhone 15).
5. **Tái định vị (*Repositioning* — ~7%):** Đưa sản phẩm hiện tại sang phân khúc khách hàng mới hoặc công dụng mới (ví dụ: Banking soda Arm & Hammer từ làm bánh sang khử mùi tủ lạnh).
6. **Giảm chi phí (*Cost Reductions* — ~11%):** Giữ nguyên hiệu năng nhưng tối ưu vật liệu/quy trình để hạ giá thành đáng kể.

## 2. Chiến lược Phát triển Sản phẩm Mới & Quy trình Stage-Gate (Robert Cooper)

Do tỷ lệ thất bại của sản phẩm mới trên thị trường tiêu dùng lên tới 40–70%, các tập đoàn toàn cầu áp dụng **Quy trình Cổng Giai đoạn (*Stage-Gate Process*)** của Tiến sĩ Robert G. Cooper để kiểm soát rủi ro đầu tư theo nguyên tắc **"Đạt chuẩn mới rót vốn tiếp (*Go / Kill / Hold / Recycle*)"**:

$$\\text{Ý tưởng} \\xrightarrow{\\text{Gate 1}} \\text{Sàng lọc sơ bộ} \\xrightarrow{\\text{Gate 2}} \\text{Lập luận Kinh doanh} \\xrightarrow{\\text{Gate 3}} \\text{Phát triển SP} \\xrightarrow{\\text{Gate 4}} \\text{Thử nghiệm} \\xrightarrow{\\text{Gate 5}} \\text{Tung thị trường}$$

- **Stages (Các giai đoạn):** Nơi đội ngũ liên chức năng (R&D, Marketing, Sản xuất, Tài chính) thực hiện nghiên cứu, thiết kế và thu thập bằng chứng giảm bất định.
- **Gates (Các cổng kiểm duyệt):** Nơi ban lãnh đạo (*Gatekeepers*) chấm điểm theo tiêu chí định sẵn để ra 1 trong 4 quyết định: **Go** (tiếp tục cấp vốn), **Kill** (khai tử sớm để cắt lỗ), **Hold** (tạm hoãn) hoặc **Recycle** (quay lại chỉnh sửa).

## 3. Thiết kế Sản phẩm Mới Hiện đại: Design Thinking & Sản phẩm Khả dụng Tối thiểu (MVP)

Trong kỷ nguyên số và khởi nghiệp đổi mới sáng tạo, mô hình **Tư duy Thiết kế (*Design Thinking* — 5 bước: Thấu cảm → Xác định vấn đề → Lên ý tưởng → Tạo mẫu nhanh → Thử nghiệm)** kết hợp phương pháp **Khởi nghiệp Tinh gọn (*Lean Startup*)** của Eric Ries giúp rút ngắn thời gian học hỏi từ thị trường:
- **Vòng lặp Xây dựng – Đo lường – Học hỏi (*Build – Measure – Learn*):** Thay vì tốn 2 năm và hàng triệu USD làm một sản phẩm "hoàn hảo" trong phòng kín rồi mới tung ra, doanh nghiệp tạo ra **Sản phẩm Khả dụng Tối thiểu (*Minimum Viable Product — MVP*)** — phiên bản đơn giản nhất có đủ tính năng cốt lõi để giải quyết nỗi đau khách hàng và kiểm chứng xem thị trường có sẵn sàng trả tiền không.
- Dựa trên dữ liệu phản hồi thực tế, nhóm sản phẩm quyết định **Kiên trì cải tiến (*Persevere*)** hoặc **Chuyển hướng chiến lược (*Pivot*)**.

> [!EXAMPLE]
> **Tình huống thực tiễn — Kết hợp Stage-Gate & MVP trong Phát triển Sản phẩm Số và FMCG tại Việt Nam:**
> Khi **MoMo** phát triển các sản phẩm tài chính mới (như Túi Thần Tài hay Ví Trả Sau), đội ngũ Product triển khai phiên bản **MVP** cho nhóm nhỏ 5% người dùng chọn lọc (*Pilot Rollout*), đo lường tỷ lệ kích hoạt, hành vi giao dịch và lỗi hệ thống theo từng tuần trước khi qua cổng duyệt rủi ro pháp lý – tài chính (*Gate*) để mở rộng ra hơn 30 triệu người dùng toàn quốc.

> [!TIP]
> **Khi nào dùng Stage-Gate, khi nào dùng Agile/MVP?** Với sản phẩm vật lý đòi hỏi vốn khuôn đúc nhà máy lớn (ô tô, đồ uống đóng chai, dược phẩm), **Stage-Gate** giúp tránh lãng phí vốn cố định; với sản phẩm phần mềm/dịch vụ số, **Agile & MVP** giúp tung nhanh và sửa lỗi tức thì. Xu hướng tối ưu hiện nay là **Hybrid Agile-Stage-Gate**!
> Nguồn: Robert G. Cooper (Stage-Gate International); OpenStax *Entrepreneurship* (Chương 6 & 10).

> [!WARNING]
> **Hiểu lầm phổ biến về MVP:** *Minimum Viable Product* **KHÔNG** có nghĩa là tung ra một sản phẩm cẩu thả, nhiều lỗi hay kém chất lượng! Chữ **Viable (Khả dụng)** nghĩa là sản phẩm tuy gọn nhẹ về số lượng tính năng nhưng phải giải quyết trọn vẹn và mượt mà nỗi đau cốt lõi của khách hàng mục tiêu.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prd_i05_art2',
      moduleId: 'prd_m05',
      itemType: 'ARTICLE',
      title: 'Bài 5.2: Quản trị Sản phẩm theo Chu kỳ sống (PLC) & Quyết định Loại bỏ Sản phẩm',
      summary:
        'Đặc trưng doanh thu – lợi nhuận – cạnh tranh và chiến lược 4P tương ứng ở 4 giai đoạn Chu kỳ sống sản phẩm (Giới thiệu, Tăng trưởng, Bão hòa, Suy thoái), chiến lược kéo dài PLC và quy trình loại bỏ sản phẩm.',
      contentText: `## 1. Bốn Giai đoạn của Chu kỳ sống Sản phẩm (*Product Life Cycle — PLC*)

Giống như một sinh vật sống, mọi sản phẩm đều trải qua quá trình ra đời, lớn lên, trưởng thành và suy thoái (sau giai đoạn Phát triển sản phẩm có doanh thu bằng 0 và chi phí đầu tư âm). **Mô hình Chu kỳ sống Sản phẩm (PLC)** mô tả diễn biến của **Doanh số** và **Lợi nhuận** qua 4 giai đoạn thương mại:

| Giai đoạn PLC | Đặc điểm Doanh số & Lợi nhuận | Mức độ Cạnh tranh | Mục tiêu & Chiến lược Sản phẩm – Marketing Trọng tâm |
| --- | --- | --- | --- |
| **1. Giới thiệu (*Introduction*)** | Doanh số tăng chậm; lợi nhuận **âm hoặc rất thấp** do chi phí tung hàng và R&D lớn. | Rất ít đối thủ trực tiếp. | **Tạo nhận biết & khuyến khích dùng thử:** Cung cấp phiên bản sản phẩm cơ bản, giá Hớt váng (*Skimming*) hoặc Thâm nhập (*Penetration*), phân phối chọn lọc, truyền thông giáo dục thị trường. |
| **2. Tăng trưởng (*Growth*)** | Doanh số tăng vọt; lợi nhuận **tăng nhanh và đạt đỉnh** nhờ kinh tế theo quy mô. | Nhiều đối thủ mới nhảy vào sao chép. | **Tối đa hóa thị phần:** Bổ sung tính năng mới, cải tiến chất lượng, mở rộng mẫu mã, mở rộng tối đa độ phủ kênh phân phối, chuyển truyền thông từ nhận biết sang xây dựng **ưa thích thương hiệu**. |
| **3. Bão hòa (*Maturity*)** | Doanh số đạt đỉnh rồi chững lại; lợi nhuận **bắt đầu giảm** do cạnh tranh giá gay gắt. | Cạnh tranh khốc liệt, dư thừa công suất. | **Bảo vệ thị phần & tối đa hóa lợi nhuận:** Thực hiện **3 hướng cải biến** (Cải biến thị trường, Cải biến sản phẩm, Cải biến Marketing Mix 4P) để kéo dài vòng đời. |
| **4. Suy thoái (*Decline*)** | Doanh số và lợi nhuận **giảm mạnh kéo dài** do công nghệ mới hoặc thị hiếu thay đổi. | Đối thủ yếu rút lui dần. | **Cắt giảm chi phí & Rút lui có trật tự:** Chọn 1 trong 3 phương án: **Duy trì tái định vị (*Maintain*)**, **Thu hoạch (*Harvest*)** hoặc **Loại bỏ (*Drop*)**. |

## 2. Các Dạng Đường cong PLC Đặc biệt & Chiến lược Kéo dài Giai đoạn Bão hòa

Không phải mọi sản phẩm đều đi theo đường cong hình chuông kinh điển:
- **Phong cách (*Style*):** Tồn tại lâu dài và có thể quay lại theo chu kỳ nhiều thập kỷ (như quần ống loe, kiến trúc tối giản).
- **Thời trang (*Fashion*):** Tăng trưởng từ từ, phổ biến trong một thời gian rồi suy thoái chậm.
- **Mốt nhất thời (*Fad*):** Bùng nổ cực nhanh nhờ hiệu ứng mạng xã hội rồi sụp đổ gần như tức thì sau vài tháng (ví dụ: đồ chơi Fidget Spinner, trà chanh giã tay, bánh đồng xu phô mai). Nhà quản trị sản phẩm tuyệt đối không nên đầu tư nhà máy cố định lớn cho một sản phẩm mang tính *Fad*!

### Ba Kỹ thuật Kéo dài Vòng đời Sản phẩm ở Giai đoạn Bão hòa:
1. **Cải biến Thị trường (*Market Modification*):** Tìm nhóm người dùng mới (ví dụ: sữa Ensure mở rộng từ người bệnh sang người trung niên chăm sóc sức khỏe chủ động), tìm công dụng mới hoặc tăng tần suất sử dụng.
2. **Cải biến Sản phẩm (*Product Modification*):** Nâng cấp chất lượng, thay đổi công thức (không đường, ít béo), cải tiến bao bì tiện lợi hơn.
3. **Cải biến Marketing Mix:** Điều chỉnh giá gói combo, đổi kênh phân phối sang thương mại điện tử/livestream, làm mới thông điệp truyền thông.

## 3. Quy trình Ra quyết định Loại bỏ Sản phẩm (*Product Deletion / Sunsetting*)

Nhiều doanh nghiệp giữ lại quá nhiều sản phẩm "xác sống" (doanh thu teo tóp, biên lợi nhuận âm) vì tâm lý tiếc nuối chi phí chìm (*Sunk Cost Fallacy*), làm phân tán ngân sách và thời gian quản trị. Quy trình loại bỏ sản phẩm gồm 3 bước:
1. **Nhận diện ứng viên loại bỏ:** Dựa trên các cờ đỏ (doanh số giảm liên tục ≥ 4 quý, biên lợi nhuận gộp thấp hơn chuẩn tối thiểu, chi phí lưu kho/bảo trì tăng cao).
2. **Đánh giá tác động liên đới:** Kiểm tra xem sản phẩm này có đóng vai trò giữ chân khách hàng lớn cho các sản phẩm chủ lực khác không (hiệu ứng danh mục).
3. **Triển khai Rút lui (*Phase-out*):** Chọn phương án **Thu hoạch (*Harvest*)** — cắt toàn bộ chi phí quảng cáo/R&D, tăng nhẹ giá hoặc bán nốt tồn kho để vắt kiệt dòng tiền — hoặc **Ngừng sản xuất hoàn toàn (*Immediate Drop*)** kèm thông báo sớm cho khách hàng và phương án chuyển đổi sang sản phẩm thay thế nhằm bảo vệ uy tín thương hiệu (**CLO6**).

> [!EXAMPLE]
> **Tình huống thực tiễn — Cách Milo & Coca-Cola kéo dài Giai đoạn Bão hòa hàng chục năm:**
> Thay vì để dòng thức uống lúa mạch truyền thống rơi vào suy thoái, **Milo** liên tục thực hiện *Cải biến sản phẩm & thị trường*: ra mắt hộp uống liền tiện lợi mang đi học, dòng ít đường đáp ứng nỗi lo béo phì của phụ huynh, dòng Milo Đậm vị cho giới trẻ và gắn thương hiệu với các giải thể thao học đường (*Năng động Việt Nam*), tạo ra nhiều chu kỳ tăng trưởng mới nối tiếp nhau (*Scalloped PLC*).

> [!TIP]
> Khi viết tiểu luận **RUB019b**, hãy xác định rõ **sản phẩm chủ lực của doanh nghiệp đang ở giai đoạn nào của PLC** (dựa trên tốc độ tăng trưởng doanh thu 3 năm gần nhất và số lượng đối thủ) để đề xuất chiến lược 4P tương thích — tránh đề xuất "đổ tiền quảng cáo rầm rộ tăng nhận biết" cho một sản phẩm đã ở cuối giai đoạn Suy thoái!
> Nguồn: Philip Kotler, Gary Armstrong & Sridhar Balasubramanian (2024), *Principles of Marketing*, Chương 9; Open Textbook Library *Principles of Marketing*.

> [!WARNING]
> **Bẫy "Tự tiên tri" (*Self-Fulfilling Prophecy*) của PLC:** Chu kỳ sống sản phẩm là công cụ chẩn đoán, **không phải định mệnh bất biến**. Nếu ban lãnh đạo vội kết luận sản phẩm đã vào Suy thoái rồi cắt sạch ngân sách hỗ trợ khi thị trường vẫn còn nhu cầu, chính hành động cắt giảm đó sẽ giết chết sản phẩm!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prd_i05_vid',
      moduleId: 'prd_m05',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 5: Quy trình Stage-Gate trong Phát triển Sản phẩm Mới',
      summary:
        'Video hướng dẫn chi tiết từng bước triển khai quy trình Stage-Gate (Các giai đoạn phát triển & Các cổng ra quyết định Go/Kill) giúp giảm thiểu rủi ro khi phát triển sản phẩm mới.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=2N5xRn8WpJQ',
      config: {},
      estimatedMinutes: 9,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prd_i05_fc',
      moduleId: 'prd_m05',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 5: Phát triển SP mới, Stage-Gate & Chu kỳ sống PLC (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi: 6 nhóm sản phẩm mới, Stage-Gate, MVP, 4 giai đoạn PLC, Fad vs Style và Harvest vs Drop.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'prd_fc05_1',
            front: 'Quy trình Stage-Gate (Robert Cooper)',
            back: 'Mô hình quản trị phát triển sản phẩm mới chia thành các Giai đoạn (Stages) làm việc liên chức năng xen kẽ các Cổng kiểm duyệt (Gates) ra quyết định Go / Kill / Hold / Recycle.',
            hint: 'Giúp kiểm soát rủi ro đầu tư và cắt lỗ sớm ý tưởng yếu.',
          },
          {
            id: 'prd_fc05_2',
            front: 'Sản phẩm Khả dụng Tối thiểu (MVP)',
            back: 'Phiên bản sản phẩm tinh gọn nhất có đủ tính năng cốt lõi để giải quyết nỗi đau khách hàng và thu thập phản hồi kiểm chứng thị trường nhanh nhất với chi phí thấp nhất.',
            hint: 'Minimum Viable Product — cốt lõi của Lean Startup.',
          },
          {
            id: 'prd_fc05_3',
            front: 'Đặc điểm Lợi nhuận qua 4 giai đoạn Chu kỳ sống Sản phẩm (PLC)',
            back: 'Giới thiệu: Âm/rất thấp; Tăng trưởng: Tăng mạnh và đạt đỉnh; Bão hòa: Bắt đầu giảm dần do cạnh tranh giá; Suy thoái: Giảm mạnh kéo dài.',
            hint: 'Đỉnh lợi nhuận thường đến sớm hơn đỉnh doanh số.',
          },
          {
            id: 'prd_fc05_4',
            front: 'Mốt nhất thời (Fad) trong PLC',
            back: 'Sản phẩm bùng nổ doanh số cực nhanh nhờ hiệu ứng đám đông nhưng cũng sụp đổ gần như tức thì sau vài tháng.',
            hint: 'Tuyệt đối không nên đầu tư tài sản cố định lớn cho sản phẩm mang tính Fad.',
          },
          {
            id: 'prd_fc05_5',
            front: 'Ba hướng kéo dài Giai đoạn Bão hòa (Maturity)',
            back: '1) Cải biến Thị trường (tìm khách mới/công dụng mới), 2) Cải biến Sản phẩm (nâng cấp chất lượng/công thức/bao bì), 3) Cải biến Marketing Mix (giá, kênh, truyền thông).',
            hint: 'Giúp tạo ra đường cong PLC hình vỏ sò (Scalloped PLC).',
          },
          {
            id: 'prd_fc05_6',
            front: 'Thu hoạch (Harvest) vs Loại bỏ (Drop) ở giai đoạn Suy thoái',
            back: 'Harvest cắt giảm tối đa chi phí R&D và quảng cáo để vắt kiệt dòng tiền còn lại từ khách trung thành; Drop là ngừng sản xuất và rút hoàn toàn sản phẩm khỏi danh mục.',
            hint: 'Cần loại bỏ tâm lý tiếc nuối chi phí chìm (Sunk Cost Fallacy).',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prd_i05_quiz',
      moduleId: 'prd_m05',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 5: Phát triển Sản phẩm mới & Chu kỳ sống PLC (6 câu)',
      summary: 'Kiểm tra hiểu biết về 6 nhóm sản phẩm mới, quy trình Stage-Gate, MVP và chiến lược quản trị 4 giai đoạn PLC.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prd_q05_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5: Phát triển SP mới & PLC',
            content: 'Trong quy trình Stage-Gate của Robert Cooper, 4 quyết định quản trị có thể đưa ra tại mỗi "Cổng kiểm duyệt" (Gate) là gì?',
            options: [
              { id: 'a', text: 'Go (Tiếp tục), Kill (Dừng/Khai tử), Hold (Tạm hoãn) và Recycle (Chỉnh sửa lại)' },
              { id: 'b', text: 'Chỉ duy nhất một quyết định là luôn cấp thêm vốn' },
              { id: 'c', text: 'Mua lại đối thủ, Bán nhà máy, Tăng giá và Đổi tên công ty' },
              { id: 'd', text: 'Khảo sát, Đóng gói, Vận chuyển và Bảo hành' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Cổng kiểm duyệt (Gate) là điểm lọc rủi ro giúp lãnh đạo quyết định Go / Kill / Hold / Recycle dựa trên dữ liệu và tiêu chí định sẵn.',
          },
          {
            id: 'prd_q05_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5: Phát triển SP mới & PLC',
            content: 'Trong 4 giai đoạn thương mại của Chu kỳ sống Sản phẩm (PLC), giai đoạn nào thường có đặc trưng doanh số tăng chậm và lợi nhuận âm hoặc rất thấp?',
            options: [
              { id: 'a', text: 'Giai đoạn Giới thiệu (Introduction)' },
              { id: 'b', text: 'Giai đoạn Tăng trưởng (Growth)' },
              { id: 'c', text: 'Giai đoạn Bão hòa (Maturity)' },
              { id: 'd', text: 'Giai đoạn Tái sinh' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Ở giai đoạn Giới thiệu, thị trường chưa biết đến sản phẩm nên doanh số còn thấp trong khi chi phí truyền thông và phân phối ban đầu rất lớn.',
          },
          {
            id: 'prd_q05_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5: Phát triển SP mới & PLC',
            content: 'Phát biểu nào sau đây giải thích ĐÚNG NHẤT bản chất của Sản phẩm Khả dụng Tối thiểu (MVP)?',
            options: [
              { id: 'a', text: 'Phiên bản tinh gọn nhất có đủ giá trị cốt lõi để khách hàng sử dụng được ngay, giúp doanh nghiệp kiểm chứng nhu cầu thật với chi phí thấp' },
              { id: 'b', text: 'Sản phẩm làm cẩu thả, nhiều lỗi kỹ thuật để bán giá siêu rẻ' },
              { id: 'c', text: 'Bản vẽ giấy hoàn toàn không thể tương tác hay thử nghiệm với khách hàng' },
              { id: 'd', text: 'Sản phẩm đã tích hợp đầy đủ 100% mọi tính năng dự kiến cho 5 năm tới' },
            ],
            correctOptionIds: ['a'],
            explanation: 'MVP tối giản số lượng tính năng phụ nhưng vẫn đảm bảo tính khả dụng (Viable) để giải quyết đúng nỗi đau cốt lõi và thu dữ liệu học hỏi thực tế.',
          },
          {
            id: 'prd_q05_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5: Phát triển SP mới & PLC',
            content: 'Theo phân loại 6 nhóm sản phẩm mới của Booz-Allen-Hamilton, việc một hãng đồ uống bổ sung thêm phiên bản "Ít đường" vào dòng trà xanh đang bán chạy thuộc nhóm nào?',
            options: [
              { id: 'a', text: 'Bổ sung vào dòng sản phẩm hiện tại (Additions to Existing Product Lines)' },
              { id: 'b', text: 'Sản phẩm mới với thế giới (New-to-the-World)' },
              { id: 'c', text: 'Dòng sản phẩm hoàn toàn mới với doanh nghiệp' },
              { id: 'd', text: 'Loại bỏ sản phẩm suy thoái' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thêm biến thể/hương vị mới vào dòng sản phẩm doanh nghiệp đang kinh doanh thuộc nhóm Additions to Existing Product Lines.',
          },
          {
            id: 'prd_q05_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5: Phát triển SP mới & PLC',
            content: 'Một món ăn vặt (như bánh đồng xu phô mai hay trà chanh giã tay) bùng nổ hàng nghìn lượt xếp hàng trong 2 tháng rồi sụt giảm doanh số tới 85% ngay tháng thứ 4. Dạng đường cong PLC này là gì và doanh nghiệp nên ứng xử ra sao?',
            options: [
              { id: 'a', text: 'Mốt nhất thời (Fad) — chỉ nên tận dụng nhanh mô hình vốn lưu động thấp, tuyệt đối không đầu tư nhà máy hay hợp đồng thuê mặt bằng cố định dài hạn' },
              { id: 'b', text: 'Phong cách (Style) — nên vay vốn xây nhà máy công suất lớn chuẩn bị cho 20 năm tới' },
              { id: 'c', text: 'Giai đoạn Giới thiệu của sản phẩm thiết yếu — cần tăng gấp 5 lần ngân sách quảng cáo TV' },
              { id: 'd', text: 'Bò sữa bền vững — không cần điều chỉnh mô hình kinh doanh' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Fad tăng và sụp đổ cực nhanh; sai lầm chết người của nhiều nhà đầu tư là đổ vốn cố định lớn đúng lúc đỉnh trào lưu sắp kết thúc.',
          },
          {
            id: 'prd_q05_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5: Phát triển SP mới & PLC',
            content: 'Dòng máy nghe nhạc MP3 cũ của công ty đã giảm doanh số 6 quý liên tiếp do người dùng chuyển sang smartphone, nhưng vẫn còn một nhóm nhỏ khách hàng trung thành mua đều đặn. Công ty quyết định cắt toàn bộ chi phí quảng cáo và R&D, chỉ bán nốt linh kiện tồn kho để thu tối đa dòng tiền ròng. Đây là chiến lược nào?',
            options: [
              { id: 'a', text: 'Thu hoạch (Harvesting)' },
              { id: 'b', text: 'Mở rộng dòng sản phẩm (Line Extension)' },
              { id: 'c', text: 'Định giá thâm nhập thị trường mới' },
              { id: 'd', text: 'Cải biến sản phẩm đột phá' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Harvesting là chiến lược cắt tối đa chi phí hỗ trợ ở giai đoạn Suy thoái để vắt kiệt dòng tiền dương trước khi chính thức rút lui.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 6: XÂY DỰNG VÀ LỰA CHỌN Ý TƯỞNG SẢN PHẨM MỚI (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prd_i06_art1',
      moduleId: 'prd_m06',
      itemType: 'ARTICLE',
      title: 'Bài 6.1: Xây dựng Ý tưởng Sản phẩm mới (SCAMPER, VoC, Open Innovation) & Sàng lọc Ý tưởng',
      summary:
        'Nguồn tạo sinh ý tưởng nội bộ và bên ngoài, kỹ thuật tư duy sáng tạo SCAMPER, Đổi mới Mở (Open Innovation) và công cụ sàng lọc định lượng bằng Mô hình Chấm điểm Trọng số & Ma trận R-W-W.',
      contentText: `## 1. Xây dựng & Tạo sinh Ý tưởng Sản phẩm mới (*Idea Generation*)

Quá trình phát triển sản phẩm mới bắt đầu bằng một "phễu ý tưởng" thật rộng: trung bình cần hàng chục ý tưởng thô để chọn lọc ra 1 sản phẩm thương mại thành công. Doanh nghiệp khai thác ý tưởng từ **2 nguồn chính**:
- **Nguồn Nội bộ:** Đội ngũ R&D, kỹ sư sản xuất, nhân viên bán hàng tuyến đầu, tổng đài chăm sóc khách hàng (những người nghe khiếu nại hàng ngày) và chương trình khuyến khích sáng kiến nội bộ (*Intrapreneurship* — như chính sách "20% thời gian tự do sáng tạo" của Google từng sinh ra Gmail).
- **Nguồn Bên ngoài (*Open Innovation — Đổi mới Mở*):** Phỏng vấn **Khách hàng dẫn đầu (*Lead Users*)**, phân tích **Tiếng nói Khách hàng (*Voice of Customer — VoC*)** từ đánh giá thương mại điện tử/mạng xã hội, học hỏi từ đối thủ cạnh tranh, hợp tác với nhà cung cấp, viện nghiên cứu, trường đại học và **Đồng sáng tạo cộng đồng (*Crowdsourcing* — như nền tảng LEGO Ideas)**.

### Kỹ thuật Tư duy Sáng tạo có Hệ thống: Mô hình SCAMPER
Thay vì ngồi chờ cảm hứng ngẫu nhiên, nhóm phát triển sản phẩm áp dụng bộ 7 câu hỏi **SCAMPER** lên sản phẩm hiện tại:
- **S — Substitute (Thay thế):** Có thể thay nguyên liệu nhựa bằng bã cà phê/tre? Thay đường tinh luyện bằng đường ăn kiêng tự nhiên?
- **C — Combine (Kết hợp):** Kết hợp 2 công dụng trong 1 (ví dụ: kem chống nắng tích hợp dưỡng ẩm nâng tông, nồi chiên không dầu kết hợp hấp)?
- **A — Adapt (Thích nghi):** Học hỏi ý tưởng từ ngành khác (ví dụ: cơ chế viên nén cà phê Nespresso áp dụng sang máy pha trà/mặt nạ dưỡng da)?
- **M — Modify / Magnify / Minify (Điều chỉnh / Phóng đại / Thu nhỏ):** Làm gói du lịch mini tiện mang lên máy bay hoặc phiên bản siêu tiết kiệm cho gia đình?
- **P — Put to another use (Công dụng mới):** Tận dụng phụ phẩm nông nghiệp (vỏ thanh long, bã mía) làm bao bì hoặc thực phẩm chức năng?
- **E — Eliminate (Loại bỏ):** Cắt bỏ thành phần gây lo ngại (sữa không đường, nước tẩy trang không cồn, mỹ phẩm không paraben)?
- **R — Reverse / Rearrange (Đảo ngược / Sắp xếp lại):** Đảo ngược quy trình sử dụng (bộ nguyên liệu nấu ăn *Meal Kit* sơ chế sẵn giao tận nhà)?

## 2. Lựa chọn & Sàng lọc Ý tưởng (*Idea Screening*)

Mục tiêu của sàng lọc là **loại bỏ sớm các ý tưởng kém khả thi** trước khi tốn chi phí R&D khổng lồ, đồng thời tránh hai sai lầm thống kê kinh điển:
- **Sai lầm Loại bỏ (*Drop Error*):** Vứt bỏ nhầm một ý tưởng xuất sắc có tiềm năng lớn.
- **Sai lầm Chấp nhận (*Go Error*):** Để lọt một ý tưởng yếu kém vào giai đoạn phát triển tốn kém.

### A. Khung Sàng lọc Nhanh R-W-W (*Real – Win – Worth Doing*)
Mọi ý tưởng phải vượt qua 3 câu hỏi cốt tử:
1. **Is it REAL? (Có thật không?):** Nhu cầu thị trường có thật không? Sản phẩm có khả thi về kỹ thuật và nguồn cung không?
2. **Can we WIN? (Ta có thắng được không?):** Sản phẩm có lợi thế cạnh tranh khác biệt bền vững không? Doanh nghiệp có đủ năng lực vượt qua đối thủ không?
3. **Is it WORTH doing? (Có đáng làm không?):** Tỷ suất sinh lời dự kiến có xứng đáng với rủi ro và phù hợp chiến lược thương hiệu dài hạn không?

### B. Mô hình Chấm điểm Trọng số (*Weighted Scoring Model*)
Để so sánh khách quan nhiều ý tưởng ứng viên, nhóm dùng công thức tính điểm tổng hợp $S_j$:

$$S_j = \\sum_{i=1}^{n} w_i \\cdot x_{ij}, \\quad \\text{với } \\sum_{i=1}^{n} w_i = 1$$

| Tiêu chí sàng lọc | Trọng số $w_i$ | Ý tưởng A: Sữa hạt đóng lon | Ý tưởng B: Trà kombucha đóng chai | Ý tưởng C: Nước tăng lực thảo mộc |
| --- | :---: | :---: | :---: | :---: |
| Quy mô & Tăng trưởng nhu cầu | 0,30 | 9 (2,70) | 8 (2,40) | 7 (2,10) |
| Mức độ khác biệt & Lợi thế cạnh tranh | 0,25 | 7 (1,75) | 9 (2,25) | 6 (1,50) |
| Khả năng tương thích dây chuyền & Kênh | 0,25 | 8 (2,00) | 6 (1,50) | 9 (2,25) |
| Biên lợi nhuận dự kiến & Mức độ rủi ro | 0,20 | 8 (1,60) | 8 (1,60) | 7 (1,40) |
| **Tổng điểm Trọng số $S_j$** | **1,00** | **8,05 (Chọn 1)** | **7,75 (Dự phòng)** | **7,25 (Loại)** |

> [!EXAMPLE]
> **Tình huống thực tiễn — Nền tảng Đồng sáng tạo LEGO Ideas (*Open Innovation*):**
> Thay vì chỉ dựa vào đội ngũ thiết kế nội bộ, LEGO mở cổng **LEGO Ideas** cho phép người hâm mộ toàn cầu gửi ý tưởng bộ lắp ráp mới. Bất kỳ ý tưởng nào đạt đủ **10.000 lượt bình chọn cộng đồng** (vượt qua bài kiểm tra *Is it Real?*) sẽ được hội đồng chuyên gia LEGO thẩm định kỹ thuật và thương mại (*Win & Worth*). Tác giả ý tưởng được chọn sẽ nhận 1% doanh thu toàn cầu — biến khách hàng thành đội ngũ R&D khổng lồ!

> [!TIP]
> Trong bài Tiểu luận **RUB019b**, đừng chỉ đưa ra duy nhất 1 ý tưởng sản phẩm mới rồi khen hay! Hãy dùng **SCAMPER** tạo ra **3 ý tưởng ứng viên**, sau đó lập **Bảng chấm điểm Trọng số + R-W-W** để chứng minh khách quan vì sao nhóm chọn 1 ý tưởng tốt nhất — đó là điểm cộng cực lớn cho **CLO3**!
> Nguồn: Philip Kotler, Gary Armstrong & Sridhar Balasubramanian (2024), *Principles of Marketing*, Chương 9; OpenStax *Entrepreneurship*.

> [!WARNING]
> **Tránh "Hội chứng Yêu ý tưởng của chính mình" (*Confirmation Bias*):** Khi sàng lọc ý tưởng, nếu người đề xuất tự chấm điểm mà không có phản biện độc lập từ bộ phận Tài chính, Sản xuất và khách hàng mục tiêu, bảng điểm rất dễ bị bóp méo dẫn tới **Go Error** gây thiệt hại nặng.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prd_i06_art2',
      moduleId: 'prd_m06',
      itemType: 'ARTICLE',
      title: 'Bài 6.2: Phát triển Khái niệm (Concept Testing), Nguyên mẫu (Prototype) & Thử nghiệm Sản phẩm mới',
      summary:
        'Chuyển hóa ý tưởng thành Khái niệm sản phẩm, phương pháp kiểm chứng Concept Testing, chế tạo nguyên mẫu (Prototype), thử nghiệm Alpha/Beta và 3 hình thức Thử nghiệm Thị trường (Test Marketing).',
      contentText: `## 1. Phát triển và Thử nghiệm Khái niệm Sản phẩm (*Concept Development & Testing*)

Cần phân biệt rõ 3 khái niệm hay bị dùng lẫn lộn:
- **Ý tưởng sản phẩm (*Product Idea*):** Ý niệm sơ khai về một sản phẩm có thể làm (ví dụ: *"Nước giải khát bổ sung chất xơ từ trái cây Việt"*).
- **Khái niệm sản phẩm (*Product Concept*):** Phiên bản chi tiết hóa ý tưởng bằng **ngôn ngữ lợi ích có ý nghĩa với người tiêu dùng** (ví dụ: *"Thức uống hòa tan vị ổi hồng bổ sung 5g chất xơ tự nhiên, 0g đường tinh luyện, giúp dân văn phòng đẹp da và tiêu hóa khỏe chỉ trong 30 giây pha chế, giá 15.000đ/gói"*).
- **Hình ảnh sản phẩm (*Product Image*):** Cách người tiêu dùng thực sự cảm nhận về sản phẩm đó khi ra thị trường.

### Thử nghiệm Khái niệm (*Concept Testing*)
Trước khi tốn tiền chế tạo mẫu thật, doanh nghiệp trình bày **Bản mô tả Khái niệm** (bằng văn bản, hình vẽ 3D hoặc video mô phỏng) cho nhóm khách hàng mục tiêu và đo lường 5 chỉ số:
1. **Độ dễ hiểu & Tin cậy (*Communicability & Believability*):** Khách có hiểu ngay lợi ích và tin tưởng cam kết không?
2. **Mức độ giải quyết nhu cầu (*Need Level*):** Sản phẩm có giải quyết nỗi đau thực sự không?
3. **Độ khác biệt (*Uniqueness*):** Có nổi trội so với sản phẩm họ đang dùng không?
4. **Ý định mua (*Purchase Intent — Top-2-Box*):** Tỷ lệ khách chọn *"Chắc chắn mua"* hoặc *"Có thể sẽ mua"* (thường phải đạt ngưỡng kỳ vọng mới qua cổng).
5. **Đánh giá mức giá dự kiến (*Value for Money*).**

## 2. Phát triển Sản phẩm Hiện thực & Chế tạo Nguyên mẫu (*Prototyping*)

Khi khái niệm vượt qua bài kiểm tra, đội R&D và Thiết kế chuyển hóa mô tả trên giấy thành **Nguyên mẫu (*Prototype*)** có thể cầm nắm, nếm thử hoặc tương tác thực tế:
- **Nguyên mẫu độ trung thực thấp (*Low-Fidelity Prototype*):** Bản phác thảo giấy, mô hình in 3D thô, khung dây giao diện (*Wireframe* trên Figma) — chi phí cực thấp, giúp sửa nhanh cấu trúc ngay từ đầu.
- **Nguyên mẫu độ trung thực cao (*High-Fidelity Prototype*):** Mẫu sản phẩm hoàn chỉnh gần giống bản thương mại (mẫu công thức thực phẩm tại phòng Lab, thiết bị vận hành thử, bản ứng dụng chạy thật).

## 3. Thử nghiệm Sản phẩm Mới: Alpha, Beta & Thử nghiệm Thị trường (*Test Marketing*)

Trước khi đầu tư dây chuyền sản xuất hàng loạt và ngân sách quảng cáo toàn quốc, sản phẩm mới trải qua 2 lớp thử nghiệm chặt chẽ:

### Lớp 1: Thử nghiệm Kỹ thuật & Người dùng
- **Thử nghiệm Alpha (*Alpha Testing*):** Thực hiện nội bộ trong phòng thí nghiệm/công ty để kiểm tra độ an toàn, độ bền, tiêu chuẩn vi sinh/điện tử và loại bỏ lỗi kỹ thuật nghiêm trọng.
- **Thử nghiệm Beta (*Beta Testing*):** Đưa nguyên mẫu cho một nhóm **khách hàng mục tiêu thật** dùng thử trong điều kiện sinh hoạt hàng ngày (ví dụ: thử nghiệm mù *Blind Test* giữa công thức mới và đối thủ để loại bỏ thiên kiến thương hiệu; hoặc bản *Beta App* cho 500 người dùng).

### Lớp 2: Thử nghiệm Thị trường (*Test Marketing*) — 3 Hình thức Chính

| Hình thức Thử nghiệm | Cách thức triển khai | Ưu điểm | Hạn chế & Rủi ro |
| --- | --- | --- | --- |
| **1. Thử nghiệm Tiêu chuẩn** (*Standard Test Market*) | Tung bán thật trọn bộ 4P tại 1–2 thành phố đại diện (ví dụ: thử tại Đà Nẵng hoặc Cần Thơ trước khi ra toàn quốc). | Dữ liệu doanh số và mua lặp lại sát thực tế nhất. | Tốn kém, mất thời gian và **lộ bí mật cho đối thủ** (đối thủ có thể phá rối bằng cách giảm giá sốc tại đúng thành phố thử nghiệm). |
| **2. Thử nghiệm Có kiểm soát** (*Controlled Test Market*) | Trưng bày bán tại một chuỗi cửa hàng/siêu thị liên kết có kiểm soát vị trí kệ và dữ liệu quét mã vạch. | Nhanh hơn, ít tốn kém hơn thử nghiệm tiêu chuẩn. | Số lượng cửa hàng hạn chế, chưa phản ánh toàn bộ thị trường. |
| **3. Thử nghiệm Mô phỏng / Trực tuyến** (*Simulated / Digital Test*) | Dùng gian hàng mô phỏng, trang đích (*Landing Page*), quảng cáo đặt trước (*Pre-order*) hoặc bán thử trên gian hàng nhỏ Shopee/TikTok Shop. | Chi phí cực thấp, thu dữ liệu chỉ trong 2–4 tuần, bảo mật tốt hơn. | Tỷ lệ chuyển đổi online có thể khác hành vi mua tại kênh truyền thống (GT). |

> [!EXAMPLE]
> **Tình huống thực tiễn — Thử nghiệm Mù (*Blind Test*) & Bán thử Khu vực của Ngành F&B Việt Nam:**
> Trước khi tung dòng nước chấm hoặc trà đóng chai mới ra toàn quốc, các doanh nghiệp F&B hàng đầu luôn tổ chức **Blind Test** (dán nhãn trắng A và B, không hiện thương hiệu) với 300–500 người tiêu dùng tại TP.HCM và Hà Nội để kiểm chứng công thức mới có thực sự được ưa thích hơn đối thủ dẫn đầu không (vì khẩu vị miền Bắc và miền Nam thường khác nhau). Sau đó, họ bán thử (*Controlled Test*) tại một chuỗi cửa hàng tiện lợi trong 4 tuần để đo tỷ lệ quay lại mua lần 2 trước khi phủ 200.000 điểm bán toàn quốc.

> [!TIP]
> Trong bối cảnh sinh viên làm dự án phát triển sản phẩm mới (**RUB018b** & **RUB019b**), hình thức khả thi và thuyết phục nhất là **Concept Testing kết hợp Mockup/Prototype số** (thiết kế bao bì 3D hoặc giao diện Figma + khảo sát 50–100 khách hàng mục tiêu đo tỷ lệ *Top-2-Box Purchase Intent*)!
> Nguồn: Philip Kotler, Gary Armstrong & Sridhar Balasubramanian (2024), *Principles of Marketing*, Chương 9; OpenStax *Entrepreneurship*.

> [!WARNING]
> **Đừng biến Thử nghiệm Thị trường thành "Lộ bài cho đối thủ":** Nếu thời gian thử nghiệm tiêu chuẩn kéo dài quá lâu (6–12 tháng) đối với sản phẩm dễ sao chép, đối thủ có năng lực sản xuất lớn hơn có thể sao chép và tung ra toàn quốc trước cả bạn!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prd_i06_vid',
      moduleId: 'prd_m06',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 6: Quy trình Phát triển Sản phẩm Mới từ Ý tưởng đến Thử nghiệm',
      summary:
        'Video trình bày trực quan toàn bộ quy trình phát triển sản phẩm mới (NPD) từ tạo sinh ý tưởng, sàng lọc, kiểm chứng khái niệm, tạo nguyên mẫu đến thử nghiệm thị trường.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=PnVhxn4aFgc',
      config: {},
      estimatedMinutes: 9,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prd_i06_fc',
      moduleId: 'prd_m06',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 6: SCAMPER, Sàng lọc R-W-W, Prototype & Test Marketing (6 thẻ)',
      summary: 'Ôn nhanh 6 công cụ tạo sinh, sàng lọc và thử nghiệm sản phẩm mới.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'prd_fc06_1',
            front: 'Kỹ thuật Sáng tạo SCAMPER',
            back: '7 hướng tư duy cải biến sản phẩm: Substitute (Thay thế), Combine (Kết hợp), Adapt (Thích nghi), Modify (Điều chỉnh), Put to another use (Công dụng mới), Eliminate (Loại bỏ), Reverse (Đảo ngược).',
            hint: 'Công cụ tạo sinh ý tưởng có hệ thống thay vì chờ cảm hứng.',
          },
          {
            id: 'prd_fc06_2',
            front: 'Khung Sàng lọc Ý tưởng R-W-W',
            back: '3 câu hỏi cốt tử khi lọc ý tưởng: Is it REAL? (Nhu cầu & kỹ thuật có thật không?), Can we WIN? (Có lợi thế thắng đối thủ không?), Is it WORTH doing? (Lợi nhuận có xứng đáng rủi ro không?).',
            hint: 'Real – Win – Worth Doing.',
          },
          {
            id: 'prd_fc06_3',
            front: 'Drop Error vs Go Error trong Sàng lọc Ý tưởng',
            back: 'Drop Error là loại bỏ nhầm một ý tưởng tốt; Go Error là chấp nhận nhầm một ý tưởng kém khả thi đi vào giai đoạn đầu tư tốn kém.',
            hint: 'Hai sai lầm cần cân bằng tại bước Idea Screening.',
          },
          {
            id: 'prd_fc06_4',
            front: 'Product Idea vs Product Concept',
            back: 'Product Idea là ý niệm sơ khai của doanh nghiệp; Product Concept là bản mô tả chi tiết sản phẩm bằng ngôn ngữ lợi ích có ý nghĩa trực tiếp với khách hàng mục tiêu.',
            hint: 'Khách hàng không mua Idea thô, họ đánh giá Product Concept.',
          },
          {
            id: 'prd_fc06_5',
            front: 'Thử nghiệm Alpha vs Thử nghiệm Beta',
            back: 'Alpha Testing kiểm tra kỹ thuật/an toàn nội bộ trong phòng Lab; Beta Testing đưa nguyên mẫu cho khách hàng thật dùng thử trong môi trường sinh hoạt thực tế.',
            hint: 'Blind Test (thử nghiệm mù) giúp loại bỏ thiên kiến thương hiệu.',
          },
          {
            id: 'prd_fc06_6',
            front: 'Ba hình thức Thử nghiệm Thị trường (Test Marketing)',
            back: 'Thử nghiệm Tiêu chuẩn (bán thật tại 1–2 thành phố), Thử nghiệm Có kiểm soát (tại chuỗi siêu thị liên kết) và Thử nghiệm Mô phỏng / Trực tuyến (Landing page, Pre-order, bán thử sàn TMĐT).',
            hint: 'Cân bằng giữa độ chính xác dữ liệu, chi phí và bảo mật trước đối thủ.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prd_i06_quiz',
      moduleId: 'prd_m06',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 6: Xây dựng và Lựa chọn Ý tưởng Sản phẩm mới (6 câu)',
      summary: 'Kiểm tra khả năng vận dụng SCAMPER, khung R-W-W, chấm điểm trọng số, Concept Testing và Test Marketing.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prd_q06_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 6: Xây dựng & Lựa chọn Ý tưởng SP mới',
            content: 'Trong kỹ thuật tư duy sáng tạo SCAMPER, việc phát triển sản phẩm "Nồi chiên không dầu tích hợp chức năng hấp hơi nước" ứng dụng trực tiếp chữ cái nào?',
            options: [
              { id: 'a', text: 'C — Combine (Kết hợp hai chức năng vào một sản phẩm)' },
              { id: 'b', text: 'E — Eliminate (Loại bỏ chức năng)' },
              { id: 'c', text: 'R — Reverse (Đảo ngược quy trình)' },
              { id: 'd', text: 'S — Substitute (Thay thế nguyên liệu)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Combine kết hợp hai hoặc nhiều tính năng/sản phẩm thành một giải pháp tích hợp tiện lợi hơn cho khách hàng.',
          },
          {
            id: 'prd_q06_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 6: Xây dựng & Lựa chọn Ý tưởng SP mới',
            content: 'Khung sàng lọc ý tưởng R-W-W là viết tắt của 3 câu hỏi thẩm định nào?',
            options: [
              { id: 'a', text: 'Is it Real? — Can we Win? — Is it Worth doing?' },
              { id: 'b', text: 'Research — Write — Watch' },
              { id: 'c', text: 'Revenue — Width — Weight' },
              { id: 'd', text: 'Retail — Wholesale — Warehouse' },
            ],
            correctOptionIds: ['a'],
            explanation: 'R-W-W kiểm tra tính có thật của thị trường/kỹ thuật (Real), năng lực thắng cạnh tranh (Win) và hiệu quả tài chính xứng đáng (Worth).',
          },
          {
            id: 'prd_q06_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6: Xây dựng & Lựa chọn Ý tưởng SP mới',
            content: 'Trong khâu sàng lọc ý tưởng, sai lầm "Go Error" mô tả tình huống nào sau đây?',
            options: [
              { id: 'a', text: 'Chấp nhận cho một ý tưởng yếu kém, thiếu khả thi đi tiếp vào giai đoạn đầu tư R&D và sản xuất tốn kém' },
              { id: 'b', text: 'Loại bỏ nhầm một ý tưởng xuất sắc có tiềm năng trở thành sản phẩm bán chạy' },
              { id: 'c', text: 'Thu thập ý kiến của quá nhiều khách hàng mục tiêu' },
              { id: 'd', text: 'Áp dụng mô hình Đổi mới Mở (Open Innovation) cùng khách hàng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Go Error là lỗi duyệt nhầm ý tưởng kém; ngược lại, bỏ nhầm ý tưởng tốt là Drop Error.',
          },
          {
            id: 'prd_q06_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6: Xây dựng & Lựa chọn Ý tưởng SP mới',
            content: 'Mục đích chính của việc sử dụng "Thử nghiệm Mù" (Blind Test — che giấu nhãn hiệu) trong giai đoạn Beta Testing sản phẩm thực phẩm/đồ uống là gì?',
            options: [
              { id: 'a', text: 'Đánh giá khách quan chất lượng hương vị thực tế của sản phẩm, loại bỏ thiên kiến tâm lý do tên thương hiệu hay bao bì gây ra' },
              { id: 'b', text: 'Tiết kiệm chi phí in tên thương hiệu lên toàn bộ sản phẩm bán ra thị trường' },
              { id: 'c', text: 'Giấu thông tin thành phần dị ứng khỏi người tham gia thử nghiệm' },
              { id: 'd', text: 'Thay thế hoàn toàn chiến lược định vị thương hiệu' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Blind Test giúp cô lập đánh giá về chất lượng/hương vị thực sự của sản phẩm khỏi ảnh hưởng sẵn có của thương hiệu.',
          },
          {
            id: 'prd_q06_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 6: Xây dựng & Lựa chọn Ý tưởng SP mới',
            content: 'Một nhóm sàng lọc 2 ý tưởng theo 3 tiêu chí: Nhu cầu (0,4), Khác biệt (0,3), Khả thi sản xuất (0,3). Ý tưởng X đạt (8; 7; 9), Ý tưởng Y đạt (9; 8; 6). Ý tưởng nào đạt tổng điểm trọng số cao hơn?',
            options: [
              { id: 'a', text: 'Ý tưởng X (8,0 điểm) cao hơn Ý tưởng Y (7,8 điểm)' },
              { id: 'b', text: 'Ý tưởng Y (7,8 điểm) cao hơn Ý tưởng X (8,0 điểm)' },
              { id: 'c', text: 'Hai ý tưởng bằng điểm nhau (7,9 điểm)' },
              { id: 'd', text: 'Ý tưởng Y (8,2 điểm) cao hơn Ý tưởng X (7,5 điểm)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Điểm X = 8×0,4 + 7×0,3 + 9×0,3 = 3,2 + 2,1 + 2,7 = 8,0. Điểm Y = 9×0,4 + 8×0,3 + 6×0,3 = 3,6 + 2,4 + 1,8 = 7,8. Vậy X cao hơn Y.',
          },
          {
            id: 'prd_q06_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 6: Xây dựng & Lựa chọn Ý tưởng SP mới',
            content: 'Một startup mỹ phẩm có ngân sách hạn hẹp muốn kiểm chứng nhanh sức mua thực tế của dòng serum mới trong 3 tuần mà không để đối thủ lớn kịp sao chép. Hình thức Test Marketing nào tối ưu nhất?',
            options: [
              { id: 'a', text: 'Thử nghiệm Mô phỏng / Trực tuyến (Landing Page đặt trước Pre-order hoặc bán lô thử nghiệm nhỏ qua kênh số)' },
              { id: 'b', text: 'Thử nghiệm Tiêu chuẩn kéo dài 12 tháng tại 3 thành phố lớn kết hợp quảng cáo truyền hình toàn quốc' },
              { id: 'c', text: 'Xây dựng ngay nhà máy công suất 10 triệu chai trước khi khảo sát' },
              { id: 'd', text: 'Bỏ qua hoàn toàn mọi khâu thử nghiệm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thử nghiệm trực tuyến/Pre-order giúp đo lường ý định chi tiền thật với chi phí cực thấp, tốc độ nhanh và hạn chế lộ chiến lược cho đối thủ.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 7: TUNG SẢN PHẨM RA THỊ TRƯỜNG (6 items — gồm RUB018b 30%)
    // =========================================================================
    {
      ...baseItem,
      id: 'prd_i07_art1',
      moduleId: 'prd_m07',
      itemType: 'ARTICLE',
      title: 'Bài 7.1: Chiến lược Go-to-Market (GTM) & Đường cong Khuếch tán Đổi mới (Rogers)',
      summary:
        'Bốn quyết định cốt lõi khi thương mại hóa (When, Where, To Whom, How), khung lập kế hoạch Go-to-Market 3 pha (Pre-launch, Launch, Post-launch) và ứng dụng Đường cong khuếch tán đổi mới của Everett Rogers.',
      contentText: `## 1. Bốn Quyết định Cốt lõi khi Tung Sản phẩm ra Thị trường (*Commercialization / Go-to-Market*)

**Tung sản phẩm ra thị trường (*Product Launch / Go-to-Market — GTM*)** là giai đoạn tốn kém ngân sách nhất nhưng quyết định trực tiếp sản phẩm có "cất cánh" hay không. Theo Kotler & Armstrong (2024), kế hoạch GTM phải trả lời sắc nét **4 câu hỏi chiến lược (4W/H)**:

1. **Khi nào tung? (*When — Timing*):**
   - *Tung đầu tiên (First Entry):* Khóa chặt nhà phân phối tốt nhất, thiết lập chuẩn mực ngành và giành lợi thế người đi đầu (*First-Mover Advantage*), nhưng chịu chi phí giáo dục thị trường cao.
   - *Tung song song (Parallel Entry):* Ra mắt đồng thời với đối thủ để cộng hưởng truyền thông danh mục.
   - *Tung sau (Late Entry):* Học hỏi từ sai lầm của người đi trước, cải tiến sản phẩm tốt hơn với chi phí giáo dục thấp hơn.
   - *Lưu ý tính mùa vụ:* Nước giải khát nên tung trước mùa hè; bánh kẹo/quà tặng tung trước Tết 2–3 tháng.
2. **Tung ở đâu? (*Where — Geographic Strategy*):** Tung tại 1 khu vực trọng điểm (*Local/Regional Rollout* — như TP.HCM/Hà Nội) để kiểm soát chuỗi cung ứng rồi mới nhân rộng toàn quốc, hay phủ sóng toàn quốc ngay từ ngày đầu (*National Rollout*).
3. **Tung cho ai trước? (*To Whom — Target Prospects*):** Tập trung ngân sách vào **nhóm người chấp nhận sớm (*Early Adopters*)** và **những người có tầm ảnh hưởng (*Opinion Leaders / KOLs / KOCs*)** thay vì dàn trải cho toàn thị trường.
4. **Tung như thế nào? (*How — Action Plan & 4P Launch*):** Lựa chọn chiến lược định giá mở màn (**Hớt váng *Price Skimming*** cho sản phẩm công nghệ đột phá vs **Thâm nhập *Market Penetration*** cho hàng tiêu dùng nhanh cần chiếm độ phủ nhanh), chuẩn bị tồn kho đủ tại điểm bán (*Trade Readiness*) và đồng bộ kế hoạch truyền thông 3 pha.

## 2. Đường cong Khuếch tán Đổi mới (*Diffusion of Innovations* — Everett Rogers)

Không phải mọi khách hàng đều mua sản phẩm mới cùng một lúc. Everett Rogers chứng minh tốc độ chấp nhận sản phẩm mới tuân theo phân phối chuẩn gồm **5 nhóm khách hàng**:
1. **Người tiên phong (*Innovators* — 2,5%):** Thích mạo hiểm, sẵn sàng thử công nghệ mới nhất.
2. **Người chấp nhận sớm (*Early Adopters* — 13,5%):** Có tầm ảnh hưởng lớn trong cộng đồng; nhận xét của họ là chiếc cầu nối quyết định.
3. **Số đông sớm (*Early Majority* — 34%):** Cẩn trọng hơn, chỉ mua khi thấy bằng chứng rõ ràng từ nhóm *Early Adopters*.
4. **Số đông muộn (*Late Majority* — 34%):** Hoài nghi, chỉ mua khi sản phẩm đã phổ biến và giá giảm.
5. **Người bảo thủ (*Laggards* — 16%):** Chậm thay đổi nhất, chỉ mua khi không còn lựa chọn cũ.

Giữa nhóm *Early Adopters* và *Early Majority* tồn tại một **"Vực thẳm" (*Crossing the Chasm* — Geoffrey Moore)**: rất nhiều sản phẩm mới bán tốt cho nhóm yêu thích công nghệ nhưng chết yểu vì không thể thuyết phục nhóm số đông thực dụng. Để vượt qua vực thẳm, sản phẩm cần **tối giản cách sử dụng, có đánh giá thực tế dày đặc và dịch vụ hậu mãi bảo chứng**.

## 3. Kế hoạch Thực thi Tung Sản phẩm 3 Pha (*Launch Execution*)

- **Pha 1 — Tiền tung hàng (*Pre-Launch*, T-60 đến T-1 ngày):** Phủ hàng sẵn vào hệ thống phân phối (*Sell-in*), đào tạo đội ngũ bán hàng & đại lý, tung chiến dịch hé lộ (*Teasing*), gửi mẫu cho KOL/báo chí đánh giá sớm và mở đặt trước (*Pre-order*).
- **Pha 2 — Ngày tung hàng (*Launch Day*, Tuần 1–4):** Sự kiện ra mắt bùng nổ, chiến dịch quảng cáo đa kênh đồng loạt, kích hoạt dùng thử tại điểm bán (*In-store Sampling / POSM*) và ưu đãi mua lần đầu (*Trial Promotion*).
- **Pha 3 — Hậu tung hàng (*Post-Launch*, Tháng 2–6):** Thu thập phản hồi khách hàng theo thời gian thực, đo lường tỷ lệ mua lặp lại (*Repeat Rate*), xử lý nhanh lỗi sản phẩm/giao vận và tối ưu hóa thông điệp truyền thông.

> [!EXAMPLE]
> **Tình huống thực tiễn — Kế hoạch Tung hàng GTM 3 Pha của Sữa tắm & Tẩy tế bào chết Cà phê Đắk Lắk Cocoon:**
> Ở pha *Pre-launch*, Cocoon hợp tác chặt với nhóm **Early Adopters** là các *Beauty Blogger / KOC* chuyên review thành phần mỹ phẩm sạch trên YouTube và TikTok, kết hợp phủ sẵn hàng tại các chuỗi bán lẻ mỹ phẩm lớn (Hasaki, Guardian, Watson). Ở pha *Launch*, hình ảnh hạt cà phê Đắk Lắk nguyên chất + thông điệp thuần chay lan tỏa mạnh mẽ giúp sản phẩm vượt qua *Vực thẳm (Chasm)* nhanh chóng để trở thành sản phẩm bán chạy hàng đầu trên sàn thương mại điện tử.

> [!TIP]
> Trong kế hoạch GTM của bài Thuyết trình **RUB018b**, hãy nhớ nguyên tắc **"Phủ hàng trước — Quảng cáo sau" (*Distribution Before Advertising*)**: nếu chạy quảng cáo rầm rộ khiến khách muốn mua mà ra siêu thị/lên sàn lại "hết hàng" (*Out-of-stock*), toàn bộ ngân sách truyền thông sẽ bị đốt cháy vô ích!
> Nguồn: Philip Kotler, Gary Armstrong & Sridhar Balasubramanian (2024), *Principles of Marketing*, Chương 9; HubSpot Academy (GTM Strategy).

> [!WARNING]
> **Rủi ro "Đầu voi đuôi chuột" sau ngày Launch:** Nhiều đội ngũ chỉ dồn 90% ngân sách cho sự kiện ra mắt hoành tráng tuần đầu tiên mà quên chừa ngân sách duy trì nhận biết và kích thích mua lại ở tháng thứ 2–6, khiến doanh số rơi thẳng đứng ngay sau tháng đầu.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prd_i07_art2',
      moduleId: 'prd_m07',
      itemType: 'ARTICLE',
      title: 'Bài 7.2: Phân tích Hiệu quả Tài chính & Marketing Sản phẩm mới (Mô hình ATAR, BEP & Cannibalization)',
      summary:
        'Dự báo doanh số sản phẩm mới bằng Mô hình ATAR, tính toán Sản lượng Hòa vốn (BEP), đo lường Tỷ lệ Tự ăn mòn (Cannibalization) và hệ thống KPI đánh giá hiệu quả sau khi tung sản phẩm.',
      contentText: `## 1. Dự báo Doanh số Sản phẩm mới bằng Mô hình ATAR

Trước khi chốt ngân sách tung hàng, nhà quản trị sản phẩm không được ước lượng doanh số theo cảm tính mà phải dùng **Mô hình ATAR** (*Awareness – Trial – Availability – Repeat*) — mô hình dự báo tiêu chuẩn nhất trong quản trị đổi mới sản phẩm:

$$\\text{Lợi nhuận kỳ vọng} = N \\times A \\times T \\times Av \\times R \\times U \\times (P - C)$$

Trong đó:
- $N$: Quy mô số lượng khách hàng mục tiêu (người/hộ gia đình).
- $A$: Tỷ lệ Nhận biết sản phẩm mới (*Awareness*).
- $T$: Tỷ lệ Dùng thử (*Trial* — tỷ lệ người biết sẽ mua thử lần đầu).
- $Av$: Tỷ lệ Độ phủ sẵn có tại điểm bán (*Availability*).
- $R$: Tỷ lệ Mua lặp lại (*Repeat Rate*) hoặc số lần mua trung bình trong năm.
- $U$: Số đơn vị sản phẩm bình quân mỗi lần mua; $(P - C)$: Lãi gộp đơn vị (Giá bán $P$ trừ Biến phí đơn vị $C$).

### Ví dụ Tính toán Dự báo Doanh số & Lãi gộp theo Mô hình ATAR:
Giả sử doanh nghiệp tung dòng trà đóng chai mới vào thị trường mục tiêu $N = 1.000.000$ người trẻ; kế hoạch đạt nhận biết $A = 50\\%$, độ phủ điểm bán $Av = 60\\%$, tỷ lệ dùng thử $T = 20\\%$. Số người mua thử lần đầu là:
$$N_{\\text{dùng thử}} = 1.000.000 \\times 0,50 \\times 0,60 \\times 0,20 = 60.000 \\text{ người}$$
Nếu $40\\%$ trong số đó mua lặp lại trung bình $5$ chai/năm (cộng 1 chai dùng thử = $60.000 + 24.000 \\times 5 = 180.000$ chai/năm), với giá xuất xưởng $P = 10.000\\text{đ}$ và biến phí $C = 6.000\\text{đ}$ (lãi gộp $4.000\\text{đ}$/chai):
$$\\text{Tổng lãi gộp năm 1} = 180.000 \\times 4.000\\text{đ} = 720.000.000\\text{đ}$$

## 2. Phân tích Điểm Hòa vốn (*Break-Even Point — BEP*) & Tự ăn mòn (*Cannibalization*)

### A. Công thức Điểm Hòa vốn (*BEP*)
Để biết cần bán tối thiểu bao nhiêu sản phẩm mới để thu hồi toàn bộ chi phí cố định đầu tư R&D, khuôn mẫu và chiến dịch tung hàng ($FC$):

$$Q_{\\text{BEP}} = \\frac{FC}{P - C}$$

Nếu chi phí cố định năm 1 là $FC = 600.000.000\\text{đ}$, giá bán $P = 10.000\\text{đ}$, biến phí $C = 6.000\\text{đ}$:
$$Q_{\\text{BEP}} = \\frac{600.000.000}{10.000 - 6.000} = 150.000 \\text{ chai}$$
So sánh với dự báo ATAR ($180.000 > 150.000$ chai), dự án sản phẩm mới có lãi ngay trong năm đầu tiên ($+120$ triệu đồng).

### B. Đo lường Tác động Tự ăn mòn Doanh số (*Cannibalization Rate*)
Khi tung sản phẩm mới trong cùng danh mục (ví dụ: sữa tươi ít đường mới kéo mất một phần khách đang uống sữa tươi có đường cũ của chính công ty), nhà quản trị phải trừ phần lãi gộp bị mất của sản phẩm cũ để tính **Lãi gộp Gia tăng Thực (*Incremental Contribution Margin*)**:

$$\\text{Tỷ lệ Tự ăn mòn} = \\frac{\\text{Sản lượng mất đi của sản phẩm cũ}}{\\text{Tổng sản lượng bán ra của sản phẩm mới}} \\times 100\\%$$

Tự ăn mòn không phải lúc nào cũng xấu: nếu sản phẩm mới có **biên lợi nhuận cao hơn** sản phẩm cũ hoặc giúp ngăn khách chuyển sang đối thủ cạnh tranh, đó là **tự ăn mòn chủ động lành mạnh** (*Strategic Cannibalization* — như Apple ra iPhone mới thay thế iPhone cũ).

## 3. Bộ Chỉ số KPI Đánh giá Hiệu quả Chiến lược Sản phẩm mới

| Nhóm KPI | Chỉ số đo lường cốt lõi | Mục tiêu quản trị |
| --- | --- | --- |
| **Tài chính** | Doanh thu SP mới, Tỷ lệ doanh thu từ SP ra mắt < 3 năm (*Vitality Index*), Biên lợi nhuận gộp, Thời gian hoàn vốn (*Payback Period*), ROI. | Đảm bảo tăng trưởng bền vững và hiệu quả sử dụng vốn. |
| **Thị trường & Kênh** | Thị phần, Độ phủ điểm bán (*Numeric & Weighted Distribution*), Tốc độ quay vòng hàng trên kệ (*Velocity*). | Đảm bảo sản phẩm thực sự bán ra (*Sell-out*), không nằm chết trong kho. |
| **Khách hàng** | Tỷ lệ dùng thử (*Trial*), Tỷ lệ mua lặp lại (*Repeat Rate*), Chỉ số hài lòng CSAT, NPS, Tỷ lệ đổi trả lỗi. | Đo lường mức độ phù hợp sản phẩm – thị trường (*Product-Market Fit*). |

> [!EXAMPLE]
> **Tình huống thực tiễn — Đánh đổi Tự ăn mòn Chủ động (*Strategic Cannibalization*) của Apple:**
> Khi ra mắt iPhone tích hợp máy nghe nhạc vào năm 2007, Steve Jobs chấp nhận để iPhone **ăn mòn hoàn toàn** doanh số dòng máy nghe nhạc iPod đang rất bán chạy của chính Apple, với triết lý nổi tiếng: *"Nếu bạn không tự ăn mòn sản phẩm của chính mình, đối thủ sẽ làm điều đó thay bạn."* Nhờ vậy, Apple nâng biên lợi nhuận và tạo ra kỷ nguyên tăng trưởng hàng trăm tỷ USD.

> [!TIP]
> Khi lập bảng dự toán tài chính cho sản phẩm mới trong Tiểu luận **RUB019b**, hãy trình bày tối thiểu **2 công thức định lượng: Dự báo ATAR và Điểm hòa vốn BEP** — đây là bằng chứng thuyết phục nhất giúp bài đạt điểm tối đa ở tiêu chí phân tích hiệu quả (**CLO2, CLO3**)!
> Nguồn: Linda Gorchels (2012), *The Product Manager's Handbook*; OpenStax *Principles of Marketing*.

> [!WARNING]
> **Cạm bẫy "Lạc quan quá mức" trong dự báo ATAR:** Rất nhiều kế hoạch sản phẩm mới giả định tỷ lệ Nhận biết $A = 90\\%$ và Dùng thử $T = 50\\%$ mà không có ngân sách tương xứng. Hãy luôn chạy **3 kịch bản độ nhạy (Bi quan – Cơ sở – Lạc quan)** để kiểm tra xem ở kịch bản bi quan sản phẩm có vượt qua điểm hòa vốn BEP hay không.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prd_i07_vid',
      moduleId: 'prd_m07',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 7: Chiến lược Go-to-Market (GTM) là gì và Vì sao Quan trọng',
      summary:
        'Video từ Coursera giải thích rõ cấu trúc một chiến lược Go-to-Market (GTM) chuẩn mực, cách phối hợp định vị, kênh phân phối và truyền thông khi tung sản phẩm mới ra thị trường.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=VttPyeaYLjY',
      config: {},
      estimatedMinutes: 8,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prd_i07_fc',
      moduleId: 'prd_m07',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 7: Go-to-Market, Rogers, ATAR & BEP (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi khi tung sản phẩm mới: GTM 4W/H, Rogers Diffusion, Crossing the Chasm, ATAR, BEP và Cannibalization.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'prd_fc07_1',
            front: 'Bốn quyết định cốt lõi khi Tung Sản phẩm (Commercialization)',
            back: 'When (Thời điểm tung), Where (Phạm vi địa lý: khu vực hay toàn quốc), To Whom (Nhóm khách hàng tiên phong/Early Adopters) và How (Kế hoạch 4P & GTM 3 pha).',
            hint: 'Nhớ quy tắc: Phủ hàng trước — Quảng cáo sau.',
          },
          {
            id: 'prd_fc07_2',
            front: 'Năm nhóm trong Đường cong Khuếch tán Đổi mới (Everett Rogers)',
            back: 'Người tiên phong (Innovators 2,5%) → Chấp nhận sớm (Early Adopters 13,5%) → Số đông sớm (Early Majority 34%) → Số đông muộn (Late Majority 34%) → Bảo thủ (Laggards 16%).',
            hint: 'Early Adopters là nhóm có tầm ảnh hưởng quyết định tốc độ lan tỏa.',
          },
          {
            id: 'prd_fc07_3',
            front: 'Vực thẳm (Crossing the Chasm — Geoffrey Moore)',
            back: 'Khoảng đứt gãy lớn giữa nhóm Chấp nhận sớm (Early Adopters) và Số đông sớm (Early Majority) — nơi nhiều sản phẩm mới thất bại vì chưa đủ đơn giản và đáng tin cậy.',
            hint: 'Vượt qua Chasm quyết định sản phẩm có bước vào thị trường đại chúng hay không.',
          },
          {
            id: 'prd_fc07_4',
            front: 'Mô hình Dự báo Doanh số ATAR',
            back: 'Dự báo dựa trên 4 tỷ lệ chuyển đổi: Awareness (Nhận biết) × Trial (Dùng thử) × Availability (Độ phủ sẵn có) × Repeat (Mua lặp lại).',
            hint: 'Bất kỳ mắt xích nào gần bằng 0 sẽ kéo toàn bộ doanh số về 0.',
          },
          {
            id: 'prd_fc07_5',
            front: 'Công thức Sản lượng Hòa vốn (BEP)',
            back: 'Q_BEP = Định phí (FC) / (Giá bán đơn vị P − Biến phí đơn vị C). Cho biết số lượng sản phẩm tối thiểu cần bán để không lỗ.',
            hint: '(P − C) được gọi là Lãi gộp đơn vị (Contribution Margin per Unit).',
          },
          {
            id: 'prd_fc07_6',
            front: 'Tự ăn mòn Doanh số (Cannibalization)',
            back: 'Hiện tượng sản phẩm mới ra mắt hút mất một phần doanh số từ sản phẩm cũ của chính doanh nghiệp. Có thể chấp nhận nếu sản phẩm mới có biên lợi nhuận cao hơn hoặc chặn đối thủ.',
            hint: 'Ví dụ kinh điển: iPhone thay thế iPod của Apple.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prd_i07_quiz',
      moduleId: 'prd_m07',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 7: Tung Sản phẩm ra Thị trường (6 câu)',
      summary: 'Kiểm tra hiểu biết về GTM, Đường cong Rogers, Vực thẳm Chasm và kỹ năng tính toán ATAR, BEP, Cannibalization.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prd_q07_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 7: Tung Sản phẩm ra Thị trường',
            content: 'Trong Đường cong Khuếch tán Đổi mới của Everett Rogers, nhóm khách hàng nào chiếm 13,5% và đóng vai trò người dẫn dắt dư luận (Opinion Leaders) quan trọng nhất khi tung sản phẩm mới?',
            options: [
              { id: 'a', text: 'Người chấp nhận sớm (Early Adopters)' },
              { id: 'b', text: 'Người bảo thủ (Laggards)' },
              { id: 'c', text: 'Số đông muộn (Late Majority)' },
              { id: 'd', text: 'Nhóm không bao giờ mua hàng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Early Adopters (13,5%) là nhóm có uy tín và tầm ảnh hưởng cao trong cộng đồng, giúp lan tỏa niềm tin tới nhóm Số đông sớm.',
          },
          {
            id: 'prd_q07_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 7: Tung Sản phẩm ra Thị trường',
            content: 'Bốn chữ cái trong mô hình dự báo doanh số sản phẩm mới ATAR viết tắt của 4 yếu tố nào?',
            options: [
              { id: 'a', text: 'Awareness (Nhận biết) – Trial (Dùng thử) – Availability (Độ phủ) – Repeat (Mua lặp lại)' },
              { id: 'b', text: 'Advertising – Trade – Assets – Revenue' },
              { id: 'c', text: 'Analysis – Testing – Action – Review' },
              { id: 'd', text: 'Adapt – Target – Acquire – Retain' },
            ],
            correctOptionIds: ['a'],
            explanation: 'ATAR là công cụ dự báo kinh điển kết nối 4 chỉ số Nhận biết, Dùng thử, Độ phủ điểm bán và Mua lặp lại.',
          },
          {
            id: 'prd_q07_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 7: Tung Sản phẩm ra Thị trường',
            content: 'Vì sao trong kế hoạch Go-to-Market hàng tiêu dùng nhanh (FMCG), doanh nghiệp luôn phải tuân thủ nguyên tắc "Phủ hàng trước — Quảng cáo sau"?',
            options: [
              { id: 'a', text: 'Nếu khách hàng xem quảng cáo muốn mua nhưng sản phẩm chưa có mặt tại điểm bán (Availability ≈ 0), toàn bộ chi phí truyền thông sẽ bị lãng phí' },
              { id: 'b', text: 'Vì luật pháp cấm chạy quảng cáo khi hàng đã lên kệ' },
              { id: 'c', text: 'Để tăng chi phí lưu kho tại nhà máy lên mức cao nhất' },
              { id: 'd', text: 'Vì siêu thị không bao giờ cần thông tin truyền thông sản phẩm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Theo công thức ATAR, nếu độ phủ Availability = 0 thì dù Awareness cao đến đâu, doanh số thực tế vẫn bằng 0.',
          },
          {
            id: 'prd_q07_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 7: Tung Sản phẩm ra Thị trường',
            content: 'Khi nào hiện tượng Tự ăn mòn Doanh số (Cannibalization) được xem là một lựa chọn chiến lược tích cực ("Tự ăn mòn chủ động")?',
            options: [
              { id: 'a', text: 'Khi sản phẩm mới mang lại biên lợi nhuận cao hơn hoặc giúp giữ chân khách hàng trước khi họ chuyển sang mua sản phẩm mới của đối thủ' },
              { id: 'b', text: 'Khi sản phẩm mới có giá bán thấp hơn chi phí sản xuất' },
              { id: 'c', text: 'Khi sản phẩm mới làm giảm 50% tổng lợi nhuận của doanh nghiệp mà không có lợi ích dài hạn' },
              { id: 'd', text: 'Cannibalization luôn luôn gây hại và tuyệt đối cấm xảy ra' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Chủ động tự thay thế sản phẩm cũ bằng sản phẩm mới ưu việt hơn, biên lợi nhuận tốt hơn giúp doanh nghiệp dẫn dắt thị trường thay vì bị đối thủ thay thế.',
          },
          {
            id: 'prd_q07_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 7: Tung Sản phẩm ra Thị trường',
            content: 'Một dòng sản phẩm mới có tổng chi phí cố định đầu tư năm 1 là 900 triệu đồng, giá bán xuất xưởng 50.000 đồng/sp và biến phí đơn vị 32.000 đồng/sp. Sản lượng hòa vốn (BEP) là bao nhiêu sản phẩm?',
            options: [
              { id: 'a', text: '50.000 sản phẩm' },
              { id: 'b', text: '18.000 sản phẩm' },
              { id: 'c', text: '28.125 sản phẩm' },
              { id: 'd', text: '45.000 sản phẩm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Lãi gộp đơn vị = 50.000 − 32.000 = 18.000đ. Q_BEP = 900.000.000 / 18.000 = 50.000 sản phẩm.',
          },
          {
            id: 'prd_q07_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 7: Tung Sản phẩm ra Thị trường',
            content: 'Thị trường mục tiêu gồm 500.000 khách hàng; kế hoạch tung hàng đạt Nhận biết 40%, Độ phủ điểm bán 50% và Tỷ lệ dùng thử 25%. Số khách hàng dự kiến mua dùng thử lần đầu theo mô hình ATAR là bao nhiêu?',
            options: [
              { id: 'a', text: '25.000 khách hàng' },
              { id: 'b', text: '50.000 khách hàng' },
              { id: 'c', text: '100.000 khách hàng' },
              { id: 'd', text: '12.500 khách hàng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Số người dùng thử = 500.000 × 0,40 × 0,50 × 0,25 = 25.000 khách hàng.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    {
      ...baseItem,
      id: 'prd_i07_assign',
      moduleId: 'prd_m07',
      itemType: 'ASSIGNMENT',
      title: 'Thuyết trình Nhóm 30% (RUB018b): Phân tích Danh mục & Kế hoạch Phát triển Sản phẩm mới',
      summary:
        'Bài thuyết trình nhóm trọng số 30% đánh giá theo 7 tiêu chí chuẩn Rubric RUB018b của Đề cương 077467 (CLO1–CLO6).',
      contentText: `### Yêu cầu Thuyết trình Nhóm (Trọng số 30% điểm học phần — Đánh giá theo Rubric RUB018b)

**Nhiệm vụ:** Mỗi nhóm (4–6 sinh viên) chọn **01 doanh nghiệp thực tế tại Việt Nam**, hoàn thiện bộ **Slide thuyết trình (14–18 slide)** và trình bày bảo vệ trực tiếp trước lớp (12–15 phút trình bày + 5 phút hỏi đáp Q&A) gồm 4 phần chính:
1. **Phân tích cấu thành sản phẩm, dòng sản phẩm, tập hợp sản phẩm (Product Mix), thương hiệu & chất lượng** (CLO1).
2. **Đánh giá thực trạng quản trị sản phẩm bằng số liệu/minh chứng có nguồn** (Ma trận BCG, Phễu sức khỏe thương hiệu, 8 chiều kích Garvin — CLO2).
3. **Trình bày chiến lược & kế hoạch phát triển 01 sản phẩm mới theo đủ 4 bước:** Phân tích → Hoạch định (SCAMPER + R-W-W + Concept) → Triển khai (GTM) → Đo lường hiệu quả (ATAR & BEP) (CLO3).
4. **Thiết kế Chân dung Khách hàng (Buyer Persona), Hành trình Trải nghiệm & Chiến lược điểm chạm** cho sản phẩm mới (CLO5).

> [!IMPORTANT]
> **Mức dùng AI: AI-1** — Sinh viên tự phân tích số liệu, thiết kế slide và chuẩn bị phần phản biện; không dùng AI làm hộ nội dung. Mọi số liệu doanh nghiệp phải trích dẫn nguồn xác thực (**CLO6**).`,
      config: {
        maxPoints: 10,
        submissionHint:
          'Nộp đường link bộ Slide thuyết trình (Google Slides / Canva / PDF chế độ xem công khai) kèm danh sách nhóm, MSSV và bảng phân công nhiệm vụ từng thành viên.',
        rubric: [
          {
            criterion: 'Vận dụng kiến thức cấu thành SP, dòng/tập hợp SP, thương hiệu & chất lượng (CLO1)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Đáp ứng 100% nội dung lý thuyết theo yêu cầu đề tài, không sai khái niệm.',
          },
          {
            criterion: 'Phân tích, đánh giá tình hình quản trị SP bằng số liệu có nguồn & đề xuất giải pháp (CLO2)',
            weightPercent: 20,
            maxPoints: 2.0,
            description: 'Phân tích đủ nội dung; số liệu có nguồn xác thực; giải pháp gắn trực tiếp kết quả phân tích.',
          },
          {
            criterion: 'Trình bày chiến lược, kế hoạch quản trị & phát triển SP theo đủ 4 bước (CLO3)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Đủ 4 bước (Phân tích – Hoạch định – Triển khai – Đo lường, đánh giá) liên kết logic.',
          },
          {
            criterion: 'Xây dựng chân dung khách hàng, hành trình trải nghiệm & chiến lược CX (CLO5)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Đáp ứng 100% thành phần hồ sơ chân dung khách hàng và các điểm chạm đề xuất.',
          },
          {
            criterion: 'Truyền thông nội dung: cấu trúc slide trực quan, thuyết phục, đúng thời gian (CLO4)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Đúng thời gian; slide đủ mở đầu – nội dung – kết luận, trực quan; người nghe nắm 100% ý chính.',
          },
          {
            criterion: 'Trả lời câu hỏi phản biện của giảng viên và người nghe (CLO4)',
            weightPercent: 10,
            maxPoints: 1.0,
            description: 'Trả lời đúng, thỏa đáng, có căn cứ thực tiễn cho 100% câu hỏi Q&A.',
          },
          {
            criterion: 'Trách nhiệm & phối hợp nhóm: bảng phân công, 100% thành viên tham gia (CLO6)',
            weightPercent: 10,
            maxPoints: 1.0,
            description: 'Có bảng phân công rõ ràng; 100% thành viên tham gia trình bày hoặc trả lời câu hỏi; tuân thủ AI-1.',
          },
        ],
      },
      estimatedMinutes: 45,
      sortOrder: 5,
    },

    // =========================================================================
    // CHƯƠNG 8: CHÂN DUNG KHÁCH HÀNG & HÀNH TRÌNH TRẢI NGHIỆM (7 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prd_i08_art1',
      moduleId: 'prd_m08',
      itemType: 'ARTICLE',
      title: 'Bài 8.1: Tổng quan Chân dung Khách hàng (Buyer Persona) & Khung Jobs-to-be-Done (JTBD)',
      summary:
        'Bản chất Chân dung Khách hàng trong phát triển sản phẩm, phân biệt Phân khúc thị trường vs Buyer Persona, lý thuyết Jobs-to-be-Done (Clayton Christensen) và phương pháp thu thập dữ liệu xây dựng Persona.',
      contentText: `## 1. Tổng quan về Chân dung Khách hàng (*Buyer Persona*)

Trong phát triển sản phẩm hiện đại, câu nói kinh điển của giới Product Manager là: **"Khi bạn thiết kế sản phẩm cho TẤT CẢ MỌI NGƯỜI, bạn đang không thiết kế cho AI CẢ."**

**Chân dung Khách hàng (*Buyer Persona / User Persona*)** là một **hình mẫu bán hư cấu (*semi-fictional representation*)** đại diện cho khách hàng lý tưởng của sản phẩm, được xây dựng dựa trên **dữ liệu nghiên cứu thị trường thực tế và phỏng vấn khách hàng thật** (tuyệt đối không phải suy đoán chủ quan trong phòng họp!).

### Phân biệt Phân khúc Thị trường (*Market Segment*) vs Chân dung Khách hàng (*Buyer Persona*):
- **Phân khúc Thị trường** là nhóm số liệu vĩ mô, trừu tượng (ví dụ: *"Nữ giới 22–30 tuổi, sống tại TP.HCM & Hà Nội, thu nhập 12–25 triệu đồng/tháng"*).
- **Chân dung Khách hàng** nhân hóa phân khúc đó thành một con người sống động có tên gọi, hoàn cảnh sống, thói quen tiêu dùng, nỗi sợ, động cơ mua hàng và rào cản quyết định (ví dụ: *"Minh Anh, 26 tuổi, nhân viên Marketing tại Quận 1, thường xuyên tăng ca, lo ngại da sạm do ánh sáng xanh, hay đọc review thành phần trên TikTok trước khi mua mỹ phẩm"*).

Cần phân biệt thêm giữa **Người mua (*Buyer Persona* — người quyết định chi tiền)** và **Người sử dụng (*User Persona* — người trực tiếp dùng sản phẩm)**. Ví dụ: với dòng sữa bột cho bé 1–3 tuổi, *Người sử dụng* là em bé (cần vị thanh dễ uống, dễ tiêu hóa), nhưng *Người mua* lại là người mẹ (cần chứng nhận an toàn, thành phần tăng đề kháng và uy tín bác sĩ khuyên dùng).

## 2. Khung Tư duy Jobs-to-be-Done (*JTBD* — Clayton Christensen)

Bên cạnh nhân khẩu học, Giáo sư **Clayton Christensen** (Đại học Harvard) đề xuất lý thuyết **Jobs-to-be-Done (JTBD)**: *Khách hàng không mua sản phẩm vì tuổi tác hay giới tính — họ **"thuê" (*hire*)** sản phẩm để hoàn thành một "công việc" cụ thể trong cuộc sống của họ!*

Mỗi "công việc" khách hàng cần hoàn thành gồm **3 tầng động lực**:
1. **Công việc Chức năng (*Functional Job*):** Nhiệm vụ thực dụng cần giải quyết (ví dụ: làm sạch da nhanh trong 2 phút trước khi ngủ).
2. **Công việc Cảm xúc (*Emotional Job*):** Trạng thái tinh thần muốn cảm nhận (cảm thấy thư giãn, an tâm không bị kích ứng da).
3. **Công việc Xã hội (*Social Job*):** Cách muốn người khác nhìn nhận mình (được đồng nghiệp khen ngợi phong cách sống xanh, tinh tế).

Cấu trúc viết một **Tuyên bố Công việc (*Job Story*)** chuẩn cho đội ngũ thiết kế sản phẩm:
> **Khi tôi ở trong tình huống [Ngữ cảnh cụ thể], tôi muốn [Động lực / Hành động], để tôi có thể đạt được [Kết quả kỳ vọng].**

## 3. Nguồn Dữ liệu Đáng tin cậy để Xây dựng Chân dung Khách hàng

Để tránh tạo ra "Chân dung tưởng tượng" (*Proto-persona* sai lệch), doanh nghiệp kết hợp 4 nguồn dữ liệu:
1. **Phỏng vấn sâu khách hàng thật (10–20 người):** Hỏi về hành trình mua gần nhất, lý do họ từng từ bỏ đối thủ và điều gì khiến họ hài lòng nhất.
2. **Khảo sát định lượng (100–300 mẫu):** Kiểm chứng mức độ phổ biến của các nỗi đau và mức giá sẵn sàng chi trả.
3. **Dữ liệu số & CRM:** Google Analytics, lịch sử đơn hàng, bình luận 1–3 sao trên Shopee/Lazada/TikTok (mỏ vàng chứa đựng *Pain Points* chân thật nhất!).
4. **Phỏng vấn nội bộ tuyến đầu:** Nhân viên bán hàng và chăm sóc khách hàng — những người trực tiếp nghe câu hỏi từ chối mua hàng mỗi ngày.

> [!EXAMPLE]
> **Tình huống thực tiễn — Khám phá JTBD của Khách hàng mua Ly Sữa lắc buổi sáng (Clayton Christensen):**
> Một chuỗi đồ ăn nhanh cải tiến công thức sữa lắc (*Milkshake*) mãi nhưng doanh số không tăng cho đến khi họ phỏng vấn khách mua lúc 7 giờ sáng. Hóa ra khách không "thuê" ly sữa lắc chỉ để giải khát — họ **thuê nó làm bạn đồng hành chống nhàm chán khi lái xe đi làm 40 phút**, không bị rơi vãi ra áo như bánh mì và giúp no bụng tới trưa! Từ đó, hãng làm sữa lắc đặc hơn, thêm ống hút lớn hơn và đặt quầy bán nhanh ngay cửa ra vào — doanh số lập tức tăng vọt.

> [!TIP]
> Trong bài thuyết trình **RUB018b** và Tiểu luận **RUB019b**, hãy bổ sung thêm **1 Chân dung Khách hàng Phủ định (*Negative Persona* — nhóm khách hàng doanh nghiệp KHÔNG nhắm tới)** để thể hiện tư duy tập trung nguồn lực sắc bén của một Product Manager chuyên nghiệp!
> Nguồn: Clayton M. Christensen (*Competing Against Luck*); HubSpot Academy (*Buyer Personas*); OpenStax *Principles of Marketing*.

> [!WARNING]
> **Đừng tạo quá nhiều Persona cùng lúc:** Một sản phẩm mới chỉ nên tập trung vào **1 Chân dung Chính (*Primary Persona*)** và tối đa **1–2 Chân dung Phụ (*Secondary Personas*)**. Tạo 6–8 Persona sẽ khiến thiết kế sản phẩm và thông điệp truyền thông bị loãng, mất bản sắc.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prd_i08_art2',
      moduleId: 'prd_m08',
      itemType: 'ARTICLE',
      title: 'Bài 8.2: Xây dựng Hồ sơ Chân dung Khách hàng, Bản đồ Thấu cảm & Hành trình Khách hàng (CJM)',
      summary:
        'Cấu trúc 6 khối chuẩn của Hồ sơ Chân dung Khách hàng, Bản đồ Thấu cảm (Empathy Map), quy trình lập Bản đồ Hành trình Khách hàng (Customer Journey Map) và thiết kế chiến lược điểm chạm.',
      contentText: `## 1. Cấu trúc 6 Khối Chuẩn của Hồ sơ Chân dung Khách hàng (*Buyer Persona Profile*)

Để đội ngũ R&D, Thiết kế, Marketing và Bán hàng có thể sử dụng ngay trên một trang A4 trực quan, một **Hồ sơ Chân dung Khách hàng** chuẩn mực phải gồm đủ **6 khối thông tin**:

| Khối thông tin | Nội dung cần làm rõ | Tác dụng trực tiếp cho Quản trị Sản phẩm |
| --- | --- | --- |
| **1. Hồ sơ Nhân khẩu học** | Tên đại diện, tuổi, giới tính, nghề nghiệp, thu nhập, nơi sinh sống, tình trạng gia đình. | Định hướng khung giá bán, dung tích bao bì và khu vực phân phối. |
| **2. Mục tiêu & Động lực (*Goals*)** | Điều họ muốn đạt được trong công việc/cuộc sống (gắn với *JTBD*). | Xác định **Giá trị cốt lõi** và tính năng ưu tiên số 1 của sản phẩm. |
| **3. Nỗi đau & Rào cản (*Pain Points*)** | Những khó chịu với sản phẩm hiện tại, nỗi lo về giá/chất lượng/thời gian. | Cơ sở để tạo điểm khác biệt (*POD*) và chính sách bảo hành/đổi trả. |
| **4. Hành vi & Kênh tiếp cận** | Mua ở đâu (siêu thị/Shopee/TikTok)? Đọc review ai? Dùng mạng xã hội nào giờ nào? | Chọn đúng kênh phân phối và kênh truyền thông trong kế hoạch GTM. |
| **5. Tiêu chí ra quyết định** | Thứ tự ưu tiên khi so sánh sản phẩm (ví dụ: 1. Thành phần an toàn, 2. Giá hợp lý, 3. Giao nhanh). | Thiết kế thông điệp chính trên mặt trước bao bì và trang bán hàng. |
| **6. Trích dẫn thực tế (*Real Quote*)** | Một câu nói tiêu biểu rút ra từ phỏng vấn khách hàng thật. | Giúp cả đội ngũ dễ dàng đồng cảm với khách hàng. |

## 2. Bản đồ Thấu cảm (*Empathy Map*) — Đào sâu Tâm lý Khách hàng

Trước khi vẽ hành trình, nhóm thiết kế sản phẩm sử dụng **Bản đồ Thấu cảm (*Empathy Map*)** chia làm 4 góc phần tư quanh nhân vật Persona:
- **Nói & Làm (*Says & Does*):** Hành vi quan sát được và lời phát biểu công khai của khách hàng.
- **Suy nghĩ & Cảm nhận (*Thinks & Feels*):** Nỗi lo thầm kín, khao khát ít nói ra (nhiều khi khác với lời họ nói ngoài miệng!).
- **Nhìn thấy (*Sees*):** Môi trường xung quanh, bạn bè đang dùng gì, đối thủ đang quảng cáo gì.
- **Nghe thấy (*Hears*):** Ý kiến từ gia đình, đồng nghiệp, KOLs và cộng đồng mạng.

## 3. Bản đồ Hành trình Khách hàng (*Customer Journey Map — CJM*) & Chiến lược Điểm chạm

**Bản đồ Hành trình Khách hàng (*Customer Journey Map*)** là sơ đồ trực quan hóa toàn bộ quá trình tương tác giữa *Buyer Persona* với sản phẩm và thương hiệu theo dòng thời gian, bao gồm **5 giai đoạn** (Nhận biết → Cân nhắc → Mua hàng → Sử dụng & Hậu mãi → Trung thành & Giới thiệu) đi kèm **5 hàng phân tích**:
1. **Hành động của khách hàng (*Customer Actions*):** Khách đang làm gì ở từng bước?
2. **Điểm chạm (*Touchpoints*):** Khách tiếp xúc với sản phẩm qua kênh nào (TikTok, Google, kệ siêu thị, hộp sản phẩm, tổng đài)?
3. **Đường cong Cảm xúc (*Emotional Curve*):** Chấm điểm cảm xúc từ $-2$ (rất bực bội) đến $+2$ (rất hào hứng) để nhận diện ngay **Điểm gãy (*Pain Points*)** và **Khoảnh khắc sự thật (*Moments of Truth*)**.
4. **Cơ hội cải tiến sản phẩm & trải nghiệm (*Opportunities*):** Đề xuất hành động cụ thể của bộ phận Sản phẩm, Marketing và CSKH để biến điểm gãy thành điểm hài lòng.
5. **Chỉ số đo lường (*KPIs*):** CTR, tỷ lệ chuyển đổi, CSAT, thời gian phản hồi, tỷ lệ mua lại và NPS.

> [!EXAMPLE]
> **Tình huống thực tiễn — Tối ưu Hành trình Trải nghiệm Mua Giày Online của Biti’s Hunter:**
> Qua lập *Customer Journey Map* cho Buyer Persona sinh viên/nhân viên văn phòng trẻ, điểm gãy cảm xúc lớn nhất (*$-2$ điểm*) ở giai đoạn **Cân nhắc & Mua hàng** là *"sợ đặt giày online bị chật hoặc rộng size, đổi trả phiền phức"*. Giải pháp trải nghiệm được thiết kế trực tiếp vào sản phẩm và điểm chạm: tích hợp bảng đo chiều dài bàn chân chuẩn mm kèm video hướng dẫn 15 giây, chính sách **đổi size miễn phí trong 7 ngày tại mọi cửa hàng Biti’s trên toàn quốc** và hộp giày thiết kế gọn đẹp tạo hiệu ứng *Unboxing* chia sẻ trên mạng xã hội.

> [!TIP]
> Để đạt điểm tối đa tiêu chí **CLO5** trong cả Thuyết trình **RUB018b** và Tiểu luận **RUB019b**, hãy trình bày trọn bộ **3 công cụ nối tiếp nhau**: (1) Hồ sơ *Buyer Persona* 6 khối → (2) *Customer Journey Map* có đường cong cảm xúc → (3) Bảng hành động khắc phục 3 điểm gãy lớn nhất gắn với sản phẩm mới của nhóm!
> Nguồn: HubSpot Academy (*Customer Journey Mapping*); Philip Kotler, Gary Armstrong & Sridhar Balasubramanian (2024), *Principles of Marketing*.

> [!WARNING]
> **Tránh vẽ Customer Journey Map theo góc nhìn "nội bộ công ty":** Một CJM tốt phải mô tả đúng những gì **khách hàng thực sự trải qua** (kể cả những bước khó chịu như chờ giao hàng lâu, mở bao bì khó hay gọi tổng đài bận máy), chứ không phải vẽ ra một hành trình màu hồng lý tưởng theo mong muốn của doanh nghiệp.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prd_i08_vid',
      moduleId: 'prd_m08',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 8: Hướng dẫn Lập Bản đồ Hành trình Khách hàng (Customer Journey Map)',
      summary:
        'Video hướng dẫn từng bước cách xây dựng Bản đồ Hành trình Khách hàng (Customer Journey Map), xác định điểm chạm, đường cong cảm xúc và biến điểm gãy thành cơ hội cải tiến sản phẩm.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=i6kE_cmeWg8',
      config: {},
      estimatedMinutes: 9,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prd_i08_fc',
      moduleId: 'prd_m08',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 8: Buyer Persona, JTBD, Empathy Map & CJM (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi về Chân dung khách hàng và thiết kế Hành trình trải nghiệm.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'prd_fc08_1',
            front: 'Chân dung Khách hàng (Buyer Persona)',
            back: 'Hình mẫu bán hư cấu đại diện cho khách hàng lý tưởng của sản phẩm, được xây dựng dựa trên dữ liệu nghiên cứu và phỏng vấn khách hàng thật (không phải suy đoán cảm tính).',
            hint: 'Gồm 6 khối: Nhân khẩu học, Mục tiêu, Nỗi đau, Hành vi, Tiêu chí chọn mua, Trích dẫn thật.',
          },
          {
            id: 'prd_fc08_2',
            front: 'Buyer Persona vs User Persona',
            back: 'Buyer Persona là người ra quyết định chi tiền mua hàng; User Persona là người trực tiếp sử dụng sản phẩm. Trong nhiều ngành (đồ chơi, sữa trẻ em, phần mềm B2B), hai đối tượng này khác nhau.',
            hint: 'Sản phẩm phải làm hài lòng User nhưng thông điệp bán hàng phải thuyết phục Buyer.',
          },
          {
            id: 'prd_fc08_3',
            front: 'Lý thuyết Jobs-to-be-Done (JTBD — Clayton Christensen)',
            back: 'Khách hàng "thuê" sản phẩm để hoàn thành một công việc cụ thể trong cuộc sống gồm 3 tầng: Công việc Chức năng (Functional), Cảm xúc (Emotional) và Xã hội (Social).',
            hint: 'Ví dụ kinh điển: Ly sữa lắc buổi sáng được "thuê" để chống nhàm chán khi lái xe.',
          },
          {
            id: 'prd_fc08_4',
            front: 'Chân dung Phủ định (Negative Persona)',
            back: 'Hồ sơ mô tả nhóm khách hàng mà doanh nghiệp chủ động KHÔNG nhắm tới (do chi phí phục vụ quá cao, không phù hợp định vị hoặc tỷ lệ rời bỏ lớn).',
            hint: 'Giúp tập trung ngân sách sản phẩm và truyền thông hiệu quả hơn.',
          },
          {
            id: 'prd_fc08_5',
            front: 'Bản đồ Thấu cảm (Empathy Map)',
            back: 'Công cụ phân tích tâm lý khách hàng theo 4 góc: Nói & Làm (Says & Does), Suy nghĩ & Cảm nhận (Thinks & Feels), Nhìn thấy (Sees) và Nghe thấy (Hears).',
            hint: 'Giúp phát hiện sự mâu thuẫn giữa điều khách nói và điều khách thực sự lo lắng.',
          },
          {
            id: 'prd_fc08_6',
            front: 'Bản đồ Hành trình Khách hàng (Customer Journey Map — CJM)',
            back: 'Sơ đồ trực quan hóa các bước tương tác của Persona với sản phẩm qua 5 chặng (Nhận biết → Cân nhắc → Mua → Sử dụng → Trung thành) kèm điểm chạm và đường cong cảm xúc.',
            hint: 'Mục tiêu chính là phát hiện Điểm gãy (Pain Points) để cải tiến sản phẩm.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prd_i08_quiz',
      moduleId: 'prd_m08',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 8: Chân dung Khách hàng & Hành trình Trải nghiệm (6 câu)',
      summary: 'Kiểm tra hiểu biết về Buyer Persona, User Persona, JTBD, Empathy Map và Customer Journey Map.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prd_q08_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 8: Chân dung Khách hàng & Hành trình CX',
            content: 'Đặc điểm quan trọng nhất phân biệt một Hồ sơ Chân dung Khách hàng (Buyer Persona) chuẩn mực với một nhân vật tưởng tượng tùy tiện là gì?',
            options: [
              { id: 'a', text: 'Được xây dựng dựa trên dữ liệu nghiên cứu thị trường, khảo sát, phân tích CRM và phỏng vấn khách hàng thật' },
              { id: 'b', text: 'Chỉ cần giám đốc tự tưởng tượng ra trong 5 phút họp nội bộ' },
              { id: 'c', text: 'Chỉ ghi duy nhất độ tuổi và giới tính mà không cần biết nỗi đau hay động cơ' },
              { id: 'd', text: 'Phải mô tả chung cho tất cả mọi người dân trong cả nước' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Buyer Persona là hình mẫu bán hư cấu nhưng bắt buộc dựa trên dữ liệu định tính và định lượng thu thập từ khách hàng thực tế.',
          },
          {
            id: 'prd_q08_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 8: Chân dung Khách hàng & Hành trình CX',
            content: 'Theo lý thuyết Jobs-to-be-Done (JTBD) của Clayton Christensen, 3 tầng công việc mà khách hàng "thuê" một sản phẩm hoàn thành bao gồm những gì?',
            options: [
              { id: 'a', text: 'Công việc Chức năng (Functional), Công việc Cảm xúc (Emotional) và Công việc Xã hội (Social)' },
              { id: 'b', text: 'Sản xuất, Vận chuyển và Kế toán' },
              { id: 'c', text: 'Giá bán, Bao bì và Khuyến mại' },
              { id: 'd', text: 'Bán buôn, Bán lẻ và Nhập khẩu' },
            ],
            correctOptionIds: ['a'],
            explanation: 'JTBD giải mã động cơ sâu xa của khách hàng qua 3 chiều: chức năng thực dụng, cảm xúc cá nhân và hình ảnh xã hội.',
          },
          {
            id: 'prd_q08_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 8: Chân dung Khách hàng & Hành trình CX',
            content: 'Đối với sản phẩm "Sữa công thức dinh dưỡng dành cho trẻ 1–3 tuổi", phân định nào giữa User Persona và Buyer Persona là chính xác nhất?',
            options: [
              { id: 'a', text: 'Trẻ 1–3 tuổi là User Persona (người sử dụng trực tiếp), còn cha/mẹ là Buyer Persona (người tìm hiểu và quyết định chi tiền)' },
              { id: 'b', text: 'Trẻ 1–3 tuổi vừa là User Persona vừa là người tự đi siêu thị thanh toán' },
              { id: 'c', text: 'Nhân viên siêu thị là User Persona duy nhất' },
              { id: 'd', text: 'Không cần phân biệt hai khái niệm này vì sản phẩm trẻ em không cần nghiên cứu phụ huynh' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Trẻ em dùng sản phẩm (vị ngon, dễ tiêu hóa) nhưng cha mẹ mới là người quyết định mua (uy tín thương hiệu, chứng nhận dinh dưỡng, giá).',
          },
          {
            id: 'prd_q08_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 8: Chân dung Khách hàng & Hành trình CX',
            content: 'Giá trị lớn nhất của việc vẽ "Đường cong Cảm xúc" trên Bản đồ Hành trình Khách hàng (Customer Journey Map) là gì?',
            options: [
              { id: 'a', text: 'Giúp nhận diện chính xác các Điểm gãy (Pain Points) nơi cảm xúc khách hàng tụt sâu để ưu tiên nguồn lực cải tiến sản phẩm và điểm chạm' },
              { id: 'b', text: 'Để chứng minh rằng mọi điểm chạm của công ty đều hoàn hảo 100%' },
              { id: 'c', text: 'Để thay thế hoàn toàn báo cáo tài chính kế toán' },
              { id: 'd', text: 'Để tăng số lượng bước mua hàng trở nên phức tạp hơn' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Đường cong cảm xúc làm lộ rõ các điểm chạm gây bức xúc nhất, giúp đội ngũ tập trung sửa đúng chỗ tạo tác động lớn nhất.',
          },
          {
            id: 'prd_q08_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 8: Chân dung Khách hàng & Hành trình CX',
            content: 'Khi phỏng vấn khách hàng mua phần mềm học ngoại ngữ, họ nói "tôi muốn học thật nhiều từ vựng chuyên sâu" (Says), nhưng dữ liệu app cho thấy họ bỏ cuộc sau 5 ngày vì bài học quá dài và khó hiểu (Does/Feels). Công cụ nào giúp đội sản phẩm phát hiện và phân tích sự mâu thuẫn này?',
            options: [
              { id: 'a', text: 'Bản đồ Thấu cảm (Empathy Map — đối chiếu góc Says & Does với Thinks & Feels)' },
              { id: 'b', text: 'Công thức tính sản lượng hòa vốn BEP' },
              { id: 'c', text: 'Tiêu chuẩn bao gói vận chuyển pallet' },
              { id: 'd', text: 'Ma trận BCG 4 ô' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Empathy Map giúp bóc tách sự khác biệt giữa điều khách hàng nói ngoài miệng và cảm nhận/hành vi thực tế, từ đó thiết kế bài học ngắn 5 phút/ngày dễ duy trì hơn.',
          },
          {
            id: 'prd_q08_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 8: Chân dung Khách hàng & Hành trình CX',
            content: 'Một hãng thời trang bán hàng online phát hiện trên Customer Journey Map rằng 65% khách bỏ giỏ hàng ngay bước chọn size vì lo mặc không vừa và ngại thủ tục đổi trả rườm rà. Giải pháp cải tiến trải nghiệm nào giải quyết trực diện điểm gãy này?',
            options: [
              { id: 'a', text: 'Tích hợp công cụ gợi ý size theo chiều cao/cân nặng kèm chính sách đổi size miễn phí tận nhà trong 7 ngày' },
              { id: 'b', text: 'Tăng gấp đôi ngân sách quảng cáo nhận diện thương hiệu mà giữ nguyên quy trình đổi trả cũ' },
              { id: 'c', text: 'Xóa bỏ phần đánh giá của người mua trước trên trang sản phẩm' },
              { id: 'd', text: 'Bắt khách hàng phải gọi điện thoại bàn để hỏi size từng mẫu' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Công cụ gợi ý size chính xác và chính sách đổi trả không rào cản đánh trúng trực tiếp nỗi sợ (Pain Point) ở giai đoạn Cân nhắc/Mua hàng.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    {
      ...baseItem,
      id: 'prd_i08_assign',
      moduleId: 'prd_m08',
      itemType: 'ASSIGNMENT',
      title: 'Tiểu luận Nhóm Cuối kỳ 50% (RUB019b): Chiến lược Quản trị & Phát triển Sản phẩm mới',
      summary:
        'Tiểu luận nhóm kết thúc học phần trọng số 50%, chấm theo 6 tiêu chí chuẩn Rubric RUB019b của Đề cương 077467 (CLO1–CLO6, tối thiểu 5 tài liệu tham khảo).',
      contentText: `### Yêu cầu Tiểu luận Nhóm Kết thúc Học phần (Trọng số 50% — Đánh giá theo Rubric RUB019b)

**Nhiệm vụ:** Trên cơ sở góp ý phản biện từ buổi Thuyết trình Nhóm **RUB018b**, nhóm hoàn thiện **Báo cáo Tiểu luận học thuật (15–20 trang PDF/Word)** cho doanh nghiệp đã chọn, bao gồm đầy đủ 5 chương nội dung:
1. **Chương 1 — Cơ sở lý thuyết:** Hệ thống hóa lý thuyết về sản phẩm, dòng sản phẩm, tập hợp sản phẩm, thương hiệu, chất lượng và phát triển sản phẩm mới có trích dẫn chuẩn nguồn (CLO1).
2. **Chương 2 — Phân tích thực trạng quản trị sản phẩm của doanh nghiệp:** Số liệu 100% có nguồn xác thực (Ma trận BCG, 4 chiều Product Mix, CBBE, 8 chiều kích Garvin); chỉ rõ ưu điểm, hạn chế và nguyên nhân gốc rễ (CLO2).
3. **Chương 3 — Đề xuất chiến lược & kế hoạch phát triển 01 sản phẩm mới trọn vẹn:** Ý tưởng (SCAMPER) → Sàng lọc (R-W-W & Trọng số) → Phát triển Khái niệm & Prototype → Thử nghiệm → Tung ra thị trường (GTM) → Đo lường hiệu quả (ATAR, BEP, KPIs), nêu rõ mục tiêu, nguồn lực, thời gian và chỉ tiêu đo lường (CLO3).
4. **Chương 4 — Thiết kế Chân dung Khách hàng & Chiến lược Trải nghiệm:** Hồ sơ *Buyer Persona* 6 khối, *Empathy Map*, *Customer Journey Map* kèm đường cong cảm xúc và đề xuất cải tiến điểm chạm (CLO5).
5. **Chương 5 — Kết luận, Bảng phân công đóng góp nhóm & Danh mục tài liệu tham khảo** (tối thiểu **5 tài liệu tham khảo** uy tín — CLO4, CLO6).

> [!IMPORTANT]
> **Mức dùng AI: AI-1** — Nhóm tự nghiên cứu, phân tích và viết bài; nghiêm cấm sao chép hoặc dùng AI tạo sinh viết hộ tiểu luận. Nộp đúng hạn kèm bảng phân công công việc minh bạch (**CLO6**).`,
      config: {
        maxPoints: 10,
        submissionHint:
          'Nộp đường link file Tiểu luận nhóm hoàn chỉnh (PDF / Google Docs chế độ xem công khai) kèm bảng phân công tỷ lệ đóng góp thành viên và danh mục >= 5 tài liệu tham khảo.',
        rubric: [
          {
            criterion: 'Cơ sở lý thuyết về sản phẩm, dòng/tập hợp SP, thương hiệu, chất lượng & NPD (CLO1)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Đáp ứng 100% nội dung lý thuyết theo yêu cầu đề tài, trích dẫn đúng nguồn.',
          },
          {
            criterion: 'Phân tích, đánh giá thực trạng quản trị SP bằng số liệu có nguồn (CLO2)',
            weightPercent: 20,
            maxPoints: 2.0,
            description: 'Phân tích đủ các nội dung; 100% số liệu có nguồn; nhận xét rõ ưu điểm, hạn chế và nguyên nhân.',
          },
          {
            criterion: 'Đề xuất chiến lược, kế hoạch quản trị & phát triển SP mới trọn quy trình (CLO3)',
            weightPercent: 20,
            maxPoints: 2.0,
            description: 'Đủ các bước (ý tưởng – sàng lọc – phát triển – thử nghiệm – tung hàng – đo lường), có mục tiêu, nguồn lực, thời gian và chỉ tiêu.',
          },
          {
            criterion: 'Thiết kế trải nghiệm & chiến lược CX dựa trên chân dung, hành trình KH (CLO5)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Đáp ứng 100% thành phần chân dung khách hàng, điểm chạm và hoạt động trải nghiệm đề xuất.',
          },
          {
            criterion: 'Trình bày, lập luận: cấu trúc cân đối, logic, đúng quy định định dạng (CLO4)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Cấu trúc đủ các phần; lập luận chặt chẽ; kết luận rõ ràng; không quá 5 lỗi chính tả/format.',
          },
          {
            criterion: 'Tính trách nhiệm, trung thực: đúng hạn, bảng phân công, >= 5 tài liệu tham khảo (CLO6)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Đáp ứng đủ 4 yêu cầu: nộp đúng hạn, bảng phân công nhóm, trích dẫn đầy đủ (>= 5 nguồn) và tuân thủ nghiêm AI-1.',
          },
        ],
      },
      estimatedMinutes: 60,
      sortOrder: 5,
    },
    {
      ...baseItem,
      id: 'prd_i08_final_quiz',
      moduleId: 'prd_m08',
      itemType: 'PRACTICE_QUIZ',
      title: 'Đề Ôn tập Tổng hợp Cuối kỳ Quản trị & Phát triển Sản phẩm (15 câu bao phủ 8 Chương • 20 phút)',
      summary:
        'Bài kiểm tra tổng hợp 15 câu bao phủ toàn bộ 8 Chương và 6 CLOs của học phần 077467. Đạt >= 60% để hoàn thành điều kiện cấp Chứng nhận Khóa học Mở.',
      contentText: '',
      config: {
        timeLimitMinutes: 20,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prd_qf_01',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1: Khái quát về Quản trị Sản phẩm',
            content: 'Vai trò cốt lõi của Nhà quản trị sản phẩm (Product Manager) nằm tại giao điểm của 3 trụ cột nào?',
            options: [
              { id: 'a', text: 'Khách hàng (UX), Kinh doanh (Business) và Công nghệ / Sản xuất (Tech)' },
              { id: 'b', text: 'Thuế, Hải quan và Kiểm toán nội bộ' },
              { id: 'c', text: 'Chỉ duy nhất khâu thiết kế bao bì' },
              { id: 'd', text: 'Chỉ phụ trách kiểm đếm hàng tồn kho' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Product Manager kết nối nhu cầu khách hàng, mục tiêu kinh doanh và năng lực thực thi kỹ thuật/sản xuất.',
          },
          {
            id: 'prd_qf_02',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1: Khái quát về Quản trị Sản phẩm',
            content: 'Trong công thức đo lường lòng trung thành sản phẩm NPS = % Promoters − % Detractors, nhóm khách hàng chấm 7–8 điểm trên thang 0–10 được xếp vào nhóm nào?',
            options: [
              { id: 'a', text: 'Nhóm Trung lập (Passives) — không cộng và không trừ trực tiếp trong hiệu số NPS' },
              { id: 'b', text: 'Nhóm Ủng hộ nhiệt tình (Promoters)' },
              { id: 'c', text: 'Nhóm Phản đối (Detractors)' },
              { id: 'd', text: 'Nhóm Khách hàng phủ định' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thang NPS chia 9–10 là Promoters, 7–8 là Passives (trung lập), 0–6 là Detractors.',
          },
          {
            id: 'prd_qf_03',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2: Xây dựng Chiến lược Sản phẩm',
            content: 'Trong mô hình 3 cấp độ sản phẩm của Philip Kotler, thiết kế kiểu dáng, tính năng, mức chất lượng, tên thương hiệu và bao gói thuộc cấp độ nào?',
            options: [
              { id: 'a', text: 'Sản phẩm hiện thực (Actual Product)' },
              { id: 'b', text: 'Giá trị cốt lõi (Core Customer Value)' },
              { id: 'c', text: 'Sản phẩm gia tăng (Augmented Product)' },
              { id: 'd', text: 'Thị trường mục tiêu' },
            ],
            correctOptionIds: ['a'],
            explanation: '5 yếu tố cấu thành lớp Sản phẩm hiện thực là chất lượng, tính năng, thiết kế, thương hiệu và bao gói.',
          },
          {
            id: 'prd_qf_04',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2: Xây dựng Chiến lược Sản phẩm',
            content: 'Một dòng sản phẩm sữa đặc có thị phần tương đối RMS = 2,2 trong một ngành hàng bão hòa chỉ tăng trưởng 3%/năm. Trên Ma trận BCG, dòng sản phẩm này thuộc ô nào và nên áp dụng chiến lược gì?',
            options: [
              { id: 'a', text: 'Bò sữa (Cash Cows) — Duy trì (Hold) hoặc Thu hoạch để tạo dòng tiền nuôi Ngôi sao và Dấu hỏi' },
              { id: 'b', text: 'Dấu hỏi (Question Marks) — Loại bỏ ngay lập tức' },
              { id: 'c', text: 'Ngôi sao (Stars) — Vay nợ mở rộng công suất gấp 5 lần' },
              { id: 'd', text: 'Chó mực (Dogs) — Bán tháo toàn bộ nhà máy' },
            ],
            correctOptionIds: ['a'],
            explanation: 'RMS >= 1,0 kết hợp tăng trưởng thấp (< 10%) là đặc trưng điển hình của ô Bò sữa (Cash Cows).',
          },
          {
            id: 'prd_qf_05',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Thiết kế & Quản trị Thương hiệu',
            content: 'Việc Toyota tạo ra thương hiệu hoàn toàn mới "Lexus" khi bước vào phân khúc ô tô hạng sang là ví dụ của chiến lược nào trong Ma trận Phát triển Thương hiệu?',
            options: [
              { id: 'a', text: 'Thương hiệu Mới (New Brands)' },
              { id: 'b', text: 'Mở rộng Dòng (Line Extension)' },
              { id: 'c', text: 'Mở rộng Thương hiệu (Brand Extension)' },
              { id: 'd', text: 'Nhãn hàng riêng siêu thị (Private Label)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Dùng tên thương hiệu mới cho một danh mục/phân khúc sản phẩm mới tách biệt hẳn định vị cũ là chiến lược New Brands.',
          },
          {
            id: 'prd_qf_06',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Thiết kế & Quản trị Thương hiệu',
            content: 'Trong 6 tiêu chí chọn yếu tố nhận diện thương hiệu của Keller, tiêu chí nào yêu cầu tên gọi và logo có thể sử dụng thuận lợi khi mở rộng sang dòng sản phẩm mới và thị trường quốc tế?',
            options: [
              { id: 'a', text: 'Có khả năng chuyển giao (Transferable)' },
              { id: 'b', text: 'Chỉ sử dụng được trong một tỉnh duy nhất' },
              { id: 'c', text: 'Cố định không bao giờ thay đổi được' },
              { id: 'd', text: 'Không cần đăng ký bảo hộ pháp lý' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Transferable đo lường mức độ linh hoạt của yếu tố thương hiệu khi mở rộng xuyên ngành hàng và xuyên quốc gia.',
          },
          {
            id: 'prd_qf_07',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4: Quản trị Chất lượng & Dịch vụ Sản phẩm',
            content: 'Công cụ ma trận chuyển hóa trực tiếp Tiếng nói Khách hàng (VoC — WHATs) thành Thông số Kỹ thuật thiết kế (HOWs) được gọi là gì?',
            options: [
              { id: 'a', text: 'Triển khai Chức năng Chất lượng / Ngôi nhà Chất lượng (QFD — House of Quality)' },
              { id: 'b', text: 'Đường cong Khuếch tán Đổi mới Rogers' },
              { id: 'c', text: 'Bản đồ Thấu cảm Empathy Map' },
              { id: 'd', text: 'Chiến lược Định giá Hớt váng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'QFD (House of Quality) là cầu nối định lượng giữa yêu cầu khách hàng và thông số kỹ thuật sản xuất.',
          },
          {
            id: 'prd_qf_08',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4: Quản trị Chất lượng & Dịch vụ Sản phẩm',
            content: 'Trong 4 nhóm Chi phí Chất lượng (CoQ), đầu tư vào nhóm chi phí nào mang lại hiệu quả kinh tế cao nhất nhờ ngăn ngừa lỗi ngay từ đầu?',
            options: [
              { id: 'a', text: 'Chi phí phòng ngừa (Prevention Cost — thiết kế chuẩn, đào tạo, bảo trì định kỳ)' },
              { id: 'b', text: 'Chi phí sai hỏng bên ngoài (thu hồi sản phẩm, bồi thường kiện tụng)' },
              { id: 'c', text: 'Chi phí phế phẩm nội bộ' },
              { id: 'd', text: 'Chi phí xử lý khủng hoảng truyền thông sau thu hồi' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Quy tắc vàng quản trị chất lượng: 1 đồng chi phí phòng ngừa giúp tiết kiệm 10–100 đồng chi phí sai hỏng bên ngoài.',
          },
          {
            id: 'prd_qf_09',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5: Phát triển SP mới & PLC',
            content: 'Ở giai đoạn Bão hòa (Maturity) của Chu kỳ sống Sản phẩm (PLC), doanh nghiệp KHÔNG nên áp dụng biện pháp nào sau đây để kéo dài vòng đời sản phẩm?',
            options: [
              { id: 'a', text: 'Giữ nguyên hoàn toàn sản phẩm cũ, không cải tiến, không đổi thông điệp và bỏ mặc đối thủ giảm giá' },
              { id: 'b', text: 'Cải biến Thị trường (tìm phân khúc hoặc công dụng mới)' },
              { id: 'c', text: 'Cải biến Sản phẩm (nâng cấp công thức, bao bì, tính năng)' },
              { id: 'd', text: 'Cải biến Marketing Mix (gói combo, kênh bán mới, truyền thông mới)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thụ động không cải biến ở giai đoạn Bão hòa sẽ khiến sản phẩm nhanh chóng trượt sang giai đoạn Suy thoái.',
          },
          {
            id: 'prd_qf_10',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 6: Xây dựng & Lựa chọn Ý tưởng SP mới',
            content: 'Một thương hiệu đồ uống phát triển dòng "Nước ép rau củ 0% đường tinh luyện, không chất bảo quản" đã vận dụng trực tiếp chữ cái nào trong kỹ thuật SCAMPER?',
            options: [
              { id: 'a', text: 'E — Eliminate (Loại bỏ thành phần gây lo ngại cho sức khỏe)' },
              { id: 'b', text: 'R — Reverse (Đảo ngược quy trình sản xuất)' },
              { id: 'c', text: 'P — Put to another use (Dùng làm vật liệu xây dựng)' },
              { id: 'd', text: 'M — Magnify (Tăng gấp đôi lượng đường)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Loại bỏ đường tinh luyện và chất bảo quản là ứng dụng điển hình của chữ E (Eliminate) trong SCAMPER.',
          },
          {
            id: 'prd_qf_11',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6: Xây dựng & Lựa chọn Ý tưởng SP mới',
            content: 'Sự khác biệt cốt lõi giữa Ý tưởng sản phẩm (Product Idea) và Khái niệm sản phẩm (Product Concept) là gì?',
            options: [
              { id: 'a', text: 'Product Concept mô tả chi tiết hóa ý tưởng bằng ngôn ngữ lợi ích cụ thể, có ý nghĩa trực tiếp với khách hàng mục tiêu để mang đi kiểm chứng' },
              { id: 'b', text: 'Product Idea luôn dài hơn Product Concept gấp 10 lần' },
              { id: 'c', text: 'Product Concept chỉ được viết sau khi đã bán sản phẩm được 3 năm' },
              { id: 'd', text: 'Hai khái niệm hoàn toàn không liên quan đến quy trình NPD' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Khách hàng không mua ý tưởng sơ khai mà đánh giá Product Concept gắn liền với lợi ích, đối tượng và mức giá cụ thể.',
          },
          {
            id: 'prd_qf_12',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 7: Tung Sản phẩm ra Thị trường',
            content: 'Sản phẩm mới có định phí tung hàng và R&D là 1,2 tỷ đồng, giá bán 80.000đ/sp, biến phí 50.000đ/sp. Doanh nghiệp cần bán tối thiểu bao nhiêu sản phẩm để đạt điểm hòa vốn (BEP)?',
            options: [
              { id: 'a', text: '40.000 sản phẩm' },
              { id: 'b', text: '15.000 sản phẩm' },
              { id: 'c', text: '24.000 sản phẩm' },
              { id: 'd', text: '30.000 sản phẩm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Lãi gộp đơn vị = 80.000 − 50.000 = 30.000đ. Q_BEP = 1.200.000.000 / 30.000 = 40.000 sản phẩm.',
          },
          {
            id: 'prd_qf_13',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 7: Tung Sản phẩm ra Thị trường',
            content: 'Khái niệm "Vượt qua Vực thẳm" (Crossing the Chasm) của Geoffrey Moore đề cập đến thách thức chuyển tiếp giữa hai nhóm khách hàng nào trong Đường cong Rogers?',
            options: [
              { id: 'a', text: 'Từ nhóm Chấp nhận sớm (Early Adopters) sang nhóm Số đông sớm (Early Majority)' },
              { id: 'b', text: 'Từ nhóm Bảo thủ (Laggards) quay lại nhóm Tiên phong (Innovators)' },
              { id: 'c', text: 'Từ nhà cung cấp nguyên liệu sang bộ phận kế toán' },
              { id: 'd', text: 'Từ giai đoạn Suy thoái sang giai đoạn Loại bỏ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Chasm nằm giữa Early Adopters (thích cái mới) và Early Majority (thực dụng, cần bằng chứng rõ ràng và dễ sử dụng).',
          },
          {
            id: 'prd_qf_14',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 8: Chân dung Khách hàng & Hành trình CX',
            content: 'Hồ sơ mô tả nhóm khách hàng mà doanh nghiệp chủ động KHÔNG nhắm tới để tránh lãng phí nguồn lực sản phẩm và truyền thông gọi là gì?',
            options: [
              { id: 'a', text: 'Chân dung Phủ định (Negative Persona)' },
              { id: 'b', text: 'Chân dung Chính (Primary Persona)' },
              { id: 'c', text: 'Khách hàng Dẫn đầu (Lead User)' },
              { id: 'd', text: 'Người ủng hộ (Promoter)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Negative Persona xác định rõ phân khúc không phù hợp để đội ngũ tập trung đúng vào khách hàng mục tiêu mang lại giá trị.',
          },
          {
            id: 'prd_qf_15',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1–8: Đạo đức & Liêm chính Quản trị SP (CLO6)',
            content: 'Hành vi nào sau đây VI PHẠM chuẩn mực đạo đức nghề nghiệp và trách nhiệm học thuật trong Quản trị và Phát triển Sản phẩm (CLO6)?',
            options: [
              { id: 'a', text: 'Bịa đặt số liệu phỏng vấn Buyer Persona, in nhãn xanh "Tẩy xanh" (Greenwashing) không có chứng nhận và che giấu lỗi an toàn sản phẩm' },
              { id: 'b', text: 'Thực hiện Blind Test khách quan và trích dẫn đầy đủ nguồn dữ liệu nghiên cứu thị trường' },
              { id: 'c', text: 'Chủ động thông báo thu hồi lô hàng lỗi và đổi mới miễn phí cho khách hàng' },
              { id: 'd', text: 'Tuân thủ chính sách AI-1 và minh bạch phân công đóng góp của từng thành viên nhóm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Bịa đặt dữ liệu, tẩy xanh (Greenwashing) và che giấu rủi ro an toàn sản phẩm vi phạm nghiêm trọng đạo đức nghề nghiệp và trách nhiệm xã hội CLO6.',
          },
        ],
      },
      estimatedMinutes: 20,
      sortOrder: 6,
    },
  ];

  const announcements: LmsAnnouncement[] = [
    {
      id: 'prd_ann_1',
      classId: PROD_COURSE_ID,
      authorName: 'Ban biên tập VNEconomics',
      title: 'Chào mừng đến với Khóa học Mở: Quản trị và Phát triển Sản phẩm (077467) — Chuẩn v2.2',
      content:
        'Khóa học Quản trị và Phát triển Sản phẩm (/lms/PROD01 • 3 Tín chỉ • 8 Chương • 150 giờ) đã sẵn sàng với trọn bộ 16 bài giảng chuyên sâu, 8 video học thuật quốc tế, 48 thẻ Flashcards song ngữ, 63 câu hỏi trắc nghiệm có giải thích chi tiết (bao gồm Đề Tổng hợp 15 câu • 20 phút) và 2 bài tập dự án theo chuẩn Rubric RUB018b (30%) & RUB019b (50%). Chúc bạn học tập hiệu quả!',
      isPinned: true,
      createdAt: now,
    },
    {
      id: 'prd_ann_2',
      classId: PROD_COURSE_ID,
      authorName: 'Ban biên tập VNEconomics',
      title: 'Lưu ý Chính sách Liêm chính Học thuật (Mức AI-1) & Quy chế Đánh giá 20–30–50',
      content:
        'Học phần 077467 áp dụng cơ cấu điểm 20% Chuyên cần (RUB001) – 30% Thuyết trình Nhóm (RUB018b) – 50% Tiểu luận Nhóm Cuối kỳ (RUB019b). Khi thực hiện bài nộp, sinh viên tuân thủ mức AI-1 (tự nghiên cứu, tự phân tích số liệu, không dùng AI viết hộ) và trích dẫn tối thiểu 5 tài liệu tham khảo uy tín.',
      isPinned: false,
      createdAt: now,
    },
  ];

  return { lmsClass, modules, items, announcements };
}
