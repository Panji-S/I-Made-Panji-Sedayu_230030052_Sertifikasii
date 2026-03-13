<?php
require_once 'autoload.php';
use App\Config\Database;
use App\Models\RoomRepository;

$database = new Database();
$db = $database->getConnection();
$repository = new RoomRepository($db);

// Ambil data lama
if (!isset($_GET['id'])) { header("Location: admin.php"); exit(); }
$roomData = $repository->getById((int)$_GET['id']);
if (!$roomData) { die("Data tidak ditemukan"); }

// Proses Update saat tombol diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_kamar'])) {
    $id = (int)$_POST['id_kamar'];
    $nomor = $_POST['nomor_kamar'];
    $tipe = $_POST['tipe_kamar'];
    $harga = (float)$_POST['harga_per_malam'];

    if ($repository->update($id, $nomor, $tipe, $harga)) {
        header("Location: admin.php?status=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kamar - Pekutatan Stay</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8fafc; padding: 50px; }
        .form-card { background: white; max-width: 500px; margin: auto; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { color: #1e293b; border-bottom: 2px solid #2563eb; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; }
        input, select { width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; box-sizing: border-box; }
        .btn-save { background: #2563eb; color: white; border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; width: 100%; font-weight: bold; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #64748b; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Edit Data Kamar</h2>
    <form method="POST">
        <input type="hidden" name="id_kamar" value="<?= $roomData['id_kamar'] ?>">
        
        <div class="form-group">
            <label>Nomor Kamar</label>
            <input type="text" name="nomor_kamar" value="<?= htmlspecialchars($roomData['nomor_kamar']) ?>" required>
        </div>

        <div class="form-group">
            <label>Tipe Kamar</label>
            <select name="tipe_kamar">
                <option value="Standard" <?= $roomData['tipe_kamar'] == 'Standard' ? 'selected' : '' ?>>Standard</option>
                <option value="VIP" <?= $roomData['tipe_kamar'] == 'VIP' ? 'selected' : '' ?>>VIP</option>
            </select>
        </div>

        <div class="form-group">
            <label>Harga per Malam</label>
            <input type="number" name="harga_per_malam" value="<?= (int)$roomData['harga_per_malam'] ?>" required>
        </div>

        <button type="submit" name="update_kamar" class="btn-save">Simpan Perubahan</button>
        <a href="admin.php" class="btn-back">Batal & Kembali</a>
    </form>
</div>

</body>
</html>