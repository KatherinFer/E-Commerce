<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //Relacion Muchos a Muchos con Category
    public function categories() {
        return $this->belongsToMany(Category::class, 'product__categories');
    }

    //Relacion Muchos a Muchos con Option
    public function options() {
        return $this->belongsToMany(Option::class, 'product__options');
    }

    //Relacion Uno a Muchos con Order_Detail
    public function order_details() {
        return $this->hasMany(Order_Detail::class);
    }
}
