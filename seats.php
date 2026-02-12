<?php
require_once 'public/src/helpers/auth.php';
require_once 'auth_check.php';

requireLogin();

$seats = [
    ['id' => 1],
    ['id' => 2],
    ['id' => 3],
    ['id' => 4],
    ['id' => 5],
];

$date = $_GET['date'] ?? date('Y-m-d');

require_once 'public/src/views/header.php';
require_once 'public/src/views/seat_view.php';
require_once 'public/src/views/footer.php';
