document.addEventListener('DOMContentLoaded', function () {
    const statusSelect = document.querySelector('select[name="status_pegawai_id"]');
    const tanggalMasukInput = document.querySelector('input[name="tanggal_masuk"]');
    const masaKontrakSelect = document.getElementById('masa_kontrak');
    const tanggalHabisInput = document.getElementById('tanggal_kontrak_habis');

    if (!tanggalMasukInput || !masaKontrakSelect || !tanggalHabisInput) return;

    function addMonthsNoOverflow(dateStr, months) {
        const parts = dateStr.split('-').map(Number);
        if (parts.length !== 3 || parts.some(isNaN)) return '';
        const year = parts[0];
        const monthIndex = parts[1] - 1;
        const day = parts[2];

        const targetMonthTotal = monthIndex + months;
        const targetYear = year + Math.floor(targetMonthTotal / 12);
        const targetMonth = targetMonthTotal % 12;
        const lastDayOfTargetMonth = new Date(targetYear, targetMonth + 1, 0).getDate();
        const clampedDay = Math.min(day, lastDayOfTargetMonth);

        const mm = String(targetMonth + 1).padStart(2, '0');
        const dd = String(clampedDay).padStart(2, '0');
        return targetYear + '-' + mm + '-' + dd;
    }

    function isKontrakStatus() {
        if (!statusSelect || statusSelect.selectedIndex < 0) return true;
        const selected = statusSelect.options[statusSelect.selectedIndex];
        if (!selected || !selected.value) return true;
        return selected.text.toLowerCase().includes('kontrak');
    }

    function syncKontrakFields() {
        const isKontrak = isKontrakStatus();
        if (!isKontrak) {
            masaKontrakSelect.value = '';
            masaKontrakSelect.disabled = true;
            tanggalHabisInput.value = '';
            return;
        }

        masaKontrakSelect.disabled = false;
        const months = parseInt(masaKontrakSelect.value, 10);
        if (!tanggalMasukInput.value || !months) {
            tanggalHabisInput.value = '';
            return;
        }
        tanggalHabisInput.value = addMonthsNoOverflow(tanggalMasukInput.value, months);
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', syncKontrakFields);
    }
    tanggalMasukInput.addEventListener('change', syncKontrakFields);
    masaKontrakSelect.addEventListener('change', syncKontrakFields);

    syncKontrakFields();
});
