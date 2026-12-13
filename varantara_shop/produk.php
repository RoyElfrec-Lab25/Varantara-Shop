
<?php

// HALAMAN VISITOR 2: DAFTAR PRODUK
// Menampilkan daftar produk dengan fitur pencarian dan filter kategori.

// Memuat konfigurasi koneksi database.
require __DIR__ . '/config/koneksi.php';

// Menentukan judul halaman.
$judul = 'Koleksi';

// Mengambil kata kunci pencarian dan kategori dari URL.
$q   = trim($_GET['q'] ?? '');
$kat = $_GET['kategori'] ?? '';

// Menyiapkan query pencarian produk berdasarkan nama.
$sql  = 'SELECT * FROM produk WHERE nama LIKE ?';
$cari = '%' . $q . '%';

// Memeriksa apakah kategori yang dipilih valid.
if (in_array($kat, ['Aksesoris', 'Pakaian'], true)) {

    // Mengambil produk berdasarkan nama dan kategori.
    $st = $conn->prepare(
        $sql . ' AND kategori = ? ORDER BY id DESC'
    );

    $st->bind_param('ss', $cari, $kat);

} else {

    // Mengambil semua produk berdasarkan nama.
    $st = $conn->prepare(
        $sql . ' ORDER BY id DESC'
    );

    $st->bind_param('s', $cari);
}

// Menjalankan query dan mengambil hasilnya.
$st->execute();
$hasil = $st->get_result();

// Memuat header halaman.
require __DIR__ . '/includes/header.php';

?>

<h1 class="judul">Koleksi</h1>

<form class="filter" method="get">

    <input
        type="search"
        name="q"
        placeholder="Cari nama produk"
        value="<?= e($q) ?>"
    >

    <select name="kategori">
        <option value="">Semua kategori</option>

        <?php foreach (['Aksesoris', 'Pakaian'] as $k): ?>
            <option value="<?= e($k) ?>" <?= $kat === $k ? 'selected' : '' ?>>
                <?= e($k) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <button class="btn">Cari</button>

</form>

<div class="grid">

    <?php if ($hasil->num_rows === 0): ?>

        <p>Produk tidak ditemukan. Coba kata kunci lain.</p>

    <?php endif; ?>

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
