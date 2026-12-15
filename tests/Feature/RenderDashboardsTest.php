<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RenderDashboardsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_admin_dashboard_renders(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Guru', false);
    }

    public function test_siswa_dashboard_renders(): void
    {
        $siswa = User::where('role', 'siswa')->firstOrFail();

        $response = $this->actingAs($siswa)->get(route('siswa.dashboard'));

        $response->assertOk();
        $response->assertSee('Scan QR Absensi', false);
    }

    public function test_ortu_dashboard_renders(): void
    {
        $ortu = User::where('role', 'orang_tua')->firstOrFail();

        $response = $this->actingAs($ortu)->get(route('ortu.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Orang Tua', false);
    }
}