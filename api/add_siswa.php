<?php
include "db.php";

$nis = $_POST['nis'];
$nama_siswa = $_POST['nama_siswa'];
$id_kelas = $_POST['id_kelas'];
$jenis_kelamin = $_POST['jenis_kelamin'];

$query = $koneksi->prepare("INSERT INTO siswa (nis, nama_siswa, id_kelas, jenis_kelamin) VALUES (?, ?, ?, ?)");
$query->bind_param("ssss", $nis, $nama_siswa, $id_kelas, $jenis_kelamin);

if ($query->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
?>