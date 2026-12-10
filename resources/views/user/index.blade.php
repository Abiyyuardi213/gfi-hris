<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - User</title>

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
                            <h1 class="m-0">Manajemen User</h1>
                        </div>
                    </div>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Daftar User</h3>
                            <button type="button" class="btn btn-primary btn-sm ml-auto create-user-btn" data-toggle="modal" data-target="#userFormModal" data-url="{{ route('user.store') }}">
                                <i class="fas fa-plus"></i> Tambah User
                            </button>
                        </div>

                        <div class="card-body">
                            <form method="GET" action="{{ route('user.index') }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterRole" class="mb-1 small font-weight-bold">Peran / Role</label>
                                        <select name="role_id" id="filterRole" class="form-control form-control-sm">
                                            <option value="">Semua Peran</option>
                                            @foreach ($roles as $roleOption)
                                                <option value="{{ $roleOption->id }}" {{ ($roleId ?? '') === (string) $roleOption->id ? 'selected' : '' }}>
                                                    {{ $roleOption->role_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterStatus" class="mb-1 small font-weight-bold">Status Akun</label>
                                        <select name="status" id="filterStatus" class="form-control form-control-sm">
                                            <option value="">Semua Status</option>
                                            <option value="1" {{ ($status ?? '') === '1' ? 'selected' : '' }}>Aktif</option>
                                            <option value="0" {{ ($status ?? '') === '0' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterProfil" class="mb-1 small font-weight-bold">Keterkaitan Profil</label>
                                        <select name="profil" id="filterProfil" class="form-control form-control-sm">
                                            <option value="">Semua User</option>
                                            <option value="pegawai" {{ ($profil ?? '') === 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                                            <option value="kandidat" {{ ($profil ?? '') === 'kandidat' ? 'selected' : '' }}>Kandidat</option>
                                            <option value="tanpa_profil" {{ ($profil ?? '') === 'tanpa_profil' ? 'selected' : '' }}>Tanpa Profil</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterQ" class="mb-1 small font-weight-bold">Cari Nama / Email</label>
                                        <input type="text" name="q" id="filterQ" class="form-control form-control-sm"
                                            value="{{ $q ?? '' }}" placeholder="Nama atau email user...">
                                    </div>
                                    <div class="col-md-2 col-sm-12 mb-2 d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm mr-1 flex-fill">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        @if (($roleId ?? '') !== '' || ($status ?? '') !== '' || ($profil ?? '') !== '' || ($q ?? '') !== '')
                                            <a href="{{ route('user.index') }}" class="btn btn-secondary btn-sm" title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table id="userTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Profil</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $index => $user)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->role->role_name ?? '-' }}</td>
                                                <td>
                                                    @if ($user->pegawai_count > 0)
                                                        <span class="badge badge-primary">Pegawai</span>
                                                    @elseif ($user->kandidat_count > 0)
                                                        <span class="badge badge-warning">Kandidat</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" class="toggle-status"
                                                        data-user-id="{{ $user->id }}" data-url="{{ route('user.toggleStatus', $user->id) }}"
                                                        {{ $user->status ? 'checked' : '' }}>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-secondary btn-sm detail-user-btn" data-toggle="modal" data-target="#userDetailModal" data-user-id="{{ $user->id }}" data-url="{{ route('user.show', $user->id) }}" aria-label="Detail pengguna {{ $user->name }}">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-info btn-sm edit-user-btn" data-toggle="modal" data-target="#userFormModal" aria-label="Edit pengguna {{ $user->name }}"
                                                        data-url="{{ route('user.update', $user->id) }}" data-name="{{ $user->name }}" data-email="{{ $user->email }}" data-role-id="{{ $user->role_id }}" data-status="{{ $user->status ? '1' : '0' }}" data-photo="{{ $user->foto ? asset('storage/' . $user->foto) : '' }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-danger btn-sm delete-user-btn"
                                                        data-toggle="modal" data-target="#deleteUserModal"
                                                        data-user-id="{{ $user->id }}" data-url="{{ route('user.destroy', $user->id) }}">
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

    @include('user.form-modal')
    <div class="modal fade" id="userDetailModal" tabindex="-1" aria-labelledby="userDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-navy">
                    <h5 class="modal-title" id="userDetailModalLabel">Detail User</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body" id="userDetailContent" aria-live="polite"></div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button></div>
            </div>
        </div>
    </div>
    @foreach ($users as $user)
        <template id="user-detail-template-{{ $user->id }}">
            @include('user.detail-content', ['user' => $user])
        </template>
    @endforeach
    <!-- Modal Hapus User -->
    <div class="modal fade" id="deleteUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus user ini?
                </div>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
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
            $("#userTable").DataTable({
                paging: true,
                searching: true,
                ordering: true,
                responsive: true,
                lengthChange: false
            });
        });

        $(document).on('click', '.delete-user-btn', function() {
            let userId = $(this).data('user-id');
            $('#deleteForm').attr('action', $(this).data('url'));
        });

        $(document).on('change', '.toggle-status', function() {
            let userId = $(this).data('user-id');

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
    </script>

    @include('include.cropperModal')
    <script src="{{ asset('js/user-modal.js') }}?v={{ filemtime(public_path('js/user-modal.js')) }}" defer></script>
</body>

</html>
