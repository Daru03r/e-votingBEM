<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_crud_candidate_with_photo_and_serve_photo_route(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        // Create
        $photo = UploadedFile::fake()->image('paslon.jpg');
        $this->actingAs($admin)
            ->post(route('admin.candidates.store'), [
                'nomor_urut' => 1,
                'ketua_name' => 'Ketua Satu',
                'wakil_name' => 'Wakil Satu',
                'visi' => 'Visi Hebat',
                'misi' => "1. Misi A\n2. Misi B",
                'photo' => $photo,
            ])
            ->assertRedirect(route('admin.dashboard', ['tab' => 'kandidat']));

        $candidate = Candidate::firstOrFail();
        $this->assertNotNull($candidate->photo);
        Storage::disk('public')->assertExists($candidate->photo);

        // Route media foto kandidat dapat diakses langsung
        $this->get(route('candidates.photo', ['filename' => basename($candidate->photo)]))
            ->assertStatus(200);

        // Replace photo
        $oldPhoto = $candidate->photo;
        $newPhoto = UploadedFile::fake()->image('paslon-baru.png');
        $this->actingAs($admin)
            ->put(route('admin.candidates.update', $candidate), [
                'nomor_urut' => 1,
                'ketua_name' => 'Ketua Satu',
                'wakil_name' => 'Wakil Satu',
                'visi' => 'Visi Hebat',
                'misi' => '1. Misi A',
                'photo' => $newPhoto,
            ])
            ->assertRedirect(route('admin.dashboard', ['tab' => 'kandidat']));

        $candidate->refresh();
        $this->assertNotSame($oldPhoto, $candidate->photo);
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($candidate->photo);

        // Remove photo
        $replacedPhoto = $candidate->photo;
        $this->actingAs($admin)
            ->put(route('admin.candidates.update', $candidate), [
                'nomor_urut' => 2,
                'ketua_name' => 'Ketua Revisi',
                'wakil_name' => 'Wakil Revisi',
                'visi' => 'Visi Baru',
                'misi' => '1. Misi Baru',
                'remove_photo' => '1',
            ])
            ->assertRedirect(route('admin.dashboard', ['tab' => 'kandidat']));

        $candidate->refresh();
        $this->assertSame(2, $candidate->nomor_urut);
        $this->assertNull($candidate->photo);
        Storage::disk('public')->assertMissing($replacedPhoto);

        // Delete
        $this->actingAs($admin)
            ->delete(route('admin.candidates.destroy', $candidate))
            ->assertRedirect(route('admin.dashboard', ['tab' => 'kandidat']));

        $this->assertDatabaseMissing('candidates', ['id' => $candidate->id]);
        $this->assertSame(4, AuditLog::count());
    }

    public function test_admin_can_manage_voters_with_kelas_jurusan_import_csv_and_reset_vote(): void
    {
        $admin = User::factory()->admin()->create();
        $candidate = Candidate::factory()->create(['nomor_urut' => 1]);

        // Create voter manually with kelas & jurusan
        $this->actingAs($admin)
            ->post(route('admin.voters.store'), [
                'nim' => '2024100',
                'name' => 'Mahasiswa Baru',
                'kelas' => 'ti-1a',
                'jurusan' => 'Teknik Informatika',
            ])
            ->assertRedirect(route('admin.dashboard', ['tab' => 'dpt']));

        $voter = User::where('nim', '2024100')->firstOrFail();
        $this->assertSame('TI-1A', $voter->kelas);
        $this->assertSame('Teknik Informatika', $voter->jurusan);
        $this->assertTrue(Hash::check('2024100', $voter->password));

        // Update voter kelas & jurusan
        $this->actingAs($admin)
            ->put(route('admin.voters.update', $voter), [
                'nim' => '2024100',
                'name' => 'Mahasiswa Revisi',
                'kelas' => 'si-2b',
                'jurusan' => 'Sistem Informasi',
            ])
            ->assertRedirect(route('admin.dashboard', ['tab' => 'dpt']));

        $voter->refresh();
        $this->assertSame('SI-2B', $voter->kelas);
        $this->assertSame('Sistem Informasi', $voter->jurusan);

        // Import CSV (termasuk normalisasi "Sistem informatika")
        $csvContent = "nim,nama,kelas,jurusan,password\n2024100,Duplikat,TI-1A,Teknik Informatika,abc123\n2024101,Citra Lestari,TI-3A,Teknik Informatika,pass123\n2024102,Bagus Prakoso,SI-1B,Sistem informatika,\n";
        $csvFile = UploadedFile::fake()->createWithContent('dpt.csv', $csvContent);

        $this->actingAs($admin)
            ->post(route('admin.voters.import'), ['csv_file' => $csvFile])
            ->assertRedirect(route('admin.dashboard', ['tab' => 'dpt']));

        $this->assertDatabaseHas('users', [
            'nim' => '2024101',
            'name' => 'Citra Lestari',
            'kelas' => 'TI-3A',
            'jurusan' => 'Teknik Informatika',
        ]);
        $this->assertDatabaseHas('users', [
            'nim' => '2024102',
            'name' => 'Bagus Prakoso',
            'kelas' => 'SI-1B',
            'jurusan' => 'Sistem Informasi',
        ]);

        // Import CSV format SIAKAD (pemisah ;, BOM, NIM diawali tanda petik ')
        $siakadCsv = "\xEF\xBB\xBFNo.;NIM;Nama;Program Studi;Tempat Lahir;Tanggal Lahir\n1;'422610004;ALEXANDER EFERT BETOKY;S1 - Teknik Informatika;DOBO;11 Desember 2006\n2;'422610005;PUTRI APRILIA ZAHRA;S1 - Sistem Informasi;JAKARTA;28 April 2008\n";
        $siakadFile = UploadedFile::fake()->createWithContent('siakad.csv', $siakadCsv);

        $this->actingAs($admin)
            ->post(route('admin.voters.import'), [
                'csv_file' => $siakadFile,
                'default_kelas' => 'ti-1a',
            ])
            ->assertRedirect(route('admin.dashboard', ['tab' => 'dpt']));

        $this->assertDatabaseHas('users', [
            'nim' => '422610004',
            'name' => 'ALEXANDER EFERT BETOKY',
            'kelas' => 'TI-1A',
            'jurusan' => 'Teknik Informatika',
        ]);
        $this->assertDatabaseHas('users', [
            'nim' => '422610005',
            'name' => 'PUTRI APRILIA ZAHRA',
            'jurusan' => 'Sistem Informasi',
        ]);
        $this->assertTrue(Hash::check('422610004', User::where('nim', '422610004')->firstOrFail()->password));

        // Filter DPT by jurusan & kelas
        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['tab' => 'dpt', 'jurusan' => 'Teknik Informatika', 'kelas' => 'TI-3A']))
            ->assertStatus(200)
            ->assertSee('Citra Lestari')
            ->assertDontSee('Bagus Prakoso');

        // Simulate vote & reset vote
        Vote::create(['user_id' => $voter->id, 'candidate_id' => $candidate->id]);
        $voter->update(['has_voted' => true]);

        $this->actingAs($admin)
            ->post(route('admin.voters.reset', $voter))
            ->assertRedirect(route('admin.dashboard', ['tab' => 'dpt']));

        $this->assertFalse($voter->fresh()->has_voted);
        $this->assertDatabaseMissing('votes', ['user_id' => $voter->id]);

        // Reset voter password
        $this->actingAs($admin)
            ->post(route('admin.voters.reset-password', $voter), ['new_password' => 'reset999'])
            ->assertRedirect(route('admin.dashboard', ['tab' => 'dpt']));

        $this->assertTrue(Hash::check('reset999', $voter->fresh()->password));
    }

    public function test_admin_can_update_election_settings_and_export_reports(): void
    {
        $admin = User::factory()->admin()->create();
        Candidate::factory()->create(['nomor_urut' => 1]);
        User::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'title' => 'Pemira BEM 2026',
                'is_voting_open' => '1',
            ])
            ->assertRedirect(route('admin.dashboard', ['tab' => 'pengaturan']));

        $this->assertSame('Pemira BEM 2026', ElectionSetting::current()->title);

        $this->actingAs($admin)
            ->get(route('admin.export.results'))
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');

        $this->actingAs($admin)
            ->get(route('admin.export.voters'))
            ->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->actingAs($admin)
            ->get(route('admin.voters.template'))
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');

        $this->actingAs($admin)
            ->get(route('admin.report'))
            ->assertStatus(200)
            ->assertSee('Berita Acara Rekapitulasi Hasil Suara');
    }
}
