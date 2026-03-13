<?php
session_start();
require_once 'autoload.php';

use App\Config\Database;

// Proteksi Halaman: Hanya Admin yang boleh mengeksekusi script ini
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id_res'])) {
    $database = new Database();
    $db = $database->getConnection();
    $idRes = (int)$_GET['id_res'];

    try {
        // Mulai Transaksi Database
        // Ini memastikan jika salah satu perintah gagal, database akan kembali ke status semula (Atomic)
        $db->beginTransaction();

        // 1. Ambil data reservasi dan pastikan statusnya memang masih 'Pending'
        $stmtCheck = $db->prepare("SELECT id_kamar, status_bayar FROM reservasi WHERE id_reservasi = ? FOR UPDATE");
        $stmtCheck->execute([$idRes]);
        $resData = $stmtCheck->fetch(PDO::FETCH_ASSOC);

        if (!$resData) {
            throw new Exception("Data reservasi tidak ditemukan.");
        }

        if ($resData['status_bayar'] === 'Lunas') {
            throw new Exception("Pembayaran ini sudah pernah dikonfirmasi sebelumnya.");
        }

        $idKamar = $resData['id_kamar'];

        // 2. Update status pembayaran menjadi 'Lunas'
        // Kita juga bisa mencatat waktu konfirmasi jika ada kolom 'tgl_konfirmasi'
        $stmtUpdateRes = $db->prepare("UPDATE reservasi SET status_bayar = 'Lunas' WHERE id_reservasi = ?");
        $stmtUpdateRes->execute([$idRes]);

        // 3. Update status fisik kamar menjadi 'Booking (DP)'
        // Ini akan memicu perubahan warna/label di sisi dashboard user & admin
        $stmtUpdateRoom = $db->prepare("UPDATE kamar SET status_kamar = 'Booking (DP)' WHERE id_kamar = ?");
        $stmtUpdateRoom->execute([$idKamar]);

        // Jika semua berhasil, simpan perubahan secara permanen
        $db->commit();
        
        // Redirect kembali ke admin dengan notifikasi sukses
        header("Location: admin.php?msg=success_confirm");

    } catch (Exception $e) {
        // Jika terjadi error (koneksi putus, id salah, dll), batalkan semua query di atas
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        
        // Kirim detail error ke halaman admin untuk ditampilkan (opsional)
        header("Location: admin.php?msg=error&detail=" . urlencode($e->getMessage()));
    }
    exit();
} else {
    // Jika diakses tanpa ID reservasi, kembalikan ke dashboard
    header("Location: admin.php");
    exit();
}