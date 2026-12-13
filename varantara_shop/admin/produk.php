
<?php

// ADMIN 3: KELOLA PRODUK (READ)
// Menampilkan daftar produk dengan fitur ubah dan hapus.

// Memuat konfigurasi koneksi database.
require __DIR__ . '/../config/koneksi.php';

// Memastikan pengguna sudah login sebagai admin.
wajib_admin();

// Mengambil seluruh data produk berdasarkan ID terbaru.
$hasil = $conn->query(
    'SELECT * FROM produk ORDER BY id DESC'
);

// Menentukan judul halaman dan status area admin.
$judul = 'Kelola produk';
$admin_area = true;

// Memuat header halaman.
require __DIR__ . '/../includes/header.php';

?>

<h1 class="judul">Kelola produk</h1>

<?php if (isset($_GET['ok'])): ?>

    <p class="ok">
        Data berhasil disimpan.
    </p>

<?php endif; ?>

<a class="btn" href="form.php">
    Tambah produk
</a>

<div class="scroll">

    <table>

        <tr>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php while ($p = $hasil->fetch_assoc()): ?>

            <tr>

                <td>
                    <?= e($p['nama']) ?>
                </td>

                <td>
                    <?= e($p['kategori']) ?>
                </td>

                <td>
                    <?= rupiah($p['harga']) ?>
                </td>

                <td>
                    <?= (int) $p['stok'] ?>
                </td>

                <td class="aksi">

                    <!-- Tombol untuk mengubah data produk. -->
                    <a href="form.php?id=<?= (int) $p['id'] ?>">
                        Ubah
                    </a>

                    <!-- Form untuk menghapus data produk. -->
                    <form
                        method="post"
                        action="hapus.php"
                        class="hapus"
                    >

                        <?= csrf_field() ?>

                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int) $p['id'] ?>"
                        >

                        <button class="link danger">
                            Hapus
                        </button>

                    </form>

                </td>

            </tr>

        <?php endwhile; ?>

    </table>

</div>

<?php

// Memuat footer halaman.
require __DIR__ . '/../includes/footer.php';

?>
