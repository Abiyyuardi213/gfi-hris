<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Peran</title>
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
</head>

<body class="hold-transition layout-top-nav hris-admin-layout">
    <div class="wrapper">
        @include('include.navbarSistem')
        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Manajemen Peran &amp; Hak Akses</h1>
                        </div>
                    </div>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Daftar Peran</h3>
                            <button type="button" class="btn btn-primary btn-sm ml-auto create-role-btn" data-toggle="modal" data-target="#roleFormModal" data-url="{{ route('role.store') }}">
                                <i class="fas fa-plus"></i> Tambah Peran
                            </button>
                        </div>
                        <div class="card-body">
                            @if ($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
                            <form method="GET" action="{{ route('role.index') }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterStatus" class="mb-1 small font-weight-bold">Status Peran</label>
                                        <select name="status" id="filterStatus" class="form-control form-control-sm">
                                            <option value="">Semua Status</option>
                                            <option value="1" {{ ($status ?? '') === '1' ? 'selected' : '' }}>Aktif</option>
                                            <option value="0" {{ ($status ?? '') === '0' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterPenggunaan" class="mb-1 small font-weight-bold">Penggunaan Pengguna</label>
                                        <select name="penggunaan" id="filterPenggunaan" class="form-control form-control-sm">
                                            <option value="">Semua Peran</option>
                                            <option value="digunakan" {{ ($penggunaan ?? '') === 'digunakan' ? 'selected' : '' }}>Digunakan Pengguna</option>
                                            <option value="belum" {{ ($penggunaan ?? '') === 'belum' ? 'selected' : '' }}>Belum Digunakan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 col-sm-8 mb-2">
                                        <label for="filterQ" class="mb-1 small font-weight-bold">Cari Peran / Deskripsi</label>
                                        <input type="text" name="q" id="filterQ" class="form-control form-control-sm"
                                            value="{{ $q ?? '' }}" placeholder="Contoh: Admin, HRD...">
                                    </div>
                                    <div class="col-md-2 col-sm-4 mb-2 d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm mr-1 flex-fill">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        @if (($status ?? '') !== '' || ($penggunaan ?? '') !== '' || ($q ?? '') !== '')
                                            <a href="{{ route('role.index') }}" class="btn btn-secondary btn-sm" title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table id="roleTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Peran</th>
                                            <th>Deskripsi</th>
                                            <th>Hak Akses Modul</th>
                                            <th>Pengguna Terkait</th>
                                            <th>Status Peran</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($roles as $index => $role)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $role->role_name }}</td>
                                                <td>{{ $role->role_description }}</td>
                                                <td>
                                                    @if ($role->isSuperAdmin())
                                                        <span class="badge badge-primary">Akses Penuh</span>
                                                    @else
                                                        <span class="badge badge-info">{{ count($role->getEffectivePermissions()) }} modul</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($role->users_count > 0)
                                                        <span class="badge badge-secondary">{{ $role->users_count }} Pengguna</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" class="toggle-status"
                                                        data-role-id="{{ $role->id }}"
                                                        data-url="{{ route('role.toggleStatus', $role->id) }}"
                                                        @disabled($role->isSuperAdmin() || $role->id === auth()->user()->role_id)
                                                        {{ $role->role_status ? 'checked' : '' }}>
                                                </td>
                                                <td class="text-center text-nowrap">
                                                    <button type="button" class="btn btn-warning btn-sm manage-permissions-btn" data-toggle="modal" data-target="#permissionsModal"
                                                        title="Hak Akses" aria-label="Hak Akses {{ $role->role_name }}"
                                                        data-role-id="{{ $role->id }}" data-name="{{ $role->role_name }}" data-url="{{ route('role.permissions.update', $role->id) }}" data-permissions="{{ json_encode($role->getEffectivePermissions()) }}" data-locked="{{ $role->isSuperAdmin() ? 'true' : 'false' }}"><i class="fas fa-key"></i></button>
                                                    @if (!$role->isSuperAdmin())
                                                    <button type="button" class="btn btn-info btn-sm edit-role-btn" data-toggle="modal" data-target="#roleFormModal"
                                                        title="Edit" aria-label="Edit {{ $role->role_name }}"
                                                        data-role-id="{{ $role->id }}" data-url="{{ route('role.update', $role->id) }}" data-name="{{ $role->role_name }}" data-description="{{ $role->role_description }}" data-status="{{ $role->role_status ? '1' : '0' }}" data-permissions="{{ json_encode($role->getEffectivePermissions()) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-sm delete-role-btn"
                                                        title="Hapus" aria-label="Hapus {{ $role->role_name }}"
                                                        data-toggle="modal" data-target="#deleteRoleModal"
                                                        data-role-id="{{ $role->id }}" data-url="{{ route('role.destroy', $role->id) }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div id="tablePagination"></div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        @include('include.footerSistem')
    </div>

    @include('role.form-modal')
    <div class="modal fade" id="permissionsModal" tabindex="-1" aria-labelledby="permissionsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable"><div class="modal-content">
            <div class="modal-header bg-navy"><h5 class="modal-title" id="permissionsModalLabel"><i class="fas fa-key mr-2"></i>Hak Akses: <span id="permissionRoleName"></span></h5><button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button></div>
            <form id="permissionsForm" method="POST" class="d-flex flex-column" style="min-height:0; overflow:hidden;">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="alert alert-info" id="superAdminPermissionNotice" hidden>Super Admin selalu memiliki akses penuh. Hak akses peran ini dilindungi.</div>
                    @include('role.permission-fields')
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i>Simpan Hak Akses</button></div>
            </form>
        </div></div>
    </div>
    <script id="rolePermissionsMap" type="application/json">@json($roles->mapWithKeys(fn ($role) => [$role->id => $role->getEffectivePermissions()]))</script>
    <script src="{{ asset('js/role-permissions.js') }}?v={{ filemtime(public_path('js/role-permissions.js')) }}" defer></script>
    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteRoleModal" tabindex="-1" aria-labelledby="deleteRoleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteRoleModalLabel"><i class="fas fa-exclamation-triangle"></i>
                        Konfirmasi Hapus</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus peran ini? Tindakan ini tidak dapat dibatalkan.
                </div>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Hapus</button>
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
    {{-- <script src="{{ asset('js/ToastScript.js') }}"></script> --}}
    <script>
        $(document).ready(function() {
            $("#roleTable").DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true
            });
        });

        $(document).ready(function() {
            $(document).on('click', '.delete-role-btn', function() {
                let roleId = $(this).data('role-id');
                let deleteUrl = $(this).data('url');
                $('#deleteForm').attr('action', deleteUrl);
            });
        });

        $(document).ready(function() {
            $(".toggle-status").change(function() {
                let roleId = $(this).data("role-id");
                let status = $(this).prop("checked") ? 1 : 0;

                $.post($(this).data('url'), {
                    _token: '{{ csrf_token() }}',
                    role_status: status
                }, function(res) {
                    if (res.success) {
                        // Use SweetAlert Toast
                        Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.addEventListener('mouseenter', Swal.stopTimer)
                                toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                        }).fire({
                            icon: 'success',
                            title: res.message
                        });
                    } else {
                        Swal.fire('Gagal', 'Gagal memperbarui status.', 'error');
                    }
                }).fail(function() {
                    Swal.fire('Error', 'Terjadi kesalahan dalam mengubah status.', 'error');
                });
            });
        });

        // Legacy Toast Script Removed in favor of services.ToastModal (SweetAlert)
    </script>
</body>

</html>
