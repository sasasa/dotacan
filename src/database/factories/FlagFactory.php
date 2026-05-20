<?php

namespace Database\Factories;

use App\Models\Flag;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Flag>
 */
class FlagFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reason' => fake()->randomElement([Flag::REASON_FALSE, Flag::REASON_HARASS, Flag::REASON_OTHER]),
            'note' => fake()->boolean(50) ? fake()->sentence() : null,
            'created_at' => now(),
        ];
    }
}
