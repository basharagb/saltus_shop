<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shop_name',
        'shop_name_ar',
        'description',
        'description_ar',
        'logo',
        'banner',
        'address',
        'city',
        'country',
        'postal_code',
        'commission_rate',
        'status',
        'approved_at',
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the user that owns the vendor.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the vendor's products.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the vendor's orders through order items.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Check if vendor is approved.
     */
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    /**
     * Get vendor's total sales.
     */
    public function totalSales()
    {
        return $this->orderItems()->sum('total_price');
    }
}
