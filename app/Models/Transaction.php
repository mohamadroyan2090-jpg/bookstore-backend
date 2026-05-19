<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';

    protected $fillable = [
        'order_number',
        'customer_id',
        'total_amount',
        'payment_method',
        'payment_status',
        'snap_token',
        'shipping_method',
        'shipping_address',
        'shipping_cost',
        'distance_km',
        'latitude',
        'longitude',
    ];

    // Hapus relasi book() yang lama, ganti dengan items()
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}
