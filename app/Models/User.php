<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;     
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // user has many addresses
    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    // user has one cart ()
    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    // user has one wishlist
    public function wishlist(): HasOne
    {
        return $this->hasOne(Wishlist::class);
    }

    // user has many orders 
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
