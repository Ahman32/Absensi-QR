<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceReportController extends Controller
{
    public function index(Request $request): View
    {
        $kelasList = Kelas::all();
        $mapelList = MataPelajaran::all();
        $siswaList = Siswa::all();

        $query = AttendanceRecord::with(['siswa', 'session.kelas', 'session.mataPelajaran'])
            ->when($request->filled('kelas_id'), fn ($q) => $q->whereHas('session', fn ($s) => $s->where('kelas_id', $request->kelas_id)))
            ->when($request->filled('mata_pelajaran_id'), fn ($q) => $q->whereHas('session', fn ($s) => $s->where('mata_pelajaran_id', $request->mata_pelajaran_id)))
            ->when($request->filled('siswa_id'), fn ($q) => $q->where('siswa_id', $request->siswa_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('scanned_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('scanned_at', '<=', $request->date_to))
            ->latest('scanned_at');

        $records = $query->paginate(30)->withQueryString();

        return view('admin.laporan.index', compact('records', 'kelasList', 'mapelList', 'siswaList'));
    }

    public function exportPdf(Request $request)
    {
        $session = AttendanceSession::with(['kelas', 'mataPelajaran', 'attendanceRecords.siswa'])
            ->findOrFail($request->session_id);

        $pdf = Pdf::loadView('admin.laporan.pdf', ['session' => $session]);

        return $pdf->download('laporan-absensi-sesi-'.$session->id.'.pdf');
    }

    public function exportCsv(Request $request)
    {
        $session = AttendanceSession::with(['kelas', 'mataPelajaran', 'attendanceRecords.siswa'])
            ->findOrFail($request->session_id);

        $filename = 'laporan-absensi-sesi-'.$session->id.'.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($session) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['NIS', 'Nama Siswa', 'Status', 'Waktu Absen', 'WhatsApp Link']);

            foreach ($session->attendanceRecords as $record) {
                fputcsv($handle, [
                    $record->siswa?->nis,
                    $record->siswa?->nama,
                    $record->status,
                    $record->scanned_at?->format('d-m-Y H:i:s'),
                    $record->wa_link,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function sessionReport(AttendanceSession $session): View
    {
        $session->load('kelas', 'mataPelajaran', 'teacher', 'attendanceRecords.siswa');

        return view('admin.laporan.session', compact('session'));
    }
}
