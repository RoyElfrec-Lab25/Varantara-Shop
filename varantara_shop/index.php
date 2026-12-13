
<?php

// HALAMAN VISITOR 1: BERANDA
// Menampilkan 4 produk terbaru.

// Memuat konfigurasi koneksi database.
require __DIR__ . '/config/koneksi.php';

// Menentukan judul halaman.
$judul = 'Beranda';

// Mengambil 4 produk terbaru berdasarkan ID.
$hasil = $conn->query(
    'SELECT * FROM produk ORDER BY id DESC LIMIT 4'
);

// Memuat header halaman.
require __DIR__ . '/includes/header.php';

?>

<section class="hero">
    <h1>Barang mewah, dipilih dengan teliti.</h1>

    <p>
        Jam tangan, perhiasan, tas, dan busana dari bahan terbaik.
        Semua stok tersedia dan siap kirim.
    </p>

    <a class="btn" href="produk.php">
        Lihat koleksi
    </a>
</section>

<h2 class="judul">Baru datang</h2>

<div class="grid">
    <?php
    while ($p = $hasil->fetch_assoc()) {
        echo kartu($p);
    }
    ?>
</div>

<?php

// Memuat footer halaman.
require __DIR__ . '/includes/footer.php';

?>
