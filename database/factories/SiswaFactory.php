<?php

namespace Database\Factories;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Siswa>
 */
class SiswaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nisn = fake()->unique()->numerify('008#######');

        return [
            'user_id' => User::factory()->siswa()->state([
                'username' => $nisn,
            ]),
            'nisn' => $nisn,
            'status' => true,
        ];
    }
}
