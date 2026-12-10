<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $roleId = $request->query('role_id');
        $status = $request->query('status');
        $profil = $request->query('profil');
        $q = trim((string) $request->query('q', ''));

        $query = User::with([
            'role',
            'pegawai.divisi',
            'pegawai.jabatan',
            'pegawai.kantor',
            'kandidat',
        ])->withCount(['pegawai', 'kandidat']);

        if (!empty($roleId)) {
            $query->where('role_id', $roleId);
        }

        if ($status === '1') {
            $query->where('status', true);
        } elseif ($status === '0') {
            $query->where('status', false);
        }

        if ($profil === 'pegawai') {
            $query->has('pegawai');
        } elseif ($profil === 'kandidat') {
            $query->has('kandidat');
        } elseif ($profil === 'tanpa_profil') {
            $query->doesntHave('pegawai')->doesntHave('kandidat');
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', '%' . $q . '%')
                    ->orWhere('email', 'like', '%' . $q . '%');
            });
        }

        $users = $query->orderBy('created_at', 'asc')->get();

        $roles = Role::orderBy('role_name')->get();

        return view('user.index', compact('users', 'roles', 'roleId', 'status', 'profil', 'q'));
    }

    public function create()
    {
        $roles = Role::where('role_status', true)->get();
        return view('user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role_id'  => 'required|exists:role,id',
            'status'   => 'required|boolean',
            'foto'     => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-user', 'public');
        }

        User::createUser($data);

        if ($request->expectsJson()) {
            if ($request->hasSession()) {
                $request->session()->flash('success', 'User berhasil ditambahkan.');
            }
            return response()->json(['message' => 'User berhasil ditambahkan.'], 201);
        }

        return redirect()
            ->route('user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user  = User::findOrFail($id);
        $roles = Role::where('role_status', true)->get();

        return view('user.edit', compact('user', 'roles'));
    }

    public function show($id)
    {
        $user = User::with([
            'role',
            'pegawai.divisi',
            'pegawai.jabatan',
            'pegawai.kantor',
            'kandidat'
        ])
            ->findOrFail($id);

        if (request()->ajax()) {
            return view('user.detail-content', compact('user'));
        }

        return view('user.show', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role_id'  => 'required|exists:role,id',
            'status'   => 'required|boolean',
            'foto'     => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-user', 'public');
        }

        $user->updateUser($data);

        if ($request->expectsJson()) {
            if ($request->hasSession()) {
                $request->session()->flash('success', 'User berhasil diperbarui.');
            }
            return response()->json(['message' => 'User berhasil diperbarui.']);
        }

        return redirect()
            ->route('user.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->deleteUser();

        return redirect()
            ->route('user.index')
            ->with('success', 'User berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->toggleStatus();

            return response()->json([
                'success' => true,
                'message' => 'Status user berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status user.'
            ], 500);
        }
    }
}
