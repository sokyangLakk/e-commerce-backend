<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    protected $fillable = ['name','price','category_id','image','description','stock'];
    protected $appends = ['image_url'];
    public function category() { return $this->belongsTo(Category::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function getImageUrlAttribute(){
    return $this->image
        ? asset('storage/' . $this->image)
        : null;
    }
}

