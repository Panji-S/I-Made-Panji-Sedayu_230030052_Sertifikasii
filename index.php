<?php
session_start();
require_once 'autoload.php';

use App\Config\Database;
use App\Models\RoomRepository;
use App\Models\StandardRoom;
use App\Models\VipRoom;

// --- MODIFIKASI: Hapus proteksi redirect agar tamu non-login bisa masuk ---
$isLoggedIn = isset($_SESSION['role']) && $_SESSION['role'] === 'Tamu';

$database = new Database();
$db = $database->getConnection();
$repository = new RoomRepository($db);
$roomsData = $repository->getAllRooms();

// --- LOGIKA NOTIFIKASI & DATA USER (Hanya jika sudah login) ---
$hasPending = false;
$userId = null;

if ($isLoggedIn) {
    $userId = $_SESSION['user_id'] ?? $_SESSION['id_user'];
    $queryCheckPending = "SELECT COUNT(*) FROM reservasi WHERE id_user = ? AND status_bayar = 'Pending'";
    $stmtCheck = $db->prepare($queryCheckPending);
    $stmtCheck->execute([$userId]);
    $hasPending = $stmtCheck->fetchColumn() > 0;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pekutatan Stay - Discover Paradise</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-emerald-600">Pekutatan<span class="text-slate-800">Stay.</span></h1>

            <div class="flex items-center gap-6">
                <?php if ($isLoggedIn): ?>
                    <span class="text-slate-600 text-sm hidden md:block">Selamat datang, <b><?= htmlspecialchars($_SESSION['username']) ?></b></span>
                    <a href="logout.php" class="bg-rose-50 text-rose-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-rose-100 transition">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="text-slate-600 hover:text-emerald-600 text-sm font-bold transition">Masuk</a>
                    <a href="register.php" class="bg-emerald-600 text-white px-5 py-2 rounded-xl text-sm font-bold hover:bg-emerald-700 shadow-lg shadow-emerald-100 transition">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <?php if ($isLoggedIn && $hasPending): ?>
        <div id="notif-pending" class="max-w-7xl mx-auto px-6 mt-6">
            <div class="bg-amber-50 border border-amber-200 text-amber-800 px-6 py-4 rounded-2xl flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-4">
                    <span class="text-2xl animate-pulse">⏳</span>
                    <div>
                        <p class="font-bold">Konfirmasi Tertunda</p>
                        <p class="text-sm">Pesanan Anda sedang diproses. Silakan tunggu konfirmasi Admin. Cek riwayat di bawah.</p>
                    </div>
                </div>
                <button onclick="document.getElementById('notif-pending').remove()" class="text-amber-400 hover:text-amber-600 font-bold text-xl px-2">
                    &times;
                </button>
            </div>
        </div>
    <?php endif; ?>

    <header class="relative h-[45vh] flex items-center justify-center text-center text-white overflow-hidden">
        <img src="https://balidave.com/wp-content/uploads/2022/11/best-hotel-bali.jpeg" class="absolute inset-0 w-full h-full object-cover brightness-50 scale-105" alt="Bali Resort">
        <div class="relative z-10 px-4">
            <h2 class="text-4xl md:text-6xl font-extrabold mb-4 tracking-tight">Pelarian Sempurna di Bali</h2>
            <p class="text-lg text-slate-200 max-w-2xl mx-auto font-medium">Jelajahi pilihan kamar kami. Gunakan kalender interaktif untuk memilih jadwal yang tepat.</p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <h3 class="text-3xl font-bold text-slate-900 tracking-tight">Katalog Kamar Kami</h3>
                <p class="text-slate-500 mt-2">Kamar dapat dipesan selama jadwal pada kalender tersedia.</p>
            </div>
            <div class="flex gap-4 text-xs font-bold uppercase tracking-widest text-slate-400">
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> Siap Huni</div>
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-rose-500"></span> Maintenance</div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($roomsData as $data):
                $isVip = ($data['tipe_kamar'] === 'VIP');
                $isMaintenance = ($data['status_kamar'] === 'Maintenance');
                $room = $isVip
                    ? new VipRoom($data['nomor_kamar'], (float)$data['harga_per_malam'])
                    : new StandardRoom($data['nomor_kamar'], (float)$data['harga_per_malam']);

                $img = $isVip
                    ? "https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&q=80&w=800"
                    : "https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&q=80&w=800";
            ?>
                <div class="bg-white rounded-[2rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-slate-100 flex flex-col h-full group">
                    <div class="relative h-64 overflow-hidden">
                        <img src="<?= $img ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Room Image">
                        <div class="absolute top-5 right-5">
                            <span class="<?= $isVip ? 'bg-amber-400' : 'bg-emerald-500' ?> text-white text-[10px] uppercase tracking-widest font-black px-4 py-1.5 rounded-full shadow-lg">
                                <?= $data['tipe_kamar'] ?>
                            </span>
                        </div>
                    </div>

                    <div class="p-8 flex flex-col flex-grow">
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-1">
                                <h4 class="text-2xl font-bold text-slate-900">Room <?= $room->getNumber() ?></h4>
                                <div class="text-right">
                                    <p class="text-emerald-600 font-extrabold text-xl">Rp <?= number_format($data['harga_per_malam'], 0, ',', '.') ?></p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase">per malam</p>
                                </div>
                            </div>
                            <p class="text-sm text-slate-400 font-medium"><?= $isVip ? 'Eksklusivitas dan Kenyamanan Maksimal' : 'Hunian Minimalis dan Hangat' ?></p>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-8">
                            <span class="bg-slate-50 text-slate-600 px-3 py-1 rounded-lg text-xs font-semibold border border-slate-100 italic">🛏️ King Bed</span>
                            <span class="bg-slate-50 text-slate-600 px-3 py-1 rounded-lg text-xs font-semibold border border-slate-100 italic">🚿 Ensuite</span>
                            <span class="bg-slate-50 text-slate-600 px-3 py-1 rounded-lg text-xs font-semibold border border-slate-100 italic">📶 WiFi 6</span>
                        </div>

                        <div class="mt-auto pt-6 border-t border-slate-100 flex items-center justify-between">
                            <div class="flex flex-col">
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Kondisi</span>
                                <div class="flex items-center gap-1.5">
                                    <?php if ($isMaintenance): ?>
                                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                                        <span class="text-sm font-bold text-rose-600 italic">Maintenance</span>
                                    <?php else: ?>
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        <span class="text-sm font-bold text-emerald-600 italic">Siap Huni</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if (!$isMaintenance): ?>
                                <a href="<?= $isLoggedIn ? 'checkout.php?id=' . $data['id_kamar'] : 'login.php' ?>"
                                    class="bg-slate-900 text-white px-8 py-3 rounded-2xl text-sm font-bold hover:bg-emerald-600 transition-all shadow-xl shadow-slate-200 active:scale-95 text-center">
                                    <?= $isLoggedIn ? 'Pesan' : 'Login untuk Pesan' ?>
                                </a>
                            <?php else: ?>
                                <button disabled class="bg-slate-100 text-slate-400 px-6 py-3 rounded-2xl text-sm font-bold cursor-not-allowed">
                                    🚫 Libur
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($isLoggedIn): ?>
            <section class="mt-32">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-4">
                        <div class="h-10 w-2 bg-emerald-500 rounded-full"></div>
                        <h3 class="text-3xl font-bold text-slate-900 tracking-tight">Pesanan Saya</h3>
                    </div>
                    <p class="text-sm text-slate-400 font-medium">Histori reservasi terbaru Anda</p>
                </div>

                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">Kamar</th>
                                <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Durasi</th>
                                <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">Total Bayar</th>
                                <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">DP Dibayar</th>
                                <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">Status Reservasi</th>
                                <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Opsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php
                            $queryBooking = "SELECT r.*, k.nomor_kamar FROM reservasi r 
                                         JOIN kamar k ON r.id_kamar = k.id_kamar 
                                         WHERE r.id_user = ? AND r.status_bayar IN ('Pending', 'Lunas') 
                                         ORDER BY r.id_reservasi DESC";
                            $stmtBooking = $db->prepare($queryBooking);
                            $stmtBooking->execute([$userId]);
                            $myBookings = $stmtBooking->fetchAll();

                            if (empty($myBookings)): ?>
                                <tr>
                                    <td colspan="6" class="px-8 py-20 text-center">
                                        <div class="text-4xl mb-2">🏖️</div>
                                        <p class="text-slate-400 font-medium italic">Belum ada rencana menginap. Mari buat satu!</p>
                                    </td>
                                </tr>
                                <?php else:
                                foreach ($myBookings as $res):
                                    $isPending = ($res['status_bayar'] === 'Pending');
                                ?>
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-8 py-6">
                                            <p class="font-bold text-slate-800">Unit <?= htmlspecialchars($res['nomor_kamar']) ?></p>
                                        </td>
                                        <td class="px-8 py-6 text-center font-medium text-slate-600"><?= $res['durasi'] ?> Malam</td>
                                        <td class="px-8 py-6 font-bold text-slate-700 italic">Rp <?= number_format($res['total_bayar'], 0, ',', '.') ?></td>
                                        <td class="px-8 py-6 font-bold text-emerald-600 italic">Rp <?= number_format($res['uang_dp'], 0, ',', '.') ?></td>
                                        <td class="px-8 py-6">
                                            <?php if ($isPending): ?>
                                                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-tighter bg-amber-100 text-amber-700">
                                                    Menunggu Konfirmasi Admin
                                                </span>
                                            <?php else: ?>
                                                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-tighter bg-emerald-100 text-emerald-700">
                                                    Sukses (Terjadwal)
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-8 py-6 text-center">
                                            <?php if ($isPending): ?>
                                                <a href="batal_booking.php?id_res=<?= $res['id_reservasi'] ?>"
                                                    onclick="return confirm('Apakah Anda yakin ingin membatalkan? DP tidak dapat dikembalikan.')"
                                                    class="text-rose-500 font-bold text-xs uppercase hover:underline decoration-2 underline-offset-4">
                                                    Batalkan
                                                </a>
                                            <?php else: ?>
                                                <span class="text-slate-300 font-bold text-xs uppercase italic">Terkonfirmasi</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                            <?php endforeach;
                            endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <section class="max-w-7xl mx-auto px-6 py-24 border-t border-slate-200">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div>
                <h3 class="text-4xl font-extrabold text-slate-900 mb-6 leading-tight">Hubungi Host Lokal Kami</h3>
                <p class="text-slate-500 mb-10 text-lg">Punya pertanyaan khusus mengenai fasilitas atau request tertentu? Kami siap membantu liburan Anda di Pekutatan menjadi tak terlupakan.</p>
                <div class="space-y-6">
                    <div class="flex items-center gap-4 text-slate-700 font-semibold italic">
                        <span class="bg-slate-100 p-3 rounded-2xl text-xl">📍</span>
                        Pekutatan, Jembrana, Bali
                    </div>
                    <div class="flex items-center gap-4 text-slate-700 font-semibold italic">
                        <span class="bg-slate-100 p-3 rounded-2xl text-xl">💬</span>
                        +62 812-3456-7890 (WhatsApp)
                    </div>
                </div>
            </div>
            <div class="bg-emerald-600 rounded-[3rem] p-12 text-white shadow-2xl shadow-emerald-200 relative overflow-hidden group">
                <div class="relative z-10">
                    <h4 class="text-3xl font-bold mb-4">Butuh Bantuan Cepat?</h4>
                    <p class="text-emerald-100 mb-10 text-lg opacity-90 italic">"Kami memastikan setiap tamu mendapatkan layanan terbaik seolah di rumah sendiri."</p>
                    <a href="https://wa.me/6281234567890" class="bg-white text-emerald-600 px-10 py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-emerald-50 transition-all inline-block shadow-lg active:scale-95">
                        Chat Sekarang
                    </a>
                </div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-emerald-500 rounded-full opacity-50 group-hover:scale-150 transition-all duration-700"></div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-100 py-16">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-slate-400 text-sm font-medium italic">&copy; 2026 Pekutatan Stay Bali. Crafted for Comfort.</p>
            <div class="flex gap-8 text-slate-400 text-xs font-bold uppercase tracking-widest">
                <a href="#" class="hover:text-emerald-600 transition">Privacy</a>
                <a href="#" class="hover:text-emerald-600 transition">Terms</a>
                <a href="#" class="hover:text-emerald-600 transition">Instagram</a>
            </div>
        </div>
    </footer>

    <script>
        if (window.history.replaceState) {
            const url = new URL(window.location.href);
            url.searchParams.delete('status');
            window.history.replaceState({
                path: url.href
            }, '', url.href);
        }
    </script>

</body>

</html>