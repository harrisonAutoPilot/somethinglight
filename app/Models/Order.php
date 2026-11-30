<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'number', 'user_id', 'source', 'status', 'goal', 'plan_id', 'schedule_id',
        'duration', 'fulfillment', 'location_id', 'address', 'delivery_notes', 'same_day',
        'delivery_date', 'subtotal', 'delivery_fee', 'discount_amount', 'discount_code',
        'total', 'payment_method', 'payment_reference', 'paid_at', 'stock_committed',
    ];

    protected function casts(): array
    {
        return [
            'same_day' => 'boolean',
            'delivery_date' => 'date',
            'subtotal' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
            'stock_committed' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public static function nextNumber(): string
    {
        $latest = static::query()->max('id') ?? 0;

        return 'SL-'.str_pad((string) ($latest + 1001), 4, '0', STR_PAD_LEFT);
    }
}
