<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HariLibur;
use Carbon\Carbon;

class HariLiburSeeder extends Seeder
{
    public function run(): void
    {
        $nextMonth = Carbon::today()->addMonth();

        $data = [

            [
                'tanggal' => $nextMonth->copy()->setDay(1)->toDateString(),
                'keterangan' => 'Hari Kerja Pertama Bulan',
                'is_diblokir' => false
            ],

            [
                'tanggal' => $nextMonth->copy()->setDay(25)->toDateString(),
                'keterangan' => 'Hari Natal',
                'is_diblokir' => true
            ],

            [
                'tanggal' => Carbon::today()->copy()->addDays(60)->toDateString(),
                'keterangan' => 'Hari Kemerdekaan (Simulasi)',
                'is_diblokir' => true
            ],

            [
                'tanggal' => Carbon::today()->copy()->addDays(90)->toDateString(),
                'keterangan' => 'Tahun Baru Suatu Hari (Simulasi)',
                'is_diblokir' => true
            ],

        ];

        foreach ($data as $item) {
            HariLibur::create(array_merge(['id' => \Illuminate\Support\Str::uuid()], $item));
        }
    }
}
