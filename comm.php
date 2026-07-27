<?php
function admin_nav() {
    // 1. Ambil nama file yang sedang dibuka (contoh: "siswa.php")
    $halaman_sekarang = basename($_SERVER['PHP_SELF']);

    // 2. Bikin daftar menu pakai Array [ "nama_file.php" => "Label Menu" ]
    $menu = [
        "index.php"       => "Dashbaord Utama",
        "siswa.php"       => "Data Siswa",
        "guru.php"        => "Data Guru",
        "kelas.php"       => "Data Kelas",
        "rekap.php"       => "Rekap",
        "perijinan.php"   => "Perijinan",
        "pelanggaran.php" => "Pelanggaran",
        "rekap_poin.php"    => "Rekap Poin & Sanksi"
    ];

    $html_nav = [];

    // 3. Looping untuk mencetak tag <a>
    foreach ($menu as $link => $label) {
        // Kalau link sama dengan halaman sekarang, kasih class="active"
        $class_active = ($halaman_sekarang === $link) ? 'class="active"' : '';
        
        // Rangkai tag HTML-nya
        $html_nav[] = "<li><a href='$link' $class_active>$label</a></li>";
    }

    // 4. Gabungkan semua menu dengan pemisah tanda |
    echo implode($html_nav);
}

function siswa_nav() {
    // 1. Ambil nama file yang sedang dibuka (contoh: "siswa.php")
    $halaman_sekarang = basename($_SERVER['PHP_SELF']);

    // 2. Bikin daftar menu pakai Array [ "nama_file.php" => "Label Menu" ]
    $menu = [
        "index.php"       => "Dashboard Utama",
        "#abs"           => "Absen",
        "#perijinan"   => "Perijinan"
    ];

    $html_nav = [];

    // 3. Looping untuk mencetak tag <a>
    foreach ($menu as $link => $label) {
        // Kalau link sama dengan halaman sekarang, kasih class="active"
        $class_active = ($halaman_sekarang === $link) ? 'class="active"' : '';
        
        // Rangkai tag HTML-nya
        $html_nav[] = "<li><a href='$link' $class_active>$label</a></li>";
    }

    // 4. Gabungkan semua menu dengan pemisah tanda |
    echo implode($html_nav);
}

function bk_nav() {
    // 1. Ambil nama file yang sedang dibuka (contoh: "siswa.php")
    $halaman_sekarang = basename($_SERVER['PHP_SELF']);

    // 2. Bikin daftar menu pakai Array [ "nama_file.php" => "Label Menu" ]
    $menu = [
        "index.php"       => "Dashboard Utama",
        "siswa.php"       => "Data Siswa",
        "guru.php"        => "Data Guru",
        "kelas.php"       => "Data Kelas",
        "rekap.php"       => "Rekap",
        "perijinan.php"   => "Perijinan",
        "pelanggaran.php" => "Pelanggaran",
        "rekap_poin.php"    => "Rekap Poin & Sanksi"
    ];

    $html_nav = [];

    // 3. Looping untuk mencetak tag <a>
    foreach ($menu as $link => $label) {
        // Kalau link sama dengan halaman sekarang, kasih class="active"
        $class_active = ($halaman_sekarang === $link) ? 'class="active"' : '';
        
        // Rangkai tag HTML-nya
        $html_nav[] = "<li><a href='$link' $class_active>$label</a></li>";
    }

    // 4. Gabungkan semua menu dengan pemisah tanda |
    echo implode($html_nav);
}

function board_BK() {
    echo '
    <h2 class="title">Menu Utama</h2>
    <div class="cards">
        <div class="card">
            <h3>Kelola Siswa</h3>
            <p>Tambah, edit, dan hapus data siswa dengan mudah dan cepat.</p>
        </div>
        <div class="card">
            <h3>Kelola Kelas</h3>
            <p>Atur penambahan dan perubahan kelas.</p>
        </div>
        <div class="card">
            <h3>Kelola Guru</h3>
            <p>Manajemen data guru, mata pelajaran, dan penjadwalan.</p>
        </div>
        <div class="card">
            <h3>Kelola Perijinan</h3>
            <p>Kelola data perijinan siswa</p>
        </div>
        <div class="card">
            <h3>Kelola Kehadiran</h3>
            <p>Kelola data kehadiran siswa</p>
        </div>
        <div class="card">
            <h3>Kelola Pelanggaran</h3>
            <p>Kelola data pelanggaran siswa</p>
        </div>
        <div class="card">
            <h3>Rekap Bulanan</h3>
            <p>Lihat laporan terperinci mengenai pelanggaran, perijinan, dan kehadiran siswa.</p>
        </div>
    </div>
    ';
}

function board_admin() {
        echo '
        <li><a href="index.php" class="active">Dashboard Utama</a></li>
        <li><a href="#abs">Absen</a></li>
        <li><a href="#perijinan">Perijinan</a></li>
    ';
}

function board_siswa() {
        echo '
        <li><a href="index.php" class="active">Dashboard Utama</a></li>
        <li><a href="#abs">Absen</a></li>
        <li><a href="#perijinan">Perijinan</a></li>
    ';
}
?>