# Daftar Pekerjaan Pengembangan MVP

Versi 1.5 | Status: rencana awal | Acuan: PRD v1.7, ARCHITECTURE v1.6, DATABASE v1.5, API_SPEC v1.5, DESIGN_SYSTEM v1.5, AGENTS.md v1.5.

## 1. Aturan eksekusi

- Semua task di bawah belum dikerjakan. Kerjakan satu ID atas instruksi pengguna, bukan seluruh fase sekaligus.
- Baca AGENTS.md dan dokumen terkait; periksa dependency, keputusan terbuka (OD), kondisi repository dan environment sebelum perubahan.
- Status: `[ ]` belum selesai; `[x]` hanya setelah semua kriteria dan pengujian wajib lulus. Catat status parsial/blocked beserta alasan di log; jangan centang.
- Jangan mengubah scope, kontrak, atau aturan bisnis tanpa persetujuan. Sinkronkan dokumen jika keputusan berubah. Jangan commit/push tanpa izin.
- Setiap task mencakup test relevan, review diff, laporan file/perintah/hasil aktual dan penghentian sebelum task berikutnya. Gunakan data sintetis dan DB test terisolasi; jangan menjalankan perintah destruktif tanpa izin.
- Semua UI: bahasa Indonesia, violet #712CF9, tanpa emoji/ikon dekoratif, loading/disabled/request guard, feedback, aksesibilitas dan responsivitas sesuai DESIGN_SYSTEM. Semua mutasi: validasi/otorisasi server dan integritas database. Ketentuan ini berlaku lintas task.

## 2. Skills

| Singkatan | Skill |
|---|---|
| BE | laravel-backend |
| FE | nuxt-frontend |
| DB | database-design |
| UI | ui-design |
| RT | realtime-websocket |
| QA | testing |

Gunakan skill dari `.agents/skills/<nama>/SKILL.md` sesuai kolom. QA berlaku juga pada task lain sesuai risiko.

## 3. Task backlog

Setiap baris memiliki ID, dependency, skill dan kriteria penerimaan spesifik. Referensi FR/AC mengacu PRD; satu AC lintas modul baru dinyatakan terpenuhi setelah seluruh task terkait lulus. Dependency yang belum selesai memblokir task terkait, bukan seluruh backlog.

### Fase 0 — Pemeriksaan dan keputusan

| Status | ID | Dependency | Skill | Pekerjaan dan kriteria penerimaan |
|---|---|---|---|---|
| [x] | PLAN-001 | — | QA | Audit dokumen, skill frontmatter, Git dan versi dokumen lokal; daftar konflik/OD dan usulan penyelesaian; tidak mengubah kode aplikasi. |
| [x] | PLAN-002 | PLAN-001 | BE,FE | Periksa versi PHP, Composer, Node, npm, MySQL, Git, ekstensi dan kapasitas disk; usulkan versi framework kompatibel dan catat hasil aktual; konfirmasi sebelum instalasi. |
| [x] | DEC-001 | PLAN-001 | BE,DB | Selesaikan OD-02/04/05/06 terkait field, wali, privasi, profil, status pendaftaran, password sementara dan pemulihan; dokumentasikan keputusan pengguna. |
| [x] | DEC-002 | PLAN-001 | BE,DB | Selesaikan OD-03/08 terkait keterlambatan, roster, perubahan jadwal dan penutupan sesi; dokumentasikan keputusan pengguna. |
| [x] | DEC-003 | PLAN-001 | BE,DB | Selesaikan OD-09/10: cakupan tagihan, jatuh tempo, masa berlaku dan kuota paket, pengurangan/restorasi kuota, perpanjangan, bukti transfer, kuitansi dan pembatalan; dokumentasikan keputusan pengguna. |
| [x] | DEC-004 | PLAN-001 | UI,QA | Selesaikan OD-01/07: branding sementara/final dan target kapasitas terukur; catat persetujuan. |

### Fase 1 — Fondasi project

| Status | ID | Dependency | Skill | Pekerjaan dan kriteria penerimaan |
|---|---|---|---|---|
| [x] | SETUP-001 | PLAN-002 | BE | Inisialisasi Laravel di backend/ sesuai versi disetujui; artisan dan test bawaan berjalan; dokumen root tidak berubah. |
| [x] | SETUP-002 | PLAN-002 | FE | Inisialisasi Nuxt TypeScript di frontend/; dev server, typecheck dan build berjalan; lockfile disimpan. |
| [x] | SETUP-003 | SETUP-001 | DB,BE | Konfigurasi MySQL dev/test terpisah dan .env.example tanpa rahasia; koneksi dan migration bawaan diverifikasi. |
| [x] | SETUP-004 | SETUP-002 | UI,FE | Tailwind, token warna, font, layout dasar public/admin/student dan komponen tombol/form; build lulus, tidak ada ikon dekoratif. |
| [x] | SETUP-005 | SETUP-001,SETUP-002 | BE,FE | Standar response/error API v1, client API dan runtime config; health check tanpa data sensitif, konfigurasi CSRF/cookie/CORS dev terdokumentasi dan diuji. |
| [x] | SETUP-006 | SETUP-003,SETUP-005 | BE,RT | Pasang Reverb/Echo dan database queue; plugin client-only, worker dan server dapat berjalan; konfigurasi origin dan secret aman; koneksi dasar diuji. |

### Fase 2 — Akun dan akademik

| Status | ID | Dependency | Skill | Pekerjaan dan kriteria penerimaan |
|---|---|---|---|---|
| [ ] | AUTH-001 | SETUP-003,DEC-001 | DB,BE | Migration users/students/registrations sesuai schema; unique email/NIS dan FK; seed admin aman tanpa kredensial tetap; test MySQL. |
| [ ] | AUTH-002 | AUTH-001,SETUP-005 | BE,QA | Sanctum session login/logout/me/password; status akun, role, CSRF, rate limit, password sementara dan revokasi session diuji (AC-02/03/10). |
| [ ] | AUTH-003 | AUTH-002,SETUP-004 | FE,UI | Login, middleware role, logout dan ubah password; error/redirect, loading, akses mobile; tidak menyimpan token rahasia di localStorage. |
| [ ] | ACADEMIC-001 | AUTH-001,DEC-003 | DB,BE | Migration programs, subjects, program_subjects, classes, enrollments, class_students, schedules mengikuti urutan DATABASE; constraint dan index diuji. |
| [ ] | ACADEMIC-002 | ACADEMIC-001,AUTH-002 | BE | API program, subject, relasi dan kelas; validasi billing type, harga, paket, publikasi dan status; history tidak hilang (AC-04/18). |
| [ ] | ACADEMIC-003 | ACADEMIC-002 | BE,DB | API enrollment, membership dan jadwal; multi-kelas tanpa duplikasi, konsistensi program dan kelas, penonaktifan mempertahankan histori. |
| [ ] | ACADEMIC-004 | ACADEMIC-003,AUTH-003 | FE,UI | Halaman admin program, mata pelajaran, kelas, enrollment, jadwal dan harga; filter, form dan aksi sesuai API. |
| [ ] | REG-001 | ACADEMIC-003,DEC-001 | BE,QA | API pendaftaran mandiri, approval/reject dan pendaftaran admin; transaksi atomik, penempatan kelas, email unik, akses terbatas pending/rejected (AC-01/02). |
| [ ] | REG-002 | REG-001 | BE,QA | API data siswa, profil whitelist, aktivasi/nonaktivasi; revokasi akses dan histori utuh (AC-10/16/23). |
| [ ] | REG-003 | REG-002,AUTH-003 | FE,UI | Form pendaftaran publik, halaman status yang aman, daftar/verifikasi pendaftaran dan CRUD siswa; field sesuai DEC-001. |
| [ ] | PUBLIC-001 | ACADEMIC-002,SETUP-004 | BE,FE | Landing page SSR, profil lembaga dan daftar/detail program aktif terpublikasi; harga database, tanpa hardcode (FR-G01–03). |
| [ ] | SETTINGS-001 | AUTH-002,SETUP-004 | DB,BE,FE | Migration institution_settings, API dan form pengaturan lembaga; hanya admin dapat mutasi, publik membaca field aman (FR-A13). |
| [ ] | STUDENT-001 | ACADEMIC-003,REG-002,AUTH-003 | FE,BE | Portal kelas/jadwal dan profil sendiri; tidak ada akses lintas siswa; dashboard dasar (FR-S01–03/07). |

### Fase 3 — Tagihan dan pembayaran

| Status | ID | Dependency | Skill | Pekerjaan dan kriteria penerimaan |
|---|---|---|---|---|
| [ ] | BILL-001 | ACADEMIC-003,DEC-003,DEC-002 | DB,BE | Migration attendance_sessions (cakupan meeting), invoices, payments, payment_logs sesuai DATABASE dan urutan FK; snapshot harga, periode/kuota, constraint dan locking diuji. |
| [ ] | BILL-002 | BILL-001 | BE,QA | API pembuatan tagihan manual tiga jenis; cakupan unik, harga historis tetap, multi-kelas tidak menagih ganda (AC-18/19). |
| [ ] | BILL-003 | BILL-002 | BE,DB | Konfirmasi penuh cash/transfer dan void dengan alasan/audit; tolak cicilan, nominal salah dan pembayaran bersamaan; status kembali sesuai transaksi valid (AC-19). |
| [ ] | BILL-004 | BILL-003,AUTH-003 | FE,UI | Halaman tagihan/pembayaran admin, filter dan konfirmasi; tombol guard dan rekonsiliasi setelah timeout. |
| [ ] | BILL-005 | BILL-003,STUDENT-001 | BE,FE | Portal tagihan dan riwayat pembayaran pribadi; ownership dan status akurat (FR-S10–11). |
| [ ] | BILL-006 | BILL-003,BILL-005 | BE,FE | Kuitansi PDF admin/siswa sesuai API dan format disetujui; akses terotorisasi, transaksi void ditandai (AC-21). |

### Fase 4 — Absensi

| Status | ID | Dependency | Skill | Pekerjaan dan kriteria penerimaan |
|---|---|---|---|---|
| [ ] | ATT-001 | BILL-001,DEC-002 | DB,BE | Migration attendances dan attendance_logs serta relasi sesi; roster/unique siswa-sesi dan index; test MySQL. |
| [ ] | ATT-002 | ATT-001,ACADEMIC-003 | BE,QA | API planned/open/close manual, token enam digit aman, snapshot roster dan status Alpa sesuai keputusan; penutupan tidak menimpa status tercatat (AC-05/07). |
| [ ] | ATT-003 | ATT-002,BILL-003 | BE,DB,QA | Check-in dengan validasi akun, membership, sesi, token, pelunasan, periode dan kuota; transaksi/locking menolak duplikasi dan race dengan close/void; kuota sesuai DEC-003 (AC-05/06/20). |
| [ ] | ATT-004 | ATT-003 | BE,QA | API monitoring, summary, koreksi manual beralasan dan log; histori sendiri, rekonsiliasi kuota sesuai kebijakan (AC-08/23). |
| [ ] | ATT-005 | ATT-004,AUTH-003 | FE,UI | Admin membuat/membuka/menutup sesi, menampilkan token aman, monitoring dan koreksi; UI REST berfungsi tanpa socket. |
| [ ] | ATT-006 | ATT-004,STUDENT-001,BILL-005 | FE,UI | Sesi aktif, alasan terkunci, token dan riwayat siswa; error/guard, kuota/masa berlaku dan pembayaran sesuai API. |

### Fase 5 — Real-time dan laporan

| Status | ID | Dependency | Skill | Pekerjaan dan kriteria penerimaan |
|---|---|---|---|---|
| [ ] | RT-001 | SETUP-006,AUTH-002 | RT,BE | Otorisasi private channel sesuai API_SPEC; payload minimal, logout/revokasi, tidak menyiarkan token/data finansial sensitif. |
| [ ] | RT-002 | RT-001,ATT-006,ATT-005 | RT,FE,BE | Event absensi dan sesi setelah commit; refetch dan pembaruan statistik dua browser tanpa refresh (AC-11/12). |
| [ ] | RT-003 | RT-001,REG-003 | RT,BE,FE | Notifikasi pendaftaran dan status aman sesuai DEC-001; tidak ada broadcast publik data pribadi (AC-13). |
| [ ] | RT-004 | RT-001,BILL-005,ATT-006 | RT,BE,FE | Event tagihan/pembayaran, akses absensi dan statistik setelah commit; channel pemilik/admin tepat (AC-20/22). |
| [ ] | RT-005 | RT-002,RT-003,RT-004 | RT,QA | Uji putus/reconnect, event duplikat/usang, queue gagal, unsubscribe dan REST fallback; tidak ada mutasi yang dibatalkan karena broadcast gagal (AC-14). |
| [ ] | REPORT-001 | ATT-004 | BE,FE | Laporan absensi dengan filter dan agregat seluruh hasil; akses admin saja (FR-A12). |
| [ ] | REPORT-002 | REPORT-001 | BE,FE,QA | Export PDF/XLSX absensi sesuai filter dan seluruh hasil, bukan halaman aktif; cegah formula injection (AC-09). |
| [ ] | REPORT-003 | BILL-003 | BE,FE | Laporan keuangan sesuai filter; transaksi void tidak dihitung sebagai penerimaan valid (FR-A25). |
| [ ] | REPORT-004 | REPORT-003 | BE,FE,QA | Export PDF/XLSX keuangan sesuai filter dan kontrol akses; data dan total cocok (AC-21). |
| [ ] | DASH-001 | REPORT-001,REPORT-003,STUDENT-001,RT-004 | BE,FE,UI | Finalisasi dashboard admin/siswa dengan statistik terotorisasi dan live update; tidak hardcode angka (AC-16). |

### Fase 6 — Verifikasi dan deployment

| Status | ID | Dependency | Skill | Pekerjaan dan kriteria penerimaan |
|---|---|---|---|---|
| [ ] | QA-001 | DASH-001,RT-005,REPORT-002,REPORT-004,BILL-006,PUBLIC-001,SETTINGS-001,DEC-004 | QA,BE,FE | Uji alur end-to-end dan petakan semua FR/NFR/AC PRD; baseline DEC-004 500 siswa, 50 pengguna, 50 WebSocket, lonjakan absensi, latency/export, resource, race condition, keamanan, mobile, keyboard, loading dan timeout; catat hasil nyata. |
| [ ] | QA-002 | QA-001 | QA | Perbaiki temuan terverifikasi sesuai scope; regresi lulus, target kapasitas disetujui diuji dan blocker tercatat. |
| [ ] | DEPLOY-001 | QA-002 | BE,FE,RT | Dokumen dan konfigurasi deployment Nginx, PHP-FPM, Nuxt, MySQL, Reverb, queue worker, HTTPS/WSS untuk produksi; tanpa secret; backup dan rollback direncanakan. |
| [ ] | DEPLOY-002 | DEPLOY-001 | QA,RT | Deploy ke environment yang disetujui, smoke test, restart service/reboot, backup/restore uji terisolasi dan dua perangkat; jangan klaim produksi siap jika belum diuji. |

## 4. Log pengerjaan

| Tanggal | Task | Status | File / hasil test / blocker |
|---|---|---|---|
| 2026-11-30 | PLAN-001 | Selesai | Audit read-only selesai. Git bersih; 6 custom skill memiliki frontmatter valid dan seluruh mapping task tersedia; ditemukan ketidaksesuaian versi DESIGN_SYSTEM di TASKS, OD-02–OD-10 yang belum final, repository masih planning-only tanpa backend/frontend/manifest/test runner, serta dependency kuitansi siswa pada BILL-006 perlu menunggu BILL-005. Tidak ada file aplikasi diubah, instalasi, commit atau push. |
| 2026-11-30 | PLAN-002 | Selesai | Pemeriksaan read-only selesai. Executable aktif berasal dari Laragon: PHP 8.3.30, Composer 2.9.4, Node 22.22.0, npm.cmd 10.9.4, MySQL client/server 8.4.3 dan Git 2.47.1. PATH juga memuat PHP XAMPP 8.2.12, Node sistem 24.11.1, Composer 2.8.12 dan Git 2.51.2; Laragon tetap berprioritas. npm.ps1 terhalang Execution Policy, sehingga gunakan npm.cmd. MySQL TCP 127.0.0.1:3306 aktif; root@localhost memakai caching_sha2_password dan plugin mysql_native_password disabled. Probe awal mysqladmin gagal karena pemanggilan tanpa user/auth eksplisit; mysql/mysqladmin berhasil dengan user root dan caching_sha2_password. Ekstensi PHP untuk Laravel, PhpSpreadsheet umum, dan PDF umum tersedia: mbstring, dom, fileinfo, gd, intl, zip, zlib, xml, pdo_mysql. Drive D: NTFS 106.64 GB total, 52.40 GB tersedia. Rekomendasi: Laravel 13 + PHP 8.3, Nuxt 4 + Node 22 LTS, Sanctum/Reverb major kompatibel Laravel 13, Tailwind CSS 4. Tidak ada konfigurasi, password, PATH, Execution Policy, database, instalasi, commit atau push yang diubah. |
| 2026-11-30 | DEC-001 | Parsial | Keputusan resmi OD-02/04/05/06 disinkronkan ke dokumentasi: field pendidikan kondisional, data wali dan consent metadata, resubmit rejected dengan akun yang sama, profil siswa terbatas, login Sanctum terbatas pending/rejected, password sementara 24 jam dan reset admin-assisted, serta token absensi rate limit lima percobaan/menit dan rotasi teraudit. DEC-001 belum ditandai selesai karena mekanisme pembuktian persetujuan wali dan pelaksanaan penghapusan/anonimisasi setelah review retensi 90 hari masih terbuka sesuai keputusan pengguna. |
| 2026-12-01 | DEC-001 | Parsial | Verifikasi akhir git diff dan acceptance criteria selesai. Ditambahkan konsistensi ERD/API untuk audit rotasi token; DEC-001 tetap belum dicentang karena mekanisme pembuktian persetujuan wali dan pelaksanaan penghapusan/anonimisasi setelah review retensi 90 hari belum diputuskan. Tidak ada source aplikasi, dependency, environment, commit, atau push yang diubah. |
| 2026-12-01 | DEC-001 | Selesai | Dua keputusan tersisa disetujui dan disinkronkan: verifikasi wali manual oleh admin dengan metadata hasil, waktu, verifier, versi kebijakan, dan catatan; serta penandaan review manual 90 hari dengan anonimisasi manual oleh admin tanpa scheduler/penghapusan otomatis dan tanpa menghapus histori absensi/pembayaran. Acceptance criteria DEC-001 terpenuhi. Tidak ada task berikutnya dikerjakan, instalasi, perubahan environment, commit, atau push. |
| 2026-12-01 | DEC-002 | Selesai | OD-03 dan OD-08 disinkronkan: toleransi default 15 menit dengan pengaturan institusi 0–120 menit, snapshot `late_after_at` saat open berdasarkan waktu mulai jadwal, tepat pada batas tetap Hadir, snapshot roster/jadwal, pengecualian admin beralasan dan teraudit, planned dapat dikoreksi, open/closed mempertahankan snapshot, pending menjadi absent tanpa menimpa status final, serta transaksi/locking untuk race check-in, koreksi dan close. Acceptance criteria DEC-002 terpenuhi. Tidak ada source aplikasi, instalasi, perubahan environment, commit, push, atau DEC-003 yang dikerjakan. |
| 2026-12-01 | DEC-003 | Selesai | OD-09/10 disinkronkan: coverage key backend, bulan kalender, jatuh tempo opsional, snapshot harga/cakupan, paket dengan masa berlaku dan kuota, konsumsi dari attendance valid, larangan overlap, void/reissue, pembayaran pengganti, kuitansi PDF template tetap, tanpa cicilan/payment gateway/upload bukti, serta transaksi/locking/constraint/audit. Dependency BILL-006 diperbaiki agar menunggu BILL-005 sesuai PLAN-001. Acceptance criteria DEC-003 terpenuhi. Tidak ada source aplikasi, instalasi, perubahan environment, commit, push, atau DEC-004 yang dikerjakan. |
| 2026-12-01 | DEC-004 | Selesai | OD-01/07 disinkronkan: nama sementara Bimbel Management, institution_settings sebagai sumber identitas, text-based logo, tanpa upload logo/custom theme/dark mode, serta baseline kapasitas 500 siswa, 50 pengguna aktif, 50 WebSocket, target latency/export, batas export, pengukuran resource, race condition dan single-server tanpa Redis/scaling horizontal. Acceptance criteria DEC-004 terpenuhi. Tidak ada source aplikasi, instalasi, perubahan environment, commit, push, atau task berikutnya yang dikerjakan. |
| 2026-12-01 | SETUP-001 | Selesai | Laravel 13.44.1 diinisialisasi pada `backend/` dengan PHP 8.3.30 dan Composer 2.9.4; `composer.json` dan `composer.lock` dibuat, dependency bawaan Laravel terpasang, serta `.env` lokal dibuat dan di-ignore. Verifikasi: `php artisan --version` berhasil, `composer validate --no-check-publish` berhasil, dan `php artisan test` lulus 2 test/2 assertion. Composer optimized autoload sempat macet pada environment Windows; autoload development dibuat dengan mode non-optimized sementara lalu konfigurasi dikembalikan. Tidak ada migration, database, konfigurasi global, secret Git, commit, push, atau task berikutnya yang dikerjakan. Dokumen root selain log ini tidak berubah. |
| 2026-12-01 | SETUP-002 | Selesai | Nuxt 4.5.0 diinisialisasi pada `frontend/` dengan Node.js 22.22.0 dan npm 10.9.4; TypeScript 6.0.3, `vue-tsc` 3.3.14, Tailwind CSS 4.3.5 dan `@tailwindcss/vite` 4.3.5 dipasang. `package-lock.json` disimpan, `.git` nested tidak dibuat, dan `node_modules`, `.nuxt`, `.output`, serta environment lokal di-ignore. Verifikasi: `npm.cmd run typecheck` lulus, `npm.cmd run build` lulus, dan `npm.cmd run dev -- --host 127.0.0.1 --port 3000` merespons HTTP 200 dengan payload Nuxt. Nuxt 4.7.x tidak dipakai karena mensyaratkan Node 22.22.3; versi 4.5.0 dipin agar kompatibel dengan Node 22.22.0. Telemetry global tidak diubah; smoke test memakai env proses `NUXT_TELEMETRY_DISABLED=1` karena penulisan `.nuxtrc` global ditolak. npm melaporkan 8 advisory vulnerability (7 moderate, 1 high) dari dependency terpasang; tidak menjalankan `npm audit fix` di luar scope. Tidak ada backend, konfigurasi global, commit, push, atau task berikutnya yang dikerjakan. |
| 2026-12-01 | SETUP-002 (security follow-up) | Selesai | Metadata npm mengonfirmasi Nuxt 4.5.2 kompatibel dengan Node `^22.19.0`, sehingga kompatibel dengan Node.js 22.22.0. Nuxt dipatch dari 4.5.0 ke 4.5.2 secara exact; `package.json` dan `package-lock.json` diperbarui terkontrol tanpa upgrade major atau dependency direct lain. Baseline `npm.cmd audit` dan `npm.cmd audit --omit=dev`: 8 total (1 high, 7 moderate, 0 critical). Setelah patch, keduanya: 8 total (0 high, 8 moderate, 0 critical). `npm.cmd run typecheck`, `npm.cmd run build`, dan dev server smoke test HTTP 200 lulus; `git diff --check` lulus. Sisa moderate berasal dari rantai Nuxt/Nitro dev-server (route rules, disclosure/config/error handling, server-island behavior) serta `archiver`/`readdir-glob`/`minimatch` (potensi DoS glob). Opsi berikutnya adalah mengevaluasi Nuxt >=4.6.4/4.7.1 atau patch transitive terarah setelah verifikasi engine Node dan regresi; tidak dilakukan karena Nuxt 4.7.x sebelumnya mensyaratkan Node 22.22.3 dan upgrade di luar scope. Tidak ada backend, frontend selain dependency patch, konfigurasi global, `npm audit fix`, commit, push, atau task resmi lain yang dikerjakan. |
| 2026-12-01 | SETUP-003 | Selesai | MySQL Laragon 8.4.3 diverifikasi pada `127.0.0.1:3306`; database `bimbel_dev` dan `bimbel_test` dibuat dengan charset `utf8mb4`/collation `utf8mb4_0900_ai_ci`, serta user `bimbel_dev_user` dan `bimbel_test_user` dibuat dengan password acak berbeda dan privilege terbatas hanya pada database masing-masing. `backend/.env` diarahkan ke development, `backend/.env.testing` ke testing, keduanya di-ignore Git, dan `.env.example` diperbarui tanpa password. `phpunit.xml` diubah dari SQLite/in-memory ke MySQL `bimbel_test` tanpa menyimpan credential. Migration bawaan Laravel berhasil pada kedua database: 3 migration, 9 tabel, status `Ran`. `php artisan test` lulus 2 test/2 assertion; verifikasi pascatest menunjukkan `users` tetap 0 pada kedua database. `git diff --check` lulus. Upaya tinker tidak dipakai karena PsySH mencoba menulis direktori global yang tidak writable; `db:show` berhasil memverifikasi koneksi dan identitas testing. Tidak ada migration bisnis, frontend, perubahan konfigurasi global/root, perintah destruktif, commit, push, atau task berikutnya yang dikerjakan. |
| 2026-12-01 | SETUP-004 | Parsial | Fondasi UI dibuat: design token dan stylesheet Tailwind, tipografi Plus Jakarta Sans, layout public/admin/student, navigasi responsif, serta komponen reusable button, input, select, textarea, form label, validation error, dan loading state. Placeholder route `/`, `/komponen`, `/admin`, `/student`, dan `/program` merespons HTTP 200 melalui dev server Nuxt 4.5.2. `npm.cmd run typecheck` lulus dan `git diff --check` lulus. Pemeriksaan responsivitas dilakukan melalui review breakpoint/layout pada 360/768/1024/1440; visual browser tidak dapat dijalankan karena koneksi CUA native pipe tidak tersedia. `npm.cmd run build` gagal pada SSR dengan konflik resolusi `unctx` (`EXTERNAL_MODULES_CANNOT_BE_TRANSFORMED_TO_MODULES`) setelah route/layout ditambahkan; client build tetap lulus. Dua workaround konfigurasi sempit diuji dan dibatalkan karena tidak mengubah error. SETUP-004 tidak dicentang; tidak ada dependency baru, backend/database, commit, push, atau SETUP-005 yang dikerjakan. |
| 2026-12-01 | SETUP-004 (SSR follow-up) | Blocked | Root cause terverifikasi: Nuxt 4.5.2 menjalankan `unctx` async transform pada generated pages runtime (`router.js` dan `validate.js`), menyuntikkan absolute path `node_modules/unctx/dist/index.mjs`; dependency tree memiliki `unctx@3.0.1` untuk Nuxt/Kit dan `unctx@2.5.0` untuk Nitro. Vite/Rolldown kemudian melihat helper sebagai non-external setelah sebelumnya external dan menghentikan SSR bundling. Import/layout/composable aplikasi tidak menjadi sumber error; baseline `app.vue` Nuxt berhasil build sebelum pages ditambahkan karena generated pages runtime belum aktif. Diuji dan dibatalkan: `vite.resolve.dedupe`, `vite.ssr.noExternal` untuk `unctx`/regex, `vite.ssr.external`, serta `devtools.enabled=false`; semuanya gagal atau tidak didukung schema. Konfigurasi Nuxt dikembalikan tanpa workaround, Nuxt 4.5.2/Node.js tetap dipertahankan. `npm.cmd run typecheck` lulus; smoke test dev server pada `/`, `/komponen`, `/admin`, `/student` HTTP 200; production `npm.cmd run build` tetap gagal pada error SSR yang sama; `git diff --check` lulus. Solusi bersih memerlukan patch/upgrade Nuxt atau toolchain yang berada di luar izin scope saat ini; tidak ada dependency, lockfile, backend, database, commit, push, atau SETUP-005 yang diubah. |
| 2026-12-01 | SETUP-004 (toolchain follow-up) | Selesai teknis | Node.js 24.22.3 LTS portable dipasang side-by-side di `D:/laragon/bin/nodejs/node-v24.22.3`; SHA-256 distribusi resmi terverifikasi (`E612AF99F626AB415EA225AF6BCE5C971FEB448CB5CAE250BB1C3FA50C5F7D9F`). Nuxt di-upgrade exact dari 4.5.2 ke 4.7.1 menggunakan npm 11.19.1, lalu `npm ci` lulus. Dependency tree tervalidasi: Nuxt/Nitro/Kit 4.7.1, Vite 8.4.0, Rolldown 1.3.4 dan `unctx@3.0.1` pada jalur Nuxt; source UI, backend, database dan konfigurasi global tidak diubah. `npm run typecheck`, production SSR `npm run build`, production preview smoke test, dev server smoke test, dan `git diff --check` lulus. Route `/`, `/program`, `/admin`, `/student`, `/komponen` semuanya HTTP 200 pada production dan dev. Audit baseline tercatat 0 critical/0 high/8 moderate; audit yang berhasil sesudah upgrade menunjukkan 0 critical/0 high/9 moderate pada audit penuh dan `--omit=dev`. Sisa advisory adalah rantai `minimatch` melalui `readdir-glob`/`archiver`/Nitro; `npm audit fix --force` tidak dijalankan. Percobaan audit penutup tidak dapat mengakses endpoint advisory npm, sehingga status terbaru perlu diverifikasi ulang saat endpoint tersedia. Preview sempat gagal ketika environment proses mewarisi `DEBUG=release` dan Nitro timing instrumentation menghasilkan path runtime yang tidak tersedia; build dan preview diulang dengan `DEBUG` dihapus hanya pada proses pengujian dan berhasil. Pemeriksaan visual browser tetap menunggu verifikasi manual pengguna. Tidak ada commit, push, backend/database, atau SETUP-005 yang dikerjakan. |
| 2026-12-01 | SETUP-004 (finalisasi UI) | Selesai | Pemeriksaan visual manual pengguna pada halaman public, admin, student, program, komponen reusable, dan breakpoint 360/768/1024/1440 telah dilakukan. Public layout disempurnakan menjadi sticky footer berbasis flex tanpa fixed footer; sidebar admin memakai scrollbar tipis yang tetap dapat discroll dan spacing menu dirapikan. Ditambahkan `frontend/dev.ps1` untuk validasi Node.js 24.22.3 dan penggunaan PATH sementara proses, serta dokumentasi pemakaiannya di `frontend/README.md`. `npm.cmd run typecheck`, production build SSR, smoke test, dan `git diff --check` lulus. Vulnerability tetap dicatat: audit terakhir yang berhasil menunjukkan 0 critical/0 high/9 moderate, dengan status audit terbaru perlu diverifikasi ulang saat endpoint npm tersedia. Tidak ada dependency, backend, database, redesign, commit, push, atau SETUP-005 yang dikerjakan. |
| 2026-12-01 | SETUP-005 | Selesai | Sanctum `v4.5.0` ditambahkan sebagai dependency yang diperlukan untuk SPA CSRF/session cookie; tidak ada migration Sanctum atau fitur autentikasi bisnis yang dibuat. API `GET /api/v1/health` memakai envelope sukses, handler exception API memakai code/status standar tanpa stack trace, dan route tidak sensitif. CORS hanya mengizinkan `http://localhost:3200` dengan credentials; `GET /sanctum/csrf-cookie` menerbitkan cookie CSRF/session domain `localhost`; `statefulApi` dan konfigurasi Sanctum aktif. Nuxt runtime config memakai `http://localhost:8001`, `.env.example` frontend ditambahkan, dan `useApiClient` menyediakan credentials, CSRF sebelum mutasi, timeout, network error, validation error, dan request guard/loading melalui `useApiRequest`. Konfigurasi development didokumentasikan pada `docs/DEVELOPMENT.md`. Verifikasi: `php artisan test` lulus 7 test/16 assertion; server aktual health 200, error 404, preflight CORS 204, CSRF 204; request Node dari origin frontend ke backend 200 dengan CORS credentials; `npm.cmd run typecheck`, production SSR build, smoke route production, dan `git diff --check` lulus. Warning build hanya deprecation `css.devSourcemap`. Tidak ada perubahan desain, migration/database, commit, push, atau SETUP-006 yang dikerjakan. |
| 2026-12-01 | SETUP-006 | Selesai | Laravel Reverb `1.14.0` dipasang pada backend; Laravel Echo `2.6.3` dan Pusher JS `8.6.0` dipasang pada frontend. `BROADCAST_CONNECTION=reverb`, `QUEUE_CONNECTION=database`, Echo client-only memakai runtime public untuk app key/host/port/scheme, dan secret Reverb hanya berada di backend `.env` yang di-ignore. Private channel `account.{userId}` menolak guest/non-owner; event `RealtimeSignal` memakai `ShouldDispatchAfterCommit`, private channel, dan payload minimal `event_id`. Allowlist Reverb eksplisit `localhost`; CORS credentialed tetap `http://localhost:3200`; bind Reverb memakai `127.0.0.1:8080` dan client memakai `ws://localhost:8080`. Ditambahkan command internal `realtime:emit` untuk uji teknis tanpa endpoint publik. Verifikasi aktual: `php artisan test` lulus 10 test/23 assertion; Reverb server, database queue worker, backend health/API, frontend dev server, CORS preflight, Nuxt typecheck, production SSR build, dan route smoke `/`, `/program`, `/admin`, `/student`, `/komponen` HTTP 200 lulus. Handshake WebSocket aktual dengan Origin `http://localhost:3200` berhasil, authorization owner 200, subscription private berhasil, queue worker mengirim event dan payload diterima. Tidak ada migration atau perubahan database schema; data user/session sintetis uji dibersihkan dan jobs/failed_jobs tersisa 0. `npm audit` dan `npm audit --omit=dev` pada verifikasi penutup gagal mengakses endpoint advisory registry; baseline terakhir SETUP-004 mencatat 0 critical/0 high/9 moderate dan status terbaru belum dapat diverifikasi. Tidak ada secret frontend, commit, push, AUTH-001, atau task berikutnya yang dikerjakan. |

## 5. Prompt pertama (setelah dokumen disimpan)

`Baca AGENTS.md. Kerjakan PLAN-001 pada docs/TASKS.md menggunakan skill testing. Audit dokumentasi dan struktur repository saja. Laporkan konflik, keputusan terbuka, dan hasil pemeriksaan. Jangan install framework, jangan mengubah kode, jangan commit/push, dan jangan lanjut task berikutnya.`

## 6. Catatan scope

Tidak ada payment gateway, cicilan, role pengajar, absensi GPS/QR, atau LMS pada MVP. Keputusan terbuka tidak boleh dianggap selesai hanya karena tercantum dalam backlog. Urutan migration dan detail kontrak tetap mengikuti DATABASE/API_SPEC; jika ditemukan konflik, hentikan task yang terdampak dan minta keputusan sebelum implementasi.
