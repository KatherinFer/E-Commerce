<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    
    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    // Relacion Uno a Muchos con Order_Detail
    public function order_details() {
        return $this->hasMany(Order_Detail::class);
    }

    
}
