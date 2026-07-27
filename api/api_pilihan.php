<?php
include "db.php";

// Ambil data siswa
$query_siswa = mysqli_query($koneksi, "SELECT id_siswa, nama_siswa FROM siswa ORDER BY nama_siswa ASC");
$data_siswa = [];
while ($row = mysqli_fetch_assoc($query_siswa)) {
    $data_siswa[] = $row;
}

// Ambil data guru
$query_guru = mysqli_query($koneksi, "SELECT id_guru, nama_guru FROM guru ORDER BY nama_guru ASC");
$data_guru = [];
while ($row = mysqli_fetch_assoc($query_guru)) {
    $data_guru[] = $row;
}

$query_kelas = mysqli_query($koneksi,"SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC");
$data_kelas = [];
while ($row = mysqli_fetch_assoc($query_kelas)) {
    $data_kelas[] = $row;
}

$query_pelanggaran = mysqli_query($koneksi,"SELECT id_jenis_pelanggaran, nama_pelanggaran FROM jenis_pelanggaran ORDER BY nama_pelanggaran ASC");
$data_pelanggaran = [];
while ($row = mysqli_fetch_assoc($query_pelanggaran)) {
    $data_pelanggaran[] = $row;
}

// Gabungkan dan kirim sebagai JSON
echo json_encode([
    "siswa" => $data_siswa,
    "guru" => $data_guru,
    "kelas" => $data_kelas,
    "jenis_pelanggaran" => $data_pelanggaran
]);
?>