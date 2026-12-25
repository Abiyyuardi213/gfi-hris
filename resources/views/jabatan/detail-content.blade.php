<dl class="row mb-0">
<dt class="col-sm-4">Kode Jabatan</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $jabatan->kode_jabatan ?? '-' }}</dd>
<dt class="col-sm-4">Nama Jabatan</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $jabatan->nama_jabatan ?? '-' }}</dd>
<dt class="col-sm-4">Divisi</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $jabatan->divisi?->nama_divisi ?? '-' }}</dd>
<dt class="col-sm-4">Tipe Gaji</dt><dd class="col-sm-8"><span class="badge badge-{{ $jabatan->isBulanan() ? 'primary' : 'info' }}">{{ $jabatan->isBulanan() ? 'Bulanan' : 'Harian' }}</span></dd>
@if ($jabatan->isBulanan())
<dt class="col-sm-4">Gaji Per Bulan</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ 'Rp ' . number_format($jabatan->gaji_per_bulan ?? 0, 0, ',', '.') }}</dd>
@else
<dt class="col-sm-4">Gaji Per Hari</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ 'Rp ' . number_format($jabatan->gaji_per_hari ?? 0, 0, ',', '.') }}</dd>
@endif
<dt class="col-sm-4">Deskripsi</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $jabatan->deskripsi ?? '-' }}</dd>
<dt class="col-sm-4">Status</dt><dd class="col-sm-8"><span class="badge badge-{{ $jabatan->status ? 'success' : 'secondary' }}">{{ $jabatan->status ? 'Aktif' : 'Nonaktif' }}</span></dd>
<dt class="col-sm-4">Dibuat</dt><dd class="col-sm-8">{{ $jabatan->created_at?->format('d M Y H:i') ?? '-' }}</dd>
<dt class="col-sm-4">Terakhir Diubah</dt><dd class="col-sm-8">{{ $jabatan->updated_at?->format('d M Y H:i') ?? '-' }}</dd>
</dl>
<div class="text-right border-top pt-3 mt-3"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button> <button type="button" class="btn btn-primary master-modal-trigger" data-template-id="jabatan-edit-template-{{ $jabatan->id }}" data-url="{{ route('jabatan.edit', $jabatan->id) }}" data-title="Edit Jabatan">Edit Data</button></div>
