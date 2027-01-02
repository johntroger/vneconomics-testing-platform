import React, { useEffect, useMemo, useState } from 'react';
import {
  CheckCircle2,
  Clock,
  Film,
  Flame,
  Plus,
  Save,
  ShieldCheck,
  Sparkles,
  Trash2,
} from 'lucide-react';
import { useTranslation } from '../../i18n';
import {
  fetchInstructorLmsClassDetail,
  fetchInstructorLmsClasses,
  instructorSaveItem,
} from '../../services/lmsApi';
import type { LmsClassSummary, LmsItem, LmsPracticeQuestion } from '../../types/lms';
import type { Question } from '../../types/exam';
import type { VideoCheckpoint, VideoCheckpointKind } from '../../types/academyPro';

interface Props {
  questions: Question[];
}

function formatSec(sec: number): string {
  const s = Math.max(0, Math.floor(sec));
  const m = Math.floor(s / 60);
  const r = s % 60;
  return `${String(m).padStart(2, '0')}:${String(r).padStart(2, '0')}`;
}

export const InteractiveVideoStudioPanel: React.FC<Props> = ({ questions }) => {
  const { tx } = useTranslation();
  const [classes, setClasses] = useState<LmsClassSummary[]>([]);
  const [selectedClassId, setSelectedClassId] = useState('');
  const [videoItems, setVideoItems] = useState<LmsItem[]>([]);
  const [selectedItemId, setSelectedItemId] = useState('');
  const [checkpoints, setCheckpoints] = useState<VideoCheckpoint[]>([]);
  const [preventSkipping, setPreventSkipping] = useState(true);
  const [pauseOnTabSwitch, setPauseOnTabSwitch] = useState(true);
  const [saving, setSaving] = useState(false);
  const [statusMsg, setStatusMsg] = useState('');

  // New checkpoint draft
  const [draftTimeSec, setDraftTimeSec] = useState(90);
  const [draftKind, setDraftKind] = useState<VideoCheckpointKind>('QUESTION');
  const [draftQuestionId, setDraftQuestionId] = useState('');
  const [draftNoteText, setDraftNoteText] = useState('');
  const [draftRewatchFrom, setDraftRewatchFrom] = useState(45);

  const bankQuestions = useMemo(
    () =>
      questions.filter(
        (q) =>
          q.type === 'SINGLE_CHOICE' ||
          q.type === 'MULTI_CHOICE' ||
          q.type === 'TRUE_FALSE' ||
          q.type === 'FILL_IN_BLANK',
      ),
    [questions],
  );

  useEffect(() => {
    void fetchInstructorLmsClasses().then((res) => {
      const list = res.classes ?? [];
      setClasses(list);
      if (list.length > 0) {
        setSelectedClassId((prev) => prev || list[0].id);
      }
    });
  }, []);

  useEffect(() => {
    if (!selectedClassId) return;
    void fetchInstructorLmsClassDetail(selectedClassId).then((detail) => {
      if (!detail.ok) return;
      const vids = detail.data.items.filter((i: LmsItem) => i.itemType === 'VIDEO');
      setVideoItems(vids);
      if (vids.length > 0) {
        setSelectedItemId(vids[0].id);
      } else {
        setSelectedItemId('');
        setCheckpoints([]);
      }
    });
  }, [selectedClassId]);

  const activeItem = useMemo(
    () => videoItems.find((v) => v.id === selectedItemId) ?? null,
    [videoItems, selectedItemId],
  );

  useEffect(() => {
    if (!activeItem) {
      setCheckpoints([]);
      return;
    }
    setCheckpoints(
      [...(activeItem.config.videoCheckpoints ?? [])].sort(
        (a, b) => a.timestampSec - b.timestampSec,
      ),
    );
    setPreventSkipping(activeItem.config.preventSkipping !== false);
    setPauseOnTabSwitch(activeItem.config.pauseOnTabSwitch !== false);
  }, [activeItem]);

  const handleAddCheckpoint = () => {
    if (draftKind === 'QUESTION') {
      const q = bankQuestions.find((x) => x.id === draftQuestionId) ?? bankQuestions[0];
      if (!q) return;
      const mapped: LmsPracticeQuestion = {
        id: q.id,
        type: q.type as LmsPracticeQuestion['type'],
        chapterCategory: q.chapterCategory,
        difficulty: q.difficulty,
        content: q.content,
        options: q.options,
        correctOptionIds: q.correctOptionIds,
        trueFalseItems: q.trueFalseItems?.map((tf) => ({
          id: tf.id,
          statement: tf.statement,
          isTrue: Boolean(tf.answer),
        })),
        sampleAnswer: q.sampleAnswer ?? undefined,
        explanation: q.explanation ?? undefined,
      };
      const cp: VideoCheckpoint = {
        id: `vcp_${Date.now()}`,
        timestampSec: Math.max(5, draftTimeSec),
        kind: 'QUESTION',
        title: q.chapterCategory,
        rewatchFromSec: Math.max(0, Math.min(draftRewatchFrom, draftTimeSec - 5)),
        question: mapped,
      };
      setCheckpoints((prev) => [...prev, cp].sort((a, b) => a.timestampSec - b.timestampSec));
    } else {
      const note = draftNoteText.trim();
      if (!note) return;
      const cp: VideoCheckpoint = {
        id: `vcp_${Date.now()}`,
        timestampSec: Math.max(5, draftTimeSec),
        kind: draftKind,
        title:
          draftKind === 'CHAPTER'
            ? tx({ vi: 'Phân đoạn', en: 'Chapter', zh: '章节节点' })
            : tx({ vi: 'Lưu ý Giảng viên', en: 'Instructor Callout', zh: '教师重点提示' }),
        noteText: note,
      };
      setCheckpoints((prev) => [...prev, cp].sort((a, b) => a.timestampSec - b.timestampSec));
      setDraftNoteText('');
    }
    setStatusMsg('');
  };

  const handleSaveToLms = async () => {
    if (!activeItem) return;
    setSaving(true);
    setStatusMsg('');
    const res = await instructorSaveItem({
      ...activeItem,
      config: {
        ...activeItem.config,
        videoCheckpoints: checkpoints,
        preventSkipping,
        pauseOnTabSwitch,
      },
    });
    setSaving(false);
    if (res.ok) {
      setVideoItems((prev) => prev.map((it) => (it.id === res.item.id ? res.item : it)));
      setStatusMsg(
        tx({
          vi: 'Đã lưu cấu hình Video Tương tác vào bài giảng LMS.',
          en: 'Interactive Video checkpoints saved to the LMS lesson.',
          zh: '互动视频测验节点已保存至 LMS 课程。',
        }),
      );
    }
  };

  return (
    <div className="space-y-4">
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4">
        <div className="flex flex-wrap items-start justify-between gap-3">
          <div>
            <div className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-[11px] font-bold mb-1.5">
              <Film className="w-3.5 h-3.5" />
              <span>Edpuzzle Pro + Panopto Standard</span>
            </div>
            <h3 className="text-base font-extrabold text-ink-900">
              {tx({
                vi: '13.1 Video Bài giảng Tương tác & Bản đồ nhiệt Điểm khó hiểu',
                en: '13.1 Interactive Video Studio & Rewind Confusion Heatmap',
                zh: '13.1 互动教学视频工作室与回放难点热力图',
              })}
            </h3>
            <p className="text-xs text-ink-600 mt-0.5">
              {tx({
                vi: 'Chèn câu hỏi từ Ngân hàng Tab 2 vào mốc giây video YouTube, bật khóa tua nhanh (High-Water-Mark) và tự dừng khi sinh viên chuyển tab.',
                en: 'Embed Question Bank checkpoints on YouTube timelines, enforce High-Water-Mark skip prevention, and auto-pause on tab switches.',
                zh: '在 YouTube 教学视频时间轴嵌入题库测验节点，开启防快进锁定与切屏自动暂停。',
              })}
            </p>
          </div>
          <button
            type="button"
            disabled={!activeItem || saving}
            onClick={handleSaveToLms}
            className="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-50 text-white text-xs font-bold inline-flex items-center gap-1.5"
          >
            <Save className="w-3.5 h-3.5" />
            <span>
              {saving
                ? tx({ vi: 'Đang lưu...', en: 'Saving...', zh: '保存中...' })
                : tx({ vi: 'Lưu vào bài giảng LMS', en: 'Save to LMS Lesson', zh: '保存到 LMS 课程' })}
            </span>
          </button>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-3">
          <div>
            <label className="block text-[11px] font-bold text-ink-600 mb-1">
              {tx({ vi: 'Chọn Lớp LMS', en: 'Select LMS Class', zh: '选择 LMS 班级' })}
            </label>
            <select
              value={selectedClassId}
              onChange={(e) => setSelectedClassId(e.target.value)}
              className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-white"
            >
              {classes.map((c) => (
                <option key={c.id} value={c.id}>
                  {c.title} ({c.joinCode})
                </option>
              ))}
            </select>
          </div>
          <div>
            <label className="block text-[11px] font-bold text-ink-600 mb-1">
              {tx({ vi: 'Chọn Bài giảng Video (YouTube)', en: 'Select Video Lesson (YouTube)', zh: '选择视频课程 (YouTube)' })}
            </label>
            <select
              value={selectedItemId}
              onChange={(e) => setSelectedItemId(e.target.value)}
              className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-white"
            >
              {videoItems.length === 0 ? (
                <option value="">
                  {tx({
                    vi: 'Chưa có bài VIDEO nào trong lớp này (hãy tạo ở Tab 12)',
                    en: 'No VIDEO item in this class yet (add one in Tab 12)',
                    zh: '该班级暂无视频课程（请先在 Tab 12 添加）',
                  })}
                </option>
              ) : (
                videoItems.map((v) => (
                  <option key={v.id} value={v.id}>
                    {v.title} ({v.config.videoCheckpoints?.length ?? 0}{' '}
                    {tx({ vi: 'điểm neo', en: 'checkpoints', zh: '个节点' })})
                  </option>
                ))
              )}
            </select>
          </div>
        </div>

        <div className="flex flex-wrap items-center gap-4 pt-1">
          <label className="inline-flex items-center gap-2 text-xs font-semibold text-ink-700 cursor-pointer">
            <input
              type="checkbox"
              checked={preventSkipping}
              onChange={(e) => setPreventSkipping(e.target.checked)}
              className="rounded border-slate-300 text-brand-600"
            />
            <ShieldCheck className="w-3.5 h-3.5 text-emerald-600" />
            <span>
              {tx({
                vi: 'Khóa tua vượt đoạn chưa xem (High-Water-Mark)',
                en: 'Prevent fast-forwarding past watched segments',
                zh: '禁止快进跳过未观看片段 (High-Water-Mark)',
              })}
            </span>
          </label>
          <label className="inline-flex items-center gap-2 text-xs font-semibold text-ink-700 cursor-pointer">
            <input
              type="checkbox"
              checked={pauseOnTabSwitch}
              onChange={(e) => setPauseOnTabSwitch(e.target.checked)}
              className="rounded border-slate-300 text-brand-600"
            />
            <Flame className="w-3.5 h-3.5 text-amber-600" />
            <span>
              {tx({
                vi: 'Tự tạm dừng khi sinh viên chuyển sang tab khác',
                en: 'Auto-pause when student switches browser tabs',
                zh: '学生切换浏览器标签页时自动暂停视频',
              })}
            </span>
          </label>
        </div>

        {statusMsg && (
          <div className="px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-1.5">
            <CheckCircle2 className="w-4 h-4 shrink-0" />
            <span>{statusMsg}</span>
          </div>
        )}
      </div>

      {/* Checkpoint Authoring Form */}
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-3">
        <div className="text-xs font-extrabold text-ink-800 flex items-center gap-1.5">
          <Sparkles className="w-4 h-4 text-brand-600" />
          <span>
            {tx({
              vi: 'Thêm Điểm neo Tương tác trên Dòng thời gian',
              en: 'Add Interactive Timeline Checkpoint',
              zh: '添加时间轴互动节点',
            })}
          </span>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-4 gap-3">
          <div>
            <label className="block text-[11px] font-bold text-ink-600 mb-1">
              {tx({ vi: 'Mốc giây (giây)', en: 'Timestamp (sec)', zh: '触发时间 (秒)' })} ({formatSec(draftTimeSec)})
            </label>
            <input
              type="number"
              min={5}
              value={draftTimeSec}
              onChange={(e) => setDraftTimeSec(Number(e.target.value) || 0)}
              className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs font-semibold"
            />
          </div>
          <div>
            <label className="block text-[11px] font-bold text-ink-600 mb-1">
              {tx({ vi: 'Loại điểm neo', en: 'Checkpoint Type', zh: '节点类型' })}
            </label>
            <select
              value={draftKind}
              onChange={(e) => setDraftKind(e.target.value as VideoCheckpointKind)}
              className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-white"
            >
              <option value="QUESTION">
                {tx({ vi: 'Câu hỏi kiểm tra (Tab 2)', en: 'Quiz Checkpoint (Tab 2)', zh: '测验题目 (题库)' })}
              </option>
              <option value="CALLOUT">
                {tx({ vi: 'Ghi chú nhấn mạnh (Callout)', en: 'Instructor Callout Note', zh: '教师重点提示' })}
              </option>
              <option value="CHAPTER">
                {tx({ vi: 'Mốc phân đoạn (Chapter)', en: 'Chapter Marker', zh: '章节标记' })}
              </option>
            </select>
          </div>
          <div>
            <label className="block text-[11px] font-bold text-ink-600 mb-1">
              {tx({ vi: 'Tua lại từ giây (khi sai)', en: 'Rewatch From (sec)', zh: '答错回看起点 (秒)' })} ({formatSec(draftRewatchFrom)})
            </label>
            <input
              type="number"
              min={0}
              value={draftRewatchFrom}
              onChange={(e) => setDraftRewatchFrom(Number(e.target.value) || 0)}
              disabled={draftKind !== 'QUESTION'}
              className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs font-semibold disabled:bg-slate-50"
            />
          </div>
          <div className="flex items-end">
            <button
              type="button"
              onClick={handleAddCheckpoint}
              className="w-full h-9 px-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5"
            >
              <Plus className="w-3.5 h-3.5" />
              <span>{tx({ vi: 'Chèn điểm neo', en: 'Insert Marker', zh: '插入节点' })}</span>
            </button>
          </div>
        </div>

        {draftKind === 'QUESTION' ? (
          <div>
            <label className="block text-[11px] font-bold text-ink-600 mb-1">
              {tx({
                vi: 'Chọn câu hỏi từ Ngân hàng (Tab 2)',
                en: 'Pick Question from Bank (Tab 2)',
                zh: '从题库选择题目 (Tab 2)',
              })}
            </label>
            <select
              value={draftQuestionId || bankQuestions[0]?.id || ''}
              onChange={(e) => setDraftQuestionId(e.target.value)}
              className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs bg-white"
            >
              {bankQuestions.slice(0, 120).map((q) => (
                <option key={q.id} value={q.id}>
                  [{q.chapterCategory}] {q.content.slice(0, 95)}
                </option>
              ))}
            </select>
          </div>
        ) : (
          <div>
            <label className="block text-[11px] font-bold text-ink-600 mb-1">
              {tx({ vi: 'Nội dung ghi chú / tiêu đề phân đoạn', en: 'Callout / Chapter Text', zh: '提示或章节内容' })}
            </label>
            <input
              type="text"
              value={draftNoteText}
              onChange={(e) => setDraftNoteText(e.target.value)}
              placeholder={tx({
                vi: 'VD: Lưu ý công thức hệ số co giãn điểm giữa hay bị nhầm dấu...',
                en: 'e.g., Watch out for the sign in the midpoint elasticity formula...',
                zh: '例如：注意中点弹性公式的正负号变化...',
              })}
              className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs"
            />
          </div>
        )}

        {/* Checkpoint Timeline List */}
        <div className="pt-2 space-y-2">
          {checkpoints.length === 0 ? (
            <p className="text-xs text-ink-500 italic">
              {tx({
                vi: 'Chưa có điểm neo nào. Video sẽ phát bình thường cho tới khi thầy/cô thêm câu hỏi hoặc ghi chú.',
                en: 'No checkpoints yet. Video plays normally until you add quiz or callout markers.',
                zh: '暂无互动节点。添加测验题或重点提示后，视频将在对应秒数自动暂停互动。',
              })}
            </p>
          ) : (
            checkpoints.map((cp) => (
              <div
                key={cp.id}
                className="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200"
              >
                <div className="flex items-center gap-2.5 min-w-0">
                  <span className="px-2 py-1 rounded-lg bg-indigo-600 text-white text-[11px] font-mono font-bold inline-flex items-center gap-1 shrink-0">
                    <Clock className="w-3 h-3" />
                    {formatSec(cp.timestampSec)}
                  </span>
                  <div className="min-w-0">
                    <div className="text-xs font-bold text-ink-900 truncate">
                      {cp.kind === 'QUESTION'
                        ? cp.question?.content || cp.title
                        : cp.noteText || cp.title}
                    </div>
                    <div className="text-[11px] text-ink-500">
                      {cp.kind}
                      {cp.rewatchFromSec !== undefined && cp.kind === 'QUESTION'
                        ? ` · ${tx({ vi: 'Tua lại từ', en: 'Rewatch from', zh: '回看起点' })} ${formatSec(cp.rewatchFromSec)}`
                        : ''}
                    </div>
                  </div>
                </div>
                <button
                  type="button"
                  onClick={() => setCheckpoints((prev) => prev.filter((x) => x.id !== cp.id))}
                  className="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 shrink-0"
                  aria-label="Delete checkpoint"
                >
                  <Trash2 className="w-3.5 h-3.5" />
                </button>
              </div>
            ))
          )}
        </div>
      </div>
    </div>
  );
};
