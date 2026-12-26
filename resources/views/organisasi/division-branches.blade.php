<ul>
    @foreach ($divisionBranches as $branch)
        <li>
            <div class="org-division-card">
                <div class="org-division-header">
                    <span><i class="fas fa-sitemap mr-1"></i> {{ $branch['divisi']->nama_divisi ?? 'Tanpa Divisi' }}</span>
                    <span class="badge badge-light">{{ $branch['filled_count'] }}/{{ $branch['total_count'] }}</span>
                </div>
                <div class="org-division-sub">
                    {{ $branch['divisi']->kode_divisi ?? '-' }} &middot; {{ $branch['total_count'] }} Posisi
                </div>
            </div>

            @if (!empty($branch['tree']))
                <ul>
                    @foreach ($branch['tree'] as $node)
                        @include('organisasi.node', ['node' => $node])
                    @endforeach
                </ul>
            @endif
        </li>
    @endforeach
</ul>
