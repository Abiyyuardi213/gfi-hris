<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\HariLibur;
use App\Models\Lembur;
use App\Models\Pegawai;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LemburController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->role && $user->role->isAdminPanelRole();

        $status = $request->input('status', '');
        $tanggalDari = $request->input('tanggal_dari', '');
        $tanggalSampai = $request->input('tanggal_sampai', '');
        $divisiId = $request->input('divisi_id', '');
        $q = trim((string) $request->input('q', ''));

        $divisis = $isAdmin ? Divisi::where('status', true)->orderBy('nama_divisi')->get() : collect();

        $query = Lembur::with(['pegawai.divisi'])->orderBy('tanggal', 'desc')->orderBy('jam_mulai', 'desc');

        if (!$isAdmin) {
            $pegawai = Pegawai::where('user_id', $user->id)->first();
            if (!$pegawai) {
                $lemburs = collect();
                return view('lembur.index', compact(
                    'lemburs',
                    'isAdmin',
                    'status',
                    'tanggalDari',
                    'tanggalSampai',
                    'divisiId',
                    'q',
                    'divisis'
                ));
            }
            $query->where('pegawai_id', $pegawai->id);
        } elseif ($divisiId !== '') {
            $query->whereHas('pegawai', fn ($sub) => $sub->where('divisi_id', $divisiId));
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($tanggalDari !== '') {
            $query->whereDate('tanggal', '>=', $tanggalDari);
        }

        if ($tanggalSampai !== '') {
            $query->whereDate('tanggal', '<=', $tanggalSampai);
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

        $lemburs = $query->get();

        return view('lembur.index', compact(
            'lemburs',
            'isAdmin',
            'status',
            'tanggalDari',
            'tanggalSampai',
            'divisiId',
            'q',
            'divisis'
        ));
    }

    public function create()
    {
        if (strtolower(Auth::user()->role->role_name ?? '') !== 'pegawai') {
            return redirect()
                ->route('admin.lembur.index')
                ->with('error', 'Hanya pegawai yang dapat mengajukan lembur.');
        }

        $pegawai = Pegawai::with('shiftKerja')->where('user_id', Auth::id())->first();

        return view('lembur.create', compact('pegawai'));
    }

    public function store(Request $request)
    {
        if (strtolower(Auth::user()->role->role_name ?? '') !== 'pegawai') {
            return redirect()
                ->route('admin.lembur.index')
                ->with('error', 'Hanya pegawai yang dapat mengajukan lembur.');
        }

        $user = Auth::user();
        $pegawai = Pegawai::with('shiftKerja')->where('user_id', $user->id)->first();

        if (!$pegawai) {
            return redirect()->back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'keterangan' => 'required|string',
        ]);

        $tanggal = Carbon::parse($request->tanggal)->format('Y-m-d');
        $newStart = Carbon::parse("{$tanggal} {$request->jam_mulai}:00");
        $newEnd = Carbon::parse("{$tanggal} {$request->jam_selesai}:00");

        // Cek bentrok dengan pengajuan lembur yang sudah ada pada tanggal yang sama
        $existingLemburs = Lembur::where('pegawai_id', $pegawai->id)
            ->whereDate('tanggal', $tanggal)
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->get();

        foreach ($existingLemburs as $item) {
            $exStart = Carbon::parse("{$tanggal} " . $item->jam_mulai->format('H:i:s'));
            $exEnd = Carbon::parse("{$tanggal} " . $item->jam_selesai->format('H:i:s'));

            if ($newStart->lt($exEnd) && $newEnd->gt($exStart)) {
                return redirect()
                    ->back()
                    ->with('error', 'Jam lembur bertabrakan dengan pengajuan lembur Anda yang sudah ada pada tanggal tersebut.')
                    ->withInput();
            }
        }

        // Cek bentrok dengan jam kerja shift pada hari kerja (Senin-Jumat & bukan hari libur)
        $dateObj = Carbon::parse($tanggal);
        $isHoliday = HariLibur::whereDate('tanggal', $tanggal)->exists();
        if (!$dateObj->isWeekend() && !$isHoliday && $pegawai->shiftKerja && $pegawai->shiftKerja->jam_masuk && $pegawai->shiftKerja->jam_keluar) {
            $shiftStart = Carbon::parse("{$tanggal} " . Carbon::parse($pegawai->shiftKerja->jam_masuk)->format('H:i:s'));
            $shiftEnd = Carbon::parse("{$tanggal} " . Carbon::parse($pegawai->shiftKerja->jam_keluar)->format('H:i:s'));

            if ($newStart->lt($shiftEnd) && $newEnd->gt($shiftStart)) {
                return redirect()
                    ->back()
                    ->with('error', 'Jam lembur tidak boleh bertabrakan dengan jam kerja shift Anda (' . $shiftStart->format('H:i') . ' - ' . $shiftEnd->format('H:i') . ').')
                    ->withInput();
            }
        }

        Lembur::create([
            'pegawai_id' => $pegawai->id,
            'tanggal' => $tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'keterangan' => $request->keterangan,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('lembur.index')->with('success', 'Pengajuan lembur berhasil dikirim.');
    }

    public function approve(Request $request, $id)
    {
        $lembur = Lembur::with('pegawai.user')->findOrFail($id);
        if ($lembur->status !== 'Menunggu') {
            return redirect()->back()->with('error', 'Pengajuan lembur sudah diproses sebelumnya.');
        }

        $lembur->update(['status' => 'Disetujui']);

        if ($lembur->pegawai && $lembur->pegawai->user) {
            $lembur->pegawai->user->notify(new \App\Notifications\LemburStatusNotification('Disetujui'));
        }

        return redirect()->back()->with('success', 'Lembur disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $lembur = Lembur::with('pegawai.user')->findOrFail($id);
        if ($lembur->status !== 'Menunggu') {
            return redirect()->back()->with('error', 'Pengajuan lembur sudah diproses sebelumnya.');
        }

        $lembur->update([
            'status' => 'Ditolak',
            'catatan_approval' => $request->input('catatan_approval', 'Ditolak oleh admin'),
        ]);

        if ($lembur->pegawai && $lembur->pegawai->user) {
            $lembur->pegawai->user->notify(new \App\Notifications\LemburStatusNotification('Ditolak'));
        }

        return redirect()->back()->with('success', 'Lembur ditolak.');
    }

    public function destroy($id)
    {
        $lembur = Lembur::findOrFail($id);
        $user = Auth::user();

        if (!$user->role || !$user->role->isAdminPanelRole()) {
            $pegawai = Pegawai::where('user_id', $user->id)->first();
            if (!$pegawai || $lembur->pegawai_id !== $pegawai->id) {
                abort(403, 'Anda tidak berhak menghapus data lembur ini.');
            }
            if ($lembur->status !== 'Menunggu') {
                return redirect()->back()->with('error', 'Tidak dapat menghapus data yang sudah diproses.');
            }
        }

        $lembur->delete();
        return redirect()->back()->with('success', 'Data lembur dihapus.');
    }
}
