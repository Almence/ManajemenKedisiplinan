-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Jul 2026 pada 04.34
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kedisiplinan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `akun`
--

CREATE TABLE `akun` (
  `id_akun` int(11) NOT NULL,
  `kode_user` varchar(255) DEFAULT NULL,
  `password` varchar(16) DEFAULT NULL,
  `role` enum('Admin','BK','Siswa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `akun`
--

INSERT INTO `akun` (`id_akun`, `kode_user`, `password`, `role`) VALUES
(1, 'SKH1', 'adm123', 'Admin'),
(2, '24057', 'pepengepep', 'Siswa'),
(4, '24055', 'aj123', 'Siswa'),
(7, '198912052014081021', 'dwis123', 'BK');

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru`
--

CREATE TABLE `guru` (
  `id_guru` int(11) NOT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `nama_guru` varchar(100) NOT NULL,
  `peran` enum('BK','Wali Kelas','Guru Mapel','Kesiswaan') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `guru`
--

INSERT INTO `guru` (`id_guru`, `nip`, `nama_guru`, `peran`) VALUES
(1, '198706122012031004', 'Agus Maryanto, S. Kom., M.Pd.', 'Guru Mapel'),
(2, '199104272017092015', 'Dwi Agus Primurtini, S.Pd.', 'Guru Mapel'),
(3, '198912052014081021', 'Dwi Esti W., S.Pd.', 'Guru Mapel'),
(4, '197805192006011003', 'Eko Nugroho, S.Pd., M.Pd.', 'Guru Mapel'),
(5, '199303142020012009', 'Fatimah Isnaini, S.Pd', 'Guru Mapel'),
(6, '198502112011071017', 'Drs. Haryanto', 'Wali Kelas'),
(7, '199811302022082012', 'Hilma Gustami, S.Pd.', 'Guru Mapel'),
(8, '197912022004031028', 'Indah Widiningrum, S.Pd.', 'Guru Mapel'),
(9, '198403282009071014', 'Kurniasari, S.Pd., S.Kom.', 'Guru Mapel'),
(10, '199506222016032007', 'Retno Suryati, S.Pd.', 'Guru Mapel'),
(11, '198806152012041006', 'Rudiwiyono, S.Pd.', 'Guru Mapel'),
(12, '199210302017081214', 'Siti Marjani, S.S.', 'Guru Mapel'),
(13, '198403112005120023', 'Sugiyarti, S.Pd., M.Pd.', 'BK'),
(14, '199607252019060012', 'Tri Susilowati, S.Pd.', 'Guru Mapel'),
(15, '197911202003030019', 'Vita Indra Mustika, S.Pd.', 'Guru Mapel');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_pelanggaran`
--

CREATE TABLE `jenis_pelanggaran` (
  `id_jenis_pelanggaran` int(11) NOT NULL,
  `nama_pelanggaran` varchar(200) NOT NULL,
  `kategori` enum('Ringan','Sedang','Berat') NOT NULL,
  `poin` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jenis_pelanggaran`
--

INSERT INTO `jenis_pelanggaran` (`id_jenis_pelanggaran`, `nama_pelanggaran`, `kategori`, `poin`) VALUES
(1, 'Tidak memakai atribut lengkap', 'Ringan', 2),
(2, 'Tidak membawa buku pelajaran', 'Ringan', 2),
(3, 'Terlambat kurang dari 10 menit', 'Ringan', 3),
(4, 'Tidak mengumpulkan tugas tepat waktu', 'Ringan', 4),
(5, 'Makan atau minum di kelas', 'Ringan', 2),
(6, 'Rambut sedikit melebihi ketentuan', 'Ringan', 3),
(7, 'Sepatu tidak sesuai ketentuan', 'Ringan', 3),
(8, 'Berbicara saat guru menjelaskan', 'Ringan', 2),
(9, 'Tidak mengikuti piket kelas', 'Ringan', 3),
(10, 'Berjalan-jalan di lorong saat jam pelajaran', 'Ringan', 2),
(11, 'Terlambat lebih dari 10-30 menit', 'Sedang', 10),
(12, 'Seragam tidak sesuai aturan', 'Sedang', 15),
(13, 'Rambut panjang atau warna mencolok', 'Sedang', 12),
(14, 'Menggunakan HP saat pelajaran tanpa izin', 'Sedang', 15),
(15, 'Membolos 1 jam pelajaran', 'Sedang', 20),
(16, 'Tidak mengikuti upacara', 'Sedang', 12),
(17, 'Mengabaikan peringatan guru', 'Sedang', 10),
(18, 'Menggunakan bahasa tidak sopan', 'Sedang', 12),
(19, 'Membuat kegaduhan satu kelas', 'Sedang', 15),
(20, 'Meninggalkan pelajaran tanpa izin', 'Sedang', 20),
(21, 'Membolos satu hari penuh', 'Berat', 40),
(22, 'Vandalisme (merusak fasilitas sekolah)', 'Berat', 35),
(23, 'Merokok atau membawa barang terkait', 'Berat', 35),
(24, 'Perkelahian ringan', 'Berat', 40),
(25, 'Membawa petasan kecil atau barang sejenis di sekolah', 'Berat', 30),
(26, 'Keluar lingkungan sekolah tanpa izin', 'Berat', 30),
(27, 'Menyebarkan informasi palsu yang merugikan sekolah', 'Berat', 25),
(28, 'Melakukan penipuan (tanda tangan atau izin palsu)', 'Berat', 30),
(29, 'Mengacaukan proses belajar secara sengaja', 'Berat', 35),
(30, 'Mengancam atau berkata sangat kasar kepada guru/staf', 'Berat', 40);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kehadiran`
--

CREATE TABLE `kehadiran` (
  `id_kehadiran` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `id_guru` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jam` time DEFAULT NULL,
  `status` varchar(50) NOT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kehadiran`
--

INSERT INTO `kehadiran` (`id_kehadiran`, `id_siswa`, `id_guru`, `tanggal`, `jam`, `status`, `latitude`, `longitude`, `foto`) VALUES
(67, 4, NULL, '2026-05-12', '09:07:38', 'Masuk', '-7.5528101527329', '110.7977712275', 'absen_Masuk_4_1778551658.jpg'),
(69, 4, NULL, '2026-05-12', '09:10:47', 'Pulang', '-7.5528393697129', '110.79776772548', 'absen_Pulang_4_1778551847.jpg'),
(70, 2, NULL, '2026-05-12', '10:15:06', 'Masuk', '-7.552781177896', '110.79780132209', 'absen_Masuk_2_1778555706.jpg'),
(71, 2, NULL, '2026-05-12', '11:17:02', 'Pulang', '-7.5527142174846', '110.79779553007', 'absen_Pulang_2_1778559422.jpg'),
(72, 2, NULL, '2026-05-13', '07:17:14', 'Masuk', '-7.5527926229415', '110.7977364841', 'absen_Masuk_2_1778631434.jpg'),
(73, 4, NULL, '2026-05-13', '08:13:47', 'Masuk', '-7.5528131212232', '110.79770307408', 'absen_Masuk_4_1778634827.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL,
  `nama_kelas` varchar(50) NOT NULL,
  `wali_kelas` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`, `wali_kelas`) VALUES
(1, 'XI RPL A', 6),
(2, 'XI RPL B', 1),
(17, 'XI RPL C', 2),
(18, 'XI RPL D', 8);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggaran_siswa`
--

CREATE TABLE `pelanggaran_siswa` (
  `id_pelanggaran` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_jenis_pelanggaran` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggaran_siswa`
--

INSERT INTO `pelanggaran_siswa` (`id_pelanggaran`, `id_siswa`, `id_guru`, `id_jenis_pelanggaran`, `tanggal`, `keterangan`) VALUES
(3, 4, 6, 8, '2025-02-20', 's'),
(4, 7, 2, 3, '2026-04-08', 's'),
(5, 7, 6, 22, '2026-05-06', 'Lu gambar apaa nower');

-- --------------------------------------------------------

--
-- Struktur dari tabel `perijinan`
--

CREATE TABLE `perijinan` (
  `id_perijinan` int(11) NOT NULL,
  `id_siswa` int(11) DEFAULT NULL,
  `id_guru` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Izin','Sakit','Lainnya') DEFAULT NULL,
  `alasan` text DEFAULT NULL,
  `status_konfirmasi` enum('Pending','Disetujui','Ditolak') DEFAULT 'Pending',
  `waktu_input` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto_bukti` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `perijinan`
--

INSERT INTO `perijinan` (`id_perijinan`, `id_siswa`, `id_guru`, `tanggal`, `status`, `alasan`, `status_konfirmasi`, `waktu_input`, `foto_bukti`) VALUES
(17, 2, 4, '2026-05-12', 'Izin', 'aaa', 'Disetujui', '2026-05-12 04:15:30', 'izin_2_1778559330.png'),
(18, 2, 3, '2026-05-12', 'Izin', 'aaa', 'Ditolak', '2026-05-12 04:15:56', 'izin_2_1778559356.png'),
(19, 2, 3, '2026-05-12', 'Izin', 'aaa', 'Ditolak', '2026-05-12 04:16:23', 'izin_2_1778559383.png'),
(20, 2, 3, '2026-05-13', 'Sakit', 'h', 'Disetujui', '2026-05-12 22:22:03', 'izin_2_1778624523.png'),
(21, 4, 3, '2026-05-13', 'Izin', 'Izinnn', 'Disetujui', '2026-05-13 01:14:14', 'izin_4_1778634854.jpg'),
(22, NULL, NULL, '2026-05-14', 'Lainnya', 'Dispen', 'Pending', '2026-05-13 03:22:05', 'izin__1778642525.jpg'),
(23, NULL, NULL, '2026-05-14', 'Lainnya', 'Dispen', 'Pending', '2026-05-13 03:22:06', 'izin__1778642526.jpg'),
(24, NULL, NULL, '2026-05-14', 'Lainnya', 'Dispen', 'Pending', '2026-05-13 03:22:07', 'izin__1778642527.jpg'),
(25, NULL, NULL, '2026-05-14', 'Lainnya', 'Dispen', 'Pending', '2026-05-13 03:22:07', 'izin__1778642527.jpg'),
(26, NULL, NULL, '2026-05-14', 'Lainnya', 'Dispen', 'Pending', '2026-05-13 03:22:13', 'izin__1778642533.jpg'),
(27, NULL, NULL, '2026-05-13', 'Sakit', 'sada', 'Pending', '2026-05-13 03:22:32', 'izin__1778642552.png'),
(28, NULL, NULL, '2026-05-13', 'Sakit', 'sada', 'Pending', '2026-05-13 03:22:34', 'izin__1778642554.png'),
(29, NULL, NULL, '2026-05-13', 'Sakit', 'sada', 'Pending', '2026-05-13 03:22:34', 'izin__1778642554.png'),
(30, NULL, NULL, '2026-05-13', 'Sakit', 'hg', 'Pending', '2026-05-13 03:24:57', 'izin__1778642697.png'),
(31, NULL, NULL, '2026-05-13', 'Sakit', 'hg', 'Pending', '2026-05-13 03:24:58', 'izin__1778642698.png'),
(32, NULL, NULL, '2026-05-13', 'Izin', 's', 'Pending', '2026-05-13 03:27:48', 'izin__1778642867.jpg'),
(33, NULL, NULL, '2026-05-13', 'Izin', 's', 'Pending', '2026-05-13 03:29:52', 'izin__1778642992.jpg'),
(34, 4, NULL, '2026-05-13', 'Sakit', 's', 'Pending', '2026-05-13 03:31:41', 'izin_4_1778643101.png'),
(35, 4, 3, '2026-05-23', 'Izin', 'asd', 'Disetujui', '2026-05-13 03:32:26', 'izin_4_1778643146.png'),
(36, 4, 3, '2026-05-23', 'Izin', 'asd', 'Disetujui', '2026-05-13 03:33:29', 'izin_4_1778643209.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekap_bulanan`
--

CREATE TABLE `rekap_bulanan` (
  `id_rekap` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `bulan` int(11) NOT NULL,
  `tahun` int(11) NOT NULL,
  `total_hadir` int(11) DEFAULT 0,
  `total_izin` int(11) DEFAULT 0,
  `total_sakit` int(11) DEFAULT 0,
  `total_alpha` int(11) DEFAULT 0,
  `total_telat` int(11) DEFAULT 0,
  `total_poin` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `nis` varchar(20) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `id_kelas` int(11) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nis`, `nama_siswa`, `id_kelas`, `jenis_kelamin`) VALUES
(2, '24055', 'Ajimas Aptanegara', 1, 'L'),
(4, '24057', 'Akram Asad Aufa', 1, 'L'),
(6, '24056', 'GUGUGAGA', 2, 'P'),
(7, '24058', 'LALa', 2, 'L');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tindak_lanjut`
--

CREATE TABLE `tindak_lanjut` (
  `id_tindak_lanjut` int(11) NOT NULL,
  `min_poin` int(11) NOT NULL,
  `maks_poin` int(11) NOT NULL,
  `tindakan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tindak_lanjut`
--

INSERT INTO `tindak_lanjut` (`id_tindak_lanjut`, `min_poin`, `maks_poin`, `tindakan`) VALUES
(1, 1, 10, 'Teguran lisan dan pembinaan oleh Wali Kelas.'),
(2, 11, 20, 'Teguran tertulis (Surat Peringatan 1) yang ditandatangani oleh siswa dan Wali Kelas.'),
(3, 21, 35, 'Pemanggilan Orang Tua/Wali (SP 2) dan pembinaan oleh Guru BK.'),
(4, 36, 55, 'Pemanggilan Orang Tua/Wali (SP 3) dan membuat surat pernyataan bermaterai.'),
(5, 56, 75, 'Skorsing (diberhentikan sementara) selama 3 hari efektif sekolah.'),
(6, 76, 99, 'Skorsing selama 1 minggu dan Peringatan Terakhir sebelum dikeluarkan.'),
(7, 100, 999, 'Siswa dikembalikan kepada Orang Tua / Dikeluarkan dari sekolah.');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id_akun`),
  ADD UNIQUE KEY `kode_user` (`kode_user`);

--
-- Indeks untuk tabel `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id_guru`),
  ADD UNIQUE KEY `nip` (`nip`);

--
-- Indeks untuk tabel `jenis_pelanggaran`
--
ALTER TABLE `jenis_pelanggaran`
  ADD PRIMARY KEY (`id_jenis_pelanggaran`);

--
-- Indeks untuk tabel `kehadiran`
--
ALTER TABLE `kehadiran`
  ADD PRIMARY KEY (`id_kehadiran`),
  ADD KEY `id_guru` (`id_guru`);

--
-- Indeks untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`),
  ADD KEY `wali_kelas` (`wali_kelas`);

--
-- Indeks untuk tabel `pelanggaran_siswa`
--
ALTER TABLE `pelanggaran_siswa`
  ADD PRIMARY KEY (`id_pelanggaran`),
  ADD KEY `id_siswa` (`id_siswa`),
  ADD KEY `id_guru` (`id_guru`),
  ADD KEY `id_jenis_pelanggaran` (`id_jenis_pelanggaran`);

--
-- Indeks untuk tabel `perijinan`
--
ALTER TABLE `perijinan`
  ADD PRIMARY KEY (`id_perijinan`),
  ADD KEY `id_siswa` (`id_siswa`),
  ADD KEY `id_guru` (`id_guru`);

--
-- Indeks untuk tabel `rekap_bulanan`
--
ALTER TABLE `rekap_bulanan`
  ADD PRIMARY KEY (`id_rekap`),
  ADD UNIQUE KEY `id_siswa` (`id_siswa`,`bulan`,`tahun`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `nis` (`nis`),
  ADD KEY `id_kelas` (`id_kelas`);

--
-- Indeks untuk tabel `tindak_lanjut`
--
ALTER TABLE `tindak_lanjut`
  ADD PRIMARY KEY (`id_tindak_lanjut`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `akun`
--
ALTER TABLE `akun`
  MODIFY `id_akun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `guru`
--
ALTER TABLE `guru`
  MODIFY `id_guru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `jenis_pelanggaran`
--
ALTER TABLE `jenis_pelanggaran`
  MODIFY `id_jenis_pelanggaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `kehadiran`
--
ALTER TABLE `kehadiran`
  MODIFY `id_kehadiran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT untuk tabel `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `pelanggaran_siswa`
--
ALTER TABLE `pelanggaran_siswa`
  MODIFY `id_pelanggaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `perijinan`
--
ALTER TABLE `perijinan`
  MODIFY `id_perijinan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `rekap_bulanan`
--
ALTER TABLE `rekap_bulanan`
  MODIFY `id_rekap` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tindak_lanjut`
--
ALTER TABLE `tindak_lanjut`
  MODIFY `id_tindak_lanjut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `kehadiran`
--
ALTER TABLE `kehadiran`
  ADD CONSTRAINT `kehadiran_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`),
  ADD CONSTRAINT `kehadiran_ibfk_2` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`);

--
-- Ketidakleluasaan untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_ibfk_1` FOREIGN KEY (`wali_kelas`) REFERENCES `guru` (`id_guru`);

--
-- Ketidakleluasaan untuk tabel `pelanggaran_siswa`
--
ALTER TABLE `pelanggaran_siswa`
  ADD CONSTRAINT `pelanggaran_siswa_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`),
  ADD CONSTRAINT `pelanggaran_siswa_ibfk_2` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`),
  ADD CONSTRAINT `pelanggaran_siswa_ibfk_3` FOREIGN KEY (`id_jenis_pelanggaran`) REFERENCES `jenis_pelanggaran` (`id_jenis_pelanggaran`);

--
-- Ketidakleluasaan untuk tabel `perijinan`
--
ALTER TABLE `perijinan`
  ADD CONSTRAINT `perijinan_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`),
  ADD CONSTRAINT `perijinan_ibfk_2` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`);

--
-- Ketidakleluasaan untuk tabel `rekap_bulanan`
--
ALTER TABLE `rekap_bulanan`
  ADD CONSTRAINT `rekap_bulanan_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`);

--
-- Ketidakleluasaan untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
