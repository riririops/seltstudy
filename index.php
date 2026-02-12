<?php
require_once 'public/src/helpers/auth.php';
requireLogin();
require_once 'public/src/views/header.php';
?>

<p>ようこそ、<?= htmlspecialchars($_SESSION['user']) ?> さん</p>
<p>メニューから席予約を行ってください。</p>

<?php require_once 'public/src/views/footer.php'; ?>
