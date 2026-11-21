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
| `ENTITI` | `LabSetting`, `LabApp`, `UptimeSnapshot` |

## 1. Technical Overview
- **Base:** Official Laravel 13 Livewire Starter Kit (`auth`, `2FA`, `Passkeys`, `Settings`, Sidebar Layout).
- **Database:** MySQL 8.0+ (InnoDB) — 3 Jadual Teras tanpa `user_id`.
- **Integrasi:** Menarik status langsung daripada kontena **Uptime Kuma** (`http://host.docker.internal:3001` atau `https://uptime.mylabcore.com`) melalui endpoint Status Page API (`/api/status-page/{slug}` & `/api/status-page/heartbeat/{slug}`).

## 2. ERD
```mermaid
erDiagram
    LAB_SETTINGS {
        bigint id PK
        string site_title
        string tagline
        string uptime_kuma_url
        string uptime_kuma_slug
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
        string uptime_kuma_monitor_id
        int sort_order
        boolean is_active
    }
    UPTIME_SNAPSHOTS {
        bigint id PK
        bigint lab_app_id FK
        string monitor_id
        enum status
        int latency_ms
        float uptime_24h
        timestamp checked_at
    }
    LAB_APPS ||--o| UPTIME_SNAPSHOTS : tracks
```

## 3. Kamus Data (3 Standalone Core Tables)
| Jadual | Tujuan | Medan Utama | Indeks |
| :--- | :--- | :--- | :--- |
| `lab_settings` | Rekod tunggal (`id = 1`) konfigurasi portal & Uptime Kuma | `site_title`, `tagline`, `description`, `uptime_kuma_url`, `uptime_kuma_slug`, `last_synced_at` | Primary `id` |
| `lab_apps` | Senarai servis, projek demo & staging | `name`, `slug` (unik), `url`, `category` (`public_demo`/`client_staging`/`internal_tool`), `visibility` (`public`/`client_private`/`internal`), `access_passcode` (nullable), `description`, `tech_stack` (JSON), `uptime_kuma_monitor_id` (nullable), `sort_order`, `is_active` | `[visibility, is_active, sort_order]` |
| `uptime_snapshots` | Cache status terkini setiap aplikasi | `lab_app_id` (FK `lab_apps.id`, cascadeOnDelete), `monitor_id`, `status` (`up`/`down`/`maintenance`/`unknown`), `latency_ms` (nullable), `uptime_24h` (nullable), `checked_at` | `[lab_app_id, checked_at]` |

## 4. Business Rules & SOP
1. **Singleton Settings:** `LabSetting::current()` sentiasa memanggil `firstOrCreate(['id' => 1], [...])`.
2. **Pengasingan Visibility:**
   - Pelawat biasa di `/` hanya menerima rekod `is_active = true` dengan `visibility IN ('public', 'client_private')`. Rekod `client_private` menyembunyikan URL sebenar sehingga passcode disahkan dalam sesi.
   - Rekod `internal` hanya dipaparkan apabila pentadbir sedang log masuk (`auth()->check()`).
3. **Smart Fallback Uptime Kuma:** Jika `uptime_kuma_url` kosong atau gagal dicapai dalam `UptimeKumaSyncService`, sistem tidak crash — snapshot sedia ada dikekalkan atau berstatus `unknown`.
4. **Reverse Proxy & Docker Port:** `$middleware->trustProxies(at: '*');` wajib dalam `bootstrap/app.php`. Port Docker ialah `9003` (`${APP_PORT:-9003}:80`).

## 5. Peta Laluan (`routes/web.php`)
- `GET /` → `welcome` (sementara; akan digantikan oleh `App\Livewire\PublicLabPortal::class` pada Modul 03) (`name('home')`)
- `GET /sys-console/login` → Laluan Fortify (prefix `sys-console`; `/register` & `/sys-console/register` dimatikan)
- `GET /dashboard` → Ringkasan KPI (`Total Apps`, `Live`, `Down`, `Client Private`) (bernilai `0` sehingga Modul 02 dibina)
- `GET /admin/settings` → `App\Livewire\Admin\LabSettingsEditor::class` (`name('admin.settings')`) ✅
- `GET /admin/apps` → `App\Livewire\Admin\LabAppManager::class` (`name('admin.apps')`) *(Modul 02)*
- `/settings/*` → Tetapan akaun Starter Kit (`Profile`, `Password`, `2FA`, `Passkeys`) ✅

## 6. Verification & Quality Gates
- `npm run build` · `composer lint:check` · `composer types:check` · `php artisan test`
