<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFI HRIS - Ajukan Lembur</title>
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
                            <h1>Form Pengajuan Lembur</h1>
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
                                    <h3 class="card-title">Isi Data Lembur</h3>
                                </div>
                                <form action="{{ route('lembur.store') }}" method="POST">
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

                                        @if ($pegawai && $pegawai->shiftKerja)
                                            <div class="alert alert-info rounded-0">
                                                <i class="fas fa-clock mr-1"></i>
                                                Shift Kerja Anda: <strong>{{ $pegawai->shiftKerja->nama_shift }}</strong>
                                                ({{ \Carbon\Carbon::parse($pegawai->shiftKerja->jam_masuk)->format('H:i') }} -
                                                {{ \Carbon\Carbon::parse($pegawai->shiftKerja->jam_keluar)->format('H:i') }})
                                            </div>
                                        @endif

                                        <div class="form-group">
                                            <label>Tanggal Lembur</label>
                                            <input type="date" name="tanggal" class="form-control rounded-0"
                                                value="{{ old('tanggal', date('Y-m-d')) }}" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Jam Mulai</label>
                                                    <input type="time" name="jam_mulai" id="lemburJamMulai"
                                                        class="form-control rounded-0" value="{{ old('jam_mulai') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Jam Selesai</label>
                                                    <input type="time" name="jam_selesai" id="lemburJamSelesai"
                                                        class="form-control rounded-0" value="{{ old('jam_selesai') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Perkiraan Durasi</label>
                                                    <input type="text" id="lemburDurasiPreview"
                                                        class="form-control rounded-0 bg-light font-weight-bold" value="-" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group mb-0">
                                            <label>Keterangan / Alasan Lembur</label>
                                            <textarea name="keterangan" class="form-control rounded-0" rows="3"
                                                placeholder="Contoh: Menyelesaikan laporan bulanan..." required>{{ old('keterangan') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex justify-content-between">
                                        <a href="{{ route('lembur.index') }}" class="btn btn-secondary rounded-0">Kembali</a>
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
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script>
        $(function() {
            function updateLemburDurasi() {
                const startVal = $('#lemburJamMulai').val();
                const endVal = $('#lemburJamSelesai').val();
                if (!startVal || !endVal) {
                    $('#lemburDurasiPreview').val('-');
                    return;
                }

                const [sh, sm] = startVal.split(':').map(Number);
                const [eh, em] = endVal.split(':').map(Number);
                const diffMinutes = (eh * 60 + em) - (sh * 60 + sm);

                if (diffMinutes <= 0) {
                    $('#lemburDurasiPreview').val('Jam selesai harus > jam mulai');
                    return;
                }

                const hours = Math.floor(diffMinutes / 60);
                const mins = diffMinutes % 60;
                if (hours > 0 && mins > 0) {
                    $('#lemburDurasiPreview').val(`${hours} Jam ${mins} Menit`);
                } else if (hours > 0) {
                    $('#lemburDurasiPreview').val(`${hours} Jam`);
                } else {
                    $('#lemburDurasiPreview').val(`${mins} Menit`);
                }
            }

            $('#lemburJamMulai, #lemburJamSelesai').on('change input', updateLemburDurasi);
            updateLemburDurasi();
        });
    </script>
</body>

</html>
