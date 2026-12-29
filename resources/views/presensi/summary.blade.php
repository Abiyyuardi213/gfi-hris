<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Rekap Absensi</title>
    <link rel="icon" type="image/png" href="{{ asset('image/dropcore-icon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600&display=swap"
        rel="stylesheet">
</head>

<body class="hold-transition layout-top-nav hris-admin-layout">
    <div class="wrapper">
        @include('include.navbarSistem')
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Rekap Absensi Bulanan</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Daftar Rekap Absensi Pegawai</h3>
                            <span class="badge badge-info ml-auto">Total: {{ $pegawais->count() }} Pegawai</span>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('presensi.summary') }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterMonth" class="mb-1 small font-weight-bold">Bulan</label>
                                        <select name="month" id="filterMonth" class="form-control form-control-sm">
                                            @for ($m = 1; $m <= 12; $m++)
                                                <option value="{{ $m }}" {{ $m == $currentMonth ? 'selected' : '' }}>
                                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterYear" class="mb-1 small font-weight-bold">Tahun</label>
                                        <select name="year" id="filterYear" class="form-control form-control-sm">
                                            @for ($y = date('Y'); $y >= 2020; $y--)
                                                <option value="{{ $y }}" {{ $y == $currentYear ? 'selected' : '' }}>
                                                    {{ $y }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterKantor" class="mb-1 small font-weight-bold">Kantor</label>
                                        <select name="kantor_id" id="filterKantor" class="form-control form-control-sm">
                                            <option value="">Semua Kantor</option>
                                            @foreach ($kantors as $kantor)
                                                <option value="{{ $kantor->id }}" {{ $kantorId == $kantor->id ? 'selected' : '' }}>
                                                    {{ $kantor->nama_kantor }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterDivisi" class="mb-1 small font-weight-bold">Divisi</label>
                                        <select name="divisi_id" id="filterDivisi" class="form-control form-control-sm">
                                            <option value="">Semua Divisi</option>
                                            @foreach ($divisis as $divisi)
                                                <option value="{{ $divisi->id }}" {{ $divisiId == $divisi->id ? 'selected' : '' }}>
                                                    {{ $divisi->nama_divisi }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterJabatan" class="mb-1 small font-weight-bold">Jabatan</label>
                                        <select name="jabatan_id" id="filterJabatan" class="form-control form-control-sm">
                                            <option value="">Semua Jabatan</option>
                                            @foreach ($jabatans as $jabatan)
                                                <option value="{{ $jabatan->id }}" {{ $jabatanId == $jabatan->id ? 'selected' : '' }}>
                                                    {{ $jabatan->nama_jabatan }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterShift" class="mb-1 small font-weight-bold">Shift Kerja</label>
                                        <select name="shift_kerja_id" id="filterShift" class="form-control form-control-sm">
                                            <option value="">Semua Shift</option>
                                            @foreach ($shifts as $shift)
                                                <option value="{{ $shift->id }}" {{ $shiftId == $shift->id ? 'selected' : '' }}>
                                                    {{ $shift->nama_shift }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterKondisi" class="mb-1 small font-weight-bold">Kondisi Kehadiran</label>
                                        <select name="kondisi" id="filterKondisi" class="form-control form-control-sm">
                                            <option value="">Semua Kondisi</option>
                                            <option value="ada_presensi" {{ $kondisi === 'ada_presensi' ? 'selected' : '' }}>Memiliki Data Presensi</option>
                                            <option value="disiplin" {{ $kondisi === 'disiplin' ? 'selected' : '' }}>Disiplin (Tanpa Alpa & Terlambat)</option>
                                            <option value="pernah_terlambat" {{ $kondisi === 'pernah_terlambat' ? 'selected' : '' }}>Pernah Terlambat (&gt; 0x)</option>
                                            <option value="pernah_alpa" {{ $kondisi === 'pernah_alpa' ? 'selected' : '' }}>Pernah Alpa (&gt; 0x)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterQ" class="mb-1 small font-weight-bold">Cari Pegawai</label>
                                        <input type="text" name="q" id="filterQ" class="form-control form-control-sm"
                                            value="{{ $q }}" placeholder="NIP atau nama pegawai...">
                                    </div>
                                    <div class="col-md-2 col-sm-12 mb-2 d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm mr-1 flex-fill">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        @if ($currentMonth !== (int) date('m') || $currentYear !== (int) date('Y') || $kantorId !== '' || $divisiId !== '' || $jabatanId !== '' || $shiftId !== '' || $kondisi !== '' || $q !== '')
                                            <a href="{{ route('presensi.summary') }}" class="btn btn-secondary btn-sm" title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table id="summaryTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Pegawai</th>
                                            <th>Hadir</th>
                                            <th>Sakit</th>
                                            <th>Izin</th>
                                            <th>Alpa</th>
                                            <th>Terlambat (x)</th>
                                            <th>Pulang Cepat (x)</th>
                                            <th>Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pegawais as $index => $pegawai)
                                            @php
                                                $stats = $presensisByPegawai->get($pegawai->id, collect());

                                                $hadir = $stats->where('status', 'Hadir')->count();
                                                $sakit = $stats->where('status', 'Sakit')->count();
                                                $izin = $stats->where('status', 'Izin')->count();
                                                $alpa = $stats->where('status', 'Alpa')->count();
                                                $terlambat = $stats->filter(fn ($item) => $item->resolveTerlambatMinutes() > 0)->count();
                                                $pulangCepat = $stats->where('pulang_cepat', '>', 0)->count();
                                            @endphp
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    {{ $pegawai->nama_lengkap }}
                                                    @if ($pegawai->nip)
                                                        <small class="d-block text-muted">{{ $pegawai->nip }}</small>
                                                    @endif
                                                </td>
                                                <td class="text-success font-weight-bold">{{ $hadir }}</td>
                                                <td class="text-warning">{{ $sakit }}</td>
                                                <td class="text-info">{{ $izin }}</td>
                                                <td class="text-danger">{{ $alpa }}</td>
                                                <td>{{ $terlambat }}</td>
                                                <td>{{ $pulangCepat }}</td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-info"
                                                        data-toggle="modal"
                                                        data-target="#modalDetailRekap{{ $pegawai->id }}"
                                                        title="Lihat Detail Absensi">
                                                        <i class="fas fa-eye"></i> Detail
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            @php
                                $periodeStart = sprintf('%04d-%02d-01', $currentYear, $currentMonth);
                                $periodeEnd = \Carbon\Carbon::createFromDate($currentYear, $currentMonth, 1)->endOfMonth()->format('Y-m-d');
                                $canViewPresensiLog = auth()->user()->role->canAccessRoute('presensi.index') && auth()->user()->role->isAdminPanelRole();
                            @endphp

                            @foreach ($pegawais as $pegawai)
                                @php
                                    $stats = $presensisByPegawai->get($pegawai->id, collect());
                                    $hadir = $stats->where('status', 'Hadir')->count();
                                    $sakit = $stats->where('status', 'Sakit')->count();
                                    $izin = $stats->where('status', 'Izin')->count();
                                    $alpa = $stats->where('status', 'Alpa')->count();
                                    $terlambat = $stats->filter(fn ($item) => $item->resolveTerlambatMinutes() > 0)->count();
                                @endphp
                                <div class="modal fade" id="modalDetailRekap{{ $pegawai->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header bg-navy text-white">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-clipboard-list mr-1"></i>
                                                    Detail Rekap Absensi: {{ $pegawai->nama_lengkap }} ({{ date('F', mktime(0, 0, 0, $currentMonth, 1)) }} {{ $currentYear }})
                                                </h5>
                                                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom" style="gap: 8px;">
                                                    <div class="small">
                                                        <strong>NIP:</strong> {{ $pegawai->nip ?? '-' }}
                                                        &middot; <strong>Divisi:</strong> {{ $pegawai->divisi->nama_divisi ?? '-' }}
                                                        &middot; <strong>Jabatan:</strong> {{ $pegawai->jabatan->nama_jabatan ?? '-' }}
                                                        &middot; <strong>Shift:</strong> {{ $pegawai->shiftKerja->nama_shift ?? '-' }}
                                                    </div>
                                                    <div class="d-flex flex-wrap" style="gap: 4px;">
                                                        <span class="badge badge-success">Hadir: {{ $hadir }}</span>
                                                        <span class="badge badge-warning">Sakit: {{ $sakit }}</span>
                                                        <span class="badge badge-info">Izin: {{ $izin }}</span>
                                                        <span class="badge badge-danger">Alpa: {{ $alpa }}</span>
                                                        <span class="badge badge-secondary">Terlambat: {{ $terlambat }}x</span>
                                                    </div>
                                                </div>

                                                @if ($stats->isEmpty())
                                                    <div class="alert alert-light border text-center text-muted mb-0">
                                                        Belum ada catatan presensi pada bulan {{ date('F', mktime(0, 0, 0, $currentMonth, 1)) }} {{ $currentYear }}.
                                                    </div>
                                                @else
                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-bordered table-striped mb-0">
                                                            <thead class="thead-light">
                                                                <tr>
                                                                    <th width="45">No</th>
                                                                    <th>Tanggal</th>
                                                                    <th>Shift</th>
                                                                    <th>Jam Masuk</th>
                                                                    <th>Jam Pulang</th>
                                                                    <th>Status</th>
                                                                    <th>Keterlambatan</th>
                                                                    <th>Keterangan</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($stats as $i => $item)
                                                                    <tr>
                                                                        <td>{{ $i + 1 }}</td>
                                                                        <td class="text-nowrap">{{ $item->tanggal ? $item->tanggal->format('d M Y') : '-' }}</td>
                                                                        <td>{{ $item->shiftKerja->nama_shift ?? ($pegawai->shiftKerja->nama_shift ?? '-') }}</td>
                                                                        <td>{{ $item->jam_masuk ? $item->jam_masuk->format('H:i:s') : '-' }}</td>
                                                                        <td>{{ $item->jam_pulang ? $item->jam_pulang->format('H:i:s') : '-' }}</td>
                                                                        <td>
                                                                            @if ($item->status === 'Hadir')
                                                                                <span class="badge badge-success">Hadir</span>
                                                                            @elseif ($item->status === 'Sakit')
                                                                                <span class="badge badge-warning">Sakit</span>
                                                                            @elseif ($item->status === 'Izin')
                                                                                <span class="badge badge-info">Izin</span>
                                                                            @else
                                                                                <span class="badge badge-danger">{{ $item->status }}</span>
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            @if ($item->resolveTerlambatMinutes() > 0)
                                                                                <span class="badge badge-danger">{{ $item->formatTerlambatLabel() }}</span>
                                                                            @else
                                                                                <span class="badge badge-success">Tepat Waktu</span>
                                                                            @endif
                                                                        </td>
                                                                        <td>{{ $item->keterangan ?: '-' }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                @if ($canViewPresensiLog && $pegawai->nip)
                                                    <a href="{{ route('presensi.index', ['periode' => 'rentang', 'tanggal_dari' => $periodeStart, 'tanggal_sampai' => $periodeEnd, 'q' => $pegawai->nip]) }}"
                                                        class="btn btn-primary">
                                                        <i class="fas fa-external-link-alt mr-1"></i> Buka di Data Presensi
                                                    </a>
                                                @endif
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        </div>

        @include('include.footerSistem')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(function() {
            $('#summaryTable').DataTable();
        });
    </script>
</body>

</html>
