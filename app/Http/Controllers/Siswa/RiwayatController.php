<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Siswa;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(): View
    {
        $siswa = Siswa::where('user_id', auth()->id())->firstOrFail();

        $records = AttendanceRecord::with('session.kelas', 'session.mataPelajaran', 'session.teacher')
            ->where('siswa_id', $siswa->id)
            ->latest('scanned_at')
            ->paginate(20);

        return view('siswa.riwayat', compact('records'));
    }
}
