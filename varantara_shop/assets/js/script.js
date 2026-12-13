
/* ========================================
   1. NAVIGASI RESPONSIF
   Membuka dan menutup menu pada layar kecil.
======================================== */

// Mengambil elemen tombol menu dan navigasi.
const burger = document.getElementById('burger');
const menu = document.getElementById('menu');

// Menambahkan event listener pada tombol menu.
if (burger) {
    burger.addEventListener('click', () => {
        menu.classList.toggle('open');
    });
}


/* ========================================
   2. KONFIRMASI HAPUS PRODUK
   Meminta konfirmasi sebelum menghapus produk.
======================================== */

// Mengambil seluruh form hapus produk.
document.querySelectorAll('form.hapus').forEach(form => {

    // Menambahkan event listener ketika form dikirim.
    form.addEventListener('submit', event => {

        // Membatalkan penghapusan jika pengguna menolak konfirmasi.
        if (!confirm('Hapus produk ini? Data tidak bisa dikembalikan.')) {
            event.preventDefault();
        }

    });

});


/* ========================================
   3. PREVIEW GAMBAR
   Menampilkan pratinjau gambar sebelum diunggah
   dan membatasi ukuran file maksimal 2 MB.
======================================== */

// Mengambil elemen input gambar dan preview.
const input = document.getElementById('gambar');
const prev = document.getElementById('preview');

// Memeriksa apakah input gambar tersedia.
if (input) {

    // Menambahkan event listener ketika file dipilih.
    input.addEventListener('change', () => {

        // Mengambil file gambar yang dipilih.
        const file = input.files[0];

        // Menghentikan proses jika tidak ada file.
        if (!file) {
            return;
        }

        // Memeriksa ukuran file maksimal 2 MB.
        if (file.size > 2 * 1024 * 1024) {

            alert('Ukuran gambar maksimal 2 MB.');

            // Mengosongkan input jika ukuran file melebihi batas.
            input.value = '';

            return;
        }

        // Membuat URL sementara untuk menampilkan gambar.
        prev.src = URL.createObjectURL(file);

        // Menampilkan elemen preview gambar.
        prev.hidden = false;

    });

}
