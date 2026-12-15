<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Siswa;
use App\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ScanController extends Controller
{
    public function __construct(
        protected WhatsAppService $whatsapp,
    ) {
    }

    /**
     * Display the camera scanner page.
     */
    public function show(): View
    {
        return view('siswa.scan');
    }

    /**
     * Display the redirect-target scanner page for a given token.
     * This is the page embedded in the QR code content.
     */
    public function showToken(string $token): View
    {
        return view('siswa.scan', ['token' => $token]);
    }

    /**
     * Record an attendance scan. Expects a JSON request (from the scanner page).
     */
    public function record(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
        ]);

        $siswa = Siswa::where('user_id', $request->user()->id)->first();

        if (! $siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda tidak terhubung dengan data siswa.',
            ], 422);
        }

        // Find active session by token
        $session = AttendanceSession::with(['kelas', 'mataPelajaran'])
            ->where('qr_token', $validated['token'])
            ->first();

        if (! $session || ! $session->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'QR code tidak valid atau sesi telah ditutup.',
            ], 422);
        }

        if ($session->isExpired()) {
            return response()->json([
                'success' => false,
                'code' => 'expired',
                'message' => 'Waktu sesi absensi telah berakhir.',
            ], 422);
        }

        // Ensure the student belongs to the session's class
        if ($session->kelas_id !== $siswa->kelas_id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda bukan anggota kelas pada sesi ini.',
            ], 422);
        }

        // Prevent double scan
        if ($session->hasScanned($siswa)) {
            return response()->json([
                'success' => false,
                'code' => 'already_scanned',
                'message' => 'Anda sudah melakukan absensi pada sesi ini.',
            ], 409);
        }

        $record = DB::transaction(function () use ($session, $siswa, $request) {
            $record = AttendanceRecord::create([
                'session_id' => $session->id,
                'siswa_id' => $siswa->id,
                'status' => 'hadir',
                'scanned_at' => now(),
                'wa_link' => null,
            ]);

            $record->setRelation('siswa', $siswa);
            $record->setRelation('session', $session);

            $record->wa_link = $this->whatsapp->buildAttendanceLink($record);
            $record->save();

            return $record;
        });

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil dicatat. Selamat belajar!',
            'record' => [
                'status' => $record->status,
                'scanned_at' => $record->scanned_at?->format('d-m-Y H:i:s'),
                'kelas' => $session->kelas->nama,
                'mapel' => $session->mataPelajaran?->nama,
            ],
            'wa_link' => $record->wa_link,
        ]);
    }
}
