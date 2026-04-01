<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\JadwalGedung;
use Carbon\Carbon;
// use Illuminate\Http\Request;

class PeminjamanApprovalController extends Controller
{
    /*
    =====================================
    APPROVE PEMINJAMAN
    =====================================
    */
    public function approve($id)
    {
        $p = Peminjaman::findOrFail($id);

        if ($p->status !== 'pending') {
            return back()->with('error','Status sudah diproses');
        }

        /*
        ==============================
        UPDATE STATUS
        ==============================
        */
        $p->update([
            'status' => 'disetujui'
        ]);

        /*
        ==============================
        GENERATE JADWAL MULTI HARI
        ==============================
        */
        $start = Carbon::parse($p->tanggal_mulai);
        $end   = Carbon::parse($p->tanggal_selesai);

        while ($start <= $end) {

            JadwalGedung::create([
                'gedung_id' => $p->gedung_id,
                'peminjaman_id' => $p->id,
                'tanggal' => $start->format('Y-m-d'),
                'jam_mulai' => $p->jam_mulai,
                'jam_selesai' => $p->jam_selesai
            ]);

            $start->addDay();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Peminjaman disetujui & jadwal dibuat',
            'peminjaman' => $p
        ]);
    }

    /*
    =====================================
    REJECT PEMINJAMAN
    =====================================
    */
    public function reject($id)
    {
        $p = Peminjaman::findOrFail($id);

        if ($p->status !== 'pending') {
            return back()->with('error','Status sudah diproses');
        }

        $p->update([
            'status' => 'ditolak'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Peminjaman ditolak',
            'peminjaman' => $p
        ]);
    }
}
