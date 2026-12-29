import React, { useState } from 'react';
import { ContentLicenseFooter } from '../components/common/ContentLicenseNotice';
import { Link } from 'react-router-dom';
import {
  AlertTriangle,
  ArrowLeft,
  BookOpen,
  CheckCircle2,
  ChevronDown,
  FileSpreadsheet,
  HelpCircle,
  Lock,
  Printer,
  ShieldAlert,
  Sparkles,
} from 'lucide-react';
import {
  ADMIN_TAB_REGISTRY,
  GUIDE_RELEASE_NOTES,
  GUIDE_VERSION,
  INSTRUCTOR_FAQ_ITEMS,
  PRE_EXAM_CHECKLIST,
  STANDALONE_TOOLS,
  getLocalizedAdminTabLabel,
} from '../data/adminGuideRegistry';
import {
  getLocalizedAdminTabSpec,
  getLocalizedGuideReleaseNotes,
  getLocalizedInstructorFaq,
  getLocalizedPreExamChecklist,
  getLocalizedStandaloneTools,
} from '../data/instructorGuideI18n';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { InlineLinkedText } from '../components/common/InlineLinkedText';
import { RelatedInternalLinks } from '../components/common/RelatedInternalLinks';
import { useTranslation } from '../i18n';

export const InstructorGuidePage: React.FC = () => {
  const { tx } = useTranslation();
  const [checkedItems, setCheckedItems] = useState<Record<number, boolean>>({});
  const [openFaq, setOpenFaq] = useState<number | null>(0);
  const localizedNotes = getLocalizedGuideReleaseNotes(GUIDE_RELEASE_NOTES);
  const localizedSteps = ADMIN_TAB_REGISTRY.map(getLocalizedAdminTabSpec);
  const localizedTools = getLocalizedStandaloneTools(STANDALONE_TOOLS);
  const localizedChecklist = getLocalizedPreExamChecklist(PRE_EXAM_CHECKLIST);
  const localizedFaqs = getLocalizedInstructorFaq(INSTRUCTOR_FAQ_ITEMS);

  const toggleCheck = (index: number) => {
    setCheckedItems((prev) => ({ ...prev, [index]: !prev[index] }));
  };

  const checkedCount = PRE_EXAM_CHECKLIST.filter((_, idx) => checkedItems[idx]).length;

  return (
    <div className="min-h-screen bg-slate-50 text-ink-900 flex flex-col">
      {/* Top sticky navigation */}
      <header className="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-6 py-3 print:hidden">
        <div className="w-full lg:px-2 flex flex-wrap items-center justify-between gap-3">
          <div className="flex items-center gap-2.5 min-w-0">
            <div className="w-9 h-9 rounded-xl bg-white border border-slate-200 flex items-center justify-center p-1 shadow-2xs shrink-0 overflow-hidden">
              <img src="/logo.png" alt="VNEconomics Logo" className="w-full h-full object-contain" />
            </div>
            <div className="min-w-0">
              <p className="text-sm font-extrabold text-ink-900 truncate">
                {tx({
                  vi: 'Cẩm nang Hướng dẫn Giảng viên',
                  en: 'Instructor Handbook & User Guide',
                  zh: '教师操作指南与使用手册',
                })}
              </p>
              <p className="text-[11px] text-ink-500 truncate">
                {tx({
                  vi: `Đồng bộ theo giao diện hiện hành (Phiên bản ${GUIDE_VERSION})`,
                  en: `Synced with current interface (Version ${GUIDE_VERSION})`,
                  zh: `与当前界面同步（版本 ${GUIDE_VERSION}）`,
                })}
              </p>
            </div>
          </div>

          <div className="flex flex-wrap items-center gap-2">
            <LanguageSwitcher variant="compact" />
            <button
              type="button"
              onClick={() => window.print()}
              className="h-9 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 text-xs font-bold inline-flex items-center gap-1.5"
            >
              <Printer className="w-3.5 h-3.5" />
              <span>{tx({ vi: 'In / Lưu PDF', en: 'Print / Save PDF', zh: '打印 / 导出 PDF' })}</span>
            </button>
            <Link
              to="/"
              className="h-9 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 text-xs font-bold inline-flex items-center gap-1.5"
            >
              <ArrowLeft className="w-3.5 h-3.5" />
              <span>{tx({ vi: 'Trang chủ', en: 'Home', zh: '首页' })}</span>
            </Link>
            <Link
              to="/admin"
              className="h-9 px-3.5 rounded-xl bg-support-600 hover:bg-support-700 text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs"
            >
              <Lock className="w-3.5 h-3.5" />
              <span>
                {tx({ vi: 'Vào Cổng Giảng viên', en: 'Open Instructor Portal', zh: '进入教师后台' })}
              </span>
            </Link>
          </div>
        </div>
      </header>

      <main className="w-full px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">
        {/* Hero Intro Card */}
        <section className="bg-gradient-to-br from-brand-50 via-white to-support-50 rounded-2xl border border-brand-200 p-5 sm:p-6 shadow-xs space-y-4">
          <div className="flex flex-wrap items-center justify-between gap-3">
            <span className="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-brand-700 bg-brand-100 px-3 py-1 rounded-full">
              <Sparkles className="w-3.5 h-3.5" />
              {tx({
                vi: `Dành cho Giảng viên — Đủ ${ADMIN_TAB_REGISTRY.length} Tab từ trái sang phải`,
                en: `For Instructors — Complete ${ADMIN_TAB_REGISTRY.length} Tabs Left to Right`,
                zh: `教师专用 — 从左到右完整覆盖 ${ADMIN_TAB_REGISTRY.length} 个标签页`,
              })}
            </span>
          </div>
          <div>
            <h1 className="text-xl sm:text-2xl font-extrabold text-ink-900">
              {tx({
                vi: 'Hướng dẫn Giảng dạy, Điểm danh & Tổ chức Thi VNEconomics',
                en: 'VNEconomics Guide to Teaching, Attendance & Exam Hosting',
                zh: 'VNEconomics 教学、考勤与考试组织指南',
              })}
            </h1>
            <p className="text-sm text-ink-600 mt-1.5 leading-relaxed">
              {tx({
                vi: 'Thầy/cô không cần rành kỹ thuật: để tổ chức một buổi thi, chỉ cần đi lần lượt từ trái sang phải Tab 1 → Tab 2 → Tab 3 → Tab 4 → Tab 5 trên Cổng Giảng viên (/admin). Các thẻ tiếp theo gồm Tab 6 (Nhật ký Email), Tab 7 (Live Game, Minigame, Quick Poll & Sổ Điểm Lớp), Tab 8 (Điểm danh QR), Tab 9 (Sổ điểm tổng hợp), Tab 10 (Thuyết trình Nhóm), Tab 11 (Thảo luận nhóm kiểu Padlet) và Tab 12 (LMS, 25 Khóa học Mở & Chứng chỉ NFT). Ở mỗi nút đều có biểu tượng (i) hoặc nút Tour hướng dẫn tương tác — thầy/cô bấm để xem giải thích ngay tại chỗ.',
                en: 'No technical background needed: to host an exam, simply follow Tabs 1 → 2 → 3 → 4 → 5 left-to-right in the Instructor Portal (/admin). Additional tabs cover Tab 6 (Email Logs), Tab 7 (Live Game, Minigame, Quick Poll & Class Points), Tab 8 (QR Attendance), Tab 9 (Master Gradebook), Tab 10 (Group Presentations), Tab 11 (Padlet-style Group Discussions), and Tab 12 (LMS, 25 Open Courses & NFT Certificates). Click any (i) icon or the "Tour" button for instant on-screen guidance.',
                zh: '无需技术背景：要组织一场考试，只需在教师后台 (/admin) 从左到右依次操作 Tab 1 → Tab 2 → Tab 3 → Tab 4 → Tab 5。后续标签页包括 Tab 6（邮件日志）、Tab 7（实时游戏、小游戏、快速投票与班级积分册）、Tab 8（二维码考勤）、Tab 9（综合成绩册）、Tab 10（小组汇报）、Tab 11（Padlet 式小组讨论）以及 Tab 12（LMS、25 门公开课与 NFT 证书）。点击任意 (i) 图标或“Tour”按钮即可随时查看现场引导。',
              })}
            </p>
          </div>

          {/* Quick jump pills */}
          <div className="flex flex-wrap gap-1.5 pt-1 print:hidden">
            <a
              href="#cap-nhat-moi"
              className="px-3 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200 hover:border-emerald-400 text-xs font-bold text-emerald-800"
            >
              {tx({ vi: 'Có gì mới?', en: "What's New?", zh: '最新更新' })}
            </a>
            <a
              href="#dang-nhap"
              className="px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:border-brand-300 text-xs font-bold text-ink-700"
            >
              {tx({ vi: '0. Đăng nhập', en: '0. Sign In', zh: '0. 登录' })}
            </a>
            {ADMIN_TAB_REGISTRY.map((step) => (
              <a
                key={step.id}
                href={`#${step.guideAnchor}`}
                className="px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:border-brand-300 text-xs font-bold text-ink-700"
              >
                {getLocalizedAdminTabLabel(step.id)}
              </a>
            ))}
            <a
              href="#cong-cu-doc-lap"
              className="px-3 py-1.5 rounded-lg bg-indigo-50 border border-indigo-200 hover:border-indigo-400 text-xs font-bold text-indigo-800"
            >
              {tx({ vi: 'Công cụ URL riêng', en: 'Standalone URL Tools', zh: '独立链接工具' })}
            </a>
            <a
              href="#checklist"
              className="px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:border-brand-300 text-xs font-bold text-ink-700"
            >
              {tx({ vi: 'Checklist trước giờ thi', en: 'Pre-Exam Checklist', zh: '考前检查清单' })}
            </a>
            <a
              href="#faq"
              className="px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:border-brand-300 text-xs font-bold text-ink-700"
            >
              {tx({ vi: 'Hỏi đáp (FAQ)', en: 'FAQ', zh: '常见问题' })}
            </a>
          </div>
        </section>

        {/* What's New / Synced Updates */}
        <div id="cap-nhat-moi" className="space-y-4 scroll-mt-20">
          {localizedNotes.map((note, idx) => (
            <section
              key={idx}
              className="bg-emerald-50/70 rounded-2xl border border-emerald-200 p-5 shadow-2xs space-y-2.5"
            >
              <div className="flex flex-wrap items-center justify-between gap-2">
                <h2 className="text-sm sm:text-base font-extrabold text-emerald-950 flex items-center gap-2">
                  <Sparkles className="w-4 h-4 text-emerald-600" />
                  {note.title}
                </h2>
                <span className="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-white text-emerald-800 border border-emerald-200">
                  {tx({ vi: 'Cập nhật:', en: 'Updated:', zh: '更新日期：' })} {note.date}
                </span>
              </div>
              <ul className="space-y-1.5 text-xs sm:text-sm text-emerald-950">
                {note.highlights.map((item, i) => (
                  <li key={i} className="flex items-start gap-2">
                    <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                    <span>{item}</span>
                  </li>
                ))}
              </ul>
            </section>
          ))}
        </div>

        {/* Overview Table */}
        <section className="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
          <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
            <BookOpen className="w-4 h-4 text-brand-600" />
            {tx({
              vi: `Tóm tắt nhanh toàn bộ ${ADMIN_TAB_REGISTRY.length} thẻ (Tab) trong Cổng Giảng viên`,
              en: `Quick Summary of All ${ADMIN_TAB_REGISTRY.length} Instructor Portal Tabs`,
              zh: `教师后台全部 ${ADMIN_TAB_REGISTRY.length} 个标签页快速概览`,
            })}
          </h2>
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse text-xs sm:text-sm">
              <thead>
                <tr className="border-b-2 border-slate-200 text-ink-600">
                  <th className="py-2 pr-3 font-bold">{tx({ vi: 'Mục', en: 'Step', zh: '步骤' })}</th>
                  <th className="py-2 pr-3 font-bold">
                    {tx({ vi: 'Tên Tab trên màn hình', en: 'Tab Label', zh: '标签名称' })}
                  </th>
                  <th className="py-2 pr-3 font-bold">
                    {tx({ vi: 'Chức năng chính', en: 'Main Purpose', zh: '主要功能' })}
                  </th>
                  <th className="py-2 font-bold">
                    {tx({ vi: 'Khi nào dùng', en: 'When to Use', zh: '使用时机' })}
                  </th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {localizedSteps.map((s) => (
                  <tr key={s.id} className="hover:bg-slate-50/70">
                    <td className="py-2.5 pr-3 font-extrabold text-brand-700 whitespace-nowrap">
                      {tx({ vi: 'Bước', en: 'Step', zh: '第' })} {s.stepNumber}
                      {tx({ vi: '', en: '', zh: ' 步' })}
                    </td>
                    <td className="py-2.5 pr-3 font-bold text-ink-900 whitespace-nowrap">
                      <a href={`#${s.guideAnchor}`} className="hover:underline text-brand-700">
                        {getLocalizedAdminTabLabel(s.id)}
                      </a>
                    </td>
                    <td className="py-2.5 pr-3 text-ink-700">{s.title}</td>
                    <td className="py-2.5 text-ink-500 whitespace-nowrap">{s.frequency}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </section>

        {/* Step 0: Login */}
        <section
          id="dang-nhap"
          className="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3 scroll-mt-20"
        >
          <div className="flex items-center justify-between gap-2 flex-wrap">
            <h2 className="text-base font-extrabold text-ink-900">
              {tx({
                vi: 'Bước 0. Cách đăng nhập vào Cổng Giảng viên (/admin)',
                en: 'Step 0. How to Sign In to the Instructor Portal (/admin)',
                zh: '第 0 步：如何登录教师后台 (/admin)',
              })}
            </h2>
            <span className="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-slate-100 text-ink-600">
              {tx({ vi: 'Chuẩn bị', en: 'Setup', zh: '准备阶段' })}
            </span>
          </div>
          <ol className="list-decimal list-inside space-y-1.5 text-sm text-ink-700 leading-relaxed">
            <li>
              {tx({
                vi: 'Mở trình duyệt Google Chrome hoặc Microsoft Edge trên máy tính và bấm nút Giảng viên ở góc trên bên phải trang chủ.',
                en: 'Open Google Chrome or Microsoft Edge and click the Instructor button in the top-right corner of the home page.',
                zh: '使用电脑上的 Google Chrome 或 Microsoft Edge 打开平台，点击首页右上角的“教师后台”按钮。',
              })}
            </li>
            <li>
              {tx({
                vi: 'Cách nhanh nhất (khuyên dùng): Bấm Đăng nhập bằng Google rồi chọn tài khoản Gmail của thầy/cô — không cần nhớ thêm mật khẩu mới.',
                en: 'Fastest option (recommended): Click Sign in with Google and pick your Gmail account — no extra password to remember.',
                zh: '最快方式（推荐）：点击“使用 Google 登录”并选择您的 Gmail 账号，无需记忆新密码。',
              })}
            </li>
            <li>
              {tx({
                vi: 'Hoặc chọn thẻ Đăng ký tài khoản mới ở lần đầu để tạo tài khoản bằng Email & Mật khẩu riêng.',
                en: 'Or choose Register on your first visit to create an account with your own Email & Password.',
                zh: '或在首次使用时选择“注册新账号”，使用您的邮箱和密码创建个人账号。',
              })}
            </li>
          </ol>
          <div className="rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs text-amber-900 flex items-start gap-2.5">
            <AlertTriangle className="w-4 h-4 text-amber-600 shrink-0 mt-0.5" />
            <div>
              <strong>{tx({ vi: 'Lưu ý quan trọng:', en: 'Important Note:', zh: '重要提示：' })}</strong>{' '}
              {tx({
                vi: 'Nút "Vào Quản trị Giảng viên Demo" ngoài trang chủ chỉ dùng để xem thử. Khi tổ chức kiểm tra thật cho lớp, thầy/cô hãy đăng nhập bằng tài khoản Google hoặc Email cá nhân để lưu đề thi và bảng điểm lâu dài.',
                en: 'The "Enter Instructor Demo" button on the home page is for preview only. For real class exams, please sign in with Google or your personal Email account so exams and grades persist permanently.',
                zh: '首页的“进入教师演示”按钮仅用于体验预览。组织正式班级考试时，请使用 Google 或个人邮箱登录，以长期保存试卷和成绩数据。',
              })}
            </div>
          </div>
        </section>

        {/* Detailed Steps 1 -> 12 */}
        {localizedSteps.map((step) => (
          <section
            key={step.id}
            id={step.guideAnchor}
            className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-2xs space-y-4 scroll-mt-20"
          >
            <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
              <div className="flex items-center gap-2.5">
                <span className="w-8 h-8 rounded-xl bg-brand-600 text-white font-extrabold text-sm flex items-center justify-center shrink-0">
                  {step.stepNumber}
                </span>
                <div>
                  <p className="text-[11px] font-bold uppercase tracking-wider text-brand-700">
                    Tab: {getLocalizedAdminTabLabel(step.id)}
                  </p>
                  <h2 className="text-base sm:text-lg font-extrabold text-ink-900">
                    {step.title}
                  </h2>
                </div>
              </div>
              <span className="text-[11px] font-bold px-2.5 py-1 rounded-full bg-support-50 text-support-700 border border-support-200">
                {step.frequency}
              </span>
            </div>

            <p className="text-sm text-ink-600 leading-relaxed">{step.summary}</p>

            {/* Step-by-step instructions */}
            <div className="space-y-2">
              <p className="text-xs font-extrabold uppercase tracking-wider text-ink-500">
                {tx({ vi: 'Các thao tác thực hiện:', en: 'Step-by-Step Actions:', zh: '操作步骤：' })}
              </p>
              <ol className="space-y-2">
                {step.actions.map((action, idx) => (
                  <li key={idx} className="flex items-start gap-2.5 text-sm text-ink-800">
                    <span className="w-5 h-5 rounded-full bg-slate-100 text-ink-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                      {idx + 1}
                    </span>
                    <span className="leading-relaxed">{action}</span>
                  </li>
                ))}
              </ol>
            </div>

            {/* Concrete Example Box */}
            <div className="rounded-xl border border-brand-200 bg-brand-50/70 p-4 space-y-1.5">
              <p className="text-xs font-extrabold text-brand-800 flex items-center gap-1.5">
                <FileSpreadsheet className="w-4 h-4 text-brand-600 shrink-0" />
                {step.exampleTitle}
              </p>
              <div className="space-y-1 text-xs sm:text-sm text-ink-800 leading-relaxed">
                {step.exampleLines.map((line, i) => (
                  <p key={i}>{line}</p>
                ))}
              </div>
            </div>

            {step.tip && (
              <div className="rounded-xl border border-emerald-200 bg-emerald-50/80 p-3.5 text-xs text-emerald-900 flex items-start gap-2.5">
                <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                <div>
                  <strong>{tx({ vi: 'Mẹo hay:', en: 'Pro Tip:', zh: '实用技巧：' })}</strong> {step.tip}
                </div>
              </div>
            )}

            {step.warning && (
              <div className="rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-xs text-rose-900 flex items-start gap-2.5">
                <ShieldAlert className="w-4 h-4 text-rose-600 shrink-0 mt-0.5" />
                <div>
                  <strong>{tx({ vi: 'Chú ý tránh lỗi:', en: 'Common Pitfall:', zh: '避坑提示：' })}</strong>{' '}
                  {step.warning}
                </div>
              </div>
            )}
          </section>
        ))}

        {/* Standalone Tools / Direct URLs */}
        <section
          id="cong-cu-doc-lap"
          className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-2xs space-y-3 scroll-mt-20"
        >
          <div className="flex flex-wrap items-center justify-between gap-2">
            <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
              <Sparkles className="w-4 h-4 text-indigo-600" />
              {tx({
                vi: 'Các công cụ mở nhanh bằng URL riêng (không cần vào /admin)',
                en: 'Quick-Launch Tools via Direct URLs (No /admin Required)',
                zh: '通过独立链接快速开启的工具（无需进入 /admin）',
              })}
            </h2>
          </div>
          <p className="text-xs text-ink-500">
            {tx({
              vi: 'Thầy/cô hoặc nhóm sinh viên thuyết trình có thể mở trực tiếp các đường dẫn dưới đây trên trình duyệt:',
              en: 'Instructors or student presenters can open any of the direct URLs below in their browser:',
              zh: '教师或汇报学生小组可在浏览器中直接打开以下链接：',
            })}
          </p>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            {localizedTools.map((tool) => (
              <Link
                key={tool.path}
                to={tool.path}
                className="group rounded-xl border border-slate-200 hover:border-indigo-300 bg-slate-50/70 hover:bg-indigo-50/40 p-3.5 transition space-y-1.5"
              >
                <div className="flex items-center justify-between gap-2">
                  <code className="text-xs font-extrabold text-indigo-700 bg-indigo-100/80 px-2 py-0.5 rounded-md">
                    {tool.path}
                  </code>
                  <span className="text-[10px] font-bold text-ink-500">{tool.audience}</span>
                </div>
                <p className="text-xs font-extrabold text-ink-900 group-hover:text-indigo-700">
                  {tool.name}
                </p>
                <p className="text-[11px] text-ink-600 leading-relaxed">{tool.description}</p>
              </Link>
            ))}
          </div>
        </section>

        {/* Interactive 5-minute Pre-Exam Checklist */}
        <section
          id="checklist"
          className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-2xs space-y-3 scroll-mt-20"
        >
          <div className="flex flex-wrap items-center justify-between gap-2">
            <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
              <CheckCircle2 className="w-4 h-4 text-support-600" />
              {tx({
                vi: 'Checklist kiểm tra 5 phút trước giờ thi',
                en: '5-Minute Pre-Exam Checklist',
                zh: '考前 5 分钟核对清单',
              })}
            </h2>
            <span className="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-ink-700">
              {tx({ vi: 'Đã kiểm tra:', en: 'Checked:', zh: '已核对：' })} {checkedCount}/{PRE_EXAM_CHECKLIST.length}
            </span>
          </div>
          <p className="text-xs text-ink-500">
            {tx({
              vi: 'Thầy/cô có thể bấm đánh dấu trực tiếp vào từng ô dưới đây trước khi đọc Mã PIN cho lớp:',
              en: 'Check off each item below before announcing the Room PIN to your class:',
              zh: '向班级宣布房间 PIN 码前，可先逐项勾选以下检查项：',
            })}
          </p>
          <div className="space-y-2">
            {localizedChecklist.map((item, idx) => {
              const checked = Boolean(checkedItems[idx]);
              return (
                <label
                  key={idx}
                  className={`flex items-start gap-3 p-3 rounded-xl border cursor-pointer transition ${
                    checked
                      ? 'bg-emerald-50/70 border-emerald-300 text-emerald-950'
                      : 'bg-slate-50/70 border-slate-200 hover:border-brand-300 text-ink-800'
                  }`}
                >
                  <input
                    type="checkbox"
                    checked={checked}
                    onChange={() => toggleCheck(idx)}
                    className="mt-0.5 w-4 h-4 rounded accent-support-600 shrink-0"
                  />
                  <span className={`text-sm leading-relaxed ${checked ? 'line-through opacity-80' : ''}`}>
                    {item}
                  </span>
                </label>
              );
            })}
          </div>
        </section>

        {/* FAQ Accordion */}
        <section
          id="faq"
          className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-2xs space-y-3 scroll-mt-20"
        >
          <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
            <HelpCircle className="w-4 h-4 text-brand-600" />
            {tx({
              vi: 'Giải đáp nhanh các tình huống thường gặp (FAQ)',
              en: 'Frequently Asked Questions (FAQ)',
              zh: '常见情况快速解答 (FAQ)',
            })}
          </h2>
          <div className="space-y-2">
            {localizedFaqs.map((faq, idx) => {
              const isOpen = openFaq === idx;
              return (
                <div key={idx} className="rounded-xl border border-slate-200 overflow-hidden">
                  <button
                    type="button"
                    onClick={() => setOpenFaq(isOpen ? null : idx)}
                    className="w-full px-4 py-3 text-left flex items-center justify-between gap-3 bg-slate-50/80 hover:bg-slate-100/70 transition"
                  >
                    <span className="text-sm font-bold text-ink-900">{faq.q}</span>
                    <ChevronDown
                      className={`w-4 h-4 text-ink-500 shrink-0 transition-transform ${
                        isOpen ? 'rotate-180' : ''
                      }`}
                    />
                  </button>
                  {isOpen && (
                    <div className="px-4 py-3 text-sm text-ink-700 bg-white border-t border-slate-100 leading-relaxed">
                      <InlineLinkedText text={faq.a} selfPath="/huong-dan" maxLinks={2} />
                    </div>
                  )}
                </div>
              );
            })}
          </div>
        </section>

        {/* Layer 2 Balanced Recommendations & Cross-Silo Bridges */}
        <RelatedInternalLinks currentPath="/huong-dan" className="print:hidden" />

        {/* Footer CTA */}
        <div className="bg-brand-600 text-white rounded-2xl p-5 flex flex-wrap items-center justify-between gap-4 print:hidden">
          <div>
            <p className="text-sm font-extrabold">
              {tx({
                vi: 'Sẵn sàng tạo đề và mở phòng thi ngay?',
                en: 'Ready to create an exam and open your test room?',
                zh: '准备好创建试卷并立即开启考场了吗？',
              })}
            </p>
            <p className="text-xs text-white/85 mt-0.5">
              {tx({
                vi: 'Thầy/cô có thể mở Cổng Giảng viên ở tab mới để vừa làm vừa đối chiếu hướng dẫn này.',
                en: 'Open the Instructor Portal in a new tab so you can follow along step by step.',
                zh: '您可以在新标签页中打开教师后台，对照本指南一步步操作。',
              })}
            </p>
          </div>
          <Link
            to="/admin"
            className="h-10 px-4 rounded-xl bg-white text-brand-700 hover:bg-slate-100 text-xs font-extrabold inline-flex items-center gap-1.5 shadow-sm"
          >
            <Lock className="w-3.5 h-3.5" />
            {tx({
              vi: 'Mở Cổng Giảng viên (/admin)',
              en: 'Open Instructor Portal (/admin)',
              zh: '打开教师后台 (/admin)',
            })}
          </Link>
        </div>
      </main>
      <ContentLicenseFooter />
    </div>
  );
};
