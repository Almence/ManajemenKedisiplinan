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
    <title>GoDiscipline - Pelanggaran</title>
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
                    <h1>Catatan Pelanggaran</h1>
                    <p style="color: var(--text-muted); margin-top: 5px;">Tambah dan kelola pelanggaran siswa di sini.
                    </p>
                </div>  
            </div>

            <div class="data-card">
                <div class="data-card-header">Tambah Pelanggaran</div>
                <div class="data-card-body">
                    <form id="formPelanggaran">
                        <div class="form-group">
                            <label>Siswa:</label>
                            <select name="id_siswa" id="selectSiswa" required></select>
                        </div>
                        <div class="form-group">
                            <label>Guru Piket / BK:</label>
                            <select name="id_guru" id="selectGuru" required></select>
                        </div>
                        <div class="form-group">
                            <label>Jenis Pelanggaran:</label>
                            <select name="id_jenis_pelanggaran" id="selectPelanggaran" required></select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal:</label>
                            <input type="date" name="tanggal" required>
                        </div>
                        <div class="form-group">
                            <label>Keterangan:</label>
                            <textarea name="keterangan" rows="3" required></textarea>
                        </div>
                        <button class="btn-submit" type="submit">Tambah Pelanggaran</button>
                    </form>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">
                    Daftar Pelanggaran
                    <button class="btn-primary" type="button" onclick="loadData();">Muat Ulang</button>
                </div>
                <div class="data-card-body">
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; align-items: center;">
                        <div>
                            <label>Filter Kategori:</label>
                            <select id="filterKategori" onchange="loadData()">
                                <option value="">Semua</option>
                                <option value="Berkelahi / Kekerasan">Berkelahi / Kekerasan</option>
                                <option value="Terlambat > 30 Menit">Terlambat > 30 Menit</option>
                                <option value="Atribut Tidak Lengkap">Atribut Tidak Lengkap</option>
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
                                <option value="kategori_asc">Kategori A - Z</option>
                                <option value="kategori_desc">Kategori Z - A</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="tabelPelanggaran">
                            <thead>
                                <tr>
                                    <th>Siswa</th>
                                    <th>Guru</th>
                                    <th>Jenis Pelanggaran</th>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th>Kategori</th>
                                    <th>Aksi</th>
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
            const kategori = document.getElementById("filterKategori").value;
            const guru = document.getElementById("filterGuru").value;
            const sort = document.getElementById("sortData").value;
            const url = `api/api_pelanggaran_siswa.php?kategori=${kategori}&guru=${guru}&sort=${sort}`;

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    const tbody = document.querySelector("#tabelPelanggaran tbody");
                    let rows = "";
                    data.forEach(item => {
                        rows += `
                            <tr>
                                <td>${item.nama_siswa}</td>
                                <td>${item.nama_guru}</td>
                                <td>${item.nama_pelanggaran}</td>
                                <td>${item.tanggal}</td>
                                <td>${item.keterangan}</td>
                                <td>${item.kategori}</td>
                                <td><button type="button" onclick="hapusData('${item.id_pelanggaran}', 'pelanggaran_siswa', 'id_pelanggaran')">Hapus</button></td>
                            </tr>
                        `;
                    });
                    tbody.innerHTML = rows;
                });
        }

        document.getElementById("formPelanggaran").addEventListener("submit", e => {
            e.preventDefault();
            const formData = new FormData(e.target);
            fetch("api/add_pelanggaran_siswa.php", {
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

        let tomSiswa, tomGuru, tomPelanggaran;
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

            tomPelanggaran = new TomSelect("#selectPelanggaran", {
                valueField: 'id_jenis_pelanggaran',
                labelField: 'nama_pelanggaran',
                searchField: 'nama_pelanggaran',
                placeholder: "Ketik jenis pelanggaran..."
            });

            fetch("api/api_pilihan.php")
                .then(r => r.json())
                .then(data => {
                    tomSiswa.addOption(data.siswa);
                    tomGuru.addOption(data.guru);
                    tomPelanggaran.addOption(data.jenis_pelanggaran);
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