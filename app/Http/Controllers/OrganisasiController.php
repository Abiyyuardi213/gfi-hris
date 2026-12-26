<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Kantor;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrganisasiController extends Controller
{
    public function index(Request $request)
    {
        $divisiId = $request->query('divisi_id');
        $kantorId = $request->query('kantor_id');
        $statusIsi = $request->query('status_isi');
        $q = trim((string) $request->query('q', ''));

        $allDivisis = Divisi::orderBy('nama_divisi')->get();
        $kantors = Kantor::orderBy('nama_kantor')->get();
        $allJabatans = Jabatan::with('divisi')->orderBy('nama_jabatan')->get();
        $allPegawais = Pegawai::with(['jabatan', 'kantor'])->orderBy('nama_lengkap')->get();

        $jabatanQuery = Jabatan::with([
            'divisi',
            'parent',
            'pegawais' => function ($query) use ($kantorId) {
                $query->with(['kantor', 'statusPegawai'])->orderBy('nama_lengkap');
                if (!empty($kantorId)) {
                    $query->where('kantor_id', $kantorId);
                }
            },
        ])->where('status', true);

        if (!empty($divisiId)) {
            $jabatanQuery->where('divisi_id', $divisiId);
        }

        $jabatans = $jabatanQuery->get();

        // Filter by occupancy status and search query
        $filteredJabatans = $jabatans->filter(function (Jabatan $jabatan) use ($statusIsi, $q) {
            $isFilled = $jabatan->pegawais->isNotEmpty();

            if ($statusIsi === 'terisi' && !$isFilled) {
                return false;
            }
            if ($statusIsi === 'kosong' && $isFilled) {
                return false;
            }

            if ($q !== '') {
                $needle = strtolower($q);
                $matchJabatan = str_contains(strtolower($jabatan->nama_jabatan), $needle)
                    || str_contains(strtolower($jabatan->kode_jabatan), $needle)
                    || str_contains(strtolower($jabatan->divisi->nama_divisi ?? ''), $needle);
                $matchPegawai = $jabatan->pegawais->contains(
                    fn ($p) => str_contains(strtolower($p->nama_lengkap), $needle)
                        || str_contains(strtolower($p->nip ?? ''), $needle)
                );

                if (!$matchJabatan && !$matchPegawai) {
                    return false;
                }
            }

            return true;
        });

        // Sort from top leadership down to lowest level
        $orderedPositions = $filteredJabatans->sortBy([
            fn (Jabatan $a, Jabatan $b) => $a->resolveLevel() <=> $b->resolveLevel(),
            fn (Jabatan $a, Jabatan $b) => (str_contains(strtolower($b->nama_jabatan ?? ''), 'komisaris') ? 1 : 0)
                <=> (str_contains(strtolower($a->nama_jabatan ?? ''), 'komisaris') ? 1 : 0),
            fn (Jabatan $a, Jabatan $b) => $b->effectiveGajiPerHari() <=> $a->effectiveGajiPerHari(),
            fn (Jabatan $a, Jabatan $b) => strcmp($a->nama_jabatan, $b->nama_jabatan),
        ])->values();

        // Summary stats (across filtered positions)
        $totalDivisi = $orderedPositions->pluck('divisi_id')->filter()->unique()->count();
        $totalPosisi = $orderedPositions->count();
        $posisiTerisi = $orderedPositions->filter(fn (Jabatan $j) => $j->pegawais->isNotEmpty())->count();
        $posisiKosong = $totalPosisi - $posisiTerisi;

        // Build top-level leadership (Komisaris above Direksi) & division branches for the Organization Chart
        $topLevelPositions = $orderedPositions->filter(fn (Jabatan $j) => $j->resolveLevel() === 1 && empty($j->parent_id))->values();
        $topKomisaris = $topLevelPositions->filter(fn (Jabatan $j) => str_contains(strtolower($j->nama_jabatan ?? ''), 'komisaris'))->values();
        $topLeaders = $topLevelPositions->reject(fn (Jabatan $j) => $topKomisaris->contains('id', $j->id))->values();
        $remaining = $orderedPositions->reject(fn (Jabatan $j) => $topLevelPositions->contains('id', $j->id));

        $divisionBranches = $remaining
            ->groupBy('divisi_id')
            ->map(function (Collection $positions) {
                $divisi = $positions->first()?->divisi;
                $sorted = $positions->sortBy([
                    fn (Jabatan $a, Jabatan $b) => $a->resolveLevel() <=> $b->resolveLevel(),
                    fn (Jabatan $a, Jabatan $b) => $b->effectiveGajiPerHari() <=> $a->effectiveGajiPerHari(),
                    fn (Jabatan $a, Jabatan $b) => strcmp($a->nama_jabatan, $b->nama_jabatan),
                ])->values();

                return [
                    'divisi' => $divisi,
                    'tree' => $this->buildDivisionTree($sorted),
                    'min_level' => $sorted->first()?->resolveLevel() ?? 99,
                    'filled_count' => $sorted->filter(fn (Jabatan $j) => $j->pegawais->isNotEmpty())->count(),
                    'total_count' => $sorted->count(),
                ];
            })
            ->sortBy([
                fn ($a, $b) => $a['min_level'] <=> $b['min_level'],
                fn ($a, $b) => strcmp($a['divisi']->nama_divisi ?? '', $b['divisi']->nama_divisi ?? ''),
            ])
            ->values();

        return view('organisasi.index', compact(
            'allDivisis',
            'kantors',
            'allJabatans',
            'allPegawais',
            'orderedPositions',
            'topKomisaris',
            'topLeaders',
            'divisionBranches',
            'totalDivisi',
            'totalPosisi',
            'posisiTerisi',
            'posisiKosong',
            'divisiId',
            'kantorId',
            'statusIsi',
            'q'
        ));
    }

    public function updateHierarki(Request $request, Jabatan $jabatan)
    {
        $validated = $request->validate([
            'parent_id' => ['nullable', 'exists:jabatan,id', 'not_in:' . $jabatan->id],
            'level_urutan' => ['nullable', 'integer', 'min:1', 'max:6'],
        ]);

        $jabatan->update([
            'parent_id' => $validated['parent_id'] ?: null,
            'level_urutan' => $validated['level_urutan'] ?: null,
        ]);

        return redirect()
            ->route('organisasi.index', $request->only(['divisi_id', 'kantor_id', 'status_isi', 'q']))
            ->with('success', "Hierarki posisi {$jabatan->nama_jabatan} berhasil diperbarui.");
    }

    public function updatePegawai(Request $request, Jabatan $jabatan)
    {
        $validated = $request->validate([
            'pegawai_ids' => ['nullable', 'array'],
            'pegawai_ids.*' => ['string', 'exists:pegawais,id'],
        ]);

        $pegawaiIds = array_values(array_unique($validated['pegawai_ids'] ?? []));

        DB::transaction(function () use ($jabatan, $pegawaiIds) {
            Pegawai::where('jabatan_id', $jabatan->id)
                ->when(!empty($pegawaiIds), fn ($q) => $q->whereNotIn('id', $pegawaiIds))
                ->update(['jabatan_id' => null]);

            if (!empty($pegawaiIds)) {
                Pegawai::whereIn('id', $pegawaiIds)->update([
                    'jabatan_id' => $jabatan->id,
                    'divisi_id' => $jabatan->divisi_id,
                ]);
            }
        });

        return redirect()
            ->route('organisasi.index', $request->only(['divisi_id', 'kantor_id', 'status_isi', 'q']))
            ->with('success', "Pengisi posisi {$jabatan->nama_jabatan} berhasil diperbarui.");
    }

    public function removePegawai(Request $request, Jabatan $jabatan, Pegawai $pegawai)
    {
        if ($pegawai->jabatan_id === $jabatan->id) {
            $pegawai->update(['jabatan_id' => null]);
        }

        return redirect()
            ->route('organisasi.index', $request->only(['divisi_id', 'kantor_id', 'status_isi', 'q']))
            ->with('success', "{$pegawai->nama_lengkap} berhasil dihapus dari posisi {$jabatan->nama_jabatan}.");
    }

    /**
     * Build nested hierarchy inside a division:
     * Uses explicit parent_id when present, otherwise groups by tier from highest to lowest.
     */
    private function buildDivisionTree(Collection $sortedPositions): array
    {
        $byId = $sortedPositions->keyBy('id');
        $childrenMap = [];
        $roots = [];

        foreach ($sortedPositions as $pos) {
            if (!empty($pos->parent_id) && $byId->has($pos->parent_id)) {
                $childrenMap[$pos->parent_id][] = $pos;
            } else {
                $roots[] = $pos;
            }
        }

        // If no explicit parent_id links exist inside this division, chain tiers top-to-bottom
        if (empty($childrenMap) && count($roots) > 1) {
            $tiers = collect($roots)->groupBy(fn (Jabatan $j) => $j->resolveLevel())->sortKeys();
            $tierKeys = $tiers->keys()->values();
            if ($tierKeys->count() > 1) {
                $topTierNodes = $tiers->get($tierKeys->first())->all();
                $anchorParent = $topTierNodes[0];
                $currentParent = $anchorParent;

                for ($t = 1; $t < $tierKeys->count(); $t++) {
                    $tierNodes = $tiers->get($tierKeys->get($t))->all();
                    foreach ($tierNodes as $node) {
                        $childrenMap[$currentParent->id][] = $node;
                    }
                    $currentParent = $tierNodes[0];
                }
                $roots = $topTierNodes;
            }
        }

        $buildNode = function (Jabatan $jabatan) use (&$buildNode, &$childrenMap): array {
            $kids = $childrenMap[$jabatan->id] ?? [];
            return [
                'jabatan' => $jabatan,
                'children' => array_map($buildNode, $kids),
            ];
        };

        return array_map($buildNode, $roots);
    }
}
