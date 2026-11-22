# 🛠️ PELAN SESI PEMBINAAN — MyLabCore (`mylabcore.com`)

| Sesi | Modul / Fasa | Bergantung Pada | Status |
| :--- | :--- | :--- | :---: |
| Sesi 1 | Modul 01: Auth, Lab Settings & Dashboard (`01_auth_settings.md`) | Tiada | ✅ Siap |
| Sesi 2 | Modul 02: Staging & Lab Apps Manager & Tech Stacks (`02_lab_apps_manager.md`) | Modul 01 | ✅ Siap |
| Sesi 3 | Modul 03: Public Portal & Built-in Health Check (`03_public_portal_uptime.md`) | Modul 01, 02 | ✅ Siap |
| Sesi Akhir | Docker Deploy (`port 9003`) & Cloudflare Tunnel (`mylabcore.com`) | Modul 01–03 | ✅ Fail Docker Siap |

## Senarai Semak Go-Live (`mylabcore.com`)
- [x] `Dockerfile`, `docker-compose.yml` (`APP_PORT=9003`), `docker/entrypoint.sh`, & `.dockerignore` disediakan
- [x] Kontena `scheduler` menjalankan `php artisan schedule:work` untuk `lab:check-health` setiap 5 minit
- [ ] Di `server-mingyue`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://mylabcore.com`, `APP_PORT=9003`
- [ ] Cloudflare Tunnel `mylabcore.com` dihalakan ke `http://localhost:9003`
- [ ] Akaun admin ditukar kata laluan & diaktifkan 2FA / Passkey
