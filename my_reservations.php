<?php
require_once 'public/src/helpers/auth.php';
requireLogin();
require_once 'config/db.php';
require_once 'auth_check.php';

$userId = $_SESSION['user_id']; 
// キャンセル
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        'DELETE FROM reservations WHERE id = ? AND user_id = ?'
    );
    $stmt->execute([
        $_POST['id'],
        $userId
    ]);
}

$stmt = null;
// 一覧取得: reservations テーブルに start カラムがあるか確認して、なければ reserved_date 並びにフォールバック
try {
    $colStmt = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'reservations' AND COLUMN_NAME = 'start'");
    $colStmt->execute();
    $hasStart = (bool)$colStmt->fetchColumn();
} catch (Exception $e) {
    // 情報スキーマにアクセスできない場合は安全にフォールバック
    $hasStart = false;
}

if ($hasStart) {
    $sql = 'SELECT r.*, s.seat_number
            FROM reservations r
            JOIN seats s ON r.seat_id = s.id
            WHERE r.user_id = ?
            ORDER BY COALESCE(r.start, r.reserved_date) DESC';
} else {
    $sql = 'SELECT r.*, s.seat_number
            FROM reservations r
            JOIN seats s ON r.seat_id = s.id
            WHERE r.user_id = ?
            ORDER BY r.reserved_date DESC';
}

$stmt = $pdo->prepare($sql);
$stmt->execute([$userId]);
$reservations = $stmt->fetchAll();

require_once 'public/src/views/header.php';
?>

<div class="py-4">
    <h2 class="mb-3">予約一覧</h2>

    <?php if (empty($reservations)): ?>
        <div class="alert alert-info">予約はありません。</div>
    <?php else: ?>

        <div class="table-responsive">
            <table class="table table-striped table-bordered reservation-table">
                <thead>
                    <tr>
                        <th>席</th>
                        <th>開始</th>
                        <th>終了</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>

                <?php foreach ($reservations as $r): ?>
                <?php
                        $seat_label = $r['seat_number'] ?? $r['seat'] ?? $r['seat_id'] ?? '';
                        $start_raw = $r['start'] ?? $r['reserved_date'] ?? null;
                        $end_raw   = $r['end'] ?? null;
            $format_dt = function ($v) {
                if (empty($v)) return '-';
               
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
                    $dt = DateTime::createFromFormat('Y-m-d', $v);
                    if ($dt) return $dt->format('Y/m/d');
                }
                $ts = @strtotime($v);
                if ($ts === false || $ts === -1) return '-';
                return date('Y/m/d H:i', $ts);
            };

            $start_label = $format_dt($start_raw);
            $end_label   = $format_dt($end_raw);
                ?>
                <tr>
                    <td><?= htmlspecialchars($seat_label) ?></td>
                    <td><?= htmlspecialchars($start_label) ?></td>
                    <td><?= htmlspecialchars($end_label) ?></td>
                    <td>
                        <form method="post" style="display:inline;" onsubmit="return confirm('キャンセルしますか？');">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($r['id']) ?>">
                            <button class="btn btn-danger btn-sm" type="submit">キャンセル</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>

                </tbody>
            </table>
        </div>

    <?php endif; ?>

</div>

<?php require_once 'public/src/views/footer.php'; ?>
