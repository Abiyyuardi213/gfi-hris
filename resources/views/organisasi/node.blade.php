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
                            <li>
                                <a href="{{ route('pegawai.show', $pegawai->id) }}" class="text-dark font-weight-bold" title="Lihat detail {{ $pegawai->nama_lengkap }}">
                                    {{ $pegawai->nama_lengkap }}
                                </a>
                                <small class="d-block text-muted">
                                    {{ $pegawai->nip }}
                                    @if ($pegawai->kantor)
                                        &middot; {{ $pegawai->kantor->nama_kantor }}
                                    @endif
                                </small>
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
