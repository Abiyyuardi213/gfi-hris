@php
    $allPermissionKeys = array_keys(config('permissions'));
    $selectedPermissions = old('permissions_submitted') ? old('permissions', []) : ($selectedPermissions ?? []);
    $isFullControl = old('full_control') || (!empty($allPermissionKeys) && count(array_intersect($allPermissionKeys, $selectedPermissions)) === count($allPermissionKeys));
    $fullControlId = 'fullControl_' . \Illuminate\Support\Str::random(6);
@endphp
<div class="permission-editor">
    <input type="hidden" name="permissions_submitted" value="1">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
        <div><h5 class="mb-1 font-weight-bold"><i class="fas fa-key text-primary mr-1"></i> Hak Akses Modul</h5><small class="text-muted">Pilih modul yang dapat dibuka oleh pengguna dengan peran ini.</small></div>
        <div class="btn-group btn-group-sm mt-2" role="group" aria-label="Pilihan hak akses">
            <button type="button" class="btn btn-outline-primary permission-select" data-checked="true">Pilih Semua</button>
            <button type="button" class="btn btn-outline-secondary permission-select" data-checked="false">Kosongkan</button>
        </div>
    </div>
    <div class="alert alert-light border d-flex align-items-center justify-content-between py-2 px-3 mb-3">
        <div class="custom-control custom-switch mb-0">
            <input type="checkbox" class="custom-control-input permission-full-control" id="{{ $fullControlId }}" name="full_control" value="1" @checked($isFullControl)>
            <label class="custom-control-label font-weight-bold text-dark" for="{{ $fullControlId }}" style="cursor:pointer;">
                <i class="fas fa-crown text-warning mr-1" aria-hidden="true"></i> Full Control (Samakan Hak Akses dengan Super Admin)
            </label>
        </div>
        <small class="text-muted d-none d-md-inline">Mengaktifkan seluruh modul &amp; akses admin</small>
    </div>
    <p class="small text-muted">Peran Pegawai tetap menggunakan alur layanan pribadi. Hak akses modul admin berlaku untuk peran admin atau peran khusus.</p>
    @foreach (collect(config('permissions'))->groupBy('group', true) as $groupName => $permissions)
        <fieldset class="border rounded p-3 mb-3">
            <legend class="w-auto px-2 mb-0 h6 font-weight-bold">{{ $groupName }}</legend>
            <div class="row">
                @foreach ($permissions as $key => $permission)
                    <div class="col-md-6 col-lg-4 mb-2">
                        <label class="d-flex align-items-center border rounded p-2 h-100 mb-0 font-weight-normal" style="cursor:pointer; gap:10px;">
                            <input type="checkbox" name="permissions[]" value="{{ $key }}" class="permission-checkbox" @checked(in_array($key, $selectedPermissions, true))>
                            <i class="{{ $permission['icon'] }} text-primary" aria-hidden="true"></i><span>{{ $permission['label'] }}</span>
                        </label>
                    </div>
                @endforeach
            </div>
        </fieldset>
    @endforeach
    <p class="text-muted small"><span class="permission-count">{{ count($selectedPermissions) }}</span> modul dipilih. Tanpa modul terpilih, akses modul akan ditolak. Profil dan notifikasi tetap tersedia.</p>
    @error('permissions')<div class="alert alert-danger">{{ $message }}</div>@enderror
    @error('permissions.*')<div class="alert alert-danger">{{ $message }}</div>@enderror
</div>
