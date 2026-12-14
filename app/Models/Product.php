<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'category', 'sku', 'price', 'stock', 'description', 'image', 'active'])]
class Product extends Model
{
    protected function casts(): array
    {
        return ['active' => 'boolean', 'price' => 'integer', 'stock' => 'integer'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image
            ? asset('uploads/'.rawurlencode($this->image))
            : asset('images/part-placeholder.svg'));
    }
}
