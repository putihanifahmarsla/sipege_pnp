<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Gedung;
use App\Models\Peminjaman;
use App\Models\JadwalGedung;
use App\Services\CspScheduler;
use App\Services\CspLoggerService;
use App\Services\HariLiburService;
use App\Services\CspSolverService;
use Carbon\Carbon;

class CspSolverTest extends TestCase
{
    use RefreshDatabase;

    public function test_auto_approve_and_create_jadwal()
    {
        // Create user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'dosen'
        ]);

        // Create gedung
        $gedung = Gedung::create([
            'nama_ruangan' => 'Ruang A',
            'lokasi_gedung' => 'Gedung 1',
            'jenis_ruangan' => 'serbaguna',
            'kapasitas' => 100,
            'status' => 'aktif'
        ]);

        // Create peminjaman
        $p = Peminjaman::create([
            'user_id' => $user->id,
            'gedung_id' => $gedung->id,
            'tanggal_mulai' => Carbon::today()->toDateString(),
            'tanggal_selesai' => Carbon::today()->toDateString(),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
            'jumlah_peserta' => 10,
            'jenis_kegiatan' => 'seminar akademik',
            'status' => 'pending'
        ]);

        // Run scheduler
        $scheduler = new CspScheduler(new HariLiburService(), new CspLoggerService(), new CspSolverService());
        $res = $scheduler->prosesPengajuan($p);

        // Assert
        $this->assertTrue($res['valid']);
        $this->assertEquals('disetujui', $p->fresh()->status);
        $this->assertDatabaseCount('jadwal_gedung', 1);
    }

    public function test_bentrok_prevents_auto_approve()
    {
        // Create users
        $user1 = User::create([
            'name' => 'User 1',
            'email' => 'user1@example.com',
            'password' => bcrypt('password'),
        ]);

        $user2 = User::create([
            'name' => 'User 2',
            'email' => 'user2@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create gedung
        $gedung = Gedung::create([
            'nama_ruangan' => 'Ruang B',
            'lokasi_gedung' => 'Gedung 2',
            'jenis_ruangan' => 'serbaguna',
            'kapasitas' => 50,
            'status' => 'aktif'
        ]);

        // Existing booking
        $existingP = Peminjaman::create([
            'user_id' => $user1->id,
            'gedung_id' => $gedung->id,
            'tanggal_mulai' => Carbon::today()->toDateString(),
            'tanggal_selesai' => Carbon::today()->toDateString(),
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'jumlah_peserta' => 10,
            'jenis_kegiatan' => 'ujian',
            'status' => 'disetujui'
        ]);

        JadwalGedung::create([
            'gedung_id' => $gedung->id,
            'peminjaman_id' => $existingP->id,
            'tanggal' => Carbon::today()->toDateString(),
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00'
        ]);

        // New overlapping booking
        $p = Peminjaman::create([
            'user_id' => $user2->id,
            'gedung_id' => $gedung->id,
            'tanggal_mulai' => Carbon::today()->toDateString(),
            'tanggal_selesai' => Carbon::today()->toDateString(),
            'jam_mulai' => '11:00:00',
            'jam_selesai' => '13:00:00',
            'jumlah_peserta' => 5,
            'jenis_kegiatan' => 'seminar akademik',
            'status' => 'pending'
        ]);

        // Run scheduler
        $scheduler = new CspScheduler(new HariLiburService(), new CspLoggerService(), new CspSolverService());
        $res = $scheduler->prosesPengajuan($p);

        // Assert
        $this->assertFalse($res['valid']);
        $this->assertEquals('ditolak', $p->fresh()->status);
    }
}
