<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users');
            $table->string('student_number', 32)->unique();
            $table->string('gender', 20)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('school_name', 150)->nullable();
            $table->string('education_status', 24);
            $table->string('education_level', 50)->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 25)->nullable();
            $table->string('guardian_name', 150)->nullable();
            $table->string('guardian_phone', 25)->nullable();
            $table->dateTime('guardian_consent_at')->nullable();
            $table->string('guardian_consent_method', 32)->nullable();
            $table->foreignId('guardian_consent_verified_by')->nullable()->constrained('users');
            $table->string('guardian_consent_policy_version', 32)->nullable();
            $table->text('guardian_consent_note')->nullable();
            $table->timestamps();

        });

        DB::statement("ALTER TABLE students ADD CONSTRAINT students_education_status_check CHECK (education_status in ('schooling', 'not_yet_schooling', 'graduated'))");
        DB::statement("ALTER TABLE students ADD CONSTRAINT students_guardian_consent_method_check CHECK (guardian_consent_method is null or guardian_consent_method = 'manual_admin')");
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
