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
    <title>Sistem Manajemen Guru</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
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
                    <h1>Data Guru</h1>
                    <p style="color: var(--text-muted); margin-top: 5px;">Kelola data guru dan perannya di sistem.</p>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">Tambah Data Guru</div>
                <div class="data-card-body">
                    <form id="formGuru">
                        <div class="form-group">
                            <label>NIP:</label>
                            <input type="text" name="nip" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Guru:</label>
                            <input type="text" name="nama_guru" required>
                        </div>
                        <div class="form-group">
                            <label>Peran:</label>
                            <select name="peran" required>
                                <option value="Guru">Guru</option>
                                <option value="Wali Kelas">Wali Kelas</option>
                                <option value="BK">BK</option>
                            </select>
                        </div>
                        <button class="btn-submit" type="submit">Tambah</button>
                    </form>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">Data Guru</div>
                <div class="data-card-body">
                    <div class="table-responsive">
                        <table id="tabelGuru">
                            <thead>
                                <tr>
                                    <th>NIP</th>
                                    <th>Nama Guru</th>
                                    <th>Peran</th>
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
            fetch("api/api_guru.php")
                .then(r => r.json())
                .then(data => {
                    const tbody = document.querySelector("#tabelGuru tbody");
                    let rows = "";
                    data.forEach(guru => {
                        rows += `
                            <tr>
                                <td>${guru.nip}</td>
                                <td>${guru.nama_guru}</td>
                                <td>${guru.peran}</td>
                                <td><button onclick="hapusData('${guru.id_guru}', 'guru', 'id_guru')">Hapus</button></td>
                            </tr>
                        `;
                    });
                    tbody.innerHTML = rows;
                });
        }

        document.getElementById("formGuru").addEventListener("submit", e => {
            e.preventDefault();
            let formData = new FormData(e.target);

            fetch("api/add_guru.php", {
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
    </script>

    <script src="script.js"></script>
</body>
</html>
