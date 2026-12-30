<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SportTypeFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => fake()->unique()->randomElement(['Bóng đá 5 người', 'Bóng đá 7 người', 'Cầu lông', 'Tennis', 'Pickleball', 'Bóng rổ'])];
    }
}
