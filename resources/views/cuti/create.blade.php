<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Ajukan Cuti</title>
    <link rel="icon" type="image/png" href="{{ asset('image/dropcore-icon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body class="hold-transition layout-top-nav hris-admin-layout">
    <div class="wrapper">
        @include('include.navbarSistem')
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Form Pengajuan Cuti</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Isi Data Cuti</h3>
                                </div>
                                <form action="{{ route('cuti.store') }}" method="POST">
                                    @csrf
                                    <div class="card-body">
                                        @if (session('error'))
                                            <div class="alert alert-danger alert-dismissible fade show rounded-0">
                                                <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
                                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                            </div>
                                        @endif

                                        @if ($errors->any())
                                            <div class="alert alert-danger rounded-0">
                                                <ul class="mb-0 pl-3">
                                                    @foreach ($errors->all() as $err)
                                                        <li>{{ $err }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <div class="alert alert-info rounded-0">
                                            <i class="fas fa-info-circle mr-1"></i> Sisa Cuti Tahunan Anda:
                                            <strong>{{ $pegawai->sisa_cuti }} Hari</strong>
                                        </div>

                                        <div class="form-group">
                                            <label>Jenis Cuti</label>
                                            <select name="jenis_cuti_id" class="form-control rounded-0" required>
                                                <option value="">-- Pilih Jenis Cuti --</option>
                                                @foreach ($jenisCutis as $jc)
                                                    <option value="{{ $jc->id }}" {{ old('jenis_cuti_id') == $jc->id ? 'selected' : '' }}>
                                                        {{ $jc->nama_jenis }} (Kuota Default: {{ $jc->kuota }} Hari)
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label>Tanggal Mulai</label>
                                                    <input type="date" name="tanggal_mulai" id="cutiTanggalMulai"
                                                        class="form-control rounded-0" value="{{ old('tanggal_mulai') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label>Tanggal Selesai</label>
                                                    <input type="date" name="tanggal_selesai" id="cutiTanggalSelesai"
                                                        class="form-control rounded-0" value="{{ old('tanggal_selesai') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Durasi</label>
                                                    <input type="text" id="cutiDurasiPreview"
                                                        class="form-control rounded-0 bg-light font-weight-bold" value="-" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="cutiKuotaWarning" class="alert alert-warning d-none py-2 small rounded-0">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            Durasi cuti melebihi sisa kuota cuti Anda ({{ $pegawai->sisa_cuti }} hari).
                                        </div>

                                        <div class="form-group mb-0">
                                            <label>Keterangan / Alasan Cuti</label>
                                            <textarea name="keterangan" class="form-control rounded-0" rows="3"
                                                placeholder="Contoh: Cuti Tahunan untuk liburan keluarga..." required>{{ old('keterangan') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex justify-content-between">
                                        <a href="{{ route('cuti.index') }}" class="btn btn-secondary rounded-0">Kembali</a>
                                        <button type="submit" class="btn btn-primary rounded-0">Kirim Pengajuan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        @include('include.footerSistem')
        @include('services.ToastModal')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script>
        $(function() {
            const sisaCuti = {{ (int) ($pegawai->sisa_cuti ?? 0) }};

            function updateCutiDurasi() {
                const startVal = $('#cutiTanggalMulai').val();
                const endVal = $('#cutiTanggalSelesai').val();
                if (!startVal || !endVal) {
                    $('#cutiDurasiPreview').val('-');
                    $('#cutiKuotaWarning').addClass('d-none');
                    return;
                }

                const s = new Date(startVal + 'T00:00:00');
                const e = new Date(endVal + 'T00:00:00');
                if (e < s) {
                    $('#cutiDurasiPreview').val('Tidak valid');
                    $('#cutiKuotaWarning').addClass('d-none');
                    return;
                }

                const days = Math.round((e - s) / (1000 * 60 * 60 * 24)) + 1;
                $('#cutiDurasiPreview').val(days + ' Hari');
                $('#cutiKuotaWarning').toggleClass('d-none', days <= sisaCuti);
            }

            $('#cutiTanggalMulai, #cutiTanggalSelesai').on('change', updateCutiDurasi);
            updateCutiDurasi();

            @if (session('error'))
                $('#toastNotification').removeClass('bg-success').addClass('bg-danger');
                $('.toast-header').removeClass('bg-success').addClass('bg-danger');
                $('#toastNotification').toast('show');
            @endif
        });
    </script>
</body>

</html>
