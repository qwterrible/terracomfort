<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCharacteristic extends Model
{
    protected $fillable = ['product_id', 'characteristic_id', 'value'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function characteristic()
    {
        return $this->belongsTo(CategoryCharacteristic::class, 'characteristic_id');
    }
}