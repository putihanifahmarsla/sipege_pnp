<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ======================
        // ADMIN
        // ======================
        User::create([
            'id' => Str::uuid(),
            'name' => 'Administrator SIPEGE',
            'email' => 'admin@sipege.ac.id',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        // ======================
        // DOSEN
        // ======================
        User::create([
            'id' => Str::uuid(),
            'name' => 'Dr. Budi Santoso',
            'email' => 'budi.dosen@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'dosen',
            'nip' => '198501012010011001',
            'jurusan' => 'Teknologi Informasi',
            'program_studi' => 'D4 Teknik Informatika'
        ]);

        User::create([
            'id' => Str::uuid(),
            'name' => 'Dr. Siti Rahma',
            'email' => 'siti.dosen@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'dosen',
            'nip' => '198703152012032002',
            'jurusan' => 'Teknologi Informasi',
            'program_studi' => 'D4 Sistem Informasi'
        ]);

        // ======================
        // MAHASISWA
        // ======================
        User::create([
            'id' => Str::uuid(),
            'name' => 'Dzaky Hasan',
            'email' => 'hasan.mhs@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'mahasiswa',
            'nim' => '2211081001',
            'jurusan' => 'Teknologi Informasi',
            'program_studi' => 'D4 Teknik Informatika'
        ]);

        User::create([
            'id' => Str::uuid(),
            'name' => 'Puti Hanifah',
            'email' => 'puti.mhs@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'mahasiswa',
            'nim' => '2211081002',
            'jurusan' => 'Teknologi Informasi',
            'program_studi' => 'D4 Sistem Informasi'
        ]);

        // ======================
        // ORGANISASI / UMUM
        // ======================
        User::create([
            'id' => Str::uuid(),
            'name' => 'UKM Forsipol',
            'email' => 'forsipol@kampus.ac.id',
            'password' => Hash::make('123456'),
            'role' => 'umum',
            'unit_organisasi' => 'UKM Forsipol'
        ]);

        User::create([
            'id' => Str::uuid(),
            'name' => 'Himpunan Mahasiswa TI',
            'email' => 'hmti@kampus.ac.id',
            'password' => Hash::make('123456'),
            'role' => 'umum',
            'unit_organisasi' => 'HMTI'
        ]);
    }
}
