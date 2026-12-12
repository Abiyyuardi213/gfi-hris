<?php

namespace App\Http\Controllers;

use App\Models\Kantor;
use App\Models\Kota;
use Illuminate\Http\Request;

class KantorController extends Controller
{
    public function index(Request $request)
    {
        $tipe = $request->query('tipe_kantor');
        $kotaId = $request->query('kota_id');
        $status = $request->query('status');
        $q = trim((string) $request->query('q', ''));

        $query = Kantor::with('kota');

        if (in_array($tipe, ['Pusat', 'Cabang'], true)) {
            $query->where('tipe_kantor', $tipe);
        }

        if (!empty($kotaId)) {
            $query->where('kota_id', $kotaId);
        }

        if ($status === '1') {
            $query->where('status', true);
        } elseif ($status === '0') {
            $query->where('status', false);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_kantor', 'like', '%' . $q . '%')
                    ->orWhere('nama_kantor', 'like', '%' . $q . '%')
                    ->orWhere('alamat', 'like', '%' . $q . '%')
                    ->orWhere('no_telp', 'like', '%' . $q . '%')
                    ->orWhere('email', 'like', '%' . $q . '%');
            });
        }

        $kantors = $query->orderBy('created_at', 'asc')->get();
        $kotas = Kota::orderBy('kota')->get();

        return view('kantor.index', compact('kantors', 'kotas', 'tipe', 'kotaId', 'status', 'q'));
    }

    public function create()
    {
        $kotas = Kota::all();
        return view(request()->ajax() ? 'kantor.create-form' : 'kantor.create', compact('kotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kantor' => 'required|string|max:255',
            'tipe_kantor' => 'required|in:Pusat,Cabang',
            'no_telp'     => 'nullable|string',
            'email'       => 'nullable|email',
            'kota_id'     => 'nullable|exists:kota,id',
            'alamat'      => 'nullable|string',
            'status'      => 'required|boolean',
        ]);

        $kantor = Kantor::createKantor($request->all());

        \App\Helpers\ActivityLogger::log('Create Kantor', 'Menambahkan kantor baru: ' . $kantor->nama_kantor);

        if ($request->expectsJson()) {
            if ($request->hasSession()) $request->session()->flash('success', 'Kantor berhasil ditambahkan.');
            return response()->json(['message' => 'Kantor berhasil ditambahkan.'], 201);
        }

        return redirect()
            ->route('kantor.index')
            ->with('success', 'Kantor berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kantor = Kantor::with('kota')->findOrFail($id);
        return view(request()->ajax() ? 'kantor.detail-content' : 'kantor.show', compact('kantor'));
    }

    public function edit($id)
    {
        $kantor = Kantor::findOrFail($id);
        $kotas = Kota::all();
        return view(request()->ajax() ? 'kantor.edit-form' : 'kantor.edit', compact('kantor', 'kotas'));
    }

    public function update(Request $request, $id)
    {
        $kantor = Kantor::findOrFail($id);

        $request->validate([
            'nama_kantor' => 'required|string|max:255',
            'tipe_kantor' => 'required|in:Pusat,Cabang',
            'no_telp'     => 'nullable|string',
            'email'       => 'nullable|email',
            'kota_id'     => 'nullable|exists:kota,id',
            'alamat'      => 'nullable|string',
            'status'      => 'required|boolean',
        ]);

        $kantor->updateKantor($request->all());

        \App\Helpers\ActivityLogger::log('Update Kantor', 'Memperbarui kantor: ' . $kantor->nama_kantor);

        if ($request->expectsJson()) {
            if ($request->hasSession()) $request->session()->flash('success', 'Kantor berhasil diperbarui.');
            return response()->json(['message' => 'Kantor berhasil diperbarui.']);
        }

        return redirect()
            ->route('kantor.index')
            ->with('success', 'Kantor berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kantor = Kantor::findOrFail($id);
        $nama = $kantor->nama_kantor;
        $kantor->delete();

        \App\Helpers\ActivityLogger::log('Delete Kantor', 'Menghapus kantor: ' . $nama);

        return redirect()
            ->route('kantor.index')
            ->with('success', 'Kantor berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        try {
            $kantor = Kantor::findOrFail($id);
            $kantor->toggleStatus();

            \App\Helpers\ActivityLogger::log('Toggle Status Kantor', 'Mengubah status kantor: ' . $kantor->nama_kantor);

            return response()->json([
                'success' => true,
                'message' => 'Status kantor berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status kantor.'
            ], 500);
        }
    }
}
