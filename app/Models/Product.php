<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany};

class Product extends Model
{
    protected $fillable = [
        'category_id', 'sku', 'slug', 'name', 'short', 'body', 'unit', 'price_mdl', 'is_active', 'weight_kg_per_m'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(ProductAttribute::class, 'product_attribute_values')
            ->withPivot(['value_string', 'value_numeric'])->withTimestamps();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
