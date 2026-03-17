# Sistem Pengajuan Perizinan Cuti Pegawai

Sistem informasi pengajuan cuti pegawai berbasis web dengan alur persetujuan berjenjang.
Dibangun menggunakan **PHP Native**, **MySQL**, **Bootstrap 5**, dan **SweetAlert2**.

---

## Fitur Utama

**Karyawan**
- Pengajuan cuti dengan upload berkas pendukung
- Riwayat pengajuan & status real-time
- Edit data diri dan profil

**Admin**
- Manajemen data master (divisi, jenis cuti, karyawan, pengguna)
- Validasi pengajuan cuti tahap pertama

**Pimpinan**
- Persetujuan / penolakan pengajuan cuti
- Laporan rekap cuti seluruh pegawai
- Filter berdasarkan tanggal, pegawai, dan status

**Alur Persetujuan**
```
Karyawan Mengajukan → Admin Memvalidasi → Pimpinan Menyetujui / Menolak
```

---

## Teknologi

| Layer    | Teknologi                            |
|----------|--------------------------------------|
| Backend  | PHP 8.x Native                       |
| Database | MySQL 8.x                            |
| Frontend | HTML5, CSS3, JavaScript, Bootstrap 5 |
| UI/Alert | SweetAlert2, NiceAdmin Template      |
| Server   | Apache (XAMPP / Laragon)             |

---

## Struktur Folder
```
cuti/
├── index.php                   # Entry point & router utama
├── .htaccess                   # URL rewrite & security header
├── config/
│   └── config.php              # Koneksi database & base_url
├── functions/
│   ├── lib_function.php        # Helper & query functions
│   └── menu_function.php       # Router per role
├── menu/
│   ├── login.php               # Halaman login
│   ├── admin/
│   │   ├── index.php           # Layout wrapper admin
│   │   ├── menu.php            # Sidebar admin
│   │   ├── utama.php           # Dashboard admin
│   │   ├── devisi.php
│   │   ├── devisi_detail.php
│   │   ├── jenis_cuti.php
│   │   ├── jenis_cuti_detail.php
│   │   ├── karyawan.php
│   │   ├── karyawan_detail.php
│   │   ├── pengajuan_cuti.php
│   │   ├── pengajuan_cuti_detail.php
│   │   └── profil.php
│   ├── karyawan/
│   │   ├── index.php
│   │   ├── menu.php
│   │   ├── utama.php
│   │   ├── data_diri.php
│   │   ├── pengajuan_cuti.php
│   │   ├── get_keterangan_jenis_cuti.php
│   │   └── profil.php
│   └── pemimpin/
│       ├── index.php
│       ├── menu.php
│       ├── utama.php
│       ├── devisi.php
│       ├── jenis_cuti.php
│       ├── karyawan.php
│       ├── karyawan_detail.php
│       ├── pengguna.php
│       ├── pengajuan_cuti.php
│       ├── pengajuan_cuti_detail.php
│       ├── laporan.php
│       ├── laporan_cetak.php
│       ├── laporan_cuti_karyawan.php
│       ├── laporan_cuti_karyawan_cetak.php
│       └── profil.php
├── proses/
│   ├── login.php
│   ├── logout.php
│   ├── update_profile.php
│   ├── admin/
│   │   ├── devisi_tambah.php
│   │   ├── devisi_edit.php
│   │   ├── devisi_hapus.php
│   │   ├── jenis_cuti_tambah.php
│   │   ├── jenis_cuti_edit.php
│   │   ├── jenis_cuti_hapus.php
│   │   ├── karyawan_tambah.php
│   │   ├── karyawan_edit.php
│   │   ├── karyawan_hapus.php
│   │   └── pengajuan_cuti_validasi.php
│   ├── karyawan/
│   │   ├── pengajuan_tambah.php
│   │   ├── pengajuan_hapus.php
│   │   └── update_profile.php
│   └── pemimpin/
│       ├── pengguna_tambah.php
│       ├── pengguna_hapus.php
│       ├── pengajuan_cuti_validasi.php
│       └── pengajuan_cuti_hapus.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   ├── img/
│   ├── foto_karyawan/
│   └── foto_bukti/
└── database/
    └── db_cuti.sql
```

---

## Instalasi

**Prasyarat**
- PHP >= 8.0
- MySQL >= 8.0
- Apache dengan `mod_rewrite` aktif (XAMPP / Laragon)

**Langkah**

1. Clone repository
```bash
   git clone https://github.com/username/cuti-pegawai.git
```

2. Import database
```bash
   mysql -u root -p < database/db_cuti.sql
```
   Atau import via phpMyAdmin.

3. Konfigurasi koneksi di `config/config.php`
```php
   $host = 'localhost';
   $user = 'root';
   $pass = '';
   $db   = 'db_cuti';
```

4. Pastikan folder upload writable
```bash
   chmod 775 assets/foto_karyawan assets/foto_bukti
```

5. Akses di browser
```
   http://localhost/cuti
```

---

## Akun Default

| Role     | Username | Password     |
|----------|----------|--------------|
| Admin    | admin    | admin        |
| Pemimpin | pemimpin | pemimpin     |

> Segera ganti password default setelah instalasi pertama.

---

## Keamanan

- Prepared Statement di seluruh query (mencegah SQL Injection)
- `password_hash()` & `password_verify()` untuk autentikasi
- Validasi & sanitasi input di sisi server
- Proteksi direktori sensitif via `.htaccess`
- Session-based authentication dengan pengecekan level akses
- Whitelist ekstensi file upload

---

## Changelog

**v1.1.0**
- Refactor seluruh query ke Prepared Statement
- Ganti `alert()` dengan SweetAlert2 Toast
- Implementasi `password_hash()` untuk keamanan password
- Perbaikan upload foto: validasi ekstensi & path handling
- Tambah security header di `.htaccess`
- Fix kompatibilitas MySQL strict mode

**v1.0.0**
- Rilis awal sistem pengajuan cuti

---

## Developer

**Khoirul Anam**
Dinas Kesehatan Kabupaten Kudus — 2023

---

## Lisensi

Private — Hak cipta dilindungi. Dilarang mendistribusikan tanpa izin.