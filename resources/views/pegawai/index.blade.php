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
                            <div class="ml-auto">
                                <a href="{{ route('pegawai.export', request()->query()) }}" class="btn btn-success btn-sm mr-1">
                                    <i class="fas fa-file-excel"></i> Export Excel
                                </a>
                                <button type="button" class="btn btn-info btn-sm mr-1" data-toggle="modal" data-target="#importPegawaiModal">
                                    <i class="fas fa-file-upload"></i> Import Excel
                                </button>
                                <a href="{{ route('pegawai.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Tambah Pegawai
                                </a>
                            </div>
                        </div>

                        <div class="card-body">
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $errors->first() }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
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
                                            <th>Tanggal Lahir</th>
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
                                                <td class="text-nowrap">
                                                    <div class="btn-group" role="group" aria-label="NIP">
                                                        <span class="btn btn-xs btn-info disabled font-weight-bold" style="opacity: 1; cursor: default;">{{ $pegawai->nip }}</span>
                                                        @if (!empty($pegawai->nip))
                                                            <button type="button"
                                                                class="btn btn-xs btn-default copy-text-btn"
                                                                data-copy="{{ $pegawai->nip }}"
                                                                data-default-title="Salin NIP"
                                                                title="Salin NIP">
                                                                <i class="far fa-copy"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="text-nowrap">
                                                    @if ($pegawai->tanggal_lahir)
                                                        <div class="btn-group" role="group" aria-label="Tanggal Lahir">
                                                            <span class="btn btn-xs btn-light border disabled text-dark" style="opacity: 1; cursor: default;">
                                                                {{ $pegawai->tanggal_lahir->format('d M Y') }}
                                                            </span>
                                                            <button type="button"
                                                                class="btn btn-xs btn-default copy-text-btn"
                                                                data-copy="{{ $pegawai->tanggal_lahir->format('dmY') }}"
                                                                data-default-title="Salin Tanggal Lahir ({{ $pegawai->tanggal_lahir->format('dmY') }})"
                                                                title="Salin Tanggal Lahir ({{ $pegawai->tanggal_lahir->format('dmY') }})">
                                                                <i class="far fa-copy"></i>
                                                            </button>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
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
                                                <td class="text-center text-nowrap">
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

    <!-- Import Excel Modal -->
    <div class="modal fade" id="importPegawaiModal" tabindex="-1" aria-labelledby="importPegawaiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <form id="importPegawaiForm" action="{{ route('pegawai.import') }}" data-preview-url="{{ route('pegawai.import-preview') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-navy text-white">
                        <h5 class="modal-title" id="importPegawaiModalLabel">
                            <i class="fas fa-file-excel mr-1"></i> Import / Update Data Pegawai (Excel)
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info mb-3">
                            <strong>Panduan Import &amp; Update Massal:</strong>
                            <ol class="mb-0 pl-3 mt-1">
                                <li>Klik <strong>Export Excel</strong> untuk mengunduh data pegawai saat ini (beserta sheet <em>Referensi Master</em>).</li>
                                <li>Edit data pegawai langsung di Excel. <strong>Jangan ubah kolom <code>id</code></strong> agar data pegawai yang bersangkutan diperbarui/ditimpa saat di-import ulang (kosongkan <code>id</code> untuk menambah pegawai baru).</li>
                                <li>Pilih file `.xlsx` / `.xls` / `.csv` di bawah untuk melihat <strong>Preview Perubahan</strong> sebelum menyimpan.</li>
                            </ol>
                        </div>
                        <div class="form-group">
                            <label for="importPegawaiFile">File Excel (.xlsx / .xls / .csv) <span class="text-danger">*</span></label>
                            <div id="importDropzone" class="border p-4 text-center bg-light" style="border-style: dashed !important; border-width: 2px !important; cursor: pointer;">
                                <input type="file" name="file" id="importPegawaiFile" class="d-none" accept=".xlsx,.xls,.csv" required>
                                <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2" aria-hidden="true"></i>
                                <p class="mb-1 font-weight-bold" id="importDropzoneTitle">Tarik &amp; lepas file Excel di sini, atau klik untuk memilih file</p>
                                <small class="text-muted d-block" id="importSelectedFileName">Format: .xlsx, .xls, .csv (maks. 10MB) — Preview tampil otomatis.</small>
                            </div>
                        </div>

                        <div id="importPreviewStatus" class="alert alert-secondary mb-2" hidden>
                            <i class="fas fa-spinner fa-spin mr-1"></i> Membaca dan memvalidasi isi file Excel...
                        </div>
                        <div id="importPreviewError" class="alert alert-danger mb-2" role="alert" hidden></div>

                        <div id="importPreviewContainer" hidden>
                            <div class="d-flex flex-wrap align-items-center mb-2" style="gap: 8px;">
                                <span class="badge badge-secondary p-2">Total Baris: <strong id="previewCountTotal">0</strong></span>
                                <span class="badge badge-info p-2">Akan Diperbarui: <strong id="previewCountUpdate">0</strong></span>
                                <span class="badge badge-success p-2">Data Baru: <strong id="previewCountCreate">0</strong></span>
                                <span class="badge badge-danger p-2">Error: <strong id="previewCountError">0</strong></span>
                            </div>
                            <div class="table-responsive" style="max-height: 360px;">
                                <table class="table table-bordered table-sm table-striped mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="text-center">Baris</th>
                                            <th class="text-center">Aksi</th>
                                            <th>NIP</th>
                                            <th>NIK</th>
                                            <th>Nama Lengkap</th>
                                            <th>Jabatan / Divisi</th>
                                            <th>Status / Kontrak</th>
                                            <th>Detail Perubahan / Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="importPreviewBody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="{{ route('pegawai.export', request()->query()) }}" class="btn btn-success mr-auto">
                            <i class="fas fa-download mr-1"></i> Export Data Saat Ini
                        </a>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" id="confirmImportPegawaiBtn" class="btn btn-primary" disabled>
                            <i class="fas fa-upload mr-1"></i> Konfirmasi &amp; Import
                        </button>
                    </div>
                </div>
            </form>
        </div>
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
            const table = $('#pegawaiTable').DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "stateSave": true,
                "stateDuration": -1,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
                },
                "initComplete": function() {
                    const api = this.api();
                    const info = api.page.info();
                    if (info.pages > 0 && info.page >= info.pages) {
                        api.page(info.pages - 1).draw('page');
                    }
                }
            });

            $(document).on('click', '.delete-btn', function() {
                let id = $(this).data('id');
                let url = "{{ route('pegawai.destroy', ':id') }}";
                url = url.replace(':id', id);
                $('#deleteForm').attr('action', url);
            });

            $(document).on('click', '.copy-text-btn', function() {
                const btn = $(this);
                const text = String(btn.data('copy') || '');
                const defaultTitle = btn.data('default-title') || 'Salin';
                if (!text) return;

                const onCopied = () => {
                    const icon = btn.find('i');
                    btn.removeClass('btn-default').addClass('btn-success').attr('title', 'Tersalin!');
                    icon.removeClass('far fa-copy').addClass('fas fa-check');
                    setTimeout(() => {
                        btn.removeClass('btn-success').addClass('btn-default').attr('title', defaultTitle);
                        icon.removeClass('fas fa-check').addClass('far fa-copy');
                    }, 1500);
                };

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(onCopied);
                } else {
                    const temp = $('<textarea>');
                    $('body').append(temp);
                    temp.val(text).select();
                    document.execCommand('copy');
                    temp.remove();
                    onCopied();
                }
            });
        });
    </script>
    <script src="{{ asset('js/pegawai-import.js') }}?v={{ filemtime(public_path('js/pegawai-import.js')) }}" defer></script>
</body>

</html>
