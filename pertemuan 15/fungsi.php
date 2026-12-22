<?php

function bersihkan($teks)
{
  return htmlspecialchars($teks ?? "", ENT_QUOTES, "UTF-8");
}

function tebal($teks)
{
  return "<strong>" . bersihkan($teks) . "</strong>";
}

/** Menghitung sisa semester hingga batas yang ditentukan. */
function hitungSisaSemester(int $semesterSaatIni, int $batasSemester): int
{
  return $batasSemester - $semesterSaatIni;
}

/** Mengelompokkan semester menjadi awal, menengah, atau akhir. */
function tentukanKategoriSemester(int $semester): string
{
  if ($semester < 3) {
    return 'Semester awal';
  }

  if ($semester <= 6) {
    return 'Semester menengah';
  }

  return 'Semester akhir';
}

/** Memvalidasi data formulir yang disimpan sebagai larik asosiatif. */
function validasiFormulir(array $data): string
{
  $pesanKesalahan = '';
  $nama = $data['nama'] ?? '';
  $email = $data['email'] ?? '';
  $semester = $data['semester'] ?? '';
  $tanggal = $data['tanggal'] ?? '';
  $jenisPesan = $data['jenis_pesan'] ?? '';
  $prodi = $data['prodi'] ?? '';
  $pesan = $data['pesan'] ?? '';
  $minat = $data['minat'] ?? [];

  if ($nama === '') {
    $pesanKesalahan .= 'Nama lengkap wajib diisi. ';
  } elseif (strlen($nama) < 3 || strlen($nama) > 50) {
    $pesanKesalahan .= 'Nama lengkap harus 3 sampai 50 karakter. ';
  }

  if ($email === '') {
    $pesanKesalahan .= 'Email wajib diisi. ';
  } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $pesanKesalahan .= 'Format email tidak valid. ';
  } elseif (strlen($email) > 255) {
    $pesanKesalahan .= 'Email maksimal 255 karakter. ';
  }

  if ($semester === '') {
    $pesanKesalahan .= 'Semester wajib diisi. ';
  } else {
    $semesterValid = filter_var($semester, FILTER_VALIDATE_INT);

    if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
      $pesanKesalahan .= 'Semester harus berupa bilangan bulat antara 1 dan 14. ';
    }
  }

  if ($tanggal === '') {
    $pesanKesalahan .= 'Tanggal kunjungan wajib diisi. ';
  } else {
    $tanggalValid = DateTime::createFromFormat('!Y-m-d', $tanggal);

    if (!$tanggalValid || $tanggalValid->format('Y-m-d') !== $tanggal) {
      $pesanKesalahan .= 'Format tanggal kunjungan tidak valid. ';
    }
  }

  if (!in_array($jenisPesan, ['pertanyaan', 'saran'], true)) {
    $pesanKesalahan .= 'Jenis pesan tidak valid. ';
  }

  if (!in_array($prodi, ['SI', 'TI'], true)) {
    $pesanKesalahan .= 'Program studi tidak valid. ';
  }

  if ($pesan === '') {
    $pesanKesalahan .= 'Pesan wajib diisi. ';
  } elseif (strlen($pesan) > 300) {
    $pesanKesalahan .= 'Pesan maksimal 300 karakter. ';
  }

  $minatDiizinkan = ['HTML', 'CSS'];

  if (!is_array($minat)) {
    $pesanKesalahan .= 'Format pilihan topik tidak valid. ';
  } else {
    if (count($minat) === 0) {
      $pesanKesalahan .= 'Minat wajib dipilih minimal satu. ';
    }

    foreach ($minat as $topik) {
      if (!is_string($topik) || !in_array($topik, $minatDiizinkan, true)) {
        $pesanKesalahan .= 'Pilihan topik tidak valid. ';
        break;
      }
    }
  }

  return $pesanKesalahan;
}

/** Menyimpan data kontak ke tabel menggunakan prepared statement. */
function simpanKontak(mysqli $koneksi, array $data): bool
{
  $sql = "INSERT INTO tbl_kontak_2611500043
    (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

  $stmt = mysqli_prepare($koneksi, $sql);

  if (!$stmt) {
    return false;
  }

  $semester = (int) $data['semester'];
  // Pilihan checkbox digabung menjadi satu teks, misalnya "HTML,CSS".
  $minat = implode(',', array_unique($data['minat']));

  mysqli_stmt_bind_param(
    $stmt,
    'ssisssss',
    $data['nama'],
    $data['email'],
    $semester,
    $data['tanggal'],
    $data['jenis_pesan'],
    $minat,
    $data['prodi'],
    $data['pesan']
  );

  $berhasil = mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

  return $berhasil;
}

/**
 * Mengambil satu data kontak berdasarkan kunci utama.
 * Hasil: larik jika ditemukan, null jika tidak ada, false jika kueri gagal.
 */
function ambilKontak(mysqli $koneksi, int $id): array|false|null
{
  $sql = "SELECT * FROM tbl_kontak_2611500043 WHERE id = ?";
  $stmt = mysqli_prepare($koneksi, $sql);

  if (!$stmt) {
    return false;
  }

  mysqli_stmt_bind_param($stmt, 'i', $id);

  if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    return false;
  }

  $hasil = mysqli_stmt_get_result($stmt);
  $data = $hasil ? mysqli_fetch_assoc($hasil) : false;
  mysqli_stmt_close($stmt);

  return $data;
}

/** Memperbarui data kontak berdasarkan kunci utama menggunakan prepared statement. */
function ubahKontak(mysqli $koneksi, int $id, array $data): bool
{
  $sql = "UPDATE tbl_kontak_2611500043
    SET nama = ?, email = ?, semester = ?, tanggal = ?,
      jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
    WHERE id = ?";

  $stmt = mysqli_prepare($koneksi, $sql);

  if (!$stmt) {
    return false;
  }

  $semester = (int) $data['semester'];
  // Pilihan checkbox digabung menjadi satu teks, misalnya "HTML,CSS".
  $minat = implode(',', array_unique($data['minat']));

  mysqli_stmt_bind_param(
    $stmt,
    'ssisssssi',
    $data['nama'],
    $data['email'],
    $semester,
    $data['tanggal'],
    $data['jenis_pesan'],
    $minat,
    $data['prodi'],
    $data['pesan'],
    $id
  );

  $berhasil = mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

  return $berhasil;
}

/** Menghapus satu data kontak berdasarkan kunci utama menggunakan prepared statement. */
function hapusKontak(mysqli $koneksi, int $id): bool
{
  $sql = "DELETE FROM tbl_kontak_2611500043 WHERE id = ?";
  $stmt = mysqli_prepare($koneksi, $sql);

  if (!$stmt) {
    return false;
  }

  mysqli_stmt_bind_param($stmt, 'i', $id);

  // Berhasil hanya jika ada baris yang benar-benar terhapus.
  $berhasil = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
  mysqli_stmt_close($stmt);

  return $berhasil;
}
