import React, { useMemo, useState } from 'react';
import { Mail, Search } from 'lucide-react';
import { InfoHint } from '../common/InfoHint';
import { PaginationBar, paginateSlice } from '../common/PaginationBar';
import { useTranslation } from '../../i18n';
import type { EmailLogEntry } from '../../types/exam';

interface EmailLogsTabPanelProps {
  emailLogs: EmailLogEntry[];
  onOpenTestMailer: () => void;
}

export const EmailLogsTabPanel: React.FC<EmailLogsTabPanelProps> = ({
  emailLogs,
  onOpenTestMailer,
}) => {
  const { intlLocale, tx } = useTranslation();
  const [searchTerm, setSearchTerm] = useState('');
  const [kindFilter, setKindFilter] = useState<'ALL' | EmailLogEntry['kind']>('ALL');
  const [statusFilter, setStatusFilter] = useState<'ALL' | EmailLogEntry['status']>('ALL');
  const [page, setPage] = useState(1);
  const [pageSize, setPageSize] = useState(15);

  const filteredLogs = useMemo(() => {
    const q = searchTerm.trim().toLowerCase();
    return emailLogs.filter((log) => {
      if (kindFilter !== 'ALL' && log.kind !== kindFilter) return false;
      if (statusFilter !== 'ALL' && log.status !== statusFilter) return false;
      if (!q) return true;
      return (
        log.recipient.toLowerCase().includes(q) ||
        log.subject.toLowerCase().includes(q) ||
        log.summary.toLowerCase().includes(q)
      );
    });
  }, [emailLogs, kindFilter, searchTerm, statusFilter]);

  const { pageItems: pagedLogs, safePage } = paginateSlice(
    filteredLogs,
    page,
    pageSize,
  );

  return (
    <div className="bg-white rounded-2xl border border-slate-200 shadow-card p-5 space-y-3">
      <div className="flex flex-wrap items-center justify-between gap-2">
        <h2 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5 flex-wrap">
          <span>
            {tx({
              vi: 'Nhật ký Email Tự động (api/mailer.php Dual-Transport Queue)',
              en: 'Automated Email Logs (api/mailer.php Dual-Transport Queue)',
              zh: '自动邮件发送日志（api/mailer.php 双通道队列）',
            })}
          </span>
          <InfoHint
            title={tx({
              vi: 'Sổ theo dõi các Email hệ thống đã gửi',
              en: 'Log of system-dispatched emails',
              zh: '系统已发送邮件追踪记录',
            })}
            text={tx({
              vi: '• Ghi lại lịch sử toàn bộ Email trả điểm gửi cho sinh viên và Email Bảng điểm tổng hợp gửi cho giảng viên.\n• Nếu thấy trạng thái báo lỗi hoặc sinh viên bảo chưa nhận được thư (do gõ sai địa chỉ Email), thầy/cô sang Tab 4 "Giám sát Live" bấm nút Phong bì ở dòng của em đó để sửa Email và gửi lại.',
              en: '• Records all student score emails and instructor summary reports.\n• If a delivery failed or a student mistyped their address, go to Tab 4 "Live Proctoring" and click the Envelope icon on their row to update and resend.',
              zh: '• 记录发给学生的全部成绩邮件与发给教师的成绩汇总报告。\n• 若发送失败或学生邮箱输入有误，请前往“4. 实时监考”标签页点击对应学生行的信封图标修改邮箱并重发。',
            })}
          />
        </h2>
        <button
          type="button"
          data-tour="emails-btn-test"
          onClick={onOpenTestMailer}
          className="h-9 px-3 rounded-xl border border-brand-200 bg-brand-50 text-brand-800 text-xs font-bold flex items-center gap-1.5 hover:bg-brand-100"
        >
          <Mail className="w-3.5 h-3.5" />
          <span>{tx({ vi: 'Test Mailer', en: 'Test Mailer', zh: '测试邮件发送' })}</span>
          <InfoHint
            title={tx({
              vi: 'Kiểm tra gửi Email thật tới hộp thư của thầy/cô',
              en: 'Send a real test email to your inbox',
              zh: '向您的邮箱发送一封真实测试邮件',
            })}
            text={tx({
              vi: '• Bấm vào để mở cửa sổ nhập địa chỉ Email và nhận thử 1 thư mẫu từ hệ thống.\n• Ở chế độ Demo: để chống spam, mỗi trình duyệt chỉ được gửi thử tối đa 1 lần / ngày.\n• Tài khoản Giảng viên chính thức: gửi kiểm tra không giới hạn trước mỗi ca thi.',
              en: '• Click to enter an email address and receive a sample message.\n• Demo mode: limited to 1 test per browser/day to prevent spam.\n• Official Instructor accounts: unlimited pre-exam tests.',
              zh: '• 点击打开弹窗输入邮箱即可接收一封系统测试邮件。\n• 演示模式下为防滥用，每个浏览器每天限测 1 次。\n• 正式教师账号可无限次测试。',
            })}
          />
        </button>
      </div>

      {/* Search & Filter Bar */}
      <div data-tour="emails-search-bar" className="flex flex-wrap items-center gap-2 text-xs">
        <div className="relative flex-1 min-w-[200px]">
          <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
          <input
            type="text"
            value={searchTerm}
            onChange={(e) => {
              setSearchTerm(e.target.value);
              setPage(1);
            }}
            placeholder={tx({
              vi: 'Tìm theo email người nhận, tiêu đề hoặc MSSV...',
              en: 'Search by recipient email, subject or Student ID...',
              zh: '按收件人邮箱、主题或学号搜索...',
            })}
            className="w-full h-9 pl-8 pr-3 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:outline-none focus:border-brand-500"
          />
        </div>
        <select
          value={kindFilter}
          onChange={(e) => {
            setKindFilter(e.target.value as typeof kindFilter);
            setPage(1);
          }}
          aria-label={tx({ vi: 'Lọc loại email', en: 'Filter email type', zh: '筛选邮件类型' })}
          className="h-9 px-2.5 rounded-xl border border-slate-200 bg-white font-semibold text-ink-800"
        >
          <option value="ALL">
            {tx({ vi: 'Tất cả loại thư', en: 'All email types', zh: '全部邮件类型' })}
          </option>
          <option value="STUDENT_SCORE">
            {tx({ vi: 'Bảng điểm SV', en: 'Student Score', zh: '学生成绩单' })}
          </option>
          <option value="STUDENT_RECEIPT">
            {tx({ vi: 'Biên nhận SV', en: 'Student Receipt', zh: '学生回执' })}
          </option>
          <option value="INSTRUCTOR_REPORT">
            {tx({ vi: 'Báo cáo Giảng viên', en: 'Instructor Report', zh: '教师汇总报告' })}
          </option>
        </select>
        <select
          value={statusFilter}
          onChange={(e) => {
            setStatusFilter(e.target.value as typeof statusFilter);
            setPage(1);
          }}
          aria-label={tx({ vi: 'Lọc trạng thái email', en: 'Filter email status', zh: '筛选发送状态' })}
          className="h-9 px-2.5 rounded-xl border border-slate-200 bg-white font-semibold text-ink-800"
        >
          <option value="ALL">
            {tx({ vi: 'Mọi trạng thái', en: 'All statuses', zh: '全部状态' })}
          </option>
          <option value="SENT">
            {tx({ vi: 'SENT (Đã gửi)', en: 'SENT', zh: 'SENT（已发送）' })}
          </option>
          <option value="FAILED">
            {tx({ vi: 'FAILED (Lỗi gửi)', en: 'FAILED', zh: 'FAILED（发送失败）' })}
          </option>
          <option value="DEMO_SKIPPED">
            {tx({ vi: 'DEMO (Không gửi)', en: 'DEMO (Skipped)', zh: 'DEMO（演示跳过）' })}
          </option>
        </select>
      </div>

      <div data-tour="emails-log-list">
      {filteredLogs.length === 0 ? (
        <div className="p-6 text-center rounded-xl border border-dashed border-slate-200 text-xs text-ink-500">
          {tx({
            vi: 'Không có bản ghi Email nào khớp bộ lọc hiện tại.',
            en: 'No email records match the current filter.',
            zh: '没有符合当前筛选条件的邮件记录。',
          })}
        </div>
      ) : (
        <>
          <div className="divide-y divide-slate-100">
            {pagedLogs.map((log) => (
              <div key={log.id} className="py-3 text-xs flex flex-wrap justify-between gap-2">
                <div className="space-y-0.5">
                  <div className="flex items-center gap-2">
                    <span className="px-2 py-0.5 rounded bg-support-50 text-support-700 font-bold text-[10px]">
                      {log.kind}
                    </span>
                    <span className="font-bold text-ink-900">{log.recipient}</span>
                  </div>
                  <p className="font-semibold text-ink-800">{log.subject}</p>
                  <p className="text-ink-600">{log.summary}</p>
                  {log.csvAttachmentName && (
                    <span className="inline-block font-mono text-[10px] bg-slate-100 px-2 py-0.5 rounded">
                      {tx({ vi: 'Đính kèm:', en: 'Attachment:', zh: '附件：' })} {log.csvAttachmentName}
                    </span>
                  )}
                </div>
                <div className="text-right font-mono text-[11px] text-ink-500">
                  <div
                    className={`font-bold ${
                      log.status === 'FAILED'
                        ? 'text-danger-600'
                        : log.status === 'DEMO_SKIPPED'
                          ? 'text-amber-700'
                          : 'text-support-700'
                    }`}
                  >
                    {log.status === 'DEMO_SKIPPED'
                      ? tx({ vi: 'DEMO (Không gửi)', en: 'DEMO (Skipped)', zh: 'DEMO（演示跳过）' })
                      : log.status}
                  </div>
                  <div>{new Date(log.sentAt).toLocaleString(intlLocale)}</div>
                </div>
              </div>
            ))}
          </div>
          <PaginationBar
            currentPage={safePage}
            totalItems={filteredLogs.length}
            pageSize={pageSize}
            onPageChange={setPage}
            onPageSizeChange={setPageSize}
            pageSizeOptions={[15, 30, 50]}
            itemLabel={tx({ vi: 'email', en: 'emails', zh: '封邮件' })}
          />
        </>
      )}
      </div>
    </div>
  );
};
