<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    // user_id, total_price, status do server gán, không lấy từ form
    protected $fillable = ['field_id', 'start_at', 'end_at'];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'expires_at' => 'datetime',
            'total_price' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    /**
     * Các đơn đang chiếm sân trong khoảng [start, end): đã xác nhận,
     * hoặc đang chờ thanh toán mà chưa hết hạn. Dùng chung cho lịch trống và kiểm tra khi đặt.
     */
    public function scopeOverlapping(Builder $query, int $fieldId, $start, $end): Builder
    {
        return $query->where('field_id', $fieldId)
            ->where('start_at', '<', $end)
            ->where('end_at', '>', $start)
            ->where(fn (Builder $q) => $q->where('status', 'confirmed')
                ->orWhere(fn (Builder $q) => $q->where('status', 'pending')->where('expires_at', '>', now())));
    }
}
