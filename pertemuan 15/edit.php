<?php
session_start();
require_once __DIR__ . '/fungsi.php';
require_once __DIR__ . '/koneksi.php';

$namaMahasiswa = 'Vilcent';
$nim = '2611500043';

$pesanKesalahan = '';
$data = null;

$metodePost = $_SERVER['REQUEST_METHOD'] === 'POST';

// Menerima dan memvalidasi kunci utama (POST saat menyimpan, GET saat membuka formulir).
$id = filter_var($metodePost ? ($_POST['id'] ?? '') : ($_GET['id'] ?? ''), FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

if ($id === false) {
    $pesanKesalahan = 'ID kontak tidak valid.';
} else {
    $data = ambilKontak($koneksi, $id);

    if ($data === false) {
        $pesanKesalahan = 'Data kontak gagal diambil.';
    } elseif ($data === null) {
        $pesanKesalahan = 'Data kontak tidak ditemukan.';
    }
}

// Memproses penyimpanan perubahan data.
if ($metodePost) {
    // Kunci utama tidak valid atau data tidak ada: kembali ke halaman READ.
    if ($pesanKesalahan !== '') {
        $_SESSION['pesanKesalahan'] = $pesanKesalahan;
        header('Location: index.php#contact');
        exit;
    }

    // Checkbox dapat mengirimkan lebih dari satu nilai.
    $minat = $_POST['minat'] ?? [];

    if (!is_array($minat)) {
        $minat = [];
    }

    $dataFormulir = [
        'nama' => trim((string) ($_POST['nama'] ?? '')),
        'email' => trim((string) ($_POST['email'] ?? '')),
        'semester' => trim((string) ($_POST['semester'] ?? '')),
        'tanggal' => trim((string) ($_POST['tanggal'] ?? '')),
        'jenis_pesan' => trim((string) ($_POST['jenis_pesan'] ?? '')),
        'prodi' => trim((string) ($_POST['prodi'] ?? '')),
        'minat' => $minat,
        'pesan' => trim((string) ($_POST['pesan'] ?? ''))
    ];

    $pesanValidasi = validasiFormulir($dataFormulir);

    // Operasi UPDATE hanya dijalankan jika seluruh data valid.
    if ($pesanValidasi === '' && !ubahKontak($koneksi, $id, $dataFormulir)) {
        $pesanValidasi = 'Perubahan data gagal disimpan. Silakan coba lagi.';
    }

    // PRG: redirect sebelum menghasilkan keluaran HTML.
    if ($pesanValidasi === '') {
        $_SESSION['pesanSukses'] = 'Perubahan data kontak berhasil disimpan.';
        unset($_SESSION['formEdit'][$id]);
        header('Location: index.php#contact');
    } else {
        // Gagal: pertahankan isian sebelumnya.
        $_SESSION['formEdit'][$id] = [
            'data' => $dataFormulir,
            'pesan' => $pesanValidasi
        ];
        header('Location: edit.php?id=' . $id);
    }
    exit;
}

// Flash message dan isian sebelumnya hanya digunakan satu kali.
$pesanValidasi = '';
$isianLama = null;

if ($id !== false && isset($_SESSION['formEdit'][$id])) {
    $pesanValidasi = $_SESSION['formEdit'][$id]['pesan'];
    $isianLama = $_SESSION['formEdit'][$id]['data'];
    unset($_SESSION['formEdit'][$id]);
}

// Data lama untuk mengisi (prefill) formulir.
if ($pesanKesalahan === '') {
    $nama = $data['nama'];
    $email = $data['email'];
    $semesterForm = $data['semester'];
    $tanggal = $data['tanggal'];
    $jenisPesan = $data['jenis_pesan'];
    $prodi = $data['prodi'];
    $pesan = $data['pesan'];
    $minat = explode(',', $data['minat']);

    // Jika penyimpanan sebelumnya gagal, tampilkan kembali masukan pengguna.
    if ($isianLama !== null) {
        $nama = $isianLama['nama'];
        $email = $isianLama['email'];
        $semesterForm = $isianLama['semester'];
        $tanggal = $isianLama['tanggal'];
        $jenisPesan = $isianLama['jenis_pesan'];
        $prodi = $isianLama['prodi'];
        $pesan = $isianLama['pesan'];
        $minat = $isianLama['minat'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kontak</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <div class="header-top">
            <h1>Profil Mahasiswa</h1>

            <button
                class="nav-toggle"
                id="navToggle"
                type="button"
                aria-label="Buka navigasi"
                aria-controls="navMenu"
                aria-expanded="false">
                ☰
            </button>
        </div>

        <nav aria-label="Navigasi utama">
            <ul id="navMenu">
                <li><a href="index.php#home">Beranda</a></li>
                <li><a href="index.php#about">Tentang</a></li>
                <li><a href="index.php#contact">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="contact">
            <h2>Edit Kontak</h2>

            <p><a href="index.php#hasilKontak">Kembali ke data kontak</a></p>

            <?php if ($pesanKesalahan !== ''): ?>
                <p class="form-feedback-error" role="alert">
                    <?= bersihkan($pesanKesalahan) ?>
                </p>
            <?php else: ?>
            <?php if ($pesanValidasi !== ''): ?>
                <p class="form-feedback-error" role="alert">
                    <?= bersihkan($pesanValidasi) ?>
                </p>
            <?php endif; ?>

            <form
                id="editForm"
                class="js-contact-form"
                data-validation="contact"
                action="edit.php"
                method="post"
                novalidate>

                <input type="hidden" name="id" value="<?= (int) $id ?>">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        class="input-form"
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        minlength="3"
                        maxlength="50"
                        value="<?= bersihkan($nama) ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        class="input-form"
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        value="<?= bersihkan($email) ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="semester">Semester</label>
                    <input
                        class="input-form"
                        type="number"
                        id="semester"
                        name="semester"
                        value="<?= bersihkan($semesterForm) ?>"
                        min="1"
                        max="14"
                        required>
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal Kunjungan</label>
                    <input
                        class="input-form"
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="<?= bersihkan($tanggal) ?>"
                        required>
                </div>

                <fieldset class="form-group">
                    <legend>Jenis Pesan</legend>

                    <input
                        type="radio"
                        id="pertanyaan"
                        name="jenis_pesan"
                        value="pertanyaan"
                        <?= $jenisPesan === 'pertanyaan' ? 'checked' : '' ?>
                        required>
                    <label for="pertanyaan">Pertanyaan</label>

                    <input
                        type="radio"
                        id="saran"
                        name="jenis_pesan"
                        value="saran"
                        <?= $jenisPesan === 'saran' ? 'checked' : '' ?>>
                    <label for="saran">Saran</label>
                </fieldset>

                <fieldset class="form-group">
                    <legend>Topik yang Diminati</legend>

                    <input
                        type="checkbox"
                        id="minat-html"
                        name="minat[]"
                        value="HTML"
                        <?= in_array('HTML', $minat, true) ? 'checked' : '' ?>>
                    <label for="minat-html">HTML</label>

                    <input
                        type="checkbox"
                        id="minat-css"
                        name="minat[]"
                        value="CSS"
                        <?= in_array('CSS', $minat, true) ? 'checked' : '' ?>>
                    <label for="minat-css">CSS</label>
                </fieldset>

                <div class="form-group">
                    <label for="prodi">Program Studi</label>

                    <select
                        class="input-form"
                        id="prodi"
                        name="prodi"
                        required>
                        <option value="">-- Pilih Program Studi --</option>
                        <option
                            value="SI"
                            <?= $prodi === 'SI' ? 'selected' : '' ?>>
                            Sistem Informasi
                        </option>
                        <option
                            value="TI"
                            <?= $prodi === 'TI' ? 'selected' : '' ?>>
                            Teknik Informatika
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="pesan">Pesan</label>
                    <textarea
                        class="input-form"
                        id="pesan"
                        name="pesan"
                        maxlength="300"
                        placeholder="Tulis pesan Anda"
                        required><?= bersihkan($pesan) ?></textarea>
                </div>

                <p
                    class="form-feedback"
                    data-form-feedback
                    aria-live="polite"></p>

                <button type="submit">Simpan Perubahan</button>
                <button type="reset">Batal</button>
            </form>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>
            &copy; <?= date('Y') ?>
            <?= bersihkan($namaMahasiswa) ?>
            [<?= bersihkan($nim) ?>]
        </p>
    </footer>

    <script src="script.js"></script>
</body>

</html>
