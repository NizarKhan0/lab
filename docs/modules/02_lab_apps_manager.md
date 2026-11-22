# Modul 02: Staging, Lab Apps & Tech Stacks Manager (Full CRUD)
> Status: ✅ Siap · Dikemas kini 22 November 2026
- Bergantung pada: Modul 01 · Menyediakan untuk: Modul 03 · Keperluan PRD: `FR-02`

## 1. Tujuan
Membolehkan pentadbir mengurus senarai aplikasi staging, demo awam, dan lab tools (`LabApp`) serta katalog `TechStack` dengan Full CRUD, pagination, penapis kategori/visibility, kawalan susunan `sort_order`, serta `access_passcode` untuk demo klien.

## 2. Data (Migration & Model)
- Jadual `lab_apps` (Tiada `user_id`):
  - `id`, `name` (string 100), `slug` (string 80, unik), `url` (string 255), `category` (enum: `public_demo`, `client_staging`, `internal_tool`), `visibility` (enum: `public`, `client_private`, `internal`), `access_passcode` (string 255, nullable — hash jika diisi), `description` (text, nullable), `tech_stack` (json, nullable), `sort_order` (integer), `is_active` (boolean), `timestamps`.
- Jadual `tech_stacks` (Tiada `user_id`):
  - `id`, `name` (string 80, unik), `category` (enum: `backend`, `frontend`, `database`, `devops_tools`), `sort_order` (integer), `timestamps`.

## 3. Logik & UI (`LabAppManager.php` & `TechStackManager.php`)
- Route: `GET /admin/apps` (`LabAppManager::class`, pagination 10, butang aksi ikon sahaja) dan `GET /admin/tech-stacks` (`TechStackManager::class`, pagination 20).
- Jika `visibility === 'client_private'`, `access_passcode` wajib diisi semasa mencipta rekod baharu dan disimpan menggunakan `Hash::make()`.
- Pilihan `Tech Stack` dalam modal `LabAppManager` diambil terus daripada jadual `tech_stacks`.

## 4. Ujian & Seeder
- `LabAppManagerTest` & `TechStackManagerTest`: Full CRUD, hashing `access_passcode`, `sort_order`, Confirmation Modal delete, serta idempotensi `LabAppSeeder` (5 servis) & `TechStackSeeder` (28 skill).

## 5. Acceptance Criteria
- [x] Pentadbir boleh melakukan Full CRUD pada aplikasi & tech stack serta menetapkan `client_private` passcode.
- [x] `LabAppSeeder` & `TechStackSeeder` selamat dijalankan berulang kali dan lulus Quality Gates.
