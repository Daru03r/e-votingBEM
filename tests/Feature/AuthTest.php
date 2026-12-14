<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_login_and_logout(): void
    {
        $student = User::factory()->create([
            'nim' => '2024001',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post('/login', [
            'nim' => '2024001',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($student);

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_student_can_login_using_registered_name(): void
    {
        $student = User::factory()->create([
            'nim' => '2024008',
            'name' => 'Budi Santoso',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post('/login', [
            'nim' => 'budi santoso',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($student);
    }

    public function test_admin_redirects_to_admin_dashboard_on_login(): void
    {
        $admin = User::factory()->admin()->create([
            'nim' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->post('/login', [
            'nim' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_student_who_already_voted_cannot_login(): void
    {
        User::factory()->voted()->create([
            'nim' => '2024099',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post('/login', [
            'nim' => '2024099',
            'password' => 'secret123',
        ]);

        $response->assertSessionHasErrors('nim');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        User::factory()->create([
            'nim' => '2024555',
            'password' => Hash::make('correct-password'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'nim' => '2024555',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('nim');
        }

        $throttled = $this->post('/login', [
            'nim' => '2024555',
            'password' => 'correct-password',
        ]);

        $throttled->assertSessionHasErrors('nim');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_change_password(): void
    {
        $user = User::factory()->create([
            'nim' => '2024111',
            'password' => Hash::make('oldpass123'),
        ]);

        $response = $this->actingAs($user)->put('/password', [
            'current_password' => 'oldpass123',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertTrue(Hash::check('newpass123', $user->fresh()->password));
    }
}
