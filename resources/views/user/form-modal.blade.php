<div class="modal fade" id="userFormModal" tabindex="-1" aria-labelledby="userFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-navy">
                <h5 class="modal-title" id="userFormModalLabel">Tambah User</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="userForm" method="POST" enctype="multipart/form-data" class="d-flex flex-column" style="min-height:0; overflow:hidden;">
                @csrf
                <input type="hidden" name="_method" value="POST">
                <div class="modal-body">
                    <div class="alert alert-danger" id="userFormErrors" role="alert" hidden></div>
                    <div class="row">
                        <div class="col-md-6 form-group"><label for="modalUserName">Nama Lengkap</label><input type="text" class="form-control" id="modalUserName" name="name" maxlength="255" required autocomplete="off"></div>
                        <div class="col-md-6 form-group"><label for="modalUserEmail">Email</label><input type="email" class="form-control" id="modalUserEmail" name="email" required autocomplete="off"></div>
                        <div class="col-md-6 form-group"><label for="modalUserPassword">Password</label><input type="password" class="form-control" id="modalUserPassword" name="password" minlength="6" autocomplete="new-password" required aria-describedby="userPasswordHelp"><small id="userPasswordHelp" class="text-muted">Minimal 6 karakter.</small></div>
                        <div class="col-md-6 form-group"><label for="modalUserPasswordConfirmation">Konfirmasi Password</label><input type="password" class="form-control" id="modalUserPasswordConfirmation" name="password_confirmation" minlength="6" autocomplete="new-password" required></div>
                        <div class="col-md-6 form-group">
                            <label for="modalUserRole">Role</label>
                            <select class="form-control" id="modalUserRole" name="role_id" required>
                                <option value="">-- Pilih Role --</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" data-active="{{ $role->role_status ? '1' : '0' }}">{{ $role->role_name }}{{ $role->role_status ? '' : ' (Nonaktif)' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group"><label for="modalUserStatus">Status</label><select class="form-control" id="modalUserStatus" name="status" required><option value="1">Aktif</option><option value="0">Nonaktif</option></select></div>
                    </div>
                    <div class="form-group">
                        <label for="modalUserPhoto">Foto Profil</label>
                        <div class="mb-2"><img id="userCurrentPhoto" alt="Foto profil saat ini" style="width:90px; height:90px; object-fit:cover; border-radius:8px;" hidden></div>
                        <input type="file" name="foto" id="modalUserPhoto" class="form-control-file crop-image-input" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">Maksimal 2 MB. Kosongkan untuk mempertahankan foto saat edit.</small>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button></div>
            </form>
        </div>
    </div>
</div>
