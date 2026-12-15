<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(): View
    {
        $siswa = Siswa::with('kelas')->where('user_id', auth()->id())->firstOrFail();

        $mapelList = MataPelajaran::with('guru')
            ->where('kelas_id', $siswa->kelas_id)
            ->get();

        return view('siswa.jadwal', compact('siswa', 'mapelList'));
    }
}
