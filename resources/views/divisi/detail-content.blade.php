<dl class="row mb-0">
<dt class="col-sm-4">Kode Divisi</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $divisi->kode_divisi ?? '-' }}</dd>
<dt class="col-sm-4">Nama Divisi</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $divisi->nama_divisi ?? '-' }}</dd>
<dt class="col-sm-4">Deskripsi</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $divisi->deskripsi ?? '-' }}</dd>
<dt class="col-sm-4">Status</dt><dd class="col-sm-8"><span class="badge badge-{{ $divisi->status ? 'success' : 'secondary' }}">{{ $divisi->status ? 'Aktif' : 'Nonaktif' }}</span></dd>
<dt class="col-sm-4">Dibuat</dt><dd class="col-sm-8">{{ $divisi->created_at?->format('d M Y H:i') ?? '-' }}</dd>
<dt class="col-sm-4">Terakhir Diubah</dt><dd class="col-sm-8">{{ $divisi->updated_at?->format('d M Y H:i') ?? '-' }}</dd>
</dl>
<div class="text-right border-top pt-3 mt-3"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button> <button type="button" class="btn btn-primary master-modal-trigger" data-template-id="divisi-edit-template-{{ $divisi->id }}" data-url="{{ route('divisi.edit', $divisi->id) }}" data-title="Edit Divisi">Edit Data</button></div>
