# AGENTS.md — Pedoman Coding Agent

Versi: 1.5 | Bahasa dokumentasi dan komunikasi: Indonesia

## 1. Tujuan dan cakupan

Instruksi ini berlaku untuk seluruh repository `bimbel-system`. Bangun MVP sistem manajemen satu lembaga bimbel (single-tenant), dengan Guest, Siswa, dan Admin. Guest bukan role akun. Gunakan Laravel REST API, Nuxt + TypeScript, Tailwind CSS, MySQL, Sanctum session cookie, Reverb, Echo + Pusher JS, dan database queue. Pertahankan modular monolith backend dan frontend terpisah dalam satu repository. Jangan menambahkan microservices, payment gateway, cicilan, role pengajar, atau fitur di luar PRD.

## 2. Sumber acuan

Baca dokumen yang relevan sebelum mengubah kode:

| Dokumen | Acuan |
|---|---|
| `docs/PRD.md` | Kebutuhan produk, aturan bisnis, scope, FR/NFR/AC dan keputusan terbuka |
| `docs/ARCHITECTURE.md` | Arsitektur, keamanan, integrasi dan deployment |
| `docs/DATABASE.md` | Skema, relasi, constraint dan transaksi |
| `docs/API_SPEC.md` | Kontrak REST API, error dan WebSocket |
| `docs/DESIGN_SYSTEM.md` | Identitas visual, layout dan interaksi |
| `docs/TASKS.md` | Urutan, dependency, acceptance criteria dan status task (setelah tersedia) |
| `.agents/skills/*/SKILL.md` | Prosedur spesifik pekerjaan (setelah tersedia) |

PRD menjadi acuan scope dan keputusan bisnis; dokumen teknis mengatur implementasi. Jangan menyelesaikan konflik dokumen dengan menebak atau mengubah scope diam-diam. Laporkan konflik dan minta keputusan sebelum mengerjakan bagian terdampak. Keputusan terbuka (OD) bukan izin untuk mengarang aturan. Jika dokumen atau skill belum tersedia, laporkan bila diperlukan; jangan mengklaim sudah membacanya.

## 3. Workflow setiap task

1. Baca instruksi, task yang diminta, dokumen relevan dan skill terkait. Periksa `git status`, kode yang ada, versi dependency dan dependency task.
2. Identifikasi FR/NFR/AC terkait, perubahan yang diperlukan, risiko, dan keputusan terbuka. Jika ada penghalang material, hentikan bagian terdampak dan laporkan. Jangan mengerjakan task lain tanpa instruksi.
3. Buat rencana singkat sebelum implementasi. Kerjakan hanya task yang diminta dengan perubahan sekecil mungkin namun lengkap.
4. Gunakan pola dan komponen yang sudah tersedia; jangan membuat duplikasi atau refactor di luar cakupan.
5. Jalankan pengujian relevan, lint, typecheck dan build sesuai perubahan dan script yang tersedia. Periksa diff serta efek samping.
6. Perbarui status task menjadi selesai hanya apabila seluruh acceptance criteria telah diverifikasi. Jika belum, tuliskan status parsial/blocked, alasan dan pengujian yang belum dilakukan. Jangan mengubah kriteria untuk membuat task terlihat lulus.
7. Laporkan task ID, ringkasan, file yang diubah, perintah dan hasil pengujian, keputusan/asumsi, serta blocker. Berhenti sebelum task selanjutnya.

Jika `TASKS.md` belum dibuat, kerjakan hanya pekerjaan planning yang diminta. Jangan menginisialisasi framework atau mengimplementasikan fitur sebelum diperintahkan. Jangan melakukan commit, push, deployment, atau perubahan database produksi tanpa izin eksplisit.

## 4. Standar umum kode

- Nama tabel, kolom, class, function, variabel, endpoint dan task ID menggunakan bahasa Inggris. UI, feedback dan dokumentasi menggunakan bahasa Indonesia.
- Ikuti konvensi framework dan versi yang benar-benar terpasang; jangan menebak versi atau meng-upgrade dependency tanpa kebutuhan dan izin.
- Kode sederhana, modular, terbaca, dengan tanggung jawab yang jelas. Hindari abstraksi berlebihan dan dependency yang tidak perlu.
- Gunakan konfigurasi environment untuk host, port, secret dan kredensial. Jangan hardcode data program, harga, mata pelajaran, kelas maupun data siswa.
- Jangan meninggalkan fitur dummy, TODO tersembunyi, atau hasil mock sebagai implementasi produksi. Data dummy hanya untuk development/testing.

## 5. Backend Laravel

- Ikuti kontrak `/api/v1` dan format respons/error di API_SPEC. Jangan mengganti nama endpoint atau field secara sepihak.
- Gunakan Form Request untuk validasi, Eloquent dan migration untuk persistence, API Resource bila sesuai, serta controller yang tidak menumpuk business logic. Gunakan service/action untuk alur kompleks bila diperlukan.
- Terapkan autentikasi Sanctum, CSRF dan authorization melalui middleware/policy. Validasi role, status aktif, ownership dan akses objek di server; middleware frontend bukan pengamanan.
- Gunakan transaksi, foreign key, unique constraint, index dan locking sesuai DATABASE untuk operasi kritis. Jangan hanya mengandalkan pengecekan frontend atau SELECT sebelum INSERT.
- Simpan password dengan hashing framework; jangan mengirim password, token rahasia, stack trace atau data pribadi yang tidak perlu. Pengecualian eksplisit MVP: password sementara admin-registration boleh ditampilkan satu kali kepada admin terotorisasi dengan `Cache-Control: no-store`, tidak disimpan/logged/broadcast, dan tidak dapat diambil ulang.
- Reset password hanya admin aktif terotorisasi, dengan verifikasi identitas, alasan dan audit; cabut session lama. Tidak ada forgot-password publik.
- Gunakan rate limiting sesuai risiko, khususnya login, pendaftaran dan percobaan token absensi.
- Siswa yang berhenti dinonaktifkan, bukan dihapus rutin. Pertahankan histori absensi, keuangan dan audit.

## 6. Aturan bisnis kritis

### Pendaftaran dan akademik

- Pendaftaran mandiri menunggu approval admin; pendaftaran langsung oleh admin membuat password sementara acak berlaku 24 jam dan wajib diganti pada login pertama.
- Field pendidikan menggunakan `education_status`: `schooling`, `not_yet_schooling`, atau `graduated`. `school_name` dan `education_level` wajib untuk schooling/graduated dan harus NULL untuk not_yet_schooling. Nama sekolah manual; tidak ada integrasi Dapodik/API/master sekolah.
- Nomor WhatsApp, tanggal lahir, status pendidikan, dan persetujuan privasi wajib pada pendaftaran; jenis kelamin dan alamat opsional. Data wali wajib untuk siswa di bawah umur. Persetujuan diverifikasi manual oleh admin melalui konfirmasi langsung, lalu dicatat dengan hasil, waktu, admin, versi kebijakan, dan catatan konfirmasi. Approval dilarang sebelum persetujuan wali terkonfirmasi.
- Pendaftar rejected dapat mengajukan ulang memakai akun yang sama tanpa akun duplikat. Pendaftaran pending/rejected yang mencapai 90 hari ditandai untuk peninjauan manual; admin dapat menganonimkan sesuai kebijakan retensi, tanpa scheduler/penghapusan otomatis dan tanpa menghapus histori absensi atau pembayaran.
- Siswa dapat mengikuti beberapa kelas dan program. Keanggotaan kelas wajib konsisten dengan enrollment program. Cegah duplikasi keanggotaan.
- Program, mata pelajaran, harga dan publikasi dikelola admin melalui database. Hanya program yang memenuhi status publikasi yang tampil pada website publik.

### Tagihan dan pembayaran

- Mendukung biaya per pertemuan, per bulan dan per paket. Coverage key dibuat backend: `meeting:{session_id}`, `monthly:YYYY-MM`, `package:{start_date}`. Paket wajib lunas, berlaku, dan memiliki sisa kuota sebelum absensi.
- Tagihan dibuat manual oleh admin. Simpan snapshot harga/cakupan; perubahan harga program tidak mengubah tagihan lama. Tagihan bulanan mengikuti bulan kalender Asia/Jakarta; satu program dengan beberapa kelas tidak menghasilkan tagihan ganda.
- Pembayaran penuh melalui tunai atau transfer di luar sistem, dikonfirmasi admin. Nominal mengikuti invoice. Tidak ada cicilan, pembayaran sebagian, payment gateway, atau upload bukti transfer; nomor referensi transfer dan catatan opsional boleh dicatat.
- Tolak pembayaran ganda dan tagihan valid duplikat untuk cakupan yang sama. Status Hadir/Terlambat mengonsumsi satu kuota paket; pending, Izin, Sakit, dan Alpa tidak. Hitung dari attendance valid, bukan counter terpisah.
- Pembatalan pembayaran/invoice dilakukan dengan void, actor, waktu, alasan, transaksi, locking, constraint dan audit; jangan menghapus atau mengedit histori. Invoice pengganti dan pembayaran pengganti dibuat sebagai transaksi baru. Kuitansi PDF template tetap hanya terbit setelah pembayaran valid dan kuitansi void tetap terlihat berstatus VOID.

### Absensi

- Sesi dibuka/ditutup manual oleh admin. Siswa wajib login, aktif, memiliki keanggotaan sah, dan menggunakan token yang valid pada sesi terbuka.
- Absensi mandiri mensyaratkan pembayaran lunas untuk cakupan program/periode/pertemuan terkait, serta paket yang masih berlaku dan memiliki kuota bila relevan. Jangan memblokir seluruh akun karena tagihan satu program.
- Tolak absensi duplikat, token salah, sesi tertutup dan akses lintas kelas. Gunakan waktu server dan transaksi aman terhadap konkurensi.
- Koreksi atau pengecualian manual hanya oleh admin dengan alasan serta audit. Jangan menghapus histori saat siswa dinonaktifkan atau pembayaran dibatalkan.
- Batas terlambat default 15 menit dan dapat diubah admin melalui pengaturan institusi dalam rentang 0–120 menit; tidak ada konfigurasi per sesi. Hitung dari waktu mulai jadwal, simpan `late_after_at` saat sesi dibuka, gunakan waktu server, dan tepat pada batas tetap Hadir.
- Roster disnapshot saat sesi dibuka. Perubahan membership hanya berlaku untuk sesi berikutnya; siswa inactive tetap ditolak. Siswa di luar roster hanya dapat dicatat admin dengan alasan dan audit tanpa melewati validasi pembayaran/status/kuota. Sesi planned dapat dikoreksi, sedangkan sesi open/closed mempertahankan snapshot jadwal. Penutupan mengubah pending menjadi absent tanpa menimpa status final; gunakan transaksi dan locking untuk race condition.

## 7. Frontend Nuxt dan design system

- Gunakan TypeScript, komponen Vue reusable, composable untuk logic yang berulang, layout terpisah untuk publik, siswa dan admin. Hindari `any` tanpa alasan. Pinia hanya bila diperlukan.
- SSR untuk halaman publik dan rendering client-side dashboard sesuai arsitektur. Jangan menjalankan browser-only API pada SSR; lindungi akses halaman dan tangani expiry session.
- Gunakan client API terpusat sesuai kontrak, cookie credentials dan CSRF. Jangan menyimpan secret, password sementara, token absensi, atau token autentikasi sensitif di localStorage/sessionStorage.
- Profil siswa memakai whitelist: siswa hanya dapat mengubah nomor WhatsApp, alamat, dan asal sekolah sesuai status pendidikan; password melalui endpoint khusus. Field identitas, pendidikan, wali, status akun, program, kelas, dan nomor induk read-only bagi siswa.
- Ikuti DESIGN_SYSTEM: identitas default Bimbel Management dari `institution_settings`, text-based logo, primary `#712CF9`, purple topbar, white sidebar admin, surface putih, light mode, Plus Jakarta Sans sebagai usulan font, Tailwind dan layout responsif. Jangan hardcode nama lembaga, menyediakan custom theme/dark mode, memakai emoji/ikon dekoratif, atau membuat klaim promosi tanpa data aktual.
- Dilarang menggunakan emoji pada seluruh UI. Dilarang ikon dekoratif pada section, judul/subjudul, card program, harga, statistik dan keunggulan. Jangan menempel ikon pada setiap elemen.
- Ikon fungsional hanya jika membantu navigasi/kontrol, misalnya sidebar, pencarian, tutup modal, show/hide password dan spinner. Utamakan tipografi, whitespace, warna dan garis pembatas. Hindari gradient, shadow dan dekorasi berlebihan.
- Gunakan komponen bersama untuk button, input, form error, table, modal, toast, skeleton, pagination dan empty state. Pastikan label, focus, keyboard, kontras dan status tekstual dapat diakses.
- Tampilan mobile harus usable; jangan hanya mengecilkan desktop. Gunakan data API, bukan angka statistik palsu.

## 8. Standar asynchronous — NFR-13 / AC-17

- Tombol pemicu request menampilkan loading indicator dan dinonaktifkan selama request berlangsung. Tambahkan request guard agar klik berulang tidak mengirim mutasi ulang.
- Loading berakhir ketika request selesai/gagal, tanpa delay buatan. Tampilkan feedback sesuai hasil. Aktifkan kembali tombol jika aksi masih valid; pertahankan input ketika gagal.
- Tangani loading awal, empty, success, validation error, server error, timeout dan disconnected. Jangan mengklaim sukses sebelum server mengonfirmasi.
- Saat timeout dengan hasil mutasi tidak diketahui, cek state server sebelum retry; hindari retry mutasi buta. Backend tetap wajib mencegah duplikasi meski frontend dilewati.
- Navigasi biasa tanpa proses asynchronous tidak wajib memakai spinner. Gunakan skeleton untuk pengambilan data awal bila sesuai.

## 9. WebSocket dan Queue

- REST API dan MySQL adalah sumber kebenaran; Reverb/Echo menyampaikan event perubahan, bukan menyimpan transaksi.
- Gunakan database queue dan broadcast setelah transaksi berhasil commit. Kegagalan broadcast tidak membatalkan mutasi yang sudah tersimpan.
- Gunakan private channel sesuai API_SPEC, verifikasi role/ownership, tangani revokasi hak dan logout. Channel `account.{userId}` boleh menyampaikan sinyal perubahan status akun kepada pemilik akun pending/rejected/active. Jangan siarkan token absensi, data pribadi, nominal atau kredensial; gunakan payload minimal dan refetch API terotorisasi.
- Echo dijalankan di client, bukan SSR. Bersihkan listener/subscription saat tidak digunakan; tangani event ganda, tidak berurutan, reconnect dan respons usang.
- Tampilkan status koneksi; ketika terputus, fitur REST tetap berjalan. Reconnect mengambil state terbaru dan sediakan refresh manual.
- Jangan menambah Redis atau Socket.IO tanpa kebutuhan dan persetujuan arsitektur.

## 10. Database, keamanan dan operasi

- Ikuti migration order, tipe data, indeks, aturan uang, waktu dan locking dalam DATABASE. Uji integritas kritis pada MySQL target, bukan hanya SQLite.
- Gunakan data uang presisi tetap; hindari floating point. Simpan dan tampilkan waktu sesuai konvensi spesifikasi (UI Asia/Jakarta).
- Jangan menjalankan `migrate:fresh`, `db:wipe`, `git reset --hard`, force push, penghapusan data atau perintah destruktif lain tanpa persetujuan eksplisit dan verifikasi target. Lindungi perubahan user yang belum di-commit.
- Jangan commit `.env`, secret, kredensial, dump produksi, data pribadi atau bukti transfer asli. Gunakan `.env.example` tanpa secret.
- Lindungi akses file/kuitansi/laporan, validasi upload, batasi data respons, dan cegah formula injection pada export Excel. Gunakan HTTPS/WSS pada deployment produksi.
- Baseline performa MVP: 500 siswa, 50 pengguna aktif, 50 koneksi WebSocket, 50 request absensi/10 detik, p95 REST 1.000 ms, submit absensi/konfirmasi pembayaran 2.000 ms, event setelah commit 3 detik, export XLSX 5.000 baris/PDF 1.000 baris 30 detik. Batasi export di backend, ukur resource dan race condition dengan MySQL; single-server tetap digunakan, tanpa Redis/scaling horizontal/microservices/Kubernetes.

## 11. Pengujian dan Definition of Done

- Backend: feature/unit test sesuai risiko; validasi input, akses role/ownership, autentikasi, duplikasi, transaksi, pembatalan dan audit.
- Frontend: lint/typecheck/build sesuai script tersedia; uji integrasi API, loading/disabled, spam klik, error, timeout, responsive dan aksesibilitas.
- Real-time: uji dua browser/akun, channel tidak sah, event setelah commit, reconnect, listener ganda serta kondisi queue/Reverb gagal.
- Alur kritis: pendaftaran -> approval -> enrollment -> tagihan -> pembayaran penuh -> absensi -> laporan. Uji juga kasus negatif dan konkurensi pada MySQL.
- Jangan menghapus test, menonaktifkan validasi, memalsukan output, atau mengganti pengujian nyata dengan mock untuk menutupi kegagalan.
- Task selesai jika acceptance criteria terkait terpenuhi, pengujian wajib lulus, tidak ada regresi yang diketahui, dokumentasi sesuai, dan blocker dilaporkan. Bila environment tidak memungkinkan pengujian, catat dengan jujur dan jangan menandai selesai.

## 12. Format laporan akhir task

- Task ID dan status (selesai/parsial/blocked).
- Ringkasan perubahan dan file yang diubah.
- FR/NFR/AC yang diverifikasi.
- Perintah pengujian dan hasil aktual (termasuk yang tidak dijalankan beserta alasan).
- Keputusan, asumsi, risiko, dan blocker.
- Rekomendasi task berikutnya tanpa mengeksekusinya.

Instruksi user yang eksplisit dapat mengubah scope, tetapi perubahan keputusan produk harus disinkronkan dengan dokumen dan task terdampak sebelum implementasi. Jangan menyamakan usulan coding agent dengan keputusan yang sudah disetujui.
