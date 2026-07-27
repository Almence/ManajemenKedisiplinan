<?php
include "db.php";
session_start();
if ($_SESSION['role'] === 'Siswa') {
    echo json_encode(["status" => "error", "message" => "Hacker dilarang masuk! Siswa tidak boleh menghapus data."]);
    exit;
}
error_reporting(0);
header('Content-Type: application/json');

// Tangkap 3 data dari JavaScript
$tabel    = $_POST['tabel'] ?? '';
$kolom_id = $_POST['kolom_id'] ?? '';
$id       = $_POST['id'] ?? '';

// 1. WHITELIST KEAMANAN: Tulis semua nama 7 tabel kamu di sini
$tabel_valid = ['siswa', 'guru', 'kelas', 'perijinan', 'pelanggaran_siswa', 'kehadiran', 'jenis_pelanggaran'];

// Kalau ada yang ngirim nama tabel selain di atas, tolak!
if (!in_array($tabel, $tabel_valid)) {
    echo json_encode(["status" => "error", "message" => "Tabel tidak valid!"]);
    exit;
}

// 2. Siapkan query dinamis (Tabel dan Kolom disisipkan, ID tetap pakai ?)
$query = $koneksi->prepare("DELETE FROM $tabel WHERE $kolom_id = ?");

// "s" = string (bisa menangani angka maupun huruf dengan aman)
$query->bind_param("s", $id);

// 3. Eksekusi
if ($query->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    // Tangkap kode error dari MySQL
    $error_code = $koneksi->errno;
    
    // Kode 1451 adalah error Foreign Key Constraint (Data sedang dipakai tabel lain)
    if ($error_code == 1451) {
        echo json_encode([
            "status" => "error", 
            "message" => "Gagal! Data ini tidak bisa dihapus karena masih memiliki riwayat (pelanggaran/perijinan/kehadiran)."
        ]);
    } else {
        // Error lainnya
        echo json_encode([
            "status" => "error", 
            "message" => "Error Sistem: " . $query->error
        ]);
    }
}
?>