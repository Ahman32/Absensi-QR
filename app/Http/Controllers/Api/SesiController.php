<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceSession;
use Illuminate\Http\JsonResponse;

class SesiController extends Controller
{
    /**
     * Return the live status of an attendance session (remaining time + scanned students).
     * Used by the admin live QR page to refresh the countdown and list.
     */
    public function status(AttendanceSession $session): JsonResponse
    {
        $session->load('attendanceRecords.siswa');

        return response()->json([
            'success' => true,
            'session_id' => $session->id,
            'is_active' => (bool) $session->is_active,
            'is_expired' => $session->isExpired(),
            'expires_at' => $session->expires_at->toIso8601String(),
            'remaining_seconds' => max(0, $session->expires_at->getTimestamp() - now()->getTimestamp()),
            'attended_count' => $session->attendanceRecords->count(),
            'attended' => $session->attendanceRecords->map(fn ($record) => [
                'id' => $record->id,
                'nama' => $record->siswa?->nama,
                'nis' => $record->siswa?->nis,
                'scanned_at' => $record->scanned_at?->format('d-m-Y H:i:s'),
            ]),
        ]);
    }
}
