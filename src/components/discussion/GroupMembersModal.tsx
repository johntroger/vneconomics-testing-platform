import React, { useMemo, useState } from 'react';
import { Check, Plus, Search, Trash2, Users, X } from 'lucide-react';
import type { AttendanceClass } from '../../types/attendance';
import type {
  DiscussionColumn,
  DiscussionGroupMember,
  DiscussionPost,
} from '../../types/discussion';
import { collectColumnMembers } from '../../utils/discussionEngine';

interface GroupMembersModalProps {
  column: DiscussionColumn;
  posts: DiscussionPost[];
  linkedClass: AttendanceClass | null;
  canEdit: boolean;
  onSave: (columnId: string, members: DiscussionGroupMember[]) => Promise<void>;
  onClose: () => void;
}

export const GroupMembersModal: React.FC<GroupMembersModalProps> = ({
  column,
  posts,
  linkedClass,
  canEdit,
  onSave,
  onClose,
}) => {
  const [members, setMembers] = useState<DiscussionGroupMember[]>(() =>
    collectColumnMembers(column, posts),
  );
  const [newCode, setNewCode] = useState('');
  const [newName, setNewName] = useState('');
  const [rosterSearch, setRosterSearch] = useState('');
  const [saving, setSaving] = useState(false);

  const memberCodeSet = useMemo(
    () => new Set(members.map((m) => m.studentCode.trim().toUpperCase()).filter(Boolean)),
    [members],
  );

  const filteredRoster = useMemo(() => {
    if (!linkedClass?.rosterEntries) return [];
    const q = rosterSearch.trim().toLowerCase();
    return linkedClass.rosterEntries.filter((st) => {
      if (!q) return true;
      const fullName = `${st.lastName} ${st.firstName}`.trim();
      return `${st.studentCode} ${fullName}`.toLowerCase().includes(q);
    });
  }, [linkedClass, rosterSearch]);

  const handleAddManual = (e: React.FormEvent) => {
    e.preventDefault();
    const code = newCode.trim().toUpperCase();
    const name = newName.trim();
    if (!code && !name) return;
    if (code && memberCodeSet.has(code)) {
      setNewCode('');
      setNewName('');
      return;
    }
    setMembers((prev) => [...prev, { studentCode: code, studentName: name || code }]);
    setNewCode('');
    setNewName('');
  };

  const toggleRosterStudent = (codeRaw: string, nameRaw: string) => {
    const code = codeRaw.trim().toUpperCase();
    if (!code) return;
    if (memberCodeSet.has(code)) {
      setMembers((prev) => prev.filter((m) => m.studentCode.trim().toUpperCase() !== code));
    } else {
      setMembers((prev) => [...prev, { studentCode: code, studentName: nameRaw.trim() || code }]);
    }
  };

  const handleSave = async () => {
    setSaving(true);
    await onSave(column.id, members);
    setSaving(false);
    onClose();
  };

  return (
    <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 overflow-y-auto">
      <div className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto p-5 sm:p-6 space-y-4">
        <div className="flex items-center justify-between gap-2">
          <div className="flex items-center gap-2 min-w-0">
            <Users className="w-5 h-5 text-brand-600 shrink-0" />
            <h3 className="text-sm sm:text-base font-extrabold text-ink-900 truncate">
              Thành viên {column.title} ({members.length})
            </h3>
          </div>
          <button
            type="button"
            onClick={onClose}
            className="p-1.5 rounded-xl hover:bg-slate-100 text-ink-500"
          >
            <X className="w-4 h-4" />
          </button>
        </div>

        <p className="text-xs text-ink-600 leading-relaxed">
          Chỉ cần 1 bạn đại diện đăng bài lên bảng, cả nhóm vẫn được ghi nhận đầy đủ MSSV tại đây để nhận điểm thuyết trình &amp; đánh giá % đóng góp nội bộ.
        </p>

        {/* Current Members */}
        <div className="rounded-2xl border border-slate-200 bg-slate-50 p-3 space-y-2 max-h-48 overflow-y-auto">
          {members.length === 0 ? (
            <p className="text-xs text-ink-400 text-center py-3">
              Chưa có thành viên nào có MSSV trong nhóm này.
            </p>
          ) : (
            members.map((m, idx) => (
              <div
                key={`${m.studentCode}_${idx}`}
                className="flex items-center justify-between gap-2 bg-white rounded-xl px-3 py-2 border border-slate-200/80 text-xs"
              >
                <div className="flex items-center gap-2 min-w-0">
                  <span className="font-mono font-bold text-brand-700 shrink-0">
                    {m.studentCode || 'Chưa MSSV'}
                  </span>
                  <span className="font-bold text-ink-900 truncate">{m.studentName}</span>
                </div>
                {canEdit && (
                  <button
                    type="button"
                    onClick={() => setMembers((prev) => prev.filter((_, i) => i !== idx))}
                    className="p-1 text-ink-400 hover:text-rose-600"
                  >
                    <Trash2 className="w-3.5 h-3.5" />
                  </button>
                )}
              </div>
            ))
          )}
        </div>

        {/* Manual Quick Add */}
        {canEdit && (
          <form onSubmit={handleAddManual} className="flex flex-wrap sm:flex-nowrap items-center gap-2">
            <input
              type="text"
              value={newCode}
              onChange={(e) => setNewCode(e.target.value)}
              placeholder="MSSV (VD: 22000105)"
              className="w-36 h-9 px-3 rounded-xl border border-slate-200 text-xs font-mono font-bold"
            />
            <input
              type="text"
              value={newName}
              onChange={(e) => setNewName(e.target.value)}
              placeholder="Họ và tên thành viên"
              className="flex-1 min-w-[140px] h-9 px-3 rounded-xl border border-slate-200 text-xs font-semibold"
            />
            <button
              type="submit"
              className="h-9 px-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold inline-flex items-center gap-1 shrink-0"
            >
              <Plus className="w-3.5 h-3.5" /> Thêm
            </button>
          </form>
        )}

        {/* Quick Pick from Linked Class Roster */}
        {canEdit && linkedClass && linkedClass.rosterEntries.length > 0 && (
          <div className="space-y-2 pt-1 border-t border-slate-100">
            <div className="flex items-center justify-between gap-2">
              <span className="text-xs font-extrabold text-ink-800">
                Chọn nhanh từ Lớp {linkedClass.classCode}
              </span>
              <div className="relative">
                <Search className="w-3 h-3 text-ink-400 absolute left-2.5 top-1/2 -translate-y-1/2" />
                <input
                  type="text"
                  value={rosterSearch}
                  onChange={(e) => setRosterSearch(e.target.value)}
                  placeholder="Tìm tên / MSSV..."
                  className="h-7 pl-7 pr-2.5 w-40 rounded-lg border border-slate-200 text-[11px]"
                />
              </div>
            </div>
            <div className="max-h-40 overflow-y-auto grid grid-cols-1 sm:grid-cols-2 gap-1.5">
              {filteredRoster.slice(0, 60).map((st) => {
                const fullName = `${st.lastName} ${st.firstName}`.trim();
                const checked = memberCodeSet.has(st.studentCode.trim().toUpperCase());
                return (
                  <button
                    key={st.studentCode}
                    type="button"
                    onClick={() => toggleRosterStudent(st.studentCode, fullName)}
                    className={`px-2.5 py-1.5 rounded-xl border text-left text-[11px] flex items-center justify-between gap-1.5 transition ${
                      checked
                        ? 'bg-emerald-50 border-emerald-300 text-emerald-900 font-bold'
                        : 'bg-white border-slate-200 text-ink-700 hover:bg-slate-50'
                    }`}
                  >
                    <span className="truncate">
                      <span className="font-mono">{st.studentCode}</span> • {fullName}
                    </span>
                    {checked && <Check className="w-3.5 h-3.5 text-emerald-600 shrink-0" />}
                  </button>
                );
              })}
            </div>
          </div>
        )}

        <div className="flex justify-end gap-2 pt-2">
          <button
            type="button"
            onClick={onClose}
            className="h-9 px-4 rounded-xl border border-slate-200 text-xs font-bold text-ink-700"
          >
            Đóng
          </button>
          {canEdit && (
            <button
              type="button"
              disabled={saving}
              onClick={() => void handleSave()}
              className="h-9 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-xs font-extrabold"
            >
              {saving ? 'Đang lưu...' : 'Lưu thành viên nhóm'}
            </button>
          )}
        </div>
      </div>
    </div>
  );
};
