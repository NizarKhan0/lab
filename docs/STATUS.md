# 📍 STATUS PROJEK — MyLabCore (`mylabcore.com`)
> Dikemas kini: 22 November 2026 (Sesi 1 — Modul 01 Siap)

## Modul Pembinaan
| # | Modul | Fail Spesifikasi | Status | Bergantung Pada | Nota |
| :---: | :--- | :--- | :---: | :--- | :--- |
| 01 | Auth, Lab Settings & Dashboard | `docs/modules/01_auth_settings.md` | ✅ Siap | Tiada | Selesai dalam Sesi 1 (`AuthAndSettingsTest` lulus) |
| 02 | Staging & Lab Apps Manager | `docs/modules/02_lab_apps_manager.md` | ⏳ Belum | Modul 01 | Sedia untuk Sesi 2 |
| 03 | Public Lab Hub & Uptime Kuma Sync | `docs/modules/03_public_portal_uptime.md` | ⏳ Belum | Modul 01, 02 | Sedia untuk Sesi 3 |

## Sesi Terakhir
- **Siap (Sesi 1):**
  - Konfigurasi Fortify (`sys-console` prefix, pendaftaran awam dimatikan) & `$middleware->trustProxies(at: '*')` dalam `bootstrap/app.php`.
  - Jadual `lab_settings` (tiada `user_id`), Model `LabSetting` (`current()`), `LabSettingSeeder` & `DatabaseSeeder` idempoten.
  - Asas servis `UptimeKumaSyncService::syncAll()` dengan fallback selamat apabila `uptime_kuma_url` kosong atau tidak dapat dicapai.
  - Komponen Livewire `LabSettingsEditor` (`/admin/settings`), `dashboard.blade.php` (4 kad KPI), serta tema Cyberpunk Dark Lab HUD pada layout auth (`dark`, `h-dvh overflow-hidden`, `noindex`) & sidebar admin.
  - Semua Quality Gates lulus (`npm run build`, `pint`, `phpstan` 0 errors, `phpunit` 41 passed / 2 skipped untuk `RegistrationTest`).
- **Isu Terbuka:** Tiada.

## Langkah Seterusnya
1. Jalankan **Sesi 2** untuk membina Modul 02 (`docs/modules/02_lab_apps_manager.md`) — CRUD `lab_apps`, passcode protection (`client_private`), dan pengiraan KPI sebenar di Dashboard.
