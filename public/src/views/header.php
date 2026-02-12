<?php
// Ensure config is loaded from project root
require_once __DIR__ . '/../../../config/config.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}
?>
<!DOCTYPE html>
  <html lang="ja">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>自習室予約</title>

      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="/public/css/style.css">
    </head>
    <body>

  <header class="mb-3">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <div class="container-fluid">
        <a class="navbar-brand" href="#"><?= APP_NAME ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
          <div class="collapse navbar-collapse" id="mainNavbar">
            <?php if (isset($_SESSION['user'])): ?>
              <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">トップ</a></li>
                <li class="nav-item"><a class="nav-link" href="seats.php">席一覧</a></li>
                <li class="nav-item"><a class="nav-link" href="my_reservations.php">予約一覧</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">ログアウト</a></li>
              </ul>
            <?php endif; ?>
          </div>
        </div>
    </nav>
  </header>

<main class="container">
