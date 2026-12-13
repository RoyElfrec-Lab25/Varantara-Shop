
<?php

// ADMIN: HAPUS PRODUK (DELETE)
// Hanya menerima permintaan POST dari admin yang sudah login
// dan memiliki token CSRF yang valid.

// Memuat konfigurasi koneksi database.
require __DIR__ . '/../config/koneksi.php';

// Memastikan pengguna sudah login sebagai admin.
wajib_admin();

// Memastikan permintaan menggunakan metode POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: produk.php');
    exit;
}

// Memeriksa token keamanan CSRF.
csrf_cek();

// Mengambil ID produk dari formulir.
$id = (int) ($_POST['id'] ?? 0);

// Mengambil nama file gambar berdasarkan ID produk.
$st = $conn->prepare(
    'SELECT gambar FROM produk WHERE id = ?'
);

$st->bind_param('i', $id);

// Menjalankan query dan mengambil data produk.
$st->execute();
$row = $st->get_result()->fetch_assoc();

// Memeriksa apakah produk ditemukan.
if ($row) {

    // Menghapus file gambar produk jika tersedia.
    if ($row['gambar']) {
        @unlink(__DIR__ . '/../uploads/' . $row['gambar']);
    }

    // Menyiapkan query untuk menghapus data produk.
    $d = $conn->prepare(
        'DELETE FROM produk WHERE id = ?'
    );

    $d->bind_param('i', $id);

    // Menjalankan query penghapusan produk.
    $d->execute();
}

// Mengarahkan kembali ke halaman kelola produk.
header('Location: produk.php?ok=1');
exit;

?>