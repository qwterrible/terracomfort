<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryCharacteristic extends Model
{
    protected $fillable = ['category_id', 'name', 'group'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_characteristics')
                    ->withPivot('value');
    }
}