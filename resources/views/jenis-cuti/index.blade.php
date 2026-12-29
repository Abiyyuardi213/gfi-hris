<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Master Jenis Cuti</title>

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
            <div class="content-header">
                <div class="container-fluid">
                    <h1 class="m-0">Master Jenis Cuti</h1>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Daftar Jenis Cuti</h3>
                            <button type="button" class="btn btn-primary btn-sm rounded-0 ml-auto" data-toggle="modal"
                                data-target="#createJenisCutiModal">
                                <i class="fas fa-plus"></i> Tambah Jenis Cuti
                            </button>
                        </div>

                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger rounded-0">
                                    <ul class="mb-0 pl-3">
                                        @foreach ($errors->all() as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="GET" action="{{ route('jenis-cuti.index') }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-5 col-sm-8 mb-2">
                                        <label for="filterQ" class="mb-1 small font-weight-bold">Cari Jenis Cuti</label>
                                        <input type="text" name="q" id="filterQ" class="form-control form-control-sm rounded-0"
                                            value="{{ $q }}" placeholder="Nama jenis cuti...">
                                    </div>
                                    <div class="col-md-2 col-sm-4 mb-2 d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm rounded-0 mr-1 flex-fill">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        @if ($q !== '')
                                            <a href="{{ route('jenis-cuti.index') }}" class="btn btn-secondary btn-sm rounded-0"
                                                title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table id="jenisCutiTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th width="50">No</th>
                                            <th>Nama Jenis Cuti</th>
                                            <th width="160">Kuota Default</th>
                                            <th width="140">Total Pengajuan</th>
                                            <th width="110" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($jenisCutis as $index => $jc)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td><strong>{{ $jc->nama_jenis }}</strong></td>
                                                <td>
                                                    @if ((int) $jc->kuota > 0)
                                                        <span class="badge badge-info rounded-0">{{ $jc->kuota }} hari</span>
                                                    @else
                                                        <span class="badge badge-secondary rounded-0">0 hari (Unpaid / Sesuai Kebijakan)</span>
                                                    @endif
                                                </td>
                                                <td>{{ ($jc->cutis_count ?? 0) + ($jc->pengajuan_izins_count ?? 0) }} pengajuan</td>
                                                <td class="text-center text-nowrap">
                                                    <button type="button"
                                                        class="btn btn-info btn-sm rounded-0 edit-btn"
                                                        title="Edit"
                                                        data-toggle="modal"
                                                        data-target="#editJenisCutiModal"
                                                        data-url="{{ route('jenis-cuti.update', $jc->id) }}"
                                                        data-nama="{{ $jc->nama_jenis }}"
                                                        data-kuota="{{ $jc->kuota }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button"
                                                        class="btn btn-danger btn-sm rounded-0 delete-btn"
                                                        title="Hapus"
                                                        data-toggle="modal"
                                                        data-target="#deleteJenisCutiModal"
                                                        data-url="{{ route('jenis-cuti.destroy', $jc->id) }}"
                                                        data-nama="{{ $jc->nama_jenis }}">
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

    <!-- Modal Create -->
    <div class="modal fade" id="createJenisCutiModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0">
                <div class="modal-header bg-navy text-white rounded-0">
                    <h5 class="modal-title"><i class="fas fa-plus-circle mr-1"></i> Tambah Jenis Cuti</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('jenis-cuti.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Jenis Cuti</label>
                            <input type="text" name="nama_jenis" class="form-control rounded-0"
                                placeholder="Contoh: Cuti Tahunan" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold">Kuota Default (Hari)</label>
                            <input type="number" name="kuota" class="form-control rounded-0" min="0" max="365"
                                value="12" required>
                            <small class="text-muted">Isi 0 jika tidak memiliki kuota tetap (misal Unpaid Leave).</small>
                        </div>
                    </div>
                    <div class="modal-footer rounded-0">
                        <button type="button" class="btn btn-secondary rounded-0" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-0">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editJenisCutiModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0">
                <div class="modal-header bg-navy text-white rounded-0">
                    <h5 class="modal-title"><i class="fas fa-edit mr-1"></i> Edit Jenis Cuti</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <form id="editJenisCutiForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Jenis Cuti</label>
                            <input type="text" name="nama_jenis" id="editNamaJenis" class="form-control rounded-0" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold">Kuota Default (Hari)</label>
                            <input type="number" name="kuota" id="editKuota" class="form-control rounded-0" min="0" max="365" required>
                        </div>
                    </div>
                    <div class="modal-footer rounded-0">
                        <button type="button" class="btn btn-secondary rounded-0" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-0">
                            <i class="fas fa-save mr-1"></i> Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Delete -->
    <div class="modal fade" id="deleteJenisCutiModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0">
                <div class="modal-header bg-danger text-white rounded-0">
                    <h5 class="modal-title"><i class="fas fa-exclamation-triangle mr-1"></i> Konfirmasi Hapus</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <form id="deleteJenisCutiForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus jenis cuti <strong id="deleteNamaJenis">-</strong>?
                    </div>
                    <div class="modal-footer rounded-0">
                        <button type="button" class="btn btn-secondary rounded-0" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger rounded-0">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('services.ToastModal')
    @include('services.LogoutModal')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(function() {
            $('#jenisCutiTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                responsive: true,
                stateSave: true,
                stateDuration: -1
            });

            $(document).on('click', '.edit-btn', function() {
                $('#editJenisCutiForm').attr('action', $(this).data('url'));
                $('#editNamaJenis').val($(this).data('nama'));
                $('#editKuota').val($(this).data('kuota'));
            });

            $(document).on('click', '.delete-btn', function() {
                $('#deleteJenisCutiForm').attr('action', $(this).data('url'));
                $('#deleteNamaJenis').text($(this).data('nama'));
            });
        });
    </script>
</body>

</html>
