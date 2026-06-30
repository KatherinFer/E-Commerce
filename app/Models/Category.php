<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //Relacion Muchos a Muchos con Product
    public function products() {
        return $this->belongsToMany(Product::class, 'product__categories');
    }
}
