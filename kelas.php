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
    <title>Sistem Manajemen Kelas</title>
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
                    <h1>Data Kelas</h1>
                    <p style="color: var(--text-muted); margin-top: 5px;">Kelola kelas, filter wali kelas, dan tambahkan
                        data baru.</p>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">Tambah Data Kelas</div>
                <div class="data-card-body">
                    <form id="formKelas">
                        <div class="form-group">
                            <label>Nama Kelas:</label>
                            <input type="text" name="nama_kelas" required>
                        </div>
                        <div class="form-group">
                            <label>Wali Kelas:</label>
                            <select name="wali_kelas" id="selectWaliKelas" required></select>
                        </div>
                        <button class="btn-submit" type="submit">Tambah</button>
                    </form>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">Data Kelas</div>
                <div class="data-card-body">
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; align-items: center;">
                        <div>
                            <label>Filter Wali Kelas:</label>
                            <select id="filterWali" onchange="loadData()">
                                <option value="">Semua</option>
                            </select>
                        </div>
                        <div>
                            <label>Urutkan:</label>
                            <select id="sortData" onchange="loadData()">
                                <option value="nama_asc">Nama Kelas (A - Z)</option>
                                <option value="nama_desc">Nama Kelas (Z - A)</option>
                                <option value="wali_asc">Wali Kelas (A - Z)</option>
                                <option value="wali_desc">Wali Kelas (Z - A)</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tabelKelas">
                            <thead>
                                <tr>
                                    <th>Nama Kelas</th>
                                    <th>Wali Kelas</th>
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
            let filterWali = document.getElementById("filterWali").value;
            let sort = document.getElementById("sortData").value;
            let url = "api/api_kelas.php?wali=" + filterWali + "&sort=" + sort;

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    const tbody = document.querySelector("#tabelKelas tbody");
                    let rows = "";
                    data.forEach(kelas => {
                        rows += `
                            <tr>
                                <td>${kelas.nama_kelas}</td>
                                <td>${kelas.nama_guru}</td>
                                <td><button onclick="hapusData('${kelas.id_kelas}', 'kelas', 'id_kelas')">Hapus</button></td>
                            </tr>
                        `;
                    });
                    tbody.innerHTML = rows;
                });
        }

        document.getElementById("formKelas").addEventListener("submit", e => {
            e.preventDefault();
            let formData = new FormData(e.target);

            fetch("api/add_kelas.php", {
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

        let tomGuru;
        function loadDropdown() {
            tomGuru = new TomSelect("#selectWaliKelas", {
                valueField: 'id_guru',
                labelField: 'nama_guru',
                searchField: 'nama_guru',
                placeholder: "Ketik nama guru..."
            });

            fetch("api/api_pilihan.php")
                .then(r => r.json())
                .then(data => {
                    tomGuru.addOption(data.guru);
                    // Populate filter options
                    const filterWali = document.getElementById("filterWali");
                    filterWali.innerHTML = '<option value="">Semua</option>';
                    data.guru.forEach(guru => {
                        filterWali.innerHTML += `<option value="${guru.id_guru}">${guru.nama_guru}</option>`;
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