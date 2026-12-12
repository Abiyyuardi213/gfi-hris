<dl class="row mb-0">
<dt class="col-sm-4">Kode Status</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $status->kode_status ?? '-' }}</dd>
<dt class="col-sm-4">Nama Status</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $status->nama_status ?? '-' }}</dd>
<dt class="col-sm-4">Keterangan</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $status->keterangan ?? '-' }}</dd>
<dt class="col-sm-4">Status</dt><dd class="col-sm-8"><span class="badge badge-{{ $status->is_aktif ? 'success' : 'secondary' }}">{{ $status->is_aktif ? 'Aktif' : 'Nonaktif' }}</span></dd>
<dt class="col-sm-4">Dibuat</dt><dd class="col-sm-8">{{ $status->created_at?->format('d M Y H:i') ?? '-' }}</dd>
<dt class="col-sm-4">Terakhir Diubah</dt><dd class="col-sm-8">{{ $status->updated_at?->format('d M Y H:i') ?? '-' }}</dd>
</dl>
<div class="text-right border-top pt-3 mt-3"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button> <button type="button" class="btn btn-primary master-modal-trigger" data-template-id="status-pegawai-edit-template-{{ $status->id }}" data-url="{{ route('status-pegawai.edit', $status->id) }}" data-title="Edit Status Pegawai">Edit Data</button></div>
