// Cukup taruh fungsi ini 1x aja
function hapusData(id, tabel, kolomId) {
    let yakin = confirm(`Yakin mau menghapus data ini dari tabel ${tabel}?`);
    
    if (yakin) {
        let formData = new FormData();
        formData.append("id", id);
        formData.append("tabel", tabel);       // Kasih tau PHP nama tabelnya
        formData.append("kolom_id", kolomId);  // Kasih tau PHP nama kolom primary key-nya

        fetch("api/delete.php", { // Nembaknya ke 1 file ini aja
            method: "POST",
            body: formData
        })
        .then(r => r.json())
        .then(res => {
            if (res.status === "success") {
                alert("Data berhasil dihapus!");
                loadData(); // Memanggil ulang fungsi loadData di halaman yang sedang aktif
            } else {
                alert("Gagal menghapus: " + res.message);
            }
        })
        .catch(err => {
            console.error("Error Delete:", err);
            alert("Terjadi kesalahan koneksi saat menghapus data.");
        });
    }
}