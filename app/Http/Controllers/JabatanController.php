<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Divisi;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index()
    {
        $jabatans = Jabatan::with('divisi')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('jabatan.index', compact('jabatans'));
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
            'divisi_id'    => 'required|exists:divisi,id',
            'nama_jabatan' => 'required|string|max:255',
            'gaji_per_hari' => 'required|numeric|min:0',
            'deskripsi'    => 'nullable|string',
            'status'       => 'required|boolean',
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
            'divisi_id'    => 'required|exists:divisi,id',
            'nama_jabatan' => 'required|string|max:255',
            'gaji_per_hari' => 'required|numeric|min:0',
            'deskripsi'    => 'nullable|string',
            'status'       => 'required|boolean',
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
