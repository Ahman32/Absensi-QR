<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MataPelajaranController extends Controller
{
    public function index(): View
    {
        $mapelList = MataPelajaran::with(['kelas', 'guru'])->latest()->get();

        return view('admin.mapel.index', compact('mapelList'));
    }

    public function create(): View
    {
        $kelasList = Kelas::all();
        $guruList = User::where('role', User::ROLE_ADMIN)->get();

        return view('admin.mapel.create', compact('kelasList', 'guruList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'guru_id' => ['nullable', 'exists:users,id'],
        ]);

        MataPelajaran::create($data);

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mapel): View
    {
        $kelasList = Kelas::all();
        $guruList = User::where('role', User::ROLE_ADMIN)->get();

        return view('admin.mapel.edit', compact('mapel', 'kelasList', 'guruList'));
    }

    public function update(Request $request, MataPelajaran $mapel): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'guru_id' => ['nullable', 'exists:users,id'],
        ]);

        $mapel->update($data);

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mapel): RedirectResponse
    {
        $mapel->delete();

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
