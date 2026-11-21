# 🛠️ PELAN SESI PEMBINAAN — MyLabCore (`mylabcore.com`)

| Sesi | Modul / Fasa | Bergantung Pada | Siap Bila |
| :--- | :--- | :--- | :--- |
| Sesi 1 | Modul 01: Auth, Lab Settings & Dashboard (`01_auth_settings.md`) | Tiada | Semua Acceptance Criteria 01 & Quality Gates lulus |
| Sesi 2 | Modul 02: Staging & Lab Apps Manager (`02_lab_apps_manager.md`) | Modul 01 | Semua Acceptance Criteria 02 & `LabAppSeeder` 2x lulus |
| Sesi 3 | Modul 03: Public Portal & Uptime Kuma Sync (`03_public_portal_uptime.md`) | Modul 01, 02 | Semua Acceptance Criteria 03 & `Http::fake` Uptime test lulus |
| Sesi Akhir | Docker Deploy (`port 9003`) & Cloudflare Tunnel (`mylabcore.com`) | Modul 01–03 | Kontena hidup & `https://mylabcore.com` paparkan status Uptime Kuma |

## Prompt Setiap Sesi (Salin & Gantikan Nama Modul)
```text
Baca @AGENT.md, @docs/STATUS.md, @docs/PRD.md dan @docs/ARCHITECTURE.md.
Hari ini kita bina SATU modul sahaja: @docs/modules/01_auth_settings.md.
Patuhi AGENT.md: 100% UI Bahasa Inggeris, tiada user_id pada jadual lab, tema Cyberpunk Dark Lab HUD (Light & Dark), trustProxies untuk Cloudflare Tunnel, dan Quality Gates (`npm run build`, `composer lint:check`, `composer types:check`, `php artisan test`).
Sebelum tulis kod: senaraikan fail yang akan dicipta/diubah & tunggu kelulusan saya.
Selepas siap: tunjuk keputusan Quality Gates serta kemas kini `docs/STATUS.md` dan `docs/ARCHITECTURE.md`.
```

## Senarai Semak Go-Live (`mylabcore.com`)
- [ ] `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://mylabcore.com`, `APP_PORT=9003`
- [ ] `UPTIME_KUMA_URL=http://host.docker.internal:3001` (atau `https://uptime.mylabcore.com`) & `UPTIME_KUMA_SLUG=status`
- [ ] Scheduler cron / kontena scheduler menjalankan `php artisan schedule:run` setiap minit (untuk `lab:sync-uptime`)
- [ ] Cloudflare Tunnel `mylabcore.com` ditukar daripada `http://localhost:80` kepada `http://localhost:9003`
- [ ] Akaun admin ditukar kata laluan & diaktifkan 2FA / Passkey
