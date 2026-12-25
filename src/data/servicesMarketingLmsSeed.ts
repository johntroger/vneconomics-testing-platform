import type {
  LmsAnnouncement,
  LmsClass,
  LmsItem,
  LmsModule,
} from '../types/lms.ts';

export const SVMK_COURSE_ID = 'public_lms_svmk_075090';
export const SVMK_JOIN_CODE = 'SVMK01';

/**
 * Khóa học Mở Miễn phí: Marketing dịch vụ (Services Marketing — Mã HP: 075090)
 * Biên soạn theo Chuẩn VNEconomics LMS v2.2:
 * - Bám sát 100% Đề cương học phần 075090 (3 Tín chỉ • 150 giờ: 30g lý thuyết + 30g trải nghiệm thực tế + 90g tự học • 10 Tuần • 9 Chương • 6 CLOs)
 * - 18 bài giảng ngắn (2 bài/chương, >= 1.500 từ/chương) tích hợp KaTeX (SERVQUAL Gap, RevPAR/ADR, Little's Law, Utilization Rate, Recovery ROI)
 * - 9 video YouTube oEmbed 200 OK + 6 cổng OER 200 OK (OpenStax, UMN OTL, HubSpot Academy)
 * - 54 Flashcards + 69 câu Quiz tính giờ (9 Quiz chương + Đề Tổng hợp 15 câu) + 2 Bài tập Rubric (RUB011 10% & RUB018b 20%, AI-1)
 */
export function buildServicesMarketingDemoSeed(now = new Date().toISOString()): {
  lmsClass: LmsClass;
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
} {
  const lmsClass: LmsClass = {
    id: SVMK_COURSE_ID,
    ownerId: 'SYSTEM_VNE_OPEN',
    courseId: '075090',
    title: 'Marketing dịch vụ (075090) — Khóa học Mở Miễn phí',
    description:
      'Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 075090 • 3 Tín chỉ • 150 giờ • 10 Tuần • 9 Chương). Trang bị nền tảng học thuật và thực chiến về Marketing dịch vụ hiện đại: 4 đặc tính IHIP & Tam giác Marketing Dịch vụ, hành vi khách hàng & Mô hình 5 Khoảng cách chất lượng (GAP/SERVQUAL), quản trị Con người (People) & giao tiếp, Bông hoa Dịch vụ & Định giá/Quản trị doanh thu (RevPAR), Kênh phân phối & Truyền thông dịch vụ, Thiết kế Quá trình (Service Blueprinting), Môi trường Dịch vụ (Servicescape), Quản trị Năng lực – Nhu cầu – Hàng chờ và Tổ chức hướng khách hàng gắn 30 tiết thực hành R → STP → MM(7P) → I → C.',
    semester: '3 Tín chỉ • 150 giờ • Miễn phí',
    joinCode: SVMK_JOIN_CODE,
    coverTheme: 'sunset-amber',
    enrollmentMode: 'OPEN_CATALOG',
    status: 'PUBLISHED',
    allowQa: true,
    syllabus: {
      instructorName: 'Ban biên tập VNEconomics',
      instructorTitle: 'Hệ thống Học tập Mở VNEconomics',
      contactEmail: 'info.vneconomics@gmail.com',
      officeHours: '30 giờ lý thuyết + 30 giờ đi thực tế, trải nghiệm + 90 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)',
      learningOutcomes: [
        'CLO1 (K1, K2, K3): Đánh giá được tác động của môi trường marketing và thị trường các doanh nghiệp kinh doanh dịch vụ trong quá trình nhận dạng nhu cầu, hành vi khách hàng; đánh giá vai trò, chức năng của Marketing dịch vụ trong bối cảnh Internet.',
        'CLO2 (K4): Xây dựng các bước của chiến lược marketing hỗn hợp dịch vụ 7P (Product, Place, Promotion, Price, People, Process, Physical Evidence) theo mô hình 5 bước R → STP → MM (7P) → I → C của một doanh nghiệp cụ thể.',
        'CLO3 (S2, S3, S4): Tích hợp kỹ năng giao tiếp, tư duy sáng tạo giải quyết vấn đề và tích hợp công cụ số hóa khi nghiên cứu chiến lược marketing hỗn hợp dịch vụ 7P.',
        'CLO4 (S2, S3): Phối hợp làm việc với người khác hiệu quả thông qua kỹ năng làm việc nhóm, thuyết trình các chủ đề liên quan đến Marketing dịch vụ.',
        'CLO5 (S4): Xây dựng các nền tảng thu thập thông tin, đo lường hiệu quả và trình bày kết quả của công tác Marketing dịch vụ.',
        'CLO6 (A1, A2): Rèn luyện trách nhiệm xã hội, thái độ tích cực, đạo đức nghề nghiệp và ý thức tự học chủ động thích nghi với sự thay đổi công nghệ trong Marketing dịch vụ.',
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
        { week: 'Tuần 1 (13g)', topic: 'Chương 1: Tổng quan về Dịch vụ & Marketing Dịch vụ (IHIP, 7P, Tam giác)', activity: '2 bài giảng + video + 6 Flashcards + Quiz C1 (6 câu)' },
        { week: 'Tuần 2 (12g)', topic: 'Chương 2: Hành vi Khách hàng & Quyết định Chất lượng Dịch vụ (GAP & SERVQUAL)', activity: '2 bài giảng + video + 6 Flashcards + Quiz C2 (6 câu)' },
        { week: 'Tuần 3 (13g)', topic: 'Chương 3: Quản lý Quá trình Giao tiếp & Con người (People) trong Dịch vụ', activity: '2 bài giảng + video + 6 Flashcards + Quiz C3 (6 câu)' },
        { week: 'Tuần 4 (15g)', topic: 'Chương 4: Sản phẩm (Bông hoa Dịch vụ) & Định giá (Revenue Management)', activity: '2 bài giảng + video + 6 Flashcards + Quiz C4 (6 câu)' },
        { week: 'Tuần 5 (15g)', topic: 'Chương 5: Quản trị Kênh Phân phối (Place) & Xúc tiến (Promotion) Dịch vụ', activity: '2 bài giảng + video + 6 Flashcards + Quiz C5 (6 câu)' },
        { week: 'Tuần 6 (13g)', topic: 'Chương 6: Quản trị Quá trình Cung cấp Dịch vụ (Service Blueprinting & SST)', activity: '2 bài giảng + video + 6 Flashcards + Quiz C6 (6 câu)' },
        { week: 'Tuần 7 (13g)', topic: 'Chương 7: Quản trị Môi trường Cung cấp Dịch vụ (Servicescape)', activity: '2 bài giảng + video + 6 Flashcards + Quiz C7 + Bài tập Nhóm RUB011 (10%)' },
        { week: 'Tuần 8 (13g)', topic: 'Chương 8: Quản trị Năng lực, Nhu cầu & Hệ thống Hàng chờ Dịch vụ', activity: '2 bài giảng + video + 6 Flashcards + Quiz C8 (6 câu)' },
        { week: 'Tuần 9–10 (43g)', topic: 'Chương 9: Tổ chức Hướng Khách hàng & Thực hành ngoài 30 tiết (R → STP → 7P → I → C)', activity: '2 bài giảng + video + 6 Flashcards + Quiz C9 + Thuyết trình RUB018b (20%) + Đề Tổng hợp (15 câu)' },
      ],
      capstoneScenario: {
        title: 'Dự án Thực hành Ngoài 30 Tiết: Khảo sát & Hoạch định Chiến lược Marketing Dịch vụ 7P (R → STP → MM(7P) → I → C)',
        description:
          'Bám sát 30 tiết Thực hành ngoài của Đề cương 075090, nhóm sinh viên khảo sát thực tế tại một doanh nghiệp dịch vụ / siêu thị / chuỗi cửa hàng tại Việt Nam để xác định các yếu tố bên trong và bên ngoài tác động đến quy trình mua và sự thỏa mãn của khách hàng. Nhóm ứng dụng chu trình R → STP → MM(7P) → I → C, vẽ Service Blueprint, đánh giá Servicescape – khoảng cách chất lượng SERVQUAL và đề xuất chiến lược 7P tối ưu.',
        deliverables: [
          'Bài tập Nhóm Chương 7 (RUB011 — 10%, 5 tiêu chí): Vẽ Service Blueprint & Kiểm toán Servicescape (Physical Evidence) cho 01 doanh nghiệp dịch vụ thực tế',
          'Báo cáo & Thuyết trình Nhóm Chương 9 (RUB018b — 20%, 5 tiêu chí): Dự án Thực hành 30 tiết áp dụng trọn vẹn chu trình R → STP → MM(7P) → I → C',
          'Đề Ôn tập Tổng hợp Cuối kỳ (15 câu • 20 phút • phủ đều 9 Chương và 6 CLOs)',
        ],
      },
      resourcePortals: [
        { name: 'OpenStax — Principles of Marketing (CC-BY 4.0)', url: 'https://openstax.org/details/books/principles-marketing', category: 'Giáo trình OER' },
        { name: 'Principles of Marketing (UMN OTL)', url: 'https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing', category: 'Marketing Dịch vụ' },
        { name: 'OpenStax — Introduction to Business', url: 'https://openstax.org/details/books/introduction-business', category: 'Vận hành Dịch vụ' },
        { name: 'Business Communication for Success (UMN OTL)', url: 'https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success', category: 'Giao tiếp Dịch vụ' },
        { name: 'OpenStax — Business Ethics (Đạo đức Dịch vụ)', url: 'https://openstax.org/details/books/business-ethics', category: 'Đạo đức & Tuân thủ' },
        { name: 'HubSpot Academy — Service & CX Strategy', url: 'https://academy.hubspot.com/', category: 'Công cụ Số hóa 7P' },
      ],
    },
    createdAt: now,
    updatedAt: now,
  };

  const modules: LmsModule[] = [
    { id: 'svm_m00', classId: SVMK_COURSE_ID, title: 'Tổng quan & Định hướng học tập (075090)', description: 'Lộ trình 10 tuần (150 giờ: 30g lý thuyết + 30g trải nghiệm thực tế + 90g tự học), chuẩn đầu ra 6 CLOs, quy chế 20–20–60 và chính sách AI-1.', sortOrder: 0, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'svm_m01', classId: SVMK_COURSE_ID, title: 'Chương 1: Tổng quan về Dịch vụ & Marketing Dịch vụ', description: 'Tuần 1 • 13 giờ • CLO1, CLO3, CLO4, CLO6 • 4 đặc tính IHIP, phổ hàng hóa – dịch vụ, 7P và Tam giác Marketing Dịch vụ.', sortOrder: 1, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'svm_m02', classId: SVMK_COURSE_ID, title: 'Chương 2: Hành vi Khách hàng & Quyết định Chất lượng Dịch vụ', description: 'Tuần 2 • 12 giờ • CLO3, CLO4, CLO6 • Quy trình tiêu dùng dịch vụ 3 giai đoạn, thuộc tính Search/Experience/Credence và Mô hình 5 Khoảng cách GAP – SERVQUAL.', sortOrder: 2, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'svm_m03', classId: SVMK_COURSE_ID, title: 'Chương 3: Quản lý Quá trình Giao tiếp & Con người (People) trong Marketing Dịch vụ', description: 'Tuần 3 • 13 giờ • CLO3, CLO4, CLO6 • Vai trò nhân viên tuyến đầu, xung đột vai trò – lao động cảm xúc, Chuỗi Dịch vụ – Lợi nhuận và Marketing nội bộ.', sortOrder: 3, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'svm_m04', classId: SVMK_COURSE_ID, title: 'Chương 4: Sản phẩm (Product) & Định giá (Price) trong Marketing Dịch vụ', description: 'Tuần 4 • 15 giờ • CLO2–CLO6 • Mô hình Bông hoa Dịch vụ (Flower of Service), định giá dịch vụ 3 trụ cột và Quản trị doanh thu (Yield/RevPAR).', sortOrder: 4, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'svm_m05', classId: SVMK_COURSE_ID, title: 'Chương 5: Quản trị Kênh Phân phối (Place) & Xúc tiến (Promotion) trong Marketing Dịch vụ', description: 'Tuần 5 • 15 giờ • CLO2–CLO6 • Phân phối đa kênh & nhượng quyền dịch vụ, hữu hình hóa thông điệp vô hình và Quản trị lời hứa dịch vụ (IMC).', sortOrder: 5, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'svm_m06', classId: SVMK_COURSE_ID, title: 'Chương 6: Quản trị Quá trình Cung cấp Dịch vụ (Process)', description: 'Tuần 6 • 13 giờ • CLO2–CLO6 • Đặc trưng quy trình dịch vụ, Sơ đồ Thiết kế Dịch vụ (Service Blueprinting) và Công nghệ tự phục vụ (SST/AI).', sortOrder: 6, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'svm_m07', classId: SVMK_COURSE_ID, title: 'Chương 7: Quản trị Môi trường Cung cấp Dịch vụ (Physical Evidence — Servicescape)', description: 'Tuần 7 • 13 giờ • CLO2–CLO6 • Mô hình Servicescape của Bitner, 3 khía cạnh môi trường vật lý, thiết kế không gian dịch vụ + Bài tập Nhóm RUB011 (10%).', sortOrder: 7, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'svm_m08', classId: SVMK_COURSE_ID, title: 'Chương 8: Quản trị Năng lực & Nhu cầu trong Cung cấp Dịch vụ', description: 'Tuần 8 • 13 giờ • CLO2–CLO6 • Điều chỉnh nhu cầu và năng lực, quản trị năng suất dịch vụ, Định luật Little, tâm lý học hàng chờ và dự báo nhu cầu.', sortOrder: 8, isPublished: true, createdAt: now, updatedAt: now },
    { id: 'svm_m09', classId: SVMK_COURSE_ID, title: 'Chương 9: Tổ chức Cung cấp Dịch vụ Hướng Khách hàng & Thực hành ngoài 30 Tiết', description: 'Tuần 9–10 • 43 giờ • CLO1–CLO6 • Phục hồi dịch vụ, lãnh đạo dịch vụ, hướng dẫn thực hành R → STP → MM(7P) → I → C + Thuyết trình RUB018b (20%) & Đề Tổng hợp 15 câu.', sortOrder: 9, isPublished: true, createdAt: now, updatedAt: now },
  ];

  const baseItem = {
    classId: SVMK_COURSE_ID,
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
      id: 'svm_i00_guide',
      moduleId: 'svm_m00',
      itemType: 'ARTICLE',
      title: 'Hướng dẫn lộ trình 10 tuần (150 giờ), Quy chế 20–20–60 & Chính sách AI-1 (075090)',
      summary: 'Đề cương tổng thể học phần Marketing dịch vụ (3 Tín chỉ • 9 Chương lý thuyết + 30 tiết thực hành ngoài), 6 CLOs và hướng dẫn tự học.',
      contentText: `# Chào mừng đến với khóa học Marketing dịch vụ (075090)

Học phần **Marketing dịch vụ** (*Services Marketing*, Mã HP: **075090**) thuộc khối kiến thức **Cốt lõi ngành (bắt buộc)** ngành Marketing, quy mô **3 Tín chỉ • 150 giờ** (**30 giờ lý thuyết**, **30 giờ đi thực tế trải nghiệm** và **90 giờ tự học** trong 10 tuần). Khóa học biên soạn theo chuẩn **VNEconomics LMS v2.2**, dựa trên các giáo trình uy tín của **Hà Nam Khánh Giao, Ao Thu Hoài & Phạm Quang Vinh (2019)**, **Lưu Đan Thọ, Tôn Thất Hoàng Hải & Cao Minh Nhựt (2016)**, **Phạm Thị Huyền & Nguyễn Hải Long (2018)** và **Peter Gentsch (2019)** (*AI in Marketing, Sales and Service*).

## 1. Cấu trúc 9 Chương & Chu trình Thực hành 30 Tiết

| Giai đoạn | Chương & Tuần | Trọng tâm học thuật |
| :--- | :--- | :--- |
| **Nền tảng & Chất lượng** | Chương 1–3 (Tuần 1–3) | Bản chất IHIP & Tam giác Marketing Dịch vụ; Hành vi khách hàng & Mô hình 5 Khoảng cách GAP – SERVQUAL; Con người (People) & Giao tiếp dịch vụ |
| **Triển khai 7P Cốt lõi** | Chương 4–7 (Tuần 4–7) | Bông hoa Dịch vụ & Định giá/RevPAR; Kênh phân phối & Truyền thông dịch vụ; Service Blueprinting (Process); Servicescape (Physical Evidence) + **Bài tập Nhóm RUB011 (10%)** |
| **Tối ưu & Thực hành 30 tiết** | Chương 8–9 (Tuần 8–10) | Quản trị Năng lực – Nhu cầu – Hàng chờ (Little's Law); Tổ chức hướng khách hàng & Phục hồi dịch vụ; Thực hành ngoài 30 tiết theo **R → STP → MM(7P) → I → C** + **Thuyết trình RUB018b (20%)** + **Đề Tổng hợp 15 câu** |

## 2. Cơ cấu điểm đánh giá (QU_QC98_20-20-60)

- **Đánh giá thường xuyên (20%):** Chuyên cần (**RUB001** — 10%) + Làm việc nhóm (**RUB011** — 10%: 15% + 15% + 20% + 20% + 30%).
- **Điểm Giữa kỳ (20%):** Thuyết trình nhóm (**RUB018b** — 20%: Hình thức 15%, Nội dung 35%, Hỗ trợ kỹ thuật 15%, Kỹ năng thuyết trình 25%, Thời gian 10%).
- **Điểm Thi kết thúc học phần (60%):** Tự luận/tình huống tổng hợp và Đề ôn tập 15 câu bao phủ 6 CLOs (Điểm đạt tối thiểu **4,0/10**; tham dự tối thiểu **80%** số buổi).

> [!IMPORTANT]
> **Chính sách sử dụng Trí tuệ Nhân tạo (Mức dùng AI: AI-1 — Hỗ trợ nghiên cứu & định dạng có khai báo)**
> Sinh viên được dùng AI ở mức **AI-1** để gợi ý bảng câu hỏi khảo sát SERVQUAL, rà soát sơ đồ Service Blueprint hoặc kiểm tra tính toán RevPAR/Little's Law. **Nghiêm cấm** bịa đặt số liệu khảo sát thực địa trong 30 tiết thực hành ngoài (CLO6). Mọi bài nộp phải đính kèm mục *Khai báo sử dụng AI*.`,
      config: {},
      estimatedMinutes: 15,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'svm_i00_oer',
      moduleId: 'svm_m00',
      itemType: 'DOCUMENT',
      title: 'Kho Học liệu Mở OER Quốc tế về Marketing Dịch vụ, 7P & Trải nghiệm Khách hàng',
      summary: 'Danh mục 6 nguồn học liệu mở uy tín đã kiểm duyệt 200 OK phục vụ tự học lý thuyết 7P, SERVQUAL, vận hành dịch vụ và chuyển đổi số.',
      externalUrl: 'https://openstax.org/details/books/principles-marketing',
      contentText: `### Danh mục học liệu mở chính thức của khóa học (đã kiểm duyệt 200 OK)

1. **OpenStax — Principles of Marketing (CC-BY 4.0):** [openstax.org/details/books/principles-marketing](https://openstax.org/details/books/principles-marketing) — Nền tảng STP, chiến lược sản phẩm – dịch vụ, định giá, phân phối và truyền thông tích hợp.
2. **Principles of Marketing (UMN OTL):** [open.umn.edu/opentextbooks/textbooks/principles-of-marketing](https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing) — Phân biệt hàng hóa và dịch vụ (IHIP), mở rộng 7P và quản trị chất lượng dịch vụ.
3. **OpenStax — Introduction to Business:** [openstax.org/details/books/introduction-business](https://openstax.org/details/books/introduction-business) — Vận hành quy trình dịch vụ, quản trị năng suất, hàng chờ và chuyển đổi số.
4. **Business Communication for Success (UMN OTL):** [open.umn.edu/opentextbooks/textbooks/business-communication-for-success](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success) — Giao tiếp tuyến đầu, truyền thông nội bộ và phục hồi sự cố dịch vụ.
5. **OpenStax — Business Ethics:** [openstax.org/details/books/business-ethics](https://openstax.org/details/books/business-ethics) — Đạo đức nghề nghiệp, minh bạch giá dịch vụ và trách nhiệm xã hội (CLO6).
6. **HubSpot Academy — Service & CX Strategy:** [academy.hubspot.com](https://academy.hubspot.com/) — Công cụ số hóa thu thập phản hồi, tự phục vụ và đo lường hiệu quả Marketing dịch vụ (CLO3, CLO5).`,
      config: {},
      estimatedMinutes: 10,
      sortOrder: 1,
    },

    // =========================================================================
    // CHƯƠNG 1: TỔNG QUAN VỀ DỊCH VỤ & MARKETING DỊCH VỤ (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'svm_i01_art1',
      moduleId: 'svm_m01',
      itemType: 'ARTICLE',
      title: 'Bài 1.1: Khái quát về Dịch vụ, 4 Đặc tính IHIP & Phổ Hàng hóa – Dịch vụ',
      summary: 'Khái niệm dịch vụ trong nền kinh tế hiện đại, phân tích sâu 4 đặc tính cốt lõi IHIP kèm thách thức marketing tương ứng và mô hình Phổ Hàng hóa – Dịch vụ.',
      contentText: `# Bài 1.1: Khái quát về Dịch vụ, 4 Đặc tính IHIP & Phổ Hàng hóa – Dịch vụ

## 1. Khái niệm Dịch vụ và vị thế trong nền kinh tế hiện đại

Trong nền kinh tế thế kỷ 21, khu vực dịch vụ đóng góp hơn 65%–75% GDP tại các nền kinh tế phát triển và hơn 42% GDP tại Việt Nam. Theo **Christopher Lovelock & Jochen Wirtz** cùng **Hà Nam Khánh Giao (2019)**, **Dịch vụ (Services)** là *những hoạt động kinh tế do một bên cung cấp cho bên kia nhằm tạo ra giá trị, lợi ích và sự thay đổi mong muốn cho người nhận (hoặc tài sản của họ) mà thường **không dẫn đến quyền sở hữu** đối với bất kỳ yếu tố vật chất nào*.

Thực tế rất ít sản phẩm hoàn toàn thuần vật chất hoặc thuần vô hình; chúng nằm dọc theo **Phổ Hàng hóa – Dịch vụ (Tangibility Spectrum)** của Lynn Shostack gồm 5 cấp độ:
1. **Hàng hóa hữu hình thuần túy:** Muối, đường, gạo đóng gói.
2. **Hàng hóa hữu hình kèm dịch vụ bổ trợ:** Ô tô, điện thoại thông minh kèm bảo hành và cập nhật phần mềm.
3. **Hỗn hợp cân bằng (Hybrid):** Nhà hàng ăn uống (thức ăn hữu hình + không gian và phục vụ vô hình).
4. **Dịch vụ chính kèm hàng hóa phụ trợ:** Vận tải hàng không (chuyến bay là chính + suất ăn, vé là phụ).
5. **Dịch vụ thuần túy:** Tư vấn tâm lý, khám chữa bệnh, giảng dạy đại học, tư vấn pháp lý.

## 2. Bốn đặc tính cốt lõi IHIP & Hệ quả thách thức đối với Marketing Dịch vụ

Khác biệt nền tảng khiến Marketing hàng hóa (4P) không đủ sức giải quyết bài toán dịch vụ nằm ở **4 đặc tính kinh điển IHIP**:

| Đặc tính IHIP | Bản chất kinh tế | Thách thức lớn cho Marketing | Giải pháp Marketing Dịch vụ chuẩn mực |
| :--- | :--- | :--- | :--- |
| **1. Tính vô hình (Intangibility)** | Không thể cầm, nắm, nếm, thử trước khi mua; không có bằng sáng chế bảo vệ dễ dàng | Khách hàng cảm thấy **rủi ro nhận thức cao**, khó đánh giá chất lượng trước khi trả tiền | **Hữu hình hóa dịch vụ** qua không gian (*Servicescape*), chứng nhận chuyên gia, đánh giá thực (Reviews), dùng thử miễn phí |
| **2. Tính không thể tách rời (Inseparability)** | Sản xuất và tiêu dùng diễn ra **đồng thời**; khách hàng là "đồng sản xuất" (*Co-producer*) | Nhân viên tuyến đầu và các khách hàng khác trực tiếp ảnh hưởng trải nghiệm; khó mở rộng quy mô đại trà | Tuyển chọn & đào tạo nhân viên tuyến đầu xuất sắc, phân luồng khách hàng, chuẩn hóa quy trình nhượng quyền |
| **3. Tính không đồng nhất (Heterogeneity / Variability)** | Chất lượng biến thiên theo nhân viên, thời điểm, tâm trạng và sự hợp tác của từng khách hàng | Rất khó kiểm soát chất lượng ổn định 100% như dây chuyền sản xuất nhà máy | Thiết kế *Service Blueprint*, chuẩn hóa SOP, ứng dụng công nghệ tự phục vụ (SST/AI) cho khâu lặp lại |
| **4. Tính dễ hư hỏng / Không thể lưu kho (Perishability)** | Ghế trống trên chuyến bay cất cánh hay phòng khách sạn trống đêm nay sẽ **mất vĩnh viễn doanh thu** | Không thể sản xuất sẵn tồn kho để đối phó giờ cao điểm và mùa thấp điểm | Quản trị doanh thu (*Dynamic Pricing*), hệ thống đặt chỗ trước (*Reservation*) và điều phối nhu cầu – năng lực |

> [!EXAMPLE]
> **Tình huống thực tế 1.1 — Ứng dụng IHIP lý giải chiến lược của chuỗi nha khoa hiện đại**
> Dịch vụ niềng răng thẩm mỹ mang tính vô hình và rủi ro nhận thức cực cao. Để hóa giải **Tính vô hình**, chuỗi nha khoa đầu tư phòng khám chuẩn quốc tế sáng sạch (Physical Evidence), công bố bằng cấp bác sĩ và dùng máy scan 3D mô phỏng kết quả hàm răng tương lai ngay trong buổi tư vấn đầu tiên. Để hóa giải **Tính không đồng nhất**, họ chuẩn hóa phác đồ điều trị số hóa xuyên suốt 15 chi nhánh.

> [!TIP]
> **Mẹo nhớ nhanh 4 đặc tính dịch vụ:** Nhớ 4 chữ cái **I – H – I – P** (*Intangibility, Heterogeneity, Inseparability, Perishability*). Khi phân tích bất kỳ doanh nghiệp dịch vụ nào, hãy luôn bắt đầu bằng việc chỉ ra đặc tính IHIP nào đang tạo ra điểm nghẽn lớn nhất cho doanh nghiệp đó!
> Nguồn: Tham khảo phân biệt hàng hóa và dịch vụ tại [Principles of Marketing (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing) và [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'svm_i01_art2',
      moduleId: 'svm_m01',
      itemType: 'ARTICLE',
      title: 'Bài 1.2: Bản chất Marketing Dịch vụ 7P, Tam giác Marketing Dịch vụ & Chu trình R → STP → MM(7P) → I → C',
      summary: 'Mở rộng từ 4P sang 7P (People, Process, Physical Evidence), Tam giác Marketing Dịch vụ của Zeithaml & Bitner và mô hình chiến lược 5 bước R → STP → MM(7P) → I → C.',
      contentText: `# Bài 1.2: Bản chất Marketing Dịch vụ 7P, Tam giác Marketing Dịch vụ & Chu trình R → STP → MM(7P) → I → C

## 1. Mở rộng Marketing hỗn hợp từ 4P sang 7P (Booms & Bitner)

Bởi vì khách hàng dịch vụ trực tiếp bước vào "nhà máy sản xuất dịch vụ" và tương tác với nhân viên trong suốt quá trình tiêu dùng, **4P truyền thống** (*Product, Price, Place, Promotion*) là chưa đủ. **Marketing Dịch vụ** bổ sung thêm **3P mở rộng** tạo thành khung **7P** hoàn chỉnh:
- **P5 — Con người (People):** Tất cả những người tham gia vào quá trình cung cấp dịch vụ — từ nhân viên tuyến đầu (*Frontline*), nhân viên hậu trường (*Backstage*) đến chính bản thân khách hàng và các khách hàng khác đang cùng hiện diện.
- **P6 — Quá trình (Process):** Trình tự các bước, cơ chế, dòng chảy thao tác và hệ thống công nghệ để dịch vụ được chuyển giao nhanh chóng, chính xác và không rào cản.
- **P7 — Bằng chứng vật chất / Môi trường dịch vụ (Physical Evidence / Servicescape):** Mọi yếu tố hữu hình mà khách hàng nhìn thấy, cảm nhận được (kiến trúc, ánh sáng, âm thanh, mùi hương, đồng phục, website, ứng dụng di động, hóa đơn) giúp "hữu hình hóa" lời hứa dịch vụ.

## 2. Tam giác Marketing Dịch vụ (Services Marketing Triangle — Zeithaml & Bitner)

Một doanh nghiệp dịch vụ chỉ thành công khi quản trị đồng bộ **3 cạnh của Tam giác Marketing Dịch vụ**, nối liền 3 đỉnh: **Công ty (Company)** — **Nhân viên (Employees)** — **Khách hàng (Customers)**:

| Cạnh Tam giác | Kết nối hai đỉnh | Nhiệm vụ chiến lược cốt lõi | Công cụ thực thi chủ lực |
| :--- | :--- | :--- | :--- |
| **1. Marketing Bên ngoài (External Marketing)** | Công ty ↔ Khách hàng | **Đưa ra lời hứa (Making the Promise)** | Quảng cáo, PR, Website, Định giá, Thiết kế gói dịch vụ |
| **2. Marketing Nội bộ (Internal Marketing)** | Công ty ↔ Nhân viên | **Tạo điều kiện thực hiện lời hứa (Enabling the Promise)** | Tuyển dụng đúng người, đào tạo, trao quyền, công cụ số hóa, lương thưởng công bằng |
| **3. Marketing Tương tác (Interactive Marketing)** | Nhân viên ↔ Khách hàng | **Thực hiện giữ đúng lời hứa (Keeping the Promise)** | Tương tác trực tiếp tại "Khoảnh khắc sự thật" (*Moments of Truth*), quy trình cung cấp dịch vụ & công nghệ SST |

## 3. Mô hình 5 bước Hoạch định Chiến lược Marketing Dịch vụ: R → STP → MM(7P) → I → C (CLO2)

Trong kỷ nguyên Internet và AI (**Peter Gentsch, 2019**), mọi kế hoạch Marketing dịch vụ chuẩn mực đều vận hành theo chu trình 5 bước khép kín:
1. **R — Research (Nghiên cứu):** Phân tích môi trường vĩ mô (PESTEL), đối thủ, hành vi khách hàng và khoảng cách chất lượng hiện tại.
2. **STP — Segmentation, Targeting, Positioning:** Phân khúc thị trường dịch vụ, lựa chọn phân khúc mục tiêu và định vị giá trị khác biệt rõ nét trong tâm trí khách hàng.
3. **MM (7P) — Marketing Mix 7P:** Triển khai đồng bộ 7 chính sách *Product – Price – Place – Promotion – People – Process – Physical Evidence*.
4. **I — Implementation (Thực thi):** Phân bổ ngân sách, lịch trình, đào tạo nội bộ và tích hợp nền tảng số hóa vận hành.
5. **C — Control (Kiểm soát & Đo lường):** Theo dõi KPI chất lượng (SERVQUAL, CSAT, NPS, RevPAR, Churn Rate) để tối ưu liên tục.

> [!EXAMPLE]
> **Tình huống thực tế 1.2 — Đứt gãy Tam giác Marketing Dịch vụ tại một hãng hàng không giá rẻ**
> Hãng hàng không chạy chiến dịch *Marketing Bên ngoài* cực kỳ rầm rộ với cam kết *"Bay đúng giờ — Tận tâm từng phút"* (đưa ra lời hứa rất cao). Tuy nhiên, hãng cắt giảm mạnh chi phí *Marketing Nội bộ* (nhân viên mặt đất quá tải, thiếu phần mềm cập nhật lịch bay thời gian thực, không được trao quyền hỗ trợ hành khách khi delay). Kết quả: tại *Marketing Tương tác* ở sân bay, nhân viên cáu gắt với hành khách — phá vỡ hoàn toàn lời hứa thương hiệu!

> [!WARNING]
> **Cảnh báo đạo đức trong bối cảnh Internet & AI (CLO6):** Không bao giờ dùng Marketing Bên ngoài để hứa hẹn vượt quá năng lực thực thi của Marketing Nội bộ và Tương tác, đồng thời tuyệt đối không sử dụng các thủ thuật phí ẩn (*Drip Pricing*) hay đánh giá ảo (*Fake Reviews*) để đánh lừa khách hàng trên các nền tảng đặt dịch vụ trực tuyến.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'svm_i01_video',
      moduleId: 'svm_m01',
      itemType: 'VIDEO',
      title: 'Video Chương 1: Services Marketing Triangle Explained — Tam giác Marketing Dịch vụ & Ứng dụng (EPM)',
      summary: 'Video học thuật giải thích rõ 3 cạnh của Tam giác Marketing Dịch vụ (External, Internal, Interactive Marketing) kèm ví dụ thực tế doanh nghiệp.',
      externalUrl: 'https://www.youtube.com/watch?v=3jm4hJ5_n0U',
      contentText: '',
      config: {},
      estimatedMinutes: 8,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'svm_i01_flashcards',
      moduleId: 'svm_m01',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 1: Đặc tính IHIP, 7P & Tam giác Marketing Dịch vụ (6 thẻ)',
      summary: 'Ôn nhanh 4 đặc tính IHIP, 3P mở rộng, 3 cạnh Tam giác Marketing Dịch vụ và chu trình R → STP → MM(7P) → I → C.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'svm_i01_fc1', front: 'Bốn đặc tính cốt lõi IHIP phân biệt Dịch vụ với Hàng hóa hữu hình là gì?', back: 'Intangibility (Tính vô hình), Heterogeneity (Tính không đồng nhất), Inseparability (Tính không thể tách rời sản xuất – tiêu dùng) và Perishability (Tính dễ hư hỏng/không thể lưu kho).', hint: 'I – H – I – P.' },
          { id: 'svm_i01_fc2', front: 'Ba yếu tố "P" mở rộng trong Marketing Hỗn hợp Dịch vụ (7P) so với 4P truyền thống là gì?', back: 'People (Con người), Process (Quá trình cung cấp dịch vụ) và Physical Evidence (Bằng chứng vật chất / Môi trường dịch vụ).', hint: 'Ba chữ P gắn trực tiếp với trải nghiệm cung ứng dịch vụ.' },
          { id: 'svm_i01_fc3', front: 'Nhiệm vụ chiến lược của 3 cạnh trong Tam giác Marketing Dịch vụ là gì?', back: 'Marketing Bên ngoài: Đưa ra lời hứa (Making); Marketing Nội bộ: Tạo điều kiện thực hiện lời hứa (Enabling); Marketing Tương tác: Thực hiện giữ đúng lời hứa (Keeping).', hint: 'Making – Enabling – Keeping the Promise.' },
          { id: 'svm_i01_fc4', front: 'Tính không thể lưu kho (Perishability) tạo ra bài toán quản trị lớn nhất nào cho khách sạn, hàng không?', back: 'Công suất dịch vụ không bán được tại thời điểm hiện tại (phòng trống, ghế bay trống) sẽ mất doanh thu vĩnh viễn — đòi hỏi quản trị năng lực, đặt chỗ và định giá linh hoạt.', hint: 'Không thể cất ghế máy bay trống vào nhà kho để ngày mai bán.' },
          { id: 'svm_i01_fc5', front: 'Chu trình 5 bước R → STP → MM(7P) → I → C trong hoạch định Marketing Dịch vụ viết tắt của gì?', back: 'Research (Nghiên cứu) → Segmentation/Targeting/Positioning → Marketing Mix (7P) → Implementation (Thực thi) → Control (Kiểm soát & Đo lường).', hint: 'Khung xương chuẩn của CLO2.' },
          { id: 'svm_i01_fc6', front: '"Khoảnh khắc sự thật" (Moments of Truth) xảy ra ở cạnh nào của Tam giác Marketing Dịch vụ?', back: 'Xảy ra ở cạnh Marketing Tương tác (Interactive Marketing) — mỗi thời điểm khách hàng tiếp xúc trực tiếp với nhân viên, quy trình hoặc giao diện số của doanh nghiệp để kiểm chứng lời hứa.', hint: 'Nơi lời hứa được kiểm chứng trực tiếp.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'svm_i01_quiz',
      moduleId: 'svm_m01',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 1: Tổng quan về Dịch vụ & Marketing Dịch vụ (6 câu • 10 phút)',
      summary: 'Kiểm tra hiểu biết về 4 đặc tính IHIP, 7P, Tam giác Marketing Dịch vụ và vận dụng vào tình huống thực tế.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'svm_q01_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1',
            content: 'Đặc tính nào của dịch vụ khiến một chiếc ghế trống trên chuyến bay vừa cất cánh trở thành khoản doanh thu mất đi vĩnh viễn không thể bù lại?',
            options: [
              { id: 'a', text: 'Tính dễ hư hỏng / Không thể lưu kho (Perishability)' },
              { id: 'b', text: 'Tính vô hình (Intangibility)' },
              { id: 'c', text: 'Tính đồng nhất tuyệt đối (Homogeneity)' },
              { id: 'd', text: 'Tính sở hữu vật chất vĩnh viễn' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Perishability nghĩa là dịch vụ không thể sản xuất trước để cất kho dự trữ; công suất trống tại thời điểm hiện tại sẽ mất doanh thu vĩnh viễn.',
          },
          {
            id: 'svm_q01_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1',
            content: 'Trong Tam giác Marketing Dịch vụ (Zeithaml & Bitner), cạnh "Marketing Nội bộ" (Internal Marketing) kết nối hai chủ thể nào và thực hiện vai trò gì?',
            options: [
              { id: 'a', text: 'Kết nối Công ty với Nhân viên nhằm tạo điều kiện, đào tạo và trao quyền để thực hiện lời hứa dịch vụ (Enabling the Promise)' },
              { id: 'b', text: 'Kết nối Công ty với Khách hàng để chạy quảng cáo đưa ra lời hứa' },
              { id: 'c', text: 'Kết nối Đối thủ cạnh tranh với Cơ quan thuế' },
              { id: 'd', text: 'Kết nối Khách hàng với Nhà cung cấp bao bì' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Marketing Nội bộ hướng vào nhân viên để trang bị kỹ năng, công cụ, động lực giúp họ có đủ năng lực giữ đúng lời hứa với khách hàng.',
          },
          {
            id: 'svm_q01_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1',
            content: 'Tại sao một phòng khám nha khoa thẩm mỹ lại đầu tư mạnh vào không gian sạch đẹp, trưng bày bằng cấp bác sĩ và sử dụng máy quét 3D mô phỏng kết quả trước khi làm?',
            options: [
              { id: 'a', text: 'Để khắc phục Tính vô hình (Intangibility) của dịch vụ, giúp giảm rủi ro cảm nhận và tạo dựng niềm tin cho khách hàng trước khi mua' },
              { id: 'b', text: 'Để biến dịch vụ nha khoa thành hàng hóa có thể lưu kho 5 năm' },
              { id: 'c', text: 'Để không cần tuyển bác sĩ có chuyên môn cao' },
              { id: 'd', text: 'Để tăng thời gian chờ đợi của bệnh nhân lên mức tối đa' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Vì dịch vụ không thể thử trước khi mua, doanh nghiệp sử dụng bằng chứng vật chất (Physical Evidence) để hữu hình hóa chất lượng dịch vụ.',
          },
          {
            id: 'svm_q01_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1',
            content: 'Trong mô hình Phổ Hàng hóa – Dịch vụ (Tangibility Spectrum), một nhà hàng ăn uống (vừa có món ăn hữu hình vừa có không gian và sự phục vụ vô hình) thuộc nhóm nào?',
            options: [
              { id: 'a', text: 'Hỗn hợp cân bằng giữa hàng hóa và dịch vụ (Hybrid)' },
              { id: 'b', text: 'Hàng hóa hữu hình thuần túy' },
              { id: 'c', text: 'Dịch vụ thuần túy hoàn toàn không có yếu tố vật chất' },
              { id: 'd', text: 'Nguyên liệu thô chưa qua chế biến' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Nhà hàng là ví dụ kinh điển của nhóm Hybrid vì khách hàng đánh giá cân bằng cả chất lượng món ăn (hữu hình) lẫn trải nghiệm phục vụ – không gian (vô hình).',
          },
          {
            id: 'svm_q01_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1',
            content: 'Một chuỗi salon tóc có 10 chi nhánh bị khách hàng phàn nàn rằng cùng một gói cắt nhuộm nhưng chi nhánh A làm rất đẹp, còn chi nhánh B lại làm hư tóc và thái độ thợ kém. Doanh nghiệp đang vướng thách thức lớn nhất từ đặc tính dịch vụ nào và cần ưu tiên giải pháp nào?',
            options: [
              { id: 'a', text: 'Tính không đồng nhất (Heterogeneity) — cần chuẩn hóa quy trình SOP, đào tạo đồng bộ tay nghề thợ và kiểm soát chất lượng chéo giữa các chi nhánh' },
              { id: 'b', text: 'Tính dễ hư hỏng (Perishability) — cần sản xuất sẵn kiểu tóc cất vào kho' },
              { id: 'c', text: 'Chỉ cần tăng ngân sách chạy quảng cáo Facebook mà không cần sửa tay nghề thợ' },
              { id: 'd', text: 'Đóng cửa chi nhánh A để giảm sự so sánh với chi nhánh B' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Sự chênh lệch chất lượng giữa các nhân viên và chi nhánh là biểu hiện điển hình của tính không đồng nhất (Heterogeneity), cần giải quyết bằng chuẩn hóa quy trình và đào tạo.',
          },
          {
            id: 'svm_q01_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1',
            content: 'Một khách sạn chạy quảng cáo rầm rộ cam kết "Check-in siêu tốc 3 phút", nhưng không nâng cấp phần mềm lễ tân và không tăng nhân sự giờ cao điểm khiến khách phải xếp hàng 25 phút. Lỗi đứt gãy này xảy ra ở sự mất cân bằng giữa hai cạnh nào của Tam giác Marketing Dịch vụ?',
            options: [
              { id: 'a', text: 'Marketing Bên ngoài hứa quá mức trong khi Marketing Nội bộ không trang bị đủ năng lực, dẫn đến thất bại tại Marketing Tương tác' },
              { id: 'b', text: 'Marketing Nội bộ làm quá tốt nhưng quên chạy quảng cáo' },
              { id: 'c', text: 'Chỉ do lỗi của khách hàng đến check-in cùng một giờ' },
              { id: 'd', text: 'Không liên quan đến Tam giác Marketing Dịch vụ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tam giác Marketing Dịch vụ đòi hỏi lời hứa bên ngoài phải được hậu thuẫn bằng năng lực nội bộ (nhân sự, công nghệ) để giữ đúng lời hứa khi tương tác.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 2: HÀNH VI KHÁCH HÀNG & QUYẾT ĐỊNH CHẤT LƯỢNG DỊCH VỤ (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'svm_i02_art1',
      moduleId: 'svm_m02',
      itemType: 'ARTICLE',
      title: 'Bài 2.1: Hành vi Khách hàng Dịch vụ 3 Giai đoạn & Thuộc tính Tìm kiếm – Trải nghiệm – Niềm tin',
      summary: '3 giai đoạn tiêu dùng dịch vụ (Trước mua – Tiếp xúc dịch vụ – Sau mua), vùng chấp nhận (Zone of Tolerance) và 3 nhóm thuộc tính đánh giá dịch vụ.',
      contentText: `# Bài 2.1: Hành vi Khách hàng Dịch vụ 3 Giai đoạn & Thuộc tính Tìm kiếm – Trải nghiệm – Niềm tin

## 1. Ba nhóm thuộc tính đánh giá sản phẩm – dịch vụ (Search – Experience – Credence)

Do đặc tính vô hình, cách khách hàng đánh giá dịch vụ khác căn bản so với hàng hóa thông thường. Kinh tế học thông tin phân chia 3 nhóm thuộc tính đánh giá:
1. **Thuộc tính Tìm kiếm (Search Attributes):** Có thể kiểm tra rõ ràng *TRƯỚC khi mua* (màu sắc áo, giá niêm yết, kích thước màn hình điện thoại). Hàng hóa hữu hình giàu thuộc tính này.
2. **Thuộc tính Trải nghiệm (Experience Attributes):** Chỉ có thể đánh giá *TRONG và SAU khi tiêu dùng* (độ ngon của bữa ăn, sự thoải mái của chuyến du lịch, không khí buổi hòa nhạc).
3. **Thuộc tính Niềm tin (Credence Attributes):** Ngay cả *SAU khi tiêu dùng xong*, khách hàng vẫn rất khó tự đánh giá chính xác chất lượng chuyên môn (phẫu thuật y khoa, tư vấn luật sư, sửa chữa động cơ ô tô, kiểm toán tài chính). Với dịch vụ giàu *Credence*, **uy tín thương hiệu, chứng chỉ chuyên môn và truyền miệng (Word-of-Mouth)** là yếu tố quyết định hành vi chọn mua!

## 2. Quy trình Hành vi Khách hàng Dịch vụ 3 Giai đoạn & Vùng Chấp nhận (Zone of Tolerance)

Khác với phễu mua hàng đơn giản, hành trình tiêu dùng dịch vụ gồm **3 giai đoạn sâu sắc**:
- **Giai đoạn 1 — Trước khi mua (Pre-Purchase Stage):** Nhận biết nhu cầu → Tìm kiếm thông tin (đặc biệt tin vào đánh giá từ người dùng thật trên Google Maps/Review hơn là quảng cáo) → Đánh giá các phương án và cân nhắc rủi ro (tài chính, thời gian, tâm lý, sức khỏe).
- **Giai đoạn 2 — Tiếp xúc Dịch vụ (Service Encounter Stage):** Giai đoạn khách hàng trực tiếp tương tác trong "nhà máy dịch vụ" (*Moments of Truth*). Ở đây tồn tại khái niệm **Vùng Chấp nhận (Zone of Tolerance)** nằm giữa 2 ngưỡng kỳ vọng:
  - **Dịch vụ Mong muốn (Desired Service):** Mức chất lượng lý tưởng khách hy vọng nhận được.
  - **Dịch vụ Chấp nhận được (Adequate Service):** Ngưỡng tối thiểu khách còn chấp nhận trước khi nổi giận hoặc rời bỏ.
  - Nếu chất lượng thực tế rơi **dưới ngưỡng Adequate**, khách hàng sẽ bất mãn nặng; nếu vượt **trên ngưỡng Desired**, khách hàng sẽ thích thú và trở thành người truyền bá.
- **Giai đoạn 3 — Sau khi Tiếp xúc (Post-Encounter Stage):** Đánh giá sự thỏa mãn ($P$ vs $E$), hình thành ý định mua lại, truyền miệng tích cực/tiêu cực và mức độ trung thành.

## 3. Các yếu tố hình thành Kỳ vọng Dịch vụ của Khách hàng

Để quản trị hiệu quả *Vùng Chấp nhận*, nhà quản trị cần nhận diện **5 nguồn hình thành kỳ vọng** của khách hàng dịch vụ:
- **Nhu cầu cá nhân & Triết lý dịch vụ cá nhân:** Khách hàng có gu thẩm mỹ tinh tế hoặc đang chịu áp lực thời gian thường đặt mức *Desired Service* rất cao.
- **Lời hứa dịch vụ rõ ràng (Explicit Service Promises):** Thông điệp quảng cáo, báo giá, hợp đồng và cam kết của nhân viên bán hàng.
- **Lời hứa dịch vụ ngầm hiểu (Implicit Service Promises):** Mức giá cao và không gian kiến trúc sang trọng tự động tạo kỳ vọng dịch vụ đẳng cấp tương xứng.
- **Truyền miệng (Word-of-Mouth & e-WOM):** Đánh giá từ bạn bè, chuyên gia và cộng đồng trên Google Maps, Facebook, TikTok.
- **Kinh nghiệm trong quá khứ (Past Experience):** Trải nghiệm trước đây với chính thương hiệu hoặc với các thương hiệu dẫn đầu trong cùng ngành (như tiêu chuẩn phục vụ của khách sạn 5 sao hay hãng bay quốc tế).

> [!EXAMPLE]
> **Tình huống thực tế 2.1 — Vùng Chấp nhận (Zone of Tolerance) thay đổi theo ngữ cảnh khẩn cấp**
> Khi khách hàng đi khám sức khỏe định kỳ thông thường, *Vùng Chấp nhận* cho thời gian chờ khá rộng (từ 10 phút mong muốn đến 35 phút chấp nhận được). Nhưng khi đưa con nhỏ sốt cao đi cấp cứu, ngưỡng *Adequate Service* bị thu hẹp cực nhanh — chỉ cần chờ 5 phút không có y tá tiếp nhận là gia đình đã rơi vào trạng thái hoảng loạn và bức xúc tột độ.

> [!TIP]
> **Mẹo marketing cho dịch vụ giàu Thuộc tính Niềm tin (Credence):** Hãy minh bạch hóa quy trình hậu trường cho khách hàng thấy (ví dụ: garage sửa xe cho khách xem trực tiếp phụ tùng cũ vừa thay, bác sĩ giải thích rõ phim chụp X-quang bằng ngôn ngữ dễ hiểu) để biến sự "mù mờ" thành niềm tin tuyệt đối.
> Nguồn: Tham khảo hành vi người tiêu dùng dịch vụ tại [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'svm_i02_art2',
      moduleId: 'svm_m02',
      itemType: 'ARTICLE',
      title: 'Bài 2.2: Chất lượng Dịch vụ, Mô hình 5 Khoảng cách (GAP Model) & Đo lường SERVQUAL',
      summary: 'Phân tích sâu Mô hình 5 Khoảng cách Chất lượng Dịch vụ (Parasuraman, Zeithaml & Berry), công thức tính điểm SERVQUAL có trọng số và chiến lược thu hẹp từng khoảng cách.',
      contentText: `# Bài 2.2: Chất lượng Dịch vụ, Mô hình 5 Khoảng cách (GAP Model) & Đo lường SERVQUAL

## 1. Mô hình 5 Khoảng cách Chất lượng Dịch vụ (Service Quality GAP Model)

Để chẩn đoán tận gốc nguyên nhân vì sao khách hàng không hài lòng với dịch vụ, **Parasuraman, Zeithaml & Berry** xây dựng **Mô hình 5 Khoảng cách (GAP Model)** — nền tảng lý thuyết kinh điển nhất của Marketing Dịch vụ:

- **Khoảng cách Khách hàng — GAP 5 (Customer Gap):** Sự chênh lệch giữa **Dịch vụ kỳ vọng ($E$)** và **Dịch vụ cảm nhận thực tế ($P$)**. GAP 5 là kết quả tổng hợp của **4 Khoảng cách Nhà cung cấp (Provider Gaps 1–4)**:

| Khoảng cách Nhà cung cấp | Bản chất nguyên nhân gây lỗi | Giải pháp thu hẹp khoảng cách |
| :--- | :--- | :--- |
| **GAP 1 — Khoảng cách Lắng nghe (Listening Gap)** | Ban lãnh đạo **không hiểu đúng** điều khách hàng thực sự kỳ vọng | Tăng cường nghiên cứu thị trường, lắng nghe trực tiếp tuyến đầu, phân tích phản hồi VoC và giảm tầng nấc quản lý |
| **GAP 2 — Khoảng cách Thiết kế & Tiêu chuẩn (Design Gap)** | Đã hiểu khách muốn gì nhưng **không thiết kế được quy trình/tiêu chuẩn dịch vụ** đáp ứng đúng | Vẽ *Service Blueprinting*, xây dựng tiêu chuẩn SLA định lượng theo khách hàng, thiết kế *Servicescape* đồng bộ |
| **GAP 3 — Khoảng cách Thực thi (Performance Gap)** | Có tiêu chuẩn rất hay trên giấy nhưng nhân viên tuyến đầu **không thực hiện đúng chuẩn** | Tuyển dụng – đào tạo – trao quyền nhân viên, quản trị năng lực giờ cao điểm, đồng bộ đối tác trung gian |
| **GAP 4 — Khoảng cách Truyền thông (Communication Gap)** | Quảng cáo/Sales **hứa hẹn quá mức** so với chất lượng thực tế cung cấp được | Đồng bộ phòng Marketing với phòng Vận hành, quản trị kỳ vọng khách hàng trung thực (CLO6) |

## 2. Công thức định lượng Chất lượng Dịch vụ SERVQUAL có trọng số (KaTeX)

Chất lượng dịch vụ tổng thể cảm nhận ($SQ$) được đo qua 5 thành phần SERVQUAL (*Độ tin cậy, Khả năng đáp ứng, Sự đảm bảo, Sự đồng cảm, Phương tiện hữu hình*), mỗi thành phần có trọng số tầm quan trọng $w_j$ ($\sum_{j=1}^{5} w_j = 1$):

$$SQ_j = P_j - E_j \qquad \text{và} \qquad SQ_{total} = \sum_{j=1}^{5} w_j (P_j - E_j)$$

> [!EXAMPLE]
> **Ví dụ tính toán có lời giải 2.2 — Chẩn đoán chất lượng dịch vụ khách sạn bằng SERVQUAL**
> Khảo sát 200 khách lưu trú tại một khách sạn 4 sao (thang điểm 1–7) thu được bảng số liệu:
> - Độ tin cậy ($w_1 = 30\%$): $P_1 = 5,4$, $E_1 = 6,2 \Rightarrow SQ_1 = -0,8$.
> - Khả năng đáp ứng ($w_2 = 25\%$): $P_2 = 5,0$, $E_2 = 6,4 \Rightarrow SQ_2 = -1,4$.
> - Sự đảm bảo ($w_3 = 20\%$): $P_3 = 6,1$, $E_3 = 6,0 \Rightarrow SQ_3 = +0,1$.
> - Sự đồng cảm ($w_4 = 15\%$): $P_4 = 5,8$, $E_4 = 6,0 \Rightarrow SQ_4 = -0,2$.
> - Phương tiện hữu hình ($w_5 = 10\%$): $P_5 = 6,5$, $E_5 = 6,1 \Rightarrow SQ_5 = +0,4$.
>
> **Tính điểm chất lượng tổng hợp có trọng số:**
> $$SQ_{total} = 0,30(-0,8) + 0,25(-1,4) + 0,20(+0,1) + 0,15(-0,2) + 0,10(+0,4)$$
> $$SQ_{total} = -0,24 - 0,35 + 0,02 - 0,03 + 0,04 = \mathbf{-0,56}$$
> **Kết luận quản trị:** Khách sạn đang có **GAP 5 âm (-0,56)**, nguyên nhân lớn nhất nằm ở *Khả năng đáp ứng* (-0,35 điểm trọng số) và *Độ tin cậy* (-0,24). Ban giám đốc phải rà soát ngay GAP 2 & GAP 3 tại khâu lễ tân và dọn phòng!

> [!WARNING]
> **Sai lầm hay gặp khi áp dụng GAP Model:** Nhiều doanh nghiệp thấy GAP 5 âm liền vội vàng tăng ngân sách quảng cáo đẹp hơn — hành động này vô tình **mở rộng thêm GAP 4 (Communication Gap)** khiến kỳ vọng $E$ càng tăng và sự thất vọng càng nặng nề hơn!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'svm_i02_video',
      moduleId: 'svm_m02',
      itemType: 'VIDEO',
      title: 'Video Chương 2: Service Quality GAP Model — Mô hình 5 Khoảng cách Chất lượng Dịch vụ',
      summary: 'Video giảng giải chi tiết 5 khoảng cách trong Mô hình GAP (GAP 1 đến GAP 5) và cách doanh nghiệp dịch vụ đóng kín khoảng cách kỳ vọng.',
      externalUrl: 'https://www.youtube.com/watch?v=-GVxmuTG5Bs',
      contentText: '',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'svm_i02_flashcards',
      moduleId: 'svm_m02',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 2: Hành vi Khách hàng & Mô hình 5 Khoảng cách GAP (6 thẻ)',
      summary: 'Ôn tập Search/Experience/Credence, Zone of Tolerance và 5 khoảng cách GAP 1–5 trong chất lượng dịch vụ.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'svm_i02_fc1', front: 'Thuộc tính Niềm tin (Credence Attributes) của dịch vụ là gì? Cho ví dụ.', back: 'Là những thuộc tính mà ngay cả SAU khi đã sử dụng dịch vụ xong, khách hàng vẫn rất khó tự đánh giá chính xác chất lượng chuyên môn (ví dụ: phẫu thuật y tế, tư vấn luật, sửa động cơ xe).', hint: 'Khách phải đặt niềm tin vào uy tín và chuyên môn nhà cung cấp.' },
          { id: 'svm_i02_fc2', front: 'Vùng Chấp nhận (Zone of Tolerance) nằm giữa hai mức kỳ vọng nào của khách hàng?', back: 'Nằm giữa Dịch vụ Mong muốn (Desired Service — mức lý tưởng) và Dịch vụ Chấp nhận được (Adequate Service — ngưỡng tối thiểu khách còn chịu được).', hint: 'Desired Service (trên) vs Adequate Service (dưới).' },
          { id: 'svm_i02_fc3', front: 'GAP 1 (Listening Gap) trong Mô hình 5 Khoảng cách chất lượng dịch vụ phản ánh điều gì?', back: 'Khoảng cách giữa kỳ vọng thực sự của khách hàng với nhận thức của ban lãnh đạo về kỳ vọng đó (do thiếu nghiên cứu và thiếu lắng nghe tuyến đầu).', hint: 'Lãnh đạo hiểu sai điều khách hàng muốn.' },
          { id: 'svm_i02_fc4', front: 'GAP 3 (Performance Gap) xảy ra khi nào?', back: 'Khi doanh nghiệp đã thiết kế tiêu chuẩn dịch vụ rất tốt trên giấy nhưng đội ngũ nhân viên tuyến đầu không thực hiện đúng chuẩn đó trên thực tế.', hint: 'Tiêu chuẩn hay nhưng thực thi yếu.' },
          { id: 'svm_i02_fc5', front: 'GAP 4 (Communication Gap) phát sinh từ nguyên nhân nào?', back: 'Từ sự chênh lệch giữa chất lượng dịch vụ thực tế cung cấp với những lời hứa phóng đại trong quảng cáo, truyền thông và đội ngũ bán hàng.', hint: 'Hứa quá mức so với năng lực thực tế.' },
          { id: 'svm_i02_fc6', front: 'Mối quan hệ giữa GAP 5 (Customer Gap) và 4 khoảng cách nhà cung cấp (GAP 1–4)?', back: 'GAP 5 = P - E là hệ quả tổng hợp của GAP 1, GAP 2, GAP 3 và GAP 4. Muốn đóng kín GAP 5, doanh nghiệp bắt buộc phải chẩn đoán và đóng kín 4 khoảng cách nội bộ.', hint: 'GAP 5 là triệu chứng bên ngoài; GAP 1–4 là nguyên nhân bên trong.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'svm_i02_quiz',
      moduleId: 'svm_m02',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 2: Hành vi Khách hàng & Chất lượng Dịch vụ GAP (6 câu • 10 phút)',
      summary: 'Kiểm tra phân loại Search/Experience/Credence, Vùng chấp nhận, 5 khoảng cách GAP và tính điểm SERVQUAL.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'svm_q02_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2',
            content: 'Dịch vụ nào sau đây có tỷ trọng Thuộc tính Niềm tin (Credence Attributes) CAO NHẤT (khách hàng rất khó tự đánh giá chất lượng chuyên môn ngay cả sau khi sử dụng)?',
            options: [
              { id: 'a', text: 'Dịch vụ phẫu thuật tim mạch và tư vấn pháp lý chuyên sâu' },
              { id: 'b', text: 'Mua một chiếc áo sơ mi may sẵn tại cửa hàng' },
              { id: 'c', text: 'Mua nước suối đóng chai tại siêu thị' },
              { id: 'd', text: 'Thuê xe đạp công cộng dạo công viên' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Phẫu thuật y khoa và tư vấn pháp lý đòi hỏi tri thức chuyên môn rất cao nên khách hàng hầu như không thể tự kiểm chứng kỹ thuật mà phải dựa vào uy tín, chứng chỉ.',
          },
          {
            id: 'svm_q02_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2',
            content: 'Trong Mô hình 5 Khoảng cách Chất lượng Dịch vụ (GAP Model), khoảng cách phát sinh khi quảng cáo hứa hẹn quá mức so với dịch vụ thực tế cung cấp gọi là gì?',
            options: [
              { id: 'a', text: 'GAP 4 — Khoảng cách Truyền thông (Communication Gap)' },
              { id: 'b', text: 'GAP 1 — Khoảng cách Lắng nghe (Listening Gap)' },
              { id: 'c', text: 'GAP 2 — Khoảng cách Thiết kế (Design Gap)' },
              { id: 'd', text: 'GAP 3 — Khoảng cách Thực thi (Performance Gap)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'GAP 4 là khoảng cách giữa dịch vụ thực tế cung cấp và thông điệp truyền thông ra bên ngoài.',
          },
          {
            id: 'svm_q02_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2',
            content: 'Một chuỗi nhà hàng đã nghiên cứu kỹ khách hàng và ban hành bộ quy chuẩn phục vụ 5 sao rất chi tiết, nhưng nhân viên thời vụ mới tuyển không được đào tạo bài bản nên thường xuyên giao nhầm món và quên cười chào khách. Chuỗi nhà hàng đang mắc khoảng cách nào?',
            options: [
              { id: 'a', text: 'GAP 3 — Khoảng cách Thực thi dịch vụ (Performance Gap)' },
              { id: 'b', text: 'GAP 1 — Ban lãnh đạo không nghiên cứu khách hàng' },
              { id: 'c', text: 'GAP 2 — Không có bộ quy chuẩn dịch vụ bằng văn bản' },
              { id: 'd', text: 'GAP 4 — Không chạy quảng cáo truyền thông' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Đã có quy chuẩn tốt (GAP 1 & 2 đã đóng) nhưng nhân viên không thực thi đúng chuẩn trên thực tế chính là GAP 3 (Performance Gap).',
          },
          {
            id: 'svm_q02_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2',
            content: 'Điều gì xảy ra với "Vùng Chấp nhận" (Zone of Tolerance) của khách hàng khi họ gặp tình huống khẩn cấp (như cấp cứu y tế hoặc trễ chuyến bay nối chuyến)?',
            options: [
              { id: 'a', text: 'Ngưỡng Dịch vụ Chấp nhận được (Adequate Service) tăng vọt lên rất cao, làm Vùng Chấp nhận bị thu hẹp lại đáng kể' },
              { id: 'b', text: 'Vùng Chấp nhận mở rộng ra vô hạn vì khách hàng sẵn sàng chờ đợi bao lâu cũng được' },
              { id: 'c', text: 'Khách hàng hạ thấp hoàn toàn Dịch vụ Mong muốn xuống mức 0' },
              { id: 'd', text: 'Vùng Chấp nhận không bao giờ thay đổi trong mọi tình huống' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Trong tình huống khẩn cấp, mức độ kiên nhẫn của khách hàng giảm mạnh nên ngưỡng tối thiểu (Adequate Service) tăng cao và Zone of Tolerance thu hẹp nhanh chóng.',
          },
          {
            id: 'svm_q02_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2',
            content: 'Khảo sát SERVQUAL cho một trung tâm tiếng Anh gồm 2 nhóm tiêu chí chính: Giảng dạy (trọng số 60%, P=5,5, E=6,0) và Cơ sở vật chất (trọng số 40%, P=6,5, E=6,0). Điểm chất lượng dịch vụ tổng hợp có trọng số (SQ_total) bằng bao nhiêu?',
            options: [
              { id: 'a', text: '-0,10' },
              { id: 'b', text: '+0,10' },
              { id: 'c', text: '-0,50' },
              { id: 'd', text: '0,00' },
            ],
            correctOptionIds: ['a'],
            explanation: 'SQ_total = 0,60 × (5,5 - 6,0) + 0,40 × (6,5 - 6,0) = 0,60 × (-0,5) + 0,40 × (+0,5) = -0,30 + 0,20 = -0,10.',
          },
          {
            id: 'svm_q02_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2',
            content: 'Một garage bảo dưỡng ô tô cao cấp muốn giảm tâm lý nghi ngờ của khách hàng đối với dịch vụ giàu Thuộc tính Niềm tin (sợ bị báo khống lỗi, tráo linh kiện). Giải pháp Marketing Dịch vụ nào hiệu quả nhất?',
            options: [
              { id: 'a', text: 'Lắp kính trong suốt khu vực xưởng sửa chữa, quay video kiểm tra xe gửi qua Zalo và trả lại toàn bộ linh kiện cũ kèm báo giá minh bạch trước khi thay' },
              { id: 'b', text: 'Đóng kín cửa xưởng không cho khách nhìn vào để giữ bí mật nghề nghiệp' },
              { id: 'c', text: 'Chỉ báo tổng tiền sau khi đã tự ý thay hết phụ tùng mà không hỏi ý kiến khách' },
              { id: 'd', text: 'Phát tờ rơi giảm giá 5% ngoài ngã tư mà không thay đổi quy trình minh bạch' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Minh bạch hóa quy trình hậu trường và cung cấp bằng chứng trực quan là cách hiệu quả nhất để xây dựng niềm tin cho dịch vụ giàu Credence Attributes.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 3: QUẢN LÝ QUÁ TRÌNH GIAO TIẾP & CON NGƯỜI (PEOPLE) (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'svm_i03_art1',
      moduleId: 'svm_m03',
      itemType: 'ARTICLE',
      title: 'Bài 3.1: Con người (People) trong 7P, Xung đột Vai trò & Quản trị Lao động Cảm xúc Tuyến đầu',
      summary: 'Vai trò kép của nhân viên tuyến đầu (Boundary Spanners), 3 loại xung đột vai trò phổ biến, lao động cảm xúc (Emotional Labor) và quản trị khách hàng đồng hiện diện.',
      contentText: `# Bài 3.1: Con người (People) trong 7P, Xung đột Vai trò & Quản trị Lao động Cảm xúc Tuyến đầu

## 1. Tại sao "Con người" (People) chính là Dịch vụ trong mắt khách hàng?

Trong nhiều ngành dịch vụ tiếp xúc cao (nhà hàng, khách sạn, ngân hàng, giáo dục, y tế, hàng không), **nhân viên tuyến đầu (Frontline Employees / Boundary Spanners)** không chỉ là người giao dịch vụ — **họ chính là dịch vụ, là thương hiệu và là người làm Marketing trực tiếp**. Thậm chí, nghiên cứu chỉ ra hơn 68% khách hàng rời bỏ doanh nghiệp dịch vụ vì cảm thấy *thái độ thờ ơ của nhân viên*, chứ không phải vì giá đắt!

Yếu tố **People** trong 7P bao gồm cả 2 phía:
- **Nhân viên cung cấp dịch vụ:** Cả tuyến đầu (tiếp xúc trực tiếp) và hậu trường (hỗ trợ gián tiếp).
- **Khách hàng đồng hiện diện (Other Customers):** Hành vi của các khách hàng khác trong cùng không gian dịch vụ (ví dụ: người nói chuyện ồn ào trong rạp chiếu phim hay hút thuốc trong quán cà phê) ảnh hưởng trực tiếp đến trải nghiệm của bạn — đòi hỏi doanh nghiệp phải quản trị *tính tương thích giữa các phân khúc khách hàng (Customer Compatibility)*.

## 2. Ba loại Xung đột Vai trò & Lao động Cảm xúc (Emotional Labor) của Nhân viên Tuyến đầu

Vì đứng ngay ranh giới giữa lợi ích của công ty và mong muốn của khách hàng (*Boundary Spanners*), nhân viên tuyến đầu thường xuyên chịu **3 loại xung đột căng thẳng**:
1. **Xung đột Tổ chức – Khách hàng (Organization vs. Client Conflict):** Công ty ép quy định cứng nhắc (ví dụ: không hoàn vé, ép bán thêm gói phụ trợ) trong khi khách hàng đang gặp hoàn cảnh khó khăn cần hỗ trợ linh hoạt.
2. **Xung đột Cá nhân – Vai trò (Person vs. Role Conflict):** Khi nhân viên bị yêu cầu phải tươi cười niềm nở ngay cả khi bị một khách hàng vô lý lớn tiếng xúc phạm.
3. **Xung đột giữa các Khách hàng (Inter-Client Conflict):** Khi phục vụ yêu cầu riêng của khách A làm chậm trễ hoặc ảnh hưởng đến quyền lợi của khách B đang xếp hàng phía sau.

Để duy trì nụ cười chuyên nghiệp dưới áp lực, nhân viên phải thực hiện **Lao động Cảm xúc (Emotional Labor — Arlie Hochschild)**:
- **Diễn xuất bề mặt (Surface Acting):** Gượng cười bên ngoài dù bên trong đang bực bội — rất nhanh gây kiệt sức cảm xúc (*Burnout*) và khách hàng dễ nhận ra sự giả tạo.
- **Diễn xuất chiều sâu (Deep Acting):** Chủ động thấu cảm, đặt mình vào vị trí khách hàng để cảm xúc tích cực xuất phát tự nhiên từ bên trong — vừa bền vững cho sức khỏe tinh thần nhân viên vừa tạo trải nghiệm chân thành.

## 3. Giao tiếp Tuyến đầu hiệu quả trong Tiếp xúc Dịch vụ (Service Encounter Communication)

Chất lượng tương tác của yếu tố *People* được quyết định bởi **4 kỹ năng giao tiếp cốt lõi** tại điểm chạm:
1. **Chào đón bằng quy tắc 10/5:** Khi khách còn cách 3 mét (10 feet), giao tiếp bằng ánh mắt và mỉm cười; khi khách đến gần 1,5 mét (5 feet), chủ động chào hỏi bằng lời nói ấm áp.
2. **Lắng nghe tích cực & Đồng cảm không phán xét:** Tập trung 100% vào nhu cầu khách hàng, gật đầu xác nhận và ghi chú rõ các yêu cầu đặc biệt.
3. **Ngôn ngữ cơ thể & Giọng điệu nhất quán:** Tư thế mở, cử chỉ hướng dẫn bằng cả bàn tay (không chỉ trỏ một ngón), giọng nói rõ ràng, tốc độ vừa phải.
4. **Cá nhân hóa tinh tế:** Gọi tên khách hàng (khi phù hợp), ghi nhớ thói quen quen thuộc của khách hàng thân thiết để tạo cảm giác được trân trọng.

> [!EXAMPLE]
> **Tình huống thực tế 3.1 — Xử lý Xung đột giữa các Khách hàng tại quán cà phê học tập**
> Một chuỗi cà phê nhận thấy hai nhóm khách hàng thường xung đột không gian: nhóm sinh viên/freelancer cần yên tĩnh làm việc và nhóm gia đình có trẻ nhỏ vui chơi ồn ào. Thay vì từ chối một bên, chuỗi áp dụng chiến lược quản trị *Customer Compatibility*: chia rõ tầng trệt làm khu vực trò chuyện năng động (có ghế trẻ em) và tầng lầu làm "Khu vực Yên tĩnh" (*Quiet Zone*) có nhiều ổ cắm điện và ánh sáng tập trung.

> [!TIP]
> **Mẹo giao tiếp tuyến đầu "Lắng nghe trước – Hướng dẫn sau":** Trong quá trình giao tiếp dịch vụ, 70% sai sót hiểu nhầm xuất phát từ việc nhân viên vội trả lời trước khi hiểu hết nhu cầu của khách. Hãy áp dụng kỹ thuật *Tóm tắt xác nhận* (*"Dạ em xin xác nhận lại nhu cầu của anh/chị là..."*) trước khi thực hiện dịch vụ.
> Nguồn: Tham khảo quản trị nhân sự tuyến đầu và giao tiếp dịch vụ tại [Business Communication for Success (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'svm_i03_art2',
      moduleId: 'svm_m03',
      itemType: 'ARTICLE',
      title: 'Bài 3.2: Chuỗi Dịch vụ – Lợi nhuận (Service–Profit Chain), Marketing Nội bộ & Văn hóa Dịch vụ',
      summary: 'Cơ chế vận hành Chuỗi Dịch vụ – Lợi nhuận của Heskett, 4 chiến lược xây dựng đội ngũ dịch vụ xuất sắc (Tuyển đúng – Phát triển – Trao quyền – Giữ chân) và Văn hóa Dịch vụ.',
      contentText: `# Bài 3.2: Chuỗi Dịch vụ – Lợi nhuận (Service–Profit Chain), Marketing Nội bộ & Văn hóa Dịch vụ

## 1. Chuỗi Dịch vụ – Lợi nhuận (Service–Profit Chain — Heskett et al., Harvard Business Review)

Công trình nghiên cứu kinh điển của Trường Kinh doanh Harvard chứng minh mối quan hệ nhân quả trực tiếp từ môi trường làm việc nội bộ đến lợi nhuận tài chính bền vững qua **7 mắt xích liên hoàn**:

$$\text{Chất lượng Dịch vụ Nội bộ} \rightarrow \text{Sự hài lòng Nhân viên} \rightarrow \text{Gắn bó \& Năng suất Nhân viên} \rightarrow \text{Giá trị Dịch vụ Bên ngoài} \rightarrow \text{Sự hài lòng Khách hàng} \rightarrow \text{Trung thành Khách hàng} \rightarrow \text{Tăng trưởng Doanh thu \& Lợi nhuận}$$

Nói cách khác, **lợi nhuận của doanh nghiệp dịch vụ không phải là mục tiêu tự thân, mà là hệ quả tất yếu khi doanh nghiệp chăm sóc xuất sắc nhân viên để nhân viên chăm sóc xuất sắc khách hàng.**

## 2. Bốn trụ cột chiến lược quản trị Con người & Marketing Nội bộ (Vòng tròn Năng lực Dịch vụ)

Để đóng kín GAP 3 (Khoảng cách Thực thi), nhà quản trị Marketing Dịch vụ triển khai **4 trụ cột quản trị nhân sự tuyến đầu**:
1. **Tuyển đúng người ngay từ đầu (Hire the Right People):** Tuyển dựa trên **Thái độ phục vụ & Sự thấu cảm (Service Inclination)** trước kỹ năng kỹ thuật — *"Tuyển thái độ, đào tạo kỹ năng"*.
2. **Đào tạo & Phát triển năng lực liên tục (Develop People to Deliver Quality):** Huấn luyện cả chuyên môn nghiệp vụ lẫn kỹ năng giao tiếp, quản trị cảm xúc, đóng vai xử lý tình huống khó (*Role-play*).
3. **Cung cấp hệ thống hỗ trợ & Trao quyền hợp lý (Provide Support Systems & Empowerment):** Trang bị công nghệ tra cứu nhanh (CRM, POS di động) và trao quyền hạn mức xử lý sự cố tức thời (ví dụ: nhân viên Ritz-Carlton nổi tiếng được trao quyền chi tới 2.000 USD/khách để giải quyết sự cố hoặc tạo trải nghiệm bất ngờ mà không cần xin phép cấp trên).
4. **Đo lường, Khen thưởng & Giữ chân nhân tài (Retain the Best People):** Ghi nhận công bằng cả chỉ số hài lòng khách hàng (CSAT) lẫn hiệu suất, tạo lộ trình thăng tiến rõ ràng để kéo giảm tỷ lệ nghỉ việc tuyến đầu (*Employee Turnover*).

## 3. Xây dựng Văn hóa Dịch vụ (Service Culture) & Giao tiếp Đa kênh Đồng bộ

**Văn hóa dịch vụ** là hệ giá trị cốt lõi nơi *việc mang lại trải nghiệm tuyệt vời cho cả khách hàng nội bộ và khách hàng bên ngoài trở thành lối sống tự nhiên của mọi thành viên*, ngay cả khi không có quản lý giám sát. Văn hóa này được nuôi dưỡng từ hành động làm gương hằng ngày của lãnh đạo, các câu chuyện tôn vinh nhân viên tận tâm và hệ thống giao tiếp nội bộ minh bạch hai chiều.

> [!EXAMPLE]
> **Tình huống thực tế 3.2 — Tác động tài chính khi giảm tỷ lệ nghỉ việc nhân viên tuyến đầu**
> Một chuỗi quán ăn nhanh có 100 nhân viên phục vụ ghi nhận tỷ lệ nghỉ việc lên tới 60%/năm (mỗi năm phải tuyển mới và đào tạo lại 60 người với chi phí 8 triệu VNĐ/người = 480 triệu VNĐ/năm, chưa kể chất lượng phục vụ chập chờn gây mất khách). Khi chuỗi cải thiện ca làm việc linh hoạt, trao thưởng theo điểm CSAT cửa hàng và đào tạo thăng tiến lên Cửa hàng phó nội bộ, tỷ lệ nghỉ việc giảm xuống 25%/năm — tiết kiệm trực tiếp 280 triệu VNĐ chi phí tuyển dụng và nâng điểm đánh giá Google Maps từ 3,9 lên 4,6 sao.

> [!WARNING]
> **Cảnh báo đạo đức về "Trao quyền giả tạo" và Kiệt sức cảm xúc (CLO6):** Nhiều doanh nghiệp hô khẩu hiệu "trao quyền cho nhân viên" nhưng lại trừ lương khắc nghiệt ngay khi nhân viên linh hoạt hỗ trợ khách hàng. Sự thiếu nhất quán và đối xử bất công với nhân viên nội bộ là con đường nhanh nhất phá hủy Chuỗi Dịch vụ – Lợi nhuận.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'svm_i03_video',
      moduleId: 'svm_m03',
      itemType: 'VIDEO',
      title: 'Video Chương 3: 7 Ps of Marketing — Vai trò Con người (People) & Marketing Hỗn hợp Dịch vụ',
      summary: 'Video phân tích chi tiết vai trò yếu tố Con người (People), giao tiếp tuyến đầu và phối hợp đồng bộ 7P trong Marketing dịch vụ.',
      externalUrl: 'https://www.youtube.com/watch?v=ij39z2P_aQI',
      contentText: '',
      config: {},
      estimatedMinutes: 9,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'svm_i03_flashcards',
      moduleId: 'svm_m03',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 3: Con người (People), Giao tiếp & Chuỗi Dịch vụ – Lợi nhuận (6 thẻ)',
      summary: 'Ôn tập Boundary Spanners, 3 xung đột vai trò, Surface vs Deep Acting, Customer Compatibility và Service–Profit Chain.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'svm_i03_fc1', front: 'Nhân viên tuyến đầu (Boundary Spanners) đóng vai trò gì trong doanh nghiệp dịch vụ?', back: 'Là cầu nối trực tiếp đứng ở ranh giới giữa tổ chức và khách hàng — vừa chuyển giao dịch vụ, vừa đại diện hình ảnh thương hiệu và thu thập phản hồi thị trường.', hint: 'Người đứng ở ranh giới công ty và khách hàng.' },
          { id: 'svm_i03_fc2', front: 'Phân biệt Diễn xuất bề mặt (Surface Acting) và Diễn xuất chiều sâu (Deep Acting) trong Lao động cảm xúc?', back: 'Surface Acting là gượng cười giả tạo bên ngoài dù bên trong bực bội (dễ gây kiệt sức Burnout); Deep Acting là chủ động thấu cảm từ bên trong để cảm xúc tích cực tỏa ra tự nhiên.', hint: 'Gượng cười giả tạo vs Thấu cảm chân thành từ bên trong.' },
          { id: 'svm_i03_fc3', front: 'Quản trị "Tính tương thích giữa các khách hàng" (Customer Compatibility) nghĩa là gì?', back: 'Là việc phân vùng không gian, thời gian hoặc quy tắc ứng xử hợp lý để các nhóm khách hàng khác nhau (ví dụ nhóm cần yên tĩnh và nhóm vui chơi) không gây xung đột ảnh hưởng trải nghiệm của nhau.', hint: 'Giảm xung đột giữa các khách hàng cùng hiện diện.' },
          { id: 'svm_i03_fc4', front: 'Mắt xích khởi đầu của Chuỗi Dịch vụ – Lợi nhuận (Service–Profit Chain) là gì?', back: 'Chất lượng Dịch vụ Nội bộ (môi trường làm việc, công cụ hỗ trợ, đào tạo, trao quyền) → tạo Sự hài lòng & Gắn bó của nhân viên → tạo Giá trị dịch vụ bên ngoài → Lợi nhuận bền vững.', hint: 'Bắt đầu từ chất lượng nội bộ dành cho nhân viên.' },
          { id: 'svm_i03_fc5', front: 'Xung đột Tổ chức – Khách hàng (Organization vs. Client Conflict) xảy ra khi nào?', back: 'Khi quy định cứng nhắc của công ty (như cấm đổi trả linh hoạt hoặc ép bán thêm) mâu thuẫn trực tiếp với nhu cầu chính đáng của khách hàng, đẩy nhân viên tuyến đầu vào thế kẹt.', hint: 'Kẹt giữa sếp/quy định cứng và yêu cầu của khách.' },
          { id: 'svm_i03_fc6', front: 'Nguyên tắc vàng khi tuyển dụng nhân viên dịch vụ tuyến đầu là gì?', back: '"Tuyển thái độ, đào tạo kỹ năng" — ưu tiên đánh giá thiên hướng phục vụ (Service Inclination), sự thấu cảm và EQ trước kỹ năng thao tác kỹ thuật.', hint: 'Thái độ quan trọng hơn kỹ năng ban đầu.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'svm_i03_quiz',
      moduleId: 'svm_m03',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 3: Con người & Giao tiếp trong Marketing Dịch vụ (6 câu • 10 phút)',
      summary: 'Kiểm tra hiểu biết về Boundary Spanners, lao động cảm xúc, Customer Compatibility và Chuỗi Dịch vụ – Lợi nhuận.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'svm_q03_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3',
            content: 'Theo mô hình Chuỗi Dịch vụ – Lợi nhuận (Service–Profit Chain), yếu tố nào là mắt xích khởi nguồn trực tiếp tạo nên sự hài lòng và năng suất của nhân viên tuyến đầu?',
            options: [
              { id: 'a', text: 'Chất lượng dịch vụ nội bộ (môi trường làm việc, đào tạo, công cụ hỗ trợ và trao quyền)' },
              { id: 'b', text: 'Tăng giá bán dịch vụ lên mức cao nhất thị trường' },
              { id: 'c', text: 'Cắt giảm toàn bộ ngân sách đào tạo nhân viên mới' },
              { id: 'd', text: 'Thay thế toàn bộ nhân viên con người bằng biển báo giấy' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Chuỗi Dịch vụ – Lợi nhuận bắt đầu từ Chất lượng Dịch vụ Nội bộ dành cho nhân viên, từ đó lan tỏa ra sự hài lòng khách hàng và lợi nhuận.',
          },
          {
            id: 'svm_q03_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3',
            content: 'Trong lý thuyết Lao động Cảm xúc (Emotional Labor), trạng thái nhân viên cố gượng cười bên ngoài dù bên trong đang rất bực bội và căng thẳng được gọi là gì?',
            options: [
              { id: 'a', text: 'Diễn xuất bề mặt (Surface Acting)' },
              { id: 'b', text: 'Diễn xuất chiều sâu (Deep Acting)' },
              { id: 'c', text: 'Trao quyền tuyến đầu (Empowerment)' },
              { id: 'd', text: 'Phân khúc thị trường (Segmentation)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Surface Acting chỉ thay đổi biểu cảm bên ngoài mà không điều chỉnh cảm xúc bên trong, rất nhanh gây kiệt sức cảm xúc (Burnout).',
          },
          {
            id: 'svm_q03_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3',
            content: 'Tại sao yếu tố "Con người" (People) trong Marketing dịch vụ 7P lại bao gồm CẢ "các khách hàng khác đang cùng hiện diện" chứ không chỉ riêng nhân viên của doanh nghiệp?',
            options: [
              { id: 'a', text: 'Vì hành vi, thái độ và sự tương tác của các khách hàng đồng hiện diện trong cùng không gian dịch vụ tác động trực tiếp đến cảm nhận trải nghiệm của nhau' },
              { id: 'b', text: 'Vì doanh nghiệp phải trả lương hàng tháng cho tất cả khách hàng đến cửa hàng' },
              { id: 'c', text: 'Vì nhân viên không được phép giao tiếp với khách hàng' },
              { id: 'd', text: 'Vì dịch vụ chỉ phục vụ tối đa 1 khách hàng trong cả tuần' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Do tính không thể tách rời (Inseparability), khách hàng cùng chia sẻ không gian dịch vụ nên sự tương thích giữa các khách hàng là một phần quan trọng của People.',
          },
          {
            id: 'svm_q03_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3',
            content: 'Khi một hãng hàng không ép nhân viên quầy thu phí hành lý quá cước cứng nhắc ngay cả khi chỉ dư 0,2 kg đối với hành khách lớn tuổi, nhân viên đang trải qua loại xung đột vai trò nào?',
            options: [
              { id: 'a', text: 'Xung đột Tổ chức – Khách hàng (Organization vs. Client Conflict)' },
              { id: 'b', text: 'Xung đột giữa hai đối thủ cạnh tranh' },
              { id: 'c', text: 'Xung đột tỷ giá ngoại tệ quốc tế' },
              { id: 'd', text: 'Xung đột bản quyền hình ảnh quảng cáo' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Nhân viên tuyến đầu bị kẹt giữa quy định quá cứng nhắc của tổ chức và mong muốn được hỗ trợ linh hoạt, nhân văn của khách hàng.',
          },
          {
            id: 'svm_q03_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3',
            content: 'Một khu nghỉ dưỡng cao cấp thường xuyên nhận phàn nàn từ các cặp đôi đi nghỉ tuần trăng mật vì tiếng ồn nô đùa quá lớn của trẻ em tại hồ bơi trung tâm. Giải pháp quản trị yếu tố People nào tối ưu nhất?',
            options: [
              { id: 'a', text: 'Phân tách khu vực hồ bơi dành riêng cho gia đình có trẻ em (Family Pool) và hồ bơi yên tĩnh dành riêng cho người lớn (Adults-Only Quiet Pool)' },
              { id: 'b', text: 'Cấm hoàn toàn trẻ em không được vào khu nghỉ dưỡng vào mọi ngày' },
              { id: 'c', text: 'Yêu cầu các cặp đôi tự mua nút bịt tai khi ra hồ bơi' },
              { id: 'd', text: 'Bật nhạc loa công suất lớn át hết tiếng ồn tại hồ bơi' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Phân vùng không gian hợp lý theo nhóm nhu cầu (Customer Compatibility) giúp làm hài lòng cả hai phân khúc mà không mất doanh thu.',
          },
          {
            id: 'svm_q03_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3',
            content: 'Chuỗi khách sạn muốn giảm tỷ lệ nhân viên lễ tân nghỉ việc và tăng điểm CSAT từ 78% lên 90%. Gói giải pháp Marketing Nội bộ nào phù hợp nhất với Chuỗi Dịch vụ – Lợi nhuận?',
            options: [
              { id: 'a', text: 'Tuyển người có thái độ phục vụ tốt, đào tạo kỹ năng Deep Acting, trang bị phần mềm check-in nhanh và trao quyền hạn mức xử lý sự cố nhỏ kèm thưởng theo CSAT' },
              { id: 'b', text: 'Tăng phạt trừ lương gấp đôi cho mọi lỗi nhỏ và cắt bỏ ngày nghỉ phép' },
              { id: 'c', text: 'Chỉ tuyển nhân viên tạm thời không cần đào tạo để giảm chi phí lương' },
              { id: 'd', text: 'Tăng gấp đôi ngân sách quảng cáo bên ngoài mà không thay đổi điều kiện làm việc nội bộ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Đồng bộ 4 trụ cột Tuyển đúng – Đào tạo – Hỗ trợ công nghệ & Trao quyền – Khen thưởng công bằng sẽ kích hoạt vòng quay tích cực của Chuỗi Dịch vụ – Lợi nhuận.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 4: SẢN PHẨM & ĐỊNH GIÁ TRONG MARKETING DỊCH VỤ (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'svm_i04_art1',
      moduleId: 'svm_m04',
      itemType: 'ARTICLE',
      title: 'Bài 4.1: Sản phẩm Dịch vụ & Mô hình "Bông hoa Dịch vụ" (Flower of Service)',
      summary: 'Cấu trúc sản phẩm dịch vụ gồm Dịch vụ cốt lõi và 8 cánh Dịch vụ bổ trợ (Flower of Service — Lovelock), chiến lược khác biệt hóa và phát triển dịch vụ mới.',
      contentText: `# Bài 4.1: Sản phẩm Dịch vụ & Mô hình "Bông hoa Dịch vụ" (Flower of Service)

## 1. Cấu trúc Sản phẩm Dịch vụ: Dịch vụ Cốt lõi & Dịch vụ Bổ trợ

Một **Sản phẩm dịch vụ (Service Product)** không chỉ có chức năng chính mà là một gói giá trị tổng thể gồm hai tầng:
- **Sản phẩm/Dịch vụ Cốt lõi (Core Product):** Lợi ích trung tâm giải quyết nhu cầu cơ bản của khách hàng (ví dụ: một chiếc giường sạch để ngủ ở khách sạn, một chuyến vận chuyển từ TP.HCM ra Hà Nội). Ngày nay, dịch vụ cốt lõi giữa các đối thủ rất dễ bị sao chép tương đương nhau.
- **Các Dịch vụ Bổ trợ (Supplementary Services):** Các yếu tố bao quanh dịch vụ cốt lõi giúp tạo nên **lợi thế cạnh tranh khác biệt** và nâng cao trải nghiệm tổng thể.

## 2. Mô hình "Bông hoa Dịch vụ" (Flower of Service — Christopher Lovelock)

**Christopher Lovelock** ví sản phẩm dịch vụ như một bông hoa có **nhụy hoa là Dịch vụ Cốt lõi** và **8 cánh hoa là 8 nhóm Dịch vụ Bổ trợ**, chia làm 2 cụm chức năng rõ ràng:

| Cụm 4 Cánh Thuận tiện (Facilitating — Bắt buộc để vận hành) | Cụm 4 Cánh Gia tăng Giá trị (Enhancing — Tạo khác biệt & Cảm xúc) |
| :--- | :--- |
| **1. Thông tin (Information):** Chỉ dẫn đường đi, giờ mở cửa, bảng giá minh bạch, hướng dẫn sử dụng | **5. Tư vấn (Consultation):** Lắng nghe sâu, gợi ý cá nhân hóa, lời khuyên chuyên gia |
| **2. Tiếp nhận đơn hàng (Order-Taking):** Đặt phòng, đặt vé, đăng ký thành viên nhanh chóng không rào cản | **6. Sự hiếu khách (Hospitality):** Chào đón nồng hậu, đồ uống miễn phí, phòng chờ tiện nghi, an ninh chu đáo |
| **3. Lập hóa đơn (Billing):** Hóa đơn chính xác, rõ ràng, xuất hóa đơn điện tử tức thì | **7. Trông giữ & Bảo quản (Safekeeping):** Giữ xe miễn phí, trông trẻ, tủ khóa hành lý, bảo mật dữ liệu |
| **4. Thanh toán (Payment):** Đa dạng phương thức không tiền mặt (QR, thẻ, ví điện tử, tự thanh toán) | **8. Ngoại lệ (Exceptions):** Xử lý yêu cầu đặc biệt (ăn chay/dị ứng), giải quyết khiếu nại và phục hồi sự cố |

## 3. Chiến lược Đóng gói & Phát triển Dịch vụ Mới

Trong thực tiễn kinh doanh dịch vụ, doanh nghiệp liên tục đổi mới sản phẩm theo 3 hướng:
- **Gói dịch vụ theo tầng (Tiered Service Packages):** Phân hạng Phổ thông – Thương gia – Hạng nhất hoặc gói Cơ bản – Tiêu chuẩn – VIP bằng cách thêm/bớt các cánh hoa bổ trợ.
- **Cắt giảm có chủ đích (Unbundling — Mô hình giá rẻ):** Loại bỏ bớt các cánh hoa gia tăng (hành lý ký gửi, suất ăn trên máy bay) để bán dịch vụ cốt lõi với giá siêu cạnh tranh và thu phí riêng từng dịch vụ bổ trợ (Ancillary Revenue).
- **Tích hợp số hóa & AI vào các cánh hoa:** Ứng dụng AI cá nhân hóa cánh hoa *Tư vấn* và *Thông tin* 24/7.

## 4. Quy trình 4 bước Phát triển Dịch vụ Mới (New Service Development — NSD)

Khác với sản phẩm vật lý có thể chế tạo mẫu thử trong phòng thí nghiệm kín, phát triển dịch vụ mới luôn gắn chặt với sự tham gia của khách hàng và nhân viên tuyến đầu qua 4 bước: *(1) Khám phá ý tưởng từ nỗi đau khách hàng & xu hướng công nghệ*, *(2) Thiết kế khái niệm gói dịch vụ (nhụy hoa + 8 cánh hoa) và vẽ Service Blueprint thử nghiệm*, *(3) Chạy thử nghiệm thực địa tại 1–2 chi nhánh mẫu (Pilot Launch) để đo lường phản hồi và tinh chỉnh*, và *(4) Triển khai đồng bộ toàn hệ thống kèm đào tạo nhân viên tuyến đầu*.

> [!EXAMPLE]
> **Tình huống thực tế 4.1 — Khác biệt hóa khách sạn bằng 8 cánh hoa Bông hoa Dịch vụ**
> Hai khách sạn 4 sao cùng nằm trên một tuyến đường biển có chất lượng phòng ngủ (nhụy hoa) gần như giống hệt nhau. Khách sạn B vượt trội hơn hẳn về tỷ lệ quay lại nhờ chăm chút 4 cánh hoa gia tăng: chào đón bằng khăn lạnh và nước thảo mộc đặc sản (*Hospitality*), gợi ý lịch trình ăn uống địa phương theo sở thích từng gia đình (*Consultation*), có khu vui chơi trông trẻ miễn phí (*Safekeeping*) và linh hoạt hỗ trợ check-out trễ khi khách có chuyến bay tối (*Exceptions*).

> [!TIP]
> **Nguyên tắc "Nhụy hoa hỏng thì 8 cánh hoa vô nghĩa":** Đừng chỉ trang trí các cánh hoa gia tăng thật đẹp trong khi bỏ bê dịch vụ cốt lõi (ví dụ: nhà hàng chào đón rất nồng hậu nhưng đồ ăn nấu dở và nguội lạnh). Luôn hoàn thiện 100% nhụy hoa và 4 cánh thuận tiện trước khi sáng tạo 4 cánh gia tăng!
> Nguồn: Tham khảo chiến lược sản phẩm và dịch vụ bổ trợ tại [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'svm_i04_art2',
      moduleId: 'svm_m04',
      itemType: 'ARTICLE',
      title: 'Bài 4.2: Định giá Dịch vụ 3 Trụ cột & Quản trị Doanh thu (Revenue Management — RevPAR)',
      summary: '3 nền tảng định giá dịch vụ (Chi phí – Cạnh tranh – Giá trị cảm nhận), chi phí phi tiền tệ của khách hàng và công thức KaTeX Quản trị doanh thu (ADR, Occupancy, RevPAR).',
      contentText: `# Bài 4.2: Định giá Dịch vụ 3 Trụ cột & Quản trị Doanh thu (Revenue Management — RevPAR)

## 1. Ba trụ cột định giá dịch vụ & Tổng chi phí tiêu dùng của khách hàng

Định giá dịch vụ phức tạp hơn hàng hóa vật chất vì khó tách bạch chi phí cố định chung (mặt bằng, lương đội ngũ, phần mềm) cho từng lượt khách. Nhà quản trị thiết lập mức giá dựa trên **Kiềng 3 chân định giá (Pricing Tripod)**:
1. **Định giá dựa trên Chi phí (Cost-Based — Tạo GIÁ SÀN):** Tính toán điểm hòa vốn và chi phí biên để đảm bảo không bán dưới giá vốn.
2. **Định giá dựa trên Giá trị cảm nhận (Value-Based — Tạo GIÁ TRẦN):** Định giá theo lợi ích thực tế khách hàng nhận được. Lưu ý: khách hàng đánh giá **Giá trị ròng** bằng Lợi ích trừ đi **Tổng chi phí tiêu dùng**, bao gồm cả **Chi phí tiền tệ** lẫn **4 Chi phí phi tiền tệ** (*Chi phí thời gian chờ đợi, Công sức di chuyển, Nỗ lực tâm lý/lo âu và Khó chịu giác quan*). Giảm chi phí phi tiền tệ cho phép doanh nghiệp định giá tiền tệ cao hơn!
3. **Định giá dựa trên Cạnh tranh (Competition-Based — Điểm tham chiếu thị trường):** So sánh tương quan chất lượng – giá với các đối thủ cùng phân khúc.

## 2. Quản trị Doanh thu (Revenue / Yield Management) & Công thức RevPAR (KaTeX)

Do dịch vụ mang tính **không thể lưu kho (Perishability)** và chi phí cố định cao nhưng chi phí biến đổi cho thêm 1 khách rất thấp (ví dụ thêm 1 hành khách lên ghế trống máy bay hay 1 đêm phòng khách sạn), các ngành hàng không, khách sạn, rạp chiếu phim áp dụng **Quản trị Doanh thu (Revenue Management)**: *bán đúng công suất dịch vụ, cho đúng phân khúc khách hàng, vào đúng thời điểm, với đúng mức giá* thông qua **Hàng rào phân biệt giá (Rate Fences)** (như đặt sớm không hoàn hủy, khung giờ thấp điểm, hạng thành viên).

Ba chỉ số cốt lõi đo hiệu quả định giá và quản trị doanh thu trong ngành khách sạn – lưu trú:

$$\text{Tỷ lệ Lấp đầy (Occupancy Rate)} = \frac{\text{Số phòng đã bán}}{\text{Tổng số phòng sẵn có}} \times 100\%$$

$$\text{Giá Phòng Bình quân (ADR — Average Daily Rate)} = \frac{\text{Tổng doanh thu phòng}}{\text{Số phòng đã bán}}$$

$$\text{Doanh thu trên mỗi Phòng Sẵn có (RevPAR)} = \text{Occupancy Rate} \times \text{ADR} = \frac{\text{Tổng doanh thu phòng}}{\text{Tổng số phòng sẵn có}}$$

> [!EXAMPLE]
> **Ví dụ tính toán có lời giải 4.2 — So sánh 2 chiến lược định giá bằng chỉ số RevPAR**
> Một khách sạn có $100$ phòng sẵn có cân nhắc 2 chiến lược giá trong tháng 11:
> - **Chiến lược A (Giảm giá sâu hút khách):** Bán giá bình quân $ADR_A = 1.200.000\text{ VNĐ/đêm}$, đạt tỷ lệ lấp đầy $85\%$ (85 phòng/đêm).
>   $$RevPAR_A = 85\% \times 1.200.000 = \mathbf{1.020.000\text{ VNĐ/phòng sẵn có}}$$
> - **Chiến lược B (Định giá theo giá trị & Hàng rào Rate Fences):** Giữ giá bình quân $ADR_B = 1.600.000\text{ VNĐ/đêm}$, tỷ lệ lấp đầy đạt $70\%$ (70 phòng/đêm).
>   $$RevPAR_B = 70\% \times 1.600.000 = \mathbf{1.120.000\text{ VNĐ/phòng sẵn có}}$$
> **Kết luận:** Chiến lược B vừa tạo doanh thu trên mỗi phòng sẵn có **cao hơn 100.000 VNĐ/đêm** (tương đương +300 triệu VNĐ/tháng cho 100 phòng), vừa phục vụ ít hơn 15 phòng/đêm nên tiết kiệm đáng kể chi phí dọn phòng, điện nước và giữ gìn chất lượng phục vụ cao hơn!

> [!WARNING]
> **Cảnh báo đạo đức về "Phí ẩn" (Drip Pricing) và "Tăng giá trục lợi" (Price Gouging — CLO6):** Định giá linh hoạt (*Dynamic Pricing*) chỉ được công chúng chấp nhận khi **minh bạch, công bằng và có hàng rào giá hợp lý**. Việc quảng cáo giá siêu rẻ nhưng đến bước thanh toán cuối mới cộng thêm hàng loạt phụ phí ẩn hoặc tăng giá gấp 5–10 lần trong thiên tai dịch bệnh sẽ gây phẫn nộ xã hội và phá hủy niềm tin thương hiệu.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'svm_i04_video',
      moduleId: 'svm_m04',
      itemType: 'VIDEO',
      title: 'Video Chương 4: Revenue Management System Explained — Định giá Linh hoạt & Tối ưu Doanh thu Dịch vụ',
      summary: 'Video giải thích cơ chế hoạt động của Quản trị Doanh thu (Revenue Management), phân khúc giá và tối ưu hóa RevPAR trong ngành dịch vụ lưu trú.',
      externalUrl: 'https://www.youtube.com/watch?v=n6z1MmrXNTc',
      contentText: '',
      config: {},
      estimatedMinutes: 7,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'svm_i04_flashcards',
      moduleId: 'svm_m04',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 4: Bông hoa Dịch vụ & Định giá Revenue Management (6 thẻ)',
      summary: 'Ôn tập 8 cánh Bông hoa Dịch vụ, 4 chi phí phi tiền tệ, Kiềng 3 chân định giá, Rate Fences và RevPAR.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'svm_i04_fc1', front: 'Mô hình "Bông hoa Dịch vụ" (Flower of Service) của Christopher Lovelock gồm hai cụm cánh hoa nào?', back: '1) 4 cánh Thuận tiện (Facilitating: Thông tin, Đặt hàng, Hóa đơn, Thanh toán), và 2) 4 cánh Gia tăng giá trị (Enhancing: Tư vấn, Hiếu khách, Trông giữ, Ngoại lệ) bao quanh Dịch vụ cốt lõi.', hint: '4 cánh bắt buộc vận hành + 4 cánh tạo khác biệt.' },
          { id: 'svm_i04_fc2', front: 'Bốn loại Chi phí Phi tiền tệ (Non-monetary Costs) mà khách hàng dịch vụ phải gánh chịu là gì?', back: '1) Chi phí thời gian (chờ đợi), 2) Công sức thể chất (di chuyển, xếp hàng), 3) Chi phí tâm lý (lo âu, sợ rủi ro), và 4) Chi phí giác quan (tiếng ồn, mùi khó chịu, nóng bức).', hint: 'Thời gian – Thể chất – Tâm lý – Giác quan.' },
          { id: 'svm_i04_fc3', front: 'Hàng rào Phân biệt Giá (Rate Fences) trong Quản trị Doanh thu dịch vụ là gì?', back: 'Là các quy tắc vật lý hoặc phi vật lý rõ ràng (như đặt sớm không hoàn hủy, bay khung giờ đêm, hạng thành viên) nhằm ngăn khách sẵn sàng trả giá cao chuyển sang mua mức giá thấp.', hint: 'Quy tắc tách bạch các mức giá một cách công bằng.' },
          { id: 'svm_i04_fc4', front: 'Công thức tính chỉ số RevPAR trong ngành khách sạn – dịch vụ lưu trú?', back: 'RevPAR = Tỷ lệ lấp đầy (Occupancy Rate) × Giá phòng bình quân (ADR) = Tổng doanh thu phòng / Tổng số phòng sẵn có.', hint: 'Doanh thu trên mỗi phòng sẵn có.' },
          { id: 'svm_i04_fc5', front: 'Trong Kiềng 3 chân định giá dịch vụ, yếu tố nào quyết định GIÁ SÀN và yếu tố nào quyết định GIÁ TRẦN?', back: 'Chi phí (Cost-based) quyết định GIÁ SÀN; Giá trị cảm nhận của khách hàng (Value-based) quyết định GIÁ TRẦN; còn Cạnh tranh là điểm tham chiếu ở giữa.', hint: 'Chi phí = Sàn; Giá trị cảm nhận = Trần.' },
          { id: 'svm_i04_fc6', front: 'Chiến lược Unbundling (Tách gói dịch vụ) thường được mô hình kinh doanh nào áp dụng?', back: 'Các hãng hàng không giá rẻ (LCC) tách các dịch vụ bổ trợ (hành lý, chọn chỗ, suất ăn) ra khỏi giá vé cốt lõi để hạ giá vé cơ bản và thu doanh thu phụ trợ (Ancillary Revenue).', hint: 'Tách rời các cánh hoa để bán riêng.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'svm_i04_quiz',
      moduleId: 'svm_m04',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 4: Sản phẩm & Định giá trong Marketing Dịch vụ (6 câu • 10 phút)',
      summary: 'Kiểm tra Bông hoa Dịch vụ, chi phí phi tiền tệ, Rate Fences, RevPAR và đạo đức định giá.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'svm_q04_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4',
            content: 'Trong Mô hình Bông hoa Dịch vụ (Flower of Service), nhóm dịch vụ bổ trợ nào thuộc cụm "Gia tăng giá trị" (Enhancing Services) giúp tạo sự khác biệt và cảm xúc vượt trội?',
            options: [
              { id: 'a', text: 'Tư vấn (Consultation), Sự hiếu khách (Hospitality), Trông giữ (Safekeeping) và Ngoại lệ (Exceptions)' },
              { id: 'b', text: 'Thông tin, Đặt hàng, Lập hóa đơn và Thanh toán' },
              { id: 'c', text: 'Chỉ duy nhất dịch vụ lập hóa đơn giá trị gia tăng' },
              { id: 'd', text: 'Sản xuất nguyên liệu thô và đóng gói container' },
            ],
            correctOptionIds: ['a'],
            explanation: '4 cánh Gia tăng giá trị gồm Consultation, Hospitality, Safekeeping và Exceptions giúp nâng tầm trải nghiệm vượt xa dịch vụ cơ bản.',
          },
          {
            id: 'svm_q04_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4',
            content: 'Trong định giá Quản trị Doanh thu (Revenue Management), quy định "vé máy bay hạng siêu tiết kiệm phải đặt trước 30 ngày và không được hoàn hủy" là ví dụ của công cụ nào?',
            options: [
              { id: 'a', text: 'Hàng rào phân biệt giá (Rate Fences)' },
              { id: 'b', text: 'Bán phá giá độc quyền' },
              { id: 'c', text: 'Chi phí phi tiền tệ giác quan' },
              { id: 'd', text: 'Sơ đồ thiết kế dịch vụ (Service Blueprint)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Rate Fences thiết lập điều kiện đi kèm mức giá ưu đãi để tách bạch phân khúc nhạy cảm giá với phân khúc doanh nhân cần sự linh hoạt.',
          },
          {
            id: 'svm_q04_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4',
            content: 'Tại sao một phòng khám tư nhân có thể thu phí khám cao gấp 3 lần bệnh viện công nhưng nhiều khách hàng vẫn cảm thấy "rất đáng tiền"?',
            options: [
              { id: 'a', text: 'Vì phòng khám giúp khách hàng cắt giảm mạnh các chi phí phi tiền tệ (thời gian chờ đợi, sự mệt mỏi, lo âu tâm lý), từ đó làm tăng Giá trị cảm nhận ròng' },
              { id: 'b', text: 'Vì khách hàng không quan tâm đến số tiền mình bỏ ra' },
              { id: 'c', text: 'Vì phòng khám không cung cấp bất kỳ dịch vụ bổ trợ nào' },
              { id: 'd', text: 'Vì chi phí cố định của phòng khám bằng 0' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Khách hàng cân nhắc tổng chi phí gồm tiền tệ + phi tiền tệ; tiết kiệm 3 giờ chờ đợi và mang lại sự an tâm giúp gia tăng mạnh giá trị cảm nhận.',
          },
          {
            id: 'svm_q04_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4',
            content: 'Hành vi quảng cáo giá vé chỉ 99.000đ nhưng đến bước thanh toán cuối mới tự động cộng thêm hàng loạt khoản phí ẩn bắt buộc khiến tổng tiền lên tới 750.000đ được gọi là gì và gây tác hại nào?',
            options: [
              { id: 'a', text: 'Định giá nhỏ giọt / Phí ẩn (Drip Pricing) — vi phạm tính minh bạch đạo đức định giá và tạo cảm giác bị lừa dối, làm sụt giảm niềm tin khách hàng' },
              { id: 'b', text: 'Định giá theo giá trị cảm nhận chuẩn mực' },
              { id: 'c', text: 'Chiến lược tăng sự hiếu khách trong Bông hoa Dịch vụ' },
              { id: 'd', text: 'Phương pháp giảm chi phí tâm lý hiệu quả nhất' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Drip Pricing gây tổn thương niềm tin nghiêm trọng và thường bị cơ quan bảo vệ người tiêu dùng xử phạt.',
          },
          {
            id: 'svm_q04_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4',
            content: 'Một khách sạn có 80 phòng sẵn có. Trong ngày Thứ Bảy, khách sạn bán được 60 phòng với giá bình quân (ADR) là 1.500.000 VNĐ/đêm. Chỉ số Tỷ lệ lấp đầy và RevPAR của ngày hôm đó lần lượt là bao nhiêu?',
            options: [
              { id: 'a', text: '75% và 1.125.000 VNĐ' },
              { id: 'b', text: '75% và 1.500.000 VNĐ' },
              { id: 'c', text: '60% và 900.000 VNĐ' },
              { id: 'd', text: '80% và 1.200.000 VNĐ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Occupancy = 60 / 80 = 75%. RevPAR = 75% × 1.500.000 = 1.125.000 VNĐ trên mỗi phòng sẵn có.',
          },
          {
            id: 'svm_q04_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4',
            content: 'Một rạp chiếu phim nhận thấy tỷ lệ lấp đầy ghế các suất chiếu sáng Thứ 3 chỉ đạt 20%, trong khi tối Thứ 7 luôn cháy vé 100%. Giải pháp Quản trị Doanh thu (Revenue Management) nào hợp lý nhất?',
            options: [
              { id: 'a', text: 'Áp dụng giá vé ưu đãi sâu "Thứ 3 Vui vẻ" cho phân khúc học sinh – sinh viên để lấp đầy công suất trống giờ thấp điểm, đồng thời giữ nguyên giá chuẩn hoặc gói combo VIP vào tối Thứ 7' },
              { id: 'b', text: 'Tăng giá vé sáng Thứ 3 lên gấp đôi để bù đắp lượng khách ít' },
              { id: 'c', text: 'Giảm giá 50% cho tất cả các suất chiếu tối Thứ 7' },
              { id: 'd', text: 'Đóng cửa hoàn toàn rạp chiếu phim từ Thứ 2 đến Thứ 6' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Phân biệt giá theo khung giờ (Time-based Rate Fence) giúp chuyển dịch một phần khách nhạy cảm giá sang giờ thấp điểm và tối ưu doanh thu giờ cao điểm.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 5: QUẢN TRỊ KÊNH PHÂN PHỐI & XÚC TIẾN TRONG MARKETING DỊCH VỤ (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'svm_i05_art1',
      moduleId: 'svm_m05',
      itemType: 'ARTICLE',
      title: 'Bài 5.1: Quản trị Kênh Phân phối Dịch vụ (Place) — Đa kênh, Nhượng quyền & Chuyển đổi Số',
      summary: '3 hình thức chuyển giao dịch vụ, quản trị địa điểm và thời gian mở cửa, mở rộng quy mô bằng Nhượng quyền thương mại (Franchising) và phân phối số hóa trên nền tảng Internet.',
      contentText: `# Bài 5.1: Quản trị Kênh Phân phối Dịch vụ (Place) — Đa kênh, Nhượng quyền & Chuyển đổi Số

## 1. Ba hình thức chuyển giao trong Phân phối Dịch vụ

Vì dịch vụ không có hàng hóa vật chất lưu kho để chở qua đại lý bán buôn như hàng tiêu dùng, **Phân phối dịch vụ (Service Distribution)** trả lời 3 câu hỏi: *Cung cấp ở đâu (Where)? Khi nào (When)? và Bằng cách nào (How)?* Có **3 phương thức tương tác phân phối** cốt lõi:
1. **Khách hàng đến cơ sở dịch vụ (Customer goes to Service Organization):** Khách sạn, bệnh viện, trường học, rạp chiếu phim, siêu thị. Yếu tố quyết định là **vị trí thuận tiện, bãi giữ xe, mật độ điểm bán và giờ mở cửa linh hoạt**.
2. **Nhà cung cấp đến tận nơi của khách hàng (Service Organization goes to Customer):** Dịch vụ sửa chữa máy lạnh tại nhà, giao đồ ăn tận cửa, chăm sóc y tế tại nhà, vệ sinh công nghiệp.
3. **Giao dịch từ xa qua không gian số (Arm's-Length / Digital Delivery):** Ngân hàng số (*Mobile Banking*), học trực tuyến (*E-learning*), khám bệnh từ xa (*Telemedicine*), nền tảng đặt xe/đặt phòng trực tuyến (OTA như Agoda, Traveloka). Nhờ Internet và AI, ranh giới địa lý và khung giờ phục vụ được mở rộng thành **24/7 không biên giới** (CLO1).

## 2. Kênh Phân phối Trung gian & Mô hình Nhượng quyền Thương mại (Franchising)

Để mở rộng độ phủ nhanh chóng mà không cần tự bỏ 100% vốn đầu tư mặt bằng, doanh nghiệp dịch vụ sử dụng **2 kênh trung gian phổ biến**:
- **Đại lý & Nền tảng trung gian số (Agents, Brokers & OTAs):** Đại lý bảo hiểm, đại lý vé máy bay, nền tảng giao đồ ăn (GrabFood, ShopeeFood) và nền tảng đặt phòng (Booking.com). *Ưu điểm:* tiếp cận ngay hàng triệu người dùng; *Nhược điểm:* phải trả **phí hoa hồng cao (15%–25%)** và mất một phần quyền kiểm soát dữ liệu khách hàng.
- **Nhượng quyền thương mại (Franchising):** Thương hiệu gốc (*Franchisor* — như Highlands Coffee, Mixue, 7-Eleven, Lotteria) chuyển giao thương hiệu, công thức, quy trình SOP và hệ thống quản trị cho đối tác (*Franchisee*) đổi lấy phí nhượng quyền và phí bản quyền định kỳ (*Royalty Fee*). Thách thức sống còn của nhượng quyền là **kiểm soát tính đồng nhất chất lượng** — chỉ 1 cửa hàng nhượng quyền làm ẩu cũng kéo sụp uy tín toàn chuỗi!

## 3. Quản trị Địa điểm, Thời gian Mở cửa & Trải nghiệm Phân phối Đa kênh Hợp nhất (Omnichannel)

Trong bối cảnh cạnh tranh dịch vụ hiện đại, yếu tố **Place** không còn bị giới hạn trong địa chỉ mặt bằng vật lý mà mở rộng thành **chiến lược hiện diện thuận tiện tại mọi điểm chạm**:
- **Tối ưu hóa vị trí vật lý (Location Strategy):** Dựa trên mật độ khách hàng mục tiêu, mức độ thuận tiện giao thông, bãi đỗ xe và cụm dịch vụ bổ trợ xung quanh (ví dụ: phòng khám gần khu dân cư, quán cà phê gần khu văn phòng/trường đại học).
- **Linh hoạt hóa thời gian cung ứng:** Mở rộng khung giờ phục vụ ngoài giờ hành chính, cuối tuần hoặc triển khai điểm giao nhận tự động 24/7 (*Smart Locker*, cây ATM/CDM đa năng) để phục vụ phân khúc khách hàng bận rộn.
- **Kết nối mượt mà Online-to-Offline (O2O):** Cho phép khách đặt lịch hẹn trên ứng dụng di động, chọn trước dịch vụ/món ăn, thanh toán không tiền mặt và đến điểm bán trải nghiệm ngay mà không phải chờ đợi rườm rà — vừa tối ưu chi phí vận hành vừa nâng cao chỉ số hài lòng CSAT và giảm mạnh tỷ lệ bỏ hàng giờ cao điểm. Đồng thời, dữ liệu lịch sử đặt lịch trên kênh số còn giúp doanh nghiệp dự báo chính xác nhu cầu và cá nhân hóa ưu đãi cho từng phân khúc khách hàng.

> [!EXAMPLE]
> **Tình huống thực tế 5.1 — Chiến lược cân bằng giữa Kênh Trung gian OTA và Kênh Trực tiếp (Direct Booking)**
> Một khu nghỉ dưỡng tại Phú Quốc từng phụ thuộc 85% lượng phòng qua các sàn OTA nước ngoài và mất hơn 20% doanh thu cho tiền hoa hồng. Để tối ưu biên lợi nhuận, khu nghỉ dưỡng triển khai chiến lược **Phân phối Đa kênh cân bằng**: vẫn duy trì hiện diện trên OTA để thu hút khách quốc tế lần đầu (*Billboard Effect*), nhưng xây dựng website đặt phòng trực tiếp kèm ưu đãi độc quyền (tặng xe đón sân bay miễn phí + giảm 10% cho lần quay lại). Sau 1 năm, tỷ trọng đặt phòng trực tiếp tăng từ 15% lên 42%.

> [!TIP]
> **Mẹo phân bổ kênh phân phối dịch vụ:** Hãy đưa các cánh hoa *Thông tin – Đặt hàng – Thanh toán* lên kênh số hóa 24/7 để tối đa sự tiện lợi, đồng thời giữ trải nghiệm *Cốt lõi & Hiếu khách* thật xuất sắc tại điểm chạm vật lý.
> Nguồn: Tham khảo chiến lược kênh phân phối dịch vụ tại [Principles of Marketing (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'svm_i05_art2',
      moduleId: 'svm_m05',
      itemType: 'ARTICLE',
      title: 'Bài 5.2: Quản trị Hoạt động Truyền thông Dịch vụ (Promotion / IMC) & Quản trị Lời hứa',
      summary: '5 thách thức đặc thù của truyền thông dịch vụ vô hình, 4 chiến lược hữu hình hóa thông điệp, phối hợp truyền thông tích hợp (IMC) và quản trị lời hứa đóng kín GAP 4.',
      contentText: `# Bài 5.2: Quản trị Hoạt động Truyền thông Dịch vụ (Promotion / IMC) & Quản trị Lời hứa

## 1. Bốn thách thức đặc thù khi truyền thông cho Dịch vụ Vô hình

Truyền thông cho một chiếc điện thoại hay lon nước ngọt rất dễ quay cận cảnh sản phẩm. Ngược lại, **Truyền thông Dịch vụ (Services Marketing Communications)** phải vượt qua **4 thách thức tâm lý** (Mittall & Baker):
1. **Tính trừu tượng (Abstractness):** Các khái niệm như *"bảo hiểm nhân thọ an tâm"*, *"tư vấn tài chính chuyên nghiệp"* không có hình hài vật lý để chụp ảnh.
2. **Tính khái quát (Generality):** Các đối thủ đều dùng chung những từ ngữ mơ hồ như *"tận tâm, uy tín, hàng đầu"* nên khách hàng không thấy điểm khác biệt.
3. **Tính không thể tìm kiếm trước (Non-searchability):** Khách không thể kiểm chứng dịch vụ trước khi trải nghiệm.
4. **Tính khó hình dung trong tâm trí (Mental Impalpability):** Dịch vụ phức tạp (như bảo hiểm, đầu tư, thẩm mỹ) khiến khách hàng khó tưởng tượng mình sẽ nhận được kết quả gì.

## 2. Năm chiến lược Truyền thông Dịch vụ Hiệu quả & Quản trị Lời hứa (Đóng kín GAP 4)

Để hóa giải 4 thách thức trên, doanh nghiệp dịch vụ áp dụng **5 chiến lược truyền thông kinh điển**:
1. **Sử dụng Biểu tượng Hữu hình & Hình ảnh Hóa (Tangible Cues & Metaphors):** Gắn dịch vụ vô hình với hình ảnh biểu trưng mạnh mẽ (ví dụ: hình ảnh đôi bàn tay che chở của bảo hiểm, linh vật thân thiện, đồng phục nổi bật và không gian cơ sở thực tế).
2. **Kể chuyện qua chính Nhân viên Tuyến đầu & Khách hàng Thật (Featuring Employees & Real Testimonials):** Đưa chính đội ngũ bác sĩ, kỹ sư, tiếp viên thật vào chiến dịch truyền thông vừa tăng độ tin cậy với khách hàng bên ngoài, vừa khơi dậy niềm tự hào nơi nhân viên nội bộ!
3. **Giáo dục khách hàng về Quy trình & Vai trò Đồng sản xuất (Customer Education):** Làm video ngắn hướng dẫn khách cách đặt lịch, chuẩn bị hồ sơ hoặc sử dụng dịch vụ tự phục vụ để trải nghiệm diễn ra trơn tru.
4. **Kích hoạt Truyền miệng Điện tử (e-WOM) & Nội dung Người dùng (UGC):** Trong ngành dịch vụ, một đánh giá thật có ảnh chụp trên Google Maps, TikTok hay hội nhóm cộng đồng có sức thuyết phục gấp 5 lần quảng cáo tự khen.
5. **Quản trị Lời hứa Trung thực (Managing Service Promises — Đóng kín GAP 4):** Nguyên tắc bất di bất dịch là **không bao giờ hứa điều mà đội ngũ vận hành không thể giao**. Mọi chiến dịch quảng cáo mới phải được phòng Vận hành duyệt khả năng đáp ứng trước khi chạy (CLO6).

> [!EXAMPLE]
> **Tình huống thực tế 5.2 — Chuyển từ khẩu hiệu trừu tượng sang Chứng cứ Hữu hình (Service Evidence)**
> Một công ty chuyển phát nhanh từng chạy quảng cáo với thông điệp chung chung *"Giao hàng uy tín, tận tâm hàng đầu"* nhưng không tạo được dấu ấn. Khi chuyển sang chiến lược **Hữu hình hóa & Minh bạch số hóa**, công ty tập trung truyền thông đúng 2 bằng chứng cụ thể: *"Theo dõi định vị shipper từng phút trên ứng dụng"* và *"Hoàn 100% phí ship nếu giao trễ quá 30 phút so với giờ hẹn"*. Tỷ lệ khách hàng doanh nghiệp đăng ký mới tăng 65% trong quý đầu tiên.

> [!WARNING]
> **Cảnh báo đạo đức về "Seeding đánh giá giả" (Fake Reviews — CLO6):** Thuê tài khoản ảo đánh giá 5 sao trên Google Maps hoặc bôi nhọ đối thủ là hành vi lừa dối người tiêu dùng, vi phạm đạo đức nghề nghiệp Marketing và có thể bị nền tảng khóa vĩnh viễn tài khoản doanh nghiệp cũng như xử phạt theo pháp luật cạnh tranh.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'svm_i05_video',
      moduleId: 'svm_m05',
      itemType: 'VIDEO',
      title: 'Video Chương 5: Service Marketing — Quản trị Kênh Phân phối & Truyền thông Dịch vụ (Marketing91)',
      summary: 'Video tổng hợp các chiến lược phân phối dịch vụ, truyền thông tích hợp IMC và hữu hình hóa thông điệp cho dịch vụ vô hình.',
      externalUrl: 'https://www.youtube.com/watch?v=nVQMm9DiqBc',
      contentText: '',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'svm_i05_flashcards',
      moduleId: 'svm_m05',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 5: Phân phối (Place) & Truyền thông Dịch vụ (Promotion) (6 thẻ)',
      summary: 'Ôn tập 3 phương thức phân phối dịch vụ, Franchising, Billboard Effect của OTA, Tangible Cues và Quản trị lời hứa.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'svm_i05_fc1', front: 'Ba hình thức tương tác chuyển giao trong phân phối dịch vụ là gì?', back: '1) Khách hàng đến cơ sở dịch vụ, 2) Nhà cung cấp đến tận nơi khách hàng, và 3) Giao dịch từ xa qua không gian số hóa (Mobile Banking, E-learning, Telemedicine).', hint: 'Khách tới – Mình tới – Giao dịch số từ xa.' },
          { id: 'svm_i05_fc2', front: 'Thách thức quản trị lớn nhất của mô hình Nhượng quyền thương mại (Franchising) trong ngành dịch vụ là gì?', back: 'Kiểm soát sự đồng nhất chất lượng giữa các cơ sở nhượng quyền; chỉ một cơ sở làm ẩu cũng có thể gây tổn hại danh tiếng cho toàn bộ hệ thống thương hiệu.', hint: 'Kiểm soát tính đồng nhất trên toàn chuỗi.' },
          { id: 'svm_i05_fc3', front: 'Hiệu ứng "Bảng quảng cáo" (Billboard Effect) khi khách sạn phân phối qua sàn OTA nghĩa là gì?', back: 'Khách hàng tìm thấy khách sạn trên sàn trung gian (Booking, Agoda) nhưng sau đó tra cứu trực tiếp website khách sạn để đặt phòng trực tiếp nhằm nhận ưu đãi tốt hơn.', hint: 'Tận dụng độ phủ OTA để kéo khách về kênh trực tiếp.' },
          { id: 'svm_i05_fc4', front: 'Chiến lược "Sử dụng Nhân viên tuyến đầu thật" trong quảng cáo dịch vụ mang lại lợi ích kép nào?', back: 'Vừa tăng độ chân thực, tin cậy cho khách hàng bên ngoài, vừa đóng vai trò Marketing Nội bộ khơi dậy niềm tự hào và trách nhiệm giữ lời hứa nơi nhân viên.', hint: 'Một mũi tên trúng hai đích: khách hàng + nhân viên.' },
          { id: 'svm_i05_fc5', front: 'Tại sao Truyền thông Dịch vụ phải sử dụng "Bằng chứng hữu hình" (Tangible Cues)?', back: 'Để khắc phục tính trừu tượng và khó hình dung của dịch vụ vô hình, giúp khách hàng nhìn thấy và tin tưởng vào chất lượng sẽ nhận được.', hint: 'Hữu hình hóa những gì vô hình.' },
          { id: 'svm_i05_fc6', front: 'Làm thế nào để Truyền thông Dịch vụ đóng kín GAP 4 (Communication Gap)?', back: 'Đảm bảo sự phối hợp chặt chẽ giữa phòng Marketing và phòng Vận hành trước khi tung chiến dịch, cam kết trung thực và không hứa hẹn vượt quá năng lực thực thi thực tế.', hint: 'Chỉ hứa những gì đội ngũ vận hành thực sự giao được.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'svm_i05_quiz',
      moduleId: 'svm_m05',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 5: Kênh Phân phối & Truyền thông Dịch vụ (6 câu • 10 phút)',
      summary: 'Kiểm tra hiểu biết về 3 hình thức phân phối dịch vụ, Franchising, thách thức truyền thông vô hình và quản trị lời hứa.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'svm_q05_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5',
            content: 'Dịch vụ khám bệnh từ xa (Telemedicine) và ứng dụng ngân hàng số (Mobile Banking) thuộc hình thức chuyển giao phân phối dịch vụ nào?',
            options: [
              { id: 'a', text: 'Giao dịch từ xa qua không gian số (Arm\'s-Length / Digital Delivery)' },
              { id: 'b', text: 'Khách hàng bắt buộc đến tận trụ sở vật lý' },
              { id: 'c', text: 'Phân phối qua kho bãi container đường biển' },
              { id: 'd', text: 'Bán hàng lưu động ngoài chợ truyền thống' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Internet và công nghệ số cho phép cung cấp dịch vụ từ xa 24/7 không phụ thuộc khoảng cách địa lý.',
          },
          {
            id: 'svm_q05_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5',
            content: 'Trong 4 thách thức đặc thù của truyền thông dịch vụ, việc khách hàng khó hình dung trong tâm trí mình sẽ nhận được kết quả gì từ một gói bảo hiểm nhân thọ gọi là gì?',
            options: [
              { id: 'a', text: 'Tính trừu tượng và khó hình dung trong tâm trí (Abstractness & Mental Impalpability)' },
              { id: 'b', text: 'Tính dễ cầm nắm và trưng bày trên kệ siêu thị' },
              { id: 'c', text: 'Tính đồng nhất tuyệt đối của máy móc' },
              { id: 'd', text: 'Tính lưu kho dài hạn' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Dịch vụ bảo hiểm mang tính trừu tượng cao nên truyền thông phải dùng câu chuyện thật, biểu tượng bảo vệ và minh họa quyền lợi rõ ràng.',
          },
          {
            id: 'svm_q05_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5',
            content: 'Rủi ro lớn nhất khi một nhà hàng hoặc khách sạn phụ thuộc 90% đơn đặt hàng vào các nền tảng trung gian (GrabFood, Booking, Agoda) mà không xây dựng kênh trực tiếp là gì?',
            options: [
              { id: 'a', text: 'Bị bào mòn biên lợi nhuận do phí hoa hồng cao (15%–25%), mất quyền sở hữu dữ liệu khách hàng và lệ thuộc vào thuật toán của nền tảng trung gian' },
              { id: 'b', text: 'Không bao giờ tiếp cận được khách hàng mới' },
              { id: 'c', text: 'Bị pháp luật cấm bán hàng trên ứng dụng điện thoại' },
              { id: 'd', text: 'Không thể giao hàng cho khách trong cùng thành phố' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Cần phối hợp đa kênh cân bằng: dùng nền tảng trung gian để thu hút khách mới nhưng xây dựng kênh trực tiếp (Website/Zalo OA/App) để giữ chân khách cũ và tối ưu lợi nhuận.',
          },
          {
            id: 'svm_q05_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5',
            content: 'Tại sao việc đưa chính nhân viên tuyến đầu thật (bác sĩ, đầu bếp, kỹ sư) xuất hiện trong video truyền thông dịch vụ lại được đánh giá rất cao trong Marketing dịch vụ?',
            options: [
              { id: 'a', text: 'Giúp hữu hình hóa sự chuyên nghiệp và tạo niềm tin thật cho khách hàng, đồng thời khơi dậy niềm tự hào và trách nhiệm giữ lời hứa nơi nhân viên nội bộ' },
              { id: 'b', text: 'Để không cần trả lương cho nhân viên trong tháng quay video' },
              { id: 'c', text: 'Vì diễn viên chuyên nghiệp bị cấm đóng quảng cáo dịch vụ' },
              { id: 'd', text: 'Để che giấu quy trình vận hành thực tế của doanh nghiệp' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Nhân viên thật tạo ra sự tin cậy chân thực (Authenticity) và kết nối đồng thời cả Marketing Bên ngoài lẫn Marketing Nội bộ.',
          },
          {
            id: 'svm_q05_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5',
            content: 'Một chuỗi trà sữa mở rộng nhanh lên 40 điểm nhượng quyền nhưng gần đây có 3 cửa hàng nhượng quyền tự ý dùng nguyên liệu giá rẻ làm khách hàng tẩy chay cả thương hiệu. Lỗ hổng nằm ở khâu nào của quản trị nhượng quyền?',
            options: [
              { id: 'a', text: 'Thiếu cơ chế ràng buộc chuỗi cung ứng nguyên liệu chuẩn, thiếu kiểm toán chất lượng định kỳ (Mystery Audit) và chế tài chấm dứt nhượng quyền nghiêm minh' },
              { id: 'b', text: 'Do màu sắc logo của chuỗi trà sữa chưa đủ nổi bật' },
              { id: 'c', text: 'Do chuỗi trà sữa không cho phép đối tác tự sáng tạo công thức riêng' },
              { id: 'd', text: 'Do chuỗi trà sữa không mở thêm 100 điểm nữa trong cùng tháng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thành công của nhượng quyền dịch vụ đòi hỏi kỷ luật kiểm soát nguồn cung, quy trình SOP và kiểm toán chất lượng định kỳ.',
          },
          {
            id: 'svm_q05_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5',
            content: 'Phòng Marketing chuẩn bị tung chương trình truyền thông "Giao hàng hỏa tốc trong 20 phút trên toàn thành phố", nhưng chưa tham khảo ý kiến phòng Vận hành vốn chỉ có đủ shipper giao trung bình trong 40 phút. Nếu chạy ngay chiến dịch này, hậu quả chắc chắn xảy ra là gì?',
            options: [
              { id: 'a', text: 'Tạo ra GAP 4 (Communication Gap) nghiêm trọng, đẩy kỳ vọng khách lên quá cao dẫn đến thất vọng hàng loạt và khủng hoảng đánh giá 1 sao' },
              { id: 'b', text: 'Shipper sẽ tự động chạy nhanh gấp đôi mà không cần thay đổi quy trình' },
              { id: 'c', text: 'Khách hàng sẽ thông cảm và đánh giá 5 sao dù giao trễ 20 phút' },
              { id: 'd', text: 'Đóng kín hoàn toàn GAP 5 nhờ lời hứa hấp dẫn' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Truyền thông dịch vụ phải luôn đồng bộ với năng lực vận hành thực tế để tránh mở rộng GAP 4.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    // =========================================================================
    // CHƯƠNG 6: QUẢN TRỊ QUÁ TRÌNH CUNG CẤP DỊCH VỤ (PROCESS) (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'svm_i06_art1',
      moduleId: 'svm_m06',
      itemType: 'ARTICLE',
      title: 'Bài 6.1: Đặc trưng Quá trình Dịch vụ & Sơ đồ Thiết kế Dịch vụ (Service Blueprinting)',
      summary: 'Bản chất yếu tố Process trong 7P, cấu trúc 5 tầng và 3 đường ranh giới của Sơ đồ Thiết kế Dịch vụ (Service Blueprinting — Shostack) và xác định điểm dễ phát sinh lỗi (Fail Points).',
      contentText: `# Bài 6.1: Đặc trưng Quá trình Dịch vụ & Sơ đồ Thiết kế Dịch vụ (Service Blueprinting)

## 1. Bản chất và đặc trưng của Quá trình cung cấp dịch vụ (Process)

Trong Marketing Dịch vụ 7P, **Quá trình (Process)** là kiến trúc vận hành quy định *các bước, trình tự, sự phối hợp giữa con người và công nghệ* để dịch vụ được tạo ra và chuyển giao đến tay khách hàng. Một quy trình dịch vụ thiết kế kém (chờ đợi rườm rà, thủ tục lặp lại, chuyển giao đứt gãy giữa các phòng ban) sẽ phá hủy toàn bộ công sức của sản phẩm tốt và quảng cáo hay.

Mọi quy trình dịch vụ được phân loại dựa trên **2 trục đặc trưng**:
- **Độ phức tạp (Complexity):** Số lượng bước và trình tự thao tác cần thực hiện (ví dụ: cắt tóc đơn giản vs phẫu thuật ngoại khoa phức tạp).
- **Độ phân kỳ / Linh hoạt (Divergence):** Mức độ tự do tùy biến cho phép ở từng bước (ví dụ: quy trình phục vụ thức ăn nhanh có độ phân kỳ rất thấp để chuẩn hóa tốc độ; còn tư vấn kiến trúc hoặc bác sĩ điều trị có độ phân kỳ cao để cá nhân hóa theo từng khách hàng).

## 2. Sơ đồ Thiết kế Dịch vụ (Service Blueprinting — Lynn Shostack)

**Service Blueprinting** là công cụ trực quan hóa quy trình dịch vụ mạnh mẽ nhất, giúp kết nối góc nhìn bên ngoài của khách hàng với hệ thống vận hành hậu trường thông qua **5 làn ngang (Swimlanes)** tách biệt bởi **3 đường ranh giới chiến lược**:

| Làn ngang trong Service Blueprint | Nội dung thể hiện | Vai trò quản trị |
| :--- | :--- | :--- |
| **1. Bằng chứng vật chất (Physical Evidence)** | Tất cả điểm chạm hữu hình khách thấy ở mỗi bước (website, bảng hiệu, hóa đơn, đồng phục) | Đảm bảo nhất quán hình ảnh thương hiệu |
| **2. Hành động của Khách hàng (Customer Actions)** | Chuỗi các bước khách hàng thực hiện theo trình tự thời gian (từ đặt lịch đến rời đi) | Trục xương sống của toàn bộ sơ đồ |
| *— Đường Ranh giới Tương tác (Line of Interaction) —* | Phân tách hành động của khách hàng với nhân viên tuyến đầu | Xác định rõ mọi **Khoảnh khắc sự thật** |
| **3. Hành động Tiền sảnh (Onstage / Frontstage Actions)** | Thao tác nhân viên tuyến đầu làm **trước mắt khách hàng** (chào đón, tư vấn, thanh toán) | Tiêu chuẩn hóa thái độ và tốc độ phục vụ |
| *— Đường Ranh giới Tầm nhìn (Line of Visibility) —* | Phân tách phần khách hàng NHÌN THẤY và phần diễn ra ở hậu trường | Quyết định khâu nào nên công khai, khâu nào nên giấu |
| **4. Hành động Hậu trường (Backstage Actions)** | Công việc nhân viên làm sau cánh gà để hỗ trợ tuyến đầu (nấu bếp, kiểm kho, duyệt hồ sơ) | Tối ưu nhịp phối hợp không để tuyến đầu chờ |
| *— Đường Ranh giới Tương tác Nội bộ (Line of Internal Interaction) —* | Phân tách nhân viên phục vụ với hệ thống hỗ trợ công nghệ/phòng ban khác | Gắn kết IT, Kế toán, Mua hàng vào trải nghiệm khách |
| **5. Quy trình Hỗ trợ (Support Processes)** | Hệ thống phần mềm POS, CRM, thanh toán ngân hàng, đào tạo, cung ứng nguyên liệu | Bảo đảm hạ tầng ổn định 24/7 |

Điểm đắt giá nhất khi vẽ *Service Blueprint* là đánh dấu rõ hai ký hiệu: **Điểm dễ phát sinh lỗi (Fail Points — ký hiệu F)** và **Điểm chờ đợi dễ gây bức xúc (Waiting Points — ký hiệu W)** để thiết kế sẵn cơ chế chống lỗi (*Poka-Yoke*) và giảm thời gian chờ.

> [!EXAMPLE]
> **Tình huống thực tế 6.1 — Dùng Service Blueprint phát hiện Fail Point tại phòng khám đa khoa**
> Một phòng khám tư nhân bị khách hàng than phiền mất trung bình 75 phút cho một lần khám tổng quát. Khi vẽ **Service Blueprint**, đội ngũ phát hiện 2 điểm nghẽn chí mạng: *(W1)* khách phải điền lại thông tin cá nhân bằng giấy 3 lần ở quầy tiếp đón, phòng xét nghiệm và nhà thuốc; *(F1)* kết quả xét nghiệm máu ở tầng 2 được in giấy mang bộ xuống tầng 1 dễ bị thất lạc hồ sơ. Sau khi tái thiết kế bằng mã QR hồ sơ điện tử liên thông (Support Process), thời gian khám rút xuống còn 35 phút và tỷ lệ nhầm hồ sơ giảm về 0%.

> [!TIP]
> **Phân biệt nhanh Customer Journey Map (CJM) và Service Blueprint:** **CJM** chỉ tập trung vào hành trình và cảm xúc của khách hàng (phía trên *Line of Visibility*), còn **Service Blueprint** đi sâu hơn một tầng — mở tung cả hệ thống hậu trường (*Backstage* & *Support Processes*) để biết bộ phận nào đang gây ra nỗi đau cho khách!
> Nguồn: Tham khảo thiết kế quy trình vận hành dịch vụ tại [OpenStax — Introduction to Business](https://openstax.org/details/books/introduction-business).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'svm_i06_art2',
      moduleId: 'svm_m06',
      itemType: 'ARTICLE',
      title: 'Bài 6.2: Tái thiết kế Quá trình Dịch vụ, Hiệu suất Chu trình (PCE) & Công nghệ Tự phục vụ (SST/AI)',
      summary: '5 chiến lược tái thiết kế quy trình dịch vụ tinh gọn, công thức KaTeX tính Hiệu suất Chu trình Quy trình (PCE), ứng dụng công nghệ tự phục vụ SST & AI và quản trị sự hợp tác của khách hàng.',
      contentText: `# Bài 6.2: Tái thiết kế Quá trình Dịch vụ, Hiệu suất Chu trình (PCE) & Công nghệ Tự phục vụ (SST/AI)

## 1. Đo lường Hiệu suất Quy trình bằng Hiệu suất Chu trình (Process Cycle Efficiency — PCE)

Trong quản trị quá trình dịch vụ tinh gọn (*Lean Service*), tổng thời gian một khách hàng trải qua từ lúc bắt đầu đến khi kết thúc (*Total Lead Time — $T_{lead}$*) gồm hai phần: **Thời gian tạo giá trị thực sự ($T_{VA}$ — Value-Added Time)** (như thời gian bác sĩ thực sự khám, thời gian thưởng thức món ăn) và **Thời gian không tạo giá trị ($T_{NVA}$)** (xếp hàng, di chuyển lòng vòng, nhập liệu trùng lặp, chờ duyệt). **Hiệu suất Chu trình Quy trình (PCE)** được tính bằng công thức:

$$PCE = \frac{T_{VA}}{T_{lead}} \times 100\% = \frac{T_{VA}}{T_{VA} + T_{NVA}} \times 100\%$$

Mục tiêu của tái thiết kế quy trình không phải là rút ngắn thời gian bác sĩ khám hay làm vội vàng $T_{VA}$, mà là **triệt tiêu tối đa lãng phí $T_{NVA}$** để đẩy $PCE$ lên cao nhất.

## 2. Năm chiến lược Tái thiết kế Quá trình Dịch vụ & Ứng dụng Công nghệ Tự phục vụ (SST / AI)

1. **Loại bỏ bước thừa & Song song hóa tác vụ:** Ví dụ cho khách điền thông tin check-in trực tuyến trước khi đến sân bay/khách sạn thay vì đứng chờ tại quầy.
2. **Triển khai Công nghệ Tự phục vụ (Self-Service Technologies — SST):** Kiosk tự check-in sân bay, quầy tự thanh toán siêu thị (*Self-Checkout*), màn hình gọi món cảm ứng tại nhà hàng, ứng dụng Mobile Banking. SST giúp **giảm chi phí nhân công, tăng tốc độ 24/7 và giảm tính không đồng nhất (Heterogeneity)**.
3. **Ứng dụng Trí tuệ Nhân tạo (AI & Automation — Peter Gentsch, 2019):** Chatbot AI phân loại yêu cầu trong 3 giây, gợi ý cá nhân hóa theo hành vi và định tuyến tự động các ca phức tạp đến đúng chuyên viên phụ trách.
4. **Chuyển đổi khách hàng thành "Đồng sản xuất thông minh" (Customer Co-production):** Hướng dẫn khách hàng thao tác rõ ràng bằng giao diện trực quan, video 30 giây và bảng chỉ dẫn từng bước.
5. **Tách làn dịch vụ theo độ phức tạp (Triage / Express Lanes):** Tách riêng làn thanh toán nhanh dưới 5 món, làn khách hàng ưu tiên hoặc làn tư vấn chuyên sâu để khách mua nhanh không bị kẹt sau khách có yêu cầu phức tạp.

> [!EXAMPLE]
> **Ví dụ tính toán 6.2 — Đo lường hiệu quả tái thiết kế quy trình vay tiêu dùng bằng PCE**
> Trước chuyển đổi số, quy trình duyệt hồ sơ vay tiêu dùng tại một ngân hàng mất tổng cộng $T_{lead} = 240\text{ phút}$ (4 giờ), trong đó thời gian thẩm định tạo giá trị thực sự chỉ là $T_{VA} = 36\text{ phút}$, còn lại $204\text{ phút}$ là thời gian khách chờ lấy số, photo giấy tờ và chuyển hồ sơ giấy giữa các bàn.
> - **PCE trước tái thiết kế:** $PCE_1 = \frac{36}{240} \times 100\% = \mathbf{15\%}$.
> - Sau khi áp dụng định danh điện tử **eKYC** và chấm điểm tín dụng tự động bằng AI, thời gian chờ và chuyển giấy tờ giảm từ $204\text{ phút}$ xuống còn $24\text{ phút}$ ($T_{lead} = 36 + 24 = 60\text{ phút}$):
> - **PCE sau tái thiết kế:** $PCE_2 = \frac{36}{60} \times 100\% = \mathbf{60\%}$ (tăng gấp 4 lần hiệu suất quy trình!).

> [!WARNING]
> **Cảnh báo "Cạm bẫy ép buộc Tự phục vụ" (Forced SST — CLO6):** Công nghệ tự phục vụ (Kiosk, Chatbot, App) chỉ thành công khi **dễ dùng hơn, nhanh hơn và luôn có lối thoát gặp nhân viên con người (Human Fallback)** khi gặp lỗi hoặc phục vụ khách hàng lớn tuổi, người khuyết tật. Ép khách hàng tự làm trên một hệ thống hay treo lỗi sẽ phá hủy hoàn toàn thiện cảm thương hiệu!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'svm_i06_video',
      moduleId: 'svm_m06',
      itemType: 'VIDEO',
      title: 'Video Chương 6: Service Blueprint vs. Customer Journey Map — Thiết kế Quá trình Dịch vụ',
      summary: 'Video chuyên sâu từ Service Design Show phân biệt rõ Service Blueprint với Customer Journey Map và cách ứng dụng tối ưu hóa quy trình dịch vụ.',
      externalUrl: 'https://www.youtube.com/watch?v=SKyeELfEMjU',
      contentText: '',
      config: {},
      estimatedMinutes: 9,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'svm_i06_flashcards',
      moduleId: 'svm_m06',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 6: Quá trình Dịch vụ, Service Blueprinting & SST (6 thẻ)',
      summary: 'Ôn nhanh 3 đường ranh giới Service Blueprint, Fail Points, PCE, Complexity vs Divergence và Công nghệ tự phục vụ SST.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'svm_i06_fc1', front: 'Ba đường ranh giới chiến lược trong Sơ đồ Thiết kế Dịch vụ (Service Blueprinting) là gì?', back: '1) Đường Ranh giới Tương tác (Line of Interaction), 2) Đường Ranh giới Tầm nhìn (Line of Visibility — tách tiền sảnh & hậu trường), và 3) Đường Ranh giới Tương tác Nội bộ (Line of Internal Interaction).', hint: 'Tương tác – Tầm nhìn – Tương tác nội bộ.' },
          { id: 'svm_i06_fc2', front: 'Điểm khác biệt cốt lõi giữa Service Blueprint và Customer Journey Map (CJM)?', back: 'CJM chỉ mô tả trải nghiệm và cảm xúc phía khách hàng; Service Blueprint đi sâu thêm các làn hậu trường (Backstage & Support Processes) để liên kết trực tiếp vận hành nội bộ với trải nghiệm khách hàng.', hint: 'Service Blueprint mở tung cả hậu trường vận hành.' },
          { id: 'svm_i06_fc3', front: 'Ký hiệu Fail Points (F) và Waiting Points (W) trên Service Blueprint dùng để làm gì?', back: 'Đánh dấu những mắt xích dễ xảy ra sai sót nhất (F) và điểm khách phải chờ lâu nhất (W) nhằm ưu tiên thiết kế biện pháp chống lỗi (Poka-Yoke) và tái thiết kế quy trình.', hint: 'Nhận diện sớm điểm nghẽn và rủi ro lỗi.' },
          { id: 'svm_i06_fc4', front: 'Công thức tính Hiệu suất Chu trình Quy trình Dịch vụ (PCE — Process Cycle Efficiency)?', back: 'PCE = (Thời gian tạo giá trị thực sự T_VA / Tổng thời gian chu trình T_lead) × 100%.', hint: 'Tỷ trọng thời gian tạo giá trị thực trong tổng thời gian.' },
          { id: 'svm_i06_fc5', front: 'Công nghệ Tự phục vụ (SST — Self-Service Technologies) mang lại lợi ích gì cho doanh nghiệp dịch vụ?', back: 'Giúp phục vụ 24/7, tăng tốc độ, giảm chi phí nhân sự khâu lặp lại và giảm tính không đồng nhất (Heterogeneity) — nhưng luôn cần phương án hỗ trợ con người dự phòng (Human Fallback).', hint: 'Kiosk check-in, Self-checkout, Mobile Banking.' },
          { id: 'svm_i06_fc6', front: 'Phân biệt quy trình dịch vụ có Độ phân kỳ (Divergence) thấp và Độ phân kỳ cao?', back: 'Độ phân kỳ thấp: chuẩn hóa chặt chẽ, ít tùy biến để tối ưu tốc độ và giá rẻ (thức ăn nhanh). Độ phân kỳ cao: linh hoạt cá nhân hóa sâu theo từng khách hàng (bác sĩ, tư vấn kiến trúc).', hint: 'Chuẩn hóa đồng loạt vs Cá nhân hóa linh hoạt.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'svm_i06_quiz',
      moduleId: 'svm_m06',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 6: Quản trị Quá trình Cung cấp Dịch vụ (6 câu • 10 phút)',
      summary: 'Kiểm tra Service Blueprinting, 3 đường ranh giới, tính hiệu suất chu trình PCE và ứng dụng công nghệ SST.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'svm_q06_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 6',
            content: 'Trong Sơ đồ Thiết kế Dịch vụ (Service Blueprinting), đường ranh giới nào phân tách giữa các hoạt động nhân viên làm trước mắt khách hàng (Onstage) và các hoạt động diễn ra ở hậu trường (Backstage)?',
            options: [
              { id: 'a', text: 'Đường Ranh giới Tầm nhìn (Line of Visibility)' },
              { id: 'b', text: 'Đường Ranh giới Tương tác (Line of Interaction)' },
              { id: 'c', text: 'Đường Ranh giới Chi phí Cố định' },
              { id: 'd', text: 'Đường Ranh giới Phân khúc Thị trường' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Line of Visibility tách biệt mọi thứ khách hàng nhìn thấy (phía trên) với các thao tác hậu trường khách hàng không trực tiếp nhìn thấy (phía dưới).',
          },
          {
            id: 'svm_q06_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 6',
            content: 'Kiosk tự làm thủ tục bay tại sân bay, quầy tự thanh toán (Self-Checkout) tại siêu thị và ứng dụng ngân hàng số là ví dụ tiêu biểu của nhóm giải pháp nào?',
            options: [
              { id: 'a', text: 'Công nghệ Tự phục vụ (Self-Service Technologies — SST)' },
              { id: 'b', text: 'Quảng cáo ngoài trời truyền thống' },
              { id: 'c', text: 'Dịch vụ gia công xuất khẩu' },
              { id: 'd', text: 'Tài trợ sự kiện thể thao' },
            ],
            correctOptionIds: ['a'],
            explanation: 'SST trao công cụ công nghệ để khách hàng chủ động tự thực hiện một phần hoặc toàn bộ quá trình dịch vụ nhanh chóng 24/7.',
          },
          {
            id: 'svm_q06_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6',
            content: 'Khi so sánh một chuỗi cửa hàng thức ăn nhanh với một bệnh viện chuyên khoa ung bướu trên hai trục Complexity (Độ phức tạp) và Divergence (Độ phân kỳ), nhận định nào là ĐÚNG?',
            options: [
              { id: 'a', text: 'Chuỗi thức ăn nhanh có độ phức tạp và độ phân kỳ thấp (chuẩn hóa cao); bệnh viện chuyên khoa có độ phức tạp và độ phân kỳ rất cao (cá nhân hóa sâu theo bệnh án)' },
              { id: 'b', text: 'Cả hai đều có độ phân kỳ bằng 0 vì mọi bệnh nhân đều dùng cùng một đơn thuốc giống hệt nhau' },
              { id: 'c', text: 'Chuỗi thức ăn nhanh có độ phức tạp cao hơn nhiều so với bệnh viện chuyên khoa' },
              { id: 'd', text: 'Bệnh viện chuyên khoa không thể vẽ Service Blueprint' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thức ăn nhanh tối ưu tốc độ nhờ quy trình chuẩn hóa thấp phân kỳ; y khoa chuyên sâu đòi hỏi trình tự phức tạp và phác đồ linh hoạt cao.',
          },
          {
            id: 'svm_q06_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 6',
            content: 'Tại sao khi triển khai Chatbot AI hoặc Kiosk tự phục vụ (SST), doanh nghiệp dịch vụ bắt buộc phải thiết kế nút "Gặp nhân viên hỗ trợ" (Human Fallback)?',
            options: [
              { id: 'a', text: 'Để hỗ trợ kịp thời khi hệ thống phát sinh ngoại lệ phức tạp, khi khách hàng gặp lỗi thao tác hoặc đối với khách hàng lớn tuổi/cần sự đồng cảm con người' },
              { id: 'b', text: 'Để khách hàng không bao giờ sử dụng Kiosk tự phục vụ nữa' },
              { id: 'c', text: 'Để làm tăng thời gian chờ đợi không tạo giá trị (T_NVA)' },
              { id: 'd', text: 'Vì luật thương mại cấm sử dụng Chatbot vào ban đêm' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Công nghệ SST chỉ phát huy tối đa hiệu quả khi kết hợp nhân văn với phương án hỗ trợ trực tiếp từ nhân viên con người khi cần thiết.',
          },
          {
            id: 'svm_q06_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 6',
            content: 'Quy trình bảo dưỡng xe máy tại một cửa hàng mất tổng thời gian 100 phút, trong đó thời gian kỹ thuật viên thực sự kiểm tra và thay dầu là 25 phút, còn 75 phút là thời gian khách xếp hàng chờ tiếp nhận và chờ xuất hóa đơn. Hiệu suất Chu trình Quy trình (PCE) hiện tại bằng bao nhiêu?',
            options: [
              { id: 'a', text: '25%' },
              { id: 'b', text: '75%' },
              { id: 'c', text: '33,3%' },
              { id: 'd', text: '50%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'PCE = (T_VA / T_lead) × 100% = (25 / 100) × 100% = 25%, cho thấy 75% thời gian khách bỏ ra là chờ đợi lãng phí cần tái thiết kế.',
          },
          {
            id: 'svm_q06_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 6',
            content: 'Một quán phở nổi tiếng buổi sáng bị ùn tắc khách vì chỉ có 1 nhân viên vừa ghi món, vừa bưng bê, vừa thu tiền mặt và thối tiền lẻ (Fail Point & Waiting Point chồng chéo). Giải pháp tái thiết kế quy trình nào hiệu quả nhất?',
            options: [
              { id: 'a', text: 'Tách bạch khâu gọi món & thanh toán trước qua mã QR/quầy thu ngân riêng (song song hóa với bếp) để nhân viên phục vụ tập trung bưng món nóng nhanh chóng' },
              { id: 'b', text: 'Giảm một nửa khẩu phần phở để khách ăn nhanh hơn' },
              { id: 'c', text: 'Yêu cầu khách tự vào khu vực bếp nước sôi để tự múc phở' },
              { id: 'd', text: 'Tăng gấp đôi giá bán mà không sửa điểm nghẽn thanh toán' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tách bước thanh toán/đặt món song song bằng QR và phân chuyên môn hóa thao tác giải quyết triệt để điểm nghẽn chờ đợi mà vẫn đảm bảo an toàn.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 7: QUẢN TRỊ MÔI TRƯỜNG CUNG CẤP DỊCH VỤ (SERVICESCAPE) (6 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'svm_i07_art1',
      moduleId: 'svm_m07',
      itemType: 'ARTICLE',
      title: 'Bài 7.1: Mô hình Môi trường Dịch vụ (Servicescape — Bitner) & Vai trò Chiến lược của Physical Evidence',
      summary: 'Khái niệm Bằng chứng vật chất (Physical Evidence) và Servicescape, 4 vai trò chiến lược của môi trường dịch vụ và mô hình Kích thích – Tâm lý – Hành vi (SOR) của Mary Jo Bitner.',
      contentText: `# Bài 7.1: Mô hình Môi trường Dịch vụ (Servicescape — Bitner) & Vai trò Chiến lược của Physical Evidence

## 1. Bằng chứng Vật chất (Physical Evidence) và Môi trường Dịch vụ (Servicescape)

Bởi vì dịch vụ là vô hình, khách hàng có xu hướng **tìm kiếm mọi tín hiệu hữu hình xung quanh để đánh giá chất lượng dịch vụ**. **Môi trường cung cấp dịch vụ (Servicescape — Mary Jo Bitner, 1992)** là toàn bộ không gian vật lý (và mở rộng sang không gian số hóa *e-Servicescape*: giao diện Website/App) nơi dịch vụ được sản xuất, chuyển giao và nơi doanh nghiệp tương tác với khách hàng.

Trong chiến lược 7P, *Servicescape* đảm nhận đồng thời **4 vai trò chiến lược**:
1. **Vai trò "Bao bì" của Dịch vụ (Package):** Giống như vỏ hộp bắt mắt của nước hoa, không gian sang trọng, sạch sẽ truyền tải ngay định vị thương hiệu và tạo kỳ vọng chất lượng từ giây đầu tiên bước vào.
2. **Vai trò "Chất xúc tác" Vận hành (Facilitator):** Bố trí lối đi hợp lý, quầy kệ khoa học, biển chỉ dẫn rõ ràng giúp cả khách hàng lẫn nhân viên di chuyển thuận tiện, rút ngắn thời gian phục vụ.
3. **Vai trò "Người kết nối xã hội" (Socializer):** Thiết kế không gian giúp khách hàng hiểu rõ vai trò của mình (tự xếp hàng ở đâu, tự lấy khay ở đâu) và khuyến khích tương tác tích cực giữa nhân viên với khách hàng.
4. **Vai trò "Công cụ Khác biệt hóa" (Differentiator):** Một không gian mang dấu ấn kiến trúc độc bản (như cửa hàng Apple Store, chuỗi Starbucks Reserve hay các quán cà phê di sản tại Việt Nam) giúp thương hiệu tách biệt hoàn toàn khỏi đối thủ và định giá cao hơn.

## 2. Khung Phân loại Servicescape & Mô hình Kích thích – Tâm lý – Hành vi (Bitner)

Mary Jo Bitner phân loại môi trường dịch vụ theo hai chiều: **Ai thực hiện hành động trong không gian** (*Tự phục vụ — Khách hàng là chính*; *Tương tác giữa các cá nhân — Cả khách và nhân viên*; *Dịch vụ từ xa — Chỉ có nhân viên*) và **Độ phức tạp của không gian** (*Đơn giản/Lean* như trạm ATM vs *Phức tạp/Elaborate* như bệnh viện, khu nghỉ dưỡng, trung tâm thương mại).

Theo **Mô hình SOR (Stimulus – Organism – Response)** của Bitner, các yếu tố môi trường vật lý tác động lên **phản ứng nội tâm** (nhận thức, cảm xúc vui/lo âu, cảm giác thoải mái thể chất) của **CẢ khách hàng lẫn nhân viên**, từ đó quyết định 2 hành vi đối lập:
- **Hành vi Tiếp cận (Approach Behaviors):** Ở lại lâu hơn, khám phá nhiều hơn, chi tiêu nhiều hơn, quay lại và giới thiệu bạn bè.
- **Hành vi Né tránh (Avoidance Behaviors):** Muốn rời đi thật nhanh, cắt giảm chi tiêu, không muốn quay lại và nhân viên dễ chán nản nghỉ việc.

## 3. Vai trò của Các Yếu tố Hữu hình Ngoài không gian (Other Tangibles)

Bên cạnh kiến trúc và nội thất tại điểm bán, khái niệm **Physical Evidence** trong 7P còn bao gồm toàn bộ các điểm chạm hữu hình đồng hành cùng khách hàng trước và sau khi rời cơ sở dịch vụ: *danh thiếp, đồng phục nhân viên, bao bì mang đi, vé/thẻ thành viên, báo cáo kết quả khám bệnh, hóa đơn điện tử, phương tiện vận chuyển in nhận diện thương hiệu và giao diện ứng dụng di động*. Sự đồng bộ từ những chi tiết nhỏ nhất này tạo nên cảm nhận chuyên nghiệp và đáng tin cậy bền vững.

> [!EXAMPLE]
> **Tình huống thực tế 7.1 — Tác động của Servicescape lên cả Khách hàng lẫn Nhân viên tại Bệnh viện Quốc tế**
> Trước đây, nhiều bệnh viện có hành lang tối, mùi thuốc sát trùng nồng nặc và bảng chỉ dẫn rối rắm khiến bệnh nhân vừa bước vào đã tăng huyết áp vì lo âu (*Avoidance*). Khi các bệnh viện hiện đại áp dụng thiết kế *Healing Servicescape* (ánh sáng tự nhiên, cây xanh, nhạc piano nhẹ, phân làn màu sắc rõ ràng trên sàn và khu vực nghỉ ngơi tiện nghi cho bác sĩ), mức độ lo âu của bệnh nhân giảm 35% và hiệu suất phối hợp của điều dưỡng tăng rõ rệt.

> [!TIP]
> **Mẹo kiểm toán e-Servicescape trong kỷ nguyên số (CLO3):** Đối với dịch vụ trực tuyến (App ngân hàng, Website đặt vé), *e-Servicescape* chính là tốc độ tải trang, bố cục UX/UI sạch đẹp, khả năng tìm kiếm thông tin trong 3 chạm và chứng chỉ bảo mật thanh toán — hãy luôn kiểm toán song hành cả không gian vật lý lẫn không gian số!
> Nguồn: Tham khảo vai trò bằng chứng vật chất trong 7P tại [Principles of Marketing (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'svm_i07_art2',
      moduleId: 'svm_m07',
      itemType: 'ARTICLE',
      title: 'Bài 7.2: Ba Khía cạnh Cốt lõi của Servicescape & Nguyên tắc Thiết kế Môi trường Dịch vụ Tối ưu',
      summary: 'Phân tích 3 khía cạnh môi trường vật lý (Điều kiện xung quanh, Bố trí không gian & Chức năng, Biển báo – Biểu tượng – Hiện vật) và quy trình thiết kế Servicescape định hướng khách hàng.',
      contentText: `# Bài 7.2: Ba Khía cạnh Cốt lõi của Servicescape & Nguyên tắc Thiết kế Môi trường Dịch vụ Tối ưu

## 1. Ba khía cạnh cốt lõi cấu thành Môi trường Cung cấp Dịch vụ (Bitner)

Khi thiết kế hoặc kiểm toán môi trường dịch vụ tại một siêu thị, nhà hàng, khách sạn hay ngân hàng, nhà quản trị phân tích chi tiết **3 khía cạnh môi trường** sau:

### a) Điều kiện môi trường xung quanh (Ambient Conditions — Tiếp thị Đa giác quan)
Tác động trực tiếp đến 5 giác quan của khách hàng ở tầng tiềm thức:
- **Âm thanh & Âm nhạc (Music & Noise):** Nhịp nhạc chậm (≤ 60 nhịp/phút) trong nhà hàng cao cấp khiến khách thư giãn, ở lại lâu hơn và gọi thêm đồ uống/tráng miệng; ngược lại, nhịp nhạc nhanh và sôi động trong quán ăn nhanh giúp tăng tốc độ ăn và vòng quay bàn giờ cao điểm!
- **Mùi hương (Scent Marketing):** Mùi cà phê rang xay tự nhiên, mùi bánh mì mới nướng ở siêu thị hay mùi tinh dầu sả chanh dịu nhẹ tại spa kích thích cảm xúc tích cực và khắc sâu ký ức thương hiệu.
- **Ánh sáng, Nhiệt độ & Chất lượng không khí:** Ánh sáng vàng ấm tạo sự sang trọng, gần gũi; ánh sáng trắng sáng rõ tạo cảm giác sạch sẽ, chuyên nghiệp cho bệnh viện, hiệu thuốc và siêu thị.

### b) Bố trí không gian & Tính năng chức năng (Spatial Layout & Functionality)
- Cách sắp xếp quầy kệ, bàn ghế, lối đi, khu vực chờ, thang máy và thiết bị vận hành.
- **Nguyên tắc công thái học (Ergonomics):** Lối đi siêu thị đủ rộng cho 2 xe đẩy tránh nhau thoải mái; khoảng cách bàn ăn đảm bảo sự riêng tư cần thiết; lối đi tiếp cận thân thiện cho xe lăn, người lớn tuổi và xe đẩy em bé (CLO6).

### c) Biển báo, Biểu tượng & Hiện vật (Signs, Symbols & Artifacts)
- **Biển báo chỉ dẫn (Wayfinding Signs):** Giúp khách tự tìm đường dễ dàng (lối vào, quầy thu ngân, nhà vệ sinh, lối thoát hiểm) mà không cảm thấy lạc lõng hay bối rối.
- **Biểu tượng & Hiện vật trang trí:** Chất liệu nội thất (gỗ tự nhiên, đá cẩm thạch), đồng phục nhân viên, bằng khen, chứng nhận ISO/an toàn thực phẩm, thiết kế thực đơn/hóa đơn — tất cả cùng kể một câu chuyện định vị thống nhất.

## 2. Nguyên tắc thiết kế Môi trường Dịch vụ Hiệu quả

1. **Thiết kế từ góc nhìn hành trình khách hàng (Outside-In):** Đích thân đi bộ qua toàn bộ hành trình từ bãi giữ xe vào đến quầy thanh toán như một khách hàng lần đầu để phát hiện mọi điểm bất tiện.
2. **Đảm bảo tính nhất quán đa giác quan (Sensory Congruence):** Không gian sang trọng không thể đi kèm nhạc xập xình chói tai hay nhà vệ sinh bẩn.
3. **Cân bằng giữa nhu cầu Khách hàng và Hiệu suất Nhân viên:** Thiết kế khu vực quầy bar/bếp/thu ngân thuận tiện thao tác giúp nhân viên giảm mệt mỏi và phục vụ nhanh hơn.
4. **Tích hợp tiêu chuẩn Bền vững & Thân thiện môi trường (Green Servicescape — CLO6):** Tận dụng ánh sáng tự nhiên, tiết kiệm năng lượng, phân loại rác tại nguồn và hạn chế nhựa dùng một lần.

> [!EXAMPLE]
> **Tình huống thực tế 7.2 — Hiệu ứng "Tiếp thị Đa giác quan" tại siêu thị hiện đại**
> Một hệ thống siêu thị đã di dời lò nướng bánh mì tươi từ góc khuất ra ngay gần lối vào và quầy thực phẩm thiết yếu, đồng thời điều chỉnh ánh sáng CRI cao làm nổi bật màu sắc tươi ngon của quầy rau củ và mở nhạc không lời êm dịu. Kết quả đo lường sau 2 tháng: thời gian lưu lại trung bình của khách tăng từ 24 phút lên 33 phút (+37,5%) và giá trị giỏ hàng trung bình tăng 16%.

> [!WARNING]
> **Cảnh báo rủi ro "Mất đồng bộ một chi tiết nhỏ":** Theo quy tắc tâm lý nhận thức, khách hàng thường lấy **chi tiết tệ nhất** trong *Servicescape* để đánh giá toàn bộ dịch vụ (ví dụ: nhà hàng trang trí tiền tỷ nhưng nhà vệ sinh có mùi hôi hoặc khăn lau bàn ẩm mốc). Bảo trì vệ sinh hàng giờ quan trọng ngang bằng với chi phí xây dựng ban đầu!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'svm_i07_video',
      moduleId: 'svm_m07',
      itemType: 'VIDEO',
      title: 'Video Chương 7: 7Ps of Service Marketing & Physical Evidence — Môi trường Dịch vụ (Servicescape)',
      summary: 'Video tóm lược trực quan vai trò của Bằng chứng vật chất (Physical Evidence) và thiết kế Servicescape trong Marketing Dịch vụ 7P.',
      externalUrl: 'https://www.youtube.com/watch?v=xO7pEhryR1k',
      contentText: '',
      config: {},
      estimatedMinutes: 5,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'svm_i07_flashcards',
      moduleId: 'svm_m07',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 7: Môi trường Cung cấp Dịch vụ (Servicescape) (6 thẻ)',
      summary: 'Ôn tập 4 vai trò Servicescape, 3 khía cạnh Bitner, Hành vi Tiếp cận vs Né tránh, Tiếp thị đa giác quan và e-Servicescape.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'svm_i07_fc1', front: 'Ba khía cạnh cốt lõi cấu thành Môi trường Dịch vụ (Servicescape) theo Mary Jo Bitner là gì?', back: '1) Điều kiện môi trường xung quanh (Ambient Conditions: âm thanh, mùi hương, ánh sáng, nhiệt độ), 2) Bố trí không gian & Tính năng (Spatial Layout), và 3) Biển báo, Biểu tượng & Hiện vật (Signs, Symbols & Artifacts).', hint: 'Môi trường xung quanh – Bố trí không gian – Biển báo/Biểu tượng.' },
          { id: 'svm_i07_fc2', front: 'Bốn vai trò chiến lược của Servicescape trong Marketing Dịch vụ 7P là gì?', back: '1) Bao bì của dịch vụ (Package), 2) Chất xúc tác vận hành (Facilitator), 3) Người kết nối xã hội (Socializer), và 4) Công cụ khác biệt hóa thương hiệu (Differentiator).', hint: 'Package – Facilitator – Socializer – Differentiator.' },
          { id: 'svm_i07_fc3', front: 'Hành vi Tiếp cận (Approach) và Hành vi Né tránh (Avoidance) trong mô hình Bitner khác nhau thế nào?', back: 'Approach: khách muốn ở lại lâu hơn, khám phá và chi tiêu nhiều hơn. Avoidance: khách cảm thấy khó chịu, muốn rời đi sớm và không quay lại.', hint: 'Ở lại chi tiêu vs Muốn thoát ra nhanh.' },
          { id: 'svm_i07_fc4', front: 'Nhịp độ âm nhạc (Music Tempo) trong Ambient Conditions tác động thế nào đến hành vi khách hàng nhà hàng?', back: 'Nhạc tiết tấu chậm giúp khách thư giãn, ở lại lâu hơn và gọi thêm đồ uống/tráng miệng; nhạc tiết tấu nhanh giúp tăng tốc độ ăn và vòng quay bàn vào giờ cao điểm.', hint: 'Nhạc chậm = tăng giá trị hóa đơn; nhạc nhanh = tăng vòng quay bàn.' },
          { id: 'svm_i07_fc5', front: 'Khái niệm e-Servicescape trong kỷ nguyên dịch vụ số là gì?', back: 'Là môi trường dịch vụ trên không gian số (giao diện Website/App, tốc độ tải trang, bố cục UX/UI trực quan, chứng chỉ bảo mật) đóng vai trò bằng chứng vật chất trực tuyến.', hint: 'Servicescape phiên bản Website và Ứng dụng di động.' },
          { id: 'svm_i07_fc6', front: 'Tại sao Servicescape ảnh hưởng đến CẢ nhân viên chứ không chỉ riêng khách hàng?', back: 'Vì nhân viên làm việc trong không gian đó 8 tiếng mỗi ngày; không gian bố trí khoa học, thông thoáng giúp họ giảm mệt mỏi, vui vẻ hơn và phục vụ khách hàng tốt hơn.', hint: 'Không gian tốt tạo năng suất và tâm trạng tốt cho tuyến đầu.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'svm_i07_quiz',
      moduleId: 'svm_m07',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 7: Quản trị Môi trường Cung cấp Dịch vụ (6 câu • 10 phút)',
      summary: 'Kiểm tra mô hình Servicescape của Bitner, 3 khía cạnh môi trường, hành vi tiếp cận/né tránh và thiết kế đa giác quan.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'svm_q07_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 7',
            content: 'Trong mô hình Servicescape của Mary Jo Bitner, yếu tố âm nhạc nền, mùi hương cà phê rang xay, ánh sáng và nhiệt độ phòng thuộc khía cạnh môi trường nào?',
            options: [
              { id: 'a', text: 'Điều kiện môi trường xung quanh (Ambient Conditions)' },
              { id: 'b', text: 'Biển báo và biểu tượng chỉ dẫn (Signs & Symbols)' },
              { id: 'c', text: 'Hệ thống tính giá phòng RevPAR' },
              { id: 'd', text: 'Hợp đồng nhượng quyền thương mại' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Ambient Conditions bao gồm tất cả các yếu tố tác động đa giác quan nền tảng như âm thanh, ánh sáng, nhiệt độ, mùi hương và chất lượng không khí.',
          },
          {
            id: 'svm_q07_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 7',
            content: 'Khi không gian cửa hàng quá nóng, chật chội và có mùi khó chịu khiến khách hàng muốn thanh toán nhanh để rời khỏi cửa hàng ngay lập tức, đây là biểu hiện của phản ứng hành vi nào?',
            options: [
              { id: 'a', text: 'Hành vi Né tránh (Avoidance Behavior)' },
              { id: 'b', text: 'Hành vi Tiếp cận (Approach Behavior)' },
              { id: 'c', text: 'Hành vi Truyền bá thương hiệu (Advocacy)' },
              { id: 'd', text: 'Hành vi Đồng sản xuất tích cực' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Môi trường dịch vụ gây khó chịu kích hoạt phản ứng cảm xúc tiêu cực dẫn tới hành vi Né tránh (rời đi sớm, giảm chi tiêu, không quay lại).',
          },
          {
            id: 'svm_q07_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 7',
            content: 'Tại sao một nhà hàng ăn nhanh vào khung giờ trưa cao điểm thường bật nhạc có tiết tấu nhanh và thiết kế ghế ngồi tối giản, trong khi nhà hàng fine-dining buổi tối lại bật nhạc cổ điển chậm và dùng ghế bọc nệm êm ái?',
            options: [
              { id: 'a', text: 'Để điều tiết hành vi phù hợp mục tiêu kinh doanh: quán ăn nhanh cần tăng tốc độ vòng quay bàn, còn fine-dining muốn khách thư giãn ở lại lâu và chi tiêu cao hơn' },
              { id: 'b', text: 'Vì quán ăn nhanh không có tiền mua bản quyền nhạc cổ điển' },
              { id: 'c', text: 'Vì pháp luật quy định loại nhạc bắt buộc theo từng loại nhà hàng' },
              { id: 'd', text: 'Vì âm nhạc không hề có tác động gì đến hành vi ăn uống của khách hàng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Servicescape là công cụ định hướng hành vi khách hàng rất tinh tế theo đúng mô hình kinh doanh và mục tiêu doanh thu của từng loại hình dịch vụ.',
          },
          {
            id: 'svm_q07_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 7',
            content: 'Trong 4 vai trò chiến lược của Servicescape, việc bố trí hệ thống bảng chỉ dẫn màu sắc trực quan tại sân bay hoặc siêu thị lớn để khách tự tìm đúng quầy cần đến thể hiện rõ nhất vai trò nào?',
            options: [
              { id: 'a', text: 'Vai trò Chất xúc tác vận hành (Facilitator) và Kết nối chỉ dẫn vai trò (Socializer)' },
              { id: 'b', text: 'Vai trò giảm giá bán sản phẩm' },
              { id: 'c', text: 'Vai trò thay thế hoàn toàn đội ngũ an ninh' },
              { id: 'd', text: 'Vai trò ngăn cản khách hàng tìm thấy quầy thanh toán' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Biển báo chỉ dẫn (Wayfinding) giúp khách hàng di chuyển thuận tiện, giảm sự bối rối và tăng tốc độ vận hành chung.',
          },
          {
            id: 'svm_q07_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 7',
            content: 'Một trung tâm thương mại mới khai trương có kiến trúc mặt tiền rất hoành tráng nhưng khách hàng liên tục đánh giá 2 sao trên Google Maps vì rất khó tìm lối xuống hầm giữ xe và khu vực nhà vệ sinh không có biển chỉ dẫn rõ ràng. Điểm yếu này thuộc khía cạnh nào của Servicescape?',
            options: [
              { id: 'a', text: 'Khía cạnh Biển báo chỉ dẫn (Signs/Wayfinding) và Bố trí tính năng không gian (Spatial Layout & Functionality)' },
              { id: 'b', text: 'Khía cạnh Định giá theo chi phí biên' },
              { id: 'c', text: 'Khía cạnh Quảng cáo truyền hình giờ vàng' },
              { id: 'd', text: 'Khía cạnh Quản trị rủi ro tỷ giá' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thiếu biển chỉ dẫn lối đi và bố trí luồng di chuyển bất tiện là lỗi kinh điển ở 2 khía cạnh Signs và Spatial Layout.',
          },
          {
            id: 'svm_q07_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 7',
            content: 'Một chuỗi cửa hàng tiện lợi đang thiết kế cải tạo không gian bán lẻ cho khu đô thị có nhiều gia đình trẻ và người lớn tuổi. Đề xuất thiết kế Servicescape nào vừa tối ưu trải nghiệm vừa thể hiện trách nhiệm xã hội (CLO6)?',
            options: [
              { id: 'a', text: 'Mở rộng lối đi đủ cho xe đẩy em bé và xe lăn di chuyển, tăng cỡ chữ bảng giá dễ đọc, dùng ánh sáng LED tiết kiệm điện và bố trí thùng phân loại rác rõ ràng' },
              { id: 'b', text: 'Thu hẹp lối đi xuống 50 cm để nhồi nhét thêm nhiều kệ hàng nhất có thể' },
              { id: 'c', text: 'Tắt bớt đèn khu vực quầy thực phẩm để tiết kiệm tiền điện' },
              { id: 'd', text: 'Chỉ đặt hàng thiết yếu ở tầng kệ trên cao 2 mét' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thiết kế không gian tiếp cận toàn diện (Accessible & Green Servicescape) vừa nâng cao sự hài lòng khách hàng vừa thực thi tốt trách nhiệm xã hội.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    {
      ...baseItem,
      id: 'svm_i07_group_rub011',
      moduleId: 'svm_m07',
      itemType: 'ASSIGNMENT',
      title: 'Bài tập Nhóm (10% — RUB011): Thiết kế Service Blueprint & Kiểm toán Servicescape Thực tế',
      summary: 'Đánh giá Làm việc nhóm theo Rubric RUB011 (5 tiêu chí: 15% – 15% – 20% – 20% – 30%) ứng dụng công cụ số hóa vẽ Service Blueprint và kiểm toán 3 khía cạnh Servicescape.',
      contentText: `### Đề bài Thực hành Nhóm: Service Blueprint & Kiểm toán Servicescape (Trọng số 10% • Rubric RUB011)

- **Chuẩn đầu ra đánh giá:** CLO1, CLO2, CLO3, CLO4, CLO6.
- **Mức dùng AI: AI-1** (Được dùng AI gợi ý mẫu bảng kiểm Servicescape hoặc hỗ trợ định dạng sơ đồ; nhóm tự đi khảo sát thực tế tại 01 doanh nghiệp dịch vụ, tự vẽ Service Blueprint bằng công cụ số như Miro/Canva/Lucidchart và ghi rõ mục *Khai báo sử dụng AI*).

#### Yêu cầu sản phẩm (Nộp 01 file PDF 5–7 trang kèm biên bản họp nhóm):
1. **Vẽ Sơ đồ Thiết kế Dịch vụ — Service Blueprint (CLO2, CLO3):** Chọn 01 dịch vụ thực tế (quán cà phê, siêu thị, phòng khám, rạp chiếu phim hoặc chi nhánh ngân hàng), vẽ đủ 5 làn ngang và 3 đường ranh giới, đánh dấu rõ ít nhất **2 Điểm dễ lỗi (F)** và **2 Điểm chờ (W)** kèm giải pháp tái thiết kế tinh gọn.
2. **Kiểm toán 3 Khía cạnh Servicescape & e-Servicescape (CLO1, CLO3):** Chấm điểm và nhận xét bằng ảnh chụp thực tế (tôn trọng quyền riêng tư) cho *Ambient Conditions*, *Spatial Layout* và *Signs/Symbols/Artifacts*.
3. **Đề xuất Cải tiến Xanh & Khai báo AI-1 (CLO6):** Đề xuất 2 cải tiến thân thiện môi trường/dễ tiếp cận cho người khuyết tật và minh bạch phần sử dụng công cụ AI.`,
      config: {
        maxPoints: 10,
        submissionHint: 'Nộp link Google Drive / PDF kèm ảnh sơ đồ Service Blueprint sắc nét, biên bản phân công nhóm và Khai báo sử dụng AI-1.',
        rubric: [
          {
            criterion: 'Thời gian tham gia họp nhóm đầy đủ (RUB011 — Tiêu chí 1)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Thành viên tham gia đầy đủ các buổi họp khảo sát và thảo luận có biên bản phân công rõ ràng.',
          },
          {
            criterion: 'Thái độ tham gia tích cực & Kết nối nhóm (RUB011 — Tiêu chí 2)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Hợp tác tốt, tôn trọng lẫn nhau và chủ động phối hợp trong khâu khảo sát thực địa (CLO4).',
          },
          {
            criterion: 'Ý kiến đóng góp sáng tạo & hữu ích (RUB011 — Tiêu chí 3)',
            weightPercent: 20,
            maxPoints: 2.0,
            description: 'Phát hiện sắc bén các Fail Points/Waiting Points và đề xuất tái thiết kế quy trình – không gian sáng tạo.',
          },
          {
            criterion: 'Thời gian giao nộp sản phẩm đúng hạn (RUB011 — Tiêu chí 4)',
            weightPercent: 20,
            maxPoints: 2.0,
            description: 'Nộp bài đúng tiến độ, đầy đủ hạng mục yêu cầu và minh bạch mục Khai báo sử dụng AI-1.',
          },
          {
            criterion: 'Chất lượng sản phẩm giao nộp & Chuẩn mực học thuật (RUB011 — Tiêu chí 5)',
            weightPercent: 30,
            maxPoints: 3.0,
            description: 'Service Blueprint đúng chuẩn 5 làn – 3 ranh giới, kiểm toán Servicescape toàn diện bằng công cụ số (CLO3) và tuân thủ đạo đức thực địa (CLO6).',
          },
        ],
      },
      estimatedMinutes: 60,
      sortOrder: 5,
    },

    // =========================================================================
    // CHƯƠNG 8: QUẢN TRỊ NĂNG LỰC & NHU CẦU TRONG CUNG CẤP DỊCH VỤ (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'svm_i08_art1',
      moduleId: 'svm_m08',
      itemType: 'ARTICLE',
      title: 'Bài 8.1: Cân bằng Năng lực & Nhu cầu Dịch vụ — Chiến lược Điều chỉnh & Quản trị Năng suất',
      summary: '4 trạng thái mất cân bằng cung – cầu dịch vụ, 2 nhóm chiến lược điều chỉnh nhu cầu và điều chỉnh năng lực linh hoạt, cùng quản trị năng suất không hy sinh chất lượng.',
      contentText: `# Bài 8.1: Cân bằng Năng lực & Nhu cầu Dịch vụ — Chiến lược Điều chỉnh & Quản trị Năng suất

## 1. Bốn trạng thái mất cân bằng Năng lực và Nhu cầu Dịch vụ

Do đặc tính **không thể lưu kho (Perishability)** trong khi nhu cầu khách hàng biến động mạnh theo giờ trong ngày, ngày trong tuần và mùa trong năm, doanh nghiệp dịch vụ luôn đứng trước **4 tình huống cung – cầu**:
1. **Nhu cầu vượt quá Năng lực tối đa (Excess Demand):** Từ chối khách hàng, mất doanh thu và khiến khách chuyển sang đối thủ.
2. **Nhu cầu vượt Năng lực tối ưu (Demand > Optimum Capacity):** Vẫn phục vụ được nhưng quá tải, đông đúc, nhân viên căng thẳng và **chất lượng dịch vụ sụt giảm mạnh**.
3. **Nhu cầu cân bằng với Năng lực tối ưu (Balanced — Lý tưởng):** Đạt hiệu suất cao nhất mà khách hàng vẫn trải nghiệm thoải mái.
4. **Dư thừa Năng lực (Excess Capacity):** Cơ sở vắng tanh, lãng phí chi phí cố định (mặt bằng, lương nhân viên, điện lạnh).

## 2. Hai nhóm Chiến lược Cân bằng Năng lực & Nhu cầu (Chase Demand vs. Level Capacity)

### Nhóm 1: Điều chỉnh Năng lực theo Nhu cầu (Managing Capacity — Chase Demand)
- **Phân ca linh hoạt & Nhân sự bán thời gian (Part-time / Cross-trained Staff):** Tuyển nhân sự thời vụ giờ cao điểm và đào tạo chéo (*Cross-training*) để nhân viên kho/hậu trường có thể ra mở thêm quầy thu ngân khi đông khách.
- **Tăng sự tham gia tự phục vụ của khách hàng (SST):** Dùng quầy tự thanh toán, đặt món qua mã QR để tăng công suất tức thời mà không cần tăng nhân sự.
- **Thuê ngoài hoặc chia sẻ công suất (Sharing Capacity):** Thuê thêm xe vận chuyển mùa Tết, chia sẻ mặt bằng hội nghị hoặc kéo dài giờ mở cửa.
- **Lên lịch bảo trì vào giờ thấp điểm:** Tuyệt đối không sửa chữa thiết bị hay dọn dẹp lớn vào khung giờ vàng đón khách.

### Nhóm 2: Điều chỉnh Nhu cầu phù hợp Năng lực (Managing Demand — Level Demand)
- **Định giá linh hoạt theo khung giờ/mùa (Off-peak Pricing):** Giảm giá *Happy Hour* khung 14h–17h tại quán ăn, giá vé xem phim sáng Thứ 3, khuyến mãi du lịch mùa thấp điểm.
- **Phát triển dịch vụ bổ sung cho giờ thấp điểm:** Quán cà phê buổi trưa bán thêm cơm văn phòng; khu nghỉ dưỡng mùa mưa mở gói hội thảo doanh nghiệp (*MICE*).
- **Hệ thống đặt chỗ trước (Reservation Systems):** Phân bổ đều lượng khách đến từng khung giờ (nhà hàng, phòng khám, cắt tóc) để triệt tiêu tình trạng lúc quá tải, lúc vắng khách.

## 3. Quản trị Năng suất Dịch vụ (Service Productivity)

Trong dịch vụ, **Năng suất = Đầu ra (lượng khách/doanh thu) / Đầu vào (giờ công, chi phí)**. Tuy nhiên, nếu chỉ ép tăng năng suất cơ học bằng cách cắt giảm nhân sự hay phục vụ vội vàng, chất lượng dịch vụ sẽ lao dốc. **Năng suất thực sự bền vững** phải kết hợp công nghệ số, tự phục vụ thông minh và đào tạo nhân viên để *tăng đồng thời cả Hiệu suất (Efficiency) lẫn Hiệu quả trải nghiệm (Effectiveness)*.

> [!EXAMPLE]
> **Tình huống thực tế 8.1 — Kết hợp cả hai nhóm chiến lược tại chuỗi phòng tập Gym**
> Phòng tập Gym luôn quá tải khung 17h30–20h00 nhưng lại trống 70% máy tập khung 10h00–15h00. Quản lý áp dụng đồng thời: *(1) Điều chỉnh nhu cầu:* tung gói hội viên **Off-Peak** giảm 35% học phí cho sinh viên và người làm việc tự do chỉ tập khung 9h00–16h00; *(2) Điều chỉnh năng lực:* bố trí lớp tập nhóm đông người (Zumba/Yoga) vào khung giờ cao điểm để tăng công suất phục vụ trên mỗi mét vuông sàn.

> [!TIP]
> **Nguyên tắc vàng Dự báo Nhu cầu Dịch vụ:** Hãy lưu trữ dữ liệu lưu lượng khách theo **từng khung giờ trong ngày × ngày trong tuần × yếu tố thời tiết/lễ Tết** ít nhất 12 tháng để dự báo chính xác lượng ca trực cần thiết bằng mô hình trung bình trượt hoặc công cụ BI.
> Nguồn: Tham khảo quản trị năng lực và vận hành dịch vụ tại [OpenStax — Introduction to Business](https://openstax.org/details/books/introduction-business).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'svm_i08_art2',
      moduleId: 'svm_m08',
      itemType: 'ARTICLE',
      title: 'Bài 8.2: Tồn kho Nhu cầu bằng Hàng chờ, Định luật Little & 8 Quy luật Tâm lý học Hàng chờ',
      summary: 'Hệ thống xếp hàng (Single-line vs Multi-line), công thức KaTeX Định luật Little và Hệ số sử dụng công suất, cùng 8 quy luật Tâm lý học Hàng chờ của David Maister.',
      contentText: `# Bài 8.2: Tồn kho Nhu cầu bằng Hàng chờ, Định luật Little & 8 Quy luật Tâm lý học Hàng chờ

## 1. Hàng chờ — Cách "tồn kho" duy nhất của Dịch vụ & Định luật Little (KaTeX)

Vì không thể lưu kho dịch vụ, cách duy nhất để giữ chân nhu cầu trong giờ cao điểm là **tồn kho khách hàng bằng Hàng chờ (Waiting Lines / Queues)** hoặc hệ thống đặt lịch. Có 2 cấu trúc hàng chờ phổ biến:
- **Một hàng chung cho nhiều quầy (Single-Line / Snake Queue — như sân bay, ngân hàng):** Công bằng tuyệt đối (*FIFO — Đến trước phục vụ trước*), giảm cảm giác lo âu chọn nhầm hàng chậm.
- **Nhiều hàng song song (Multi-Line — như siêu thị truyền thống):** Tiết kiệm diện tích chiều dài nhưng dễ gây ức chế khi hàng bên cạnh chạy nhanh hơn.

Trong quản trị hàng chờ định lượng, nhà quản trị dùng **2 công thức nền tảng**:
1. **Hệ số sử dụng công suất phục vụ ($\rho$ — Utilization Rate):** Gọi $\lambda$ là tốc độ khách đến trung bình (khách/giờ) và $\mu$ là tốc độ phục vụ tối đa của hệ thống (khách/giờ):
$$\rho = \frac{\lambda}{\mu}$$
*(Lưu ý quan trọng: Hệ thống chỉ ổn định khi $\rho < 1$; khi $\rho$ tiến sát $0,85\text{–}0,95$, thời gian chờ sẽ tăng vọt theo hàm mũ chứ không tăng tuyến tính!)*

2. **Định luật Little (Little's Law):** Mối liên hệ vạn năng giữa số khách trung bình đang ở trong hệ thống ($L$), tốc độ khách đến ($\lambda$) và thời gian trung bình một khách lưu lại hệ thống ($W$):
$$L = \lambda \times W \qquad \Rightarrow \qquad W = \frac{L}{\lambda}$$

## 2. Tám Quy luật Vàng về Tâm lý học Hàng chờ (David Maister)

Nghiên cứu thực chứng cho thấy **Thời gian chờ cảm nhận** thường quan trọng hơn **Thời gian chờ thực tế trên đồng hồ**. Nhà quản trị Marketing Dịch vụ áp dụng **8 quy luật tâm lý học hàng chờ kinh điển của David Maister** để giảm tối đa sự khó chịu của khách:
1. **Chờ đợi có việc làm (Occupied Time) trôi nhanh hơn chờ đợi rảnh rỗi:** Đặt màn hình giải trí, Wi-Fi miễn phí, gương soi cạnh thang máy, hoặc phát thực đơn xem trước khi xếp hàng nhà hàng.
2. **Chờ đợi tiền quy trình (Pre-process Wait) cảm giác lâu hơn trong quy trình:** Hãy đón tiếp, chào hỏi và ghi nhận yêu cầu ngay lập tức để khách cảm thấy quy trình phục vụ đã bắt đầu.
3. **Sự lo âu làm thời gian chờ dài ra:** Khi khách không biết liệu hồ sơ mình có bị quên hay không, 5 phút dài như 30 phút.
4. **Chờ đợi không rõ thời hạn (Uncertain Wait) lâu hơn chờ đợi biết rõ thời gian:** Hiển thị số thứ tự và *"Thời gian chờ dự kiến: 6 phút"* giúp giảm hẳn bức xúc.
5. **Chờ đợi không giải thích lâu hơn chờ đợi có lý do chính đáng.**
6. **Chờ đợi thiếu công bằng (Unfair Wait) gây phẫn nộ gấp nhiều lần chờ đợi công bằng:** Kiểm soát chặt tình trạng chen ngang và tách khuất tầm nhìn quầy phục vụ VIP nếu cần.
7. **Dịch vụ càng có giá trị cao, khách hàng càng sẵn sàng chờ lâu hơn.**
8. **Chờ một mình (Solo Wait) cảm giác lâu hơn chờ theo nhóm.**

> [!EXAMPLE]
> **Ví dụ tính toán có lời giải 8.2 — Vận dụng Định luật Little đánh giá hàng chờ siêu thị**
> Vào khung giờ cao điểm 18h–19h tại một cửa hàng tiện lợi, trung bình cứ mỗi phút có $\lambda = 2\text{ khách/phút}$ bước vào khu vực thu ngân, và quan sát thấy trung bình luôn có $L = 14\text{ khách}$ đang đứng xếp hàng và thanh toán.
> - **Thời gian trung bình mỗi khách phải chờ và thanh toán tại quầy là:**
> $$W = \frac{L}{\lambda} = \frac{14}{2} = \mathbf{7\text{ phút/khách}}$$
> - Nếu mục tiêu chuẩn dịch vụ của chuỗi cửa hàng là $W \le 3\text{ phút/khách}$, cửa hàng buộc phải mở thêm quầy thu ngân thứ 2 hoặc triển khai thanh toán QR siêu tốc để kéo $L$ trung bình xuống dưới $6\text{ khách}$!

> [!WARNING]
> **Cảnh báo rủi ro "Tối ưu công suất lên 100%":** Trong quản trị vận hành dịch vụ, cố gắng ép nhân viên hoạt động sát mức $\rho = 98\%\text{–}100\%$ là sai lầm chết người — chỉ cần một khách hàng có yêu cầu phức tạp hơn bình thường 2 phút là toàn bộ hàng chờ sẽ tắc nghẽn dây chuyền hàng giờ liền!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'svm_i08_video',
      moduleId: 'svm_m08',
      itemType: 'VIDEO',
      title: 'Video Chương 8: Managing Demand and Capacity in Services — Cân bằng Năng lực & Nhu cầu Dịch vụ',
      summary: 'Video giảng giải trực quan các chiến lược điều phối cung – cầu dịch vụ, quản trị năng lực linh hoạt và giảm áp lực hàng chờ.',
      externalUrl: 'https://www.youtube.com/watch?v=L-vxYgScc-0',
      contentText: '',
      config: {},
      estimatedMinutes: 6,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'svm_i08_flashcards',
      moduleId: 'svm_m08',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 8: Quản trị Năng lực, Nhu cầu & Hàng chờ Dịch vụ (6 thẻ)',
      summary: 'Ôn tập Chase Demand vs Level Demand, Cross-training, Định luật Little, Hệ số công suất và Tâm lý học Hàng chờ Maister.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'svm_i08_fc1', front: 'Phân biệt hai nhóm chiến lược Chase Demand và Level Demand trong quản trị cung – cầu dịch vụ?', back: 'Chase Demand là điều chỉnh NĂNG LỰC chạy theo nhu cầu (nhân sự part-time, đào tạo chéo, kéo dài giờ mở cửa); Level Demand là điều chỉnh NHU CẦU cho đều (giá giờ thấp điểm, đặt chỗ trước).', hint: 'Chỉnh Năng lực (Chase) vs Chỉnh Nhu cầu (Level).' },
          { id: 'svm_i08_fc2', front: 'Đào tạo chéo (Cross-training) giúp doanh nghiệp dịch vụ giải quyết bài toán gì vào giờ cao điểm?', back: 'Cho phép nhân viên ở bộ phận đang rảnh (hậu trường/kho) lập tức sang hỗ trợ mở thêm quầy thu ngân hoặc phục vụ tuyến đầu mà không cần tăng tổng biên chế cố định.', hint: 'Nhân sự đa năng linh hoạt hỗ trợ giờ cao điểm.' },
          { id: 'svm_i08_fc3', front: 'Phát biểu Định luật Little (Little\'s Law) trong quản trị hàng chờ dịch vụ?', back: 'L = λ × W (Số khách trung bình trong hệ thống = Tốc độ khách đến × Thời gian trung bình lưu lại hệ thống). Suy ra thời gian chờ trung bình W = L / λ.', hint: 'L = λ × W.' },
          { id: 'svm_i08_fc4', front: 'Tại sao cấu trúc "Một hàng chung nhiều quầy" (Single-Line / Snake Queue) thường làm khách hàng hài lòng hơn nhiều hàng song song?', back: 'Vì đảm bảo công bằng tuyệt đối (FIFO — đến trước phục vụ trước), triệt tiêu nỗi lo chọn nhầm hàng bị kẹt và tốc độ di chuyển hàng ổn định hơn.', hint: 'Công bằng tuyệt đối, không sợ chọn nhầm hàng chậm.' },
          { id: 'svm_i08_fc5', front: 'Theo David Maister, làm thế nào để giảm "Thời gian chờ cảm nhận" mà không cần tốn chi phí xây thêm quầy?', back: 'Biến thời gian rảnh rỗi thành thời gian có việc làm (Occupied Time: màn hình, Wi-Fi, xem menu trước), thông báo rõ thời gian chờ dự kiến và đảm bảo xếp hàng công bằng.', hint: 'Áp dụng các quy luật Tâm lý học Hàng chờ.' },
          { id: 'svm_i08_fc6', front: 'Điều gì xảy ra với hàng chờ khi Hệ số sử dụng công suất (ρ = λ/μ) tiến sát 100%?', back: 'Thời gian chờ không tăng đều mà tăng vọt theo hàm mũ (tắc nghẽn dây chuyền nghiêm trọng) vì hệ thống không còn dư địa hấp thụ biến động ngẫu nhiên.', hint: 'Cần giữ biên độ an toàn công suất (ρ < 85%).' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'svm_i08_quiz',
      moduleId: 'svm_m08',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 8: Quản trị Năng lực, Nhu cầu & Hàng chờ (6 câu • 10 phút)',
      summary: 'Kiểm tra chiến lược cân bằng cung – cầu, quy luật tâm lý hàng chờ Maister và bài tập tính Định luật Little.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'svm_q08_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 8',
            content: 'Biện pháp "áp dụng chương trình giảm giá Happy Hour khung 14h–17h tại nhà hàng để thu hút khách vào giờ vắng" thuộc nhóm chiến lược nào?',
            options: [
              { id: 'a', text: 'Chiến lược Điều chỉnh Nhu cầu (Managing Demand / Level Demand)' },
              { id: 'b', text: 'Chiến lược Thuê thêm nhân sự thời vụ (Chase Demand)' },
              { id: 'c', text: 'Chiến lược Tăng giá giờ thấp điểm' },
              { id: 'd', text: 'Chiến lược Loại bỏ hệ thống đặt chỗ trước' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Dùng giá ưu đãi giờ thấp điểm nhằm dịch chuyển nhu cầu khách hàng sang khung giờ đang dư thừa công suất thuộc nhóm Quản trị Nhu cầu.',
          },
          {
            id: 'svm_q08_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 8',
            content: 'Theo các quy luật Tâm lý học Hàng chờ của David Maister, yếu tố nào sau đây giúp thời gian chờ CẢM NHẬN của khách hàng trôi qua nhanh hơn hẳn?',
            options: [
              { id: 'a', text: 'Biến thời gian chờ thành thời gian có việc làm (Occupied Time) và hiển thị rõ thời gian chờ dự kiến' },
              { id: 'b', text: 'Giấu kín thời gian chờ dự kiến và để khách đứng chờ rảnh rỗi hoàn toàn' },
              { id: 'c', text: 'Cho phép người quen chen ngang lên đầu hàng trước mặt khách đang xếp hàng' },
              { id: 'd', text: 'Không giải thích bất kỳ lý do nào khi hệ thống bị gián đoạn' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Occupied Time (xem menu, màn hình, Wi-Fi) và biết rõ thời gian chờ dự kiến (Certain Wait) làm giảm mạnh cảm giác sốt ruột của khách hàng.',
          },
          {
            id: 'svm_q08_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 8',
            content: 'Tại sao nhiều tòa nhà cao tầng lắp đặt gương soi lớn ngay khu vực sảnh chờ thang máy?',
            options: [
              { id: 'a', text: 'Áp dụng quy luật Occupied Time của David Maister — khách hàng chỉnh trang trang phục trong gương giúp giảm cảm giác chờ đợi lâu mà không cần tốn hàng tỷ đồng thay thang máy' },
              { id: 'b', text: 'Để tăng tốc độ cơ học của động cơ thang máy lên gấp đôi' },
              { id: 'c', text: 'Để giảm số lượng người được phép đi thang máy' },
              { id: 'd', text: 'Vì quy chuẩn xây dựng cấm dùng tường bê tông cạnh thang máy' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Đây là ví dụ kinh điển nhất trong lịch sử Marketing Dịch vụ về việc xử lý tâm lý hàng chờ với chi phí siêu thấp.',
          },
          {
            id: 'svm_q08_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 8',
            content: 'Trong quản trị năng lực dịch vụ, tại sao trạng thái "Nhu cầu vượt quá Năng lực tối ưu" (dù vẫn nhỏ hơn năng lực tối đa) lại tiềm ẩn nguy cơ mất khách hàng trong dài hạn?',
            options: [
              { id: 'a', text: 'Vì cơ sở trở nên quá đông đúc, nhân viên bị quá tải dẫn đến sai sót và trải nghiệm khách hàng suy giảm rõ rệt' },
              { id: 'b', text: 'Vì doanh nghiệp không thu được bất kỳ đồng doanh thu nào' },
              { id: 'c', text: 'Vì cơ sở vật chất hoàn toàn trống rỗng không có khách' },
              { id: 'd', text: 'Vì khách hàng thích phải xếp hàng chờ đợi càng lâu càng tốt' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Khi vượt ngưỡng tối ưu, chất lượng trải nghiệm (độ yên tĩnh, tốc độ phục vụ, sự chu đáo) bắt đầu tụt dốc dù doanh thu ngắn hạn có vẻ cao.',
          },
          {
            id: 'svm_q08_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 8',
            content: 'Tại quầy giao dịch của một ngân hàng, tốc độ khách đến trung bình là λ = 15 khách/giờ và số khách trung bình đang ở khu vực chờ và giao dịch là L = 5 khách. Áp dụng Định luật Little, thời gian trung bình một khách lưu lại khu vực giao dịch là bao nhiêu phút?',
            options: [
              { id: 'a', text: '20 phút' },
              { id: 'b', text: '3 phút' },
              { id: 'c', text: '15 phút' },
              { id: 'd', text: '30 phút' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Theo Định luật Little: W = L / λ = 5 / 15 = 1/3 giờ = 20 phút.',
          },
          {
            id: 'svm_q08_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 8',
            content: 'Một quán lẩu băng chuyền chỉ mở 1 hàng chờ duy nhất cho khách đến ăn tối cuối tuần nhưng khách thường bỏ đi sau 15 phút vì không biết phải đợi bao lâu. Quản lý nên áp dụng kết hợp giải pháp nào ngay lập tức?',
            options: [
              { id: 'a', text: 'Triển khai hệ thống lấy số điện tử thông báo thời gian chờ dự kiến qua Zalo/màn hình, phát menu gọi trước và phục vụ trà lạnh/snack miễn phí tại khu ghế chờ' },
              { id: 'b', text: 'Yêu cầu khách đứng xếp hàng ngoài trời và không cho biết số thứ tự' },
              { id: 'c', text: 'Cắt giảm nhân viên phục vụ bàn để tiết kiệm chi phí lương' },
              { id: 'd', text: 'Tắt máy lạnh khu vực chờ để khách sốt ruột hơn' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Kết hợp quản trị thông tin chờ (Certain Wait) + Occupied Time (xem menu trước, trà miễn phí) giúp giữ chân khách hiệu quả ngay cả trong giờ cao điểm.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 9: TỔ CHỨC CUNG CẤP DỊCH VỤ HƯỚNG KHÁCH HÀNG & THỰC HÀNH 30 TIẾT (7 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'svm_i09_art1',
      moduleId: 'svm_m09',
      itemType: 'ARTICLE',
      title: 'Bài 9.1: Tổ chức Cung cấp Dịch vụ Hướng đến Khách hàng, Phục hồi Dịch vụ & Lãnh đạo Dịch vụ',
      summary: 'Mô hình tổ chức "Kim tự tháp ngược" hướng khách hàng, chiến lược Phục hồi Dịch vụ (Service Recovery) & Cam kết Dịch vụ (Service Guarantees), và vai trò Lãnh đạo Dịch vụ.',
      contentText: `# Bài 9.1: Tổ chức Cung cấp Dịch vụ Hướng đến Khách hàng, Phục hồi Dịch vụ & Lãnh đạo Dịch vụ

## 1. Cấu trúc "Kim tự tháp ngược" (Inverted Pyramid) của Tổ chức Hướng đến Khách hàng

Trong mô hình quản trị quan liêu truyền thống, CEO nằm trên đỉnh kim tự tháp, nhân viên tuyến đầu nằm dưới cùng và khách hàng thậm chí không xuất hiện trên sơ đồ — kết quả là nhân viên chỉ lo làm hài lòng cấp trên thay vì khách hàng. **Tổ chức cung cấp dịch vụ hướng đến khách hàng (Customer-Focused Service Organization)** đảo ngược hoàn toàn sơ đồ này thành **Kim tự tháp ngược**:
- **Tầng trên cùng (Quan trọng nhất):** **Khách hàng**.
- **Tầng thứ hai:** **Nhân viên tuyến đầu (Frontline)** — những người trực tiếp phục vụ và tạo ra giá trị cho khách hàng.
- **Tầng thứ ba:** **Quản lý cấp trung & Các phòng ban hỗ trợ** — có nhiệm vụ tháo gỡ rào cản và cung cấp công cụ cho tuyến đầu.
- **Đáy nâng đỡ toàn bộ:** **Ban Lãnh đạo cấp cao (Servant Leadership)** — chịu trách nhiệm nuôi dưỡng văn hóa dịch vụ, phân bổ nguồn lực và truyền cảm hứng phụng sự.

## 2. Hệ thống Phục hồi Dịch vụ (Service Recovery) & Cam kết Dịch vụ (Service Guarantees)

Ngay cả tổ chức dịch vụ xuất sắc nhất thế giới cũng không thể tránh khỏi 100% sai sót do tính không đồng nhất của con người. Sự khác biệt nằm ở **Hệ thống Phục hồi Dịch vụ bài bản** dựa trên **3 trụ cột công bằng (Three Dimensions of Justice)**:
1. **Công bằng Phân phối (Outcome Justice):** Bồi thường vật chất xứng đáng với thiệt hại (đổi mới, hoàn tiền, voucher).
2. **Công bằng Quy trình (Procedural Justice):** Thủ tục khiếu nại đơn giản, nhanh gọn, không đẩy khách chạy lòng vòng nhiều cửa.
3. **Công bằng Tương tác (Interactional Justice):** Thái độ lắng nghe chân thành, xin lỗi trực tiếp và tôn trọng khách hàng.

Bên cạnh đó, các doanh nghiệp dẫn đầu còn thiết lập **Cam kết Dịch vụ Vô điều kiện (Service Guarantees)** (ví dụ: *"Hoàn tiền 100% nếu bạn không hài lòng vì bất kỳ lý do nào"*, *"Giao trễ 30 phút — tặng miễn phí đơn hàng"*). Cam kết dịch vụ mạnh mẽ vừa **xóa tan nỗi lo rủi ro vô hình** cho khách hàng mới, vừa tạo áp lực tích cực buộc toàn bộ tổ chức phải làm đúng ngay từ đầu!

## 3. Xây dựng Lòng trung thành Khách hàng qua "Bánh xe Trung thành" (Wheel of Loyalty — Lovelock & Wirtz)

Để biến một tổ chức cung cấp dịch vụ thành cỗ máy giữ chân khách hàng bền vững, **Lovelock & Wirtz** đề xuất mô hình **Bánh xe Trung thành** gồm 3 chiến lược trụ cột:
1. **Xây dựng nền tảng trung thành vững chắc:** Phân khúc đúng khách hàng mục tiêu phù hợp năng lực, tập trung vào giá trị dài hạn thay vì chạy theo số lượng giao dịch ngắn hạn và đảm bảo chất lượng dịch vụ xuất sắc ngay từ đầu.
2. **Tạo dựng sự gắn kết chặt chẽ (Creating Loyalty Bonds):** Kết hợp *gắn kết tài chính* (tích điểm, hạng thành viên), *gắn kết xã hội* (mối quan hệ cá nhân hóa ấm áp giữa nhân viên và khách hàng) và *gắn kết cấu trúc* (hệ sinh thái ứng dụng tiện lợi giúp khách tiết kiệm thời gian).
3. **Giảm thiểu động cơ rời bỏ (Reducing Churn Drivers):** Chủ động phân tích nguyên nhân khách ngừng sử dụng, giải quyết triệt để phàn nàn bằng hệ thống phục hồi 3 Công bằng và thiết lập quy trình chăm sóc giữ chân trước khi khách kịp chuyển sang đối thủ.

> [!EXAMPLE]
> **Tình huống thực tế 9.1 — Lợi tức của Hệ thống Phục hồi Dịch vụ chuẩn 3 Công bằng**
> Một khách sạn 4 sao gặp sự cố máy lạnh phòng khách bị hỏng lúc 22h đêm. Áp dụng chuẩn **3 Công bằng**: *(1) Tương tác:* lễ tân lập tức xin lỗi chân thành và có mặt sau 3 phút; *(2) Quy trình:* chủ động mang sẵn chìa khóa phòng mới lên tận cửa, không bắt khách xuống sảnh làm thủ tục rườm rà; *(3) Phân phối:* nâng hạng phòng Suite miễn phí và tặng bữa sáng cho 2 người. Kết quả: khách hàng viết bài đánh giá 5 sao ca ngợi trên TripAdvisor và trở thành khách quen nhiều năm liền.

> [!TIP]
> **Bí quyết của Lãnh đạo Dịch vụ xuất sắc (Service Leadership):** Lãnh đạo dịch vụ không chỉ ngồi đọc báo cáo Excel trong phòng họp mà thực hiện **"Quản trị bằng cách đi dạo" (MBWA — Management By Walking Around)** — thường xuyên xuống trực tiếp quầy phục vụ, lắng nghe cuộc gọi tổng đài và trải nghiệm dịch vụ như một khách hàng bình thường.
> Nguồn: Tham khảo lãnh đạo dịch vụ và giữ chân khách hàng tại [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing) và [OpenStax — Business Ethics](https://openstax.org/details/books/business-ethics).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'svm_i09_art2',
      moduleId: 'svm_m09',
      itemType: 'ARTICLE',
      title: 'Bài 9.2: Hướng dẫn Thực hành Ngoài 30 Tiết theo Chu trình R → STP → MM(7P) → I → C & Đo lường Hiệu quả',
      summary: 'Quy trình triển khai 30 tiết thực hành khảo sát thực địa tại siêu thị/cửa hàng theo Đề cương 075090, tích hợp công cụ số thu thập dữ liệu (CLO5) và tổng hợp báo cáo thuyết trình RUB018b.',
      contentText: `# Bài 9.2: Hướng dẫn Thực hành Ngoài 30 Tiết theo Chu trình R → STP → MM(7P) → I → C & Đo lường Hiệu quả

## 1. Quy trình triển khai 30 tiết Thực hành Ngoài tại Siêu thị / Doanh nghiệp Dịch vụ

Theo mục tiêu Tuần 10 của Đề cương học phần **075090**, sinh viên vận dụng trọn vẹn kiến thức 9 chương vào **dự án khảo sát thực địa 30 tiết** tại một doanh nghiệp dịch vụ, siêu thị hoặc chuỗi cửa hàng cụ thể theo đúng khung **R → STP → MM(7P) → I → C** (CLO2, CLO3, CLO5):

### Bước 1 — Research (R): Khảo sát & Thu thập dữ liệu bằng Công cụ Số (CLO5)
- Thiết kế bảng hỏi số hóa trên **Google Forms** (cỡ mẫu thực tế tối thiểu 40–60 khách hàng) đo lường: *(a)* các yếu tố bên trong và bên ngoài ảnh hưởng quyết định mua dịch vụ, *(b)* điểm kỳ vọng $E$ và cảm nhận $P$ theo 5 yếu tố SERVQUAL, *(c)* chỉ số hài lòng CSAT và khả năng giới thiệu NPS.
- Kết hợp quan sát thực địa (chấm điểm Servicescape, đo thời gian hàng chờ bằng Định luật Little và đánh giá hiệu quả hoạt động truyền thông tại điểm bán).

### Bước 2 — STP (Segmentation – Targeting – Positioning)
- Từ dữ liệu khảo sát thật, phân khúc rõ chân dung nhóm khách hàng chủ lực của doanh nghiệp và đánh giá định vị hiện tại trên bản đồ nhận thức (so với 2 đối thủ trực tiếp cùng khu vực).

### Bước 3 — Hoạch định Marketing Hỗn hợp Dịch vụ MM (7P)
- Đánh giá thực trạng và đề xuất nâng cấp đồng bộ đủ **7 chữ P**:
  - **Product:** Bông hoa Dịch vụ (cốt lõi + 8 cánh bổ trợ).
  - **Price:** Mức giá, chi phí phi tiền tệ và cơ chế phân biệt giá theo khung giờ.
  - **Place:** Vị trí, giờ mở cửa và kênh đặt dịch vụ số hóa.
  - **Promotion:** Hoạt động truyền thông điểm bán, số hóa và quản trị lời hứa.
  - **People:** Thái độ tuyến đầu, đào tạo và tương thích khách hàng.
  - **Process:** Tối ưu *Service Blueprint*, loại bỏ *Fail Points* và ứng dụng SST/QR.
  - **Physical Evidence:** Nâng cấp *Servicescape* đa giác quan và *e-Servicescape*.

### Bước 4 & 5 — Implementation (I) & Control (C): Lộ trình & Bảng KPI Kiểm soát
- Lập bảng lộ trình hành động 3–6 tháng kèm dự toán ngân sách khả thi và hệ thống chỉ số kiểm soát: **Tỷ lệ Giữ chân Khách hàng (CRR)**, **CSAT**, **NPS**, **SERVQUAL Gap** và **Lợi tức đầu tư Marketing dịch vụ ($ROI_{SM}$)**:

$$CRR = \frac{E - N}{S} \times 100\%$$
*(Trong đó $S$ là số khách hàng đầu kỳ, $E$ là số khách hàng cuối kỳ và $N$ là số khách hàng mới thu hút trong kỳ).*

> [!EXAMPLE]
> **Ví dụ tính toán 9.2 — Đo lường Tỷ lệ Giữ chân Khách hàng (CRR) sau dự án cải tiến 7P**
> Một phòng tập thể hình đầu quý có $S = 500$ hội viên. Trong quý, phòng tập thu hút thêm $N = 120$ hội viên mới và kết thúc quý với tổng cộng $E = 540$ hội viên đang hoạt động.
> - Số hội viên cũ được giữ chân thành công: $E - N = 540 - 120 = 420$ người.
> - **Tỷ lệ Giữ chân Khách hàng:**
> $$CRR = \frac{540 - 120}{500} \times 100\% = \frac{420}{500} \times 100\% = \mathbf{84\%}$$
> (Tỷ lệ rời bỏ $Churn\;Rate = 100\% - 84\% = 16\%$). Mục tiêu bước Control (C) cho quý sau là nâng $CRR$ lên $\ge 90\%$ nhờ cải tiến quy trình và môi trường dịch vụ.

> [!WARNING]
> **Cảnh báo liêm chính dữ liệu khảo sát 30 tiết thực hành (CLO6):** Toàn bộ kết quả khảo sát Google Forms, ảnh chụp không gian điểm bán và số liệu tính toán phải trung thực 100%, không tự điền phiếu ảo và không sao chép báo cáo cũ. Khi trình bày thuyết trình theo **RUB018b**, dữ liệu thật chính là điểm cộng thuyết phục nhất trước hội đồng phản biện!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'svm_i09_video',
      moduleId: 'svm_m09',
      itemType: 'VIDEO',
      title: 'Video Chương 9: The Role of Service Recovery in Customer Retention — Phục hồi Dịch vụ & Giữ chân Khách hàng',
      summary: 'Video phân tích vai trò cốt lõi của phục hồi dịch vụ, xây dựng tổ chức hướng khách hàng và gia tăng tỷ lệ giữ chân khách hàng bền vững.',
      externalUrl: 'https://www.youtube.com/watch?v=JVtJ-Wq1TcY',
      contentText: '',
      config: {},
      estimatedMinutes: 6,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'svm_i09_flashcards',
      moduleId: 'svm_m09',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 9: Tổ chức Hướng Khách hàng, Phục hồi & Chu trình 7P (6 thẻ)',
      summary: 'Ôn tập Kim tự tháp ngược, 3 Công bằng trong Phục hồi dịch vụ, Service Guarantees, MBWA và công thức CRR.',
      contentText: '',
      config: {
        flashcards: [
          { id: 'svm_i09_fc1', front: 'Cấu trúc "Kim tự tháp ngược" (Inverted Pyramid) của tổ chức dịch vụ hướng khách hàng đặt ai ở tầng trên cùng và ai ở đáy nâng đỡ?', back: 'Khách hàng ở tầng trên cùng, tiếp theo là Nhân viên tuyến đầu, rồi Quản lý cấp trung/Hỗ trợ, và Ban Lãnh đạo cấp cao ở đáy nâng đỡ (Servant Leadership).', hint: 'Lãnh đạo phục vụ và nâng đỡ tuyến đầu để tuyến đầu phục vụ khách hàng.' },
          { id: 'svm_i09_fc2', front: 'Ba trụ cột Công bằng (Three Dimensions of Justice) trong Phục hồi Dịch vụ gồm những gì?', back: '1) Công bằng Phân phối (bồi thường xứng đáng), 2) Công bằng Quy trình (thủ tục xử lý nhanh gọn), và 3) Công bằng Tương tác (thái độ xin lỗi chân thành, tôn trọng).', hint: 'Phân phối – Quy trình – Tương tác.' },
          { id: 'svm_i09_fc3', front: 'Cam kết Dịch vụ (Service Guarantees) mang lại lợi ích kép nào cho doanh nghiệp?', back: '1) Giảm mạnh rủi ro cảm nhận cho khách hàng mới trước khi mua dịch vụ vô hình, và 2) Tạo kỷ luật nội bộ buộc toàn bộ tổ chức phải làm đúng ngay từ đầu.', hint: 'Vừa hút khách bên ngoài vừa siết chuẩn bên trong.' },
          { id: 'svm_i09_fc4', front: 'Phong cách quản trị MBWA (Management By Walking Around) của lãnh đạo dịch vụ là gì?', back: 'Lãnh đạo không chỉ ngồi phòng họp xem báo cáo mà thường xuyên trực tiếp xuống điểm bán, lắng nghe tuyến đầu và trải nghiệm dịch vụ như khách hàng thật.', hint: 'Quản trị bằng cách trực tiếp đi thực địa.' },
          { id: 'svm_i09_fc5', front: 'Công thức tính Tỷ lệ Giữ chân Khách hàng (CRR — Customer Retention Rate)?', back: 'CRR = [(E - N) / S] × 100%, trong đó S là số khách đầu kỳ, E là số khách cuối kỳ và N là số khách mới thu hút trong kỳ.', hint: 'Lấy khách cuối kỳ trừ khách mới, chia cho khách đầu kỳ.' },
          { id: 'svm_i09_fc6', front: 'Mối liên hệ giữa Tỷ lệ Giữ chân Khách hàng (CRR) và Tỷ lệ Rời bỏ (Churn Rate)?', back: 'Churn Rate = 100% - CRR. Nâng cao CRR giúp tối ưu giá trị vòng đời khách hàng (CLV) và giảm chi phí tìm khách mới.', hint: 'Hai tỷ lệ bù nhau bằng 100%.' },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'svm_i09_quiz',
      moduleId: 'svm_m09',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 9: Tổ chức Hướng Khách hàng & Thực hành 7P (6 câu • 10 phút)',
      summary: 'Kiểm tra Kim tự tháp ngược, 3 Công bằng phục hồi dịch vụ, Cam kết dịch vụ, chu trình R–STP–7P–I–C và tính CRR.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 50,
        shuffleQuestions: true,
        questions: [
          {
            id: 'svm_q09_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 9',
            content: 'Trong cấu trúc tổ chức "Kim tự tháp ngược" (Inverted Pyramid) hướng đến khách hàng, Ban Lãnh đạo cấp cao đứng ở vị trí nào và thực hiện vai trò gì?',
            options: [
              { id: 'a', text: 'Ở đáy nâng đỡ toàn bộ tổ chức theo tinh thần Lãnh đạo Phụng sự (Servant Leadership), hỗ trợ nguồn lực và văn hóa cho tuyến đầu phục vụ khách hàng' },
              { id: 'b', text: 'Ở đỉnh cao nhất tách biệt hoàn toàn với phản hồi của khách hàng' },
              { id: 'c', text: 'Không tham gia vào bất kỳ quyết định nào về chất lượng dịch vụ' },
              { id: 'd', text: 'Chỉ làm nhiệm vụ kiểm soát chấm công đi trễ của nhân viên' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Kim tự tháp ngược đặt khách hàng ở vị trí cao nhất và Ban lãnh đạo ở nền móng nâng đỡ toàn hệ thống phục vụ.',
          },
          {
            id: 'svm_q09_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 9',
            content: 'Trong 3 trụ cột Công bằng của Phục hồi Dịch vụ (Service Recovery), việc thủ tục đổi trả đơn giản, nhanh chóng không bắt khách chạy lòng vòng nhiều cửa thể hiện trụ cột nào?',
            options: [
              { id: 'a', text: 'Công bằng Quy trình (Procedural Justice)' },
              { id: 'b', text: 'Công bằng Phân phối (Outcome Justice)' },
              { id: 'c', text: 'Định giá theo chi phí biên' },
              { id: 'd', text: 'Quản trị hàng chờ đa làn' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Procedural Justice đánh giá tính đơn giản, nhanh gọn, minh bạch của quy trình tiếp nhận và giải quyết khiếu nại.',
          },
          {
            id: 'svm_q09_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 9',
            content: 'Tại sao tuyên bố "Cam kết Dịch vụ Vô điều kiện" (ví dụ: Hoàn tiền 100% nếu khách không hài lòng hoặc giao trễ quá 30 phút) lại mang lại lợi ích kép cho doanh nghiệp dịch vụ?',
            options: [
              { id: 'a', text: 'Vừa xóa tan tâm lý sợ rủi ro của khách hàng mới trước dịch vụ vô hình, vừa tạo động lực nội bộ buộc quy trình vận hành phải chuẩn xác ngay từ đầu' },
              { id: 'b', text: 'Để khách hàng không bao giờ dám gọi điện khiếu nại' },
              { id: 'c', text: 'Để doanh nghiệp được phép giao hàng trễ bao lâu tùy thích' },
              { id: 'd', text: 'Để không cần đào tạo nhân viên tuyến đầu nữa' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Service Guarantee vừa là tín hiệu cam kết chất lượng cực mạnh ra thị trường vừa là công cụ siết chặt kỷ luật chất lượng nội bộ.',
          },
          {
            id: 'svm_q09_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 9',
            content: 'Trong dự án thực hành ngoài 30 tiết theo chu trình R → STP → MM(7P) → I → C, vai trò của bước cuối cùng "Control (C)" là gì?',
            options: [
              { id: 'a', text: 'Đo lường hiệu quả thực tế bằng các nền tảng số hóa (CSAT, NPS, SERVQUAL, CRR, doanh thu) để đối chiếu mục tiêu và hiệu chỉnh kịp thời chiến lược 7P' },
              { id: 'b', text: 'Bắt đầu đi tìm hiểu xem doanh nghiệp đang bán dịch vụ gì' },
              { id: 'c', text: 'Kết thúc dự án và xóa bỏ toàn bộ dữ liệu khách hàng đã thu thập' },
              { id: 'd', text: 'Chỉ kiểm tra xem nhân viên có mặc đúng đồng phục hay không' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Bước Control khép kín vòng lặp quản trị, cung cấp bằng chứng định lượng về hiệu quả chiến lược 7P và định hướng cải tiến.',
          },
          {
            id: 'svm_q09_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 9',
            content: 'Một trung tâm ngoại ngữ có 400 học viên đầu học kỳ (S = 400). Trong học kỳ, trung tâm tuyển mới 100 học viên (N = 100) và kết thúc học kỳ còn 420 học viên đang theo học (E = 420). Tỷ lệ Giữ chân Khách hàng (CRR) của trung tâm là bao nhiêu?',
            options: [
              { id: 'a', text: '80%' },
              { id: 'b', text: '85%' },
              { id: 'c', text: '75%' },
              { id: 'd', text: '95%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'CRR = ((E - N) / S) × 100% = ((420 - 100) / 400) × 100% = (320 / 400) × 100% = 80%.',
          },
          {
            id: 'svm_q09_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 9',
            content: 'Một khách hàng nhận món ăn giao bị nguội và sai món. Cửa hàng đồng ý hoàn tiền 100% (đạt Công bằng Phân phối), nhưng bắt khách phải tự mang món ăn tới cửa hàng điền 2 tờ đơn giấy và nhân viên nói chuyện cộc lốc khó chịu. Quá trình phục hồi này đang thất bại ở hai trụ cột nào?',
            options: [
              { id: 'a', text: 'Thất bại ở Công bằng Quy trình (thủ tục rườm rà) và Công bằng Tương tác (thái độ thiếu tôn trọng)' },
              { id: 'b', text: 'Thất bại ở Công bằng Phân phối vì chưa hoàn tiền' },
              { id: 'c', text: 'Hoàn toàn thành công 100% vì khách đã được nhận lại tiền' },
              { id: 'd', text: 'Không liên quan đến hệ thống phục hồi dịch vụ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Phục hồi dịch vụ chỉ thành công khi thỏa mãn đồng bộ cả 3 trụ cột Công bằng; hoàn tiền nhưng gây phiền hà và thái độ kém vẫn khiến khách rời bỏ vĩnh viễn.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    {
      ...baseItem,
      id: 'svm_i09_pres_rub018b',
      moduleId: 'svm_m09',
      itemType: 'ASSIGNMENT',
      title: 'Thuyết trình Nhóm Giữa kỳ (20% — RUB018b): Dự án Thực hành 30 Tiết R → STP → MM(7P) → I → C',
      summary: 'Đánh giá Thuyết trình nhóm theo Rubric RUB018b (5 tiêu chí: 15% – 35% – 15% – 25% – 10%) tổng kết 30 tiết thực hành khảo sát và hoạch định chiến lược 7P.',
      contentText: `### Đề bài Thuyết trình Nhóm Dự án Thực hành Ngoài 30 Tiết (Trọng số 20% • Rubric RUB018b)

- **Chuẩn đầu ra đánh giá:** CLO1, CLO2, CLO3, CLO4, CLO5, CLO6.
- **Mức dùng AI: AI-1** (Được dùng AI hỗ trợ cấu trúc slide, kiểm tra biểu đồ số liệu và soát chính tả; toàn bộ dữ liệu khảo sát Google Forms tại siêu thị/cửa hàng dịch vụ phải là dữ liệu thật 100%, kèm mục *Khai báo sử dụng AI* ở slide cuối).

#### Yêu cầu bài thuyết trình (12–15 slide, trình bày 10–12 phút):
1. **Bước R (Nghiên cứu & Khảo sát số hóa — CLO1, CLO5):** Trình bày kết quả khảo sát thực địa (tối thiểu 40 phiếu Google Forms) về các yếu tố tác động hành vi mua, khoảng cách SERVQUAL (GAP 1–5), CSAT/NPS và hiệu quả truyền thông tại điểm bán.
2. **Bước STP & Chiến lược Hỗn hợp 7P (CLO2, CLO3):** Đề xuất chiến lược định vị và nâng cấp đồng bộ 7P (*Product/Bông hoa dịch vụ, Price/Revenue Management, Place, Promotion, People, Process/Service Blueprint, Physical Evidence/Servicescape*).
3. **Bước I & C (Kế hoạch Thực thi, Phục hồi Dịch vụ & Kiểm soát):** Trình bày lộ trình triển khai, hệ thống phục hồi 3 Công bằng, bảng KPI đo lường (CRR, SERVQUAL, RevPAR/doanh thu) và giải pháp cân bằng cung – cầu giờ cao điểm.
4. **Hỗ trợ kỹ thuật đa phương tiện, Đạo đức thực địa & Khai báo AI-1 (CLO4, CLO6):** Minh họa bằng biểu đồ, video/ảnh thực tế và trả lời thuyết phục câu hỏi phản biện.`,
      config: {
        maxPoints: 10,
        submissionHint: 'Nộp link Slide thuyết trình (PDF/PPTX) kèm link Google Sheets dữ liệu khảo sát thật và mục Khai báo sử dụng AI-1.',
        rubric: [
          {
            criterion: 'Hình thức trình bày thuyết trình (RUB018b — Tiêu chí 1)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Font chữ, màu sắc sáng rõ, kết cấu logic, kết hợp hài hòa hình ảnh thực địa và bảng biểu đồ trực quan.',
          },
          {
            criterion: 'Nội dung trình bày & Tính khoa học 7P (RUB018b — Tiêu chí 2)',
            weightPercent: 35,
            maxPoints: 3.5,
            description: 'Dữ liệu khảo sát thực tế cập nhật, phân tích sắc bén theo chu trình R → STP → MM(7P) → I → C (CLO1, CLO2, CLO5) và đề xuất khả thi.',
          },
          {
            criterion: 'Hỗ trợ kỹ thuật & Công cụ số hóa (RUB018b — Tiêu chí 3)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Phối hợp ấn tượng PowerPoint/Canva, sơ đồ Service Blueprint, video thực địa, dashboard Google Forms/Looker Studio (CLO3).',
          },
          {
            criterion: 'Kỹ năng thuyết trình, Tương tác & Trả lời câu hỏi (RUB018b — Tiêu chí 4)',
            weightPercent: 25,
            maxPoints: 2.5,
            description: 'Trình bày thuyết phục, rành mạch, tương tác lớp tốt, lắng nghe và phản biện thấu đáo, phối hợp nhóm ăn ý (CLO4).',
          },
          {
            criterion: 'Quản trị thời gian, Đạo đức thực địa & Khai báo AI-1 (RUB018b — Tiêu chí 5)',
            weightPercent: 10,
            maxPoints: 1.0,
            description: 'Đúng thời lượng 10–12 phút, trung thực tuyệt đối với dữ liệu khảo sát (CLO6) và minh bạch Khai báo AI-1.',
          },
        ],
      },
      estimatedMinutes: 60,
      sortOrder: 5,
    },
    {
      ...baseItem,
      id: 'svm_i09_final_quiz',
      moduleId: 'svm_m09',
      itemType: 'PRACTICE_QUIZ',
      title: 'Đề Ôn tập Tổng hợp Cuối kỳ: Marketing Dịch vụ (15 câu • 20 phút • phủ 9 Chương)',
      summary: 'Bài kiểm tra tổng hợp 15 câu hỏi chuẩn 6 CLOs bao phủ trọn vẹn 9 chương: IHIP, Tam giác Marketing Dịch vụ, GAP/SERVQUAL, People, Bông hoa Dịch vụ, RevPAR, Place/IMC, Service Blueprint, Servicescape, Hàng chờ và Tổ chức hướng khách hàng.',
      contentText: '',
      config: {
        timeLimitMinutes: 20,
        passPercent: 40,
        shuffleQuestions: true,
        questions: [
          {
            id: 'svm_qf_01',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 1 — CLO1] Đặc tính nào của dịch vụ giải thích việc sản xuất và tiêu dùng diễn ra đồng thời, khiến khách hàng trở thành người "đồng sản xuất" trong quá trình cung cấp dịch vụ?',
            options: [
              { id: 'a', text: 'Tính không thể tách rời (Inseparability)' },
              { id: 'b', text: 'Tính dễ lưu kho dài hạn' },
              { id: 'c', text: 'Tính đồng nhất cơ học 100%' },
              { id: 'd', text: 'Tính chuyển giao quyền sở hữu vật chất' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Inseparability nghĩa là dịch vụ được sản xuất và tiêu dùng đồng thời với sự hiện diện và hợp tác trực tiếp của khách hàng.',
          },
          {
            id: 'svm_qf_02',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 1 — CLO2] Trong Tam giác Marketing Dịch vụ, để giữ đúng lời hứa tại cạnh Marketing Tương tác (Nhân viên ↔ Khách hàng), doanh nghiệp bắt buộc phải đầu tư mạnh cho cạnh nào trước tiên?',
            options: [
              { id: 'a', text: 'Marketing Nội bộ (Công ty ↔ Nhân viên) nhằm đào tạo, trang bị công cụ số và trao quyền cho nhân viên tuyến đầu' },
              { id: 'b', text: 'Chỉ cần phóng đại lời hứa ở Marketing Bên ngoài lên gấp đôi' },
              { id: 'c', text: 'Cắt giảm toàn bộ ngân sách đào tạo nhân viên để giảm giá bán' },
              { id: 'd', text: 'Không cần bất kỳ quy trình hỗ trợ nào ở hậu trường' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Marketing Nội bộ (Enabling the Promise) là điều kiện tiên quyết để nhân viên có đủ năng lực giữ đúng lời hứa trong Marketing Tương tác.',
          },
          {
            id: 'svm_qf_03',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 2 — CLO1] Trong Mô hình 5 Khoảng cách Chất lượng Dịch vụ (GAP Model), khi Ban Giám đốc hiểu sai kỳ vọng thực sự của khách hàng vì lâu ngày không làm nghiên cứu thị trường và không lắng nghe tuyến đầu, đó là khoảng cách nào?',
            options: [
              { id: 'a', text: 'GAP 1 — Khoảng cách Lắng nghe (Listening Gap)' },
              { id: 'b', text: 'GAP 3 — Khoảng cách Thực thi (Performance Gap)' },
              { id: 'c', text: 'GAP 4 — Khoảng cách Truyền thông (Communication Gap)' },
              { id: 'd', text: 'GAP 2 — Khoảng cách Thiết kế Tiêu chuẩn' },
            ],
            correctOptionIds: ['a'],
            explanation: 'GAP 1 là khoảng cách giữa kỳ vọng thật của khách hàng và nhận thức của lãnh đạo doanh nghiệp.',
          },
          {
            id: 'svm_qf_04',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 2 — CLO5] Khảo sát SERVQUAL cho một spa gồm 2 tiêu chí: Tay nghề kỹ thuật viên (trọng số 70%, P=6,0, E=6,5) và Không gian (trọng số 30%, P=6,5, E=6,0). Điểm chất lượng tổng hợp có trọng số (SQ_total) bằng bao nhiêu?',
            options: [
              { id: 'a', text: '-0,20' },
              { id: 'b', text: '+0,20' },
              { id: 'c', text: '0,00' },
              { id: 'd', text: '-0,50' },
            ],
            correctOptionIds: ['a'],
            explanation: 'SQ_total = 0,70 × (6,0 - 6,5) + 0,30 × (6,5 - 6,0) = -0,35 + 0,15 = -0,20.',
          },
          {
            id: 'svm_qf_05',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 3 — CLO4] Trong Chuỗi Dịch vụ – Lợi nhuận (Service–Profit Chain), sự trung thành và tăng trưởng lợi nhuận của doanh nghiệp dịch vụ bắt nguồn trực tiếp từ mắt xích nền tảng nào?',
            options: [
              { id: 'a', text: 'Chất lượng dịch vụ nội bộ tạo nên sự hài lòng, gắn bó và năng suất của nhân viên' },
              { id: 'b', text: 'Chính sách phạt nặng nhân viên khi có bất kỳ sai sót nhỏ nào' },
              { id: 'c', text: 'Chiến dịch giảm giá lỗ vốn kéo dài quanh năm' },
              { id: 'd', text: 'Độc quyền sở hữu nguyên liệu thô' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Chất lượng dịch vụ nội bộ tốt → Nhân viên hài lòng, gắn bó → Giá trị dịch vụ cao → Khách hàng hài lòng, trung thành → Lợi nhuận bền vững.',
          },
          {
            id: 'svm_qf_06',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 4 — CLO2] Trong Mô hình Bông hoa Dịch vụ (Flower of Service), 4 cánh hoa thuộc nhóm "Thuận tiện" (Facilitating Services — bắt buộc để giao dịch diễn ra) bao gồm những yếu tố nào?',
            options: [
              { id: 'a', text: 'Thông tin (Information), Tiếp nhận đơn hàng (Order-Taking), Lập hóa đơn (Billing) và Thanh toán (Payment)' },
              { id: 'b', text: 'Tư vấn, Hiếu khách, Trông giữ và Ngoại lệ' },
              { id: 'c', text: 'Ánh sáng, Âm thanh, Mùi hương và Nhiệt độ' },
              { id: 'd', text: 'Thuê tàu, Bảo hiểm, Hải quan và C/O' },
            ],
            correctOptionIds: ['a'],
            explanation: '4 cánh Thuận tiện là Thông tin, Đặt hàng, Lập hóa đơn và Thanh toán; 4 cánh Gia tăng giá trị là Tư vấn, Hiếu khách, Trông giữ và Ngoại lệ.',
          },
          {
            id: 'svm_qf_07',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 4 — CLO2] Một khách sạn có 120 phòng sẵn có. Trong đêm Thứ Sáu, khách sạn bán được 96 phòng với giá bình quân (ADR) là 1.250.000 VNĐ/đêm. Chỉ số RevPAR của đêm hôm đó bằng bao nhiêu?',
            options: [
              { id: 'a', text: '1.000.000 VNĐ' },
              { id: 'b', text: '1.250.000 VNĐ' },
              { id: 'c', text: '960.000 VNĐ' },
              { id: 'd', text: '1.200.000 VNĐ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Occupancy = 96 / 120 = 80%. RevPAR = 80% × 1.250.000 = 1.000.000 VNĐ/phòng sẵn có.',
          },
          {
            id: 'svm_qf_08',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 5 — CLO1] Để hóa giải tính trừu tượng và khó hình dung khi truyền thông cho các dịch vụ vô hình (bảo hiểm, tư vấn, giáo dục), chiến lược truyền thông nào hiệu quả nhất?',
            options: [
              { id: 'a', text: 'Sử dụng biểu tượng hữu hình (Tangible Cues), câu chuyện khách hàng thật, đưa hình ảnh nhân viên tuyến đầu thật và cam kết minh bạch sát năng lực vận hành' },
              { id: 'b', text: 'Chỉ dùng những tính từ chung chung như "uy tín nhất, hàng đầu nhất" mà không có dẫn chứng' },
              { id: 'c', text: 'Thuê tài khoản ảo viết hàng nghìn bình luận khen ngợi giả tạo' },
              { id: 'd', text: 'Giấu toàn bộ thông tin quy trình để tạo sự bí ẩn' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Hữu hình hóa thông điệp kết hợp bằng chứng thật và quản trị lời hứa trung thực giúp giảm rủi ro cảm nhận và đóng kín GAP 4.',
          },
          {
            id: 'svm_qf_09',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 6 — CLO3] Trên Sơ đồ Thiết kế Dịch vụ (Service Blueprinting), vì sao việc vẽ rõ cả hai làn "Hành động Hậu trường" (Backstage) và "Quy trình Hỗ trợ" (Support) bên dưới Đường Ranh giới Tầm nhìn lại cực kỳ quan trọng?',
            options: [
              { id: 'a', text: 'Vì rất nhiều điểm chờ (W) và lỗi dịch vụ (F) mà khách hàng gánh chịu ở tiền sảnh thực chất bắt nguồn từ sự chậm trễ hoặc đứt gãy ở hậu trường và hệ thống công nghệ hỗ trợ' },
              { id: 'b', text: 'Để khách hàng phải tự đi vào khu vực bếp hoặc phòng máy chủ kiểm tra' },
              { id: 'c', text: 'Để bỏ qua không cần quan tâm đến hành động của khách hàng nữa' },
              { id: 'd', text: 'Để tăng số lượng bước thủ tục giấy tờ trong quy trình' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Service Blueprint giúp kết nối nguyên nhân gốc rễ ở hậu trường với trải nghiệm thực tế của khách hàng ở tiền sảnh.',
          },
          {
            id: 'svm_qf_10',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 6 — CLO3] Quy trình khám sức khỏe trước cải tiến mất tổng cộng 120 phút, trong đó thời gian tạo giá trị thực sự (khám và tư vấn bác sĩ) là 30 phút. Nhờ đặt lịch online và hồ sơ số hóa, tổng thời gian giảm xuống còn 60 phút (thời gian khám vẫn giữ nguyên 30 phút). Hiệu suất Chu trình Quy trình (PCE) đã tăng từ bao nhiêu lên bao nhiêu?',
            options: [
              { id: 'a', text: 'Tăng từ 25% lên 50%' },
              { id: 'b', text: 'Tăng từ 30% lên 60%' },
              { id: 'c', text: 'Giảm từ 50% xuống 25%' },
              { id: 'd', text: 'Không thay đổi, vẫn giữ ở mức 30%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'PCE_1 = 30/120 = 25%; PCE_2 = 30/60 = 50% — hiệu suất chu trình tăng gấp đôi nhờ cắt giảm 60 phút chờ đợi lãng phí.',
          },
          {
            id: 'svm_qf_11',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 7 — CLO2] Ba khía cạnh cốt lõi cấu thành Môi trường Cung cấp Dịch vụ (Servicescape) theo mô hình Mary Jo Bitner bao gồm những nhóm yếu tố nào?',
            options: [
              { id: 'a', text: 'Điều kiện môi trường xung quanh (Ambient), Bố trí không gian & Chức năng (Spatial Layout), và Biển báo – Biểu tượng – Hiện vật (Signs, Symbols & Artifacts)' },
              { id: 'b', text: 'Sản phẩm, Giá bán và Kênh phân phối' },
              { id: 'c', text: 'Lợi nhuận gộp, Doanh thu thuần và Dòng tiền' },
              { id: 'd', text: 'Tuyển dụng, Đào tạo và Khen thưởng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Bitner tổng hợp toàn bộ không gian dịch vụ vào 3 khía cạnh: Ambient Conditions, Spatial Layout & Functionality, và Signs/Symbols/Artifacts.',
          },
          {
            id: 'svm_qf_12',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 8 — CLO3] Vào giờ cao điểm tại một quán cà phê mang đi, trung bình cứ mỗi phút có 3 khách đến quầy gọi món (λ = 3 khách/phút) và trung bình luôn có 12 khách đang xếp hàng chờ lấy đồ uống (L = 12). Theo Định luật Little, thời gian trung bình mỗi khách phải chờ là bao nhiêu?',
            options: [
              { id: 'a', text: '4 phút' },
              { id: 'b', text: '36 phút' },
              { id: 'c', text: '9 phút' },
              { id: 'd', text: '15 phút' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Theo Định luật Little: W = L / λ = 12 / 3 = 4 phút/khách.',
          },
          {
            id: 'svm_qf_13',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 8 — CLO2] Tại sao doanh nghiệp dịch vụ KHÔNG NÊN ép hệ thống phục vụ hoạt động ở mức sử dụng công suất sát 100% (ρ ≈ 1)?',
            options: [
              { id: 'a', text: 'Vì khi ρ tiến sát 1, chỉ một biến động ngẫu nhiên nhỏ cũng khiến hàng chờ phình to theo hàm mũ, gây tắc nghẽn dây chuyền và sụt giảm chất lượng nghiêm trọng' },
              { id: 'b', text: 'Vì khi ρ = 1 thì doanh nghiệp không có khách hàng nào đến' },
              { id: 'c', text: 'Vì hệ thống xếp hàng chỉ hoạt động khi không có nhân viên trực quầy' },
              { id: 'd', text: 'Vì Định luật Little cấm tốc độ phục vụ lớn hơn tốc độ khách đến' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Hệ thống dịch vụ cần giữ biên độ an toàn công suất (thường ρ ≤ 80%–85%) để hấp thụ biến động ngẫu nhiên và duy trì trải nghiệm chất lượng.',
          },
          {
            id: 'svm_qf_14',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 9 — CLO5] Một ứng dụng học trực tuyến đầu năm có 1.000 người dùng trả phí (S = 1.000). Trong năm thu hút thêm 350 người dùng mới (N = 350) và cuối năm có tổng cộng 1.200 người dùng đang hoạt động (E = 1.200). Tỷ lệ Giữ chân Khách hàng (CRR) đạt bao nhiêu?',
            options: [
              { id: 'a', text: '85%' },
              { id: 'b', text: '90%' },
              { id: 'c', text: '75%' },
              { id: 'd', text: '120%' },
            ],
            correctOptionIds: ['a'],
            explanation: 'CRR = ((1.200 - 350) / 1.000) × 100% = (850 / 1.000) × 100% = 85%.',
          },
          {
            id: 'svm_qf_15',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Tổng hợp 9 Chương',
            content: '[Chương 9 — CLO6] Một doanh nghiệp dịch vụ du lịch đang chạy chiến dịch mùa cao điểm đề xuất ẩn 40% phí phụ thu bắt buộc đến tận bước thanh toán cuối (Drip Pricing) và mua 200 đánh giá 5 sao ảo trên Google Maps. Dưới góc độ Marketing Dịch vụ hiện đại và đạo đức nghề nghiệp (CLO6), quyết định đúng là gì?',
            options: [
              { id: 'a', text: 'Từ chối tuyệt đối cả hai hành vi vì vi phạm đạo đức nghề nghiệp và pháp luật bảo vệ người tiêu dùng; xây dựng chiến lược giá minh bạch trọn gói và nâng cao chất lượng 7P để nhận đánh giá thật' },
              { id: 'b', text: 'Chỉ mua 200 đánh giá 5 sao ảo nhưng giữ giá minh bạch' },
              { id: 'c', text: 'Áp dụng Drip Pricing trong mùa cao điểm vì khách hàng nào cũng bận không để ý' },
              { id: 'd', text: 'Khóa luôn chức năng đánh giá khách hàng trên mọi nền tảng mạng xã hội' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Sự minh bạch trong định giá và trung thực trong truyền thông là nền tảng đạo đức (CLO6) tạo dựng niềm tin và tăng trưởng bền vững cho doanh nghiệp dịch vụ.',
          },
        ],
      },
      estimatedMinutes: 20,
      sortOrder: 6,
    },
  ];

  const announcements: LmsAnnouncement[] = [
    {
      id: 'svm_ann_1',
      classId: SVMK_COURSE_ID,
      authorName: 'Ban biên tập VNEconomics',
      title: 'Chào mừng đến với Khóa học Mở Miễn phí: Marketing Dịch vụ (075090)',
      content:
        'Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (3 Tín chỉ • 150 giờ • 10 Tuần: 9 Chương lý thuyết + 30 tiết Thực hành ngoài theo chu trình R → STP → MM(7P) → I → C). Hãy bắt đầu từ Tổng quan học tập, luyện tập 54 Flashcards, chinh phục 69 câu Quiz tính giờ và hoàn thành 2 Bài tập Rubric (RUB011 10% & RUB018b 20%).',
      isPinned: true,
      createdAt: now,
    },
  ];

  return { lmsClass, modules, items, announcements };
}
