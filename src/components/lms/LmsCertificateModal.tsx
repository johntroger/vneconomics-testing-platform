import React, { useEffect, useState } from 'react';
import QRCode from 'qrcode';
import { Award, Printer, ShieldCheck, X } from 'lucide-react';
import { useTranslation } from '../../i18n';
import { fetchStudentRewards } from '../../services/lmsRewardsApi';
import { isDemoStudentSession } from '../../services/lmsApi';
import type { LmsCredential } from '../../types/lmsRewards';
import { verifyUrl } from '../../utils/lmsRewards';
import type { LmsClass, LmsStudentUser } from '../../types/lms';
import { buildLmsCertificateCode, type WeightedCourseGrade } from '../../utils/lmsHelpers';

interface LmsCertificateModalProps {
  lmsClass: LmsClass;
  student: LmsStudentUser;
  grade: WeightedCourseGrade;
  onClose: () => void;
}

export const LmsCertificateModal: React.FC<LmsCertificateModalProps> = ({
  lmsClass,
  student,
  grade,
  onClose,
}) => {
  const { tx, intlLocale } = useTranslation();
  const [qrUrl, setQrUrl] = useState('');
  // Có bản giảng viên đã cấp thì dùng mã xác thực thật; chưa có thì chỉ là mã tham chiếu
  const [issued, setIssued] = useState<LmsCredential | null>(null);
  const certCode = issued?.code ?? buildLmsCertificateCode(lmsClass.joinCode, student.studentCode, student.id);
  const issueDate = (issued ? new Date(issued.issuedAt) : new Date()).toLocaleDateString(intlLocale);

  useEffect(() => {
    if (isDemoStudentSession()) return;
    void fetchStudentRewards().then((r) => {
      if (!r.ok) return;
      setIssued(r.data.credentials.find((c) => c.classId === lmsClass.id && c.kind === 'CERTIFICATE' && c.status === 'ISSUED') ?? null);
    });
  }, [lmsClass.id]);

  useEffect(() => {
    const url = issued
      ? verifyUrl(issued.code, window.location.origin)
      : `${window.location.origin}/lms/${lmsClass.joinCode}`;
    void QRCode.toDataURL(url, { width: 160, margin: 1 })
      .then((u) => setQrUrl(u))
      .catch(() => setQrUrl(''));
  }, [lmsClass.joinCode, issued]);

  return (
    <div className="fixed inset-0 z-50 bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6 overflow-y-auto print:bg-white print:p-0">
      <div className="w-full max-w-3xl bg-white rounded-3xl shadow-2xl overflow-hidden print:shadow-none print:rounded-none">
        {/* Toolbar (hidden when printing) */}
        <div className="px-5 py-3 bg-slate-900 text-white flex items-center justify-between gap-3 print:hidden">
          <div className="flex items-center gap-2 text-xs font-extrabold">
            <Award className="w-4 h-4 text-amber-400" />
            {tx({
              vi: 'Chứng nhận Hoàn thành Khóa học (Chuẩn Quốc tế)',
              en: 'Course Completion Certificate',
              zh: '课程结业证书',
            })}
          </div>
          <div className="flex items-center gap-2">
            <button
              type="button"
              onClick={() => window.print()}
              className="px-3.5 py-1.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-extrabold flex items-center gap-1.5"
            >
              <Printer className="w-3.5 h-3.5" />
              {tx({ vi: 'In / Lưu PDF', en: 'Print / Save PDF', zh: '打印 / 导出 PDF' })}
            </button>
            <button
              type="button"
              onClick={onClose}
              className="p-1.5 rounded-lg hover:bg-white/15"
            >
              <X className="w-4 h-4" />
            </button>
          </div>
        </div>

        {/* Printable Academic Certificate Canvas */}
        <div className="p-6 sm:p-10 bg-gradient-to-br from-slate-50 via-white to-indigo-50/40">
          <div className="border-4 border-double border-indigo-900/80 rounded-2xl p-6 sm:p-10 bg-white relative space-y-6 text-center">
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-800 text-[11px] font-extrabold uppercase tracking-widest">
              <ShieldCheck className="w-4 h-4 text-indigo-600" />
              VNEconomics Academic LMS
            </div>

            <div className="space-y-1">
              <h2 className="text-2xl sm:text-3xl font-black tracking-tight text-slate-900 uppercase">
                {tx({
                  vi: 'Chứng nhận Hoàn thành Khóa học',
                  en: 'Certificate of Completion',
                  zh: '课程结业证书',
                })}
              </h2>
              <p className="text-xs text-ink-500 font-semibold">
                {tx({
                  vi: 'Trân trọng chứng nhận học viên sau đã hoàn thành xuất sắc chương trình ôn tập:',
                  en: 'This is to proudly certify that the learner below has successfully completed:',
                  zh: '兹证明以下学员已顺利完成本课程全部学习要求：',
                })}
              </p>
            </div>

            <div className="py-3 border-y border-slate-200 space-y-1">
              <div className="text-2xl sm:text-3xl font-extrabold text-indigo-800">
                {issued?.studentName ?? student.fullName}
              </div>
              <div className="text-xs font-semibold text-ink-500">
                {student.studentCode ? `MSSV: ${student.studentCode}` : student.email}
                {student.className ? ` • ${student.className}` : ''}
              </div>
            </div>

            <div className="space-y-1.5">
              <div className="text-lg sm:text-xl font-extrabold text-slate-900">
                {lmsClass.title}
              </div>
              <div className="flex flex-wrap items-center justify-center gap-3 text-xs font-bold text-ink-600">
                <span className="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200">
                  {tx({ vi: 'Tiến độ:', en: 'Completion:', zh: '完成度：' })} {grade.completionPercent}%
                </span>
                <span className="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-800 border border-indigo-200">
                  {tx({ vi: 'Điểm tổng kết:', en: 'Weighted Score:', zh: '综合成绩：' })} {grade.weightedScore10}/10 ({grade.letterGrade})
                </span>
                {lmsClass.semester && (
                  <span className="px-2.5 py-1 rounded-lg bg-slate-100 text-ink-700">
                    {lmsClass.semester}
                  </span>
                )}
              </div>
            </div>

            <div className="pt-4 flex flex-wrap items-end justify-between gap-4 text-left border-t border-slate-100">
              <div className="space-y-1 text-xs">
                <div className="text-ink-400 font-semibold">
                  {tx({ vi: 'Giảng viên phụ trách', en: 'Course Instructor', zh: '主讲教师' })}
                </div>
                <div className="text-sm font-extrabold text-slate-900">
                  {lmsClass.syllabus?.instructorName || 'VNEconomics Faculty'}
                </div>
                <div className="text-[11px] text-ink-500">
                  {tx({ vi: 'Ngày cấp:', en: 'Issued:', zh: '签发日期：' })} {issueDate}
                </div>
              </div>

              <div className="flex items-center gap-3">
                <div className="text-right text-[10px] text-ink-500 space-y-0.5">
                  <div className="font-bold text-ink-700">
                    {issued
                      ? tx({ vi: 'Mã xác thực', en: 'Verification ID', zh: '防伪验证码' })
                      : tx({ vi: 'Mã tham chiếu', en: 'Reference ID', zh: '参考编号' })}
                  </div>
                  <div className="font-mono font-extrabold text-indigo-700 text-xs">
                    {certCode}
                  </div>
                  {!issued && (
                    <div className="max-w-[180px]">
                      {tx({
                        vi: 'Giảng viên chưa cấp mã xác thực cho bản này',
                        en: 'Not yet issued with a verification code by the instructor',
                        zh: '教师尚未为此证书签发验证码',
                      })}
                    </div>
                  )}
                </div>
                {qrUrl && (
                  <img
                    src={qrUrl}
                    alt="Certificate QR"
                    className="w-16 h-16 rounded-lg border border-slate-200 p-0.5 bg-white"
                  />
                )}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};
