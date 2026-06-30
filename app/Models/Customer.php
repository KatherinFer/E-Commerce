<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    //Relacion Uno a Muchos con Order
    
    public function orders() {
        return $this->hasMany(Order::class);
    }
}
