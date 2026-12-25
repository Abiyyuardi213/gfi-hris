<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Jabatan extends Model
{
    protected $table = 'jabatan';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'divisi_id',
        'parent_id',
        'level_urutan',
        'kode_jabatan',
        'nama_jabatan',
        'tipe_gaji',
        'gaji_per_hari',
        'gaji_per_bulan',
        'deskripsi',
        'status',
    ];

    protected static function booted()
    {
        static::creating(function ($jabatan) {

            if (!$jabatan->id) {
                $jabatan->id = (string) Str::uuid();
            }

            if (!$jabatan->kode_jabatan) {
                $jabatan->kode_jabatan = self::generateKodeJabatan($jabatan->nama_jabatan);
            }
        });
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function pegawais()
    {
        return $this->hasMany(Pegawai::class, 'jabatan_id');
    }

    public function parent()
    {
        return $this->belongsTo(Jabatan::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Jabatan::class, 'parent_id');
    }

    /**
     * Resolve structural tier (1 = highest leadership, 6 = lowest/intern).
     */
    public function resolveLevel(): int
    {
        if (!empty($this->level_urutan)) {
            return (int) $this->level_urutan;
        }

        $name = strtolower($this->nama_jabatan ?? '');

        if (preg_match('/\b(direktur|director|ceo|cto|cfo|coo|komisaris|president|owner|founder|ketua)\b/', $name)) {
            return 1;
        }
        if (preg_match('/\b(vp|vice president|general manager|gm|head|kepala|manager|manajer)\b/', $name)) {
            return 2;
        }
        if (preg_match('/\b(supervisor|spv|lead|koordinator|coordinator|chief|asisten|assistant)\b/', $name)) {
            return 3;
        }
        if (preg_match('/\b(senior|specialist|analyst|engineer|developer|architect|consultant)\b/', $name)) {
            return 4;
        }
        if (preg_match('/\b(junior|intern|magang|trainee|pkl)\b/', $name)) {
            return 6;
        }

        return 5;
    }

    public function levelLabel(): string
    {
        return match ($this->resolveLevel()) {
            1 => 'Level 1 — Pimpinan / Direksi',
            2 => 'Level 2 — Manager / Kepala',
            3 => 'Level 3 — Lead / Supervisor',
            4 => 'Level 4 — Specialist / Senior',
            5 => 'Level 5 — Staff / Pelaksana',
            default => 'Level 6 — Junior / Magang',
        };
    }

    protected static function generateKodeJabatan(string $namaJabatan, ?string $ignoreId = null): string
    {
        $kodeNama = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $namaJabatan), 0, 3));

        if (strlen($kodeNama) < 3) {
            $kodeNama = str_pad($kodeNama, 3, 'X');
        }

        $maxNumber = self::where('kode_jabatan', 'LIKE', 'JBT%')
            ->pluck('kode_jabatan')
            ->map(function ($kode) {
                return preg_match('/^JBT(\d+)/', $kode, $matches) ? (int) $matches[1] : 0;
            })
            ->max() ?? 0;

        $nextNumber = $maxNumber + 1;

        do {
            $newNumber = str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $candidate = "JBT{$newNumber}{$kodeNama}";

            $exists = self::where('kode_jabatan', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists();

            $nextNumber++;
        } while ($exists);

        return $candidate;
    }

    public function isBulanan(): bool
    {
        return $this->tipe_gaji === 'bulanan';
    }

    public function effectiveGajiPerHari(): float
    {
        if ($this->isBulanan()) {
            return round((float) ($this->gaji_per_bulan ?? 0) / 22, 2);
        }

        return (float) ($this->gaji_per_hari ?? 0);
    }

    public static function createJabatan(array $data)
    {
        $tipeGaji = ($data['tipe_gaji'] ?? 'harian') === 'bulanan' ? 'bulanan' : 'harian';

        return self::create([
            'divisi_id'      => $data['divisi_id'],
            'nama_jabatan'   => $data['nama_jabatan'],
            'tipe_gaji'      => $tipeGaji,
            'gaji_per_hari'  => $tipeGaji === 'harian' ? ($data['gaji_per_hari'] ?? 0) : 0,
            'gaji_per_bulan' => $tipeGaji === 'bulanan' ? ($data['gaji_per_bulan'] ?? 0) : 0,
            'deskripsi'      => $data['deskripsi'] ?? null,
            'status'         => $data['status'] ?? true,
        ]);
    }

    public function updateJabatan(array $data)
    {
        $tipeGaji = ($data['tipe_gaji'] ?? $this->tipe_gaji ?? 'harian') === 'bulanan' ? 'bulanan' : 'harian';

        $payload = [
            'divisi_id'      => $data['divisi_id'],
            'nama_jabatan'   => $data['nama_jabatan'],
            'tipe_gaji'      => $tipeGaji,
            'gaji_per_hari'  => $tipeGaji === 'harian' ? ($data['gaji_per_hari'] ?? 0) : 0,
            'gaji_per_bulan' => $tipeGaji === 'bulanan' ? ($data['gaji_per_bulan'] ?? 0) : 0,
            'deskripsi'      => $data['deskripsi'] ?? $this->deskripsi,
            'status'         => $data['status'] ?? $this->status,
        ];

        if (!empty($data['regenerate_kode'])) {
            $payload['kode_jabatan'] = self::generateKodeJabatan($data['nama_jabatan'], $this->id);
        }

        $this->update($payload);
    }



    public function toggleStatus()
    {
        $this->status = !$this->status;
        $this->save();
    }
}
