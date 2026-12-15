<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\OrangTua;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewRenderTest extends TestCase
{
    use RefreshDatabase;

    private function seedAll(): array
    {
        $guru = User::factory()->admin()->create();
        $kelas = Kelas::factory()->create(['wali_kelas_id' => $guru->id]);
        $mapel = MataPelajaran::factory()->create(['kelas_id' => $kelas->id, 'guru_id' => $guru->id]);

        $siswaUser = User::factory()->siswa()->create();
        $siswa = Siswa::factory()->create(['user_id' => $siswaUser->id, 'kelas_id' => $kelas->id, 'no_hp_orang_tua' => '081234567890']);

        $ortuUser = User::factory()->orangTua()->create();
        OrangTua::factory()->create(['user_id' => $ortuUser->id, 'siswa_id' => $siswa->id]);

        $session = AttendanceSession::factory()->create([
            'kelas_id' => $kelas->id,
            'mata_pelajaran_id' => $mapel->id,
            'teacher_id' => $guru->id,
            'expires_at' => now()->addMinutes(15),
        ]);

        $record = AttendanceRecord::factory()->create([
            'session_id' => $session->id,
            'siswa_id' => $siswa->id,
            'wa_link' => 'https://wa.me/628123456789',
        ]);

        return compact('guru', 'kelas', 'mapel', 'siswaUser', 'siswa', 'ortuUser', 'session', 'record');
    }

    public function test_admin_dashboard_renders(): void
    {
        ['guru' => $guru] = $this->seedAll();
        $this->actingAs($guru)->get('/admin/dashboard')->assertOk();
    }

    public function test_admin_kelas_index_renders(): void
    {
        ['guru' => $guru] = $this->seedAll();
        $this->actingAs($guru)->get('/admin/kelas')->assertOk();
    }

    public function test_admin_siswa_index_renders(): void
    {
        ['guru' => $guru] = $this->seedAll();
        $this->actingAs($guru)->get('/admin/siswa')->assertOk();
    }

    public function test_admin_sesi_show_renders_qr(): void
    {
        ['guru' => $guru, 'session' => $session] = $this->seedAll();
        $this->actingAs($guru)->get('/admin/sesi/'.$session->id)->assertOk();
    }

    public function test_admin_sesi_status_returns_json(): void
    {
        ['guru' => $guru, 'session' => $session] = $this->seedAll();
        $this->actingAs($guru)->getJson('/admin/sesi/'.$session->id.'/status')->assertOk()->assertJsonPath('attended_count', 1);
    }

    public function test_admin_laporan_index_renders(): void
    {
        ['guru' => $guru] = $this->seedAll();
        $this->actingAs($guru)->get('/admin/laporan')->assertOk();
    }

    public function test_admin_laporan_session_renders(): void
    {
        ['guru' => $guru, 'session' => $session] = $this->seedAll();
        $this->actingAs($guru)->get('/admin/laporan/sesi/'.$session->id)->assertOk();
    }

    public function test_siswa_dashboard_renders(): void
    {
        ['siswaUser' => $siswaUser] = $this->seedAll();
        $this->actingAs($siswaUser)->get('/siswa/dashboard')->assertOk();
    }

    public function test_siswa_scan_page_renders(): void
    {
        ['siswaUser' => $siswaUser] = $this->seedAll();
        $this->actingAs($siswaUser)->get('/siswa/scan')->assertOk();
    }

    public function test_siswa_riwayat_renders(): void
    {
        ['siswaUser' => $siswaUser] = $this->seedAll();
        $this->actingAs($siswaUser)->get('/siswa/riwayat')->assertOk();
    }

    public function test_siswa_jadwal_renders(): void
    {
        ['siswaUser' => $siswaUser] = $this->seedAll();
        $this->actingAs($siswaUser)->get('/siswa/jadwal')->assertOk();
    }

    public function test_ortu_dashboard_renders(): void
    {
        ['ortuUser' => $ortuUser] = $this->seedAll();
        $this->actingAs($ortuUser)->get('/ortu/dashboard')->assertOk();
    }

    public function test_ortu_riwayat_renders(): void
    {
        ['ortuUser' => $ortuUser] = $this->seedAll();
        $this->actingAs($ortuUser)->get('/ortu/riwayat')->assertOk();
    }
}
