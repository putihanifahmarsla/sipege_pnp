<?php

namespace App\Services;

use App\Models\LogValidasi;

class CspLoggerService
{
    public function log($peminjamanId, $constraint, $hasil, $keterangan=null)
    {
        LogValidasi::create([
            'peminjaman_id' => $peminjamanId,
            'constraint_dicek' => $constraint,
            'hasil' => $hasil,
            'keterangan' => $keterangan
        ]);
    }
}
