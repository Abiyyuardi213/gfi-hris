<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Kota;
use App\Models\Kantor;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\StatusPegawai;
use App\Models\ShiftKerja;
use App\Models\JenisCuti;
use App\Models\HariLibur;
use App\Models\Pegawai;
use App\Models\Presensi;
use App\Models\PengajuanIzin;
use App\Models\Cuti;
use App\Models\Lembur;
use App\Models\KomponenGaji;
use App\Models\PayrollPeriod;
use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Models\PerjalananDinas;
use App\Models\BiayaDinas;
use App\Models\Asset;
use App\Models\Lowongan;
use App\Models\Kandidat;
use App\Models\Lamaran;
use App\Models\Wawancara;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('=== MEMULAI SEEDING DATA STATIS HRIS ===');

        // -------------------------------------------------------------
        // 1. ROLES & ADMIN USER
        // -------------------------------------------------------------
        $roleAdmin = Role::firstOrCreate(['role_name' => 'Super Admin'], [
            'id' => (string) Str::uuid(),
            'role_description' => 'Full Access Administrator',
            'role_status' => true,
        ]);

        $rolePegawai = Role::firstOrCreate(['role_name' => 'Pegawai'], [
            'id' => (string) Str::uuid(),
            'role_description' => 'Akses Terbatas Pegawai',
            'role_status' => true,
        ]);

        $roleKandidat = Role::firstOrCreate(['role_name' => 'Kandidat'], [
            'id' => (string) Str::uuid(),
            'role_description' => 'Calon Pegawai / Pelamar',
            'role_status' => true,
        ]);

        // -------------------------------------------------------------
        // 2. KOTA & KANTOR
        // -------------------------------------------------------------
        $kotaJkt = Kota::firstOrCreate(['nama_kota' => 'Jakarta Selatan'], [
            'id' => (string) Str::uuid(),
            'provinsi' => 'DKI Jakarta',
        ]);
        $kotaBdg = Kota::firstOrCreate(['nama_kota' => 'Bandung'], [
            'id' => (string) Str::uuid(),
            'provinsi' => 'Jawa Barat',
        ]);

        $kantorPusat = Kantor::firstOrCreate(['nama_kantor' => 'Kantor Pusat Jakarta'], [
            'id' => (string) Str::uuid(),
            'tipe_kantor' => 'Pusat',
            'no_telp' => '021-5550192',
            'email' => 'pusat@gfi.co.id',
            'kota_id' => $kotaJkt->id,
            'alamat' => 'Jl. Jendral Sudirman No. 45, Jakarta Selatan',
            'status' => true,
        ]);

        $kantorBandung = Kantor::firstOrCreate(['nama_kantor' => 'Cabang Bandung'], [
            'id' => (string) Str::uuid(),
            'tipe_kantor' => 'Cabang',
            'no_telp' => '022-7770123',
            'email' => 'bandung@gfi.co.id',
            'kota_id' => $kotaBdg->id,
            'alamat' => 'Jl. Asia Afrika No. 102, Bandung',
            'status' => true,
        ]);

        // -------------------------------------------------------------
        // 3. DIVISI & JABATAN
        // -------------------------------------------------------------
        $divisiIT = Divisi::firstOrCreate(['nama_divisi' => 'Teknologi Informasi'], [
            'id' => (string) Str::uuid(),
            'kode_divisi' => 'IT',
            'deskripsi' => 'Pengembangan Perangkat Lunak dan Infrastruktur IT',
        ]);
        $divisiHR = Divisi::firstOrCreate(['nama_divisi' => 'Human Resource & GA'], [
            'id' => (string) Str::uuid(),
            'kode_divisi' => 'HR',
            'deskripsi' => 'Manajemen Sumber Daya Manusia dan Umum',
        ]);

        $jabatanManagerIT = Jabatan::firstOrCreate(['nama_jabatan' => 'IT Manager'], [
            'id' => (string) Str::uuid(),
            'divisi_id' => $divisiIT->id,
            'gaji_per_hari' => 500000,
            'deskripsi' => 'Manajer Divisi IT',
        ]);
        $jabatanSrDev = Jabatan::firstOrCreate(['nama_jabatan' => 'Senior Developer'], [
            'id' => (string) Str::uuid(),
            'divisi_id' => $divisiIT->id,
            'gaji_per_hari' => 350000,
            'deskripsi' => 'Senior Software Engineer',
        ]);
        $jabatanJrDev = Jabatan::firstOrCreate(['nama_jabatan' => 'Junior Developer'], [
            'id' => (string) Str::uuid(),
            'divisi_id' => $divisiIT->id,
            'gaji_per_hari' => 200000,
            'deskripsi' => 'Junior Software Engineer',
        ]);
        $jabatanHRManager = Jabatan::firstOrCreate(['nama_jabatan' => 'HR Manager'], [
            'id' => (string) Str::uuid(),
            'divisi_id' => $divisiHR->id,
            'gaji_per_hari' => 450000,
            'deskripsi' => 'Manajer HR',
        ]);

        // -------------------------------------------------------------
        // 4. STATUS PEGAWAI & SHIFT KERJA
        // -------------------------------------------------------------
        $statusTetap = StatusPegawai::firstOrCreate(['nama_status' => 'Tetap'], [
            'id' => (string) Str::uuid(),
            'deskripsi' => 'Karyawan Tetap',
        ]);
        $statusKontrak = StatusPegawai::firstOrCreate(['nama_status' => 'Kontrak'], [
            'id' => (string) Str::uuid(),
            'deskripsi' => 'Karyawan Kontrak 1 Tahun',
        ]);

        $shiftPagi = ShiftKerja::firstOrCreate(['nama_shift' => 'Shift Pagi Regular'], [
            'id' => (string) Str::uuid(),
            'jam_masuk' => '08:00:00',
            'jam_pulang' => '17:00:00',
            'is_overnight' => false,
        ]);
        $shiftSiang = ShiftKerja::firstOrCreate(['nama_shift' => 'Shift Siang'], [
            'id' => (string) Str::uuid(),
            'jam_masuk' => '13:00:00',
            'jam_pulang' => '21:00:00',
            'is_overnight' => false,
        ]);

        // -------------------------------------------------------------
        // 5. JENIS CUTI & HARI LIBUR
        // -------------------------------------------------------------
        $cutiTahunan = JenisCuti::firstOrCreate(['nama_cuti' => 'Cuti Tahunan'], [
            'id' => (string) Str::uuid(),
            'kuota' => 12,
            'deskripsi' => 'Hak cuti tahunan pegawai',
        ]);

        HariLibur::firstOrCreate(['nama_libur' => 'Tahun Baru 2026'], [
            'id' => (string) Str::uuid(),
            'tanggal' => '2026-01-01',
            'keterangan' => 'Libur Nasional Tahun Baru',
        ]);

        // -------------------------------------------------------------
        // 6. PEGAWAI & USERS
        // -------------------------------------------------------------
        $pegawaiList = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@gfi.co.id',
                'nik' => '3171011508900001',
                'jabatan' => $jabatanManagerIT,
                'divisi' => $divisiIT,
                'kantor' => $kantorPusat,
                'status_pegawai' => $statusTetap,
                'shift' => $shiftPagi,
                'tgl_masuk' => '2022-01-10',
                'tgl_lahir' => '1990-08-15',
                'gender' => 'L',
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti.rahma@gfi.co.id',
                'nik' => '3171012204920002',
                'jabatan' => $jabatanSrDev,
                'divisi' => $divisiIT,
                'kantor' => $kantorPusat,
                'status_pegawai' => $statusTetap,
                'shift' => $shiftPagi,
                'tgl_masuk' => '2023-03-01',
                'tgl_lahir' => '1992-04-22',
                'gender' => 'P',
            ],
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@gfi.co.id',
                'nik' => '3273011010950003',
                'jabatan' => $jabatanJrDev,
                'divisi' => $divisiIT,
                'kantor' => $kantorBandung,
                'status_pegawai' => $statusKontrak,
                'shift' => $shiftSiang,
                'tgl_masuk' => '2024-06-15',
                'tgl_lahir' => '1995-10-10',
                'gender' => 'L',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@gfi.co.id',
                'nik' => '3171010505930004',
                'jabatan' => $jabatanHRManager,
                'divisi' => $divisiHR,
                'kantor' => $kantorPusat,
                'status_pegawai' => $statusTetap,
                'shift' => $shiftPagi,
                'tgl_masuk' => '2021-11-01',
                'tgl_lahir' => '1993-05-05',
                'gender' => 'P',
            ],
        ];

        $createdPegawais = [];

        foreach ($pegawaiList as $idx => $data) {
            $user = User::firstOrCreate(['email' => $data['email']], [
                'id' => (string) Str::uuid(),
                'name' => $data['name'],
                'password' => Hash::make('password123'),
                'role_id' => $rolePegawai->id,
                'status' => true,
            ]);

            $nip = 'PEG2026' . str_pad($idx + 1, 4, '0', STR_PAD_LEFT);

            $pegawai = Pegawai::firstOrCreate(['nik' => $data['nik']], [
                'id' => (string) Str::uuid(),
                'user_id' => $user->id,
                'status_pegawai_id' => $data['status_pegawai']->id,
                'shift_kerja_id' => $data['shift']->id,
                'divisi_id' => $data['divisi']->id,
                'jabatan_id' => $data['jabatan']->id,
                'kantor_id' => $data['kantor']->id,
                'nip' => $nip,
                'nama_lengkap' => $data['name'],
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => $data['tgl_lahir'],
                'jenis_kelamin' => $data['gender'],
                'agama' => 'Islam',
                'status_pernikahan' => 'Menikah',
                'alamat_ktp' => 'Jl. Manggis No. 12, Jakarta',
                'alamat_domisili' => 'Jl. Manggis No. 12, Jakarta',
                'no_hp' => '08123456789' . $idx,
                'email_pribadi' => $data['email'],
                'tanggal_masuk' => $data['tgl_masuk'],
                'sisa_cuti' => 12,
            ]);

            $createdPegawais[] = $pegawai;
        }

        // -------------------------------------------------------------
        // 7. PRESENSI (1 Minggu Terakhir)
        // -------------------------------------------------------------
        $startDate = Carbon::now()->subDays(7);
        foreach ($createdPegawais as $peg) {
            for ($i = 0; $i < 5; $i++) {
                $date = $startDate->copy()->addDays($i);

                if ($date->isWeekend()) continue;

                $status = ($i == 3) ? 'Terlambat' : 'Hadir';
                $jamMasuk = ($status == 'Terlambat') ? '08:35:00' : '07:55:00';
                $terlambat = ($status == 'Terlambat') ? 35 : 0;

                Presensi::firstOrCreate([
                    'pegawai_id' => $peg->id,
                    'tanggal' => $date->format('Y-m-d'),
                ], [
                    'id' => (string) Str::uuid(),
                    'shift_kerja_id' => $peg->shift_kerja_id,
                    'jam_masuk' => $jamMasuk,
                    'jam_pulang' => '17:05:00',
                    'lokasi_masuk' => '-6.2088, 106.8456',
                    'lokasi_pulang' => '-6.2088, 106.8456',
                    'status' => 'Hadir',
                    'terlambat' => $terlambat,
                    'pulang_cepat' => 0,
                    'keterangan' => $status == 'Terlambat' ? 'Macet di jalan' : 'Presensi reguler',
                ]);
            }
        }

        // -------------------------------------------------------------
        // 8. PENGAJUAN IZIN, CUTI & LEMBUR
        // -------------------------------------------------------------
        $pegawaiAhmad = $createdPegawais[2];
        $adminUser = User::where('email', 'admin@gfi.com')->first();

        PengajuanIzin::firstOrCreate([
            'pegawai_id' => $pegawaiAhmad->id,
            'tanggal_mulai' => Carbon::now()->addDays(2)->format('Y-m-d'),
        ], [
            'id' => (string) Str::uuid(),
            'jenis_izin' => 'Sakit',
            'tanggal_selesai' => Carbon::now()->addDays(3)->format('Y-m-d'),
            'keterangan' => 'Demam tinggi dan istirahat dokter',
            'status_approval' => 'Disetujui',
            'approved_by' => $adminUser ? $adminUser->id : null,
            'catatan_approval' => 'Semoga lekas sembuh',
        ]);

        Cuti::firstOrCreate([
            'pegawai_id' => $createdPegawais[1]->id,
            'tanggal_mulai' => Carbon::now()->addDays(10)->format('Y-m-d'),
        ], [
            'id' => (string) Str::uuid(),
            'jenis_cuti_id' => $cutiTahunan->id,
            'tanggal_selesai' => Carbon::now()->addDays(12)->format('Y-m-d'),
            'jumlah_hari' => 3,
            'alasan' => 'Acara keluarga di kampung halaman',
            'status_approval' => 'Pending',
        ]);

        Lembur::firstOrCreate([
            'pegawai_id' => $createdPegawais[1]->id,
            'tanggal' => Carbon::now()->subDays(2)->format('Y-m-d'),
        ], [
            'id' => (string) Str::uuid(),
            'jam_mulai' => '17:00:00',
            'jam_selesai' => '20:00:00',
            'jumlah_jam' => 3,
            'alasan' => 'Deploy fitur modul HRIS ke server staging',
            'status_approval' => 'Disetujui',
            'approved_by' => $adminUser ? $adminUser->id : null,
        ]);

        // -------------------------------------------------------------
        // 9. KOMPONEN GAJI & PAYROLL
        // -------------------------------------------------------------
        $kompGajiPokok = KomponenGaji::firstOrCreate(['nama_komponen' => 'Gaji Pokok'], [
            'id' => (string) Str::uuid(),
            'tipe' => 'Pendapatan',
            'is_fixed' => true,
        ]);
        $kompTunjangan = KomponenGaji::firstOrCreate(['nama_komponen' => 'Tunjangan Transport'], [
            'id' => (string) Str::uuid(),
            'tipe' => 'Pendapatan',
            'is_fixed' => false,
        ]);

        $periodBulanLalu = PayrollPeriod::firstOrCreate(['nama_periode' => 'Payroll Agustus 2026'], [
            'id' => (string) Str::uuid(),
            'tanggal_mulai' => '2026-08-01',
            'tanggal_selesai' => '2026-08-31',
            'status' => 'Closed',
        ]);

        foreach ($createdPegawais as $peg) {
            $gajiPokok = $peg->jabatan->gaji_per_hari * 22;
            $tunjangan = 500000;
            $potongan = 150000;
            $totalGaji = $gajiPokok + $tunjangan - $potongan;

            $payroll = Payroll::firstOrCreate([
                'payroll_period_id' => $periodBulanLalu->id,
                'pegawai_id' => $peg->id,
            ], [
                'id' => (string) Str::uuid(),
                'total_pendapatan' => $gajiPokok + $tunjangan,
                'total_potongan' => $potongan,
                'gaji_bersih' => $totalGaji,
                'status_pembayaran' => 'Paid',
                'tanggal_bayar' => '2026-08-28',
            ]);

            PayrollDetail::firstOrCreate([
                'payroll_id' => $payroll->id,
                'komponen_gaji_id' => $kompGajiPokok->id,
            ], [
                'id' => (string) Str::uuid(),
                'jumlah' => $gajiPokok,
            ]);
            PayrollDetail::firstOrCreate([
                'payroll_id' => $payroll->id,
                'komponen_gaji_id' => $kompTunjangan->id,
            ], [
                'id' => (string) Str::uuid(),
                'jumlah' => $tunjangan,
            ]);
        }

        // -------------------------------------------------------------
        // 10. PERJALANAN DINAS & ASSETS
        // -------------------------------------------------------------
        $dinas = PerjalananDinas::firstOrCreate(['nomor_surat_tugas' => 'ST/2026/08/001'], [
            'id' => (string) Str::uuid(),
            'maksud_tujuan' => 'Koordinasi dan Audit Sistem IT Cabang Bandung',
            'tempat_tujuan' => 'Cabang Bandung',
            'tanggal_berangkat' => Carbon::now()->addDays(5)->format('Y-m-d'),
            'tanggal_kembali' => Carbon::now()->addDays(7)->format('Y-m-d'),
            'status_approval' => 'Disetujui',
        ]);

        BiayaDinas::firstOrCreate([
            'perjalanan_dinas_id' => $dinas->id,
            'kategori_biaya' => 'Transportasi Tiket Kereta',
        ], [
            'id' => (string) Str::uuid(),
            'jumlah_estimasi' => 500000,
            'jumlah_realisasi' => 500000,
            'keterangan' => 'Kereta Argo Parahyangan PP',
        ]);

        Asset::firstOrCreate(['kode_asset' => 'AST-LAP-001'], [
            'id' => (string) Str::uuid(),
            'nama_asset' => 'MacBook Pro M2 16 Inch',
            'kategori' => 'Electronics',
            'serial_number' => 'C02GX012Q05D',
            'tanggal_pembelian' => '2023-01-15',
            'harga_pembelian' => 32000000,
            'status' => 'Digunakan',
            'pegawai_id' => $createdPegawais[0]->id,
            'kondisi' => 'Sangat Baik',
        ]);

        // -------------------------------------------------------------
        // 11. REKRUTMEN
        // -------------------------------------------------------------
        $lowonganDev = Lowongan::firstOrCreate(['judul_lowongan' => 'Fullstack Laravel Developer'], [
            'id' => (string) Str::uuid(),
            'divisi_id' => $divisiIT->id,
            'jabatan_id' => $jabatanSrDev->id,
            'deskripsi' => 'Membutuhkan pengembang aplikasi berpengalaman minimal 3 tahun',
            'kualifikasi' => 'Laravel, Vue.js, MySQL, REST API',
            'kuota' => 2,
            'tanggal_buka' => '2026-08-01',
            'tanggal_tutup' => '2026-09-30',
            'status' => 'Buka',
        ]);

        $kandidatUser = User::firstOrCreate(['email' => 'pelamar.rezky@gmail.com'], [
            'id' => (string) Str::uuid(),
            'name' => 'Rezky Pratama',
            'password' => Hash::make('password123'),
            'role_id' => $roleKandidat->id,
            'status' => true,
        ]);

        $kandidat = Kandidat::firstOrCreate(['user_id' => $kandidatUser->id], [
            'id' => (string) Str::uuid(),
            'nik' => '3171099887760001',
            'nama_lengkap' => 'Rezky Pratama',
            'no_hp' => '089988776655',
            'email' => 'pelamar.rezky@gmail.com',
            'pendidikan_terakhir' => 'S1 Teknik Informatika',
            'pengalaman_kerja_tahun' => 3,
        ]);

        $lamaran = Lamaran::firstOrCreate([
            'lowongan_id' => $lowonganDev->id,
            'kandidat_id' => $kandidat->id,
        ], [
            'id' => (string) Str::uuid(),
            'tanggal_melamar' => Carbon::now()->subDays(3)->format('Y-m-d'),
            'status_lamaran' => 'Wawancara',
            'catatan' => 'Portofolio sangat sesuai dengan kualifikasi',
        ]);

        Wawancara::firstOrCreate(['lamaran_id' => $lamaran->id], [
            'id' => (string) Str::uuid(),
            'interviewer_id' => $createdPegawais[0]->user_id,
            'tanggal_wawancara' => Carbon::now()->addDays(3)->format('Y-m-d H:i:s'),
            'tipe_wawancara' => 'Online',
            'link_wawancara' => 'https://meet.google.com/abc-defg-hij',
            'status' => 'Dijadwalkan',
        ]);

        $this->command->info('=== SEEDING DATA STATIS SELESAI ===');
    }
}
