# 📐 Rajah Sistem — MyLabCore (`mylabcore.com`)

## 1. ERD (Mermaid)
```mermaid
erDiagram
    LAB_SETTINGS {
        bigint id PK
        string site_title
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

## 2. Aliran Penyegerakan Uptime Kuma (`lab:sync-uptime`)
```text
[Laravel Scheduler (5 min)] --> [UptimeKumaSyncService] --(HTTP GET Status API)--> [Uptime Kuma :3001]
                                          |
                 +--(Berjaya)-------------+-------------(Gagal / Kosong)--+
                 v                                                       v
    [Simpan uptime_snapshots: up/down + ms]             [Kekalkan snapshot lama / status unknown]
```

## 3. DFD Aras 0 & 4. Sitemap Matriks Akses
```text
[Pelawat / Klien] --(Layari Demo / Passcode)--> ( 0. MYLABCORE ) <--(Sync Status)-- [Uptime Kuma :3001]
[Admin]           --(CRUD Apps & Settings)-----> ( 0. MYLABCORE )
```

| Laman | Route | Pelawat Awam | Klien (Passcode Sah) | Admin (`auth`, `verified`) |
| :--- | :--- | :---: | :---: | :---: |
| Portal Awam (`public`) | `/` | ✓ Benar | ✓ Benar | ✓ Benar |
| Demo Klien (`client_private`) | `/` (Modal Passcode) | Terkunci | ✓ URL Terbuka | ✓ URL Terbuka |
| Tools Dalaman (`internal`) | `/` (Bahagian Admin) | Tersembunyi | Tersembunyi | ✓ Benar |
| Log Masuk Admin | `/sys-console/login` | ✓ Benar | ✓ Benar | Redirect `/dashboard` |
| Pendaftaran | `/register` | 404 (Dimatikan) | 404 (Dimatikan) | 404 (Dimatikan) |
| Dashboard & Pengurusan Lab | `/dashboard`, `/admin/*` | 302 Login | 302 Login | ✓ Penuh |
