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
  getPollTheme,
  POLL_THEME_LIST,
} from '../../data/pollThemes';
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

const QUESTION_TEMPLATES: Array<{
  type: PollQuestionType;
  label: string;
  shortLabel: string;
  badge: string;
  desc: string;
  icon: React.FC<{ className?: string }>;
  accent: string;
  factory: () => PollQuestion;
}> = [
  {
    type: 'MULTIPLE_CHOICE',
    label: 'Bình chọn (4 biểu đồ)',
    shortLabel: 'Bình chọn',
    badge: 'Bar • Ngang • Donut • Dots',
    desc: 'Thu thập ý kiến nhanh, đổi 4 kiểu biểu đồ trực tiếp khi đang chiếu',
    icon: BarChart3,
    accent: 'from-indigo-500 to-violet-600',
    factory: () => ({
      id: `pq_${Date.now().toString(36)}`,
      type: 'MULTIPLE_CHOICE',
      title: 'Bạn đã sẵn sàng cho bài kiểm tra giữa kỳ chưa?',
      description: 'Chọn một đáp án phản ánh đúng nhất trạng thái của bạn',
      chartType: 'BAR',
      allowMultipleSelections: false,
      options: [
        { id: 'opt_1', text: 'Rất tự tin, đã ôn kỹ!', color: POLL_COLORS[1] },
        { id: 'opt_2', text: 'Tàm tạm, cần ôn thêm chút', color: POLL_COLORS[0] },
        { id: 'opt_3', text: 'Ủa hôm nay kiểm tra hả?!', color: POLL_COLORS[5] },
      ],
    }),
  },
  {
    type: 'WORD_CLOUD',
    label: 'Đám mây từ (Spiral)',
    shortLabel: 'Word Cloud',
    badge: 'Xoắn ốc chống đè',
    desc: 'Sinh viên gửi 1–3 từ khóa; từ lặp nhiều phóng lớn ở trung tâm',
    icon: Cloud,
    accent: 'from-cyan-500 to-teal-600',
    factory: () => ({
      id: `pq_${Date.now().toString(36)}`,
      type: 'WORD_CLOUD',
      title: 'Một từ khóa bạn nhớ nhất từ buổi học hôm nay là gì?',
      description: 'Nhập tối đa 3 từ khóa ngắn gọn',
      maxWordsPerVoter: 3,
    }),
  },
  {
    type: 'OPEN_ENDED',
    label: 'Ý kiến mở (Wall)',
    shortLabel: 'Ý kiến mở',
    badge: 'Thẻ ý kiến & Ghim',
    desc: 'Hiển thị các thẻ suy nghĩ tự do; giảng viên có thể ghim hoặc ẩn thẻ',
    icon: MessageSquareText,
    accent: 'from-emerald-500 to-green-600',
    factory: () => ({
      id: `pq_${Date.now().toString(36)}`,
      type: 'OPEN_ENDED',
      title: 'Phần nào trong chương vừa rồi bạn thấy khó hiểu nhất?',
      description: 'Viết ngắn gọn ý kiến hoặc câu hỏi của bạn',
      openEndedLayout: 'GRID',
    }),
  },
  {
    type: 'SCALES',
    label: 'Thang đo (Scales)',
    shortLabel: 'Thang đo',
    badge: 'Đường cong & TB',
    desc: 'Đo mức độ đồng ý theo thang 1–5 hoặc 1–10 kèm đường cong phân bố',
    icon: SlidersHorizontal,
    accent: 'from-amber-500 to-orange-600',
    factory: () => ({
      id: `pq_${Date.now().toString(36)}`,
      type: 'SCALES',
      title: 'Đánh giá mức độ nắm vững kiến thức của bạn',
      scaleMin: 1,
      scaleMax: 5,
      scaleMinLabel: 'Chưa hiểu rõ',
      scaleMaxLabel: 'Nắm rất chắc',
      scaleStatements: [
        { id: 'st_1', text: 'Phân biệt trượt dọc và dịch chuyển đường cầu' },
        { id: 'st_2', text: 'Tính toán độ co giãn của cầu theo giá' },
      ],
    }),
  },
  {
    type: 'RANKING',
    label: 'Xếp hạng (Ranking)',
    shortLabel: 'Xếp hạng',
    badge: 'Borda Score',
    desc: 'Sinh viên sắp thứ tự ưu tiên trên điện thoại, màn hình tự tính điểm',
    icon: ListOrdered,
    accent: 'from-rose-500 to-pink-600',
    factory: () => ({
      id: `pq_${Date.now().toString(36)}`,
      type: 'RANKING',
      title: 'Sắp xếp các hình thức học tập hiệu quả nhất với bạn',
      options: [
        { id: 'opt_1', text: 'Thảo luận tình huống thực tế (Case study)', color: POLL_COLORS[0] },
        { id: 'opt_2', text: 'Chơi Kahoot / Quiz ôn tập nhanh', color: POLL_COLORS[1] },
        { id: 'opt_3', text: 'Giải bài tập định lượng trên lớp', color: POLL_COLORS[2] },
        { id: 'opt_4', text: 'Làm việc nhóm & thuyết trình', color: POLL_COLORS[3] },
      ],
    }),
  },
  {
    type: 'MATRIX_2X2',
    label: 'Ma trận 2 trục (2x2)',
    shortLabel: 'Ma trận 2x2',
    badge: 'Học thuật 2D',
    desc: 'Sinh viên chấm điểm trên mặt phẳng 2 tiêu chí (Rủi ro vs. Lợi nhuận...)',
    icon: Crosshair,
    accent: 'from-fuchsia-500 to-purple-600',
    factory: () => ({
      id: `pq_${Date.now().toString(36)}`,
      type: 'MATRIX_2X2',
      title: 'Đánh giá dự án đầu tư A theo Tác động & Tính khả thi',
      description: 'Chạm lên ô ma trận để định vị quan điểm của bạn',
      xAxisLabel: 'Tính khả thi',
      yAxisLabel: 'Tác động kinh tế',
      xMinLabel: 'Khó khả thi',
      xMaxLabel: 'Rất khả thi',
      yMinLabel: 'Tác động thấp',
      yMaxLabel: 'Tác động lớn',
      quadrantLabels: ['Cần cân nhắc', 'Ưu tiên triển khai', 'Bỏ qua', 'Làm nhanh'],
    }),
  },
];

function buildSampleVotesForQuestion(q: PollQuestion): LocalPollVoteRecord[] {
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
    const sampleWords = [
      ['Cung cầu', 'Cân bằng', 'Giá cả'],
      ['Cung cầu', 'Co giãn'],
      ['Lạm phát', 'Cân bằng', 'Thị trường'],
      ['Co giãn', 'Cung cầu', 'Chi phí biên'],
      ['Thị trường', 'Cân bằng'],
      ['Độc quyền', 'Co giãn'],
    ];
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
    const texts = [
      'Cách phân biệt độ co giãn điểm và độ co giãn khoảng khi làm trắc nghiệm nhanh.',
      'Phần thặng dư tiêu dùng và phần mất không (DWL) khi đánh thuế.',
      'Ví dụ về doanh thu biên và chi phí biên của doanh nghiệp cạnh tranh hoàn hảo rất dễ hiểu ạ!',
    ];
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

  const [sessionTitle, setSessionTitle] = useState('Khảo sát nhanh trên lớp');
  const [themeId, setThemeId] = useState<PollThemeId>(DEFAULT_POLL_THEME_ID);
  const [questions, setQuestions] = useState<PollQuestion[]>(() => [
    QUESTION_TEMPLATES[0].factory(),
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
    const nextQ = tpl.factory();
    setQuestions((prev) =>
      prev.map((q, idx) => (idx === activeIdx ? { ...nextQ, id: q.id } : q)),
    );
  };

  const addSlideWithTemplate = (type: PollQuestionType) => {
    const tpl = QUESTION_TEMPLATES.find((t) => t.type === type) ?? QUESTION_TEMPLATES[0];
    const nextQ = tpl.factory();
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
      title: `${source.title} (bản sao)`,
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
      setError('Ảnh minh họa nên nhỏ hơn 180 KB để đồng bộ nhanh trên lớp.');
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
    return [...buildSampleVotesForQuestion(currentQ), ...userVotes];
  }, [currentQ, previewVotes, useSamplePreview]);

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
        setError(`Câu hỏi #${i + 1} chưa có nội dung.`);
        setActiveIdx(i);
        return;
      }
      if (q.type === 'MULTIPLE_CHOICE' || q.type === 'RANKING') {
        const validOpts = (q.options ?? []).filter((o) => o.text.trim());
        if (validOpts.length < 2) {
          setError(`Câu hỏi #${i + 1} cần ít nhất 2 lựa chọn không rỗng.`);
          setActiveIdx(i);
          return;
        }
      }
      if (q.type === 'SCALES') {
        const validStmts = (q.scaleStatements ?? []).filter((s) => s.text.trim());
        if (validStmts.length < 1) {
          setError(`Câu hỏi thang đo #${i + 1} cần ít nhất 1 phát biểu.`);
          setActiveIdx(i);
          return;
        }
      }
    }

    setCreating(true);
    const res = await createQuickPoll({
      title: sessionTitle.trim() || questions[0]?.title || 'Khảo sát nhanh trên lớp',
      themeId,
      questions,
      allowMultipleVotes,
      hideResults,
    });
    setCreating(false);

    if (!res.ok || !res.sessionId) {
      setError(res.error ?? 'Không thể tạo phòng khảo sát.');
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
            <Sparkles className="w-3 h-3" /> Studio 2.0 • 6 Chủ đề Sân khấu • 6 Loại Biểu đồ
          </div>
          <h2 className="text-lg sm:text-xl font-black text-ink-900 flex items-center gap-2">
            Quick Poll Studio (Kiểu Mentimeter Pro)
            <InfoHint
              title="Khảo sát trực tiếp & Đám mây từ trên lớp"
              text={
                '• Tạo nhanh slide Trắc nghiệm, Đám mây từ (Word Cloud), Thang điểm, Xếp hạng hoặc Câu hỏi mở.\n• Bấm "Tạo phòng & Chiếu Live" để lấy mã PIN + QR cho sinh viên quét bằng điện thoại tại /vote và xem biểu đồ nhảy theo thời gian thực.'
              }
            />
          </h2>
          <p className="text-xs text-ink-500 mt-0.5">
            Thiết kế slide khảo sát trên nền sân khấu 2K, trình chiếu cho sinh viên quét QR tại{' '}
            <code className="px-1.5 py-0.5 rounded bg-slate-100 text-cyan-800 font-mono">/vote</code>.
          </p>
        </div>
        <div className="flex flex-wrap items-center gap-2">
          <a
            href="/vote"
            target="_blank"
            rel="noopener noreferrer"
            className="text-xs font-bold px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 inline-flex items-center gap-1.5"
          >
            Trang bình chọn SV (/vote) <ExternalLink className="w-3.5 h-3.5" />
          </a>
          {isAdminEmbedded && (
            <a
              href="/poll"
              target="_blank"
              rel="noopener noreferrer"
              className="text-xs font-bold px-3.5 py-2 rounded-xl border border-cyan-200 bg-cyan-50 hover:bg-cyan-100 text-cyan-800 inline-flex items-center gap-1.5"
            >
              Mở Studio độc lập (/poll) <ExternalLink className="w-3.5 h-3.5" />
            </a>
          )}
          <button
            type="button"
            disabled={creating}
            onClick={() => void handleCreateAndLaunch()}
            className="text-xs font-extrabold px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-indigo-600 hover:from-cyan-700 hover:to-indigo-700 disabled:opacity-60 text-white inline-flex items-center gap-1.5 shadow-sm transition active:scale-[0.98]"
          >
            <Presentation className="w-4 h-4" />
            {creating ? 'Đang tạo...' : 'Tạo phòng & Chiếu Live'}
          </button>
        </div>
      </div>

      {/* 3-Pane Slide Studio */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        {/* PANE 1 (LEFT): Slide Thumbnails & Session Title */}
        <div className="lg:col-span-3 rounded-2xl border border-slate-200 bg-slate-50/80 p-3.5 space-y-3">
          <div>
            <label className="block text-[11px] font-bold uppercase tracking-wider text-ink-500 mb-1">
              Tên phiên khảo sát
            </label>
            <input
              type="text"
              value={sessionTitle}
              onChange={(e) => setSessionTitle(e.target.value)}
              placeholder="Ví dụ: Kinh tế Vi mô - Buổi 4"
              className="w-full h-9 px-3 rounded-xl border border-slate-300 bg-white text-xs font-bold text-ink-900 focus:outline-none focus:ring-2 focus:ring-cyan-500"
            />
          </div>

          <div className="flex items-center justify-between pt-1">
            <span className="text-xs font-extrabold text-ink-800 flex items-center gap-1.5">
              <Layers className="w-3.5 h-3.5 text-cyan-600" />
              Slides ({questions.length})
            </span>
            <button
              type="button"
              onClick={() => addSlideWithTemplate(currentQ.type)}
              className="text-xs font-bold px-2.5 py-1 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white inline-flex items-center gap-1"
            >
              <Plus className="w-3.5 h-3.5" /> Thêm slide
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
                          Slide {idx + 1} • {tpl?.shortLabel}
                        </div>
                        <div className="text-xs font-bold text-ink-900 truncate">
                          {q.title || 'Chưa có tiêu đề'}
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
                        title="Nhân bản slide"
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
                          title="Xóa slide"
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
              Đổi loại câu hỏi cho Slide #{activeIdx + 1}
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
                    <span className="text-[11px] leading-tight truncate">{tpl.shortLabel}</span>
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
                <Smartphone className="w-3 h-3" /> Chia đôi
              </button>
              <button
                type="button"
                onClick={() => setPreviewMode('STAGE')}
                className={`px-2.5 py-1 rounded-lg text-[11px] font-bold flex items-center gap-1 ${
                  previewMode === 'STAGE' ? 'bg-slate-900 text-white' : 'text-ink-600'
                }`}
              >
                <Monitor className="w-3 h-3" /> Sân khấu 16:9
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
                {useSamplePreview ? 'Số liệu mẫu' : 'Vote thử'}
              </button>
              <button
                type="button"
                onClick={() => setPreviewVotes({})}
                className="px-2 py-1 rounded-lg text-[11px] font-bold border border-slate-200 bg-white text-ink-600 hover:bg-slate-50"
              >
                Reset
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
                      {activeTheme.name} • PIN 888888
                    </div>
                    <h4 className={`text-sm font-black leading-snug mt-0.5 ${activeTheme.textPrimaryClass}`}>
                      {currentQ.title || 'Tiêu đề câu hỏi'}
                    </h4>
                  </div>
                  <span className={`px-2 py-0.5 rounded-full text-[10px] font-mono font-bold border shrink-0 ${activeTheme.pillClass}`}>
                    {previewVoteList.length} phiếu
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
                    Bấm thử trên điện thoại Sinh viên để thấy biểu đồ nhảy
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
                Chủ đề Sân khấu (Gemini 2K)
              </span>
              <span className="text-[11px] font-semibold text-ink-500">{activeTheme.name}</span>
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
                    <div className="text-[10px] font-bold text-ink-800 truncate">{t.name}</div>
                  </button>
                );
              })}
            </div>
          </div>

          <div className="border-t border-slate-100 pt-3 space-y-3">
            <div>
              <label className="block text-xs font-bold text-ink-700 mb-1">
                Nội dung câu hỏi #{activeIdx + 1}
              </label>
              <input
                type="text"
                value={currentQ.title}
                onChange={(e) => updateCurrentQuestion({ title: e.target.value })}
                placeholder="Nhập câu hỏi..."
                className="w-full h-10 px-3 rounded-xl border border-slate-300 text-xs font-bold text-ink-900 focus:outline-none focus:ring-2 focus:ring-cyan-500"
              />
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
              <div>
                <label className="block text-[11px] font-semibold text-ink-600 mb-1">
                  Ghi chú phụ
                </label>
                <input
                  type="text"
                  value={currentQ.description ?? ''}
                  onChange={(e) => updateCurrentQuestion({ description: e.target.value })}
                  placeholder="Hướng dẫn ngắn..."
                  className="w-full h-9 px-2.5 rounded-xl border border-slate-200 text-xs text-ink-800"
                />
              </div>
              <div>
                <label className="block text-[11px] font-semibold text-ink-600 mb-1">
                  Ảnh minh họa (tùy chọn)
                </label>
                <div className="flex items-center gap-1.5">
                  <label className="flex-1 h-9 px-2.5 rounded-xl border border-dashed border-slate-300 hover:border-cyan-500 bg-slate-50 text-[11px] font-bold text-ink-700 flex items-center justify-center gap-1 cursor-pointer truncate">
                    <ImagePlus className="w-3.5 h-3.5 text-cyan-600 shrink-0" />
                    {currentQ.imageUrl ? 'Đổi ảnh' : 'Tải ảnh'}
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
                      Xóa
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
                    Lựa chọn ({(currentQ.options ?? []).length}/12)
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
                              text: `Phương án ${nextIdx + 1}`,
                              color: POLL_COLORS[nextIdx % POLL_COLORS.length],
                            },
                          ],
                        });
                      }}
                      className="text-xs font-bold text-cyan-700 hover:underline inline-flex items-center gap-1"
                    >
                      <Plus className="w-3.5 h-3.5" /> Thêm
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
                          ['BAR', 'Cột đứng'],
                          ['HORIZONTAL_BAR', 'Thanh ngang'],
                          ['DONUT', 'Donut %'],
                          ['DOTS', 'Chấm tròn'],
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
                      Cho phép chọn nhiều đáp án
                    </label>
                  </div>
                )}
              </div>
            )}

            {currentQ.type === 'WORD_CLOUD' && (
              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  Số từ khóa tối đa mỗi sinh viên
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
                      {n} từ khóa / người
                    </option>
                  ))}
                </select>
              </div>
            )}

            {currentQ.type === 'OPEN_ENDED' && (
              <div className="flex items-center justify-between gap-2">
                <span className="text-xs font-bold text-ink-700">Bố cục thẻ:</span>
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
                    Lưới thẻ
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
                    Dòng chảy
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
                    placeholder="Nhãn thấp"
                    className="h-8 px-2 rounded-lg border border-slate-300 text-[11px]"
                  />
                  <input
                    type="text"
                    value={currentQ.scaleMaxLabel ?? ''}
                    onChange={(e) => updateCurrentQuestion({ scaleMaxLabel: e.target.value })}
                    placeholder="Nhãn cao"
                    className="h-8 px-2 rounded-lg border border-slate-300 text-[11px]"
                  />
                </div>
                <div className="flex items-center justify-between">
                  <span className="text-xs font-bold text-ink-700">Phát biểu</span>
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
                              text: `Phát biểu #${list.length + 1}`,
                            },
                          ],
                        });
                      }}
                      className="text-xs font-bold text-cyan-700 hover:underline inline-flex items-center gap-1"
                    >
                      <Plus className="w-3.5 h-3.5" /> Thêm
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
                      Tên trục ngang (X)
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
                      Tên trục dọc (Y)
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
                    placeholder="X Thấp (Trái)"
                    className="h-8 px-2 rounded-lg border border-slate-200 text-[11px]"
                  />
                  <input
                    type="text"
                    value={currentQ.xMaxLabel ?? ''}
                    onChange={(e) => updateCurrentQuestion({ xMaxLabel: e.target.value })}
                    placeholder="X Cao (Phải)"
                    className="h-8 px-2 rounded-lg border border-slate-200 text-[11px]"
                  />
                  <input
                    type="text"
                    value={currentQ.yMinLabel ?? ''}
                    onChange={(e) => updateCurrentQuestion({ yMinLabel: e.target.value })}
                    placeholder="Y Thấp (Dưới)"
                    className="h-8 px-2 rounded-lg border border-slate-200 text-[11px]"
                  />
                  <input
                    type="text"
                    value={currentQ.yMaxLabel ?? ''}
                    onChange={(e) => updateCurrentQuestion({ yMaxLabel: e.target.value })}
                    placeholder="Y Cao (Trên)"
                    className="h-8 px-2 rounded-lg border border-slate-200 text-[11px]"
                  />
                </div>
                <div className="grid grid-cols-2 gap-1.5 pt-1">
                  {[0, 1, 2, 3].map((qi) => {
                    const labels = currentQ.quadrantLabels ?? [
                      'Góc trên trái',
                      'Góc trên phải',
                      'Góc dưới trái',
                      'Góc dưới phải',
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
                        placeholder={`Ô #${qi + 1}`}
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
              Cho phép 1 thiết bị gửi nhiều lần
            </label>
            <label className="flex items-center gap-2 font-semibold text-ink-700 cursor-pointer">
              <input
                type="checkbox"
                checked={hideResults}
                onChange={(e) => setHideResults(e.target.checked)}
                className="rounded border-slate-300 text-cyan-600"
              />
              Ẩn kết quả cho tới khi bấm Công bố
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
            {creating ? 'Đang khởi tạo...' : 'Tạo phòng & Chiếu Live ngay'}
          </button>
        </div>
      </div>

      {/* Created Poll Rooms List */}
      <div className="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 space-y-3">
        <div className="flex items-center justify-between gap-2">
          <h3 className="text-sm font-extrabold text-ink-900">
            Danh sách phòng Quick Poll của bạn ({myPolls.length})
          </h3>
          <button
            type="button"
            onClick={() => void loadPolls()}
            disabled={loadingList}
            className="text-xs font-bold px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-ink-700 inline-flex items-center gap-1.5"
          >
            <RefreshCw className={`w-3.5 h-3.5 ${loadingList ? 'animate-spin' : ''}`} />
            Làm mới
          </button>
        </div>

        {myPolls.length === 0 ? (
          <p className="text-xs text-ink-500 py-4 text-center">
            Chưa có phòng khảo sát nào trên thiết bị/tài khoản này. Hãy bấm &ldquo;Tạo phòng &amp; Chiếu Live ngay&rdquo; ở trên!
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
                      {p.status === 'ACTIVE' ? 'Đang mở' : 'Đã kết thúc'}
                    </span>
                  </div>
                  <p className="text-[11px] text-ink-500">
                    {p.totalQuestions} câu hỏi • {p.voterCount} người đã tham gia
                    {p.isAnonymous && ' • Phòng công khai (tự dọn sau 7 ngày)'}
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
                        <Check className="w-3.5 h-3.5 text-emerald-600" /> Đã chép link SV
                      </>
                    ) : (
                      <>
                        <Copy className="w-3.5 h-3.5" /> Link SV
                      </>
                    )}
                  </button>
                  <button
                    type="button"
                    onClick={() => navigate(`/poll/host/${p.id}`)}
                    className="text-xs font-bold px-3.5 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white inline-flex items-center gap-1.5 shadow-2xs"
                  >
                    <Presentation className="w-3.5 h-3.5" /> Mở màn hình Chiếu
                  </button>
                  <button
                    type="button"
                    onClick={() => void handleDeletePoll(p.id)}
                    className="p-1.5 rounded-xl border border-slate-200 text-ink-400 hover:text-rose-600 hover:border-rose-200"
                    title="Xóa phòng"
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
