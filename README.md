# BeautyStock

Sistem Informasi Manajemen Stok Skincare dan Makeup berbasis web.

| | |
|---|---|
| Nama | Cindy Aulia Rakhma |
| NPM | 2410010108 |
| Kelas | TI 5D Reguler Banjarbaru |

## Fitur

| Fitur | Admin | Kasir |
|---|:---:|:---:|
| Dashboard | Statistik toko dan grafik | Ringkasan penjualan sendiri |
| Produk | Tambah, edit, hapus | Lihat |
| Kategori dan supplier | Ya | - |
| Stok masuk, keluar, dan penyesuaian | Ya | - |
| Peringatan stok menipis dan expired | Ya | - |
| Transaksi, checkout, dan cetak struk | Ya | Ya |
| Riwayat transaksi | Semua | Milik sendiri |
| Laporan dan export PDF | Ya | - |
| Manajemen user | Ya | - |

## Teknologi

- Laravel 13, PHP 8.4 atau lebih baru
- MySQL
- AdminLTE 3, Bootstrap 4, jQuery, Font Awesome
- Chart.js untuk grafik, FPDF untuk laporan PDF

## Cara Menjalankan

1. Clone repository dan pasang dependensi.

   ```bash
   git clone https://github.com/cndy56/laravel5d.git
   cd laravel5d
   git switch tugas5-stok-transaksi-laporan
   composer install
   ```

2. Salin `.env.example` menjadi `.env`, lalu atur database.

   ```env
   APP_NAME=BeautyStock
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_laravel5d
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Siapkan aplikasi dan data contoh.

   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan db:seed --class=BeautyStockSeeder
   php artisan storage:link
   php artisan serve
   ```

4. Buka http://127.0.0.1:8000/login

## Akun Contoh

| Role | Email | Password |
|---|---|---|
| Admin | admin@beautystock.test | beautystock123 |
| Kasir | kasir@beautystock.test | beautystock123 |

Akun ini hanya untuk demo. Ganti passwordnya kalau aplikasi dipakai sungguhan.

## Relasi Database

```mermaid
erDiagram
    categories ||--o{ products : memiliki
    suppliers ||--o{ products : memasok
    products ||--o{ stock_movements : dicatat
    users ||--o{ stock_movements : mengubah
    users ||--o{ transactions : melayani
    transactions ||--|{ transaction_details : berisi
    products ||--o{ transaction_details : terjual
```

## Laporan Otomatis

Laporan penjualan harian disimpan sebagai PDF di `storage/app/private/laporan` setiap pukul 21.00 WITA selama scheduler menyala.

```bash
php artisan schedule:work            # menyalakan scheduler
php artisan laporan:simpan-harian    # menyimpan laporan sekarang juga
```

## Pengujian

```bash
php artisan test
```

Pengujian memakai SQLite di memori, jadi data MySQL tidak berubah.
