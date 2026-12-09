<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    public function handle(Request $request, Closure $next)
    {
        $role = $request->user()?->role;
        abort_unless($role && $role->role_status, 403, 'Peran Anda tidak aktif atau belum ditentukan.');
        if ($request->routeIs('dashboard', 'admin.dashboard') && !$role->canAccessRoute('dashboard')) {
            return redirect()->route('profile.index');
        }
        abort_unless($role->canAccessRoute($request->route()?->getName()), 403, 'Anda tidak memiliki hak akses untuk membuka modul ini.');

        return $next($request);
    }
}
