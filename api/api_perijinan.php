<?php
session_start();
include "db.php";

$query = "
    SELECT 
        perijinan.id_perijinan,
        perijinan.tanggal,
        perijinan.status,
        perijinan.status_konfirmasi,
        perijinan.alasan,
        perijinan.foto_bukti,
        siswa.nama_siswa,
        guru.nama_guru
    FROM perijinan
    INNER JOIN siswa ON perijinan.id_siswa = siswa.id_siswa
    LEFT JOIN guru ON perijinan.id_guru = guru.id_guru
";

$conditions = [];
$orderBy = "ORDER BY perijinan.tanggal DESC";

if (!isset($_SESSION["login"]) || ($_SESSION["role"] !== 'Guru' && $_SESSION["role"] !== 'Admin' && $_SESSION["role"] !== 'BK')) {
    echo json_encode(["status" => "error", "message" => "Akses ditolak. Khusus Guru/Admin/BK!"]);
    exit;
}

if (isset($_GET['status']) && $_GET['status'] !== '') {
    $status = mysqli_real_escape_string($koneksi, $_GET['status']);
    $conditions[] = "perijinan.status = '$status'";
}

if (isset($_GET['guru']) && $_GET['guru'] !== '') {
    $guru = mysqli_real_escape_string($koneksi, $_GET['guru']);
    $conditions[] = "perijinan.id_guru = '$guru'";
}

if (isset($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'tanggal_asc':
            $orderBy = "ORDER BY perijinan.tanggal ASC";
            break;
        case 'tanggal_desc':
            $orderBy = "ORDER BY perijinan.tanggal DESC";
            break;
        case 'status_asc':
            $orderBy = "ORDER BY perijinan.status ASC";
            break;
        case 'status_desc':
            $orderBy = "ORDER BY perijinan.status DESC";
            break;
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

echo json_encode($data);
?>
