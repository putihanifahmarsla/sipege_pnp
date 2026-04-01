<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gedung;
use Illuminate\Support\Str;

class GedungSeeder extends Seeder
{
    public function run(): void
    {
        $gedungData = [

            [
                'nama_ruangan' => 'Ruang Pertemuan Gedung PKM',
                'lokasi_gedung' => 'Gedung PKM',
                'jenis_ruangan' => 'gedung_pertemuan',
                'kapasitas' => 300,
                'keterangan' => 'Aula kegiatan mahasiswa',
                'status' => 'aktif'
            ],

            [
                'nama_ruangan' => 'Ruang Pertemuan Gedung C',
                'lokasi_gedung' => 'Gedung C',
                'jenis_ruangan' => 'gedung_pertemuan',
                'kapasitas' => 150,
                'keterangan' => 'Ruang pertemuan gedung C (diutamakan untuk kegiatan akademik/jurusan)',
                'status' => 'aktif'
            ],

            [
                'nama_ruangan' => 'Ruang Pertemuan Gedung AC',
                'lokasi_gedung' => 'Gedung AC',
                'jenis_ruangan' => 'gedung_pertemuan',
                'kapasitas' => 40,
                'keterangan' => 'Ruang pertemuan gedung AC',
                'status' => 'aktif'
            ],

            [
                'nama_ruangan' => 'Ruang Pertemuan Gedung N',
                'lokasi_gedung' => 'Gedung N',
                'jenis_ruangan' => 'gedung_pertemuan',
                'kapasitas' => 35,
                'keterangan' => 'Ruang pertemuan gedung N',
                'status' => 'aktif'
            ],

            [
                'nama_ruangan' => 'Ruang Pertemuan Gedung X',
                'lokasi_gedung' => 'Gedung X',
                'jenis_ruangan' => 'gedung_pertemuan',
                'kapasitas' => 40,
                'keterangan' => 'Ruang pertemuan gedung X',
                'status' => 'aktif'
            ],

            [
                'nama_ruangan' => 'Ruang Theater 1',
                'lokasi_gedung' => 'Gedung SBSN',
                'jenis_ruangan' => 'kelas',
                'kapasitas' => 35,
                'keterangan' => 'Ruang Kelas Theater 1',
                'status' => 'aktif'
            ],

            [
                'nama_ruangan' => 'Ruang Theater 2',
                'lokasi_gedung' => 'Gedung SBSN',
                'jenis_ruangan' => 'kelas',
                'kapasitas' => 25,
                'keterangan' => 'Ruang Kelas Theater 2',
                'status' => 'aktif'
            ],

            [
                'nama_ruangan' => 'Ruang Kelas Gedung SBSN',
                'lokasi_gedung' => 'Gedung SBSN',
                'jenis_ruangan' => 'kelas',
                'kapasitas' => 200,
                'keterangan' => 'Ruang kelas gedung SBSN',
                'status' => 'aktif'
            ],

            [
                'nama_ruangan' => 'Ruang Kelas Gedung E',
                'lokasi_gedung' => 'Gedung E',
                'jenis_ruangan' => 'kelas',
                'kapasitas' => 200,
                'keterangan' => 'Ruang kelas lantai 1 gedung E',
                'status' => 'aktif'
            ],

            [
                'nama_ruangan' => 'Ruang Kelas Gedung F',
                'lokasi_gedung' => 'Gedung F',
                'jenis_ruangan' => 'kelas',
                'kapasitas' => 200,
                'keterangan' => 'Ruang kelas lantai 1 gedung F',
                'status' => 'aktif'
            ],

        ];

        foreach ($gedungData as $data) {
            Gedung::create(array_merge(['id' => Str::uuid()], $data));
        }
    }
}
