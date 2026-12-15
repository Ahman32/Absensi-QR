<?php

namespace Tests\Unit;

use App\Models\AttendanceSession;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceSessionFactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_factory_sets_qr_token(): void
    {
        $guru = User::factory()->admin()->create();
        $kelas = Kelas::factory()->create(['wali_kelas_id' => $guru->id]);

        $session = AttendanceSession::factory()->create([
            'kelas_id' => $kelas->id,
            'teacher_id' => $guru->id,
            'expires_at' => now()->addMinutes(15),
        ]);

        $this->assertNotNull($session->qr_token);
        $this->assertSame(32, strlen($session->qr_token));

        // Re-fetch to confirm it's persisted in the DB
        $this->assertNotNull(AttendanceSession::find($session->id)->qr_token);
    }
}
