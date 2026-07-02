<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    protected $fillable = ['user_id', 'status', 'total_amount', 'name', 'phone', 'address', 'city'];
    protected $appends = ['total'];

    public function getTotalAttribute() {
        return $this->total_amount;
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function items() {
        return $this->hasMany(OrderItem::class);
    }
}
