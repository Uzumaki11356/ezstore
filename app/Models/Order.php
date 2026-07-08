<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable=[
        'order_number',
        'customer_name',
        'phone',
        'game_id',
        'package_id',
        'player_id',
        'server_id',
        'payment_method',
        'total_price',
        'status'
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
