<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Data Pengajuan Izin/Sakit</title>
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
                            <h1>Pengajuan Izin / Sakit</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active">Pengajuan Izin</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Pengajuan</h3>
                            @if (strtolower(Auth::user()->role->role_name ?? '') === 'pegawai')
                                <a href="{{ route('pengajuan-izin.create') }}" class="btn btn-primary btn-sm float-right">
                                    <i class="fas fa-plus"></i> Buat Pengajuan
                                </a>
                            @endif
                        </div>
                        <div class="card-body">
                            @php
                                $filterRoute = $isAdmin ? route('admin.pengajuan-izin.index') : route('pengajuan-izin.index');
                                $hasActiveFilter = $jenisIzin !== '' || $statusApproval !== '' || $tanggalDari !== '' || $tanggalSampai !== '' || $bukti !== '' || $divisiId !== '' || $q !== '';
                            @endphp
                            <form method="GET" action="{{ $filterRoute }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterJenisIzin" class="mb-1 small font-weight-bold">Jenis Pengajuan</label>
                                        <select name="jenis_izin" id="filterJenisIzin" class="form-control form-control-sm">
                                            <option value="">Semua Jenis</option>
                                            <option value="Sakit" {{ $jenisIzin === 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                            <option value="Izin" {{ $jenisIzin === 'Izin' ? 'selected' : '' }}>Izin</option>
                                            <option value="Cuti" {{ $jenisIzin === 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterStatusApproval" class="mb-1 small font-weight-bold">Status Approval</label>
                                        <select name="status_approval" id="filterStatusApproval" class="form-control form-control-sm">
                                            <option value="">Semua Status</option>
                                            <option value="Pending" {{ $statusApproval === 'Pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="Disetujui" {{ $statusApproval === 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                                            <option value="Ditolak" {{ $statusApproval === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterTanggalDari" class="mb-1 small font-weight-bold">Dari Tanggal</label>
                                        <input type="date" name="tanggal_dari" id="filterTanggalDari" class="form-control form-control-sm"
                                            value="{{ $tanggalDari }}">
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterTanggalSampai" class="mb-1 small font-weight-bold">Sampai Tanggal</label>
                                        <input type="date" name="tanggal_sampai" id="filterTanggalSampai" class="form-control form-control-sm"
                                            value="{{ $tanggalSampai }}">
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterBukti" class="mb-1 small font-weight-bold">Lampiran Bukti</label>
                                        <select name="bukti" id="filterBukti" class="form-control form-control-sm">
                                            <option value="">Semua</option>
                                            <option value="ada" {{ $bukti === 'ada' ? 'selected' : '' }}>Ada Bukti</option>
                                            <option value="tidak_ada" {{ $bukti === 'tidak_ada' ? 'selected' : '' }}>Tanpa Bukti</option>
                                        </select>
                                    </div>
                                    @if ($isAdmin)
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
                                    @endif
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterQ" class="mb-1 small font-weight-bold">Cari</label>
                                        <input type="text" name="q" id="filterQ" class="form-control form-control-sm"
                                            value="{{ $q }}" placeholder="{{ $isAdmin ? 'Nama pegawai, NIP, atau keterangan...' : 'Cari keterangan / alasan...' }}">
                                    </div>
                                    <div class="col-md-2 col-sm-12 mb-2 d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm mr-1 flex-fill">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        @if ($hasActiveFilter)
                                            <a href="{{ $filterRoute }}" class="btn btn-secondary btn-sm" title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table id="izinTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Pegawai</th>
                                            <th>Jenis</th>
                                            <th>Tanggal</th>
                                            <th>Keterangan</th>
                                            <th>Bukti</th>
                                            <th>Status</th>
                                            <th>Approver</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($izins as $index => $izin)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $izin->pegawai->nama_lengkap }}</td>
                                                <td>
                                                    {{ $izin->jenis_izin }}
                                                    @if ($izin->jenisCuti)
                                                        <small class="d-block text-muted">{{ $izin->jenisCuti->nama_jenis }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($izin->tanggal_mulai)->format('d M Y') }}
                                                    s/d
                                                    {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->format('d M Y') }}
                                                    @php($durasi = $izin->jumlah_hari ?? (\Carbon\Carbon::parse($izin->tanggal_mulai)->diffInDays(\Carbon\Carbon::parse($izin->tanggal_selesai)) + 1))
                                                    <small class="d-block text-muted">{{ $durasi }} hari</small>
                                                </td>
                                                <td>
                                                    {{ $izin->keterangan }}
                                                    @if ($izin->delegasiPegawai || $izin->kontak_darurat)
                                                        <div class="small text-muted mt-1">
                                                            @if ($izin->delegasiPegawai)
                                                                <span><i class="fas fa-user-friends"></i> PIC: {{ $izin->delegasiPegawai->nama_lengkap }}</span>
                                                            @endif
                                                            @if ($izin->kontak_darurat)
                                                                <span class="ml-1"><i class="fas fa-phone-alt"></i> {{ $izin->kontak_darurat }}</span>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($izin->bukti_foto)
                                                        <a href="{{ asset('storage/' . $izin->bukti_foto) }}"
                                                            target="_blank" class="btn btn-xs btn-outline-info">
                                                            <i class="fas fa-image"></i> Lihat
                                                        </a>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($izin->status_approval == 'Pending')
                                                        <span class="badge badge-warning">Pending</span>
                                                    @elseif($izin->status_approval == 'Disetujui')
                                                        <span class="badge badge-success">Disetujui</span>
                                                    @elseif($izin->status_approval == 'Ditolak')
                                                        <span class="badge badge-danger">Ditolak</span>
                                                    @endif
                                                </td>
                                                <td>{{ $izin->approver ? $izin->approver->name : '-' }}</td>
                                                <td>
                                                    @if (Auth::user()->role->isAdminPanelRole())
                                                        @if ($izin->status_approval == 'Pending')
                                                            <form
                                                                action="{{ route('pengajuan-izin.approve', $izin->id) }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-success btn-xs"
                                                                    onclick="return confirm('Setujui pengajuan ini?')">
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                            </form>

                                                            <button class="btn btn-danger btn-xs" data-toggle="modal"
                                                                data-target="#rejectModal{{ $izin->id }}">
                                                                <i class="fas fa-times"></i>
                                                            </button>

                                                            <!-- Modal Reject -->
                                                            <div class="modal fade"
                                                                id="rejectModal{{ $izin->id }}">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <form
                                                                            action="{{ route('pengajuan-izin.reject', $izin->id) }}"
                                                                            method="POST">
                                                                            @csrf
                                                                            <div class="modal-header bg-danger">
                                                                                <h5 class="modal-title text-white">Tolak
                                                                                    Pengajuan</h5>
                                                                                <button type="button" class="close"
                                                                                    data-dismiss="modal">&times;</button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <div class="form-group">
                                                                                    <label>Alasan Penolakan</label>
                                                                                    <textarea name="catatan" class="form-control" required></textarea>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button"
                                                                                    class="btn btn-secondary"
                                                                                    data-dismiss="modal">Batal</button>
                                                                                <button type="submit"
                                                                                    class="btn btn-danger">Tolak</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        @include('include.footerSistem')
    </div>

    @include('services.ToastModal')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(function() {
            @if (session('success'))
                $('#toastNotification').toast('show');
                $('.toast-body').text("{{ session('success') }}");
            @endif

            $('#izinTable').DataTable();
        });
    </script>
</body>

</html>
