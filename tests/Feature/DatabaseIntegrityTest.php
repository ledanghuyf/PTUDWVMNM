<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_chay_duoc_va_tao_du_lieu_mau(): void
    {
        $this->seed();

        $this->assertSame('admin', User::where('email', 'admin@datsan.test')->value('role'));
        $this->assertSame(2, User::where('role', 'owner')->count());
        $this->assertSame(4, Venue::count());
        $this->assertSame(19, Field::count());
        $this->assertSame(2, User::where('email', 'owner1@datsan.test')->first()->venues()->count());
        $this->assertGreaterThan(0, Venue::first()->bookings()->count());
    }

    public function test_khong_xoa_duoc_san_da_co_don(): void
    {
        $booking = Booking::factory()->create();

        $this->expectException(QueryException::class);
        $booking->field->delete();
    }

    public function test_khach_xoa_tai_khoan_thi_don_van_con(): void
    {
        $booking = Booking::factory()->create();

        $booking->user->delete();

        $this->assertNull($booking->fresh()->user_id);
    }

    public function test_form_khong_gan_duoc_role(): void
    {
        $user = new User(['name' => 'X', 'email' => 'x@x.vn', 'password' => 'secret', 'role' => 'admin']);

        $this->assertNull($user->role);
    }
}
