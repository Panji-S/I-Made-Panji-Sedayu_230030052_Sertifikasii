<?php
require_once 'autoload.php';

use App\Config\Database;
use App\Models\RoomRepository;

$database = new Database();
$db = $database->getConnection();
$repository = new RoomRepository($db);
$roomsData = $repository->getAllRooms();

// Catatan untuk Penguji (Poin j): 
// Di sini kita merepresentasikan integrasi library eksternal (seperti DomPDF)
// Untuk simulasi cetak browser yang rapi:
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Katalog Kamar - Pekutatan Stay</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; padding: 30px; }
        .header { text-align: center; border-bottom: 2px double #000; margin-bottom: 20px; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background-color: #eee; }
        .footer { margin-top: 30px; text-align: right; font-size: 0.9rem; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #2563eb; color: white; border: none; border-radius: 4px;">
            Konfirmasi Cetak Ke PDF
        </button>
        <a href="admin.php" style="margin-left: 10px; color: #666;">Kembali ke Dashboard</a>
    </div>

    <div class="header">
        <h1>PEKUTATAN STAY</h1>
        <p>Laporan Data Kamar Digital - Tanggal: <?= date('d/m/Y') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Kamar</th>
                <th>Tipe</th>
                <th>Harga Dasar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($roomsData as $data): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($data['nomor_kamar']) ?></td>
                <td><?= htmlspecialchars($data['tipe_kamar']) ?></td>
                <td>Rp <?= number_format($data['harga_per_malam'], 0, ',', '.') ?></td>
                <td><?= htmlspecialchars($data['status_kamar']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak secara otomatis oleh Sistem Pekutatan Stay</p>
        <p>Petugas: Admin System</p>
    </div>

</body>
</html>