<?php
// e(): escape teks agar tag HTML/JS dari input tidak dijalankan browser (mencegah XSS).
function e(mixed $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

// rupiah(): ubah angka 1500000 menjadi "Rp 1.500.000".
function rupiah(int|float|string $n): string
{
    return 'Rp ' . number_format((float) $n, 0, ',', '.');
}

// wajib_admin(): penjaga halaman admin. Tanpa session login, pengguna dilempar ke login.
function wajib_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: ' . BASE . '/admin/login.php');
        exit;
    }
}

// csrf_field() dan csrf_cek(): token rahasia di setiap form POST agar form tidak bisa dikirim dari situs lain.
function csrf_field(): string
{
    if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }

    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function csrf_cek(): void
{
    $sessionToken = $_SESSION['csrf'] ?? '';
    $postToken    = $_POST['csrf'] ?? '';

    if (
        !is_string($sessionToken) ||
        !is_string($postToken) ||
        $sessionToken === '' ||
        !hash_equals($sessionToken, $postToken)
    ) {
        http_response_code(403);
        exit('Token form tidak valid.');
    }
}

// upload_gambar(): validasi dan simpan gambar. null = tidak ada file, false = file ditolak, string = nama file baru.
function upload_gambar(array $f): string|false|null
{
    $error = $f['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $tmpName = $f['tmp_name'] ?? '';
    $size    = (int) ($f['size'] ?? 0);

    if (
        $error !== UPLOAD_ERR_OK ||
        !is_string($tmpName) ||
        $tmpName === '' ||
        !is_uploaded_file($tmpName) ||
        $size <= 0 ||
        $size > 2 * 1024 * 1024 // Maksimal 2 MB
    ) {
        return false;
    }

    $izin = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($tmpName);

    if (!is_string($mime) || !isset($izin[$mime])) {
        return false;
    }

    $uploadDir = __DIR__ . '/../uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        return false;
    }

    $namaBaru   = bin2hex(random_bytes(8)) . '.' . $izin[$mime];
    $tujuanFile = $uploadDir . '/' . $namaBaru;

    if (!move_uploaded_file($tmpName, $tujuanFile)) {
        return false;
    }

    return $namaBaru;
}

// kartu(): cetak satu kotak produk. Dipakai di Home dan halaman Produk.
function kartu(array $p): string
{
    $id       = (int) ($p['id'] ?? 0);
    $nama     = (string) ($p['nama'] ?? '');
    $kategori = (string) ($p['kategori'] ?? '');
    $harga    = $p['harga'] ?? 0;
    $gambar   = trim((string) ($p['gambar'] ?? ''));

    $inisial = $nama !== '' ? mb_substr($nama, 0, 1, 'UTF-8') : '?';

    if ($gambar !== '') {
        $imgHtml = '<img src="' . e(BASE) . '/uploads/' . e($gambar) . '" alt="' . e($nama) . '" loading="lazy">';
    } else {
        $imgHtml = '<div class="noimg">' . e($inisial) . '</div>';
    }

    return '<a class="card" href="' . e(BASE) . '/detail.php?id=' . $id . '">'
        . '<div class="thumb">' . $imgHtml . '</div>'
        . '<div class="info">'
        . '<span class="kat">' . e($kategori) . '</span>'
        . '<h3>' . e($nama) . '</h3>'
        . '<p class="harga">' . rupiah($harga) . '</p>'
        . '</div>'
        . '</a>';
}