<?php require __DIR__ . '/header.php'; ?>

<div class="py-4">
    <h2 class="mb-3">席予約</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <p class="mb-3">席番号：<strong><?= htmlspecialchars($seat) ?></strong></p>

    <form method="post">
        <input type="hidden" name="seat" value="<?= htmlspecialchars($seat) ?>">

        <div class="mb-3">
            <label class="form-label">開始日時</label>
            <input class="form-control" type="datetime-local" name="start" required>
        </div>

        <div class="mb-3">
            <label class="form-label">終了日時</label>
            <input class="form-control" type="datetime-local" name="end" required>
        </div>

        <button class="btn btn-primary" type="submit">予約する</button>
        <a class="btn btn-link" href="seats.php">← 席一覧へ</a>
    </form>
</div>

<?php require __DIR__ . '/footer.php'; ?>
