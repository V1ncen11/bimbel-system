---
name: testing
description: Gunakan saat membuat, menjalankan atau mereview pengujian backend, frontend, integrasi API, MySQL, keamanan, WebSocket dan acceptance criteria.
---

# testing

## Acuan wajib
Baca AGENTS.md, PRD bagian AC, DATABASE bagian pengujian, API_SPEC bagian 12, DESIGN_SYSTEM dan TASKS bila tersedia.

## Prosedur
1. Petakan task ID ke FR/NFR/AC dan risiko; periksa script/test runner yang benar-benar tersedia. Gunakan data sintetis dan environment pengujian terisolasi. Jangan menjalankan perintah destruktif tanpa izin dan verifikasi target.
2. Backend: uji autentikasi/CSRF, role/ownership, status akun, validasi input, error code dan response contract. Uji pendaftaran/approval, enrollment, invoice, pelunasan, absensi dan laporan sesuai cakupan task.
2a. Untuk DEC-001, uji conditional validation pendidikan, privacy consent, guardian consent manual oleh admin beserta metadata dan blokir approval sebelum konfirmasi, resubmit rejected tanpa akun duplikat, akses terbatas pending/rejected, password sementara expiry/forced change, admin reset dengan alasan, revokasi session, serta penandaan retensi 90 hari dan anonimisasi manual tanpa menghapus histori absensi/pembayaran.
3. MySQL: uji FK, unique, rollback, locking dan request bersamaan pada operasi kritis. Jangan mengganti verifikasi MySQL dengan SQLite/mock saja.
4. Pembayaran: tolak cicilan, pembayaran sebagian, payment gateway/upload bukti, pembayaran ganda, tagihan valid duplikat dan akses lintas siswa; uji coverage key, snapshot harga/cakupan, bulan kalender, due date opsional, paket overlap/kuota/masa berlaku, void invoice/payment, replacement, receipt valid/VOID, audit dan histori absensi. Absensi: tolak token salah, lebih dari lima percobaan salah per menit per siswa-sesi, sesi tertutup, duplikasi, siswa tidak aktif, belum lunas dan paket kedaluwarsa/habis; uji rotasi token dan auditnya. Jangan menetapkan aturan OD yang belum disepakati dalam test.
4a. Untuk DEC-002, uji toleransi 15 menit dan rentang konfigurasi 0–120 menit, tepat pada batas tetap Hadir, snapshot `late_after_at`, perubahan konfigurasi setelah open, snapshot roster, membership/jadwal setelah open, siswa inactive, pengecualian admin dengan audit, serta race check-in/koreksi/close pada MySQL.
5. Frontend: lint/typecheck/build sesuai script; uji loading/disabled/guard termasuk Enter, timeout dan retry aman, input saat gagal, responsif serta aksesibilitas. Periksa identitas dari institution_settings, tidak ada hardcode brand, larangan emoji/ikon dekoratif, dan tidak ada klaim promosi palsu.
5a. Untuk DEC-004, load test baseline 500 siswa, 50 pengguna aktif, 50 koneksi WebSocket dan 50 request absensi/10 detik. Ukur p95 REST <=1.000 ms, submit absensi/konfirmasi pembayaran <=2.000 ms, event setelah commit <=3 detik, XLSX 5.000 baris/PDF 1.000 baris <=30 detik; catat environment, data, concurrency, durasi, CPU/RAM/disk, DB, queue, failed jobs, WebSocket, error dan race condition.
6. WebSocket: uji dua browser, channel ilegal, event pasca-commit, revokasi, reconnect/refetch dan REST saat Reverb/queue gagal. Uji ekspor sesuai filter dan akses.
7. Catat perintah, hasil aktual, test gagal/tidak dijalankan dan alasan. Jangan menonaktifkan test/validasi untuk membuat hasil lulus. Periksa diff dan regresi relevan.

## Selesai bila
Semua AC task diverifikasi, pengujian wajib lulus. Jika environment tidak memungkinkan, status parsial/blocked, bukan selesai. Laporkan ke user dan berhenti sebelum task berikutnya.

Ikuti workflow dan larangan commit/push dalam AGENTS.md. Kerjakan hanya task yang diminta.
