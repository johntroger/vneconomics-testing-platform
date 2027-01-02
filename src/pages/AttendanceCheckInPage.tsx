import React, { useEffect, useMemo, useState } from 'react';
import { Link, useParams, useSearchParams } from 'react-router-dom';
import {
  AlertTriangle,
  ArrowLeft,
  CheckCircle2,
  Clock,
  KeyRound,
  MapPin,
  QrCode,
  RefreshCw,
  ShieldCheck,
  Smartphone,
  UserCheck,
} from 'lucide-react';
import { getOrCreateBrowserId, getOrCreateDeviceToken } from '../services/apiClient';
import {
  computeHardwareFingerprint,
  lookupAttendancePin,
  submitAttendanceCheckIn,
} from '../services/attendanceApi';
import type { AttendanceLookupResult, AttendanceRecord } from '../types/attendance';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { ExitTicket60sCard } from '../components/attendance/ExitTicket60sCard';
import { useTranslation } from '../i18n';

function getDeviceLabel(
  txFn: <T>(variants: { vi: T; en: T; zh?: T }) => T,
): string {
  const ua = navigator.userAgent || '';
  let browser = txFn({ vi: 'Trình duyệt khác', en: 'Other Browser', zh: '其他浏览器' });
  if (/Edg\//i.test(ua)) browser = 'Edge';
  else if (/Chrome\//i.test(ua) && !/Chromium/i.test(ua)) browser = 'Chrome';
  else if (/Firefox\//i.test(ua)) browser = 'Firefox';
  else if (/Safari\//i.test(ua) && !/Chrome/i.test(ua)) browser = 'Safari';

  let os = 'Desktop';
  if (/iPhone/i.test(ua)) os = 'iPhone';
  else if (/iPad/i.test(ua)) os = 'iPad';
  else if (/Android/i.test(ua)) os = 'Android';
  else if (/Windows/i.test(ua)) os = 'Windows';
  else if (/Mac OS X/i.test(ua)) os = 'macOS';
  else if (/Linux/i.test(ua)) os = 'Linux';
  return `${browser} / ${os}`;
}

function requestGpsLocation(
  txFn: <T>(variants: { vi: T; en: T; zh?: T }) => T,
): Promise<
  { ok: true; lat: number; lng: number; accuracy: number } | { ok: false; error: string }
> {
  if (typeof navigator === 'undefined' || !navigator.geolocation) {
    return Promise.resolve({
      ok: false,
      error: txFn({
        vi: 'Trình duyệt không hỗ trợ định vị GPS. Vui lòng mở bằng Chrome hoặc Safari.',
        en: 'Browser does not support GPS location. Please open in Chrome or Safari.',
        zh: '浏览器不支持 GPS 定位，请使用 Chrome 或 Safari 打开。',
      }),
    });
  }
  return new Promise((resolve) => {
    navigator.geolocation.getCurrentPosition(
      (pos) => {
        resolve({
          ok: true,
          lat: pos.coords.latitude,
          lng: pos.coords.longitude,
          accuracy: Math.round(pos.coords.accuracy || 0),
        });
      },
      (err) => {
        if (err.code === err.PERMISSION_DENIED) {
          resolve({
            ok: false,
            error: txFn({
              vi: 'Bạn cần bấm "Cho phép" quyền Vị trí (GPS) trên trình duyệt để xác nhận đang có mặt tại lớp.',
              en: 'Please tap "Allow" for GPS Location access in your browser to verify classroom attendance.',
              zh: '请在浏览器中点击“允许”位置 (GPS) 权限以核验您在教室现场。',
            }),
          });
        } else {
          resolve({
            ok: false,
            error: txFn({
              vi: 'Không thể lấy tọa độ GPS. Vui lòng bật Dịch vụ định vị trên điện thoại và thử lại.',
              en: 'Unable to retrieve GPS coordinates. Please enable Location Services on your phone and try again.',
              zh: '无法获取 GPS 坐标，请在手机上开启定位服务后重试。',
            }),
          });
        }
      },
      { enableHighAccuracy: true, timeout: 10000, maximumAge: 30000 },
    );
  });
}

interface StoredReceipt {
  record: AttendanceRecord;
  sessionTitle: string;
  classTitle: string;
}

export const AttendanceCheckInPage: React.FC = () => {
  const { pin: paramPin } = useParams<{ pin?: string }>();
  const [searchParams] = useSearchParams();
  const qrToken = searchParams.get('t') ?? '';
  const { intlLocale, t, tx } = useTranslation();

  const [pinInput, setPinInput] = useState(
    (paramPin ?? searchParams.get('pin') ?? '').replace(/\D/g, ''),
  );
  const [lookup, setLookup] = useState<AttendanceLookupResult | null>(null);
  const [lookupLoading, setLookupLoading] = useState(false);
  const [lookupError, setLookupError] = useState('');

  const [studentCode, setStudentCode] = useState('');
  const [lastName, setLastName] = useState('');
  const [firstName, setFirstName] = useState('');
  const [className, setClassName] = useState('');
  const [passcode, setPasscode] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [submitError, setSubmitError] = useState('');
  const [locationDenied, setLocationDenied] = useState(false);
  const [receipt, setReceipt] = useState<StoredReceipt | null>(null);
  const [nowClock, setNowClock] = useState(() => new Date().toLocaleTimeString(intlLocale));

  const isInAppWebView = useMemo(
    () => /(Zalo|FBAN|FBAV|Instagram|Line\/)/i.test(navigator.userAgent || ''),
    [],
  );
  const isIOSDevice = useMemo(
    () => /iPhone|iPad|iPod/i.test(navigator.userAgent || ''),
    [],
  );

  useEffect(() => {
    setNowClock(new Date().toLocaleTimeString(intlLocale));
    const id = window.setInterval(() => {
      if (typeof document === 'undefined' || !document.hidden) {
        setNowClock(new Date().toLocaleTimeString(intlLocale));
      }
    }, 1000);
    return () => window.clearInterval(id);
  }, [intlLocale]);

  const handleLookupPin = async (targetPin: string) => {
    const clean = targetPin.replace(/\D/g, '');
    if (clean.length < 4) {
      setLookupError(
        tx({
          vi: 'Vui lòng nhập Mã PIN buổi điểm danh (6 chữ số).',
          en: 'Please enter the 6-digit attendance PIN.',
          zh: '请输入 6 位签到 PIN 码。',
        }),
      );
      return;
    }
    setLookupLoading(true);
    setLookupError('');
    const res = await lookupAttendancePin(clean);
    setLookupLoading(false);
    if (!res.ok || !res.lookup) {
      setLookup(null);
      setLookupError(
        res.error ??
          tx({
            vi: 'Không tìm thấy buổi điểm danh.',
            en: 'Attendance session not found.',
            zh: '未找到该签到场次。',
          }),
      );
      return;
    }
    setLookup(res.lookup);
    try {
      const savedRaw = localStorage.getItem(`vne_att_receipt_${res.lookup.sessionId}`);
      if (savedRaw) {
        const parsed = JSON.parse(savedRaw) as StoredReceipt;
        if (parsed?.record?.studentCode) {
          setReceipt(parsed);
        }
      }
    } catch {
      // Ignore storage error
    }
  };

  useEffect(() => {
    if (paramPin && paramPin.replace(/\D/g, '').length >= 4) {
      void handleLookupPin(paramPin);
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [paramPin]);

  const handleCheckIn = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!lookup) return;
    setSubmitError('');
    setLocationDenied(false);

    const cleanCode = studentCode.trim().toUpperCase();
    if (!cleanCode) {
      setSubmitError(
        tx({
          vi: 'Vui lòng nhập Mã số sinh viên (MSSV).',
          en: 'Please enter your Student ID.',
          zh: '请输入学号。',
        }),
      );
      return;
    }
    if (lookup.requirePasscode && !passcode.trim()) {
      setSubmitError(
        tx({
          vi: 'Vui lòng nhập Mật khẩu điểm danh do giảng viên cung cấp.',
          en: 'Please enter the attendance passcode provided by your instructor.',
          zh: '请输入教师提供的签到密码。',
        }),
      );
      return;
    }
    if (!lookup.requireRosterMatch && (!lastName.trim() || !firstName.trim() || !className.trim())) {
      setSubmitError(
        tx({
          vi: 'Vui lòng nhập đầy đủ Họ đệm, Tên và Lớp học.',
          en: 'Please enter your Last Name, First Name, and Class.',
          zh: '请填写完整的姓氏、名字与班级。',
        }),
      );
      return;
    }

    setSubmitting(true);
    let lat: number | null = null;
    let lng: number | null = null;
    let acc: number | null = null;

    if (lookup.requireGps) {
      const loc = await requestGpsLocation(tx);
      if (!loc.ok) {
        setSubmitting(false);
        setLocationDenied(true);
        setSubmitError(loc.error);
        return;
      }
      lat = loc.lat;
      lng = loc.lng;
      acc = loc.accuracy;
    }

    const res = await submitAttendanceCheckIn({
      pin: lookup.checkinPin,
      passcode: passcode.trim() || undefined,
      qrToken: qrToken || undefined,
      studentCode: cleanCode,
      lastName: lastName.trim() || undefined,
      firstName: firstName.trim() || undefined,
      className: className.trim() || undefined,
      deviceToken: getOrCreateDeviceToken(),
      browserId: getOrCreateBrowserId(),
      hardwareFingerprint: computeHardwareFingerprint(),
      deviceLabel: getDeviceLabel(tx),
      locationLat: lat,
      locationLng: lng,
      locationAccuracy: acc,
    });
    setSubmitting(false);

    if (!res.ok || !res.record) {
      setSubmitError(
        res.error ??
          tx({
            vi: 'Điểm danh không thành công.',
            en: 'Attendance check-in failed.',
            zh: '签到未成功。',
          }),
      );
      return;
    }

    const nextReceipt: StoredReceipt = {
      record: res.record,
      sessionTitle: res.sessionTitle ?? lookup.sessionTitle,
      classTitle: res.classTitle ?? lookup.classTitle,
    };
    setReceipt(nextReceipt);
    try {
      localStorage.setItem(
        `vne_att_receipt_${lookup.sessionId}`,
        JSON.stringify(nextReceipt),
      );
    } catch {
      // Ignore storage error
    }
  };

  return (
    <div className="min-h-screen bg-gradient-to-b from-slate-50 via-surface-100 to-slate-100 flex flex-col">
      <header className="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-4 py-3">
        <div className="w-full lg:px-4 flex items-center justify-between gap-2">
          <Link
            to="/"
            className="inline-flex items-center gap-1.5 text-xs font-bold text-ink-700 hover:text-brand-700"
          >
            <ArrowLeft className="w-4 h-4" />
            {tx({ vi: 'Trang chủ', en: 'Home', zh: '首页' })}
          </Link>
          <div className="flex items-center gap-2">
            <div className="hidden sm:flex items-center gap-2 text-xs font-extrabold text-brand-700">
              <QrCode className="w-4 h-4" />
              <span>
                {tx({
                  vi: 'Điểm danh QR Thông minh',
                  en: 'Smart QR Attendance',
                  zh: '智能扫码签到',
                })}
              </span>
            </div>
            <LanguageSwitcher variant="compact" />
          </div>
        </div>
      </header>

      <main className="flex-1 flex items-center justify-center p-4 pb-10">
        <div className="w-full lg:px-4 space-y-4">
          {isInAppWebView && (
            <div className="bg-amber-50 border border-amber-300 rounded-2xl p-3.5 text-xs text-amber-900 flex items-start gap-2.5">
              <AlertTriangle className="w-4 h-4 text-amber-600 shrink-0 mt-0.5" />
              <div>
                <p className="font-extrabold">
                  {tx({
                    vi: 'Đang mở trong trình duyệt Zalo / Messenger',
                    en: 'Opened in Zalo / Messenger browser',
                    zh: '正在 Zalo / Messenger 内置浏览器中打开',
                  })}
                </p>
                <p className="mt-0.5 text-amber-800">
                  {tx({
                    vi: 'Vui lòng bấm dấu ⋯ góc trên và chọn Mở bằng Safari / Chrome để hệ thống lấy GPS chính xác.',
                    en: 'Tap ⋯ in the corner and choose Open in Safari / Chrome for accurate GPS verification.',
                    zh: '请点击右上角 ⋯ 并选择在 Safari / Chrome 中打开以准确获取 GPS 定位。',
                  })}
                </p>
              </div>
            </div>
          )}

          {receipt ? (
            <div className="bg-white rounded-3xl border-2 border-emerald-300 shadow-lg p-6 space-y-4 text-center">
              <div className="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto">
                <CheckCircle2 className="w-9 h-9" />
              </div>
              <div>
                <span
                  className={`inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold ${
                    receipt.record.attendanceStatus === 'LATE'
                      ? 'bg-amber-100 text-amber-800'
                      : 'bg-emerald-100 text-emerald-800'
                  }`}
                >
                  {receipt.record.attendanceStatus === 'LATE'
                    ? tx({
                        vi: 'ĐIỂM DANH THÀNH CÔNG (ĐI MUỘN)',
                        en: 'CHECK-IN RECORDED (LATE)',
                        zh: '签到成功（迟到）',
                      })
                    : tx({
                        vi: 'ĐIỂM DANH THÀNH CÔNG (CÓ MẶT)',
                        en: 'CHECK-IN CONFIRMED (PRESENT)',
                        zh: '签到成功（出勤）',
                      })}
                </span>
                <h1 className="text-xl font-extrabold text-ink-900 mt-2">
                  {receipt.record.studentName}
                </h1>
                <p className="text-sm font-mono font-bold text-brand-700">
                  {t('common.studentId')}: {receipt.record.studentCode}
                  {receipt.record.className ? ` • ${receipt.record.className}` : ''}
                </p>
              </div>

              <div className="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-left text-xs space-y-2">
                <div className="flex justify-between gap-2">
                  <span className="text-ink-500">
                    {tx({ vi: 'Lớp học phần:', en: 'Course:', zh: '课程班级：' })}
                  </span>
                  <span className="font-bold text-ink-900 text-right">{receipt.classTitle}</span>
                </div>
                <div className="flex justify-between gap-2">
                  <span className="text-ink-500">
                    {tx({ vi: 'Buổi học:', en: 'Session:', zh: '课堂场次：' })}
                  </span>
                  <span className="font-bold text-ink-900 text-right">{receipt.sessionTitle}</span>
                </div>
                <div className="flex justify-between gap-2">
                  <span className="text-ink-500">
                    {tx({ vi: 'Thời gian ghi nhận:', en: 'Checked in at:', zh: '签到时间：' })}
                  </span>
                  <span className="font-mono font-bold text-ink-900">
                    {receipt.record.checkedInAt
                      ? new Date(receipt.record.checkedInAt).toLocaleString(intlLocale)
                      : nowClock}
                  </span>
                </div>
                <div className="flex justify-between gap-2">
                  <span className="text-ink-500">
                    {tx({ vi: 'Thiết bị:', en: 'Device:', zh: '设备：' })}
                  </span>
                  <span className="font-semibold text-ink-800">
                    {receipt.record.deviceLabel || getDeviceLabel(tx)}
                  </span>
                </div>
                {receipt.record.distanceMeters !== null && (
                  <div className="flex justify-between gap-2">
                    <span className="text-ink-500">
                      {tx({ vi: 'Vị trí GPS:', en: 'GPS Distance:', zh: 'GPS 位置：' })}
                    </span>
                    <span
                      className={`font-bold ${
                        receipt.record.locationFlag === 'FAR_LOCATION'
                          ? 'text-rose-600'
                          : 'text-emerald-700'
                      }`}
                    >
                      {tx({
                        vi: `Cách tâm lớp ${receipt.record.distanceMeters}m`,
                        en: `${receipt.record.distanceMeters}m from classroom`,
                        zh: `距离教室中心 ${receipt.record.distanceMeters} 米`,
                      })}
                    </span>
                  </div>
                )}
              </div>

              {(receipt.record.deviceFlag || receipt.record.locationFlag) && (
                <div className="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 text-left">
                  <p className="font-bold">
                    {tx({
                      vi: 'Lưu ý từ hệ thống:',
                      en: 'System notice:',
                      zh: '系统提示：',
                    })}
                  </p>
                  <p className="mt-0.5">
                    {tx({
                      vi: `Lượt điểm danh này có gắn cờ kiểm tra (${receipt.record.deviceFlag || ''} ${receipt.record.locationFlag || ''}). Vui lòng giơ màn hình này nếu giảng viên kiểm tra tại lớp.`,
                      en: `This check-in has a verification flag (${receipt.record.deviceFlag || ''} ${receipt.record.locationFlag || ''}). Please show this screen if your instructor checks in class.`,
                      zh: `本次签到触发核验标记（${receipt.record.deviceFlag || ''} ${receipt.record.locationFlag || ''}）。如教师课堂抽查，请出示此界面。`,
                    })}
                  </p>
                </div>
              )}

              <div className="flex items-center justify-center gap-2 text-xs font-mono text-ink-500 pt-1">
                <Clock className="w-3.5 h-3.5" />
                <span>
                  {tx({
                    vi: `Đồng hồ xác thực trực tiếp: ${nowClock}`,
                    en: `Live verification clock: ${nowClock}`,
                    zh: `实时核验时钟：${nowClock}`,
                  })}
                </span>
              </div>

              <ExitTicket60sCard
                sessionId={receipt.record.sessionId}
                classId={lookup?.classCode ?? ''}
                studentCode={receipt.record.studentCode}
                studentName={receipt.record.studentName}
              />
            </div>
          ) : !lookup ? (
            <div className="bg-white rounded-3xl border border-slate-200 shadow-lg p-6 space-y-4">
              <div>
                <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-brand-50 text-brand-700 text-[11px] font-extrabold">
                  <QrCode className="w-3.5 h-3.5" />
                  {tx({
                    vi: 'ĐIỂM DANH LỚP HỌC',
                    en: 'CLASSROOM ATTENDANCE',
                    zh: '课堂签到',
                  })}
                </span>
                <h1 className="text-xl font-extrabold text-ink-900 mt-2">
                  {tx({
                    vi: 'Nhập Mã PIN Điểm danh',
                    en: 'Enter Attendance PIN',
                    zh: '输入签到 PIN 码',
                  })}
                </h1>
                <p className="text-xs text-ink-600 mt-1">
                  {tx({
                    vi: 'Quét mã QR trên màn chiếu hoặc nhập mã PIN 6 chữ số do giảng viên cung cấp.',
                    en: 'Scan the QR code on the projector or enter the 6-digit PIN from your instructor.',
                    zh: '扫描投影屏幕上的二维码，或输入教师提供的 6 位 PIN 码。',
                  })}
                </p>
              </div>

              <form
                onSubmit={(e) => {
                  e.preventDefault();
                  void handleLookupPin(pinInput);
                }}
                className="space-y-3"
              >
                <input
                  type="text"
                  inputMode="numeric"
                  maxLength={6}
                  value={pinInput}
                  onChange={(e) => setPinInput(e.target.value.replace(/\D/g, ''))}
                  placeholder={tx({ vi: 'VD: 482910', en: 'e.g. 482910', zh: '例如：482910' })}
                  className="w-full h-12 px-4 rounded-2xl border border-slate-300 font-mono text-xl font-extrabold tracking-[0.2em] text-center focus:outline-none focus:ring-2 focus:ring-brand-500"
                />
                {lookupError && (
                  <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-semibold">
                    {lookupError}
                  </div>
                )}
                <button
                  type="submit"
                  disabled={lookupLoading}
                  className="w-full h-11 rounded-2xl bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white text-sm font-extrabold transition"
                >
                  {lookupLoading
                    ? tx({
                        vi: 'Đang tìm buổi học...',
                        en: 'Looking up session...',
                        zh: '正在查找课堂...',
                      })
                    : tx({
                        vi: 'Tiếp tục điểm danh',
                        en: 'Continue to Check-in',
                        zh: '继续签到',
                      })}
                </button>
              </form>
            </div>
          ) : (
            <div className="bg-white rounded-3xl border border-slate-200 shadow-lg p-6 space-y-4">
              <div className="flex items-start justify-between gap-2">
                <div>
                  <span
                    className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-extrabold ${
                      lookup.status === 'OPEN'
                        ? 'bg-emerald-100 text-emerald-800'
                        : 'bg-rose-100 text-rose-800'
                    }`}
                  >
                    {lookup.status === 'OPEN'
                      ? tx({
                          vi: '● ĐANG MỞ ĐIỂM DANH',
                          en: '● CHECK-IN OPEN',
                          zh: '● 签到开放中',
                        })
                      : tx({
                          vi: 'ĐÃ ĐÓNG ĐIỂM DANH',
                          en: 'CHECK-IN CLOSED',
                          zh: '签到已关闭',
                        })}
                  </span>
                  <h1 className="text-lg font-extrabold text-ink-900 mt-1.5">
                    {lookup.classTitle}
                  </h1>
                  <p className="text-xs text-ink-600 font-semibold">
                    {lookup.sessionTitle}
                    {lookup.instructorName
                      ? ` • ${tx({ vi: 'GV:', en: 'Instructor:', zh: '教师：' })} ${lookup.instructorName}`
                      : ''}
                  </p>
                </div>
                <button
                  type="button"
                  onClick={() => {
                    setLookup(null);
                    setSubmitError('');
                  }}
                  className="text-xs font-bold text-ink-500 hover:text-ink-900 shrink-0"
                >
                  {tx({ vi: 'Đổi PIN', en: 'Change PIN', zh: '更换 PIN' })}
                </button>
              </div>

              {lookup.status !== 'OPEN' ? (
                <div className="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-800 font-semibold">
                  {tx({
                    vi: 'Buổi điểm danh này đã kết thúc thời gian quét QR. Nếu bạn có mặt tại lớp, vui lòng báo trực tiếp với giảng viên để được cập nhật trong bảng quản trị.',
                    en: 'QR check-in has ended for this session. If you are present in class, please notify your instructor directly to update your status.',
                    zh: '本场签到扫码时间已结束。如您已在教室现场，请直接联系教师在后台手动登记。',
                  })}
                </div>
              ) : (
                <form onSubmit={handleCheckIn} className="space-y-3">
                  {(lookup.checkinPin === '888999' || searchParams.get('demo') === '1') && (
                    <div className="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 flex flex-wrap items-center justify-between gap-2">
                      <div>
                        <span className="font-extrabold">
                          {tx({ vi: 'Chế độ Demo:', en: 'Demo Mode:', zh: '演示模式：' })}
                        </span>{' '}
                        <span>
                          {tx({ vi: 'MSSV mẫu', en: 'Sample ID', zh: '示例学号' })}{' '}
                          <code className="font-mono font-bold">2026000006</code> •{' '}
                          {tx({ vi: 'Pass', en: 'Passcode', zh: '密码' })}{' '}
                          <code className="font-mono font-bold">2026</code>
                        </span>
                      </div>
                      <button
                        type="button"
                        onClick={() => {
                          setStudentCode('2026000006');
                          setPasscode('2026');
                        }}
                        className="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px]"
                      >
                        {tx({
                          vi: 'Điền nhanh SV Demo',
                          en: 'Autofill Demo Student',
                          zh: '一键填充演示学号',
                        })}
                      </button>
                    </div>
                  )}
                  <div>
                    <label className="block text-xs font-bold text-ink-700 mb-1">
                      {tx({
                        vi: 'Mã số sinh viên (MSSV) *',
                        en: 'Student ID *',
                        zh: '学号 *',
                      })}
                    </label>
                    <input
                      type="text"
                      required
                      value={studentCode}
                      onChange={(e) => setStudentCode(e.target.value.toUpperCase())}
                      placeholder={tx({ vi: 'VD: 2026000001', en: 'e.g. 2026000001', zh: '例如：2026000001' })}
                      className="w-full h-11 px-3.5 rounded-xl border border-slate-300 font-mono text-sm font-bold uppercase focus:outline-none focus:ring-2 focus:ring-brand-500"
                    />
                  </div>

                  {!lookup.requireRosterMatch && (
                    <div className="space-y-3 p-3.5 rounded-2xl bg-sky-50/70 border border-sky-200">
                      <p className="text-[11px] font-bold text-sky-900">
                        {tx({
                          vi: 'Buổi học mở tự ghi danh — Vui lòng nhập đúng thông tin theo mẫu lớp:',
                          en: 'Open self-registration session — please enter your details accurately:',
                          zh: '开放式自助签到场次 — 请按班级格式准确填写信息：',
                        })}
                      </p>
                      <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                          <label className="block text-xs font-bold text-ink-700 mb-1">
                            {tx({ vi: 'Họ đệm *', en: 'Last / Middle Name *', zh: '姓氏 *' })}
                          </label>
                          <input
                            type="text"
                            required
                            value={lastName}
                            onChange={(e) => setLastName(e.target.value)}
                            placeholder={tx({ vi: 'VD: Nguyễn Văn', en: 'e.g. Alex', zh: '例如：张' })}
                            className="w-full h-10 px-3 rounded-xl border border-slate-300 bg-white text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-brand-500"
                          />
                        </div>
                        <div>
                          <label className="block text-xs font-bold text-ink-700 mb-1">
                            {tx({ vi: 'Tên *', en: 'First Name *', zh: '名字 *' })}
                          </label>
                          <input
                            type="text"
                            required
                            value={firstName}
                            onChange={(e) => setFirstName(e.target.value)}
                            placeholder={tx({ vi: 'VD: An', en: 'e.g. Nguyen', zh: '例如：明' })}
                            className="w-full h-10 px-3 rounded-xl border border-slate-300 bg-white text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-brand-500"
                          />
                        </div>
                      </div>
                      <div>
                        <label className="block text-xs font-bold text-ink-700 mb-1">
                          {tx({ vi: 'Lớp học *', en: 'Class *', zh: '班级 *' })}
                        </label>
                        <input
                          type="text"
                          required
                          value={className}
                          onChange={(e) => setClassName(e.target.value.toUpperCase())}
                          placeholder={tx({ vi: 'VD: DEMO101', en: 'e.g. DEMO101', zh: '例如：DEMO101' })}
                          className="w-full h-10 px-3 rounded-xl border border-slate-300 bg-white font-mono text-sm font-bold uppercase focus:outline-none focus:ring-2 focus:ring-brand-500"
                        />
                      </div>
                    </div>
                  )}

                  {lookup.requirePasscode && (
                    <div>
                      <label className="block text-xs font-bold text-ink-700 mb-1 flex items-center gap-1">
                        <KeyRound className="w-3.5 h-3.5 text-brand-600" />
                        {tx({
                          vi: 'Mật khẩu buổi điểm danh (Passcode) *',
                          en: 'Session Passcode *',
                          zh: '签到密码 (Passcode) *',
                        })}
                      </label>
                      <input
                        type="text"
                        required
                        value={passcode}
                        onChange={(e) => setPasscode(e.target.value)}
                        placeholder={tx({
                          vi: 'Nhập mật khẩu GV chiếu/đọc trên lớp',
                          en: 'Enter passcode announced by instructor',
                          zh: '输入教师公布的签到密码',
                        })}
                        className="w-full h-11 px-3.5 rounded-xl border border-slate-300 font-mono text-sm font-bold focus:outline-none focus:ring-2 focus:ring-brand-500"
                      />
                    </div>
                  )}

                  <div className="rounded-xl bg-slate-50 border border-slate-200 p-3 text-[11px] text-ink-600 space-y-1">
                    <div className="flex items-center gap-1.5 font-semibold text-ink-700">
                      <Smartphone className="w-3.5 h-3.5 text-brand-600" />
                      <span>
                        {tx({
                          vi: `Thiết bị: ${getDeviceLabel(tx)} (Khóa 1 SV / 1 máy)`,
                          en: `Device: ${getDeviceLabel(tx)} (Locked 1 student / device)`,
                          zh: `设备：${getDeviceLabel(tx)}（锁定一机一人）`,
                        })}
                      </span>
                    </div>
                    {lookup.requireGps && (
                      <div className="flex items-center gap-1.5 font-semibold text-ink-700">
                        <MapPin className="w-3.5 h-3.5 text-emerald-600" />
                        <span>
                          {tx({
                            vi: `Yêu cầu bật Định vị GPS (bán kính ${lookup.maxDistanceMeters}m)`,
                            en: `GPS Location required (within ${lookup.maxDistanceMeters}m radius)`,
                            zh: `需开启 GPS 定位（范围 ${lookup.maxDistanceMeters} 米内）`,
                          })}
                        </span>
                      </div>
                    )}
                  </div>

                  {submitError && (
                    <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-semibold space-y-1.5">
                      <p>{submitError}</p>
                      {locationDenied && (
                        <p className="text-[11px] text-rose-600">
                          {isIOSDevice
                            ? tx({
                                vi: 'iPhone: Cài đặt → Quyền riêng tư & Bảo mật → Dịch vụ định vị → Safari/Chrome → Khi dùng ứng dụng.',
                                en: 'iPhone: Settings → Privacy & Security → Location Services → Safari/Chrome → While Using the App.',
                                zh: 'iPhone：设置 → 隐私与安全性 → 定位服务 → Safari/Chrome → 使用 App 期间。',
                              })
                            : tx({
                                vi: 'Android: Bấm biểu tượng ổ khóa cạnh thanh địa chỉ → Quyền → Vị trí → Cho phép.',
                                en: 'Android: Tap the lock icon next to the address bar → Permissions → Location → Allow.',
                                zh: 'Android：点击地址栏旁的锁形图标 → 权限 → 位置 → 允许。',
                              })}
                        </p>
                      )}
                    </div>
                  )}

                  <button
                    type="submit"
                    disabled={submitting}
                    className="w-full h-12 rounded-2xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 text-white text-sm font-extrabold flex items-center justify-center gap-2 shadow-sm transition"
                  >
                    {submitting ? (
                      <>
                        <RefreshCw className="w-4 h-4 animate-spin" />
                        <span>
                          {tx({
                            vi: 'Đang xác thực GPS & Thiết bị...',
                            en: 'Verifying GPS & Device...',
                            zh: '正在核验 GPS 与设备...',
                          })}
                        </span>
                      </>
                    ) : (
                      <>
                        <UserCheck className="w-4 h-4" />
                        <span>{t('attendance.checkInBtn')}</span>
                      </>
                    )}
                  </button>
                </form>
              )}

              <div className="flex items-center justify-center gap-1.5 text-[11px] text-ink-500 pt-1">
                <ShieldCheck className="w-3.5 h-3.5 text-emerald-600" />
                <span>
                  {tx({
                    vi: 'Hệ thống tự động kiểm tra thiết bị và vị trí chống điểm danh hộ',
                    en: 'Automatic device and location verification to prevent proxy check-ins',
                    zh: '系统自动核验设备与定位以防止代签',
                  })}
                </span>
              </div>
            </div>
          )}
        </div>
      </main>
    </div>
  );
};
