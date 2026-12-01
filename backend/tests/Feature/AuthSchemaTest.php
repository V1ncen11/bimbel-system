<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\Registration;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthSchemaTest extends TestCase
{
    use DatabaseTransactions;

    public function test_auth_models_create_expected_relations_and_server_generated_student_number(): void
    {
        $program = Program::query()->create([
            'name' => 'Program Testing',
            'slug' => 'program-testing-'.Str::lower(Str::random(8)),
            'price' => '250000.00',
            'billing_type' => Program::BILLING_MONTHLY,
        ]);
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
        $studentUser = User::factory()->create([
            'email' => ' Student@Example.com ',
            'role' => User::ROLE_STUDENT,
            'status' => User::STATUS_ACTIVE,
        ]);

        $student = Student::query()->create([
            'user_id' => $studentUser->id,
            'birth_date' => '2010-01-15',
            'school_name' => 'Sekolah Testing',
            'education_status' => 'schooling',
            'education_level' => 'SMA',
            'phone' => '081234567890',
        ]);
        $registration = Registration::query()->create([
            'user_id' => $studentUser->id,
            'requested_program_id' => $program->id,
            'source' => Registration::SOURCE_SELF,
            'status' => Registration::STATUS_PENDING,
            'profile_data' => [
                'phone' => '081234567890',
                'education_status' => 'schooling',
            ],
            'privacy_consent_at' => now('UTC'),
            'privacy_policy_version' => '2026-01',
            'reviewed_by' => $admin->id,
        ]);

        $this->assertMatchesRegularExpression('/^STU-[0-9A-HJKMNP-TV-Z]{26}$/', $student->student_number);
        $this->assertSame($student->id, $studentUser->fresh()->student->id);
        $this->assertSame($registration->id, $studentUser->fresh()->registration->id);
        $this->assertSame($studentUser->id, $registration->fresh()->user->id);
        $this->assertSame($program->id, $registration->fresh()->requestedProgram->id);
        $this->assertSame($admin->id, $registration->fresh()->reviewer->id);
        $this->assertSame('student@example.com', $studentUser->email);
    }

    public function test_database_rejects_duplicate_email_and_student_number(): void
    {
        $user = User::factory()->create(['email' => 'duplicate@example.com']);

        $this->expectException(QueryException::class);
        DB::table('users')->insert([
            'name' => 'Duplicate',
            'email' => 'duplicate@example.com',
            'password' => Hash::make(Str::password(32)),
            'role' => User::ROLE_STUDENT,
            'status' => User::STATUS_PENDING,
            'must_change_password' => false,
        ]);

        $this->assertNotNull($user);
    }

    public function test_database_rejects_duplicate_student_number(): void
    {
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $firstStudent = Student::query()->create([
            'user_id' => $firstUser->id,
            'education_status' => 'not_yet_schooling',
        ]);

        $this->expectException(QueryException::class);
        DB::table('students')->insert([
            'user_id' => $secondUser->id,
            'student_number' => $firstStudent->student_number,
            'education_status' => 'not_yet_schooling',
        ]);
    }

    public function test_database_checks_program_billing_and_education_values(): void
    {
        $this->expectException(QueryException::class);
        DB::table('programs')->insert([
            'name' => 'Invalid Package',
            'slug' => 'invalid-package-'.Str::lower(Str::random(8)),
            'price' => '100000.00',
            'billing_type' => 'package',
            'is_active' => true,
            'is_published' => false,
        ]);
    }

    public function test_database_rejects_inconsistent_education_fields(): void
    {
        $user = User::factory()->create();

        $this->expectException(QueryException::class);
        DB::table('students')->insert([
            'user_id' => $user->id,
            'student_number' => 'STU-'.(string) Str::ulid(),
            'education_status' => 'not_yet_schooling',
            'school_name' => 'Tidak boleh terisi',
        ]);
    }

    public function test_admin_bootstrap_generates_a_hashed_temporary_password_once(): void
    {
        Artisan::call('admin:bootstrap', [
            'email' => 'Admin@Example.com',
            'name' => 'Admin Bootstrap Test',
        ]);

        $output = Artisan::output();
        preg_match('/Password sementara.*: ([^\r\n]+)/u', $output, $matches);

        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->assertCount(2, $matches);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertSame(User::STATUS_ACTIVE, $admin->status);
        $this->assertTrue($admin->must_change_password);
        $this->assertTrue(Hash::check(trim($matches[1]), $admin->getRawOriginal('password')));
        $this->assertNotSame(trim($matches[1]), $admin->getRawOriginal('password'));
        $this->assertEqualsWithDelta(24, $admin->temporary_password_issued_at->diffInHours($admin->temporary_password_expires_at), 0.01);
    }
}
