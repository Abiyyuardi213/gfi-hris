document.addEventListener('DOMContentLoaded', function () {
    const content = document.getElementById('kantorModalContent');
    if (!content) return;
    const modal = window.jQuery('#kantorModal');
    let pending = null;
    let saving = false;
    let map = null;
    function clearMap() { if (map) { map.remove(); map = null; } }
    function initializeMap() {
        const target = document.getElementById('kantorDetailMap');
        if (!target || !window.L || map) return;
        const latitude = Number(target.dataset.latitude), longitude = Number(target.dataset.longitude);
        if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) return;
        map = L.map(target).setView([latitude, longitude], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
        const popup = document.createElement('div');
        popup.textContent = target.dataset.name + ' - Lokasi Absensi';
        L.marker([latitude, longitude]).addTo(map).bindPopup(popup).openPopup();
        const radius = Number(target.dataset.radius);
        if (Number.isFinite(radius) && radius > 0) L.circle([latitude, longitude], { color: 'red', fillOpacity: .2, radius: radius }).addTo(map);
        map.invalidateSize();
    }
    function initSelect2() {
        if (window.jQuery && window.jQuery.fn.select2) {
            window.jQuery(content).find('.select2').select2({ dropdownParent: modal, width: '100%', placeholder: '-- Pilih Kota --', allowClear: true });
        }
    }
    async function load(url, title, templateId) {
        if (saving) return;
        if (pending) pending.abort();
        pending = null;
        document.getElementById('kantorModalLabel').textContent = title;
        clearMap();
        const template = templateId ? document.getElementById(templateId) : null;
        if (template) {
            content.removeAttribute('aria-busy');
            content.replaceChildren(template.content.cloneNode(true));
            if (modal.hasClass('show')) initializeMap();
            initSelect2();
            return;
        }
        const controller = new AbortController();
        pending = controller;
        content.textContent = 'Memuat data kantor...';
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
            if (modal.hasClass('show')) initializeMap();
            initSelect2();
        } catch (error) {
            if (error.name === 'AbortError' || pending !== controller) return;
            content.textContent = '';
            const message = document.createElement('div');
            message.className = 'alert alert-danger';
            message.setAttribute('role', 'alert');
            message.textContent = 'Tidak dapat memuat data kantor. Silakan coba kembali.';
            const retry = document.createElement('button');
            retry.type = 'button'; retry.className = 'btn btn-outline-primary kantor-modal-trigger';
            retry.dataset.url = url; retry.dataset.title = title; retry.textContent = 'Coba Lagi';
            content.append(message, retry);
        } finally {
            if (pending === controller) content.removeAttribute('aria-busy');
        }
    }
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.kantor-modal-trigger');
        if (button) load(button.dataset.url, button.dataset.title, button.dataset.templateId);
    });
    content.addEventListener('submit', async function (event) {
        const form = event.target.closest('#kantorForm');
        if (!form) return;
        event.preventDefault();
        if (saving) return;
        saving = true;
        const submit = form.querySelector('button[type="submit"]');
        const errors = form.querySelector('#kantorFormErrors');
        errors.hidden = true; submit.disabled = true; form.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(form.action, {
                method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin', body: new FormData(form)
            });
            const result = await response.json();
            if (!response.ok) {
                errors.textContent = result.errors ? Object.values(result.errors).flat().join(' ') : (result.message || 'Gagal menyimpan kantor.');
                errors.hidden = false; errors.scrollIntoView({ block: 'nearest' }); return;
            }
            window.location.reload();
        } catch (error) {
            errors.textContent = 'Tidak dapat menyimpan kantor. Periksa koneksi lalu coba kembali.';
            errors.hidden = false;
        } finally {
            saving = false; submit.disabled = false; form.removeAttribute('aria-busy');
        }
    });
    modal.on('shown.bs.modal', function () { initializeMap(); if (map) map.invalidateSize(); });
    modal.on('hide.bs.modal', function (event) {
        if (saving) event.preventDefault();
    }).on('hidden.bs.modal', function () {
        if (pending) pending.abort();
        pending = null;
        clearMap();
        content.textContent = ''; content.removeAttribute('aria-busy');
    });
});
