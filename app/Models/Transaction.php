<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_name',
        'game_user_id',
        'zone_id',
        'username',
        'item_name',
        'item_description',
        'item_quantity',
        'item_price',
        'payment_method',
        'total_amount',
        'email',
        'phone',
        'subscribe_promo',
        'status',
        'transaction_code',
        'user_id',
    ];

    protected $casts = [
        'item_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'subscribe_promo' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
