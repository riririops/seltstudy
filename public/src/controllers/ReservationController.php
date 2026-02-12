<?php
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../config/db.php';

class ReserveController
{
    public function create()
    {
        requireLogin();

        $error = '';
        $seat = $_GET['seat'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $seat  = $_POST['seat'];
            $start = $_POST['start'];
            $end   = $_POST['end'];

            if ($start >= $end) {
                $error = '開始時間は終了時間より前にしてください。';
            } elseif (strtotime($start) < time()) {
                $error = '過去の時間は予約できません。';
            }

            if ($error === '') {
                $stmt = $pdo->prepare(
                    'SELECT COUNT(*) FROM reservations
                     WHERE seat_id = ? AND start < ? AND end > ?'
                );
                $stmt->execute([$seat, $end, $start]);

                if ($stmt->fetchColumn() > 0) {
                    $error = 'この時間帯はすでに予約されています。';
                }
            }

            if ($error === '') {
                $stmt = $pdo->prepare(
                    'INSERT INTO reservations (user_id, seat_id, start, end)
                     VALUES (?, ?, ?, ?)'
                );
                $stmt->execute([
                    $_SESSION['user_id'],
                    $seat,
                    $start,
                    $end
                ]);

                header('Location: my_reservations.php');
                exit;
            }
        }

        require __DIR__ . '/../views/reserve_view.php';
    }
}
