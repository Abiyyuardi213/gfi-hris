<?php
// Run with: php tests/role-permissions.php (isolated SQLite memory database).
require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'session.driver' => 'array']);
Illuminate\Support\Facades\DB::purge('sqlite');
Illuminate\Support\Facades\Schema::create('role', function ($table) {
    $table->string('id')->primary();
    $table->string('role_name');
    $table->text('role_description')->nullable();
    $table->boolean('role_status');
    $table->json('permissions')->nullable();
    $table->timestamps();
});
function verify($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
    echo "PASS: $message\n";
}
function forbidden(callable $action, int $status = 403) {
    try { $action(); } catch (Symfony\Component\HttpKernel\Exception\HttpException $e) {
        verify($e->getStatusCode() === $status, 'Forbidden action returns '.$status); return;
    }
    throw new RuntimeException('Expected forbidden action');
}
$super = App\Models\Role::createRole(['role_name' => 'Super Admin', 'role_status' => true]);
$admin = App\Models\Role::createRole(['role_name' => 'Admin', 'role_status' => true]);
$employee = App\Models\Role::createRole(['role_name' => 'Pegawai', 'role_status' => true]);
$limited = App\Models\Role::createRole(['role_name' => 'HR Terbatas', 'role_status' => true, 'permissions' => ['pegawai']]);
$user = new App\Models\User(['name' => 'Permission Test', 'role_id' => $super->id]);
$user->id = 'test-user';
$user->setRelation('role', $super);
auth()->setUser($user);
verify($super->canAccessRoute('role.permissions.update'), 'Super Admin retains full access');
verify($admin->canAccessRoute('payroll.generate'), 'Existing Admin defaults are preserved');
verify($employee->canAccessRoute('payroll.user-show') && !$employee->canAccessRoute('payroll.show'), 'Employee personal payroll stays separate');
verify($limited->canAccessRoute('pegawai.store') && !$limited->canAccessRoute('user.store'), 'Custom role only accesses selected modules');
$controller = new App\Http\Controllers\RoleController();
$controller->updatePermissions(Illuminate\Http\Request::create('/', 'PUT', ['permissions' => ['kota', 'kota']]), $limited->id);
verify($limited->fresh()->permissions === ['kota'], 'Permissions persist and duplicates are removed');
$controller->updatePermissions(Illuminate\Http\Request::create('/', 'PUT'), $limited->id);
verify($limited->fresh()->permissions === [], 'Unchecking all persists an empty permission list');
try {
    $controller->updatePermissions(Illuminate\Http\Request::create('/', 'PUT', ['permissions' => ['invalid-module']]), $limited->id);
    throw new RuntimeException('Invalid permission accepted');
} catch (Illuminate\Validation\ValidationException $e) { verify(true, 'Unknown permission is rejected'); }
forbidden(fn () => $controller->updatePermissions(Illuminate\Http\Request::create('/', 'PUT'), $super->id));
$user->role_id = $admin->id; $user->setRelation('role', $admin);
try {
    $controller->updatePermissions(Illuminate\Http\Request::create('/', 'PUT'), $admin->id);
    throw new RuntimeException('Self lockout permitted');
} catch (Illuminate\Validation\ValidationException $e) { verify(true, 'Own role cannot lose role management access'); }
$user->role_id = $limited->id; $user->setRelation('role', $limited->fresh());
$request = Illuminate\Http\Request::create('/admin/user');
$request->setUserResolver(fn () => $user);
$route = new Illuminate\Routing\Route('GET', '/admin/user', fn () => 'ok');
$route->name('user.index'); $request->setRouteResolver(fn () => $route);
$middleware = new App\Http\Middleware\CheckPermission();
forbidden(fn () => $middleware->handle($request, fn () => response('ok')));
$limited->update(['permissions' => ['user']]); $user->setRelation('role', $limited->fresh());
verify($middleware->handle($request, fn () => response('ok'))->getStatusCode() === 200, 'Allowed URL passes middleware');
$limited->update(['role_status' => false]); $user->setRelation('role', $limited->fresh());
forbidden(fn () => $middleware->handle($request, fn () => response('ok')));
$user->role_id = $super->id; $user->setRelation('role', $super);
view()->share('errors', new Illuminate\Support\ViewErrorBag());
$html = view('role.index', ['roles' => App\Models\Role::all()])->render();
verify(str_contains($html, 'permissionsForm') && str_contains($html, 'role-permissions.js'), 'Role management page renders the permission editor');
$user->role_id = $limited->id; $limited->update(['role_status' => true, 'permissions' => ['pegawai']]); $user->setRelation('role', $limited->fresh());
$html = view('include.adminNavigation')->render();
verify(str_contains($html, route('pegawai.index')) && !str_contains($html, route('user.index')), 'Navbar hides modules denied to the current role');
foreach (app('router')->getRoutes() as $route) {
    if (str_starts_with($route->uri(), 'admin/') || in_array('role:Super Admin,Admin', $route->gatherMiddleware(), true)) {
        verify(App\Models\Role::permissionForRoute($route->getName()) !== null, 'Mapped route: '.$route->getName());
    }
}
echo "All permission checks passed. No local application records changed.\n";
