---
name: database-design
description: Gunakan saat merancang atau mereview migration MySQL, model Eloquent, relasi, index, constraint, transaksi, locking, dan integritas data.
---

# database-design

## Acuan wajib
Baca AGENTS.md, DATABASE (kamus data, ERD, urutan migration dan transaksi), PRD, ARCHITECTURE, API_SPEC dan task. Jangan membuat skema alternatif secara diam-diam.

## Prosedur
1. Petakan tabel/kolom, PK/FK, cardinality, nullable, unique/index dan status sesuai DATABASE. Periksa migration yang sudah ada dan MySQL target; laporkan konflik.
2. Ikuti urutan dependency migration. Gunakan snake_case, tipe uang presisi tetap, konvensi waktu dokumen. Jangan mengubah histori atau menghapus siswa rutin.
3. Pastikan enrollment dan class_students konsisten; tagihan terkait enrollment dan cakupan biaya, bukan otomatis per kelas. Snapshot harga/kuota/masa berlaku sesuai desain.
3a. Untuk DEC-001, gunakan `education_status` dengan conditional nullability/validation pada `school_name` dan `education_level`, simpan metadata verifikasi wali manual (hasil, waktu, admin, versi kebijakan, catatan) tanpa plaintext password, dukung resubmit rejected pada akun/registration yang sama, dan pertahankan histori siswa.
4. Terapkan unique constraint dan transaksi/locking yang ditentukan pada absensi, tagihan, pembayaran, approval dan koreksi. Pertahankan audit; jangan hanya SELECT sebelum INSERT. Ikuti urutan lock DATABASE dan uji konkurensi.
4a. Password sementara hanya disimpan sebagai hash dengan expiry; rotasi token absensi membatalkan hash lama dan menulis audit append-only tanpa menyimpan token.
4b. Untuk DEC-002, simpan `late_after_at` sebagai snapshot saat sesi dibuka dari waktu mulai jadwal dan toleransi institusi 0–120 menit. Snapshot roster dibuat atomik saat open; locking wajib melindungi submit, koreksi dan close dari race condition.
5. Paket memiliki batas masa berlaku dan kuota. Hadir/late mengonsumsi satu kuota dari attendance valid; pending/excused/sick/absent tidak. Paket aktif tidak overlap, sisa kuota tidak dipindahkan, dan koreksi konsumsi harus atomik. Coverage key, invoice void/reissue, payment replacement, dan due date mengikuti DEC-003.
6. Uji migration, FK, unique, transaksi rollback, duplikasi dan race condition pada MySQL target dengan data sintetis. SQLite saja tidak cukup untuk verifikasi integritas kritis.
7. Jangan menjalankan migrate:fresh, db:wipe, penghapusan atau perubahan produksi tanpa izin eksplisit dan verifikasi target. Jangan mengubah migration yang sudah dipakai tanpa strategi kompatibilitas.

## Selesai bila
Skema cocok dengan dokumen, constraint benar-benar ditegakkan database, pengujian wajib lulus; perubahan desain disetujui dan disinkronkan sebelum diterapkan.

Ikuti workflow dan larangan commit/push dalam AGENTS.md. Kerjakan hanya task yang diminta.
