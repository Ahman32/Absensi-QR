<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(): View
    {
        $kelasList = Kelas::with('waliKelas')->withCount('siswa')->latest()->get();

        return view('admin.kelas.index', compact('kelasList'));
    }

    public function create(): View
    {
        $guruList = User::where('role', User::ROLE_ADMIN)->get();

        return view('admin.kelas.create', compact('guruList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tahun_ajaran' => ['nullable', 'string', 'max:255'],
            'wali_kelas_id' => ['nullable', 'exists:users,id'],
        ]);

        Kelas::create($data);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas): View
    {
        $guruList = User::where('role', User::ROLE_ADMIN)->get();

        return view('admin.kelas.edit', compact('kelas', 'guruList'));
    }

    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tahun_ajaran' => ['nullable', 'string', 'max:255'],
            'wali_kelas_id' => ['nullable', 'exists:users,id'],
        ]);

        $kelas->update($data);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        $kelas->delete();

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
