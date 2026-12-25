<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Divisi;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index(Request $request)
    {
        $divisiId = $request->query('divisi_id');
        $tipeGaji = $request->query('tipe_gaji');
        $status = $request->query('status');
        $q = trim((string) $request->query('q', ''));

        $query = Jabatan::with('divisi');

        if (!empty($divisiId)) {
            $query->where('divisi_id', $divisiId);
        }

        if (in_array($tipeGaji, ['harian', 'bulanan'], true)) {
            $query->where('tipe_gaji', $tipeGaji);
        }

        if ($status === '1') {
            $query->where('status', true);
        } elseif ($status === '0') {
            $query->where('status', false);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_jabatan', 'like', '%' . $q . '%')
                    ->orWhere('nama_jabatan', 'like', '%' . $q . '%')
                    ->orWhere('deskripsi', 'like', '%' . $q . '%');
            });
        }

        $jabatans = $query->orderBy('created_at', 'asc')->get();
        $allDivisis = Divisi::orderBy('nama_divisi')->get();
        $divisis = Divisi::where('status', true)->orderBy('nama_divisi')->get();

        return view('jabatan.index', compact('jabatans', 'allDivisis', 'divisis', 'divisiId', 'tipeGaji', 'status', 'q'));
    }

    public function create()
    {
        $divisis = Divisi::where('status', true)
            ->get();

        return view(request()->ajax() ? 'jabatan.create-form' : 'jabatan.create', compact('divisis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'divisi_id'      => 'required|exists:divisi,id',
            'nama_jabatan'   => 'required|string|max:255',
            'tipe_gaji'      => 'required|in:harian,bulanan',
            'gaji_per_hari'  => 'required_if:tipe_gaji,harian|nullable|numeric|min:0',
            'gaji_per_bulan' => 'required_if:tipe_gaji,bulanan|nullable|numeric|min:0',
            'deskripsi'      => 'nullable|string',
            'status'         => 'required|boolean',
        ]);

        $jabatan = Jabatan::createJabatan($request->all());

        if ($request->expectsJson()) {
            if ($request->hasSession()) {
                $request->session()->flash('success', 'Jabatan berhasil ditambahkan.');
                $request->session()->flash('target_id', $jabatan->id);
            }
            return response()->json(['message' => 'Jabatan berhasil ditambahkan.'], 201);
        }

        return redirect()
            ->route('jabatan.index')
            ->with('success', 'Jabatan berhasil ditambahkan.')
            ->with('target_id', $jabatan->id);
    }

    public function show($id)
    {
        $jabatan = Jabatan::with('divisi')
            ->findOrFail($id);

        return view(request()->ajax() ? 'jabatan.detail-content' : 'jabatan.show', compact('jabatan'));
    }

    public function edit($id)
    {
        $jabatan = Jabatan::findOrFail($id);

        $divisis = Divisi::where(function ($query) use ($jabatan) {
            $query->where('status', true)->orWhere('id', $jabatan->divisi_id);
        })->orderBy('nama_divisi')
            ->get();

        return view(request()->ajax() ? 'jabatan.edit-form' : 'jabatan.edit', compact('jabatan', 'divisis'));
    }

    public function update(Request $request, $id)
    {
        $jabatan = Jabatan::findOrFail($id);

        $request->validate([
            'divisi_id'      => 'required|exists:divisi,id',
            'nama_jabatan'   => 'required|string|max:255',
            'tipe_gaji'      => 'required|in:harian,bulanan',
            'gaji_per_hari'  => 'required_if:tipe_gaji,harian|nullable|numeric|min:0',
            'gaji_per_bulan' => 'required_if:tipe_gaji,bulanan|nullable|numeric|min:0',
            'deskripsi'      => 'nullable|string',
            'status'         => 'required|boolean',
        ]);

        $jabatan->updateJabatan($request->all());

        if ($request->expectsJson()) {
            if ($request->hasSession()) {
                $request->session()->flash('success', 'Jabatan berhasil diperbarui.');
                $request->session()->flash('target_id', $jabatan->id);
            }
            return response()->json(['message' => 'Jabatan berhasil diperbarui.'], 200);
        }

        return redirect()
            ->route('jabatan.index')
            ->with('success', 'Jabatan berhasil diperbarui.')
            ->with('target_id', $jabatan->id);
    }

    public function destroy($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->delete();

        return redirect()
            ->route('jabatan.index')
            ->with('success', 'Jabatan berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        try {
            $jabatan = Jabatan::findOrFail($id);
            $jabatan->toggleStatus();

            return response()->json([
                'success' => true,
                'message' => 'Status jabatan berhasil diperbarui.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status jabatan.',
            ], 500);
        }
    }

    public function getByDivisi($divisi_id)

    {
        $jabatans = Jabatan::where('divisi_id', $divisi_id)
            ->where('status', true)
            ->orderBy('nama_jabatan', 'asc')
            ->get();

        return response()->json($jabatans);
    }
}
