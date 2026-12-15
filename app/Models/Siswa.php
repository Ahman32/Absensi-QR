<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'kelas_id', 'nis', 'nama', 'no_hp_orang_tua'])]
class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    /**
     * Normalize a phone number for WhatsApp (wa.me).
     * Strips non-digits; a leading 0 is replaced with 62 (Indonesia country code).
     */
    public function getParentPhoneNormalized(): string
    {
        $phone = preg_replace('/\D+/', '', (string) $this->no_hp_orang_tua);

        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        } elseif (! str_starts_with($phone, '62')) {
            $phone = '62'.$phone;
        }

        return $phone;
    }
}
