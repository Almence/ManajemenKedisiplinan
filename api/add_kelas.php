<?php
include "db.php";

$nama_kelas = $_POST['nama_kelas'];
$wali_kelas = $_POST['wali_kelas'];

$query = $koneksi->prepare("INSERT INTO kelas (nama_kelas, wali_kelas) VALUES (?, ?)");
$query->bind_param("ss", $nama_kelas, $wali_kelas);

if ($query->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
?>