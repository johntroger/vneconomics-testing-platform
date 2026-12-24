import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { Loader2, Lock, LogIn, MessageSquareHeart, Star, Trash2 } from 'lucide-react';
import { useTranslation } from '../../i18n';
import type { LmsCourseReview, LmsCourseReviewSummary, LmsStudentUser } from '../../types/lms';
import {
  deleteCourseReview,
  fetchCourseReviews,
  isDemoStudentSession,
  saveCourseReview,
} from '../../services/lmsApi';

interface LmsCourseReviewsPanelProps {
  classId: string;
  student: LmsStudentUser | null;
  onRequireLogin: () => void;
  onSummaryChange?: (summary: LmsCourseReviewSummary) => void;
}

const STAR_LABELS = {
  1: { vi: 'Cần cải thiện', en: 'Needs improvement', zh: '需要改进' },
  2: { vi: 'Tạm ổn', en: 'Fair', zh: '一般' },
  3: { vi: 'Khá', en: 'Good', zh: '较好' },
  4: { vi: 'Rất tốt', en: 'Very good', zh: '很好' },
  5: { vi: 'Xuất sắc', en: 'Excellent', zh: '非常出色' },
} as const;

const EMPTY_SUMMARY: LmsCourseReviewSummary = {
  averageRating: 0,
  totalReviews: 0,
  distribution: { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 },
};

export const LmsCourseReviewsPanel: React.FC<LmsCourseReviewsPanelProps> = ({
  classId,
  student,
  onRequireLogin,
  onSummaryChange,
}) => {
  const { tx } = useTranslation();
  const [loading, setLoading] = useState(true);
  const [reviews, setReviews] = useState<LmsCourseReview[]>([]);
  const [summary, setSummary] = useState<LmsCourseReviewSummary>(EMPTY_SUMMARY);

  const [rating, setRating] = useState(5);
  const [hoverRating, setHoverRating] = useState(0);
  const [comment, setComment] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [deleting, setDeleting] = useState(false);
  const [feedback, setFeedback] = useState<{ type: 'ok' | 'err'; text: string } | null>(null);

  const isRealStudent = Boolean(student && !isDemoStudentSession());

  const myReview = useMemo(() => {
    if (!isRealStudent || !student) return null;
    return reviews.find((r) => r.studentId === student.id) || null;
  }, [isRealStudent, reviews, student]);

  const loadReviews = useCallback(async () => {
    setLoading(true);
    try {
      const data = await fetchCourseReviews(classId);
      setSummary(data.summary);
      setReviews(data.reviews);
      onSummaryChange?.(data.summary);
    } finally {
      setLoading(false);
    }
  }, [classId, onSummaryChange]);

  useEffect(() => {
    loadReviews();
  }, [loadReviews]);

  useEffect(() => {
    if (myReview) {
      setRating(myReview.rating);
      setComment(myReview.comment);
    }
  }, [myReview]);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setFeedback(null);
    if (!isRealStudent) {
      setFeedback({
        type: 'err',
        text: tx({
          vi: 'Vui lòng đăng nhập tài khoản sinh viên để đánh giá và cho sao.',
          en: 'Please sign in with a student account to submit a rating and review.',
          zh: '请先登录学生账号后再进行评分与评价。',
        }),
      });
      return;
    }
    setSubmitting(true);
    try {
      const res = await saveCourseReview({
        classId,
        rating,
        comment: comment.trim(),
      });
      if (!res.ok) {
        setFeedback({ type: 'err', text: res.error });
        return;
      }
      setSummary(res.summary);
      setReviews((prev) => {
        const others = prev.filter((r) => r.studentId !== res.review.studentId);
        return [res.review, ...others];
      });
      onSummaryChange?.(res.summary);
      setFeedback({
        type: 'ok',
        text: myReview
          ? tx({ vi: 'Đã cập nhật đánh giá khóa học.', en: 'Review updated.', zh: '已更新课程评价。' })
          : tx({ vi: 'Cảm ơn bạn đã đánh giá khóa học!', en: 'Thank you for your review!', zh: '感谢您对课程的评价！' }),
      });
    } finally {
      setSubmitting(false);
    }
  };

  const handleDelete = async () => {
    if (!myReview || !isRealStudent) return;
    if (
      !window.confirm(
        tx({
          vi: 'Bạn chắc chắn muốn xóa đánh giá này?',
          en: 'Are you sure you want to delete your review?',
          zh: '确定要删除这条评价吗？',
        }),
      )
    ) {
      return;
    }
    setDeleting(true);
    setFeedback(null);
    try {
      const res = await deleteCourseReview(classId);
      if (!res.ok) {
        setFeedback({ type: 'err', text: res.error });
        return;
      }
      setSummary(res.summary);
      setReviews((prev) => prev.filter((r) => r.studentId !== student?.id));
      setRating(5);
      setComment('');
      onSummaryChange?.(res.summary);
      setFeedback({
        type: 'ok',
        text: tx({ vi: 'Đã xóa đánh giá của bạn.', en: 'Your review has been deleted.', zh: '已删除您的评价。' }),
      });
    } finally {
      setDeleting(false);
    }
  };

  const activeStar = hoverRating || rating;

  return (
    <div className="space-y-5" data-tour="lms-course-reviews">
      {/* Rating Summary Card */}
      <div className="rounded-3xl bg-white border border-slate-200 shadow-xs p-5 sm:p-6">
        <div className="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
          <div className="md:col-span-4 text-center md:border-r md:border-slate-100 md:pr-6 space-y-2">
            <div className="text-4xl sm:text-5xl font-black text-ink-900 tracking-tight">
              {summary.totalReviews > 0 ? summary.averageRating.toFixed(1) : '—'}
            </div>
            <div className="flex items-center justify-center gap-1">
              {[1, 2, 3, 4, 5].map((star) => (
                <Star
                  key={star}
                  className={`w-5 h-5 ${
                    summary.totalReviews > 0 && star <= Math.round(summary.averageRating)
                      ? 'text-amber-400 fill-amber-400'
                      : 'text-slate-200 fill-slate-100'
                  }`}
                />
              ))}
            </div>
            <div className="text-xs font-bold text-ink-500">
              {summary.totalReviews > 0
                ? tx({
                    vi: `${summary.totalReviews} lượt đánh giá`,
                    en: `${summary.totalReviews} ratings`,
                    zh: `${summary.totalReviews} 条评价`,
                  })
                : tx({
                    vi: 'Chưa có đánh giá nào',
                    en: 'No ratings yet',
                    zh: '暂无评价',
                  })}
            </div>
          </div>

          <div className="md:col-span-8 space-y-2">
            {[5, 4, 3, 2, 1].map((star) => {
              const count = summary.distribution[star as 1 | 2 | 3 | 4 | 5] || 0;
              const pct = summary.totalReviews > 0 ? Math.round((count / summary.totalReviews) * 100) : 0;
              return (
                <div key={star} className="flex items-center gap-3 text-xs">
                  <div className="w-10 flex items-center gap-1 font-bold text-ink-700 shrink-0">
                    <span>{star}</span>
                    <Star className="w-3.5 h-3.5 text-amber-400 fill-amber-400" />
                  </div>
                  <div className="flex-1 h-2.5 bg-slate-100 rounded-full overflow-hidden">
                    <div
                      className="h-full bg-amber-400 rounded-full transition-all"
                      style={{ width: `${pct}%` }}
                    />
                  </div>
                  <div className="w-16 text-right font-semibold text-ink-500 shrink-0">
                    {pct}% ({count})
                  </div>
                </div>
              );
            })}
          </div>
        </div>
      </div>

      {/* Write / Edit Review Box (Requires Real Login) */}
      <div className="rounded-3xl bg-white border border-slate-200 shadow-xs p-5 sm:p-6 space-y-4">
        <div className="flex flex-wrap items-center justify-between gap-2">
          <h3 className="text-sm sm:text-base font-extrabold text-ink-900 flex items-center gap-2">
            <MessageSquareHeart className="w-4 h-4 text-indigo-600" />
            <span>
              {myReview
                ? tx({ vi: 'Đánh giá của bạn', en: 'Your Review', zh: '我的评价' })
                : tx({ vi: 'Đánh giá khóa học này', en: 'Rate this course', zh: '评价本课程' })}
            </span>
          </h3>
          {myReview && isRealStudent && (
            <button
              type="button"
              onClick={handleDelete}
              disabled={deleting}
              className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold disabled:opacity-50"
            >
              {deleting ? <Loader2 className="w-3.5 h-3.5 animate-spin" /> : <Trash2 className="w-3.5 h-3.5" />}
              <span>{tx({ vi: 'Xóa đánh giá', en: 'Delete', zh: '删除' })}</span>
            </button>
          )}
        </div>

        {!isRealStudent ? (
          <div className="rounded-2xl border border-amber-200 bg-amber-50/80 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div className="flex items-start gap-3">
              <span className="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                <Lock className="w-4 h-4" />
              </span>
              <div className="space-y-0.5">
                <div className="text-xs sm:text-sm font-extrabold text-amber-950">
                  {tx({
                    vi: 'Cần đăng nhập tài khoản để đánh giá & cho sao',
                    en: 'Sign in required to rate and review',
                    zh: '需登录账号才能评分和评价',
                  })}
                </div>
                <p className="text-[11px] sm:text-xs text-amber-900/80">
                  {tx({
                    vi: 'Tài khoản Học thử (Demo) chỉ có thể xem đánh giá của sinh viên khác. Đăng nhập bằng Email hoặc Google để gửi đánh giá của bạn.',
                    en: 'Demo sessions can only view reviews. Sign in with Email or Google to rate this course.',
                    zh: '试用账号仅可查看评价。请使用邮箱或 Google 登录后提交您的评分。',
                  })}
                </p>
              </div>
            </div>
            <button
              type="button"
              onClick={onRequireLogin}
              className="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold inline-flex items-center justify-center gap-1.5 shrink-0 shadow-xs"
            >
              <LogIn className="w-4 h-4" />
              <span>{tx({ vi: 'Đăng nhập để đánh giá', en: 'Sign in to rate', zh: '登录并评价' })}</span>
            </button>
          </div>
        ) : (
          <form onSubmit={handleSubmit} className="space-y-4">
            <div className="flex flex-wrap items-center gap-3">
              <div className="flex items-center gap-1" role="radiogroup" aria-label={tx({ vi: 'Chọn số sao', en: 'Select rating', zh: '选择星级' })}>
                {[1, 2, 3, 4, 5].map((star) => (
                  <button
                    key={star}
                    type="button"
                    role="radio"
                    aria-checked={rating === star}
                    onMouseEnter={() => setHoverRating(star)}
                    onMouseLeave={() => setHoverRating(0)}
                    onClick={() => setRating(star)}
                    className="p-1 rounded-lg hover:scale-110 transition-transform focus:outline-none focus:ring-2 focus:ring-amber-400"
                    title={`${star} / 5`}
                  >
                    <Star
                      className={`w-7 h-7 transition-colors ${
                        star <= activeStar
                          ? 'text-amber-400 fill-amber-400'
                          : 'text-slate-300 hover:text-amber-200'
                      }`}
                    />
                  </button>
                ))}
              </div>
              <span className="px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-extrabold">
                {activeStar}/5 — {tx(STAR_LABELS[activeStar as 1 | 2 | 3 | 4 | 5])}
              </span>
            </div>

            <div className="space-y-1.5">
              <textarea
                rows={3}
                maxLength={1500}
                value={comment}
                onChange={(e) => setComment(e.target.value)}
                placeholder={tx({
                  vi: 'Chia sẻ cảm nhận về bài giảng, video, Flashcards hoặc bài tập Quiz (không bắt buộc)...',
                  en: 'Share feedback on lectures, videos, Flashcards, or Quizzes (optional)...',
                  zh: '分享您对讲义、视频、闪卡或测验的感受（选填）...',
                })}
                className="w-full px-3.5 py-2.5 rounded-2xl border border-slate-300 bg-slate-50/50 focus:bg-white text-sm outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition"
              />
              <div className="text-[11px] text-ink-400 text-right">{comment.length}/1500</div>
            </div>

            {feedback && (
              <div
                className={`px-3.5 py-2 rounded-xl text-xs font-bold ${
                  feedback.type === 'ok'
                    ? 'bg-emerald-50 border border-emerald-200 text-emerald-800'
                    : 'bg-rose-50 border border-rose-200 text-rose-700'
                }`}
              >
                {feedback.text}
              </div>
            )}

            <div className="flex justify-end">
              <button
                type="submit"
                disabled={submitting}
                className="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold inline-flex items-center gap-1.5 shadow-xs disabled:opacity-60"
              >
                {submitting ? <Loader2 className="w-4 h-4 animate-spin" /> : <Star className="w-4 h-4 fill-white" />}
                <span>
                  {myReview
                    ? tx({ vi: 'Cập nhật đánh giá', en: 'Update Review', zh: '更新评价' })
                    : tx({ vi: 'Gửi đánh giá', en: 'Submit Review', zh: '提交评价' })}
                </span>
              </button>
            </div>
          </form>
        )}
      </div>

      {/* Reviews List */}
      <div className="space-y-3">
        <h3 className="text-sm font-extrabold text-ink-900 px-1">
          {tx({
            vi: `Nhận xét từ sinh viên (${reviews.length})`,
            en: `Student Reviews (${reviews.length})`,
            zh: `学生评价 (${reviews.length})`,
          })}
        </h3>

        {loading ? (
          <div className="p-8 rounded-2xl bg-white border border-slate-200 text-center text-xs text-ink-500 flex items-center justify-center gap-2">
            <Loader2 className="w-4 h-4 animate-spin" />
            <span>{tx({ vi: 'Đang tải đánh giá...', en: 'Loading reviews...', zh: '正在加载评价...' })}</span>
          </div>
        ) : reviews.length === 0 ? (
          <div className="p-10 rounded-2xl bg-white border border-dashed border-slate-300 text-center space-y-1.5">
            <Star className="w-8 h-8 text-slate-300 mx-auto" />
            <div className="text-xs font-bold text-ink-600">
              {tx({
                vi: 'Chưa có đánh giá nào cho khóa học này. Hãy là người đầu tiên chia sẻ cảm nhận!',
                en: 'No reviews yet. Be the first to share your thoughts!',
                zh: '暂无评价，快来抢沙发分享您的学习体验吧！',
              })}
            </div>
          </div>
        ) : (
          reviews.map((rev) => {
            const isMine = isRealStudent && student?.id === rev.studentId;
            return (
              <div
                key={rev.id}
                className={`p-4 rounded-2xl bg-white border shadow-2xs space-y-2 ${
                  isMine ? 'border-indigo-200 bg-indigo-50/20' : 'border-slate-200'
                }`}
              >
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <div className="flex items-center gap-2.5">
                    <div className="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                      {(rev.studentName || 'S').trim().charAt(0).toUpperCase()}
                    </div>
                    <div>
                      <div className="flex items-center gap-1.5 flex-wrap">
                        <span className="text-xs sm:text-sm font-extrabold text-ink-900">
                          {rev.studentName}
                        </span>
                        {rev.studentCode && (
                          <span className="text-[10px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-ink-500">
                            {rev.studentCode}
                          </span>
                        )}
                        {isMine && (
                          <span className="text-[10px] font-extrabold px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-700">
                            {tx({ vi: 'Của bạn', en: 'You', zh: '我的' })}
                          </span>
                        )}
                      </div>
                      <div className="text-[11px] text-ink-400">
                        {(rev.updatedAt || rev.createdAt).slice(0, 16).replace('T', ' ')}
                      </div>
                    </div>
                  </div>
                  <div className="flex items-center gap-0.5">
                    {[1, 2, 3, 4, 5].map((star) => (
                      <Star
                        key={star}
                        className={`w-4 h-4 ${
                          star <= rev.rating
                            ? 'text-amber-400 fill-amber-400'
                            : 'text-slate-200'
                        }`}
                      />
                    ))}
                  </div>
                </div>
                {rev.comment && (
                  <p className="text-xs sm:text-sm text-ink-700 leading-relaxed whitespace-pre-line pl-10">
                    {rev.comment}
                  </p>
                )}
              </div>
            );
          })
        )}
      </div>
    </div>
  );
};
