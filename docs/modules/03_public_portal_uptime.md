# Modul 03: Public Lab Hub & Uptime Kuma Sync
> Status: ✅ Siap · Dikemas kini 22 November 2026
- Bergantung pada: Modul 01, 02 · Menyediakan untuk: Go-Live · Keperluan PRD: `FR-03`

## 1. Tujuan
Menyediakan halaman utama `https://mylabcore.com/` yang memaparkan direktori projek awam berserta badge status langsung (`● Live` / `● Down` + *latency ms*) daripada **Uptime Kuma**, menyokong kunci akses demo klien (`client_private`), serta memaparkan seksyen tools dalaman (`internal`) hanya apabila pentadbir sedang log masuk.

## 2. Data (Migration & Model)
- Jadual `uptime_snapshots`:
  - `id`, `lab_app_id` (FK `lab_apps.id`, `cascadeOnDelete`), `monitor_id` (string 40, nullable), `status` (enum: `up`, `down`, `maintenance`, `unknown`, default: `unknown`), `latency_ms` (integer, nullable), `uptime_24h` (decimal 5,2, nullable), `checked_at` (timestamp), `timestamps`.
  - Indeks: `['lab_app_id', 'checked_at']`.

## 3. Logik (`UptimeKumaSyncService.php` & `PublicLabPortal.php`)
- **`UptimeKumaSyncService::syncAll(): int`**:
  1. Baca `uptime_kuma_url` & `uptime_kuma_slug` daripada `LabSetting::current()` (atau `.env`).
  2. Panggil `GET {url}/api/status-page/{slug}` dan `GET {url}/api/status-page/heartbeat/{slug}` menggunakan `Http::timeout(5)`.
  3. Padankan monitor ID dengan `LabApp::$uptime_kuma_monitor_id` (atau padanan URL) dan kemas kini `uptime_snapshots` (`up`/`down`/`maintenance`, `latency_ms`, `uptime_24h`, `checked_at`).
  4. Jika URL kosong atau panggilan gagal -> Smart Fallback (rekod log amaran, jangan crash).
- **Artisan Command & Scheduler (`app/Console/Commands/SyncUptimeKuma.php`):**
  - `php artisan lab:sync-uptime` dijadualkan setiap **5 minit** dalam `routes/console.php`.
- **Passcode Klien (`PublicLabPortal::unlockApp()`):**
  - Terhad `RateLimiter` (`10/min`). Jika `Hash::check($passcode, $app->access_passcode)` berjaya, simpan ID aplikasi dalam sesi `unlocked_lab_apps` supaya pautan demo dibuka untuk sesi tersebut.

## 4. UI / API
- Route: `GET /` (`PublicLabPortal::class`).
- Ciri UI: Navbar + butang toggle Light/Dark + penapis kategori + kad status neon (`● Live 14ms` / `● Down`) + modal masukkan Passcode untuk kad `client_private`.

### 4a. Senarai Skrin
| Skrin / Modal | Route | Siapa | Elemen Utama | Tindakan |
| :--- | :--- | :--- | :--- | :--- |
| Public Lab Hub | `/` | Awam / Klien / Admin | Header status keseluruhan, grid kad aplikasi awam, badge Uptime Kuma, seksyen `Internal` (admin sahaja) | Tapis Kategori, Buka Demo, Masukkan Passcode |
| Modal Unlock Demo | — (Modal) | Klien | Input passcode untuk aplikasi `client_private` | Unlock & Launch |

### 4b. Wireframe Ringkas (`/`)
```text
+------------------------------------------------------------------------+
| [MLC] MYLABCORE       [All] [Public Demos] [Client Staging]       [☀]  |
|------------------------------------------------------------------------|
| SELF-HOSTED STAGING LAB // 3 LIVE · 0 DOWN · SYNCED 2M AGO             |
|------------------------------------------------------------------------|
| [● LIVE 18ms] Kilat AI         [● LIVE 12ms] Nizar Khan Portfolio      |
| kilat.mylabcore.com            nizarkhan.dev                           |
| [Launch Demo ->]               [Visit Site ->]                         |
|------------------------------------------------------------------------|
| [🔒 CLIENT PRIVATE] LPPKN Staging                                      |
| lppkn.mylabcore.com            [ Enter Passcode to Unlock ]            |
+------------------------------------------------------------------------+
```

## 5. Ujian & Seeder
- `PublicLabPortalTest`:
  - Pelawat awam nampak kad `public` dan kad `client_private` (URL tersembunyi), tetapi **tidak nampak** kad `internal`.
  - Admin yang log masuk nampak kad `internal`.
  - Passcode betul membuka URL `client_private`; passcode salah ditolak dengan ralat validasi.
  - `UptimeKumaSyncService` menggunakan `Http::fake()` mengemas kini `uptime_snapshots` dengan betul dan tidak crash apabila Uptime Kuma gagal.

## 6. Acceptance Criteria
- [x] Halaman `/` memaparkan status `Live / Down` daripada `uptime_snapshots` dengan pantas tanpa menyekat muatan halaman.
- [x] Sekatan `internal` & passcode `client_private` berfungsi dan semua Quality Gates lulus.
