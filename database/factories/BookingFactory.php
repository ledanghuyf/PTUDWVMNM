<?php

namespace Database\Factories;

use App\Models\Field;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $start = now()->addDay()->setTime(fake()->numberBetween(6, 20), 0);

        return [
            'user_id' => User::factory(),
            'field_id' => Field::factory(),
            'start_at' => $start,
            'end_at' => $start->copy()->addHour(),
            'total_price' => 200000,
            'status' => 'confirmed',
            'payment_method' => 'cash',
        ];
    }

    /** Đơn chờ thanh toán online, giữ chỗ đến $expiresAt */
    public function pending($expiresAt = null): static
    {
        return $this->state(fn () => [
            'status' => 'pending',
            'payment_method' => 'vnpay',
            'expires_at' => $expiresAt ?? now()->addMinutes(15),
        ]);
    }
}
