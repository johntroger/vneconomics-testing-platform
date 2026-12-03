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
      notify('Đã chuyển sang chế độ Chơi tự do (không lưu sổ điểm lớp).');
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
    notify(`🏫 Đã gắn lớp cố định "${cls.title}" (${nextStore.students.length} học sinh) — điểm cộng/trừ sẽ tự lưu lên Sổ Lớp!`);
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
      notify('Không tìm thấy tên sinh viên nào hợp lệ.');
      return;
    }
    updateStore({
      ...store,
      activePresetName: presetNameInput.trim() || 'Danh sách dán nhanh',
      activeFixedClassId: '',
      activeFixedClassTitle: '',
      students: parsed,
    });
    setPasteText('');
    notify(`Đã nạp ${parsed.length} sinh viên từ văn bản.`);
  };

  const handleApplyNumbers = () => {
    const safe = Math.max(2, Math.min(80, Math.floor(numberCount)));
    const text = Array.from({ length: safe }, (_, i) => `Số ${String(i + 1).padStart(2, '0')}`).join('\n');
    const parsed = parseRosterFromText(text).map((s, i) => ({
      ...s,
      gender: i % 2 === 0 ? 'Nam' : 'Nữ',
    }));
    const label = `Số thứ tự (1–${safe})`;
    setPresetNameInput(label);
    updateStore({
      ...store,
      activePresetName: label,
      activeFixedClassId: '',
      activeFixedClassTitle: '',
      students: parsed,
    });
    notify(`🔢 Đã tạo nhanh danh sách ${safe} học sinh theo Số thứ tự (1 → ${safe}).`);
  };

  const handleApplyExam = () => {
    const exam = exams.find((e) => e.id === selectedExamId);
    if (!exam) return;
    const parsed = parseRosterFromExam(exam);
    if (parsed.length === 0) {
      notify('Đề thi này chưa có danh sách sinh viên (Roster).');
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
    notify(`Đã nạp ${parsed.length} sinh viên từ "${exam.title}".`);
  };

  const handleExcelUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    try {
      const parsed = await parseRosterFromExcelFile(file);
      if (parsed.length === 0) {
        notify('Không đọc được danh sách sinh viên từ file Excel này.');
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
      notify(`Đã nhập ${parsed.length} sinh viên từ Excel.`);
    } catch {
      notify('Lỗi đọc file Excel/CSV.');
    } finally {
      e.target.value = '';
    }
  };

  const filteredGames = useMemo(() => {
    const q = gameSearch.trim().toLowerCase();
    return MINIGAME_REGISTRY.filter((g) => {
      if (catFilter !== 'ALL' && g.category !== catFilter) return false;
      if (q && !g.name.toLowerCase().includes(q) && !g.description.toLowerCase().includes(q)) {
        return false;
      }
      return true;
    });
  }, [catFilter, gameSearch]);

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
                <span>Tích điểm theo Lớp cố định</span>
                <InfoHint
                  title="Tự động lưu điểm cộng/trừ từ Minigame"
                  text={
                    '• Khi chọn một Lớp cố định, mọi điểm thưởng/phạt trong lúc gọi tên, chia nhóm hay chơi Game Việt trên máy chiếu đều được ghi nhận thẳng vào Sổ Điểm Lớp.\n• Nếu chọn "Chơi tự do", điểm chỉ hiển thị trong buổi chơi và không lưu vào sổ lớp.'
                  }
                />
                {isOfficial && store.activeFixedClassId ? (
                  <span className="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-600 text-white">
                    🏫 Đang tích điểm: {store.activeFixedClassTitle || store.activePresetName}
                  </span>
                ) : (
                  <span className="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-700">
                    🎮 Chơi tự do (không lưu Sổ Lớp)
                  </span>
                )}
              </div>
              <p className="text-[11px] text-ink-600 mt-0.5">
                {isOfficial
                  ? 'Chọn một Lớp cố định trước khi chơi để tự động lưu điểm cộng/trừ xuyên suốt học kỳ vào Tab 4 (Sổ Điểm Lớp).'
                  : 'Đăng nhập Tài khoản Giáo viên chính thức để chọn Lớp cố định và tích lũy điểm theo thời gian.'}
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
                  <option value="">🎮 Chơi tự do (không lưu sổ)</option>
                  {fixedClasses.map((c) => (
                    <option key={c.id} value={c.id}>
                      🏫 {c.title} ({c.studentCount} em)
                    </option>
                  ))}
                </select>
                {onOpenClassPointsTab && (
                  <button
                    type="button"
                    onClick={onOpenClassPointsTab}
                    className="px-3 py-2 rounded-xl bg-white border border-indigo-200 hover:bg-indigo-50 text-indigo-700 text-xs font-extrabold"
                  >
                    🏆 Quản lý / Xem Sổ Điểm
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
                  <Lock className="w-3.5 h-3.5" /> Đăng nhập Tài khoản Chính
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
              Nguồn Danh sách Sinh viên
            </h3>
            <span className="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700">
              {remainingCount}/{store.students.length} sẵn sàng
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
              Dán Text
            </button>
            <button
              type="button"
              onClick={() => setInputMode('NUMBERS')}
              className={`py-1.5 rounded-lg transition ${
                inputMode === 'NUMBERS' ? 'bg-indigo-600 text-white' : 'text-ink-600 hover:bg-slate-50'
              }`}
            >
              Số thứ tự
            </button>
            <button
              type="button"
              onClick={() => setInputMode('EXCEL')}
              className={`py-1.5 rounded-lg transition ${
                inputMode === 'EXCEL' ? 'bg-indigo-600 text-white' : 'text-ink-600 hover:bg-slate-50'
              }`}
            >
              Tải Excel
            </button>
            <button
              type="button"
              onClick={() => setInputMode('EXAM')}
              className={`py-1.5 rounded-lg transition ${
                inputMode === 'EXAM' ? 'bg-indigo-600 text-white' : 'text-ink-600 hover:bg-slate-50'
              }`}
            >
              Từ Đề thi
            </button>
          </div>

          {inputMode === 'NUMBERS' && (
            <div className="space-y-3 bg-white border border-slate-200 rounded-xl p-3">
              <div className="flex items-center justify-between text-xs font-bold text-ink-800">
                <span>Sĩ số lớp (tạo Số 01 → Số {String(numberCount).padStart(2, '0')})</span>
                <span className="px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700 font-black">
                  {numberCount} em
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
                    {presetN} em
                  </button>
                ))}
              </div>
              <button
                type="button"
                onClick={handleApplyNumbers}
                className="w-full py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold"
              >
                🔢 Nạp nhanh Số thứ tự (1 → {numberCount})
              </button>
            </div>
          )}

          {inputMode === 'PASTE' && (
            <div className="space-y-2">
              <textarea
                rows={4}
                value={pasteText}
                onChange={(e) => setPasteText(e.target.value)}
                placeholder={'Dán danh sách mỗi dòng 1 sinh viên...\nVD:\n22110001 - Nguyễn Minh Anh\n22110002 - Trần Hoàng Bảo'}
                className="w-full p-2.5 rounded-xl border border-slate-200 bg-white text-xs font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500"
              />
              <button
                type="button"
                onClick={handleApplyPaste}
                className="w-full py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold"
              >
                Nạp danh sách từ Text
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
                <span>Chọn file Excel (.xlsx, .xls, .csv)</span>
                <span className="text-[11px] font-normal text-ink-500">
                  Hỗ trợ cột Họ tên, Họ + Tên, MSSV, Giới tính
                </span>
              </button>
            </div>
          )}

          {inputMode === 'EXAM' && (
            <div className="space-y-2">
              {isPublicPage ? (
                <div className="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-2">
                  <p className="font-semibold">
                    Đăng nhập tài khoản Giảng viên để nạp danh sách trực tiếp từ các Đề thi / Lớp học của bạn.
                  </p>
                  <Link
                    to="/admin"
                    className="inline-block px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-bold"
                  >
                    Đăng nhập Giảng viên →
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
                      <option value="">Chưa có đề thi nào</option>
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
                    <FileSpreadsheet className="w-4 h-4" /> Nạp danh sách từ Đề thi này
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
              placeholder="Tên lớp / preset..."
              className="flex-1 min-w-0 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold"
            />
            <button
              type="button"
              onClick={() => {
                const next = savePresetToStore(store, presetNameInput);
                setStore(next);
                notify(`Đã lưu preset "${next.activePresetName}".`);
              }}
              className="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold flex items-center gap-1 shrink-0"
            >
              <BookmarkPlus className="w-3.5 h-3.5" /> Lưu lớp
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
                      notify(`Đã mở lớp "${p.name}".`);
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
                    title="Xóa preset"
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
              Danh sách đang dùng: <span className="text-indigo-700">{store.activePresetName}</span>
            </div>
            <div className="flex flex-wrap items-center gap-2">
              <label className="text-xs font-bold flex items-center gap-1.5 bg-white px-2.5 py-1.5 rounded-lg border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={store.excludeCalled}
                  onChange={(e) => updateStore({ ...store, excludeCalled: e.target.checked })}
                  className="accent-indigo-600"
                />
                Không gọi trùng
              </label>
              <button
                type="button"
                onClick={() => setSecretPanelOpen((v) => !v)}
                className={`px-2.5 py-1.5 rounded-lg border text-xs font-bold flex items-center gap-1 transition ${
                  secretPanelOpen || (store.secretTargetEnabled && (store.secretTargetIds?.length ?? 0) > 0)
                    ? 'bg-rose-50 border-rose-300 text-rose-700 hover:bg-rose-100'
                    : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-100'
                }`}
                title="Thiết lập riêng cho giáo viên: chỉ định sẵn học sinh sẽ được gọi ở các lượt tiếp theo"
              >
                🎯 Chỉ định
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
                <RotateCcw className="w-3.5 h-3.5" /> Reset lượt
              </button>
              <button
                type="button"
                onClick={() =>
                  exportMinigameHistoryXlsx(store.students, store.history, store.activePresetName)
                }
                className="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1"
              >
                <Download className="w-3.5 h-3.5" /> Xuất Excel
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
                  Áp dụng chỉ định sẵn ({store.secretTargetIds?.length ?? 0} em trong hàng đợi)
                </span>
              </label>
              <div className="flex items-center gap-2">
                <span className="text-[11px] text-amber-800 hidden sm:inline">
                  Bấm nút 🎯 cạnh tên học sinh để xếp thứ tự gọi (tự áp dụng cho mọi game).
                </span>
                {(store.secretTargetIds?.length ?? 0) > 0 && (
                  <button
                    type="button"
                    onClick={() =>
                      updateStore({ ...store, secretTargetIds: [], secretTargetEnabled: false })
                    }
                    className="px-2 py-1 rounded-md bg-white border border-rose-200 text-rose-600 font-bold text-[11px] hover:bg-rose-50"
                  >
                    Bỏ chọn hết
                  </button>
                )}
                <button
                  type="button"
                  onClick={() => setSecretPanelOpen(false)}
                  className="px-2 py-1 rounded-md bg-white border border-amber-200 text-amber-900 font-bold text-[11px] hover:bg-amber-100"
                >
                  Ẩn kín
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
                      title="Bấm để thêm/bỏ học sinh khỏi danh sách chỉ định sẵn"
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
                    title="Bấm để đổi nhanh giới tính nhân vật (Nam / Nữ) trong các game hoạt hình"
                  >
                    {(s.gender ?? '').trim().toLowerCase() === 'nữ' ||
                    (s.gender ?? '').trim().toLowerCase() === 'nu' ||
                    (s.gender ?? '').trim().toLowerCase() === 'female'
                      ? '♀ Nữ'
                      : (s.gender ?? '').trim().toLowerCase() === 'nam' ||
                          (s.gender ?? '').trim().toLowerCase() === 'male'
                        ? '♂ Nam'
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
                    {s.called ? 'Khôi phục' : 'Đã gọi'}
                  </button>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* Section B: 36-Game Library with 5-Category Filter */}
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
                <span>{c.label}</span>
              </button>
            ))}
          </div>

          <div className="relative w-full sm:w-64">
            <Search className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input
              type="text"
              value={gameSearch}
              onChange={(e) => setGameSearch(e.target.value)}
              placeholder="Tìm tên trò chơi..."
              className="w-full pl-9 pr-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500"
            />
          </div>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3.5">
          {filteredGames.map((g) => {
            const thumbSrc =
              CUSTOM_MINIGAME_THUMBS[g.id] ?? `/assets/minigames/${g.id}/bg.jpg`;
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
                        alt={g.name}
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
                      {g.ready ? g.badge || '3D Mới' : `Sắp ra mắt (${g.badge})`}
                    </span>
                  </div>

                  <div className="p-3.5 pb-2 space-y-1">
                    <div className="font-extrabold text-sm text-ink-900 leading-snug">{g.name}</div>
                    <p className="text-xs text-ink-500 leading-relaxed line-clamp-2">{g.description}</p>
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
                      <Sparkles className="w-3.5 h-3.5" /> Mở Sân khấu Game
                      <ExternalLink className="w-3 h-3 opacity-80" />
                    </Link>
                  ) : (
                    <button
                      type="button"
                      disabled
                      className="w-full py-2 rounded-xl bg-slate-200 text-slate-500 text-xs font-bold cursor-not-allowed"
                    >
                      Đang phát triển ({g.badge})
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
