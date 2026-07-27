<?php
session_start();
include "api/db.php"; // Manggil db.php dari dalam folder api

$kode_user = $_POST["kode_user"] ?? "";
$password = $_POST["password"] ?? "";
$role_dipilih = $_POST["role"] ?? "";

$query = $koneksi->prepare("SELECT * FROM akun WHERE kode_user = ?");
$query->bind_param("s", $kode_user);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if ($password === $user["password"]) {
        if ($role_dipilih === $user["role"]) {
            
            $_SESSION["login"] = true;
            $_SESSION["kode_user"] = $user["kode_user"];
            $_SESSION["role"] = $user["role"]; 
            
            // Kalau Siswa, ambil ID Siswa dari tabel siswa
            if ($user["role"] === 'Siswa') {
                $query_siswa = $koneksi->prepare("SELECT id_siswa, nama_siswa FROM siswa WHERE nis = ?");
                $query_siswa->bind_param("s", $user["kode_user"]);
                $query_siswa->execute();
                $res_siswa = $query_siswa->get_result();
                
                if ($res_siswa->num_rows === 1) {
                    $data_siswa = $res_siswa->fetch_assoc();
                    $_SESSION["id_siswa"] = $data_siswa["id_siswa"];
                    $_SESSION["nama_siswa"] = $data_siswa["nama_siswa"];
                }
            } elseif ($user["role"] === 'BK' || $user["role"] === 'Admin') {
                // Cari data guru berdasarkan NIP (kode_user)
                $query_guru = $koneksi->prepare("SELECT id_guru, nama_guru FROM guru WHERE nip = ?");
                $query_guru->bind_param("s", $user["kode_user"]);
                $query_guru->execute();
                $res_guru = $query_guru->get_result();
                
                if ($res_guru->num_rows === 1) {
                    $data_guru = $res_guru->fetch_assoc();
                    // Simpan data guru ke session
                    $_SESSION["id_guru"] = $data_guru["id_guru"];
                    $_SESSION["nama_guru"] = $data_guru["nama_guru"];
                } else {
                    // Kalau Adminnya bukan dari tabel guru, bisa diisi default
                    $_SESSION["nama_guru"] = "Administrator";
                }
            }

            // Berhasil login, arahkan ke halaman kehadiran
            header("Location: index.php");
            exit;
            
        } else {
            header("Location: login.php?error=RoleSalah"); exit;
        }
    } else {
        header("Location: login.php?error=PasswordSalah"); exit;
    }
} else {
    header("Location: login.php?error=UserTidakDitemukan"); exit;
}
?>