<?php

namespace Database\Seeders;

use App\Models\JenisCuti;
use Illuminate\Database\Seeder;

class JenisCutiSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama_jenis' => 'Cuti Tahunan', 'kuota' => 12],
            ['nama_jenis' => 'Cuti Menikah', 'kuota' => 3],
            ['nama_jenis' => 'Cuti Menikahkan Anak', 'kuota' => 2],
            ['nama_jenis' => 'Cuti Mengkhitankan / Membaptiskan Anak', 'kuota' => 2],
            ['nama_jenis' => 'Cuti Istri Melahirkan / Keguguran', 'kuota' => 2],
            ['nama_jenis' => 'Cuti Keluarga Inti Meninggal Dunia', 'kuota' => 2],
            ['nama_jenis' => 'Cuti Anggota Keluarga Serumah Meninggal Dunia', 'kuota' => 1],
            ['nama_jenis' => 'Cuti Melahirkan / Bersalin', 'kuota' => 90],
            ['nama_jenis' => 'Cuti Keguguran', 'kuota' => 45],
            ['nama_jenis' => 'Cuti Haid', 'kuota' => 2],
            ['nama_jenis' => 'Cuti Besar', 'kuota' => 30],
            ['nama_jenis' => 'Cuti Ibadah Keagamaan', 'kuota' => 14],
            ['nama_jenis' => 'Cuti di Luar Tanggungan (Unpaid Leave)', 'kuota' => 0],
        ];

        foreach ($items as $item) {
            JenisCuti::firstOrCreate(
                ['nama_jenis' => $item['nama_jenis']],
                ['kuota' => $item['kuota']]
            );
        }
    }
}
