import type {
  LmsAnnouncement,
  LmsClass,
  LmsItem,
  LmsModule,
} from '../types/lms.ts';

export const PR_COURSE_ID = 'public_lms_pr_075414';
export const PR_JOIN_CODE = 'PRMG01';

/**
 * Khóa học Mở Miễn phí: Quan hệ công chúng (Public Relations — Mã HP: 075414)
 * Biên soạn theo Chuẩn VNEconomics LMS v2.2:
 * - Bám sát 100% Đề cương học phần 075414 (3 Tín chỉ • 150 giờ: 45g lý thuyết + 105g tự học • 9 Tuần • 9 Chương • 6 CLOs)
 * - 18 bài giảng ngắn (2 bài/chương, >= 1.500 từ/chương) tích hợp KaTeX (Share of Voice, Net Sentiment, Sponsorship ROI, Event Attendance, AMEC)
 * - 9 video YouTube oEmbed 200 OK + 6 cổng OER 200 OK (OpenStax, UMN OTL, AMEC Barcelona Principles 3.0)
 * - 54 Flashcards + 69 câu Quiz tính giờ (9 Quiz chương + Đề Tổng hợp 15 câu) + 2 Bài tập Rubric (Làm việc nhóm 10% & Thuyết trình nhóm 20%, AI-1)
 */
export function buildPublicRelationsDemoSeed(now = new Date().toISOString()): {
  lmsClass: LmsClass;
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
} {
  const lmsClass: LmsClass = {
    id: PR_COURSE_ID,
    ownerId: 'SYSTEM_VNE_OPEN',
    courseId: '075414',
    title: 'Quan hệ công chúng (075414) — Khóa học Mở Miễn phí',
    description:
      'Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 075414 • 3 Tín chỉ • 150 giờ • 9 Tuần • 9 Chương). Trang bị trọn vẹn tư duy và quy trình quản trị Quan hệ công chúng hiện đại: phân biệt PR – Marketing – Quảng cáo – Tuyên truyền (PESO), quy trình 10 bước & mô hình RACE lập chương trình PR, xây dựng thông điệp (Message House), quan hệ báo chí & chính phủ, tổ chức họp báo – kỹ năng người phát ngôn, tổ chức sự kiện, hoạt động tài trợ, quản lý khủng hoảng truyền thông (SCCT) và đánh giá hiệu quả PR theo chuẩn quốc tế AMEC Barcelona Principles 3.0.',
    semester: '3 Tín chỉ • 150 giờ • Miễn phí',
    joinCode: PR_JOIN_CODE,
    coverTheme: 'royal-violet',
    enrollmentMode: 'OPEN_CATALOG',
    status: 'PUBLISHED',
    allowQa: true,
    syllabus: {
      instructorName: 'Ban biên tập VNEconomics',
      instructorTitle: 'Hệ thống Học tập Mở VNEconomics',
      contactEmail: 'info.vneconomics@gmail.com',
      officeHours: '45 giờ lý thuyết + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ • 9 Tuần)',
      learningOutcomes: [
        'CLO1 (K1, K2): Giải thích khái niệm, vai trò, tầm quan trọng của PR, nắm rõ đặc điểm các đối tượng công chúng, xác định công chúng mục tiêu và lựa chọn công cụ PR hiệu quả.',
        'CLO2 (K3): Giải thích và vận dụng các bước xây dựng thông điệp truyền thông phù hợp với công chúng và khách hàng mục tiêu.',
        'CLO3 (S1, S2): Phân tích quy trình 10 bước xây dựng kế hoạch PR (đặt vấn đề, mục tiêu, công chúng, thông điệp, chiến lược – chiến thuật, nguồn lực – thời hạn và đánh giá) để đánh giá chiến lược PR của doanh nghiệp cụ thể.',
        'CLO4 (S3, S4): Xây dựng hoàn chỉnh một kế hoạch PR hiệu quả (truyền thông đối nội, đối ngoại, họp báo, sự kiện, tài trợ, xử lý khủng hoảng).',
        'CLO5 (A1, A2): Rèn luyện trách nhiệm xã hội, đạo đức truyền thông, thái độ tích cực và tinh thần trách nhiệm trong công việc.',
        'CLO6 (A1, A2): Hình thành ý thức tự học và chủ động trong nghiên cứu thực tiễn ngành Quan hệ công chúng.',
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
        { week: 'Tuần 1 (15g)', topic: 'Chương 1: Khái niệm & Lợi ích của Quan hệ Công chúng (PR)', activity: '2 bài giảng + video + 6 Flashcards + Quiz C1 (6 câu)' },
        { week: 'Tuần 2 (15g)', topic: 'Chương 2: Chương trình Quan hệ Công chúng & Các Kênh Thông tin', activity: '2 bài giảng + video + 6 Flashcards + Quiz C2 (6 câu)' },
        { week: 'Tuần 3 (15g)', topic: 'Chương 3: Xây dựng Thông điệp Truyền thông (Message House)', activity: '2 bài giảng + video + 6 Flashcards + Quiz C3 (6 câu)' },
        { week: 'Tuần 4 (15g)', topic: 'Chương 4: Quan hệ Báo chí & Quan hệ Chính phủ', activity: '2 bài giảng + video + 6 Flashcards + Quiz C4 (6 câu)' },
        { week: 'Tuần 5 (15g)', topic: 'Chương 5: Tổ chức Họp báo & Kỹ năng Người Phát ngôn', activity: '2 bài giảng + video + 6 Flashcards + Quiz C5 (6 câu)' },
        { week: 'Tuần 6 (15g)', topic: 'Chương 6: Tổ chức Sự kiện & Chương trình PR Hỗ trợ Sự kiện', activity: '2 bài giảng + video + 6 Flashcards + Quiz C6 (6 câu)' },
        { week: 'Tuần 7 (20g)', topic: 'Chương 7: Hoạt động Tài trợ của Doanh nghiệp & Đo lường ROI', activity: '2 bài giảng + video + 6 Flashcards + Quiz C7 + Bài tập Nhóm Kế hoạch PR (10%)' },
        { week: 'Tuần 8 (20g)', topic: 'Chương 8: Khủng hoảng & Quản lý Khủng hoảng Truyền thông (SCCT)', activity: '2 bài giảng + video + 6 Flashcards + Quiz C8 (6 câu)' },
        { week: 'Tuần 9 (20g)', topic: 'Chương 9: Đánh giá Hiệu quả Chương trình PR (AMEC Barcelona 3.0)', activity: '2 bài giảng + video + 6 Flashcards + Quiz C9 + Thuyết trình Giữa kỳ (20%) + Đề Tổng hợp (15 câu)' },
      ],
      capstoneScenario: {
        title: 'Dự án Hoạch định & Đánh giá Chiến lược Quan hệ Công chúng Toàn diện (10 Bước PR Plan & AMEC)',
        description:
          'Xuyên suốt 9 tuần học, nhóm sinh viên đóng vai một PR Agency chuyên nghiệp thực hiện dự án hoạch định chiến lược PR cho một thương hiệu đang hoạt động tại Việt Nam. Nhóm phân tích bối cảnh công chúng mục tiêu, thiết kế Thông điệp cốt lõi (Message House), xây dựng Kế hoạch PR 10 bước tích hợp Quan hệ báo chí – Sự kiện – Tài trợ – Kịch bản phòng ngừa khủng hoảng (SCCT), và thiết lập hệ thống đo lường hiệu quả theo chuẩn quốc tế AMEC Barcelona Principles 3.0.',
        deliverables: [
          'Bài tập Nhóm Chương 7 (10% — 5 tiêu chí Rubric Làm việc nhóm): Bản Kế hoạch PR 10 bước kèm Thông cáo báo chí (Press Release) & Phương án Tài trợ',
          'Thuyết trình Nhóm Giữa kỳ Chương 9 (20% — 5 tiêu chí Rubric Thuyết trình): Trình bày Chiến dịch PR Tổng thể, Kịch bản Xử lý Khủng hoảng và Khung đánh giá AMEC',
          'Đề Ôn tập Tổng hợp Cuối kỳ (15 câu • 20 phút • phủ đều 9 Chương và 6 CLOs)',
        ],
      },
      resourcePortals: [
        { name: 'AMEC — Barcelona Principles 3.0 (Chuẩn đo lường PR quốc tế)', url: 'https://amecorg.com/barcelona-principles-3/', category: 'Chuẩn Quốc tế PR' },
        { name: 'OpenStax — Principles of Marketing (CC-BY 4.0)', url: 'https://openstax.org/details/books/principles-marketing', category: 'Giáo trình OER' },
        { name: 'Business Communication for Success (UMN OTL)', url: 'https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success', category: 'Truyền thông Doanh nghiệp' },
        { name: 'Principles of Marketing (UMN OTL)', url: 'https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing', category: 'Marketing & PR' },
        { name: 'OpenStax — Introduction to Business', url: 'https://openstax.org/details/books/introduction-business', category: 'Quản trị Doanh nghiệp' },
        { name: 'OpenStax — Business Ethics (Đạo đức Truyền thông)', url: 'https://openstax.org/details/books/business-ethics', category: 'Đạo đức & Tuân thủ' },
      ],
    },
    createdAt: now,
    updatedAt: now,
  };

  const modules: LmsModule[] = [
    { id: 'prm_m00', classId: PR_COURSE_ID, title: 'Tổng quan & Định hướng học tập (075414)', description: 'Lộ trình 9 tuần (150 giờ), chuẩn đầu ra 6 CLOs, quy chế đánh giá 20–20–60, chính sách AI-1 và kho học liệu OER quốc tế.', sortOrder: 0, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'prm_m01', classId: PR_COURSE_ID, title: 'Chương 1: Khái niệm & Lợi ích của Quan hệ Công chúng', description: 'Tuần 1 • 15 giờ • CLO1, CLO2 • Công chúng & PR, phân biệt PR với Marketing/Quảng cáo/Tuyên truyền, mô hình PESO và vai trò lãnh đạo DN.', sortOrder: 1, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'prm_m02', classId: PR_COURSE_ID, title: 'Chương 2: Chương trình Quan hệ Công chúng', description: 'Tuần 2 • 15 giờ • CLO2, CLO6 • Nhận thức công chúng, quy trình lập chương trình PR (RACE & 10 bước) và các kênh thông tin PR chủ lực.', sortOrder: 2, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'prm_m03', classId: PR_COURSE_ID, title: 'Chương 3: Xây dựng Thông điệp Truyền thông', description: 'Tuần 3 • 15 giờ • CLO2, CLO6 • Nguồn gốc thông điệp, yêu cầu – cách trình bày – quy trình xây dựng Message House và kỹ thuật Framing.', sortOrder: 3, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'prm_m04', classId: PR_COURSE_ID, title: 'Chương 4: Quan hệ Báo chí & Quan hệ Chính phủ', description: 'Tuần 4 • 15 giờ • CLO2, CLO6 • Tầm quan trọng báo chí, kỹ thuật viết Thông cáo báo chí, 10 điều NÊN/KHÔNG NÊN và Quan hệ Chính phủ minh bạch.', sortOrder: 4, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'prm_m05', classId: PR_COURSE_ID, title: 'Chương 5: Tổ chức Họp báo & Kỹ năng Người Phát ngôn', description: 'Tuần 5 • 15 giờ • CLO1, CLO2, CLO4–CLO6 • Checklist chuẩn bị họp báo, Press Kit, kỹ năng Người phát ngôn (Bridging) và xử lý rủi ro họp báo.', sortOrder: 5, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'prm_m06', classId: PR_COURSE_ID, title: 'Chương 6: Tổ chức Sự kiện & PR Hỗ trợ Sự kiện', description: 'Tuần 6 • 15 giờ • CLO1, CLO3–CLO6 • Phân loại sự kiện, quy trình tổ chức sự kiện chuyên nghiệp, Run-of-Show và chiến dịch PR 3 chặng.', sortOrder: 6, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'prm_m07', classId: PR_COURSE_ID, title: 'Chương 7: Hoạt động Tài trợ của Doanh nghiệp', description: 'Tuần 7 • 20 giờ • CLO1–CLO3, CLO5, CLO6 • Mục tiêu, ưu/nhược điểm tài trợ, quy trình thẩm định – kích hoạt tài trợ, tính Sponsorship ROI + Bài tập Nhóm (10%).', sortOrder: 7, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'prm_m08', classId: PR_COURSE_ID, title: 'Chương 8: Khủng hoảng & Quản lý Khủng hoảng Truyền thông', description: 'Tuần 8 • 20 giờ • CLO1, CLO2, CLO6 • Đặc thù khủng hoảng, thuyết SCCT của Coombs, 3 giai đoạn Trước – Trong – Sau khủng hoảng và quản trị khủng hoảng mạng xã hội.', sortOrder: 8, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'prm_m09', classId: PR_COURSE_ID, title: 'Chương 9: Đánh giá Hiệu quả Chương trình PR (AMEC)', description: 'Tuần 9 • 20 giờ • CLO1–CLO6 • Phê phán AVE, khung đo lường AMEC Barcelona Principles 3.0, bộ KPIs PR + Thuyết trình Giữa kỳ (20%) & Đề Tổng hợp 15 câu.', sortOrder: 9, isPublished: true, createdAt: now, updatedAt: now },
  ];

  const baseItem = {
    classId: PR_COURSE_ID,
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
      id: 'prm_i00_guide',
      moduleId: 'prm_m00',
      itemType: 'ARTICLE',
      title: 'Hướng dẫn lộ trình 9 tuần (150 giờ), Quy chế 20–20–60 & Chính sách AI-1 (075414)',
      summary: 'Đề cương tổng thể học phần Quan hệ công chúng (3 Tín chỉ • 9 Chương), 6 CLOs, quy chế đánh giá 20–20–60 và hướng dẫn tự học chuẩn v2.2.',
      contentText: `# Chào mừng đến với khóa học Quan hệ công chúng (075414)

Học phần **Quan hệ công chúng** (*Public Relations — PR*, Mã HP: **075414**) thuộc khối kiến thức **Cốt lõi ngành (bắt buộc)** ngành Marketing, quy mô **3 Tín chỉ • 150 giờ** (**45** giờ lý thuyết trên lớp và **105** giờ tự học trong **9 tuần**). Khóa học biên soạn theo chuẩn **VNEconomics LMS v2.2**, dựa trên các giáo trình kinh điển của **Nguyễn Đình Toàn (2017)**, **Ralph Tench & Stephen Waddington (2021)**, **Fraser P. Seitel (2020)** và **Rich Leigh (2017)**.

## 1. Cấu trúc 9 Chương trong 9 Tuần (150 giờ)

| Giai đoạn | Chương & Tuần | Trọng tâm học thuật |
| :--- | :--- | :--- |
| **Nền tảng & Hoạch định** | Chương 1–3 (Tuần 1–3) | Khái niệm PR & PESO; Quy trình lập Chương trình PR (RACE & 10 bước); Xây dựng Thông điệp (Message House) |
| **Kênh & Công cụ Thực thi** | Chương 4–7 (Tuần 4–7) | Quan hệ Báo chí & Chính phủ; Tổ chức Họp báo & Người phát ngôn; Tổ chức Sự kiện; Hoạt động Tài trợ + **Bài tập Nhóm (10%)** |
| **Bảo vệ & Đo lường Danh tiếng** | Chương 8–9 (Tuần 8–9) | Quản lý Khủng hoảng Truyền thông (SCCT); Đánh giá Hiệu quả PR theo AMEC Barcelona Principles 3.0 + **Thuyết trình Giữa kỳ (20%)** + **Đề Tổng hợp 15 câu** |

## 2. Cơ cấu điểm đánh giá (QU_QC98_20-20-60)

- **Đánh giá thường xuyên (20%):** Chuyên cần (10%) + Làm việc nhóm (10%: 5 tiêu chí 15% + 15% + 20% + 20% + 30%).
- **Điểm Giữa kỳ (20%):** Thuyết trình nhóm (5 tiêu chí: Hình thức 15%, Nội dung 35%, Hỗ trợ kỹ thuật 15%, Kỹ năng thuyết trình 25%, Thời gian 10%).
- **Điểm Thi kết thúc học phần (60%):** Đánh giá tổng hợp tự luận/tình huống và Đề ôn tập 15 câu bao phủ 6 CLOs (Điểm đạt tối thiểu **4,0/10**; tham dự tối thiểu **80%** số buổi).

> [!IMPORTANT]
> **Chính sách sử dụng Trí tuệ Nhân tạo (Mức dùng AI: AI-1 — Hỗ trợ nghiên cứu & định dạng có khai báo)**
> Sinh viên được dùng AI ở mức **AI-1** để gợi ý cấu trúc Thông cáo báo chí, kiểm tra lỗi chính tả song ngữ hoặc rà soát bảng KPI AMEC. **Nghiêm cấm** sử dụng AI tạo tin giả (*Fake News*), bình luận ảo (*Seeding bẩn*) hay sao chép nguyên văn bài phân tích khủng hoảng mà không kiểm chứng nguồn báo chí chính thống (CLO5).`,
      config: {},
      estimatedMinutes: 15,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prm_i00_oer',
      moduleId: 'prm_m00',
      itemType: 'DOCUMENT',
      title: 'Kho Học liệu Mở OER Quốc tế về PR, Truyền thông & Chuẩn AMEC Barcelona 3.0',
      summary: 'Danh mục 6 nguồn học liệu mở uy tín đã kiểm duyệt 200 OK phục vụ nghiên cứu lý thuyết PR, kỹ năng truyền thông và đo lường chiến dịch.',
      externalUrl: 'https://amecorg.com/barcelona-principles-3/',
      contentText: `### Danh mục học liệu mở chính thức của khóa học (đã kiểm duyệt 200 OK)

1. **AMEC — Barcelona Principles 3.0:** [amecorg.com/barcelona-principles-3](https://amecorg.com/barcelona-principles-3/) — 7 nguyên tắc vàng đo lường và đánh giá hiệu quả Quan hệ công chúng chuẩn toàn cầu.
2. **OpenStax — Principles of Marketing (CC-BY 4.0):** [openstax.org/details/books/principles-marketing](https://openstax.org/details/books/principles-marketing) — Truyền thông marketing tích hợp (IMC), PR, quản trị thương hiệu và định vị.
3. **Business Communication for Success (UMN OTL):** [open.umn.edu/opentextbooks/textbooks/business-communication-for-success](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success) — Nghệ thuật viết thông điệp, thuyết trình, truyền thông nội bộ và xử lý khủng hoảng.
4. **Principles of Marketing (UMN OTL):** [open.umn.edu/opentextbooks/textbooks/principles-of-marketing](https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing) — Phân biệt PR với quảng cáo, khuyến mãi và chiến lược truyền thông đa kênh.
5. **OpenStax — Introduction to Business:** [openstax.org/details/books/introduction-business](https://openstax.org/details/books/introduction-business) — Quản trị các bên liên quan (Stakeholders) và trách nhiệm xã hội doanh nghiệp (CSR).
6. **OpenStax — Business Ethics:** [openstax.org/details/books/business-ethics](https://openstax.org/details/books/business-ethics) — Chuẩn mực đạo đức truyền thông, minh bạch thông tin và liêm chính nghề nghiệp (CLO5).`,
      config: {},
      estimatedMinutes: 10,
      sortOrder: 1,
    },

    // =========================================================================
    // CHƯƠNG 1: KHÁI NIỆM & LỢI ÍCH CỦA QUAN HỆ CÔNG CHÚNG (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prm_i01_art1',
      moduleId: 'prm_m01',
      itemType: 'ARTICLE',
      title: 'Bài 1.1: Công chúng, Bản chất Quan hệ Công chúng (PR) & Phân biệt với Marketing – Quảng cáo – Tuyên truyền',
      summary: 'Định nghĩa công chúng mục tiêu, bản chất PR hiện đại theo PRSA/CIPR, so sánh PR với Marketing – Quảng cáo – Tuyên truyền và mô hình truyền thông PESO.',
      contentText: `# Bài 1.1: Công chúng, Bản chất Quan hệ Công chúng (PR) & Phân biệt với Marketing – Quảng cáo – Tuyên truyền

## 1. Khái niệm Công chúng (Publics) và Quan hệ Công chúng (Public Relations)

Trong khoa học truyền thông hiện đại, **Công chúng (Publics)** không phải là một đám đông vô danh mà là **tất cả các nhóm đối tượng cụ thể, có mối quan hệ tác động qua lại với sự tồn tại và thành bại của tổ chức**. Khác với khái niệm *Khách hàng* vốn chỉ xoay quanh hành vi mua bán, công chúng của một doanh nghiệp bao gồm cả:
- **Công chúng nội bộ (Internal Publics):** Nhân viên, ban lãnh đạo, công đoàn, cổ đông nội bộ.
- **Công chúng bên ngoài (External Publics):** Khách hàng hiện tại và tiềm năng, giới báo chí – nhà báo, cơ quan quản lý nhà nước/chính phủ, nhà đầu tư, đối tác cung ứng, cộng đồng địa phương và các tổ chức phi chính phủ (NGO).

Theo **Hiệp hội Quan hệ Công chúng Hoa Kỳ (PRSA)** và **Viện Quan hệ Công chúng Vương quốc Anh (CIPR)**, **Quan hệ công chúng (PR)** là *một chức năng quản trị chiến lược giúp thiết lập và duy trì mối quan hệ hai chiều, hiểu biết lẫn nhau và cùng có lợi giữa một tổ chức với các nhóm công chúng mà sự thành công của tổ chức phụ thuộc vào họ*. Nói ngắn gọn như lời nhà nghiên cứu **Fraser P. Seitel (2020)**: PR là nghệ thuật **"Làm điều đúng đắn và kể lại câu chuyện đó một cách trung thực để xây dựng danh tiếng bền vững"**.

## 2. Phân biệt PR với Marketing, Quảng cáo và Tuyên truyền (CLO1)

Một trong những lầm tưởng lớn nhất mà **Rich Leigh (2017)** chỉ ra là đánh đồng PR với việc "mua bài viết khen ngợi" hay "quảng cáo giá rẻ". Bảng đối chiếu dưới đây làm rõ ranh giới học thuật giữa 4 khái niệm:

| Tiêu chí so sánh | Quan hệ công chúng (PR) | Quảng cáo (Advertising) | Marketing | Tuyên truyền (Propaganda) |
| :--- | :--- | :--- | :--- | :--- |
| **Mục tiêu cốt lõi** | Xây dựng **uy tín, niềm tin & danh tiếng** dài hạn với đa dạng công chúng | Thuyết phục mua hàng nhanh bằng thông điệp kiểm soát hoàn toàn | Xác định & thỏa mãn nhu cầu thị trường để tạo **doanh thu & lợi nhuận** | Áp đặt một hệ tư tưởng/quan điểm theo chiều đơn phương |
| **Cơ chế truyền tải** | Chủ yếu là **Truyền thông lan truyền tự nhiên (Earned Media)** qua bên thứ 3 (báo chí, chuyên gia) | **Truyền thông trả phí (Paid Media)** mua vị trí, thời lượng rõ ràng | Phối hợp toàn bộ 4P (Sản phẩm, Giá, Phân phối, Xúc tiến) | Kiểm soát chặt kênh phát ngôn, ít khuyến khích phản biện |
| **Mức độ tin cậy** | **Rất cao** (do nhà báo/bên thứ ba khách quan xác thực) | Thấp hơn (khách hàng biết doanh nghiệp tự bỏ tiền khen mình) | Trung bình đến cao tùy trải nghiệm sản phẩm thực tế | Thấp khi công chúng nhận ra sự một chiều hoặc bóp méo |
| **Kiểm soát nội dung** | Thấp hơn (nhà báo có quyền biên tập độc lập) | **100%** (trả tiền để đăng đúng từng chữ, đúng giờ) | Kiểm soát chiến lược sản phẩm – giá – kênh | Tuyệt đối một chiều |

## 3. Mô hình truyền thông tích hợp PESO trong PR hiện đại

Để định vị vai trò PR trong kỷ nguyên số, chuyên gia **Gini Dietrich** đề xuất **Mô hình PESO** gồm 4 vòng tròn giao thoa:
- **P — Paid Media (Trả phí):** Quảng cáo mạng xã hội, bài viết tài trợ (Advertorial/Native Ads), KOL booking có trả phí.
- **E — Earned Media (Lan truyền tự nhiên — Trái tim của PR):** Bài báo chính thống do nhà báo chủ động đưa tin, phỏng vấn chuyên gia, đánh giá tự nhiên của công chúng.
- **S — Shared Media (Chia sẻ xã hội):** Thảo luận tự nhiên trên cộng đồng Facebook, TikTok, LinkedIn, Threads.
- **O — Owned Media (Kênh tự sở hữu):** Website doanh nghiệp, Newsroom, Blog chuyên môn, bản tin nội bộ, Podcast thương hiệu.

> [!EXAMPLE]
> **Tình huống thực tế 1.1 — Sức mạnh của Earned Media so với Paid Media khi ra mắt sản phẩm công nghệ**
> Khi một công ty xe điện Việt Nam công bố mẫu xe đô thị mới, ngân sách chạy quảng cáo biển bảng và TVC (Paid Media) giúp hàng triệu người biết đến tên xe. Tuy nhiên, yếu tố thực sự thuyết phục người tiêu dùng đặt cọc lại đến từ **PR (Earned Media)**: hàng loạt phóng sự trải nghiệm lái thử khách quan của các nhà báo ô tô uy tín, buổi đối thoại minh bạch với cộng đồng chủ xe và chứng nhận an toàn từ tổ chức kiểm định độc lập.

> [!TIP]
> **Mẹo phân biệt nhanh khi đi thi:** Hãy nhớ câu châm ngôn kinh điển của ngành truyền thông: *"Quảng cáo là thứ bạn trả tiền để nói tốt về mình; PR là thứ bạn phải sống và làm tốt để người khác tự nguyện cầu chúc và nói tốt về bạn."*
> Nguồn: Tham khảo phân biệt PR và Quảng cáo tại [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing) và [Principles of Marketing (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prm_i01_art2',
      moduleId: 'prm_m01',
      itemType: 'ARTICLE',
      title: 'Bài 1.2: Bốn Mô hình PR của Grunig & Hunt, Lợi ích Chiến lược & Vai trò của Lãnh đạo Doanh nghiệp',
      summary: '4 mô hình phát triển PR (Grunig & Hunt), 6 lợi ích chiến lược của PR đối với doanh nghiệp, đo lường Share of Voice và vai trò cầm lái của CEO/Lãnh đạo trong PR.',
      contentText: `# Bài 1.2: Bốn Mô hình PR của Grunig & Hunt, Lợi ích Chiến lược & Vai trò của Lãnh đạo Doanh nghiệp

## 1. Bốn mô hình thực hành PR kinh điển của Grunig & Hunt

Để đánh giá trình độ trưởng thành của hoạt động PR tại một doanh nghiệp, học giới quốc tế sử dụng **4 mô hình của James Grunig & Todd Hunt**:

1. **Mô hình Đại diện báo chí / Tuyên truyền (Press Agentry / Publicity):** Truyền thông **một chiều**, đặt mục tiêu gây chú ý bằng mọi giá, ít quan tâm đến sự thật hoàn toàn (thường thấy trong chiêu trò giải trí).
2. **Mô hình Thông tin công chúng (Public Information):** Truyền thông **một chiều** nhưng tôn trọng tính **chính xác, khách quan** (ví dụ: thông cáo báo chí của cơ quan nhà nước, báo cáo minh bạch tài chính).
3. **Mô hình Hai chiều bất đối xứng (Two-way Asymmetric):** Sử dụng nghiên cứu khảo sát để hiểu tâm lý công chúng nhằm **thuyết phục công chúng thay đổi theo ý doanh nghiệp**, còn doanh nghiệp ít thay đổi chính mình.
4. **Mô hình Hai chiều đối xứng (Two-way Symmetric — Chuẩn mực đạo đức cao nhất):** Đối thoại bình đẳng, lắng nghe thực sự để đạt được **sự thấu hiểu và điều chỉnh từ cả hai phía** giữa doanh nghiệp và cộng đồng (CLO5).

## 2. Sáu lợi ích chiến lược của PR và Đo lường Thị phần Thảo luận (Share of Voice)

Khi được triển khai bài bản theo mô hình hai chiều đối xứng, PR mang lại 6 giá trị hữu hình và vô hình vượt trội:
- **Xây dựng và gia tăng Tài sản danh tiếng (Reputation Equity):** Giúp doanh nghiệp định giá bán cao hơn và thu hút nhân tài tốt hơn.
- **Tạo "lá chắn niềm tin" trước khủng hoảng:** Doanh nghiệp có "tài khoản thiện cảm" (Goodwill Bank) dày dặn luôn được công chúng cho cơ hội giải thích khi gặp sự cố.
- **Tối ưu chi phí truyền thông dài hạn:** Một bài phân tích sâu trên báo chí uy tín có sức lan tỏa và tuổi thọ SEO bền bỉ hơn nhiều lần so với một chiến dịch quảng cáo ngắn hạn.
- **Mở rộng quan hệ đối tác, nhà đầu tư và cơ quan quản lý:** Hỗ trợ huy động vốn, mở rộng thị trường và đồng kiến tạo chính sách ngành.
- **Gắn kết nội bộ (Internal PR):** Truyền cảm hứng sứ mệnh, giảm tỷ lệ nghỉ việc và biến mỗi nhân viên thành một đại sứ thương hiệu tự nhiên.
- **Thúc đẩy trách nhiệm xã hội (CSR/ESG):** Gắn kết mục tiêu kinh doanh với phát triển bền vững của cộng đồng.

Trong quản trị PR, sức mạnh hiện diện của thương hiệu so với đối thủ trên báo chí và mạng xã hội được đo bằng chỉ số **Thị phần Thảo luận (Share of Voice — SOV)**:

$$SOV = \frac{\text{Tổng số lượt đề cập thương hiệu (Brand Mentions)}}{\text{Tổng số lượt đề cập toàn ngành (Thương hiệu + Các đối thủ chính)}} \times 100\%$$

## 3. Vai trò không thể thay thế của Người lãnh đạo doanh nghiệp (CEO) trong PR

Một sai lầm phổ biến là Ban lãnh đạo giao khoán toàn bộ PR cho phòng Truyền thông rồi đứng ngoài cuộc. Trên thực tế, **CEO chính là "Giám đốc PR số 1" (Chief Reputation Officer)** của doanh nghiệp vì 4 lý do:
1. **Định hình văn hóa và tính chính trực:** PR chỉ có thể kể câu chuyện tốt đẹp khi lãnh đạo thực sự cam kết chất lượng sản phẩm và đạo đức kinh doanh từ bên trong.
2. **Xây dựng Thương hiệu Lãnh đạo (Executive Thought Leadership):** Phát ngôn tầm nhìn của CEO tại các diễn đàn kinh tế, hội thảo ngành tạo uy tín cực mạnh cho cổ phiếu và thương hiệu.
3. **Đại diện phát ngôn tối cao trong khủng hoảng nghiêm trọng:** Khi khủng hoảng đe dọa an toàn người tiêu dùng hoặc uy tín sống còn, công chúng luôn muốn nhìn thấy người đứng đầu trực tiếp nhận trách nhiệm.
4. **Cấp quyền và nguồn lực cho bộ phận PR ngồi tại "bàn ra quyết định" (Dominant Coalition):** Giúp bộ phận PR tham mưu phòng ngừa rủi ro ngay từ khâu ra chính sách sản phẩm/giá thay vì chỉ đi "dọn dẹp hậu quả".

> [!EXAMPLE]
> **Ví dụ tính toán 1.2 — Đo lường Thị phần Thảo luận (SOV) sau chiến dịch PR**
> Trong Quý II, công cụ lắng nghe mạng xã hội (Social Listening) ghi nhận ngành sữa hạt tại Việt Nam có tổng cộng $12.000$ lượt đề cập trên báo chí và mạng xã hội, trong đó Thương hiệu A đạt $3.600$ lượt đề cập (tăng gấp đôi so với Quý I nhờ chiến dịch PR minh bạch vùng nguyên liệu và buổi tọa đàm dinh dưỡng).
> - Thị phần thảo luận của Thương hiệu A là:
> $$SOV_A = \frac{3.600}{12.000} \times 100\% = \mathbf{30\%}$$
> Tuy nhiên, nhà quản trị PR cần kiểm tra thêm sắc thái thảo luận (Tích cực vs Tiêu cực) vì $SOV$ cao nhưng toàn thảo luận tiêu cực lại là dấu hiệu khủng hoảng!

> [!WARNING]
> **Cảnh báo lầm tưởng "PR là đánh bóng hay che giấu sự thật" (CLO5):** Như **Rich Leigh (2017)** khẳng định, PR không thể biến một sản phẩm kém chất lượng thành sản phẩm tốt. Mọi nỗ lực dùng PR để che giấu lỗi nghiêm trọng, mua chuộc truyền thông hay tung tin hạ bệ đối thủ đều vi phạm đạo đức nghề nghiệp và sớm muộn sẽ kích hoạt khủng hoảng truyền thông tàn khốc hơn gấp nhiều lần.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prm_i01_video',
      moduleId: 'prm_m01',
      itemType: 'VIDEO',
      title: 'Video Chương 1: Public Relations vs. Advertising vs. Marketing — Phân biệt Cốt lõi',
      summary: 'Video học thuật giải thích trực quan ranh giới giữa PR, Quảng cáo và Marketing cùng vai trò xây dựng niềm tin công chúng.',
      externalUrl: 'https://www.youtube.com/watch?v=coIP5Xa3GmM',
      contentText: '',
      config: {},
      estimatedMinutes: 8,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prm_i01_flashcards',
      moduleId: 'prm_m01',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 1: Nền tảng Quan hệ Công chúng & Mô hình PESO (6 thẻ)',
      summary: 'Ôn nhanh khái niệm PR, Công chúng nội bộ/bên ngoài, PESO, 4 mô hình Grunig & Hunt, SOV và vai trò CEO.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'prm_i01_fc1', front: 'Sự khác biệt cốt lõi giữa PR (Earned Media) và Quảng cáo (Paid Media) là gì?', back: 'Quảng cáo là trả tiền để kiểm soát 100% nội dung và thời điểm đăng nhằm thúc đẩy bán hàng; PR chủ yếu là truyền thông lan truyền tự nhiên qua bên thứ ba (báo chí, chuyên gia) nên có độ tin cậy cao hơn nhưng không kiểm soát 100% cách biên tập.', hint: 'Trả tiền kiểm soát vs Lan truyền tin cậy.' },
          { id: 'prm_i01_fc2', front: 'Bốn chữ cái trong Mô hình truyền thông tích hợp PESO viết tắt của gì?', back: 'Paid Media (Trả phí), Earned Media (Lan truyền tự nhiên — cốt lõi của PR), Shared Media (Chia sẻ trên mạng xã hội), và Owned Media (Kênh tự sở hữu của doanh nghiệp).', hint: 'P – E – S – O.' },
          { id: 'prm_i01_fc3', front: 'Mô hình nào trong 4 mô hình PR của Grunig & Hunt được coi là chuẩn mực đạo đức và hiệu quả bền vững nhất?', back: 'Mô hình Hai chiều đối xứng (Two-way Symmetric): đối thoại bình đẳng, lắng nghe và điều chỉnh từ cả hai phía giữa tổ chức và công chúng để đạt lợi ích hài hòa.', hint: 'Giao tiếp hai chiều, đối xứng và bình đẳng.' },
          { id: 'prm_i01_fc4', front: 'Khái niệm "Công chúng" (Publics) trong PR rộng hơn "Khách hàng" (Customers) ở điểm nào?', back: 'Khách hàng chỉ là người mua/dùng sản phẩm; Công chúng bao gồm mọi nhóm có tương tác với tổ chức: nhân viên, báo chí, chính phủ, nhà đầu tư, đối tác, cộng đồng địa phương và khách hàng.', hint: 'Gồm cả công chúng nội bộ và đa dạng công chúng bên ngoài.' },
          { id: 'prm_i01_fc5', front: 'Công thức tính Thị phần Thảo luận (Share of Voice — SOV) trong PR là gì?', back: 'SOV = (Tổng lượt đề cập thương hiệu / Tổng lượt đề cập toàn ngành gồm thương hiệu và các đối thủ chính) × 100%.', hint: 'Tỷ trọng tiếng nói của thương hiệu trên toàn ngành.' },
          { id: 'prm_i01_fc6', front: 'Vì sao CEO được gọi là "Giám đốc PR số 1" (Chief Reputation Officer) của doanh nghiệp?', back: 'Vì CEO định hình văn hóa chính trực từ bên trong, đại diện tầm nhìn ngành (Thought Leadership), trực tiếp đứng ra chịu trách nhiệm khi có khủng hoảng lớn và trao quyền cho PR tham gia bàn ra quyết định.', hint: 'Danh tiếng bắt nguồn từ người đứng đầu.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prm_i01_quiz',
      moduleId: 'prm_m01',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 1: Khái niệm & Lợi ích của Quan hệ Công chúng (6 câu • 10 phút)',
      summary: 'Kiểm tra hiểu biết về bản chất PR, phân biệt với Quảng cáo/Tuyên truyền, mô hình PESO, Grunig & Hunt và tính SOV.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prm_q01_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1',
            content: 'Trong mô hình truyền thông tích hợp PESO, hoạt động báo chí chính thống tự nguyện đưa tin khách quan về dự án cộng đồng của doanh nghiệp thuộc nhóm kênh nào?',
            options: [
              { id: 'a', text: 'Earned Media (Truyền thông lan truyền tự nhiên)' },
              { id: 'b', text: 'Paid Media (Truyền thông trả phí)' },
              { id: 'c', text: 'Owned Media (Kênh tự sở hữu)' },
              { id: 'd', text: 'Tuyên truyền một chiều bắt buộc' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Bài báo khách quan do nhà báo độc lập lựa chọn đưa tin không trả phí là đại diện tiêu biểu nhất của Earned Media — trái tim của PR.',
          },
          {
            id: 'prm_q01_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1',
            content: 'Trong 4 mô hình PR của James Grunig & Todd Hunt, mô hình nào nhấn mạnh đối thoại hai chiều bình đẳng nhằm tạo sự thấu hiểu và điều chỉnh từ cả doanh nghiệp lẫn công chúng?',
            options: [
              { id: 'a', text: 'Mô hình Hai chiều đối xứng (Two-way Symmetric)' },
              { id: 'b', text: 'Mô hình Đại diện báo chí (Press Agentry)' },
              { id: 'c', text: 'Mô hình Thông tin công chúng một chiều (Public Information)' },
              { id: 'd', text: 'Mô hình Quảng cáo đại chúng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Two-way Symmetric hướng tới sự lắng nghe và điều chỉnh hài hòa từ cả hai phía, được xem là chuẩn mực cao nhất của PR hiện đại.',
          },
          {
            id: 'prm_q01_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1',
            content: 'Tại sao thông điệp xuất hiện qua hoạt động PR (Earned Media) thường có độ tin cậy cao hơn so với Quảng cáo (Paid Media) trong mắt công chúng?',
            options: [
              { id: 'a', text: 'Vì thông tin được xác thực và biên tập khách quan bởi bên thứ ba độc lập (nhà báo, chuyên gia, cộng đồng) chứ không phải doanh nghiệp tự bỏ tiền khen mình' },
              { id: 'b', text: 'Vì PR luôn cho phép doanh nghiệp kiểm soát tuyệt đối 100% từng câu chữ của nhà báo' },
              { id: 'c', text: 'Vì quảng cáo bị pháp luật cấm sử dụng hình ảnh sản phẩm' },
              { id: 'd', text: 'Vì hoạt động PR không bao giờ tốn bất kỳ chi phí nhân sự nào' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Sự bảo chứng độc lập của bên thứ ba (Third-party Endorsement) là nguồn gốc tạo nên độ tin cậy vượt trội của PR so với quảng cáo trả phí.',
          },
          {
            id: 'prm_q01_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1',
            content: 'Vì sao bộ phận PR cần được Ban lãnh đạo cho phép ngồi tại "bàn ra quyết định chiến lược" (Dominant Coalition) thay vì chỉ nhận lệnh làm truyền thông sau khi mọi chính sách đã ban hành?',
            options: [
              { id: 'a', text: 'Để PR tham mưu sớm về phản ứng công chúng và phòng ngừa rủi ro danh tiếng ngay từ lúc hoạch định chính sách, thay vì chỉ đi xử lý khủng hoảng khi sự việc đã xảy ra' },
              { id: 'b', text: 'Để bộ phận PR trực tiếp thay thế phòng Kế toán lập báo cáo thuế' },
              { id: 'c', text: 'Để bộ phận PR có quyền từ chối trả lời mọi câu hỏi của nhà báo' },
              { id: 'd', text: 'Để cắt giảm hoàn toàn ngân sách nghiên cứu và phát triển sản phẩm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tham gia sớm vào quá trình ra quyết định giúp PR đóng vai trò quản trị rủi ro và tư vấn chiến lược chủ động.',
          },
          {
            id: 'prm_q01_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1',
            content: 'Trong tháng 9, hệ thống Social Listening thống kê toàn ngành cà phê chuỗi có 20.000 lượt đề cập, trong đó Thương hiệu X có 5.400 lượt đề cập (85% mang sắc thái tích cực). Thị phần Thảo luận (Share of Voice — SOV) của Thương hiệu X bằng bao nhiêu?',
            options: [
              { id: 'a', text: '27%' },
              { id: 'b', text: '54%' },
              { id: 'c', text: '85%' },
              { id: 'd', text: '20%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'SOV = (5.400 / 20.000) × 100% = 27%.',
          },
          {
            id: 'prm_q01_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1',
            content: 'Một doanh nghiệp thực phẩm bị phát hiện sử dụng phụ gia vượt ngưỡng quy định. Thay vì thu hồi lô hàng, một nhân viên đề xuất thuê hàng loạt tài khoản ảo bình luận khen ngợi và đổ lỗi cho đối thủ chơi xấu. Dưới góc độ đạo đức nghề nghiệp PR (CLO5), đánh giá nào là đúng?',
            options: [
              { id: 'a', text: 'Vi phạm nghiêm trọng đạo đức truyền thông và pháp luật; PR phải tham mưu lãnh đạo thu hồi sản phẩm minh bạch, xin lỗi và khắc phục tận gốc thay vì che giấu sự thật' },
              { id: 'b', text: 'Đây là kỹ thuật PR hiện đại rất hiệu quả theo mô hình Hai chiều đối xứng' },
              { id: 'c', text: 'Chấp nhận được nếu chiến dịch tạo tài khoản ảo giúp giữ nguyên doanh số trong tháng' },
              { id: 'd', text: 'Nên thực hiện nhưng không ghi tên công ty lên hóa đơn thuê dịch vụ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Đạo đức PR đòi hỏi tính trung thực, đặt sự an toàn của công chúng lên trên lợi ích ngắn hạn; che giấu lỗi và tung tin giả sẽ phá hủy hoàn toàn doanh nghiệp.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 2: CHƯƠNG TRÌNH QUAN HỆ CÔNG CHÚNG (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prm_i02_art1',
      moduleId: 'prm_m02',
      itemType: 'ARTICLE',
      title: 'Bài 2.1: Nhận thức Công chúng & Quy trình Lập Chương trình PR (Mô hình RACE & 10 Bước Chuẩn)',
      summary: 'Cơ chế hình thành và thay đổi nhận thức công chúng, mô hình 4 bước RACE kinh điển và triển khai chi tiết quy trình 10 bước xây dựng kế hoạch PR theo CLO3.',
      contentText: `# Bài 2.1: Nhận thức Công chúng & Quy trình Lập Chương trình PR (Mô hình RACE & 10 Bước Chuẩn)

## 1. Bản chất của PR: Quá trình chuyển hóa Nhận thức – Thái độ – Hành vi của Công chúng

Theo **Nguyễn Đình Toàn (2017)**, bản chất của mọi chương trình Quan hệ công chúng là tác động có hệ thống vào **Nhận thức của công chúng (Public Perception)** dựa trên sự thật và bằng chứng thuyết phục. Quá trình chuyển hóa này diễn ra theo chuỗi tâm lý **Nhận thức (Awareness) → Hiểu biết & Thiện cảm (Attitude/Preference) → Hành động ủng hộ (Action/Advocacy)**:
- **Từ Thù địch → Thiện cảm:** Giải tỏa định kiến, hiểu lầm bằng đối thoại minh bạch và hành động chứng minh.
- **Từ Thờ ơ → Quan tâm:** Gắn kết câu chuyện thương hiệu với những vấn đề xã hội mà công chúng đang thực sự quan tâm.
- **Từ Thiếu hiểu biết → Hiểu đúng & Tin tưởng:** Cung cấp dữ liệu khoa học, tiếng nói chuyên gia và trải nghiệm thực tế.

## 2. Mô hình RACE & Quy trình 10 Bước Xây dựng Kế hoạch PR (CLO3)

Trong thực hành quản trị PR quốc tế, khung xương cốt lõi là **Mô hình RACE** của John Marston:
- **R — Research (Nghiên cứu):** Phân tích vấn đề, bối cảnh ngành, nhận thức hiện tại của công chúng.
- **A — Action / Planning (Hoạch định):** Đặt mục tiêu, chọn công chúng mục tiêu, xây dựng thông điệp, chiến lược và ngân sách.
- **C — Communication (Thực thi truyền thông):** Triển khai các chiến thuật đa kênh (báo chí, sự kiện, mạng xã hội, nội bộ).
- **E — Evaluation (Đánh giá):** Đo lường kết quả thực tế so với mục tiêu ban đầu và rút kinh nghiệm.

Cụ thể hóa mô hình RACE theo chuẩn đầu ra **CLO3** của học phần **075414**, một bản **Kế hoạch PR chuyên nghiệp** gồm **10 bước liên hoàn**:
1. **Đặt vấn đề & Phân tích tình huống (Situation Analysis):** Xác định cơ hội hoặc vấn đề danh tiếng đang đối mặt (dùng công cụ SWOT, PESTEL, Social Listening).
2. **Xác định mục tiêu truyền thông (Objectives — Chuẩn SMART):** Phân biệt rõ mục tiêu *Nhận thức* (Informational), *Thái độ* (Attitudinal) và *Hành vi* (Behavioral).
3. **Xác định công chúng mục tiêu (Target Publics):** Chia nhỏ công chúng thành nhóm *Chính (Primary)*, *Phụ (Secondary)* và *Người gây ảnh hưởng (Influencers/Gatekeepers)* kèm chân dung tâm lý – thói quen đọc tin.
4. **Xây dựng thông điệp chủ đạo (Key Messages):** Xác định 1 thông điệp lõi và 3 luận điểm hỗ trợ có bằng chứng.
5. **Xác định chiến lược PR (Strategy):** Con đường tổng thể để đạt mục tiêu (ví dụ: *Chiến lược Giáo dục thị trường qua chuyên gia* hay *Chiến lược Đồng kiến tạo cùng cộng đồng*).
6. **Lựa chọn chiến thuật & Kênh truyền thông (Tactics & Channels):** Các hoạt động cụ thể hóa chiến lược (họp báo, sự kiện trải nghiệm, bài chuyên sâu, podcast, tài trợ).
7. **Lập tiến độ thời gian thực hiện (Timeline / Gantt Chart):** Lịch trình chi tiết trước – trong – sau chiến dịch gắn với các mốc sự kiện xã hội.
8. **Dự toán ngân sách & Phân bổ nguồn lực (Budget & Resources):** Dự trù chi phí sản xuất nội dung, thuê địa điểm, đối tác truyền thông, nhân sự và quỹ dự phòng rủi ro 10%–15%.
9. **Dự phòng rủi ro truyền thông (Risk & Crisis Contingency):** Liệt kê trước 3–5 kịch bản phản ứng trái chiều có thể xảy ra cùng phương án Q&A ứng phó.
10. **Thiết lập khung đánh giá hiệu quả (Evaluation & KPIs):** Xác định trước các chỉ số Outputs – Outtakes – Outcomes theo chuẩn AMEC ngay từ lúc lập kế hoạch.

> [!EXAMPLE]
> **Tình huống thực tế 2.1 — Phân biệt rõ "Chiến lược" (Strategy) và "Chiến thuật" (Tactics) trong kế hoạch PR**
> Nhiều sinh viên viết nhầm chiến thuật thành chiến lược. Xét chiến dịch ra mắt ứng dụng tiết kiệm xanh cho sinh viên:
> - **Mục tiêu (Objective):** Đạt 50.000 lượt tải ứng dụng và nâng nhận thức tích cực về lối sống xanh lên 75% trong nhóm sinh viên TP.HCM sau 3 tháng.
> - **Chiến lược (Strategy — "Làm thế nào ở tầm vĩ mô"):** Biến sinh viên từ người nghe thụ động thành người đồng hành lan tỏa lối sống xanh thông qua thử thách thực tế tại khuôn viên đại học.
> - **Chiến thuật (Tactics — "Công cụ cụ thể"):** Tổ chức chuỗi Talkshow tại 10 trường đại học, phát hành Thông cáo báo chí gửi 15 đầu báo giáo dục – công nghệ, tổ chức thử thách #7NgaySongXanh trên TikTok và tặng cây xanh đổi điểm.

> [!TIP]
> **Mẹo nhớ tỷ lệ phân bổ thời gian lập kế hoạch PR:** Đừng nhảy ngay vào việc nghĩ ý tưởng sự kiện hay viết bài! Hãy dành ít nhất **30% thời gian cho bước Nghiên cứu (Research)** để hiểu đúng "nỗi đau nhận thức" của công chúng — nghiên cứu sai sẽ dẫn đến chiến dịch tốn tiền nhưng lệch tông.
> Nguồn: Tham khảo quy trình hoạch định truyền thông chiến lược tại [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing) và [Business Communication for Success (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prm_i02_art2',
      moduleId: 'prm_m02',
      itemType: 'ARTICLE',
      title: 'Bài 2.2: Các Kênh Thông tin PR Chủ lực — Báo chí, Sự kiện, Tài liệu PR & Truyền thông Nội bộ',
      summary: 'Hệ thống công cụ và kênh thông tin PR đối ngoại (báo chí, sự kiện, Press Kit, mạng xã hội) và PR đối nội, kèm nguyên tắc lựa chọn kênh tối ưu ngân sách.',
      contentText: `# Bài 2.2: Các Kênh Thông tin PR Chủ lực — Báo chí, Sự kiện, Tài liệu PR & Truyền thông Nội bộ

## 1. Ba nhóm kênh thông tin cốt lõi của một chương trình PR

Để đưa thông điệp chạm đúng công chúng mục tiêu với hiệu suất tối ưu, chuyên viên PR phối hợp nhịp nhàng **3 nhóm kênh truyền thông** chủ lực:

### a) Phương tiện truyền thông đại chúng (Mass Media & Digital Media)
Bao gồm báo in, báo điện tử chính thống (*VnExpress, Tuổi Trẻ, Thanh Niên, CafeF...*), truyền hình, phát thanh và hệ sinh thái mạng xã hội (Facebook, YouTube, TikTok, LinkedIn). Ba hoạt động cốt lõi trên kênh này là:
- **Thông cáo báo chí (Press Release):** Văn bản chính thức cung cấp tin tức có giá trị thời sự cho nhà báo theo cấu trúc Kim tự tháp ngược.
- **Họp báo (Press Conference) & Media Tour:** Tạo không gian đối thoại trực tiếp giữa lãnh đạo/chuyên gia với giới phóng viên khi có sự kiện tầm cỡ.
- **Bài viết chuyên môn (Thought Leadership / Op-Ed) & Phỏng vấn độc quyền:** Định vị lãnh đạo doanh nghiệp như chuyên gia đầu ngành.

### b) Sự kiện & Hoạt động tương tác trực tiếp (Events & Activations)
Bao gồm lễ ra mắt sản phẩm, hội thảo khoa học/chuyên ngành (*Seminar/Workshop*), triển lãm, ngày hội khách hàng, ngày hội cộng đồng và chương trình tài trợ. Sự kiện tạo ra **trải nghiệm đa giác quan (Experiential PR)** mà bài viết đơn thuần không thể thay thế.

### c) Tài liệu Quan hệ Công chúng (PR Collateral & Owned Media)
- **Bộ tài liệu báo chí (Press Kit / Media Kit):** Gồm hồ sơ năng lực doanh nghiệp (*Fact Sheet*), tiểu sử lãnh đạo (*Executive Bio*), bộ câu hỏi thường gặp (*FAQ*), hình ảnh độ phân giải cao và thông cáo báo chí.
- **Báo cáo thường niên & Báo cáo phát triển bền vững (Annual & ESG Report):** Công cụ xây dựng niềm tin hàng đầu với cổ đông, ngân hàng và nhà đầu tư quốc tế.
- **Bản tin nội bộ, Intranet & Podcast doanh nghiệp:** Kênh huyết mạch của **PR Đối nội (Internal PR)** giúp gắn kết nhân viên và lan tỏa văn hóa doanh nghiệp.

## 2. Nguyên tắc lựa chọn kênh PR & Tính toán Hiệu quả Tiếp cận Chi phí (CPR / CPM)

Không phải kênh nào nổi tiếng nhất cũng là kênh tốt nhất. Kênh PR phải được chọn theo **3 tiêu chí**: *(1) Độ khớp với thói quen tiêu thụ tin tức của công chúng mục tiêu*, *(2) Độ uy tín của kênh đối với chủ đề truyền thông*, và *(3) Chi phí trên mỗi 1.000 lượt tiếp cận chất lượng (Cost Per Mille — CPM)*:

$$CPM_{PR} = \frac{\text{Tổng chi phí triển khai kênh PR}}{\text{Tổng lượt tiếp cận thực tế (Unique Reach)}} \times 1.000$$

> [!EXAMPLE]
> **Ví dụ tính toán 2.2 — So sánh hiệu quả chi phí tiếp cận giữa 2 kênh PR**
> Một doanh nghiệp giáo dục có ngân sách 120 triệu VNĐ cân nhắc 2 phương án PR:
> - **Phương án A (Chuỗi hội thảo trực tiếp + Livestream):** Chi phí 120 triệu, thu hút 400 người tham dự trực tiếp và 79.600 lượt xem livestream chất lượng (tổng $80.000$ lượt tiếp cận).
>   $$CPM_A = \frac{120.000.000}{80.000} \times 1.000 = \mathbf{1.500.000\text{ VNĐ / 1.000 lượt tiếp cận}}$$
> - **Phương án B (Chiến dịch báo chí kết hợp Infographic số hóa):** Chi phí 90 triệu, đạt $300.000$ lượt đọc bài chất lượng trên 12 báo điện tử uy tín.
>   $$CPM_B = \frac{90.000.000}{300.000} \times 1.000 = \mathbf{300.000\text{ VNĐ / 1.000 lượt tiếp cận}}$$
> **Kết luận chiến lược:** Phương án B tối ưu hơn hẳn về độ phủ nhận thức (*Awareness*), trong khi Phương án A vượt trội về chiều sâu tương tác và chuyển đổi niềm tin (*Engagement/Action*). Kế hoạch PR khôn ngoan sẽ kết hợp cả hai theo từng giai đoạn phễu!

> [!WARNING]
> **Cảnh báo bỏ quên Truyền thông Nội bộ (Internal PR):** Rất nhiều doanh nghiệp tổ chức chiến dịch PR đối ngoại rầm rộ nhưng chính nhân viên lại đọc tin mới của công ty qua... báo chí! Quy tắc vàng: **Công chúng nội bộ luôn phải được biết thông tin quan trọng trước hoặc chậm nhất là đồng thời với công chúng bên ngoài.**`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prm_i02_video',
      moduleId: 'prm_m02',
      itemType: 'VIDEO',
      title: 'Video Chương 2: How to Write a Public Relations Plan — Quy trình Lập Kế hoạch PR Chuyên nghiệp',
      summary: 'Video hướng dẫn từng bước xây dựng một bản kế hoạch PR hoàn chỉnh từ nghiên cứu, mục tiêu, công chúng đến chiến thuật và đánh giá.',
      externalUrl: 'https://www.youtube.com/watch?v=SuYpBVD4YXE',
      contentText: '',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prm_i02_flashcards',
      moduleId: 'prm_m02',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 2: Chương trình PR, Mô hình RACE & Kênh Thông tin (6 thẻ)',
      summary: 'Ôn nhanh mô hình RACE, phân biệt Chiến lược vs Chiến thuật, 3 nhóm công chúng mục tiêu, Press Kit và PR nội bộ.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'prm_i02_fc1', front: 'Bốn chữ cái trong mô hình lập kế hoạch PR kinh điển RACE là gì?', back: 'Research (Nghiên cứu) → Action/Planning (Hoạch định) → Communication (Thực thi truyền thông) → Evaluation (Đánh giá).', hint: 'R – A – C – E.' },
          { id: 'prm_i02_fc2', front: 'Phân biệt Chiến lược PR (Strategy) và Chiến thuật PR (Tactics)?', back: 'Chiến lược là định hướng tổng thể trả lời "Làm thế nào để đạt mục tiêu"; Chiến thuật là các hoạt động/công cụ cụ thể (họp báo, thông cáo, talkshow, hashtag) để hiện thực hóa chiến lược đó.', hint: 'Con đường vĩ mô vs Công cụ thực thi cụ thể.' },
          { id: 'prm_i02_fc3', front: 'Bộ tài liệu báo chí (Press Kit / Media Kit) tiêu chuẩn gồm những thành phần nào?', back: 'Thông cáo báo chí, Hồ sơ doanh nghiệp (Fact Sheet), Tiểu sử lãnh đạo/người phát ngôn (Bio), Bộ câu hỏi thường gặp (FAQ) và hình ảnh/logo chất lượng cao.', hint: 'Hồ sơ sẵn sàng để nhà báo tác nghiệp nhanh.' },
          { id: 'prm_i02_fc4', front: 'Ba nhóm mục tiêu truyền thông trong bước lập kế hoạch PR là gì?', back: '1) Mục tiêu Nhận thức (Informational — biết/hiểu), 2) Mục tiêu Thái độ (Attitudinal — thích/tin tưởng), và 3) Mục tiêu Hành vi (Behavioral — tham dự, ủng hộ, chuyển đổi).', hint: 'Nhận thức → Thái độ → Hành vi.' },
          { id: 'prm_i02_fc5', front: 'Quy tắc vàng về thứ tự thời điểm truyền thông giữa PR Nội bộ và PR Đối ngoại?', back: 'Nhân viên (công chúng nội bộ) luôn phải được thông báo các tin tức quan trọng của tổ chức TRƯỚC hoặc chậm nhất là đồng thời với công chúng bên ngoài.', hint: 'Đừng để nhân viên biết tin công ty qua báo chí.' },
          { id: 'prm_i02_fc6', front: 'Công thức tính chi phí trên 1.000 lượt tiếp cận thực tế (CPM) của một kênh PR?', back: 'CPM_PR = (Tổng chi phí triển khai kênh PR / Tổng lượt tiếp cận thực tế Unique Reach) × 1.000.', hint: 'Chi phí chia lượt tiếp cận rồi nhân 1.000.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prm_i02_quiz',
      moduleId: 'prm_m02',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 2: Chương trình Quan hệ Công chúng (6 câu • 10 phút)',
      summary: 'Kiểm tra hiểu biết về mô hình RACE, quy trình 10 bước lập kế hoạch PR, phân biệt chiến lược/chiến thuật và tính CPM.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prm_q02_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2',
            content: 'Trong mô hình lập kế hoạch PR kinh điển RACE, chữ cái đầu tiên "R" đại diện cho giai đoạn nào?',
            options: [
              { id: 'a', text: 'Research — Nghiên cứu bối cảnh, vấn đề và nhận thức hiện tại của công chúng' },
              { id: 'b', text: 'Revenue — Thu tiền tài trợ ngay lập tức' },
              { id: 'c', text: 'Release — Phát hành thông cáo báo chí trước khi tìm hiểu công chúng' },
              { id: 'd', text: 'Repeat — Lặp lại chiến dịch năm ngoái không cần thay đổi' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Mọi chương trình PR bài bản đều bắt đầu từ Research (Nghiên cứu) để xác định đúng vấn đề và nhu cầu thông tin của công chúng.',
          },
          {
            id: 'prm_q02_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2',
            content: 'Tài liệu nào sau đây cung cấp thông tin nền tảng súc tích về lịch sử, quy mô, số liệu nổi bật của doanh nghiệp và thường nằm trong bộ Press Kit gửi nhà báo?',
            options: [
              { id: 'a', text: 'Hồ sơ sự kiện / Tờ thông tin doanh nghiệp (Fact Sheet)' },
              { id: 'b', text: 'Hợp đồng lao động cá nhân của nhân viên thời vụ' },
              { id: 'c', text: 'Sổ chấm công nội bộ hàng ngày' },
              { id: 'd', text: 'Phiếu xuất kho nguyên vật liệu' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Fact Sheet là tài liệu tóm tắt số liệu chuẩn xác nhất giúp phóng viên tra cứu nhanh khi viết bài về doanh nghiệp.',
          },
          {
            id: 'prm_q02_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2',
            content: 'Trong một kế hoạch PR, phát biểu nào sau đây là một CHIẾN THUẬT (Tactic) chứ KHÔNG phải Chiến lược (Strategy)?',
            options: [
              { id: 'a', text: 'Tổ chức buổi Talkshow ra mắt sách tại Đường Sách TP.HCM vào sáng Chủ nhật và gửi Thông cáo báo chí đến 15 tờ báo' },
              { id: 'b', text: 'Xây dựng hình ảnh doanh nghiệp tiên phong về giáo dục bền vững thông qua tiếng nói của các nhà khoa học độc lập' },
              { id: 'c', text: 'Chuyển hóa nhận thức công chúng từ nghi ngờ sang tin tưởng bằng sự minh bạch dữ liệu sản xuất' },
              { id: 'd', text: 'Tăng cường đối thoại hai chiều với cộng đồng địa phương xung quanh nhà máy' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tổ chức Talkshow cụ thể và gửi Thông cáo báo chí là các công cụ/hành động cụ thể (Tactics), còn ba phương án kia là định hướng tổng thể (Strategies).',
          },
          {
            id: 'prm_q02_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2',
            content: 'Tại sao việc dự phòng một khoản ngân sách 10%–15% (Contingency Fund) và kịch bản Q&A rủi ro là yêu cầu quan trọng trong quy trình 10 bước lập kế hoạch PR?',
            options: [
              { id: 'a', text: 'Để ứng phó linh hoạt với biến động chi phí, thời tiết sự kiện hoặc các phản ứng trái chiều bất ngờ từ dư luận mà không làm đổ vỡ tiến độ chiến dịch' },
              { id: 'b', text: 'Để tăng tổng ngân sách lên mức tối đa nhằm tiêu hết tiền của công ty' },
              { id: 'c', text: 'Để không cần phải thực hiện bước Đánh giá hiệu quả (Evaluation) ở cuối chiến dịch' },
              { id: 'd', text: 'Vì pháp luật bắt buộc mọi chiến dịch PR phải có chi phí phát sinh đúng 15%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Hoạt động PR tương tác trực tiếp với dư luận và nhiều bên thứ ba nên dự phòng ngân sách và kịch bản rủi ro giúp chiến dịch vận hành an toàn.',
          },
          {
            id: 'prm_q02_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2',
            content: 'Một chiến dịch PR báo chí điện tử có tổng chi phí 150.000.000 VNĐ và đạt 500.000 lượt tiếp cận thực tế (Unique Reach). Chỉ số chi phí trên 1.000 lượt tiếp cận (CPM) của chiến dịch này là bao nhiêu?',
            options: [
              { id: 'a', text: '300.000 VNĐ' },
              { id: 'b', text: '150.000 VNĐ' },
              { id: 'c', text: '500.000 VNĐ' },
              { id: 'd', text: '30.000 VNĐ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'CPM = (150.000.000 / 500.000) × 1.000 = 300.000 VNĐ cho mỗi 1.000 lượt tiếp cận.',
          },
          {
            id: 'prm_q02_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2',
            content: 'Ban giám đốc chuẩn bị công bố thương vụ sáp nhập (M&A) với một tập đoàn nước ngoài vào sáng thứ Hai. Theo nguyên tắc hoạch định PR chuẩn mực, lịch trình truyền thông nào là đúng nhất?',
            options: [
              { id: 'a', text: 'Tổ chức họp toàn thể/gửi thư trực tiếp của CEO thông báo minh bạch cho toàn bộ nhân viên (PR nội bộ) ngay trước hoặc đồng thời với thời điểm phát Thông cáo báo chí ra bên ngoài' },
              { id: 'b', text: 'Phát Thông cáo báo chí vào sáng thứ Hai và chờ đến thứ Sáu mới thông báo cho nhân viên' },
              { id: 'c', text: 'Giữ bí mật hoàn toàn với nhân viên để họ tự đọc tin trên báo điện tử' },
              { id: 'd', text: 'Chỉ thông báo cho khách hàng VIP và không cần gửi thông tin cho báo chí hay nhân viên' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Công chúng nội bộ phải được thông tin kịp thời và tôn trọng để tránh tin đồn hoang mang, rò rỉ thông tin sai lệch và giữ vững niềm tin tổ chức.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 3: XÂY DỰNG THÔNG ĐIỆP TRUYỀN THÔNG (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prm_i03_art1',
      moduleId: 'prm_m03',
      itemType: 'ARTICLE',
      title: 'Bài 3.1: Bản chất, Nguồn gốc Thông điệp & Mô hình Ngôi nhà Thông điệp (Message House)',
      summary: 'Khái niệm thông điệp truyền thông, 4 nguồn gốc hình thành thông điệp, cấu trúc Message House chuẩn quốc tế và nguyên tắc nhất quán đa kênh (CLO2).',
      contentText: `# Bài 3.1: Bản chất, Nguồn gốc Thông điệp & Mô hình Ngôi nhà Thông điệp (Message House)

## 1. Khái niệm và nguồn gốc của Thông điệp truyền thông (CLO2)

**Thông điệp truyền thông (Key Message)** là ý tưởng cốt lõi, súc tích và có định hướng chiến lược mà tổ chức muốn công chúng mục tiêu **nghe thấy, hiểu đúng, ghi nhớ lâu và hành động theo** sau mỗi lần tiếp xúc truyền thông. Thông điệp KHÔNG phải là một khẩu hiệu quảng cáo sáo rỗng; trong PR, thông điệp phải bắt nguồn từ sự giao thoa của **4 nguồn gốc nền tảng**:
1. **Bản sắc, tầm nhìn và giá trị cốt lõi của tổ chức:** Điều thương hiệu thực sự đại diện và kiên định theo đuổi.
2. **Sự thật ngầm hiểu của công chúng (Public Insight):** Nỗi lo, khát khao, rào cản nhận thức hoặc vấn đề xã hội mà công chúng đang quan tâm nhất.
3. **Giá trị khác biệt có thể kiểm chứng (Proof Points):** Bằng chứng khoa học, con số thực tế, chứng nhận độc lập hoặc câu chuyện người thật việc thật.
4. **Bối cảnh thời cuộc & Xu hướng văn hóa – xã hội:** Bắt nhịp dòng chảy thời sự (kinh tế xanh, chuyển đổi số, an toàn thực phẩm, sức khỏe tinh thần) để thông điệp mang tính thời sự cao.

## 2. Cấu trúc "Ngôi nhà Thông điệp" (Message House) chuẩn quốc tế

Để toàn bộ lãnh đạo, người phát ngôn, nhân viên PR và đại lý truyền thông đều nói cùng một tiếng nói nhất quán nhưng không khô khan, các tập đoàn toàn cầu sử dụng mô hình **Message House** gồm 3 tầng:

- **Mái nhà — Thông điệp Ô dù (Umbrella Message / Core Statement):** 1 câu ngắn gọn duy nhất (tối đa 15–20 từ) tóm gọn giá trị trung tâm muốn khắc sâu vào tâm trí công chúng.
- **Ba Trụ cột — Thông điệp Bổ trợ (3 Supporting Pillars):** Ba luận điểm chính lý giải *Vì sao công chúng nên tin vào Thông điệp Ô dù?* (thường phân chia theo lợi ích lý tính, lợi ích cảm xúc/xã hội và cam kết tương lai).
- **Nền móng — Bằng chứng Xác thực (Proof Points & Stories):** Số liệu thống kê, kết quả kiểm định, trích dẫn chuyên gia và câu chuyện thực tế chống đỡ cho từng trụ cột. **Không có nền móng bằng chứng, ngôi nhà thông điệp sẽ sụp đổ ngay khi gặp phản biện của báo chí!**

## 3. Nguyên tắc điều chỉnh Giọng điệu Thương hiệu (Tone of Voice) theo từng nhóm Công chúng

Cùng một *Message House*, chuyên viên PR cần biết tinh chỉnh **Giọng điệu (Tone of Voice)** cho phù hợp với đặc trưng tâm lý của từng kênh và từng nhóm công chúng mà vẫn bảo toàn tính nhất quán chiến lược:
- **Với Báo chí chính thống & Cơ quan quản lý:** Giọng điệu khách quan, chuẩn mực, giàu số liệu dẫn chứng, hạn chế tối đa tính từ cảm thán hoặc từ ngữ tiếp thị sáo rỗng.
- **Với Khách hàng trẻ & Mạng xã hội (TikTok, Facebook, Threads):** Giọng điệu gần gũi, chân thành, có nhịp điệu ngắn gọn và giàu hình ảnh trực quan để dễ lan tỏa tự nhiên.
- **Với Cổ đông, Nhà đầu tư & Đối tác B2B:** Giọng điệu chuyên nghiệp, định hướng tương lai, tập trung vào tính bền vững, năng lực quản trị rủi ro và giá trị tạo ra dài hạn.

> [!EXAMPLE]
> **Tình huống thực tế 3.1 — Thiết kế Message House cho chiến dịch "Bao bì 100% Tái chế" của doanh nghiệp đồ uống**
> - **Mái nhà (Thông điệp Ô dù):** *"Mỗi chai nước bạn chọn hôm nay góp phần trả lại đại dương xanh cho thế hệ mai sau."*
> - **Trụ cột 1 (Minh bạch công nghệ):** 100% vỏ chai sản xuất từ nhựa tái sinh đạt chuẩn an toàn thực phẩm quốc tế. *(Bằng chứng: Chứng nhận kiểm định độc lập và cắt giảm 1.200 tấn nhựa nguyên sinh/năm).*
> - **Trụ cột 2 (Tiện lợi cho cộng đồng):** Hệ thống 200 máy thu gom tự động tại siêu thị và trường đại học giúp ai cũng dễ dàng tham gia. *(Bằng chứng: Hơn 350.000 vỏ chai được thu hồi ngay tháng đầu tiên).*
> - **Trụ cột 3 (Cam kết dài hạn):** Tái đầu tư 100% giá trị thu hồi vào quỹ giáo dục môi trường cho học sinh tiểu học. *(Bằng chứng: Báo cáo kiểm toán quỹ công khai hàng quý trên website).*

> [!TIP]
> **Nguyên tắc "Bánh kẹp 3 câu" (Rule of Three):** Bộ não con người ghi nhớ hiệu quả nhất các cấu trúc gồm **3 ý chính**. Khi xây dựng thông điệp cho người phát ngôn trả lời phỏng vấn báo chí, tuyệt đối không nhồi nhét 7–8 luận điểm dàn trải mà hãy cô đọng thành đúng 3 trụ cột sắc bén.
> Nguồn: Tham khảo kỹ thuật thiết kế thông điệp truyền thông tại [Business Communication for Success (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prm_i03_art2',
      moduleId: 'prm_m03',
      itemType: 'ARTICLE',
      title: 'Bài 3.2: Yêu cầu, Kỹ thuật Trình bày (Framing & Storytelling) & 5 Bước Xây dựng Thông điệp Hiệu quả',
      summary: '5 tiêu chuẩn vàng của thông điệp PR (SUCCESs), kỹ thuật đóng khung nhận thức (Framing), kể chuyện thương hiệu và quy trình 5 bước kiểm thử thông điệp.',
      contentText: `# Bài 3.2: Yêu cầu, Kỹ thuật Trình bày (Framing & Storytelling) & 5 Bước Xây dựng Thông điệp Hiệu quả

## 1. Sáu yêu cầu cốt lõi của một thông điệp PR có sức sống (Mô hình SUCCESs)

Theo hai nhà nghiên cứu **Chip & Dan Heath**, một thông điệp truyền thông muốn vượt qua "bão thông tin" và bám chặt trong trí nhớ công chúng phải đáp ứng 6 tiêu chuẩn **SUCCESs**:
1. **Simple (Đơn giản, súc tích):** Gọt bỏ thuật ngữ chuyên ngành rườm rà; một câu nói đủ ngắn để có thể đọc trong 1 hơi thở (8–12 giây cho *Soundbite* truyền hình).
2. **Unexpected (Bất ngờ, phá vỡ lối mòn):** Mở đầu bằng một sự thật đáng suy ngẫm hoặc góc nhìn mới để thu hút sự chú ý ngay từ 3 giây đầu.
3. **Concrete (Cụ thể, trực quan):** Thay vì nói *"chúng tôi tiết kiệm rất nhiều nước"*, hãy nói *"lượng nước tiết kiệm mỗi năm đủ đổ đầy 40 bể bơi tiêu chuẩn Olympic"*.
4. **Credible (Đáng tin cậy):** Có số liệu kiểm chứng, nguồn trích dẫn độc lập và không phóng đại (*No Greenwashing / No Hype*).
5. **Emotional (Chạm tới cảm xúc):** Chuyển từ con số lạnh lùng sang câu chuyện con người cụ thể (hiệu ứng *"Một người cụ thể gây xúc động hơn thống kê một triệu người"*).
6. **Stories (Kể chuyện — Storytelling):** Lồng ghép thông điệp vào cấu trúc câu chuyện có bối cảnh – xung đột – giải pháp – bài học nhân văn.

## 2. Kỹ thuật Đóng khung Nhận thức (Framing) và 5 Bước Xây dựng Thông điệp Hiệu quả

**Framing (Đóng khung thông điệp)** là nghệ thuật lựa chọn góc tiếp cận và ngôn từ phù hợp với hệ giá trị của từng nhóm công chúng mà vẫn giữ nguyên sự thật. Cùng một dự án xây dựng nhà máy tự động hóa:
- Với **Nhà đầu tư:** Đóng khung theo góc độ *tăng năng suất 35% và tối ưu biên lợi nhuận dài hạn*.
- Với **Nhân viên & Công đoàn:** Đóng khung theo góc độ *giảm lao động nặng nhọc độc hại và đào tạo nâng cao tay nghề vận hành công nghệ cao*.
- Với **Cộng đồng địa phương & Chính phủ:** Đóng khung theo góc độ *giảm phát thải khí nhà kính và đóng góp ngân sách địa phương*.

### Quy trình 5 bước xây dựng và kiểm thử thông điệp truyền thông (CLO2)
1. **Bước 1 — Nghiên cứu công chúng & Phân tích khoảng trống nhận thức:** Công chúng đang nghĩ gì về ta và ta muốn họ nghĩ gì?
2. **Bước 2 — Soạn thảo Ngôi nhà Thông điệp (Message House):** Viết Thông điệp Ô dù, 3 Trụ cột và Bằng chứng xác thực.
3. **Bước 3 — Tùy biến ngôn ngữ theo từng nhóm công chúng & kênh (Tailoring & Framing):** Chuyển thể thành *Soundbite* (truyền hình/TikTok), *Lead Paragraph* (báo chí) và *Talking Points* (người phát ngôn).
4. **Bước 4 — Kiểm thử thông điệp trước khi công bố (Message Testing):** Thử nghiệm trên nhóm nhỏ đại diện công chúng (*Focus Group* hoặc *A/B Testing*) và đo **Tỷ lệ Hiểu đúng & Ghi nhớ Thông điệp (Message Pull-through Rate)**:

$$MPR = \frac{\text{Số bài báo / phản hồi công chúng nhắc đúng thông điệp cốt lõi}}{\text{Tổng số bài báo / phản hồi thu thập được}} \times 100\%$$

5. **Bước 5 — Chuẩn hóa Sổ tay Thông điệp (Messaging Playbook) & Cập nhật định kỳ:** Phổ biến đồng bộ cho toàn bộ đội ngũ và điều chỉnh khi bối cảnh thị trường thay đổi.

> [!EXAMPLE]
> **Ví dụ thực tế 3.2 — Sức mạnh của Framing và Thông điệp cụ thể (Concrete)**
> Một bệnh viện tư nhân muốn truyền thông về hệ thống đặt lịch khám trực tuyến mới. Thông điệp ban đầu viết rất khô khan: *"Bệnh viện áp dụng hệ thống quản trị số hóa tối ưu quy trình tiếp đón"*. Sau khi biên tập lại theo chuẩn SUCCESs: *"Đặt lịch 30 giây tại nhà — Giảm 45 phút chờ đợi mệt mỏi cho người thân của bạn."* Kết quả: tỷ lệ đăng ký khám qua ứng dụng tăng gấp 3,2 lần chỉ sau 1 tháng và $MPR$ trên báo chí đạt 84%.

> [!WARNING]
> **Cảnh báo bẫy "Tẩy xanh" (Greenwashing) và Thổi phồng thông điệp (CLO5):** Đừng bao giờ xây dựng thông điệp PR bóng bẩy vượt xa sự thật sản phẩm (ví dụ tuyên bố *"100% thân thiện môi trường"* khi chỉ thay đổi 5% bao bì). Công chúng số và báo chí điều tra sẽ kiểm chứng rất nhanh; sự mất uy tín từ *Greenwashing* gây thiệt hại lâu dài gấp nhiều lần lợi ích truyền thông tức thời.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prm_i03_video',
      moduleId: 'prm_m03',
      itemType: 'VIDEO',
      title: 'Video Chương 3: How to Create a Messaging Framework — Xây dựng Khung Thông điệp Truyền thông',
      summary: 'Video hướng dẫn thực tế cách xây dựng khung thông điệp (Messaging Framework), xác định điểm khác biệt và tùy biến cho từng nhóm công chúng.',
      externalUrl: 'https://www.youtube.com/watch?v=E7QHEt7R2U4',
      contentText: '',
      config: {},
      estimatedMinutes: 9,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prm_i03_flashcards',
      moduleId: 'prm_m03',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 3: Xây dựng Thông điệp Truyền thông (6 thẻ)',
      summary: 'Ôn tập Message House, mô hình SUCCESs, kỹ thuật Framing, Soundbite, MPR và bẫy Greenwashing.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'prm_i03_fc1', front: 'Ba tầng cấu trúc của Mô hình Ngôi nhà Thông điệp (Message House) là gì?', back: '1) Mái nhà: 1 Thông điệp Ô dù cốt lõi (15–20 từ), 2) Ba Trụ cột: 3 luận điểm bổ trợ chính, 3) Nền móng: Bằng chứng xác thực (số liệu, chứng nhận, câu chuyện thực tế).', hint: 'Mái nhà – 3 Trụ cột – Nền móng bằng chứng.' },
          { id: 'prm_i03_fc2', front: 'Kỹ thuật Đóng khung Thông điệp (Framing) trong PR nghĩa là gì?', back: 'Là việc lựa chọn góc tiếp cận và ngôn từ phù hợp với mối quan tâm/hệ giá trị của từng nhóm công chúng khác nhau (nhà đầu tư, nhân viên, cộng đồng) mà vẫn giữ nguyên sự thật cốt lõi.', hint: 'Cùng một sự thật nhưng kể theo góc nhìn mà từng nhóm công chúng quan tâm.' },
          { id: 'prm_i03_fc3', front: 'Tiêu chuẩn SUCCESs của thông điệp dễ nhớ bao gồm 6 yếu tố nào?', back: 'Simple (Đơn giản), Unexpected (Bất ngờ), Concrete (Cụ thể), Credible (Đáng tin cậy), Emotional (Cảm xúc) và Stories (Kể chuyện).', hint: '6 chữ cái S–U–C–C–E–S.' },
          { id: 'prm_i03_fc4', front: 'Soundbite trong truyền thông báo chí và truyền hình là gì?', back: 'Là câu phát biểu ngắn gọn, sắc bén, giàu hình ảnh (dài khoảng 8–12 giây) gói trọn thông điệp chính để phóng viên dễ dàng trích dẫn nguyên văn trên bản tin.', hint: 'Câu trích dẫn "đắt giá" ngắn 8–12 giây.' },
          { id: 'prm_i03_fc5', front: 'Chỉ số Message Pull-through Rate (MPR) đo lường điều gì?', back: 'Đo tỷ lệ phần trăm số bài báo hoặc phản hồi công chúng thực sự truyền tải đúng thông điệp cốt lõi mà doanh nghiệp muốn gửi gắm.', hint: 'Mức độ thông điệp "đi xuyên qua" báo chí tới công chúng.' },
          { id: 'prm_i03_fc6', front: 'Bẫy "Tẩy xanh" (Greenwashing) trong xây dựng thông điệp PR là gì?', back: 'Là hành vi phóng đại hoặc đánh lừa công chúng rằng sản phẩm/doanh nghiệp thân thiện môi trường hơn nhiều so với thực tế — vi phạm đạo đức PR và dễ gây khủng hoảng tẩy chay.', hint: 'Tô vẽ xanh giả tạo không có bằng chứng.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prm_i03_quiz',
      moduleId: 'prm_m03',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 3: Xây dựng Thông điệp Truyền thông (6 câu • 10 phút)',
      summary: 'Kiểm tra cấu trúc Message House, tiêu chuẩn SUCCESs, kỹ thuật Framing, tính MPR và phòng tránh Greenwashing.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prm_q03_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3',
            content: 'Trong mô hình Ngôi nhà Thông điệp (Message House), phần "Nền móng" đóng vai trò cung cấp yếu tố nào để bảo vệ các trụ cột luận điểm trước sự phản biện của báo chí?',
            options: [
              { id: 'a', text: 'Bằng chứng xác thực (Proof Points: số liệu kiểm chứng, chứng nhận độc lập, câu chuyện thực tế)' },
              { id: 'b', text: 'Các khẩu hiệu hoa mỹ không cần dữ liệu chứng minh' },
              { id: 'c', text: 'Danh sách chi tiết lương thưởng của toàn bộ nhân viên công ty' },
              { id: 'd', text: 'Logo và màu sắc nhận diện của đối thủ cạnh tranh' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Nền móng của Message House là hệ thống Proof Points (dữ liệu, chứng nhận, câu chuyện thật) giúp thông điệp đứng vững trước mọi câu hỏi kiểm chứng.',
          },
          {
            id: 'prm_q03_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3',
            content: 'Theo mô hình SUCCESs về xây dựng thông điệp dễ nhớ, việc thay câu "sản phẩm rất tiết kiệm điện" bằng "tiết kiệm đủ điện thắp sáng 1.000 lớp học vùng cao trong 1 năm" minh họa cho tiêu chuẩn nào?',
            options: [
              { id: 'a', text: 'Concrete (Cụ thể, trực quan, dễ hình dung)' },
              { id: 'b', text: 'Confidential (Bảo mật tuyệt đối)' },
              { id: 'c', text: 'Complex (Phức tạp hóa bằng thuật ngữ kỹ thuật)' },
              { id: 'd', text: 'Commercial (Thúc giục mua hàng giảm giá ngay)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tính cụ thể (Concrete) biến con số trừu tượng thành hình ảnh đời thường sống động giúp công chúng nhớ ngay lập tức.',
          },
          {
            id: 'prm_q03_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3',
            content: 'Tại sao cùng một sự kiện doanh nghiệp đầu tư dây chuyền sản xuất tự động hóa, chuyên viên PR lại sử dụng kỹ thuật Framing để nhấn mạnh "an toàn lao động & đào tạo nâng cao kỹ năng" khi nói với nhân viên, nhưng nhấn mạnh "hiệu suất & biên lợi nhuận" khi nói với nhà đầu tư?',
            options: [
              { id: 'a', text: 'Vì mỗi nhóm công chúng có mối quan tâm và hệ giá trị khác nhau; Framing giúp thông điệp chạm đúng nhu cầu của từng nhóm mà vẫn giữ nguyên sự thật' },
              { id: 'b', text: 'Vì doanh nghiệp muốn nói dối một trong hai nhóm công chúng' },
              { id: 'c', text: 'Vì nhân viên không được phép biết công ty đang đầu tư dây chuyền mới' },
              { id: 'd', text: 'Vì thông điệp PR không bao giờ được nhắc tới con số hiệu suất' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Framing là tùy biến góc tiếp cận theo mối quan tâm thực tế của từng nhóm công chúng trên nền tảng cùng một sự thật minh bạch.',
          },
          {
            id: 'prm_q03_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3',
            content: 'Tại sao bước Kiểm thử thông điệp (Message Testing) trước khi phát hành diện rộng lại đặc biệt cần thiết cho các chiến dịch PR quy mô lớn?',
            options: [
              { id: 'a', text: 'Giúp phát hiện sớm các cách diễn đạt dễ gây hiểu lầm, nhạy cảm văn hóa hoặc thiếu thuyết phục trên mẫu nhỏ trước khi tốn kém ngân sách lớn' },
              { id: 'b', text: 'Để kéo dài thời gian chuẩn bị và trì hoãn ngày ra mắt sản phẩm' },
              { id: 'c', text: 'Để thay thế hoàn toàn bước nghiên cứu thị trường ban đầu' },
              { id: 'd', text: 'Để đảm bảo 100% báo chí không được phép đặt câu hỏi phản biện' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Kiểm thử trên nhóm nhỏ giúp tinh chỉnh câu chữ, loại bỏ rủi ro hiểu sai hoặc phản ứng tiêu cực trước khi công bố rộng rãi.',
          },
          {
            id: 'prm_q03_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3',
            content: 'Sau khi phát hành thông cáo báo chí về chương trình học bổng STEM, có 40 bài báo điện tử đưa tin, trong đó 30 bài trích dẫn chính xác thông điệp cốt lõi của doanh nghiệp. Tỷ lệ Truyền tải Thông điệp (Message Pull-through Rate — MPR) đạt bao nhiêu?',
            options: [
              { id: 'a', text: '75%' },
              { id: 'b', text: '30%' },
              { id: 'c', text: '40%' },
              { id: 'd', text: '25%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'MPR = (30 / 40) × 100% = 75% — mức truyền tải thông điệp rất tích cực.',
          },
          {
            id: 'prm_q03_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3',
            content: 'Một hãng thời trang nhanh sản xuất 98% sản phẩm bằng sợi tổng hợp không tái chế nhưng muốn chạy chiến dịch PR với thông điệp "Thương hiệu thời trang 100% Xanh vì Trái Đất" chỉ dựa trên 1 bộ sưu tập nhỏ 2%. Chuyên viên PR cần tham mưu thế nào để đúng chuẩn đạo đức (CLO5)?',
            options: [
              { id: 'a', text: 'Cảnh báo rủi ro Greenwashing, đề xuất chỉnh sửa thông điệp trung thực đúng phạm vi (nhấn mạnh bước khởi đầu 2% và lộ trình tăng tỷ lệ tái chế có kiểm chứng theo từng năm)' },
              { id: 'b', text: 'Vẫn giữ nguyên thông điệp "100% Xanh" để thu hút giới trẻ rồi tính sau' },
              { id: 'c', text: 'Xóa bỏ toàn bộ thông tin về tỷ lệ 2% khỏi nhãn mác sản phẩm' },
              { id: 'd', text: 'Dùng màu xanh lá cây làm màu nền website để công chúng tự hiểu là thân thiện môi trường' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Truyền thông trung thực về quy mô hiện tại kèm lộ trình cam kết rõ ràng vừa bảo vệ đạo đức nghề nghiệp vừa tránh khủng hoảng tẩy chay vì Greenwashing.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 4: QUAN HỆ BÁO CHÍ & QUAN HỆ CHÍNH PHỦ (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prm_i04_art1',
      moduleId: 'prm_m04',
      itemType: 'ARTICLE',
      title: 'Bài 4.1: Quan hệ Báo chí, Cấu trúc Thông cáo Báo chí (Kim tự tháp ngược) & Nguyên tắc NÊN – KHÔNG NÊN',
      summary: 'Vai trò chiến lược của báo chí, 6 tiêu chí giá trị tin tức (News Values), kỹ thuật viết Thông cáo báo chí chuẩn và 10 nguyên tắc vàng ứng xử với nhà báo.',
      contentText: `# Bài 4.1: Quan hệ Báo chí, Cấu trúc Thông cáo Báo chí (Kim tự tháp ngược) & Nguyên tắc NÊN – KHÔNG NÊN

## 1. Tầm quan trọng của báo chí và 6 tiêu chí "Giá trị Tin tức" (News Values)

Báo chí chính thống là "người gác cổng thông tin" (*Gatekeeper*) có sức mạnh định hướng dư luận và xác lập độ tin cậy cao nhất trong hệ sinh thái truyền thông. Một nhà báo nhận trung bình 50–100 email chào tin (*Pitch*) mỗi ngày nhưng chỉ chọn dưới 5% để viết bài. Để câu chuyện của doanh nghiệp lọt vào mắt xanh phóng viên, thông tin bắt buộc phải hội tụ ít nhất 2 trong **6 giá trị tin tức (News Values)**:
1. **Tính thời sự (Timeliness):** Sự kiện mới xảy ra hôm nay hoặc gắn liền với xu hướng nóng đang diễn ra.
2. **Tính tác động (Impact):** Ảnh hưởng trực tiếp đến cuộc sống, túi tiền, sức khỏe hoặc việc làm của số đông công chúng.
3. **Tính gần gũi (Proximity):** Liên quan mật thiết đến cộng đồng địa phương hoặc ngành nghề độc giả của tờ báo đó.
4. **Tính nổi bật (Prominence):** Có sự tham gia của nhân vật uy tín, chuyên gia đầu ngành hoặc tổ chức lớn.
5. **Tính nhân văn (Human Interest):** Câu chuyện truyền cảm hứng về con người thật vượt khó hoặc đóng góp cho xã hội.
6. **Tính mới lạ / Đột phá (Novelty):** Nghiên cứu lần đầu công bố, sáng kiến công nghệ mới hoặc con số thống kê bất ngờ.

## 2. Cấu trúc Kim tự tháp ngược (Inverted Pyramid) của Thông cáo Báo chí (Press Release)

Khác với văn bản quảng cáo hay bài tiểu luận, **Thông cáo báo chí** phải viết theo cấu trúc **Kim tự tháp ngược** — đưa thông tin quan trọng nhất lên ngay đoạn đầu tiên để biên tập viên có thể cắt từ dưới lên nếu thiếu đất trang mà không mất ý chính:
- **Tiêu đề (Headline):** Tối đa 12–15 từ, khách quan, nêu rõ giá trị tin tức (tránh dùng tính từ tự khen như *"đẳng cấp nhất, siêu phẩm hàng đầu"*).
- **Đoạn mở đầu (Lead Paragraph — 5W1H):** Trả lời ngay *Ai (Who), Cái gì (What), Khi nào (When), Ở đâu (Where), Tại sao (Why)* và *Như thế nào (How)* chỉ trong 3–4 dòng.
- **Thân bài (Body & Quotes):** Triển khai số liệu chứng minh, bối cảnh ngành và chèn 1–2 **trích dẫn (Quote)** giàu góc nhìn từ lãnh đạo hoặc chuyên gia độc lập.
- **Đoạn giới thiệu doanh nghiệp (Boilerplate):** 1 đoạn ngắn chuẩn hóa về doanh nghiệp + Thông tin liên hệ đầu mối PR (*Media Contact*: Họ tên, SĐT, Email).

## 3. Những việc NÊN và KHÔNG NÊN làm của người làm PR với báo chí

| NÊN LÀM (Do's — Xây dựng quan hệ bền vững) | KHÔNG NÊN LÀM (Don'ts — Phá hủy uy tín) |
| :--- | :--- |
| Nghiên cứu kỹ chuyên mục (Beat) của từng phóng viên trước khi gửi *Pitch* cá nhân hóa | Gửi email spam hàng loạt kiểu CC lộ danh sách cho hàng trăm phóng viên khác mảng |
| Tôn trọng tuyệt đối hạn chót nộp bài (*Deadline*) của nhà báo, phản hồi nhanh và chuẩn xác | Trì hoãn câu trả lời, né tránh hoặc biến mất khi doanh nghiệp gặp tin bất lợi |
| Cung cấp sự thật minh bạch, số liệu kiểm chứng và kết nối chuyên gia giá trị | Đòi đọc duyệt, sửa bài báo khách quan hoặc gây áp lực "rút bài" bằng hợp đồng quảng cáo |
| Xây dựng quan hệ chân thành quanh năm, kể cả khi không có nhu cầu đăng tin | Chỉ liên hệ nhà báo khi cần "nhờ vả" hoặc khi đang dính khủng hoảng |
| Minh bạch rõ ràng giữa thông tin báo chí (*Earned*) và nội dung tài trợ (*Paid*) | Hối lộ, tặng quà vượt chuẩn mực đạo đức hoặc bịa đặt thông tin (*No Spin / No Bribe*) |

> [!EXAMPLE]
> **Tình huống thực tế 4.1 — Sửa tiêu đề Thông cáo báo chí từ "Quảng cáo lộ liễu" sang "Tin tức có giá trị"**
> - *Tiêu đề sai (dễ bị xóa ngay):* "Công ty X tưng bừng khai trương siêu phẩm ứng dụng học tập đẳng cấp hàng đầu Việt Nam!"
> - *Tiêu đề chuẩn PR (có News Values):* "Ra mắt nền tảng luyện thi miễn phí hỗ trợ 100.000 sinh viên Việt Nam học tập đa ngôn ngữ"
> Chỉ bằng cách chuyển trọng tâm từ "tự khen mình" sang "lợi ích cụ thể cho 100.000 sinh viên", tỷ lệ phóng viên mở email và đưa tin tăng từ 4% lên 28%.

> [!TIP]
> **Mẹo tạo "Cơ sở dữ liệu báo chí sống" (Living Media List):** Lập bảng theo dõi từng phóng viên theo 5 cột: *Tờ báo – Chuyên mục phụ trách – Phong cách viết bài – Khung giờ thuận tiện liên hệ – Các bài đã viết gần đây*. Một danh sách 20 phóng viên phù hợp hiệu quả hơn gấp 10 lần danh sách 500 email ngẫu nhiên.
> Nguồn: Tham khảo kỹ năng quan hệ báo chí tại [Business Communication for Success (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prm_i04_art2',
      moduleId: 'prm_m04',
      itemType: 'ARTICLE',
      title: 'Bài 4.2: Quan hệ Chính phủ (Public Affairs), Vận động Chính sách Minh bạch & PR trong Tổ chức Phi Chính phủ',
      summary: 'Bản chất Quan hệ Chính phủ (Government Relations / Public Affairs), 5 nguyên tắc xây dựng quan hệ hợp tác minh bạch với cơ quan nhà nước và đặc thù PR trong NGO.',
      contentText: `# Bài 4.2: Quan hệ Chính phủ (Public Affairs), Vận động Chính sách Minh bạch & PR trong Tổ chức Phi Chính phủ

## 1. Bản chất của Quan hệ Chính phủ (Government Relations / Public Affairs)

**Quan hệ Chính phủ (Public Affairs)** là nhánh chuyên sâu của PR nhằm xây dựng mối quan hệ tin cậy, hợp tác và đối thoại chính sách hai chiều giữa doanh nghiệp (hoặc hiệp hội ngành nghề) với các cơ quan quản lý nhà nước, chính quyền địa phương và các nhà hoạch định chính sách. Trong môi trường kinh doanh hiện đại, một thay đổi nhỏ trong quy định thuế, tiêu chuẩn môi trường, quy hoạch hay thương mại điện tử đều tác động trực tiếp đến sự sống còn của cả một ngành hàng.

**Năm nguyên tắc cốt lõi để người làm PR xây dựng quan hệ tốt và bền vững với Chính phủ:**
1. **Tuân thủ pháp luật tuyệt đối làm nền tảng (Compliance First):** Không có chiến lược Public Affairs nào đứng vững nếu doanh nghiệp trốn thuế, vi phạm lao động hay gây ô nhiễm môi trường.
2. **Đóng góp tiếng nói chuyên môn mang tính xây dựng (Policy Advocacy):** Thay vì chỉ kêu ca khi chính sách bất lợi, doanh nghiệp cung cấp dữ liệu nghiên cứu thị trường khách quan, báo cáo đánh giá tác động và kinh nghiệm quốc tế thông qua **Hiệp hội doanh nghiệp (VCCI, EuroCham, AmCham, Hiệp hội ngành hàng)** để góp ý hoàn thiện dự thảo pháp luật.
3. **Đồng hành cùng mục tiêu phát triển kinh tế – xã hội địa phương:** Chủ động phối hợp trong các chương trình an sinh xã hội, chuyển đổi số, tạo việc làm, bảo vệ môi trường và phòng chống thiên tai.
4. **Duy trì đối thoại chủ động và thường xuyên:** Mời đại diện cơ quan quản lý tham dự các lễ khánh thành nhà máy xanh, hội thảo khoa học hoặc diễn đàn ngành để họ hiểu rõ đóng góp thực tế của doanh nghiệp.
5. **Minh bạch và liêm chính tuyệt đối (CLO5):** Tuyệt đối phân biệt giữa **Vận động chính sách minh bạch (Ethical Lobbying/Advocacy)** dựa trên lợi ích chung của xã hội với hành vi **hối lộ, chạy chọt hay lợi ích nhóm**.

## 2. Đặc thù của PR trong Tổ chức Phi Chính phủ (NGO) và Doanh nghiệp Xã hội

Khác với doanh nghiệp thương mại, các tổ chức phi chính phủ (NGO) và tổ chức phi lợi nhuận có **3 đặc thù PR riêng biệt**:
- **Ngân sách truyền thông hạn chế nhưng sức mạnh sứ mệnh lớn:** Dựa mạnh vào *Earned Media*, mạng lưới tình nguyện viên và câu chuyện thay đổi cuộc sống thực tế (*Impact Storytelling*).
- **Công chúng mục tiêu kép:** Vừa phải truyền thông gây quỹ minh bạch với **Nhà tài trợ (Donors)**, vừa phải tạo sự đồng hành với **Cộng đồng thụ hưởng (Beneficiaries)** và cơ quan quản lý.
- **Tính giải trình và minh bạch tài chính là sinh mệnh:** Mọi đồng tiền tài trợ phải được báo cáo công khai, kiểm toán độc lập và đo lường tác động xã hội cụ thể.

> [!EXAMPLE]
> **Tình huống thực tế 4.2 — Đối thoại chính sách minh bạch qua Hiệp hội ngành nghề**
> Khi dự thảo quy định mới về trách nhiệm mở rộng của nhà sản xuất (EPR — thu gom tái chế bao bì) được lấy ý kiến tại Việt Nam, thay vì vận động hành lang riêng lẻ thiếu minh bạch, liên minh hơn 20 doanh nghiệp hàng tiêu dùng nhanh (PRO Vietnam) đã phối hợp cùng các viện nghiên cứu tổ chức tọa đàm khoa học công khai, cung cấp số liệu thực tế về hạ tầng tái chế trong nước và đề xuất lộ trình thực thi khả thi. Kết quả: cơ quan quản lý ghi nhận đóng góp, hoàn thiện khung pháp lý sát thực tiễn và uy tín của liên minh doanh nghiệp tăng mạnh trong mắt xã hội.

> [!WARNING]
> **Cảnh báo ranh giới đỏ trong Quan hệ Chính phủ (CLO5):** Hành vi biếu xén, hối lộ hoặc tạo quan hệ thân hữu thiếu minh bạch để trục lợi chính sách vi phạm nghiêm trọng pháp luật phòng chống tham nhũng và quy tắc đạo đức nghề nghiệp PR quốc tế (IPRA / PRSA Code of Ethics).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prm_i04_video',
      moduleId: 'prm_m04',
      itemType: 'VIDEO',
      title: 'Video Chương 4: Media Relations Tips — Kỹ năng Làm việc & Chào tin với Nhà báo Chuyên nghiệp (PRLab)',
      summary: 'Video thực chiến hướng dẫn cách xây dựng quan hệ bền vững với phóng viên, cá nhân hóa email chào tin (Pitching) và tránh các lỗi spam báo chí.',
      externalUrl: 'https://www.youtube.com/watch?v=lBXCEQiP9dU',
      contentText: '',
      config: {},
      estimatedMinutes: 9,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prm_i04_flashcards',
      moduleId: 'prm_m04',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 4: Quan hệ Báo chí & Quan hệ Chính phủ (6 thẻ)',
      summary: 'Ôn nhanh 6 giá trị tin tức, Kim tự tháp ngược, Lead 5W1H, Boilerplate, Public Affairs và PR trong NGO.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'prm_i04_fc1', front: 'Cấu trúc Kim tự tháp ngược (Inverted Pyramid) trong Thông cáo báo chí có ý nghĩa gì?', back: 'Đặt thông tin quan trọng nhất (5W1H) ngay đoạn mở đầu (Lead), các chi tiết bổ trợ và trích dẫn ở giữa, thông tin nền ở cuối — giúp biên tập viên dễ cắt ngắn từ dưới lên mà không mất ý chính.', hint: 'Quan trọng nhất lên đầu, chi tiết phụ xuống cuối.' },
          { id: 'prm_i04_fc2', front: 'Sáu tiêu chí Giá trị Tin tức (News Values) quyết định nhà báo có chọn viết bài hay không?', back: '1) Thời sự (Timeliness), 2) Tác động (Impact), 3) Gần gũi (Proximity), 4) Nổi bật (Prominence), 5) Nhân văn (Human Interest), 6) Mới lạ/Đột phá (Novelty).', hint: 'Báo chí cần tin tức có giá trị cho độc giả, không phải lời tự khen.' },
          { id: 'prm_i04_fc3', front: 'Đoạn "Boilerplate" ở cuối mỗi bản Thông cáo báo chí là gì?', back: 'Là đoạn văn chuẩn hóa ngắn gọn (3–5 dòng) giới thiệu tổng quan về doanh nghiệp/tổ chức, kèm thông tin liên hệ đầu mối PR (Media Contact).', hint: 'Phần giới thiệu chuẩn cố định ở chân thông cáo.' },
          { id: 'prm_i04_fc4', front: 'Tại sao người làm PR KHÔNG NÊN gửi email chào tin hàng loạt theo kiểu CC lộ danh sách cho hàng trăm phóng viên?', back: 'Vì thiếu tôn trọng chuyên mục (Beat) của từng phóng viên, bị coi là spam, làm mất uy tín cá nhân và khiến email bị xóa ngay lập tức.', hint: 'Luôn cá nhân hóa theo đúng mảng phụ trách của nhà báo.' },
          { id: 'prm_i04_fc5', front: 'Sự khác biệt giữa Vận động chính sách minh bạch (Ethical Public Affairs) và Hối lộ/Lợi ích nhóm?', back: 'Public Affairs minh bạch dựa trên tuân thủ pháp luật, đóng góp dữ liệu nghiên cứu khách quan qua hiệp hội/diễn đàn công khai vì lợi ích phát triển chung; ngược lại hoàn toàn với chạy chọt, hối lộ phi pháp.', hint: 'Minh bạch, công khai và dựa trên bằng chứng khoa học.' },
          { id: 'prm_i04_fc6', front: 'Yếu tố nào được xem là "sinh mệnh" của hoạt động PR trong Tổ chức Phi Chính phủ (NGO)?', back: 'Tính minh bạch tài chính, báo cáo kiểm toán công khai và chứng minh tác động xã hội thực tế (Impact Storytelling) đối với cả nhà tài trợ lẫn cộng đồng thụ hưởng.', hint: 'Minh bạch và trách nhiệm giải trình.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prm_i04_quiz',
      moduleId: 'prm_m04',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 4: Quan hệ Báo chí & Quan hệ Chính phủ (6 câu • 10 phút)',
      summary: 'Kiểm tra hiểu biết về giá trị tin tức, cấu trúc Thông cáo báo chí, quy tắc ứng xử báo chí và Public Affairs minh bạch.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prm_q04_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4',
            content: 'Đoạn mở đầu (Lead Paragraph) của một bản Thông cáo báo chí chuẩn theo cấu trúc Kim tự tháp ngược cần trả lời nhanh nhóm câu hỏi cốt lõi nào?',
            options: [
              { id: 'a', text: '5W1H (Who, What, When, Where, Why và How)' },
              { id: 'b', text: 'Toàn bộ lịch sử hình thành công ty từ 20 năm trước' },
              { id: 'c', text: 'Bảng giá chi tiết từng mã sản phẩm khuyến mãi' },
              { id: 'd', text: 'Lời cảm ơn dài dòng gửi tới từng nhân viên phòng Marketing' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Lead Paragraph phải tóm gọn 5W1H ngay trong 3–4 dòng đầu để nhà báo nắm trọn bản chất sự kiện trong vài giây.',
          },
          {
            id: 'prm_q04_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4',
            content: 'Trong ngành Quan hệ công chúng, hoạt động xây dựng quan hệ đối thoại và đóng góp ý kiến chính sách minh bạch với cơ quan quản lý nhà nước được gọi là gì?',
            options: [
              { id: 'a', text: 'Quan hệ Chính phủ / Công vụ (Government Relations / Public Affairs)' },
              { id: 'b', text: 'Quảng cáo ngoài trời (OOH Advertising)' },
              { id: 'c', text: 'Tiếp thị liên kết (Affiliate Marketing)' },
              { id: 'd', text: 'Bán hàng trực tiếp (Direct Selling)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Public Affairs / Government Relations là lĩnh vực chuyên sâu quản trị quan hệ hai chiều giữa tổ chức và các cơ quan quản lý nhà nước.',
          },
          {
            id: 'prm_q04_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4',
            content: 'Hành động nào sau đây vi phạm nguyên tắc vàng trong quan hệ báo chí chuyên nghiệp?',
            options: [
              { id: 'a', text: 'Yêu cầu phóng viên phải gửi bài báo khách quan để doanh nghiệp duyệt sửa câu chữ trước khi đăng hoặc dọa cắt hợp đồng quảng cáo' },
              { id: 'b', text: 'Tìm hiểu kỹ chuyên mục phụ trách của phóng viên trước khi gửi email chào tin' },
              { id: 'c', text: 'Phản hồi nhanh câu hỏi xác minh số liệu trước giờ đóng trang (Deadline) của tòa soạn' },
              { id: 'd', text: 'Đính kèm bộ ảnh độ phân giải cao và Fact Sheet rõ ràng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Phóng viên có quyền độc lập biên tập đối với tin bài khách quan (Earned Media); gây áp lực đòi duyệt bài sẽ phá vỡ hoàn toàn niềm tin với giới báo chí.',
          },
          {
            id: 'prm_q04_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4',
            content: 'Tại sao các doanh nghiệp thường đóng góp ý kiến hoàn thiện dự thảo chính sách thông qua các Hiệp hội ngành nghề (như VCCI, EuroCham, AmCham) trong hoạt động Public Affairs?',
            options: [
              { id: 'a', text: 'Vì tiếng nói đại diện cho lợi ích chung của cả ngành kèm dữ liệu nghiên cứu khách quan có tính chính danh, minh bạch và sức thuyết phục cao hơn nhiều so với vận động cá nhân riêng lẻ' },
              { id: 'b', text: 'Vì doanh nghiệp cá nhân bị cấm tuân thủ pháp luật' },
              { id: 'c', text: 'Để che giấu tên doanh nghiệp khi vi phạm quy định môi trường' },
              { id: 'd', text: 'Để miễn hoàn toàn nghĩa vụ đóng thuế cho nhà nước' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thông qua hiệp hội, các đề xuất chính sách thể hiện tính đại diện rộng rãi, minh bạch và hướng tới sự phát triển chung của nền kinh tế.',
          },
          {
            id: 'prm_q04_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4',
            content: 'Bạn phụ trách PR cho một công ty công nghệ giáo dục vừa tài trợ hệ thống thư viện số miễn phí cho 50 trường học vùng sâu vùng xa. Tiêu đề Thông cáo báo chí nào dưới đây đạt chuẩn PR và có Giá trị tin tức (News Values) cao nhất?',
            options: [
              { id: 'a', text: '50 trường học vùng cao tiếp cận thư viện số miễn phí cho hơn 25.000 học sinh' },
              { id: 'b', text: 'Công ty công nghệ hàng đầu Việt Nam tung siêu phẩm thư viện số đẳng cấp nhất hiện nay' },
              { id: 'c', text: 'Thông báo chương trình khuyến mãi giảm 50% gói học trực tuyến trong tháng 10' },
              { id: 'd', text: 'Thư mời ký hợp đồng quảng cáo dài hạn trên trang chủ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tiêu đề khách quan, không tự khen, nêu bật ngay tác động xã hội cụ thể (50 trường, 25.000 học sinh) — hội tụ cả giá trị Tác động và Nhân văn.',
          },
          {
            id: 'prm_q04_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4',
            content: 'Một phóng viên gọi điện hỏi xác minh số liệu về dự án cộng đồng của công ty nhưng bạn chưa có con số chính xác ngay lúc đó, trong khi hạn chót đóng bài (Deadline) của phóng viên là 16h00 chiều nay. Cách xử lý chuyên nghiệp nhất là gì?',
            options: [
              { id: 'a', text: 'Nói thẳng mình cần kiểm tra số liệu chính xác, hỏi rõ mốc deadline, lập tức xác minh nội bộ và gửi lại thông tin chuẩn xác trước 15h30' },
              { id: 'b', text: 'Tự ước lượng đại một con số đẹp để trả lời ngay cho xong cuộc gọi' },
              { id: 'c', text: 'Tắt máy không nghe điện thoại và chờ đến tuần sau mới nhắn tin lại' },
              { id: 'd', text: 'Gọi điện lên Tổng biên tập yêu cầu phóng viên đó không được viết bài nữa' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Trung thực khi chưa có số liệu, tôn trọng deadline của nhà báo và phản hồi chuẩn xác đúng hẹn là cách nhanh nhất xây dựng uy tín nghề PR.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 5: TỔ CHỨC HỌP BÁO & KỸ NĂNG NGƯỜI PHÁT NGÔN (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prm_i05_art1',
      moduleId: 'prm_m05',
      itemType: 'ARTICLE',
      title: 'Bài 5.1: Khi nào nên Tổ chức Họp báo & Checklist Chuẩn bị Nội dung – Nhân sự – Kỹ thuật',
      summary: 'Điều kiện cần để tổ chức họp báo, quy trình chuẩn bị 4 hạng mục (nội dung, khách mời/báo chí, kỹ thuật âm thanh ánh sáng, pháp lý xin phép) và kịch bản điều phối.',
      contentText: `# Bài 5.1: Khi nào nên Tổ chức Họp báo & Checklist Chuẩn bị Nội dung – Nhân sự – Kỹ thuật

## 1. Khi nào thực sự cần tổ chức Họp báo (Press Conference)?

**Họp báo** là sự kiện truyền thông chính thức có chi phí cao và rủi ro tương tác trực tiếp lớn. Một sai lầm phổ biến là hễ có tin nhỏ (như đổi bao bì hay khai trương 1 chi nhánh nhỏ) cũng tổ chức họp báo, khiến nhà báo cảm thấy mất thời gian và không còn mặn mà ở những lần sau. Chỉ nên tổ chức họp báo trong **4 trường hợp thực sự có tầm vóc**:
1. Công bố sự kiện chiến lược lớn (niêm yết chứng khoán, thương vụ M&A, công bố phát minh công nghệ đột phá).
2. Tổ chức sự kiện văn hóa – thể thao – giải trí hoặc dự án cộng đồng quy mô quốc gia/quốc tế.
3. Công bố kết quả nghiên cứu khoa học hoặc báo cáo thị trường có tác động rộng rãi đến xã hội.
4. Giải trình công khai và công bố giải pháp khắc phục trong một **khủng hoảng truyền thông nghiêm trọng** cần sự hiện diện trực tiếp của người đứng đầu.

## 2. Checklist 4 hạng mục chuẩn bị Họp báo không sai sót

### a) Thủ tục pháp lý & Nội dung kịch bản
- **Xin giấy phép tổ chức họp báo:** Tại Việt Nam (theo Luật Báo chí 2016), doanh nghiệp/tổ chức phải gửi văn bản thông báo bằng văn bản cho **Sở Thông tin và Truyền thông** (hoặc cơ quan quản lý nhà nước có thẩm quyền) chậm nhất **24 giờ** trước thời điểm dự kiến họp báo, nêu rõ nội dung, thời gian, địa điểm và người chủ trì.
- **Kịch bản chi tiết (Master Script) & Press Kit:** Chuẩn bị bài phát biểu ngắn gọn (≤ 15 phút), bộ câu hỏi dự phòng (*Anticipated Q&A* gồm cả 10 câu hỏi khó/nhạy cảm nhất), Thông cáo báo chí bản in và bản mềm (mã QR tải nhanh ảnh/video HD).

### b) Nhân sự tổ chức, Khách mời, Báo chí & Đại diện ban ngành
- **Chọn thời điểm vàng:** Thường vào **sáng Thứ 3, Thứ 4 hoặc Thứ 5 (9h00 – 11h00)** để phóng viên kịp viết bài nộp bản tin trưa/chiều; tránh sáng Thứ 2 (họp giao ban tòa soạn) và chiều Thứ 6.
- **Phân công ê-kíp 5 vị trí:** Trưởng ban tổ chức, MC điều phối (kiểm soát phiên hỏi đáp), Ban đón tiếp & Check-in báo chí (Media Liaison), Tổ kỹ thuật AV/Livestream và Tổ xử lý tình huống dự phòng.

### c) Địa điểm, Trang thiết bị Âm thanh – Ánh sáng – Backdrop
- **Backdrop chụp ảnh (Photo Wall):** Bố trí logo rõ nét ngang tầm vai người phát ngôn, dùng chất liệu **chống lóa (Matte finish)** để không bị chói đèn flash máy ảnh phóng viên.
- **Âm thanh & Ánh sáng:** Bố trí **Mult Box (hộp chia tín hiệu âm thanh)** cho phóng viên truyền hình cắm micro thu âm trực tiếp, kiểm tra micro không dây dự phòng, ánh sáng mặt sân khấu đủ sáng và ổn định Wi-Fi tốc độ cao để phóng viên gửi tin nóng ngay tại chỗ.

> [!EXAMPLE]
> **Tình huống thực tế 5.1 — Tối ưu hóa thời lượng Họp báo theo quy tắc 30/30**
> Một tập đoàn công nghệ tổ chức họp báo công bố báo cáo An ninh mạng Việt Nam. Thay vì để 5 vị lãnh đạo đọc diễn văn dài lê thê 90 phút khiến phóng viên mệt mỏi bỏ về giữa chừng, ban tổ chức áp dụng **Quy tắc 30/30**: chỉ dành **30 phút đầu** trình bày 3 phát hiện đắt giá nhất bằng biểu đồ trực quan, dành trọn **30 phút tiếp theo** cho phiên Hỏi – Đáp thẳng thắn (Q&A) và bố trí khu vực phỏng vấn riêng 1–1 (*Doorstep Interview*) ngay bên ngoài khán phòng. Kết quả: 100% phóng viên ở lại đến cuối chương trình và tạo ra 45 bài báo chuyên sâu trong 24 giờ.

> [!TIP]
> **Mẹo kiểm tra kỹ thuật "Tổng duyệt T-24h" (Dry Run):** Luôn chạy thử toàn bộ slide, micro, ánh sáng và đường truyền livestream trước giờ G ít nhất 2–24 giờ, đồng thời lưu 2 bản dự phòng slide trên USB và máy tính dự phòng để không bao giờ đứng hình trên sân khấu.
> Nguồn: Tham khảo kỹ năng tổ chức thuyết trình và truyền thông báo chí tại [Business Communication for Success (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prm_i05_art2',
      moduleId: 'prm_m05',
      itemType: 'ARTICLE',
      title: 'Bài 5.2: Kỹ năng Người Phát ngôn (Media Training & Bridging) & Xử lý Rủi ro trong Họp báo',
      summary: '5 nguyên tắc sống còn của Người phát ngôn trước ống kính, kỹ thuật chuyển hướng trả lời Bridging (ABC), tránh bẫy "No Comment" và xử lý 4 rủi ro phổ biến tại họp báo.',
      contentText: `# Bài 5.2: Kỹ năng Người Phát ngôn (Media Training & Bridging) & Xử lý Rủi ro trong Họp báo

## 1. Người Phát ngôn trong buổi họp báo cần chú ý những nguyên tắc sống còn nào?

**Người phát ngôn (Spokesperson)** là hiện thân của uy tín tổ chức trước ống kính máy quay và ngòi bút phóng viên. Trong huấn luyện báo chí quốc tế (**Media Training**), người phát ngôn phải nằm lòng **5 nguyên tắc thép**:
1. **Không có khái niệm "Ngoài lề" (Nothing is ever truly Off the Record):** Coi như mọi micro đều đang bật và mọi câu nói trong hành lang đều có thể trở thành tiêu đề báo sáng hôm sau.
2. **Tuyệt đối tránh câu nói "Miễn bình luận" ("No Comment"):** Trong tâm lý công chúng, *"No Comment"* đồng nghĩa với *"Tôi có tội nhưng không dám nhận"*. Thay vào đó, hãy giải thích lý do chính đáng (ví dụ: *"Hiện cơ quan chức năng đang trong quá trình thẩm định độc lập, chúng tôi sẽ công bố số liệu đầy đủ ngay khi có kết luận chính thức vào thứ Tư tới."*).
3. **Nói bằng ngôn ngữ Soundbite tích cực — Không lặp lại từ ngữ tiêu cực của câu hỏi gài bẫy:** Nếu phóng viên hỏi *"Có phải công ty đang che giấu lỗi sản phẩm không?"*, đừng trả lời *"Chúng tôi KHÔNG che giấu lỗi..."* (vì tiêu đề báo sẽ cắt chữ "che giấu lỗi"). Hãy trả lời trực diện theo hướng tích cực: *"Sự minh bạch và an toàn của khách hàng là ưu tiên số 1 của chúng tôi; toàn bộ kết quả kiểm định đã được công bố công khai từ ngày..."*
4. **Kỹ thuật Chuyển cầu (Bridging — Mô hình ABC):** Khi gặp câu hỏi lạc đề hoặc hóc búa:
   - **A — Acknowledge (Ghi nhận câu hỏi một cách tôn trọng):** *"Đó là một góc nhìn rất đáng quan tâm..."*
   - **B — Bridge (Bắc cầu chuyển hướng mượt mà):** *"...và điều quan trọng hơn cả đối với người tiêu dùng lúc này chính là..."*
   - **C — Communicate (Đưa trở về Thông điệp cốt lõi trong Message House).**
5. **Kiểm soát ngôn ngữ cơ thể và thái độ điềm tĩnh:** Nhìn thẳng vào người hỏi (hoặc ống kính khi lên truyền hình), giữ nhịp thở đều, không khoanh tay phòng thủ, không tỏ thái độ giận dữ hay tranh cãi tay đôi với phóng viên.

## 2. Nhận diện và xử lý 4 tình huống rủi ro phát sinh ngay trong buổi Họp báo

| Tình huống rủi ro tại họp báo | Cách xử lý bản lĩnh và chuyên nghiệp |
| :--- | :--- |
| **1. Phóng viên đặt câu hỏi gay gắt, công kích hoặc ngoài phạm vi họp báo** | Giữ thái độ bình tĩnh, tôn trọng; dùng kỹ thuật **Bridging (ABC)** trả lời ngắn gọn trên tinh thần sự thật; nếu câu hỏi mang tính cá nhân/quá chi tiết, hẹn bộ phận PR cung cấp hồ sơ riêng ngay sau buổi họp |
| **2. Người phát ngôn chưa có số liệu chính xác ngay tại chỗ** | **Không bao giờ bịa đặt hay đoán mò!** Thẳng thắn nói: *"Tôi muốn cung cấp con số chính xác tuyệt đối cho quý báo, bộ phận chuyên môn sẽ gửi email xác nhận con số này trước 15h chiều nay."* |
| **3. Xuất hiện người lạ gây rối hoặc người không có giấy mời chen vào phá đám** | Đội an ninh và Media Liaison tiếp cận nhẹ nhàng, mời ra phòng trao đổi riêng bên ngoài khán phòng để lắng nghe; tuyệt đối không xô xát hay lớn tiếng trước máy quay |
| **4. Sự cố kỹ thuật (mất điện, mất âm thanh, lỗi slide) hoặc phóng viên đến ít hơn dự kiến** | Chuyển ngay sang micro dự phòng/đèn dự phòng; nếu khách ít, chủ động thu gọn bố trí ghế về phía trước để khung hình ảnh chụp vẫn ấm cúng và phát tán ngay Press Kit điện tử + video cho các phóng viên vắng mặt |

> [!EXAMPLE]
> **Tình huống thực tế 5.2 — Vận dụng kỹ thuật Bridging (ABC) cứu nguy trên sóng trực tiếp**
> Trong buổi họp báo công bố mở rộng nhà máy, một phóng viên hỏi xoáy: *"Thưa ông, có tin đồn chi phí đầu tư quá lớn sẽ khiến công ty tăng giá bán sản phẩm 20% vào tháng tới?"* Người phát ngôn không nổi nóng mà áp dụng chuẩn **ABC**:
> - *(A)* *"Cảm ơn câu hỏi rất sát thực tế của anh về bài toán chi phí và giá bán."*
> - *(B)* *"Đầu tư nhà máy tự động hóa mới thực chất là bước đi giúp chúng tôi tối ưu giá thành dài hạn — và điều khách hàng quan tâm nhất lúc này là cam kết bình ổn giá."*
> - *(C)* *"Tôi khẳng định công ty KHÔNG tăng giá bán lẻ trong năm nay, đồng thời tăng thêm 15% công suất để đảm bảo nguồn cung ổn định dịp cuối năm."*

> [!WARNING]
> **Cảnh báo về tính trung thực của Người phát ngôn (CLO5):** Kỹ thuật *Bridging* dùng để giữ cuộc trao đổi đi đúng trọng tâm thông điệp, **tuyệt đối không** dùng để né tránh trách nhiệm khi doanh nghiệp thực sự có lỗi gây thiệt hại cho công chúng. Lời nói dối trước ống kính họp báo sẽ bị lưu lại vĩnh viễn trên internet và hủy hoại hoàn toàn niềm tin xã hội.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prm_i05_video',
      moduleId: 'prm_m05',
      itemType: 'VIDEO',
      title: 'Video Chương 5: Media Training Tips — Kỹ năng Người Phát ngôn Làm chủ Cuộc Phỏng vấn (PRLab)',
      summary: 'Video huấn luyện thực tế các kỹ năng Media Training giúp người phát ngôn giữ vững thông điệp, xử lý câu hỏi khó và làm chủ ống kính.',
      externalUrl: 'https://www.youtube.com/watch?v=lVF2i4j1-4E',
      contentText: '',
      config: {},
      estimatedMinutes: 8,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prm_i05_flashcards',
      moduleId: 'prm_m05',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 5: Tổ chức Họp báo & Kỹ năng Người Phát ngôn (6 thẻ)',
      summary: 'Ôn nhanh thủ tục xin phép 24h, khung giờ vàng họp báo, Mult Box, kỹ thuật Bridging ABC và tránh bẫy No Comment.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'prm_i05_fc1', front: 'Theo Luật Báo chí Việt Nam 2016, tổ chức muốn họp báo phải thông báo bằng văn bản cho cơ quan quản lý chậm nhất bao lâu trước giờ họp?', back: 'Chậm nhất 24 giờ trước thời điểm dự kiến tổ chức họp báo (gửi Sở Thông tin và Truyền thông hoặc cơ quan quản lý có thẩm quyền).', hint: 'Mốc pháp lý 24 giờ trước họp báo.' },
          { id: 'prm_i05_fc2', front: 'Kỹ thuật chuyển cầu Bridging (Mô hình ABC) trong Media Training gồm 3 bước nào?', back: 'A — Acknowledge (Ghi nhận câu hỏi tôn trọng), B — Bridge (Bắc cầu chuyển hướng mượt mà), C — Communicate (Đưa trở về Thông điệp cốt lõi trong Message House).', hint: 'A – B – C.' },
          { id: 'prm_i05_fc3', front: 'Tại sao Người phát ngôn tuyệt đối nên tránh câu trả lời "Miễn bình luận" (No Comment)?', back: 'Vì trong tâm lý công chúng và báo chí, "No Comment" thường bị hiểu ngầm là "có tội hoặc đang che giấu sự thật". Cần giải thích rõ lý do chưa thể cung cấp thông tin và hẹn mốc phản hồi.', hint: 'Gây nghi ngờ tiêu cực ngay lập tức.' },
          { id: 'prm_i05_fc4', front: 'Khung giờ vàng để tổ chức họp báo đạt tỷ lệ phóng viên tham dự cao nhất là khi nào?', back: 'Buổi sáng Thứ 3, Thứ 4 hoặc Thứ 5 (khoảng 9h00 – 11h00), giúp phóng viên kịp viết bài nộp tin trong ngày và tránh lịch họp giao ban sáng Thứ 2 hay cuối tuần.', hint: 'Sáng giữa tuần (T3–T5).' },
          { id: 'prm_i05_fc5', front: 'Thiết bị Mult Box (Audio Distribution Box) trong phòng họp báo dùng để làm gì?', back: 'Là hộp chia tín hiệu âm thanh trực tiếp từ hệ thống âm thanh hội trường giúp nhiều phóng viên truyền hình/radio cùng cắm dây thu âm rõ nét, không bị tạp âm.', hint: 'Hộp chia âm thanh cho báo chí truyền hình.' },
          { id: 'prm_i05_fc6', front: 'Vì sao Backdrop họp báo nên in trên chất liệu chống lóa (Matte Finish)?', back: 'Để tránh phản chiếu ánh đèn sân khấu và đèn flash máy ảnh phóng viên, giúp hình ảnh logo thương hiệu và người phát ngôn lên báo/truyền hình sắc nét nhất.', hint: 'Tránh lóa sáng khi chụp ảnh flash.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prm_i05_quiz',
      moduleId: 'prm_m05',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 5: Tổ chức Họp báo & Kỹ năng Người Phát ngôn (6 câu • 10 phút)',
      summary: 'Kiểm tra điều kiện tổ chức họp báo, checklist kỹ thuật – pháp lý, kỹ thuật Bridging ABC và xử lý rủi ro tại họp báo.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prm_q05_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5',
            content: 'Theo quy định của Luật Báo chí Việt Nam hiện hành, doanh nghiệp dự định tổ chức họp báo phải gửi văn bản thông báo cho cơ quan quản lý nhà nước về báo chí chậm nhất bao lâu trước giờ họp?',
            options: [
              { id: 'a', text: '24 giờ trước thời điểm dự kiến họp báo' },
              { id: 'b', text: '30 phút trước khi khách mời bước vào hội trường' },
              { id: 'c', text: 'Sau khi buổi họp báo đã kết thúc xong 3 ngày' },
              { id: 'd', text: 'Không cần thông báo trong bất kỳ trường hợp nào' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Luật Báo chí quy định tổ chức họp báo phải thông báo bằng văn bản chậm nhất 24 giờ trước thời điểm dự kiến cho cơ quan quản lý nhà nước có thẩm quyền.',
          },
          {
            id: 'prm_q05_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5',
            content: 'Trong huấn luyện Người phát ngôn (Media Training), cụm từ viết tắt ABC của kỹ thuật Bridging đại diện cho 3 bước nào?',
            options: [
              { id: 'a', text: 'Acknowledge (Ghi nhận) — Bridge (Bắc cầu) — Communicate (Truyền đạt thông điệp chính)' },
              { id: 'b', text: 'Avoid (Né tránh) — Blame (Đổ lỗi) — Close (Kết thúc họp)' },
              { id: 'c', text: 'Advertise (Quảng cáo) — Buy (Mua bài) — Control (Kiểm soát)' },
              { id: 'd', text: 'Argue (Tranh cãi) — Break (Tạm nghỉ) — Cancel (Hủy bỏ)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Kỹ thuật ABC giúp người phát ngôn tôn trọng câu hỏi của nhà báo và dẫn dắt khéo léo trở về thông điệp trọng tâm.',
          },
          {
            id: 'prm_q05_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5',
            content: 'Tại sao các chuyên gia PR khuyên doanh nghiệp KHÔNG nên tổ chức họp báo cho những thông tin nhỏ lẻ như thay đổi màu bao bì hay khuyến mãi giảm giá 10%?',
            options: [
              { id: 'a', text: 'Vì họp báo tốn kém chi phí và nếu nội dung thiếu giá trị tin tức lớn, nhà báo sẽ cảm thấy mất thời gian và giảm thiện cảm tham dự các sự kiện quan trọng sau này' },
              { id: 'b', text: 'Vì báo chí bị cấm viết về các sản phẩm tiêu dùng' },
              { id: 'c', text: 'Vì tổ chức họp báo không được phép mời phóng viên báo điện tử' },
              { id: 'd', text: 'Vì mọi thông tin khuyến mãi chỉ được phát trên loa phát thanh phường' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Họp báo chỉ dành cho tin tức có tầm vóc thực sự; tin nhỏ nên gửi bằng Thông cáo báo chí hoặc Email Pitching ngắn gọn.',
          },
          {
            id: 'prm_q05_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5',
            content: 'Trong nguyên tắc giao tiếp báo chí, tại sao người phát ngôn không nên lặp lại cụm từ tiêu cực trong câu hỏi gài bẫy của phóng viên (ví dụ: "Chúng tôi KHÔNG hề lừa dối khách hàng")?',
            options: [
              { id: 'a', text: 'Vì não bộ công chúng và tiêu đề giật tít rất dễ gắn liền tên thương hiệu với cụm từ tiêu cực "lừa dối khách hàng" vừa được lặp lại' },
              { id: 'b', text: 'Vì phóng viên sẽ lập tức rời khỏi phòng họp' },
              { id: 'c', text: 'Vì micro hội trường sẽ bị nhiễu sóng khi nói từ phủ định' },
              { id: 'd', text: 'Vì luật báo chí cấm sử dụng từ "không" trong họp báo' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Lặp lại khung ngôn từ tiêu cực vô tình củng cố liên tưởng xấu; hãy trả lời trực diện bằng khung ngôn từ tích cực và bằng chứng minh bạch.',
          },
          {
            id: 'prm_q05_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5',
            content: 'Tại buổi họp báo ra mắt dự án năng lượng sạch, một phóng viên bất ngờ hỏi số liệu chính xác về lượng phát thải CO2 năm ngoái của một nhà máy phụ mà Người phát ngôn chưa nhớ chính xác. Phản ứng chuẩn mực nhất là gì?',
            options: [
              { id: 'a', text: 'Ghi nhận câu hỏi, nói thẳng muốn cung cấp số liệu chuẩn xác 100% và cam kết bộ phận kỹ thuật sẽ gửi văn bản số liệu kiểm toán cho phóng viên ngay trong chiều hôm đó' },
              { id: 'b', text: 'Nói "Miễn bình luận" (No Comment) rồi chuyển sang phóng viên khác' },
              { id: 'c', text: 'Tự đoán đại một con số tròn cho nhanh để giữ thể diện trên sân khấu' },
              { id: 'd', text: 'Ngắt lời và yêu cầu MC cắt micro của phóng viên đó' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thẳng thắn nhận chưa nhớ số liệu chi tiết và cam kết gửi số liệu chính xác đúng hạn thể hiện sự chuyên nghiệp và trung thực.',
          },
          {
            id: 'prm_q05_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5',
            content: 'Khi phiên họp báo đang diễn ra với 30 phóng viên và máy quay truyền hình, một người không có giấy mời bất ngờ đứng dậy la hét gây rối về một tranh chấp cá nhân. Đội ngũ tổ chức PR nên xử lý thế nào?',
            options: [
              { id: 'a', text: 'Bộ phận Media Liaison và an ninh nhẹ nhàng tiếp cận, mời người đó ra phòng riêng bên ngoài để lắng nghe và ghi nhận giải quyết; giữ bình tĩnh không xô xát trước ống kính' },
              { id: 'b', text: 'Cả ban lãnh đạo tranh cãi tay đôi lớn tiếng ngay trên sân khấu với người đó' },
              { id: 'c', text: 'Tắt toàn bộ đèn hội trường và yêu cầu phóng viên xóa hết thẻ nhớ máy ảnh' },
              { id: 'd', text: 'Hủy bỏ buổi họp báo ngay lập tức và bỏ chạy khỏi hội trường' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Xử lý ôn hòa, tách đám đông đưa ra không gian riêng để lắng nghe vừa đảm bảo an toàn, trật tự buổi họp vừa giữ hình ảnh văn minh trước báo chí.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    // =========================================================================
    // CHƯƠNG 6: TỔ CHỨC SỰ KIỆN & PR HỖ TRỢ SỰ KIỆN (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prm_i06_art1',
      moduleId: 'prm_m06',
      itemType: 'ARTICLE',
      title: 'Bài 6.1: Khái niệm, Phân loại Sự kiện & Quy trình 6 Bước Tổ chức Sự kiện Thành công',
      summary: 'Bản chất sự kiện trong PR, phân loại 5 dòng sự kiện phổ biến, quy trình 6 bước lập kế hoạch – vận hành Run-of-Show và công thức đo lường hiệu quả sự kiện.',
      contentText: `# Bài 6.1: Khái niệm, Phân loại Sự kiện & Quy trình 6 Bước Tổ chức Sự kiện Thành công

## 1. Sự kiện là gì và vai trò của Tổ chức Sự kiện trong PR?

**Sự kiện (Event)** là một hoạt động có chủ đích, diễn ra trong một khoảng thời gian và không gian xác định (trực tiếp, trực tuyến hoặc kết hợp *Hybrid*) nhằm tập trung công chúng mục tiêu cùng trải nghiệm trực tiếp thông điệp, sản phẩm hoặc giá trị của tổ chức. Trong hệ thống công cụ PR, tổ chức sự kiện mang lại **trải nghiệm đa giác quan (Experiential PR)** — giúp công chúng không chỉ "đọc" hay "nghe" mà trực tiếp *chạm, thấy và cảm nhận* thương hiệu.

Tùy vào mục tiêu PR, sự kiện được chia làm **5 nhóm phổ biến**:
- **Sự kiện thương hiệu & kinh doanh:** Lễ ra mắt sản phẩm (*Product Launch*), khai trương (*Grand Opening*), lễ động thổ/khánh thành, hội nghị khách hàng (*Customer Conference*).
- **Sự kiện học thuật & chuyên môn:** Hội thảo khoa học (*Conference*), tọa đàm (*Talkshow/Panel Discussion*), triển lãm chuyên ngành (*Exhibition/Expo*).
- **Sự kiện cộng đồng & CSR:** Giải chạy gây quỹ (*Charity Run*), ngày hội hiến máu, trồng cây xanh, lễ trao học bổng.
- **Sự kiện nội bộ (Internal Events):** Tiệc tất niên (*Year-End Party*), ngày hội gia đình (*Family Day*), Teambuilding, lễ vinh danh nhân viên.
- **Sự kiện lai & trực tuyến (Virtual / Hybrid Events):** Webinar, Livestream ra mắt sản phẩm tương tác toàn cầu.

## 2. Quy trình 6 bước Tổ chức Sự kiện Thành công

Một sự kiện thành công không phụ thuộc vào may mắn mà vào kỷ luật quản trị dự án qua **6 bước chuẩn hóa**:
1. **Bước 1 — Xác định mục tiêu, công chúng & Chủ đề xuyên suốt (Theme & Concept):** Trả lời 5W1H: *Tổ chức để làm gì? Ai tham dự? Ý tưởng chủ đạo (Key Visual & Concept) nào khiến khách nhớ mãi?*
2. **Bước 2 — Hoạch định ngân sách & Khảo sát chọn địa điểm (Site Inspection):** Kiểm tra sức chứa, bãi giữ xe, công suất điện, hệ thống PCCC, âm thanh – ánh sáng, lối thoát hiểm và giấy phép tổ chức biểu diễn/sự kiện theo quy định pháp luật.
3. **Bước 3 — Xây dựng Kịch bản Điều phối Tổng thể (Master Run-of-Show / Cue Sheet):** Chia nhỏ từng khung giờ đến từng phút (ví dụ: *08:30–09:00 Đón khách & Check-in QR; 09:00–09:05 Tiết mục mở màn; 09:05–09:15 Phát biểu khai mạc...*), gắn rõ người phụ trách cho từng đầu mục ánh sáng, âm thanh, màn hình LED và hậu trường.
4. **Bước 4 — Điều phối nhà cung cấp (Vendors) & Mời khách (RSVP):** Quản lý tiến độ thi công sân khấu, tiệc trà (*Teabreak*), quà tặng, kiểm soát danh sách khách mời VIP và xác nhận tham dự (RSVP) trước 48 giờ.
5. **Bước 5 — Tổng duyệt (Rehearsal) & Vận hành ngày diễn ra (Show Day):** Chạy thử âm thanh/ánh sáng/MC ít nhất 1 ngày trước sự kiện; ngày diễn ra dùng bộ đàm điều phối và kích hoạt ngay phương án dự phòng (*Plan B*) nếu gặp mưa bão, mất điện hoặc khách VIP đến trễ.
6. **Bước 6 — Thu dọn, Nghiệm thu & Đánh giá sau sự kiện (Post-Event Evaluation):** Gửi thư cảm ơn trong 24 giờ, khảo sát mức độ hài lòng của khách tham dự và đo lường các chỉ số cốt lõi:

$$\text{Tỷ lệ Tham dự Thực tế (Attendance Rate)} = \frac{\text{Số khách Check-in thực tế}}{\text{Tổng số khách xác nhận RSVP}} \times 100\%$$

$$\text{Chi phí trên mỗi Khách tham dự (Cost Per Attendee)} = \frac{\text{Tổng chi phí sự kiện}}{\text{Số khách Check-in thực tế}}$$

> [!EXAMPLE]
> **Ví dụ tính toán 6.1 — Đánh giá hiệu quả vận hành Hội nghị Khách hàng**
> Một doanh nghiệp tổ chức Hội nghị Khách hàng với tổng ngân sách $240.000.000\text{ VNĐ}$. Có $400$ khách mời xác nhận tham dự (RSVP) và thực tế có $320$ khách đến Check-in qua mã QR.
> - Tỷ lệ tham dự thực tế: $Attendance\;Rate = \frac{320}{400} \times 100\% = \mathbf{80\%}$ (rất tốt đối với sự kiện B2B/B2C thông thường vốn chỉ đạt 60%–70%).
> - Chi phí bình quân trên mỗi khách tham dự: $CPA = \frac{240.000.000}{320} = \mathbf{750.000\text{ VNĐ/khách}}$.

> [!TIP]
> **Nguyên tắc "Luôn có Plan B cho thời tiết và kỹ thuật":** Với mọi sự kiện ngoài trời, bắt buộc phải có phương án nhà bạt/sảnh trong nhà dự phòng trong hợp đồng thuê địa điểm; với mọi bài thuyết trình, luôn có máy tính dự phòng đồng bộ sẵn slide và micro cầm tay dự phòng bên cánh gà.
> Nguồn: Tham khảo quản trị vận hành và truyền thông sự kiện tại [OpenStax — Introduction to Business](https://openstax.org/details/books/introduction-business).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prm_i06_art2',
      moduleId: 'prm_m06',
      itemType: 'ARTICLE',
      title: 'Bài 6.2: Các Chương trình PR Hỗ trợ Sự kiện 3 Chặng (Trước – Trong – Sau) & Quản trị Rủi ro Sự kiện',
      summary: 'Thiết kế chiến dịch truyền thông PR 3 chặng khuếch đại sức lan tỏa sự kiện, tạo khoảnh khắc Check-in/Earned Media và phòng ngừa rủi ro an toàn sự kiện.',
      contentText: `# Bài 6.2: Các Chương trình PR Hỗ trợ Sự kiện 3 Chặng (Trước – Trong – Sau) & Quản trị Rủi ro Sự kiện

## 1. Tại sao sự kiện hay nhưng thiếu PR hỗ trợ vẫn có thể thất bại?

Một sự kiện trực tiếp thường chỉ tiếp cận được vài trăm đến vài nghìn người có mặt tại khán phòng. Để tối đa hóa giá trị đầu tư và tạo hiệu ứng xã hội rộng lớn, **chương trình PR hỗ trợ sự kiện** đóng vai trò "bộ khuếch đại" biến trải nghiệm tại chỗ thành hàng trăm nghìn đến hàng triệu lượt tiếp cận trên báo chí và mạng xã hội thông qua **3 chặng truyền thông đồng bộ**:

### Chặng 1: PR Trước sự kiện (Pre-Event — Tạo sự háo hức & Thu hút RSVP)
- **T-4 đến T-2 tuần:** Tung chiến dịch nhá hàng (*Teaser*), công bố *Key Visual*, danh sách diễn giả/khách mời nổi bật và gửi **Thư mời báo chí (Media Advisory)** ngắn gọn nêu rõ 5W1H.
- **T-1 tuần:** Đăng tải các bài phỏng vấn tiền sự kiện với diễn giả/lãnh đạo, tổ chức minigame tặng vé hoặc thử thách mạng xã hội gắn hashtag chính thức, và gọi điện nhắc lịch (*Reminder Call/Email*) khách mời VIP + phóng viên trước 24–48 giờ.

### Chặng 2: PR Trong sự kiện (During-Event — Tối đa hóa Earned & Shared Media)
- **Trạm Check-in "Đáng chụp ảnh" (Instagrammable Photo Booth):** Thiết kế khu vực chụp ảnh sáng tạo, dễ thấy logo và hashtag để chính khách mời tự nguyện chụp ảnh đăng tải lên mạng xã hội (*User-Generated Content — UGC*).
- **Đội ngũ Phản ứng nhanh Nội dung (Real-time Content Team):** Chụp ảnh đẹp, biên tập video highlight ngắn 60 giây và gửi ngay **Thông cáo báo chí hậu sự kiện kèm link ảnh HD** cho phóng viên trong vòng **2 giờ** sau khi kết thúc để kịp lên báo ngay trong ngày.
- **Livestream đa nền tảng:** Phát sóng trực tiếp phiên tọa đàm giá trị nhất lên Fanpage/YouTube để mở rộng độ phủ gấp 20–50 lần sức chứa hội trường.

### Chặng 3: PR Sau sự kiện (Post-Event — Kéo dài dư âm & Chuyển hóa niềm tin)
- **T+24 giờ:** Gửi thư cảm ơn kèm album ảnh cá nhân hóa, slide bài giảng của diễn giả và khảo sát CSAT ngắn gọn.
- **T+3 đến T+7 ngày:** Phát hành video Recap truyền cảm hứng, chùm bài viết chuyên sâu phân tích lại các phát hiện chính của hội thảo trên báo chí và Website doanh nghiệp (*Owned Media*).

## 2. Quản trị Rủi ro An toàn & Đạo đức trong Tổ chức Sự kiện (CLO5)

Một sự cố mất an toàn tại sự kiện có thể biến hoạt động PR tích cực thành khủng hoảng truyền thông ngay lập tức. Ban tổ chức phải kiểm soát chặt **4 nhóm rủi ro**:
- **An toàn kết cấu & PCCC:** Nghiệm thu độ vững chắc của sân khấu, khung giàn âm thanh – ánh sáng, lối thoát hiểm thông thoáng và bố trí nhân viên y tế trực tại chỗ cho sự kiện đông người.
- **An toàn thực phẩm & Vệ sinh:** Kiểm định nguồn gốc tiệc trà/tiệc tối, lưu mẫu thức ăn theo quy định.
- **An toàn đám đông (Crowd Control):** Phân luồng check-in hợp lý, không phát hành vé vượt quá sức chứa an toàn của hội trường.
- **Tuân thủ bản quyền & Giấy phép:** Xin phép biểu diễn nghệ thuật, bản quyền âm nhạc và giấy phép quảng cáo ngoài trời đúng quy định pháp luật.

> [!EXAMPLE]
> **Tình huống thực tế 6.2 — Biến sự kiện 300 người thành chiến dịch 1,2 triệu lượt tiếp cận nhờ PR 3 chặng**
> Một thương hiệu sữa tổ chức tọa đàm *"Dinh dưỡng học đường cho trẻ tiểu học"* với quy mô hội trường chỉ 300 phụ huynh. Nhờ triển khai bài bản PR 3 chặng: (1) tung khảo sát dinh dưỡng trước sự kiện tạo 15 bài báo tiền sự kiện, (2) livestream trực tiếp phần giải đáp của bác sĩ nhi khoa và thiết kế góc đo chiều cao miễn phí cho bé check-in, và (3) phát hành Sổ tay thực đơn PDF miễn phí hậu sự kiện — tổng độ phủ đạt 1,2 triệu lượt tiếp cận tự nhiên với 94% sắc thái thảo luận tích cực.

> [!WARNING]
> **Cảnh báo rủi ro "Làm xong là quên":** Rất nhiều đội ngũ tổ chức sự kiện dồn 100% sức lực cho khâu dựng sân khấu đến kiệt sức, rồi quên mất bước gửi Thông cáo báo chí và ảnh đẹp trong ngày diễn ra. Hãy nhớ: **Tin tức sự kiện chỉ nóng trong vòng 24 giờ** — gửi ảnh và thông cáo trễ 3 ngày thì gần như 100% tòa soạn sẽ từ chối đăng tải!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prm_i06_video',
      moduleId: 'prm_m06',
      itemType: 'VIDEO',
      title: 'Video Chương 6: How to Plan an Event — Quy trình Quản trị & Tổ chức Sự kiện Chuyên nghiệp',
      summary: 'Video hướng dẫn quy trình lập kế hoạch sự kiện bài bản theo tư duy quản trị dự án từ mục tiêu, ngân sách, Run-of-Show đến quản trị rủi ro.',
      externalUrl: 'https://www.youtube.com/watch?v=I-XjdcpfXoI',
      contentText: '',
      config: {},
      estimatedMinutes: 8,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prm_i06_flashcards',
      moduleId: 'prm_m06',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 6: Tổ chức Sự kiện & PR Hỗ trợ Sự kiện (6 thẻ)',
      summary: 'Ôn nhanh Experiential PR, Run-of-Show, Media Advisory, PR 3 chặng, Attendance Rate và an toàn sự kiện.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'prm_i06_fc1', front: 'Kịch bản Master Run-of-Show (Cue Sheet) trong tổ chức sự kiện là gì?', back: 'Là bảng điều phối chi tiết từng khung giờ đến từng phút của toàn bộ sự kiện, chỉ rõ ai làm gì cùng thời điểm kích hoạt âm thanh, ánh sáng, màn hình LED và hậu trường.', hint: 'Bảng tổng chỉ huy từng phút trong ngày diễn ra sự kiện.' },
          { id: 'prm_i06_fc2', front: 'Phân biệt Thư mời báo chí (Media Advisory) và Thông cáo báo chí (Press Release)?', back: 'Media Advisory gửi TRƯỚC sự kiện, rất ngắn gọn theo dạng gạch đầu dòng 5W1H để mời phóng viên đến tác nghiệp; Press Release là bản tin hoàn chỉnh gửi trong/sau sự kiện để báo chí đăng tải.', hint: 'Advisory = giấy mời tác nghiệp trước giờ G; Release = bản tin hoàn chỉnh.' },
          { id: 'prm_i06_fc3', front: 'Ba chặng của chương trình PR hỗ trợ sự kiện bao gồm những giai đoạn nào?', back: '1) Pre-Event (tạo sự háo hức, mời báo chí & RSVP), 2) During-Event (livestream, UGC check-in, gửi ảnh & thông cáo nóng), 3) Post-Event (cảm ơn, recap, bài chuyên sâu & khảo sát).', hint: 'Trước – Trong – Sau sự kiện.' },
          { id: 'prm_i06_fc4', front: 'Thời điểm vàng để gửi Thông cáo báo chí và hình ảnh hậu sự kiện cho phóng viên là khi nào?', back: 'Trong vòng 2 giờ (chậm nhất trong vòng 24 giờ) ngay sau khi sự kiện kết thúc để đảm bảo tính thời sự (Timeliness) trước khi tin nguội.', hint: 'Tin sự kiện nguội rất nhanh sau 24 giờ.' },
          { id: 'prm_i06_fc5', front: 'Công thức tính Tỷ lệ Tham dự Thực tế (Attendance Rate) của một sự kiện?', back: 'Attendance Rate = (Số khách Check-in thực tế / Tổng số khách đã xác nhận RSVP) × 100%.', hint: 'Khách đến thật chia cho khách hẹn đến.' },
          { id: 'prm_i06_fc6', front: 'Trạm Check-in "Instagrammable" tại sự kiện phục vụ mục tiêu PR nào?', back: 'Khuyến khích khách mời tự nguyện chụp ảnh và chia sẻ lên mạng xã hội kèm hashtag thương hiệu (User-Generated Content — Shared Media), khuếch đại độ phủ tự nhiên.', hint: 'Biến khách mời thành người lan tỏa tự nhiên (UGC).' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prm_i06_quiz',
      moduleId: 'prm_m06',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 6: Tổ chức Sự kiện & PR Hỗ trợ Sự kiện (6 câu • 10 phút)',
      summary: 'Kiểm tra quy trình 6 bước tổ chức sự kiện, PR 3 chặng, tính Attendance Rate/CPA và quản trị rủi ro an toàn.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prm_q06_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 6',
            content: 'Tài liệu điều phối chi tiết từng mốc phút trong ngày diễn ra sự kiện, phân công đồng bộ giữa MC, kỹ thuật âm thanh – ánh sáng, màn hình LED và hậu trường được gọi là gì?',
            options: [
              { id: 'a', text: 'Kịch bản điều phối tổng thể (Master Run-of-Show / Cue Sheet)' },
              { id: 'b', text: 'Báo cáo tài chính kiểm toán năm' },
              { id: 'c', text: 'Đoạn giới thiệu doanh nghiệp (Boilerplate)' },
              { id: 'd', text: 'Hợp đồng bảo hiểm hàng hải' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Master Run-of-Show (Cue Sheet) là kịch bản chỉ huy từng phút giúp toàn bộ ê-kíp sự kiện vận hành khớp nhịp tuyệt đối.',
          },
          {
            id: 'prm_q06_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 6',
            content: 'Văn bản ngắn gọn trình bày theo dạng 5W1H gửi cho phóng viên TRƯỚC sự kiện nhằm mời báo chí đến tham dự và tác nghiệp được gọi là gì?',
            options: [
              { id: 'a', text: 'Thư mời / Thông báo báo chí (Media Advisory)' },
              { id: 'b', text: 'Biên bản thanh lý hợp đồng tài trợ' },
              { id: 'c', text: 'Báo cáo đánh giá sau khủng hoảng' },
              { id: 'd', text: 'Hóa đơn giá trị gia tăng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Media Advisory là bản tóm tắt 5W1H gửi trước sự kiện để nhà báo sắp xếp lịch đến đưa tin.',
          },
          {
            id: 'prm_q06_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6',
            content: 'Tại sao đội ngũ PR sự kiện cần biên tập và gửi Thông cáo báo chí kèm bộ ảnh HD cho phóng viên ngay trong vòng 2–24 giờ sau khi sự kiện kết thúc thay vì chờ đến tuần sau?',
            options: [
              { id: 'a', text: 'Vì tin tức sự kiện có tính thời sự rất ngắn; nếu gửi trễ, sự kiện sẽ mất giá trị tin tức và hầu hết các tòa soạn sẽ từ chối đăng tải' },
              { id: 'b', text: 'Vì máy ảnh sẽ tự động xóa hình ảnh sau 24 giờ' },
              { id: 'c', text: 'Vì phóng viên chỉ làm việc vào buổi tối ngày diễn ra sự kiện' },
              { id: 'd', text: 'Để tránh phải gửi thư cảm ơn cho khách mời tham dự' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tính thời sự (Timeliness) là yếu tố sống còn của tin sự kiện; gửi nhanh giúp phóng viên kịp xuất bản ngay khi công chúng còn quan tâm.',
          },
          {
            id: 'prm_q06_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6',
            content: 'Việc thiết kế khu vực Check-in sáng tạo (Photo Booth) gắn hashtag và phát sóng Livestream trong chặng "During-Event" mang lại giá trị PR cốt lõi nào?',
            options: [
              { id: 'a', text: 'Khuếch đại sức lan tỏa vượt ra khỏi giới hạn sức chứa hội trường thông qua nội dung do người dùng tự tạo (UGC) và tương tác trực tuyến' },
              { id: 'b', text: 'Thay thế hoàn toàn nhu cầu đảm bảo an toàn PCCC tại địa điểm tổ chức' },
              { id: 'c', text: 'Giúp doanh nghiệp không cần mời bất kỳ khách hàng nào đến trực tiếp' },
              { id: 'd', text: 'Loại bỏ hoàn toàn chi phí thuê âm thanh ánh sáng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'PR trong sự kiện biến vài trăm khách tại chỗ thành hàng trăm nghìn lượt tiếp cận thông qua Livestream và chia sẻ tự nhiên (Shared Media).',
          },
          {
            id: 'prm_q06_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 6',
            content: 'Một hội thảo chuyên ngành có tổng chi phí 180.000.000 VNĐ, nhận được 300 lượt xác nhận tham dự (RSVP) và thực tế có 240 khách đến Check-in. Tỷ lệ tham dự thực tế và Chi phí trên mỗi khách tham dự lần lượt là bao nhiêu?',
            options: [
              { id: 'a', text: '80% và 750.000 VNĐ/khách' },
              { id: 'b', text: '75% và 600.000 VNĐ/khách' },
              { id: 'c', text: '80% và 600.000 VNĐ/khách' },
              { id: 'd', text: '60% và 900.000 VNĐ/khách' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Attendance Rate = (240 / 300) × 100% = 80%. Cost per Attendee = 180.000.000 / 240 = 750.000 VNĐ/khách.',
          },
          {
            id: 'prm_q06_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 6',
            content: 'Một sự kiện âm nhạc cộng đồng ngoài trời dự kiến đón 2.000 sinh viên nhưng dự báo thời tiết báo có mưa giông lớn vào chiều ngày diễn ra. Phương án quản trị rủi ro chuyên nghiệp nhất của trưởng ban tổ chức PR là gì?',
            options: [
              { id: 'a', text: 'Kích hoạt ngay Plan B đã chuẩn bị sẵn (chuyển sang nhà thi đấu trong nhà hoặc gia cố nhà bạt chống thấm – kiểm tra an toàn điện), thông báo cập nhật sớm cho khách mời và báo chí trước 6–12 giờ' },
              { id: 'b', text: 'Giữ nguyên kế hoạch ngoài trời và cầu mong trời sẽ không mưa' },
              { id: 'c', text: 'Âm thầm hủy sự kiện mà không thông báo cho sinh viên và báo chí' },
              { id: 'd', text: 'Cứ để hệ thống điện sân khấu hoạt động dưới trời mưa lớn để không gián đoạn chương trình' },
            ],
            correctOptionIds: ['a'],
            explanation: 'An toàn con người là ưu tiên tối thượng; kích hoạt Plan B kịp thời và truyền thông minh bạch giúp bảo vệ cả sinh mạng lẫn uy tín thương hiệu.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 7: HOẠT ĐỘNG TÀI TRỢ CỦA DOANH NGHIỆP (6 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prm_i07_art1',
      moduleId: 'prm_m07',
      itemType: 'ARTICLE',
      title: 'Bài 7.1: Khái niệm Tài trợ, Lý do Thực hiện, Phân biệt Tài trợ với Từ thiện & Ưu – Nhược điểm',
      summary: 'Bản chất thương mại – truyền thông của hoạt động tài trợ (Sponsorship), phân biệt Tài trợ vs Từ thiện (Philanthropy), 5 lý do thực hiện và phân tích ưu/nhược điểm.',
      contentText: `# Bài 7.1: Khái niệm Tài trợ, Lý do Thực hiện, Phân biệt Tài trợ với Từ thiện & Ưu – Nhược điểm

## 1. Khái niệm Tài trợ (Sponsorship) & Ranh giới với Từ thiện (Philanthropy)

**Tài trợ (Corporate Sponsorship)** là thỏa thuận hợp tác song phương có tính chiến lược, trong đó doanh nghiệp (*Nhà tài trợ — Sponsor*) cung cấp nguồn lực (tiền mặt, sản phẩm/hiện vật — *In-kind*, dịch vụ hoặc nhân lực chuyên môn) cho một sự kiện, tổ chức, cá nhân hay chương trình cộng đồng (*Bên nhận tài trợ — Sponsee*) để **đổi lại các quyền lợi truyền thông, định vị hình ảnh và gắn kết công chúng mục tiêu** được quy định rõ trong hợp đồng.

Cần phân biệt rạch ròi giữa **Tài trợ (Sponsorship)** và **Từ thiện thuần túy (Philanthropy / Charity)**:
- **Từ thiện (Philanthropy):** Cho đi vô điều kiện vì lòng nhân ái và trách nhiệm xã hội, không đòi hỏi quyền lợi gắn logo hay đo lường doanh số.
- **Tài trợ (Sponsorship):** Là một khoản **đầu tư PR – Marketing có mục tiêu và đo lường hiệu quả (ROI/ROO)**, dựa trên nguyên tắc đôi bên cùng có lợi (*Win–Win*).

## 2. Năm lý do doanh nghiệp đầu tư vào Hoạt động Tài trợ

1. **Chuyển giao hình ảnh & Giá trị cảm xúc (Image Transfer):** Khi một ngân hàng tài trợ giải chạy Marathon quốc tế, hình ảnh *năng động, bền bỉ, khỏe mạnh* của giải chạy sẽ tự nhiên chuyển giao sang thương hiệu ngân hàng.
2. **Tiếp cận đúng tệp công chúng mục tiêu trong trạng thái tích cực:** Thay vì cắt ngang trải nghiệm người xem như quảng cáo pop-up, tài trợ xuất hiện khi công chúng đang hào hứng thưởng thức thể thao, âm nhạc hoặc học thuật.
3. **Vượt qua sự bão hòa quảng cáo (Ad Fatigue) và rào cản pháp lý:** Đặc biệt hữu ích với các ngành hàng bị hạn chế quảng cáo truyền thống hoặc nhóm khách hàng trẻ dùng trình chặn quảng cáo.
4. **Tạo cơ hội chiêu đãi đối tác & Gắn kết nội bộ (Hospitality):** Vé VIP, khu vực đón tiếp riêng tại sự kiện tài trợ là công cụ chăm sóc khách hàng chiến lược và truyền tự hào cho nhân viên.
5. **Thể hiện trách nhiệm công dân doanh nghiệp (CSR):** Tài trợ học bổng giáo dục, bảo tồn di sản, khởi nghiệp sinh viên giúp xây dựng thiện cảm sâu sắc với cộng đồng và cơ quan quản lý.

## 3. Phân tích Ưu điểm và Nhược điểm (Rủi ro) của Hoạt động Tài trợ

| Ưu điểm nổi bật | Nhược điểm & Rủi ro cần kiểm soát |
| :--- | :--- |
| Tạo thiện cảm tự nhiên, ít bị công chúng đề phòng hơn quảng cáo trực tiếp | **Rủi ro tai tiếng dây chuyền (Reputation Spillover):** Nếu vận động viên, nghệ sĩ hoặc ban tổ chức dính scandal, nhà tài trợ chịu vạ lây ngay lập tức |
| Khả năng phủ sóng đa kênh (logo trên báo chí, truyền hình, livestream, tại chỗ) | **Hiện tượng "Tiếp thị phục kích" (Ambush Marketing):** Đối thủ không bỏ tiền tài trợ nhưng tung chiến dịch ăn theo sự kiện để cướp sự chú ý |
| Linh hoạt hình thức đóng góp (tiền mặt hoặc hiện vật/dịch vụ sản phẩm) | **Khó đo lường hiệu quả trực tiếp** nếu chỉ dán logo thụ động mà không tổ chức hoạt động kích hoạt (*Activation*) |
| Gắn kết đồng thời nhiều nhóm công chúng (khách hàng, nhân viên, báo chí, chính phủ) | Chi phí tài trợ các sự kiện lớn thường cao và cần cam kết dài hạn nhiều mùa mới thấy rõ hiệu quả chuyển giao hình ảnh |

> [!EXAMPLE]
> **Tình huống thực tế 7.1 — Rủi ro "Tiếp thị phục kích" (Ambush Marketing) và Quyền độc quyền ngành hàng**
> Một thương hiệu đồ uống A chi 3 tỷ đồng làm Nhà tài trợ Kim cương cho một lễ hội âm nhạc sinh viên. Tuy nhiên, hợp đồng lại quên điều khoản **độc quyền ngành hàng (Category Exclusivity)** quanh khu vực cổng vào. Kết quả: đối thủ B thuê đội ngũ phát nước miễn phí ngay sát cổng check-in bên ngoài hàng rào với áo màu nổi bật, chiếm trọn hình ảnh check-in của hàng nghìn sinh viên với chi phí chỉ bằng 1/10!

> [!TIP]
> **Nguyên tắc "Tỷ lệ Kích hoạt 1:1" (Activation Ratio):** Đừng bao giờ chi 100% ngân sách chỉ để mua quyền dán logo lên backdrop! Các chuyên gia PR khuyến nghị chuẩn **1:1** — nếu chi 500 triệu mua gói tài trợ, hãy dành thêm ngân sách tương xứng để **kích hoạt tài trợ** (gian hàng trải nghiệm, nội dung PR báo chí, minigame tương tác) mới tạo ra dấu ấn thực sự.
> Nguồn: Tham khảo chiến lược tài trợ và truyền thông marketing tích hợp tại [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prm_i07_art2',
      moduleId: 'prm_m07',
      itemType: 'ARTICLE',
      title: 'Bài 7.2: Quy trình 5 Bước Thực hiện Hoạt động Tài trợ & Công thức Đo lường Sponsorship ROI',
      summary: '5 bước triển khai tài trợ chuyên nghiệp (thẩm định sự phù hợp, đàm phán điều khoản đạo đức Morality Clause, kích hoạt 360 độ) và công thức KaTeX tính Sponsorship ROI.',
      contentText: `# Bài 7.2: Quy trình 5 Bước Thực hiện Hoạt động Tài trợ & Công thức Đo lường Sponsorship ROI

## 1. Quy trình 5 bước triển khai Hoạt động Tài trợ Chuyên nghiệp

Để mỗi đồng ngân sách tài trợ sinh lời cả về uy tín lẫn mục tiêu kinh doanh, phòng PR triển khai theo **5 bước chặt chẽ**:

1. **Bước 1 — Thiết lập tiêu chí & Thẩm định độ phù hợp (Fit & Due Diligence):** Kiểm tra 3 độ khớp: *(1) Độ khớp công chúng mục tiêu (Audience Fit)*, *(2) Độ khớp giá trị thương hiệu (Brand Value Fit)*, và *(3) Uy tín pháp lý/lịch sử của ban tổ chức*.
2. **Bước 2 — Đàm phán gói quyền lợi & Ký hợp đồng chặt chẽ:** Không chỉ dừng ở vị trí logo, phải đàm phán rõ:
   - **Độc quyền ngành hàng (Category Exclusivity):** Cam kết không nhận tài trợ từ đối thủ trực tiếp.
   - **Quyền sử dụng hình ảnh & Nội dung PR:** Quyền đăng bài trên kênh ban tổ chức, quyền phát biểu trên sân khấu, quyền đặt gian hàng trải nghiệm và thu thập dữ liệu khách tham dự (có sự đồng ý).
   - **Điều khoản Đạo đức (Morality Clause):** Cho phép nhà tài trợ đơn phương chấm dứt hợp đồng và bảo vệ danh tiếng nếu bên nhận tài trợ hoặc đại sứ sự kiện vi phạm pháp luật/đạo đức nghiêm trọng.
3. **Bước 3 — Lập kế hoạch Kích hoạt Tài trợ (Sponsorship Activation):** Thiết kế chuỗi hoạt động tương tác thực tế tại sự kiện, chiến dịch truyền thông báo chí – mạng xã hội song hành và chương trình mời khách hàng VIP tham dự.
4. **Bước 4 — Giám sát thực thi quyền lợi (Fulfillment Audit):** Cử nhân sự PR kiểm tra thực địa đảm bảo logo đúng chuẩn nhận diện, MC đọc đúng tên thương hiệu, bài đăng đúng tiến độ và chụp ảnh nghiệm thu toàn bộ hạng mục.
5. **Bước 5 — Đo lường hiệu quả (ROO & ROI) & Quyết định tái ký:** Đánh giá cả mục tiêu truyền thông (**ROO — Return on Objectives**: tăng nhận diện, thiện cảm, tỷ lệ nhắc tên) lẫn hiệu quả tài chính (**Sponsorship ROI**).

## 2. Công thức Đo lường Lợi tức Đầu tư Tài trợ (Sponsorship ROI — KaTeX)

Gọi $C_{fee}$ là phí mua gói tài trợ, $C_{act}$ là chi phí kích hoạt truyền thông/gian hàng đi kèm, và $V_{total}$ là tổng giá trị thu được có thể quy đổi (doanh thu trực tiếp tại/sau sự kiện + giá trị danh sách khách hàng tiềm năng chất lượng + giá trị truyền thông tự nhiên quy đổi thận trọng):

$$ROI_{sponsor} = \frac{V_{total} - (C_{fee} + C_{act})}{C_{fee} + C_{act}} \times 100\%$$

> [!EXAMPLE]
> **Ví dụ tính toán 7.2 — Đo lường Sponsorship ROI cho gói tài trợ Giải chạy Sinh viên**
> Một thương hiệu giày thể thao chi phí mua gói tài trợ Vàng $C_{fee} = 300\text{ triệu VNĐ}$ và chi phí kích hoạt gian hàng thử giày + chiến dịch PR $C_{act} = 200\text{ triệu VNĐ}$ (Tổng đầu tư = $500\text{ triệu VNĐ}$). Sau giải chạy, thương hiệu ghi nhận:
> - Lợi nhuận gộp từ doanh số bán giày trực tiếp tại sự kiện và mã giảm giá riêng cho runner: $450\text{ triệu VNĐ}$.
> - Giá trị quy đổi từ 4.000 khách hàng đăng ký thành viên mới chất lượng và độ phủ truyền thông đo lường được: $300\text{ triệu VNĐ}$.
> - Tổng giá trị thu được: $V_{total} = 450 + 300 = 750\text{ triệu VNĐ}$.
> - **Tính toán Sponsorship ROI:**
> $$ROI_{sponsor} = \frac{750 - 500}{500} \times 100\% = \mathbf{+50\%}$$
> Kèm theo kết quả khảo sát nhận diện thương hiệu tăng 22% (ROO), ban lãnh đạo có đủ cơ sở dữ liệu vững chắc để quyết định tái ký tài trợ mùa tiếp theo.

> [!WARNING]
> **Cảnh báo rủi ro đạo đức khi thiếu Điều khoản Đạo đức (Morality Clause — CLO5):** Trong môi trường mạng xã hội nhạy cảm hiện nay, ký hợp đồng tài trợ cho KOL/người nổi tiếng hoặc sự kiện giải trí mà không có *Morality Clause* là lỗ hổng pháp lý cực lớn. Khi đối tác vướng scandal, nhà tài trợ vừa bị công chúng kêu gọi tẩy chay, vừa bị ràng buộc hợp đồng không thể rút lui kịp thời.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prm_i07_video',
      moduleId: 'prm_m07',
      itemType: 'VIDEO',
      title: 'Video Chương 7: How Sponsorship Works — Cơ chế Chuyển giao Hình ảnh & Chiến lược Tài trợ',
      summary: 'Video học thuật của GS. T. Bettina Cornwell phân tích cơ chế hoạt động của tài trợ doanh nghiệp, chuyển giao hình ảnh thương hiệu và kích hoạt tài trợ.',
      externalUrl: 'https://www.youtube.com/watch?v=IUFBNUtjQD4',
      contentText: '',
      config: {},
      estimatedMinutes: 7,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prm_i07_flashcards',
      moduleId: 'prm_m07',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 7: Hoạt động Tài trợ của Doanh nghiệp (6 thẻ)',
      summary: 'Ôn tập Tài trợ vs Từ thiện, Image Transfer, Ambush Marketing, Category Exclusivity, Morality Clause và Activation.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'prm_i07_fc1', front: 'Điểm khác biệt căn bản giữa Tài trợ (Sponsorship) và Từ thiện thuần túy (Philanthropy)?', back: 'Từ thiện là đóng góp vô điều kiện vì mục đích nhân đạo; Tài trợ là khoản đầu tư PR – Marketing song phương có hợp đồng quyền lợi truyền thông rõ ràng và đo lường ROI/ROO.', hint: 'Vô điều kiện vs Đầu tư song phương có quyền lợi.' },
          { id: 'prm_i07_fc2', front: 'Cơ chế "Chuyển giao Hình ảnh" (Image Transfer) trong tài trợ nghĩa là gì?', back: 'Là hiện tượng các thuộc tính cảm xúc tích cực của sự kiện/nhân vật được tài trợ (ví dụ: khỏe mạnh, sáng tạo, nhân văn) tự nhiên gắn kết và lan tỏa sang hình ảnh thương hiệu nhà tài trợ.', hint: 'Mượn uy tín và cảm xúc đẹp của sự kiện sang thương hiệu.' },
          { id: 'prm_i07_fc3', front: 'Tiếp thị phục kích (Ambush Marketing) trong hoạt động tài trợ là gì?', back: 'Là hành vi đối thủ cạnh tranh KHÔNG bỏ tiền mua gói tài trợ nhưng tung các hoạt động ăn theo sự kiện để cướp sự chú ý của công chúng và làm loãng quyền lợi của nhà tài trợ chính thức.', hint: 'Ăn theo sự kiện mà không trả phí tài trợ.' },
          { id: 'prm_i07_fc4', front: 'Điều khoản Đạo đức (Morality Clause) trong hợp đồng tài trợ dùng để làm gì?', back: 'Cho phép nhà tài trợ đơn phương chấm dứt hợp đồng hoặc gỡ bỏ liên kết hình ảnh nếu bên nhận tài trợ/đại sứ vướng bê bối pháp lý hoặc vi phạm đạo đức nghiêm trọng.', hint: 'Lá chắn pháp lý bảo vệ danh tiếng nhà tài trợ.' },
          { id: 'prm_i07_fc5', front: 'Kích hoạt tài trợ (Sponsorship Activation) có vai trò gì?', back: 'Là các hoạt động truyền thông, gian hàng trải nghiệm và tương tác cộng đồng đi kèm gói tài trợ nhằm biến quyền dán logo thụ động thành trải nghiệm sống động và đo lường được.', hint: 'Biến tài trợ thụ động thành tương tác chủ động.' },
          { id: 'prm_i07_fc6', front: 'Điều khoản Độc quyền Ngành hàng (Category Exclusivity) giúp nhà tài trợ bảo vệ quyền lợi gì?', back: 'Ngăn chặn ban tổ chức nhận thêm tài trợ từ các đối thủ cạnh tranh trực tiếp trong cùng lĩnh vực kinh doanh tại sự kiện đó.', hint: 'Không xuất hiện đối thủ cùng ngành tại cùng một sự kiện.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prm_i07_quiz',
      moduleId: 'prm_m07',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 7: Hoạt động Tài trợ của Doanh nghiệp (6 câu • 10 phút)',
      summary: 'Kiểm tra bản chất tài trợ, Ambush Marketing, Morality Clause, quy trình 5 bước và tính Sponsorship ROI.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prm_q07_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 7',
            content: 'Hiện tượng một đối thủ cạnh tranh không chi tiền tài trợ nhưng cố tình tổ chức hoạt động ăn theo bên ngoài sự kiện để thu hút sự chú ý của khán giả và làm loãng quyền lợi của nhà tài trợ chính thức gọi là gì?',
            options: [
              { id: 'a', text: 'Tiếp thị phục kích (Ambush Marketing)' },
              { id: 'b', text: 'Truyền thông nội bộ (Internal PR)' },
              { id: 'c', text: 'Tài trợ hiện vật (In-kind Sponsorship)' },
              { id: 'd', text: 'Báo cáo phát triển bền vững (ESG)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Ambush Marketing là rủi ro phổ biến trong các sự kiện lớn mà nhà tài trợ phải phòng ngừa bằng điều khoản độc quyền và truyền thông kích hoạt mạnh.',
          },
          {
            id: 'prm_q07_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 7',
            content: 'Điều khoản nào trong hợp đồng tài trợ cho phép doanh nghiệp chấm dứt hợp tác để bảo vệ danh tiếng nếu bên nhận tài trợ hoặc đại sứ hình ảnh vướng vào bê bối đạo đức/pháp lý nghiêm trọng?',
            options: [
              { id: 'a', text: 'Điều khoản Đạo đức (Morality Clause)' },
              { id: 'b', text: 'Điều khoản Incoterms 2020' },
              { id: 'c', text: 'Điều khoản Gia công quốc tế' },
              { id: 'd', text: 'Điều khoản miễn kiểm tra chất lượng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Morality Clause là lá chắn pháp lý thiết yếu giúp nhà tài trợ rút lui hợp pháp khi đối tác dính scandal gây tổn hại hình ảnh thương hiệu.',
          },
          {
            id: 'prm_q07_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 7',
            content: 'Tại sao các chuyên gia PR khẳng định việc chỉ trả tiền mua gói tài trợ để in logo lên backdrop mà không dành ngân sách cho "Kích hoạt tài trợ" (Sponsorship Activation) thường mang lại hiệu quả rất thấp?',
            options: [
              { id: 'a', text: 'Vì công chúng hiếm khi ghi nhớ hay cảm nhận giá trị thương hiệu chỉ từ một chiếc logo tĩnh; các hoạt động trải nghiệm và PR đi kèm mới tạo kết nối cảm xúc thực sự' },
              { id: 'b', text: 'Vì pháp luật cấm in logo doanh nghiệp trên backdrop sự kiện' },
              { id: 'c', text: 'Vì các sự kiện luôn tắt đèn khu vực đặt backdrop' },
              { id: 'd', text: 'Vì hoạt động kích hoạt tài trợ không cần bất kỳ kế hoạch nào' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Logo thụ động dễ bị "mù quảng cáo" bỏ qua; Activation (gian hàng trải nghiệm, minigame, nội dung PR) mới biến quyền tài trợ thành giá trị cảm xúc và dữ liệu.',
          },
          {
            id: 'prm_q07_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 7',
            content: 'Khi thẩm định một lời mời tài trợ, tiêu chí "Độ khớp giá trị thương hiệu" (Brand Value Fit) yêu cầu nhà quản trị PR kiểm tra điều gì?',
            options: [
              { id: 'a', text: 'Sự tương đồng giữa hình ảnh, giá trị cốt lõi và tệp công chúng của sự kiện với định vị mà thương hiệu đang theo đuổi' },
              { id: 'b', text: 'Gói tài trợ có giá tiền rẻ nhất thị trường bất kể nội dung sự kiện là gì' },
              { id: 'c', text: 'Ban tổ chức có quen biết cá nhân với nhân viên phòng PR hay không' },
              { id: 'd', text: 'Sự kiện có tổ chức gần trụ sở văn phòng công ty hay không' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Độ khớp về công chúng và giá trị là điều kiện tiên quyết để cơ chế chuyển giao hình ảnh (Image Transfer) diễn ra tự nhiên và thuyết phục.',
          },
          {
            id: 'prm_q07_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 7',
            content: 'Doanh nghiệp đầu tư 250 triệu VNĐ mua gói tài trợ và 150 triệu VNĐ cho hoạt động kích hoạt truyền thông (tổng chi phí 400 triệu VNĐ). Tổng giá trị quy đổi thu được từ doanh số trực tiếp và giá trị khách hàng/truyền thông sau sự kiện đạt 560 triệu VNĐ. Chỉ số Sponsorship ROI bằng bao nhiêu?',
            options: [
              { id: 'a', text: '+40%' },
              { id: 'b', text: '+56%' },
              { id: 'c', text: '+124%' },
              { id: 'd', text: '+25%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Sponsorship ROI = ((560 - 400) / 400) × 100% = (160 / 400) × 100% = +40%.',
          },
          {
            id: 'prm_q07_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 7',
            content: 'Một thương hiệu thực phẩm hữu cơ hướng tới các gia đình trẻ quan tâm sức khỏe nhận được hai lời mời tài trợ cùng mức phí: (1) Giải chạy bộ gia đình cuối tuần, và (2) Giải đua xe mạo hiểm đêm khuya có nhà tài trợ rượu bia. Lựa chọn chiến lược nào đúng nguyên tắc PR?',
            options: [
              { id: 'a', text: 'Chọn tài trợ Giải chạy bộ gia đình vì khớp tuyệt đối tệp công chúng mục tiêu và giá trị sống khỏe, đồng thời tránh xung đột hình ảnh với đồ uống có cồn' },
              { id: 'b', text: 'Chọn Giải đua xe đêm khuya vì âm thanh náo nhiệt hơn' },
              { id: 'c', text: 'Tài trợ nửa tiền cho cả hai giải mà không cần kích hoạt truyền thông' },
              { id: 'd', text: 'Từ chối cả hai vì doanh nghiệp thực phẩm không bao giờ nên làm tài trợ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Giải chạy gia đình tạo ra sự chuyển giao hình ảnh (Image Transfer) hoàn hảo với định vị hữu cơ – sức khỏe và khớp đúng tệp khách hàng gia đình trẻ.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    {
      ...baseItem,
      id: 'prm_i07_group_plan',
      moduleId: 'prm_m07',
      itemType: 'ASSIGNMENT',
      title: 'Bài tập Nhóm (10% — Rubric Làm việc nhóm): Xây dựng Kế hoạch PR 10 Bước & Thông cáo Báo chí',
      summary: 'Đánh giá Làm việc nhóm theo đúng Rubric Đề cương 075414 (5 tiêu chí: 15% – 15% – 20% – 20% – 30%) thiết kế kế hoạch PR, Message House và Thông cáo báo chí (CLO1–CLO5).',
      contentText: `### Đề bài Thực hành Nhóm: Kế hoạch PR 10 Bước, Message House & Thông cáo Báo chí (Trọng số 10%)

- **Chuẩn đầu ra đánh giá:** CLO1, CLO2, CLO3, CLO4, CLO5.
- **Mức dùng AI: AI-1** (Được dùng AI hỗ trợ kiểm tra ngữ pháp, gợi ý khung bảng Gantt hoặc rà soát lỗi chính tả Thông cáo báo chí; nhóm tự chọn doanh nghiệp thật, tự phân tích công chúng, tự viết Message House & Press Release và ghi rõ mục *Khai báo sử dụng AI*).

#### Yêu cầu sản phẩm (Nộp 01 file PDF 6–8 trang kèm biên bản phân công nhóm):
1. **Phân tích bối cảnh & Khung Kế hoạch PR 10 bước (CLO3, CLO4):** Chọn 01 thương hiệu thật tại Việt Nam, trình bày ngắn gọn đủ 10 bước lập kế hoạch PR (vấn đề, mục tiêu SMART, công chúng mục tiêu, chiến lược, chiến thuật PESO, lịch trình, ngân sách và dự phòng rủi ro).
2. **Thiết kế Ngôi nhà Thông điệp — Message House (CLO2):** 1 Thông điệp Ô dù + 3 Trụ cột + Bằng chứng xác thực (Proof Points).
3. **Soạn thảo 01 Thông cáo Báo chí chuẩn Kim tự tháp ngược (1 trang A4):** Có Tiêu đề giàu News Values, Lead 5W1H, 2 trích dẫn (Quotes), Boilerplate và Media Contact.
4. **Đề xuất 01 Hoạt động Sự kiện hoặc Tài trợ đi kèm & Khai báo AI-1 (CLO5):** Nêu rõ phương án kích hoạt (Activation), tiêu chí đạo đức truyền thông và bảng phân công đóng góp thành viên.`,
      config: {
        maxPoints: 10,
        submissionHint: 'Nộp link Google Drive / PDF (chế độ công khai xem) gồm Kế hoạch PR 10 bước, Thông cáo báo chí, Biên bản họp nhóm và Khai báo AI-1.',
        rubric: [
          {
            criterion: 'Thời gian tham gia họp nhóm đầy đủ (Tiêu chí 1)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Các thành viên tham gia đầy đủ các buổi họp nhóm có biên bản điểm danh và phân công rõ ràng.',
          },
          {
            criterion: 'Thái độ tham gia tích cực & Kết nối nhóm (Tiêu chí 2)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Thể hiện tinh thần hợp tác tôn trọng, lắng nghe, hỗ trợ lẫn nhau trong quá trình nghiên cứu và biên soạn.',
          },
          {
            criterion: 'Ý kiến đóng góp sáng tạo & hữu ích (Tiêu chí 3)',
            weightPercent: 20,
            maxPoints: 2.0,
            description: 'Ý tưởng chiến lược PR, thông điệp Message House và phương án sự kiện/tài trợ sáng tạo, bám sát insight công chúng.',
          },
          {
            criterion: 'Thời gian giao nộp sản phẩm đúng hạn (Tiêu chí 4)',
            weightPercent: 20,
            maxPoints: 2.0,
            description: 'Hoàn thành và nộp bài đúng tiến độ quy định, đầy đủ các hạng mục và mục Khai báo sử dụng AI-1.',
          },
          {
            criterion: 'Chất lượng sản phẩm giao nộp & Tính chuẩn mực PR (Tiêu chí 5)',
            weightPercent: 30,
            maxPoints: 3.0,
            description: 'Kế hoạch 10 bước logic chặt chẽ (CLO3–CLO4), Thông cáo báo chí đạt chuẩn Kim tự tháp ngược và tuân thủ đạo đức truyền thông (CLO5).',
          },
        ],
      },
      estimatedMinutes: 60,
      sortOrder: 5,
    },

    // =========================================================================
    // CHƯƠNG 8: KHỦNG HOẢNG & QUẢN LÝ KHỦNG HOẢNG TRUYỀN THÔNG (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prm_i08_art1',
      moduleId: 'prm_m08',
      itemType: 'ARTICLE',
      title: 'Bài 8.1: Bản chất, Đặc thù Khủng hoảng Truyền thông & Thuyết Ứng phó Khủng hoảng Tình huống (SCCT)',
      summary: 'Phân biệt sự cố và khủng hoảng truyền thông, 5 đặc thù cốt lõi, phân loại khủng hoảng theo Thuyết SCCT của W. Timothy Coombs và chọn chiến lược ứng phó chuẩn.',
      contentText: `# Bài 8.1: Bản chất, Đặc thù Khủng hoảng Truyền thông & Thuyết Ứng phó Khủng hoảng Tình huống (SCCT)

## 1. Khái niệm và 5 đặc thù cốt lõi của Khủng hoảng Truyền thông

**Khủng hoảng truyền thông (PR Crisis)** là một sự kiện bất ngờ, nghiêm trọng, đe dọa trực tiếp đến **an toàn công chúng, uy tín danh tiếng, giá trị tài chính và sự tồn vong của tổ chức**, đòi hỏi phải đưa ra quyết định truyền thông chính xác trong áp lực thời gian cực ngắn. Cần phân biệt **Sự cố thông thường (Issue/Incident)** — có thể xử lý nội bộ trong quy trình CSKH — với **Khủng hoảng (Crisis)** khi sự việc bùng phát rộng rãi trên báo chí và mạng xã hội vượt tầm kiểm soát thông thường.

Mọi cuộc khủng hoảng truyền thông đều mang **5 đặc thù nguy hiểm**:
1. **Tính bất ngờ & Tốc độ lan truyền cấp số nhân:** Trong kỷ nguyên TikTok và Facebook, một video 30 giây quay lỗi sản phẩm có thể đạt 1 triệu lượt xem chỉ trong 2 giờ (*"Thời gian vàng phản hồi rút ngắn từ 24 giờ xuống còn 1–4 giờ"*).
2. **Áp lực thông tin thiếu hụt:** Giai đoạn đầu khủng hoảng, thông tin nội bộ thường hỗn loạn trong khi báo chí và cộng đồng mạng đòi câu trả lời ngay lập tức.
3. **Tâm lý đám đông & Hiệu ứng tẩy chay (Cancel Culture):** Công chúng dễ phản ứng theo cảm xúc bức xúc, đặc biệt khi thấy thương hiệu có dấu hiệu im lặng, kiêu ngạo hoặc đổ lỗi cho khách hàng.
4. **Hiệu ứng vết dầu loang:** Khủng hoảng của 1 chi nhánh hoặc 1 sản phẩm có thể kéo sụp doanh số toàn bộ hệ sinh thái thương hiệu và làm lao dốc giá cổ phiếu.
5. **Vừa là nguy cơ, vừa là phép thử bản lĩnh (Nguy – Cơ):** Doanh nghiệp xử lý minh bạch, nhân văn (như vụ Tylenol của Johnson & Johnson năm 1982) có thể biến khủng hoảng thành biểu tượng đạo đức kinh doanh được kính trọng hàng thập kỷ.

## 2. Thuyết Ứng phó Khủng hoảng Tình huống (SCCT — W. Timothy Coombs)

**SCCT (Situational Crisis Communication Theory)** là học thuyết chuẩn mực toàn cầu giúp nhà quản trị PR chọn đúng chiến lược phản hồi dựa trên **mức độ quy kết trách nhiệm của công chúng** đối với doanh nghiệp:

| Nhóm khủng hoảng (Theo SCCT) | Mức độ trách nhiệm quy kết | Ví dụ thực tế | Chiến lược ứng phó tối ưu |
| :--- | :---: | :--- | :--- |
| **1. Nhóm Nạn nhân (Victim Cluster)** | Rất thấp | Thiên tai, tin đồn thất thiệt ác ý, bị tấn công mạng phá hoại, sản phẩm bị kẻ xấu đầu độc bên ngoài | **Phủ nhận minh bạch / Làm rõ sự thật** kèm thông tin bảo vệ khách hàng và phối hợp cơ quan công an |
| **2. Nhóm Tai nạn (Accidental Cluster)** | Trung bình | Lỗi kỹ thuật dây chuyền ngoài ý muốn, tai nạn vận hành không cố ý | **Giảm nhẹ & Minh bạch khắc phục:** Giải thích nguyên nhân khách quan, cam kết sửa lỗi và hỗ trợ người bị hại |
| **3. Nhóm Có thể phòng ngừa (Preventable Cluster)** | **Rất cao** | Sai phạm quản trị cố ý, gian lận chất lượng, vi phạm an toàn thực phẩm, phát ngôn xúc phạm khách hàng | **Tái thiết (Rebuild) — Xin lỗi chân thành vô điều kiện, nhận trách nhiệm, thu hồi/bồi thường thỏa đáng và cải tổ tận gốc** |

> [!EXAMPLE]
> **Tình huống thực tế 8.1 — Bài học đối lập giữa "Đổ lỗi" và "Tái thiết" (Rebuild)**
> - **Cách xử lý sai (Đổ lỗi):** Một hãng hàng không bị quay clip đối xử thô bạo với hành khách trên máy bay, nhưng tuyên bố đầu tiên của CEO lại dùng từ ngữ lạnh lùng biện minh nhân viên "làm đúng quy trình". Làn sóng phẫn nộ bùng nổ toàn cầu khiến vốn hóa bốc hơi gần 1 tỷ USD chỉ trong 1 ngày.
> - **Cách xử lý chuẩn SCCT (Tái thiết):** Khi nhận ra khủng hoảng thuộc nhóm *Preventable*, doanh nghiệp phải lập tức đứng ra xin lỗi vô điều kiện nạn nhân, đình chỉ cá nhân sai phạm, công bố thay đổi chính sách cụ thể và bồi thường thỏa đáng — đặt **con người lên trên quy trình**.

> [!TIP]
> **Công thức 3C vàng trong phát ngôn khủng hoảng đầu tiên (Holding Statement):** Khi mới nổ ra sự việc và chưa có đủ kết luận điều tra, hãy phát ngay thông cáo tạm thời theo quy tắc **3C**: **Concern** (Thể hiện sự quan tâm chân thành tới người bị ảnh hưởng) + **Control** (Khẳng định doanh nghiệp đã vào cuộc kiểm soát tình hình) + **Commitment** (Cam kết điều tra minh bạch và cập nhật mốc giờ tiếp theo).
> Nguồn: Tham khảo quản trị khủng hoảng truyền thông tại [Business Communication for Success (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success) và [OpenStax — Business Ethics](https://openstax.org/details/books/business-ethics).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prm_i08_art2',
      moduleId: 'prm_m08',
      itemType: 'ARTICLE',
      title: 'Bài 8.2: Quy trình Quản trị Khủng hoảng 3 Giai đoạn (Trước – Trong – Sau) & Xử lý Khủng hoảng Mạng xã hội',
      summary: 'Những việc cần làm Trước – Trong – Sau khủng hoảng, cấu trúc Ban chỉ đạo khủng hoảng (CMT), quản trị khủng hoảng trên mạng xã hội và công thức Net Sentiment Score.',
      contentText: `# Bài 8.2: Quy trình Quản trị Khủng hoảng 3 Giai đoạn (Trước – Trong – Sau) & Xử lý Khủng hoảng Mạng xã hội

## 1. Quy trình toàn diện 3 giai đoạn: Trước – Trong – Sau Khủng hoảng

### Giai đoạn 1: Trước khủng hoảng (Pre-Crisis — Phòng ngừa & Chuẩn bị)
- **Xây dựng Bản đồ Rủi ro (Risk Register):** Liệt kê 10 rủi ro dễ xảy ra nhất của ngành hàng (ngộ độc thực phẩm, rò rỉ dữ liệu, lỗi giao hàng, phát ngôn nhân sự...) kèm cấp độ cảnh báo.
- **Thành lập Ban Chỉ đạo Khủng hoảng (Crisis Management Team — CMT):** Gồm CEO, Giám đốc PR, Pháp chế, Vận hành/Kỹ thuật và Nhân sự — phân định rõ **1 Người phát ngôn duy nhất (One Voice Policy)** để tránh phát ngôn đá nhau.
- **Soạn sẵn Sổ tay Khủng hoảng (Crisis Playbook) & Trang web chờ (Dark Site):** Chuẩn bị sẵn mẫu *Holding Statement*, danh bạ khẩn cấp và tổ chức diễn tập mô phỏng khủng hoảng định kỳ mỗi năm.
- **Tích lũy "Ngân hàng Thiện cảm" (Goodwill Bank):** Thường xuyên làm tốt CSR, minh bạch chất lượng và giữ quan hệ chân thành với báo chí từ lúc bình yên.

### Giai đoạn 2: Trong khủng hoảng (During Crisis — Phản ứng nhanh & Kiểm soát thiệt hại)
1. **Phản hồi trong "Giờ Vàng" (Golden Hour — 1 đến 4 giờ đầu):** Không im lặng trốn tránh để "khoảng trống thông tin" bị tin đồn và thuyết âm mưu lấp đầy.
2. **Đặt an toàn & quyền lợi công chúng lên vị trí số 1:** Thu hồi ngay lô hàng nghi lỗi, hỗ trợ y tế/tài chính cho người bị ảnh hưởng trước khi bàn đến thiệt hại kinh tế.
3. **Thông tin một đầu mối, nhất quán và minh bạch:** Cập nhật tiến độ xử lý liên tục trên Website/Fanpage chính thức và với báo chí; đồng thời cập nhật cho nhân viên nội bộ để họ không trả lời sai lệch.
4. **Ứng xử văn minh trên Mạng xã hội:** Tuyệt đối **không xóa bình luận góp ý thật một cách thô bạo** (kích hoạt *Hiệu ứng Streisand* khiến cộng đồng chụp màn hình lan truyền mạnh hơn), **không cãi tay đôi với cư dân mạng** và tách riêng các yêu cầu cụ thể sang tin nhắn trực tiếp để giải quyết dứt điểm.

### Giai đoạn 3: Sau khủng hoảng (Post-Crisis — Phục hồi & Rút kinh nghiệm)
- **Thực hiện đầy đủ mọi cam kết đã hứa:** Công bố kết quả khắc phục, chứng nhận kiểm định lại để khôi phục niềm tin.
- **Theo dõi chỉ số Cảm xúc Thảo luận Ròng (Net Sentiment Score — NSS):**

$$NSS = \frac{N_{positive} - N_{negative}}{N_{positive} + N_{neutral} + N_{negative}} \times 100\%$$

- **Họp tổng kết rút kinh nghiệm (Post-Mortem Review):** Cập nhật lại quy trình vận hành và *Crisis Playbook* để lỗi không bao giờ tái diễn.

> [!EXAMPLE]
> **Ví dụ tính toán 8.2 — Theo dõi đà phục hồi danh tiếng sau khủng hoảng bằng Net Sentiment Score (NSS)**
> Trong tuần cao điểm khủng hoảng lỗi giao hàng dịp sale lớn, công cụ Social Listening ghi nhận $10.000$ thảo luận về thương hiệu: $1.200$ tích cực, $2.800$ trung tính và $6.000$ tiêu cực.
> - **NSS tuần khủng hoảng:** $NSS_1 = \frac{1.200 - 6.000}{10.000} \times 100\% = \mathbf{-48\%}$ (Báo động đỏ).
> - Sau khi thương hiệu công bố xin lỗi minh bạch, hoàn phí vận chuyển và nâng cấp đối tác giao hàng, sau 3 tuần ghi nhận $8.000$ thảo luận gồm $4.400$ tích cực, $2.400$ trung tính và $1.200$ tiêu cực:
> - **NSS tuần phục hồi:** $NSS_2 = \frac{4.400 - 1.200}{8.000} \times 100\% = \mathbf{+40\%}$ — khẳng định chiến lược tái thiết đã thành công đảo chiều dư luận!

> [!WARNING]
> **Cảnh báo "Hiệu ứng Streisand" (Streisand Effect) trên mạng xã hội:** Nỗ lực dùng quyền lực ép xóa bài đăng phản ánh sự thật hoặc khóa bình luận hàng loạt thường phản tác dụng, thu hút sự chú ý của đám đông gấp 10 lần và biến một sự cố nhỏ thành cuộc khủng hoảng tẩy chay toàn quốc.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prm_i08_video',
      moduleId: 'prm_m08',
      itemType: 'VIDEO',
      title: 'Video Chương 8: Crisis Communication — Chiến lược & Chiến thuật Quản lý Khủng hoảng PR',
      summary: 'Video phân tích quy trình quản trị khủng hoảng truyền thông bài bản từ chuẩn bị Crisis Playbook, phản hồi giờ vàng đến phục hồi danh tiếng.',
      externalUrl: 'https://www.youtube.com/watch?v=BQDY9JaJmP8',
      contentText: '',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prm_i08_flashcards',
      moduleId: 'prm_m08',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 8: Khủng hoảng & Quản lý Khủng hoảng Truyền thông (6 thẻ)',
      summary: 'Ôn tập SCCT (3 nhóm khủng hoảng), Holding Statement 3C, One Voice Policy, Streisand Effect và Net Sentiment Score.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'prm_i08_fc1', front: 'Ba nhóm khủng hoảng trong Thuyết SCCT (W. Timothy Coombs) là gì?', back: '1) Nhóm Nạn nhân (Victim — trách nhiệm thấp), 2) Nhóm Tai nạn (Accidental — trách nhiệm trung bình), 3) Nhóm Có thể phòng ngừa (Preventable — trách nhiệm rất cao, bắt buộc dùng chiến lược Tái thiết/Xin lỗi vô điều kiện).', hint: 'Victim – Accidental – Preventable.' },
          { id: 'prm_i08_fc2', front: 'Quy tắc 3C trong thông cáo phản hồi đầu tiên (Holding Statement) là gì?', back: 'Concern (Thể hiện sự quan tâm chân thành), Control (Khẳng định đang kiểm soát/điều tra tình hình), và Commitment (Cam kết minh bạch và hẹn mốc cập nhật tiếp theo).', hint: 'Concern – Control – Commitment.' },
          { id: 'prm_i08_fc3', front: 'Chính sách "Một tiếng nói" (One Voice Policy) trong khủng hoảng có ý nghĩa gì?', back: 'Chỉ định duy nhất 1 người phát ngôn chính thức (hoặc đầu mối phát ngôn thống nhất từ Ban Chỉ đạo Khủng hoảng CMT) để đảm bảo mọi thông tin ra công chúng nhất quán, không mâu thuẫn.', hint: 'Tránh tình trạng mỗi lãnh đạo nói một kiểu.' },
          { id: 'prm_i08_fc4', front: 'Hiệu ứng Streisand (Streisand Effect) trên mạng xã hội cảnh báo điều gì cho người làm PR?', back: 'Nỗ lực che giấu, ép xóa bài phản ánh sự thật hoặc khóa bình luận thô bạo thường phản tác dụng, kích thích công chúng tò mò và lan truyền sự việc mạnh gấp nhiều lần.', hint: 'Càng cố bịt miệng che giấu, dư luận càng lan truyền mạnh.' },
          { id: 'prm_i08_fc5', front: 'Công thức tính Chỉ số Cảm xúc Thảo luận Ròng (Net Sentiment Score — NSS)?', back: 'NSS = [(Thảo luận tích cực - Thảo luận tiêu cực) / Tổng thảo luận (Tích cực + Trung tính + Tiêu cực)] × 100%. Biên độ từ -100% đến +100%.', hint: '(Positive - Negative) / Total.' },
          { id: 'prm_i08_fc6', front: 'Trang web chờ (Dark Site) trong giai đoạn chuẩn bị trước khủng hoảng dùng để làm gì?', back: 'Là một trang web thông tin khẩn cấp đã thiết kế sẵn ở chế độ ẩn; ngay khi khủng hoảng lớn xảy ra có thể kích hoạt trong vài phút để công bố thông cáo chính thức, đường dây nóng và cập nhật sự thật.', hint: 'Kênh thông tin khẩn cấp chuẩn bị sẵn ở chế độ ẩn.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prm_i08_quiz',
      moduleId: 'prm_m08',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 8: Khủng hoảng & Quản lý Khủng hoảng Truyền thông (6 câu • 10 phút)',
      summary: 'Kiểm tra thuyết SCCT, quy tắc 3C, quy trình Trước – Trong – Sau khủng hoảng, Hiệu ứng Streisand và tính NSS.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prm_q08_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 8',
            content: 'Theo Thuyết Ứng phó Khủng hoảng Tình huống (SCCT) của W. Timothy Coombs, một vụ bê bối do doanh nghiệp cố tình vi phạm quy trình an toàn thực phẩm thuộc nhóm khủng hoảng nào?',
            options: [
              { id: 'a', text: 'Nhóm Có thể phòng ngừa (Preventable Cluster — trách nhiệm quy kết rất cao)' },
              { id: 'b', text: 'Nhóm Nạn nhân (Victim Cluster)' },
              { id: 'c', text: 'Nhóm Thiên tai bất khả kháng' },
              { id: 'd', text: 'Nhóm Sự kiện quảng bá thương hiệu' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Sai phạm cố ý từ nội bộ quản trị thuộc nhóm Preventable Cluster, đòi hỏi chiến lược Tái thiết (Rebuild) với lời xin lỗi chân thành và bồi thường thỏa đáng.',
          },
          {
            id: 'prm_q08_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 8',
            content: 'Trong thông cáo phản hồi đầu tiên khi khủng hoảng vừa nổ ra (Holding Statement), quy tắc 3C bao gồm ba yếu tố nào?',
            options: [
              { id: 'a', text: 'Concern (Quan tâm) — Control (Kiểm soát) — Commitment (Cam kết minh bạch)' },
              { id: 'b', text: 'Conceal (Che giấu) — Cancel (Hủy bỏ) — Cut (Cắt liên lạc)' },
              { id: 'c', text: 'Cost (Chi phí) — Cash (Tiền mặt) — Credit (Tín dụng)' },
              { id: 'd', text: 'Click — Comment — Convert' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Holding Statement 3C giúp doanh nghiệp kịp thời lên tiếng trong Giờ Vàng mà không rơi vào bẫy kết luận vội vàng khi chưa đủ chứng cứ.',
          },
          {
            id: 'prm_q08_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 8',
            content: 'Tại sao việc doanh nghiệp vội vàng xóa hàng loạt bình luận phản ánh thật của khách hàng trên Fanpage khi xảy ra sự cố thường dẫn tới "Hiệu ứng Streisand"?',
            options: [
              { id: 'a', text: 'Vì hành động che giấu thô bạo khiến cộng đồng mạng phẫn nộ hơn, chụp màn hình lan truyền mạnh gấp nhiều lần sang các hội nhóm lớn' },
              { id: 'b', text: 'Vì xóa bình luận giúp khách hàng quên ngay lỗi sản phẩm trong 5 phút' },
              { id: 'c', text: 'Vì thuật toán mạng xã hội sẽ tặng miễn phí ngân sách quảng cáo khi Fanpage xóa bình luận' },
              { id: 'd', text: 'Vì các cơ quan báo chí chỉ quan tâm đến các Fanpage có nhiều lượt thích' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Càng cố gắng bịt miệng sự thật trên mạng xã hội, công chúng càng mất niềm tin và lan truyền mạnh mẽ hơn (Streisand Effect).',
          },
          {
            id: 'prm_q08_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 8',
            content: 'Chính sách "Một tiếng nói" (One Voice Policy) trong Ban Chỉ đạo Khủng hoảng (CMT) nhằm giải quyết rủi ro nào?',
            options: [
              { id: 'a', text: 'Ngăn chặn tình trạng nhiều phòng ban/lãnh đạo phát ngôn tự phát trái ngược nhau gây hoang mang dư luận và mất uy tín trước báo chí' },
              { id: 'b', text: 'Cấm toàn bộ nhân viên không được đọc tin tức báo chí' },
              { id: 'c', text: 'Chỉ cho phép sử dụng duy nhất kênh phát thanh để thông báo' },
              { id: 'd', text: 'Buộc khách hàng chỉ được gọi vào một số điện thoại cố định duy nhất' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thông tin nhất quán từ một đầu mối phát ngôn chính thức là kỷ luật cốt lõi trong quản trị khủng hoảng.',
          },
          {
            id: 'prm_q08_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 8',
            content: 'Sau một sự cố dịch vụ, báo cáo Social Listening thu thập được 5.000 lượt thảo luận, gồm 1.000 thảo luận tích cực, 1.500 trung tính và 2.500 tiêu cực. Chỉ số Cảm xúc Thảo luận Ròng (Net Sentiment Score — NSS) hiện tại là bao nhiêu?',
            options: [
              { id: 'a', text: '-30%' },
              { id: 'b', text: '-50%' },
              { id: 'c', text: '+30%' },
              { id: 'd', text: '-20%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'NSS = ((1.000 - 2.500) / 5.000) × 100% = (-1.500 / 5.000) × 100% = -30%.',
          },
          {
            id: 'prm_q08_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 8',
            content: 'Một video ghi lại cảnh nhân viên chi nhánh chuỗi trà sữa dùng tay trần không đeo găng pha chế bất ngờ đạt 300.000 lượt xem sau 3 giờ trên TikTok. Hành động ĐÚNG NHẤT trong "Giờ Vàng" theo chuẩn SCCT là gì?',
            options: [
              { id: 'a', text: 'Lập tức phát Holding Statement 3C xin lỗi chân thành, tạm đóng chi nhánh để tổng vệ sinh – đào tạo lại quy trình ATTP, công khai kết quả kiểm tra và không đổ lỗi cho người quay video' },
              { id: 'b', text: 'Im lặng hoàn toàn suốt 1 tuần hy vọng cộng đồng mạng sẽ tự quên' },
              { id: 'c', text: 'Đăng bài đe dọa kiện khách hàng đã quay video vì làm ảnh hưởng uy tín quán' },
              { id: 'd', text: 'Thuê tài khoản ảo vào bình luận khẳng định video đó là sản phẩm cắt ghép giả mạo' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Đây là khủng hoảng nhóm Preventable; thừa nhận minh bạch, xin lỗi nhanh, hành động khắc phục cụ thể và đặt an toàn thực phẩm lên hàng đầu là con đường duy nhất giữ lại niềm tin.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 9: ĐÁNH GIÁ HIỆU QUẢ CHƯƠNG TRÌNH PR — AMEC (7 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'prm_i09_art1',
      moduleId: 'prm_m09',
      itemType: 'ARTICLE',
      title: 'Bài 9.1: Tại sao phải Loại bỏ Chỉ số AVE & 7 Nguyên tắc Barcelona 3.0 của AMEC',
      summary: 'Các sai lầm phổ biến khi đo lường PR (chỉ số AVE), 7 Nguyên tắc Barcelona 3.0 chuẩn quốc tế từ AMEC và phân biệt Outputs – Outtakes – Outcomes – Impact.',
      contentText: `# Bài 9.1: Tại sao phải Loại bỏ Chỉ số AVE & 7 Nguyên tắc Barcelona 3.0 của AMEC

## 1. Tại sao đo lường hiệu quả PR khó và vì sao thế giới loại bỏ chỉ số AVE?

Trong nhiều thập kỷ, câu hỏi khó nhất của giám đốc PR trước ban tổng giám đốc là: *"Chúng ta chi 1 tỷ đồng làm PR, vậy doanh nghiệp thu lại được gì?"* Để trả lời nhanh, nhiều công ty truyền thông trước đây từng dùng chỉ số **AVE (Advertising Value Equivalency — Giá trị tương đương quảng cáo)**: đo diện tích bài báo PR rồi nhân với đơn giá mua trang quảng cáo, thậm chí nhân thêm hệ số 3 lần.

Tuy nhiên, **Hiệp hội Đo lường và Đánh giá Truyền thông Quốc tế (AMEC)** cùng hơn 100 tổ chức PR toàn cầu đã chính thức **bác bỏ hoàn toàn AVE** vì 3 sai lầm nghiêm trọng:
1. **Không phân biệt sắc thái tích cực hay tiêu cực:** Một bài báo chỉ trích doanh nghiệp trên trang nhất cũng có diện tích lớn → theo công thức AVE lại cho ra "giá trị truyền thông rất cao" (hoàn toàn phi lý!).
2. **Đánh đồng bản chất Quảng cáo và PR:** Quảng cáo kiểm soát 100% nội dung mua bán, còn PR mang giá trị tin cậy và thay đổi thái độ — không thể quy đổi cơ học bằng diện tích cm vuông.
3. **Chỉ đo đầu ra bề mặt (Outputs) chứ không đo tác động thực sự (Outcomes):** Có 50 bài báo nhưng công chúng không hiểu thông điệp hay không thay đổi niềm tin thì chiến dịch vẫn thất bại.

## 2. Bảy Nguyên tắc Barcelona 3.0 (AMEC Barcelona Principles 3.0 — 2020)

Bộ chuẩn mực vàng toàn cầu hiện nay cho đánh giá hiệu quả PR gồm **7 nguyên tắc cốt lõi** tại [AMEC Barcelona Principles 3.0](https://amecorg.com/barcelona-principles-3/):
1. **Đặt mục tiêu là nền tảng bắt buộc của lập kế hoạch, đo lường và đánh giá:** Mục tiêu phải SMART và gắn liền với mục tiêu tổ chức.
2. **Đo lường và đánh giá phải xác định đủ Đầu ra (Outputs), Phản hồi trung gian (Outtakes), Kết quả (Outcomes) và Tác động tiềm năng (Impact).**
3. **Đo lường Outcomes và Impact cho mọi nhóm công chúng liên quan** (không chỉ khách hàng mà cả nhân viên, cộng đồng, xã hội, nhà đầu tư).
4. **Kết hợp cả phương pháp Định lượng (Quantitative) và Định tính (Qualitative):** Không chỉ đếm số bài mà phải phân tích sắc thái (Sentiment), độ sâu thông điệp và uy tín đầu báo.
5. **AVE KHÔNG phản ánh giá trị của truyền thông** (tuyệt đối không sử dụng AVE trong báo cáo chuyên nghiệp).
6. **Đo lường toàn diện trên mọi kênh tích hợp (PESO — cả Online lẫn Offline)** với tiêu chuẩn nhất quán.
7. **Đảm bảo tính chính trực và minh bạch (Integrity & Transparency):** Ghi rõ nguồn dữ liệu, cỡ mẫu, phương pháp tính và trung thực với cả những chỉ số chưa đạt (CLO5).

## 3. Bảng phân cấp 6 tầng trong Khung Đánh giá Tích hợp AMEC

Để biến 7 Nguyên tắc Barcelona 3.0 thành bảng đo lường thực tế tại doanh nghiệp, AMEC chuẩn hóa chuỗi nhân quả gồm **6 tầng liên kết chặt chẽ**:

| Tầng AMEC | Câu hỏi cốt lõi cần trả lời | Ví dụ chỉ số đo lường chuẩn |
| :--- | :--- | :--- |
| **1. Inputs (Đầu vào)** | Ta chuẩn bị và đầu tư nguồn lực gì trước khi làm? | Ngân sách PR, nghiên cứu đường cơ sở (Baseline), chân dung công chúng mục tiêu |
| **2. Activities (Hoạt động)** | Đội ngũ PR đã sản xuất và triển khai những hoạt động gì? | Số thông cáo viết, số buổi họp báo, sự kiện, gói tài trợ, nội dung đa phương tiện |
| **3. Outputs (Đầu ra)** | Nội dung của ta đã tiếp cận được bao nhiêu người, ở đâu? | Số bài báo đăng tải, Lượt tiếp cận thực tế (*Unique Reach*), Thị phần thảo luận (*SOV*) |
| **4. Outtakes (Phản hồi trung gian)** | Công chúng có chú ý, hiểu đúng thông điệp và tương tác không? | Tỷ lệ truyền tải thông điệp (*MPR*), Cảm xúc thảo luận ròng (*NSS*), tỷ lệ tương tác |
| **5. Outcomes (Kết quả)** | Công chúng có thay đổi thái độ, niềm tin hay hành vi không? | Mức dịch chuyển niềm tin (*Brand Lift*), số người đăng ký/chuyển đổi qua UTM (*CR*) |
| **6. Impact (Tác động)** | Chiến dịch đóng góp gì vào mục tiêu chiến lược của tổ chức/xã hội? | Tăng trưởng doanh thu, giữ chân khách hàng, uy tín thương hiệu dài hạn, thay đổi chính sách |

> [!EXAMPLE]
> **Tình huống thực tế 9.1 — Chuyển đổi báo cáo PR từ "Đếm số bài (AVE)" sang chuẩn AMEC**
> Trước đây, một agency PR báo cáo chiến dịch ra mắt dự án cộng đồng chỉ bằng 1 câu: *"Đạt 40 bài báo, tổng AVE tương đương 2,4 tỷ đồng."* Giám đốc Tài chính lập tức bác bỏ vì không thấy giá trị kinh doanh. Khi áp dụng chuẩn **AMEC**, báo cáo mới chứng minh rõ 4 tầng:
> - **Outputs:** 40 bài báo uy tín, tiếp cận 1,8 triệu người đọc.
> - **Outtakes:** 78% bài báo nhắc đúng thông điệp cốt lõi ($MPR = 78\%$), $NSS = +62\%$.
> - **Outcomes:** Khảo sát trước – sau cho thấy mức độ tin tưởng thương hiệu tăng từ 54% lên 71% (+17 điểm %); 18.500 người đăng ký tham gia chương trình.
> - **Impact:** Doanh số dòng sản phẩm gắn chiến dịch tăng 14% trong quý và tỷ lệ giữ chân khách hàng tăng 6%.

> [!TIP]
> **Mẹo phân biệt nhanh 4 tầng AMEC khi đi thi:** **Outputs** = *Những gì ta làm/phát ra* (số bài, lượt tiếp cận); **Outtakes** = *Công chúng có chú ý/hiểu/tương tác không* (MPR, tương tác, sắc thái); **Outcomes** = *Công chúng có thay đổi thái độ/hành vi không* (tin hơn, đăng ký, ủng hộ); **Impact** = *Tác động cuối cùng lên tổ chức/xã hội* (doanh thu, thị phần, chính sách, danh tiếng dài hạn).
> Nguồn: Tham khảo nguyên văn 7 nguyên tắc tại [AMEC — Barcelona Principles 3.0](https://amecorg.com/barcelona-principles-3/).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'prm_i09_art2',
      moduleId: 'prm_m09',
      itemType: 'ARTICLE',
      title: 'Bài 9.2: Khung Đánh giá Tích hợp AMEC, Quy trình 5 Bước Đánh giá & Bộ Công cụ Đo lường PR Số',
      summary: 'Quy trình 5 bước đánh giá chương trình PR, bộ công cụ đo lường hiện đại (Social Listening, Google Analytics, Brand Lift) và công thức KaTeX tính Chỉ số Dịch chuyển Thái độ & PR ROI.',
      contentText: `# Bài 9.2: Khung Đánh giá Tích hợp AMEC, Quy trình 5 Bước Đánh giá & Bộ Công cụ Đo lường PR Số

## 1. Quy trình 5 bước Đánh giá Hiệu quả Chương trình PR

Đánh giá không phải việc "đợi xong chiến dịch mới làm" mà phải gắn liền xuyên suốt từ ngày đầu tiên qua **5 bước chuẩn hóa**:
1. **Bước 1 — Thiết lập Đường cơ sở (Baseline Measurement):** Đo lường mức độ nhận diện, thiện cảm, $SOV$ và $NSS$ *TRƯỚC khi chạy chiến dịch* để có điểm mốc so sánh.
2. **Bước 2 — Liên kết KPI vào Khung AMEC 6 tầng:** Inputs (ngân sách, nghiên cứu) → Activities (sản xuất, sự kiện) → Outputs → Outtakes → Outcomes → Impact.
3. **Bước 3 — Triển khai bộ công cụ thu thập dữ liệu đa kênh:**
   - *Theo dõi báo chí & Mạng xã hội (Media Monitoring & Social Listening):* Meltwater, Cision, YouNet Media, Buzzmetrics, Kompa.
   - *Phân tích lưu lượng & Chuyển đổi số (Web Analytics):* Google Analytics 4 (UTM tracking cho từng bài báo/QR sự kiện), Referral Traffic, Branded Search Volume.
   - *Nghiên cứu định lượng & định tính (Surveys & Brand Lift):* Khảo sát trước – sau (Pre/Post Survey), phỏng vấn sâu các bên liên quan.
4. **Bước 4 — Tổng hợp, Phân tích Định lượng – Định tính & Tính toán Hiệu quả:** Không chỉ báo cáo con số đạt được mà phải phân tích *Tại sao đạt? Kênh nào hiệu quả nhất? Điểm nào lãng phí?*
5. **Bước 5 — Phản hồi tối ưu cho chu kỳ PR tiếp theo (Continuous Learning Loop):** Cập nhật lại *Message House*, danh sách báo chí và phân bổ ngân sách cho quý sau.

## 2. Hệ thống công thức định lượng kết quả chiến dịch PR (KaTeX)

Bên cạnh $SOV$, $MPR$, $NSS$ và $CPM$, nhà quản trị PR sử dụng hai chỉ số đánh giá tầng **Outcomes** và **Impact**:

1. **Mức dịch chuyển Nhận thức / Thiện cảm (Brand Lift — $\Delta L$):**
$$\Delta L = L_{post} - L_{pre}$$
trong đó $L_{pre}$ và $L_{post}$ là tỷ lệ phần trăm công chúng mục tiêu có nhận thức/thái độ tích cực trước và sau chiến dịch (đo trên cùng tiêu chuẩn khảo sát).

2. **Tỷ lệ Chuyển đổi Lưu lượng từ PR (PR Referral Conversion Rate):**
$$CR_{PR} = \frac{\text{Số hành động mục tiêu phát sinh từ link PR / UTM}}{\text{Tổng lượt truy cập từ kênh PR (PR Referral Sessions)}} \times 100\%$$

> [!EXAMPLE]
> **Ví dụ tính toán 9.2 — Đánh giá tầng Outcomes bằng Brand Lift & Conversion Rate**
> Một nền tảng giáo dục chạy chiến dịch PR 2 tháng về kỹ năng số cho sinh viên. Khảo sát 500 sinh viên mục tiêu trước chiến dịch ghi nhận tỷ lệ nhận diện tích cực $L_{pre} = 38\%$; sau chiến dịch tăng lên $L_{post} = 61\%$. Đồng thời, các bài báo gắn link UTM mang về $40.000$ lượt truy cập vào trang đăng ký học bổng và có $3.200$ sinh viên hoàn tất đăng ký.
> - **Mức dịch chuyển nhận thức (Brand Lift):** $\Delta L = 61\% - 38\% = \mathbf{+23\text{ điểm phần trăm}}$.
> - **Tỷ lệ chuyển đổi từ PR:** $CR_{PR} = \frac{3.200}{40.000} \times 100\% = \mathbf{8\%}$ (rất cao so với mức trung bình 2%–3% của quảng cáo hiển thị).

> [!WARNING]
> **Cảnh báo bẫy "Chỉ số Phù phiếm" (Vanity Metrics — CLO5):** Những con số khổng lồ như *"10 triệu lượt hiển thị tiềm năng (Potential Impressions)"* được tính bằng cách cộng dồn tổng lượng truy cập tháng của các trang báo là chỉ số phù phiếm gây ảo tưởng. Chuyên gia PR trung thực luôn báo cáo **Lượt tiếp cận thực tế (Unique Reach)**, **Tỷ lệ truyền tải thông điệp (MPR)** và **Thay đổi thái độ/hành vi thực sự (Outcomes)**.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'prm_i09_video',
      moduleId: 'prm_m09',
      itemType: 'VIDEO',
      title: 'Video Chương 9: AMEC Integrated Evaluation Framework — Khung Đánh giá PR Chuẩn Quốc tế (PRCATV)',
      summary: 'Video giải thích trực quan Khung Đánh giá Tích hợp AMEC (Inputs – Activities – Outputs – Outtakes – Outcomes – Impact) và cách thay thế chỉ số AVE lỗi thời.',
      externalUrl: 'https://www.youtube.com/watch?v=cct4xGG0MIA',
      contentText: '',
      config: {},
      estimatedMinutes: 7,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'prm_i09_flashcards',
      moduleId: 'prm_m09',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 9: Đánh giá Hiệu quả Chương trình PR & AMEC (6 thẻ)',
      summary: 'Ôn tập lý do bác bỏ AVE, 7 Nguyên tắc Barcelona 3.0, 4 tầng Outputs–Outtakes–Outcomes–Impact, Baseline và Vanity Metrics.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'prm_i09_fc1', front: 'Chỉ số AVE (Advertising Value Equivalency) là gì và tại sao AMEC bác bỏ hoàn toàn AVE?', back: 'AVE quy đổi diện tích bài báo PR sang đơn giá trang quảng cáo. AMEC bác bỏ vì AVE không phân biệt bài khen hay bài chê, đánh đồng PR với quảng cáo và không đo được thay đổi nhận thức/hành vi.', hint: 'Diện tích bài báo không đo được giá trị niềm tin.' },
          { id: 'prm_i09_fc2', front: 'Phân biệt Outputs và Outcomes trong Khung đánh giá AMEC?', back: 'Outputs là những gì chiến dịch phát ra (số bài báo, số sự kiện, lượt tiếp cận); Outcomes là sự thay đổi thực sự về thái độ, niềm tin và hành vi của công chúng mục tiêu.', hint: 'Đầu ra bề mặt vs Kết quả thay đổi thực sự ở công chúng.' },
          { id: 'prm_i09_fc3', front: 'Tầng Outtakes trong Khung AMEC đo lường yếu tố nào?', back: 'Đo phản ứng trung gian của công chúng sau khi tiếp xúc: họ có chú ý, hiểu đúng thông điệp (MPR), tương tác, chia sẻ và có cảm xúc tích cực (NSS) hay không.', hint: 'Cầu nối giữa Outputs và Outcomes.' },
          { id: 'prm_i09_fc4', front: 'Đo lường Đường cơ sở (Baseline Measurement) trong quy trình đánh giá PR có vai trò gì?', back: 'Đo nhận thức, thái độ và thị phần thảo luận TRƯỚC khi triển khai chiến dịch để làm điểm mốc so sánh khách quan mức độ tiến bộ (Brand Lift) sau chiến dịch.', hint: 'Không có điểm xuất phát thì không thể đo quãng đường tiến bộ.' },
          { id: 'prm_i09_fc5', front: 'Nguyên tắc số 4 của Barcelona Principles 3.0 yêu cầu phương pháp đo lường như thế nào?', back: 'Phải kết hợp hài hòa cả đo lường Định lượng (số lượng, tỷ lệ, lượt chuyển đổi) và Định tính (phân tích sắc thái, độ sâu thông điệp, uy tín đầu báo).', hint: 'Định lượng đi đôi với Định tính.' },
          { id: 'prm_i09_fc6', front: 'Chỉ số Phù phiếm (Vanity Metrics) trong báo cáo PR là gì?', back: 'Là những con số nghe rất lớn để làm đẹp báo cáo (như tổng Potential Impressions cộng dồn cả trang báo) nhưng không phản ánh tác động thực sự lên công chúng hay mục tiêu tổ chức.', hint: 'Con số to nhưng rỗng giá trị quản trị.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'prm_i09_quiz',
      moduleId: 'prm_m09',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 9: Đánh giá Hiệu quả Chương trình PR — AMEC (6 câu • 10 phút)',
      summary: 'Kiểm tra 7 Nguyên tắc Barcelona 3.0, phê phán AVE, phân biệt Outputs/Outtakes/Outcomes/Impact và tính Brand Lift/CR.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prm_q09_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 9',
            content: 'Theo Nguyên tắc số 5 của AMEC Barcelona Principles 3.0, nhận định nào sau đây là ĐÚNG về chỉ số AVE (Advertising Value Equivalency)?',
            options: [
              { id: 'a', text: 'AVE không phản ánh giá trị thực của truyền thông PR và cần bị loại bỏ hoàn toàn khỏi báo cáo chuyên nghiệp' },
              { id: 'b', text: 'AVE là chỉ số chuẩn xác nhất và bắt buộc dùng trong mọi chiến dịch PR toàn cầu' },
              { id: 'c', text: 'AVE đo lường chính xác mức độ trung thành của nhân viên nội bộ' },
              { id: 'd', text: 'AVE chỉ dùng để tính thuế thu nhập cho các tòa soạn báo' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Nguyên tắc số 5 Barcelona Principles 3.0 khẳng định dứt khoát: "AVEs are not the value of communication".',
          },
          {
            id: 'prm_q09_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 9',
            content: 'Trong Khung Đánh giá Tích hợp AMEC, việc thống kê "đã phát hành 3 Thông cáo báo chí và có 25 bài báo điện tử đăng tải" thuộc tầng đo lường nào?',
            options: [
              { id: 'a', text: 'Outputs (Đầu ra trực tiếp)' },
              { id: 'b', text: 'Outcomes (Kết quả thay đổi thái độ/hành vi)' },
              { id: 'c', text: 'Impact (Tác động dài hạn lên tổ chức/xã hội)' },
              { id: 'd', text: 'Inputs (Đầu vào nghiên cứu ban đầu)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Số lượng thông cáo phát ra và số bài báo đăng tải là các chỉ số đầu ra bề mặt (Outputs).',
          },
          {
            id: 'prm_q09_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 9',
            content: 'Tại sao việc đo lường Đường cơ sở (Baseline Measurement) TRƯỚC khi chạy chiến dịch PR là bước không thể bỏ qua?',
            options: [
              { id: 'a', text: 'Để có điểm mốc khách quan so sánh sự thay đổi thực sự về nhận thức và thái độ (Brand Lift) sau khi chiến dịch kết thúc' },
              { id: 'b', text: 'Để giảm số lượng bài báo cần viết trong chiến dịch' },
              { id: 'c', text: 'Để không phải theo dõi phản hồi mạng xã hội trong suốt chiến dịch' },
              { id: 'd', text: 'Vì công cụ Google Analytics không hoạt động sau khi chiến dịch kết thúc' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Không đo trước (Pre-campaign Baseline) thì không thể chứng minh chiến dịch PR đã tạo ra mức thay đổi (Brand Lift) bao nhiêu.',
          },
          {
            id: 'prm_q09_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 9',
            content: 'Trong đánh giá PR hiện đại, chỉ số nào sau đây thuộc tầng OUTCOMES (thay đổi thái độ/hành vi công chúng) chứ không phải chỉ số phù phiếm (Vanity Metrics)?',
            options: [
              { id: 'a', text: 'Tỷ lệ công chúng tin tưởng thương hiệu tăng thêm 15 điểm phần trăm và có 4.200 người đăng ký tham gia chương trình từ link UTM bài báo' },
              { id: 'b', text: 'Cộng dồn tổng lượt truy cập hàng tháng của 10 trang báo để báo cáo "50 triệu lượt hiển thị tiềm năng"' },
              { id: 'c', text: 'Số lượng ly cà phê phục vụ trong buổi họp báo' },
              { id: 'd', text: 'Giá trị quy đổi AVE bằng diện tích bài báo nhân 3 lần đơn giá quảng cáo' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Sự gia tăng niềm tin đo bằng khảo sát và hành động đăng ký thực tế (UTM Conversion) là minh chứng xác thực của tầng Outcomes.',
          },
          {
            id: 'prm_q09_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 9',
            content: 'Một chiến dịch PR báo chí gắn link UTM dẫn về trang đăng ký dùng thử thu hút 25.000 lượt truy cập (PR Referral Sessions) và mang lại 1.500 lượt đăng ký hợp lệ. Tỷ lệ Chuyển đổi từ PR (CR_PR) là bao nhiêu?',
            options: [
              { id: 'a', text: '6%' },
              { id: 'b', text: '15%' },
              { id: 'c', text: '2,5%' },
              { id: 'd', text: '60%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'CR_PR = (1.500 / 25.000) × 100% = 6%.',
          },
          {
            id: 'prm_q09_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 9',
            content: 'Trước chiến dịch PR về minh bạch chuỗi cung ứng, khảo sát 400 khách hàng cho thấy chỉ 42% tin tưởng cam kết xanh của công ty. Sau 3 tháng triển khai, khảo sát tương đương ghi nhận 64% khách hàng tin tưởng. Mức dịch chuyển niềm tin (Brand Lift) đạt bao nhiêu?',
            options: [
              { id: 'a', text: '+22 điểm phần trăm' },
              { id: 'b', text: '+42 điểm phần trăm' },
              { id: 'c', text: '+64 điểm phần trăm' },
              { id: 'd', text: '+12 điểm phần trăm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Brand Lift ΔL = L_post - L_pre = 64% - 42% = +22 điểm phần trăm.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    {
      ...baseItem,
      id: 'prm_i09_pres_midterm',
      moduleId: 'prm_m09',
      itemType: 'ASSIGNMENT',
      title: 'Thuyết trình Nhóm Giữa kỳ (20% — Rubric Thuyết trình): Chiến dịch PR Tổng thể, Xử lý Khủng hoảng & Khung AMEC',
      summary: 'Đánh giá Thuyết trình nhóm theo đúng Rubric Đề cương 075414 (5 tiêu chí: 15% – 35% – 15% – 25% – 10%) tổng hợp chiến dịch PR 360 độ, kịch bản khủng hoảng SCCT và đo lường AMEC.',
      contentText: `### Đề bài Thuyết trình Nhóm Chiến dịch PR Tổng thể (Trọng số 20% • Rubric Đề cương 075414)

- **Chuẩn đầu ra đánh giá:** CLO1, CLO2, CLO3, CLO4, CLO5.
- **Mức dùng AI: AI-1** (Được dùng AI hỗ trợ bố cục slide, kiểm tra biểu đồ AMEC và rà soát tiếng Anh chuyên ngành; nhóm tự nghiên cứu số liệu thị trường thật, tự xây dựng kịch bản ứng phó khủng hoảng và ghi rõ mục *Khai báo sử dụng AI* ở slide cuối).

#### Yêu cầu bài thuyết trình (12–15 slide, trình bày 10–12 phút):
1. **Chiến lược PR tổng thể & Phối hợp kênh PESO (CLO1, CLO3, CLO4):** Trình bày tóm lược kế hoạch PR 10 bước, chân dung công chúng mục tiêu, Message House và sự kiện/tài trợ đinh của chiến dịch.
2. **Kịch bản Quản trị Khủng hoảng giả định theo SCCT (CLO2, CLO4):** Mô phỏng 01 tình huống khủng hoảng sát thực tế ngành hàng, phân loại theo SCCT, trình bày **Holding Statement 3C** và kế hoạch hành động Trước – Trong – Sau khủng hoảng.
3. **Khung Đánh giá Hiệu quả AMEC Barcelona 3.0 (CLO3, CLO5):** Thiết lập bảng KPIs đầy đủ 4 tầng Outputs – Outtakes – Outcomes – Impact (tuyệt đối không dùng AVE) kèm dự toán ngân sách.
4. **Hỗ trợ kỹ thuật đa phương tiện & Phản biện:** Tích hợp hình ảnh minh họa, mockup Press Kit/sự kiện hoặc video ngắn 30–60 giây và trả lời thuyết phục câu hỏi phản biện.`,
      config: {
        maxPoints: 10,
        submissionHint: 'Nộp link Slide thuyết trình (PDF/PPTX) kèm video/mockup minh họa (chế độ công khai xem) và mục Khai báo sử dụng AI-1.',
        rubric: [
          {
            criterion: 'Hình thức trình bày thuyết trình (Tiêu chí 1)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Font chữ, màu sắc sáng rõ, kết cấu nội dung logic, kết hợp hài hòa chữ – hình ảnh – bảng biểu đồ trực quan.',
          },
          {
            criterion: 'Nội dung trình bày & Tính khoa học PR (Tiêu chí 2)',
            weightPercent: 35,
            maxPoints: 3.5,
            description: 'Thông tin, số liệu cập nhật; có nhận định riêng của nhóm; kế hoạch PR 10 bước, kịch bản SCCT và khung AMEC Barcelona 3.0 chuẩn xác.',
          },
          {
            criterion: 'Hỗ trợ kỹ thuật & Đa phương tiện (Tiêu chí 3)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Phối hợp ấn tượng PowerPoint, hình ảnh, mockup Press Kit/sự kiện, video ngắn hoặc công cụ minh họa trực quan.',
          },
          {
            criterion: 'Kỹ năng thuyết trình, Tương tác & Trả lời câu hỏi (Tiêu chí 4)',
            weightPercent: 25,
            maxPoints: 2.5,
            description: 'Trình bày thuyết phục, rành mạch, đi vào trọng tâm; giao lưu tương tác lớp; lắng nghe, trả lời câu hỏi thấu đáo và phối hợp nhóm tốt.',
          },
          {
            criterion: 'Quản trị thời gian & Khai báo AI-1 (Tiêu chí 5)',
            weightPercent: 10,
            maxPoints: 1.0,
            description: 'Đảm bảo đúng thời lượng 10–12 phút, tuân thủ đạo đức truyền thông (CLO5) và minh bạch phần Khai báo sử dụng AI-1.',
          },
        ],
      },
      estimatedMinutes: 60,
      sortOrder: 5,
    },
    {
      ...baseItem,
      id: 'prm_i09_final_quiz',
      moduleId: 'prm_m09',
      itemType: 'PRACTICE_QUIZ',
      title: 'Đề Ôn tập Tổng hợp Cuối kỳ: Quan hệ Công chúng (15 câu • 20 phút • phủ 9 Chương)',
      summary: 'Bài kiểm tra tổng hợp 15 câu hỏi chuẩn 6 CLOs bao phủ trọn vẹn 9 chương: PESO, Grunig & Hunt, RACE, Message House, Quan hệ Báo chí/Chính phủ, Họp báo, Sự kiện, Tài trợ, SCCT và AMEC Barcelona 3.0.',
      contentText: '',
      config: {
        timeLimitMinutes: 20,
        passPercent: 40,
        shuffleQuestions: true,
        questions: [
          {
            id: 'prm_qf_01',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 1 — CLO1] Trong 4 mô hình PR của Grunig & Hunt, mô hình nào đại diện cho chuẩn mực đạo đức cao nhất với đối thoại hai chiều bình đẳng và điều chỉnh từ cả hai phía?',
            options: [
              { id: 'a', text: 'Mô hình Hai chiều đối xứng (Two-way Symmetric)' },
              { id: 'b', text: 'Mô hình Đại diện báo chí một chiều (Press Agentry)' },
              { id: 'c', text: 'Mô hình Tuyên truyền áp đặt' },
              { id: 'd', text: 'Mô hình Quảng cáo trả phí' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Two-way Symmetric hướng tới đối thoại chân thành, lắng nghe và điều chỉnh hai chiều vì lợi ích hài hòa của tổ chức và công chúng.',
          },
          {
            id: 'prm_qf_02',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 1 — CLO1] Điểm khác biệt lớn nhất về mức độ kiểm soát nội dung và độ tin cậy giữa Quảng cáo (Paid Media) và PR báo chí (Earned Media) là gì?',
            options: [
              { id: 'a', text: 'Quảng cáo kiểm soát 100% nội dung nhưng độ tin cậy thấp hơn; PR không kiểm soát tuyệt đối cách nhà báo biên tập nhưng có độ tin cậy rất cao nhờ bảo chứng bên thứ ba' },
              { id: 'b', text: 'PR kiểm soát 100% từng dấu chấm phẩy của nhà báo còn quảng cáo thì không' },
              { id: 'c', text: 'Quảng cáo luôn miễn phí còn PR luôn phải trả tiền mua trang nhất' },
              { id: 'd', text: 'Cả hai hoàn toàn giống nhau về bản chất và mục tiêu' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Sự đánh đổi giữa kiểm soát tuyệt đối (Paid) và độ tin cậy khách quan từ bên thứ ba (Earned) là đặc trưng kinh điển phân biệt Quảng cáo với PR.',
          },
          {
            id: 'prm_qf_03',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 2 — CLO3] Trình tự 4 giai đoạn đúng của mô hình lập chương trình PR kinh điển RACE là gì?',
            options: [
              { id: 'a', text: 'Research (Nghiên cứu) → Action/Planning (Hoạch định) → Communication (Thực thi) → Evaluation (Đánh giá)' },
              { id: 'b', text: 'Communication → Research → Evaluation → Action' },
              { id: 'c', text: 'Evaluation → Action → Communication → Research' },
              { id: 'd', text: 'Action → Evaluation → Research → Communication' },
            ],
            correctOptionIds: ['a'],
            explanation: 'RACE luôn khởi đầu bằng Nghiên cứu (R), tiếp theo là Hoạch định (A), Thực thi truyền thông (C) và kết thúc bằng Đánh giá (E).',
          },
          {
            id: 'prm_qf_04',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 3 — CLO2] Trong mô hình Ngôi nhà Thông điệp (Message House), vì sao "Nền móng bằng chứng" (Proof Points) đóng vai trò sống còn?',
            options: [
              { id: 'a', text: 'Vì bằng chứng xác thực (số liệu, kiểm định độc lập, câu chuyện thật) chứng minh tính trung thực của 3 trụ cột và giúp thông điệp đứng vững trước phản biện báo chí' },
              { id: 'b', text: 'Để tăng độ dài văn bản lên ít nhất 20 trang giấy' },
              { id: 'c', text: 'Để thay thế hoàn toàn thông điệp cốt lõi ở phần mái nhà' },
              { id: 'd', text: 'Để giữ bí mật mọi thông tin sản phẩm trước công chúng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Không có Proof Points, mọi tuyên bố PR sẽ trở thành lời quảng cáo sáo rỗng và dễ bị bác bỏ.',
          },
          {
            id: 'prm_qf_05',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 3 — CLO2] Sau chiến dịch phát hành thông cáo về dự án học bổng, có 50 bài báo đưa tin, trong đó 38 bài truyền tải chính xác thông điệp chủ đạo của doanh nghiệp. Tỷ lệ Truyền tải Thông điệp (MPR) đạt bao nhiêu?',
            options: [
              { id: 'a', text: '76%' },
              { id: 'b', text: '38%' },
              { id: 'c', text: '24%' },
              { id: 'd', text: '50%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'MPR = (38 / 50) × 100% = 76%.',
          },
          {
            id: 'prm_qf_06',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 4 — CLO1] Thông cáo báo chí (Press Release) chuẩn quốc tế được viết theo cấu trúc nào để biên tập viên có thể rút gọn từ dưới lên mà không mất thông tin trọng yếu?',
            options: [
              { id: 'a', text: 'Cấu trúc Kim tự tháp ngược (Inverted Pyramid — đưa 5W1H lên ngay đoạn mở đầu)' },
              { id: 'b', text: 'Cấu trúc truyện trinh thám (giấu kết quả đến câu cuối cùng)' },
              { id: 'c', text: 'Cấu trúc thư mời giảm giá khuyến mãi' },
              { id: 'd', text: 'Cấu trúc nhật ký cá nhân theo cảm xúc' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Kim tự tháp ngược đặt thông tin quan trọng nhất (5W1H) ở ngay đầu bài và giảm dần mức độ thiết yếu xuống cuối.',
          },
          {
            id: 'prm_qf_07',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 4 — CLO5] Cách tiếp cận chuẩn mực và minh bạch nhất để doanh nghiệp tham gia Quan hệ Chính phủ (Public Affairs) góp ý hoàn thiện chính sách ngành là gì?',
            options: [
              { id: 'a', text: 'Tuân thủ pháp luật tuyệt đối, phối hợp qua các Hiệp hội doanh nghiệp/diễn đàn công khai cung cấp dữ liệu nghiên cứu khách quan vì lợi ích phát triển chung' },
              { id: 'b', text: 'Tặng quà giá trị cao bí mật cho cá nhân cán bộ soạn thảo văn bản' },
              { id: 'c', text: 'Phớt lờ toàn bộ các dự thảo pháp luật mới cho đến khi bị xử phạt' },
              { id: 'd', text: 'Tung tin đồn sai sự thật trên mạng xã hội để gây sức ép cơ quan quản lý' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Public Affairs minh bạch dựa trên tuân thủ pháp luật, đóng góp bằng chứng khoa học công khai và trách nhiệm xã hội (CLO5).',
          },
          {
            id: 'prm_qf_08',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 5 — CLO4] Trong buổi họp báo công bố sản phẩm mới, phóng viên bất ngờ đặt câu hỏi gài bẫy mang tính tiêu cực ngoài chủ đề chính. Người phát ngôn nên vận dụng kỹ thuật nào để ứng phó chuyên nghiệp?',
            options: [
              { id: 'a', text: 'Kỹ thuật Bridging (ABC): Ghi nhận tôn trọng → Bắc cầu chuyển hướng mượt mà → Đưa trở về Thông điệp cốt lõi tích cực, không lặp lại từ ngữ tiêu cực' },
              { id: 'b', text: 'Trả lời cộc lốc "Miễn bình luận" (No Comment) rồi quay mặt đi chỗ khác' },
              { id: 'c', text: 'Tranh cãi gay gắt và chỉ trích phóng viên thiếu chuyên nghiệp trước máy quay' },
              { id: 'd', text: 'Bịa ra số liệu chưa kiểm chứng để trấn an hội trường' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Kỹ thuật Bridging (ABC) giúp người phát ngôn giữ thái độ điềm tĩnh, tôn trọng phóng viên và kiểm soát câu chuyện trở về thông điệp chính.',
          },
          {
            id: 'prm_qf_09',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 6 — CLO4] Một sự kiện ra mắt sản phẩm có chi phí 200 triệu VNĐ, nhận 500 lượt xác nhận RSVP và thực tế có 400 khách Check-in. Tỷ lệ tham dự thực tế và Chi phí bình quân trên mỗi khách tham dự lần lượt là bao nhiêu?',
            options: [
              { id: 'a', text: '80% và 500.000 VNĐ/khách' },
              { id: 'b', text: '80% và 400.000 VNĐ/khách' },
              { id: 'c', text: '75% và 500.000 VNĐ/khách' },
              { id: 'd', text: '60% và 600.000 VNĐ/khách' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Attendance Rate = (400 / 500) × 100% = 80%; Cost per Attendee = 200.000.000 / 400 = 500.000 VNĐ/khách.',
          },
          {
            id: 'prm_qf_10',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 7 — CLO1] Để phòng ngừa rủi ro đối thủ cạnh tranh ăn theo sự kiện (Ambush Marketing) và rủi ro đối tác dính scandal, hai điều khoản quan trọng nhất cần có trong Hợp đồng Tài trợ là gì?',
            options: [
              { id: 'a', text: 'Điều khoản Độc quyền ngành hàng (Category Exclusivity) và Điều khoản Đạo đức (Morality Clause)' },
              { id: 'b', text: 'Điều khoản miễn phát hành hóa đơn và điều khoản giữ bí mật tên nhà tài trợ' },
              { id: 'c', text: 'Điều khoản cấm khách mời chụp ảnh check-in tại sự kiện' },
              { id: 'd', text: 'Điều khoản giao hàng tại xưởng EXW và thanh toán nhờ thu D/A' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Category Exclusivity ngăn đối thủ cùng ngành xuất hiện tại sự kiện, còn Morality Clause bảo vệ danh tiếng nhà tài trợ khi đối tác vướng bê bối.',
          },
          {
            id: 'prm_qf_11',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 7 — CLO3] Doanh nghiệp chi 400 triệu mua gói tài trợ và 100 triệu kích hoạt gian hàng (tổng 500 triệu VNĐ), thu về tổng giá trị quy đổi 650 triệu VNĐ từ doanh số trực tiếp và tệp khách hàng mới chất lượng. Chỉ số Sponsorship ROI bằng bao nhiêu?',
            options: [
              { id: 'a', text: '+30%' },
              { id: 'b', text: '+62,5%' },
              { id: 'c', text: '+15%' },
              { id: 'd', text: '+130%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Sponsorship ROI = ((650 - 500) / 500) × 100% = (150 / 500) × 100% = +30%.',
          },
          {
            id: 'prm_qf_12',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 8 — CLO4] Theo Thuyết SCCT, khi doanh nghiệp rơi vào khủng hoảng nhóm "Có thể phòng ngừa" (Preventable — lỗi rõ ràng từ sai phạm nội bộ), chiến lược ứng phó nào hiệu quả nhất để cứu vãn danh tiếng dài hạn?',
            options: [
              { id: 'a', text: 'Chiến lược Tái thiết (Rebuild): thừa nhận minh bạch, xin lỗi chân thành vô điều kiện, thu hồi/bồi thường thỏa đáng và công bố biện pháp cải tổ tận gốc' },
              { id: 'b', text: 'Chiến lược Phủ nhận cứng rắn và đổ lỗi ngược cho khách hàng' },
              { id: 'c', text: 'Im lặng hoàn toàn và xóa hết bình luận phản ánh trên mạng xã hội' },
              { id: 'd', text: 'Đổi tên Fanpage ngay trong đêm mà không giải quyết cho nạn nhân' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Với khủng hoảng Preventable, mọi nỗ lực chối bỏ đều đổ thêm dầu vào lửa; chỉ có chiến lược Rebuild (xin lỗi chân thành + khắc phục thực chất) mới phục hồi được niềm tin.',
          },
          {
            id: 'prm_qf_13',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 8 — CLO3] Công cụ lắng nghe mạng xã hội ghi nhận 4.000 thảo luận về chiến dịch của thương hiệu, trong đó có 2.600 thảo luận tích cực, 800 trung tính và 600 tiêu cực. Chỉ số Cảm xúc Thảo luận Ròng (Net Sentiment Score — NSS) là bao nhiêu?',
            options: [
              { id: 'a', text: '+50%' },
              { id: 'b', text: '+65%' },
              { id: 'c', text: '+20%' },
              { id: 'd', text: '+35%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'NSS = ((2.600 - 600) / 4.000) × 100% = (2.000 / 4.000) × 100% = +50%.',
          },
          {
            id: 'prm_qf_14',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 9 — CLO3] Theo chuẩn quốc tế AMEC Barcelona Principles 3.0, yếu tố nào dưới đây đo lường tầng OUTCOMES (Kết quả thay đổi thực sự nơi công chúng)?',
            options: [
              { id: 'a', text: 'Mức tăng tỷ lệ công chúng hiểu đúng, tin tưởng hơn (Brand Lift) và hành động ủng hộ/đăng ký tham gia thực tế' },
              { id: 'b', text: 'Chỉ số quy đổi diện tích bài báo AVE' },
              { id: 'c', text: 'Số lượng email thông cáo báo chí đã bấm nút gửi đi' },
              { id: 'd', text: 'Tổng số trang giấy in ấn trong bộ Press Kit' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Outcomes tập trung đo sự thay đổi thực chất trong nhận thức, thái độ, niềm tin và hành vi của công chúng mục tiêu.',
          },
          {
            id: 'prm_qf_15',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 9 — CLO5] Một trưởng nhóm PR đề nghị "làm đẹp" báo cáo cuối chiến dịch bằng cách loại bỏ hết các bài báo góp ý tiêu cực và nhân hệ số AVE lên 5 lần để trình Ban Giám đốc. Đánh giá nào tuân thủ đúng Nguyên tắc số 5 và số 7 của AMEC Barcelona Principles 3.0?',
            options: [
              { id: 'a', text: 'Từ chối ngay vì vi phạm cả nguyên tắc loại bỏ AVE lẫn nguyên tắc chính trực – minh bạch dữ liệu; cần báo cáo trung thực cả mặt đạt và điểm cần cải thiện theo khung AMEC' },
              { id: 'b', text: 'Đồng ý làm đẹp báo cáo để cả phòng nhận được tiền thưởng cuối năm' },
              { id: 'c', text: 'Chỉ loại bỏ bài báo tiêu cực nhưng giữ nguyên hệ số AVE nhân 3' },
              { id: 'd', text: 'Không cần nộp báo cáo đánh giá cuối chiến dịch cho Ban Giám đốc' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Nguyên tắc 5 loại bỏ AVE và Nguyên tắc 7 đòi hỏi sự chính trực, minh bạch tuyệt đối trong đo lường và báo cáo truyền thông (CLO5).',
          },
        ],
      },
      estimatedMinutes: 20,
      sortOrder: 6,
    },
  ];

  const announcements: LmsAnnouncement[] = [
    {
      id: 'prm_ann_1',
      classId: PR_COURSE_ID,
      authorName: 'Ban biên tập VNEconomics',
      title: 'Chào mừng đến với Khóa học Mở Miễn phí: Quan hệ Công chúng (075414)',
      content:
        'Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (3 Tín chỉ • 150 giờ • 9 Tuần • 9 Chương). Hãy bắt đầu từ Tổng quan học tập, luyện tập 54 Flashcards, chinh phục 69 câu Quiz tính giờ và hoàn thành 2 Bài tập Rubric (Kế hoạch PR 10 bước 10% & Thuyết trình Chiến dịch PR – Xử lý Khủng hoảng – AMEC 20%).',
      isPinned: true,
      createdAt: now,
    },
  ];

  return { lmsClass, modules, items, announcements };
}
