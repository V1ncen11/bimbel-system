---
name: laravel-backend
description: Gunakan saat mengimplementasikan atau mereview REST API Laravel, autentikasi Sanctum, authorization, validasi, pendaftaran, akademik, absensi, billing, pembayaran, dan laporan.
---

# laravel-backend

## Acuan wajib
Baca AGENTS.md, PRD, ARCHITECTURE, API_SPEC, DATABASE dan task terkait. Gunakan database-design untuk perubahan skema/transaksi dan realtime-websocket untuk broadcasting.

## Prosedur
1. Cocokkan FR/NFR/AC dan kontrak endpoint dengan versi framework terpasang. Hentikan bagian yang bergantung pada keputusan terbuka.
2. Periksa route, middleware, policy, model dan test yang sudah ada. Gunakan Form Request, Eloquent, API Resource dengan whitelist, dan service/action hanya bila alur kompleks memerlukannya.
3. Terapkan Sanctum session cookie, CSRF, status aktif, role, ownership dan pembatasan akses saat wajib mengganti password. Identitas siswa berasal dari session. Gunakan rate limiting untuk login, pendaftaran dan token.
4. Ikuti /api/v1, envelope JSON, pagination, HTTP status dan error code persis menurut API_SPEC. Jangan bocorkan data pribadi atau detail exception. Respons file mengikuti kontrak terpisah.
5. Gunakan transaksi dan locking yang sesuai DATABASE untuk mutasi kritis; emit event setelah commit. Jangan mengandalkan frontend untuk integritas.
6. Uji kasus positif, negatif, akses lintas role dan ownership. Periksa diff dan laporkan hasil nyata.

## Aturan domain
- Pendaftaran mandiri pending sampai disetujui; akun pending/rejected boleh login dengan akses terbatas status/minimum info/logout, tetapi tidak boleh mengakses portal siswa aktif. Rejected dapat resubmit dengan akun yang sama. Pendaftaran admin menghasilkan password sementara acak 24 jam yang ditampilkan sekali dengan no-store dan wajib diganti. Siswa berhenti dinonaktifkan, histori dipertahankan.
- Validasi `education_status` (`schooling`, `not_yet_schooling`, `graduated`) harus kondisional: school_name dan education_level wajib untuk `schooling` dan `graduated`, serta NULL untuk `not_yet_schooling`. Data wali wajib untuk siswa di bawah umur; admin harus memverifikasi konfirmasi langsung dan mencatat hasil, waktu, actor, versi kebijakan, serta catatan sebelum approval. Jangan gunakan OTP, tanda tangan digital, upload KTP, atau integrasi pihak ketiga.
- Program, mata pelajaran dan harga dinamis; keanggotaan kelas konsisten dengan enrollment.
- Tagihan manual dengan coverage key backend `meeting:{session_id}`, `monthly:YYYY-MM`, atau `package:{start_date}`; snapshot harga/cakupan. Bulan mengikuti Asia/Jakarta, jatuh tempo opsional, paket wajib lunas/berlaku/berkuota, dan paket aktif tidak boleh overlap. Pembayaran penuh tunai/transfer, tanpa cicilan, payment gateway, atau upload bukti; reference transfer opsional. Cegah pembayaran/tagihan valid ganda; void dan invoice replacement memakai transaksi, locking, alasan dan audit.
- Absensi memerlukan akun aktif, keanggotaan sah, sesi terbuka, token valid, pelunasan cakupan terkait dan kuota/masa berlaku paket jika relevan. Terapkan maksimal lima percobaan token salah per menit per siswa-sesi; admin dapat merotasi token aktif dan wajib mencatat audit. Cegah duplikasi; admin override hanya sesuai aturan audit. Jangan memblokir login karena tagihan.
- Toleransi terlambat default 15 menit dikonfigurasi pada pengaturan institusi dalam rentang 0–120 menit, tanpa konfigurasi per sesi; hitung dari waktu mulai jadwal, snapshot `late_after_at` saat open, tepat pada batas tetap present dan setelahnya late. Roster disnapshot saat open; siswa inactive tetap ditolak, pengecualian di luar roster wajib alasan/audit dan tidak melewati pembayaran/status/kuota. Planned dapat dikoreksi, open/closed mempertahankan snapshot jadwal. Gunakan transaksi/locking untuk race check-in, koreksi dan close.
- Laporan dan kuitansi terotorisasi, filter konsisten, lindungi file dan cegah formula injection XLSX.
- Pending/rejected yang mencapai 90 hari ditandai untuk review manual; anonimisasi hanya melalui aksi admin sesuai kebijakan, tanpa scheduler/penghapusan otomatis dan tanpa menghapus histori absensi/pembayaran.

## Selesai bila
Kontrak dan aturan bisnis terpenuhi, test relevan lulus, tidak ada perubahan di luar task; catat blocker jika belum dapat diverifikasi.

Ikuti workflow dan larangan commit/push dalam AGENTS.md. Kerjakan hanya task yang diminta.
