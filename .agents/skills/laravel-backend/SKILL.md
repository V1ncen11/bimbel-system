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
- Pendaftaran mandiri pending sampai disetujui, pendaftaran admin mengikuti aktivasi yang disepakati. Siswa berhenti dinonaktifkan, histori dipertahankan.
- Program, mata pelajaran dan harga dinamis; keanggotaan kelas konsisten dengan enrollment.
- Tagihan manual, snapshot harga, biaya per pertemuan/bulan/paket. Pembayaran penuh tunai/transfer, tanpa cicilan atau payment gateway. Cegah pembayaran/tagihan ganda; koreksi dengan audit dan alasan.
- Absensi memerlukan akun aktif, keanggotaan sah, sesi terbuka, token valid, pelunasan cakupan terkait dan kuota/masa berlaku paket jika relevan. Cegah duplikasi; admin override hanya sesuai aturan audit. Jangan memblokir login karena tagihan.
- Laporan dan kuitansi terotorisasi, filter konsisten, lindungi file dan cegah formula injection XLSX.

## Selesai bila
Kontrak dan aturan bisnis terpenuhi, test relevan lulus, tidak ada perubahan di luar task; catat blocker jika belum dapat diverifikasi.

Ikuti workflow dan larangan commit/push dalam AGENTS.md. Kerjakan hanya task yang diminta.
