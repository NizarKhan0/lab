# Modul 02: Staging & Lab Apps Manager (Full CRUD)
> Status: ✅ Siap · Dikemas kini 22 November 2026
- Bergantung pada: Modul 01 · Menyediakan untuk: Modul 03 · Keperluan PRD: `FR-02`

## 1. Tujuan
Membolehkan pentadbir mengurus senarai aplikasi staging, demo awam, dan tools dalaman (`LabApp`) dengan Full CRUD, penapis kategori/visibility, kawalan susunan `sort_order`, pemetaan ID monitor Uptime Kuma, serta `access_passcode` untuk demo klien.

## 2. Data (Migration & Model)
- Jadual `lab_apps` (Tiada `user_id`):
  - `id`, `name` (string 100), `slug` (string 80, unik), `url` (string 255), `category` (enum: `public_demo`, `client_staging`, `internal_tool`, default: `public_demo`), `visibility` (enum: `public`, `client_private`, `internal`, default: `public`), `access_passcode` (string 255, nullable — hash jika diisi), `description` (text, nullable), `tech_stack` (json, nullable), `uptime_kuma_monitor_id` (string 40, nullable), `sort_order` (integer, default: `0`), `is_active` (boolean, default: `true`), `timestamps`.
  - Indeks: `['visibility', 'is_active', 'sort_order']`.
- Model `LabApp`:
  - Cast `tech_stack` sebagai `array`, `is_active` sebagai `boolean`.
  - Hubungan `latestSnapshot(): HasOne`.

## 3. Logik (`LabAppManager.php`)
- Validasi Full CRUD: `name`, `slug` (unik), `url` (`url`), `category`, `visibility`, `uptime_kuma_monitor_id`.
- Jika `visibility === 'client_private'`, `access_passcode` wajib diisi semasa mencipta rekod baharu (pilihan semasa edit untuk kekal kod lama) dan disimpan menggunakan `Hash::make()`.
- Kawalan susunan `moveUp()` / `moveDown()` (`sort_order`) dan toggle `is_active`.

## 4. UI / API (Full CRUD)
- Route: `GET /admin/apps` (`LabAppManager::class`).
- Penapis: Kategori (`All`, `Public Demo`, `Client Staging`, `Internal Tool`) + Carian nama/URL.

### 4a. Senarai Skrin
| Skrin / Modal | Route | Siapa | Elemen Utama | Tindakan |
| :--- | :--- | :--- | :--- | :--- |
| Lab Apps Manager | `/admin/apps` | Admin | 4 kad metrik, bar carian, penapis kategori, jadual aplikasi + status | Add, Edit, Move Up/Down, Delete |
| Modal Add / Edit App | — (Modal) | Admin | Name, URL, Category, Visibility, Passcode (jika private), Monitor ID, Tech Stack | Save, Cancel |
| Modal Delete App | — (Modal) | Admin | Amaran pemadaman rekod aplikasi & sejarah snapshot | Confirm Delete, Cancel |

### 4b. Wireframe Ringkas (`/admin/apps`)
```text
+------------------------------------------------------------------------+
| 02 // LAB APPS MANAGER                                  [ + Add App ]  |
| [Total: 8] · [Public: 4] · [Client Private: 1] · [Internal: 3]         |
| [Search app...]   [Category: All v]                                    |
|------------------------------------------------------------------------|
| #  App               URL                         Visibility   Actions  |
| 1  Kilat AI          kilat.mylabcore.com         Public       [Ed][Del]|
| 2  Nizar Portfolio   nizarkhan.dev               Public       [Ed][Del]|
| 3  BentoPDF          bentopdf.mylabcore.com      Internal     [Ed][Del]|
+------------------------------------------------------------------------+
```

## 5. Ujian & Seeder
- `LabAppManagerTest`: Full CRUD aplikasi, hashing `access_passcode` untuk `client_private`, susunan `sort_order`, dan Confirmation Modal delete.
- `LabAppSeeder` (Idempotent `updateOrCreate` mengikut `slug` — data sebenar daripada `server-mingyue`):
  1. `kilat` → `https://kilat.mylabcore.com/` (`public_demo`, `public`)
  2. `portfolio` → `https://nizarkhan.dev/` (`public_demo`, `public`)
  3. `lppkn-staging` → `https://lppkn.mylabcore.com/` (`client_staging`, `client_private`)
  4. `uptime-kuma` → `https://uptime.mylabcore.com/status` (`internal_tool`, `public`)
  5. `bentopdf` → `https://bentopdf.mylabcore.com/` (`internal_tool`, `internal`)
  6. `metube` → `https://mt.mylabcore.com/` (`internal_tool`, `internal`)

## 6. Acceptance Criteria
- [x] Pentadbir boleh melakukan Full CRUD pada semua jenis aplikasi dan menetapkan `client_private` passcode.
- [x] `LabAppSeeder` selamat dijalankan berulang kali tanpa pendua dan lulus Quality Gates.
