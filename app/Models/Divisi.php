<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Divisi extends Model
{
    protected $table = 'divisi';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'kode_divisi',
        'nama_divisi',
        'deskripsi',
        'status',
    ];

    protected static function booted()
    {
        static::creating(function ($divisi) {
            if (!$divisi->id) {
                $divisi->id = (string) Str::uuid();
            }

            if (!$divisi->kode_divisi) {
                $divisi->kode_divisi = self::generateKodeDivisi($divisi->nama_divisi);
            }
        });
    }

    // public function kantor()
    // {
    //     return $this->belongsTo(Kantor::class, 'kantor_id');
    // }

    protected static function generateKodeDivisi(string $namaDivisi, ?string $ignoreId = null): string
    {
        $kodeNama = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $namaDivisi), 0, 3));

        if (strlen($kodeNama) < 3) {
            $kodeNama = str_pad($kodeNama, 3, 'X');
        }

        $maxNumber = self::where('kode_divisi', 'LIKE', 'DIV%')
            ->pluck('kode_divisi')
            ->map(function ($kode) {
                return preg_match('/^DIV(\d+)/', $kode, $matches) ? (int) $matches[1] : 0;
            })
            ->max() ?? 0;

        $nextNumber = $maxNumber + 1;

        do {
            $newNumber = str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $candidate = "DIV{$newNumber}{$kodeNama}";

            $exists = self::where('kode_divisi', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists();

            $nextNumber++;
        } while ($exists);

        return $candidate;
    }

    public static function createDivisi(array $data)
    {
        return self::create([
            'nama_divisi' => $data['nama_divisi'],
            'deskripsi'   => $data['deskripsi'] ?? null,
            'status'      => $data['status'] ?? true,
        ]);
    }

    public function updateDivisi(array $data)
    {
        $payload = [
            'nama_divisi' => $data['nama_divisi'],
            'deskripsi'   => $data['deskripsi'] ?? $this->deskripsi,
            'status'      => $data['status'] ?? $this->status,
        ];

        if (!empty($data['regenerate_kode'])) {
            $payload['kode_divisi'] = self::generateKodeDivisi($data['nama_divisi'], $this->id);
        }

        $this->update($payload);
    }



    public function jabatans()
    {
        return $this->hasMany(Jabatan::class, 'divisi_id');
    }

    public function pegawais()
    {
        return $this->hasMany(Pegawai::class, 'divisi_id');
    }

    public function toggleStatus()
    {
        $this->status = !$this->status;
        $this->save();
    }
}
