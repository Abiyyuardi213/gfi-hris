@php
    $navigationRole = strtolower(auth()->user()->role->role_name ?? '');
    $isNavigationAdmin = auth()->user()->role->isAdminPanelRole();
    $isNavigationEmployee = $navigationRole === 'pegawai';
    $navigationGroups = [
        ['label' => 'Master Data', 'icon' => 'fas fa-folder-open', 'visible' => !$isNavigationEmployee, 'items' => [
            ['route' => 'master.dashboard', 'label' => 'Dashboard Master', 'icon' => 'fas fa-warehouse', 'active' => request()->routeIs('master.dashboard'), 'visible' => true],
            ['route' => 'kota.index', 'label' => 'Master Kota / Kab', 'icon' => 'fas fa-map-marker-alt', 'active' => request()->routeIs('kota.*'), 'visible' => true],
            ['route' => 'role.index', 'label' => 'Master Peran', 'icon' => 'fas fa-user-shield', 'active' => request()->routeIs('role.*'), 'visible' => true],
            ['route' => 'user.index', 'label' => 'Master Pengguna', 'icon' => 'fas fa-users-cog', 'active' => request()->routeIs('user.*'), 'visible' => true],
        ]],
        ['label' => 'Master Office', 'icon' => 'fas fa-building', 'visible' => !$isNavigationEmployee, 'items' => [
            ['route' => 'master.office.dashboard', 'label' => 'Dashboard Office', 'icon' => 'fas fa-chart-line', 'active' => request()->routeIs('master.office.dashboard'), 'visible' => true],
            ['route' => 'assets.index', 'label' => 'Manajemen Aset', 'icon' => 'fas fa-cubes', 'active' => request()->routeIs('assets.*'), 'visible' => true],
            ['route' => 'kantor.index', 'label' => 'Master Kantor', 'icon' => 'fas fa-building', 'active' => request()->routeIs('kantor.*'), 'visible' => true],
            ['route' => 'divisi.index', 'label' => 'Master Divisi', 'icon' => 'fas fa-sitemap', 'active' => request()->routeIs('divisi.*'), 'visible' => true],
            ['route' => 'jabatan.index', 'label' => 'Master Jabatan', 'icon' => 'fas fa-user-tie', 'active' => request()->routeIs('jabatan.*'), 'visible' => true],
            ['route' => 'organisasi.index', 'label' => 'Master Organisasi', 'icon' => 'fas fa-project-diagram', 'active' => request()->routeIs('organisasi.*'), 'visible' => true],
            ['route' => 'status-pegawai.index', 'label' => 'Master Status Pegawai', 'icon' => 'fas fa-id-card', 'active' => request()->routeIs('status-pegawai.*'), 'visible' => true],
            ['route' => 'pegawai.index', 'label' => 'Master Pegawai', 'icon' => 'fas fa-id-card', 'active' => request()->routeIs('pegawai.*'), 'visible' => true],
            ['route' => 'mutasi.index', 'label' => 'Mutasi & Promosi', 'icon' => 'fas fa-exchange-alt', 'active' => request()->routeIs('mutasi.*'), 'visible' => true],
            ['route' => 'shift-kerja.index', 'label' => 'Master Shift Kerja', 'icon' => 'fas fa-clock', 'active' => request()->routeIs('shift-kerja.*'), 'visible' => true],
            ['route' => 'hari-libur.index', 'label' => 'Master Hari Libur', 'icon' => 'fas fa-calendar-alt', 'active' => request()->routeIs('hari-libur.*'), 'visible' => true],
            ['route' => 'jenis-cuti.index', 'label' => 'Master Jenis Cuti', 'icon' => 'fas fa-calendar-check', 'active' => request()->routeIs('jenis-cuti.*'), 'visible' => true],
        ]],
        ['label' => 'Aktivitas', 'icon' => 'fas fa-fingerprint', 'visible' => true, 'items' => [
            ['route' => 'presensi.create', 'label' => 'Absensi Harian', 'icon' => 'fas fa-fingerprint', 'active' => request()->routeIs('presensi.create'), 'visible' => !$isNavigationAdmin],
            ['route' => 'presensi.index', 'label' => 'Data Presensi (Log)', 'icon' => 'fas fa-clipboard-list', 'active' => request()->routeIs('presensi.index'), 'visible' => !$isNavigationEmployee],
            ['route' => 'presensi.summary', 'label' => 'Rekap Absensi', 'icon' => 'fas fa-file-alt', 'active' => request()->routeIs('presensi.summary'), 'visible' => !$isNavigationEmployee],
            ['route' => 'admin.pengajuan-izin.index', 'label' => 'Pengajuan Izin/Sakit', 'icon' => 'fas fa-envelope-open-text', 'active' => request()->routeIs('admin.pengajuan-izin.*'), 'visible' => $isNavigationAdmin],
            ['route' => 'pengajuan-izin.index', 'label' => 'Pengajuan Izin/Sakit', 'icon' => 'fas fa-envelope-open-text', 'active' => request()->routeIs('pengajuan-izin.*'), 'visible' => !$isNavigationAdmin],
            ['route' => 'admin.lembur.index', 'label' => 'Data Lembur', 'icon' => 'fas fa-clock', 'active' => request()->routeIs('admin.lembur.*'), 'visible' => $isNavigationAdmin],
            ['route' => 'lembur.index', 'label' => 'Data Lembur', 'icon' => 'fas fa-clock', 'active' => request()->routeIs('lembur.*'), 'visible' => !$isNavigationAdmin],
            ['route' => 'admin.cuti.index', 'label' => 'Manajemen Cuti', 'icon' => 'fas fa-calendar-minus', 'active' => request()->routeIs('admin.cuti.*'), 'visible' => $isNavigationAdmin],
            ['route' => 'cuti.index', 'label' => 'Manajemen Cuti', 'icon' => 'fas fa-calendar-minus', 'active' => request()->routeIs('cuti.*'), 'visible' => !$isNavigationAdmin],
            ['route' => 'perjalanan-dinas.index', 'label' => 'Perjalanan Dinas', 'icon' => 'fas fa-plane', 'active' => request()->routeIs('perjalanan-dinas.*'), 'visible' => true],
        ]],
        ['label' => 'Penggajian', 'icon' => 'fas fa-money-bill-wave', 'visible' => true, 'items' => [
            ['route' => 'payroll.index', 'label' => 'Payroll / Penggajian', 'icon' => 'fas fa-money-bill-wave', 'active' => request()->routeIs('payroll.index', 'payroll.create-period', 'payroll.show-period', 'payroll.show'), 'visible' => $isNavigationAdmin],
            ['route' => 'payroll.user-index', 'label' => 'Slip Gaji Saya', 'icon' => 'fas fa-money-check-alt', 'active' => request()->routeIs('payroll.user-index', 'payroll.user-show'), 'visible' => !$isNavigationAdmin],
        ]],
        ['label' => 'Rekrutmen', 'icon' => 'fas fa-user-plus', 'visible' => $isNavigationAdmin, 'items' => [
            ['route' => 'recruitment.admin.index', 'label' => 'Rekrutmen (Pelamar)', 'icon' => 'fas fa-user-plus', 'active' => request()->is('recruitment/candidates*'), 'visible' => true],
            ['route' => 'lowongan.index', 'label' => 'Manajemen Lowongan', 'icon' => 'fas fa-briefcase', 'active' => request()->is('lowongan*'), 'visible' => true],
        ]],
    ];
@endphp
<ul class="navbar-nav hris-menu">
    @if (auth()->user()->role->canAccessRoute('dashboard'))
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard', 'admin.dashboard') ? 'active' : '' }}" href="{{ $isNavigationEmployee ? route('dashboard') : route('admin.dashboard') }}"><i class="fas fa-home mr-1" aria-hidden="true"></i> Dashboard</a></li>
    @endif
    @foreach ($navigationGroups as $group)
        @php
            $visibleItems = collect($group['items'])->filter(fn ($item) => $item['visible'] && auth()->user()->role->canAccessRoute($item['route']));
        @endphp
        @if ($group['visible'] && $visibleItems->isNotEmpty())
            <li class="nav-item dropdown">
                <button class="nav-link btn btn-link dropdown-toggle {{ collect($group['items'])->contains(fn ($item) => $item['visible'] && $item['active']) ? 'active' : '' }}" type="button" id="hrisMenu{{ $loop->index }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="{{ $group['icon'] }} mr-1" aria-hidden="true"></i> {{ $group['label'] }}
                </button>
                <div class="dropdown-menu" aria-labelledby="hrisMenu{{ $loop->index }}">
                    @foreach ($visibleItems as $item)
                        @if ($item['visible'])
                            <a class="dropdown-item {{ $item['active'] ? 'active' : '' }}" href="{{ route($item['route']) }}" @if ($item['active']) aria-current="page" @endif><i class="{{ $item['icon'] }} mr-2" aria-hidden="true"></i> {{ $item['label'] }}</a>
                        @endif
                    @endforeach
                </div>
            </li>
        @endif
    @endforeach
    @if ($isNavigationAdmin && auth()->user()->role->canAccessRoute('activity-log.index'))
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('activity-log.*') ? 'active' : '' }}" href="{{ route('activity-log.index') }}"><i class="fas fa-history mr-1" aria-hidden="true"></i> Log Aktivitas</a></li>
    @endif
</ul>
