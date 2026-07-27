<?php
include "db.php";

$query = "
    SELECT 
        kehadiran.id_kehadiran,
        kehadiran.tanggal,
        kehadiran.jam,
        kehadiran.status,
        siswa.nama_siswa,
        guru.nama_guru
    FROM kehadiran
    INNER JOIN siswa ON kehadiran.id_siswa = siswa.id_siswa
    INNER JOIN guru ON kehadiran.id_guru = guru.id_guru
";

$conditions = [];
$orderBy = "ORDER BY kehadiran.tanggal DESC, kehadiran.jam DESC";

if (isset($_GET['status']) && $_GET['status'] !== '') {
    $status = mysqli_real_escape_string($koneksi, $_GET['status']);
    $conditions[] = "kehadiran.status = '$status'";
}

if (isset($_GET['guru']) && $_GET['guru'] !== '') {
    $guru = mysqli_real_escape_string($koneksi, $_GET['guru']);
    $conditions[] = "kehadiran.id_guru = '$guru'";
}

if (isset($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'tanggal_asc':
            $orderBy = "ORDER BY kehadiran.tanggal ASC, kehadiran.jam ASC";
            break;
        case 'tanggal_desc':
            $orderBy = "ORDER BY kehadiran.tanggal DESC, kehadiran.jam DESC";
            break;
        case 'siswa_asc':
            $orderBy = "ORDER BY siswa.nama_siswa ASC";
            break;
        case 'siswa_desc':
            $orderBy = "ORDER BY siswa.nama_siswa DESC";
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
