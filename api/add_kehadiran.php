<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Content-Type: application/json');

include "db.php"; // Karena file ini dan db.php sama-sama di dalam folder api

// Cek apakah user berhak absen
if (!isset($_SESSION["login"]) || $_SESSION["role"] !== 'Siswa' || !isset($_SESSION["id_siswa"])) {
    echo json_encode(["status" => "error", "message" => "Akses ditolak."]);
    exit;
}

date_default_timezone_set("Asia/Jakarta");

// Tangkap kiriman Javascript
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if (isset($data['foto'], $data['lat'], $data['lng'], $data['tipe'])) {
    
    $id_siswa = $_SESSION['id_siswa']; 
    $tanggal_sekarang = date('Y-m-d');
    $jam_sekarang = date('H:i:s');
    $lat = $data['lat'];
    $lng = $data['lng'];
    $tipe = $data['tipe']; // Isinya 'Masuk' atau 'Pulang'
    
    // Pecah kode Base64 foto
    $image_parts = explode(";base64,", $data['foto']);
    
    if (count($image_parts) == 2) {
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'absen_' . $tipe . '_' . $id_siswa . '_' . time() . '.jpg';
        
        // Path simpan foto mundur 1 folder (keluar dari folder api, masuk ke uploads)
        $filePath = '../uploads/' . $fileName; 

        if (file_put_contents($filePath, $image_base64)) {
            
            // Simpan ke database
            $query = $koneksi->prepare("INSERT INTO kehadiran (id_siswa, id_guru, tanggal, jam, status, latitude, longitude, foto) VALUES (?, NULL, ?, ?, ?, ?, ?, ?)");
            $query->bind_param("issssss", $id_siswa, $tanggal_sekarang, $jam_sekarang, $tipe, $lat, $lng, $fileName);

            if ($query->execute()) {
                echo json_encode(["status" => "success", "message"=> "$tipe dicatat jam $jam_sekarang"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Error Database: " . $query->error]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal simpan foto ke folder uploads!"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Format foto rusak!"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Lokasi atau Foto tidak terbaca!"]);
}
?>