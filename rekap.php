<?php
session_start();
require_once("comm.php");
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
include "api/db.php";
$role = $_SESSION["role"];

$bulan_pilih = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_pilih = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$nama_bulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

$nama_pengguna = isset($_SESSION['nama_guru']) ? $_SESSION['nama_guru'] : 'Administrator';
$nama_avatar = strtoupper(substr($nama_pengguna, 0, 1));

// Fungsi untuk memuat data tabel rekap_bulanan
function loadRekap($koneksi)
{
    $query = "SELECT id_rekap, id_siswa, bulan, tahun, total_hadir, total_izin, 
              total_sakit, total_alpha, total_telat, total_poin 
              FROM rekap_bulanan 
              ORDER BY tahun DESC, bulan DESC";

    $result = $koneksi->query($query);

    if (!$result) {
        return array("error" => "Query gagal: " . $koneksi->error);
    }

    $data = array();
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    return $data;
}

// Ambil data rekap
$rekapData = loadRekap($koneksi);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Bulanan - Sistem Manajemen Siswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS Bawaan Tabel Abang (Sesuaikan dengan template) */
        .table-rekap {
            width: 100%;
            border-collapse: collapse;
        }

        .table-rekap th,
        .table-rekap td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        .table-rekap th {
            background-color: #f8f9fa;
        }

        /* Yang ini default disembunyikan di layar, tapi dimunculkan pas cetak PDF */
        .print-only {
            display: none;
        }

        @media print {

            /* GANTI NAMA CLASS INI SESUAI TEMPLATE ABANG */
            /* Biasanya sidebar namanya .sidebar, navbar namanya .navbar atau .header */
            .sidebar,
            .content-header,
            .topbar,
            .navbar,
            aside,
            header,
            .no-print {
                display: none !important;
            }

            /* Hilangkan margin, background jadi putih polos */
            body {
                background-color: white !important;
                margin: 0;
                padding: 0;
            }

            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 0 !important;
            }

            /* Munculkan elemen khusus cetak (Kop surat & TTD) */
            .print-only {
                display: block !important;
            }

            .table-rekap th {
                background-color: #e0e0e0 !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            Go<span>Discipline</span>
        </div>
        <ul class="sidebar-menu">
            <?php if ($role === 'BK'): ?>
                <?php bk_nav(); ?>
            <?php elseif ($role === 'Admin'): ?>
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
                    <h1>Rekap Bulanan</h1>
                    <p style="color: var(--text-muted); margin-top: 6px;">Data rekap kehadiran dan poin siswa per bulan.
                    </p>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-body">
                <div class="no-print" style="margin-bottom: 20px; display: flex; gap: 10px; align-items: center;">
                    <form method="GET" action="rekap.php"
                        style="display: flex; gap: 10px; align-items: center; width: 100%;">
                        <label>Bulan:</label>
                        <select name="bulan" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                            <?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="<?= str_pad($i, 2, "0", STR_PAD_LEFT) ?>" <?= ($bulan_pilih == $i) ? 'selected' : '' ?>>
                                    <?= $nama_bulan[$i] ?>
                                </option>
                            <?php endfor; ?>
                        </select>

                        <label>Tahun:</label>
                        <select name="tahun" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                            <?php for ($t = 2024; $t <= date('Y'); $t++): ?>
                                <option value="<?= $t ?>" <?= ($tahun_pilih == $t) ? 'selected' : '' ?>><?= $t ?></option>
                            <?php endfor; ?>
                        </select>

                        <button type="submit"
                            style="padding: 8px 15px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">Tampilkan</button>

                        <button type="button" onclick="window.print()"
                            style="margin-left: auto; padding: 8px 15px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer;">
                            🖨️ Ekspor PDF
                        </button>
                    </form>
                </div>

                <div class="print-only" style="text-align: center; margin-bottom: 20px;">
                    <h2 style="margin: 0;">REKAPITULASI KEDISIPLINAN SISWA</h2>
                    <h3 style="margin: 5px 0;">SMKN 5 SURAKARTA</h3>
                    <p>Periode: <strong><?= $nama_bulan[(int) $bulan_pilih] ?> <?= $tahun_pilih ?></strong></p>
                    <hr style="border-top: 2px solid #000;">
                </div>

                <table class="table-rekap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th style="text-align: left;">Nama Siswa</th>
                            <th>Hadir</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Alpha</th>
                            <th>Poin Pelanggaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query sakti untuk menghitung otomatis langsung dari 3 tabel
                        $sql = "
            SELECT 
                s.id_siswa, 
                s.nama_siswa,
                (SELECT COUNT(*) FROM kehadiran k WHERE k.id_siswa = s.id_siswa AND k.status = 'Masuk' AND MONTH(k.tanggal) = '$bulan_pilih' AND YEAR(k.tanggal) = '$tahun_pilih') as total_hadir,
                (SELECT COUNT(*) FROM perijinan p WHERE p.id_siswa = s.id_siswa AND p.status = 'Izin' AND p.status_konfirmasi = 'Disetujui' AND MONTH(p.tanggal) = '$bulan_pilih' AND YEAR(p.tanggal) = '$tahun_pilih') as total_izin,
                (SELECT COUNT(*) FROM perijinan p WHERE p.id_siswa = s.id_siswa AND p.status = 'Sakit' AND p.status_konfirmasi = 'Disetujui' AND MONTH(p.tanggal) = '$bulan_pilih' AND YEAR(p.tanggal) = '$tahun_pilih') as total_sakit,
                IFNULL((SELECT SUM(jp.poin) FROM pelanggaran_siswa ps JOIN jenis_pelanggaran jp ON ps.id_jenis_pelanggaran = jp.id_jenis_pelanggaran WHERE ps.id_siswa = s.id_siswa AND MONTH(ps.tanggal) = '$bulan_pilih' AND YEAR(ps.tanggal) = '$tahun_pilih'), 0) as total_poin
            FROM siswa s
            ORDER BY s.nama_siswa ASC
        ";

                        $result = mysqli_query($koneksi, $sql);
                        $no = 1;

                        while ($row = mysqli_fetch_assoc($result)):
                            $hari_efektif = 20; // Asumsi sekolah 20 hari/bulan
                            $total_kehadiran = $row['total_hadir'] + $row['total_izin'] + $row['total_sakit'];
                            $total_alpha = $hari_efektif - $total_kehadiran;
                            if ($total_alpha < 0)
                                $total_alpha = 0;
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td style="text-align: left;"><?= htmlspecialchars($row['nama_siswa']); ?></td>
                                <td><?= $row['total_hadir']; ?></td>
                                <td><?= $row['total_izin']; ?></td>
                                <td><?= $row['total_sakit']; ?></td>
                                <td style="color: <?= ($total_alpha > 0) ? 'red' : 'inherit'; ?>"><?= $total_alpha; ?></td>
                                <td
                                    style="font-weight: bold; color: <?= ($row['total_poin'] >= 20) ? 'red' : 'inherit'; ?>">
                                    <?= $row['total_poin']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <div class="print-only" style="margin-top: 50px; text-align: right;">
                    <div style="display: inline-block; text-align: center; width: 250px;">
                        <p>Surakarta, <?= date('d') ?> <?= $nama_bulan[(int) date('m')] ?> <?= date('Y') ?></p>
                        <p>Mengetahui,</p>
                        <p><strong>Kepala Urusan Kesiswaan</strong></p>
                        <br><br><br>
                        <p style="margin-bottom: 0;">___________________________</p>
                        <p style="margin-top: 5px;">NIP. .........................</p>
                    </div>
                </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>

<?php
$koneksi->close();
?>