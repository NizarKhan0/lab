# 📍 STATUS PROJEK — MyLabCore (`mylabcore.com`)
> Dikemas kini: 22 November 2026 (Sesi 3 — Kesemua 3 Modul Siap / Sedia Go-Live)

## Modul Pembinaan
| # | Modul | Fail Spesifikasi | Status | Bergantung Pada | Nota |
| :---: | :--- | :--- | :---: | :--- | :--- |
| 01 | Auth, Lab Settings & Dashboard | `docs/modules/01_auth_settings.md` | ✅ Siap | Tiada | Selesai dalam Sesi 1 (`AuthAndSettingsTest` lulus) |
| 02 | Staging & Lab Apps Manager | `docs/modules/02_lab_apps_manager.md` | ✅ Siap | Modul 01 | Selesai dalam Sesi 2 (`LabAppManagerTest` & `LabAppSeeder` lulus) |
| 03 | Public Portal & Built-in Health Check | `docs/modules/03_public_portal_uptime.md` | ✅ Siap | Modul 01, 02 | Selesai dalam Sesi 3 (`PublicLabPortalTest` lulus) |

## Sesi Terakhir
- **Siap (Lengkap & Sedia Deploy):**
  - 1 fail migration bersepadu (`2026_11_22_000001_create_lab_tables.php`) untuk `lab_settings` (termasuk `logo_path`, `favicon_path`), `lab_apps`, `uptime_snapshots`, dan `tech_stacks`.
  - **Built-in HTTP Health Check:** `HealthCheckService::checkAll()` & arahan `php artisan lab:check-health` dijadualkan setiap 5 minit dalam `routes/console.php` (tiada kebergantungan Uptime Kuma).
  - **Admin Console:** Dashboard (`00`), Lab Apps (`01`, pagination 10, butang ikon sahaja), Tech Stacks (`02`, pagination 20, 28 skill daripada `nizarkhan.dev`), Lab Settings (`03`, muat naik & reset Logo/Favicon + `Check Health Now`).
  - **Public Portal (`/`):** Responsif penuh (Mobile 1 lajur, Tablet 2 lajur, Laptop 3 lajur, Monitor 4 lajur), saiz kad seragam, `Load More` (> 12 kad), passcode `client_private` (`RateLimiter` `10/min`), dan butang `Console` / seksyen `Internal` hanya apabila `@auth`.
  - **Docker:** `Dockerfile`, `docker-compose.yml` (port `9003`, `mylabcore_app`, `mylabcore_scheduler`, `mylabcore_db`), `docker/entrypoint.sh`, & `.dockerignore`.
  - **CI & Quality Gates:** `.github/workflows/tests.yml` (PHP 8.4), `npm run build`, `pint`, `phpstan` (0 errors), & `phpunit` (53 passed / 2 skipped).
- **Isu Terbuka:** Tiada.

## Langkah Seterusnya
1. **Deployed di `/opt/lab` (`server-mingyue`, port `9003`):**
   - `APP_KEY` dijana ke `/opt/lab/.env` dan kontena dimulakan semula (`--force-recreate`).
   - `migrate --force`, `db:seed --force`, dan `lab:check-health` berjaya dijalankan (`Checked 5 lab application(s)`).
   - Nota: Gunakan domain yang disahkan di Resend untuk `MAIL_FROM_ADDRESS` (cth: `no-reply@nizarkhan.dev` atau sahkan `mylabcore.com`) supaya pengesahan emel di `/settings/profile` berjalan lancar.
2. Kemas kini masa depan di server: `cd /opt/lab && git pull origin main && docker compose up -d --build`.
