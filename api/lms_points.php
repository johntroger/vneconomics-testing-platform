<?php
declare(strict_types=1);

/**
 * VNE Points cho LMS. Luật lấy từ hệ thống điểm của vneconomics.com (api/game.php, vneGameService.ts):
 * hoàn thành bài học +10, điểm danh +20 mỗi ngày, hoàn thành khóa học +120, bốn hạng 0/90/200/400,
 * tối đa 30 bài có điểm mỗi ngày. Máy chủ quyết định số điểm và chống cộng trùng bằng idem_key.
 * Sổ điểm này độc lập với tài khoản trên vneconomics.com vì hai trang dùng hệ thống đăng nhập khác nhau.
 */

const LMS_POINTS_LESSON = 10;
const LMS_POINTS_CHECKIN = 20;
const LMS_POINTS_CERTIFICATE = 120;
const LMS_POINTS_DAILY_LESSONS = 30;
const LMS_POINTS_TIERS = [0, 90, 200, 400];

/** Ngày theo giờ Việt Nam (UTC+7). */
function lmsPointsToday(?int $ts = null): string
{
    return gmdate('Y-m-d', ($ts ?? time()) + 7 * 3600);
}

/**
 * Chuỗi ngày điểm danh. Cứ 7 ngày liên tiếp được 1 thẻ giữ chuỗi, giữ tối đa 2 thẻ
 * (cùng luật với api/core/learn_streak.php của vneconomics.com).
 * @param string[] $dates
 */
function lmsPointsStreak(array $dates, string $today): int
{
    $days = array_values(array_unique(array_filter(
        $dates,
        static fn($d) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $d) === 1 && $d <= $today
    )));
    sort($days);
    $current = 0;
    $freezes = 0;
    $prev = '';
    $gapDays = static fn(string $a, string $b): int =>
        (int) round((strtotime($b . ' 00:00:00 UTC') - strtotime($a . ' 00:00:00 UTC')) / 86400) - 1;
    $miss = static function (int $gap) use (&$current, &$freezes): void {
        if ($gap <= 0) {
            return;
        }
        if ($gap <= $freezes) {
            $freezes -= $gap;
        } else {
            $current = 0;
            $freezes = 0;
        }
    };
    foreach ($days as $d) {
        if ($prev !== '') {
            $miss($gapDays($prev, $d));
        }
        $current++;
        if ($current % 7 === 0) {
            $freezes = min(2, $freezes + 1);
        }
        $prev = $d;
    }
    if ($prev !== '') {
        $miss($gapDays($prev, $today));
    }
    return $current;
}

function lmsPointsTier(int $total): int
{
    $tier = 1;
    foreach (LMS_POINTS_TIERS as $i => $min) {
        if ($total >= $min) {
            $tier = $i + 1;
        }
    }
    return $tier;
}

/** Cộng điểm một lần duy nhất cho mỗi khóa. Trả về số điểm vừa cộng, 0 nếu đã cộng trước đó. */
function lmsPointsAward(PDO $pdo, string $studentId, string $classId, int $points, string $action, string $label, string $idemKey): int
{
    try {
        $pdo->prepare(
            'INSERT INTO lms_point_events (id, student_id, class_id, points, action_type, label, idem_key, vn_date, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            'lpt_' . bin2hex(random_bytes(8)), $studentId, $classId, $points, $action,
            mb_substr($label, 0, 200), $idemKey, lmsPointsToday(), gmdate('Y-m-d\TH:i:s\Z'),
        ]);
        return $points;
    } catch (PDOException $e) {
        if (str_starts_with((string) $e->getCode(), '23')) {
            return 0;
        }
        throw $e;
    }
}

/**
 * Cộng điểm khi một bài học được ghi nhận hoàn thành. Không bao giờ làm hỏng việc lưu tiến độ.
 * Bài tập chỉ có điểm khi giảng viên đã chấm ($byInstructor).
 */
function lmsPointsForItem(PDO $pdo, string $studentId, string $classId, string $itemId, bool $byInstructor = false): int
{
    try {
        $stmt = $pdo->prepare('SELECT title, item_type FROM lms_items WHERE id = ? AND class_id = ? AND is_published = 1 LIMIT 1');
        $stmt->execute([$itemId, $classId]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$item || ($item['item_type'] === 'ASSIGNMENT' && !$byInstructor)) {
            return 0;
        }
        if (!$byInstructor) {
            $cap = $pdo->prepare("SELECT COUNT(*) FROM lms_point_events WHERE student_id = ? AND action_type = 'LESSON' AND vn_date = ?");
            $cap->execute([$studentId, lmsPointsToday()]);
            if ((int) $cap->fetchColumn() >= LMS_POINTS_DAILY_LESSONS) {
                return 0;
            }
        }
        return lmsPointsAward($pdo, $studentId, $classId, LMS_POINTS_LESSON, 'LESSON', (string) $item['title'], "lesson:{$studentId}:{$itemId}");
    } catch (Throwable $e) {
        error_log('[VNE_LMS_POINTS] ' . $e->getMessage());
        return 0;
    }
}

/** @return array{total:int,tier:int,streak:int,checkedInToday:bool,recent:list<array<string,mixed>>} */
function lmsPointsSummary(PDO $pdo, string $studentId): array
{
    $sum = $pdo->prepare('SELECT COALESCE(SUM(points), 0) FROM lms_point_events WHERE student_id = ?');
    $sum->execute([$studentId]);
    $total = (int) $sum->fetchColumn();

    $chk = $pdo->prepare("SELECT vn_date FROM lms_point_events WHERE student_id = ? AND action_type = 'CHECKIN' ORDER BY vn_date DESC LIMIT 800");
    $chk->execute([$studentId]);
    $dates = array_map('strval', $chk->fetchAll(PDO::FETCH_COLUMN));
    $today = lmsPointsToday();

    $rec = $pdo->prepare('SELECT points, action_type, label, created_at FROM lms_point_events WHERE student_id = ? ORDER BY created_at DESC, id DESC LIMIT 8');
    $rec->execute([$studentId]);

    return [
        'total' => $total,
        'tier' => lmsPointsTier($total),
        'streak' => lmsPointsStreak($dates, $today),
        'checkedInToday' => in_array($today, $dates, true),
        'recent' => array_map(static fn(array $r) => [
            'points' => (int) $r['points'],
            'action' => (string) $r['action_type'],
            'label' => (string) $r['label'],
            'createdAt' => (string) $r['created_at'],
        ], $rec->fetchAll(PDO::FETCH_ASSOC)),
    ];
}
