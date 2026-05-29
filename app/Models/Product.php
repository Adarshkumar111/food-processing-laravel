<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['name', 'price', 'stock', 'image_path', 'packaging_type', 'packaging_date'];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
