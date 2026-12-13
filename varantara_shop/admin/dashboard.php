
<?php

// ADMIN 2: DASHBOARD
// Menampilkan ringkasan data produk, stok, dan kategori.

// Memuat konfigurasi koneksi database.
require __DIR__ . '/../config/koneksi.php';

// Memastikan pengguna sudah login sebagai admin.
wajib_admin();

// Mengambil ringkasan data produk dari database.
$sql = "
    SELECT
        COUNT(*) AS total,
        COALESCE(SUM(stok), 0) AS stok,
        SUM(kategori = 'Aksesoris') AS aks,
        SUM(kategori = 'Pakaian') AS pak
    FROM produk
";

// Menjalankan query dan mengambil hasilnya.
$r = $conn->query($sql)->fetch_assoc();

// Menentukan judul halaman dan status area admin.
$judul = 'Dashboard';
$admin_area = true;

// Memuat header halaman.
require __DIR__ . '/../includes/header.php';

?>

<h1 class="judul">Dashboard</h1>

<div class="stat">

    <div>
        <b><?= (int) $r['total'] ?></b>
        Total produk
    </div>

    <div>
        <b><?= (int) $r['stok'] ?></b>
        Total stok
    </div>

    <div>
        <b><?= (int) $r['aks'] ?></b>
        Aksesoris
    </div>

    <div>
        <b><?= (int) $r['pak'] ?></b>
        Pakaian
    </div>

</div>

<a class="btn" href="form.php">
    Tambah produk
</a>

<?php

// Memuat footer halaman.
require __DIR__ . '/../includes/footer.php';

?>