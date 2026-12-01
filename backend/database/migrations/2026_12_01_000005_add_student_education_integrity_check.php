<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE students ADD CONSTRAINT students_education_fields_check CHECK ((education_status = 'not_yet_schooling' and school_name is null and education_level is null) or (education_status in ('schooling', 'graduated') and school_name is not null and education_level is not null))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE students DROP CHECK students_education_fields_check');
    }
};
