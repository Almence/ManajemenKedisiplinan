<?php
session_start();
require_once("comm.php");
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
include "api/db.php";
$role = $_SESSION["role"];
$nama_pengguna = isset($_SESSION['nama_guru']) ? $_SESSION['nama_guru'] : 'Administrator';
$nama_avatar = strtoupper(substr($nama_pengguna, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Perijinan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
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
                    <h1>Data Perijinan</h1>
                    <p style="color: var(--text-muted); margin-top: 5px;">Kelola perijinan siswa, filter status, dan
                        urutkan hasil.</p>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">Tambah Perijinan</div>
                <div class="data-card-body">
                    <form id="formPerijinan">
                        <div class="form-group">
                            <label>Siswa:</label>
                            <select name="id_siswa" id="selectSiswa" required></select>
                        </div>
                        <div class="form-group">
                            <label>Guru Piket / BK:</label>
                            <select name="id_guru" id="selectGuru" required></select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal:</label>
                            <input type="date" name="tanggal" required>
                        </div>
                        <div class="form-group">
                            <label>Status Perijinan:</label>
                            <select name="status" id="selectStatus" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Izin">Izin</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Alasan:</label>
                            <input type="text" name="alasan" required>
                        </div>
                        <div class="form-group">
                            <label>Bukti Izin:</label>
                            <input type="file" name="foto_bukti" accept="image/*" required>
                        </div>
                        <button class="btn-submit" type="submit">Tambah Ijin</button>
                    </form>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">
                    Daftar Pengajuan Izin (Butuh Persetujuan)
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr style="background-color: #f2f2f2;">
                                <th>Nama Siswa</th>
                                <th>Tanggal Izin</th>
                                <th>Jenis</th>
                                <th>Alasan</th>
                                <th>Bukti</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Ambil data izin yang statusnya masih 'Pending'
                            $query_izin = mysqli_query($koneksi, "
                                SELECT p.*, s.nama_siswa 
                                FROM perijinan p 
                                JOIN siswa s ON p.id_siswa = s.id_siswa 
                                WHERE p.status_konfirmasi = 'Pending'
                                ORDER BY p.tanggal DESC
                            ");

                            if (mysqli_num_rows($query_izin) == 0) {
                                echo "<tr><td colspan='6'>Tidak ada pengajuan izin baru.</td></tr>";
                            }

                            while ($data = mysqli_fetch_assoc($query_izin)):
                                ?>
                                <tr>
                                    <td>
                                        <?= htmlspecialchars($data['nama_siswa']); ?>
                                    </td>
                                    <td>
                                        <?= date('d-m-Y', strtotime($data['tanggal'])); ?>
                                    </td>
                                    <td>
                                        <?= $data['status']; ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($data['alasan']); ?>
                                    </td>
                                    <td>
                                        <a href="uploads/ijin/<?= $data['foto_bukti']; ?>" target="_blank">Lihat Bukti</a>
                                    </td>
                                    <td>
                                        <button onclick="konfirmasiIzin(<?= $data['id_perijinan']; ?>, 'Disetujui')"
                                            style="background-color: #28a745; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">Setujui</button>

                                        <button onclick="konfirmasiIzin(<?= $data['id_perijinan']; ?>, 'Ditolak')"
                                            style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">Tolak</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>


                <script>
                    function konfirmasiIzin(id, aksi) {
                        if (confirm("Apakah Anda yakin ingin " + aksi + " izin ini?")) {
                            fetch('api/konfirmasi_perijinan.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ id_izin: id, status_baru: aksi })
                            })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.status === 'success') {
                                        alert('Berhasil: Izin telah ' + aksi);
                                        location.reload(); // Refresh untuk update tabel
                                    } else {
                                        alert('Gagal: ' + data.message);
                                    }
                                });
                        }
                    }
                </script>
            </div>

            <div class="data-card">
                <div class="data-card-header">
                    Data Perijinan
                    <button class="btn-primary" type="button" onclick="loadData();">Muat Ulang</button>
                </div>
                <div class="data-card-body">
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; align-items: center;">
                        <div>
                            <label>Filter Status:</label>
                            <select id="filterStatus" onchange="loadData()">
                                <option value="">Semua</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Izin">Izin</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label>Filter Guru:</label>
                            <select id="filterGuru" onchange="loadData()">
                                <option value="">Semua</option>
                            </select>
                        </div>
                        <div>
                            <label>Urutkan:</label>
                            <select id="sortData" onchange="loadData()">
                                <option value="tanggal_desc">Tanggal Terbaru</option>
                                <option value="tanggal_asc">Tanggal Terlama</option>
                                <option value="status_asc">Status A - Z</option>
                                <option value="status_desc">Status Z - A</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="tabelPerijinan">
                            <thead>
                                <tr>
                                    <th>Siswa</th>
                                    <th>Guru Piket / BK</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Status Konfirmasi</th>
                                    <th>Alasan</th>
                                    <th>Foto Bukti</th>
                                    <th>Hapus</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function loadData() {
            const status = document.getElementById("filterStatus").value;
            const guru = document.getElementById("filterGuru").value;
            const sort = document.getElementById("sortData").value;
            const url = `api/api_perijinan.php?status=${status}&guru=${guru}&sort=${sort}`;

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    const tbody = document.querySelector("#tabelPerijinan tbody");
                    let rows = "";

                    if (Array.isArray(data)) {
                        data.forEach(perijinan => {
                            rows += `
                                <tr>
                                    <td>${perijinan.nama_siswa}</td>
                                    <td>${perijinan.nama_guru || '-'}</td>
                                    <td>${perijinan.tanggal}</td>
                                    <td>${perijinan.status}</td>
                                    <td>${perijinan.status_konfirmasi || '-'}</td>
                                    <td>${perijinan.alasan}</td>
                                    <td><img src="${"uploads/ijin/" + perijinan.foto_bukti}" alt="Foto Bukti" style="max-width: 100px; max-height: 100px;"></td>
                                    <td><button type="button" onclick="hapusData('${perijinan.id_perijinan}', 'perijinan', 'id_perijinan')">Hapus</button></td>
                                </tr>
                            `;
                        });
                    } else if (data.status === 'error') {
                        alert("Gagal ambil data: " + data.message);
                    }

                    tbody.innerHTML = rows;
                });
        }

        document.getElementById("formPerijinan").addEventListener("submit", e => {
            e.preventDefault();
            const formData = new FormData(e.target);
            fetch("api/add_perijinan.php", {
                method: "POST",
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
                .then(r => r.text())
                .then(text => {
                    try {
                        return JSON.parse(text);
                    } catch (err) {
                        console.error('Response bukan JSON:', text);
                        throw new Error('Response server tidak valid. Lihat konsol.');
                    }
                })
                .then(res => {
                    if (res.status === "success") {
                        alert("Data berhasil ditambahkan");
                        loadData();
                        e.target.reset();
                    } else {
                        alert("Gagal menambah data: " + (res.message || 'Unknown error'));
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert("Terjadi kesalahan saat mengirim data. Cek konsol browser.");
                });
        });

        let tomSiswa, tomGuru;
        function loadDropdown() {
            tomSiswa = new TomSelect("#selectSiswa", {
                valueField: 'id_siswa',
                labelField: 'nama_siswa',
                searchField: 'nama_siswa',
                placeholder: "Ketik nama siswa..."
            });

            tomGuru = new TomSelect("#selectGuru", {
                valueField: 'id_guru',
                labelField: 'nama_guru',
                searchField: 'nama_guru',
                placeholder: "Ketik nama guru..."
            });

            fetch("api/api_pilihan.php")
                .then(r => r.json())
                .then(data => {
                    tomSiswa.addOption(data.siswa);
                    tomGuru.addOption(data.guru);
                    const filterGuru = document.getElementById("filterGuru");
                    filterGuru.innerHTML = '<option value="">Semua</option>';
                    data.guru.forEach(guru => {
                        filterGuru.innerHTML += `<option value="${guru.id_guru}">${guru.nama_guru}</option>`;
                    });
                })
                .catch(error => {
                    console.error("Gagal load data dropdown:", error);
                });
        }

        loadDropdown();
        loadData();
    </script>

    <script src="script.js"></script>
</body>

</html>