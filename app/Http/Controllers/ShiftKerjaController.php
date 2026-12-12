<?php

namespace App\Http\Controllers;

use App\Models\ShiftKerja;
use Illuminate\Http\Request;

class ShiftKerjaController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q', ''));

        $query = ShiftKerja::query();

        if ($status === '1') {
            $query->where('status', true);
        } elseif ($status === '0') {
            $query->where('status', false);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_shift', 'like', '%' . $q . '%')
                    ->orWhere('nama_shift', 'like', '%' . $q . '%');
            });
        }

        $shifts = $query->orderBy('created_at', 'asc')->get();

        return view('shift-kerja.index', compact('shifts', 'status', 'q'));
    }

    public function create()
    {
        return view(request()->ajax() ? 'shift-kerja.create-form' : 'shift-kerja.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_shift' => 'required|string|max:255',
            'jam_masuk'  => 'required',
            'jam_keluar' => 'required',
            'status'     => 'required|boolean',
        ]);

        $shift = ShiftKerja::createShift($request->all());

        if ($request->expectsJson()) {
            if ($request->hasSession()) {
                $request->session()->flash('success', 'Shift Kerja berhasil ditambahkan.');
                $request->session()->flash('target_id', $shift->id);
            }
            return response()->json(['message' => 'Shift Kerja berhasil ditambahkan.'], 201);
        }

        return redirect()
            ->route('shift-kerja.index')
            ->with('success', 'Shift Kerja berhasil ditambahkan.')
            ->with('target_id', $shift->id);
    }

    public function show($id)
    {
        $shift = ShiftKerja::findOrFail($id);
        return view('shift-kerja.detail-content', compact('shift'));
    }

    public function edit($id)
    {
        $shift = ShiftKerja::findOrFail($id);
        return view(request()->ajax() ? 'shift-kerja.edit-form' : 'shift-kerja.edit', compact('shift'));
    }

    public function update(Request $request, $id)
    {
        $shift = ShiftKerja::findOrFail($id);

        $request->validate([
            'nama_shift' => 'required|string|max:255',
            'jam_masuk'  => 'required',
            'jam_keluar' => 'required',
            'status'     => 'required|boolean',
        ]);

        $shift->updateShift($request->all());

        if ($request->expectsJson()) {
            if ($request->hasSession()) {
                $request->session()->flash('success', 'Shift Kerja berhasil diperbarui.');
                $request->session()->flash('target_id', $shift->id);
            }
            return response()->json(['message' => 'Shift Kerja berhasil diperbarui.'], 200);
        }

        return redirect()
            ->route('shift-kerja.index')
            ->with('success', 'Shift Kerja berhasil diperbarui.')
            ->with('target_id', $shift->id);
    }

    public function destroy($id)
    {
        $shift = ShiftKerja::findOrFail($id);
        $shift->delete();

        return redirect()
            ->route('shift-kerja.index')
            ->with('success', 'Shift Kerja berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        try {
            $shift = ShiftKerja::findOrFail($id);
            $shift->toggleStatus();

            return response()->json([
                'success' => true,
                'message' => 'Status shift berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status shift.'
            ], 500);
        }
    }
}
