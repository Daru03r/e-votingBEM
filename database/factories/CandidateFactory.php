<?php

namespace Database\Factories;

use App\Models\Candidate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Candidate>
 */
class CandidateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor_urut' => fake()->unique()->numberBetween(1, 99),
            'ketua_name' => fake()->name(),
            'wakil_name' => fake()->name(),
            'visi' => fake()->sentence(12),
            'misi' => '1. '.fake()->sentence(8)."\n2. ".fake()->sentence(8),
            'photo' => null,
        ];
    }
}
