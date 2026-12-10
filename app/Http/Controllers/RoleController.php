<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $penggunaan = $request->query('penggunaan');
        $q = trim((string) $request->query('q', ''));

        $query = Role::withCount('users');

        if ($status === '1') {
            $query->where('role_status', true);
        } elseif ($status === '0') {
            $query->where('role_status', false);
        }

        if ($penggunaan === 'digunakan') {
            $query->has('users');
        } elseif ($penggunaan === 'belum') {
            $query->doesntHave('users');
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('role_name', 'like', '%' . $q . '%')
                    ->orWhere('role_description', 'like', '%' . $q . '%');
            });
        }

        $roles = $query->orderBy('created_at', 'asc')->get();

        return view('role.index', compact('roles', 'status', 'penggunaan', 'q'));
    }

    public function create()
    {
        return view('role.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'role_name' => 'required|string|max:255',
            'role_description' => 'nullable|string',
            'role_status' => 'required|boolean',
        ]);

        $data = $request->only('role_name', 'role_description', 'role_status');
        $data['permissions'] = $this->validatedPermissions($request);
        if (strtolower(trim($data['role_name'])) === 'super admin') {
            throw ValidationException::withMessages(['role_name' => 'Peran Super Admin sudah disediakan oleh sistem.']);
        }
        Role::createRole($data);

        if ($request->expectsJson()) {
            if ($request->hasSession()) {
                $request->session()->flash('success', 'Peran berhasil ditambahkan.');
            }
            return response()->json(['message' => 'Peran berhasil ditambahkan.'], 201);
        }

        return redirect()->route('role.index')->with('success', 'Role berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        return view('role.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'role_name' => 'required|string|max:255',
            'role_description' => 'nullable|string',
            'role_status' => 'required|boolean',
        ]);

        $role = Role::findOrFail($id);
        $this->guardSuperAdmin($role);
        $data = $request->only('role_name', 'role_description', 'role_status');
        if (strtolower(trim($data['role_name'])) === 'super admin') {
            throw ValidationException::withMessages(['role_name' => 'Nama Super Admin dilindungi oleh sistem.']);
        }
        if ($request->has('permissions_submitted')) {
            $data['permissions'] = $this->validatedPermissions($request, $role);
        }
        if ($role->id === auth()->user()->role_id && !$request->boolean('role_status')) {
            throw ValidationException::withMessages(['role_status' => 'Anda tidak dapat menonaktifkan peran sendiri.']);
        }
        $role->updateRole($data);

        if ($request->expectsJson()) {
            if ($request->hasSession()) {
                $request->session()->flash('success', 'Peran berhasil diperbarui.');
            }
            return response()->json(['message' => 'Peran berhasil diperbarui.']);
        }

        return redirect()->route('role.index')->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $this->guardSuperAdmin($role);
        if (\App\Models\User::where('role_id', $role->id)->exists()) {
            return back()->with('error', 'Peran masih digunakan oleh pengguna dan tidak dapat dihapus.');
        }
        $role->deleteRole();

        return redirect()->route('role.index')->with('success', 'Role berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        $role = Role::findOrFail($id);
        $this->guardSuperAdmin($role);
        abort_if($role->id === auth()->user()->role_id, 422, 'Anda tidak dapat mengubah status peran sendiri.');
        try {
            $role = Role::findOrFail($id);
            $role->toggleStatus();

            return response()->json([
                'success' => true,
                'message' => 'Status role berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status.'
            ], 500);
        }
    }

    public function updatePermissions(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $this->guardSuperAdmin($role);
        $role->update(['permissions' => $this->validatedPermissions($request, $role)]);

        return redirect()->route('role.index')->with('success', "Hak akses peran {$role->role_name} berhasil disimpan.");
    }

    private function guardSuperAdmin(Role $role): void
    {
        abort_if($role->isSuperAdmin(), 403, 'Peran Super Admin dilindungi dan selalu memiliki akses penuh.');
    }

    private function validatedPermissions(Request $request, ?Role $role = null): array
    {
        if ($request->boolean('full_control')) {
            return array_keys(config('permissions'));
        }

        $data = $request->validate([
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['string', Rule::in(array_keys(config('permissions')))],
        ]);
        $permissions = array_values(array_unique($data['permissions'] ?? []));
        if ($role && $role->id === auth()->user()->role_id && !in_array('role', $permissions, true)) {
            throw ValidationException::withMessages(['permissions' => 'Pertahankan akses Master Peran pada peran sendiri agar pengelolaan hak akses tetap tersedia.']);
        }

        return $permissions;
    }
}
