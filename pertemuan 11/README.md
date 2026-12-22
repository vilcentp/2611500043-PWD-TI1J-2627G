# P11 — Integrasi PHP dan MySQL

**Nama:** Vilcent  
**NIM:** 2611500043  
**Program Studi:** Teknik Informatika  
**Mata Kuliah:** Pemrograman Web Dasar  
**Tahun Akademik:** 2026/2027 Gasal

## Deskripsi

Proyek Pertemuan 11 menghubungkan aplikasi PHP dengan MySQL menggunakan MySQLi. Aplikasi mengambil data kontak dari tabel MySQL menggunakan kueri `SELECT`, lalu menampilkannya di halaman web.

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
pertemuan 11/
├── index.php
├── koneksi.php
├── fungsi.php
├── script.js
├── style.css
├── README.md
└── img/
    └── foto-profil.jpg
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

## Cara Menjalankan

1. Jalankan Laragon dan klik **Start All**.
2. Pastikan Apache dan MySQL berjalan.
3. Pastikan database `db_pwd_2611500043` dan tabel `tbl_kontak_2611500043` tersedia di phpMyAdmin.
4. Buka aplikasi melalui alamat:

   `http://localhost/pwd/2611500043-PWD-TI1J-2627G/pertemuan%2011/`

## Pengujian

| No. | Pengujian | Hasil |
|---:|---|---|
| 1 | Database dan tabel diperiksa di phpMyAdmin | Berhasil; tabel terlihat dan berisi 2 data |
| 2 | Koneksi PHP ke MySQL diperiksa dari halaman aplikasi | Belum diuji ulang setelah perubahan |
| 3 | Data kontak ditampilkan oleh kueri `SELECT` pada aplikasi | Belum diuji ulang setelah perubahan |
| 4 | Halaman menampilkan pesan saat belum ada data kontak | Belum diuji |

## Catatan

Nama database dan tabel pada berkas PHP harus sama dengan nama database dan tabel yang tersedia di phpMyAdmin.
```

Disusun mengikuti materi integrasi MySQLi dan operasi READ pada Modul P11. :codex-file-citation{path="C:\Users\ASUS\Downloads\Modul P11 - PWD OBE 2026.2027.Gasal - v2.0 by Yohanes Setiawan Japriadi.pdf" purpose="source"}