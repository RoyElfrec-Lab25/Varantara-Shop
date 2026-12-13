
<?php

// ADMIN 1: HALAMAN LOGIN
// Memverifikasi username dan password admin menggunakan password_verify().

// Memuat konfigurasi koneksi database.
require __DIR__ . '/../config/koneksi.php';

// Memeriksa apakah admin sudah login.
if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Menyiapkan variabel pesan kesalahan.
$error = '';

// Memproses formulir login jika dikirim menggunakan metode POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Memeriksa token CSRF.
    csrf_cek();

    // Mengambil data admin berdasarkan username.
    $st = $conn->prepare(
        'SELECT id, password FROM admin WHERE username = ?'
    );

    $st->bind_param('s', $_POST['username']);

    // Menjalankan query dan mengambil data admin.
    $st->execute();
    $a = $st->get_result()->fetch_assoc();

    // Memverifikasi password dengan hash yang tersimpan di database.
    if ($a && password_verify($_POST['password'], $a['password'])) {

        // Memperbarui ID session untuk mencegah session fixation.
        session_regenerate_id(true);

        // Menyimpan ID admin ke dalam session.
        $_SESSION['admin_id'] = $a['id'];

        // Mengarahkan admin ke halaman dashboard.
        header('Location: dashboard.php');
        exit;
    }

    // Menampilkan pesan jika autentikasi gagal.
    $error = 'Username atau password salah.';
}

// Menentukan judul halaman.
$judul = 'Masuk admin';

// Memuat header halaman.
require __DIR__ . '/../includes/header.php';

?>

<form class="form kecil" method="post">

    <h1>Masuk admin</h1>

    <?php if ($error): ?>

        <p class="alert">
            <?= e($error) ?>
        </p>

    <?php endif; ?>

    <?= csrf_field() ?>

    <label>
        Username
        <input
            type="text"
            name="username"
            required
            autofocus
        >
    </label>

    <label>
        Password
        <input
            type="password"
            name="password"
            required
        >
    </label>

    <button class="btn">
        Masuk
    </button>

</form>

<?php

// Memuat footer halaman.
require __DIR__ . '/../includes/footer.php';

?>
