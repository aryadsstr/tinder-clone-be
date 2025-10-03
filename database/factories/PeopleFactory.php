<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\People>
 */
class PeopleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'age' => $this->faker->numberBetween(18, 40),
            'location' => $this->faker->city(),
            'pictures' => json_encode([
                $this->faker->imageUrl(400, 400, 'people', true),
                $this->faker->imageUrl(400, 400, 'people', true),
            ]),
        ];
    }
}
