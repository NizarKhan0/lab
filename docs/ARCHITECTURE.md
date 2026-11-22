# 🏛️ MyLabCore — Master Architecture (`mylabcore.com`)
> Dicipta: 22 November 2026 · Status: Blueprint Diluluskan · Kod ialah kebenaran.

## 0. Kamus Placeholder
| Placeholder | Nilai |
| :--- | :--- |
| `NAMA_PRODUK` | MyLabCore |
| `NAMA_KOD` | `mylabcore` |
| `STACK` | PHP 8.4 + Laravel 13 + Livewire 4 + Flux UI + Alpine.js + Tailwind CSS v4 + MySQL 8 |
| `BAHASA_UI` | 100% Bahasa Inggeris Profesional |
| `TENANCY` | Single-Owner (Tiada `user_id` pada jadual domain) |
| `ENTITI` | `LabSetting`, `LabApp`, `UptimeSnapshot`, `TechStack` |

## 1. Technical Overview
- **Base:** Official Laravel 13 Livewire Starter Kit (`auth`, `2FA`, `Passkeys`, `Settings`, Sidebar Layout).
- **Database:** MySQL 8.0+ (InnoDB) — 4 Jadual Teras tanpa `user_id` dalam 1 migration bersepadu (`2026_11_22_000001_create_lab_tables.php`).
- **Health Check:** Menggunakan `HealthCheckService` terbina dalam (`php artisan lab:check-health` setiap 5 minit melalui Laravel Scheduler) tanpa kebergantungan Uptime Kuma luaran.

## 2. ERD
```mermaid
erDiagram
    LAB_SETTINGS {
        bigint id PK
        string site_title
        string tagline
        text description
        string logo_path
        string favicon_path
        timestamp last_synced_at
    }
    LAB_APPS {
        bigint id PK
        string name
        string slug UK
        string url
        enum category
        enum visibility
        string access_passcode
        json tech_stack
        int sort_order
        boolean is_active
    }
    UPTIME_SNAPSHOTS {
        bigint id PK
        bigint lab_app_id FK
        enum status
        int latency_ms
        float uptime_24h
        timestamp checked_at
    }
    TECH_STACKS {
        bigint id PK
        string name UK
        enum category
        int sort_order
    }
    LAB_APPS ||--o| UPTIME_SNAPSHOTS : tracks
```

## 3. Kamus Data (4 Standalone Core Tables)
| Jadual | Tujuan | Medan Utama | Indeks |
| :--- | :--- | :--- | :--- |
| `lab_settings` | Rekod tunggal (`id = 1`) konfigurasi portal & penjenamaan | `site_title`, `tagline`, `description`, `logo_path`, `favicon_path`, `last_synced_at` | Primary `id` |
| `lab_apps` | Senarai servis, projek demo & staging | `name`, `slug` (unik), `url`, `category` (`public_demo`/`client_staging`/`internal_tool`), `visibility` (`public`/`client_private`/`internal`), `access_passcode` (nullable), `description`, `tech_stack` (JSON), `sort_order`, `is_active` | `[visibility, is_active, sort_order]` |
| `uptime_snapshots` | Cache status terkini setiap aplikasi | `lab_app_id` (FK `lab_apps.id`, cascadeOnDelete), `status` (`up`/`down`/`maintenance`/`unknown`), `latency_ms` (nullable), `uptime_24h` (nullable), `checked_at` | `[lab_app_id, checked_at]` |
| `tech_stacks` | Katalog tech stack / kemahiran boleh guna semula | `name` (unik), `category` (`backend`/`frontend`/`database`/`devops_tools`), `sort_order` | `[category, sort_order]` |

## 4. Business Rules & SOP
1. **Singleton Settings:** `LabSetting::current()` sentiasa memanggil `firstOrCreate(['id' => 1], [...])`. Logo & favicon tersimpan di `storage/app/public/branding`.
2. **Pengasingan Visibility:**
   - Pelawat biasa di `/` hanya menerima rekod `is_active = true` dengan `visibility IN ('public', 'client_private')`. Rekod `client_private` menyembunyikan URL sebenar sehingga passcode disahkan dalam sesi.
   - Rekod `internal` hanya dipaparkan di bawah seksyen `Internal Services (Admin Only)` apabila pentadbir sedang log masuk (`auth()->check()`).
3. **Built-in HTTP Health Check:** `HealthCheckService::checkAll()` membuat `Http::timeout(4)->get($app->url)` ke semua aplikasi aktif dan merekod `up` / `down` + `latency_ms` ke `uptime_snapshots`.
4. **Reverse Proxy & Docker Port:** `$middleware->trustProxies(at: '*');` wajib dalam `bootstrap/app.php`. Port Docker ialah `9003` (`${APP_PORT:-9003}:80`) bersama servis `scheduler` (`php artisan schedule:work`).

## 5. Peta Laluan (`routes/web.php`)
- `GET /` → `App\Livewire\PublicLabPortal::class` (`name('home')`) ✅
- `GET /sys-console/login` → Laluan Fortify (prefix `sys-console`; `/register` & `/sys-console/register` dimatikan) ✅
- `GET /dashboard` → Ringkasan KPI (`Total Apps`, `Live`, `Down`, `Client Private`) ✅
- `GET /admin/apps` → `App\Livewire\Admin\LabAppManager::class` (`name('admin.apps')`) ✅
- `GET /admin/tech-stacks` → `App\Livewire\Admin\TechStackManager::class` (`name('admin.tech-stacks')`) ✅
- `GET /admin/settings` → `App\Livewire\Admin\LabSettingsEditor::class` (`name('admin.settings')`) ✅
- `/settings/*` → Tetapan akaun Starter Kit (`Profile`, `Password`, `2FA`, `Passkeys`) ✅

## 6. Verification & Quality Gates
- `npm run build` · `composer lint:check` · `composer types:check` · `php artisan test`
