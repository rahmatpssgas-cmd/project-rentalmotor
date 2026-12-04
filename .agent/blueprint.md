# Blueprint Sistem MotoRent

Dokumen ini adalah sumber kebenaran utama untuk agen AI yang mengerjakan proyek ini. **Setiap agen wajib membaca file ini sebelum melakukan pekerjaan apa pun**, lalu membaca manual modul terkait di `.agent/modules/*.md`.

## 1. Ringkasan Produk

**MotoRent** adalah aplikasi web rental motor harian berbasis Laravel. Sistem melayani dua peran:

| Peran | Akses | Tujuan |
|---|---|---|
| **Pelanggan (Publik)** | Tanpa login | Melihat katalog motor, membuat pesanan, cek status/invoice |
| **Administrator** | Login `/login` | Mengelola armada, memverifikasi pesanan, memantau pendapatan |

**Identitas aplikasi (konfigurasi):**
- Nama: `config('rental.nama_rental')` (default: `MotoRent`)
- WhatsApp admin: `config('rental.admin_whatsapp')`
- Email admin: `config('rental.admin_email')` (dari `ADMIN_EMAIL`; password dari `ADMIN_PASSWORD`)
- Biaya antar: `config('rental.biaya_antar')` (default: Rp 25.000)
- Alamat & jam operasional: `config/rental.php` / `.env`

## 2. Stack & Konvensi Teknis

- **Backend:** Laravel 13, PHP 8.5, SQLite (default dev).
- **Frontend:** Blade, Tailwind CSS v4 via Vite, JavaScript vanilla (`resources/js/app.js`).
- **Auth:** Session guard Laravel bawaan, custom `Auth\LoginController`.
- **Storage:** `public` disk untuk foto motor upload dan dokumen booking (KTP/SIM).
- **Validasi:** Form Request + pesan error Bahasa Indonesia.
- **Testing:** PHPUnit feature tests, `RefreshDatabase`, SQLite in-memory.
- **Format kode:** `vendor/bin/pint --dirty --format agent` sebelum finalisasi.

## 3. Peta Modul

| Modul | File Manual | Status |
|---|---|---|
| Katalog & Beranda Publik | `.agent/modules/public-catalog.md` | ✅ Ada |
| Pemesanan & Invoice Publik | `.agent/modules/public-booking.md` | ✅ Ada |
| Autentikasi Admin | `.agent/modules/admin-auth.md` | ✅ Ada |
| Dashboard Admin | `.agent/modules/admin-dashboard.md` | ✅ Ada |
| Manajemen Armada Motor | `.agent/modules/admin-motors.md` | ✅ Ada |
| Manajemen Pesanan Admin | `.agent/modules/admin-bookings.md` | ✅ Ada |

> Saat membuat modul baru, tambahkan baris di tabel ini dan buat file manual + UML di `.agent/modules/{nama-modul}.md`.

## 4. Proses Bisnis Detail

### 4.1 Katalog Publik
1. Pengunjung membuka `/`.
2. Sistem menampilkan motor dengan prioritas `tersedia` lebih dulu.
3. Pengunjung dapat mencari berdasarkan nama/merk/plat dan memfilter transmisi.
4. Kartu motor menampilkan foto, harga/hari, transmisi, CC, status.
5. Tombol "Sewa" hanya aktif untuk motor berstatus `tersedia`.

### 4.2 Pemesanan Publik
1. Pelanggan memilih motor tersedia dan membuka `/sewa/{motor}`.
2. Form mengumpulkan: nama, No. WA, alamat, tanggal mulai/selesai, opsi antar, metode pembayaran (Transfer/COD), foto KTP, foto SIM.
3. JavaScript menghitung real-time: **durasi = (selesai - mulai) + 1 hari (inklusif)**, subtotal, biaya antar, total.
4. Server memvalidasi input (Form Request) dan menghitung ulang total/durasi secara otoritatif.
5. Sistem menyimpan file KTP/SIM ke `storage/app/public/bookings/{ktp|sim}`.
6. Booking dibuat dengan status `pending`, kode `BK-YYYYMMDD-XXXXX`.
7. Motor **tidak** otomatis berubah status saat booking dibuat; status berubah saat admin menyetujui.
8. Pelanggan diarahkan ke invoice `/booking/{kode_booking}`.
9. Pelanggan dapat cek status via `/cek-pesanan`.

### 4.3 Verifikasi & Operasional Admin
1. Admin login di `/login`.
2. Admin melihat pesanan pending di dashboard atau `/admin/bookings`.
3. Admin membuka modal detail untuk memeriksa KTP/SIM.
4. Aksi status:

| Aksi | Dari Status | Ke Status | Efek ke Motor | Catatan |
|---|---|---|---|---|
| Setujui | `pending` | `disetujui` | `disewa` | Gagal jika motor tidak `tersedia` |
| Tolak | `pending` | `ditolak` | - | - |
| Mulai Sewa | `disetujui` | `berjalan` | `disewa` | Opsional, menandai unit sudah diambil |
| Selesai | `disetujui`/`berjalan` | `selesai` | `tersedia` | Denda keterlambatan opsional dicatat |

5. Pendapatan dashboard dihitung dari booking `selesai`: `SUM(total_harga + denda_keterlambatan)`.

### 4.4 Manajemen Armada
1. Admin CRUD motor melalui `/admin/motors`.
2. Foto motor upload disimpan di disk `public`; foto seed lokal `images/motors/*` tidak dihapus.
3. Status motor: `tersedia`, `disewa`, `maintenance`.
4. Motor dengan riwayat booking tidak boleh dihapus.
5. Motor yang punya booking aktif (`disetujui`/`berjalan`) tidak boleh diubah keluar dari `disewa`.

## 5. Workflow Status

### 5.1 Status Booking

```mermaid
stateDiagram-v2
    [*] --> pending: Pelanggan submit booking
    pending --> disetujui: Admin setujui
    pending --> ditolak: Admin tolak
    disetujui --> berjalan: Admin mulai sewa
    disetujui --> selesai: Admin selesai (+denda opsional)
    berjalan --> selesai: Admin selesai (+denda opsional)
    ditolak --> [*]
    selesai --> [*]
```

### 5.2 Status Motor

```mermaid
stateDiagram-v2
    [*] --> tersedia
    tersedia --> disewa: Booking disetujui/mulai
    disewa --> tersedia: Booking selesai
    tersedia --> maintenance: Admin ubah status
    maintenance --> tersedia: Admin ubah status
    disewa --> maintenance: Diblokir jika ada booking aktif
```

## 6. Model Data (ERD)

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : "diverifikasi oleh (implisit/admin)"
    MOTORS ||--o{ BOOKINGS : memiliki

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        timestamp email_verified_at
        string remember_token
        timestamps timestamps
    }

    MOTORS {
        bigint id PK
        string nama_motor
        string merk
        string plat_nomor UK
        string transmisi
        uint cc
        uint harga_per_hari
        string foto
        text deskripsi
        string status
        timestamps timestamps
    }

    BOOKINGS {
        bigint id PK
        string kode_booking UK
        bigint motor_id FK
        string nama_penyewa
        string no_wa
        text alamat
        date tanggal_mulai
        date tanggal_selesai
        uint durasi_hari
        bool opsi_antar
        uint biaya_antar
        uint total_harga
        string foto_ktp
        string foto_sim
        string metode_pembayaran
        string status_booking
        uint denda_keterlambatan
        timestamps timestamps
    }
```

## 7. Aturan Bisnis Penting

- **Durasi inklusif:** `diffInDays(tanggal_mulai, tanggal_selesai) + 1`.
- **Total sewa:** `(harga_per_hari * durasi_hari) + biaya_antar`.
- **Biaya antar:** hanya berlaku jika `opsi_antar=true`; nilai dari `config('rental.biaya_antar')`.
- **Otoritatif di server:** total/durasi dari client tidak dipercaya; server menghitung ulang.
- **Race condition:** persetujuan dan pembuatan booking mengunci row motor (`lockForUpdate`) dalam transaksi.
- **Dokumen sensitif:** KTP/SIM disimpan di disk `public` (MVP); akses dibatasi secara UI ke admin. *Milestone keamanan: pindah ke disk private + signed URL.*
- **Kode booking:** dibuat otomatis `BK-YYYYMMDD-XXXXX`, unik.

## 8. Milestone & Roadmap

### M1 - MVP (Selesai)
- [x] Katalog publik, filter, detail sewa.
- [x] Booking dengan kalkulator real-time, upload KTP/SIM.
- [x] Invoice dan cek status pesanan.
- [x] Login admin, dashboard, CRUD motor.
- [x] Manajemen booking: approve/reject/start/complete + denda.
- [x] Seeder 8 motor + admin dari env (`ADMIN_EMAIL`/`ADMIN_PASSWORD`).
- [x] Feature tests inti.

### M2 - Hardening (Berikutnya)
- [ ] Pindahkan dokumen KTP/SIM ke disk private + route download terotorisasi/signed.
- [ ] Tambah audit log aktivitas admin (siapa, kapan, aksi apa).
- [ ] Notifikasi WhatsApp/email otomatis saat status berubah.
- [ ] Pembatasan upload lebih ketat (scan/validasi dimensi, sanitasi nama file).
- [ ] Rate limiting form booking publik.
- [ ] Soft delete / arsip untuk motor & booking.

### M3 - Operasional
- [ ] Kalender ketersediaan motor & cegah overlap booking.
- [ ] Pembayaran digital (payment gateway) dan bukti bayar.
- [ ] Multi-admin dengan role/permission.
- [ ] Laporan pendapatan harian/bulanan + export CSV/PDF.
- [ ] Pengingat pengembalian H-1 / overdue.

### M4 - Skala Produk
- [ ] Multi-cabang/lokasi.
- [ ] Harga musiman/promo/kode voucher.
- [ ] Review pelanggan & rating motor.
- [ ] API untuk aplikasi mobile.
- [ ] Monitoring, backup terjadwal, observability.

## 9. Protokol Kerja Agen

1. **Baca dulu:** `.agent/blueprint.md` + modul terdampak di `.agent/modules/`.
2. **Pahami pola:** cek file sejenis sebelum menambah fitur.
3. **Kerjakan kecil & aman:** ikuti konvensi Laravel/Boost/project.
4. **Uji:** tambah/ubah feature test untuk perilaku baru; jalankan test relevan.
5. **Format:** jalankan Pint sebelum finalisasi.
6. **Dokumentasikan:** setiap pekerjaan wajib memperbarui manual modul terkait (`.agent/modules/{nama-modul}.md`) berisi: tujuan, alur, route, file penting, validasi/aturan, cara pakai, dan UML (minimal flow/sequence + class/state sesuai kebutuhan).
7. **Update blueprint:** jika menambah modul/flow/milestone/status, perbarui tabel modul, proses bisnis, atau roadmap di dokumen ini.

## 10. Lokasi Kode Kunci

```text
app/
  Http/Controllers/
    HomeController.php
    BookingController.php
    Auth/LoginController.php
    Admin/DashboardController.php
    Admin/MotorController.php
    Admin/BookingController.php
  Http/Requests/StoreBookingRequest.php
  Http/Requests/StoreMotorRequest.php
  Http/Requests/UpdateMotorRequest.php
  Models/Motor.php
  Models/Booking.php
  Models/User.php
config/rental.php
routes/web.php
resources/views/
  home.blade.php
  bookings/{create,show,check}.blade.php
  auth/login.blade.php
  admin/dashboard.blade.php
  admin/motors/{index,create,edit,_form}.blade.php
  admin/bookings/index.blade.php
tests/Feature/
  PublicRentalTest.php
  AdminPanelTest.php
```