# P14 — CRUD Update II: Validasi dan Penyimpanan Perubahan Data

**Nama:** Vilcent  
**NIM:** 2611500043  
**Program Studi:** Teknik Informatika  
**Mata Kuliah:** Pemrograman Web Dasar  
**Tahun Akademik:** 2026/2027 Gasal

## Deskripsi

Proyek Pertemuan 14 melanjutkan Pertemuan 13. Perubahan pada formulir **Edit** sekarang divalidasi dan disimpan dengan operasi `UPDATE`.

## Teknologi

- PHP
- MySQL
- MySQLi
- HTML
- CSS
- JavaScript
- Laragon
- phpMyAdmin

## Struktur Berkas

```text
pertemuan-14/
├── index.php
├── edit.php
├── koneksi.php
├── fungsi.php
├── script.js
├── style.css
├── README.md
├── ujikoneksi.php
├── tbl_kontak_2611500043.sql
├── sql sebelum p12.sql
└── img/
    └── foto-profil.jpeg
```

## Basis Data

**Nama database:** `db_pwd_2611500043`  
**Nama tabel:** `tbl_kontak_2611500043`

Tabel kontak memiliki kolom berikut:

| Kolom | Tipe data |
|---|---|
| id | INT, primary key, auto increment |
| nama | VARCHAR(50) |
| email | VARCHAR(255) |
| semester | TINYINT |
| tanggal | DATE |
| jenis_pesan | VARCHAR(20) |
| minat | VARCHAR(50) |
| prodi | VARCHAR(2) |
| pesan | VARCHAR(300) |

## Konfigurasi Koneksi

Berkas `koneksi.php` menghubungkan PHP ke database. Pastikan nama database sesuai:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "db_pwd_2611500043";
```

## Kueri READ

Data kontak diambil dari tabel menggunakan kueri:

```sql
SELECT * FROM tbl_kontak_2611500043;
```

Hasil kueri diproses dengan `mysqli_query()` dan `mysqli_fetch_assoc()`, kemudian ditampilkan di `index.php`.

## Operasi CREATE

```sql
INSERT INTO tbl_kontak_2611500043
(nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
VALUES (?, ?, ?, ?, ?, ?, ?, ?);
```

Alur: formulir `POST` → validasi → `INSERT` (prepared statement) → redirect (PRG) → flash message → `READ`.

- Jika berhasil, muncul pesan sukses dan formulir dikosongkan.
- Jika gagal, muncul pesan kesalahan dan isian sebelumnya dipertahankan.

## Pemilihan Data untuk Edit

```sql
SELECT * FROM tbl_kontak_2611500043 WHERE id = ?;
```

Alur: daftar kontak → **Edit** → `edit.php?id=...` → validasi ID → `SELECT` (prepared statement) → prefill formulir.

## Penyimpanan Perubahan (UPDATE)

```sql
UPDATE tbl_kontak_2611500043
SET nama = ?, email = ?, semester = ?, tanggal = ?,
    jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
WHERE id = ?;
```

Alur: formulir edit → `POST` → validasi ID dan data → `UPDATE` (prepared statement) → redirect (PRG) → flash message → `READ`.

- Jika berhasil, kembali ke `index.php` dengan pesan sukses.
- Jika gagal, kembali ke formulir edit dengan pesan kesalahan dan isian sebelumnya dipertahankan.
- Jika ID tidak valid atau data tidak ada, kembali ke `index.php` dengan pesan kesalahan.

## Cara Menjalankan

1. Jalankan Laragon dan klik **Start All**.
2. Pastikan Apache dan MySQL berjalan.
3. Pastikan database `db_pwd_2611500043` dan tabel `tbl_kontak_2611500043` tersedia di phpMyAdmin.
4. Buka aplikasi melalui alamat:

   `http://localhost/pwd/2611500043-PWD-TI1J-2627G/pertemuan-14/`

## Pengujian

| No. | Pengujian | Hasil |
|---:|---|---|
| 1 | Ubah data dengan isian valid; data di daftar berubah | Belum diuji |
| 2 | Simpan tanpa mengubah data; muncul pesan sukses | Belum diuji |
| 3 | Isian tidak valid (JavaScript nonaktif); pesan muncul dan isian dipertahankan | Belum diuji |
| 4 | ID pada POST diubah (kosong, 0, huruf, tidak ada) | Belum diuji |
| 5 | Muat ulang halaman setelah simpan; formulir tidak terkirim ulang | Belum diuji |
| 6 | CREATE dan prefill formulir edit masih berfungsi | Belum diuji |

## Catatan

Nama database dan tabel pada berkas PHP harus sama dengan nama database dan tabel yang tersedia di phpMyAdmin.
