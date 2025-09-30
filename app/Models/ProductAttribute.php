<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProductAttribute extends Model
{
    protected $fillable = ['code','name','type'];

    public function products(): BelongsToMany {
        return $this->belongsToMany(Product::class, 'product_attribute_values')
            ->withPivot(['value_string','value_numeric'])->withTimestamps();
    }
}
