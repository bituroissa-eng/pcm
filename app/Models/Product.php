<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'product_category_id',
        'purchase_price',
        'selling_price',
        'discount_type',
        'discount_value',
        'description',
        'quantity',
        'expiry_date',
        'status'
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function getFinalPriceAttribute()
    {
        if ($this->discount_type === 'fixed') {
            return max(0, $this->selling_price - $this->discount_value);
        } elseif ($this->discount_type === 'percentage') {
            return max(0, $this->selling_price - ($this->selling_price * $this->discount_value / 100));
        }
        return $this->selling_price;
    }
}
