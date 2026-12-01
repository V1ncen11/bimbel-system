<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

final class BootstrapAdmin extends Command
{
    protected $signature = 'admin:bootstrap {email : Email admin} {name : Nama admin}';

    protected $description = 'Membuat akun admin aktif dengan password sementara acak yang ditampilkan sekali';

    public function handle(): int
    {
        $email = Str::lower(trim((string) $this->argument('email')));
        $name = trim((string) $this->argument('name'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email admin tidak valid.');

            return self::FAILURE;
        }

        if ($name === '') {
            $this->error('Nama admin wajib diisi.');

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error('Email admin sudah digunakan.');

            return self::FAILURE;
        }

        $temporaryPassword = Str::password(32);
        $issuedAt = now('UTC');

        DB::transaction(function () use ($email, $name, $temporaryPassword, $issuedAt): void {
            User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($temporaryPassword),
                'role' => User::ROLE_ADMIN,
                'status' => User::STATUS_ACTIVE,
                'must_change_password' => true,
                'temporary_password_issued_at' => $issuedAt,
                'temporary_password_expires_at' => $issuedAt->copy()->addDay(),
            ]);
        });

        $this->info('Akun admin berhasil dibuat.');
        $this->line('Email: '.$email);
        $this->line('Password sementara (tampilkan sekali): '.$temporaryPassword);
        $this->warn('Simpan password secara aman dan ganti pada login pertama. Password tidak disimpan plaintext oleh aplikasi.');

        return self::SUCCESS;
    }
}
