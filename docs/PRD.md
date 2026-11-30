# Dokumen Kebutuhan Produk (PRD)

| Metadata | Nilai |
|---|---|
| Produk | Bimbel Management System (nama sementara) |
| Versi | 1.1 |
| Status | Acuan MVP — menunggu peninjauan keputusan terbuka |
| Platform | Aplikasi web responsif |
| Model sistem | Single-tenant |
| Bahasa | Indonesia |
| Zona waktu | Asia/Jakarta |

## 1. Gambaran Umum Produk

Sistem Informasi Bimbingan Belajar adalah aplikasi web untuk satu lembaga bimbel yang mengintegrasikan informasi publik, pendaftaran siswa, pengelolaan program, kelas dan jadwal, absensi, monitoring real-time, serta laporan kehadiran.

### 1.1 Tujuan

- Mempermudah calon siswa memperoleh informasi dan mendaftar.
- Memusatkan data siswa, kelas, jadwal dan kehadiran.
- Memungkinkan siswa aktif melakukan absensi mandiri melalui akun pribadi.
- Memungkinkan admin memonitor kehadiran secara real-time tanpa refresh manual.
- Mengurangi pekerjaan rekap manual melalui laporan Excel dan PDF.

## 2. Jenis Pengguna dan Hak Akses

| Hak akses | Guest | Siswa | Admin |
|---|---|---|---|
| Mengakses website publik | Ya | Ya | Ya |
| Mengajukan pendaftaran | Ya | Tidak | Ya (input manual) |
| Login | Ya | Ya | Ya |
| Mengakses portal siswa pribadi | Tidak | Ya | Tidak |
| Melihat kelas, jadwal dan kehadiran pribadi | Tidak | Ya | Tidak |
| Melakukan absensi pribadi | Tidak | Ya | Tidak |
| Mengelola pendaftaran dan siswa | Tidak | Tidak | Ya |
| Mengelola program, kelas dan jadwal | Tidak | Tidak | Ya |
| Membuka/menutup sesi absensi | Tidak | Tidak | Ya |
| Memantau, mengoreksi dan mengekspor kehadiran | Tidak | Tidak | Ya |

Guest adalah pengunjung yang belum terautentikasi, bukan role akun yang disimpan. Role akun terautentikasi adalah Student (Siswa) dan Admin. Akun pengajar dan orang tua berada di luar MVP. Seluruh operasi yang dilindungi wajib menerapkan otorisasi pada backend.

## 3. Ruang Lingkup

### 3.1 Termasuk dalam MVP

- Website publik: landing page, profil lembaga, informasi program, pendaftaran dan login.
- Pendaftaran mandiri dan pendaftaran langsung oleh admin.
- Persetujuan/penolakan pendaftaran mandiri dan aktivasi akun siswa.
- Portal siswa: dashboard, kelas, jadwal, absensi, riwayat dan profil.
- Dashboard admin: pengelolaan siswa, program, kelas, keanggotaan, jadwal dan absensi.
- Sesi absensi manual menggunakan token enam digit.
- Monitoring absensi, pembaruan sesi dan notifikasi pendaftaran secara real-time.
- Laporan kehadiran dengan filter dan ekspor Excel (.xlsx) serta PDF (.pdf).

### 3.2 Di Luar MVP

- Multi-tenant, akun pengajar dan portal orang tua.
- Pembayaran online, ujian online dan pengelolaan materi pembelajaran (LMS).
- Absensi menggunakan QR Code, GPS dan pengenalan wajah.
- Pembukaan atau penutupan sesi absensi secara otomatis.
- Pengajuan izin oleh siswa dan notifikasi WhatsApp otomatis.
- Aplikasi mobile native.

## 4. Proses dan Aturan Bisnis

### 4.1 Pendaftaran Siswa

Pendaftaran mandiri: Guest mengisi formulir → Pending (menunggu verifikasi) → Admin menyetujui atau menolak → Akun yang disetujui diaktifkan dan siswa ditempatkan ke satu atau beberapa kelas → Siswa login dan mengakses sesi yang sesuai dengan haknya.

Pendaftaran manual: Admin memasukkan data siswa → Pendaftaran langsung disetujui → Akun diaktifkan dan kelas ditentukan → Siswa menerima kredensial sementara secara aman → Siswa mengganti password sementara saat login pertama.

Usulan field pendaftaran (ditinjau sebelum implementasi): nama lengkap, jenis kelamin, tanggal lahir, asal sekolah, tingkat pendidikan/kelas, alamat, nomor WhatsApp siswa, nama dan nomor WhatsApp orang tua/wali, program yang diminati, email dan password (pendaftaran mandiri). Hanya kumpulkan data yang diperlukan untuk operasional; kontak wali tidak harus memiliki akun tersendiri. Ketentuan field wajib/opsional dan retensi data harus difinalisasi sebelum implementasi.

Aturan:

- Pendaftaran mandiri memerlukan persetujuan admin; pendaftaran manual tidak memerlukan persetujuan tambahan.
- Status pendaftaran: Pending (Menunggu), Approved (Disetujui), Rejected (Ditolak).
- Akun berstatus Pending dan Rejected tidak dapat mengakses fitur siswa yang dilindungi.
- Email harus unik antar akun dan pengajuan pendaftaran Pending yang duplikat harus dicegah.
- Nomor induk siswa yang unik dibuat otomatis oleh sistem.
- Password, termasuk password sementara, wajib di-hash; jangan pernah mengekspos atau mencatat kredensial dalam bentuk teks biasa.
- Admin dapat menonaktifkan siswa tanpa menghapus riwayat kehadiran.
- Hanya siswa aktif dengan keanggotaan kelas yang sesuai yang dapat melakukan absensi.
- Persetujuan dan pembuatan akun harus bersifat atomik dan aman terhadap persetujuan ganda.

### 4.2 Program, Kelas dan Jadwal

- Satu program memiliki banyak kelas; satu kelas merupakan bagian dari satu program.
- Satu siswa dapat mengikuti banyak kelas dan satu kelas dapat memiliki banyak siswa (many-to-many).
- Satu kelas dapat memiliki beberapa jadwal mingguan dengan hari, jam mulai dan jam selesai.
- Admin mengelola keanggotaan dan jadwal; keanggotaan duplikat tidak diperbolehkan.
- Siswa hanya dapat melihat keanggotaan kelasnya sendiri dan jadwal terkait.
- Riwayat kehadiran harus tetap tersimpan meskipun keanggotaan dihapus atau siswa dinonaktifkan.
- Template jadwal dibedakan dari sesi absensi aktual yang memiliki tanggal pelaksanaan.

### 4.3 Sesi Absensi

1. Admin memilih kelas dan jadwal serta membuka sesi absensi bertanggal secara manual.
2. Sistem menghasilkan token enam digit dan menyediakan sesi bagi siswa yang berhak.
3. Siswa login, memilih sesi aktif dan memasukkan token.
4. Laravel memvalidasi autentikasi, status aktif siswa, keanggotaan, status sesi terbuka, token dan duplikasi absensi.
5. Sistem menyimpan kehadiran dengan timestamp yang dihasilkan server.
6. Setelah transaksi database berhasil di-commit, sebuah event memicu pembaruan dashboard secara real-time.
7. Admin memantau dan dapat mencatat/mengoreksi kehadiran disertai alasan.
8. Admin menutup sesi secara manual. Siswa tanpa catatan status ditandai Alpa; catatan kehadiran, Izin dan Sakit yang sudah ada tetap dipertahankan.

Aturan:

- Login wajib untuk absensi mandiri siswa; identitas berasal dari akun yang terautentikasi.
- Satu siswa hanya dapat memiliki satu catatan absensi per sesi; terapkan constraint keunikan di database.
- Sesi tertutup wajib menolak absensi mandiri lanjutan meskipun UI masih menampilkan sesi terbuka.
- Token wajib divalidasi di server; batasi frekuensi percobaan menebak token dan jangan mengekspos token kepada siswa melalui respons API atau broadcast.
- Admin membagikan token kepada peserta yang berhak melalui cara terpisah. Absensi berbasis token tidak membuktikan kehadiran fisik.
- Pembukaan, penutupan dan pencatatan absensi harus menangani permintaan bersamaan secara konsisten.
- Koreksi admin mencatat admin yang bertanggung jawab, alasan, waktu serta status lama dan baru.
- Kelayakan siswa dalam laporan historis tidak boleh berubah secara retroaktif ketika keanggotaan kelas berubah. Usulan teknis: simpan snapshot daftar siswa yang berhak saat sesi dibuka.
- MVP tidak memerlukan scheduler atau cron untuk membuka/menutup sesi otomatis.

Status kehadiran:

| Status | Arti |
|---|---|
| Hadir | Absensi valid dalam rentang waktu tepat waktu yang diizinkan |
| Terlambat | Absensi valid setelah batas keterlambatan selama sesi masih terbuka |
| Izin | Ketidakhadiran dengan izin yang dicatat admin |
| Sakit | Ketidakhadiran karena sakit yang dicatat admin |
| Alpa | Ketidakhadiran tanpa keterangan, ditetapkan saat sesi ditutup atau melalui koreksi admin |

Belum absen merupakan status tampilan bagi siswa yang berhak tetapi belum memiliki catatan absensi selama sesi terbuka, bukan status akhir ketidakhadiran. Batas keterlambatan yang tepat masih merupakan keputusan terbuka.

### 4.4 Laporan

- Admin dapat memfilter berdasarkan tanggal, rentang tanggal/bulan, program, kelas, siswa dan status kehadiran.
- Tampilkan baris detail dan jumlah ringkasan untuk lima status kehadiran.
- Ekspor Excel menyediakan data tabel terstruktur yang dapat diolah kembali beserta ringkasan.
- Ekspor PDF menyediakan identitas lembaga, periode, ringkasan, baris detail dan tanggal cetak dalam layout siap cetak.
- Kedua ekspor menggunakan filter dan otorisasi yang sama dengan laporan di layar, bukan hanya halaman paginasi yang sedang ditampilkan.

### 4.5 Perilaku Real-time

- Laravel REST API dan MySQL tetap menjadi sumber kebenaran untuk seluruh operasi bisnis.
- Event hanya di-broadcast setelah commit database berhasil.
- Baris dan statistik absensi admin diperbarui tanpa refresh manual.
- Siswa yang berhak melihat sesi baru dan sesi yang ditutup tanpa refresh manual.
- Admin yang terhubung menerima notifikasi dalam aplikasi untuk pendaftaran baru.
- Status pendaftaran diperbarui pada halaman status pendaftaran yang terhubung dan terotorisasi; data pendaftar lain tidak dapat diakses. Mekanisme akses aman sebelum persetujuan masih merupakan keputusan desain terbuka.
- Gunakan private channel yang terotorisasi untuk event yang dilindungi. Kirim payload minimal; jangan pernah menyiarkan kredensial, token absensi atau data pribadi yang tidak diperlukan.
- Jika WebSocket gagal, operasi REST tetap berfungsi. Sediakan mekanisme refresh dan ambil ulang data terbaru saat koneksi kembali.
- Tangani event duplikat atau yang datang tidak berurutan dengan aman; jangan menggandakan jumlah kehadiran.

## 5. Kebutuhan Fungsional

### 5.1 Guest — Website Publik

| ID | Kebutuhan |
|---|---|
| FR-G01 | Melihat landing page |
| FR-G02 | Melihat profil lembaga |
| FR-G03 | Melihat informasi program |
| FR-G04 | Mengajukan pendaftaran mandiri |
| FR-G05 | Mengakses login |

### 5.2 Siswa — Portal Siswa

| ID | Kebutuhan |
|---|---|
| FR-S01 | Melihat dashboard pribadi |
| FR-S02 | Melihat kelas yang diikuti |
| FR-S03 | Melihat jadwal kelas sendiri |
| FR-S04 | Melihat sesi absensi aktif yang dapat diikuti |
| FR-S05 | Melakukan absensi menggunakan token |
| FR-S06 | Melihat riwayat kehadiran pribadi |
| FR-S07 | Melihat dan memperbarui field profil yang diizinkan |
| FR-S08 | Mengubah password |
| FR-S09 | Logout |

### 5.3 Admin — Dashboard Admin

| ID | Kebutuhan |
|---|---|
| FR-A01 | Melihat statistik dashboard |
| FR-A02 | Meninjau, menyetujui atau menolak pendaftaran |
| FR-A03 | Mendaftarkan siswa secara langsung |
| FR-A04 | Mengelola data dan status aktif siswa |
| FR-A05 | Mengelola program |
| FR-A06 | Mengelola kelas |
| FR-A07 | Mengelola keanggotaan kelas |
| FR-A08 | Mengelola jadwal kelas |
| FR-A09 | Membuka dan menutup sesi absensi secara manual |
| FR-A10 | Memantau kehadiran siswa |
| FR-A11 | Mencatat dan mengoreksi kehadiran dengan informasi audit |
| FR-A12 | Melihat dan memfilter laporan kehadiran |
| FR-A13 | Mengelola profil lembaga |
| FR-A14 | Mengubah password |
| FR-A15 | Logout |
| FR-A16 | Mengekspor laporan kehadiran sesuai filter ke Excel |
| FR-A17 | Mengekspor laporan kehadiran sesuai filter ke PDF |

### 5.4 Kebutuhan Real-time

| ID | Kebutuhan |
|---|---|
| FR-RT01 | Memperbarui monitoring absensi tanpa refresh manual |
| FR-RT02 | Memperbarui statistik kehadiran secara otomatis |
| FR-RT03 | Menampilkan sesi yang baru dibuka kepada siswa terhubung yang berhak |
| FR-RT04 | Menonaktifkan formulir absensi ketika sesi ditutup |
| FR-RT05 | Memberi notifikasi pendaftaran baru kepada admin yang terhubung |
| FR-RT06 | Memperbarui status pendaftaran pada halaman terhubung yang terotorisasi |

Total: 37 kebutuhan fungsional (5 Guest + 9 Siswa + 17 Admin + 6 Real-time).

## 6. Kebutuhan Nonfungsional

| ID | Aspek | Ketentuan |
|---|---|---|
| NFR-01 | Responsivitas | Alur utama berfungsi pada smartphone, tablet dan desktop |
| NFR-13 | Pencegahan multiple submission | Tombol yang memicu request harus menampilkan loading indicator dan dinonaktifkan selama request berlangsung untuk mencegah pengiriman berulang. Backend tetap wajib mencegah duplikasi data. |
| NFR-02 | Keamanan autentikasi | Laravel Sanctum; konfigurasi session/cookie dan CSRF yang aman untuk browser |
| NFR-03 | Otorisasi | Terapkan role, kepemilikan data dan akses private channel pada backend |
| NFR-04 | Integritas data | Constraint database dan transaksi mencegah duplikasi serta kondisi tidak konsisten |
| NFR-05 | Privasi | Batasi data pribadi bagi pengguna terotorisasi; minimalkan pengumpulan data dan payload event |
| NFR-06 | Kemudahan pemeliharaan | Kode konsisten, modular dan kontrak API terdokumentasi |
| NFR-07 | Kemudahan penggunaan | Antarmuka, umpan balik dan navigasi yang jelas dalam bahasa Indonesia |
| NFR-08 | Validasi | Umpan balik frontend dan validasi otoritatif di backend |
| NFR-09 | Penanganan kesalahan | Tangani kondisi loading, empty, success, failure dan disconnected; pemulihan melalui REST |
| NFR-10 | Lokalisasi | UI bahasa Indonesia dan penyajian waktu Asia/Jakarta; timestamp server konsisten |
| NFR-11 | Perlindungan data | Hash password, lindungi secrets, gunakan HTTPS di produksi dan pelihara backup |
| NFR-12 | Aksesibilitas | Input berlabel, navigasi keyboard, fokus terlihat dan kontras terbaca |

### Standar Interaksi Asynchronous

- Tombol yang memicu request asynchronous wajib
  menampilkan loading indicator.
- Tombol dinonaktifkan selama request berlangsung.
- Mencegah pengiriman request berulang akibat spam klik.
- Loading state berakhir setelah request berhasil
  atau gagal, tanpa delay buatan.
- Menampilkan feedback keberhasilan atau kegagalan.
- Tombol dapat digunakan kembali ketika request gagal.
- Data input tetap dipertahankan jika request gagal.
- Backend wajib mencegah duplikasi transaksi meskipun
  validasi frontend dilewati.
- Navigasi biasa tidak wajib menggunakan loading
  indicator apabila tidak memerlukan proses asynchronous.

## 7. Teknologi dan Batasan Teknis

| Komponen | Teknologi |
|---|---|
| Backend | Laravel REST API |
| Frontend | Nuxt + TypeScript |
| Styling | Tailwind CSS |
| Database | MySQL |
| Autentikasi | Laravel Sanctum |
| Server real-time | Laravel Reverb |
| Client real-time | Laravel Echo + Pusher JS |
| Pekerjaan latar belakang | Laravel Database Queue |
| State management | Pinia jika diperlukan |
| Reverse proxy | Nginx |
| Version control | Git / GitHub |
| Pengujian API | Postman dan pengujian otomatis |

Gunakan aplikasi backend/ dan frontend/ terpisah dalam satu repository. Halaman publik harus mendukung SEO; dashboard yang dilindungi memprioritaskan kemudahan penggunaan. Redis belum diperlukan untuk deployment awal pada satu server. Versi paket, topologi autentikasi, nama channel, skema API dan detail deployment dibahas dalam spesifikasi teknis berikutnya.

## 8. Kriteria Penerimaan (Acceptance Criteria)

| ID | Kebutuhan terkait | Kondisi lulus |
|---|---|---|
| AC-01 | FR-G01–05, FR-A02 | Pengunjung dapat melihat halaman publik dan mendaftar; admin dapat menyetujui/menolak; pengguna Pending/Rejected tidak dapat mengakses portal yang dilindungi |
| AC-02 | FR-A03–04, FR-S08 | Admin dapat mendaftarkan siswa langsung; password sementara wajib diganti; email duplikat ditolak |
| AC-03 | FR-G05, FR-S09, FR-A15 | Akun valid dapat login/logout; endpoint yang dilindungi menolak permintaan tanpa autentikasi |
| AC-04 | FR-A05–08, FR-S02–03 | Admin mengelola program, kelas, keanggotaan dan jadwal; siswa dapat mengikuti beberapa kelas dan hanya melihat jadwal sendiri |
| AC-05 | FR-A09, FR-S04–05 | Admin membuka sesi manual; siswa aktif yang berhak dengan token benar berhasil absen satu kali |
| AC-06 | FR-S05, NFR-04 | Token salah, siswa tidak aktif, bukan anggota, sesi tertutup dan pengajuan duplikat ditolak; permintaan bersamaan tidak menghasilkan catatan duplikat |
| AC-07 | FR-A09–11 | Penutupan sesi mencatat Alpa hanya bagi siswa yang berhak tanpa catatan status; Hadir, Terlambat, Izin dan Sakit yang sudah ada tetap utuh |
| AC-08 | FR-A11, FR-S06 | Koreksi tercatat dalam audit dan riwayat siswa mencerminkan perubahan terotorisasi; riwayat bertahan setelah penghapusan keanggotaan |
| AC-09 | FR-A12, FR-A16–17 | Filter laporan menghasilkan detail dan ringkasan yang benar; kedua format ekspor sesuai dengan seluruh data hasil filter |
| AC-10 | NFR-02–05 | Siswa tidak dapat mengakses data siswa lain maupun API/channel admin, termasuk melalui permintaan langsung |
| AC-11 | FR-RT01–02 | Dua browser terhubung menunjukkan pembaruan baris dan statistik absensi tanpa refresh setelah pengajuan berhasil |
| AC-12 | FR-RT03–04 | Pembukaan dan penutupan sesi memperbarui UI siswa yang berhak; server menolak absensi setelah sesi ditutup terlepas dari kondisi UI |
| AC-13 | FR-RT05–06 | Pendaftaran baru memberi notifikasi admin terhubung; pembaruan status hanya sampai kepada pendaftar/halaman status yang terotorisasi |
| AC-14 | FR-RT01–06, NFR-09 | Saat WebSocket tidak tersedia, absensi tetap berhasil melalui API; koneksi ulang memulihkan kondisi terkini tanpa jumlah duplikat |
| AC-15 | NFR-01, NFR-07, NFR-12 | Alur pendaftaran, login, absensi dan administrasi dapat digunakan di mobile dan desktop dengan formulir yang aksesibel |
| AC-16 | FR-S01, FR-S07–08, FR-A01, FR-A13–14 | Dashboard menampilkan data terotorisasi; perubahan profil dan lembaga tersimpan; perubahan password memerlukan validasi yang sesuai |
| AC-17 | NFR-13 | Tombol menampilkan loading indicator dan dinonaktifkan selama request berlangsung. Klik berulang tidak menghasilkan duplikasi data. Jika request gagal, tombol kembali aktif dan input pengguna tetap dipertahankan. |
## 9. Keputusan Terbuka Sebelum Implementasi Terkait

| ID | Keputusan | Status |
|---|---|---|
| OD-01 | Nama brand final, logo dan identitas visual | Belum ditetapkan; DESIGN_SYSTEM.md |
| OD-02 | Field pendaftaran yang tepat, aturan wajib/opsional, persetujuan wali dan retensi data | Belum ditetapkan |
| OD-03 | Batas keterlambatan dan apakah dapat dikonfigurasi per sesi | Belum ditetapkan |
| OD-04 | Field profil siswa yang dapat diubah tanpa persetujuan admin | Belum ditetapkan |
| OD-05 | Akses status pendaftaran yang aman sebelum aktivasi akun (diperlukan untuk FR-RT06) | Belum ditetapkan |
| OD-06 | Cara penyampaian token, kredensial sementara dan prosedur pemulihan password | Belum ditetapkan |
| OD-07 | Target performa/beban terukur dan perkiraan jumlah peserta | Belum ditetapkan |
| OD-08 | Snapshot daftar peserta sesi dan penanganan pengecualian jadwal | Usulan; finalisasi dalam desain teknis |

Jangan mengarang jawaban atas keputusan produk yang masih terbuka secara diam-diam. Selesaikan keputusan terkait sebelum mengimplementasikan fitur yang terdampak.

## 10. Strategi Pengerjaan MVP

1. Finalisasi arsitektur, database, kontrak API dan design system.
2. Susun AGENTS.md, skills dan rincian task beserta acceptance criteria.
3. Inisialisasi Laravel, Nuxt dan MySQL.
4. Implementasikan autentikasi, pendaftaran, siswa, kelas dan jadwal.
5. Implementasikan dan uji absensi menggunakan REST API terlebih dahulu.
6. Tambahkan event real-time, private channel dan pemulihan saat koneksi kembali.
7. Implementasikan laporan dan ekspor.
8. Lakukan pengujian integrasi, otorisasi, konkurensi dan responsivitas.
9. Lakukan deployment dan verifikasi pada server tujuan.

## 11. Definisi Selesai (Definition of Done)

MVP dinyatakan selesai ketika seluruh kebutuhan fungsional dan nonfungsional dalam scope serta kriteria penerimaan yang berlaku telah diverifikasi, pengujian utama keamanan dan integritas data lulus, dokumentasi teknis sesuai implementasi, serta aplikasi dapat di-deploy dan digunakan untuk pendaftaran, absensi dan pelaporan. Kebutuhan yang belum diimplementasikan atau gagal harus dicatat secara eksplisit, bukan ditandai selesai.

Setiap perubahan scope memerlukan pembaruan PRD ini serta spesifikasi teknis dan task yang terdampak sebelum implementasi.
