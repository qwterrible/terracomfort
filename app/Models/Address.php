<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'country', 'city', 'street', 'house', 'apartment', 'postal_code', 'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFullAddressAttribute()
    {
        $address = "{$this->country}, г. {$this->city}, ул. {$this->street}, д. {$this->house}";
        if ($this->apartment) {
            $address .= ", кв. {$this->apartment}";
        }
        if ($this->postal_code) {
            $address .= ", {$this->postal_code}";
        }
        return $address;
    }
}