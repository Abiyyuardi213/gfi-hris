<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Data Presensi</title>
    <link rel="icon" type="image/png" href="{{ asset('image/dropcore-icon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css">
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
                            <h1>Data Presensi Harian</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Daftar Presensi Pegawai</h3>
                            <span class="badge badge-info ml-auto">
                                Total: {{ $presensis->count() }} Data
                            </span>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('presensi.index') }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterPeriode" class="mb-1 small font-weight-bold">Periode</label>
                                        <select name="periode" id="filterPeriode" class="form-control form-control-sm">
                                            <option value="harian" {{ $periode === 'harian' ? 'selected' : '' }}>Tanggal Tertentu</option>
                                            <option value="rentang" {{ $periode === 'rentang' ? 'selected' : '' }}>Rentang Tanggal</option>
                                            <option value="bulan_ini" {{ $periode === 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
                                            <option value="semua" {{ $periode === 'semua' ? 'selected' : '' }}>Semua Periode</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2 periode-field periode-harian" style="{{ $periode === 'harian' ? '' : 'display:none;' }}">
                                        <label for="filterTanggal" class="mb-1 small font-weight-bold">Tanggal</label>
                                        <input type="date" name="tanggal" id="filterTanggal" class="form-control form-control-sm"
                                            value="{{ $tanggal }}">
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2 periode-field periode-rentang" style="{{ $periode === 'rentang' ? '' : 'display:none;' }}">
                                        <label for="filterTanggalDari" class="mb-1 small font-weight-bold">Dari Tanggal</label>
                                        <input type="date" name="tanggal_dari" id="filterTanggalDari" class="form-control form-control-sm"
                                            value="{{ $tanggalDari }}">
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2 periode-field periode-rentang" style="{{ $periode === 'rentang' ? '' : 'display:none;' }}">
                                        <label for="filterTanggalSampai" class="mb-1 small font-weight-bold">Sampai Tanggal</label>
                                        <input type="date" name="tanggal_sampai" id="filterTanggalSampai" class="form-control form-control-sm"
                                            value="{{ $tanggalSampai }}">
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
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterStatus" class="mb-1 small font-weight-bold">Status</label>
                                        <select name="status" id="filterStatus" class="form-control form-control-sm">
                                            <option value="">Semua Status</option>
                                            <option value="Hadir" {{ $status === 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                            <option value="Sakit" {{ $status === 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                            <option value="Izin" {{ $status === 'Izin' ? 'selected' : '' }}>Izin</option>
                                            <option value="Alpa" {{ $status === 'Alpa' ? 'selected' : '' }}>Alpa</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterKeterlambatan" class="mb-1 small font-weight-bold">Keterlambatan</label>
                                        <select name="keterlambatan" id="filterKeterlambatan" class="form-control form-control-sm">
                                            <option value="">Semua</option>
                                            <option value="tepat_waktu" {{ $keterlambatan === 'tepat_waktu' ? 'selected' : '' }}>Tepat Waktu</option>
                                            <option value="terlambat" {{ $keterlambatan === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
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
                                        @if ($periode !== 'harian' || $tanggal !== date('Y-m-d') || $kantorId !== '' || $divisiId !== '' || $shiftId !== '' || $status !== '' || $keterlambatan !== '' || $q !== '')
                                            <a href="{{ route('presensi.index') }}" class="btn btn-secondary btn-sm" title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive">
                            <table id="presensiTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Nama Pegawai</th>
                                        <th>Shift</th>
                                        <th>Jam Masuk</th>
                                        <th>Jam Pulang</th>
                                        <th>Status</th>
                                        <th>Terlambat</th>
                                        <th>Lokasi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($presensis as $index => $p)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td class="text-nowrap">{{ $p->tanggal ? $p->tanggal->format('d M Y') : '-' }}</td>
                                            <td>{{ $p->pegawai->nama_lengkap }} <br>
                                                <small>{{ $p->pegawai->nip }}</small>
                                            </td>
                                            <td>{{ $p->shiftKerja->nama_shift ?? ($p->pegawai->shiftKerja->nama_shift ?? '-') }}
                                            </td>
                                            <td>{{ $p->jam_masuk ? $p->jam_masuk->format('H:i') : '-' }}</td>
                                            <td>{{ $p->jam_pulang ? $p->jam_pulang->format('H:i') : '-' }}</td>
                                            <td>
                                                @if ($p->status == 'Hadir')
                                                    <span class="badge badge-success">Hadir</span>
                                                @elseif($p->status == 'Sakit')
                                                    <span class="badge badge-warning">Sakit</span>
                                                @elseif($p->status == 'Izin')
                                                    <span class="badge badge-info">Izin</span>
                                                @else
                                                    <span class="badge badge-danger">{{ $p->status }}</span>
                                                @endif
                                            </td>
                                            @php($terlambatMenit = $p->resolveTerlambatMinutes())
                                            <td>
                                                @if ($terlambatMenit > 0)
                                                    <span class="badge badge-danger">{{ $p->formatTerlambatLabel() }}</span>
                                                @else
                                                    <span class="badge badge-success">Tepat Waktu</span>
                                                @endif
                                            </td>
                                            <td class="text-nowrap">
                                                @if ($p->lokasi_masuk)
                                                    <button type="button"
                                                        class="btn btn-xs btn-outline-primary btn-lihat-lokasi"
                                                        data-nama="{{ $p->pegawai->nama_lengkap }}"
                                                        data-jenis="Masuk"
                                                        data-waktu="{{ ($p->tanggal ? $p->tanggal->format('d M Y') : '-') . ($p->jam_masuk ? ' · ' . $p->jam_masuk->format('H:i:s') : '') }}"
                                                        data-koordinat="{{ $p->lokasi_masuk }}"
                                                        data-kantor-nama="{{ $p->pegawai->kantor->nama_kantor ?? '' }}"
                                                        data-kantor-lat="{{ $p->pegawai->kantor->latitude ?? '' }}"
                                                        data-kantor-lng="{{ $p->pegawai->kantor->longitude ?? '' }}"
                                                        data-kantor-radius="{{ $p->pegawai->kantor->radius ?? '' }}">
                                                        <i class="fas fa-map-marker-alt"></i> Masuk
                                                    </button>
                                                @endif
                                                @if ($p->lokasi_pulang)
                                                    <button type="button"
                                                        class="btn btn-xs btn-outline-danger btn-lihat-lokasi"
                                                        data-nama="{{ $p->pegawai->nama_lengkap }}"
                                                        data-jenis="Pulang"
                                                        data-waktu="{{ ($p->tanggal ? $p->tanggal->format('d M Y') : '-') . ($p->jam_pulang ? ' · ' . $p->jam_pulang->format('H:i:s') : '') }}"
                                                        data-koordinat="{{ $p->lokasi_pulang }}"
                                                        data-kantor-nama="{{ $p->pegawai->kantor->nama_kantor ?? '' }}"
                                                        data-kantor-lat="{{ $p->pegawai->kantor->latitude ?? '' }}"
                                                        data-kantor-lng="{{ $p->pegawai->kantor->longitude ?? '' }}"
                                                        data-kantor-radius="{{ $p->pegawai->kantor->radius ?? '' }}">
                                                        <i class="fas fa-map-marker-alt"></i> Pulang
                                                    </button>
                                                @endif
                                                @if (!$p->lokasi_masuk && !$p->lokasi_pulang)
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-nowrap">
                                                <button type="button" class="btn btn-sm btn-info" data-toggle="modal"
                                                    data-target="#modalDetail{{ $p->id }}" title="Detail Presensi">
                                                    <i class="fas fa-eye"></i> Detail
                                                </button>
                                                <button type="button" class="btn btn-sm btn-warning" data-toggle="modal"
                                                    data-target="#modalValidasi{{ $p->id }}" title="Validasi Presensi">
                                                    <i class="fas fa-edit"></i> Validasi
                                                </button>

                                                <!-- Modal Validasi -->
                                                <div class="modal fade" id="modalValidasi{{ $p->id }}"
                                                    tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-warning">
                                                                <h5 class="modal-title">Validasi Absensi:
                                                                    {{ $p->pegawai->nama_lengkap }}</h5>
                                                                <button type="button" class="close"
                                                                    data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <form action="{{ route('presensi.update', $p->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label>Status</label>
                                                                        <select name="status" class="form-control">
                                                                            <option value="Hadir"
                                                                                {{ $p->status == 'Hadir' ? 'selected' : '' }}>
                                                                                Hadir</option>
                                                                            <option value="Sakit"
                                                                                {{ $p->status == 'Sakit' ? 'selected' : '' }}>
                                                                                Sakit</option>
                                                                            <option value="Izin"
                                                                                {{ $p->status == 'Izin' ? 'selected' : '' }}>
                                                                                Izin</option>
                                                                            <option value="Alpa"
                                                                                {{ $p->status == 'Alpa' ? 'selected' : '' }}>
                                                                                Alpa</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Jam Masuk</label>
                                                                        <input type="time" name="jam_masuk"
                                                                            class="form-control"
                                                                            value="{{ $p->jam_masuk ? $p->jam_masuk->format('H:i') : '' }}">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Jam Pulang</label>
                                                                        <input type="time" name="jam_pulang"
                                                                            class="form-control"
                                                                            value="{{ $p->jam_pulang ? $p->jam_pulang->format('H:i') : '' }}">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Catatan / Keterangan</label>
                                                                        <textarea name="keterangan" class="form-control" rows="2">{{ $p->keterangan }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-dismiss="modal">Batal</button>
                                                                    <button type="submit"
                                                                        class="btn btn-primary">Simpan
                                                                        Perubahan</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            </div>

                            @foreach ($presensis as $p)
                                <!-- Modal Detail Presensi -->
                                <div class="modal fade" id="modalDetail{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-navy text-white">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-info-circle mr-1"></i> Detail Presensi: {{ $p->pegawai->nama_lengkap }}
                                                </h5>
                                                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <h6 class="font-weight-bold text-uppercase text-muted border-bottom pb-1">Informasi Pegawai</h6>
                                                        <table class="table table-sm table-borderless mb-0">
                                                            <tr>
                                                                <th width="130">Nama</th>
                                                                <td>: {{ $p->pegawai->nama_lengkap }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>NIP</th>
                                                                <td>: {{ $p->pegawai->nip ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Kantor</th>
                                                                <td>: {{ $p->pegawai->kantor->nama_kantor ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Divisi</th>
                                                                <td>: {{ $p->pegawai->divisi->nama_divisi ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Jabatan</th>
                                                                <td>: {{ $p->pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <h6 class="font-weight-bold text-uppercase text-muted border-bottom pb-1">Informasi Kehadiran</h6>
                                                        <table class="table table-sm table-borderless mb-0">
                                                            <tr>
                                                                <th width="130">Tanggal</th>
                                                                <td>: {{ $p->tanggal ? $p->tanggal->format('d M Y') : '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Shift Kerja</th>
                                                                <td>: {{ $p->shiftKerja->nama_shift ?? ($p->pegawai->shiftKerja->nama_shift ?? '-') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Status</th>
                                                                <td>:
                                                                    @if ($p->status == 'Hadir')
                                                                        <span class="badge badge-success">Hadir</span>
                                                                    @elseif ($p->status == 'Sakit')
                                                                        <span class="badge badge-warning">Sakit</span>
                                                                    @elseif ($p->status == 'Izin')
                                                                        <span class="badge badge-info">Izin</span>
                                                                    @else
                                                                        <span class="badge badge-danger">{{ $p->status }}</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Jam Masuk</th>
                                                                <td>: {{ $p->jam_masuk ? $p->jam_masuk->format('H:i:s') : '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Jam Pulang</th>
                                                                <td>: {{ $p->jam_pulang ? $p->jam_pulang->format('H:i:s') : '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Keterlambatan</th>
                                                                <td>:
                                                                    @if ($p->resolveTerlambatMinutes() > 0)
                                                                        <span class="badge badge-danger">{{ $p->formatTerlambatLabel() }}</span>
                                                                    @else
                                                                        <span class="badge badge-success">Tepat Waktu</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Pulang Cepat</th>
                                                                <td>: {{ ($p->pulang_cepat ?? 0) > 0 ? $p->pulang_cepat . ' menit' : '-' }}</td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <h6 class="font-weight-bold text-uppercase text-muted border-bottom pb-1">Lokasi Presensi</h6>
                                                        <p class="mb-1">
                                                            <strong>Masuk:</strong>
                                                            @if ($p->lokasi_masuk)
                                                                <a href="https://www.google.com/maps/search/?api=1&query={{ $p->lokasi_masuk }}" target="_blank" class="ml-1">
                                                                    <i class="fas fa-map-marker-alt text-primary"></i> {{ $p->lokasi_masuk }}
                                                                </a>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </p>
                                                        <p class="mb-0">
                                                            <strong>Pulang:</strong>
                                                            @if ($p->lokasi_pulang)
                                                                <a href="https://www.google.com/maps/search/?api=1&query={{ $p->lokasi_pulang }}" target="_blank" class="ml-1">
                                                                    <i class="fas fa-map-marker-alt text-danger"></i> {{ $p->lokasi_pulang }}
                                                                </a>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6 class="font-weight-bold text-uppercase text-muted border-bottom pb-1">Catatan / Keterangan</h6>
                                                        <p class="mb-0">{{ $p->keterangan ?: '-' }}</p>
                                                    </div>
                                                </div>

                                                <h6 class="font-weight-bold text-uppercase text-muted border-bottom pb-1">Foto Presensi</h6>
                                                <div class="row text-center">
                                                    <div class="col-md-6 mb-2">
                                                        <div class="border p-2 bg-light">
                                                            <p class="small font-weight-bold mb-2">Foto Masuk</p>
                                                            @if ($p->foto_masuk)
                                                                <img src="{{ asset('storage/' . $p->foto_masuk) }}" alt="Foto Masuk" class="img-fluid" style="max-height: 220px; object-fit: cover;">
                                                            @else
                                                                <span class="text-muted small">Tidak ada foto masuk</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <div class="border p-2 bg-light">
                                                            <p class="small font-weight-bold mb-2">Foto Pulang</p>
                                                            @if ($p->foto_pulang)
                                                                <img src="{{ asset('storage/' . $p->foto_pulang) }}" alt="Foto Pulang" class="img-fluid" style="max-height: 220px; object-fit: cover;">
                                                            @else
                                                                <span class="text-muted small">Tidak ada foto pulang</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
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
        @include('services.ToastModal')
    </div>

    <!-- Modal Lokasi Presensi (Maps) -->
    <div class="modal fade" id="modalLokasi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-navy text-white">
                    <h5 class="modal-title" id="modalLokasiTitle">
                        <i class="fas fa-map-marker-alt mr-1"></i> Lokasi Presensi
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 small text-muted" style="gap: 8px;">
                        <div>
                            <strong>Waktu:</strong> <span id="modalLokasiWaktu">-</span>
                            <span id="modalLokasiKantorWrap" class="ml-2" style="display: none;">
                                &middot; <strong>Kantor:</strong> <span id="modalLokasiKantor">-</span>
                            </span>
                        </div>
                        <div>
                            <strong>Koordinat:</strong> <code id="modalLokasiKoordinat">-</code>
                        </div>
                    </div>
                    <div id="modalLokasiError" class="alert alert-warning d-none mb-2">
                        Koordinat lokasi tidak valid atau tidak dapat ditampilkan di peta.
                    </div>
                    <div id="presensiLocationMap" style="height: 380px; width: 100%; border: 1px solid #dee2e6;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        $(function() {
            $('#presensiTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                responsive: true
            });

            let presensiMap = null;
            let presensiMapLayer = null;
            let pendingLocation = null;

            $(document).on('click', '.btn-lihat-lokasi', function() {
                const btn = $(this);
                pendingLocation = {
                    nama: btn.data('nama') || '-',
                    jenis: btn.data('jenis') || 'Presensi',
                    waktu: btn.data('waktu') || '-',
                    koordinat: String(btn.data('koordinat') || '').trim(),
                    kantorNama: btn.data('kantor-nama') || '',
                    kantorLat: parseFloat(btn.data('kantor-lat')),
                    kantorLng: parseFloat(btn.data('kantor-lng')),
                    kantorRadius: parseFloat(btn.data('kantor-radius')) || 100
                };

                $('#modalLokasiTitle').html(
                    `<i class="fas fa-map-marker-alt mr-1"></i> Lokasi ${pendingLocation.jenis}: ${pendingLocation.nama}`
                );
                $('#modalLokasiWaktu').text(pendingLocation.waktu);
                $('#modalLokasiKoordinat').text(pendingLocation.koordinat || '-');

                if (pendingLocation.kantorNama) {
                    $('#modalLokasiKantor').text(pendingLocation.kantorNama);
                    $('#modalLokasiKantorWrap').show();
                } else {
                    $('#modalLokasiKantorWrap').hide();
                }

                $('#modalLokasi').modal('show');
            });

            $('#modalLokasi').on('shown.bs.modal', function() {
                if (!pendingLocation) return;

                const parts = pendingLocation.koordinat.split(',').map(v => parseFloat(v.trim()));
                const validCoords = parts.length === 2 && !isNaN(parts[0]) && !isNaN(parts[1]);

                if (!validCoords) {
                    $('#modalLokasiError').removeClass('d-none');
                    $('#presensiLocationMap').hide();
                    return;
                }

                $('#modalLokasiError').addClass('d-none');
                $('#presensiLocationMap').show();

                const [lat, lng] = parts;

                if (!presensiMap) {
                    presensiMap = L.map('presensiLocationMap').setView([lat, lng], 17);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(presensiMap);
                    presensiMapLayer = L.layerGroup().addTo(presensiMap);
                } else {
                    presensiMapLayer.clearLayers();
                }

                presensiMap.invalidateSize();
                presensiMap.setView([lat, lng], 17);

                const marker = L.marker([lat, lng]).addTo(presensiMapLayer)
                    .bindPopup(`<b>${pendingLocation.nama}</b><br>Absen ${pendingLocation.jenis}<br><small>${pendingLocation.waktu}</small>`)
                    .openPopup();

                if (!isNaN(pendingLocation.kantorLat) && !isNaN(pendingLocation.kantorLng)) {
                    L.circle([pendingLocation.kantorLat, pendingLocation.kantorLng], {
                        color: '#007bff',
                        fillColor: '#007bff',
                        fillOpacity: 0.12,
                        radius: pendingLocation.kantorRadius
                    }).addTo(presensiMapLayer).bindPopup(`<b>${pendingLocation.kantorNama || 'Kantor'}</b><br>Radius: ${pendingLocation.kantorRadius}m`);
                }
            });

            function togglePeriodeFields() {
                let periode = $('#filterPeriode').val();
                $('.periode-field').hide();
                if (periode === 'harian') {
                    $('.periode-harian').show();
                } else if (periode === 'rentang') {
                    $('.periode-rentang').show();
                }
            }

            $('#filterPeriode').on('change', function() {
                togglePeriodeFields();
                if ($(this).val() === 'semua' || $(this).val() === 'bulan_ini') {
                    $(this).closest('form').submit();
                }
            });

            togglePeriodeFields();

            @if (session('success'))
                $('#toastNotification').toast('show');
            @endif

            @if (session('error'))
                $('#toastNotification').removeClass('bg-success').addClass('bg-danger');
                $('.toast-header').removeClass('bg-success').addClass('bg-danger');
                $('#toastNotification').toast('show');
            @endif
        });
    </script>
</body>

</html>
