<?php

namespace App\Services;

use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Kantor;
use App\Models\Pegawai;
use App\Models\Role;
use App\Models\ShiftKerja;
use App\Models\StatusPegawai;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PegawaiExcelService
{
    public const HEADERS = [
        'id',
        'nip',
        'nik',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'status_pernikahan',
        'alamat_ktp',
        'alamat_domisili',
        'no_hp',
        'email_pribadi',
        'kantor',
        'divisi',
        'jabatan',
        'status_pegawai',
        'shift_kerja',
        'tanggal_masuk',
        'masa_kontrak',
        'tanggal_kontrak_habis',
        'tanggal_keluar',
        'sisa_cuti',
    ];

    public function buildExportSpreadsheet(Collection $pegawais): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Pegawai');

        foreach (self::HEADERS as $colIndex => $header) {
            $sheet->getCell([$colIndex + 1, 1])->setValue($header);
        }

        $lastCol = Coordinate::stringFromColumnIndex(count(self::HEADERS));
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '001F3F'],
            ],
        ]);
        $sheet->freezePane('A2');

        $rowNum = 2;
        $stringCols = ['id', 'nip', 'nik', 'no_hp'];
        foreach ($pegawais as $pegawai) {
            $rowValues = [
                $pegawai->id,
                $pegawai->nip,
                $pegawai->nik,
                $pegawai->nama_lengkap,
                $pegawai->tempat_lahir,
                $pegawai->tanggal_lahir ? $pegawai->tanggal_lahir->format('Y-m-d') : '',
                $pegawai->jenis_kelamin,
                $pegawai->agama ?? '',
                $pegawai->status_pernikahan ?? '',
                $pegawai->alamat_ktp ?? '',
                $pegawai->alamat_domisili ?? '',
                $pegawai->no_hp ?? '',
                $pegawai->email_pribadi ?? '',
                $pegawai->kantor->nama_kantor ?? '',
                $pegawai->divisi->nama_divisi ?? '',
                $pegawai->jabatan->nama_jabatan ?? '',
                $pegawai->statusPegawai->nama_status ?? '',
                $pegawai->shiftKerja->nama_shift ?? '',
                $pegawai->tanggal_masuk ? $pegawai->tanggal_masuk->format('Y-m-d') : '',
                $pegawai->masa_kontrak ?? '',
                $pegawai->tanggal_kontrak_habis ? $pegawai->tanggal_kontrak_habis->format('Y-m-d') : '',
                $pegawai->tanggal_keluar ? $pegawai->tanggal_keluar->format('Y-m-d') : '',
                $pegawai->sisa_cuti ?? 12,
            ];

            foreach ($rowValues as $colIndex => $val) {
                $colName = self::HEADERS[$colIndex];
                $cell = $sheet->getCell([$colIndex + 1, $rowNum]);
                if (in_array($colName, $stringCols, true)) {
                    $cell->setValueExplicit((string) $val, DataType::TYPE_STRING);
                } else {
                    $cell->setValue($val);
                }
            }
            $rowNum++;
        }

        foreach (range(1, count(self::HEADERS)) as $colIndex) {
            $colLetter = Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $this->appendReferenceSheet($spreadsheet);
        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    public function writeToTempFile(Spreadsheet $spreadsheet): string
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'pegawai_export_') . '.xlsx';
        (new Xlsx($spreadsheet))->save($tempPath);

        return $tempPath;
    }

    public function previewFromFile(string $filePath): array
    {
        $parsedRows = $this->parseAndValidateFile($filePath);

        $updateCount = 0;
        $createCount = 0;
        $errorCount = 0;
        $previewRows = [];

        foreach ($parsedRows as $item) {
            if ($item['action'] === 'error') {
                $errorCount++;
            } elseif ($item['action'] === 'update') {
                $updateCount++;
            } else {
                $createCount++;
            }

            $previewRows[] = $item['preview'];
        }

        return [
            'summary' => [
                'total' => count($parsedRows),
                'update_count' => $updateCount,
                'create_count' => $createCount,
                'error_count' => $errorCount,
            ],
            'rows' => $previewRows,
        ];
    }

    /**
     * @return array{created: int, updated: int}
     */
    public function importFromFile(string $filePath): array
    {
        $parsedRows = $this->parseAndValidateFile($filePath);

        $errors = [];
        foreach ($parsedRows as $item) {
            if ($item['action'] === 'error') {
                $errors[] = "Baris {$item['row_num']}: {$item['error']}";
            }
        }

        if (!empty($errors)) {
            throw new \InvalidArgumentException(
                implode(' | ', array_slice($errors, 0, 5))
                . (count($errors) > 5 ? ' (dan ' . (count($errors) - 5) . ' error lainnya)' : '')
            );
        }

        $pegawaiRole = Role::where('role_name', 'Pegawai')->first() ?? Role::where('role_name', 'User')->first();
        $created = 0;
        $updated = 0;

        DB::beginTransaction();
        try {
            foreach ($parsedRows as $item) {
                $payload = $item['payload'];
                /** @var Pegawai|null $existing */
                $existing = $item['existing'];

                if ($existing) {
                    $existing->update($payload);
                    if ($existing->user) {
                        $userUpdates = ['name' => $payload['nama_lengkap']];
                        if (
                            !empty($payload['email_pribadi'])
                            && !User::where('email', $payload['email_pribadi'])->where('id', '!=', $existing->user_id)->exists()
                        ) {
                            $userUpdates['email'] = $payload['email_pribadi'];
                        }
                        $existing->user->update($userUpdates);
                    }
                    $updated++;
                } else {
                    $email = $payload['email_pribadi'] ?: ($payload['nik'] . '@hris.local');
                    if (User::where('email', $email)->exists()) {
                        $email = $payload['nik'] . '.' . Str::lower(Str::random(4)) . '@hris.local';
                    }

                    $user = User::create([
                        'id' => (string) Str::uuid(),
                        'name' => $payload['nama_lengkap'],
                        'email' => $email,
                        'password' => bcrypt(Carbon::parse($payload['tanggal_lahir'])->format('dmY')),
                        'role_id' => $pegawaiRole?->id,
                        'status' => true,
                    ]);

                    $payload['user_id'] = $user->id;
                    Pegawai::create($payload);
                    $created++;
                }
            }

            DB::commit();
            return ['created' => $created, 'updated' => $updated];
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            throw $e;
        }
    }

    private function parseAndValidateFile(string $filePath): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getSheetByName('Data Pegawai') ?? $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, false);

        if (count($rows) < 2) {
            throw new \InvalidArgumentException('File Excel kosong atau tidak memiliki baris data.');
        }

        $headerRow = array_map(fn ($h) => strtolower(trim((string) $h)), $rows[0]);
        $colMap = array_flip($headerRow);

        foreach (['nama_lengkap', 'nik', 'tanggal_masuk'] as $requiredCol) {
            if (!array_key_exists($requiredCol, $colMap)) {
                throw new \InvalidArgumentException("Kolom wajib '{$requiredCol}' tidak ditemukan di baris header Excel.");
            }
        }

        $kantors = Kantor::all()->keyBy(fn ($k) => strtolower(trim($k->nama_kantor)));
        $divisis = Divisi::all()->keyBy(fn ($d) => strtolower(trim($d->nama_divisi)));
        $jabatans = Jabatan::all();
        $statusPegawais = StatusPegawai::all()->keyBy(fn ($s) => strtolower(trim($s->nama_status)));
        $shiftKerjas = ShiftKerja::all()->keyBy(fn ($s) => strtolower(trim($s->nama_shift)));

        $parsed = [];

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $excelRowNum = $i + 1;

            $hasContent = false;
            foreach ($row as $cellVal) {
                if (trim((string) $cellVal) !== '') {
                    $hasContent = true;
                    break;
                }
            }
            if (!$hasContent) {
                continue;
            }

            $get = function (string $key) use ($row, $colMap): string {
                if (!array_key_exists($key, $colMap)) {
                    return '';
                }
                return trim((string) ($row[$colMap[$key]] ?? ''));
            };

            $id = $get('id');
            $nip = $this->cleanNumericString($get('nip'));
            $nik = $this->cleanNumericString($get('nik'));
            $namaLengkap = $get('nama_lengkap');
            $tempatLahir = $get('tempat_lahir');
            $tanggalLahir = $this->parseDateValue($row[$colMap['tanggal_lahir'] ?? -1] ?? null);
            $jenisKelamin = strtoupper($get('jenis_kelamin'));
            $tanggalMasuk = $this->parseDateValue($row[$colMap['tanggal_masuk'] ?? -1] ?? null);
            $tanggalKeluar = $this->parseDateValue($row[$colMap['tanggal_keluar'] ?? -1] ?? null);

            $kantorRaw = $get('kantor');
            $divisiRaw = $get('divisi');
            $jabatanRaw = $get('jabatan');
            $statusRaw = $get('status_pegawai');
            $shiftRaw = $get('shift_kerja');
            $masaKontrakRaw = $get('masa_kontrak');

            $errorMsg = null;
            $kantor = $kantors->get(strtolower($kantorRaw));
            $divisi = $divisis->get(strtolower($divisiRaw));
            $statusPegawai = $statusPegawais->get(strtolower($statusRaw));
            $shiftKerja = $shiftKerjas->get(strtolower($shiftRaw));
            $jabatan = $divisi
                ? ($jabatans->first(fn ($j) => strtolower(trim($j->nama_jabatan)) === strtolower($jabatanRaw) && $j->divisi_id === $divisi->id)
                    ?? $jabatans->first(fn ($j) => strtolower(trim($j->nama_jabatan)) === strtolower($jabatanRaw)))
                : $jabatans->first(fn ($j) => strtolower(trim($j->nama_jabatan)) === strtolower($jabatanRaw));

            $masaKontrak = $masaKontrakRaw !== '' ? (int) $masaKontrakRaw : null;

            if ($namaLengkap === '') {
                $errorMsg = 'nama_lengkap wajib diisi.';
            } elseif (!preg_match('/^\d{16}$/', $nik)) {
                $errorMsg = "nik harus tepat 16 digit angka (terbaca: '{$nik}').";
            } elseif ($tempatLahir === '') {
                $errorMsg = 'tempat_lahir wajib diisi.';
            } elseif (!$tanggalLahir) {
                $errorMsg = 'tanggal_lahir tidak valid (gunakan YYYY-MM-DD).';
            } elseif (!in_array($jenisKelamin, ['L', 'P'], true)) {
                $errorMsg = 'jenis_kelamin harus L atau P.';
            } elseif (!$tanggalMasuk) {
                $errorMsg = 'tanggal_masuk tidak valid (gunakan YYYY-MM-DD).';
            } elseif (!$kantor) {
                $errorMsg = "kantor '{$kantorRaw}' tidak ditemukan.";
            } elseif (!$divisi) {
                $errorMsg = "divisi '{$divisiRaw}' tidak ditemukan.";
            } elseif (!$jabatan) {
                $errorMsg = "jabatan '{$jabatanRaw}' tidak ditemukan.";
            } elseif (!$statusPegawai) {
                $errorMsg = "status_pegawai '{$statusRaw}' tidak ditemukan.";
            } elseif (!$shiftKerja) {
                $errorMsg = "shift_kerja '{$shiftRaw}' tidak ditemukan.";
            } elseif ($masaKontrak !== null && !in_array($masaKontrak, Pegawai::MASA_KONTRAK_OPTIONS, true)) {
                $errorMsg = 'masa_kontrak harus salah satu dari 6, 12, 24, 36, 48.';
            }

            if ($errorMsg !== null) {
                $parsed[] = [
                    'row_num' => $excelRowNum,
                    'action' => 'error',
                    'error' => $errorMsg,
                    'existing' => null,
                    'payload' => null,
                    'preview' => [
                        'row_num' => $excelRowNum,
                        'action' => 'error',
                        'nip' => $nip ?: '-',
                        'nik' => $nik ?: '-',
                        'nama_lengkap' => $namaLengkap ?: '-',
                        'jabatan' => $jabatanRaw ?: '-',
                        'divisi' => $divisiRaw ?: '-',
                        'status_pegawai' => $statusRaw ?: '-',
                        'masa_kontrak' => $masaKontrakRaw ?: '-',
                        'tanggal_kontrak_habis' => '-',
                        'details' => $errorMsg,
                    ],
                ];
                continue;
            }

            if (!Str::contains(strtolower($statusPegawai->nama_status), 'kontrak')) {
                $masaKontrak = null;
            }
            $tanggalKontrakHabis = $masaKontrak
                ? Pegawai::hitungTanggalKontrakHabis($tanggalMasuk, $masaKontrak)
                : null;

            $sisaCutiRaw = $get('sisa_cuti');
            $sisaCuti = $sisaCutiRaw !== '' ? max(0, (int) $sisaCutiRaw) : 12;

            $existing = null;
            $withRelations = ['kantor', 'divisi', 'jabatan', 'statusPegawai', 'shiftKerja'];
            if ($id !== '') {
                $existing = Pegawai::with($withRelations)->find($id);
            }
            if (!$existing && $nip !== '') {
                $existing = Pegawai::with($withRelations)->where('nip', $nip)->first();
            }
            if (!$existing) {
                $existing = Pegawai::with($withRelations)->where('nik', $nik)->first();
            }

            $payload = [
                'nik' => $nik,
                'nama_lengkap' => $namaLengkap,
                'tempat_lahir' => $tempatLahir,
                'tanggal_lahir' => $tanggalLahir,
                'jenis_kelamin' => $jenisKelamin,
                'agama' => $get('agama') !== '' ? $get('agama') : null,
                'status_pernikahan' => $get('status_pernikahan') !== '' ? $get('status_pernikahan') : null,
                'alamat_ktp' => $get('alamat_ktp') !== '' ? $get('alamat_ktp') : null,
                'alamat_domisili' => $get('alamat_domisili') !== '' ? $get('alamat_domisili') : null,
                'no_hp' => $get('no_hp') !== '' ? $this->cleanNumericString($get('no_hp')) : null,
                'email_pribadi' => $get('email_pribadi') !== '' ? $get('email_pribadi') : null,
                'kantor_id' => $kantor->id,
                'divisi_id' => $divisi->id,
                'jabatan_id' => $jabatan->id,
                'status_pegawai_id' => $statusPegawai->id,
                'shift_kerja_id' => $shiftKerja->id,
                'tanggal_masuk' => $tanggalMasuk,
                'masa_kontrak' => $masaKontrak,
                'tanggal_kontrak_habis' => $tanggalKontrakHabis,
                'tanggal_keluar' => $tanggalKeluar,
                'sisa_cuti' => $sisaCuti,
            ];
            if ($nip !== '') {
                $payload['nip'] = $nip;
            }

            $action = $existing ? 'update' : 'create';
            $details = $existing
                ? $this->describeChanges($existing, $payload, $kantor, $divisi, $jabatan, $statusPegawai, $shiftKerja)
                : 'Pegawai baru akan ditambahkan';

            $parsed[] = [
                'row_num' => $excelRowNum,
                'action' => $action,
                'error' => null,
                'existing' => $existing,
                'payload' => $payload,
                'preview' => [
                    'row_num' => $excelRowNum,
                    'action' => $action,
                    'nip' => $nip !== '' ? $nip : ($existing?->nip ?? '(Otomatis)'),
                    'nik' => $nik,
                    'nama_lengkap' => $namaLengkap,
                    'jabatan' => $jabatan->nama_jabatan,
                    'divisi' => $divisi->nama_divisi,
                    'status_pegawai' => $statusPegawai->nama_status,
                    'masa_kontrak' => $masaKontrak ? "{$masaKontrak} bln" : '-',
                    'tanggal_kontrak_habis' => $tanggalKontrakHabis ?? '-',
                    'details' => $details,
                ],
            ];
        }

        if (empty($parsed)) {
            throw new \InvalidArgumentException('Tidak ada baris data yang terbaca di file Excel.');
        }

        return $parsed;
    }

    private function describeChanges(
        Pegawai $existing,
        array $payload,
        Kantor $kantor,
        Divisi $divisi,
        Jabatan $jabatan,
        StatusPegawai $statusPegawai,
        ShiftKerja $shiftKerja
    ): string {
        $changes = [];
        $compare = [
            'nama_lengkap' => [$existing->nama_lengkap, $payload['nama_lengkap']],
            'nik' => [$existing->nik, $payload['nik']],
            'nip' => [$existing->nip, $payload['nip'] ?? $existing->nip],
            'tempat_lahir' => [$existing->tempat_lahir, $payload['tempat_lahir']],
            'tanggal_lahir' => [$existing->tanggal_lahir?->format('Y-m-d'), $payload['tanggal_lahir']],
            'jenis_kelamin' => [$existing->jenis_kelamin, $payload['jenis_kelamin']],
            'no_hp' => [$existing->no_hp, $payload['no_hp']],
            'email_pribadi' => [$existing->email_pribadi, $payload['email_pribadi']],
            'kantor' => [$existing->kantor?->nama_kantor, $kantor->nama_kantor],
            'divisi' => [$existing->divisi?->nama_divisi, $divisi->nama_divisi],
            'jabatan' => [$existing->jabatan?->nama_jabatan, $jabatan->nama_jabatan],
            'status_pegawai' => [$existing->statusPegawai?->nama_status, $statusPegawai->nama_status],
            'shift_kerja' => [$existing->shiftKerja?->nama_shift, $shiftKerja->nama_shift],
            'tanggal_masuk' => [$existing->tanggal_masuk?->format('Y-m-d'), $payload['tanggal_masuk']],
            'masa_kontrak' => [$existing->masa_kontrak, $payload['masa_kontrak']],
            'tanggal_kontrak_habis' => [$existing->tanggal_kontrak_habis?->format('Y-m-d'), $payload['tanggal_kontrak_habis']],
            'tanggal_keluar' => [$existing->tanggal_keluar?->format('Y-m-d'), $payload['tanggal_keluar']],
            'sisa_cuti' => [(int) ($existing->sisa_cuti ?? 12), (int) $payload['sisa_cuti']],
        ];

        foreach ($compare as $field => [$oldVal, $newVal]) {
            if ((string) ($oldVal ?? '') !== (string) ($newVal ?? '')) {
                $oldDisplay = ($oldVal === null || $oldVal === '') ? '-' : $oldVal;
                $newDisplay = ($newVal === null || $newVal === '') ? '-' : $newVal;
                $changes[] = "{$field}: {$oldDisplay} → {$newDisplay}";
            }
        }

        if (empty($changes)) {
            return 'Tidak ada perubahan field (data tetap ditimpa).';
        }

        return implode('; ', array_slice($changes, 0, 4)) . (count($changes) > 4 ? ' (+' . (count($changes) - 4) . ' lainnya)' : '');
    }

    private function appendReferenceSheet(Spreadsheet $spreadsheet): void
    {
        $ref = $spreadsheet->createSheet();
        $ref->setTitle('Referensi Master');

        $headers = ['Kantor', 'Divisi', 'Jabatan', 'Status Pegawai', 'Shift Kerja', 'Masa Kontrak (Bulan)'];
        foreach ($headers as $idx => $h) {
            $ref->getCell([$idx + 1, 1])->setValue($h);
        }
        $ref->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '001F3F'],
            ],
        ]);

        $lists = [
            Kantor::orderBy('nama_kantor')->pluck('nama_kantor')->values()->all(),
            Divisi::orderBy('nama_divisi')->pluck('nama_divisi')->values()->all(),
            Jabatan::orderBy('nama_jabatan')->pluck('nama_jabatan')->values()->all(),
            StatusPegawai::orderBy('nama_status')->pluck('nama_status')->values()->all(),
            ShiftKerja::orderBy('nama_shift')->pluck('nama_shift')->values()->all(),
            array_map('strval', Pegawai::MASA_KONTRAK_OPTIONS),
        ];

        $maxRows = max(array_map('count', $lists));
        for ($r = 0; $r < $maxRows; $r++) {
            foreach ($lists as $c => $items) {
                if (isset($items[$r])) {
                    $ref->getCell([$c + 1, $r + 2])->setValue($items[$r]);
                }
            }
        }

        foreach (range('A', 'F') as $col) {
            $ref->getColumnDimension($col)->setAutoSize(true);
        }
    }

    private function parseDateValue($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        }

        $str = trim((string) $value);
        if ($str === '') {
            return null;
        }

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d'] as $fmt) {
            try {
                $dt = Carbon::createFromFormat($fmt, $str);
                if ($dt !== false) {
                    return $dt->format('Y-m-d');
                }
            } catch (\Throwable $e) {
            }
        }

        try {
            return Carbon::parse($str)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function cleanNumericString(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            return '';
        }
        return ltrim($value, "'");
    }
}
