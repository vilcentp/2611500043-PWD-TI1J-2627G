# P15 — Menghapus Data dan Menyelesaikan CRUD

## Identitas Mahasiswa

- Nama: Vilcent
- NIM: 2611500043
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2026/2027 Gasal

## Gambaran Proyek

Proyek P15 meneruskan aplikasi dari Pertemuan 14. Di pertemuan ini ditambahkan fitur untuk menghapus data kontak. Fitur tambah, tampil, dan edit tetap tersedia sehingga proses CRUD dapat digunakan dalam satu aplikasi.

## Tools dan Bahasa

- PHP
- MySQL dan MySQLi
- HTML, CSS, JavaScript
- Laragon
- phpMyAdmin

## Susunan Berkas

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

## Database yang Digunakan

- Database: `db_pwd_2611500043`
- Tabel: `tbl_kontak_2611500043`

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

Isi bagian konfigurasi database di `koneksi.php`:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "db_pwd_2611500043";
```

## Proses CRUD

### Create — Menambah data

```sql
INSERT INTO tbl_kontak_2611500043
(nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
VALUES (?, ?, ?, ?, ?, ?, ?, ?);
```

### Read — Menampilkan data

```sql
SELECT * FROM tbl_kontak_2611500043;
```

### Update — Mengubah data

Data yang dipilih dicari berdasarkan ID:

```sql
SELECT * FROM tbl_kontak_2611500043 WHERE id = ?;
```

Jika ID dan isian formulir valid, data diperbarui dengan prepared statement:

```sql
UPDATE tbl_kontak_2611500043
SET nama = ?, email = ?, semester = ?, tanggal = ?,
    jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
WHERE id = ?;
```

### Delete — Menghapus data

Penghapusan dilakukan dari tombol **Delete** pada daftar kontak. Setelah konfirmasi, ID dikirim melalui `POST` ke `hapus.php`, diperiksa di server, lalu digunakan pada prepared statement:

```sql
DELETE FROM tbl_kontak_2611500043 WHERE id = ?;
```

Jika proses selesai, aplikasi kembali ke daftar kontak dan menampilkan pesan hasilnya. Akses langsung ke `hapus.php` melalui `GET` ditolak.

## Menjalankan Aplikasi

1. Buka Laragon dan tekan **Start All**.
2. Pastikan Apache serta MySQL sudah berjalan.
3. Cek bahwa database `db_pwd_2611500043` dan tabel `tbl_kontak_2611500043` tersedia di phpMyAdmin.
4. Buka aplikasi di browser:

   `http://localhost/pwd/2611500043-PWD-TI1J-2627G/pertemuan-15/`

## Catatan Pengujian

| No. | Skenario | Hasil |
|---:|---|---|
| 1 | Pilih **Delete**, lalu batalkan konfirmasi | Belum diuji |
| 2 | Pilih **Delete**, lalu setujui konfirmasi | Belum diuji |
| 3 | Muat ulang halaman setelah penghapusan | Belum diuji |
| 4 | Buka `hapus.php` langsung melalui browser dengan metode GET | Belum diuji |
| 5 | Uji ID kosong, `0`, teks, dan ID yang tidak ditemukan | Belum diuji |
| 6 | Coba alur tambah, tampil, edit, lalu hapus data | Belum diuji |

Hasil pada kolom pengujian diisi setelah skenario benar-benar dicoba.