# 📋 PRD — MyLabCore (`mylabcore.com`)
> Versi 1.1 · 22 November 2026 · Pemilik: Nizar Khan · Status: Siap & Sedia Go-Live

## 1. Ringkasan
- **Masalah:** Pelbagai aplikasi staging, projek demo, dan servis self-hosted berjalan di bawah subdomain `*.mylabcore.com` (seperti `kilat.mylabcore.com`, `lppkn.mylabcore.com`, `bentopdf.mylabcore.com`, `mt.mylabcore.com`), tetapi halaman utama `https://mylabcore.com/` masih statik dan sukar dikemas kini tanpa edit kod manual. Selain itu, demo projek klien memerlukan kawalan akses *private*.
- **Penyelesaian:** Portal **Staging Hub & Lab Directory** berasaskan Laravel 13 + Livewire 4 yang memaparkan aplikasi awam dengan status `LIVE + ms / DOWN` daripada **Built-in HTTP Health Check**, menyokong akses berkod laluan (*passcode*) untuk demo klien, serta mengasingkan servis dalaman untuk admin sahaja.
- **Cadangan Nilai:** Menggabungkan pengurusan staging dinamik, katalog *tech stack* boleh guna semula, dan akses demo klien dalam satu pusat arahan yang boleh dipautkan terus daripada portfolio rasmi `https://nizarkhan.dev`.

## 2. Pengguna Sasaran
| Persona | Keperluan Utama | Ciri Paling Penting | Akses |
| :--- | :--- | :--- | :--- |
| **Pelawat / Recruiter** | Lihat projek demo live & kestabilan sistem | Kad aplikasi awam + badge `● LIVE` + latency + tech stack | Awam (`/`) |
| **Klien Demo** | Uji aplikasi staging yang belum dilancarkan umum | Buka kunci kad `client_private` guna kod akses | Awam + Passcode |
| **Pentadbir (Nizar Khan)** | Urus senarai servis, tech stack, logo/favicon & akses dalaman | Admin CRUD + lihat kad `internal` + manual health check | `/dashboard` & `/admin/*` |

## 3. Skop MVP
- **DALAM SKOP:** Auth tunggal (`/sys-console/login`, `/register` dimatikan), tetapan Lab & muat naik Logo/Favicon, Full CRUD aplikasi (`public`, `client_private`, `internal`), Full CRUD `TechStack`, jadual `uptime_snapshots` + `Schedule` command (`lab:check-health` setiap 5 minit), paparan awam responsif Light/Dark (`Load More` > 12 kad), dan sekatan passcode klien.
- **LUAR SKOP:** Pendaftaran pengguna awam, multi-tenant, atau pemantauan CPU/RAM pelayan penuh (cukup semakan kesihatan HTTP & latency).

## 4. Keperluan Fungsian
| ID | Pengguna boleh ... | Modul | Keutamaan | Status |
| :--- | :--- | :---: | :---: | :---: |
| `FR-01` | Log masuk admin, kemas kini tetapan portal, muat naik logo/favicon, jalankan *health check* manual & lihat KPI | 01 | Wajib | ✅ |
| `FR-02` | Tambah, sunting, susun (`sort_order`), pilih `TechStack`, tetapkan visibility (`public`/`client_private`/`internal`), dan padam aplikasi | 02 | Wajib | ✅ |
| `FR-03` | Lihat portal awam dengan status HTTP langsung, buka demo klien dengan passcode & akses servis dalaman bila log masuk | 03 | Wajib | ✅ |

## 5. Keperluan Bukan Fungsian
| Kategori | Keperluan | Pelaksanaan |
| :--- | :--- | :--- |
| **Prestasi** | Muatan halaman awam < 150ms tanpa panggilan HTTP luar secara langsung | Data status dibaca daripada `uptime_snapshots` yang disemak oleh Scheduler setiap 5 minit |
| **Keselamatan** | Servis dalaman (`internal`) tidak bocor kepada pelawat awam; kod klien dilindungi | Tapisan query mengikut `visibility`; `RateLimiter` (`10/min`) pada semakan passcode |
| **SEO & Privasi** | Admin & auth disekat daripada enjin carian | `noindex, nofollow` pada `/sys-console/*` dan `/admin/*` |
| **Bahasa UI** | 100% Bahasa Inggeris profesional | Semua label, status, & modal dalam Bahasa Inggeris |

## 6. Peranan & Kebenaran
| Peranan | Boleh Buat | Tidak Boleh Buat |
| :--- | :--- | :--- |
| **Pelawat Awam** | Lihat kad `public` & buka kad `client_private` jika ada passcode sah | Lihat kad `internal`, butang `Console`, atau akses `/admin/*` |
| **Admin (Nizar Khan)** | Full CRUD aplikasi & tech stack, lihat kad `internal`, ubah tetapan/branding & trigger health check manual | Daftar akaun baharu (`/register` = 404) |

## 7. Metrik Kejayaan & Log Keputusan
- **Metrik:** 0 ralat Pint & PHPStan Level 7 · 100% ujian feature lulus (`Http::fake`) · Paparan responsif 375px–1536px+.
- **Log Keputusan:**
  - `2026-11-22`: Kebergantungan Uptime Kuma dibuang dan digantikan dengan `HealthCheckService` (`lab:check-health`) terbina dalam supaya infrastruktur `server-mingyue` lebih ringan.
  - `2026-11-22`: Port Docker ditetapkan ke `9003` (kerana `9001` = `jana-prompt` dan `9002` = `folio-app`).
