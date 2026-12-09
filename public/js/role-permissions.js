document.addEventListener('DOMContentLoaded', function () {
    function updateCount(editor) {
        editor.querySelector('.permission-count').textContent = editor.querySelectorAll('.permission-checkbox:checked').length;
    }
    document.querySelectorAll('.permission-editor').forEach(function (editor) {
        editor.addEventListener('change', function () { updateCount(editor); });
        editor.querySelectorAll('.permission-select').forEach(function (button) {
            button.addEventListener('click', function () {
                editor.querySelectorAll('.permission-checkbox:not(:disabled)').forEach(function (checkbox) {
                    checkbox.checked = button.dataset.checked === 'true';
                });
                updateCount(editor);
            });
        });
    });
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.manage-permissions-btn');
        if (!button) return;
        const form = document.getElementById('permissionsForm');
        const permissions = JSON.parse(button.dataset.permissions);
        const locked = button.dataset.locked === 'true';
        form.action = button.dataset.url;
        document.getElementById('permissionRoleName').textContent = button.dataset.name;
        form.querySelectorAll('.permission-checkbox').forEach(function (checkbox) {
            checkbox.checked = permissions.includes(checkbox.value);
            checkbox.disabled = locked;
        });
        form.querySelectorAll('.permission-select, button[type="submit"]').forEach(function (control) { control.disabled = locked; });
        document.getElementById('superAdminPermissionNotice').hidden = !locked;
        updateCount(form.querySelector('.permission-editor'));
    });
    const roleForm = document.getElementById('roleForm');
    if (roleForm) {
        const errorBox = document.getElementById('roleFormErrors');
        let saving = false;
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.create-role-btn, .edit-role-btn');
            if (!button) return;
            roleForm.reset();
            errorBox.hidden = true;
            errorBox.textContent = '';
            const editing = button.classList.contains('edit-role-btn');
            roleForm.action = button.dataset.url;
            roleForm.elements._method.value = editing ? 'PUT' : 'POST';
            document.getElementById('roleFormModalLabel').textContent = editing ? 'Edit Peran' : 'Tambah Peran';
            roleForm.elements.role_name.value = editing ? button.dataset.name : '';
            roleForm.elements.role_description.value = editing ? button.dataset.description : '';
            roleForm.elements.role_status.value = editing ? button.dataset.status : '1';
            const permissions = editing ? JSON.parse(button.dataset.permissions) : [];
            roleForm.querySelectorAll('.permission-checkbox').forEach(function (checkbox) {
                checkbox.checked = permissions.includes(checkbox.value);
            });
            updateCount(roleForm.querySelector('.permission-editor'));
        });
        // Keep the form open with its current values when validation fails.
        roleForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            if (saving) return;
            saving = true;
            const submit = roleForm.querySelector('button[type="submit"]');
            submit.disabled = true;
            roleForm.setAttribute('aria-busy', 'true');
            errorBox.hidden = true;
            try {
                const response = await fetch(roleForm.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    body: new FormData(roleForm)
                });
                const result = await response.json();
                if (!response.ok) {
                    errorBox.textContent = result.errors ? Object.values(result.errors).flat().join(' ') : (result.message || 'Gagal menyimpan peran.');
                    errorBox.hidden = false;
                    errorBox.scrollIntoView({ block: 'nearest' });
                    return;
                }
                window.location.reload();
            } catch (error) {
                errorBox.textContent = 'Tidak dapat menyimpan peran. Periksa koneksi lalu coba kembali.';
                errorBox.hidden = false;
            } finally {
                saving = false;
                submit.disabled = false;
                roleForm.removeAttribute('aria-busy');
            }
        });
        if (window.jQuery) {
            window.jQuery('#roleFormModal').on('hide.bs.modal', function (event) {
                if (saving) event.preventDefault();
            }).on('shown.bs.modal', function () {
                roleForm.elements.role_name.focus();
            });
        }
    }

});
