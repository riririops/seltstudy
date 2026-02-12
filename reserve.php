<?php
/**
 * 席予約処理
 * ・ログイン必須
 * ・二重予約防止
 * ・予約成功後はマイ予約一覧へ遷移
 */

require_once 'auth_check.php';
require_once 'config/db.php';

// ログイン中ユーザーID
$user_id = $_SESSION['user_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    
    $seat = $_GET['seat'] ?? null;
    if (!$seat) {
        header('Location: seats.php');
        exit;
    }
    // reuse the view used elsewhere
    require __DIR__ . '/public/src/views/reserve_view.php';
    exit;
}

$seat_id = isset($_POST['seat']) ? (int)$_POST['seat'] : (isset($_POST['seat_id']) ? (int)$_POST['seat_id'] : null);


if (isset($_POST['start']) && isset($_POST['end'])) {
    $start = $_POST['start'];
    $end   = $_POST['end'];

    if (!$user_id || !$seat_id || !$start || !$end) {
        die('不正なリクエストです');
    }

    if (strtotime($start) >= strtotime($end)) {
        die('開始は終了より前にしてください');
    }

    try {
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM reservations WHERE seat_id = ? AND start < ? AND end > ?'
        );
        $stmt->execute([$seat_id, $end, $start]);
        if ($stmt->fetchColumn() > 0) {
            die('この時間帯はすでに予約されています');
        }

        $stmt = $pdo->prepare(
            'INSERT INTO reservations (user_id, seat_id, start, end) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$_SESSION['user_id'], $seat_id, $start, $end]);

        header('Location: my_reservations.php');
        exit;
    } catch (PDOException $e) {
        
        if ($e->getCode() === '42S22') {
            
            $dt = DateTime::createFromFormat('Y-m-d\TH:i', $start);
            if (!$dt) {
                
                $dt = DateTime::createFromFormat('Y-m-d H:i', str_replace('T', ' ', $start));
            }
            if (!$dt) {
                die('日時の形式が不正です');
            }
            $date_only = $dt->format('Y-m-d');

            
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM reservations WHERE seat_id = ? AND reserved_date = ?');
            $stmt->execute([$seat_id, $date_only]);
            if ($stmt->fetchColumn() > 0) {
                die('この席はすでに予約されています（同日）');
            }

            $stmt = $pdo->prepare('INSERT INTO reservations (user_id, seat_id, reserved_date) VALUES (?, ?, ?)');
            $stmt->execute([$_SESSION['user_id'], $seat_id, $date_only]);

            header('Location: my_reservations.php');
            exit;
        }

        throw $e;
    }
}


$date = $_POST['date'] ?? null;
if ($date) {
    $dt = DateTime::createFromFormat('Y-m-d', $date);
    if (!$dt || $dt->format('Y-m-d') !== $date) {
        die('不正な日付です');
    }

    if (!$user_id || !$seat_id) {
        die('不正なリクエストです');
    }

    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM reservations WHERE seat_id = ? AND reserved_date = ?'
    );
    $stmt->execute([$seat_id, $date]);
    if ($stmt->fetchColumn() > 0) {
        die('この席はすでに予約されています');
    }

    $stmt = $pdo->prepare(
        'INSERT INTO reservations (user_id, seat_id, reserved_date) VALUES (?, ?, ?)'
    );
    $stmt->execute([$_SESSION['user_id'], $seat_id, $date]);

    header('Location: my_reservations.php');
    exit;
}

die('不正なリクエストです');
