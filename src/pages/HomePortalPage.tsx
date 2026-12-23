import React, { useEffect, useMemo, useState } from 'react';
import { Link, useNavigate, useSearchParams } from 'react-router-dom';
import {
  AlertTriangle,
  ArrowRight,
  BarChart3,
  BookOpen,
  CheckCircle2,
  ChevronDown,
  Coffee,
  Compass,
  ExternalLink,
  Gamepad2,
  Globe,
  Leaf,
  Lock,
  Mail,
  MapPin,
  MessageSquare,
  QrCode,
  RefreshCw,
  ShieldCheck,
  Smartphone,
  Sparkles,
  Store,
  UserCheck,
} from 'lucide-react';
import { RoomMatchOption, useExamPlatform } from '../context/ExamContext';
import { HOME_PORTAL_TOUR_ID, buildHomePortalTourSteps } from '../data/homeGuidedTour';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useTranslation } from '../i18n';
import {
  hasSeenGuidedTour,
  runGuidedTour,
  stopActiveGuidedTour,
} from '../utils/guidedTour';

const DOMAIN_CHIPS = ['@gmail.com', '@icloud.com', '@nttu.edu.vn'];
const COMMON_EMAIL_TYPOS = ['@gmai.com', '@gmial.com', '@gnail.com', '@yaho.com', '@gamil.com'];

const ECOSYSTEM_SITES = [
  {
    name: 'VNEconomics',
    domain: 'vneconomics.com',
    url: 'https://vneconomics.com/',
    description: {
      vi: 'Chuyên trang Kinh tế số, Tài sản số, AI & Chuyển đổi số tại Việt Nam.',
      en: 'Vietnam’s hub for Digital Economy, Digital Assets, AI & Digital Transformation.',
      zh: '专注于数字经济、数字资产、人工智能与数字化转型的专题门户。',
    },
    badgeClass: 'bg-brand-100 text-brand-700',
    cardClass: 'from-brand-50/80 via-white to-slate-50 border-brand-200/80 hover:border-brand-400',
    ctaClass: 'text-brand-700',
    Icon: Globe,
  },
  {
    name: { vi: 'VibeLab Việt', en: 'VibeLab Viet', zh: 'VibeLab 越南' },
    domain: 'store.vneconomics.com',
    url: 'https://store.vneconomics.com/',
    description: {
      vi: 'Thư viện công cụ số & giải pháp công nghệ chọn lọc có biên tập tiếng Việt.',
      en: 'Curated library of digital tools and technology solutions with editorial guides.',
      zh: '精选数字工具与技术解决方案库，附带专业中文/越语编审指南。',
    },
    badgeClass: 'bg-violet-100 text-violet-700',
    cardClass: 'from-violet-50/80 via-white to-slate-50 border-violet-200/80 hover:border-violet-400',
    ctaClass: 'text-violet-700',
    Icon: Store,
  },
  {
    name: 'Marketing2Student',
    domain: 'marketing2student.com',
    url: 'https://marketing2student.com/',
    description: {
      vi: 'Thư viện kiến thức Digital & AI Marketing thực chiến và Phòng Lab Sinh viên.',
      en: 'Practical Digital & AI Marketing knowledge base and Student Practice Lab.',
      zh: '实战数字营销与 AI 营销知识库及大学生实训实验室。',
    },
    badgeClass: 'bg-amber-100 text-amber-700',
    cardClass: 'from-amber-50/80 via-white to-slate-50 border-amber-200/80 hover:border-amber-400',
    ctaClass: 'text-amber-700',
    Icon: BarChart3,
  },
  {
    name: 'VNResearch Dictionary',
    domain: 'vnresearch-dictionary',
    url: 'https://vnresearch-dictionary.vercel.app/',
    description: {
      vi: 'Từ điển thuật ngữ Phương pháp Nghiên cứu Khoa học chuẩn Q1 & trích dẫn APA 7th.',
      en: 'Q1-standard Research Methodology glossary & APA 7th citation guide.',
      zh: 'Q1 期刊标准科学研究方法术语词典与 APA 第 7 版引用指南。',
    },
    badgeClass: 'bg-indigo-100 text-indigo-700',
    cardClass: 'from-indigo-50/80 via-white to-slate-50 border-indigo-200/80 hover:border-indigo-400',
    ctaClass: 'text-indigo-700',
    Icon: BookOpen,
  },
  {
    name: 'IELTS Practice VN',
    domain: 'ielts-practice-vietnamese',
    url: 'https://ielts-practice-vietnamese.vercel.app/',
    description: {
      vi: 'Nền tảng luyện thi IELTS chuyên sâu cho người Việt với Multi-Model AI.',
      en: 'Dedicated IELTS preparation platform powered by Multi-Model AI.',
      zh: '搭载多模型 AI 的深度学习与雅思备考练习平台。',
    },
    badgeClass: 'bg-emerald-100 text-emerald-700',
    cardClass: 'from-emerald-50/80 via-white to-slate-50 border-emerald-200/80 hover:border-emerald-400',
    ctaClass: 'text-emerald-700',
    Icon: Sparkles,
  },
  {
    name: { vi: 'Yêu Trồng Cây', en: 'Plant Lovers Hub', zh: '绿植爱好者' },
    domain: 'yeutrongcay.com',
    url: 'https://yeutrongcay.com/',
    description: {
      vi: 'Cẩm nang cây bản địa Việt Nam, Tủ thuốc xanh gia đình & Bác sĩ cây 3s AI.',
      en: 'Native plant encyclopedia, family herbal guide & 3-second AI Plant Doctor.',
      zh: '本土植物百科、家庭绿色草本指南与 3 秒 AI 植物医生。',
    },
    badgeClass: 'bg-lime-100 text-lime-700',
    cardClass: 'from-lime-50/80 via-white to-slate-50 border-lime-200/80 hover:border-lime-400',
    ctaClass: 'text-lime-700',
    Icon: Leaf,
  },
] as const;

const CLASSROOM_TOOLS = [
  {
    to: '/attend',
    dataTour: 'home-btn-attend',
    labelKey: 'nav.attendQr' as const,
    description: {
      vi: 'Quét mã điểm danh đầu giờ kèm xác thực vị trí GPS',
      en: 'QR class check-in with live GPS verification',
      zh: '扫码课前签到并支持 GPS 定位核验',
    },
    badgeClass: 'bg-emerald-100 text-emerald-700',
    Icon: QrCode,
  },
  {
    to: '/play',
    dataTour: 'home-btn-kahoot',
    labelKey: 'nav.kahoot' as const,
    description: {
      vi: 'Đấu trường trắc nghiệm tốc độ trực tiếp trên lớp',
      en: 'Real-time live quiz competitions for your class',
      zh: '实时课堂竞速答题与积分排行',
    },
    badgeClass: 'bg-indigo-100 text-indigo-700',
    Icon: Gamepad2,
  },
  {
    to: '/minigame',
    dataTour: 'home-btn-minigame',
    labelKey: 'nav.minigame' as const,
    description: {
      vi: 'Vòng quay gọi tên, chia nhóm và trò chơi tương tác',
      en: 'Name spinners, team pickers & lively games',
      zh: '随机点名转盘、快速分组与互动游戏',
    },
    badgeClass: 'bg-amber-100 text-amber-700',
    Icon: Sparkles,
  },
  {
    to: '/poll',
    dataTour: 'home-btn-poll',
    labelKey: 'nav.quickPoll' as const,
    description: {
      vi: 'Bình chọn nhanh, đám mây từ & khảo sát trong 30s',
      en: 'Instant polls, word clouds & 30-second surveys',
      zh: '30 秒内发起投票、词云与课堂调研',
    },
    badgeClass: 'bg-support-100 text-support-700',
    Icon: BarChart3,
  },
  {
    to: '/thao-luan-nhom',
    dataTour: 'home-btn-discussion',
    labelKey: 'nav.discussion' as const,
    description: {
      vi: 'Bảng ý tưởng cộng tác kiểu Padlet cho nhóm thảo luận',
      en: 'Collaborative Padlet-style board for group ideas',
      zh: 'Padlet 风格协作白板，支持小组讨论互评',
    },
    badgeClass: 'bg-rose-100 text-rose-700',
    Icon: MessageSquare,
  },
  {
    to: '/lms',
    dataTour: 'home-btn-lms',
    labelKey: 'nav.lms' as const,
    description: {
      vi: 'Tài liệu, video bài giảng, flashcard & sổ câu sai',
      en: 'Course slides, videos, flashcards & review log',
      zh: '课件资料、教学视频、闪卡与错题本',
    },
    badgeClass: 'bg-brand-100 text-brand-700',
    Icon: BookOpen,
  },
] as const;

function getDeviceLabel(
  txFn: <T>(v: { vi: T; en: T; zh?: T }) => T,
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

function requestStudentLocation(
  txFn: <T>(variants: { vi: T; en: T; zh?: T }) => T,
): Promise<
  { ok: true; lat: number; lng: number; accuracy: number } | { ok: false; error: string }
> {
  if (typeof navigator === 'undefined' || !navigator.geolocation) {
    return Promise.resolve({
      ok: false,
      error: txFn({
        vi: 'Trình duyệt hoặc thiết bị này không hỗ trợ định vị Vị trí (GPS). Vui lòng dùng Chrome/Safari mới nhất.',
        en: 'This browser or device does not support GPS location. Please use the latest Chrome or Safari.',
        zh: '当前浏览器或设备不支持 GPS 定位，请使用最新版 Chrome 或 Safari。',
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
              vi: 'Bắt buộc bật & cấp quyền Vị trí (Location) để vào phòng thi (chống thi hộ). Vui lòng bấm Cho phép truy cập vị trí trên trình duyệt rồi thử lại.',
              en: 'Location permission is required to enter the exam room (to prevent proxy testing). Please allow location access in your browser and try again.',
              zh: '必须开启并授予位置（Location）权限才能进入考场（防止代考）。请在浏览器中允许访问位置后重试。',
            }),
          });
        } else {
          resolve({
            ok: false,
            error: txFn({
              vi: 'Không thể lấy tọa độ Vị trí (GPS/Wi-Fi). Hãy bật Dịch vụ định vị (Location) trên thiết bị và thử lại.',
              en: 'Unable to retrieve GPS/Wi-Fi location coordinates. Please enable Location Services on your device and try again.',
              zh: '无法获取位置坐标（GPS/Wi-Fi）。请在设备上开启定位服务后重试。',
            }),
          });
        }
      },
      { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 },
    );
  });
}

export const HomePortalPage: React.FC = () => {
  const [searchParams] = useSearchParams();
  const navigate = useNavigate();
  const { exams, courses, attempts, instructorUser, startOrResumeAttempt } = useExamPlatform();
  const { lang, t, tx } = useTranslation();

  useEffect(() => {
    document.title = t('home.pageTitle');
  }, [lang, t]);

  const initialPin = searchParams.get('pin') ?? '';
  const [pin, setPin] = useState(initialPin);
  const [studentCode, setStudentCode] = useState('');
  const [studentName, setStudentName] = useState('');
  const [lastName, setLastName] = useState('');
  const [firstName, setFirstName] = useState('');
  const [gender, setGender] = useState('Nam');
  const [dob, setDob] = useState('');
  const [className, setClassName] = useState('');
  const [studentEmail, setStudentEmail] = useState('');
  const [pinMatches, setPinMatches] = useState<RoomMatchOption[]>([]);
  const [selectedExamId, setSelectedExamId] = useState('');
  const [error, setError] = useState('');
  const [locationDenied, setLocationDenied] = useState(false);
  const [loading, setLoading] = useState(false);
  const [showDemoSandbox, setShowDemoSandbox] = useState(true);

  const isIOSDevice = useMemo(() => /iPhone|iPad|iPod/i.test(navigator.userAgent || ''), []);

  const isInAppWebView = useMemo(() => {
    const ua = navigator.userAgent || '';
    return /(Zalo|FBAN|FBAV|Instagram|Line\/)/i.test(ua);
  }, []);

  const [bypassWebViewNotice, setBypassWebViewNotice] = useState(false);

  const startHomeTour = () => {
    runGuidedTour(HOME_PORTAL_TOUR_ID, buildHomePortalTourSteps(), {
      persistSeen: true,
    });
  };

  useEffect(() => {
    if (instructorUser?.role === 'OFFICIAL') return;
    if (hasSeenGuidedTour(HOME_PORTAL_TOUR_ID)) return;
    const timer = window.setTimeout(() => {
      runGuidedTour(HOME_PORTAL_TOUR_ID, buildHomePortalTourSteps(), {
        persistSeen: true,
      });
    }, 650);
    return () => {
      window.clearTimeout(timer);
    };
  }, [instructorUser?.role]);

  useEffect(() => {
    return () => {
      stopActiveGuidedTour();
    };
  }, []);

  const matchedExam = useMemo(
    () =>
      (selectedExamId ? exams.find((e) => e.id === selectedExamId) : undefined) ??
      exams.find((e) => e.roomPin === pin.trim()),
    [exams, pin, selectedExamId],
  );
  const matchedCourse = useMemo(
    () => courses.find((c) => c.id === matchedExam?.courseId),
    [courses, matchedExam],
  );
  const requiresRosterVerification = Boolean(
    matchedExam?.requiresRosterVerification ||
      (matchedExam?.rosterEntries && matchedExam.rosterEntries.length > 0),
  );

  const typoWarning = useMemo(() => {
    const lower = studentEmail.toLowerCase();
    return COMMON_EMAIL_TYPOS.find((bad) => lower.includes(bad)) ?? null;
  }, [studentEmail]);

  const applyDomainChip = (domain: string) => {
    const localPart = studentEmail.split('@')[0]?.trim() || studentCode.trim().toLowerCase() || 'sinhvien';
    setStudentEmail(`${localPart}${domain}`);
  };

  const isDefaultDemoEmail = (email: string) => {
    const lower = email.trim().toLowerCase();
    return (
      !lower ||
      lower === 'sinhvien.demo@vneconomics.com' ||
      lower === 'tranthanhtung37@gmail.com'
    );
  };

  const buildDemoProfile = (targetPin?: string) => {
    const activePin = (targetPin ?? pin).trim() || '101202';
    const targetExam = exams.find((e) => e.roomPin === activePin);
    const usedCodes = new Set(
      targetExam
        ? attempts
            .filter((a) => a.examId === targetExam.id)
            .map((a) => a.studentCode.toUpperCase())
        : [],
    );

    let demoCode = '';
    for (let i = 0; i < 20; i += 1) {
      const rand = Math.floor(100000 + Math.random() * 900000);
      const candidate = `DEMO${rand}`;
      if (!usedCodes.has(candidate)) {
        demoCode = candidate;
        break;
      }
    }
    if (!demoCode) {
      demoCode = `DEMO${Date.now().toString().slice(-6)}`;
    }

    const suffix = demoCode.slice(-4);
    const chosenClass =
      !className.trim() || className === 'K48-KT01' || className === 'K48-DEMO'
        ? 'K48-DEMO'
        : className.trim();
    const chosenName =
      !studentName.trim() ||
      studentName === 'Trần Thanh Tùng' ||
      studentName.startsWith('Sinh viên ') ||
      studentName.startsWith('Demo Student') ||
      studentName.startsWith('体验学生')
        ? tx({
            vi: `Sinh viên Trải nghiệm #${suffix}`,
            en: `Demo Student #${suffix}`,
            zh: `体验学生 #${suffix}`,
          })
        : studentName.trim();
    const chosenEmail = isDefaultDemoEmail(studentEmail)
      ? 'sinhvien.demo@vneconomics.com'
      : studentEmail.trim();

    return {
      activePin,
      demoCode,
      chosenClass,
      chosenName,
      chosenEmail,
    };
  };

  const fillDemoStudent = (targetPin?: string, forceFreshCode = true) => {
    const profile = buildDemoProfile(targetPin);
    if (targetPin || !pin.trim()) {
      setPin(profile.activePin);
    }
    const currentCode = studentCode.trim().toUpperCase();
    if (
      forceFreshCode ||
      !currentCode ||
      currentCode.startsWith('DEMO') ||
      currentCode.startsWith('31221028')
    ) {
      setStudentCode(profile.demoCode);
      setStudentName(profile.chosenName);
    }
    setClassName(profile.chosenClass);
    setStudentEmail(profile.chosenEmail);
    setError('');
  };

  const selectDemoRoomPin = (roomPin: string) => {
    setPin(roomPin);
    fillDemoStudent(roomPin, true);
  };

  const startQuickDemoStudent = async (targetPin = '101202') => {
    const profile = buildDemoProfile(targetPin);
    setPin(profile.activePin);
    setStudentCode(profile.demoCode);
    setClassName(profile.chosenClass);
    setStudentName(profile.chosenName);
    setStudentEmail(profile.chosenEmail);
    setError('');
    setLoading(true);

    const res = await startOrResumeAttempt({
      pin: profile.activePin,
      studentCode: profile.demoCode,
      studentName: profile.chosenName,
      className: profile.chosenClass,
      studentEmail: profile.chosenEmail,
    });
    setLoading(false);

    if (!res.ok || !res.attemptId || !res.examId) {
      setError(
        res.error ??
          tx({
            vi: 'Không thể khởi tạo phiên thi thử Demo.',
            en: 'Unable to initialize Demo exam session.',
            zh: '无法初始化演示考试会话。',
          }),
      );
      return;
    }

    if (res.alreadySubmitted) {
      navigate(`/exam/${res.examId}/result?attempt=${res.attemptId}`);
      return;
    }

    navigate(`/exam/${res.examId}/lobby?attempt=${res.attemptId}`);
  };

  const handleOpenExternalBrowser = () => {
    const url = window.location.href;
    if (/Android/i.test(navigator.userAgent)) {
      const noProto = url.replace(/^https?:\/\//, '');
      window.location.href = `intent://${noProto}#Intent;scheme=https;package=com.android.chrome;end`;
    } else {
      navigator.clipboard?.writeText(url).catch(() => {});
      alert(
        tx({
          vi: 'Đã sao chép đường dẫn! Vui lòng mở Safari / Chrome và dán liên kết để thi an toàn.',
          en: 'Link copied! Please open Safari / Chrome and paste the URL to take the exam safely.',
          zh: '链接已复制！请打开 Safari / Chrome 并粘贴链接以安全参加考试。',
        }),
      );
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    setLocationDenied(false);

    if (!/^\d{6}$/.test(pin.trim())) {
      setError(
        tx({
          vi: 'Vui lòng nhập đúng Mã phòng thi 6 chữ số.',
          en: 'Please enter a valid 6-digit Room Code.',
          zh: '请输入正确的 6 位数字考场码。',
        }),
      );
      return;
    }
    if (studentCode.trim().length < 4) {
      setError(
        tx({
          vi: 'Vui lòng nhập Mã số sinh viên (MSSV) hợp lệ.',
          en: 'Please enter a valid Student ID.',
          zh: '请输入有效的学号。',
        }),
      );
      return;
    }
    if (requiresRosterVerification) {
      if (!lastName.trim() || !firstName.trim()) {
        setError(
          tx({
            vi: 'Vui lòng điền đầy đủ Họ đệm và Tên theo danh sách ca thi.',
            en: 'Please enter both your Last/Middle Name and First Name matching the exam roster.',
            zh: '请填写与考场名单一致的姓氏和名字。',
          }),
        );
        return;
      }
      if (!gender.trim() || !dob.trim()) {
        setError(
          tx({
            vi: 'Vui lòng điền đầy đủ Giới tính và Ngày sinh (DD-MM-YYYY).',
            en: 'Please enter your Gender and Date of Birth (DD-MM-YYYY).',
            zh: '请填写性别与出生日期 (DD-MM-YYYY)。',
          }),
        );
        return;
      }
    } else if (studentName.trim().length < 2 || className.trim().length < 2) {
      setError(
        tx({
          vi: 'Vui lòng điền đầy đủ Họ tên và Lớp học phần.',
          en: 'Please enter your Full Name and Class/Section.',
          zh: '请填写完整的姓名和班级名称。',
        }),
      );
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(studentEmail.trim())) {
      setError(
        tx({
          vi: 'Địa chỉ Email nhận kết quả chưa đúng định dạng.',
          en: 'The result email address format is invalid.',
          zh: '接收成绩的电子邮箱格式不正确。',
        }),
      );
      return;
    }

    const effectiveFullName = requiresRosterVerification
      ? `${lastName.trim()} ${firstName.trim()}`
      : studentName.trim();

    setLoading(true);
    const loc = await requestStudentLocation(tx);
    if (!loc.ok) {
      setLoading(false);
      setError(loc.error);
      setLocationDenied(true);
      return;
    }

    const res = await startOrResumeAttempt({
      pin,
      examId: selectedExamId || undefined,
      studentCode,
      studentName: effectiveFullName,
      lastName: requiresRosterVerification ? lastName : undefined,
      firstName: requiresRosterVerification ? firstName : undefined,
      gender: requiresRosterVerification ? gender : undefined,
      dob: requiresRosterVerification ? dob : undefined,
      className: className.trim() || (requiresRosterVerification ? 'K48' : ''),
      studentEmail,
      deviceLabel: getDeviceLabel(tx),
      locationLat: loc.lat,
      locationLng: loc.lng,
      locationAccuracy: loc.accuracy,
    });
    setLoading(false);

    if (res.needsExamChoice && res.matches && res.matches.length > 1) {
      setPinMatches(res.matches);
      setError(
        tx({
          vi: 'Mã PIN này có nhiều bài thi. Hãy chọn đúng học phần & bài kiểm tra bên dưới rồi bấm vào thi.',
          en: 'This PIN matches multiple exams. Please select the correct course & exam below, then continue.',
          zh: '此 PIN 码对应多个考试，请在下方选择正确的课程与考试后继续。',
        }),
      );
      return;
    }

    if (!res.ok || !res.attemptId || !res.examId) {
      setError(
        res.error ??
          tx({
            vi: 'Không thể vào phòng thi.',
            en: 'Unable to enter the exam room.',
            zh: '无法进入考场。',
          }),
      );
      return;
    }

    if (res.alreadySubmitted) {
      navigate(`/exam/${res.examId}/result?attempt=${res.attemptId}`);
      return;
    }

    navigate(`/exam/${res.examId}/lobby?attempt=${res.attemptId}`);
  };

  return (
    <div className="min-h-[100dvh] vne-home-canvas flex flex-col">
      {/* Top Header spanning full viewport width — clean & focused */}
      <header className="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-3 sm:px-6 lg:px-8 pt-[max(0.875rem,env(safe-area-inset-top))] sm:pt-[max(0.875rem,env(safe-area-inset-top))] pb-3">
        <div className="w-full flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 sm:gap-4">
          <div className="flex flex-col items-start gap-2 min-w-0">
            <div className="flex items-center justify-between gap-2.5 sm:gap-3 w-full sm:w-auto min-w-0">
              <div className="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <div className="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center p-1 shadow-soft shrink-0 overflow-hidden">
                  <img src="/logo.png" alt="VNEconomics Logo" className="w-full h-full object-contain" />
                </div>
                <div className="min-w-0">
                  <p className="text-sm font-extrabold tracking-tight text-ink-900 leading-none truncate">
                    VNEconomics Testing
                  </p>
                  <p className="text-[11px] font-medium text-ink-500 mt-1 truncate">
                    {tx({
                      vi: 'Khảo thí Trực tuyến Mobile-First',
                      en: 'Mobile-First Online Assessment',
                      zh: '移动优先在线考试系统',
                    })}
                  </p>
                </div>
              </div>
              <div className="sm:hidden shrink-0">
                <LanguageSwitcher variant="compact" />
              </div>
            </div>
            <a
              href="https://ko-fi.com/N0X82CP8UB"
              target="_blank"
              rel="noopener noreferrer"
              aria-label={tx({
                vi: 'Mời tôi cà phê trên Ko-fi',
                en: 'Buy Me a Coffee at ko-fi.com',
                zh: '在 Ko-fi 上请我喝杯咖啡',
              })}
              title={tx({
                vi: 'Ủng hộ dự án qua Ko-fi',
                en: 'Support this project on Ko-fi',
                zh: '通过 Ko-fi 支持本项目',
              })}
              className="inline-flex items-center gap-1.5 h-7 px-2.5 rounded-lg bg-[#29ABE0] hover:bg-[#1e96c8] active:scale-[0.98] text-white text-[11px] font-bold shadow-xs transition whitespace-nowrap"
            >
              <Coffee className="w-3.5 h-3.5 shrink-0" />
              <span>
                {tx({
                  vi: 'Mời tôi cà phê',
                  en: 'Buy Me a Coffee',
                  zh: '请我喝杯咖啡',
                })}
              </span>
            </a>
          </div>

          <nav className="grid grid-cols-3 sm:flex items-center gap-1.5 sm:gap-2 w-full sm:w-auto sm:justify-end shrink-0">
            <div className="hidden sm:block mr-1">
              <LanguageSwitcher variant="light" dataTour="home-lang-switcher" />
            </div>
            <button
              type="button"
              data-tour="home-btn-tour"
              onClick={startHomeTour}
              title={tx({
                vi: 'Hướng dẫn nhanh các nút trên Trang chủ',
                en: 'Quick interactive tour of Home page buttons',
                zh: '首页按钮快速交互导览',
              })}
              className="text-[11px] sm:text-xs font-semibold px-2.5 sm:px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-ink-700 hover:text-ink-900 flex items-center justify-center gap-1.5 transition active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 whitespace-nowrap"
            >
              <Compass className="w-3.5 h-3.5 text-brand-600 shrink-0" />
              <span>{t('nav.tour')}</span>
            </button>
            <Link
              to="/huong-dan"
              data-tour="home-btn-guide"
              className="text-[11px] sm:text-xs font-semibold px-2.5 sm:px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 hover:text-ink-900 flex items-center justify-center gap-1.5 transition active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 whitespace-nowrap"
            >
              <BookOpen className="w-3.5 h-3.5 text-brand-600 shrink-0" />
              <span className="hidden sm:inline">
                {tx({ vi: 'Hướng dẫn GV', en: 'Instructor Guide', zh: '教师指南' })}
              </span>
              <span className="sm:hidden truncate">{t('nav.guide')}</span>
            </Link>
            <Link
              to="/admin"
              data-tour="home-btn-admin"
              className="text-[11px] sm:text-xs font-bold px-2.5 sm:px-4 py-2 rounded-xl bg-support-600 hover:bg-support-700 text-white flex items-center justify-center gap-1.5 transition shadow-sm active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-support-500 whitespace-nowrap"
            >
              <Lock className="w-3.5 h-3.5 shrink-0" />
              <span className="truncate">{t('nav.instructorPortal')}</span>
            </Link>
          </nav>
        </div>
      </header>

      <main className="flex-1 w-full px-3 sm:px-6 lg:px-8 pt-4 sm:pt-5 pb-8 space-y-5">
        {/* Compact Academic Hero Strip */}
        <section className="vne-hero-mesh rounded-2xl border border-slate-200/90 px-4 sm:px-6 py-4 sm:py-5 shadow-soft flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
          <div className="space-y-1.5 max-w-3xl">
            <h1 className="text-xl sm:text-2xl lg:text-[1.7rem] font-extrabold tracking-tight text-ink-900 leading-tight [text-wrap:balance]">
              {tx({
                vi: 'Khảo thí trực tuyến & tương tác lớp học trên một nền tảng',
                en: 'Online assessment and interactive classroom tools in one workspace',
                zh: '集在线考试与课堂互动于一体的一站式教学平台',
              })}
            </h1>
            <p className="text-xs sm:text-sm text-ink-600 leading-relaxed max-w-2xl [text-wrap:pretty]">
              {tx({
                vi: 'Vào phòng thi nhanh không cần tài khoản, chống gian lận 8 lớp, điểm danh QR và bộ công cụ hoạt náo trực tiếp cho giảng đường.',
                en: 'Join exams without creating an account, protected by 8 anti-cheat layers, GPS QR check-in, and live classroom tools.',
                zh: '学生免注册快速进考场，搭载 8 层防作弊、扫码定位签到与实时课堂互动工具。',
              })}
            </p>
          </div>
          <div className="flex flex-wrap items-center gap-2 shrink-0 tabular-nums">
            <span className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200/90 bg-white/90 text-[11px] font-semibold text-ink-800 shadow-soft whitespace-nowrap">
              <ShieldCheck className="w-3.5 h-3.5 text-brand-600 shrink-0" />
              {tx({ vi: '8 lớp chống gian lận', en: '8 anti-cheat layers', zh: '8 层防作弊保护' })}
            </span>
            <span className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200/90 bg-white/90 text-[11px] font-semibold text-ink-800 shadow-soft whitespace-nowrap">
              <Smartphone className="w-3.5 h-3.5 text-support-600 shrink-0" />
              {tx({ vi: '0 bước đăng ký SV', en: '0-step student entry', zh: '学生免注册即考' })}
            </span>
            <span className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200/90 bg-white/90 text-[11px] font-semibold text-ink-800 shadow-soft whitespace-nowrap">
              <Globe className="w-3.5 h-3.5 text-indigo-600 shrink-0" />
              VI • EN • ZH
            </span>
          </div>
        </section>

        {/* Main 2-Column Workspace */}
        <div className="w-full grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-start">
          <div className="lg:col-span-5 order-1 space-y-4">

          {/* Zalo/Messenger In-App Browser Guard */}
          {isInAppWebView && !bypassWebViewNotice && (
            <div className="bg-rose-50 border-2 border-rose-300 rounded-2xl p-4 space-y-3 shadow-sm">
              <div className="flex items-start gap-2.5">
                <AlertTriangle className="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
                <div>
                  <h2 className="text-sm font-bold text-rose-900">
                    {tx({
                      vi: 'Đang mở trong trình duyệt Zalo / Messenger',
                      en: 'Opened inside Zalo / Messenger in-app browser',
                      zh: '正在 Zalo / Messenger 内置浏览器中打开',
                    })}
                  </h2>
                  <p className="text-xs text-rose-800 mt-1 leading-relaxed">
                    {tx({
                      vi: 'Trình duyệt nội bộ dễ bị tin nhắn bay tới làm văng bài và mất focus oan. Hãy mở bằng Chrome hoặc Safari trước khi làm bài.',
                      en: 'In-app browsers can lose exam focus when incoming notifications arrive. Please open in Chrome or Safari before starting your exam.',
                      zh: '内置浏览器容易因弹窗消息导致考试失焦或中断。请先在 Chrome 或 Safari 中打开再开始作答。',
                    })}
                  </p>
                </div>
              </div>
              <div className="flex flex-col gap-2">
                <button
                  type="button"
                  onClick={handleOpenExternalBrowser}
                  className="w-full py-2.5 px-4 rounded-xl bg-rose-600 text-white text-xs font-bold flex items-center justify-center gap-1.5"
                >
                  <ExternalLink className="w-4 h-4" />
                  {tx({
                    vi: 'Mở sang Chrome / Safari để thi an toàn',
                    en: 'Open in Chrome / Safari for safe testing',
                    zh: '在 Chrome / Safari 中打开以安全考试',
                  })}
                </button>
                <button
                  type="button"
                  onClick={() => setBypassWebViewNotice(true)}
                  className="text-[11px] text-rose-700 underline text-center"
                >
                  {tx({
                    vi: 'Tôi chỉ đang xem thử trên trình duyệt này',
                    en: 'I am only previewing in this browser',
                    zh: '我仅在此浏览器中预览',
                  })}
                </button>
              </div>
            </div>
          )}

          {/* Main Student Entry Card (No Account Needed) */}
          <div
            data-tour="home-exam-card"
            className="bg-white rounded-2xl shadow-card border border-slate-200 border-t-4 border-t-brand-600 p-5 sm:p-6"
          >
            <div className="flex items-start justify-between mb-4 gap-3">
              <div>
                <span className="inline-flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-support-700 bg-support-50 border border-support-100 px-2.5 py-0.5 rounded-md">
                  <Smartphone className="w-3 h-3" />{' '}
                  {tx({
                    vi: 'Không cần tạo tài khoản',
                    en: 'No account required',
                    zh: '无需注册账号',
                  })}
                </span>
                <h2 className="text-xl font-extrabold tracking-tight text-ink-900 mt-2">
                  {tx({
                    vi: 'Vào phòng kiểm tra',
                    en: 'Enter Exam Room',
                    zh: '进入考场',
                  })}
                </h2>
              </div>
              <div className="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                <ShieldCheck className="w-5 h-5" />
              </div>
            </div>

            <form onSubmit={handleSubmit} className="space-y-3.5">
              {/* Room PIN */}
              <div>
                <label className="block text-xs font-semibold text-ink-700 mb-1">
                  {tx({
                    vi: 'Mã phòng thi (6 số)',
                    en: 'Exam Room Code (6 digits)',
                    zh: '考场码（6 位数字）',
                  })}
                </label>
                <input
                  type="text"
                  inputMode="numeric"
                  maxLength={6}
                  value={pin}
                  onChange={(e) => {
                    setPin(e.target.value.replace(/\D/g, ''));
                    setPinMatches([]);
                    setSelectedExamId('');
                  }}
                  placeholder={tx({ vi: 'Ví dụ: 101202', en: 'e.g. 101202', zh: '例如：101202' })}
                  className="w-full h-12 px-3.5 rounded-xl border border-slate-300 font-mono text-lg font-bold tracking-[0.2em] text-ink-900 placeholder:text-slate-300 placeholder:font-normal focus:outline-none focus:ring-2 focus:ring-brand-500"
                />
                {/* Quick Demo PIN pills (only visible when Sandbox Demo mode is expanded) */}
                {(showDemoSandbox || studentCode.trim().toUpperCase().startsWith('DEMO')) && (
                  <div className="flex flex-wrap items-center gap-1.5 mt-2">
                    <span className="text-[11px] text-ink-500">
                      {tx({
                        vi: 'Phòng thi mở mẫu:',
                        en: 'Sample open rooms:',
                        zh: '演示考场：',
                      })}
                    </span>
                    {exams
                      .filter((ex) => ex.status === 'OPEN' || ex.status === 'WAITING')
                      .map((ex) => (
                        <button
                          key={ex.id}
                          type="button"
                          onClick={() => selectDemoRoomPin(ex.roomPin)}
                          className={`text-[11px] font-mono font-semibold px-2 py-0.5 rounded-md border transition ${
                            pin === ex.roomPin
                              ? 'bg-brand-600 text-white border-brand-600'
                              : 'bg-slate-50 text-brand-700 border-slate-200 hover:border-brand-300'
                          }`}
                        >
                          {ex.roomPin}
                          {ex.status === 'WAITING'
                            ? tx({ vi: ' (Phòng chờ)', en: ' (Waiting Room)', zh: '（候考室）' })
                            : ''}
                        </button>
                      ))}
                  </div>
                )}
                {pinMatches.length > 1 && (
                  <div className="mt-2 p-2.5 rounded-xl bg-amber-50 border border-amber-200 space-y-1.5">
                    <div className="text-[11px] font-bold text-amber-900">
                      {tx({
                        vi: `Chọn đúng Học phần & Bài kiểm tra cho mã PIN ${pin}:`,
                        en: `Select the correct Course & Exam for PIN ${pin}:`,
                        zh: `请为 PIN 码 ${pin} 选择正确的课程与考试：`,
                      })}
                    </div>
                    <div className="space-y-1">
                      {pinMatches.map((m) => (
                        <button
                          key={m.examId}
                          type="button"
                          onClick={() => {
                            setSelectedExamId(m.examId);
                            setError('');
                          }}
                          className={`w-full text-left px-2.5 py-2 rounded-lg border text-xs transition ${
                            selectedExamId === m.examId
                              ? 'bg-brand-600 text-white border-brand-600 font-bold'
                              : 'bg-white text-ink-800 border-amber-200 hover:border-brand-400'
                          }`}
                        >
                          <div className="font-bold">
                            {m.courseCode ? `${m.courseCode} — ${m.courseName}` : m.courseId}
                          </div>
                          <div className="text-[11px] opacity-90">
                            {m.examTitle} ({m.durationMinutes} {t('common.minutes')} •{' '}
                            {m.status === 'WAITING'
                              ? tx({ vi: 'Đang mở Phòng chờ', en: 'Waiting Room Open', zh: '候考室已开放' })
                              : m.status === 'OPEN'
                                ? tx({ vi: 'Đang mở thi', en: 'Exam Open', zh: '正在考试' })
                                : m.status}
                            )
                          </div>
                        </button>
                      ))}
                    </div>
                  </div>
                )}
                {matchedExam && pinMatches.length <= 1 && (
                  <div className="mt-2 px-3 py-2 rounded-xl bg-brand-50 border border-brand-200 text-xs text-brand-900">
                    <span className="font-bold">{matchedCourse?.code}:</span> {matchedExam.title} ({matchedExam.durationMinutes} {t('common.minutes')})
                  </div>
                )}
              </div>

              {/* MSSV + Class */}
              <div className="space-y-1.5">
                {(showDemoSandbox || studentCode.trim().toUpperCase().startsWith('DEMO')) && (
                  <div className="flex items-center justify-end">
                    <button
                      type="button"
                      onClick={() => fillDemoStudent(undefined, true)}
                      className="inline-flex items-center gap-1 text-[11px] font-semibold text-brand-700 hover:text-brand-800 hover:underline"
                    >
                      <RefreshCw className="w-3 h-3" />
                      {tx({
                        vi: 'Cấp MSSV Demo mới ngẫu nhiên',
                        en: 'Generate random Demo Student ID',
                        zh: '随机生成演示学号',
                      })}
                    </button>
                  </div>
                )}
                <div className="grid grid-cols-2 gap-2.5 sm:gap-3">
                  <div className="min-w-0">
                    <label className="block text-xs font-semibold text-ink-700 mb-1">
                      {tx({ vi: 'Mã số SV (MSSV)', en: 'Student ID', zh: '学号' })}
                    </label>
                    <input
                      type="text"
                      value={studentCode}
                      onChange={(e) => setStudentCode(e.target.value)}
                      placeholder="3122102..."
                      className="w-full min-w-0 h-11 px-3 rounded-xl border border-slate-300 font-mono text-sm font-semibold text-ink-900 placeholder:text-slate-300 placeholder:font-normal focus:outline-none focus:ring-2 focus:ring-brand-500"
                    />
                  </div>
                  <div className="min-w-0">
                    <label className="block text-xs font-semibold text-ink-700 mb-1">
                      {requiresRosterVerification
                        ? tx({ vi: 'Lớp học phần (tùy chọn)', en: 'Class / Section (optional)', zh: '班级（选填）' })
                        : tx({ vi: 'Lớp học phần', en: 'Class / Section', zh: '班级' })}
                    </label>
                    <input
                      type="text"
                      value={className}
                      onChange={(e) => setClassName(e.target.value)}
                      placeholder="K48-KT01"
                      className="w-full min-w-0 h-11 px-3 rounded-xl border border-slate-300 text-sm text-ink-900 placeholder:text-slate-300 placeholder:font-normal focus:outline-none focus:ring-2 focus:ring-brand-500"
                    />
                  </div>
                </div>
              </div>

              {requiresRosterVerification ? (
                <div className="p-3.5 rounded-xl bg-brand-50/70 border border-brand-200 space-y-3">
                  <div className="text-[11px] font-bold text-brand-800 flex items-center gap-1.5">
                    <ShieldCheck className="w-4 h-4 text-brand-600 shrink-0" />
                    {tx({
                      vi: 'Ca thi yêu cầu xác thực đúng thông tin theo danh sách sinh viên',
                      en: 'This exam requires verification against the student roster',
                      zh: '本场考试需核验学生名单信息',
                    })}
                  </div>
                  <div className="grid grid-cols-2 gap-2.5">
                    <div className="min-w-0">
                      <label className="block text-xs font-semibold text-ink-700 mb-1">
                        {tx({ vi: 'Họ đệm', en: 'Last / Middle Name', zh: '姓氏' })}
                      </label>
                      <input
                        type="text"
                        value={lastName}
                        onChange={(e) => setLastName(e.target.value)}
                        placeholder={tx({ vi: 'Đặng Quốc', en: 'Nguyen Van', zh: '张' })}
                        className="w-full min-w-0 h-11 px-3 rounded-xl border border-slate-300 bg-white text-sm text-ink-900 placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-500"
                      />
                    </div>
                    <div className="min-w-0">
                      <label className="block text-xs font-semibold text-ink-700 mb-1">
                        {tx({ vi: 'Tên', en: 'First Name', zh: '名字' })}
                      </label>
                      <input
                        type="text"
                        value={firstName}
                        onChange={(e) => setFirstName(e.target.value)}
                        placeholder={tx({ vi: 'An', en: 'An', zh: '明' })}
                        className="w-full min-w-0 h-11 px-3 rounded-xl border border-slate-300 bg-white text-sm text-ink-900 placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-500"
                      />
                    </div>
                  </div>
                  <div className="grid grid-cols-2 gap-2.5">
                    <div className="min-w-0">
                      <label className="block text-xs font-semibold text-ink-700 mb-1">
                        {tx({ vi: 'Giới tính', en: 'Gender', zh: '性别' })}
                      </label>
                      <select
                        value={gender}
                        onChange={(e) => setGender(e.target.value)}
                        className="w-full min-w-0 h-11 px-3 rounded-xl border border-slate-300 bg-white text-sm text-ink-900 focus:outline-none focus:ring-2 focus:ring-brand-500"
                      >
                        <option value="Nam">{tx({ vi: 'Nam', en: 'Male', zh: '男' })}</option>
                        <option value="Nữ">{tx({ vi: 'Nữ', en: 'Female', zh: '女' })}</option>
                        <option value="Khác">{tx({ vi: 'Khác', en: 'Other', zh: '其他' })}</option>
                      </select>
                    </div>
                    <div className="min-w-0">
                      <label className="block text-xs font-semibold text-ink-700 mb-1">
                        {tx({ vi: 'Ngày sinh (DD-MM-YYYY)', en: 'Date of Birth (DD-MM-YYYY)', zh: '出生日期 (DD-MM-YYYY)' })}
                      </label>
                      <input
                        type="text"
                        inputMode="numeric"
                        maxLength={10}
                        value={dob}
                        onChange={(e) => {
                          const raw = e.target.value;
                          if (raw.length < dob.length) {
                            setDob(raw);
                            return;
                          }
                          const digits = raw.replace(/\D/g, '').slice(0, 8);
                          if (digits.length <= 2) setDob(digits);
                          else if (digits.length <= 4) setDob(`${digits.slice(0, 2)}-${digits.slice(2)}`);
                          else setDob(`${digits.slice(0, 2)}-${digits.slice(2, 4)}-${digits.slice(4)}`);
                        }}
                        placeholder="08-02-2005"
                        className="w-full min-w-0 h-11 px-3 rounded-xl border border-slate-300 bg-white font-mono text-sm text-ink-900 placeholder:text-slate-300 placeholder:font-sans focus:outline-none focus:ring-2 focus:ring-brand-500"
                      />
                    </div>
                  </div>
                </div>
              ) : (
                <div>
                  <label className="block text-xs font-semibold text-ink-700 mb-1">
                    {tx({ vi: 'Họ và tên sinh viên', en: 'Student Full Name', zh: '学生姓名' })}
                  </label>
                  <input
                    type="text"
                    value={studentName}
                    onChange={(e) => setStudentName(e.target.value)}
                    placeholder={tx({ vi: 'Nguyễn Văn An', en: 'Alex Nguyen', zh: '张明' })}
                    className="w-full h-11 px-3 rounded-xl border border-slate-300 text-sm text-ink-900 placeholder:text-slate-300 placeholder:font-normal focus:outline-none focus:ring-2 focus:ring-brand-500"
                  />
                </div>
              )}

              {/* Email + 1-Tap Domain Chips */}
              <div>
                <label className="block text-xs font-semibold text-ink-700 mb-1 flex items-center gap-1.5">
                  <Mail className="w-3.5 h-3.5 text-brand-600" />
                  {tx({
                    vi: 'Email nhận kết quả bài thi',
                    en: 'Email to receive exam results',
                    zh: '接收考试成绩的邮箱',
                  })}
                </label>
                <input
                  type="email"
                  inputMode="email"
                  value={studentEmail}
                  onChange={(e) => setStudentEmail(e.target.value)}
                  placeholder="student@gmail.com"
                  className="w-full h-11 px-3 rounded-xl border border-slate-300 text-sm text-ink-900 placeholder:text-slate-300 placeholder:font-normal focus:outline-none focus:ring-2 focus:ring-brand-500"
                />
                <div className="flex flex-wrap gap-1.5 mt-2">
                  {DOMAIN_CHIPS.map((dom) => (
                    <button
                      key={dom}
                      type="button"
                      onClick={() => applyDomainChip(dom)}
                      className="text-[11px] font-medium px-2.5 py-1 rounded-full bg-slate-100 hover:bg-brand-50 hover:text-brand-700 text-ink-700 border border-slate-200 transition"
                    >
                      {dom}
                    </button>
                  ))}
                </div>
                {typoWarning && (
                  <p className="text-[11px] text-amber-700 font-semibold mt-1.5">
                    {tx({
                      vi: `Cảnh báo: Địa chỉ có chứa "${typoWarning}" — có thể bạn gõ nhầm "@gmail.com" hoặc "@yahoo.com"?`,
                      en: `Warning: Address contains "${typoWarning}" — did you mean "@gmail.com" or "@yahoo.com"?`,
                      zh: `提示：邮箱地址包含 "${typoWarning}" — 您是否误输了 "@gmail.com" 或 "@yahoo.com"？`,
                    })}
                  </p>
                )}
                {studentEmail.trim().toLowerCase() === 'sinhvien.demo@vneconomics.com' && (
                  <p className="text-[11px] text-ink-500 mt-1.5">
                    {tx({
                      vi: 'Mẹo: Có thể thay bằng Email thật của bạn để nhận thử biên nhận bảng điểm tự động sau khi nộp bài.',
                      en: 'Tip: Replace with your real email to test receiving the automatic score receipt after submission.',
                      zh: '提示：可更换为您的真实邮箱，在交卷后测试接收自动成绩回执。',
                    })}
                  </p>
                )}
              </div>

              {error && (
                <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700 space-y-2">
                  <div className="flex items-start gap-2">
                    <AlertTriangle className="w-4 h-4 shrink-0 mt-0.5" />
                    <span>{error}</span>
                  </div>
                  {locationDenied && (
                    <div className="rounded-lg bg-white border border-rose-200 p-2.5 text-[11px] text-ink-800 font-normal space-y-1.5">
                      <p className="font-bold text-rose-800">
                        {tx({
                          vi: `Hướng dẫn mở nhanh Vị trí (${isIOSDevice ? 'iPhone / iPad Safari' : 'Android / Chrome'}):`,
                          en: `Quick guide to enable Location (${isIOSDevice ? 'iPhone / iPad Safari' : 'Android / Chrome'}):`,
                          zh: `快速开启定位权限指南（${isIOSDevice ? 'iPhone / iPad Safari' : 'Android / Chrome'}）：`,
                        })}
                      </p>
                      {isIOSDevice ? (
                        <ol className="list-decimal list-inside space-y-1 leading-relaxed">
                          <li>
                            {tx({
                              vi: 'Bấm vào chữ AA (hoặc biểu tượng ổ khóa / mảnh ghép) ngay cạnh thanh địa chỉ Safari → chọn Cài đặt trang web (Website Settings) → Vị trí chọn Cho phép (Allow).',
                              en: 'Tap AA (or the lock/puzzle icon) next to the Safari address bar → Website Settings → Location → Allow.',
                              zh: '点击 Safari 地址栏旁的 AA（或锁/拼图图标）→ 网站设置 → 位置 → 允许。',
                            })}
                          </li>
                          <li>
                            {tx({
                              vi: 'Hoặc mở Cài đặt iPhone → Quyền riêng tư & Bảo mật → Dịch vụ định vị → Trang web Safari chọn Khi dùng ứng dụng.',
                              en: 'Or open iPhone Settings → Privacy & Security → Location Services → Safari Websites → While Using the App.',
                              zh: '或打开 iPhone 设置 → 隐私与安全性 → 定位服务 → Safari 网站 → 使用 App 期间。',
                            })}
                          </li>
                        </ol>
                      ) : (
                        <ol className="list-decimal list-inside space-y-1 leading-relaxed">
                          <li>
                            {tx({
                              vi: 'Bấm vào biểu tượng Ổ khóa / Cài đặt ngay bên trái thanh địa chỉ trình duyệt.',
                              en: 'Click the Lock / Site Settings icon on the left side of the browser address bar.',
                              zh: '点击浏览器地址栏左侧的锁形/设置图标。',
                            })}
                          </li>
                          <li>
                            {tx({
                              vi: 'Bật công tắc Vị trí (Location) sang Cho phép, sau đó bấm nút kiểm tra lại bên dưới.',
                              en: 'Turn Location to Allow, then click Retry Location below.',
                              zh: '将“位置 (Location)”开关设为允许，然后点击下方的重新检测按钮。',
                            })}
                          </li>
                        </ol>
                      )}
                      <button
                        type="button"
                        onClick={async () => {
                          const retry = await requestStudentLocation(tx);
                          if (retry.ok) {
                            setLocationDenied(false);
                            setError('');
                          } else {
                            setError(retry.error);
                          }
                        }}
                        className="mt-1 px-3 py-1.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-bold text-[11px] inline-flex items-center gap-1"
                      >
                        <RefreshCw className="w-3 h-3" />{' '}
                        {tx({
                          vi: 'Thử kiểm tra lại Vị trí',
                          en: 'Retry Location Check',
                          zh: '重新检测定位',
                        })}
                      </button>
                    </div>
                  )}
                </div>
              )}

              <div className="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-ink-600 flex items-center gap-2">
                <MapPin className="w-3.5 h-3.5 text-brand-600 shrink-0" />
                <span>
                  {tx({
                    vi: 'Bắt buộc mở Vị trí (Location) trên trình duyệt/điện thoại khi vào thi để xác thực phòng thi.',
                    en: 'Location access must be enabled on your browser/phone when entering an exam room for verification.',
                    zh: '进入考场时必须在浏览器或手机上开启定位权限以核验考场。',
                  })}
                </span>
              </div>

              <button
                type="submit"
                disabled={loading}
                className="w-full h-12 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white font-bold text-sm shadow-sm flex items-center justify-center gap-2 transition active:scale-[0.99]"
              >
                {loading
                  ? tx({
                      vi: 'Đang kết nối phòng thi...',
                      en: 'Connecting to exam room...',
                      zh: '正在连接考场...',
                    })
                  : tx({
                      vi: 'Kiểm tra thiết bị & Vào phòng chờ',
                      en: 'Check Device & Enter Waiting Room',
                      zh: '检测设备并进入候考室',
                    })}
                <ArrowRight className="w-4 h-4" />
              </button>
            </form>
          </div>

          <div className="bg-white/80 rounded-xl border border-slate-200 px-4 py-3 text-[11px] text-ink-600 flex items-center gap-2.5">
            <CheckCircle2 className="w-4 h-4 text-support-600 shrink-0" />
            <span>
              {tx({
                vi: 'Điểm số & biên nhận sẽ được gửi tự động về Email bạn cung cấp ngay sau khi hoàn thành (cho phép tự sửa lại email trong 5 phút nếu gõ nhầm).',
                en: 'Your score and receipt will be sent automatically to your email right after submission (you can fix typos within 5 minutes).',
                zh: '交卷后成绩与回执将自动发送至您填写的邮箱（提交后 5 分钟内可自助修改误输邮箱）。',
              })}
            </span>
          </div>
          </div>

          {/* Right Column: Classroom Tools Bento + Collapsible Demo Sandbox */}
          <div className="lg:col-span-7 order-2 space-y-5">
            {/* Classroom Tools Bento Grid */}
            <section className="bg-white rounded-2xl border border-slate-200/90 shadow-soft p-4 sm:p-5 space-y-3.5">
              <div className="flex flex-wrap items-end justify-between gap-2">
                <div>
                  <span className="inline-flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-brand-700 bg-brand-50 px-2.5 py-0.5 rounded-md">
                    <Sparkles className="w-3 h-3" />{' '}
                    {tx({
                      vi: 'Công cụ lớp học',
                      en: 'Classroom Toolkit',
                      zh: '课堂互动工具',
                    })}
                  </span>
                  <h2 className="text-base sm:text-lg font-extrabold tracking-tight text-ink-900 mt-1.5">
                    {tx({
                      vi: 'Công cụ Lớp học Trực tuyến',
                      en: 'Interactive Classroom Tools',
                      zh: '在线课堂互动工具集',
                    })}
                  </h2>
                  <p className="text-xs text-ink-500 mt-0.5">
                    {tx({
                      vi: 'Chọn nhanh ứng dụng điểm danh, trò chơi ôn tập, khảo sát và học liệu số.',
                      en: 'Launch attendance check-in, live quiz games, polls, discussions, and LMS study materials.',
                      zh: '快速打开扫码签到、实时竞赛、投票调研、小组讨论与学习资料中心。',
                    })}
                  </p>
                </div>
              </div>

              <div className="grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-3">
                {CLASSROOM_TOOLS.map(({ to, dataTour, labelKey, description, badgeClass, Icon }) => (
                  <Link
                    key={to}
                    to={to}
                    data-tour={dataTour}
                    className="group bg-slate-50/70 hover:bg-white border border-slate-200/80 hover:border-brand-300 hover:-translate-y-0.5 hover:shadow-card active:scale-[0.98] transition-all duration-200 rounded-xl p-3.5 flex flex-col justify-between gap-2.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500"
                  >
                    <div className="space-y-2">
                      <div className="flex items-center justify-between gap-2">
                        <span className={`w-9 h-9 rounded-lg ${badgeClass} flex items-center justify-center shrink-0`}>
                          <Icon className="w-4 h-4" />
                        </span>
                        <ArrowRight className="w-3.5 h-3.5 text-ink-400 group-hover:text-brand-600 group-hover:translate-x-0.5 transition-all shrink-0" />
                      </div>
                      <div>
                        <h3 className="text-xs sm:text-[13px] font-bold text-ink-900 group-hover:text-brand-700 leading-snug transition-colors">
                          {t(labelKey)}
                        </h3>
                        <p className="text-[11px] text-ink-600 mt-1 leading-relaxed line-clamp-2">
                          {tx(description)}
                        </p>
                      </div>
                    </div>
                  </Link>
                ))}
              </div>
            </section>

            {/* Demo Sandbox (Expanded by Default) */}
            <section className="bg-white rounded-2xl border border-brand-200/80 shadow-soft p-4 sm:p-5 space-y-3">
              <button
                type="button"
                onClick={() => setShowDemoSandbox((prev) => !prev)}
                className="w-full flex items-center justify-between gap-2 text-left rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500"
                aria-expanded={showDemoSandbox}
              >
                <div>
                  <span className="inline-flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-brand-700 bg-brand-50 border border-brand-100 px-2.5 py-0.5 rounded-md">
                    <Sparkles className="w-3 h-3" />{' '}
                    {tx({
                      vi: 'Khu vực Dùng thử Demo',
                      en: 'Interactive Demo Sandbox',
                      zh: '功能演示体验区',
                    })}
                  </span>
                  <h2 className="text-sm sm:text-base font-extrabold tracking-tight text-ink-900 mt-1.5">
                    {tx({
                      vi: 'Dành cho Giảng viên / Khách trải nghiệm thử',
                      en: 'For Instructors & Visitors to Try Out',
                      zh: '供教师与访客体验测试',
                    })}
                  </h2>
                  {!showDemoSandbox && (
                    <p className="text-[11px] text-ink-500 mt-0.5">
                      {tx({
                        vi: 'Sinh viên thi thật không bấm vào mục này. Bấm để mở nếu muốn thi thử hoặc test quản trị.',
                        en: 'Exam-takers should skip this section. Click to expand if you want to try a demo exam or admin mode.',
                        zh: '正式考生请勿点击此项。如需体验模拟考试或管理功能请点击展开。',
                      })}
                    </p>
                  )}
                </div>
                <span className="w-8 h-8 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center shrink-0 text-ink-600 hover:text-brand-700 transition-colors">
                  <ChevronDown
                    className={`w-4 h-4 transition-transform duration-200 ${showDemoSandbox ? 'rotate-180' : ''}`}
                  />
                </span>
              </button>

              {showDemoSandbox && (
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                  {/* Student Demo Card */}
                  <div className="bg-slate-50/70 rounded-xl border border-slate-200/80 p-3.5 flex flex-col justify-between gap-3">
                    <div>
                      <p className="text-xs font-extrabold text-brand-900 flex items-center gap-1.5">
                        <UserCheck className="w-4 h-4 text-brand-600 shrink-0" />
                        {tx({
                          vi: 'Tài khoản Sinh viên Demo',
                          en: 'Demo Student Account',
                          zh: '演示学生账号',
                        })}
                      </p>
                      <p className="text-[11px] text-ink-600 mt-1.5 leading-relaxed">
                        {tx({
                          vi: 'Tự động cấp MSSV DEMOxxxxxx mới tinh không trùng người thi khác để vào thi thử.',
                          en: 'Automatically generates a unique DEMOxxxxxx ID for a quick practice exam.',
                          zh: '自动生成不重复的 DEMOxxxxxx 演示学号以快速进入模拟考试。',
                        })}
                      </p>
                    </div>
                    <div className="flex flex-col gap-1.5">
                      <button
                        type="button"
                        disabled={loading}
                        onClick={() => void startQuickDemoStudent('101202')}
                        className="w-full py-2 px-3 rounded-lg bg-brand-600 hover:bg-brand-700 active:scale-[0.98] disabled:opacity-60 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition"
                      >
                        {loading
                          ? tx({
                              vi: 'Đang tạo phiên thi Demo...',
                              en: 'Creating Demo session...',
                              zh: '正在创建演示考场...',
                            })
                          : tx({
                              vi: 'Thi thử ngay (SV Demo • 101202)',
                              en: 'Try Exam Now (Demo • 101202)',
                              zh: '立即试考（演示学生 • 101202）',
                            })}
                        <ArrowRight className="w-3.5 h-3.5 shrink-0" />
                      </button>
                      <button
                        type="button"
                        onClick={() => fillDemoStudent('101202', true)}
                        className="text-[11px] font-semibold text-brand-700 hover:underline text-center"
                      >
                        {tx({
                          vi: 'Chỉ điền sẵn SV Demo (để tự đổi Email nhận điểm)',
                          en: 'Prefill Demo ID only (to use your own email)',
                          zh: '仅自动填充演示信息（便于更换接收邮箱）',
                        })}
                      </button>
                    </div>
                  </div>

                  {/* Instructor Demo Card */}
                  <div className="bg-slate-50/70 rounded-xl border border-slate-200/80 p-3.5 flex flex-col justify-between gap-3">
                    <div>
                      <p className="text-xs font-extrabold text-ink-900 flex items-center gap-1.5">
                        <ShieldCheck className="w-4 h-4 text-support-600 shrink-0" />
                        {tx({
                          vi: 'Tài khoản Giảng viên Demo',
                          en: 'Demo Instructor Account',
                          zh: '演示教师账号',
                        })}
                      </p>
                      <p className="text-[11px] text-ink-600 mt-1.5 leading-relaxed">
                        {tx({
                          vi: 'Vào ngay Cổng Quản trị (vne2026) để test Tạo đề Ma trận, Ngân hàng câu hỏi, Giám sát Live & Điểm danh QR.',
                          en: 'Open the Instructor Portal (vne2026) to test Matrix Exams, Question Bank, Live Proctoring & QR Attendance.',
                          zh: '进入教师端（vne2026）体验矩阵组卷、题库管理、实时监考与扫码签到。',
                        })}
                      </p>
                    </div>
                    <Link
                      to="/admin?demo=1"
                      className="w-full py-2 px-3 rounded-lg bg-support-600 hover:bg-support-700 active:scale-[0.98] text-white text-xs font-bold flex items-center justify-center gap-1.5 transition"
                    >
                      <Lock className="w-3.5 h-3.5 shrink-0" />
                      {tx({
                        vi: 'Vào Quản trị Giảng viên Demo',
                        en: 'Open Demo Instructor Portal',
                        zh: '进入演示教师管理端',
                      })}
                    </Link>
                  </div>

                  {/* QR Attendance Demo Card */}
                  <div className="bg-slate-50/70 rounded-xl border border-slate-200/80 p-3.5 flex flex-col justify-between gap-3">
                    <div>
                      <p className="text-xs font-extrabold text-emerald-950 flex items-center gap-1.5">
                        <QrCode className="w-4 h-4 text-emerald-600 shrink-0" />
                        {tx({
                          vi: 'Demo Điểm danh QR Lớp học',
                          en: 'Demo QR Class Attendance',
                          zh: '课堂扫码签到演示',
                        })}
                      </p>
                      <p className="text-[11px] text-ink-600 mt-1.5 leading-relaxed">
                        {tx({
                          vi: 'Trải nghiệm quét QR điểm danh thử với danh sách lớp mẫu (PIN 888999 • Pass 2026).',
                          en: 'Try QR attendance check-in with a sample class roster (PIN 888999 • Pass 2026).',
                          zh: '使用示例班级名单体验扫码签到（PIN 888999 • 密码 2026）。',
                        })}
                      </p>
                    </div>
                    <Link
                      to="/attend/888999?demo=1"
                      className="w-full py-2 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] text-white text-xs font-bold flex items-center justify-center gap-1.5 transition"
                    >
                      <QrCode className="w-3.5 h-3.5 shrink-0" />
                      {tx({
                        vi: 'Điểm danh thử (SV Demo • 888999)',
                        en: 'Try Check-in (Demo • 888999)',
                        zh: '体验签到（演示 • 888999）',
                      })}
                    </Link>
                  </div>
                </div>
              )}
            </section>
          </div>
        </div>

        {/* Dedicated Full-Width VNEconomics Ecosystem Band */}
        <section className="bg-white rounded-2xl border border-slate-200/90 shadow-soft p-4 sm:p-5 space-y-3.5">
          <div className="flex flex-wrap items-center justify-between gap-2">
            <div>
              <span className="inline-flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-brand-700 bg-brand-50 px-2.5 py-0.5 rounded-md">
                <Globe className="w-3 h-3" />{' '}
                {tx({
                  vi: 'Hệ sinh thái VNEconomics',
                  en: 'VNEconomics Ecosystem',
                  zh: 'VNEconomics 生态矩阵',
                })}
              </span>
              <h2 className="text-sm sm:text-base font-extrabold tracking-tight text-ink-900 mt-1.5">
                {tx({
                  vi: 'Khám phá các nền tảng học thuật, công cụ số & cộng đồng',
                  en: 'Explore academic platforms, digital tools & community hubs',
                  zh: '探索学术平台、数字工具与学习社区',
                })}
              </h2>
            </div>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3">
            {ECOSYSTEM_SITES.map(({ name, domain, url, description, badgeClass, cardClass, ctaClass, Icon }) => (
              <a
                key={url}
                href={url}
                target="_blank"
                rel="noopener noreferrer"
                className={`group rounded-xl border bg-gradient-to-br ${cardClass} p-3.5 flex flex-col justify-between gap-2.5 transition-all duration-200 shadow-soft hover:-translate-y-0.5 hover:shadow-card focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500`}
              >
                <div className="space-y-2">
                  <div className="flex items-center justify-between gap-2">
                    <span className={`w-8 h-8 rounded-lg ${badgeClass} flex items-center justify-center shrink-0`}>
                      <Icon className="w-4 h-4" />
                    </span>
                    <ExternalLink className="w-3.5 h-3.5 text-ink-400 group-hover:text-ink-700 transition shrink-0" />
                  </div>
                  <div>
                    <h3 className="text-xs font-extrabold text-ink-900 group-hover:underline leading-snug">
                      {typeof name === 'string' ? name : tx(name)}
                    </h3>
                    <p className="text-[11px] text-ink-600 mt-1 leading-relaxed line-clamp-2">
                      {tx(description)}
                    </p>
                  </div>
                </div>
                <div className={`text-[11px] font-bold ${ctaClass} flex items-center justify-between gap-1 pt-1.5 border-t border-slate-200/60`}>
                  <span className="truncate font-mono text-[10px] opacity-85">{domain}</span>
                  <span className="inline-flex items-center gap-0.5 shrink-0">
                    {tx({ vi: 'Mở', en: 'Open', zh: '打开' })}{' '}
                    <ArrowRight className="w-3 h-3 group-hover:translate-x-0.5 transition-transform" />
                  </span>
                </div>
              </a>
            ))}
          </div>
        </section>
      </main>

      <footer className="bg-white/95 border-t border-slate-200/80 px-4 sm:px-6 lg:px-8 py-5 mt-auto">
        <div className="w-full flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div className="space-y-1.5">
            <div className="flex items-center gap-2.5">
              <div className="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center p-1 shadow-2xs shrink-0">
                <img src="/logo.png" alt="VNEconomics Logo" className="w-full h-full object-contain" />
              </div>
              <div>
                <p className="text-xs font-extrabold text-ink-900 leading-none">
                  VNEconomics Testing
                </p>
                <p className="text-[11px] text-ink-500 mt-0.5">
                  {tx({
                    vi: 'Hệ thống Khảo thí & Tương tác Lớp học Trực tuyến',
                    en: 'Online Assessment & Interactive Classroom Platform',
                    zh: '在线考试与互动课堂系统',
                  })}
                </p>
              </div>
            </div>
            <div className="pl-10">
              <Link
                to="/founder"
                className="inline-flex items-center gap-1 text-xs font-bold text-brand-700 hover:text-brand-800 hover:underline transition"
              >
                {tx({
                  vi: 'Giới thiệu Admin & Nhà sáng lập: ThS. Trần Thanh Tùng',
                  en: 'About Admin & Founder: M.Sc. Tran Thanh Tung',
                  zh: '关于管理员与创始人：Tran Thanh Tung 硕士',
                })}
                <ArrowRight className="w-3 h-3" />
              </Link>
            </div>
          </div>

          <div className="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[11px] font-semibold text-ink-500 pl-10 sm:pl-0">
            <Link to="/huong-dan" className="hover:text-ink-900 transition">
              {tx({ vi: 'Hướng dẫn Giảng viên', en: 'Instructor Guide', zh: '教师指南' })}
            </Link>
            <Link to="/tra-cuu" className="hover:text-ink-900 transition">
              {tx({ vi: 'Tra cứu điểm SV', en: 'Student Score Lookup', zh: '学生成绩查询' })}
            </Link>
            <a
              href="https://orcid.org/0009-0003-9206-916X"
              target="_blank"
              rel="noopener noreferrer"
              className="hover:text-ink-900 transition"
            >
              ORCID: 0009-0003-9206-916X
            </a>
          </div>
        </div>
      </footer>
    </div>
  );
};
