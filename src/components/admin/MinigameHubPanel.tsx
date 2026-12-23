import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import {
  BookmarkPlus,
  Download,
  ExternalLink,
  FileSpreadsheet,
  FolderOpen,
  Lock,
  RotateCcw,
  Search,
  Sparkles,
  Trash2,
  Trophy,
  Upload,
  Users,
} from 'lucide-react';
import { InfoHint } from '../common/InfoHint';
import { MINIGAME_REGISTRY } from '../../minigames/registry';
import {
  getLocalizedMinigameBadge,
  getLocalizedMinigameCategoryLabel,
  getLocalizedMinigameDescription,
  getLocalizedMinigameName,
} from '../../minigames/minigameI18n';
import { useTranslation } from '../../i18n';
import {
  buildMinigameStoreFromFixedClass,
  exportMinigameHistoryXlsx,
  parseRosterFromExam,
  parseRosterFromExcelFile,
  parseRosterFromText,
  readMinigameStore,
  savePresetToStore,
  subscribeMinigameSync,
  writeMinigameStore,
} from '../../minigames/rosterStorage';
import {
  MINIGAME_CATEGORIES,
  type MinigameCategory,
  type MinigameStateStore,
} from '../../minigames/types';
import {
  fetchClassPointsSummary,
  listFixedClasses,
} from '../../services/classPointsApi';
import type { FixedClassSummary } from '../../types/classPoints';
import type { Exam } from '../../types/exam';

const CUSTOM_MINIGAME_THUMBS: Record<string, string> = {
  'cho-ruot-kiem-tra-bai': '/assets/minigames/cho-ruot/bg-street.jpg',
  'hai-xoai-cham-muoi': '/assets/minigames/hai-xoai/bg-mango-yard.jpg',
  'rong-ran-len-may': '/assets/minigames/rong-ran/bg-courtyard.jpg',
  'ngoi-sao-may-man': '/assets/minigames/ngoi-sao-may-man/bg.jpg',
  'nguoi-ay-la-ai': '/assets/minigames/nguoi-ay-la-ai/bg.jpg',
  'chuyen-do-vuot-song': '/assets/minigames/chuyen-do/bg-river.jpg',
  'nhay-du-tra-bai': '/assets/minigames/nhay-du/bg-valley.jpg',
  'gianh-ghe-am-nhac': '/assets/minigames/gianh-ghe/bg-schoolyard.jpg',
  'chiec-ghe-cuoi-cung': '/assets/minigames/chiec-ghe-cuoi/bg.jpg',
  'ong-gia-noel-phat-qua': '/assets/minigames/ong-gia-noel/bg.jpg',
  'meo-quay-cay-thong': '/assets/minigames/meo-quay-cay-thong/bg.jpg',
  'cuoc-dua-ong-gia-noel': '/assets/minigames/cuoc-dua-ong-gia-noel/bg.jpg',
  'ufo-abduction': '/assets/minigames/ufo-abduction/bg.jpg',
  'truyen-bong-3d': '/assets/minigames/truyen-bong-3d/bg.jpg',
  'den-do-den-xanh-3d': '/assets/minigames/den-do-den-xanh-3d/bg.jpg',
  'nguoi-tuyet-ruot-bat': '/assets/minigames/nguoi-tuyet-ruot-bat/bg.jpg',
  'ong-kinh-may-man': '/assets/minigames/ong-kinh-may-man/bg.jpg',
  'ban-tay-than-ky': '/assets/minigames/ban-tay-than-ky/bg.jpg',
};

interface MinigameHubPanelProps {
  exams: Exam[];
  isPublicPage?: boolean;
  returnSource?: 'admin' | 'public';
  isOfficial?: boolean;
  onRequireOfficialLogin?: () => void;
  onOpenClassPointsTab?: () => void;
}

export const MinigameHubPanel: React.FC<MinigameHubPanelProps> = ({
  exams,
  isPublicPage = false,
  returnSource = 'public',
  isOfficial = false,
  onRequireOfficialLogin,
  onOpenClassPointsTab,
}) => {
  const { lang, tx } = useTranslation();
  const [store, setStore] = useState<MinigameStateStore>(() => readMinigameStore());
  const [inputMode, setInputMode] = useState<'PASTE' | 'NUMBERS' | 'EXAM' | 'EXCEL'>('PASTE');
  const [pasteText, setPasteText] = useState('');
  const [numberCount, setNumberCount] = useState<number>(35);
  const [selectedExamId, setSelectedExamId] = useState(exams[0]?.id ?? '');
  const [presetNameInput, setPresetNameInput] = useState(store.activePresetName);
  const [statusMsg, setStatusMsg] = useState('');
  const [catFilter, setCatFilter] = useState<'ALL' | MinigameCategory>('ALL');
  const [gameSearch, setGameSearch] = useState('');
  const [secretPanelOpen, setSecretPanelOpen] = useState(false);
  const [fixedClasses, setFixedClasses] = useState<FixedClassSummary[]>([]);
  const [loadingFixedClass, setLoadingFixedClass] = useState(false);
  const fileRef = useRef<HTMLInputElement | null>(null);

  useEffect(() => {
    if (!isOfficial) {
      setFixedClasses([]);
      return;
    }
    let cancelled = false;
    void listFixedClasses().then((res) => {
      if (!cancelled && res.ok && res.data) {
        setFixedClasses(res.data);
      }
    });
    return () => {
      cancelled = true;
    };
  }, [isOfficial]);

  const handleSelectFixedClass = async (classId: string) => {
    if (!classId) {
      updateStore({
        ...store,
        activeFixedClassId: '',
        activeFixedClassTitle: '',
      });
      notify(
        tx({
          vi: 'Đã chuyển sang chế độ Chơi tự do (không lưu sổ điểm lớp).',
          en: 'Switched to Free Play mode (class gradebook sync off).',
          zh: '已切换为自由模式（不记入班级成绩册）。',
        }),
      );
      return;
    }
    const cls = fixedClasses.find((c) => c.id === classId);
    if (!cls) return;
    setLoadingFixedClass(true);
    const sumRes = await fetchClassPointsSummary(cls.id);
    setLoadingFixedClass(false);
    const nextStore = buildMinigameStoreFromFixedClass(
      cls,
      sumRes.ok && sumRes.data ? sumRes.data.students : [],
      store,
    );
    setPresetNameInput(cls.title);
    updateStore(nextStore);
    notify(
      tx({
        vi: `🏫 Đã gắn lớp cố định "${cls.title}" (${nextStore.students.length} học sinh) — điểm cộng/trừ sẽ tự lưu lên Sổ Lớp!`,
        en: `🏫 Linked fixed class "${cls.title}" (${nextStore.students.length} students) — points will auto-save to the Gradebook!`,
        zh: `🏫 已绑定固定班级“${cls.title}”（${nextStore.students.length} 名学生）—— 加减分将自动同步至班级成绩册！`,
      }),
    );
  };

  useEffect(() => {
    const unsub = subscribeMinigameSync(() => {
      setStore(readMinigameStore());
    });
    return unsub;
  }, []);

  const updateStore = (next: MinigameStateStore) => {
    setStore(next);
    writeMinigameStore(next);
  };

  const notify = (msg: string) => {
    setStatusMsg(msg);
    window.setTimeout(() => setStatusMsg(''), 3200);
  };

  const handleApplyPaste = () => {
    const parsed = parseRosterFromText(pasteText);
    if (parsed.length === 0) {
      notify(
        tx({
          vi: 'Không tìm thấy tên sinh viên nào hợp lệ.',
          en: 'No valid student names found.',
          zh: '未检测到有效的学生姓名。',
        }),
      );
      return;
    }
    updateStore({
      ...store,
      activePresetName:
        presetNameInput.trim() ||
        tx({ vi: 'Danh sách dán nhanh', en: 'Quick Paste List', zh: '快速粘贴名单' }),
      activeFixedClassId: '',
      activeFixedClassTitle: '',
      students: parsed,
    });
    setPasteText('');
    notify(
      tx({
        vi: `Đã nạp ${parsed.length} sinh viên từ văn bản.`,
        en: `Loaded ${parsed.length} students from text.`,
        zh: `已从文本导入 ${parsed.length} 名学生。`,
      }),
    );
  };

  const handleApplyNumbers = () => {
    const safe = Math.max(2, Math.min(80, Math.floor(numberCount)));
    const prefix = tx({ vi: 'Số', en: 'No.', zh: '号' });
    const text = Array.from({ length: safe }, (_, i) => `${prefix} ${String(i + 1).padStart(2, '0')}`).join('\n');
    const parsed = parseRosterFromText(text).map((s, i) => ({
      ...s,
      gender: i % 2 === 0 ? 'Nam' : 'Nữ',
    }));
    const label = tx({
      vi: `Số thứ tự (1–${safe})`,
      en: `Seat Numbers (1–${safe})`,
      zh: `学号顺序 (1–${safe})`,
    });
    setPresetNameInput(label);
    updateStore({
      ...store,
      activePresetName: label,
      activeFixedClassId: '',
      activeFixedClassTitle: '',
      students: parsed,
    });
    notify(
      tx({
        vi: `🔢 Đã tạo nhanh danh sách ${safe} học sinh theo Số thứ tự (1 → ${safe}).`,
        en: `🔢 Generated a roster of ${safe} numbered seats (1 → ${safe}).`,
        zh: `🔢 已快速生成 ${safe} 个连续编号学生名单 (1 → ${safe})。`,
      }),
    );
  };

  const handleApplyExam = () => {
    const exam = exams.find((e) => e.id === selectedExamId);
    if (!exam) return;
    const parsed = parseRosterFromExam(exam);
    if (parsed.length === 0) {
      notify(
        tx({
          vi: 'Đề thi này chưa có danh sách sinh viên (Roster).',
          en: 'This exam has no student roster yet.',
          zh: '该试卷尚未配置学生名单。',
        }),
      );
      return;
    }
    setPresetNameInput(exam.title);
    updateStore({
      ...store,
      activePresetName: exam.title,
      activeFixedClassId: '',
      activeFixedClassTitle: '',
      students: parsed,
    });
    notify(
      tx({
        vi: `Đã nạp ${parsed.length} sinh viên từ "${exam.title}".`,
        en: `Loaded ${parsed.length} students from "${exam.title}".`,
        zh: `已从“${exam.title}”导入 ${parsed.length} 名学生。`,
      }),
    );
  };

  const handleExcelUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    try {
      const parsed = await parseRosterFromExcelFile(file);
      if (parsed.length === 0) {
        notify(
          tx({
            vi: 'Không đọc được danh sách sinh viên từ file Excel này.',
            en: 'Could not find any student rows in this spreadsheet.',
            zh: '无法从此 Excel 文件读取有效学生名单。',
          }),
        );
        return;
      }
      const cleanName = file.name.replace(/\.[^.]+$/, '');
      setPresetNameInput(cleanName);
      updateStore({
        ...store,
        activePresetName: cleanName,
        activeFixedClassId: '',
        activeFixedClassTitle: '',
        students: parsed,
      });
      notify(
        tx({
          vi: `Đã nhập ${parsed.length} sinh viên từ Excel.`,
          en: `Imported ${parsed.length} students from Excel.`,
          zh: `已从 Excel 导入 ${parsed.length} 名学生。`,
        }),
      );
    } catch {
      notify(
        tx({
          vi: 'Lỗi đọc file Excel/CSV.',
          en: 'Failed to read Excel/CSV file.',
          zh: '读取 Excel/CSV 文件失败。',
        }),
      );
    } finally {
      e.target.value = '';
    }
  };

  const filteredGames = useMemo(() => {
    const q = gameSearch.trim().toLowerCase();
    return MINIGAME_REGISTRY.filter((g) => {
      if (catFilter !== 'ALL' && g.category !== catFilter) return false;
      if (q) {
        const locName = getLocalizedMinigameName(g.id, g.name).toLowerCase();
        const locDesc = getLocalizedMinigameDescription(g.id, g.description).toLowerCase();
        if (
          !locName.includes(q) &&
          !locDesc.includes(q) &&
          !g.name.toLowerCase().includes(q) &&
          !g.description.toLowerCase().includes(q)
        ) {
          return false;
        }
      }
      return true;
    });
  }, [catFilter, gameSearch, lang]);

  const remainingCount = store.students.filter(
    (s) => !s.absent && (!store.excludeCalled || !s.called),
  ).length;

  return (
    <div className="space-y-6">
      {/* Fixed Class Selector Banner for Long-Term Point Accumulation */}
      {!isPublicPage && (
        <div
          className={`rounded-2xl border p-4 flex flex-wrap items-center justify-between gap-3 ${
            store.activeFixedClassId && isOfficial
              ? 'bg-emerald-50/80 border-emerald-300'
              : 'bg-indigo-50/60 border-indigo-200'
          }`}
        >
          <div className="flex items-start gap-2.5 min-w-0">
            <div
              className={`w-9 h-9 rounded-xl flex items-center justify-center shrink-0 ${
                store.activeFixedClassId && isOfficial
                  ? 'bg-emerald-600 text-white'
                  : 'bg-indigo-600 text-white'
              }`}
            >
              {isOfficial ? <Trophy className="w-4 h-4" /> : <Lock className="w-4 h-4" />}
            </div>
            <div className="min-w-0">
              <div className="text-xs font-extrabold text-ink-900 flex items-center gap-2 flex-wrap">
                <span>
                  {tx({
                    vi: 'Tích điểm theo Lớp cố định',
                    en: 'Fixed-Class Point Tracking',
                    zh: '固定班级积分累计',
                  })}
                </span>
                <InfoHint
                  title={tx({
                    vi: 'Tự động lưu điểm cộng/trừ từ Minigame',
                    en: 'Auto-save bonus/penalty points from Minigames',
                    zh: '自动保存课堂小游戏加减分',
                  })}
                  text={tx({
                    vi: '• Khi chọn một Lớp cố định, mọi điểm thưởng/phạt trong lúc gọi tên, chia nhóm hay chơi Game Việt trên máy chiếu đều được ghi nhận thẳng vào Sổ Điểm Lớp.\n• Nếu chọn "Chơi tự do", điểm chỉ hiển thị trong buổi chơi và không lưu vào sổ lớp.',
                    en: '• When a Fixed Class is selected, all bonus/penalty points awarded during random picks or games are saved straight to that Class Gradebook.\n• In "Free Play" mode, points only show for the current session without saving.',
                    zh: '• 选择固定班级后，课堂抽选、分组或小游戏中发放的所有加减分都将直接写入班级成绩册。\n• 若选择“自由模式”，分数仅在本局显示，不会写入成绩册。',
                  })}
                />
                {isOfficial && store.activeFixedClassId ? (
                  <span className="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-600 text-white">
                    🏫 {tx({ vi: 'Đang tích điểm:', en: 'Tracking:', zh: '正在计分：' })}{' '}
                    {store.activeFixedClassTitle || store.activePresetName}
                  </span>
                ) : (
                  <span className="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-700">
                    🎮{' '}
                    {tx({
                      vi: 'Chơi tự do (không lưu Sổ Lớp)',
                      en: 'Free Play (no gradebook sync)',
                      zh: '自由模式（不存入成绩册）',
                    })}
                  </span>
                )}
              </div>
              <p className="text-[11px] text-ink-600 mt-0.5">
                {isOfficial
                  ? tx({
                      vi: 'Chọn một Lớp cố định trước khi chơi để tự động lưu điểm cộng/trừ xuyên suốt học kỳ vào Sổ Điểm Lớp.',
                      en: 'Pick a fixed class before playing to auto-save bonus/penalty points across the semester into the Class Gradebook.',
                      zh: '开玩前先选定固定班级，即可将整个学期的加减分自动保存至班级成绩册。',
                    })
                  : tx({
                      vi: 'Đăng nhập Tài khoản Giáo viên chính thức để chọn Lớp cố định và tích lũy điểm theo thời gian.',
                      en: 'Sign in with an Official Instructor account to link a fixed class and track points over time.',
                      zh: '请使用正式教师账号登录以绑定固定班级并长期累计积分。',
                    })}
              </p>
            </div>
          </div>

          <div className="flex flex-wrap items-center gap-2">
            {isOfficial ? (
              <>
                <select
                  value={store.activeFixedClassId || ''}
                  disabled={loadingFixedClass}
                  onChange={(e) => void handleSelectFixedClass(e.target.value)}
                  className="px-3 py-2 rounded-xl border border-indigo-200 bg-white text-xs font-bold text-ink-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 max-w-[260px]"
                >
                  <option value="">
                    🎮{' '}
                    {tx({
                      vi: 'Chơi tự do (không lưu sổ)',
                      en: 'Free Play (not saved)',
                      zh: '自由模式（不保存）',
                    })}
                  </option>
                  {fixedClasses.map((c) => (
                    <option key={c.id} value={c.id}>
                      🏫 {c.title} ({c.studentCount} {tx({ vi: 'em', en: 'students', zh: '人' })})
                    </option>
                  ))}
                </select>
                {onOpenClassPointsTab && (
                  <button
                    type="button"
                    onClick={onOpenClassPointsTab}
                    className="px-3 py-2 rounded-xl bg-white border border-indigo-200 hover:bg-indigo-50 text-indigo-700 text-xs font-extrabold"
                  >
                    🏆 {tx({ vi: 'Quản lý / Xem Sổ Điểm', en: 'Manage / View Gradebook', zh: '管理 / 查看班级成绩册' })}
                  </button>
                )}
              </>
            ) : (
              onRequireOfficialLogin && (
                <button
                  type="button"
                  onClick={onRequireOfficialLogin}
                  className="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold flex items-center gap-1.5"
                >
                  <Lock className="w-3.5 h-3.5" />{' '}
                  {tx({
                    vi: 'Đăng nhập Tài khoản Chính',
                    en: 'Sign In Official Account',
                    zh: '登录正式教师账号',
                  })}
                </button>
              )
            )}
          </div>
        </div>
      )}

      {/* Section A: Unified Roster Manager */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div className="lg:col-span-5 bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-3">
          <div className="flex items-center justify-between gap-2">
            <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
              <Users className="w-4 h-4 text-indigo-600" />
              {tx({ vi: 'Nguồn Danh sách Sinh viên', en: 'Student Roster Source', zh: '学生名单来源' })}
            </h3>
            <span className="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700">
              {remainingCount}/{store.students.length} {tx({ vi: 'sẵn sàng', en: 'ready', zh: '人待选' })}
            </span>
          </div>

          <div className="grid grid-cols-4 gap-1 bg-white p-1 rounded-xl border border-slate-200 text-[11px] font-bold">
            <button
              type="button"
              onClick={() => setInputMode('PASTE')}
              className={`py-1.5 rounded-lg transition ${
                inputMode === 'PASTE' ? 'bg-indigo-600 text-white' : 'text-ink-600 hover:bg-slate-50'
              }`}
            >
              {tx({ vi: 'Dán Text', en: 'Paste Text', zh: '粘贴文本' })}
            </button>
            <button
              type="button"
              onClick={() => setInputMode('NUMBERS')}
              className={`py-1.5 rounded-lg transition ${
                inputMode === 'NUMBERS' ? 'bg-indigo-600 text-white' : 'text-ink-600 hover:bg-slate-50'
              }`}
            >
              {tx({ vi: 'Số thứ tự', en: 'Numbers', zh: '序号生成' })}
            </button>
            <button
              type="button"
              onClick={() => setInputMode('EXCEL')}
              className={`py-1.5 rounded-lg transition ${
                inputMode === 'EXCEL' ? 'bg-indigo-600 text-white' : 'text-ink-600 hover:bg-slate-50'
              }`}
            >
              {tx({ vi: 'Tải Excel', en: 'Excel File', zh: '导入 Excel' })}
            </button>
            <button
              type="button"
              onClick={() => setInputMode('EXAM')}
              className={`py-1.5 rounded-lg transition ${
                inputMode === 'EXAM' ? 'bg-indigo-600 text-white' : 'text-ink-600 hover:bg-slate-50'
              }`}
            >
              {tx({ vi: 'Từ Đề thi', en: 'From Exam', zh: '从试卷导入' })}
            </button>
          </div>

          {inputMode === 'NUMBERS' && (
            <div className="space-y-3 bg-white border border-slate-200 rounded-xl p-3">
              <div className="flex items-center justify-between text-xs font-bold text-ink-800">
                <span>
                  {tx({
                    vi: `Sĩ số lớp (tạo Số 01 → Số ${String(numberCount).padStart(2, '0')})`,
                    en: `Class size (No. 01 → No. ${String(numberCount).padStart(2, '0')})`,
                    zh: `班级人数（生成 01 号 → ${String(numberCount).padStart(2, '0')} 号）`,
                  })}
                </span>
                <span className="px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700 font-black">
                  {numberCount} {tx({ vi: 'em', en: 'students', zh: '人' })}
                </span>
              </div>
              <input
                type="range"
                min={2}
                max={80}
                value={numberCount}
                onChange={(e) => setNumberCount(parseInt(e.target.value, 10) || 35)}
                className="w-full accent-indigo-600"
              />
              <div className="flex flex-wrap items-center gap-1.5">
                {[15, 25, 35, 45, 60].map((presetN) => (
                  <button
                    key={presetN}
                    type="button"
                    onClick={() => setNumberCount(presetN)}
                    className={`px-2.5 py-1 rounded-lg text-[11px] font-bold border transition ${
                      numberCount === presetN
                        ? 'bg-indigo-600 text-white border-indigo-600'
                        : 'bg-slate-50 text-ink-700 border-slate-200 hover:bg-indigo-50'
                    }`}
                  >
                    {presetN} {tx({ vi: 'em', en: 'students', zh: '人' })}
                  </button>
                ))}
              </div>
              <button
                type="button"
                onClick={handleApplyNumbers}
                className="w-full py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold"
              >
                🔢{' '}
                {tx({
                  vi: `Nạp nhanh Số thứ tự (1 → ${numberCount})`,
                  en: `Generate Numbers (1 → ${numberCount})`,
                  zh: `快速生成序号名单 (1 → ${numberCount})`,
                })}
              </button>
            </div>
          )}

          {inputMode === 'PASTE' && (
            <div className="space-y-2">
              <textarea
                rows={4}
                value={pasteText}
                onChange={(e) => setPasteText(e.target.value)}
                placeholder={tx({
                  vi: 'Dán danh sách mỗi dòng 1 sinh viên...\nVD:\n22110001 - Nguyễn Minh Anh\n22110002 - Trần Hoàng Bảo',
                  en: 'Paste one student per line...\nExample:\n22110001 - Nguyen Minh Anh\n22110002 - Tran Hoang Bao',
                  zh: '每行粘贴一名学生...\n示例：\n22110001 - 张伟\n22110002 - 李娜',
                })}
                className="w-full p-2.5 rounded-xl border border-slate-200 bg-white text-xs font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500"
              />
              <button
                type="button"
                onClick={handleApplyPaste}
                className="w-full py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold"
              >
                {tx({ vi: 'Nạp danh sách từ Text', en: 'Load Roster from Text', zh: '导入文本名单' })}
              </button>
            </div>
          )}

          {inputMode === 'EXCEL' && (
            <div className="space-y-2">
              <input
                ref={fileRef}
                type="file"
                accept=".xlsx,.xls,.csv"
                onChange={handleExcelUpload}
                className="hidden"
              />
              <button
                type="button"
                onClick={() => fileRef.current?.click()}
                className="w-full py-6 rounded-xl border-2 border-dashed border-indigo-300 bg-white hover:bg-indigo-50/40 text-indigo-700 text-xs font-bold flex flex-col items-center gap-1.5 transition"
              >
                <Upload className="w-5 h-5" />
                <span>
                  {tx({
                    vi: 'Chọn file Excel (.xlsx, .xls, .csv)',
                    en: 'Choose Excel / CSV file (.xlsx, .xls, .csv)',
                    zh: '选择 Excel / CSV 文件 (.xlsx, .xls, .csv)',
                  })}
                </span>
                <span className="text-[11px] font-normal text-ink-500">
                  {tx({
                    vi: 'Hỗ trợ cột Họ tên, Họ + Tên, MSSV, Giới tính',
                    en: 'Supports Name, First/Last Name, Student ID & Gender columns',
                    zh: '自动识别姓名、学号与性别列',
                  })}
                </span>
              </button>
            </div>
          )}

          {inputMode === 'EXAM' && (
            <div className="space-y-2">
              {isPublicPage ? (
                <div className="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-2">
                  <p className="font-semibold">
                    {tx({
                      vi: 'Đăng nhập tài khoản Giảng viên để nạp danh sách trực tiếp từ các Đề thi / Lớp học của bạn.',
                      en: 'Sign in with your Instructor account to load student rosters directly from your exams.',
                      zh: '登录教师账号即可直接从您的试卷或班级导入学生名单。',
                    })}
                  </p>
                  <Link
                    to="/admin"
                    className="inline-block px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-bold"
                  >
                    {tx({ vi: 'Đăng nhập Giảng viên →', en: 'Instructor Sign In →', zh: '前往教师登录 →' })}
                  </Link>
                </div>
              ) : (
                <>
                  <select
                    value={selectedExamId}
                    onChange={(e) => setSelectedExamId(e.target.value)}
                    className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold"
                  >
                    {exams.length === 0 ? (
                      <option value="">
                        {tx({ vi: 'Chưa có đề thi nào', en: 'No exams available', zh: '暂无试卷' })}
                      </option>
                    ) : (
                      exams.map((ex) => (
                        <option key={ex.id} value={ex.id}>
                          {ex.title} (PIN {ex.roomPin})
                        </option>
                      ))
                    )}
                  </select>
                  <button
                    type="button"
                    disabled={!selectedExamId}
                    onClick={handleApplyExam}
                    className="w-full py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold flex items-center justify-center gap-1.5 disabled:opacity-40"
                  >
                    <FileSpreadsheet className="w-4 h-4" />{' '}
                    {tx({
                      vi: 'Nạp danh sách từ Đề thi này',
                      en: 'Load Roster from Selected Exam',
                      zh: '从所选试卷导入名单',
                    })}
                  </button>
                </>
              )}
            </div>
          )}

          {/* Save Preset */}
          <div className="pt-2 border-t border-slate-200 flex items-center gap-2">
            <input
              type="text"
              value={presetNameInput}
              onChange={(e) => setPresetNameInput(e.target.value)}
              placeholder={tx({ vi: 'Tên lớp / preset...', en: 'Class / preset name...', zh: '班级 / 名单名称...' })}
              className="flex-1 min-w-0 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold"
            />
            <button
              type="button"
              onClick={() => {
                const next = savePresetToStore(store, presetNameInput);
                setStore(next);
                notify(
                  tx({
                    vi: `Đã lưu preset "${next.activePresetName}".`,
                    en: `Saved preset "${next.activePresetName}".`,
                    zh: `已保存名单预设“${next.activePresetName}”。`,
                  }),
                );
              }}
              className="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold flex items-center gap-1 shrink-0"
            >
              <BookmarkPlus className="w-3.5 h-3.5" /> {tx({ vi: 'Lưu lớp', en: 'Save Class', zh: '保存名单' })}
            </button>
          </div>

          {store.presets.length > 0 && (
            <div className="flex flex-wrap gap-1.5">
              {store.presets.map((p) => (
                <div
                  key={p.id}
                  className="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-[11px] font-bold"
                >
                  <button
                    type="button"
                    onClick={() => {
                      setPresetNameInput(p.name);
                      updateStore({ ...store, activePresetName: p.name, students: p.students });
                      notify(
                        tx({
                          vi: `Đã mở lớp "${p.name}".`,
                          en: `Loaded preset "${p.name}".`,
                          zh: `已加载名单“${p.name}”。`,
                        }),
                      );
                    }}
                    className="text-indigo-700 hover:underline flex items-center gap-1"
                  >
                    <FolderOpen className="w-3 h-3" /> {p.name} ({p.students.length})
                  </button>
                  <button
                    type="button"
                    onClick={() => {
                      const next = {
                        ...store,
                        presets: store.presets.filter((x) => x.id !== p.id),
                      };
                      updateStore(next);
                    }}
                    className="text-rose-500 hover:text-rose-700"
                    title={tx({ vi: 'Xóa preset', en: 'Delete preset', zh: '删除预设' })}
                  >
                    <Trash2 className="w-3 h-3" />
                  </button>
                </div>
              ))}
            </div>
          )}

          {statusMsg && (
            <div className="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl px-3 py-2">
              {statusMsg}
            </div>
          )}
        </div>

        {/* Right: Active Roster Preview & Controls */}
        <div className="lg:col-span-7 bg-slate-50 border border-slate-200 rounded-2xl p-4 flex flex-col gap-3">
          <div className="flex flex-wrap items-center justify-between gap-2">
            <div className="text-sm font-extrabold text-ink-900">
              {tx({ vi: 'Danh sách đang dùng:', en: 'Active roster:', zh: '当前使用名单：' })}{' '}
              <span className="text-indigo-700">{store.activePresetName}</span>
            </div>
            <div className="flex flex-wrap items-center gap-2">
              <label className="text-xs font-bold flex items-center gap-1.5 bg-white px-2.5 py-1.5 rounded-lg border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={store.excludeCalled}
                  onChange={(e) => updateStore({ ...store, excludeCalled: e.target.checked })}
                  className="accent-indigo-600"
                />
                {tx({ vi: 'Không gọi trùng', en: 'No repeats', zh: '不重复点名' })}
              </label>
              <button
                type="button"
                onClick={() => setSecretPanelOpen((v) => !v)}
                className={`px-2.5 py-1.5 rounded-lg border text-xs font-bold flex items-center gap-1 transition ${
                  secretPanelOpen || (store.secretTargetEnabled && (store.secretTargetIds?.length ?? 0) > 0)
                    ? 'bg-rose-50 border-rose-300 text-rose-700 hover:bg-rose-100'
                    : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-100'
                }`}
                title={tx({
                  vi: 'Thiết lập riêng cho giáo viên: chỉ định sẵn học sinh sẽ được gọi ở các lượt tiếp theo',
                  en: 'Instructor-only setup: discreetly queue students to be called next',
                  zh: '教师私密设置：预先指定接下来轮次将抽中的学生',
                })}
              >
                🎯 {tx({ vi: 'Chỉ định', en: 'Queue Pick', zh: '预设队列' })}
                {store.secretTargetEnabled && (store.secretTargetIds?.length ?? 0) > 0 && (
                  <span className="px-1.5 py-0.2 rounded-full bg-rose-600 text-white text-[10px] font-black">
                    {store.secretTargetIds?.length}
                  </span>
                )}
              </button>
              <button
                type="button"
                onClick={() =>
                  updateStore({
                    ...store,
                    students: store.students.map((s) => ({ ...s, called: false, absent: false })),
                  })
                }
                className="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-bold hover:bg-slate-100 flex items-center gap-1"
              >
                <RotateCcw className="w-3.5 h-3.5" /> {tx({ vi: 'Reset lượt', en: 'Reset Round', zh: '重置轮次' })}
              </button>
              <button
                type="button"
                onClick={() =>
                  exportMinigameHistoryXlsx(store.students, store.history, store.activePresetName)
                }
                className="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1"
              >
                <Download className="w-3.5 h-3.5" /> {tx({ vi: 'Xuất Excel', en: 'Export Excel', zh: '导出 Excel' })}
              </button>
            </div>
          </div>

          {secretPanelOpen && (
            <div className="bg-amber-50/90 border border-amber-200 rounded-xl px-3 py-2 flex flex-wrap items-center justify-between gap-2 text-xs">
              <label className="flex items-center gap-2 font-extrabold text-amber-950 cursor-pointer">
                <input
                  type="checkbox"
                  checked={Boolean(store.secretTargetEnabled)}
                  onChange={(e) =>
                    updateStore({ ...store, secretTargetEnabled: e.target.checked })
                  }
                  className="accent-rose-600 w-3.5 h-3.5"
                />
                <span>
                  {tx({
                    vi: `Áp dụng chỉ định sẵn (${store.secretTargetIds?.length ?? 0} em trong hàng đợi)`,
                    en: `Apply queued picks (${store.secretTargetIds?.length ?? 0} queued)`,
                    zh: `启用预设名单（队列中 ${store.secretTargetIds?.length ?? 0} 人）`,
                  })}
                </span>
              </label>
              <div className="flex items-center gap-2">
                <span className="text-[11px] text-amber-800 hidden sm:inline">
                  {tx({
                    vi: 'Bấm nút 🎯 cạnh tên học sinh để xếp thứ tự gọi (tự áp dụng cho mọi game).',
                    en: 'Click 🎯 next to a student to queue call order across all games.',
                    zh: '点击学生姓名旁的 🎯 即可排定抽选顺序（通用所有小游戏）。',
                  })}
                </span>
                {(store.secretTargetIds?.length ?? 0) > 0 && (
                  <button
                    type="button"
                    onClick={() =>
                      updateStore({ ...store, secretTargetIds: [], secretTargetEnabled: false })
                    }
                    className="px-2 py-1 rounded-md bg-white border border-rose-200 text-rose-600 font-bold text-[11px] hover:bg-rose-50"
                  >
                    {tx({ vi: 'Bỏ chọn hết', en: 'Clear All', zh: '全部清空' })}
                  </button>
                )}
                <button
                  type="button"
                  onClick={() => setSecretPanelOpen(false)}
                  className="px-2 py-1 rounded-md bg-white border border-amber-200 text-amber-900 font-bold text-[11px] hover:bg-amber-100"
                >
                  {tx({ vi: 'Ẩn kín', en: 'Hide Panel', zh: '隐蔽收起' })}
                </button>
              </div>
            </div>
          )}

          <div className="flex-1 max-h-52 overflow-y-auto bg-white border border-slate-200 rounded-xl p-2 grid grid-cols-1 sm:grid-cols-2 gap-1.5">
            {store.students.map((s, idx) => (
              <div
                key={s.id}
                className={`px-2.5 py-1.5 rounded-lg border text-xs flex items-center justify-between gap-2 ${
                  s.absent
                    ? 'bg-rose-50 border-rose-200 text-rose-700 line-through'
                    : s.called
                      ? 'bg-slate-100 border-slate-200 text-slate-500'
                      : 'bg-white border-slate-200 text-ink-900'
                }`}
              >
                <span className="truncate font-semibold">
                  {idx + 1}. {s.name} {s.studentCode ? `(${s.studentCode})` : ''}
                </span>
                <div className="flex items-center gap-1 shrink-0">
                  {secretPanelOpen && (
                    <button
                      type="button"
                      onClick={() => {
                        const curIds = store.secretTargetIds ?? [];
                        const exists = curIds.includes(s.id);
                        const nextIds = exists
                          ? curIds.filter((id) => id !== s.id)
                          : [...curIds, s.id];
                        updateStore({
                          ...store,
                          secretTargetIds: nextIds,
                          secretTargetEnabled: nextIds.length > 0 ? true : store.secretTargetEnabled,
                        });
                      }}
                      className={`px-1.5 py-0.5 rounded-md text-[10px] font-black border transition ${
                        (store.secretTargetIds ?? []).includes(s.id)
                          ? 'bg-rose-600 border-rose-600 text-white shadow-xs'
                          : 'bg-white border-amber-300 text-amber-700 hover:bg-amber-50'
                      }`}
                      title={tx({
                        vi: 'Bấm để thêm/bỏ học sinh khỏi danh sách chỉ định sẵn',
                        en: 'Click to add/remove student from queued picks',
                        zh: '点击将学生加入/移出预设队列',
                      })}
                    >
                      {(store.secretTargetIds ?? []).includes(s.id)
                        ? `🎯 #${(store.secretTargetIds ?? []).indexOf(s.id) + 1}`
                        : '🎯'}
                    </button>
                  )}
                  <button
                    type="button"
                    onClick={() => {
                      const cur = (s.gender ?? '').trim().toLowerCase();
                      const nextGender = cur === 'nữ' || cur === 'nu' || cur === 'female' ? 'Nam' : 'Nữ';
                      updateStore({
                        ...store,
                        students: store.students.map((st) =>
                          st.id === s.id ? { ...st, gender: nextGender } : st,
                        ),
                      });
                    }}
                    className={`px-1.5 py-0.5 rounded-md text-[10px] font-black border transition ${
                      (s.gender ?? '').trim().toLowerCase() === 'nữ' ||
                      (s.gender ?? '').trim().toLowerCase() === 'nu' ||
                      (s.gender ?? '').trim().toLowerCase() === 'female'
                        ? 'bg-pink-50 border-pink-200 text-pink-700 hover:bg-pink-100'
                        : (s.gender ?? '').trim().toLowerCase() === 'nam' ||
                            (s.gender ?? '').trim().toLowerCase() === 'male'
                          ? 'bg-sky-50 border-sky-200 text-sky-700 hover:bg-sky-100'
                          : 'bg-slate-50 border-slate-200 text-slate-500 hover:bg-slate-100'
                    }`}
                    title={tx({
                      vi: 'Bấm để đổi nhanh giới tính nhân vật (Nam / Nữ) trong các game hoạt hình',
                      en: 'Toggle character gender (Male / Female) for animated games',
                      zh: '快速切换动画游戏中的角色性别（男 / 女）',
                    })}
                  >
                    {(s.gender ?? '').trim().toLowerCase() === 'nữ' ||
                    (s.gender ?? '').trim().toLowerCase() === 'nu' ||
                    (s.gender ?? '').trim().toLowerCase() === 'female'
                      ? tx({ vi: '♀ Nữ', en: '♀ Female', zh: '♀ 女' })
                      : (s.gender ?? '').trim().toLowerCase() === 'nam' ||
                          (s.gender ?? '').trim().toLowerCase() === 'male'
                        ? tx({ vi: '♂ Nam', en: '♂ Male', zh: '♂ 男' })
                        : '♂/♀'}
                  </button>
                  <button
                    type="button"
                    onClick={() =>
                      updateStore({
                        ...store,
                        students: store.students.map((x) =>
                          x.id === s.id ? { ...x, called: !x.called, absent: false } : x,
                        ),
                      })
                    }
                    className="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 hover:bg-slate-200 font-bold"
                  >
                    {s.called
                      ? tx({ vi: 'Khôi phục', en: 'Restore', zh: '恢复' })
                      : tx({ vi: 'Đã gọi', en: 'Called', zh: '已点' })}
                  </button>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* Section B: Game Library with Category Filter */}
      <div className="space-y-4">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <div className="flex flex-wrap gap-1.5">
            {MINIGAME_CATEGORIES.map((c) => (
              <button
                key={c.id}
                type="button"
                onClick={() => setCatFilter(c.id)}
                className={`px-3 py-1.5 rounded-xl text-xs font-bold border transition flex items-center gap-1.5 ${
                  catFilter === c.id
                    ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm'
                    : 'bg-white text-ink-700 border-slate-200 hover:border-indigo-300'
                }`}
              >
                <span>{c.icon}</span>
                <span>{getLocalizedMinigameCategoryLabel(c.id)}</span>
              </button>
            ))}
          </div>

          <div className="relative w-full sm:w-64">
            <Search className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input
              type="text"
              value={gameSearch}
              onChange={(e) => setGameSearch(e.target.value)}
              placeholder={tx({
                vi: 'Tìm tên trò chơi...',
                en: 'Search minigames...',
                zh: '搜索小游戏名称...',
              })}
              className="w-full pl-9 pr-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500"
            />
          </div>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3.5">
          {filteredGames.map((g) => {
            const thumbSrc =
              CUSTOM_MINIGAME_THUMBS[g.id] ?? `/assets/minigames/${g.id}/bg.jpg`;
            const gameName = getLocalizedMinigameName(g.id, g.name);
            const gameDesc = getLocalizedMinigameDescription(g.id, g.description);
            const gameBadge = getLocalizedMinigameBadge(g.badge);
            return (
              <div
                key={g.id}
                className={`group rounded-2xl border overflow-hidden flex flex-col justify-between transition ${
                  g.ready
                    ? 'bg-white border-slate-200 hover:border-indigo-300 hover:shadow-lg'
                    : 'bg-slate-50/70 border-slate-200/80 opacity-75'
                }`}
              >
                <div>
                  {/* 16:9 Visual Preview Header */}
                  <div
                    className={`relative aspect-[16/9] w-full overflow-hidden bg-gradient-to-br ${g.gradient}`}
                  >
                    {thumbSrc && (
                      <img
                        src={thumbSrc}
                        alt={gameName}
                        loading="lazy"
                        onError={(e) => {
                          e.currentTarget.style.display = 'none';
                        }}
                        className="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                      />
                    )}
                    <div className="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-slate-950/20" />
                    <div className="absolute top-2 left-2 w-9 h-9 rounded-xl bg-slate-950/55 backdrop-blur-sm border border-white/25 text-xl flex items-center justify-center shadow-sm">
                      {g.icon}
                    </div>
                    <span
                      className={`absolute top-2 right-2 text-[10px] font-black uppercase px-2 py-0.5 rounded-full shadow-xs ${
                        g.ready
                          ? 'bg-emerald-500/95 text-white'
                          : 'bg-slate-800/85 text-slate-200'
                      }`}
                    >
                      {g.ready
                        ? gameBadge || tx({ vi: '3D Mới', en: 'New 3D', zh: '3D 上新' })
                        : tx({
                            vi: `Sắp ra mắt (${gameBadge ?? ''})`,
                            en: `Coming soon (${gameBadge ?? ''})`,
                            zh: `即将上线 (${gameBadge ?? ''})`,
                          })}
                    </span>
                  </div>

                  <div className="p-3.5 pb-2 space-y-1">
                    <div className="font-extrabold text-sm text-ink-900 leading-snug">{gameName}</div>
                    <p className="text-xs text-ink-500 leading-relaxed line-clamp-2">{gameDesc}</p>
                  </div>
                </div>

                <div className="p-3.5 pt-2">
                  {g.ready ? (
                    <Link
                      to={
                        returnSource === 'admin'
                          ? `/minigame/${g.id}?from=admin`
                          : `/minigame/${g.id}`
                      }
                      className="w-full py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white text-xs font-bold flex items-center justify-center gap-1.5 shadow-sm"
                    >
                      <Sparkles className="w-3.5 h-3.5" />{' '}
                      {tx({ vi: 'Mở Sân khấu Game', en: 'Launch Stage', zh: '打开游戏舞台' })}
                      <ExternalLink className="w-3 h-3 opacity-80" />
                    </Link>
                  ) : (
                    <button
                      type="button"
                      disabled
                      className="w-full py-2 rounded-xl bg-slate-200 text-slate-500 text-xs font-bold cursor-not-allowed"
                    >
                      {tx({
                        vi: `Đang phát triển (${gameBadge ?? ''})`,
                        en: `In development (${gameBadge ?? ''})`,
                        zh: `开发中 (${gameBadge ?? ''})`,
                      })}
                    </button>
                  )}
                </div>
              </div>
            );
          })}
        </div>
      </div>
    </div>
  );
};
