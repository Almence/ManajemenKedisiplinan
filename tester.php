<?php
session_start();
require_once("comm.php");
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Siswa</title>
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
                    <h1>Kelola Perijinan</h1>
                    <p style="color: var(--text-muted); margin-top: 5px;">Kelola perijinan siswa dan approve ijin siswa.</p>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">Tambah Data Perijinan</div>
                <div class="data-card-body">
                    <form id="formPerijinan">
                        <div class="form-group">
                            <label>NIS:</label>
                            <input type="text" name="nis" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Siswa:</label>
                            <input type="text" name="nama_siswa" required>
                        </div>
                        <div class="form-group">
                            <label>Kelas:</label>
                            <select name="id_kelas" id="selectKelas" required></select>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin:</label>
                            <select name="jenis_kelamin" required>
                                <option value="L">Laki-Laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <button class="btn-submit" type="submit">Tambah</button>
                    </form>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">Data Siswa</div>
                <div class="data-card-body">
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; align-items: center;">
                        <div>
                            <label>Filter Jenis Kelamin:</label>
                            <select id="filterGender" onchange="loadData()">
                                <option value="">Semua</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label>Filter Kelas:</label>
                            <select id="filterKelas" onchange="loadData()">
                                <option value="">Semua</option>
                                <option value="1">XI RPL A</option>
                                <option value="2">XI RPL B</option>
                            </select>
                        </div>
                        <div>
                            <label>Urutkan:</label>
                            <select id="sortData" onchange="loadData()">
                                <option value="terbaru">Terbaru Ditambahkan</option>
                                <option value="nis_asc">NIS (Terkecil - Terbesar)</option>
                                <option value="nama_asc">Nama (A - Z)</option>
                                <option value="nama_desc">Nama (Z - A)</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tabelSiswa">
                            <thead>
                                <tr>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Jenis Kelamin</th>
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
        fetch("api/api_perijinan.php")
            .then(r => r.json())
            .then(data => {
                const tbody = document.querySelector("#tabelPerijinan tbody");
                tbody.innerHTML = "";
                data.forEach(perijinan => {
                    tbody.innerHTML += `
                        <tr>
                            <td>${perijinan.nama_siswa}</td>
                            <td>${perijinan.nama_guru}</td>
                            <td>${perijinan.tanggal}</td>
                            <td>${perijinan.status}</td>
                            <td>${perijinan.alasan}</td>
                            <td><button onclick="hapusData('${perijinan.id_perijinan}', 'perijinan', 'id_perijinan')">Hapus</button></td>
                        </tr>
                    `;
                });
            });
    }

    document.getElementById("formPerijinan").addEventListener("submit", e => {
        e.preventDefault();
        let formData = new FormData(e.target);

        fetch("api/add_perijinan.php", {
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

    loadData();
// 1. Deklarasikan variabel Tom Select di luar biar bisa dipanggil saat reset form
let tomSiswa, tomGuru;

function loadDropdown() {
    tomSiswa = new TomSelect("#selectSiswa", {
        valueField: 'id_siswa',
        labelField: 'nama_siswa',
        searchField: 'nama_siswa',
        placeholder: "Ketik nama siswa...",

        maxItems: 1
    });

    tomGuru = new TomSelect("#selectGuru", {
        valueField: 'id_guru',
        labelField: 'nama_guru',
        searchField: 'nama_guru',
        placeholder: "Ketik nama guru...",

        maxItems: 1
    });

    fetch("api/api_pilihan.php")
        .then(r => r.json())
        .then(data => {
            tomSiswa.addOption(data.siswa);
            tomGuru.addOption(data.guru);
        })
        .catch(error => {
            console.error("Gagal load data dropdown:", error);
        });
}

// Panggil fungsi untuk mengisi dropdown
loadDropdown();
loadData(); // Memanggil tabel (asumsi fungsi ini udah bener dari awal)
    </script>

    <script src="script.js"></script>
</body>
</html>
