<form id="masterDataForm" action="{{ route('shift-kerja.store') }}" method="POST">
                                    @csrf
<div id="masterDataFormErrors" class="alert alert-danger" role="alert" hidden></div>
                                    <div class="card-body">

                                        {{-- Kode Shift --}}
                                        <div class="form-group">
                                            <label for="master_kode_shift">Kode Shift</label>
                                            <input type="text" id="master_kode_shift" name="kode_shift" class="form-control"
                                                value="Otomatis" readonly>
                                            <small class="text-muted">Kode shift akan digenerate otomatis oleh
                                                sistem.</small>
                                        </div>

                                        {{-- Nama Shift --}}
                                        <div class="form-group">
                                            <label for="master_nama_shift">Nama Shift</label>
                                            <input type="text" id="master_nama_shift" name="nama_shift"
                                                class="form-control @error('nama_shift') is-invalid @enderror"
                                                value="{{ old('nama_shift') }}" placeholder="Contoh: Shift Pagi"
                                                required>
                                            @error('nama_shift')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Jam Masuk & Keluar --}}
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="master_jam_masuk">Jam Masuk</label>
                                                    <input type="time" id="master_jam_masuk" name="jam_masuk"
                                                        class="form-control @error('jam_masuk') is-invalid @enderror"
                                                        value="{{ old('jam_masuk') }}" required>
                                                    @error('jam_masuk')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="master_jam_keluar">Jam Keluar</label>
                                                    <input type="time" id="master_jam_keluar" name="jam_keluar"
                                                        class="form-control @error('jam_keluar') is-invalid @enderror"
                                                        value="{{ old('jam_keluar') }}" required>
                                                    @error('jam_keluar')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Status --}}
                                        <div class="form-group">
                                            <label for="master_status">Status</label>
                                            <select id="master_status" name="status"
                                                class="form-control @error('status') is-invalid @enderror">
                                                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>
                                                    Aktif</option>
                                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>
                                                    Nonaktif</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>
                                    <!-- /.card-body -->

                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                    </div>
                                </form>
