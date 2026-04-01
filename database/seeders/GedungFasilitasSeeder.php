<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gedung;
use App\Models\Fasilitas;
use Illuminate\Support\Facades\DB;

class GedungFasilitasSeeder extends Seeder
{
    public function run(): void
    {
        // Get gedung
        $gedung1 = Gedung::where('nama_ruangan', 'Ruang Pertemuan Gedung PKM')->first();
        $gedung2 = Gedung::where('nama_ruangan', 'Ruang Pertemuan Gedung C')->first();
        $gedung3 = Gedung::where('nama_ruangan', 'Ruang Pertemuan Gedung AC')->first();
        $gedung4 = Gedung::where('nama_ruangan', 'Ruang Pertemuan Gedung N')->first();
        $gedung5 = Gedung::where('nama_ruangan', 'Ruang Pertemuan Gedung X')->first();
        $gedung6 = Gedung::where('nama_ruangan', 'Ruang Theater 1')->first();
        $gedung7 = Gedung::where('nama_ruangan', 'Ruang Theater 2')->first();

        // Get fasilitas
        $proyektor = Fasilitas::where('nama_fasilitas', 'Proyektor')->first();
        $sound = Fasilitas::where('nama_fasilitas', 'Sound System')->first();
        $ac = Fasilitas::where('nama_fasilitas', 'AC')->first();
        $wifi = Fasilitas::where('nama_fasilitas', 'WiFi')->first();
        $microphone = Fasilitas::where('nama_fasilitas', 'Microphone')->first();
        $komputer = Fasilitas::where('nama_fasilitas', 'Komputer')->first();
        $papan = Fasilitas::where('nama_fasilitas', 'Papan Tulis')->first();

        $data = [
            // Aula PKM
            ['gedung_id' => $gedung1->id, 'fasilitas_id' => $proyektor->id],
            ['gedung_id' => $gedung1->id, 'fasilitas_id' => $sound->id],
            ['gedung_id' => $gedung1->id, 'fasilitas_id' => $ac->id],
            ['gedung_id' => $gedung1->id, 'fasilitas_id' => $wifi->id],
            ['gedung_id' => $gedung1->id, 'fasilitas_id' => $microphone->id],

            // Ruang Seminar Utama
            ['gedung_id' => $gedung2->id, 'fasilitas_id' => $proyektor->id],
            ['gedung_id' => $gedung2->id, 'fasilitas_id' => $sound->id],
            ['gedung_id' => $gedung2->id, 'fasilitas_id' => $ac->id],
            ['gedung_id' => $gedung2->id, 'fasilitas_id' => $wifi->id],

            // Lab Komputer 1
            ['gedung_id' => $gedung3->id, 'fasilitas_id' => $ac->id],
            ['gedung_id' => $gedung3->id, 'fasilitas_id' => $wifi->id],
            ['gedung_id' => $gedung3->id, 'fasilitas_id' => $komputer->id],

            // Lab Komputer 2
            ['gedung_id' => $gedung4->id, 'fasilitas_id' => $ac->id],
            ['gedung_id' => $gedung4->id, 'fasilitas_id' => $wifi->id],
            ['gedung_id' => $gedung4->id, 'fasilitas_id' => $komputer->id],

            // Kelas TI 1.1
            ['gedung_id' => $gedung5->id, 'fasilitas_id' => $ac->id],
            ['gedung_id' => $gedung5->id, 'fasilitas_id' => $papan->id],

            // Kelas TI 1.2
            ['gedung_id' => $gedung6->id, 'fasilitas_id' => $ac->id],
            ['gedung_id' => $gedung6->id, 'fasilitas_id' => $papan->id],

            // Ruang Rapat
            ['gedung_id' => $gedung7->id, 'fasilitas_id' => $ac->id],
            ['gedung_id' => $gedung7->id, 'fasilitas_id' => $sound->id],
            ['gedung_id' => $gedung7->id, 'fasilitas_id' => $microphone->id],
        ];

        DB::table('gedung_fasilitas')->insert($data);
    }
}
