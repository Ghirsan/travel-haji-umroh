# Haji Umrah Travel — Hajj & Umrah Web App Preview

Preview aplikasi web travel Haji & Umrah berbahasa Indonesia (**Haji Umrah Travel**), dibangun dengan **Laravel 13**, **Livewire 4**, **Flux UI**, **Tailwind CSS v4**, dan **MySQL 8.0**.

## Modul Preview
1. **Website Publik & Katalog Paket** (`/`, `/paket`, `/paket/{slug}`) — Beranda editorial, pencarian paket, detail hotel/maskapai, kalkulator tipe kamar (Quad/Triple/Double), jadwal kloter, dan itinerary harian.
2. **Booking Wizard & Portal Jamaah** (`/booking/{departure}`, `/cek-booking`, `/jamaah`) — Pendaftaran 3 langkah dengan dukungan kode referral Mitra (`?ref=`), pelacak booking publik, upload bukti transfer, dan checklist dokumen jamaah.
3. **Admin Backoffice** (`/admin/*`) — Dashboard KPI, manajemen paket & kloter, manifest jamaah, verifikasi pembayaran dengan pemicu komisi otomatis, serta manajemen mitra.
4. **Portal Mitra / Agen** (`/mitra/*`) — Link referral unik, pelacakan jamaah tereferensikan, dan ringkasan komisi.

## Akun Demo (`DEMO_MODE=true`)
Gunakan **Demo Role Switcher** di pojok kiri bawah halaman atau login melalui `/login` (password semua akun: `password`):
- **Admin:** `admin@hajiumrahtravel.id`
- **Mitra (Kode `MITRA-AHMAD`):** `mitra@hajiumrahtravel.id`
- **Jamaah:** `jamaah@hajiumrahtravel.id`

## Menjalankan Secara Lokal
```powershell
# Pastikan PHP 8.4+ / 8.5 digunakan
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

## Agentic Development Workflow
1. **Define Vertical Slice** — Kerjakan 1 fitur/portal end-to-end beserta Action class & Livewire UI.
2. **Ground with MCP** — Gunakan `fluxui-server` untuk validasi komponen Flux dan `laravel-boost` untuk inspeksi skema & log.
3. **Verify Automatically** — Jalankan `php artisan test --compact`, `vendor/bin/pint --test`, dan `vendor/bin/phpstan analyse`.
4. **Visual Browser QA** — Verifikasi alur pengguna lintas role melalui browser subagent.

