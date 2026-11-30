# Arsitektur Sistem

| Metadata | Nilai |
|---|---|
| Produk | Bimbel Management System |
| Versi | 1.6 |
| Status | Rancangan teknis untuk ditinjau |
| Acuan | docs/PRD.md v1.7 |
| Bahasa | Indonesia |

## 1. Tujuan dan prinsip

Sistem melayani satu lembaga bimbel (single-tenant) dengan Guest, Siswa dan Admin. Gunakan modular monolith Laravel dan frontend Nuxt terpisah dalam satu repository. Tidak menggunakan microservices. Laravel menguasai aturan bisnis dan otorisasi; Nuxt menguasai presentasi. MySQL merupakan sumber kebenaran data. REST API tetap berfungsi tanpa WebSocket. Implementasi tidak boleh memperluas scope PRD tanpa persetujuan.

## 2. Topologi sistem

```mermaid
flowchart TD
    B[Browser siswa atau admin] -->|HTTPS| N[Nginx]
    N -->|Halaman| F[Nuxt Node SSR]
    N -->|API dan autentikasi| L[Laravel PHP-FPM]
    N -->|WSS| R[Laravel Reverb]
    F -->|REST baca publik| L
    L --> D[(MySQL)]
    L -->|Job setelah commit| D
    Q[Laravel Queue Worker] -->|Ambil job| D
    Q -->|Broadcast| R
    R -->|Event melalui Nginx| B
```

Diagram menunjukkan deployment produksi. Browser membuka koneksi WebSocket melalui Nginx, bukan melalui proses SSR Nuxt. Laravel dan worker memakai kode backend yang sama; Reverb dan worker merupakan proses terpisah, bukan microservice bisnis.

## 3. Stack dan batasan

| Lapisan | Teknologi |
|---|---|
| Backend | Laravel REST API, PHP |
| Frontend | Nuxt, Vue, TypeScript, Tailwind CSS |
| Autentikasi | Laravel Sanctum, session cookie, CSRF |
| Database | MySQL, InnoDB |
| Real-time | Laravel Reverb, Laravel Echo, Pusher JS |
| Queue | Laravel database queue |
| State | Composables; Pinia hanya jika dibutuhkan |
| Deployment | Nginx, PHP-FPM, Node.js, service manager |
| Testing | Laravel feature/unit tests, pengujian frontend dan integrasi browser, Postman untuk pemeriksaan manual |
| Version control | Git dan GitHub, monorepo |

Versi framework, PHP, Node dan paket ditentukan bersama saat setup berdasarkan kompatibilitas dan runtime yang tersedia. Commit lockfile Composer dan npm. Jangan memasang Redis, Docker atau dependensi lain tanpa kebutuhan yang jelas. Excel dan PDF memakai paket yang kompatibel; pilihan paket ditentukan saat perencanaan modul laporan.

## 4. Struktur repository

```text
bimbel-system/
├── AGENTS.md
├── README.md
├── docs/
│   ├── PRD.md
│   ├── ARCHITECTURE.md
│   ├── DATABASE.md
│   ├── API_SPEC.md
│   ├── DESIGN_SYSTEM.md
│   └── TASKS.md
├── .agents/skills/
├── backend/
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   ├── Http/Requests/
│   │   ├── Http/Resources/
│   │   ├── Http/Middleware/
│   │   ├── Models/
│   │   ├── Policies/
│   │   ├── Services/
│   │   ├── Events/
│   │   └── Jobs/
│   ├── routes/
│   ├── database/
│   └── tests/
└── frontend/
    ├── app/
    │   ├── pages/
    │   ├── layouts/
    │   ├── components/
    │   ├── composables/
    │   ├── middleware/
    │   ├── plugins/
    │   ├── types/
    │   └── utils/
    ├── public/
    └── nuxt.config.ts
```

Struktur frontend merupakan usulan mengikuti konvensi Nuxt dengan direktori app; sesuaikan dengan versi yang dipilih. Buat direktori hanya saat diperlukan. Jangan menambah repository pattern, interface atau service untuk setiap CRUD sederhana tanpa alasan.

## 5. Modul backend

| Modul | Tanggung jawab |
|---|---|
| Authentication | Login, logout, identitas, perubahan password, kewajiban ganti password sementara |
| Registration | Pendaftaran mandiri/manual, persetujuan/penolakan, aktivasi atomik |
| Students | Biodata, nomor induk unik, status aktif |
| Academic | Program, mata pelajaran, publikasi, harga, kepesertaan, kelas, keanggotaan dan jadwal mingguan |
| Billing | Tagihan manual, snapshot harga dan cakupan biaya |
| Payment | Konfirmasi pembayaran penuh, pembatalan, audit dan kuitansi |
| Attendance | Sesi manual, token, validasi, pencatatan, penutupan, koreksi dan audit |
| Reporting | Filter, statistik, Excel dan PDF untuk kehadiran dan keuangan |
| Institution | Profil lembaga dan informasi publik |
| Real-time | Event, channel authorization, broadcast setelah commit |

Alur request: route → middleware → Form Request/authorization → controller → service bila logika kompleks → Eloquent/MySQL → API Resource/response. Controller tidak menampung seluruh logika absensi. Gunakan policy untuk kepemilikan objek dan akses role. Jangan mempercayai student_id atau role yang dikirim client.

## 6. Frontend dan rendering

- Public layout: beranda, profil, program, pendaftaran dan login. SSR untuk halaman informasi publik dan SEO.
- Student layout: dashboard, kelas, jadwal, sesi absensi, riwayat, tagihan, pembayaran, kuitansi, profil.
- Admin layout: dashboard, pendaftaran, siswa, program, mata pelajaran, kepesertaan, kelas, jadwal, tagihan, pembayaran, sesi, monitoring, laporan, profil lembaga.
- Dashboard dilindungi dan dapat dirender client-side; jangan cache halaman atau respons pribadi secara publik.
- Middleware Nuxt membantu redirect dan pengalaman pengguna, bukan pengganti otorisasi Laravel.
- Gunakan composable API terpusat untuk cookie, CSRF, error dan tipe data. Jangan menyebar URL backend di komponen.
- Gunakan komponen reusable untuk tombol, input, tabel, modal konfirmasi, pagination, toast, skeleton, empty state dan status koneksi.
- Jangan menampilkan data dummy sebagai data sebenarnya. Data seed hanya untuk development/testing.
- Gunakan UI bahasa Indonesia, waktu Asia/Jakarta dan layout responsif; detail visual ditetapkan di DESIGN_SYSTEM.md.

## 7. REST API dan autentikasi

### 7.1 Topologi origin

Usulan produksi: satu origin HTTPS, misalnya `https://bimbel.example` (placeholder), dengan Nginx merutekan `/api/`, `/sanctum/csrf-cookie` dan endpoint autentikasi/channel ke Laravel, `/app/` WebSocket ke Reverb, serta halaman lain ke Nuxt. Pastikan prefix WebSocket tidak berbenturan dengan route frontend. Endpoint broadcast server-to-server Reverb memakai alamat internal; jangan menempatkan secret Reverb di frontend.

Development: Nuxt `localhost:3000`, Laravel `localhost:8000`, Reverb `localhost:8080`, MySQL `localhost:3306` (usulan port, sesuaikan jika bentrok). Gunakan hostname konsisten, jangan mencampur localhost dan 127.0.0.1 pada alur cookie. Jika origin berbeda, gunakan daftar origin eksplisit, credentialed CORS dan konfigurasi stateful Sanctum yang sesuai; jangan gunakan wildcard untuk request berkredensial. Alternatif proxy development same-origin dapat dipilih bila lebih mudah.

### 7.2 Alur session

1. Browser meminta CSRF cookie dari Laravel.
2. Browser mengirim login dengan cookie dan header CSRF yang sesuai.
3. Laravel memvalidasi kredensial, status akun, meregenerasi session dan mengembalikan identitas yang diperlukan.
4. Nuxt mengambil identitas pengguna dari API dan mengarahkan ke dashboard yang sesuai.
5. Request terlindungi memakai session cookie; backend memeriksa role, status akun, kewajiban ganti password dan kepemilikan.
6. Logout membatalkan session, meregenerasi token CSRF, membersihkan state dan melepas subscription Echo.

Cookie session HttpOnly, Secure di produksi, SameSite sesuai topologi; cookie CSRF dibaca client untuk header X-XSRF-TOKEN. Jangan simpan password atau bearer token session di localStorage/sessionStorage. Tangani session kedaluwarsa tanpa loop redirect atau pengulangan mutasi otomatis. Pengguna pending/rejected dapat login melalui session Sanctum dengan akses terbatas: status pendaftaran, informasi akun minimum, pengajuan ulang untuk rejected, dan logout. Mereka tidak boleh mengakses portal siswa aktif. Siswa inactive juga ditolak dari fitur siswa.

### 7.3 Kontrak umum (usulan)

- Prefix `/api/v1` untuk API bisnis; route bawaan CSRF dan broadcast auth tidak harus mengikuti prefix.
- JSON sukses: `data`, dengan `meta` dan `links` bila paginasi diperlukan.
- JSON gagal: `message`, `errors` untuk validasi, kode error stabil jika dibutuhkan.
- HTTP 200 sukses, 201 pembuatan, 204 tanpa body, 401 belum login, 403 tidak berhak, 404 tidak ditemukan, 409 konflik state/duplikasi, 422 validasi, 429 rate limit, 500 kesalahan server.
- Tangani 419 CSRF/session kedaluwarsa secara terpisah. Jangan mengirim detail stack trace atau SQL ke pengguna.
- File ekspor menggunakan respons file dengan Content-Type dan Content-Disposition yang sesuai, bukan envelope JSON.
- Filter, pagination, endpoint, payload dan kode per kasus difinalisasi di API_SPEC.md.

## 8. Integritas data dan alur kritis

### 8.1 Pendaftaran

Gunakan transaksi untuk persetujuan, pembuatan/aktivasi akun, nomor induk dan penempatan kelas. Kunci record pendaftaran saat perubahan status untuk mencegah approval ganda. Terapkan unique constraint email dan nomor induk. Pendaftar rejected dapat mengajukan ulang menggunakan record akun dan registration yang sama; jangan membuat akun duplikat. Cegah pendaftaran pending ganda dengan mekanisme database yang aman terhadap request bersamaan. Validasi `education_status`, `school_name`, dan `education_level` secara kondisional; `school_name` dan `education_level` wajib untuk `schooling`/`graduated` dan harus NULL untuk `not_yet_schooling`. Persetujuan privasi dan metadata verifikasi wali manual disimpan sesuai skema. Admin harus memperoleh konfirmasi langsung, mencatat hasil, waktu, actor, versi kebijakan, dan catatan, serta menolak approval siswa di bawah umur tanpa persetujuan terkonfirmasi. Hash password menggunakan fasilitas Laravel; jangan simpan plaintext dalam tabel, log atau event. Admin tidak boleh mengaktifkan akun yang tidak memenuhi aturan bisnis.

Login pending/rejected membuat session terbatas yang hanya dapat mengakses `/me`, status pendaftaran, pengajuan ulang bila rejected, dan logout. Backend menolak seluruh endpoint siswa/admin lainnya. Perubahan status dilakukan atomik; setelah commit, event invalidasi dikirim ke private channel akun dan frontend mengambil ulang status melalui REST.

### 8.2 Absensi

1. Admin membuka sesi untuk kelas/jadwal dan tanggal aktual; token enam digit dibuat menggunakan generator acak yang aman.
2. Snapshot peserta yang berhak dibuat saat sesi dibuka untuk menjaga laporan historis. Perubahan membership berlaku mulai sesi berikutnya; siswa inactive tetap ditolak walaupun ada di snapshot. Siswa di luar snapshot hanya dapat dicatat admin dengan alasan dan audit, tanpa melewati validasi pembayaran, status siswa, atau kuota paket.
3. Siswa mengirim token melalui API; identitas diambil dari session. Periksa akun aktif, hak kelas/snapshot, pelunasan terkait, status sesi, token, waktu dan duplikasi.
4. Gunakan transaksi dan penguncian record sesi dengan urutan konsisten pada operasi submit dan close agar absensi tidak dapat lolos setelah penutupan. Unique constraint `(attendance_session_id, student_id)` menjadi perlindungan terakhir.
5. Catat waktu server dan status Hadir/Terlambat. Toleransi default 15 menit dikonfigurasi pada level institusi dalam rentang 0–120 menit, tanpa override per sesi. Hitung dari waktu mulai jadwal, simpan `late_after_at` saat sesi dibuka, dan perlakukan waktu tepat pada batas sebagai Hadir.
6. Saat admin menutup sesi, isi Alpa bagi peserta snapshot tanpa status dan pertahankan catatan final lain secara atomik. Sesi planned dapat dikoreksi sebelum dibuka; sesi open/closed mempertahankan snapshot jadwal. Koreksi admin menyimpan alasan, pelaku, waktu dan nilai sebelum/sesudah. Gunakan transaksi dan locking untuk race check-in, koreksi dan close.
7. Broadcast hanya setelah transaksi berhasil commit. Kegagalan pengiriman event tidak membatalkan absensi yang telah tersimpan.

Token tidak masuk log, payload broadcast atau API siswa. Simpan hash token, tampilkan token hanya kepada admin saat sesi dibuka atau dirotasi dengan `Cache-Control: no-store`, dan terapkan maksimal lima percobaan salah per menit untuk setiap kombinasi siswa-sesi. Rotasi saat sesi aktif langsung membatalkan token sebelumnya dan dicatat pada audit session. Token bukan bukti lokasi fisik. Jangan hapus riwayat hanya karena siswa dinonaktifkan atau keluar kelas.

### 8.3 Laporan

Gunakan satu logika query/filter untuk tabel, ringkasan dan ekspor. Ekspor seluruh hasil filter terotorisasi, bukan hanya halaman aktif. Excel harus memperlakukan input teks sebagai teks untuk mencegah formula injection. PDF dan Excel tidak boleh tersedia melalui URL publik permanen. Batasi rentang/beban ekspor sesuai hasil pengujian; pekerjaan besar dapat dipindahkan ke queue bila diperlukan dan disepakati.

### 8.4 Billing dan Payment

- Pisahkan kepesertaan program dari keanggotaan kelas. Billing menentukan coverage key server-side: `meeting:{session_id}`, `monthly:YYYY-MM` untuk bulan kalender Asia/Jakarta, atau `package:{start_date}`. Satu program dengan beberapa kelas tidak digandakan.
- Simpan snapshot nominal, jenis biaya, dan cakupan pada tagihan; gunakan DECIMAL, bukan floating point, untuk nominal rupiah. Jangan mempercayai nominal yang dikirim frontend. Jatuh tempo opsional dan tidak menambah syarat absensi setelah lunas.
- Admin membuat tagihan manual; constraint database mencegah tagihan duplikat pada kepesertaan dan cakupan yang sama. Tidak ada scheduler tagihan, cicilan atau payment gateway.
- Konfirmasi pembayaran mengunci record tagihan dalam transaksi, memeriksa status, mencatat pembayaran penuh dan memperbarui status. Pastikan hanya satu pembayaran valid per tagihan, termasuk pada request bersamaan. Pembatalan menggunakan transaksi dan audit; pertahankan histori, izinkan pembayaran pengganti yang valid.
- Attendance memanggil aturan kelayakan pembayaran pada backend untuk sesi terkait; tidak ada tagihan yang relevan atau belum lunas berarti ditolak. Periksa akun dan keanggotaan serta paket masih berlaku. Koordinasikan penguncian pembayaran/absensi secara konsisten agar pembatalan dan absensi bersamaan tidak menghasilkan keputusan keliru. Tentukan urutan lock di DATABASE.md.
- Admin dapat mencatat kehadiran manual sebagai pengecualian dengan audit. Pembatalan pembayaran tidak menghapus kehadiran historis. Akun belum lunas tetap dapat mengakses portal dan program lain yang memenuhi syarat.
- Kuitansi PDF memakai template tetap, hanya diterbitkan setelah pembayaran valid, dan kuitansi void tetap tersedia dengan penanda VOID. Tidak ada upload bukti transfer; nomor referensi transfer dan catatan opsional dicatat admin. Pembayaran batal tidak dihitung sebagai penerimaan valid.

## 9. WebSocket dan Queue

### 9.1 Mekanisme

REST API melakukan mutasi → MySQL commit → event Laravel dijadwalkan setelah commit → database queue → queue worker → Reverb → Echo di browser → UI mengambil data terbaru melalui REST. Gunakan mekanisme after-commit Laravel yang kompatibel dengan versi terpilih. Hindari broadcast sebelum transaksi selesai.

| Event usulan | Penerima | Tujuan |
|---|---|---|
| AttendanceChanged | Admin yang berhak | Refresh daftar dan statistik sesi |
| AttendanceSessionOpened | Siswa yang berhak | Refresh sesi aktif |
| AttendanceSessionClosed | Siswa dan admin yang berhak | Nonaktifkan form dan refresh data |
| RegistrationSubmitted | Admin | Notifikasi pendaftaran baru |
| RegistrationStatusChanged | Pendaftar terotorisasi | Refresh status pendaftaran |
| InvoiceChanged | Siswa pemilik dan admin berhak | Refresh tagihan dan kelayakan absensi |
| PaymentChanged | Siswa pemilik dan admin berhak | Refresh status pembayaran dan statistik |

### 9.2 Channel dan keamanan

Nama private channel: `admin.attendance.{sessionId}`, `admin.registrations`, `admin.payments`, `student.{studentId}`, dan `account.{userId}`. Channel account dipakai untuk status akun/pendaftaran dan hanya dapat diotorisasi oleh akun pemilik; channel student tetap hanya untuk siswa aktif. Untuk sesi dibuka/ditutup, kirim event ke channel siswa yang berhak. Tidak ada channel publik untuk status pendaftaran.

- Endpoint broadcast auth memverifikasi session dan policy, bukan sekadar ID pada nama channel.
- Otorisasi subscription saja tidak cukup untuk perubahan hak ketika koneksi masih hidup; pastikan penerima event berikutnya tetap berhak dan putus/lepas subscription saat logout. Minimalkan payload agar event lama tidak mengungkap data pribadi.
- Payload cukup ID objek, tipe perubahan, timestamp/versi bila diperlukan. Tidak berisi token absensi, password atau biodata lengkap.
- Inisialisasi Echo melalui plugin client-only; koneksi dibuka saat diperlukan dan listener dilepas ketika layout/halaman tidak memerlukannya.
- Event merupakan sinyal invalidasi, bukan instruksi menambah counter tanpa verifikasi. Gabungkan refetch beruntun, abaikan respons usang dan cegah listener ganda.
- Saat disconnected, tampilkan status dan sediakan refresh manual. Setelah reconnect/resubscribe, ambil ulang state dari REST. Polling cadangan terbatas dapat dipertimbangkan bila diperlukan.
- Jika queue terlambat atau gagal, REST tetap menjadi sumber data; jangan menyatakan absensi gagal jika transaksi berhasil. Pantau failed jobs dan worker. Tidak ada jaminan event tepat satu kali atau selalu tiba berurutan.

## 10. Standar interaksi asynchronous (NFR-13)

Semua tombol yang memicu request asynchronous (login, daftar, simpan, edit, hapus, absensi, approval, buka/tutup sesi, buat tagihan, konfirmasi/pembatalan pembayaran, ekspor) wajib memiliki state pending/loading dan proteksi request berulang. Gunakan guard synchronous sebelum await, disabled button selama proses, indikator dan label loading yang sesuai; tangani keyboard/form submit juga. Set state selesai menggunakan finally atau mekanisme setara. Jangan menambah delay buatan. Berikan feedback sukses/gagal, pertahankan input saat gagal (jangan menyimpan kredensial lebih lama dari kebutuhan), aktifkan kembali aksi yang masih valid. Pada sesi tertutup, tombol tetap nonaktif meski request berakhir. Navigasi biasa tidak wajib menampilkan loading tombol.

Frontend tidak menggantikan constraint, transaksi, locking dan rate limiting backend. Jangan retry otomatis mutasi yang hasilnya tidak diketahui tanpa mekanisme idempotensi/rekonsiliasi. Jika timeout, cek state melalui API sebelum mengulangi aksi kritis. Standar visual detail di DESIGN_SYSTEM.md; uji sesuai AC-17.

## 11. Keamanan, privasi dan observability

- Terapkan least privilege pada akun database dan service; hanya Nginx yang perlu menerima trafik publik. MySQL dan port internal tidak dibuka ke internet.
- HTTPS/WSS di produksi, konfigurasi origin Reverb eksplisit, CSRF, validasi server dan rate limit login/pendaftaran/token.
- Gunakan Eloquent/query binding; whitelist field yang dapat diubah. Jangan render HTML pengguna tanpa sanitasi.
- Secret di environment backend; commit hanya `.env.example` tanpa nilai rahasia. Jangan letakkan data siswa asli di repository atau seed.
- Gunakan timezone penyimpanan konsisten (usulan UTC untuk timestamp, Asia/Jakarta untuk display dan jadwal lokal). Konversi filter tanggal lokal secara benar.
- Log error dan audit dengan identitas request/aktor seperlunya; hindari password, token dan data sensitif. Nonaktifkan debug di produksi.
- Backup MySQL dan konfigurasi yang dibutuhkan secara aman; uji restore. Pendaftaran pending/rejected yang mencapai 90 hari ditandai untuk review manual; admin dapat menganonimkan sesuai kebijakan retensi tanpa scheduler/penghapusan otomatis. Siswa yang berhenti dinonaktifkan dan histori administrasi, absensi, pembayaran, serta audit yang diperlukan dipertahankan.
- Pantau health API, proses Nuxt, queue worker, Reverb, disk dan database; rotasi log.

## 12. Deployment

Target awal satu server Ubuntu untuk pengujian home lab, kemudian server produksi sesuai kebutuhan. Nginx merutekan halaman ke Nuxt Node, request API ke Laravel melalui PHP-FPM dengan document root `backend/public`, dan handshake WebSocket ke Reverb dengan header Upgrade/Connection yang sesuai. Jangan mengekspos root repository. Jalankan Nuxt production build, worker dan Reverb sebagai service yang restart otomatis (systemd atau Supervisor sesuai pilihan deployment). Gunakan akun non-root dan akses file minimum. MySQL berjalan lokal. Kelola sertifikat TLS dan firewall untuk deployment publik. Baseline DEC-004 adalah 500 siswa, 50 pengguna aktif, 50 koneksi WebSocket, 50 request absensi/10 detik, serta target latency/export AC-24.

Urutan rilis: backup → install dependency terkunci → build frontend → konfigurasi environment → migration terkontrol → restart/reload service dan worker → smoke test API, autentikasi, channel, absensi dan ekspor. Jangan menjalankan migration destruktif tanpa review dan backup. Dokumentasikan prosedur rollback; rollback kode tidak otomatis membatalkan perubahan skema.

Dokumentasikan spesifikasi environment, data, concurrency, durasi, CPU, RAM, disk, koneksi database, latency API, queue latency, failed jobs dan koneksi WebSocket saat pengujian baseline. Home lab bukan bukti kesiapan produksi. Pertahankan single-server deployment dengan Laravel, Nuxt, MySQL, database queue dan Reverb. Redis, scaling horizontal, microservices dan Kubernetes di luar scope MVP.

## 13. Strategi pengujian dan urutan implementasi

- Backend: feature tests autentikasi, otorisasi lintas role, approval, keanggotaan, token salah/benar, duplikasi, close vs submit bersamaan, audit, filter dan ekspor, validasi pelunasan per jenis biaya, pembayaran ganda, pembatalan dan konkurensi pembayaran/absensi. Uji konkurensi dan constraint pada MySQL, bukan hanya SQLite.
- Frontend: loading/disabled, error dan input preservation, layout responsif, session expiry dan aksesibilitas.
- Integrasi: dua browser berbeda untuk event real-time, channel tidak sah, disconnect/reconnect, event ganda dan perubahan status sesi. Uji queue/worker/Reverb sungguhan untuk alur end-to-end.
- Deployment: HTTPS/WSS, restart service, backup/restore dan smoke test.
- Kapasitas: uji 500 siswa, 50 pengguna aktif, 50 koneksi WebSocket, lonjakan absensi, latency p95, export dan race condition sesuai AC-24; export dibatasi backend agar tidak mengganggu transaksi utama.

Urutan: setup → auth → pendaftaran → mata pelajaran/program/kelas/jadwal/kepesertaan → billing dan payment REST → absensi REST dengan validasi pelunasan → WebSocket → kuitansi dan laporan kehadiran/keuangan → testing/deployment. Setiap task harus mengikuti PRD dan spesifikasi terkait, lulus pengujian relevan dan memiliki perubahan terdokumentasi. Detail acceptance criteria per task ada di TASKS.md.

## 14. Keputusan terbuka dan dokumen lanjutan

| Topik | Penyelesaian |
|---|---|
| Versi runtime, framework dan paket | Saat setup, berdasarkan kompatibilitas |
| Entitas, constraint, snapshot dan audit | DATABASE.md |
| Endpoint, channel, payload, kontrak error | API_SPEC.md |
| Brand, komponen dan loading visual | DESIGN_SYSTEM.md |
| Aturan coding agent dan skill | AGENTS.md dan .agents/skills/ |
| Task, dependensi dan kriteria lulus | TASKS.md |
| Beban | Baseline DEC-004/PRD NFR-14 dan AC-24; verifikasi aktual pada QA-001 |

Dokumen ini tidak menggantikan PRD. Detail teknis yang masih perlu ditinjau adalah origin, prefix API, struktur folder, dan nama event/channel; penyimpanan token serta snapshot roster/jadwal mengikuti keputusan DEC-002. Jika terdapat konflik, catat dan selesaikan bersama pemilik produk sebelum melanjutkan. Jangan mengarang keputusan produk yang belum disepakati.
