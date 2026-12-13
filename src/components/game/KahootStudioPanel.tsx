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
import { useTranslation } from '../../i18n';
import { PaginationBar, paginateSlice } from '../common/PaginationBar';
import { InfoHint } from '../common/InfoHint';

type TranslateFn = <T>(variants: { vi: T; en: T; zh?: T }) => T;

const DEFAULT_TEAM_PRESET_ITEMS: Array<{ vi: string; en: string; zh: string }> = [
  { vi: 'Đội Đỏ', en: 'Red Team', zh: '红队' },
  { vi: 'Đội Xanh', en: 'Blue Team', zh: '蓝队' },
  { vi: 'Đội Vàng', en: 'Gold Team', zh: '黄队' },
  { vi: 'Đội Lục', en: 'Green Team', zh: '绿队' },
  { vi: 'Đội Tím', en: 'Purple Team', zh: '紫队' },
  { vi: 'Đội Cam', en: 'Orange Team', zh: '橙队' },
  { vi: 'Đội Hồng', en: 'Pink Team', zh: '粉队' },
  { vi: 'Đội Lam', en: 'Cyan Team', zh: '青队' },
];

const SAMPLE_PASTE_TEXT_MAP = {
  vi: `Câu 1: Khi giá của chính hàng hóa X tăng lên (các yếu tố khác không đổi), điều gì xảy ra?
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
Giải thích: Tại điểm cân bằng, lượng cung bằng lượng cầu (Qs = Qd) và không có sức ép thay đổi giá.`,
  en: `Question 1: When the price of good X itself increases (ceteris paribus), what happens?
*A. The quantity demanded of good X decreases (movement along the demand curve)
B. The demand curve for good X shifts to the left
C. The quantity supplied of good X decreases
D. The supply curve shifts to the right
Explanation: A change in the good's own price only causes movement along the demand curve, without shifting the demand curve.

Question 2: In a perfectly competitive market, a firm maximizes profit at the output level where P = MC.
Answer: True
Explanation: Since a perfectly competitive firm is a price taker, MR = P, so the MR = MC condition becomes P = MC.

Question 3: The intersection of the supply and demand curves determines the ___ state of the market. [x2]
Answer: equilibrium | market equilibrium
Explanation: At the equilibrium point, quantity supplied equals quantity demanded (Qs = Qd) and there is no pressure for price to change.`,
  zh: `1. 当商品 X 自身的价格上涨（其他条件不变）时，会发生什么？
*A. 商品 X 的需求量减少（沿需求曲线移动）
B. 商品 X 的需求曲线向左移动
C. 商品 X 的供给量减少
D. 供给曲线向右移动
Explanation: 商品自身价格变化只会引起沿需求曲线的移动，不会使需求曲线发生平移。

2. 在完全竞争市场中，企业在 P = MC 的产量水平下实现利润最大化。
Answer: True
Explanation: 由于完全竞争企业是价格接受者，MR = P，因此 MR = MC 的条件变为 P = MC。

3. 供给曲线与需求曲线的交点决定了市场的 ___ 状态。[x2]
Answer: 均衡 | 市场均衡
Explanation: 在均衡点处，供给量等于需求量（Qs = Qd），市场不存在价格变动的压力。`,
};

function createStarterQuestion(
  type: QuestionType = 'SINGLE_CHOICE',
  idx = 1,
  tx?: TranslateFn,
): GameQuestionSnapshot {
  const tr: TranslateFn = tx ?? ((v) => v.vi);
  const id = `kq_${Date.now().toString(36)}_${idx}_${Math.random().toString(36).slice(2, 5)}`;
  if (type === 'TRUE_FALSE') {
    return {
      id,
      sourceQuestionId: id,
      type: 'TRUE_FALSE',
      content:
        idx === 1
          ? tr({
              vi: 'Trong ngắn hạn, khi chi phí cố định (FC) tăng thì chi phí biên (MC) cũng tăng theo.',
              en: 'In the short run, when fixed cost (FC) increases, marginal cost (MC) also increases.',
              zh: '在短期内，当固定成本（FC）增加时，边际成本（MC）也会随之增加。',
            })
          : '',
      timeLimitSec: 15,
      trueFalseItems: [
        {
          id: 'tf_1',
          statement: tr({
            vi: 'Nhận định Đúng hay Sai',
            en: 'True or False statement',
            zh: '判断正误陈述',
          }),
          answer: false,
        },
      ],
      explanation:
        idx === 1
          ? tr({
              vi: 'Sai. Chi phí biên MC chỉ phụ thuộc vào sự thay đổi của chi phí biến đổi (VC), không phụ thuộc FC.',
              en: 'False. Marginal cost (MC) depends only on changes in variable cost (VC), not fixed cost (FC).',
              zh: '错误。边际成本（MC）仅取决于变动成本（VC）的变化，与固定成本（FC）无关。',
            })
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
          ? tr({
              vi: 'Trạng thái mà lượng cung bằng đúng lượng cầu trên thị trường gọi là điểm ___.',
              en: 'The state where quantity supplied equals quantity demanded in a market is called the ___ point.',
              zh: '市场上供给量恰好等于需求量的状态称为___点。',
            })
          : '',
      timeLimitSec: 25,
      acceptedAnswers:
        idx === 1
          ? tr({
              vi: ['cân bằng', 'can bang'],
              en: ['equilibrium', 'market equilibrium'],
              zh: ['均衡', '市场均衡'],
            })
          : [''],
      sampleAnswer:
        idx === 1
          ? tr({
              vi: 'cân bằng',
              en: 'equilibrium',
              zh: '均衡',
            })
          : '',
    };
  }
  if (type === 'NUMERICAL') {
    return {
      id,
      sourceQuestionId: id,
      type: 'NUMERICAL',
      content:
        idx === 1
          ? tr({
              vi: 'Cho hàm cầu Qd = 120 - 2P và hàm cung Qs = 30 + P. Giá cân bằng P* bằng bao nhiêu?',
              en: 'Given demand Qd = 120 - 2P and supply Qs = 30 + P, what is the equilibrium price P*?',
              zh: '已知需求函数 Qd = 120 - 2P，供给函数 Qs = 30 + P。均衡价格 P* 是多少？',
            })
          : '',
      timeLimitSec: 35,
      expectedValue: idx === 1 ? 30 : 0,
      tolerance: 0.01,
      numericalUnit:
        idx === 1
          ? tr({
              vi: 'nghìn đồng',
              en: 'USD',
              zh: '元',
            })
          : '',
      explanation: idx === 1 ? '120 - 2P = 30 + P => 3P = 90 => P* = 30.' : '',
    };
  }
  return {
    id,
    sourceQuestionId: id,
    type,
    content:
      idx === 1
        ? tr({
            vi: 'Yếu tố nào sau đây làm đường cầu hàng hóa thông thường dịch chuyển sang phải?',
            en: 'Which of the following shifts the demand curve for a normal good to the right?',
            zh: '下列哪项因素会使正常商品的需求曲线向右移动？',
          })
        : '',
    timeLimitSec: type === 'MULTI_CHOICE' ? 25 : 20,
    options:
      idx === 1
        ? [
            {
              id: 'opt_1',
              text: tr({
                vi: 'Thu nhập của người tiêu dùng tăng lên',
                en: 'Consumer income increases',
                zh: '消费者收入增加',
              }),
            },
            {
              id: 'opt_2',
              text: tr({
                vi: 'Giá của chính hàng hóa đó giảm xuống',
                en: 'The price of the good itself decreases',
                zh: '该商品自身的价格下降',
              }),
            },
            {
              id: 'opt_3',
              text: tr({
                vi: 'Giá hàng hóa bổ sung tăng mạnh',
                en: 'The price of a complementary good rises sharply',
                zh: '互补品价格大幅上涨',
              }),
            },
            {
              id: 'opt_4',
              text: tr({
                vi: 'Chi phí sản xuất đầu vào giảm',
                en: 'Input production costs decrease',
                zh: '投入生产成本下降',
              }),
            },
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
        ? tr({
            vi: 'Thu nhập tăng làm tăng cầu ở mọi mức giá đối với hàng hóa thông thường, dịch chuyển đường cầu sang phải.',
            en: 'Higher income increases demand for a normal good at every price level, shifting the demand curve to the right.',
            zh: '收入增加会提高正常商品在各价格水平下的需求量，从而使需求曲线向右移动。',
          })
        : '',
  };
}

async function compressImageFileToDataUrl(
  file: File,
  msgs?: { readErr: string; emptyErr: string; formatErr: string },
): Promise<string> {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onerror = () => reject(new Error(msgs?.readErr ?? 'Cannot read image file.'));
    reader.onload = () => {
      const src = typeof reader.result === 'string' ? reader.result : '';
      if (!src) {
        reject(new Error(msgs?.emptyErr ?? 'Image data is empty.'));
        return;
      }
      const img = new Image();
      img.onerror = () => reject(new Error(msgs?.formatErr ?? 'Invalid image format.'));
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
  const { tx, intlLocale } = useTranslation();
  const navigate = useNavigate();

  const defaultTeamPreset = useMemo(
    () => DEFAULT_TEAM_PRESET_ITEMS.map((item) => tx(item)),
    [tx],
  );

  const [gameTitle, setGameTitle] = useState(
    () =>
      initialDeck?.title ||
      (selectedCourse
        ? `Kahoot: ${selectedCourse.name}`
        : tx({
            vi: 'Đấu trường Kahoot Live',
            en: 'Kahoot Live Arena',
            zh: 'Kahoot 实时竞技场',
          })),
  );
  const [slides, setSlides] = useState<GameQuestionSnapshot[]>(() =>
    initialDeck?.questions && initialDeck.questions.length > 0
      ? initialDeck.questions
      : [createStarterQuestion('SINGLE_CHOICE', 1, tx)],
  );
  const [activeIdx, setActiveIdx] = useState(0);

  // Room settings
  const [gameMode, setGameMode] = useState<GameMode>('CLASSIC');
  const [teamNames, setTeamNames] = useState<string[]>(() =>
    DEFAULT_TEAM_PRESET_ITEMS.slice(0, 4).map((item) => tx(item)),
  );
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
  const [saveBankChapter, setSaveBankChapter] = useState(() =>
    tx({ vi: 'Kahoot Ôn Tập', en: 'Kahoot Review', zh: 'Kahoot 复习' }),
  );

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
            : [
                {
                  id: 'tf_1',
                  statement:
                    currentQ.content ||
                    tx({ vi: 'Nhận định', en: 'Statement', zh: '陈述' }),
                  answer: true,
                },
              ],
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
    const fresh = createStarterQuestion(type, slides.length + 1, tx);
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
      setSlides([createStarterQuestion('SINGLE_CHOICE', 2, tx)]);
      setActiveIdx(0);
      return;
    }
    setSlides((prev) => prev.filter((_, i) => i !== idx));
    setActiveIdx((cur) => Math.max(0, cur >= idx ? cur - 1 : cur));
  };

  const applyTimeToAll = (sec: number) => {
    setSlides((prev) => prev.map((s) => ({ ...s, timeLimitSec: sec })));
    notify(
      tx({
        vi: `Đã áp dụng ${sec} giây cho toàn bộ ${slides.length} câu hỏi.`,
        en: `Applied ${sec}s to all ${slides.length} questions.`,
        zh: `已将 ${sec} 秒应用到全部 ${slides.length} 道题目。`,
      }),
    );
  };

  const handleImagePicked = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    e.target.value = '';
    if (!file) return;
    try {
      const dataUrl = await compressImageFileToDataUrl(file, {
        readErr: tx({
          vi: 'Không thể đọc file ảnh.',
          en: 'Unable to read image file.',
          zh: '无法读取图片文件。',
        }),
        emptyErr: tx({
          vi: 'Dữ liệu ảnh trống.',
          en: 'Image data is empty.',
          zh: '图片数据为空。',
        }),
        formatErr: tx({
          vi: 'Định dạng ảnh không hợp lệ.',
          en: 'Invalid image format.',
          zh: '图片格式无效。',
        }),
      });
      updateCurrentSlide({ imageUrl: dataUrl });
      setError('');
    } catch (err) {
      setError(
        err instanceof Error
          ? err.message
          : tx({
              vi: 'Không thể xử lý ảnh minh họa.',
              en: 'Unable to process illustration image.',
              zh: '无法处理插图。',
            }),
      );
    }
  };

  const handleExcelPicked = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    e.target.value = '';
    if (!file) return;
    try {
      const { questions: imported, warnings } = await parseKahootExcelFile(file, 20);
      if (imported.length === 0) {
        setError(
          warnings[0] ??
            tx({
              vi: 'Không tìm thấy câu hỏi hợp lệ trong file Excel.',
              en: 'No valid questions found in the Excel file.',
              zh: '在 Excel 文件中未找到有效题目。',
            }),
        );
        return;
      }
      const isOnlyBlankStarter =
        slides.length === 1 && !slides[0].content.trim();
      setSlides((prev) => (isOnlyBlankStarter ? imported : [...prev, ...imported]));
      setActiveIdx(isOnlyBlankStarter ? 0 : slides.length);
      setError('');
      notify(
        tx({
          vi: `Đã nhập thành công ${imported.length} câu hỏi từ Excel${warnings.length > 0 ? ` (${warnings.length} lưu ý)` : ''}!`,
          en: `Successfully imported ${imported.length} questions from Excel${warnings.length > 0 ? ` (${warnings.length} notices)` : ''}!`,
          zh: `已成功从 Excel 导入 ${imported.length} 道题目${warnings.length > 0 ? `（${warnings.length} 条提示）` : ''}！`,
        }),
      );
    } catch {
      setError(
        tx({
          vi: 'Không đọc được file Excel. Vui lòng dùng định dạng .xlsx hoặc tải file mẫu.',
          en: 'Unable to read Excel file. Please use .xlsx format or download the template.',
          zh: '无法读取 Excel 文件。请使用 .xlsx 格式或下载模板文件。',
        }),
      );
    }
  };

  const pastePreview = useMemo(
    () => (pasteText.trim() ? parseKahootSmartText(pasteText, 20) : { questions: [], warnings: [] }),
    [pasteText],
  );

  const handleConfirmPaste = () => {
    if (pastePreview.questions.length === 0) {
      setError(
        pastePreview.warnings[0] ??
          tx({
            vi: 'Chưa nhận diện được câu hỏi nào từ văn bản.',
            en: 'No questions recognized from the pasted text.',
            zh: '未能从文本中识别出任何题目。',
          }),
      );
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
    notify(
      tx({
        vi: `Đã đưa ${pastePreview.questions.length} câu hỏi vào Kahoot Studio!`,
        en: `Added ${pastePreview.questions.length} questions to Kahoot Studio!`,
        zh: `已将 ${pastePreview.questions.length} 道题目导入 Kahoot Studio！`,
      }),
    );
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
        a.localeCompare(b, intlLocale),
      ),
    [bankCourseQuestions, intlLocale],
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
      setError(
        tx({
          vi: 'Không có câu hỏi nào thỏa điều kiện lọc.',
          en: 'No questions match the filter criteria.',
          zh: '没有符合筛选条件的题目。',
        }),
      );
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
    notify(
      tx({
        vi: `Đã nạp ${built.length} câu hỏi từ Ngân hàng vào Studio!`,
        en: `Loaded ${built.length} questions from the Bank into Studio!`,
        zh: `已从题库加载 ${built.length} 道题目到 Studio！`,
      }),
    );
  };

  const handleSaveDeckLocal = () => {
    const valid = validateSlides();
    if (!valid) return;
    const saved = saveGameDeckTemplate({
      id: activeDeckId || undefined,
      title:
        gameTitle.trim() ||
        tx({ vi: 'Bộ đề Kahoot', en: 'Kahoot Deck', zh: 'Kahoot 题组' }),
      musicTheme,
      questions: valid,
    });
    setActiveDeckId(saved.id);
    setSavedDecks(readSavedGameDecks());
    notify(
      tx({
        vi: `Đã lưu bộ đề "${saved.title}" (${valid.length} câu) vào Kho Bộ đề Mẫu!`,
        en: `Saved deck "${saved.title}" (${valid.length} Qs) to Saved Decks!`,
        zh: `已将题组“${saved.title}”（${valid.length} 题）保存到题组库！`,
      }),
    );
  };

  const validateSlides = (): GameQuestionSnapshot[] | null => {
    setError('');
    const cleaned: GameQuestionSnapshot[] = [];
    for (let i = 0; i < slides.length; i += 1) {
      const s = slides[i];
      const content = s.content.trim();
      if (!content) {
        setError(
          tx({
            vi: `Câu hỏi #${i + 1} chưa nhập nội dung đề bài.`,
            en: `Question #${i + 1} is missing its prompt text.`,
            zh: `第 #${i + 1} 题尚未输入题干内容。`,
          }),
        );
        setActiveIdx(i);
        return null;
      }
      if (s.type === 'SINGLE_CHOICE' || s.type === 'MULTI_CHOICE') {
        const nonEmptyOpts = (s.options ?? [])
          .map((o) => ({ id: o.id, text: o.text.trim() }))
          .filter((o) => o.text !== '');
        if (nonEmptyOpts.length < 2) {
          setError(
            tx({
              vi: `Câu hỏi #${i + 1} cần ít nhất 2 phương án trả lời không để trống.`,
              en: `Question #${i + 1} needs at least 2 non-empty answer choices.`,
              zh: `第 #${i + 1} 题至少需要 2 个非空选项。`,
            }),
          );
          setActiveIdx(i);
          return null;
        }
        const validIds = new Set(nonEmptyOpts.map((o) => o.id));
        const corr = (s.correctOptionIds ?? []).filter((id) => validIds.has(id));
        if (corr.length === 0) {
          setError(
            tx({
              vi: `Câu hỏi #${i + 1} chưa đánh dấu đáp án đúng.`,
              en: `Question #${i + 1} has no correct answer marked.`,
              zh: `第 #${i + 1} 题尚未标记正确答案。`,
            }),
          );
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
          setError(
            tx({
              vi: `Câu hỏi #${i + 1} cần nhập giá trị đáp án số hợp lệ.`,
              en: `Question #${i + 1} needs a valid numeric answer.`,
              zh: `第 #${i + 1} 题需要输入有效的数值答案。`,
            }),
          );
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
          setError(
            tx({
              vi: `Câu hỏi #${i + 1} cần ít nhất 1 đáp án từ khóa đúng.`,
              en: `Question #${i + 1} needs at least 1 accepted keyword answer.`,
              zh: `第 #${i + 1} 题至少需要 1 个有效关键词答案。`,
            }),
          );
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
      title:
        gameTitle.trim() ||
        tx({ vi: 'Bài thi Kahoot mới', en: 'New Kahoot Quiz', zh: '新建 Kahoot 测验' }),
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
      setError(
        res.error ??
          tx({
            vi: 'Không thể lưu bài thi vào lớp.',
            en: 'Unable to save quiz to class.',
            zh: '无法将测验保存到班级。',
          }),
      );
      return null;
    }

    setActiveQuizId(res.quiz.id);
    setSelectedClassId(targetClassId);
    await loadClassesAndQuizzes(targetClassId);
    const clsName = kahootClasses.find((c) => c.id === targetClassId)?.name;
    notify(
      activeQuizId
        ? tx({
            vi: `Đã cập nhật bài thi "${res.quiz.title}" (${cleaned.length} câu)!`,
            en: `Updated quiz "${res.quiz.title}" (${cleaned.length} Qs)!`,
            zh: `已更新测验“${res.quiz.title}”（${cleaned.length} 题）！`,
          })
        : tx({
            vi: `Đã lưu bài thi "${res.quiz.title}" vào lớp${clsName ? ` "${clsName}"` : ''}!`,
            en: `Saved quiz "${res.quiz.title}" to class${clsName ? ` "${clsName}"` : ''}!`,
            zh: `已将测验“${res.quiz.title}”保存到班级${clsName ? `“${clsName}”` : ''}！`,
          }),
    );
    return res.quiz.id;
  };

  const handleCreateNewQuizInClass = (classId: string) => {
    setSelectedClassId(classId);
    setActiveQuizId('');
    const cls = kahootClasses.find((c) => c.id === classId);
    const existingCount = kahootQuizzes.filter((q) => q.classId === classId).length;
    setGameTitle(
      cls
        ? tx({
            vi: `Bài ${existingCount + 1} — ${cls.name}`,
            en: `Quiz ${existingCount + 1} — ${cls.name}`,
            zh: `测验 ${existingCount + 1} — ${cls.name}`,
          })
        : tx({
            vi: `Bài thi Kahoot #${existingCount + 1}`,
            en: `Kahoot Quiz #${existingCount + 1}`,
            zh: `Kahoot 测验 #${existingCount + 1}`,
          }),
    );
    setSlides([createStarterQuestion('SINGLE_CHOICE', 1, tx)]);
    setActiveIdx(0);
    setError('');
    notify(
      tx({
        vi: 'Đã tạo khung bài thi mới! Hãy soạn câu hỏi rồi bấm "Lưu bài thi vào lớp".',
        en: 'Created a new quiz draft! Author your questions then click "Save Quiz to Class".',
        zh: '已创建新测验草稿！请编辑题目后点击“保存测验到班级”。',
      }),
    );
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
        : [createStarterQuestion('SINGLE_CHOICE', 1, tx)],
    );
    setActiveIdx(0);
    setError('');
    notify(
      tx({
        vi: `Đang mở bài thi "${quiz.title}" (${quiz.questionsSnapshot.length} câu) trong Studio.`,
        en: `Opened quiz "${quiz.title}" (${quiz.questionsSnapshot.length} Qs) in Studio.`,
        zh: `已在 Studio 中打开测验“${quiz.title}”（${quiz.questionsSnapshot.length} 题）。`,
      }),
    );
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
      setError(
        tx({
          vi: 'Chế độ Theo Đội cần ít nhất 2 tên đội.',
          en: 'Team Mode requires at least 2 team names.',
          zh: '团队模式至少需要 2 个队伍名称。',
        }),
      );
      return;
    }

    let linkedQuizId = activeQuizId;
    if (selectedClassId && activeQuizId) {
      const savedId = await handleSaveQuizToClass(selectedClassId);
      if (savedId) linkedQuizId = savedId;
    }

    setLaunching(true);
    const res = await createLiveGame({
      title:
        gameTitle.trim() ||
        tx({
          vi: 'Đấu trường Kahoot Live',
          en: 'Kahoot Live Arena',
          zh: 'Kahoot 实时竞技场',
        }),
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
      setError(
        res.error ??
          tx({
            vi: 'Không thể mở phòng Kahoot. Vui lòng thử lại.',
            en: 'Unable to open Kahoot room. Please try again.',
            zh: '无法开启 Kahoot 房间，请重试。',
          }),
      );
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
      setError(
        res.error ??
          tx({
            vi: 'Không thể mở lại phòng chơi này.',
            en: 'Unable to replay this game room.',
            zh: '无法重开此游戏房间。',
          }),
      );
      return;
    }
    navigate(`/game/host/${res.sessionId}`);
  };

  const handleLoadRoomIntoStudio = async (g: GameListItem) => {
    const res = await fetchGameSessionDeck(g.id);
    if (!res.ok || !res.deck) {
      setError(
        res.error ??
          tx({
            vi: 'Không tải được bộ đề của phòng chơi này.',
            en: 'Unable to load the deck for this game room.',
            zh: '无法加载此游戏房间的题组。',
          }),
      );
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
    notify(
      tx({
        vi: `Đã nạp ${res.deck.questionsSnapshot.length} câu hỏi từ phòng "${g.title}" lên Studio!`,
        en: `Loaded ${res.deck.questionsSnapshot.length} questions from room "${g.title}" into Studio!`,
        zh: `已将房间“${g.title}”中的 ${res.deck.questionsSnapshot.length} 道题目加载到 Studio！`,
      }),
    );
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const handleDeleteRoom = async (g: GameListItem) => {
    if (
      !window.confirm(
        tx({
          vi: `Xóa vĩnh viễn phòng Kahoot "${g.title}" (PIN ${g.gamePin})?`,
          en: `Permanently delete Kahoot room "${g.title}" (PIN ${g.gamePin})?`,
          zh: `确定永久删除 Kahoot 房间“${g.title}”（PIN ${g.gamePin}）吗？`,
        }),
      )
    )
      return;
    const ok = await deleteLiveGame(g.id);
    if (ok) {
      setInstructorGames((prev) => prev.filter((x) => x.id !== g.id));
      notify(tx({ vi: 'Đã xóa phòng game.', en: 'Game room deleted.', zh: '已删除游戏房间。' }));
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
              title={tx({
                vi: 'Cách tổ chức Đấu trường Kahoot Live',
                en: 'How to Host Kahoot Live Arena',
                zh: '如何组织 Kahoot 实时竞技场',
              })}
              text={tx({
                vi: '• Soạn câu hỏi trực tiếp, dán nhanh từ Word/ChatGPT, nhập Excel hoặc bốc từ Ngân hàng môn học.\n• Chọn chế độ Cá nhân hoặc Theo Đội, bấm "Mở Phòng Kahoot" để chiếu mã PIN & QR cho sinh viên vào /play thi đua.',
                en: '• Author questions directly, quick-paste from Word/ChatGPT, import Excel, or pull from the Course Question Bank.\n• Pick Solo or Team Mode, then click "Launch Kahoot Room" to display the PIN & QR code so students can join at /play.',
                zh: '• 可直接编写题目、从 Word/ChatGPT 快速粘贴、导入 Excel 或从课程题库抽题。\n• 选择个人或团队模式，点击“开启 Kahoot 房间”即可展示 PIN 码与二维码供学生进入 /play 参赛。',
              })}
            />
            {activeClassObj && (
              <span className="px-2 py-0.5 rounded-md bg-white/15 text-white normal-case tracking-normal font-bold">
                🏫 {activeClassObj.name} •{' '}
                {activeQuizId
                  ? tx({ vi: 'Đang sửa bài thi', en: 'Editing quiz', zh: '正在编辑测验' })
                  : tx({ vi: 'Bài thi mới', en: 'New quiz', zh: '新测验' })}
              </span>
            )}
          </div>
          <div className="mt-2 flex flex-wrap items-center gap-2.5">
            <input
              type="text"
              value={gameTitle}
              onChange={(e) => setGameTitle(e.target.value)}
              placeholder={tx({
                vi: 'Nhập tên trò chơi Kahoot...',
                en: 'Enter Kahoot game title...',
                zh: '输入 Kahoot 游戏标题...',
              })}
              className="flex-1 min-w-[220px] max-w-md px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 focus:bg-white focus:text-slate-900 border border-white/20 font-extrabold text-sm sm:text-base placeholder:text-indigo-200/70 focus:outline-none focus:ring-2 focus:ring-amber-400 transition"
            />
            <span className="px-3 py-1.5 rounded-xl bg-indigo-500/30 border border-indigo-400/30 text-xs font-extrabold">
              {tx({
                vi: `${slides.length} câu hỏi`,
                en: `${slides.length} ${slides.length === 1 ? 'question' : 'questions'}`,
                zh: `${slides.length} 道题`,
              })}
            </span>
          </div>
        </div>

        <div className="flex flex-wrap items-center gap-2">
          <button
            type="button"
            onClick={() => setPasteModalOpen(true)}
            className="px-3 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-black flex items-center gap-1.5 shadow-sm transition"
          >
            <ClipboardPaste className="w-3.5 h-3.5" />{' '}
            {tx({
              vi: 'Dán nhanh (Word / AI)',
              en: 'Quick Paste (Word / AI)',
              zh: '快速粘贴 (Word / AI)',
            })}
          </button>

          <button
            type="button"
            onClick={() => excelInputRef.current?.click()}
            className="px-3 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-black flex items-center gap-1.5 shadow-sm transition"
          >
            <Upload className="w-3.5 h-3.5" />{' '}
            {tx({ vi: 'Nhập Excel', en: 'Import Excel', zh: '导入 Excel' })}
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
            title={tx({
              vi: 'Tải file Excel mẫu dành cho Kahoot',
              en: 'Download Kahoot sample Excel template',
              zh: '下载 Kahoot Excel 示例模板',
            })}
          >
            <FileSpreadsheet className="w-3.5 h-3.5 text-emerald-300" />{' '}
            {tx({ vi: 'Mẫu Excel', en: 'Excel Template', zh: 'Excel 模板' })}
          </button>

          {(courses.length > 0 || onCreateCourseQuick) && (
            <button
              type="button"
              onClick={() => setBankModalOpen(true)}
              className="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold flex items-center gap-1.5 border border-white/15 transition"
            >
              <BookOpen className="w-3.5 h-3.5 text-sky-300" />{' '}
              {tx({
                vi: `Lấy từ Ngân hàng (${allQuestions.length})`,
                en: `From Bank (${allQuestions.length})`,
                zh: `从题库导入 (${allQuestions.length})`,
              })}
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
            <FolderHeart className="w-3.5 h-3.5 text-pink-300" />{' '}
            {tx({
              vi: `Kho đề lưu (${savedDecks.length})`,
              en: `Saved Decks (${savedDecks.length})`,
              zh: `已存题组 (${savedDecks.length})`,
            })}
          </button>

          <Link
            to="/play"
            target="_blank"
            rel="noreferrer"
            className="px-3 py-2 rounded-xl bg-indigo-500/30 hover:bg-indigo-500/50 text-indigo-100 text-xs font-bold border border-indigo-400/30 transition"
          >
            {tx({
              vi: 'Trang SV (/play) ↗',
              en: 'Student Join (/play) ↗',
              zh: '学生端 (/play) ↗',
            })}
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
              {tx({
                vi: `Danh sách câu (${slides.length})`,
                en: `Question List (${slides.length})`,
                zh: `题目列表 (${slides.length})`,
              })}
            </span>
            <div className="flex items-center gap-1">
              <button
                type="button"
                onClick={handleSaveDeckLocal}
                className="px-2.5 py-1 rounded-lg bg-white border border-slate-200 hover:bg-indigo-50 hover:border-indigo-300 text-[11px] font-bold text-indigo-700 flex items-center gap-1"
                title={tx({
                  vi: 'Lưu bộ câu hỏi này để dùng lại sau',
                  en: 'Save this deck to reuse later',
                  zh: '保存此题组以便日后复用',
                })}
              >
                <Save className="w-3 h-3" /> {tx({ vi: 'Lưu đề', en: 'Save Deck', zh: '保存题组' })}
              </button>
              <button
                type="button"
                onClick={() => void exportKahootDeckToExcel(gameTitle, slides)}
                className="p-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-slate-600"
                title={tx({
                  vi: 'Xuất bộ câu hỏi ra file Excel (.xlsx)',
                  en: 'Export question deck to Excel (.xlsx)',
                  zh: '将题组导出为 Excel (.xlsx)',
                })}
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
                  ? tx({ vi: '1 Đáp án', en: 'Single', zh: '单选' })
                  : s.type === 'MULTI_CHOICE'
                    ? tx({ vi: 'Nhiều ĐA', en: 'Multi', zh: '多选' })
                    : s.type === 'TRUE_FALSE'
                      ? tx({ vi: 'Đúng/Sai', en: 'T/F', zh: '判断' })
                      : s.type === 'NUMERICAL'
                        ? tx({ vi: 'Tính số', en: 'Numeric', zh: '数值' })
                        : tx({ vi: 'Điền từ', en: 'Blank', zh: '填空' });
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
                      {tx({ vi: `Câu ${idx + 1}`, en: `Q${idx + 1}`, zh: `第 ${idx + 1} 题` })} •{' '}
                      {typeShort}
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
                    {s.content.trim() || (
                      <span className="italic text-slate-400">
                        {tx({
                          vi: 'Chưa nhập nội dung...',
                          en: 'No question text yet...',
                          zh: '尚未输入题干...',
                        })}
                      </span>
                    )}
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
                      title={tx({ vi: 'Chuyển lên', en: 'Move up', zh: '上移' })}
                    >
                      <ArrowUp className="w-3.5 h-3.5" />
                    </button>
                    <button
                      type="button"
                      disabled={idx === slides.length - 1}
                      onClick={() => moveSlide(idx, 1)}
                      className="p-1 rounded hover:bg-slate-100 text-slate-500 disabled:opacity-30"
                      title={tx({ vi: 'Chuyển xuống', en: 'Move down', zh: '下移' })}
                    >
                      <ArrowDown className="w-3.5 h-3.5" />
                    </button>
                    <button
                      type="button"
                      onClick={() => duplicateSlide(idx)}
                      className="p-1 rounded hover:bg-slate-100 text-slate-500"
                      title={tx({ vi: 'Nhân bản câu này', en: 'Duplicate this question', zh: '复制此题' })}
                    >
                      <Copy className="w-3.5 h-3.5" />
                    </button>
                    <button
                      type="button"
                      onClick={() => removeSlide(idx)}
                      className="p-1 rounded hover:bg-rose-50 text-rose-500"
                      title={tx({ vi: 'Xóa câu này', en: 'Delete this question', zh: '删除此题' })}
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
              <Plus className="w-4 h-4" />{' '}
              {tx({ vi: 'Thêm câu Trắc nghiệm', en: 'Add Multiple Choice', zh: '添加单选题' })}
            </button>
            <div className="grid grid-cols-2 gap-1.5">
              <button
                type="button"
                onClick={() => addSlide('TRUE_FALSE')}
                className="py-1.5 px-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-[11px] font-bold text-ink-700"
              >
                {tx({ vi: '+ Đúng / Sai', en: '+ True / False', zh: '+ 判断题' })}
              </button>
              <button
                type="button"
                onClick={() => addSlide('MULTI_CHOICE')}
                className="py-1.5 px-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-[11px] font-bold text-ink-700"
              >
                {tx({ vi: '+ Nhiều đáp án', en: '+ Multi-Select', zh: '+ 多选题' })}
              </button>
              <button
                type="button"
                onClick={() => addSlide('FILL_IN_BLANK')}
                className="py-1.5 px-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-[11px] font-bold text-ink-700"
              >
                {tx({ vi: '+ Điền từ ngắn', en: '+ Fill in Blank', zh: '+ 填空题' })}
              </button>
              <button
                type="button"
                onClick={() => addSlide('NUMERICAL')}
                className="py-1.5 px-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-[11px] font-bold text-ink-700"
              >
                {tx({ vi: '+ Tính toán số', en: '+ Numerical', zh: '+ 数值计算' })}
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
                <BookOpen className="w-3.5 h-3.5" />{' '}
                {tx({
                  vi: 'Lưu vào Ngân hàng Học phần',
                  en: 'Save to Course Bank',
                  zh: '保存到课程题库',
                })}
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
                  {tx({
                    vi: `Câu #${safeIdx + 1}`,
                    en: `Question #${safeIdx + 1}`,
                    zh: `第 #${safeIdx + 1} 题`,
                  })}
                </span>
                <select
                  value={currentQ.type}
                  onChange={(e) => handleChangeQuestionType(e.target.value as QuestionType)}
                  className="px-3 py-1.5 rounded-xl bg-slate-800 border border-slate-700 text-xs font-bold text-white focus:outline-none focus:ring-2 focus:ring-indigo-400"
                >
                  <option value="SINGLE_CHOICE">
                    {tx({
                      vi: 'Trắc nghiệm — Chọn 1 đáp án đúng',
                      en: 'Multiple Choice — Single Correct Answer',
                      zh: '选择题 — 单项选择',
                    })}
                  </option>
                  <option value="MULTI_CHOICE">
                    {tx({
                      vi: 'Trắc nghiệm — Chọn nhiều đáp án',
                      en: 'Multiple Choice — Multiple Correct Answers',
                      zh: '选择题 — 多项选择',
                    })}
                  </option>
                  <option value="TRUE_FALSE">
                    {tx({
                      vi: 'Đúng hoặc Sai (True / False)',
                      en: 'True or False',
                      zh: '判断题（对 / 错）',
                    })}
                  </option>
                  <option value="FILL_IN_BLANK">
                    {tx({
                      vi: 'Điền từ / Gõ đáp án ngắn',
                      en: 'Fill in the Blank / Short Answer',
                      zh: '填空题 / 简答关键词',
                    })}
                  </option>
                  <option value="NUMERICAL">
                    {tx({
                      vi: 'Tính toán số (kèm sai số & đơn vị)',
                      en: 'Numerical (with tolerance & unit)',
                      zh: '数值计算（含容差与单位）',
                    })}
                  </option>
                </select>
              </div>

              <div className="flex items-center gap-2">
                <select
                  value={currentQ.timeLimitSec}
                  onChange={(e) =>
                    updateCurrentSlide({ timeLimitSec: Number(e.target.value) || 20 })
                  }
                  className="px-2.5 py-1.5 rounded-xl bg-slate-800 border border-slate-700 text-xs font-bold text-amber-300"
                  title={tx({
                    vi: 'Thời gian suy nghĩ câu này',
                    en: 'Time limit for this question',
                    zh: '本题作答限时',
                  })}
                >
                  {[10, 15, 20, 25, 30, 45, 60, 90, 120].map((sec) => (
                    <option key={sec} value={sec}>
                      ⏱ {tx({ vi: `${sec} giây`, en: `${sec}s`, zh: `${sec} 秒` })}
                    </option>
                  ))}
                </select>
                <button
                  type="button"
                  onClick={() => applyTimeToAll(currentQ.timeLimitSec)}
                  className="text-[11px] font-bold text-slate-400 hover:text-white underline"
                  title={tx({
                    vi: 'Áp dụng mức thời gian này cho mọi câu trong bộ đề',
                    en: 'Apply this time limit to every question in the deck',
                    zh: '将此时间限制应用到题组中的所有题目',
                  })}
                >
                  {tx({ vi: 'Áp cho tất cả', en: 'Apply to all', zh: '应用到全部' })}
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
                  <Star className="w-3.5 h-3.5 fill-current" />{' '}
                  {tx({ vi: 'x2 Điểm', en: '2x Points', zh: '双倍积分' })}
                </button>
              </div>
            </div>

            {/* Question Content Card */}
            <div className="bg-white rounded-2xl p-4 text-slate-900 space-y-3 shadow-lg">
              <textarea
                rows={3}
                value={currentQ.content}
                onChange={(e) => updateCurrentSlide({ content: e.target.value })}
                placeholder={tx({
                  vi: 'Gõ nội dung câu hỏi tại đây... (VD: Khi ngân hàng trung ương mua trái phiếu chính phủ, cung tiền thay đổi thế nào?)',
                  en: 'Type your question here... (e.g. When the central bank buys government bonds, how does the money supply change?)',
                  zh: '在此输入题目内容...（例如：当中央银行购买政府债券时，货币供给会如何变化？）',
                })}
                className="w-full resize-none text-base sm:text-lg font-extrabold text-center text-slate-900 placeholder:text-slate-400 placeholder:font-semibold focus:outline-none"
              />

              {currentQ.imageUrl ? (
                <div className="relative rounded-xl overflow-hidden bg-slate-100 border border-slate-200 max-h-48 flex items-center justify-center">
                  <img
                    src={currentQ.imageUrl}
                    alt={tx({ vi: 'Minh họa câu hỏi', en: 'Question illustration', zh: '题目插图' })}
                    className="max-h-48 object-contain"
                  />
                  <button
                    type="button"
                    onClick={() => updateCurrentSlide({ imageUrl: undefined })}
                    className="absolute top-2 right-2 p-1.5 rounded-lg bg-slate-900/80 text-white hover:bg-rose-600 transition"
                    title={tx({ vi: 'Gỡ ảnh', en: 'Remove image', zh: '移除图片' })}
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
                    <ImagePlus className="w-3.5 h-3.5" />{' '}
                    {tx({
                      vi: 'Đính kèm ảnh / biểu đồ minh họa (tự động nén nhẹ)',
                      en: 'Attach image / chart (auto-compressed)',
                      zh: '添加图片 / 图表说明（自动压缩）',
                    })}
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
                      ? tx({
                          vi: 'Bấm vào vòng tròn bên phải ô màu để chọn 1 ĐÁP ÁN ĐÚNG:',
                          en: 'Click the circle on the right of a colored card to mark 1 CORRECT ANSWER:',
                          zh: '点击色块右侧圆圈以标记 1 个正确答案：',
                        })
                      : tx({
                          vi: 'Tích chọn TẤT CẢ các đáp án đúng:',
                          en: 'Check ALL correct answers:',
                          zh: '勾选所有正确答案：',
                        })}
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
                        {tx({
                          vi: `+ Thêm lựa chọn (${currentQ.options?.length ?? 0}/6)`,
                          en: `+ Add option (${currentQ.options?.length ?? 0}/6)`,
                          zh: `+ 添加选项 (${currentQ.options?.length ?? 0}/6)`,
                        })}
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
                          placeholder={tx({
                            vi: `Nhập đáp án ${style.letter}...`,
                            en: `Enter option ${style.letter}...`,
                            zh: `输入选项 ${style.letter}...`,
                          })}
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
                          title={tx({
                            vi: 'Đánh dấu là đáp án đúng',
                            en: 'Mark as correct answer',
                            zh: '标记为正确答案',
                          })}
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
                            title={tx({
                              vi: 'Xóa phương án này',
                              en: 'Remove this option',
                              zh: '删除此选项',
                            })}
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
                      {tx({
                        vi: 'Chọn đáp án đúng cho nhận định phía trên:',
                        en: 'Select the correct answer for the statement above:',
                        zh: '为上方陈述选择正确答案：',
                      })}
                    </div>
                    <div className="grid grid-cols-2 gap-3">
                      {[
                        {
                          label: tx({ vi: 'ĐÚNG (True)', en: 'TRUE', zh: '正确 (True)' }),
                          val: true,
                          bg: 'bg-blue-600',
                          shape: '◆',
                        },
                        {
                          label: tx({ vi: 'SAI (False)', en: 'FALSE', zh: '错误 (False)' }),
                          val: false,
                          bg: 'bg-rose-600',
                          shape: '▲',
                        },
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
                                    statement:
                                      currentQ.content ||
                                      tx({ vi: 'Nhận định', en: 'Statement', zh: '陈述' }),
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
                      {tx({
                        vi: `Câu Đúng/Sai nhiều ý (${currentQ.trueFalseItems?.length} mệnh đề):`,
                        en: `Multi-statement True/False (${currentQ.trueFalseItems?.length} items):`,
                        zh: `多项判断题（${currentQ.trueFalseItems?.length} 条陈述）：`,
                      })}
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
                          {it.answer
                            ? tx({ vi: 'ĐÚNG', en: 'TRUE', zh: '正确' })
                            : tx({ vi: 'SAI', en: 'FALSE', zh: '错误' })}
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
                  {tx({
                    vi: 'Các đáp án từ khóa được chấp nhận đúng (cách nhau bằng dấu |, không phân biệt hoa thường):',
                    en: 'Accepted keyword answers (separated by |, case-insensitive):',
                    zh: '可接受的关键词答案（用 | 分隔，不区分大小写）：',
                  })}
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
                  placeholder={tx({
                    vi: 'VD: cân bằng | điểm cân bằng | equilibrium',
                    en: 'e.g. equilibrium | market equilibrium',
                    zh: '例如：均衡 | 市场均衡 | equilibrium',
                  })}
                  className="w-full px-3.5 py-2.5 rounded-xl bg-white text-slate-900 font-bold text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
                />
                <p className="text-[11px] text-slate-400">
                  {tx({
                    vi: 'Mẹo: Bạn có thể gõ dấu',
                    en: 'Tip: Type',
                    zh: '提示：您可以在题目中输入',
                  })}{' '}
                  <code className="text-indigo-300">___</code>{' '}
                  {tx({
                    vi: 'trong câu hỏi để đánh dấu chỗ trống cho sinh viên dễ nhìn.',
                    en: 'inside the question prompt to mark the blank clearly for students.',
                    zh: '来标记填空位置，方便学生查看。',
                  })}
                </p>
              </div>
            )}

            {currentQ.type === 'NUMERICAL' && (
              <div className="bg-slate-800 border border-slate-700 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                  <label className="block text-[11px] font-bold text-amber-300 mb-1">
                    {tx({
                      vi: 'Đáp án số chuẩn *',
                      en: 'Exact Numeric Answer *',
                      zh: '标准数值答案 *',
                    })}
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
                    {tx({
                      vi: 'Sai số cho phép (±)',
                      en: 'Allowed Tolerance (±)',
                      zh: '允许误差 (±)',
                    })}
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
                    {tx({
                      vi: 'Đơn vị tính (tùy chọn)',
                      en: 'Unit (optional)',
                      zh: '计量单位（可选）',
                    })}
                  </label>
                  <input
                    type="text"
                    value={currentQ.numericalUnit ?? ''}
                    onChange={(e) => updateCurrentSlide({ numericalUnit: e.target.value })}
                    placeholder={tx({
                      vi: 'VD: %, triệu đồng',
                      en: 'e.g. %, USD, units',
                      zh: '例如：%、万元、件',
                    })}
                    className="w-full px-3 py-2 rounded-xl bg-white text-slate-900 font-bold text-sm"
                  />
                </div>
              </div>
            )}

            {/* Explanation Note */}
            <div className="bg-slate-800/75 border border-slate-700/80 rounded-2xl p-3.5 space-y-1.5">
              <label className="block text-[11px] font-bold uppercase tracking-wider text-emerald-300">
                {tx({
                  vi: '💡 Giải thích ngắn hiện ra sau khi hết giờ (Tùy chọn — giúp giảng bài nhanh)',
                  en: '💡 Brief explanation shown after time expires (Optional — great for quick debrief)',
                  zh: '💡 倒计时结束后显示的简短解析（可选 — 便于快速讲解）',
                })}
              </label>
              <input
                type="text"
                value={currentQ.explanation ?? ''}
                onChange={(e) => updateCurrentSlide({ explanation: e.target.value })}
                placeholder={tx({
                  vi: 'VD: Vì đường cầu dốc xuống nên khi cung tăng (dịch phải), giá cân bằng giảm và lượng cân bằng tăng...',
                  en: 'e.g. Since the demand curve slopes downward, an increase in supply (rightward shift) lowers equilibrium price and raises equilibrium quantity...',
                  zh: '例如：由于需求曲线向右下方倾斜，供给增加（右移）会导致均衡价格下降、均衡数量增加...',
                })}
                className="w-full px-3 py-2 rounded-xl bg-slate-900/90 border border-slate-700 text-xs font-medium text-white placeholder:text-slate-500 focus:outline-none focus:border-emerald-400"
              />
            </div>
          </div>
        )}

        {/* RIGHT COLUMN: Launch & Arena Settings */}
        <div className="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-4 space-y-4 shadow-sm">
          <div className="text-xs font-extrabold uppercase tracking-wider text-indigo-700 flex items-center gap-1.5">
            <Sparkles className="w-4 h-4" />{' '}
            {tx({
              vi: 'Cấu hình Sân khấu & Mở phòng',
              en: 'Arena & Room Settings',
              zh: '舞台配置与开房设置',
            })}
          </div>

          {/* Game Mode */}
          <div>
            <label className="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">
              {tx({ vi: 'Chế độ thi đấu', en: 'Game Mode', zh: '竞赛模式' })}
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
                {tx({ vi: '👤 Cá nhân', en: '👤 Solo', zh: '👤 个人模式' })}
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
                {tx({ vi: 'Theo Đội', en: 'Team Mode', zh: '团队模式' })}
              </button>
            </div>

            {gameMode === 'TEAM' && (
              <div className="mt-2.5 p-2.5 rounded-xl bg-violet-50/70 border border-violet-200 space-y-2">
                <div className="flex items-center justify-between text-[11px] font-bold text-violet-900">
                  <span>
                    {tx({
                      vi: `Tên các đội (${teamNames.length} đội):`,
                      en: `Team Names (${teamNames.length} teams):`,
                      zh: `队伍名称（${teamNames.length} 支队伍）：`,
                    })}
                  </span>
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
                                  ...defaultTeamPreset.slice(prev.length, cnt),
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
                      placeholder={tx({
                        vi: `Đội ${ti + 1}`,
                        en: `Team ${ti + 1}`,
                        zh: `第 ${ti + 1} 队`,
                      })}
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
                <Music className="w-3.5 h-3.5 text-indigo-500" />{' '}
                {tx({
                  vi: 'Nhạc nền Sân khấu',
                  en: 'Arena Background Music',
                  zh: '舞台背景音乐',
                })}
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
                <Volume2 className="w-3 h-3" />{' '}
                {previewingMusic
                  ? tx({ vi: 'Dừng thử', en: 'Stop', zh: '停止试听' })
                  : tx({ vi: 'Nghe thử', en: 'Preview', zh: '试听' })}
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
              <option value="ENERGETIC">
                {tx({
                  vi: '🔥 Sôi động (Kahoot Funky Groove)',
                  en: '🔥 Energetic (Kahoot Funky Groove)',
                  zh: '🔥 动感活力（Kahoot Funky Groove）',
                })}
              </option>
              <option value="TENSE">
                {tx({
                  vi: '⚡ Kịch tính (Đấu trí / Ai Là Triệu Phú)',
                  en: '⚡ Tense (Quiz Show / Millionaire)',
                  zh: '⚡ 紧张刺激（益智竞答 / 百万富翁）',
                })}
              </option>
              <option value="VIET_FOLK">
                {tx({
                  vi: '🏮 Dân gian Việt (Trống hội & Sáo trúc)',
                  en: '🏮 Vietnamese Folk (Festival Drum & Bamboo Flute)',
                  zh: '🏮 越南民俗（节庆鼓乐与竹笛）',
                })}
              </option>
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
                <div className="font-bold text-ink-900">
                  {tx({
                    vi: 'Hiện đề & đáp án trên máy SV',
                    en: 'Show question & options on student screen',
                    zh: '在学生端显示题目与选项',
                  })}
                </div>
                <div className="text-[11px] text-ink-500">
                  {tx({
                    vi: 'Khuyên bật để SV ngồi cuối lớp hoặc học Online đều đọc rõ.',
                    en: 'Recommended so back-row and online students can read clearly.',
                    zh: '建议开启，方便后排或线上学习的学生清晰阅读。',
                  })}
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
                <div className="font-bold text-ink-900">
                  {tx({
                    vi: 'Bắt buộc nhập MSSV',
                    en: 'Require Student ID',
                    zh: '强制输入学号',
                  })}
                </div>
                <div className="text-[11px] text-ink-500">
                  {tx({
                    vi: 'Bật nếu cần xuất Excel điểm danh hoặc cộng thẳng vào Sổ Điểm Lớp.',
                    en: 'Enable to export attendance Excel or sync directly to the Class Gradebook.',
                    zh: '如需导出考勤 Excel 或直接计入班级成绩册，请开启此项。',
                  })}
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
                <Shuffle className="w-3.5 h-3.5 text-indigo-600" />{' '}
                {tx({
                  vi: 'Đảo thứ tự câu khi mở phòng',
                  en: 'Shuffle questions on launch',
                  zh: '开房时随机打乱题目顺序',
                })}
              </span>
            </label>

            <label className="flex items-center gap-2.5 px-2.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
              <input
                type="checkbox"
                checked={doubleFinalQuestion}
                onChange={(e) => setDoubleFinalQuestion(e.target.checked)}
                className="h-4 w-4 accent-indigo-600"
              />
              <span className="font-semibold text-ink-800">
                {tx({
                  vi: 'Nhân đôi điểm câu cuối (x2)',
                  en: 'Double points on final question (2x)',
                  zh: '最后一题双倍积分 (x2)',
                })}
              </span>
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
                ? tx({ vi: 'Đang lưu bài thi...', en: 'Saving quiz...', zh: '正在保存测验...' })
                : activeQuizId
                  ? tx({
                      vi: 'Cập nhật bài thi trong lớp',
                      en: 'Update Quiz in Class',
                      zh: '更新班级测验',
                    })
                  : activeClassObj
                    ? tx({
                        vi: `Lưu bài thi vào "${activeClassObj.name}"`,
                        en: `Save Quiz to "${activeClassObj.name}"`,
                        zh: `保存测验到“${activeClassObj.name}”`,
                      })
                    : tx({
                        vi: 'Lưu bài thi vào Lớp học',
                        en: 'Save Quiz to Class',
                        zh: '保存测验到班级',
                      })}
            </button>

            <button
              type="button"
              disabled={launching || slides.length === 0}
              onClick={() => void handleLaunchGame()}
              className="w-full py-3.5 rounded-2xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 hover:from-indigo-500 hover:to-fuchsia-500 text-white font-black text-sm shadow-lg shadow-indigo-500/25 flex items-center justify-center gap-2 transition active:scale-[0.99] disabled:opacity-50"
            >
              <Play className="w-4 h-4 fill-current" />
              {launching
                ? tx({ vi: 'Đang mở phòng...', en: 'Launching room...', zh: '正在开启房间...' })
                : tx({
                    vi: `Mở Phòng Kahoot (${slides.length} câu)`,
                    en: `Launch Kahoot Room (${slides.length} Qs)`,
                    zh: `开启 Kahoot 房间（${slides.length} 题）`,
                  })}
            </button>
          </div>
        </div>
      </div>

      {/* RECENT / SAVED ROOMS LIST */}
      <div className="pt-4 border-t border-slate-200 space-y-3">
        <div className="flex flex-wrap items-center justify-between gap-2">
          <div>
            <h3 className="text-sm font-extrabold text-ink-900">
              {tx({
                vi: `Lịch sử phòng Kahoot của bạn (${instructorGames.length})`,
                en: `Your Kahoot Room History (${instructorGames.length})`,
                zh: `您的 Kahoot 房间历史（${instructorGames.length}）`,
              })}
            </h3>
            <p className="text-[11px] text-ink-500">
              {tx({
                vi: 'Có thể vào lại màn hình Host, xem kết quả Podium, nạp lại bộ câu hỏi lên Studio hoặc bấm Chơi lại (cấp mã PIN mới cho lớp khác).',
                en: 'Re-enter the Host screen, view Podium results, reload the deck into Studio, or click Replay (issues a new PIN for another class).',
                zh: '可重新进入主持人界面、查看领奖台结果、将题组重新加载到 Studio 或点击重玩（为其他班级生成新 PIN 码）。',
              })}
            </p>
          </div>
          <button
            type="button"
            onClick={() => void loadInstructorGames()}
            disabled={loadingGames}
            className="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-ink-700 hover:bg-slate-50 flex items-center gap-1.5"
          >
            <RefreshCw className={`w-3.5 h-3.5 ${loadingGames ? 'animate-spin' : ''}`} />
            {tx({ vi: 'Làm mới', en: 'Refresh', zh: '刷新' })}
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
                placeholder={tx({
                  vi: 'Tìm theo tên phòng game hoặc mã PIN...',
                  en: 'Search by room title or PIN...',
                  zh: '按房间名称或 PIN 码搜索...',
                })}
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
                <option value="ALL">
                  {tx({ vi: 'Mọi lớp học', en: 'All classes', zh: '所有班级' })}
                </option>
                <option value="SELECTED_CLASS">
                  {tx({
                    vi: `Chỉ lớp đang chọn (${activeClassObj?.name ?? ''})`,
                    en: `Selected class only (${activeClassObj?.name ?? ''})`,
                    zh: `仅当前选中班级 (${activeClassObj?.name ?? ''})`,
                  })}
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
              <option value="ALL">
                {tx({
                  vi: `Tất cả trạng thái (${instructorGames.length})`,
                  en: `All statuses (${instructorGames.length})`,
                  zh: `全部状态 (${instructorGames.length})`,
                })}
              </option>
              <option value="ACTIVE">
                {tx({
                  vi: 'Đang mở / Đang diễn ra',
                  en: 'Open / In Progress',
                  zh: '进行中 / 等待中',
                })}
              </option>
              <option value="ENDED">
                {tx({ vi: 'Đã kết thúc', en: 'Ended', zh: '已结束' })}
              </option>
            </select>
          </div>
        )}

        {instructorGames.length === 0 ? (
          <div className="p-5 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-ink-500">
            {tx({
              vi: 'Chưa có phòng Kahoot nào được mở trên thiết bị/tài khoản này. Hãy soạn câu hỏi ở khung trên và bấm',
              en: 'No Kahoot rooms have been launched on this device/account yet. Author questions above and click',
              zh: '此设备/账号下尚未开启任何 Kahoot 房间。请在上方编辑题目并点击',
            })}{' '}
            <strong>
              {tx({
                vi: 'Mở Phòng Kahoot',
                en: 'Launch Kahoot Room',
                zh: '开启 Kahoot 房间',
              })}
            </strong>
            !
          </div>
        ) : filteredInstructorGames.length === 0 ? (
          <div className="p-5 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-ink-500">
            {tx({
              vi: 'Không có phòng Kahoot nào khớp điều kiện lọc.',
              en: 'No Kahoot rooms match the current filters.',
              zh: '没有符合筛选条件的 Kahoot 房间。',
            })}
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
                      {g.gameMode === 'TEAM'
                        ? tx({ vi: 'Theo Đội', en: 'Team Mode', zh: '团队模式' })
                        : tx({ vi: 'Cá nhân', en: 'Solo', zh: '个人模式' })}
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
                        ? tx({ vi: 'Đã kết thúc', en: 'Ended', zh: '已结束' })
                        : g.state === 'LOBBY'
                          ? tx({ vi: 'Đang chờ (Lobby)', en: 'Waiting (Lobby)', zh: '等待中 (大厅)' })
                          : tx({ vi: 'Đang diễn ra', en: 'Live', zh: '进行中' })}
                    </span>
                  </div>
                  <div className="text-[11px] text-ink-500 mt-1">
                    {tx({
                      vi: `${g.totalQuestions} câu hỏi`,
                      en: `${g.totalQuestions} questions`,
                      zh: `${g.totalQuestions} 道题`,
                    })}{' '}
                    •{' '}
                    {tx({
                      vi: `${g.playerCount} người chơi`,
                      en: `${g.playerCount} players`,
                      zh: `${g.playerCount} 名玩家`,
                    })}{' '}
                    • {new Date(g.createdAt).toLocaleString(intlLocale)}
                  </div>
                </div>

                <div className="flex flex-wrap items-center gap-1.5 shrink-0">
                  <button
                    type="button"
                    onClick={() => void handleLoadRoomIntoStudio(g)}
                    className="px-2.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-ink-700 text-xs font-bold flex items-center gap-1"
                    title={tx({
                      vi: 'Nạp bộ câu hỏi của phòng này lên Studio để chỉnh sửa',
                      en: "Load this room's deck into Studio for editing",
                      zh: '将此房间的题组加载到 Studio 进行编辑',
                    })}
                  >
                    <Edit3 className="w-3.5 h-3.5" />{' '}
                    {tx({ vi: 'Sửa đề', en: 'Edit Deck', zh: '编辑题组' })}
                  </button>
                  <button
                    type="button"
                    disabled={replayingId === g.id}
                    onClick={() => void handleReplayRoom(g, false)}
                    className="px-2.5 py-2 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center gap-1"
                    title={tx({
                      vi: 'Tạo phòng mới với Mã PIN mới từ bộ câu hỏi này',
                      en: 'Create a new room with a fresh PIN from this deck',
                      zh: '使用此题组创建带新 PIN 码的新房间',
                    })}
                  >
                    <RotateCcw className="w-3.5 h-3.5" />
                    {replayingId === g.id
                      ? tx({ vi: 'Đang tạo...', en: 'Creating...', zh: '正在创建...' })
                      : tx({ vi: 'Chơi lại (PIN mới)', en: 'Replay (New PIN)', zh: '再玩一次（新 PIN）' })}
                  </button>
                  <Link
                    to={`/game/host/${g.id}`}
                    className="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold"
                  >
                    {g.state === 'ENDED'
                      ? tx({
                          vi: 'Xem Podium & Excel',
                          en: 'Podium & Excel',
                          zh: '领奖台与 Excel',
                        })
                      : tx({ vi: 'Màn hình Host', en: 'Host Screen', zh: '主持人界面' })}
                  </Link>
                  <button
                    type="button"
                    onClick={() => void handleDeleteRoom(g)}
                    className="p-2 rounded-xl border border-rose-200 bg-white hover:bg-rose-50 text-rose-600"
                    title={tx({
                      vi: 'Xóa phòng game này',
                      en: 'Delete this game room',
                      zh: '删除此游戏房间',
                    })}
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
              itemLabel={tx({ vi: 'phòng game', en: 'game rooms', zh: '个房间' })}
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
                <ClipboardPaste className="w-5 h-5" />{' '}
                {tx({
                  vi: 'Dán văn bản nhanh (Word / PDF / ChatGPT / Bảng Excel)',
                  en: 'Smart Quick Paste (Word / PDF / ChatGPT / Excel Table)',
                  zh: '智能快速粘贴（Word / PDF / ChatGPT / Excel 表格）',
                })}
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
                  {tx({
                    vi: 'Đánh dấu đáp án đúng bằng dấu sao',
                    en: 'Mark the correct answer with',
                    zh: '在行首使用',
                  })}{' '}
                  <code className="font-bold">*A.</code>{' '}
                  {tx({
                    vi: 'ở đầu dòng hoặc ghi dòng',
                    en: 'at the start of a line, or add',
                    zh: '标记正确答案，或在题目末尾写',
                  })}{' '}
                  <code className="font-bold">
                    {tx({ vi: 'Đáp án: B', en: 'Answer: B', zh: 'Answer: B' })}
                  </code>{' '}
                  {tx({
                    vi: 'ở cuối câu. Hỗ trợ cả câu Đúng/Sai, Điền từ, Số & Giải thích!',
                    en: 'at the end. Supports True/False, Fill-in-Blank, Numerical & Explanations!',
                    zh: '。同时支持判断题、填空题、数值题及解析！',
                  })}
                </div>
                <button
                  type="button"
                  onClick={() => setPasteText(tx(SAMPLE_PASTE_TEXT_MAP))}
                  className="px-2.5 py-1.5 rounded-lg bg-amber-500 text-slate-950 font-black shrink-0"
                >
                  {tx({
                    vi: 'Điền 3 câu mẫu thử',
                    en: 'Fill 3 Sample Questions',
                    zh: '填入 3 道示例题目',
                  })}
                </button>
              </div>

              <textarea
                rows={11}
                value={pasteText}
                onChange={(e) => setPasteText(e.target.value)}
                placeholder={tx(SAMPLE_PASTE_TEXT_MAP)}
                className="w-full p-3.5 rounded-2xl border border-slate-300 font-mono text-xs text-ink-900 focus:outline-none focus:ring-2 focus:ring-amber-500"
              />

              <div className="flex flex-wrap items-center justify-between gap-2 bg-slate-50 rounded-xl p-3 border border-slate-200">
                <span className="font-bold">
                  {tx({
                    vi: 'Nhận diện tự động:',
                    en: 'Auto-detected:',
                    zh: '自动识别：',
                  })}{' '}
                  <strong className="text-indigo-700">
                    {tx({
                      vi: `${pastePreview.questions.length} câu hỏi hợp lệ`,
                      en: `${pastePreview.questions.length} valid questions`,
                      zh: `${pastePreview.questions.length} 道有效题目`,
                    })}
                  </strong>
                </span>
                <div className="flex items-center gap-2">
                  <label className="flex items-center gap-1 font-semibold cursor-pointer">
                    <input
                      type="radio"
                      checked={pasteMode === 'REPLACE'}
                      onChange={() => setPasteMode('REPLACE')}
                    />
                    {tx({
                      vi: 'Thay thế bộ đề hiện tại',
                      en: 'Replace current deck',
                      zh: '替换当前题组',
                    })}
                  </label>
                  <label className="flex items-center gap-1 font-semibold cursor-pointer">
                    <input
                      type="radio"
                      checked={pasteMode === 'APPEND'}
                      onChange={() => setPasteMode('APPEND')}
                    />
                    {tx({
                      vi: 'Nối thêm vào cuối',
                      en: 'Append to end',
                      zh: '追加到末尾',
                    })}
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
                {tx({ vi: 'Đóng', en: 'Close', zh: '关闭' })}
              </button>
              <button
                type="button"
                disabled={pastePreview.questions.length === 0}
                onClick={handleConfirmPaste}
                className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs disabled:opacity-40"
              >
                {tx({
                  vi: `Đưa ${pastePreview.questions.length} câu vào Studio`,
                  en: `Import ${pastePreview.questions.length} Qs to Studio`,
                  zh: `导入 ${pastePreview.questions.length} 题到 Studio`,
                })}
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
                <BookOpen className="w-5 h-5" />{' '}
                {tx({
                  vi: 'Lấy câu hỏi từ Ngân hàng Học phần / Đề thi',
                  en: 'Import from Course Question Bank / Exam',
                  zh: '从课程题库 / 试卷导入题目',
                })}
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
                    {tx({
                      vi: 'Tài khoản của bạn chưa có Học phần nào trong Ngân hàng câu hỏi.',
                      en: 'Your account has no courses in the Question Bank yet.',
                      zh: '您的账号在题库中暂无任何课程。',
                    })}
                  </p>
                  <p className="text-ink-600">
                    {tx({
                      vi: 'Bạn vẫn có thể soạn câu hỏi trực tiếp ngay ngoài Kahoot Studio, hoặc tạo nhanh Học phần đầu tiên tại đây:',
                      en: 'You can still author questions directly in Kahoot Studio, or quickly create your first course here:',
                      zh: '您仍可直接在 Kahoot Studio 中编写题目，或在此快速创建第一门课程：',
                    })}
                  </p>
                  {onCreateCourseQuick && isOfficialInstructor && (
                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-2">
                      <input
                        value={newCourseCode}
                        onChange={(e) => setNewCourseCode(e.target.value.toUpperCase())}
                        placeholder={tx({
                          vi: 'Mã HP (VD: ECO101)',
                          en: 'Course Code (e.g. ECO101)',
                          zh: '课程代码（如 ECO101）',
                        })}
                        className="px-3 py-2 rounded-xl border border-slate-300 font-bold"
                      />
                      <input
                        value={newCourseName}
                        onChange={(e) => setNewCourseName(e.target.value)}
                        placeholder={tx({
                          vi: 'Tên Học phần...',
                          en: 'Course Name...',
                          zh: '课程名称...',
                        })}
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
                        {creatingCourse
                          ? tx({ vi: 'Đang tạo...', en: 'Creating...', zh: '正在创建...' })
                          : tx({
                              vi: '+ Tạo Học phần mới',
                              en: '+ Create New Course',
                              zh: '+ 创建新课程',
                            })}
                      </button>
                    </div>
                  )}
                </div>
              ) : (
                <>
                  <div>
                    <label className="block font-bold text-slate-500 uppercase mb-1">
                      {tx({ vi: 'Chọn Học phần', en: 'Select Course', zh: '选择课程' })}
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
                      {tx({
                        vi: 'Lọc theo Chương / Độ khó',
                        en: 'Filter by Chapter / Difficulty',
                        zh: '按章节 / 难度筛选',
                      })}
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
                      {tx({
                        vi: `Theo Ma trận Đề thi (${bankCourseExams.length})`,
                        en: `By Exam Blueprint (${bankCourseExams.length})`,
                        zh: `按试卷蓝图 (${bankCourseExams.length})`,
                      })}
                    </button>
                  </div>

                  {bankSourceType === 'EXAM' ? (
                    <div>
                      <label className="block font-bold text-slate-500 uppercase mb-1">
                        {tx({ vi: 'Chọn Đề thi', en: 'Select Exam', zh: '选择试卷' })}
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
                          {tx({ vi: 'Chương', en: 'Chapter', zh: '章节' })}
                        </label>
                        <select
                          value={bankChapter}
                          onChange={(e) => setBankChapter(e.target.value)}
                          className="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold"
                        >
                          <option value="ALL">
                            {tx({
                              vi: `Tất cả chương (${bankCourseQuestions.length} câu)`,
                              en: `All chapters (${bankCourseQuestions.length} Qs)`,
                              zh: `全部章节 (${bankCourseQuestions.length} 题)`,
                            })}
                          </option>
                          {bankChapters.map((ch) => (
                            <option key={ch} value={ch}>
                              {ch}
                            </option>
                          ))}
                        </select>
                      </div>
                      <div>
                        <label className="block font-bold text-slate-500 uppercase mb-1">
                          {tx({ vi: 'Độ khó', en: 'Difficulty', zh: '难度' })}
                        </label>
                        <select
                          value={bankDifficulty}
                          onChange={(e) =>
                            setBankDifficulty(e.target.value as 'ALL' | DifficultyLevel)
                          }
                          className="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold"
                        >
                          <option value="ALL">
                            {tx({
                              vi: 'Mọi mức độ khó',
                              en: 'All difficulty levels',
                              zh: '所有难度',
                            })}
                          </option>
                          <option value="EASY">
                            {tx({ vi: 'Dễ (Easy)', en: 'Easy', zh: '简单 (Easy)' })}
                          </option>
                          <option value="MEDIUM">
                            {tx({
                              vi: 'Trung bình (Medium)',
                              en: 'Medium',
                              zh: '中等 (Medium)',
                            })}
                          </option>
                          <option value="HARD">
                            {tx({ vi: 'Khó (Hard)', en: 'Hard', zh: '困难 (Hard)' })}
                          </option>
                        </select>
                      </div>
                    </div>
                  )}

                  <div>
                    <label className="block font-bold text-slate-500 uppercase mb-1.5">
                      {tx({
                        vi: 'Số lượng câu muốn bốc vào Game',
                        en: 'Number of questions to pull',
                        zh: '抽取题目数量',
                      })}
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
                          {lim === 0
                            ? tx({ vi: 'Tất cả', en: 'All', zh: '全部' })
                            : tx({ vi: `${lim} câu`, en: `${lim} Qs`, zh: `${lim} 题` })}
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
                      {tx({
                        vi: 'Bốc & tráo ngẫu nhiên',
                        en: 'Random draw & shuffle',
                        zh: '随机抽取并打乱',
                      })}
                    </label>
                    <label className="flex items-center gap-2 font-semibold cursor-pointer">
                      <input
                        type="checkbox"
                        checked={bankFlattenTf}
                        onChange={(e) => setBankFlattenTf(e.target.checked)}
                        className="accent-indigo-600"
                      />
                      {tx({
                        vi: 'Tách cụm Đúng/Sai nhiều ý thành câu lẻ',
                        en: 'Split multi-item True/False into single questions',
                        zh: '将多项判断题拆分为独立小题',
                      })}
                    </label>
                  </div>

                  <div className="p-3 rounded-xl bg-indigo-50 border border-indigo-200 font-bold text-indigo-900">
                    {tx({
                      vi: 'Số câu hỏi sẵn sàng nạp vào Studio:',
                      en: 'Questions ready to load into Studio:',
                      zh: '准备导入 Studio 的题目数量：',
                    })}{' '}
                    <strong>
                      {tx({
                        vi: `${bankFilteredPreview.length} câu`,
                        en: `${bankFilteredPreview.length} Qs`,
                        zh: `${bankFilteredPreview.length} 题`,
                      })}
                    </strong>{' '}
                    {tx({
                      vi: '(hỗ trợ cả Điền từ khuyết, Tính số, Đúng/Sai & Tự luận ngắn)',
                      en: '(supports Fill-in-Blank, Numerical, True/False & Short Answer)',
                      zh: '（支持填空题、数值题、判断题与简答题）',
                    })}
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
                {tx({ vi: 'Đóng', en: 'Close', zh: '关闭' })}
              </button>
              <button
                type="button"
                disabled={bankFilteredPreview.length === 0}
                onClick={() => handlePullFromBank('APPEND')}
                className="px-4 py-2 rounded-xl border border-indigo-300 bg-white text-indigo-700 font-bold text-xs disabled:opacity-40"
              >
                {tx({
                  vi: '+ Nối thêm vào bộ đề',
                  en: '+ Append to Deck',
                  zh: '+ 追加到题组',
                })}
              </button>
              <button
                type="button"
                disabled={bankFilteredPreview.length === 0}
                onClick={() => handlePullFromBank('REPLACE')}
                className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs disabled:opacity-40"
              >
                {tx({
                  vi: `Thay thế bằng ${bankFilteredPreview.length} câu này`,
                  en: `Replace with ${bankFilteredPreview.length} Qs`,
                  zh: `用这 ${bankFilteredPreview.length} 题替换`,
                })}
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
                <FolderHeart className="w-5 h-5" />{' '}
                {tx({
                  vi: `Kho Bộ đề Kahoot đã lưu (${savedDecks.length})`,
                  en: `Saved Kahoot Decks (${savedDecks.length})`,
                  zh: `已保存的 Kahoot 题组库 (${savedDecks.length})`,
                })}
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
                  {tx({
                    vi: 'Chưa có bộ đề nào được lưu. Hãy bấm nút',
                    en: 'No decks saved yet. Click',
                    zh: '暂无已保存的题组。请点击左侧栏的',
                  })}{' '}
                  <strong>{tx({ vi: 'Lưu đề', en: 'Save Deck', zh: '保存题组' })}</strong>{' '}
                  {tx({
                    vi: 'ở cột trái để cất bộ câu hỏi dùng cho nhiều lớp!',
                    en: 'in the left column to store decks for reuse across classes!',
                    zh: '按钮保存题组以便跨班级复用！',
                  })}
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
                        {tx({
                          vi: `${d.questions.length} câu hỏi`,
                          en: `${d.questions.length} questions`,
                          zh: `${d.questions.length} 道题`,
                        })}{' '}
                        • {tx({ vi: 'Lưu lúc', en: 'Saved at', zh: '保存于' })}{' '}
                        {new Date(d.updatedAt).toLocaleString(intlLocale)}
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
                          notify(
                            tx({
                              vi: `Đã mở bộ đề "${d.title}"!`,
                              en: `Loaded deck "${d.title}"!`,
                              zh: `已加载题组“${d.title}”！`,
                            }),
                          );
                        }}
                        className="px-3 py-1.5 rounded-xl bg-indigo-600 text-white font-bold"
                      >
                        {tx({ vi: 'Nạp đề', en: 'Load Deck', zh: '加载题组' })}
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
              <span className="font-black text-sm">
                {tx({
                  vi: 'Lưu bộ câu hỏi vào Ngân hàng Học phần',
                  en: 'Save Questions to Course Bank',
                  zh: '保存题目到课程题库',
                })}
              </span>
              <button type="button" onClick={() => setSaveToBankOpen(false)}>
                <X className="w-4 h-4" />
              </button>
            </div>
            <div className="p-5 space-y-3 text-xs">
              {courses.length === 0 && onCreateCourseQuick ? (
                <div className="space-y-2">
                  <p className="font-bold text-ink-800">
                    {tx({
                      vi: 'Tạo Học phần mới để lưu bộ câu hỏi này:',
                      en: 'Create a new course to save this deck:',
                      zh: '创建新课程以保存此题组：',
                    })}
                  </p>
                  <input
                    value={newCourseCode}
                    onChange={(e) => setNewCourseCode(e.target.value.toUpperCase())}
                    placeholder={tx({
                      vi: 'Mã học phần (VD: ECO101)',
                      en: 'Course code (e.g. ECO101)',
                      zh: '课程代码（如 ECO101）',
                    })}
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold"
                  />
                  <input
                    value={newCourseName}
                    onChange={(e) => setNewCourseName(e.target.value)}
                    placeholder={tx({
                      vi: 'Tên học phần (VD: Kinh tế Vi mô)',
                      en: 'Course name (e.g. Microeconomics)',
                      zh: '课程名称（如微观经济学）',
                    })}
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
                    {tx({
                      vi: '+ Tạo Học phần',
                      en: '+ Create Course',
                      zh: '+ 创建课程',
                    })}
                  </button>
                </div>
              ) : (
                <>
                  <div>
                    <label className="block font-bold text-slate-500 uppercase mb-1">
                      {tx({ vi: 'Học phần đích', en: 'Target Course', zh: '目标课程' })}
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
                      {tx({
                        vi: 'Tên Chương / Chủ đề',
                        en: 'Chapter / Topic Name',
                        zh: '章节 / 主题名称',
                      })}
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
                {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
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
                  notify(
                    tx({
                      vi: `Đã lưu ${converted.length} câu hỏi vào Ngân hàng Học phần!`,
                      en: `Saved ${converted.length} questions to the Course Bank!`,
                      zh: `已将 ${converted.length} 道题目保存到课程题库！`,
                    }),
                  );
                }}
                className="px-5 py-2 rounded-xl bg-indigo-600 text-white font-black text-xs disabled:opacity-40"
              >
                {tx({
                  vi: `Lưu ${slides.length} câu vào Ngân hàng`,
                  en: `Save ${slides.length} Qs to Bank`,
                  zh: `保存 ${slides.length} 题到题库`,
                })}
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
