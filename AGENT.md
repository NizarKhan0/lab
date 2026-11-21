# 🤖 AGENT RULES & BOUNDARIES: MyLabCore (`mylabcore.com`)
> Baca SEPENUHNYA sebelum menulis kod. Dicipta: 22 November 2026 (Fasa Blueprint).
> Kod ialah kebenaran: jika kod & dokumen bercanggah, semak kod, kemudian kemas kini dokumen.
> Jika permintaan bercanggah dengan fail ini: BERHENTI, tanya, kemudian KEMAS KINI peraturan ini.

## 1. Project Context
- Projek Laravel 13 ini menggunakan **Official Laravel Livewire Starter Kit** (`C:\laragon\www\z\mylabcore`).
- Produk: **MyLabCore** — Self-Hosted Staging Hub, Lab Directory & Uptime Kuma Status Portal (`https://mylabcore.com/`).
- Rujukan: `docs/PRD.md` · `docs/ARCHITECTURE.md` · `docs/modules/01..03.md` · `docs/STATUS.md` · `docs/BUILD_PLAN.md` · `docs/diagrams.md`

## 2. Technical Stack Lock (DILARANG UBAH)
- Bahasa & framework: PHP 8.4 + Laravel 13.x (`declare(strict_types=1);` wajib dalam semua fail PHP).
- UI & styling: Pure Livewire v4 + Flux UI + Alpine.js sedia ada dalam Livewire + Pure Tailwind CSS v4 (`@import "tailwindcss";` dalam `resources/css/app.css`).
- Database: MySQL 8.0+ (InnoDB) · Dokumentasi rasmi: https://laravel.com/docs/13.x (guna sintaks TERKINI).
- DILARANG pakej / library tambahan: Filament, Inertia, Vue, React, Bootstrap, jQuery, atau Moment.js tanpa izin eksplisit.

## 3. UI Language & Theme Policy
- **Bahasa UI Web:** SEMUA tajuk, navigasi, label borang, teks butang, modal, dan toast WAJIB **100% Bahasa Inggeris profesional**.
- **Tema Awam & Admin:** Cyberpunk / Dark Lab HUD (`#06070B` / `#0A0D16` dengan aksen `cyan` / `emerald` / `amber` / `rose`) bersama sokongan **Light & Dark Mode** (`$flux.appearance`, lalai `dark`).
- **Auth Layout:** Dikunci ke mod gelap (`dark`) + `h-dvh overflow-hidden` tanpa scrollbar serta `<meta name="robots" content="noindex, nofollow" />`.

## 4. Mandatory Full CRUD, Modals & Responsive UX
- Setiap modul Admin WAJIB mempunyai:
  1. Create & Update: Modal borang reaktif pantas tanpa reload.
  2. Read: Kad ringkasan KPI & Jadual/Grid kemas berserta urutan `sort_order`.
  3. Delete: Butang Delete berserta Confirmation Modal keselamatan yang menyatakan kesan pemadaman.
- **Nested Modals:** JANGAN letak `position: fixed; inset: 0;` di dalam `<flux:modal>`. Guna elemen native top-layer `<dialog>` dengan `.showModal()` jika ada dialog bertingkat.
- **Responsiveness:** Semua halaman awam WAJIB kemas pada mobile (`375px`), tablet (`768px`), dan desktop (`1280px+`) tanpa horizontal overflow.

## 5. Single-Owner Architecture, Roles & Security
- Sistem ini adalah Portal Home Lab milik seorang pentadbir sahaja (**Nizar Khan**).
- DILARANG meletakkan lajur `user_id` pada jadual `lab_settings`, `lab_apps`, atau `uptime_snapshots`.
- Semua halaman Admin WAJIB menggunakan layout sidebar Starter Kit dan dilindungi middleware `['auth', 'verified']`.
- Laluan Auth menggunakan prefix `sys-console` (`/sys-console/login`; pendaftaran awam `/register` dimatikan).
- Aplikasi berstatus `client_private` WAJIB dilindungi dengan `access_passcode` (disimpan sebagai hash atau dibandingkan dengan `Hash::check`) serta rate limit (`throttle:10,1`). Aplikasi `internal` hanya dipaparkan kepada admin yang log masuk.
- `$middleware->trustProxies(at: '*');` WAJIB aktif dalam `bootstrap/app.php` untuk Cloudflare Tunnel HTTPS.

## 6. Performance & Uptime Kuma Integration
- Jangan ping setiap subdomain secara langsung pada setiap muatan halaman awam!
- Status `Live / Down` ditarik daripada **Uptime Kuma Status Page API** (`UPTIME_KUMA_URL`) oleh Laravel Scheduler (`lab:sync-uptime` setiap 5 minit) dan disimpan dalam jadual `uptime_snapshots` + `Cache`.
- Jika `UPTIME_KUMA_URL` kosong atau gagal dicapai -> Smart Fallback: kekalkan snapshot terakhir atau paparkan status `unknown` (tiada crash).

## 7. Configuration & Docker
- Pemboleh ubah persekitaran daripada `.env`: `APP_URL=https://mylabcore.com`, `APP_PORT=9003`, `UPTIME_KUMA_URL`, `UPTIME_KUMA_SLUG`.
- Docker produksi menggunakan port `9003` (`${APP_PORT:-9003}:80`) supaya tidak bertembung dengan `jana-prompt` (`9001`) dan `folio-app` (`9002`).

## 8. Guardrails
- DILARANG jalankan `composer require`, `npm install`, `migrate:fresh`, `db:wipe`, `git reset`, atau `git checkout` tanpa izin eksplisit.
- Semua seeder (`LabSettingSeeder`, `LabAppSeeder`) WAJIB idempotent (`updateOrCreate` / `firstOrCreate`).

## 9. SOP Kerja (4 Lapisan)
1. Baca `AGENT.md` + `docs/STATUS.md` + `docs/ARCHITECTURE.md` + nota modul.
2. Senaraikan fail yang akan dicipta/diubah; tunggu kelulusan pemilik.
3. Bina: Migration & Model -> Service (`UptimeKumaSyncService`) -> Livewire & Blade -> Seeder & Feature Test.

## 10. Quality Gates
- Selepas setiap perubahan kod atau seeder, WAJIB jalankan dan lulus:
  1. `npm run build`
  2. `composer lint:check` (`pint --parallel --test`)
  3. `composer types:check` (`phpstan analyse`)
  4. `php artisan test` (`phpunit`)
