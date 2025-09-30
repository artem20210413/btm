<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = ['customer_name','email','phone','status','total_mdl'];
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
}
