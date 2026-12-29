<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DivisiController;

use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KantorController;
use App\Http\Controllers\KotaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StatusPegawaiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShiftKerjaController;
use App\Http\Controllers\HariLiburController;
use App\Http\Controllers\JenisCutiController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\PengajuanIzinController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\LemburController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PerjalananDinasController;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\AssetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'authenticate'])->name('login.attempt');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('dashboard', function () {
    $user = \Illuminate\Support\Facades\Auth::user();
    if ($user && $user->role && $user->role->isAdminPanelRole()) {
        return redirect()->route('admin.dashboard');
    }
    if ($user && $user->role && strtolower(trim($user->role->role_name)) === 'kandidat') {
        return redirect()->route('recruitment.dashboard');
    }
    return redirect()->route('dashboard');
})->middleware('auth')->name('dashboard.redirect');

Route::middleware(['auth', 'permission'])->group(function () {

    // === COMMON / SHARED ===
    Route::get('profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    // Notifications (Shared, Polling)
    Route::get('notifications/count', [App\Http\Controllers\NotificationController::class, 'getUnreadCount'])->name('notifications.count');
    Route::get('notifications/list', [App\Http\Controllers\NotificationController::class, 'getDropdownList'])->name('notifications.list');
    Route::get('notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/mark-read', [App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

    // Shared Features with policy logic inside Controller
    Route::delete('lembur/{id}', [LemburController::class, 'destroy'])->name('lembur.destroy'); // Shared delete (own pending / admin any)

    Route::delete('cuti/{id}', [CutiController::class, 'destroy'])->name('cuti.destroy');

    // Perjalanan Dinas (Shared)
    Route::get('perjalanan-dinas', [PerjalananDinasController::class, 'index'])->name('perjalanan-dinas.index');
    Route::get('perjalanan-dinas/create', [PerjalananDinasController::class, 'create'])->name('perjalanan-dinas.create');
    Route::post('perjalanan-dinas', [PerjalananDinasController::class, 'store'])->name('perjalanan-dinas.store');
    Route::get('perjalanan-dinas/{id}', [PerjalananDinasController::class, 'show'])->name('perjalanan-dinas.show');
    Route::get('perjalanan-dinas/{id}/print', [PerjalananDinasController::class, 'print'])->name('perjalanan-dinas.print');

    Route::middleware(['role:Super Admin,Admin'])->prefix('administrator')->group(function () {

        // Admin Dashboard
        Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Master Dashboard
        Route::get('master-data', [App\Http\Controllers\MasterDashboardController::class, 'index'])->name('master.dashboard');

        // Master Office Dashboard
        Route::get('dashboard-office', [App\Http\Controllers\MasterOfficeDashboardController::class, 'index'])->name('master.office.dashboard');
        Route::get('log-aktivitas', [App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-log.index');

        // Masters
        Route::put('role/{id}/permissions', [RoleController::class, 'updatePermissions'])->name('role.permissions.update');
        Route::post('role/{id}/toggle-status', [RoleController::class, 'toggleStatus'])->name('role.toggleStatus');
        Route::resource('role', RoleController::class);

        Route::post('user/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('user.toggleStatus');
        Route::resource('user', UserController::class);

        Route::post('kantor/{id}/toggle-status', [KantorController::class, 'toggleStatus'])->name('kantor.toggleStatus');
        Route::resource('kantor', KantorController::class);

        Route::post('divisi/{id}/toggle-status', [DivisiController::class, 'toggleStatus'])->name('divisi.toggleStatus');
        Route::resource('divisi', DivisiController::class);

        Route::get('jabatan/by-divisi/{divisi_id}', [JabatanController::class, 'getByDivisi'])->name('jabatan.by-divisi');
        Route::post('jabatan/{id}/toggle-status', [JabatanController::class, 'toggleStatus'])->name('jabatan.toggleStatus');
        Route::resource('jabatan', JabatanController::class);

        Route::get('organisasi', [App\Http\Controllers\OrganisasiController::class, 'index'])->name('organisasi.index');
        Route::put('organisasi/{jabatan}/hierarki', [App\Http\Controllers\OrganisasiController::class, 'updateHierarki'])->name('organisasi.hierarki.update');
        Route::put('organisasi/{jabatan}/pegawai', [App\Http\Controllers\OrganisasiController::class, 'updatePegawai'])->name('organisasi.pegawai.update');
        Route::delete('organisasi/{jabatan}/pegawai/{pegawai}', [App\Http\Controllers\OrganisasiController::class, 'removePegawai'])->name('organisasi.pegawai.remove');




        Route::post('status-pegawai/{id}/toggle-status', [StatusPegawaiController::class, 'toggleStatus'])->name('status-pegawai.toggle-status');
        Route::resource('status-pegawai', StatusPegawaiController::class);

        Route::post('kota/sync', [KotaController::class, 'sync'])->name('kota.sync');
        Route::resource('kota', KotaController::class);
        Route::get('pegawai/export', [PegawaiController::class, 'exportExcel'])->name('pegawai.export');
        Route::post('pegawai/import-preview', [PegawaiController::class, 'previewImportExcel'])->name('pegawai.import-preview');
        Route::post('pegawai/import', [PegawaiController::class, 'importExcel'])->name('pegawai.import');
        Route::resource('pegawai', PegawaiController::class);
        Route::resource('mutasi', MutasiController::class); // Modul Mutasi & Promosi
        Route::resource('assets', AssetController::class); // Modul Aset & Inventaris

        Route::post('shift-kerja/{id}/toggle-status', [ShiftKerjaController::class, 'toggleStatus'])->name('shift-kerja.toggleStatus');
        Route::resource('shift-kerja', ShiftKerjaController::class);

        Route::post('hari-libur/sync', [HariLiburController::class, 'syncFromApi'])->name('hari-libur.sync');
        Route::resource('hari-libur', HariLiburController::class);

        Route::resource('jenis-cuti', JenisCutiController::class)->except(['show', 'create', 'edit']);

        // Admin Log View
        Route::get('presensi', [PresensiController::class, 'index'])->name('presensi.index');
        Route::get('presensi/summary', [PresensiController::class, 'summary'])->name('presensi.summary');
        Route::put('presensi/{id}', [PresensiController::class, 'update'])->name('presensi.update');

        // Approval
        Route::get('pengajuan-izin', [PengajuanIzinController::class, 'index'])->name('admin.pengajuan-izin.index');
        Route::post('pengajuan-izin/{id}/approve', [PengajuanIzinController::class, 'approve'])->name('pengajuan-izin.approve');
        Route::post('pengajuan-izin/{id}/reject', [PengajuanIzinController::class, 'reject'])->name('pengajuan-izin.reject');

        Route::get('lembur', [LemburController::class, 'index'])->name('admin.lembur.index');
        Route::post('lembur/{id}/approve', [LemburController::class, 'approve'])->name('lembur.approve');
        Route::post('lembur/{id}/reject', [LemburController::class, 'reject'])->name('lembur.reject');

        Route::get('cuti', [CutiController::class, 'index'])->name('admin.cuti.index');
        Route::post('cuti/{id}/approve', [CutiController::class, 'approve'])->name('cuti.approve');
        Route::post('cuti/{id}/reject', [CutiController::class, 'reject'])->name('cuti.reject');

        // Payroll (Admin)
        Route::get('payroll', [PayrollController::class, 'index'])->name('payroll.index');
        Route::get('payroll/create-period', [PayrollController::class, 'createPeriod'])->name('payroll.create-period');
        Route::post('payroll/store-period', [PayrollController::class, 'storePeriod'])->name('payroll.store-period');
        Route::get('payroll/period/{id}', [PayrollController::class, 'showPeriod'])->name('payroll.show-period');
        Route::post('payroll/period/{id}/generate', [PayrollController::class, 'generate'])->name('payroll.generate');
        Route::get('payroll/slip/{id}', [PayrollController::class, 'show'])->name('payroll.show'); // Admin can view slip too

        // Perjalanan Dinas (Admin Approval)
        Route::post('perjalanan-dinas/{id}/approve', [PerjalananDinasController::class, 'approve'])->name('perjalanan-dinas.approve');
        Route::post('perjalanan-dinas/{id}/reject', [PerjalananDinasController::class, 'reject'])->name('perjalanan-dinas.reject');
    });

    // === PEGAWAI ===
    Route::middleware(['role:Pegawai'])->prefix('pegawai')->group(function () {
        // Pegawai Dashboard
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Absensi Features
        Route::get('presensi/create', [PresensiController::class, 'create'])->name('presensi.create');
        Route::post('presensi', [PresensiController::class, 'store'])->name('presensi.store');
        Route::post('presensi/checkout', [PresensiController::class, 'checkOut'])->name('presensi.checkOut');

        // Pengajuan Create
        Route::get('pengajuan-izin', [PengajuanIzinController::class, 'index'])->name('pengajuan-izin.index');
        Route::get('pengajuan-izin/create', [PengajuanIzinController::class, 'create'])->name('pengajuan-izin.create');
        Route::post('pengajuan-izin', [PengajuanIzinController::class, 'store'])->name('pengajuan-izin.store');

        Route::get('lembur', [LemburController::class, 'index'])->name('lembur.index');
        Route::get('lembur/create', [LemburController::class, 'create'])->name('lembur.create');
        Route::post('lembur', [LemburController::class, 'store'])->name('lembur.store');

        Route::get('cuti', [CutiController::class, 'index'])->name('cuti.index');
        Route::get('cuti/create', [CutiController::class, 'create'])->name('cuti.create');
        Route::post('cuti', [CutiController::class, 'store'])->name('cuti.store');

        Route::get('my-payroll', [PayrollController::class, 'userIndex'])->name('payroll.user-index');
        Route::get('my-payroll/{id}', [PayrollController::class, 'show'])->name('payroll.user-show');
    });
});

// === RECRUITMENT AUTH (Public) ===
Route::get('register-career', [App\Http\Controllers\RecruitmentAuthController::class, 'showRegister'])->name('recruitment.register');
Route::post('register-career', [App\Http\Controllers\RecruitmentAuthController::class, 'register'])->name('recruitment.register.post');
Route::get('career/login', [App\Http\Controllers\RecruitmentAuthController::class, 'showLogin'])->name('recruitment.login');
Route::post('career/login', [App\Http\Controllers\RecruitmentAuthController::class, 'login'])->name('recruitment.login.post');

// === RECRUITMENT AUTHENTICATED ===
Route::middleware(['auth', 'permission'])->group(function () {
    // CANDIDATE
    // Route::middleware(['role:Kandidat'])->group(function() { // Or check inside controller
    Route::get('career/dashboard', [App\Http\Controllers\RecruitmentAuthController::class, 'dashboard'])->name('recruitment.dashboard');

    Route::get('career/profile', [App\Http\Controllers\RecruitmentAuthController::class, 'showProfile'])->name('recruitment.profile');
    Route::post('career/profile/update', [App\Http\Controllers\RecruitmentAuthController::class, 'updateProfile'])->name('recruitment.profile.update');

    Route::get('career/vacancies', [App\Http\Controllers\RecruitmentAuthController::class, 'vacancyList'])->name('recruitment.vacancy.list');
    Route::get('career/vacancies/{id}', [App\Http\Controllers\RecruitmentAuthController::class, 'showVacancy'])->name('recruitment.vacancy.show');
    Route::post('career/vacancies/{id}/apply', [App\Http\Controllers\RecruitmentAuthController::class, 'applyVacancy'])->name('recruitment.vacancy.apply');
    Route::get('my-application/{id}', [App\Http\Controllers\RecruitmentAuthController::class, 'showApplicationDetail'])->name('recruitment.application.detail');
    // });

    // ADMIN
    Route::middleware(['role:Super Admin,Admin'])->group(function () {
        Route::get('recruitment/candidates', [App\Http\Controllers\RecruitmentAdminController::class, 'index'])->name('recruitment.admin.index');
        Route::get('recruitment/candidates/{id}', [App\Http\Controllers\RecruitmentAdminController::class, 'show'])->name('recruitment.admin.show');
        Route::post('recruitment/candidates/{id}/approve', [App\Http\Controllers\RecruitmentAdminController::class, 'approve'])->name('recruitment.admin.approve');
        Route::post('recruitment/candidates/{id}/reject', [App\Http\Controllers\RecruitmentAdminController::class, 'reject'])->name('recruitment.admin.reject');

        // Lowongan
        Route::resource('lowongan', App\Http\Controllers\LowonganController::class);
        Route::post('lowongan/{id}/toggle-status', [App\Http\Controllers\LowonganController::class, 'toggleStatus'])->name('lowongan.toggleStatus');

        // Application Process (Lamaran)
        Route::get('recruitment/application/{id}', [App\Http\Controllers\RecruitmentProcessController::class, 'show'])->name('recruitment.application.show');
        Route::post('recruitment/application/{id}/status', [App\Http\Controllers\RecruitmentProcessController::class, 'updateStatus'])->name('recruitment.application.updateStatus');
        Route::post('recruitment/application/{id}/schedule', [App\Http\Controllers\RecruitmentProcessController::class, 'scheduleInterview'])->name('recruitment.application.schedule');
    });
});

// === EMAIL VERIFICATION ROUTES ===
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [App\Http\Controllers\VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [App\Http\Controllers\VerificationController::class, 'verify'])->middleware(['signed'])->name('verification.verify');
    Route::post('/email/verification-notification', [App\Http\Controllers\VerificationController::class, 'resend'])->middleware(['throttle:6,1'])->name('verification.send');
});
