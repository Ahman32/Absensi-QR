<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\OrangTua;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $ortu = OrangTua::with('siswa.kelas')->where('user_id', auth()->id())->firstOrFail();
        $siswa = $ortu->siswa;

        $stats = [
            'total_hadir' => AttendanceRecord::where('siswa_id', $siswa->id)->where('status', 'hadir')->count(),
            'bulan_ini' => AttendanceRecord::where('siswa_id', $siswa->id)
                ->whereMonth('scanned_at', now()->month)
                ->whereYear('scanned_at', now()->year)
                ->count(),
        ];

        $recent = AttendanceRecord::with('session.kelas', 'session.mataPelajaran')
            ->where('siswa_id', $siswa->id)
            ->latest('scanned_at')
            ->limit(10)
            ->get();

        return view('ortu.dashboard', compact('ortu', 'siswa', 'stats', 'recent'));
    }
}
