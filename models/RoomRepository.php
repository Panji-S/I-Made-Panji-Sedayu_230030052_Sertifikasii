<?php

namespace App\Models;

use PDO;

class RoomRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAllRooms(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM kamar ORDER BY id_kamar DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $query = "SELECT * FROM kamar WHERE id_kamar = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function save(string $number, string $type, float $price): bool
    {
        $query = "INSERT INTO kamar (nomor_kamar, tipe_kamar, harga_per_malam, status_kamar) 
                  VALUES (:number, :type, :price, 'Tersedia')";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':number', $number);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':price', $price);
        return $stmt->execute();
    }

    public function update(int $id, string $number, string $type, float $price): bool
    {
        $query = "UPDATE kamar 
                  SET nomor_kamar = :number, tipe_kamar = :type, harga_per_malam = :price 
                  WHERE id_kamar = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':number', $number);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':price', $price);
        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $query = "DELETE FROM kamar WHERE id_kamar = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Booking dengan sistem DP dan Nomor Telepon
     * Memperbaiki error parameter mismatch dan typo variabel
     */
    public function createBookingWithDP($userId, $roomId, $noTelp, $in, $out, $dur, $total, $dp): bool {
    try {
        $this->db->beginTransaction();

        $query = "INSERT INTO reservasi (id_user, id_kamar, no_telp, tgl_checkin, tgl_checkout, durasi, total_bayar, uang_dp, status_bayar) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId, $roomId, $noTelp, $in, $out, $dur, $total, $dp]);

        // Opsional: Anda tetap bisa mengupdate status kamar ke 'Booking' 
        // tapi ketersediaan utama kini berdasarkan tanggal di kalender.
        $this->db->prepare("UPDATE kamar SET status_kamar = 'Terisi' WHERE id_kamar = ?")->execute([$roomId]);

        $this->db->commit();
        return true;
    } catch (\Exception $e) {
        $this->db->rollBack();
        return false;
    }
}

    public function cancelBooking(int $resId, int $roomId): bool
    {
        try {
            $this->db->beginTransaction();
            
            // Ubah status reservasi menjadi Batal
            $this->db->prepare("UPDATE reservasi SET status_bayar = 'Batal' WHERE id_reservasi = ?")->execute([$resId]);
            
            // Kemar diarahkan ke Maintenance untuk pengecekan admin
            $this->db->prepare("UPDATE kamar SET status_kamar = 'Maintenance' WHERE id_kamar = ?")->execute([$roomId]);
            
            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function konfirmasiPembayaran(int $resId): bool 
    {
        // Admin mengonfirmasi bahwa DP sudah masuk
        $query = "UPDATE reservasi SET status_bayar = 'Lunas' WHERE id_reservasi = ?";
        return $this->db->prepare($query)->execute([$resId]);
    }

    public function updateRoomStatus(int $id, string $status): bool
    {
        // Digunakan admin untuk merubah status manual (misal dari Maintenance ke Tersedia)
        return $this->db->prepare("UPDATE kamar SET status_kamar = ? WHERE id_kamar = ?")->execute([$status, $id]);
    }

    // Tambahkan fungsi ini di RoomRepository.php

public function getBookedDates(int $roomId): array {
    $query = "SELECT tgl_checkin, durasi FROM reservasi 
              WHERE id_kamar = ? AND status_bayar != 'Batal'";
    $stmt = $this->db->prepare($query);
    $stmt->execute([$roomId]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $bookedDates = [];
    foreach ($results as $row) {
        for ($i = 0; $i < $row['durasi']; $i++) {
            $date = date('Y-m-d', strtotime($row['tgl_checkin'] . " + $i days"));
            $bookedDates[] = $date;
        }
    }
    return $bookedDates; // Mengembalikan array tanggal yang sudah tidak bisa dipilih
}
}