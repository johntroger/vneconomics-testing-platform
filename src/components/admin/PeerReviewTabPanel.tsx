import React, { useCallback, useEffect, useMemo, useState } from 'react';
import QRCode from 'qrcode';
import {
  CheckCircle2,
  Copy,
  MessageSquare,
  Plus,
  Presentation,
  QrCode,
  RefreshCw,
  Save,
  Send,
  Trash2,
  Users,
} from 'lucide-react';
import { apiRequestDetailed } from '../../services/apiClient';
import { fetchAttendanceClasses } from '../../services/attendanceApi';
import type { AttendanceClass } from '../../types/attendance';
import {
  computeGroupScoreBreakdown,
  computeIndividualPeerScores,
  RUBRIC_4_PRESENTATION,
  type PeerContributionRecord,
  type PeerCriterion,
  type PeerGroup,
  type PeerVoteRecord,
} from '../../utils/peerReviewEngine';
import { InfoHint } from '../common/InfoHint';
import { ModalTourButton } from '../common/ModalTourButton';
import {
  MODAL_TOUR_IDS,
  PEER_CREATE_MODAL_STEPS,
} from '../../data/modalGuidedTours';

interface PeerSessionItem {
  id: string;
  classId: string;
  title: string;
  roomPin: string;
  rubric: PeerCriterion[];
  groups: PeerGroup[];
  teacherWeight: number;
  outlierTrim: boolean;
  activeGroupId: string;
  status: 'OPEN' | 'CLOSED';
  votes: PeerVoteRecord[];
  contributions: PeerContributionRecord[];
}

const DEFAULT_RUBRIC: PeerCriterion[] = RUBRIC_4_PRESENTATION;

export const PeerReviewTabPanel: React.FC = () => {
  const [sessions, setSessions] = useState<PeerSessionItem[]>([]);
  const [classes, setClasses] = useState<AttendanceClass[]>([]);
  const [selectedId, setSelectedId] = useState<string>('');
  const [loading, setLoading] = useState(false);
  const [saving, setSaving] = useState(false);
  const [pushing, setPushing] = useState(false);
  const [message, setMessage] = useState('');
  const [qrDataUrl, setQrDataUrl] = useState('');
  const [copiedPin, setCopiedPin] = useState(false);

  // Draft state for selected session
  const [draft, setDraft] = useState<PeerSessionItem | null>(null);
  const [newGroupName, setNewGroupName] = useState('');
  const [newGroupTopic, setNewGroupTopic] = useState('');
  const [newGroupMembersRaw, setNewGroupMembersRaw] = useState('');
  const [createModalOpen, setCreateModalOpen] = useState(false);
  const [createTitle, setCreateTitle] = useState('');
  const [createClassId, setCreateClassId] = useState('');
  const [createGroupName, setCreateGroupName] = useState('Nhóm 1');
  const [createGroupTopic, setCreateGroupTopic] = useState('Chủ đề 1');
  const [editingRubric, setEditingRubric] = useState(false);

  const loadAll = useCallback(async () => {
    setLoading(true);
    const [sessRes, attRes] = await Promise.all([
      apiRequestDetailed<{ ok: boolean; sessions: PeerSessionItem[] }>(
        '/api/peer_review.php?action=list_sessions',
      ),
      fetchAttendanceClasses(),
    ]);
    if (attRes.ok && attRes.classes) {
      setClasses(attRes.classes);
    }
    if (sessRes.ok && sessRes.data?.sessions) {
      const list = sessRes.data.sessions;
      setSessions(list);
      setSelectedId((prev) => {
        if (prev && list.some((s: PeerSessionItem) => s.id === prev)) return prev;
        return list[0]?.id ?? '';
      });
    }
    setLoading(false);
  }, []);

  useEffect(() => {
    void loadAll();
  }, [loadAll]);

  const activeSession = useMemo(
    () => sessions.find((s) => s.id === selectedId) ?? null,
    [selectedId, sessions],
  );

  useEffect(() => {
    if (activeSession) {
      setDraft(structuredClone(activeSession));
    } else {
      setDraft(null);
    }
  }, [activeSession]);

  const peerUrl = useMemo(() => {
    if (!draft?.roomPin) return '';
    return `${window.location.origin}/peer?pin=${encodeURIComponent(draft.roomPin)}`;
  }, [draft?.roomPin]);

  useEffect(() => {
    if (!peerUrl) {
      setQrDataUrl('');
      return;
    }
    void QRCode.toDataURL(peerUrl, { width: 200, margin: 1 })
      .then((url) => setQrDataUrl(url))
      .catch(() => setQrDataUrl(''));
  }, [peerUrl]);

  const openCreateModal = () => {
    setCreateTitle(`Thuyết trình nhóm (${new Date().toLocaleDateString('vi-VN')})`);
    setCreateClassId((prev) => prev || classes[0]?.id || '');
    setCreateGroupName('Nhóm 1');
    setCreateGroupTopic('Chủ đề 1');
    setCreateModalOpen(true);
  };

  const handleCreateSession = async (e?: React.FormEvent) => {
    e?.preventDefault();
    const finalTitle =
      createTitle.trim() || `Buổi Thuyết Trình Nhóm (${new Date().toLocaleDateString('vi-VN')})`;
    const chosenClass = classes.find((c) => c.id === createClassId);
    setSaving(true);
    setMessage('');
    const payload = {
      title: finalTitle,
      classId: createClassId,
      rubric: DEFAULT_RUBRIC,
      groups: [
        {
          id: `grp_${Date.now().toString(36)}`,
          name: createGroupName.trim() || 'Nhóm 1',
          topic: createGroupTopic.trim() || 'Chủ đề 1',
          members: [],
          teacherScores: {},
        },
      ],
      teacherWeight: 70,
      outlierTrim: true,
      activeGroupId: '',
      status: 'OPEN',
    };
    const res = await apiRequestDetailed<{ ok: boolean; id?: string }>(
      '/api/peer_review.php?action=save_session',
      { method: 'POST', body: JSON.stringify(payload) },
    );
    setSaving(false);
    if (res.ok && res.data?.id) {
      setCreateModalOpen(false);
      setSelectedId(res.data.id);
      await loadAll();
      setMessage(
        `Đã tạo phiên "${finalTitle}"${chosenClass ? ` — Môn/Lớp: ${chosenClass.classCode} (${chosenClass.title})` : ''}!`,
      );
    } else {
      setMessage(res.error ?? 'Không thể tạo phiên.');
    }
  };

  const handleSaveDraft = async (override?: PeerSessionItem) => {
    const target = override ?? draft;
    if (!target) return;
    setSaving(true);
    setMessage('');
    const res = await apiRequestDetailed<{ ok: boolean }>(
      '/api/peer_review.php?action=save_session',
      { method: 'POST', body: JSON.stringify(target) },
    );
    setSaving(false);
    if (res.ok) {
      await loadAll();
      setMessage('Đã lưu cấu hình & điểm giảng viên!');
    } else {
      setMessage(res.error ?? 'Lỗi khi lưu phiên.');
    }
  };

  const handleDeleteSession = async () => {
    if (!draft || !window.confirm(`Xóa phiên "${draft.title}"?`)) return;
    const res = await apiRequestDetailed<{ ok: boolean }>(
      '/api/peer_review.php?action=delete_session',
      { method: 'POST', body: JSON.stringify({ id: draft.id }) },
    );
    if (res.ok) {
      setSelectedId('');
      await loadAll();
    }
  };

  const handleAddGroup = () => {
    if (!draft || !newGroupName.trim()) return;
    const members = newGroupMembersRaw
      .split(/\r?\n/)
      .map((line) => line.trim())
      .filter(Boolean)
      .map((line) => {
        const parts = line.split(/[,\t|;-]+/).map((p) => p.trim());
        return {
          studentCode: (parts[0] ?? '').toUpperCase(),
          studentName: parts.slice(1).join(' ') || parts[0] || '',
        };
      })
      .filter((m) => m.studentCode !== '');

    const nextGroup: PeerGroup = {
      id: `grp_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 5)}`,
      name: newGroupName.trim(),
      topic: newGroupTopic.trim() || 'Chủ đề thuyết trình',
      members,
      teacherScores: {},
    };
    const nextDraft: PeerSessionItem = {
      ...draft,
      groups: [...draft.groups, nextGroup],
      activeGroupId: draft.activeGroupId || nextGroup.id,
    };
    setDraft(nextDraft);
    setNewGroupName('');
    setNewGroupTopic('');
    setNewGroupMembersRaw('');
  };

  const selectedGroup = useMemo(() => {
    if (!draft) return null;
    return (
      draft.groups.find((g) => g.id === draft.activeGroupId) ??
      draft.groups[0] ??
      null
    );
  }, [draft]);

  const selectedGroupSummary = useMemo(() => {
    if (!draft || !selectedGroup) return null;
    const votes = (activeSession?.votes ?? []).filter(
      (v) => v.groupId === selectedGroup.id,
    );
    return computeGroupScoreBreakdown(
      draft.rubric,
      selectedGroup.teacherScores ?? {},
      votes,
      draft.teacherWeight,
      draft.outlierTrim,
    );
  }, [activeSession?.votes, draft, selectedGroup]);

  const selectedGroupIndividuals = useMemo(() => {
    if (!selectedGroup || !selectedGroupSummary) return [];
    const contribs = (activeSession?.contributions ?? []).filter(
      (c) => c.groupId === selectedGroup.id,
    );
    return computeIndividualPeerScores(
      selectedGroupSummary.scale10Score,
      selectedGroup.members,
      contribs,
    );
  }, [activeSession?.contributions, selectedGroup, selectedGroupSummary]);

  const handlePushAllToClassPoints = async () => {
    if (!draft || !draft.classId) {
      setMessage('Vui lòng liên kết Lớp học phần trước khi đẩy điểm.');
      return;
    }
    const entries: Array<{ studentCode: string; studentName: string; points: number; reason: string }> = [];
    for (const grp of draft.groups) {
      const votes = (activeSession?.votes ?? []).filter((v) => v.groupId === grp.id);
      const contribs = (activeSession?.contributions ?? []).filter((c) => c.groupId === grp.id);
      const summary = computeGroupScoreBreakdown(
        draft.rubric,
        grp.teacherScores ?? {},
        votes,
        draft.teacherWeight,
        draft.outlierTrim,
      );
      const rows = computeIndividualPeerScores(summary.scale10Score, grp.members, contribs);
      for (const r of rows) {
        entries.push({
          studentCode: r.studentCode,
          studentName: r.studentName,
          points: r.finalScore10,
          reason: `Thuyết trình ${grp.name}: ${r.finalScore10}/10 (${r.avgContributionPct}% đóng góp)`,
        });
      }
    }
    if (entries.length === 0) {
      setMessage('Chưa có sinh viên nào trong danh sách nhóm để đẩy điểm.');
      return;
    }

    setPushing(true);
    setMessage('');
    const res = await apiRequestDetailed<{ ok: boolean; insertedCount?: number }>(
      '/api/peer_review.php?action=push_to_class_points',
      {
        method: 'POST',
        body: JSON.stringify({
          sessionId: draft.id,
          classId: draft.classId,
          sessionTitle: draft.title,
          entries,
        }),
      },
    );
    setPushing(false);
    if (res.ok) {
      setMessage(
        `Đã đẩy điểm thuyết trình cá nhân của ${res.data?.insertedCount ?? entries.length} sinh viên vào Sổ điểm lớp!`,
      );
    } else {
      setMessage(res.error ?? 'Lỗi khi đẩy điểm vào sổ.');
    }
  };

  return (
    <div className="space-y-5">
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 className="text-base sm:text-lg font-extrabold text-ink-900 flex items-center gap-2">
            <Presentation className="w-5 h-5 text-indigo-600" />
            Chấm Thuyết Trình Nhóm Live &amp; Đánh Giá Đồng Đẳng (Peer Review)
            <InfoHint
              title="Cách chấm Thuyết trình & Đánh giá đồng đẳng"
              text={
                '• Điểm nhóm kết hợp giữa Rubric Giảng viên và Trung vị điểm cả lớp chấm qua /peer (tùy chọn tự động loại bỏ 10% phiếu quá cao/quá thấp).\n• Điểm cá nhân tự động quy đổi theo % đóng góp ẩn danh nội bộ nhóm và có thể đẩy thẳng vào Sổ điểm lớp (Tab 9).'
              }
            />
          </h2>
          <p className="text-xs text-ink-600 mt-0.5">
            Rubric 4 (15/35/15/25/10%) + Trung vị cả lớp + % đóng góp nội bộ nhóm.{' '}
            <a
              href="/cham-thuyet-trinh"
              target="_blank"
              rel="noreferrer"
              className="font-bold text-indigo-600 hover:underline"
            >
              Mở URL riêng /cham-thuyet-trinh ↗
            </a>
          </p>
        </div>
        <div className="flex flex-wrap items-center gap-2">
          <button
            type="button"
            data-tour="peer-btn-refresh"
            onClick={() => void loadAll()}
            disabled={loading}
            className="h-9 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-ink-700 inline-flex items-center gap-1.5"
          >
            <RefreshCw className={`w-3.5 h-3.5 ${loading ? 'animate-spin' : ''}`} />
            Làm mới Live
          </button>
          <button
            type="button"
            data-tour="peer-btn-create"
            onClick={openCreateModal}
            disabled={saving}
            className="h-9 px-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold inline-flex items-center gap-1.5"
          >
            <Plus className="w-4 h-4" />
            Tạo phiên thuyết trình
          </button>
        </div>
      </div>

      {message && (
        <div className="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-900 flex items-center gap-2">
          <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0" />
          {message}
        </div>
      )}

      {sessions.length === 0 ? (
        <div className="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center text-xs text-ink-600">
          Chưa có phiên chấm thuyết trình nào. Bấm <strong>"Tạo phiên thuyết trình"</strong> để bắt đầu.
        </div>
      ) : (
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-4">
          {/* Left: Session Selector + QR Stage Card */}
          <div className="lg:col-span-4 space-y-4">
            <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-3 text-xs">
              <label className="block font-bold text-ink-800">Chọn phiên thuyết trình</label>
              <select
                data-tour="peer-select-session"
                value={selectedId}
                onChange={(e) => setSelectedId(e.target.value)}
                className="w-full h-9 px-2.5 rounded-xl border border-slate-300 bg-white font-semibold"
              >
                {sessions.map((s) => {
                  const cls = classes.find((c) => c.id === s.classId);
                  return (
                    <option key={s.id} value={s.id}>
                      {s.title}
                      {cls ? ` [${cls.classCode} — ${cls.title}]` : ''} (PIN: {s.roomPin})
                    </option>
                  );
                })}
              </select>

              {draft && (
                <>
                  <div>
                    <label className="block font-semibold text-ink-700 mb-1">Tên phiên</label>
                    <input
                      value={draft.title}
                      onChange={(e) => setDraft({ ...draft, title: e.target.value })}
                      className="w-full h-9 px-2.5 rounded-lg border border-slate-300"
                    />
                  </div>
                  <div>
                    <label className="block font-semibold text-ink-700 mb-1">
                      Liên kết Lớp (để đẩy điểm vào Sổ điểm)
                    </label>
                    <select
                      value={draft.classId}
                      onChange={(e) => setDraft({ ...draft, classId: e.target.value })}
                      className="w-full h-9 px-2 rounded-lg border border-slate-300 bg-white"
                    >
                      <option value="">— Chưa liên kết lớp —</option>
                      {classes.map((c) => (
                        <option key={c.id} value={c.id}>
                          {c.classCode} — {c.title}
                        </option>
                      ))}
                    </select>
                  </div>

                  <div className="grid grid-cols-2 gap-2">
                    <div>
                      <label className="flex items-center gap-1 font-semibold text-ink-700 mb-1">
                        <span>Trọng số GV ({draft.teacherWeight}%)</span>
                        <InfoHint
                          title="Tỷ trọng Điểm Giảng viên vs Cả lớp"
                          text={
                            '• Ví dụ 70%: Điểm nhóm = 70% điểm Rubric của Giảng viên + 30% trung vị điểm các bạn trong lớp chấm qua /peer.'
                          }
                        />
                      </label>
                      <input
                        type="range"
                        min={0}
                        max={100}
                        step={5}
                        value={draft.teacherWeight}
                        onChange={(e) =>
                          setDraft({ ...draft, teacherWeight: Number(e.target.value) })
                        }
                        className="w-full"
                      />
                    </div>
                    <div className="flex items-end">
                      <label className="flex items-center gap-1.5 font-semibold text-ink-700">
                        <input
                          type="checkbox"
                          checked={draft.outlierTrim}
                          onChange={(e) =>
                            setDraft({ ...draft, outlierTrim: e.target.checked })
                          }
                        />
                        <span>Loại ngoại lai</span>
                        <InfoHint
                          title="Tự động loại bỏ phiếu chấm lệch chuẩn"
                          text={
                            '• Khi bật, hệ thống bỏ qua 10% phiếu chấm cao nhất và 10% phiếu thấp nhất từ sinh viên (trimmed mean / trung vị) để tránh chấm cảm tính hoặc phá điểm.'
                          }
                        />
                      </label>
                    </div>
                  </div>

                  <div className="flex items-center gap-2 pt-1">
                    <button
                      type="button"
                      onClick={() => void handleSaveDraft()}
                      disabled={saving}
                      className="flex-1 h-9 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold inline-flex items-center justify-center gap-1.5"
                    >
                      <Save className="w-3.5 h-3.5" />
                      Lưu cấu hình
                    </button>
                    <button
                      type="button"
                      onClick={() => void handleDeleteSession()}
                      className="h-9 px-3 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold"
                      title="Xóa phiên"
                    >
                      <Trash2 className="w-3.5 h-3.5" />
                    </button>
                  </div>
                </>
              )}
            </div>

            {draft && (
              <div className="bg-slate-900 text-white rounded-2xl p-4 text-center space-y-2.5">
                <div className="text-[11px] font-bold uppercase tracking-wider text-indigo-300 flex items-center justify-center gap-1.5">
                  <QrCode className="w-4 h-4" /> Quét QR chấm điểm &amp; đặt câu hỏi (/peer)
                </div>
                {qrDataUrl && (
                  <img
                    src={qrDataUrl}
                    alt="QR Peer Review"
                    className="w-36 h-36 mx-auto rounded-xl bg-white p-1.5"
                  />
                )}
                <div className="text-2xl font-mono font-black tracking-[0.22em] text-amber-300">
                  {draft.roomPin}
                </div>
                <button
                  type="button"
                  onClick={() => {
                    void navigator.clipboard.writeText(peerUrl);
                    setCopiedPin(true);
                    window.setTimeout(() => setCopiedPin(false), 1800);
                  }}
                  className="h-8 px-3 rounded-lg bg-white/10 hover:bg-white/20 text-[11px] font-bold inline-flex items-center gap-1.5"
                >
                  <Copy className="w-3.5 h-3.5" />
                  {copiedPin ? 'Đã chép link /peer!' : 'Chép link cho lớp'}
                </button>
              </div>
            )}
          </div>

          {/* Right: Groups, Live Grading, Q&A & Individual Contribution */}
          {draft && (
            <div className="lg:col-span-8 space-y-4">
              {/* Group tabs & Add group */}
              <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-3 text-xs">
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <span className="font-bold text-ink-900 flex items-center gap-1.5">
                    <Users className="w-4 h-4 text-indigo-600" />
                    Danh sách Nhóm thuyết trình ({draft.groups.length})
                  </span>
                  <button
                    type="button"
                    onClick={() => void handlePushAllToClassPoints()}
                    disabled={pushing}
                    className="h-8 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold inline-flex items-center gap-1.5"
                  >
                    <Send className="w-3.5 h-3.5" />
                    {pushing ? 'Đang đẩy...' : 'Đẩy điểm cá nhân vào Sổ điểm lớp'}
                  </button>
                </div>

                <div className="flex flex-wrap gap-1.5">
                  {draft.groups.map((g) => {
                    const isActive = selectedGroup?.id === g.id;
                    return (
                      <button
                        key={g.id}
                        type="button"
                        onClick={() => {
                          const updated = { ...draft, activeGroupId: g.id };
                          setDraft(updated);
                          void handleSaveDraft(updated);
                        }}
                        className={`px-3 py-1.5 rounded-xl border font-bold transition ${
                          isActive
                            ? 'bg-indigo-600 text-white border-indigo-600'
                            : 'bg-slate-50 text-ink-700 border-slate-200 hover:bg-slate-100'
                        }`}
                      >
                        {g.name} ({g.members.length} SV)
                      </button>
                    );
                  })}
                </div>

                {/* Quick Add Group */}
                <details className="rounded-xl border border-slate-200 bg-slate-50 p-2.5">
                  <summary className="cursor-pointer font-bold text-indigo-700">
                    + Thêm Nhóm &amp; Thành viên (dán MSSV, Họ tên)
                  </summary>
                  <div className="mt-2.5 space-y-2">
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                      <input
                        value={newGroupName}
                        onChange={(e) => setNewGroupName(e.target.value)}
                        placeholder="Tên nhóm (VD: Nhóm 2)"
                        className="h-8 px-2.5 rounded-lg border border-slate-300 bg-white"
                      />
                      <input
                        value={newGroupTopic}
                        onChange={(e) => setNewGroupTopic(e.target.value)}
                        placeholder="Đề tài thuyết trình"
                        className="h-8 px-2.5 rounded-lg border border-slate-300 bg-white"
                      />
                    </div>
                    <textarea
                      rows={3}
                      value={newGroupMembersRaw}
                      onChange={(e) => setNewGroupMembersRaw(e.target.value)}
                      placeholder={'Mỗi dòng 1 thành viên: MSSV, Họ và Tên\nVD: 217340101, Nguyễn Văn An'}
                      className="w-full p-2.5 rounded-lg border border-slate-300 bg-white font-mono text-[11px]"
                    />
                    <button
                      type="button"
                      onClick={handleAddGroup}
                      className="h-8 px-3 rounded-lg bg-indigo-600 text-white font-bold"
                    >
                      Thêm nhóm vào danh sách
                    </button>
                  </div>
                </details>
              </div>

              {/* Active Group Rubric Grading + Live Class Median */}
              {selectedGroup && selectedGroupSummary && (
                <div data-tour="peer-rubric-card" className="bg-white rounded-2xl border border-slate-200 p-4 space-y-4 text-xs">
                  <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3">
                    <div className="flex-1 min-w-[240px] space-y-1.5">
                      <div className="flex flex-wrap items-center gap-2">
                        <input
                          type="text"
                          value={selectedGroup.name}
                          onChange={(e) => {
                            const val = e.target.value;
                            setDraft({
                              ...draft,
                              groups: draft.groups.map((g) =>
                                g.id === selectedGroup.id ? { ...g, name: val } : g,
                              ),
                            });
                          }}
                          placeholder="Tên nhóm (VD: Nhóm 1)"
                          aria-label="Tên nhóm"
                          className="h-8 px-2.5 rounded-lg border border-slate-300 bg-white text-sm font-extrabold text-ink-900 w-40 focus:border-indigo-500 focus:outline-none"
                        />
                        <span className="text-slate-400 font-bold">—</span>
                        <input
                          type="text"
                          value={selectedGroup.topic}
                          onChange={(e) => {
                            const val = e.target.value;
                            setDraft({
                              ...draft,
                              groups: draft.groups.map((g) =>
                                g.id === selectedGroup.id ? { ...g, topic: val } : g,
                              ),
                            });
                          }}
                          placeholder="Chủ đề thuyết trình"
                          aria-label="Chủ đề thuyết trình"
                          className="h-8 px-2.5 rounded-lg border border-slate-300 bg-white text-sm font-bold text-ink-800 flex-1 min-w-[180px] focus:border-indigo-500 focus:outline-none"
                        />
                      </div>
                      <p className="text-[11px] text-ink-500">
                        {selectedGroupSummary.voteCount} lượt sinh viên cả lớp đã chấm điểm • Sửa tên nhóm/chủ đề trực tiếp rồi bấm Lưu
                      </p>
                    </div>
                    <div className="flex items-center gap-2">
                      <div className="px-3 py-1.5 rounded-xl bg-indigo-50 border border-indigo-200 text-right">
                        <div className="text-[10px] font-semibold text-indigo-700">
                          Điểm Nhóm (Hệ 10)
                        </div>
                        <div className="text-lg font-mono font-black text-indigo-900">
                          {selectedGroupSummary.scale10Score.toFixed(2)}
                        </div>
                      </div>
                      <button
                        type="button"
                        onClick={() => setEditingRubric((v) => !v)}
                        className={`h-9 px-3 rounded-xl border font-bold text-xs ${
                          editingRubric
                            ? 'border-amber-400 bg-amber-50 text-amber-800'
                            : 'border-slate-300 bg-white hover:bg-slate-50 text-ink-700'
                        }`}
                        title="Tự chỉnh sửa, thêm/xóa tiêu chí và trọng số Rubric"
                      >
                        {editingRubric ? 'Đóng sửa Rubric' : 'Tùy chỉnh Rubric'}
                      </button>
                      <button
                        type="button"
                        onClick={() => {
                          if (!draft) return;
                          setDraft({ ...draft, rubric: RUBRIC_4_PRESENTATION });
                          setMessage('Đã áp dụng Rubric 4 (5 tiêu chí 15/35/15/25/10%). Bấm "Lưu điểm GV" để lưu phiên.');
                        }}
                        className="h-9 px-3 rounded-xl border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs"
                        title="Nạp nhanh mẫu Rubric 4 chuẩn (5 tiêu chí)"
                      >
                        Nạp mẫu Rubric 4
                      </button>
                      <button
                        type="button"
                        onClick={() => void handleSaveDraft()}
                        disabled={saving}
                        className="h-9 px-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold inline-flex items-center gap-1.5"
                      >
                        <Save className="w-3.5 h-3.5" />
                        Lưu điểm &amp; Rubric
                      </button>
                    </div>
                  </div>

                  {editingRubric && (
                    <div className="p-3.5 rounded-2xl bg-amber-50/60 border border-amber-200 space-y-3">
                      <div className="flex flex-wrap items-center justify-between gap-2">
                        <div>
                          <div className="font-extrabold text-amber-950">
                            Trình Chỉnh Sửa Rubric Tự Do
                          </div>
                          <div className="text-[11px] text-amber-800">
                            Tổng điểm tối đa hiện tại:{' '}
                            <strong className="font-mono">
                              {draft.rubric
                                .reduce((s, c) => s + (Number(c.maxPoints) || 0), 0)
                                .toFixed(2)}
                              đ
                            </strong>{' '}
                            • Sửa tên tiêu chí, trọng số (%) hoặc 4 mức Tốt/Khá/Trung bình/Kém rồi bấm{' '}
                            <strong>Lưu điểm &amp; Rubric</strong>.
                          </div>
                        </div>
                        <button
                          type="button"
                          onClick={() => {
                            const newCrit: PeerCriterion = {
                              id: `crit_${Date.now().toString(36)}`,
                              label: `Tiêu chí ${draft.rubric.length + 1}`,
                              weightPct: 20,
                              maxPoints: 2,
                              levels: [
                                { label: 'Tốt', percent: 100, description: 'Đạt xuất sắc yêu cầu tiêu chí.' },
                                { label: 'Khá', percent: 75, description: 'Đạt khá tốt, còn vài thiếu sót nhỏ.' },
                                { label: 'Trung bình', percent: 50, description: 'Đạt mức cơ bản.' },
                                { label: 'Kém', percent: 0, description: 'Chưa đạt yêu cầu.' },
                              ],
                            };
                            setDraft({ ...draft, rubric: [...draft.rubric, newCrit] });
                          }}
                          className="h-8 px-3 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold inline-flex items-center gap-1"
                        >
                          <Plus className="w-3.5 h-3.5" /> Thêm tiêu chí
                        </button>
                      </div>

                      <div className="space-y-2">
                        {draft.rubric.map((crit, cIdx) => (
                          <div
                            key={crit.id}
                            className="p-2.5 rounded-xl bg-white border border-amber-200/80 space-y-2"
                          >
                            <div className="flex flex-wrap items-center gap-2">
                              <span className="text-[11px] font-mono font-bold text-slate-400 w-5">
                                #{cIdx + 1}
                              </span>
                              <input
                                type="text"
                                value={crit.label}
                                onChange={(e) => {
                                  const val = e.target.value;
                                  setDraft({
                                    ...draft,
                                    rubric: draft.rubric.map((item) =>
                                      item.id === crit.id ? { ...item, label: val } : item,
                                    ),
                                  });
                                }}
                                placeholder="Tên tiêu chí"
                                className="h-8 px-2.5 rounded-lg border border-slate-300 font-bold text-ink-900 flex-1 min-w-[180px]"
                              />
                              <label className="flex items-center gap-1 text-[11px] text-ink-700 font-semibold">
                                Trọng số %:
                                <input
                                  type="number"
                                  min={1}
                                  max={100}
                                  value={crit.weightPct ?? Math.round((crit.maxPoints || 1) * 10)}
                                  onChange={(e) => {
                                    const pct = Math.max(0, Math.min(100, Number(e.target.value) || 0));
                                    setDraft({
                                      ...draft,
                                      rubric: draft.rubric.map((item) =>
                                        item.id === crit.id
                                          ? {
                                              ...item,
                                              weightPct: pct,
                                              maxPoints: Number((pct / 10).toFixed(2)),
                                            }
                                          : item,
                                      ),
                                    });
                                  }}
                                  className="w-16 h-8 px-2 rounded-lg border border-slate-300 font-mono font-bold"
                                />
                              </label>
                              <label className="flex items-center gap-1 text-[11px] text-ink-700 font-semibold">
                                Điểm max:
                                <input
                                  type="number"
                                  min={0.25}
                                  max={10}
                                  step={0.25}
                                  value={crit.maxPoints}
                                  onChange={(e) => {
                                    const mp = Math.max(0.25, Number(e.target.value) || 0.25);
                                    setDraft({
                                      ...draft,
                                      rubric: draft.rubric.map((item) =>
                                        item.id === crit.id ? { ...item, maxPoints: mp } : item,
                                      ),
                                    });
                                  }}
                                  className="w-16 h-8 px-2 rounded-lg border border-slate-300 font-mono font-bold"
                                />
                              </label>
                              {draft.rubric.length > 1 && (
                                <button
                                  type="button"
                                  onClick={() =>
                                    setDraft({
                                      ...draft,
                                      rubric: draft.rubric.filter((item) => item.id !== crit.id),
                                    })
                                  }
                                  className="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50"
                                  title="Xóa tiêu chí này"
                                >
                                  <Trash2 className="w-4 h-4" />
                                </button>
                              )}
                            </div>

                            {crit.levels && crit.levels.length > 0 && (
                              <details className="text-[11px]">
                                <summary className="cursor-pointer font-semibold text-indigo-700">
                                  Chỉnh mô tả 4 mức đánh giá (Tốt / Khá / Trung bình / Kém)
                                </summary>
                                <div className="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                                  {crit.levels.map((lvl, lIdx) => (
                                    <div key={lvl.label} className="space-y-0.5">
                                      <span className="font-bold text-ink-700">
                                        {lvl.label} ({lvl.percent}%):
                                      </span>
                                      <input
                                        type="text"
                                        value={lvl.description}
                                        onChange={(e) => {
                                          const desc = e.target.value;
                                          setDraft({
                                            ...draft,
                                            rubric: draft.rubric.map((item) =>
                                              item.id === crit.id
                                                ? {
                                                    ...item,
                                                    levels: item.levels?.map((lv, idx) =>
                                                      idx === lIdx ? { ...lv, description: desc } : lv,
                                                    ),
                                                  }
                                                : item,
                                            ),
                                          });
                                        }}
                                        className="w-full h-7 px-2 rounded-lg border border-slate-200 bg-slate-50"
                                      />
                                    </div>
                                  ))}
                                </div>
                              </details>
                            )}
                          </div>
                        ))}
                      </div>
                    </div>
                  )}

                  <div className="space-y-2.5">
                    {selectedGroupSummary.criteriaBreakdown.map((crit) => {
                      const currentVal = selectedGroup.teacherScores?.[crit.criterionId];
                      const setCritScore = (val: number) => {
                        setDraft({
                          ...draft,
                          groups: draft.groups.map((g) =>
                            g.id === selectedGroup.id
                              ? {
                                  ...g,
                                  teacherScores: {
                                    ...(g.teacherScores ?? {}),
                                    [crit.criterionId]: val,
                                  },
                                }
                              : g,
                          ),
                        });
                      };
                      const activeLevel = crit.levels?.find(
                        (lvl) =>
                          typeof currentVal === 'number' &&
                          Math.abs(currentVal - Number(((crit.maxPoints * lvl.percent) / 100).toFixed(2))) < 0.05,
                      );
                      return (
                        <div
                          key={crit.criterionId}
                          className="p-3 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2"
                        >
                          <div className="grid grid-cols-1 sm:grid-cols-12 items-center gap-2">
                            <div className="sm:col-span-5 font-bold text-ink-800">
                              {crit.label}{' '}
                              <span className="text-ink-500 font-semibold">
                                ({crit.weightPct ? `${crit.weightPct}% • ` : ''}tối đa {crit.maxPoints}đ)
                              </span>
                            </div>
                            <div className="sm:col-span-3 flex items-center gap-1.5">
                              <span className="text-[11px] text-ink-600">GV:</span>
                              <input
                                type="number"
                                min={0}
                                max={crit.maxPoints}
                                step={0.05}
                                value={currentVal ?? ''}
                                onChange={(e) => {
                                  const val = Math.max(
                                    0,
                                    Math.min(crit.maxPoints, Number(e.target.value) || 0),
                                  );
                                  setCritScore(val);
                                }}
                                className="w-20 h-8 px-2 rounded-lg border border-slate-300 bg-white font-mono font-bold"
                              />
                            </div>
                            <div className="sm:col-span-2 text-[11px] text-ink-600">
                              Lớp TV: <strong className="font-mono">{crit.classMedian}</strong>
                            </div>
                            <div className="sm:col-span-2 text-right font-mono font-bold text-indigo-700">
                              Gộp: {crit.combinedScore}
                            </div>
                          </div>

                          {crit.levels && crit.levels.length > 0 && (
                            <div className="space-y-1.5">
                              <div className="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                                {crit.levels.map((lvl) => {
                                  const targetScore = Number(
                                    ((crit.maxPoints * lvl.percent) / 100).toFixed(2),
                                  );
                                  const isSelected =
                                    typeof currentVal === 'number' &&
                                    Math.abs(currentVal - targetScore) < 0.05;
                                  return (
                                    <button
                                      key={lvl.label}
                                      type="button"
                                      title={lvl.description}
                                      onClick={() => setCritScore(targetScore)}
                                      className={`px-2.5 py-1.5 rounded-lg border text-left text-[11px] transition ${
                                        isSelected
                                          ? 'bg-indigo-600 text-white border-indigo-700 font-bold shadow-xs'
                                          : 'bg-white text-ink-700 border-slate-200 hover:border-indigo-300'
                                      }`}
                                    >
                                      <div className="flex items-center justify-between gap-1 font-bold">
                                        <span>{lvl.label} ({lvl.percent}%)</span>
                                        <span className="font-mono">{targetScore}đ</span>
                                      </div>
                                    </button>
                                  );
                                })}
                              </div>
                              {activeLevel && (
                                <div className="text-[11px] text-ink-600 bg-white/80 border border-slate-200 rounded-lg px-2.5 py-1.5">
                                  <strong className="text-indigo-700">{activeLevel.label} ({activeLevel.percent}%):</strong>{' '}
                                  {activeLevel.description}
                                </div>
                              )}
                            </div>
                          )}
                        </div>
                      );
                    })}
                  </div>

                  {/* Member Editor for Selected Group */}
                  <details className="rounded-xl border border-slate-200 bg-slate-50/70 p-3" open={selectedGroup.members.length === 0}>
                    <summary className="cursor-pointer font-bold text-indigo-700 flex items-center justify-between">
                      <span>Thành viên {selectedGroup.name} ({selectedGroup.members.length} SV) — Bấm để thêm / sửa</span>
                    </summary>
                    <div className="mt-2.5 space-y-2">
                      {selectedGroup.members.map((m, mIdx) => (
                        <div key={`${selectedGroup.id}_m_${mIdx}`} className="flex flex-wrap items-center gap-2">
                          <input
                            type="text"
                            value={m.studentCode}
                            onChange={(e) => {
                              const val = e.target.value;
                              setDraft({
                                ...draft,
                                groups: draft.groups.map((g) =>
                                  g.id === selectedGroup.id
                                    ? {
                                        ...g,
                                        members: g.members.map((item, idx) =>
                                          idx === mIdx ? { ...item, studentCode: val } : item,
                                        ),
                                      }
                                    : g,
                                ),
                              });
                            }}
                            placeholder="MSSV"
                            className="h-8 px-2.5 rounded-lg border border-slate-300 bg-white font-mono text-xs w-32"
                          />
                          <input
                            type="text"
                            value={m.studentName}
                            onChange={(e) => {
                              const val = e.target.value;
                              setDraft({
                                ...draft,
                                groups: draft.groups.map((g) =>
                                  g.id === selectedGroup.id
                                    ? {
                                        ...g,
                                        members: g.members.map((item, idx) =>
                                          idx === mIdx ? { ...item, studentName: val } : item,
                                        ),
                                      }
                                    : g,
                                ),
                              });
                            }}
                            placeholder="Họ và Tên sinh viên"
                            className="h-8 px-2.5 rounded-lg border border-slate-300 bg-white text-xs flex-1 min-w-[160px]"
                          />
                          <button
                            type="button"
                            onClick={() => {
                              setDraft({
                                ...draft,
                                groups: draft.groups.map((g) =>
                                  g.id === selectedGroup.id
                                    ? { ...g, members: g.members.filter((_, idx) => idx !== mIdx) }
                                    : g,
                                ),
                              });
                            }}
                            className="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50"
                            title="Xóa thành viên"
                          >
                            <Trash2 className="w-3.5 h-3.5" />
                          </button>
                        </div>
                      ))}

                      <div className="flex flex-wrap items-center gap-2 pt-1">
                        <button
                          type="button"
                          onClick={() => {
                            setDraft({
                              ...draft,
                              groups: draft.groups.map((g) =>
                                g.id === selectedGroup.id
                                  ? {
                                      ...g,
                                      members: [
                                        ...g.members,
                                        { studentCode: '', studentName: '' },
                                      ],
                                    }
                                  : g,
                              ),
                            });
                          }}
                          className="h-8 px-3 rounded-lg border border-indigo-200 bg-white hover:bg-indigo-50 text-indigo-700 font-bold inline-flex items-center gap-1"
                        >
                          <Plus className="w-3.5 h-3.5" /> Thêm 1 thành viên
                        </button>
                        <button
                          type="button"
                          onClick={() => void handleSaveDraft()}
                          disabled={saving}
                          className="h-8 px-3 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-bold inline-flex items-center gap-1"
                        >
                          <Save className="w-3.5 h-3.5" /> Lưu thành viên
                        </button>
                      </div>
                    </div>
                  </details>

                  {/* Individual Scores (Anti Free-rider) */}
                  {selectedGroupIndividuals.length > 0 && (
                    <div className="space-y-2 pt-2 border-t border-slate-100">
                      <h4 className="font-bold text-ink-800">
                        Quy đổi Điểm Cá Nhân theo % Đóng Góp Nội Bộ Nhóm
                      </h4>
                      <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-xs">
                          <thead>
                            <tr className="border-b border-slate-200 text-ink-500">
                              <th className="py-1.5 pr-2">MSSV</th>
                              <th className="py-1.5 pr-2">Họ tên</th>
                              <th className="py-1.5 pr-2">% Đóng góp TB</th>
                              <th className="py-1.5 pr-2">Hệ số</th>
                              <th className="py-1.5 text-right">Điểm cá nhân</th>
                            </tr>
                          </thead>
                          <tbody className="divide-y divide-slate-100">
                            {selectedGroupIndividuals.map((row) => (
                              <tr key={row.studentCode}>
                                <td className="py-1.5 pr-2 font-mono font-bold">
                                  {row.studentCode}
                                </td>
                                <td className="py-1.5 pr-2">{row.studentName}</td>
                                <td className="py-1.5 pr-2 font-mono">
                                  {row.avgContributionPct}%{' '}
                                  <span className="text-[10px] text-ink-400">
                                    ({row.raterCount} phiếu)
                                  </span>
                                </td>
                                <td className="py-1.5 pr-2 font-mono">x{row.multiplier}</td>
                                <td className="py-1.5 text-right font-mono font-extrabold text-emerald-700">
                                  {row.finalScore10.toFixed(2)}
                                </td>
                              </tr>
                            ))}
                          </tbody>
                        </table>
                      </div>
                    </div>
                  )}

                  {/* Student Q&A Feed */}
                  {(() => {
                    const qaList = (activeSession?.votes ?? []).filter(
                      (v) => v.groupId === selectedGroup.id && v.questionText?.trim(),
                    );
                    if (qaList.length === 0) return null;
                    return (
                      <div className="space-y-2 pt-2 border-t border-slate-100">
                        <h4 className="font-bold text-ink-800 flex items-center gap-1.5">
                          <MessageSquare className="w-3.5 h-3.5 text-amber-600" />
                          Câu hỏi phản biện từ lớp ({qaList.length})
                        </h4>
                        <div className="space-y-1.5 max-h-48 overflow-y-auto">
                          {qaList.map((v) => (
                            <div
                              key={v.id}
                              className="p-2.5 rounded-lg bg-amber-50/70 border border-amber-200 text-[11px]"
                            >
                              <span className="font-bold text-amber-950">{v.voterName || v.voterCode}:</span>{' '}
                              <span className="text-ink-800">{v.questionText}</span>
                            </div>
                          ))}
                        </div>
                      </div>
                    );
                  })()}
                </div>
              )}
            </div>
          )}
        </div>
      )}

      {createModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4">
          <form
            onSubmit={(e) => void handleCreateSession(e)}
            className="w-full max-w-md bg-white rounded-3xl border border-slate-200 shadow-2xl p-5 sm:p-6 space-y-4 text-xs"
          >
            <div className="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
              <h3 className="text-base font-extrabold text-ink-900">
                Tạo Phiên Chấm Thuyết Trình Mới
              </h3>
              <div className="flex items-center gap-1.5 shrink-0">
                <ModalTourButton
                  tourId={MODAL_TOUR_IDS.PEER_CREATE}
                  steps={PEER_CREATE_MODAL_STEPS}
                />
                <button
                  type="button"
                  onClick={() => setCreateModalOpen(false)}
                  className="px-2 py-1 rounded-lg text-ink-500 hover:bg-slate-100 font-bold"
                >
                  Đóng
                </button>
              </div>
            </div>

            <div data-tour="peer-create-info" className="space-y-1">
              <label className="block font-bold text-ink-800">
                Tên phiên / Buổi thuyết trình *
              </label>
              <input
                required
                value={createTitle}
                onChange={(e) => setCreateTitle(e.target.value)}
                placeholder="VD: Thuyết trình Chương 3 — Chính sách tiền tệ"
                className="w-full h-9 px-3 rounded-xl border border-slate-300 bg-white font-semibold"
              />
            </div>

            <div className="space-y-1">
              <label className="block font-bold text-ink-800">
                Môn học / Lớp học phần
              </label>
              <select
                value={createClassId}
                onChange={(e) => setCreateClassId(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-300 bg-white font-semibold"
              >
                <option value="">— Chưa chọn môn / lớp —</option>
                {classes.map((c) => (
                  <option key={c.id} value={c.id}>
                    {c.classCode} — {c.title}
                  </option>
                ))}
              </select>
            </div>

            <div className="grid grid-cols-2 gap-2.5">
              <div className="space-y-1">
                <label className="block font-bold text-ink-800">Tên nhóm đầu tiên</label>
                <input
                  value={createGroupName}
                  onChange={(e) => setCreateGroupName(e.target.value)}
                  placeholder="Nhóm 1"
                  className="w-full h-9 px-3 rounded-xl border border-slate-300 bg-white"
                />
              </div>
              <div className="space-y-1">
                <label className="block font-bold text-ink-800">Chủ đề nhóm 1</label>
                <input
                  value={createGroupTopic}
                  onChange={(e) => setCreateGroupTopic(e.target.value)}
                  placeholder="Chủ đề 1"
                  className="w-full h-9 px-3 rounded-xl border border-slate-300 bg-white"
                />
              </div>
            </div>

            <div className="flex justify-end gap-2 pt-2">
              <button
                type="button"
                onClick={() => setCreateModalOpen(false)}
                className="h-9 px-4 rounded-xl border border-slate-200 font-bold text-ink-700"
              >
                Hủy
              </button>
              <button
                type="submit"
                data-tour="peer-create-submit"
                disabled={saving}
                className="h-9 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold"
              >
                {saving ? 'Đang tạo...' : 'Tạo phiên (Rubric 4)'}
              </button>
            </div>
          </form>
        </div>
      )}
    </div>
  );
};
