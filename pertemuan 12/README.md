# P12 — CRUD Create dengan MySQLi Prepared Statement

**Nama:** Vilcent  
**NIM:** 2611500043  
**Program Studi:** Teknik Informatika  
**Mata Kuliah:** Pemrograman Web Dasar  
**Tahun Akademik:** 2026/2027 Gasal

## Deskripsi

Proyek Pertemuan 12 melanjutkan Pertemuan 11 dengan menambahkan operasi `CREATE`. Data formulir Kontak divalidasi di sisi peladen, disimpan ke tabel MySQL menggunakan MySQLi prepared statement, lalu ditampilkan kembali melalui operasi `READ`.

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
pertemuan-12/
├── index.php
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

## Cara Menjalankan

1. Jalankan Laragon dan klik **Start All**.
2. Pastikan Apache dan MySQL berjalan.
3. Pastikan database `db_pwd_2611500043` dan tabel `tbl_kontak_2611500043` tersedia di phpMyAdmin.
4. Buka aplikasi melalui alamat:

   `http://localhost/pwd/2611500043-PWD-TI1J-2627G/pertemuan-12/`

## Pengujian

| No. | Pengujian | Hasil |
|---:|---|---|
| 1 | Kirim formulir dengan data valid | Berhasil |
| 2 | Data baru tampil pada daftar kontak | Berhasil |
| 3 | Kirim data tidak valid; isian lama dipertahankan | Berhasil |
| 4 | Muat ulang halaman setelah menyimpan; data tidak ganda | Berhasil |
| 5 | Kirim formulir saat penyimpanan gagal | Berhasil |

## Catatan

Pengujian di atas dijalankan dengan PHP dan MariaDB di lingkungan uji, belum di Laragon/MySQL 8.0.

Nama database dan tabel pada berkas PHP harus sama dengan nama database dan tabel yang tersedia di phpMyAdmin.
