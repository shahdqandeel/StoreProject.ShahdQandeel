<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function category(){
        return $this->belongsTo(Category::class);
    }

    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'price',
        'quantity',
        'description',
    ];
}
