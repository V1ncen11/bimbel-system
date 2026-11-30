---
name: nuxt-frontend
description: Gunakan saat membuat atau mereview halaman Nuxt, composable, integrasi REST API, autentikasi browser, state, form, navigasi, dan dashboard.
---

# nuxt-frontend

## Acuan wajib
Baca AGENTS.md, PRD, ARCHITECTURE, API_SPEC, DESIGN_SYSTEM dan task. Gunakan ui-design untuk pekerjaan visual; realtime-websocket untuk subscription.

## Prosedur
1. Identifikasi route, role, kontrak request/response, state dan komponen yang sudah tersedia. Jangan mengarang endpoint atau field.
2. Gunakan TypeScript, layout publik/siswa/admin, komponen reusable dan composable untuk logic berulang. Pinia hanya bila diperlukan. Halaman publik SSR, dashboard client-side sesuai arsitektur.
3. Gunakan client API terpusat, credentials cookie dan CSRF sesuai API_SPEC. Tangani 401/419 dan wajib ganti password; jangan replay mutasi otomatis. Middleware UI bukan pengganti policy server. Jangan simpan secret/session di localStorage.
3a. Akun pending/rejected diarahkan ke halaman status terbatas; rejected dapat resubmit. Jangan menampilkan portal siswa aktif sebelum status approved/active. Conditional form pendidikan menyembunyikan dan mengosongkan school_name/education_level saat not_yet_schooling; siswa hanya mengedit phone, address, school_name yang valid, dan password melalui endpoint khusus.
4. Untuk setiap aksi async, set pending dan guard secara sinkron sebelum await; disable tombol dan cegah submit via Enter/klik ganda. Gunakan spinner dan label proses, tanpa delay buatan. Pulihkan state dengan finally; pertahankan input relevan saat gagal, tampilkan error field dan feedback. Jangan mengaktifkan kembali aksi yang sudah tidak valid (misalnya pembayaran lunas).
5. Tangani loading awal, empty, success, validation error, server error, timeout dan disconnected. Jika hasil mutasi tidak diketahui, refetch sebelum retry. Jangan menampilkan status lunas/hadir sebelum server mengonfirmasi.
6. Ikuti kontrak pagination/filter, format rupiah dan tanggal Asia/Jakarta; token enam digit berupa string. Jangan hardcode statistik, harga, program atau mata pelajaran.
7. Gunakan design tokens, purple topbar #712CF9, white sidebar admin. Tidak ada emoji atau ikon dekoratif pada UI, heading, section atau card; ikon fungsional terbatas sesuai AGENTS. Gunakan label, focus dan keyboard yang dapat diakses.
8. Jalankan lint, typecheck, build dan test yang tersedia; uji mobile, spam klik, error dan role.

## Selesai bila
UI sesuai kontrak dan design system, state request benar, data nyata dari API, pengujian relevan lulus atau blocker tercatat.

Ikuti workflow dan larangan commit/push dalam AGENTS.md. Kerjakan hanya task yang diminta.
