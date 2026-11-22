# Modul 03: Public Lab Hub & Built-in HTTP Health Check
> Status: ✅ Siap · Dikemas kini 22 November 2026
- Bergantung pada: Modul 01, 02 · Menyediakan untuk: Go-Live · Keperluan PRD: `FR-03`

## 1. Tujuan
Menyediakan halaman utama `https://mylabcore.com/` yang memaparkan direktori projek awam berserta badge status langsung (`● LIVE XXms` / `● DOWN` / `● ACTIVE`) daripada **Built-in HTTP Health Check**, menyokong kunci akses demo klien (`client_private`), `Load More` (> 12 kad), serta memaparkan seksyen `Internal Services (Admin Only)` dan butang `Console` hanya apabila pentadbir sedang log masuk.

## 2. Data (Migration & Model)
- Jadual `uptime_snapshots`:
  - `id`, `lab_app_id` (FK `lab_apps.id`, `cascadeOnDelete`), `status` (enum: `up`, `down`, `maintenance`, `unknown`), `latency_ms` (integer, nullable), `uptime_24h` (decimal 5,2, nullable), `checked_at` (timestamp), `timestamps`.
  - Indeks: `['lab_app_id', 'checked_at']`.

## 3. Logik (`HealthCheckService.php` & `PublicLabPortal.php`)
- **`HealthCheckService::checkAll(): int`**:
  - Mengambil semua `LabApp` yang `is_active = true`, memanggil `Http::timeout(4)->get($app->url)`, mengukur `latency_ms`, dan menyimpan snapshot (`up` bagi 2xx/3xx/401/403; `down` bagi 5xx/timeout/ralat).
- **Artisan Command & Scheduler (`app/Console/Commands/CheckLabHealth.php`):**
  - `php artisan lab:check-health` dijadualkan setiap **5 minit** dalam `routes/console.php`.
- **Passcode Klien (`PublicLabPortal::unlockApp()`):**
  - Terhad `RateLimiter` (`10/min`). Jika `Hash::check($passcode, $app->access_passcode)` berjaya, simpan ID aplikasi dalam sesi `unlocked_lab_apps`.

## 4. UI / API
- Route: `GET /` (`PublicLabPortal::class`).
- Responsif penuh: 1 lajur (mobile), 2 lajur (tablet), 3 lajur (laptop), 4 lajur (monitor besar) dengan saiz kad seragam dan navbar mobile yang kemas.

## 5. Acceptance Criteria
- [x] Halaman `/` memaparkan status `LIVE / DOWN` daripada `uptime_snapshots` dengan pantas tanpa menyekat muatan halaman.
- [x] Sekatan `internal`, butang `Console` (`@auth`), `Load More`, & passcode `client_private` berfungsi serta semua Quality Gates lulus.
