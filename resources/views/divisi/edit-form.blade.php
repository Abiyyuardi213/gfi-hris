<form id="masterDataForm" action="{{ route('divisi.update', $divisi->id) }}" method="POST">
                            @csrf
<div id="masterDataFormErrors" class="alert alert-danger" role="alert" hidden></div>
                            @method('PUT')

                            <div class="card-body">

                                <!-- Nama Divisi -->

                                <!-- Nama Divisi -->
                                <div class="form-group">
                                    <label for="master_nama_divisi">Nama Divisi</label>
                                    <input type="text" id="master_nama_divisi" name="nama_divisi"
                                        class="form-control @error('nama_divisi') is-invalid @enderror"
                                        value="{{ old('nama_divisi', $divisi->nama_divisi) }}" required
                                        placeholder="Contoh: Teknologi Informasi">
                                    @error('nama_divisi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Deskripsi -->
                                <div class="form-group">
                                    <label for="master_deskripsi">Deskripsi</label>
                                    <textarea id="master_deskripsi" name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3"
                                        placeholder="Deskripsi divisi (opsional)">{{ old('deskripsi', $divisi->deskripsi) }}</textarea>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label for="master_status">Status</label>
                                    <select id="master_status" name="status" class="form-control @error('status') is-invalid @enderror"
                                        required>
                                        <option value="1"
                                            {{ old('status', $divisi->status) == 1 ? 'selected' : '' }}>
                                            Aktif
                                        </option>
                                        <option value="0"
                                            {{ old('status', $divisi->status) == 0 ? 'selected' : '' }}>
                                            Nonaktif
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            </div>
                        </form>
