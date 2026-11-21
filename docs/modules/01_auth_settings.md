# Modul 01: Auth, Lab Settings & Dashboard Overview
> Status: ✅ Siap · Dikemas kini 22 November 2026
- Bergantung pada: Tiada · Menyediakan untuk: Modul 02, 03 · Keperluan PRD: `FR-01`

## 1. Tujuan
Menyediakan pengesahan admin tunggal (`/sys-console/login`, `/register` dimatikan), tetapan asas portal **MyLabCore** dan sambungan **Uptime Kuma** (`LabSetting` singleton `id = 1`), serta paparan KPI Dashboard (Total Apps, Live, Down, Client Private).

## 2. Data (Migration & Model)
- Jadual `lab_settings` (Tiada `user_id`):
  - `id`, `site_title` (string 120, default: `'MyLabCore'`), `tagline` (string 255, default: `'Self-Hosted Staging Lab & Service Command Center'`), `description` (text, nullable), `uptime_kuma_url` (string 255, nullable), `uptime_kuma_slug` (string 80, default: `'status'`), `last_synced_at` (timestamp, nullable), `timestamps`.
- Model `LabSetting`:
  - Helper statik `LabSetting::current(): self` (`firstOrCreate(['id' => 1], [...])`).
  - Cast `last_synced_at` sebagai `datetime`.

## 3. Logik (`LabSettingsEditor.php`)
- Validasi `site_title`, `tagline`, `description`, `uptime_kuma_url` (`nullable`, `url`, `max:255`), `uptime_kuma_slug` (`required`, `string`, `max:80`).
- Butang **`Sync Uptime Now`** memanggil `UptimeKumaSyncService::syncAll()` dan memaparkan toast hasil penyegerakan.

## 4. UI / API
- Route: `GET /dashboard` (`dashboard.blade.php`), `GET /admin/settings` (`LabSettingsEditor::class`).
- Menggunakan layout sidebar Starter Kit dengan tema Cyberpunk Dark Lab HUD & aksen Cyan.

### 4a. Senarai Skrin
| Skrin | Route | Siapa | Elemen Utama | Tindakan |
| :--- | :--- | :--- | :--- | :--- |
| Overview Dashboard | `/dashboard` | Admin | 4 kad KPI (Total Apps, Live, Down, Client Private), masa sync terakhir | Pautan ke Apps & Settings |
| Lab Settings | `/admin/settings` | Admin | Borang Site Title, Tagline, Uptime Kuma URL & Slug | Save Settings, Sync Uptime Now |

### 4b. Wireframe Ringkas (`/admin/settings`)
```text
+------------------------------------------------------------------------+
| 01 // LAB SETTINGS                        [ Sync Uptime Now ] [ Save ] |
|------------------------------------------------------------------------|
| Site Title: [MyLabCore]                                                |
| Tagline:    [Self-Hosted Staging Lab & Service Command Center]         |
| Uptime Kuma URL:  [http://host.docker.internal:3001]                   |
| Status Page Slug: [status]               Last Sync: 2 mins ago         |
+------------------------------------------------------------------------+
```

## 5. Ujian & Seeder
- `AuthAndSettingsTest`: `/login` = 404, `/sys-console/login` = 200, `/register` = 404, tetamu buka `/admin/settings` redirect ke login, admin boleh kemas kini tetapan Uptime Kuma.
- `LabSettingSeeder`: Rekod `id = 1` idempotent (`firstOrCreate`).

## 6. Acceptance Criteria
- [x] Admin boleh log masuk di `/sys-console/login` dan mengemas kini tetapan Uptime Kuma tanpa reload.
- [x] Semua Quality Gates lulus.
