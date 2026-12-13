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
import { useTranslation } from '../../i18n';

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
  const { tx } = useTranslation();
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
          {tx({
            vi: '1. Kahoot Live Arena (Soạn đề & Thi đua)',
            en: '1. Kahoot Live Arena (Author & Host)',
            zh: '1. Kahoot 实时竞赛（出题与主持）',
          })}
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
          🎯{' '}
          {tx({
            vi: '2. Gọi tên & Chia nhóm (Minigame)',
            en: '2. Spinner & Team Picker (Minigame)',
            zh: '2. 随机点名与分组（课堂小游戏）',
          })}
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
          {tx({
            vi: '3. Quick Poll Tools (Khảo sát Live)',
            en: '3. Quick Poll Tools (Live Surveys)',
            zh: '3. 快速投票工具（实时调研）',
          })}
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
          🏆 {tx({ vi: '4. Sổ Điểm Lớp', en: '4. Class Points', zh: '4. 课堂积分榜' })}{' '}
          {isDemoMode ? '🔒' : ''}
        </button>
      </div>

      {liveGameSubTab === 'CLASS_POINTS' ? (
        <Suspense
          fallback={
            <div className="p-6 text-center text-xs text-ink-500">
              {tx({
                vi: 'Đang tải Sổ Điểm Lớp...',
                en: 'Loading Class Points...',
                zh: '正在加载课堂积分榜...',
              })}
            </div>
          }
        >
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
        <Suspense
          fallback={
            <div className="p-6 text-center text-xs text-ink-500">
              {tx({
                vi: 'Đang tải Quick Poll...',
                en: 'Loading Quick Poll...',
                zh: '正在加载快速投票...',
              })}
            </div>
          }
        >
          <QuickPollHubPanel isAdminEmbedded />
        </Suspense>
      ) : liveGameSubTab === 'MINIGAME' ? (
        <Suspense
          fallback={
            <div className="p-6 text-center text-xs text-ink-500">
              {tx({
                vi: 'Đang tải Kho Minigame...',
                en: 'Loading Minigame Hub...',
                zh: '正在加载小游戏中心...',
              })}
            </div>
          }
        >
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
                    <BookOpen className="w-3.5 h-3.5" />{' '}
                    {tx({
                      vi: 'Mở nhanh từ Học phần đang chọn',
                      en: 'Quick Launch from Selected Course',
                      zh: '从当前课程快速启动',
                    })}
                  </div>
                  <div className="font-extrabold text-sm text-ink-900 mt-0.5">
                    {selectedCourse.code} — {selectedCourse.name} ({courseQuestions.length}{' '}
                    {tx({ vi: 'câu', en: 'Q', zh: '题' })})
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
                    <Play className="w-3.5 h-3.5 fill-current" />{' '}
                    {tx({
                      vi: 'Bốc nhanh & Mở phòng',
                      en: 'Quick Pick & Host',
                      zh: '快速抽题并开房',
                    })}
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
                    <Edit3 className="w-3.5 h-3.5" />{' '}
                    {tx({
                      vi: 'Nạp vào Studio',
                      en: 'Load into Studio',
                      zh: '导入工作台',
                    })}
                  </button>
                </div>
              </div>

              {selectedExam && examScopedQuestions.length > 0 && (
                <div className="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col justify-between gap-3">
                  <div>
                    <div className="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                      {tx({
                        vi: 'Ôn tập theo Ma trận Đề thi đang chọn',
                        en: 'Review from Selected Exam Matrix',
                        zh: '按当前试卷矩阵复习',
                      })}
                    </div>
                    <div className="font-extrabold text-sm text-ink-900 mt-0.5">
                      {selectedExam.title} ({examScopedQuestions.length}{' '}
                      {tx({
                        vi: 'câu theo ma trận',
                        en: 'matrix questions',
                        zh: '道矩阵试题',
                      })}
                      )
                    </div>
                  </div>
                  <div className="flex flex-wrap items-center gap-2">
                    <button
                      type="button"
                      onClick={() =>
                        onOpenGameModal({
                          title: `${tx({ vi: 'Ôn tập', en: 'Review', zh: '复习' })}: ${selectedExam.title}`,
                          courseId: selectedExam.courseId,
                          questions: examScopedQuestions,
                        })
                      }
                      className="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs flex items-center justify-center gap-1.5"
                    >
                      <Play className="w-3.5 h-3.5 fill-current" />{' '}
                      {tx({
                        vi: 'Mở Game theo Đề thi',
                        en: 'Host Exam Review Game',
                        zh: '按试卷开启竞赛',
                      })}
                    </button>
                    <button
                      type="button"
                      onClick={() =>
                        setLocalStudioDeck({
                          title: `${tx({ vi: 'Ôn tập', en: 'Review', zh: '复习' })}: ${selectedExam.title}`,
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
                      <Edit3 className="w-3.5 h-3.5" />{' '}
                      {tx({
                        vi: 'Nạp vào Studio',
                        en: 'Load into Studio',
                        zh: '导入工作台',
                      })}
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
