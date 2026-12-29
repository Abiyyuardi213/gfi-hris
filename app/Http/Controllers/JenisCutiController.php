<?php

namespace App\Http\Controllers;

use App\Models\JenisCuti;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisCutiController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $jenisCutis = JenisCuti::withCount(['cutis', 'pengajuanIzins'])
            ->when($q !== '', fn ($query) => $query->where('nama_jenis', 'like', "%{$q}%"))
            ->orderBy('nama_jenis')
            ->get();

        return view('jenis-cuti.index', compact('jenisCutis', 'q'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jenis' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jenis_cutis', 'nama_jenis')->whereNull('deleted_at'),
            ],
            'kuota' => 'required|integer|min:0|max:365',
        ]);

        JenisCuti::create($validated);

        return redirect()
            ->route('jenis-cuti.index')
            ->with('success', 'Jenis cuti berhasil ditambahkan.');
    }

    public function update(Request $request, JenisCuti $jenisCuti)
    {
        $validated = $request->validate([
            'nama_jenis' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jenis_cutis', 'nama_jenis')
                    ->ignore($jenisCuti->id)
                    ->whereNull('deleted_at'),
            ],
            'kuota' => 'required|integer|min:0|max:365',
        ]);

        $jenisCuti->update($validated);

        return redirect()
            ->route('jenis-cuti.index')
            ->with('success', 'Jenis cuti berhasil diperbarui.');
    }

    public function destroy(JenisCuti $jenisCuti)
    {
        $jenisCuti->delete();

        return redirect()
            ->route('jenis-cuti.index')
            ->with('success', 'Jenis cuti berhasil dihapus.');
    }
}
