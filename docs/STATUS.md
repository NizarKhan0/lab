# 📍 STATUS PROJEK — MyLabCore (`mylabcore.com`)
> Dikemas kini: 22 November 2026 (Sesi 2 — Modul 02 Siap)

## Modul Pembinaan
| # | Modul | Fail Spesifikasi | Status | Bergantung Pada | Nota |
| :---: | :--- | :--- | :---: | :--- | :--- |
| 01 | Auth, Lab Settings & Dashboard | `docs/modules/01_auth_settings.md` | ✅ Siap | Tiada | Selesai dalam Sesi 1 (`AuthAndSettingsTest` lulus) |
| 02 | Staging & Lab Apps Manager | `docs/modules/02_lab_apps_manager.md` | ✅ Siap | Modul 01 | Selesai dalam Sesi 2 (`LabAppManagerTest` & `LabAppSeeder` lulus) |
| 03 | Public Lab Hub & Uptime Kuma Sync | `docs/modules/03_public_portal_uptime.md` | ⏳ Belum | Modul 01, 02 | Sedia untuk Sesi 3 |

## Sesi Terakhir
- **Siap (Sesi 2):**
  - Jadual `lab_apps` (tiada `user_id`), Model `LabApp`, dan `LabAppSeeder` idempoten (6 servis `server-mingyue`).
  - Komponen Livewire `LabAppManager` (`/admin/apps`) dengan Full CRUD modal, Delete confirmation modal, carian, penapis kategori, susunan `moveUp()` / `moveDown()`, toggle aktif, dan hashing `access_passcode` untuk `client_private`.
  - Pautan navigasi `Lab Apps` di sidebar serta kiraan `Total Apps` & `Client Private` di Dashboard.
  - Semua Quality Gates lulus (`npm run build`, `pint`, `phpstan` 0 errors, `phpunit` 44 passed / 2 skipped).
- **Isu Terbuka:** Tiada.

## Langkah Seterusnya
1. Jalankan **Sesi 3** untuk membina Modul 03 (`docs/modules/03_public_portal_uptime.md`) — `uptime_snapshots`, `UptimeKumaSyncService` penuh + `lab:sync-uptime` scheduler, dan `PublicLabPortal` (`/`) berserta pengesahan passcode `client_private`.
