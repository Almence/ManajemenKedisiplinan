<?php
session_start();
require_once("comm.php");
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
include "api/db.php";
$role = $_SESSION["role"];

$absen_masuk = false;
$absen_pulang = false;

if ($role === 'Siswa' && isset($_SESSION['id_siswa'])) {
    $id_siswa = $_SESSION['id_siswa'];
    $tanggal_sekarang = date('Y-m-d');
    
    // Kita pakai strtolower biar tidak masalah huruf besar/kecil
    $query_cek = mysqli_query($koneksi, "SELECT status FROM kehadiran WHERE id_siswa = '$id_siswa' AND tanggal = '$tanggal_sekarang'");
    
    while ($row = mysqli_fetch_assoc($query_cek)) {
        $st = strtolower($row['status']); // Ubah ke huruf kecil semua buat dicek
        if ($st == 'masuk' || $st == 'hadir') $absen_masuk = true;
        if ($st == 'pulang' || $st == 'keluar') $absen_pulang = true;
    }
}

$nama_pengguna = isset($_SESSION['nama_guru']) ? $_SESSION['nama_guru'] : 'Administrator';

$nama_avatar = strtoupper(substr($nama_pengguna, 0, 1));

if ($role === 'Siswa' && isset($_SESSION['id_siswa'])) {
    $query_total_presensi = mysqli_query($koneksi, "SELECT COUNT(DISTINCT tanggal) AS total FROM kehadiran WHERE id_siswa = '$id_siswa'");
    $data_total = mysqli_fetch_assoc($query_total_presensi);
    $nama_pengguna = isset($_SESSION['nama_siswa']) ? $_SESSION['nama_siswa'] : 'Administrator';
    $total_presensi = $data_total['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Siswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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
                </nav>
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
                    <h1>Dashboard Kedisiplinan</h1>
                    <p style="color: var(--text-muted); margin-top: 6px;">Ringkasan data absensi dan perijinan untuk pengguna.</p>
                </div>
                <?php if ($role !== 'Siswa'): ?>
                    <button type="button" class="btn-primary" onclick="window.location.href='perijinan.php'">Lihat Perijinan</button>
                <?php endif; ?>
            </div>

            <?php if ($role === 'Siswa'): ?>
                <div class="card-grid">
                    <div class="info-card">
                        <div class="card-title">Total Presensi</div>
                        <div class="card-value"><?= $total_presensi; ?></div>
                    </div>
                    <div class="info-card">
                        <div class="card-title">Status Absensi</div>
                        <div class="card-value"><?php echo $absen_masuk ? ($absen_pulang ? 'Selesai Hari Ini' : 'Masuk Terpenuhi') : 'Belum Absen'; ?></div>
                    </div>
                    <div class="info-card">
                        <div class="card-title">Nama Siswa</div>
                        <div class="card-value"><?= htmlspecialchars($nama_pengguna); ?></div>
                    </div>
                </div>

                <div class="data-card" id="abs">
                    <div class="data-card-header">Absensi Siswa</div>
                    <div class="data-card-body">
                        <div id="map"></div>
                        <div id="statusLokasi" class="status-box bg-danger">Mencari lokasi Anda...</div>
                        <video id="kamera" autoplay playsinline style="width:100%; border-radius: 10px; margin-bottom: 1rem;"></video>
                        <canvas id="kanvas" width="300" height="300" style="display:none;"></canvas>

                        <?php if (!$absen_masuk): ?>
                            <button id="btnAbsen" class="btn-absen" data-type="Masuk" style="background-color: #20c997;" disabled>CLOCK IN</button>
                        <?php elseif ($absen_masuk && !$absen_pulang): ?>
                            <button id="btnAbsen" class="btn-absen" data-type="Pulang" style="background-color: #F59E0B;" disabled>CLOCK OUT</button>
                        <?php else: ?>
                            <div class="status-box bg-success">Anda sudah menyelesaikan presensi hari ini.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="data-card" id="perijinan">
                    <div class="data-card-header">Form Pengajuan Izin</div>
                    <div class="data-card-body">
                        <p>Nama Siswa: <strong><?= htmlspecialchars($nama_pengguna); ?></strong></p>
                        <form action="api/add_perijinan.php" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>Tanggal Izin/Sakit</label>
                                <input type="date" name="tanggal" required>
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Sakit">Sakit</option>
                                    <option value="Izin">Izin</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Detail Alasan</label>
                                <textarea name="alasan" rows="4" placeholder="Tuliskan alasan lengkap di sini..." required></textarea>
                            </div>
                            <div class="form-group">
                                <label>Foto Surat Keterangan / Bukti (Maks 2MB)</label>
                                <input type="file" name="foto_bukti" accept="image/*" required>
                            </div>
                            <button type="submit" class="btn-submit">Kirim Pengajuan</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <?php
                $hari_ini = date('Y-m-d');
                $query_total_hadir = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM kehadiran WHERE tanggal = '$hari_ini'");
                $data_hadir = mysqli_fetch_assoc($query_total_hadir);
                $jumlah_hadir = $data_hadir ? $data_hadir['jumlah'] : 0;
                ?>

                <div class="card-grid">
                    <div class="info-card">
                        <div class="card-title">Total Kehadiran Hari Ini</div>
                        <div class="card-value"><?= htmlspecialchars($jumlah_hadir); ?></div>
                    </div>
                    <div class="info-card">
                        <div class="card-title">Perijinan</div>
                        <div class="card-value">-</div>
                    </div>
                    <div class="info-card">
                        <div class="card-title">Pengguna</div>
                        <div class="card-value"><?= htmlspecialchars($nama_pengguna); ?></div>
                    </div>
                </div>

                <div class="data-card">
                    <div class="data-card-header">Rekap Kehadiran Hari Ini</div>
                    <div class="data-card-body table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Jam Absen</th>
                                    <th>Status</th>
                                    <th>Foto</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query_tabel = mysqli_query($koneksi, "SELECT k.*, s.nama_siswa FROM kehadiran k JOIN siswa s ON k.id_siswa = s.id_siswa WHERE k.tanggal = '$hari_ini' ORDER BY k.jam DESC");
                                while ($row = mysqli_fetch_assoc($query_tabel)):
                                ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['nama_siswa']); ?></td>
                                        <td><?= htmlspecialchars($row['jam']); ?></td>
                                        <td><?= htmlspecialchars($row['status']); ?></td>
                                        <td>
                                            <?php if (!empty($row['foto'])): ?>
                                                <img src="uploads/<?= htmlspecialchars($row['foto']); ?>" width="50" height="50" style="object-fit:cover; border-radius:5px;">
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script>
        const koordinatSekolah = [
            [-7.551065849143981, 110.7979407907657],
            [-7.551350255964955, 110.798573867596],
            [-7.553051978997572, 110.79792209083253],
            [-7.552812674602557, 110.79733736929641],
            [-7.5516670306162, 110.79765060753911]
        ];

        const map = L.map('map').setView(koordinatSekolah[0], 18);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const zonaSekolah = L.polygon(koordinatSekolah, {
            color: 'red',
            fillColor: '#f03',
            fillOpacity: 0.3
        }).addTo(map);

        map.fitBounds(zonaSekolah.getBounds());

        function cekDalamArea(lat, lng, polygon) {
            let x = lat, y = lng;
            let points = polygon.getLatLngs()[0];
            let isInside = false;

            for (let i = 0, j = points.length - 1; i < points.length; j = i++) {
                let xi = points[i].lat, yi = points[i].lng;
                let xj = points[j].lat, yj = points[j].lng;
                let intersect = ((yi > y) != (yj > y)) && (x < (xj - xi) * (y - yi) / (yj - yi) + xi);
                if (intersect) isInside = !isInside;
            }
            return isInside;
        }

        const btnAbsen = document.getElementById('btnAbsen');
        const statusLokasi = document.getElementById('statusLokasi');
        let userMarker;
        const video = document.getElementById('kamera');
        const kanvas = document.getElementById('kanvas');

        if (navigator.geolocation && statusLokasi) {
            navigator.geolocation.watchPosition(function(position) {
                let latSiswa = position.coords.latitude;
                let lngSiswa = position.coords.longitude;

                if (userMarker) { map.removeLayer(userMarker); }
                userMarker = L.marker([latSiswa, lngSiswa]).addTo(map);

                let didalamArea = cekDalamArea(latSiswa, lngSiswa, zonaSekolah);

                if (didalamArea) {
                    statusLokasi.className = 'status-box bg-success';
                    statusLokasi.innerHTML = 'Anda berada di dalam lokasi presensi';
                    if (btnAbsen) {
                        btnAbsen.disabled = false;
                        btnAbsen.style.backgroundColor = '#20c997';
                    }
                } else {
                    statusLokasi.className = 'status-box bg-danger';
                    statusLokasi.innerHTML = 'Anda berada di luar area sekolah!';
                    if (btnAbsen) {
                        btnAbsen.disabled = true;
                        btnAbsen.style.backgroundColor = '#ccc';
                    }
                }
            }, function() {
                alert('Tolong izinkan akses lokasi (GPS) pada browser!');
            }, {
                enableHighAccuracy: true
            });
        }

        if (video) {
            navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } })
                .then(stream => { video.srcObject = stream; })
                .catch(() => alert('Kamera error/tidak diizinkan!'));
        }

        if (btnAbsen) {
            btnAbsen.addEventListener('click', function() {
                const context = kanvas.getContext('2d');
                context.save();
                context.translate(kanvas.width, 0);
                context.scale(-1, 1);
                context.drawImage(video, 0, 0, kanvas.width, kanvas.height);
                context.restore();

                let fotoBase64 = kanvas.toDataURL('image/jpeg');
                let userLat = userMarker.getLatLng().lat;
                let userLng = userMarker.getLatLng().lng;
                let tipeAbsen = btnAbsen.getAttribute('data-type');
                let dataAbsen = { lat: userLat, lng: userLng, foto: fotoBase64, tipe: tipeAbsen };
                let teksAsli = btnAbsen.innerHTML;
                btnAbsen.innerHTML = 'Memproses...';
                btnAbsen.disabled = true;

                fetch('api/add_kehadiran.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(dataAbsen)
                })
                .then(res => res.text())
                .then(text => {
                    try {
                        let data = JSON.parse(text);
                        if (data.status === 'success') {
                            alert(tipeAbsen + ' Berhasil!');
                            window.location.reload();
                        } else {
                            alert('Gagal: ' + data.message);
                            btnAbsen.innerHTML = teksAsli;
                            btnAbsen.disabled = false;
                        }
                    } catch (e) {
                        console.error('Error PHP:', text);
                        alert('Server Error! Cek Console Browser.');
                        btnAbsen.innerHTML = teksAsli;
                        btnAbsen.disabled = false;
                    }
                }).catch(() => {
                    alert('Koneksi terputus.');
                    btnAbsen.innerHTML = teksAsli;
                    btnAbsen.disabled = false;
                });
            });
        }
    </script>
</body>
</html>