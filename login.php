<?php
session_start();
require_once 'config/db.php';

$error = '';
$success = '';

// 登録完了メッセージ
if (!empty($_SESSION['register_success'])) {
    $success = '登録が完了しました。ログインしてください。';
    unset($_SESSION['register_success']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'メールとパスワードを入力してください。';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, name, password FROM users WHERE email = ?'
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user']    = $user['name'];
            $_SESSION['user_id'] = (int)$user['id'];

            header('Location: index.php');
            exit;
        } else {
            $error = 'ログインに失敗しました。';
        }
    }
}

require_once 'public/src/views/header.php';
?>

<h2>ログイン</h2>

<?php if ($success): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="post" style="max-width:400px;">
    <div class="mb-3">
        <label class="form-label">メール</label>
        <input class="form-control" type="email" name="email" required>
    </div>

    <div class="mb-3">
        <label class="form-label">パスワード</label>
        <input class="form-control" type="password" name="password" required>
    </div>

    <button class="btn btn-primary" type="submit">ログイン</button>
    <a class="btn btn-link" href="register.php">新規登録</a>
</form>

<?php require_once 'public/src/views/footer.php'; ?>
