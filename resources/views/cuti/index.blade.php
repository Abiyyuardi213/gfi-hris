<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Data Cuti</title>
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
                            <h1>Data Cuti Pegawai</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">List Pengajuan Cuti</h3>
                            <div class="ml-auto">
                                @if (strtolower(Auth::user()->role->role_name ?? '') == 'pegawai')
                                    <a href="{{ route('cuti.create') }}" class="btn btn-sm btn-primary rounded-0">
                                        <i class="fas fa-plus"></i> Ajukan Cuti
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            @php
                                $filterRoute = $isAdmin ? route('admin.cuti.index') : route('cuti.index');
                                $hasActiveFilter = $jenisCutiId !== '' || $status !== '' || $tanggalDari !== '' || $tanggalSampai !== '' || $divisiId !== '' || $q !== '';
                            @endphp
                            <form method="GET" action="{{ $filterRoute }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterJenisCuti" class="mb-1 small font-weight-bold">Jenis Cuti</label>
                                        <select name="jenis_cuti_id" id="filterJenisCuti" class="form-control form-control-sm rounded-0">
                                            <option value="">Semua Jenis</option>
                                            @foreach ($jenisCutis as $jc)
                                                <option value="{{ $jc->id }}" {{ $jenisCutiId == $jc->id ? 'selected' : '' }}>
                                                    {{ $jc->nama_jenis }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterStatus" class="mb-1 small font-weight-bold">Status</label>
                                        <select name="status" id="filterStatus" class="form-control form-control-sm rounded-0">
                                            <option value="">Semua Status</option>
                                            <option value="Menunggu" {{ $status === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                            <option value="Disetujui" {{ $status === 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                                            <option value="Ditolak" {{ $status === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterTanggalDari" class="mb-1 small font-weight-bold">Dari Tanggal</label>
                                        <input type="date" name="tanggal_dari" id="filterTanggalDari" class="form-control form-control-sm rounded-0"
                                            value="{{ $tanggalDari }}">
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterTanggalSampai" class="mb-1 small font-weight-bold">Sampai Tanggal</label>
                                        <input type="date" name="tanggal_sampai" id="filterTanggalSampai" class="form-control form-control-sm rounded-0"
                                            value="{{ $tanggalSampai }}">
                                    </div>
                                    @if ($isAdmin)
                                        <div class="col-md-2 col-sm-6 mb-2">
                                            <label for="filterDivisi" class="mb-1 small font-weight-bold">Divisi</label>
                                            <select name="divisi_id" id="filterDivisi" class="form-control form-control-sm rounded-0">
                                                <option value="">Semua Divisi</option>
                                                @foreach ($divisis as $divisi)
                                                    <option value="{{ $divisi->id }}" {{ $divisiId == $divisi->id ? 'selected' : '' }}>
                                                        {{ $divisi->nama_divisi }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterQ" class="mb-1 small font-weight-bold">Cari</label>
                                        <input type="text" name="q" id="filterQ" class="form-control form-control-sm rounded-0"
                                            value="{{ $q }}" placeholder="{{ $isAdmin ? 'Nama, NIP, keterangan...' : 'Keterangan cuti...' }}">
                                    </div>
                                    <div class="col-md-2 col-sm-12 mb-2 d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm rounded-0 mr-1 flex-fill">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        @if ($hasActiveFilter)
                                            <a href="{{ $filterRoute }}" class="btn btn-secondary btn-sm rounded-0" title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table id="cutiTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th width="45">No</th>
                                            <th>Nama Pegawai</th>
                                            <th>Jenis Cuti</th>
                                            <th>Tanggal Mulai</th>
                                            <th>Tanggal Selesai</th>
                                            <th>Lama</th>
                                            <th>Sisa Cuti</th>
                                            <th>Keterangan</th>
                                            <th>Status</th>
                                            <th width="130">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cutis as $index => $cuti)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    {{ $cuti->pegawai->nama_lengkap ?? '-' }}
                                                    @if (!empty($cuti->pegawai->nip))
                                                        <small class="d-block text-muted">{{ $cuti->pegawai->nip }}</small>
                                                    @endif
                                                </td>
                                                <td>{{ $cuti->jenisCuti->nama_jenis ?? '-' }}</td>
                                                <td class="text-nowrap">{{ $cuti->tanggal_mulai->format('d M Y') }}</td>
                                                <td class="text-nowrap">{{ $cuti->tanggal_selesai->format('d M Y') }}</td>
                                                <td class="text-nowrap"><span class="badge badge-info rounded-0">{{ $cuti->lama_hari }} Hari</span></td>
                                                <td class="text-nowrap">{{ $cuti->pegawai->sisa_cuti ?? 0 }} Hari</td>
                                                <td>
                                                    {{ $cuti->keterangan }}
                                                    @if ($cuti->status === 'Ditolak' && !empty($cuti->catatan_approval))
                                                        <small class="d-block text-danger mt-1">
                                                            <i class="fas fa-comment-alt mr-1"></i>Alasan: {{ $cuti->catatan_approval }}
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($cuti->status == 'Menunggu')
                                                        <span class="badge badge-warning rounded-0">Menunggu</span>
                                                    @elseif($cuti->status == 'Disetujui')
                                                        <span class="badge badge-success rounded-0">Disetujui</span>
                                                    @elseif($cuti->status == 'Ditolak')
                                                        <span class="badge badge-danger rounded-0">Ditolak</span>
                                                    @endif
                                                </td>
                                                <td class="text-nowrap">
                                                    @if ($isAdmin && $cuti->status == 'Menunggu')
                                                        <form action="{{ route('cuti.approve', $cuti->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success rounded-0"
                                                                title="Setujui"><i class="fas fa-check"></i></button>
                                                        </form>
                                                        <button type="button"
                                                            class="btn btn-sm btn-danger rounded-0 btn-reject-cuti"
                                                            title="Tolak"
                                                            data-toggle="modal"
                                                            data-target="#modalRejectCuti"
                                                            data-url="{{ route('cuti.reject', $cuti->id) }}"
                                                            data-nama="{{ $cuti->pegawai->nama_lengkap ?? '-' }}"
                                                            data-tanggal="{{ $cuti->tanggal_mulai->format('d M Y') }} s/d {{ $cuti->tanggal_selesai->format('d M Y') }}">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    @endif

                                                    @if (
                                                        $cuti->status == 'Menunggu' &&
                                                            (strtolower(Auth::user()->role->role_name ?? '') == 'pegawai' || $isAdmin))
                                                        <form action="{{ route('cuti.destroy', $cuti->id) }}"
                                                            method="POST" class="d-inline"
                                                            onsubmit="return confirm('Yakin hapus pengajuan ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-sm btn-outline-danger rounded-0"
                                                                title="Hapus"><i class="fas fa-trash"></i></button>
                                                        </form>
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

        <!-- Modal Tolak Cuti -->
        <div class="modal fade" id="modalRejectCuti" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-0">
                    <div class="modal-header bg-danger text-white rounded-0">
                        <h5 class="modal-title"><i class="fas fa-times-circle mr-1"></i> Tolak Pengajuan Cuti</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form id="rejectCutiForm" method="POST">
                        @csrf
                        <div class="modal-body">
                            <p class="mb-2">
                                Tolak pengajuan cuti <strong id="rejectCutiNama">-</strong> (<span id="rejectCutiTanggal">-</span>)?
                            </p>
                            <div class="form-group mb-0">
                                <label class="font-weight-bold">Alasan Penolakan</label>
                                <textarea name="catatan_approval" class="form-control rounded-0" rows="3"
                                    placeholder="Tuliskan alasan penolakan..." required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer rounded-0">
                            <button type="button" class="btn btn-secondary rounded-0" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger rounded-0">
                                <i class="fas fa-times mr-1"></i> Tolak Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @include('include.footerSistem')
        @include('services.ToastModal')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(function() {
            $('#cutiTable').DataTable({
                "responsive": true,
                "autoWidth": false,
                "stateSave": true,
                "stateDuration": -1
            });

            $(document).on('click', '.btn-reject-cuti', function() {
                $('#rejectCutiForm').attr('action', $(this).data('url'));
                $('#rejectCutiNama').text($(this).data('nama'));
                $('#rejectCutiTanggal').text($(this).data('tanggal'));
            });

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
