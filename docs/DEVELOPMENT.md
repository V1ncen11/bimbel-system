# Konfigurasi Development

Konfigurasi ini berlaku untuk development lokal dan tidak menyimpan credential di repository.

| Komponen | Alamat |
|---|---|
| Frontend Nuxt | `http://localhost:3200` |
| Backend Laravel | `http://localhost:8001` |
| API prefix | `http://localhost:8001/api/v1` |
| CSRF cookie | `http://localhost:8001/sanctum/csrf-cookie` |
| Broadcast auth | `http://localhost:8001/broadcasting/auth` |
| Reverb WebSocket | `ws://localhost:8080/app/{REVERB_APP_KEY}` |
| MySQL | `127.0.0.1:3306` |

Frontend memakai `NUXT_PUBLIC_API_BASE_URL=http://localhost:8001`. Nilai ini bersifat public dan bukan secret. Client API selalu memakai `credentials: include`, meminta cookie CSRF sebelum mutasi, mengirim `X-XSRF-TOKEN`, dan memiliki timeout serta klasifikasi error network, timeout, validation, dan server.

Echo client-only memakai `laravel-echo` dan `pusher-js` untuk Reverb. `NUXT_PUBLIC_REVERB_APP_KEY`, host, port, dan scheme boleh tersedia pada public runtime config; `REVERB_APP_SECRET` hanya berada di backend `.env` dan tidak pernah dikirim ke frontend. Channel yang digunakan adalah private `account.{userId}` dan hanya pemilik session yang dapat melakukan authorization.

Backend mengizinkan hanya origin `http://localhost:3200` untuk CORS credentialed request. `SANCTUM_STATEFUL_DOMAINS` memakai `localhost:3200`, sedangkan cookie session memakai domain `localhost`, `SameSite=Lax`, dan `Secure=false` khusus HTTP development. Jangan menggunakan wildcard origin untuk request dengan credential.

Autentikasi web menggunakan Sanctum session cookie, bukan JWT atau personal access token. Alur browser: GET `/sanctum/csrf-cookie`, simpan cookie browser, lalu kirim `X-XSRF-TOKEN` pada mutasi. Endpoint AUTH-002 adalah `POST /api/v1/login`, `GET /api/v1/me`, `POST /api/v1/logout`, dan `PUT /api/v1/password`. Login memakai limiter `login` maksimal lima percobaan per menit per email/IP; pesan credential salah tetap generic. Akun pending/rejected hanya memperoleh session terbatas, akun inactive ditolak, dan akun dengan password sementara wajib menggantinya sebelum fitur utama. Perubahan password menghapus session database lain milik akun, mempertahankan session aktif, mengganti flag sementara, dan meregenerasi session.

Reverb memakai allowlist host eksplisit `localhost` melalui `REVERB_ALLOWED_ORIGINS`. Reverb 1.14.0 mencocokkan host hasil parsing origin, sedangkan CORS HTTP tetap memakai origin lengkap. Bind socket server menggunakan `127.0.0.1` karena ReactPHP memerlukan alamat IP; client tetap terhubung ke `ws://localhost:8080`.

Queue memakai driver database pada `bimbel_dev`. Event broadcast mengimplementasikan `ShouldDispatchAfterCommit`, payload hanya berisi `event_id`, dan REST/MySQL tetap menjadi sumber kebenaran.

## Menjalankan

Backend dengan PHP Laragon:

```powershell
$phpDir = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64'
$env:Path = "$phpDir;D:\laragon\bin\composer;$env:Path"
Set-Location D:\laragon\www\bimbel-system\backend
& "$phpDir\php.exe" artisan serve --host localhost --port 8001
```

Reverb:

```powershell
& "$phpDir\php.exe" artisan reverb:start --host 127.0.0.1 --port 8080
```

Queue worker:

```powershell
& "$phpDir\php.exe" artisan queue:work database --queue=default --sleep=1 --tries=1 --timeout=30
```

Bootstrap admin dilakukan manual dan tidak menyimpan credential tetap pada source atau seeder:

```powershell
& "$phpDir\php.exe" artisan admin:bootstrap admin@example.invalid "Nama Admin"
```

Perintah tersebut membuat password sementara acak, menyimpannya sebagai hash, menetapkan expiry 24 jam dan kewajiban ganti password, lalu menampilkan password hanya sekali pada console. Jangan menyalin password ke log atau repository.

Untuk mengirim signal teknis minimal ke private channel setelah transaksi commit, gunakan user development yang sudah terverifikasi:

```powershell
& "$phpDir\php.exe" artisan realtime:emit <user-id> --event-id=setup006-check
```

Perintah tersebut bukan endpoint publik dan tidak membawa credential, nominal, email, nama, biodata, atau token.

Frontend dengan runtime Node.js khusus project:

```powershell
Set-Location D:\laragon\www\bimbel-system\frontend
powershell.exe -NoProfile -ExecutionPolicy Bypass -File .\dev.ps1 --host localhost --port 3200
```

Pemeriksaan dasar:

```powershell
Invoke-WebRequest http://localhost:8001/api/v1/health
Invoke-WebRequest http://localhost:8001/sanctum/csrf-cookie
```

Contoh pemeriksaan autentikasi harus memakai cookie jar yang sama untuk CSRF, login, dan request berikutnya. Jangan menyimpan cookie session, password, atau token CSRF ke source control.
