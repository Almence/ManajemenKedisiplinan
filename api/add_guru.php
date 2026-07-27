<?php
include "db.php";

$nip = $_POST['nip'];
$nama_guru = $_POST['nama_guru'];
$peran = $_POST['peran'];

$query = $koneksi->prepare("INSERT INTO siswa (nip, nama_guru, peran) VALUES (?, ?, ?)");
$query->bind_param("sss", $nip, $nama_guru, $peran);

if ($query->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
?>