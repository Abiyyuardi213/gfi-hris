document.addEventListener('DOMContentLoaded', function () {
    function updateCount(editor) {
        const checkboxes = editor.querySelectorAll('.permission-checkbox');
        const checkedCount = editor.querySelectorAll('.permission-checkbox:checked').length;
        editor.querySelector('.permission-count').textContent = checkedCount;
        const fullControl = editor.querySelector('.permission-full-control');
        if (fullControl) {
            fullControl.checked = checkboxes.length > 0 && checkedCount === checkboxes.length;
        }
    }
    document.querySelectorAll('.permission-editor').forEach(function (editor) {
        editor.addEventListener('change', function (event) {
            if (event.target.classList.contains('permission-full-control')) {
                const checked = event.target.checked;
                editor.querySelectorAll('.permission-checkbox:not(:disabled)').forEach(function (checkbox) {
                    checkbox.checked = checked;
                });
            }
            updateCount(editor);
        });
        editor.querySelectorAll('.permission-select').forEach(function (button) {
            button.addEventListener('click', function () {
                editor.querySelectorAll('.permission-checkbox:not(:disabled)').forEach(function (checkbox) {
                    checkbox.checked = button.dataset.checked === 'true';
                });
                updateCount(editor);
            });
        });
    });
    function getPermissionsMap() {
        const el = document.getElementById('rolePermissionsMap');
        if (!el) return {};
        try {
            return JSON.parse(el.textContent || '{}') || {};
        } catch (e) {
            return {};
        }
    }
    const rolePermissionsMap = getPermissionsMap();
    function getButtonPermissions(button) {
        const roleId = button.getAttribute('data-role-id');
        if (roleId && Object.prototype.hasOwnProperty.call(rolePermissionsMap, roleId)) {
            const mapped = rolePermissionsMap[roleId];
            return Array.isArray(mapped) ? mapped : Object.values(mapped || {});
        }
        return parsePermissions(button.getAttribute('data-permissions'));
    }
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.manage-permissions-btn');
        if (!button) return;
        const form = document.getElementById('permissionsForm');
        const permissions = getButtonPermissions(button);
        const locked = button.dataset.locked === 'true';
        form.action = button.dataset.url;
        document.getElementById('permissionRoleName').textContent = button.dataset.name;
        form.querySelectorAll('.permission-checkbox').forEach(function (checkbox) {
            const checked = permissions.includes(checkbox.value);
            checkbox.checked = checked;
            checkbox.defaultChecked = checked;
            checkbox.disabled = locked;
        });
        form.querySelectorAll('.permission-select, .permission-full-control, button[type="submit"]').forEach(function (control) { control.disabled = locked; });
        document.getElementById('superAdminPermissionNotice').hidden = !locked;
        updateCount(form.querySelector('.permission-editor'));
    });
    function parsePermissions(raw) {
        if (!raw) return [];
        try {
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : Object.values(parsed || {});
        } catch (e) {
            return [];
        }
    }
    const roleForm = document.getElementById('roleForm');
    if (roleForm) {
        const errorBox = document.getElementById('roleFormErrors');
        let saving = false;
        function populateRoleForm(button) {
            if (!button) return;
            roleForm.reset();
            errorBox.hidden = true;
            errorBox.textContent = '';
            const editing = button.classList.contains('edit-role-btn');
            roleForm.action = button.dataset.url || '';
            roleForm.elements._method.value = editing ? 'PUT' : 'POST';
            document.getElementById('roleFormModalLabel').textContent = editing ? 'Edit Peran' : 'Tambah Peran';
            roleForm.elements.role_name.value = editing ? (button.dataset.name || '') : '';
            roleForm.elements.role_description.value = editing ? (button.dataset.description || '') : '';
            roleForm.elements.role_status.value = editing ? (button.dataset.status || '1') : '1';
            const permissions = editing ? getButtonPermissions(button) : [];
            roleForm.querySelectorAll('.permission-checkbox').forEach(function (checkbox) {
                const checked = permissions.includes(checkbox.value);
                checkbox.checked = checked;
                checkbox.defaultChecked = checked;
            });
            updateCount(roleForm.querySelector('.permission-editor'));
        }
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.create-role-btn, .edit-role-btn');
            if (!button) return;
            populateRoleForm(button);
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
            window.jQuery('#roleFormModal').on('show.bs.modal', function (event) {
                if (event.relatedTarget && event.relatedTarget.matches('.create-role-btn, .edit-role-btn')) {
                    populateRoleForm(event.relatedTarget);
                }
            }).on('hide.bs.modal', function (event) {
                if (saving) event.preventDefault();
            }).on('shown.bs.modal', function () {
                roleForm.elements.role_name.focus();
            });
        }
    }

});
