<?php
session_start();
header('Content-Type: application/json');
include "db.php";

if (!isset($_SESSION["login"]) || ($_SESSION["role"] !== 'Guru' && $_SESSION["role"] !== 'Admin' && $_SESSION["role"] !== 'BK')) {
    echo json_encode(["status" => "error", "message" => "Akses ditolak. Khusus Guru/Admin/BK!"]);
    exit;
}

$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if (isset($data['id_izin'], $data['status_baru'])) {
    $id_izin = intval($data['id_izin']);
    $status_baru = $data['status_baru'];
    $allowed_status = ['Disetujui', 'Ditolak'];

    if (!in_array($status_baru, $allowed_status, true)) {
        echo json_encode(["status" => "error", "message" => "Status konfirmasi tidak valid"]);
        exit;
    }

    $id_guru_login = isset($_SESSION['id_guru']) ? intval($_SESSION['id_guru']) : null;

    if ($id_guru_login !== null) {
        $query = $koneksi->prepare("UPDATE perijinan SET status_konfirmasi = ?, id_guru = ? WHERE id_perijinan = ?");
        $query->bind_param("sii", $status_baru, $id_guru_login, $id_izin);
    } else {
        $query = $koneksi->prepare("UPDATE perijinan SET status_konfirmasi = ? WHERE id_perijinan = ?");
        $query->bind_param("si", $status_baru, $id_izin);
    }

    if ($query->execute()) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $koneksi->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
}
?>