<?php

namespace Database\Factories;

use App\Models\Level;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Quiz>
 */
class QuizFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'          => $this->faker->sentence(3),
            'image'          => $this->faker->uuid() . '.png',
            'description'    => $this->faker->sentence(),
            'total_attempts' => 0,
            'max_time'       => 6,
            'instructions'   => $this->faker->sentence(),
            'level_id'       => Level::factory(),
        ];
    }
}
