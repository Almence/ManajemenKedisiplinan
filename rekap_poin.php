<?php
session_start();
include "api/db.php";
require_once "comm.php";

// Pastikan hanya Admin/BK yang bisa lihat rekap sanksi ini
if (!isset($_SESSION["login"]) || ($_SESSION["role"] !== 'BK' && $_SESSION["role"] !== 'Admin')) {
    header("Location: login.php");
    exit;
}
$role = $_SESSION["role"];
$nama_pengguna = isset($_SESSION['nama_guru']) ? $_SESSION['nama_guru'] : 'Administrator';
$nama_avatar = strtoupper(substr($nama_pengguna, 0, 1));

// Query Sakti: Menggabungkan 3 tabel (pelanggaran, jenis, dan tindak lanjut)
$sql = "SELECT 
            rekap.id_siswa,
            rekap.nama_siswa, 
            rekap.total_poin, 
            tl.tindakan AS sanksi_saat_ini
        FROM (
            SELECT 
                ps.id_siswa, 
                s.nama_siswa, 
                SUM(jp.poin) as total_poin
            FROM pelanggaran_siswa ps
            JOIN siswa s ON ps.id_siswa = s.id_siswa
            JOIN jenis_pelanggaran jp ON ps.id_jenis_pelanggaran = jp.id_jenis_pelanggaran
            GROUP BY ps.id_siswa
        ) AS rekap
        LEFT JOIN tindak_lanjut tl 
            ON rekap.total_poin BETWEEN tl.min_poin AND tl.maks_poin
        ORDER BY rekap.total_poin DESC";

$result = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rekap Poin & Sanksi Siswa</title>
    <link rel="stylesheet" href="style.css">
    <style>

    </style>
</head>

<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            Go<span>Discipline</span>
        </div>
        <ul class="sidebar-menu">
            <?php if ($_SESSION['role'] === 'BK'): ?>
                <?php bk_nav(); ?>
            <?php elseif ($_SESSION['role'] === 'Admin'): ?>
                <?php admin_nav(); ?>
            <?php else: ?>
                <?php siswa_nav(); ?>
            <?php endif; ?>
        </ul>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <?php
            if (!isset($_SESSION["kode_user"])):
                ?>
                <a href="login.php">
                    <button type="button">
                        Login
                    </button>
                </a>

            <?php elseif (isset($_SESSION["kode_user"])): ?>
                <a href="logout.php">
                    <button type="button" class="button-logout">
                        Logout
                    </button>
                </a>

            <?php endif; ?>
            <div class="user-info">
                <div style="text-align: right;">
                    <strong><?= htmlspecialchars($nama_pengguna); ?></strong>
                    <div class="role"><?= htmlspecialchars($role); ?></div>
                </div>
                <div class="avatar"><?= htmlspecialchars($nama_avatar); ?></div>
            </div>
        </header>

        <main class="content">
            <div class="content-header">
                <div>
                    <h1>Rekapitulasi Poin & Sanksi</h1>
                    <p style="color: var(--text-muted); margin-top: 5px;">Daftar siswa beserta total akumulasi poin dan
                        tindakan disiplin yang harus diambil sesuai aturan
                        sekolah.</p>
                </div>
            </div>
            <div class="data-card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>NAMA SISWA</th>
                                <th>TOTAL POIN</th>
                                <th>TINDAK LANJUT / SANKSI</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0):
                                while ($row = mysqli_fetch_assoc($result)):
                                    ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($row['nama_siswa']); ?></strong></td>
                                        <td><span class="badge-poin"><?= $row['total_poin']; ?> Poin</span></td>
                                        <td class="sanksi-text">
                                            <?= $row['sanksi_saat_ini'] ?? '<span style="color:#b2bec3;">Belum ada sanksi</span>'; ?>
                                        </td>
                                        <td>
                                            <a href="riwayat_pelanggaran.php?id_siswa=<?= $row['id_siswa']; ?>"
                                                class="btn-detail">Lihat
                                                Kronologi</a>
                                        </td>
                                    </tr>
                                    <?php
                                endwhile;
                            else:
                                ?>
                                <tr>
                                    <td colspan="4" style="text-align:center; padding: 30px; color: #b2bec3;">Belum ada data
                                        pelanggaran
                                        yang tercatat.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

</body>

</html>