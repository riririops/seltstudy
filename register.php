<?php
session_start();
require_once 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // バリデーション
    if ($name === '' || $email === '' || $password === '') {
        $error = '全ての項目を入力してください。';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = '有効なメールアドレスを入力してください。';
    } elseif (strlen($password) < 6) {
        $error = 'パスワードは6文字以上にしてください。';
    }

    if ($error === '') {
        // users テーブル作成（なければ）
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );

        // メール重複チェック
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'そのメールアドレスは既に登録されています。';
        }
    }

    if ($error === '') {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password) VALUES (?, ?, ?)'
        );
        $stmt->execute([$name, $email, $hash]);

        // 登録成功フラグだけ保存
        $_SESSION['register_success'] = true;

        header('Location: login.php');
        exit;
    }
}

require_once 'public/src/views/header.php';
?>

<h2>新規登録</h2>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="post" style="max-width:400px;">
    <div class="mb-3">
        <label class="form-label">名前</label>
        <input class="form-control" type="text" name="name" required>
    </div>

    <div class="mb-3">
        <label class="form-label">メール</label>
        <input class="form-control" type="email" name="email" required>
    </div>

    <div class="mb-3">
        <label class="form-label">パスワード</label>
        <input class="form-control" type="password" name="password" required>
    </div>

    <button class="btn btn-primary" type="submit">登録</button>
    <a class="btn btn-link" href="login.php">ログインへ</a>
</form>

<?php require_once 'public/src/views/footer.php'; ?>
