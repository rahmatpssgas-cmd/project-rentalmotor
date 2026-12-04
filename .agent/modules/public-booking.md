# Modul: Pemesanan & Invoice Publik

## Tujuan
Memungkinkan pelanggan memesan motor, mengunggah dokumen verifikasi, mendapatkan kode booking/invoice, dan mengecek status pesanan.

## Status
✅ Implemented (M1)

## Route

| Method | URI | Name | Controller | Keterangan |
|---|---|---|---|---|
| GET | `/sewa/{motor}` | `bookings.create` | `BookingController@create` | Form booking |
| POST | `/sewa/{motor}` | `bookings.store` | `BookingController@store` | Simpan booking |
| GET | `/booking/{booking:kode_booking}` | `bookings.show` | `BookingController@show` | Invoice/tiket |
| GET | `/cek-pesanan` | `bookings.check` | `BookingController@check` | Cari kode booking |

## File Penting
- `app/Http/Controllers/BookingController.php`
- `app/Http/Requests/StoreBookingRequest.php`
- `app/Models/Booking.php`
- `app/Models/Motor.php`
- `config/rental.php`
- `resources/views/bookings/create.blade.php`
- `resources/views/bookings/show.blade.php`
- `resources/views/bookings/check.blade.php`
- `resources/js/app.js` (kalkulator)
- `tests/Feature/PublicRentalTest.php`

## Aturan Bisnis
- Booking hanya bisa dibuat untuk motor berstatus `tersedia`.
- Durasi inklusif: `(tanggal_selesai - tanggal_mulai) + 1`.
- Biaya antar: `config('rental.biaya_antar')` jika opsi antar dicentang.
- Total: `(harga_per_hari * durasi_hari) + biaya_antar`.
- Server menghitung ulang total/durasi; nilai client hanya UI.
- Nomor WA dinormalisasi (`62...`/`8...` menjadi `08...`) sebelum validasi.
- Dokumen KTP/SIM wajib: image `jpg,jpeg,png,webp`, max 4MB.
- Booking dibuat status `pending`, `denda_keterlambatan=0`.
- Kode booking otomatis: `BK-YYYYMMDD-XXXXX`.
- Penyimpanan booking memakai transaksi + `lockForUpdate` pada motor untuk mencegah race condition.

## Cara Pakai

### Pelanggan
1. Dari katalog, klik **Sewa** pada motor tersedia.
2. Isi data penyewa, tanggal, opsi antar, metode pembayaran.
3. Upload foto KTP dan SIM.
4. Periksa ringkasan harga real-time, lalu klik **Kirim Pesanan**.
5. Simpan kode booking dari halaman invoice.
6. Untuk cek status, buka `/cek-pesanan` dan masukkan kode booking.

### Admin/Developer
- Ubah biaya antar di `config/rental.php` / `.env` (`RENTAL_BIAYA_ANTAR`).
- Ubah pesan WhatsApp di `BookingController::whatsappUrl()`.
- Jika menambah field booking: update migration, `$fillable`/casts model, Form Request, controller store, view create/show, dan tests.

## UML

### Sequence Diagram - Buat Booking

```mermaid
sequenceDiagram
    actor P as Pelanggan
    participant V as create.blade.php/JS
    participant R as POST /sewa/{motor}
    participant F as StoreBookingRequest
    participant C as BookingController
    participant DB as DB Transaction
    participant M as Motor
    participant B as Booking

    P->>V: Isi form + upload KTP/SIM
    V->>V: Hitung durasi & total (preview)
    P->>R: Submit
    R->>F: authorize + validate
    F-->>C: validated data
    C->>DB: begin + lock motor
    DB->>M: cek status tersedia
    alt Motor tidak tersedia
        DB-->>C: null/conflict
        C-->>P: redirect home + error
    else Motor tersedia
        C->>DB: store KTP/SIM
        C->>B: create(status=pending)
        DB-->>C: Booking
        C-->>P: redirect invoice + success
    end
```

### State Diagram - Invoice/Status yang Dilihat Pelanggan

```mermaid
stateDiagram-v2
    [*] --> pending
    pending --> disetujui: Admin approve
    pending --> ditolak: Admin reject
    disetujui --> berjalan: Admin start
    disetujui --> selesai: Admin complete
    berjalan --> selesai: Admin complete
```