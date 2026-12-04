# TB. Karya Mandiri — Aplikasi Kasir & Stok Toko Bangunan (Laravel + Blade + PostgreSQL)

Aplikasi kasir POS toko bangunan, manajemen stok material otomatis (kartu stok), data pelanggan (tukang/kontraktor) & supplier, barang masuk, serta laporan laba khusus Owner menggunakan **Laravel 12**, **Blade**, dan **PostgreSQL**.

## Fitur Utama

- **Autentikasi & Hak Akses Berbasis Role**:
  - **Owner**: Akses penuh ke harga beli (modal), margin/unit, nilai aset gudang, laporan laba, master barang/kategori/supplier, dan manajemen akun.
  - **Admin Kasir**: Akses ke Ringkasan, Kasir POS, Riwayat Penjualan, Barang Masuk, Stok (tanpa harga beli/modal), dan Pelanggan.
- **10 Tabel Relasional PostgreSQL**:
  `users`, `kategori`, `barang`, `pelanggan`, `supplier`, `penjualan`, `detail_penjualan`, `pembelian`, `detail_pembelian`, `kartu_stok`.
- **Transaksi Atomik & Audit Trail**:
  Penjualan dan barang masuk berjalan dalam `DB::transaction()` dengan `lockForUpdate()`, memvalidasi stok, menghitung harga di server, dan mencatat mutasi otomatis ke `kartu_stok`.

## Cara Menjalankan (Lokal dengan PostgreSQL)

1. Pastikan PostgreSQL berjalan dan buat database `app_kasir`:
   ```sql
   CREATE DATABASE app_kasir;
   ```
2. Sesuaikan konfigurasi database di `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=app_kasir
   DB_USERNAME=postgres
   DB_PASSWORD=your_password
   ```
3. Jalankan migrasi & seeder data awal:
   ```bash
   php artisan migrate --seed
   ```
4. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

## Akun Demo (Seeder)

- **Owner**: `owner` / `owner123`
- **Admin Kasir**: `kasir` / `kasir123`

## Pengujian

```bash
php artisan test
```
