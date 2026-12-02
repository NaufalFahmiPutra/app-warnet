# WARNET.OS — Sistem Manajemen Warnet

Aplikasi web manajemen warnet berbasis **Laravel 12** (Blade + Tailwind CSS v4 + PostgreSQL) untuk mengelola sesi sewa PC, saldo member, data master, dan laporan pendapatan.

## Fitur Utama

- **Autentikasi & Otorisasi (2 Role):** Login/logout dengan middleware `auth` dan `CheckAdminRole` (`admin` -> akses penuh, `operator` -> kena `403 Forbidden` pada route khusus admin).
- **Data Master (CRUD + Form Request + Pagination):**
  - Jenis PC (`computer_types`) — khusus Admin
  - Komputer (`computers`) — khusus Admin; status PC `dipakai` terkunci
  - Member (`members`) — lihat/tambah/edit oleh semua petugas, hapus khusus Admin
  - Operator / Petugas (`users`) — khusus Admin; akun aktif tidak dapat dihapus atau diubah perannya sendiri
- **Transaksi Sewa PC (`rental_sessions`):** Pemilihan unit `tersedia`, paket durasi prabayar, pengecekan & pemotongan saldo member otomatis, perubahan status PC `tersedia` <-> `dipakai`, dibungkus `DB::transaction()` + `lockForUpdate()`.
- **Transaksi Top-Up (`topups`):** Tambah saldo member (minimal Rp 1.000) dan catat riwayat transaksi dalam `DB::transaction()`.
- **Dashboard & Laporan Pendapatan:** Ringkasan status PC, sesi aktif, pendapatan hari ini, serta laporan rentang tanggal (khusus Admin) dengan eager loading (`with()`) untuk mencegah N+1 query.

## Persyaratan

- PHP >= 8.2 (ekstensi `pdo_pgsql` & `pgsql` aktif)
- Composer
- PostgreSQL
- Node.js & npm

## Cara Menjalankan

1. **Install dependensi:**
   ```bash
   composer install
   npm install
   ```
2. **Konfigurasi environment:**
   Salin `.env.example` menjadi `.env`, generate key, lalu sesuaikan koneksi PostgreSQL (`DB_CONNECTION=pgsql`, `DB_HOST=127.0.0.1`, `DB_PORT=5432`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`):
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. **Migrasi & Seeder:**
   ```bash
   php artisan migrate:fresh --seed
   ```
4. **Build aset & jalankan server:**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

## Akun Demo (Hasil Seeder)

| Role | Email | Password |
|---|---|---|
| Admin | `admin@gmail.com` | `password` |
| Operator | `operator@gmail.com` | `password` |
