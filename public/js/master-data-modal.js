document.addEventListener('DOMContentLoaded', function () {
    const content = document.getElementById('masterDataModalContent');
    if (!content) return;
    const modal = window.jQuery('#masterDataModal');
    let pending = null;
    let saving = false;
    function initSelect2() {
        if (window.jQuery && window.jQuery.fn.select2) {
            window.jQuery(content).find('.select2').select2({ dropdownParent: modal, width: '100%' });
        }
    }
    function syncJabatanTipeGaji() {
        const checkedRadio = content.querySelector('.jabatan-tipe-gaji:checked');
        const fallbackSelect = content.querySelector('select.jabatan-tipe-gaji');
        const val = checkedRadio ? checkedRadio.value : (fallbackSelect ? fallbackSelect.value : null);
        if (!val) return;
        content.querySelectorAll('input.jabatan-tipe-gaji').forEach(function (radio) {
            const label = radio.closest('label');
            if (label) label.classList.toggle('active', radio.checked);
        });
        const isBulanan = val === 'bulanan';
        const harianWrap = content.querySelector('.jabatan-gaji-harian');
        const bulananWrap = content.querySelector('.jabatan-gaji-bulanan');
        const harianInput = harianWrap ? harianWrap.querySelector('input[name="gaji_per_hari"]') : null;
        const bulananInput = bulananWrap ? bulananWrap.querySelector('input[name="gaji_per_bulan"]') : null;
        if (harianWrap) harianWrap.hidden = isBulanan;
        if (bulananWrap) bulananWrap.hidden = !isBulanan;
        if (harianInput) harianInput.required = !isBulanan;
        if (bulananInput) bulananInput.required = isBulanan;
    }
    async function load(url, title, templateId) {
        if (saving) return;
        if (pending) pending.abort();
        pending = null;
        document.getElementById('masterDataModalLabel').textContent = title;
        const template = templateId ? document.getElementById(templateId) : null;
        if (template) {
            content.removeAttribute('aria-busy');
            content.replaceChildren(template.content.cloneNode(true));
            initSelect2();
            syncJabatanTipeGaji();
            return;
        }
        const controller = new AbortController();
        pending = controller;
        content.textContent = 'Memuat data master...';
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
            syncJabatanTipeGaji();
        } catch (error) {
            if (error.name === 'AbortError' || pending !== controller) return;
            content.textContent = '';
            const message = document.createElement('div');
            message.className = 'alert alert-danger';
            message.setAttribute('role', 'alert');
            message.textContent = 'Tidak dapat memuat data master. Silakan coba kembali.';
            const retry = document.createElement('button');
            retry.type = 'button'; retry.className = 'btn btn-outline-primary master-modal-trigger';
            retry.dataset.url = url; retry.dataset.title = title; retry.textContent = 'Coba Lagi';
            content.append(message, retry);
        } finally {
            if (pending === controller) content.removeAttribute('aria-busy');
        }
    }
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.master-modal-trigger');
        if (button) load(button.dataset.url, button.dataset.title, button.dataset.templateId);
    });
    content.addEventListener('change', function (event) {
        if (event.target.classList.contains('jabatan-tipe-gaji')) {
            syncJabatanTipeGaji();
        }
    });
    content.addEventListener('submit', async function (event) {
        const form = event.target.closest('#masterDataForm');
        if (!form) return;
        event.preventDefault();
        if (saving) return;
        saving = true;
        const submit = form.querySelector('button[type="submit"]');
        const errors = form.querySelector('#masterDataFormErrors');
        errors.hidden = true; submit.disabled = true; form.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(form.action, {
                method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin', body: new FormData(form)
            });
            const result = await response.json();
            if (!response.ok) {
                errors.textContent = result.errors ? Object.values(result.errors).flat().join(' ') : (result.message || 'Gagal menyimpan data.');
                errors.hidden = false; errors.scrollIntoView({ block: 'nearest' }); return;
            }
            window.location.reload();
        } catch (error) {
            errors.textContent = 'Tidak dapat menyimpan data. Periksa koneksi lalu coba kembali.';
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
