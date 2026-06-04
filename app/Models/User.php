<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable 
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'phone',
        'total_spent',
        'discount_percent',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'total_spent' => 'decimal:2',
        'discount_percent' => 'decimal:2',
    ];

    /**
     * Связь пользователя с заказами (один пользователь может иметь много заказов).
     */
    public function orders() 
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Связь пользователя с корзиной (одна корзина на пользователя).
     */
    public function cart() 
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Связь с адресами
     */
    public function addresses() 
    {
        return $this->hasMany(Address::class);
    }

    /**
     * Получить адрес по умолчанию
     */
    public function getDefaultAddress()
    {
        return $this->addresses()->where('is_default', true)->first();
    }

    /**
     * Обновить скидку пользователя в зависимости от суммы покупок
     */
    public function updateDiscount()
    {
        // Система скидок:
        // До 5000₽ - 0%
        // 5000-15000₽ - 3%
        // 15000-30000₽ - 5%
        // 30000-50000₽ - 7%
        // 50000-100000₽ - 10%
        // 100000+₽ - 15%
        
        $totalSpent = $this->total_spent ?? 0;
        
        if ($totalSpent >= 100000) {
            $this->discount_percent = 15;
        } elseif ($totalSpent >= 50000) {
            $this->discount_percent = 10;
        } elseif ($totalSpent >= 30000) {
            $this->discount_percent = 7;
        } elseif ($totalSpent >= 15000) {
            $this->discount_percent = 5;
        } elseif ($totalSpent >= 5000) {
            $this->discount_percent = 3;
        } else {
            $this->discount_percent = 0;
        }
        
        $this->save();
    }
}