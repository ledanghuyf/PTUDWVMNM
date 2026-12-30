<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Field;
use App\Models\SportType;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /** Tất cả tài khoản mẫu có mật khẩu: password */
    public function run(): void
    {
        User::factory()->admin()->create(['name' => 'Quản trị viên', 'email' => 'admin@datsan.test']);
        $owner1 = User::factory()->owner()->create(['name' => 'Nguyễn Văn Chủ', 'email' => 'owner1@datsan.test']);
        $owner2 = User::factory()->owner()->create(['name' => 'Trần Thị Sân', 'email' => 'owner2@datsan.test']);
        $customer = User::factory()->create(['name' => 'Lê Khách Hàng', 'email' => 'customer@datsan.test']);
        $others = User::factory(5)->create();

        $types = collect(['Bóng đá 5 người', 'Bóng đá 7 người', 'Cầu lông', 'Tennis', 'Pickleball'])
            ->mapWithKeys(fn ($name) => [$name => SportType::create(['name' => $name])]);
        $prices = ['Bóng đá 5 người' => 300000, 'Bóng đá 7 người' => 500000, 'Cầu lông' => 80000, 'Tennis' => 200000, 'Pickleball' => 150000];

        $venues = [
            [$owner1, 'Sân bóng Thống Nhất', '138 Đào Duy Từ', 'Quận 10', ['Bóng đá 5 người' => 4, 'Bóng đá 7 người' => 1], '05:30', '23:00'],
            [$owner1, 'Cầu lông Kỳ Hòa', '16 Lê Hồng Phong', 'Quận 10', ['Cầu lông' => 6], '06:00', '22:00'],
            [$owner2, 'Tennis Lan Anh', '291 Cách Mạng Tháng 8', 'Quận 3', ['Tennis' => 3, 'Pickleball' => 2], '06:00', '22:00'],
            [$owner2, 'Sân bóng Hoa Lư', '2 Đinh Tiên Hoàng', 'Quận 1', ['Bóng đá 5 người' => 3], '06:00', '23:00'],
        ];

        foreach ($venues as [$owner, $name, $address, $district, $fields, $open, $close]) {
            $venue = Venue::factory()->for($owner, 'owner')->create(compact('name', 'address', 'district') + [
                'open_time' => $open,
                'close_time' => $close,
            ]);
            $i = 1;
            foreach ($fields as $type => $count) {
                for ($n = 0; $n < $count; $n++) {
                    $venue->fields()->create([
                        'sport_type_id' => $types[$type]->id,
                        'name' => 'Sân '.$i++,
                        'price_per_hour' => $prices[$type],
                    ]);
                }
            }
        }

        // Đơn mẫu của khách demo: hôm qua đã đá, hôm nay và ngày mai đã đặt, một đơn đã hủy
        $field = Field::first();
        foreach ([[-1, 18, 'completed'], [0, 19, 'confirmed'], [1, 17, 'confirmed'], [1, 20, 'cancelled']] as [$day, $hour, $status]) {
            $start = now()->addDays($day)->setTime($hour, 0);
            Booking::factory()->for($customer)->for($field)->create([
                'start_at' => $start,
                'end_at' => $start->copy()->addHour(),
                'total_price' => $field->price_per_hour,
                'status' => $status,
            ]);
        }

        // Mỗi khách khác một đơn ngày mai ở một sân khác nhau (không trùng giờ)
        $otherFields = Field::where('id', '!=', $field->id)->get();
        foreach ($others as $k => $user) {
            $f = $otherFields[$k];
            Booking::factory()->for($user)->for($f)->create(['total_price' => $f->price_per_hour]);
        }
    }
}
