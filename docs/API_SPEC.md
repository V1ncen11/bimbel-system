# Spesifikasi REST API dan WebSocket

| Metadata | Nilai |
|---|---|
| Versi | 1.5 |
| Status | Rancangan kontrak untuk review |
| Acuan | PRD v1.7, ARCHITECTURE v1.6, DATABASE v1.5 |
| Bahasa | Indonesia; identifier bahasa Inggris |

## 1. Konvensi umum

Prefix API bisnis `/api/v1`. Seluruh path dalam tabel berikut relatif terhadap prefix tersebut, kecuali dinyatakan lain. Gunakan JSON, `Accept: application/json`, `Content-Type: application/json` untuk body JSON, dan cookie session. GET tidak mengubah state. ID numerik berasal dari server. Timestamp kejadian ISO 8601 UTC, tanggal kalender YYYY-MM-DD dan jam HH:mm:ss dalam Asia/Jakarta. Nominal uang berupa string decimal dua digit, misalnya `"250000.00"`, bukan float. Enum mengikuti DATABASE.md. Field respons menggunakan snake_case. Jangan mengembalikan model Eloquent mentah; gunakan API Resource dengan whitelist per role.

Respons sukses tunggal:
```json
{"data":{"id":12,"status":"active"},"message":"Data berhasil disimpan."}
```
Respons daftar berpaginasi:
```json
{"data":[],"meta":{"current_page":1,"per_page":20,"last_page":1,"total":0},"links":{"prev":null,"next":null}}
```
Respons gagal:
```json
{"message":"Data yang diberikan tidak valid.","code":"VALIDATION_FAILED","errors":{"email":["Email wajib diisi."]}}
```
`message` opsional untuk sukses GET; `code` stabil wajib untuk error bisnis, `errors` hanya bila relevan. 204 tidak memiliki body. 201 untuk pembuatan resource, 200 untuk pembacaan/perubahan/aksi. Respons file bukan JSON. Untuk semua list admin dan riwayat siswa: `page` default 1, `per_page` default 20 maks 100 (usulan); `search` bila dinyatakan; sort hanya whitelist, default id desc kecuali jadwal dan program publik. Query filter invalid ditolak 422. `from` dan `to` adalah tanggal lokal inklusif; konversi ke interval UTC setengah terbuka bila filter timestamp. Jangan mengizinkan query kolom arbitrer. Endpoint summary/dashboard tidak dipaginasi, hanya agregat dan daftar singkat terbatas.

## 2. Autentikasi dan otorisasi (FR-G05, FR-S08/09, FR-A14/15)

Browser meminta GET `/sanctum/csrf-cookie` (di luar prefix), lalu POST `/api/v1/login` dengan email dan password. Gunakan route session Laravel dengan middleware stateful yang sesuai, regenerasi session setelah login. Browser mengirim credentials dan header X-XSRF-TOKEN yang benar pada mutasi. Produksi satu origin HTTPS melalui Nginx; route `/api/`, `/sanctum/csrf-cookie`, `/broadcasting/auth` menuju Laravel, `/app/` menuju Reverb. Development gunakan hostname konsisten dan origin eksplisit bila berbeda. Jangan simpan bearer token/session di localStorage.

| Method | Path | Akses | Request / hasil |
|---|---|---|---|
| POST | /login | Guest | email, password → 200 identitas akun; pending/rejected mendapat session terbatas, inactive ditolak |
| GET | /me | Auth | id, name, email, role, status, must_change_password, student_id jika ada |
| POST | /logout | Auth | 204; invalidasi session dan regenerasi CSRF |
| PUT | /password | Auth | current_password, password, password_confirmation → 200; hapus flag wajib ganti |

Akun aktif dengan must_change_password hanya boleh mengakses me/password/logout. Akun pending hanya boleh mengakses me/status/logout; akun rejected boleh mengakses me/status/resubmit/logout. Endpoint siswa aktif, admin, enrollment, billing, attendance, dan export ditolak. Akun inactive ditolak. Identitas siswa diturunkan dari session, bukan body. Middleware role dan policy memeriksa ownership, status akun, dan hak objek pada setiap request termasuk ekspor dan broadcast auth. Akses resource siswa lain mengembalikan 404; role salah 403. Login generic 401 untuk kredensial salah; status akun hanya diungkap setelah kredensial valid. Rate limit login, registrasi, resubmit, reset admin, dan token. Password sementara admin-registration berlaku 24 jam, hanya ditampilkan sekali kepada admin terotorisasi dengan `Cache-Control: no-store`, dan tidak dikirim melalui event/log. Tidak ada endpoint forgot password publik.

## 3. Website publik dan pendaftaran (FR-G01–04)

| Method | Path | Request / hasil |
|---|---|---|
| GET | /public/institution | Profil publik: name, description, address, phone, email, logo_url |
| GET | /public/programs | Program aktif + published; search, billing_type; daftar ringkas |
| GET | /public/programs/{slug} | Detail program dan mata pelajaran aktif |
| POST | /registrations | name, email, password, password_confirmation, requested_program_id, profile_data → 201 status pending |
| GET | /registrations/status | Auth pending/rejected; status pendaftaran sendiri dan informasi minimum |
| POST | /registrations/resubmit | Auth rejected; requested_program_id, profile_data, privacy consent → 200 status pending |

Program publik memuat id, name, slug, description, image_url, price, billing_type, total_meetings, validity_days, subjects. Program tidak aktif/tidak published tidak bisa diakses publik melalui slug. Registrasi membuat akun pending dan registration atomik. Field wajib: name, email, password, password_confirmation, phone, requested_program_id, birth_date, education_status, privacy consent, serta school_name dan education_level bila education_status adalah schooling atau graduated. Field opsional: gender dan address. `profile_data` memakai whitelist yang sama, tanpa password. Untuk not_yet_schooling, school_name dan education_level wajib NULL. Data wali wajib untuk siswa di bawah umur; guardian consent harus dicatat beserta metadata yang tersedia. Nama sekolah manual, tanpa integrasi Dapodik/API/master sekolah. Balikan registrasi tidak berisi biodata lengkap atau kredensial. Status hanya dapat dibaca melalui session akun sendiri, bukan ID/email anonim. Rejected dapat resubmit memakai akun/registration yang sama tanpa duplikat. FR-RT06 menggunakan private account channel.

## 4. Portal siswa (FR-S01–11)

Seluruh endpoint berikut memerlukan akun siswa aktif, kecuali ketentuan password di bagian 2.

| Method | Path | Request / hasil |
|---|---|---|
| GET | /student/dashboard | Ringkasan kelas, kehadiran, sesi aktif, tagihan belum lunas |
| GET | /student/classes | Kelas sendiri; program dan subject ringkas |
| GET | /student/schedules | Jadwal kelas sendiri; class_id, day_of_week |
| GET | /student/attendance-sessions | Sesi open untuk roster sendiri; kelayakan dan alasan jika terkunci |
| POST | /student/attendance-sessions/{id}/check-in | token string enam digit → 200 attendance |
| GET | /student/attendances | Riwayat pribadi; from,to,class_id,program_id,status |
| GET | /student/profile | Biodata sendiri melalui resource whitelist |
| PATCH | /student/profile | Hanya `phone`, `address`, dan `school_name` bila education_status mengizinkan; identitas dari session |
| GET | /student/invoices | program_id,billing_type,status,from,to; status unpaid/paid |
| GET | /student/invoices/{id} | Detail tagihan milik siswa |
| GET | /student/payments | Riwayat pembayaran sendiri; from,to,status |
| GET | /student/payments/{id}/receipt | PDF kuitansi milik sendiri, termasuk tanda batal jika void |

Contoh sesi aktif (ID dummy):
```json
{"data":[{"id":12,"class_id":5,"class_name":"Matematika A","program_id":2,"session_date":"2026-11-30","status":"open","can_check_in":false,"block_reason":"PAYMENT_REQUIRED","attendance_status":"pending"}]}
```
Contoh submit:
```json
{"token":"048261"}
```
Contoh respons sukses:
```json
{"data":{"id":90,"attendance_session_id":12,"status":"present","checked_in_at":"2026-11-30T08:01:00Z"},"message":"Absensi berhasil."}
```
Token wajib string supaya nol di awal terjaga. Backend memvalidasi akun, roster/kelas dan enrollment aktif, sesi open, token, pelunasan cakupan, kuota dan duplikasi dalam transaksi sesuai DATABASE.md. Siswa inactive tetap ditolak walaupun ada di snapshot; pengecualian admin wajib alasan/audit dan tidak melewati validasi pembayaran, status, atau kuota. `can_check_in` hanya petunjuk UI, bukan otorisasi. Row pending sudah ada sejak sesi open; submit memperbarui row, bukan membuat duplikat. Pending bukan Alpa. Status tepat pada `late_after_at` adalah present; setelah melewati batas menjadi late. Batas dihitung dari waktu mulai jadwal dan disnapshot saat open. Jangan mengirim token/hash, data siswa lain, atau data pembayaran milik orang lain. Bila status pembayaran berubah, refetch sesi aktif dan invoice.

## 5. Admin — pengguna dan pendaftaran (FR-A01–04)

Seluruh `/admin/*` memerlukan admin aktif tanpa kewajiban ganti password. Tidak ada role guru dalam MVP.

| Method | Path | Request / hasil |
|---|---|---|
| GET | /admin/dashboard | Statistik siswa, kelas, sesi, absensi dan keuangan; periode filter |
| GET | /admin/registrations | status,source,search,from,to |
| GET | /admin/registrations/{id} | Detail pendaftaran |
| POST | /admin/registrations/{id}/approve | placements: array {program_id,class_ids} → 200 akun/siswa aktif |
| POST | /admin/registrations/{id}/reject | review_note wajib → 200 rejected |
| GET | /admin/students | search,status,program_id,class_id |
| POST | /admin/students | name,email,profile_data,placements → 201 pendaftaran admin approved dan `temporary_password` sekali tampil |
| GET | /admin/students/{id} | Detail siswa, program/kelas ringkas |
| PATCH | /admin/students/{id} | Biodata whitelist; jangan menerima role, password hash atau status bebas |
| POST | /admin/students/{id}/deactivate | → 200 inactive, cabut session |
| POST | /admin/students/{id}/activate | → 200 active |
| POST | /admin/students/{id}/reset-password | reason, identity_verification_note → 200; password sementara sekali tampil |

placements minimal satu program dan kelas yang cocok pada approval/manual registration; setiap kelas harus aktif dan berada dalam program enrollment. Approval atomik dan hanya dari pending. Pendaftaran admin membuat password acak yang berlaku 24 jam, `must_change_password=true`, dan mengembalikan `temporary_password` hanya sekali dengan `Cache-Control: no-store`; password tidak boleh muncul pada endpoint detail, event, log, atau audit payload. Reset admin wajib menyertakan alasan dan catatan verifikasi identitas, mencabut seluruh session siswa, dan menerapkan aturan password sementara yang sama. Penonaktifan tidak menghapus histori; reaktivasi tidak otomatis memberi hak kelas yang sudah berakhir. Tidak ada DELETE siswa.

## 6. Admin — akademik (FR-A05–08,18–20)

| Method | Path | Request / hasil |
|---|---|---|
| GET, POST | /admin/programs | List search,is_active,is_published,billing_type; create name,slug,description,price,billing_type,total_meetings,validity_days,is_active,is_published |
| GET, PATCH | /admin/programs/{id} | Detail/update whitelist field create |
| GET, POST | /admin/subjects | List search,is_active; create code,name,description,is_active |
| GET, PATCH | /admin/subjects/{id} | Detail/update |
| GET, POST | /admin/programs/{id}/subjects | List relasi; attach subject_id → 201 |
| PATCH | /admin/programs/{id}/subjects/{relation_id} | is_active |
| GET, POST | /admin/classes | List program_id,subject_id,is_active,search; create program_subject_id,code,name,is_active |
| GET, PATCH | /admin/classes/{id} | Detail/update; program_subject_id tidak dipindah untuk kelas historis |
| GET, POST | /admin/enrollments | List student_id,program_id,status; create student_id,program_id,started_on |
| PATCH | /admin/enrollments/{id} | status, ended_on sesuai transisi |
| GET, POST | /admin/enrollments/{id}/classes | List membership; attach class_id |
| PATCH | /admin/enrollments/{id}/classes/{membership_id} | is_active; server catat joined_at/left_at sesuai transisi |
| GET, POST | /admin/schedules | List class_id,day_of_week,is_active; create class_id,day_of_week,start_time,end_time,is_active |
| GET, PATCH | /admin/schedules/{id} | Detail/update |

Tidak ada delete bebas untuk master historis; gunakan is_active. Program package wajib total_meetings dan validity_days positif; non-package keduanya NULL. price string decimal; kebijakan gratis belum final. Perubahan billing_type ketika ada kepesertaan berjalan ditolak sampai kebijakan migrasi disetujui. Nama, kode, slug dan relasi mengikuti unique constraint database. Validasi bentrok jadwal dan membership lintas program. Upload image/logo belum difinalisasi (format, ukuran dan penyimpanan); jangan menerima path arbitrer dari browser. Bila disetujui, tambah endpoint multipart terotorisasi dan validasi MIME/ukuran di server.

## 7. Admin — sesi absensi (FR-A09–11)

| Method | Path | Request / hasil |
|---|---|---|
| GET | /admin/attendance-sessions | class_id,program_id,from,to,status |
| POST | /admin/attendance-sessions | schedule_id,session_date → 201 planned |
| GET | /admin/attendance-sessions/{id} | Detail sesi tanpa token_hash |
| POST | /admin/attendance-sessions/{id}/open | → 200 sesi open dan token sekali tampil untuk admin |
| POST | /admin/attendance-sessions/{id}/rotate-token | → 200 token baru sekali tampil untuk admin; hanya saat sesi open |
| GET | /admin/attendance-sessions/{id}/logs | Audit rotasi token dan perubahan sesi |
| POST | /admin/attendance-sessions/{id}/close | → 200 closed, pending menjadi absent |
| GET | /admin/attendance-sessions/{id}/attendances | status,search; daftar roster dan catatan |
| GET | /admin/attendance-sessions/{id}/summary | Agregat seluruh roster, bukan hanya halaman aktif |
| PATCH | /admin/attendance-sessions/{id}/attendances/{attendance_id} | status,reason wajib → 200 hasil koreksi |
| GET | /admin/attendance-sessions/{id}/attendances/{attendance_id}/logs | Riwayat audit |

Contoh open response (dummy, khusus admin):
```json
{"data":{"id":12,"status":"open","token":"048261"},"message":"Sesi absensi dibuka."}
```
Planned dapat dikoreksi tanggal/jadwal sebelum open. Open menyimpan `late_after_at` dari waktu mulai jadwal + toleransi institusi 0–120 menit dan membuat snapshot roster; perubahan membership atau jadwal rutin hanya berlaku untuk sesi berikutnya. Close atomik; sesi open/closed mempertahankan snapshot dan sesi closed tidak dibuka kembali pada MVP. Token plaintext tidak tersimpan/log/broadcast, response open dan rotate menggunakan `Cache-Control: no-store`. Rotasi hanya saat sesi open, langsung membatalkan token lama, tidak mengubah attendance yang sudah tercatat, dan menulis `attendance_session_logs`. Koreksi status final present,late,excused,sick,absent; pending bukan status koreksi bebas. Admin override/pengecualian siswa di luar roster dicatat dengan reason dan audit, tetapi validasi pembayaran, status siswa, dan kuota tetap berlaku. Summary: total, pending, present, late, excused, sick, absent. Validasi ID attendance memang milik sesi.

## 8. Admin — tagihan dan pembayaran (FR-A21–24)

| Method | Path | Request / hasil |
|---|---|---|
| GET | /admin/invoices | student_id,program_id,billing_type,status,from,to |
| POST | /admin/invoices | enrollment_id dan cakupan sesuai jenis biaya → 201 |
| GET | /admin/invoices/{id} | Detail tagihan dan status derived |
| POST | /admin/invoices/{id}/payments | method,paid_at,note opsional → 201 payment |
| GET | /admin/payments | student_id,program_id,method,status,from,to |
| GET | /admin/payments/{id} | Detail pembayaran |
| POST | /admin/payments/{id}/void | reason wajib → 200 void |
| GET | /admin/payments/{id}/logs | Audit pembayaran |
| GET | /admin/payments/{id}/receipt | PDF kuitansi |

Endpoint pembayaran menerima `method`, `paid_at`, `reference_number` untuk transfer, dan `note` opsional; nominal selalu diambil dari invoice. Endpoint receipt mengembalikan PDF template tetap untuk pembayaran valid maupun histori VOID.

Contoh create invoice bulanan:
```json
{"enrollment_id":17,"billing_month":"2026-11-01"}
```
Untuk meeting kirim attendance_session_id; untuk package kirim package_start_on yang ditentukan admin. Jenis biaya diambil dari program; jangan mengirim amount, invoice_number, coverage_key, package_end_on atau package_meetings dari client. `billing_month` harus bulan kalender Asia/Jakarta. `due_on` opsional dan tidak menjadi syarat tambahan absensi bila invoice lunas. Server membuat dan memvalidasi coverage key, snapshot harga/cakupan, menghitung akhir paket inklusif, memvalidasi sisa kuota dan UQ enrollment/active coverage. Invoice berstatus `void` tidak dapat dibayar; invoice issued berstatus `paid` jika ada payment valid, selain itu `unpaid`. Invoice salah dibatalkan dengan alasan/audit lalu diterbitkan ulang; invoice lunas hanya setelah payment valid terkait dibatalkan secara terkontrol. Contoh resource:
```json
{"data":{"id":25,"invoice_number":"INV-EXAMPLE","enrollment_id":17,"billing_type":"monthly","program_name_snapshot":"Bimbel SMA","amount":"250000.00","billing_month":"2026-11-01","status":"unpaid"}}
```
Contoh pembayaran:
```json
{"method":"cash","paid_at":"2026-11-30T08:00:00Z","reference_number":null,"note":"Diterima admin"}
```
Server mengambil nominal invoice, lock enrollment/invoice, cek invoice issued dan tidak ada payment valid, simpan payment dan log atomik. Tidak menerima pembayaran parsial, cicilan, nominal client, payment gateway, atau upload bukti transfer. Untuk transfer, reference_number dan note opsional. Void pembayaran membutuhkan actor, waktu, alasan dan audit, bukan refund otomatis; invoice kembali unpaid bila tidak ada payment valid. Payment pengganti dicatat sebagai transaksi baru setelah void; riwayat tetap. Tidak ada endpoint delete transaksi atau edit nominal invoice bebas. Invoice replacement memakai void invoice dengan alasan/audit; tidak ada penghapusan histori absensi. Paket habis/expired memblokir check-in dan sisa kuota tidak dipindahkan ke paket baru.

## 9. Admin — laporan dan pengaturan (FR-A12/13/16/17/25–27)

| Method | Path | Query / hasil |
|---|---|---|
| GET | /admin/reports/attendance | from,to,program_id,class_id,student_id,status; data berpaginasi dan summary |
| GET | /admin/reports/attendance/export | filter sama + format=xlsx atau pdf; file seluruh hasil |
| GET | /admin/reports/finance | from,to,program_id,student_id,method,status; daftar transaksi dan summary |
| GET | /admin/reports/finance/export | filter sama + format=xlsx atau pdf; file seluruh hasil |
| GET | /admin/institution | Data pengaturan lembaga |
| PATCH | /admin/institution | name,description,address,phone,email |

Laporan attendance menggunakan session_date lokal; pending terpisah dari Alpa. Finance menggunakan paid_at, payment valid untuk pemasukan; void dan invoice void dipisahkan. Kuitansi PDF template tetap memuat nomor unik, identitas lembaga/siswa, program, cakupan, nominal, metode, tanggal pembayaran dan status valid/VOID; hanya pembayaran valid yang menerbitkan kuitansi. Ringkasan dan ekspor menggunakan query filter yang sama. Jika perlu ringkasan tagihan, tampilkan terpisah dari pemasukan; jangan mencampur periode issued_at dan paid_at tanpa label. Respons laporan list memiliki `summary` selain data/meta/links. PDF Content-Type application/pdf, XLSX application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, Content-Disposition attachment dengan nama file aman. Backend membatasi export XLSX maksimal 5.000 baris dan PDF maksimal 1.000 baris; jika terlampaui kembalikan error validasi yang jelas. Target baseline masing-masing maksimal 30 detik, tanpa mengganggu transaksi utama. Proteksi akses dan formula injection Excel. Jangan URL file publik permanen. Frontend menangani JSON error walaupun meminta file.

## 10. Error code dan status HTTP

| HTTP | Code | Kondisi |
|---|---|---|
| 400 | BAD_REQUEST | Request tidak dapat diparse |
| 401 | UNAUTHENTICATED | Tidak ada session valid |
| 401 | INVALID_CREDENTIALS | Kredensial login salah |
| 403 | FORBIDDEN | Role tidak sesuai |
| 403 | ACCOUNT_NOT_ACTIVE | Akun inactive |
| 403 | ACCOUNT_STATUS_RESTRICTED | Akun pending/rejected hanya memiliki akses terbatas |
| 403 | PASSWORD_CHANGE_REQUIRED | Wajib ganti password |
| 403 | TEMPORARY_PASSWORD_EXPIRED | Password sementara sudah kedaluwarsa; minta admin menerbitkan ulang |
| 403 | CLASS_ACCESS_DENIED | Tidak berhak atas kelas/roster yang dapat diketahui siswa |
| 403 | PAYMENT_REQUIRED | Invoice cakupan tidak ada atau tidak lunas |
| 403 | PACKAGE_EXPIRED | Paket di luar masa berlaku |
| 403 | PACKAGE_QUOTA_EXHAUSTED | Kuota paket habis |
| 404 | NOT_FOUND | Objek tidak ada atau bukan milik pengguna |
| 409 | ATTENDANCE_ALREADY_RECORDED | Absensi sudah tercatat |
| 409 | ATTENDANCE_SESSION_NOT_OPEN | Sesi bukan open |
| 409 | INVALID_STATE_TRANSITION | Transisi status tidak valid |
| 409 | DUPLICATE_MEMBERSHIP | Keanggotaan duplikat |
| 409 | INVOICE_ALREADY_EXISTS | Cakupan tagihan sama |
| 409 | PACKAGE_OVERLAP | Cakupan paket tumpang tindih |
| 409 | PAYMENT_ALREADY_RECORDED | Sudah ada pembayaran valid |
| 409 | SCHEDULE_CONFLICT | Jadwal bentrok |
| 409 | BILLING_TYPE_LOCKED | Jenis biaya tidak boleh diubah |
| 422 | INVALID_ATTENDANCE_TOKEN | Token salah |
| 422 | VALIDATION_FAILED | Field invalid; errors berisi pesan per field |
| 419 | CSRF_TOKEN_MISMATCH | CSRF/session perlu dipulihkan |
| 429 | RATE_LIMITED | Terlalu banyak percobaan; Retry-After bila tersedia |
| 500 | INTERNAL_ERROR | Pesan umum tanpa stack trace/SQL |
| 503 | SERVICE_UNAVAILABLE | Layanan sementara tidak tersedia |

Unique email/slug/kode pada form dipetakan ke 422 dengan errors; konflik transaksi ke 409. Jangan bocorkan keberadaan objek pribadi melalui error. 419/401: pulihkan session atau arahkan login; jangan replay mutasi otomatis. Jika timeout, periksa state lewat GET sebelum menawarkan retry. NFR-13: tombol mutasi, login, ekspor dan aksi async menampilkan loading, disabled dan guard selama pending; finally reset, pertahankan input gagal, tampilkan feedback, tanpa delay buatan. Backend tetap menerapkan unique constraint, transaction, locking dan rate limiting.

## 11. WebSocket (FR-RT01–08)

Reverb + Echo client-only. POST `/broadcasting/auth` di luar prefix; session/CSRF dan policy wajib, body `socket_id`, `channel_name` mengikuti protokol Echo/Pusher, respons signature bawaan Laravel (bukan envelope bisnis). Nama di tabel adalah nama logical private channel; Echo menambahkan prefix private- pada protokol. Jangan hardcode secret client.

| Channel | Otorisasi |
|---|---|
| admin.attendance.{sessionId} | Admin aktif, sesi valid |
| admin.registrations | Admin aktif |
| admin.payments | Admin aktif |
| student.{studentId} | Siswa aktif dengan ID sendiri |
| account.{userId} | Pemilik akun dengan status pending, rejected, atau active |
| admin.dashboard | Admin aktif; usulan channel invalidasi agregat |

Channel pra-aktivasi menggunakan private `account.{userId}`; jangan menggunakan channel publik untuk status pendaftaran. Gunakan alias event konsisten (nama berikut; jika broadcastAs digunakan Echo listen dengan awalan titik).

| Event | Channel | Payload minimal / aksi |
|---|---|---|
| AttendanceChanged | admin.attendance.{sessionId}, admin.dashboard; student pemilik bila koreksi | session_id; refetch monitoring, dashboard atau riwayat |
| AttendanceSessionOpened | student roster aktif, admin.dashboard | session_id; refetch sesi aktif |
| AttendanceSessionClosed | student roster aktif, admin.attendance.{sessionId}, admin.dashboard | session_id; refetch sesi dan disable form |
| RegistrationSubmitted | admin.registrations, admin.dashboard | registration_id; refetch daftar dan tampilkan notifikasi |
| RegistrationStatusChanged | account.{userId}, admin.registrations | user_id; refetch status akun/pendaftaran |
| InvoiceChanged | student pemilik, admin.payments, admin.dashboard | invoice_id; refetch invoice/kelayakan |
| PaymentChanged | student pemilik, admin.payments, admin.dashboard | invoice_id; refetch invoice, keuangan dan kelayakan |

Payload contoh `{"session_id":12,"occurred_at":"2026-11-30T08:01:00Z"}`. RegistrationStatusChanged hanya mengirim `user_id` atau sinyal invalidasi minimum; jangan kirim token status, token absensi, nominal, email, nama atau biodata. Queue database mengirim event setelah commit; event hanya invalidasi, bukan sumber kebenaran. Refetch dengan coalescing, cegah listener ganda dan respons usang. Reconnect/resubscribe mengambil ulang state; disconnected tampilkan status dan refresh manual. REST tetap jalan ketika Reverb/queue gagal. Otorisasi subscription saja tidak cukup: evaluasi hak penerima ketika broadcast, cabut koneksi/subscription yang tidak berhak ketika status berubah; detail revokasi diuji sebelum produksi. Logout melepas subscription. Event bisa duplikat atau tidak berurutan. Jangan menganggap kegagalan broadcast sebagai kegagalan mutasi yang sudah commit.

## 12. Pengujian kontrak dan acceptance

- Uji login, CSRF, expiry password sementara 24 jam, ganti password wajib, akses terbatas pending/rejected, role, ownership untuk setiap endpoint dan channel.
- Uji pendaftaran/approval bersamaan, kelas lintas program, duplikasi jadwal/membership; inactive tidak menghapus sejarah.
- Uji tagihan meeting/monthly/package; snapshot harga, cakupan salah, duplikasi, pembayaran penuh saja, void dan audit.
- Uji check-in tanpa pelunasan, paket habis/kedaluwarsa, token salah, batas lima percobaan per menit per siswa-sesi, rotasi token, sesi closed, duplicate, batas waktu tepat/selewat `late_after_at`, perubahan membership/jadwal setelah open, pengecualian roster, serta race check-in/koreksi/close menggunakan MySQL target.
- Uji ekspor filter sama dan akses lintas siswa ditolak; file MIME dan Excel formula injection.
- Uji loading/disabled, input dipertahankan pada gagal, timeout reconciliation, no artificial delay.
- Uji event sesudah commit, akses channel salah ditolak, reconnect refetch, queue gagal tanpa menghilangkan data REST.
- Gunakan fixture dummy; jangan memasukkan kredensial nyata ke repository. Buat feature test Laravel dan integration test Nuxt berdasarkan kontrak ini; mock UI tidak menggantikan pengujian API nyata.

DEC-001: approval siswa di bawah umur wajib memeriksa verifikasi wali manual melalui konfirmasi langsung. Metadata hasil persetujuan, waktu, admin verifier, versi kebijakan, dan catatan konfirmasi wajib tersedia; tanpa metadata lengkap approval ditolak. MVP tidak menggunakan OTP, tanda tangan digital, upload KTP, atau integrasi pihak ketiga. Pendaftaran pending/rejected yang mencapai 90 hari ditandai untuk review manual; anonimisasi hanya dilakukan melalui aksi admin sesuai kebijakan retensi dan tidak menghapus histori absensi/pembayaran.

## 13. Keputusan terbuka dan sinkronisasi

Kontrak ini merupakan usulan teknis, bukan implementasi yang telah diuji. DEC-001 telah menetapkan field utama pendaftaran/profil, verifikasi wali manual, retensi manual 90 hari, akses terbatas pending/rejected, password sementara 24 jam, reset admin-assisted, dan token absensi dengan rate limit/rotasi. DEC-002 telah menetapkan toleransi keterlambatan dan snapshot roster/jadwal. DEC-003 telah menetapkan coverage key, periode paket/bulanan, konsumsi kuota, renewal, bukti transfer, kuitansi, void, koreksi invoice dan pembayaran pengganti. DEC-004 telah menetapkan identitas MVP dan baseline kapasitas; hasil aktual diverifikasi pada QA-001. Nama endpoint, pagination default, channel admin.dashboard, method aksi dan kode error adalah keputusan desain yang diusulkan di dokumen ini. Tidak menambah fitur di luar PRD. Versi framework belum ditetapkan. Jangan coding bagian yang masih bergantung keputusan terbuka sebelum review; bila kontrak berubah perbarui dokumen dan task terkait dalam commit yang sama.
