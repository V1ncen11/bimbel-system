# Desain Database dan ERD

| Metadata | Nilai |
|---|---|
| Versi | 1.5 |
| Status | Rancangan teknis untuk review |
| Acuan | PRD v1.7, ARCHITECTURE v1.6, keputusan paket terbaru |
| DBMS | MySQL / InnoDB |

## 1. Tujuan dan konvensi

Skema mendukung satu lembaga, akun admin dan siswa, pendaftaran, program dinamis, kelas, absensi, tagihan manual, pembayaran penuh dan laporan. Guest bukan role database. WebSocket tidak menyimpan state bisnis.

- Nama tabel/kolom bahasa Inggris snake_case. PK `id` BIGINT UNSIGNED AUTO_INCREMENT kecuali dinyatakan lain; FK menggunakan tipe yang sama. Semua kolom wajib kecuali bertanda `?` (nullable). Semua tabel bisnis memiliki `created_at`, `updated_at` (DATETIME UTC) kecuali disebut lain.
- Gunakan utf8mb4, InnoDB, FK RESTRICT untuk data historis; tidak ada cascade delete yang menghapus transaksi. Status menggunakan VARCHAR dan CHECK yang sesuai pada versi MySQL yang dipilih, serta validasi aplikasi. Jangan menggunakan FLOAT untuk uang.
- Rupiah DECIMAL(12,2), nonnegatif; validasi pembayaran sesuai nominal tagihan. DATE/TIME untuk kalender lokal Asia/Jakarta; DATETIME(6) UTC untuk kejadian aktual. Rentang tanggal laporan mengikuti zona lokal.
- `UQ` = unique constraint, `IDX` = index nonunik, `FK` = foreign key. Index FK dapat menggunakan prefix index komposit yang sudah sesuai; hindari index redundan.
- Data siswa/program/kelas dinonaktifkan, bukan dihapus rutin. Pendaftaran pending/rejected yang mencapai 90 hari ditinjau manual dan dapat dianonimkan admin sesuai kebijakan; histori transaksi, absensi, dan audit yang diperlukan dipertahankan.

## 2. Daftar tabel

| Modul | Tabel |
|---|---|
| Identitas | users, students, registrations |
| Akademik | programs, subjects, program_subjects, classes, enrollments, class_students, schedules |
| Absensi | attendance_sessions, attendance_session_logs, attendances, attendance_logs |
| Keuangan | invoices, payments, payment_logs |
| Lembaga | institution_settings |

Total 18 tabel bisnis. Snapshot peserta menggunakan baris attendances berstatus pending sehingga tidak memerlukan tabel snapshot tambahan. Tabel jobs, failed_jobs, sessions, password_reset_tokens, notifications dan job_batches (jika diperlukan) adalah tabel pendukung Laravel, tidak termasuk hitungan. Jangan membuat personal_access_tokens kecuali kebutuhan API token benar-benar muncul; autentikasi browser menggunakan session Sanctum.

## 3. Kamus data

Notasi ringkas pada tabel berikut adalah spesifikasi migration, bukan SQL siap eksekusi. Kolom standar id/timestamp mengikuti bagian 1.

### 3.1 users

| Kolom | Tipe | Aturan |
|---|---|---|
| name | VARCHAR(150) | Nama tampilan |
| email | VARCHAR(254) | UQ, normalisasi trim/lowercase |
| password | VARCHAR(255) | Hash Laravel |
| role | VARCHAR(16) | admin, student |
| status | VARCHAR(16) | pending, active, rejected, inactive |
| must_change_password | BOOLEAN | default false |
| temporary_password_issued_at | DATETIME? | UTC; waktu password sementara terakhir diterbitkan |
| temporary_password_expires_at | DATETIME? | UTC; wajib diisi untuk password sementara yang masih berlaku |
| email_verified_at | DATETIME? | Jika verifikasi email dipakai |
| remember_token | VARCHAR(100)? | Jika fitur remember me dipakai |

IDX(role,status). Akun pending/rejected hanya boleh mengakses endpoint terbatas; inactive tidak boleh mengakses fitur siswa. Siswa dinonaktifkan bersama akun, session dicabut. Status users adalah sumber status akses, tidak diduplikasi di students.

### 3.2 students

| Kolom | Tipe | Aturan |
|---|---|---|
| user_id | BIGINT | FK users, UQ |
| student_number | VARCHAR(32) | UQ, nomor otomatis |
| gender | VARCHAR(20)? | Opsional; nilai divalidasi oleh aplikasi |
| birth_date | DATE? | Validasi tanggal |
| school_name | VARCHAR(150)? | Asal sekolah |
| education_status | VARCHAR(24) | schooling, not_yet_schooling, graduated |
| education_level | VARCHAR(50)? | Jenjang pendidikan; wajib untuk schooling/graduated, NULL untuk not_yet_schooling |
| address | TEXT? | Data pribadi |
| phone | VARCHAR(25)? | WhatsApp, bukan numerik |
| guardian_name | VARCHAR(150)? | Data wali |
| guardian_phone | VARCHAR(25)? | Data wali |
| guardian_consent_at | DATETIME? | UTC; waktu persetujuan wali dicatat |
| guardian_consent_method | VARCHAR(32)? | `manual_admin`; konfirmasi langsung wali |
| guardian_consent_verified_by | BIGINT? | FK users; admin yang memverifikasi |
| guardian_consent_policy_version | VARCHAR(32)? | Versi kebijakan yang dikonfirmasi |
| guardian_consent_note | TEXT? | Catatan konfirmasi admin |

Nama dan email bersumber dari users. `education_status` wajib dan menentukan conditional validation `school_name`/`education_level`. Field pendaftaran wajib/opsional dan field editable mengikuti keputusan DEC-001. Data wali wajib untuk siswa di bawah umur. Approval mensyaratkan metadata verifikasi wali lengkap; wali tidak memiliki akun. Jangan mengumpulkan data ekstra tanpa kebutuhan.

### 3.3 registrations

| Kolom | Tipe | Aturan |
|---|---|---|
| user_id | BIGINT | FK users, UQ untuk pengajuan awal akun |
| requested_program_id | BIGINT? | FK programs |
| source | VARCHAR(16) | self, admin |
| status | VARCHAR(16) | pending, approved, rejected |
| profile_data | JSON | Snapshot biodata pendaftaran, whitelist |
| privacy_consent_at | DATETIME | UTC; waktu persetujuan kebijakan privasi |
| privacy_policy_version | VARCHAR(32) | Versi kebijakan yang disetujui |
| guardian_consent_at | DATETIME? | UTC; wajib untuk siswa di bawah umur |
| guardian_consent_method | VARCHAR(32)? | `manual_admin`; konfirmasi langsung wali |
| guardian_consent_verified_by | BIGINT? | FK users; admin yang memverifikasi |
| guardian_consent_policy_version | VARCHAR(32)? | Versi kebijakan yang dikonfirmasi |
| guardian_consent_note | TEXT? | Catatan konfirmasi admin |
| resubmission_count | INT UNSIGNED | default 0; jumlah pengajuan ulang dengan akun yang sama |
| reviewed_by | BIGINT? | FK users, admin |
| reviewed_at | DATETIME? | UTC |
| review_note | TEXT? | Alasan penolakan/keterangan |

IDX(status,created_at). Buat akun pending dan registration dalam satu transaksi; email unik users mencegah pengajuan pending ganda. Jangan simpan password di JSON. Approval mengunci akun dan registration, membuat students serta enrollments dan class_students secara atomik, dan menolak siswa di bawah umur tanpa metadata verifikasi wali lengkap. Pendaftaran admin langsung approved, wajib ganti password sementara 24 jam. Pendaftar rejected mengajukan ulang dengan record users/registrations yang sama: status dikembalikan ke pending, `resubmission_count` dinaikkan, dan tidak dibuat akun duplikat. Pendaftaran pending/rejected yang mencapai 90 hari ditandai untuk review manual; anonimisasi dilakukan manual oleh admin sesuai kebijakan tanpa scheduler/penghapusan otomatis. Histori absensi, pembayaran, dan audit yang diperlukan dipertahankan.

### 3.4 programs

| Kolom | Tipe | Aturan |
|---|---|---|
| name | VARCHAR(150) | Nama program |
| slug | VARCHAR(180) | UQ |
| description | TEXT? | Informasi publik |
| image_path | VARCHAR(255)? | Path storage, bukan URL arbitrer |
| price | DECIMAL(12,2) | Nonnegatif; kebijakan gratis belum diputuskan |
| billing_type | VARCHAR(16) | meeting, monthly, package |
| total_meetings | INT UNSIGNED? | Wajib >0 untuk package |
| validity_days | INT UNSIGNED? | Wajib >0 untuk package |
| is_active | BOOLEAN | default true |
| is_published | BOOLEAN | default false |

IDX(is_active,is_published). Untuk non-package, total_meetings dan validity_days NULL. Hanya aktif dan published tampil publik. Harga/jenis biaya lama tidak ditimpa pada invoice. Perubahan jenis biaya untuk kepesertaan berjalan harus ditolak sampai dibuat kebijakan migrasi yang eksplisit.

### 3.5 subjects

| Kolom | Tipe | Aturan |
|---|---|---|
| code | VARCHAR(32) | UQ |
| name | VARCHAR(150) | Nama pelajaran |
| description | TEXT? | Opsional |
| is_active | BOOLEAN | default true |

### 3.6 program_subjects

| Kolom | Tipe | Aturan |
|---|---|---|
| program_id | BIGINT | FK programs |
| subject_id | BIGINT | FK subjects |
| is_active | BOOLEAN | default true |

UQ(program_id,subject_id). Mata pelajaran dapat dipakai banyak program. Nonaktifkan relasi jika sudah digunakan kelas.

### 3.7 classes

| Kolom | Tipe | Aturan |
|---|---|---|
| program_subject_id | BIGINT | FK program_subjects |
| code | VARCHAR(32) | UQ |
| name | VARCHAR(150) | Nama kelas |
| is_active | BOOLEAN | default true |

Program dan subject diperoleh melalui program_subjects, tidak diduplikasi sebagai FK terpisah. Jangan pindah kelas historis ke program lain; buat kelas baru.

### 3.8 enrollments

| Kolom | Tipe | Aturan |
|---|---|---|
| student_id | BIGINT | FK students |
| program_id | BIGINT | FK programs |
| status | VARCHAR(16) | active, inactive |
| started_on | DATE | Tanggal kepesertaan |
| ended_on | DATE? | Tanggal akhir |

UQ(student_id,program_id), IDX(program_id,status). Satu record kepesertaan berkelanjutan per pasangan siswa-program pada MVP; reaktivasi menggunakan record yang sama dan tidak mengubah invoice/absensi lama. Siklus paket ditangani invoice, bukan enrollment baru. Jika riwayat periode kepesertaan lengkap diperlukan, revisi desain sebelum implementasi.

### 3.9 class_students

| Kolom | Tipe | Aturan |
|---|---|---|
| enrollment_id | BIGINT | FK enrollments |
| class_id | BIGINT | FK classes |
| joined_at | DATETIME | UTC |
| left_at | DATETIME? | NULL berarti belum keluar |
| is_active | BOOLEAN | default true |

UQ(enrollment_id,class_id), IDX(class_id,is_active). Program kelas harus sama dengan program enrollment, diperiksa dalam transaksi service. Siswa diturunkan dari enrollment, bukan disalin. Nonaktifkan, jangan delete; riwayat sesi menggunakan snapshot.

### 3.10 schedules

| Kolom | Tipe | Aturan |
|---|---|---|
| class_id | BIGINT | FK classes |
| day_of_week | TINYINT UNSIGNED | 1 Senin ... 7 Minggu |
| start_time | TIME | Waktu lokal |
| end_time | TIME | Lebih besar dari start_time |
| is_active | BOOLEAN | default true |

UQ(class_id,day_of_week,start_time), IDX(class_id,is_active). Tolak jadwal bentrok dalam kelas dengan transaksi/lock kelas. Jadwal lintas tengah malam tidak didukung pada MVP (usulan). Template jadwal bukan kejadian aktual.

### 3.11 attendance_sessions

| Kolom | Tipe | Aturan |
|---|---|---|
| schedule_id | BIGINT | FK schedules |
| session_date | DATE | Tanggal pertemuan lokal |
| scheduled_start_at | DATETIME | Snapshot waktu UTC |
| scheduled_end_at | DATETIME | Snapshot waktu UTC |
| late_after_at | DATETIME? | NULL saat planned; snapshot saat open dari waktu mulai jadwal + toleransi institusi 0–120 menit |
| status | VARCHAR(16) | planned, open, closed |
| token_hash | VARCHAR(255)? | Hash token enam digit |
| opened_by | BIGINT? | FK users admin |
| opened_at | DATETIME? | UTC |
| closed_by | BIGINT? | FK users admin |
| closed_at | DATETIME? | UTC |

UQ(schedule_id,session_date), IDX(session_date,status). Status planned memungkinkan koreksi tanggal/jadwal sebelum open agar invoice per pertemuan dapat dibuat sebelum sesi dibuka. Admin membuka/menutup manual; tidak ada scheduler. Saat open, hitung `late_after_at` dari waktu mulai jadwal + toleransi pengaturan institusi dan buat snapshot peserta; perubahan pengaturan, membership, atau template jadwal tidak mengubah sesi yang sudah open. Sesi open/closed mempertahankan snapshot jadwal dan sesi closed tidak dibuka kembali pada MVP. Token dibuat saat open atau rotasi, ditampilkan hanya kepada admin dengan `Cache-Control: no-store`, tidak ada plaintext di database/log/broadcast. Rotasi hanya saat sesi aktif, langsung membatalkan token lama, dan dicatat pada `attendance_session_logs`.

### 3.12 attendance_session_logs

| Kolom | Tipe | Aturan |
|---|---|---|
| attendance_session_id | BIGINT | FK attendance_sessions |
| actor_id | BIGINT | FK users admin |
| action | VARCHAR(32) | token_rotated |
| occurred_at | DATETIME | UTC |

IDX(attendance_session_id,occurred_at). Append-only. Tidak menyimpan token plaintext, hash token, password, atau data siswa. Rotasi hanya dapat dilakukan admin saat sesi open, langsung membatalkan token sebelumnya, dan tidak mengubah attendance yang sudah tercatat.

### 3.13 invoices

| Kolom | Tipe | Aturan |
|---|---|---|
| enrollment_id | BIGINT | FK enrollments |
| invoice_number | VARCHAR(40) | UQ, dibuat server |
| billing_type | VARCHAR(16) | Snapshot jenis biaya |
| program_name_snapshot | VARCHAR(150) | Nama program saat tagihan dibuat |
| amount | DECIMAL(12,2) | Snapshot harga |
| coverage_key | VARCHAR(100) | Identitas cakupan deterministik |
| active_coverage_key | VARCHAR(100)? GENERATED STORED | `coverage_key` bila status `issued`, NULL bila `void` |
| attendance_session_id | BIGINT? | FK attendance_sessions, khusus meeting |
| billing_month | DATE? | Tanggal 1 bulan lokal, khusus monthly |
| package_start_on | DATE? | Khusus package |
| package_end_on | DATE? | Batas akhir inklusif, khusus package |
| package_meetings | INT UNSIGNED? | Snapshot kuota paket |
| status | VARCHAR(16) | issued, void; default issued |
| issued_at | DATETIME | UTC |
| due_on | DATE? | Opsional; bukan syarat tambahan absensi bila invoice lunas |
| created_by | BIGINT | FK users admin |
| voided_by | BIGINT? | FK users admin |
| voided_at | DATETIME? | UTC |
| void_reason | TEXT? | Wajib saat invoice void |

UQ(enrollment_id,active_coverage_key), IDX(enrollment_id,billing_type), IDX(issued_at). `active_coverage_key` adalah generated value yang berisi `coverage_key` saat status `issued`, NULL saat `void`, sehingga invoice pengganti dapat dibuat setelah void tanpa duplikasi invoice valid. Status pembayaran diturunkan dari keberadaan payments valid; status invoice void tetap mengalahkan status lunas. coverage_key dibentuk dan divalidasi server: `meeting:{session_id}`, `monthly:YYYY-MM`, `package:{start_date}`. Kolom cakupan jenis lain harus NULL. Periksa sesi meeting berasal dari program enrollment. Tolak rentang paket aktif tumpang tindih pada enrollment yang sama dengan lock enrollment; paket baru hanya setelah habis, kedaluwarsa, atau ditutup admin dengan alasan/audit dan kuota tidak dipindahkan. Tanggal mulai paket dipilih admin, akhir = mulai + validity_days - 1 secara inklusif. Harga, kuota, masa berlaku dan cakupan snapshot tidak berubah saat program berubah. Invoice terbit tidak diedit; invoice salah di-void dengan alasan/audit lalu diterbitkan ulang. Invoice lunas hanya dapat di-void setelah payment valid terkait di-void secara terkontrol. Jangan menyediakan delete bebas.

### 3.14 payments

| Kolom | Tipe | Aturan |
|---|---|---|
| invoice_id | BIGINT | FK invoices |
| receipt_number | VARCHAR(40) | UQ |
| amount | DECIMAL(12,2) | Sama persis dengan invoices.amount |
| method | VARCHAR(16) | cash, transfer |
| paid_at | DATETIME | Waktu pembayaran aktual |
| recorded_by | BIGINT | FK users admin |
| reference_number | VARCHAR(100)? | Nomor referensi transfer; hanya relevan untuk transfer |
| note | TEXT? | Catatan |
| status | VARCHAR(16) | valid, void |
| voided_by | BIGINT? | FK users admin |
| voided_at | DATETIME? | UTC |
| void_reason | TEXT? | Wajib saat void |
| active_invoice_id | BIGINT? GENERATED STORED | CASE WHEN status='valid' THEN invoice_id ELSE NULL END |

UQ(active_invoice_id), IDX(invoice_id,status), IDX(paid_at,status), IDX(method,paid_at). MySQL memperbolehkan beberapa NULL pada unique index, sehingga pembayaran batal tersimpan dan satu pengganti valid dapat dibuat. `amount` wajib sama dengan invoice; tidak ada pembayaran sebagian/cicilan. Payment void bukan penghapusan dan bukan pengembalian uang otomatis. Tidak ada upload bukti transfer; hanya reference_number dan note opsional.

### 3.15 attendances

| Kolom | Tipe | Aturan |
|---|---|---|
| attendance_session_id | BIGINT | FK attendance_sessions |
| student_id | BIGINT | FK students |
| enrollment_id | BIGINT | FK enrollments |
| eligible_snapshot | BOOLEAN | Hak masuk daftar peserta sesi saat open |
| status | VARCHAR(16) | pending, present, late, excused, sick, absent |
| checked_in_at | DATETIME? | Waktu server untuk hadir/terlambat |
| source | VARCHAR(16)? | self, admin, system |
| invoice_id | BIGINT? | FK invoices, cakupan pelunasan saat absensi |
| payment_id | BIGINT? | FK payments, bukti pelunasan saat absensi |
| recorded_by | BIGINT? | FK users admin untuk input manual |

UQ(attendance_session_id,student_id), IDX(student_id,status), IDX(attendance_session_id,status), IDX(invoice_id,status). Pending adalah representasi teknis snapshot, bukan status kehadiran final. Saat open, buat pending untuk anggota aktif yang berhak secara akademik; siswa yang baru ditambahkan masuk sesi berikutnya. Siswa inactive tetap ditolak saat submit walaupun ada di snapshot. Pelunasan diperiksa saat submit. Penutupan mengubah pending menjadi absent untuk peserta snapshot; jangan timpa status final. Pengecualian admin untuk siswa di luar snapshot wajib alasan dan audit, serta tidak melewati validasi pembayaran, status siswa, atau kuota paket. Invoice/payment wajib untuk self present/late dan harus cocok dengan enrollment/sesi; admin override dapat NULL dengan audit. Pembatalan pembayaran tidak mengubah sejarah hadir. Pending tidak dihitung sebagai Alpa sebelum close.

### 3.16 attendance_logs

| Kolom | Tipe | Aturan |
|---|---|---|
| attendance_id | BIGINT | FK attendances |
| actor_id | BIGINT | FK users admin |
| action | VARCHAR(32) | manual_record, correction |
| before_data | JSON? | Nilai relevan sebelum perubahan |
| after_data | JSON | Nilai relevan sesudah perubahan |
| reason | TEXT | Wajib |
| occurred_at | DATETIME | UTC |

IDX(attendance_id,occurred_at). Append-only, tanpa updated_at; tidak menyimpan token atau biodata berlebih.

### 3.17 payment_logs

| Kolom | Tipe | Aturan |
|---|---|---|
| payment_id | BIGINT | FK payments |
| actor_id | BIGINT | FK users admin |
| action | VARCHAR(32) | recorded, voided |
| before_data | JSON? | Snapshot relevan |
| after_data | JSON | Snapshot relevan |
| reason | TEXT? | Wajib untuk void |
| occurred_at | DATETIME | UTC |

IDX(payment_id,occurred_at). Append-only, tanpa updated_at. Koreksi nominal dilakukan melalui void dan pencatatan pengganti, bukan edit transaksi valid.

### 3.18 institution_settings

| Kolom | Tipe | Aturan |
|---|---|---|
| name | VARCHAR(150) | Nama lembaga |
| description | TEXT? | Profil publik |
| address | TEXT? | Alamat lembaga |
| phone | VARCHAR(25)? | Kontak publik |
| email | VARCHAR(254)? | Kontak publik |
| logo_path | VARCHAR(255)? | Logo storage |

Singleton id=1 (CHECK id=1; seed/upsert terkontrol). Tidak ada institution_id di setiap tabel karena single-tenant. Nama, alamat, kontak dan identitas lembaga dibaca terpusat dari tabel ini; MVP memakai text-based logo, sedangkan upload `logo_path` ditunda dan bukan blocker setup. Jangan menyimpan secret aplikasi di tabel ini.

## 4. ERD Mermaid

```mermaid
erDiagram
    USERS ||--o| STUDENTS : has
    USERS ||--o| REGISTRATIONS : applies
    USERS o|--o{ REGISTRATIONS : reviews
    PROGRAMS o|--o{ REGISTRATIONS : requested
    PROGRAMS ||--o{ PROGRAM_SUBJECTS : offers
    SUBJECTS ||--o{ PROGRAM_SUBJECTS : belongs
    PROGRAM_SUBJECTS ||--o{ CLASSES : groups
    STUDENTS ||--o{ ENROLLMENTS : joins
    PROGRAMS ||--o{ ENROLLMENTS : receives
    ENROLLMENTS ||--o{ CLASS_STUDENTS : assigns
    CLASSES ||--o{ CLASS_STUDENTS : contains
    CLASSES ||--o{ SCHEDULES : schedules
    SCHEDULES ||--o{ ATTENDANCE_SESSIONS : occurs
    USERS o|--o{ ATTENDANCE_SESSIONS : opens
    USERS o|--o{ ATTENDANCE_SESSIONS : closes
    ATTENDANCE_SESSIONS ||--o{ ATTENDANCE_SESSION_LOGS : audited
    USERS ||--o{ ATTENDANCE_SESSION_LOGS : rotates
    ENROLLMENTS ||--o{ INVOICES : billed
    ATTENDANCE_SESSIONS o|--o{ INVOICES : covers_meeting
    USERS ||--o{ INVOICES : issues
    INVOICES ||--o{ PAYMENTS : history
    USERS ||--o{ PAYMENTS : records
    USERS o|--o{ PAYMENTS : voids
    ATTENDANCE_SESSIONS ||--o{ ATTENDANCES : snapshot
    STUDENTS ||--o{ ATTENDANCES : attends
    ENROLLMENTS ||--o{ ATTENDANCES : qualifies
    INVOICES o|--o{ ATTENDANCES : covers
    PAYMENTS o|--o{ ATTENDANCES : verified_by
    USERS o|--o{ ATTENDANCES : records
    ATTENDANCES ||--o{ ATTENDANCE_LOGS : audited
    PAYMENTS ||--o{ PAYMENT_LOGS : audited
    USERS ||--o{ ATTENDANCE_LOGS : corrects
    USERS ||--o{ PAYMENT_LOGS : audits
    INSTITUTION_SETTINGS {
        bigint id PK
        string name
    }
    ATTENDANCE_SESSION_LOGS {
        bigint attendance_session_id FK
        bigint actor_id FK
        string action
        datetime occurred_at
    }
```

Kardinalitas payments adalah riwayat 0..N per invoice, tetapi maksimal satu valid. Diagram menunjukkan relasi; seluruh tipe dan constraint terperinci ada di kamus data.

## 5. Aturan tagihan dan paket

- Admin membuat invoice manual, tidak ada cron atau payment gateway. Tagihan per pertemuan merujuk sesi aktual, per bulan menggunakan bulan tanggal sesi lokal, per paket menggunakan rentang tanggal dan kuota snapshot.
- Paket menggunakan dua batas sekaligus: jumlah pertemuan dan masa berlaku. Jika salah satunya habis, absensi mandiri berikutnya ditolak. Siswa boleh mengikuti beberapa kelas dalam program yang sama, tetapi tagihan program tidak digandakan karena jumlah kelas.
- Hadir/terlambat mengonsumsi satu kuota per pertemuan; pending, izin, sakit dan alpa tidak mengonsumsi. Konsumsi dihitung dari attendance valid yang tertaut invoice paket, bukan counter terpisah. Koreksi yang mengubah status dilakukan atomik dan dapat mengubah konsumsi dengan audit. Admin override tanpa invoice tidak mengurangi kuota.
- Paket aktif tidak tumpang tindih pada enrollment yang sama. Paket baru hanya setelah paket lama habis, kedaluwarsa, atau ditutup admin dengan alasan/audit; sisa kuota tidak dipindahkan. Masa berlaku dimulai dari tanggal mulai yang ditentukan admin.
- Siswa boleh login saat belum lunas; hanya absensi mandiri pada cakupan terkait dibatasi. Invoice belum ada, belum lunas, paket kedaluwarsa/habis, atau payment void semuanya tidak memberi hak absensi baru.
- Laporan pemasukan berdasarkan payments valid dan paid_at; pembatalan ditampilkan terpisah. Kuitansi void ditandai batal. Jangan menghapus absensi sebelumnya karena pembayaran batal.

## 6. Transaksi dan konkurensi

Gunakan urutan lock konsisten: akun/siswa bila diperlukan → sesi (jika terkait) → enrollment (urut ID) → invoice (urut ID) → payment/attendance. Operasi yang tidak menyentuh sesi tidak boleh kemudian mengambil lock sesi setelah enrollment. Recheck state setelah lock; rollback bila gagal. Tetapkan retry deadlock terbatas untuk transaksi yang aman, bukan retry mutasi browser tanpa rekonsiliasi.

| Operasi | Transaksi dan proteksi |
|---|---|
| Pendaftaran | UQ email; akun pending dan pengajuan atomik |
| Approval | Lock akun/registration; validasi pending, buat siswa dan penempatan atomik; UQ student_number |
| Penempatan | Lock enrollment; validasi kelas satu program, UQ membership |
| Buat invoice | Lock enrollment (dan sesi jika meeting); validasi cakupan, snapshot harga, UQ active coverage |
| Konfirmasi pembayaran | Lock enrollment dan invoice; cek invoice issued dan tidak ada valid payment; nominal dari invoice; insert payment dan log atomik |
| Void pembayaran | Lock enrollment dan invoice; cek valid; update status, actor, alasan dan log atomik; invoice kembali unpaid bila perlu |
| Void invoice/reissue | Lock enrollment dan invoice/payment terkait; pastikan payment valid sudah di-void bila invoice lunas; void dengan alasan/audit lalu buat invoice pengganti atomik |
| Open sesi | Lock sesi; validasi jadwal/status; snapshot `late_after_at`, token dan peserta dalam transaksi |
| Submit absensi | Lock akun/sesi/enrollment/invoice; validasi aktif, snapshot/keanggotaan, pembayaran, token, kuota dan pending; update attendance satu kali |
| Close sesi | Lock sesi; isi pending menjadi absent, pertahankan status final, tutup sesi atomik |
| Koreksi | Lock sesi dan enrollment/invoice terkait; validasi status dan aturan kuota; audit sebelum/sesudah atomik |

Lock enrollment pada semua konsumsi kuota dan perubahan pembayaran terkait agar dua sesi bersamaan tidak menghabiskan kuota yang sama. Gunakan pembacaan terkunci untuk keputusan kelayakan setelah lock (hindari snapshot transaksi usang). Open membuat roster snapshot dalam transaksi; submit, koreksi, dan close mengunci sesi secara konsisten sehingga check-in setelah close atau koreksi yang bertabrakan ditolak/ditangani deterministik. Uji race penonaktifan, perubahan membership, void vs submit dan close vs submit pada MySQL sungguhan.

Nomor induk/invoice/kuitansi dibuat server dengan identifier unik (misalnya ULID dengan prefix) atau sequence yang aman terhadap konkurensi; jangan gunakan COUNT()+1. Event Reverb dipicu setelah commit, bukan sebelum; worker dan event tidak menjadi sumber data. Retry HTTP setelah timeout harus membaca state terbaru terlebih dahulu.

## 7. Urutan migration

1. users, programs, subjects, institution_settings.
2. students, registrations, program_subjects.
3. classes, enrollments.
4. class_students, schedules.
5. attendance_sessions.
6. invoices, payments (termasuk generated column dan unique index).
7. attendance_session_logs, attendances, attendance_logs, payment_logs.
8. Tabel pendukung Laravel sesuai konfigurasi.

Dalam pembagian task saat ini, AUTH-001 memiliki migration dan model `users`, `programs`, `students`, dan `registrations`. ACADEMIC-001 dimulai dari `subjects` dan relasi akademik setelah AUTH-001, sehingga tidak membuat ulang tabel `programs`.

Seeder hanya data dummy untuk development/testing. Admin awal dibuat melalui perintah/setup aman; tidak commit password asli. Jangan jalankan migrate:fresh pada database berisi data nyata. Backup dan uji restore sebelum perubahan produksi.

## 8. Pengujian integritas wajib

- Email/nomor induk/keanggotaan duplikat ditolak, approval bersamaan hanya membuat satu siswa.
- Kelas lintas program ditolak; siswa multi-kelas satu program tidak menerima invoice bulanan duplikat.
- Harga program berubah tetapi invoice historis tetap sama; coverage jenis lain ditolak.
- Pembayaran parsial/ganda ditolak; void menyimpan log dan memungkinkan pembayaran pengganti.
- Absensi tanpa pembayaran atau cakupan salah ditolak; program lain tidak ikut diblokir.
- Paket kedaluwarsa walau kuota tersisa dan paket habis walau tanggal masih berlaku ditolak; dua request pada kuota terakhir tidak bisa sama-sama berhasil.
- Token salah, siswa inactive, sesi closed dan absensi ulang ditolak; penutupan bersamaan konsisten.
- Penutupan mempertahankan status final; snapshot tidak berubah setelah keluar kelas; penonaktifan tidak menghapus sejarah.
- Koreksi admin menyimpan audit; pembatalan pembayaran tidak menghapus absensi lama.
- Laporan dan ekspor menggunakan filter yang sama, akses lintas siswa ditolak; broadcast hanya sesudah commit.
- Uji FK, CHECK, generated unique index dan locking pada MySQL target, bukan hanya SQLite.

## 9. Keputusan terbuka dan sinkronisasi dokumen

Keputusan terbaru: paket wajib memiliki jumlah pertemuan dan masa berlaku; siswa dinonaktifkan tanpa penghapusan rutin. DEC-003 memfinalisasi coverage key, periode kalender, kuota, masa berlaku, renewal, konsumsi, void/reissue, pembayaran pengganti dan kuitansi. Status planned, snapshot pending, satu enrollment berkelanjutan, periode paket inklusif, konsumsi berdasarkan hadir/terlambat, dan larangan paket tumpang tindih kini menjadi aturan yang disepakati.

DEC-001 menyelesaikan field utama pendaftaran/profil, verifikasi wali manual, retensi manual 90 hari, akses terbatas pending/rejected, password sementara, reset admin-assisted, dan token absensi. DEC-002 menyelesaikan toleransi keterlambatan, snapshot roster, perubahan jadwal, pengecualian admin, dan penutupan sesi. DEC-003 menyelesaikan coverage key, periode paket/bulanan, konsumsi kuota, renewal, bukti transfer, kuitansi, void, koreksi invoice dan pembayaran pengganti. DEC-004 menetapkan baseline kapasitas; pengujian aktual dilakukan pada QA-001. Finalisasi sebelum migration/fitur terdampak. API_SPEC harus mengacu skema ini setelah review. Konflik dengan PRD/ARCHITECTURE harus diselesaikan sebelum coding; jangan diam-diam mengubah scope.
