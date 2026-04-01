<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class HariLiburService
{
    public function isLiburNasional($tanggal)
    {
        return DB::table('hari_libur')
            ->where('tanggal', $tanggal)
            ->exists();
    }
}
