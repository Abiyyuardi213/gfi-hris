<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\HariLibur;
use App\Models\Jabatan;
use App\Models\Kantor;
use App\Models\Pegawai;
use App\Models\Presensi;
use App\Models\ShiftKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class PresensiController extends Controller
{
    /**
     * Display a listing of the resource.
     * Accessible by Admin/HRD to see all attendance.
     */
    public function index(Request $request)
    {
        $periode = $request->input('periode', 'harian');
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $tanggalDari = $request->input('tanggal_dari', date('Y-m-01'));
        $tanggalSampai = $request->input('tanggal_sampai', date('Y-m-d'));
        $kantorId = $request->input('kantor_id', '');
        $divisiId = $request->input('divisi_id', '');
        $shiftId = $request->input('shift_kerja_id', '');
        $status = $request->input('status', '');
        $keterlambatan = $request->input('keterlambatan', '');
        $q = trim((string) $request->input('q', ''));

        $kantors = Kantor::where('status', true)->orderBy('nama_kantor')->get();
        $divisis = Divisi::where('status', true)->orderBy('nama_divisi')->get();
        $shifts = ShiftKerja::orderBy('nama_shift')->get();

        $query = Presensi::with(['pegawai.kantor', 'pegawai.jabatan', 'pegawai.divisi', 'shiftKerja', 'pegawai.shiftKerja'])
            ->whereHas('pegawai');

        if ($periode === 'harian' && !empty($tanggal)) {
            $query->whereDate('tanggal', $tanggal);
        } elseif ($periode === 'rentang') {
            if (!empty($tanggalDari)) {
                $query->whereDate('tanggal', '>=', $tanggalDari);
            }
            if (!empty($tanggalSampai)) {
                $query->whereDate('tanggal', '<=', $tanggalSampai);
            }
        } elseif ($periode === 'bulan_ini') {
            $query->whereYear('tanggal', date('Y'))
                ->whereMonth('tanggal', date('m'));
        }
        // When $periode === 'semua', no date range constraint is applied

        if ($kantorId !== '') {
            $query->whereHas('pegawai', fn ($sub) => $sub->where('kantor_id', $kantorId));
        }

        if ($divisiId !== '') {
            $query->whereHas('pegawai', fn ($sub) => $sub->where('divisi_id', $divisiId));
        }

        if ($shiftId !== '') {
            $query->where(function ($sub) use ($shiftId) {
                $sub->where('shift_kerja_id', $shiftId)
                    ->orWhere(function ($fallback) use ($shiftId) {
                        $fallback->whereNull('shift_kerja_id')
                            ->whereHas('pegawai', fn ($p) => $p->where('shift_kerja_id', $shiftId));
                    });
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($q !== '') {
            $query->whereHas('pegawai', function ($sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nip', 'like', "%{$q}%");
            });
        }

        $presensis = $query->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->get();

        if ($keterlambatan === 'terlambat') {
            $presensis = $presensis->filter(fn (Presensi $p) => $p->resolveTerlambatMinutes() > 0)->values();
        } elseif ($keterlambatan === 'tepat_waktu') {
            $presensis = $presensis->filter(fn (Presensi $p) => $p->resolveTerlambatMinutes() <= 0)->values();
        }

        return view('presensi.index', compact(
            'presensis',
            'periode',
            'tanggal',
            'tanggalDari',
            'tanggalSampai',
            'kantorId',
            'divisiId',
            'shiftId',
            'status',
            'keterlambatan',
            'q',
            'kantors',
            'divisis',
            'shifts'
        ));
    }

    /**
     * Show the form for check-in/check-out.
     * Accessible by regular Pegawai.
     */
    public function create()
    {
        $user = Auth::user();
        $pegawai = Pegawai::where('user_id', $user->id)->first();

        if (!$pegawai) {
            return redirect()->route('dashboard')->with('error', 'Akun anda tidak terhubung dengan data pegawai.');
        }

        $today = Carbon::now()->format('Y-m-d');
        $presensi = Presensi::where('pegawai_id', $pegawai->id)
            ->whereDate('tanggal', $today)
            ->first();

        // Check if today is holiday?
        $hariLibur = HariLibur::whereDate('tanggal', $today)->first();

        return view('presensi.create', compact('pegawai', 'presensi', 'hariLibur'));
    }

    /**
     * Store logic for Check In
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $pegawai = Pegawai::where('user_id', $user->id)->with('shiftKerja')->first();

        if (!$pegawai) {
            return response()->json(['success' => false, 'message' => 'Pegawai not found.']);
        }

        $request->validate([
            'foto' => 'required', // Base64 or uploaded file
            'lokasi' => 'required', // Lat,Long
        ]);

        $timezone = 'Asia/Jakarta';
        $now = Carbon::now($timezone);
        $today = $now->format('Y-m-d');

        // Check if already checked in
        $presensi = Presensi::where('pegawai_id', $pegawai->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($presensi && $presensi->jam_masuk) {
            return response()->json(['success' => false, 'message' => 'Anda sudah melakukan absen masuk hari ini.']);
        }

        // Get Shift info (from Pegawai relation)
        $shift = $pegawai->shiftKerja;

        // Fallback: If no shift assigned, use the first available shift
        if (!$shift) {
            $shift = ShiftKerja::first();
        }

        // Calculate Lateness
        $terlambat = Presensi::calculateTerlambatMinutes($today, $now, $shift);

        // Process Image
        $image = $request->foto; // Base64 string usually "data:image/png;base64,....."
        $image = str_replace('data:image/png;base64,', '', $image);
        $image = str_replace('data:image/jpeg;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = 'presensi/masuk/' . $pegawai->nip . '-' . $today . '-' . time() . '.png';

        Storage::disk('public')->put($imageName, base64_decode($image));

        // Create or Update Presensi record
        // It helps if the record was pre-created by a nightly job with 'Alpa', allowing us to update it.
        // But for MVP, we create it now.

        $data = [
            'pegawai_id' => $pegawai->id,
            'shift_kerja_id' => $shift ? $shift->id : null,
            'tanggal' => $today,
            'jam_masuk' => $now->format('H:i:s'),
            'foto_masuk' => $imageName,
            'lokasi_masuk' => $request->lokasi,
            'status' => 'Hadir',
            'terlambat' => $terlambat,
        ];

        if ($presensi) {
            $presensi->update($data);
        } else {
            Presensi::create($data);
        }

        return response()->json(['success' => true, 'message' => 'Absen Masuk Berhasil!']);
    }

    /**
     * Update logic for Check Out
     */
    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $pegawai = Pegawai::where('user_id', $user->id)->first();

        if (!$pegawai) {
            return response()->json(['success' => false, 'message' => 'Pegawai not found.']);
        }

        $request->validate([
            'foto' => 'required',
            'lokasi' => 'required',
        ]);

        $timezone = 'Asia/Jakarta';
        $now = Carbon::now($timezone);
        $today = $now->format('Y-m-d');

        $presensi = Presensi::where('pegawai_id', $pegawai->id)
            ->whereDate('tanggal', $today)
            ->first();

        if (!$presensi) {
            return response()->json(['success' => false, 'message' => 'Anda belum absen masuk hari ini.']);
        }

        if ($presensi->jam_pulang) {
            return response()->json(['success' => false, 'message' => 'Anda sudah melakukan absen pulang hari ini.']);
        }

        // Calculate Early Leave
        $pulangCepat = 0;
        $shift = $presensi->shiftKerja; // Use saved shift or current shift
        if ($shift) {
            $jamPulangShift = Carbon::parse($today . ' ' . $shift->jam_keluar, $timezone);
            if ($now->lt($jamPulangShift)) {
                $pulangCepat = $jamPulangShift->diffInMinutes($now);
            }
        }

        // Process Image
        $image = $request->foto;
        $image = str_replace('data:image/png;base64,', '', $image);
        $image = str_replace('data:image/jpeg;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = 'presensi/pulang/' . $pegawai->nip . '-' . $today . '-' . time() . '.png';

        Storage::disk('public')->put($imageName, base64_decode($image));

        $presensi->update([
            'jam_pulang' => $now->format('H:i:s'),
            'foto_pulang' => $imageName,
            'lokasi_pulang' => $request->lokasi,
            'pulang_cepat' => $pulangCepat,
        ]);

        return response()->json(['success' => true, 'message' => 'Absen Pulang Berhasil!']);
    }

    /**
     * Update Presensi (Admin Validation)
     */
    public function update(Request $request, $id)
    {
        // Check role (case-insensitive) to be safe, though middleware handles it.
        $roleName = strtolower(Auth::user()->role->role_name);
        if ($roleName != 'super admin' && $roleName != 'admin') {
            return redirect()->back()->with('error', 'Unauthorized.');
        }

        $presensi = Presensi::findOrFail($id);

        $request->validate([
            'status' => 'required',
        ]);

        $data = [
            'status' => $request->status,
            'jam_masuk' => $request->jam_masuk, // Format 'H:i' from input type=time is fine, simpler than full datetime for now
            'jam_pulang' => $request->jam_pulang,
            'keterangan' => $request->keterangan,
        ];

        // Recalculate Terlambat/Pulang Cepat if needed?
        // For manual validation/override, usually the admin manually sets things or we trust the status.
        // But if they change 'jam_masuk', we could recalculate 'terlambat'.
        // Let's simple update for now, as Admin "Validation" often implies overriding calculated values.

        // Recalculate Terlambat
        if ($request->jam_masuk) {
            $shift = $presensi->shiftKerja;

            // If Presensi has no Shift recorded, try fetching from Pegawai
            if (!$shift) {
                $shift = $presensi->pegawai->shiftKerja;
                if ($shift) {
                    $data['shift_kerja_id'] = $shift->id; // Assign shift to presensi
                }
            }

            if ($shift) {
                $data['terlambat'] = Presensi::calculateTerlambatMinutes($presensi->tanggal, $request->jam_masuk, $shift);
            }
        }

        $presensi->update($data);

        return redirect()->back()->with('success', 'Data presensi berhasil diperbarui.');
    }

    /**
     * Monthly Summary View for Admin or Personal
     */
    public function summary(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->role || !$user->role->isAdminPanelRole()) {
            abort(403, 'Anda tidak memiliki akses ke halaman Rekap Absensi.');
        }

        $currentMonth = (int) $request->input('month', date('m'));
        $currentYear = (int) $request->input('year', date('Y'));
        $kantorId = $request->input('kantor_id', '');
        $divisiId = $request->input('divisi_id', '');
        $jabatanId = $request->input('jabatan_id', '');
        $shiftId = $request->input('shift_kerja_id', '');
        $kondisi = $request->input('kondisi', '');
        $q = trim((string) $request->input('q', ''));

        $kantors = Kantor::where('status', true)->orderBy('nama_kantor')->get();
        $divisis = Divisi::where('status', true)->orderBy('nama_divisi')->get();
        $jabatans = Jabatan::where('status', true)->orderBy('nama_jabatan')->get();
        $shifts = ShiftKerja::orderBy('nama_shift')->get();

        $pegawaiQuery = Pegawai::with(['kantor', 'jabatan', 'divisi', 'shiftKerja'])
            ->orderBy('nama_lengkap');

        if ($kantorId !== '') {
            $pegawaiQuery->where('kantor_id', $kantorId);
        }

        if ($divisiId !== '') {
            $pegawaiQuery->where('divisi_id', $divisiId);
        }

        if ($jabatanId !== '') {
            $pegawaiQuery->where('jabatan_id', $jabatanId);
        }

        if ($shiftId !== '') {
            $pegawaiQuery->where('shift_kerja_id', $shiftId);
        }

        if ($q !== '') {
            $pegawaiQuery->where(function ($sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nip', 'like', "%{$q}%");
            });
        }

        $pegawais = $pegawaiQuery->get();

        $presensisByPegawai = Presensi::with(['shiftKerja', 'pegawai.shiftKerja'])
            ->whereIn('pegawai_id', $pegawais->pluck('id'))
            ->whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->orderBy('tanggal', 'asc')
            ->get()
            ->groupBy('pegawai_id');

        if ($kondisi !== '') {
            $pegawais = $pegawais->filter(function (Pegawai $pegawai) use ($presensisByPegawai, $kondisi) {
                $stats = $presensisByPegawai->get($pegawai->id, collect());
                $terlambatCount = $stats->filter(fn ($item) => $item->resolveTerlambatMinutes() > 0)->count();
                $alpaCount = $stats->where('status', 'Alpa')->count();

                return match ($kondisi) {
                    'pernah_terlambat' => $terlambatCount > 0,
                    'pernah_alpa' => $alpaCount > 0,
                    'disiplin' => $stats->isNotEmpty() && $terlambatCount === 0 && $alpaCount === 0,
                    'ada_presensi' => $stats->isNotEmpty(),
                    default => true,
                };
            })->values();
        }

        return view('presensi.summary', compact(
            'pegawais',
            'presensisByPegawai',
            'currentMonth',
            'currentYear',
            'kantorId',
            'divisiId',
            'jabatanId',
            'shiftId',
            'kondisi',
            'q',
            'kantors',
            'divisis',
            'jabatans',
            'shifts'
        ));
    }
}
