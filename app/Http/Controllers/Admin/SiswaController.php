<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Kelas;
use App\Models\OrangTua;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(): View
    {
        $siswaList = Siswa::with('kelas')->withCount('attendanceRecords')->latest()->get();

        return view('admin.siswa.index', compact('siswaList'));
    }

    public function create(): View
    {
        $kelasList = Kelas::all();

        return view('admin.siswa.create', compact('kelasList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'string', 'unique:siswa,nis'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'no_hp_orang_tua' => ['nullable', 'string', 'max:20'],
            'nama_orang_tua' => ['nullable', 'string', 'max:255'],
            'email_orang_tua' => ['nullable', 'email', 'unique:users,email'],
        ]);

        DB::transaction(function () use ($data) {
            // Siswa user account
            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => User::ROLE_SISWA,
            ]);

            $siswa = Siswa::create([
                'user_id' => $user->id,
                'kelas_id' => $data['kelas_id'],
                'nis' => $data['nis'],
                'nama' => $data['nama'],
                'no_hp_orang_tua' => $data['no_hp_orang_tua'] ?? null,
            ]);

            // Optionally create a parent account
            if (! empty($data['nama_orang_tua']) || ! empty($data['email_orang_tua'])) {
                $parentUser = User::create([
                    'name' => $data['nama_orang_tua'] ?? 'Orang Tua '.$data['nama'],
                    'email' => $data['email_orang_tua'] ?? ('ortu.'.Str::slug($data['nama']).'.'.Str::random(4).'@absensi.test'),
                    'password' => $data['email_orang_tua'] ? $data['password'] : Str::random(16),
                    'role' => User::ROLE_ORANG_TUA,
                ]);

                OrangTua::create([
                    'user_id' => $parentUser->id,
                    'nama' => $parentUser->name,
                    'no_hp' => $data['no_hp_orang_tua'] ?? '',
                    'siswa_id' => $siswa->id,
                ]);
            }
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa): View
    {
        $records = AttendanceRecord::with('session.kelas', 'session.mataPelajaran')
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->get();

        return view('admin.siswa.show', compact('siswa', 'records'));
    }

    public function edit(Siswa $siswa): View
    {
        $kelasList = Kelas::all();

        return view('admin.siswa.edit', compact('siswa', 'kelasList'));
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'string', 'unique:siswa,nis,'.$siswa->id],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'no_hp_orang_tua' => ['nullable', 'string', 'max:20'],
        ]);

        $siswa->update($data);
        $siswa->user->update(['name' => $data['nama']]);

        return redirect()->route('admin.siswa.show', $siswa)->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->user->delete();  // cascade also removes siswa + related parent records
        $siswa->delete();

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }
}
