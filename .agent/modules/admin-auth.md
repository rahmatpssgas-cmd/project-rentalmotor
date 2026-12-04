# Modul: Autentikasi Admin

## Tujuan
Menyediakan akses aman ke area administrasi menggunakan login email/password Laravel session auth.

## Status
✅ Implemented (M1)

## Route

| Method | URI | Name | Middleware | Controller | Keterangan |
|---|---|---|---|---|---|
| GET | `/login` | `login` | `guest` | `Auth\LoginController@showLoginForm` | Form login |
| POST | `/login` | `login.store` | `guest`, `throttle:6,1` | `Auth\LoginController@login` | Proses login |
| POST | `/logout` | `logout` | `auth` | `Auth\LoginController@logout` | Logout |

## File Penting
- `app/Http/Controllers/Auth/LoginController.php`
- `resources/views/auth/login.blade.php`
- `resources/views/layouts/auth.blade.php`
- `routes/web.php`
- `bootstrap/app.php` (redirect guest/auth)
- `database/seeders/AdminSeeder.php`
- `tests/Feature/AdminPanelTest.php`

## Aturan Bisnis
- Hanya user terautentikasi yang bisa akses `/admin/*`.
- Guest yang akses `/admin/*` diarahkan ke `route('login')`.
- User yang sudah login dan buka halaman guest login diarahkan ke `route('admin.dashboard')`.
- Login dibatasi `throttle:6,1`.
- Session diregenerasi saat login; invalidate + regenerate token saat logout.
- Kredensial admin diambil dari env `ADMIN_EMAIL` / `ADMIN_PASSWORD` melalui `config('rental.admin_*')`; seeder dilewati jika password kosong.
- Hint akun demo hanya ditampilkan saat `APP_ENV=local` dan `ADMIN_PASSWORD` terisi.

## Cara Pakai

### Admin
1. Buka `/login`.
2. Masukkan email dan kata sandi.
3. Setelah login, sistem masuk ke dashboard admin.
4. Klik logout untuk mengakhiri sesi.

### Developer
- Atur `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` sebelum menjalankan `php artisan db:seed`.
- Tambah field auth (mis. role) dengan migration + model + middleware; perbarui blueprint & modul.
- Hint akun demo otomatis nonaktif di luar environment `local`.

## UML

### Sequence Diagram - Login

```mermaid
sequenceDiagram
    actor A as Admin
    participant V as login.blade.php
    participant R as POST /login
    participant C as LoginController
    participant Auth as Auth Facade

    A->>V: Input email/password
    V->>R: submit
    R->>C: login(Request)
    C->>C: validate
    C->>Auth: attempt(credentials, remember)
    alt Gagal
        Auth-->>C: false
        C-->>A: ValidationException "Email/kata sandi salah"
    else Berhasil
        Auth-->>C: true
        C->>C: session regenerate
        C-->>A: redirect intended admin.dashboard
    end
```

### Activity Diagram

```mermaid
flowchart TD
    A[Buka /login] --> B{Sudah login?}
    B -- Ya --> C[Redirect admin.dashboard]
    B -- Tidak --> D[Tampil form]
    D --> E[Submit kredensial]
    E --> F{Valid & attempt sukses?}
    F -- Tidak --> G[Error validasi/auth]
    F -- Ya --> H[Regenerate session]
    H --> I[Redirect dashboard]
```