<?php
require_once __DIR__ . '/../config/db.php';

class AuthController
{
    public function login()
    {
        session_start();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $stmt = $pdo->prepare(
                'SELECT * FROM users WHERE username = ?'
            );
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                header('Location: seats.php');
                exit;
            } else {
                $error = 'ユーザー名またはパスワードが違います。';
            }
        }

        require __DIR__ . '/../views/login_view.php';
    }

    public function logout()
    {
        session_start();
        session_destroy();
        header('Location: login.php');
        exit;
    }
}
