<?php
session_start();
include "db.php";

// Pastikan pengguna sudah login
if (!isset($_SESSION["login"])) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(["status" => "error", "message" => "Akses Ditolak!"]); 
        exit;
    }
    die("Akses Ditolak!");
}

$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    header('Content-Type: application/json');
    
    // 1. Tangkap data dari form
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'Siswa' && isset($_SESSION['id_siswa'])) {
        $id_siswa = intval($_SESSION['id_siswa']);
    } elseif (isset($_POST['id_siswa'])) {
        $id_siswa = intval($_POST['id_siswa']);
    } else {
        echo json_encode(["status" => "error", "message" => "ID siswa tidak tersedia."]);
        exit;
    }

    $tanggal = $_POST['tanggal'] ?? '';
    $status = $_POST['status'] ?? '';
    $alasan = $_POST['alasan'] ?? '';
    
    // 2. Proses Upload Foto Bukti
    $nama_file = $_FILES['foto_bukti']['name'];
    $ukuran_file = $_FILES['foto_bukti']['size'];
    $tmp_file = $_FILES['foto_bukti']['tmp_name'];
    $error_file = $_FILES['foto_bukti']['error'];

    // Cek apakah ada file yang diupload dan tidak error
    if ($error_file === 0) {
        
        // Bikin nama file unik biar tidak tertimpa foto orang lain
        $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_file_baru = 'izin_' . $id_siswa . '_' . time() . '.' . $ekstensi;
        
        // Simpan ke folder uploads (sama kayak folder foto absen)
        $path_simpan = '../uploads/ijin/' . $nama_file_baru;

        if (move_uploaded_file($tmp_file, $path_simpan)) {
            
            // 3. Simpan ke Database
            // Perhatikan: id_guru kita isi dengan NULL secara eksplisit
            $query = $koneksi->prepare("INSERT INTO perijinan (id_siswa, id_guru, tanggal, status, alasan, foto_bukti, status_konfirmasi) VALUES (?, NULL, ?, ?, ?, ?, 'Pending')");
            
            $query->bind_param("issss", $id_siswa, $tanggal, $status, $alasan, $nama_file_baru);

            if ($query->execute()) {
                if ($isAjax) {
                    echo json_encode(["status" => "success"]);
                } else {
                    echo "<script>
                        alert('Pengajuan izin berhasil dikirim!');
                        window.location.href = '../index.php';
                      </script>";
                }
            } else {
                $message = "Gagal menyimpan ke database: " . $query->error;
                if ($isAjax) {
                    echo json_encode(["status" => "error", "message" => $message]);
                } else {
                    echo $message;
                }
            }
        } else {
            $message = "Gagal mengunggah foto bukti.";
            if ($isAjax) {
                echo json_encode(["status" => "error", "message" => $message]);
            } else {
                echo $message;
            }
        }
    } else {
        $message = "Error pada file foto yang diunggah.";
        if ($isAjax) {
            echo json_encode(["status" => "error", "message" => $message]);
        } else {
            echo $message;
        }
    }
    exit;
}
?>