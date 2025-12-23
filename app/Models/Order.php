<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Primary key is order_id, not id
    protected $primaryKey = 'order_id';

    // Allow mass assignment for these columns
    protected $fillable = [
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'total_amount',
    ];

    // If you only have created_at in DB and no updated_at, you can disable timestamps like this:
    // public $timestamps = false;

    // Relationships
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }
}
