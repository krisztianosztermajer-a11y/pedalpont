<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'order_number', 'customer_name', 'email', 'phone', 'postal_code', 'city', 'address', 'note', 'payment_method', 'status', 'total'])]
class Order extends Model
{
    public const STATUSES = [
        'new' => 'Új',
        'processing' => 'Feldolgozás alatt',
        'shipped' => 'Feladva',
        'completed' => 'Teljesítve',
        'cancelled' => 'Lemondva',
    ];

    public const PAYMENTS = [
        'cod' => 'Utánvét',
        'transfer' => 'Banki átutalás',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => self::STATUSES[$this->status] ?? $this->status);
    }

    protected function paymentLabel(): Attribute
    {
        return Attribute::get(fn () => self::PAYMENTS[$this->payment_method] ?? $this->payment_method);
    }
}
