import {
  apiRequestDetailed,
  getStoredAdminToken,
  localizeServerMessage,
  resolveApiUrl,
} from './apiClient.ts';
import { tx } from '../i18n/i18nService.ts';
import type {
  LmsAnnouncement,
  LmsCatalogCourse,
  LmsClass,
  LmsClassSummary,
  LmsCourseReview,
  LmsCourseReviewSummary,
  LmsEnrollmentStatus,
  LmsInstructorClassDetail,
  LmsItem,
  LmsModule,
  LmsProgressPayload,
  LmsProgressRecord,
  LmsProgressStatus,
  LmsQaPost,
  LmsStudentClassView,
  LmsStudentDashboardClass,
  LmsStudentDashboardStats,
  LmsStudentUser,
} from '../types/lms.ts';
import {
  buildMacroEconomicsDemoSeed,
  MACRO_COURSE_ID,
} from '../data/macroEconomicsLmsSeed.ts';
import {
  buildMicroEconomicsDemoSeed,
  MICRO_COURSE_ID,
} from '../data/microEconomicsLmsSeed.ts';
import {
  buildBusinessStatsDemoSeed,
  STAT_COURSE_ID,
} from '../data/businessStatsLmsSeed.ts';
import {
  buildResearchMethodsDemoSeed,
  RESEARCH_COURSE_ID,
} from '../data/researchMethodsLmsSeed.ts';
import {
  buildCriticalThinkingDemoSeed,
  CRITICAL_COURSE_ID,
} from '../data/criticalThinkingLmsSeed.ts';
import {
  buildInternationalEconomicsDemoSeed,
  INTECON_COURSE_ID,
} from '../data/internationalEconomicsLmsSeed.ts';
import {
  buildDigitalMarketingDemoSeed,
  DIGMKT_COURSE_ID,
} from '../data/digitalMarketingLmsSeed.ts';
import { buildEcommerceDemoSeed, ECOM_COURSE_ID } from '../data/ecommerceLmsSeed.ts';
import { BLOCKCHAIN_COURSE_ID, buildBlockchainDemoSeed } from '../data/blockchainLmsSeed.ts';
import {
  buildMarketingPrinciplesDemoSeed,
  MKTPRIN_COURSE_ID,
} from '../data/marketingPrinciplesLmsSeed.ts';
import {
  buildEnglishDigitalEconomicsDemoSeed,
  ENGDIG_COURSE_ID,
} from '../data/englishDigitalEconomicsLmsSeed.ts';
import {
  buildDatabasesEconomicsDemoSeed,
  DBECON_COURSE_ID,
} from '../data/databasesEconomicsLmsSeed.ts';
import {
  buildIntroDigitalEconomicsDemoSeed,
  DIGEC_COURSE_ID,
} from '../data/introDigitalEconomicsLmsSeed.ts';
import {
  buildMultimediaCommDemoSeed,
  MMED_COURSE_ID,
} from '../data/multimediaCommLmsSeed.ts';
import {
  buildProfessionalEtiquetteDemoSeed,
  PROF_COURSE_ID,
} from '../data/professionalEtiquetteLmsSeed.ts';
import {
  buildProjectManagementDemoSeed,
  PROJ_COURSE_ID,
} from '../data/projectManagementLmsSeed.ts';
import {
  buildCrmDemoSeed,
  CRM_COURSE_ID,
} from '../data/crmLmsSeed.ts';
import {
  buildExportImportDemoSeed,
  EXIM_COURSE_ID,
} from '../data/exportImportLmsSeed.ts';
import {
  buildCustomerCareDemoSeed,
  CARE_COURSE_ID,
} from '../data/customerCareLmsSeed.ts';
import {
  buildPublicRelationsDemoSeed,
  PR_COURSE_ID,
} from '../data/publicRelationsLmsSeed.ts';
import {
  buildServicesMarketingDemoSeed,
  SVMK_COURSE_ID,
} from '../data/servicesMarketingLmsSeed.ts';
import {
  buildInternationalMarketingDemoSeed,
  IMKT_COURSE_ID,
} from '../data/internationalMarketingLmsSeed.ts';
import {
  buildProductManagementDemoSeed,
  PROD_COURSE_ID,
} from '../data/productManagementLmsSeed.ts';
import {
  buildRiskManagementDemoSeed,
  RISK_COURSE_ID,
} from '../data/riskManagementLmsSeed.ts';
import {
  buildInternationalBusinessLawDemoSeed,
  IBLAW_COURSE_ID,
} from '../data/internationalBusinessLawLmsSeed.ts';
import {
  buildOperationsQualityDemoSeed,
  OPSQ_COURSE_ID,
} from '../data/operationsQualityLmsSeed.ts';
import {
  buildIntegratedMarketingCommDemoSeed,
  IMC_COURSE_ID,
} from '../data/integratedMarketingCommLmsSeed.ts';
import {
  buildEventManagementDemoSeed,
  EVT_COURSE_ID,
} from '../data/eventManagementLmsSeed.ts';
import {
  buildBrandManagementDemoSeed,
  BRD_COURSE_ID,
} from '../data/brandManagementLmsSeed.ts';
import {
  buildEnglishLevel1DemoSeed,
  ENA_COURSE_ID,
} from '../data/englishLevel1LmsSeed.ts';
import {
  buildEnglishLevel2DemoSeed,
  ENB_COURSE_ID,
} from '../data/englishLevel2LmsSeed.ts';
import {
  buildEnglishLevel3DemoSeed,
  ENC_COURSE_ID,
} from '../data/englishLevel3LmsSeed.ts';
import {
  buildEnglishLevel4DemoSeed,
  ENE_COURSE_ID,
} from '../data/englishLevel4LmsSeed.ts';
import {
  buildEnglishLevel5DemoSeed,
  ENF_COURSE_ID,
} from '../data/englishLevel5LmsSeed.ts';
import {
  buildEnglishLevel6DemoSeed,
  ENH_COURSE_ID,
} from '../data/englishLevel6LmsSeed.ts';
import {
  buildHoChiMinhIdeologyDemoSeed,
  HCM_COURSE_ID,
} from '../data/hoChiMinhIdeologyLmsSeed.ts';
import {
  buildScientificSocialismDemoSeed,
  CNS_COURSE_ID,
} from '../data/scientificSocialismLmsSeed.ts';
import {
  buildProbabilityStatisticsDemoSeed,
  PST_COURSE_ID,
} from '../data/probabilityStatisticsLmsSeed.ts';
import {
  buildBigDataAnalyticsDemoSeed,
  BDA_COURSE_ID,
} from '../data/bigDataAnalyticsLmsSeed.ts';
import {
  buildDigitalTransformationDemoSeed,
  CDS_COURSE_ID,
} from '../data/digitalTransformationLmsSeed.ts';
import {
  buildAiInBusinessDemoSeed,
  AIB_COURSE_ID,
} from '../data/aiInBusinessLmsSeed.ts';
import {
  buildPoliticalEconomyDemoSeed,
  PEC_COURSE_ID,
} from '../data/politicalEconomyLmsSeed.ts';
import {
  buildDigitalStrategyDemoSeed,
  SDE_COURSE_ID,
} from '../data/digitalStrategyLmsSeed.ts';
import {
  buildAccountingPrinciplesDemoSeed,
  ACC_COURSE_ID,
} from '../data/accountingPrinciplesLmsSeed.ts';
import {
  buildPartyHistoryDemoSeed,
  CPH_COURSE_ID,
} from '../data/partyHistoryLmsSeed.ts';
import {
  buildFinancialTechnologyDemoSeed,
  FTC_COURSE_ID,
} from '../data/financialTechnologyLmsSeed.ts';
import {
  buildGeneralLawDemoSeed,
  GLW_COURSE_ID,
} from '../data/generalLawLmsSeed.ts';
import {
  buildMultichannelSalesDemoSeed,
  MCS_COURSE_ID,
} from '../data/multichannelSalesLmsSeed.ts';
import {
  buildBusinessIntelligenceDemoSeed,
  BIN_COURSE_ID,
} from '../data/businessIntelligenceLmsSeed.ts';
import {
  buildManagementInfoSystemsDemoSeed,
  MIS_COURSE_ID,
} from '../data/managementInfoSystemsLmsSeed.ts';
import {
  buildEcommerceSecurityDemoSeed,
  SEC_COURSE_ID,
} from '../data/ecommerceSecurityLmsSeed.ts';
import {
  buildLeadershipDemoSeed,
  LEAD_COURSE_ID,
} from '../data/leadershipLmsSeed.ts';
import {
  buildDigitalEconomicsProjectDemoSeed,
  DEPJ_COURSE_ID,
} from '../data/digitalEconomicsProjectLmsSeed.ts';
import {
  buildOrganizationalBehaviorDemoSeed,
  OBEH_COURSE_ID,
} from '../data/organizationalBehaviorLmsSeed.ts';

const STUDENT_TOKEN_KEY = 'vne_lms_student_token';
const STUDENT_PROFILE_KEY = 'vne_lms_student_profile';
const DEMO_STORE_KEY = 'vne_lms_demo_store_v1';
/** Phát khi máy chủ vừa cộng VNE Points; detail là số điểm. */
export const LMS_POINTS_EVENT = 'vne:lms-points';

// ---------------------------------------------------------------------------
// Student token storage (completely separate from instructor Bearer token)
// ---------------------------------------------------------------------------

export function getStoredStudentToken(): string | null {
  try {
    return localStorage.getItem(STUDENT_TOKEN_KEY);
  } catch {
    return null;
  }
}

export function setStoredStudentSession(token: string, student: LmsStudentUser): void {
  try {
    localStorage.setItem(STUDENT_TOKEN_KEY, token);
    localStorage.setItem(STUDENT_PROFILE_KEY, JSON.stringify(student));
  } catch {
    // ignore storage errors
  }
}

export function getStoredStudentProfile(): LmsStudentUser | null {
  try {
    const raw = localStorage.getItem(STUDENT_PROFILE_KEY);
    return raw ? (JSON.parse(raw) as LmsStudentUser) : null;
  } catch {
    return null;
  }
}

export function clearStoredStudentSession(): void {
  try {
    localStorage.removeItem(STUDENT_TOKEN_KEY);
    localStorage.removeItem(STUDENT_PROFILE_KEY);
  } catch {
    // ignore
  }
}

export function isDemoStudentSession(): boolean {
  const token = getStoredStudentToken();
  return token === 'DEMO_STUDENT_TOKEN';
}

export function buildStudentHeaders(): Record<string, string> {
  const token = getStoredStudentToken();
  return token ? { 'X-Student-Token': token } : {};
}

export function buildAdminHeaders(): Record<string, string> {
  const token = getStoredAdminToken();
  return token ? { Authorization: `Bearer ${token}`, 'X-Admin-Token': token } : {};
}

// ---------------------------------------------------------------------------
// Local Demo Fallback Store (so LMS works smoothly offline or in Demo mode)
// ---------------------------------------------------------------------------

interface DemoStore {
  classes: LmsClass[];
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
  qaPosts: LmsQaPost[];
  progress: LmsProgressRecord[];
  enrolledClassIds: string[];
  reviews?: LmsCourseReview[];
}

function makeId(prefix: string): string {
  return `${prefix}_${Math.random().toString(36).slice(2, 10)}`;
}

function makeDemoJoinCode(): string {
  const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
  let out = '';
  for (let i = 0; i < 6; i++) {
    out += chars[Math.floor(Math.random() * chars.length)];
  }
  return out;
}

function createInitialDemoStore(): DemoStore {
  const now = new Date().toISOString();
  const classId = 'demo_lms_eco101';
  const mod1 = 'demo_mod_1';
  const mod2 = 'demo_mod_2';
  const macroSeed = buildMacroEconomicsDemoSeed(now);
  const microSeed = buildMicroEconomicsDemoSeed(now);
  const statSeed = buildBusinessStatsDemoSeed(now);
  const researchSeed = buildResearchMethodsDemoSeed(now);
  const criticalSeed = buildCriticalThinkingDemoSeed(now);
  const inteconSeed = buildInternationalEconomicsDemoSeed(now);
  const digmktSeed = buildDigitalMarketingDemoSeed(now);
  const ecomSeed = buildEcommerceDemoSeed(now);
  const blockchainSeed = buildBlockchainDemoSeed(now);
  const mktprinSeed = buildMarketingPrinciplesDemoSeed(now);
  const engdigSeed = buildEnglishDigitalEconomicsDemoSeed(now);
  const dbeconSeed = buildDatabasesEconomicsDemoSeed(now);
  const digecSeed = buildIntroDigitalEconomicsDemoSeed(now);
  const mmedSeed = buildMultimediaCommDemoSeed(now);
  const profSeed = buildProfessionalEtiquetteDemoSeed(now);
  const projSeed = buildProjectManagementDemoSeed(now);
  const crmSeed = buildCrmDemoSeed(now);
  const eximSeed = buildExportImportDemoSeed(now);
  const careSeed = buildCustomerCareDemoSeed(now);
  const prSeed = buildPublicRelationsDemoSeed(now);
  const svmkSeed = buildServicesMarketingDemoSeed(now);
  const imktSeed = buildInternationalMarketingDemoSeed(now);
  const prodSeed = buildProductManagementDemoSeed(now);
  const riskSeed = buildRiskManagementDemoSeed(now);
  const iblawSeed = buildInternationalBusinessLawDemoSeed(now);
  const opsqSeed = buildOperationsQualityDemoSeed(now);
  const imcSeed = buildIntegratedMarketingCommDemoSeed(now);
  const evtSeed = buildEventManagementDemoSeed(now);
  const brdSeed = buildBrandManagementDemoSeed(now);
  const enaSeed = buildEnglishLevel1DemoSeed(now);
  const enbSeed = buildEnglishLevel2DemoSeed(now);
  const encSeed = buildEnglishLevel3DemoSeed(now);
  const eneSeed = buildEnglishLevel4DemoSeed(now);
  const enfSeed = buildEnglishLevel5DemoSeed(now);
  const enhSeed = buildEnglishLevel6DemoSeed(now);
  const hcmSeed = buildHoChiMinhIdeologyDemoSeed(now);
  const cnsSeed = buildScientificSocialismDemoSeed(now);
  const pstSeed = buildProbabilityStatisticsDemoSeed(now);
  const bdaSeed = buildBigDataAnalyticsDemoSeed(now);
  const cdsSeed = buildDigitalTransformationDemoSeed(now);
  const aibSeed = buildAiInBusinessDemoSeed(now);
  const pecSeed = buildPoliticalEconomyDemoSeed(now);
  const sdeSeed = buildDigitalStrategyDemoSeed(now);
  const accSeed = buildAccountingPrinciplesDemoSeed(now);
  const cphSeed = buildPartyHistoryDemoSeed(now);
  const ftcSeed = buildFinancialTechnologyDemoSeed(now);
  const glwSeed = buildGeneralLawDemoSeed(now);
  const mcsSeed = buildMultichannelSalesDemoSeed(now);
  const binSeed = buildBusinessIntelligenceDemoSeed(now);
  const misSeed = buildManagementInfoSystemsDemoSeed(now);
  const secSeed = buildEcommerceSecurityDemoSeed(now);
  const leadSeed = buildLeadershipDemoSeed(now);
  const depjSeed = buildDigitalEconomicsProjectDemoSeed(now);
  const obehSeed = buildOrganizationalBehaviorDemoSeed(now);
  return {
    enrolledClassIds: [classId],
    classes: [
      obehSeed.lmsClass,
      depjSeed.lmsClass,
      leadSeed.lmsClass,
      secSeed.lmsClass,
      misSeed.lmsClass,
      binSeed.lmsClass,
      mcsSeed.lmsClass,
      glwSeed.lmsClass,
      ftcSeed.lmsClass,
      cphSeed.lmsClass,
      accSeed.lmsClass,
      sdeSeed.lmsClass,
      pecSeed.lmsClass,
      aibSeed.lmsClass,
      cdsSeed.lmsClass,
      bdaSeed.lmsClass,
      pstSeed.lmsClass,
      cnsSeed.lmsClass,
      hcmSeed.lmsClass,
      enhSeed.lmsClass,
      enfSeed.lmsClass,
      eneSeed.lmsClass,
      encSeed.lmsClass,
      enbSeed.lmsClass,
      enaSeed.lmsClass,
      brdSeed.lmsClass,
      evtSeed.lmsClass,
      imcSeed.lmsClass,
      opsqSeed.lmsClass,
      iblawSeed.lmsClass,
      riskSeed.lmsClass,
      prodSeed.lmsClass,
      imktSeed.lmsClass,
      svmkSeed.lmsClass,
      prSeed.lmsClass,
      careSeed.lmsClass,
      eximSeed.lmsClass,
      crmSeed.lmsClass,
      projSeed.lmsClass,
      profSeed.lmsClass,
      mmedSeed.lmsClass,
      digecSeed.lmsClass,
      dbeconSeed.lmsClass,
      engdigSeed.lmsClass,
      mktprinSeed.lmsClass,
      blockchainSeed.lmsClass,
      ecomSeed.lmsClass,
      digmktSeed.lmsClass,
      inteconSeed.lmsClass,
      criticalSeed.lmsClass,
      researchSeed.lmsClass,
      statSeed.lmsClass,
      microSeed.lmsClass,
      macroSeed.lmsClass,
      {
        id: classId,
        ownerId: 'DEMO_INSTRUCTOR',
        courseId: 'ECO101',
        title: 'Ôn tập Kinh tế Vi mô — Lớp Mẫu LMS',
        description:
          'Không gian học tập mẫu tích hợp Đề cương ôn tập, Công thức KaTeX, Quiz luyện tập chấm ngay và Flashcard ghi nhớ khái niệm.',
        semester: 'HK1 2026–2027',
        joinCode: 'VNE101',
        coverTheme: 'ocean-indigo',
        enrollmentMode: 'OPEN_CODE',
        status: 'PUBLISHED',
        allowQa: true,
        syllabus: {
          instructorName: 'TS. Trần Thanh Tùng',
          instructorTitle: 'Giảng viên Kinh tế số & Vi mô',
          officeHours: 'Thứ 3 & Thứ 5 (14:00 – 16:00)',
          contactEmail: 'giangvien@vneconomics.com',
          learningOutcomes: [
            'CLO1: Phân tích được quy luật cung – cầu và xác định điểm cân bằng thị trường.',
            'CLO2: Tính toán và vận dụng hệ số co giãn của cầu theo giá vào chiến lược doanh thu.',
            'CLO3: Đánh giá tác động của chính sách giá trần, giá sàn và thuế lên thặng dư xã hội.',
          ],
          gradingWeights: {
            quizPercent: 30,
            assignmentPercent: 40,
            completionPercent: 30,
          },
          certificateEnabled: true,
          certificateMinCompletion: 80,
          certificateMinScore10: 5.0,
          weeklySchedule: [
            { week: 'Tuần 1', topic: 'Cung – Cầu & Cân bằng thị trường', activity: 'Đọc bài tóm tắt + Lật 4 Flashcards' },
            { week: 'Tuần 2', topic: 'Độ co giãn & Chính sách giá', activity: 'Quiz ôn tập + Bài tập phân tích tình huống' },
          ],
        },
        createdAt: now,
        updatedAt: now,
      },
    ],
    modules: [
      ...obehSeed.modules,
      ...depjSeed.modules,
      ...leadSeed.modules,
      ...secSeed.modules,
      ...misSeed.modules,
      ...binSeed.modules,
      ...mcsSeed.modules,
      ...glwSeed.modules,
      ...ftcSeed.modules,
      ...cphSeed.modules,
      ...accSeed.modules,
      ...sdeSeed.modules,
      ...pecSeed.modules,
      ...aibSeed.modules,
      ...cdsSeed.modules,
      ...bdaSeed.modules,
      ...pstSeed.modules,
      ...cnsSeed.modules,
      ...hcmSeed.modules,
      ...enhSeed.modules,
      ...enfSeed.modules,
      ...eneSeed.modules,
      ...encSeed.modules,
      ...enbSeed.modules,
      ...enaSeed.modules,
      ...brdSeed.modules,
      ...evtSeed.modules,
      ...imcSeed.modules,
      ...opsqSeed.modules,
      ...iblawSeed.modules,
      ...riskSeed.modules,
      ...prodSeed.modules,
      ...imktSeed.modules,
      ...svmkSeed.modules,
      ...prSeed.modules,
      ...careSeed.modules,
      ...eximSeed.modules,
      ...crmSeed.modules,
      ...projSeed.modules,
      ...profSeed.modules,
      ...mmedSeed.modules,
      ...digecSeed.modules,
      ...dbeconSeed.modules,
      ...engdigSeed.modules,
      ...mktprinSeed.modules,
      ...digmktSeed.modules,
      ...ecomSeed.modules,
      ...blockchainSeed.modules,
      ...inteconSeed.modules,
      ...criticalSeed.modules,
      ...researchSeed.modules,
      ...statSeed.modules,
      ...microSeed.modules,
      ...macroSeed.modules,
      {
        id: mod1,
        classId,
        title: 'Chương 1: Lý thuyết Cung – Cầu & Cân bằng thị trường',
        description: 'Đọc tóm tắt công thức trọng tâm và tự kiểm tra bằng Flashcards.',
        sortOrder: 0,
        isPublished: true,
        createdAt: now,
        updatedAt: now,
      },
      {
        id: mod2,
        classId,
        title: 'Chương 2: Độ co giãn & Bài tập luyện thi giữa kỳ',
        description: 'Quiz luyện tập chấm điểm ngay, tự lưu danh sách câu làm sai.',
        sortOrder: 1,
        isPublished: true,
        createdAt: now,
        updatedAt: now,
      },
    ],
    items: [
      ...obehSeed.items,
      ...depjSeed.items,
      ...leadSeed.items,
      ...secSeed.items,
      ...misSeed.items,
      ...binSeed.items,
      ...mcsSeed.items,
      ...glwSeed.items,
      ...ftcSeed.items,
      ...cphSeed.items,
      ...accSeed.items,
      ...sdeSeed.items,
      ...pecSeed.items,
      ...aibSeed.items,
      ...cdsSeed.items,
      ...bdaSeed.items,
      ...pstSeed.items,
      ...cnsSeed.items,
      ...hcmSeed.items,
      ...enhSeed.items,
      ...enfSeed.items,
      ...eneSeed.items,
      ...encSeed.items,
      ...enbSeed.items,
      ...enaSeed.items,
      ...brdSeed.items,
      ...evtSeed.items,
      ...imcSeed.items,
      ...opsqSeed.items,
      ...iblawSeed.items,
      ...riskSeed.items,
      ...prodSeed.items,
      ...imktSeed.items,
      ...svmkSeed.items,
      ...prSeed.items,
      ...careSeed.items,
      ...eximSeed.items,
      ...crmSeed.items,
      ...projSeed.items,
      ...profSeed.items,
      ...mmedSeed.items,
      ...digecSeed.items,
      ...dbeconSeed.items,
      ...engdigSeed.items,
      ...mktprinSeed.items,
      ...digmktSeed.items,
      ...ecomSeed.items,
      ...blockchainSeed.items,
      ...inteconSeed.items,
      ...criticalSeed.items,
      ...researchSeed.items,
      ...statSeed.items,
      ...microSeed.items,
      ...macroSeed.items,
      {
        id: 'demo_item_article_1',
        classId,
        moduleId: mod1,
        itemType: 'ARTICLE',
        title: 'Tóm tắt trọng tâm: Quy luật Cung – Cầu & Điểm cân bằng',
        summary: 'Tổng hợp ngắn gọn lý thuyết và công thức cân bằng thị trường.',
        contentText:
          '1. Quy luật cầu: Khi giá hàng hóa tăng (các yếu tố khác không đổi), lượng cầu giảm xuống.\n\n2. Hàm cầu & Hàm cung tuyến tính:\n$$Q_d = a - bP \\quad \\text{và} \\quad Q_s = c + dP$$\n\n3. Điều kiện cân bằng thị trường: $Q_d = Q_s$. Khi giá thị trường $P > P^*$, sẽ xảy ra dư thừa hàng hóa (thặng dư cung). Khi $P < P^*$, sẽ xảy ra thiếu hụt hàng hóa (thặng dư cầu).\n\n4. Mẹo làm bài nhanh: Luôn vẽ nhanh phác đồ trục $P$ (đứng) – $Q$ (ngang) để xác định hướng dịch chuyển đường cung và đường cầu.',
        fileUrl: '',
        fileName: '',
        fileSize: 0,
        fileMime: '',
        externalUrl: '',
        config: {},
        estimatedMinutes: 8,
        sortOrder: 0,
        isPublished: true,
        createdAt: now,
        updatedAt: now,
      },
      {
        id: 'demo_item_fc_1',
        classId,
        moduleId: mod1,
        itemType: 'FLASHCARDS',
        title: 'Flashcards: 4 Khái niệm cốt lõi Vi mô',
        summary: 'Lật thẻ ghi nhớ nhanh trước giờ kiểm tra 15 phút.',
        contentText: '',
        fileUrl: '',
        fileName: '',
        fileSize: 0,
        fileMime: '',
        externalUrl: '',
        config: {
          flashcards: [
            {
              id: 'fc_1',
              front: 'Chi phí cơ hội (Opportunity Cost) là gì?',
              back: 'Là giá trị của phương án tốt nhất bị bỏ qua khi chúng ta đưa ra một lựa chọn kinh tế.',
              hint: 'Nhớ tới sự đánh đổi (trade-off)',
            },
            {
              id: 'fc_2',
              front: 'Hệ số co giãn của cầu theo giá $E_D$ tính thế nào?',
              back: '$E_D = \\frac{\\%\\Delta Q_d}{\\%\\Delta P}$ — Đo lường mức độ nhạy cảm của lượng cầu khi giá thay đổi 1%.',
              hint: 'Tỷ lệ phần trăm thay đổi lượng / giá',
            },
            {
              id: 'fc_3',
              front: 'Giá trần (Price Ceiling) có hiệu lực khi đặt ở đâu?',
              back: 'Đặt THẤP hơn giá cân bằng thị trường ($P_c < P^*$), gây ra tình trạng thiếu hụt hàng hóa.',
            },
            {
              id: 'fc_4',
              front: 'Thặng dư tiêu dùng (Consumer Surplus) là gì?',
              back: 'Chênh lệch giữa mức giá tối đa người mua sẵn lòng trả và mức giá thực tế phải trả trên thị trường.',
            },
          ],
        },
        estimatedMinutes: 6,
        sortOrder: 1,
        isPublished: true,
        createdAt: now,
        updatedAt: now,
      },
      {
        id: 'demo_item_quiz_1',
        classId,
        moduleId: mod2,
        itemType: 'PRACTICE_QUIZ',
        title: 'Quiz ôn tập: Cung – Cầu & Co giãn (4 câu)',
        summary: 'Luyện tập không giới hạn, xem giải thích chi tiết ngay sau mỗi câu.',
        contentText: '',
        fileUrl: '',
        fileName: '',
        fileSize: 0,
        fileMime: '',
        externalUrl: '',
        config: {
          passPercent: 70,
          shuffleQuestions: false,
          questions: [
            {
              id: 'dq_1',
              type: 'SINGLE_CHOICE',
              content: 'Khi giá hàng hóa X tăng lên (giả định các yếu tố khác không đổi), điều gì xảy ra với lượng cầu của X?',
              options: [
                { id: 'a', text: 'Lượng cầu giảm xuống (trượt dọc theo đường cầu)' },
                { id: 'b', text: 'Đường cầu dịch chuyển sang phải' },
                { id: 'c', text: 'Lượng cầu tăng lên' },
                { id: 'd', text: 'Không có thay đổi nào' },
              ],
              correctOptionIds: ['a'],
              explanation: 'Thay đổi giá của chính hàng hóa đó chỉ gây di chuyển (trượt dọc) trên đường cầu, không làm dịch chuyển đường cầu.',
            },
            {
              id: 'dq_2',
              type: 'SINGLE_CHOICE',
              content: 'Cho hàm cầu $Q_d = 100 - 2P$ và hàm cung $Q_s = 20 + 2P$. Giá cân bằng $P^*$ là bao nhiêu?',
              options: [
                { id: 'a', text: '$P^* = 10$' },
                { id: 'b', text: '$P^* = 20$' },
                { id: 'c', text: '$P^* = 40$' },
                { id: 'd', text: '$P^* = 60$' },
              ],
              correctOptionIds: ['b'],
              explanation: 'Đặt $100 - 2P = 20 + 2P \\Rightarrow 4P = 80 \\Rightarrow P^* = 20$.',
            },
            {
              id: 'dq_3',
              type: 'SINGLE_CHOICE',
              content: 'Nếu $|E_D| > 1$ (cầu co giãn nhiều), để tăng tổng doanh thu ($TR$), doanh nghiệp nên:',
              options: [
                { id: 'a', text: 'Tăng giá bán' },
                { id: 'b', text: 'Giảm giá bán' },
                { id: 'c', text: 'Giữ nguyên giá bán' },
                { id: 'd', text: 'Ngừng quảng cáo' },
              ],
              correctOptionIds: ['b'],
              explanation: 'Khi cầu co giãn nhiều, giảm giá nhẹ làm lượng bán tăng mạnh hơn tỷ lệ giảm giá, nên tổng doanh thu TR tăng.',
            },
            {
              id: 'dq_4',
              type: 'FILL_IN_BLANK',
              content: 'Khi chính phủ áp giá trần thấp hơn giá cân bằng, thị trường sẽ xuất hiện tình trạng ___ hàng hóa.',
              sampleAnswer: 'thiếu hụt',
              explanation: 'Ở mức giá trần thấp hơn $P^*$, lượng cầu lớn hơn lượng cung nên gây ra thiếu hụt (shortage).',
            },
          ],
        },
        estimatedMinutes: 10,
        sortOrder: 0,
        isPublished: true,
        createdAt: now,
        updatedAt: now,
      },
      {
        id: 'demo_item_assign_1',
        classId,
        moduleId: mod2,
        itemType: 'ASSIGNMENT',
        title: 'Bài tập nộp Link: Phân tích tình huống Giá trần thị trường thuê nhà',
        summary: 'Nộp link Google Docs / Canva Slides phân tích ngắn 1 trang A4.',
        contentText:
          'Yêu cầu bài tập:\n1. Chọn một ví dụ thực tế về chính sách giá trần hoặc giá sàn tại Việt Nam.\n2. Vẽ sơ đồ cung – cầu minh họa phần thiếu hụt hoặc dư thừa.\n3. Nêu 2 hệ quả kinh tế ngắn hạn và đề xuất giải pháp.\n\nLưu ý: Sinh viên chia sẻ quyền "Ai có đường dẫn đều xem được" trên Google Docs / Google Drive / Canva rồi dán link nộp vào ô bên dưới.',
        fileUrl: '',
        fileName: '',
        fileSize: 0,
        fileMime: '',
        externalUrl: '',
        config: {
          maxPoints: 10,
          dueDate: new Date(Date.now() + 5 * 86400_000).toISOString().slice(0, 16),
          submissionHint: 'Dán link Google Docs, Google Drive hoặc Canva (chế độ công khai xem)...',
        },
        estimatedMinutes: 25,
        sortOrder: 1,
        isPublished: true,
        createdAt: now,
        updatedAt: now,
      },
    ],
    announcements: [
      ...obehSeed.announcements,
      ...depjSeed.announcements,
      ...leadSeed.announcements,
      ...secSeed.announcements,
      ...misSeed.announcements,
      ...binSeed.announcements,
      ...mcsSeed.announcements,
      ...glwSeed.announcements,
      ...ftcSeed.announcements,
      ...cphSeed.announcements,
      ...accSeed.announcements,
      ...sdeSeed.announcements,
      ...pecSeed.announcements,
      ...aibSeed.announcements,
      ...cdsSeed.announcements,
      ...bdaSeed.announcements,
      ...pstSeed.announcements,
      ...cnsSeed.announcements,
      ...hcmSeed.announcements,
      ...enhSeed.announcements,
      ...enfSeed.announcements,
      ...eneSeed.announcements,
      ...encSeed.announcements,
      ...enbSeed.announcements,
      ...enaSeed.announcements,
      ...brdSeed.announcements,
      ...evtSeed.announcements,
      ...imcSeed.announcements,
      ...opsqSeed.announcements,
      ...iblawSeed.announcements,
      ...riskSeed.announcements,
      ...prodSeed.announcements,
      ...imktSeed.announcements,
      ...svmkSeed.announcements,
      ...prSeed.announcements,
      ...careSeed.announcements,
      ...eximSeed.announcements,
      ...crmSeed.announcements,
      ...projSeed.announcements,
      ...profSeed.announcements,
      ...mmedSeed.announcements,
      ...digecSeed.announcements,
      ...dbeconSeed.announcements,
      ...engdigSeed.announcements,
      ...mktprinSeed.announcements,
      ...digmktSeed.announcements,
      ...ecomSeed.announcements,
      ...blockchainSeed.announcements,
      ...inteconSeed.announcements,
      ...criticalSeed.announcements,
      ...researchSeed.announcements,
      ...statSeed.announcements,
      ...microSeed.announcements,
      ...macroSeed.announcements,
      {
        id: 'demo_ann_1',
        classId,
        authorName: 'Giảng viên Demo',
        title: 'Chào mừng các em đến với Lớp ôn tập LMS!',
        content:
          'Các em hãy đọc kỹ bài Tóm tắt Chương 1, lật hết 4 Flashcards và hoàn thành Quiz ôn tập đạt trên 70% trước buổi kiểm tra giữa kỳ nhé. Nếu câu nào chưa hiểu, đặt câu hỏi ngay mục Hỏi đáp!',
        isPinned: true,
        createdAt: now,
      },
    ],
    qaPosts: [
      {
        id: 'demo_qa_1',
        classId,
        itemId: 'demo_item_article_1',
        parentId: '',
        authorRole: 'STUDENT',
        authorId: 'demo_stu',
        authorName: 'Nguyễn Minh Anh',
        studentCode: '22001234',
        content: 'Thầy ơi khi nào thì đường cầu dịch chuyển sang phải, khi nào chỉ trượt dọc trên đường cầu ạ?',
        isResolved: true,
        isPinned: false,
        createdAt: now,
      },
      {
        id: 'demo_qa_2',
        classId,
        itemId: 'demo_item_article_1',
        parentId: 'demo_qa_1',
        authorRole: 'INSTRUCTOR',
        authorId: 'DEMO_INSTRUCTOR',
        authorName: 'Giảng viên Demo',
        studentCode: 'GV',
        content: 'Câu hỏi rất hay! Giá chính hàng hóa đó đổi -> trượt dọc. Các yếu tố ngoài giá đổi (thu nhập, thị hiếu, giá hàng thay thế...) -> dịch chuyển cả đường cầu nhé em.',
        isResolved: false,
        isPinned: false,
        createdAt: now,
      },
    ],
    progress: [],
  };
}

function readDemoStore(): DemoStore {
  try {
    const raw = localStorage.getItem(DEMO_STORE_KEY);
    if (raw) {
      const store = JSON.parse(raw) as DemoStore;
      if (!store.classes.some((c) => c.id === MACRO_COURSE_ID)) {
        const macroSeed = buildMacroEconomicsDemoSeed();
        store.classes.unshift(macroSeed.lmsClass);
        store.modules.push(...macroSeed.modules);
        store.items.push(...macroSeed.items);
        store.announcements.push(...macroSeed.announcements);
        writeDemoStore(store);
      } else if (
        !store.items.some((i) => i.id === 'pub_i00_openstax') ||
        store.items.some((i) => i.id === 'pub_i06_art' && i.externalUrl.includes('gXWbL-xUQKU')) ||
        store.items.some((i) => i.id === 'pub_i01_art' && !i.contentText.includes('## '))
      ) {
        // Idempotent upgrade to Course Standard v2.1 (Deep OER + Rich Academic Formatting)
        const macroSeed = buildMacroEconomicsDemoSeed();
        const clsIdx = store.classes.findIndex((c) => c.id === MACRO_COURSE_ID);
        if (clsIdx >= 0) {
          store.classes[clsIdx] = {
            ...store.classes[clsIdx],
            title: macroSeed.lmsClass.title,
            description: macroSeed.lmsClass.description,
            syllabus: macroSeed.lmsClass.syllabus,
          };
        }
        store.modules = [
          ...store.modules.filter((m) => m.classId !== MACRO_COURSE_ID),
          ...macroSeed.modules,
        ];
        store.items = [
          ...store.items.filter((i) => i.classId !== MACRO_COURSE_ID),
          ...macroSeed.items,
        ];
        store.announcements = [
          ...store.announcements.filter((a) => a.classId !== MACRO_COURSE_ID),
          ...macroSeed.announcements,
        ];
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === MICRO_COURSE_ID)) {
        const microSeed = buildMicroEconomicsDemoSeed();
        store.classes.unshift(microSeed.lmsClass);
        store.modules.push(...microSeed.modules);
        store.items.push(...microSeed.items);
        store.announcements.push(...microSeed.announcements);
        writeDemoStore(store);
      } else if (
        store.items.some((i) => i.id === 'mic_i00_core' && i.externalUrl.includes('00-contents.html')) ||
        store.items.some((i) => i.id === 'mic_i01_art' && !i.contentText.includes('## '))
      ) {
        const microSeed = buildMicroEconomicsDemoSeed();
        const clsIdx = store.classes.findIndex((c) => c.id === MICRO_COURSE_ID);
        if (clsIdx >= 0) {
          store.classes[clsIdx] = { ...store.classes[clsIdx], syllabus: microSeed.lmsClass.syllabus };
        }
        store.items = [
          ...store.items.filter((i) => i.classId !== MICRO_COURSE_ID),
          ...microSeed.items,
        ];
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === STAT_COURSE_ID)) {
        const statSeed = buildBusinessStatsDemoSeed();
        store.classes.unshift(statSeed.lmsClass);
        store.modules.push(...statSeed.modules);
        store.items.push(...statSeed.items);
        store.announcements.push(...statSeed.announcements);
        writeDemoStore(store);
      } else if (store.items.some((i) => i.id === 'stat_i01_art' && !i.contentText.includes('## '))) {
        const statSeed = buildBusinessStatsDemoSeed();
        store.items = [
          ...store.items.filter((i) => i.classId !== STAT_COURSE_ID),
          ...statSeed.items,
        ];
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === RESEARCH_COURSE_ID)) {
        const researchSeed = buildResearchMethodsDemoSeed();
        store.classes.unshift(researchSeed.lmsClass);
        store.modules.push(...researchSeed.modules);
        store.items.push(...researchSeed.items);
        store.announcements.push(...researchSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === CRITICAL_COURSE_ID)) {
        const criticalSeed = buildCriticalThinkingDemoSeed();
        store.classes.unshift(criticalSeed.lmsClass);
        store.modules.push(...criticalSeed.modules);
        store.items.push(...criticalSeed.items);
        store.announcements.push(...criticalSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === INTECON_COURSE_ID)) {
        const inteconSeed = buildInternationalEconomicsDemoSeed();
        store.classes.unshift(inteconSeed.lmsClass);
        store.modules.push(...inteconSeed.modules);
        store.items.push(...inteconSeed.items);
        store.announcements.push(...inteconSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === DIGMKT_COURSE_ID)) {
        const digmktSeed = buildDigitalMarketingDemoSeed();
        store.classes.unshift(digmktSeed.lmsClass);
        store.modules.push(...digmktSeed.modules);
        store.items.push(...digmktSeed.items);
        store.announcements.push(...digmktSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === MKTPRIN_COURSE_ID)) {
        const mktprinSeed = buildMarketingPrinciplesDemoSeed();
        store.classes.unshift(mktprinSeed.lmsClass);
        store.modules.push(...mktprinSeed.modules);
        store.items.push(...mktprinSeed.items);
        store.announcements.push(...mktprinSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === ECOM_COURSE_ID)) {
        const ecomSeed = buildEcommerceDemoSeed();
        store.classes.unshift(ecomSeed.lmsClass);
        store.modules.push(...ecomSeed.modules);
        store.items.push(...ecomSeed.items);
        store.announcements.push(...ecomSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === BLOCKCHAIN_COURSE_ID)) {
        const blockchainSeed = buildBlockchainDemoSeed();
        store.classes.unshift(blockchainSeed.lmsClass);
        store.modules.push(...blockchainSeed.modules);
        store.items.push(...blockchainSeed.items);
        store.announcements.push(...blockchainSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === ENGDIG_COURSE_ID)) {
        const engdigSeed = buildEnglishDigitalEconomicsDemoSeed();
        store.classes.unshift(engdigSeed.lmsClass);
        store.modules.push(...engdigSeed.modules);
        store.items.push(...engdigSeed.items);
        store.announcements.push(...engdigSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === DBECON_COURSE_ID)) {
        const dbeconSeed = buildDatabasesEconomicsDemoSeed();
        store.classes.unshift(dbeconSeed.lmsClass);
        store.modules.push(...dbeconSeed.modules);
        store.items.push(...dbeconSeed.items);
        store.announcements.push(...dbeconSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === DIGEC_COURSE_ID)) {
        const digecSeed = buildIntroDigitalEconomicsDemoSeed();
        store.classes.unshift(digecSeed.lmsClass);
        store.modules.push(...digecSeed.modules);
        store.items.push(...digecSeed.items);
        store.announcements.push(...digecSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === MMED_COURSE_ID)) {
        const mmedSeed = buildMultimediaCommDemoSeed();
        store.classes.unshift(mmedSeed.lmsClass);
        store.modules.push(...mmedSeed.modules);
        store.items.push(...mmedSeed.items);
        store.announcements.push(...mmedSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === PROF_COURSE_ID)) {
        const profSeed = buildProfessionalEtiquetteDemoSeed();
        store.classes.unshift(profSeed.lmsClass);
        store.modules.push(...profSeed.modules);
        store.items.push(...profSeed.items);
        store.announcements.push(...profSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === PROJ_COURSE_ID)) {
        const projSeed = buildProjectManagementDemoSeed();
        store.classes.unshift(projSeed.lmsClass);
        store.modules.push(...projSeed.modules);
        store.items.push(...projSeed.items);
        store.announcements.push(...projSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === CRM_COURSE_ID)) {
        const crmSeed = buildCrmDemoSeed();
        store.classes.unshift(crmSeed.lmsClass);
        store.modules.push(...crmSeed.modules);
        store.items.push(...crmSeed.items);
        store.announcements.push(...crmSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === EXIM_COURSE_ID)) {
        const eximSeed = buildExportImportDemoSeed();
        store.classes.unshift(eximSeed.lmsClass);
        store.modules.push(...eximSeed.modules);
        store.items.push(...eximSeed.items);
        store.announcements.push(...eximSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === CARE_COURSE_ID)) {
        const careSeed = buildCustomerCareDemoSeed();
        store.classes.unshift(careSeed.lmsClass);
        store.modules.push(...careSeed.modules);
        store.items.push(...careSeed.items);
        store.announcements.push(...careSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === PR_COURSE_ID)) {
        const prSeed = buildPublicRelationsDemoSeed();
        store.classes.unshift(prSeed.lmsClass);
        store.modules.push(...prSeed.modules);
        store.items.push(...prSeed.items);
        store.announcements.push(...prSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === SVMK_COURSE_ID)) {
        const svmkSeed = buildServicesMarketingDemoSeed();
        store.classes.unshift(svmkSeed.lmsClass);
        store.modules.push(...svmkSeed.modules);
        store.items.push(...svmkSeed.items);
        store.announcements.push(...svmkSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === IMKT_COURSE_ID)) {
        const imktSeed = buildInternationalMarketingDemoSeed();
        store.classes.unshift(imktSeed.lmsClass);
        store.modules.push(...imktSeed.modules);
        store.items.push(...imktSeed.items);
        store.announcements.push(...imktSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === PROD_COURSE_ID)) {
        const prodSeed = buildProductManagementDemoSeed();
        store.classes.unshift(prodSeed.lmsClass);
        store.modules.push(...prodSeed.modules);
        store.items.push(...prodSeed.items);
        store.announcements.push(...prodSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === RISK_COURSE_ID)) {
        const riskSeed = buildRiskManagementDemoSeed();
        store.classes.unshift(riskSeed.lmsClass);
        store.modules.push(...riskSeed.modules);
        store.items.push(...riskSeed.items);
        store.announcements.push(...riskSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === IBLAW_COURSE_ID)) {
        const iblawSeed = buildInternationalBusinessLawDemoSeed();
        store.classes.unshift(iblawSeed.lmsClass);
        store.modules.push(...iblawSeed.modules);
        store.items.push(...iblawSeed.items);
        store.announcements.push(...iblawSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === OPSQ_COURSE_ID)) {
        const opsqSeed = buildOperationsQualityDemoSeed();
        store.classes.unshift(opsqSeed.lmsClass);
        store.modules.push(...opsqSeed.modules);
        store.items.push(...opsqSeed.items);
        store.announcements.push(...opsqSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === IMC_COURSE_ID)) {
        const imcSeed = buildIntegratedMarketingCommDemoSeed();
        store.classes.unshift(imcSeed.lmsClass);
        store.modules.push(...imcSeed.modules);
        store.items.push(...imcSeed.items);
        store.announcements.push(...imcSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === EVT_COURSE_ID)) {
        const evtSeed = buildEventManagementDemoSeed();
        store.classes.unshift(evtSeed.lmsClass);
        store.modules.push(...evtSeed.modules);
        store.items.push(...evtSeed.items);
        store.announcements.push(...evtSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === BRD_COURSE_ID)) {
        const brdSeed = buildBrandManagementDemoSeed();
        store.classes.unshift(brdSeed.lmsClass);
        store.modules.push(...brdSeed.modules);
        store.items.push(...brdSeed.items);
        store.announcements.push(...brdSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === ENA_COURSE_ID)) {
        const enaSeed = buildEnglishLevel1DemoSeed();
        store.classes.unshift(enaSeed.lmsClass);
        store.modules.push(...enaSeed.modules);
        store.items.push(...enaSeed.items);
        store.announcements.push(...enaSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === ENB_COURSE_ID)) {
        const enbSeed = buildEnglishLevel2DemoSeed();
        store.classes.unshift(enbSeed.lmsClass);
        store.modules.push(...enbSeed.modules);
        store.items.push(...enbSeed.items);
        store.announcements.push(...enbSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === ENC_COURSE_ID)) {
        const encSeed = buildEnglishLevel3DemoSeed();
        store.classes.unshift(encSeed.lmsClass);
        store.modules.push(...encSeed.modules);
        store.items.push(...encSeed.items);
        store.announcements.push(...encSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === ENE_COURSE_ID)) {
        const eneSeed = buildEnglishLevel4DemoSeed();
        store.classes.unshift(eneSeed.lmsClass);
        store.modules.push(...eneSeed.modules);
        store.items.push(...eneSeed.items);
        store.announcements.push(...eneSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === ENF_COURSE_ID)) {
        const enfSeed = buildEnglishLevel5DemoSeed();
        store.classes.unshift(enfSeed.lmsClass);
        store.modules.push(...enfSeed.modules);
        store.items.push(...enfSeed.items);
        store.announcements.push(...enfSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === ENH_COURSE_ID)) {
        const enhSeed = buildEnglishLevel6DemoSeed();
        store.classes.unshift(enhSeed.lmsClass);
        store.modules.push(...enhSeed.modules);
        store.items.push(...enhSeed.items);
        store.announcements.push(...enhSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === HCM_COURSE_ID)) {
        const hcmSeed = buildHoChiMinhIdeologyDemoSeed();
        store.classes.unshift(hcmSeed.lmsClass);
        store.modules.push(...hcmSeed.modules);
        store.items.push(...hcmSeed.items);
        store.announcements.push(...hcmSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === CNS_COURSE_ID)) {
        const cnsSeed = buildScientificSocialismDemoSeed();
        store.classes.unshift(cnsSeed.lmsClass);
        store.modules.push(...cnsSeed.modules);
        store.items.push(...cnsSeed.items);
        store.announcements.push(...cnsSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === PST_COURSE_ID)) {
        const pstSeed = buildProbabilityStatisticsDemoSeed();
        store.classes.unshift(pstSeed.lmsClass);
        store.modules.push(...pstSeed.modules);
        store.items.push(...pstSeed.items);
        store.announcements.push(...pstSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === BDA_COURSE_ID)) {
        const bdaSeed = buildBigDataAnalyticsDemoSeed();
        store.classes.unshift(bdaSeed.lmsClass);
        store.modules.push(...bdaSeed.modules);
        store.items.push(...bdaSeed.items);
        store.announcements.push(...bdaSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === CDS_COURSE_ID)) {
        const cdsSeed = buildDigitalTransformationDemoSeed();
        store.classes.unshift(cdsSeed.lmsClass);
        store.modules.push(...cdsSeed.modules);
        store.items.push(...cdsSeed.items);
        store.announcements.push(...cdsSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === AIB_COURSE_ID)) {
        const aibSeed = buildAiInBusinessDemoSeed();
        store.classes.unshift(aibSeed.lmsClass);
        store.modules.push(...aibSeed.modules);
        store.items.push(...aibSeed.items);
        store.announcements.push(...aibSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === PEC_COURSE_ID)) {
        const pecSeed = buildPoliticalEconomyDemoSeed();
        store.classes.unshift(pecSeed.lmsClass);
        store.modules.push(...pecSeed.modules);
        store.items.push(...pecSeed.items);
        store.announcements.push(...pecSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === SDE_COURSE_ID)) {
        const sdeSeed = buildDigitalStrategyDemoSeed();
        store.classes.unshift(sdeSeed.lmsClass);
        store.modules.push(...sdeSeed.modules);
        store.items.push(...sdeSeed.items);
        store.announcements.push(...sdeSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === ACC_COURSE_ID)) {
        const accSeed = buildAccountingPrinciplesDemoSeed();
        store.classes.unshift(accSeed.lmsClass);
        store.modules.push(...accSeed.modules);
        store.items.push(...accSeed.items);
        store.announcements.push(...accSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === CPH_COURSE_ID)) {
        const cphSeed = buildPartyHistoryDemoSeed();
        store.classes.unshift(cphSeed.lmsClass);
        store.modules.push(...cphSeed.modules);
        store.items.push(...cphSeed.items);
        store.announcements.push(...cphSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === FTC_COURSE_ID)) {
        const ftcSeed = buildFinancialTechnologyDemoSeed();
        store.classes.unshift(ftcSeed.lmsClass);
        store.modules.push(...ftcSeed.modules);
        store.items.push(...ftcSeed.items);
        store.announcements.push(...ftcSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === GLW_COURSE_ID)) {
        const glwSeed = buildGeneralLawDemoSeed();
        store.classes.unshift(glwSeed.lmsClass);
        store.modules.push(...glwSeed.modules);
        store.items.push(...glwSeed.items);
        store.announcements.push(...glwSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === MCS_COURSE_ID)) {
        const mcsSeed = buildMultichannelSalesDemoSeed();
        store.classes.unshift(mcsSeed.lmsClass);
        store.modules.push(...mcsSeed.modules);
        store.items.push(...mcsSeed.items);
        store.announcements.push(...mcsSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === BIN_COURSE_ID)) {
        const binSeed = buildBusinessIntelligenceDemoSeed();
        store.classes.unshift(binSeed.lmsClass);
        store.modules.push(...binSeed.modules);
        store.items.push(...binSeed.items);
        store.announcements.push(...binSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === MIS_COURSE_ID)) {
        const misSeed = buildManagementInfoSystemsDemoSeed();
        store.classes.unshift(misSeed.lmsClass);
        store.modules.push(...misSeed.modules);
        store.items.push(...misSeed.items);
        store.announcements.push(...misSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === SEC_COURSE_ID)) {
        const secSeed = buildEcommerceSecurityDemoSeed();
        store.classes.unshift(secSeed.lmsClass);
        store.modules.push(...secSeed.modules);
        store.items.push(...secSeed.items);
        store.announcements.push(...secSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === LEAD_COURSE_ID)) {
        const leadSeed = buildLeadershipDemoSeed();
        store.classes.unshift(leadSeed.lmsClass);
        store.modules.push(...leadSeed.modules);
        store.items.push(...leadSeed.items);
        store.announcements.push(...leadSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === DEPJ_COURSE_ID)) {
        const depjSeed = buildDigitalEconomicsProjectDemoSeed();
        store.classes.unshift(depjSeed.lmsClass);
        store.modules.push(...depjSeed.modules);
        store.items.push(...depjSeed.items);
        store.announcements.push(...depjSeed.announcements);
        writeDemoStore(store);
      }
      if (!store.classes.some((c) => c.id === OBEH_COURSE_ID)) {
        const obehSeed = buildOrganizationalBehaviorDemoSeed();
        store.classes.unshift(obehSeed.lmsClass);
        store.modules.push(...obehSeed.modules);
        store.items.push(...obehSeed.items);
        store.announcements.push(...obehSeed.announcements);
        writeDemoStore(store);
      }
      return store;
    }
  } catch {
    // fallback to seed
  }
  const seed = createInitialDemoStore();
  writeDemoStore(seed);
  return seed;
}

function writeDemoStore(store: DemoStore): void {
  try {
    localStorage.setItem(DEMO_STORE_KEY, JSON.stringify(store));
  } catch {
    // ignore quota errors
  }
}

export function loginAsDemoStudent(): LmsStudentUser {
  const student: LmsStudentUser = {
    id: 'demo_student_01',
    email: 'sinhvien.demo@vneconomics.com',
    studentCode: 'SV2026001',
    fullName: tx({ vi: 'Sinh viên Học thử (Demo)', en: 'Demo Student', zh: '体验学生（演示）' }),
    className: 'K26-ECO1',
    authProvider: 'DEMO',
    createdAt: new Date().toISOString(),
  };
  setStoredStudentSession('DEMO_STUDENT_TOKEN', student);
  // Ensure demo store is initialized
  readDemoStore();
  return student;
}

// ---------------------------------------------------------------------------
// Student Auth API
// ---------------------------------------------------------------------------

export async function fetchLmsStudentAuthConfig(): Promise<{ googleClientId: string }> {
  const res = await apiRequestDetailed<{ ok?: boolean; googleClientId?: string }>(
    '/api/lms.php?action=student_auth_config',
  );
  return { googleClientId: res.ok && res.data?.googleClientId ? res.data.googleClientId : '' };
}

export async function studentRegister(input: {
  fullName: string;
  studentCode: string;
  className?: string;
  email: string;
  password: string;
}): Promise<{ ok: true; student: LmsStudentUser } | { ok: false; error: string }> {
  const res = await apiRequestDetailed<{ ok?: boolean; token?: string; student?: LmsStudentUser; error?: string }>(
    '/api/lms.php?action=student_register',
    { method: 'POST', body: JSON.stringify(input) },
  );
  if (res.ok && res.data?.token && res.data.student) {
    setStoredStudentSession(res.data.token, res.data.student);
    return { ok: true, student: res.data.student };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể đăng ký tài khoản sinh viên.', en: 'Could not register the student account.', zh: '无法注册学生账号。' }) };
}

export async function studentLogin(input: {
  email: string;
  password: string;
}): Promise<{ ok: true; student: LmsStudentUser } | { ok: false; error: string }> {
  const res = await apiRequestDetailed<{ ok?: boolean; token?: string; student?: LmsStudentUser; error?: string }>(
    '/api/lms.php?action=student_login',
    { method: 'POST', body: JSON.stringify(input) },
  );
  if (res.ok && res.data?.token && res.data.student) {
    setStoredStudentSession(res.data.token, res.data.student);
    return { ok: true, student: res.data.student };
  }
  return { ok: false, error: res.error || tx({ vi: 'Email hoặc mật khẩu không chính xác.', en: 'Incorrect email or password.', zh: '邮箱或密码不正确。' }) };
}

export async function studentGoogleLogin(
  credential: string,
): Promise<{ ok: true; student: LmsStudentUser } | { ok: false; error: string }> {
  const res = await apiRequestDetailed<{ ok?: boolean; token?: string; student?: LmsStudentUser; error?: string }>(
    '/api/lms.php?action=student_google_login',
    { method: 'POST', body: JSON.stringify({ credential }) },
  );
  if (res.ok && res.data?.token && res.data.student) {
    setStoredStudentSession(res.data.token, res.data.student);
    return { ok: true, student: res.data.student };
  }
  return { ok: false, error: res.error || tx({ vi: 'Đăng nhập Google thất bại.', en: 'Google sign-in failed.', zh: 'Google 登录失败。' }) };
}

export async function fetchStudentMe(): Promise<LmsStudentUser | null> {
  const token = getStoredStudentToken();
  if (!token) return null;
  if (token === 'DEMO_STUDENT_TOKEN') {
    return getStoredStudentProfile();
  }
  const res = await apiRequestDetailed<{ ok?: boolean; student?: LmsStudentUser }>(
    '/api/lms.php?action=student_me',
    { headers: buildStudentHeaders() },
  );
  if (res.ok && res.data?.student) {
    setStoredStudentSession(token, res.data.student);
    return res.data.student;
  }
  if (res.status === 401) {
    clearStoredStudentSession();
    return null;
  }
  return getStoredStudentProfile();
}

export async function studentUpdateProfile(input: {
  fullName: string;
  studentCode: string;
  className: string;
}): Promise<{ ok: true; student: LmsStudentUser } | { ok: false; error: string }> {
  if (isDemoStudentSession()) {
    const cur = getStoredStudentProfile();
    if (!cur) return { ok: false, error: tx({ vi: 'Chưa đăng nhập.', en: 'You are not signed in.', zh: '尚未登录。' }) };
    const updated = { ...cur, ...input };
    setStoredStudentSession('DEMO_STUDENT_TOKEN', updated);
    return { ok: true, student: updated };
  }
  const res = await apiRequestDetailed<{ ok?: boolean; token?: string; student?: LmsStudentUser; error?: string }>(
    '/api/lms.php?action=student_update_profile',
    {
      method: 'POST',
      headers: buildStudentHeaders(),
      body: JSON.stringify(input),
    },
  );
  if (res.ok && res.data?.student && res.data.token) {
    setStoredStudentSession(res.data.token, res.data.student);
    return { ok: true, student: res.data.student };
  }
  return { ok: false, error: res.error || tx({ vi: 'Cập nhật hồ sơ thất bại.', en: 'Could not update the profile.', zh: '更新个人资料失败。' }) };
}

// ---------------------------------------------------------------------------
// Public Class Preview
// ---------------------------------------------------------------------------

export async function fetchPublicLmsCatalog(): Promise<LmsCatalogCourse[]> {
  const res = await apiRequestDetailed<{ ok?: boolean; courses?: LmsCatalogCourse[] }>(
    '/api/lms.php?action=public_catalog',
  );
  if (res.ok && Array.isArray(res.data?.courses)) {
    return res.data.courses;
  }
  const store = readDemoStore();
  return store.classes
    .filter((c) => c.enrollmentMode === 'OPEN_CATALOG' && c.status === 'PUBLISHED')
    .map((c) => ({
      ...c,
      modulesCount: store.modules.filter((m) => m.classId === c.id && m.isPublished).length,
      itemsCount: store.items.filter((i) => i.classId === c.id && i.isPublished).length,
      studentsCount: store.enrolledClassIds.includes(c.id) ? 1 : 0,
    }));
}

export async function lookupLmsClassByCode(
  joinCode: string,
): Promise<{ ok: true; lmsClass: LmsClass & { studentsCount?: number } } | { ok: false; error: string }> {
  const clean = joinCode.trim().toUpperCase();
  if (!clean) return { ok: false, error: tx({ vi: 'Vui lòng nhập mã lớp.', en: 'Please enter a class code.', zh: '请输入班级代码。' }) };
  const res = await apiRequestDetailed<{ ok?: boolean; lmsClass?: LmsClass & { studentsCount?: number }; error?: string }>(
    `/api/lms.php?action=lookup_class&joinCode=${encodeURIComponent(clean)}`,
  );
  if (res.ok && res.data?.lmsClass) {
    return { ok: true, lmsClass: res.data.lmsClass };
  }
  const demo = readDemoStore();
  const found = demo.classes.find((c) => c.joinCode.toUpperCase() === clean);
  if (found) return { ok: true, lmsClass: { ...found, studentsCount: 28 } };
  return { ok: false, error: res.error || tx({ vi: 'Không tìm thấy lớp ôn tập với mã này.', en: 'No class found with this code.', zh: '未找到该代码对应的班级。' }) };
}

// ---------------------------------------------------------------------------
// Student Learning Endpoints
// ---------------------------------------------------------------------------

export async function fetchStudentDashboard(): Promise<{
  classes: LmsStudentDashboardClass[];
  stats: LmsStudentDashboardStats;
}> {
  if (isDemoStudentSession()) {
    const store = readDemoStore();
    let totalCompletedAll = 0;
    let totalItemsAll = 0;
    const classes: LmsStudentDashboardClass[] = store.classes
      .filter((c) => store.enrolledClassIds.includes(c.id))
      .map((c) => {
        const pubItems = store.items.filter((it) => it.classId === c.id && it.isPublished);
        const completed = pubItems.filter(
          (it) => store.progress.find((p) => p.itemId === it.id)?.status === 'COMPLETED',
        ).length;
        const next = pubItems.find(
          (it) => store.progress.find((p) => p.itemId === it.id)?.status !== 'COMPLETED',
        );
        totalCompletedAll += completed;
        totalItemsAll += pubItems.length;
        return {
          ...c,
          enrollmentStatus: 'ACTIVE',
          enrolledAt: c.createdAt,
          lastAccessedAt: new Date().toISOString(),
          totalItems: pubItems.length,
          completedItems: completed,
          completionPercent: pubItems.length ? Math.round((completed / pubItems.length) * 100) : 0,
          avgQuizPercent: null,
          nextItemTitle: next?.title || '',
        };
      });
    return {
      classes,
      stats: {
        enrolledCount: classes.length,
        pendingCount: 0,
        completedItems: totalCompletedAll,
        totalItems: totalItemsAll,
        overallPercent: totalItemsAll ? Math.round((totalCompletedAll / totalItemsAll) * 100) : 0,
      },
    };
  }

  const res = await apiRequestDetailed<{
    ok?: boolean;
    classes?: LmsStudentDashboardClass[];
    stats?: LmsStudentDashboardStats;
  }>('/api/lms.php?action=student_dashboard', { headers: buildStudentHeaders() });

  if (res.ok && res.data?.classes) {
    return {
      classes: res.data.classes,
      stats: res.data.stats || {
        enrolledCount: res.data.classes.length,
        pendingCount: 0,
        completedItems: 0,
        totalItems: 0,
        overallPercent: 0,
      },
    };
  }
  return {
    classes: [],
    stats: { enrolledCount: 0, pendingCount: 0, completedItems: 0, totalItems: 0, overallPercent: 0 },
  };
}

export async function studentJoinClass(
  joinCode: string,
): Promise<{ ok: true; status: LmsEnrollmentStatus; lmsClass: LmsClass } | { ok: false; error: string }> {
  const clean = joinCode.trim().toUpperCase();
  if (isDemoStudentSession()) {
    const store = readDemoStore();
    const found = store.classes.find((c) => c.joinCode.toUpperCase() === clean);
    if (!found) return { ok: false, error: tx({ vi: 'Chế độ Demo chỉ có lớp mẫu VNE101 hoặc khóa mở MACRO1 / MICRO1 / STAT01.', en: 'Demo mode only has the VNE101 sample class and the open courses.', zh: '演示模式仅提供示例班级 VNE101 和公开课程。' }) };
    if (!store.enrolledClassIds.includes(found.id)) {
      store.enrolledClassIds.push(found.id);
      writeDemoStore(store);
    }
    return { ok: true, status: 'ACTIVE', lmsClass: found };
  }

  const res = await apiRequestDetailed<{
    ok?: boolean;
    status?: LmsEnrollmentStatus;
    lmsClass?: LmsClass;
    error?: string;
  }>('/api/lms.php?action=join_class', {
    method: 'POST',
    headers: buildStudentHeaders(),
    body: JSON.stringify({ joinCode: clean }),
  });
  if (res.ok && res.data?.lmsClass) {
    return { ok: true, status: res.data.status || 'ACTIVE', lmsClass: res.data.lmsClass };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể tham gia lớp.', en: 'Could not join the class.', zh: '无法加入班级。' }) };
}

export async function studentLeaveClass(classId: string): Promise<boolean> {
  if (isDemoStudentSession()) {
    const store = readDemoStore();
    store.enrolledClassIds = store.enrolledClassIds.filter((id) => id !== classId);
    writeDemoStore(store);
    return true;
  }
  const res = await apiRequestDetailed('/api/lms.php?action=leave_class', {
    method: 'POST',
    headers: buildStudentHeaders(),
    body: JSON.stringify({ classId }),
  });
  return res.ok;
}

export async function fetchStudentClassView(
  classId: string,
): Promise<{ ok: true; data: LmsStudentClassView } | { ok: false; error: string }> {
  if (isDemoStudentSession()) {
    const store = readDemoStore();
    const cls = store.classes.find((c) => c.id === classId);
    if (!cls) return { ok: false, error: tx({ vi: 'Không tìm thấy lớp mẫu.', en: 'Sample class not found.', zh: '未找到示例班级。' }) };
    return {
      ok: true,
      data: {
        lmsClass: cls,
        modules: store.modules.filter((m) => m.classId === classId && m.isPublished).sort((a, b) => a.sortOrder - b.sortOrder),
        items: store.items.filter((i) => i.classId === classId && i.isPublished).sort((a, b) => a.sortOrder - b.sortOrder),
        announcements: store.announcements.filter((a) => a.classId === classId),
        progress: store.progress.filter((p) => p.classId === classId),
        qaPosts: store.qaPosts.filter((q) => q.classId === classId),
      },
    };
  }

  const res = await apiRequestDetailed<LmsStudentClassView & { ok?: boolean; error?: string }>(
    `/api/lms.php?action=student_class_view&classId=${encodeURIComponent(classId)}`,
    { headers: buildStudentHeaders() },
  );
  if (res.ok && res.data?.lmsClass) {
    return { ok: true, data: res.data };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể tải dữ liệu lớp học.', en: 'Could not load the class.', zh: '无法加载班级数据。' }) };
}

export async function saveStudentProgress(input: {
  classId: string;
  itemId: string;
  status: LmsProgressStatus;
  score?: number | null;
  maxScore?: number | null;
  incrementAttempt?: boolean;
  payload?: LmsProgressPayload;
}): Promise<LmsProgressRecord | null> {
  if (isDemoStudentSession()) {
    const store = readDemoStore();
    const now = new Date().toISOString();
    const idx = store.progress.findIndex((p) => p.itemId === input.itemId);
    let rec: LmsProgressRecord;
    if (idx >= 0) {
      const ex = store.progress[idx];
      const nextBest =
        input.score !== undefined && input.score !== null
          ? ex.bestScore === null
            ? input.score
            : Math.max(ex.bestScore, input.score)
          : ex.bestScore;
      rec = {
        ...ex,
        status: input.status,
        score: input.score !== undefined ? input.score : ex.score,
        maxScore: input.maxScore !== undefined ? input.maxScore : ex.maxScore,
        attemptsCount: ex.attemptsCount + (input.incrementAttempt ? 1 : 0),
        bestScore: nextBest,
        payload: input.payload || ex.payload,
        completedAt: input.status === 'COMPLETED' ? ex.completedAt || now : ex.completedAt,
        updatedAt: now,
      };
      store.progress[idx] = rec;
    } else {
      rec = {
        id: makeId('demo_prg'),
        classId: input.classId,
        itemId: input.itemId,
        studentId: 'demo_student_01',
        status: input.status,
        score: input.score ?? null,
        maxScore: input.maxScore ?? null,
        attemptsCount: input.incrementAttempt ? 1 : 0,
        bestScore: input.score ?? null,
        payload: input.payload || {},
        completedAt: input.status === 'COMPLETED' ? now : '',
        updatedAt: now,
      };
      store.progress.push(rec);
    }
    writeDemoStore(store);
    return rec;
  }

  const res = await apiRequestDetailed<{ ok?: boolean; progress?: LmsProgressRecord; pointsAwarded?: number }>(
    '/api/lms.php?action=save_progress',
    {
      method: 'POST',
      headers: buildStudentHeaders(),
      body: JSON.stringify(input),
    },
  );
  if (res.ok && res.data?.pointsAwarded) {
    window.dispatchEvent(new CustomEvent(LMS_POINTS_EVENT, { detail: res.data.pointsAwarded }));
  }
  return res.ok && res.data?.progress ? res.data.progress : null;
}

export async function studentPostQa(input: {
  classId: string;
  itemId?: string;
  parentId?: string;
  content: string;
}): Promise<{ ok: true; qaPost: LmsQaPost } | { ok: false; error: string }> {
  if (isDemoStudentSession()) {
    const store = readDemoStore();
    const stu = getStoredStudentProfile();
    const qaPost: LmsQaPost = {
      id: makeId('demo_qa'),
      classId: input.classId,
      itemId: input.itemId || '',
      parentId: input.parentId || '',
      authorRole: 'STUDENT',
      authorId: stu?.id || 'demo_student_01',
      authorName: stu?.fullName || 'Sinh viên Demo',
      studentCode: stu?.studentCode || 'SV2026001',
      content: input.content,
      isResolved: false,
      isPinned: false,
      createdAt: new Date().toISOString(),
    };
    store.qaPosts.push(qaPost);
    writeDemoStore(store);
    return { ok: true, qaPost };
  }

  const res = await apiRequestDetailed<{ ok?: boolean; qaPost?: LmsQaPost; error?: string }>(
    '/api/lms.php?action=post_qa',
    {
      method: 'POST',
      headers: buildStudentHeaders(),
      body: JSON.stringify(input),
    },
  );
  if (res.ok && res.data?.qaPost) {
    return { ok: true, qaPost: res.data.qaPost };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể gửi câu hỏi.', en: 'Could not send the question.', zh: '无法发送问题。' }) };
}

// ---------------------------------------------------------------------------
// Instructor Management API (uses Admin Bearer token, demo fallback offline)
// ---------------------------------------------------------------------------

export async function fetchInstructorLmsClasses(): Promise<{
  classes: LmsClassSummary[];
  isOfflineDemo: boolean;
}> {
  const res = await apiRequestDetailed<{ ok?: boolean; classes?: LmsClassSummary[] }>(
    '/api/lms.php?action=instructor_classes',
    { headers: buildAdminHeaders() },
  );
  if (res.ok && res.data?.classes) {
    return { classes: res.data.classes, isOfflineDemo: false };
  }
  const store = readDemoStore();
  return {
    isOfflineDemo: true,
    classes: store.classes.map((c) => ({
      ...c,
      modulesCount: store.modules.filter((m) => m.classId === c.id).length,
      itemsCount: store.items.filter((i) => i.classId === c.id).length,
      studentsCount: 1,
      pendingCount: 0,
      qaUnresolvedCount: store.qaPosts.filter((q) => q.classId === c.id && !q.parentId && !q.isResolved).length,
    })),
  };
}

export async function instructorCreateLmsClass(
  input: Partial<LmsClass> & { title: string },
): Promise<{ ok: true; lmsClass: LmsClassSummary } | { ok: false; error: string }> {
  const res = await apiRequestDetailed<{ ok?: boolean; lmsClass?: LmsClassSummary; error?: string }>(
    '/api/lms.php?action=create_class',
    {
      method: 'POST',
      headers: buildAdminHeaders(),
      body: JSON.stringify(input),
    },
  );
  if (res.ok && res.data?.lmsClass) {
    return { ok: true, lmsClass: res.data.lmsClass };
  }
  if (!res.status) {
    // Offline local demo fallback
    const store = readDemoStore();
    const now = new Date().toISOString();
    const cls: LmsClass = {
      id: makeId('demo_lcls'),
      ownerId: 'DEMO_INSTRUCTOR',
      courseId: input.courseId || '',
      title: input.title,
      description: input.description || '',
      semester: input.semester || '',
      joinCode: makeDemoJoinCode(),
      coverTheme: input.coverTheme || 'ocean-indigo',
      enrollmentMode: input.enrollmentMode || 'OPEN_CODE',
      status: input.status || 'PUBLISHED',
      allowQa: input.allowQa !== false,
      createdAt: now,
      updatedAt: now,
    };
    store.classes.unshift(cls);
    store.enrolledClassIds.push(cls.id);
    store.modules.push({
      id: makeId('demo_mod'),
      classId: cls.id,
      title: tx({ vi: 'Chương 1: Tài liệu tổng quan & Đề cương ôn tập', en: 'Chapter 1: Overview & Study Guide', zh: '第 1 章：概览资料与复习提纲' }),
      description: tx({ vi: 'Thêm slide bài giảng, PDF hoặc bài quiz ôn tập vào đây.', en: 'Add lecture slides, PDFs or review quizzes here.', zh: '在此添加课件、PDF 或复习测验。' }),
      sortOrder: 0,
      isPublished: true,
      createdAt: now,
      updatedAt: now,
    });
    writeDemoStore(store);
    return {
      ok: true,
      lmsClass: {
        ...cls,
        modulesCount: 1,
        itemsCount: 0,
        studentsCount: 0,
        pendingCount: 0,
        qaUnresolvedCount: 0,
      },
    };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể tạo lớp LMS.', en: 'Could not create the LMS class.', zh: '无法创建 LMS 班级。' }) };
}

export async function instructorUpdateLmsClass(
  input: Partial<LmsClass> & { id: string },
): Promise<{ ok: true; lmsClass: LmsClass } | { ok: false; error: string }> {
  const res = await apiRequestDetailed<{ ok?: boolean; lmsClass?: LmsClass; error?: string }>(
    '/api/lms.php?action=update_class',
    {
      method: 'POST',
      headers: buildAdminHeaders(),
      body: JSON.stringify(input),
    },
  );
  if (res.ok && res.data?.lmsClass) {
    return { ok: true, lmsClass: res.data.lmsClass };
  }
  if (!res.status) {
    const store = readDemoStore();
    const idx = store.classes.findIndex((c) => c.id === input.id);
    if (idx >= 0) {
      store.classes[idx] = { ...store.classes[idx], ...input, updatedAt: new Date().toISOString() };
      writeDemoStore(store);
      return { ok: true, lmsClass: store.classes[idx] };
    }
  }
  return { ok: false, error: res.error || tx({ vi: 'Cập nhật lớp LMS thất bại.', en: 'Could not update the LMS class.', zh: '更新 LMS 班级失败。' }) };
}

export async function instructorDeleteLmsClass(classId: string): Promise<boolean> {
  const res = await apiRequestDetailed('/api/lms.php?action=delete_class', {
    method: 'POST',
    headers: buildAdminHeaders(),
    body: JSON.stringify({ classId }),
  });
  if (res.ok) return true;
  if (!res.status) {
    const store = readDemoStore();
    store.classes = store.classes.filter((c) => c.id !== classId);
    store.modules = store.modules.filter((m) => m.classId !== classId);
    store.items = store.items.filter((i) => i.classId !== classId);
    writeDemoStore(store);
    return true;
  }
  return false;
}

export async function fetchInstructorLmsClassDetail(
  classId: string,
): Promise<{ ok: true; data: LmsInstructorClassDetail } | { ok: false; error: string }> {
  const res = await apiRequestDetailed<LmsInstructorClassDetail & { ok?: boolean; error?: string }>(
    `/api/lms.php?action=instructor_class_detail&classId=${encodeURIComponent(classId)}`,
    { headers: buildAdminHeaders() },
  );
  if (res.ok && res.data?.lmsClass) {
    return { ok: true, data: res.data };
  }
  const store = readDemoStore();
  const cls = store.classes.find((c) => c.id === classId);
  if (cls) {
    const pubItems = store.items.filter((i) => i.classId === classId && i.isPublished);
    const completed = pubItems.filter(
      (it) => store.progress.find((p) => p.itemId === it.id)?.status === 'COMPLETED',
    ).length;
    return {
      ok: true,
      data: {
        lmsClass: cls,
        modules: store.modules.filter((m) => m.classId === classId).sort((a, b) => a.sortOrder - b.sortOrder),
        items: store.items.filter((i) => i.classId === classId).sort((a, b) => a.sortOrder - b.sortOrder),
        announcements: store.announcements.filter((a) => a.classId === classId),
        enrollments: [
          {
            id: 'demo_enr_1',
            classId,
            studentId: 'demo_student_01',
            email: 'sinhvien.demo@vneconomics.com',
            studentCode: 'SV2026001',
            fullName: tx({ vi: 'Sinh viên Học thử (Demo)', en: 'Demo Student', zh: '体验学生（演示）' }),
            className: 'K26-ECO1',
            status: 'ACTIVE',
            enrolledAt: cls.createdAt,
            lastAccessedAt: new Date().toISOString(),
            completedItems: completed,
            totalItems: pubItems.length,
            completionPercent: pubItems.length ? Math.round((completed / pubItems.length) * 100) : 0,
            avgQuizPercent: null,
          },
        ],
        progressList: store.progress.filter((p) => p.classId === classId),
        qaPosts: store.qaPosts.filter((q) => q.classId === classId),
      },
    };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể tải chi tiết lớp LMS.', en: 'Could not load the LMS class details.', zh: '无法加载 LMS 班级详情。' }) };
}

export async function instructorSaveModule(
  input: Partial<LmsModule> & { classId: string; title: string },
): Promise<{ ok: true; module: LmsModule } | { ok: false; error: string }> {
  const res = await apiRequestDetailed<{ ok?: boolean; module?: LmsModule; error?: string }>(
    '/api/lms.php?action=save_module',
    {
      method: 'POST',
      headers: buildAdminHeaders(),
      body: JSON.stringify(input),
    },
  );
  if (res.ok && res.data?.module) return { ok: true, module: res.data.module };
  if (!res.status) {
    const store = readDemoStore();
    const now = new Date().toISOString();
    let mod: LmsModule;
    if (input.id) {
      const idx = store.modules.findIndex((m) => m.id === input.id);
      if (idx < 0) return { ok: false, error: 'Not found' };
      mod = { ...store.modules[idx], ...input, updatedAt: now };
      store.modules[idx] = mod;
    } else {
      mod = {
        id: makeId('demo_mod'),
        classId: input.classId,
        title: input.title,
        description: input.description || '',
        sortOrder: store.modules.filter((m) => m.classId === input.classId).length,
        isPublished: input.isPublished !== false,
        createdAt: now,
        updatedAt: now,
      };
      store.modules.push(mod);
    }
    writeDemoStore(store);
    return { ok: true, module: mod };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể lưu chương.', en: 'Could not save the chapter.', zh: '无法保存章节。' }) };
}

export async function instructorDeleteModule(classId: string, moduleId: string): Promise<boolean> {
  const res = await apiRequestDetailed('/api/lms.php?action=delete_module', {
    method: 'POST',
    headers: buildAdminHeaders(),
    body: JSON.stringify({ classId, moduleId }),
  });
  if (res.ok) return true;
  if (!res.status) {
    const store = readDemoStore();
    store.items = store.items.filter((i) => !(i.classId === classId && i.moduleId === moduleId));
    store.modules = store.modules.filter((m) => !(m.classId === classId && m.id === moduleId));
    writeDemoStore(store);
    return true;
  }
  return false;
}

export async function instructorSaveItem(
  input: Partial<LmsItem> & { classId: string; moduleId: string; title: string },
): Promise<{ ok: true; item: LmsItem } | { ok: false; error: string }> {
  const res = await apiRequestDetailed<{ ok?: boolean; item?: LmsItem; error?: string }>(
    '/api/lms.php?action=save_item',
    {
      method: 'POST',
      headers: buildAdminHeaders(),
      body: JSON.stringify(input),
    },
  );
  if (res.ok && res.data?.item) return { ok: true, item: res.data.item };
  if (!res.status) {
    const store = readDemoStore();
    const now = new Date().toISOString();
    let item: LmsItem;
    if (input.id) {
      const idx = store.items.findIndex((i) => i.id === input.id);
      if (idx < 0) return { ok: false, error: 'Not found' };
      item = { ...store.items[idx], ...input, updatedAt: now };
      store.items[idx] = item;
    } else {
      item = {
        id: makeId('demo_item'),
        classId: input.classId,
        moduleId: input.moduleId,
        itemType: input.itemType || 'DOCUMENT',
        title: input.title,
        summary: input.summary || '',
        contentText: input.contentText || '',
        fileUrl: input.fileUrl || '',
        fileName: input.fileName || '',
        fileSize: input.fileSize || 0,
        fileMime: input.fileMime || '',
        externalUrl: input.externalUrl || '',
        config: input.config || {},
        estimatedMinutes: input.estimatedMinutes || 10,
        sortOrder: store.items.filter((i) => i.moduleId === input.moduleId).length,
        isPublished: input.isPublished !== false,
        createdAt: now,
        updatedAt: now,
      };
      store.items.push(item);
    }
    writeDemoStore(store);
    return { ok: true, item };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể lưu tài liệu / bài ôn.', en: 'Could not save the material.', zh: '无法保存学习资料。' }) };
}

export async function instructorDeleteItem(classId: string, itemId: string): Promise<boolean> {
  const res = await apiRequestDetailed('/api/lms.php?action=delete_item', {
    method: 'POST',
    headers: buildAdminHeaders(),
    body: JSON.stringify({ classId, itemId }),
  });
  if (res.ok) return true;
  if (!res.status) {
    const store = readDemoStore();
    store.items = store.items.filter((i) => !(i.classId === classId && i.id === itemId));
    writeDemoStore(store);
    return true;
  }
  return false;
}

export interface LmsStorageStatus {
  plan: 'FREE' | 'PREMIUM';
  isMasterAdmin: boolean;
  r2Configured: boolean;
  maxH5pMb: number;
}

export async function fetchLmsStorageStatus(): Promise<LmsStorageStatus> {
  const res = await apiRequestDetailed<Partial<LmsStorageStatus> & { ok?: boolean }>(
    '/api/lms.php?action=lms_storage_status',
    { headers: buildAdminHeaders() },
  );
  if (res.ok && res.data?.ok) {
    return {
      plan: res.data.plan === 'PREMIUM' ? 'PREMIUM' : 'FREE',
      isMasterAdmin: Boolean(res.data.isMasterAdmin),
      r2Configured: Boolean(res.data.r2Configured),
      maxH5pMb: res.data.maxH5pMb || 25,
    };
  }
  return {
    plan: 'FREE',
    isMasterAdmin: false,
    r2Configured: false,
    maxH5pMb: 25,
  };
}

export async function instructorUploadH5p(
  file: File,
): Promise<
  | {
      ok: true;
      storage: 'CLOUDFLARE_R2' | 'LOCAL';
      h5pUrl: string;
      packageId: string;
      fileCount: number;
      totalBytes: number;
    }
  | { ok: false; error: string }
> {
  const form = new FormData();
  form.append('file', file);
  try {
    const resp = await fetch(resolveApiUrl('/api/lms.php?action=upload_h5p'), {
      method: 'POST',
      headers: buildAdminHeaders(),
      body: form,
    });
    const data = await resp.json().catch(() => null);
    if (resp.ok && data?.ok && data.h5pUrl) {
      return {
        ok: true,
        storage: data.storage === 'CLOUDFLARE_R2' ? 'CLOUDFLARE_R2' : 'LOCAL',
        h5pUrl: String(data.h5pUrl),
        packageId: String(data.packageId || ''),
        fileCount: Number(data.fileCount || 0),
        totalBytes: Number(data.totalBytes || 0),
      };
    }
    return { ok: false, error:
        (data?.error && (await localizeServerMessage(String(data.error)))) ||
        tx({ vi: 'Không thể tải gói .h5p lên.', en: 'Could not upload the .h5p package.', zh: '无法上传 .h5p 包。' }) };
  } catch {
    return { ok: false, error: tx({ vi: 'Lỗi kết nối máy chủ khi tải gói .h5p.', en: 'Connection error while uploading the .h5p package.', zh: '上传 .h5p 包时连接服务器出错。' }) };
  }
}

export async function instructorSaveAnnouncement(input: {
  classId: string;
  title: string;
  content: string;
  isPinned?: boolean;
}): Promise<{ ok: true; announcement: LmsAnnouncement } | { ok: false; error: string }> {
  const res = await apiRequestDetailed<{ ok?: boolean; announcement?: LmsAnnouncement; error?: string }>(
    '/api/lms.php?action=save_announcement',
    {
      method: 'POST',
      headers: buildAdminHeaders(),
      body: JSON.stringify(input),
    },
  );
  if (res.ok && res.data?.announcement) return { ok: true, announcement: res.data.announcement };
  if (!res.status) {
    const store = readDemoStore();
    const ann: LmsAnnouncement = {
      id: makeId('demo_ann'),
      classId: input.classId,
      authorName: tx({ vi: 'Giảng viên', en: 'Instructor', zh: '讲师' }),
      title: input.title,
      content: input.content,
      isPinned: Boolean(input.isPinned),
      createdAt: new Date().toISOString(),
    };
    store.announcements.unshift(ann);
    writeDemoStore(store);
    return { ok: true, announcement: ann };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể đăng thông báo.', en: 'Could not post the announcement.', zh: '无法发布公告。' }) };
}

export async function instructorDeleteAnnouncement(classId: string, id: string): Promise<boolean> {
  const res = await apiRequestDetailed('/api/lms.php?action=delete_announcement', {
    method: 'POST',
    headers: buildAdminHeaders(),
    body: JSON.stringify({ classId, id }),
  });
  if (res.ok) return true;
  if (!res.status) {
    const store = readDemoStore();
    store.announcements = store.announcements.filter((a) => a.id !== id);
    writeDemoStore(store);
    return true;
  }
  return false;
}

export async function instructorReorderModules(
  classId: string,
  orderedIds: string[],
): Promise<boolean> {
  const res = await apiRequestDetailed('/api/lms.php?action=reorder_modules', {
    method: 'POST',
    headers: buildAdminHeaders(),
    body: JSON.stringify({ classId, orderedIds }),
  });
  if (res.ok) return true;
  if (!res.status) {
    const store = readDemoStore();
    orderedIds.forEach((id, idx) => {
      const m = store.modules.find((mod) => mod.id === id && mod.classId === classId);
      if (m) m.sortOrder = idx;
    });
    writeDemoStore(store);
    return true;
  }
  return false;
}

export async function instructorGradeSubmission(input: {
  classId: string;
  itemId: string;
  studentId: string;
  score: number;
  maxScore: number;
  teacherFeedback: string;
}): Promise<{ ok: true; progress: LmsProgressRecord } | { ok: false; error: string }> {
  const res = await apiRequestDetailed<{ ok?: boolean; progress?: LmsProgressRecord; error?: string }>(
    '/api/lms.php?action=instructor_grade_submission',
    {
      method: 'POST',
      headers: buildAdminHeaders(),
      body: JSON.stringify(input),
    },
  );
  if (res.ok && res.data?.progress) return { ok: true, progress: res.data.progress };
  if (!res.status) {
    const store = readDemoStore();
    const now = new Date().toISOString();
    const idx = store.progress.findIndex(
      (p) => p.itemId === input.itemId && p.studentId === input.studentId,
    );
    let rec: LmsProgressRecord;
    if (idx >= 0) {
      const ex = store.progress[idx];
      rec = {
        ...ex,
        status: 'COMPLETED',
        score: input.score,
        maxScore: input.maxScore,
        bestScore: ex.bestScore === null ? input.score : Math.max(ex.bestScore, input.score),
        payload: {
          ...ex.payload,
          teacherFeedback: input.teacherFeedback,
          gradedAt: now,
          gradedBy: tx({ vi: 'Giảng viên Demo', en: 'Demo Instructor', zh: '演示讲师' }),
        },
        completedAt: ex.completedAt || now,
        updatedAt: now,
      };
      store.progress[idx] = rec;
    } else {
      rec = {
        id: makeId('demo_prg'),
        classId: input.classId,
        itemId: input.itemId,
        studentId: input.studentId,
        status: 'COMPLETED',
        score: input.score,
        maxScore: input.maxScore,
        attemptsCount: 1,
        bestScore: input.score,
        payload: {
          teacherFeedback: input.teacherFeedback,
          gradedAt: now,
          gradedBy: tx({ vi: 'Giảng viên Demo', en: 'Demo Instructor', zh: '演示讲师' }),
        },
        completedAt: now,
        updatedAt: now,
      };
      store.progress.push(rec);
    }
    writeDemoStore(store);
    return { ok: true, progress: rec };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể lưu điểm chấm bài.', en: 'Could not save the grade.', zh: '无法保存评分。' }) };
}

export async function instructorUpdateEnrollment(
  classId: string,
  enrollmentId: string,
  status: LmsEnrollmentStatus,
): Promise<boolean> {
  const res = await apiRequestDetailed('/api/lms.php?action=update_enrollment', {
    method: 'POST',
    headers: buildAdminHeaders(),
    body: JSON.stringify({ classId, enrollmentId, status }),
  });
  return res.ok;
}

export async function instructorReplyQa(input: {
  classId: string;
  parentId: string;
  itemId: string;
  content: string;
}): Promise<{ ok: true; qaPost: LmsQaPost } | { ok: false; error: string }> {
  const res = await apiRequestDetailed<{ ok?: boolean; qaPost?: LmsQaPost; error?: string }>(
    '/api/lms.php?action=instructor_reply_qa',
    {
      method: 'POST',
      headers: buildAdminHeaders(),
      body: JSON.stringify(input),
    },
  );
  if (res.ok && res.data?.qaPost) return { ok: true, qaPost: res.data.qaPost };
  if (!res.status) {
    const store = readDemoStore();
    const reply: LmsQaPost = {
      id: makeId('demo_qa'),
      classId: input.classId,
      itemId: input.itemId,
      parentId: input.parentId,
      authorRole: 'INSTRUCTOR',
      authorId: 'DEMO_INSTRUCTOR',
      authorName: tx({ vi: 'Giảng viên', en: 'Instructor', zh: '讲师' }),
      studentCode: 'GV',
      content: input.content,
      isResolved: false,
      isPinned: false,
      createdAt: new Date().toISOString(),
    };
    store.qaPosts.push(reply);
    const parent = store.qaPosts.find((q) => q.id === input.parentId);
    if (parent) parent.isResolved = true;
    writeDemoStore(store);
    return { ok: true, qaPost: reply };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể gửi phản hồi.', en: 'Could not send the reply.', zh: '无法发送回复。' }) };
}

export async function instructorToggleResolveQa(
  classId: string,
  id: string,
  isResolved: boolean,
): Promise<boolean> {
  const res = await apiRequestDetailed('/api/lms.php?action=toggle_resolve_qa', {
    method: 'POST',
    headers: buildAdminHeaders(),
    body: JSON.stringify({ classId, id, isResolved }),
  });
  return res.ok;
}

export async function instructorDeleteQa(classId: string, id: string): Promise<boolean> {
  const res = await apiRequestDetailed('/api/lms.php?action=delete_qa', {
    method: 'POST',
    headers: buildAdminHeaders(),
    body: JSON.stringify({ classId, id }),
  });
  if (res.ok) return true;
  if (!res.status) {
    const store = readDemoStore();
    store.qaPosts = store.qaPosts.filter((q) => q.id !== id && q.parentId !== id);
    writeDemoStore(store);
    return true;
  }
  return false;
}

// ---------------------------------------------------------------------------
// Course Reviews & Star Ratings (Public Read, Authenticated Student Write)
// ---------------------------------------------------------------------------

export function computeReviewSummary(reviews: LmsCourseReview[]): LmsCourseReviewSummary {
  const distribution: Record<1 | 2 | 3 | 4 | 5, number> = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 };
  let sum = 0;
  let total = 0;
  for (const r of reviews) {
    const star = Math.max(1, Math.min(5, Math.round(r.rating))) as 1 | 2 | 3 | 4 | 5;
    distribution[star] += 1;
    sum += star;
    total += 1;
  }
  return {
    averageRating: total > 0 ? Math.round((sum / total) * 10) / 10 : 0,
    totalReviews: total,
    distribution,
  };
}

export async function fetchCourseReviews(classId: string): Promise<{
  summary: LmsCourseReviewSummary;
  reviews: LmsCourseReview[];
}> {
  const res = await apiRequestDetailed<{
    ok?: boolean;
    summary?: LmsCourseReviewSummary;
    reviews?: LmsCourseReview[];
  }>(`/api/lms.php?action=course_reviews&classId=${encodeURIComponent(classId)}`);

  if (res.ok && res.data?.summary) {
    return {
      summary: res.data.summary,
      reviews: res.data.reviews || [],
    };
  }
  // Demo / offline fallback (read-only list)
  const store = readDemoStore();
  const list = (store.reviews || []).filter((r) => r.classId === classId);
  return {
    summary: computeReviewSummary(list),
    reviews: list,
  };
}

export async function saveCourseReview(input: {
  classId: string;
  rating: number;
  comment: string;
}): Promise<
  | { ok: true; review: LmsCourseReview; summary: LmsCourseReviewSummary }
  | { ok: false; error: string; requiresLogin?: boolean }
> {
  if (!getStoredStudentToken() || isDemoStudentSession()) {
    return {
      ok: false,
      requiresLogin: true,
      error: tx({ vi: 'Vui lòng đăng nhập tài khoản sinh viên để đánh giá và cho sao khóa học.', en: 'Please sign in with a student account to rate this course.', zh: '请登录学生账号后再评价课程。' }),
    };
  }
  const res = await apiRequestDetailed<{
    ok?: boolean;
    review?: LmsCourseReview;
    summary?: LmsCourseReviewSummary;
    error?: string;
  }>('/api/lms.php?action=save_review', {
    method: 'POST',
    headers: buildStudentHeaders(),
    body: JSON.stringify(input),
  });
  if (res.ok && res.data?.review && res.data?.summary) {
    return {
      ok: true,
      review: res.data.review,
      summary: res.data.summary,
    };
  }
  if (res.status === 401) {
    return {
      ok: false,
      requiresLogin: true,
      error: res.error || tx({ vi: 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại để đánh giá.', en: 'Your session has expired. Please sign in again to leave a review.', zh: '登录会话已过期，请重新登录后再评价。' }),
    };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể lưu đánh giá khóa học.', en: 'Could not save the course review.', zh: '无法保存课程评价。' }) };
}

export async function deleteCourseReview(classId: string): Promise<
  | { ok: true; summary: LmsCourseReviewSummary }
  | { ok: false; error: string; requiresLogin?: boolean }
> {
  if (!getStoredStudentToken() || isDemoStudentSession()) {
    return {
      ok: false,
      requiresLogin: true,
      error: tx({ vi: 'Vui lòng đăng nhập tài khoản sinh viên để xóa đánh giá.', en: 'Please sign in with a student account to delete the review.', zh: '请登录学生账号后再删除评价。' }),
    };
  }
  const res = await apiRequestDetailed<{
    ok?: boolean;
    summary?: LmsCourseReviewSummary;
    error?: string;
  }>('/api/lms.php?action=delete_review', {
    method: 'POST',
    headers: buildStudentHeaders(),
    body: JSON.stringify({ classId }),
  });
  if (res.ok && res.data?.summary) {
    return { ok: true, summary: res.data.summary };
  }
  return { ok: false, error: res.error || tx({ vi: 'Không thể xóa đánh giá.', en: 'Could not delete the review.', zh: '无法删除评价。' }) };
}
