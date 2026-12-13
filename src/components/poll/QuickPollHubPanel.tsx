import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  BarChart3,
  Check,
  Cloud,
  Copy,
  Crosshair,
  ExternalLink,
  ImagePlus,
  Layers,
  ListOrdered,
  MessageSquareText,
  Monitor,
  Palette,
  Plus,
  Presentation,
  RefreshCw,
  SlidersHorizontal,
  Smartphone,
  Sparkles,
  Trash2,
} from 'lucide-react';
import { InfoHint } from '../common/InfoHint';
import {
  POLL_COLORS,
  type PollChartType,
  type PollListItem,
  type PollQuestion,
  type PollQuestionType,
  type PollThemeId,
  type PollVotePayload,
} from '../../types/poll';
import {
  DEFAULT_POLL_THEME_ID,
  getLocalizedPollThemeName,
  getPollTheme,
  POLL_THEME_LIST,
} from '../../data/pollThemes';
import { useTranslation } from '../../i18n';
import {
  aggregatePollVotes,
  createQuickPoll,
  deleteQuickPoll,
  fetchMyPolls,
  type LocalPollVoteRecord,
} from '../../services/pollApi';
import { PollResultChart } from './PollResultChart';
import { PollStudentCard } from './PollStudentCard';

interface QuickPollHubPanelProps {
  isAdminEmbedded?: boolean;
}

type TxFn = <T>(variants: { vi: T; en: T; zh?: T }) => T;

interface LocalizedText {
  vi: string;
  en: string;
  zh: string;
}

const QUESTION_TEMPLATES: Array<{
  type: PollQuestionType;
  label: LocalizedText;
  shortLabel: LocalizedText;
  badge: LocalizedText;
  desc: LocalizedText;
  icon: React.FC<{ className?: string }>;
  accent: string;
  factory: (tx: TxFn) => PollQuestion;
}> = [
  {
    type: 'MULTIPLE_CHOICE',
    label: {
      vi: 'Bình chọn (4 biểu đồ)',
      en: 'Multiple Choice (4 charts)',
      zh: '选择题（4 种图表）',
    },
    shortLabel: { vi: 'Bình chọn', en: 'Poll', zh: '投票选择' },
    badge: {
      vi: 'Bar • Ngang • Donut • Dots',
      en: 'Bar • Horizontal • Donut • Dots',
      zh: '柱状 • 横条 • 环形 • 点阵',
    },
    desc: {
      vi: 'Thu thập ý kiến nhanh, đổi 4 kiểu biểu đồ trực tiếp khi đang chiếu',
      en: 'Collect quick responses and switch among 4 chart types live on stage',
      zh: '快速收集意见，并在投屏时实时切换 4 种图表样式',
    },
    icon: BarChart3,
    accent: 'from-indigo-500 to-violet-600',
    factory: (tx) => ({
      id: `pq_${Date.now().toString(36)}`,
      type: 'MULTIPLE_CHOICE',
      title: tx({
        vi: 'Bạn đã sẵn sàng cho bài kiểm tra giữa kỳ chưa?',
        en: 'Are you ready for the midterm exam?',
        zh: '你准备好迎接期中考试了吗？',
      }),
      description: tx({
        vi: 'Chọn một đáp án phản ánh đúng nhất trạng thái của bạn',
        en: 'Choose the option that best reflects your readiness',
        zh: '选择最符合你当前状态的选项',
      }),
      chartType: 'BAR',
      allowMultipleSelections: false,
      options: [
        {
          id: 'opt_1',
          text: tx({
            vi: 'Rất tự tin, đã ôn kỹ!',
            en: 'Very confident, well prepared!',
            zh: '非常自信，已经复习充分！',
          }),
          color: POLL_COLORS[1],
        },
        {
          id: 'opt_2',
          text: tx({
            vi: 'Tàm tạm, cần ôn thêm chút',
            en: 'Somewhat ready, need a bit more review',
            zh: '还行，还需要再复习一下',
          }),
          color: POLL_COLORS[0],
        },
        {
          id: 'opt_3',
          text: tx({
            vi: 'Ủa hôm nay kiểm tra hả?!',
            en: 'Wait, the exam is today?!',
            zh: '啊？今天要考试吗？！',
          }),
          color: POLL_COLORS[5],
        },
      ],
    }),
  },
  {
    type: 'WORD_CLOUD',
    label: {
      vi: 'Đám mây từ (Spiral)',
      en: 'Word Cloud (Spiral)',
      zh: '词云（螺旋布局）',
    },
    shortLabel: { vi: 'Word Cloud', en: 'Word Cloud', zh: '词云' },
    badge: {
      vi: 'Xoắn ốc chống đè',
      en: 'Overlap-free spiral',
      zh: '防重叠螺旋',
    },
    desc: {
      vi: 'Sinh viên gửi 1–3 từ khóa; từ lặp nhiều phóng lớn ở trung tâm',
      en: 'Students submit 1–3 keywords; frequent words grow larger at the center',
      zh: '学生提交 1–3 个关键词；高频词将在中心放大显示',
    },
    icon: Cloud,
    accent: 'from-cyan-500 to-teal-600',
    factory: (tx) => ({
      id: `pq_${Date.now().toString(36)}`,
      type: 'WORD_CLOUD',
      title: tx({
        vi: 'Một từ khóa bạn nhớ nhất từ buổi học hôm nay là gì?',
        en: 'What is the one keyword you remember most from today’s class?',
        zh: '今天这节课你印象最深的一个关键词是什么？',
      }),
      description: tx({
        vi: 'Nhập tối đa 3 từ khóa ngắn gọn',
        en: 'Enter up to 3 short keywords',
        zh: '最多输入 3 个简短关键词',
      }),
      maxWordsPerVoter: 3,
    }),
  },
  {
    type: 'OPEN_ENDED',
    label: {
      vi: 'Ý kiến mở (Wall)',
      en: 'Open Ended (Wall)',
      zh: '开放问答（意见墙）',
    },
    shortLabel: { vi: 'Ý kiến mở', en: 'Open Ended', zh: '开放问答' },
    badge: {
      vi: 'Thẻ ý kiến & Ghim',
      en: 'Response cards & Pin',
      zh: '想法卡片与置顶',
    },
    desc: {
      vi: 'Hiển thị các thẻ suy nghĩ tự do; giảng viên có thể ghim hoặc ẩn thẻ',
      en: 'Display free-form response cards; instructors can pin or hide any card',
      zh: '展示自由想法卡片；教师可置顶或隐藏任意卡片',
    },
    icon: MessageSquareText,
    accent: 'from-emerald-500 to-green-600',
    factory: (tx) => ({
      id: `pq_${Date.now().toString(36)}`,
      type: 'OPEN_ENDED',
      title: tx({
        vi: 'Phần nào trong chương vừa rồi bạn thấy khó hiểu nhất?',
        en: 'Which part of the last chapter did you find hardest to understand?',
        zh: '上一章中你觉得哪一部分最难理解？',
      }),
      description: tx({
        vi: 'Viết ngắn gọn ý kiến hoặc câu hỏi của bạn',
        en: 'Write your thoughts or questions briefly',
        zh: '简短写下你的想法或问题',
      }),
      openEndedLayout: 'GRID',
    }),
  },
  {
    type: 'SCALES',
    label: {
      vi: 'Thang đo (Scales)',
      en: 'Rating Scales',
      zh: '评分量表',
    },
    shortLabel: { vi: 'Thang đo', en: 'Scales', zh: '量表' },
    badge: {
      vi: 'Đường cong & TB',
      en: 'Distribution & Avg',
      zh: '分布曲线与均值',
    },
    desc: {
      vi: 'Đo mức độ đồng ý theo thang 1–5 hoặc 1–10 kèm đường cong phân bố',
      en: 'Measure agreement on a 1–5 or 1–10 scale with a distribution curve',
      zh: '按 1–5 或 1–10 量表测量认同度并显示分布曲线',
    },
    icon: SlidersHorizontal,
    accent: 'from-amber-500 to-orange-600',
    factory: (tx) => ({
      id: `pq_${Date.now().toString(36)}`,
      type: 'SCALES',
      title: tx({
        vi: 'Đánh giá mức độ nắm vững kiến thức của bạn',
        en: 'Rate how well you mastered these concepts',
        zh: '评估你对以下知识点的掌握程度',
      }),
      scaleMin: 1,
      scaleMax: 5,
      scaleMinLabel: tx({ vi: 'Chưa hiểu rõ', en: 'Not clear yet', zh: '尚未理解' }),
      scaleMaxLabel: tx({ vi: 'Nắm rất chắc', en: 'Very confident', zh: '非常熟练' }),
      scaleStatements: [
        {
          id: 'st_1',
          text: tx({
            vi: 'Phân biệt trượt dọc và dịch chuyển đường cầu',
            en: 'Distinguish movement along vs. shift of the demand curve',
            zh: '区分沿着需求曲线的移动与需求曲线的平移',
          }),
        },
        {
          id: 'st_2',
          text: tx({
            vi: 'Tính toán độ co giãn của cầu theo giá',
            en: 'Calculate price elasticity of demand',
            zh: '计算需求的价格弹性',
          }),
        },
      ],
    }),
  },
  {
    type: 'RANKING',
    label: {
      vi: 'Xếp hạng (Ranking)',
      en: 'Ranking',
      zh: '排序题',
    },
    shortLabel: { vi: 'Xếp hạng', en: 'Ranking', zh: '排序' },
    badge: {
      vi: 'Borda Score',
      en: 'Borda Score',
      zh: '波达计分',
    },
    desc: {
      vi: 'Sinh viên sắp thứ tự ưu tiên trên điện thoại, màn hình tự tính điểm',
      en: 'Students reorder priorities on their phones while the stage auto-scores',
      zh: '学生在手机上排列优先级，大屏自动计算排名得分',
    },
    icon: ListOrdered,
    accent: 'from-rose-500 to-pink-600',
    factory: (tx) => ({
      id: `pq_${Date.now().toString(36)}`,
      type: 'RANKING',
      title: tx({
        vi: 'Sắp xếp các hình thức học tập hiệu quả nhất với bạn',
        en: 'Rank the learning formats most effective for you',
        zh: '将对你最有效的学习方式按优先级排序',
      }),
      options: [
        {
          id: 'opt_1',
          text: tx({
            vi: 'Thảo luận tình huống thực tế (Case study)',
            en: 'Real-world case study discussion',
            zh: '真实案例讨论（Case study）',
          }),
          color: POLL_COLORS[0],
        },
        {
          id: 'opt_2',
          text: tx({
            vi: 'Chơi Kahoot / Quiz ôn tập nhanh',
            en: 'Quick review via Kahoot / Quiz',
            zh: 'Kahoot / 快速测验复习',
          }),
          color: POLL_COLORS[1],
        },
        {
          id: 'opt_3',
          text: tx({
            vi: 'Giải bài tập định lượng trên lớp',
            en: 'Solving quantitative exercises in class',
            zh: '课堂定量练习讲解',
          }),
          color: POLL_COLORS[2],
        },
        {
          id: 'opt_4',
          text: tx({
            vi: 'Làm việc nhóm & thuyết trình',
            en: 'Group work & presentation',
            zh: '小组合作与展示汇报',
          }),
          color: POLL_COLORS[3],
        },
      ],
    }),
  },
  {
    type: 'MATRIX_2X2',
    label: {
      vi: 'Ma trận 2 trục (2x2)',
      en: '2x2 Matrix',
      zh: '二维矩阵（2x2）',
    },
    shortLabel: { vi: 'Ma trận 2x2', en: '2x2 Matrix', zh: '2x2 矩阵' },
    badge: {
      vi: 'Học thuật 2D',
      en: '2D Academic Grid',
      zh: '二维学术象限',
    },
    desc: {
      vi: 'Sinh viên chấm điểm trên mặt phẳng 2 tiêu chí (Rủi ro vs. Lợi nhuận...)',
      en: 'Students plot points across 2 criteria (e.g., Risk vs. Return)',
      zh: '学生在二维平面上按两项指标打点定位（如风险与收益）',
    },
    icon: Crosshair,
    accent: 'from-fuchsia-500 to-purple-600',
    factory: (tx) => ({
      id: `pq_${Date.now().toString(36)}`,
      type: 'MATRIX_2X2',
      title: tx({
        vi: 'Đánh giá dự án đầu tư A theo Tác động & Tính khả thi',
        en: 'Evaluate Project A by Impact & Feasibility',
        zh: '按影响力与可行性评估投资项目 A',
      }),
      description: tx({
        vi: 'Chạm lên ô ma trận để định vị quan điểm của bạn',
        en: 'Tap anywhere on the matrix to position your view',
        zh: '点击矩阵区域以标注你的观点位置',
      }),
      xAxisLabel: tx({ vi: 'Tính khả thi', en: 'Feasibility', zh: '可行性' }),
      yAxisLabel: tx({ vi: 'Tác động kinh tế', en: 'Economic Impact', zh: '经济影响' }),
      xMinLabel: tx({ vi: 'Khó khả thi', en: 'Low feasibility', zh: '难以实现' }),
      xMaxLabel: tx({ vi: 'Rất khả thi', en: 'High feasibility', zh: '高度可行' }),
      yMinLabel: tx({ vi: 'Tác động thấp', en: 'Low impact', zh: '影响较低' }),
      yMaxLabel: tx({ vi: 'Tác động lớn', en: 'High impact', zh: '影响重大' }),
      quadrantLabels: [
        tx({ vi: 'Cần cân nhắc', en: 'Consider carefully', zh: '需慎重评估' }),
        tx({ vi: 'Ưu tiên triển khai', en: 'Prioritize execution', zh: '优先推进实施' }),
        tx({ vi: 'Bỏ qua', en: 'Deprioritize', zh: '暂不考虑' }),
        tx({ vi: 'Làm nhanh', en: 'Quick win', zh: '快速试行' }),
      ],
    }),
  },
];

function buildSampleVotesForQuestion(q: PollQuestion, tx: TxFn): LocalPollVoteRecord[] {
  const now = new Date().toISOString();
  if (q.type === 'MULTIPLE_CHOICE') {
    const opts = q.options ?? [];
    if (opts.length === 0) return [];
    const weights = [6, 13, 8, 4, 7];
    const votes: LocalPollVoteRecord[] = [];
    opts.forEach((opt, idx) => {
      const n = weights[idx % weights.length];
      for (let i = 0; i < n; i += 1) {
        votes.push({
          id: `sample_${idx}_${i}`,
          questionIndex: 0,
          deviceToken: `sample_${idx}_${i}`,
          voterName: '',
          payload: { optionIds: [opt.id] },
          createdAt: now,
        });
      }
    });
    return votes;
  }
  if (q.type === 'WORD_CLOUD') {
    const sampleWords = tx({
      vi: [
        ['Cung cầu', 'Cân bằng', 'Giá cả'],
        ['Cung cầu', 'Co giãn'],
        ['Lạm phát', 'Cân bằng', 'Thị trường'],
        ['Co giãn', 'Cung cầu', 'Chi phí biên'],
        ['Thị trường', 'Cân bằng'],
        ['Độc quyền', 'Co giãn'],
      ],
      en: [
        ['Supply & Demand', 'Equilibrium', 'Price'],
        ['Supply & Demand', 'Elasticity'],
        ['Inflation', 'Equilibrium', 'Market'],
        ['Elasticity', 'Supply & Demand', 'Marginal Cost'],
        ['Market', 'Equilibrium'],
        ['Monopoly', 'Elasticity'],
      ],
      zh: [
        ['供求关系', '市场均衡', '价格'],
        ['供求关系', '弹性'],
        ['通货膨胀', '市场均衡', '市场'],
        ['弹性', '供求关系', '边际成本'],
        ['市场', '市场均衡'],
        ['垄断', '弹性'],
      ],
    });
    return sampleWords.map((words, i) => ({
      id: `sample_wc_${i}`,
      questionIndex: 0,
      deviceToken: `sample_wc_${i}`,
      voterName: '',
      payload: { words },
      createdAt: now,
    }));
  }
  if (q.type === 'OPEN_ENDED') {
    const texts = tx({
      vi: [
        'Cách phân biệt độ co giãn điểm và độ co giãn khoảng khi làm trắc nghiệm nhanh.',
        'Phần thặng dư tiêu dùng và phần mất không (DWL) khi đánh thuế.',
        'Ví dụ về doanh thu biên và chi phí biên của doanh nghiệp cạnh tranh hoàn hảo rất dễ hiểu ạ!',
      ],
      en: [
        'How to quickly tell point elasticity apart from arc elasticity on quizzes.',
        'Consumer surplus and deadweight loss (DWL) when a tax is imposed.',
        'The examples of marginal revenue and marginal cost in perfect competition were super clear!',
      ],
      zh: [
        '做快问快答时如何快速区分点弹性与弧弹性。',
        '征税情况下的消费者剩余与无谓损失（DWL）。',
        '完全竞争企业边际收益与边际成本的例子非常容易理解！',
      ],
    });
    return texts.map((text, i) => ({
      id: `sample_oe_${i}`,
      questionIndex: 0,
      deviceToken: `sample_oe_${i}`,
      voterName: '',
      payload: { text },
      createdAt: now,
    }));
  }
  if (q.type === 'SCALES') {
    const stmts = q.scaleStatements ?? [];
    const min = q.scaleMin ?? 1;
    const max = q.scaleMax ?? 5;
    const sampleScores = [max, Math.max(min, max - 1), Math.max(min, max - 1), Math.max(min, Math.round((min + max) / 2)), max];
    return sampleScores.map((s, i) => {
      const ratings: Record<string, number> = {};
      stmts.forEach((st, si) => {
        ratings[st.id] = Math.max(min, Math.min(max, s - (si % 2)));
      });
      return {
        id: `sample_sc_${i}`,
        questionIndex: 0,
        deviceToken: `sample_sc_${i}`,
        voterName: '',
        payload: { ratings },
        createdAt: now,
      };
    });
  }
  if (q.type === 'RANKING') {
    const ids = (q.options ?? []).map((o) => o.id);
    if (ids.length < 2) return [];
    const perms = [
      [...ids],
      [ids[1], ids[0], ...ids.slice(2)],
      [...ids],
      [ids[0], ids[ids.length - 1], ...ids.slice(1, -1)],
    ];
    return perms.map((rankedOptionIds, i) => ({
      id: `sample_rk_${i}`,
      questionIndex: 0,
      deviceToken: `sample_rk_${i}`,
      voterName: '',
      payload: { rankedOptionIds },
      createdAt: now,
    }));
  }
  if (q.type === 'MATRIX_2X2') {
    const pts = [
      { x: 72, y: 78 },
      { x: 64, y: 82 },
      { x: 81, y: 69 },
      { x: 42, y: 61 },
      { x: 58, y: 45 },
      { x: 76, y: 88 },
      { x: 35, y: 38 },
      { x: 68, y: 74 },
    ];
    return pts.map((matrixPoint, i) => ({
      id: `sample_mx_${i}`,
      questionIndex: 0,
      deviceToken: `sample_mx_${i}`,
      voterName: '',
      payload: { matrixPoint },
      createdAt: now,
    }));
  }
  return [];
}

export const QuickPollHubPanel: React.FC<QuickPollHubPanelProps> = ({
  isAdminEmbedded = false,
}) => {
  const navigate = useNavigate();
  const { tx } = useTranslation();

  const [sessionTitle, setSessionTitle] = useState(() =>
    tx({
      vi: 'Khảo sát nhanh trên lớp',
      en: 'Quick Classroom Poll',
      zh: '课堂快速投票',
    }),
  );
  const [themeId, setThemeId] = useState<PollThemeId>(DEFAULT_POLL_THEME_ID);
  const [questions, setQuestions] = useState<PollQuestion[]>(() => [
    QUESTION_TEMPLATES[0].factory(tx),
  ]);
  const [activeIdx, setActiveIdx] = useState(0);
  const [allowMultipleVotes, setAllowMultipleVotes] = useState(false);
  const [hideResults, setHideResults] = useState(false);
  const [creating, setCreating] = useState(false);
  const [error, setError] = useState('');

  // Studio Preview mode
  const [previewMode, setPreviewMode] = useState<'SPLIT' | 'STAGE'>('SPLIT');
  const [useSamplePreview, setUseSamplePreview] = useState(true);
  const [previewVotes, setPreviewVotes] = useState<Record<string, LocalPollVoteRecord[]>>({});
  const [previewResetKey, setPreviewResetKey] = useState(0);

  // Saved rooms list
  const [myPolls, setMyPolls] = useState<PollListItem[]>([]);
  const [loadingList, setLoadingList] = useState(false);
  const [copiedPin, setCopiedPin] = useState<string | null>(null);

  const activeTheme = useMemo(() => getPollTheme(themeId), [themeId]);

  const loadPolls = useCallback(async () => {
    setLoadingList(true);
    try {
      const list = await fetchMyPolls();
      setMyPolls(list);
    } finally {
      setLoadingList(false);
    }
  }, []);

  useEffect(() => {
    void loadPolls();
  }, [loadPolls]);

  const currentQ = questions[activeIdx] ?? questions[0];

  const updateCurrentQuestion = (patch: Partial<PollQuestion>) => {
    setQuestions((prev) =>
      prev.map((q, idx) => (idx === activeIdx ? { ...q, ...patch } : q)),
    );
  };

  const applyTemplateToCurrent = (type: PollQuestionType) => {
    const tpl = QUESTION_TEMPLATES.find((t) => t.type === type) ?? QUESTION_TEMPLATES[0];
    const nextQ = tpl.factory(tx);
    setQuestions((prev) =>
      prev.map((q, idx) => (idx === activeIdx ? { ...nextQ, id: q.id } : q)),
    );
  };

  const addSlideWithTemplate = (type: PollQuestionType) => {
    const tpl = QUESTION_TEMPLATES.find((t) => t.type === type) ?? QUESTION_TEMPLATES[0];
    const nextQ = tpl.factory(tx);
    setQuestions((prev) => {
      const next = [...prev, nextQ];
      setActiveIdx(next.length - 1);
      return next;
    });
  };

  const duplicateSlide = (idx: number) => {
    const source = questions[idx];
    if (!source) return;
    const copy: PollQuestion = {
      ...source,
      id: `pq_${Date.now().toString(36)}`,
      title: `${source.title} (${tx({ vi: 'bản sao', en: 'copy', zh: '副本' })})`,
    };
    setQuestions((prev) => {
      const next = [...prev];
      next.splice(idx + 1, 0, copy);
      setActiveIdx(idx + 1);
      return next;
    });
  };

  const removeSlide = (idx: number) => {
    if (questions.length <= 1) return;
    setQuestions((prev) => prev.filter((_, i) => i !== idx));
    setActiveIdx((prev) => Math.max(0, prev >= idx ? prev - 1 : prev));
  };

  const handleImageUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    if (file.size > 180 * 1024) {
      setError(
        tx({
          vi: 'Ảnh minh họa nên nhỏ hơn 180 KB để đồng bộ nhanh trên lớp.',
          en: 'Illustration image should be under 180 KB for fast classroom sync.',
          zh: '插图应小于 180 KB 以便在课堂上快速同步。',
        }),
      );
      return;
    }
    const reader = new FileReader();
    reader.onload = () => {
      if (typeof reader.result === 'string') {
        updateCurrentQuestion({ imageUrl: reader.result });
        setError('');
      }
    };
    reader.readAsDataURL(file);
  };

  const previewVoteList = useMemo(() => {
    const userVotes = previewVotes[currentQ.id] ?? [];
    if (!useSamplePreview) return userVotes;
    return [...buildSampleVotesForQuestion(currentQ, tx), ...userVotes];
  }, [currentQ, previewVotes, useSamplePreview, tx]);

  const previewAggregation = useMemo(
    () => aggregatePollVotes(currentQ, previewVoteList, [], [], false, activeIdx),
    [currentQ, previewVoteList, activeIdx],
  );

  const handlePreviewVoteSubmit = (payload: PollVotePayload) => {
    const rec: LocalPollVoteRecord = {
      id: `pv_prev_${Date.now().toString(36)}`,
      questionIndex: activeIdx,
      deviceToken: 'preview_user',
      voterName: '',
      payload,
      createdAt: new Date().toISOString(),
    };
    setPreviewVotes((prev) => ({
      ...prev,
      [currentQ.id]: [...(prev[currentQ.id] ?? []), rec],
    }));
    setPreviewResetKey((k) => k + 1);
  };

  const handleCreateAndLaunch = async () => {
    setError('');
    for (let i = 0; i < questions.length; i += 1) {
      const q = questions[i];
      if (!q.title.trim()) {
        setError(
          tx({
            vi: `Câu hỏi #${i + 1} chưa có nội dung.`,
            en: `Question #${i + 1} is missing a title.`,
            zh: `第 ${i + 1} 题尚未填写内容。`,
          }),
        );
        setActiveIdx(i);
        return;
      }
      if (q.type === 'MULTIPLE_CHOICE' || q.type === 'RANKING') {
        const validOpts = (q.options ?? []).filter((o) => o.text.trim());
        if (validOpts.length < 2) {
          setError(
            tx({
              vi: `Câu hỏi #${i + 1} cần ít nhất 2 lựa chọn không rỗng.`,
              en: `Question #${i + 1} requires at least 2 non-empty options.`,
              zh: `第 ${i + 1} 题至少需要 2 个非空选项。`,
            }),
          );
          setActiveIdx(i);
          return;
        }
      }
      if (q.type === 'SCALES') {
        const validStmts = (q.scaleStatements ?? []).filter((s) => s.text.trim());
        if (validStmts.length < 1) {
          setError(
            tx({
              vi: `Câu hỏi thang đo #${i + 1} cần ít nhất 1 phát biểu.`,
              en: `Scale question #${i + 1} requires at least 1 statement.`,
              zh: `第 ${i + 1} 题量表至少需要 1 条陈述。`,
            }),
          );
          setActiveIdx(i);
          return;
        }
      }
    }

    setCreating(true);
    const res = await createQuickPoll({
      title:
        sessionTitle.trim() ||
        questions[0]?.title ||
        tx({ vi: 'Khảo sát nhanh trên lớp', en: 'Quick Classroom Poll', zh: '课堂快速投票' }),
      themeId,
      questions,
      allowMultipleVotes,
      hideResults,
    });
    setCreating(false);

    if (!res.ok || !res.sessionId) {
      setError(
        res.error ??
          tx({
            vi: 'Không thể tạo phòng khảo sát.',
            en: 'Unable to create poll room.',
            zh: '无法创建投票房间。',
          }),
      );
      return;
    }

    navigate(`/poll/host/${res.sessionId}`);
  };

  const handleCopyVoteLink = (pin: string) => {
    const url = `${window.location.origin}/vote/${pin}`;
    navigator.clipboard?.writeText(url).catch(() => {});
    setCopiedPin(pin);
    window.setTimeout(() => setCopiedPin((cur) => (cur === pin ? null : cur)), 2000);
  };

  const handleDeletePoll = async (sessionId: string) => {
    const ok = await deleteQuickPoll(sessionId);
    if (ok) {
      setMyPolls((prev) => prev.filter((p) => p.id !== sessionId));
    }
  };

  return (
    <div className="space-y-6">
      {/* Studio Top Bar */}
      <div className="flex flex-wrap items-center justify-between gap-3">
        <div>
          <div className="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-[0.18em] text-cyan-700 bg-cyan-50 border border-cyan-200 px-2.5 py-0.5 rounded-full mb-1.5">
            <Sparkles className="w-3 h-3" />{' '}
            {tx({
              vi: 'Studio 2.0 • 6 Chủ đề Sân khấu • 6 Loại Biểu đồ',
              en: 'Studio 2.0 • 6 Stage Themes • 6 Chart Types',
              zh: 'Studio 2.0 • 6 套舞台主题 • 6 种图表类型',
            })}
          </div>
          <h2 className="text-lg sm:text-xl font-black text-ink-900 flex items-center gap-2">
            {tx({
              vi: 'Quick Poll Studio (Kiểu Mentimeter Pro)',
              en: 'Quick Poll Studio (Mentimeter Pro Style)',
              zh: 'Quick Poll Studio（Mentimeter Pro 风格）',
            })}
            <InfoHint
              title={tx({
                vi: 'Khảo sát trực tiếp & Đám mây từ trên lớp',
                en: 'Live Classroom Polls & Word Clouds',
                zh: '课堂实时投票与词云互动',
              })}
              text={tx({
                vi: '• Tạo nhanh slide Trắc nghiệm, Đám mây từ (Word Cloud), Thang điểm, Xếp hạng hoặc Câu hỏi mở.\n• Bấm "Tạo phòng & Chiếu Live" để lấy mã PIN + QR cho sinh viên quét bằng điện thoại tại /vote và xem biểu đồ nhảy theo thời gian thực.',
                en: '• Quickly build Multiple Choice, Word Cloud, Scales, Ranking, or Open-Ended slides.\n• Click "Create Room & Go Live" to get a PIN + QR code for students to scan at /vote and watch charts animate in real time.',
                zh: '• 快速创建选择题、词云、量表、排序或开放问答幻灯片。\n• 点击“创建房间并实时投屏”获取 PIN 码和二维码，学生可在 /vote 扫码参与并实时查看图表变化。',
              })}
            />
          </h2>
          <p className="text-xs text-ink-500 mt-0.5">
            {tx({
              vi: 'Thiết kế slide khảo sát trên nền sân khấu 2K, trình chiếu cho sinh viên quét QR tại',
              en: 'Design poll slides on 2K stage backdrops and present for students to scan QR at',
              zh: '在 2K 舞台背景上设计投票幻灯片，现场展示供学生在',
            })}{' '}
            <code className="px-1.5 py-0.5 rounded bg-slate-100 text-cyan-800 font-mono">/vote</code>
            {tx({ vi: '.', en: '.', zh: ' 扫码参与。' })}
          </p>
        </div>
        <div className="flex flex-wrap items-center gap-2">
          <a
            href="/vote"
            target="_blank"
            rel="noopener noreferrer"
            className="text-xs font-bold px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 inline-flex items-center gap-1.5"
          >
            {tx({
              vi: 'Trang bình chọn SV (/vote)',
              en: 'Student Vote Page (/vote)',
              zh: '学生投票页 (/vote)',
            })}{' '}
            <ExternalLink className="w-3.5 h-3.5" />
          </a>
          {isAdminEmbedded && (
            <a
              href="/poll"
              target="_blank"
              rel="noopener noreferrer"
              className="text-xs font-bold px-3.5 py-2 rounded-xl border border-cyan-200 bg-cyan-50 hover:bg-cyan-100 text-cyan-800 inline-flex items-center gap-1.5"
            >
              {tx({
                vi: 'Mở Studio độc lập (/poll)',
                en: 'Open Standalone Studio (/poll)',
                zh: '打开独立工作室 (/poll)',
              })}{' '}
              <ExternalLink className="w-3.5 h-3.5" />
            </a>
          )}
          <button
            type="button"
            disabled={creating}
            onClick={() => void handleCreateAndLaunch()}
            className="text-xs font-extrabold px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-indigo-600 hover:from-cyan-700 hover:to-indigo-700 disabled:opacity-60 text-white inline-flex items-center gap-1.5 shadow-sm transition active:scale-[0.98]"
          >
            <Presentation className="w-4 h-4" />
            {creating
              ? tx({ vi: 'Đang tạo...', en: 'Creating...', zh: '创建中...' })
              : tx({
                  vi: 'Tạo phòng & Chiếu Live',
                  en: 'Create Room & Go Live',
                  zh: '创建房间并实时投屏',
                })}
          </button>
        </div>
      </div>

      {/* 3-Pane Slide Studio */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        {/* PANE 1 (LEFT): Slide Thumbnails & Session Title */}
        <div className="lg:col-span-3 rounded-2xl border border-slate-200 bg-slate-50/80 p-3.5 space-y-3">
          <div>
            <label className="block text-[11px] font-bold uppercase tracking-wider text-ink-500 mb-1">
              {tx({ vi: 'Tên phiên khảo sát', en: 'Poll Session Title', zh: '投票会话名称' })}
            </label>
            <input
              type="text"
              value={sessionTitle}
              onChange={(e) => setSessionTitle(e.target.value)}
              placeholder={tx({
                vi: 'Ví dụ: Kinh tế Vi mô - Buổi 4',
                en: 'e.g. Microeconomics - Lecture 4',
                zh: '例如：微观经济学 - 第 4 讲',
              })}
              className="w-full h-9 px-3 rounded-xl border border-slate-300 bg-white text-xs font-bold text-ink-900 focus:outline-none focus:ring-2 focus:ring-cyan-500"
            />
          </div>

          <div className="flex items-center justify-between pt-1">
            <span className="text-xs font-extrabold text-ink-800 flex items-center gap-1.5">
              <Layers className="w-3.5 h-3.5 text-cyan-600" />
              {tx({ vi: 'Slides', en: 'Slides', zh: '幻灯片' })} ({questions.length})
            </span>
            <button
              type="button"
              onClick={() => addSlideWithTemplate(currentQ.type)}
              className="text-xs font-bold px-2.5 py-1 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white inline-flex items-center gap-1"
            >
              <Plus className="w-3.5 h-3.5" />{' '}
              {tx({ vi: 'Thêm slide', en: 'Add Slide', zh: '添加幻灯片' })}
            </button>
          </div>

          <div className="space-y-2 max-h-[380px] overflow-y-auto pr-0.5">
            {questions.map((q, idx) => {
              const tpl = QUESTION_TEMPLATES.find((t) => t.type === q.type);
              const Icon = tpl?.icon ?? BarChart3;
              const isSelected = idx === activeIdx;
              return (
                <div
                  key={q.id}
                  onClick={() => setActiveIdx(idx)}
                  role="button"
                  tabIndex={0}
                  className={`group rounded-xl border p-2.5 cursor-pointer transition-all ${
                    isSelected
                      ? 'border-cyan-500 bg-white ring-2 ring-cyan-200 shadow-xs'
                      : 'border-slate-200 bg-white/70 hover:bg-white hover:border-slate-300'
                  }`}
                >
                  <div className="flex items-start justify-between gap-2">
                    <div className="flex items-center gap-2 min-w-0">
                      <span
                        className={`w-6 h-6 rounded-lg bg-gradient-to-br ${tpl?.accent ?? 'from-indigo-500 to-violet-600'} text-white flex items-center justify-center shrink-0 text-[10px] font-black`}
                      >
                        <Icon className="w-3.5 h-3.5" />
                      </span>
                      <div className="min-w-0">
                        <div className="text-[10px] font-bold text-ink-400">
                          {tx({ vi: `Slide ${idx + 1}`, en: `Slide ${idx + 1}`, zh: `第 ${idx + 1} 页` })} •{' '}
                          {tpl ? tx(tpl.shortLabel) : ''}
                        </div>
                        <div className="text-xs font-bold text-ink-900 truncate">
                          {q.title ||
                            tx({ vi: 'Chưa có tiêu đề', en: 'Untitled slide', zh: '未命名幻灯片' })}
                        </div>
                      </div>
                    </div>
                    <div className="flex items-center gap-0.5 opacity-0 group-hover:opacity-100 transition shrink-0">
                      <button
                        type="button"
                        onClick={(e) => {
                          e.stopPropagation();
                          duplicateSlide(idx);
                        }}
                        className="p-1 rounded hover:bg-slate-100 text-ink-500"
                        title={tx({
                          vi: 'Nhân bản slide',
                          en: 'Duplicate slide',
                          zh: '复制幻灯片',
                        })}
                      >
                        <Copy className="w-3 h-3" />
                      </button>
                      {questions.length > 1 && (
                        <button
                          type="button"
                          onClick={(e) => {
                            e.stopPropagation();
                            removeSlide(idx);
                          }}
                          className="p-1 rounded hover:bg-rose-50 text-rose-500"
                          title={tx({ vi: 'Xóa slide', en: 'Delete slide', zh: '删除幻灯片' })}
                        >
                          <Trash2 className="w-3 h-3" />
                        </button>
                      )}
                    </div>
                  </div>
                </div>
              );
            })}
          </div>

          {/* 6 Question Types Quick Switcher */}
          <div className="pt-2 border-t border-slate-200 space-y-2">
            <span className="block text-[11px] font-bold uppercase tracking-wider text-ink-500">
              {tx({
                vi: `Đổi loại câu hỏi cho Slide #${activeIdx + 1}`,
                en: `Change question type for Slide #${activeIdx + 1}`,
                zh: `更改第 ${activeIdx + 1} 页题型`,
              })}
            </span>
            <div className="grid grid-cols-2 gap-1.5">
              {QUESTION_TEMPLATES.map((tpl) => {
                const Icon = tpl.icon;
                const isActive = currentQ.type === tpl.type;
                return (
                  <button
                    key={tpl.type}
                    type="button"
                    onClick={() => applyTemplateToCurrent(tpl.type)}
                    className={`text-left rounded-xl border p-2 transition flex items-center gap-1.5 ${
                      isActive
                        ? 'border-cyan-500 bg-cyan-50 text-cyan-950 font-extrabold'
                        : 'border-slate-200 bg-white hover:border-cyan-300 text-ink-700 font-semibold'
                    }`}
                  >
                    <span
                      className={`w-6 h-6 rounded-lg bg-gradient-to-br ${tpl.accent} text-white flex items-center justify-center shrink-0`}
                    >
                      <Icon className="w-3.5 h-3.5" />
                    </span>
                    <span className="text-[11px] leading-tight truncate">
                      {tx(tpl.shortLabel)}
                    </span>
                  </button>
                );
              })}
            </div>
          </div>
        </div>

        {/* PANE 2 (CENTER): 16:9 Stage Backdrop & Split Preview */}
        <div className="lg:col-span-5 rounded-2xl border border-slate-200 bg-slate-100/80 p-3.5 space-y-3">
          <div className="flex flex-wrap items-center justify-between gap-2">
            <div className="flex items-center gap-1 bg-white p-1 rounded-xl border border-slate-200">
              <button
                type="button"
                onClick={() => setPreviewMode('SPLIT')}
                className={`px-2.5 py-1 rounded-lg text-[11px] font-bold flex items-center gap-1 ${
                  previewMode === 'SPLIT' ? 'bg-slate-900 text-white' : 'text-ink-600'
                }`}
              >
                <Smartphone className="w-3 h-3" />{' '}
                {tx({ vi: 'Chia đôi', en: 'Split View', zh: '分屏预览' })}
              </button>
              <button
                type="button"
                onClick={() => setPreviewMode('STAGE')}
                className={`px-2.5 py-1 rounded-lg text-[11px] font-bold flex items-center gap-1 ${
                  previewMode === 'STAGE' ? 'bg-slate-900 text-white' : 'text-ink-600'
                }`}
              >
                <Monitor className="w-3 h-3" />{' '}
                {tx({ vi: 'Sân khấu 16:9', en: '16:9 Stage', zh: '16:9 舞台' })}
              </button>
            </div>
            <div className="flex items-center gap-1.5">
              <button
                type="button"
                onClick={() => setUseSamplePreview((v) => !v)}
                className={`px-2.5 py-1 rounded-lg text-[11px] font-bold border transition ${
                  useSamplePreview
                    ? 'bg-indigo-600 text-white border-indigo-600'
                    : 'bg-white text-ink-700 border-slate-200'
                }`}
              >
                {useSamplePreview
                  ? tx({ vi: 'Số liệu mẫu', en: 'Sample Data', zh: '示例数据' })
                  : tx({ vi: 'Vote thử', en: 'Test Vote', zh: '试投模式' })}
              </button>
              <button
                type="button"
                onClick={() => setPreviewVotes({})}
                className="px-2 py-1 rounded-lg text-[11px] font-bold border border-slate-200 bg-white text-ink-600 hover:bg-slate-50"
              >
                {tx({ vi: 'Reset', en: 'Reset', zh: '重置' })}
              </button>
            </div>
          </div>

          {/* Stage Backdrop Canvas */}
          <div
            className={`relative rounded-2xl overflow-hidden border border-slate-300 shadow-md bg-gradient-to-br ${activeTheme.fallbackGradient} p-4`}
            style={{
              backgroundImage: `url(${activeTheme.backdropUrl})`,
              backgroundSize: 'cover',
              backgroundPosition: 'center',
            }}
          >
            <div className="relative z-10 space-y-3">
              {/* Projector Card */}
              <div className={`rounded-2xl border p-4 ${activeTheme.surfaceClass}`}>
                <div className="flex items-start justify-between gap-2 pb-2.5 mb-3 border-b border-current/10">
                  <div className="min-w-0">
                    <div
                      className="text-[10px] font-extrabold uppercase tracking-wider"
                      style={{ color: activeTheme.accentHex }}
                    >
                      {getLocalizedPollThemeName(activeTheme)} • PIN 888888
                    </div>
                    <h4 className={`text-sm font-black leading-snug mt-0.5 ${activeTheme.textPrimaryClass}`}>
                      {currentQ.title ||
                        tx({ vi: 'Tiêu đề câu hỏi', en: 'Question title', zh: '问题标题' })}
                    </h4>
                  </div>
                  <span className={`px-2 py-0.5 rounded-full text-[10px] font-mono font-bold border shrink-0 ${activeTheme.pillClass}`}>
                    {previewVoteList.length} {tx({ vi: 'phiếu', en: 'votes', zh: '票' })}
                  </span>
                </div>

                <PollResultChart
                  question={currentQ}
                  questionIndex={activeIdx}
                  aggregation={previewAggregation}
                  totalVotes={previewVoteList.length}
                  hideResults={hideResults}
                  theme={activeTheme}
                  compact
                />
              </div>

              {/* Interactive Phone Frame below in Split Mode */}
              {previewMode === 'SPLIT' && (
                <div className="mx-auto max-w-[300px]">
                  <div className="text-[10px] font-bold text-center mb-1 opacity-80 text-white drop-shadow">
                    {tx({
                      vi: 'Bấm thử trên điện thoại Sinh viên để thấy biểu đồ nhảy',
                      en: 'Try voting on the student phone to see the chart update live',
                      zh: '在下方学生手机端试投，实时查看图表变化',
                    })}
                  </div>
                  <div className="rounded-[24px] border-[4px] border-slate-900 bg-white p-3 shadow-xl">
                    <div className="w-10 h-1 rounded-full bg-slate-200 mx-auto mb-2" />
                    <PollStudentCard
                      key={`${currentQ.id}_${previewResetKey}`}
                      question={currentQ}
                      theme={activeTheme}
                      compact
                      onSubmit={handlePreviewVoteSubmit}
                    />
                  </div>
                </div>
              )}
            </div>
          </div>
        </div>

        {/* PANE 3 (RIGHT): Properties, Theme Picker & Launch */}
        <div className="lg:col-span-4 rounded-2xl border border-slate-200 bg-white p-4 space-y-4">
          {/* 6 Stage Theme Swatches */}
          <div className="space-y-2">
            <div className="flex items-center justify-between">
              <span className="text-xs font-extrabold text-ink-800 flex items-center gap-1.5">
                <Palette className="w-3.5 h-3.5 text-cyan-600" />
                {tx({
                  vi: 'Chủ đề Sân khấu (Gemini 2K)',
                  en: 'Stage Themes (Gemini 2K)',
                  zh: '舞台主题（Gemini 2K）',
                })}
              </span>
              <span className="text-[11px] font-semibold text-ink-500">
                {getLocalizedPollThemeName(activeTheme)}
              </span>
            </div>
            <div className="grid grid-cols-3 gap-2">
              {POLL_THEME_LIST.map((t) => {
                const selected = t.id === themeId;
                return (
                  <button
                    key={t.id}
                    type="button"
                    onClick={() => setThemeId(t.id)}
                    className={`rounded-xl border p-1.5 text-left transition ${
                      selected
                        ? 'border-cyan-600 ring-2 ring-cyan-200 bg-cyan-50/40'
                        : 'border-slate-200 hover:border-slate-300'
                    }`}
                  >
                    <div
                      className="h-9 w-full rounded-lg bg-cover bg-center border border-black/10 mb-1"
                      style={{
                        backgroundImage: `url(${t.backdropUrl})`,
                        backgroundColor: t.swatchColor,
                      }}
                    />
                    <div className="text-[10px] font-bold text-ink-800 truncate">
                      {getLocalizedPollThemeName(t)}
                    </div>
                  </button>
                );
              })}
            </div>
          </div>

          <div className="border-t border-slate-100 pt-3 space-y-3">
            <div>
              <label className="block text-xs font-bold text-ink-700 mb-1">
                {tx({
                  vi: `Nội dung câu hỏi #${activeIdx + 1}`,
                  en: `Question #${activeIdx + 1} text`,
                  zh: `第 ${activeIdx + 1} 题内容`,
                })}
              </label>
              <input
                type="text"
                value={currentQ.title}
                onChange={(e) => updateCurrentQuestion({ title: e.target.value })}
                placeholder={tx({
                  vi: 'Nhập câu hỏi...',
                  en: 'Enter your question...',
                  zh: '输入问题...',
                })}
                className="w-full h-10 px-3 rounded-xl border border-slate-300 text-xs font-bold text-ink-900 focus:outline-none focus:ring-2 focus:ring-cyan-500"
              />
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
              <div>
                <label className="block text-[11px] font-semibold text-ink-600 mb-1">
                  {tx({ vi: 'Ghi chú phụ', en: 'Subtitle / Note', zh: '副标题 / 备注' })}
                </label>
                <input
                  type="text"
                  value={currentQ.description ?? ''}
                  onChange={(e) => updateCurrentQuestion({ description: e.target.value })}
                  placeholder={tx({
                    vi: 'Hướng dẫn ngắn...',
                    en: 'Short instruction...',
                    zh: '简短说明...',
                  })}
                  className="w-full h-9 px-2.5 rounded-xl border border-slate-200 text-xs text-ink-800"
                />
              </div>
              <div>
                <label className="block text-[11px] font-semibold text-ink-600 mb-1">
                  {tx({
                    vi: 'Ảnh minh họa (tùy chọn)',
                    en: 'Illustration (optional)',
                    zh: '插图（可选）',
                  })}
                </label>
                <div className="flex items-center gap-1.5">
                  <label className="flex-1 h-9 px-2.5 rounded-xl border border-dashed border-slate-300 hover:border-cyan-500 bg-slate-50 text-[11px] font-bold text-ink-700 flex items-center justify-center gap-1 cursor-pointer truncate">
                    <ImagePlus className="w-3.5 h-3.5 text-cyan-600 shrink-0" />
                    {currentQ.imageUrl
                      ? tx({ vi: 'Đổi ảnh', en: 'Change image', zh: '更换图片' })
                      : tx({ vi: 'Tải ảnh', en: 'Upload image', zh: '上传图片' })}
                    <input
                      type="file"
                      accept="image/*"
                      onChange={handleImageUpload}
                      className="hidden"
                    />
                  </label>
                  {currentQ.imageUrl && (
                    <button
                      type="button"
                      onClick={() => updateCurrentQuestion({ imageUrl: '' })}
                      className="h-9 px-2 rounded-xl border border-rose-200 text-rose-600 text-xs font-bold"
                    >
                      {tx({ vi: 'Xóa', en: 'Remove', zh: '删除' })}
                    </button>
                  )}
                </div>
              </div>
            </div>

            {/* Type-specific editor */}
            {(currentQ.type === 'MULTIPLE_CHOICE' || currentQ.type === 'RANKING') && (
              <div className="space-y-2 pt-1">
                <div className="flex items-center justify-between">
                  <span className="text-xs font-bold text-ink-700">
                    {tx({ vi: 'Lựa chọn', en: 'Options', zh: '选项' })} ({(currentQ.options ?? []).length}/12)
                  </span>
                  {(currentQ.options ?? []).length < 12 && (
                    <button
                      type="button"
                      onClick={() => {
                        const opts = currentQ.options ?? [];
                        const nextIdx = opts.length;
                        updateCurrentQuestion({
                          options: [
                            ...opts,
                            {
                              id: `opt_${Date.now().toString(36)}_${nextIdx}`,
                              text: tx({
                                vi: `Phương án ${nextIdx + 1}`,
                                en: `Option ${nextIdx + 1}`,
                                zh: `选项 ${nextIdx + 1}`,
                              }),
                              color: POLL_COLORS[nextIdx % POLL_COLORS.length],
                            },
                          ],
                        });
                      }}
                      className="text-xs font-bold text-cyan-700 hover:underline inline-flex items-center gap-1"
                    >
                      <Plus className="w-3.5 h-3.5" /> {tx({ vi: 'Thêm', en: 'Add', zh: '添加' })}
                    </button>
                  )}
                </div>
                <div className="space-y-1.5">
                  {(currentQ.options ?? []).map((opt, oi) => (
                    <div key={opt.id} className="flex items-center gap-2">
                      <span
                        className="w-3.5 h-3.5 rounded-full shrink-0"
                        style={{ backgroundColor: opt.color || POLL_COLORS[oi % POLL_COLORS.length] }}
                      />
                      <input
                        type="text"
                        value={opt.text}
                        onChange={(e) => {
                          const next = (currentQ.options ?? []).map((o, i) =>
                            i === oi ? { ...o, text: e.target.value } : o,
                          );
                          updateCurrentQuestion({ options: next });
                        }}
                        className="flex-1 h-8 px-2.5 rounded-lg border border-slate-300 text-xs font-semibold text-ink-900"
                      />
                      {(currentQ.options ?? []).length > 2 && (
                        <button
                          type="button"
                          onClick={() => {
                            const next = (currentQ.options ?? []).filter((_, i) => i !== oi);
                            updateCurrentQuestion({ options: next });
                          }}
                          className="p-1 rounded-lg text-ink-400 hover:text-rose-600"
                        >
                          <Trash2 className="w-3.5 h-3.5" />
                        </button>
                      )}
                    </div>
                  ))}
                </div>

                {currentQ.type === 'MULTIPLE_CHOICE' && (
                  <div className="pt-2 space-y-2 border-t border-slate-100">
                    <div className="flex flex-wrap gap-1">
                      {(
                        [
                          ['BAR', tx({ vi: 'Cột đứng', en: 'Vertical Bar', zh: '柱状图' })],
                          ['HORIZONTAL_BAR', tx({ vi: 'Thanh ngang', en: 'Horizontal Bar', zh: '条形图' })],
                          ['DONUT', tx({ vi: 'Donut %', en: 'Donut %', zh: '环形图 %' })],
                          ['DOTS', tx({ vi: 'Chấm tròn', en: 'Dots', zh: '点阵图' })],
                        ] as Array<[PollChartType, string]>
                      ).map(([ct, lbl]) => (
                        <button
                          key={ct}
                          type="button"
                          onClick={() => updateCurrentQuestion({ chartType: ct })}
                          className={`px-2 py-1 rounded-lg text-[11px] font-bold border transition ${
                            (currentQ.chartType ?? 'BAR') === ct
                              ? 'bg-indigo-600 text-white border-indigo-600'
                              : 'bg-slate-50 text-ink-700 border-slate-200'
                          }`}
                        >
                          {lbl}
                        </button>
                      ))}
                    </div>
                    <label className="flex items-center gap-2 text-xs font-semibold text-ink-700 cursor-pointer">
                      <input
                        type="checkbox"
                        checked={Boolean(currentQ.allowMultipleSelections)}
                        onChange={(e) =>
                          updateCurrentQuestion({ allowMultipleSelections: e.target.checked })
                        }
                        className="rounded border-slate-300 text-indigo-600"
                      />
                      {tx({
                        vi: 'Cho phép chọn nhiều đáp án',
                        en: 'Allow selecting multiple options',
                        zh: '允许选择多个答案',
                      })}
                    </label>
                  </div>
                )}
              </div>
            )}

            {currentQ.type === 'WORD_CLOUD' && (
              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({
                    vi: 'Số từ khóa tối đa mỗi sinh viên',
                    en: 'Max keywords per student',
                    zh: '每位学生最多提交关键词数',
                  })}
                </label>
                <select
                  value={currentQ.maxWordsPerVoter ?? 3}
                  onChange={(e) =>
                    updateCurrentQuestion({ maxWordsPerVoter: Number(e.target.value) })
                  }
                  className="w-full h-9 px-3 rounded-xl border border-slate-300 text-xs font-bold text-ink-800 bg-white"
                >
                  {[1, 2, 3, 4, 5].map((n) => (
                    <option key={n} value={n}>
                      {n}{' '}
                      {tx({
                        vi: 'từ khóa / người',
                        en: 'keywords / student',
                        zh: '个关键词 / 人',
                      })}
                    </option>
                  ))}
                </select>
              </div>
            )}

            {currentQ.type === 'OPEN_ENDED' && (
              <div className="flex items-center justify-between gap-2">
                <span className="text-xs font-bold text-ink-700">
                  {tx({ vi: 'Bố cục thẻ:', en: 'Card layout:', zh: '卡片布局：' })}
                </span>
                <div className="flex gap-1.5">
                  <button
                    type="button"
                    onClick={() => updateCurrentQuestion({ openEndedLayout: 'GRID' })}
                    className={`px-2.5 py-1 rounded-lg text-xs font-bold border ${
                      (currentQ.openEndedLayout ?? 'GRID') === 'GRID'
                        ? 'bg-emerald-600 text-white border-emerald-600'
                        : 'bg-slate-50 text-ink-700 border-slate-200'
                    }`}
                  >
                    {tx({ vi: 'Lưới thẻ', en: 'Card Grid', zh: '网格布局' })}
                  </button>
                  <button
                    type="button"
                    onClick={() => updateCurrentQuestion({ openEndedLayout: 'FLOW' })}
                    className={`px-2.5 py-1 rounded-lg text-xs font-bold border ${
                      currentQ.openEndedLayout === 'FLOW'
                        ? 'bg-emerald-600 text-white border-emerald-600'
                        : 'bg-slate-50 text-ink-700 border-slate-200'
                    }`}
                  >
                    {tx({ vi: 'Dòng chảy', en: 'Flow Stream', zh: '流式列表' })}
                  </button>
                </div>
              </div>
            )}

            {currentQ.type === 'SCALES' && (
              <div className="space-y-2">
                <div className="grid grid-cols-3 gap-1.5">
                  <select
                    value={currentQ.scaleMax ?? 5}
                    onChange={(e) =>
                      updateCurrentQuestion({ scaleMin: 1, scaleMax: Number(e.target.value) })
                    }
                    className="h-8 px-2 rounded-lg border border-slate-300 text-[11px] font-bold bg-white"
                  >
                    <option value={5}>1 → 5</option>
                    <option value={7}>1 → 7</option>
                    <option value={10}>1 → 10</option>
                  </select>
                  <input
                    type="text"
                    value={currentQ.scaleMinLabel ?? ''}
                    onChange={(e) => updateCurrentQuestion({ scaleMinLabel: e.target.value })}
                    placeholder={tx({ vi: 'Nhãn thấp', en: 'Low label', zh: '低分标签' })}
                    className="h-8 px-2 rounded-lg border border-slate-300 text-[11px]"
                  />
                  <input
                    type="text"
                    value={currentQ.scaleMaxLabel ?? ''}
                    onChange={(e) => updateCurrentQuestion({ scaleMaxLabel: e.target.value })}
                    placeholder={tx({ vi: 'Nhãn cao', en: 'High label', zh: '高分标签' })}
                    className="h-8 px-2 rounded-lg border border-slate-300 text-[11px]"
                  />
                </div>
                <div className="flex items-center justify-between">
                  <span className="text-xs font-bold text-ink-700">
                    {tx({ vi: 'Phát biểu', en: 'Statements', zh: '陈述条目' })}
                  </span>
                  {(currentQ.scaleStatements ?? []).length < 8 && (
                    <button
                      type="button"
                      onClick={() => {
                        const list = currentQ.scaleStatements ?? [];
                        updateCurrentQuestion({
                          scaleStatements: [
                            ...list,
                            {
                              id: `st_${Date.now().toString(36)}_${list.length}`,
                              text: tx({
                                vi: `Phát biểu #${list.length + 1}`,
                                en: `Statement #${list.length + 1}`,
                                zh: `陈述 #${list.length + 1}`,
                              }),
                            },
                          ],
                        });
                      }}
                      className="text-xs font-bold text-cyan-700 hover:underline inline-flex items-center gap-1"
                    >
                      <Plus className="w-3.5 h-3.5" /> {tx({ vi: 'Thêm', en: 'Add', zh: '添加' })}
                    </button>
                  )}
                </div>
                <div className="space-y-1.5">
                  {(currentQ.scaleStatements ?? []).map((st, si) => (
                    <div key={st.id} className="flex items-center gap-1.5">
                      <input
                        type="text"
                        value={st.text}
                        onChange={(e) => {
                          const next = (currentQ.scaleStatements ?? []).map((s, i) =>
                            i === si ? { ...s, text: e.target.value } : s,
                          );
                          updateCurrentQuestion({ scaleStatements: next });
                        }}
                        className="flex-1 h-8 px-2.5 rounded-lg border border-slate-300 text-xs font-semibold"
                      />
                      {(currentQ.scaleStatements ?? []).length > 1 && (
                        <button
                          type="button"
                          onClick={() => {
                            const next = (currentQ.scaleStatements ?? []).filter((_, i) => i !== si);
                            updateCurrentQuestion({ scaleStatements: next });
                          }}
                          className="p-1 text-ink-400 hover:text-rose-600"
                        >
                          <Trash2 className="w-3.5 h-3.5" />
                        </button>
                      )}
                    </div>
                  ))}
                </div>
              </div>
            )}

            {currentQ.type === 'MATRIX_2X2' && (
              <div className="space-y-2 text-xs">
                <div className="grid grid-cols-2 gap-2">
                  <div>
                    <label className="block text-[10px] font-bold text-ink-500 mb-0.5">
                      {tx({
                        vi: 'Tên trục ngang (X)',
                        en: 'Horizontal Axis (X)',
                        zh: '横轴名称 (X)',
                      })}
                    </label>
                    <input
                      type="text"
                      value={currentQ.xAxisLabel ?? ''}
                      onChange={(e) => updateCurrentQuestion({ xAxisLabel: e.target.value })}
                      className="w-full h-8 px-2 rounded-lg border border-slate-300 text-xs font-semibold"
                    />
                  </div>
                  <div>
                    <label className="block text-[10px] font-bold text-ink-500 mb-0.5">
                      {tx({
                        vi: 'Tên trục dọc (Y)',
                        en: 'Vertical Axis (Y)',
                        zh: '纵轴名称 (Y)',
                      })}
                    </label>
                    <input
                      type="text"
                      value={currentQ.yAxisLabel ?? ''}
                      onChange={(e) => updateCurrentQuestion({ yAxisLabel: e.target.value })}
                      className="w-full h-8 px-2 rounded-lg border border-slate-300 text-xs font-semibold"
                    />
                  </div>
                </div>
                <div className="grid grid-cols-2 gap-1.5">
                  <input
                    type="text"
                    value={currentQ.xMinLabel ?? ''}
                    onChange={(e) => updateCurrentQuestion({ xMinLabel: e.target.value })}
                    placeholder={tx({
                      vi: 'X Thấp (Trái)',
                      en: 'X Low (Left)',
                      zh: 'X 低（左）',
                    })}
                    className="h-8 px-2 rounded-lg border border-slate-200 text-[11px]"
                  />
                  <input
                    type="text"
                    value={currentQ.xMaxLabel ?? ''}
                    onChange={(e) => updateCurrentQuestion({ xMaxLabel: e.target.value })}
                    placeholder={tx({
                      vi: 'X Cao (Phải)',
                      en: 'X High (Right)',
                      zh: 'X 高（右）',
                    })}
                    className="h-8 px-2 rounded-lg border border-slate-200 text-[11px]"
                  />
                  <input
                    type="text"
                    value={currentQ.yMinLabel ?? ''}
                    onChange={(e) => updateCurrentQuestion({ yMinLabel: e.target.value })}
                    placeholder={tx({
                      vi: 'Y Thấp (Dưới)',
                      en: 'Y Low (Bottom)',
                      zh: 'Y 低（下）',
                    })}
                    className="h-8 px-2 rounded-lg border border-slate-200 text-[11px]"
                  />
                  <input
                    type="text"
                    value={currentQ.yMaxLabel ?? ''}
                    onChange={(e) => updateCurrentQuestion({ yMaxLabel: e.target.value })}
                    placeholder={tx({
                      vi: 'Y Cao (Trên)',
                      en: 'Y High (Top)',
                      zh: 'Y 高（上）',
                    })}
                    className="h-8 px-2 rounded-lg border border-slate-200 text-[11px]"
                  />
                </div>
                <div className="grid grid-cols-2 gap-1.5 pt-1">
                  {[0, 1, 2, 3].map((qi) => {
                    const labels = currentQ.quadrantLabels ?? [
                      tx({ vi: 'Góc trên trái', en: 'Top-left', zh: '左上象限' }),
                      tx({ vi: 'Góc trên phải', en: 'Top-right', zh: '右上象限' }),
                      tx({ vi: 'Góc dưới trái', en: 'Bottom-left', zh: '左下象限' }),
                      tx({ vi: 'Góc dưới phải', en: 'Bottom-right', zh: '右下象限' }),
                    ];
                    return (
                      <input
                        key={qi}
                        type="text"
                        value={labels[qi] ?? ''}
                        onChange={(e) => {
                          const next: [string, string, string, string] = [
                            labels[0] ?? '',
                            labels[1] ?? '',
                            labels[2] ?? '',
                            labels[3] ?? '',
                          ];
                          next[qi] = e.target.value;
                          updateCurrentQuestion({ quadrantLabels: next });
                        }}
                        placeholder={tx({
                          vi: `Ô #${qi + 1}`,
                          en: `Quadrant #${qi + 1}`,
                          zh: `象限 #${qi + 1}`,
                        })}
                        className="h-8 px-2 rounded-lg border border-slate-200 text-[11px]"
                      />
                    );
                  })}
                </div>
              </div>
            )}
          </div>

          <div className="rounded-xl bg-slate-50 border border-slate-200 p-2.5 space-y-1.5 text-[11px]">
            <label className="flex items-center gap-2 font-semibold text-ink-700 cursor-pointer">
              <input
                type="checkbox"
                checked={allowMultipleVotes}
                onChange={(e) => setAllowMultipleVotes(e.target.checked)}
                className="rounded border-slate-300 text-cyan-600"
              />
              {tx({
                vi: 'Cho phép 1 thiết bị gửi nhiều lần',
                en: 'Allow multiple submissions per device',
                zh: '允许同一设备多次提交',
              })}
            </label>
            <label className="flex items-center gap-2 font-semibold text-ink-700 cursor-pointer">
              <input
                type="checkbox"
                checked={hideResults}
                onChange={(e) => setHideResults(e.target.checked)}
                className="rounded border-slate-300 text-cyan-600"
              />
              {tx({
                vi: 'Ẩn kết quả cho tới khi bấm Công bố',
                en: 'Hide results until revealed',
                zh: '隐藏结果直到点击公布',
              })}
            </label>
          </div>

          {error && (
            <div className="p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700">
              {error}
            </div>
          )}

          <button
            type="button"
            disabled={creating}
            onClick={() => void handleCreateAndLaunch()}
            className="w-full h-11 rounded-xl bg-gradient-to-r from-cyan-600 to-indigo-600 hover:from-cyan-700 hover:to-indigo-700 disabled:opacity-60 text-white font-extrabold text-xs sm:text-sm shadow-sm flex items-center justify-center gap-2 transition active:scale-[0.98]"
          >
            <Presentation className="w-4 h-4" />
            {creating
              ? tx({ vi: 'Đang khởi tạo...', en: 'Creating...', zh: '正在初始化...' })
              : tx({
                  vi: 'Tạo phòng & Chiếu Live ngay',
                  en: 'Create Room & Present Live Now',
                  zh: '立即创建房间并实时投屏',
                })}
          </button>
        </div>
      </div>

      {/* Created Poll Rooms List */}
      <div className="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 space-y-3">
        <div className="flex items-center justify-between gap-2">
          <h3 className="text-sm font-extrabold text-ink-900">
            {tx({
              vi: 'Danh sách phòng Quick Poll của bạn',
              en: 'Your Quick Poll Rooms',
              zh: '你的 Quick Poll 房间列表',
            })}{' '}
            ({myPolls.length})
          </h3>
          <button
            type="button"
            onClick={() => void loadPolls()}
            disabled={loadingList}
            className="text-xs font-bold px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-ink-700 inline-flex items-center gap-1.5"
          >
            <RefreshCw className={`w-3.5 h-3.5 ${loadingList ? 'animate-spin' : ''}`} />
            {tx({ vi: 'Làm mới', en: 'Refresh', zh: '刷新' })}
          </button>
        </div>

        {myPolls.length === 0 ? (
          <p className="text-xs text-ink-500 py-4 text-center">
            {tx({
              vi: 'Chưa có phòng khảo sát nào trên thiết bị/tài khoản này. Hãy bấm “Tạo phòng & Chiếu Live ngay” ở trên!',
              en: 'No poll rooms found on this device/account yet. Click “Create Room & Present Live Now” above!',
              zh: '此设备/账号下暂无投票房间。请点击上方的“立即创建房间并实时投屏”！',
            })}
          </p>
        ) : (
          <div className="divide-y divide-slate-100">
            {myPolls.map((p) => (
              <div
                key={p.id}
                className="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
              >
                <div className="min-w-0 space-y-1">
                  <div className="flex flex-wrap items-center gap-2">
                    <span className="font-bold text-sm text-ink-900 truncate">{p.title}</span>
                    <span className="px-2 py-0.5 rounded-md bg-amber-50 border border-amber-200 font-mono text-xs font-extrabold text-amber-800">
                      PIN: {p.pollPin}
                    </span>
                    <span
                      className={`px-2 py-0.5 rounded-full text-[11px] font-bold ${
                        p.status === 'ACTIVE'
                          ? 'bg-emerald-50 text-emerald-700'
                          : 'bg-slate-100 text-slate-600'
                      }`}
                    >
                      {p.status === 'ACTIVE'
                        ? tx({ vi: 'Đang mở', en: 'Active', zh: '进行中' })
                        : tx({ vi: 'Đã kết thúc', en: 'Ended', zh: '已结束' })}
                    </span>
                  </div>
                  <p className="text-[11px] text-ink-500">
                    {p.totalQuestions} {tx({ vi: 'câu hỏi', en: 'questions', zh: '道题' })} •{' '}
                    {p.voterCount}{' '}
                    {tx({ vi: 'người đã tham gia', en: 'participants', zh: '人参与' })}
                    {p.isAnonymous &&
                      tx({
                        vi: ' • Phòng công khai (tự dọn sau 7 ngày)',
                        en: ' • Public room (auto-cleaned after 7 days)',
                        zh: ' • 公开房间（7 天后自动清理）',
                      })}
                  </p>
                </div>

                <div className="flex flex-wrap items-center gap-2 shrink-0">
                  <button
                    type="button"
                    onClick={() => handleCopyVoteLink(p.pollPin)}
                    className="text-xs font-bold px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 inline-flex items-center gap-1"
                  >
                    {copiedPin === p.pollPin ? (
                      <>
                        <Check className="w-3.5 h-3.5 text-emerald-600" />{' '}
                        {tx({
                          vi: 'Đã chép link SV',
                          en: 'Student link copied',
                          zh: '已复制学生链接',
                        })}
                      </>
                    ) : (
                      <>
                        <Copy className="w-3.5 h-3.5" />{' '}
                        {tx({ vi: 'Link SV', en: 'Student Link', zh: '学生链接' })}
                      </>
                    )}
                  </button>
                  <button
                    type="button"
                    onClick={() => navigate(`/poll/host/${p.id}`)}
                    className="text-xs font-bold px-3.5 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white inline-flex items-center gap-1.5 shadow-2xs"
                  >
                    <Presentation className="w-3.5 h-3.5" />{' '}
                    {tx({
                      vi: 'Mở màn hình Chiếu',
                      en: 'Open Stage Screen',
                      zh: '打开投屏画面',
                    })}
                  </button>
                  <button
                    type="button"
                    onClick={() => void handleDeletePoll(p.id)}
                    className="p-1.5 rounded-xl border border-slate-200 text-ink-400 hover:text-rose-600 hover:border-rose-200"
                    title={tx({ vi: 'Xóa phòng', en: 'Delete room', zh: '删除房间' })}
                  >
                    <Trash2 className="w-4 h-4" />
                  </button>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
};
