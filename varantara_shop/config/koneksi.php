
<?php

// Memulai session.
session_start();

// Konfigurasi direktori utama proyek.
define('BASE', '/varantara_shop');

// Konfigurasi koneksi database.
$conn = new mysqli(
    'localhost',
    'root',
    '',
    'varantara_shop'
);

// Memeriksa koneksi database.
if ($conn->connect_error) {
    die('Koneksi database gagal.');
}

// Mengatur charset koneksi database.
$conn->set_charset('utf8mb4');

// Memuat fungsi bantuan.
require __DIR__ . '/../includes/fungsi.php';

