# EasyCaffe REST API (untuk Flutter Mobile)

Base URL lokal: `http://127.0.0.1:8000/api`
(Emulator Android mengakses komputer host lewat `http://10.0.2.2:8000/api`.)

Aplikasi mobile khusus **customer**. Akun owner/kasir/dapur ditolak saat login (403) dan memakai versi Web.

## Format respons

```json
{ "success": true,  "message": "Pesanan berhasil dibuat.", "data": { } }
{ "success": false, "message": "Data tidak valid.", "errors": { "email": ["..."] } }
```

| Status | Arti |
|---|---|
| 200 / 201 | Sukses / berhasil dibuat |
| 401 | Belum login atau token tidak valid |
| 403 | Role/akun tidak berhak (mis. akun dinonaktifkan) |
| 404 | Data tidak ditemukan (termasuk data milik user lain) |
| 422 | Validasi gagal — lihat `errors` (juga dipakai untuk pelanggaran aturan bisnis, mis. promo kadaluarsa) |
| 429 | Terlalu banyak permintaan |

Kirim header `Accept: application/json`. Endpoint terproteksi memakai `Authorization: Bearer <token>`.

## Endpoint

| Method | Path | Auth | Keterangan |
|---|---|---|---|
| POST | `/auth/register` | – | `name, email, phone?, password, password_confirmation, device_name?` → `{user, token}` |
| POST | `/auth/login` | – | `email, password, device_name?` → `{user, token}` |
| POST | `/auth/logout` | ✔ | Mencabut token yang sedang dipakai |
| GET | `/cafes?q=` | – | Daftar cafe (+ `rating`, `reviews_count`) |
| GET | `/cafes/{id}` | – | Detail cafe + `categories` |
| GET | `/cafes/{id}/menus?category=slug&q=` | – | Menu cafe |
| GET | `/menus/{id}` | – | Detail menu |
| GET | `/cafes/{id}/promos` | – | Promo yang sedang berlaku di cafe itu |
| GET | `/cafes/{id}/reviews` | – | `average_rating, reviews_count, reviews[]` |
| POST | `/cafes/{id}/reviews` | ✔ | `rating (1-5), comment?` (satu review per cafe, submit ulang = update) |
| POST | `/promos/validate` | ✔ | `cafe_id, code, subtotal` → `discount_amount, total_after_discount` |
| GET | `/orders?status=` | ✔ | Pesanan milik saya |
| POST | `/orders` | ✔ | Buat pesanan (lihat contoh) |
| GET | `/orders/{id}` | ✔ | Detail pesanan + item + pembayaran |
| POST | `/orders/{id}/cancel` | ✔ | Batalkan (hanya `pending` & belum terverifikasi) |
| POST | `/payments` | ✔ | `multipart/form-data`: `order_id`, `proof` (JPG/PNG ≤ 2 MB) |
| GET | `/reservations` | ✔ | Reservasi saya (`can_cancel` menandai boleh dibatalkan) |
| POST | `/reservations` | ✔ | `cafe_id, number_of_people, reservation_date (Y-m-d), reservation_time (H:i), notes?` |
| GET | `/reservations/{id}` | ✔ | Detail reservasi |
| POST | `/reservations/{id}/cancel` | ✔ | Batalkan (minimal 2 jam sebelum jadwal) |
| GET | `/profile` | ✔ | Profil saya |
| PUT | `/profile` | ✔ | `name, phone?, current_password?, password?, password_confirmation?` |

## Contoh

Buat pesanan (keranjang disimpan di aplikasi, dikirim sekaligus saat checkout):

```http
POST /api/orders
Authorization: Bearer 1|abc...
Content-Type: application/json

{
  "cafe_id": 1,
  "items": [ { "menu_item_id": 2, "quantity": 2 }, { "menu_item_id": 5, "quantity": 1 } ],
  "payment_method": "transfer",
  "promo_code": "DISKON10",
  "notes": "kurangi gula"
}
```

Setelah `payment_method = transfer`, unggah bukti lewat `POST /payments`. Status pembayaran:
`pending` → (kasir) `verified` / `rejected`; jika `rejected`, upload ulang diperbolehkan.

Status pesanan: `pending → confirmed → processing → ready → completed` (atau `cancelled`).
Arti tiap status: `pending` pesanan masuk; `confirmed` diterima kasir & diteruskan ke dapur; `processing` dimasak dapur;
`ready` siap diambil; `completed` sudah diserahkan ke customer.

`GET /orders/{id}` dan `POST /orders/{id}/cancel` menyertakan `history`: daftar perubahan status
`[{ "status", "note", "by" (role pelaku), "at" (ISO 8601) }]` untuk menampilkan timeline di aplikasi.

## Catatan untuk Flutter

- Simpan `token` di penyimpanan aman (mis. `flutter_secure_storage`), kirim di header `Authorization`.
- Semua angka uang bertipe number (`double`). Waktu `created_at` berformat ISO 8601.
- Gambar (`image_url`, `proof_url`) berupa URL absolut; pastikan `APP_URL` di `.env` server sesuai alamat yang dipakai aplikasi.
- Aturan bisnis (promo, reservasi, status) ditentukan server; tampilkan `message`/`errors` dari respons ke pengguna.
