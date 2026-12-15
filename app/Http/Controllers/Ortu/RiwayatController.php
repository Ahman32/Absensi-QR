<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\OrangTua;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(): View
    {
        $ortu = OrangTua::with('siswa')->where('user_id', auth()->id())->firstOrFail();

        $records = AttendanceRecord::with('session.kelas', 'session.mataPelajaran')
            ->where('siswa_id', $ortu->siswa_id)
            ->latest('scanned_at')
            ->paginate(20);

        return view('ortu.riwayat', compact('ortu', 'records'));
    }
}
