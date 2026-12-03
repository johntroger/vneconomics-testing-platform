import test from 'node:test';
import assert from 'node:assert/strict';
import {
  DISCUSSION_BOARD_TEMPLATES,
  DISCUSSION_LAYOUT_SPECS,
  DISCUSSION_WALLPAPERS,
  RUBRIC_DISCUSSION_PITCH,
  type DiscussionColumn,
  type DiscussionPitchContribRecord,
  type DiscussionPitchState,
  type DiscussionPitchVoteRecord,
  type DiscussionPost,
} from '../src/types/discussion.ts';
import {
  aggregateDiscussionContributors,
  computeAudienceReviewerBonuses,
  computeColumnPitchResult,
  convertScale10ToProcessBonus,
  detectLinkPlatformBadge,
  extractYouTubeVideoId,
} from '../src/utils/discussionEngine.ts';
import { ADMIN_TAB_REGISTRY, STANDALONE_TOOLS } from '../src/data/adminGuideRegistry.ts';

test('Tab 11. Thảo luận nhóm và đường dẫn /thao-luan-nhom được đăng ký đầy đủ', () => {
  const tab11 = ADMIN_TAB_REGISTRY.find((t) => t.id === 'GROUP_DISCUSSION');
  assert.ok(tab11, 'Thiếu GROUP_DISCUSSION trong ADMIN_TAB_REGISTRY');
  assert.equal(tab11.stepNumber, 11);
  assert.equal(tab11.baseLabel, '11. Thảo luận nhóm');

  const standalone = STANDALONE_TOOLS.find((t) => t.path === '/thao-luan-nhom');
  assert.ok(standalone, 'Thiếu /thao-luan-nhom trong STANDALONE_TOOLS');
});

test('Đầy đủ 4 bố cục Padlet (SHELF, WALL, STREAM, CANVAS) và mẫu kịch bản lớp học', () => {
  assert.deepEqual(
    DISCUSSION_LAYOUT_SPECS.map((s) => s.id),
    ['SHELF', 'WALL', 'STREAM', 'CANVAS'],
  );
  assert.ok(DISCUSSION_WALLPAPERS.length >= 6);
  assert.ok(DISCUSSION_BOARD_TEMPLATES.length >= 5);
});

test('Nhận diện đúng link YouTube, Google Slides, Canva và tính điểm đóng góp thảo luận', () => {
  assert.equal(
    extractYouTubeVideoId('https://www.youtube.com/watch?v=dQw4w9WgXcQ'),
    'dQw4w9WgXcQ',
  );
  assert.equal(extractYouTubeVideoId('https://youtu.be/abcDEF12345'), 'abcDEF12345');
  assert.equal(
    detectLinkPlatformBadge('https://docs.google.com/presentation/d/123'),
    'Google Slides',
  );
  assert.equal(detectLinkPlatformBadge('https://www.canva.com/design/DAFx'), 'Canva Design');

  const samplePosts: DiscussionPost[] = [
    {
      id: 'p1',
      boardId: 'b1',
      columnId: 'c1',
      authorName: 'Nguyễn Minh Anh',
      studentCode: '22000101',
      groupName: 'Nhóm 1',
      authorHash: 'h1',
      title: 'Luận điểm 1',
      content: 'Phân tích thuế carbon',
      cardColor: 'amber',
      mediaKind: 'NONE',
      mediaImage: null,
      linkUrl: null,
      linkLabel: '',
      posX: 50,
      posY: 50,
      isPinned: false,
      approvalStatus: 'APPROVED',
      teacherScore: 9.5,
      teacherStars: 5,
      teacherFeedback: 'Tốt',
      likeCount: 4,
      likeHashes: ['a', 'b', 'c', 'd'],
      comments: [
        {
          id: 'cm1',
          postId: 'p1',
          authorName: 'Lê Bảo',
          studentCode: '22000102',
          groupName: 'Nhóm 2',
          authorHash: 'h2',
          isHost: false,
          content: 'Câu hỏi phản biện hay',
          createdAt: '2026-12-03T00:00:00Z',
        },
      ],
      createdAt: '2026-12-03T00:00:00Z',
      updatedAt: '2026-12-03T00:00:00Z',
    },
    {
      id: 'p_pending',
      boardId: 'b1',
      columnId: 'c1',
      authorName: 'Trần Chờ Duyệt',
      studentCode: '22000199',
      groupName: 'Nhóm 3',
      authorHash: 'h3',
      title: 'Chưa duyệt',
      content: 'Đang chờ',
      cardColor: 'white',
      mediaKind: 'NONE',
      mediaImage: null,
      linkUrl: null,
      linkLabel: '',
      posX: 80,
      posY: 80,
      isPinned: false,
      approvalStatus: 'PENDING',
      teacherScore: null,
      teacherStars: 0,
      teacherFeedback: '',
      likeCount: 0,
      likeHashes: [],
      comments: [],
      createdAt: '2026-12-03T00:00:00Z',
      updatedAt: '2026-12-03T00:00:00Z',
    },
  ];

  const rows = aggregateDiscussionContributors(samplePosts);
  assert.equal(rows.length, 2, 'Chỉ tính bài APPROVED và bình luận từ sinh viên');
  assert.equal(rows[0].studentCode, '22000101');
  assert.equal(rows[0].suggestedBonusPoints, 9.5);
  assert.equal(rows[1].studentCode, '22000102');
  assert.equal(rows[1].commentCount, 1);
  assert.equal(rows[1].suggestedBonusPoints, 0.25);
});

test('Quy đổi điểm Rubric thang 10 -> điểm cộng quá trình (+0.5..+2.0), chia % đóng góp & thưởng lớp (+0.25đ)', () => {
  assert.equal(convertScale10ToProcessBonus(4.5, 2.0), 0);
  assert.equal(convertScale10ToProcessBonus(5.5, 2.0), 0.5);
  assert.equal(convertScale10ToProcessBonus(7.5, 2.0), 1.0);
  assert.equal(convertScale10ToProcessBonus(8.5, 2.0), 1.5);
  assert.equal(convertScale10ToProcessBonus(9.2, 2.0), 2.0);

  const col: DiscussionColumn = {
    id: 'col_g1',
    title: 'Nhóm 1',
    color: 'indigo',
    members: [
      { studentCode: 'SV01', studentName: 'Nguyễn An' },
      { studentCode: 'SV02', studentName: 'Trần Bình' },
    ],
  };

  const pitchState: DiscussionPitchState = {
    activeColumnId: 'col_g1',
    phase: 'REVEALED',
    rubricPreset: 'DISCUSSION_PITCH',
    rubric: RUBRIC_DISCUSSION_PITCH,
    teacherWeight: 70,
    outlierTrim: true,
    enableInternalContrib: true,
    audienceBonusPoints: 0.25,
    timerSeconds: 180,
    timerStartedAt: null,
    completedColumnIds: ['col_g1'],
    teacherScoresByColumn: {
      col_g1: {
        dp_argument: 4.0,
        dp_visual: 1.5,
        dp_delivery: 2.5,
        dp_qa_time: 2.0,
      },
    },
  };

  const votes: DiscussionPitchVoteRecord[] = [
    {
      id: 'v1',
      columnId: 'col_g1',
      voterCode: 'SV03',
      voterName: 'Lê Chi',
      scores: { dp_argument: 3.0, dp_visual: 1.5, dp_delivery: 2.0, dp_qa_time: 1.5 },
      questionText: 'Nhóm giải thích thêm số liệu 2026?',
      createdAt: '2026-12-03T00:00:00Z',
    },
    {
      id: 'v_self',
      columnId: 'col_g1',
      voterCode: 'SV01',
      voterName: 'Nguyễn An',
      scores: { dp_argument: 4.0, dp_visual: 1.5, dp_delivery: 2.5, dp_qa_time: 2.0 },
      createdAt: '2026-12-03T00:00:00Z',
    },
  ];

  const contribs: DiscussionPitchContribRecord[] = [
    {
      id: 'c1',
      columnId: 'col_g1',
      raterCode: 'SV01',
      allocations: { SV01: 70, SV02: 30 },
      createdAt: '2026-12-03T00:00:00Z',
    },
  ];

  const res = computeColumnPitchResult(col, [], pitchState, votes, contribs, 2.0);
  assert.ok(res.summary.scale10Score >= 9.0);
  assert.equal(res.groupBaseBonus, 2.0);
  assert.equal(res.memberResults.length, 2);
  // SV01 (70% vs 50% equal) gets capped multiplier 1.25 -> capped at 2.0; SV02 (30% -> 0.6) gets 1.25
  assert.equal(res.memberResults[0].bonusPoints, 2.0);
  assert.equal(res.memberResults[1].bonusPoints, 1.25);

  const aud = computeAudienceReviewerBonuses(votes, [], [col], 0.25);
  assert.equal(aud.length, 1, 'Không thưởng SV01 tự chấm nhóm mình, chỉ thưởng SV03');
  assert.equal(aud[0].studentCode, 'SV03');
  assert.equal(aud[0].questionsAsked, 1);
  assert.equal(aud[0].suggestedBonus, 0.25);
});
