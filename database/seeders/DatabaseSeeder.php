<?php

namespace Database\Seeders;

use App\Models\AttendanceSession;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\OrangTua;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = 'password';

        // === Guru (Admin) ===
        $guru = User::factory()->admin()->create([
            'name' => 'Guru Matematika',
            'email' => 'guru@absensi.test',
            'password' => Hash::make($password),
        ]);

        $guru2 = User::factory()->admin()->create([
            'name' => 'Guru Fisika',
            'email' => 'guru2@absensi.test',
            'password' => Hash::make($password),
        ]);

        // === Kelas dan Mata Pelajaran ===
        $kelas = Kelas::factory()->create([
            'nama' => 'X IPA 1',
            'tahun_ajaran' => '2026/2027',
            'wali_kelas_id' => $guru->id,
        ]);

        MataPelajaran::factory()->create([
            'nama' => 'Matematika',
            'kelas_id' => $kelas->id,
            'guru_id' => $guru->id,
        ]);

        MataPelajaran::factory()->create([
            'nama' => 'Fisika',
            'kelas_id' => $kelas->id,
            'guru_id' => $guru2->id,
        ]);

        // === Siswa dan Orang Tua ===
        $siswaData = [
            ['Budi Santoso', 'budi@absensi.test', '081234567801', 'Bapak Ahmad Santoso', 'ortu.budi@absensi.test'],
            ['Siti Rahayu', 'siti@absensi.test', '081234567802', 'Ibu Dewi Rahayu', 'ortu.siti@absensi.test'],
            ['Andi Wijaya', 'andi@absensi.test', '081234567803', 'Bapak Joko Wijaya', 'ortu.andi@absensi.test'],
        ];

        foreach ($siswaData as [$namaSiswa, $email, $noHpOrtu, $namaOrtu, $emailOrtu]) {
            $userSiswa = User::factory()->siswa()->create([
                'name' => $namaSiswa,
                'email' => $email,
                'password' => Hash::make($password),
            ]);

            $siswa = Siswa::factory()->create([
                'user_id' => $userSiswa->id,
                'kelas_id' => $kelas->id,
                'nama' => $namaSiswa,
                'no_hp_orang_tua' => $noHpOrtu,
            ]);

            $userOrtu = User::factory()->orangTua()->create([
                'name' => $namaOrtu,
                'email' => $emailOrtu,
                'password' => Hash::make($password),
            ]);

            OrangTua::factory()->create([
                'user_id' => $userOrtu->id,
                'nama' => $namaOrtu,
                'no_hp' => $noHpOrtu,
                'siswa_id' => $siswa->id,
            ]);
        }

        // === Sesi absensi contoh (aktif) ===
        AttendanceSession::factory()->create([
            'kelas_id' => $kelas->id,
            'mata_pelajaran_id' => MataPelajaran::first()->id,
            'teacher_id' => $guru->id,
            'expires_at' => now()->addMinutes(15),
            'is_active' => true,
        ]);
    }
}
