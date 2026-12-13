
<?php

// ADMIN: LOGOUT
// Menghapus seluruh data session dan mengarahkan admin kembali ke halaman login.

// Memuat konfigurasi koneksi database dan session.
require __DIR__ . '/../config/koneksi.php';

// Mengosongkan seluruh data session.
$_SESSION = [];

// Menghancurkan session yang sedang aktif.
session_destroy();

// Mengarahkan pengguna kembali ke halaman login.
header('Location: login.php');
exit;

?>