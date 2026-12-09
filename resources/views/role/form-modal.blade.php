<div class="modal fade" id="roleFormModal" tabindex="-1" aria-labelledby="roleFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-navy">
                <h5 class="modal-title" id="roleFormModalLabel">Tambah Peran</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="roleForm" method="POST" class="d-flex flex-column" style="min-height:0; overflow:hidden;">
                @csrf
                <input type="hidden" name="_method" value="POST">
                <div class="modal-body">
                    <div class="alert alert-danger" id="roleFormErrors" role="alert" hidden></div>
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label for="modalRoleName">Nama Peran</label>
                            <input type="text" class="form-control" id="modalRoleName" name="role_name" maxlength="255" required autocomplete="off" placeholder="Masukkan nama peran">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="modalRoleStatus">Status</label>
                            <select class="form-control" id="modalRoleStatus" name="role_status" required><option value="1">Aktif</option><option value="0">Nonaktif</option></select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="modalRoleDescription">Deskripsi</label>
                        <textarea class="form-control" id="modalRoleDescription" name="role_description" rows="2" placeholder="Masukkan deskripsi peran"></textarea>
                    </div>
                    @include('role.permission-fields', ['selectedPermissions' => []])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
