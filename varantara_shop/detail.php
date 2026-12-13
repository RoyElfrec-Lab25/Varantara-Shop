
<?php

// HALAMAN VISITOR 3: DETAIL PRODUK
// Menampilkan informasi satu produk berdasarkan ID dari URL detail.php?id=...

// Memuat konfigurasi koneksi database.
require __DIR__ . '/config/koneksi.php';

// Mengambil ID produk dari URL dan mengubahnya menjadi integer.
$id = (int) ($_GET['id'] ?? 0);

// Menyiapkan query untuk mengambil data produk berdasarkan ID.
$st = $conn->prepare(
    'SELECT * FROM produk WHERE id = ?'
);

$st->bind_param('i', $id);

// Menjalankan query dan mengambil data produk.
$st->execute();
$p = $st->get_result()->fetch_assoc();

// Mengatur respons HTTP jika produk tidak ditemukan.
if (!$p) {
    http_response_code(404);
}

// Menentukan judul halaman.
$judul = $p['nama'] ?? 'Produk tidak ditemukan';

// Memuat header halaman.
require __DIR__ . '/includes/header.php';

// Menampilkan pesan jika produk tidak ditemukan.
if (!$p) {

    echo '<p>Produk tidak ditemukan.</p>';
    echo '<a class="btn" href="produk.php">Kembali ke koleksi</a>';

    // Memuat footer sebelum menghentikan proses.
    require __DIR__ . '/includes/footer.php';

    exit;
}

?>

<div class="detail">

    <div class="thumb big">

        <?php if ($p['gambar']): ?>

            <img
                src="<?= BASE ?>/uploads/<?= e($p['gambar']) ?>"
                alt="<?= e($p['nama']) ?>"
            >

        <?php else: ?>

            <div class="noimg">
                <?= e(mb_substr($p['nama'], 0, 1)) ?>
            </div>

        <?php endif; ?>

    </div>

    <div>

        <span class="kat">
            <?= e($p['kategori']) ?>
        </span>

        <h1>
            <?= e($p['nama']) ?>
        </h1>

        <p class="harga besar">
            <?= rupiah($p['harga']) ?>
        </p>

        <p>
            <?= $p['stok'] > 0
                ? 'Stok tersedia: ' . (int) $p['stok']
                : 'Stok habis'
            ?>
        </p>

        <p>
            <?= nl2br(e($p['deskripsi'])) ?>
        </p>

        <a class="btn ghost" href="produk.php">
            Kembali ke koleksi
        </a>

    </div>

</div>

<?php

// Memuat footer halaman.
require __DIR__ . '/includes/footer.php';

?>
