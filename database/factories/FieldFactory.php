<?php

namespace Database\Factories;

use App\Models\SportType;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

class FieldFactory extends Factory
{
    public function definition(): array
    {
        return [
            'venue_id' => Venue::factory(),
            'sport_type_id' => SportType::factory(),
            'name' => 'Sân '.fake()->numberBetween(1, 9),
            'price_per_hour' => fake()->randomElement([100000, 150000, 200000, 300000]),
            'is_active' => true,
        ];
    }
}
