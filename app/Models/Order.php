<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'number',
    'customer_name',
    'email',
    'phone',
    'shipping_address',
    'shipping_city',
    'shipping_postal_code',
    'courier',
    'shipping_cost',
    'subtotal',
    'total',
    'status',
    'tracking_number',
    'payment_reference',
    'payment_url',
    'payment_method',
    'notes',
    'paid_at',
    'shipped_at',
])]
final class Order extends Model
{
    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'shipped_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
