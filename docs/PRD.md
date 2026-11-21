# 📋 PRD — MyLabCore (`mylabcore.com`)
> Versi 1.0 · 22 November 2026 · Pemilik: Nizar Khan · Status: Blueprint Diluluskan

## 1. Ringkasan
- **Masalah:** Pelbagai aplikasi staging, projek demo, dan servis self-hosted berjalan di bawah subdomain `*.mylabcore.com` (seperti `kilat.mylabcore.com`, `uptime.mylabcore.com`, `bentopdf.mylabcore.com`, `mt.mylabcore.com`), tetapi halaman utama `https://mylabcore.com/` masih statik dan sukar dikemas kini tanpa edit kod manual. Selain itu, demo projek klien memerlukan kawalan akses *private*.
- **Penyelesaian:** Portal **Staging Hub & Lab Directory** berasaskan Laravel 13 + Livewire 4 yang memaparkan aplikasi awam dengan status `Live / Down` masa nyata daripada **Uptime Kuma API**, menyokong akses berkod laluan (*passcode*) untuk demo klien, serta mengasingkan tools peribadi untuk admin sahaja.
- **Cadangan Nilai:** Menggabungkan pengurusan staging dinamik, integrasi terus dengan Uptime Kuma sedia ada (tanpa *reinvent the wheel*), dan akses demo klien dalam satu pusat arahan yang boleh dipautkan terus daripada portfolio rasmi `https://nizarkhan.dev`.

## 2. Pengguna Sasaran
| Persona | Keperluan Utama | Ciri Paling Penting | Akses |
| :--- | :--- | :--- | :--- |
| **Pelawat / Recruiter** | Lihat projek demo live & kestabilan sistem | Kad aplikasi awam + badge `● Live / Down` + latency | Awam (`/`) |
| **Klien Demo** | Uji aplikasi staging yang belum dilancarkan umum | Buka kunci kad `client_private` guna kod akses | Awam + Passcode |
| **Pentadbir (Nizar Khan)** | Urus senarai servis, susunan & akses tools dalaman | Admin CRUD + lihat kad `internal` + manual sync Uptime | `/dashboard` & `/admin/*` |

## 3. Skop MVP
- **DALAM SKOP:** Auth tunggal (`/sys-console/login`, `/register` dimatikan), tetapan Lab & Uptime Kuma, Full CRUD aplikasi/subdomain (`public`, `client_private`, `internal`), jadual `uptime_snapshots` + `Schedule` command (`lab:sync-uptime` setiap 5 minit), paparan awam responsif Light/Dark, dan sekatan passcode klien.
- **LUAR SKOP:** Enjin ping tersuai penuh menggantikan Uptime Kuma, pendaftaran pengguna awam, multi-tenant, atau pemantauan CPU/RAM pelayan penuh (cukup status HTTP & latency daripada Uptime Kuma).

## 4. Keperluan Fungsian
| ID | Pengguna boleh ... | Modul | Keutamaan | Status |
| :--- | :--- | :---: | :---: | :---: |
| `FR-01` | Log masuk admin, kemas kini tetapan portal & URL Status Page Uptime Kuma serta lihat KPI | 01 | Wajib | ⏳ |
| `FR-02` | Tambah, sunting, susun (`sort_order`), tetapkan visibility (`public`/`client_private`/`internal`), dan padam aplikasi | 02 | Wajib | ⏳ |
| `FR-03` | Lihat portal awam dengan status langsung Uptime Kuma, buka demo klien dengan passcode & akses tools dalaman bila log masuk | 03 | Wajib | ⏳ |

## 5. Keperluan Bukan Fungsian
| Kategori | Keperluan | Pelaksanaan |
| :--- | :--- | :--- |
| **Prestasi** | Muatan halaman awam < 150ms tanpa panggilan HTTP luar secara langsung | Data status dibaca daripada `uptime_snapshots` / `Cache` yang disegerakkan oleh Scheduler |
| **Keselamatan** | Tools dalaman (`internal`) tidak bocor kepada pelawat awam; kod klien dilindungi | Tapisan query mengikut `visibility`; `throttle:10,1` pada semakan passcode |
| **SEO & Privasi** | Halaman awam boleh diindeks atau dikawal; admin & tools dalaman disekat | `noindex` pada `/sys-console/*` dan `/admin/*` |
| **Bahasa UI** | 100% Bahasa Inggeris profesional | Semua label, status, & modal dalam Bahasa Inggeris |

## 6. Peranan & Kebenaran
| Peranan | Boleh Buat | Tidak Boleh Buat |
| :--- | :--- | :--- |
| **Pelawat Awam** | Lihat kad `public` & buka kad `client_private` jika ada passcode sah | Lihat kad `internal` atau akses `/admin/*` |
| **Admin (Nizar Khan)** | Full CRUD semua aplikasi, lihat kad `internal`, ubah tetapan & trigger sync manual | Daftar akaun baharu (`/register` = 404) |

## 7. Metrik Kejayaan & Log Keputusan
- **Metrik:** 0 ralat Pint & PHPStan · 100% ujian feature lulus (`Http::fake` untuk Uptime Kuma API) · Paparan responsif 375px–1280px+.
- **Log Keputusan:**
  - `2026-11-22`: Tidak membina enjin ping dari sifar kerana `uptime-kuma` sudah berjalan pada port `3001`; Laravel menyegerakkan status melalui Uptime Kuma Status Page API.
  - `2026-11-22`: Port Docker ditetapkan ke `9003` (kerana `9001` = `jana-prompt` dan `9002` = `folio-app`).
