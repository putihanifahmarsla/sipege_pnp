<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Gedung;
use App\Models\Fasilitas;
use Carbon\Carbon;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();

        // Get users
        $dosen = User::where('email', 'budi.dosen@gmail.com')->first();
        $ukm = User::where('email', 'forsipol@kampus.ac.id')->first();
        $dosen2 = User::where('email', 'siti.dosen@gmail.com')->first();
        $hmti = User::where('email', 'hmti@kampus.ac.id')->first();

        // Get gedung
        $gedung1 = Gedung::where('nama_ruangan', 'Ruang Pertemuan Gedung PKM')->first();
        $gedung2 = Gedung::where('nama_ruangan', 'Ruang Pertemuan Gedung C')->first();
        $gedung5 = Gedung::where('nama_ruangan', 'Ruang Pertemuan Gedung X')->first();

        // Get fasilitas
        $proyektor = Fasilitas::where('nama_fasilitas', 'Proyektor')->first();
        $ac = Fasilitas::where('nama_fasilitas', 'AC')->first();
        $sound = Fasilitas::where('nama_fasilitas', 'Sound System')->first();
        $wifi = Fasilitas::where('nama_fasilitas', 'WiFi')->first();
        $papan = Fasilitas::where('nama_fasilitas', 'Papan Tulis')->first();

        Peminjaman::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'user_id' => $dosen->id,
            'gedung_id' => $gedung1->id,
            'tanggal_mulai' => $today->copy()->addDays(2)->toDateString(),
            'tanggal_selesai' => $today->copy()->addDays(2)->toDateString(),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '12:00:00',
            'jumlah_peserta' => 120,
            'jenis_kegiatan' => 'ujian',
            'fasilitas_dibutuhkan' => json_encode([$proyektor->id, $ac->id]),
            'status' => 'disetujui',
            'created_at' => Carbon::now()->subDays(5),
            'updated_at' => Carbon::now()
        ]);

        Peminjaman::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'user_id' => $ukm->id,
            'gedung_id' => $gedung1->id,
            'tanggal_mulai' => $today->copy()->addDays(2)->toDateString(),
            'tanggal_selesai' => $today->copy()->addDays(2)->toDateString(),
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '13:00:00',
            'jumlah_peserta' => 100,
            'jenis_kegiatan' => 'organisasi mahasiswa',
            'fasilitas_dibutuhkan' => json_encode([$sound->id, $wifi->id]),
            'status' => 'pending',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        Peminjaman::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'user_id' => $dosen->id,
            'gedung_id' => $gedung2->id,
            'tanggal_mulai' => $today->copy()->addDays(3)->toDateString(),
            'tanggal_selesai' => $today->copy()->addDays(3)->toDateString(),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '11:00:00',
            'jumlah_peserta' => 80,
            'jenis_kegiatan' => 'seminar akademik',
            'fasilitas_dibutuhkan' => json_encode([$proyektor->id, $sound->id]),
            'status' => 'disetujui',
            'created_at' => Carbon::now()->subDays(3),
            'updated_at' => Carbon::now()
        ]);

        Peminjaman::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'user_id' => $hmti->id,
            'gedung_id' => $gedung1->id,
            'tanggal_mulai' => $today->copy()->addDays(10)->toDateString(),
            'tanggal_selesai' => $today->copy()->addDays(12)->toDateString(),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '16:00:00',
            'jumlah_peserta' => 150,
            'jenis_kegiatan' => 'pelatihan organisasi',
            'fasilitas_dibutuhkan' => json_encode([$ac->id, $wifi->id]),
            'status' => 'disetujui',
            'created_at' => Carbon::now()->subDays(10),
            'updated_at' => Carbon::now()
        ]);

        Peminjaman::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'user_id' => $dosen2->id,
            'gedung_id' => $gedung5->id,
            'tanggal_mulai' => $today->copy()->next(Carbon::SATURDAY)->toDateString(),
            'tanggal_selesai' => $today->copy()->next(Carbon::SATURDAY)->toDateString(),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'jumlah_peserta' => 30,
            'jenis_kegiatan' => 'kuliah',
            'fasilitas_dibutuhkan' => json_encode([$ac->id, $papan->id]),
            'status' => 'disetujui',
            'created_at' => Carbon::now()->subDays(7),
            'updated_at' => Carbon::now()
        ]);
    }
}
