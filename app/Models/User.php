<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasApiTokens, Notifiable;

    protected $fillable = ['name','email','password','is_admin'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['is_admin' => 'boolean'];
    protected $appends = ['role'];

    public function getRoleAttribute() {
        return $this->is_admin ? 'admin' : 'user';
    }

    public function carts() { return $this->hasMany(Cart::class); }
    public function wishlists() { return $this->hasMany(Wishlist::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function reviews() { return $this->hasMany(Review::class); }
}
