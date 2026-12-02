import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import {
  ArrowDown,
  ArrowUp,
  BookOpen,
  Check,
  ClipboardPaste,
  Copy,
  Download,
  Edit3,
  FileSpreadsheet,
  FolderHeart,
  Gamepad2,
  ImagePlus,
  Music,
  Play,
  Plus,
  RefreshCw,
  RotateCcw,
  Save,
  Search,
  Shuffle,
  Sparkles,
  Star,
  Trash2,
  Upload,
  Users,
  Volume2,
  X,
} from 'lucide-react';
import {
  createLiveGame,
  deleteGameDeckTemplate,
  deleteLiveGame,
  fetchGameSessionDeck,
  fetchInstructorGames,
  fetchKahootClasses,
  fetchKahootQuizzes,
  readSavedGameDecks,
  replayLiveGame,
  saveGameDeckTemplate,
  saveKahootQuiz,
  type GameListItem,
} from '../../services/gameApi';
import type { Course, DifficultyLevel, Exam, Question, QuestionType } from '../../types/exam';
import {
  GAME_OPTION_STYLES,
  type GameDeckTemplate,
  type GameMode,
  type GameMusicTheme,
  type GameQuestionSnapshot,
  type KahootClassItem,
  type KahootQuizDetail,
  type KahootQuizSummary,
} from '../../types/game';
import { KahootClassWorkspace } from './KahootClassWorkspace';
import {
  startGameMusicByTheme,
  stopBackgroundMusic,
  unlockGameAudio,
} from '../../utils/gameAudio';
import {
  buildGameQuestionsSnapshot,
  convertSnapshotsToCourseQuestions,
  selectQuestionsForExam,
} from '../../utils/gameSnapshotBuilder';
import {
  downloadKahootExcelTemplate,
  exportKahootDeckToExcel,
  parseKahootExcelFile,
  parseKahootSmartText,
} from '../../utils/kahootQuestionParser';
import { PaginationBar, paginateSlice } from '../common/PaginationBar';
import { InfoHint } from '../common/InfoHint';

const DEFAULT_TEAM_PRESET = [
  'Đội Đỏ',
  'Đội Xanh',
  'Đội Vàng',
  'Đội Lục',
  'Đội Tím',
  'Đội Cam',
  'Đội Hồng',
  'Đội Lam',
];

const SAMPLE_PASTE_TEXT = `Câu 1: Khi giá của chính hàng hóa X tăng lên (các yếu tố khác không đổi), điều gì xảy ra?
*A. Lượng cầu hàng hóa X giảm (trượt dọc đường cầu)
B. Đường cầu hàng hóa X dịch chuyển sang trái
C. Lượng cung hàng hóa X giảm xuống
D. Đường cung dịch chuyển sang phải
Giải thích: Giá của bản thân hàng hóa thay đổi chỉ gây ra sự vận động dọc theo đường cầu, không làm dịch chuyển đường cầu.

Câu 2: Trong thị trường cạnh tranh hoàn hảo, doanh nghiệp tối đa hóa lợi nhuận tại mức sản lượng có P = MC.
Đáp án: Đúng
Giải thích: Vì doanh nghiệp cạnh tranh hoàn hảo là người chấp nhận giá nên MR = P, điều kiện MR = MC trở thành P = MC.

Câu 3: Giao điểm giữa đường cung và đường cầu xác định trạng thái ___ của thị trường. [x2]
Đáp án: cân bằng | cân bằng thị trường
Giải thích: Tại điểm cân bằng, lượng cung bằng lượng cầu (Qs = Qd) và không có sức ép thay đổi giá.`;

function createStarterQuestion(
  type: QuestionType = 'SINGLE_CHOICE',
  idx = 1,
): GameQuestionSnapshot {
  const id = `kq_${Date.now().toString(36)}_${idx}_${Math.random().toString(36).slice(2, 5)}`;
  if (type === 'TRUE_FALSE') {
    return {
      id,
      sourceQuestionId: id,
      type: 'TRUE_FALSE',
      content:
        idx === 1
          ? 'Trong ngắn hạn, khi chi phí cố định (FC) tăng thì chi phí biên (MC) cũng tăng theo.'
          : '',
      timeLimitSec: 15,
      trueFalseItems: [{ id: 'tf_1', statement: 'Nhận định Đúng hay Sai', answer: false }],
      explanation:
        idx === 1
          ? 'Sai. Chi phí biên MC chỉ phụ thuộc vào sự thay đổi của chi phí biến đổi (VC), không phụ thuộc FC.'
          : '',
    };
  }
  if (type === 'FILL_IN_BLANK') {
    return {
      id,
      sourceQuestionId: id,
      type: 'FILL_IN_BLANK',
      content:
        idx === 1
          ? 'Trạng thái mà lượng cung bằng đúng lượng cầu trên thị trường gọi là điểm ___.'
          : '',
      timeLimitSec: 25,
      acceptedAnswers: idx === 1 ? ['cân bằng', 'can bang'] : [''],
      sampleAnswer: idx === 1 ? 'cân bằng' : '',
    };
  }
  if (type === 'NUMERICAL') {
    return {
      id,
      sourceQuestionId: id,
      type: 'NUMERICAL',
      content:
        idx === 1
          ? 'Cho hàm cầu Qd = 120 - 2P và hàm cung Qs = 30 + P. Giá cân bằng P* bằng bao nhiêu?'
          : '',
      timeLimitSec: 35,
      expectedValue: idx === 1 ? 30 : 0,
      tolerance: 0.01,
      numericalUnit: idx === 1 ? 'nghìn đồng' : '',
      explanation: idx === 1 ? '120 - 2P = 30 + P => 3P = 90 => P* = 30.' : '',
    };
  }
  return {
    id,
    sourceQuestionId: id,
    type,
    content:
      idx === 1
        ? 'Yếu tố nào sau đây làm đường cầu hàng hóa thông thường dịch chuyển sang phải?'
        : '',
    timeLimitSec: type === 'MULTI_CHOICE' ? 25 : 20,
    options:
      idx === 1
        ? [
            { id: 'opt_1', text: 'Thu nhập của người tiêu dùng tăng lên' },
            { id: 'opt_2', text: 'Giá của chính hàng hóa đó giảm xuống' },
            { id: 'opt_3', text: 'Giá hàng hóa bổ sung tăng mạnh' },
            { id: 'opt_4', text: 'Chi phí sản xuất đầu vào giảm' },
          ]
        : [
            { id: 'opt_1', text: '' },
            { id: 'opt_2', text: '' },
            { id: 'opt_3', text: '' },
            { id: 'opt_4', text: '' },
          ],
    correctOptionIds: ['opt_1'],
    explanation:
      idx === 1
        ? 'Thu nhập tăng làm tăng cầu ở mọi mức giá đối với hàng hóa thông thường, dịch chuyển đường cầu sang phải.'
        : '',
  };
}

async function compressImageFileToDataUrl(file: File): Promise<string> {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onerror = () => reject(new Error('Không thể đọc file ảnh.'));
    reader.onload = () => {
      const src = typeof reader.result === 'string' ? reader.result : '';
      if (!src) {
        reject(new Error('Dữ liệu ảnh trống.'));
        return;
      }
      const img = new Image();
      img.onerror = () => reject(new Error('Định dạng ảnh không hợp lệ.'));
      img.onload = () => {
        const maxDim = 920;
        let { width, height } = img;
        if (width > maxDim || height > maxDim) {
          const ratio = Math.min(maxDim / width, maxDim / height);
          width = Math.round(width * ratio);
          height = Math.round(height * ratio);
        }
        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        if (!ctx) {
          resolve(src);
          return;
        }
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, width, height);
        ctx.drawImage(img, 0, 0, width, height);
        let quality = 0.82;
        let out = canvas.toDataURL('image/jpeg', quality);
        while (out.length > 220000 && quality > 0.45) {
          quality -= 0.12;
          out = canvas.toDataURL('image/jpeg', quality);
        }
        resolve(out);
      };
      img.src = src;
    };
    reader.readAsDataURL(file);
  });
}

export interface KahootStudioPanelProps {
  courses?: Course[];
  exams?: Exam[];
  allQuestions?: Question[];
  selectedCourse?: Course;
  selectedExam?: Exam;
  isOfficialInstructor?: boolean;
  onRequireOfficialLogin?: () => void;
  onSaveToCourseBank?: (
    courseId: string,
    chapterName: string,
    questions: Question[],
  ) => void;
  onCreateCourseQuick?: (code: string, name: string) => Promise<Course | null>;
  onToast?: (msg: string) => void;
  initialDeck?: {
    title: string;
    courseId?: string;
    questions: GameQuestionSnapshot[];
  } | null;
}

export const KahootStudioPanel: React.FC<KahootStudioPanelProps> = ({
  courses = [],
  exams = [],
  allQuestions = [],
  selectedCourse,
  selectedExam,
  isOfficialInstructor = false,
  onRequireOfficialLogin,
  onSaveToCourseBank,
  onCreateCourseQuick,
  onToast,
  initialDeck,
}) => {
  const navigate = useNavigate();

  const [gameTitle, setGameTitle] = useState(
    () => initialDeck?.title || (selectedCourse ? `Kahoot: ${selectedCourse.name}` : 'Đấu trường Kahoot Live'),
  );
  const [slides, setSlides] = useState<GameQuestionSnapshot[]>(() =>
    initialDeck?.questions && initialDeck.questions.length > 0
      ? initialDeck.questions
      : [createStarterQuestion('SINGLE_CHOICE', 1)],
  );
  const [activeIdx, setActiveIdx] = useState(0);

  // Room settings
  const [gameMode, setGameMode] = useState<GameMode>('CLASSIC');
  const [teamNames, setTeamNames] = useState<string[]>(DEFAULT_TEAM_PRESET.slice(0, 4));
  const [musicTheme, setMusicTheme] = useState<GameMusicTheme>('ENERGETIC');
  const [previewingMusic, setPreviewingMusic] = useState(false);
  const [showQuestionOnPlayer, setShowQuestionOnPlayer] = useState(true);
  const [requireStudentCode, setRequireStudentCode] = useState(false);
  const [doubleFinalQuestion, setDoubleFinalQuestion] = useState(true);
  const [shuffleBeforeLaunch, setShuffleBeforeLaunch] = useState(false);
  const [launching, setLaunching] = useState(false);
  const [error, setError] = useState('');
  const [notice, setNotice] = useState('');

  // Modals / Drawers inside Studio
  const [pasteModalOpen, setPasteModalOpen] = useState(false);
  const [pasteText, setPasteText] = useState('');
  const [pasteMode, setPasteMode] = useState<'APPEND' | 'REPLACE'>('REPLACE');

  const [bankModalOpen, setBankModalOpen] = useState(false);
  const [bankCourseId, setBankCourseId] = useState(selectedCourse?.id ?? courses[0]?.id ?? '');
  const [bankSourceType, setBankSourceType] = useState<'COURSE' | 'EXAM'>('COURSE');
  const [bankExamId, setBankExamId] = useState(selectedExam?.id ?? '');
  const [bankChapter, setBankChapter] = useState('ALL');
  const [bankDifficulty, setBankDifficulty] = useState<'ALL' | DifficultyLevel>('ALL');
  const [bankLimit, setBankLimit] = useState<number>(15);
  const [bankShuffle, setBankShuffle] = useState(true);
  const [bankFlattenTf, setBankFlattenTf] = useState(true);
  const [newCourseCode, setNewCourseCode] = useState('');
  const [newCourseName, setNewCourseName] = useState('');
  const [creatingCourse, setCreatingCourse] = useState(false);

  const [savedDecksModalOpen, setSavedDecksModalOpen] = useState(false);
  const [savedDecks, setSavedDecks] = useState<GameDeckTemplate[]>(() => readSavedGameDecks());
  const [activeDeckId, setActiveDeckId] = useState<string>('');

  const [saveToBankOpen, setSaveToBankOpen] = useState(false);
  const [saveBankCourseId, setSaveBankCourseId] = useState(selectedCourse?.id ?? courses[0]?.id ?? '');
  const [saveBankChapter, setSaveBankChapter] = useState('Kahoot Ôn Tập');

  // Kahoot Classes & Multi-Quiz Management
  const [kahootClasses, setKahootClasses] = useState<KahootClassItem[]>([]);
  const [kahootQuizzes, setKahootQuizzes] = useState<KahootQuizSummary[]>([]);
  const [selectedClassId, setSelectedClassId] = useState<string>('');
  const [activeQuizId, setActiveQuizId] = useState<string>('');
  const [loadingClasses, setLoadingClasses] = useState(false);
  const [savingQuiz, setSavingQuiz] = useState(false);
  const [createClassPromptOpen, setCreateClassPromptOpen] = useState(false);
  const [pendingSaveAfterClass, setPendingSaveAfterClass] = useState(false);
  const [gameClassFilter, setGameClassFilter] = useState<'ALL' | 'SELECTED_CLASS'>('ALL');
  const studioSectionRef = useRef<HTMLDivElement | null>(null);

  // Past / Active Game Sessions list
  const [instructorGames, setInstructorGames] = useState<GameListItem[]>([]);
  const [loadingGames, setLoadingGames] = useState(false);
  const [gameSearch, setGameSearch] = useState('');
  const [gameStateFilter, setGameStateFilter] = useState<'ALL' | 'ACTIVE' | 'ENDED'>('ALL');
  const [gamePage, setGamePage] = useState(1);
  const [gamePageSize, setGamePageSize] = useState(6);
  const [replayingId, setReplayingId] = useState<string | null>(null);

  const excelInputRef = useRef<HTMLInputElement | null>(null);
  const imageInputRef = useRef<HTMLInputElement | null>(null);

  useEffect(() => {
    if (initialDeck && initialDeck.questions.length > 0) {
      setGameTitle(initialDeck.title);
      setSlides(initialDeck.questions);
      setActiveIdx(0);
    }
  }, [initialDeck]);

  useEffect(() => {
    if (selectedCourse?.id) {
      setBankCourseId(selectedCourse.id);
      setSaveBankCourseId(selectedCourse.id);
    }
  }, [selectedCourse?.id]);

  useEffect(() => {
    return () => {
      stopBackgroundMusic();
    };
  }, []);

  const notify = useCallback(
    (msg: string) => {
      setNotice(msg);
      onToast?.(msg);
      window.setTimeout(() => {
        setNotice((cur) => (cur === msg ? '' : cur));
      }, 3200);
    },
    [onToast],
  );

  const loadClassesAndQuizzes = useCallback(async (preferredClassId?: string) => {
    setLoadingClasses(true);
    const [clsList, quizList] = await Promise.all([
      fetchKahootClasses(),
      fetchKahootQuizzes(),
    ]);
    setKahootClasses(clsList);
    setKahootQuizzes(quizList);
    setSelectedClassId((prev) => {
      if (preferredClassId && clsList.some((c) => c.id === preferredClassId)) {
        return preferredClassId;
      }
      if (prev && clsList.some((c) => c.id === prev)) return prev;
      return clsList[0]?.id ?? '';
    });
    setLoadingClasses(false);
  }, []);

  const loadInstructorGames = useCallback(async () => {
    setLoadingGames(true);
    const list = await fetchInstructorGames();
    setInstructorGames(list);
    setLoadingGames(false);
  }, []);

  useEffect(() => {
    void loadInstructorGames();
    void loadClassesAndQuizzes();
  }, [loadInstructorGames, loadClassesAndQuizzes]);

  const safeIdx = Math.min(activeIdx, Math.max(0, slides.length - 1));
  const currentQ = slides[safeIdx] ?? slides[0];

  const updateCurrentSlide = (patch: Partial<GameQuestionSnapshot>) => {
    setSlides((prev) =>
      prev.map((item, idx) => (idx === safeIdx ? { ...item, ...patch } : item)),
    );
  };

  const handleChangeQuestionType = (nextType: QuestionType) => {
    if (!currentQ || currentQ.type === nextType) return;
    const base: GameQuestionSnapshot = {
      id: currentQ.id,
      sourceQuestionId: currentQ.sourceQuestionId || currentQ.id,
      type: nextType,
      content: currentQ.content,
      timeLimitSec:
        nextType === 'TRUE_FALSE'
          ? 15
          : nextType === 'NUMERICAL'
            ? 35
            : nextType === 'MULTI_CHOICE' || nextType === 'FILL_IN_BLANK'
              ? 25
              : 20,
      isDoublePoints: currentQ.isDoublePoints,
      imageUrl: currentQ.imageUrl,
      explanation: currentQ.explanation,
    };

    if (nextType === 'SINGLE_CHOICE' || nextType === 'MULTI_CHOICE') {
      const existingOpts =
        currentQ.options && currentQ.options.length >= 2
          ? currentQ.options
          : [
              { id: 'opt_1', text: '' },
              { id: 'opt_2', text: '' },
              { id: 'opt_3', text: '' },
              { id: 'opt_4', text: '' },
            ];
      const existingCorrect = currentQ.correctOptionIds?.length
        ? nextType === 'SINGLE_CHOICE'
          ? [currentQ.correctOptionIds[0]]
          : currentQ.correctOptionIds
        : [existingOpts[0].id];
      updateCurrentSlide({
        ...base,
        options: existingOpts,
        correctOptionIds: existingCorrect,
        trueFalseItems: undefined,
        acceptedAnswers: undefined,
      });
    } else if (nextType === 'TRUE_FALSE') {
      updateCurrentSlide({
        ...base,
        trueFalseItems:
          currentQ.trueFalseItems && currentQ.trueFalseItems.length > 0
            ? [currentQ.trueFalseItems[0]]
            : [{ id: 'tf_1', statement: currentQ.content || 'Nhận định', answer: true }],
        options: undefined,
        correctOptionIds: undefined,
      });
    } else if (nextType === 'FILL_IN_BLANK') {
      updateCurrentSlide({
        ...base,
        acceptedAnswers:
          currentQ.acceptedAnswers && currentQ.acceptedAnswers.length > 0
            ? currentQ.acceptedAnswers
            : [''],
        sampleAnswer: currentQ.sampleAnswer ?? '',
        options: undefined,
        correctOptionIds: undefined,
        trueFalseItems: undefined,
      });
    } else if (nextType === 'NUMERICAL') {
      updateCurrentSlide({
        ...base,
        expectedValue: currentQ.expectedValue ?? 0,
        tolerance: currentQ.tolerance ?? 0.01,
        numericalUnit: currentQ.numericalUnit ?? '',
        options: undefined,
        correctOptionIds: undefined,
        trueFalseItems: undefined,
      });
    }
  };

  const addSlide = (type: QuestionType = 'SINGLE_CHOICE') => {
    const fresh = createStarterQuestion(type, slides.length + 1);
    setSlides((prev) => {
      const next = [...prev, fresh];
      setActiveIdx(next.length - 1);
      return next;
    });
  };

  const duplicateSlide = (idx: number) => {
    const src = slides[idx];
    if (!src) return;
    const newId = `kq_${Date.now().toString(36)}_${idx + 1}`;
    const copy: GameQuestionSnapshot = {
      ...src,
      id: newId,
      sourceQuestionId: newId,
      options: src.options?.map((o) => ({ ...o })),
      correctOptionIds: src.correctOptionIds ? [...src.correctOptionIds] : undefined,
      trueFalseItems: src.trueFalseItems?.map((t) => ({ ...t })),
      acceptedAnswers: src.acceptedAnswers ? [...src.acceptedAnswers] : undefined,
    };
    setSlides((prev) => {
      const next = [...prev];
      next.splice(idx + 1, 0, copy);
      setActiveIdx(idx + 1);
      return next;
    });
  };

  const moveSlide = (idx: number, dir: -1 | 1) => {
    const target = idx + dir;
    if (target < 0 || target >= slides.length) return;
    setSlides((prev) => {
      const next = [...prev];
      [next[idx], next[target]] = [next[target], next[idx]];
      return next;
    });
    setActiveIdx(target);
  };

  const removeSlide = (idx: number) => {
    if (slides.length <= 1) {
      setSlides([createStarterQuestion('SINGLE_CHOICE', 2)]);
      setActiveIdx(0);
      return;
    }
    setSlides((prev) => prev.filter((_, i) => i !== idx));
    setActiveIdx((cur) => Math.max(0, cur >= idx ? cur - 1 : cur));
  };

  const applyTimeToAll = (sec: number) => {
    setSlides((prev) => prev.map((s) => ({ ...s, timeLimitSec: sec })));
    notify(`Đã áp dụng ${sec} giây cho toàn bộ ${slides.length} câu hỏi.`);
  };

  const handleImagePicked = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    e.target.value = '';
    if (!file) return;
    try {
      const dataUrl = await compressImageFileToDataUrl(file);
      updateCurrentSlide({ imageUrl: dataUrl });
      setError('');
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Không thể xử lý ảnh minh họa.');
    }
  };

  const handleExcelPicked = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    e.target.value = '';
    if (!file) return;
    try {
      const { questions: imported, warnings } = await parseKahootExcelFile(file, 20);
      if (imported.length === 0) {
        setError(warnings[0] ?? 'Không tìm thấy câu hỏi hợp lệ trong file Excel.');
        return;
      }
      const isOnlyBlankStarter =
        slides.length === 1 && !slides[0].content.trim();
      setSlides((prev) => (isOnlyBlankStarter ? imported : [...prev, ...imported]));
      setActiveIdx(isOnlyBlankStarter ? 0 : slides.length);
      setError('');
      notify(
        `Đã nhập thành công ${imported.length} câu hỏi từ Excel${warnings.length > 0 ? ` (${warnings.length} lưu ý)` : ''}!`,
      );
    } catch {
      setError('Không đọc được file Excel. Vui lòng dùng định dạng .xlsx hoặc tải file mẫu.');
    }
  };

  const pastePreview = useMemo(
    () => (pasteText.trim() ? parseKahootSmartText(pasteText, 20) : { questions: [], warnings: [] }),
    [pasteText],
  );

  const handleConfirmPaste = () => {
    if (pastePreview.questions.length === 0) {
      setError(pastePreview.warnings[0] ?? 'Chưa nhận diện được câu hỏi nào từ văn bản.');
      return;
    }
    if (pasteMode === 'REPLACE') {
      setSlides(pastePreview.questions);
      setActiveIdx(0);
    } else {
      const startIdx = slides.length;
      setSlides((prev) => [...prev, ...pastePreview.questions]);
      setActiveIdx(startIdx);
    }
    setPasteModalOpen(false);
    setPasteText('');
    setError('');
    notify(`Đã đưa ${pastePreview.questions.length} câu hỏi vào Kahoot Studio!`);
  };

  // Bank filtering
  const bankCourseQuestions = useMemo(
    () => allQuestions.filter((q) => q.courseId === bankCourseId),
    [allQuestions, bankCourseId],
  );
  const bankCourseExams = useMemo(
    () => exams.filter((ex) => ex.courseId === bankCourseId),
    [exams, bankCourseId],
  );
  const bankChapters = useMemo(
    () =>
      Array.from(new Set(bankCourseQuestions.map((q) => q.chapterCategory))).sort((a, b) =>
        a.localeCompare(b, 'vi'),
      ),
    [bankCourseQuestions],
  );

  const bankFilteredPreview = useMemo(() => {
    let source: Question[] = bankCourseQuestions;
    if (bankSourceType === 'EXAM') {
      const ex = bankCourseExams.find((e) => e.id === bankExamId) ?? bankCourseExams[0];
      if (ex) {
        source = selectQuestionsForExam(ex, bankCourseQuestions);
      }
    } else {
      source = bankCourseQuestions.filter((q) => {
        if (bankChapter !== 'ALL' && q.chapterCategory !== bankChapter) return false;
        if (bankDifficulty !== 'ALL' && q.difficulty !== bankDifficulty) return false;
        return true;
      });
    }
    return buildGameQuestionsSnapshot(source, {
      flattenTrueFalse: bankFlattenTf,
      defaultTimeSec: 20,
      doubleFinalQuestion: false,
      shuffleQuestions: bankShuffle,
      maxQuestions: bankLimit > 0 ? bankLimit : undefined,
      seedKey: 'preview_bank',
    });
  }, [
    bankCourseQuestions,
    bankSourceType,
    bankCourseExams,
    bankExamId,
    bankChapter,
    bankDifficulty,
    bankFlattenTf,
    bankShuffle,
    bankLimit,
  ]);

  const handlePullFromBank = (mode: 'REPLACE' | 'APPEND') => {
    let source: Question[] = bankCourseQuestions;
    if (bankSourceType === 'EXAM') {
      const ex = bankCourseExams.find((e) => e.id === bankExamId) ?? bankCourseExams[0];
      if (ex) source = selectQuestionsForExam(ex, bankCourseQuestions);
    } else {
      source = bankCourseQuestions.filter((q) => {
        if (bankChapter !== 'ALL' && q.chapterCategory !== bankChapter) return false;
        if (bankDifficulty !== 'ALL' && q.difficulty !== bankDifficulty) return false;
        return true;
      });
    }
    const built = buildGameQuestionsSnapshot(source, {
      flattenTrueFalse: bankFlattenTf,
      defaultTimeSec: 20,
      doubleFinalQuestion: false,
      shuffleQuestions: bankShuffle,
      maxQuestions: bankLimit > 0 ? bankLimit : undefined,
    });
    if (built.length === 0) {
      setError('Không có câu hỏi nào thỏa điều kiện lọc.');
      return;
    }
    if (mode === 'REPLACE') {
      setSlides(built);
      setActiveIdx(0);
    } else {
      setSlides((prev) => [...prev, ...built]);
      setActiveIdx(slides.length);
    }
    setBankModalOpen(false);
    notify(`Đã nạp ${built.length} câu hỏi từ Ngân hàng vào Studio!`);
  };

  const handleSaveDeckLocal = () => {
    const valid = validateSlides();
    if (!valid) return;
    const saved = saveGameDeckTemplate({
      id: activeDeckId || undefined,
      title: gameTitle.trim() || 'Bộ đề Kahoot',
      musicTheme,
      questions: valid,
    });
    setActiveDeckId(saved.id);
    setSavedDecks(readSavedGameDecks());
    notify(`Đã lưu bộ đề "${saved.title}" (${valid.length} câu) vào Kho Bộ đề Mẫu!`);
  };

  const validateSlides = (): GameQuestionSnapshot[] | null => {
    setError('');
    const cleaned: GameQuestionSnapshot[] = [];
    for (let i = 0; i < slides.length; i += 1) {
      const s = slides[i];
      const content = s.content.trim();
      if (!content) {
        setError(`Câu hỏi #${i + 1} chưa nhập nội dung đề bài.`);
        setActiveIdx(i);
        return null;
      }
      if (s.type === 'SINGLE_CHOICE' || s.type === 'MULTI_CHOICE') {
        const nonEmptyOpts = (s.options ?? [])
          .map((o) => ({ id: o.id, text: o.text.trim() }))
          .filter((o) => o.text !== '');
        if (nonEmptyOpts.length < 2) {
          setError(`Câu hỏi #${i + 1} cần ít nhất 2 phương án trả lời không để trống.`);
          setActiveIdx(i);
          return null;
        }
        const validIds = new Set(nonEmptyOpts.map((o) => o.id));
        const corr = (s.correctOptionIds ?? []).filter((id) => validIds.has(id));
        if (corr.length === 0) {
          setError(`Câu hỏi #${i + 1} chưa đánh dấu đáp án đúng.`);
          setActiveIdx(i);
          return null;
        }
        cleaned.push({
          ...s,
          content,
          options: nonEmptyOpts,
          correctOptionIds: s.type === 'SINGLE_CHOICE' ? [corr[0]] : corr,
        });
      } else if (s.type === 'TRUE_FALSE') {
        const items =
          s.trueFalseItems && s.trueFalseItems.length > 0
            ? s.trueFalseItems.map((it) => ({
                ...it,
                statement: it.statement.trim() || content,
              }))
            : [{ id: 'tf_1', statement: content, answer: true }];
        cleaned.push({ ...s, content, trueFalseItems: items });
      } else if (s.type === 'NUMERICAL') {
        if (!Number.isFinite(s.expectedValue)) {
          setError(`Câu hỏi #${i + 1} cần nhập giá trị đáp án số hợp lệ.`);
          setActiveIdx(i);
          return null;
        }
        cleaned.push({ ...s, content });
      } else {
        const acc = (s.acceptedAnswers ?? [])
          .flatMap((a) => a.split('|'))
          .map((a) => a.trim())
          .filter(Boolean);
        if (acc.length === 0 && !(s.gradingRubric && s.gradingRubric.length > 0) && !s.sampleAnswer?.trim()) {
          setError(`Câu hỏi #${i + 1} cần ít nhất 1 đáp án từ khóa đúng.`);
          setActiveIdx(i);
          return null;
        }
        cleaned.push({
          ...s,
          content,
          acceptedAnswers: acc.length > 0 ? acc : undefined,
          sampleAnswer: acc[0] ?? s.sampleAnswer,
        });
      }
    }
    return cleaned;
  };

  const handleSaveQuizToClass = async (explicitClassId?: string): Promise<string | null> => {
    const cleaned = validateSlides();
    if (!cleaned) return null;
    const targetClassId = explicitClassId || selectedClassId;
    if (!targetClassId) {
      setPendingSaveAfterClass(true);
      setCreateClassPromptOpen(true);
      return null;
    }

    const validTeams = teamNames.map((t) => t.trim()).filter(Boolean);
    setSavingQuiz(true);
    const res = await saveKahootQuiz({
      id: activeQuizId || undefined,
      classId: targetClassId,
      title: gameTitle.trim() || 'Bài thi Kahoot mới',
      gameMode,
      teamNames: gameMode === 'TEAM' ? validTeams : [],
      musicTheme,
      showQuestionOnPlayer,
      requireStudentCode,
      doubleFinalQuestion,
      defaultTimeSec: 20,
      questionsSnapshot: cleaned,
    });
    setSavingQuiz(false);

    if (!res.ok || !res.quiz) {
      setError(res.error ?? 'Không thể lưu bài thi vào lớp.');
      return null;
    }

    setActiveQuizId(res.quiz.id);
    setSelectedClassId(targetClassId);
    await loadClassesAndQuizzes(targetClassId);
    const clsName = kahootClasses.find((c) => c.id === targetClassId)?.name;
    notify(
      activeQuizId
        ? `Đã cập nhật bài thi "${res.quiz.title}" (${cleaned.length} câu)!`
        : `Đã lưu bài thi "${res.quiz.title}" vào lớp${clsName ? ` "${clsName}"` : ''}!`,
    );
    return res.quiz.id;
  };

  const handleCreateNewQuizInClass = (classId: string) => {
    setSelectedClassId(classId);
    setActiveQuizId('');
    const cls = kahootClasses.find((c) => c.id === classId);
    const existingCount = kahootQuizzes.filter((q) => q.classId === classId).length;
    setGameTitle(
      cls ? `Bài ${existingCount + 1} — ${cls.name}` : `Bài thi Kahoot #${existingCount + 1}`,
    );
    setSlides([createStarterQuestion('SINGLE_CHOICE', 1)]);
    setActiveIdx(0);
    setError('');
    notify('Đã tạo khung bài thi mới! Hãy soạn câu hỏi rồi bấm "Lưu bài thi vào lớp".');
    studioSectionRef.current?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  };

  const handleLoadQuizIntoStudio = (quiz: KahootQuizDetail) => {
    setSelectedClassId(quiz.classId);
    setActiveQuizId(quiz.id);
    setGameTitle(quiz.title);
    setGameMode(quiz.gameMode ?? 'CLASSIC');
    if (quiz.teamNames && quiz.teamNames.length >= 2) {
      setTeamNames(quiz.teamNames);
    }
    setMusicTheme(quiz.musicTheme ?? 'ENERGETIC');
    setShowQuestionOnPlayer(quiz.showQuestionOnPlayer);
    setRequireStudentCode(quiz.requireStudentCode);
    setDoubleFinalQuestion(quiz.doubleFinalQuestion);
    setSlides(
      quiz.questionsSnapshot.length > 0
        ? quiz.questionsSnapshot
        : [createStarterQuestion('SINGLE_CHOICE', 1)],
    );
    setActiveIdx(0);
    setError('');
    notify(`Đang mở bài thi "${quiz.title}" (${quiz.questionsSnapshot.length} câu) trong Studio.`);
    studioSectionRef.current?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  };

  const handleLaunchGame = async () => {
    stopBackgroundMusic();
    setPreviewingMusic(false);
    void unlockGameAudio();
    const cleaned = validateSlides();
    if (!cleaned) return;

    const finalQuestions = shuffleBeforeLaunch
      ? [...cleaned].sort(() => Math.random() - 0.5)
      : cleaned;

    const validTeams = teamNames.map((t) => t.trim()).filter(Boolean);
    if (gameMode === 'TEAM' && validTeams.length < 2) {
      setError('Chế độ Theo Đội cần ít nhất 2 tên đội.');
      return;
    }

    let linkedQuizId = activeQuizId;
    if (selectedClassId && activeQuizId) {
      const savedId = await handleSaveQuizToClass(selectedClassId);
      if (savedId) linkedQuizId = savedId;
    }

    setLaunching(true);
    const res = await createLiveGame({
      title: gameTitle.trim() || 'Đấu trường Kahoot Live',
      courseId: selectedCourse?.id || bankCourseId || undefined,
      classId: selectedClassId || undefined,
      quizId: linkedQuizId || undefined,
      gameMode,
      teamNames: gameMode === 'TEAM' ? validTeams : [],
      musicTheme,
      showQuestionOnPlayer,
      requireStudentCode,
      doubleFinalQuestion,
      defaultTimeSec: 20,
      questionsSnapshot: finalQuestions,
    });
    setLaunching(false);

    if (!res.ok || !res.sessionId) {
      setError(res.error ?? 'Không thể mở phòng Kahoot. Vui lòng thử lại.');
      return;
    }

    navigate(`/game/host/${res.sessionId}`);
  };

  const toggleMusicPreview = async () => {
    if (previewingMusic) {
      stopBackgroundMusic();
      setPreviewingMusic(false);
      return;
    }
    await unlockGameAudio();
    startGameMusicByTheme(musicTheme, 'LOBBY');
    setPreviewingMusic(true);
  };

  const handleReplayRoom = async (g: GameListItem, shuffleQuestions = false) => {
    setReplayingId(g.id);
    const res = await replayLiveGame(g.id, { shuffleQuestions });
    setReplayingId(null);
    if (!res.ok || !res.sessionId) {
      setError(res.error ?? 'Không thể mở lại phòng chơi này.');
      return;
    }
    navigate(`/game/host/${res.sessionId}`);
  };

  const handleLoadRoomIntoStudio = async (g: GameListItem) => {
    const res = await fetchGameSessionDeck(g.id);
    if (!res.ok || !res.deck) {
      setError(res.error ?? 'Không tải được bộ đề của phòng chơi này.');
      return;
    }
    setGameTitle(res.deck.title);
    setGameMode(res.deck.gameMode ?? 'CLASSIC');
    if (res.deck.teamNames && res.deck.teamNames.length >= 2) {
      setTeamNames(res.deck.teamNames);
    }
    setMusicTheme(res.deck.musicTheme ?? 'ENERGETIC');
    setShowQuestionOnPlayer(res.deck.showQuestionOnPlayer);
    setRequireStudentCode(res.deck.requireStudentCode);
    setDoubleFinalQuestion(res.deck.doubleFinalQuestion);
    if (res.deck.questionsSnapshot.length > 0) {
      setSlides(res.deck.questionsSnapshot);
      setActiveIdx(0);
    }
    notify(`Đã nạp ${res.deck.questionsSnapshot.length} câu hỏi từ phòng "${g.title}" lên Studio!`);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const handleDeleteRoom = async (g: GameListItem) => {
    if (!window.confirm(`Xóa vĩnh viễn phòng Kahoot "${g.title}" (PIN ${g.gamePin})?`)) return;
    const ok = await deleteLiveGame(g.id);
    if (ok) {
      setInstructorGames((prev) => prev.filter((x) => x.id !== g.id));
      notify('Đã xóa phòng game.');
    }
  };

  const filteredInstructorGames = useMemo(() => {
    const term = gameSearch.trim().toLowerCase();
    return instructorGames.filter((g) => {
      if (gameClassFilter === 'SELECTED_CLASS' && selectedClassId && g.classId !== selectedClassId) {
        return false;
      }
      if (gameStateFilter === 'ACTIVE' && g.state === 'ENDED') return false;
      if (gameStateFilter === 'ENDED' && g.state !== 'ENDED') return false;
      if (term) {
        const hay = `${g.title} ${g.gamePin} ${g.gameMode}`.toLowerCase();
        if (!hay.includes(term)) return false;
      }
      return true;
    });
  }, [gameSearch, gameStateFilter, gameClassFilter, selectedClassId, instructorGames]);

  const activeClassObj = useMemo(
    () => kahootClasses.find((c) => c.id === selectedClassId) ?? null,
    [kahootClasses, selectedClassId],
  );

  const pagedInstructorGames = useMemo(
    () => paginateSlice(filteredInstructorGames, gamePage, gamePageSize),
    [filteredInstructorGames, gamePage, gamePageSize],
  );

  return (
    <div className="space-y-6">
      {/* MULTI-CLASS & MULTI-QUIZ WORKSPACE */}
      <KahootClassWorkspace
        classes={kahootClasses}
        quizzes={kahootQuizzes}
        selectedClassId={selectedClassId}
        activeQuizId={activeQuizId}
        loading={loadingClasses}
        onSelectClass={(cid) => {
          setSelectedClassId(cid);
          setGamePage(1);
        }}
        onRefresh={loadClassesAndQuizzes}
        onCreateNewQuizInClass={handleCreateNewQuizInClass}
        onEditQuiz={handleLoadQuizIntoStudio}
        onNotify={notify}
        onError={setError}
        classModalExternalOpen={createClassPromptOpen}
        onCloseExternalClassModal={() => {
          setCreateClassPromptOpen(false);
          setPendingSaveAfterClass(false);
        }}
        onAfterCreateClass={(created) => {
          if (pendingSaveAfterClass) {
            setPendingSaveAfterClass(false);
            void handleSaveQuizToClass(created.id);
          }
        }}
      />

      {/* Top Studio Header & Fast Import Toolbar */}
      <div
        ref={studioSectionRef}
        className="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-r from-indigo-950 via-violet-950 to-slate-900 text-white rounded-3xl p-4 sm:p-5 shadow-xl"
      >
        <div className="min-w-0 flex-1">
          <div className="flex flex-wrap items-center gap-2 text-[11px] font-black uppercase tracking-widest text-amber-300">
            <Gamepad2 className="w-4 h-4" /> VNE Kahoot Live Studio
            <InfoHint
              title="Cách tổ chức Đấu trường Kahoot Live"
              text={
                '• Soạn câu hỏi trực tiếp, dán nhanh từ Word/ChatGPT, nhập Excel hoặc bốc từ Ngân hàng môn học.\n• Chọn chế độ Cá nhân hoặc Theo Đội, bấm "Mở Phòng Kahoot" để chiếu mã PIN & QR cho sinh viên vào /play thi đua.'
              }
            />
            {activeClassObj && (
              <span className="px-2 py-0.5 rounded-md bg-white/15 text-white normal-case tracking-normal font-bold">
                🏫 {activeClassObj.name} • {activeQuizId ? 'Đang sửa bài thi' : 'Bài thi mới'}
              </span>
            )}
          </div>
          <div className="mt-2 flex flex-wrap items-center gap-2.5">
            <input
              type="text"
              value={gameTitle}
              onChange={(e) => setGameTitle(e.target.value)}
              placeholder="Nhập tên trò chơi Kahoot..."
              className="flex-1 min-w-[220px] max-w-md px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 focus:bg-white focus:text-slate-900 border border-white/20 font-extrabold text-sm sm:text-base placeholder:text-indigo-200/70 focus:outline-none focus:ring-2 focus:ring-amber-400 transition"
            />
            <span className="px-3 py-1.5 rounded-xl bg-indigo-500/30 border border-indigo-400/30 text-xs font-extrabold">
              {slides.length} câu hỏi
            </span>
          </div>
        </div>

        <div className="flex flex-wrap items-center gap-2">
          <button
            type="button"
            onClick={() => setPasteModalOpen(true)}
            className="px-3 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-black flex items-center gap-1.5 shadow-sm transition"
          >
            <ClipboardPaste className="w-3.5 h-3.5" /> Dán nhanh (Word / AI)
          </button>

          <button
            type="button"
            onClick={() => excelInputRef.current?.click()}
            className="px-3 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-black flex items-center gap-1.5 shadow-sm transition"
          >
            <Upload className="w-3.5 h-3.5" /> Nhập Excel
          </button>
          <input
            ref={excelInputRef}
            type="file"
            accept=".xlsx,.xls,.csv"
            onChange={handleExcelPicked}
            className="hidden"
          />

          <button
            type="button"
            onClick={() => void downloadKahootExcelTemplate()}
            className="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold flex items-center gap-1.5 border border-white/15 transition"
            title="Tải file Excel mẫu dành cho Kahoot"
          >
            <FileSpreadsheet className="w-3.5 h-3.5 text-emerald-300" /> Mẫu Excel
          </button>

          {(courses.length > 0 || onCreateCourseQuick) && (
            <button
              type="button"
              onClick={() => setBankModalOpen(true)}
              className="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold flex items-center gap-1.5 border border-white/15 transition"
            >
              <BookOpen className="w-3.5 h-3.5 text-sky-300" /> Lấy từ Ngân hàng ({allQuestions.length})
            </button>
          )}

          <button
            type="button"
            onClick={() => {
              setSavedDecks(readSavedGameDecks());
              setSavedDecksModalOpen(true);
            }}
            className="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold flex items-center gap-1.5 border border-white/15 transition"
          >
            <FolderHeart className="w-3.5 h-3.5 text-pink-300" /> Kho đề lưu ({savedDecks.length})
          </button>

          <Link
            to="/play"
            target="_blank"
            rel="noreferrer"
            className="px-3 py-2 rounded-xl bg-indigo-500/30 hover:bg-indigo-500/50 text-indigo-100 text-xs font-bold border border-indigo-400/30 transition"
          >
            Trang SV (/play) ↗
          </Link>
        </div>
      </div>

      {notice && (
        <div className="px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between gap-2">
          <span>✅ {notice}</span>
          <button type="button" onClick={() => setNotice('')} className="text-emerald-600 hover:text-emerald-900">
            <X className="w-4 h-4" />
          </button>
        </div>
      )}

      {error && (
        <div className="px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold flex items-center justify-between gap-2">
          <span>⚠️ {error}</span>
          <button type="button" onClick={() => setError('')} className="text-rose-500 hover:text-rose-800">
            <X className="w-4 h-4" />
          </button>
        </div>
      )}

      {/* 3-Column Studio Workspace */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {/* LEFT COLUMN: Slide Deck Navigator */}
        <div className="lg:col-span-3 bg-slate-50 rounded-2xl border border-slate-200 p-3.5 space-y-3">
          <div className="flex items-center justify-between">
            <span className="text-xs font-extrabold uppercase tracking-wider text-ink-700">
              Danh sách câu ({slides.length})
            </span>
            <div className="flex items-center gap-1">
              <button
                type="button"
                onClick={handleSaveDeckLocal}
                className="px-2.5 py-1 rounded-lg bg-white border border-slate-200 hover:bg-indigo-50 hover:border-indigo-300 text-[11px] font-bold text-indigo-700 flex items-center gap-1"
                title="Lưu bộ câu hỏi này để dùng lại sau"
              >
                <Save className="w-3 h-3" /> Lưu đề
              </button>
              <button
                type="button"
                onClick={() => void exportKahootDeckToExcel(gameTitle, slides)}
                className="p-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-slate-600"
                title="Xuất bộ câu hỏi ra file Excel (.xlsx)"
              >
                <Download className="w-3.5 h-3.5" />
              </button>
            </div>
          </div>

          <div className="space-y-2 max-h-[420px] overflow-y-auto pr-1">
            {slides.map((s, idx) => {
              const isSelected = idx === safeIdx;
              const typeShort =
                s.type === 'SINGLE_CHOICE'
                  ? '1 Đáp án'
                  : s.type === 'MULTI_CHOICE'
                    ? 'Nhiều ĐA'
                    : s.type === 'TRUE_FALSE'
                      ? 'Đúng/Sai'
                      : s.type === 'NUMERICAL'
                        ? 'Tính số'
                        : 'Điền từ';
              return (
                <div
                  key={s.id}
                  onClick={() => setActiveIdx(idx)}
                  className={`group rounded-xl p-2.5 border cursor-pointer transition ${
                    isSelected
                      ? 'bg-white border-indigo-500 ring-2 ring-indigo-500/20 shadow-sm'
                      : 'bg-white/70 border-slate-200 hover:border-indigo-300'
                  }`}
                >
                  <div className="flex items-center justify-between gap-1 text-[11px] font-bold">
                    <span className="text-indigo-700 font-extrabold">
                      Câu {idx + 1} • {typeShort}
                    </span>
                    <div className="flex items-center gap-1">
                      {s.isDoublePoints && (
                        <span className="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-black">
                          x2
                        </span>
                      )}
                      <span className="text-slate-400">{s.timeLimitSec}s</span>
                    </div>
                  </div>
                  <p className="text-xs font-semibold text-ink-800 line-clamp-2 mt-1 min-h-[2rem]">
                    {s.content.trim() || <span className="italic text-slate-400">Chưa nhập nội dung...</span>}
                  </p>
                  <div
                    className="flex items-center justify-end gap-1 mt-1.5 pt-1.5 border-t border-slate-100"
                    onClick={(e) => e.stopPropagation()}
                  >
                    <button
                      type="button"
                      disabled={idx === 0}
                      onClick={() => moveSlide(idx, -1)}
                      className="p-1 rounded hover:bg-slate-100 text-slate-500 disabled:opacity-30"
                      title="Chuyển lên"
                    >
                      <ArrowUp className="w-3.5 h-3.5" />
                    </button>
                    <button
                      type="button"
                      disabled={idx === slides.length - 1}
                      onClick={() => moveSlide(idx, 1)}
                      className="p-1 rounded hover:bg-slate-100 text-slate-500 disabled:opacity-30"
                      title="Chuyển xuống"
                    >
                      <ArrowDown className="w-3.5 h-3.5" />
                    </button>
                    <button
                      type="button"
                      onClick={() => duplicateSlide(idx)}
                      className="p-1 rounded hover:bg-slate-100 text-slate-500"
                      title="Nhân bản câu này"
                    >
                      <Copy className="w-3.5 h-3.5" />
                    </button>
                    <button
                      type="button"
                      onClick={() => removeSlide(idx)}
                      className="p-1 rounded hover:bg-rose-50 text-rose-500"
                      title="Xóa câu này"
                    >
                      <Trash2 className="w-3.5 h-3.5" />
                    </button>
                  </div>
                </div>
              );
            })}
          </div>

          <div className="pt-2 border-t border-slate-200 space-y-2">
            <button
              type="button"
              onClick={() => addSlide('SINGLE_CHOICE')}
              className="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs flex items-center justify-center gap-1.5 shadow-sm transition"
            >
              <Plus className="w-4 h-4" /> Thêm câu Trắc nghiệm
            </button>
            <div className="grid grid-cols-2 gap-1.5">
              <button
                type="button"
                onClick={() => addSlide('TRUE_FALSE')}
                className="py-1.5 px-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-[11px] font-bold text-ink-700"
              >
                + Đúng / Sai
              </button>
              <button
                type="button"
                onClick={() => addSlide('MULTI_CHOICE')}
                className="py-1.5 px-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-[11px] font-bold text-ink-700"
              >
                + Nhiều đáp án
              </button>
              <button
                type="button"
                onClick={() => addSlide('FILL_IN_BLANK')}
                className="py-1.5 px-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-[11px] font-bold text-ink-700"
              >
                + Điền từ ngắn
              </button>
              <button
                type="button"
                onClick={() => addSlide('NUMERICAL')}
                className="py-1.5 px-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-[11px] font-bold text-ink-700"
              >
                + Tính toán số
              </button>
            </div>

            {onSaveToCourseBank && (
              <button
                type="button"
                onClick={() => {
                  if (!isOfficialInstructor) {
                    onRequireOfficialLogin?.();
                    return;
                  }
                  setSaveToBankOpen(true);
                }}
                className="w-full py-2 px-3 rounded-xl border border-indigo-200 bg-indigo-50/70 hover:bg-indigo-100 text-indigo-800 text-[11px] font-bold flex items-center justify-center gap-1.5 transition"
              >
                <BookOpen className="w-3.5 h-3.5" /> Lưu vào Ngân hàng Học phần
              </button>
            )}
          </div>
        </div>

        {/* CENTER COLUMN: Visual Kahoot Question Editor */}
        {currentQ && (
          <div className="lg:col-span-6 bg-slate-900 text-white rounded-3xl p-4 sm:p-6 shadow-xl space-y-4">
            {/* Slide Controls Bar */}
            <div className="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-800">
              <div className="flex flex-wrap items-center gap-2">
                <span className="px-2.5 py-1 rounded-lg bg-indigo-500/25 text-indigo-200 font-black text-xs">
                  Câu #{safeIdx + 1}
                </span>
                <select
                  value={currentQ.type}
                  onChange={(e) => handleChangeQuestionType(e.target.value as QuestionType)}
                  className="px-3 py-1.5 rounded-xl bg-slate-800 border border-slate-700 text-xs font-bold text-white focus:outline-none focus:ring-2 focus:ring-indigo-400"
                >
                  <option value="SINGLE_CHOICE">Trắc nghiệm — Chọn 1 đáp án đúng</option>
                  <option value="MULTI_CHOICE">Trắc nghiệm — Chọn nhiều đáp án</option>
                  <option value="TRUE_FALSE">Đúng hoặc Sai (True / False)</option>
                  <option value="FILL_IN_BLANK">Điền từ / Gõ đáp án ngắn</option>
                  <option value="NUMERICAL">Tính toán số (kèm sai số &amp; đơn vị)</option>
                </select>
              </div>

              <div className="flex items-center gap-2">
                <select
                  value={currentQ.timeLimitSec}
                  onChange={(e) =>
                    updateCurrentSlide({ timeLimitSec: Number(e.target.value) || 20 })
                  }
                  className="px-2.5 py-1.5 rounded-xl bg-slate-800 border border-slate-700 text-xs font-bold text-amber-300"
                  title="Thời gian suy nghĩ câu này"
                >
                  {[10, 15, 20, 25, 30, 45, 60, 90, 120].map((sec) => (
                    <option key={sec} value={sec}>
                      ⏱ {sec} giây
                    </option>
                  ))}
                </select>
                <button
                  type="button"
                  onClick={() => applyTimeToAll(currentQ.timeLimitSec)}
                  className="text-[11px] font-bold text-slate-400 hover:text-white underline"
                  title="Áp dụng mức thời gian này cho mọi câu trong bộ đề"
                >
                  Áp cho tất cả
                </button>
                <button
                  type="button"
                  onClick={() =>
                    updateCurrentSlide({ isDoublePoints: !currentQ.isDoublePoints })
                  }
                  className={`px-2.5 py-1.5 rounded-xl text-xs font-black flex items-center gap-1 border transition ${
                    currentQ.isDoublePoints
                      ? 'bg-amber-400 text-slate-950 border-amber-300 shadow'
                      : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700'
                  }`}
                >
                  <Star className="w-3.5 h-3.5 fill-current" /> x2 Điểm
                </button>
              </div>
            </div>

            {/* Question Content Card */}
            <div className="bg-white rounded-2xl p-4 text-slate-900 space-y-3 shadow-lg">
              <textarea
                rows={3}
                value={currentQ.content}
                onChange={(e) => updateCurrentSlide({ content: e.target.value })}
                placeholder="Gõ nội dung câu hỏi tại đây... (VD: Khi ngân hàng trung ương mua trái phiếu chính phủ, cung tiền thay đổi thế nào?)"
                className="w-full resize-none text-base sm:text-lg font-extrabold text-center text-slate-900 placeholder:text-slate-400 placeholder:font-semibold focus:outline-none"
              />

              {currentQ.imageUrl ? (
                <div className="relative rounded-xl overflow-hidden bg-slate-100 border border-slate-200 max-h-48 flex items-center justify-center">
                  <img
                    src={currentQ.imageUrl}
                    alt="Minh họa câu hỏi"
                    className="max-h-48 object-contain"
                  />
                  <button
                    type="button"
                    onClick={() => updateCurrentSlide({ imageUrl: undefined })}
                    className="absolute top-2 right-2 p-1.5 rounded-lg bg-slate-900/80 text-white hover:bg-rose-600 transition"
                    title="Gỡ ảnh"
                  >
                    <X className="w-4 h-4" />
                  </button>
                </div>
              ) : (
                <div className="flex items-center justify-center">
                  <button
                    type="button"
                    onClick={() => imageInputRef.current?.click()}
                    className="px-3 py-1.5 rounded-xl border border-dashed border-slate-300 hover:border-indigo-400 hover:bg-indigo-50 text-xs font-bold text-slate-500 hover:text-indigo-700 flex items-center gap-1.5 transition"
                  >
                    <ImagePlus className="w-3.5 h-3.5" /> Đính kèm ảnh / biểu đồ minh họa (tự động nén nhẹ)
                  </button>
                  <input
                    ref={imageInputRef}
                    type="file"
                    accept="image/*"
                    onChange={handleImagePicked}
                    className="hidden"
                  />
                </div>
              )}
            </div>

            {/* Answer Editor Area by Type */}
            {(currentQ.type === 'SINGLE_CHOICE' || currentQ.type === 'MULTI_CHOICE') && (
              <div className="space-y-2.5">
                <div className="flex items-center justify-between text-[11px] text-slate-300 font-bold px-1">
                  <span>
                    {currentQ.type === 'SINGLE_CHOICE'
                      ? 'Bấm vào vòng tròn bên phải ô màu để chọn 1 ĐÁP ÁN ĐÚNG:'
                      : 'Tích chọn TẤT CẢ các đáp án đúng:'}
                  </span>
                  <div className="flex items-center gap-2">
                    {(currentQ.options?.length ?? 0) < 6 && (
                      <button
                        type="button"
                        onClick={() => {
                          const cur = currentQ.options ?? [];
                          updateCurrentSlide({
                            options: [...cur, { id: `opt_${Date.now().toString(36)}`, text: '' }],
                          });
                        }}
                        className="text-indigo-300 hover:text-white underline"
                      >
                        + Thêm lựa chọn ({currentQ.options?.length ?? 0}/6)
                      </button>
                    )}
                  </div>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  {(currentQ.options ?? []).map((opt, oIdx) => {
                    const style = GAME_OPTION_STYLES[oIdx % GAME_OPTION_STYLES.length];
                    const isCorrect = (currentQ.correctOptionIds ?? []).includes(opt.id);
                    return (
                      <div
                        key={opt.id}
                        className={`${style.bg} rounded-2xl p-3 flex items-center gap-2.5 shadow-md transition ${
                          isCorrect ? 'ring-4 ring-white' : 'opacity-90'
                        }`}
                      >
                        <div className="w-9 h-9 rounded-xl bg-black/25 flex items-center justify-center font-black text-lg shrink-0">
                          {style.shape}
                        </div>
                        <input
                          type="text"
                          value={opt.text}
                          onChange={(e) => {
                            const nextOpts = (currentQ.options ?? []).map((item, ii) =>
                              ii === oIdx ? { ...item, text: e.target.value } : item,
                            );
                            updateCurrentSlide({ options: nextOpts });
                          }}
                          placeholder={`Nhập đáp án ${style.letter}...`}
                          className="flex-1 min-w-0 bg-transparent text-white placeholder:text-white/65 font-bold text-sm focus:outline-none"
                        />
                        <button
                          type="button"
                          onClick={() => {
                            if (currentQ.type === 'SINGLE_CHOICE') {
                              updateCurrentSlide({ correctOptionIds: [opt.id] });
                            } else {
                              const prev = currentQ.correctOptionIds ?? [];
                              const next = prev.includes(opt.id)
                                ? prev.filter((id) => id !== opt.id)
                                : [...prev, opt.id];
                              updateCurrentSlide({
                                correctOptionIds: next.length > 0 ? next : [opt.id],
                              });
                            }
                          }}
                          className={`w-8 h-8 rounded-full border-2 flex items-center justify-center shrink-0 transition ${
                            isCorrect
                              ? 'bg-emerald-400 border-white text-slate-950 scale-110 shadow'
                              : 'border-white/70 bg-black/20 text-transparent hover:bg-white/20'
                          }`}
                          title="Đánh dấu là đáp án đúng"
                        >
                          <Check className="w-4 h-4 stroke-[3]" />
                        </button>
                        {(currentQ.options?.length ?? 0) > 2 && (
                          <button
                            type="button"
                            onClick={() => {
                              const nextOpts = (currentQ.options ?? []).filter(
                                (_, ii) => ii !== oIdx,
                              );
                              const nextCorr = (currentQ.correctOptionIds ?? []).filter(
                                (id) => id !== opt.id,
                              );
                              updateCurrentSlide({
                                options: nextOpts,
                                correctOptionIds:
                                  nextCorr.length > 0 ? nextCorr : [nextOpts[0].id],
                              });
                            }}
                            className="text-white/60 hover:text-white p-0.5"
                            title="Xóa phương án này"
                          >
                            <X className="w-3.5 h-3.5" />
                          </button>
                        )}
                      </div>
                    );
                  })}
                </div>
              </div>
            )}

            {currentQ.type === 'TRUE_FALSE' && (
              <div className="space-y-3">
                {(currentQ.trueFalseItems?.length ?? 1) <= 1 ? (
                  <>
                    <div className="text-[11px] font-bold text-slate-300">
                      Chọn đáp án đúng cho nhận định phía trên:
                    </div>
                    <div className="grid grid-cols-2 gap-3">
                      {[
                        { label: 'ĐÚNG (True)', val: true, bg: 'bg-blue-600', shape: '◆' },
                        { label: 'SAI (False)', val: false, bg: 'bg-rose-600', shape: '▲' },
                      ].map((choice) => {
                        const active =
                          (currentQ.trueFalseItems?.[0]?.answer ?? true) === choice.val;
                        return (
                          <button
                            key={choice.label}
                            type="button"
                            onClick={() =>
                              updateCurrentSlide({
                                trueFalseItems: [
                                  {
                                    id: currentQ.trueFalseItems?.[0]?.id ?? 'tf_1',
                                    statement: currentQ.content || 'Nhận định',
                                    answer: choice.val,
                                  },
                                ],
                              })
                            }
                            className={`${choice.bg} py-5 rounded-2xl font-black text-lg flex items-center justify-center gap-2 transition ${
                              active ? 'ring-4 ring-white scale-[1.01]' : 'opacity-50 hover:opacity-80'
                            }`}
                          >
                            <span>{choice.shape}</span>
                            <span>{choice.label}</span>
                            {active && <Check className="w-5 h-5" />}
                          </button>
                        );
                      })}
                    </div>
                  </>
                ) : (
                  <div className="space-y-2">
                    <div className="text-xs font-bold text-indigo-200">
                      Câu Đúng/Sai nhiều ý ({currentQ.trueFalseItems?.length} mệnh đề):
                    </div>
                    {(currentQ.trueFalseItems ?? []).map((it, tIdx) => (
                      <div
                        key={it.id}
                        className="bg-slate-800 rounded-xl p-2.5 flex items-center gap-2"
                      >
                        <span className="text-xs font-black text-indigo-300">
                          {String.fromCharCode(97 + tIdx)})
                        </span>
                        <input
                          type="text"
                          value={it.statement}
                          onChange={(e) => {
                            const next = (currentQ.trueFalseItems ?? []).map((x, xi) =>
                              xi === tIdx ? { ...x, statement: e.target.value } : x,
                            );
                            updateCurrentSlide({ trueFalseItems: next });
                          }}
                          className="flex-1 bg-slate-900 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-white"
                        />
                        <button
                          type="button"
                          onClick={() => {
                            const next = (currentQ.trueFalseItems ?? []).map((x, xi) =>
                              xi === tIdx ? { ...x, answer: !x.answer } : x,
                            );
                            updateCurrentSlide({ trueFalseItems: next });
                          }}
                          className={`px-3 py-1.5 rounded-lg text-xs font-black ${
                            it.answer ? 'bg-blue-600 text-white' : 'bg-rose-600 text-white'
                          }`}
                        >
                          {it.answer ? 'ĐÚNG' : 'SAI'}
                        </button>
                      </div>
                    ))}
                  </div>
                )}
              </div>
            )}

            {(currentQ.type === 'FILL_IN_BLANK' || currentQ.type === 'ESSAY') && (
              <div className="bg-slate-800 border border-slate-700 rounded-2xl p-4 space-y-2">
                <label className="block text-xs font-bold text-amber-300">
                  Các đáp án từ khóa được chấp nhận đúng (cách nhau bằng dấu |, không phân biệt hoa thường):
                </label>
                <input
                  type="text"
                  value={
                    (currentQ.acceptedAnswers ?? []).join(' | ') ||
                    currentQ.sampleAnswer ||
                    ''
                  }
                  onChange={(e) =>
                    updateCurrentSlide({
                      acceptedAnswers: e.target.value.split('|').map((s) => s.trim()),
                      sampleAnswer: e.target.value,
                    })
                  }
                  placeholder="VD: cân bằng | điểm cân bằng | equilibrium"
                  className="w-full px-3.5 py-2.5 rounded-xl bg-white text-slate-900 font-bold text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
                />
                <p className="text-[11px] text-slate-400">
                  Mẹo: Bạn có thể gõ dấu <code className="text-indigo-300">___</code> trong câu hỏi để đánh dấu chỗ trống cho sinh viên dễ nhìn.
                </p>
              </div>
            )}

            {currentQ.type === 'NUMERICAL' && (
              <div className="bg-slate-800 border border-slate-700 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                  <label className="block text-[11px] font-bold text-amber-300 mb-1">
                    Đáp án số chuẩn *
                  </label>
                  <input
                    type="number"
                    step="any"
                    value={currentQ.expectedValue ?? 0}
                    onChange={(e) =>
                      updateCurrentSlide({ expectedValue: Number(e.target.value) })
                    }
                    className="w-full px-3 py-2 rounded-xl bg-white text-slate-900 font-black text-sm"
                  />
                </div>
                <div>
                  <label className="block text-[11px] font-bold text-slate-300 mb-1">
                    Sai số cho phép (±)
                  </label>
                  <input
                    type="number"
                    step="any"
                    min={0}
                    value={currentQ.tolerance ?? 0.01}
                    onChange={(e) =>
                      updateCurrentSlide({
                        tolerance: Math.max(0, Number(e.target.value) || 0),
                      })
                    }
                    className="w-full px-3 py-2 rounded-xl bg-white text-slate-900 font-bold text-sm"
                  />
                </div>
                <div>
                  <label className="block text-[11px] font-bold text-slate-300 mb-1">
                    Đơn vị tính (tùy chọn)
                  </label>
                  <input
                    type="text"
                    value={currentQ.numericalUnit ?? ''}
                    onChange={(e) => updateCurrentSlide({ numericalUnit: e.target.value })}
                    placeholder="VD: %, triệu đồng"
                    className="w-full px-3 py-2 rounded-xl bg-white text-slate-900 font-bold text-sm"
                  />
                </div>
              </div>
            )}

            {/* Explanation Note */}
            <div className="bg-slate-800/75 border border-slate-700/80 rounded-2xl p-3.5 space-y-1.5">
              <label className="block text-[11px] font-bold uppercase tracking-wider text-emerald-300">
                💡 Giải thích ngắn hiện ra sau khi hết giờ (Tùy chọn — giúp giảng bài nhanh)
              </label>
              <input
                type="text"
                value={currentQ.explanation ?? ''}
                onChange={(e) => updateCurrentSlide({ explanation: e.target.value })}
                placeholder="VD: Vì đường cầu dốc xuống nên khi cung tăng (dịch phải), giá cân bằng giảm và lượng cân bằng tăng..."
                className="w-full px-3 py-2 rounded-xl bg-slate-900/90 border border-slate-700 text-xs font-medium text-white placeholder:text-slate-500 focus:outline-none focus:border-emerald-400"
              />
            </div>
          </div>
        )}

        {/* RIGHT COLUMN: Launch & Arena Settings */}
        <div className="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-4 space-y-4 shadow-sm">
          <div className="text-xs font-extrabold uppercase tracking-wider text-indigo-700 flex items-center gap-1.5">
            <Sparkles className="w-4 h-4" /> Cấu hình Sân khấu &amp; Mở phòng
          </div>

          {/* Game Mode */}
          <div>
            <label className="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">
              Chế độ thi đấu
            </label>
            <div className="grid grid-cols-2 gap-1.5">
              <button
                type="button"
                onClick={() => setGameMode('CLASSIC')}
                className={`py-2 px-2.5 rounded-xl font-extrabold text-xs border transition ${
                  gameMode === 'CLASSIC'
                    ? 'bg-indigo-600 text-white border-indigo-600'
                    : 'bg-slate-50 text-ink-700 border-slate-200 hover:bg-slate-100'
                }`}
              >
                👤 Cá nhân
              </button>
              <button
                type="button"
                onClick={() => setGameMode('TEAM')}
                className={`py-2 px-2.5 rounded-xl font-extrabold text-xs border transition ${
                  gameMode === 'TEAM'
                    ? 'bg-violet-600 text-white border-violet-600'
                    : 'bg-slate-50 text-ink-700 border-slate-200 hover:bg-slate-100'
                }`}
              >
                <Users className="w-3.5 h-3.5 inline mr-1" />
                Theo Đội
              </button>
            </div>

            {gameMode === 'TEAM' && (
              <div className="mt-2.5 p-2.5 rounded-xl bg-violet-50/70 border border-violet-200 space-y-2">
                <div className="flex items-center justify-between text-[11px] font-bold text-violet-900">
                  <span>Tên các đội ({teamNames.length} đội):</span>
                  <div className="flex gap-1">
                    {[2, 3, 4, 6].map((cnt) => (
                      <button
                        key={cnt}
                        type="button"
                        onClick={() =>
                          setTeamNames((prev) =>
                            cnt <= prev.length
                              ? prev.slice(0, cnt)
                              : [
                                  ...prev,
                                  ...DEFAULT_TEAM_PRESET.slice(prev.length, cnt),
                                ],
                          )
                        }
                        className={`px-1.5 py-0.5 rounded text-[10px] font-black ${
                          teamNames.length === cnt
                            ? 'bg-violet-600 text-white'
                            : 'bg-white text-violet-700 border border-violet-200'
                        }`}
                      >
                        {cnt}
                      </button>
                    ))}
                  </div>
                </div>
                <div className="grid grid-cols-2 gap-1.5">
                  {teamNames.map((tn, ti) => (
                    <input
                      key={ti}
                      type="text"
                      value={tn}
                      onChange={(e) =>
                        setTeamNames((prev) =>
                          prev.map((x, xi) => (xi === ti ? e.target.value : x)),
                        )
                      }
                      placeholder={`Đội ${ti + 1}`}
                      className="px-2 py-1 rounded-lg border border-violet-200 bg-white text-xs font-bold text-ink-900"
                    />
                  ))}
                </div>
              </div>
            )}
          </div>

          {/* Music Theme */}
          <div>
            <div className="flex items-center justify-between mb-1.5">
              <label className="text-[11px] font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1">
                <Music className="w-3.5 h-3.5 text-indigo-500" /> Nhạc nền Sân khấu
              </label>
              <button
                type="button"
                onClick={() => void toggleMusicPreview()}
                className={`text-[11px] font-bold flex items-center gap-1 px-2 py-0.5 rounded-md ${
                  previewingMusic
                    ? 'bg-amber-100 text-amber-800'
                    : 'text-indigo-600 hover:bg-indigo-50'
                }`}
              >
                <Volume2 className="w-3 h-3" /> {previewingMusic ? 'Dừng thử' : 'Nghe thử'}
              </button>
            </div>
            <select
              value={musicTheme}
              onChange={(e) => {
                const next = e.target.value as GameMusicTheme;
                setMusicTheme(next);
                if (previewingMusic) {
                  startGameMusicByTheme(next, 'LOBBY');
                }
              }}
              className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-ink-900"
            >
              <option value="ENERGETIC">🔥 Sôi động (Kahoot Funky Groove)</option>
              <option value="TENSE">⚡ Kịch tính (Đấu trí / Ai Là Triệu Phú)</option>
              <option value="VIET_FOLK">🏮 Dân gian Việt (Trống hội &amp; Sáo trúc)</option>
            </select>
          </div>

          {/* Switches */}
          <div className="space-y-2 text-xs">
            <label className="flex items-start gap-2.5 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
              <input
                type="checkbox"
                checked={showQuestionOnPlayer}
                onChange={(e) => setShowQuestionOnPlayer(e.target.checked)}
                className="mt-0.5 h-4 w-4 accent-indigo-600"
              />
              <div>
                <div className="font-bold text-ink-900">Hiện đề &amp; đáp án trên máy SV</div>
                <div className="text-[11px] text-ink-500">
                  Khuyên bật để SV ngồi cuối lớp hoặc học Online đều đọc rõ.
                </div>
              </div>
            </label>

            <label className="flex items-start gap-2.5 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
              <input
                type="checkbox"
                checked={requireStudentCode}
                onChange={(e) => setRequireStudentCode(e.target.checked)}
                className="mt-0.5 h-4 w-4 accent-indigo-600"
              />
              <div>
                <div className="font-bold text-ink-900">Bắt buộc nhập MSSV</div>
                <div className="text-[11px] text-ink-500">
                  Bật nếu cần xuất Excel điểm danh hoặc cộng thẳng vào Sổ Điểm Lớp.
                </div>
              </div>
            </label>

            <label className="flex items-center gap-2.5 px-2.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
              <input
                type="checkbox"
                checked={shuffleBeforeLaunch}
                onChange={(e) => setShuffleBeforeLaunch(e.target.checked)}
                className="h-4 w-4 accent-indigo-600"
              />
              <span className="font-semibold text-ink-800 flex items-center gap-1">
                <Shuffle className="w-3.5 h-3.5 text-indigo-600" /> Đảo thứ tự câu khi mở phòng
              </span>
            </label>

            <label className="flex items-center gap-2.5 px-2.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
              <input
                type="checkbox"
                checked={doubleFinalQuestion}
                onChange={(e) => setDoubleFinalQuestion(e.target.checked)}
                className="h-4 w-4 accent-indigo-600"
              />
              <span className="font-semibold text-ink-800">Nhân đôi điểm câu cuối (x2)</span>
            </label>
          </div>

          <div className="space-y-2">
            <button
              type="button"
              disabled={savingQuiz || slides.length === 0}
              onClick={() => void handleSaveQuizToClass()}
              className="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-sm flex items-center justify-center gap-1.5 transition disabled:opacity-50"
            >
              <Save className="w-4 h-4" />
              {savingQuiz
                ? 'Đang lưu bài thi...'
                : activeQuizId
                  ? 'Cập nhật bài thi trong lớp'
                  : activeClassObj
                    ? `Lưu bài thi vào "${activeClassObj.name}"`
                    : 'Lưu bài thi vào Lớp học'}
            </button>

            <button
              type="button"
              disabled={launching || slides.length === 0}
              onClick={() => void handleLaunchGame()}
              className="w-full py-3.5 rounded-2xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 hover:from-indigo-500 hover:to-fuchsia-500 text-white font-black text-sm shadow-lg shadow-indigo-500/25 flex items-center justify-center gap-2 transition active:scale-[0.99] disabled:opacity-50"
            >
              <Play className="w-4 h-4 fill-current" />
              {launching ? 'Đang mở phòng...' : `Mở Phòng Kahoot (${slides.length} câu)`}
            </button>
          </div>
        </div>
      </div>

      {/* RECENT / SAVED ROOMS LIST */}
      <div className="pt-4 border-t border-slate-200 space-y-3">
        <div className="flex flex-wrap items-center justify-between gap-2">
          <div>
            <h3 className="text-sm font-extrabold text-ink-900">
              Lịch sử phòng Kahoot của bạn ({instructorGames.length})
            </h3>
            <p className="text-[11px] text-ink-500">
              Có thể vào lại màn hình Host, xem kết quả Podium, nạp lại bộ câu hỏi lên Studio hoặc bấm Chơi lại (cấp mã PIN mới cho lớp khác).
            </p>
          </div>
          <button
            type="button"
            onClick={() => void loadInstructorGames()}
            disabled={loadingGames}
            className="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-ink-700 hover:bg-slate-50 flex items-center gap-1.5"
          >
            <RefreshCw className={`w-3.5 h-3.5 ${loadingGames ? 'animate-spin' : ''}`} />
            Làm mới
          </button>
        </div>

        {instructorGames.length > 0 && (
          <div className="flex flex-wrap items-center gap-2 text-xs">
            <div className="relative flex-1 min-w-[200px]">
              <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
              <input
                value={gameSearch}
                onChange={(e) => {
                  setGameSearch(e.target.value);
                  setGamePage(1);
                }}
                placeholder="Tìm theo tên phòng game hoặc mã PIN..."
                className="w-full h-9 pl-8 pr-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-xs"
              />
            </div>
            {selectedClassId && (
              <select
                value={gameClassFilter}
                onChange={(e) => {
                  setGameClassFilter(e.target.value as 'ALL' | 'SELECTED_CLASS');
                  setGamePage(1);
                }}
                className="h-9 px-3 rounded-xl border border-slate-200 bg-white font-semibold"
              >
                <option value="ALL">Mọi lớp học</option>
                <option value="SELECTED_CLASS">
                  Chỉ lớp đang chọn ({activeClassObj?.name ?? ''})
                </option>
              </select>
            )}
            <select
              value={gameStateFilter}
              onChange={(e) => {
                setGameStateFilter(e.target.value as 'ALL' | 'ACTIVE' | 'ENDED');
                setGamePage(1);
              }}
              className="h-9 px-3 rounded-xl border border-slate-200 bg-white font-semibold"
            >
              <option value="ALL">Tất cả trạng thái ({instructorGames.length})</option>
              <option value="ACTIVE">Đang mở / Đang diễn ra</option>
              <option value="ENDED">Đã kết thúc</option>
            </select>
          </div>
        )}

        {instructorGames.length === 0 ? (
          <div className="p-5 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-ink-500">
            Chưa có phòng Kahoot nào được mở trên thiết bị/tài khoản này. Hãy soạn câu hỏi ở khung trên và bấm <strong>Mở Phòng Kahoot</strong>!
          </div>
        ) : filteredInstructorGames.length === 0 ? (
          <div className="p-5 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-ink-500">
            Không có phòng Kahoot nào khớp điều kiện lọc.
          </div>
        ) : (
          <div className="space-y-2">
            {pagedInstructorGames.pageItems.map((g) => (
              <div
                key={g.id}
                className="p-3.5 rounded-2xl border border-slate-200 bg-slate-50/60 flex flex-wrap items-center justify-between gap-3"
              >
                <div className="min-w-0">
                  <div className="flex items-center gap-2 flex-wrap">
                    <span className="font-extrabold text-sm text-ink-900 truncate">
                      {g.title}
                    </span>
                    <span className="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 font-mono font-bold text-[11px]">
                      PIN: {g.gamePin}
                    </span>
                    <span className="px-2 py-0.5 rounded-md bg-indigo-100 text-indigo-700 font-bold text-[11px]">
                      {g.gameMode === 'TEAM' ? 'Theo Đội' : 'Cá nhân'}
                    </span>
                    <span
                      className={`px-2 py-0.5 rounded-md font-bold text-[11px] ${
                        g.state === 'ENDED'
                          ? 'bg-slate-200 text-slate-700'
                          : g.state === 'LOBBY'
                            ? 'bg-emerald-100 text-emerald-700'
                            : 'bg-violet-100 text-violet-700'
                      }`}
                    >
                      {g.state === 'ENDED'
                        ? 'Đã kết thúc'
                        : g.state === 'LOBBY'
                          ? 'Đang chờ (Lobby)'
                          : 'Đang diễn ra'}
                    </span>
                  </div>
                  <div className="text-[11px] text-ink-500 mt-1">
                    {g.totalQuestions} câu hỏi • {g.playerCount} người chơi •{' '}
                    {new Date(g.createdAt).toLocaleString('vi-VN')}
                  </div>
                </div>

                <div className="flex flex-wrap items-center gap-1.5 shrink-0">
                  <button
                    type="button"
                    onClick={() => void handleLoadRoomIntoStudio(g)}
                    className="px-2.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-ink-700 text-xs font-bold flex items-center gap-1"
                    title="Nạp bộ câu hỏi của phòng này lên Studio để chỉnh sửa"
                  >
                    <Edit3 className="w-3.5 h-3.5" /> Sửa đề
                  </button>
                  <button
                    type="button"
                    disabled={replayingId === g.id}
                    onClick={() => void handleReplayRoom(g, false)}
                    className="px-2.5 py-2 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center gap-1"
                    title="Tạo phòng mới với Mã PIN mới từ bộ câu hỏi này"
                  >
                    <RotateCcw className="w-3.5 h-3.5" />
                    {replayingId === g.id ? 'Đang tạo...' : 'Chơi lại (PIN mới)'}
                  </button>
                  <Link
                    to={`/game/host/${g.id}`}
                    className="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold"
                  >
                    {g.state === 'ENDED' ? 'Xem Podium & Excel' : 'Màn hình Host'}
                  </Link>
                  <button
                    type="button"
                    onClick={() => void handleDeleteRoom(g)}
                    className="p-2 rounded-xl border border-rose-200 bg-white hover:bg-rose-50 text-rose-600"
                    title="Xóa phòng game này"
                  >
                    <Trash2 className="w-3.5 h-3.5" />
                  </button>
                </div>
              </div>
            ))}
            <PaginationBar
              currentPage={pagedInstructorGames.safePage}
              totalItems={filteredInstructorGames.length}
              pageSize={gamePageSize}
              onPageChange={setGamePage}
              onPageSizeChange={(size) => {
                setGamePageSize(size);
                setGamePage(1);
              }}
              pageSizeOptions={[6, 12, 24]}
              itemLabel="phòng game"
            />
          </div>
        )}
      </div>

      {/* MODAL 1: SMART TEXT PASTE */}
      {pasteModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
          <div className="bg-white rounded-3xl max-w-2xl w-full max-h-[90dvh] flex flex-col shadow-2xl overflow-hidden">
            <div className="px-5 py-3.5 bg-gradient-to-r from-amber-500 to-orange-500 text-slate-950 flex items-center justify-between">
              <div className="font-black text-base flex items-center gap-2">
                <ClipboardPaste className="w-5 h-5" /> Dán văn bản nhanh (Word / PDF / ChatGPT / Bảng Excel)
              </div>
              <button
                type="button"
                onClick={() => setPasteModalOpen(false)}
                className="p-1 rounded-xl hover:bg-black/10"
              >
                <X className="w-5 h-5" />
              </button>
            </div>
            <div className="p-5 overflow-y-auto space-y-3 text-xs text-ink-700">
              <div className="flex flex-wrap items-center justify-between gap-2 bg-amber-50 border border-amber-200 rounded-xl p-3">
                <div>
                  Đánh dấu đáp án đúng bằng dấu sao <code className="font-bold">*A.</code> ở đầu dòng hoặc ghi dòng <code className="font-bold">Đáp án: B</code> ở cuối câu. Hỗ trợ cả câu Đúng/Sai, Điền từ, Số &amp; Giải thích!
                </div>
                <button
                  type="button"
                  onClick={() => setPasteText(SAMPLE_PASTE_TEXT)}
                  className="px-2.5 py-1.5 rounded-lg bg-amber-500 text-slate-950 font-black shrink-0"
                >
                  Điền 3 câu mẫu thử
                </button>
              </div>

              <textarea
                rows={11}
                value={pasteText}
                onChange={(e) => setPasteText(e.target.value)}
                placeholder={SAMPLE_PASTE_TEXT}
                className="w-full p-3.5 rounded-2xl border border-slate-300 font-mono text-xs text-ink-900 focus:outline-none focus:ring-2 focus:ring-amber-500"
              />

              <div className="flex flex-wrap items-center justify-between gap-2 bg-slate-50 rounded-xl p-3 border border-slate-200">
                <span className="font-bold">
                  Nhận diện tự động:{' '}
                  <strong className="text-indigo-700">{pastePreview.questions.length} câu hỏi hợp lệ</strong>
                </span>
                <div className="flex items-center gap-2">
                  <label className="flex items-center gap-1 font-semibold cursor-pointer">
                    <input
                      type="radio"
                      checked={pasteMode === 'REPLACE'}
                      onChange={() => setPasteMode('REPLACE')}
                    />
                    Thay thế bộ đề hiện tại
                  </label>
                  <label className="flex items-center gap-1 font-semibold cursor-pointer">
                    <input
                      type="radio"
                      checked={pasteMode === 'APPEND'}
                      onChange={() => setPasteMode('APPEND')}
                    />
                    Nối thêm vào cuối
                  </label>
                </div>
              </div>
              {pastePreview.warnings.length > 0 && (
                <div className="text-[11px] text-amber-700 space-y-0.5">
                  {pastePreview.warnings.slice(0, 3).map((w, i) => (
                    <div key={i}>• {w}</div>
                  ))}
                </div>
              )}
            </div>
            <div className="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
              <button
                type="button"
                onClick={() => setPasteModalOpen(false)}
                className="px-4 py-2 rounded-xl font-bold text-xs text-slate-600 hover:bg-slate-200"
              >
                Đóng
              </button>
              <button
                type="button"
                disabled={pastePreview.questions.length === 0}
                onClick={handleConfirmPaste}
                className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs disabled:opacity-40"
              >
                Đưa {pastePreview.questions.length} câu vào Studio
              </button>
            </div>
          </div>
        </div>
      )}

      {/* MODAL 2: PULL FROM COURSE QUESTION BANK / EXAM */}
      {bankModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
          <div className="bg-white rounded-3xl max-w-xl w-full max-h-[90dvh] flex flex-col shadow-2xl overflow-hidden">
            <div className="px-5 py-3.5 bg-gradient-to-r from-indigo-600 to-violet-600 text-white flex items-center justify-between">
              <div className="font-black text-base flex items-center gap-2">
                <BookOpen className="w-5 h-5" /> Lấy câu hỏi từ Ngân hàng Học phần / Đề thi
              </div>
              <button
                type="button"
                onClick={() => setBankModalOpen(false)}
                className="p-1 rounded-xl hover:bg-white/20"
              >
                <X className="w-5 h-5" />
              </button>
            </div>
            <div className="p-5 overflow-y-auto space-y-4 text-xs text-ink-800">
              {courses.length === 0 ? (
                <div className="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                  <p className="font-bold text-ink-900">
                    Tài khoản của bạn chưa có Học phần nào trong Ngân hàng câu hỏi.
                  </p>
                  <p className="text-ink-600">
                    Bạn vẫn có thể soạn câu hỏi trực tiếp ngay ngoài Kahoot Studio, hoặc tạo nhanh Học phần đầu tiên tại đây:
                  </p>
                  {onCreateCourseQuick && isOfficialInstructor && (
                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-2">
                      <input
                        value={newCourseCode}
                        onChange={(e) => setNewCourseCode(e.target.value.toUpperCase())}
                        placeholder="Mã HP (VD: ECO101)"
                        className="px-3 py-2 rounded-xl border border-slate-300 font-bold"
                      />
                      <input
                        value={newCourseName}
                        onChange={(e) => setNewCourseName(e.target.value)}
                        placeholder="Tên Học phần..."
                        className="sm:col-span-2 px-3 py-2 rounded-xl border border-slate-300 font-bold"
                      />
                      <button
                        type="button"
                        disabled={creatingCourse || !newCourseCode.trim() || !newCourseName.trim()}
                        onClick={async () => {
                          setCreatingCourse(true);
                          const created = await onCreateCourseQuick(
                            newCourseCode.trim(),
                            newCourseName.trim(),
                          );
                          setCreatingCourse(false);
                          if (created) {
                            setBankCourseId(created.id);
                            setSaveBankCourseId(created.id);
                            setNewCourseCode('');
                            setNewCourseName('');
                          }
                        }}
                        className="sm:col-span-3 py-2 rounded-xl bg-indigo-600 text-white font-bold disabled:opacity-40"
                      >
                        {creatingCourse ? 'Đang tạo...' : '+ Tạo Học phần mới'}
                      </button>
                    </div>
                  )}
                </div>
              ) : (
                <>
                  <div>
                    <label className="block font-bold text-slate-500 uppercase mb-1">
                      Chọn Học phần
                    </label>
                    <select
                      value={bankCourseId}
                      onChange={(e) => {
                        setBankCourseId(e.target.value);
                        setBankChapter('ALL');
                      }}
                      className="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold"
                    >
                      {courses.map((c) => (
                        <option key={c.id} value={c.id}>
                          {c.code} — {c.name}
                        </option>
                      ))}
                    </select>
                  </div>

                  <div className="grid grid-cols-2 gap-2">
                    <button
                      type="button"
                      onClick={() => setBankSourceType('COURSE')}
                      className={`py-2 rounded-xl font-bold border ${
                        bankSourceType === 'COURSE'
                          ? 'bg-indigo-600 text-white border-indigo-600'
                          : 'bg-slate-50 border-slate-200'
                      }`}
                    >
                      Lọc theo Chương / Độ khó
                    </button>
                    <button
                      type="button"
                      disabled={bankCourseExams.length === 0}
                      onClick={() => {
                        setBankSourceType('EXAM');
                        if (!bankExamId && bankCourseExams[0]) {
                          setBankExamId(bankCourseExams[0].id);
                        }
                      }}
                      className={`py-2 rounded-xl font-bold border disabled:opacity-40 ${
                        bankSourceType === 'EXAM'
                          ? 'bg-indigo-600 text-white border-indigo-600'
                          : 'bg-slate-50 border-slate-200'
                      }`}
                    >
                      Theo Ma trận Đề thi ({bankCourseExams.length})
                    </button>
                  </div>

                  {bankSourceType === 'EXAM' ? (
                    <div>
                      <label className="block font-bold text-slate-500 uppercase mb-1">
                        Chọn Đề thi
                      </label>
                      <select
                        value={bankExamId}
                        onChange={(e) => setBankExamId(e.target.value)}
                        className="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold"
                      >
                        {bankCourseExams.map((ex) => (
                          <option key={ex.id} value={ex.id}>
                            {ex.title} (PIN {ex.roomPin})
                          </option>
                        ))}
                      </select>
                    </div>
                  ) : (
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                      <div>
                        <label className="block font-bold text-slate-500 uppercase mb-1">
                          Chương
                        </label>
                        <select
                          value={bankChapter}
                          onChange={(e) => setBankChapter(e.target.value)}
                          className="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold"
                        >
                          <option value="ALL">Tất cả chương ({bankCourseQuestions.length} câu)</option>
                          {bankChapters.map((ch) => (
                            <option key={ch} value={ch}>
                              {ch}
                            </option>
                          ))}
                        </select>
                      </div>
                      <div>
                        <label className="block font-bold text-slate-500 uppercase mb-1">
                          Độ khó
                        </label>
                        <select
                          value={bankDifficulty}
                          onChange={(e) =>
                            setBankDifficulty(e.target.value as 'ALL' | DifficultyLevel)
                          }
                          className="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold"
                        >
                          <option value="ALL">Mọi mức độ khó</option>
                          <option value="EASY">Dễ (Easy)</option>
                          <option value="MEDIUM">Trung bình (Medium)</option>
                          <option value="HARD">Khó (Hard)</option>
                        </select>
                      </div>
                    </div>
                  )}

                  <div>
                    <label className="block font-bold text-slate-500 uppercase mb-1.5">
                      Số lượng câu muốn bốc vào Game
                    </label>
                    <div className="flex flex-wrap gap-1.5">
                      {[5, 10, 15, 20, 30, 0].map((lim) => (
                        <button
                          key={lim}
                          type="button"
                          onClick={() => setBankLimit(lim)}
                          className={`px-3 py-1.5 rounded-xl font-bold border ${
                            bankLimit === lim
                              ? 'bg-violet-600 text-white border-violet-600'
                              : 'bg-slate-50 border-slate-200'
                          }`}
                        >
                          {lim === 0 ? 'Tất cả' : `${lim} câu`}
                        </button>
                      ))}
                    </div>
                  </div>

                  <div className="flex flex-wrap gap-4">
                    <label className="flex items-center gap-2 font-semibold cursor-pointer">
                      <input
                        type="checkbox"
                        checked={bankShuffle}
                        onChange={(e) => setBankShuffle(e.target.checked)}
                        className="accent-indigo-600"
                      />
                      Bốc &amp; tráo ngẫu nhiên
                    </label>
                    <label className="flex items-center gap-2 font-semibold cursor-pointer">
                      <input
                        type="checkbox"
                        checked={bankFlattenTf}
                        onChange={(e) => setBankFlattenTf(e.target.checked)}
                        className="accent-indigo-600"
                      />
                      Tách cụm Đúng/Sai nhiều ý thành câu lẻ
                    </label>
                  </div>

                  <div className="p-3 rounded-xl bg-indigo-50 border border-indigo-200 font-bold text-indigo-900">
                    Số câu hỏi sẵn sàng nạp vào Studio: <strong>{bankFilteredPreview.length} câu</strong> (hỗ trợ cả Điền từ khuyết, Tính số, Đúng/Sai &amp; Tự luận ngắn)
                  </div>
                </>
              )}
            </div>
            <div className="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-wrap justify-end gap-2">
              <button
                type="button"
                onClick={() => setBankModalOpen(false)}
                className="px-4 py-2 rounded-xl font-bold text-xs text-slate-600 hover:bg-slate-200"
              >
                Đóng
              </button>
              <button
                type="button"
                disabled={bankFilteredPreview.length === 0}
                onClick={() => handlePullFromBank('APPEND')}
                className="px-4 py-2 rounded-xl border border-indigo-300 bg-white text-indigo-700 font-bold text-xs disabled:opacity-40"
              >
                + Nối thêm vào bộ đề
              </button>
              <button
                type="button"
                disabled={bankFilteredPreview.length === 0}
                onClick={() => handlePullFromBank('REPLACE')}
                className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs disabled:opacity-40"
              >
                Thay thế bằng {bankFilteredPreview.length} câu này
              </button>
            </div>
          </div>
        </div>
      )}

      {/* MODAL 3: SAVED KAHOOT DECKS */}
      {savedDecksModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
          <div className="bg-white rounded-3xl max-w-lg w-full max-h-[85dvh] flex flex-col shadow-2xl overflow-hidden">
            <div className="px-5 py-3.5 bg-gradient-to-r from-pink-600 to-rose-600 text-white flex items-center justify-between">
              <div className="font-black text-base flex items-center gap-2">
                <FolderHeart className="w-5 h-5" /> Kho Bộ đề Kahoot đã lưu ({savedDecks.length})
              </div>
              <button
                type="button"
                onClick={() => setSavedDecksModalOpen(false)}
                className="p-1 rounded-xl hover:bg-white/20"
              >
                <X className="w-5 h-5" />
              </button>
            </div>
            <div className="p-5 overflow-y-auto space-y-2.5 text-xs">
              {savedDecks.length === 0 ? (
                <div className="p-6 text-center text-slate-500">
                  Chưa có bộ đề nào được lưu. Hãy bấm nút <strong>Lưu đề</strong> ở cột trái để cất bộ câu hỏi dùng cho nhiều lớp!
                </div>
              ) : (
                savedDecks.map((d) => (
                  <div
                    key={d.id}
                    className="p-3.5 rounded-2xl border border-slate-200 bg-slate-50 flex items-center justify-between gap-3"
                  >
                    <div className="min-w-0">
                      <div className="font-extrabold text-sm text-ink-900 truncate">{d.title}</div>
                      <div className="text-[11px] text-ink-500 mt-0.5">
                        {d.questions.length} câu hỏi • Lưu lúc{' '}
                        {new Date(d.updatedAt).toLocaleString('vi-VN')}
                      </div>
                    </div>
                    <div className="flex items-center gap-1.5 shrink-0">
                      <button
                        type="button"
                        onClick={() => {
                          setActiveDeckId(d.id);
                          setGameTitle(d.title);
                          setMusicTheme(d.musicTheme ?? 'ENERGETIC');
                          setSlides(d.questions);
                          setActiveIdx(0);
                          setSavedDecksModalOpen(false);
                          notify(`Đã mở bộ đề "${d.title}"!`);
                        }}
                        className="px-3 py-1.5 rounded-xl bg-indigo-600 text-white font-bold"
                      >
                        Nạp đề
                      </button>
                      <button
                        type="button"
                        onClick={() => {
                          deleteGameDeckTemplate(d.id);
                          setSavedDecks(readSavedGameDecks());
                        }}
                        className="p-1.5 rounded-xl text-rose-600 hover:bg-rose-50"
                      >
                        <Trash2 className="w-4 h-4" />
                      </button>
                    </div>
                  </div>
                ))
              )}
            </div>
          </div>
        </div>
      )}

      {/* MODAL 4: SAVE BACK TO OFFICIAL COURSE BANK */}
      {saveToBankOpen && onSaveToCourseBank && (
        <div className="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
          <div className="bg-white rounded-3xl max-w-md w-full shadow-2xl overflow-hidden">
            <div className="px-5 py-3.5 bg-indigo-600 text-white flex items-center justify-between">
              <span className="font-black text-sm">Lưu bộ câu hỏi vào Ngân hàng Học phần</span>
              <button type="button" onClick={() => setSaveToBankOpen(false)}>
                <X className="w-4 h-4" />
              </button>
            </div>
            <div className="p-5 space-y-3 text-xs">
              {courses.length === 0 && onCreateCourseQuick ? (
                <div className="space-y-2">
                  <p className="font-bold text-ink-800">Tạo Học phần mới để lưu bộ câu hỏi này:</p>
                  <input
                    value={newCourseCode}
                    onChange={(e) => setNewCourseCode(e.target.value.toUpperCase())}
                    placeholder="Mã học phần (VD: ECO101)"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold"
                  />
                  <input
                    value={newCourseName}
                    onChange={(e) => setNewCourseName(e.target.value)}
                    placeholder="Tên học phần (VD: Kinh tế Vi mô)"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold"
                  />
                  <button
                    type="button"
                    disabled={creatingCourse || !newCourseCode.trim() || !newCourseName.trim()}
                    onClick={async () => {
                      setCreatingCourse(true);
                      const c = await onCreateCourseQuick(newCourseCode.trim(), newCourseName.trim());
                      setCreatingCourse(false);
                      if (c) setSaveBankCourseId(c.id);
                    }}
                    className="w-full py-2 rounded-xl bg-indigo-600 text-white font-bold"
                  >
                    + Tạo Học phần
                  </button>
                </div>
              ) : (
                <>
                  <div>
                    <label className="block font-bold text-slate-500 uppercase mb-1">
                      Học phần đích
                    </label>
                    <select
                      value={saveBankCourseId}
                      onChange={(e) => setSaveBankCourseId(e.target.value)}
                      className="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold"
                    >
                      {courses.map((c) => (
                        <option key={c.id} value={c.id}>
                          {c.code} — {c.name}
                        </option>
                      ))}
                    </select>
                  </div>
                  <div>
                    <label className="block font-bold text-slate-500 uppercase mb-1">
                      Tên Chương / Chủ đề
                    </label>
                    <input
                      type="text"
                      value={saveBankChapter}
                      onChange={(e) => setSaveBankChapter(e.target.value)}
                      className="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold"
                    />
                  </div>
                </>
              )}
            </div>
            <div className="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
              <button
                type="button"
                onClick={() => setSaveToBankOpen(false)}
                className="px-4 py-2 rounded-xl font-bold text-xs text-slate-600"
              >
                Hủy
              </button>
              <button
                type="button"
                disabled={!saveBankCourseId}
                onClick={() => {
                  const valid = validateSlides();
                  if (!valid || !saveBankCourseId) return;
                  const converted = convertSnapshotsToCourseQuestions(
                    valid,
                    saveBankCourseId,
                    saveBankChapter.trim() || 'Kahoot Live Quiz',
                  );
                  onSaveToCourseBank(
                    saveBankCourseId,
                    saveBankChapter.trim() || 'Kahoot Live Quiz',
                    converted,
                  );
                  setSaveToBankOpen(false);
                  notify(`Đã lưu ${converted.length} câu hỏi vào Ngân hàng Học phần!`);
                }}
                className="px-5 py-2 rounded-xl bg-indigo-600 text-white font-black text-xs disabled:opacity-40"
              >
                Lưu {slides.length} câu vào Ngân hàng
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
