<?php
session_start();
require_once("comm.php");
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
$nama_pengguna = isset($_SESSION['nama_guru']) ? $_SESSION['nama_guru'] : 'Administrator';
$role = $_SESSION["role"];
$nama_avatar = strtoupper(substr($nama_pengguna, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Kehadiran</title>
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
                    <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Administrator'); ?></strong>
                    <div class="role"><?php echo htmlspecialchars($_SESSION['role'] ?? 'Pengguna'); ?></div>
                </div>
                <div class="avatar"><?php echo substr(strtoupper($_SESSION['username'] ?? 'AD'), 0, 2); ?></div>
            </div>
        </header>

        <main class="content">
            <div class="content-header">
                <div>
                    <h1>Data Kehadiran</h1>
                    <p style="color: var(--text-muted); margin-top: 5px;">Kelola absensi siswa, filter status, dan
                        urutkan hasil.</p>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">Tambah Kehadiran</div>
                <div class="data-card-body">
                    <form id="formKehadiran">
                        <div class="form-group">
                            <label>Siswa:</label>
                            <select name="id_siswa" id="selectSiswa" required></select>
                        </div>
                        <div class="form-group">
                            <label>Guru Jam Pertama:</label>
                            <select name="id_guru" id="selectGuru" required></select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal:</label>
                            <input type="date" name="tanggal" required>
                        </div>
                        <div class="form-group">
                            <label>Jam:</label>
                            <input type="time" name="jam" required>
                        </div>
                        <div class="form-group">
                            <label>Status Kehadiran:</label>
                            <select name="status" id="selectStatus" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Hadir">Hadir</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Izin">Izin</option>
                                <option value="Alpha">Alpha</option>
                                <option value="Telat">Telat</option>
                            </select>
                        </div>
                        <button class="btn-submit" type="submit">Tambah Kehadiran</button>
                    </form>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">
                    Data Kehadiran
                    <button class="btn-primary" type="button" onclick="loadData();">Muat Ulang</button>
                </div>
                <div class="data-card-body">
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; align-items: center;">
                        <div>
                            <label>Filter Status:</label>
                            <select id="filterStatus" onchange="loadData()">
                                <option value="">Semua</option>
                                <option value="Hadir">Hadir</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Izin">Izin</option>
                                <option value="Alpha">Alpha</option>
                                <option value="Telat">Telat</option>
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
                                <option value="siswa_asc">Nama Siswa A - Z</option>
                                <option value="siswa_desc">Nama Siswa Z - A</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="tabelKehadiran">
                            <thead>
                                <tr>
                                    <th>Siswa</th>
                                    <th>Guru</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Status</th>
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
            const url = `api/api_kehadiran.php?status=${status}&guru=${guru}&sort=${sort}`;

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    const tbody = document.querySelector("#tabelKehadiran tbody");
                    let rows = "";
                    data.forEach(kehadiran => {
                        rows += `
                            <tr>
                                <td>${kehadiran.nama_siswa}</td>
                                <td>${kehadiran.nama_guru}</td>
                                <td>${kehadiran.tanggal}</td>
                                <td>${kehadiran.jam}</td>
                                <td>${kehadiran.status}</td>
                                <td><button type="button" onclick="hapusData('${kehadiran.id_kehadiran}', 'kehadiran', 'id_kehadiran')">Hapus</button></td>
                            </tr>
                        `;
                    });
                    tbody.innerHTML = rows;
                });
        }

        document.getElementById("formKehadiran").addEventListener("submit", e => {
            e.preventDefault();
            const formData = new FormData(e.target);
            fetch("api/add_kehadiran.php", {
                method: "POST",
                body: formData
            })
                .then(r => r.json())
                .then(res => {
                    if (res.status === "success") {
                        alert("Data berhasil ditambahkan");
                        loadData();
                        e.target.reset();
                    } else {
                        alert("Gagal menambah data");
                    }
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