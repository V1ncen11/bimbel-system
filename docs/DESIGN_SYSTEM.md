# Sistem Desain (Design System)

| Metadata | Nilai |
|---|---|
| Produk | Bimbel Management System (nama sementara) |
| Versi | 1.5 |
| Status | Rancangan awal untuk ditinjau |
| Acuan | PRD v1.7, ARCHITECTURE v1.6, DATABASE v1.5, API_SPEC v1.5 |
| Bahasa antarmuka | Indonesia |

## 1. Tujuan dan arah visual

Modern Minimalist Education: bersih, ramah, profesional, mudah digunakan melalui HP. Navbar ungu terinspirasi Bootstrap, bukan menyalin layout dokumentasinya. Gunakan Nuxt, TypeScript, Tailwind CSS; jangan menambahkan Bootstrap sebagai framework styling. Light mode untuk MVP. Nama, logo, foto dan konten lembaga belum final; gunakan placeholder yang jelas pada development, bukan klaim nyata.

### Aturan Penggunaan Ikon dan Emoji

- Dilarang menggunakan emoji pada seluruh antarmuka aplikasi.
- Dilarang menggunakan ikon dekoratif pada section.
- Jangan menambahkan ikon pada setiap judul atau subjudul.
- Jangan menggunakan ikon dekoratif pada card program,
  card harga, card statistik, dan section keunggulan.
- Utamakan tipografi, whitespace, warna, garis pembatas,
  dan hierarki visual untuk menyampaikan informasi.
- Hindari dekorasi visual yang tidak memiliki fungsi.
- Ikon fungsional hanya digunakan apabila diperlukan
  untuk membantu navigasi dan interaksi pengguna.
- Jangan menambahkan elemen visual secara berlebihan.

## 2. Design tokens

| Token | Nilai | Penggunaan |
|---|---|---|
| primary | #712CF9 | Navbar, CTA, tombol utama |
| primary-hover | #5B21B6 | Hover/pressed |
| secondary | #A78BFA | Dekorasi, grafik |
| primary-soft | #F3EDFF | Menu aktif, selected state |
| background | #F8F9FC | Latar dashboard |
| surface | #FFFFFF | Card, form, tabel, sidebar |
| text | #18181B | Teks utama |
| muted | #64748B | Teks sekunder |
| border | #E2E8F0 | Divider dan border dekoratif |
| success | #15803D | Hadir, lunas, berhasil |
| warning | #92400E | Terlambat, pending |
| danger | #B91C1C | Alpa, gagal, belum lunas |
| info | #1D4ED8 | Informasi, izin |

Definisikan token terpusat melalui CSS variables dan integrasi Tailwind sesuai versi terpasang. Jangan hardcode warna berulang dalam halaman. Gunakan putih pada primary; secondary dan soft violet bukan warna teks kecil pada putih. Gunakan label teks selain warna untuk status. Border input dan fokus harus cukup kontras, tidak hanya mengandalkan token border dekoratif.

## 3. Tipografi, spacing dan ikon

- Font usulan: Plus Jakarta Sans, fallback system-ui, sans-serif. Gunakan sumber font berlisensi dan fallback jika gagal dimuat.
- Body 14–16 px, label 14 px, caption 12–13 px; heading halaman 24–32 px; hero 36–56 px sesuai viewport. Line-height body sekitar 1.5.
- Bobot 400 untuk body, 500–600 untuk label/tombol, 600–700 untuk heading.
- Spacing berbasis 4 px: 4, 8, 12, 16, 24, 32, 48, 64.
- Radius tombol/input 8 px, card/modal 12 px. Shadow lembut, border tipis, hindari gradient berlebihan.
- Lucide Icons dengan ukuran konsisten (16–24 px). Tombol icon-only memiliki accessible name.
- Transisi 150–250 ms; hormati prefers-reduced-motion. Jangan menunda request untuk animasi.

## 4. Layout website publik

Navbar violet dengan text-based logo sementara dan nama lembaga dari `institution_settings` di kiri, menu Beranda, Tentang, Program, Kontak, serta Masuk/Daftar. Jangan hardcode nama lembaga pada komponen. Mobile memakai menu collapsible. Hero putih dengan headline, deskripsi, CTA, dan visual edukasi opsional. Urutan section usulan: hero, program, keunggulan, cara mendaftar, FAQ, kontak, footer ungu gelap. Konten promosi belum ditentukan; jangan mengarang testimoni, jumlah siswa, statistik atau klaim keberhasilan. Upload logo, custom theme dan dark mode di luar MVP.

Card program menggunakan data API program aktif dan dipublikasikan: nama, deskripsi, harga rupiah, jenis biaya (per pertemuan/bulan/paket), dan kuota/masa berlaku jika relevan. CTA daftar menuju formulir dengan pilihan program terkait. Loading, error, empty state wajib tersedia. Tidak ada pembayaran online atau checkout payment gateway.

## 5. Layout admin — pilihan A (disepakati)

- Topbar ungu full-width, tinggi usulan 64 px, logo/nama, tombol toggle sidebar, notifikasi, profil admin.
- Sidebar putih dengan border kanan, lebar usulan 240–256 px; menu aktif soft violet dan teks primary. Sidebar dapat diciutkan; pada mobile menjadi drawer dengan overlay.
- Content background #F8F9FC, padding 16 px mobile dan 24–32 px desktop. Heading, breadcrumb opsional, deskripsi, primary action, filter, lalu konten.
- Kelompok navigasi: Ringkasan (Dashboard); Akademik (Pendaftaran, Data Siswa, Program, Mata Pelajaran, Kelas, Jadwal); Kehadiran (Sesi Absensi, Rekap); Keuangan (Tagihan, Pembayaran, Laporan); Pengaturan (Profil Lembaga, Akun).
- Dashboard: ringkasan siswa aktif, sesi/kehadiran, pendaftaran dan pembayaran; grafik dan aktivitas terbaru berdasarkan API, bukan angka statis. Monitoring sesi menampilkan status koneksi, daftar peserta, status hadir/terlambat/izin/sakit/alpa dan belum absen selama sesi berjalan.
- Halaman master data: heading dan tambah data, pencarian/filter, tabel, pagination, aksi edit/nonaktif sesuai hak akses. Jangan gunakan hapus permanen untuk siswa.
- Form program mendukung jenis biaya, harga, kuota dan masa berlaku paket jika relevan, publikasi dan status aktif. Mata pelajaran dinamis. Form pembayaran menampilkan nominal tagihan read-only, metode tunai/transfer, reference number transfer opsional, dan konfirmasi pembayaran penuh. Tidak ada cicilan, upload bukti transfer, atau nominal pembayaran sebagian. Invoice/payment void diberi penanda jelas dan tidak menghapus histori.
- Laporan absensi dan keuangan menyediakan filter, ringkasan dan export PDF/XLSX sesuai kontrak API; kuitansi PDF tersedia pada pembayaran valid.
- Export menampilkan batas baris dan pesan validasi dalam bahasa Indonesia jika melebihi batas backend: XLSX maksimal 5.000 baris dan PDF maksimal 1.000 baris.

## 6. Layout portal siswa (usulan)

Desktop memakai topbar ungu dengan navigasi horizontal; mobile memakai bottom navigation yang tidak menutupi konten. Menu utama: Beranda, Jadwal, Absensi, Tagihan, Profil. Riwayat kehadiran, kelas, pembayaran dan kuitansi tersedia dari halaman terkait. Tampilkan salam, sesi aktif, jadwal mendatang, tagihan dan status paket jika relevan. Prioritaskan akses absensi melalui HP.

Absensi: tampilkan kelas, sesi, status pembayaran dan input token enam digit (string, menjaga nol di depan). Tombol submit hanya tersedia ketika syarat terpenuhi berdasarkan informasi API. Jika belum lunas, paket berakhir/habis, sesi tertutup, rate limit tercapai, siswa inactive, atau sudah absen, tampilkan alasan yang spesifik. Tampilkan status Hadir/Terlambat dari backend; tepat pada batas toleransi tetap Hadir. Admin melihat roster snapshot dan alasan/audit untuk pengecualian siswa di luar roster. Siswa tetap dapat mengakses portal dan riwayatnya. Backend tetap menentukan validitas akhir. Jangan menampilkan token sesi kepada siswa melalui API/event.

Pendaftaran menggunakan conditional form untuk status pendidikan `schooling`, `not_yet_schooling`, dan `graduated`. Asal sekolah dan tingkat pendidikan wajib untuk schooling/graduated, disembunyikan dan dikosongkan untuk not_yet_schooling, serta memakai label Asal Sekolah Terakhir/Pendidikan Terakhir untuk graduated. Nama sekolah berupa text input dan tingkat pendidikan berupa select jenjang. Nomor WhatsApp dan persetujuan privasi wajib; data wali wajib untuk siswa di bawah umur. Pada review admin, tampilkan status verifikasi wali manual, waktu, verifier, versi kebijakan, dan catatan konfirmasi; approval harus terblokir bila belum terkonfirmasi. Tampilkan penjelasan privasi tanpa mengumpulkan data di luar scope.

Pending dan rejected memiliki halaman status terbatas setelah login: status, informasi minimum, dan logout; rejected juga memiliki aksi pengajuan ulang. Jangan tampilkan navigasi portal siswa aktif sebelum akun approved dan active. Password sementara admin-registration hanya ditampilkan sekali kepada admin terotorisasi; jangan menyimpan atau menampilkan ulang credential. Siswa melihat field nama, email, tanggal lahir, jenis kelamin, status pendidikan, tingkat pendidikan, data wali, status akun, program, kelas, dan nomor induk sebagai read-only; siswa hanya dapat mengubah nomor WhatsApp, alamat, asal sekolah yang sesuai status, serta password melalui halaman khusus.

## 7. Komponen reusable

| Komponen | Ketentuan |
|---|---|
| AppButton | Primary, secondary, outline, danger; idle, hover, focus, disabled, loading |
| AppInput / AppSelect / AppTextarea | Label nyata, bantuan, required, error inline, disabled/read-only |
| AppCard / StatCard | Hierarki konsisten, angka dan label jelas |
| AppTable | Header, empty/loading/error, pagination, overflow lokal mobile |
| StatusBadge | Label status Indonesia dan warna semantik |
| ConfirmDialog | Judul, konsekuensi, batal dan konfirmasi; alasan wajib untuk koreksi/pembatalan sesuai aturan |
| AppToast | Feedback singkat success/error/info; error field tetap inline |
| AppSkeleton | Placeholder mengikuti ukuran konten |
| EmptyState / ErrorState | Pesan spesifik, tindakan relevan atau retry |
| ConnectionIndicator | Terhubung, menyambung ulang, terputus |

Nama komponen adalah usulan; gunakan satu implementasi bersama untuk kedua portal bila sesuai. Jangan menambah library UI tanpa kebutuhan yang jelas. Grafik bar untuk perbandingan, line untuk tren dan donut untuk proporsi; sertakan ringkasan teks, hindari dekorasi berlebihan. Library chart dipilih saat setup.

## 8. Standar interaksi asynchronous (NFR-13 / AC-17)

- Tombol yang memicu request menampilkan spinner dan label proses, serta disabled selama request berlangsung. Gunakan guard sinkron sebelum await untuk mencegah submit via klik maupun Enter berulang.
- Jangan gunakan delay buatan. Pulihkan state pada success/error/finally; setelah sukses, ikuti state domain (contoh: tagihan lunas tidak bisa dibayar ulang).
- Pertahankan input yang relevan saat gagal; jangan menyimpan password atau token sensitif secara persisten. Tampilkan pesan validasi server di field terkait.
- Aksi login: Masuk...; daftar: Mendaftarkan...; simpan: Menyimpan...; absensi: Memproses absensi...; konfirmasi pembayaran: Mengonfirmasi...; export: Menyiapkan laporan...; sesi: Membuka sesi.../Menutup sesi....
- Loading tabel/halaman memakai skeleton atau indikator yang sesuai; jangan kosongkan seluruh dashboard setiap event real-time. Navigasi biasa tidak wajib spinner jika tidak ada proses asynchronous.
- Frontend tidak menggantikan unique constraint, transaction, locking, authorization, dan validasi backend. Jangan retry mutasi otomatis tanpa mekanisme aman.
- Konfirmasi tindakan sensitif (menutup sesi, menonaktifkan siswa, membatalkan pembayaran) melalui dialog; alasan jika diwajibkan aturan bisnis.

## 9. Real-time UI

Gunakan Echo client sesuai arsitektur. Event private channel memicu refresh data terkait setelah transaksi berhasil; hindari duplikasi update dan refetch berlebihan. Status koneksi harus terlihat di halaman monitoring. Jika terputus, tampilkan informasi bahwa data mungkin belum terbaru, sediakan refresh manual dan ambil ulang data saat reconnect. REST API tetap berfungsi. Jangan mengubah status lunas/hadir secara optimistis sebelum konfirmasi API. Jangan memperlihatkan data pribadi pengguna lain dalam toast atau event. Perubahan status sesi/pembayaran memperbarui ketersediaan tombol absensi.

## 10. Responsivitas dan aksesibilitas

Mobile-first; uji lebar 360, 768, 1024 dan 1440 px sebagai viewport contoh. Card/grid menyesuaikan ruang. Form satu kolom pada HP. Tabel lebar boleh scroll horizontal di dalam container, bukan seluruh halaman. Target sentuh usulan 44 px. Gunakan semantic HTML, label input, focus-visible, navigasi keyboard, modal focus trap dan pemulihan fokus. Gunakan aria-live untuk feedback dinamis yang penting. Kontras teks normal minimal 4.5:1 dan teks besar minimal 3:1 sebagai target. Jangan gunakan warna saja untuk menyampaikan makna.

## 11. Format data dan feedback

Bahasa Indonesia, mata uang IDR (contoh Rp250.000), tanggal Indonesia dan waktu Asia/Jakarta; ikuti kontrak API untuk penyimpanan data. Gunakan status domain dari backend dan mapping label terpusat. Jangan menganggap status pending sebagai lunas atau belum absen sebagai alpa sebelum sesi ditutup. Pesan error ramah pengguna, tanpa stack trace. Untuk export tampilkan kegagalan dan hanya menyatakan file siap setelah respons berhasil.

## 12. Kriteria penerimaan UI

- Navbar publik dan topbar admin menggunakan primary; sidebar admin putih dan menu aktif jelas.
- Seluruh halaman utama konsisten menggunakan token dan reusable components.
- Form dapat digunakan dengan keyboard dan HP; error field jelas.
- Klik/Enter berulang tidak memicu submit ganda; spinner berhenti saat request selesai, termasuk kegagalan.
- Harga program berasal dari API dan format periode tepat; tagihan lama tidak ikut berubah ketika harga diperbarui.
- Pembayaran hanya penuh; absensi terkunci dengan alasan saat syarat tidak terpenuhi.
- Monitoring diperbarui ketika event diterima dan sinkron kembali setelah reconnect.
- Tidak ada akses data lintas siswa; UI tidak menggantikan authorization backend.
- Loading, empty, success, error, disconnected states diuji; reduced motion dihormati.
- Conditional validation pendidikan, akses terbatas pending/rejected, forced password change, dan feedback password sementara diuji tanpa menyimpan credential di browser.

## 13. Keputusan terbuka dan batasan

Layout admin A dan warna navbar disepakati. Detail landing page, portal siswa, font, ukuran, komponen dan grafik di atas adalah rekomendasi awal untuk ditinjau. Branding MVP menggunakan Bimbel Management, institution_settings, dan text-based logo; branding final, aset ilustrasi, konten, library chart dan wireframe final dapat ditetapkan kemudian. Dark mode, custom theme, upload logo, payment gateway dan fitur di luar PRD tidak termasuk MVP. Jika ada konflik aturan bisnis, rujuk PRD dan minta keputusan sebelum mengubah scope. Dokumen ini adalah panduan desain, bukan implementasi atau hasil pengujian UI.
