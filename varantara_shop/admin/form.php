
<?php

// ADMIN 4: FORM TAMBAH DAN UBAH PRODUK (CREATE & UPDATE)
// Jika terdapat parameter ?id= pada URL, form digunakan untuk mengubah produk.

// Memuat konfigurasi koneksi database.
require __DIR__ . '/../config/koneksi.php';

// Memastikan pengguna sudah login sebagai admin.
wajib_admin();

// Mengambil ID produk dari URL.
$id = (int) ($_GET['id'] ?? 0);

// Menyiapkan data awal produk.
$p = [
    'nama'      => '',
    'kategori'  => 'Aksesoris',
    'harga'     => '',
    'stok'      => '',
    'deskripsi' => '',
    'gambar'    => null
];

// Menyiapkan array untuk menampung pesan kesalahan.
$err = [];

// Memeriksa apakah form berada dalam mode ubah produk.
if ($id) {

    // Mengambil data produk berdasarkan ID.
    $st = $conn->prepare(
        'SELECT * FROM produk WHERE id = ?'
    );

    $st->bind_param('i', $id);

    // Menjalankan query dan mengambil data produk.
    $st->execute();
    $p = $st->get_result()->fetch_assoc();

    // Mengarahkan kembali jika produk tidak ditemukan.
    if (!$p) {
        header('Location: produk.php');
        exit;
    }
}

// Memproses data jika form dikirim menggunakan metode POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Memeriksa token CSRF.
    csrf_cek();

    // Mengambil dan membersihkan data dari formulir.
    $nama  = trim($_POST['nama']);
    $kat   = $_POST['kategori'];
    $harga = (int) $_POST['harga'];
    $stok  = (int) $_POST['stok'];
    $desk  = trim($_POST['deskripsi']);

    // VALIDASI INPUT
    // Memastikan nama produk terisi dan tidak melebihi 150 karakter.
    if ($nama === '' || mb_strlen($nama) > 150) {
        $err[] = 'Nama wajib diisi, maksimal 150 karakter.';
    }

    // Memastikan kategori sesuai dengan pilihan yang tersedia.
    if (!in_array($kat, ['Aksesoris', 'Pakaian'], true)) {
        $err[] = 'Kategori tidak valid.';
    }

    // Memastikan harga lebih besar dari nol.
    if ($harga <= 0) {
        $err[] = 'Harga harus lebih dari 0.';
    }

    // Memastikan stok tidak bernilai negatif.
    if ($stok < 0) {
        $err[] = 'Stok tidak boleh negatif.';
    }

    // Memproses upload gambar produk.
    $g = upload_gambar($_FILES['gambar']);

    // Memastikan gambar sesuai format dan batas ukuran.
    if ($g === false) {
        $err[] = 'Gambar harus JPG, PNG, atau WEBP, maksimal 2 MB.';
    }

    // Menyimpan data jika tidak ditemukan kesalahan validasi.
    if (!$err) {

        // MODE UPDATE: Mengubah data produk yang sudah ada.
        if ($id) {

            // Menggunakan gambar lama jika tidak ada gambar baru.
            $gambar = $g ?? $p['gambar'];

            // Menghapus gambar lama jika gambar baru berhasil diunggah.
            if ($g && $p['gambar']) {
                @unlink(__DIR__ . '/../uploads/' . $p['gambar']);
            }

            // Menyiapkan query untuk memperbarui data produk.
            $st = $conn->prepare(
                'UPDATE produk
                 SET nama = ?, kategori = ?, harga = ?, stok = ?,
                     deskripsi = ?, gambar = ?
                 WHERE id = ?'
            );

            $st->bind_param(
                'ssiissi',
                $nama,
                $kat,
                $harga,
                $stok,
                $desk,
                $gambar,
                $id
            );

        } else {

            // MODE CREATE: Menambahkan produk baru.
            $st = $conn->prepare(
                'INSERT INTO produk
                 (nama, kategori, harga, stok, deskripsi, gambar)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );

            $st->bind_param(
                'ssiiss',
                $nama,
                $kat,
                $harga,
                $stok,
                $desk,
                $g
            );
        }

        // Menjalankan query penyimpanan data.
        $st->execute();

        // Mengarahkan kembali ke halaman kelola produk.
        header('Location: produk.php?ok=1');
        exit;
    }

    // Mengembalikan data yang telah diketik ke dalam form
    // jika ditemukan kesalahan validasi.
    $p = array_merge($p, [
        'nama'      => $nama,
        'kategori'  => $kat,
        'harga'     => $harga,
        'stok'      => $stok,
        'deskripsi' => $desk
    ]);
}

// Menentukan judul halaman berdasarkan mode form.
$judul = $id ? 'Ubah produk' : 'Tambah produk';

// Menandai halaman sebagai bagian dari area admin.
$admin_area = true;

// Memuat header halaman.
require __DIR__ . '/../includes/header.php';

?>

<form class="form" method="post" enctype="multipart/form-data">

    <h1>
        <?= e($judul) ?>
    </h1>

    <!-- Menampilkan pesan kesalahan validasi. -->
    <?php foreach ($err as $m): ?>

        <p class="alert">
            <?= e($m) ?>
        </p>

    <?php endforeach; ?>

    <!-- Token keamanan CSRF. -->
    <?= csrf_field() ?>

    <!-- Input nama produk. -->
    <label>
        Nama produk

        <input
            type="text"
            name="nama"
            value="<?= e($p['nama']) ?>"
            required
        >
    </label>

    <!-- Pilihan kategori produk. -->
    <label>
        Kategori

        <select name="kategori">

            <?php foreach (['Aksesoris', 'Pakaian'] as $k): ?>

                <option
                    value="<?= e($k) ?>"
                    <?= $p['kategori'] === $k ? 'selected' : '' ?>
                >
                    <?= e($k) ?>
                </option>

            <?php endforeach; ?>

        </select>
    </label>

    <!-- Input harga produk. -->
    <label>
        Harga (Rp)

        <input
            type="number"
            name="harga"
            min="1"
            value="<?= e($p['harga']) ?>"
            required
        >
    </label>

    <!-- Input jumlah stok produk. -->
    <label>
        Stok

        <input
            type="number"
            name="stok"
            min="0"
            value="<?= e($p['stok']) ?>"
            required
        >
    </label>

    <!-- Input deskripsi produk. -->
    <label>
        Deskripsi

        <textarea
            name="deskripsi"
            rows="4"
        ><?= e($p['deskripsi']) ?></textarea>
    </label>

    <!-- Input upload gambar produk. -->
    <label>
        Gambar (JPG, PNG, WEBP, maks 2 MB)

        <input
            type="file"
            name="gambar"
            id="gambar"
            accept="image/*"
        >
    </label>

    <!-- Preview gambar produk. -->
    <img
        id="preview"
        alt=""
        <?= $p['gambar']
            ? 'src="' . BASE . '/uploads/' . e($p['gambar']) . '"'
            : 'hidden'
        ?>
    >

    <!-- Tombol aksi form. -->
    <div class="baris">

        <button class="btn">
            Simpan produk
        </button>

        <a class="btn ghost" href="produk.php">
            Batal
        </a>

    </div>

</form>

<?php

// Memuat footer halaman.
require __DIR__ . '/../includes/footer.php';

?>
