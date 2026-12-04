# Modul: Dashboard Admin

## Tujuan
Memberi ringkasan operasional rental: kondisi armada, pesanan yang perlu diproses, dan pendapatan dari sewa selesai.

## Status
✅ Implemented (M1)

## Route

| Method | URI | Name | Middleware | Controller |
|---|---|---|---|---|
| GET | `/admin/dashboard` | `admin.dashboard` | `auth` | `Admin\DashboardController` (invokable) |

## File Penting
- `app/Http/Controllers/Admin/DashboardController.php`
- `resources/views/admin/dashboard.blade.php`
- `resources/views/layouts/admin.blade.php`
- `app/Models/Motor.php`
- `app/Models/Booking.php`
- `tests/Feature/AdminPanelTest.php`

## Aturan Bisnis / Metrik
- **Total armada:** jumlah semua motor.
- **Unit tersedia/disewa/maintenance:** count berdasarkan `motors.status`.
- **Pesanan pending:** booking `status_booking=pending`.
- **Pesanan aktif:** booking `disetujui` atau `berjalan`.
- **Total pendapatan:** `SUM(total_harga + denda_keterlambatan)` untuk booking `selesai`.
- **Booking terbaru:** 6 booking terakhir dengan relasi motor.
- **Pesanan menunggu:** 5 booking pending terlama.

## Cara Pakai

### Admin
1. Login ke `/admin/dashboard`.
2. Cek kartu metrik untuk kondisi cepat.
3. Gunakan tabel "Pesanan terbaru" untuk melihat aktivitas terkini.
4. Panel "Perlu diproses" menampilkan pending; klik untuk membuka halaman booking dengan filter pencarian.
5. Gunakan tombol cepat untuk tambah motor atau buka pesanan pending.

### Developer
- Tambah metrik baru di `DashboardController::__invoke()` dan kirim ke view.
- Hindari N+1: gunakan `with('motor')` untuk daftar booking.
- Jika metrik berat, pertimbangkan cache/summary table (milestone M3).

## UML

### Sequence Diagram

```mermaid
sequenceDiagram
    actor A as Admin
    participant R as GET /admin/dashboard
    participant C as DashboardController
    participant M as Motor
    participant B as Booking
    participant V as dashboard.blade.php

    A->>R: buka dashboard
    R->>C: __invoke()
    C->>M: count by status
    C->>B: count pending/aktif/selesai
    C->>B: sum(total+denda) selesai
    C->>B: latest bookings + pending queue
    C->>V: render metrics
    V-->>A: dashboard HTML
```

### Component Diagram

```mermaid
flowchart LR
    A[DashboardController] --> M[Motor Model]
    A --> B[Booking Model]
    A --> V[admin/dashboard.blade.php]
    V --> L[layouts/admin.blade.php]
    V --> C1[booking-status-badge]
```