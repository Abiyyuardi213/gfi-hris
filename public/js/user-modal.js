document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('userForm');
    if (!form) return;
    const errors = document.getElementById('userFormErrors');
    const field = function (name) { return form.elements.namedItem(name); };
    let saving = false;
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.create-user-btn, .edit-user-btn');
        if (!button) return;
        const editing = button.classList.contains('edit-user-btn');
        form.reset();
        errors.hidden = true;
        errors.textContent = '';
        form.action = button.dataset.url;
        field('_method').value = editing ? 'PUT' : 'POST';
        document.getElementById('userFormModalLabel').textContent = editing ? 'Edit User' : 'Tambah User';
        field('name').value = editing ? button.dataset.name : '';
        field('email').value = editing ? button.dataset.email : '';
        field('status').value = editing ? button.dataset.status : '1';
        Array.from(field('role_id').options).forEach(function (option) {
            option.disabled = option.dataset.active === '0' && !(editing && option.value === button.dataset.roleId);
        });
        field('role_id').value = editing ? button.dataset.roleId : '';
        field('password').required = !editing;
        field('password_confirmation').required = !editing;
        document.getElementById('userPasswordHelp').textContent = editing ? 'Kosongkan jika password tidak ingin diubah. Minimal 6 karakter jika diisi.' : 'Minimal 6 karakter.';
        const photo = document.getElementById('userCurrentPhoto');
        photo.hidden = !(editing && button.dataset.photo);
        if (!photo.hidden) photo.src = button.dataset.photo;
        else photo.removeAttribute('src');
    });
    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (saving) return;
        saving = true;
        const submit = form.querySelector('button[type="submit"]');
        submit.disabled = true;
        form.setAttribute('aria-busy', 'true');
        errors.hidden = true;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                body: new FormData(form)
            });
            const result = await response.json();
            if (!response.ok) {
                errors.textContent = result.errors ? Object.values(result.errors).flat().join(' ') : (result.message || 'Gagal menyimpan pengguna.');
                errors.hidden = false;
                errors.scrollIntoView({ block: 'nearest' });
                return;
            }
            window.location.reload();
        } catch (error) {
            errors.textContent = 'Tidak dapat menyimpan pengguna. Periksa koneksi lalu coba kembali.';
            errors.hidden = false;
        } finally {
            saving = false;
            submit.disabled = false;
            form.removeAttribute('aria-busy');
        }
    });
    if (window.jQuery) {
        const modal = window.jQuery('#userFormModal');
        let returnFromCropper = false;
        modal.on('hide.bs.modal', function (event) {
            if (saving) event.preventDefault();
        }).on('shown.bs.modal', function () { field('name').focus(); });
        // Show the existing cropper separately so Bootstrap focus/backdrops stay consistent.
        window.jQuery('#cropperModal').on('show.bs.modal', function () {
            if (modal.hasClass('show')) {
                returnFromCropper = true;
                modal.modal('hide');
            }
        }).on('shown.bs.modal', function () {
            document.body.classList.add('modal-open');
        }).on('hidden.bs.modal', function () {
            if (returnFromCropper) {
                returnFromCropper = false;
                modal.modal('show');
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const content = document.getElementById('userDetailContent');
    if (!content) return;
    let pendingRequest = null;
    document.addEventListener('click', async function (event) {
        const editButton = event.target.closest('.detail-edit-user-btn');
        if (editButton && window.jQuery) {
            window.jQuery('#userDetailModal').one('hidden.bs.modal', function () {
                window.jQuery('#userFormModal').modal('show');
            }).modal('hide');
            return;
        }
        const button = event.target.closest('.detail-user-btn');
        if (!button) return;
        const template = button.dataset.userId ? document.getElementById('user-detail-template-' + button.dataset.userId) : null;
        if (template) {
            if (pendingRequest) pendingRequest.abort();
            pendingRequest = null;
            content.removeAttribute('aria-busy');
            content.replaceChildren(template.content.cloneNode(true));
            return;
        }
        if (pendingRequest) pendingRequest.abort();
        const controller = new AbortController();
        pendingRequest = controller;
        content.textContent = 'Memuat detail pengguna...';
        content.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(button.dataset.url, {
                headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                signal: controller.signal
            });
            if (!response.ok || response.redirected) throw new Error('Detail unavailable');
            const html = await response.text();
            if (pendingRequest === controller) content.innerHTML = html;
        } catch (error) {
            if (error.name === 'AbortError' || pendingRequest !== controller) return;
            content.textContent = '';
            const message = document.createElement('div');
            message.className = 'alert alert-danger';
            message.setAttribute('role', 'alert');
            message.textContent = 'Tidak dapat memuat detail pengguna. Silakan coba kembali.';
            const retry = document.createElement('button');
            retry.type = 'button';
            retry.className = 'btn btn-outline-primary detail-user-btn';
            retry.dataset.url = button.dataset.url;
            retry.textContent = 'Coba Lagi';
            content.append(message, retry);
        } finally {
            if (pendingRequest === controller) content.removeAttribute('aria-busy');
        }
    });
    if (window.jQuery) {
        window.jQuery('#userDetailModal').on('hidden.bs.modal', function () {
            if (pendingRequest) pendingRequest.abort();
            pendingRequest = null;
            content.textContent = '';
            content.removeAttribute('aria-busy');
        });
    }
});
