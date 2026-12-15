<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceSession;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceSessionController extends Controller
{
    public function __construct(
        protected QrCodeService $qr,
    ) {
    }

    public function index(): View
    {
        $sessions = AttendanceSession::with(['kelas', 'mataPelajaran', 'teacher'])
            ->withCount('attendanceRecords')
            ->latest()
            ->get();

        return view('admin.sesi.index', compact('sessions'));
    }

    public function create(): View
    {
        $kelasList = Kelas::with('mataPelajaran')->get();

        return view('admin.sesi.create', compact('kelasList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mata_pelajaran_id' => ['nullable', 'exists:mata_pelajaran,id'],
            'ttl' => ['required', 'integer', 'in:5,10,15,30,60'],
        ]);

        $session = AttendanceSession::create([
            'kelas_id' => $data['kelas_id'],
            'mata_pelajaran_id' => $data['mata_pelajaran_id'],
            'teacher_id' => $request->user()->id,
            'qr_token' => $this->qr->token(),
            'expires_at' => now()->addMinutes((int) $data['ttl']),
            'is_active' => true,
        ]);

        return redirect()->route('admin.sesi.show', $session)->with('success', 'Sesi absensi berhasil dibuat. Tampilkan QR code kepada siswa.');
    }

    public function show(AttendanceSession $session): View
    {
        $session->load('kelas', 'mataPelajaran', 'teacher', 'attendanceRecords.siswa');

        $content = route('scan.show', $session->qr_token);
        $svg = $this->qr->generateSvg($content);

        return view('admin.sesi.show', compact('session', 'svg'));
    }

    public function close(AttendanceSession $session): RedirectResponse
    {
        $session->update(['is_active' => false]);

        return redirect()->route('admin.sesi.index')->with('success', 'Sesi absensi ditutup.');
    }

    public function destroy(AttendanceSession $session): RedirectResponse
    {
        $session->delete();

        return redirect()->route('admin.sesi.index')->with('success', 'Sesi absensi dihapus.');
    }
}
