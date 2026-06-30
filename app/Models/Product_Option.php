<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product_Option extends Model
{
    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function option() {
        return $this->belongsTo(Option::class);
    }
}
