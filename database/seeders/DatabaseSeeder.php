<?php

namespace Database\Seeders;

use App\Models\ElectionSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        ElectionSetting::current();

        // Akun Admin KPUM
        User::updateOrCreate(
            ['nim' => 'admin'],
            [
                'name' => 'Panitia KPUM BEM',
                'kelas' => null,
                'jurusan' => null,
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'has_voted' => false,
            ]
        );

        // Akun Pemilih Contoh (Mahasiswa)
        $sampleVoters = [
            [
                'nim' => '2024001',
                'name' => 'Budi Santoso',
                'kelas' => 'TI-1A',
                'jurusan' => 'Teknik Informatika',
                'password' => '123456',
            ],
            [
                'nim' => '2024002',
                'name' => 'Siti Aminah',
                'kelas' => 'SI-1A',
                'jurusan' => 'Sistem Informasi',
                'password' => '123456',
            ],
            [
                'nim' => '2024003',
                'name' => 'Andi Wijaya',
                'kelas' => 'TI-2B',
                'jurusan' => 'Teknik Informatika',
                'password' => '123456',
            ],
        ];

        foreach ($sampleVoters as $voter) {
            User::updateOrCreate(
                ['nim' => $voter['nim']],
                [
                    'name' => $voter['name'],
                    'kelas' => $voter['kelas'],
                    'jurusan' => $voter['jurusan'],
                    'password' => Hash::make($voter['password']),
                    'role' => 'user',
                    'has_voted' => false,
                ]
            );
        }

        $this->call(CandidateSeeder::class);
    }
}
