<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Kantor</title>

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
            background: white;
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
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css">
    <style>
        #kantorModal .select2-container { display: block; width: 100% !important; }
        #kantorModal .select2-container--default .select2-selection--single {
            height: calc(2.25rem + 2px);
            border: 1px solid #ced4da;
            border-radius: .25rem;
        }
        #kantorModal .select2-container--default .select2-selection--single .select2-selection__rendered {
            padding: .375rem 2rem .375rem .75rem;
            line-height: 1.5;
            color: #495057;
        }
        #kantorModal .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 0;
            right: .375rem;
            height: 100%;
        }
        #kantorModal .select2-container--focus .select2-selection--single,
        #kantorModal .select2-container--open .select2-selection--single { border-color: #80bdff; }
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
                            <h1 class="m-0">Manajemen Kantor</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Daftar Kantor</h3>
                            <button type="button" class="btn btn-primary btn-sm ml-auto kantor-modal-trigger" data-toggle="modal" data-target="#kantorModal" data-template-id="kantor-create-template" data-url="{{ route('kantor.create') }}" data-title="Tambah Kantor">
                                <i class="fas fa-plus"></i> Tambah Kantor
                            </button>
                        </div>

                        <div class="card-body">
                            <form method="GET" action="{{ route('kantor.index') }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterTipe" class="mb-1 small font-weight-bold">Tipe Kantor</label>
                                        <select name="tipe_kantor" id="filterTipe" class="form-control form-control-sm">
                                            <option value="">Semua Tipe</option>
                                            <option value="Pusat" {{ ($tipe ?? '') === 'Pusat' ? 'selected' : '' }}>Pusat</option>
                                            <option value="Cabang" {{ ($tipe ?? '') === 'Cabang' ? 'selected' : '' }}>Cabang</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterKota" class="mb-1 small font-weight-bold">Kota</label>
                                        <select name="kota_id" id="filterKota" class="form-control form-control-sm">
                                            <option value="">Semua Kota</option>
                                            @foreach ($kotas as $kotaOption)
                                                <option value="{{ $kotaOption->id }}" {{ ($kotaId ?? '') === (string) $kotaOption->id ? 'selected' : '' }}>
                                                    {{ $kotaOption->kota }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterStatus" class="mb-1 small font-weight-bold">Status</label>
                                        <select name="status" id="filterStatus" class="form-control form-control-sm">
                                            <option value="">Semua Status</option>
                                            <option value="1" {{ ($status ?? '') === '1' ? 'selected' : '' }}>Aktif</option>
                                            <option value="0" {{ ($status ?? '') === '0' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterQ" class="mb-1 small font-weight-bold">Cari Kantor</label>
                                        <input type="text" name="q" id="filterQ" class="form-control form-control-sm"
                                            value="{{ $q ?? '' }}" placeholder="Kode, nama, alamat...">
                                    </div>
                                    <div class="col-md-2 col-sm-12 mb-2 d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm mr-1 flex-fill">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        @if (($tipe ?? '') !== '' || ($kotaId ?? '') !== '' || ($status ?? '') !== '' || ($q ?? '') !== '')
                                            <a href="{{ route('kantor.index') }}" class="btn btn-secondary btn-sm" title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table id="kantorTable" class="table table-bordered table-striped text-sm">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode</th>
                                            <th>Nama Kantor</th>
                                            <th>Tipe</th>
                                            <th>Kota</th>
                                            <th>Telp / Email</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kantors as $index => $kantor)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <span class="badge badge-secondary">
                                                        {{ $kantor->kode_kantor }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <strong>{{ $kantor->nama_kantor }}</strong><br>
                                                    <small
                                                        class="text-muted">{{ Str::limit($kantor->alamat, 30) }}</small>
                                                </td>
                                                <td>
                                                    @if ($kantor->tipe_kantor == 'Pusat')
                                                        <span class="badge badge-primary">Pusat</span>
                                                    @else
                                                        <span class="badge badge-info">Cabang</span>
                                                    @endif
                                                </td>
                                                <td>{{ $kantor->kota->kota ?? '-' }}</td>
                                                <td>
                                                    <div><i class="fas fa-phone mr-1 text-muted"></i>
                                                        {{ $kantor->no_telp ?? '-' }}</div>
                                                    <div><i class="fas fa-envelope mr-1 text-muted"></i>
                                                        {{ $kantor->email ?? '-' }}</div>
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" class="toggle-status"
                                                        data-kantor-id="{{ $kantor->id }}" data-url="{{ route('kantor.toggleStatus', $kantor->id) }}"
                                                        {{ $kantor->status ? 'checked' : '' }}>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-default btn-xs kantor-modal-trigger" data-toggle="modal" data-target="#kantorModal" data-template-id="kantor-detail-template-{{ $kantor->id }}" data-url="{{ route('kantor.show', $kantor->id) }}" data-title="Detail Kantor" aria-label="Detail Kantor {{ $kantor->nama_kantor }}">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-info btn-xs kantor-modal-trigger" data-toggle="modal" data-target="#kantorModal" data-template-id="kantor-edit-template-{{ $kantor->id }}" data-url="{{ route('kantor.edit', $kantor->id) }}" data-title="Edit Kantor" aria-label="Edit Kantor {{ $kantor->nama_kantor }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-xs"
                                                        onclick="confirmDelete('{{ $kantor->id }}')" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                    <form id="delete-form-{{ $kantor->id }}"
                                                        action="{{ route('kantor.destroy', $kantor->id) }}"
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

        <div class="modal fade" id="kantorModal" tabindex="-1" aria-labelledby="kantorModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable"><div class="modal-content">
                <div class="modal-header bg-navy"><h5 class="modal-title" id="kantorModalLabel">Kantor</h5><button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button></div>
                <div class="modal-body" id="kantorModalContent" aria-live="polite"></div>
            </div></div>
        </div>
        <template id="kantor-create-template">
            @include('kantor.create-form', ['kotas' => $kotas])
        </template>
        @foreach ($kantors as $kantor)
            <template id="kantor-detail-template-{{ $kantor->id }}">
                @include('kantor.detail-content', ['kantor' => $kantor])
            </template>
            <template id="kantor-edit-template-{{ $kantor->id }}">
                @include('kantor.edit-form', ['kantor' => $kantor, 'kotas' => $kotas])
            </template>
        @endforeach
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
            $('#kantorTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                responsive: true,
                autoWidth: false
            });



            $(document).on('change', '.toggle-status', function() {
                let id = $(this).data('kantor-id');

                $.post($(this).data('url'), {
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
                text: "Apakah Anda yakin ingin menghapus kantor ini? Tindakan ini tidak dapat dibatalkan.",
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script src="{{ asset('js/kantor-modal.js') }}?v={{ filemtime(public_path('js/kantor-modal.js')) }}" defer></script>
</body>

</html>
