# Portal Pendaftaran Peserta Acara

Project PHP Native + MySQL berdasarkan PDF "Versi 3 — Pendaftaran Peserta Acara".

## Alur aplikasi

### Peserta
1. Buka `index.php` untuk melihat daftar acara, tanggal, lokasi, kuota, dan jumlah peserta aktif.
2. Pilih **Buat akun** untuk membuat akun peserta.
3. Login menggunakan email dan password.
4. Klik **Daftar acara** pada setiap acara yang masih memiliki kuota. Satu akun dapat mendaftar ke beberapa acara.
5. Pendaftaran otomatis memakai nama dan email dari akun.
6. Buka **Pendaftaran saya** untuk melihat status dan membatalkan pendaftaran. Setelah dibatalkan, peserta dapat mendaftar kembali selama kuota masih tersedia.

Email tetap unik untuk setiap acara. Jika kuota penuh, pendaftaran ditolak dan aplikasi menampilkan pemberitahuan di atas daftar acara.

### Panitia
1. Login menggunakan akun panitia bawaan.
2. Tambah/edit acara: nama acara, tanggal, lokasi, dan kuota.
3. Buka daftar peserta pada suatu acara.
4. Tambah/edit data peserta atau ubah status `terdaftar` / `batal`.
5. Hapus peserta.
6. Hapus acara hanya jika acara belum memiliki peserta. Jika masih ada peserta, sistem menolak penghapusan.

## Instalasi XAMPP
1. Extract folder `pendaftaran_peserta_acara_final` ke `C:\\xampp\\htdocs\\`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Import file `database.sql`.
5. Buka `http://localhost/pendaftaran_peserta_acara_final/`.

### Memperbarui database yang sudah digunakan

Jika database lama masih membatasi satu acara per akun, hapus indeks unik `id_user` dan ganti dengan indeks biasa. Jalankan sekali di phpMyAdmin pada database `pendaftaran_peserta_acara`:

```sql
ALTER TABLE peserta
  DROP INDEX id_user,
  ADD INDEX idx_peserta_id_user (id_user);
```

Database baru yang dibuat dari `database.sql` tidak memerlukan langkah ini.

Koneksi database default berada di `config/database.php`:
- Host: `127.0.0.1`
- Database: `pendaftaran_peserta_acara`
- Username: `root`
- Password: kosong

## Akun panitia awal
- Email: `panitia@acara.test`
- Password: `Panitia123!`

Akun peserta dibuat sendiri melalui halaman **Buat akun**.

## Struktur project

```text
pendaftaran_peserta_acara_final/
├── assets/
│   ├── css/
│   │   ├── base.css
│   │   ├── public.css
│   │   ├── auth.css
│   │   ├── dashboard.css
│   │   ├── form.css
│   │   ├── participants.css
│   │   └── history.css
│   └── js/
│       ├── public.js
│       ├── auth.js
│       ├── dashboard.js
│       ├── form.js
│       ├── participants.js
│       └── history.js
├── config/
│   └── database.php
├── includes/
│   ├── bootstrap.php
│   ├── admin-nav.php
│   └── public-nav.php
├── index.php
├── register.php
├── login.php
├── logout.php
├── dashboard.php
├── acara-form.php
├── acara-proses.php
├── peserta.php
├── peserta-form.php
├── peserta-proses.php
├── daftar-proses.php
├── riwayat.php
├── status-proses.php
├── hapus.php
└── database.sql
```

## Pemetaan terhadap PDF
- Tabel `acara` dan `peserta` dipertahankan dengan field inti sesuai spesifikasi.
- Relasi `acara` ke `peserta` adalah one-to-many.
- `status` menggunakan ENUM `terdaftar` dan `batal`.
- Kuota default 10.
- Email unik per acara.
- Query rekap acara menggunakan `LEFT JOIN`, `COUNT`, dan `GROUP BY`.
- Penghapusan acara dicegah jika masih memiliki peserta.
- `users` dan `id_user` adalah tambahan untuk mendukung permintaan akun peserta dan pendaftaran mandiri. Bagian akun tidak tercantum di PDF.
