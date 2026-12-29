<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\JenisCuti;
use App\Models\PengajuanIzin;
use App\Models\Pegawai;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengajuanIzinController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->role && $user->role->isAdminPanelRole();

        $jenisIzin = $request->input('jenis_izin', '');
        $statusApproval = $request->input('status_approval', '');
        $tanggalDari = $request->input('tanggal_dari', '');
        $tanggalSampai = $request->input('tanggal_sampai', '');
        $bukti = $request->input('bukti', '');
        $divisiId = $request->input('divisi_id', '');
        $q = trim((string) $request->input('q', ''));

        $divisis = $isAdmin ? Divisi::where('status', true)->orderBy('nama_divisi')->get() : collect();

        $query = PengajuanIzin::with(['pegawai.divisi', 'approver', 'jenisCuti', 'delegasiPegawai'])->orderBy('created_at', 'desc');

        if (!$isAdmin) {
            $pegawai = Pegawai::where('user_id', $user->id)->first();
            if (!$pegawai) {
                $izins = collect();
                return view('pengajuan-izin.index', compact(
                    'izins',
                    'isAdmin',
                    'jenisIzin',
                    'statusApproval',
                    'tanggalDari',
                    'tanggalSampai',
                    'bukti',
                    'divisiId',
                    'q',
                    'divisis'
                ));
            }
            $query->where('pegawai_id', $pegawai->id);
        } elseif ($divisiId !== '') {
            $query->whereHas('pegawai', fn ($sub) => $sub->where('divisi_id', $divisiId));
        }

        if ($jenisIzin !== '') {
            $query->where('jenis_izin', $jenisIzin);
        }

        if ($statusApproval !== '') {
            $query->where('status_approval', $statusApproval);
        }

        if ($tanggalDari !== '') {
            $query->whereDate('tanggal_selesai', '>=', $tanggalDari);
        }

        if ($tanggalSampai !== '') {
            $query->whereDate('tanggal_mulai', '<=', $tanggalSampai);
        }

        if ($bukti === 'ada') {
            $query->whereNotNull('bukti_foto')->where('bukti_foto', '!=', '');
        } elseif ($bukti === 'tidak_ada') {
            $query->where(function ($sub) {
                $sub->whereNull('bukti_foto')->orWhere('bukti_foto', '');
            });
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

        $izins = $query->get();

        return view('pengajuan-izin.index', compact(
            'izins',
            'isAdmin',
            'jenisIzin',
            'statusApproval',
            'tanggalDari',
            'tanggalSampai',
            'bukti',
            'divisiId',
            'q',
            'divisis'
        ));
    }

    public function create()
    {
        if (strtolower(Auth::user()->role->role_name ?? '') !== 'pegawai') {
            return redirect()
                ->route('admin.pengajuan-izin.index')
                ->with('error', 'Hanya pegawai yang dapat membuat pengajuan izin/sakit.');
        }

        $pegawai = Pegawai::where('user_id', Auth::id())->first();
        if (!$pegawai) {
            return redirect()
                ->route('pengajuan-izin.index')
                ->with('error', 'Data pegawai tidak ditemukan.');
        }

        $jenisCutis = JenisCuti::orderBy('nama_jenis')->get();
        $rekanPegawais = Pegawai::where('id', '!=', $pegawai->id)
            ->orderBy('nama_lengkap')
            ->get();
        $bookedRanges = PengajuanIzin::where('pegawai_id', $pegawai->id)
            ->whereIn('status_approval', ['Pending', 'Disetujui'])
            ->get(['jenis_izin', 'tanggal_mulai', 'tanggal_selesai', 'status_approval'])
            ->map(fn ($item) => [
                'start' => $item->tanggal_mulai->format('Y-m-d'),
                'end' => $item->tanggal_selesai->format('Y-m-d'),
                'jenis' => $item->jenis_izin,
                'status' => $item->status_approval,
            ])
            ->values();

        return view('pengajuan-izin.create', compact('pegawai', 'jenisCutis', 'rekanPegawais', 'bookedRanges'));
    }

    public function store(Request $request)
    {
        if (strtolower(Auth::user()->role->role_name ?? '') !== 'pegawai') {
            return redirect()
                ->route('admin.pengajuan-izin.index')
                ->with('error', 'Hanya pegawai yang dapat membuat pengajuan izin/sakit.');
        }

        $user = Auth::user();
        $pegawai = Pegawai::where('user_id', $user->id)->first();

        if (!$pegawai) {
            return redirect()->back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        $request->validate([
            'jenis_izin' => 'required|in:Sakit,Izin,Cuti',
            'jenis_cuti_id' => 'required_if:jenis_izin,Cuti|nullable|exists:jenis_cutis,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'required|string',
            'kontak_darurat' => 'nullable|string|max:50',
            'delegasi_pegawai_id' => 'nullable|exists:pegawais,id|not_in:' . $pegawai->id,
            'bukti_foto' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $start = Carbon::parse($request->tanggal_mulai);
        $end = Carbon::parse($request->tanggal_selesai);
        $jumlahHari = $start->diffInDays($end) + 1;

        // Cek bentrok tanggal dengan pengajuan lain yang masih Pending atau sudah Disetujui
        $hasOverlap = PengajuanIzin::where('pegawai_id', $pegawai->id)
            ->whereIn('status_approval', ['Pending', 'Disetujui'])
            ->whereDate('tanggal_mulai', '<=', $end->format('Y-m-d'))
            ->whereDate('tanggal_selesai', '>=', $start->format('Y-m-d'))
            ->exists();

        if ($hasOverlap) {
            return redirect()
                ->back()
                ->with('error', 'Rentang tanggal tersebut bertabrakan dengan pengajuan Anda yang sudah ada (Pending/Disetujui).')
                ->withInput();
        }

        // Validasi sisa kuota cuti jika memilih Cuti
        if ($request->jenis_izin === 'Cuti' && (int) $pegawai->sisa_cuti < $jumlahHari) {
            return redirect()
                ->back()
                ->with('error', "Sisa cuti tidak mencukupi (Sisa: {$pegawai->sisa_cuti} hari, Pengajuan: {$jumlahHari} hari).")
                ->withInput();
        }

        $buktiPath = null;
        if ($request->hasFile('bukti_foto')) {
            $buktiPath = $request->file('bukti_foto')->store('izin-sakit', 'public');
        }

        PengajuanIzin::create([
            'pegawai_id' => $pegawai->id,
            'jenis_izin' => $request->jenis_izin,
            'jenis_cuti_id' => $request->jenis_izin === 'Cuti' ? $request->jenis_cuti_id : null,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jumlah_hari' => $jumlahHari,
            'keterangan' => $request->keterangan,
            'kontak_darurat' => $request->kontak_darurat,
            'delegasi_pegawai_id' => $request->delegasi_pegawai_id ?: null,
            'bukti_foto' => $buktiPath,
            'status_approval' => 'Pending',
        ]);

        return redirect()->route('pengajuan-izin.index')->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function approve($id)
    {
        $izin = PengajuanIzin::with('pegawai')->findOrFail($id);

        if ($izin->status_approval !== 'Pending') {
            return redirect()->back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        DB::beginTransaction();
        try {
            $start = Carbon::parse($izin->tanggal_mulai);
            $end = Carbon::parse($izin->tanggal_selesai);
            $jumlahHari = (int) ($izin->jumlah_hari ?: ($start->diffInDays($end) + 1));

            if ($izin->jenis_izin === 'Cuti' && $izin->pegawai) {
                if ((int) $izin->pegawai->sisa_cuti < $jumlahHari) {
                    throw new \Exception("Sisa cuti pegawai tidak mencukupi (Sisa: {$izin->pegawai->sisa_cuti} hari, Pengajuan: {$jumlahHari} hari).");
                }
                $izin->pegawai->decrement('sisa_cuti', $jumlahHari);
            }

            $izin->update([
                'status_approval' => 'Disetujui',
                'approved_by' => Auth::id(),
                'catatan_approval' => 'Disetujui oleh admin',
            ]);

            $cursor = $start->copy();
            while ($cursor->lte($end)) {
                \App\Models\Presensi::updateOrCreate(
                    [
                        'pegawai_id' => $izin->pegawai_id,
                        'tanggal' => $cursor->format('Y-m-d'),
                    ],
                    [
                        'status' => $izin->jenis_izin,
                        'keterangan' => $izin->keterangan,
                    ]
                );
                $cursor->addDay();
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyetujui pengajuan: ' . $e->getMessage());
        }

        // Send Notification
        if ($izin->pegawai && $izin->pegawai->user) {
            $izin->pegawai->user->notify(new \App\Notifications\IzinStatusNotification('Disetujui'));
        }

        return redirect()->back()->with('success', 'Pengajuan disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $izin = PengajuanIzin::findOrFail($id);
        $izin->update([
            'status_approval' => 'Ditolak',
            'approved_by' => Auth::id(),
            'catatan_approval' => $request->input('catatan', 'Ditolak oleh admin'),
        ]);

        return redirect()->back()->with('success', 'Pengajuan ditolak.');
    }
}
