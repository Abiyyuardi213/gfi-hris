<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\Divisi;
use App\Models\JenisCuti;
use App\Models\Pegawai;
use App\Models\Presensi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CutiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->role && $user->role->isAdminPanelRole();

        $jenisCutiId = $request->input('jenis_cuti_id', '');
        $status = $request->input('status', '');
        $tanggalDari = $request->input('tanggal_dari', '');
        $tanggalSampai = $request->input('tanggal_sampai', '');
        $divisiId = $request->input('divisi_id', '');
        $q = trim((string) $request->input('q', ''));

        $jenisCutis = JenisCuti::orderBy('nama_jenis')->get();
        $divisis = $isAdmin ? Divisi::where('status', true)->orderBy('nama_divisi')->get() : collect();

        $query = Cuti::with(['pegawai.divisi', 'jenisCuti', 'approver'])->latest();

        if (!$isAdmin) {
            $pegawai = Pegawai::where('user_id', $user->id)->first();
            if (!$pegawai) {
                $cutis = collect();
                return view('cuti.index', compact(
                    'cutis',
                    'isAdmin',
                    'jenisCutis',
                    'divisis',
                    'jenisCutiId',
                    'status',
                    'tanggalDari',
                    'tanggalSampai',
                    'divisiId',
                    'q'
                ));
            }
            $query->where('pegawai_id', $pegawai->id);
        } elseif ($divisiId !== '') {
            $query->whereHas('pegawai', fn ($sub) => $sub->where('divisi_id', $divisiId));
        }

        if ($jenisCutiId !== '') {
            $query->where('jenis_cuti_id', $jenisCutiId);
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($tanggalDari !== '') {
            $query->whereDate('tanggal_selesai', '>=', $tanggalDari);
        }

        if ($tanggalSampai !== '') {
            $query->whereDate('tanggal_mulai', '<=', $tanggalSampai);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q, $isAdmin) {
                $sub->where('keterangan', 'like', "%{$q}%");
                if ($isAdmin) {
                    $sub->orWhereHas('pegawai', function ($p) use ($q) {
                        $p->where('nama_lengkap', 'like', "%{$q}%")
                            ->orWhere('nip', 'like', "%{$q}%");
                    });
                }
            });
        }

        $cutis = $query->get();

        return view('cuti.index', compact(
            'cutis',
            'isAdmin',
            'jenisCutis',
            'divisis',
            'jenisCutiId',
            'status',
            'tanggalDari',
            'tanggalSampai',
            'divisiId',
            'q'
        ));
    }

    public function create()
    {
        if (strtolower(Auth::user()->role->role_name ?? '') !== 'pegawai') {
            return redirect()
                ->route('admin.cuti.index')
                ->with('error', 'Hanya pegawai yang dapat mengajukan cuti.');
        }

        $jenisCutis = JenisCuti::orderBy('nama_jenis')->get();
        $pegawai = Pegawai::where('user_id', Auth::id())->first();

        if (!$pegawai) {
            return redirect()->route('cuti.index')->with('error', 'Data pegawai tidak ditemukan.');
        }

        return view('cuti.create', compact('jenisCutis', 'pegawai'));
    }

    public function store(Request $request)
    {
        if (strtolower(Auth::user()->role->role_name ?? '') !== 'pegawai') {
            return redirect()
                ->route('admin.cuti.index')
                ->with('error', 'Hanya pegawai yang dapat mengajukan cuti.');
        }

        $user = Auth::user();
        $pegawai = Pegawai::where('user_id', $user->id)->first();

        if (!$pegawai) {
            return redirect()->back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        $request->validate([
            'jenis_cuti_id' => 'required|exists:jenis_cutis,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'required|string',
        ]);

        $start = Carbon::parse($request->tanggal_mulai);
        $end = Carbon::parse($request->tanggal_selesai);
        $days = $start->diffInDays($end) + 1;

        // Cek bentrok tanggal dengan pengajuan cuti yang masih Menunggu atau Disetujui
        $hasOverlap = Cuti::where('pegawai_id', $pegawai->id)
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->whereDate('tanggal_mulai', '<=', $end->format('Y-m-d'))
            ->whereDate('tanggal_selesai', '>=', $start->format('Y-m-d'))
            ->exists();

        if ($hasOverlap) {
            return redirect()
                ->back()
                ->with('error', 'Rentang tanggal cuti bertabrakan dengan pengajuan cuti Anda yang sudah ada (Menunggu/Disetujui).')
                ->withInput();
        }

        if ($pegawai->sisa_cuti < $days) {
            return redirect()->back()->with('error', 'Sisa cuti tidak mencukupi (Sisa: ' . $pegawai->sisa_cuti . ' hari, Pengajuan: ' . $days . ' hari).')->withInput();
        }

        Cuti::create([
            'pegawai_id' => $pegawai->id,
            'jenis_cuti_id' => $request->jenis_cuti_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'lama_hari' => $days,
            'keterangan' => $request->keterangan,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('cuti.index')->with('success', 'Pengajuan cuti berhasil dikirim.');
    }

    public function approve(Request $request, $id)
    {
        $cuti = Cuti::findOrFail($id);

        if ($cuti->status != 'Menunggu') {
            return redirect()->back()->with('error', 'Cuti sudah diproses sebelumnya.');
        }

        DB::beginTransaction();
        try {
            $pegawai = Pegawai::findOrFail($cuti->pegawai_id);

            if ($pegawai->sisa_cuti >= $cuti->lama_hari) {
                $pegawai->decrement('sisa_cuti', $cuti->lama_hari);
            } else {
                throw new \Exception('Sisa cuti pegawai tidak mencukupi saat proses approval.');
            }

            $cuti->update([
                'status' => 'Disetujui',
                'approved_by' => Auth::id(),
            ]);

            $cursor = Carbon::parse($cuti->tanggal_mulai);
            $end = Carbon::parse($cuti->tanggal_selesai);
            while ($cursor->lte($end)) {
                Presensi::updateOrCreate(
                    [
                        'pegawai_id' => $cuti->pegawai_id,
                        'tanggal' => $cursor->format('Y-m-d'),
                    ],
                    [
                        'status' => 'Cuti',
                        'keterangan' => $cuti->keterangan,
                    ]
                );
                $cursor->addDay();
            }

            DB::commit();
            return redirect()->back()->with('success', 'Cuti disetujui dan kuota dikurangi.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal memproses approval: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        $cuti = Cuti::findOrFail($id);
        if ($cuti->status != 'Menunggu') {
            return redirect()->back()->with('error', 'Cuti sudah diproses sebelumnya.');
        }

        $cuti->update([
            'status' => 'Ditolak',
            'catatan_approval' => $request->input('catatan_approval', 'Ditolak oleh admin'),
            'approved_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Cuti ditolak.');
    }

    public function destroy($id)
    {
        $cuti = Cuti::findOrFail($id);
        $user = Auth::user();

        if (!$user->role || !$user->role->isAdminPanelRole()) {
            $pegawai = Pegawai::where('user_id', $user->id)->first();
            if (!$pegawai || $cuti->pegawai_id !== $pegawai->id) {
                abort(403, 'Anda tidak berhak menghapus data cuti ini.');
            }
            if ($cuti->status != 'Menunggu') {
                return redirect()->back()->with('error', 'Tidak dapat menghapus data yang sudah diproses.');
            }
        }

        $cuti->delete();
        return redirect()->back()->with('success', 'Data cuti dihapus.');
    }
}
