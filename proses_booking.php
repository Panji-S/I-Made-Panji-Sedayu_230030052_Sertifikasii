<?php
session_start();
require_once 'autoload.php';

use App\Config\Database;
use App\Models\RoomRepository;

// 1. Pastikan Request POST dan User sudah Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_SESSION['user_id']) || isset($_SESSION['id_user']))) {
    
    $database = new Database();
    $db = $database->getConnection();
    $repository = new RoomRepository($db);

    // Ambil ID User dari session (mengakomodasi kedua kemungkinan nama session)
    $userId = $_SESSION['id_user'] ?? $_SESSION['user_id'];

    // 2. Tangkap data dari Form
    $roomId = (int)$_POST['id_kamar'];
    $noTelp = $_POST['no_telp'];
    $tglCheckin = $_POST['tgl_checkin'];
    $tglCheckout = $_POST['tgl_checkout'];
    $duration = (int)$_POST['durasi'];
    $dpAmount = (float)$_POST['uang_dp'];

    // 3. Ambil data kamar dari database untuk validasi harga terbaru
    $roomData = $repository->getById($roomId);
    
    if ($roomData) {
        // Hitung total harga berdasarkan data resmi dari DB (bukan dari input user yang bisa dimanipulasi)
        $totalPrice = (float)$roomData['harga_per_malam'] * $duration;

        // 4. Jalankan fungsi simpan ke database
        // Pastikan urutan parameter sesuai dengan definisi di RoomRepository.php
        $success = $repository->createBookingWithDP(
            $userId, 
            $roomId, 
            $noTelp, 
            $tglCheckin, 
            $tglCheckout, 
            $duration, 
            $totalPrice, 
            $dpAmount
        );

        if ($success) {
            // Redirect dengan status waiting_confirmation agar muncul alert kuning di tamu.php
            header("Location: index.php?status=waiting_confirmation");
        } else {
            header("Location: index.php?pesan=booking_failed");
        }
    } else {
        header("Location: index.php?pesan=room_not_found");
    }
    exit();
} else {
    // Jika mencoba akses langsung tanpa login atau tanpa POST
    header("Location: login.php");
    exit();
}