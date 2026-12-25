<form id="masterDataForm" action="{{ route('jabatan.store') }}" method="POST">
                            @csrf
<div id="masterDataFormErrors" class="alert alert-danger" role="alert" hidden></div>

                            <div class="card-body">

                                <div class="form-group">
                                    <label for="master_divisi_id">Divisi</label>
                                    <select id="master_divisi_id" name="divisi_id"
                                        class="form-control @error('divisi_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Divisi --</option>
                                        @foreach ($divisis as $divisi)
                                            <option value="{{ $divisi->id }}"
                                                {{ old('divisi_id') == $divisi->id ? 'selected' : '' }}>
                                                {{ $divisi->kode_divisi }} | {{ $divisi->nama_divisi }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('divisi_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="master_nama_jabatan">Nama Jabatan</label>
                                    <input type="text" id="master_nama_jabatan" name="nama_jabatan"
                                        class="form-control @error('nama_jabatan') is-invalid @enderror"
                                        value="{{ old('nama_jabatan') }}" placeholder="Contoh: Supervisor IT" required>
                                    @error('nama_jabatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                @php
                                    $selectedTipeGaji = old('tipe_gaji', 'harian');
                                @endphp
                                <div class="form-group">
                                    <label class="d-block">Tipe Gaji</label>
                                    <div class="btn-group btn-group-toggle d-flex w-100" data-toggle="buttons" role="group" aria-label="Pilihan Tipe Gaji">
                                        <label class="btn btn-outline-primary flex-fill {{ $selectedTipeGaji === 'harian' ? 'active' : '' }}">
                                            <input type="radio" name="tipe_gaji" value="harian" class="jabatan-tipe-gaji" autocomplete="off" {{ $selectedTipeGaji === 'harian' ? 'checked' : '' }} required>
                                            <i class="fas fa-calendar-day mr-1"></i> Gaji Per Hari (Harian)
                                        </label>
                                        <label class="btn btn-outline-primary flex-fill {{ $selectedTipeGaji === 'bulanan' ? 'active' : '' }}">
                                            <input type="radio" name="tipe_gaji" value="bulanan" class="jabatan-tipe-gaji" autocomplete="off" {{ $selectedTipeGaji === 'bulanan' ? 'checked' : '' }} required>
                                            <i class="fas fa-calendar-alt mr-1"></i> Gaji Per Bulan (Bulanan)
                                        </label>
                                    </div>
                                    @error('tipe_gaji')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group jabatan-gaji-harian" {{ old('tipe_gaji', 'harian') === 'bulanan' ? 'hidden' : '' }}>
                                    <label for="master_gaji_per_hari">Gaji Per Hari</label>
                                    <input type="number" id="master_gaji_per_hari" name="gaji_per_hari" min="0"
                                        class="form-control @error('gaji_per_hari') is-invalid @enderror"
                                        value="{{ old('gaji_per_hari', 0) }}" placeholder="Contoh: 150000" {{ old('tipe_gaji', 'harian') === 'bulanan' ? '' : 'required' }}>
                                    @error('gaji_per_hari')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group jabatan-gaji-bulanan" {{ old('tipe_gaji', 'harian') === 'bulanan' ? '' : 'hidden' }}>
                                    <label for="master_gaji_per_bulan">Gaji Per Bulan</label>
                                    <input type="number" id="master_gaji_per_bulan" name="gaji_per_bulan" min="0"
                                        class="form-control @error('gaji_per_bulan') is-invalid @enderror"
                                        value="{{ old('gaji_per_bulan', 0) }}" placeholder="Contoh: 5000000" {{ old('tipe_gaji', 'harian') === 'bulanan' ? 'required' : '' }}>
                                    @error('gaji_per_bulan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="master_deskripsi">Deskripsi</label>
                                    <textarea id="master_deskripsi" name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3"
                                        placeholder="Deskripsi jabatan (opsional)">{{ old('deskripsi') }}</textarea>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="master_status">Status</label>
                                    <select id="master_status" name="status" class="form-control @error('status') is-invalid @enderror"
                                        required>
                                        <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Aktif
                                        </option>
                                        <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Nonaktif
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            </div>

                        </form>
