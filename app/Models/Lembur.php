<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Lembur extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lemburs';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'pegawai_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'keterangan',
        'status',
        'catatan_approval',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_mulai' => 'datetime', // or 'string' if we want just H:i, but datetime is better for Carbon
        'jam_selesai' => 'datetime',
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

    public function calculateDurationMinutes(): int
    {
        if (!$this->jam_mulai || !$this->jam_selesai) {
            return 0;
        }

        $startTime = $this->jam_mulai->format('H:i:s');
        $endTime = $this->jam_selesai->format('H:i:s');

        $start = \Carbon\Carbon::parse("2000-01-01 {$startTime}");
        $end = \Carbon\Carbon::parse("2000-01-01 {$endTime}");

        if ($end->lt($start)) {
            $end->addDay();
        }

        return max(0, (int) round(($end->timestamp - $start->timestamp) / 60));
    }

    public function durationHoursFloat(): float
    {
        return round($this->calculateDurationMinutes() / 60, 2);
    }

    public function formatDurationLabel(): string
    {
        $minutes = $this->calculateDurationMinutes();
        if ($minutes <= 0) {
            return '-';
        }

        $hours = intdiv($minutes, 60);
        $remaining = $minutes % 60;

        if ($hours > 0 && $remaining > 0) {
            return "{$hours} Jam {$remaining} Menit";
        }

        if ($hours > 0) {
            return "{$hours} Jam";
        }

        return "{$remaining} Menit";
    }
}
