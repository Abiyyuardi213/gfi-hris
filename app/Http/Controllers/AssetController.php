<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $kondisi = $request->query('kondisi');
        $status = $request->query('status');
        $pegawaiId = $request->query('pegawai_id');
        $q = trim((string) $request->query('q', ''));

        $query = Asset::with('pegawai');

        if (!empty($kategori)) {
            $query->where('kategori', $kategori);
        }

        if (!empty($kondisi)) {
            $query->where('kondisi', $kondisi);
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        if ($pegawaiId === 'gudang') {
            $query->whereNull('pegawai_id');
        } elseif (!empty($pegawaiId)) {
            $query->where('pegawai_id', $pegawaiId);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_aset', 'like', '%' . $q . '%')
                    ->orWhere('nama_aset', 'like', '%' . $q . '%')
                    ->orWhere('merk_model', 'like', '%' . $q . '%')
                    ->orWhere('nomor_seri', 'like', '%' . $q . '%');
            });
        }

        $assets = $query->latest()->get();
        $pegawais = Pegawai::orderBy('nama_lengkap')->get();
        $kode_aset = $this->nextKodeAset();

        return view('assets.index', compact('assets', 'pegawais', 'kode_aset', 'kategori', 'kondisi', 'status', 'pegawaiId', 'q'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pegawais = Pegawai::orderBy('nama_lengkap')->get();
        $kode_aset = $this->nextKodeAset();

        return view(request()->ajax() ? 'assets.create-form' : 'assets.create', compact('pegawais', 'kode_aset'));
    }

    private function nextKodeAset(): string
    {
        $year = date('Y');
        $lastAsset = Asset::where('kode_aset', 'like', 'INV/' . $year . '/%')
            ->orderBy('kode_aset', 'desc')
            ->first();

        $newNumber = $lastAsset ? ((int) substr($lastAsset->kode_aset, -3) + 1) : 1;

        return 'INV/' . $year . '/' . sprintf('%03d', $newNumber);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_aset' => 'required|unique:assets',
            'nama_aset' => 'required',
            'kategori' => 'required',
            'kondisi' => 'required',
            'status' => 'required',
            'tanggal_pembelian' => 'nullable|date',
            'harga_perolehan' => 'nullable|numeric|min:0',
            'pegawai_id' => 'nullable|exists:pegawais,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only('kode_aset', 'nama_aset', 'kategori', 'merk_model', 'nomor_seri', 'tanggal_pembelian', 'harga_perolehan', 'kondisi', 'status', 'pegawai_id', 'keterangan');

            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('aset-images', 'public');
                $data['foto'] = $path;
            }

            Asset::create($data);

            DB::commit();
            if ($request->expectsJson()) {
                if ($request->hasSession()) $request->session()->flash('success', 'Aset berhasil ditambahkan.');
                return response()->json(['message' => 'Aset berhasil ditambahkan.'], 201);
            }
            return redirect()->route('assets.index')->with('success', 'Aset berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollback();
            if ($request->expectsJson()) {
                report($e);
                return response()->json(['message' => 'Gagal menambahkan aset. Silakan coba kembali.'], 500);
            }
            return redirect()->back()->with('error', 'Gagal menambahkan aset: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $asset = Asset::with('pegawai')->findOrFail($id);
        return view(request()->ajax() ? 'assets.detail-content' : 'assets.show', compact('asset'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $asset = Asset::findOrFail($id);
        $pegawais = Pegawai::orderBy('nama_lengkap')->get();
        return view(request()->ajax() ? 'assets.edit-form' : 'assets.edit', compact('asset', 'pegawais'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_aset' => 'required',
            'kategori' => 'required',
            'kondisi' => 'required',
            'status' => 'required',
            'tanggal_pembelian' => 'nullable|date',
            'harga_perolehan' => 'nullable|numeric|min:0',
            'pegawai_id' => 'nullable|exists:pegawais,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        DB::beginTransaction();
        try {
            $asset = Asset::findOrFail($id);
            $data = $request->only('nama_aset', 'kategori', 'merk_model', 'nomor_seri', 'tanggal_pembelian', 'harga_perolehan', 'kondisi', 'status', 'pegawai_id', 'keterangan');

            if ($request->hasFile('foto')) {
                if ($asset->foto) Storage::disk('public')->delete($asset->foto);
                $path = $request->file('foto')->store('aset-images', 'public');
                $data['foto'] = $path;
            }

            $asset->update($data);

            DB::commit();
            if ($request->expectsJson()) {
                if ($request->hasSession()) $request->session()->flash('success', 'Aset berhasil diperbarui.');
                return response()->json(['message' => 'Aset berhasil diperbarui.']);
            }
            return redirect()->route('assets.index')->with('success', 'Aset berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            if ($request->expectsJson()) {
                report($e);
                return response()->json(['message' => 'Gagal memperbarui aset. Silakan coba kembali.'], 500);
            }
            return redirect()->back()->with('error', 'Gagal memperbarui aset: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $asset = Asset::findOrFail($id);
            if ($asset->foto) Storage::disk('public')->delete($asset->foto);
            $asset->delete();
            return redirect()->route('assets.index')->with('success', 'Aset berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus aset: ' . $e->getMessage());
        }
    }
}

