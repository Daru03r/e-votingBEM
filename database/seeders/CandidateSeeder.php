<?php

namespace Database\Seeders;

use App\Models\Candidate;
use Illuminate\Database\Seeder;

class CandidateSeeder extends Seeder
{
    public function run(): void
    {
        $candidates = [
            [
                'nomor_urut' => 1,
                'ketua_name' => 'Raka Pratama',
                'wakil_name' => 'Nadia Putri',
                'visi' => 'Mewujudkan BEM yang kolaboratif, aspiratif, dan adaptif terhadap perkembangan teknologi mahasiswa.',
                'misi' => "1. Mengoptimalkan kanal aspirasi mahasiswa secara terbuka dan responsif.\n2. Mendorong program pengembangan karier, riset, dan kewirausahaan.\n3. Memperkuat sinergi antar organisasi kemahasiswaan.",
            ],
            [
                'nomor_urut' => 2,
                'ketua_name' => 'Dimas Saputra',
                'wakil_name' => 'Aulia Rahma',
                'visi' => 'Membangun ekosistem kampus yang inklusif, progresif, dan berintegritas.',
                'misi' => "1. Menjamin transparansi anggaran dan program kerja organisasi.\n2. Menghadirkan kegiatan pengabdian masyarakat yang berdampak nyata.\n3. Memfasilitasi minat bakat mahasiswa di bidang akademik maupun non-akademik.",
            ],
        ];

        foreach ($candidates as $data) {
            Candidate::updateOrCreate(
                ['nomor_urut' => $data['nomor_urut']],
                $data
            );
        }
    }
}
