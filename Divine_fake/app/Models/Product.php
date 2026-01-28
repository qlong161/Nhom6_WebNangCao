<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'type',
        'price',
        'description',
        'image', 
        'banner',
        'is_active',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function isInStock()
    {
        return $this->is_active;
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}