# 📍 STATUS PROJEK — MyLabCore (`mylabcore.com`)
> Dikemas kini: 22 November 2026 (Sesi 3 — Kesemua 3 Modul Siap / Sedia Go-Live)

## Modul Pembinaan
| # | Modul | Fail Spesifikasi | Status | Bergantung Pada | Nota |
| :---: | :--- | :--- | :---: | :--- | :--- |
| 01 | Auth, Lab Settings & Dashboard | `docs/modules/01_auth_settings.md` | ✅ Siap | Tiada | Selesai dalam Sesi 1 (`AuthAndSettingsTest` lulus) |
| 02 | Staging & Lab Apps Manager | `docs/modules/02_lab_apps_manager.md` | ✅ Siap | Modul 01 | Selesai dalam Sesi 2 (`LabAppManagerTest` & `LabAppSeeder` lulus) |
| 03 | Public Lab Hub & Uptime Kuma Sync | `docs/modules/03_public_portal_uptime.md` | ✅ Siap | Modul 01, 02 | Selesai dalam Sesi 3 (`PublicLabPortalTest` lulus) |

## Sesi Terakhir
- **Siap (Sesi 3 + Pembersihan Uptime Kuma):**
  - Jadual `uptime_snapshots` (tiada `user_id`), Model `UptimeSnapshot`, dan hubungan `LabApp::snapshots()` / `LabApp::latestSnapshot()`.
  - Kebergantungan Uptime Kuma telah dibuang sepenuhnya (`2026_11_22_000004_remove_uptime_kuma_columns`); digantikan dengan `HealthCheckService::checkAll()` terbina dalam & arahan `php artisan lab:check-health` setiap 5 minit dalam `routes/console.php`.
  - Halaman awam `PublicLabPortal` (`/`) dengan penapis kategori, toggle Light/Dark, butang `Load More` (> 12 kad), badge status neon (`LIVE + ms` / `DOWN` / `ACTIVE`), modal passcode `client_private` dengan `RateLimiter` (`10/min`), serta seksyen `Internal Lab Tools` & butang `Console` untuk admin sahaja.
  - Semua Quality Gates lulus (`npm run build`, `pint`, `phpstan` 0 errors, `phpunit` 49 passed / 2 skipped).
- **Isu Terbuka:** Tiada.

## Langkah Seterusnya
1. Sedia untuk ujian manual di pelayar (`http://lab.test` atau `php artisan serve`) dan penyediaan Docker/Cloudflare Tunnel (`port 9003`) apabila anda ingin deploy ke `server-mingyue`.
