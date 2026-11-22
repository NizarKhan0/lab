# Modul 01: Auth, Lab Settings & Dashboard Overview
> Status: ✅ Siap · Dikemas kini 22 November 2026
- Bergantung pada: Tiada · Menyediakan untuk: Modul 02, 03 · Keperluan PRD: `FR-01`

## 1. Tujuan
Menyediakan pengesahan admin tunggal (`/sys-console/login`, `/register` dimatikan), tetapan asas portal **MyLabCore** termasuk muat naik/reset **Logo & Favicon** (`LabSetting` singleton `id = 1`), pencetus manual **Built-in HTTP Health Check**, serta paparan KPI Dashboard (Total Apps, Live, Down, Client Private).

## 2. Data (Migration & Model)
- Jadual `lab_settings` (Tiada `user_id`):
  - `id`, `site_title` (string 120, default: `'MyLabCore'`), `tagline` (string 255), `description` (text, nullable), `logo_path` (string 255, nullable), `favicon_path` (string 255, nullable), `last_synced_at` (timestamp, nullable), `timestamps`.
- Model `LabSetting`:
  - Helper statik `LabSetting::current(): self` (`firstOrCreate(['id' => 1], [...])`), `logoUrl(): ?string`, `faviconUrl(): string`.
  - Cast `last_synced_at` sebagai `datetime`.

## 3. Logik (`LabSettingsEditor.php`)
- Validasi `site_title`, `tagline`, `description`, `logoUpload` (`mimes:png,jpg,jpeg,webp,svg`, `max:2048`), `faviconUpload` (`mimes:png,ico,svg,webp`, `max:1024`).
- Butang **`Check Health Now`** memanggil `HealthCheckService::checkAll()` dan memaparkan toast hasil semakan.

## 4. UI / API
- Route: `GET /dashboard` (`dashboard.blade.php`), `GET /admin/settings` (`LabSettingsEditor::class`).
- Menggunakan layout sidebar Starter Kit dengan tema Cyberpunk Dark Lab HUD & aksen Cyan.

## 5. Ujian & Seeder
- `AuthAndSettingsTest`: `/login` = 404, `/sys-console/login` = 200, `/register` = 404, tetamu buka `/admin/settings` redirect ke login, kemas kini tetapan, muat naik/reset logo & favicon, dan `checkHealthNow`.
- `LabSettingSeeder`: Rekod `id = 1` idempotent (`firstOrCreate`).

## 6. Acceptance Criteria
- [x] Admin boleh log masuk di `/sys-console/login`, mengemas kini tetapan & logo/favicon, dan menjalankan `Check Health Now`.
- [x] Semua Quality Gates lulus.
