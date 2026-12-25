<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Kantor;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\StatusPegawai;
use App\Models\User;
use App\Models\Role;
use App\Models\ShiftKerja;
use App\Services\PegawaiExcelService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->hasSession()) {
            $request->session()->put('pegawai_index_query', $request->query());
        }

        $kantorId = $request->query('kantor_id');
        $divisiId = $request->query('divisi_id');
        $jabatanId = $request->query('jabatan_id');
        $statusPegawaiId = $request->query('status_pegawai_id');
        $q = trim((string) $request->query('q', ''));

        $pegawais = $this->buildFilteredQuery($request)->latest()->get();
        $kantors = Kantor::orderBy('nama_kantor')->get();
        $divisis = Divisi::orderBy('nama_divisi')->get();
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();
        $statusPegawais = StatusPegawai::orderBy('nama_status')->get();

        return view('pegawai.index', compact(
            'pegawais',
            'kantors',
            'divisis',
            'jabatans',
            'statusPegawais',
            'kantorId',
            'divisiId',
            'jabatanId',
            'statusPegawaiId',
            'q'
        ));
    }

    public function exportExcel(Request $request, PegawaiExcelService $excel)
    {
        $pegawais = $this->buildFilteredQuery($request)->orderBy('nama_lengkap')->get();
        $spreadsheet = $excel->buildExportSpreadsheet($pegawais);
        $tempPath = $excel->writeToTempFile($spreadsheet);
        $fileName = 'data-pegawai-' . date('Ymd-His') . '.xlsx';

        return response()->download($tempPath, $fileName)->deleteFileAfterSend(true);
    }

    public function previewImportExcel(Request $request, PegawaiExcelService $excel)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $preview = $excel->previewFromFile($request->file('file')->getRealPath());
            return response()->json($preview);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Gagal membaca file Excel: ' . $e->getMessage()], 500);
        }
    }

    public function importExcel(Request $request, PegawaiExcelService $excel)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $result = $excel->importFromFile($request->file('file')->getRealPath());
            return redirect()
                ->route('pegawai.index')
                ->with('success', "Import Excel berhasil: {$result['updated']} data pegawai diperbarui, {$result['created']} data pegawai baru ditambahkan.");
        } catch (\Throwable $e) {
            return redirect()
                ->route('pegawai.index')
                ->with('error', 'Import Excel gagal: ' . $e->getMessage());
        }
    }

    private function buildFilteredQuery(Request $request)
    {
        $kantorId = $request->query('kantor_id');
        $divisiId = $request->query('divisi_id');
        $jabatanId = $request->query('jabatan_id');
        $statusPegawaiId = $request->query('status_pegawai_id');
        $q = trim((string) $request->query('q', ''));

        $query = Pegawai::with(['kantor', 'divisi', 'jabatan', 'statusPegawai', 'user', 'shiftKerja']);

        if (!empty($kantorId)) {
            $query->where('kantor_id', $kantorId);
        }

        if (!empty($divisiId)) {
            $query->where('divisi_id', $divisiId);
        }

        if (!empty($jabatanId)) {
            $query->where('jabatan_id', $jabatanId);
        }

        if (!empty($statusPegawaiId)) {
            $query->where('status_pegawai_id', $statusPegawaiId);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nip', 'like', '%' . $q . '%')
                    ->orWhere('nik', 'like', '%' . $q . '%')
                    ->orWhere('nama_lengkap', 'like', '%' . $q . '%')
                    ->orWhere('email_pribadi', 'like', '%' . $q . '%')
                    ->orWhere('no_hp', 'like', '%' . $q . '%');
            });
        }

        return $query;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kantors = Kantor::all();
        $divisis = Divisi::all();
        $jabatans = Jabatan::all();
        $statusPegawais = StatusPegawai::all();
        $shiftKerjas = ShiftKerja::where('status', true)->get();

        return view('pegawai.create', compact('kantors', 'divisis', 'jabatans', 'statusPegawais', 'shiftKerjas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:pegawais,nik',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat_ktp' => 'nullable|string',
            'alamat_domisili' => 'nullable|string',
            'no_hp' => 'nullable|string|max:15',
            'email_pribadi' => 'nullable|email|max:255',
            'agama' => 'nullable|string',
            'status_pernikahan' => 'nullable|string',
            'tanggal_masuk' => 'required|date',
            'masa_kontrak' => 'nullable|integer|in:' . implode(',', Pegawai::MASA_KONTRAK_OPTIONS),
            'kantor_id' => 'required|exists:kantor,id',
            'divisi_id' => 'required|exists:divisi,id',
            'jabatan_id' => 'required|exists:jabatan,id',
            'status_pegawai_id' => 'required|exists:status_pegawai,id',
            'shift_kerja_id' => 'required|exists:shift_kerja,id',
            'foto' => 'nullable|image|max:2048', // Max 2MB
        ]);

        DB::beginTransaction();
        try {
            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('foto-pegawai', 'public');
                $validated['foto'] = $path;
            }

            // Create User Account
            // Password default: DDMMYYYY
            $password = \Carbon\Carbon::parse($request->tanggal_lahir)->format('dmY');

            // Role Pegawai
            $role = Role::where('role_name', 'Pegawai')->first();
            if (!$role) {
                // Fallback or create? Better to fail if role setup is wrong, but let's try 'User'
                $role = Role::where('role_name', 'User')->first();
            }

            $email = $request->email_pribadi ?? $request->nik . '@hris.local';

            $user = User::create([
                'id' => (string) Str::uuid(),
                'name' => $request->nama_lengkap,
                'email' => $email,
                'password' => bcrypt($password),
                'role_id' => $role ? $role->id : null,
                'foto' => $validated['foto'] ?? null,
                'status' => true,
            ]);

            $validated['user_id'] = $user->id;
            $validated = $this->applyKontrakData($validated);

            Pegawai::create($validated);

            DB::commit();
            return redirect()->route('pegawai.index', session('pegawai_index_query', []))->with('success', 'Data pegawai berhasil ditambahkan. Akun login dibuat (Pass: ddmmyyyy).');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pegawai $pegawai)
    {
        return view('pegawai.show', compact('pegawai'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pegawai $pegawai)
    {
        $kantors = Kantor::all();
        $divisis = Divisi::all();
        $jabatans = Jabatan::all();
        $statusPegawais = StatusPegawai::all();
        $shiftKerjas = ShiftKerja::where('status', true)->get();

        return view('pegawai.edit', compact('pegawai', 'kantors', 'divisis', 'jabatans', 'statusPegawais', 'shiftKerjas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pegawai $pegawai)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:pegawais,nik,' . $pegawai->id,
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat_ktp' => 'nullable|string',
            'alamat_domisili' => 'nullable|string',
            'no_hp' => 'nullable|string|max:15',
            'email_pribadi' => 'nullable|email|max:255',
            'agama' => 'nullable|string',
            'status_pernikahan' => 'nullable|string',
            'tanggal_masuk' => 'required|date',
            'masa_kontrak' => 'nullable|integer|in:' . implode(',', Pegawai::MASA_KONTRAK_OPTIONS),
            'tanggal_keluar' => 'nullable|date',
            'kantor_id' => 'required|exists:kantor,id',
            'divisi_id' => 'required|exists:divisi,id',
            'jabatan_id' => 'required|exists:jabatan,id',
            'status_pegawai_id' => 'required|exists:status_pegawai,id',
            'shift_kerja_id' => 'required|exists:shift_kerja,id',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('foto-pegawai', 'public');
            $validated['foto'] = $path;
        }

        $validated = $this->applyKontrakData($validated);
        $pegawai->update($validated);

        // Update User info if relevant (name/email)? For now keep separate.

        return redirect()->route('pegawai.index', session('pegawai_index_query', []))->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        // Also delete user? Soft delete?
        if ($pegawai->user) {
            // Optional: $pegawai->user->delete();
        }

        return redirect()->route('pegawai.index', session('pegawai_index_query', []))->with('success', 'Data pegawai berhasil dihapus.');
    }

    private function applyKontrakData(array $validated): array
    {
        $masaKontrak = isset($validated['masa_kontrak']) && $validated['masa_kontrak'] !== ''
            ? (int) $validated['masa_kontrak']
            : null;

        $statusPegawai = !empty($validated['status_pegawai_id'])
            ? StatusPegawai::find($validated['status_pegawai_id'])
            : null;

        if ($statusPegawai && !Str::contains(strtolower($statusPegawai->nama_status), 'kontrak')) {
            $masaKontrak = null;
        }

        $validated['masa_kontrak'] = $masaKontrak;
        $validated['tanggal_kontrak_habis'] = $masaKontrak
            ? Pegawai::hitungTanggalKontrakHabis($validated['tanggal_masuk'], $masaKontrak)
            : null;

        return $validated;
    }
}
