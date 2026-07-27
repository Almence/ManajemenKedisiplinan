<?php
include "db.php";

$query = "
    SELECT 
        kelas.id_kelas,
        kelas.nama_kelas,
        guru.nama_guru
    FROM kelas
    INNER JOIN guru ON kelas.wali_kelas = guru.id_guru
";

$conditions = [];
$orderBy = "ORDER BY kelas.nama_kelas ASC"; // default sort

// Filter by wali kelas
if (isset($_GET['wali']) && !empty($_GET['wali'])) {
    $wali = mysqli_real_escape_string($koneksi, $_GET['wali']);
    $conditions[] = "kelas.wali_kelas = '$wali'";
}

// Sort options
if (isset($_GET['sort'])) {
    $sort = $_GET['sort'];
    switch ($sort) {
        case 'nama_asc':
            $orderBy = "ORDER BY kelas.nama_kelas ASC";
            break;
        case 'nama_desc':
            $orderBy = "ORDER BY kelas.nama_kelas DESC";
            break;
        case 'wali_asc':
            $orderBy = "ORDER BY guru.nama_guru ASC";
            break;
        case 'wali_desc':
            $orderBy = "ORDER BY guru.nama_guru DESC";
            break;
        default:
            $orderBy = "ORDER BY kelas.nama_kelas ASC";
    }
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " " . $orderBy;

$result = mysqli_query($koneksi, $query);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

// Kirim data dalam format JSON ke JavaScript
echo json_encode($data);
?>