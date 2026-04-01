<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Services\CspScheduler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /*
    ==============================
    LIST PEMINJAMAN USER
    ==============================
    */
    public function index()
    {
        $peminjaman = Peminjaman::with(['gedung', 'jadwalGedung'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($peminjaman);
    }

    /*
    ==============================
    SHOW DETAIL PEMINJAMAN
    ==============================
    */
    public function show($id)
    {
        $peminjaman = Peminjaman::with(['gedung', 'jadwalGedung'])
            ->findOrFail($id);

        return response()->json($peminjaman);
    }

    public function store(Request $request, CspScheduler $csp)
    {
        /*
        ==============================
        VALIDASI INPUT
        ==============================
        */
        $request->validate([
            'gedung_id' => 'required|exists:gedung,id',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'jumlah_peserta' => 'required|integer|min:1',
            'jenis_kegiatan' => 'required|string',
        ]);

        /*
        ==============================
        SIMPAN PEMINJAMAN (STATUS PENDING)
        ==============================
        */
        $peminjaman = Peminjaman::create([
            'user_id' => Auth::id(),
            'gedung_id' => $request->gedung_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'jumlah_peserta' => $request->jumlah_peserta,
            'jenis_kegiatan' => $request->jenis_kegiatan,
            'status' => 'pending'
        ]);

        /*
        ==============================
        JALANKAN CSP
        ==============================
        */
        $hasil = $csp->prosesPengajuan($peminjaman);

        /*
        ==============================
        JIKA TIDAK VALID
        ==============================
        */
        if (!$hasil['valid']) {

            // langsung tandai ditolak otomatis (opsional)
            $peminjaman->update([
                'status' => 'ditolak'
            ]);

            return back()->with([
                'error' => $hasil['message'],
                'alternatif' => $hasil['alternatif'] ?? null
            ]);
        }

        /*
        ==============================
        JIKA VALID → jika otomatis disetujui oleh solver, beri pesan berbeda
        ==============================
        */
        if ($peminjaman->status === 'disetujui') {
            return redirect()
                ->route('peminjaman.riwayat')
                ->with('success','Pengajuan berhasil dan otomatis disetujui');
        }

        return redirect()
            ->route('peminjaman.riwayat')
            ->with('success','Pengajuan berhasil, menunggu verifikasi admin');
    }
}
