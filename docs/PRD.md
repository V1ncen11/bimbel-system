# Dokumen Kebutuhan Produk (PRD)

| Metadata | Nilai |
|---|---|
| Produk | Bimbel Management System (nama sementara) |
| Versi | 1.7 |
| Status | Acuan MVP — keputusan OD-01 sampai OD-10 disepakati; baseline kapasitas menunggu pengujian aktual |
| Platform | Aplikasi web responsif |
| Model sistem | Single-tenant |
| Bahasa | Indonesia |
| Zona waktu | Asia/Jakarta |

## 1. Gambaran Umum Produk

Sistem Informasi Bimbingan Belajar adalah aplikasi web untuk satu lembaga bimbel yang mengintegrasikan informasi publik, pendaftaran siswa, pengelolaan program, kelas dan jadwal, absensi, monitoring real-time, serta laporan kehadiran, tagihan dan pembayaran manual.

### 1.1 Tujuan

- Mempermudah calon siswa memperoleh informasi dan mendaftar.
- Memusatkan data siswa, kelas, jadwal dan kehadiran.
- Memungkinkan siswa aktif melakukan absensi mandiri melalui akun pribadi.
- Memungkinkan admin memonitor kehadiran secara real-time tanpa refresh manual.
- Mengurangi pekerjaan rekap manual melalui laporan Excel dan PDF.
- Memudahkan pengelolaan harga, tagihan dan pembayaran penuh tanpa payment gateway.
- Menyediakan identitas lembaga terpusat melalui `institution_settings` untuk halaman publik, dashboard, kuitansi dan laporan.

## 2. Jenis Pengguna dan Hak Akses

| Hak akses | Guest | Siswa | Admin |
|---|---|---|---|
| Mengakses website publik | Ya | Ya | Ya |
| Mengajukan pendaftaran | Ya | Tidak | Ya (input manual) |
| Login | Ya | Ya | Ya |
| Mengakses portal siswa pribadi | Tidak | Ya | Tidak |
| Melihat kelas, jadwal dan kehadiran pribadi | Tidak | Ya | Tidak |
| Melakukan absensi pribadi | Tidak | Ya, jika lunas dan memenuhi validasi | Tidak |
| Melihat tagihan, riwayat pembayaran dan kuitansi pribadi | Tidak | Ya | Tidak |
| Mengelola mata pelajaran, harga, tagihan dan pembayaran | Tidak | Tidak | Ya |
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
- Master mata pelajaran, program dan harga dinamis; publikasi program oleh admin.
- Kepesertaan program, tagihan manual, pembayaran penuh tunai/transfer, kuitansi PDF dan laporan keuangan Excel/PDF.
- Validasi pelunasan pada absensi dan pembaruan pembayaran real-time.

### 3.2 Di Luar MVP

- Multi-tenant, akun pengajar dan portal orang tua.
- Payment gateway, pembayaran online, cicilan, tagihan otomatis, ujian online dan pengelolaan materi pembelajaran (LMS).
- Absensi menggunakan QR Code, GPS dan pengenalan wajah.
- Pembukaan atau penutupan sesi absensi secara otomatis.
- Pengajuan izin oleh siswa dan notifikasi WhatsApp otomatis.
- Aplikasi mobile native.

## 4. Proses dan Aturan Bisnis

### 4.1 Pendaftaran Siswa

Pendaftaran mandiri: Guest mengisi formulir → Pending (menunggu verifikasi) → Admin menyetujui atau menolak → Akun yang disetujui diaktifkan dan siswa ditempatkan ke satu atau beberapa kelas → Siswa login dan mengakses sesi yang sesuai dengan haknya.

Pendaftaran manual: Admin memasukkan data siswa → Pendaftaran langsung disetujui → Akun diaktifkan dan kelas ditentukan → Sistem membuat password sementara → Admin menyerahkannya kepada siswa secara aman → Siswa mengganti password sementara saat login pertama.

Field pendaftaran resmi MVP: nama lengkap, email, password dan konfirmasi password untuk pendaftaran mandiri, nomor WhatsApp, program yang diminati, tanggal lahir, status pendidikan, asal sekolah dan tingkat pendidikan sesuai conditional validation, serta persetujuan kebijakan privasi. Jenis kelamin dan alamat bersifat opsional. Status pendidikan adalah `schooling`, `not_yet_schooling`, atau `graduated`. Asal sekolah dan tingkat pendidikan wajib untuk `schooling` dan `graduated`, sedangkan keduanya disimpan `null` untuk `not_yet_schooling`; untuk `graduated`, labelnya adalah Asal Sekolah Terakhir dan Pendidikan Terakhir. Nama sekolah diisi manual dan tingkat pendidikan menggunakan pilihan jenjang yang dikendalikan aplikasi. Tidak ada integrasi Dapodik, API sekolah, layanan pihak ketiga, atau master data sekolah pada MVP. Aturan ini berlaku untuk pendaftaran mandiri dan admin.

Nama dan nomor WhatsApp orang tua/wali wajib untuk siswa di bawah umur. Admin wajib memperoleh konfirmasi langsung dari orang tua/wali dan mencatat hasil persetujuan, waktu, admin yang memverifikasi, versi kebijakan, serta catatan konfirmasi. Pendaftaran siswa di bawah umur tidak dapat disetujui sebelum persetujuan wali terkonfirmasi. Tidak menggunakan OTP, tanda tangan digital, upload KTP, atau integrasi pihak ketiga. Wali tidak memiliki akun. Pendaftar yang ditolak dapat mengajukan ulang menggunakan akun yang sama tanpa membuat akun duplikat. Pendaftaran pending dan rejected yang mencapai 90 hari ditandai untuk peninjauan manual; admin dapat melakukan anonimisasi sesuai kebijakan retensi lembaga tanpa scheduler atau penghapusan otomatis. Histori absensi, pembayaran, dan audit yang masih diperlukan dipertahankan.

Aturan:

- Pendaftaran mandiri memerlukan persetujuan admin; pendaftaran manual tidak memerlukan persetujuan tambahan.
- Status pendaftaran: Pending (Menunggu), Approved (Disetujui), Rejected (Ditolak).
- Akun berstatus Pending dan Rejected dapat login dengan akses terbatas hanya untuk status pendaftaran, informasi akun minimum, pengajuan ulang bagi Rejected, dan logout; keduanya tidak dapat mengakses portal siswa aktif.
- Email harus unik antar akun dan pengajuan pendaftaran Pending yang duplikat harus dicegah.
- Nomor induk siswa yang unik dibuat otomatis oleh sistem.
- Password, termasuk password sementara, wajib di-hash dan tidak boleh disimpan di `profile_data`, log, audit payload, event, broadcast, localStorage, atau sessionStorage. Password sementara admin-registration dibuat acak oleh sistem, berlaku 24 jam, ditampilkan satu kali kepada admin terotorisasi dengan `Cache-Control: no-store`, lalu diserahkan kepada siswa secara aman. Penampilan satu kali tersebut adalah pengecualian keamanan yang disetujui untuk operasional MVP.
- Jika password sementara hilang atau kedaluwarsa, hanya admin aktif terotorisasi yang dapat menerbitkan password sementara baru setelah verifikasi identitas dan pencatatan alasan; tidak ada endpoint forgot password publik.
- Admin menonaktifkan siswa tanpa menghapus data, riwayat kehadiran atau pembayaran; dapat mengaktifkan kembali sesuai kebutuhan.
- Hanya siswa aktif dengan keanggotaan kelas yang sesuai yang dapat melakukan absensi.
- Persetujuan dan pembuatan akun harus bersifat atomik dan aman terhadap persetujuan ganda.

Setelah aktif, siswa hanya dapat memperbarui nomor WhatsApp, alamat, dan asal sekolah apabila sesuai dengan status pendidikan. Password diubah melalui endpoint khusus. Nama, email, tanggal lahir, jenis kelamin, status pendidikan, tingkat pendidikan, data wali, status akun, program, kelas, dan nomor induk hanya dapat diubah oleh admin terotorisasi atau sistem sesuai haknya. Siswa dengan status `not_yet_schooling` tidak dapat mengisi asal sekolah; perubahan status pendidikan dilakukan admin dengan conditional validation. Perubahan profil tidak mengubah histori absensi, pembayaran, atau keanggotaan kelas secara otomatis.

### 4.2 Program, Kelas dan Jadwal

- Satu program memiliki banyak kelas; satu kelas merupakan bagian dari satu program.
- Admin dapat menambah, mengubah dan menonaktifkan program dan mata pelajaran; mata pelajaran dapat digunakan di beberapa program. Kelas merujuk pada mata pelajaran yang tersedia pada programnya.
- Admin mengatur harga program dalam rupiah, jenis biaya (per pertemuan, per bulan, per paket), serta status publikasi. Program aktif dan dipublikasikan tampil di website publik dengan harga dan periode biaya dari database.
- Kepesertaan siswa pada program dicatat terpisah dari keanggotaan kelas agar biaya program tidak ditagih berulang untuk setiap kelas.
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
4. Laravel memvalidasi autentikasi, status aktif siswa, keanggotaan, pelunasan yang relevan, status sesi terbuka, token dan duplikasi absensi.
5. Sistem menyimpan kehadiran dengan timestamp yang dihasilkan server.
6. Setelah transaksi database berhasil di-commit, sebuah event memicu pembaruan dashboard secara real-time.
7. Admin memantau dan dapat mencatat/mengoreksi kehadiran disertai alasan.
8. Admin menutup sesi secara manual. Siswa tanpa catatan status ditandai Alpa; catatan kehadiran, Izin dan Sakit yang sudah ada tetap dipertahankan.

Aturan:

- Pelunasan wajib pada program dan cakupan tagihan terkait; akun tetap dapat login dan melihat jadwal/riwayat/tagihan. Admin dapat mencatat kehadiran manual sebagai pengecualian dengan alasan dan audit.
- Login wajib untuk absensi mandiri siswa; identitas berasal dari akun yang terautentikasi.
- Satu siswa hanya dapat memiliki satu catatan absensi per sesi; terapkan constraint keunikan di database.
- Sesi tertutup wajib menolak absensi mandiri lanjutan meskipun UI masih menampilkan sesi terbuka.
- Token wajib divalidasi di server; batasi maksimal lima percobaan token salah per menit untuk setiap kombinasi siswa dan sesi. Jangan mengekspos token kepada siswa melalui respons API atau broadcast. Admin dapat merotasi token selama sesi aktif; token lama langsung tidak berlaku dan rotasi diaudit.
- Admin membagikan token kepada peserta yang berhak melalui cara terpisah. Absensi berbasis token tidak membuktikan kehadiran fisik.
- Pembukaan, penutupan dan pencatatan absensi harus menangani permintaan bersamaan secara konsisten.
- Koreksi admin mencatat admin yang bertanggung jawab, alasan, waktu serta status lama dan baru.
- Kelayakan siswa dalam laporan historis tidak boleh berubah secara retroaktif ketika keanggotaan kelas berubah. Simpan snapshot daftar siswa yang berhak saat sesi dibuka. Perubahan membership berlaku mulai sesi berikutnya; pengecualian siswa di luar snapshot hanya dapat dicatat admin dengan alasan dan audit tanpa melewati validasi pembayaran, status siswa, atau kuota paket.
- MVP tidak memerlukan scheduler atau cron untuk membuka/menutup sesi otomatis.

Status kehadiran:

| Status | Arti |
|---|---|
| Hadir | Absensi valid dalam rentang waktu tepat waktu yang diizinkan |
| Terlambat | Absensi valid setelah batas keterlambatan selama sesi masih terbuka |
| Izin | Ketidakhadiran dengan izin yang dicatat admin |
| Sakit | Ketidakhadiran karena sakit yang dicatat admin |
| Alpa | Ketidakhadiran tanpa keterangan, ditetapkan saat sesi ditutup atau melalui koreksi admin |

Belum absen merupakan status tampilan bagi siswa yang berhak tetapi belum memiliki catatan absensi selama sesi terbuka, bukan status akhir ketidakhadiran. Toleransi keterlambatan default 15 menit dan dapat diubah admin melalui pengaturan institusi dalam rentang 0–120 menit; tidak ada konfigurasi khusus per sesi. Batas dihitung dari waktu mulai jadwal belajar, disnapshot sebagai `late_after_at` saat sesi dibuka, dan menggunakan waktu server. Tepat pada batas tetap Hadir; setelah melewati batas menjadi Terlambat.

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
- Status pendaftaran diperbarui pada halaman status pendaftaran yang terhubung dan terotorisasi. Akun Pending hanya dapat melihat status dan informasi minimum; akun Rejected juga dapat mengajukan ulang. Data pendaftar lain tidak dapat diakses. Session terbatas menggunakan Sanctum cookie, bukan token status anonim.
- Gunakan private channel yang terotorisasi untuk event yang dilindungi. Kirim payload minimal; jangan pernah menyiarkan kredensial, token absensi atau data pribadi yang tidak diperlukan.
- Jika WebSocket gagal, operasi REST tetap berfungsi. Sediakan mekanisme refresh dan ambil ulang data terbaru saat koneksi kembali.
- Tangani event duplikat atau yang datang tidak berurutan dengan aman; jangan menggandakan jumlah kehadiran.

### 4.6 Tagihan dan Pembayaran Manual

- Admin membuat tagihan manual untuk kepesertaan program; harga mengikuti harga program saat pembuatan dan disimpan sebagai snapshot. Perubahan harga tidak mengubah tagihan lama.
- Biaya per pertemuan menggunakan coverage key `meeting:{session_id}`, biaya bulanan `monthly:YYYY-MM` berdasarkan bulan kalender Asia/Jakarta, dan biaya paket `package:{start_date}`. Coverage key dibuat/divalidasi backend; satu program dengan beberapa kelas tidak menghasilkan tagihan bulanan ganda.
- Jatuh tempo bersifat opsional dan tidak menjadi syarat tambahan absensi jika tagihan sudah lunas. Pembuatan tagihan tetap manual; harga dan cakupan disimpan sebagai snapshot.
- Admin menentukan tanggal mulai paket; backend menghitung tanggal akhir secara inklusif berdasarkan masa berlaku. Paket wajib lunas, masih berlaku dan memiliki sisa kuota sebelum absensi. Hadir/Terlambat mengonsumsi satu kuota; Pending, Izin, Sakit dan Alpa tidak. Konsumsi dihitung dari attendance valid, bukan counter terpisah; koreksi dilakukan atomik.
- Paket aktif tidak boleh tumpang tindih pada enrollment yang sama. Paket baru hanya dapat dibuat setelah paket lama habis, kedaluwarsa, atau ditutup admin dengan alasan dan audit. Sisa kuota tidak dipindahkan otomatis.
- Tidak ada cicilan atau pembayaran sebagian. Pembayaran tunai atau transfer di luar aplikasi harus penuh sesuai nominal invoice; admin boleh mencatat nomor referensi transfer dan catatan opsional. Tidak ada payment gateway atau upload bukti transfer.
- Satu invoice hanya memiliki satu pembayaran valid. Pembayaran ulang, nominal berbeda dan tagihan valid duplikat ditolak. Pembatalan pembayaran menggunakan void dengan actor, waktu, alasan dan audit; invoice kembali Belum Lunas bila tidak ada pembayaran valid. Pembayaran pengganti dicatat sebagai transaksi baru.
- Invoice yang telah diterbitkan tidak diedit langsung. Invoice salah dibatalkan dengan alasan/audit lalu diterbitkan ulang; invoice lunas hanya dapat dibatalkan setelah pembayaran terkait dibatalkan secara terkontrol. Void bukan refund otomatis dan tidak menghapus histori absensi.
- Kuitansi menggunakan PDF template tetap berisi nomor unik, identitas lembaga/siswa, program, cakupan, nominal, metode, tanggal pembayaran dan status valid/VOID. Kuitansi hanya diterbitkan setelah pembayaran valid dan kuitansi void tetap tersedia di histori.
- Absensi mandiri hanya diperbolehkan jika tagihan yang mencakup pertemuan/bulan/paket terkait lunas; tagihan yang belum dibuat tidak dianggap lunas. Program lain yang belum lunas tidak memblokir program yang sudah lunas. Pembatalan pembayaran tidak menghapus riwayat absensi terdahulu.
- Perubahan tagihan dan pembayaran memicu pembaruan dashboard siswa terkait dan statistik admin melalui private channel setelah commit; REST tetap otoritatif. Token absensi, bukti transfer dan detail finansial tidak disiarkan dalam payload event.
- Laporan keuangan menggunakan filter periode, program, siswa, metode dan status yang relevan; pisahkan total tagihan dari penerimaan pembayaran valid, serta tampilkan pembatalan secara jelas.

## 5. Kebutuhan Fungsional

### 5.1 Guest — Website Publik

| ID | Kebutuhan |
|---|---|
| FR-G01 | Melihat landing page |
| FR-G02 | Melihat profil lembaga |
| FR-G03 | Melihat informasi program aktif yang dipublikasikan beserta harga dan jenis biaya |
| FR-G04 | Mengajukan pendaftaran mandiri |
| FR-G05 | Mengakses login |

### 5.2 Siswa — Portal Siswa

| ID | Kebutuhan |
|---|---|
| FR-S01 | Melihat dashboard pribadi |
| FR-S02 | Melihat kelas yang diikuti |
| FR-S03 | Melihat jadwal kelas sendiri |
| FR-S04 | Melihat sesi absensi aktif yang dapat diikuti |
| FR-S05 | Melakukan absensi menggunakan token dengan validasi pelunasan terkait |
| FR-S06 | Melihat riwayat kehadiran pribadi |
| FR-S07 | Melihat dan memperbarui field profil yang diizinkan |
| FR-S08 | Mengubah password |
| FR-S09 | Logout |
| FR-S10 | Melihat tagihan dan status pembayaran pribadi |
| FR-S11 | Melihat riwayat pembayaran pribadi dan mengunduh kuitansi PDF |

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
| FR-A18 | Mengelola mata pelajaran dan relasi program |
| FR-A19 | Mengatur harga, jenis biaya dan publikasi program |
| FR-A20 | Mengelola kepesertaan program |
| FR-A21 | Membuat dan melihat tagihan manual |
| FR-A22 | Mengonfirmasi pembayaran penuh tunai/transfer |
| FR-A23 | Membatalkan pembayaran dengan alasan dan audit |
| FR-A24 | Mencetak kuitansi PDF |
| FR-A25 | Melihat dan memfilter laporan keuangan |
| FR-A26 | Mengekspor laporan keuangan Excel |
| FR-A27 | Mengekspor laporan keuangan PDF |

### 5.4 Kebutuhan Real-time

| ID | Kebutuhan |
|---|---|
| FR-RT01 | Memperbarui monitoring absensi tanpa refresh manual |
| FR-RT02 | Memperbarui statistik kehadiran secara otomatis |
| FR-RT03 | Menampilkan sesi yang baru dibuka kepada siswa terhubung yang berhak |
| FR-RT04 | Menonaktifkan formulir absensi ketika sesi ditutup |
| FR-RT05 | Memberi notifikasi pendaftaran baru kepada admin yang terhubung |
| FR-RT06 | Memperbarui status pendaftaran pada halaman terhubung yang terotorisasi |
| FR-RT07 | Memperbarui tagihan, status pelunasan dan akses absensi siswa terkait secara real-time |
| FR-RT08 | Memperbarui statistik pembayaran admin secara real-time |

Total: 51 kebutuhan fungsional (5 Guest + 11 Siswa + 27 Admin + 8 Real-time).

## 6. Kebutuhan Nonfungsional

| ID | Aspek | Ketentuan |
|---|---|---|
| NFR-01 | Responsivitas | Alur utama berfungsi pada smartphone, tablet dan desktop |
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
| NFR-13 | Pencegahan multiple submission | Tombol yang memicu request menampilkan loading indicator dan dinonaktifkan selama request berlangsung; backend tetap mencegah duplikasi. |
| NFR-14 | Baseline kapasitas MVP | 500 siswa terdaftar, 50 pengguna aktif dan 50 koneksi WebSocket bersamaan; target latency dan export mengikuti AC-24. Baseline bukan jaminan untuk semua spesifikasi server. |

### 6.1 Standar Interaksi Asynchronous

- Tombol yang memicu request asynchronous wajib menampilkan loading indicator.
- Tombol dinonaktifkan selama request berlangsung.
- Mencegah pengiriman request berulang akibat spam klik, termasuk submit melalui keyboard.
- Loading state berakhir setelah request berhasil atau gagal, tanpa delay buatan.
- Menampilkan feedback keberhasilan atau kegagalan.
- Tombol dapat digunakan kembali ketika request gagal jika aksi masih valid.
- Data input tetap dipertahankan jika request gagal, dengan pengecualian keamanan kredensial.
- Backend wajib mencegah duplikasi transaksi meskipun validasi frontend dilewati.
- Navigasi biasa tidak wajib menggunakan loading indicator apabila tidak memerlukan proses asynchronous.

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
| AC-01 | FR-G01–05, FR-A02 | Pengunjung dapat melihat halaman publik dan mendaftar; admin dapat menyetujui/menolak; pengguna Pending/Rejected dapat login hanya ke akses terbatas dan tidak dapat mengakses portal siswa aktif |
| AC-02 | FR-A03–04, FR-S08 | Admin dapat mendaftarkan siswa langsung; password sementara acak berlaku 24 jam, tampil sekali dan wajib diganti; email duplikat ditolak |
| AC-03 | FR-G05, FR-S09, FR-A15 | Akun valid dapat login/logout; endpoint yang dilindungi menolak permintaan tanpa autentikasi |
| AC-04 | FR-A05–08, FR-S02–03 | Admin mengelola program, kelas, keanggotaan dan jadwal; siswa dapat mengikuti beberapa kelas dan hanya melihat jadwal sendiri |
| AC-05 | FR-A09, FR-S04–05 | Admin membuka sesi manual; siswa aktif yang berhak dan lunas dengan token benar berhasil absen satu kali |
| AC-06 | FR-S05, NFR-04 | Token salah, lebih dari lima percobaan salah per menit, siswa tidak aktif, bukan anggota, sesi tertutup dan pengajuan duplikat ditolak; permintaan bersamaan tidak menghasilkan catatan duplikat |
| AC-07 | FR-A09–11 | Penutupan sesi mencatat Alpa hanya bagi siswa yang berhak tanpa catatan status; Hadir, Terlambat, Izin dan Sakit yang sudah ada tetap utuh |
| AC-08 | FR-A11, FR-S06 | Koreksi tercatat dalam audit dan riwayat siswa mencerminkan perubahan terotorisasi; riwayat bertahan setelah penghapusan keanggotaan |
| AC-09 | FR-A12, FR-A16–17 | Filter laporan menghasilkan detail dan ringkasan yang benar; kedua format ekspor sesuai dengan seluruh data hasil filter |
| AC-10 | NFR-02–05 | Siswa tidak dapat mengakses data siswa lain maupun API/channel admin, termasuk melalui permintaan langsung |
| AC-11 | FR-RT01–02 | Dua browser terhubung menunjukkan pembaruan baris dan statistik absensi tanpa refresh setelah pengajuan berhasil |
| AC-12 | FR-RT03–04 | Pembukaan dan penutupan sesi memperbarui UI siswa yang berhak; server menolak absensi setelah sesi ditutup terlepas dari kondisi UI |
| AC-13 | FR-RT05–06 | Pendaftaran baru memberi notifikasi admin terhubung; pembaruan status hanya sampai kepada akun pendaftar yang terotorisasi; reconnect mengambil status melalui REST |
| AC-14 | FR-RT01–08, NFR-09 | Saat WebSocket tidak tersedia, absensi tetap berhasil melalui API; koneksi ulang memulihkan kondisi terkini tanpa jumlah duplikat |
| AC-15 | NFR-01, NFR-07, NFR-12 | Alur pendaftaran, login, absensi dan administrasi dapat digunakan di mobile dan desktop dengan formulir yang aksesibel |
| AC-16 | FR-S01, FR-S07–08, FR-A01, FR-A13–14 | Dashboard menampilkan data terotorisasi; perubahan profil dan lembaga tersimpan; perubahan password memerlukan validasi yang sesuai |
| AC-17 | NFR-13 | Tombol menampilkan loading indicator dan dinonaktifkan selama request berlangsung. Klik berulang tidak menghasilkan duplikasi data. Jika request gagal, tombol kembali aktif jika aksi valid dan input pengguna tetap dipertahankan. |
| AC-18 | FR-G03, FR-A18–20 | Admin dapat menambah mata pelajaran, mengatur tiga jenis biaya dan publikasi program; harga publik berasal dari database; siswa multi-kelas tidak ditagih ganda untuk cakupan yang sama. |
| AC-19 | FR-A21–23 | Tagihan menyimpan harga awal; pembayaran penuh mengubah status menjadi Lunas; pembayaran sebagian, ganda dan tagihan duplikat ditolak; pembatalan diaudit dan mengembalikan status. |
| AC-20 | FR-S05, FR-S10, FR-RT07 | Absensi mandiri ditolak jika tagihan terkait belum lunas/tidak ada/tidak berlaku, termasuk via API; program lain tetap dapat diakses sesuai pelunasan; pelunasan memperbarui UI tanpa refresh. |
| AC-21 | FR-S11, FR-A24–27 | Kuitansi dan laporan keuangan PDF/Excel sesuai data terotorisasi, filter dan status transaksi; pembatalan tidak dihitung sebagai penerimaan valid. |
| AC-22 | FR-RT07–08, NFR-03 | Dua browser memperlihatkan perubahan tagihan dan statistik setelah commit; channel tidak sah ditolak; reconnect mengambil data terkini. |
| AC-23 | FR-A04, FR-A11 | Penonaktifan siswa mempertahankan riwayat kehadiran dan pembayaran; pengecualian absensi manual hanya oleh admin dengan alasan dan audit. |
| AC-24 | NFR-14 | Baseline kapasitas terukur: 50 pengguna aktif, 50 koneksi WebSocket, 50 request absensi/10 detik; REST reguler p95 ≤1.000 ms, submit absensi/konfirmasi pembayaran p95 ≤2.000 ms, event setelah commit p95 ≤3 detik, export XLSX 5.000 baris dan PDF 1.000 baris masing-masing ≤30 detik; tidak ada duplikasi/race atau unexpected server error. Hasil mencatat environment, data, concurrency, durasi, CPU, RAM, disk, DB, queue, failed jobs dan WebSocket. |

## 9. Keputusan Terbuka Sebelum Implementasi Terkait

| ID | Keputusan | Status |
|---|---|---|
| OD-01 | Nama brand final, logo dan identitas visual | Selesai untuk MVP; nama sementara Bimbel Management, identitas dari institution_settings, text-based logo, tanpa upload logo, custom theme atau dark mode |
| OD-02 | Field pendaftaran, aturan wajib/opsional, pendidikan, persetujuan wali dan retensi data | Selesai; field, verifikasi wali manual oleh admin, dan retensi manual 90 hari telah disetujui |
| OD-03 | Batas keterlambatan dan apakah dapat dikonfigurasi per sesi | Selesai; default 15 menit, pengaturan institusi 0–120 menit, tanpa konfigurasi per sesi, snapshot saat sesi dibuka |
| OD-04 | Field profil siswa yang dapat diubah tanpa persetujuan admin | Selesai; siswa hanya dapat mengubah nomor WhatsApp, alamat dan asal sekolah sesuai status pendidikan; password melalui endpoint khusus |
| OD-05 | Akses status pendaftaran yang aman sebelum aktivasi akun (diperlukan untuk FR-RT06) | Selesai; login Sanctum dengan akses terbatas berdasarkan status akun |
| OD-06 | Cara penyampaian token, kredensial sementara dan prosedur pemulihan password | Selesai; rincian dipisah menjadi OD-06A/06B/06C di spesifikasi teknis |
| OD-02a | Mekanisme pembuktian persetujuan wali | Resolved; verifikasi manual admin melalui konfirmasi langsung, dicatat dengan metadata hasil, waktu, admin, versi kebijakan, dan catatan |
| OD-02b | Pelaksanaan penghapusan atau anonimisasi setelah review retensi 90 hari | Resolved; tandai untuk review manual pada hari ke-90 dan anonimisasi manual oleh admin sesuai kebijakan, tanpa scheduler/penghapusan otomatis |
| OD-07 | Target performa/beban terukur dan perkiraan jumlah peserta | Selesai; baseline 500 siswa, 50 pengguna aktif, 50 WebSocket, target latency/export dan pengukuran resource ditetapkan pada NFR-14/AC-24 |
| OD-08 | Snapshot daftar peserta sesi dan penanganan pengecualian jadwal | Selesai; roster disnapshot saat open, pengecualian admin wajib alasan/audit, sesi planned dapat dikoreksi dan sesi open/closed mempertahankan snapshot |
| OD-09 | Cakupan pertemuan, batas masa/jatah paket, aturan periode bulanan dan jatuh tempo | Selesai; coverage key, bulan kalender, paket, kuota, renewal dan jatuh tempo telah ditetapkan |
| OD-10 | Format kuitansi, bukti transfer, kebijakan pembatalan dan koreksi tagihan | Selesai; PDF template tetap, tanpa upload bukti, void/audit dan invoice replacement telah ditetapkan |

Jangan mengarang jawaban atas keputusan produk yang masih terbuka secara diam-diam. Selesaikan keputusan terkait sebelum mengimplementasikan fitur yang terdampak.

## 10. Strategi Pengerjaan MVP

1. Finalisasi arsitektur, database, kontrak API dan design system.
2. Susun AGENTS.md, skills dan rincian task beserta acceptance criteria.
3. Inisialisasi Laravel, Nuxt dan MySQL.
4. Implementasikan autentikasi, pendaftaran, siswa, mata pelajaran, program, kepesertaan, kelas dan jadwal.
5. Implementasikan tagihan dan pembayaran manual, lalu uji absensi dengan validasi pelunasan menggunakan REST API terlebih dahulu.
6. Tambahkan event real-time, private channel dan pemulihan saat koneksi kembali.
7. Implementasikan kuitansi, laporan kehadiran dan keuangan serta ekspor.
8. Lakukan pengujian integrasi, otorisasi, konkurensi dan responsivitas.
9. Lakukan deployment dan verifikasi pada server tujuan.

## 11. Definisi Selesai (Definition of Done)

MVP dinyatakan selesai ketika seluruh kebutuhan fungsional dan nonfungsional dalam scope serta kriteria penerimaan yang berlaku telah diverifikasi, pengujian utama keamanan dan integritas data lulus, dokumentasi teknis sesuai implementasi, serta aplikasi dapat di-deploy dan digunakan untuk pendaftaran, pembayaran, absensi dan pelaporan. Kebutuhan yang belum diimplementasikan atau gagal harus dicatat secara eksplisit, bukan ditandai selesai.

Setiap perubahan scope memerlukan pembaruan PRD ini serta spesifikasi teknis dan task yang terdampak sebelum implementasi.
