# Modul: Manajemen Pesanan Admin

## Tujuan
Memproses pesanan masuk: verifikasi dokumen, persetujuan, penolakan, mulai sewa, penyelesaian sewa, dan pencatatan denda.

## Status
✅ Implemented (M1)

## Route

| Method | URI | Name | Controller | Keterangan |
|---|---|---|---|---|
| GET | `/admin/bookings` | `admin.bookings.index` | `Admin\BookingController@index` | Daftar/filter pesanan |
| PATCH | `/admin/bookings/{booking}/approve` | `admin.bookings.approve` | `Admin\BookingController@approve` | Setujui |
| PATCH | `/admin/bookings/{booking}/reject` | `admin.bookings.reject` | `Admin\BookingController@reject` | Tolak |
| PATCH | `/admin/bookings/{booking}/start` | `admin.bookings.start` | `Admin\BookingController@start` | Mulai sewa |
| PATCH | `/admin/bookings/{booking}/complete` | `admin.bookings.complete` | `Admin\BookingController@complete` | Selesai + denda |

## File Penting
- `app/Http/Controllers/Admin/BookingController.php`
- `app/Models/Booking.php`
- `app/Models/Motor.php`
- `resources/views/admin/bookings/index.blade.php`
- `resources/views/components/booking-status-badge.blade.php`
- `resources/js/app.js` (modal detail/complete)
- `tests/Feature/AdminPanelTest.php`

## Aturan Bisnis
- Daftar bisa difilter status dan pencarian kode/nama/no WA.
- **Approve:** hanya dari `pending`; motor target harus `tersedia`; booking jadi `disetujui`, motor jadi `disewa`.
- **Reject:** hanya dari `pending`; booking jadi `ditolak`.
- **Start:** hanya dari `disetujui`; booking jadi `berjalan`, motor tetap `disewa`.
- **Complete:** dari `disetujui` atau `berjalan`; booking jadi `selesai`, simpan `denda_keterlambatan`, motor jadi `tersedia`.
- Semua aksi status utama memakai transaksi + lock row untuk konsistensi.
- Pendapatan dihitung dari booking selesai termasuk denda.

## Cara Pakai

### Admin
1. Buka `/admin/bookings`.
2. Filter status atau cari kode booking/nama/no WA.
3. Klik ikon **Detail** untuk melihat data penyewa dan foto KTP/SIM.
4. Untuk pesanan pending: klik **Setujui** atau **Tolak**.
5. Untuk pesanan disetujui: bisa klik **Mulai** saat unit diambil.
6. Untuk menyelesaikan sewa: klik **Selesai**, isi denda jika terlambat, konfirmasi.
7. Pastikan motor kembali `tersedia` setelah selesai.

### Developer
- Aksi baru harus divalidasi dengan state machine yang jelas.
- Gunakan transaksi untuk perubahan status booking + motor.
- Tambah test untuk transisi valid dan invalid.
- Jika menambah pembayaran nyata, pisahkan status pembayaran dari status sewa.

## UML

### Sequence Diagram - Approve Booking

```mermaid
sequenceDiagram
    actor A as Admin
    participant UI as bookings/index
    participant R as PATCH approve
    participant C as Admin\BookingController
    participant DB as DB Transaction
    participant B as Booking
    participant M as Motor

    A->>UI: Klik Setujui
    UI->>R: submit
    R->>C: approve(Booking)
    C->>DB: begin + lock booking+motor
    DB->>B: cek pending
    DB->>M: cek tersedia
    alt Valid
        DB->>B: status=disetujui
        DB->>M: status=disewa
        DB-->>C: ok
        C-->>A: success
    else Invalid
        DB-->>C: error
        C-->>A: error message
    end
```

### State Diagram - Transisi Booking Admin

```mermaid
stateDiagram-v2
    pending --> disetujui: approve [motor tersedia]
    pending --> ditolak: reject
    disetujui --> berjalan: start
    disetujui --> selesai: complete(denda?)
    berjalan --> selesai: complete(denda?)
```