<?php
require_once __DIR__ . '/../helpers/auth.php';

class SeatController
{
    public function index()
    {
        requireLogin();
        
        $seats = range(1, 10);

        require __DIR__ . '/../views/seat_view.php';
    }
}
