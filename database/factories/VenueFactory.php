<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class VenueFactory extends Factory
{
    public function definition(): array
    {
        return [
            'owner_id' => User::factory()->owner(),
            'name' => 'Sân '.fake()->lastName(),
            'address' => fake()->streetAddress(),
            'district' => fake()->randomElement(['Quận 1', 'Quận 3', 'Quận 7', 'Bình Thạnh', 'Gò Vấp', 'Thủ Đức']),
            'phone' => fake()->numerify('09########'),
            'open_time' => '06:00',
            'close_time' => '22:00',
            'is_active' => true,
        ];
    }
}
