# Modul: Katalog & Beranda Publik

## Tujuan
Menampilkan armada motor rental kepada pengunjung, memudahkan pencarian/filter, dan mengarahkan ke formulir pemesanan.

## Status
✅ Implemented (M1)

## Route

| Method | URI | Name | Controller | Keterangan |
|---|---|---|---|---|
| GET | `/` | `home` | `HomeController@index` | Katalog + filter |

## File Penting
- `app/Http/Controllers/HomeController.php`
- `app/Models/Motor.php`
- `resources/views/home.blade.php`
- `resources/views/components/motor-card.blade.php`
- `resources/views/layouts/app.blade.php`
- `tests/Feature/PublicRentalTest.php`

## Aturan Bisnis
- Motor diurutkan: `tersedia` terlebih dahulu, lalu nama motor.
- Filter `cari` mencocokkan `nama_motor`, `merk`, `plat_nomor`.
- Filter `transmisi` hanya menerima nilai dari `Motor::DAFTAR_TRANSMISI`.
- Tombol sewa hanya tampil/aktif untuk motor `tersedia`.
- Foto motor memakai `Motor::foto_url` dengan fallback `images/motor-placeholder.svg`.

## Cara Pakai

### Pelanggan
1. Buka halaman utama `/`.
2. Gunakan kotak cari atau filter transmisi.
3. Klik **Sewa** pada motor yang tersedia.
4. Jika motor tidak tersedia, kartu menampilkan status dan tidak dapat dipesan.

### Admin/Developer
- Tambah motor lewat admin; motor otomatis muncul di katalog.
- Untuk mengubah urutan/prioritas, edit query di `HomeController@index`.
- Untuk menambah field kartu, update `resources/views/components/motor-card.blade.php`.

## UML

### Flowchart

```mermaid
flowchart TD
    A[Pengunjung buka /] --> B[HomeController@index]
    B --> C[Ambil filter cari/transmisi]
    C --> D[Query Motor + urutkan tersedia dulu]
    D --> E[Tampilkan home.blade.php]
    E --> F{Motor tersedia?}
    F -- Ya --> G[Tombol Sewa ke /sewa/{motor}]
    F -- Tidak --> H[Badge tidak tersedia]
    G --> I[Booking Form]
```

### Sequence Diagram

```mermaid
sequenceDiagram
    actor U as Pengunjung
    participant B as Browser
    participant R as Route /
    participant C as HomeController
    participant M as Motor Model
    participant V as home.blade.php

    U->>B: Buka beranda / isi filter
    B->>R: GET /?cari=&transmisi=
    R->>C: index(Request)
    C->>M: query + filter + order
    M-->>C: Collection<Motor>
    C->>V: render(motors, stats)
    V-->>B: HTML katalog
    B-->>U: Lihat armada
```