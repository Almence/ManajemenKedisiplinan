<?php
include "db.php";

$gender = $_GET['gender'] ?? '';
$sort   = $_GET['sort'] ?? 'terbaru';
$kelas  = $_GET['kelas'] ??'';

$query = "
    SELECT
    siswa.id_siswa,
    siswa.nis,
    siswa.nama_siswa,
    siswa.jenis_kelamin,
    kelas.nama_kelas
FROM siswa
INNER JOIN kelas ON siswa.id_kelas = kelas.id_kelas
WHERE 1=1
";

if ($gender === "L" || $gender === "P") {
    $query .= " AND jenis_kelamin = '$gender'"; 
}

if ($kelas !== "") {
    $angka_id_kelas = intval($kelas);
    $query .= " AND id_kelas = $angka_id_kelas";
}

// 4. Tambahkan Urutan ORDER BY (menggunakan teknik Whitelist biar aman)
if ($sort === "nis_asc") {
    $query .= " ORDER BY nis ASC";
} elseif ($sort === "nama_asc") {
    $query .= " ORDER BY nama_siswa ASC";
} elseif ($sort === "nama_desc") {
    $query .= " ORDER BY nama_siswa DESC";
} else {
    // Default: Urutkan berdasarkan ID terbesar (paling baru masuk)
    $query .= " ORDER BY id_siswa DESC";
}

$result = mysqli_query($koneksi, $query);

$data = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}

echo json_encode($data);
?>