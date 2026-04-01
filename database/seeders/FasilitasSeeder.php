<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fasilitas;
use Illuminate\Support\Str;

class FasilitasSeeder extends Seeder
{
    public function run(): void
    {
        $fasilitasData = [

            ['nama_fasilitas' => 'Proyektor'],
            ['nama_fasilitas' => 'Sound System'],
            ['nama_fasilitas' => 'AC'],
            ['nama_fasilitas' => 'WiFi'],
            ['nama_fasilitas' => 'Papan Tulis'],
            ['nama_fasilitas' => 'Microphone'],
            ['nama_fasilitas' => 'LCD Display'],
            ['nama_fasilitas' => 'Komputer'],
            ['nama_fasilitas' => 'Kursi Tambahan'],
            ['nama_fasilitas' => 'Meja Presentasi'],

        ];

        foreach ($fasilitasData as $data) {
            Fasilitas::create(array_merge(['id' => Str::uuid()], $data));
        }
    }
}
