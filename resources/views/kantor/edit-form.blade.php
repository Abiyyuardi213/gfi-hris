<form id="kantorForm" action="{{ route('kantor.update', $kantor->id) }}" method="POST">
                                @csrf
<div id="kantorFormErrors" class="alert alert-danger" role="alert" hidden></div>
                                @method('PUT')

                                <div class="row">
                                    <!-- LEFT COLUMN -->
                                    <div class="col-md-6">
                                        <h5 class="text-primary mb-3">Informasi Umum</h5>

                                        <div class="form-group">
                                            <label for="kantor_nama_kantor">Nama Kantor <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" id="kantor_nama_kantor" name="nama_kantor"
                                                class="form-control @error('nama_kantor') is-invalid @enderror"
                                                value="{{ old('nama_kantor', $kantor->nama_kantor) }}" required>
                                            @error('nama_kantor')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="kantor_tipe_kantor">Tipe Kantor <span
                                                    class="text-danger">*</span></label>
                                            <select id="kantor_tipe_kantor" name="tipe_kantor" class="form-control" required>
                                                <option value="Cabang"
                                                    {{ old('tipe_kantor', $kantor->tipe_kantor) == 'Cabang' ? 'selected' : '' }}>
                                                    Cabang</option>
                                                <option value="Pusat"
                                                    {{ old('tipe_kantor', $kantor->tipe_kantor) == 'Pusat' ? 'selected' : '' }}>
                                                    Pusat Headquarters</option>
                                            </select>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="kantor_no_telp">No. Telepon</label>
                                                    <input type="text" id="kantor_no_telp" name="no_telp" class="form-control"
                                                        value="{{ old('no_telp', $kantor->no_telp) }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="kantor_email">Email Kantor</label>
                                                    <input type="email" id="kantor_email" name="email" class="form-control"
                                                        value="{{ old('email', $kantor->email) }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="kantor_status">Status</label>
                                            <select id="kantor_status" name="status" class="form-control" required>
                                                <option value="1"
                                                    {{ old('status', $kantor->status) == 1 ? 'selected' : '' }}>Aktif
                                                </option>
                                                <option value="0"
                                                    {{ old('status', $kantor->status) == 0 ? 'selected' : '' }}>Nonaktif
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- RIGHT COLUMN -->
                                    <div class="col-md-6">
                                        <h5 class="text-primary mb-3">Lokasi & Absensi</h5>

                                        <div class="form-group">
                                            <label for="kantor_kota_id">Kota/Area</label>
                                            <select id="kantor_kota_id" name="kota_id" class="form-control select2">
                                                <option value="">-- Pilih Kota --</option>
                                                @foreach ($kotas as $kota)
                                                    <option value="{{ $kota->id }}"
                                                        {{ old('kota_id', $kantor->kota_id) == $kota->id ? 'selected' : '' }}>
                                                        {{ $kota->kota }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="kantor_alamat">Alamat Lengkap</label>
                                            <textarea id="kantor_alamat" name="alamat" class="form-control" rows="3">{{ old('alamat', $kantor->alamat) }}</textarea>
                                        </div>


                                    </div>
                                </div>

                                <hr>
                                <div class="text-right">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary ml-2"><i class="fas fa-save"></i>
                                        Simpan Perubahan</button>
                                </div>
                            </form>