<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Role extends Model
{
    protected $table = 'role';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'role_name',
        'role_description',
        'role_status',
        'permissions',
    ];

    protected $casts = ['permissions' => 'array', 'role_status' => 'boolean'];

    public function isSuperAdmin(): bool
    {
        return strtolower(trim($this->role_name)) === 'super admin';
    }

    public function isAdminPanelRole(): bool
    {
        return !in_array(strtolower(trim($this->role_name)), ['pegawai', 'kandidat'], true)
            && (in_array(strtolower(trim($this->role_name)), ['super admin', 'admin'], true)
                || $this->permissions !== null);
    }

    public static function permissionForRoute(?string $name): ?string
    {
        foreach (config('permissions') as $key => $permission) {
            if (Str::is($permission['routes'], $name ?? '')) {
                return $key;
            }
        }

        return null;
    }

    public function getEffectivePermissions(): array
    {
        if ($this->isSuperAdmin()) {
            return array_keys(config('permissions'));
        }

        if ($this->permissions !== null) {
            return array_values(array_intersect($this->permissions, array_keys(config('permissions'))));
        }

        // Existing roles retain their previous access until explicitly configured.
        if (strtolower(trim($this->role_name)) === 'admin') {
            return array_values(array_diff(array_keys(config('permissions')), ['absensi_harian', 'slip_gaji']));
        }

        if (strtolower(trim($this->role_name)) === 'pegawai') {
            return ['dashboard', 'absensi_harian', 'rekap_absensi', 'pengajuan_izin', 'lembur', 'cuti', 'perjalanan_dinas', 'slip_gaji'];
        }

        return [];
    }

    public function canAccessRoute(?string $name): bool
    {
        $permission = static::permissionForRoute($name);

        return $this->role_status && ($permission === null || in_array($permission, $this->getEffectivePermissions(), true));
    }

    protected static function booted()
    {
        static::creating(function ($role) {
            if (!$role->id) {
                $role->id = (string) Str::uuid();
            }
        });

        // static::created(function ($role) {
        //     RiwayatAktivitasLog::add(
        //         'role', 'create', "Membuat role {$role->role_name}",
        //         optional(Auth::user())->id
        //     );
        // });

        // static::updated(function ($role) {
        //     RiwayatAktivitasLog::add(
        //         'role', 'update', "Memperbarui role {$role->role_name}",
        //         optional(Auth::user())->id
        //     );
        // });

        // static::deleted(function ($role) {
        //     RiwayatAktivitasLog::add(
        //         'role', 'delete', "Menghapus role {$role->role_name}",
        //         optional(Auth::user())->id
        //     );
        // });
    }

    public static function createRole($data)
    {
        return self::create([
            'role_name'        => $data['role_name'],
            'role_description' => $data['role_description'] ?? null,
            'role_status'      => $data['role_status'] ?? true,
            'permissions'     => $data['permissions'] ?? null,
        ]);
    }

    public function updateRole($data)
    {
        if (array_key_exists('permissions', $data)) {
            $this->permissions = $data['permissions'];
        }
        $this->update([
            'role_name'        => $data['role_name'],
            'role_description' => $data['role_description'] ?? $this->role_description,
            'role_status'      => $data['role_status'] ?? $this->role_status,
        ]);
    }

    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }

    public function deleteRole()
    {
        return $this->delete();
    }

    public function toggleStatus()
    {
        $this->role_status = !$this->role_status;
        $this->save();

        // RiwayatAktivitasLog::add(
        //     'role', 'toggle_status', "Mengubah status role {$this->role_name}",
        //     optional(Auth::user())->id
        // );
    }
}
