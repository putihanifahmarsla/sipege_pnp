<?php

namespace App\Services;

use App\Models\Gedung;
use App\Models\JadwalGedung;
use App\Services\CspLoggerService;
use App\Services\HariLiburService;
use App\Services\CspSolverService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CspScheduler
{
    private $hariLibur;
    private $logger;
    private $solver;

    public function __construct(
        HariLiburService $hariLibur,
        CspLoggerService $logger
        ,CspSolverService $solver
    ) {
        $this->hariLibur = $hariLibur;
        $this->logger = $logger;
        $this->solver = $solver;
    }

    /*
    =====================================================
    ENTRY POINT
    =====================================================
    */
    public function prosesPengajuan($p)
    {
        // basic validation: ensure waktu mulai < waktu selesai
        if (!$this->cekValidasiWaktu($p)) return $this->fail('Waktu tidak valid');

        if (!$this->cekStatusGedung($p)) return $this->fail('Gedung tidak aktif');
        if (!$this->cekHariOperasional($p)) return $this->fail('Hari tidak operasional');
        if ($this->cekHariLibur($p)) return $this->fail('Hari libur nasional');
        if (!$this->cekJamOperasional($p)) return $this->fail('Di luar jam operasional');
        if (!$this->cekKapasitas($p)) return $this->fail('Kapasitas tidak cukup');
        if (!$this->cekFasilitas($p)) return $this->fail('Fasilitas tidak sesuai');

        $bentrok = $this->cekBentrokMultiHari($p);

        if ($bentrok) {
            if ($this->kalahPrioritas($p,$bentrok)) {
                $alt = $this->findAlternatif($p);
                $message = 'Kalah prioritas';
                if ($alt) {
                    $message .= ' - alternatif tersedia';
                }
                return $this->fail($message, $alt);
            }

            $alt = $this->findAlternatif($p);
            if ($alt) {
                return [
                    'valid' => false,
                    'message' => 'Bentrok jadwal - alternatif tersedia',
                    'alternatif' => $alt
                ];
            }

            return $this->fail('Bentrok jadwal');
        }

        // try to solve and persist jadwal
        $solution = $this->solver->solve($p, false);
        if (!$solution) {
            $alt = $this->findAlternatif($p);
            if ($alt) {
                return [
                    'valid' => false,
                    'message' => 'Tidak tersedia pada gedung yang dipilih - alternatif ditemukan',
                    'alternatif' => $alt
                ];
            }

            $this->logger->log($p->id,'solver',false);
            return $this->fail('Tidak ditemukan solusi');
        }

        // persist jadwal_gedung per tanggal within transaction
        try {
            DB::transaction(function() use ($solution, $p) {
                foreach ($solution as $tanggal => $assign) {
                    JadwalGedung::create([
                        'gedung_id' => $assign['gedung_id'],
                        'peminjaman_id' => $p->id,
                        'tanggal' => $tanggal,
                        'jam_mulai' => $assign['jam_mulai'],
                        'jam_selesai' => $assign['jam_selesai']
                    ]);
                }

                $p->status = 'disetujui';
                $p->save();
            });
        } catch (\Exception $e) {
            $this->logger->log($p->id,'persist_error',false,$e->getMessage());
            return $this->fail('Gagal menyimpan jadwal');
        }

        $this->logger->log($p->id,'solver',true);
        return [
            'valid'=>true,
            'message'=>'Jadwal otomatis dibuat',
            'alternatif'=>null
        ];
    }

    /*
    =====================================================
    HARD CONSTRAINT
    =====================================================
    */

    private function cekStatusGedung($p)
    {
        $ok = Gedung::find($p->gedung_id)?->status === 'aktif';
        $this->logger->log($p->id,'status_gedung',$ok);
        return $ok;
    }

    private function cekJamOperasional($p)
    {
        $ok = $p->jam_mulai >= '08:00:00'
           && $p->jam_selesai <= '18:00:00';

        $this->logger->log($p->id,'jam_operasional',$ok);
        return $ok;
    }

    private function cekKapasitas($p)
    {
        $gedung = Gedung::find($p->gedung_id);
        if (!$gedung) {
            $this->logger->log($p->id,'kapasitas',false);
            return false;
        }

        $kapasitas = $gedung->kapasitas;
        $ok = $p->jumlah_peserta <= $kapasitas;

        $this->logger->log($p->id,'kapasitas',$ok);
        return $ok;
    }

    private function cekFasilitas($p)
    {
        if (!$p->fasilitas_dibutuhkan) return true;
        $gedung = Gedung::with('fasilitas')->find($p->gedung_id);
        if (!$gedung) {
            $this->logger->log($p->id,'fasilitas',false);
            return false;
        }

        $fGedung = $gedung->fasilitas->pluck('id')->toArray();

        $ok = empty(array_diff($p->fasilitas_dibutuhkan,$fGedung));
        $this->logger->log($p->id,'fasilitas',$ok);

        return $ok;
    }

    /*
    =====================================================
    HARI OPERASIONAL GEDUNG (DIGABUNG)
    =====================================================
    kelas = sabtu minggu
    selain itu = bebas
    */
    private function cekHariOperasional($p)
    {
        $gedung = Gedung::find($p->gedung_id);
        if (!$gedung) {
            $this->logger->log($p->id,'hari_operasional',false);
            return false;
        }

        foreach ($this->rangeTanggal($p) as $tgl) {

            $hari = Carbon::parse($tgl)->dayOfWeek;

            // DB column is `jenis_ruangan`
            if ($gedung->jenis_ruangan === 'kelas') {
                if (!in_array($hari,[0,6])) {
                    $this->logger->log($p->id,'hari_operasional',false,$tgl);
                    return false;
                }
            }
        }

        $this->logger->log($p->id,'hari_operasional',true);
        return true;
    }

    /*
    =====================================================
    HARI LIBUR NASIONAL
    =====================================================
    */
    private function cekHariLibur($p)
    {
        foreach ($this->rangeTanggal($p) as $tgl) {
            if ($this->hariLibur->isLiburNasional($tgl)) {
                $this->logger->log($p->id,'hari_libur',false,$tgl);
                return true;
            }
        }

        $this->logger->log($p->id,'hari_libur',true);
        return false;
    }

    /*
    =====================================================
    CEK BENTROK
    =====================================================
    */
    private function cekBentrokMultiHari($p)
    {
        foreach ($this->rangeTanggal($p) as $tgl) {

            // overlap condition: existing.start < new.end AND existing.end > new.start
            $bentrok = JadwalGedung::where('gedung_id',$p->gedung_id)
                ->where('tanggal',$tgl)
                ->where('jam_mulai','<',$p->jam_selesai)
                ->where('jam_selesai','>',$p->jam_mulai)
                ->first();

            if ($bentrok) {
                $this->logger->log($p->id,'bentrok',false,$tgl);
                return $bentrok;
            }
        }

        $this->logger->log($p->id,'bentrok',true);
        return null;
    }

    /*
    =====================================================
    PRIORITAS
    =====================================================
    */
    private function kalahPrioritas($baru,$lama)
    {
        return $this->nilaiPrioritas($baru)
             < $this->nilaiPrioritas($lama->peminjaman);
    }

    private function nilaiPrioritas($p)
    {
        $jenis = trim(strtolower($p->jenis_kegiatan ?? ''));
        return match($jenis) {
            'ujian'=>5,
            'kuliah'=>4,
            'seminar akademik'=>3,
            'organisasi mahasiswa'=>2,
            default=>1
        };
    }

    /*
    =====================================================
    HELPER
    =====================================================
    */
    private function rangeTanggal($p)
    {
        $dates=[];
        $cur=Carbon::parse($p->tanggal_mulai);
        $end=Carbon::parse($p->tanggal_selesai);

        while($cur <= $end){
            $dates[]=$cur->format('Y-m-d');
            $cur->addDay();
        }
        return $dates;
    }

    private function findAlternatif($p)
    {
        $alt = $this->solver->solve($p, true);
        if ($alt) {
            $this->logger->log($p->id,'solver_alternatif',true);
            return $alt;
        }

        $this->logger->log($p->id,'solver_alternatif',false);
        return null;
    }

    private function fail($msg, $alternatif = null)
    {
        return [
            'valid'=>false,
            'message'=>$msg,
            'alternatif'=>$alternatif
        ];
    }

    private function cekValidasiWaktu($p)
    {
        if (empty($p->jam_mulai) || empty($p->jam_selesai)) {
            $this->logger->log($p->id,'waktu_validasi',false);
            return false;
        }

        if ($p->jam_mulai >= $p->jam_selesai) {
            $this->logger->log($p->id,'waktu_validasi',false);
            return false;
        }

        $this->logger->log($p->id,'waktu_validasi',true);
        return true;
    }
}
