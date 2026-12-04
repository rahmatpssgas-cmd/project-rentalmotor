# Modul: Manajemen Armada Motor

## Tujuan
Mengelola data armada motor: tambah, edit, hapus, ubah status, upload foto, dan menjaga ketersediaan unit.

## Status
✅ Implemented (M1)

## Route

| Method | URI | Name | Controller | Keterangan |
|---|---|---|---|---|
| GET | `/admin/motors` | `admin.motors.index` | `Admin\MotorController@index` | Daftar armada |
| GET | `/admin/motors/create` | `admin.motors.create` | `Admin\MotorController@create` | Form tambah |
| POST | `/admin/motors` | `admin.motors.store` | `Admin\MotorController@store` | Simpan |
| GET | `/admin/motors/{motor}/edit` | `admin.motors.edit` | `Admin\MotorController@edit` | Form edit |
| PUT/PATCH | `/admin/motors/{motor}` | `admin.motors.update` | `Admin\MotorController@update` | Update |
| DELETE | `/admin/motors/{motor}` | `admin.motors.destroy` | `Admin\MotorController@destroy` | Hapus |
| PATCH | `/admin/motors/{motor}/status` | `admin.motors.status` | `Admin\MotorController@updateStatus` | Ubah status cepat |

## File Penting
- `app/Http/Controllers/Admin/MotorController.php`
- `app/Http/Requests/StoreMotorRequest.php`
- `app/Http/Requests/UpdateMotorRequest.php`
- `app/Models/Motor.php`
- `resources/views/admin/motors/index.blade.php`
- `resources/views/admin/motors/create.blade.php`
- `resources/views/admin/motors/edit.blade.php`
- `resources/views/admin/motors/_form.blade.php`
- `tests/Feature/AdminPanelTest.php`

## Aturan Bisnis
- Field utama: nama, merk, plat nomor unik, transmisi, CC, harga/hari, foto, deskripsi, status.
- Plat nomor dinormalisasi uppercase dan divalidasi regex format Indonesia sederhana.
- Status valid: `tersedia`, `disewa`, `maintenance`.
- Motor tidak boleh dihapus jika punya riwayat booking.
- Jika motor `disewa` dan masih ada booking aktif (`disetujui`/`berjalan`), status tidak boleh diubah keluar dari `disewa`.
- Foto upload baru menggantikan foto lama; foto seed lokal `images/...` atau URL eksternal tidak dihapus dari disk storage.

## Cara Pakai

### Admin
1. Buka `/admin/motors`.
2. Klik **Tambah Motor** untuk unit baru.
3. Isi data, pilih foto, set status, simpan.
4. Untuk ubah cepat status, gunakan dropdown status di tabel.
5. Untuk edit detail, klik ikon edit.
6. Hapus hanya tersedia untuk motor tanpa riwayat booking.

### Developer
- Tambah kolom baru: migration, `$fillable`/casts, Form Request rules/messages, `_form.blade.php`, index/detail tampilan, factory/seeder bila perlu.
- Gunakan `Storage::disk('public')` untuk foto upload.
- Pastikan `php artisan storage:link` sudah dijalankan.

## UML

### Class Diagram

```mermaid
classDiagram
    class Motor {
        +bigint id
        +string nama_motor
        +string merk
        +string plat_nomor
        +string transmisi
        +uint cc
        +uint harga_per_hari
        +string foto
        +text deskripsi
        +string status
        +bookings() HasMany
        +statusLabel() string
        +isTersedia() bool
        +foto_url string
    }
    class Booking
    class MotorController
    class StoreMotorRequest
    class UpdateMotorRequest

    Motor "1" --> "*" Booking
    MotorController --> Motor
    MotorController --> StoreMotorRequest
    MotorController --> UpdateMotorRequest
```

### Flowchart - Ubah Status

```mermaid
flowchart TD
    A[Admin ubah status] --> B{Motor disewa & ada booking aktif?}
    B -- Ya & target bukan disewa --> C[Tolak perubahan + error]
    B -- Tidak --> D[Update status motor]
    D --> E[Redirect back + success]
```