<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jurusan = fake()->randomElement(User::JURUSAN_OPTIONS);
        $prefix = $jurusan === 'Teknik Informatika' ? 'TI' : 'SI';

        return [
            'nim' => fake()->unique()->numerify('2024###'),
            'name' => fake()->name(),
            'kelas' => $prefix.'-'.fake()->randomElement(['1A', '1B', '2A', '2B']),
            'jurusan' => $jurusan,
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'user',
            'has_voted' => false,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Akun admin KPUM.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'kelas' => null,
            'jurusan' => null,
            'role' => 'admin',
            'has_voted' => false,
        ]);
    }

    /**
     * Akun mahasiswa yang sudah memilih.
     */
    public function voted(): static
    {
        return $this->state(fn (array $attributes) => [
            'has_voted' => true,
        ]);
    }
}
