<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Presensi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'presensis';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'pegawai_id',
        'shift_kerja_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'foto_masuk',
        'foto_pulang',
        'lokasi_masuk',
        'lokasi_pulang',
        'status',
        'terlambat',
        'pulang_cepat',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_masuk' => 'datetime',
        'jam_pulang' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function shiftKerja()
    {
        return $this->belongsTo(ShiftKerja::class);
    }

    /**
     * Hitung menit keterlambatan berdasarkan jam masuk terhadap jam masuk shift.
     * Jika jam_masuk > jam_masuk shift -> terlambat (menit > 0), jika <= -> tepat waktu (0).
     */
    public static function calculateTerlambatMinutes($tanggal, $jamMasuk, ?ShiftKerja $shift): int
    {
        if (empty($jamMasuk) || !$shift || empty($shift->jam_masuk)) {
            return 0;
        }

        $timezone = 'Asia/Jakarta';
        $dateStr = $tanggal instanceof \Carbon\CarbonInterface
            ? $tanggal->format('Y-m-d')
            : \Carbon\Carbon::parse($tanggal)->format('Y-m-d');

        $timeMasuk = $jamMasuk instanceof \Carbon\CarbonInterface
            ? $jamMasuk->format('H:i:s')
            : \Carbon\Carbon::parse($jamMasuk)->format('H:i:s');

        $timeShift = $shift->jam_masuk instanceof \Carbon\CarbonInterface
            ? $shift->jam_masuk->format('H:i:s')
            : \Carbon\Carbon::parse($shift->jam_masuk)->format('H:i:s');

        $masukAt = \Carbon\Carbon::parse("{$dateStr} {$timeMasuk}", $timezone);
        $shiftAt = \Carbon\Carbon::parse("{$dateStr} {$timeShift}", $timezone);

        if ($masukAt->gt($shiftAt)) {
            return max(1, (int) ceil(($masukAt->timestamp - $shiftAt->timestamp) / 60));
        }

        return 0;
    }

    /**
     * Resolve menit keterlambatan aktual berdasarkan shift pegawai / presensi.
     */
    public function resolveTerlambatMinutes(): int
    {
        $shift = $this->shiftKerja ?? $this->pegawai?->shiftKerja;
        if ($this->jam_masuk && $shift && $shift->jam_masuk) {
            return self::calculateTerlambatMinutes($this->tanggal, $this->jam_masuk, $shift);
        }

        return max(0, (int) ($this->terlambat ?? 0));
    }

    /**
     * Format durasi keterlambatan ke format jam & menit (contoh: "1 jam 30 menit").
     */
    public function formatTerlambatLabel(): string
    {
        $minutes = $this->resolveTerlambatMinutes();

        if ($minutes <= 0) {
            return 'Tepat Waktu';
        }

        $hours = intdiv($minutes, 60);
        $remainingMinutes = $minutes % 60;

        if ($hours > 0 && $remainingMinutes > 0) {
            return "{$hours} jam {$remainingMinutes} menit";
        }

        if ($hours > 0) {
            return "{$hours} jam";
        }

        return "{$remainingMinutes} menit";
    }
}
