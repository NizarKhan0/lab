# 📐 Rajah Sistem — MyLabCore (`mylabcore.com`)

## 1. ERD (Mermaid)
```mermaid
erDiagram
    LAB_SETTINGS {
        bigint id PK
        string site_title
        string tagline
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

## 2. Aliran Semakan Kesihatan (`lab:check-health`)
```text
[Laravel Scheduler (5 min)] --> [HealthCheckService] --(HTTP GET 4s timeout)--> [Setiap App Aktif]
                                         |
                +--(2xx/3xx/401/403)-----+-------------(5xx / Timeout / Gagal)--+
                v                                                               v
   [Simpan uptime_snapshots: up + ms]                             [Simpan uptime_snapshots: down]
```

## 3. DFD Aras 0 & 4. Sitemap Matriks Akses
```text
[Pelawat / Klien] --(Layari Demo / Passcode)--> ( 0. MYLABCORE ) <--(Probe HTTP)-- [HealthCheckService]
[Admin]           --(CRUD Apps, Tech & Settings)-> ( 0. MYLABCORE )
```

| Laman | Route | Pelawat Awam | Klien (Passcode Sah) | Admin (`auth`, `verified`) |
| :--- | :--- | :---: | :---: | :---: |
| Portal Awam (`public`) | `/` | ✓ Benar | ✓ Benar | ✓ Benar |
| Demo Klien (`client_private`) | `/` (Modal Passcode) | Terkunci | ✓ URL Terbuka | ✓ URL Terbuka |
| Servis Dalaman (`internal`) | `/` (`Internal Services`) | Tersembunyi | Tersembunyi | ✓ Benar |
| Log Masuk Admin | `/sys-console/login` | ✓ Benar | ✓ Benar | Redirect `/dashboard` |
| Pendaftaran | `/register` | 404 (Dimatikan) | 404 (Dimatikan) | 404 (Dimatikan) |
| Dashboard & Pengurusan Lab | `/dashboard`, `/admin/*` | 302 Login | 302 Login | ✓ Penuh |
