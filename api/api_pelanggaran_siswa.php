<?php
include "db.php";

$query = "
    SELECT 
        pelanggaran_siswa.id_pelanggaran,
        jenis_pelanggaran.nama_pelanggaran,
        jenis_pelanggaran.kategori,
        pelanggaran_siswa.tanggal,
        pelanggaran_siswa.keterangan,
        siswa.nama_siswa,
        guru.nama_guru
    FROM pelanggaran_siswa
    INNER JOIN siswa ON pelanggaran_siswa.id_siswa = siswa.id_siswa
    INNER JOIN guru ON pelanggaran_siswa.id_guru = guru.id_guru
    INNER JOIN jenis_pelanggaran ON pelanggaran_siswa.id_jenis_pelanggaran = jenis_pelanggaran.id_jenis_pelanggaran
";

$conditions = [];
$orderBy = "ORDER BY pelanggaran_siswa.tanggal DESC";

if (isset($_GET['kategori']) && $_GET['kategori'] !== '') {
    $kategori = mysqli_real_escape_string($koneksi, $_GET['kategori']);
    $conditions[] = "jenis_pelanggaran.kategori = '$kategori'";
}

if (isset($_GET['guru']) && $_GET['guru'] !== '') {
    $guru = mysqli_real_escape_string($koneksi, $_GET['guru']);
    $conditions[] = "pelanggaran_siswa.id_guru = '$guru'";
}

if (isset($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'tanggal_asc':
            $orderBy = "ORDER BY pelanggaran_siswa.tanggal ASC";
            break;
        case 'tanggal_desc':
            $orderBy = "ORDER BY pelanggaran_siswa.tanggal DESC";
            break;
        case 'kategori_asc':
            $orderBy = "ORDER BY jenis_pelanggaran.kategori ASC";
            break;
        case 'kategori_desc':
            $orderBy = "ORDER BY jenis_pelanggaran.kategori DESC";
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
