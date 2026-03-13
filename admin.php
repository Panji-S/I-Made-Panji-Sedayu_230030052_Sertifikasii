<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

require_once 'autoload.php';

use App\Config\Database;
use App\Models\RoomRepository;

$database = new Database();
$db = $database->getConnection();
$repository = new RoomRepository($db);

// Logika Menangkap Input Form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_kamar'])) {
    $nomor = $_POST['nomor_kamar'];
    $tipe  = $_POST['tipe_kamar'];
    $harga = (float)$_POST['harga_per_malam'];

    if ($repository->save($nomor, $tipe, $harga)) {
        header("Location: admin.php?status=success");
        exit();
    }
}

// Logika Menghapus Kamar
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if ($repository->delete($id)) {
        header("Location: admin.php");
        exit();
    }
}

$roomsData = $repository->getAllRooms();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Pekutatan Stay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>

<body class="bg-slate-50 min-h-screen">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="bg-indigo-600 p-2 rounded-lg text-white font-bold shadow-lg shadow-indigo-100">PS</div>
                <h1 class="text-xl font-bold text-slate-800">Admin<span class="text-indigo-600">Dashboard</span></h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-slate-500 text-sm hidden md:block">Hello, <span class="font-semibold text-slate-800"><?= $_SESSION['username'] ?></span></span>
                <a href="logout.php" class="bg-rose-50 text-rose-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-rose-100 transition">Keluar</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
            <div class="lg:col-span-2 bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                    <span class="bg-indigo-100 text-indigo-600 p-1.5 rounded-md text-sm">➕</span>
                    Tambah Kamar Baru
                </h3>
                <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">No. Kamar</label>
                        <input type="text" name="nomor_kamar" placeholder="101" required 
                            class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tipe</label>
                        <select name="tipe_kamar" required 
                            class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer">
                            <option value="Standard">Standard</option>
                            <option value="VIP">VIP</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Harga/Malam</label>
                        <input type="number" name="harga_per_malam" placeholder="Rp" required 
                            class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" name="tambah_kamar" 
                            class="w-full bg-slate-900 text-white font-bold py-2.5 rounded-xl hover:bg-indigo-600 transition shadow-lg shadow-slate-100">
                            Simpan Kamar
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-indigo-900 p-8 rounded-[2rem] shadow-xl shadow-indigo-100 text-white relative overflow-hidden group">
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-2">Laporan Katalog</h3>
                    <p class="text-indigo-200 text-sm mb-6 italic opacity-80">Export data kamar ke PDF untuk laporan operasional bulanan.</p>
                    <a href="cetak.php" target="_blank" class="inline-flex items-center gap-2 bg-white text-indigo-900 px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-50 transition shadow-lg">
                        🖨️ Cetak PDF
                    </a>
                </div>
                <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-indigo-800 rounded-full opacity-40 group-hover:scale-110 transition duration-700"></div>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden mb-12">
            <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">Manajemen Operasional Kamar</h2>
                    <p class="text-sm text-slate-400 font-medium">Atur status fisik kamar (Tersedia/Maintenance)</p>
                </div>
                <span class="bg-slate-100 text-slate-600 text-xs font-black px-4 py-1.5 rounded-full uppercase tracking-tighter italic">
                    <?= count($roomsData) ?> Total Unit
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">No. Kamar</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Kategori</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Harga / Malam</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Status Fisik</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php foreach ($roomsData as $data): 
                            $isVip = ($data['tipe_kamar'] === 'VIP');
                            $status = $data['status_kamar'];
                        ?>
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-8 py-5 font-bold text-slate-700">#<?= htmlspecialchars($data['nomor_kamar']) ?></td>
                            <td class="px-8 py-5">
                                <span class="<?= $isVip ? 'text-amber-600 bg-amber-50 border-amber-100' : 'text-emerald-600 bg-emerald-50 border-emerald-100' ?> text-[10px] font-black px-3 py-1 rounded-lg border uppercase italic">
                                    <?= $data['tipe_kamar'] ?>
                                </span>
                            </td>
                            <td class="px-8 py-5 text-sm font-bold text-slate-600 italic">
                                Rp <?= number_format($data['harga_per_malam'], 0, ',', '.') ?>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <form action="update_status.php" method="POST">
                                    <input type="hidden" name="id_kamar" value="<?= $data['id_kamar'] ?>">
                                    <select name="status_baru" onchange="this.form.submit()" 
                                        class="text-[11px] font-black p-2 border rounded-xl outline-none cursor-pointer transition-all
                                        <?= $status == 'Maintenance' ? 'bg-rose-50 border-rose-200 text-rose-600' : 
                                           ($status == 'Tersedia' ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-slate-100 border-slate-200 text-slate-500') ?>">
                                        <option value="Tersedia" <?= $status == 'Tersedia' ? 'selected' : '' ?>>✅ Tersedia</option>
                                        <option value="Maintenance" <?= $status == 'Maintenance' ? 'selected' : '' ?>>🛠️ Maintenance</option>
                                        
                                        <?php if ($status == 'Booking (DP)' || $status == 'Terisi'): ?>
                                            <option value="<?= $status ?>" selected disabled>📌 <?= $status ?></option>
                                            <option value="Tersedia">🔄 Set Jadi Tersedia</option>
                                        <?php endif; ?>
                                    </select>
                                </form>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex justify-center gap-3">
                                    <a href="edit.php?id=<?= $data['id_kamar'] ?>" class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition shadow-sm" title="Edit">✏️</a>
                                    <a href="admin.php?hapus=<?= $data['id_kamar'] ?>" onclick="return confirm('Hapus kamar ini? Data reservasi terkait mungkin ikut terpengaruh.')" 
                                       class="p-2.5 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-100 transition shadow-sm" title="Hapus">🗑️</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-8 border-b border-slate-50 flex items-center gap-3">
                <div class="animate-bounce bg-amber-400 w-3 h-3 rounded-full"></div>
                <h2 class="text-xl font-bold text-slate-800">Menunggu Konfirmasi Pembayaran (Manual Transfer)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/50 text-slate-400 text-[10px] font-black uppercase tracking-widest">
                        <tr>
                            <th class="px-8 py-5">Unit Kamar</th>
                            <th class="px-8 py-5">Nama Tamu</th>
                            <th class="px-8 py-5">WhatsApp</th>
                            <th class="px-8 py-5">Nominal DP</th>
                            <th class="px-8 py-5 text-center">Validasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-sm">
                        <?php
                        $stmt = $db->query("SELECT r.*, k.nomor_kamar, u.username FROM reservasi r 
                                            JOIN kamar k ON r.id_kamar = k.id_kamar 
                                            JOIN users u ON r.id_user = u.id_user 
                                            WHERE r.status_bayar = 'Pending' ORDER BY r.id_reservasi DESC");
                        $pendings = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if (empty($pendings)): ?>
                            <tr>
                                <td colspan="5" class="px-8 py-12 text-center text-slate-400 italic font-medium">
                                    Tidak ada pembayaran yang perlu dikonfirmasi saat ini.
                                </td>
                            </tr>
                        <?php else: 
                            foreach ($pendings as $row):
                        ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-8 py-6 font-bold text-slate-800 italic">Room #<?= $row['nomor_kamar'] ?></td>
                            <td class="px-8 py-6 text-slate-600 font-semibold"><?= htmlspecialchars($row['username'] ?? 'Tamu') ?></td>
                            <td class="px-8 py-6">
                                <a href="https://wa.me/<?= $row['no_telp'] ?>" target="_blank" class="bg-emerald-50 text-emerald-600 px-3 py-1.5 rounded-lg font-black text-xs hover:bg-emerald-100 transition inline-flex items-center gap-2">
                                    📱 <?= $row['no_telp'] ?>
                                </a>
                            </td>
                            <td class="px-8 py-6 font-black text-indigo-600 italic">Rp <?= number_format($row['uang_dp'], 0, ',', '.') ?></td>
                            <td class="px-8 py-6 text-center">
                                <a href="konfirmasi_bayar.php?id_res=<?= $row['id_reservasi'] ?>" 
                                   class="bg-emerald-600 text-white px-6 py-2 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-emerald-700 transition shadow-md shadow-emerald-100 active:scale-95 inline-block">
                                    Konfirmasi & Lunas
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="text-center py-12 text-slate-400 text-[10px] font-bold uppercase tracking-[0.2em]">
        <p>&copy; <?= date('Y') ?> Pekutatan Stay Dashboard • Management Excellence</p>
    </footer>

</body>
</html>