# Konfigurasi Development

Konfigurasi ini berlaku untuk development lokal dan tidak menyimpan credential di repository.

| Komponen | Alamat |
|---|---|
| Frontend Nuxt | `http://localhost:3200` |
| Backend Laravel | `http://localhost:8001` |
| API prefix | `http://localhost:8001/api/v1` |
| CSRF cookie | `http://localhost:8001/sanctum/csrf-cookie` |
| MySQL | `127.0.0.1:3306` |

Frontend memakai `NUXT_PUBLIC_API_BASE_URL=http://localhost:8001`. Nilai ini bersifat public dan bukan secret. Client API selalu memakai `credentials: include`, meminta cookie CSRF sebelum mutasi, mengirim `X-XSRF-TOKEN`, dan memiliki timeout serta klasifikasi error network, timeout, validation, dan server.

Backend mengizinkan hanya origin `http://localhost:3200` untuk CORS credentialed request. `SANCTUM_STATEFUL_DOMAINS` memakai `localhost:3200`, sedangkan cookie session memakai domain `localhost`, `SameSite=Lax`, dan `Secure=false` khusus HTTP development. Jangan menggunakan wildcard origin untuk request dengan credential.

## Menjalankan

Backend dengan PHP Laragon:

```powershell
$phpDir = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64'
$env:Path = "$phpDir;D:\laragon\bin\composer;$env:Path"
Set-Location D:\laragon\www\bimbel-system\backend
& "$phpDir\php.exe" artisan serve --host localhost --port 8001
```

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
