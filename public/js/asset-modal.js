document.addEventListener('DOMContentLoaded', function () {
    const content = document.getElementById('assetModalContent');
    if (!content) return;
    const modal = window.jQuery('#assetModal');
    let pending = null;
    let saving = false;
    function initSelect2() {
        if (window.jQuery && window.jQuery.fn.select2) {
            window.jQuery(content).find('.select2').select2({ dropdownParent: modal, width: '100%' });
        }
    }
    async function load(url, title, templateId) {
        if (saving) return;
        if (pending) pending.abort();
        pending = null;
        document.getElementById('assetModalLabel').textContent = title;
        const template = templateId ? document.getElementById(templateId) : null;
        if (template) {
            content.removeAttribute('aria-busy');
            content.replaceChildren(template.content.cloneNode(true));
            initSelect2();
            return;
        }
        const controller = new AbortController();
        pending = controller;
        content.textContent = 'Memuat data aset...';
        content.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(url, {
                headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin', signal: controller.signal
            });
            if (!response.ok || response.redirected) throw new Error('Load failed');
            const html = await response.text();
            if (pending !== controller) return;
            content.innerHTML = html;
            initSelect2();
        } catch (error) {
            if (error.name === 'AbortError' || pending !== controller) return;
            content.textContent = '';
            const message = document.createElement('div');
            message.className = 'alert alert-danger';
            message.setAttribute('role', 'alert');
            message.textContent = 'Tidak dapat memuat data aset. Silakan coba kembali.';
            const retry = document.createElement('button');
            retry.type = 'button'; retry.className = 'btn btn-outline-primary asset-modal-trigger';
            retry.dataset.url = url; retry.dataset.title = title; retry.textContent = 'Coba Lagi';
            content.append(message, retry);
        } finally {
            if (pending === controller) content.removeAttribute('aria-busy');
        }
    }
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.asset-modal-trigger');
        if (button) load(button.dataset.url, button.dataset.title, button.dataset.templateId);
    });
    content.addEventListener('change', function (event) {
        if (!event.target.matches('.custom-file-input')) return;
        const label = event.target.parentElement.querySelector('.custom-file-label');
        if (label) label.textContent = event.target.files[0]?.name || 'Pilih foto...';
    });
    content.addEventListener('submit', async function (event) {
        const form = event.target.closest('#assetForm');
        if (!form) return;
        event.preventDefault();
        if (saving) return;
        saving = true;
        const submit = form.querySelector('button[type="submit"]');
        const errors = form.querySelector('#assetFormErrors');
        errors.hidden = true; submit.disabled = true; form.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(form.action, {
                method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin', body: new FormData(form)
            });
            const result = await response.json();
            if (!response.ok) {
                errors.textContent = result.errors ? Object.values(result.errors).flat().join(' ') : (result.message || 'Gagal menyimpan aset.');
                errors.hidden = false; errors.scrollIntoView({ block: 'nearest' }); return;
            }
            window.location.reload();
        } catch (error) {
            errors.textContent = 'Tidak dapat menyimpan aset. Periksa koneksi lalu coba kembali.';
            errors.hidden = false;
        } finally {
            saving = false; submit.disabled = false; form.removeAttribute('aria-busy');
        }
    });
    modal.on('hide.bs.modal', function (event) {
        if (saving) event.preventDefault();
    }).on('hidden.bs.modal', function () {
        if (pending) pending.abort();
        pending = null;
        content.textContent = ''; content.removeAttribute('aria-busy');
    });
});
