# EasyCaffe — Backend & Web (Laravel)

Bagian **backend + web** dari sistem manajemen cafe EasyCaffe.

- **Web**: Laravel Blade (server-rendered HTML) — tidak bergantung pada Flutter sama sekali.
- **REST API**: dikonsumsi oleh aplikasi mobile terpisah, `easycaffe-mobile` (Flutter).
- **Database**: MySQL, dipakai bersama oleh Web dan Mobile.
- **4 role**: `customer`, `kasir`, `admin`, `owner`.

> Dokumen ini akan diperbarui bertahap seiring progres implementasi (lihat riwayat percakapan proyek untuk daftar fase).

## Menjalankan secara lokal

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link   # agar bukti pembayaran/gambar upload bisa diakses browser
php artisan serve
```

Buka: http://127.0.0.1:8000

## Struktur folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Web/     → controller untuk halaman Blade (per role)
│   │   └── Api/      → controller REST API untuk Flutter Mobile
│   ├── Middleware/
│   └── Requests/
├── Models/
└── Services/         → business logic (dipakai bersama Web & API)

routes/
├── web.php   → halaman Blade
└── api.php   → REST API

resources/views/
├── layouts/
├── auth/
├── customer/
├── kasir/
├── admin/
└── owner/
```

## Catatan

Fitur eksekusi executable dari request (`/api/run-dart`, `DartExecController`) dan penyajian Flutter Web (`public/flutter`) sudah **dihapus permanen** — bukan bagian dari arsitektur ini. Web hanya disajikan lewat Laravel Blade.

## Model multi-tenant

Tidak ada role admin platform. Empat role:

- **Owner**: mendaftar sendiri lewat `/register-owner`, lalu membuat cafe miliknya (satu owner boleh punya banyak cafe).
  Owner mengelola cafe, kategori, menu, promo, staf (kasir & dapur), reservasi, dan memantau pesanan/transaksi **hanya untuk cafe miliknya**.
- **Kasir / Dapur**: dibuat oleh owner dan ditugaskan ke satu cafe (`users.cafe_id`); hanya melihat data cafe itu.
- **Customer**: mendaftar sendiri lewat `/register`, bisa memesan di cafe mana pun.

Kategori dan promo bersifat **per-cafe** (`categories.cafe_id`, `promos.cafe_id`); kode promo boleh sama antar cafe.

Isolasi data dijamin di backend: query memakai `scopeAccessibleBy($user)`, controller owner memanggil `authorizeCafe()`,
dan service memeriksa `$user->canAccessCafe($cafeId)` (bukan sekadar menyembunyikan tombol).

## Alur pesanan (customer → kasir → dapur → kasir)

1. **Customer** membuat pesanan (`pending`) → muncul di **Papan Pesanan kasir** (kolom "Pesanan Masuk").
2. **Kasir** memverifikasi pembayaran (tunai: "Tunai Diterima"; transfer: cek bukti), lalu klik **Terima & Teruskan ke Dapur** (`confirmed`) — atau **Tolak** (`cancelled`).
3. **Dapur** melihat antrian, klik **Terima & Mulai Masak** (`processing`), lalu **Konfirmasi Siap** (`ready`).
4. **Kasir** melihat status di papan (dan timeline di detail pesanan), lalu **Selesaikan** (`completed`) saat menyerahkan ke customer.

Setiap perubahan dicatat (siapa, status apa, jam berapa) di `order_status_histories` dan tampil sebagai timeline
di halaman kasir, owner, customer, dan di API. Papan kasir & dapur punya tombol **Auto-refresh** (30 detik, default mati).

Pembagian tugas status pesanan: kasir (pending → confirmed setelah bayar terverifikasi, ready → completed, cancel),
dapur (confirmed → processing → ready), owner (semua transisi, di cafe miliknya).

## Akun testing (hasil `php artisan migrate:fresh --seed`) — semua password: `password`

| Role | Email | Cafe |
|---|---|---|
| Owner 1 | owner@easycaffe.test | Toko Aku Kopi |
| Owner 2 | owner2@easycaffe.test | Kopi Kenangan, Kopi Harum Manis |
| Kasir 1 | kasir@easycaffe.test | Toko Aku Kopi |
| Dapur 1 | dapur@easycaffe.test | Toko Aku Kopi |
| Kasir 2 | kasir2@easycaffe.test | Kopi Kenangan |
| Dapur 2 | dapur2@easycaffe.test | Kopi Kenangan |
| Customer | customer@easycaffe.test | - |
| Customer 2 | customer2@easycaffe.test | - |

Promo testing: Toko Aku Kopi → `DISKON10` (10%, min Rp 30.000), `HEMAT5K` (Rp 5.000), `EXPIRED2025` (kadaluarsa), `NONAKTIF` (dimatikan);
Kopi Kenangan → `KENANGAN15` (15%, tidak berlaku di cafe lain).

## Laporan Owner (`/owner/reports`)

Filter: Hari ini, Minggu ini (Senin–hari ini), Bulan ini, atau Custom tanggal; bisa dibatasi ke satu cafe.

- **Transaksi / pendapatan**: pembayaran berstatus `verified`, dihitung menurut tanggal verifikasi.
- **Pesanan**: order yang dibuat pada periode (semua status).
- **Reservasi**: menurut tanggal reservasi, sampai hari ini.
- **Menu terlaris**: dari order yang tidak dibatalkan.

Zona waktu aplikasi diatur lewat `APP_TIMEZONE` di `.env` (default `Asia/Jakarta`) supaya "hari ini" mengikuti waktu lokal.

## REST API (Flutter Mobile)

Dokumentasi endpoint: [`docs/API.md`](docs/API.md). Koleksi Postman: `EasyCaffe.postman_collection.json` (petunjuk di `README_POSTMAN.md`).
Autentikasi memakai Laravel Sanctum (Bearer token); aplikasi mobile khusus customer. Pastikan `APP_URL` di `.env` sesuai alamat server
agar `image_url` dan `proof_url` pada respons dapat dibuka aplikasi.
