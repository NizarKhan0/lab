# 🛠️ PELAN SESI PEMBINAAN — MyLabCore (`mylabcore.com`)

| Sesi | Modul / Fasa | Bergantung Pada | Status |
| :--- | :--- | :--- | :---: |
| Sesi 1 | Modul 01: Auth, Lab Settings & Dashboard (`01_auth_settings.md`) | Tiada | ✅ Siap |
| Sesi 2 | Modul 02: Staging & Lab Apps Manager & Tech Stacks (`02_lab_apps_manager.md`) | Modul 01 | ✅ Siap |
| Sesi 3 | Modul 03: Public Portal & Built-in Health Check (`03_public_portal_uptime.md`) | Modul 01, 02 | ✅ Siap |
| Sesi Akhir | Docker Deploy (`/opt/lab`, port `9003`) & Cloudflare Tunnel (`mylabcore.com`) | Modul 01–03 | ✅ Deployed |

## Senarai Semak & Nota Deploy Docker (`server-mingyue`)
- [x] `Dockerfile`, `docker-compose.yml` (`APP_PORT=9003`), `docker/entrypoint.sh`, & `.dockerignore` disediakan
- [x] Kontena `mylabcore_scheduler` menjalankan `php artisan schedule:work` untuk `lab:check-health` setiap 5 minit
- [x] Lokasi server: `/opt/lab` dengan `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://mylabcore.com`, `APP_PORT=9003`
- [x] Cloudflare Tunnel `mylabcore.com` dihalakan ke `http://localhost:9003`

### Nota Penting Troubleshooting Docker
1. **Penjanaan `APP_KEY`:** Fail `.env` dikecualikan daripada imej melalui `.dockerignore` (dimuatkan melalui `env_file` sahaja). Jangan guna `key:generate --force` terus ke `/var/www/html/.env`; jana guna `docker compose exec -T app php artisan key:generate --show`, masukkan ke `/opt/lab/.env`, kemudian jalankan `docker compose up -d --force-recreate`.
2. **Urutan `migrate` & `db:seed`:** Selepas `docker compose up -d`, pastikan `docker compose exec app php artisan migrate --force` selesai sebelum menjalankan `db:seed --force` & `lab:check-health`.
3. **Resend / SMTP `MAIL_FROM_ADDRESS`:** Pastikan `MAIL_FROM_ADDRESS` menggunakan domain yang telah disahkan di Resend (cth: `no-reply@nizarkhan.dev` atau sahkan `mylabcore.com` di `https://resend.com/domains`) bagi mengelakkan ralat `550` semasa pengesahan emel di `/settings/profile`.
