import React, { Suspense, lazy, useEffect } from 'react';
import { BrowserRouter, Navigate, Route, Routes, useLocation } from 'react-router-dom';
import { AppErrorBoundary } from './components/common/AppErrorBoundary';
import { LanguageProvider, useTranslation } from './i18n';
import { trackPageView } from './utils/analytics';

const ExamScopeLayout = lazy(() =>
  import('./components/common/ExamScopeLayout').then((m) => ({
    default: m.ExamScopeLayout,
  })),
);
const HomePortalPage = lazy(() =>
  import('./pages/HomePortalPage').then((m) => ({ default: m.HomePortalPage })),
);
const AdminDashboardPage = lazy(() =>
  import('./pages/AdminDashboardPage').then((m) => ({ default: m.AdminDashboardPage })),
);
const ExamLobbyPage = lazy(() =>
  import('./pages/ExamLobbyPage').then((m) => ({ default: m.ExamLobbyPage })),
);
const ExamResultPage = lazy(() =>
  import('./pages/ExamResultPage').then((m) => ({ default: m.ExamResultPage })),
);
const ExamTakePage = lazy(() =>
  import('./pages/ExamTakePage').then((m) => ({ default: m.ExamTakePage })),
);
const GameHostPage = lazy(() =>
  import('./pages/GameHostPage').then((m) => ({ default: m.GameHostPage })),
);
const GameJoinPage = lazy(() =>
  import('./pages/GameJoinPage').then((m) => ({ default: m.GameJoinPage })),
);
const GamePlayPage = lazy(() =>
  import('./pages/GamePlayPage').then((m) => ({ default: m.GamePlayPage })),
);
const KahootStudioPage = lazy(() =>
  import('./pages/KahootStudioPage').then((m) => ({ default: m.KahootStudioPage })),
);
const InstructorGuidePage = lazy(() =>
  import('./pages/InstructorGuidePage').then((m) => ({ default: m.InstructorGuidePage })),
);
const AttendanceCheckInPage = lazy(() =>
  import('./pages/AttendanceCheckInPage').then((m) => ({ default: m.AttendanceCheckInPage })),
);
const MinigameHubPage = lazy(() =>
  import('./pages/MinigameHubPage').then((m) => ({ default: m.MinigameHubPage })),
);
const MinigameStageLayout = lazy(() =>
  import('./minigames/MinigameStageLayout').then((m) => ({ default: m.MinigameStageLayout })),
);
const QuickPollHubPage = lazy(() =>
  import('./pages/QuickPollHubPage').then((m) => ({ default: m.QuickPollHubPage })),
);
const PollHostPage = lazy(() =>
  import('./pages/PollHostPage').then((m) => ({ default: m.PollHostPage })),
);
const PollVotePage = lazy(() =>
  import('./pages/PollVotePage').then((m) => ({ default: m.PollVotePage })),
);
const StudentPassportPage = lazy(() =>
  import('./pages/StudentPassportPage').then((m) => ({ default: m.StudentPassportPage })),
);
const PeerReviewPage = lazy(() =>
  import('./pages/PeerReviewPage').then((m) => ({ default: m.PeerReviewPage })),
);
const PresentationGradingPage = lazy(() =>
  import('./pages/PresentationGradingPage').then((m) => ({
    default: m.PresentationGradingPage,
  })),
);
const GroupDiscussionPage = lazy(() =>
  import('./pages/GroupDiscussionPage').then((m) => ({
    default: m.GroupDiscussionPage,
  })),
);
const LmsPortalPage = lazy(() =>
  import('./pages/LmsPortalPage').then((m) => ({
    default: m.LmsPortalPage,
  })),
);
const VerifyCredentialPage = lazy(() =>
  import('./pages/VerifyCredentialPage').then((m) => ({
    default: m.VerifyCredentialPage,
  })),
);
const FounderPage = lazy(() =>
  import('./pages/FounderPage').then((m) => ({
    default: m.FounderPage,
  })),
);
const InstructorProfilePage = lazy(() =>
  import('./pages/InstructorProfilePage').then((m) => ({
    default: m.InstructorProfilePage,
  })),
);
const StudentProfilePage = lazy(() =>
  import('./pages/StudentProfilePage').then((m) => ({
    default: m.StudentProfilePage,
  })),
);

const RouteLoadingFallback: React.FC = () => {
  const { t } = useTranslation();
  return (
    <div className="min-h-screen bg-surface-100 flex items-center justify-center p-6">
      <div className="flex items-center gap-3 px-4 py-3 rounded-xl bg-white border border-slate-200 shadow-sm text-xs font-semibold text-ink-700">
        <span className="w-4 h-4 rounded-full border-2 border-brand-600 border-t-transparent animate-spin" />
        <span>{t('common.loadingUi')}</span>
      </div>
    </div>
  );
};

const PageViewTracker: React.FC = () => {
  const { pathname, search } = useLocation();

  useEffect(() => {
    trackPageView(`${pathname}${search}`);
  }, [pathname, search]);

  return null;
};

export const App: React.FC = () => {
  return (
    <LanguageProvider>
      <BrowserRouter>
        <PageViewTracker />
        <AppErrorBoundary>
          <Suspense fallback={<RouteLoadingFallback />}>
          <Routes>
            {/* Routes that depend on ExamProvider (lazy-loaded & scoped) */}
            <Route element={<ExamScopeLayout />}>
              <Route path="/" element={<HomePortalPage />} />
              <Route path="/exam/:examId/lobby" element={<ExamLobbyPage />} />
              <Route path="/exam/:examId/take" element={<ExamTakePage />} />
              <Route path="/exam/:examId/result" element={<ExamResultPage />} />
              <Route path="/admin" element={<AdminDashboardPage />} />
              <Route path="/kahoot" element={<KahootStudioPage />} />
              <Route path="/minigame" element={<MinigameHubPage />} />
              <Route path="/minigame/:gameId" element={<MinigameStageLayout />} />
              <Route path="/cham-thuyet-trinh" element={<PresentationGradingPage />} />
            </Route>

            {/* Lightweight standalone routes (0 ExamProvider overhead, 0 seed data, 0 startup health pings) */}
            <Route path="/play" element={<GameJoinPage />} />
            <Route path="/play/:pin" element={<GameJoinPage />} />
            <Route path="/game/host/:sessionId" element={<GameHostPage />} />
            <Route path="/game/play/:sessionId" element={<GamePlayPage />} />
            <Route path="/attend" element={<AttendanceCheckInPage />} />
            <Route path="/attend/:pin" element={<AttendanceCheckInPage />} />
            <Route path="/poll" element={<QuickPollHubPage />} />
            <Route path="/poll/host/:sessionId" element={<PollHostPage />} />
            <Route path="/vote" element={<PollVotePage />} />
            <Route path="/vote/:pin" element={<PollVotePage />} />
            <Route path="/peer" element={<PeerReviewPage />} />
            <Route path="/peer/:pin" element={<PeerReviewPage />} />
            <Route path="/thao-luan-nhom" element={<GroupDiscussionPage />} />
            <Route path="/thao-luan-nhom/:pin" element={<GroupDiscussionPage />} />
            <Route path="/lms" element={<LmsPortalPage />} />
            <Route path="/lms/:joinCode" element={<LmsPortalPage />} />
            <Route path="/verify" element={<VerifyCredentialPage />} />
            <Route path="/verify/:code" element={<VerifyCredentialPage />} />
            <Route path="/on-tap" element={<Navigate to="/lms" replace />} />
            <Route path="/tra-cuu" element={<StudentPassportPage />} />
            <Route path="/passport" element={<Navigate to="/tra-cuu" replace />} />
            <Route path="/huong-dan" element={<InstructorGuidePage />} />
            <Route path="/guide" element={<Navigate to="/huong-dan" replace />} />
            <Route path="/founder" element={<FounderPage />} />
            <Route path="/gioi-thieu" element={<Navigate to="/founder" replace />} />
            <Route path="/gv/:username" element={<InstructorProfilePage />} />
            <Route path="/sv/:username" element={<StudentProfilePage />} />
            <Route path="*" element={<Navigate to="/" replace />} />
          </Routes>
        </Suspense>
      </AppErrorBoundary>
    </BrowserRouter>
    </LanguageProvider>
  );
};

export default App;
