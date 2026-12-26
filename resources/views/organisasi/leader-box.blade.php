<div class="d-inline-block p-2 border bg-white" style="border-color:#001f3f !important;">
    <div class="small font-weight-bold text-uppercase text-muted mb-2" style="letter-spacing:.05em;">
        <i class="{{ $iconClass }} mr-1"></i> {{ $title }}
    </div>
    <div class="d-flex flex-wrap justify-content-center" style="gap: 10px;">
        @foreach ($leaders as $leader)
            <div class="org-node {{ $leader->pegawais->isNotEmpty() ? 'org-node-filled' : 'org-node-vacant' }}">
                <div class="org-node-header bg-navy">
                    <span class="org-node-level">{{ $badgeLabel }}</span>
                    <div class="d-flex align-items-center" style="gap: 8px;">
                        <button type="button" class="btn btn-xs btn-link text-white p-0 edit-pegawai-jabatan-btn"
                            title="Edit Pengisi Posisi"
                            data-toggle="modal" data-target="#pegawaiJabatanModal"
                            data-url="{{ route('organisasi.pegawai.update', $leader->id) }}"
                            data-nama="{{ $leader->nama_jabatan }}"
                            data-divisi="{{ $leader->divisi->nama_divisi ?? '-' }}"
                            data-pegawai-ids="{{ json_encode($leader->pegawais->pluck('id')->values()) }}">
                            <i class="fas fa-user-edit"></i>
                        </button>
                        <button type="button" class="btn btn-xs btn-link text-white p-0 edit-hierarki-btn"
                            title="Atur Hierarki Posisi"
                            data-toggle="modal" data-target="#hierarkiModal"
                            data-url="{{ route('organisasi.hierarki.update', $leader->id) }}"
                            data-nama="{{ $leader->nama_jabatan }}"
                            data-parent-id="{{ $leader->parent_id ?? '' }}"
                            data-level="{{ $leader->level_urutan ?? '' }}"
                            data-jabatan-id="{{ $leader->id }}">
                            <i class="fas fa-sliders-h"></i>
                        </button>
                    </div>
                </div>
                <div class="org-node-body">
                    <div class="org-node-title">{{ $leader->nama_jabatan }}</div>
                    <div class="org-node-code">{{ $leader->divisi->nama_divisi ?? '-' }} &middot; {{ $leader->kode_jabatan }}</div>
                    @if ($leader->pegawais->isNotEmpty())
                        <div class="mt-2">
                            <span class="badge badge-success mb-1"><i class="fas fa-user-check mr-1"></i> Terisi ({{ $leader->pegawais->count() }})</span>
                            <ul class="org-occupant-list">
                                @foreach ($leader->pegawais as $pegawai)
                                    <li class="d-flex justify-content-between align-items-start" style="gap: 4px;">
                                        <div>
                                            <a href="{{ route('pegawai.show', $pegawai->id) }}" class="text-dark font-weight-bold">{{ $pegawai->nama_lengkap }}</a>
                                            <small class="d-block text-muted">{{ $pegawai->nip }}</small>
                                        </div>
                                        <button type="button" class="btn btn-xs text-danger p-0 remove-pegawai-jabatan-btn"
                                            title="Hapus {{ $pegawai->nama_lengkap }} dari posisi ini"
                                            data-url="{{ route('organisasi.pegawai.remove', [$leader->id, $pegawai->id]) }}"
                                            data-pegawai="{{ $pegawai->nama_lengkap }}"
                                            data-jabatan="{{ $leader->nama_jabatan }}">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <div class="mt-2">
                            <span class="badge badge-warning text-dark"><i class="fas fa-user-times mr-1"></i> Posisi belum diisi</span>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
