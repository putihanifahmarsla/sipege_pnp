<?php

namespace App\Services;

use App\Models\Gedung;
use App\Models\JadwalGedung;
use App\Models\Peminjaman;
use Carbon\Carbon;

class CspSolverService
{
    /**
     * Backtracking solver with MRV (Minimum Remaining Values) and
     * LCV-like heuristics (prefer gedung kapasitas closest to requirement).
     */
    public function solve(Peminjaman $p, $allowAlternatif = false)
    {
        $dates = $this->rangeTanggal($p);

        // Build candidate gedungs
        $candidates = Gedung::where('status', 'aktif')->get();
        if (!$allowAlternatif) {
            $candidates = $candidates->where('id', $p->gedung_id)->values();
        } else {
            $candidates = $candidates->sortBy('kapasitas')->values();
        }

        // Build initial domains
        $domains = [];
        foreach ($dates as $tgl) {
            $domains[$tgl] = [];
            
            foreach ($candidates as $g) {
                if ($g->kapasitas < $p->jumlah_peserta) continue;

                if ($p->fasilitas_dibutuhkan) {
                    $fGedung = $g->fasilitas->pluck('id')->toArray();
                    if (!empty(array_diff($p->fasilitas_dibutuhkan, $fGedung))) continue;
                }

                // Check overlap using query for efficiency
                $hasOverlap = JadwalGedung::where('gedung_id', $g->id)
                    ->where('tanggal', $tgl)
                    ->where('jam_mulai', '<', $p->jam_selesai)
                    ->where('jam_selesai', '>', $p->jam_mulai)
                    ->exists();

                if ($hasOverlap) continue;

                $domains[$tgl][] = [
                    'gedung_id' => $g->id,
                    'kapasitas' => $g->kapasitas,
                    'jam_mulai' => $p->jam_mulai,
                    'jam_selesai' => $p->jam_selesai,
                ];
            }

            if (empty($domains[$tgl])) {
                return null; // Constraint propagation: empty domain fails early
            }
        }

        // Perform backtracking search with MRV
        $assignment = $this->backtrack($domains, array_keys($domains), $p);
        if ($assignment === null) return null;

        // Clean up result: remove kapasitas field
        $result = [];
        foreach ($assignment as $tgl => $val) {
            $result[$tgl] = [
                'gedung_id' => $val['gedung_id'],
                'jam_mulai' => $val['jam_mulai'],
                'jam_selesai' => $val['jam_selesai'],
            ];
        }

        return $result;
    }

    /**
     * Recursive backtracking with MRV heuristic.
     */
    private function backtrack(array &$domains, array $dates, Peminjaman $p, array $assigned = []): ?array
    {
        // All variables assigned
        if (count($assigned) === count($dates)) {
            return $assigned;
        }

        // MRV: select unassigned variable with minimum remaining values
        $unassigned = array_diff($dates, array_keys($assigned));
        $minDate = null;
        $minCount = PHP_INT_MAX;

        foreach ($unassigned as $date) {
            $count = count($domains[$date]);
            if ($count < $minCount) {
                $minCount = $count;
                $minDate = $date;
            }
        }

        // Order values using LCV: prefer capacity closest to required jumlah_peserta
        $values = $domains[$minDate];
        usort($values, function($a, $b) use ($p) {
            $diffA = abs($a['kapasitas'] - $p->jumlah_peserta);
            $diffB = abs($b['kapasitas'] - $p->jumlah_peserta);
            return $diffA <=> $diffB;
        });

        foreach ($values as $val) {
            $assigned[$minDate] = $val;

            // Forward checking: verify remaining domains are consistent
            if ($this->isConsistent($domains, $minDate, $assigned)) {
                $result = $this->backtrack($domains, $dates, $p, $assigned);
                if ($result !== null) {
                    return $result;
                }
            }

            unset($assigned[$minDate]);
        }

        return null;
    }

    /**
     * Simple consistency check: all unassigned dates have non-empty domains.
     */
    private function isConsistent(array $domains, string $assignedDate, array $assigned): bool
    {
        foreach ($domains as $date => $values) {
            if (in_array($date, array_keys($assigned))) continue;
            if (empty($values)) return false;
        }
        return true;
    }

    private function rangeTanggal($p)
    {
        $dates = [];
        $cur = Carbon::parse($p->tanggal_mulai);
        $end = Carbon::parse($p->tanggal_selesai);

        while ($cur <= $end) {
            $dates[] = $cur->format('Y-m-d');
            $cur->addDay();
        }
        return $dates;
    }
}
