<?php

namespace Database\Factories;

use App\Models\Employer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Career>
 */
class CareerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'  => fake()->jobTitle(),
            'employer_id' => Employer::factory(),
            'salary' => '$' . number_format($this->faker->numberBetween(70000, 250000), 0, '.', ',')
        ];
    }
}
