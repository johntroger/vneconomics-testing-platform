import React, { useEffect, useState } from 'react';
import { Link, useNavigate, useParams, useSearchParams } from 'react-router-dom';
import {
  ArrowLeft,
  BarChart3,
  Gamepad2,
  GraduationCap,
  Lock,
  MessageSquarePlus,
  RefreshCw,
} from 'lucide-react';
import { getStoredAdminToken } from '../services/apiClient';
import { fetchDiscussionBoardByPin } from '../services/discussionApi';
import type { DiscussionBoardSnapshot } from '../types/discussion';
import { DiscussionHubPanel } from '../components/discussion/DiscussionHubPanel';
import { DiscussionBoardWorkspace } from '../components/discussion/DiscussionBoardWorkspace';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useTranslation } from '../i18n';

export const GroupDiscussionPage: React.FC = () => {
  const { pin: paramPin } = useParams<{ pin?: string }>();
  const [searchParams] = useSearchParams();
  const navigate = useNavigate();
  const { tx } = useTranslation();

  const resolvedPin = (paramPin || searchParams.get('pin') || '').trim().toUpperCase();
  const isLoggedIn = Boolean(getStoredAdminToken());

  const [snapshot, setSnapshot] = useState<DiscussionBoardSnapshot | null>(null);
  const [loadingPin, setLoadingPin] = useState(false);
  const [pinError, setPinError] = useState('');

  useEffect(() => {
    if (!resolvedPin) {
      setSnapshot(null);
      setPinError('');
      return;
    }

    let cancelled = false;
    setLoadingPin(true);
    setPinError('');
    void fetchDiscussionBoardByPin(resolvedPin, { preferHost: true }).then((res) => {
      if (cancelled) return;
      setLoadingPin(false);
      if (res.ok && res.snapshot) {
        setSnapshot(res.snapshot);
      } else {
        setSnapshot(null);
        setPinError(
          res.error ||
            tx({
              vi: `Không tìm thấy bảng thảo luận với Mã PIN "${resolvedPin}".`,
              en: `Discussion board not found for PIN "${resolvedPin}".`,
              zh: `未找到 PIN 码为 "${resolvedPin}" 的小组讨论板。`,
            }),
        );
      }
    });

    return () => {
      cancelled = true;
    };
  }, [resolvedPin, tx]);

  return (
    <div className="min-h-[100dvh] bg-surface-100 text-ink-900 flex flex-col">
      <header
        className={`${
          resolvedPin ? 'md:sticky md:top-0' : 'sticky top-0'
        } z-30 bg-white/95 backdrop-blur-md border-b border-slate-200 px-3 sm:px-6 py-2.5 sm:py-3`}
      >
        <div className="w-full lg:px-2 flex flex-wrap items-center justify-between gap-2 sm:gap-3">
          <div className="flex items-center gap-2.5 sm:gap-3 min-w-0 flex-1">
            <Link
              to="/"
              className="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-gradient-to-br from-rose-500 to-indigo-600 text-white flex items-center justify-center shadow-xs shrink-0"
              title={tx({
                vi: 'Trang chủ VNEconomics',
                en: 'VNEconomics Home',
                zh: 'VNEconomics 首页',
              })}
            >
              <GraduationCap className="w-4 h-4 sm:w-5 sm:h-5" />
            </Link>
            <div className="min-w-0">
              <h1 className="text-xs sm:text-base font-black text-ink-900 truncate flex items-center gap-1.5">
                <MessageSquarePlus className="w-4 h-4 text-rose-600 shrink-0 hidden sm:inline" />
                <span>
                  {tx({
                    vi: 'Thảo Luận Nhóm (VNE Padlet)',
                    en: 'Group Discussion Board',
                    zh: '在线小组讨论板',
                  })}
                </span>
              </h1>
              <p className="hidden sm:block text-[11px] text-ink-500 truncate">
                URL: <code className="font-mono font-bold text-rose-700">/thao-luan-nhom</code>
                {' • '}
                {isLoggedIn
                  ? tx({
                      vi: 'Đã đăng nhập Giảng viên — Đồng bộ trực tiếp với Tab 11. Thảo luận nhóm',
                      en: 'Instructor signed in — synced with Tab 11 Discussion Board',
                      zh: '教师已登录 — 与后台讨论管理标签页实时同步',
                    })
                  : tx({
                      vi: 'Vào bảng bằng Mã PIN hoặc khởi tạo bảng thảo luận nhóm ngay',
                      en: 'Join a board with a PIN or start a new group discussion board',
                      zh: '输入 PIN 码加入讨论板或立即新建讨论空间',
                    })}
              </p>
            </div>
          </div>

          <div className="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <LanguageSwitcher variant="compact" />
            <Link
              to="/"
              className="text-[11px] sm:text-xs font-bold px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 flex items-center gap-1 whitespace-nowrap"
            >
              <ArrowLeft className="w-3.5 h-3.5" />
              <span className="hidden xs:inline sm:inline">
                {tx({ vi: 'Trang chủ', en: 'Home', zh: '首页' })}
              </span>
            </Link>
            <Link
              to="/poll"
              className="text-xs font-bold px-3 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-teal-600 hover:from-cyan-700 hover:to-teal-700 text-white hidden md:flex items-center gap-1.5 shadow-2xs"
            >
              <BarChart3 className="w-3.5 h-3.5" /> Quick Poll
            </Link>
            <Link
              to="/kahoot"
              className="text-xs font-bold px-3 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white hidden md:flex items-center gap-1.5 shadow-2xs"
            >
              <Gamepad2 className="w-3.5 h-3.5" /> Kahoot
            </Link>
            <Link
              to={isLoggedIn ? '/admin?tab=GROUP_DISCUSSION' : '/admin'}
              className="text-[11px] sm:text-xs font-bold px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl bg-support-600 hover:bg-support-700 text-white flex items-center gap-1 sm:gap-1.5 shadow-2xs whitespace-nowrap"
            >
              <Lock className="w-3.5 h-3.5" />
              <span>
                {isLoggedIn
                  ? tx({ vi: 'Tab 11 GV', en: 'Admin Tab 11', zh: '教师管理' })
                  : tx({ vi: 'Đăng nhập GV', en: 'Instructor', zh: '教师端' })}
              </span>
            </Link>
          </div>
        </div>
      </header>

      <main className="flex-1 w-full px-2 sm:px-6 lg:px-8 py-2.5 sm:py-5">
        {resolvedPin ? (
          loadingPin ? (
            <div className="max-w-md mx-auto my-20 bg-white rounded-3xl border border-slate-200 p-8 text-center space-y-3 shadow-sm">
              <RefreshCw className="w-6 h-6 text-brand-600 animate-spin mx-auto" />
              <p className="text-xs font-bold text-ink-700">
                {tx({
                  vi: `Đang tải Bảng thảo luận nhóm (PIN: ${resolvedPin})...`,
                  en: `Loading Discussion Board (PIN: ${resolvedPin})...`,
                  zh: `正在加载小组讨论板（PIN: ${resolvedPin}）...`,
                })}
              </p>
            </div>
          ) : snapshot ? (
            <DiscussionBoardWorkspace
              initialSnapshot={snapshot}
              onBackToHub={() => navigate('/thao-luan-nhom')}
            />
          ) : (
            <div className="max-w-md mx-auto my-16 bg-white rounded-3xl border border-rose-200 p-7 text-center space-y-4 shadow-sm">
              <p className="text-sm font-extrabold text-rose-700">{pinError}</p>
              <button
                type="button"
                onClick={() => navigate('/thao-luan-nhom')}
                className="px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold"
              >
                {tx({
                  vi: 'Quay lại nhập Mã PIN khác',
                  en: 'Back to Enter Another PIN',
                  zh: '返回重新输入 PIN 码',
                })}
              </button>
            </div>
          )
        ) : (
          <DiscussionHubPanel embeddedInAdmin={false} />
        )}
      </main>
    </div>
  );
};

export default GroupDiscussionPage;
