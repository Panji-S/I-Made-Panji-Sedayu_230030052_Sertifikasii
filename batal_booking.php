<?php
session_start();
require_once 'autoload.php';

if (isset($_GET['id_res']) && $_SESSION['role'] === 'Tamu') {
    $repository = new \App\Models\RoomRepository((new \App\Config\Database())->getConnection());
    
    if ($repository->cancelBooking((int)$_GET['id_res'], (int)$_GET['id_kamar'])) {
        header("Location: index.php?pesan=canceled");
    } else {
        header("Location: index.php?pesan=cancel_failed");
    }
}