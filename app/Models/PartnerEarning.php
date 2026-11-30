<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerEarning extends Model
{
    protected $fillable = ['partner_id', 'order_id', 'amount', 'status', 'available_on', 'paid_at'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'available_on' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'partner_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
