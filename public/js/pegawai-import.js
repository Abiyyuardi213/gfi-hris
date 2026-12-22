document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('importPegawaiForm');
    if (!form) return;

    const fileInput = document.getElementById('importPegawaiFile');
    const dropzone = document.getElementById('importDropzone');
    const dropzoneTitle = document.getElementById('importDropzoneTitle');
    const selectedFileName = document.getElementById('importSelectedFileName');
    const previewContainer = document.getElementById('importPreviewContainer');
    const previewStatus = document.getElementById('importPreviewStatus');
    const previewError = document.getElementById('importPreviewError');
    const previewBody = document.getElementById('importPreviewBody');
    const confirmBtn = document.getElementById('confirmImportPegawaiBtn');
    const countTotal = document.getElementById('previewCountTotal');
    const countUpdate = document.getElementById('previewCountUpdate');
    const countCreate = document.getElementById('previewCountCreate');
    const countError = document.getElementById('previewCountError');

    let pendingController = null;

    function resetPreview() {
        if (pendingController) pendingController.abort();
        pendingController = null;
        previewContainer.hidden = true;
        previewStatus.hidden = true;
        previewError.hidden = true;
        previewError.textContent = '';
        previewBody.textContent = '';
        confirmBtn.disabled = true;
        if (dropzone) {
            dropzone.classList.remove('border-primary', 'bg-white');
            dropzone.classList.add('bg-light');
        }
        if (dropzoneTitle) dropzoneTitle.textContent = 'Tarik & lepas file Excel di sini, atau klik untuk memilih file';
        if (selectedFileName) selectedFileName.textContent = 'Format: .xlsx, .xls, .csv (maks. 10MB) — Preview tampil otomatis.';
    }

    function setFileLabel(file) {
        if (!file) return;
        const sizeKb = Math.max(1, Math.round(file.size / 1024));
        if (dropzoneTitle) dropzoneTitle.textContent = file.name;
        if (selectedFileName) selectedFileName.textContent = 'Ukuran: ' + sizeKb + ' KB — klik atau tarik file lain untuk mengganti.';
    }

    function assignDroppedFile(file) {
        if (!file) return false;
        const ext = (file.name.split('.').pop() || '').toLowerCase();
        if (!['xlsx', 'xls', 'csv'].includes(ext)) {
            resetPreview();
            previewError.textContent = 'Format file tidak didukung. Gunakan file .xlsx, .xls, atau .csv.';
            previewError.hidden = false;
            return false;
        }
        const dt = new DataTransfer();
        dt.items.add(file);
        fileInput.files = dt.files;
        return true;
    }

    function createCell(text, className) {
        const td = document.createElement('td');
        if (className) td.className = className;
        td.textContent = text;
        return td;
    }

    function createActionBadge(action) {
        const td = document.createElement('td');
        td.className = 'text-center text-nowrap';
        const span = document.createElement('span');
        if (action === 'update') {
            span.className = 'badge badge-info';
            span.textContent = 'Update';
        } else if (action === 'create') {
            span.className = 'badge badge-success';
            span.textContent = 'Baru';
        } else {
            span.className = 'badge badge-danger';
            span.textContent = 'Error';
        }
        td.appendChild(span);
        return td;
    }

    async function runPreview() {
        const file = fileInput.files[0];
        if (!file) {
            resetPreview();
            return;
        }
        setFileLabel(file);

        if (pendingController) pendingController.abort();
        const controller = new AbortController();
        pendingController = controller;

        previewContainer.hidden = true;
        previewError.hidden = true;
        previewStatus.hidden = false;
        confirmBtn.disabled = true;

        const body = new FormData();
        body.append('file', file);
        const tokenInput = form.querySelector('input[name="_token"]');
        if (tokenInput) body.append('_token', tokenInput.value);

        try {
            const response = await fetch(form.dataset.previewUrl, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                body: body,
                signal: controller.signal
            });
            const data = await response.json();
            if (pendingController !== controller) return;

            if (!response.ok) {
                previewError.textContent = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'Gagal memproses preview file.');
                previewError.hidden = false;
                return;
            }

            const summary = data.summary || { total: 0, update_count: 0, create_count: 0, error_count: 0 };
            countTotal.textContent = summary.total;
            countUpdate.textContent = summary.update_count;
            countCreate.textContent = summary.create_count;
            countError.textContent = summary.error_count;

            previewBody.textContent = '';
            (data.rows || []).forEach(function (row) {
                const tr = document.createElement('tr');
                if (row.action === 'error') tr.className = 'table-danger';
                tr.appendChild(createCell(String(row.row_num), 'text-center'));
                tr.appendChild(createActionBadge(row.action));
                tr.appendChild(createCell(row.nip, 'text-nowrap'));
                tr.appendChild(createCell(row.nik, 'text-nowrap'));
                tr.appendChild(createCell(row.nama_lengkap));
                tr.appendChild(createCell(row.jabatan + ' / ' + row.divisi));
                tr.appendChild(createCell(row.status_pegawai + (row.masa_kontrak !== '-' ? ' (' + row.masa_kontrak + ')' : '')));
                tr.appendChild(createCell(row.details, row.action === 'error' ? 'text-danger font-weight-bold' : 'small'));
                previewBody.appendChild(tr);
            });

            previewContainer.hidden = false;
            const validTotal = (summary.update_count || 0) + (summary.create_count || 0);
            confirmBtn.disabled = summary.error_count > 0 || validTotal === 0;
        } catch (err) {
            if (err.name === 'AbortError' || pendingController !== controller) return;
            previewError.textContent = 'Gagal memuat preview file Excel. Pastikan format file benar.';
            previewError.hidden = false;
        } finally {
            if (pendingController === controller) {
                previewStatus.hidden = true;
            }
        }
    }

    fileInput.addEventListener('change', runPreview);

    if (dropzone) {
        dropzone.addEventListener('click', function () {
            fileInput.click();
        });
        ['dragenter', 'dragover'].forEach(function (evtName) {
            dropzone.addEventListener(evtName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('border-primary', 'bg-white');
                dropzone.classList.remove('bg-light');
            });
        });
        ['dragleave', 'drop'].forEach(function (evtName) {
            dropzone.addEventListener(evtName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('border-primary', 'bg-white');
                dropzone.classList.add('bg-light');
            });
        });
        dropzone.addEventListener('drop', function (e) {
            const files = e.dataTransfer && e.dataTransfer.files;
            if (!files || !files.length) return;
            if (assignDroppedFile(files[0])) {
                runPreview();
            }
        });
    }

    if (window.jQuery) {
        window.jQuery('#importPegawaiModal').on('hidden.bs.modal', function () {
            form.reset();
            resetPreview();
        });
    }
});
