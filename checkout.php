<?php
session_start();
require_once 'autoload.php';

use App\Models\RoomRepository;
use App\Config\Database;

// PROTEKSI: Pastikan user sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Tamu') {
    header("Location: login.php");
    exit();
}

// Ambil ID User dari session (Pastikan namanya sama dengan saat Login)
$id_user_session = $_SESSION['id_user'] ?? $_SESSION['user_id'] ?? null;

$repository = new RoomRepository((new Database())->getConnection());
$roomData = $repository->getById((int)$_GET['id']);

if (!$roomData) {
    header("Location: index.php");
    exit();
}

$bookedDates = $repository->getBookedDates((int)$_GET['id']);
$jsonBookedDates = json_encode($bookedDates);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Booking - Pekutatan Stay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/material_green.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<body class="bg-slate-50 p-6 md:p-10">
    <div class="max-w-2xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <h3 class="text-xl font-bold mb-4 text-slate-800">Detail Kamar</h3>
            <div class="aspect-video rounded-xl overflow-hidden mb-4">
                <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover" alt="Room">
            </div>
            <p class="text-slate-500 text-sm">Nomor Kamar</p>
            <p class="text-lg font-bold mb-2"><?= htmlspecialchars($roomData['nomor_kamar']) ?> (<?= htmlspecialchars($roomData['tipe_kamar']) ?>)</p>
            <p class="text-emerald-600 font-bold text-xl">
                Rp <?= number_format($roomData['harga_per_malam'], 0, ',', '.') ?> 
                <span class="text-slate-400 font-normal text-sm">/ malam</span>
            </p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-lg border border-slate-100">
            <h2 class="text-2xl font-bold mb-6 text-slate-800">Atur Jadwal</h2>
            
            <form action="proses_booking.php" method="POST">
                <input type="hidden" name="id_kamar" value="<?= $roomData['id_kamar'] ?>">
                <input type="hidden" name="id_user" value="<?= $id_user_session ?>">
                <input type="hidden" name="harga_per_malam" value="<?= $roomData['harga_per_malam'] ?>">
                
                <div class="mb-6">
                    <label class="block text-sm font-bold mb-2 text-slate-700">Pilih Tanggal Menginap</label>
                    <input type="text" id="date_range" name="date_range" required 
                           class="w-full p-4 border border-slate-200 rounded-xl bg-slate-50 focus:ring-2 focus:ring-emerald-500 outline-none cursor-pointer" 
                           placeholder="Pilih Tanggal...">
                </div>

                <input type="hidden" name="tgl_checkin" id="tgl_checkin">
                <input type="hidden" name="tgl_checkout" id="tgl_checkout">
                <input type="hidden" name="durasi" id="durasi_input">
                <input type="hidden" name="uang_dp" id="input_dp">
                <input type="hidden" name="total_bayar" id="input_total">

                <div class="mb-6">
                    <label class="block text-sm font-bold mb-2 text-slate-700">Nomor WhatsApp Aktif</label>
                    <input type="tel" name="no_telp" placeholder="08..." required 
                           class="w-full p-3 border border-slate-200 rounded-xl outline-none focus:border-emerald-500">
                </div>

                <div id="summary" class="hidden mb-6 p-4 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-slate-500">Durasi:</span>
                        <span id="display_durasi" class="font-bold">0 Malam</span>
                    </div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-slate-500">Total Harga:</span>
                        <span id="display_total" class="font-bold">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-lg border-t border-slate-200 pt-2">
                        <span class="font-bold text-slate-800">DP Dibayar (30%):</span>
                        <span id="display_dp" class="font-bold text-emerald-600">Rp 0</span>
                    </div>
                </div>

                <div class="mb-6 p-4 bg-amber-50 rounded-xl border border-amber-100">
                    <h4 class="text-xs font-bold text-amber-800 mb-1 uppercase tracking-wider text-center">Rekening Pembayaran DP</h4>
                    <p class="text-lg font-mono font-bold text-center">BCA: 123-456-7890</p>
                    <p class="text-[10px] text-amber-700 text-center uppercase font-bold">A/N: Pekutatan Stay Management</p>
                </div>

                <button type="submit" class="w-full bg-slate-900 text-white p-4 rounded-xl font-bold hover:bg-emerald-600 transition-all shadow-lg active:scale-95">
                    Konfirmasi & Pesan Sekarang
                </button>
            </form>
        </div>
    </div>

    <script>
        const hargaPerMalam = <?= (float)$roomData['harga_per_malam'] ?>;
        const disabledDates = <?= $jsonBookedDates ?>;

        flatpickr("#date_range", {
            mode: "range",
            minDate: "today",
            dateFormat: "Y-m-d",
            disable: disabledDates,
            onClose: function(selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {
                    const diffTime = Math.abs(selectedDates[1] - selectedDates[0]);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    
                    const total = hargaPerMalam * diffDays;
                    const dp = total * 0.3;

                    // Set values ke input hidden
                    document.getElementById('tgl_checkin').value = instance.formatDate(selectedDates[0], "Y-m-d");
                    document.getElementById('tgl_checkout').value = instance.formatDate(selectedDates[1], "Y-m-d");
                    document.getElementById('durasi_input').value = diffDays;
                    document.getElementById('input_dp').value = dp;
                    document.getElementById('input_total').value = total;
                    
                    // Tampilkan UI summary
                    document.getElementById('summary').classList.remove('hidden');
                    document.getElementById('display_durasi').innerText = diffDays + ' Malam';
                    document.getElementById('display_total').innerText = 'Rp ' + total.toLocaleString('id-ID');
                    document.getElementById('display_dp').innerText = 'Rp ' + dp.toLocaleString('id-ID');
                }
            }
        });
    </script>
</body>
</html>