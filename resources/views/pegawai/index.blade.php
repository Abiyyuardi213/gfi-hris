<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Data Pegawai</title>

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
            <!-- Header -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Master Data Pegawai</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Daftar Pegawai</h3>
                            <a href="{{ route('pegawai.create') }}" class="btn btn-primary btn-sm ml-auto">
                                <i class="fas fa-plus"></i> Tambah Pegawai
                            </a>
                        </div>

                        <div class="card-body">
                            <form method="GET" action="{{ route('pegawai.index') }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterKantor" class="mb-1 small font-weight-bold">Kantor</label>
                                        <select name="kantor_id" id="filterKantor" class="form-control form-control-sm">
                                            <option value="">Semua Kantor</option>
                                            @foreach ($kantors as $kantorOption)
                                                <option value="{{ $kantorOption->id }}" {{ ($kantorId ?? '') === (string) $kantorOption->id ? 'selected' : '' }}>
                                                    {{ $kantorOption->nama_kantor }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterDivisi" class="mb-1 small font-weight-bold">Divisi</label>
                                        <select name="divisi_id" id="filterDivisi" class="form-control form-control-sm">
                                            <option value="">Semua Divisi</option>
                                            @foreach ($divisis as $divisiOption)
                                                <option value="{{ $divisiOption->id }}" {{ ($divisiId ?? '') === (string) $divisiOption->id ? 'selected' : '' }}>
                                                    {{ $divisiOption->nama_divisi }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterJabatan" class="mb-1 small font-weight-bold">Jabatan</label>
                                        <select name="jabatan_id" id="filterJabatan" class="form-control form-control-sm">
                                            <option value="">Semua Jabatan</option>
                                            @foreach ($jabatans as $jabatanOption)
                                                <option value="{{ $jabatanOption->id }}" {{ ($jabatanId ?? '') === (string) $jabatanOption->id ? 'selected' : '' }}>
                                                    {{ $jabatanOption->nama_jabatan }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterStatus" class="mb-1 small font-weight-bold">Status Pegawai</label>
                                        <select name="status_pegawai_id" id="filterStatus" class="form-control form-control-sm">
                                            <option value="">Semua Status</option>
                                            @foreach ($statusPegawais as $statusOption)
                                                <option value="{{ $statusOption->id }}" {{ ($statusPegawaiId ?? '') === (string) $statusOption->id ? 'selected' : '' }}>
                                                    {{ $statusOption->nama_status }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-8 mb-2">
                                        <label for="filterQ" class="mb-1 small font-weight-bold">Cari Pegawai</label>
                                        <input type="text" name="q" id="filterQ" class="form-control form-control-sm"
                                            value="{{ $q ?? '' }}" placeholder="NIP, NIK, nama...">
                                    </div>
                                    <div class="col-md-2 col-sm-4 mb-2 d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm mr-1 flex-fill">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        @if (($kantorId ?? '') !== '' || ($divisiId ?? '') !== '' || ($jabatanId ?? '') !== '' || ($statusPegawaiId ?? '') !== '' || ($q ?? '') !== '')
                                            <a href="{{ route('pegawai.index') }}" class="btn btn-secondary btn-sm" title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table id="pegawaiTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>NIP</th>
                                            <th>Nama Lengkap</th>
                                            <th>Jabatan</th>
                                            <th>Divisi</th>
                                            <th>Status</th>
                                            <th>Tanggal Masuk</th>
                                            <th>Habis Kontrak</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pegawais as $index => $pegawai)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td><span class="badge badge-info">{{ $pegawai->nip }}</span></td>
                                                <td>{{ $pegawai->nama_lengkap }}</td>
                                                <td>{{ $pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                                                <td>{{ $pegawai->divisi->nama_divisi ?? '-' }}</td>
                                                <td>
                                                    @if ($pegawai->statusPegawai)
                                                        <span
                                                            class="badge badge-success">{{ $pegawai->statusPegawai->nama_status }}</span>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>{{ $pegawai->tanggal_masuk->format('d M Y') }}</td>
                                                <td>
                                                    @if ($pegawai->tanggal_kontrak_habis)
                                                        <span class="badge badge-warning">{{ $pegawai->tanggal_kontrak_habis->format('d M Y') }}</span>
                                                        <small class="d-block text-muted">{{ $pegawai->masa_kontrak }} bln</small>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('pegawai.show', $pegawai->id) }}"
                                                        class="btn btn-secondary btn-sm" title="Lihat">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('pegawai.edit', $pegawai->id) }}"
                                                        class="btn btn-info btn-sm" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button class="btn btn-danger btn-sm delete-btn" data-toggle="modal"
                                                        data-target="#deleteModal" data-id="{{ $pegawai->id }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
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

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus data pegawai ini?
                </div>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('services.ToastModal')
    @include('services.LogoutModal')

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(function() {
            $('#pegawaiTable').DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
                }
            });

            $('.delete-btn').click(function() {
                let id = $(this).data('id');
                let url = "{{ route('pegawai.destroy', ':id') }}";
                url = url.replace(':id', id);
                $('#deleteForm').attr('action', url);
            });
        });
    </script>
</body>

</html>
