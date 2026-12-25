<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Jabatan</title>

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

        .highlight-row {
            background-color: rgba(40, 167, 69, 0.2) !important;
            transition: background-color 2s ease;
        }
    </style>

</head>

<body class="hold-transition layout-top-nav hris-admin-layout">
    <div class="wrapper">

        @include('include.navbarSistem')
        <div class="content-wrapper">

            <div class="content-header">
                <div class="container-fluid">
                    <h1 class="m-0">Manajemen Jabatan</h1>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Daftar Jabatan</h3>
                            <button type="button"  class="btn btn-primary btn-sm ml-auto master-modal-trigger" data-toggle="modal" data-target="#masterDataModal" data-template-id="jabatan-create-template" data-url="{{ route('jabatan.create') }}" data-title="Tambah Jabatan">
                                <i class="fas fa-plus"></i> Tambah Jabatan
                            </button>
                        </div>

                        <div class="card-body">
                            <form method="GET" action="{{ route('jabatan.index') }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterDivisi" class="mb-1 small font-weight-bold">Divisi</label>
                                        <select name="divisi_id" id="filterDivisi" class="form-control form-control-sm">
                                            <option value="">Semua Divisi</option>
                                            @foreach ($allDivisis as $divisiOption)
                                                <option value="{{ $divisiOption->id }}" {{ ($divisiId ?? '') === (string) $divisiOption->id ? 'selected' : '' }}>
                                                    {{ $divisiOption->nama_divisi }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterTipeGaji" class="mb-1 small font-weight-bold">Tipe Gaji</label>
                                        <select name="tipe_gaji" id="filterTipeGaji" class="form-control form-control-sm">
                                            <option value="">Semua Tipe</option>
                                            <option value="harian" {{ ($tipeGaji ?? '') === 'harian' ? 'selected' : '' }}>Harian</option>
                                            <option value="bulanan" {{ ($tipeGaji ?? '') === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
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
                                    <div class="col-md-3 col-sm-8 mb-2">
                                        <label for="filterQ" class="mb-1 small font-weight-bold">Cari Jabatan</label>
                                        <input type="text" name="q" id="filterQ" class="form-control form-control-sm"
                                            value="{{ $q ?? '' }}" placeholder="Kode, nama jabatan, atau deskripsi...">
                                    </div>
                                    <div class="col-md-2 col-sm-4 mb-2 d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm mr-1 flex-fill">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        @if (($divisiId ?? '') !== '' || ($tipeGaji ?? '') !== '' || ($status ?? '') !== '' || ($q ?? '') !== '')
                                            <a href="{{ route('jabatan.index') }}" class="btn btn-secondary btn-sm" title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table id="jabatanTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Jabatan</th>
                                            <th>Nama Jabatan</th>
                                            <th>Tipe Gaji</th>
                                            <th>Nominal Gaji</th>
                                            <th>Divisi</th>
                                            <th>Status</th>
                                            <th width="180">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($jabatans as $index => $jabatan)
                                            <tr id="row-{{ $jabatan->id }}">

                                                <td>{{ $index + 1 }}</td>
                                                <td><strong>{{ $jabatan->kode_jabatan }}</strong></td>
                                                <td>{{ $jabatan->nama_jabatan }}</td>
                                                <td>
                                                    @if ($jabatan->isBulanan())
                                                        <span class="badge badge-primary">Bulanan</span>
                                                    @else
                                                        <span class="badge badge-info">Harian</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($jabatan->isBulanan())
                                                        Rp {{ number_format($jabatan->gaji_per_bulan ?? 0, 0, ',', '.') }} <small class="text-muted">/ bln</small>
                                                    @else
                                                        Rp {{ number_format($jabatan->gaji_per_hari ?? 0, 0, ',', '.') }} <small class="text-muted">/ hari</small>
                                                    @endif
                                                </td>
                                                <td>{{ $jabatan->divisi->nama_divisi }}</td>
                                                <td class="text-center">
                                                    <input type="checkbox" class="toggle-status"
                                                        data-id="{{ $jabatan->id }}"
                                                        {{ $jabatan->status ? 'checked' : '' }}>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button"
                                                        class="btn btn-secondary btn-sm master-modal-trigger" data-toggle="modal" data-target="#masterDataModal" data-template-id="jabatan-detail-template-{{ $jabatan->id }}" data-url="{{ route('jabatan.show', $jabatan->id) }}" data-title="Detail Jabatan">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button type="button"
                                                        class="btn btn-info btn-sm master-modal-trigger" data-toggle="modal" data-target="#masterDataModal" data-template-id="jabatan-edit-template-{{ $jabatan->id }}" data-url="{{ route('jabatan.edit', $jabatan->id) }}" data-title="Edit Jabatan">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        onclick="confirmDelete('{{ $jabatan->id }}')" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                    <form id="delete-form-{{ $jabatan->id }}"
                                                        action="{{ route('jabatan.destroy', $jabatan->id) }}"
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

        <template id="jabatan-create-template">
            @include('jabatan.create-form', ['divisis' => $divisis])
        </template>
        @foreach ($jabatans as $jabatan)
            <template id="jabatan-detail-template-{{ $jabatan->id }}">
                @include('jabatan.detail-content', ['jabatan' => $jabatan])
            </template>
            <template id="jabatan-edit-template-{{ $jabatan->id }}">
                @include('jabatan.edit-form', ['jabatan' => $jabatan, 'divisis' => $divisis])
            </template>
        @endforeach
        @include('include.masterDataModal')
        @include('include.footerSistem')
    </div>





    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>

    @include('services.ToastModal')
    @include('services.LogoutModal')

    <script>
        $(function() {
            var table = $('#jabatanTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                responsive: true,
                stateSave: true // Menjaga pagination tetap di halaman yang sama
            });

            // Logika untuk highlight dan focus ke data baru/update
            @if (session('target_id'))
                var targetId = "{{ session('target_id') }}";
                var row = table.row('#row-' + targetId);

                if (row.length) {
                    // Cari index baris di dalam urutan data DataTable saat ini
                    var rowIdx = row.index();
                    // Hitung halaman tempat baris tersebut berada
                    var pageLen = table.page.len();
                    var pageIdx = Math.floor(rowIdx / pageLen);

                    // Pindah ke halaman tersebut
                    table.page(pageIdx).draw(false);

                    // Highlight baris
                    var $rowElement = $('#row-' + targetId);
                    $rowElement.addClass('highlight-row');

                    // Scroll ke baris tersebut
                    $('html, body').animate({
                        scrollTop: $rowElement.offset().top - 100
                    }, 500);

                    // Hilangkan highlight setelah beberapa detik
                    setTimeout(function() {
                        $rowElement.removeClass('highlight-row');
                    }, 3000);
                }
            @endif


            $(document).on('change', '.toggle-status', function() {
                let id = $(this).data('id');

                $.post("{{ url('admin/jabatan') }}/" + id + "/toggle-status", {
                    _token: "{{ csrf_token() }}"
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
                text: "Apakah Anda yakin ingin menghapus jabatan ini? Tindakan ini tidak dapat dibatalkan.",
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
