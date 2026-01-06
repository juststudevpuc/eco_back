<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ProductDetail extends Model
{
    //
    protected $connection = "mongodb";
    protected $table = "product_details";
    protected $fillable = [
        "color",
        "size",
        "made_in",
        "status",
        "product_id"
    ];
    public function product(){
        return $this->belongsTo(Product::class, "product_id" , "_id");
    }
}
