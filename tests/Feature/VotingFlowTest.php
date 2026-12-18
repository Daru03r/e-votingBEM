<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VotingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_dashboard_voting_page_and_submit_vote(): void
    {
        $student = User::factory()->create();
        $candidate = Candidate::factory()->create(['nomor_urut' => 1]);

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee($candidate->ketua_name)
            ->assertDontSee('Ubah Password');

        $this->actingAs($student)
            ->get(route('voting.index', ['paslon' => $candidate->id]))
            ->assertStatus(200)
            ->assertSee($candidate->ketua_name);

        $response = $this->actingAs($student)->post(route('vote.store'), [
            'candidate_id' => $candidate->id,
            'agreement' => '1',
        ]);

        $response->assertRedirect(route('vote.success'));
        $this->assertGuest();

        $this->assertDatabaseHas('votes', [
            'user_id' => $student->id,
            'candidate_id' => $candidate->id,
        ]);
        $this->assertTrue($student->fresh()->has_voted);

        // Halaman terima kasih dapat dibuka via flash session setelah voting
        $this->get(route('vote.success'))
            ->assertStatus(200)
            ->assertSee('Suara Anda Telah Tercatat');

        // Akses ulang langsung tanpa flash session diarahkan ke login
        $this->get(route('vote.success'))
            ->assertRedirect(route('login'));
    }

    public function test_voted_student_is_logged_out_by_middleware(): void
    {
        $votedStudent = User::factory()->voted()->create();

        $this->actingAs($votedStudent)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_student_cannot_vote_when_election_is_closed(): void
    {
        $student = User::factory()->create();
        $candidate = Candidate::factory()->create(['nomor_urut' => 1]);

        ElectionSetting::current()->update(['is_voting_open' => false]);

        $this->actingAs($student)
            ->get(route('voting.index'))
            ->assertRedirect(route('dashboard'));

        $this->actingAs($student)
            ->post(route('vote.store'), [
                'candidate_id' => $candidate->id,
                'agreement' => '1',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertSame(0, Vote::count());
        $this->assertFalse($student->fresh()->has_voted);
    }

    public function test_student_cannot_vote_outside_scheduled_window(): void
    {
        $student = User::factory()->create();
        $candidate = Candidate::factory()->create(['nomor_urut' => 1]);

        ElectionSetting::current()->update([
            'is_voting_open' => true,
            'voting_start_at' => now()->addHour(),
            'voting_end_at' => now()->addHours(5),
        ]);

        $this->actingAs($student)
            ->post(route('vote.store'), [
                'candidate_id' => $candidate->id,
                'agreement' => '1',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertSame(0, Vote::count());
    }

    public function test_admin_cannot_submit_vote(): void
    {
        $admin = User::factory()->admin()->create();
        $candidate = Candidate::factory()->create(['nomor_urut' => 1]);

        $this->actingAs($admin)
            ->post(route('vote.store'), [
                'candidate_id' => $candidate->id,
                'agreement' => '1',
            ])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertSame(0, Vote::count());
    }

    public function test_student_can_login_and_vote_for_mpm_using_mpm_token_without_affecting_bem(): void
    {
        ElectionSetting::current()->update(['mpm_token' => 'MPM-KHUSUS-2026']);

        $student = User::factory()->create([
            'nim' => '2024777',
            'password' => bcrypt('2024777'),
        ]);

        $bemCandidate = Candidate::factory()->create(['election_type' => 'bem', 'nomor_urut' => 1]);
        $mpmCandidate = Candidate::factory()->create([
            'election_type' => 'mpm',
            'nomor_urut' => 1,
            'ketua_name' => 'Calon Ketua MPM Satu',
            'wakil_name' => null,
        ]);

        // Login menggunakan token MPM yang diatur Admin
        $this->post('/login', [
            'nim' => '2024777',
            'password' => 'MPM-KHUSUS-2026',
        ])->assertRedirect('/dashboard');

        $this->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Pemilihan Ketua MPM')
            ->assertSee($mpmCandidate->ketua_name)
            ->assertDontSee($bemCandidate->ketua_name);

        // Kirim suara MPM
        $this->post(route('vote.store'), [
            'candidate_id' => $mpmCandidate->id,
            'agreement' => '1',
        ])->assertRedirect(route('vote.success'));

        $this->assertGuest();
        $this->assertTrue($student->fresh()->has_voted_mpm);
        $this->assertFalse($student->fresh()->has_voted);

        // Login MPM kedua kalinya ditolak
        $this->post('/login', [
            'nim' => '2024777',
            'password' => 'MPM-KHUSUS-2026',
        ])->assertSessionHasErrors('nim');

        // Login BEM masih bisa dilakukan karena hak suara BEM terpisah
        $this->post('/login', [
            'nim' => '2024777',
            'password' => '2024777',
        ])->assertRedirect('/dashboard');
    }
}
