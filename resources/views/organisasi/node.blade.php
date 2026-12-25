@php
    $jabatan = $node['jabatan'];
    $children = $node['children'] ?? [];
    $isFilled = $jabatan->pegawais->isNotEmpty();
    $level = $jabatan->resolveLevel();
    $levelColors = [
        1 => 'bg-navy',
        2 => 'bg-primary',
        3 => 'bg-info',
        4 => 'bg-secondary',
        5 => 'bg-dark',
        6 => 'bg-secondary',
    ];
    $headerClass = $levelColors[$level] ?? 'bg-dark';
@endphp
<li>
    <div class="org-node {{ $isFilled ? 'org-node-filled' : 'org-node-vacant' }}">
        <div class="org-node-header {{ $headerClass }}">
            <span class="org-node-level">Level {{ $level }}</span>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <button type="button" class="btn btn-xs btn-link text-white p-0 edit-pegawai-jabatan-btn"
                    title="Edit Pengisi Posisi"
                    data-toggle="modal" data-target="#pegawaiJabatanModal"
                    data-url="{{ route('organisasi.pegawai.update', $jabatan->id) }}"
                    data-nama="{{ $jabatan->nama_jabatan }}"
                    data-divisi="{{ $jabatan->divisi->nama_divisi ?? '-' }}"
                    data-pegawai-ids="{{ json_encode($jabatan->pegawais->pluck('id')->values()) }}">
                    <i class="fas fa-user-edit"></i>
                </button>
                <button type="button" class="btn btn-xs btn-link text-white p-0 edit-hierarki-btn"
                    title="Atur Hierarki Posisi"
                    data-toggle="modal" data-target="#hierarkiModal"
                    data-url="{{ route('organisasi.hierarki.update', $jabatan->id) }}"
                    data-nama="{{ $jabatan->nama_jabatan }}"
                    data-parent-id="{{ $jabatan->parent_id ?? '' }}"
                    data-level="{{ $jabatan->level_urutan ?? '' }}"
                    data-jabatan-id="{{ $jabatan->id }}">
                    <i class="fas fa-sliders-h"></i>
                </button>
            </div>
        </div>
        <div class="org-node-body">
            <div class="org-node-title">{{ $jabatan->nama_jabatan }}</div>
            <div class="org-node-code">{{ $jabatan->kode_jabatan }}</div>

            @if ($isFilled)
                <div class="mt-2">
                    <span class="badge badge-success mb-1">
                        <i class="fas fa-user-check mr-1"></i> Terisi ({{ $jabatan->pegawais->count() }})
                    </span>
                    <ul class="org-occupant-list">
                        @foreach ($jabatan->pegawais as $pegawai)
                            <li class="d-flex justify-content-between align-items-start" style="gap: 4px;">
                                <div>
                                    <a href="{{ route('pegawai.show', $pegawai->id) }}" class="text-dark font-weight-bold" title="Lihat detail {{ $pegawai->nama_lengkap }}">
                                        {{ $pegawai->nama_lengkap }}
                                    </a>
                                    <small class="d-block text-muted">
                                        {{ $pegawai->nip }}
                                        @if ($pegawai->kantor)
                                            &middot; {{ $pegawai->kantor->nama_kantor }}
                                        @endif
                                    </small>
                                </div>
                                <button type="button" class="btn btn-xs text-danger p-0 remove-pegawai-jabatan-btn"
                                    title="Hapus {{ $pegawai->nama_lengkap }} dari posisi ini"
                                    data-url="{{ route('organisasi.pegawai.remove', [$jabatan->id, $pegawai->id]) }}"
                                    data-pegawai="{{ $pegawai->nama_lengkap }}"
                                    data-jabatan="{{ $jabatan->nama_jabatan }}">
                                    <i class="fas fa-times"></i>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="mt-2">
                    <span class="badge badge-warning text-dark">
                        <i class="fas fa-user-times mr-1"></i> Posisi belum diisi
                    </span>
                </div>
            @endif
        </div>
    </div>

    @if (!empty($children))
        <ul>
            @foreach ($children as $child)
                @include('organisasi.node', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
