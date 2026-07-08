<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getDiscountLabelAttribute($value)
    {
        if ($this->old_price && $this->old_price > $this->price) {
            $discount = (($this->old_price - $this->price) / $this->old_price) * 100;
            return round($discount) . '% Off';
        }
        return null;
    }

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }
        if (\Illuminate\Support\Str::startsWith($this->image, 'images/')) {
            return asset($this->image);
        }
        return asset('images/product/' . $this->image);
    }
}
