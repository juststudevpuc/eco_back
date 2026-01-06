<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Delivery extends Model
{
    //
    protected $connection = "mongodb";
    protected $table = "deliveries";
    protected $fillable = [
        'email',
        'phone',
        'first_name',
        'last_name',
        'address',
        'province',
        'country',
        'status',
        'order_id',
    ];

    public function order(){
        return $this->belongsTo(Order::class, "order_id", "_id");
    }
}
