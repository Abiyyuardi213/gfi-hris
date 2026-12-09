<form id="assetForm" action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
<div id="assetFormErrors" class="alert alert-danger" role="alert" hidden></div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Kode Aset (Auto)</label>
                                            <input type="text" name="kode_aset" class="form-control"
                                                value="{{ $kode_aset }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Nama Aset</label>
                                            <input type="text" name="nama_aset" class="form-control"
                                                placeholder="Contoh: Laptop Dell Latitude" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Kategori</label>
                                            <select name="kategori" class="form-control" required>
                                                <option value="Elektronik">Elektronik (Laptop/PC/HP)</option>
                                                <option value="Kendaraan">Kendaraan</option>
                                                <option value="Furniture">Furniture (Meja/Kursi)</option>
                                                <option value="Alat Tulis">Alat Tulis / Kantor</option>
                                                <option value="Lainnya">Lainnya</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Merk & Model</label>
                                            <input type="text" name="merk_model" class="form-control"
                                                placeholder="Contoh: Dell Latitude 7420">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Nomor Seri (Serial Number)</label>
                                            <input type="text" name="nomor_seri" class="form-control"
                                                placeholder="SN...">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tanggal Pembelian</label>
                                            <input type="date" name="tanggal_pembelian" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Harga Perolehan (Rp)</label>
                                            <input type="number" name="harga_perolehan" class="form-control"
                                                placeholder="0">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Kondisi</label>
                                            <select name="kondisi" class="form-control">
                                                <option value="Baik">Baik</option>
                                                <option value="Rusak Ringan">Rusak Ringan</option>
                                                <option value="Rusak Berat">Rusak Berat</option>
                                                <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select name="status" class="form-control">
                                                <option value="Tersedia">Tersedia (Di Gudang)</option>
                                                <option value="Digunakan">Digunakan (Oleh Pegawai)</option>
                                                <option value="Dipinjamkan">Dipinjamkan</option>
                                                <option value="Hilang">Hilang</option>
                                                <option value="Dijual/Musnah">Dijual/Musnah</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Dipegang Oleh (Pegawai)</label>
                                    <select class="form-control select2" name="pegawai_id" style="width: 100%;">
                                        <option value="">-- Tidak Ada / Di Gudang --</option>
                                        @foreach ($pegawais as $p)
                                            <option value="{{ $p->id }}">{{ $p->nama_lengkap }}
                                                ({{ $p->nip }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Kosongkan jika aset disimpan di gudang.</small>
                                </div>

                                <div class="form-group">
                                    <label>Foto Aset</label>
                                    <div class="custom-file">
                                        <input type="file" name="foto" class="custom-file-input"
                                            id="customFile">
                                        <label class="custom-file-label" for="customFile">Pilih file</label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Keterangan Tambahan</label>
                                    <textarea name="keterangan" class="form-control" rows="3"></textarea>
                                </div>

                            </div>
                            <div class="card-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Aset</button>
                            </div>
                        </form>