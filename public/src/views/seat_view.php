<?php
$date = $_GET['date'] ?? date('Y-m-d');
?>


<div class="py-4">
    <h2 class="mb-3">席一覧</h2>

    <ul>
<?php foreach ($seats as $seat): ?>
  <?php
    // $seat may be an integer or an array like ['id' => 1]
    $seat_id = is_array($seat) && isset($seat['id']) ? $seat['id'] : $seat;
  ?>
  <li>
    席 <?= htmlspecialchars($seat_id) ?>
    <a class="btn btn-sm btn-primary" href="reserve.php?seat=<?= urlencode($seat_id) ?>">予約</a>
  </li>
<?php endforeach; ?>
</ul>

</div>

