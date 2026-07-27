<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoDiscipline - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            Go<span>Discipline</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active">Dashboard Utama</a></li>
            <li><a href="#">Data Anggota</a></li>
            <li><a href="#">Input Pelanggaran</a></li>
            <li><a href="#">Poin Kedisiplinan</a></li>
            <li><a href="#">Rekap Laporan</a></li>
            <li><a href="#">Pengaturan Sistem</a></li>
        </ul>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="user-info">
                <div style="text-align: right;">
                    <strong>Administrator</strong>
                    <div class="role">Kepala Kedisiplinan</div>
                </div>
                <div class="avatar">AD</div>
            </div>
        </header>

        <main class="content">
            <div class="content-header">
                <div>
                    <h1>Dashboard Kedisiplinan</h1>
                    <p style="color: var(--text-muted); margin-top: 5px;">Ringkasan data pelanggaran dan poin minggu ini.</p>
                </div>
                <button class="btn-primary">+ Catat Pelanggaran</button>
            </div>

            <div class="stats-container">
                <div class="stat-box">
                    <div class="title">Total Kasus (Bulan Ini)</div>
                    <div class="value">48</div>
                </div>
                <div class="stat-box">
                    <div class="title">Pelanggaran Berat</div>
                    <div class="value" style="color: var(--danger);">5</div>
                </div>
                <div class="stat-box">
                    <div class="title">Pelanggaran Ringan</div>
                    <div class="value" style="color: var(--warning);">43</div>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">
                    Log Pelanggaran Terbaru
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID Kasus</th>
                            <th>Nama Lengkap</th>
                            <th>Kategori Pelanggaran</th>
                            <th>Poin Minus</th>
                            <th>Tanggal</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#K-1042</td>
                            <td><strong>Arif Budiman</strong><br><small style="color: gray;">Kelas 12 IPA 2</small></td>
                            <td><span class="badge badge-danger">Berkelahi / Kekerasan</span></td>
                            <td>-50 Poin</td>
                            <td>12 Mei 2026</td>
                            <td><a href="#" style="color: #2563EB; text-decoration: none; font-size: 0.85rem;">Detail</a></td>
                        </tr>
                        <tr>
                            <td>#K-1041</td>
                            <td><strong>Diana Putri</strong><br><small style="color: gray;">Staf Administrasi</small></td>
                            <td><span class="badge badge-warning">Terlambat > 30 Menit</span></td>
                            <td>-10 Poin</td>
                            <td>12 Mei 2026</td>
                            <td><a href="#" style="color: #2563EB; text-decoration: none; font-size: 0.85rem;">Detail</a></td>
                        </tr>
                        <tr>
                            <td>#K-1040</td>
                            <td><strong>Kevin Sanjaya</strong><br><small style="color: gray;">Kelas 10 IPS 1</small></td>
                            <td><span class="badge badge-info">Atribut Tidak Lengkap</span></td>
                            <td>-5 Poin</td>
                            <td>11 Mei 2026</td>
                            <td><a href="#" style="color: #2563EB; text-decoration: none; font-size: 0.85rem;">Detail</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>