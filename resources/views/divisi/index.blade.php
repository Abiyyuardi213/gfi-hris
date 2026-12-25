<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Divisi</title>

    <link rel="icon" type="image/png" href="{{ asset('image/dropcore-icon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600&display=swap"
        rel="stylesheet">

    <style>
        .toggle-status {
            width: 50px;
            height: 24px;
            appearance: none;
            background: #ddd;
            border-radius: 12px;
            position: relative;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .toggle-status:checked {
            background: linear-gradient(90deg, #28a745, #2ecc71);
        }

        .toggle-status::before {
            content: "❌";
            position: absolute;
            top: 3px;
            left: 4px;
            width: 18px;
            height: 18px;
            background: #fff;
            border-radius: 50%;
            transition: transform 0.3s ease;
            text-align: center;
            font-size: 12px;
            line-height: 18px;
        }

        .toggle-status:checked::before {
            content: "✔️";
            transform: translateX(26px);
            color: #28a745;
        }
    </style>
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
                            <h1 class="m-0">Manajemen Divisi</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Daftar Divisi</h3>
                            <button type="button"  class="btn btn-primary btn-sm ml-auto master-modal-trigger" data-toggle="modal" data-target="#masterDataModal" data-template-id="divisi-create-template" data-url="{{ route('divisi.create') }}" data-title="Tambah Divisi">
                                <i class="fas fa-plus"></i> Tambah Divisi
                            </button>
                        </div>

                        <div class="card-body">
                            <form method="GET" action="{{ route('divisi.index') }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterStatus" class="mb-1 small font-weight-bold">Status</label>
                                        <select name="status" id="filterStatus" class="form-control form-control-sm">
                                            <option value="">Semua Status</option>
                                            <option value="1" {{ ($status ?? '') === '1' ? 'selected' : '' }}>Aktif</option>
                                            <option value="0" {{ ($status ?? '') === '0' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                    </div>
                                    <div class="col-md-7 col-sm-6 mb-2">
                                        <label for="filterQ" class="mb-1 small font-weight-bold">Cari Divisi</label>
                                        <input type="text" name="q" id="filterQ" class="form-control form-control-sm"
                                            value="{{ $q ?? '' }}" placeholder="Kode, nama divisi, atau deskripsi...">
                                    </div>
                                    <div class="col-md-2 col-sm-12 mb-2 d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm mr-1 flex-fill">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        @if (($status ?? '') !== '' || ($q ?? '') !== '')
                                            <a href="{{ route('divisi.index') }}" class="btn btn-secondary btn-sm" title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table id="divisiTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Divisi</th>
                                            <th>Nama Divisi</th>
                                            <th>Deskripsi</th>
                                            <th>Jumlah Terkait</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($divisis as $index => $divisi)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <span class="badge badge-secondary">
                                                        {{ $divisi->kode_divisi }}
                                                    </span>
                                                </td>
                                                <td>
                                                    {{ $divisi->nama_divisi }}
                                                </td>
                                                <td>{{ $divisi->deskripsi ?? '-' }}</td>
                                                <td class="text-nowrap">
                                                    <span class="badge badge-info">{{ $divisi->jabatans_count }} Jabatan</span>
                                                    <span class="badge badge-primary">{{ $divisi->pegawais_count }} Pegawai</span>
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" class="toggle-status"
                                                        data-id="{{ $divisi->id }}"
                                                        {{ $divisi->status ? 'checked' : '' }}>
                                                </td>
                                                <td class="text-center">


                                                    <button type="button" class="btn btn-secondary btn-sm master-modal-trigger" data-toggle="modal" data-target="#masterDataModal" data-template-id="divisi-detail-template-{{ $divisi->id }}" data-url="{{ route('divisi.show', $divisi->id) }}" data-title="Detail Divisi" aria-label="Detail Divisi"><i class="fas fa-eye" aria-hidden="true"></i></button>
<button type="button"
                                                        class="btn btn-info btn-sm master-modal-trigger" data-toggle="modal" data-target="#masterDataModal" data-template-id="divisi-edit-template-{{ $divisi->id }}" data-url="{{ route('divisi.edit', $divisi->id) }}" data-title="Edit Divisi">
                                                        <i class="fas fa-edit"></i>
                                                    </button>

                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        onclick="confirmDelete('{{ $divisi->id }}')" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                    <form id="delete-form-{{ $divisi->id }}"
                                                        action="{{ route('divisi.destroy', $divisi->id) }}"
                                                        method="POST" style="display: none;">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>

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

        <template id="divisi-create-template">
            @include('divisi.create-form')
        </template>
        @foreach ($divisis as $divisi)
            <template id="divisi-detail-template-{{ $divisi->id }}">
                @include('divisi.detail-content', ['divisi' => $divisi])
            </template>
            <template id="divisi-edit-template-{{ $divisi->id }}">
                @include('divisi.edit-form', ['divisi' => $divisi])
            </template>
        @endforeach
        @include('include.masterDataModal')
        @include('include.footerSistem')
    </div>





    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>

    @include('services.ToastModal')
    @include('services.LogoutModal')

    <script>
        $(function() {
            $('#divisiTable').DataTable({
                paging: true,
                lengthChange: false,
                searching: true,
                ordering: true,
                info: true,
                responsive: true
            });



            $(document).on('change', '.toggle-status', function() {
                let id = $(this).data('id');

                $.post('{{ url('admin/divisi') }}/' + id + '/toggle-status', {
                    _token: '{{ csrf_token() }}'
                }, function(res) {
                    if (res.success) {
                        Toast.fire({
                            icon: 'success',
                            title: res.message
                        });
                    } else {
                        Toast.fire({
                            icon: 'error',
                            title: res.message
                        });
                    }
                }).fail(function() {
                    Toast.fire({
                        icon: 'error',
                        title: 'Terjadi kesalahan pada server.'
                    });
                });

            });

        });

        function confirmDelete(id) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: "Apakah Anda yakin ingin menghapus divisi ini? Tindakan ini tidak dapat dibatalkan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
<script src="{{ asset('js/master-data-modal.js') }}?v={{ filemtime(public_path('js/master-data-modal.js')) }}" defer></script>
</body>

</html>
