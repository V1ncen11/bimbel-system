<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users');
            $table->foreignId('requested_program_id')->nullable()->constrained('programs');
            $table->string('source', 16);
            $table->string('status', 16)->default('pending');
            $table->json('profile_data');
            $table->dateTime('privacy_consent_at');
            $table->string('privacy_policy_version', 32);
            $table->dateTime('guardian_consent_at')->nullable();
            $table->string('guardian_consent_method', 32)->nullable();
            $table->foreignId('guardian_consent_verified_by')->nullable()->constrained('users');
            $table->string('guardian_consent_policy_version', 32)->nullable();
            $table->text('guardian_consent_note')->nullable();
            $table->unsignedInteger('resubmission_count')->default(0);
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->dateTime('reviewed_at')->nullable();
            $table->text('review_note')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at'], 'registrations_status_created_at_index');
        });

        DB::statement("ALTER TABLE registrations ADD CONSTRAINT registrations_source_check CHECK (source in ('self', 'admin'))");
        DB::statement("ALTER TABLE registrations ADD CONSTRAINT registrations_status_check CHECK (status in ('pending', 'approved', 'rejected'))");
        DB::statement("ALTER TABLE registrations ADD CONSTRAINT registrations_guardian_consent_method_check CHECK (guardian_consent_method is null or guardian_consent_method = 'manual_admin')");
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
