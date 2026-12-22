<?php
session_start();
require_once __DIR__ . '/fungsi.php';
require_once __DIR__ . '/koneksi.php';

// Penghapusan hanya boleh melalui metode POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['pesanKesalahan'] = 'Permintaan hapus tidak valid.';
    header('Location: index.php#contact');
    exit;
}

// Menerima dan memvalidasi kunci utama.
$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

if ($id === false) {
    $_SESSION['pesanKesalahan'] = 'ID kontak tidak valid.';
} elseif (hapusKontak($koneksi, $id)) {
    $_SESSION['pesanSukses'] = 'Data kontak berhasil dihapus.';
    unset($_SESSION['formEdit'][$id]);
} else {
    $_SESSION['pesanKesalahan'] = 'Data kontak gagal dihapus atau tidak ditemukan.';
}

// PRG: kembali ke halaman READ.
header('Location: index.php#contact');
exit;
