<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdditionalRoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'role_name' => 'HRD / HR Manager',
                'role_description' => 'Mengelola kepegawaian, mutasi, rekrutmen, hari libur, serta approval izin, cuti, lembur, dan perjalanan dinas.',
                'permissions' => [
                    'dashboard',
                    'master_office',
                    'kantor',
                    'divisi',
                    'jabatan',
                    'organisasi',
                    'status_pegawai',
                    'pegawai',
                    'mutasi',
                    'shift_kerja',
                    'hari_libur',
                    'jenis_cuti',
                    'presensi',
                    'rekap_absensi',
                    'pengajuan_izin',
                    'lembur',
                    'cuti',
                    'perjalanan_dinas',
                    'recruitment_admin',
                    'lowongan',
                ],
            ],
            [
                'role_name' => 'HR Staff',
                'role_description' => 'Operasional administrasi pegawai, shift kerja, presensi harian, rekap absensi, dan verifikasi izin/cuti.',
                'permissions' => [
                    'dashboard',
                    'master_office',
                    'status_pegawai',
                    'pegawai',
                    'shift_kerja',
                    'hari_libur',
                    'jenis_cuti',
                    'presensi',
                    'rekap_absensi',
                    'pengajuan_izin',
                    'lembur',
                    'cuti',
                    'perjalanan_dinas',
                ],
            ],
            [
                'role_name' => 'Finance / Payroll',
                'role_description' => 'Mengelola penggajian (payroll), lembur, perjalanan dinas, dan rekap absensi untuk perhitungan gaji.',
                'permissions' => [
                    'dashboard',
                    'master_office',
                    'pegawai',
                    'presensi',
                    'rekap_absensi',
                    'lembur',
                    'perjalanan_dinas',
                    'payroll',
                ],
            ],
            [
                'role_name' => 'Manager / Kepala Divisi',
                'role_description' => 'Memantau struktur organisasi, presensi, dan approval izin, cuti, lembur, serta perjalanan dinas tim.',
                'permissions' => [
                    'dashboard',
                    'master_office',
                    'organisasi',
                    'pegawai',
                    'presensi',
                    'rekap_absensi',
                    'pengajuan_izin',
                    'lembur',
                    'cuti',
                    'perjalanan_dinas',
                ],
            ],
            [
                'role_name' => 'Direksi / Pimpinan',
                'role_description' => 'Monitoring eksekutif terhadap organisasi, kepegawaian, rekap absensi, dan penggajian.',
                'permissions' => [
                    'dashboard',
                    'master_office',
                    'kantor',
                    'divisi',
                    'jabatan',
                    'organisasi',
                    'pegawai',
                    'mutasi',
                    'rekap_absensi',
                    'payroll',
                ],
            ],
            [
                'role_name' => 'General Affairs (GA)',
                'role_description' => 'Mengelola aset & inventaris perusahaan, master kantor, dan dukungan perjalanan dinas.',
                'permissions' => [
                    'dashboard',
                    'master_office',
                    'assets',
                    'kantor',
                    'perjalanan_dinas',
                ],
            ],
        ];

        foreach ($roles as $r) {
            Role::firstOrCreate(
                ['role_name' => $r['role_name']],
                [
                    'id' => (string) Str::uuid(),
                    'role_description' => $r['role_description'],
                    'role_status' => true,
                    'permissions' => $r['permissions'],
                ]
            );
        }
    }
}
