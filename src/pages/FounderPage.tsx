import React from 'react';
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

interface CareerItem {
  period: string;
  role: string;
  org: string;
  detail: string;
  current?: boolean;
}

interface PublicationItem {
  year: string;
  kind: string;
  title: string;
  venue: string;
  doi?: string;
  url?: string;
}

const CAREER_TIMELINE: CareerItem[] = [
  {
    period: '2025 – Nay',
    role: 'Phó Trưởng Bộ môn Kinh tế số',
    org: 'Khoa Quản trị Kinh doanh — Trường ĐH Nguyễn Tất Thành (NTTU)',
    detail: 'Điều hành chuyên môn Bộ môn Kinh tế số, chủ trì thiết kế chương trình đào tạo ngành Kinh tế số và tham gia kiểm định chất lượng giáo dục đại học (Thông tư 04, 17 & chuẩn UPM).',
    current: true,
  },
  {
    period: '2022 – Nay',
    role: 'Giảng viên toàn thời gian ngành Digital Marketing',
    org: 'Khoa Quản trị Kinh doanh — Trường ĐH Nguyễn Tất Thành (NTTU)',
    detail: 'Giảng dạy chuyên sâu Digital Marketing, Thương mại điện tử, Hành vi khách hàng trên nền tảng số và Ứng dụng AI trong tự động hóa Marketing.',
    current: true,
  },
  {
    period: '2021 – Nay',
    role: 'Nhà sáng lập & Quản trị viên (Founder & Admin)',
    org: 'VNEconomics & VNEconomics Testing Platform',
    detail: 'Xây dựng nền tảng học thuật mở VNEconomics (vneconomics.com) và hệ sinh thái công cụ khảo thí, điểm danh QR, tương tác lớp học thông minh.',
    current: true,
  },
  {
    period: '2021 – 2022',
    role: 'Senior Digital Marketing Specialist',
    org: 'KPMG Vietnam',
    detail: 'Phụ trách chiến lược truyền thông số và tiếp thị thương hiệu tại khối dịch vụ chuyên nghiệp.',
  },
  {
    period: '2020 – 2021',
    role: 'Digital Marketing & Association Specialist',
    org: 'VeXeRe Joint Stock Company',
    detail: 'Triển khai tăng trưởng số, vận hành chiến dịch SaaS & nền tảng đặt vé trực tuyến.',
  },
  {
    period: '2017 – 2020',
    role: 'Senior Digital Planning Officer',
    org: 'Chailease International Leasing Co., Ltd.',
    detail: 'Hoạch định kế hoạch Digital Marketing, CRM và phân tích dữ liệu khách hàng doanh nghiệp.',
  },
  {
    period: '2016 – 2017',
    role: 'Marketing Executive',
    org: 'Prime Group',
    detail: 'Thực thi các chiến dịch truyền thông và tiếp thị thương hiệu.',
  },
];

const EDUCATION_LIST = [
  {
    period: '2014 – 2017',
    degree: 'Thạc sĩ Quản trị Kinh doanh (MBA)',
    school: 'Trường Đại học Kinh tế TP. Hồ Chí Minh (UEH)',
    dept: 'Khoa Quản trị Kinh doanh (School of Business Administration)',
  },
  {
    period: '2010 – 2014',
    degree: 'Cử nhân Quản trị Kinh doanh',
    school: 'Trường Đại học Kinh tế TP. Hồ Chí Minh (UEH)',
    dept: 'Khoa Quản trị Kinh doanh (School of Business Administration)',
  },
];

const RESEARCH_KEYWORDS = [
  'Digital Marketing',
  'Kinh tế số (Digital Economy)',
  'Thương mại điện tử (E-Commerce)',
  'Hành vi người tiêu dùng số',
  'Social Media Marketing',
  'Search Engine Optimization (SEO)',
  'Blockchain & Tài sản số',
  'AI & Marketing Automation',
  'Kiểm định Chất lượng Giáo dục ĐH',
];

const PUBLICATIONS: PublicationItem[] = [
  {
    year: '2026',
    kind: 'Sách chuyên khảo',
    title: 'Thập kỷ Tài sản số Việt Nam: Pháp lý, Quản trị, Giáo dục, Marketing',
    venue: 'VNEconomics Publishing',
    url: 'https://vneconomics.com/product/thap-ky-tai-san-so-viet-nam-phap-ly-quan-tri-giao-duc-marketing/',
  },
  {
    year: '2023',
    kind: 'Chương sách / Giáo trình',
    title: 'Chapter 9: Digital Marketing',
    venue: 'Giáo trình Nguyên lý Marketing (Principles of Marketing)',
  },
  {
    year: '2022',
    kind: 'Bài báo khoa học',
    title: 'Ứng dụng mạng xã hội trong việc định hướng dư luận sinh viên tại các trường đại học ở Việt Nam',
    venue: 'Tạp chí Khoa học và Công nghệ — Trường Đại học Nguyễn Tất Thành',
    doi: '10.55401/75z0j675',
    url: 'https://jst.ntt.edu.vn/index.php/jst/article/view/80',
  },
];

export const FounderPage: React.FC = () => {
  return (
    <div className="min-h-screen bg-gradient-to-b from-slate-50 via-surface-100 to-slate-100 flex flex-col">
      {/* Header */}
      <header className="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-8 py-3">
        <div className="max-w-5xl mx-auto flex items-center justify-between gap-3">
          <Link to="/" className="flex items-center gap-2.5 min-w-0 group">
            <div className="w-9 h-9 rounded-xl bg-white border border-slate-200 flex items-center justify-center p-1 shadow-sm shrink-0">
              <img src="/logo.png" alt="VNEconomics Logo" className="w-full h-full object-contain" />
            </div>
            <div className="min-w-0">
              <p className="text-sm font-extrabold text-ink-900 leading-none group-hover:text-brand-700 transition truncate">
                VNEconomics Testing
              </p>
              <p className="text-[11px] text-ink-500 mt-1 truncate">
                Hồ sơ Nhà sáng lập &amp; Quản trị viên
              </p>
            </div>
          </Link>
          <Link
            to="/"
            className="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 text-xs font-bold flex items-center gap-1.5 transition shrink-0"
          >
            <ArrowLeft className="w-3.5 h-3.5" />
            Về trang chủ
          </Link>
        </div>
      </header>

      <main className="flex-1 px-4 sm:px-8 py-6 sm:py-10">
        <div className="max-w-5xl mx-auto space-y-6">
          {/* Hero Profile Card */}
          <section className="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div className="bg-gradient-to-r from-brand-700 via-brand-600 to-indigo-700 px-6 py-4 text-white flex flex-wrap items-center justify-between gap-2">
              <span className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider bg-white/15 px-3 py-1 rounded-full">
                <UserCheck className="w-3.5 h-3.5" />
                Admin &amp; Nhà sáng lập Nền tảng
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
                  alt="ThS. Trần Thanh Tùng — Nhà sáng lập VNEconomics"
                  className="w-full h-full object-cover object-top"
                />
              </div>

              <div className="flex-1 space-y-4 text-center md:text-left">
                <div>
                  <h1 className="text-2xl sm:text-3xl font-extrabold text-ink-900 tracking-tight">
                    ThS. Trần Thanh Tùng <span className="text-brand-700 font-bold text-lg sm:text-xl">(Tran Thanh Tung, MBA)</span>
                  </h1>
                  <p className="text-sm sm:text-base font-semibold text-brand-700 mt-1">
                    Phó Trưởng Bộ môn Kinh tế số • Giảng viên Khoa Quản trị Kinh doanh — Trường ĐH Nguyễn Tất Thành (NTTU)
                  </p>
                  <p className="text-xs sm:text-sm text-ink-600 mt-1">
                    Nhà sáng lập &amp; Quản trị hệ thống <strong className="text-ink-900">VNEconomics</strong> (TP. Hồ Chí Minh, Việt Nam)
                  </p>
                </div>

                <p className="text-xs sm:text-sm text-ink-700 leading-relaxed text-left bg-slate-50 rounded-2xl p-4 border border-slate-200/70">
                  Thầy <strong>Trần Thanh Tùng</strong> tốt nghiệp Thạc sĩ Quản trị Kinh doanh (MBA) và Cử nhân Quản trị Kinh doanh tại Trường Đại học Kinh tế TP. Hồ Chí Minh (UEH). Trước khi gắn bó với sự nghiệp giảng dạy đại học, thầy có hơn 10 năm kinh nghiệm giữ các vị trí chuyên môn và quản lý trong lĩnh vực Digital Marketing, Chiến lược Marketing và CRM/Phân tích dữ liệu tại các doanh nghiệp đa quốc gia và công nghệ hàng đầu như <strong>KPMG Vietnam</strong>, <strong>Chailease International Leasing</strong>, <strong>VeXeRe</strong> và <strong>Prime Group</strong>.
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
                    Bộ môn Kinh tế số NTTU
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
                Định hướng Đào tạo &amp; Hệ sinh thái VNEconomics
              </h2>
              <p className="text-xs sm:text-sm text-ink-700 leading-relaxed">
                Tại Trường Đại học Nguyễn Tất Thành, thầy trực tiếp phụ trách thiết kế chương trình đào tạo ngành <strong>Kinh tế số</strong> và đóng góp tích cực vào công tác đảm bảo chất lượng, kiểm định chương trình đào tạo giáo dục đại học theo chuẩn <strong>Thông tư 04, Thông tư 17 của Bộ GD&amp;ĐT</strong> và bộ tiêu chuẩn <strong>UPM</strong>.
              </p>
              <p className="text-xs sm:text-sm text-ink-700 leading-relaxed">
                Bên cạnh công tác giảng dạy và nghiên cứu khoa học, thầy là người sáng lập <strong>VNEconomics</strong> (<a href="https://vneconomics.com" target="_blank" rel="noopener noreferrer" className="text-brand-700 font-semibold hover:underline">vneconomics.com</a>) — nền tảng giáo dục mở về kinh tế số và công nghệ mới, cùng hệ thống <strong>VNEconomics Testing</strong> hỗ trợ giảng viên tổ chức kiểm tra chống gian lận, chấm tự luận Rubric, điểm danh QR định vị GPS, minigame và khảo sát lớp học theo thời gian thực.
              </p>
            </section>

            <section className="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-3">
              <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
                <Award className="w-4 h-4 text-amber-600" />
                Lĩnh vực Giảng dạy &amp; Nghiên cứu
              </h2>
              <div className="flex flex-wrap gap-2">
                {RESEARCH_KEYWORDS.map((kw) => (
                  <span
                    key={kw}
                    className="px-2.5 py-1 rounded-lg bg-slate-100 text-ink-800 border border-slate-200/80 text-xs font-semibold"
                  >
                    {kw}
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
                Quá trình Công tác
              </h2>
              <div className="space-y-3">
                {CAREER_TIMELINE.map((item) => (
                  <div
                    key={`${item.period}-${item.role}`}
                    className={`rounded-xl border p-3.5 space-y-1 ${
                      item.current
                        ? 'bg-brand-50/40 border-brand-200'
                        : 'bg-slate-50/70 border-slate-200/80'
                    }`}
                  >
                    <div className="flex flex-wrap items-center justify-between gap-2">
                      <h3 className="text-xs sm:text-sm font-extrabold text-ink-900">{item.role}</h3>
                      <span
                        className={`text-[11px] font-mono font-bold px-2 py-0.5 rounded-full ${
                          item.current
                            ? 'bg-brand-600 text-white'
                            : 'bg-slate-200 text-ink-700'
                        }`}
                      >
                        {item.period}
                      </span>
                    </div>
                    <p className="text-xs font-semibold text-brand-700">{item.org}</p>
                    <p className="text-xs text-ink-600 leading-relaxed">{item.detail}</p>
                  </div>
                ))}
              </div>
            </section>

            <section className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-4 h-fit">
              <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
                <GraduationCap className="w-4 h-4 text-indigo-600" />
                Quá trình Đào tạo
              </h2>
              <div className="space-y-3">
                {EDUCATION_LIST.map((edu) => (
                  <div
                    key={edu.degree}
                    className="rounded-xl border border-indigo-100 bg-indigo-50/40 p-3.5 space-y-1"
                  >
                    <span className="inline-block text-[11px] font-mono font-bold text-indigo-700 bg-indigo-100 px-2 py-0.5 rounded-full">
                      {edu.period}
                    </span>
                    <h3 className="text-xs sm:text-sm font-extrabold text-ink-900 pt-0.5">
                      {edu.degree}
                    </h3>
                    <p className="text-xs font-semibold text-indigo-800">{edu.school}</p>
                    <p className="text-[11px] text-ink-600">{edu.dept}</p>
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
                Công trình Khoa học &amp; Giáo trình Tiêu biểu
              </h2>
              <a
                href="https://orcid.org/0009-0003-9206-916X"
                target="_blank"
                rel="noopener noreferrer"
                className="text-xs font-bold text-brand-700 hover:underline inline-flex items-center gap-1"
              >
                Xem đầy đủ trên ORCID <ExternalLink className="w-3 h-3" />
              </a>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-3.5">
              {PUBLICATIONS.map((pub) => (
                <article
                  key={pub.title}
                  className="rounded-xl border border-slate-200 bg-slate-50/60 p-4 flex flex-col justify-between gap-3"
                >
                  <div className="space-y-1.5">
                    <div className="flex items-center justify-between gap-2">
                      <span className="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                        {pub.kind}
                      </span>
                      <span className="text-xs font-mono font-bold text-ink-500">{pub.year}</span>
                    </div>
                    <h3 className="text-xs sm:text-sm font-extrabold text-ink-900 leading-snug">
                      {pub.title}
                    </h3>
                    <p className="text-[11px] text-ink-600">{pub.venue}</p>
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
                      Đọc chi tiết <ExternalLink className="w-3 h-3" />
                    </a>
                  )}
                </article>
              ))}
            </div>
          </section>
        </div>
      </main>
    </div>
  );
};
