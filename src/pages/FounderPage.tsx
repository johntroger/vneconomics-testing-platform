import React from 'react';
import { ContentLicenseFooter } from '../components/common/ContentLicenseNotice';
import { RelatedInternalLinks } from '../components/common/RelatedInternalLinks';
import { Link } from 'react-router-dom';
import {
  ArrowLeft,
  Award,
  BookOpen,
  Briefcase,
  Building2,
  ExternalLink,
  Globe,
  GraduationCap,
  Mail,
  Sparkles,
  UserCheck,
} from 'lucide-react';

import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useTranslation } from '../i18n';

interface LocalizedString {
  vi: string;
  en: string;
  zh: string;
}

interface CareerItem {
  period: LocalizedString;
  role: LocalizedString;
  org: LocalizedString;
  detail: LocalizedString;
  current?: boolean;
}

interface EducationItem {
  period: string;
  degree: LocalizedString;
  school: LocalizedString;
  dept: LocalizedString;
}

interface PublicationItem {
  year: string;
  kind: LocalizedString;
  title: LocalizedString;
  venue: LocalizedString;
  doi?: string;
  url?: string;
}

const CAREER_TIMELINE: CareerItem[] = [
  {
    period: { vi: '2025 – Nay', en: '2025 – Present', zh: '2025 – 至今' },
    role: {
      vi: 'Phó Trưởng Bộ môn Kinh tế số',
      en: 'Deputy Head of Digital Economy Department',
      zh: '数字经济系副主任',
    },
    org: {
      vi: 'Khoa Quản trị Kinh doanh — Trường ĐH Nguyễn Tất Thành (NTTU)',
      en: 'Faculty of Business Administration — Nguyen Tat Thanh University (NTTU)',
      zh: '工商管理学院 — 阮必成大学 (NTTU)',
    },
    detail: {
      vi: 'Điều hành chuyên môn Bộ môn Kinh tế số, chủ trì thiết kế chương trình đào tạo ngành Kinh tế số và tham gia kiểm định chất lượng giáo dục đại học (Thông tư 04, 17 & chuẩn UPM).',
      en: 'Lead academic operations for Digital Economy, spearhead curriculum design, and contribute to higher-education quality accreditation (MOET Circulars 04/17 & UPM standards).',
      zh: '负责数字经济系教学业务、主导数字经济专业培养方案设计，并参与高等教育质量评估（教育培训部第04/17号通知及UPM标准）。',
    },
    current: true,
  },
  {
    period: { vi: '2022 – Nay', en: '2022 – Present', zh: '2022 – 至今' },
    role: {
      vi: 'Giảng viên toàn thời gian ngành Digital Marketing',
      en: 'Full-Time Lecturer in Digital Marketing',
      zh: '数字营销全职讲师',
    },
    org: {
      vi: 'Khoa Quản trị Kinh doanh — Trường ĐH Nguyễn Tất Thành (NTTU)',
      en: 'Faculty of Business Administration — Nguyen Tat Thanh University (NTTU)',
      zh: '工商管理学院 — 阮必成大学 (NTTU)',
    },
    detail: {
      vi: 'Giảng dạy chuyên sâu Digital Marketing, Thương mại điện tử, Hành vi khách hàng trên nền tảng số và Ứng dụng AI trong tự động hóa Marketing.',
      en: 'Teach Digital Marketing, E-Commerce, Digital Consumer Behavior, and AI in Marketing Automation.',
      zh: '主讲数字营销、电子商务、数字消费者行为及人工智能营销自动化等课程。',
    },
    current: true,
  },
  {
    period: { vi: '2021 – Nay', en: '2021 – Present', zh: '2021 – 至今' },
    role: {
      vi: 'Nhà sáng lập & Quản trị viên (Founder & Admin)',
      en: 'Founder & Administrator',
      zh: '创始人兼管理员',
    },
    org: {
      vi: 'VNEconomics & VNEconomics Testing Platform',
      en: 'VNEconomics & VNEconomics Testing Platform',
      zh: 'VNEconomics 与 VNEconomics 测评平台',
    },
    detail: {
      vi: 'Xây dựng nền tảng học thuật mở VNEconomics (vneconomics.com) và hệ sinh thái công cụ khảo thí, điểm danh QR, tương tác lớp học thông minh.',
      en: 'Built the open academic platform VNEconomics (vneconomics.com) and an ecosystem for proctored testing, QR attendance, and smart classroom engagement.',
      zh: '创建开放学术平台 VNEconomics (vneconomics.com) 以及智慧测评、二维码考勤与课堂互动生态系统。',
    },
    current: true,
  },
  {
    period: { vi: '2021 – 2022', en: '2021 – 2022', zh: '2021 – 2022' },
    role: {
      vi: 'Senior Digital Marketing Specialist',
      en: 'Senior Digital Marketing Specialist',
      zh: '高级数字营销专员',
    },
    org: { vi: 'KPMG Vietnam', en: 'KPMG Vietnam', zh: '毕马威越南 (KPMG Vietnam)' },
    detail: {
      vi: 'Phụ trách chiến lược truyền thông số và tiếp thị thương hiệu tại khối dịch vụ chuyên nghiệp.',
      en: 'Led digital communications strategy and brand marketing in professional services.',
      zh: '负责专业服务板块的数字传播战略与品牌营销。',
    },
  },
  {
    period: { vi: '2020 – 2021', en: '2020 – 2021', zh: '2020 – 2021' },
    role: {
      vi: 'Digital Marketing & Association Specialist',
      en: 'Digital Marketing & Association Specialist',
      zh: '数字营销与合作拓展专员',
    },
    org: { vi: 'VeXeRe Joint Stock Company', en: 'VeXeRe Joint Stock Company', zh: 'VeXeRe 股份公司' },
    detail: {
      vi: 'Triển khai tăng trưởng số, vận hành chiến dịch SaaS & nền tảng đặt vé trực tuyến.',
      en: 'Executed digital growth, SaaS operations, and online ticketing platform campaigns.',
      zh: '负责数字增长推广、SaaS 运营及在线票务平台营销活动。',
    },
  },
  {
    period: { vi: '2017 – 2020', en: '2017 – 2020', zh: '2017 – 2020' },
    role: {
      vi: 'Senior Digital Planning Officer',
      en: 'Senior Digital Planning Officer',
      zh: '高级数字企划主管',
    },
    org: { vi: 'Chailease International Leasing Co., Ltd.', en: 'Chailease International Leasing Co., Ltd.', zh: '中租国际租赁有限公司 (Chailease)' },
    detail: {
      vi: 'Hoạch định kế hoạch Digital Marketing, CRM và phân tích dữ liệu khách hàng doanh nghiệp.',
      en: 'Planned Digital Marketing, CRM workflows, and B2B enterprise client analytics.',
      zh: '制定数字营销规划、CRM 流程管理及企业客户数据分析。',
    },
  },
  {
    period: { vi: '2016 – 2017', en: '2016 – 2017', zh: '2016 – 2017' },
    role: {
      vi: 'Marketing Executive',
      en: 'Marketing Executive',
      zh: '市场营销专员',
    },
    org: { vi: 'Prime Group', en: 'Prime Group', zh: 'Prime 集团' },
    detail: {
      vi: 'Thực thi các chiến dịch truyền thông và tiếp thị thương hiệu.',
      en: 'Executed brand marketing and communications campaigns.',
      zh: '执行品牌营销与传播推广活动。',
    },
  },
];

const EDUCATION_LIST: EducationItem[] = [
  {
    period: '2014 – 2017',
    degree: {
      vi: 'Thạc sĩ Quản trị Kinh doanh (MBA)',
      en: 'Master of Business Administration (MBA)',
      zh: '工商管理硕士 (MBA)',
    },
    school: {
      vi: 'Trường Đại học Kinh tế TP. Hồ Chí Minh (UEH)',
      en: 'University of Economics Ho Chi Minh City (UEH)',
      zh: '胡志明市经济大学 (UEH)',
    },
    dept: {
      vi: 'Khoa Quản trị Kinh doanh (School of Business Administration)',
      en: 'School of Business Administration',
      zh: '工商管理学院',
    },
  },
  {
    period: '2010 – 2014',
    degree: {
      vi: 'Cử nhân Quản trị Kinh doanh',
      en: 'Bachelor of Business Administration',
      zh: '工商管理学士',
    },
    school: {
      vi: 'Trường Đại học Kinh tế TP. Hồ Chí Minh (UEH)',
      en: 'University of Economics Ho Chi Minh City (UEH)',
      zh: '胡志明市经济大学 (UEH)',
    },
    dept: {
      vi: 'Khoa Quản trị Kinh doanh (School of Business Administration)',
      en: 'School of Business Administration',
      zh: '工商管理学院',
    },
  },
];

const RESEARCH_KEYWORDS: LocalizedString[] = [
  { vi: 'Digital Marketing', en: 'Digital Marketing', zh: '数字营销' },
  { vi: 'Kinh tế số (Digital Economy)', en: 'Digital Economy', zh: '数字经济' },
  { vi: 'Thương mại điện tử (E-Commerce)', en: 'E-Commerce', zh: '电子商务' },
  { vi: 'Hành vi người tiêu dùng số', en: 'Digital Consumer Behavior', zh: '数字消费者行为' },
  { vi: 'Social Media Marketing', en: 'Social Media Marketing', zh: '社交媒体营销' },
  { vi: 'Search Engine Optimization (SEO)', en: 'Search Engine Optimization (SEO)', zh: '搜索引擎优化 (SEO)' },
  { vi: 'Blockchain & Tài sản số', en: 'Blockchain & Digital Assets', zh: '区块链与数字资产' },
  { vi: 'AI & Marketing Automation', en: 'AI & Marketing Automation', zh: '人工智能与营销自动化' },
  { vi: 'Kiểm định Chất lượng Giáo dục ĐH', en: 'Higher-Ed Quality Accreditation', zh: '高等教育质量评估' },
];

const PUBLICATIONS: PublicationItem[] = [
  {
    year: '2026',
    kind: { vi: 'Sách chuyên khảo', en: 'Monograph', zh: '学术专著' },
    title: {
      vi: 'Thập kỷ Tài sản số Việt Nam: Pháp lý, Quản trị, Giáo dục, Marketing',
      en: "Vietnam's Digital Asset Decade: Law, Governance, Education & Marketing",
      zh: '越南数字资产十年：法律、治理、教育与营销',
    },
    venue: {
      vi: 'VNEconomics Publishing',
      en: 'VNEconomics Publishing',
      zh: 'VNEconomics Publishing',
    },
    url: 'https://vneconomics.com/product/thap-ky-tai-san-so-viet-nam-phap-ly-quan-tri-giao-duc-marketing/',
  },
  {
    year: '2023',
    kind: { vi: 'Chương sách / Giáo trình', en: 'Book Chapter / Textbook', zh: '教材章节' },
    title: {
      vi: 'Chapter 9: Digital Marketing',
      en: 'Chapter 9: Digital Marketing',
      zh: '第 9 章：数字营销',
    },
    venue: {
      vi: 'Giáo trình Nguyên lý Marketing (Principles of Marketing)',
      en: 'Principles of Marketing Textbook',
      zh: '《市场营销学原理》教材',
    },
  },
  {
    year: '2022',
    kind: { vi: 'Bài báo khoa học', en: 'Journal Article', zh: '学术期刊论文' },
    title: {
      vi: 'Ứng dụng mạng xã hội trong việc định hướng dư luận sinh viên tại các trường đại học ở Việt Nam',
      en: 'Applying Social Media to Shape Student Public Opinion at Vietnamese Universities',
      zh: '社交媒体在越南高校学生舆论引导中的应用研究',
    },
    venue: {
      vi: 'Tạp chí Khoa học và Công nghệ — Trường Đại học Nguyễn Tất Thành',
      en: 'Journal of Science and Technology — Nguyen Tat Thanh University',
      zh: '阮必成大学《科学技术》期刊',
    },
    doi: '10.55401/75z0j675',
    url: 'https://jst.ntt.edu.vn/index.php/jst/article/view/80',
  },
];

export const FounderPage: React.FC = () => {
  const { tx } = useTranslation();
  return (
    <div className="min-h-screen bg-gradient-to-b from-slate-50 via-surface-100 to-slate-100 flex flex-col">
      {/* Header */}
      <header className="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-8 py-3">
        <div className="max-w-5xl mx-auto flex flex-wrap items-center justify-between gap-3">
          <Link to="/" className="flex items-center gap-2.5 min-w-0 group">
            <div className="w-9 h-9 rounded-xl bg-white border border-slate-200 flex items-center justify-center p-1 shadow-sm shrink-0">
              <img src="/logo.png" alt="VNEconomics Logo" className="w-full h-full object-contain" />
            </div>
            <div className="min-w-0">
              <p className="text-sm font-extrabold text-ink-900 leading-none group-hover:text-brand-700 transition truncate">
                VNEconomics Testing
              </p>
              <p className="text-[11px] text-ink-500 mt-1 truncate">
                {tx({
                  vi: 'Hồ sơ Nhà sáng lập & Quản trị viên',
                  en: 'Founder & Platform Administrator Profile',
                  zh: '创始人兼平台管理员简介',
                })}
              </p>
            </div>
          </Link>
          <div className="flex items-center gap-2 shrink-0">
            <LanguageSwitcher variant="compact" />
            <Link
              to="/"
              className="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 text-xs font-bold flex items-center gap-1.5 transition shrink-0"
            >
              <ArrowLeft className="w-3.5 h-3.5" />
              {tx({ vi: 'Về trang chủ', en: 'Back to Home', zh: '返回首页' })}
            </Link>
          </div>
        </div>
      </header>

      <main className="flex-1 px-4 sm:px-8 py-6 sm:py-10">
        <div className="max-w-5xl mx-auto space-y-6">
          {/* Hero Profile Card */}
          <section className="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div className="bg-gradient-to-r from-brand-700 via-brand-600 to-indigo-700 px-6 py-4 text-white flex flex-wrap items-center justify-between gap-2">
              <span className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider bg-white/15 px-3 py-1 rounded-full">
                <UserCheck className="w-3.5 h-3.5" />
                {tx({
                  vi: 'Admin & Nhà sáng lập Nền tảng',
                  en: 'Platform Founder & Admin',
                  zh: '平台创始人兼管理员',
                })}
              </span>
              <a
                href="https://orcid.org/0009-0003-9206-916X"
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-1.5 text-xs font-mono font-bold bg-emerald-400/20 hover:bg-emerald-400/30 border border-emerald-200/40 text-white px-3 py-1 rounded-full transition"
              >
                <span className="w-4 h-4 rounded-full bg-[#A6CE39] text-slate-950 font-black text-[10px] flex items-center justify-center">
                  iD
                </span>
                ORCID: 0009-0003-9206-916X
                <ExternalLink className="w-3 h-3" />
              </a>
            </div>

            <div className="p-6 sm:p-8 flex flex-col md:flex-row gap-6 sm:gap-8 items-center md:items-start">
              <div className="w-44 h-44 sm:w-52 sm:h-52 rounded-2xl overflow-hidden border-4 border-slate-100 shadow-md shrink-0 bg-slate-100">
                <img
                  src="/assets/founder-tran-thanh-tung.jpg"
                  alt={tx({
                    vi: 'ThS. Trần Thanh Tùng — Nhà sáng lập VNEconomics',
                    en: 'Tran Thanh Tung, MBA — Founder of VNEconomics',
                    zh: '陈清松硕士 (Tran Thanh Tung, MBA) — VNEconomics 创始人',
                  })}
                  className="w-full h-full object-cover object-top"
                />
              </div>

              <div className="flex-1 space-y-4 text-center md:text-left">
                <div>
                  <h1 className="text-2xl sm:text-3xl font-extrabold text-ink-900 tracking-tight">
                    {tx({
                      vi: 'ThS. Trần Thanh Tùng',
                      en: 'Tran Thanh Tung',
                      zh: '陈清松硕士 (Tran Thanh Tung)',
                    })}{' '}
                    <span className="text-brand-700 font-bold text-lg sm:text-xl">
                      {tx({
                        vi: '(Tran Thanh Tung, MBA)',
                        en: '(MBA)',
                        zh: '(MBA)',
                      })}
                    </span>
                  </h1>
                  <p className="text-sm sm:text-base font-semibold text-brand-700 mt-1">
                    {tx({
                      vi: 'Phó Trưởng Bộ môn Kinh tế số • Giảng viên Khoa Quản trị Kinh doanh — Trường ĐH Nguyễn Tất Thành (NTTU)',
                      en: 'Deputy Head of Digital Economy • Lecturer, Faculty of Business Administration — NTTU',
                      zh: '数字经济系副主任 • 工商管理学院讲师 — 阮必成大学 (NTTU)',
                    })}
                  </p>
                  <p className="text-xs sm:text-sm text-ink-600 mt-1">
                    {tx({
                      vi: 'Nhà sáng lập & Quản trị hệ thống VNEconomics (TP. Hồ Chí Minh, Việt Nam)',
                      en: 'Founder & System Administrator of VNEconomics (Ho Chi Minh City, Vietnam)',
                      zh: 'VNEconomics 创始人兼系统管理员（越南胡志明市）',
                    })}
                  </p>
                </div>

                <p className="text-xs sm:text-sm text-ink-700 leading-relaxed text-left bg-slate-50 rounded-2xl p-4 border border-slate-200/70">
                  {tx({
                    vi: 'Thầy Trần Thanh Tùng tốt nghiệp Thạc sĩ Quản trị Kinh doanh (MBA) và Cử nhân Quản trị Kinh doanh tại Trường Đại học Kinh tế TP. Hồ Chí Minh (UEH). Trước khi gắn bó với sự nghiệp giảng dạy đại học, thầy có hơn 10 năm kinh nghiệm giữ các vị trí chuyên môn và quản lý trong lĩnh vực Digital Marketing, Chiến lược Marketing và CRM/Phân tích dữ liệu tại các doanh nghiệp đa quốc gia và công nghệ hàng đầu như KPMG Vietnam, Chailease International Leasing, VeXeRe và Prime Group.',
                    en: 'Tran Thanh Tung holds an MBA and Bachelor of Business Administration from the University of Economics Ho Chi Minh City (UEH). Prior to full-time university lecturing, he accumulated 10+ years of specialist and leadership experience in Digital Marketing, Marketing Strategy, and CRM/Analytics at KPMG Vietnam, Chailease International Leasing, VeXeRe, and Prime Group.',
                    zh: '陈清松（Tran Thanh Tung）毕业于胡志明市经济大学 (UEH)，获工商管理硕士 (MBA) 及学士学位。在投身高校教学之前，他在 KPMG Vietnam、Chailease International Leasing、VeXeRe 和 Prime Group 等跨国及科技企业拥有超过 10 年的数字营销、营销战略与 CRM/数据分析管理经验。',
                  })}
                </p>

                <div className="flex flex-wrap justify-center md:justify-start gap-2">
                  <a
                    href="mailto:tran.tung@ntt.edu.vn"
                    className="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-ink-800 text-xs font-bold inline-flex items-center gap-1.5 transition"
                  >
                    <Mail className="w-3.5 h-3.5 text-brand-600" />
                    tran.tung@ntt.edu.vn
                  </a>
                  <a
                    href="https://scholar.google.com/citations?user=e-69HSYAAAAJ&hl=en"
                    target="_blank"
                    rel="noopener noreferrer"
                    className="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-800 border border-blue-200 text-xs font-bold inline-flex items-center gap-1.5 transition"
                  >
                    <GraduationCap className="w-3.5 h-3.5" />
                    Google Scholar
                    <ExternalLink className="w-3 h-3" />
                  </a>
                  <a
                    href="https://www.linkedin.com/in/tranthanhtung37/"
                    target="_blank"
                    rel="noopener noreferrer"
                    className="px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-800 border border-sky-200 text-xs font-bold inline-flex items-center gap-1.5 transition"
                  >
                    <Briefcase className="w-3.5 h-3.5" />
                    LinkedIn
                    <ExternalLink className="w-3 h-3" />
                  </a>
                  <a
                    href="https://fba.ntt.edu.vn/kinh-te-so/"
                    target="_blank"
                    rel="noopener noreferrer"
                    className="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 text-xs font-bold inline-flex items-center gap-1.5 transition"
                  >
                    <Building2 className="w-3.5 h-3.5" />
                    {tx({
                      vi: 'Bộ môn Kinh tế số NTTU',
                      en: 'NTTU Digital Economy Dept.',
                      zh: 'NTTU 数字经济系',
                    })}
                    <ExternalLink className="w-3 h-3" />
                  </a>
                  <a
                    href="https://vneconomics.com"
                    target="_blank"
                    rel="noopener noreferrer"
                    className="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold inline-flex items-center gap-1.5 transition"
                  >
                    <Globe className="w-3.5 h-3.5" />
                    vneconomics.com
                    <ExternalLink className="w-3 h-3" />
                  </a>
                </div>
              </div>
            </div>
          </section>

          {/* Academic Mission & Research Keywords */}
          <div className="grid grid-cols-1 lg:grid-cols-5 gap-6">
            <section className="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-3">
              <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
                <Sparkles className="w-4 h-4 text-brand-600" />
                {tx({
                  vi: 'Định hướng Đào tạo & Hệ sinh thái VNEconomics',
                  en: 'Academic Mission & VNEconomics Ecosystem',
                  zh: '教学理念与 VNEconomics 生态体系',
                })}
              </h2>
              <p className="text-xs sm:text-sm text-ink-700 leading-relaxed">
                {tx({
                  vi: 'Tại Trường Đại học Nguyễn Tất Thành, thầy trực tiếp phụ trách thiết kế chương trình đào tạo ngành Kinh tế số và đóng góp tích cực vào công tác đảm bảo chất lượng, kiểm định chương trình đào tạo giáo dục đại học theo chuẩn Thông tư 04, Thông tư 17 của Bộ GD&ĐT và bộ tiêu chuẩn UPM.',
                  en: 'At Nguyen Tat Thanh University, he directly leads curriculum design for Digital Economy and contributes to higher-education quality assurance and accreditation under MOET Circulars 04/17 and UPM standards.',
                  zh: '在阮必成大学，他直接负责数字经济专业培养方案设计，并依据越南教育培训部第 04、17 号通知及 UPM 标准推动高等教育质量保障与评估工作。',
                })}
              </p>
              <p className="text-xs sm:text-sm text-ink-700 leading-relaxed">
                {tx({
                  vi: 'Bên cạnh công tác giảng dạy và nghiên cứu khoa học, thầy là người sáng lập VNEconomics (vneconomics.com) — nền tảng giáo dục mở về kinh tế số và công nghệ mới, cùng hệ thống VNEconomics Testing hỗ trợ giảng viên tổ chức kiểm tra chống gian lận, chấm tự luận Rubric, điểm danh QR định vị GPS, minigame và khảo sát lớp học theo thời gian thực.',
                  en: 'Alongside teaching and research, he founded VNEconomics (vneconomics.com) — an open education platform for digital economy and emerging tech — and VNEconomics Testing, empowering instructors with anti-cheat exams, rubric grading, GPS QR attendance, classroom minigames, and real-time polls.',
                  zh: '在教学科研之余，他创立了专注数字经济与前沿科技的开放教育平台 VNEconomics (vneconomics.com) 及 VNEconomics Testing 测评系统，助力教师开展防作弊考试、Rubric 主观题评分、GPS 二维码考勤、课堂小游戏和实时问卷互动。',
                })}
              </p>
            </section>

            <section className="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-3">
              <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
                <Award className="w-4 h-4 text-amber-600" />
                {tx({
                  vi: 'Lĩnh vực Giảng dạy & Nghiên cứu',
                  en: 'Teaching & Research Interests',
                  zh: '教学与研究领域',
                })}
              </h2>
              <div className="flex flex-wrap gap-2">
                {RESEARCH_KEYWORDS.map((kw) => (
                  <span
                    key={kw.en}
                    className="px-2.5 py-1 rounded-lg bg-slate-100 text-ink-800 border border-slate-200/80 text-xs font-semibold"
                  >
                    {tx(kw)}
                  </span>
                ))}
              </div>
            </section>
          </div>

          {/* Career Timeline & Education */}
          <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <section className="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-4">
              <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
                <Briefcase className="w-4 h-4 text-brand-600" />
                {tx({ vi: 'Quá trình Công tác', en: 'Career Experience', zh: '工作履历' })}
              </h2>
              <div className="space-y-3">
                {CAREER_TIMELINE.map((item) => (
                  <div
                    key={`${item.period.en}-${item.role.en}`}
                    className={`rounded-xl border p-3.5 space-y-1 ${
                      item.current
                        ? 'bg-brand-50/40 border-brand-200'
                        : 'bg-slate-50/70 border-slate-200/80'
                    }`}
                  >
                    <div className="flex flex-wrap items-center justify-between gap-2">
                      <h3 className="text-xs sm:text-sm font-extrabold text-ink-900">{tx(item.role)}</h3>
                      <span
                        className={`text-[11px] font-mono font-bold px-2 py-0.5 rounded-full ${
                          item.current
                            ? 'bg-brand-600 text-white'
                            : 'bg-slate-200 text-ink-700'
                        }`}
                      >
                        {tx(item.period)}
                      </span>
                    </div>
                    <p className="text-xs font-semibold text-brand-700">{tx(item.org)}</p>
                    <p className="text-xs text-ink-600 leading-relaxed">{tx(item.detail)}</p>
                  </div>
                ))}
              </div>
            </section>

            <section className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-4 h-fit">
              <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
                <GraduationCap className="w-4 h-4 text-indigo-600" />
                {tx({ vi: 'Quá trình Đào tạo', en: 'Education', zh: '教育背景' })}
              </h2>
              <div className="space-y-3">
                {EDUCATION_LIST.map((edu) => (
                  <div
                    key={edu.degree.en}
                    className="rounded-xl border border-indigo-100 bg-indigo-50/40 p-3.5 space-y-1"
                  >
                    <span className="inline-block text-[11px] font-mono font-bold text-indigo-700 bg-indigo-100 px-2 py-0.5 rounded-full">
                      {edu.period}
                    </span>
                    <h3 className="text-xs sm:text-sm font-extrabold text-ink-900 pt-0.5">
                      {tx(edu.degree)}
                    </h3>
                    <p className="text-xs font-semibold text-indigo-800">{tx(edu.school)}</p>
                    <p className="text-[11px] text-ink-600">{tx(edu.dept)}</p>
                  </div>
                ))}
              </div>
            </section>
          </div>

          {/* Selected Publications & Works */}
          <section className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-4">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
                <BookOpen className="w-4 h-4 text-emerald-600" />
                {tx({
                  vi: 'Công trình Khoa học & Giáo trình Tiêu biểu',
                  en: 'Selected Publications & Textbooks',
                  zh: '代表性学术著作与教材',
                })}
              </h2>
              <a
                href="https://orcid.org/0009-0003-9206-916X"
                target="_blank"
                rel="noopener noreferrer"
                className="text-xs font-bold text-brand-700 hover:underline inline-flex items-center gap-1"
              >
                {tx({
                  vi: 'Xem đầy đủ trên ORCID',
                  en: 'View Full Record on ORCID',
                  zh: '在 ORCID 查看完整记录',
                })}{' '}
                <ExternalLink className="w-3 h-3" />
              </a>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-3.5">
              {PUBLICATIONS.map((pub) => (
                <article
                  key={pub.title.en}
                  className="rounded-xl border border-slate-200 bg-slate-50/60 p-4 flex flex-col justify-between gap-3"
                >
                  <div className="space-y-1.5">
                    <div className="flex items-center justify-between gap-2">
                      <span className="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                        {tx(pub.kind)}
                      </span>
                      <span className="text-xs font-mono font-bold text-ink-500">{pub.year}</span>
                    </div>
                    <h3 className="text-xs sm:text-sm font-extrabold text-ink-900 leading-snug">
                      {tx(pub.title)}
                    </h3>
                    <p className="text-[11px] text-ink-600">{tx(pub.venue)}</p>
                    {pub.doi && (
                      <p className="text-[11px] font-mono text-ink-500">DOI: {pub.doi}</p>
                    )}
                  </div>
                  {pub.url && (
                    <a
                      href={pub.url}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="text-xs font-bold text-brand-700 hover:underline inline-flex items-center gap-1 pt-2 border-t border-slate-200/70"
                    >
                      {tx({ vi: 'Đọc chi tiết', en: 'Read More', zh: '查看详情' })}{' '}
                      <ExternalLink className="w-3 h-3" />
                    </a>
                  )}
                </article>
              ))}
            </div>
          </section>

          {/* Layer 2 Balanced Recommendations & Cross-Silo Bridges */}
          <RelatedInternalLinks currentPath="/founder" />
        </div>
      </main>
      <ContentLicenseFooter />
    </div>
  );
};
