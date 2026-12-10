<link rel="stylesheet" href="{{ asset('css/admin-topnav.css') }}?v={{ filemtime(public_path('css/admin-topnav.css')) }}">
<nav class="main-header navbar navbar-expand-xl navbar-dark navbar-navy border-bottom-0 shadow-sm hris-navbar" aria-label="Navigasi utama HRIS">
    <div class="container-fluid hris-nav-container">
        <a class="navbar-brand hris-brand" href="{{ strtolower(auth()->user()->role->role_name ?? '') === 'pegawai' ? route('dashboard') : route('admin.dashboard') }}">
            <img src="{{ asset('image/hris-logo-new.png') }}" alt="Garuda Fiber HRIS">
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#hrisMainMenu" aria-controls="hrisMainMenu" aria-expanded="false" aria-label="Buka menu navigasi"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="hrisMainMenu">
            @include('include.adminNavigation')
        </div>
        <ul class="navbar-nav ml-auto align-items-center hris-account">
            <li class="nav-item dropdown">
                <button class="nav-link btn btn-link" type="button" data-toggle="dropdown" id="notifDropdownToggle" aria-label="Notifikasi" aria-haspopup="true" aria-expanded="false">
                    <i class="far fa-bell" aria-hidden="true"></i><span class="badge badge-warning navbar-badge" id="notif-count" style="display:none;">0</span>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" id="notif-list-container" aria-labelledby="notifDropdownToggle"><span class="dropdown-item dropdown-header">Memuat notifikasi...</span></div>
            </li>
            <li class="nav-item dropdown">
                <button class="nav-link btn btn-link hris-account-toggle" type="button" id="userDropdown" aria-label="Buka menu akun {{ auth()->user()->name }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    @if (auth()->user()->foto)
                        <img src="{{ asset('storage/' . auth()->user()->foto) }}" class="hris-avatar" alt="Foto profil">
                    @else
                        <span class="hris-avatar hris-avatar-placeholder"><i class="fas fa-user" aria-hidden="true"></i></span>
                    @endif
                    <span class="hris-account-name">{{ auth()->user()->name }}<small>{{ auth()->user()->role->role_name ?? '-' }}</small></span>
                    <i class="fas fa-angle-down ml-1" aria-hidden="true"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                    <span class="dropdown-header">{{ auth()->user()->name }}</span>
                    <a class="dropdown-item" href="{{ route('profile.index') }}"><i class="fas fa-user mr-2" aria-hidden="true"></i> Profil Saya</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="#" onclick="confirmLogout(event)"><i class="fas fa-sign-out-alt mr-2" aria-hidden="true"></i> Logout</a>
                </div>
            </li>
        </ul>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Simple polling for unread count every 30 seconds
            function updateNotifCount() {
                fetch('{{ route('notifications.count') }}')
                    .then(response => response.json())
                    .then(data => {
                        const badge = document.getElementById('notif-count');
                        if (data.count > 0) {
                            badge.innerText = data.count;
                            badge.style.display = 'inline-block';
                        } else {
                            badge.style.display = 'none';
                        }
                    })
                    .catch(err => console.error('Notif error:', err));
            }

            // Initial call
            updateNotifCount();
            setInterval(updateNotifCount, 30000); // 30 seconds polling

            // Lazy load list on click
            document.getElementById('notifDropdownToggle').addEventListener('click', function() {
                fetch('{{ route('notifications.list') }}')
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('notif-list-container').innerHTML = html;
                    });
            });
        });
    </script>
</nav>
