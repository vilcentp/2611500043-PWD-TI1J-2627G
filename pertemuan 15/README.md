# P15 — Hapus Data dan Integrasi CRUD

## Identitas

- Nama: Vilcent
- NIM: 2611500043
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2026/2027 Gasal

## Deskripsi

Proyek ini melanjutkan pekerjaan dari Pertemuan 14. Pada Pertemuan 15, data kontak dapat dihapus. Fitur edit dari Pertemuan 14 tetap tersedia. Data yang dikirim dari formulir diperiksa terlebih dahulu, kemudian perubahan disimpan ke database menggunakan perintah `UPDATE`.

## Teknologi

- PHP dan MySQLi
- MySQL
- HTML, CSS, dan JavaScript
- Laragon
- phpMyAdmin

## Struktur Berkas

```text
pertemuan-15/
├── index.php
├── edit.php
├── hapus.php
├── koneksi.php
├── fungsi.php
├── script.js
├── style.css
├── README.md
├── ujikoneksi.php
├── tbl_kontak_2611500043.sql
├── sql sebelum15.sql
└── img/
    └── foto-profil.jpeg
```

## Database

- Nama database: `db_pwd_2611500043`
- Nama tabel: `tbl_kontak_2611500043`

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

Pengaturan koneksi pada `koneksi.php`:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "db_pwd_2611500043";
```

## Alur Data

Data kontak ditampilkan dengan perintah:

```sql
SELECT * FROM tbl_kontak_2611500043;
```

Saat tombol **Edit** dipilih, data dicari menggunakan ID:

```sql
SELECT * FROM tbl_kontak_2611500043 WHERE id = ?;
```

Setelah formulir edit dikirim, aplikasi memeriksa ID dan isi data. Jika valid, perubahan disimpan menggunakan prepared statement:

```sql
UPDATE tbl_kontak_2611500043
SET nama = ?, email = ?, semester = ?, tanggal = ?,
    jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
WHERE id = ?;
```

Proses tambah data menggunakan perintah:

```sql
INSERT INTO tbl_kontak_2611500043
(nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
VALUES (?, ?, ?, ?, ?, ?, ?, ?);
```

Setelah data diproses, aplikasi melakukan redirect dan menampilkan pesan berhasil atau gagal. Jika validasi formulir edit gagal, nilai yang sudah dimasukkan tetap ditampilkan.

## Hapus Data (DELETE)

Setiap data kontak memiliki tombol **Delete**. Setelah pengguna menyetujui konfirmasi, ID dikirim dengan metode `POST` ke `hapus.php`, divalidasi, lalu dihapus menggunakan prepared statement:

```sql
DELETE FROM tbl_kontak_2611500043 WHERE id = ?;
```

Setelah diproses, aplikasi melakukan redirect ke daftar kontak dan menampilkan pesan berhasil atau gagal. Dengan ini operasi Create, Read, Update, dan Delete sudah terintegrasi.

## Cara Menjalankan

1. Buka Laragon, lalu klik **Start All**.
2. Pastikan Apache dan MySQL berjalan.
3. Pastikan database `db_pwd_2611500043` dan tabel `tbl_kontak_2611500043` tersedia di phpMyAdmin.
4. Buka alamat berikut di browser:

   `http://localhost/pwd/2611500043-PWD-TI1J-2627G/pertemuan-15/`

## Pengujian

| No. | Pengujian | Hasil |
|---:|---|---|
| 1 | Klik Delete lalu Batal; data tetap ada | Belum diuji |
| 2 | Klik Delete lalu OK; data hilang dan muncul pesan sukses | Belum diuji |
| 3 | Muat ulang halaman setelah hapus; permintaan tidak terkirim ulang | Belum diuji |
| 4 | Membuka `hapus.php` langsung di browser (GET) ditolak | Belum diuji |
| 5 | ID pada POST kosong, `0`, huruf, atau tidak ditemukan | Belum diuji |
| 6 | Siklus lengkap: tambah, tampil, edit, hapus | Belum diuji |


Catatan hasil pengujian diperbarui setelah setiap pengujian benar-benar dilakukan.