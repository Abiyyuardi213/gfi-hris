<form id="masterDataForm" action="{{ route('status-pegawai.update', $status->id) }}" method="POST">
                            @csrf
<div id="masterDataFormErrors" class="alert alert-danger" role="alert" hidden></div>
                            @method('PUT')

                            <!-- Kode Status (Readonly) -->
                            <div class="form-group">
                                <label>Kode Status</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $status->kode_status }}"
                                       readonly>
                                <small class="text-muted">
                                    Kode status dibuat otomatis dan tidak dapat diubah
                                </small>
                            </div>

                            <!-- Nama Status -->
                            <div class="form-group">
                                <label>Nama Status</label>
                                <input type="text"
                                       id="master_nama_status" name="nama_status"
                                       class="form-control @error('nama_status') is-invalid @enderror"
                                       value="{{ old('nama_status', $status->nama_status) }}"
                                       required>

                                @error('nama_status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Keterangan -->
                            <div class="form-group">
                                <label>Keterangan</label>
                                <textarea id="master_keterangan" name="keterangan"
                                          class="form-control @error('keterangan') is-invalid @enderror"
                                          rows="3">{{ old('keterangan', $status->keterangan) }}</textarea>

                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status Aktif -->
                            <div class="form-group">
                                <label>Status</label>
                                <select id="master_is_aktif" name="is_aktif"
                                        class="form-control @error('is_aktif') is-invalid @enderror"
                                        required>
                                    <option value="1" {{ old('is_aktif', $status->is_aktif) == 1 ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                    <option value="0" {{ old('is_aktif', $status->is_aktif) == 0 ? 'selected' : '' }}>
                                        Nonaktif
                                    </option>
                                </select>

                                @error('is_aktif')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Action -->
                            <div class="mt-4">
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save"></i> Update
                                </button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            </div>

                        </form>
