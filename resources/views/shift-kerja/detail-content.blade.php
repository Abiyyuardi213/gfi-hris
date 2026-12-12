<dl class="row mb-0">
<dt class="col-sm-4">Kode Shift</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $shift->kode_shift ?? '-' }}</dd>
<dt class="col-sm-4">Nama Shift</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $shift->nama_shift ?? '-' }}</dd>
<dt class="col-sm-4">Jam Masuk</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $shift->jam_masuk ?? '-' }}</dd>
<dt class="col-sm-4">Jam Keluar</dt><dd class="col-sm-8" style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $shift->jam_keluar ?? '-' }}</dd>
<dt class="col-sm-4">Status</dt><dd class="col-sm-8"><span class="badge badge-{{ $shift->status ? 'success' : 'secondary' }}">{{ $shift->status ? 'Aktif' : 'Nonaktif' }}</span></dd>
<dt class="col-sm-4">Dibuat</dt><dd class="col-sm-8">{{ $shift->created_at?->format('d M Y H:i') ?? '-' }}</dd>
<dt class="col-sm-4">Terakhir Diubah</dt><dd class="col-sm-8">{{ $shift->updated_at?->format('d M Y H:i') ?? '-' }}</dd>
</dl>
<div class="text-right border-top pt-3 mt-3"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button> <button type="button" class="btn btn-primary master-modal-trigger" data-template-id="shift-kerja-edit-template-{{ $shift->id }}" data-url="{{ route('shift-kerja.edit', $shift->id) }}" data-title="Edit Shift Kerja">Edit Data</button></div>
