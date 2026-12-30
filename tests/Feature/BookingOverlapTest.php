<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Field;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BookingOverlapTest extends TestCase
{
    use RefreshDatabase;

    private Field $field;

    protected function setUp(): void
    {
        parent::setUp();
        $this->field = Field::factory()->create();
        // Đơn có sẵn: ngày mai 18:00–19:00
        Booking::factory()->for($this->field)->create([
            'start_at' => $this->at('18:00'),
            'end_at' => $this->at('19:00'),
        ]);
    }

    private function at(string $time): Carbon
    {
        return now()->addDay()->setTimeFromTimeString($time);
    }

    private function overlaps(string $from, string $to, ?int $fieldId = null): bool
    {
        return Booking::overlapping($fieldId ?? $this->field->id, $this->at($from), $this->at($to))->exists();
    }

    public function test_trung_mot_phan_hoac_bao_trum_thi_bi_chan(): void
    {
        $this->assertTrue($this->overlaps('17:30', '18:30'));
        $this->assertTrue($this->overlaps('18:30', '19:30'));
        $this->assertTrue($this->overlaps('17:00', '20:00'));
        $this->assertTrue($this->overlaps('18:00', '19:00'));
    }

    public function test_sat_gio_lien_ke_thi_khong_trung(): void
    {
        $this->assertFalse($this->overlaps('17:00', '18:00'));
        $this->assertFalse($this->overlaps('19:00', '20:00'));
    }

    public function test_san_khac_thi_khong_trung(): void
    {
        $this->assertFalse($this->overlaps('18:00', '19:00', Field::factory()->create()->id));
    }

    public function test_don_da_huy_khong_chiem_san(): void
    {
        Booking::query()->update(['status' => 'cancelled']);
        $this->assertFalse($this->overlaps('18:00', '19:00'));
    }

    public function test_don_pending_con_han_thi_chiem_san_het_han_thi_khong(): void
    {
        Booking::factory()->for($this->field)->pending(now()->addMinutes(10))
            ->create(['start_at' => $this->at('20:00'), 'end_at' => $this->at('21:00')]);
        Booking::factory()->for($this->field)->pending(now()->subMinute())
            ->create(['start_at' => $this->at('21:00'), 'end_at' => $this->at('22:00')]);

        $this->assertTrue($this->overlaps('20:00', '21:00'));
        $this->assertFalse($this->overlaps('21:00', '22:00'));
    }
}
