# Uranium Mark

**Radiation Safety Logbook & Dose-Limit Alert Web App**

Uranium Mark membantu **Petugas Proteksi Radiasi (PPR)** menggantikan pencatatan manual di Excel menjadi logbook digital untuk memantau paparan dosis radiasi dan memberikan peringatan dini saat dosis mendekati atau melampaui batas tahunan.

## Fitur Utama

- **Dua peran**
  - **PPR (admin)** — mencatat dosis radiasi staff, melihat seluruh logbook, memantau status dosis semua staff, serta mengelola data pengguna (NIP, departemen, peran, dan batas dosis).
  - **Staff (user)** — melihat dashboard dosis pribadi, sisa dosis tahunan, dan riwayat logbook miliknya sendiri.
- **Peringatan batas dosis**
  - `Aman` < 80% dari batas tahunan
  - `Mendekati Batas` ≥ 80%
  - `Melebihi Batas` ≥ 100%
  - Batas default: **20 mSv/tahun** (dapat diatur per akun oleh PPR).
- **Logbook dosis** — pencatatan tanggal, dosis (mSv), aktivitas/pekerjaan, lokasi, catatan, staff yang menerima dosis, dan PPR yang mencatat; dilengkapi filter staff & tahun serta pagination.
- **Autentikasi & pengaturan akun** — login, register (default role `staff`), lupa/reset kata sandi, profil, kata sandi, dan tampilan.
- **Tema uranium** — aksen hijau kekuningan (lime) dengan nuansa gelap di seluruh halaman (landing, auth, dashboard, logbook, pengaturan).

## Teknologi

- Laravel 12 / PHP 8.2+
- Livewire 3 + Volt (single-file components)
- Flux UI (free edition) + Tailwind CSS v4
- MySQL

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat database `uranium_mark` (sesuaikan `DB_*` di `.env`), lalu jalankan migrasi dan seeder:

```bash
php artisan migrate
php artisan db:seed
npm run build
```

Jalankan aplikasi dengan `php artisan serve` atau Laravel Herd (`uranium-mark.test`).

### Akun Demo (dari seeder)

| Peran | Email | Password |
| --- | --- | --- |
| PPR | `ppr@example.com` | `password` |
| Staff | `budi@example.com` | `password` |
| Staff | `siti@example.com` | `password` |
| Staff | `andi@example.com` | `password` |

> Seeder membuat contoh data dosis: Budi aman, Siti mendekati batas, dan Andi melebihi batas.

## Rute Utama

| Rute | Akses | Keterangan |
| --- | --- | --- |
| `/` | Publik | Landing page |
| `/login`, `/register` | Guest | Autentikasi |
| `/dashboard` | Auth | Ringkasan dosis & status staff (PPR) |
| `/dose-logs` | Auth | Logbook dosis |
| `/staff` | PPR | Manajemen pengguna & batas dosis |
| `/settings/profile`, `/settings/password`, `/settings/appearance` | Auth | Pengaturan akun |

## Struktur Penting

- `app/Models/User.php` — peran (`staff`/`ppr`), profil, batas dosis, helper akumulasi & status dosis
- `app/Models/DoseLog.php` — catatan dosis radiasi
- `app/Http/Middleware/EnsureUserIsPpr.php` — proteksi rute khusus PPR (alias `ppr`)
- `database/migrations/` — tabel `users` (role, nip, department, dose_limit_msv) dan `dose_logs`
- `database/seeders/DatabaseSeeder.php` — akun demo dan contoh log
- `resources/views/livewire/` — komponen Volt (dashboard, dose-logs, staff, auth, settings)
- `resources/css/app.css` — token warna aksen uranium (`--color-accent`) & tema gelap

## Pengujian

```bash
php artisan test
```
