// Mengisi kolom divisi secara otomatis saat nama karyawan dipilih (Soal Bagian 3 - Create)
function isiOtomatisDivisi() {
    const selectKaryawan = document.getElementById('pilih_karyawan');
    const opsiTerpilih = selectKaryawan.options[selectKaryawan.selectedIndex];
    const namaDivisi = opsiTerpilih.getAttribute('data-divisi');
    document.getElementById('divisi_auto').value = namaDivisi ? namaDivisi : '';
}

// Fitur Filter Baris Tabel Berdasarkan Kalender Tanpa Reload Halaman (Manipulasi DOM)
document.getElementById('pilih_tanggal').addEventListener('change', function() {
    const tanggalFilter = this.value;
    const barisTabel = document.querySelectorAll('.item-booking');

    barisTabel.forEach(row => {
        const tanggalBaris = row.getAttribute('data-date');
        if (tanggalFilter === "" || tanggalBaris === tanggalFilter) {
            row.style.display = ""; // Tampilkan baris
        } else {
            row.style.display = "none"; // Sembunyikan baris
        }
    });
});

// Fitur Validasi Konfirmasi Penghapusan dengan Teks Keras "HAPUS"
function prosesHapus(idBooking) {
    const tokenVerifikasi = prompt("Anda yakin menghapus data peminjaman ini?\nJika anda yakin, masukkan teks konfirmasi berikut: HAPUS");
    if (tokenVerifikasi === "HAPUS") {
        window.location.href = "/booking/hapus.php?id=" + idBooking;
    } else if (tokenVerifikasi !== null) {
        alert("Konfirmasi gagal. Kata kunci yang Anda masukkan salah.");
    }
}