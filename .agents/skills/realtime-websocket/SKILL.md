---
name: realtime-websocket
description: Gunakan saat mengimplementasikan atau mereview Laravel Reverb, Echo/Pusher JS, broadcasting, private channel, database queue, reconnect dan sinkronisasi data.
---

# realtime-websocket

## Acuan wajib
Baca AGENTS.md, ARCHITECTURE bagian WebSocket, API_SPEC bagian 11, PRD dan task. Ikuti kontrak nama event/channel yang sudah ditentukan.

## Prosedur
1. Identifikasi mutasi REST, transaksi database, event invalidasi dan penerima yang sah. MySQL/REST sumber kebenaran; WebSocket tidak menyimpan transaksi.
2. Broadcast setelah commit melalui database queue. Kegagalan broadcast tidak membatalkan transaksi yang sudah tersimpan. Jangan menambah Redis/Socket.IO tanpa persetujuan.
3. Gunakan private channel dan /broadcasting/auth sesuai Sanctum/CSRF dan protokol Echo. Verifikasi role, ownership, status aktif dan hak objek. Evaluasi hak saat broadcast dan tangani revokasi subscription/logout; otorisasi awal saja tidak cukup.
4. Payload minimal sesuai API_SPEC (ID/sinyal invalidasi). Jangan kirim token absensi, nominal, email, nama, biodata, secret atau kredensial. Status pending/rejected memakai private `account.{userId}` channel yang hanya dapat diakses pemilik; event memicu refetch REST. Jangan membuat channel publik.
5. Inisialisasi Echo di client Nuxt saja, cleanup listener saat unmount/logout, cegah subscription ganda. Event memicu refetch API terotorisasi, coalescing, penanganan event ganda/tidak berurutan dan respons usang.
6. Tampilkan terhubung/reconnect/terputus. REST tetap berjalan ketika Reverb/queue mati; reconnect/resubscribe refetch data, refresh manual tersedia. Jangan mengklaim sukses berdasarkan event saja.
7. Uji dua browser/akun, event setelah commit, rollback, channel ilegal, revokasi, reconnect, queue mati dan listener ganda. HTTPS/WSS pada produksi; jangan deploy tanpa izin.

## Selesai bila
Event sesuai kontrak, tidak bocor data, REST tetap berfungsi, sinkronisasi pulih setelah reconnect dan pengujian nyata dicatat.

Ikuti workflow dan larangan commit/push dalam AGENTS.md. Kerjakan hanya task yang diminta.
