<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Buat Pengajuan</title>
    <link rel="icon" type="image/png" href="{{ asset('image/dropcore-icon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600&display=swap"
        rel="stylesheet">
    <style>
        .booking-cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        }
        .booking-cal-weekday {
            text-align: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: #6c757d;
            padding: 6px 0;
            text-transform: uppercase;
        }
        .booking-cal-day {
            height: 40px;
            border: 1px solid #dee2e6;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            position: relative;
            user-select: none;
            transition: background-color 0.12s ease, color 0.12s ease, border-color 0.12s ease;
        }
        .booking-cal-day:hover:not(.is-disabled):not(.is-empty) {
            border-color: #007bff;
            background: #e9f3ff;
        }
        .booking-cal-day.is-empty {
            border-color: transparent;
            background: transparent;
            cursor: default;
        }
        .booking-cal-day.is-today {
            border-color: #17a2b8;
            box-shadow: inset 0 0 0 1px #17a2b8;
        }
        .booking-cal-day.is-in-range,
        .booking-cal-day.is-hover-range {
            background: #cfe5ff;
            border-color: #9ec5fe;
            color: #004085;
        }
        .booking-cal-day.is-start,
        .booking-cal-day.is-end {
            background: #007bff !important;
            border-color: #0069d9 !important;
            color: #fff !important;
        }
        .booking-cal-day.is-booked-approved {
            background: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            cursor: not-allowed;
            text-decoration: line-through;
        }
        .booking-cal-day.is-booked-pending {
            background: #fff3cd;
            border-color: #ffeeba;
            color: #856404;
            cursor: not-allowed;
        }
        .booking-legend-dot {
            display: inline-block;
            width: 12px;
            height: 12px;
            border: 1px solid rgba(0, 0, 0, 0.15);
            vertical-align: middle;
            margin-right: 4px;
        }
    </style>
</head>

<body class="hold-transition layout-top-nav hris-admin-layout">
    <div class="wrapper">
        @include('include.navbarSistem')
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Buat Pengajuan Izin / Sakit / Cuti</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <form action="{{ route('pengajuan-izin.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- KIRI: Form Pengajuan -->
                            <div class="col-lg-7 mb-3">
                                <div class="card card-primary h-100">
                                    <div class="card-header">
                                        <h3 class="card-title"><i class="fas fa-edit mr-1"></i> Form Pengajuan</h3>
                                    </div>
                                    <div class="card-body">
                                        @if (session('error'))
                                            <div class="alert alert-danger alert-dismissible fade show">
                                                <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
                                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                            </div>
                                        @endif

                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul class="mb-0 pl-3">
                                                    @foreach ($errors->all() as $err)
                                                        <li>{{ $err }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <div id="infoSisaCuti" class="alert alert-info" style="{{ old('jenis_izin') === 'Cuti' ? '' : 'display: none;' }}">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Sisa Cuti Tahunan Anda: <strong id="sisaCutiValue">{{ $pegawai->sisa_cuti ?? 0 }}</strong> Hari
                                        </div>

                                        <div class="form-group">
                                            <label>Jenis Pengajuan</label>
                                            <select name="jenis_izin" id="jenisIzinSelect" class="form-control" required>
                                                <option value="">-- Pilih Jenis --</option>
                                                <option value="Sakit" {{ old('jenis_izin') === 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                                <option value="Izin" {{ old('jenis_izin') === 'Izin' ? 'selected' : '' }}>Izin</option>
                                                <option value="Cuti" {{ old('jenis_izin') === 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                            </select>
                                        </div>

                                        <div class="form-group" id="jenisCutiGroup" style="{{ old('jenis_izin') === 'Cuti' ? '' : 'display: none;' }}">
                                            <label>Kategori / Jenis Cuti</label>
                                            <select name="jenis_cuti_id" id="jenisCutiSelect" class="form-control">
                                                <option value="">-- Pilih Jenis Cuti --</option>
                                                @foreach ($jenisCutis as $jc)
                                                    <option value="{{ $jc->id }}" {{ old('jenis_cuti_id') == $jc->id ? 'selected' : '' }}>
                                                        {{ $jc->nama_jenis }} (Kuota Default: {{ $jc->kuota }} hari)
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div id="kuotaWarning" class="alert alert-warning d-none py-2 small">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            Durasi cuti melebihi sisa kuota cuti Anda ({{ $pegawai->sisa_cuti ?? 0 }} hari).
                                        </div>

                                        <div class="form-group">
                                            <label>Keterangan / Alasan</label>
                                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Tuliskan alasan pengajuan secara jelas..." required>{{ old('keterangan') }}</textarea>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Kontak Darurat (Opsional)</label>
                                                    <input type="text" name="kontak_darurat" class="form-control"
                                                        value="{{ old('kontak_darurat') }}" placeholder="Contoh: 0812xxxxxxxx">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Delegasi Tugas / PIC Pengganti (Opsional)</label>
                                                    <select name="delegasi_pegawai_id" class="form-control">
                                                        <option value="">-- Tidak Ada / Opsional --</option>
                                                        @foreach ($rekanPegawais as $rekan)
                                                            <option value="{{ $rekan->id }}" {{ old('delegasi_pegawai_id') == $rekan->id ? 'selected' : '' }}>
                                                                {{ $rekan->nama_lengkap }}{{ $rekan->nip ? ' (' . $rekan->nip . ')' : '' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group mb-0">
                                            <label>Bukti Foto / Surat Dokter (Opsional)</label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" name="bukti_foto" class="custom-file-input"
                                                        id="buktiFoto">
                                                    <label class="custom-file-label" for="buktiFoto">Pilih file</label>
                                                </div>
                                            </div>
                                            <small class="text-muted">Format: JPG, PNG, PDF. Max: 2MB</small>
                                        </div>
                                    </div>

                                    <div class="card-footer d-flex justify-content-between align-items-center">
                                        <a href="{{ route('pengajuan-izin.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left mr-1"></i> Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary" id="btnSubmitPengajuan">
                                            <i class="fas fa-paper-plane mr-1"></i> Kirim Pengajuan
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- KANAN: Kalender Booking Tanggal (ala Booking Hotel) -->
                            <div class="col-lg-5 mb-3">
                                <div class="card card-navy h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h3 class="card-title"><i class="fas fa-calendar-check mr-1"></i> Pilih Tanggal Booking</h3>
                                        <button type="button" id="btnClearDates" class="btn btn-xs btn-light ml-auto">
                                            <i class="fas fa-eraser"></i> Reset Tanggal
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <p class="small text-muted mb-2">
                                            Klik tanggal mulai (check-in), lalu klik tanggal selesai (check-out) pada kalender di bawah ini.
                                        </p>

                                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light border">
                                            <button type="button" id="calPrevMonth" class="btn btn-sm btn-default">
                                                <i class="fas fa-chevron-left"></i>
                                            </button>
                                            <strong id="calMonthLabel" class="text-uppercase" style="letter-spacing: .04em;">-</strong>
                                            <button type="button" id="calNextMonth" class="btn btn-sm btn-default">
                                                <i class="fas fa-chevron-right"></i>
                                            </button>
                                        </div>

                                        <div class="booking-cal-grid mb-1">
                                            <div class="booking-cal-weekday">Min</div>
                                            <div class="booking-cal-weekday">Sen</div>
                                            <div class="booking-cal-weekday">Sel</div>
                                            <div class="booking-cal-weekday">Rab</div>
                                            <div class="booking-cal-weekday">Kam</div>
                                            <div class="booking-cal-weekday">Jum</div>
                                            <div class="booking-cal-weekday">Sab</div>
                                        </div>
                                        <div id="bookingCalDays" class="booking-cal-grid mb-3"></div>

                                        <div class="d-flex flex-wrap small text-muted mb-3" style="gap: 12px;">
                                            <span><span class="booking-legend-dot" style="background:#007bff;"></span> Dipilih</span>
                                            <span><span class="booking-legend-dot" style="background:#cfe5ff;"></span> Rentang</span>
                                            <span><span class="booking-legend-dot" style="background:#fff3cd;"></span> Pending</span>
                                            <span><span class="booking-legend-dot" style="background:#f8d7da;"></span> Disetujui</span>
                                        </div>

                                        <div class="border p-3 bg-light">
                                            <div class="row">
                                                <div class="col-6 mb-2">
                                                    <label class="small font-weight-bold mb-1">Tanggal Mulai</label>
                                                    <input type="date" name="tanggal_mulai" id="tanggalMulai"
                                                        class="form-control form-control-sm"
                                                        value="{{ old('tanggal_mulai') }}" required>
                                                </div>
                                                <div class="col-6 mb-2">
                                                    <label class="small font-weight-bold mb-1">Tanggal Selesai</label>
                                                    <input type="date" name="tanggal_selesai" id="tanggalSelesai"
                                                        class="form-control form-control-sm"
                                                        value="{{ old('tanggal_selesai') }}" required>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-1">
                                                <span class="small font-weight-bold text-muted">Total Durasi Booking:</span>
                                                <span id="durasiPreview" class="badge badge-primary px-2 py-1" style="font-size: .85rem;">-</span>
                                            </div>
                                            <div id="bookingOverlapWarning" class="alert alert-danger d-none mt-2 mb-0 py-1 px-2 small">
                                                <i class="fas fa-ban mr-1"></i> Rentang mencakup tanggal yang sudah dibooking.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        @include('include.footerSistem')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script>
        $(function() {
            bsCustomFileInput.init();

            const sisaCuti = {{ (int) ($pegawai->sisa_cuti ?? 0) }};
            const bookedRanges = @json($bookedRanges);
            const monthNames = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];

            let startDate = $('#tanggalMulai').val() || '';
            let endDate = $('#tanggalSelesai').val() || '';
            let hoverDate = '';

            const initialDate = startDate ? new Date(startDate + 'T00:00:00') : new Date();
            let viewYear = initialDate.getFullYear();
            let viewMonth = initialDate.getMonth();

            function toIso(dateObj) {
                const y = dateObj.getFullYear();
                const m = String(dateObj.getMonth() + 1).padStart(2, '0');
                const d = String(dateObj.getDate()).padStart(2, '0');
                return `${y}-${m}-${d}`;
            }

            const todayIso = toIso(new Date());

            function getBookingStatus(iso) {
                for (const r of bookedRanges) {
                    if (iso >= r.start && iso <= r.end) {
                        return r;
                    }
                }
                return null;
            }

            function rangeHasBooked(s, e) {
                if (!s || !e) return false;
                for (const r of bookedRanges) {
                    if (s <= r.end && e >= r.start) {
                        return true;
                    }
                }
                return false;
            }

            function renderCalendar() {
                $('#calMonthLabel').text(`${monthNames[viewMonth]} ${viewYear}`);
                const container = $('#bookingCalDays');
                container.empty();

                const firstDay = new Date(viewYear, viewMonth, 1).getDay();
                const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

                for (let i = 0; i < firstDay; i++) {
                    container.append('<div class="booking-cal-day is-empty"></div>');
                }

                for (let day = 1; day <= daysInMonth; day++) {
                    const iso = `${viewYear}-${String(viewMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                    const booked = getBookingStatus(iso);
                    const cell = $('<div class="booking-cal-day"></div>').text(day).attr('data-date', iso);

                    if (iso === todayIso) {
                        cell.addClass('is-today');
                    }

                    if (booked) {
                        cell.addClass('is-disabled');
                        cell.addClass(booked.status === 'Disetujui' ? 'is-booked-approved' : 'is-booked-pending');
                        cell.attr('title', `Sudah ada pengajuan ${booked.jenis} (${booked.status})`);
                    } else {
                        if (startDate && iso === startDate) cell.addClass('is-start');
                        if (endDate && iso === endDate) cell.addClass('is-end');
                        if (startDate && endDate && iso > startDate && iso < endDate) {
                            cell.addClass('is-in-range');
                        } else if (startDate && !endDate && hoverDate && hoverDate > startDate && iso > startDate && iso <= hoverDate) {
                            cell.addClass('is-hover-range');
                        }
                    }

                    container.append(cell);
                }
            }

            function syncInputsAndSummary() {
                $('#tanggalMulai').val(startDate);
                $('#tanggalSelesai').val(endDate || startDate);

                const effectiveEnd = endDate || startDate;
                const isCuti = $('#jenisIzinSelect').val() === 'Cuti';

                if (!startDate || !effectiveEnd) {
                    $('#durasiPreview').text('-');
                    $('#kuotaWarning').addClass('d-none');
                    $('#bookingOverlapWarning').addClass('d-none');
                    renderCalendar();
                    return;
                }

                const s = new Date(startDate + 'T00:00:00');
                const e = new Date(effectiveEnd + 'T00:00:00');
                if (e < s) {
                    $('#durasiPreview').text('Tidak valid');
                    $('#kuotaWarning').addClass('d-none');
                    renderCalendar();
                    return;
                }

                const days = Math.round((e - s) / (1000 * 60 * 60 * 24)) + 1;
                $('#durasiPreview').text(days + ' Hari');
                $('#kuotaWarning').toggleClass('d-none', !(isCuti && days > sisaCuti));
                $('#bookingOverlapWarning').toggleClass('d-none', !rangeHasBooked(startDate, effectiveEnd));
                renderCalendar();
            }

            $(document).on('click', '.booking-cal-day:not(.is-disabled):not(.is-empty)', function() {
                const clicked = $(this).data('date');
                if (!startDate || (startDate && endDate)) {
                    startDate = clicked;
                    endDate = '';
                } else if (clicked < startDate) {
                    startDate = clicked;
                    endDate = '';
                } else {
                    endDate = clicked;
                }
                hoverDate = '';
                syncInputsAndSummary();
            });

            $(document).on('mouseenter', '.booking-cal-day:not(.is-disabled):not(.is-empty)', function() {
                if (startDate && !endDate) {
                    hoverDate = $(this).data('date');
                    renderCalendar();
                }
            });

            $('#bookingCalDays').on('mouseleave', function() {
                if (hoverDate) {
                    hoverDate = '';
                    renderCalendar();
                }
            });

            $('#calPrevMonth').on('click', function() {
                viewMonth--;
                if (viewMonth < 0) {
                    viewMonth = 11;
                    viewYear--;
                }
                renderCalendar();
            });

            $('#calNextMonth').on('click', function() {
                viewMonth++;
                if (viewMonth > 11) {
                    viewMonth = 0;
                    viewYear++;
                }
                renderCalendar();
            });

            $('#btnClearDates').on('click', function() {
                startDate = '';
                endDate = '';
                hoverDate = '';
                $('#tanggalMulai').val('');
                $('#tanggalSelesai').val('');
                syncInputsAndSummary();
            });

            $('#tanggalMulai, #tanggalSelesai').on('change', function() {
                startDate = $('#tanggalMulai').val() || '';
                endDate = $('#tanggalSelesai').val() || '';
                if (startDate) {
                    const d = new Date(startDate + 'T00:00:00');
                    viewYear = d.getFullYear();
                    viewMonth = d.getMonth();
                }
                syncInputsAndSummary();
            });

            function updateCutiState() {
                const isCuti = $('#jenisIzinSelect').val() === 'Cuti';
                $('#infoSisaCuti').toggle(isCuti);
                $('#jenisCutiGroup').toggle(isCuti);
                $('#jenisCutiSelect').prop('required', isCuti);
                syncInputsAndSummary();
            }

            $('#jenisIzinSelect').on('change', updateCutiState);
            updateCutiState();
        });
    </script>
</body>

</html>
