<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Master Organisasi</title>
    <link rel="icon" type="image/png" href="{{ asset('image/dropcore-icon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        .org-chart-scroll {
            overflow-x: auto;
            padding: 20px 12px 28px;
            background: #f8f9fb;
            border: 1px solid #dee2e6;
        }
        .org-tree {
            display: inline-block;
            min-width: 100%;
            text-align: center;
        }
        .org-tree ul {
            padding-top: 22px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            margin: 0;
            padding-left: 0;
        }
        .org-tree li {
            list-style-type: none;
            text-align: center;
            position: relative;
            padding: 22px 10px 0 10px;
        }
        .org-tree li::before,
        .org-tree li::after {
            content: '';
            position: absolute;
            top: 0;
            right: 50%;
            border-top: 2px solid #adb5bd;
            width: 50%;
            height: 22px;
        }
        .org-tree li::after {
            right: auto;
            left: 50%;
            border-left: 2px solid #adb5bd;
        }
        .org-tree li:only-child::after,
        .org-tree li:only-child::before {
            display: none;
        }
        .org-tree li:only-child {
            padding-top: 0;
        }
        .org-tree li:first-child::before,
        .org-tree li:last-child::after {
            border: 0 none;
        }
        .org-tree li:last-child::before {
            border-right: 2px solid #adb5bd;
        }
        .org-tree ul ul::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            border-left: 2px solid #adb5bd;
            width: 0;
            height: 22px;
        }
        .org-tree > ul {
            padding-top: 0;
        }
        .org-tree > ul > li {
            padding-top: 0;
        }
        .org-root-card {
            display: inline-block;
            min-width: 260px;
            background: #001f3f;
            color: #fff;
            border: 2px solid #00152b;
            padding: 12px 18px;
            text-align: center;
        }
        .org-division-card {
            display: inline-block;
            min-width: 220px;
            background: #fff;
            border: 2px solid #001f3f;
            text-align: left;
            box-shadow: 0 2px 4px rgba(0,0,0,.06);
        }
        .org-division-header {
            background: #001f3f;
            color: #fff;
            padding: 8px 12px;
            font-weight: 700;
            font-size: .9rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .org-division-sub {
            padding: 6px 12px;
            background: #f4f6f9;
            font-size: .78rem;
            color: #495057;
            border-bottom: 1px solid #dee2e6;
        }
        .org-node {
            display: inline-block;
            width: 220px;
            background: #fff;
            border: 1px solid #ced4da;
            text-align: left;
            box-shadow: 0 2px 4px rgba(0,0,0,.06);
        }
        .org-node-filled {
            border-top: 3px solid #28a745;
        }
        .org-node-vacant {
            border-top: 3px solid #ffc107;
            background: #fffdf5;
        }
        .org-node-header {
            color: #fff;
            padding: 4px 10px;
            font-size: .75rem;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .org-node-body {
            padding: 10px;
        }
        .org-node-title {
            font-weight: 700;
            font-size: .92rem;
            color: #212529;
            line-height: 1.25;
        }
        .org-node-code {
            font-size: .75rem;
            color: #6c757d;
        }
        .org-occupant-list {
            display: block !important;
            list-style: none;
            margin: 4px 0 0;
            padding: 0 !important;
            max-height: 130px;
            overflow-y: auto;
        }
        .org-occupant-list::before {
            display: none !important;
        }
        .org-occupant-list li {
            display: block !important;
            padding: 4px 0 !important;
            border-top: 1px dashed #e9ecef;
            text-align: left !important;
            font-size: .8rem;
        }
        .org-occupant-list li::before,
        .org-occupant-list li::after {
            display: none !important;
        }
    </style>
</head>

<body class="hold-transition layout-top-nav hris-admin-layout">
    <div class="wrapper">
        @include('include.navbarSistem')

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2 align-items-center">
                        <div class="col-sm-8">
                            <h1 class="m-0">Master Organisasi</h1>
                            <small class="text-muted">Struktur posisi perusahaan dari pimpinan tertinggi hingga pelaksana beserta status pengisian pegawai</small>
                        </div>
                    </div>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <!-- Summary Stats -->
                    <div class="row mb-3">
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box mb-2">
                                <span class="info-box-icon bg-navy"><i class="fas fa-sitemap"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Divisi</span>
                                    <span class="info-box-number">{{ $totalDivisi }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box mb-2">
                                <span class="info-box-icon bg-primary"><i class="fas fa-user-tie"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Posisi</span>
                                    <span class="info-box-number">{{ $totalPosisi }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box mb-2">
                                <span class="info-box-icon bg-success"><i class="fas fa-user-check"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Posisi Terisi</span>
                                    <span class="info-box-number">{{ $posisiTerisi }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box mb-2">
                                <span class="info-box-icon bg-warning"><i class="fas fa-user-times"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Posisi Belum Diisi</span>
                                    <span class="info-box-number">{{ $posisiKosong }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                            <h3 class="card-title"><i class="fas fa-project-diagram mr-1"></i> Struktur Organisasi &amp; Daftar Posisi</h3>
                            <ul class="nav nav-pills ml-auto" id="orgViewTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active btn-sm" id="chart-tab" data-toggle="tab" href="#orgChartPane" role="tab">
                                        <i class="fas fa-sitemap mr-1"></i> Organization Chart
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link btn-sm" id="list-tab" data-toggle="tab" href="#orgListPane" role="tab">
                                        <i class="fas fa-list-ol mr-1"></i> Urutan Posisi (Pimpinan &rarr; Bawah)
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="card-body">
                            <!-- Filter Bar -->
                            <form method="GET" action="{{ route('organisasi.index') }}" class="mb-3">
                                <div class="row align-items-end">
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterDivisi" class="mb-1 small font-weight-bold">Divisi</label>
                                        <select name="divisi_id" id="filterDivisi" class="form-control form-control-sm">
                                            <option value="">Semua Divisi</option>
                                            @foreach ($allDivisis as $divisiOpt)
                                                <option value="{{ $divisiOpt->id }}" {{ ($divisiId ?? '') === (string) $divisiOpt->id ? 'selected' : '' }}>
                                                    {{ $divisiOpt->nama_divisi }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-2">
                                        <label for="filterKantor" class="mb-1 small font-weight-bold">Kantor Pengisi</label>
                                        <select name="kantor_id" id="filterKantor" class="form-control form-control-sm">
                                            <option value="">Semua Kantor</option>
                                            @foreach ($kantors as $kantorOpt)
                                                <option value="{{ $kantorOpt->id }}" {{ ($kantorId ?? '') === (string) $kantorOpt->id ? 'selected' : '' }}>
                                                    {{ $kantorOpt->nama_kantor }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterStatusIsi" class="mb-1 small font-weight-bold">Status Posisi</label>
                                        <select name="status_isi" id="filterStatusIsi" class="form-control form-control-sm">
                                            <option value="">Semua Posisi</option>
                                            <option value="terisi" {{ ($statusIsi ?? '') === 'terisi' ? 'selected' : '' }}>Sudah Diisi</option>
                                            <option value="kosong" {{ ($statusIsi ?? '') === 'kosong' ? 'selected' : '' }}>Belum Diisi</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <label for="filterQ" class="mb-1 small font-weight-bold">Cari Posisi / Pegawai</label>
                                        <input type="text" name="q" id="filterQ" class="form-control form-control-sm"
                                            value="{{ $q ?? '' }}" placeholder="Jabatan atau nama...">
                                    </div>
                                    <div class="col-md-2 col-sm-12 mb-2 d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm mr-1 flex-fill">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        @if (($divisiId ?? '') !== '' || ($kantorId ?? '') !== '' || ($statusIsi ?? '') !== '' || ($q ?? '') !== '')
                                            <a href="{{ route('organisasi.index') }}" class="btn btn-secondary btn-sm" title="Reset Filter">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>

                            <div class="tab-content">
                                <!-- TAB 1: ORGANIZATION CHART -->
                                <div class="tab-pane fade show active" id="orgChartPane" role="tabpanel">
                                    @if ($orderedPositions->isEmpty())
                                        <div class="alert alert-warning mb-0">
                                            Tidak ada posisi/jabatan yang sesuai dengan filter saat ini.
                                        </div>
                                    @else
                                        <div class="org-chart-scroll">
                                            <div class="org-tree">
                                                <ul>
                                                    <li>
                                                        <div class="org-root-card">
                                                            <div class="small text-uppercase" style="letter-spacing:.08em; color:#b9cce0;">Struktur Perusahaan</div>
                                                            <div class="font-weight-bold" style="font-size:1.05rem;">PT Garuda Lintas Nusa</div>
                                                            <small style="color:#d6e1ed;">{{ $totalDivisi }} Divisi &middot; {{ $totalPosisi }} Posisi</small>
                                                        </div>

                                                        @if ($topLeaders->isNotEmpty())
                                                            <ul>
                                                                <li>
                                                                    <div class="d-inline-block p-2 border bg-white" style="border-color:#001f3f !important;">
                                                                        <div class="small font-weight-bold text-uppercase text-muted mb-2" style="letter-spacing:.05em;">
                                                                            <i class="fas fa-crown text-warning mr-1"></i> Pimpinan / Direksi
                                                                        </div>
                                                                        <div class="d-flex flex-wrap justify-content-center" style="gap: 10px;">
                                                                            @foreach ($topLeaders as $leader)
                                                                                <div class="org-node {{ $leader->pegawais->isNotEmpty() ? 'org-node-filled' : 'org-node-vacant' }}">
                                                                                    <div class="org-node-header bg-navy">
                                                                                        <span class="org-node-level">Level 1 &middot; Pimpinan</span>
                                                                                        <div class="d-flex align-items-center" style="gap: 8px;">
                                                                                            <button type="button" class="btn btn-xs btn-link text-white p-0 edit-pegawai-jabatan-btn"
                                                                                                title="Edit Pengisi Posisi"
                                                                                                data-toggle="modal" data-target="#pegawaiJabatanModal"
                                                                                                data-url="{{ route('organisasi.pegawai.update', $leader->id) }}"
                                                                                                data-nama="{{ $leader->nama_jabatan }}"
                                                                                                data-divisi="{{ $leader->divisi->nama_divisi ?? '-' }}"
                                                                                                data-pegawai-ids="{{ json_encode($leader->pegawais->pluck('id')->values()) }}">
                                                                                                <i class="fas fa-user-edit"></i>
                                                                                            </button>
                                                                                            <button type="button" class="btn btn-xs btn-link text-white p-0 edit-hierarki-btn"
                                                                                                title="Atur Hierarki Posisi"
                                                                                                data-toggle="modal" data-target="#hierarkiModal"
                                                                                                data-url="{{ route('organisasi.hierarki.update', $leader->id) }}"
                                                                                                data-nama="{{ $leader->nama_jabatan }}"
                                                                                                data-parent-id="{{ $leader->parent_id ?? '' }}"
                                                                                                data-level="{{ $leader->level_urutan ?? '' }}"
                                                                                                data-jabatan-id="{{ $leader->id }}">
                                                                                                <i class="fas fa-sliders-h"></i>
                                                                                            </button>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="org-node-body">
                                                                                        <div class="org-node-title">{{ $leader->nama_jabatan }}</div>
                                                                                        <div class="org-node-code">{{ $leader->divisi->nama_divisi ?? '-' }} &middot; {{ $leader->kode_jabatan }}</div>
                                                                                        @if ($leader->pegawais->isNotEmpty())
                                                                                            <div class="mt-2">
                                                                                                <span class="badge badge-success mb-1"><i class="fas fa-user-check mr-1"></i> Terisi ({{ $leader->pegawais->count() }})</span>
                                                                                                <ul class="org-occupant-list">
                                                                                                    @foreach ($leader->pegawais as $pegawai)
                                                                                                        <li class="d-flex justify-content-between align-items-start" style="gap: 4px;">
                                                                                                            <div>
                                                                                                                <a href="{{ route('pegawai.show', $pegawai->id) }}" class="text-dark font-weight-bold">{{ $pegawai->nama_lengkap }}</a>
                                                                                                                <small class="d-block text-muted">{{ $pegawai->nip }}</small>
                                                                                                            </div>
                                                                                                            <button type="button" class="btn btn-xs text-danger p-0 remove-pegawai-jabatan-btn"
                                                                                                                title="Hapus {{ $pegawai->nama_lengkap }} dari posisi ini"
                                                                                                                data-url="{{ route('organisasi.pegawai.remove', [$leader->id, $pegawai->id]) }}"
                                                                                                                data-pegawai="{{ $pegawai->nama_lengkap }}"
                                                                                                                data-jabatan="{{ $leader->nama_jabatan }}">
                                                                                                                <i class="fas fa-times"></i>
                                                                                                            </button>
                                                                                                        </li>
                                                                                                    @endforeach
                                                                                                </ul>
                                                                                            </div>
                                                                                        @else
                                                                                            <div class="mt-2">
                                                                                                <span class="badge badge-warning text-dark"><i class="fas fa-user-times mr-1"></i> Posisi belum diisi</span>
                                                                                            </div>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>

                                                                    @if ($divisionBranches->isNotEmpty())
                                                                        <ul>
                                                                            @foreach ($divisionBranches as $branch)
                                                                                <li>
                                                                                    <div class="org-division-card">
                                                                                        <div class="org-division-header">
                                                                                            <span><i class="fas fa-sitemap mr-1"></i> {{ $branch['divisi']->nama_divisi ?? 'Tanpa Divisi' }}</span>
                                                                                            <span class="badge badge-light">{{ $branch['filled_count'] }}/{{ $branch['total_count'] }}</span>
                                                                                        </div>
                                                                                        <div class="org-division-sub">
                                                                                            {{ $branch['divisi']->kode_divisi ?? '-' }} &middot; {{ $branch['total_count'] }} Posisi
                                                                                        </div>
                                                                                    </div>

                                                                                    @if (!empty($branch['tree']))
                                                                                        <ul>
                                                                                            @foreach ($branch['tree'] as $node)
                                                                                                @include('organisasi.node', ['node' => $node])
                                                                                            @endforeach
                                                                                        </ul>
                                                                                    @endif
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    @endif
                                                                </li>
                                                            </ul>
                                                        @elseif ($divisionBranches->isNotEmpty())
                                                            <ul>
                                                                @foreach ($divisionBranches as $branch)
                                                                    <li>
                                                                        <div class="org-division-card">
                                                                            <div class="org-division-header">
                                                                                <span><i class="fas fa-sitemap mr-1"></i> {{ $branch['divisi']->nama_divisi ?? 'Tanpa Divisi' }}</span>
                                                                                <span class="badge badge-light">{{ $branch['filled_count'] }}/{{ $branch['total_count'] }}</span>
                                                                            </div>
                                                                            <div class="org-division-sub">
                                                                                {{ $branch['divisi']->kode_divisi ?? '-' }} &middot; {{ $branch['total_count'] }} Posisi
                                                                            </div>
                                                                        </div>

                                                                        @if (!empty($branch['tree']))
                                                                            <ul>
                                                                                @foreach ($branch['tree'] as $node)
                                                                                    @include('organisasi.node', ['node' => $node])
                                                                                @endforeach
                                                                            </ul>
                                                                        @endif
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- TAB 2: ORDERED HIERARCHY TABLE -->
                                <div class="tab-pane fade" id="orgListPane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-sm">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th>Tingkatan</th>
                                                    <th>Kode</th>
                                                    <th>Nama Posisi / Jabatan</th>
                                                    <th>Divisi</th>
                                                    <th>Atasan Langsung</th>
                                                    <th>Status Pengisian</th>
                                                    <th>Pemegang Posisi</th>
                                                    <th class="text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($orderedPositions as $index => $pos)
                                                    <tr>
                                                        <td class="text-center">{{ $index + 1 }}</td>
                                                        <td><span class="badge badge-dark">{{ $pos->levelLabel() }}</span></td>
                                                        <td><strong>{{ $pos->kode_jabatan }}</strong></td>
                                                        <td>{{ $pos->nama_jabatan }}</td>
                                                        <td>{{ $pos->divisi->nama_divisi ?? '-' }}</td>
                                                        <td>{{ $pos->parent->nama_jabatan ?? '-' }}</td>
                                                        <td>
                                                            @if ($pos->pegawais->isNotEmpty())
                                                                <span class="badge badge-success">Terisi ({{ $pos->pegawais->count() }} Pegawai)</span>
                                                            @else
                                                                <span class="badge badge-warning text-dark">Posisi belum diisi</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($pos->pegawais->isNotEmpty())
                                                                @foreach ($pos->pegawais as $peg)
                                                                    <div class="d-flex justify-content-between align-items-center mb-1" style="gap: 6px;">
                                                                        <div>
                                                                            <a href="{{ route('pegawai.show', $peg->id) }}" class="font-weight-bold">{{ $peg->nama_lengkap }}</a>
                                                                            <small class="text-muted">({{ $peg->nip }}{{ $peg->kantor ? ' - ' . $peg->kantor->nama_kantor : '' }})</small>
                                                                        </div>
                                                                        <button type="button" class="btn btn-outline-danger btn-xs remove-pegawai-jabatan-btn"
                                                                            title="Hapus {{ $peg->nama_lengkap }} dari posisi ini"
                                                                            data-url="{{ route('organisasi.pegawai.remove', [$pos->id, $peg->id]) }}"
                                                                            data-pegawai="{{ $peg->nama_lengkap }}"
                                                                            data-jabatan="{{ $pos->nama_jabatan }}">
                                                                            <i class="fas fa-times"></i>
                                                                        </button>
                                                                    </div>
                                                                @endforeach
                                                            @else
                                                                <span class="text-muted font-italic">Posisi belum diisi</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center text-nowrap">
                                                            <button type="button" class="btn btn-warning btn-xs edit-pegawai-jabatan-btn"
                                                                title="Edit Pengisi Posisi"
                                                                data-toggle="modal" data-target="#pegawaiJabatanModal"
                                                                data-url="{{ route('organisasi.pegawai.update', $pos->id) }}"
                                                                data-nama="{{ $pos->nama_jabatan }}"
                                                                data-divisi="{{ $pos->divisi->nama_divisi ?? '-' }}"
                                                                data-pegawai-ids="{{ json_encode($pos->pegawais->pluck('id')->values()) }}">
                                                                <i class="fas fa-user-edit"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-info btn-xs edit-hierarki-btn"
                                                                title="Atur Hierarki"
                                                                data-toggle="modal" data-target="#hierarkiModal"
                                                                data-url="{{ route('organisasi.hierarki.update', $pos->id) }}"
                                                                data-nama="{{ $pos->nama_jabatan }}"
                                                                data-parent-id="{{ $pos->parent_id ?? '' }}"
                                                                data-level="{{ $pos->level_urutan ?? '' }}"
                                                                data-jabatan-id="{{ $pos->id }}">
                                                                <i class="fas fa-sliders-h"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="9" class="text-center text-muted">Tidak ada data posisi.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        @include('include.footerSistem')
    </div>

    <!-- Modal Atur Hierarki -->
    <div class="modal fade" id="hierarkiModal" tabindex="-1" aria-labelledby="hierarkiModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="hierarkiForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="divisi_id" value="{{ $divisiId }}">
                <input type="hidden" name="kantor_id" value="{{ $kantorId }}">
                <input type="hidden" name="status_isi" value="{{ $statusIsi }}">
                <input type="hidden" name="q" value="{{ $q }}">
                <div class="modal-content">
                    <div class="modal-header bg-navy text-white">
                        <h5 class="modal-title" id="hierarkiModalLabel">Atur Hierarki: <span id="hierarkiJabatanNama"></span></h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="hierarkiLevel">Tingkatan / Level Posisi</label>
                            <select name="level_urutan" id="hierarkiLevel" class="form-control">
                                <option value="">Otomatis (Berdasarkan Nama Jabatan)</option>
                                <option value="1">Level 1 — Pimpinan / Direksi</option>
                                <option value="2">Level 2 — Manager / Kepala</option>
                                <option value="3">Level 3 — Lead / Supervisor</option>
                                <option value="4">Level 4 — Specialist / Senior</option>
                                <option value="5">Level 5 — Staff / Pelaksana</option>
                                <option value="6">Level 6 — Junior / Magang</option>
                            </select>
                        </div>
                        <div class="form-group mb-0">
                            <label for="hierarkiParent">Atasan Langsung (Opsional)</label>
                            <select name="parent_id" id="hierarkiParent" class="form-control">
                                <option value="">-- Otomatis (Ikuti Tingkatan Divisi) --</option>
                                @foreach ($allJabatans as $jabOpt)
                                    <option value="{{ $jabOpt->id }}">
                                        {{ $jabOpt->nama_jabatan }} ({{ $jabOpt->divisi->nama_divisi ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Menentukan posisi atasan langsung di dalam bagan organisasi.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Pengisi Posisi -->
    <div class="modal fade" id="pegawaiJabatanModal" tabindex="-1" aria-labelledby="pegawaiJabatanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form id="pegawaiJabatanForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="divisi_id" value="{{ $divisiId }}">
                <input type="hidden" name="kantor_id" value="{{ $kantorId }}">
                <input type="hidden" name="status_isi" value="{{ $statusIsi }}">
                <input type="hidden" name="q" value="{{ $q }}">
                <div class="modal-content">
                    <div class="modal-header bg-navy text-white">
                        <h5 class="modal-title" id="pegawaiJabatanModalLabel">
                            <i class="fas fa-user-edit mr-1"></i> Edit Pengisi Posisi: <span id="pegawaiJabatanNama"></span>
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted mb-2">
                            Divisi: <strong id="pegawaiJabatanDivisi"></strong> &middot;
                            Centang pegawai yang menempati posisi ini (hapus centang untuk melepas pegawai dari posisi ini).
                        </p>
                        <div class="form-group mb-2">
                            <input type="text" id="pegawaiJabatanSearch" class="form-control form-control-sm"
                                placeholder="Cari nama pegawai, NIP, atau jabatan saat ini...">
                        </div>
                        <div class="border p-2" style="max-height: 360px; overflow-y: auto;">
                            @foreach ($allPegawais as $pegOpt)
                                <label class="d-flex align-items-center justify-content-between border-bottom py-2 px-2 mb-0 pegawai-option-item"
                                    style="cursor: pointer; gap: 8px;"
                                    data-search="{{ strtolower($pegOpt->nama_lengkap . ' ' . $pegOpt->nip . ' ' . ($pegOpt->jabatan->nama_jabatan ?? '')) }}">
                                    <span class="d-flex align-items-center" style="gap: 8px;">
                                        <input type="checkbox" name="pegawai_ids[]" value="{{ $pegOpt->id }}" class="pegawai-jabatan-checkbox">
                                        <span>
                                            <strong>{{ $pegOpt->nama_lengkap }}</strong>
                                            <small class="text-muted">({{ $pegOpt->nip }}{{ $pegOpt->kantor ? ' · ' . $pegOpt->kantor->nama_kantor : '' }})</small>
                                        </span>
                                    </span>
                                    @if ($pegOpt->jabatan)
                                        <span class="badge badge-secondary">{{ $pegOpt->jabatan->nama_jabatan }}</span>
                                    @else
                                        <span class="badge badge-light border">Belum ada jabatan</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Pengisi Posisi</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <form id="removePegawaiJabatanForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
        <input type="hidden" name="divisi_id" value="{{ $divisiId }}">
        <input type="hidden" name="kantor_id" value="{{ $kantorId }}">
        <input type="hidden" name="status_isi" value="{{ $statusIsi }}">
        <input type="hidden" name="q" value="{{ $q }}">
    </form>

    @include('services.ToastModal')
    @include('services.LogoutModal')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script>
        (function() {
            const STATE_KEY = 'organisasi_scroll_state';

            function saveOrgViewState() {
                const chartScroll = document.querySelector('.org-chart-scroll');
                const activeTab = $('#orgViewTabs .nav-link.active').attr('href') || '#orgChartPane';
                sessionStorage.setItem(STATE_KEY, JSON.stringify({
                    tab: activeTab,
                    winX: window.scrollX || 0,
                    winY: window.scrollY || 0,
                    chartLeft: chartScroll ? chartScroll.scrollLeft : 0,
                    chartTop: chartScroll ? chartScroll.scrollTop : 0
                }));
            }

            $(document).ready(function() {
                const raw = sessionStorage.getItem(STATE_KEY);
                if (raw) {
                    sessionStorage.removeItem(STATE_KEY);
                    try {
                        const state = JSON.parse(raw);
                        if (state.tab && state.tab !== '#orgChartPane') {
                            $('#orgViewTabs a[href="' + state.tab + '"]').tab('show');
                        }
                        requestAnimationFrame(function() {
                            const chartScroll = document.querySelector('.org-chart-scroll');
                            if (chartScroll) {
                                chartScroll.scrollLeft = state.chartLeft || 0;
                                chartScroll.scrollTop = state.chartTop || 0;
                            }
                            window.scrollTo(state.winX || 0, state.winY || 0);
                        });
                    } catch (e) {}
                }

                $('#hierarkiForm, #pegawaiJabatanForm').on('submit', saveOrgViewState);
            });

            window.saveOrgViewState = saveOrgViewState;
        })();

        $(document).on('click', '.edit-hierarki-btn', function() {
            const btn = $(this);
            const selfId = String(btn.data('jabatan-id') || '');
            $('#hierarkiForm').attr('action', btn.data('url'));
            $('#hierarkiJabatanNama').text(btn.data('nama') || '');
            $('#hierarkiLevel').val(btn.data('level') || '');
            $('#hierarkiParent option').each(function() {
                $(this).prop('disabled', $(this).val() === selfId);
            });
            $('#hierarkiParent').val(btn.data('parent-id') || '');
        });

        $(document).on('click', '.edit-pegawai-jabatan-btn', function() {
            const btn = $(this);
            let selectedIds = btn.data('pegawai-ids') || [];
            if (typeof selectedIds === 'string') {
                try { selectedIds = JSON.parse(selectedIds); } catch (e) { selectedIds = []; }
            }
            $('#pegawaiJabatanForm').attr('action', btn.data('url'));
            $('#pegawaiJabatanNama').text(btn.data('nama') || '');
            $('#pegawaiJabatanDivisi').text(btn.data('divisi') || '-');
            $('#pegawaiJabatanSearch').val('');
            $('.pegawai-option-item').show();
            $('.pegawai-jabatan-checkbox').each(function() {
                $(this).prop('checked', selectedIds.includes($(this).val()));
            });
        });

        $('#pegawaiJabatanSearch').on('input', function() {
            const term = $(this).val().toLowerCase().trim();
            $('.pegawai-option-item').each(function() {
                const hay = $(this).data('search') || '';
                $(this).toggle(!term || hay.includes(term));
            });
        });

        $(document).on('click', '.remove-pegawai-jabatan-btn', function() {
            const btn = $(this);
            const url = btn.data('url');
            const pegawai = btn.data('pegawai');
            const jabatan = btn.data('jabatan');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus dari Posisi?',
                    text: `Keluarkan ${pegawai} dari posisi ${jabatan}? Data pegawai tetap tersimpan tanpa jabatan.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Keluarkan',
                    cancelButtonText: 'Batal'
                }).then((res) => {
                    if (res.isConfirmed) {
                        if (typeof window.saveOrgViewState === 'function') window.saveOrgViewState();
                        $('#removePegawaiJabatanForm').attr('action', url).submit();
                    }
                });
            } else if (confirm(`Keluarkan ${pegawai} dari posisi ${jabatan}?`)) {
                if (typeof window.saveOrgViewState === 'function') window.saveOrgViewState();
                $('#removePegawaiJabatanForm').attr('action', url).submit();
            }
        });
    </script>
</body>

</html>
