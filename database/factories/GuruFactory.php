<?php

namespace Database\Factories;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Guru>
 */
class GuruFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nip = fake()->unique()->numerify('198###############');

        return [
            'user_id' => User::factory()->guru()->state([
                'username' => $nip,
            ]),
            'nip' => $nip,
            'status' => true,
        ];
    }
}
