<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Services\CspScheduler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peminjaman = Peminjaman::with(['gedung', 'jadwalGedung'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($peminjaman);
    }

    /**
     * Store a newly created resource in storage.
     */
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
            'user_id' => Auth::id() ?? '095e5503-d203-4f2c-b149-7895205339fe', // default user untuk testing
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

            return response()->json([
                'valid' => false,
                'message' => $hasil['message'],
                'alternatif' => $hasil['alternatif'] ?? null
            ], 422);
        }

        /*
        ==============================
        JIKA VALID → jika otomatis disetujui oleh solver, beri pesan berbeda
        ==============================
        */
        return response()->json([
            'valid' => true,
            'message' => $peminjaman->status === 'disetujui' ? 'Pengajuan berhasil dan otomatis disetujui' : 'Pengajuan berhasil, menunggu verifikasi admin',
            'peminjaman' => $peminjaman->load(['gedung', 'jadwalGedung'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $peminjaman = Peminjaman::with(['gedung', 'jadwalGedung'])
            ->findOrFail($id);

        return response()->json($peminjaman);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $request->validate([
            'gedung_id' => 'sometimes|required|exists:gedung,id',
            'tanggal_mulai' => 'sometimes|required|date',
            'tanggal_selesai' => 'sometimes|required|date|after_or_equal:tanggal_mulai',
            'jam_mulai' => 'sometimes|required',
            'jam_selesai' => 'sometimes|required|after:jam_mulai',
            'jumlah_peserta' => 'sometimes|required|integer|min:1',
            'jenis_kegiatan' => 'sometimes|required|string',
            'surat_permohonan' => 'nullable|string',
        ]);

        $peminjaman->update($request->all());
        return response()->json($peminjaman);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return response()->json(['message' => 'Peminjaman deleted']);
    }
}
