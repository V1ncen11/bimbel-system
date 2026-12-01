<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->text('description')->nullable();
            $table->string('image_path', 255)->nullable();
            $table->decimal('price', 12, 2);
            $table->string('billing_type', 16);
            $table->unsignedInteger('total_meetings')->nullable();
            $table->unsignedInteger('validity_days')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['is_active', 'is_published'], 'programs_active_published_index');
        });

        DB::statement('ALTER TABLE programs ADD CONSTRAINT programs_price_nonnegative_check CHECK (price >= 0)');
        DB::statement("ALTER TABLE programs ADD CONSTRAINT programs_billing_type_check CHECK (billing_type in ('meeting', 'monthly', 'package'))");
        DB::statement("ALTER TABLE programs ADD CONSTRAINT programs_billing_fields_check CHECK ((billing_type = 'package' and total_meetings is not null and total_meetings > 0 and validity_days is not null and validity_days > 0) or (billing_type in ('meeting', 'monthly') and total_meetings is null and validity_days is null))");
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
