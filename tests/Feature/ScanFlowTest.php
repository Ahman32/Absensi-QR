<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ScanFlowTest extends TestCase
{
    use RefreshDatabase;

    private function makeScenario(array $sessionOverrides = []): array
    {
        $guru = User::factory()->admin()->create();
        $kelas = Kelas::factory()->create(['wali_kelas_id' => $guru->id]);
        $mapel = MataPelajaran::factory()->create(['kelas_id' => $kelas->id, 'guru_id' => $guru->id]);

        $siswaUser = User::factory()->siswa()->create();
        $siswa = Siswa::factory()->create([
            'user_id' => $siswaUser->id,
            'kelas_id' => $kelas->id,
            'no_hp_orang_tua' => '081234567890',
        ]);

        $token = Str::random(32);
        $session = AttendanceSession::factory()->create(array_merge([
            'kelas_id' => $kelas->id,
            'mata_pelajaran_id' => $mapel->id,
            'teacher_id' => $guru->id,
            'qr_token' => $token,
            'expires_at' => now()->addMinutes(15),
        ], $sessionOverrides));

        return compact('siswaUser', 'siswa', 'session', 'token');
    }

    public function test_student_can_scan_and_record_attendance(): void
    {
        ['siswaUser' => $user, 'session' => $session, 'token' => $token] = $this->makeScenario();

        $response = $this->actingAs($user)->postJson('/scan', ['token' => $token]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('record.status', 'hadir');

        $this->assertDatabaseHas('attendance_records', [
            'session_id' => $session->id,
            'status' => 'hadir',
        ]);

        // Verify a wa_link was generated with the normalized phone number
        $record = AttendanceRecord::first();
        $this->assertStringStartsWith('https://wa.me/628123456789', $record->wa_link);
    }

    public function test_student_cannot_scan_twice(): void
    {
        ['siswaUser' => $user, 'token' => $token] = $this->makeScenario();

        $this->actingAs($user)->postJson('/scan', ['token' => $token])->assertOk();
        $response = $this->actingAs($user)->postJson('/scan', ['token' => $token]);

        $response->assertStatus(409)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 'already_scanned');

        $this->assertDatabaseCount('attendance_records', 1);
    }

    public function test_student_cannot_scan_expired_session(): void
    {
        ['siswaUser' => $user, 'token' => $token] = $this->makeScenario([
            'expires_at' => now()->subMinute(),
        ]);

        $response = $this->actingAs($user)->postJson('/scan', ['token' => $token]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 'expired');

        $this->assertDatabaseCount('attendance_records', 0);
    }

    public function test_student_cannot_scan_closed_session(): void
    {
        ['siswaUser' => $user, 'token' => $token] = $this->makeScenario([
            'is_active' => false,
        ]);

        $response = $this->actingAs($user)->postJson('/scan', ['token' => $token]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->assertDatabaseCount('attendance_records', 0);
    }

    public function test_invalid_token_is_rejected(): void
    {
        $user = User::factory()->siswa()->create();
        Siswa::factory()->create(['user_id' => $user->id, 'kelas_id' => Kelas::factory()->create()->id]);

        $response = $this->actingAs($user)->postJson('/scan', ['token' => 'nonexistent-token']);

        $response->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_unauthenticated_scan_is_forbidden(): void
    {
        $this->postJson('/scan', ['token' => 'anything'])->assertUnauthorized();
    }

    public function test_teacher_can_create_session(): void
    {
        $guru = User::factory()->admin()->create();
        $kelas = Kelas::factory()->create(['wali_kelas_id' => $guru->id]);

        $response = $this->actingAs($guru)->post('/admin/sesi', [
            'kelas_id' => $kelas->id,
            'mata_pelajaran_id' => '',
            'ttl' => 15,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseCount('attendance_sessions', 1);
    }
}
