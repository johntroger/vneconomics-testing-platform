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
import { useTranslation } from '../../i18n';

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

const RUBRIC_CRITERION_LABELS: Record<string, { vi: string; en: string; zh: string }> = {
  r4_format: {
    vi: 'Hình thức trình bày thuyết trình',
    en: 'Presentation Format & Visuals',
    zh: '演示格式与视觉呈现',
  },
  r4_content: {
    vi: 'Nội dung trình bày',
    en: 'Presentation Content',
    zh: '演示内容',
  },
  r4_tech: {
    vi: 'Hỗ trợ kĩ thuật',
    en: 'Technical & Media Support',
    zh: '技术与多媒体支持',
  },
  r4_delivery: {
    vi: 'Kỹ năng thuyết trình',
    en: 'Presentation & Delivery Skills',
    zh: '演讲与表达技巧',
  },
  r4_time: {
    vi: 'Thời gian',
    en: 'Time Management',
    zh: '时间控制',
  },
};

const RUBRIC_LEVEL_LABELS: Record<string, { vi: string; en: string; zh: string }> = {
  'Tốt': { vi: 'Tốt', en: 'Good', zh: '优秀' },
  'Khá': { vi: 'Khá', en: 'Fair', zh: '良好' },
  'Trung bình': { vi: 'Trung bình', en: 'Average', zh: '一般' },
  'Kém': { vi: 'Kém', en: 'Poor', zh: '较差' },
};

const RUBRIC_LEVEL_DESCRIPTIONS: Record<string, { vi: string; en: string; zh: string }> = {
  'r4_format:100': {
    vi: 'Font chữ, màu sắc sáng rõ. Kết cấu nội dung trình bày logic. Kết hợp chữ, hình ảnh minh họa và thông tin thể hiện qua bảng – biểu đồ hợp lý.',
    en: 'Clear fonts and colors. Logical content structure. Balanced use of text, illustrations, tables, and charts.',
    zh: '字体、配色清晰明快；内容结构逻辑严谨；文字、插图与表格图表搭配合理。',
  },
  'r4_format:75': {
    vi: 'Font chữ, màu sắc sáng rõ. Kết cấu nội dung trình bày logic. Kết hợp chữ, hình ảnh minh họa và thông tin thể hiện qua bảng – biểu đồ chưa hợp lý.',
    en: 'Clear fonts and colors with logical structure, but text, visuals, tables, and charts are not well balanced.',
    zh: '字体配色清晰、结构较有逻辑，但文字、插图与表格图表的结合不够合理。',
  },
  'r4_format:50': {
    vi: 'Font chữ, màu sắc không rõ. Kết cấu nội dung chưa trình bày logic. Chưa có nhiều thông tin thể hiện qua bảng – biểu đồ hợp lý.',
    en: 'Unclear fonts or colors. Content structure lacks logic. Few tables or charts used effectively.',
    zh: '字体配色不够清晰；内容结构缺乏逻辑；缺乏合理的表格与图表呈现。',
  },
  'r4_format:0': {
    vi: 'Font chữ, màu sắc không rõ. Kết cấu nội dung trình bày không logic. Không có nhiều thông tin thể hiện qua bảng – biểu đồ hợp lý.',
    en: 'Unclear fonts and colors. Illogical structure. Minimal or no effective use of tables and charts.',
    zh: '字体配色不清晰；内容结构混乱无逻辑；几乎没有合理的表格或图表。',
  },
  'r4_content:100': {
    vi: 'Có thông tin, số liệu minh họa cập nhật. Có nhận định riêng của nhóm. Đề xuất kế hoạch.',
    en: 'Up-to-date supporting data and evidence. Clear original group insights. Actionable plan proposed.',
    zh: '提供最新数据与论据支撑；具有小组独立见解；并提出具体方案建议。',
  },
  'r4_content:75': {
    vi: 'Có thông tin, số liệu minh họa nhưng chưa cập nhật. Có nhận định riêng của nhóm nhưng chưa rõ, chưa đúng trọng tâm.',
    en: 'Supporting data included but outdated. Group insights are present but unclear or off-focus.',
    zh: '有数据与资料支撑但未更新；有小组见解但不够明确或未切中重点。',
  },
  'r4_content:50': {
    vi: 'Có thông tin, số liệu minh họa nhưng chưa cập nhật. Không có nhận định riêng của nhóm.',
    en: 'Supporting data included but outdated. No original group insights.',
    zh: '有数据资料但未更新；缺乏小组独立见解。',
  },
  'r4_content:0': {
    vi: 'Không có thông tin, số liệu minh họa nhưng chưa cập nhật. Không có nhận định riêng của nhóm.',
    en: 'Lacks supporting data/evidence or uses outdated information. No original group insights.',
    zh: '缺乏有效数据与资料支撑（或资料陈旧）；无小组独立见解。',
  },
  'r4_tech:100': {
    vi: 'PowerPoint, phim, ảnh, mô hình, nhạc... Phối hợp tốt và ấn tượng các công cụ hỗ trợ.',
    en: 'PowerPoint, video, images, models, audio, etc. Effectively and impressively integrated.',
    zh: '熟练且精彩地综合运用 PPT、视频、图片、模型、音频等辅助工具。',
  },
  'r4_tech:75': {
    vi: 'PowerPoint, phim, ảnh, mô hình, nhạc... Phối hợp khá tốt và ấn tượng các công cụ hỗ trợ.',
    en: 'PowerPoint, video, images, models, audio, etc. Reasonably well integrated.',
    zh: '较好地结合运用 PPT、视频、图片、模型、音频等辅助工具。',
  },
  'r4_tech:50': {
    vi: 'Chỉ trình chiếu PowerPoint.',
    en: 'PowerPoint slides only.',
    zh: '仅使用 PowerPoint 演示。',
  },
  'r4_tech:0': {
    vi: 'Không có bất kì thiết bị hỗ trợ nào.',
    en: 'No technical or visual aids used.',
    zh: '未使用任何辅助工具或设备。',
  },
  'r4_delivery:100': {
    vi: 'Trình bày rất thuyết phục (rõ ràng, rành mạch, đi vào trọng tâm). Phân bố thời gian và nội dung thuyết trình hợp lý. Có sự giao lưu và tương tác với lớp. Lắng nghe và trả lời câu hỏi thấu đáo. Phối hợp nhóm tốt.',
    en: 'Highly persuasive, clear, and focused delivery. Well-paced time and content. Active class interaction, thorough Q&A responses, and strong teamwork.',
    zh: '表达极具说服力（清晰、条理、切中重点）；时间与内容分配合理；与班级互动良好；认真倾听并深入回答问题；团队配合默契。',
  },
  'r4_delivery:75': {
    vi: 'Trình bày rất thuyết phục (rõ ràng, rành mạch, đi vào trọng tâm). Phân bố thời gian và nội dung thuyết trình hợp lý. Có sự giao lưu và tương tác với lớp. Lắng nghe và trả lời câu hỏi nhưng chưa thấu đáo. Phối hợp nhóm khá tốt.',
    en: 'Clear, persuasive delivery with good pacing and class interaction. Q&A answers lack depth. Good teamwork.',
    zh: '表达清晰有说服力，时间分配合理并有课堂互动；回答问题尚不够深入；团队配合较好。',
  },
  'r4_delivery:50': {
    vi: 'Trình bày thuyết phục (rõ ràng, rành mạch, đi vào trọng tâm). Phân bố thời gian và nội dung thuyết trình chưa hợp lý. Có sự giao lưu và tương tác với lớp. Lắng nghe và trả lời câu hỏi chưa thấu đáo. Phối hợp nhóm chưa tốt.',
    en: 'Acceptable delivery, though pacing is uneven. Some class interaction; Q&A answers and teamwork need improvement.',
    zh: '表达基本清楚，但时间与内容分配不够合理；有课堂互动但问答不够充分，团队配合一般。',
  },
  'r4_delivery:0': {
    vi: 'Trình bày không rõ ràng, rành mạch, chưa đi vào trọng tâm. Không phân bố thời gian và nội dung thuyết trình. Không có sự giao lưu và tương tác với lớp. Không lắng nghe, trả lời câu hỏi sai và lấp liếm. Các thành viên không phối hợp.',
    en: 'Unclear and unfocused delivery. Poor pacing, no class interaction, inaccurate or evasive Q&A, and no teamwork.',
    zh: '表达不清、未切中重点；无时间分配；无课堂互动；敷衍或错误回答问题；成员间缺乏配合。',
  },
  'r4_time:100': {
    vi: 'Đúng giờ.',
    en: 'On time.',
    zh: '准时完成。',
  },
  'r4_time:75': {
    vi: 'Quá thời gian gần 3 phút.',
    en: 'Overtime by nearly 3 minutes.',
    zh: '超时约 3 分钟。',
  },
  'r4_time:50': {
    vi: 'Quá thời gian từ 3–5 phút.',
    en: 'Overtime by 3–5 minutes.',
    zh: '超时 3–5 分钟。',
  },
  'r4_time:0': {
    vi: 'Quá thời gian gần 10 phút.',
    en: 'Overtime by nearly 10 minutes.',
    zh: '超时接近 10 分钟。',
  },
};

export const PeerReviewTabPanel: React.FC = () => {
  const { tx, intlLocale } = useTranslation();

  const getLocalizedCriterionLabel = (criterionId: string, rawLabel: string): string => {
    const mapped = RUBRIC_CRITERION_LABELS[criterionId];
    if (mapped && rawLabel === mapped.vi) {
      return tx(mapped);
    }
    return rawLabel;
  };

  const getLocalizedLevelLabel = (rawLabel: string): string => {
    const mapped = RUBRIC_LEVEL_LABELS[rawLabel];
    return mapped ? tx(mapped) : rawLabel;
  };

  const getLocalizedLevelDescription = (
    criterionId: string,
    percent: number,
    rawDesc: string,
  ): string => {
    const mapped = RUBRIC_LEVEL_DESCRIPTIONS[`${criterionId}:${percent}`];
    if (mapped && rawDesc === mapped.vi) {
      return tx(mapped);
    }
    return rawDesc;
  };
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
  const [createGroupName, setCreateGroupName] = useState(() =>
    tx({ vi: 'Nhóm 1', en: 'Group 1', zh: '第1组' }),
  );
  const [createGroupTopic, setCreateGroupTopic] = useState(() =>
    tx({ vi: 'Chủ đề 1', en: 'Topic 1', zh: '主题 1' }),
  );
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
    setCreateTitle(
      tx({
        vi: `Thuyết trình nhóm (${new Date().toLocaleDateString(intlLocale)})`,
        en: `Group Presentation (${new Date().toLocaleDateString(intlLocale)})`,
        zh: `小组展示 (${new Date().toLocaleDateString(intlLocale)})`,
      }),
    );
    setCreateClassId((prev) => prev || classes[0]?.id || '');
    setCreateGroupName(tx({ vi: 'Nhóm 1', en: 'Group 1', zh: '第1组' }));
    setCreateGroupTopic(tx({ vi: 'Chủ đề 1', en: 'Topic 1', zh: '主题 1' }));
    setCreateModalOpen(true);
  };

  const handleCreateSession = async (e?: React.FormEvent) => {
    e?.preventDefault();
    const finalTitle =
      createTitle.trim() ||
      tx({
        vi: `Buổi Thuyết Trình Nhóm (${new Date().toLocaleDateString(intlLocale)})`,
        en: `Group Presentation Session (${new Date().toLocaleDateString(intlLocale)})`,
        zh: `小组展示场次 (${new Date().toLocaleDateString(intlLocale)})`,
      });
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
          name: createGroupName.trim() || tx({ vi: 'Nhóm 1', en: 'Group 1', zh: '第1组' }),
          topic: createGroupTopic.trim() || tx({ vi: 'Chủ đề 1', en: 'Topic 1', zh: '主题 1' }),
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
        tx({
          vi: `Đã tạo phiên "${finalTitle}"${chosenClass ? ` — Môn/Lớp: ${chosenClass.classCode} (${chosenClass.title})` : ''}!`,
          en: `Created session "${finalTitle}"${chosenClass ? ` — Class: ${chosenClass.classCode} (${chosenClass.title})` : ''}!`,
          zh: `已创建场次“${finalTitle}”${chosenClass ? ` — 班级：${chosenClass.classCode} (${chosenClass.title})` : ''}！`,
        }),
      );
    } else {
      setMessage(
        res.error ??
          tx({
            vi: 'Không thể tạo phiên.',
            en: 'Unable to create session.',
            zh: '无法创建场次。',
          }),
      );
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
      setMessage(
        tx({
          vi: 'Đã lưu cấu hình & điểm giảng viên!',
          en: 'Saved configuration & instructor scores!',
          zh: '已保存配置与教师评分！',
        }),
      );
    } else {
      setMessage(
        res.error ??
          tx({
            vi: 'Lỗi khi lưu phiên.',
            en: 'Error saving session.',
            zh: '保存场次时出错。',
          }),
      );
    }
  };

  const handleDeleteSession = async () => {
    if (
      !draft ||
      !window.confirm(
        tx({
          vi: `Xóa phiên "${draft.title}"?`,
          en: `Delete session "${draft.title}"?`,
          zh: `确定删除场次“${draft.title}”吗？`,
        }),
      )
    )
      return;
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
      topic:
        newGroupTopic.trim() ||
        tx({
          vi: 'Chủ đề thuyết trình',
          en: 'Presentation topic',
          zh: '展示主题',
        }),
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
      setMessage(
        tx({
          vi: 'Vui lòng liên kết Lớp học phần trước khi đẩy điểm.',
          en: 'Please link a class before pushing scores.',
          zh: '推送成绩前请先关联班级。',
        }),
      );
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
          reason: tx({
            vi: `Thuyết trình ${grp.name}: ${r.finalScore10}/10 (${r.avgContributionPct}% đóng góp)`,
            en: `Presentation ${grp.name}: ${r.finalScore10}/10 (${r.avgContributionPct}% contribution)`,
            zh: `小组展示 ${grp.name}：${r.finalScore10}/10（贡献度 ${r.avgContributionPct}%）`,
          }),
        });
      }
    }
    if (entries.length === 0) {
      setMessage(
        tx({
          vi: 'Chưa có sinh viên nào trong danh sách nhóm để đẩy điểm.',
          en: 'No students in any group to push scores.',
          zh: '小组名单中暂无学生可推送成绩。',
        }),
      );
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
      const pushedCount = res.data?.insertedCount ?? entries.length;
      setMessage(
        tx({
          vi: `Đã đẩy điểm thuyết trình cá nhân của ${pushedCount} sinh viên vào Sổ điểm lớp!`,
          en: `Pushed individual presentation scores for ${pushedCount} students to the Class Gradebook!`,
          zh: `已将 ${pushedCount} 名学生的个人展示成绩推送至班级成绩册！`,
        }),
      );
    } else {
      setMessage(
        res.error ??
          tx({
            vi: 'Lỗi khi đẩy điểm vào sổ.',
            en: 'Error pushing scores to gradebook.',
            zh: '推送成绩至成绩册时出错。',
          }),
      );
    }
  };

  return (
    <div className="space-y-5">
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 className="text-base sm:text-lg font-extrabold text-ink-900 flex items-center gap-2">
            <Presentation className="w-5 h-5 text-indigo-600" />
            {tx({
              vi: 'Chấm Thuyết Trình Nhóm Live & Đánh Giá Đồng Đẳng (Peer Review)',
              en: 'Live Group Presentation Grading & Peer Review',
              zh: '实时小组展示评分与同伴互评 (Peer Review)',
            })}
            <InfoHint
              title={tx({
                vi: 'Cách chấm Thuyết trình & Đánh giá đồng đẳng',
                en: 'How Presentation Grading & Peer Review Works',
                zh: '小组展示评分与同伴互评说明',
              })}
              text={tx({
                vi: '• Điểm nhóm kết hợp giữa Rubric Giảng viên và Trung vị điểm cả lớp chấm qua /peer (tùy chọn tự động loại bỏ 10% phiếu quá cao/quá thấp).\n• Điểm cá nhân tự động quy đổi theo % đóng góp ẩn danh nội bộ nhóm và có thể đẩy thẳng vào Sổ điểm lớp (Tab 9).',
                en: '• Group scores combine the Instructor Rubric with the class median submitted via /peer (optionally trimming the top and bottom 10% outlier votes).\n• Individual scores scale automatically by anonymous intra-group contribution % and can be pushed directly to the Class Gradebook (Tab 9).',
                zh: '• 小组得分结合教师评分量规（Rubric）与全班通过 /peer 提交的评分中位数（可选自动剔除最高/最低 10% 异常票）。\n• 个人得分根据组内匿名贡献度百分比自动换算，并可直接推送到班级成绩册（Tab 9）。',
              })}
            />
          </h2>
          <p className="text-xs text-ink-600 mt-0.5">
            {tx({
              vi: 'Rubric 4 (15/35/15/25/10%) + Trung vị cả lớp + % đóng góp nội bộ nhóm.',
              en: 'Rubric 4 (15/35/15/25/10%) + Class Median + Intra-group Contribution %.',
              zh: '评分量规 4（15/35/15/25/10%）+ 全班中位数 + 组内贡献度%。',
            })}{' '}
            <a
              href="/cham-thuyet-trinh"
              target="_blank"
              rel="noreferrer"
              className="font-bold text-indigo-600 hover:underline"
            >
              {tx({
                vi: 'Mở URL riêng /cham-thuyet-trinh ↗',
                en: 'Open standalone URL /cham-thuyet-trinh ↗',
                zh: '打开独立链接 /cham-thuyet-trinh ↗',
              })}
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
            {tx({ vi: 'Làm mới Live', en: 'Refresh Live', zh: '实时刷新' })}
          </button>
          <button
            type="button"
            data-tour="peer-btn-create"
            onClick={openCreateModal}
            disabled={saving}
            className="h-9 px-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold inline-flex items-center gap-1.5"
          >
            <Plus className="w-4 h-4" />
            {tx({
              vi: 'Tạo phiên thuyết trình',
              en: 'Create presentation session',
              zh: '创建展示场次',
            })}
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
          {tx({
            vi: 'Chưa có phiên chấm thuyết trình nào. Bấm "Tạo phiên thuyết trình" để bắt đầu.',
            en: 'No presentation grading sessions yet. Click "Create presentation session" to get started.',
            zh: '暂无小组展示评分场次。点击“创建展示场次”开始。',
          })}
        </div>
      ) : (
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-4">
          {/* Left: Session Selector + QR Stage Card */}
          <div className="lg:col-span-4 space-y-4">
            <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-3 text-xs">
              <label className="block font-bold text-ink-800">
                {tx({
                  vi: 'Chọn phiên thuyết trình',
                  en: 'Select presentation session',
                  zh: '选择展示场次',
                })}
              </label>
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
                    <label className="block font-semibold text-ink-700 mb-1">
                      {tx({ vi: 'Tên phiên', en: 'Session title', zh: '场次名称' })}
                    </label>
                    <input
                      value={draft.title}
                      onChange={(e) => setDraft({ ...draft, title: e.target.value })}
                      className="w-full h-9 px-2.5 rounded-lg border border-slate-300"
                    />
                  </div>
                  <div>
                    <label className="block font-semibold text-ink-700 mb-1">
                      {tx({
                        vi: 'Liên kết Lớp (để đẩy điểm vào Sổ điểm)',
                        en: 'Link Class (to push scores to Gradebook)',
                        zh: '关联班级（用于推送成绩至成绩册）',
                      })}
                    </label>
                    <select
                      value={draft.classId}
                      onChange={(e) => setDraft({ ...draft, classId: e.target.value })}
                      className="w-full h-9 px-2 rounded-lg border border-slate-300 bg-white"
                    >
                      <option value="">
                        {tx({
                          vi: '— Chưa liên kết lớp —',
                          en: '— No class linked —',
                          zh: '— 未关联班级 —',
                        })}
                      </option>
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
                        <span>
                          {tx({
                            vi: `Trọng số GV (${draft.teacherWeight}%)`,
                            en: `Instructor Weight (${draft.teacherWeight}%)`,
                            zh: `教师权重 (${draft.teacherWeight}%)`,
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Tỷ trọng Điểm Giảng viên vs Cả lớp',
                            en: 'Instructor vs. Class Weighting',
                            zh: '教师评分与全班评分权重比例',
                          })}
                          text={tx({
                            vi: '• Ví dụ 70%: Điểm nhóm = 70% điểm Rubric của Giảng viên + 30% trung vị điểm các bạn trong lớp chấm qua /peer.',
                            en: '• Example 70%: Group score = 70% Instructor Rubric score + 30% median score submitted by classmates via /peer.',
                            zh: '• 例如 70%：小组得分 = 70% 教师量规得分 + 30% 全班同学通过 /peer 评分的中位数。',
                          })}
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
                        <span>
                          {tx({
                            vi: 'Loại ngoại lai',
                            en: 'Trim outliers',
                            zh: '剔除异常值',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Tự động loại bỏ phiếu chấm lệch chuẩn',
                            en: 'Auto-trim Outlier Peer Votes',
                            zh: '自动剔除极端互评分数',
                          })}
                          text={tx({
                            vi: '• Khi bật, hệ thống bỏ qua 10% phiếu chấm cao nhất và 10% phiếu thấp nhất từ sinh viên (trimmed mean / trung vị) để tránh chấm cảm tính hoặc phá điểm.',
                            en: '• When enabled, the system discards the highest 10% and lowest 10% student votes (trimmed median) to prevent bias or score manipulation.',
                            zh: '• 开启后，系统将忽略学生评分中最高 10% 与最低 10% 的异常票（截尾中位数），防止主观偏见或恶意刷分。',
                          })}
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
                      {tx({
                        vi: 'Lưu cấu hình',
                        en: 'Save settings',
                        zh: '保存配置',
                      })}
                    </button>
                    <button
                      type="button"
                      onClick={() => void handleDeleteSession()}
                      className="h-9 px-3 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold"
                      title={tx({ vi: 'Xóa phiên', en: 'Delete session', zh: '删除场次' })}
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
                  <QrCode className="w-4 h-4" />{' '}
                  {tx({
                    vi: 'Quét QR chấm điểm & đặt câu hỏi (/peer)',
                    en: 'Scan QR to Score & Ask Q&A (/peer)',
                    zh: '扫码评分与提问 (/peer)',
                  })}
                </div>
                {qrDataUrl && (
                  <img
                    src={qrDataUrl}
                    alt={tx({
                      vi: 'Mã QR Đánh giá đồng đẳng',
                      en: 'Peer Review QR Code',
                      zh: '同伴互评二维码',
                    })}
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
                  {copiedPin
                    ? tx({
                        vi: 'Đã chép link /peer!',
                        en: 'Copied /peer link!',
                        zh: '已复制 /peer 链接！',
                      })
                    : tx({
                        vi: 'Chép link cho lớp',
                        en: 'Copy link for class',
                        zh: '复制班级链接',
                      })}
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
                    {tx({
                      vi: `Danh sách Nhóm thuyết trình (${draft.groups.length})`,
                      en: `Presentation Groups (${draft.groups.length})`,
                      zh: `展示小组列表 (${draft.groups.length})`,
                    })}
                  </span>
                  <button
                    type="button"
                    onClick={() => void handlePushAllToClassPoints()}
                    disabled={pushing}
                    className="h-8 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold inline-flex items-center gap-1.5"
                  >
                    <Send className="w-3.5 h-3.5" />
                    {pushing
                      ? tx({
                          vi: 'Đang đẩy...',
                          en: 'Pushing...',
                          zh: '正在推送...',
                        })
                      : tx({
                          vi: 'Đẩy điểm cá nhân vào Sổ điểm lớp',
                          en: 'Push individual scores to Gradebook',
                          zh: '推送个人成绩至班级成绩册',
                        })}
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
                        {g.name} ({g.members.length}{' '}
                        {tx({ vi: 'SV', en: 'students', zh: '人' })})
                      </button>
                    );
                  })}
                </div>

                {/* Quick Add Group */}
                <details className="rounded-xl border border-slate-200 bg-slate-50 p-2.5">
                  <summary className="cursor-pointer font-bold text-indigo-700">
                    {tx({
                      vi: '+ Thêm Nhóm & Thành viên (dán MSSV, Họ tên)',
                      en: '+ Add Group & Members (paste Student ID, Full Name)',
                      zh: '+ 添加小组与成员（粘贴学号、姓名）',
                    })}
                  </summary>
                  <div className="mt-2.5 space-y-2">
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                      <input
                        value={newGroupName}
                        onChange={(e) => setNewGroupName(e.target.value)}
                        placeholder={tx({
                          vi: 'Tên nhóm (VD: Nhóm 2)',
                          en: 'Group name (e.g. Group 2)',
                          zh: '小组名称（如：第2组）',
                        })}
                        className="h-8 px-2.5 rounded-lg border border-slate-300 bg-white"
                      />
                      <input
                        value={newGroupTopic}
                        onChange={(e) => setNewGroupTopic(e.target.value)}
                        placeholder={tx({
                          vi: 'Đề tài thuyết trình',
                          en: 'Presentation topic',
                          zh: '展示题目',
                        })}
                        className="h-8 px-2.5 rounded-lg border border-slate-300 bg-white"
                      />
                    </div>
                    <textarea
                      rows={3}
                      value={newGroupMembersRaw}
                      onChange={(e) => setNewGroupMembersRaw(e.target.value)}
                      placeholder={tx({
                        vi: 'Mỗi dòng 1 thành viên: MSSV, Họ và Tên\nVD: 217340101, Nguyễn Văn An',
                        en: 'One member per line: Student ID, Full Name\ne.g. 217340101, Alex Nguyen',
                        zh: '每行一名成员：学号, 姓名\n例如：217340101, 张伟',
                      })}
                      className="w-full p-2.5 rounded-lg border border-slate-300 bg-white font-mono text-[11px]"
                    />
                    <button
                      type="button"
                      onClick={handleAddGroup}
                      className="h-8 px-3 rounded-lg bg-indigo-600 text-white font-bold"
                    >
                      {tx({
                        vi: 'Thêm nhóm vào danh sách',
                        en: 'Add group to list',
                        zh: '添加到小组列表',
                      })}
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
                          placeholder={tx({
                            vi: 'Tên nhóm (VD: Nhóm 1)',
                            en: 'Group name (e.g. Group 1)',
                            zh: '小组名称（如：第1组）',
                          })}
                          aria-label={tx({
                            vi: 'Tên nhóm',
                            en: 'Group name',
                            zh: '小组名称',
                          })}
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
                          placeholder={tx({
                            vi: 'Chủ đề thuyết trình',
                            en: 'Presentation topic',
                            zh: '展示主题',
                          })}
                          aria-label={tx({
                            vi: 'Chủ đề thuyết trình',
                            en: 'Presentation topic',
                            zh: '展示主题',
                          })}
                          className="h-8 px-2.5 rounded-lg border border-slate-300 bg-white text-sm font-bold text-ink-800 flex-1 min-w-[180px] focus:border-indigo-500 focus:outline-none"
                        />
                      </div>
                      <p className="text-[11px] text-ink-500">
                        {tx({
                          vi: `${selectedGroupSummary.voteCount} lượt sinh viên cả lớp đã chấm điểm • Sửa tên nhóm/chủ đề trực tiếp rồi bấm Lưu`,
                          en: `${selectedGroupSummary.voteCount} student peer votes submitted • Edit group name/topic inline then click Save`,
                          zh: `已收到 ${selectedGroupSummary.voteCount} 份全班学生互评 • 可直接修改组名/主题并点击保存`,
                        })}
                      </p>
                    </div>
                    <div className="flex items-center gap-2">
                      <div className="px-3 py-1.5 rounded-xl bg-indigo-50 border border-indigo-200 text-right">
                        <div className="text-[10px] font-semibold text-indigo-700">
                          {tx({
                            vi: 'Điểm Nhóm (Hệ 10)',
                            en: 'Group Score (/10)',
                            zh: '小组得分 (10分制)',
                          })}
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
                        title={tx({
                          vi: 'Tự chỉnh sửa, thêm/xóa tiêu chí và trọng số Rubric',
                          en: 'Customize, add/remove rubric criteria and weights',
                          zh: '自定义编辑、增删评分标准及权重',
                        })}
                      >
                        {editingRubric
                          ? tx({
                              vi: 'Đóng sửa Rubric',
                              en: 'Close Rubric Editor',
                              zh: '关闭量规编辑',
                            })
                          : tx({
                              vi: 'Tùy chỉnh Rubric',
                              en: 'Customize Rubric',
                              zh: '自定义量规',
                            })}
                      </button>
                      <button
                        type="button"
                        onClick={() => {
                          if (!draft) return;
                          setDraft({ ...draft, rubric: RUBRIC_4_PRESENTATION });
                          setMessage(
                            tx({
                              vi: 'Đã áp dụng Rubric 4 (5 tiêu chí 15/35/15/25/10%). Bấm "Lưu điểm & Rubric" để lưu phiên.',
                              en: 'Applied Rubric 4 (5 criteria: 15/35/15/25/10%). Click "Save Scores & Rubric" to save the session.',
                              zh: '已应用评分量规 4（5 项标准：15/35/15/25/10%）。请点击“保存评分与量规”以保存场次。',
                            }),
                          );
                        }}
                        className="h-9 px-3 rounded-xl border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs"
                        title={tx({
                          vi: 'Nạp nhanh mẫu Rubric 4 chuẩn (5 tiêu chí)',
                          en: 'Load standard Rubric 4 template (5 criteria)',
                          zh: '快速载入标准量规 4 模板（5 项标准）',
                        })}
                      >
                        {tx({
                          vi: 'Nạp mẫu Rubric 4',
                          en: 'Load Rubric 4',
                          zh: '载入量规 4 模板',
                        })}
                      </button>
                      <button
                        type="button"
                        onClick={() => void handleSaveDraft()}
                        disabled={saving}
                        className="h-9 px-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold inline-flex items-center gap-1.5"
                      >
                        <Save className="w-3.5 h-3.5" />
                        {tx({
                          vi: 'Lưu điểm & Rubric',
                          en: 'Save Scores & Rubric',
                          zh: '保存评分与量规',
                        })}
                      </button>
                    </div>
                  </div>

                  {editingRubric && (
                    <div className="p-3.5 rounded-2xl bg-amber-50/60 border border-amber-200 space-y-3">
                      <div className="flex flex-wrap items-center justify-between gap-2">
                        <div>
                          <div className="font-extrabold text-amber-950">
                            {tx({
                              vi: 'Trình Chỉnh Sửa Rubric Tự Do',
                              en: 'Custom Rubric Editor',
                              zh: '自由量规编辑器',
                            })}
                          </div>
                          <div className="text-[11px] text-amber-800">
                            {tx({
                              vi: 'Tổng điểm tối đa hiện tại:',
                              en: 'Current total max points:',
                              zh: '当前最高总分：',
                            })}{' '}
                            <strong className="font-mono">
                              {draft.rubric
                                .reduce((s, c) => s + (Number(c.maxPoints) || 0), 0)
                                .toFixed(2)}
                              {tx({ vi: 'đ', en: ' pts', zh: ' 分' })}
                            </strong>{' '}
                            •{' '}
                            {tx({
                              vi: 'Sửa tên tiêu chí, trọng số (%) hoặc 4 mức Tốt/Khá/Trung bình/Kém rồi bấm Lưu điểm & Rubric.',
                              en: 'Edit criterion titles, weights (%), or the 4 rating levels, then click Save Scores & Rubric.',
                              zh: '修改标准名称、权重（%）或四个等级描述，然后点击“保存评分与量规”。',
                            })}
                          </div>
                        </div>
                        <button
                          type="button"
                          onClick={() => {
                            const newCrit: PeerCriterion = {
                              id: `crit_${Date.now().toString(36)}`,
                              label: tx({
                                vi: `Tiêu chí ${draft.rubric.length + 1}`,
                                en: `Criterion ${draft.rubric.length + 1}`,
                                zh: `评分标准 ${draft.rubric.length + 1}`,
                              }),
                              weightPct: 20,
                              maxPoints: 2,
                              levels: [
                                {
                                  label: 'Tốt',
                                  percent: 100,
                                  description: tx({
                                    vi: 'Đạt xuất sắc yêu cầu tiêu chí.',
                                    en: 'Exceeds criterion expectations.',
                                    zh: '出色达到标准要求。',
                                  }),
                                },
                                {
                                  label: 'Khá',
                                  percent: 75,
                                  description: tx({
                                    vi: 'Đạt khá tốt, còn vài thiếu sót nhỏ.',
                                    en: 'Meets expectations well with minor gaps.',
                                    zh: '较好达到要求，有少量细节不足。',
                                  }),
                                },
                                {
                                  label: 'Trung bình',
                                  percent: 50,
                                  description: tx({
                                    vi: 'Đạt mức cơ bản.',
                                    en: 'Meets basic expectations.',
                                    zh: '达到基本要求。',
                                  }),
                                },
                                {
                                  label: 'Kém',
                                  percent: 0,
                                  description: tx({
                                    vi: 'Chưa đạt yêu cầu.',
                                    en: 'Does not meet expectations.',
                                    zh: '未达到要求。',
                                  }),
                                },
                              ],
                            };
                            setDraft({ ...draft, rubric: [...draft.rubric, newCrit] });
                          }}
                          className="h-8 px-3 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold inline-flex items-center gap-1"
                        >
                          <Plus className="w-3.5 h-3.5" />{' '}
                          {tx({
                            vi: 'Thêm tiêu chí',
                            en: 'Add criterion',
                            zh: '添加标准',
                          })}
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
                                placeholder={tx({
                                  vi: 'Tên tiêu chí',
                                  en: 'Criterion title',
                                  zh: '评分标准名称',
                                })}
                                className="h-8 px-2.5 rounded-lg border border-slate-300 font-bold text-ink-900 flex-1 min-w-[180px]"
                              />
                              <label className="flex items-center gap-1 text-[11px] text-ink-700 font-semibold">
                                {tx({
                                  vi: 'Trọng số %:',
                                  en: 'Weight %:',
                                  zh: '权重 %：',
                                })}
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
                                {tx({
                                  vi: 'Điểm max:',
                                  en: 'Max pts:',
                                  zh: '最高分：',
                                })}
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
                                  title={tx({
                                    vi: 'Xóa tiêu chí này',
                                    en: 'Delete this criterion',
                                    zh: '删除此标准',
                                  })}
                                >
                                  <Trash2 className="w-4 h-4" />
                                </button>
                              )}
                            </div>

                            {crit.levels && crit.levels.length > 0 && (
                              <details className="text-[11px]">
                                <summary className="cursor-pointer font-semibold text-indigo-700">
                                  {tx({
                                    vi: 'Chỉnh mô tả 4 mức đánh giá (Tốt / Khá / Trung bình / Kém)',
                                    en: 'Edit 4 rating level descriptions (Good / Fair / Average / Poor)',
                                    zh: '编辑 4 个评分等级说明（优秀 / 良好 / 一般 / 较差）',
                                  })}
                                </summary>
                                <div className="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                                  {crit.levels.map((lvl, lIdx) => (
                                    <div key={lvl.label} className="space-y-0.5">
                                      <span className="font-bold text-ink-700">
                                        {getLocalizedLevelLabel(lvl.label)} ({lvl.percent}%):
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
                              {getLocalizedCriterionLabel(crit.criterionId, crit.label)}{' '}
                              <span className="text-ink-500 font-semibold">
                                ({crit.weightPct ? `${crit.weightPct}% • ` : ''}
                                {tx({
                                  vi: `tối đa ${crit.maxPoints}đ`,
                                  en: `max ${crit.maxPoints} pts`,
                                  zh: `满分 ${crit.maxPoints} 分`,
                                })}
                                )
                              </span>
                            </div>
                            <div className="sm:col-span-3 flex items-center gap-1.5">
                              <span className="text-[11px] text-ink-600">
                                {tx({ vi: 'GV:', en: 'Inst:', zh: '教师：' })}
                              </span>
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
                              {tx({
                                vi: 'Lớp TV:',
                                en: 'Class Med:',
                                zh: '班级中位数：',
                              })}{' '}
                              <strong className="font-mono">{crit.classMedian}</strong>
                            </div>
                            <div className="sm:col-span-2 text-right font-mono font-bold text-indigo-700">
                              {tx({
                                vi: 'Gộp:',
                                en: 'Combined:',
                                zh: '综合：',
                              })}{' '}
                              {crit.combinedScore}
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
                                  const localizedLvlDesc = getLocalizedLevelDescription(
                                    crit.criterionId,
                                    lvl.percent,
                                    lvl.description,
                                  );
                                  return (
                                    <button
                                      key={lvl.label}
                                      type="button"
                                      title={localizedLvlDesc}
                                      onClick={() => setCritScore(targetScore)}
                                      className={`px-2.5 py-1.5 rounded-lg border text-left text-[11px] transition ${
                                        isSelected
                                          ? 'bg-indigo-600 text-white border-indigo-700 font-bold shadow-xs'
                                          : 'bg-white text-ink-700 border-slate-200 hover:border-indigo-300'
                                      }`}
                                    >
                                      <div className="flex items-center justify-between gap-1 font-bold">
                                        <span>
                                          {getLocalizedLevelLabel(lvl.label)} ({lvl.percent}%)
                                        </span>
                                        <span className="font-mono">
                                          {targetScore}
                                          {tx({ vi: 'đ', en: 'pt', zh: '分' })}
                                        </span>
                                      </div>
                                    </button>
                                  );
                                })}
                              </div>
                              {activeLevel && (
                                <div className="text-[11px] text-ink-600 bg-white/80 border border-slate-200 rounded-lg px-2.5 py-1.5">
                                  <strong className="text-indigo-700">
                                    {getLocalizedLevelLabel(activeLevel.label)} ({activeLevel.percent}%):
                                  </strong>{' '}
                                  {getLocalizedLevelDescription(
                                    crit.criterionId,
                                    activeLevel.percent,
                                    activeLevel.description,
                                  )}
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
                      <span>
                        {tx({
                          vi: `Thành viên ${selectedGroup.name} (${selectedGroup.members.length} SV) — Bấm để thêm / sửa`,
                          en: `Members of ${selectedGroup.name} (${selectedGroup.members.length}) — Click to add / edit`,
                          zh: `${selectedGroup.name} 成员（${selectedGroup.members.length} 人）— 点击添加/编辑`,
                        })}
                      </span>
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
                            placeholder={tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' })}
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
                            placeholder={tx({
                              vi: 'Họ và Tên sinh viên',
                              en: 'Student Full Name',
                              zh: '学生姓名',
                            })}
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
                            title={tx({
                              vi: 'Xóa thành viên',
                              en: 'Remove member',
                              zh: '移除成员',
                            })}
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
                          <Plus className="w-3.5 h-3.5" />{' '}
                          {tx({
                            vi: 'Thêm 1 thành viên',
                            en: 'Add member',
                            zh: '添加 1 名成员',
                          })}
                        </button>
                        <button
                          type="button"
                          onClick={() => void handleSaveDraft()}
                          disabled={saving}
                          className="h-8 px-3 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-bold inline-flex items-center gap-1"
                        >
                          <Save className="w-3.5 h-3.5" />{' '}
                          {tx({
                            vi: 'Lưu thành viên',
                            en: 'Save members',
                            zh: '保存成员',
                          })}
                        </button>
                      </div>
                    </div>
                  </details>

                  {/* Individual Scores (Anti Free-rider) */}
                  {selectedGroupIndividuals.length > 0 && (
                    <div className="space-y-2 pt-2 border-t border-slate-100">
                      <h4 className="font-bold text-ink-800">
                        {tx({
                          vi: 'Quy đổi Điểm Cá Nhân theo % Đóng Góp Nội Bộ Nhóm',
                          en: 'Individual Score Conversion by Intra-group Contribution %',
                          zh: '按组内贡献度百分比换算个人得分',
                        })}
                      </h4>
                      <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-xs">
                          <thead>
                            <tr className="border-b border-slate-200 text-ink-500">
                              <th className="py-1.5 pr-2">
                                {tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' })}
                              </th>
                              <th className="py-1.5 pr-2">
                                {tx({ vi: 'Họ tên', en: 'Full Name', zh: '姓名' })}
                              </th>
                              <th className="py-1.5 pr-2">
                                {tx({
                                  vi: '% Đóng góp TB',
                                  en: 'Avg Contribution %',
                                  zh: '平均贡献度 %',
                                })}
                              </th>
                              <th className="py-1.5 pr-2">
                                {tx({ vi: 'Hệ số', en: 'Multiplier', zh: '系数' })}
                              </th>
                              <th className="py-1.5 text-right">
                                {tx({
                                  vi: 'Điểm cá nhân',
                                  en: 'Individual Score',
                                  zh: '个人得分',
                                })}
                              </th>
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
                                    (
                                    {tx({
                                      vi: `${row.raterCount} phiếu`,
                                      en: `${row.raterCount} votes`,
                                      zh: `${row.raterCount} 票`,
                                    })}
                                    )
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
                          {tx({
                            vi: `Câu hỏi phản biện từ lớp (${qaList.length})`,
                            en: `Audience Q&A Questions (${qaList.length})`,
                            zh: `班级提问与反驳 (${qaList.length})`,
                          })}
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
                {tx({
                  vi: 'Tạo Phiên Chấm Thuyết Trình Mới',
                  en: 'Create New Presentation Session',
                  zh: '创建新展示评分场次',
                })}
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
                  {tx({ vi: 'Đóng', en: 'Close', zh: '关闭' })}
                </button>
              </div>
            </div>

            <div data-tour="peer-create-info" className="space-y-1">
              <label className="block font-bold text-ink-800">
                {tx({
                  vi: 'Tên phiên / Buổi thuyết trình *',
                  en: 'Session / Presentation Title *',
                  zh: '场次 / 展示名称 *',
                })}
              </label>
              <input
                required
                value={createTitle}
                onChange={(e) => setCreateTitle(e.target.value)}
                placeholder={tx({
                  vi: 'VD: Thuyết trình Chương 3 — Chính sách tiền tệ',
                  en: 'e.g. Chapter 3 Presentation — Monetary Policy',
                  zh: '例如：第 3 章展示 — 货币政策',
                })}
                className="w-full h-9 px-3 rounded-xl border border-slate-300 bg-white font-semibold"
              />
            </div>

            <div className="space-y-1">
              <label className="block font-bold text-ink-800">
                {tx({
                  vi: 'Môn học / Lớp học phần',
                  en: 'Course / Class Section',
                  zh: '课程 / 班级',
                })}
              </label>
              <select
                value={createClassId}
                onChange={(e) => setCreateClassId(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-300 bg-white font-semibold"
              >
                <option value="">
                  {tx({
                    vi: '— Chưa chọn môn / lớp —',
                    en: '— No course / class selected —',
                    zh: '— 未选择课程 / 班级 —',
                  })}
                </option>
                {classes.map((c) => (
                  <option key={c.id} value={c.id}>
                    {c.classCode} — {c.title}
                  </option>
                ))}
              </select>
            </div>

            <div className="grid grid-cols-2 gap-2.5">
              <div className="space-y-1">
                <label className="block font-bold text-ink-800">
                  {tx({
                    vi: 'Tên nhóm đầu tiên',
                    en: 'First group name',
                    zh: '第一组名称',
                  })}
                </label>
                <input
                  value={createGroupName}
                  onChange={(e) => setCreateGroupName(e.target.value)}
                  placeholder={tx({ vi: 'Nhóm 1', en: 'Group 1', zh: '第1组' })}
                  className="w-full h-9 px-3 rounded-xl border border-slate-300 bg-white"
                />
              </div>
              <div className="space-y-1">
                <label className="block font-bold text-ink-800">
                  {tx({
                    vi: 'Chủ đề nhóm 1',
                    en: 'Group 1 topic',
                    zh: '第 1 组主题',
                  })}
                </label>
                <input
                  value={createGroupTopic}
                  onChange={(e) => setCreateGroupTopic(e.target.value)}
                  placeholder={tx({ vi: 'Chủ đề 1', en: 'Topic 1', zh: '主题 1' })}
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
                {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
              </button>
              <button
                type="submit"
                data-tour="peer-create-submit"
                disabled={saving}
                className="h-9 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold"
              >
                {saving
                  ? tx({ vi: 'Đang tạo...', en: 'Creating...', zh: '创建中...' })
                  : tx({
                      vi: 'Tạo phiên (Rubric 4)',
                      en: 'Create Session (Rubric 4)',
                      zh: '创建场次 (量规 4)',
                    })}
              </button>
            </div>
          </form>
        </div>
      )}
    </div>
  );
};
