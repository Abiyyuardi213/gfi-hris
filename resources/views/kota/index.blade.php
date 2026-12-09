<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dropcore - Kota</title>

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
        <!-- CONTENT WRAPPER -->
        <div class="content-wrapper">

            <!-- HEADER -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Manajemen Kota</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MAIN CONTENT -->
            <section class="content">
                <div class="container-fluid">

                    <div class="card">

                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Daftar Kota</h3>

                            <div class="ml-auto">
                                <button class="btn btn-success btn-sm mr-2" onclick="syncAPI()">
                                    <i class="fas fa-sync"></i> Sinkronasi API
                                </button>
                                <a href="#" class="btn btn-primary btn-sm" data-toggle="modal"
                                    data-target="#addKotaModal">
                                    <i class="fas fa-plus"></i> Tambah Kota
                                </a>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body">

                            <form method="GET" action="{{ route('kota.index') }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterTipe" class="mb-1 small font-weight-bold">Tipe Wilayah</label>
                                        <select name="tipe" id="filterTipe" class="form-control form-control-sm">
                                            <option value="">Semua Tipe</option>
                                            <option value="Kota" {{ ($tipe ?? '') === 'Kota' ? 'selected' : '' }}>Kota</option>
                                            <option value="Kabupaten" {{ ($tipe ?? '') === 'Kabupaten' ? 'selected' : '' }}>Kabupaten</option>
                                            <option value="kosong" {{ ($tipe ?? '') === 'kosong' ? 'selected' : '' }}>Tanpa Tipe</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterPenggunaan" class="mb-1 small font-weight-bold">Penggunaan Kantor</label>
                                        <select name="penggunaan" id="filterPenggunaan" class="form-control form-control-sm">
                                            <option value="">Semua Status</option>
                                            <option value="digunakan" {{ ($penggunaan ?? '') === 'digunakan' ? 'selected' : '' }}>Digunakan Kantor</option>
                                            <option value="belum" {{ ($penggunaan ?? '') === 'belum' ? 'selected' : '' }}>Belum Digunakan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 col-sm-8 mb-2">
                                        <label for="filterQ" class="mb-1 small font-weight-bold">Cari Nama Kota</label>
                                        <input type="text" name="q" id="filterQ" class="form-control form-control-sm"
                                            value="{{ $q ?? '' }}" placeholder="Contoh: Jakarta, Bandung...">
                                    </div>
                                    <div class="col-md-2 col-sm-4 mb-2 d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm mr-1 flex-fill">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        @if (($tipe ?? '') !== '' || ($penggunaan ?? '') !== '' || ($q ?? '') !== '')
                                            <a href="{{ route('kota.index') }}" class="btn btn-secondary btn-sm" title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table id="kotaTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Kota</th>
                                            <th>Tipe</th>
                                            <th>Kantor Terkait</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kotas as $index => $kota)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $kota->kota }}</td>
                                                <td>{{ $kota->tipe ?? '-' }}</td>
                                                <td>
                                                    @if ($kota->kantors_count > 0)
                                                        <span class="badge badge-info">{{ $kota->kantors_count }} Kantor</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">

                                                    <!-- Edit Button -->
                                                    <button class="btn btn-warning btn-sm edit-kota-btn"
                                                        data-toggle="modal" data-target="#editKotaModal"
                                                        data-id="{{ $kota->id }}" data-kota="{{ $kota->kota }}"
                                                        data-tipe="{{ $kota->tipe }}">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>

                                                    <!-- Delete Button -->
                                                    <button class="btn btn-danger btn-sm delete-kota-btn"
                                                        data-toggle="modal" data-target="#deleteKotaModal"
                                                        data-id="{{ $kota->id }}">
                                                        <i class="fas fa-trash"></i> Hapus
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


    <!-- MODAL DELETE -->
    <div class="modal fade" id="deleteKotaModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus
                        </h5>
                        <button type="button" class="close text-white"
                            data-dismiss="modal"><span>&times;</span></button>
                    </div>

                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus Kota ini?
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>


    <!-- MODAL ADD -->
    <div class="modal fade" id="addKotaModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('kota.store') }}" method="POST">
                @csrf

                <div class="modal-content">

                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Tambah Kota Baru</h5>
                        <button type="button" class="close text-white"
                            data-dismiss="modal"><span>&times;</span></button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label>Nama Kota</label>
                            <input type="text" name="kota" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Tipe</label>
                            <select name="tipe" class="form-control">
                                <option value="">Pilih Tipe (Opsional)</option>
                                <option value="Kota">Kota</option>
                                <option value="Kabupaten">Kabupaten</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                    </div>

                </div>

            </form>
        </div>
    </div>


    <!-- MODAL EDIT -->
    <div class="modal fade" id="editKotaModal" tabindex="-1">
        <div class="modal-dialog modal-lg">

            <form id="editKotaForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-content">

                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Kota</h5>
                        <button type="button" class="close text-white"
                            data-dismiss="modal"><span>&times;</span></button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label>Nama Kota</label>
                            <input type="text" name="kota" id="editKota" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Tipe</label>
                            <select name="tipe" id="editTipe" class="form-control">
                                <option value="">Tidak Ada</option>
                                <option value="Kota">Kota</option>
                                <option value="Kabupaten">Kabupaten</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
                        <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    </div>

                </div>
            </form>

        </div>
    </div>


    @include('services.ToastModal')
    @include('services.LogoutModal')


    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $("#kotaTable").DataTable();

        function syncAPI() {
            Swal.fire({
                title: 'Sinkronasi Data Kota',
                text: 'Mohon tunggu, sedang mengambil data dari API Wilayah Indonesia...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('kota.sync') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: xhr.responseJSON ? xhr.responseJSON.message :
                            'Terjadi kesalahan saat sinkronasi.'
                    });
                }
            });
        }

        $(document).on('click', '.delete-kota-btn', function() {
            let id = $(this).data('id');
            $('#deleteForm').attr('action', "{{ route('kota.index') }}/" + id);
        });

        $(document).ready(function() {
            @if (session('success') || session('error'))
                $('#toastNotification').toast({
                    delay: 3000,
                    autohide: true
                }).toast('show');
            @endif
        });

        $(document).on('click', '.edit-kota-btn', function() {
            let id = $(this).data('id');
            let kota = $(this).data('kota');
            let tipe = $(this).data('tipe');

            $('#editKota').val(kota);
            $('#editTipe').val(tipe);

            $('#editKotaForm').attr('action', "{{ route('kota.index') }}/" + id);
        });
    </script>

</body>

</html>
