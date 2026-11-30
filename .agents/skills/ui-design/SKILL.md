---
name: ui-design
description: Gunakan saat merancang atau mereview layout, design tokens, komponen visual, responsivitas, aksesibilitas dan feedback antarmuka bimbel.
---

# ui-design

## Acuan wajib
Baca AGENTS.md dan DESIGN_SYSTEM, PRD serta task terkait. Gunakan nuxt-frontend jika mengimplementasikan logic API/form.

## Prosedur
1. Identifikasi pengguna (publik, siswa, admin), tujuan halaman dan alur tindakan. Utamakan informasi penting dan hierarki tipografi.
2. Pertahankan #712CF9 sebagai primary, purple topbar + white sidebar admin, light mode, background #F8F9FC, surface putih. Gunakan token warna/spacing/radius dari DESIGN_SYSTEM. Plus Jakarta Sans adalah usulan font, bukan izin menambah dependency sembarangan.
3. Dilarang emoji pada seluruh UI. Dilarang ikon dekoratif pada section, heading/subheading, card program, harga, statistik dan keunggulan. Ikon fungsional hanya ketika membantu kontrol/navigasi (sidebar, pencarian, tutup modal, show/hide password, spinner). Utamakan whitespace, tipografi dan garis pembatas; hindari gradient/shadow/dekorasi berlebihan.
4. Gunakan komponen reusable untuk button, input, table, dialog, toast, skeleton, status dan empty/error state. Loading tombol + disable + guard selama request; tidak ada delay buatan. Konfirmasi tindakan sensitif dan alasan bila diwajibkan.
5. Landing page menampilkan identitas lembaga dari `institution_settings` dengan nama sementara Bimbel Management dan text-based logo; jangan hardcode nama di komponen. Program/harga berasal dari API, tanpa klaim/testimoni/statistik promosi palsu. Admin fokus pekerjaan operasional; portal siswa memprioritaskan absensi HP dan navigasi yang mudah. Tidak ada custom theme, dark mode atau upload logo pada MVP.
5a. Form pendaftaran memakai conditional education fields dan persetujuan privasi; status pending/rejected menampilkan halaman terbatas, rejected menyediakan resubmit. Field profil read-only harus tetap jelas, dan password sementara tidak boleh disimpan atau ditampilkan ulang.
6. Uji viewport 360, 768, 1024, 1440 px, overflow lokal tabel, label, fokus keyboard, modal focus trap, kontras dan status tekstual. Hormati reduced motion. Jangan mengandalkan warna saja.
7. Real-time: indikator koneksi dan refresh manual, tidak mengosongkan seluruh dashboard saat event; jangan mengklaim data terbaru ketika disconnected.

## Selesai bila
Tampilan konsisten, responsif, aksesibel, bebas dekorasi terlarang; state loading/error/empty/success diuji dan hasil dilaporkan.

Ikuti workflow dan larangan commit/push dalam AGENTS.md. Kerjakan hanya task yang diminta.
