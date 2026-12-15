<?php

namespace App\Services;

use App\Models\AttendanceRecord;

class WhatsAppService
{
    /**
     * Normalize a phone number into the international format expected by wa.me.
     * Strips non-digits; a leading 0 is replaced with 62 (Indonesia), otherwise
     * the 62 country code is prepended when missing.
     */
    public function phoneForWa(?string $phone): string
    {
        $phone = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        } elseif (! str_starts_with($phone, '62')) {
            $phone = '62'.$phone;
        }

        return $phone;
    }

    /**
     * Build a wa.me click-to-chat link with a pre-filled encoded message.
     */
    public function buildLink(string $phone, string $message): string
    {
        return 'https://wa.me/'.$this->phoneForWa($phone).'?text='.rawurlencode($message);
    }

    /**
     * Build the WhatsApp notification link for a given attendance record.
     * The record must be loaded with its session, kelas and mataPelajaran relations.
     */
    public function buildAttendanceLink(AttendanceRecord $record): string
    {
        $phone = $record->siswa?->no_hp_orang_tua ?? '';
        $message = $this->attendanceMessage($record);

        return $this->buildLink($phone, $message);
    }

    /**
     * Human-readable message describing an attendance record.
     */
    public function attendanceMessage(AttendanceRecord $record): string
    {
        $siswa = $record->siswa->nama ?? 'Siswa';
        $kelas = $record->session?->kelas?->nama ?? 'Kelas';
        $mapel = $record->session?->mataPelajaran?->nama;
        $waktu = $record->scanned_at?->translatedFormat('d M Y, H:i');

        $statusLabel = match ($record->status) {
            'hadir' => 'HADIR',
            'izin' => 'IZIN',
            'sakit' => 'SAKIT',
            'alpa' => 'ALPA',
            default => strtoupper($record->status),
        };

        $pesan = "Yth. Orang tua/wali ananda {$siswa}.\n\n";
        $pesan .= "Berikut informasi absensi ananda:\n";
        $pesan .= "- Nama: {$siswa}\n";
        $pesan .= "- Kelas: {$kelas}".($mapel ? " ({$mapel})" : '')."\n";
        $pesan .= "- Status: {$statusLabel}\n";
        $pesan .= "- Waktu: {$waktu}\n\n";
        $pesan .= 'Terima kasih. - Sistem Absensi Online';

        return $pesan;
    }
}
