<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Define the table associated with the model
    protected $table = 'orders';

    // Define the fields that can be mass-assigned
    protected $fillable = [
        'order_date',
        'status',
        'images',
        'customer_id',
        'total_amount',
        'service_type',
        'store_id',
        'delivery_person_id',
        'pickup_address',
        'delivery_address',
        // 'shipping_address',
        // 'billing_address',
        'payment_method',
        'payment_status',
        // 'shipping_method',
        // 'tracking_number',
        'product_id',
        'door_location_map',
        'door_location_address',
        'pickup_map',
        'delivery_map',
        'additional_charge',

        'doorstep_type',
        'pickup_type',
        'delivery_type',
        'pickup_date',
        'pickup_time',
        'apply_gst',
        'apply_delivery',

        // 'quantity',
        // 'unit_price',
        // 'discount_amount',
        // 'coupon_code',
        // 'created_at',
        // 'updated_at',
    ];

    // Define the relationship with the Product model (assuming you have a Product model)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
