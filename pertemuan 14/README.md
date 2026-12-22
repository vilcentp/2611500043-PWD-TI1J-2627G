# P14 — Edit dan Simpan Perubahan Data

## Identitas

- Nama: Vilcent
- NIM: 2611500043
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2026/2027 Gasal

## Deskripsi

Proyek ini melanjutkan pekerjaan dari Pertemuan 13. Pada Pertemuan 14, data kontak dapat diedit. Data yang dikirim dari formulir diperiksa terlebih dahulu, kemudian perubahan disimpan ke database menggunakan perintah `UPDATE`.

## Teknologi

- PHP dan MySQLi
- MySQL
- HTML, CSS, dan JavaScript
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

## Cara Menjalankan

1. Buka Laragon, lalu klik **Start All**.
2. Pastikan Apache dan MySQL berjalan.
3. Pastikan database `db_pwd_2611500043` dan tabel `tbl_kontak_2611500043` tersedia di phpMyAdmin.
4. Buka alamat berikut di browser:

   `http://localhost/pwd/2611500043-PWD-TI1J-2627G/pertemuan-14/`

## Pengujian

| No. | Pengujian | Hasil |
|---:|---|---|
| 1 | Mengedit data dengan isian valid dan memeriksa perubahan pada daftar | Belum diuji |
| 2 | Menyimpan data tanpa mengubah isinya | Belum diuji |
| 3 | Mengirim isian tidak valid saat JavaScript dimatikan | Belum diuji |
| 4 | Menguji ID kosong, `0`, berisi huruf, atau tidak ditemukan | Belum diuji |
| 5 | Memuat ulang halaman setelah data disimpan | Belum diuji |
| 6 | Memeriksa proses tambah data dan pengisian formulir edit | Belum diuji |

Catatan hasil pengujian diperbarui setelah setiap pengujian benar-benar dilakukan.