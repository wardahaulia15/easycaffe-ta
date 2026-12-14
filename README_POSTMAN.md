# Postman untuk EasyCaffe API

1. Import `EasyCaffe.postman_collection.json` dan `EasyCaffe.postman_environment.json`, lalu pilih environment **EasyCaffe API Env**.
2. Jalankan server: `php artisan serve` (default `http://127.0.0.1:8000`, ubah `base_url` jika berbeda).
3. Jalankan **Auth → Login (customer)**. Token tersimpan otomatis dan dipakai semua request lain.
4. Jalankan **Order → Buat pesanan**; `order_id` tersimpan otomatis untuk request detail/batal/upload bukti.
5. Untuk **Upload bukti transfer**, pilih file JPG/PNG pada field `proof`.

Dokumentasi lengkap endpoint: `docs/API.md`.
