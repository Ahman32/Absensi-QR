<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'kelas' => Kelas::count(),
            'siswa' => Siswa::count(),
            'sesi_hari_ini' => AttendanceSession::whereDate('created_at', today())->count(),
            'absensi_hari_ini' => AttendanceRecord::whereDate('scanned_at', today())->count(),
        ];

        $recentSessions = AttendanceSession::with(['kelas', 'mataPelajaran', 'teacher'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentSessions'));
    }
}
