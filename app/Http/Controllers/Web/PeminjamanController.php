<?php

namespace App\Http\Controllers\Web;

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

        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gedung = \App\Models\Gedung::where('status', 'aktif')->get();
        return view('peminjaman.create', compact('gedung'));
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
            'surat_permohonan' => 'nullable|string',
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
            'surat_permohonan' => $request->surat_permohonan,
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

            return redirect()->back()->withInput()->withErrors(['error' => $hasil['message']]);
        }

        /*
        ==============================
        JIKA VALID → redirect dengan success message
        ==============================
        */
        $message = $peminjaman->status === 'disetujui' ? 'Pengajuan berhasil dan otomatis disetujui' : 'Pengajuan berhasil, menunggu verifikasi admin';
        return redirect()->route('peminjaman.show', $peminjaman->id)->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $peminjaman = Peminjaman::with(['gedung', 'jadwalGedung'])
            ->findOrFail($id);

        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $gedung = \App\Models\Gedung::where('status', 'aktif')->get();
        return view('peminjaman.edit', compact('peminjaman', 'gedung'));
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
        return redirect()->route('peminjaman.show', $id)->with('success', 'Peminjaman berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus');
    }
}
