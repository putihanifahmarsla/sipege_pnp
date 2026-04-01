<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peminjaman;
use App\Models\JadwalGedung;
use Carbon\Carbon;

class JadwalGedungSeeder extends Seeder
{
    public function run(): void
    {
        $peminjamanList = Peminjaman::where('status', 'disetujui')->get();

        foreach ($peminjamanList as $p) {

            $start = Carbon::parse($p->tanggal_mulai);
            $end = Carbon::parse($p->tanggal_selesai);

            while ($start->lte($end)) {

                JadwalGedung::create([
                    'id' => \Illuminate\Support\Str::uuid(),
                    'gedung_id' => $p->gedung_id,
                    'peminjaman_id' => $p->id,
                    'tanggal' => $start->toDateString(),
                    'jam_mulai' => $p->jam_mulai,
                    'jam_selesai' => $p->jam_selesai,
                ]);

                $start->addDay();
            }
        }
    }
}
