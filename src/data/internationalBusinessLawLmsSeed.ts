import type {
  LmsAnnouncement,
  LmsClass,
  LmsItem,
  LmsModule,
} from '../types/lms.ts';

export const IBLAW_COURSE_ID = 'public_lms_iblaw_077872';
export const IBLAW_JOIN_CODE = 'IBLW01';

/**
 * Khóa học Mở Miễn phí: Luật Kinh doanh Quốc tế (International Business Law — Mã HP: 077872)
 * Biên soạn theo Chuẩn VNEconomics LMS v2.2:
 * - Bám sát 100% Đề cương học phần 077872 (3 Tín chỉ • 150 giờ: 45g lý thuyết + 105g tự học • 9 Tuần • 5 Chương • 5 CLOs)
 * - 10 bài giảng ngắn (2 bài/chương, >= 1.500 từ/chương) về WTO (MFN, NT, FT, ADA, SCM, SA), CISG 1980, Incoterms 2020, GATS, Vận tải & Bảo hiểm hàng hải, Hợp đồng đầu tư (JV, BCC, PPP/BOT) và Giải quyết tranh chấp (Trọng tài New York 1958, ICSID)
 * - 5 video YouTube oEmbed 200 OK + 6 cổng OER 200 OK (OpenStax Business Law, WTO, UNCITRAL, ICSID)
 * - 30 Flashcards + 45 câu Quiz tính giờ (5 Quiz chương + Đề Tổng hợp 15 câu • 20 phút) + 2 Bài tập Rubric (RUB011 10% & RUB018b 20%, AI-1)
 */
export function buildInternationalBusinessLawDemoSeed(
  now: string = new Date().toISOString()
): {
  lmsClass: LmsClass;
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
} {
  const lmsClass: LmsClass = {
    id: IBLAW_COURSE_ID,
    ownerId: 'SYSTEM_VNE_OPEN',
    courseId: '077872',
    title: 'Luật Kinh doanh Quốc tế (077872) — Khóa học Mở Miễn phí',
    description:
      'Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 077872 • 3 Tín chỉ • 150 giờ • 9 Tuần • 5 Chương). Trang bị nền tảng pháp lý vững chắc trong thương mại và đầu tư xuyên biên giới: hệ thống pháp luật toàn cầu, nguyên tắc WTO (MFN, NT, FT, ADA, SCM, SA), Công ước Viên CISG 1980 & Incoterms 2020 cho hợp đồng mua bán hàng hóa quốc tế, GATS & hợp đồng vận tải – bảo hiểm hàng hải, hợp đồng đầu tư quốc tế (Liên doanh, BCC, PPP/BOT) và cơ chế giải quyết tranh chấp bằng Thương lượng, Hòa giải, Tòa án, Trọng tài thương mại quốc tế (Công ước New York 1958) và ICSID.',
    semester: '3 Tín chỉ • 150 giờ • Miễn phí',
    joinCode: IBLAW_JOIN_CODE,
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
        'CLO1 (K1): Phân tích được nguyên nhân thúc đẩy sự phát triển của khái niệm giao dịch thương mại quốc tế trong từng thời kì.',
        'CLO2 (K4): Đánh giá được nội dung và tác động của nguyên tắc MFN và NT đối với tự do hoá thương mại, phân tích được quy định liên quan đến nguyên tắc FT trong Hiệp định ADA, Hiệp định SCM và Hiệp định SA, nghĩa vụ của thành viên WTO trong lĩnh vực thuế quan.',
        'CLO3 (S2): Chỉ ra được sự tác động của luật thương mại quốc tế đối với sự phát triển của thương mại quốc tế, giá trị hiệu lực của các loại nguồn luật thương mại quốc tế.',
        'CLO4 (S2): Thực hiện kỹ năng làm việc cá nhân, nhóm chuyên nghiệp, hiệu quả trong quá trình phân tích tình huống kinh doanh quốc tế và thực hiện các nghiệp vụ luật kinh doanh quốc tế.',
        'CLO5 (A1): Hình thành các phẩm chất đạo đức, sự liêm chính, cách hành xử chuyên nghiệp, sự lãnh đạo bản thân và trách nhiệm xã hội của nhà quản trị doanh nghiệp, các MNC.',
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
        { week: 'Tuần 1 (15g)', topic: 'Chương 1: Những Vấn đề Cơ bản về Luật Kinh doanh Quốc tế', activity: 'Kinh doanh QT & hội nhập VN, nguyên tắc WTO (MFN, NT, FT), nguồn luật & 3 hệ thống luật (5g LT + 10g TH)' },
        { week: 'Tuần 2–4 (45g)', topic: 'Chương 2: Hợp đồng Mua bán Hàng hóa Quốc tế (CISG 1980 & Incoterms 2020)', activity: 'Luật điều chỉnh, điều khoản HĐ, chuyển giao sở hữu – rủi ro, nghĩa vụ & miễn trách Điều 79 CISG (15g LT + 30g TH)' },
        { week: 'Tuần 5–6 (30g)', topic: 'Chương 3: Hợp đồng Cung ứng Dịch vụ Quốc tế (GATS, Vận tải & Bảo hiểm)', activity: '4 phương thức GATS, giao kết – thực hiện HĐ dịch vụ, vận tải biển & bảo hiểm hàng hải (10g LT + 20g TH)' },
        { week: 'Tuần 7 (20g)', topic: 'Chương 4: Hợp đồng Đầu tư Quốc tế & Bài tập Nhóm RUB011 (10%)', activity: 'BITs/FTA, Hợp đồng Liên doanh (JV), BCC, Đối tác Công tư (PPP/BOT) & nộp RUB011 (5g LT + 15g TH)' },
        { week: 'Tuần 8–9 (40g)', topic: 'Chương 5: Giải quyết Tranh chấp KDQT, Thuyết trình RUB018b (20%) & Ôn thi', activity: 'Thương lượng, Hòa giải, Tòa án, Trọng tài QT (New York 1958), ICSID, RUB018b & Đề Tổng hợp 15 câu (10g LT + 30g TH)' },
      ],
      capstoneScenario: {
        title: 'Dự án Tư vấn Pháp lý & Phân tích Án lệ Hợp đồng Kinh doanh Quốc tế cho Doanh nghiệp Việt Nam',
        description:
          'Sinh viên làm việc theo nhóm (4–6 thành viên) đóng vai trò Ban Pháp chế của một doanh nghiệp xuất nhập khẩu hoặc đầu tư Việt Nam để rà soát 01 hợp đồng kinh doanh quốc tế (Mua bán hàng hóa theo CISG 1980, Cung ứng dịch vụ/Vận tải biển, hoặc Đầu tư PPP/JV), nhận diện các rủi ro pháp lý – thuế quan WTO (MFN, NT, ADA/SCM/SA), đề xuất điều khoản bảo vệ (Incoterms 2020, Force Majeure, Trọng tài quốc tế) và lập phương án giải quyết tranh chấp thực tế.',
        deliverables: [
          'Bài tập Nhóm Chương 4 (RUB011 — 10%): Phân tích tình huống pháp lý hợp đồng mua bán hàng hóa/dịch vụ/đầu tư quốc tế theo 3 tiêu chí (Thái độ 20%, Kỹ năng thảo luận 40%, Chất lượng đóng góp 40%)',
          'Thuyết trình Nhóm Chương 5 (RUB018b — 20%): Bảo vệ giải pháp pháp lý & giải quyết tranh chấp theo 5 tiêu chí (Hình thức 15%, Nội dung 35%, Hỗ trợ kỹ thuật 15%, Kỹ năng thuyết trình 25%, Thời gian 10%)',
          'Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 5 chương • 20 phút • Đạt >= 60%)',
        ],
      },
      resourcePortals: [
        { name: 'OpenStax — Business Law I Essentials (CC-BY 4.0)', url: 'https://openstax.org/details/books/business-law-i-essentials', category: 'Giáo trình OER' },
        { name: 'International Business (UMN OTL)', url: 'https://open.umn.edu/opentextbooks/textbooks/international-business', category: 'Kinh doanh Quốc tế' },
        { name: 'OpenStax — Business Ethics', url: 'https://openstax.org/details/books/business-ethics', category: 'Đạo đức & Tuân thủ' },
        { name: 'World Trade Organization (WTO)', url: 'https://www.wto.org/', category: 'Luật WTO & Phòng vệ' },
        { name: 'UNCITRAL (CISG 1980 & New York 1958)', url: 'https://uncitral.un.org/', category: 'Công ước Quốc tế' },
        { name: 'ICSID (World Bank Group)', url: 'https://icsid.worldbank.org/', category: 'Trọng tài Đầu tư' },
      ],
    },
    createdAt: now,
    updatedAt: now,
  };

  const modules: LmsModule[] = [
    {
      id: 'ibl_m00',
      classId: IBLAW_COURSE_ID,
      title: 'Tổng quan & Định hướng học tập (077872)',
      description:
        'Đề cương chi tiết Luật Kinh doanh Quốc tế (3 Tín chỉ • 150 giờ • 9 Tuần • 5 Chương), 5 CLOs, quy chế đánh giá 20–20–60 (RUB001, RUB011, RUB018b), chính sách AI-1 và kho công ước/OER.',
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'ibl_m01',
      classId: IBLAW_COURSE_ID,
      title: 'Chương 1: Những Vấn đề Cơ bản về Luật Kinh doanh Quốc tế',
      description:
        'Tuần 1 • 15 giờ • CLO1–CLO5 • Hội nhập kinh tế Việt Nam, nguyên tắc WTO (MFN, NT, FT, ADA/SCM/SA), nguồn luật KDQT, nguyên lý chung hợp đồng và các hệ thống pháp luật chủ yếu.',
      sortOrder: 1,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'ibl_m02',
      classId: IBLAW_COURSE_ID,
      title: 'Chương 2: Hợp đồng Mua bán Hàng hóa Quốc tế',
      description:
        'Tuần 2–4 • 45 giờ • CLO1–CLO5 • Khái niệm, luật điều chỉnh (CISG 1980), khía cạnh pháp lý các điều khoản, chuyển giao quyền sở hữu & rủi ro (Incoterms 2020), nghĩa vụ và miễn trách Điều 79 CISG.',
      sortOrder: 2,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'ibl_m03',
      classId: IBLAW_COURSE_ID,
      title: 'Chương 3: Hợp đồng Cung ứng Dịch vụ Quốc tế',
      description:
        'Tuần 5–6 • 30 giờ • CLO1, CLO2, CLO4, CLO5 • Tổng quan dịch vụ & 4 phương thức cung ứng GATS, giao kết – thực hiện – trách nhiệm vi phạm, hợp đồng vận tải quốc tế và bảo hiểm hàng hải.',
      sortOrder: 3,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'ibl_m04',
      classId: IBLAW_COURSE_ID,
      title: 'Chương 4: Hợp đồng Đầu tư Quốc tế',
      description:
        'Tuần 7 • 20 giờ • CLO1, CLO2, CLO5 • Tổng quan đầu tư quốc tế & BITs/FTA, Hợp đồng Liên doanh (JV), Hợp đồng Hợp tác Kinh doanh (BCC), Hợp đồng Đối tác Công tư (PPP/BOT) + Bài tập Nhóm RUB011 (10%).',
      sortOrder: 4,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
    {
      id: 'ibl_m05',
      classId: IBLAW_COURSE_ID,
      title: 'Chương 5: Giải quyết Tranh chấp trong Kinh doanh Quốc tế & Tổng kết',
      description:
        'Tuần 8–9 • 40 giờ • CLO1–CLO5 • Thương lượng, Trung gian – Hòa giải, Tòa án, Trọng tài Thương mại Quốc tế (New York 1958), Tranh chấp đầu tư ICSID + Thuyết trình RUB018b (20%) & Đề Tổng hợp 15 câu.',
      sortOrder: 5,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    },
  ];

  const baseItem = {
    classId: IBLAW_COURSE_ID,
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
      id: 'ibl_i00_guide',
      moduleId: 'ibl_m00',
      itemType: 'ARTICLE',
      title: 'Hướng dẫn Lộ trình 5 Chương, Quy chế 20–20–60 & Chính sách AI-1 (077872)',
      summary:
        'Đề cương tổng thể học phần Luật Kinh doanh Quốc tế (3 Tín chỉ • 150 giờ • 9 Tuần • 5 Chương • 5 CLOs), quy chế đánh giá RUB001 – RUB011 – RUB018b và hướng dẫn tra cứu nguồn luật.',
      contentText: `## Chào mừng đến với Khóa học Mở: Luật Kinh doanh Quốc tế (077872)

**Luật Kinh doanh Quốc tế** (*International Business Law*, Mã HP: **077872**, **3 Tín chỉ • 150 giờ**: 45 giờ lý thuyết + 105 giờ tự học trong 9 tuần) là học phần cốt lõi ngành Kinh doanh Quốc tế. Khóa học trang bị hệ thống kiến thức pháp lý và kỹ năng thực hành từ nguyên tắc thương mại đa biên WTO (MFN, NT, FT, phòng vệ thương mại), Công ước Viên **CISG 1980**, quy tắc **Incoterms 2020**, hiệp định dịch vụ **GATS**, hợp đồng đầu tư **JV/BCC/PPP** đến giải quyết tranh chấp bằng **Trọng tài quốc tế (Công ước New York 1958)** và **ICSID**.

### 1. Lộ trình 5 Chương (9 Tuần • 150 giờ)

| Giai đoạn | Chương & Tuần | Trọng tâm pháp lý | Chuẩn đầu ra |
| --- | --- | --- | --- |
| **Nền tảng & WTO** | Chương 1 (Tuần 1) | Hội nhập VN, WTO (MFN, NT, FT, ADA/SCM/SA), nguồn luật KDQT, 3 hệ thống pháp luật | CLO1, CLO2, CLO3, CLO5 |
| **Mua bán Hàng hóa QT** | Chương 2 (Tuần 2–4) | Hợp đồng mua bán hàng hóa QT, CISG 1980, Incoterms 2020, chuyển giao sở hữu/rủi ro, miễn trách | CLO1–CLO5 |
| **Dịch vụ & Đầu tư QT** | Chương 3–4 (Tuần 5–7) | GATS (4 phương thức), vận tải & bảo hiểm hàng hải; Hợp đồng đầu tư JV, BCC, PPP/BOT + **RUB011 (10%)** | CLO1–CLO5 |
| **Giải quyết Tranh chấp** | Chương 5 (Tuần 8–9) | Thương lượng, Hòa giải, Tòa án, Trọng tài QT (New York 1958), ICSID + **RUB018b (20%)** + **Đề Tổng hợp 15 câu** | CLO1–CLO5 |

### 2. Cơ cấu Đánh giá Chuẩn Đề cương (**QU_QC98_20-20-60**)

- **Đánh giá thường xuyên (20%):** Chuyên cần (**RUB001** — 10%: 40% đi học + 60% tích cực phát biểu) + Làm việc nhóm (**RUB011** — 10%: 20% thái độ + 40% kỹ năng thảo luận + 40% chất lượng đóng góp).
- **Điểm Giữa kỳ (20%):** Thuyết trình Nhóm (**RUB018b** — 20%: Hình thức 15%, Nội dung 35%, Hỗ trợ kỹ thuật 15%, Kỹ năng thuyết trình 25%, Thời gian 10%).
- **Thi kết thúc học phần (60%):** Thi tự luận phân tích tình huống pháp lý kết hợp luyện **Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 5 chương • 20 phút • Đạt >= 60%)**.
- **Điều kiện đạt học phần:** Tham dự >= 80% số buổi, hoàn thành >= 75% hoạt động LMS và điểm tổng kết >= **4,0/10**.

> [!IMPORTANT]
> **Mức dùng AI: AI-1** — Sinh viên tự tra cứu nguyên văn điều khoản Công ước Viên CISG 1980, Luật Thương mại Việt Nam, Hiệp định WTO và tự phân tích án lệ; nghiêm cấm dùng AI viết hộ bài tập nhóm, thuyết trình hoặc bịa đặt số hiệu điều luật (**CLO5**).`,
      config: {},
      estimatedMinutes: 15,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'ibl_i00_oer',
      moduleId: 'ibl_m00',
      itemType: 'DOCUMENT',
      title: 'Kho Giáo trình Mở & Công ước Quốc tế: OpenStax Business Law, WTO, UNCITRAL & ICSID',
      summary:
        'Danh mục 6 cổng học liệu và văn bản pháp lý quốc tế chính thức (100% kiểm duyệt 200 OK) phục vụ tra cứu CISG 1980, Công ước New York 1958, luật WTO và án lệ đầu tư ICSID.',
      contentText: `### Danh mục 6 Cổng Học liệu Mở & Văn bản Pháp lý Quốc tế Chính thức (200 OK)

1. **OpenStax — Business Law I Essentials (CC-BY 4.0):** [openstax.org/details/books/business-law-i-essentials](https://openstax.org/details/books/business-law-i-essentials) — Nền tảng luật hợp đồng, đại diện, giải quyết tranh chấp và hệ thống tòa án.
2. **International Business (UMN OTL):** [open.umn.edu/opentextbooks/textbooks/international-business](https://open.umn.edu/opentextbooks/textbooks/international-business) — Môi trường pháp lý toàn cầu, hiệp định thương mại và đầu tư FDI.
3. **OpenStax — Business Ethics:** [openstax.org/details/books/business-ethics](https://openstax.org/details/books/business-ethics) — Liêm chính, trách nhiệm xã hội và đạo đức quản trị của MNC (**CLO5**).
4. **World Trade Organization (WTO):** [wto.org](https://www.wto.org/) — Nguyên văn các hiệp định GATT, GATS, ADA, SCM, SA và án lệ giải quyết tranh chấp WTO.
5. **UNCITRAL (Liên Hợp Quốc):** [uncitral.un.org](https://uncitral.un.org/) — Nguyên văn Công ước Viên 1980 (**CISG**), Công ước New York 1958 và Luật mẫu về Trọng tài thương mại quốc tế.
6. **ICSID (World Bank Group):** [icsid.worldbank.org](https://icsid.worldbank.org/) — Cơ sở dữ liệu quy tắc và án lệ giải quyết tranh chấp đầu tư giữa Nhà nước và nhà đầu tư nước ngoài (ISDS).`,
      externalUrl: 'https://openstax.org/details/books/business-law-i-essentials',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 1,
    },

    // =========================================================================
    // CHƯƠNG 1: NHỮNG VẤN ĐỀ CƠ BẢN VỀ LUẬT KINH DOANH QUỐC TẾ (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'ibl_i01_art1',
      moduleId: 'ibl_m01',
      itemType: 'ARTICLE',
      title: 'Bài 1.1: Kinh doanh Quốc tế, Hội nhập Việt Nam & Các Nguyên tắc Cốt lõi của WTO (MFN, NT, FT)',
      summary:
        'Sự phát triển của giao dịch thương mại quốc tế, lộ trình hội nhập của Việt Nam (WTO, CPTPP, EVFTA, RCEP), phân tích nguyên tắc MFN, NT, Cạnh tranh công bằng (FT) trong ADA/SCM/SA và nghĩa vụ thuế quan.',
      contentText: `## 1. Sự Phát triển của Giao dịch Thương mại Quốc tế & Hội nhập của Việt Nam (CLO1)

**Giao dịch thương mại quốc tế** đã tiến hóa sâu sắc qua 3 thời kỳ: (1) Thời kỳ cổ đại – cận đại: chủ yếu trao đổi hàng hóa hữu hình đơn lẻ qua đường biển và Con đường Tơ lụa; (2) Thế kỷ XX (sau GATT 1947 và WTO 1995): mở rộng mạnh sang **thương mại dịch vụ (GATS)**, **sở hữu trí tuệ (TRIPS)** và **đầu tư xuyên biên giới** nhờ cách mạng vận tải container và toàn cầu hóa chuỗi cung ứng; (3) Thế kỷ XXI: bùng nổ **thương mại điện tử xuyên biên giới**, dữ liệu số và các tiêu chuẩn phát triển bền vững (ESG/CBAM).

Quá trình **hội nhập kinh tế quốc tế của Việt Nam** đánh dấu bằng các cột mốc pháp lý trọng đại: gia nhập **ASEAN/AFTA (1995)**, ký Hiệp định Thương mại Việt – Mỹ (**BTA 2000**), trở thành thành viên chính thức thứ 150 của **WTO (11/01/2007)**, gia nhập Công ước Viên **CISG 1980** (có hiệu lực tại Việt Nam từ **01/01/2017**) và ký kết mạng lưới hơn 16 FTA thế hệ mới như **CPTPP, EVFTA, UKVFTA, RCEP**.

## 2. Các Nguyên tắc Nền tảng của Hệ thống Pháp luật WTO (CLO2)

Để thúc đẩy tự do hóa thương mại và ngăn chặn chủ nghĩa bảo hộ, luật WTO vận hành trên **4 trụ cột nguyên tắc cốt lõi**:

### A. Nguyên tắc Không phân biệt Đối xử (*Non-Discrimination*)
1. **Đãi ngộ Tối huệ quốc (*Most-Favoured-Nation — MFN*, Điều I GATT / Điều II GATS):** Nếu một thành viên WTO dành cho một nước đối tác bất kỳ một ưu đãi thương mại nào (ví dụ: giảm thuế nhập khẩu xuống 5%), thành viên đó phải **lập tức và vô điều kiện** dành ưu đãi tương tự cho sản phẩm tương tự của **tất cả** các thành viên WTO khác. *(Ngoại lệ lớn nhất của MFN là các Khu vực Thương mại Tự do FTA/Liên minh thuế quan theo Điều XXIV GATT và Ưu đãi thuế quan phổ cập GSP cho nước đang phát triển).*
2. **Đãi ngộ Quốc gia (*National Treatment — NT*, Điều III GATT / Điều XVII GATS):** Khi hàng hóa nước ngoài đã vượt qua biên giới và nộp đủ thuế nhập khẩu hợp pháp, nước nhập khẩu không được áp đặt thuế nội địa (VAT, tiêu thụ đặc biệt) hoặc quy định pháp lý bất lợi hơn so với **hàng hóa tương tự sản xuất trong nước**.

### B. Nghĩa vụ Cam kết Mở cửa Thị trường & Ràng buộc Thuế quan (*Tariff Binding*)
Thành viên WTO cam kết **chỉ sử dụng thuế quan** làm công cụ bảo hộ chính (hạn chế xóa bỏ hạn ngạch số lượng theo Điều XI GATT) và **không được tăng thuế suất thực tế vượt quá mức Thuế suất Trần cam kết (*Bound Tariff Rate*)** ghi trong Biểu cam kết gia nhập WTO.

### C. Nguyên tắc Cạnh tranh Công bằng (*Fair Trade — FT*) & 3 Hiệp định Phòng vệ Thương mại
Để chống lại hành vi thương mại không lành mạnh hoặc cú sốc nhập khẩu, WTO cho phép áp dụng 3 biện pháp phòng vệ thương mại chặt chẽ:

| Hiệp định WTO | Đối tượng điều chỉnh | Điều kiện áp dụng cốt lõi | Mức độ / Tính chất |
| --- | --- | --- | --- |
| **ADA** (*Anti-Dumping Agreement*) | **Bán phá giá** của doanh nghiệp xuất khẩu (giá XK < giá trị thông thường). | Biên độ phá giá >= 2% + Thiệt hại đáng kể cho ngành nội địa + Mối quan hệ nhân quả. | Áp thuế chống bán phá giá **riêng cho từng doanh nghiệp/quốc gia** vi phạm. |
| **SCM** (*Subsidies & Countervailing Measures*) | **Trợ cấp bị cấm / có thể đối kháng** của chính phủ nước xuất khẩu. | Có đóng góp tài chính của chính phủ mang lại lợi ích + Tính riêng biệt (*Specificity*) + Thiệt hại ngành nội địa. | Áp thuế chống trợ cấp (*Countervailing Duty*) bù đắp mức trợ cấp. |
| **SA** (*Agreement on Safeguards*) | **Gia tăng nhập khẩu đột biến** (dù hàng hóa cạnh tranh hoàn toàn công bằng!). | Nhập khẩu tăng đột biến không lường trước + Gây **thiệt hại nghiêm trọng** (*Serious Injury*) cho ngành nội địa. | Áp dụng **không phân biệt xuất xứ (MFN)** trên mọi nước xuất khẩu và phải bồi thường thương mại. |

> [!EXAMPLE]
> **Tình huống thực tiễn — Phân biệt MFN và Ngoại lệ FTA của Việt Nam trong EVFTA:**
> Theo nguyên tắc **MFN**, nếu Việt Nam giảm thuế nhập khẩu ô tô từ 50% xuống 45% cho Nhật Bản ngoài khuôn khổ FTA thì phải giảm xuống 45% cho mọi nước WTO. Tuy nhiên, nhờ **Ngoại lệ Điều XXIV GATT**, Việt Nam và EU được quyền ký **EVFTA** đưa thuế suất riêng giữa hai bên về 0% theo lộ trình mà không bắt buộc phải dành mức 0% đó cho các nước WTO ngoài hiệp định.

> [!TIP]
> Phân biệt thật chắc **Thuế chống bán phá giá (ADA)** và **Biện pháp tự vệ (SA)**: ADA nhắm vào hành vi *cạnh tranh không lành mạnh* của doanh nghiệp và chỉ đánh vào nước vi phạm (tiêu chuẩn thiệt hại *Material Injury*); còn SA là "van an toàn" tạm thời khi nhập khẩu tăng sốc (dù không ai sai), đòi hỏi tiêu chuẩn thiệt hại cao hơn (*Serious Injury*) và phải áp dụng không phân biệt đối xử!
> Nguồn: World Trade Organization (WTO — GATT 1994, ADA, SCM, SA); Phạm Duy Nghĩa (2015), *Giáo trình Luật Kinh tế*.

> [!WARNING]
> **Sai lầm hay gặp về Nguyên tắc NT (Đãi ngộ Quốc gia):** Nguyên tắc NT **KHÔNG** có nghĩa là hàng nhập khẩu được miễn thuế nhập khẩu ở biên giới! Hàng nhập khẩu vẫn chịu thuế quan biên giới theo cam kết WTO; nguyên tắc NT chỉ bắt đầu phát huy hiệu lực **sau khi hàng đã thông quan vào thị trường nội địa**.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'ibl_i01_art2',
      moduleId: 'ibl_m01',
      itemType: 'ARTICLE',
      title: 'Bài 1.2: Khái niệm, Nguồn luật, Nguyên lý Hợp đồng KDQT & Các Hệ thống Pháp luật Chủ yếu',
      summary:
        'Khái niệm, đặc điểm và phân loại Luật Kinh doanh Quốc tế; giá trị hiệu lực của 4 loại nguồn luật; nguyên lý chung hợp đồng KDQT và so sánh 3 hệ thống pháp luật lớn trên thế giới.',
      contentText: `## 1. Khái niệm, Đặc điểm và Phân loại Luật Kinh doanh Quốc tế

**Luật Kinh doanh Quốc tế (*International Business Law*)** là tổng thể các quy phạm pháp luật điều chỉnh quan hệ kinh doanh phát sinh giữa các thương nhân, doanh nghiệp và nhà đầu tư có **yếu tố nước ngoài** (các bên có trụ sở thương mại tại các quốc gia khác nhau, tài sản/đối tượng hợp đồng ở nước ngoài, hoặc sự kiện pháp lý xảy ra ở nước ngoài).

Về cấu trúc, lĩnh vực này gồm hai mảng tương tác chặt chẽ:
- **Luật Thương mại Quốc tế Công (*Public International Trade Law*):** Điều chỉnh quan hệ giữa các quốc gia và tổ chức quốc tế (Hiệp định WTO, các FTA song phương/đa phương, quy tắc thuế quan và phòng vệ thương mại).
- **Luật Thương mại Quốc tế Tư (*Private International Business Law*):** Điều chỉnh trực tiếp quyền và nghĩa vụ giữa các thương nhân trong hợp đồng mua bán hàng hóa, vận tải, bảo hiểm, thanh toán, đầu tư và trọng tài thương mại.

## 2. Bốn Loại Nguồn Luật Kinh doanh Quốc tế & Giá trị Hiệu lực (CLO3)

Trong thực tiễn giải quyết tranh chấp, thứ bậc và giá trị hiệu lực của 4 loại nguồn luật quyết định kết quả thắng – thua của doanh nghiệp:
1. **Điều ước Quốc tế (*International Treaties / Conventions*):** Thỏa thuận ràng buộc pháp lý giữa các quốc gia (ví dụ: Công ước Viên **CISG 1980**, Công ước **New York 1958**, các Hiệp định **WTO**). Khi quốc gia đã phê chuẩn gia nhập, điều ước quốc tế thường có **giá trị ưu tiên áp dụng cao hơn** luật nội địa nếu có sự khác biệt (Khoản 1 Điều 6 Luật Điều ước quốc tế 2016 của Việt Nam).
2. **Pháp luật Quốc gia (*National Law*):** Luật Thương mại, Bộ luật Dân sự, Luật Đầu tư của nước người bán, nước người mua hoặc nước thứ ba — được áp dụng khi các bên thỏa thuận chọn làm luật điều chỉnh hoặc khi quy phạm xung đột pháp luật dẫn chiếu tới.
3. **Tập quán Thương mại Quốc tế (*International Trade Usages / Lex Mercatoria*):** Những quy tắc xử sự hình thành lâu đời, được thừa nhận rộng rãi và hệ thống hóa bởi các tổ chức nghề nghiệp (điển hình là **Incoterms 2020** và **UCP 600** của Phòng Thương mại Quốc tế ICC). **Lưu ý quan trọng:** Tập quán thương mại như Incoterms **không tự động có hiệu lực bắt buộc** — chúng chỉ ràng buộc pháp lý khi các bên **dẫn chiếu rõ trong hợp đồng** (hoặc đã trở thành thói quen giao dịch giữa hai bên).
4. **Án lệ Quốc tế & Các Nguyên tắc Học thuật (*Case Law & Soft Law*):** Bộ nguyên tắc **UNIDROIT (PICC)** về Hợp đồng Thương mại Quốc tế và các phán quyết mẫu được trọng tài viên sử dụng để lấp khoảng trống pháp lý.

## 3. Nguyên lý Chung về Hợp đồng Kinh doanh Quốc tế & Các Hệ thống Pháp luật

Mọi hợp đồng kinh doanh quốc tế đều dựa trên **4 nguyên lý nền tảng**:
- **Tự do hợp đồng (*Freedom of Contract*):** Các bên được tự do lựa chọn đối tác, nội dung điều khoản, **luật áp dụng (*Governing Law*)** và cơ quan giải quyết tranh chấp (miễn không trái trật tự công cộng và quy phạm mệnh lệnh).
- **Tận tâm tuân thủ cam kết (*Pacta Sunt Servanda*):** Hợp đồng ký kết hợp pháp có giá trị như pháp luật đối với các bên.
- **Thiện chí và Trung thực (*Good Faith and Fair Dealing*):** Xuyên suốt từ đàm phán đến thực hiện và xử lý vi phạm (**CLO5**).
- **Nguyên tắc Chống gian lận & Bảo vệ bên yếu thế/trật tự công cộng.**

### So sánh 3 Hệ thống Pháp luật Chủ yếu trên Thế giới:

| Tiêu chí | Dân luật (*Civil Law*) | Thông luật (*Common Law*) | Luật Hồi giáo (*Sharia*) |
| --- | --- | --- | --- |
| **Quốc gia tiêu biểu** | Pháp, Đức, Nhật, Trung Quốc, Việt Nam | Mỹ, Anh, Úc, Singapore, Hồng Kông | Ả Rập Xê Út, Iran, một số nước Trung Đông |
| **Nguồn luật chủ yếu** | **Bộ luật thành văn** được pháp điển hóa. | **Án lệ (*Case Law / Precedents*)** do tòa án tạo ra. | Kinh Koran, Sunnah và học thuyết tôn giáo. |
| **Đặc điểm hợp đồng** | Ngắn gọn hơn vì nhiều quy định đã nằm sẵn trong Bộ luật. | **Rất dài và chi tiết** từng tình huống; chú trọng yếu tố *"Consideration"* (lợi ích trao đổi). | Cấm lãi suất cố định (*Riba*) và đầu cơ quá mức (*Gharar*). |
| **Chế tài ưu tiên khi vi phạm** | Ưu tiên buộc **thực hiện đúng hợp đồng** (*Specific Performance*). | Ưu tiên **bồi thường thiệt hại bằng tiền** (*Monetary Damages*). | Tuân thủ công bằng đạo đức và cấm trục lợi bất chính. |

> [!EXAMPLE]
> **Tình huống thực tiễn — Xung đột Giá trị Hiệu lực Nguồn luật trong Hợp đồng Xuất khẩu:**
> Một doanh nghiệp Việt Nam ký hợp đồng xuất khẩu gỗ sang Đức ghi điều khoản: *"Hợp đồng áp dụng Incoterms 2020 và chịu sự điều chỉnh của pháp luật Việt Nam"*. Vì cả Việt Nam và Đức đều là thành viên **CISG 1980** và hợp đồng không tuyên bố loại trừ CISG, theo thứ bậc nguồn luật, **CISG 1980** (Điều ước quốc tế đã nội luật hóa) sẽ tự động điều chỉnh quyền và nghĩa vụ mua bán, còn **Incoterms 2020** (Tập quán thương mại được dẫn chiếu) điều chỉnh việc giao hàng và chuyển giao rủi ro!

> [!TIP]
> Khi soạn thảo hợp đồng kinh doanh quốc tế, luôn ghi rõ cả **2 điều khoản tách biệt**: (1) **Luật điều chỉnh (*Governing Law*)** — dùng luật nước nào hoặc CISG để xét đúng sai; và (2) **Cơ quan giải quyết tranh chấp (*Dispute Resolution*)** — xử ở Tòa án hay Trọng tài nào!
> Nguồn: OpenStax *Business Law I Essentials*; UNCITRAL Legal Guides; Phạm Duy Nghĩa (2015), *Giáo trình Luật Kinh tế*.

> [!WARNING]
> **Cẩn trọng với "Bẫy Im lặng" về Incoterms:** Chỉ ghi chữ "FOB Hải Phòng" trong hợp đồng mà **không ghi rõ phiên bản năm nào** (*Incoterms 2020* hay *Incoterms 2010*) có thể dẫn tới tranh cãi diễn giải khi xảy ra sự cố — luôn ghi đầy đủ theo chuẩn ICC: **FOB Hai Phong Port, Vietnam (Incoterms 2020)**!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'ibl_i01_vid',
      moduleId: 'ibl_m01',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 1: Giới thiệu Luật WTO & Các Nguyên tắc Nền tảng',
      summary:
        'Video từ The Law Academy giải thích rõ cấu trúc pháp lý của Tổ chức Thương mại Thế giới (WTO), nguyên tắc MFN, NT và vai trò của luật thương mại quốc tế.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=wbSj1CfRHz4',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'ibl_i01_fc',
      moduleId: 'ibl_m01',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 1: Luật WTO, Nguồn luật & Hệ thống Pháp luật (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi: MFN, NT, ADA/SCM/SA, Hiệu lực nguồn luật, Pacta Sunt Servanda và Common vs Civil Law.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'ibl_fc01_1',
            front: 'Nguyên tắc Đãi ngộ Tối huệ quốc (MFN — Điều I GATT)',
            back: 'Mọi ưu đãi thương mại mà một thành viên WTO dành cho một đối tác phải được mở rộng ngay lập tức và vô điều kiện cho sản phẩm tương tự của tất cả các thành viên WTO khác (trừ ngoại lệ FTA/GSP).',
            hint: 'Most-Favoured-Nation — không phân biệt giữa các đối tác nước ngoài với nhau.',
          },
          {
            id: 'ibl_fc01_2',
            front: 'Nguyên tắc Đãi ngộ Quốc gia (NT — Điều III GATT)',
            back: 'Sau khi hàng hóa nước ngoài đã thông quan hợp pháp vào thị trường nội địa, phải được đối xử về thuế nội địa và quy định pháp lý không kém thuận lợi hơn hàng sản xuất trong nước.',
            hint: 'National Treatment — không phân biệt giữa hàng ngoại đã thông quan và hàng nội.',
          },
          {
            id: 'ibl_fc01_3',
            front: 'Ba Hiệp định Phòng vệ Thương mại WTO (ADA, SCM, SA)',
            back: 'ADA: Chống bán phá giá của doanh nghiệp; SCM: Chống trợ cấp chính phủ nước ngoài; SA: Tự vệ thương mại khi nhập khẩu tăng đột biến gây thiệt hại nghiêm trọng (áp dụng MFN).',
            hint: 'Gắn với nguyên tắc Cạnh tranh công bằng (Fair Trade — FT).',
          },
          {
            id: 'ibl_fc01_4',
            front: 'Giá trị hiệu lực của Tập quán Thương mại Quốc tế (Incoterms, UCP 600)',
            back: 'Không tự động có hiệu lực bắt buộc như đạo luật quốc gia; chỉ ràng buộc pháp lý khi các bên dẫn chiếu rõ trong hợp đồng hoặc là thói quen thương mại đã hình thành giữa hai bên.',
            hint: 'Luôn ghi rõ phiên bản năm (ví dụ: Incoterms 2020) trong hợp đồng.',
          },
          {
            id: 'ibl_fc01_5',
            front: 'Nguyên tắc Pacta Sunt Servanda',
            back: 'Hợp đồng được giao kết hợp pháp có giá trị ràng buộc như pháp luật đối với các bên; các bên phải tận tâm thực hiện đúng mọi cam kết đã thỏa thuận.',
            hint: 'Một trong 4 nguyên lý chung nền tảng của hợp đồng kinh doanh quốc tế.',
          },
          {
            id: 'ibl_fc01_6',
            front: 'Chế tài ưu tiên khi vi phạm hợp đồng: Civil Law vs Common Law',
            back: 'Civil Law ưu tiên buộc thực hiện đúng hợp đồng (Specific Performance); Common Law ưu tiên bồi thường thiệt hại bằng tiền (Monetary Damages).',
            hint: 'Khác biệt quan trọng khi chọn luật điều chỉnh hợp đồng quốc tế.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'ibl_i01_quiz',
      moduleId: 'ibl_m01',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 1: Những Vấn đề Cơ bản về Luật Kinh doanh Quốc tế (6 câu)',
      summary: 'Kiểm tra hiểu biết về nguyên tắc WTO (MFN, NT, FT), 3 hiệp định phòng vệ, thứ bậc nguồn luật và 3 hệ thống pháp luật.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'ibl_q01_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1: Cơ bản về Luật KDQT',
            content: 'Theo quy định của WTO, cơ sở pháp lý nào cho phép Việt Nam và Liên minh châu Âu (EU) giảm thuế nhập khẩu xuống 0% riêng cho nhau trong EVFTA mà không phải giảm tương tự cho các thành viên WTO khác?',
            options: [
              { id: 'a', text: 'Ngoại lệ về Khu vực Thương mại Tự do (FTA) và Liên minh Thuế quan tại Điều XXIV GATT' },
              { id: 'b', text: 'Nguyên tắc Đãi ngộ Quốc gia (NT)' },
              { id: 'c', text: 'Hiệp định Chống bán phá giá (ADA)' },
              { id: 'd', text: 'Công ước New York 1958' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Điều XXIV GATT quy định ngoại lệ quan trọng nhất của nguyên tắc MFN, cho phép các thành viên lập FTA ưu đãi riêng trong nội khối.',
          },
          {
            id: 'ibl_q01_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1: Cơ bản về Luật KDQT',
            content: 'Biện pháp phòng vệ thương mại nào của WTO được áp dụng ngay cả khi doanh nghiệp nước ngoài cạnh tranh hoàn toàn công bằng (không bán phá giá, không nhận trợ cấp), miễn là nhập khẩu tăng đột biến gây thiệt hại nghiêm trọng cho ngành nội địa?',
            options: [
              { id: 'a', text: 'Biện pháp Tự vệ Thương mại theo Hiệp định SA (Agreement on Safeguards)' },
              { id: 'b', text: 'Thuế chống bán phá giá theo Hiệp định ADA' },
              { id: 'c', text: 'Thuế chống trợ cấp theo Hiệp định SCM' },
              { id: 'd', text: 'Lệnh cấm vận chính trị' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Hiệp định SA là van an toàn khẩn cấp áp dụng trên cơ sở MFN khi nhập khẩu tăng đột biến gây Serious Injury.',
          },
          {
            id: 'ibl_q01_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1: Cơ bản về Luật KDQT',
            content: 'Một quốc gia thành viên WTO áp thuế tiêu thụ đặc biệt 20% đối với rượu nhập khẩu đã thông quan, trong khi rượu tương tự sản xuất trong nước chỉ chịu thuế tiêu thụ đặc biệt 5%. Hành vi này vi phạm nguyên tắc nào của WTO?',
            options: [
              { id: 'a', text: 'Nguyên tắc Đãi ngộ Quốc gia (National Treatment — NT, Điều III GATT)' },
              { id: 'b', text: 'Nguyên tắc Tự do hợp đồng' },
              { id: 'c', text: 'Quy tắc Incoterms 2020' },
              { id: 'd', text: 'Hiệp định GATS về dịch vụ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Áp thuế nội địa cao hơn lên hàng nhập khẩu đã thông quan so với hàng nội địa tương tự là hành vi vi phạm trực tiếp nguyên tắc NT.',
          },
          {
            id: 'ibl_q01_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1: Cơ bản về Luật KDQT',
            content: 'Phát biểu nào sau đây mô tả ĐÚNG NHẤT về giá trị hiệu lực pháp lý của Bộ quy tắc Incoterms 2020 do ICC ban hành?',
            options: [
              { id: 'a', text: 'Là tập quán thương mại quốc tế có tính tùy nghi, chỉ ràng buộc pháp lý khi các bên dẫn chiếu vào hợp đồng' },
              { id: 'b', text: 'Là điều ước quốc tế bắt buộc mọi hợp đồng xuất nhập khẩu trên thế giới tự động phải áp dụng dù không ghi trong hợp đồng' },
              { id: 'c', text: 'Là đạo luật nội địa riêng của nước Cộng hòa Pháp' },
              { id: 'd', text: 'Thay thế hoàn toàn quy định về chuyển giao quyền sở hữu hàng hóa' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Incoterms là tập quán thương mại do tổ chức phi chính phủ (ICC) hệ thống hóa; muốn có giá trị bắt buộc, các bên phải dẫn chiếu rõ trong hợp đồng.',
          },
          {
            id: 'ibl_q01_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1: Cơ bản về Luật KDQT',
            content: 'Trong Biểu cam kết WTO của quốc gia X, thuế suất trần cam kết (Bound Rate) cho mặt hàng giày da là 25%, nhưng thuế suất thực tế đang áp dụng (Applied Rate) là 15%. Nếu chính phủ X tăng thuế nhập khẩu giày da lên 22% cho tất cả thành viên WTO thì có vi phạm cam kết thuế quan WTO không?',
            options: [
              { id: 'a', text: 'Không vi phạm nghĩa vụ ràng buộc thuế quan, vì mức thuế áp dụng 22% vẫn thấp hơn mức trần cam kết 25% và áp dụng đồng đều MFN' },
              { id: 'b', text: 'Vi phạm nghiêm trọng vì WTO cấm mọi nước điều chỉnh thuế suất thực tế' },
              { id: 'c', text: 'Vi phạm nguyên tắc Đãi ngộ Quốc gia (NT)' },
              { id: 'd', text: 'Buộc phải rút khỏi WTO ngay lập tức' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Nghĩa vụ ràng buộc thuế quan WTO cấm nâng thuế thực tế vượt quá mức trần (Bound Rate 25%); trong biên độ dưới mức trần (gọi là Water in the Tariff), nước thành viên được điều chỉnh hợp pháp trên cơ sở MFN.',
          },
          {
            id: 'ibl_q01_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1: Cơ bản về Luật KDQT',
            content: 'Khi ký hợp đồng phân phối với đối tác tại Mỹ (thuộc hệ thống Common Law), chuyên viên pháp chế Việt Nam cần đặc biệt lưu ý điều gì khác với khi ký hợp đồng tại Việt Nam (Civil Law)?',
            options: [
              { id: 'a', text: 'Soạn thảo mọi điều khoản quyền, nghĩa vụ, định nghĩa thuật ngữ và miễn trách thật chi tiết, đầy đủ trong văn bản hợp đồng vì tòa án Common Law xét theo đúng câu chữ thỏa thuận và án lệ' },
              { id: 'b', text: 'Viết hợp đồng càng ngắn càng tốt (chỉ 1 trang) vì Bộ luật Dân sự Mỹ sẽ tự điền hết phần thiếu' },
              { id: 'c', text: 'Không cần thỏa thuận điều khoản giải quyết tranh chấp' },
              { id: 'd', text: 'Cấm đưa điều khoản bồi thường thiệt hại bằng tiền vào hợp đồng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Hợp đồng trong hệ thống Common Law phải cực kỳ chi tiết và kín kẽ vì không có bộ luật thành văn mặc định bao phủ toàn bộ như Civil Law.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 2: HỢP ĐỒNG MUA BÁN HÀNG HÓA QUỐC TẾ (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'ibl_i02_art1',
      moduleId: 'ibl_m02',
      itemType: 'ARTICLE',
      title: 'Bài 2.1: Tổng quan Hợp đồng Mua bán Hàng hóa QT, Công ước Viên CISG 1980 & Chuyển giao Sở hữu – Rủi ro',
      summary:
        'Khái niệm & đặc điểm hợp đồng mua bán hàng hóa quốc tế, phạm vi áp dụng & loại trừ của CISG 1980, khía cạnh pháp lý các điều khoản chính và phân biệt chuyển giao quyền sở hữu vs chuyển giao rủi ro.',
      contentText: `## 1. Khái niệm, Đặc điểm & Luật Điều chỉnh (Công ước Viên CISG 1980)

**Hợp đồng Mua bán Hàng hóa Quốc tế (*International Sale of Goods Contract*)** là sự thỏa thuận giữa bên bán và bên mua có **trụ sở thương mại đặt tại các quốc gia khác nhau** (tiêu chí cốt lõi theo Điều 1 Công ước Viên 1980 — **không phụ thuộc vào quốc tịch của các bên**!), theo đó bên bán có nghĩa vụ giao hàng, chuyển giao chứng từ và quyền sở hữu hàng hóa, còn bên mua có nghĩa vụ thanh toán và nhận hàng.

**Công ước Liên Hợp Quốc về Hợp đồng Mua bán Hàng hóa Quốc tế năm 1980 (CISG 1980)** — đã có gần 100 quốc gia thành viên (bao gồm Việt Nam từ 01/01/2017, Mỹ, Trung Quốc, Đức, Nhật Bản, Hàn Quốc, Pháp, Singapore...) — là đạo luật thống nhất quan trọng nhất toàn cầu:
- **Trường hợp áp dụng CISG (Điều 1):** (1) Cả hai bên có trụ sở thương mại tại các quốc gia thành viên CISG (Điều 1.1.a); hoặc (2) Quy phạm tư pháp quốc tế dẫn chiếu đến luật của một quốc gia thành viên CISG (Điều 1.1.b). Tuy nhiên, theo **Điều 6**, các bên hoàn toàn có quyền thỏa thuận **loại trừ** việc áp dụng CISG (*Opt-out*).
- **Các giao dịch KHÔNG thuộc phạm vi CISG (Điều 2 & 3):** Mua bán hàng tiêu dùng cá nhân/gia đình, bán đấu giá, chứng khoán/tiền tệ, tàu thủy/máy bay, điện năng và hợp đồng mà phần nghĩa vụ chủ yếu là cung cấp lao động/dịch vụ.
- **Vấn đề CISG KHÔNG điều chỉnh (Điều 4):** Tính hiệu lực của hợp đồng (năng lực chủ thể, lừa dối) và **thời điểm chuyển giao quyền sở hữu hàng hóa** — những vấn đề này vẫn do luật quốc gia điều chỉnh!

## 2. Khía cạnh Pháp lý của Giao kết & Các Điều khoản Thường gặp

Theo CISG 1980 (Phần II), hợp đồng hình thành qua **Chào hàng (*Offer* — Điều 14)** (phải đủ rõ ràng về tên hàng, số lượng, giá cả hoặc cách xác định giá) và **Chấp nhận chào hàng (*Acceptance* — Điều 18)**.
- **Nguyên tắc "Hình ảnh phản chiếu" (*Mirror Image Rule* — Điều 19):** Nếu bên nhận chào hàng trả lời chấp nhận nhưng sửa đổi các yếu tố cơ bản (giá, thanh toán, chất lượng, số lượng, thời gian/địa điểm giao hàng, phạm vi trách nhiệm, giải quyết tranh chấp), thì đó **không phải là chấp nhận** mà là một **Chào hàng mới (*Counter-offer*)** từ chối chào hàng ban đầu!
- **Hình thức hợp đồng (Điều 11 & Bảo lưu Điều 96 của Việt Nam):** CISG cho phép hợp đồng bằng lời nói, nhưng **Việt Nam đã tuyên bố bảo lưu Điều 96** — nghĩa là mọi hợp đồng mua bán hàng hóa quốc tế có doanh nghiệp Việt Nam tham gia **bắt buộc phải lập bằng văn bản** (bao gồm điện báo, telex, fax, thông điệp dữ liệu/email).

## 3. Phân biệt Chuyển giao Quyền Sở hữu vs Chuyển giao Rủi ro (Incoterms 2020)

Đây là điểm pháp lý cực kỳ quan trọng mà sinh viên và doanh nghiệp hay nhầm lẫn:
- **Chuyển giao Quyền Sở hữu (*Transfer of Title/Ownership*):** Không do CISG hay Incoterms quy định, mà do **thỏa thuận hợp đồng** (ví dụ: điều khoản *Retention of Title* — người bán giữ quyền sở hữu cho đến khi nhận đủ 100% tiền hàng) hoặc theo luật quốc gia (như Điều 62 Luật Thương mại VN 2005: chuyển khi chuyển giao hàng hóa nếu không có thỏa thuận khác).
- **Chuyển giao Rủi ro (*Passing of Risk*):** Do **Incoterms 2020** (nếu dẫn chiếu) hoặc Chương IV CISG quy định — xác định bên nào phải chịu tổn thất nếu hàng bị mất mát/hư hỏng ngẫu nhiên mà không do lỗi của bên nào (ví dụ: bão đánh chìm tàu). **Rủi ro có thể chuyển sang người mua TRƯỚC khi người mua nhận được quyền sở hữu hàng hóa!**

| Nhóm Incoterms 2020 | Điều kiện tiêu biểu | Điểm Chuyển giao Rủi ro (từ Người bán → Người mua) | Phương thức Vận tải |
| --- | --- | --- | --- |
| **Nhóm E** | **EXW** | Tại xưởng/kho của người bán (người mua tự bốc hàng và làm thủ tục xuất khẩu). | Mọi phương thức |
| **Nhóm F** | **FCA, FAS, FOB** | Giao cho người chuyên chở (FCA) hoặc khi hàng **xếp lên tàu tại cảng đi** (FOB). | FCA (Mọi PT); FAS/FOB (Đường biển) |
| **Nhóm C** | **CPT, CIP, CFR, CIF** | Tại nơi giao cho người chuyên chở đầu tiên (CPT/CIP) hoặc **xếp lên tàu tại cảng đi** (CFR/CIF) — *dù người bán trả cước tới đích!* | CPT/CIP (Mọi PT); CFR/CIF (Đường biển) |
| **Nhóm D** | **DAP, DPU, DDP** | Tại địa điểm đến đã thỏa thuận ở nước nhập khẩu (riêng DPU giao đã dỡ hàng; DDP đã nộp thuế nhập khẩu). | Mọi phương thức |

> [!EXAMPLE]
> **Tình huống thực tiễn — Bảo lưu Hình thức Văn bản (Điều 96 CISG) của Việt Nam:**
> Một doanh nghiệp Việt Nam và một công ty tại Đức (cả hai đều là thành viên CISG) trao đổi qua điện thoại thỏa thuận mua bán 50 tấn hạt tiêu nhưng chưa ký hợp đồng văn bản hay xác nhận email. Khi giá tiêu tăng mạnh, bên bán từ chối giao hàng. Do **Việt Nam đã bảo lưu Điều 96 CISG**, hợp đồng bằng lời nói không phát sinh hiệu lực ràng buộc đối với bên Việt Nam — vì vậy luôn xác nhận mọi giao kết bằng văn bản/email chính thức!

> [!TIP]
> Nhớ quy tắc phân định 3 bộ quy tắc song hành trong Hợp đồng Mua bán Hàng hóa Quốc tế: **CISG 1980** điều chỉnh *Giao kết, Nghĩa vụ & Chế tài vi phạm*; **Incoterms 2020** điều chỉnh *Giao hàng, Chi phí & Chuyển giao rủi ro*; **Luật Quốc gia / Thỏa thuận riêng** điều chỉnh *Hiệu lực hợp đồng & Chuyển giao quyền sở hữu*!
> Nguồn: UNCITRAL (CISG 1980); ICC Incoterms 2020; Phạm Duy Nghĩa (2015), *Giáo trình Luật Kinh tế*.

> [!WARNING]
> **Không dùng FOB / CIF cho hàng đóng Container:** ICC khuyến cáo mạnh mẽ trong Incoterms 2020 rằng với hàng đóng container giao tại bãi CY/ICD trước khi tàu cập cảng, doanh nghiệp nên dùng **FCA / CIP** thay vì **FOB / CIF** — vì nếu container bị cháy nổ tại bãi cảng trước khi cẩu lên tàu, người bán theo FOB sẽ gánh toàn bộ rủi ro dù đã giao hàng cho hãng tàu!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'ibl_i02_art2',
      moduleId: 'ibl_m02',
      itemType: 'ARTICLE',
      title: 'Bài 2.2: Nghĩa vụ, Trách nhiệm do Vi phạm & Miễn trách trong Hợp đồng Mua bán Hàng hóa QT (CISG 1980)',
      summary:
        'Hệ thống nghĩa vụ của bên bán và bên mua theo CISG 1980, khái niệm Vi phạm Cơ bản (Điều 25), các chế tài xử lý vi phạm (buộc thực hiện, hủy hợp đồng, bồi thường thiệt hại) và căn cứ Miễn trách (Điều 79).',
      contentText: `## 1. Nghĩa vụ Cốt lõi của Bên bán và Bên mua theo CISG 1980

### A. Nghĩa vụ của Bên bán (Điều 30–44 CISG)
1. **Giao hàng đúng thời gian, địa điểm và chuyển giao chứng từ** liên quan đến hàng hóa (vận đơn, hóa đơn thương mại, C/O, chứng thư giám định).
2. **Đảm bảo tính phù hợp của hàng hóa (*Conformity of Goods* — Điều 35):** Hàng hóa phải đúng số lượng, chất lượng, mô tả, bao gói theo hợp đồng; phù hợp với mục đích sử dụng thông thường và mục đích cụ thể đã được thông báo cho bên bán.
3. **Đảm bảo hàng hóa không vướng quyền hoặc khiếu nại của bên thứ ba** (bao gồm quyền sở hữu trí tuệ — Điều 41–42).

### B. Nghĩa vụ của Bên mua (Điều 53–60 CISG)
1. **Thanh toán tiền hàng** đúng số tiền, đồng tiền, phương thức và thời hạn đã thỏa thuận (Điều 54).
2. **Tiếp nhận hàng hóa** (*Taking Delivery* — Điều 60) và thực hiện các hành vi cần thiết để bên bán có thể giao hàng.
3. **Kiểm tra hàng hóa và Thông báo sự không phù hợp trong thời hạn hợp lý (Điều 38–39):** Nếu bên mua không kiểm tra và thông báo lỗi cho bên bán trong thời hạn hợp lý kể từ khi phát hiện (và **tối đa không quá 2 năm** kể từ ngày thực tế giao hàng), bên mua sẽ **mất quyền khiếu nại** về sự không phù hợp đó!

## 2. Vi phạm Cơ bản (*Fundamental Breach*) & Hệ thống Chế tài theo CISG 1980

Điểm nhân văn và thực tế nhất của CISG là nguyên tắc **ưu tiên duy trì hợp đồng (*Favor Contractus*)** vì chi phí vận chuyển ngược hàng hóa xuyên đại dương cực kỳ tốn kém. Do đó, một bên chỉ được quyền tuyên bố **Hủy hợp đồng (*Avoidance of Contract*)** trong hai trường hợp:
1. Bên kia phạm **Vi phạm Cơ bản (*Fundamental Breach* — Điều 25):** Sự vi phạm gây ra thiệt hại nghiêm trọng đến mức **tước đi đáng kể điều mà bên bị vi phạm có quyền kỳ vọng từ hợp đồng** (và bên vi phạm đã có thể lường trước hậu quả đó).
2. Hoặc sau khi bên bị vi phạm gia hạn thêm một thời hạn hợp lý (*Nachfrist* — Điều 47/63) mà bên kia vẫn không giao hàng hoặc không thanh toán.

### Bốn Chế tài Chính theo CISG 1980:
- **Buộc thực hiện đúng hợp đồng (*Specific Performance*):** Yêu cầu giao hàng thay thế (nếu vi phạm cơ bản) hoặc sửa chữa khuyết tật.
- **Giảm giá (*Price Reduction* — Điều 50):** Nếu hàng không đạt chất lượng nhưng vẫn bán được, bên mua được giảm giá tương ứng tỷ lệ giá trị giảm sút (ngay cả khi bên bán được miễn trách!).
- **Hủy hợp đồng (*Avoidance*):** Chấm dứt nghĩa vụ tương lai và hoàn trả hàng/tiền đã nhận.
- **Bồi thường thiệt hại (*Damages* — Điều 74–77):** Gồm tổn thất thực tế và **lợi nhuận bị bỏ lỡ** (*Loss of Profit*), nhưng **không được vượt quá mức thiệt hại mà bên vi phạm đã dự liệu hoặc buộc phải dự liệu** lúc ký hợp đồng (*Foreseeability Rule*). Đồng thời, bên bị vi phạm có **nghĩa vụ hạn chế tổn thất (*Mitigation of Loss* — Điều 77)** — nếu để mặc hàng hỏng nặng thêm mà không cứu chữa, phần thiệt hại tăng thêm sẽ bị trừ khỏi tiền bồi thường!

## 3. Miễn trách (*Exemption from Liability*) — Điều 79 CISG 1980

Theo **Điều 79 CISG**, một bên không phải chịu trách nhiệm bồi thường thiệt hại nếu chứng minh đủ **4 điều kiện tích lũy**:
1. Việc không thực hiện nghĩa vụ là do một **trở ngại nằm ngoài tầm kiểm soát** (*Impediment beyond control* — ví dụ: chiến tranh, phong tỏa cảng, bão lớn, lệnh cấm xuất khẩu đột ngột của chính phủ).
2. Không thể kỳ vọng một cách hợp lý rằng bên đó đã tính đến trở ngại này tại thời điểm ký kết hợp đồng.
3. Không thể tránh hoặc khắc phục được trở ngại hay hậu quả của nó.
4. **Thông báo kịp thời** cho bên kia về trở ngại và ảnh hưởng của nó trong thời hạn hợp lý (Điều 79.4).

> [!EXAMPLE]
> **Tình huống thực tiễn — Phân biệt Bất khả kháng (*Force Majeure* — Điều 79) với Khó khăn Kinh tế (*Hardship*):**
> Một công ty xuất khẩu cà phê ký hợp đồng giá cố định 2.500 USD/tấn; đến ngày giao hàng giá cà phê thế giới tăng vọt lên 3.600 USD/tấn khiến bên bán bị lỗ nặng. Theo án lệ CISG 1980, **biến động giá thị trường thông thường KHÔNG phải là sự kiện Bất khả kháng theo Điều 79** — bên bán vẫn phải giao hàng hoặc bồi thường thiệt hại! Muốn có quyền đàm phán lại giá khi thị trường biến động cực đoan, các bên phải tự đưa **Điều khoản Hoàn cảnh thay đổi cơ bản (*Hardship Clause*)** vào hợp đồng ngay từ đầu.

> [!TIP]
> Nhớ quy tắc **2 Điều khoản vàng bảo vệ quyền khiếu nại theo CISG**: (1) Người mua phải **kiểm tra hàng ngay và gửi thông báo lỗi bằng văn bản** càng sớm càng tốt (Điều 38–39); (2) Khi đối phương vi phạm, người bị hại vẫn phải **chủ động bán giải cứu hoặc bảo quản hàng** để chứng minh đã thực hiện nghĩa vụ hạn chế tổn thất (Điều 77)!
> Nguồn: UNCITRAL Digest of Case Law on the CISG (Articles 25, 39, 74, 77, 79); Phạm Duy Nghĩa (2015).

> [!WARNING]
> **Lưu ý về Giới hạn Miễn trách Điều 79 CISG:** Khi được miễn trách theo Điều 79, bên gặp sự cố bất khả kháng chỉ được miễn **nghĩa vụ bồi thường thiệt hại**, chứ **KHÔNG tước mất quyền hủy hợp đồng hoặc quyền yêu cầu giảm giá** của bên còn lại!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'ibl_i02_vid',
      moduleId: 'ibl_m02',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 2: Công ước Viên CISG 1980 — Phạm vi & Giao kết Hợp đồng Mua bán Hàng hóa QT',
      summary:
        'Video giảng dạy từ OpenTuition (ACCA Law) phân tích rõ phạm vi áp dụng, các giao dịch loại trừ, quy tắc chào hàng – chấp nhận chào hàng và nghĩa vụ các bên theo Công ước Viên CISG 1980.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=TNJvXqKPZOk',
      config: {},
      estimatedMinutes: 12,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'ibl_i02_fc',
      moduleId: 'ibl_m02',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 2: CISG 1980, Incoterms 2020 & Miễn trách (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm pháp lý cốt lõi: Tiêu chí áp dụng CISG, Bảo lưu Điều 96, Mirror Image Rule, Vi phạm cơ bản, Mitigation of Loss và Điều 79 CISG.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'ibl_fc02_1',
            front: 'Tiêu chí xác định tính quốc tế của hợp đồng theo CISG 1980 (Điều 1)',
            back: 'Các bên có trụ sở thương mại (Place of Business) đặt tại các quốc gia khác nhau — KHÔNG xét theo quốc tịch của các bên.',
            hint: 'Các bên có thể thỏa thuận loại trừ CISG theo Điều 6 (Opt-out).',
          },
          {
            id: 'ibl_fc02_2',
            front: 'Bảo lưu Điều 96 CISG của Việt Nam',
            back: 'Mọi hợp đồng mua bán hàng hóa quốc tế có thương nhân Việt Nam tham gia bắt buộc phải lập bằng văn bản (kể cả thông điệp dữ liệu/email), không chấp nhận hợp đồng miệng.',
            hint: 'Khác với nguyên tắc tự do hình thức tại Điều 11 CISG.',
          },
          {
            id: 'ibl_fc02_3',
            front: 'Quy tắc Hình ảnh Phản chiếu (Mirror Image Rule — Điều 19 CISG)',
            back: 'Trả lời chấp nhận chào hàng nhưng sửa đổi các điều khoản cơ bản (giá, số lượng, chất lượng, giao hàng, tranh chấp) được coi là lời từ chối và cấu thành một Chào hàng mới (Counter-offer).',
            hint: 'Chấp nhận phải khớp nội dung cốt lõi với chào hàng ban đầu.',
          },
          {
            id: 'ibl_fc02_4',
            front: 'Vi phạm Cơ bản (Fundamental Breach — Điều 25 CISG)',
            back: 'Sự vi phạm gây thiệt hại nghiêm trọng làm tước đi đáng kể điều mà bên bị vi phạm có quyền kỳ vọng từ hợp đồng — là điều kiện cốt lõi để tuyên bố Hủy hợp đồng.',
            hint: 'CISG ưu tiên duy trì hợp đồng (Favor Contractus) thay vì hủy tùy tiện.',
          },
          {
            id: 'ibl_fc02_5',
            front: 'Nghĩa vụ Hạn chế Tổn thất (Mitigation of Loss — Điều 77 CISG)',
            back: 'Bên bị vi phạm phải áp dụng các biện pháp hợp lý để hạn chế tổn thất phát sinh; nếu không làm, phần thiệt hại có thể tránh được sẽ bị khấu trừ khỏi tiền bồi thường.',
            hint: 'Không được khoanh tay để hàng hóa tiếp tục hư hỏng thêm.',
          },
          {
            id: 'ibl_fc02_6',
            front: 'Miễn trách theo Điều 79 CISG vs Hardship (Khó khăn kinh tế)',
            back: 'Điều 79 miễn bồi thường thiệt hại khi có trở ngại ngoài tầm kiểm soát, không thể lường trước/khắc phục; biến động giá thị trường thông thường KHÔNG được miễn trách theo Điều 79.',
            hint: 'Muốn đàm phán lại khi giá biến động mạnh cần ghi riêng Hardship Clause.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'ibl_i02_quiz',
      moduleId: 'ibl_m02',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 2: Hợp đồng Mua bán Hàng hóa Quốc tế (6 câu)',
      summary: 'Kiểm tra khả năng vận dụng CISG 1980, Incoterms 2020, quy tắc giao kết, chế tài vi phạm và miễn trách Điều 79.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'ibl_q02_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2: Hợp đồng Mua bán Hàng hóa QT',
            content: 'Vấn đề pháp lý nào sau đây KHÔNG thuộc phạm vi điều chỉnh của Công ước Viên CISG 1980 (theo Điều 4 CISG)?',
            options: [
              { id: 'a', text: 'Thời điểm chuyển giao quyền sở hữu hàng hóa và tính hiệu lực của hợp đồng' },
              { id: 'b', text: 'Quy tắc chào hàng và chấp nhận chào hàng' },
              { id: 'c', text: 'Nghĩa vụ giao hàng và thanh toán của các bên' },
              { id: 'd', text: 'Chế tài bồi thường thiệt hại và miễn trách do bất khả kháng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Điều 4 CISG quy định rõ CISG không điều chỉnh tính hiệu lực của hợp đồng và hậu quả của hợp đồng đối với quyền sở hữu hàng hóa.',
          },
          {
            id: 'ibl_q02_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2: Hợp đồng Mua bán Hàng hóa QT',
            content: 'Theo Điều 39 Công ước Viên CISG 1980, thời hạn tối đa kể từ ngày hàng hóa được giao thực tế để người mua thông báo sự không phù hợp của hàng hóa (nếu hợp đồng không có bảo hành dài hơn) là bao lâu?',
            options: [
              { id: 'a', text: '2 năm' },
              { id: 'b', text: '10 năm' },
              { id: 'c', text: '7 ngày' },
              { id: 'd', text: 'Không có giới hạn thời gian' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Điều 39.2 CISG ấn định thời hạn cắt đứt tối đa là 2 năm kể từ ngày giao hàng thực tế để khiếu nại hàng không phù hợp.',
          },
          {
            id: 'ibl_q02_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2: Hợp đồng Mua bán Hàng hóa QT',
            content: 'Công ty A (Việt Nam) gửi chào hàng bán 100 tấn gạo giá 600 USD/tấn FOB TP.HCM. Công ty B (Singapore) trả lời: "Chúng tôi đồng ý mua 100 tấn gạo nhưng đề nghị thanh toán trả chậm 90 ngày và giải quyết tranh chấp tại trọng tài SIAC". Theo Điều 19 CISG 1980, phản hồi của B có giá trị pháp lý là gì?',
            options: [
              { id: 'a', text: 'Là một Chào hàng mới (Counter-offer) làm chấm dứt chào hàng ban đầu của A vì đã thay đổi điều khoản cơ bản về thanh toán và giải quyết tranh chấp' },
              { id: 'b', text: 'Là chấp nhận chào hàng vô điều kiện khiến hợp đồng tự động có hiệu lực ngay' },
              { id: 'c', text: 'Là hành vi vi phạm cơ bản hợp đồng' },
              { id: 'd', text: 'Là thông báo bất khả kháng theo Điều 79' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Theo Điều 19.3 CISG, sửa đổi điều khoản thanh toán và giải quyết tranh chấp là sửa đổi cơ bản, tạo thành Counter-offer.',
          },
          {
            id: 'ibl_q02_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2: Hợp đồng Mua bán Hàng hóa QT',
            content: 'Vì sao Phòng Thương mại Quốc tế (ICC) khuyến nghị doanh nghiệp xuất khẩu hàng đóng Container nên sử dụng điều kiện FCA hoặc CIP (Incoterms 2020) thay vì FOB hoặc CIF?',
            options: [
              { id: 'a', text: 'Vì hàng container được giao cho hãng tàu tại bãi CY/ICD trước khi tàu cập cảng; nếu dùng FOB/CIF, người bán phải gánh rủi ro trong thời gian hàng nằm chờ tại bãi cảng dù đã mất quyền kiểm soát' },
              { id: 'b', text: 'Vì FOB và CIF đã bị xóa bỏ hoàn toàn khỏi Incoterms 2020' },
              { id: 'c', text: 'Vì FCA giúp người bán được miễn 100% thuế thu nhập doanh nghiệp' },
              { id: 'd', text: 'Vì CIP chỉ áp dụng cho vận tải đường bộ nội địa' },
            ],
            correctOptionIds: ['a'],
            explanation: 'FOB/CIF chuyển rủi ro khi hàng lên tàu; với hàng container giao tại bãi CY, FCA/CIP chuyển rủi ro chính xác ngay tại thời điểm giao cho người chuyên chở.',
          },
          {
            id: 'ibl_q02_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2: Hợp đồng Mua bán Hàng hóa QT',
            content: 'Bên bán ký hợp đồng xuất khẩu 200 tấn tiêu giá cố định 4.000 USD/tấn (áp dụng CISG 1980, không có Hardship Clause). Trước ngày giao hàng 1 tháng, giá tiêu thị trường tăng lên 5.200 USD/tấn. Bên bán viện dẫn Điều 79 CISG (Miễn trách) để từ chối giao hàng. Yêu cầu của bên bán có được chấp nhận không?',
            options: [
              { id: 'a', text: 'Không — biến động giá thị trường là rủi ro thương mại có thể lường trước, không đáp ứng điều kiện bất khả kháng ngoài tầm kiểm soát theo Điều 79 CISG' },
              { id: 'b', text: 'Có — chỉ cần giá tăng trên 10% là tự động được miễn trách theo Điều 79' },
              { id: 'c', text: 'Có — bên bán được tự ý tăng giá hợp đồng lên 5.200 USD/tấn' },
              { id: 'd', text: 'Hợp đồng tự động vô hiệu hoàn toàn' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Án lệ CISG khẳng định tăng giá thị trường thông thường không cấu thành trở ngại miễn trách theo Điều 79; bên bán vẫn phải thực hiện hợp đồng hoặc bồi thường.',
          },
          {
            id: 'ibl_q02_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2: Hợp đồng Mua bán Hàng hóa QT',
            content: 'Công ty nhập khẩu nhận lô trái cây tươi bị chậm giao 3 ngày khiến chất lượng giảm nhẹ nhưng vẫn có thể tiêu thụ ngay với giá giảm 20%. Tuy nhiên, công ty nhập khẩu bỏ mặc container ngoài trời nắng thêm 5 ngày đến khi thối hỏng 100% rồi kiện đòi bồi thường toàn bộ giá trị lô hàng. Theo Điều 77 CISG, hội đồng trọng tài sẽ xử lý thế nào?',
            options: [
              { id: 'a', text: 'Khấu trừ phần thiệt hại tăng thêm do người mua không thực hiện nghĩa vụ hạn chế tổn thất (Mitigation of Loss) khỏi số tiền bồi thường' },
              { id: 'b', text: 'Buộc người bán bồi thường 200% giá trị lô hàng' },
              { id: 'c', text: 'Tuyên bố người mua không có bất kỳ nghĩa vụ bảo quản hàng hóa nào' },
              { id: 'd', text: 'Phạt người bán tù giam' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Theo Điều 77 CISG, bên bị vi phạm có nghĩa vụ hợp lý để hạn chế tổn thất; phần tổn thất tăng thêm do bỏ mặc hàng sẽ không được bồi thường.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 3: HỢP ĐỒNG CUNG ỨNG DỊCH VỤ QUỐC TẾ (5 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'ibl_i03_art1',
      moduleId: 'ibl_m03',
      itemType: 'ARTICLE',
      title: 'Bài 3.1: Tổng quan Dịch vụ Quốc tế, 4 Phương thức GATS & Lưu ý Pháp lý Hợp đồng Dịch vụ QT',
      summary:
        'Đặc điểm pháp lý của dịch vụ quốc tế, 4 phương thức cung ứng dịch vụ theo Hiệp định GATS (WTO) và những lưu ý sống còn khi giao kết, thực hiện và xử lý vi phạm hợp đồng cung ứng dịch vụ quốc tế.',
      contentText: `## 1. Tổng quan Dịch vụ Quốc tế & 4 Phương thức Cung ứng theo Hiệp định GATS (WTO)

Khác với hàng hóa hữu hình có thể cầm nắm và thông quan tại cửa khẩu hải quan, **Dịch vụ (*Services*)** mang tính vô hình, không thể lưu kho và thường diễn ra đồng thời giữa cung ứng và tiêu dùng. Vì vậy, **Hiệp định Chung về Thương mại Dịch vụ (GATS)** của WTO phân loại mọi giao dịch dịch vụ xuyên biên giới thành **4 Phương thức Cung ứng (*4 Modes of Supply*)**:

| Phương thức GATS | Tên gọi & Cơ chế pháp lý | Ví dụ thực tiễn Việt Nam & Quốc tế |
| --- | --- | --- |
| **Mode 1 — Cung ứng qua biên giới** (*Cross-Border Supply*) | Chỉ có **dịch vụ** di chuyển qua biên giới (qua Internet, viễn thông, vận tải); nhà cung cấp và người dùng ở hai nước khác nhau. | FPT Software gia công phần mềm cho khách hàng Nhật/Mỹ; dịch vụ tư vấn pháp lý/thiết kế online; vận tải biển quốc tế. |
| **Mode 2 — Tiêu dùng ở nước ngoài** (*Consumption Abroad*) | **Người tiêu dùng** di chuyển sang lãnh thổ nước cung cấp dịch vụ để sử dụng. | Du khách châu Âu sang Việt Nam du lịch; sinh viên Việt Nam sang Úc/Mỹ du học; bệnh nhân sang Singapore khám chữa bệnh. |
| **Mode 3 — Hiện diện thương mại** (*Commercial Presence*) | **Nhà cung cấp dịch vụ** thành lập công ty con, chi nhánh, liên doanh tại nước tiêu dùng (gắn chặt với đầu tư FDI). | Ngân hàng Shinhan (Hàn Quốc) mở chi nhánh tại Việt Nam; chuỗi khách sạn Marriott mở cơ sở tại Đà Nẵng/Phú Quốc. |
| **Mode 4 — Hiện diện thể nhân** (*Presence of Natural Persons*) | **Cá nhân chuyên gia/nhân sự** di chuyển tạm thời sang nước khác để cung cấp dịch vụ. | Chuyên gia kỹ thuật Đức sang Việt Nam lắp đặt dây chuyền nhà máy 3 tháng; kiến trúc sư Nhật sang tư vấn dự án. |

## 2. Lưu ý Pháp lý Cốt lõi trong Hợp đồng Cung ứng Dịch vụ Quốc tế

Do không có công ước thống nhất phổ quát như CISG 1980 (CISG loại trừ hợp đồng dịch vụ tại Điều 3.2), **Hợp đồng Cung ứng Dịch vụ Quốc tế** tiềm ẩn rất nhiều rủi ro pháp lý nếu soạn thảo sơ sài:

### A. Giai đoạn Giao kết Hợp đồng
- **Xác định rõ Phạm vi Công việc (*Scope of Work — SOW*) & Tiêu chuẩn Nghiệm thu (*Service Level Agreement — SLA*):** Dịch vụ vô hình rất dễ tranh cãi về "thế nào là hoàn thành đạt chuẩn". Hợp đồng phải định lượng hóa rõ sản phẩm bàn giao (*Deliverables*), thời gian phản hồi (*Uptime 99,9%*), mốc tiến độ (*Milestones*) và cơ chế phê duyệt.
- **Điều kiện Tiếp cận Thị trường & Giấy phép Hành nghề:** Nhiều dịch vụ (tài chính, y tế, pháp lý, giáo dục, logistics) thuộc ngành nghề kinh doanh có điều kiện theo Biểu cam kết GATS của từng nước — ký hợp đồng khi chưa đủ giấy phép có thể bị tuyên vô hiệu.
- **Quyền Sở hữu Trí tuệ (*IP Ownership*) & Bảo mật (*NDA*):** Với hợp đồng phần mềm, thiết kế, tư vấn, phải quy định rõ ai sở hữu mã nguồn/bản quyền phát sinh sau khi thanh toán và nghĩa vụ bảo mật dữ liệu (tuân thủ **GDPR** nếu xử lý dữ liệu cư dân EU).

### B. Giai đoạn Thực hiện & Trách nhiệm khi Vi phạm Hợp đồng
- **Phân biệt Nghĩa vụ Kết quả (*Obligation of Result*) vs Nghĩa vụ Nỗ lực Tối đa (*Obligation of Best Efforts*):** Hợp đồng vận tải hay lập trình phần mềm thường gắn *nghĩa vụ kết quả* (giao đúng hàng/đúng tính năng); hợp đồng tư vấn luật, kiểm toán hay khám chữa bệnh thường gắn *nghĩa vụ nỗ lực chuyên môn theo chuẩn nghề nghiệp*.
- **Giới hạn Trách nhiệm Bồi thường (*Limitation of Liability*) & Thuế Nhà thầu (*Withholding Tax*):** Doanh nghiệp cung cấp dịch vụ quốc tế thường đàm phán mức trần bồi thường (ví dụ: không vượt quá 100% tổng phí dịch vụ của 12 tháng gần nhất) và làm rõ bên nào chịu **Thuế Nhà thầu nước ngoài (FCT)** tại nước sử dụng dịch vụ (chênh lệch 5–10% giá trị hợp đồng!).

> [!EXAMPLE]
> **Tình huống thực tiễn — Bài học Thuế Nhà thầu & Quyền Sở hữu Mã nguồn của Công ty Công nghệ Việt Nam:**
> Một công ty phần mềm Việt Nam ký hợp đồng phát triển ứng dụng trị giá 200.000 USD cho đối tác nước ngoài (**GATS Mode 1**) nhưng ghi giá chung chung mà không ghi *"Giá đã bao gồm hay chưa bao gồm Thuế nhà thầu (Net of Withholding Tax)"*. Khi thanh toán, đối tác khấu trừ 10% thuế nhà thầu (20.000 USD) theo luật sở tại, làm bốc hơi gần hết biên lợi nhuận dự án!

> [!TIP]
> Trong mọi hợp đồng cung ứng dịch vụ quốc tế (nhất là phần mềm, marketing, tư vấn), luôn kiểm tra **Bộ 4 Điều khoản Sống còn**: (1) **SOW & SLA định lượng**, (2) **IP Ownership & NDA**, (3) **Tax Gross-up / Withholding Tax**, và (4) **Limitation of Liability**!
> Nguồn: World Trade Organization (GATS Text & Modes of Supply); OpenStax *Business Law I Essentials*.

> [!WARNING]
> **Không nhầm lẫn giữa CISG và GATS:** Công ước Viên **CISG 1980** KHÔNG áp dụng cho hợp đồng cung ứng dịch vụ thuần túy (và hợp đồng hỗn hợp mà phần dịch vụ chiếm tỷ trọng chủ yếu) — vì vậy hợp đồng dịch vụ quốc tế **bắt buộc phải chọn rõ Luật điều chỉnh quốc gia (*Governing Law*)** ngay trong hợp đồng!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'ibl_i03_art2',
      moduleId: 'ibl_m03',
      itemType: 'ARTICLE',
      title: 'Bài 3.2: Hợp đồng Vận tải Quốc tế (Đường biển – Vận đơn B/L) & Hợp đồng Bảo hiểm Hàng hải Quốc tế',
      summary:
        'Khung pháp lý hợp đồng vận tải biển quốc tế (Hague-Visby, Hamburg, Rotterdam), 3 chức năng pháp lý của Vận đơn đường biển (B/L), nguyên tắc bảo hiểm hàng hải và các điều kiện bảo hiểm ICC (A, B, C).',
      contentText: `## 1. Hợp đồng Vận tải Quốc tế & Quy chế Pháp lý của Vận đơn Đường biển (*Bill of Lading — B/L*)

Vận tải biển đảm nhận hơn 80% khối lượng thương mại hàng hóa toàn cầu. **Hợp đồng vận tải hàng hóa bằng đường biển** chia thành 2 loại chính: (1) *Hợp đồng thuê tàu chợ (Liner Charter)* — chứng từ cốt lõi là **Vận đơn đường biển (*Bill of Lading — B/L*)**; và (2) *Hợp đồng thuê tàu chuyến (Voyage Charter)* — dùng cho hàng rời số lượng lớn (gạo, than, xi măng).

### Ba Chức năng Pháp lý Cốt lõi của Vận đơn Đường biển (*B/L*):
1. **Biên lai nhận hàng (*Receipt of Goods*):** Xác nhận người chuyên chở đã nhận đúng số lượng và tình trạng bên ngoài của hàng hóa (phân biệt *Vận đơn sạch — Clean B/L* không có ghi chú xấu và *Vận đơn không sạch — Claused/Foul B/L*).
2. **Bằng chứng của Hợp đồng Vận tải (*Evidence of Contract of Carriage*):** Ghi nhận các điều khoản vận chuyển giữa người gửi hàng và hãng tàu.
3. **Chứng từ Sở hữu Hàng hóa (*Document of Title*):** Ai cầm giữ **Bản gốc Vận đơn theo lệnh (*Original Negotiable Order B/L*)** hợp pháp có quyền nhận hàng tại cảng đích hoặc ký hậu chuyển nhượng hàng hóa ngay khi tàu đang chạy trên biển! *(Lưu ý: Giấy gửi hàng đường biển Sea Waybill và Vận đơn hàng không Air Waybill KHÔNG có chức năng chuyển nhượng quyền sở hữu).*

### Quy tắc Quốc tế về Trách nhiệm của Người Chuyên chở Đường biển:
- **Quy tắc Hague-Visby (1968):** Phổ biến nhất; quy định trách nhiệm tối thiểu của hãng tàu (đảm bảo tàu có khả năng đi biển *Seaworthiness*), nhưng cho phép hãng tàu **miễn trách** đối với *"lỗi hàng vận"* (*Nautical Fault* — lỗi điều khiển tàu của thuyền trưởng/thủy thủ) và giới hạn mức bồi thường tính theo **SDR** (666,67 SDR/kiện hoặc 2 SDR/kg).
- **Quy tắc Hamburg (1978):** Bảo vệ chủ hàng mạnh hơn — xóa bỏ miễn trách "lỗi hàng vận", mở rộng thời gian chịu trách nhiệm từ cảng tới cảng và nâng giới hạn bồi thường (835 SDR/kiện hoặc 2,5 SDR/kg).
- **Vận tải Hàng không:** Điều chỉnh bởi **Công ước Montreal 1999** (giới hạn trách nhiệm hàng hóa theo SDR/kg, quy trình xử lý chứng từ điện tử e-AWB nhanh gọn).

## 2. Hợp đồng Bảo hiểm trong Thương mại và Hàng hải Quốc tế

**Hợp đồng Bảo hiểm Hàng hóa Vận tải Quốc tế** là cơ chế chuyển giao rủi ro tổn thất vật lý trên hành trình xuyên biên giới, vận hành trên **5 nguyên tắc pháp lý bất di bất dịch**:
1. **Lợi ích được bảo hiểm (*Insurable Interest*):** Người mua bảo hiểm phải có quyền lợi tài chính hợp pháp gắn với hàng hóa tại thời điểm xảy ra tổn thất.
2. **Trung thực tuyệt đối (*Utmost Good Faith — Uberrimae Fidei*):** Bên mua phải khai báo trung thực mọi thông tin trọng yếu về tính chất hàng hóa và hành trình; gian dối làm vô hiệu hợp đồng (**CLO5**).
3. **Bồi thường (*Indemnity*):** Chỉ bồi thường đúng mức thiệt hại thực tế (tối đa theo số tiền bảo hiểm — thông thường 110% giá CIF), không cho phép trục lợi từ bảo hiểm.
4. **Nguyên nhân gần (*Proximate Cause*):** Chỉ bồi thường khi tổn thất xuất phát trực tiếp từ hiểm họa được bảo hiểm.
5. **Thế quyền (*Subrogation*):** Sau khi bồi thường cho chủ hàng, công ty bảo hiểm được thế quyền khởi kiện bên thứ ba gây lỗi (ví dụ: hãng tàu) để đòi lại tiền.

### So sánh 3 Điều kiện Bảo hiểm Hàng hóa Đường biển (ICC 2009 — Luân Đôn) & Tổn thất Chung:
- **ICC (C):** Phạm vi hẹp nhất — chỉ bảo hiểm các thảm họa lớn (cháy nổ, tàu mắc cạn/chìm/lật, đâm va, dỡ hàng tại cảng lánh nạn, **tổn thất chung** và ném hàng xuống biển).
- **ICC (B):** Rộng hơn ICC (C) — bổ sung động đất/sét đánh, nước biển cuốn trôi, nước biển/sông tràn vào hầm hàng, rơi kiện hàng khi xếp dỡ.
- **ICC (A) — Mọi rủi ro (*All Risks*):** Phạm vi rộng nhất — bảo hiểm mọi rủi ro mất mát, hư hỏng ngẫu nhiên (kể cả trộm cắp, mất nguyên kiện, ẩm ướt), **chỉ trừ các loại trừ chuẩn** (lỗi cố ý của người được bảo hiểm, hao hụt tự nhiên, đóng gói không đạt chuẩn, nội tỳ hàng hóa, chiến tranh/đình công nếu không mua điều khoản phụ).
- **Tổn thất Chung (*General Average*):** Khi tàu gặp nguy cấp đe dọa chung cả tàu và hàng, thuyền trưởng chủ động hy sinh một phần hàng (ví dụ: ném bớt container xuống biển để cứu tàu) hoặc chi phí cứu hộ — **tất cả các chủ hàng được cứu và chủ tàu phải cùng đóng góp chia sẻ thiệt hại theo tỷ lệ giá trị tài sản**.

> [!EXAMPLE]
> **Tình huống thực tiễn — Tuyên bố Tổn thất Chung (*General Average*) trong Vụ tàu Ever Given mắc cạn kênh đào Suez (2021):**
> Khi siêu tàu container Ever Given chắn ngang kênh đào Suez 6 ngày, chủ tàu đã tuyên bố **Tổn thất chung (General Average)** theo Quy tắc York-Antwerp. Hơn 18.000 container hàng hóa trên tàu chỉ được giải phóng sau khi chủ hàng (hoặc công ty bảo hiểm của họ) nộp bảo lãnh đóng góp chi phí cứu hộ tàu — những doanh nghiệp không mua bảo hiểm hàng hải đã phải tự bỏ hàng chục nghìn USD ký quỹ mới lấy được hàng!

> [!TIP]
> Luôn nhớ: Điều kiện **ICC (A) ("All Risks") KHÔNG có nghĩa là bảo hiểm 100% mọi trường hợp**! Nếu doanh nghiệp đóng gói sơ sài không đủ chịu sóng biển hoặc hàng tự hỏng do **nội tỳ (*Inherent Vice*)** thì ngay cả ICC (A) cũng từ chối bồi thường!
> Nguồn: Institute Cargo Clauses (ICC 2009); UNCITRAL (Hague-Visby / Hamburg Rules); Phạm Duy Nghĩa (2015).

> [!WARNING]
> **Rủi ro giao hàng không cần Vận đơn gốc (*Release without Original B/L*):** Hãng tàu giao hàng tại cảng đích mà không thu hồi Bản gốc Vận đơn theo lệnh là hành vi vi phạm nghiêm trọng hợp đồng vận tải và phải bồi thường toàn bộ giá trị lô hàng cho chủ sở hữu hợp pháp của vận đơn!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'ibl_i03_vid',
      moduleId: 'ibl_m03',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 3: Thương mại Dịch vụ Quốc tế & 4 Phương thức GATS (WTO Official)',
      summary:
        'Video chính thức từ Tổ chức Thương mại Thế giới (WTO) giải thích cách dịch vụ xuyên biên giới vận hành và minh họa trực quan 4 phương thức cung ứng dịch vụ theo Hiệp định GATS.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=UTZBKdKPy6Y',
      config: {},
      estimatedMinutes: 7,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'ibl_i03_fc',
      moduleId: 'ibl_m03',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 3: GATS, Vận đơn B/L & Bảo hiểm Hàng hải (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm pháp lý: 4 phương thức GATS, 3 chức năng B/L, Hague-Visby vs Hamburg, Utmost Good Faith, Subrogation và Tổn thất chung.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'ibl_fc03_1',
            front: 'Bốn Phương thức Cung ứng Dịch vụ theo GATS (WTO)',
            back: 'Mode 1: Cung ứng qua biên giới; Mode 2: Tiêu dùng ở nước ngoài; Mode 3: Hiện diện thương mại (mở chi nhánh/công ty con); Mode 4: Hiện diện thể nhân (chuyên gia di chuyển tạm thời).',
            hint: 'Khung phân loại pháp lý chuẩn quốc tế cho mọi hợp đồng dịch vụ xuyên biên giới.',
          },
          {
            id: 'ibl_fc03_2',
            front: 'Ba chức năng pháp lý của Vận đơn Đường biển (Bill of Lading)',
            back: '1) Biên lai nhận hàng của người chuyên chở, 2) Bằng chứng của hợp đồng vận tải, 3) Chứng từ sở hữu hàng hóa có thể chuyển nhượng (với Order B/L).',
            hint: 'Air Waybill và Sea Waybill không có chức năng thứ 3.',
          },
          {
            id: 'ibl_fc03_3',
            front: 'Nguyên tắc Trung thực Tuyệt đối (Utmost Good Faith)',
            back: 'Nguyên tắc cốt lõi trong luật bảo hiểm yêu cầu bên mua bảo hiểm phải khai báo trung thực mọi thông tin trọng yếu; mọi hành vi che giấu/gian dối làm vô hiệu hợp đồng.',
            hint: 'Uberrimae Fidei — gắn trực tiếp với đạo đức kinh doanh CLO5.',
          },
          {
            id: 'ibl_fc03_4',
            front: 'Nguyên tắc Thế quyền (Subrogation) trong Bảo hiểm',
            back: 'Sau khi công ty bảo hiểm đã bồi thường thiệt hại cho chủ hàng, công ty bảo hiểm được thế quyền chủ hàng khởi kiện bên thứ ba có lỗi (như hãng tàu) để thu hồi tiền.',
            hint: 'Ngăn chặn việc chủ hàng nhận bồi thường hai lần từ cả bảo hiểm lẫn hãng tàu.',
          },
          {
            id: 'ibl_fc03_5',
            front: 'Tổn thất Chung (General Average) trong Hàng hải',
            back: 'Thiệt hại hoặc chi phí đặc biệt do thuyền trưởng cố ý hy sinh để cứu an toàn chung cho cả tàu và hàng trong cơn nguy cấp; tất cả các bên được cứu phải cùng đóng góp chia sẻ.',
            hint: 'Được bảo hiểm trong cả 3 điều kiện ICC (A), (B) và (C).',
          },
          {
            id: 'ibl_fc03_6',
            front: 'Hague-Visby Rules vs Hamburg Rules',
            back: 'Hague-Visby cho phép hãng tàu miễn trách "lỗi hàng vận" (Nautical Fault); Hamburg bảo vệ chủ hàng mạnh hơn bằng cách xóa bỏ miễn trách này và nâng giới hạn bồi thường.',
            hint: 'Hai công ước quốc tế trọng yếu về trách nhiệm người chuyên chở đường biển.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'ibl_i03_quiz',
      moduleId: 'ibl_m03',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 3: Hợp đồng Cung ứng Dịch vụ, Vận tải & Bảo hiểm QT (6 câu)',
      summary: 'Kiểm tra hiểu biết về 4 phương thức GATS, hợp đồng dịch vụ quốc tế, chức năng B/L và nguyên tắc bảo hiểm hàng hải ICC.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'ibl_q03_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3: Hợp đồng Dịch vụ, Vận tải & Bảo hiểm',
            content: 'Việc một tập đoàn khách sạn quốc tế thành lập công ty con tại Việt Nam để xây dựng và vận hành khu nghỉ dưỡng thuộc phương thức cung ứng dịch vụ nào theo Hiệp định GATS (WTO)?',
            options: [
              { id: 'a', text: 'Mode 3 — Hiện diện thương mại (Commercial Presence)' },
              { id: 'b', text: 'Mode 1 — Cung ứng qua biên giới' },
              { id: 'c', text: 'Mode 2 — Tiêu dùng ở nước ngoài' },
              { id: 'd', text: 'Mode 4 — Hiện diện thể nhân' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Thành lập chi nhánh, liên doanh hoặc công ty con tại lãnh thổ nước tiêu dùng là Mode 3 (Commercial Presence).',
          },
          {
            id: 'ibl_q03_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3: Hợp đồng Dịch vụ, Vận tải & Bảo hiểm',
            content: 'Chứng từ vận tải nào sau đây có chức năng "Chứng từ sở hữu hàng hóa" cho phép ký hậu chuyển nhượng quyền nhận hàng khi hàng đang đi trên biển?',
            options: [
              { id: 'a', text: 'Vận đơn đường biển theo lệnh bản gốc (Negotiable Order Bill of Lading)' },
              { id: 'b', text: 'Vận đơn hàng không (Air Waybill — AWB)' },
              { id: 'c', text: 'Giấy gửi hàng đường biển không chuyển nhượng (Sea Waybill)' },
              { id: 'd', text: 'Phiếu đóng gói hàng hóa (Packing List)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Chỉ bản gốc Vận đơn đường biển theo lệnh/vô danh (Negotiable B/L) mới là chứng từ sở hữu có thể chuyển nhượng.',
          },
          {
            id: 'ibl_q03_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Hợp đồng Dịch vụ, Vận tải & Bảo hiểm',
            content: 'Theo nguyên tắc Thế quyền (Subrogation) trong luật bảo hiểm hàng hải, điều gì xảy ra sau khi công ty bảo hiểm đã bồi thường đủ cho chủ hàng đối với tổn thất do lỗi của hãng tàu?',
            options: [
              { id: 'a', text: 'Công ty bảo hiểm được thay mặt chủ hàng khởi kiện hãng tàu để đòi lại khoản tiền bồi thường, và chủ hàng không được đòi tiền lần hai từ hãng tàu' },
              { id: 'b', text: 'Chủ hàng được quyền giữ cả tiền bảo hiểm lẫn đòi thêm 100% tiền từ hãng tàu để kiếm lời' },
              { id: 'c', text: 'Hãng tàu được miễn hoàn toàn mọi trách nhiệm pháp lý' },
              { id: 'd', text: 'Hợp đồng bảo hiểm tự động bị hủy bỏ' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Subrogation bảo đảm nguyên tắc bồi thường (không trục lợi kép) đồng thời buộc bên thứ ba gây lỗi phải chịu trách nhiệm cuối cùng.',
          },
          {
            id: 'ibl_q03_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Hợp đồng Dịch vụ, Vận tải & Bảo hiểm',
            content: 'Trong các rủi ro sau đây, rủi ro nào bị LOẠI TRỪ ngay cả khi chủ hàng đã mua bảo hiểm hàng hóa đường biển theo điều kiện rộng nhất ICC (A) ("All Risks")?',
            options: [
              { id: 'a', text: 'Hàng hóa bị hư hỏng do nội tỳ (Inherent Vice) hoặc do người gửi hàng cố tình đóng gói không đạt tiêu chuẩn vận tải biển' },
              { id: 'b', text: 'Tàu gặp bão bị chìm trên biển' },
              { id: 'c', text: 'Hàng bị trộm cắp mất nguyên kiện trong quá trình vận chuyển' },
              { id: 'd', text: 'Đóng góp Tổn thất chung (General Average)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'ICC (A) luôn loại trừ lỗi cố ý của người được bảo hiểm, hao hụt tự nhiên, đóng gói không đạt chuẩn và nội tỳ của bản thân hàng hóa.',
          },
          {
            id: 'ibl_q03_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3: Hợp đồng Dịch vụ, Vận tải & Bảo hiểm',
            content: 'Một công ty công nghệ tại TP.HCM ký hợp đồng gia công phần mềm cho khách hàng tại Nhật Bản (lập trình viên làm việc tại Việt Nam và bàn giao mã nguồn qua đám mây). Đây là phương thức GATS nào và cần lưu ý điều khoản pháp lý cốt lõi nào nhất?',
            options: [
              { id: 'a', text: 'Mode 1 (Cung ứng qua biên giới) — cần ghi rõ SOW/SLA, quyền sở hữu mã nguồn (IP), bảo mật NDA, luật điều chỉnh và bên chịu thuế nhà thầu' },
              { id: 'b', text: 'Mode 2 (Tiêu dùng ở nước ngoài) — tự động áp dụng Công ước Viên CISG 1980' },
              { id: 'c', text: 'Mode 3 (Hiện diện thương mại) — bắt buộc mua bảo hiểm hàng hải ICC (A)' },
              { id: 'd', text: 'Mode 4 (Hiện diện thể nhân) — không cần ký hợp đồng văn bản' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Dịch vụ phần mềm truyền qua mạng từ Việt Nam sang Nhật là Mode 1; vì CISG không điều chỉnh dịch vụ nên phải ghi rất chặt SOW, IP, thuế nhà thầu và luật điều chỉnh.',
          },
          {
            id: 'ibl_q03_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3: Hợp đồng Dịch vụ, Vận tải & Bảo hiểm',
            content: 'Trên hành trình chở hàng từ Hải Phòng sang châu Âu, tàu gặp bão lớn có nguy cơ chìm nên thuyền trưởng quyết định ném 20 container hàng của công ty A xuống biển để cứu tàu và 1.000 container hàng còn lại. Sự kiện này được xử lý theo chế định pháp lý nào?',
            options: [
              { id: 'a', text: 'Tổn thất chung (General Average) — chủ tàu và tất cả chủ hàng được cứu phải cùng đóng góp chia sẻ thiệt hại cho công ty A theo tỷ lệ giá trị tài sản' },
              { id: 'b', text: 'Tổn thất riêng — chỉ mình công ty A phải tự gánh toàn bộ thiệt hại' },
              { id: 'c', text: 'Hành vi bán phá giá theo Hiệp định ADA' },
              { id: 'd', text: 'Miễn trách hoàn toàn nên không ai phải đóng góp gì cho công ty A' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Hành động cố ý hy sinh hợp lý tài sản để cứu nguy cơ chung cho cả hành trình là Tổn thất chung (General Average).',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },

    // =========================================================================
    // CHƯƠNG 4: HỢP ĐỒNG ĐẦU TƯ QUỐC TẾ (6 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'ibl_i04_art1',
      moduleId: 'ibl_m04',
      itemType: 'ARTICLE',
      title: 'Bài 4.1: Tổng quan Đầu tư Quốc tế, Điều ước Bảo hộ Đầu tư (BITs/FTA) & Các Chuẩn mực Bảo hộ',
      summary:
        'Khái niệm và phân loại đầu tư quốc tế (FDI vs FPI), khung pháp lý đa tầng (Luật Đầu tư nước sở tại, BITs, Chương Đầu tư FTA) và 5 chuẩn mực bảo hộ nhà đầu tư cốt lõi (FET, NT, MFN, Tước quyền sở hữu, Chuyển lợi nhuận).',
      contentText: `## 1. Khái niệm & Phân loại Đầu tư Quốc tế (*International Investment*)

**Đầu tư Quốc tế** là việc nhà đầu tư nước ngoài bỏ vốn (tiền tệ, máy móc, công nghệ, quyền sở hữu trí tuệ, thương hiệu) vào lãnh thổ một quốc gia khác (*Nước tiếp nhận đầu tư — Host State*) nhằm tìm kiếm lợi nhuận dài hạn trên cơ sở chia sẻ rủi ro và tuân thủ pháp luật sở tại.

Về mặt pháp lý và quản trị, đầu tư quốc tế chia thành hai dòng chính:
1. **Đầu tư Trực tiếp Nước ngoài (*Foreign Direct Investment — FDI*):** Nhà đầu tư trực tiếp tham gia quản lý, kiểm soát và điều hành hoạt động kinh doanh tại nước tiếp nhận (ví dụ: thành lập doanh nghiệp 100% vốn nước ngoài, góp vốn liên doanh, ký hợp đồng BCC hoặc PPP/BOT). FDI gắn liền với chuyển giao công nghệ, xây dựng nhà máy và cam kết dài hạn.
2. **Đầu tư Gián tiếp Nước ngoài (*Foreign Portfolio Investment — FPI*):** Nhà đầu tư mua cổ phiếu, trái phiếu, chứng chỉ quỹ trên thị trường chứng khoán với tỷ lệ sở hữu nhỏ (thường dưới 10%) và **không trực tiếp tham gia quản trị điều hành** doanh nghiệp. Dòng vốn FPI có tính thanh khoản cao và dễ rút nhanh khi thị trường biến động.

## 2. Khung Pháp lý Đa tầng & Các Chuẩn mực Bảo hộ Nhà đầu tư (BITs & FTA)

Khác với mua bán hàng hóa diễn ra nhanh gọn, dự án đầu tư quốc tế (nhà máy, cảng biển, nhà máy điện) chôn vốn hàng chục năm tại nước sở tại nên đối mặt trực tiếp với **Rủi ro Chính trị (*Political Risk*)** — chẳng hạn thay đổi luật thuế đột ngột, thu hồi giấy phép, quốc hữu hóa tài sản hoặc hạn chế chuyển ngoại tệ. Để bảo vệ nhà đầu tư và thu hút vốn, các quốc gia ký kết hàng nghìn **Hiệp định Khuyến khích và Bảo hộ Đầu tư Song phương (*Bilateral Investment Treaties — BITs*)** và **Chương Đầu tư trong các FTA thế hệ mới** (như **EVIPA** giữa Việt Nam và EU, Chương 9 **CPTPP**).

### Năm Chuẩn mực Bảo hộ Nhà đầu tư Cốt lõi trong Luật Đầu tư Quốc tế:

| Chuẩn mực Bảo hộ | Nội dung Pháp lý Cốt lõi | Ý nghĩa Thực tiễn cho Doanh nghiệp |
| --- | --- | --- |
| **1. Đối xử Công bằng và Thỏa đáng (*Fair & Equitable Treatment — FET*)** | Nước tiếp nhận đầu tư phải đảm bảo môi trường pháp lý minh bạch, ổn định, không hành xử tùy tiện, không từ chối công lý (*Denial of Justice*) và tôn trọng kỳ vọng chính đáng (*Legitimate Expectations*) của nhà đầu tư. | Là chuẩn mực được nhà đầu tư viện dẫn nhiều nhất trong các vụ kiện nhà nước (ISDS). |
| **2. Đãi ngộ Quốc gia (*NT*) & Tối huệ quốc (*MFN*)** | Không phân biệt đối xử kém thuận lợi hơn so với nhà đầu tư nội địa (NT) hoặc nhà đầu tư từ nước thứ ba (MFN) trong hoàn cảnh tương tự. | Đảm bảo sân chơi bình đẳng về cấp phép, đất đai, tiếp cận tín dụng (trừ danh mục ngành nghề hạn chế tiếp cận thị trường). |
| **3. Bảo vệ khỏi Tước quyền Sở hữu (*Expropriation*)** | Nước sở tại **không được quốc hữu hóa hay tước quyền sở hữu** (trực tiếp hoặc gián tiếp qua các biện pháp hành chính/thuế bóp nghẹt dự án) trừ khi đáp ứng đủ **4 điều kiện**: (a) vì mục đích công cộng, (b) không phân biệt đối xử, (c) đúng trình tự pháp luật, và (d) **bồi thường nhanh chóng, đầy đủ và hiệu quả theo giá trị thị trường** (*Hull Formula*). | Bảo vệ tài sản hữu hình và vô hình của nhà đầu tư trước nguy cơ bị tịch thu hoặc hủy hoại giá trị kinh tế. |
| **4. Tự do Chuyển vốn và Lợi nhuận (*Free Transfer of Funds*)** | Bảo đảm nhà đầu tư được tự do chuyển lợi nhuận sau thuế, tiền bản quyền, vốn gốc thanh lý ra nước ngoài bằng đồng tiền tự do chuyển đổi. | Ngăn rủi ro bị "kẹt vốn" tại nước sở tại sau khi đã hoàn thành đầy đủ nghĩa vụ thuế. |
| **5. Bảo vệ và An ninh Đầy đủ (*Full Protection & Security — FPS*)** | Nhà nước sở tại có nghĩa vụ mẫn cán bảo vệ an toàn vật lý cho tài sản, nhà xưởng và nhân sự của nhà đầu tư trước bạo loạn, phá hoại. | Tạo điểm tựa pháp lý khi xảy ra bất ổn xã hội tại địa bàn đầu tư. |

## 3. Lưu ý Quan trọng về Tuân thủ Pháp luật Sở tại & Trách nhiệm Xã hội (CLO4, CLO5)

Các FTA thế hệ mới (EVIPA, CPTPP) nhấn mạnh **Quyền Quản lý của Nhà nước (*Right to Regulate*)**: các biện pháp chính đáng của chính phủ nhằm bảo vệ sức khỏe cộng đồng, môi trường, an toàn lao động và chống tham nhũng **không bị coi là hành vi tước quyền sở hữu gián tiếp**. Đồng thời, nhà đầu tư nước ngoài bị tước quyền hưởng bảo hộ BIT/ISDS nếu đầu tư được hình thành thông qua **hối lộ, tham nhũng hoặc gian lận hồ sơ cấp phép** (*Clean Hands Doctrine*).

> [!EXAMPLE]
> **Tình huống thực tiễn — Bảo hộ Đảm bảo Đầu tư trong Luật Đầu tư Việt Nam 2020 & EVIPA:**
> Khi một tập đoàn năng lượng châu Âu đầu tư dự án điện gió ngoài khơi tại Việt Nam và được cấp Giấy chứng nhận đăng ký đầu tư với ưu đãi thuế thu nhập doanh nghiệp 10% trong 15 năm. Nếu sau đó pháp luật nội địa thay đổi theo hướng giảm ưu đãi, Điều 13 Luật Đầu tư Việt Nam 2020 (nguyên tắc **Bảo đảm đầu tư kinh doanh trong trường hợp thay đổi pháp luật**) cho phép nhà đầu tư **tiếp tục hưởng ưu đãi đầu tư** cho thời gian còn lại — ngoại trừ trường hợp thay đổi vì lý do quốc phòng, an ninh, trật tự an toàn xã hội, đạo đức xã hội, sức khỏe cộng đồng hoặc bảo vệ môi trường.

> [!TIP]
> Khi thẩm định một dự án đầu tư ra nước ngoài hoặc tư vấn cho nhà đầu tư FDI vào Việt Nam, luôn kiểm tra **3 lớp pháp lý song hành**: (1) **Luật Đầu tư & Luật Doanh nghiệp nước sở tại**, (2) **Hiệp định BIT / FTA có hiệu lực** giữa nước của nhà đầu tư và nước sở tại, và (3) **Hiệp định Tránh đánh thuế hai lần (DTA)** để tối ưu cấu trúc sở hữu hợp pháp!
> Nguồn: UNCTAD International Investment Agreements Navigator; ICSID Convention & Jurisprudence; Phạm Duy Nghĩa (2015).

> [!WARNING]
> **Rủi ro "Đi mua Hiệp định" (*Treaty Shopping*) quá muộn:** Nhiều doanh nghiệp sau khi phát sinh tranh chấp với chính phủ sở tại mới lập công ty vỏ bọc tại nước thứ ba có ký BIT để đi kiện quốc tế — các hội đồng trọng tài ICSID hiện đại bác bỏ ngay các vụ kiện kiểu này vì coi là **lạm dụng quyền tố tụng (*Abuse of Process*)**! Cấu trúc bảo hộ phải được thiết kế hợp pháp ngay từ lúc mới rót vốn.`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'ibl_i04_art2',
      moduleId: 'ibl_m04',
      itemType: 'ARTICLE',
      title: 'Bài 4.2: Pháp luật về Hợp đồng Liên doanh (JV), Hợp đồng Hợp tác Kinh doanh (BCC) & Đối tác Công tư (PPP/BOT)',
      summary:
        'Cấu trúc pháp lý, quyền – nghĩa vụ và cách quản trị rủi ro trong 3 nhóm hợp đồng đầu tư quốc tế trọng điểm: Hợp đồng Liên doanh (JV), Hợp đồng Hợp tác Kinh doanh (BCC) và Hợp đồng PPP (BOT, BTO, BOO, O&M).',
      contentText: `## 1. Hợp đồng Liên doanh Quốc tế (*International Joint Venture Contract — JV*)

**Hợp đồng Liên doanh (JV)** là sự thỏa thuận giữa một hoặc nhiều nhà đầu tư nước ngoài với nhà đầu tư nước sở tại cùng góp vốn (tiền mặt, quyền sử dụng đất, nhà xưởng, bí quyết công nghệ, thương hiệu) để **thành lập một pháp nhân mới độc lập** (công ty TNHH hoặc công ty cổ phần liên doanh) cùng chia sẻ lợi nhuận và rủi ro theo tỷ lệ vốn góp.

### Các Điều khoản Pháp lý Sống còn cần Thỏa thuận chặt trong Hợp đồng Liên doanh:
- **Định giá tài sản góp vốn & Lộ trình góp vốn:** Đặc biệt quan trọng khi bên Việt Nam góp bằng quyền sử dụng đất/thương hiệu còn bên nước ngoài góp bằng máy móc/bí quyết công nghệ — phải quy định rõ cơ chế thẩm định giá độc lập và chế tài khi một bên chậm góp vốn.
- **Cơ chế Quản trị Công ty & Quyền Phủ quyết (*Veto Rights / Reserved Matters*):** Dù nắm giữ tỷ lệ vốn thiểu số (ví dụ 30%–40%), nhà đầu tư vẫn cần quy định danh mục các quyết định trọng yếu (tăng/giảm vốn điều lệ, sửa điều lệ, vay nợ lớn, bổ nhiệm Tổng Giám đốc, bán tài sản cốt lõi) bắt buộc phải có sự đồng thuận của cả hai bên.
- **Cơ chế Phá vỡ Bế tắc (*Deadlock Resolution*):** Khi hai bên nắm tỷ lệ 50/50 và bất đồng không thể thông qua nghị quyết, hợp đồng liên doanh chuẩn quốc tế phải có sẵn "van thoát hiểm" như *Escalation* (đưa lên Chủ tịch hai tập đoàn thương lượng), *Russian Roulette* hoặc *Texas Shoot-out* (một bên đưa giá mua lại cổ phần bên kia để chấm dứt bế tắc).
- **Chuyển nhượng vốn & Quyền Ưu tiên Mua trước (*Right of First Refusal — ROFR*):** Ngăn đối tác tự ý bán cổ phần cho đối thủ cạnh tranh của mình.

## 2. Hợp đồng Hợp tác Kinh doanh (*Business Cooperation Contract — BCC*)

Khác với Liên doanh, **Hợp đồng BCC** là hợp đồng được ký giữa các nhà đầu tư nhằm hợp tác kinh doanh, phân chia lợi nhuận hoặc phân chia sản phẩm **MÀ KHÔNG THÀNH LẬP PHÁP NHÂN MỚI** (Điều 27 Luật Đầu tư Việt Nam 2020).
- **Ưu điểm pháp lý:** Thủ tục thiết lập và giải thể linh hoạt, không tốn chi phí vận hành bộ máy pháp nhân riêng; rất phổ biến trong lĩnh vực dầu khí (*Hợp đồng Chia sản phẩm — PSC*), viễn thông, bất động sản và liên kết đào tạo quốc tế.
- **Cơ chế điều phối & Trách nhiệm:** Các bên thành lập **Ban Điều phối (*Coordinating Committee*)** để thực hiện hợp đồng; nhà đầu tư nước ngoài có thể lập Văn phòng điều hành tại Việt Nam. Vì không có tư cách pháp nhân độc lập, các bên phải quy định cực kỳ rõ ràng về **trách nhiệm liên đới hay riêng rẽ** với bên thứ ba, cơ chế hạch toán doanh thu – chi phí, và nghĩa vụ kê khai nộp thuế riêng của từng bên.

## 3. Hợp đồng Đối tác Công tư (*Public–Private Partnership — PPP / BOT*)

**Hợp đồng PPP** là thỏa thuận dài hạn (thường 15–30 năm) giữa **Cơ quan Nhà nước có thẩm quyền (*Contracting Authority*)** và **Nhà đầu tư / Doanh nghiệp Dự án tư nhân (*Project Company — SPV*)** để thiết kế, xây dựng, tài trợ và vận hành các công trình hạ tầng trọng điểm (cao tốc, nhà máy điện, cảng biển, cấp thoát nước, bệnh viện).

### Phân biệt Các Loại Hợp đồng PPP Phổ biến theo Luật PPP Việt Nam & Thông lệ Quốc tế:

| Loại Hợp đồng PPP | Cơ chế Thực hiện & Thu hồi vốn | Chuyển giao Tài sản cho Nhà nước |
| --- | --- | --- |
| **BOT** (*Build – Operate – Transfer*) | Nhà đầu tư xây dựng, kinh doanh vận hành công trình trong thời hạn nhất định để thu phí hoàn vốn. | Chuyển giao **không bồi hoàn** cho Nhà nước khi hết thời hạn hợp đồng. |
| **BTO** (*Build – Transfer – Operate*) | Xây dựng xong chuyển giao quyền sở hữu ngay cho Nhà nước, sau đó được quyền kinh doanh vận hành công trình trong thời hạn nhất định. | Chuyển giao **ngay sau khi hoàn thành xây dựng**. |
| **BOO** (*Build – Own – Operate*) | Nhà đầu tư xây dựng, **sở hữu** và tự kinh doanh vận hành công trình dài hạn. | **Không chuyển giao** tài sản cho Nhà nước (nhà đầu tư giữ quyền sở hữu). |
| **O&M** (*Operate – Manage*) | Nhà đầu tư nhận quyền kinh doanh, quản lý một phần hoặc toàn bộ công trình **đã có sẵn**. | Không xây mới; hết hạn trả lại quyền quản lý cho Nhà nước. |

### Ba Điều khoản Pháp lý Đặc thù của Hợp đồng PPP/BOT Quốc tế:
1. **Điều khoản Ổn định Pháp luật (*Stabilization Clause*):** Cam kết bảo vệ cân bằng tài chính của dự án nếu pháp luật hoặc chính sách thuế thay đổi làm tăng chi phí trọng yếu.
2. **Cơ chế Chia sẻ Rủi ro & Chia sẻ Phần tăng/giảm Doanh thu:** Phân bổ rủi ro đúng bên có năng lực kiểm soát tốt nhất (Nhà nước chịu rủi ro giải phóng mặt bằng và thay đổi chính sách; Nhà đầu tư chịu rủi ro thiết kế, tiến độ xây dựng và hiệu quả vận hành).
3. **Quyền Can thiệp của Bên cho vay (*Lenders' Step-in Rights*):** Cho phép ngân hàng tài trợ dự án chỉ định đơn vị thay thế vận hành khi doanh nghiệp dự án gặp khủng hoảng tài chính để tránh đổ vỡ công trình hạ tầng quốc gia.

> [!EXAMPLE]
> **Tình huống thực tiễn — Phân biệt Lựa chọn JV, BCC và BOT cho Dự án Hạ tầng & Công nghệ tại Việt Nam:**
> Một tập đoàn Nhật Bản muốn đầu tư tuyến đường cao tốc trị giá 800 triệu USD thu phí trong 25 năm → mô hình chuẩn là **Hợp đồng BOT (PPP)** ký với cơ quan nhà nước, thành lập doanh nghiệp dự án (SPV) kèm điều khoản bảo đảm cân đối ngoại tệ và Step-in Rights cho ngân hàng. Ngược lại, nếu một hãng viễn thông nước ngoài hợp tác cùng doanh nghiệp Việt Nam chia sẻ hạ tầng trạm phát sóng và phân chia doanh thu cước trong 5 năm mà không muốn lập công ty mới → **Hợp đồng BCC** là lựa chọn gọn nhẹ và tối ưu nhất!

> [!TIP]
> Nhớ quy tắc phân biệt nhanh 3 mô hình đầu tư quốc tế: **JV** = *Lập pháp nhân mới cùng đối tác tư nhân*; **BCC** = *Hợp tác chia lợi nhuận/sản phẩm KHÔNG lập pháp nhân mới*; **PPP/BOT** = *Ký trực tiếp với Cơ quan Nhà nước để làm hạ tầng công cộng dài hạn*!
> Nguồn: Luật Đầu tư Việt Nam 2020; Luật PPP Việt Nam 2020; World Bank PPP Legal Resource Center; Phạm Duy Nghĩa (2015).

> [!WARNING]
> **Sai lầm hay gặp khi ký Hợp đồng Liên doanh (JV):** Nhiều doanh nghiệp nội địa chỉ nhìn vào tỷ lệ góp vốn (ví dụ giữ 51%) mà bỏ qua **Điều khoản Quyền Phủ quyết (*Reserved Matters*)** và **Cơ chế Phá vỡ Bế tắc (*Deadlock*)** — dẫn đến tình cảnh tuy nắm đa số cổ phần nhưng công ty vẫn bị tê liệt hoàn toàn khi xảy ra mâu thuẫn với đối tác nước ngoài!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'ibl_i04_vid',
      moduleId: 'ibl_m04',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 4: Hợp đồng Đối tác Công tư (PPP / BOT) trong Đầu tư Quốc tế',
      summary:
        'Video từ International Trade Council giải thích cấu trúc pháp lý, phân bổ rủi ro và lợi ích của mô hình Đối tác Công tư (Public-Private Partnerships — PPP) trong các dự án đầu tư hạ tầng quốc tế.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=-RrceuIF8Qs',
      config: {},
      estimatedMinutes: 8,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'ibl_i04_fc',
      moduleId: 'ibl_m04',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 4: Đầu tư Quốc tế, BITs, JV, BCC & PPP/BOT (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm pháp lý trọng tâm: FDI vs FPI, Chuẩn mực FET, Tước quyền sở hữu (Hull Formula), JV vs BCC, BOT vs BOO và Stabilization Clause.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'ibl_fc04_1',
            front: 'Phân biệt FDI (Đầu tư trực tiếp) vs FPI (Đầu tư gián tiếp)',
            back: 'FDI là nhà đầu tư trực tiếp tham gia quản trị điều hành doanh nghiệp/dự án dài hạn; FPI là mua chứng khoán (cổ phiếu, trái phiếu) tỷ lệ nhỏ không trực tiếp quản lý điều hành.',
            hint: 'FDI gắn liền với chuyển giao công nghệ và cam kết lâu dài.',
          },
          {
            id: 'ibl_fc04_2',
            front: 'Chuẩn mực Đối xử Công bằng và Thỏa đáng (FET)',
            back: 'Nghĩa vụ của nước tiếp nhận đầu tư đảm bảo môi trường pháp lý minh bạch, ổn định, không hành xử tùy tiện và tôn trọng kỳ vọng chính đáng của nhà đầu tư theo BIT/FTA.',
            hint: 'Fair and Equitable Treatment — điều khoản được viện dẫn phổ biến nhất trong kiện ISDS.',
          },
          {
            id: 'ibl_fc04_3',
            front: '4 Điều kiện Hợp pháp hóa Tước quyền Sở hữu (Expropriation)',
            back: 'Chỉ hợp pháp khi: (1) Vì mục đích công cộng, (2) Không phân biệt đối xử, (3) Đúng trình tự pháp luật, và (4) Bồi thường nhanh chóng, đầy đủ, hiệu quả theo giá thị trường.',
            hint: 'Áp dụng cho cả tước quyền trực tiếp lẫn gián tiếp (Indirect Expropriation).',
          },
          {
            id: 'ibl_fc04_4',
            front: 'Điểm khác biệt cốt lõi giữa Hợp đồng Liên doanh (JV) và Hợp đồng BCC',
            back: 'Hợp đồng Liên doanh (JV) thành lập một pháp nhân mới độc lập; Hợp đồng Hợp tác Kinh doanh (BCC) hợp tác phân chia lợi nhuận/sản phẩm KHÔNG thành lập pháp nhân mới.',
            hint: 'BCC vận hành thông qua Ban Điều phối do các bên lập ra.',
          },
          {
            id: 'ibl_fc04_5',
            front: 'Phân biệt Hợp đồng BOT và Hợp đồng BOO trong mô hình PPP',
            back: 'BOT (Build–Operate–Transfer): hết hạn vận hành phải chuyển giao công trình không bồi hoàn cho Nhà nước; BOO (Build–Own–Operate): nhà đầu tư giữ quyền sở hữu và không chuyển giao.',
            hint: 'Đều là hợp đồng Đối tác Công tư cho dự án hạ tầng.',
          },
          {
            id: 'ibl_fc04_6',
            front: 'Điều khoản Ổn định Pháp luật (Stabilization Clause)',
            back: 'Điều khoản trong hợp đồng đầu tư/PPP bảo vệ cân bằng tài chính của dự án dài hạn khi pháp luật hoặc chính sách thuế của nước sở tại thay đổi bất lợi sau khi ký kết.',
            hint: 'Giúp giảm thiểu rủi ro chính trị (Political Risk) cho nhà đầu tư hạ tầng.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'ibl_i04_quiz',
      moduleId: 'ibl_m04',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 4: Hợp đồng Đầu tư Quốc tế (6 câu)',
      summary: 'Kiểm tra khả năng phân biệt FDI/FPI, chuẩn mực bảo hộ BITs/FTA và vận dụng lựa chọn cấu trúc hợp đồng JV, BCC, PPP/BOT.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'ibl_q04_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4: Hợp đồng Đầu tư Quốc tế',
            content: 'Đặc điểm pháp lý nào phân biệt rõ nhất Hợp đồng Hợp tác Kinh doanh (BCC) với Hợp đồng Liên doanh (JV)?',
            options: [
              { id: 'a', text: 'Hợp đồng BCC KHÔNG thành lập pháp nhân mới, trong khi Hợp đồng Liên doanh (JV) thành lập một pháp nhân mới độc lập' },
              { id: 'b', text: 'Hợp đồng BCC chỉ được ký giữa các cơ quan nhà nước với nhau' },
              { id: 'c', text: 'Hợp đồng JV không cho phép nhà đầu tư nước ngoài góp vốn bằng công nghệ' },
              { id: 'd', text: 'Hợp đồng BCC không chịu sự điều chỉnh của Luật Đầu tư nước sở tại' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Theo Luật Đầu tư và thông lệ quốc tế, BCC là hợp tác phân chia lợi nhuận/sản phẩm không lập pháp nhân, còn JV lập công ty liên doanh mới.',
          },
          {
            id: 'ibl_q04_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4: Hợp đồng Đầu tư Quốc tế',
            content: 'Trong các loại hợp đồng Đối tác Công tư (PPP) sau đây, loại nào yêu cầu nhà đầu tư xây dựng công trình, vận hành thu phí trong thời hạn thỏa thuận rồi chuyển giao KHÔNG bồi hoàn công trình cho Nhà nước khi hết hạn?',
            options: [
              { id: 'a', text: 'Hợp đồng BOT (Build – Operate – Transfer)' },
              { id: 'b', text: 'Hợp đồng BOO (Build – Own – Operate)' },
              { id: 'c', text: 'Hợp đồng O&M (Operate – Manage)' },
              { id: 'd', text: 'Hợp đồng mua bán hàng hóa FOB' },
            ],
            correctOptionIds: ['a'],
            explanation: 'BOT (Xây dựng – Kinh doanh – Chuyển giao) là mô hình chuẩn chuyển giao công trình không bồi hoàn cho Nhà nước khi kết thúc thời hạn vận hành.',
          },
          {
            id: 'ibl_q04_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4: Hợp đồng Đầu tư Quốc tế',
            content: 'Theo các Hiệp định Bảo hộ Đầu tư Song phương (BITs) và EVIPA, một biện pháp quốc hữu hóa hoặc tước quyền sở hữu tài sản của nhà đầu tư nước ngoài chỉ được coi là HỢP PHÁP khi thỏa mãn đầy đủ điều kiện nào?',
            options: [
              { id: 'a', text: 'Vì mục đích công cộng, không phân biệt đối xử, đúng trình tự pháp luật và bồi thường nhanh chóng, đầy đủ, hiệu quả theo giá trị thị trường' },
              { id: 'b', text: 'Chỉ cần có thông báo miệng của chính quyền địa phương' },
              { id: 'c', text: 'Bồi thường 10% giá trị sổ sách sau 20 năm' },
              { id: 'd', text: 'Chỉ áp dụng riêng với doanh nghiệp có vốn từ một quốc gia cụ thể' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Chuẩn mực Hull Formula và luật đầu tư quốc tế đòi hỏi đồng thời đủ cả 4 tiêu chí để tước quyền sở hữu được xem là hợp pháp.',
          },
          {
            id: 'ibl_q04_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4: Hợp đồng Đầu tư Quốc tế',
            content: 'Trong các FTA thế hệ mới (như EVIPA, CPTPP), vì sao quy định về "Quyền Quản lý của Nhà nước" (Right to Regulate) có ý nghĩa rất quan trọng đối với nước tiếp nhận đầu tư?',
            options: [
              { id: 'a', text: 'Khẳng định các biện pháp chính đáng, không phân biệt đối xử nhằm bảo vệ môi trường, sức khỏe cộng đồng và an toàn lao động KHÔNG bị coi là tước quyền sở hữu gián tiếp để nhà đầu tư đòi bồi thường' },
              { id: 'b', text: 'Cho phép nhà nước tùy tiện tịch thu tài sản nhà đầu tư mà không cần bồi thường' },
              { id: 'c', text: 'Cấm hoàn toàn nhà đầu tư nước ngoài chuyển lợi nhuận về nước' },
              { id: 'd', text: 'Xóa bỏ mọi hiệp định tránh đánh thuế hai lần' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Right to Regulate giúp cân bằng giữa bảo hộ nhà đầu tư và chủ quyền lập pháp bảo vệ lợi ích công cộng chính đáng của nước tiếp nhận đầu tư.',
          },
          {
            id: 'ibl_q04_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4: Hợp đồng Đầu tư Quốc tế',
            content: 'Hai tập đoàn (một ở Việt Nam, một ở Hàn Quốc) muốn góp vốn tỷ lệ 50/50 thành lập công ty liên doanh sản xuất linh kiện điện tử. Để phòng ngừa nguy cơ công ty bị tê liệt hoàn toàn khi hai bên bất đồng chiến lược sau 3 năm hoạt động, chuyên viên pháp chế cần đưa điều khoản nào vào Hợp đồng Liên doanh ngay từ đầu?',
            options: [
              { id: 'a', text: 'Điều khoản Phá vỡ Bế tắc (Deadlock Resolution Clause — như Escalation, Russian Roulette hoặc quyền mua/bán lại cổ phần theo định giá độc lập)' },
              { id: 'b', text: 'Điều khoản giao hàng theo Incoterms 2020 nhóm C' },
              { id: 'c', text: 'Điều khoản bảo hiểm hàng hải ICC (C)' },
              { id: 'd', text: 'Điều khoản cấm mọi cổ đông tham dự cuộc họp Hội đồng thành viên' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Liên doanh 50/50 có nguy cơ bế tắc biểu quyết rất cao; Deadlock Resolution Clause là van thoát hiểm bắt buộc trong thông lệ hợp đồng JV quốc tế.',
          },
          {
            id: 'ibl_q04_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4: Hợp đồng Đầu tư Quốc tế',
            content: 'Một quỹ đầu tư châu Âu muốn hợp tác với một doanh nghiệp Việt Nam trong 4 năm để cùng khai thác hệ thống kho lạnh và chia sẻ doanh thu theo tỷ lệ 60/40 nhưng KHÔNG muốn tốn thời gian lập và giải thể công ty mới. Hình thức hợp đồng đầu tư nào phù hợp nhất?',
            options: [
              { id: 'a', text: 'Hợp đồng Hợp tác Kinh doanh (BCC) kèm Ban Điều phối và điều khoản phân định rõ nghĩa vụ thuế, trách nhiệm với bên thứ ba' },
              { id: 'b', text: 'Hợp đồng BOT ký với Chính phủ' },
              { id: 'c', text: 'Hợp đồng vận tải hàng không theo Công ước Montreal' },
              { id: 'd', text: 'Hợp đồng mua bán cổ phiếu nhỏ lẻ FPI' },
            ],
            correctOptionIds: ['a'],
            explanation: 'BCC cho phép hợp tác kinh doanh và phân chia doanh thu/lợi nhuận trực tiếp mà không cần lập pháp nhân mới, rất phù hợp với dự án hợp tác có thời hạn 4 năm.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    {
      ...baseItem,
      id: 'ibl_i04_assign',
      moduleId: 'ibl_m04',
      itemType: 'ASSIGNMENT',
      title: 'Bài tập Thảo luận Nhóm (RUB011 — 10%): Rà soát & Sửa lỗi Hợp đồng Kinh doanh Quốc tế',
      summary:
        'Bài tập đánh giá thường xuyên theo Rubric RUB011 (trọng số 10%): làm việc nhóm phân tích tình huống hợp đồng mua bán hàng hóa / dịch vụ / đầu tư quốc tế, nhận diện rủi ro nguồn luật và đề xuất điều khoản sửa đổi.',
      contentText: `### Yêu cầu Bài tập Thảo luận Nhóm (RUB011 — 10% tổng điểm học phần)

- **Chuẩn đầu ra đánh giá:** CLO2, CLO3, CLO4
- **Mức dùng AI: AI-1 (Hỗ trợ có giới hạn & minh bạch):** Sinh viên được dùng AI để tra cứu thuật ngữ pháp lý tiếng Anh (Incoterms 2020, CISG 1980, GATS, BITs) hoặc rà soát lỗi chính tả, nhưng **bắt buộc tự phân tích điều luật áp dụng, tự soạn điều khoản sửa đổi** và ghi chú rõ phần có hỗ trợ AI ở cuối bài.
- **Đề bài tình huống:** Mỗi nhóm (4–5 sinh viên) chọn **01 trong 03 tình huống** sau và nộp **Báo cáo phân tích nhóm (3–4 trang A4)** kèm bảng phân công công việc:
  1. *Hợp đồng Mua bán Hàng hóa QT:* Doanh nghiệp Việt Nam xuất khẩu 100 tấn cà phê sang Đức, hợp đồng ghi "FOB Cảng Cát Lái" (không ghi năm Incoterms), không ghi điều khoản loại trừ hay áp dụng CISG, hàng đóng container bị cháy tại bãi CY trước khi tàu cập cảng.
  2. *Hợp đồng Dịch vụ Phần mềm QT:* Công ty công nghệ Việt Nam ký hợp đồng gia công ứng dụng (GATS Mode 1) cho đối tác Singapore nhưng thiếu điều khoản SOW/SLA, thiếu quy định chủ sở hữu mã nguồn (IP) và không ghi rõ bên chịu thuế nhà thầu.
  3. *Hợp đồng Đầu tư Liên doanh (JV):* Hai đối tác Việt Nam – Nhật Bản góp vốn 50/50 lập công ty liên doanh nhưng không có điều khoản Quyền phủ quyết (*Reserved Matters*) và cơ chế Phá vỡ bế tắc (*Deadlock*).
- **Yêu cầu sản phẩm nộp:**
  1. Xác định rõ **thứ bậc nguồn luật áp dụng** (Điều ước QT, Luật quốc gia, Tập quán thương mại).
  2. Chỉ ra ít nhất **03 lỗ hổng pháp lý / rủi ro tranh chấp** trong tình huống.
  3. Soạn thảo lại **03 điều khoản hợp đồng chuẩn mực** (song ngữ Việt – Anh khuyến khích) để bịt kín các lỗ hổng trên.`,
      config: {
        maxPoints: 10,
        rubric: [
          {
            criterion: 'Thái độ tham gia thảo luận & Phối hợp nhóm (RUB011)',
            weightPercent: 20,
            maxPoints: 2,
            description: 'Tích cực tham gia đầy đủ các buổi họp nhóm, lắng nghe phản biện và hoàn thành đúng hạn phần việc được phân công.',
          },
          {
            criterion: 'Kỹ năng thảo luận, lập luận pháp lý & Phân tích tình huống (RUB011)',
            weightPercent: 40,
            maxPoints: 4,
            description: 'Trình bày mạch lạc, biết viện dẫn đúng điều khoản CISG 1980 / Incoterms 2020 / GATS / Luật Đầu tư để bảo vệ quan điểm nhóm.',
          },
          {
            criterion: 'Chất lượng đóng góp & Điều khoản hợp đồng đề xuất (RUB011)',
            weightPercent: 40,
            maxPoints: 4,
            description: 'Nhận diện trúng 3 lỗ hổng cốt lõi, soạn được 3 điều khoản sửa đổi chặt chẽ, khả thi và minh bạch trích dẫn (tuân thủ AI-1).',
          },
        ],
      },
      estimatedMinutes: 60,
      sortOrder: 5,
    },

    // =========================================================================
    // CHƯƠNG 5: GIẢI QUYẾT TRANH CHẤP TRONG KDQT & TỔNG KẾT (7 items)
    // =========================================================================
    {
      ...baseItem,
      id: 'ibl_i05_art1',
      moduleId: 'ibl_m05',
      itemType: 'ARTICLE',
      title: 'Bài 5.1: Các Phương thức Giải quyết Tranh chấp KDQT — Thương lượng, Hòa giải & Tòa án Quốc gia',
      summary:
        'Khái niệm và phân loại tranh chấp kinh doanh quốc tế, phương thức ADR (Thương lượng & Hòa giải theo Công ước Singapore 2019), giải quyết tại Tòa án quốc gia và những rào cản về công nhận – thi hành bản án nước ngoài.',
      contentText: `## 1. Khái niệm, Đặc điểm & Phân loại Tranh chấp Kinh doanh Quốc tế

**Tranh chấp Kinh doanh Quốc tế (*International Business Disputes*)** là những mâu thuẫn, bất đồng về quyền và nghĩa vụ phát sinh giữa các chủ thể tham gia giao dịch kinh doanh có yếu tố nước ngoài (thương nhân với thương nhân, hoặc nhà đầu tư nước ngoài với chính phủ nước tiếp nhận đầu tư).

Đặc trưng nổi bật khiến tranh chấp kinh doanh quốc tế phức tạp gấp nhiều lần tranh chấp nội địa bao gồm:
- **Xung đột Thẩm quyền Tài phán (*Conflict of Jurisdictions*):** Tòa án của nhiều quốc gia cùng có thể tuyên bố có thẩm quyền xét xử.
- **Xung đột Pháp luật (*Conflict of Laws*):** Khó xác định dùng luật nước người bán, nước người mua hay điều ước quốc tế để xét xử.
- **Rào cản Ngôn ngữ, Chi phí và Đặc biệt là Khả năng Thi hành Phán quyết xuyên biên giới:** Thắng kiện trên giấy ở nước mình nhưng **không thi hành án được** tại nước nơi đối tác đặt tài sản là rủi ro tốn kém nhất trong thương mại quốc tế!

## 2. Phương thức Giải quyết Tranh chấp Thay thế (*ADR*): Thương lượng & Hòa giải

### A. Thương lượng (*Negotiation*)
Là phương thức hai bên trực tiếp ngồi lại đàm phán tìm giải pháp hài hòa mà không cần bên thứ ba can thiệp.
- **Ưu điểm:** Tiết kiệm tối đa chi phí và thời gian, bảo mật tuyệt đối bí mật kinh doanh, và **giữ gìn quan hệ đối tác lâu dài**.
- **Hạn chế:** Kết quả thương lượng chỉ dựa trên sự tự nguyện thực hiện; không có cơ chế cưỡng chế nhà nước nếu một bên bội tín.

### B. Hòa giải Thương mại (*Commercial Mediation*)
Là phương thức có sự tham gia của **Hòa giải viên trung lập (*Mediator*)** giúp các bên thu hẹp bất đồng và tự đạt được **Thỏa thuận hòa giải thành (*Settlement Agreement*)** (Hòa giải viên **không ra phán quyết áp đặt** như thẩm phán hay trọng tài viên).
- **Bước ngoặt toàn cầu — Công ước Singapore 2019 về Hòa giải (*Singapore Convention on Mediation*):** Cho phép thỏa thuận hòa giải thương mại quốc tế thành công được **công nhận và cưỡng chế thi hành trực tiếp** tại các quốc gia thành viên (tương tự cơ chế Công ước New York 1958 đối với trọng tài), giúp hòa giải ngày càng trở nên hấp dẫn trong chuỗi cung ứng toàn cầu.

## 3. Giải quyết Tranh chấp bằng Tòa án Quốc gia (*Litigation*)

**Tòa án Quốc gia** là cơ quan xét xử đại diện cho quyền lực tư pháp nhà nước, xét xử theo trình tự tố tụng chặt chẽ (thường gồm 2 cấp: Sơ thẩm và Phúc thẩm).

| Tiêu chí | Tòa án Quốc gia (*Litigation*) | Trọng tài Thương mại Quốc tế (*Arbitration*) |
| --- | --- | --- |
| **Nguyên tắc xét xử** | **Công khai** (nguy cơ lộ bí mật kinh doanh & ảnh hưởng uy tín thương hiệu). | **Xét xử kín & Bảo mật cao** (rất được doanh nghiệp ưa chuộng). |
| **Quyền chọn người xét xử** | Thẩm phán do Tòa án chỉ định. | Các bên **tự chọn Trọng tài viên** là chuyên gia đầu ngành. |
| **Cấp xét xử & Thời gian** | Nhiều cấp (Sơ thẩm, Phúc thẩm, Giám đốc thẩm) → dễ kéo dài nhiều năm. | **Chung thẩm 1 cấp duy nhất** (*Final and Binding*), không kháng cáo nội dung. |
| **Khả năng thi hành ở nước ngoài** | **Rất hạn chế** — phụ thuộc Hiệp định tương trợ tư pháp song phương hoặc nguyên tắc *Có đi có lại* (*Reciprocity*). | **Cực kỳ rộng rãi** — được công nhận và thi hành tại **hơn 170 quốc gia** theo **Công ước New York 1958**. |

> [!EXAMPLE]
> **Tình huống thực tiễn — Thách thức Thi hành Bản án Tòa án Xuyên biên giới:**
> Công ty X tại Việt Nam khởi kiện đối tác Y (có trụ sở và toàn bộ tài sản tại Mỹ) ra Tòa án Việt Nam và thắng kiện. Tuy nhiên, vì Việt Nam và Mỹ **chưa có Hiệp định tương trợ tư pháp về công nhận bản án dân sự/thương mại**, việc yêu cầu Tòa án Mỹ công nhận bản án của Tòa án Việt Nam gặp rào cản cực lớn và tốn kém gấp nhiều lần so với việc ngay từ đầu hai bên thỏa thuận chọn **Trọng tài Thương mại Quốc tế** (vì cả Việt Nam và Mỹ đều là thành viên Công ước New York 1958)!

> [!TIP]
> Trong hợp đồng kinh doanh quốc tế giá trị lớn, doanh nghiệp thường thiết kế **Điều khoản Giải quyết Tranh chấp Đa tầng (*Multi-tiered Dispute Resolution Clause*)**: Bước 1 **Thương lượng thiện chí (30 ngày)** → Bước 2 **Hòa giải** → Bước 3 **Trọng tài Thương mại Quốc tế** nếu hai bước đầu bất thành!
> Nguồn: UNCITRAL (Singapore Convention on Mediation 2019); OpenStax *Business Law I Essentials*; Phạm Duy Nghĩa (2015).

> [!WARNING]
> **Cẩn trọng với "Bẫy Thời hiệu Khởi kiện" khi Thương lượng kéo dài:** Một số đối tác cố tình kéo dài thời gian thương lượng thiện chí để làm hết **thời hiệu khởi kiện** (ví dụ: 2 năm theo Luật Thương mại Việt Nam hoặc 1 năm theo Quy tắc Hague-Visby về vận tải biển). Luôn theo dõi sát mốc thời hiệu và gửi thông báo bảo lưu quyền khởi kiện kịp thời!`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 0,
    },
    {
      ...baseItem,
      id: 'ibl_i05_art2',
      moduleId: 'ibl_m05',
      itemType: 'ARTICLE',
      title: 'Bài 5.2: Trọng tài Thương mại Quốc tế, Công ước New York 1958 & Cơ chế Giải quyết Tranh chấp Đầu tư (ISDS / ICSID)',
      summary:
        'Phân loại Trọng tài Quy chế vs Trọng tài Vụ việc (Ad-hoc), nguyên tắc thẩm quyền và độc lập của điều khoản trọng tài, Công ước New York 1958 (7 căn cứ từ chối công nhận tại Điều V) và cơ chế ISDS/ICSID.',
      contentText: `## 1. Trọng tài Thương mại Quốc tế (*International Commercial Arbitration*)

**Trọng tài Thương mại Quốc tế** là phương thức giải quyết tranh chấp phổ biến số 1 trong hợp đồng xuất nhập khẩu, vận tải và liên doanh xuyên biên giới, được vận hành trên cơ sở **Thỏa thuận Trọng tài (*Arbitration Agreement*)** hợp pháp giữa các bên.

### Phân loại 2 Hình thức Trọng tài:
1. **Trọng tài Quy chế (*Institutional Arbitration*):** Giải quyết tại một trung tâm trọng tài thường trực theo bộ quy tắc tố tụng có sẵn và có ban thư ký hỗ trợ hành chính — điển hình là **ICC** (Paris), **SIAC** (Singapore), **HKIAC** (Hồng Kông), **LCIA** (Luân Đôn) và **VIAC** (Trung tâm Trọng tài Quốc tế Việt Nam).
2. **Trọng tài Vụ việc (*Ad-hoc Arbitration*):** Các bên tự lập Hội đồng trọng tài riêng để xử một vụ việc cụ thể (thường áp dụng **Quy tắc Trọng tài UNCITRAL**), sau khi ra phán quyết thì hội đồng tự giải tán.

### Hai Nguyên tắc Pháp lý Nền tảng của Tố tụng Trọng tài:
- **Tính Độc lập của Điều khoản Trọng tài (*Doctrine of Separability*):** Điều khoản trọng tài tồn tại độc lập với hợp đồng chính — ngay cả khi hợp đồng mua bán bị tuyên vô hiệu hoặc bị hủy bỏ, điều khoản trọng tài **vẫn còn nguyên hiệu lực** để Hội đồng trọng tài giải quyết hậu quả pháp lý!
- **Nguyên tắc Trọng tài tự quyết Thẩm quyền (*Kompetenz-Kompetenz*):** Hội đồng trọng tài có quyền tự xem xét và quyết định về chính thẩm quyền xét xử của mình khi một bên phản đối hiệu lực thỏa thuận trọng tài.
- **Tầm quan trọng của "Địa điểm Trọng tài" (*Seat of Arbitration*):** Không chỉ là nơi họp vật lý, *Seat of Arbitration* quyết định **Luật tố tụng trọng tài (*Lex Arbitri*)** và Tòa án quốc gia nào có quyền giám sát hoặc hủy phán quyết trọng tài!

## 2. Công ước New York 1958 về Công nhận và Cho thi hành Phán quyết Trọng tài Nước ngoài

**Công ước New York năm 1958** (hơn 170 quốc gia thành viên, bao gồm Việt Nam từ 1995) là "xương sống" của toàn bộ hệ thống thương mại quốc tế hiện đại. Công ước buộc tòa án các nước thành viên phải công nhận và cho thi hành phán quyết trọng tài nước ngoài mà **KHÔNG được xét xử lại nội dung vụ án (*No Review on the Merits*)**.

Tòa án nước thi hành án **chỉ được từ chối công nhận** nếu chứng minh thuộc **7 căn cứ hữu hạn tại Điều V Công ước New York 1958**:
1. Các bên thiếu năng lực hành vi hoặc thỏa thuận trọng tài vô hiệu (Điều V.1.a).
2. **Vi phạm quyền được thông báo và trình bày (*Due Process*):** Bên phải thi hành không được thông báo hợp lệ về việc chỉ định trọng tài viên hoặc không thể trình bày vụ việc (Điều V.1.b).
3. Phán quyết vượt quá phạm vi thỏa thuận trọng tài (*Ultra Petita* — Điều V.1.c).
4. Thành phần Hội đồng trọng tài hoặc thủ tục tố tụng sai khác với thỏa thuận các bên (Điều V.1.d).
5. Phán quyết chưa có hiệu lực ràng buộc hoặc đã bị hủy tại nước nơi phán quyết được tuyên (Điều V.1.e).
6. Tranh chấp không thuộc thẩm quyền giải quyết của trọng tài theo luật nước thi hành án (Điều V.2.a).
7. Việc công nhận và thi hành **trái với Trật tự Công cộng (*Public Policy* / Nguyên tắc cơ bản của pháp luật)** của nước thi hành án (Điều V.2.b).

## 3. Cơ chế Giải quyết Tranh chấp giữa Nhà đầu tư và Nhà nước (*ISDS* & *ICSID*)

Khi nhà đầu tư nước ngoài xảy ra tranh chấp với **Chính phủ nước tiếp nhận đầu tư** (ví dụ: bị thu hồi giấy phép trái phép hoặc vi phạm chuẩn mực FET trong BIT/FTA), nhà đầu tư có quyền sử dụng cơ chế **Giải quyết Tranh chấp Nhà đầu tư – Nhà nước (*Investor–State Dispute Settlement — ISDS*)**:
- **Trung tâm Quốc tế về Giải quyết Tranh chấp Đầu tư (*ICSID* — trực thuộc Ngân hàng Thế giới, Công ước Washington 1965):** Có cơ chế khép kín đặc biệt — phán quyết ICSID có hiệu lực bắt buộc như bản án cuối cùng của tòa án tối cao tại mọi nước thành viên mà **không cần qua thủ tục công nhận theo Công ước New York 1958**!
- **Xu hướng cải cách (như Tòa án Đầu tư Thường trực trong EVIPA):** Nhằm tăng tính minh bạch, chuẩn mực đạo đức thẩm phán và có cơ chế phúc thẩm cho các vụ kiện đầu tư quốc tế.

> [!EXAMPLE]
> **Tình huống thực tiễn — Tránh "Điều khoản Trọng tài Bệnh lý" (*Pathological Arbitration Clause*):**
> Một hợp đồng xuất khẩu của doanh nghiệp Việt Nam ghi ngắn gọn: *"Mọi tranh chấp sẽ được giải quyết bằng trọng tài tại Singapore hoặc Tòa án TP.HCM"*. Đây là một **điều khoản trọng tài bệnh lý** (vừa chọn trọng tài vừa chọn tòa án, lại không ghi tên trung tâm SIAC hay quy tắc tố tụng), khiến hai bên mất hàng năm tranh cãi về thẩm quyền trước khi vào được nội dung vụ án! Điều khoản chuẩn mẫu VIAC/SIAC phải chỉ rõ: **(1) Tên Trung tâm trọng tài duy nhất**, **(2) Địa điểm trọng tài (*Seat*)**, **(3) Số lượng trọng tài viên (1 hoặc 3)**, và **(4) Ngôn ngữ trọng tài**.

> [!TIP]
> Nhớ nguyên tắc vàng **4 Yếu tố của một Điều khoản Trọng tài Chuẩn Quốc tế**: (1) *Trung tâm & Quy tắc* (VIAC / SIAC / ICC), (2) *Địa điểm trọng tài (Seat)*, (3) *Số lượng trọng tài viên (1 hoặc 3)*, và (4) *Ngôn ngữ tố tụng* — đồng thời luôn tôn trọng trung thực thủ tục thông báo (*Due Process*) để phán quyết không bị từ chối thi hành theo Điều V Công ước New York 1958!
> Nguồn: UNCITRAL (New York Convention 1958); ICSID Convention (World Bank); Phạm Duy Nghĩa (2015), *Giáo trình Luật Kinh tế*.

> [!WARNING]
> **Cẩn trọng với Căn cứ "Trật tự Công cộng" (*Public Policy* — Điều V.2.b):** Dù Công ước New York 1958 rất thân thiện với thi hành phán quyết trọng tài, Tòa án Việt Nam (theo Bộ luật Tố tụng Dân sự 2015) vẫn có quyền từ chối công nhận phán quyết trọng tài nước ngoài nếu việc thi hành **trái với các nguyên tắc cơ bản của pháp luật Việt Nam** (ví dụ: hợp đồng có dấu hiệu hối lộ, vi phạm thủ tục triệu tập hợp lệ, hoặc áp dụng chế tài phạt vượt chuẩn trái luật định bắt buộc).`,
      config: {},
      estimatedMinutes: 25,
      sortOrder: 1,
    },
    {
      ...baseItem,
      id: 'ibl_i05_vid',
      moduleId: 'ibl_m05',
      itemType: 'VIDEO',
      title: 'Video Học thuật Chương 5: Trọng tài Thương mại Quốc tế & Công ước New York 1958 (Lex Animata)',
      summary:
        'Video trực quan từ Lex Animata Law Visualized giải thích bản chất Trọng tài thương mại quốc tế, thỏa thuận trọng tài, địa điểm trọng tài (Seat) và sức mạnh thi hành toàn cầu của Công ước New York 1958.',
      contentText: '',
      externalUrl: 'https://www.youtube.com/watch?v=9dUi_phYXrY',
      config: {},
      estimatedMinutes: 9,
      sortOrder: 2,
    },
    {
      ...baseItem,
      id: 'ibl_i05_fc',
      moduleId: 'ibl_m05',
      itemType: 'FLASHCARDS',
      title: 'Flashcards Chương 5: Giải quyết Tranh chấp, Trọng tài QT & Công ước New York 1958 (6 thẻ)',
      summary: 'Ôn nhanh 6 khái niệm cốt lõi: Công ước Singapore 2019, Separability, Kompetenz-Kompetenz, Seat of Arbitration, Điều V Công ước New York 1958 và ISDS/ICSID.',
      contentText: '',
      config: {
        flashcards: [
          {
            id: 'ibl_fc05_1',
            front: 'Công ước Singapore 2019 về Hòa giải (Singapore Convention)',
            back: 'Điều ước quốc tế của UNCITRAL tạo cơ chế công nhận và cưỡng chế thi hành trực tiếp xuyên biên giới đối với các thỏa thuận hòa giải thương mại quốc tế thành công.',
            hint: 'Được ví như "Công ước New York" của lĩnh vực hòa giải thương mại.',
          },
          {
            id: 'ibl_fc05_2',
            front: 'Nguyên tắc Độc lập của Điều khoản Trọng tài (Separability)',
            back: 'Điều khoản trọng tài độc lập với hợp đồng chính; ngay cả khi hợp đồng chính bị vô hiệu hoặc bị hủy, điều khoản trọng tài vẫn có hiệu lực để giải quyết tranh chấp.',
            hint: 'Ngăn một bên tuyên bố hợp đồng vô hiệu để né tránh thẩm quyền trọng tài.',
          },
          {
            id: 'ibl_fc05_3',
            front: 'Nguyên tắc Kompetenz-Kompetenz',
            back: 'Hội đồng trọng tài có thẩm quyền tự xem xét và quyết định về chính thẩm quyền xét xử của mình khi có khiếu nại về hiệu lực thỏa thuận trọng tài.',
            hint: 'Giúp quá trình tố tụng trọng tài không bị đình trệ ngay từ đầu.',
          },
          {
            id: 'ibl_fc05_4',
            front: 'Ý nghĩa pháp lý của Địa điểm Trọng tài (Seat of Arbitration)',
            back: 'Xác định Luật tố tụng trọng tài (Lex Arbitri) và Tòa án quốc gia có thẩm quyền giám sát hoặc xem xét yêu cầu hủy phán quyết trọng tài — không chỉ là nơi họp vật lý.',
            hint: 'Phải phân biệt rõ Seat of Arbitration với Venue (địa điểm họp).',
          },
          {
            id: 'ibl_fc05_5',
            front: 'Nguyên tắc cốt lõi của Công ước New York 1958 (Điều V)',
            back: 'Tòa án nước thi hành án KHÔNG được xét xử lại nội dung vụ án; chỉ được từ chối công nhận phán quyết trọng tài nước ngoài dựa trên 7 căn cứ hữu hạn tại Điều V (như vi phạm Due Process, trái Public Policy).',
            hint: 'Hơn 170 quốc gia thành viên, tạo ưu thế thi hành vượt trội so với bản án tòa án.',
          },
          {
            id: 'ibl_fc05_6',
            front: 'Cơ chế ISDS & Trung tâm ICSID (Công ước Washington 1965)',
            back: 'Cơ chế giải quyết tranh chấp giữa Nhà đầu tư nước ngoài và Nhà nước tiếp nhận đầu tư (ISDS); phán quyết ICSID có hiệu lực cưỡng chế trực tiếp tại mọi nước thành viên mà không cần qua Công ước New York 1958.',
            hint: 'Trực thuộc Ngân hàng Thế giới (World Bank).',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 3,
    },
    {
      ...baseItem,
      id: 'ibl_i05_quiz',
      moduleId: 'ibl_m05',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz Chương 5: Giải quyết Tranh chấp trong Kinh doanh Quốc tế (6 câu)',
      summary: 'Kiểm tra hiểu biết về ADR, Tòa án vs Trọng tài, Separability, Công ước New York 1958 và cơ chế ISDS/ICSID.',
      contentText: '',
      config: {
        timeLimitMinutes: 10,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'ibl_q05_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5: Giải quyết Tranh chấp KDQT',
            content: 'Điều ước quốc tế nào là nền tảng pháp lý giúp phán quyết Trọng tài Thương mại Quốc tế được công nhận và cho thi hành tại hơn 170 quốc gia trên thế giới?',
            options: [
              { id: 'a', text: 'Công ước New York năm 1958' },
              { id: 'b', text: 'Công ước Viên CISG 1980' },
              { id: 'c', text: 'Hiệp định Chống bán phá giá ADA' },
              { id: 'd', text: 'Quy tắc Incoterms 2020' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Công ước New York 1958 về công nhận và cho thi hành phán quyết trọng tài nước ngoài là nền tảng thi hành phán quyết rộng rãi nhất toàn cầu.',
          },
          {
            id: 'ibl_q05_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5: Giải quyết Tranh chấp KDQT',
            content: 'Nguyên tắc "Tính Độc lập của Điều khoản Trọng tài" (Doctrine of Separability) có ý nghĩa gì?',
            options: [
              { id: 'a', text: 'Ngay cả khi hợp đồng chính bị tuyên vô hiệu hoặc bị hủy bỏ, điều khoản trọng tài trong hợp đồng đó vẫn giữ nguyên hiệu lực để giải quyết tranh chấp' },
              { id: 'b', text: 'Điều khoản trọng tài chỉ có hiệu lực khi viết bằng tiếng Pháp' },
              { id: 'c', text: 'Khi hợp đồng chính chấm dứt thì thỏa thuận trọng tài tự động bị hủy theo' },
              { id: 'd', text: 'Trọng tài viên không được phép đọc nội dung hợp đồng chính' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Separability tách biệt hiệu lực của thỏa thuận trọng tài khỏi số phận pháp lý của hợp đồng chính.',
          },
          {
            id: 'ibl_q05_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5: Giải quyết Tranh chấp KDQT',
            content: 'Vì sao khi doanh nghiệp Việt Nam ký hợp đồng xuất khẩu giá trị lớn với đối tác tại Mỹ hoặc châu Âu, các luật sư thường khuyến nghị chọn Trọng tài Thương mại Quốc tế thay vì Tòa án Quốc gia?',
            options: [
              { id: 'a', text: 'Phán quyết trọng tài xét xử kín (bảo mật), chung thẩm 1 cấp và dễ dàng được công nhận – thi hành tại hơn 170 nước theo Công ước New York 1958' },
              { id: 'b', text: 'Trọng tài luôn hoàn toàn miễn phí và không cần thỏa thuận trước' },
              { id: 'c', text: 'Trọng tài cho phép kháng cáo lên 5 cấp xét xử khác nhau' },
              { id: 'd', text: 'Tòa án quốc gia bị cấm xét xử mọi tranh chấp thương mại' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tính bảo mật, quyền chọn chuyên gia, tính chung thẩm và khả năng thi hành toàn cầu theo Công ước New York 1958 là 4 ưu thế vượt trội của trọng tài.',
          },
          {
            id: 'ibl_q05_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5: Giải quyết Tranh chấp KDQT',
            content: 'Theo Điều V Công ước New York 1958, khi xem xét đơn yêu cầu công nhận và cho thi hành một phán quyết trọng tài nước ngoài, Tòa án quốc gia thi hành án KHÔNG được làm điều nào sau đây?',
            options: [
              { id: 'a', text: 'Xét xử lại nội dung vụ tranh chấp (Review on the Merits) để thay thế nhận định đúng – sai của Hội đồng trọng tài' },
              { id: 'b', text: 'Kiểm tra xem bên phải thi hành có được thông báo hợp lệ về tố tụng trọng tài hay không (Due Process)' },
              { id: 'c', text: 'Kiểm tra xem việc công nhận có trái với trật tự công cộng (Public Policy) hay không' },
              { id: 'd', text: 'Kiểm tra xem phán quyết có vượt quá phạm vi thỏa thuận trọng tài hay không' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Công ước New York 1958 nghiêm cấm tòa án thi hành án xét xử lại nội dung vụ án; tòa chỉ được kiểm tra 7 căn cứ hình thức/thủ tục và trật tự công cộng tại Điều V.',
          },
          {
            id: 'ibl_q05_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5: Giải quyết Tranh chấp KDQT',
            content: 'Trong hợp đồng mua bán máy móc, hai bên ghi: "Mọi tranh chấp phát sinh sẽ được giải quyết bằng trọng tài tại Việt Nam hoặc Tòa án Singapore". Khi tranh chấp nổ ra, chuyên viên pháp chế đánh giá điều khoản này thế nào?',
            options: [
              { id: 'a', text: 'Là Điều khoản trọng tài bệnh lý (Pathological Clause) vì vừa chỉ định trọng tài vừa chỉ định tòa án và không ghi rõ trung tâm/quy tắc trọng tài, gây tranh cãi thẩm quyền kéo dài' },
              { id: 'b', text: 'Là điều khoản chuẩn mực quốc tế tối ưu nhất của ICC' },
              { id: 'c', text: 'Tự động chuyển vụ án lên Tòa án Công lý Quốc tế (ICJ)' },
              { id: 'd', text: 'Buộc hai bên phải giải quyết bằng biện pháp tự vệ WTO' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Điều khoản mập mờ, xung đột giữa trọng tài và tòa án mà không nêu tên tổ chức trọng tài là ví dụ kinh điển của Pathological Arbitration Clause.',
          },
          {
            id: 'ibl_q05_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5: Giải quyết Tranh chấp KDQT',
            content: 'Một nhà đầu tư châu Âu bị chính phủ nước sở tại (thành viên Công ước Washington 1965 và có ký BIT với nước nhà đầu tư) thu hồi giấy phép dự án năng lượng tùy tiện không bồi thường. Nhà đầu tư muốn khởi kiện quốc tế để đòi bồi thường. Cơ chế nào được thiết kế riêng cho loại tranh chấp này?',
            options: [
              { id: 'a', text: 'Cơ chế giải quyết tranh chấp Nhà đầu tư – Nhà nước (ISDS) tại Trung tâm ICSID theo BIT và Công ước Washington 1965' },
              { id: 'b', text: 'Khiếu nại theo Quy tắc Incoterms 2020 tại Phòng Thương mại Quốc tế' },
              { id: 'c', text: 'Yêu cầu áp dụng Tổn thất chung (General Average) trong bảo hiểm hàng hải' },
              { id: 'd', text: 'Áp dụng Điều 19 Công ước Viên CISG 1980 về chào hàng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tranh chấp giữa nhà đầu tư nước ngoài và Chính phủ nước tiếp nhận đầu tư về vi phạm cam kết bảo hộ BIT thuộc phạm vi điều chỉnh của ISDS / ICSID.',
          },
        ],
      },
      estimatedMinutes: 10,
      sortOrder: 4,
    },
    {
      ...baseItem,
      id: 'ibl_i05_assign',
      moduleId: 'ibl_m05',
      itemType: 'ASSIGNMENT',
      title: 'Bài tập Giữa kỳ — Thuyết trình Nhóm (RUB018b — 20%): Mô phỏng Phiên Trọng tài & Tranh tụng Pháp lý KDQT',
      summary:
        'Đánh giá giữa kỳ trọng số 20% theo Rubric RUB018b (5 tiêu chí = 100%): thuyết trình & mô phỏng giải quyết một vụ tranh chấp kinh doanh quốc tế (Mua bán CISG / Vận tải – Bảo hiểm / Đầu tư ISDS).',
      contentText: `### Yêu cầu Bài tập Giữa kỳ — Thuyết trình Nhóm (RUB018b — 20% tổng điểm học phần)

- **Chuẩn đầu ra đánh giá:** CLO2, CLO3, CLO4, CLO5
- **Mức dùng AI: AI-1 (Hỗ trợ có giới hạn & minh bạch):** Nhóm được dùng AI để tìm án lệ công khai (UNCITRAL CLOUT, WTO Disputes, ICSID Cases) hoặc hỗ trợ bố cục slide, nhưng **toàn bộ lập luận pháp lý, trích dẫn điều khoản và phần hỏi – đáp bảo vệ trực tiếp** phải do thành viên nhóm thực hiện và chịu trách nhiệm.
- **Đề bài:** Mỗi nhóm (4–5 sinh viên) chọn **01 vụ tranh chấp kinh doanh quốc tế thực tiễn hoặc giả định** thuộc một trong 3 chủ đề:
  1. *Tranh chấp Hợp đồng Mua bán Hàng hóa QT:* Tranh cãi về Vi phạm cơ bản (Điều 25), thông báo lỗi (Điều 39) và Miễn trách (Điều 79 CISG 1980) kèm Incoterms 2020.
  2. *Tranh chấp Vận tải & Bảo hiểm Hàng hải:* Tổn thất hàng hóa trên biển, trách nhiệm hãng tàu theo Vận đơn B/L và phạm vi bồi thường ICC (A)/(C) – Tổn thất chung.
  3. *Tranh chấp Đầu tư & Trọng tài QT:* Xem xét công nhận phán quyết trọng tài nước ngoài theo Điều V Công ước New York 1958 hoặc vụ kiện ISDS theo BIT/EVIPA.
- **Sản phẩm nộp & Trình bày (12–15 phút/nhóm):**
  - Bộ Slide thuyết trình (10–14 slide) tóm tắt sự kiện pháp lý, nguồn luật áp dụng, lập luận của Nguyên đơn – Bị đơn, phán quyết/khuyến nghị phòng ngừa rủi ro và bài học đạo đức kinh doanh (CLO5).`,
      config: {
        maxPoints: 10,
        rubric: [
          {
            criterion: 'Hình thức & Bố cục Slide thuyết trình (RUB018b)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Slide rõ ràng, chuyên nghiệp, sơ đồ hóa dòng sự kiện pháp lý và điều khoản luật trực quan, không sai chính tả thuật ngữ.',
          },
          {
            criterion: 'Nội dung Pháp lý, Nguồn luật & Án lệ (RUB018b)',
            weightPercent: 35,
            maxPoints: 3.5,
            description: 'Xác định chính xác thứ bậc nguồn luật, viện dẫn đúng điều khoản CISG/Incoterms/GATS/BITs/New York 1958 và khuyến nghị phòng ngừa sắc bén (tuân thủ AI-1).',
          },
          {
            criterion: 'Hỗ trợ kỹ thuật & Tài liệu minh họa (RUB018b)',
            weightPercent: 15,
            maxPoints: 1.5,
            description: 'Chuẩn bị tốt bảng trích điều khoản hợp đồng, sơ đồ quy trình tố tụng hoặc tài liệu phát tay/minh chứng án lệ hỗ trợ người nghe.',
          },
          {
            criterion: 'Kỹ năng thuyết trình, Tranh tụng & Phản biện Q&A (RUB018b)',
            weightPercent: 25,
            maxPoints: 2.5,
            description: 'Phong thái tự tin, lập luận sắc bén, phối hợp nhóm ăn ý và trả lời thuyết phục câu hỏi phản biện từ giảng viên và lớp.',
          },
          {
            criterion: 'Quản lý thời gian thuyết trình (RUB018b)',
            weightPercent: 10,
            maxPoints: 1,
            description: 'Phân bổ thời lượng hợp lý giữa các thành viên và hoàn thành đúng khung 12–15 phút quy định.',
          },
        ],
      },
      estimatedMinutes: 90,
      sortOrder: 5,
    },
    {
      ...baseItem,
      id: 'ibl_i05_final_quiz',
      moduleId: 'ibl_m05',
      itemType: 'PRACTICE_QUIZ',
      title: 'Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 5 Chương • 20 phút • Đạt ≥ 60%)',
      summary:
        'Bài kiểm tra tổng hợp có tính giờ chuẩn VNEconomics LMS v2.2 bao phủ trọn vẹn 5 Chương học phần Luật Kinh doanh Quốc tế (077872): WTO & Nguồn luật, CISG 1980 & Incoterms 2020, GATS – Vận tải – Bảo hiểm, Đầu tư QT và Giải quyết tranh chấp.',
      contentText: '',
      config: {
        timeLimitMinutes: 20,
        passPercent: 60,
        shuffleQuestions: true,
        questions: [
          {
            id: 'ibl_qf_1',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 1: Cơ bản về Luật KDQT',
            content: 'Nguyên tắc nào của WTO yêu cầu hàng hóa nhập khẩu sau khi đã thông quan hợp pháp phải được đối xử về thuế nội địa và quy định bán hàng không kém thuận lợi hơn hàng sản xuất trong nước?',
            options: [
              { id: 'a', text: 'Nguyên tắc Đãi ngộ Quốc gia (National Treatment — NT)' },
              { id: 'b', text: 'Nguyên tắc Tối huệ quốc (MFN)' },
              { id: 'c', text: 'Hiệp định Chống bán phá giá (ADA)' },
              { id: 'd', text: 'Nguyên tắc Tự do hợp đồng' },
            ],
            correctOptionIds: ['a'],
            explanation: 'NT (Điều III GATT) cấm phân biệt đối xử giữa hàng ngoại đã thông quan và hàng nội địa tương tự.',
          },
          {
            id: 'ibl_qf_2',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 1: Cơ bản về Luật KDQT',
            content: 'Trong 4 loại nguồn luật kinh doanh quốc tế, nguồn nào KHÔNG tự động có hiệu lực bắt buộc mà chỉ ràng buộc khi các bên dẫn chiếu rõ trong hợp đồng hoặc là thói quen thương mại đã hình thành giữa hai bên?',
            options: [
              { id: 'a', text: 'Tập quán Thương mại Quốc tế (như Incoterms 2020, UCP 600)' },
              { id: 'b', text: 'Quy phạm mệnh lệnh về thuế quan và hải quan quốc gia' },
              { id: 'c', text: 'Điều ước quốc tế đã được quốc gia phê chuẩn không bảo lưu' },
              { id: 'd', text: 'Luật Hình sự của nước sở tại' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Tập quán thương mại quốc tế mang tính tùy nghi, chỉ trở thành bắt buộc khi được các bên dẫn chiếu vào hợp đồng.',
          },
          {
            id: 'ibl_qf_3',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 1: Cơ bản về Luật KDQT',
            content: 'Ngành thép nội địa nước A chịu thiệt hại nghiêm trọng do lượng thép nhập khẩu từ tất cả các nước tăng đột biến 250% trong 1 năm, dù các nhà xuất khẩu nước ngoài không hề bán phá giá hay nhận trợ cấp. Chính phủ A có thể áp dụng biện pháp phòng vệ nào hợp pháp theo WTO?',
            options: [
              { id: 'a', text: 'Biện pháp Tự vệ Thương mại theo Hiệp định SA (áp dụng trên cơ sở MFN cho mọi nguồn nhập khẩu)' },
              { id: 'b', text: 'Thuế chống bán phá giá theo Hiệp định ADA' },
              { id: 'c', text: 'Thuế chống trợ cấp theo Hiệp định SCM' },
              { id: 'd', text: 'Cấm nhập khẩu vĩnh viễn chỉ riêng một quốc gia' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Hiệp định Tự vệ (SA) được thiết kế riêng cho trường hợp nhập khẩu tăng đột biến gây thiệt hại nghiêm trọng mà không cần có hành vi thương mại không lành mạnh.',
          },
          {
            id: 'ibl_qf_4',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 2: Hợp đồng Mua bán Hàng hóa QT',
            content: 'Theo Điều 1 Công ước Viên CISG 1980, tiêu chí cốt lõi để xác định một hợp đồng mua bán hàng hóa có tính quốc tế là gì?',
            options: [
              { id: 'a', text: 'Các bên ký kết có trụ sở thương mại đặt tại các quốc gia khác nhau' },
              { id: 'b', text: 'Người đại diện ký hợp đồng mang quốc tịch khác nhau' },
              { id: 'c', text: 'Hợp đồng được thanh toán bằng đồng USD' },
              { id: 'd', text: 'Hàng hóa phải vận chuyển bằng đường hàng không' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Điều 1 CISG lấy trụ sở thương mại (Place of Business) tại các quốc gia khác nhau làm tiêu chí duy nhất, không xét quốc tịch.',
          },
          {
            id: 'ibl_qf_5',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 2: Hợp đồng Mua bán Hàng hóa QT',
            content: 'Vì sao hợp đồng mua bán hàng hóa quốc tế giữa doanh nghiệp Việt Nam và doanh nghiệp Pháp (cả hai đều là thành viên CISG) KHÔNG được giao kết chỉ bằng lời nói?',
            options: [
              { id: 'a', text: 'Vì Việt Nam đã tuyên bố bảo lưu Điều 96 CISG, bắt buộc hình thức văn bản (hoặc thông điệp dữ liệu tương đương)' },
              { id: 'b', text: 'Vì CISG 1980 cấm mọi hợp đồng bằng lời nói trên toàn cầu' },
              { id: 'c', text: 'Vì Pháp không phải là thành viên CISG' },
              { id: 'd', text: 'Vì Incoterms 2020 cấm giao kết hợp đồng bằng email' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Khi gia nhập CISG, Việt Nam đã bảo lưu Điều 11 và Điều 29 theo Điều 96, yêu cầu hợp đồng phải lập bằng văn bản.',
          },
          {
            id: 'ibl_qf_6',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 2: Hợp đồng Mua bán Hàng hóa QT',
            content: 'Theo điều kiện CIF Cảng Rotterdam (Incoterms 2020), hàng đã được xếp an toàn lên tàu tại Cảng Hải Phòng và người bán đã mua bảo hiểm mức tối thiểu ICC (C). Giữa đường tàu gặp bão làm ướt hỏng hàng. Ai chịu rủi ro mất mát hàng hóa và ai đi đòi bồi thường bảo hiểm?',
            options: [
              { id: 'a', text: 'Người mua chịu rủi ro (vì rủi ro đã chuyển tại cảng đi Hải Phòng) và chính Người mua cầm chứng thư bảo hiểm để khiếu nại công ty bảo hiểm' },
              { id: 'b', text: 'Người bán chịu mọi rủi ro cho đến tận cảng Rotterdam' },
              { id: 'c', text: 'Người bán phải giao lại miễn phí lô hàng mới hoàn toàn' },
              { id: 'd', text: 'Hợp đồng tự động vô hiệu theo Điều 4 CISG' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Trong nhóm C (CIF/CFR), người bán trả cước và bảo hiểm đến cảng đích nhưng điểm chuyển giao rủi ro vẫn nằm tại cảng xếp hàng đi!',
          },
          {
            id: 'ibl_qf_7',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 3: Hợp đồng Dịch vụ, Vận tải & Bảo hiểm',
            content: 'Việc sinh viên Việt Nam sang Úc du học hoặc du khách châu Âu sang Việt Nam nghỉ dưỡng thuộc phương thức cung ứng dịch vụ nào theo Hiệp định GATS (WTO)?',
            options: [
              { id: 'a', text: 'Mode 2 — Tiêu dùng ở nước ngoài (Consumption Abroad)' },
              { id: 'b', text: 'Mode 1 — Cung ứng qua biên giới' },
              { id: 'c', text: 'Mode 3 — Hiện diện thương mại' },
              { id: 'd', text: 'Mode 4 — Hiện diện thể nhân' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Người tiêu dùng di chuyển sang lãnh thổ nước cung ứng để sử dụng dịch vụ là Mode 2 (Consumption Abroad).',
          },
          {
            id: 'ibl_qf_8',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 3: Hợp đồng Dịch vụ, Vận tải & Bảo hiểm',
            content: 'Điểm cải tiến nổi bật của Quy tắc Hamburg 1978 so với Quy tắc Hague-Visby 1968 trong vận tải biển quốc tế là gì?',
            options: [
              { id: 'a', text: 'Xóa bỏ quyền miễn trách "lỗi hàng vận" (Nautical Fault) của người chuyên chở và mở rộng thời hạn trách nhiệm bảo vệ chủ hàng tốt hơn' },
              { id: 'b', text: 'Miễn hoàn toàn mọi trách nhiệm bồi thường cho hãng tàu' },
              { id: 'c', text: 'Chỉ áp dụng cho vận tải hàng không dân dụng' },
              { id: 'd', text: 'Cấm phát hành vận đơn đường biển bản gốc' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Hamburg 1978 nghiêng về bảo vệ chủ hàng hơn khi bỏ miễn trách lỗi hàng vận và nâng hạn mức bồi thường SDR.',
          },
          {
            id: 'ibl_qf_9',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 3: Hợp đồng Dịch vụ, Vận tải & Bảo hiểm',
            content: 'Một chủ hàng cố tình khai báo sai lô hàng hóa chất dễ cháy thành "hàng gia dụng thông thường" để được mua phí bảo hiểm hàng hải rẻ hơn. Khi tàu xảy ra hỏa hoạn, công ty bảo hiểm phát hiện sự gian dối và từ chối bồi thường. Công ty bảo hiểm dựa trên nguyên tắc nào?',
            options: [
              { id: 'a', text: 'Nguyên tắc Trung thực Tuyệt đối (Utmost Good Faith — Uberrimae Fidei)' },
              { id: 'b', text: 'Nguyên tắc Đãi ngộ Tối huệ quốc (MFN)' },
              { id: 'c', text: 'Nguyên tắc Độc lập điều khoản trọng tài (Separability)' },
              { id: 'd', text: 'Nguyên tắc Hình ảnh phản chiếu (Mirror Image Rule)' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Vi phạm nghĩa vụ khai báo trung thực các tình tiết trọng yếu (Utmost Good Faith) làm hợp đồng bảo hiểm vô hiệu và bị từ chối bồi thường.',
          },
          {
            id: 'ibl_qf_10',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 4: Hợp đồng Đầu tư Quốc tế',
            content: 'Trong các chuẩn mực bảo hộ nhà đầu tư theo Hiệp định BITs và EVIPA, viết tắt FET là chuẩn mực nào?',
            options: [
              { id: 'a', text: 'Đối xử Công bằng và Thỏa đáng (Fair and Equitable Treatment)' },
              { id: 'b', text: 'Tự do Xuất khẩu Hàng hóa (Free Export Trade)' },
              { id: 'c', text: 'Thuế Xuất nhập khẩu Cố định (Fixed Export Tariff)' },
              { id: 'd', text: 'Hợp đồng Vận tải Đa phương thức' },
            ],
            correctOptionIds: ['a'],
            explanation: 'FET (Fair and Equitable Treatment) là chuẩn mực cốt lõi bảo đảm môi trường pháp lý minh bạch, ổn định và không tùy tiện cho nhà đầu tư.',
          },
          {
            id: 'ibl_qf_11',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 4: Hợp đồng Đầu tư Quốc tế',
            content: 'Trong dự án hạ tầng PPP/BOT quy mô lớn, điều khoản "Lenders Step-in Rights" (Quyền can thiệp của Bên cho vay) có tác dụng gì?',
            options: [
              { id: 'a', text: 'Cho phép ngân hàng tài trợ vốn chỉ định đơn vị thay thế vận hành khi doanh nghiệp dự án gặp khủng hoảng tài chính, tránh đổ vỡ công trình' },
              { id: 'b', text: 'Cho phép ngân hàng tự ý tăng thuế thu nhập cá nhân của người dân' },
              { id: 'c', text: 'Miễn toàn bộ nghĩa vụ trả nợ gốc cho nhà đầu tư' },
              { id: 'd', text: 'Chuyển đổi dự án BOT thành hợp đồng mua bán hàng hóa CISG' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Step-in Rights là cơ chế bảo vệ dòng tiền và tính liên tục của dự án hạ tầng công cộng cho các ngân hàng tài trợ dự án (Project Finance).',
          },
          {
            id: 'ibl_qf_12',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 4: Hợp đồng Đầu tư Quốc tế',
            content: 'Một nhà đầu tư nước ngoài bị phát hiện đã hối lộ quan chức địa phương để được cấp Giấy chứng nhận đăng ký đầu tư trái quy định. Khi giấy phép bị thu hồi, nhà đầu tư kiện Chính phủ ra trọng tài quốc tế theo BIT. Hội đồng trọng tài thường xử lý thế nào theo học thuyết "Bàn tay sạch" (Clean Hands Doctrine)?',
            options: [
              { id: 'a', text: 'Tuyên bố không có thẩm quyền hoặc bác bỏ yêu cầu bảo hộ vì khoản đầu tư hình thành bất hợp pháp do tham nhũng không được hưởng bảo hộ BIT' },
              { id: 'b', text: 'Vẫn buộc Chính phủ bồi thường 100% lợi nhuận kỳ vọng trong 30 năm' },
              { id: 'c', text: 'Áp dụng Incoterms 2020 để chia đôi thiệt hại' },
              { id: 'd', text: 'Yêu cầu WTO tăng thuế xuất khẩu của quốc gia đó' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Án lệ ICSID và Clean Hands Doctrine khẳng định các BIT chỉ bảo hộ khoản đầu tư được thiết lập hợp pháp, không bảo hộ đầu tư có yếu tố hối lộ/tham nhũng (CLO5).',
          },
          {
            id: 'ibl_qf_13',
            type: 'SINGLE_CHOICE',
            difficulty: 'Nhận biết',
            chapterCategory: 'Chương 5: Giải quyết Tranh chấp KDQT',
            content: 'Công ước quốc tế nào tạo cơ chế công nhận và cưỡng chế thi hành trực tiếp xuyên biên giới đối với các Thỏa thuận Hòa giải thương mại quốc tế thành công?',
            options: [
              { id: 'a', text: 'Công ước Singapore năm 2019 về Hòa giải (Singapore Convention on Mediation)' },
              { id: 'b', text: 'Công ước Montreal 1999' },
              { id: 'c', text: 'Quy tắc Hague-Visby 1968' },
              { id: 'd', text: 'Hiệp định TRIPS của WTO' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Công ước Singapore 2019 là điều ước của UNCITRAL chuyên biệt về thi hành thỏa thuận hòa giải thương mại quốc tế.',
          },
          {
            id: 'ibl_qf_14',
            type: 'SINGLE_CHOICE',
            difficulty: 'Thông hiểu',
            chapterCategory: 'Chương 5: Giải quyết Tranh chấp KDQT',
            content: 'Trong tố tụng Trọng tài Thương mại Quốc tế, việc chọn "Địa điểm Trọng tài" (Seat of Arbitration — ví dụ: Singapore hay Hà Nội) có hệ quả pháp lý quan trọng nhất là gì?',
            options: [
              { id: 'a', text: 'Xác định Luật tố tụng trọng tài (Lex Arbitri) và Tòa án quốc gia nào có thẩm quyền giám sát hoặc hủy phán quyết trọng tài' },
              { id: 'b', text: 'Bắt buộc mọi phiên họp chỉ được diễn ra bằng ngôn ngữ địa phương tại đó' },
              { id: 'c', text: 'Quyết định hãng tàu vận chuyển hàng hóa cho hợp đồng' },
              { id: 'd', text: 'Tự động loại trừ Công ước New York 1958' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Seat of Arbitration xác định quốc tịch của phán quyết, luật tố tụng trọng tài và tòa án có quyền giám sát/hủy phán quyết.',
          },
          {
            id: 'ibl_qf_15',
            type: 'SINGLE_CHOICE',
            difficulty: 'Vận dụng',
            chapterCategory: 'Chương 5: Giải quyết Tranh chấp KDQT',
            content: 'Một doanh nghiệp Việt Nam bị kiện tại trọng tài nước ngoài nhưng Hội đồng trọng tài gửi thông báo triệu tập sai địa chỉ khiến doanh nghiệp hoàn toàn không biết có vụ kiện và không thể tự bào chữa. Khi bên thắng kiện nộp đơn yêu cầu Tòa án Việt Nam công nhận phán quyết, doanh nghiệp Việt Nam nên viện dẫn căn cứ nào tại Công ước New York 1958 để phản đối?',
            options: [
              { id: 'a', text: 'Điều V.1.b — Vi phạm quyền được thông báo hợp lệ về tố tụng trọng tài và không thể trình bày vụ việc (Due Process)' },
              { id: 'b', text: 'Yêu cầu Tòa án Việt Nam xét xử lại toàn bộ nội dung đúng – sai của hợp đồng từ đầu' },
              { id: 'c', text: 'Viện dẫn Điều 79 CISG về tăng giá thị trường' },
              { id: 'd', text: 'Viện dẫn Nguyên tắc Tối huệ quốc MFN của WTO' },
            ],
            correctOptionIds: ['a'],
            explanation: 'Không được thông báo hợp lệ về việc chỉ định trọng tài hoặc tố tụng khiến không thể trình bày vụ việc là căn cứ từ chối công nhận kinh điển tại Điều V.1.b Công ước New York 1958.',
          },
        ],
      },
      estimatedMinutes: 20,
      sortOrder: 6,
    },
  ];

  const announcements: LmsAnnouncement[] = [
    {
      id: 'ibl_ann_01',
      classId: IBLAW_COURSE_ID,
      authorName: 'Ban biên tập VNEconomics',
      title: 'Chào mừng đến với Khóa học Mở Miễn phí: Luật Kinh doanh Quốc tế (077872)',
      content:
        'Khóa học được biên soạn chuẩn VNEconomics LMS v2.2 (3 Tín chỉ • 5 Chương • Đề cương 077872), tích hợp đầy đủ 10 bài giảng chuyên sâu, 5 video học thuật quốc tế (WTO, OpenTuition, UNCITRAL/Lex Animata), 30 Flashcards, 45 câu trắc nghiệm vận dụng thực tiễn (gồm Đề Tổng hợp Cuối kỳ 15 câu/20 phút) và 2 bài tập Rubric (RUB011 10% & RUB018b 20%). Chúc bạn học tập hiệu quả và làm chủ tư duy pháp lý kinh doanh toàn cầu!',
      isPinned: true,
      createdAt: now,
    },
    {
      id: 'ibl_ann_02',
      classId: IBLAW_COURSE_ID,
      authorName: 'Ban biên tập VNEconomics',
      title: 'Hướng dẫn Quy chế Đánh giá 20–20–60 & Chính sách AI-1',
      content:
        'Lưu ý 3 mốc đánh giá chuẩn Đề cương 077872: (1) Thường xuyên 20% (Chuyên cần RUB001 10% + Thảo luận nhóm RUB011 10% tại Chương 4); (2) Giữa kỳ 20% (Thuyết trình nhóm RUB018b 20% tại Chương 5); (3) Kết thúc học phần 60% (Tự luận + Đề Ôn tập Tổng hợp 15 câu/20 phút đạt ≥ 60%). Mọi bài nộp áp dụng chính sách AI-1: minh bạch ghi chú phần có hỗ trợ AI và tự chịu trách nhiệm lập luận pháp lý.',
      isPinned: false,
      createdAt: now,
    },
  ];

  return { lmsClass, modules, items, announcements };
}
