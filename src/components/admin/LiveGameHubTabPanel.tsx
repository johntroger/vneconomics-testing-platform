import React, { Suspense, lazy, useMemo, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { BarChart3, BookOpen, Edit3, Gamepad2, Play } from 'lucide-react';
import type { Course, Exam, InstructorUser, Question } from '../../types/exam';
import type { GameQuestionSnapshot } from '../../types/game';
import {
  buildGameQuestionsSnapshot,
  selectQuestionsForExam,
} from '../../utils/gameSnapshotBuilder';
import { KahootStudioPanel } from '../game/KahootStudioPanel';

const ClassPointsTabPanel = lazy(() =>
  import('./ClassPointsTabPanel').then((m) => ({
    default: m.ClassPointsTabPanel,
  })),
);
const MinigameHubPanel = lazy(() =>
  import('./MinigameHubPanel').then((m) => ({
    default: m.MinigameHubPanel,
  })),
);
const QuickPollHubPanel = lazy(() =>
  import('../poll/QuickPollHubPanel').then((m) => ({
    default: m.QuickPollHubPanel,
  })),
);

interface LiveGameHubTabPanelProps {
  courses?: Course[];
  exams: Exam[];
  allQuestions?: Question[];
  selectedCourse?: Course;
  selectedExam?: Exam;
  courseQuestions: Question[];
  isDemoMode: boolean;
  instructorUser: InstructorUser | null;
  onRequireOfficialLogin: () => void;
  onOpenGameModal: (config: {
    title: string;
    courseId?: string;
    questions: Question[];
  }) => void;
  onSaveToCourseBank?: (
    courseId: string,
    chapterName: string,
    questions: Question[],
  ) => void;
  onCreateCourseQuick?: (code: string, name: string) => Promise<Course | null>;
  onToast?: (msg: string) => void;
  studioInitialDeck?: {
    title: string;
    courseId?: string;
    questions: GameQuestionSnapshot[];
  } | null;
}

export const LiveGameHubTabPanel: React.FC<LiveGameHubTabPanelProps> = ({
  courses = [],
  exams,
  allQuestions = [],
  selectedCourse,
  selectedExam,
  courseQuestions,
  isDemoMode,
  instructorUser,
  onRequireOfficialLogin,
  onOpenGameModal,
  onSaveToCourseBank,
  onCreateCourseQuick,
  onToast,
  studioInitialDeck,
}) => {
  const [searchParams] = useSearchParams();
  const [liveGameSubTab, setLiveGameSubTab] = useState<
    'KAHOOT' | 'MINIGAME' | 'POLL' | 'CLASS_POINTS'
  >(() => {
    const sub = searchParams.get('sub');
    if (sub === 'POLL') return 'POLL';
    if (sub === 'MINIGAME') return 'MINIGAME';
    if (sub === 'CLASS_POINTS') return 'CLASS_POINTS';
    return 'KAHOOT';
  });

  const [localStudioDeck, setLocalStudioDeck] = useState<{
    title: string;
    courseId?: string;
    questions: GameQuestionSnapshot[];
  } | null>(null);

  const examScopedQuestions = useMemo(
    () =>
      selectedExam
        ? selectQuestionsForExam(selectedExam, courseQuestions)
        : [],
    [selectedExam, courseQuestions],
  );

  const effectiveStudioDeck = localStudioDeck ?? studioInitialDeck ?? null;

  return (
    <div className="bg-white rounded-2xl border border-slate-200 shadow-card p-4 sm:p-6 space-y-5">
      {/* 4 Sub-tabs inside Tab 7 */}
      <div className="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3">
        <button
          type="button"
          data-tour="livegame-sub-kahoot"
          onClick={() => setLiveGameSubTab('KAHOOT')}
          className={`px-4 py-2 rounded-xl text-xs font-extrabold flex items-center gap-1.5 transition ${
            liveGameSubTab === 'KAHOOT'
              ? 'bg-indigo-600 text-white shadow-sm'
              : 'bg-slate-100 text-ink-700 hover:bg-slate-200'
          }`}
        >
          <Gamepad2 className="w-4 h-4" />
          1. Kahoot Live Arena (Soạn đề &amp; Thi đua)
        </button>
        <button
          type="button"
          data-tour="livegame-sub-minigame"
          onClick={() => setLiveGameSubTab('MINIGAME')}
          className={`px-4 py-2 rounded-xl text-xs font-extrabold flex items-center gap-1.5 transition ${
            liveGameSubTab === 'MINIGAME'
              ? 'bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-sm'
              : 'bg-slate-100 text-ink-700 hover:bg-slate-200'
          }`}
        >
          🎯 2. Gọi tên &amp; Chia nhóm (Minigame)
        </button>
        <button
          type="button"
          data-tour="livegame-sub-poll"
          onClick={() => setLiveGameSubTab('POLL')}
          className={`px-4 py-2 rounded-xl text-xs font-extrabold flex items-center gap-1.5 transition ${
            liveGameSubTab === 'POLL'
              ? 'bg-gradient-to-r from-cyan-600 to-teal-600 text-white shadow-sm'
              : 'bg-slate-100 text-ink-700 hover:bg-slate-200'
          }`}
        >
          <BarChart3 className="w-4 h-4" />
          3. Quick Poll Tools (Khảo sát Live)
        </button>
        <button
          type="button"
          data-tour="livegame-sub-classpoints"
          onClick={() => setLiveGameSubTab('CLASS_POINTS')}
          className={`px-4 py-2 rounded-xl text-xs font-extrabold flex items-center gap-1.5 transition ${
            liveGameSubTab === 'CLASS_POINTS'
              ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-sm'
              : 'bg-slate-100 text-ink-700 hover:bg-slate-200'
          }`}
        >
          🏆 4. Sổ Điểm Lớp {isDemoMode ? '🔒' : ''}
        </button>
      </div>

      {liveGameSubTab === 'CLASS_POINTS' ? (
        <Suspense fallback={<div className="p-6 text-center text-xs text-ink-500">Đang tải Sổ Điểm Lớp...</div>}>
          <ClassPointsTabPanel
            isOfficial={!isDemoMode}
            instructorName={instructorUser?.name ?? ''}
            onRequireOfficialLogin={onRequireOfficialLogin}
            onPlayMinigameWithClass={async (cls) => {
              const [{ fetchClassPointsSummary }, { buildMinigameStoreFromFixedClass, readMinigameStore, writeMinigameStore }] = await Promise.all([
                import('../../services/classPointsApi'),
                import('../../minigames/rosterStorage'),
              ]);
              const sumRes = await fetchClassPointsSummary(cls.id);
              const nextStore = buildMinigameStoreFromFixedClass(
                cls,
                sumRes.ok && sumRes.data ? sumRes.data.students : [],
                readMinigameStore(),
              );
              writeMinigameStore(nextStore);
              setLiveGameSubTab('MINIGAME');
            }}
          />
        </Suspense>
      ) : liveGameSubTab === 'POLL' ? (
        <Suspense fallback={<div className="p-6 text-center text-xs text-ink-500">Đang tải Quick Poll...</div>}>
          <QuickPollHubPanel isAdminEmbedded />
        </Suspense>
      ) : liveGameSubTab === 'MINIGAME' ? (
        <Suspense fallback={<div className="p-6 text-center text-xs text-ink-500">Đang tải Kho Minigame...</div>}>
          <MinigameHubPanel
            exams={exams}
            returnSource="admin"
            isOfficial={!isDemoMode}
            onRequireOfficialLogin={onRequireOfficialLogin}
            onOpenClassPointsTab={() => setLiveGameSubTab('CLASS_POINTS')}
          />
        </Suspense>
      ) : (
        <div data-tour="livegame-kahoot-workspace" className="space-y-5">
          {/* Quick-Launch Shortcuts from Current Course / Exam when available */}
          {selectedCourse && courseQuestions.length > 0 && (
            <div data-tour="livegame-quick-launch" className="grid grid-cols-1 md:grid-cols-2 gap-3">
              <div className="p-4 rounded-2xl border border-indigo-200 bg-gradient-to-br from-indigo-50/80 to-white flex flex-col justify-between gap-3">
                <div>
                  <div className="text-[11px] font-bold uppercase tracking-wider text-indigo-600 flex items-center gap-1">
                    <BookOpen className="w-3.5 h-3.5" /> Mở nhanh từ Học phần đang chọn
                  </div>
                  <div className="font-extrabold text-sm text-ink-900 mt-0.5">
                    {selectedCourse.code} — {selectedCourse.name} ({courseQuestions.length} câu)
                  </div>
                </div>
                <div className="flex flex-wrap items-center gap-2">
                  <button
                    type="button"
                    onClick={() =>
                      onOpenGameModal({
                        title: `Live Game: ${selectedCourse.name}`,
                        courseId: selectedCourse.id,
                        questions: courseQuestions,
                      })
                    }
                    className="flex-1 py-2 px-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs flex items-center justify-center gap-1.5 shadow-sm"
                  >
                    <Play className="w-3.5 h-3.5 fill-current" /> Bốc nhanh &amp; Mở phòng
                  </button>
                  <button
                    type="button"
                    onClick={() =>
                      setLocalStudioDeck({
                        title: `Kahoot: ${selectedCourse.name}`,
                        courseId: selectedCourse.id,
                        questions: buildGameQuestionsSnapshot(courseQuestions, {
                          flattenTrueFalse: true,
                          defaultTimeSec: 20,
                          doubleFinalQuestion: false,
                          maxQuestions: 20,
                        }),
                      })
                    }
                    className="py-2 px-3 rounded-xl border border-indigo-200 bg-white hover:bg-indigo-50 text-indigo-700 font-bold text-xs flex items-center gap-1"
                  >
                    <Edit3 className="w-3.5 h-3.5" /> Nạp vào Studio
                  </button>
                </div>
              </div>

              {selectedExam && examScopedQuestions.length > 0 && (
                <div className="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col justify-between gap-3">
                  <div>
                    <div className="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                      Ôn tập theo Ma trận Đề thi đang chọn
                    </div>
                    <div className="font-extrabold text-sm text-ink-900 mt-0.5">
                      {selectedExam.title} ({examScopedQuestions.length} câu theo ma trận)
                    </div>
                  </div>
                  <div className="flex flex-wrap items-center gap-2">
                    <button
                      type="button"
                      onClick={() =>
                        onOpenGameModal({
                          title: `Ôn tập: ${selectedExam.title}`,
                          courseId: selectedExam.courseId,
                          questions: examScopedQuestions,
                        })
                      }
                      className="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs flex items-center justify-center gap-1.5"
                    >
                      <Play className="w-3.5 h-3.5 fill-current" /> Mở Game theo Đề thi
                    </button>
                    <button
                      type="button"
                      onClick={() =>
                        setLocalStudioDeck({
                          title: `Ôn tập: ${selectedExam.title}`,
                          courseId: selectedExam.courseId,
                          questions: buildGameQuestionsSnapshot(examScopedQuestions, {
                            flattenTrueFalse: true,
                            defaultTimeSec: 20,
                            doubleFinalQuestion: false,
                          }),
                        })
                      }
                      className="py-2 px-3 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-ink-700 font-bold text-xs flex items-center gap-1"
                    >
                      <Edit3 className="w-3.5 h-3.5" /> Nạp vào Studio
                    </button>
                  </div>
                </div>
              )}
            </div>
          )}

          {/* Full Standalone & Integrated Kahoot Studio */}
          <KahootStudioPanel
            courses={courses}
            exams={exams}
            allQuestions={allQuestions}
            selectedCourse={selectedCourse}
            selectedExam={selectedExam}
            isOfficialInstructor={!isDemoMode}
            onRequireOfficialLogin={onRequireOfficialLogin}
            onSaveToCourseBank={onSaveToCourseBank}
            onCreateCourseQuick={onCreateCourseQuick}
            onToast={onToast}
            initialDeck={effectiveStudioDeck}
          />
        </div>
      )}
    </div>
  );
};
