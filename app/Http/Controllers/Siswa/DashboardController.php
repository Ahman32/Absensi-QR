<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Siswa;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $siswa = Siswa::with('kelas')->where('user_id', auth()->id())->firstOrFail();

        $stats = [
            'total_hadir' => AttendanceRecord::where('siswa_id', $siswa->id)->where('status', 'hadir')->count(),
            'bulan_ini' => AttendanceRecord::where('siswa_id', $siswa->id)
                ->whereMonth('scanned_at', now()->month)
                ->whereYear('scanned_at', now()->year)
                ->count(),
            'terakhir' => AttendanceRecord::with('session.kelas', 'session.mataPelajaran')
                ->where('siswa_id', $siswa->id)
                ->latest('scanned_at')
                ->first(),
        ];

        $recent = AttendanceRecord::with('session.kelas', 'session.mataPelajaran')
            ->where('siswa_id', $siswa->id)
            ->latest('scanned_at')
            ->limit(10)
            ->get();

        return view('siswa.dashboard', compact('siswa', 'stats', 'recent'));
    }
}
