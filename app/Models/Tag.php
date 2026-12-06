<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['name', 'slug'];

    // Quan hệ nhiều-nhiều với Product
    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}
