<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('email', 254)->change();
            $table->string('role', 16)->default('student')->after('password');
            $table->string('status', 16)->default('pending')->after('role');
            $table->boolean('must_change_password')->default(false)->after('status');
            $table->dateTime('temporary_password_issued_at')->nullable()->after('must_change_password');
            $table->dateTime('temporary_password_expires_at')->nullable()->after('temporary_password_issued_at');
            $table->index(['role', 'status'], 'users_role_status_index');
        });

        DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role in ('admin', 'student'))");
        DB::statement("ALTER TABLE users ADD CONSTRAINT users_status_check CHECK (status in ('pending', 'active', 'rejected', 'inactive'))");
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            DB::statement('ALTER TABLE users DROP CHECK users_role_check');
            DB::statement('ALTER TABLE users DROP CHECK users_status_check');
            $table->dropIndex('users_role_status_index');
            $table->dropColumn([
                'role',
                'status',
                'must_change_password',
                'temporary_password_issued_at',
                'temporary_password_expires_at',
            ]);
            $table->string('email')->change();
        });
    }
};
