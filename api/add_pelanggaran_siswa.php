<?php
include "db.php";

$id_siswa = $_POST['id_siswa'];
$id_guru = $_POST['id_guru'];
$id_jenis_pelanggaran = $_POST['id_jenis_pelanggaran'];
$tanggal = $_POST['tanggal'];
$keterangan = $_POST['keterangan'];

$query = $koneksi->prepare("INSERT INTO pelanggaran_siswa (id_siswa, id_guru, id_jenis_pelanggaran, tanggal, keterangan) VALUES (?, ?, ?, ?, ?)");
$query->bind_param("iisss", $id_siswa, $id_guru, $id_jenis_pelanggaran, $tanggal, $keterangan);

if ($query->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
?>